@php
    $detailData = [
        'no_faktur' => $trx->no_faktur,
        'received_at' => $trx->received_at->translatedFormat('d F Y'),
        'created_time' => $trx->created_at->wib()->format('H:i') . ' WIB',
        'supplier_name' => $trx->supplier->name,
        'supplier_type' => $trx->supplier->type ?? 'Supplier Umum',
        'product_name' => $trx->product->name,
        'ratio' => $trx->product->box_pcs_ratio,
        'current_stock' => $trx->product->stock_pcs,
        'box_qty' => $trx->box_qty,
        'total_pcs' => $trx->total_pcs,
        'price_per_box' => (int) $trx->price_per_box,
        'subtotal' => (int) $trx->subtotal,
        'payment_status' => $trx->payment_status,
        'due_date' => $trx->due_date?->translatedFormat('d F Y') ?? '—',
    ];
@endphp

<tr class="bg-surface-container-low hover:bg-surface-container-high/40 transition-colors group">
    {{-- 1. No. Faktur (Terpisah dari Waktu) --}}
    <td class="py-3 px-3 whitespace-nowrap">
        <span class="font-mono text-xs text-on-surface font-bold group-hover:text-primary transition-colors">
            {{ $trx->no_faktur }}
        </span>
    </td>

    {{-- 2. Waktu (Kolom Terpisah) --}}
    <td class="py-3 px-3 whitespace-nowrap">
        <div class="flex flex-col">
            <span class="text-xs font-semibold text-on-surface">
                {{ $trx->received_at->translatedFormat('d M Y') }}
            </span>
            <span class="text-[11px] text-on-surface-variant">
                {{ $trx->created_at->wib()->format('H:i') }} WIB
            </span>
        </div>
    </td>

    {{-- 3. Supplier --}}
    <td class="py-3 px-3 max-w-[185px]">
        <div class="flex flex-col min-w-0">
            <span class="font-semibold text-on-surface text-xs leading-snug truncate"
                title="{{ $trx->supplier->name }}">{{ $trx->supplier->name }}</span>
            <span class="text-[11px] text-on-surface-variant truncate">{{ $trx->supplier->type ?? 'Supplier' }}</span>
        </div>
    </td>

    {{-- 4. Nama Barang (Tanpa Tampilan SKU) --}}
    <td class="py-3 px-3 max-w-[220px]">
        <div class="flex flex-col min-w-0">
            <span class="font-headline-sm text-xs font-bold text-on-surface leading-snug truncate"
                title="{{ $trx->product->name }}">{{ $trx->product->name }}</span>
            <span class="text-[11px] text-on-surface-variant truncate">
                1 Box = {{ $trx->product->box_pcs_ratio }} Pcs
            </span>
        </div>
    </td>

    {{-- 5. Kuantitas Masuk --}}
    <td class="py-3 px-3 text-center whitespace-nowrap">
        <div class="inline-flex flex-col items-center">
            <span class="font-headline-sm text-xs font-bold text-on-surface">{{ $num($trx->box_qty) }} Box</span>
            <span class="text-[11px] font-bold text-primary">+{{ $num($trx->total_pcs) }} Pcs</span>
        </div>
    </td>

    {{-- 6. Total Transaksi --}}
    <td class="py-3 px-3 text-right whitespace-nowrap">
        <span class="font-headline-sm text-xs font-extrabold text-on-surface">{{ $fmt($trx->subtotal) }}</span>
    </td>

    {{-- 7. Aksi (Tanpa Tombol Bayar) --}}
    <td class="py-3 px-3 text-right whitespace-nowrap">
        <div class="inline-flex items-center justify-end gap-1">
            <button type="button" onclick='openDetailFakturModal(@json($detailData))'
                class="w-7 h-7 rounded-lg bg-surface-container hover:bg-surface-bright inline-flex items-center justify-center text-on-surface-variant hover:text-tertiary transition-colors cursor-pointer"
                title="Lihat Detail Faktur">
                <span class="material-symbols-outlined text-[15px]">visibility</span>
            </button>

            <form method="POST" action="{{ route('incoming-goods.rollback', $trx) }}"
                id="rollbackForm-{{ $trx->id }}" class="inline">
                @csrf @method('DELETE')
                <button type="button"
                    onclick="confirmRollbackAction('rollbackForm-{{ $trx->id }}', @js($trx->no_faktur), @js($trx->product->name), @js($num($trx->total_pcs)))"
                    class="w-7 h-7 rounded-lg bg-surface-container hover:bg-error/20 inline-flex items-center justify-center text-on-surface-variant hover:text-error transition-colors cursor-pointer"
                    title="Hapus Faktur">
                    <span class="material-symbols-outlined text-[15px]">delete</span>
                </button>
            </form>
        </div>
    </td>
</tr>