<?= $this->extend('layout/base') ?>

<?= $this->section('content') ?>

<div class="space-y-8">
    <!-- Konfigurasi dibawah adalah blok header halaman Form Absensi Siswa Manual (Indigo Gradient style) -->
    <div class="bg-indigo-600 rounded-3xl p-8 text-white shadow-xl shadow-indigo-900/20 relative overflow-hidden no-print">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h2 class="text-3xl font-black tracking-tighter mb-2 uppercase">ABSENSI SISWA (MANUAL)</h2>
                <p class="text-indigo-100 text-sm font-medium opacity-80 uppercase tracking-widest">Input dan Penyesuaian Data Kehadiran Manual per Kelas</p>
            </div>
            <div class="flex gap-2">
                <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center text-white-force border border-white/30 shadow-lg">
                    <i class="fa-solid fa-pen-to-square text-xl"></i>
                </div>
            </div>
        </div>
        <i class="fa-solid fa-file-signature absolute -right-4 -bottom-4 text-9xl text-white/10"></i>
    </div>

    <!-- Konfigurasi dibawah adalah kontainer filter untuk Memilih Tanggal Absen dan Kelas mana yang ingin di data -->
    <!-- Filter Card Section -->
    <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 p-8 no-print transition-all hover:shadow-2xl hover:shadow-slate-200/60">
        <form action="<?= base_url('admin/absen-siswa') ?>" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-6 items-end">
            
            <div class="md:col-span-4 space-y-2">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Tanggal Absensi</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                        <i class="fa-regular fa-calendar-check text-indigo-500"></i>
                    </div>
                    <input type="date" name="tanggal" value="<?= $tanggal ?>" class="w-full bg-slate-50 border border-slate-200 rounded-2xl pl-12 pr-5 py-3.5 text-slate-700 font-bold focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all text-sm" required>
                </div>
            </div>
            
            <div class="md:col-span-5 space-y-2">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Pilih Target Kelas</label>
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
                    <i class="fa-solid fa-magnifying-glass text-white-force"></i> <span class="text-white-force">Proses Data</span>
                </button>
            </div>
        </form>
    </div>

    <?php if($kelas_id): ?>
    <!-- Konfigurasi dibawah adalah Tabel Daftar Siswa yang muncul SETELAH kelas dipilih dari filter di atas -->
    <!-- Content Section: Manual Attendance List -->
    <form action="<?= base_url('admin/absen-siswa/store') ?>" method="POST" class="space-y-6">
        <?= csrf_field() ?>
        <input type="hidden" name="tanggal" value="<?= $tanggal ?>">
        
        <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
            <div class="p-8 border-b border-slate-50 bg-slate-50/50 flex items-center justify-between">
                <h3 class="text-sm font-black text-slate-800 uppercase tracking-widest flex items-center">
                    <i class="fa-solid fa-user-check mr-3 text-indigo-600"></i> 
                    DAFTAR SISWA — <span class="text-indigo-600 ml-1"><?= count($siswa_list) ?> MURID TERDETEKSI</span>
                </h3>
                <div class="flex items-center gap-2">
                    <span class="px-3 py-1 bg-emerald-50 text-emerald-600 rounded-lg text-[9px] font-black uppercase tracking-widest border border-emerald-100">
                        Input Siap
                    </span>
                </div>
            </div>

            <div class="overflow-x-auto p-4">
                <table class="min-w-full border-separate border-spacing-0">
                    <thead>
                        <tr class="text-left">
                            <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest bg-slate-50/50 rounded-tl-2xl">No</th>
                            <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest bg-slate-50/50">Profil Siswa</th>
                            <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest bg-slate-50/50 text-center rounded-tr-2xl">Opsi Kehadiran</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        <?php if(empty($siswa_list)): ?>
                        <tr>
                            <td colspan="3" class="py-20 text-center text-slate-200">
                                <i class="fa-solid fa-users-slash text-7xl mb-6 opacity-20 block"></i>
                                <p class="font-black text-[10px] uppercase tracking-widest">Tidak ada murid di kelas pilihan</p>
                            </td>
                        </tr>
                        <?php else: ?>
                            <?php $no=1; foreach($siswa_list as $row): ?>
                            <tr class="hover:bg-indigo-50/30 transition-all group">
                                <td class="px-6 py-5 whitespace-nowrap">
                                    <span class="text-xs font-mono font-bold text-slate-400"><?= str_pad($no++, 2, '0', STR_PAD_LEFT) ?></span>
                                </td>
                                <td class="px-6 py-5 whitespace-nowrap">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 rounded-2xl bg-slate-50 flex items-center justify-center text-slate-400 shadow-sm border border-slate-100 group-hover:bg-white group-hover:text-indigo-600 transition-all">
                                            <i class="fa-solid fa-user-graduate"></i>
                                        </div>
                                        <div>
                                            <div class="text-xs font-black text-slate-800 uppercase tracking-tighter"><?= esc($row['nama_siswa']) ?></div>
                                            <div class="text-[9px] text-slate-400 font-bold uppercase tracking-widest mt-0.5"><?= esc($row['nis']) ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-5 whitespace-nowrap">
                                    <div class="flex justify-center items-center gap-3">
                                        <!-- Konfigurasi dibawah adalah pengaturan status absensi (H, I, S, A) beserta logika tampilan form radio button -->
                                        <?php 
                                            // Array multi-dimensi untuk daftar pilihan status absensi
                                            $statuses = [
                                                ['val' => 'hadir', 'label' => 'HADIR', 'short' => 'H', 'color' => 'emerald'],
                                                ['val' => 'sakit', 'label' => 'SAKIT', 'short' => 'S', 'color' => 'amber'],
                                                ['val' => 'izin', 'label' => 'IZIN', 'short' => 'I', 'color' => 'blue'],
                                                ['val' => 'alpa', 'label' => 'ALPA', 'short' => 'A', 'color' => 'rose'],
                                            ];
                                            
                                            // Determine default check for alpa if status is null but student exists
                                            $currentStatus = $row['status'];
                                            if ($currentStatus == null && !empty($row['nama_siswa'])) {
                                                $currentStatus = 'alpa';
                                            }
                                            // Map 'terlambat' to show as 'hadir' in radio selection
                                            if ($currentStatus == 'terlambat') $currentStatus = 'hadir';
                                        ?>
                                        
                                        <?php foreach($statuses as $st): ?>
                                        <label class="cursor-pointer group/label relative">
                                            <input type="radio" name="absen[<?= $row['id'] ?>]" value="<?= $st['val'] ?>" <?= ($currentStatus == $st['val']) ? 'checked' : '' ?> class="sr-only peer">
                                            
                                            <!-- The Circle Button -->
                                            <div class="w-10 h-10 rounded-2xl border-2 border-slate-100 bg-slate-50 flex items-center justify-center text-[10px] font-black transition-all 
                                                peer-checked:bg-<?= $st['color'] ?>-600 peer-checked:border-<?= $st['color'] ?>-600 peer-checked:text-white-force
                                                group-hover/label:border-<?= $st['color'] ?>-300 shadow-sm">
                                                <?= $st['short'] ?>
                                            </div>
                                            
                                            <!-- Tooltip Label -->
                                            <span class="absolute -bottom-6 left-1/2 -translate-x-1/2 text-[8px] font-black uppercase tracking-widest opacity-0 group-hover/label:opacity-50 peer-checked:opacity-100 text-<?= $st['color'] ?>-600 transition-all whitespace-nowrap">
                                                <?= $st['label'] ?>
                                            </span>
                                        </label>
                                        <?php endforeach; ?>

                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <?php if(!empty($siswa_list)): ?>
            <div class="p-8 bg-slate-50/50 border-t border-slate-50 flex justify-center md:justify-end">
                <button type="submit" class="w-full md:w-auto px-12 py-5 bg-emerald-600 hover:bg-slate-900 text-white-force rounded-3xl font-black uppercase tracking-widest transition-all shadow-xl shadow-emerald-100 flex items-center justify-center gap-3 active:scale-95 group">
                    <span class="text-white-force group-hover:hidden"><i class="fa-solid fa-save text-lg"></i> SIMPAN ABSENSI SEKARANG</span>
                    <span class="text-white-force hidden group-hover:inline"><i class="fa-solid fa-check-double text-lg"></i> KONFIRMASI PEMBARUAN DATA</span>
                </button>
            </div>
            <?php endif; ?>
        </div>
    </form>
    <?php else: ?>
    <!-- Konfigurasi dibawah adalah tampilan Ilustrasi State Kosong saat User (Guru/Admin) baru membuka halaman ini -->
    <!-- Initial Empty State -->
    <div class="bg-white rounded-[40px] p-20 shadow-xl shadow-slate-200/50 border border-slate-100 text-center transition-all hover:scale-[1.01]">
        <div class="inline-flex items-center justify-center w-32 h-32 rounded-full bg-indigo-50 text-indigo-500 mb-8 border-4 border-white shadow-xl">
            <i class="fa-solid fa-arrow-pointer text-4xl animate-bounce"></i>
        </div>
        <h3 class="text-2xl font-black text-slate-800 mb-4 uppercase tracking-tighter">Pilih Kelas Terlebih Dahulu</h3>
        <p class="text-slate-400 max-w-sm mx-auto text-xs font-bold uppercase tracking-widest leading-loose">
            Silakan tentukan <span class="text-indigo-600">target kelas</span> dan <span class="text-indigo-600">tanggal</span> pada panel di atas untuk mulai melakukan pengisian absensi manual secara akurat.
        </p>
        
        <div class="mt-12 flex justify-center gap-4">
            <div class="p-4 rounded-3xl bg-slate-50 border border-slate-100 flex flex-col items-center w-28">
                <i class="fa-solid fa-calendar-day text-slate-300 mb-2"></i>
                <span class="text-[8px] font-black text-slate-400 uppercase tracking-widest">Atur Hari</span>
            </div>
            <div class="p-4 rounded-3xl bg-slate-50 border border-slate-100 flex flex-col items-center w-28">
                <i class="fa-solid fa-chalkboard text-slate-300 mb-2"></i>
                <span class="text-[8px] font-black text-slate-400 uppercase tracking-widest">Pilih Ruang</span>
            </div>
            <div class="p-4 rounded-3xl bg-slate-50 border border-slate-100 flex flex-col items-center w-28">
                <i class="fa-solid fa-check-double text-slate-300 mb-2"></i>
                <span class="text-[8px] font-black text-slate-400 uppercase tracking-widest">Simpan Log</span>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
