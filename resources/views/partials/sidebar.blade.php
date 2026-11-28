<aside class="side" aria-label="Navigasi utama Atlan.co">
    <div class="brand">Bran <span>atlan.co</span></div>

    <nav class="side-navigation" aria-label="Menu utama">
        <a
            class="nav-link {{ request()->routeIs('orders.index', 'reports.index') ? 'active' : '' }}"
            href="{{ route('orders.index') }}"
            @if(request()->routeIs('orders.index', 'reports.index')) aria-current="page" @endif
        >
            <span class="nav-icon" aria-hidden="true">▦</span>
            <span>Laporan Keuangan</span>
        </a>

        <a
            class="nav-link {{ request()->routeIs('orders.profit') ? 'active' : '' }}"
            href="{{ route('orders.profit') }}"
            @if(request()->routeIs('orders.profit')) aria-current="page" @endif
        >
            <span class="nav-icon" aria-hidden="true">◷</span>
            <span>Pesanan &amp; Profit</span>
        </a>

        <a
            class="nav-link {{ request()->routeIs('brand.products.index', 'products.index') ? 'active' : '' }}"
            href="{{ route('brand.products.index') }}"
            @if(request()->routeIs('brand.products.index', 'products.index')) aria-current="page" @endif
        >
            <span class="nav-icon" aria-hidden="true">▧</span>
            <span>Kelola Produk</span>
        </a>
    </nav>

    <div class="side-spacer" aria-hidden="true"></div>

    @include('partials.logout-button')
</aside>
