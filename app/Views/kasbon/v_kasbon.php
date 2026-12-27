<?= $this->include('template/v_header') ?>
<?= $this->include('template/v_appbar') ?>

<div class="space-y-6">
    <!-- Header Bar (Style Identik Riwayat Transaksi & Dashboard Omzet) -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-white dark:bg-slate-800 px-4 py-2.5 sm:py-3 rounded-[14px] border border-slate-200/80 dark:border-slate-700 shadow-xs">
        <div class="flex items-center gap-2.5">
            <div class="w-8 h-8 rounded-lg bg-sky-50 dark:bg-sky-950/50 border border-sky-200 dark:border-sky-800/60 flex items-center justify-center text-sky-600 dark:text-cyan-400 text-base shadow-xs shrink-0">
                <i class="bi bi-journal-bookmark-fill"></i>
            </div>
            <div>
                <h1 class="text-sm sm:text-base font-extrabold text-slate-900 dark:text-white tracking-tight leading-tight">Buku Kasbon &amp; Piutang Pelanggan</h1>
                <p class="text-[11px] text-slate-500 dark:text-slate-400 leading-tight">Pencatatan hutang pelanggan toko, pelunasan instan, dan riwayat cicilan bertahap</p>
            </div>
        </div>
        <div class="flex items-center gap-2 self-end sm:self-center">
            <button type="button" onclick="bukaModalTambahKasbon()" class="btn btn-primary btn-sm flex items-center gap-1.5 text-xs font-bold shadow-xs cursor-pointer">
                <i class="bi bi-plus-circle"></i> Catat Kasbon Baru
            </button>
            <a href="<?= getURL('kasir') ?>" class="btn btn-soft-primary btn-sm flex items-center gap-1.5 text-xs font-bold no-underline shadow-xs">
                <i class="bi bi-receipt-cutoff"></i> Buka Kasir POS
            </a>
        </div>
    </div>

    <!-- Metric Summary Cards (Urutan Warna Identik Riwayat Transaksi: Sky, Amber, Emerald, Purple) -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-5">
        <!-- Card 1: Sisa Piutang (Sky) -->
        <div class="card p-2.5 sm:p-4 shadow-xs border border-slate-200/80 dark:border-slate-700 border-t-4 border-t-sky-500 rounded-[14px] bg-gradient-to-b from-sky-50/60 via-white to-white dark:from-sky-950/20 dark:via-slate-800 dark:to-slate-800 flex flex-col justify-between relative overflow-hidden transition-all min-w-0">
            <div class="flex items-center justify-between gap-1.5 mb-1">
                <span class="text-[10px] sm:text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider truncate">TOTAL SISA PIUTANG</span>
                <span class="w-6 h-6 sm:w-7 sm:h-7 rounded-lg bg-sky-100/80 dark:bg-sky-950 text-sky-600 dark:text-cyan-400 flex items-center justify-center text-xs border border-sky-200 dark:border-sky-800 shrink-0">
                    <i class="bi bi-cash-coin"></i>
                </span>
            </div>
            <div class="text-base sm:text-2xl font-extrabold text-slate-900 dark:text-white font-mono tracking-tight my-0.5 truncate" id="summarySisaPiutang">
                <?= formatRupiah($summary['total_sisa_piutang'] ?? 0) ?>
            </div>
            <span class="text-[10px] text-slate-500 dark:text-slate-400 truncate">Hutang berjalan yang belum lunas</span>
        </div>

        <!-- Card 2: Total Kasbon Dicatat (Amber) -->
        <div class="card p-2.5 sm:p-4 shadow-xs border border-slate-200/80 dark:border-slate-700 border-t-4 border-t-amber-500 rounded-[14px] bg-gradient-to-b from-amber-50/60 via-white to-white dark:from-amber-950/20 dark:via-slate-800 dark:to-slate-800 flex flex-col justify-between relative overflow-hidden transition-all min-w-0">
            <div class="flex items-center justify-between gap-1.5 mb-1">
                <span class="text-[10px] sm:text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider truncate">TOTAL KASBON DICATAT</span>
                <span class="w-6 h-6 sm:w-7 sm:h-7 rounded-lg bg-amber-100/80 dark:bg-amber-950 text-amber-600 dark:text-amber-400 flex items-center justify-center text-xs border border-amber-200 dark:border-amber-800 shrink-0">
                    <i class="bi bi-journal-text"></i>
                </span>
            </div>
            <div class="text-base sm:text-2xl font-extrabold text-amber-600 dark:text-amber-400 font-mono tracking-tight my-0.5 truncate" id="summaryTotalKasbon">
                <?= formatRupiah($summary['total_kasbon'] ?? 0) ?>
            </div>
            <span class="text-[10px] text-slate-500 dark:text-slate-400 truncate">Akumulasi seluruh tagihan kasbon</span>
        </div>

        <!-- Card 3: Total Sudah Terbayar (Emerald) -->
        <div class="card p-2.5 sm:p-4 shadow-xs border border-slate-200/80 dark:border-slate-700 border-t-4 border-t-emerald-500 rounded-[14px] bg-gradient-to-b from-emerald-50/60 via-white to-white dark:from-emerald-950/20 dark:via-slate-800 dark:to-slate-800 flex flex-col justify-between relative overflow-hidden transition-all min-w-0">
            <div class="flex items-center justify-between gap-1.5 mb-1">
                <span class="text-[10px] sm:text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider truncate">TOTAL SUDAH TERBAYAR</span>
                <span class="w-6 h-6 sm:w-7 sm:h-7 rounded-lg bg-emerald-100/80 dark:bg-emerald-950 text-emerald-600 dark:text-emerald-400 flex items-center justify-center text-xs border border-emerald-200 dark:border-emerald-800 shrink-0">
                    <i class="bi bi-check-circle-fill"></i>
                </span>
            </div>
            <div class="text-base sm:text-2xl font-extrabold text-emerald-600 dark:text-emerald-400 font-mono tracking-tight my-0.5 truncate" id="summaryTotalTerbayar">
                <?= formatRupiah($summary['total_terbayar'] ?? 0) ?>
            </div>
            <span class="text-[10px] text-slate-500 dark:text-slate-400 truncate" id="summaryCountLunas">
                <?= (int) ($summary['count_lunas'] ?? 0) ?> transaksi sudah lunas
            </span>
        </div>

        <!-- Card 4: Kasbon Belum Lunas (Purple) -->
        <div class="card p-2.5 sm:p-4 shadow-xs border border-slate-200/80 dark:border-slate-700 border-t-4 border-t-purple-500 rounded-[14px] bg-gradient-to-b from-purple-50/60 via-white to-white dark:from-purple-950/20 dark:via-slate-800 dark:to-slate-800 flex flex-col justify-between relative overflow-hidden transition-all min-w-0">
            <div class="flex items-center justify-between gap-1.5 mb-1">
                <span class="text-[10px] sm:text-[11px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider truncate">KASBON BELUM LUNAS</span>
                <span class="w-6 h-6 sm:w-7 sm:h-7 rounded-lg bg-purple-100/80 dark:bg-purple-950 text-purple-600 dark:text-purple-400 flex items-center justify-center text-xs border border-purple-200 dark:border-purple-800 shrink-0">
                    <i class="bi bi-hourglass-split"></i>
                </span>
            </div>
            <div class="text-base sm:text-2xl font-extrabold text-purple-600 dark:text-purple-400 font-mono tracking-tight my-0.5 truncate" id="summaryBelumLunas">
                <?= (int) ($summary['count_belum_lunas'] ?? 0) ?> <span class="text-xs font-normal text-slate-500 dark:text-slate-400">pelanggan</span>
            </div>
            <span class="text-[10px] text-slate-500 dark:text-slate-400 truncate">Menunggu setoran pembayaran</span>
        </div>
    </div>

    <!-- Card Data Tabel Kasbon (Header Bersih & Identik Riwayat Transaksi) -->
    <div class="card shadow-sm border border-slate-200/80 dark:border-slate-700 rounded-[14px] overflow-hidden bg-white dark:bg-slate-800">
        <div class="bg-[#0284c7] text-white flex flex-col sm:flex-row sm:items-center justify-between px-4 py-3 gap-2.5 font-bold text-xs sm:text-sm">
            <span class="flex items-center gap-2">
                <i class="bi bi-journal-text text-base"></i> Daftar Rekap Kasbon Pelanggan
            </span>
            <div class="flex items-center gap-2 flex-wrap sm:flex-nowrap">
                <div class="relative flex items-center">
                    <i class="bi bi-funnel absolute left-2.5 text-slate-400 text-xs pointer-events-none z-10"></i>
                    <select id="filter-status" class="form-select input-filter font-semibold cursor-pointer w-[140px] sm:w-[150px] bg-white/95 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 shadow-xs text-slate-800 dark:text-slate-200" title="Filter Status Kasbon">
                        <option value="belum_lunas" selected>Belum Lunas</option>
                        <option value="lunas">Sudah Lunas</option>
                        <option value="semua">Semua Status</option>
                    </select>
                </div>

                <div class="relative flex items-center">
                    <i class="bi bi-calendar3 absolute left-2.5 text-slate-400 text-xs pointer-events-none z-10"></i>
                    <input type="text" id="filter-daterange" class="form-control input-daterange font-semibold cursor-pointer w-[195px] sm:w-[205px] bg-white/95 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 shadow-xs text-slate-800 dark:text-slate-200" readonly title="Filter Rentang Tanggal" />
                </div>

                <button type="button" id="btnRefresh" class="btn btn-soft-secondary btn-sm flex items-center gap-1 text-xs" title="Reset filter ke bulan ini &amp; Refresh">
                    <i class="bi bi-arrow-clockwise"></i>
                </button>
            </div>
        </div>

        <div class="p-4 overflow-x-auto">
            <table class="w-full text-xs text-left text-slate-800 dark:text-slate-200 border-collapse table-rekap" id="tabelKasbon" style="width: 100%;">
                <thead class="bg-slate-100 dark:bg-slate-900 text-slate-700 dark:text-slate-300 text-xs font-bold border-b border-slate-200 dark:border-slate-700">
                    <tr>
                        <th class="py-3 px-3 text-center w-12">No</th>
                        <th class="py-3 px-3 text-center w-28">Tanggal</th>
                        <th class="py-3 px-3 text-center w-20">Jam</th>
                        <th class="py-3 px-3 text-start min-w-[170px]">Pelanggan &amp; Catatan</th>
                        <th class="py-3 px-3 text-center w-28">Total Kasbon</th>
                        <th class="py-3 px-3 text-center w-28">Terbayar</th>
                        <th class="py-3 px-3 text-center w-28">Sisa Hutang</th>
                        <th class="py-3 px-3 text-center w-24">Status</th>
                        <th class="py-3 px-3 text-center w-36">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700 text-slate-900 dark:text-slate-100 font-medium"></tbody>
                <tfoot class="bg-slate-50 dark:bg-slate-900 font-bold border-t border-slate-200 dark:border-slate-700">
                    <tr>
                        <td colspan="4" class="py-3 px-3 text-start text-slate-700 dark:text-slate-300"><i class="bi bi-calculator me-1"></i>TOTAL:</td>
                        <td class="py-3 px-3 text-center text-sky-600 dark:text-cyan-400 font-bold text-sm font-mono" id="footerTotalKasbon">Rp 0</td>
                        <td class="py-3 px-3 text-center text-emerald-600 dark:text-emerald-400 font-bold text-sm font-mono" id="footerTotalTerbayar">Rp 0</td>
                        <td class="py-3 px-3 text-center text-rose-600 dark:text-rose-400 font-bold text-sm font-mono" id="footerSisaPiutang">Rp 0</td>
                        <td colspan="2"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<!-- Modal 1: Bayar Lunas (1-Click Settlement) -->
