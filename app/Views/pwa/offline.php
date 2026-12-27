<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#0284c7">
    <title>Offline - Kasir Bu Ifa</title>
    <script>
        (function() {
            const savedTheme = localStorage.getItem('theme') || 'dark';
            if (savedTheme === 'light') {
                document.documentElement.classList.remove('dark');
                document.documentElement.classList.add('light');
            } else {
                document.documentElement.classList.add('dark');
                document.documentElement.classList.remove('light');
            }
        })();
    </script>
    <link rel="stylesheet" href="<?= base_url('public/css/bootstrap-icons.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('public/css/template.css') ?>">
</head>
<body class="min-h-[100dvh] bg-slate-100 dark:bg-slate-900 text-slate-800 dark:text-slate-100 font-sans antialiased flex items-center justify-center p-5">
    <div class="w-full max-w-sm bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-2xl shadow-xl p-6 text-center space-y-5">
        <div class="w-16 h-16 mx-auto rounded-2xl bg-sky-50 dark:bg-sky-950/60 border border-sky-200 dark:border-sky-800 text-sky-600 dark:text-cyan-400 flex items-center justify-center text-3xl">
            <i class="bi bi-wifi-off"></i>
        </div>
        <div class="space-y-1.5">
            <h1 class="text-base font-extrabold text-slate-900 dark:text-white tracking-tight">Koneksi Internet Terputus</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">
                Pastikan Wi-Fi atau paket data Anda aktif agar transaksi kasir, stok barang, dan buku kasbon tetap sinkron dengan server.
            </p>
        </div>
        <div class="space-y-2.5 pt-1">
            <button type="button" onclick="window.location.reload()" class="btn btn-primary w-full py-3 rounded-xl text-xs font-bold flex items-center justify-center gap-2 shadow-sm">
                <i class="bi bi-arrow-clockwise text-sm"></i>
                <span>Coba Hubungkan Ulang</span>
            </button>
            <a href="<?= base_url('kasir') ?>" class="btn btn-soft-secondary w-full py-2.5 rounded-xl text-xs font-bold no-underline flex items-center justify-center gap-2">
                <i class="bi bi-shop-window"></i>
                <span>Kembali ke Kasir</span>
            </a>
        </div>
    </div>
</body>
</html>
