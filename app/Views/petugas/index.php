<?= $this->extend('layout/base') ?>

<?= $this->section('content') ?>

<div class="space-y-8">
    <!-- Konfigurasi dibawah adalah blok header halaman Data Petugas & Admin (Indigo Gradient style) -->
    <div class="bg-indigo-600 rounded-3xl p-8 text-white shadow-xl shadow-indigo-900/20 relative overflow-hidden no-print">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h2 class="text-3xl font-black tracking-tighter mb-2 uppercase">DATA PETUGAS & ADMIN</h2>
                <p class="text-indigo-100 text-sm font-medium opacity-80 uppercase tracking-widest">Pengelolaan Akun Pengguna dan Hak Akses Sistem</p>
            </div>
            <div class="flex gap-2">
                <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center text-white-force border border-white/30 shadow-lg">
                    <i class="fa-solid fa-user-shield text-xl"></i>
                </div>
            </div>
        </div>
        <i class="fa-solid fa-key absolute -right-4 -bottom-4 text-9xl text-white/10"></i>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-6">
        
        <!-- Konfigurasi dibawah adalah kontainer Panel Kiri untuk Form Pembuatan/Edit Akun Petugas Sistem -->
        <!-- Form Tambah Petugas (Akun Sistem) -->
        <div class="md:col-span-1">
            <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden sticky top-24">
                <div class="p-6 border-b border-slate-50 bg-slate-50/50 flex justify-between items-center">
                    <h4 class="text-[10px] font-black text-slate-400 uppercase tracking-widest flex items-center">
                        <i class="fa-solid <?= isset($edit_petugas) ? 'fa-user-pen text-amber-500' : 'fa-plus-circle text-indigo-600' ?> mr-2"></i> 
                        <?= isset($edit_petugas) ? 'Edit Akun Petugas' : 'Buat Akun Baru' ?>
                    </h4>
                    <?php if(isset($edit_petugas)): ?>
                        <a href="<?= base_url('admin/petugas') ?>" class="w-8 h-8 flex items-center justify-center rounded-full bg-rose-50 text-rose-500 hover:bg-rose-500 hover:text-white transition-all"><i class="fa-solid fa-times"></i></a>
                    <?php endif; ?>
                </div>
                <div class="p-6">
                    <!-- Konfigurasi dibawah adalah form HTML menggunakan method POST ke rute controller Petugas untuk store / update akun -->
                    <form action="<?= isset($edit_petugas) ? base_url('admin/petugas/update/'.$edit_petugas['id']) : base_url('admin/petugas/store') ?>" method="POST">
                        <?= csrf_field() ?>
                        <div class="mb-5 space-y-2">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Pilih Profil Terkait (Opsional)</label>
                            <select name="id_guru" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-3.5 text-slate-700 font-bold focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all text-sm appearance-none">
                                <option value="">-- Akun Murni (Bukan Guru) --</option>
                                <?php foreach($guru_list as $g): ?>
                                    <option value="<?= $g['id'] ?>" <?= (isset($edit_petugas) && $edit_petugas['id_guru'] == $g['id']) ? 'selected' : '' ?>><?= $g['nama_guru'] ?></option>
                                <?php endforeach; ?>
                            </select>
                            <p class="text-[9px] text-slate-400 font-bold uppercase tracking-widest leading-relaxed ml-1 italic italic">Kaitkan untuk akun guru agar bisa akses dasbor.</p>
                        </div>

                        <div class="mb-5 space-y-2">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Username Login</label>
                            <input type="text" name="username" value="<?= isset($edit_petugas) ? $edit_petugas['username'] : '' ?>" placeholder="Username unik..." class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-3.5 text-slate-700 font-bold focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all text-sm" required>
                        </div>
                        
                        <div class="mb-5 space-y-2">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Email (Opsional)</label>
                            <input type="email" name="email" value="<?= isset($edit_petugas) ? $edit_petugas['email'] : '' ?>" placeholder="Email petugas..." class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-3.5 text-slate-700 font-bold focus:outline-none focus:border-indigo-500 transition-all text-sm">
                        </div>

                        <div class="mb-5 space-y-2">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Password</label>
                            <input type="password" name="password" placeholder="<?= isset($edit_petugas) ? 'Kosongkan jika tidak mau edit' : 'Kata sandi baru...' ?>" <?= isset($edit_petugas) ? '' : 'required' ?> class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-3.5 text-slate-700 font-bold focus:outline-none focus:border-indigo-500 transition-all text-sm">
                        </div>

                        <div class="mb-8 space-y-2">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Level Hak Akses / Role</label>
                            <select name="role" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-3.5 text-slate-700 font-black focus:outline-none focus:border-indigo-500 transition-all text-sm appearance-none" required>
                                <option value="operator" <?= (isset($edit_petugas) && $edit_petugas['role'] == 'operator') ? 'selected' : '' ?>>OPERATOR STANDAR</option>
                                <option value="guru" <?= (isset($edit_petugas) && $edit_petugas['role'] == 'guru') ? 'selected' : '' ?>>AKSES DASBOR GURU</option>
                                <option value="superadmin" <?= (isset($edit_petugas) && $edit_petugas['role'] == 'superadmin') ? 'selected' : '' ?>>SUPERADMIN (AKSES PENUH)</option>
                            </select>
                        </div>

                        <button type="submit" class="w-full py-4 <?= isset($edit_petugas) ? 'bg-amber-500 hover:bg-slate-900' : 'bg-indigo-600 hover:bg-slate-900' ?> text-white-force rounded-2xl shadow-xl shadow-slate-100 transition-all text-[10px] font-black uppercase tracking-widest flex items-center justify-center gap-2 active:scale-95">
                            <i class="fa-solid <?= isset($edit_petugas) ? 'fa-save' : 'fa-user-check' ?> text-sm text-white-force"></i> <span class="text-white-force"><?= isset($edit_petugas) ? 'Perbarui Data Akun' : 'Konfirmasi Buat Akun' ?></span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Konfigurasi dibawah adalah kontainer Panel Kanan untuk Menampilkan Tabel Daftar Akun Petugas/Admin -->
        <!-- Data Table Petugas -->
        <div class="md:col-span-2">
            <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden flex flex-col h-full">
                <div class="p-6 border-b border-slate-50 bg-slate-50/50">
                    <h4 class="text-[10px] font-black text-slate-400 uppercase tracking-widest flex items-center">
                        <i class="fa-solid fa-users-gear mr-2 text-indigo-600"></i> Daftar Akun Pengguna Aplikasi
                    </h4>
                </div>
                
                <div class="overflow-x-auto p-4 flex-grow">
                    <table class="min-w-full border-separate border-spacing-0">
                        <thead>
                            <tr class="text-left">
                                <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest bg-slate-50/50 rounded-tl-2xl">Username & Profil</th>
                                <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest bg-slate-50/50">Level Akses</th>
                                <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest bg-slate-50/50 text-center rounded-tr-2xl">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            <?php if(empty($petugas)): ?>
                            <tr>
                                <td colspan="3" class="py-20 text-center text-slate-200">
                                    <i class="fa-solid fa-user-lock text-7xl mb-6 opacity-20 block"></i>
                                    <p class="font-black text-[10px] uppercase tracking-widest">Belum ada akun petugas terdaftar</p>
                                </td>
                            </tr>
                            <?php else: ?>
                                <?php foreach($petugas as $row): ?>
                                <tr class="hover:bg-indigo-50/30 transition-all group">
                                    <td class="px-6 py-5 whitespace-nowrap">
                                        <div class="flex items-center gap-4">
                                            <div class="w-10 h-10 rounded-2xl bg-amber-50 flex items-center justify-center text-amber-600 shadow-sm transition-all group-hover:bg-amber-500 group-hover:text-white">
                                                <i class="fa-solid fa-at"></i>
                                            </div>
                                            <div>
                                                <div class="text-xs font-black text-slate-800 tracking-tighter uppercase"><?= $row['username'] ?></div>
                                                <?php if(!empty($row['nama_guru'])): ?>
                                                    <div class="text-[9px] text-slate-400 font-bold uppercase tracking-widest mt-1"><i class="fa-solid fa-link mr-1 opacity-50"></i> <?= $row['nama_guru'] ?></div>
                                                <?php else: ?>
                                                    <div class="text-[9px] text-slate-300 font-bold uppercase tracking-widest mt-1 italic italic">Akun Sistem Murni</div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-5 whitespace-nowrap">
                                        <!-- Konfigurasi dibawah adalah blok kode PHP untuk menentukan warna label sesuai dengan level akses (role) -->
                                        <?php
                                            $color = 'bg-slate-50 text-slate-400 border-slate-100';
                                            $icon = 'fa-user';
                                            if ($row['role'] == 'superadmin') {
                                                $color = 'bg-rose-50 text-rose-600 border-rose-100';
                                                $icon = 'fa-crown';
                                            } else if ($row['role'] == 'guru') {
                                                $color = 'bg-indigo-50 text-indigo-600 border-indigo-100';
                                                $icon = 'fa-chalkboard-user';
                                            }
                                        ?>
                                        <span class="inline-flex items-center px-3 py-1.5 rounded-xl text-[9px] font-black uppercase tracking-widest shadow-sm border <?= $color ?> transition-all group-hover:scale-105">
                                            <i class="fa-solid <?= $icon ?> mr-2 opacity-70"></i> 
                                            <?= $row['role'] ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-5 whitespace-nowrap text-center">
                                        <div class="flex justify-center gap-3">
                                            <a href="<?= base_url('admin/petugas/edit/'.$row['id']) ?>" class="w-9 h-9 flex items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 hover:bg-slate-900 hover:text-white transition-all shadow-sm" title="Edit Akun"><i class="fa-solid fa-pen text-xs"></i></a>
                                            <a href="<?= base_url('admin/petugas/delete/'.$row['id']) ?>" onclick="return confirm('Hapus permanen akun pengguna (<?= $row['username'] ?>)? Perhatian: Akun ini tidak akan bisa login lagi!')" class="w-9 h-9 flex items-center justify-center rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white transition-all shadow-sm" title="Hapus Akun"><i class="fa-solid fa-trash-can text-xs"></i></a>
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