<div id="modalBayarLunas" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4 hidden">
    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-slate-200 dark:border-slate-700 w-full max-w-md overflow-hidden transform transition-all animate-in fade-in zoom-in-95 duration-200">
        <div class="p-4 sm:p-5 border-b border-slate-100 dark:border-slate-700/60 flex items-center justify-between bg-emerald-50 dark:bg-emerald-950/30">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-emerald-500 text-white flex items-center justify-center shadow-xs text-base shrink-0">
                    <i class="bi bi-check2-circle"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white leading-tight">Konfirmasi Pelunasan Kasbon</h3>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400">Lunaskan seluruh sisa hutang pelanggan</p>
                </div>
            </div>
            <button type="button" onclick="tutupModal('modalBayarLunas')" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-1 cursor-pointer">
                <i class="bi bi-x-lg text-sm"></i>
            </button>
        </div>

        <form id="formBayarLunas" class="p-4 sm:p-5 space-y-4">
            <input type="hidden" id="lunas_id_kasbon" name="id_kasbon">
            <input type="hidden" id="lunas_nominal" name="nominal">

            <div class="bg-slate-50 dark:bg-slate-900/60 rounded-xl p-3.5 border border-slate-200 dark:border-slate-700 space-y-2">
                <div class="flex justify-between items-center text-xs text-slate-600 dark:text-slate-300">
                    <span>Pelanggan:</span>
                    <strong class="font-bold text-slate-900 dark:text-white" id="lunas_label_nama">-</strong>
                </div>
                <div class="flex justify-between items-center text-xs text-slate-600 dark:text-slate-300">
                    <span>Nominal Pelunasan:</span>
                    <strong class="font-mono text-base font-extrabold text-emerald-600 dark:text-emerald-400" id="lunas_label_nominal">Rp 0</strong>
                </div>
            </div>

            <div>
                <label for="lunas_catatan" class="block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1">Catatan Pelunasan <span class="text-[10px] font-normal text-slate-400">(Opsional)</span></label>
                <input type="text" id="lunas_catatan" name="catatan" class="form-control" placeholder="Contoh: Lunas via tunai / transfer">
            </div>

            <div class="flex items-center justify-end gap-2 pt-2">
                <button type="button" onclick="tutupModal('modalBayarLunas')" class="btn btn-soft-secondary btn-sm text-xs cursor-pointer">Batal</button>
                <button type="submit" id="btnSubmitLunas" class="btn btn-success btn-sm text-xs font-bold flex items-center gap-1.5 shadow-sm cursor-pointer">
                    <i class="bi bi-check-lg"></i> Ya, Bayar Lunas Sekarang
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal 2: Cicil / Bayar Sebagian -->
<div id="modalBayarCicil" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4 hidden">
    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-slate-200 dark:border-slate-700 w-full max-w-md overflow-hidden transform transition-all animate-in fade-in zoom-in-95 duration-200">
        <div class="p-4 sm:p-5 border-b border-slate-100 dark:border-slate-700/60 flex items-center justify-between bg-sky-50 dark:bg-sky-950/30">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-sky-600 text-white flex items-center justify-center shadow-xs text-base shrink-0">
                    <i class="bi bi-cash"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white leading-tight">Setor Cicilan Kasbon</h3>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400">Pembayaran fleksibel / sebagian hutang</p>
                </div>
            </div>
            <button type="button" onclick="tutupModal('modalBayarCicil')" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-1 cursor-pointer">
                <i class="bi bi-x-lg text-sm"></i>
            </button>
        </div>

        <form id="formBayarCicil" class="p-4 sm:p-5 space-y-3.5">
            <input type="hidden" id="cicil_id_kasbon" name="id_kasbon">

            <div class="bg-slate-50 dark:bg-slate-900/60 rounded-xl p-3 border border-slate-200 dark:border-slate-700 flex justify-between items-center text-xs">
                <div>
                    <span class="text-slate-500 dark:text-slate-400 block text-[11px]">Pelanggan:</span>
                    <strong class="font-bold text-slate-900 dark:text-white text-sm" id="cicil_label_nama">-</strong>
                </div>
                <div class="text-right">
                    <span class="text-slate-500 dark:text-slate-400 block text-[11px]">Sisa Hutang Saat Ini:</span>
                    <strong class="font-mono font-extrabold text-rose-600 dark:text-rose-400 text-sm" id="cicil_label_sisa">Rp 0</strong>
                </div>
            </div>

            <div>
                <label for="cicil_nominal" class="block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1">Nominal Setoran (Rp) <span class="text-rose-500">*</span></label>
                <div class="flex items-center h-[38px] rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 overflow-hidden shadow-2xs focus-within:border-sky-500 focus-within:ring-1 focus-within:ring-sky-500 transition-all">
                    <span class="px-2.5 h-full flex items-center justify-center bg-slate-100 dark:bg-slate-800 text-xs font-bold text-slate-500 dark:text-slate-400 border-r border-slate-300 dark:border-slate-600 select-none">Rp</span>
                    <input type="number" id="cicil_nominal" name="nominal" class="w-full h-full text-xs font-mono font-bold px-2.5 text-slate-900 dark:text-white bg-transparent focus:outline-none no-spinner tabular-nums" placeholder="0" min="1" required>
                </div>

                <!-- Preset Nominal Cepat -->
                <div class="flex flex-wrap gap-1 mt-1.5" id="cicilPresets">
                    <button type="button" onclick="setNominalCicil(10000)" class="btn btn-soft-secondary py-0.5 px-2 text-[10px] rounded-md font-mono cursor-pointer">10.000</button>
                    <button type="button" onclick="setNominalCicil(20000)" class="btn btn-soft-secondary py-0.5 px-2 text-[10px] rounded-md font-mono cursor-pointer">20.000</button>
                    <button type="button" onclick="setNominalCicil(50000)" class="btn btn-soft-secondary py-0.5 px-2 text-[10px] rounded-md font-mono cursor-pointer">50.000</button>
                    <button type="button" onclick="setNominalCicil(100000)" class="btn btn-soft-secondary py-0.5 px-2 text-[10px] rounded-md font-mono cursor-pointer">100.000</button>
                    <button type="button" onclick="setNominalCicil('semua')" class="btn btn-soft-success py-0.5 px-2 text-[10px] rounded-md font-bold cursor-pointer">Lunas Penuh</button>
                </div>
            </div>

            <!-- Preview Sisa Setelah Bayar -->
            <div class="p-2.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 flex items-center justify-between text-xs">
                <span class="text-slate-500 dark:text-slate-400">Perkiraan Sisa Hutang:</span>
                <span id="previewSisaSetelahBayar" class="font-mono font-bold text-slate-700 dark:text-slate-200 tabular-nums">Rp 0</span>
            </div>

            <div>
                <label for="cicil_catatan" class="block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1">Catatan Tambahan <span class="text-[10px] font-normal text-slate-400">(Opsional)</span></label>
                <input type="text" id="cicil_catatan" name="catatan" class="form-control" placeholder="Contoh: Titipan anak / cicilan ke-2">
            </div>

            <div class="flex items-center justify-end gap-2 pt-2">
                <button type="button" onclick="tutupModal('modalBayarCicil')" class="btn btn-soft-secondary btn-sm text-xs cursor-pointer">Batal</button>
                <button type="submit" id="btnSubmitCicil" class="btn btn-primary btn-sm text-xs font-bold flex items-center gap-1.5 shadow-sm cursor-pointer">
                    <i class="bi bi-check-lg"></i> Simpan Pembayaran
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal 3: Rincian, Riwayat Pembayaran & Barang Belanjaan POS -->
<?= $this->include('kasbon/_modal_detail') ?>

