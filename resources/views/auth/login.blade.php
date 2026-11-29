<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login — GrosirBox PRO</title>

    {{-- FOUC prevention --}}
    <script>
        (function () {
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
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-background font-body-md text-body-md text-on-surface antialiased min-h-screen flex items-center justify-center p-space-md">

    {{-- Ambient glow --}}
    <div class="fixed top-0 right-1/4 w-96 h-96 bg-primary-container/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="fixed bottom-0 left-10 w-96 h-96 bg-tertiary-container/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="w-full max-w-md relative">
        {{-- Logo & Header --}}
        <div class="flex flex-col items-center gap-space-md mb-space-xl">
            <div class="w-16 h-16 rounded-2xl bg-primary-container/20 flex items-center justify-center text-primary shadow-[0_0_32px_rgba(16,185,129,0.35)]">
                <span class="material-symbols-outlined text-[36px]">inventory_2</span>
            </div>
            <div class="text-center">
                <h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">
                    GrosirBox <span class="text-primary">PRO</span>
                </h1>
                <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider mt-1">
                    Box-Pcs Engine v2.4
                </p>
            </div>
        </div>

        {{-- Card Login --}}
        <div class="bg-surface-container-low rounded-2xl p-space-xl shadow-2xl border border-outline-variant/30">

            <div class="mb-space-lg">
                <h2 class="font-headline-md text-headline-md text-on-surface font-bold">Selamat Datang</h2>
                <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Masuk untuk melanjutkan ke sistem</p>
            </div>

            {{-- Error message --}}
            @if ($errors->any())
                <div class="mb-space-md p-space-sm rounded-xl bg-error/10 border border-error/30 text-error font-body-sm flex items-start gap-2">
                    <span class="material-symbols-outlined text-[18px] shrink-0 mt-0.5">error</span>
                    <div>
                        @foreach ($errors->all() as $e)
                            <div>{{ $e }}</div>
                        @endforeach
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}" class="flex flex-col gap-space-md">
                @csrf

                <div class="flex flex-col gap-1.5">
                    <label class="font-label-md text-on-surface-variant uppercase tracking-wider font-semibold">Email</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[20px]">mail</span>
                        <input name="email" type="email" required autofocus value="{{ old('email') }}"
                               placeholder="admin@grosirbox.com"
                               class="w-full h-11 pl-10 pr-space-md rounded-xl bg-surface-container text-on-surface font-body-md focus:outline-none focus:ring-1 focus:ring-primary placeholder:text-on-surface-variant/40" />
                    </div>
                </div>

                <div class="flex flex-col gap-1.5">
                    <div class="flex items-center justify-between">
                        <label class="font-label-md text-on-surface-variant uppercase tracking-wider font-semibold">Password</label>
                    </div>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[20px]">lock</span>
                        <input name="password" id="passwordInput" type="password" required placeholder="••••••••"
                               class="w-full h-11 pl-10 pr-12 rounded-xl bg-surface-container text-on-surface font-body-md focus:outline-none focus:ring-1 focus:ring-primary placeholder:text-on-surface-variant/40" />
                        <button type="button" onclick="togglePassword()"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant hover:text-on-surface transition-colors">
                            <span class="material-symbols-outlined text-[20px]" id="passwordToggleIcon">visibility</span>
                        </button>
                    </div>
                </div>

                <label class="flex items-center gap-space-xs cursor-pointer select-none">
                    <input type="checkbox" name="remember" class="accent-primary w-4 h-4">
                    <span class="font-body-sm text-on-surface-variant">Ingat saya di perangkat ini</span>
                </label>

                <button type="submit"
                        class="w-full h-12 rounded-xl bg-primary-container hover:bg-primary text-on-primary-container font-headline-sm font-bold flex items-center justify-center gap-space-xs shadow-[0_8px_24px_rgba(16,185,129,0.35)] hover:shadow-[0_8px_32px_rgba(16,185,129,0.5)] transition-all active:scale-[0.98] mt-space-xs">
                    <span class="material-symbols-outlined text-[20px]">login</span>
                    <span>Masuk ke Sistem</span>
                </button>
            </form>

            {{-- Info default akun (bisa dihapus di production) --}}
            <div class="mt-space-lg p-space-sm rounded-xl bg-surface-container flex items-start gap-2">
                <span class="material-symbols-outlined text-primary text-[18px] shrink-0 mt-0.5">info</span>
                <div class="font-body-sm text-on-surface-variant leading-relaxed">
                    <strong class="text-on-surface">Akun Demo:</strong><br>
                    <code class="text-primary font-label-md">admin@grosirbox.com</code> / <code class="text-primary font-label-md">password</code><br>
                    <code class="text-primary font-label-md">operator@grosirbox.com</code> / <code class="text-primary font-label-md">password</code>
                </div>
            </div>
        </div>

        {{-- Footer --}}
        <p class="text-center font-body-sm text-on-surface-variant mt-space-lg">
            Belum punya akses? Hubungi <span class="text-primary font-semibold">Admin Head Office</span>
        </p>
        <p class="text-center font-label-sm text-label-sm text-outline mt-2">
            &copy; {{ date('Y') }} GrosirBox PRO — Enterprise Grosir Engine
        </p>
    </div>

    <script>
        function togglePassword() {
            var input = document.getElementById('passwordInput');
            var icon  = document.getElementById('passwordToggleIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.textContent = 'visibility_off';
            } else {
                input.type = 'password';
                icon.textContent = 'visibility';
            }
        }
    </script>
</body>
</html>