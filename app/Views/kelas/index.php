<?= $this->extend('layout/base') ?>

<?= $this->section('content') ?>

<div class="space-y-8">
    <!-- Konfigurasi dibawah adalah bagian header halaman dengan warna gradient biru corak Indigo -->
    <div class="bg-indigo-600 rounded-3xl p-8 text-white shadow-xl shadow-indigo-900/20 relative overflow-hidden no-print">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h2 class="text-3xl font-black tracking-tighter mb-2 uppercase">DATA KELAS & JURUSAN</h2>
                <p class="text-indigo-100 text-sm font-medium opacity-80 uppercase tracking-widest">Manajemen Struktur Kelas dan Kompetensi Keahlian</p>
            </div>
            <div class="flex gap-2">
                <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center text-white-force border border-white/30 shadow-lg">
                    <i class="fa-solid fa-chalkboard-user text-xl"></i>
                </div>
            </div>
        </div>
        <i class="fa-solid fa-school absolute -right-4 -bottom-4 text-9xl text-white/10"></i>
    </div>

    <!-- Konfigurasi dibawah adalah bagian atau seksi halaman untuk Manajemen Data Fakultas/Jurusan Sekolah -->
    <!-- SECTION 1: JURUSAN -->
    <div class="space-y-4">
        <div class="flex items-center gap-3 ml-2">
            <div class="w-2 h-8 bg-amber-500 rounded-full"></div>
            <h3 class="text-sm font-black text-slate-800 uppercase tracking-widest">Manajemen Jurusan / Kompetensi Keahlian</h3>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Konfigurasi dibawah adalah blok Panel Sebelah kiri (Form Tambah Jurusan) -->
            <div class="md:col-span-1">
                <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden sticky top-24">
                    <div class="p-6 border-b border-slate-50 bg-slate-50/50">
                        <h4 class="text-[10px] font-black text-slate-400 uppercase tracking-widest flex items-center">
                            <i class="fa-solid fa-plus-circle mr-2 text-indigo-600"></i> Tambah Jurusan Baru
                        </h4>
                    </div>
                    <div class="p-6">
                        <!-- Konfigurasi dibawah adalah formulir HTML yang mengarah ke Controller Kelas method storeJurusan untuk simpan data jurusan ke Database -->
                        <form action="<?= base_url('admin/kelas/storeJurusan') ?>" method="POST">
                            <?= csrf_field() ?>
                            <div class="mb-5 space-y-2">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Nama Jurusan</label>
                                <input type="text" name="nama_jurusan" placeholder="Misal: Teknik Komputer Jaringan" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-3.5 text-slate-700 font-bold focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all text-sm" required>
                            </div>
                            <div class="mb-8 space-y-2">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Singkatan (Penting)</label>
                                <input type="text" name="singkatan" placeholder="TKJ" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-3.5 text-slate-700 font-black uppercase tracking-widest focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all text-sm" required>
                                <p class="text-[9px] text-slate-400 font-bold uppercase leading-relaxed ml-1 italic italic">Digunakan untuk format otomatis kode kelas.</p>
                            </div>
                            <button type="submit" class="w-full py-4 bg-indigo-600 hover:bg-slate-900 text-white-force rounded-2xl shadow-xl shadow-indigo-100 transition-all text-[10px] font-black uppercase tracking-widest flex items-center justify-center gap-2 active:scale-95">
                                <i class="fa-solid fa-save text-sm text-white-force"></i> <span class="text-white-force">Simpan Jurusan</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Konfigurasi dibawah adalah bagian Sebelah Kanan layar yang menampilkan Tabel Data Daftar Jurusan -->
            <div class="md:col-span-2">
                <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
                    <div class="p-6 border-b border-slate-50 bg-slate-50/50">
                        <h4 class="text-[10px] font-black text-slate-400 uppercase tracking-widest flex items-center">
                            <i class="fa-solid fa-list mr-2 text-indigo-600"></i> Daftar Kompetensi Keahlian
                        </h4>
                    </div>
                    
                    <div class="overflow-x-auto p-4">
                        <table class="min-w-full border-separate border-spacing-0">
                            <thead>
                                <tr class="text-left">
                                    <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest bg-slate-50/50 rounded-tl-2xl">No</th>
                                    <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest bg-slate-50/50">Nama Jurusan</th>
                                    <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest bg-slate-50/50">Singkatan</th>
                                    <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest bg-slate-50/50 text-right rounded-tr-2xl">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                <?php if(empty($jurusan)): ?>
                                <tr>
                                    <td colspan="4" class="py-12 text-center text-slate-300">
                                        <i class="fa-solid fa-bookmark text-4xl mb-4 opacity-20 block"></i>
                                        <p class="font-black text-xs uppercase tracking-widest leading-loose">Harap buat data jurusan terlebih dahulu</p>
                                    </td>
                                </tr>
                                <?php else: ?>
                                    <?php $i = 1; foreach($jurusan as $row): ?>
                                    <tr class="hover:bg-indigo-50/30 transition-all group">
                                        <td class="px-6 py-5 whitespace-nowrap text-xs font-mono font-bold text-slate-400"><?= str_pad($i++, 2, '0', STR_PAD_LEFT) ?></td>
                                        <td class="px-6 py-5 whitespace-nowrap">
                                            <div class="text-xs font-black text-slate-800 uppercase tracking-tighter"><?= $row['nama_jurusan'] ?></div>
                                        </td>
                                        <td class="px-6 py-5 whitespace-nowrap">
                                            <span class="inline-flex items-center px-3 py-1 rounded-xl text-[10px] font-black uppercase tracking-widest bg-indigo-50 text-indigo-600 border border-indigo-100 shadow-sm transition-all group-hover:bg-indigo-600 group-hover:text-white">
                                                <?= $row['singkatan'] ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-5 whitespace-nowrap text-right">
                                            <a href="<?= base_url('admin/kelas/deleteJurusan/'.$row['id']) ?>" onclick="return confirm('Menghapus jurusan akan berbahaya jika terdapat kelas yang menggunakannya. Lanjutkan?')" class="w-8 h-8 inline-flex items-center justify-center rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white transition-all shadow-sm">
                                                <i class="fa-solid fa-trash-can text-sm"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Konfigurasi dibawah adalah bagian atau seksi halaman untuk Manajemen Data Ruang Kelas Aktif -->
    <!-- SECTION 2: KELAS -->
    <div class="space-y-4">
        <div class="flex items-center gap-3 ml-2">
            <div class="w-2 h-8 bg-emerald-500 rounded-full"></div>
            <h3 class="text-sm font-black text-slate-800 uppercase tracking-widest">Manajemen Ruang Kelas Aktif</h3>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-10">
            <!-- Konfigurasi dibawah adalah blok Panel Sebelah kiri (Form Pendaftaran / Ubah Data Kelas) -->
            <div class="md:col-span-1">
                <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden sticky top-24">
                    <div class="p-6 border-b border-slate-50 bg-slate-50/50 flex justify-between items-center">
                        <h4 class="text-[10px] font-black text-slate-400 uppercase tracking-widest flex items-center">
                            <i class="fa-solid <?= isset($edit_kelas) ? 'fa-pen-to-square text-amber-500' : 'fa-plus-circle text-indigo-600' ?> mr-2"></i> 
                            <?= isset($edit_kelas) ? 'Edit Kelas: ' . $edit_kelas['nama_kelas'] : 'Buat Kelas Baru' ?>
                        </h4>
                        <?php if(isset($edit_kelas)): ?>
                            <a href="<?= base_url('admin/kelas') ?>" class="w-8 h-8 flex items-center justify-center rounded-full bg-rose-50 text-rose-500 hover:bg-rose-500 hover:text-white transition-all"><i class="fa-solid fa-times"></i></a>
                        <?php endif; ?>
                    </div>
                    <div class="p-6">
                        <?php if(empty($jurusan)): ?>
                            <div class="bg-amber-50 border border-amber-200 rounded-[32px] p-8 text-center">
                                <i class="fa-solid fa-triangle-exclamation text-amber-500 text-4xl mb-4"></i>
                                <p class="text-amber-800 text-[10px] font-black uppercase leading-relaxed tracking-widest italic">Tambahkan Jurusan Terlebih Dahulu sebelum membuat Kelas.</p>
                            </div>
                        <?php else: ?>
                            <!-- Konfigurasi dibawah adalah formulir HTML ke method Kelas Controller untuk penambahan/perbaruan Kelas -->
                            <form action="<?= isset($edit_kelas) ? base_url('admin/kelas/update/'.$edit_kelas['id']) : base_url('admin/kelas/store') ?>" method="POST">
                                <?= csrf_field() ?>
                                
                                <div class="mb-5 space-y-2">
                                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Tingkat Kelas</label>
                                    <select name="tingkat" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-3.5 text-slate-700 font-black focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all text-sm appearance-none" required>
                                        <option value="">-- Tingkatan --</option>
                                        <option value="X" <?= (isset($edit_kelas) && $edit_kelas['tingkat'] == 'X') ? 'selected' : '' ?>>KELAS X</option>
                                        <option value="XI" <?= (isset($edit_kelas) && $edit_kelas['tingkat'] == 'XI') ? 'selected' : '' ?>>KELAS XI</option>
                                        <option value="XII" <?= (isset($edit_kelas) && $edit_kelas['tingkat'] == 'XII') ? 'selected' : '' ?>>KELAS XII</option>
                                    </select>
                                </div>

                                <div class="mb-5 space-y-2">
                                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Pilih Jurusan</label>
                                    <select name="jurusan" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-3.5 text-slate-700 font-bold focus:outline-none focus:border-indigo-500 transition-all text-sm appearance-none" required>
                                        <option value="">-- Daftar Jurusan --</option>
                                        <?php foreach($jurusan as $j): ?>
                                            <option value="<?= $j['singkatan'] ?>" <?= (isset($edit_kelas) && $edit_kelas['jurusan'] == $j['singkatan']) ? 'selected' : '' ?>><?= $j['nama_jurusan'] ?> (<?= $j['singkatan'] ?>)</option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="mb-5 space-y-2">
                                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Nomor Urut Kelas</label>
                                    <input type="number" name="nomor" value="<?= isset($edit_kelas) ? $edit_kelas['nomor'] : '' ?>" placeholder="Contoh: 1, 2..." min="1" max="20" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-3.5 text-slate-700 font-black focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all text-sm" required>
                                    <div class="bg-indigo-50/50 p-4 rounded-2xl border border-indigo-100 flex items-start gap-3 mt-3">
                                        <i class="fa-solid fa-wand-magic-sparkles text-indigo-500 text-sm mt-1"></i>
                                        <!-- Konfigurasi dibawah adalah indikator petunjuk bahwa Nama kelas akan digenerate otomatis melalui parameter yg dipilih -->
                                        <p class="text-[9px] text-indigo-400 font-bold uppercase leading-relaxed tracking-widest">Auto-nama: <span class="bg-indigo-600 text-white px-1.5 py-0.5 rounded ml-1 tracking-normal font-mono">Tingkat + Jurusan + Nomor</span></p>
                                    </div>
                                </div>

                                <div class="mb-8 space-y-2">
                                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Penunjukan Wali Kelas</label>
                                    <select name="wali_kelas_id" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-3.5 text-slate-700 font-bold focus:outline-none focus:border-indigo-500 transition-all text-sm appearance-none">
                                        <option value="">-- Tanpa Wali Kelas --</option>
                                        <?php if(!empty($walikelas)): ?>
                                            <?php foreach($walikelas as $wk): ?>
                                                <option value="<?= $wk['id'] ?>" <?= (isset($edit_kelas) && $edit_kelas['wali_kelas_id'] == $wk['id']) ? 'selected' : '' ?>><?= $wk['nama_guru'] ?></option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                </div>

                                <button type="submit" class="w-full py-4 <?= isset($edit_kelas) ? 'bg-amber-500 hover:bg-slate-900' : 'bg-indigo-600 hover:bg-slate-900' ?> text-white-force rounded-2xl shadow-xl shadow-slate-100 transition-all text-[10px] font-black uppercase tracking-widest flex items-center justify-center gap-2 active:scale-95">
                                    <i class="fa-solid <?= isset($edit_kelas) ? 'fa-save' : 'fa-check-double' ?> text-sm text-white-force"></i> <span class="text-white-force"><?= isset($edit_kelas) ? 'Perbarui Data Kelas' : 'Konfirmasi Pembuatan Kelas' ?></span>
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Konfigurasi dibawah adalah bagian Sebelah Kanan layar yang menampilkan Tabel Daftar Seluruh Kelas -->
            <div class="md:col-span-2">
                <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
                    <div class="p-6 border-b border-slate-50 bg-slate-50/50">
                        <h4 class="text-[10px] font-black text-slate-400 uppercase tracking-widest flex items-center">
                            <i class="fa-solid fa-list mr-2 text-indigo-600"></i> Daftar Seluruh Kelas
                        </h4>
                    </div>
                    
                    <div class="overflow-x-auto p-4">
                        <table class="min-w-full border-separate border-spacing-0">
                            <thead>
                                <tr class="text-left">
                                    <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest bg-slate-50/50 rounded-tl-2xl">No</th>
                                    <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest bg-slate-50/50">Nama Kelas</th>
                                    <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest bg-slate-50/50">Wali Kelas</th>
                                    <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest bg-slate-50/50 text-center rounded-tr-2xl">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                <?php if(empty($kelas)): ?>
                                <tr>
                                    <td colspan="4" class="py-20 text-center text-slate-200">
                                        <i class="fa-solid fa-school-flag text-7xl mb-6 opacity-20 block"></i>
                                        <p class="font-black text-[10px] uppercase tracking-widest">Belum ada ruang kelas yang terbentuk</p>
                                    </td>
                                </tr>
                                <?php else: ?>
                                    <?php $i = 1; foreach($kelas as $row): ?>
                                    <tr class="hover:bg-emerald-50/30 transition-all group">
                                        <td class="px-6 py-5 whitespace-nowrap text-xs font-mono font-bold text-slate-400"><?= str_pad($i++, 2, '0', STR_PAD_LEFT) ?></td>
                                        <td class="px-6 py-5 whitespace-nowrap">
                                            <span class="inline-flex items-center px-4 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest bg-emerald-50 text-emerald-600 border border-emerald-100 shadow-sm transition-all group-hover:bg-emerald-600 group-hover:text-white">
                                                <i class="fa-solid fa-users-rectangle mr-2 opacity-70"></i>
                                                <?= $row['nama_kelas'] ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-5 whitespace-nowrap">
                                            <?php if(!empty($row['wali_kelas'])): ?>
                                                <div class="flex items-center gap-3">
                                                    <div class="w-8 h-8 rounded-full bg-indigo-50 flex items-center justify-center text-indigo-600">
                                                        <i class="fa-solid fa-chalkboard-user text-xs"></i>
                                                    </div>
                                                    <span class="text-[10px] font-black text-slate-700 uppercase tracking-tighter"><?= $row['wali_kelas'] ?></span>
                                                </div>
                                            <?php else: ?>
                                                <span class="text-[9px] font-black text-slate-300 uppercase tracking-widest italic ml-1">Belum diatur</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-6 py-5 whitespace-nowrap">
                                            <div class="flex justify-center gap-3">
                                                <a href="<?= base_url('admin/kelas/edit/'.$row['id']) ?>" class="w-9 h-9 flex items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 hover:bg-slate-900 hover:text-white transition-all shadow-sm" title="Edit Kelas"><i class="fa-solid fa-pen text-xs"></i></a>
                                                <a href="<?= base_url('admin/kelas/delete/'.$row['id']) ?>" onclick="return confirm('Yakin ingin menghapus kelas ini? Data murid terkait bisa terpengaruh dan hilang!')" class="w-9 h-9 flex items-center justify-center rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white transition-all shadow-sm" title="Hapus Kelas"><i class="fa-solid fa-trash-can text-xs"></i></a>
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
        </div>
    </div>
</div>

<?= $this->endSection() ?>
