@php
    $user = auth()->user();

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

    $rawMenuGroups = [
        [
            'heading' => 'Ringkasan Utama',
            'items' => [
                [
                    'label' => 'Dashboard',
                    'route' => 'dashboard.index',
                    'active' => ['dashboard.*'],
                    'icon' => 'dashboard',
                    'perm' => 'dashboard.view',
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
                    'perm' => 'master-barang.view',
                    'badge' => null,
                ],
                [
                    'label' => 'Stok Barang',
                    'route' => 'stock.index',
                    'active' => ['stock.*'],
                    'icon' => 'warehouse',
                    'perm' => 'stok-barang.view',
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
                    'perm' => 'barang-masuk.view',
                    'badge' => null,
                ],
                [
                    'label' => 'Barang Keluar',
                    'route' => 'outgoing-goods.index',
                    'active' => ['outgoing-goods.*'],
                    'icon' => 'point_of_sale',
                    'perm' => 'barang-keluar.view',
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
                    'perm' => 'buku-tagihan.view',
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
                    'perm' => 'kas-masuk.view',
                    'badge' => null,
                ],
                [
                    'label' => 'Kas Keluar',
                    'route' => 'cash-outs.index',
                    'active' => ['cash-outs.*'],
                    'icon' => 'account_balance_wallet',
                    'perm' => 'kas-keluar.view',
                    'badge' => null,
                ],
            ],
        ],
        [
            'heading' => 'Administrasi',
            'items' => [
                [
                    'label' => 'User Access',
                    'route' => 'user-access.index',
                    'active' => ['user-access.*'],
                    'icon' => 'manage_accounts',
                    'perm' => 'user-access.view',
                    'badge' => null,
                ],
            ],
        ],
    ];

    $menuGroups = [];
    $firstAllowedRoute = null;
    $isAdmin =
        $user && method_exists($user, 'isAdmin')
            ? $user->isAdmin()
            : strtolower((string) ($user->role ?? '')) === 'admin';

    foreach ($rawMenuGroups as $group) {
        $allowedItems = array_values(
            array_filter($group['items'], function ($item) use ($user, $isAdmin) {
                if (!\Illuminate\Support\Facades\Route::has($item['route'])) {
                    return false;
                }
                if (!$user) {
                    return false;
                }
                if ($item['perm'] === 'user-access.view' && $isAdmin) {
                    return true;
                }
                return $user->can($item['perm']);
            }),
        );

        if (count($allowedItems) > 0) {
            if ($firstAllowedRoute === null) {
                $firstAllowedRoute = $allowedItems[0]['route'];
            }
            $group['items'] = $allowedItems;
            $menuGroups[] = $group;
        }
    }

    $hasProfileErrors = $errors->hasAny(['name', 'email', 'current_password', 'password']);
@endphp

