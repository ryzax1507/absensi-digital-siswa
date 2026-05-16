<?= $this->extend('layout/base') ?>

<?= $this->section('content') ?>
<div class="space-y-6">
    <!-- Konfigurasi dibawah adalah blok header Halaman Generate Laporan yang berisi filter Bulan, Tahun, dan Kelas -->
    <!-- Header Page / Dashboard style filter -->
    <div class="bg-indigo-600 rounded-3xl p-8 text-white shadow-xl shadow-indigo-900/20 relative overflow-hidden no-print">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h2 class="text-3xl font-black tracking-tighter mb-2">GENERATE LAPORAN</h2>
                <p class="text-indigo-100 text-sm font-medium opacity-80 uppercase tracking-widest">Unduh Laporan Absensi Bulanan Per Kelas</p>
            </div>
            
            <form action="<?= base_url('admin/laporan') ?>" method="GET" class="flex flex-wrap items-end gap-3 bg-white/10 p-4 rounded-2xl backdrop-blur-md border border-white/20">
                <div class="space-y-1">
                    <label class="text-[10px] font-black uppercase text-indigo-200 ml-1">Bulan</label>
                    <select name="bulan" class="bg-slate-900/50 border border-white/20 rounded-xl px-4 py-2 text-sm text-white focus:ring-2 focus:ring-white focus:outline-none w-full min-w-[140px]">
                        <?php 
                        $months = ['01'=>'Januari', '02'=>'Februari', '03'=>'Maret', '04'=>'April', '05'=>'Mei', '06'=>'Juni', '07'=>'Juli', '08'=>'Agustus', '09'=>'September', '10'=>'Oktober', '11'=>'November', '12'=>'Desember'];
                        foreach($months as $mv => $mt): ?>
                            <option value="<?= $mv ?>" <?= ($bulan == $mv) ? 'selected' : '' ?> class="text-slate-900"><?= $mt ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="space-y-1">
                    <label class="text-[10px] font-black uppercase text-indigo-200 ml-1">Tahun</label>
                    <input type="number" name="tahun" value="<?= $tahun ?>" class="bg-slate-900/50 border border-white/20 rounded-xl px-4 py-2 text-sm text-white focus:ring-2 focus:ring-white focus:outline-none w-24">
                </div>
                <div class="space-y-1">
                    <label class="text-[10px] font-black uppercase text-indigo-200 ml-1">Kelas</label>
                    <select name="kelas_id" class="bg-slate-900/50 border border-white/20 rounded-xl px-4 py-2 text-sm text-white focus:ring-2 focus:ring-white focus:outline-none w-full min-w-[160px]">
                        <option value="" class="text-slate-900">-- Pilih Kelas --</option>
                        <?php foreach($kelas as $k): ?>
                            <option value="<?= $k['id'] ?>" <?= ($kelas_id == $k['id']) ? 'selected' : '' ?> class="text-slate-900"><?= $k['nama_kelas'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="bg-white text-indigo-600 hover:bg-slate-100 px-6 py-2.5 rounded-xl text-xs font-black uppercase tracking-widest transition-all shadow-lg active:scale-95">
                    GENERATE
                </button>
            </form>
        </div>
        <i class="fa-solid fa-file-invoice absolute -right-4 -bottom-4 text-9xl text-white/10"></i>
    </div>

    <?php if($kelas_id): ?>
    <!-- Konfigurasi dibawah adalah Area Konten Rekap Laporan Bulanan (Bentuk Tabel Matriks) yang diformat khusus untuk kemudahan Printing -->
    <!-- Printable Area -->
    <div class="bg-white text-slate-900 rounded-3xl shadow-xl overflow-hidden print:shadow-none print:rounded-none" id="printArea">
        
        <!-- Document Header (KOP SURAT) -->
        <div class="p-8 border-b-4 border-double border-slate-800 flex items-center gap-6">
            <img src="<?= get_logo_url() ?>" class="h-24 w-24 object-contain" alt="Logo">
            <div class="flex-1">
                <p class="text-[12px] font-bold text-indigo-600 uppercase tracking-[0.2em] mb-1">LAPORAN ABSENSI DIGITAL</p>
                <h1 class="text-3xl font-black text-slate-900 uppercase leading-none mb-1"><?= get_setting('NAMA_SEKOLAH', 'SMKN 4 TAKALAR') ?></h1>
                <p class="text-xs text-slate-500 font-medium">Laporan Rekapitulasi Kehadiran Siswa Bulanan</p>
                <div class="mt-4 flex gap-6 text-[10px] uppercase font-bold text-slate-400">
                    <span><i class="fa-solid fa-calendar-day mr-1"></i> Bulan: <b><?= $months[$bulan] ?> <?= $tahun ?></b></span>
                    <span><i class="fa-solid fa-users mr-1"></i> Kelas: <b><?= array_column($kelas, 'nama_kelas', 'id')[$kelas_id] ?? '' ?></b></span>
                </div>
            </div>
            <div class="no-print">
                <button onclick="window.print()" class="bg-slate-900 text-white px-6 py-3 rounded-2xl font-black text-xs uppercase tracking-widest flex items-center gap-2 hover:bg-indigo-600 transition-all shadow-lg shadow-slate-900/20">
                    <i class="fa-solid fa-download"></i> UNDUH LAPORAN (PDF)
                </button>
            </div>
        </div>

        <!-- Konfigurasi dibawah adalah Tabel Grid Tanggal (Matriks Absensi Siswa dalam 1 Bulan) berisi keterangan kehadiran (H, I, S, A dll) -->
        <!-- Table Data -->
        <div class="overflow-x-auto p-4">
            <table class="w-full text-left border-collapse min-w-[1200px]">
                <thead>
                    <tr class="bg-slate-50">
                        <th class="border border-slate-200 px-2 py-4 text-[9px] font-black uppercase text-slate-400 text-center w-10">NO</th>
                        <th class="border border-slate-200 px-4 py-4 text-[9px] font-black uppercase text-slate-400 w-56">NAMA SISWA</th>
                        <?php for($d=1; $d<=$jumlah_hari; $d++): ?>
                        <th class="border border-slate-200 px-1 py-4 text-[9px] font-black uppercase text-slate-400 text-center w-8"><?= $d ?></th>
                        <?php endfor; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($rekap)): ?>
                    <tr>
                        <td colspan="<?= $jumlah_hari + 2 ?>" class="p-12 text-center text-slate-300 font-bold uppercase tracking-widest">Data Tidak Ditemukan</td>
                    </tr>
                    <?php else: $no=1; foreach($rekap as $r): ?>
                    <tr class="hover:bg-indigo-50/30">
                        <td class="border border-slate-200 px-2 py-2 text-[10px] font-mono text-center text-slate-400"><?= $no++ ?></td>
                        <td class="border border-slate-200 px-4 py-2 font-black text-xs text-slate-700 uppercase truncate" title="<?= $r['nama'] ?>"><?= $r['nama'] ?></td>
                        <?php foreach($r['harian'] as $tgl => $st): 
                            $class = "bg-slate-100 text-slate-300";
                            $text = "-";
                            if($st == 'H') { $class = "bg-emerald-500 text-white"; $text = "H"; }
                            elseif($st == 'T') { $class = "bg-amber-500 text-white"; $text = "T"; }
                            elseif($st == 'I') { $class = "bg-blue-500 text-white"; $text = "I"; }
                            elseif($st == 'S') { $class = "bg-rose-500 text-white"; $text = "S"; }
                            elseif($st == 'A') { $class = "bg-red-500 text-white"; $text = "A"; }
                            elseif($st == 'L') { $class = "bg-slate-800 text-white opacity-40"; $text = "L"; }
                        ?>
                        <td class="border border-slate-100 p-0.5">
                            <div class="w-6 h-6 <?= $class ?> rounded-md flex items-center justify-center text-[9px] font-black mx-auto"><?= $text ?></div>
                        </td>
                        <?php endforeach; ?>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Konfigurasi dibawah adalah area Footer Laporan, memuat keterangan warna alias legenda beserta kolom tanda tangan Kepsek -->
        <!-- Footer / Legend -->
        <div class="p-8 bg-slate-50 border-t border-slate-200 flex justify-between items-start">
            <div class="flex gap-4">
                <div class="flex flex-col items-center gap-1">
                    <span class="w-5 h-5 bg-emerald-500 rounded-md"></span>
                    <span class="text-[8px] font-black opacity-50">H</span>
                </div>
                <div class="flex flex-col items-center gap-1">
                    <span class="w-5 h-5 bg-amber-500 rounded-md"></span>
                    <span class="text-[8px] font-black opacity-50">T</span>
                </div>
                <div class="flex flex-col items-center gap-1">
                    <span class="w-5 h-5 bg-blue-500 rounded-md"></span>
                    <span class="text-[8px] font-black opacity-50">I</span>
                </div>
                <div class="flex flex-col items-center gap-1">
                    <span class="w-5 h-5 bg-rose-500 rounded-md"></span>
                    <span class="text-[8px] font-black opacity-50">S</span>
                </div>
                <div class="flex flex-col items-center gap-1">
                    <span class="w-5 h-5 bg-red-500 rounded-md"></span>
                    <span class="text-[8px] font-black opacity-50">A</span>
                </div>
                <div class="flex flex-col items-center gap-1">
                    <span class="w-5 h-5 bg-slate-800 rounded-md"></span>
                    <span class="text-[8px] font-black opacity-50">L</span>
                </div>
            </div>

            <div class="text-right">
                <p class="text-xs font-bold text-slate-400">Dicetak pada: <?= date('d/m/Y H:i') ?></p>
                <div class="mt-8 h-20 w-48 border-b border-slate-400 ml-auto font-black text-xs flex flex-col justify-end pb-2">
                    TTD KEPALA SEKOLAH
                </div>
            </div>
        </div>
    </div>

    <?php else: ?>
    <!-- Konfigurasi dibawah adalah tampilan Kosong yang muncul pertama kali sebelum user memilih Kelas dan men-generate laporan -->
    <!-- Empty State -->
    <div class="bg-indigo-50/50 rounded-3xl p-20 border border-indigo-100 text-center">
        <div class="w-24 h-24 bg-indigo-600/20 rounded-full flex items-center justify-center mx-auto mb-6">
            <i class="fa-solid fa-file-export text-4xl text-indigo-400"></i>
        </div>
        <h3 class="text-2xl font-black text-slate-800 mb-2 uppercase tracking-tighter">Mulai Generate Laporan</h3>
        <p class="text-slate-500 max-w-sm mx-auto">Pilih Bulan, Tahun, dan Kelas di atas untuk menghasilkan laporan resmi yang siap diunduh atau dicetak.</p>
    </div>
    <?php endif; ?>
</div>

<!-- Konfigurasi dibawah adalah setingan CSS khusus untuk mencetak halaman (Fit to Page Landscape), menghilangkan background untuk hemat tinta -->
<style>
@media print {
    @page { size: landscape; margin: 0; }
    body { background: white !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    aside, header, .no-print, .bg-indigo-600 { display: none !important; }
    main { padding: 0 !important; margin: 0 !important; width: 100% !important; }
    .bg-white { box-shadow: none !important; border: none !important; }
    table { width: 100% !important; }
    th, td { font-size: 7px !important; padding: 1px !important; }
    .w-6, .h-6 { width: 18px !important; height: 18px !important; }
}
</style>
<?= $this->endSection() ?>
