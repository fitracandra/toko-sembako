<?php

namespace App\Filament\Resources\StockMovements\Tables;

use App\Models\StockMovement;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class StockMovementsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(function (Builder $query) {
                return $query->whereIn('stock_movements.id', function ($subQuery) {
                    $subQuery
                        ->selectRaw('MIN(id)')
                        ->from('stock_movements')
                        ->groupByRaw("source, COALESCE(invoice_number, 'legacy-' || id::text)");
                });
            })
            ->columns([
                TextColumn::make('invoice_display')
                    ->label('Invoice')
                    ->state(function (StockMovement $record) {
                        return self::getInvoiceDisplay($record);
                    })
                    ->copyable()
                    ->searchable(query: function ($query, string $search) {
                        return $query
                            ->where('invoice_number', 'like', "%{$search}%")
                            ->orWhere('description', 'like', "%{$search}%");
                    }),

                TextColumn::make('type')
                    ->label('Jenis')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'in' => 'Masuk',
                        'out' => 'Keluar',
                        default => ucfirst($state),
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'in' => 'success',
                        'out' => 'danger',
                        default => 'gray',
                    }),

                TextColumn::make('source')
                    ->label('Sumber')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'restock' => 'Restock',
                        'sale' => 'Penjualan',
                        'mobile_sale' => 'Penjualan Mobile',
                        default => $state ? ucfirst($state) : '-',
                    })
                    ->color(fn (?string $state): string => match ($state) {
                        'restock' => 'info',
                        'sale', 'mobile_sale' => 'warning',
                        default => 'gray',
                    }),

                TextColumn::make('source_name_display')
                    ->label('Keterangan')
                    ->state(function (StockMovement $record) {
                        return self::getSourceNameDisplay($record);
                    })
                    ->searchable(query: function ($query, string $search) {
                        return $query
                            ->where('source_name', 'like', "%{$search}%")
                            ->orWhere('description', 'like', "%{$search}%");
                    }),

                TextColumn::make('items_count')
                    ->label('Jumlah Barang')
                    ->state(function (StockMovement $record) {
                        return self::getRelatedMovements($record)->count() . ' Barang';
                    }),

                TextColumn::make('total_quantity')
                    ->label('Total Stok')
                    ->state(function (StockMovement $record) {
                        $movements = self::getRelatedMovements($record);

                        if ($movements->count() === 1) {
                            $movement = $movements->first();

                            return number_format($movement->quantity, 0, ',', '.') . ' ' . ($movement->product?->unit ?? '');
                        }

                        return 'Lihat detail';
                    }),

                TextColumn::make('user.name')
                    ->label('Petugas')
                    ->placeholder('-')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Tanggal')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                //
            ])
            ->recordActions([
                Action::make('view_history')
                    ->label('Lihat')
                    ->icon('heroicon-o-eye')
                    ->color('info')
                    ->modalHeading(function (StockMovement $record) {
                        return 'Detail Riwayat Stok - ' . self::getInvoiceDisplay($record);
                    })
                    ->modalWidth('6xl')
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Tutup')
                    ->modalContent(function (StockMovement $record) {
                        $movements = self::getRelatedMovements($record);

                        return view('filament.stock-movements.view-history', [
                            'record' => $record,
                            'movements' => $movements,
                            'invoice' => self::getInvoiceDisplay($record),
                            'sourceName' => self::getSourceNameDisplay($record),
                        ]);
                    }),
            ])
            ->toolbarActions([
                //
            ]);
    }

    private static function getRelatedMovements(StockMovement $record)
    {
        return StockMovement::with(['product', 'user'])
            ->when(
                $record->invoice_number,
                function ($query) use ($record) {
                    $query
                        ->where('invoice_number', $record->invoice_number)
                        ->where('source', $record->source);
                },
                function ($query) use ($record) {
                    $query->where('id', $record->id);
                }
            )
            ->orderBy('id')
            ->get();
    }

    private static function getInvoiceDisplay(StockMovement $record): string
    {
        if ($record->invoice_number) {
            return $record->invoice_number;
        }

        $description = $record->description ?? '';

        if (preg_match('/\b(RST|INV)-[0-9]{14}-[0-9]{3}\b/', $description, $matches)) {
            return $matches[0];
        }

        return '-';
    }

    private static function getSourceNameDisplay(StockMovement $record): string
    {
        if ($record->source_name) {
            return $record->source_name;
        }

        $description = $record->description ?? '';

        if ($record->source === 'restock') {
            if (preg_match('/Restock dari\s+(.*?)\s+(invoice|tanggal|\.|$)/i', $description, $matches)) {
                return trim($matches[1]);
            }

            return 'Restock Barang';
        }

        if (in_array($record->source, ['sale', 'mobile_sale'])) {
            return 'Penjualan Kasir';
        }

        return '-';
    }
}