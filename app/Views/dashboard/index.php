<?= $this->extend('layout/base') ?>

<?= $this->section('content') ?>

<!-- Konfigurasi dibawah adalah baris kontainer grid untuk kartu-kartu statistik atas -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8 no-print">
    <!-- Konfigurasi dibawah adalah blok warna untuk Kartu Statistik Total Keseluruhan Siswa -->
    <div class="bg-gradient-to-br from-indigo-500 to-indigo-700 rounded-3xl p-6 shadow-xl shadow-indigo-200 border border-white/20 hover:shadow-indigo-300 transition-all group">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-[10px] font-black text-white-force uppercase tracking-widest mb-1 opacity-80">Total Siswa Aktif</p>
                <h3 class="text-3xl font-black text-white-force"><?= $total_siswa ?? 0 ?></h3>
            </div>
            <div class="w-14 h-14 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center text-white-force group-hover:bg-white group-hover:text-indigo-600 transition-all duration-300 border border-white/30">
                <i class="fa-solid fa-user-graduate text-xl text-white-force"></i>
            </div>
        </div>
    </div>

    <!-- Konfigurasi dibawah adalah blok warna untuk Kartu Statistik Siswa Hadir Hari Ini -->
    <div class="bg-gradient-to-br from-emerald-500 to-emerald-700 rounded-3xl p-6 shadow-xl shadow-emerald-200 border border-white/20 hover:shadow-emerald-300 transition-all group">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-[10px] font-black text-white-force uppercase tracking-widest mb-1 opacity-80">Hadir Hari Ini</p>
                <h3 class="text-3xl font-black text-white-force"><?= $hadir_hari_ini ?? 0 ?></h3>
            </div>
            <div class="w-14 h-14 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center text-white-force group-hover:bg-white group-hover:text-emerald-600 transition-all duration-300 border border-white/30">
                <i class="fa-solid fa-calendar-check text-xl text-white-force"></i>
            </div>
        </div>
    </div>

    <!-- Konfigurasi dibawah adalah blok warna untuk Kartu Statistik Siswa Terlambat Hari Ini -->
    <div class="bg-gradient-to-br from-amber-500 to-amber-700 rounded-3xl p-6 shadow-xl shadow-amber-200 border border-white/20 hover:shadow-amber-300 transition-all group">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-[10px] font-black text-white-force uppercase tracking-widest mb-1 opacity-80">Terlambat</p>
                <h3 class="text-3xl font-black text-white-force"><?= $terlambat_hari_ini ?? 0 ?></h3>
            </div>
            <div class="w-14 h-14 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center text-white-force group-hover:bg-white group-hover:text-amber-600 transition-all duration-300 border border-white/30">
                <i class="fa-solid fa-clock text-xl text-white-force"></i>
            </div>
        </div>
    </div>

    <!-- Konfigurasi dibawah adalah blok warna untuk Kartu Statistik Angka Jumlah Kelas -->
    <div class="bg-gradient-to-br from-sky-500 to-sky-700 rounded-3xl p-6 shadow-xl shadow-sky-200 border border-white/20 hover:shadow-sky-300 transition-all group">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-[10px] font-black text-white-force uppercase tracking-widest mb-1 opacity-80">Total Kelas</p>
                <h3 class="text-3xl font-black text-white-force"><?= $total_kelas ?? 0 ?></h3>
            </div>
            <div class="w-14 h-14 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center text-white-force group-hover:bg-white group-hover:text-sky-600 transition-all duration-300 border border-white/30">
                <i class="fa-solid fa-school-flag text-xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Konfigurasi dibawah adalah bungkus kontainer untuk bagian tabel log daftar pindaian (scan) terbaru -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Konfigurasi dibawah adalah panel pembungkus blok area tabel log dan notifikasinya -->
    <div class="lg:col-span-2 bg-white rounded-3xl border border-slate-100 shadow-xl shadow-slate-200/50 overflow-hidden flex flex-col">
        <div class="p-6 border-b border-slate-50 flex justify-between items-center bg-slate-50/50">
            <h3 class="text-sm font-black text-slate-800 uppercase tracking-widest flex items-center">
                <i class="fa-solid fa-bolt-lightning mr-2 text-indigo-600"></i> Log Aktivitas Terbaru
            </h3>
            <a href="<?= base_url('admin/riwayat') ?>" class="text-[10px] uppercase font-black text-indigo-600 hover:text-indigo-800 tracking-widest">Detail &rarr;</a>
        </div>
        <div class="flex-1 overflow-y-auto max-h-[400px]">
            <?php if(empty($aktivitas)): ?>
                <div class="p-12 text-center text-slate-300">
                    <i class="fa-solid fa-ghost text-5xl mb-4 opacity-20"></i>
                    <p class="font-black text-xs uppercase tracking-widest">Belum Ada Aktivitas</p>
                </div>
            <?php else: ?>
                <ul class="divide-y divide-slate-50">
                    <?php foreach($aktivitas as $log): ?>
                    <li class="p-5 hover:bg-slate-50 transition-all flex items-center justify-between group">
                        <div class="flex items-center space-x-4">
                            <div class="relative">
                                <?php 
                                    $foto_path = (!empty($log['foto']) && file_exists(FCPATH . 'uploads/foto/' . $log['foto'])) 
                                        ? base_url('uploads/foto/' . $log['foto']) 
                                        : "https://ui-avatars.com/api/?name=" . urlencode($log['nama_siswa']) . "&background=4f46e5&color=fff&bold=true";
                                ?>
                                <img class="w-11 h-11 rounded-2xl border-2 border-white shadow-md bg-white p-0.5 object-cover" src="<?= $foto_path ?>" alt="Avatar">
                                <div class="absolute -bottom-1 -right-1 w-4 h-4 rounded-full border-2 border-white <?= ($log['status_masuk'] == 'hadir' || $log['status_masuk'] == 'terlambat') ? 'bg-emerald-500' : 'bg-rose-500' ?>"></div>
                            </div>
                            <div>
                                <p class="text-xs font-black text-slate-800 uppercase tracking-tighter"><?= esc($log['nama_siswa']) ?></p>
                                <p class="text-[9px] text-slate-400 font-bold uppercase"><?= esc($log['nama_kelas'] ?? 'Siswa') ?></p>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="inline-flex px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest <?= ($log['status_masuk'] == 'hadir') ? 'bg-emerald-50 text-emerald-600 border border-emerald-100' : 'bg-amber-50 text-amber-600 border border-amber-100' ?>">
                                <?= $log['status_masuk'] ?>
                            </span>
                            <p class="text-[10px] text-slate-400 font-mono mt-1 font-bold italic"><?= $log['waktu_masuk'] ?></p>
                        </div>
                    </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Konfigurasi dibawah adalah blok Kartu Tanggal hari ini yang disertai banner background -->
    <div class="bg-gradient-to-br from-indigo-900 via-slate-900 to-indigo-950 rounded-3xl border border-white/10 shadow-lg p-8 flex flex-col justify-between relative overflow-hidden group">
        <div class="relative z-10">
            <div class="w-14 h-14 bg-white/10 backdrop-blur-xl rounded-2xl flex items-center justify-center mb-8 shadow-inner border border-white/20 group-hover:rotate-12 transition-transform duration-500">
                <i class="fa-solid fa-calendar-check text-2xl text-white-force"></i>
            </div>
            <h4 class="text-white-force font-black text-2xl mb-2 tracking-tighter uppercase"><?= \CodeIgniter\I18n\Time::now('Asia/Jakarta')->toLocalizedString('d MMMM yyyy') ?></h4>
            <p class="text-white-force opacity-70 text-sm font-medium">Sistem absensi berjalan sesuai jadwal yang telah dikonfigurasi.</p>
        </div>
        
        <div class="mt-8 relative z-10">
            <a href="<?= base_url('admin/jadwal') ?>" class="w-full block text-center bg-white text-indigo-900 hover:bg-indigo-50 font-black py-4 px-6 rounded-2xl transition-all shadow-xl shadow-indigo-950/20 uppercase text-xs tracking-widest active:scale-95">
                <i class="fa-solid fa-sliders mr-2"></i> Pengaturan Jadwal
            </a>
        </div>
        
        <!-- Decoration -->
        <i class="fa-solid fa-clock absolute -right-8 -bottom-8 text-white/5 text-[140px] rotate-12"></i>
    </div>
