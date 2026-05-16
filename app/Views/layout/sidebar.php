<!-- Konfigurasi dibawah adalah untuk struktur pembungkus layar Sidebar sebelah kiri layar -->
<aside class="bg-white border-r border-slate-200 w-64 flex-shrink-0 flex flex-col transition-all duration-300 shadow-sm z-[60] fixed md:relative h-full -translate-x-full md:translate-x-0">
    <!-- Konfigurasi dibawah adalah untuk memuat gambar Logo Instansi dan Namanya di bagian atas dashboard -->
    <div class="h-16 flex items-center px-6 border-b border-slate-100 bg-slate-50/80 backdrop-blur-sm sticky top-0 z-10">
        <img src="<?= get_logo_url() ?>" alt="Logo" class="h-10 w-10 object-contain mr-3 shadow-sm rounded-lg bg-white p-1">
        <span class="font-black text-sm text-slate-800 tracking-tighter leading-none uppercase">
            <span class="text-indigo-600 block text-[10px] font-bold tracking-[0.2em]">SISTEM</span>
            <!-- Konfigurasi dibawah adalah menautkan langsung dengan text dinamis Nama Sekolah dari database-->
            <?= get_setting('NAMA_SEKOLAH', 'SMKN 4 TAKALAR') ?>
        </span>
    </div>

    <!-- Konfigurasi dibawah adalah container agar menu-menu yang memanjang ke bawah dapat di scroll/geser -->
    <div class="flex-1 overflow-y-auto py-6 custom-scrollbar">
        <nav class="space-y-1.5 px-4">
            
            <div class="pb-2">
                <!-- Konfigurasi dibawah adalah Menu Sub-Bagian: UTAMA/DASHBOARD -->
                <p class="px-4 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2">Utama</p>
                <a href="<?= base_url('admin/dashboard') ?>" data-tooltip="Dashboard" class="flex items-center px-4 py-3 text-slate-600 hover:bg-indigo-50 hover:text-indigo-600 rounded-2xl transition-all group <?= (url_is('admin/dashboard')) ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-200 font-bold active-link' : '' ?>">
                    <i class="fa-solid fa-house-chimney w-6 text-center group-[.active-link]:text-white text-indigo-500/70"></i>
                    <span class="text-xs uppercase tracking-widest font-black">Dashboard</span>
                </a>
            </div>

            <?php if(in_array(session()->get('role'), ['superadmin', 'admin'])): ?>
            <div class="pt-4 pb-2">
                <!-- Konfigurasi dibawah adalah Menu Sub-Bagian: DATA MASTER, hanya bisa dibuka oleh admin/superadmin -->
                <p class="px-4 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2">Data Master</p>
                
                <a href="<?= base_url('admin/siswa') ?>" data-tooltip="Data Siswa" class="flex items-center px-4 py-3 text-slate-600 hover:bg-indigo-50 hover:text-indigo-600 rounded-2xl transition-all group <?= (url_is('admin/siswa*')) ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-200 font-bold active-link' : '' ?>">
                    <i class="fa-solid fa-user-group w-6 text-center group-[.active-link]:text-white text-indigo-500/70"></i>
                    <span class="text-xs uppercase tracking-widest font-black">Data Siswa</span>
                </a>

                <a href="<?= base_url('admin/kelas') ?>" data-tooltip="Kelas" class="flex items-center px-4 py-3 text-slate-600 hover:bg-indigo-50 hover:text-indigo-600 rounded-2xl transition-all group <?= (url_is('admin/kelas*')) ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-200 font-bold active-link' : '' ?>">
                    <i class="fa-solid fa-graduation-cap w-6 text-center group-[.active-link]:text-white text-indigo-500/70"></i>
                    <span class="text-xs uppercase tracking-widest font-black">Kelas</span>
                </a>

                <a href="<?= base_url('admin/guru') ?>" data-tooltip="Data Guru" class="flex items-center px-4 py-3 text-slate-600 hover:bg-indigo-50 hover:text-indigo-600 rounded-2xl transition-all group <?= (url_is('admin/guru*')) ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-200 font-bold active-link' : '' ?>">
                    <i class="fa-solid fa-chalkboard-user w-6 text-center group-[.active-link]:text-white text-indigo-500/70"></i>
                    <span class="text-xs uppercase tracking-widest font-black">Data Guru</span>
                </a>

                <?php if(session()->get('role') == 'superadmin'): ?>
                <a href="<?= base_url('admin/petugas') ?>" data-tooltip="Admin / Petugas" class="flex items-center px-4 py-3 text-slate-600 hover:bg-indigo-50 hover:text-indigo-600 rounded-2xl transition-all group <?= (url_is('admin/petugas*')) ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-200 font-bold active-link' : '' ?>">
                    <i class="fa-solid fa-user-shield w-6 text-center group-[.active-link]:text-white text-indigo-500/70"></i>
                    <span class="text-xs uppercase tracking-widest font-black">Admin / Petugas</span>
                </a>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <div class="pt-4 pb-2">
                <!-- Konfigurasi dibawah adalah Menu Sub-Bagian: ABSENSI, semua pengguna memiliki hak akses halaman tertentu disini -->
                <p class="px-4 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2">Absensi</p>

                <a href="<?= base_url('admin/riwayat') ?>" data-tooltip="Riwayat" class="flex items-center px-4 py-3 text-slate-600 hover:bg-indigo-50 hover:text-indigo-600 rounded-2xl transition-all group <?= (url_is('admin/riwayat*')) ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-200 font-bold active-link' : '' ?>">
                    <i class="fa-solid fa-clock-rotate-left w-6 text-center group-[.active-link]:text-white text-indigo-500/70"></i>
                    <span class="text-xs uppercase tracking-widest font-black">Riwayat</span>
                </a>

                <a href="<?= base_url('admin/absen-siswa') ?>" data-tooltip="Input Manual" class="flex items-center px-4 py-3 text-slate-600 hover:bg-indigo-50 hover:text-indigo-600 rounded-2xl transition-all group <?= (url_is('admin/absen-siswa*')) ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-200 font-bold active-link' : '' ?>">
                    <i class="fa-solid fa-clipboard-check w-6 text-center group-[.active-link]:text-white text-indigo-500/70"></i>
                    <span class="text-xs uppercase tracking-widest font-black">Input Manual</span>
                </a>

                <a href="<?= base_url('admin/kehadiran') ?>" data-tooltip="Manajemen" class="flex items-center px-4 py-3 text-slate-600 hover:bg-indigo-50 hover:text-indigo-600 rounded-2xl transition-all group <?= (url_is('admin/kehadiran*')) ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-200 font-bold active-link' : '' ?>">
                    <i class="fa-solid fa-file-invoice w-6 text-center group-[.active-link]:text-white text-indigo-500/70"></i>
                    <span class="text-xs uppercase tracking-widest font-black">Manajemen</span>
                </a>

                <?php if(in_array(session()->get('role'), ['superadmin', 'admin', 'guru'])): ?>
                <a href="<?= base_url('admin/rekapitulasi') ?>" data-tooltip="Rekapitulasi" class="flex items-center px-4 py-3 text-slate-600 hover:bg-indigo-50 hover:text-indigo-600 rounded-2xl transition-all group <?= (url_is('admin/rekapitulasi*')) ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-200 font-bold active-link' : '' ?>">
                    <i class="fa-solid fa-chart-column w-6 text-center group-[.active-link]:text-white text-indigo-500/70"></i>
                    <span class="text-xs uppercase tracking-widest font-black">Rekapitulasi</span>
                </a>
                
                <a href="<?= base_url('admin/laporan') ?>" data-tooltip="Generate Laporan" class="flex items-center px-4 py-3 text-slate-600 hover:bg-indigo-50 hover:text-indigo-600 rounded-2xl transition-all group <?= (url_is('admin/laporan*')) ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-200 font-bold active-link' : '' ?>">
                    <i class="fa-solid fa-file-pdf w-6 text-center group-[.active-link]:text-white text-indigo-500/70"></i>
                    <span class="text-xs uppercase tracking-widest font-black">Generate Laporan</span>
                </a>
                <?php endif; ?>
            </div>

            <div class="pt-4 pb-2">
                <!-- Konfigurasi dibawah adalah Menu Sub-Bagian: ALAT / TOOLS -->
                <p class="px-4 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2">Alat</p>

                <?php if(session()->get('role') == 'superadmin'): ?>
                <a href="<?= base_url('admin/generate') ?>" data-tooltip="Cetak QR Massal" class="flex items-center px-4 py-3 text-slate-600 hover:bg-indigo-50 hover:text-indigo-600 rounded-2xl transition-all group <?= (url_is('admin/generate*')) ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-200 font-bold active-link' : '' ?>">
                    <i class="fa-solid fa-qrcode w-6 text-center group-[.active-link]:text-white text-indigo-500/70"></i>
                    <span class="text-xs uppercase tracking-widest font-black">Cetak QR Massal</span>
                </a>
                <?php endif; ?>

                <a href="<?= base_url('admin/qr-siswa') ?>" data-tooltip="ID Card Siswa" class="flex items-center px-4 py-3 text-slate-600 hover:bg-indigo-50 hover:text-indigo-600 rounded-2xl transition-all group <?= (url_is('admin/qr-siswa*')) ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-200 font-bold active-link' : '' ?>">
                    <i class="fa-solid fa-id-card w-6 text-center group-[.active-link]:text-white text-indigo-500/70"></i>
                    <span class="text-xs uppercase tracking-widest font-black">ID Card Siswa</span>
                </a>
            </div>

            <?php if(session()->get('role') == 'superadmin'): ?>
            <div class="pt-4 pb-2">
                <!-- Konfigurasi dibawah adalah Menu Sub-Bagian: SISTEM, secara ekslusif hanya dapat dibuka superadmin -->
                <p class="px-4 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2">Sistem</p>
                <a href="<?= base_url('admin/pengaturan') ?>" data-tooltip="Pengaturan" class="flex items-center px-4 py-3 text-slate-600 hover:bg-indigo-50 hover:text-indigo-600 rounded-2xl transition-all group <?= (url_is('admin/pengaturan*')) ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-200 font-bold active-link' : '' ?>">
                    <i class="fa-solid fa-gears w-6 text-center group-[.active-link]:text-white text-indigo-500/70"></i>
                    <span class="text-xs uppercase tracking-widest font-black">Pengaturan</span>
                </a>
            </div>
            <?php endif; ?>
        </nav>
    </div>
    
    <!-- Konfigurasi dibawah adalah tombol Logout berwarna merah cerah di panel bagian terbawah navigasi -->
    <div class="p-6 border-t border-slate-100 bg-slate-50/50">
        <a href="<?= base_url('auth/logout') ?>" data-tooltip="Logout" class="flex w-full items-center justify-center gap-3 px-4 py-3 text-white bg-rose-500 hover:bg-rose-600 rounded-2xl transition-all font-black text-[10px] uppercase tracking-widest shadow-lg shadow-rose-200">
            <i class="fa-solid fa-power-off"></i> Logout Sesi
        </a>
    </div>
</aside>

<style>
.custom-scrollbar::-webkit-scrollbar { width: 4px; }
.custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
.custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
.custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #cbd5e1; }
</style>
