<div class="flex items-center gap-space-sm">
    @if ($transactions->total() > 0)
        <span>Menampilkan <strong>{{ $transactions->firstItem() }} - {{ $transactions->lastItem() }}</strong> dari
            <strong>{{ $transactions->total() }}</strong> Faktur Keluar</span>
        <span>•</span>
        <span>Halaman {{ $transactions->currentPage() }} dari {{ $transactions->lastPage() }}</span>
    @else
        <span>Belum ada data</span>
    @endif
</div>
<div>{{ $transactions->links() }}</div>