<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Toko Sembako Rizky</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        :root {
            --green: #16a34a;
            --green-dark: #15803d;
            --yellow: #facc15;
            --orange: #fb923c;
            --blue: #38bdf8;
            --dark: #0f172a;
            --muted: #64748b;
            --soft: #f8fafc;
            --white: #ffffff;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: var(--soft);
            color: var(--dark);
        }

        a {
            text-decoration: none;
        }

        .navbar {
            position: sticky;
            top: 0;
            z-index: 10;
            background: rgba(255,255,255,0.92);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid #e2e8f0;
        }

        .nav-inner {
            max-width: 1180px;
            margin: auto;
            padding: 14px 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 800;
            font-size: 20px;
            color: var(--dark);
        }

        .brand-logo {
            width: 42px;
            height: 42px;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--green), var(--yellow));
            display: grid;
            place-items: center;
            color: white;
            font-weight: 900;
            box-shadow: 0 12px 30px rgba(22,163,74,0.25);
        }

        .nav-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .btn {
            display: inline-block;
            padding: 11px 16px;
            border-radius: 999px;
            font-weight: 700;
            border: none;
            cursor: pointer;
        }

        .btn-green {
            color: white;
            background: linear-gradient(135deg, #22c55e, #16a34a);
            box-shadow: 0 12px 30px rgba(22,163,74,0.25);
        }

        .btn-dark {
            color: white;
            background: #0f172a;
        }

        .btn-soft {
            color: var(--dark);
            background: #e2e8f0;
        }

        .hero {
            max-width: 1180px;
            margin: auto;
            padding: 70px 18px 35px;
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            gap: 36px;
            align-items: center;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #dcfce7;
            color: var(--green-dark);
            padding: 8px 13px;
            border-radius: 999px;
            font-weight: 700;
            font-size: 14px;
        }

        .hero h1 {
            font-size: clamp(38px, 5vw, 66px);
            line-height: 1.03;
            margin: 18px 0;
            letter-spacing: -1.8px;
        }

        .hero p {
            font-size: 18px;
            color: var(--muted);
            line-height: 1.7;
            max-width: 600px;
        }

        .hero-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 25px;
        }

        .hero-card {
            background: radial-gradient(circle at top left, #fef3c7, #ffffff 45%, #dcfce7);
            border: 1px solid #e2e8f0;
            padding: 24px;
            border-radius: 32px;
            box-shadow: 0 30px 80px rgba(15,23,42,0.12);
        }

        .store-box {
            background: white;
            border-radius: 24px;
            padding: 22px;
            border: 1px solid #e2e8f0;
        }

        .store-title {
            font-size: 24px;
            font-weight: 900;
            margin: 0 0 8px;
        }

        .store-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin-top: 18px;
        }

        .mini-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 16px;
        }

        .mini-card strong {
            display: block;
            font-size: 22px;
            margin-bottom: 4px;
        }

        .section {
            max-width: 1180px;
            margin: auto;
            padding: 40px 18px;
        }

        .section-head {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            align-items: end;
            margin-bottom: 18px;
        }

        .section h2 {
            font-size: 34px;
            margin: 0;
            letter-spacing: -0.8px;
        }

        .section-desc {
            color: var(--muted);
            margin: 8px 0 0;
        }

        .price-panel {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 30px;
            padding: 22px;
            box-shadow: 0 20px 60px rgba(15,23,42,0.08);
        }

        .price-info {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            color: var(--muted);
            font-size: 14px;
            margin-bottom: 18px;
        }

        .price-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
        }

        .price-card {
            border-radius: 24px;
            padding: 18px;
            background: linear-gradient(180deg, #f8fafc, #ffffff);
            border: 1px solid #e2e8f0;
            position: relative;
            overflow: hidden;
        }

        .price-card::after {
            content: "";
            position: absolute;
            width: 90px;
            height: 90px;
            right: -35px;
            top: -35px;
            background: rgba(34,197,94,0.15);
            border-radius: 999px;
        }

        .price-icon {
            font-size: 28px;
            margin-bottom: 12px;
        }

        .price-name {
            font-weight: 800;
            margin-bottom: 8px;
        }

        .price-value {
            font-size: 26px;
            font-weight: 900;
            color: var(--green-dark);
        }

        .price-unit {
            color: var(--muted);
            font-size: 13px;
            margin-top: 4px;
        }

        .price-source {
            display: inline-block;
            margin-top: 10px;
            font-size: 12px;
            color: #0369a1;
            background: #e0f2fe;
            padding: 5px 9px;
            border-radius: 999px;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
        }

        .feature-card {
            background: white;
            padding: 24px;
            border-radius: 26px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 16px 50px rgba(15,23,42,0.06);
        }

        .feature-card h3 {
            margin: 10px 0 8px;
            font-size: 20px;
        }

        .feature-card p {
            margin: 0;
            color: var(--muted);
            line-height: 1.6;
        }

        .cta {
            background: linear-gradient(135deg, #16a34a, #0f172a);
            color: white;
            border-radius: 32px;
            padding: 36px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 22px;
            flex-wrap: wrap;
        }

        .cta h2 {
            color: white;
        }

        .cta p {
            color: #dcfce7;
            max-width: 620px;
        }

        .footer {
            text-align: center;
            padding: 28px 18px;
            color: var(--muted);
        }

        @media (max-width: 900px) {
            .hero {
                grid-template-columns: 1fr;
                padding-top: 38px;
            }

            .price-grid,
            .features {
                grid-template-columns: repeat(2, 1fr);
            }

            .nav-inner {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        @media (max-width: 560px) {
            .price-grid,
            .features,
            .store-grid {
                grid-template-columns: 1fr;
            }

            .btn {
                width: 100%;
                text-align: center;
            }

            .nav-actions {
                width: 100%;
            }
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="nav-inner">
        <a href="{{ route('compro.index') }}" class="brand">
            <div class="brand-logo">R</div>
            <span>Toko Sembako Rizky</span>
        </a>

        <div class="nav-actions">
            <a href="{{ url('/kasir') }}" class="btn btn-green">Masuk Kasir</a>
            <a href="{{ url('/admin') }}" class="btn btn-dark">Admin</a>
        </div>
    </div>
</nav>

<section class="hero">
    <div>
        <div class="badge">🛒 Sembako harian, praktis, dan terpercaya</div>
        <h1>Belanja kebutuhan pokok jadi lebih mudah.</h1>
        <p>
            Toko Sembako Rizky menyediakan kebutuhan harian seperti beras, minyak,
            telur, gula, dan produk rumah tangga lainnya dengan pelayanan cepat,
            harga bersaing, serta sistem kasir digital yang rapi.
        </p>

        <div class="hero-actions">
            <a href="#harga" class="btn btn-green">Cek Harga Pangan</a>
            <a href="{{ url('/kasir') }}" class="btn btn-soft">Buka Web Kasir</a>
        </div>
    </div>

    <div class="hero-card">
        <div class="store-box">
            <p class="store-title">Toko Sembako Rizky</p>
            <p style="color:#64748b; line-height:1.6; margin:0;">
                Pusat kebutuhan pokok untuk keluarga, warung, dan usaha kecil.
                Sistem kami mendukung pencatatan stok, transaksi, piutang, dan laporan.
            </p>

            <div class="store-grid">
                <div class="mini-card">
                    <strong>24/7</strong>
                    <span>Data sistem tersimpan rapi</span>
                </div>
                <div class="mini-card">
                    <strong>API</strong>
                    <span>Siap mobile dan online</span>
                </div>
                <div class="mini-card">
                    <strong>Stok</strong>
                    <span>Barang lebih mudah dipantau</span>
                </div>
                <div class="mini-card">
                    <strong>Nota</strong>
                    <span>Transaksi bisa dicetak</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section" id="harga">
    <div class="section-head">
        <div>
            <h2>Harga Pangan Terkini</h2>
            <p class="section-desc">
                Informasi harga pangan di wilayah Banten / Tangerang. Data akan otomatis diperbarui dari API jika API key sudah dipasang.
            </p>
        </div>
    </div>

    <div class="price-panel">
        <div class="price-info">
            <span id="priceLocation">Lokasi: Kabupaten Tangerang, Banten</span>
            <span id="priceUpdated">Memuat data...</span>
        </div>

        <div class="price-grid" id="priceGrid">
            @foreach($prices as $price)
                <div class="price-card">
                    <div class="price-icon">
                        @if($price['key'] === 'beras') 🍚
                        @elseif($price['key'] === 'minyak') 🛢️
                        @elseif($price['key'] === 'telur') 🥚
                        @elseif($price['key'] === 'gula') 🍬
                        @elseif($price['key'] === 'ayam') 🍗
                        @else 🌶️
                        @endif
                    </div>

                    <div class="price-name">{{ $price['name'] }}</div>

                    <div class="price-value">
                        @if($price['price'] > 0)
                            Rp {{ number_format($price['price'], 0, ',', '.') }}
                        @else
                            -
                        @endif
                    </div>

                    <div class="price-unit">per {{ $price['unit'] }}</div>
                    <span class="price-source">{{ $price['source'] }}</span>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="section">
    <div class="section-head">
        <div>
            <h2>Kenapa Toko Kami?</h2>
            <p class="section-desc">Pelayanan rapi dengan dukungan sistem digital.</p>
        </div>
    </div>

    <div class="features">
        <div class="feature-card">
            <div style="font-size:34px;">🛍️</div>
            <h3>Produk Harian Lengkap</h3>
            <p>Beras, minyak, telur, gula, mie instan, bumbu dapur, dan kebutuhan rumah tangga lainnya.</p>
        </div>

        <div class="feature-card">
            <div style="font-size:34px;">📦</div>
            <h3>Stok Terpantau</h3>
            <p>Barang masuk dan keluar dicatat melalui sistem agar stok lebih mudah dikontrol.</p>
        </div>

        <div class="feature-card">
            <div style="font-size:34px;">🧾</div>
            <h3>Transaksi Rapi</h3>
            <p>Setiap penjualan tersimpan sebagai riwayat dan bisa dilihat kembali melalui nota digital.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="cta">
        <div>
            <h2>Kelola toko lebih mudah dengan sistem digital.</h2>
            <p>
                Kasir dapat mencatat transaksi, admin dapat memantau barang, stok,
                pelanggan, piutang, dan laporan melalui sistem yang sama.
            </p>
        </div>

        <div>
            <a href="{{ url('/kasir') }}" class="btn btn-green">Masuk Kasir</a>
            <a href="{{ url('/admin') }}" class="btn btn-soft">Masuk Admin</a>
        </div>
    </div>
</section>

<footer class="footer">
    © {{ date('Y') }} Toko Sembako Rizky. Semua hak dilindungi.
</footer>

<script>
    function formatRupiah(value) {
        if (!value || value <= 0) {
            return '-';
        }

        return 'Rp ' + Number(value).toLocaleString('id-ID');
    }

    function iconByKey(key) {
        const icons = {
            beras: '🍚',
            minyak: '🛢️',
            telur: '🥚',
            gula: '🍬',
            ayam: '🍗',
            cabai: '🌶️'
        };

        return icons[key] || '🛒';
    }

    function renderPrices(prices) {
        const grid = document.getElementById('priceGrid');

        grid.innerHTML = prices.map(price => `
            <div class="price-card">
                <div class="price-icon">${iconByKey(price.key)}</div>
                <div class="price-name">${price.name}</div>
                <div class="price-value">${formatRupiah(price.price)}</div>
                <div class="price-unit">per ${price.unit}</div>
                <span class="price-source">${price.source}</span>
            </div>
        `).join('');
    }

    async function loadPrices() {
        try {
            const response = await fetch('/api/compro/prices', {
                headers: {
                    'Accept': 'application/json'
                }
            });

            const data = await response.json();

            document.getElementById('priceLocation').innerText = 'Lokasi: ' + data.location;
            document.getElementById('priceUpdated').innerText = 'Update: ' + data.updated_at;

            renderPrices(data.prices);
        } catch (error) {
            document.getElementById('priceUpdated').innerText = 'Gagal memuat harga terbaru';
        }
    }

    loadPrices();
    setInterval(loadPrices, 60000);
</script>

</body>
</html>