<aside id="appSidebar" aria-label="Navigasi Utama"
    class="fixed inset-y-0 left-0 z-50 w-72 -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-out bg-surface-container-low border-r border-outline-variant/15 flex flex-col justify-between select-none print:hidden">

    {{-- Brand Header & Navigation --}}
    <div class="flex flex-col min-h-0 flex-1">
        <div class="h-16 px-space-lg flex items-center justify-between border-b border-outline-variant/15 shrink-0">
            <a href="{{ $firstAllowedRoute ? route($firstAllowedRoute) : '#' }}"
                class="flex items-center gap-3 min-w-0 group">
                <div
                    class="w-10 h-10 rounded-xl bg-primary/15 border border-primary/25 flex items-center justify-center text-primary shadow-[0_0_20px_rgba(16,185,129,0.2)] group-hover:scale-105 transition-transform shrink-0">
                    <span class="material-symbols-outlined text-[24px]">storefront</span>
                </div>
                <div class="flex flex-col min-w-0">
                    <div class="flex items-center gap-1.5">
                        <span
                            class="font-headline-lg text-headline-sm font-extrabold tracking-tight text-on-surface leading-none">
                            SUPOS
                        </span>
                        <span
                            class="px-1.5 py-0.5 rounded bg-primary/15 text-primary font-label-sm text-[10px] font-bold tracking-wider">
                            GROSIR
                        </span>
                    </div>
                    <span
                        class="font-label-sm text-label-sm text-on-surface-variant tracking-widest uppercase mt-1 truncate">
                        Sinar Utama
                    </span>
                </div>
            </a>

            <button id="mobileNavClose" type="button" aria-label="Tutup menu navigasi"
                class="lg:hidden w-9 h-9 rounded-xl bg-surface-container hover:bg-surface-container-high text-on-surface-variant hover:text-on-surface flex items-center justify-center transition-colors cursor-pointer">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>

        {{-- Navigation Groups --}}
        <nav class="flex-1 overflow-y-auto px-space-md py-3">
            @foreach ($menuGroups as $group)
                @if (!empty($group['items']))
                    <div
                        class="space-y-0.5 {{ !$loop->first ? 'mt-4 pt-3.5 border-t border-outline-variant/15' : '' }}">
                        <div
                            class="px-3 pb-1 font-label-sm text-[11px] font-bold uppercase tracking-wider text-on-surface-variant/70">
                            {{ $group['heading'] }}
                        </div>

                        @foreach ($group['items'] as $item)
                            @php
                                $isActive = request()->routeIs($item['active']);
                            @endphp
                            <a href="{{ route($item['route']) }}"
                                @if ($isActive) aria-current="page" @endif
                                class="group relative flex items-center justify-between gap-2.5 px-3 py-2 rounded-xl font-headline-sm text-body-sm transition-all
                                      {{ $isActive
                                          ? 'bg-primary/15 text-primary font-bold shadow-xs'
                                          : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface font-medium' }}">

                                @if ($isActive)
                                    <span
                                        class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-6 rounded-r-full bg-primary"></span>
                                @endif

                                <div class="flex items-center gap-3 min-w-0">
                                    <span
                                        class="material-symbols-outlined text-[20px] shrink-0 transition-colors {{ $isActive ? 'text-primary' : 'text-on-surface-variant group-hover:text-on-surface' }}">
                                        {{ $item['icon'] }}
                                    </span>
                                    <span class="truncate">{{ $item['label'] }}</span>
                                </div>

                                @if (!empty($item['badge']))
                                    <span title="{{ $item['badge']['title'] }}"
                                        class="px-2 py-0.5 rounded-full border font-label-sm text-[11px] font-bold leading-none shrink-0 {{ $item['badge']['class'] }}">
                                        {{ $item['badge']['count'] }}
                                    </span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                @endif
            @endforeach
        </nav>
    </div>

    {{-- Footer Profile Trigger Card --}}
    <div class="p-3 border-t border-outline-variant/15 shrink-0">
        <button type="button" id="sidebarProfileTrigger" aria-expanded="false" aria-haspopup="true"
            class="w-full p-2.5 rounded-xl bg-surface-container hover:bg-surface-container-high border border-outline-variant/20 hover:border-primary/40 flex items-center justify-between gap-2.5 transition-all cursor-pointer text-left group">
            <div class="flex items-center gap-2.5 min-w-0">
                <div
                    class="w-9 h-9 rounded-xl bg-primary/15 border border-primary/25 text-primary flex items-center justify-center font-headline-sm text-body-sm font-extrabold uppercase shrink-0">
                    {{ mb_substr($user->name ?? 'U', 0, 1) }}
                </div>
                <div class="flex flex-col min-w-0">
                    <span class="font-label-md text-label-md text-on-surface font-semibold truncate leading-tight">
                        {{ $user->name ?? 'Pengguna' }}
                    </span>
                    <span
                        class="font-label-sm text-[11px] text-on-surface-variant uppercase tracking-wider truncate mt-0.5">
                        {{ $user->role ?? 'Guest' }}
                    </span>
                </div>
            </div>

            <span
                class="material-symbols-outlined text-[19px] text-on-surface-variant group-hover:text-primary transition-colors shrink-0">
                unfold_more
            </span>
        </button>
    </div>
</aside>

{{-- Popover Menu Profil --}}
<div id="sidebarProfileMenu" style="display: none; position: fixed; z-index: 9999; border-radius: 16px;"
    class="w-64 bg-surface-container-lowest border border-outline-variant/45 shadow-2xl overflow-hidden select-none">

    <div class="p-3.5 border-b border-outline-variant/25 bg-surface-container">
        <div class="flex items-center gap-2.5">
            <div
                class="w-9 h-9 rounded-xl bg-primary/15 border border-primary/30 text-primary flex items-center justify-center font-headline-sm text-body-sm font-extrabold uppercase shrink-0">
                {{ mb_substr($user->name ?? 'U', 0, 1) }}
            </div>
            <div class="min-w-0 flex-1">
                <p class="font-headline-sm text-body-sm font-bold text-on-surface truncate leading-tight">
                    {{ $user->name ?? 'Pengguna' }}
                </p>
                <p class="font-label-sm text-[11px] text-on-surface-variant truncate mt-0.5">
                    {{ $user->email ?? '-' }}
                </p>
            </div>
        </div>
        <div class="mt-2.5 pt-2 border-t border-outline-variant/15 flex items-center justify-between">
            <span
                class="px-2 py-0.5 rounded-md bg-primary/15 border border-primary/25 text-primary font-label-sm text-[10px] font-bold uppercase tracking-wider">
                {{ $user->role ?? 'Guest' }}
            </span>
            <span class="inline-flex items-center gap-1 font-label-sm text-[11px] text-on-surface-variant">
                <span class="w-1.5 h-1.5 rounded-full bg-primary animate-pulse"></span>
                Sesi Aktif
            </span>
        </div>
    </div>

    <div class="p-1.5 space-y-1 bg-surface-container-lowest">
        @if (\Illuminate\Support\Facades\Route::has('profile.edit'))
            <a href="{{ route('profile.edit') }}"
                class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-body-sm font-semibold text-on-surface hover:bg-surface-container transition-colors">
                <span class="material-symbols-outlined text-[19px] text-primary">person_edit</span>
                <span>Edit Profil & Password</span>
            </a>
        @else
            <button type="button" id="openProfileModalBtn"
                class="w-full flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-body-sm font-semibold text-on-surface hover:bg-surface-container transition-colors cursor-pointer text-left">
                <span class="material-symbols-outlined text-[19px] text-primary">person_edit</span>
                <span>Edit Profil & Password</span>
            </button>
        @endif

        @if (\Illuminate\Support\Facades\Route::has('logout'))
            <div class="pt-1 border-t border-outline-variant/20">
                <button type="button" id="openLogoutConfirmBtn"
                    class="w-full flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-body-sm font-semibold text-error hover:bg-error/10 transition-colors cursor-pointer text-left">
                    <span class="material-symbols-outlined text-[19px]">logout</span>
                    <span>Keluar (Logout)</span>
                </button>
            </div>
        @endif
    </div>
</div>

{{-- Modal Konfirmasi Logout --}}
@if (\Illuminate\Support\Facades\Route::has('logout'))
    <div id="sidebarLogoutModal" role="dialog" aria-modal="true" aria-labelledby="logoutModalTitle"
        style="display: none; position: fixed; inset: 0; z-index: 10050; background-color: rgba(15, 23, 42, 0.55); backdrop-filter: blur(2px); align-items: center; justify-content: center; padding: 16px;">
        <div style="width: 100%; max-width: 440px; border-radius: 20px; padding: 24px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35);"
            class="bg-surface-container-lowest border border-outline-variant/20">
            <div style="width: 44px; height: 44px; border-radius: 12px;"
                class="bg-error/15 text-error flex items-center justify-center">
                <span class="material-symbols-outlined text-[22px]">logout</span>
            </div>

            <h3 id="logoutModalTitle"
                class="mt-4 font-headline-md text-title-md font-bold text-on-surface tracking-tight">
                Keluar dari Akun?
            </h3>
            <p class="mt-2 font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                Anda akan mengakhiri sesi aktif sebagai <span
                    class="font-semibold text-on-surface">{{ $user->name ?? 'Pengguna' }}</span>. Pastikan seluruh
                transaksi telah tersimpan sebelum keluar.
            </p>

            <form method="POST" action="{{ route('logout') }}" class="mt-6 flex items-center justify-end gap-2.5">
                @csrf
                <button type="button" id="cancelLogoutModalBtn"
                    class="px-4 py-2.5 rounded-xl bg-surface-container hover:bg-surface-container-high text-body-sm font-semibold text-on-surface transition-colors cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                    class="px-5 py-2.5 rounded-xl bg-error hover:opacity-95 text-on-error text-body-sm font-bold shadow-xs transition-opacity cursor-pointer">
                    Ya, Keluar
                </button>
            </form>
        </div>
    </div>
@endif

{{-- Modal Edit Profil & Ubah Password --}}
@if (!\Illuminate\Support\Facades\Route::has('profile.edit') && $user)
    <div id="sidebarProfileModal" data-auto-open="{{ $hasProfileErrors ? '1' : '0' }}" role="dialog" aria-modal="true"
        aria-labelledby="profileModalTitle"
        style="display: {{ $hasProfileErrors ? 'flex' : 'none' }}; position: fixed; inset: 0; z-index: 10040; background-color: rgba(15, 23, 42, 0.55); backdrop-filter: blur(2px); align-items: center; justify-content: center; padding: 16px; overflow-y: auto;">
        <div style="width: 100%; max-width: 460px; border-radius: 20px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35); margin: auto;"
            class="bg-surface-container-lowest border border-outline-variant/25 overflow-hidden">
            <div
                class="px-6 py-4 border-b border-outline-variant/20 bg-surface-container flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <div
                        class="w-9 h-9 rounded-xl bg-primary/15 border border-primary/25 text-primary flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">person_edit</span>
                    </div>
                    <div>
                        <h3 id="profileModalTitle" class="font-headline-sm text-body-md font-bold text-on-surface">
                            Edit Profil Akun</h3>
                        <p class="font-label-sm text-[11px] text-on-surface-variant">Perbarui identitas & kata sandi
                            Anda</p>
                    </div>
                </div>
                <button type="button" id="closeProfileModalBtn"
                    class="w-8 h-8 rounded-lg bg-surface-container-high hover:bg-surface-container-highest text-on-surface-variant flex items-center justify-center cursor-pointer">
                    <span class="material-symbols-outlined text-[18px]">close</span>
                </button>
            </div>

            <form method="POST"
                action="{{ \Illuminate\Support\Facades\Route::has('profile.update') ? route('profile.update') : url('/profile') }}"
                class="p-6 space-y-4">
                @csrf
                @method('PATCH')

                <div>
                    <label class="block font-label-sm text-label-sm font-semibold text-on-surface-variant mb-1.5">
                        Nama Lengkap
                    </label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                        class="w-full px-3.5 py-2.5 rounded-xl bg-surface-container border {{ $errors->has('name') ? 'border-error' : 'border-outline-variant/30' }} text-body-sm text-on-surface focus:outline-none focus:border-primary">
                    @error('name')
                        <p class="mt-1 font-label-sm text-xs text-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block font-label-sm text-label-sm font-semibold text-on-surface-variant mb-1.5">
                        Email Login
                    </label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                        class="w-full px-3.5 py-2.5 rounded-xl bg-surface-container border {{ $errors->has('email') ? 'border-error' : 'border-outline-variant/30' }} text-body-sm text-on-surface focus:outline-none focus:border-primary">
                    @error('email')
                        <p class="mt-1 font-label-sm text-xs text-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-2 border-t border-outline-variant/20 space-y-3">
                    <p class="font-label-sm text-[11px] font-bold uppercase tracking-wider text-on-surface-variant">
                        Ubah Password (Opsional)
                    </p>

                    {{-- Password Saat Ini --}}
                    <div>
                        <label for="profileCurrentPassword"
                            class="block font-label-sm text-label-sm text-on-surface-variant mb-1">
                            Password Saat Ini <span class="text-on-surface-variant/70">(Wajib jika mengubah
                                password)</span>
                        </label>
                        <div style="position: relative; display: flex; align-items: center;">
                            <input id="profileCurrentPassword" type="password" name="current_password"
                                placeholder="Masukkan password lama Anda" style="padding-right: 42px;"
                                class="w-full px-3.5 py-2.5 rounded-xl bg-surface-container border {{ $errors->has('current_password') ? 'border-error' : 'border-outline-variant/30' }} text-body-sm text-on-surface focus:outline-none focus:border-primary">
                            <button type="button" data-toggle-password="profileCurrentPassword"
                                aria-label="Tampilkan atau sembunyikan password saat ini"
                                style="position: absolute; right: 8px; top: 50%; transform: translateY(-50%); width: 32px; height: 32px;"
                                class="rounded-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high flex items-center justify-center transition-colors cursor-pointer">
                                <span class="material-symbols-outlined text-[19px]">visibility</span>
                            </button>
                        </div>
                        @error('current_password')
                            <p class="mt-1 font-label-sm text-xs text-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password Baru --}}
                    <div>
                        <label for="profileNewPassword"
                            class="block font-label-sm text-label-sm text-on-surface-variant mb-1">
                            Password Baru
                        </label>
                        <div style="position: relative; display: flex; align-items: center;">
                            <input id="profileNewPassword" type="password" name="password"
                                placeholder="Minimal 6 karakter" style="padding-right: 42px;"
                                class="w-full px-3.5 py-2.5 rounded-xl bg-surface-container border {{ $errors->has('password') ? 'border-error' : 'border-outline-variant/30' }} text-body-sm text-on-surface focus:outline-none focus:border-primary">
                            <button type="button" data-toggle-password="profileNewPassword"
                                aria-label="Tampilkan atau sembunyikan password baru"
                                style="position: absolute; right: 8px; top: 50%; transform: translateY(-50%); width: 32px; height: 32px;"
                                class="rounded-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high flex items-center justify-center transition-colors cursor-pointer">
                                <span class="material-symbols-outlined text-[19px]">visibility</span>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-1 font-label-sm text-xs text-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Konfirmasi Password Baru --}}
                    <div>
                        <label for="profileConfirmPassword"
                            class="block font-label-sm text-label-sm text-on-surface-variant mb-1">
                            Konfirmasi Password Baru
                        </label>
                        <div style="position: relative; display: flex; align-items: center;">
                            <input id="profileConfirmPassword" type="password" name="password_confirmation"
                                placeholder="Ulangi password baru" style="padding-right: 42px;"
                                class="w-full px-3.5 py-2.5 rounded-xl bg-surface-container border border-outline-variant/30 text-body-sm text-on-surface focus:outline-none focus:border-primary">
                            <button type="button" data-toggle-password="profileConfirmPassword"
                                aria-label="Tampilkan atau sembunyikan konfirmasi password"
                                style="position: absolute; right: 8px; top: 50%; transform: translateY(-50%); width: 32px; height: 32px;"
                                class="rounded-lg text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high flex items-center justify-center transition-colors cursor-pointer">
                                <span class="material-symbols-outlined text-[19px]">visibility</span>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="pt-2 flex items-center justify-end gap-2.5">
                    <button type="button" id="cancelProfileModalBtn"
                        class="px-4 py-2.5 rounded-xl bg-surface-container hover:bg-surface-container-high text-body-sm font-semibold text-on-surface transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-primary text-on-primary text-body-sm font-bold hover:opacity-95 transition-opacity cursor-pointer">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endif

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const trigger = document.getElementById('sidebarProfileTrigger');
        const menu = document.getElementById('sidebarProfileMenu');
        const profileModal = document.getElementById('sidebarProfileModal');
        const logoutModal = document.getElementById('sidebarLogoutModal');
        const mobileNavClose = document.getElementById('mobileNavClose');

        if (menu) document.body.appendChild(menu);
        if (profileModal) document.body.appendChild(profileModal);
        if (logoutModal) document.body.appendChild(logoutModal);

        // Kunci scroll body jika modal auto-open karena error validasi
        if (profileModal && profileModal.getAttribute('data-auto-open') === '1') {
            document.body.style.overflow = 'hidden';
        }

        const closeMobileDrawerIfOpen = () => {
            if (window.innerWidth < 1024 && mobileNavClose) {
                mobileNavClose.click();
            }
        };

        let isMenuOpen = false;

        const positionMenu = () => {
            if (!trigger || !menu) return;
            const rect = trigger.getBoundingClientRect();
            menu.style.left = rect.left + 'px';
            menu.style.width = rect.width + 'px';
            menu.style.top = 'auto';
            menu.style.bottom = (window.innerHeight - rect.top + 8) + 'px';
        };

        const openMenu = () => {
            if (!menu || !trigger) return;
            menu.style.display = 'block';
            positionMenu();
            isMenuOpen = true;
            trigger.setAttribute('aria-expanded', 'true');
        };

        const closeMenu = () => {
            if (!menu || !trigger) return;
            menu.style.display = 'none';
            isMenuOpen = false;
            trigger.setAttribute('aria-expanded', 'false');
        };

        if (trigger && menu) {
            trigger.addEventListener('click', (e) => {
                e.stopPropagation();
                isMenuOpen ? closeMenu() : openMenu();
            });

            window.addEventListener('resize', () => {
                if (isMenuOpen) positionMenu();
            });

            document.addEventListener('click', (e) => {
                if (isMenuOpen && !menu.contains(e.target) && !trigger.contains(e.target)) {
                    closeMenu();
                }
            });
        }

        // Toggle Show/Hide Password
        document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const targetId = btn.getAttribute('data-toggle-password');
                const input = document.getElementById(targetId);
                const icon = btn.querySelector('.material-symbols-outlined');
                if (!input || !icon) return;

                const isHidden = input.type === 'password';
                input.type = isHidden ? 'text' : 'password';
                icon.textContent = isHidden ? 'visibility_off' : 'visibility';
            });
        });

        const resetPasswordVisibility = () => {
            document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
                const targetId = btn.getAttribute('data-toggle-password');
                const input = document.getElementById(targetId);
                const icon = btn.querySelector('.material-symbols-outlined');
                if (input) input.type = 'password';
                if (icon) icon.textContent = 'visibility';
            });
        };

        // Modal Edit Profil
        const openModalBtn = document.getElementById('openProfileModalBtn');
        const closeModalBtn = document.getElementById('closeProfileModalBtn');
        const cancelModalBtn = document.getElementById('cancelProfileModalBtn');

        const closeProfileModal = () => {
            if (profileModal) {
                profileModal.style.display = 'none';
                document.body.style.overflow = '';
                resetPasswordVisibility();
            }
        };

        if (openModalBtn && profileModal) {
            openModalBtn.addEventListener('click', () => {
                closeMenu();
                closeMobileDrawerIfOpen();
                profileModal.style.display = 'flex';
                document.body.style.overflow = 'hidden';
            });
            closeModalBtn?.addEventListener('click', closeProfileModal);
            cancelModalBtn?.addEventListener('click', closeProfileModal);
            profileModal.addEventListener('click', (e) => {
                if (e.target === profileModal) closeProfileModal();
            });
        }

        // Modal Konfirmasi Logout
        const openLogoutBtn = document.getElementById('openLogoutConfirmBtn');
        const cancelLogoutBtn = document.getElementById('cancelLogoutModalBtn');

        const closeLogoutModal = () => {
            if (logoutModal) {
                logoutModal.style.display = 'none';
                document.body.style.overflow = '';
            }
        };

        if (openLogoutBtn && logoutModal) {
            openLogoutBtn.addEventListener('click', () => {
                closeMenu();
                closeMobileDrawerIfOpen();
                logoutModal.style.display = 'flex';
                document.body.style.overflow = 'hidden';
            });
            cancelLogoutBtn?.addEventListener('click', closeLogoutModal);
            logoutModal.addEventListener('click', (e) => {
                if (e.target === logoutModal) closeLogoutModal();
            });
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                if (isMenuOpen) closeMenu();
                closeProfileModal();
                closeLogoutModal();
            }
        });
    });
</script>