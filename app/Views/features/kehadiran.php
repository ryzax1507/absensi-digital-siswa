<?= $this->extend('layout/base') ?>

<?= $this->section('content') ?>

<div class="space-y-8">
    <!-- Konfigurasi dibawah adalah blok header halaman Manajemen Kehadiran (Indigo Gradient style) -->
    <div class="bg-indigo-600 rounded-3xl p-8 text-white shadow-xl shadow-indigo-900/20 relative overflow-hidden no-print transition-all hover:shadow-indigo-500/10">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h2 class="text-3xl font-black tracking-tighter mb-2 uppercase">MANAJEMEN KEHADIRAN</h2>
                <p class="text-indigo-100 text-sm font-medium opacity-80 uppercase tracking-widest">Monitoring Masuk & Pulang Siswa Secara Instan</p>
            </div>
            <div class="flex gap-2">
                <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center text-white-force border border-white/30 shadow-lg">
                    <i class="fa-solid fa-tower-broadcast text-xl animate-pulse text-white-force"></i>
                </div>
            </div>
        </div>
        <i class="fa-solid fa-wave-square absolute -right-4 -bottom-4 text-9xl text-white/10 opacity-20"></i>
    </div>

    <!-- Konfigurasi dibawah adalah kumpulan Card Statistik (Rekap Data Absensi Hari Ini) untuk Hadir, Telat, Izin, Sakit, Alpa -->
    <!-- Summary Stats (Modern Light Cards) -->
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
        <!-- Hadir -->
        <div class="bg-white rounded-3xl p-6 shadow-xl shadow-slate-200/50 border border-slate-100 flex flex-col items-center text-center group hover:scale-[1.05] transition-all duration-300">
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-4 group-hover:bg-emerald-600 group-hover:text-white transition-all shadow-sm">
                <i class="fa-solid fa-check-double text-xl"></i>
            </div>
            <h4 class="text-2xl font-black text-slate-800 tracking-tighter"><?= $stats['hadir'] ?></h4>
            <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mt-1">HADIR TEPAT</p>
        </div>
        <!-- Lambat -->
        <div class="bg-white rounded-3xl p-6 shadow-xl shadow-slate-200/50 border border-slate-100 flex flex-col items-center text-center group hover:scale-[1.05] transition-all duration-300">
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center mb-4 group-hover:bg-amber-600 group-hover:text-white transition-all shadow-sm">
                <i class="fa-solid fa-clock text-xl"></i>
            </div>
            <h4 class="text-2xl font-black text-slate-800 tracking-tighter"><?= $stats['telat'] ?></h4>
            <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mt-1">TERLAMBAT</p>
        </div>
        <!-- Izin -->
        <div class="bg-white rounded-3xl p-6 shadow-xl shadow-slate-200/50 border border-slate-100 flex flex-col items-center text-center group hover:scale-[1.05] transition-all duration-300">
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center mb-4 group-hover:bg-blue-600 group-hover:text-white transition-all shadow-sm">
                <i class="fa-solid fa-envelope-open text-xl"></i>
            </div>
            <h4 class="text-2xl font-black text-slate-800 tracking-tighter"><?= $stats['izin'] ?></h4>
            <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mt-1">IZIN</p>
        </div>
        <!-- Sakit -->
        <div class="bg-white rounded-3xl p-6 shadow-xl shadow-slate-200/50 border border-slate-100 flex flex-col items-center text-center group hover:scale-[1.05] transition-all duration-300">
            <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center mb-4 group-hover:bg-rose-600 group-hover:text-white transition-all shadow-sm">
                <i class="fa-solid fa-hospital-user text-xl"></i>
            </div>
            <h4 class="text-2xl font-black text-slate-800 tracking-tighter"><?= $stats['sakit'] ?></h4>
            <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mt-1">SAKIT</p>
        </div>
        <!-- Alpa -->
        <div class="bg-white rounded-3xl p-6 shadow-xl shadow-slate-200/50 border border-slate-100 flex flex-col items-center text-center group hover:scale-[1.05] transition-all duration-300">
            <div class="w-12 h-12 rounded-2xl bg-red-50 text-red-600 flex items-center justify-center mb-4 group-hover:bg-red-600 group-hover:text-white transition-all shadow-sm">
                <i class="fa-solid fa-user-xmark text-xl"></i>
            </div>
            <h4 class="text-2xl font-black text-slate-800 tracking-tighter"><?= $stats['alpa'] ?></h4>
            <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mt-1">ALPA</p>
        </div>
    </div>

    <!-- Konfigurasi dibawah adalah Layout Utama yang membagi 2 kolom: Tabel Live Aktivitas (Kiri) dan Sidebar Akses Cepat (Kanan) -->
    <!-- Live Table & Actions -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Aktivitas Terbaru Card -->
        <div class="lg:col-span-2 bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden flex flex-col">
            <div class="p-8 border-b border-slate-50 flex justify-between items-center bg-slate-50/50">
                <h3 class="text-sm font-black text-slate-800 uppercase tracking-widest flex items-center gap-2">
                    <i class="fa-solid fa-bolt text-amber-500"></i>
                    Aktivitas Masuk Terbaru
                </h3>
                <span class="px-2 py-1 bg-white rounded-lg text-[8px] font-black text-slate-400 border border-slate-100 uppercase tracking-[0.2em]">Real-time Update</span>
            </div>
            <div class="flex-grow overflow-x-auto p-4">
                <table class="min-w-full border-separate border-spacing-0">
                    <thead>
                        <tr class="text-left">
                            <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest bg-slate-50/50 rounded-tl-2xl">Nama Murid</th>
                            <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest bg-slate-50/50">Waktu Masuk</th>
                            <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest bg-slate-50/50 text-right rounded-tr-2xl">Status Pulang</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        <?php if(empty($recent)): ?>
                        <tr>
                            <td colspan="3" class="py-20 text-center text-slate-200">
                                <i class="fa-solid fa-satellite-dish text-6xl mb-6 opacity-20 block"></i>
                                <p class="font-black text-[10px] uppercase tracking-widest leading-loose">Menunggu data absensi masuk...</p>
                            </td>
                        </tr>
                        <?php else: foreach($recent as $r): ?>
                        <tr class="hover:bg-indigo-50/30 transition-all group">
                            <td class="px-6 py-5 whitespace-nowrap">
                                <div class="flex items-center gap-4">
                                    <div class="w-11 h-11 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-indigo-600 shadow-sm border border-white dark:border-slate-700 overflow-hidden ring-2 ring-slate-50 dark:ring-slate-900 transition-all group-hover:ring-indigo-200">
                                        <?php if(!empty($r['foto']) && file_exists(FCPATH . 'uploads/foto/' . $r['foto'])): ?>
                                            <img src="<?= base_url('uploads/foto/' . $r['foto']) ?>" class="w-full h-full object-cover">
                                        <?php else: ?>
                                            <span class="text-sm font-black uppercase text-indigo-600"><?= substr($r['nama_siswa'], 0, 1) ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <div>
                                        <div class="text-xs font-black text-slate-800 uppercase tracking-tighter"><?= esc($r['nama_siswa']) ?></div>
                                        <div class="text-[9px] text-slate-400 font-bold uppercase tracking-widest mt-0.5"><?= esc($r['nama_kelas']) ?></div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-5 whitespace-nowrap">
                                <div class="flex flex-col gap-1">
                                    <span class="text-[11px] font-black font-mono text-emerald-600 tracking-wider"><?= $r['waktu_masuk'] ?></span>
                                    <?php if($r['status_masuk'] == 'hadir'): ?>
                                        <span class="inline-flex items-center w-fit px-2 py-0.5 rounded-full text-[7px] font-black uppercase tracking-widest bg-emerald-50 text-emerald-600 border border-emerald-100 dark:bg-emerald-500/10 dark:text-emerald-400 dark:border-emerald-500/20">
                                            TEPAT WAKTU
                                        </span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center w-fit px-2 py-0.5 rounded-full text-[7px] font-black uppercase tracking-widest bg-amber-50 text-amber-600 border border-amber-100 dark:bg-amber-500/10 dark:text-amber-400 dark:border-amber-500/20">
                                            TERLAMBAT
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="px-6 py-5 whitespace-nowrap text-right">
                                <?php if($r['waktu_pulang']): ?>
                                    <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl text-[9px] font-black uppercase tracking-widest bg-sky-50 text-sky-600 border border-sky-100 shadow-sm transition-all group-hover:bg-sky-600 group-hover:text-white dark:bg-sky-500/10 dark:text-sky-400 dark:border-sky-500/20">
                                        <i class="fa-solid fa-sign-out rotate-180 opacity-70"></i> PULANG: <?= $r['waktu_pulang'] ?>
                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl text-[9px] font-black uppercase tracking-widest bg-amber-50 text-amber-600 border border-amber-100 shadow-sm dark:bg-amber-500/10 dark:text-amber-400 dark:border-amber-500/20">
                                        <span class="w-1.5 h-1.5 bg-amber-500 rounded-full animate-pulse"></span> DI SEKOLAH
                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Konfigurasi dibawah adalah Panel Samping (Sidebar) untuk tombol Scan Cepat dan Detail Status -->
        <!-- Quick Access / Sidebar Info -->
        <div class="space-y-8">
            <!-- Scan Quick Access -->
            <div class="bg-indigo-600 rounded-[40px] p-8 text-white shadow-xl shadow-indigo-200 relative overflow-hidden group">
                <div class="relative z-10">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-14 h-14 bg-white/20 backdrop-blur-md rounded-[20px] border border-white/30 flex items-center justify-center text-white-force group-hover:rotate-12 transition-all shadow-lg">
                            <i class="fa-solid fa-qrcode text-2xl text-white-force"></i>
                        </div>
                        <h3 class="font-black text-xl uppercase tracking-tighter">Scan Cepat</h3>
                    </div>
                    <p class="text-indigo-100 text-sm font-medium mb-8 leading-relaxed opacity-90 italic">Klik tombol di bawah untuk membuka kamera dan mulai memproses scan QR absen.</p>
                    <a href="<?= base_url('absensi/scan') ?>" target="_blank" class="w-full flex items-center justify-center gap-2 py-4 bg-white text-indigo-600 font-black rounded-2xl hover:bg-slate-900 hover:text-white transition-all shadow-xl shadow-indigo-900/20 uppercase text-xs tracking-widest active:scale-95">
                        <i class="fa-solid fa-camera-retro"></i> BUKA KAMERASCAN
                    </a>
                </div>
                <i class="fa-solid fa-expand absolute -right-6 -bottom-6 text-white/5 text-[150px]"></i>
            </div>

            <!-- Konfigurasi dibawah adalah panel Rincian Status Populasi (Siswa Hadir vs Belum Hadir) secara Real-time -->
            <!-- Detailed Day Stats -->
            <div class="bg-white rounded-[40px] p-8 border border-slate-100 shadow-xl shadow-slate-200/50">
                <h3 class="text-sm font-black text-slate-800 mb-6 flex items-center gap-3 uppercase tracking-widest">
                    <i class="fa-solid fa-circle-info text-blue-500"></i>
                    Status Kehadiran Hari Ini
                </h3>
                <div class="space-y-3">
                    <div class="flex justify-between items-center group">
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest border-b border-dashed border-slate-100 group-hover:text-indigo-600 transition-all">Total Populasi</span>
                        <span class="text-lg font-black text-slate-800 group-hover:scale-110 transition-all"><?= $stats['total_siswa'] ?></span>
                    </div>
                    
                    <div class="flex justify-between items-center group p-4 bg-slate-50/50 rounded-2xl border border-slate-100">
                        <div class="flex flex-col">
                            <span class="text-[9px] font-black text-emerald-600 uppercase tracking-widest">Sudah Terekam</span>
                            <?php $total_absen = $stats['hadir'] + $stats['telat'] + $stats['sakit'] + $stats['izin'] + $stats['alpa']; ?>
                            <span class="text-[9px] text-slate-400 font-bold italic italic uppercase">Siswa Aktif</span>
                        </div>
                        <span class="text-2xl font-black text-emerald-600"><?= $total_absen ?></span>
                    </div>

                    <div class="flex justify-between items-center group p-4 bg-rose-50/50 rounded-2xl border border-rose-100">
                        <div class="flex flex-col">
                            <span class="text-[9px] font-black text-rose-600 uppercase tracking-widest">Belum Hadir</span>
                            <span class="text-[9px] text-slate-400 font-bold italic italic uppercase tracking-widest">Menunggu Update</span>
                        </div>
                        <span class="text-2xl font-black text-rose-600"><?= $stats['total_siswa'] - $total_absen ?></span>
                    </div>
                </div>
                
                <div class="mt-8 p-4 bg-indigo-50 rounded-2xl border border-indigo-100 flex items-start gap-4">
                    <i class="fa-solid fa-lightbulb text-indigo-500 mt-1"></i>
                    <p class="text-[9px] text-indigo-600 font-bold uppercase leading-relaxed tracking-widest">Data di atas diperbarui secara otomatis ketika terdapat penambahan absensi melalui sistem scan maupun manual.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
