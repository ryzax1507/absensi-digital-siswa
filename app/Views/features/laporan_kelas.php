<?= $this->extend('layout/base') ?>

<?= $this->section('content') ?>

<div class="space-y-8">
    <!-- Konfigurasi dibawah adalah blok header halaman Ringkasan Rekap Kehadiran (Indigo Gradient style) -->
    <div class="bg-indigo-600 rounded-3xl p-8 text-white shadow-xl shadow-indigo-900/20 relative overflow-hidden no-print">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h2 class="text-3xl font-black tracking-tighter mb-2 uppercase">RINGKASAN KEHADIRAN</h2>
                <p class="text-indigo-100 text-sm font-medium opacity-80 uppercase tracking-widest">Akumulasi & Statistik Ketidakhadiran per Bulan</p>
            </div>
            <div class="flex gap-2">
                <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center text-white-force border border-white/30 shadow-lg">
                    <i class="fa-solid fa-chart-pie text-xl"></i>
                </div>
            </div>
        </div>
        <i class="fa-solid fa-list-check absolute -right-4 -bottom-4 text-9xl text-white/10 opacity-20 rotate-12"></i>
    </div>

    <!-- Konfigurasi dibawah adalah kontainer filter untuk memilih Bulan, Tahun, dan Kelas -->
    <!-- Filter Card Section -->
    <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 p-8 no-print transition-all">
        <form action="<?= base_url('admin/laporan-kelas') ?>" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-6 items-end">
            
            <div class="md:col-span-3 space-y-2">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Periode Bulan</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                        <i class="fa-solid fa-calendar-days text-indigo-500"></i>
                    </div>
                    <select name="bulan" class="w-full bg-slate-50 border border-slate-200 rounded-2xl pl-12 pr-5 py-3.5 text-slate-700 font-bold focus:outline-none focus:border-indigo-500 transition-all text-sm appearance-none">
                        <?php $months = ['01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April','05'=>'Mei','06'=>'Juni','07'=>'Juli','08'=>'Agustus','09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember']; ?>
                        <?php foreach($months as $m => $name): ?>
                            <option value="<?= $m ?>" <?= ($bulan == $m) ? 'selected' : '' ?>><?= $name ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="md:col-span-2 space-y-2">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Tahun</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                        <i class="fa-solid fa-calendar-check text-indigo-500"></i>
                    </div>
                    <select name="tahun" class="w-full bg-slate-50 border border-slate-200 rounded-2xl pl-12 pr-5 py-3.5 text-slate-700 font-bold focus:outline-none focus:border-indigo-500 transition-all text-sm appearance-none">
                        <?php for($y=2024; $y<=2026; $y++): ?>
                            <option value="<?= $y ?>" <?= ($tahun == $y) ? 'selected' : '' ?>><?= $y ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
            </div>
            
            <div class="md:col-span-4 space-y-2">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Pilih Kelas</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                        <i class="fa-solid fa-school text-indigo-500"></i>
                    </div>
                    <select name="kelas_id" class="w-full bg-slate-50 border border-slate-200 rounded-2xl pl-12 pr-5 py-3.5 text-slate-700 font-bold focus:outline-none focus:border-indigo-500 transition-all text-sm appearance-none" required>
                        <option value="">-- DAFTAR KELAS --</option>
                        <?php foreach($kelas as $k): ?>
                            <option value="<?= $k['id'] ?>" <?= ($kelas_id == $k['id']) ? 'selected' : '' ?>><?= $k['nama_kelas'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
            <div class="md:col-span-3">
                <button type="submit" class="w-full py-4 bg-indigo-600 hover:bg-slate-900 text-white-force rounded-2xl shadow-xl shadow-indigo-100 transition-all text-[10px] font-black uppercase tracking-widest flex items-center justify-center gap-2 active:scale-95">
                    <i class="fa-solid fa-chart-line text-white-force"></i> <span class="text-white-force">Tampilkan Summary</span>
                </button>
            </div>
        </form>
    </div>

    <?php if($kelas_id): ?>
    <!-- Konfigurasi dibawah adalah Tabel Ringkasan (Rekap Akumulasi Total Hadir, Izin, Sakit, Alpa per siswa) -->
    <!-- Summary Table Section -->
    <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden printable">
        <div class="p-8 border-b border-slate-50 bg-slate-50/50 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <h3 class="text-sm font-black text-slate-800 uppercase tracking-widest flex items-center gap-2">
                <i class="fa-solid fa-clipboard-check text-indigo-600"></i>
                SUMMARY: <span class="text-indigo-600 ml-1"><?= $months[$bulan] ?> <?= $tahun ?></span>
            </h3>
            <button onclick="window.print()" class="bg-indigo-50 hover:bg-indigo-100 text-indigo-600 px-5 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all border border-indigo-100 flex items-center gap-2 active:scale-95 no-print shadow-sm">
                <i class="fa-solid fa-print"></i> CETAK RINGKASAN
            </button>
        </div>
        
        <div class="overflow-x-auto p-4">
            <table class="min-w-full border-separate border-spacing-0">
                <thead>
                    <tr class="text-left font-black text-slate-400 uppercase tracking-widest text-[10px]">
                        <th class="px-6 py-4 bg-slate-50/50 rounded-tl-2xl w-16 text-center">No</th>
                        <th class="px-6 py-4 bg-slate-50/50">Identitas Siswa</th>
                        <th class="px-6 py-4 bg-slate-50/50 text-center text-emerald-600">H</th>
                        <th class="px-6 py-4 bg-slate-50/50 text-center text-amber-600">T</th>
                        <th class="px-6 py-4 bg-slate-50/50 text-center text-rose-600">S</th>
                        <th class="px-6 py-4 bg-slate-50/50 text-center text-blue-600">I</th>
                        <th class="px-6 py-4 bg-slate-50/50 text-center text-red-600">A</th>
                        <th class="px-6 py-4 bg-indigo-600 text-white shadow-lg text-center rounded-tr-2xl">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    <?php if(empty($stat)): ?>
                    <tr>
                        <td colspan="8" class="py-20 text-center text-slate-200 border-dashed border-2 border-slate-50 m-4 rounded-3xl">
                            <i class="fa-solid fa-box-archive text-6xl mb-6 opacity-20 block"></i>
                            <p class="font-black text-[10px] uppercase tracking-widest">Data ringkasan tidak ditemukan</p>
                        </td>
                    </tr>
                    <?php else: ?>
                        <?php $no=1; foreach($stat as $s): ?>
                        <tr class="hover:bg-indigo-50/30 transition-all group">
                            <td class="px-6 py-5 whitespace-nowrap text-center">
                                <span class="text-xs font-mono font-black text-slate-300"><?= str_pad($no++, 2, '0', STR_PAD_LEFT) ?></span>
                            </td>
                            <td class="px-6 py-5 whitespace-nowrap">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-2xl bg-slate-50 flex items-center justify-center text-slate-400 shadow-sm border border-slate-100 group-hover:bg-white group-hover:text-indigo-600 transition-all">
                                        <i class="fa-solid fa-user-graduate"></i>
                                    </div>
                                    <div>
                                        <p class="text-xs font-black text-slate-800 uppercase tracking-tighter"><?= $s['nama'] ?></p>
                                        <p class="text-[9px] text-slate-400 font-bold uppercase tracking-widest mt-0.5"><?= $s['nis'] ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-5 whitespace-nowrap text-center text-emerald-600 font-bold text-sm"><?= $s['hadir'] ?></td>
                            <td class="px-6 py-5 whitespace-nowrap text-center text-amber-600 font-bold text-sm"><?= $s['telat'] ?></td>
                            <td class="px-6 py-5 whitespace-nowrap text-center text-rose-600 font-bold text-sm"><?= $s['sakit'] ?></td>
                            <td class="px-6 py-5 whitespace-nowrap text-center text-blue-600 font-bold text-sm"><?= $s['izin'] ?></td>
                            <td class="px-6 py-5 whitespace-nowrap text-center text-red-600 font-bold text-sm"><?= $s['alpa'] ?></td>
                            <td class="px-6 py-5 whitespace-nowrap text-center bg-indigo-50/50 font-black text-indigo-700 text-lg group-hover:bg-indigo-600 group-hover:text-white transition-all"><?= $s['total'] ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Konfigurasi dibawah adalah Keterangan Singkatan (H, T, S, I, A) -->
        <!-- Legend Section -->
        <div class="p-8 bg-slate-50/50 border-t border-slate-50 grid grid-cols-2 md:grid-cols-5 gap-4 no-print">
            <div class="flex items-center gap-3">
                <span class="text-[10px] font-black text-emerald-600 uppercase tracking-[0.2em] w-12 border-r border-emerald-100">Hadir</span>
                <span class="text-[9px] font-bold text-slate-400 uppercase italic">Tepat Waktu</span>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-[10px] font-black text-amber-600 uppercase tracking-[0.2em] w-12 border-r border-amber-100">Telat</span>
                <span class="text-[9px] font-bold text-slate-400 uppercase italic">Terlambat</span>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-[10px] font-black text-rose-600 uppercase tracking-[0.2em] w-12 border-r border-rose-100">Sakit</span>
                <span class="text-[9px] font-bold text-slate-400 uppercase italic">Izin Sakit</span>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-[10px] font-black text-blue-600 uppercase tracking-[0.2em] w-12 border-r border-blue-100">Izin</span>
                <span class="text-[9px] font-bold text-slate-400 uppercase italic">Kepentingan</span>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-[10px] font-black text-red-600 uppercase tracking-[0.2em] w-12 border-r border-red-100">Alpa</span>
                <span class="text-[9px] font-bold text-slate-400 uppercase italic">Tanpa Keterangan</span>
            </div>
        </div>
    </div>
    <?php else: ?>
    <!-- Konfigurasi dibawah adalah tampilan Ilustrasi State Kosong saat User (Guru/Admin) baru membuka halaman -->
    <!-- Initial Empty State -->
    <div class="bg-white rounded-[40px] p-20 shadow-xl shadow-slate-200/50 border border-slate-100 text-center transition-all hover:scale-[1.01]">
        <div class="inline-flex items-center justify-center w-32 h-32 rounded-full bg-indigo-50 text-indigo-500 mb-8 border-4 border-white shadow-xl">
            <i class="fa-solid fa-list-check text-4xl animate-pulse"></i>
        </div>
        <h3 class="text-2xl font-black text-slate-800 mb-4 uppercase tracking-tighter">Ringkasan Kehadiran</h3>
        <p class="text-slate-400 max-w-sm mx-auto text-xs font-bold uppercase tracking-widest leading-loose">
            Pilih <span class="text-indigo-600">Bulan, Tahun, dan Kelas</span> di atas untuk melihat statistik akumulasi kehadiran murid secara instan.
        </p>
    </div>
    <?php endif; ?>
</div>

<!-- Konfigurasi CSS dibawah adalah khusus untuk mengatur layout halaman saat tombol Print (Cetak Ringkasan) diklik -->
<style>
@media print {
    @page { size: portrait; margin: 1cm; }
    body { background: white !important; color: black !important; }
    aside, header, form, nav, .no-print, .bg-indigo-600 { display: none !important; }
    main { padding: 0 !important; margin: 0 !important; width: 100% !important; }
    .bg-white { background: white !important; border: 1px solid #000 !important; border-radius: 0 !important; box-shadow: none !important; }
    table { width: 100% !important; border: 1px solid #000 !important; }
    th, td { border: 1px solid #000 !important; color: black !important; padding: 4px !important; font-size: 10px !important; }
    .text-emerald-600, .text-amber-600, .text-rose-600, .text-blue-600, .text-red-600 { color: black !important; font-weight: bold !important; opacity: 1 !important; }
}
</style>

<?= $this->endSection() ?>
