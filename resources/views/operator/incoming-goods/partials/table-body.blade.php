@php
    $fmt = fn($n) => 'Rp ' . number_format((int) $n, 0, ',', '.');
    $num = fn($n) => number_format((int) $n, 0, ',', '.');
@endphp

@forelse($transactions as $trx)
    @include('operator.incoming-goods.partials.table-row', ['trx' => $trx, 'fmt' => $fmt, 'num' => $num])
@empty
    <tr>
        <td colspan="7" class="py-space-xl text-center text-on-surface-variant">
            <div class="flex flex-col items-center gap-2">
                <span class="material-symbols-outlined text-[40px] text-surface-container-highest">inbox</span>
                <span>Belum ada transaksi yang cocok dengan filter.</span>
            </div>
        </td>
    </tr>
@endforelse