@forelse ($transactions as $trx)
    @php
        $isLunas = $trx->payment_status === 'lunas';
        $paidPct = $trx->paid_pct;
        $soldAtWib = $trx->sold_at->timezone('Asia/Jakarta');

        $detailPayload = [
            'no_invoice' => $trx->no_invoice,
            'customer' => $trx->customer->name,
            'customer_type' => $trx->customer->type ?? 'Mitra Grosir',
            'sold_at' => $soldAtWib->format('d F Y • \P\u\k\u\l H:i') . ' WIB',
            'status' => $isLunas ? 'LUNAS (KAS MASUK)' : 'TEMPO / PIUTANG',
            'is_lunas' => $isLunas,
            'due_date' => $trx->due_date?->timezone('Asia/Jakarta')->format('d F Y') ?? 'Lunas Tunai / Transfer',
            'product' => $trx->product->name,
            'ratio' => $trx->product->box_pcs_ratio,
            'qty' => $num($trx->box_qty) . ' Box (' . $num($trx->total_pcs) . ' Pcs)',
            'sell_box' => $fmt($trx->sell_per_box) . ' / Box',
            'subtotal' => $fmt($trx->subtotal),
            'print_url' => route('outgoing-goods.receipt', $trx),
        ];

        $rollbackPayload = [
            'no_invoice' => $trx->no_invoice,
            'customer' => $trx->customer->name,
            'product' => $trx->product->name,
            'qty' => '+' . $num($trx->total_pcs) . ' Pcs (' . $num($trx->box_qty) . ' Box)',
            'subtotal' => $fmt($trx->subtotal),
            'status' => strtoupper($trx->payment_status),
        ];
    @endphp
    <tr class="hover:bg-surface-container/60 transition-colors group">
        {{-- Kolom 1: No. Invoice (Terpisah) --}}
        <td class="py-space-md px-space-md whitespace-nowrap">
            <span class="font-label-md text-label-md text-on-surface font-bold">{{ $trx->no_invoice }}</span>
        </td>

        {{-- Kolom 2: Waktu (Format identik dengan Barang Masuk: Tanggal atas, Jam bawah) --}}
        <td class="py-space-md px-space-md whitespace-nowrap">
            <div class="flex flex-col">
                <span class="font-label-md text-label-md text-on-surface font-medium">
                    {{ $soldAtWib->format('d M Y') }}
                </span>
                <span class="font-label-sm text-label-sm text-on-surface-variant">
                    {{ $soldAtWib->format('H:i') }} WIB
                </span>
            </div>
        </td>

        {{-- Kolom 3: Pelanggan / Mitra --}}
        <td class="py-space-md px-space-md">
            <div class="flex flex-col">
                <span
                    class="font-headline-sm text-body-md text-on-surface font-bold group-hover:text-primary transition-colors">
                    {{ $trx->customer->name }}
                </span>
                <span class="font-label-sm text-label-sm text-on-surface-variant">
                    {{ $trx->customer->type ?? 'Mitra Grosir' }}
                </span>
            </div>
        </td>

        {{-- Kolom 4: Nama Barang (Tanpa bagian Box Terjual & tanpa SKU) --}}
        <td class="py-space-md px-space-md">
            <span class="text-on-surface font-bold">{{ $trx->product->name }}</span>
        </td>

        {{-- Kolom 5: Keluar --}}
        <td class="py-space-md px-space-md text-center whitespace-nowrap">
            <div class="flex flex-col items-center">
                <span class="font-headline-sm text-body-md font-bold text-on-surface">{{ $num($trx->box_qty) }}
                    Box</span>
                <span class="font-label-sm text-label-sm text-primary font-bold">-{{ $num($trx->total_pcs) }} Pcs</span>
            </div>
        </td>

        {{-- Kolom 6: Harga Jual / Box (Tanpa Modal HPP) --}}
        <td class="py-space-md px-space-md text-right whitespace-nowrap">
            <span class="text-on-surface font-bold font-label-md text-label-md">
                {{ $fmt($trx->sell_per_box) }}<span
                    class="text-label-sm font-normal text-on-surface-variant">/Box</span>
            </span>
        </td>

        {{-- Kolom 7: Total Faktur --}}
        <td class="py-space-md px-space-md text-right whitespace-nowrap">
            <span class="font-headline-sm text-body-md font-extrabold text-on-surface">{{ $fmt($trx->subtotal) }}</span>
        </td>

        {{-- Kolom 8: Status & Tempo --}}
        <td class="py-space-md px-space-md text-center whitespace-nowrap">
            @if ($isLunas)
                <div
                    class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary/15 text-primary font-label-sm text-label-sm font-bold">
                    <span class="w-1.5 h-1.5 rounded-full bg-primary"></span>
                    <span>Lunas</span>
                </div>
            @else
                <div class="flex flex-col items-center">
                    <div
                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-error/15 text-error font-label-sm text-label-sm font-bold">
                        <span class="w-1.5 h-1.5 rounded-full bg-error"></span>
                        <span>Tempo {{ $trx->due_date?->timezone('Asia/Jakarta')->format('d M') }}</span>
                    </div>
                    <span class="font-label-sm text-label-sm text-error font-semibold mt-0.5">
                        {{ $paidPct > 0 ? "Terbayar {$paidPct}%" : 'Belum Dibayar' }}
                    </span>
                </div>
            @endif
        </td>

        {{-- Kolom 9: Aksi --}}
        <td class="py-space-md px-space-md text-center whitespace-nowrap">
            <div class="flex items-center justify-center gap-1.5">
                <button type="button" data-detail="{{ json_encode($detailPayload) }}"
                    onclick="openInvoiceDetail(this)"
                    class="w-8 h-8 rounded-lg bg-surface-container hover:bg-surface-bright text-on-surface flex items-center justify-center transition-colors cursor-pointer"
                    title="Lihat Detail Faktur">
                    <span class="material-symbols-outlined text-[17px]">visibility</span>
                </button>
                <a href="{{ route('outgoing-goods.receipt', $trx) }}" target="_blank"
                    class="w-8 h-8 rounded-lg bg-surface-container hover:bg-surface-bright text-on-surface flex items-center justify-center transition-colors"
                    title="Cetak Invoice">
                    <span class="material-symbols-outlined text-[17px]">print</span>
                </a>
                <form method="POST" action="{{ route('outgoing-goods.rollback', $trx) }}"
                    id="rollback-form-{{ $trx->id }}" class="inline">
                    @csrf @method('DELETE')
                    <button type="button" data-form-id="rollback-form-{{ $trx->id }}"
                        data-rollback="{{ json_encode($rollbackPayload) }}" onclick="confirmRollback(this)"
                        class="w-8 h-8 rounded-lg bg-surface-container hover:bg-error/20 text-on-surface-variant hover:text-error flex items-center justify-center transition-colors cursor-pointer"
                        title="Batalkan / Rollback Faktur">
                        <span class="material-symbols-outlined text-[17px]">delete</span>
                    </button>
                </form>
            </div>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="9" class="py-space-xl text-center text-on-surface-variant">
            <div class="flex flex-col items-center gap-2">
                <span class="material-symbols-outlined text-[40px] text-surface-container-highest">receipt_long</span>
                <span>Belum ada transaksi penjualan yang cocok.</span>
                <button type="button" onclick="openSaleModal()"
                    class="mt-1 px-space-md py-1.5 rounded-xl bg-primary/15 text-primary font-headline-sm text-body-sm hover:bg-primary/25 transition-colors cursor-pointer">
                    + Input Penjualan Pertama
                </button>
            </div>
        </td>
    </tr>
@endforelse