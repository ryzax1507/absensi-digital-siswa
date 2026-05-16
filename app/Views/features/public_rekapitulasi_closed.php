<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekapitulasi Tertutup - <?= get_setting('NAMA_SEKOLAH', 'SMKN 4 TAKALAR') ?></title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-6 selection:bg-indigo-500 selection:text-white">

    <div class="bg-white/80 backdrop-blur-xl rounded-[40px] shadow-2xl shadow-indigo-900/10 p-12 max-w-lg w-full text-center border border-white relative overflow-hidden">
        <!-- Konfigurasi dibawah adalah Dekorasi blur latar belakang agar tampilan lebih modern -->
        <!-- Decoration -->
        <div class="absolute -top-24 -right-24 w-48 h-48 bg-rose-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
        <div class="absolute -bottom-24 -left-24 w-48 h-48 bg-indigo-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>

        <div class="relative z-10 w-24 h-24 bg-rose-50 mx-auto rounded-3xl flex items-center justify-center text-rose-500 shadow-xl shadow-rose-200 mb-8 border border-rose-100 transform -rotate-6">
            <i class="fa-solid fa-lock text-4xl"></i>
        </div>

        <h1 class="text-3xl font-black text-slate-800 tracking-tighter mb-4">Akses Ditutup</h1>
        <p class="text-slate-500 font-medium text-sm leading-relaxed mb-10">
            Mohon maaf, halaman <strong>Rekapitulasi Absensi Publik</strong> saat ini sedang diprivate/dinonaktifkan oleh administrator sekolah. Silakan hubungi petugas/operator untuk informasi lebih lanjut.
        </p>

        <!-- Konfigurasi dibawah adalah Tombol Kembali Ke Beranda/Login -->
        <a href="<?= base_url() ?>" class="inline-flex items-center justify-center gap-3 w-full bg-slate-900 hover:bg-indigo-600 text-white font-black py-4 px-8 rounded-2xl text-[10px] uppercase tracking-[0.2em] shadow-xl shadow-slate-900/20 hover:shadow-indigo-600/30 transition-all duration-300 transform active:scale-95 group">
            <i class="fa-solid fa-arrow-left"></i>
            Kembali ke Beranda
        </a>
    </div>

</body>
</html>
