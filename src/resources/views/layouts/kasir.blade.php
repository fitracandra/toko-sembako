<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Toko Rizky POS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/pos-ui.css') }}" rel="stylesheet">

    @yield('styles')
</head>
<body>
    <div class="tr-app">
        <aside class="tr-sidebar">
            <div class="tr-sidebar-header">
                <x-logo-toko-rizky :size="42" :light="true" />
            </div>

            <nav class="tr-sidebar-menu">
                <a 
                    href="{{ route('kasir.sales.create') }}" 
                    class="tr-sidebar-link {{ request()->routeIs('kasir.sales.create') ? 'active' : '' }}"
                >
                    <span>🛒</span>
                    <span>Transaksi</span>
                </a>

                <a 
                    href="{{ route('kasir.pending-sales.index') }}" 
                    class="tr-sidebar-link {{ request()->routeIs('kasir.pending-sales.*') ? 'active' : '' }}"
                >
                    <span>⏳</span>
                    <span>Pending</span>
                </a>

                <a 
                    href="{{ route('kasir.sales.history') }}" 
                    class="tr-sidebar-link {{ request()->routeIs('kasir.sales.history') ? 'active' : '' }}"
                >
                    <span>📄</span>
                    <span>Riwayat</span>
                </a>

                <a 
                    href="{{ route('kasir.sales.create') }}" 
                    class="tr-sidebar-link"
                >
                    <span>💵</span>
                    <span>Kasir</span>
                </a>
            </nav>

            <div class="mt-auto pt-4">
                <div class="small text-white-50 mb-2">Login sebagai</div>
                <div class="fw-bold mb-3">{{ auth()->user()->name ?? 'Kasir' }}</div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-light w-100">
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        <header class="tr-topbar">
            <x-logo-toko-rizky :size="36" />

            <div class="text-end">
                <div class="fw-bold small">{{ auth()->user()->name ?? 'Kasir' }}</div>
                <div class="text-muted small">Kasir</div>
            </div>
        </header>

        <main class="tr-main">
            @yield('content')
        </main>

        <nav class="tr-bottom-nav">
            <a 
                href="{{ route('kasir.sales.create') }}" 
                class="{{ request()->routeIs('kasir.sales.create') ? 'active' : '' }}"
            >
                <span>🛒</span>
                Transaksi
            </a>

            <a 
                href="{{ route('kasir.pending-sales.index') }}" 
                class="{{ request()->routeIs('kasir.pending-sales.*') ? 'active' : '' }}"
            >
                <span>⏳</span>
                Pending
            </a>

            <a 
                href="{{ route('kasir.sales.history') }}" 
                class="{{ request()->routeIs('kasir.sales.history') ? 'active' : '' }}"
            >
                <span>📄</span>
                Riwayat
            </a>

            <a href="{{ route('kasir.sales.create') }}">
                <span>💵</span>
                Kasir
            </a>
        </nav>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @yield('scripts')
</body>
</html>