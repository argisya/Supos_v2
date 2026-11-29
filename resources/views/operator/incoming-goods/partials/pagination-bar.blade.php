<div class="flex items-center gap-2">
    @if ($transactions->total() > 0)
        <span>Menampilkan <strong>{{ $transactions->firstItem() }} -
                {{ $transactions->lastItem() }}</strong> dari <strong>{{ $transactions->total() }}
                Faktur Masuk</strong></span>
        <span class="w-1 h-1 rounded-full bg-surface-container-highest"></span>
        <span>Halaman {{ $transactions->currentPage() }} dari {{ $transactions->lastPage() }}</span>
    @else
        <span>Belum ada data</span>
    @endif
</div>
<div>{{ $transactions->links() }}</div>