<!-- Modal 4: Tambah Kasbon Manual -->
<div id="modalTambahKasbon" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4 hidden">
    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-2xl border border-slate-200 dark:border-slate-700 w-full max-w-md overflow-hidden transform transition-all animate-in fade-in zoom-in-95 duration-200">
        <div class="p-4 sm:p-5 border-b border-slate-100 dark:border-slate-700/60 flex items-center justify-between bg-sky-50 dark:bg-sky-950/30">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-sky-600 text-white flex items-center justify-center shadow-xs text-base shrink-0">
                    <i class="bi bi-pencil-square"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white leading-tight">Catat Kasbon Baru</h3>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400">Pencatatan langsung piutang pelanggan manual</p>
                </div>
            </div>
            <button type="button" onclick="tutupModal('modalTambahKasbon')" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-1 cursor-pointer">
                <i class="bi bi-x-lg text-sm"></i>
            </button>
        </div>

        <form id="formTambahKasbon" class="p-4 sm:p-5 space-y-3.5">
            <div>
                <label for="manual_nama" class="block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1">Nama Pelanggan <span class="text-rose-500">*</span></label>
                <input type="text" id="manual_nama" name="nama_pelanggan" class="form-control font-medium" placeholder="Contoh: Pak RT / Bu Siti" required>
            </div>

            <div>
                <label for="manual_telepon" class="block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1">No. Telepon / WhatsApp <span class="text-[10px] font-normal text-slate-400">(Opsional)</span></label>
                <input type="tel" id="manual_telepon" name="no_telepon" class="form-control font-mono" placeholder="Contoh: 08123456789">
            </div>

            <div>
                <label for="manual_nominal" class="block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1">Total Nominal Kasbon (Rp) <span class="text-rose-500">*</span></label>
                <div class="flex items-center h-[38px] rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 overflow-hidden shadow-2xs focus-within:border-sky-500 focus-within:ring-1 focus-within:ring-sky-500 transition-all">
                    <span class="px-2.5 h-full flex items-center justify-center bg-slate-100 dark:bg-slate-800 text-xs font-bold text-slate-500 dark:text-slate-400 border-r border-slate-300 dark:border-slate-600 select-none">Rp</span>
                    <input type="number" id="manual_nominal" name="total_kasbon" class="w-full h-full text-xs font-mono font-bold px-2.5 text-slate-900 dark:text-white bg-transparent focus:outline-none no-spinner tabular-nums" placeholder="0" min="1" required>
                </div>
            </div>

            <div>
                <label for="manual_catatan" class="block text-xs font-bold text-slate-800 dark:text-slate-200 mb-1">Catatan / Rincian Barang <span class="text-[10px] font-normal text-slate-400">(Opsional)</span></label>
                <textarea id="manual_catatan" name="catatan" rows="2" class="form-control" placeholder="Contoh: 2 sak beras, 1 jerigen minyak goreng"></textarea>
            </div>

            <div class="flex items-center justify-end gap-2 pt-2">
                <button type="button" onclick="tutupModal('modalTambahKasbon')" class="btn btn-soft-secondary btn-sm text-xs cursor-pointer">Batal</button>
                <button type="submit" id="btnSubmitManual" class="btn btn-primary btn-sm text-xs font-bold flex items-center gap-1.5 shadow-sm cursor-pointer">
                    <i class="bi bi-save"></i> Simpan Catatan Kasbon
                </button>
            </div>
        </form>
    </div>
