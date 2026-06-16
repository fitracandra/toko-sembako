<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class HargaPanganService
{
    public function getPrices(): array
    {
        return Cache::remember('compro_harga_pangan', now()->addMinutes(10), function () {
            $apiUrl = env('HARGA_PANGAN_API_URL');
            $apiKey = env('HARGA_PANGAN_API_KEY');

            if (! $apiUrl || ! $apiKey) {
                return $this->fallbackPrices();
            }

            try {
                $response = Http::timeout(10)
                    ->withHeaders([
                        'Accept' => 'application/json',
                        'X-Authorization' => $apiKey,
                    ])
                    ->get($apiUrl, [
                        'provinsi' => env('HARGA_PANGAN_PROVINSI', 'Banten'),
                        'kabupaten' => env('HARGA_PANGAN_KABUPATEN', 'Kabupaten Tangerang'),
                        'level' => 'eceran',
                    ]);

                if (! $response->successful()) {
                    return $this->fallbackPrices();
                }

                $json = $response->json();

                $rows = data_get($json, 'data')
                    ?? data_get($json, 'result')
                    ?? data_get($json, 'results')
                    ?? [];

                if (! is_array($rows) || empty($rows)) {
                    return $this->fallbackPrices();
                }

                return $this->mapApiPrices($rows);
            } catch (\Throwable $e) {
                report($e);

                return $this->fallbackPrices();
            }
        });
    }

    private function mapApiPrices(array $rows): array
    {
        $wanted = [
            'beras' => ['beras medium', 'beras premium', 'beras'],
            'minyak' => ['minyak goreng', 'minyak goreng curah', 'minyak'],
            'telur' => ['telur ayam ras', 'telur'],
            'gula' => ['gula konsumsi', 'gula pasir', 'gula'],
            'ayam' => ['daging ayam ras', 'ayam'],
            'cabai' => ['cabai rawit merah', 'cabai merah', 'cabai'],
        ];

        $result = [];

        foreach ($rows as $row) {
            $name = strtolower(
                data_get($row, 'komoditas')
                ?? data_get($row, 'commodity')
                ?? data_get($row, 'commodity_name')
                ?? data_get($row, 'nama_komoditas')
                ?? ''
            );

            $price = data_get($row, 'harga')
                ?? data_get($row, 'price')
                ?? data_get($row, 'nilai')
                ?? data_get($row, 'value')
                ?? null;

            $unit = data_get($row, 'satuan')
                ?? data_get($row, 'unit')
                ?? 'kg';

            foreach ($wanted as $key => $keywords) {
                foreach ($keywords as $keyword) {
                    if (str_contains($name, $keyword) && ! isset($result[$key])) {
                        $result[$key] = [
                            'key' => $key,
                            'name' => $this->label($key),
                            'price' => (float) preg_replace('/[^0-9]/', '', (string) $price),
                            'unit' => $unit,
                            'source' => 'API Harga Pangan',
                            'status' => 'live',
                        ];
                    }
                }
            }
        }

        return array_values(array_merge($this->fallbackPrices(), $result));
    }

    private function fallbackPrices(): array
    {
        return [
            [
                'key' => 'beras',
                'name' => 'Beras Medium',
                'price' => 0,
                'unit' => 'kg',
                'source' => 'Belum terhubung API',
                'status' => 'waiting',
            ],
            [
                'key' => 'minyak',
                'name' => 'Minyak Goreng',
                'price' => 0,
                'unit' => 'liter',
                'source' => 'Belum terhubung API',
                'status' => 'waiting',
            ],
            [
                'key' => 'telur',
                'name' => 'Telur Ayam Ras',
                'price' => 0,
                'unit' => 'kg',
                'source' => 'Belum terhubung API',
                'status' => 'waiting',
            ],
            [
                'key' => 'gula',
                'name' => 'Gula Konsumsi',
                'price' => 0,
                'unit' => 'kg',
                'source' => 'Belum terhubung API',
                'status' => 'waiting',
            ],
        ];
    }

    private function label(string $key): string
    {
        return match ($key) {
            'beras' => 'Beras Medium',
            'minyak' => 'Minyak Goreng',
            'telur' => 'Telur Ayam Ras',
            'gula' => 'Gula Konsumsi',
            'ayam' => 'Daging Ayam',
            'cabai' => 'Cabai',
            default => ucfirst($key),
        };
    }
}