<!-- Modal Detail, Riwayat Pembayaran & Barang Belanjaan POS (Shared Partial) -->
<div id="modalDetailKasbon" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4 hidden" role="dialog" aria-modal="true" aria-labelledby="modalDetailKasbonTitle">
    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-slate-200 dark:border-slate-700 w-full max-w-2xl max-h-[90vh] flex flex-col overflow-hidden transform transition-all animate-in fade-in zoom-in-95 duration-200">
        <div class="p-4 sm:p-5 border-b border-slate-100 dark:border-slate-700/60 flex items-center justify-between bg-slate-50 dark:bg-slate-900/50 shrink-0">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-slate-700 text-white flex items-center justify-center shadow-xs text-base shrink-0">
                    <i class="bi bi-receipt-cutoff"></i>
                </div>
                <div>
                    <h3 id="modalDetailKasbonTitle" class="text-sm font-bold text-slate-900 dark:text-white leading-tight">Detail &amp; Riwayat Kasbon</h3>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400" id="detail_header_sub">-</p>
                </div>
            </div>
            <button type="button" onclick="tutupModal('modalDetailKasbon')" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-1 cursor-pointer" aria-label="Tutup modal">
                <i class="bi bi-x-lg text-sm"></i>
            </button>
        </div>

        <div class="p-4 sm:p-5 overflow-y-auto space-y-4 flex-1 custom-scrollbar">
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 p-3 rounded-xl bg-slate-50 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-700 text-xs">
                <div>
                    <span class="text-[10px] text-slate-400 block uppercase font-bold">TOTAL KASBON:</span>
                    <strong class="font-mono text-sm text-slate-800 dark:text-slate-100 font-bold" id="detail_total">Rp 0</strong>
                </div>
                <div>
                    <span class="text-[10px] text-slate-400 block uppercase font-bold">TOTAL TERBAYAR:</span>
                    <strong class="font-mono text-sm text-emerald-600 dark:text-emerald-400 font-bold" id="detail_terbayar">Rp 0</strong>
                </div>
                <div>
                    <span class="text-[10px] text-slate-400 block uppercase font-bold">SISA PIUTANG:</span>
                    <strong class="font-mono text-sm font-extrabold" id="detail_sisa">Rp 0</strong>
                </div>
                <div>
                    <span class="text-[10px] text-slate-400 block uppercase font-bold">STATUS:</span>
                    <span id="detail_status_badge">-</span>
                </div>
            </div>

            <div class="text-xs p-3 rounded-xl bg-sky-50/70 dark:bg-sky-950/20 border border-sky-200/70 dark:border-sky-900/40">
                <span class="font-bold text-sky-900 dark:text-cyan-300 block mb-0.5">Catatan / Keterangan:</span>
                <p class="text-slate-700 dark:text-slate-300" id="detail_catatan">-</p>
            </div>

            <div id="detail_section_items" class="hidden">
                <h4 class="text-xs font-bold text-slate-800 dark:text-slate-200 uppercase tracking-wider mb-2 flex items-center gap-1.5">
                    <i class="bi bi-cart-check text-sky-600"></i> Rincian Barang Belanjaan POS
                </h4>
                <div class="rounded-xl border border-slate-200 dark:border-slate-700 overflow-hidden mb-3">
                    <table class="w-full text-xs text-left">
                        <thead class="bg-slate-100 dark:bg-slate-900 text-slate-600 dark:text-slate-400 font-bold">
                            <tr>
                                <th class="p-2.5 text-center w-10">No</th>
                                <th class="p-2.5">Nama Produk</th>
                                <th class="p-2.5 text-center w-16">Qty</th>
                                <th class="p-2.5 text-right w-28">Harga Satuan</th>
                                <th class="p-2.5 text-right w-28">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody id="detail_list_items" class="divide-y divide-slate-100 dark:divide-slate-700/60 font-medium"></tbody>
                    </table>
                </div>
            </div>

            <div>
                <h4 class="text-xs font-bold text-slate-800 dark:text-slate-200 uppercase tracking-wider mb-2 flex items-center gap-1.5">
                    <i class="bi bi-clock-history text-sky-600"></i> Riwayat Setoran Pembayaran
                </h4>
                <div class="rounded-xl border border-slate-200 dark:border-slate-700 overflow-hidden">
                    <table class="w-full text-xs text-left">
                        <thead class="bg-slate-100 dark:bg-slate-900 text-slate-600 dark:text-slate-400 font-bold">
                            <tr>
                                <th class="p-2.5 text-center w-10">No</th>
                                <th class="p-2.5">Waktu Setor</th>
                                <th class="p-2.5 text-right">Nominal Setoran</th>
                                <th class="p-2.5">Keterangan</th>
                                <th class="p-2.5 text-center">Petugas</th>
                            </tr>
                        </thead>
                        <tbody id="detail_list_pembayaran" class="divide-y divide-slate-100 dark:divide-slate-700/60 font-medium"></tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="p-3 sm:p-4 border-t border-slate-100 dark:border-slate-700/60 bg-slate-50 dark:bg-slate-900/50 flex justify-end shrink-0">
            <button type="button" onclick="tutupModal('modalDetailKasbon')" class="btn btn-soft-secondary btn-sm text-xs cursor-pointer">Tutup</button>
        </div>
    </div>
</div>

<script>
if (typeof bukaModal !== 'function') {
    window.bukaModal = function(id) {
        $('#' + id).removeClass('hidden').addClass('flex');
    };
}

if (typeof tutupModal !== 'function') {
    window.tutupModal = function(id) {
        $('#' + id).addClass('hidden').removeClass('flex');
    };
}