</div>

<?= $this->include('template/v_footer') ?>

<script>
var tbl_kasbon = null;
var currentSisaHutangCicil = 0;

function updateSummaryCards(s) {
    if (!s) return;
    var sisa = parseFloat(s.total_sisa_piutang) || 0;
    var total = parseFloat(s.total_kasbon) || 0;
    var terbayar = parseFloat(s.total_terbayar) || 0;
    var countBelum = parseInt(s.count_belum_lunas) || 0;
    var countLunas = parseInt(s.count_lunas) || 0;

    $('#summarySisaPiutang').text(formatRupiah(sisa));
    $('#summaryTotalKasbon').text(formatRupiah(total));
    $('#summaryTotalTerbayar').text(formatRupiah(terbayar));
    $('#summaryCountLunas').text(countLunas + ' transaksi sudah lunas');
    $('#summaryBelumLunas').html(countBelum + ' <span class="text-xs font-normal text-slate-500 dark:text-slate-400">pelanggan</span>');

    $('#footerTotalKasbon').text(formatRupiah(total));
    $('#footerTotalTerbayar').text(formatRupiah(terbayar));
    $('#footerSisaPiutang').text(formatRupiah(sisa));
}

$(document).ready(function() {
    // Inisialisasi Rentang Tanggal (Identik Riwayat Transaksi: Default 1 Bulan Penuh)
    $('#filter-daterange').daterangepicker({
        startDate: moment().startOf('month'),
        endDate: moment().endOf('month'),
        linkedCalendars: false,
        showCustomRangeLabel: false,
        alwaysShowCalendars: true,
        opens: 'left',
        locale: {
            format: 'DD/MM/YYYY',
            separator: ' - ',
            applyLabel: 'Terapkan',
            cancelLabel: 'Batal',
            daysOfWeek: ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'],
            monthNames: ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember']
        }
    });

    $('#filter-daterange').on('apply.daterangepicker', function(ev, picker) {
        if (tbl_kasbon) tbl_kasbon.ajax.reload();
    });

    // Inisialisasi DataTables Kasbon
    tbl_kasbon = $('#tabelKasbon').DataTable({
        serverSide: true,
        destroy: true,
        autoWidth: false,
        order: [],
        ajax: {
            url: '<?= getURL('kasbon/table') ?>',
            type: 'post',
            dataType: 'json',
            data: function(param) {
                param["<?= csrf_token() ?>"] = decrypter($("#csrf_token").val());
                param.status = $('#filter-status').val() || 'belum_lunas';
                var drp = $('#filter-daterange').data('daterangepicker');
                if (drp) {
                    param.start_date = drp.startDate.format('YYYY-MM-DD');
                    param.end_date = drp.endDate.format('YYYY-MM-DD');
                }
                return param;
            },
            dataSrc: function(json) {
                if (json.csrfToken) {
                    $("#csrf_token").val(encrypter(json.csrfToken));
                }
                var summaryData = null;
                if (json.tambahan && json.tambahan.summary) {
                    summaryData = json.tambahan.summary;
                } else if (json.summary) {
                    summaryData = json.summary;
                }
                if (summaryData) {
                    updateSummaryCards(summaryData);
                }
                return json.data || [];
            }
        },
        columns: [
            { data: 0, className: 'text-center', orderable: false },
            { data: 1, className: 'text-center' },
            { data: 2, className: 'text-center' },
            { data: 3, className: 'text-start' },
            { data: 4, className: 'text-center font-mono' },
            { data: 5, className: 'text-center font-mono' },
            { data: 6, className: 'text-center font-mono' },
            { data: 7, className: 'text-center' },
            { data: 8, className: 'text-center', orderable: false }
        ]
    });

    // Event ganti status filter
    $('#filter-status').on('change', function() {
        if (tbl_kasbon) tbl_kasbon.ajax.reload();
    });

    // Event Refresh (Reset filter tanggal ke bulan ini & reload data)
    $('#btnRefresh').on('click', function() {
        var drp = $('#filter-daterange').data('daterangepicker');
        if (drp) {
            drp.setStartDate(moment().startOf('month'));
            drp.setEndDate(moment().endOf('month'));
        }
        $('#filter-status').val('belum_lunas');

        if (tbl_kasbon) {
            tbl_kasbon.ajax.reload();
        }
    });

    // Form Submit Bayar Lunas
    $('#formBayarLunas').on('submit', function(e) {
        e.preventDefault();
        var btn = $('#btnSubmitLunas');
        var oldHtml = btn.html();
        btn.html('<i class="bi bi-arrow-repeat animate-spin"></i> Memproses...').prop('disabled', true);

        var data = {
            id_kasbon: $('#lunas_id_kasbon').val(),
            nominal: $('#lunas_nominal').val(),
            catatan: $('#lunas_catatan').val(),
        };

        submitAjaxKasbon('<?= getURL('kasbon/bayar') ?>', data, function(res) {
            btn.html(oldHtml).prop('disabled', false);
            if (res.success) {
                tutupModal('modalBayarLunas');
                Swal.fire({
                    title: 'Berhasil Lunas!',
                    text: res.msg,
                    icon: 'success',
                    confirmButtonColor: '#0284c7',
                });
                tbl_kasbon.ajax.reload(null, false);
            } else {
                showError(res.msg || 'Gagal memproses pelunasan.');
            }
        }, function() {
            btn.html(oldHtml).prop('disabled', false);
        });
    });

    // Form Submit Bayar Cicil
    $('#formBayarCicil').on('submit', function(e) {
        e.preventDefault();
        var nominal = parseFloat($('#cicil_nominal').val()) || 0;
        if (nominal <= 0) {
            showError('Nominal pembayaran cicil harus lebih dari 0.');
            return;
        }
        if (nominal > currentSisaHutangCicil) {
            showError('Nominal pembayaran melebihi sisa hutang (Maks: ' + formatRupiah(currentSisaHutangCicil) + ').');
            return;
        }

        var btn = $('#btnSubmitCicil');
        var oldHtml = btn.html();
        btn.html('<i class="bi bi-arrow-repeat animate-spin"></i> Memproses...').prop('disabled', true);

        var data = {
            id_kasbon: $('#cicil_id_kasbon').val(),
            nominal: nominal,
            catatan: $('#cicil_catatan').val(),
        };

        submitAjaxKasbon('<?= getURL('kasbon/bayar') ?>', data, function(res) {
            btn.html(oldHtml).prop('disabled', false);
            if (res.success) {
                tutupModal('modalBayarCicil');
                Swal.fire({
                    title: 'Pembayaran Diterima!',
                    text: res.msg,
                    icon: 'success',
                    confirmButtonColor: '#0284c7',
                });
                tbl_kasbon.ajax.reload(null, false);
            } else {
                showError(res.msg || 'Gagal menyimpan cicilan.');
            }
        }, function() {
            btn.html(oldHtml).prop('disabled', false);
        });
    });

    // Event input nominal cicil update preview
    $('#cicil_nominal').on('input change', function() {
        updatePreviewCicil();
    });

    // Form Submit Tambah Manual Kasbon
    $('#formTambahKasbon').on('submit', function(e) {
        e.preventDefault();
        var nama = $.trim($('#manual_nama').val());
        var nominal = parseFloat($('#manual_nominal').val()) || 0;

        if (!nama) {
            showError('Nama pelanggan wajib diisi.');
            $('#manual_nama').focus();
            return;
        }
        if (nominal <= 0) {
            showError('Total nominal kasbon harus lebih dari 0.');
            $('#manual_nominal').focus();
            return;
        }

        var btn = $('#btnSubmitManual');
        var oldHtml = btn.html();
        btn.html('<i class="bi bi-arrow-repeat animate-spin"></i> Menyimpan...').prop('disabled', true);

        var data = {
            nama_pelanggan: nama,
            no_telepon: $('#manual_telepon').val(),
            total_kasbon: nominal,
            catatan: $('#manual_catatan').val(),
        };

        submitAjaxKasbon('<?= getURL('kasbon/simpan') ?>', data, function(res) {
            btn.html(oldHtml).prop('disabled', false);
            if (res.success) {
                tutupModal('modalTambahKasbon');
                $('#formTambahKasbon')[0].reset();
                Swal.fire({
                    title: 'Kasbon Disimpan!',
                    text: res.msg,
                    icon: 'success',
                    confirmButtonColor: '#0284c7',
                });
                tbl_kasbon.ajax.reload(null, false);
            } else {
                showError(res.msg || 'Gagal menyimpan kasbon manual.');
            }
        }, function() {
            btn.html(oldHtml).prop('disabled', false);
        });
    });
});

