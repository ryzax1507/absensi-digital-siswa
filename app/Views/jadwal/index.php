<?= $this->extend('layout/base') ?>

<?= $this->section('content') ?>

<div class="space-y-8 pb-12">
    <!-- Konfigurasi dibawah adalah blok header halaman Pengaturan Jadwal Absensi (Indigo Gradient style) -->
    <div class="bg-indigo-600 rounded-3xl p-8 text-white shadow-xl shadow-indigo-900/20 relative overflow-hidden transition-all hover:shadow-indigo-500/10">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h2 class="text-3xl font-black tracking-tighter mb-2 uppercase">KONFIGURASI JADWAL</h2>
                <p class="text-indigo-100 text-sm font-medium opacity-80 uppercase tracking-widest">Atur Batas Toleransi Masuk & Jam Operasional Absensi</p>
            </div>
            <div class="flex gap-2">
                <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center text-white-force border border-white/30 shadow-lg">
                    <i class="fa-solid fa-clock text-xl"></i>
                </div>
            </div>
        </div>
        <i class="fa-solid fa-business-time absolute -right-4 -bottom-4 text-9xl text-white/10 opacity-20 rotate-12"></i>
    </div>

    <!-- Konfigurasi dibawah adalah kontainer Card untuk Tabel Pengaturan Jadwal per Hari -->
    <div class="bg-white rounded-[40px] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden transition-all hover:shadow-2xl hover:shadow-slate-200/60">
        <div class="p-8 border-b border-slate-50 bg-slate-50/50 flex items-center justify-between">
            <div>
                <h3 class="text-sm font-black text-slate-800 uppercase tracking-widest flex items-center">
                    <i class="fa-solid fa-calendar-check mr-3 text-indigo-600"></i> Jadwal Operasional Mingguan
                </h3>
                <p class="text-[9px] text-slate-400 font-black uppercase tracking-widest mt-1">Data ini menjadi acuan status "TERLAMBAT" pada sistem scan.</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center text-amber-600 border border-amber-100 shadow-sm animate-pulse">
                <i class="fa-solid fa-bolt-lightning text-sm"></i>
            </div>
        </div>

        <div class="overflow-x-auto p-4">
            <table class="min-w-full border-separate border-spacing-0">
                <thead>
                    <tr class="text-left font-black text-slate-400 uppercase tracking-widest text-[10px]">
                        <th class="px-6 py-5 bg-slate-50/50 rounded-tl-2xl">Hari Operasional</th>
                        <th class="px-6 py-5 bg-slate-50/50">Jam Masuk</th>
                        <th class="px-6 py-5 bg-slate-50/50">Batas Toleransi</th>
                        <th class="px-6 py-5 bg-slate-50/50">Jam Pulang</th>
                        <th class="px-6 py-5 bg-slate-50/50">Status Aktif</th>
                        <th class="px-6 py-5 bg-slate-50/50 text-right rounded-tr-2xl">Update</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    <!-- Konfigurasi dibawah adalah baris looping (perulangan) data dari tabel jadwal yang dikirimkan oleh controller -->
                    <?php foreach($jadwal as $row): ?>
                    <tr class="hover:bg-indigo-50/30 transition-all group">
                        <!-- Konfigurasi dibawah adalah form tersembunyi untuk mengupdate record jadwal secara individual saat tombol update diklik -->
                        <form action="<?= base_url('admin/jadwal/update') ?>" method="POST">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            
                            <td class="px-6 py-5 whitespace-nowrap">
                                <span class="inline-flex items-center px-4 py-2 rounded-2xl text-[10px] font-black uppercase tracking-widest bg-indigo-50 text-indigo-600 border border-indigo-100 shadow-sm group-hover:bg-indigo-600 group-hover:text-white transition-all">
                                    <i class="fa-solid fa-calendar-day mr-2 opacity-50"></i> <?= ucfirst($row['hari']) ?>
                                </span>
                            </td>
                            
                            <td class="px-6 py-5 whitespace-nowrap">
                                <div class="relative">
                                    <input type="time" name="jam_masuk" value="<?= $row['jam_masuk'] ?>" class="bg-white border-2 border-slate-100 rounded-xl px-4 py-2.5 text-slate-700 font-black font-mono text-xs focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all w-36 shadow-sm" required>
                                </div>
                            </td>
                            
                            <td class="px-6 py-5 whitespace-nowrap">
                                <div class="relative">
                                    <input type="time" name="batas_terlambat" value="<?= $row['batas_terlambat'] ?>" class="bg-white border-2 border-slate-100 rounded-xl px-4 py-2.5 text-amber-600 font-black font-mono text-xs focus:outline-none focus:border-amber-500 focus:ring-4 focus:ring-amber-500/10 transition-all w-36 shadow-sm" required>
                                </div>
                            </td>
                            
                            <td class="px-6 py-5 whitespace-nowrap">
                                <div class="relative">
                                    <input type="time" name="jam_pulang" value="<?= $row['jam_pulang'] ?>" class="bg-white border-2 border-slate-100 rounded-xl px-4 py-2.5 text-emerald-600 font-black font-mono text-xs focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all w-36 shadow-sm" required>
                                </div>
                            </td>
                            
                            <td class="px-6 py-5 whitespace-nowrap">
                                <div class="relative group/sel">
                                    <select name="status" class="bg-white border-2 border-slate-100 rounded-xl px-4 py-2.5 text-[10px] font-black uppercase tracking-widest appearance-none focus:outline-none transition-all w-32 shadow-sm
                                        <?= ($row['status'] == 'aktif') ? 'text-emerald-600 border-emerald-100 ring-emerald-500/10 focus:border-emerald-500' : 'text-rose-500 border-rose-100 ring-rose-500/10 focus:border-rose-500' ?>">
                                        <option value="aktif" <?= ($row['status'] == 'aktif') ? 'selected' : '' ?>>TERSEDIA</option>
                                        <option value="libur" <?= ($row['status'] == 'libur') ? 'selected' : '' ?>>LIBUR</option>
                                    </select>
                                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-slate-300">
                                        <i class="fa-solid fa-chevron-down text-[8px]"></i>
                                    </div>
                                </div>
                            </td>
                            
                            <td class="px-6 py-5 whitespace-nowrap text-right">
                                <button type="submit" class="w-12 h-12 flex items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600 hover:bg-slate-900 hover:text-white transition-all shadow-xl shadow-indigo-100/50 group/btn active:scale-95 ml-auto border border-indigo-100" title="Simpan Perubahan">
                                    <i class="fa-solid fa-save text-lg group-hover/btn:animate-pulse"></i>
                                </button>
                            </td>
                        </form>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Konfigurasi dibawah adalah Catatan Informasi Penting / Penjelasan untuk Admin terkait Status Toleransi Terlambat -->
        <div class="p-8 bg-slate-50/50 border-t border-slate-50 flex items-center gap-4">
            <div class="w-10 h-10 rounded-xl bg-white border border-slate-100 shadow-sm flex items-center justify-center text-indigo-500 flex-shrink-0">
                <i class="fa-solid fa-lightbulb"></i>
            </div>
            <p class="text-[9px] text-slate-400 font-bold uppercase tracking-widest leading-loose italic">
                Siswa yang melakukan scan <span class="text-indigo-600">setelah Jam Masuk</span> namun <span class="text-indigo-600">sebelum Batas Toleransi</span> tetap dianggap hadir tepat waktu. Lewat dari itu akan otomatis tercatat sebagai terlambat.
            </p>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
