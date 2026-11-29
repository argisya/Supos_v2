<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login - SUPOS | Sinar Utama</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('icon.svg') }}">

    {{-- FOUC prevention --}}
    <script>
        (function() {
            try {
                var saved = localStorage.getItem('theme');
                var isDark = saved === null ? true : saved === 'dark';
                if (isDark) document.documentElement.classList.add('dark');
            } catch (e) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap"
        rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    class="bg-background font-body-md text-body-md text-on-surface antialiased min-h-screen flex flex-col justify-center items-center p-space-md relative overflow-x-hidden">

    {{-- Ambient background glow --}}
    <div class="fixed -top-24 right-1/4 w-96 h-96 bg-primary-container/15 rounded-full blur-3xl pointer-events-none">
    </div>
    <div class="fixed -bottom-24 left-1/4 w-96 h-96 bg-tertiary-container/10 rounded-full blur-3xl pointer-events-none">
    </div>

    {{-- Theme Toggle (Pojok Kanan Atas) --}}
    <button type="button" onclick="toggleTheme()" title="Ganti Tema Gelap / Terang"
        class="fixed top-4 right-4 z-20 w-10 h-10 rounded-xl bg-surface-container-low/90 backdrop-blur border border-outline-variant/25 flex items-center justify-center text-on-surface-variant hover:text-primary hover:border-primary/40 shadow-sm transition-all cursor-pointer">
        <span class="material-symbols-outlined text-[20px]" id="themeToggleIcon">light_mode</span>
    </button>

    <div class="w-full max-w-[420px] relative z-10">
        {{-- Header & Brand --}}
        <div class="flex flex-col items-center gap-3 mb-6">
            <div
                class="w-14 h-14 rounded-2xl bg-primary-container/20 border border-primary/25 flex items-center justify-center text-primary shadow-[0_8px_28px_rgba(16,185,129,0.22)]">
                <span class="material-symbols-outlined text-[30px]">inventory_2</span>
            </div>
            <div class="text-center">
                <h1 class="font-headline-lg text-2xl font-extrabold text-on-surface tracking-tight">
                    SUPOS <span class="text-primary">Sinar Utama</span>
                </h1>
                <p class="font-label-sm text-[11px] text-on-surface-variant uppercase tracking-[0.16em] mt-1">
                    Sistem Grosir &amp; Inventori Multi-Satuan
                </p>
            </div>
        </div>

        {{-- Card Login --}}
        <div
            class="bg-surface-container-low/95 backdrop-blur rounded-2xl p-6 sm:p-8 shadow-xl border border-outline-variant/25">

            <div class="mb-6">
                <h2 class="font-headline-md text-xl text-on-surface font-bold">Selamat Datang</h2>
                <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                    Silakan masuk menggunakan akun staf atau admin Anda.
                </p>
            </div>

            {{-- Error Alert --}}
            @if ($errors->any())
                <div
                    class="mb-5 p-3.5 rounded-xl bg-error/10 border border-error/30 text-error font-body-sm flex items-start gap-2.5">
                    <span class="material-symbols-outlined text-[18px] shrink-0 mt-0.5">error</span>
                    <div class="flex flex-col gap-0.5">
                        @foreach ($errors->all() as $e)
                            <span>{{ $e }}</span>
                        @endforeach
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}" id="loginForm" class="flex flex-col gap-4">
                @csrf

                {{-- Email --}}
                <div class="flex flex-col gap-1.5">
                    <label for="emailInput"
                        class="font-label-md text-xs text-on-surface-variant uppercase tracking-wider font-semibold">
                        Alamat Email
                    </label>
                    <div class="relative">
                        <span
                            class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-on-surface-variant text-[19px]">mail</span>
                        <input name="email" id="emailInput" type="email" required autofocus
                            value="{{ old('email') }}" placeholder="nama@grosirbox.com"
                            class="w-full h-11 pl-10 pr-4 rounded-xl bg-surface-container border {{ $errors->has('email') ? 'border-error/60' : 'border-outline-variant/20' }} text-on-surface font-body-md text-body-md focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 placeholder:text-on-surface-variant/45 transition-all" />
                    </div>
                </div>

                {{-- Password --}}
                <div class="flex flex-col gap-1.5">
                    <label for="passwordInput"
                        class="font-label-md text-xs text-on-surface-variant uppercase tracking-wider font-semibold">
                        Kata Sandi
                    </label>
                    <div class="relative">
                        <span
                            class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-on-surface-variant text-[19px]">lock</span>
                        <input name="password" id="passwordInput" type="password" required placeholder="••••••••"
                            class="w-full h-11 pl-10 pr-11 rounded-xl bg-surface-container border {{ $errors->has('password') ? 'border-error/60' : 'border-outline-variant/20' }} text-on-surface font-body-md text-body-md focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 placeholder:text-on-surface-variant/45 transition-all" />
                        <button type="button" onclick="togglePassword()" aria-label="Tampilkan atau sembunyikan sandi"
                            class="absolute right-3 top-1/2 -translate-y-1/2 w-7 h-7 rounded-lg flex items-center justify-center text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high transition-colors cursor-pointer">
                            <span class="material-symbols-outlined text-[19px]"
                                id="passwordToggleIcon">visibility</span>
                        </button>
                    </div>
                </div>

                {{-- Remember Me --}}
                <div class="flex items-center justify-between pt-0.5">
                    <label class="flex items-center gap-2 cursor-pointer select-none group">
                        <input type="checkbox" name="remember" class="accent-primary w-4 h-4 rounded cursor-pointer">
                        <span
                            class="font-body-sm text-body-sm text-on-surface-variant group-hover:text-on-surface transition-colors">
                            Ingat saya di perangkat ini
                        </span>
                    </label>
                </div>

                {{-- Submit Button --}}
                <button type="submit" id="loginSubmitBtn"
                    class="w-full h-11 rounded-xl bg-primary-container hover:bg-primary text-on-primary-container font-headline-sm text-body-md font-bold flex items-center justify-center gap-2 shadow-[0_6px_20px_rgba(16,185,129,0.28)] hover:shadow-[0_8px_26px_rgba(16,185,129,0.42)] transition-all active:scale-[0.99] mt-1 cursor-pointer">
                    <span class="material-symbols-outlined text-[20px]" id="loginSubmitIcon">login</span>
                    <span id="loginSubmitText">Masuk ke Sistem</span>
                </button>
            </form>

            {{-- Akun Demo (1-Klik Isi untuk Pengujian Role) --}}
            <div class="mt-6 pt-5 border-t border-surface-container-highest">
                <div
                    class="p-3 rounded-xl bg-surface-container/80 border border-outline-variant/15 flex flex-col gap-2">
                    <div class="flex items-center justify-between">
                        <span
                            class="font-label-sm text-[11px] uppercase tracking-wider font-bold text-on-surface-variant flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-primary text-[15px]">verified_user</span>
                            Akun Demo (Klik untuk Isi)
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-2">
                        <button type="button" onclick="fillDemoAccount('admin@grosirbox.com', 'password')"
                            class="px-2.5 py-2 rounded-lg bg-surface-container-low hover:bg-primary/10 border border-outline-variant/20 hover:border-primary/40 text-left transition-all cursor-pointer group">
                            <div class="text-[11px] font-bold text-primary flex items-center justify-between">
                                <span>Role Admin</span>
                                <span
                                    class="material-symbols-outlined text-[14px] opacity-60 group-hover:opacity-100">north_east</span>
                            </div>
                            <div class="font-mono text-[11px] text-on-surface-variant truncate mt-0.5">
                                admin@grosirbox.com
                            </div>
                        </button>

                        <button type="button" onclick="fillDemoAccount('operator@grosirbox.com', 'password')"
                            class="px-2.5 py-2 rounded-lg bg-surface-container-low hover:bg-tertiary/10 border border-outline-variant/20 hover:border-tertiary/40 text-left transition-all cursor-pointer group">
                            <div class="text-[11px] font-bold text-tertiary flex items-center justify-between">
                                <span>Role Operator</span>
                                <span
                                    class="material-symbols-outlined text-[14px] opacity-60 group-hover:opacity-100">north_east</span>
                            </div>
                            <div class="font-mono text-[11px] text-on-surface-variant truncate mt-0.5">
                                operator@grosirbox.com
                            </div>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Footer --}}
        <div class="text-center mt-6 flex flex-col gap-1">
            <p class="font-body-sm text-body-sm text-on-surface-variant">
                Kendala akses akun? Hubungi <span class="text-primary font-semibold">Admin</span>
            </p>
            <p class="font-label-sm text-[11px] text-outline">
                &copy; {{ date('Y') }} SUPOS Sinar Utama - Grosir
            </p>
        </div>
    </div>

    <script>
        function togglePassword() {
            var input = document.getElementById('passwordInput');
            var icon = document.getElementById('passwordToggleIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.textContent = 'visibility_off';
            } else {
                input.type = 'password';
                icon.textContent = 'visibility';
            }
        }

        function fillDemoAccount(email, password) {
            var emailInput = document.getElementById('emailInput');
            var passwordInput = document.getElementById('passwordInput');
            if (emailInput) emailInput.value = email;
            if (passwordInput) passwordInput.value = password;
            document.getElementById('loginSubmitBtn')?.focus();
        }

        function syncThemeIcon() {
            var icon = document.getElementById('themeToggleIcon');
            if (!icon) return;
            var isDark = document.documentElement.classList.contains('dark');
            icon.textContent = isDark ? 'light_mode' : 'dark_mode';
        }

        function toggleTheme() {
            var html = document.documentElement;
            html.classList.toggle('dark');
            try {
                localStorage.setItem('theme', html.classList.contains('dark') ? 'dark' : 'light');
            } catch (e) {}
            syncThemeIcon();
        }

        document.getElementById('loginForm')?.addEventListener('submit', function() {
            var btn = document.getElementById('loginSubmitBtn');
            var text = document.getElementById('loginSubmitText');
            var icon = document.getElementById('loginSubmitIcon');
            if (btn) btn.disabled = true;
            if (text) text.textContent = 'Memproses...';
            if (icon) icon.textContent = 'hourglass_top';
        });

        syncThemeIcon();
    </script>
</body>

</html>