// Update Metrik Ringkasan di Atas & Tabel Footer
function updateSummaryCards(summary) {
    if (!summary) return;
    var sisa = summary.total_sisa_piutang || 0;
    var totalKasbon = summary.total_kasbon || 0;
    var terbayar = summary.total_terbayar || 0;
    var belumLunasCount = summary.count_belum_lunas || 0;
    var lunasCount = summary.count_lunas || 0;

    $('#summarySisaPiutang').text(formatRupiah(sisa));
    $('#summaryTotalKasbon').text(formatRupiah(totalKasbon));
    $('#summaryTotalTerbayar').text(formatRupiah(terbayar));
    $('#summaryBelumLunas').html(belumLunasCount.toLocaleString('id-ID') + ' <span class="text-xs font-normal text-slate-500 dark:text-slate-400">pelanggan</span>');
    $('#summaryCountLunas').text(lunasCount.toLocaleString('id-ID') + ' transaksi sudah lunas');

    $('#footerTotalKasbon').text(formatRupiah(totalKasbon));
    $('#footerTotalTerbayar').text(formatRupiah(terbayar));
    $('#footerSisaPiutang').text(formatRupiah(sisa));
}

// Buka Modal Bayar Lunas
function bukaModalBayarLunas(encId, nama, sisa) {
    $('#lunas_id_kasbon').val(encId);
    $('#lunas_nominal').val(sisa);
    $('#lunas_label_nama').text(nama);
    $('#lunas_label_nominal').text(formatRupiah(sisa));
    $('#lunas_catatan').val('Pelunasan langsung');
    bukaModal('modalBayarLunas');
}

