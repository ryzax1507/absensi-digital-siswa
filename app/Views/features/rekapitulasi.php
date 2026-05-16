<?= $this->extend('layout/base') ?>

<?= $this->section('content') ?>

<div class="space-y-8">
    <!-- Konfigurasi dibawah adalah blok header halaman Rekapitulasi Absensi Bulanan (Indigo Gradient style) -->
    <div class="bg-indigo-600 rounded-3xl p-8 text-white shadow-xl shadow-indigo-900/20 relative overflow-hidden no-print">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h2 class="text-3xl font-black tracking-tighter mb-2 uppercase">REKAPITULASI ABSENSI</h2>
                <p class="text-indigo-100 text-sm font-medium opacity-80 uppercase tracking-widest">Ikhtisar Kehadiran Harian Siswa per Bulan</p>
            </div>
            <div class="flex gap-2">
                <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center text-white-force border border-white/30 shadow-lg">
                    <i class="fa-solid fa-calendar-alt text-xl"></i>
                </div>
            </div>
        </div>
        <i class="fa-solid fa-chart-bar absolute -right-4 -bottom-4 text-9xl text-white/10"></i>
    </div>

    <?php if(session()->get('role') == 'superadmin'): ?>
    <?php $is_public = get_setting('REKAP_PUBLIK', '0') == '1'; ?>
    <!-- Konfigurasi dibawah adalah panel Pengaturan Akses Link Publik (Khusus Superadmin) untuk bagikan ke wali murid -->
    <div class="bg-white rounded-3xl p-6 shadow-xl shadow-slate-200/50 border border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-6 no-print transition-all">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl flex items-center justify-center <?= $is_public ? 'bg-emerald-50 text-emerald-500 border border-emerald-100' : 'bg-slate-50 text-slate-400 border border-slate-100' ?>">
                <i class="fa-solid <?= $is_public ? 'fa-globe' : 'fa-lock' ?> text-lg"></i>
            </div>
            <div>
                <h4 class="font-black text-slate-800 text-xs uppercase tracking-widest mb-1">Akses Tautan Publik</h4>
                <p class="text-[10px] text-slate-500 font-bold uppercase tracking-wider">Atur visibilitas data bagi pengguna eksternal</p>
            </div>
        </div>
        <div class="flex flex-col md:flex-row items-center gap-4 w-full md:w-auto">
            <?php if($is_public): ?>
                <div class="bg-slate-50 border border-slate-200 p-2 rounded-xl flex items-center justify-between gap-3 w-full md:w-auto">
                    <input type="text" id="publicLink" readonly value="<?= base_url('public/rekapitulasi') ?>" class="bg-transparent border-none text-[10px] w-full md:w-64 text-slate-600 font-mono focus:ring-0 cursor-text px-2">
                    <div class="flex gap-1">
                        <button type="button" onclick="navigator.clipboard.writeText(document.getElementById('publicLink').value); Swal.fire({toast: true, position: 'top-end', icon: 'success', title: 'Tersalin!', showConfirmButton: false, timer: 1500});" class="bg-white hover:bg-slate-100 text-slate-600 px-3 py-2 rounded-lg text-[10px] font-black uppercase shadow-sm border border-slate-200 transition-all focus:outline-none"><i class="fa-solid fa-copy"></i></button>
                        <a href="<?= base_url('public/rekapitulasi') ?>" target="_blank" class="bg-indigo-50 hover:bg-indigo-100 text-indigo-700 px-3 py-2 rounded-lg text-[10px] font-black uppercase shadow-sm border border-indigo-100 transition-all"><i class="fa-solid fa-external-link"></i></a>
                    </div>
                </div>
            <?php endif; ?>
            <form action="<?= base_url('admin/rekapitulasi/toggle_public') ?>" method="POST" class="w-full md:w-auto">
                <?= csrf_field() ?>
                <button type="submit" class="w-full md:w-auto px-6 py-3.5 rounded-xl text-[10px] uppercase font-black tracking-widest transition-all <?= $is_public ? 'bg-rose-500 text-white shadow-lg shadow-rose-200 hover:bg-rose-600' : 'bg-emerald-500 text-white shadow-lg shadow-emerald-200 hover:bg-emerald-600' ?> flex items-center justify-center gap-2">
                    <?= $is_public ? '<i class="fa-solid fa-lock"></i> Tarik Akses' : '<i class="fa-solid fa-globe"></i> Jadikan Publik' ?>
                </button>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <!-- Konfigurasi dibawah adalah kontainer form filter untuk memilih Periode Bulan, Tahun, dan Kelas -->
    <!-- Filter Card Section -->
    <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 p-8 no-print transition-all">
        <form action="<?= base_url('admin/rekapitulasi') ?>" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-6 items-end">
            
            <div class="md:col-span-3 space-y-2">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Periode Bulan</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                        <i class="fa-solid fa-calendar-days text-indigo-500"></i>
                    </div>
                    <select name="bulan" class="w-full bg-slate-50 border border-slate-200 rounded-2xl pl-12 pr-5 py-3.5 text-slate-700 font-bold focus:outline-none focus:border-indigo-500 transition-all text-sm appearance-none">
                        <?php 
                        $months = [
                            '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April', '05' => 'Mei', '06' => 'Juni',
                            '07' => 'Juli', '08' => 'Agustus', '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
                        ];
                        foreach($months as $m_val => $m_text): ?>
                            <option value="<?= $m_val ?>" <?= ($bulan == $m_val) ? 'selected' : '' ?>><?= $m_text ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="md:col-span-2 space-y-2">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Tahun</label>
                <input type="number" name="tahun" value="<?= $tahun ?>" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-3.5 text-slate-700 font-bold focus:outline-none focus:border-indigo-500 transition-all text-sm">
            </div>
            
            <div class="md:col-span-4 space-y-2">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Filter Berdasarkan Kelas</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                        <i class="fa-solid fa-school text-indigo-500"></i>
                    </div>
                    <select name="kelas_id" class="w-full bg-slate-50 border border-slate-200 rounded-2xl pl-12 pr-5 py-3.5 text-slate-700 font-bold focus:outline-none focus:border-indigo-500 transition-all text-sm appearance-none" required>
                        <option value="">-- PILIH RUANG KELAS --</option>
                        <?php foreach($kelas as $k): ?>
                            <option value="<?= $k['id'] ?>" <?= ($kelas_id == $k['id']) ? 'selected' : '' ?>><?= $k['nama_kelas'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
            <div class="md:col-span-3">
                <button type="submit" class="w-full py-4 bg-indigo-600 hover:bg-slate-900 text-white-force rounded-2xl shadow-xl shadow-indigo-100 transition-all text-[10px] font-black uppercase tracking-widest flex items-center justify-center gap-2 active:scale-95">
                    <i class="fa-solid fa-chart-pie text-white-force"></i> <span class="text-white-force">Tampilkan Rekap</span>
                </button>
            </div>
        </form>
    </div>

    <?php if($kelas_id): ?>
    <!-- Konfigurasi dibawah adalah Tabel Utama Rekapitulasi yang menampilkan Tanggal 1-31 dan status (H, T, S, dll) tiap siswa -->
    <!-- Data Table Section -->
    <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden printable">
        <div class="p-8 border-b border-slate-50 bg-slate-50/50 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <h3 class="text-sm font-black text-slate-800 uppercase tracking-widest flex items-center gap-2">
                <i class="fa-solid fa-list-check text-indigo-600"></i>
                REKAP BULANAN: <span class="text-indigo-600 ml-1"><?= $months[$bulan] ?> <?= $tahun ?></span>
            </h3>
            <button onclick="window.print()" class="bg-indigo-50 hover:bg-indigo-100 text-indigo-600 px-5 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all border border-indigo-100 flex items-center gap-2 active:scale-95 no-print shadow-sm">
                <i class="fa-solid fa-print"></i> Print Full Laporan
            </button>
        </div>
        
        <div class="overflow-x-auto p-4">
            <table class="min-w-full border-separate border-spacing-0 table-fixed min-w-[1200px]">
                <thead>
                    <tr class="text-left">
                        <th class="px-3 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest bg-slate-50/50 rounded-tl-2xl w-12 text-center">No</th>
                        <th class="px-4 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest bg-slate-50/50 w-64">Nama Lengkap Siswa</th>
                        <?php for($d=1; $d<=$jumlah_hari; $d++): ?>
                        <th class="px-1 py-4 text-[9px] font-black text-slate-400 uppercase text-center bg-slate-50/50 border-l border-white/50 w-10"><?= $d ?></th>
                        <?php endfor; ?>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    <?php if(empty($rekap)): ?>
                    <tr>
                        <td colspan="<?= $jumlah_hari + 2 ?>" class="py-20 text-center text-slate-200 border-dashed border-2 border-slate-50 m-4 rounded-3xl">
                            <i class="fa-solid fa-database text-6xl mb-6 opacity-20 block"></i>
                            <p class="font-black text-[10px] uppercase tracking-widest">Data Kehadiran Kosong</p>
                        </td>
                    </tr>
                    <?php else: $no=1; foreach($rekap as $r): ?>
                    <tr class="hover:bg-indigo-50/30 transition-all group">
                        <td class="px-3 py-4 text-[11px] text-slate-400 font-mono font-black text-center"><?= str_pad($no++, 2, '0', STR_PAD_LEFT) ?></td>
                        <td class="px-4 py-4">
                            <p class="text-[11px] font-black text-slate-700 uppercase tracking-tighter truncate" title="<?= esc($r['nama']) ?>"><?= esc($r['nama']) ?></p>
                        </td>
                        <?php foreach($r['harian'] as $tgl => $status): 
                            $bg = 'bg-slate-50 text-slate-200';
                            $text = $status;
                            if($status == 'H') { $bg = 'bg-emerald-500 text-white-force font-black rounded-lg shadow-sm'; }
                            elseif($status == 'T') { $bg = 'bg-amber-500 text-white-force font-black rounded-lg shadow-sm'; }
                            elseif($status == 'I') { $bg = 'bg-sky-500 text-white-force font-black rounded-lg shadow-sm'; }
                            elseif($status == 'S') { $bg = 'bg-rose-500 text-white-force font-black rounded-lg shadow-sm'; }
                            elseif($status == 'A') { $bg = 'bg-red-600 text-white-force font-black rounded-lg shadow-sm'; }
                            elseif($status == 'L') { $bg = 'bg-slate-200 text-slate-400 font-black rounded-lg'; $text = 'L'; }
                            else { $text = '-'; $bg = 'text-slate-200'; }
                        ?>
                        <td class="px-1 py-4 text-[10px] text-center border-l border-slate-50 group-hover:bg-indigo-50/50">
                            <div class="flex justify-center">
                                <span class="inline-flex items-center justify-center w-7 h-7 text-[10px] transition-transform group-hover:scale-110 <?= $bg ?>"><?= $text ?></span>
                            </div>
                        </td>
                        <?php endforeach; ?>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Konfigurasi dibawah adalah Keterangan warna dan arti singkatan huruf (Legend) -->
        <!-- Legend Section -->
        <div class="p-8 bg-slate-50/50 border-t border-slate-50 grid grid-cols-3 md:grid-cols-6 gap-4 no-print">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-xl bg-emerald-500 flex items-center justify-center text-white-force font-black text-xs">H</div>
                <span class="text-[9px] font-black text-slate-500 uppercase tracking-widest">Hadir</span>
            </div>
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-xl bg-amber-500 flex items-center justify-center text-white-force font-black text-xs">T</div>
                <span class="text-[9px] font-black text-slate-500 uppercase tracking-widest">Terlambat</span>
            </div>
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-xl bg-sky-500 flex items-center justify-center text-white-force font-black text-xs">I</div>
                <span class="text-[9px] font-black text-slate-500 uppercase tracking-widest">Izin</span>
            </div>
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-xl bg-rose-500 flex items-center justify-center text-white-force font-black text-xs">S</div>
                <span class="text-[9px] font-black text-slate-500 uppercase tracking-widest">Sakit</span>
            </div>
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-xl bg-red-600 flex items-center justify-center text-white-force font-black text-xs">A</div>
                <span class="text-[9px] font-black text-slate-500 uppercase tracking-widest">Alpa</span>
            </div>
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-xl bg-slate-200 flex items-center justify-center text-slate-400 font-black text-xs">L</div>
                <span class="text-[9px] font-black text-slate-500 uppercase tracking-widest">Libur</span>
            </div>
        </div>
    </div>
    <?php else: ?>
    <!-- Konfigurasi dibawah adalah tampilan Ilustrasi State Kosong saat User (Guru/Admin) baru membuka halaman -->
    <!-- Initial Empty State -->
    <div class="bg-white rounded-[40px] p-20 shadow-xl shadow-slate-200/50 border border-slate-100 text-center transition-all hover:scale-[1.01]">
        <div class="inline-flex items-center justify-center w-32 h-32 rounded-full bg-indigo-50 text-indigo-500 mb-8 border-4 border-white shadow-xl">
            <i class="fa-solid fa-table-list text-4xl animate-pulse"></i>
        </div>
        <h3 class="text-2xl font-black text-slate-800 mb-4 uppercase tracking-tighter">Rekapitulasi Bulanan</h3>
        <p class="text-slate-400 max-w-sm mx-auto text-xs font-bold uppercase tracking-widest leading-loose">
            Pilih <span class="text-indigo-600">Bulan, Tahun, dan Kelas</span> di atas untuk melakukan pemetaan kehadiran siswa secara komprehensif.
        </p>
    </div>
    <?php endif; ?>
</div>

<!-- Konfigurasi dibawah adalah CSS Custom untuk opsi Print Data Table Rekapitulasi -->
<style>
@media print {
    @page { size: landscape; margin: 0.5cm; }
    body { background: white !important; color: black !important; }
    aside, header, form, .no-print, .bg-indigo-600 { display: none !important; }
    main { padding: 0 !important; margin: 0 !important; width: 100% !important; }
    .bg-white { background: white !important; border: 1px solid #000 !important; border-radius: 0 !important; box-shadow: none !important; }
    table { border: 0.5px solid #000 !important; }
    th, td { border: 0.5px solid #000 !important; color: black !important; }
    .bg-emerald-500, .bg-amber-500, .bg-sky-500, .bg-rose-500, .bg-red-600, .bg-slate-200 { 
        print-color-adjust: exact; 
        -webkit-print-color-adjust: exact;
    }
}
</style>

<?= $this->endSection() ?>
