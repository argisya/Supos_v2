@php
    $navBadges = ['low_stock' => 0, 'overdue_receivables' => 0];
    try {
        $navBadges = \Illuminate\Support\Facades\Cache::remember('supos_sidebar_badges_v1', 60, function () {
            $lowStock = \App\Models\Product::active()
                ->whereRaw('stock_pcs <= COALESCE(min_stock_box, 10) * GREATEST(box_pcs_ratio, 1)')
                ->count();

            $overdue = \App\Models\OutgoingTransaction::where('payment_status', 'tempo')
                ->whereDate('due_date', '<', now('Asia/Jakarta')->toDateString())
                ->count();

            return [
                'low_stock' => (int) $lowStock,
                'overdue_receivables' => (int) $overdue,
            ];
        });
    } catch (\Throwable $e) {
        // Fallback aman jika tabel belum tersedia saat instalasi awal
    }

    $menuGroups = [
        [
            'heading' => 'Ringkasan Utama',
            'items' => [
                [
                    'label' => 'Dashboard',
                    'route' => 'dashboard.index',
                    'active' => ['dashboard.*'],
                    'icon' => 'dashboard',
                    'badge' => null,
                ],
            ],
        ],
        [
            'heading' => 'Inventori & Katalog',
            'items' => [
                [
                    'label' => 'Master Barang',
                    'route' => 'products.index',
                    'active' => ['products.*', 'categories.*'],
                    'icon' => 'inventory_2',
                    'badge' => null,
                ],
                [
                    'label' => 'Stok Barang',
                    'route' => 'stock.index',
                    'active' => ['stock.*'],
                    'icon' => 'warehouse',
                    'badge' =>
                        $navBadges['low_stock'] > 0
                            ? [
                                'count' => $navBadges['low_stock'],
                                'class' => 'bg-tertiary/15 text-tertiary border-tertiary/30',
                                'title' => 'SKU menipis / habis',
                            ]
                            : null,
                ],
                [
                    'label' => 'Barang Masuk',
                    'route' => 'incoming-goods.index',
                    'active' => ['incoming-goods.*'],
                    'icon' => 'input',
                    'badge' => null,
                ],
                [
                    'label' => 'Barang Keluar',
                    'route' => 'outgoing-goods.index',
                    'active' => ['outgoing-goods.*'],
                    'icon' => 'point_of_sale',
                    'badge' => null,
                ],
            ],
        ],
        [
            'heading' => 'Keuangan & Piutang',
            'items' => [
                [
                    'label' => 'Buku Tagihan',
                    'route' => 'receivables.index',
                    'active' => ['receivables.*'],
                    'icon' => 'receipt_long',
                    'badge' =>
                        $navBadges['overdue_receivables'] > 0
                            ? [
                                'count' => $navBadges['overdue_receivables'],
                                'class' => 'bg-error/15 text-error border-error/30',
                                'title' => 'Faktur piutang melewati jatuh tempo',
                            ]
                            : null,
                ],
                [
                    'label' => 'Kas Masuk',
                    'route' => 'cash-ins.index',
                    'active' => ['cash-ins.*'],
                    'icon' => 'payments',
                    'badge' => null,
                ],
                [
                    'label' => 'Kas Keluar',
                    'route' => 'cash-outs.index',
                    'active' => ['cash-outs.*'],
                    'icon' => 'account_balance_wallet',
                    'badge' => null,
                ],
            ],
        ],
    ];

    $navItems = [
        ['path' => 'dashboard',      'icon' => 'space_dashboard',       'label' => 'Dashboard',      'route' => 'dashboard.index',      'perm' => 'dashboard.view'],
        ['path' => 'master-barang',  'icon' => 'category',              'label' => 'Master Barang',  'route' => 'products.index',       'perm' => 'master-barang.view'],
        ['path' => 'barang-masuk',   'icon' => 'input',                 'label' => 'Barang Masuk',   'route' => 'incoming-goods.index', 'perm' => 'barang-masuk.view'],
        ['path' => 'barang-keluar',  'icon' => 'output',                'label' => 'Barang Keluar',  'route' => 'outgoing-goods.index', 'perm' => 'barang-keluar.view'],
        ['path' => 'stok-barang',    'icon' => 'warehouse',             'label' => 'Stok Barang',    'route' => 'stock.index',          'perm' => 'stok-barang.view'],
        ['path' => 'buku-tagihan',   'icon' => 'receipt_long',          'label' => 'Buku Tagihan',   'route' => 'receivables.index',    'perm' => 'buku-tagihan.view'],
        ['path' => 'kas-masuk',      'icon' => 'payments',              'label' => 'Kas Masuk',      'route' => 'cash-ins.index',       'perm' => 'kas-masuk.view'],
        ['path' => 'kas-keluar',     'icon' => 'account_balance_wallet','label' => 'Kas Keluar',     'route' => 'cash-outs.index',      'perm' => 'kas-keluar.view'],
        ['path' => 'user-access',    'icon' => 'manage_accounts',       'label' => 'User Access',    'route' => 'user-access.index',    'perm' => 'user-access.view'],
    ];

    // Filter by permission
    $navItems = array_filter($navItems, fn ($item) => auth()->user()?->can($item['perm']));

    $currentRoute = match (true) {
        request()->routeIs('dashboard.*')      => 'dashboard',
        request()->routeIs('products.*')       => 'master-barang',
        request()->routeIs('incoming-goods.*') => 'barang-masuk',
        request()->routeIs('outgoing-goods.*') => 'barang-keluar',
        request()->routeIs('stock.*')          => 'stok-barang',
        request()->routeIs('receivables.*')    => 'buku-tagihan',
        request()->routeIs('cash-ins.*')       => 'kas-masuk',
        request()->routeIs('cash-outs.*')      => 'kas-keluar',
        request()->routeIs('user-access.*')    => 'user-access',
        default                                => null,
    };