// Buka Modal Cicil
function bukaModalBayarCicil(encId, nama, sisa) {
    currentSisaHutangCicil = parseFloat(sisa) || 0;
    $('#cicil_id_kasbon').val(encId);
    $('#cicil_label_nama').text(nama);
    $('#cicil_label_sisa').text(formatRupiah(currentSisaHutangCicil));
    $('#cicil_nominal').val('');
    $('#cicil_catatan').val('');
    updatePreviewCicil();
    bukaModal('modalBayarCicil');
    setTimeout(function() { $('#cicil_nominal').focus(); }, 100);
}

// Set Nominal Preset Cicil
function setNominalCicil(nominal) {
    if (nominal === 'semua') {
        $('#cicil_nominal').val(currentSisaHutangCicil);
    } else {
        var n = Math.min(nominal, currentSisaHutangCicil);
        $('#cicil_nominal').val(n);
    }
    updatePreviewCicil();
}

// Update Tampilan Sisa Setelah Cicil
function updatePreviewCicil() {
    var bayar = parseFloat($('#cicil_nominal').val()) || 0;
    var sisa = Math.max(0, currentSisaHutangCicil - bayar);
    var label = $('#previewSisaSetelahBayar');

    if (sisa <= 0 && bayar > 0) {
        label.text('Lunas (Rp 0)').removeClass('text-slate-700 dark:text-slate-200 text-rose-500').addClass('text-emerald-600 dark:text-emerald-400 font-bold');
    } else {
        label.text(formatRupiah(sisa)).removeClass('text-emerald-600 dark:text-emerald-400').addClass('text-slate-700 dark:text-slate-200 font-bold');
    }
}

