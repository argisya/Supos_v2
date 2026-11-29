@extends('layouts.app')

@section('title', '403 — Akses Ditolak')

@section('content')
    @php
        $user = auth()->user();
        $roleName = strtoupper((string) ($user->role ?? 'GUEST'));

        // Tentukan rute beranda pertama yang benar-benar diizinkan untuk user ini
        $candidateRoutes = [
            ['route' => 'dashboard.index', 'perm' => 'dashboard.view'],
            ['route' => 'products.index', 'perm' => 'master-barang.view'],
            ['route' => 'stock.index', 'perm' => 'stok-barang.view'],
            ['route' => 'incoming-goods.index', 'perm' => 'barang-masuk.view'],
            ['route' => 'outgoing-goods.index', 'perm' => 'barang-keluar.view'],
            ['route' => 'receivables.index', 'perm' => 'buku-tagihan.view'],
            ['route' => 'cash-ins.index', 'perm' => 'kas-masuk.view'],
            ['route' => 'cash-outs.index', 'perm' => 'kas-keluar.view'],
        ];

        $homeUrl = url('/');
        foreach ($candidateRoutes as $item) {
            if (\Illuminate\Support\Facades\Route::has($item['route']) && $user && $user->can($item['perm'])) {
                $homeUrl = route($item['route']);
                break;
            }
        }

        $exceptionMessage = isset($exception) && $exception->getMessage() ? $exception->getMessage() : null;
    @endphp

    <div class="min-h-[calc(100vh-140px)] flex items-center justify-center px-4 py-10">
        <div
            class="w-full max-w-md rounded-3xl bg-surface-container-lowest border border-outline-variant/25 shadow-sm p-8 text-center">

            {{-- Badge Kode Error --}}
            <div
                class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-error/10 border border-error/25 text-error font-mono text-xs font-bold tracking-wider">
                <span class="w-1.5 h-1.5 rounded-full bg-error"></span>
                ERROR 403 • FORBIDDEN
            </div>

            {{-- Ikon Utama --}}
            <div
                class="mt-5 w-20 h-20 rounded-2xl bg-error/15 border border-error/25 text-error flex items-center justify-center mx-auto shadow-[0_8px_24px_rgba(239,68,68,0.12)]">
                <span class="material-symbols-outlined text-[42px]">shield_lock</span>
            </div>

            {{-- Judul --}}
            <h1 class="mt-5 font-headline-lg text-headline-md font-extrabold text-on-surface tracking-tight">
                Akses Halaman Ditolak
            </h1>

            {{-- Deskripsi --}}
            <p class="mt-2.5 font-body-md text-body-sm text-on-surface-variant leading-relaxed">
                Akun Anda dengan role
                <span
                    class="inline-flex items-center px-2 py-0.5 rounded-md bg-primary/15 text-primary font-label-sm text-xs font-bold uppercase tracking-wider">
                    {{ $roleName }}
                </span>
                tidak memiliki izin untuk membuka halaman ini.
            </p>

            @if ($exceptionMessage && $exceptionMessage !== 'This action is unauthorized.')
                <div
                    class="mt-3 px-3.5 py-2 rounded-xl bg-surface-container border border-outline-variant/20 text-xs text-on-surface-variant">
                    {{ $exceptionMessage }}
                </div>
            @endif

            <p class="mt-3 font-label-sm text-xs text-on-surface-variant/80">
                Hubungi <strong class="text-on-surface font-semibold">Admin</strong> apabila Anda memerlukan hak akses untuk
                modul ini.
            </p>

            {{-- Tombol Aksi --}}
            <div
                class="mt-7 pt-5 border-t border-outline-variant/15 flex flex-col sm:flex-row items-center justify-center gap-2.5">
                <button type="button" onclick="window.history.back()"
                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 h-11 rounded-xl bg-primary hover:opacity-95 text-on-primary font-headline-sm text-body-sm font-bold shadow-sm transition-opacity cursor-pointer">
                    <span class="material-symbols-outlined text-[19px]">arrow_back</span>
                    <span>Kembali</span>
                </button>
            </div>
        </div>
    </div>
@endsection