</div>

<!-- Konfigurasi dibawah adalah area tampilan kurva Grafik atau Line Chart perolehan jumlah siswa mingguan -->
<div class="mt-8 no-print">
    <div class="bg-white rounded-3xl p-8 border border-slate-100 shadow-xl shadow-slate-200/50 flex flex-col">
        <div class="flex justify-between items-center mb-8 pb-4 border-b border-slate-50">
            <h2 class="text-sm font-black text-slate-800 uppercase tracking-[0.2em] flex items-center">
                <i class="fa-solid fa-chart-line mr-2 text-indigo-600"></i> Statistik Kehadiran (7 Hari)
            </h2>
            <span class="px-3 py-1 bg-emerald-50 text-emerald-600 text-[9px] font-black tracking-widest uppercase rounded-full border border-emerald-100 flex items-center gap-2">
                <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-ping"></span> Live System
            </span>
        </div>
        
        <!-- Stats Grid - Modern Light Style -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-3xl p-6 text-center shadow-xl shadow-slate-200/50 border border-slate-50 group hover:scale-[1.02] transition-all duration-300">
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto mb-3 group-hover:bg-emerald-600 group-hover:text-white transition-all shadow-sm">
                    <i class="fa-solid fa-user-check text-xl"></i>
                </div>
                <h4 class="text-slate-800 font-black text-3xl mb-1 tracking-tighter"><?= $hadir_hari_ini + $terlambat_hari_ini ?></h4>
                <p class="text-slate-400 text-[9px] font-black uppercase tracking-widest">SISWA HADIR</p>
            </div>
            
            <div class="bg-white rounded-3xl p-6 text-center shadow-xl shadow-slate-200/50 border border-slate-50 group hover:scale-[1.02] transition-all duration-300">
                <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center mx-auto mb-3 group-hover:bg-rose-600 group-hover:text-white transition-all shadow-sm">
                    <i class="fa-solid fa-notes-medical text-xl"></i>
                </div>
                <h4 class="text-slate-800 font-black text-3xl mb-1 tracking-tighter"><?= $sakit_hari_ini ?></h4>
                <p class="text-slate-400 text-[9px] font-black uppercase tracking-widest">SISWA SAKIT</p>
            </div>

            <div class="bg-white rounded-3xl p-6 text-center shadow-xl shadow-slate-200/50 border border-slate-50 group hover:scale-[1.02] transition-all duration-300">
                <div class="w-12 h-12 rounded-2xl bg-sky-50 text-sky-600 flex items-center justify-center mx-auto mb-3 group-hover:bg-sky-600 group-hover:text-white transition-all shadow-sm">
                    <i class="fa-solid fa-envelope-open text-xl"></i>
                </div>
                <h4 class="text-slate-800 font-black text-3xl mb-1 tracking-tighter"><?= $izin_hari_ini ?></h4>
                <p class="text-slate-400 text-[9px] font-black uppercase tracking-widest">SISWA IZIN</p>
            </div>

            <div class="bg-white rounded-3xl p-6 text-center shadow-xl shadow-slate-200/50 border border-slate-50 group hover:scale-[1.02] transition-all duration-300">
                <div class="w-12 h-12 rounded-2xl bg-red-50 text-red-600 flex items-center justify-center mx-auto mb-3 group-hover:bg-red-600 group-hover:text-white transition-all shadow-sm">
                    <i class="fa-solid fa-user-slash text-xl"></i>
                </div>
                <h4 class="text-slate-800 font-black text-3xl mb-1 tracking-tighter"><?= $alfa_hari_ini ?></h4>
                <p class="text-slate-400 text-[9px] font-black uppercase tracking-widest">TANPA KET. (ALPA)</p>
            </div>
        </div>

        <!-- Konfigurasi dibawah adalah sebuah kanvas HTML / element box kosong untuk wadah menembakkan chart grafik menggunakan Javascript -->
        <div class="relative flex-1 w-full min-h-[300px]">
            <canvas id="siswaChart"></canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<!-- Konfigurasi dibawah adalah barisan script Javascript bawaan plugin chart.js untuk memasukkan nilai array rekap 7 hari ke dalam canvas kurva Line -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    Chart.defaults.color = '#94a3b8'; // slate-400
    Chart.defaults.font.family = "ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, Helvetica Neue, Arial, sans-serif";

    const commonOptions = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: '#1e293b', // slate-800
                titleColor: '#f8fafc', // slate-50
                bodyColor: '#e2e8f0', // slate-200
                borderColor: '#334155', // slate-700
                borderWidth: 1,
                padding: 12,
                displayColors: false,
                titleFont: { size: 13, weight: 'bold' },
                bodyFont: { size: 14 },
                callbacks: {
                    label: function(context) { return context.parsed.y + ' Trk. Kehadiran'; }
                }
            }
        },
        scales: {
            x: {
                grid: { display: false, drawBorder: false },
                ticks: { color: '#64748b' } // slate-500
            },
            y: {
                grid: {
                    color: '#334155',
                    drawBorder: false,
                    borderDash: [5, 5]
                },
                ticks: { color: '#64748b' },
                beginAtZero: true
            }
        },
        interaction: {
            intersect: false,
            mode: 'index',
        }
    };

    const labels = [
        <?php foreach ($dateRange as $value) { echo "'$value',"; } ?>
    ];
    
    const dataKehadiranSiswa = [<?php foreach ($grafikKehadiranSiswa as $value) echo "$value,"; ?>];

    if (document.getElementById('siswaChart')) {
        const ctxSiswa = document.getElementById('siswaChart').getContext('2d');
        new Chart(ctxSiswa, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Absensi Siswa',
                    data: dataKehadiranSiswa.length ? dataKehadiranSiswa : [0,0,0,0,0,0,0],
                    borderColor: '#6366f1', // indigo-500
                    backgroundColor: '#6366f1',
                    borderWidth: 3,
                    tension: 0.4,
                    pointBackgroundColor: '#1e293b', // slate-800
                    pointBorderColor: '#6366f1',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    fill: false
                }]
            },
            options: {
                ...commonOptions,
                scales: {
                    ...commonOptions.scales,
                    y: {
                        ...commonOptions.scales.y,
                        suggestedMax: Math.max(...(dataKehadiranSiswa.length ? dataKehadiranSiswa : [10])) + 5,
                    }
                }
            }
        });
    }
});
</script>

<?= $this->endSection() ?>

