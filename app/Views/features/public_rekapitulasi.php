<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekapitulasi Kehadiran Siswa</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Konfigurasi dibawah adalah CSS Custom untuk layout halaman saat dicetak (Print), menghilangkan elemen filter & navigasi -->
    <style>
        .text-white-force { color: #ffffff !important; }
        @media print {
            @page { size: landscape; margin: 0.5cm; }
            body { background: white !important; color: black !important; }
            .no-print, header, form { display: none !important; }
            .printable { box-shadow: none !important; border: 1px solid #000 !important; }
            table { border: 0.5px solid #000 !important; }
            th, td { border: 0.5px solid #000 !important; color: black !important; }
            .bg-emerald-500, .bg-amber-500, .bg-sky-500, .bg-rose-500, .bg-red-600, .bg-slate-200 { 
                print-color-adjust: exact; 
                -webkit-print-color-adjust: exact;
            }
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 antialiased min-h-screen selection:bg-indigo-500 selection:text-white pb-20">

    <!-- Konfigurasi dibawah adalah Header Navigasi Khusus Halaman Publik (Logo dan Judul Sekolah) -->
    <header class="bg-white/80 backdrop-blur-md border-b border-slate-200 sticky top-0 z-20 shadow-sm transition-all mb-8">
        <div class="container mx-auto px-6 h-20 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <img src="<?= get_logo_url() ?>" alt="Logo" class="h-10 w-10 object-contain shadow-sm rounded-lg bg-white p-1">
                <div>
                    <h2 class="text-xs font-black text-indigo-600 tracking-[0.2em] uppercase leading-none mb-1">E-Absensi</h2>
                    <h1 class="text-xl font-black text-slate-800 tracking-tighter uppercase leading-none"><?= get_setting('NAMA_SEKOLAH', 'SMKN 4 TAKALAR') ?></h1>
                </div>
            </div>
            <div class="hidden md:flex gap-3 text-[10px] font-black tracking-widest uppercase text-slate-500">
                <span class="bg-indigo-50 text-indigo-600 px-3 py-1.5 rounded-lg border border-indigo-100 flex items-center gap-2"><i class="fa-solid fa-chart-pie"></i> Rekapitulasi Terbuka</span>
            </div>
        </div>
    </header>

    <main class="container mx-auto px-4 md:px-6">
        <div class="space-y-8 max-w-7xl mx-auto">
            
            <!-- Konfigurasi dibawah adalah kontainer filter akses publik untuk mencari Bulan, Tahun, dan Kelas -->
            <!-- Filter Card Section -->
            <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 p-8 no-print transition-all">
                <form action="<?= base_url('public/rekapitulasi') ?>" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-6 items-end">
                    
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
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Pilih Kelas</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                                <i class="fa-solid fa-school text-indigo-500"></i>
                            </div>
                            <select name="kelas_id" class="w-full bg-slate-50 border border-slate-200 rounded-2xl pl-12 pr-5 py-3.5 text-slate-700 font-bold focus:outline-none focus:border-indigo-500 transition-all text-sm appearance-none" required>
                                <option value="">-- CARI KELAS --</option>
                                <?php foreach($kelas as $k): ?>
                                    <option value="<?= $k['id'] ?>" <?= ($kelas_id == $k['id']) ? 'selected' : '' ?>><?= $k['nama_kelas'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="md:col-span-3">
                        <button type="submit" class="w-full py-4 bg-indigo-600 hover:bg-slate-900 text-white-force rounded-2xl shadow-xl shadow-indigo-100 transition-all text-[10px] font-black uppercase tracking-widest flex items-center justify-center gap-2 active:scale-95">
                            <i class="fa-solid fa-search text-white-force"></i> Cek Kehadiran
                        </button>
                    </div>
                </form>
            </div>

            <?php if($kelas_id): ?>
            <!-- Konfigurasi dibawah adalah Tabel Grid Matriks Daftar Siswa dan Absensi Tanggal 1 s.d Akhir Bulan -->
            <!-- Data Table Section -->
            <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden printable">
                <div class="p-8 border-b border-slate-50 bg-slate-50/50 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <h3 class="text-sm font-black text-slate-800 uppercase tracking-widest flex items-center gap-2">
                        <i class="fa-solid fa-calendar-check text-indigo-600"></i>
                        Data Kehadiran: <span class="text-indigo-600 ml-1"><?= $months[$bulan] ?> <?= $tahun ?></span>
                    </h3>
                    <button onclick="window.print()" class="bg-blue-500 hover:bg-slate-900 text-white px-5 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all shadow-md shadow-blue-200 flex items-center gap-2 focus:outline-none active:scale-95 no-print">
                        <i class="fa-solid fa-print"></i> Cetak Dokumen
                    </button>
                </div>
                
                <div class="overflow-x-auto p-4 custom-scrollbar">
                    <table class="min-w-full border-separate border-spacing-0 table-fixed min-w-[1200px]">
                        <thead>
                            <tr class="text-left">
                                <th class="px-3 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest bg-slate-50/50 rounded-tl-2xl w-12 text-center">No</th>
                                <th class="px-4 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest bg-slate-50/50 w-64">Siswa</th>
                                <?php for($d=1; $d<=$jumlah_hari; $d++): ?>
                                <th class="px-1 py-4 text-[9px] font-black text-slate-400 uppercase text-center bg-slate-50/50 border-l border-white/50 w-10"><?= $d ?></th>
                                <?php endfor; ?>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            <?php if(empty($rekap)): ?>
                            <tr>
                                <td colspan="<?= $jumlah_hari + 2 ?>" class="py-20 text-center text-slate-200 border-dashed border-2 border-slate-50 m-4 rounded-3xl">
                                    <i class="fa-solid fa-box-open text-6xl mb-6 opacity-20 block"></i>
                                    <p class="font-black text-[10px] uppercase tracking-widest">Tidak Ada Data</p>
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

                <!-- Konfigurasi dibawah adalah Keterangan Legend (Arti Kotak Warna pada Tabel Rekapitulasi) -->
                <!-- Legend Section -->
                <div class="p-8 bg-slate-50/50 border-t border-slate-50 grid grid-cols-3 md:grid-cols-6 gap-4 no-print">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-xl bg-emerald-500 flex items-center justify-center text-white-force font-black text-xs shadow-sm shadow-emerald-200">H</div>
                        <span class="text-[9px] font-black text-slate-500 uppercase tracking-widest">Hadir</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-xl bg-amber-500 flex items-center justify-center text-white-force font-black text-xs shadow-sm shadow-amber-200">T</div>
                        <span class="text-[9px] font-black text-slate-500 uppercase tracking-widest">Terlambat</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-xl bg-sky-500 flex items-center justify-center text-white-force font-black text-xs shadow-sm shadow-sky-200">I</div>
                        <span class="text-[9px] font-black text-slate-500 uppercase tracking-widest">Izin</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-xl bg-rose-500 flex items-center justify-center text-white-force font-black text-xs shadow-sm shadow-rose-200">S</div>
                        <span class="text-[9px] font-black text-slate-500 uppercase tracking-widest">Sakit</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-xl bg-red-600 flex items-center justify-center text-white-force font-black text-xs shadow-sm shadow-red-200">A</div>
                        <span class="text-[9px] font-black text-slate-500 uppercase tracking-widest">Alpa</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-xl bg-slate-200 flex items-center justify-center text-slate-400 font-black text-xs">L</div>
                        <span class="text-[9px] font-black text-slate-500 uppercase tracking-widest">Libur</span>
                    </div>
                </div>

            </div>
            <?php else: ?>
            <!-- Konfigurasi dibawah adalah tampilan Ilustrasi State Kosong saat Wali Murid awal masuk Link Publik ini -->
            <!-- Initial Empty State -->
            <div class="bg-white rounded-[40px] p-20 shadow-xl shadow-slate-200/50 border border-slate-100 text-center transition-all">
                <div class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-slate-50 text-indigo-500 mb-6 border-2 border-white shadow-xl">
                    <i class="fa-solid fa-list-check text-3xl"></i>
                </div>
                <h3 class="text-xl font-black text-slate-800 mb-3 uppercase tracking-tighter">Portal Laporan Transparan</h3>
                <p class="text-slate-400 max-w-sm mx-auto text-[11px] font-medium leading-relaxed">
                    Silakan input parameter pencarian di atas untuk melihat ikhtisar kehadiran siswa secara publik.
                </p>
            </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Konfigurasi dibawah adalah Footer Khusus Halaman Publik -->
    <footer class="mt-20 border-t border-slate-200 bg-white/50 backdrop-blur-md pt-8 pb-8 text-center no-print">
        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">
            &copy; <?= date('Y') ?> <?= get_setting('NAMA_SEKOLAH', 'SMKN 4 TAKALAR') ?>. Sistem Informasi Absensi Pintar.
        </p>
    </footer>

</body>
</html>
