@extends('layouts.app')

@section('title', 'Barang Keluar')

@php
    $fmt = fn($n) => 'Rp ' . number_format((int) $n, 0, ',', '.');
    $num = fn($n) => number_format((int) $n, 0, ',', '.');
@endphp

@section('content')
    <div class="flex flex-col w-full pb-space-xl">
        <div class="relative w-full overflow-hidden">
            <div
                class="absolute -top-24 right-1/4 w-96 h-96 bg-secondary-container/15 rounded-full blur-3xl pointer-events-none">
            </div>
            <div class="absolute top-48 left-10 w-80 h-80 bg-primary/10 rounded-full blur-3xl pointer-events-none"></div>

            {{-- ============ HEADER ============ --}}
            <div class="relative z-10 pt-space-md mb-space-lg">
                <div class="flex items-center gap-space-xs text-on-surface-variant font-label-md text-label-md mb-space-xs">
                    <span class="hover:text-on-surface cursor-pointer transition-colors">Sistem Grosir</span>
                    <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                    <span class="hover:text-on-surface cursor-pointer transition-colors">Inventori & Operasional</span>
                    <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                    <span class="text-primary font-semibold">Barang Keluar</span>
                </div>

                <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-space-md">
                    <div class="min-w-0">
                        <div class="flex items-center gap-space-sm flex-wrap">
                            <h1 class="font-headline-lg text-headline-lg text-on-surface tracking-tight">Barang Keluar &
                                Pengiriman</h1>
                            <span
                                class="inline-flex items-center gap-1.5 px-space-sm py-0.5 rounded-full bg-primary/15 text-primary font-label-sm text-label-sm border border-primary/25 uppercase tracking-wider font-bold shrink-0">
                                <span class="w-1.5 h-1.5 rounded-full bg-primary animate-pulse"></span>
                                Operasional Gudang
                            </span>
                        </div>
                        <p class="font-body-md text-body-md text-on-surface-variant mt-1 max-w-2xl">
                            Pencatatan faktur penjualan dan pengeluaran barang grosir ke pelanggan / mitra serta pemotongan
                            stok gudang otomatis.
                        </p>
                    </div>

                    {{-- Toolbar Tombol Header (Tanpa Rekap Laba Hari Ini) --}}
                    <div class="flex items-center gap-2.5 flex-wrap shrink-0">
                        <button type="button" onclick="openSaleModal()"
                            class="h-10 px-4 rounded-xl bg-primary hover:bg-primary-container text-on-primary border border-primary/40 font-headline-sm text-body-sm font-bold inline-flex items-center justify-center gap-2 transition-all shadow-[0_0_20px_rgba(16,185,129,0.3)] hover:scale-[1.01] active:scale-[0.98] whitespace-nowrap cursor-pointer">
                            <span class="material-symbols-outlined text-[18px]">add_shopping_cart</span>
                            <span>Input Penjualan Baru</span>
                        </button>

                        @if ($latestTransaction)
                            <a href="{{ route('outgoing-goods.receipt', $latestTransaction) }}" target="_blank"
                                class="h-10 px-4 rounded-xl bg-surface-container-high hover:bg-surface-bright text-on-surface border border-white/10 font-headline-sm text-body-sm font-medium inline-flex items-center justify-center gap-2 transition-all shadow-sm whitespace-nowrap"
                                title="Cetak {{ $latestTransaction->no_invoice }}">
                                <span
                                    class="material-symbols-outlined text-[18px] text-on-surface-variant">receipt_long</span>
                                <span>Cetak Invoice Terakhir</span>
                            </a>
                        @else
                            <button type="button" disabled
                                class="h-10 px-4 rounded-xl bg-surface-container text-on-surface-variant/50 border border-white/5 font-headline-sm text-body-sm font-medium inline-flex items-center justify-center gap-2 whitespace-nowrap cursor-not-allowed"
                                title="Belum ada invoice untuk dicetak">
                                <span class="material-symbols-outlined text-[18px]">receipt_long</span>
                                <span>Cetak Invoice Terakhir</span>
                            </button>
                        @endif
                    </div>
                </div>
            </div>

            {{-- ============ FILTER BAR & TABEL RIWAYAT (AJAX LIVE SEARCH TANPA AUTO-RESTART) ============ --}}
            <div class="relative z-10 flex flex-col gap-space-md">
                <form method="GET" action="{{ route('outgoing-goods.index') }}" id="filterForm"
                    class="p-space-md rounded-2xl bg-surface-container-low/90 backdrop-blur-md border border-white/5 flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-space-md shadow-sm">
                    <input type="hidden" name="status" id="statusFilterInput" value="{{ $status }}">

                    <div class="relative flex-1">
                        <span
                            class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px]">search</span>
                        <input type="text" name="search" id="searchInput" value="{{ request('search') }}"
                            autocomplete="off" placeholder="Cari No. Invoice / Nama Barang / Pelanggan..."
                            class="w-full h-10 pl-10 pr-space-md rounded-xl bg-surface-container text-on-surface placeholder:text-on-surface-variant/60 font-body-sm text-body-sm border border-white/5 focus:outline-none focus:border-primary" />
                    </div>

                    <div class="flex items-center gap-space-xs flex-wrap shrink-0">
                        <button type="button" data-status-btn="SEMUA" onclick="setStatusFilter('SEMUA')"
                            class="h-9 px-space-md rounded-xl font-headline-sm text-body-sm flex items-center gap-1.5 transition-all cursor-pointer
                        {{ $status === 'SEMUA' ? 'bg-surface-container-high text-on-surface shadow-sm font-bold border border-white/10' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}">
                            <span>Semua ({{ $kpi['total_count'] }})</span>
                        </button>
                        <button type="button" data-status-btn="LUNAS" onclick="setStatusFilter('LUNAS')"
                            class="h-9 px-space-md rounded-xl font-body-sm text-body-sm flex items-center gap-1.5 transition-all cursor-pointer
                        {{ $status === 'LUNAS' ? 'bg-primary text-on-primary shadow-sm font-bold' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}">
                            <span>Lunas ({{ $kpi['lunas_all'] }})</span>
                        </button>
                        <button type="button" data-status-btn="TEMPO" onclick="setStatusFilter('TEMPO')"
                            class="h-9 px-space-md rounded-xl font-body-sm text-body-sm flex items-center gap-1.5 transition-all cursor-pointer
                        {{ $status === 'TEMPO' ? 'bg-error text-on-error shadow-sm font-bold' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}">
                            <span
                                class="w-1.5 h-1.5 rounded-full {{ $status === 'TEMPO' ? 'bg-on-error' : 'bg-error' }}"></span>
                            <span>Tempo ({{ $kpi['tempo_all'] }})</span>
                        </button>
                        <button type="button" onclick="resetFilters()"
                            class="h-9 w-9 rounded-xl bg-surface-container hover:bg-surface-container-high flex items-center justify-center text-on-surface-variant transition-colors cursor-pointer"
                            title="Reset Filter">
                            <span class="material-symbols-outlined text-[18px]">restart_alt</span>
                        </button>
                    </div>
                </form>

                <div
                    class="rounded-2xl bg-surface-container-low/90 backdrop-blur-md border border-white/5 shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr
                                    class="border-b border-white/5 bg-surface-container font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    <th class="py-space-md px-space-md text-left">No. Invoice</th>
                                    <th class="py-space-md px-space-md text-left">Waktu</th>
                                    <th class="py-space-md px-space-md text-left">Pelanggan / Mitra</th>
                                    <th class="py-space-md px-space-md text-left">Nama Barang</th>
                                    <th class="py-space-md px-space-md text-center">Keluar</th>
                                    <th class="py-space-md px-space-md text-right">Harga Jual / Box</th>
                                    <th class="py-space-md px-space-md text-right">Total Faktur</th>
                                    <th class="py-space-md px-space-md text-center">Status & Tempo</th>
                                    <th class="py-space-md px-space-md text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="outgoingTableBody"
                                class="divide-y divide-white/5 font-body-sm text-body-sm text-on-surface transition-opacity duration-150">
                                @include('operator.outgoing-goods.partials.table-body')
                            </tbody>
                        </table>
                    </div>

                    <div id="outgoingPaginationContainer"
                        class="px-space-lg py-space-md bg-surface-container border-t border-white/5 flex flex-col sm:flex-row items-center justify-between gap-space-sm font-label-sm text-label-sm text-on-surface-variant">
                        @include('operator.outgoing-goods.partials.pagination')
                    </div>
                </div>
            </div>

            {{-- ============ FOOTER CALLOUT (BERSIH DARI INFO HPP/LABA) ============ --}}
            <div
                class="relative z-10 mt-space-lg p-space-md rounded-2xl bg-primary/5 border border-primary/20 flex items-center gap-space-md">
                <div class="w-10 h-10 rounded-xl bg-primary/15 text-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[22px]">info</span>
                </div>
                <div class="flex flex-col">
                    <h3 class="font-headline-sm text-body-md text-on-surface font-bold">Aturan Pengurangan & Pengembalian
                        Stok
                    </h3>
                    <p class="font-body-sm text-body-sm text-on-surface-variant max-w-3xl">
                        Setiap faktur penjualan yang disimpan akan langsung memotong stok fisik gudang sesuai konversi Box
                        ke Pcs. Membatalkan faktur akan mengembalikan stok barang secara otomatis.
                    </p>
                </div>
            </div>
        </div>
    </div>

    @include('operator.outgoing-goods.partials.modals')
@endsection

@push('scripts')
    <script>
        (function() {
            const $ = id => document.getElementById(id);
            const fmtRp = n => 'Rp ' + Math.round(n).toLocaleString('id-ID');
            const parseDigits = val => parseInt(String(val || '').replace(/\D/g, ''), 10) || 0;
            const formatThousands = num => num > 0 ? Math.round(num).toLocaleString('id-ID') : '';
            let pendingConfirmCallback = null;

            /* ============ LIVE SEARCH & FILTER AJAX (TANPA RELOAD HALAMAN) ============ */
            let activeAbortController = null;
            let searchDebounceTimer = null;

            async function fetchFilteredTable(customUrl = null) {
                const tbody = $('outgoingTableBody');
                const paginationBox = $('outgoingPaginationContainer');
                if (!tbody) return;

                if (activeAbortController) {
                    activeAbortController.abort();
                }
                activeAbortController = new AbortController();

                let targetUrl;
                if (customUrl) {
                    targetUrl = customUrl;
                } else {
                    const url = new URL("{{ route('outgoing-goods.index') }}", window.location.origin);
                    const searchVal = $('searchInput')?.value.trim() || '';
                    const statusVal = $('statusFilterInput')?.value || 'SEMUA';

                    if (searchVal) url.searchParams.set('search', searchVal);
                    if (statusVal && statusVal !== 'SEMUA') url.searchParams.set('status', statusVal);
                    targetUrl = url.toString();
                }

                tbody.classList.add('opacity-50');

                try {
                    const res = await fetch(targetUrl, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                        },
                        signal: activeAbortController.signal,
                    });

                    if (!res.ok) return;
                    const data = await res.json();

                    tbody.innerHTML = data.tbody;
                    if (paginationBox && typeof data.pagination === 'string') {
                        paginationBox.innerHTML = data.pagination;
                    }
                    window.history.replaceState({}, '', targetUrl);
                } catch (err) {
                    if (err.name !== 'AbortError') {
                        console.error(err);
                    }
                } finally {
                    tbody.classList.remove('opacity-50');
                }
            }

            function updateStatusButtonsUI(activeStatus) {
                document.querySelectorAll('[data-status-btn]').forEach(btn => {
                    const st = btn.dataset.statusBtn;
                    if (st === activeStatus) {
                        if (st === 'LUNAS') {
                            btn.className =
                                'h-9 px-space-md rounded-xl font-body-sm text-body-sm flex items-center gap-1.5 transition-all cursor-pointer bg-primary text-on-primary shadow-sm font-bold';
                        } else if (st === 'TEMPO') {
                            btn.className =
                                'h-9 px-space-md rounded-xl font-body-sm text-body-sm flex items-center gap-1.5 transition-all cursor-pointer bg-error text-on-error shadow-sm font-bold';
                        } else {
                            btn.className =
                                'h-9 px-space-md rounded-xl font-headline-sm text-body-sm flex items-center gap-1.5 transition-all cursor-pointer bg-surface-container-high text-on-surface shadow-sm font-bold border border-white/10';
                        }
                    } else {
                        btn.className =
                            'h-9 px-space-md rounded-xl font-body-sm text-body-sm flex items-center gap-1.5 transition-all cursor-pointer text-on-surface-variant hover:bg-surface-container hover:text-on-surface';
                    }
                });
            }

            window.setStatusFilter = function(status) {
                if ($('statusFilterInput')) $('statusFilterInput').value = status;
                updateStatusButtonsUI(status);
                fetchFilteredTable();
            };

            window.resetFilters = function() {
                if ($('searchInput')) $('searchInput').value = '';
                if ($('statusFilterInput')) $('statusFilterInput').value = 'SEMUA';
                updateStatusButtonsUI('SEMUA');
                fetchFilteredTable();
            };

            $('filterForm')?.addEventListener('submit', function(e) {
                e.preventDefault();
                clearTimeout(searchDebounceTimer);
                fetchFilteredTable();
            });

            $('searchInput')?.addEventListener('input', function() {
                clearTimeout(searchDebounceTimer);
                searchDebounceTimer = setTimeout(() => fetchFilteredTable(), 350);
            });

            $('outgoingPaginationContainer')?.addEventListener('click', function(e) {
                const link = e.target.closest('a[href]');
                if (!link) return;
                e.preventDefault();
                fetchFilteredTable(link.href);
            });

            /* ============ JAM & TANGGAL REALTIME (ASIA/JAKARTA / WIB) ============ */
            function updateRealtimeClocks() {
                const now = new Date();
                const parts = new Intl.DateTimeFormat('en-GB', {
                    timeZone: 'Asia/Jakarta',
                    day: '2-digit',
                    month: '2-digit',
                    year: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit',
                    hour12: false,
                }).formatToParts(now);

                const get = type => parts.find(p => p.type === type)?.value || '00';
                const shortDateTime =
                    `${get('day')}/${get('month')}/${get('year')} • ${get('hour')}:${get('minute')}:${get('second')} WIB`;

                const saleInput = $('liveSaleDateTime');
                if (saleInput) saleInput.textContent = shortDateTime;
            }

            window.openModal = id => {
                updateRealtimeClocks();
                $(id)?.classList.remove('hidden');
            };
            window.closeModal = id => $(id)?.classList.add('hidden');

            /* ============ INLINE TAMBAH PELANGGAN ============ */
            window.toggleQuickCustomerBox = function(forceState) {
                const box = $('inlineCustomerBox');
                if (!box) return;
                if (typeof forceState === 'boolean') {
                    box.classList.toggle('hidden', !forceState);
                } else {
                    box.classList.toggle('hidden');
                }
                if (!box.classList.contains('hidden')) {
                    $('quickCustName')?.focus();
                }
            };

            /* ============ FORMAT HARGA JUAL RIBUAN OTOMATIS ============ */
            window.onSellBoxDisplayInput = function(el) {
                const raw = parseDigits(el.value);
                el.value = formatThousands(raw);
                if ($('sellBoxInput')) {
                    $('sellBoxInput').value = raw;
                }
                calculateTotal();
            };

            function syncSellBoxDisplay(amount) {
                const raw = Math.max(0, Math.round(Number(amount) || 0));
                if ($('sellBoxInput')) $('sellBoxInput').value = raw;
                if ($('sellBoxDisplay')) $('sellBoxDisplay').value = formatThousands(raw);
            }

            /* ============ MODAL KONFIRMASI UNIVERSAL ============ */
            window.showConfirmModal = function({
                title = 'Apakah Anda yakin?',
                message = '',
                details = [],
                variant = 'danger',
                confirmLabel = 'Ya, Lanjutkan',
                confirmIcon = 'check_circle',
                onConfirm = null,
            }) {
                const iconWrap = $('confirmIconWrap');
                const iconEl = $('confirmIcon');
                const proceedBtn = $('confirmProceedBtn');

                $('confirmTitle').textContent = title;
                $('confirmMessage').textContent = message;
                $('confirmProceedLabel').textContent = confirmLabel;
                $('confirmProceedIcon').textContent = confirmIcon;

                if (variant === 'primary') {
                    iconWrap.className =
                        'w-11 h-11 rounded-xl bg-primary/15 text-primary flex items-center justify-center shrink-0';
                    iconEl.textContent = 'point_of_sale';
                    proceedBtn.className =
                        'h-10 px-5 rounded-xl bg-primary hover:bg-primary-container text-on-primary font-headline-sm text-body-sm font-bold inline-flex items-center gap-1.5 transition-all cursor-pointer';
                } else if (variant === 'warning') {
                    iconWrap.className =
                        'w-11 h-11 rounded-xl bg-secondary-container/30 text-secondary flex items-center justify-center shrink-0';
                    iconEl.textContent = 'restart_alt';
                    proceedBtn.className =
                        'h-10 px-5 rounded-xl bg-secondary hover:bg-secondary/90 text-on-secondary font-headline-sm text-body-sm font-bold inline-flex items-center gap-1.5 transition-all cursor-pointer';
                } else {
                    iconWrap.className =
                        'w-11 h-11 rounded-xl bg-error/15 text-error flex items-center justify-center shrink-0';
                    iconEl.textContent = 'delete_forever';
                    proceedBtn.className =
                        'h-10 px-5 rounded-xl bg-error hover:bg-error/90 text-on-error font-headline-sm text-body-sm font-bold inline-flex items-center gap-1.5 transition-all cursor-pointer';
                }

                const detailBox = $('confirmDetailBox');
                if (details.length > 0) {
                    detailBox.innerHTML = details.map(row => `
                <div class="flex items-center justify-between gap-3 py-1">
                    <span class="text-on-surface-variant">${row.label}</span>
                    <strong class="${row.colorClass || 'text-on-surface'} text-right">${row.value}</strong>
                </div>
            `).join('');
                    detailBox.classList.remove('hidden');
                } else {
                    detailBox.classList.add('hidden');
                    detailBox.innerHTML = '';
                }

                pendingConfirmCallback = onConfirm;
                openModal('confirmActionModal');
            };

            $('confirmProceedBtn')?.addEventListener('click', function() {
                const cb = pendingConfirmCallback;
                pendingConfirmCallback = null;
                closeModal('confirmActionModal');
                if (typeof cb === 'function') cb();
            });

            window.confirmRollback = function(btn) {
                const formId = btn.dataset.formId;
                const data = JSON.parse(btn.dataset.rollback);
                showConfirmModal({
                    title: 'Konfirmasi Batalkan Faktur Keluar',
                    message: 'Tindakan ini akan membatalkan faktur penjualan dan mengembalikan stok fisik ke gudang.',
                    variant: 'danger',
                    confirmLabel: 'Ya, Batalkan Faktur',
                    confirmIcon: 'delete',
                    details: [{
                            label: 'No. Faktur',
                            value: data.no_invoice
                        },
                        {
                            label: 'Produk Terdampak',
                            value: data.product
                        },
                        {
                            label: 'Pengembalian Stok',
                            value: data.qty,
                            colorClass: 'text-primary'
                        },
                    ],
                    onConfirm: () => document.getElementById(formId)?.submit(),
                });
            };

            window.confirmSubmitSale = function() {
                const form = $('saleForm');
                if (!form || !form.reportValidity()) return;

                const d = getProductData();
                if (!d) return;

                const boxQty = parseInt($('qtyInput').value, 10) || 0;
                if (boxQty <= 0 || boxQty > d.stockBox) return;

                const sellBox = parseFloat($('sellBoxInput').value) || 0;
                if (sellBox <= 0) {
                    $('sellBoxDisplay')?.focus();
                    return;
                }

                const totalPcs = boxQty * d.pcsPerBox;
                const omzet = sellBox * boxQty;
                const status = $('paymentStatusInput').value === 'lunas' ? 'LUNAS → Kas Masuk' :
                    'TEMPO → Buku Tagihan';
                const custSelect = $('customerSelect');
                const custName = custSelect?.options[custSelect.selectedIndex]?.text || 'Mitra';

                showConfirmModal({
                    title: 'Konfirmasi Simpan Penjualan',
                    message: 'Stok fisik akan dipotong otomatis sesuai kuantitas Box yang dikeluarkan.',
                    variant: 'primary',
                    confirmLabel: 'Ya, Simpan Penjualan',
                    confirmIcon: 'check_circle',
                    details: [{
                            label: 'Pelanggan / Mitra',
                            value: custName
                        },
                        {
                            label: 'Barang & Kuantitas',
                            value: `${d.name} (${boxQty} Box / ${totalPcs.toLocaleString('id-ID')} Pcs)`
                        },
                        {
                            label: 'Total Tagihan',
                            value: fmtRp(omzet),
                            colorClass: 'text-primary'
                        },
                        {
                            label: 'Status Pembayaran',
                            value: status
                        },
                    ],
                    onConfirm: () => form.submit(),
                });
            };

            window.confirmResetSaleForm = function() {
                showConfirmModal({
                    title: 'Reset Form Penjualan?',
                    message: 'Semua isian kuantitas Box, harga jual, dan metode pembayaran yang belum disimpan akan dikembalikan ke awal.',
                    variant: 'warning',
                    confirmLabel: 'Ya, Reset Form',
                    confirmIcon: 'restart_alt',
                    onConfirm: () => {
                        $('qtyInput').value = 1;
                        syncSellBoxDisplay(0);
                        setPaymentMode('lunas');
                        toggleQuickCustomerBox(false);
                        onProductChange();
                    },
                });
            };

            window.openSaleModal = function() {
                openModal('saleFormModal');
                if ($('productSelect')) {
                    onProductChange();
                }
            };

            window.openInvoiceDetail = function(btn) {
                const data = JSON.parse(btn.dataset.detail);
                $('mdInvNo').textContent = data.no_invoice;
                $('mdSoldAt').textContent = data.sold_at;
                $('mdCustomer').textContent = data.customer;
                $('mdCustomerType').textContent = data.customer_type;
                $('mdStatus').textContent = data.status;
                $('mdStatus').className = data.is_lunas ? 'text-primary font-extrabold uppercase' :
                    'text-error font-extrabold uppercase';
                $('mdDueDate').textContent = data.due_date;
                $('mdProduct').textContent = data.product;
                $('mdRatio').textContent = `Aturan Konversi: 1 Box = ${data.ratio} Pcs`;
                $('mdQty').textContent = data.qty;
                $('mdSellBox').textContent = data.sell_box;
                $('mdSubtotal').textContent = data.subtotal;
                $('mdPrintLink').href = data.print_url;
                openModal('invoiceDetailModal');
            };

            window.submitQuickCustomer = async function() {
                const nameInput = $('quickCustName');
                const typeInput = $('quickCustType');
                const phoneInput = $('quickCustPhone');
                const errEl = $('quickCustomerError');
                const btn = $('quickCustomerSubmit');

                if (!nameInput?.value.trim()) {
                    nameInput?.focus();
                    return;
                }

                errEl.classList.add('hidden');
                btn.disabled = true;

                try {
                    const res = await fetch("{{ route('outgoing-goods.customers.store') }}", {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            name: nameInput.value.trim(),
                            type: typeInput?.value || 'Toko Kelontong',
                            phone: phoneInput?.value.trim() || null,
                        }),
                    });
                    const json = await res.json();
                    if (!res.ok) {
                        throw new Error(json.message || 'Gagal menyimpan pelanggan.');
                    }
                    const select = $('customerSelect');
                    if (select) {
                        const opt = new Option(
                            json.customer.name + (json.customer.type ? ` (${json.customer.type})` : ''),
                            json.customer.id,
                            true,
                            true
                        );
                        select.add(opt);
                    }
                    nameInput.value = '';
                    if (phoneInput) phoneInput.value = '';
                    toggleQuickCustomerBox(false);
                } catch (err) {
                    errEl.textContent = err.message;
                    errEl.classList.remove('hidden');
                } finally {
                    btn.disabled = false;
                }
            };

            function getProductData() {
                const sel = $('productSelect');
                if (!sel || !sel.options[sel.selectedIndex]) return null;
                const opt = sel.options[sel.selectedIndex];
                return {
                    name: opt.dataset.name,
                    pcsPerBox: Math.max(1, parseInt(opt.dataset.pcsPerBox || 1, 10)),
                    stock: parseInt(opt.dataset.stock || 0, 10),
                    stockBox: parseInt(opt.dataset.stockBox || 0, 10),
                };
            }

            window.onProductChange = function() {
                const d = getProductData();
                if (!d) return;

                $('qtyInput').setAttribute('max', Math.max(1, d.stockBox));
                if (parseInt($('qtyInput').value, 10) > d.stockBox) {
                    $('qtyInput').value = Math.max(1, d.stockBox);
                }

                calculateTotal();
            };

            window.calculateTotal = function() {
                const d = getProductData();
                if (!d) return;

                const boxQty = parseInt($('qtyInput').value, 10) || 0;
                const sellBox = parseFloat($('sellBoxInput').value) || 0;
                const totalPcs = boxQty * d.pcsPerBox;
                const omzet = sellBox * boxQty;
                const sellPcs = sellBox / d.pcsPerBox;

                $('stockDisplay').textContent = `${d.stockBox} Box (${d.stock.toLocaleString('id-ID')} Pcs)`;
                $('totalPcsDisplay').textContent = `${totalPcs.toLocaleString('id-ID')} Pcs`;
                $('sellPcsDisplay').textContent = fmtRp(sellPcs);
                $('calcOmzet').textContent = fmtRp(omzet);

                const errBanner = $('stockErrorBanner');
                const submitBtn = $('submitSaleBtn');

                if (boxQty > d.stockBox || boxQty <= 0) {
                    errBanner.classList.remove('hidden');
                    $('stockErrorMsg').textContent =
                        `Permintaan ${boxQty} Box melebihi sisa stok fisik (${d.stockBox} Box).`;
                    if (submitBtn) {
                        submitBtn.disabled = true;
                        submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                    }
                } else {
                    errBanner.classList.add('hidden');
                    if (submitBtn) {
                        submitBtn.disabled = false;
                        submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                    }
                }
            };

            window.adjustQty = function(delta) {
                const input = $('qtyInput');
                const current = parseInt(input.value, 10) || 0;
                input.value = Math.max(1, current + delta);
                calculateTotal();
            };

            window.resetQtyToMax = function() {
                const d = getProductData();
                if (!d) return;
                $('qtyInput').value = Math.max(1, d.stockBox);
                calculateTotal();
            };

            window.setPaymentMode = function(mode) {
                const inputStatus = $('paymentStatusInput');
                if (!inputStatus) return;

                const lunas = $('pay-lunas-btn');
                const tempo = $('pay-tempo-btn');
                const picker = $('tempo-due-picker');
                const cashAccountPicker = $('cash-account-picker');
                const statusBadge = $('paymentStatusBadge');
                const inputDue = $('dueDateInput');

                if (mode === 'lunas') {
                    lunas.className =
                        'h-11 rounded-xl font-headline-sm text-body-sm flex items-center justify-center gap-1.5 transition-all bg-primary text-on-primary shadow-sm font-bold cursor-pointer';
                    tempo.className =
                        'h-11 rounded-xl font-headline-sm text-body-sm flex items-center justify-center gap-1.5 transition-all bg-surface-container text-on-surface-variant hover:text-on-surface cursor-pointer';
                    picker.classList.add('hidden');
                    cashAccountPicker.classList.remove('hidden');
                    if (statusBadge) {
                        statusBadge.textContent = 'LUNAS';
                        statusBadge.className = 'font-label-sm text-label-sm text-primary font-extrabold uppercase';
                    }
                    inputStatus.value = 'lunas';
                    if (inputDue) inputDue.required = false;
                } else {
                    tempo.className =
                        'h-11 rounded-xl font-headline-sm text-body-sm flex items-center justify-center gap-1.5 transition-all bg-error text-on-error shadow-sm font-bold cursor-pointer';
                    lunas.className =
                        'h-11 rounded-xl font-headline-sm text-body-sm flex items-center justify-center gap-1.5 transition-all bg-surface-container text-on-surface-variant hover:text-on-surface cursor-pointer';
                    picker.classList.remove('hidden');
                    cashAccountPicker.classList.add('hidden');
                    if (statusBadge) {
                        statusBadge.textContent = 'TEMPO';
                        statusBadge.className = 'font-label-sm text-label-sm text-error font-extrabold uppercase';
                    }
                    inputStatus.value = 'tempo';
                    if (inputDue) inputDue.required = true;
                }
            };

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    const topModals = ['confirmActionModal', 'invoiceDetailModal', 'saleFormModal'];
                    for (const id of topModals) {
                        const el = $(id);
                        if (el && !el.classList.contains('hidden')) {
                            closeModal(id);
                            break;
                        }
                    }
                }
            });

            document.addEventListener('DOMContentLoaded', () => {
                updateRealtimeClocks();
                setInterval(updateRealtimeClocks, 1000);

                setPaymentMode("{{ old('payment_status', 'lunas') }}");
                if ($('productSelect')) {
                    onProductChange();
                }
                @if ($errors->any())
                    openModal('saleFormModal');
                @endif
            });
        })();
    </script>
@endpush