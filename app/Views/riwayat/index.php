<?= $this->extend('layout/base') ?>

<?= $this->section('content') ?>

<div class="space-y-8">
    <!-- Konfigurasi dibawah adalah blok header halaman Riwayat Absensi (Indigo Gradient style) -->
    <div class="bg-indigo-600 rounded-3xl p-8 text-white shadow-xl shadow-indigo-900/20 relative overflow-hidden no-print">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h2 class="text-3xl font-black tracking-tighter mb-2 uppercase">RIWAYAT ABSENSI</h2>
                <p class="text-indigo-100 text-sm font-medium opacity-80 uppercase tracking-widest">Peninjauan Log Aktivitas Kehadiran Siswa</p>
            </div>
            <div class="flex gap-2">
                <button onclick="window.print()" class="bg-white/20 hover:bg-white/30 backdrop-blur-md text-white-force px-6 py-3 rounded-2xl text-[10px] font-black uppercase tracking-widest transition-all shadow-lg border border-white/30 flex items-center gap-2 active:scale-95">
                    <i class="fa-solid fa-print"></i> Cetak Laporan
                </button>
            </div>
        </div>
        <i class="fa-solid fa-book-open absolute -right-4 -bottom-4 text-9xl text-white/10"></i>
    </div>

    <!-- Konfigurasi dibawah adalah kontainer form pencarian (Filter) berdasarkan Tanggal & Kelas Siswa -->
    <!-- Filter Section -->
    <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 p-8 no-print">
        <form action="<?= base_url('admin/riwayat/filter') ?>" method="POST" class="grid grid-cols-1 md:grid-cols-12 gap-6 items-end">
            <?= csrf_field() ?>
            
            <div class="md:col-span-4 space-y-2">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Pilih Tanggal</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                        <i class="fa-regular fa-calendar-alt text-indigo-500"></i>
                    </div>
                    <input type="date" name="tanggal" value="<?= $tanggal_filter ?? date('Y-m-d') ?>" class="w-full bg-slate-50 border border-slate-200 rounded-2xl pl-12 pr-5 py-3.5 text-slate-700 font-bold focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all text-sm" required>
                </div>
            </div>
            
            <div class="md:col-span-5 space-y-2">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Penyaringan Kelas</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                        <i class="fa-solid fa-layer-group text-indigo-500"></i>
                    </div>
                    <select name="kelas_id" class="w-full bg-slate-50 border border-slate-200 rounded-2xl pl-12 pr-5 py-3.5 text-slate-700 font-bold focus:outline-none focus:border-indigo-500 transition-all text-sm appearance-none">
                        <option value="all" <?= ($kelas_filter == 'all') ? 'selected' : '' ?>>SEMUA KELAS TERDAFTAR</option>
                        <?php if(isset($kelas_list)): foreach($kelas_list as $k): ?>
                            <option value="<?= $k['id'] ?>" <?= ($kelas_filter == $k['id']) ? 'selected' : '' ?>><?= $k['nama_kelas'] ?></option>
                        <?php endforeach; endif; ?>
                    </select>
                </div>
            </div>
            
            <div class="md:col-span-3">
                <button type="submit" class="w-full py-4 bg-indigo-600 hover:bg-slate-900 text-white-force rounded-2xl shadow-xl shadow-indigo-100 transition-all text-[10px] font-black uppercase tracking-widest flex items-center justify-center gap-2 active:scale-95">
                    <i class="fa-solid fa-magnifying-glass text-white-force"></i> <span class="text-white-force">Tampilkan Log</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Konfigurasi dibawah adalah kontainer tabel untuk Menampilkan Hasil/Log Absensi harian -->
    <!-- Data Section / Table -->
    <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden printable">
        <div class="p-8 border-b border-slate-50 bg-slate-50/50 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <h3 class="text-sm font-black text-slate-800 uppercase tracking-widest flex items-center">
                <i class="fa-solid fa-clipboard-list mr-3 text-indigo-600"></i> 
                RIWAYAT ABSENSI — <span class="text-indigo-600 ml-1"><?= date('d F Y', strtotime($tanggal_filter ?? date('Y-m-d'))) ?></span>
            </h3>
            <div class="flex items-center gap-2">
                <span class="px-3 py-1 bg-indigo-50 text-indigo-600 rounded-lg text-[9px] font-black uppercase tracking-widest border border-indigo-100">
                    <?= count($riwayat) ?> Data Ditemukan
                </span>
            </div>
        </div>

        <div class="overflow-x-auto p-4">
            <table class="min-w-full border-separate border-spacing-0">
                <thead>
                    <tr class="text-left">
                        <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest bg-slate-50/50 rounded-tl-2xl">Identitas Siswa</th>
                        <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest bg-slate-50/50">Kelas</th>
                        <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest bg-slate-50/50 text-center">Status Masuk</th>
                        <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest bg-slate-50/50 text-center">Waktu Masuk</th>
                        <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest bg-slate-50/50 text-center">Status Pulang</th>
                        <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest bg-slate-50/50 text-center rounded-tr-2xl">Waktu Pulang</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    <?php if(empty($riwayat)): ?>
                    <tr>
                        <td colspan="6" class="py-20 text-center text-slate-200">
                            <i class="fa-solid fa-folder-open text-7xl mb-6 opacity-20 block"></i>
                            <p class="font-black text-[10px] uppercase tracking-widest">Tidak ada aktivitas absensi pada tanggal tersebut</p>
                        </td>
                    </tr>
                    <?php else: ?>
                        <!-- Konfigurasi dibawah adalah proses iterasi / looping variabel array hasil rekap riwayat presensi -->
                        <?php foreach($riwayat as $log): ?>
                        <tr class="hover:bg-indigo-50/30 transition-all group">
                            <td class="px-6 py-5 whitespace-nowrap">
                                <div class="text-xs font-black text-slate-800 uppercase tracking-tighter"><?= $log['nama_siswa'] ?></div>
                                <div class="text-[9px] text-slate-400 font-bold uppercase tracking-widest mt-0.5"><?= $log['nis'] ?></div>
                            </td>
                            <td class="px-6 py-5 whitespace-nowrap">
                                <span class="text-[10px] font-black text-slate-600 uppercase tracking-widest"><?= $log['nama_kelas'] ?? '-' ?></span>
                            </td>
                            <td class="px-6 py-5 whitespace-nowrap text-center">
                                <?php if($log['status_masuk'] == 'hadir'): ?>
                                    <span class="inline-flex items-center px-3 py-1.5 rounded-xl text-[9px] font-black uppercase tracking-widest bg-emerald-50 text-emerald-600 border border-emerald-100 shadow-sm transition-all group-hover:bg-emerald-600 group-hover:text-white">
                                        <i class="fa-solid fa-check-circle mr-1.5 opacity-70"></i> Hadir
                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center px-3 py-1.5 rounded-xl text-[9px] font-black uppercase tracking-widest bg-amber-50 text-amber-600 border border-amber-100 shadow-sm transition-all group-hover:bg-amber-600 group-hover:text-white">
                                        <i class="fa-solid fa-clock mr-1.5 opacity-70"></i> Terlambat
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-5 whitespace-nowrap text-center">
                                <div class="text-[11px] font-mono font-black text-slate-700 tracking-wider"><?= $log['waktu_masuk'] ?></div>
                            </td>
                            <td class="px-6 py-5 whitespace-nowrap text-center">
                                <?php if($log['status_pulang'] == 'pulang'): ?>
                                    <span class="inline-flex items-center px-3 py-1.5 rounded-xl text-[9px] font-black uppercase tracking-widest bg-sky-50 text-sky-600 border border-sky-100 shadow-sm transition-all group-hover:bg-sky-600 group-hover:text-white">
                                        <i class="fa-solid fa-share mr-1.5 opacity-70 rotate-180"></i> Pulang
                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center px-3 py-1.5 rounded-xl text-[9px] font-black uppercase tracking-widest bg-slate-50 text-slate-400 border border-slate-100 italic">
                                        Menunggu...
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-5 whitespace-nowrap text-center">
                                <div class="text-[11px] font-mono font-black <?= ($log['waktu_pulang']) ? 'text-slate-700 tracking-wider' : 'text-slate-300 italic' ?>">
                                    <?= $log['waktu_pulang'] ?? '--:--:--' ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Konfigurasi dibawah adalah Gaya CSS yang hanya dipanggil aktif ketika fitur Cetak Laporan (Print) diklik -->
<style>
@media print {
    body * { visibility: hidden; }
    .printable, .printable * { visibility: visible; }
    .printable { position: absolute; left: 0; top: 0; width: 100%; border: none; box-shadow: none; background: white; }
    /* Hide some labels for print if needed */
    .printable th, .printable td { color: black !important; padding: 12px 8px !important; font-size: 10px !important; }
}
</style>

<?= $this->endSection() ?>
