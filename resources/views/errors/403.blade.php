@extends('layouts.app')
@section('title', 'Akses Ditolak')
@section('content')
<div class="min-h-[70vh] flex items-center justify-center">
    <div class="text-center max-w-md">
        <div class="w-20 h-20 rounded-2xl bg-error/15 text-error flex items-center justify-center mx-auto">
            <span class="material-symbols-outlined text-[48px]">shield_lock</span>
        </div>
        <h1 class="font-headline-lg text-on-surface mt-space-md font-extrabold">403 — Akses Ditolak</h1>
        <p class="font-body-md text-on-surface-variant mt-2">Role <strong class="text-primary">{{ auth()->user()->primary_role() ?? 'guest' }}</strong> tidak punya izin mengakses halaman ini.</p>
        <a href="{{ auth()->user()->hasRole('admin') ? route('dashboard.index') : route('products.index') }}"
           class="mt-space-lg inline-flex items-center gap-2 px-space-lg h-11 rounded-xl bg-primary-container hover:bg-primary text-on-primary-container font-headline-sm font-bold shadow-md">
            <span class="material-symbols-outlined">home</span>
            <span>Kembali ke Beranda</span>
        </a>
    </div>
</div>
@endsection