if (typeof escapeHtml !== 'function') {
    window.escapeHtml = function(text) {
        return $('<div>').text(text || '').html();
    };
}

function bukaDetailKasbon(encId) {
    var listPembayaran = $('#detail_list_pembayaran');
    var listItems = $('#detail_list_items');
    var secItems = $('#detail_section_items');

    listPembayaran.html("<tr><td colspan='5' class='p-4 text-center text-slate-400'><i class='bi bi-arrow-repeat animate-spin text-base'></i> Memuat data...</td></tr>");
    listItems.empty();
    secItems.addClass('hidden');

    bukaModal('modalDetailKasbon');

    var payload = {};
    payload['<?= csrf_token() ?>'] = decrypter($("#csrf_token").val());
    payload.id_kasbon = encId;

    $.ajax({
        url: '<?= getURL('kasbon/detail') ?>',
        type: 'POST',
        data: payload,
        dataType: 'json',
        success: function(res) {
            if (res.csrfToken) {
                $("#csrf_token").val(encrypter(res.csrfToken));
            }
            if (res.success && res.kasbon) {
                var k = res.kasbon;
                $('#detail_header_sub').text('Pelanggan: ' + k.nama_pelanggan + (k.no_telepon && k.no_telepon !== '-' ? ' (' + k.no_telepon + ')' : ''));
                $('#detail_total').text(formatRupiah(k.total_kasbon));
                $('#detail_terbayar').text(formatRupiah(k.total_terbayar));

                var sisa = parseFloat(k.sisa_kasbon) || 0;
                var isLunas = k.status === 'lunas';
                $('#detail_sisa').text(formatRupiah(sisa))
                    .removeClass('text-rose-600 dark:text-rose-400 text-emerald-600 dark:text-emerald-400')
                    .addClass(isLunas ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400');

                if (isLunas) {
                    $('#detail_status_badge').html("<span class='inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 dark:bg-emerald-900/40 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800/60'><i class='bi bi-check-circle-fill text-[10px]'></i> Lunas</span>");
                } else {
                    $('#detail_status_badge').html("<span class='inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 dark:bg-amber-900/40 text-amber-800 dark:text-amber-300 border border-amber-200 dark:border-amber-800/60'><i class='bi bi-hourglass-split text-[10px]'></i> Belum Lunas</span>");
                }

                $('#detail_catatan').text(k.catatan && k.catatan !== '-' ? k.catatan : 'Tidak ada catatan rincian belanja.');

                if (res.items && res.items.length > 0) {
                    secItems.removeClass('hidden');
                    listItems.empty();
                    res.items.forEach(function(item, idx) {
                        var hargaSatuan = parseFloat(item.harga_jual_satuan) || 0;
                        var subtotal = parseFloat(item.subtotal_harga) || 0;
                        var rowItem = `
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-900/40 transition-colors">
                                <td class="p-2.5 text-center text-slate-400 font-mono">${idx + 1}</td>
                                <td class="p-2.5 font-semibold text-slate-800 dark:text-slate-100">${escapeHtml(item.nama_barang || 'Produk')}</td>
                                <td class="p-2.5 text-center font-mono font-bold text-slate-700 dark:text-slate-300">${item.jumlah}</td>
                                <td class="p-2.5 text-right font-mono text-slate-600 dark:text-slate-400">${formatRupiah(hargaSatuan)}</td>
                                <td class="p-2.5 text-right font-mono font-bold text-sky-600 dark:text-cyan-400">${formatRupiah(subtotal)}</td>
                            </tr>
                        `;
                        listItems.append(rowItem);
                    });
                } else {
                    secItems.addClass('hidden');
                }

                listPembayaran.empty();
                if (res.pembayaran && res.pembayaran.length > 0) {
                    res.pembayaran.forEach(function(p, idx) {
                        var row = `
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-900/40 transition-colors">
                                <td class="p-2.5 text-center text-slate-400 font-mono">${idx + 1}</td>
                                <td class="p-2.5 font-mono text-[11px] font-semibold text-slate-700 dark:text-slate-300">${p.tanggal_bayar_formatted || p.tanggal_bayar}</td>
                                <td class="p-2.5 text-right font-mono font-bold text-emerald-600 dark:text-emerald-400">${formatRupiah(p.nominal_bayar)}</td>
                                <td class="p-2.5 text-slate-600 dark:text-slate-300">${escapeHtml(p.catatan || '-')}</td>
                                <td class="p-2.5 text-center text-slate-500 font-mono text-[10px]">${escapeHtml(p.createdby || 'system')}</td>
                            </tr>
                        `;
                        listPembayaran.append(row);
                    });
                } else {
                    listPembayaran.html("<tr><td colspan='5' class='p-4 text-center text-slate-400 text-xs'>Belum ada riwayat setoran pembayaran.</td></tr>");
                }
            } else {
                showError(res.msg || 'Gagal memuat rincian kasbon.');
                tutupModal('modalDetailKasbon');
            }
        },
        error: function(xhr, status, err) {
            showError('Terjadi kesalahan koneksi server: ' + (err || status));
            tutupModal('modalDetailKasbon');
        }
    });
}

document.addEventListener('DOMContentLoaded', function() {
    var modalEl = document.getElementById('modalDetailKasbon');
    if (modalEl) {
        modalEl.addEventListener('click', function(e) {
            if (e.target === modalEl) {
                tutupModal('modalDetailKasbon');
            }
        });
    }
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modalEl && !modalEl.classList.contains('hidden')) {
            tutupModal('modalDetailKasbon');
        }
    });
});
</script>