// Modal detail kasbon ditangani oleh partial kasbon/_modal_detail.php

// Buka Modal Tambah Manual
function bukaModalTambahKasbon() {
    $('#formTambahKasbon')[0].reset();
    bukaModal('modalTambahKasbon');
    setTimeout(function() { $('#manual_nama').focus(); }, 100);
}

// Konfirmasi Hapus Kasbon
function hapusKasbon(encId, nama) {
    Swal.fire({
        title: 'Hapus Catatan Kasbon?',
        text: 'Kasbon atas nama "' + nama + '" dan seluruh riwayat pembayarannya akan dihapus permanen.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e11d48',
        cancelButtonColor: '#64748b',
        confirmButtonText: '<i class="bi bi-trash"></i> Ya, Hapus',
        cancelButtonText: 'Batal',
    }).then(function(result) {
        if (result.isConfirmed) {
            submitAjaxKasbon('<?= getURL('kasbon/hapus') ?>', { id_kasbon: encId }, function(res) {
                if (res.success) {
                    Swal.fire({
                        title: 'Terhapus!',
                        text: res.msg,
                        icon: 'success',
                        confirmButtonColor: '#0284c7',
                    });
                    if (tbl_kasbon) {
                        tbl_kasbon.ajax.reload(null, false);
                    }
                } else {
                    showError(res.msg || 'Gagal menghapus kasbon.');
                }
            });
        }
    });
}

// Utilitas Pembantu Modal
function bukaModal(id) {
    $('#' + id).removeClass('hidden').addClass('flex');
}

function tutupModal(id) {
    $('#' + id).addClass('hidden').removeClass('flex');
}

// Helper escape HTML
function escapeHtml(text) {
    return $('<div>').text(text || '').html();
}

// Helper AJAX dengan token CSRF
function submitAjaxKasbon(url, data, successCb, completeCb) {
    var csrf = decrypter($("#csrf_token").val());
    data['<?= csrf_token() ?>'] = csrf;

    $.ajax({
        url: url,
        type: 'POST',
        data: data,
        dataType: 'json',
        success: function(res) {
            if (res.csrfToken) {
                $("#csrf_token").val(encrypter(res.csrfToken));
            }
            if (typeof successCb === 'function') successCb(res);
        },
        error: function(xhr, status, err) {
            showError('Terjadi kesalahan koneksi server: ' + (err || status));
        },
        complete: function() {
            if (typeof completeCb === 'function') completeCb();
        }
    });
}
</script>
