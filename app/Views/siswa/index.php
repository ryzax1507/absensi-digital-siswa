<?= $this->extend('layout/base') ?>

<?= $this->section('content') ?>

<div class="space-y-6">
    <!-- Konfigurasi dibawah adalah bagian header halaman yang berisi Tombol Impor Data dan Pendaftaran Siswa Baru -->
    <div class="bg-indigo-600 rounded-3xl p-8 text-white shadow-xl shadow-indigo-900/20 relative overflow-hidden no-print">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h2 class="text-3xl font-black tracking-tighter mb-2 uppercase">DATA SISWA</h2>
                <p class="text-indigo-100 text-sm font-medium opacity-80 uppercase tracking-widest">Manajemen Data & Registrasi Siswa Aktif</p>
            </div>
            
                <div class="flex gap-3">
                    <a href="<?= base_url('admin/siswa/import') ?>" class="bg-white text-indigo-600 hover:bg-slate-100 px-8 py-3.5 rounded-2xl text-xs font-black uppercase tracking-widest transition-all shadow-lg active:scale-95 flex items-center gap-2">
                        <i class="fa-solid fa-file-import text-sm"></i> Import Excel/CSV
                    </a>
                    <a href="<?= base_url('admin/siswa/create') ?>" class="bg-white text-indigo-600 hover:bg-slate-100 px-8 py-3.5 rounded-2xl text-xs font-black uppercase tracking-widest transition-all shadow-lg active:scale-95 flex items-center gap-2">
                        <i class="fa-solid fa-user-plus text-sm"></i> Tambah Siswa Baru
                    </a>
                </div>
            </div>
            <i class="fa-solid fa-user-group absolute -right-4 -bottom-4 text-9xl text-white/10"></i>
        </div>

        </div>

        <!-- Konfigurasi dibawah adalah kotak filter/pencarian untuk menampilkan siswa berdasarkan Kelas / Gender -->
        <div class="bg-white rounded-3xl p-6 shadow-xl shadow-slate-200/50 border border-slate-100 no-print">
            <form action="<?= base_url('admin/siswa') ?>" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Filter Kelas</label>
                    <select name="kelas" onchange="this.form.submit()" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3 text-xs font-bold text-slate-700 focus:outline-none focus:border-indigo-500 transition-all">
                        <option value="">SEMUA KELAS</option>
                        <?php foreach($kelas_list as $k): ?>
                            <option value="<?= $k['id'] ?>" <?= ($filter_kelas == $k['id']) ? 'selected' : '' ?>><?= strtoupper($k['nama_kelas']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Filter Kelamin</label>
                    <select name="jk" onchange="this.form.submit()" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3 text-xs font-bold text-slate-700 focus:outline-none focus:border-indigo-500 transition-all">
                        <option value="">SEMUA JENIS KELAMIN</option>
                        <option value="1" <?= ($filter_jk == '1') ? 'selected' : '' ?>>LAKI-LAKI</option>
                        <option value="2" <?= ($filter_jk == '2') ? 'selected' : '' ?>>PEREMPUAN</option>
                    </select>
                </div>
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Filter Status</label>
                    <select name="status" onchange="this.form.submit()" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3 text-xs font-bold text-slate-700 focus:outline-none focus:border-indigo-500 transition-all">
                        <option value="">SEMUA STATUS</option>
                        <option value="aktif" <?= ($filter_status == 'aktif') ? 'selected' : '' ?>>AKTIF</option>
                        <option value="tidak aktif" <?= ($filter_status == 'tidak aktif') ? 'selected' : '' ?>>TIDAK AKTIF</option>
                        <option value="skorsing" <?= ($filter_status == 'skorsing') ? 'selected' : '' ?>>SKORSING</option>
                    </select>
                </div>
                <div>
                    <a href="<?= base_url('admin/siswa') ?>" class="w-full bg-slate-100 hover:bg-slate-200 text-slate-500 px-6 py-3 rounded-2xl text-[10px] font-black uppercase tracking-widest transition-all flex items-center justify-center gap-2">
                        <i class="fa-solid fa-rotate-left"></i> Reset Filter
                    </a>
                </div>
            </form>
        </div>

        <!-- Konfigurasi dibawah adalah kotak notifikasi melayang (Bulk Action Bar) yang muncul jika ada Checkbox (Centang) baris yang dipilih untuk dihapus -->
        <div id="bulkActionBar" class="bg-rose-50 border border-rose-100 rounded-3xl p-4 mb-4 hidden no-print">
            <div class="flex items-center justify-between px-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-rose-600 flex items-center justify-center text-white shadow-lg shadow-rose-200">
                        <i class="fa-solid fa-trash-can"></i>
                    </div>
                    <div>
                        <span id="selectedCount" class="text-xs font-black text-rose-600 block leading-tight">0 Data Terpilih</span>
                        <p class="text-[9px] text-rose-400 font-bold uppercase tracking-widest leading-tight">Tindakan massal akan diterapkan pada semua yang dipilih</p>
                    </div>
                </div>
                <button type="button" onclick="confirmBulkDelete()" class="bg-rose-600 hover:bg-slate-900 text-white px-6 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all shadow-lg active:scale-95">
                    Hapus Permanen Terpilih
                </button>
            </div>
        </div>

        <!-- Konfigurasi dibawah adalah kontainer list Tabel yang menampilkan seluruh data siswa -->
        <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden mt-6">
            <form id="bulkDeleteForm" action="<?= base_url('admin/siswa/bulkDelete') ?>" method="POST">
                <?= csrf_field() ?>
                <div class="overflow-x-auto p-4">
                    <table class="min-w-full border-separate border-spacing-0">
                        <thead>
                            <tr class="text-left">
                                <th class="px-6 py-5 bg-slate-50/50 rounded-tl-2xl w-10">
                                    <div class="flex items-center justify-center">
                                        <input type="checkbox" id="selectAllSiswa" class="w-4 h-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 transition-all cursor-pointer">
                                    </div>
                                </th>
                                <th class="px-6 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest bg-slate-50/50">Siswa</th>
                                <th class="px-6 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest bg-slate-50/50">NIS</th>
                                <th class="px-6 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest bg-slate-50/50">Kelas</th>
                                <th class="px-6 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest bg-slate-50/50">Kelamin</th>
                                <th class="px-6 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest bg-slate-50/50">Status & QR</th>
                                <th class="px-6 py-5 text-[10px] font-black text-slate-400 uppercase tracking-widest bg-slate-50/50 text-right rounded-tr-2xl">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            <?php if(empty($siswa)): ?>
                            <tr>
                                <td colspan="7" class="py-20 text-center text-slate-300">
                                    <i class="fa-solid fa-box-open text-6xl mb-4 opacity-20 block"></i>
                                    <p class="font-black text-xs uppercase tracking-widest">Belum Ada Data Siswa</p>
                                </td>
                            </tr>
                            <?php else: ?>
                                <?php foreach($siswa as $row): ?>
                                <tr class="hover:bg-indigo-50/30 transition-all group">
                                    <td class="px-6 py-5 whitespace-nowrap">
                                        <div class="flex items-center justify-center">
                                            <input type="checkbox" name="student_ids[]" value="<?= $row['id'] ?>" class="siswa-checkbox w-4 h-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 transition-all cursor-pointer">
                                        </div>
                                    </td>
                                    <td class="px-6 py-5 whitespace-nowrap">
                                        <div class="flex items-center space-x-4">
                                            <div class="relative">
                                                <img src="<?= !empty($row['foto']) ? base_url('uploads/foto/' . $row['foto']) : 'https://ui-avatars.com/api/?name=' . urlencode($row['nama_siswa']) . '&background=4f46e5&color=fff&bold=true' ?>" 
                                                     class="h-12 w-12 rounded-2xl border-2 border-white shadow-md object-cover bg-white" alt="Profile">
                                                <div class="absolute -bottom-1 -right-1 w-4 h-4 rounded-full border-2 border-white <?= ($row['status'] == 'aktif') ? 'bg-emerald-500' : 'bg-red-500' ?>"></div>
                                            </div>
                                            <div>
                                                <div class="text-xs font-black text-slate-800 uppercase tracking-tighter"><?= esc($row['nama_siswa']) ?></div>
                                                <div class="text-[10px] text-slate-400 font-bold uppercase"><?= $row['no_wa_ortu'] ?: '-' ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-5 whitespace-nowrap">
                                        <span class="text-xs font-mono font-bold text-slate-500 bg-slate-100 px-2 py-1 rounded-md"><?= $row['nis'] ?></span>
                                    </td>
                                    <td class="px-6 py-5 whitespace-nowrap">
                                        <span class="inline-flex items-center px-3 py-1 rounded-xl text-[10px] font-black uppercase tracking-widest bg-indigo-50 text-indigo-600 border border-indigo-100 shadow-sm">
                                            <?= $row['nama_kelas'] ?? 'N/A' ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-5 whitespace-nowrap">
                                        <span class="inline-flex items-center px-3 py-1 rounded-xl text-[10px] font-black uppercase tracking-widest <?= ($row['jk'] == '1') ? 'bg-blue-50 text-blue-600 border border-blue-100' : 'bg-rose-50 text-rose-600 border border-rose-100' ?>">
                                            <i class="fa-solid <?= ($row['jk'] == '1') ? 'fa-mars' : 'fa-venus' ?> mr-1.5 opacity-70"></i> <?= ($row['jk'] == '1') ? 'LAKI-LAKI' : 'PEREMPUAN' ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-5 whitespace-nowrap">
                                        <!-- Konfigurasi dibawah adalah pembacaan stempel skorsing. Jika Tgl Skors belum lewat dari hari ini maka label Status berubah merah (Diskor) -->
                                        <?php if(!empty($row['skorsing_until']) && strtotime($row['skorsing_until']) >= strtotime(date('Y-m-d'))): ?>
                                            <span class="inline-flex items-center px-3 py-1 rounded-xl text-[10px] font-black uppercase tracking-widest bg-amber-50 text-amber-600 border border-amber-100" title="Diskorsing">
                                                <i class="fa-solid fa-gavel mr-1.5 opacity-70"></i> SKORSING
                                            </span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center px-3 py-1 rounded-xl text-[10px] font-black uppercase tracking-widest <?= ($row['status'] == 'aktif') ? 'bg-emerald-50 text-emerald-600 border border-emerald-100' : 'bg-rose-50 text-rose-600 border border-rose-100' ?>">
                                                <i class="fa-solid <?= ($row['status'] == 'aktif') ? 'fa-circle-check' : 'fa-circle-xmark' ?> mr-1.5 opacity-70"></i> <?= strtoupper($row['status']) ?>
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-5 whitespace-nowrap text-right text-xs font-medium">
                                        <div class="flex justify-end gap-2">
                                            <a href="<?= base_url('admin/siswa/idcard/'.$row['id']) ?>" target="_blank" class="w-8 h-8 flex items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white transition-all shadow-sm" title="Cetak ID Card"><i class="fa-solid fa-id-card"></i></a>
                                            <a href="<?= base_url('admin/siswa/edit/'.$row['id']) ?>" class="w-8 h-8 flex items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 hover:bg-indigo-600 hover:text-white transition-all shadow-sm" title="Edit Data"><i class="fa-solid fa-pen"></i></a>
                                            <a href="<?= base_url('uploads/qr/'.$row['rfid'].'.jpg') ?>" target="_blank" download class="w-8 h-8 flex items-center justify-center rounded-xl bg-amber-50 text-amber-600 hover:bg-amber-600 hover:text-white transition-all shadow-sm" title="Download QR"><i class="fa-solid fa-qrcode"></i></a>
                                            <a href="<?= base_url('admin/siswa/delete/'.$row['id']) ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')" class="w-8 h-8 flex items-center justify-center rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-600 hover:text-white transition-all shadow-sm" title="Hapus"><i class="fa-solid fa-trash-can"></i></a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </form>
        </div>
    </div>

    <!-- Konfigurasi dibawah adalah baris sintaks jQuery Script untuk menghidupkan dan menghubungkan Checkboox Tabel dengan Kotak Aksi Hapus Massal -->
    <script>
        $(document).ready(function() {
            const selectAll = $('#selectAllSiswa');
            const checkboxes = $('.siswa-checkbox');
            const bulkBar = $('#bulkActionBar');
            const countLabel = $('#selectedCount');

            function updateBulkBar() {
                const checkedCount = $('.siswa-checkbox:checked').length;
                if (checkedCount > 0) {
                    bulkBar.removeClass('hidden');
                    countLabel.text(checkedCount + ' Data Siswa Terpilih');
                } else {
                    bulkBar.addClass('hidden');
                }
            }

            selectAll.on('change', function() {
                checkboxes.prop('checked', this.checked);
                updateBulkBar();
            });

            checkboxes.on('change', function() {
                if (!this.checked) {
                    selectAll.prop('checked', false);
                } else if ($('.siswa-checkbox:checked').length === checkboxes.length) {
                    selectAll.prop('checked', true);
                }
                updateBulkBar();
            });
        });

        function confirmBulkDelete() {
            Swal.fire({
                title: 'Hapus Massal?',
                text: "Data yang dipilih akan dihapus permanen beserta foto dan QR Code-nya!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e11d48',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Hapus Semua!',
                cancelButtonText: 'Batal',
                background: '#ffffff',
                color: '#1e293b'
            }).then((result) => {
                if (result.isConfirmed) {
                    $('#bulkDeleteForm').submit();
                }
            });
        }
    </script>

    <?= $this->endSection() ?>

