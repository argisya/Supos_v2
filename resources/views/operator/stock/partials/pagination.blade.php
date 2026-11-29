<div class="flex items-center gap-2">
    @if ($products->total() > 0)
    <span>Menampilkan <strong>{{ $products->firstItem() }} - {{ $products->lastItem() }}</strong> dari
        <strong>{{ $products->total() }} Produk Aktif</strong></span>
    <span class="w-1 h-1 rounded-full bg-surface-container-highest"></span>
    <span>Halaman {{ $products->currentPage() }} dari {{ $products->lastPage() }}</span>
    @else
    <span>Belum ada data produk</span>
    @endif
</div>
<div>{{ $products->links() }}</div>