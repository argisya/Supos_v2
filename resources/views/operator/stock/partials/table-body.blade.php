@forelse($products as $p)
    @include('operator.stock.partials.table-row', ['p' => $p])
@empty
    <tr>
        <td colspan="5" class="py-space-xl text-center text-on-surface-variant">
            <div class="flex flex-col items-center gap-2">
                <span class="material-symbols-outlined text-[40px] text-surface-container-highest">inventory_2</span>
                <span>Tidak ada data stok barang yang cocok dengan filter.</span>
            </div>
        </td>
    </tr>
@endforelse