@endphp

<aside class="fixed left-0 top-0 h-full w-72 bg-surface-container-lowest z-50 flex flex-col justify-between py-space-md shadow-[0_1px_8px_rgba(0,0,0,0.04)] border-r border-outline-variant/40">

    <div class="flex flex-col gap-space-md">

        {{-- ============ BRAND ============ --}}
        <div class="px-margin flex items-center gap-space-sm">
            <div class="w-9 h-9 rounded-xl bg-primary-container/20 flex items-center justify-center text-primary shadow-[0_0_16px_rgba(16,185,129,0.35)]">
                <span class="material-symbols-outlined text-[22px]">inventory_2</span>
            </div>
            <div class="flex flex-col">
                <span class="font-headline-sm text-headline-sm text-on-surface tracking-tight leading-none">GrosirBox <span class="text-primary">PRO</span></span>
                <span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider mt-1">Box-Pcs Engine v2.4</span>
            </div>
        </div>

        {{-- ============ GUDANG ============ --}}
        <div class="px-margin">
            <div class="p-space-sm rounded-xl bg-surface-container-low flex items-center justify-between cursor-pointer hover:bg-surface-container transition-colors">
                <div class="flex items-center gap-space-sm">
                    <div class="w-2 h-2 rounded-full bg-primary animate-pulse"></div>
                    <div class="flex flex-col">
                        <span class="font-label-sm text-label-sm text-on-surface-variant uppercase">Lokasi Gudang</span>
                        <span class="font-headline-sm text-body-md text-on-surface font-semibold">Gudang Utama JKT</span>
                    </div>
                </div>
                <span class="material-symbols-outlined text-on-surface-variant text-[18px]">unfold_more</span>
            </div>
        </div>

        {{-- ============ MODUL OPERASIONAL ============ --}}
        <div class="px-margin pt-space-xs">
            <span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider px-space-xs">Modul Operasional</span>
        </div>

        @php
            $navItems = [
                ['path' => 'dashboard',      'icon' => 'space_dashboard',       'label' => 'Dashboard',          'route' => 'dashboard.index',       'perm' => 'dashboard.view'],
                ['path' => 'master-barang',  'icon' => 'category',              'label' => 'Master Barang',      'route' => 'products.index',        'perm' => 'master-barang.view'],
                ['path' => 'barang-masuk',   'icon' => 'input',                 'label' => 'Barang Masuk',       'route' => 'incoming-goods.index',  'perm' => 'barang-masuk.view'],
                ['path' => 'barang-keluar',  'icon' => 'output',                'label' => 'Barang Keluar',      'route' => 'outgoing-goods.index',  'perm' => 'barang-keluar.view'],
                ['path' => 'stok-barang',    'icon' => 'warehouse',             'label' => 'Stok Barang',        'route' => 'stock.index',           'perm' => 'stok-barang.view'],
                ['path' => 'buku-tagihan',   'icon' => 'receipt_long',          'label' => 'Buku Tagihan',       'route' => 'receivables.index',     'perm' => 'buku-tagihan.view'],
                ['path' => 'kas-masuk',      'icon' => 'payments',              'label' => 'Kas Masuk',          'route' => 'cash-ins.index',        'perm' => 'kas-masuk.view'],
                ['path' => 'kas-keluar',     'icon' => 'account_balance_wallet','label' => 'Kas Keluar',         'route' => 'cash-outs.index',       'perm' => 'kas-keluar.view'],
            ];

            // Filter hanya menu yang user-nya punya permission
            $navItems = array_filter($navItems, fn ($item) => auth()->user()?->can($item['perm']));
        @endphp

        <nav class="px-space-md flex flex-col gap-space-xs overflow-y-auto max-h-[calc(100vh-380px)]">
            @foreach($navItems as $item)
                @php
                    $routePattern = str_replace('.index', '.*', $item['route']);
                    $isActive = request()->routeIs($routePattern);
                @endphp
                <a href="{{ route($item['route']) }}"
                   class="flex items-center gap-space-sm px-space-md py-space-sm rounded-xl transition-all group
                          {{ $isActive
                              ? 'bg-primary-container text-on-primary-container font-semibold shadow-[0_4px_16px_rgba(16,185,129,0.25)]'
                              : 'text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface' }}">
                    <span class="material-symbols-outlined text-[20px] {{ $isActive ? 'text-on-primary-container' : 'text-on-surface-variant group-hover:text-primary' }} transition-colors">
                        {{ $item['icon'] }}
                    </span>
                    <span class="font-body-md text-body-md">{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>

        {{-- ============ ADMINISTRASI (ADMIN ONLY) ============ --}}
        @if(auth()->user()->isAdmin())
            <div class="px-margin pt-space-xs">
                <span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider px-space-xs">Administrasi</span>
            </div>
            @php
                $userAccessActive = request()->routeIs('user-access.*');
            @endphp
            <div class="px-space-md">
                <a href="{{ route('user-access.index') }}"
                   class="flex items-center gap-space-sm px-space-md py-space-sm rounded-xl transition-all group
                          {{ $userAccessActive
                              ? 'bg-primary-container text-on-primary-container font-semibold shadow-[0_4px_16px_rgba(16,185,129,0.25)]'
                              : 'text-on-surface-variant hover:bg-surface-container-high hover:text-on-surface' }}">
                    <span class="material-symbols-outlined text-[20px] {{ $userAccessActive ? 'text-on-primary-container' : 'text-on-surface-variant group-hover:text-primary' }} transition-colors">
                        manage_accounts
                    </span>
                    <span class="font-body-md text-body-md">User Access</span>
                    <span class="ml-auto px-1.5 py-0.5 rounded bg-primary/15 text-primary font-label-sm text-[9px] font-bold uppercase">Admin</span>
                </a>
            </div>
        @endif

    </div>

    {{-- ============ OTORITAS AKUN ============ --}}
    <div class="px-margin pt-space-xs">
        <div class="p-space-sm rounded-xl bg-surface-container-low flex items-center justify-between">
            <div class="flex items-center gap-space-sm">
                <span class="material-symbols-outlined text-primary text-[20px]">shield</span>
                <div class="flex flex-col">
                    <span class="font-label-sm text-label-sm text-on-surface-variant uppercase">Otoritas Akun</span>
                    <span class="font-label-md text-label-md text-on-surface capitalize">{{ auth()->user()->role ?? 'Guest' }}</span>
                </div>
            </div>
            <span class="material-symbols-outlined text-on-surface-variant text-[16px]">lock</span>
        </div>
    </div>

</aside>