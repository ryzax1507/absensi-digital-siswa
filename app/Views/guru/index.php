<?= $this->extend('layout/base') ?>

<?= $this->section('content') ?>

<div class="space-y-8">
    <!-- Konfigurasi dibawah adalah bagian header halaman dengan warna gradient biru corak Indigo -->
    <div class="bg-indigo-600 rounded-3xl p-8 text-white shadow-xl shadow-indigo-900/20 relative overflow-hidden no-print">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h2 class="text-3xl font-black tracking-tighter mb-2 uppercase">DATA GURU</h2>
                <p class="text-indigo-100 text-sm font-medium opacity-80 uppercase tracking-widest">Manajemen Tenaga Pendidik dan Penugasan Sekolah</p>
            </div>
            <div class="flex gap-2">
                <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center text-white-force border border-white/30 shadow-lg">
                    <i class="fa-solid fa-chalkboard-teacher text-xl"></i>
                </div>
            </div>
        </div>
        <i class="fa-solid fa-user-tie absolute -right-4 -bottom-4 text-9xl text-white/10"></i>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-6">
        
        <!-- Konfigurasi dibawah adalah blok Panel Sebelah kiri (Form Tambah Data / Edit Data Guru) -->
        <div class="md:col-span-1">
            <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden sticky top-24">
                <div class="p-6 border-b border-slate-50 bg-slate-50/50 flex justify-between items-center">
                    <h4 class="text-[10px] font-black text-slate-400 uppercase tracking-widest flex items-center">
                        <i class="fa-solid <?= isset($edit_guru) ? 'fa-pen-to-square text-amber-500' : 'fa-user-plus text-indigo-600' ?> mr-2"></i> 
                        <?= isset($edit_guru) ? 'Edit Profil Guru' : 'Tambah Data Guru' ?>
                    </h4>
                    <?php if(isset($edit_guru)): ?>
                        <a href="<?= base_url('admin/guru') ?>" class="w-8 h-8 flex items-center justify-center rounded-full bg-rose-50 text-rose-500 hover:bg-rose-500 hover:text-white transition-all"><i class="fa-solid fa-times"></i></a>
                    <?php endif; ?>
                </div>
                <div class="p-6">
                    <!-- Konfigurasi dibawah adalah formulir HTML yang mengarah ke Controller Guru method store(Tambah)/update(Edit) -->
                    <form action="<?= isset($edit_guru) ? base_url('admin/guru/update/'.$edit_guru['id']) : base_url('admin/guru/store') ?>" method="POST">
                        <?= csrf_field() ?>
                        <div class="mb-5 space-y-2">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Nama Guru Lengkap</label>
                            <input type="text" name="nama_guru" value="<?= isset($edit_guru) ? $edit_guru['nama_guru'] : '' ?>" placeholder="Nama & Gelar Lengkap..." class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-3.5 text-slate-700 font-bold focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all text-sm" required>
                        </div>
                        <div class="mb-5 space-y-2">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">NIP (Opsional)</label>
                            <input type="text" name="nip" value="<?= isset($edit_guru) ? $edit_guru['nip'] : '' ?>" placeholder="NIP 18 Digit..." class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-3.5 text-slate-700 font-bold focus:outline-none focus:border-indigo-500 transition-all text-sm">
                        </div>
                        <div class="mb-5 space-y-2">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">No WhatsApp/HP</label>
                            <input type="text" name="no_hp" value="<?= isset($edit_guru) ? $edit_guru['no_hp'] : '' ?>" placeholder="08xxxxxxxx..." class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-3.5 text-slate-700 font-bold focus:outline-none focus:border-indigo-500 transition-all text-sm">
                        </div>
                        <div class="mb-8 space-y-2">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Jenis Penugasan</label>
                            <select name="jenis_tugas" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-3.5 text-slate-700 font-bold focus:outline-none focus:border-indigo-500 transition-all text-sm appearance-none" required>
                                <option value="Guru Mapel" <?= (isset($edit_guru) && $edit_guru['jenis_tugas'] == 'Guru Mapel') ? 'selected' : '' ?>>GURU MATA PELAJARAN</option>
                                <option value="Wali Kelas" <?= (isset($edit_guru) && $edit_guru['jenis_tugas'] == 'Wali Kelas') ? 'selected' : '' ?>>WALI KELAS</option>
                                <option value="Guru Mapel & Wali Kelas" <?= (isset($edit_guru) && $edit_guru['jenis_tugas'] == 'Guru Mapel & Wali Kelas') ? 'selected' : '' ?>>GURU MAPEL & WALI KELAS</option>
                            </select>
                        </div>
                        <button type="submit" class="w-full py-4 <?= isset($edit_guru) ? 'bg-amber-500 hover:bg-slate-900' : 'bg-indigo-600 hover:bg-slate-900' ?> text-white-force rounded-2xl shadow-xl shadow-slate-100 transition-all text-[10px] font-black uppercase tracking-widest flex items-center justify-center gap-2 active:scale-95">
                            <i class="fa-solid fa-save text-sm text-white-force"></i> <span class="text-white-force"><?= isset($edit_guru) ? 'Simpan Perubahan' : 'Simpan Data Guru' ?></span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Konfigurasi dibawah adalah bagian Sebelah Kanan layar yang menampilkan Tabel Data Guru -->
        <div class="md:col-span-2">
            <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
                <div class="p-6 border-b border-slate-50 bg-slate-50/50">
                    <h4 class="text-[10px] font-black text-slate-400 uppercase tracking-widest flex items-center">
                        <i class="fa-solid fa-users mr-2 text-indigo-600"></i> Daftar Guru Terdaftar
                    </h4>
                </div>
                
                <div class="overflow-x-auto p-4">
                    <table class="min-w-full border-separate border-spacing-0">
                        <thead>
                            <tr class="text-left">
                                <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest bg-slate-50/50 rounded-tl-2xl">Identitas Guru</th>
                                <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest bg-slate-50/50">Kontak & NIP</th>
                                <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest bg-slate-50/50">Penugasan</th>
                                <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest bg-slate-50/50 text-center rounded-tr-2xl">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            <?php if(empty($guru)): ?>
                            <tr>
                                <td colspan="4" class="py-20 text-center text-slate-200">
                                    <i class="fa-solid fa-user-slash text-7xl mb-6 opacity-20 block"></i>
                                    <p class="font-black text-[10px] uppercase tracking-widest">Belum ada data guru terdaftar</p>
                                </td>
                            </tr>
                            <?php else: ?>
                                <?php foreach($guru as $row): ?>
                                <tr class="hover:bg-indigo-50/30 transition-all group">
                                    <td class="px-6 py-5 whitespace-nowrap">
                                        <div class="flex items-center gap-4">
                                            <div class="w-10 h-10 rounded-2xl bg-indigo-50 flex items-center justify-center text-indigo-600 shadow-sm">
                                                <i class="fa-solid fa-user-tie"></i>
                                            </div>
                                            <div class="text-xs font-black text-slate-800 uppercase tracking-tighter"><?= $row['nama_guru'] ?></div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-5 whitespace-nowrap">
                                        <div class="space-y-1.5">
                                            <div class="text-[10px] text-slate-400 font-mono font-bold flex items-center"><i class="fa-solid fa-id-card w-4 opacity-50"></i> <?= $row['nip'] ?: '-' ?></div>
                                            <div class="text-[10px] text-emerald-600 font-mono font-bold flex items-center"><i class="fa-brands fa-whatsapp w-4 opacity-70"></i> <?= $row['no_hp'] ?: '-' ?></div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-5 whitespace-nowrap">
                                        <!-- Konfigurasi dibawah adalah pemberian warna berbeda pada badge(label) Tugas Berdasarkan Roles: Guru Biasa / Wali Kelas -->
                                        <?php
                                            $color = 'bg-slate-50 text-slate-400 border-slate-100';
                                            $icon = 'fa-chalkboard';
                                            if(str_contains($row['jenis_tugas'], 'Wali Kelas')) {
                                                $color = 'bg-indigo-50 text-indigo-600 border-indigo-100';
                                                $icon = 'fa-user-shield';
                                            }
                                        ?>
                                        <span class="inline-flex items-center px-3 py-1.5 rounded-xl text-[9px] font-black uppercase tracking-widest shadow-sm border <?= $color ?> transition-all group-hover:scale-105">
                                            <i class="fa-solid <?= $icon ?> mr-2 opacity-70"></i> 
                                            <?= $row['jenis_tugas'] ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-5 whitespace-nowrap">
                                        <div class="flex justify-center gap-3">
                                            <a href="<?= base_url('admin/guru/edit/'.$row['id']) ?>" class="w-9 h-9 flex items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 hover:bg-slate-900 hover:text-white transition-all shadow-sm" title="Edit Data"><i class="fa-solid fa-pen text-xs"></i></a>
                                            <a href="<?= base_url('admin/guru/delete/'.$row['id']) ?>" onclick="return confirm('Menghapus data guru juga akan me-reset status Wali Kelas pada kelas yang diampu (jika ada). Lanjutkan?')" class="w-9 h-9 flex items-center justify-center rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white transition-all shadow-sm" title="Hapus Data"><i class="fa-solid fa-trash-can text-xs"></i></a>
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

<?= $this->endSection() ?>
