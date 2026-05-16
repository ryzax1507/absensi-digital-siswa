<!-- Konfigurasi dibawah adalah untuk struktur utama elemen navigasi atas (Navbar) -->
<header class="bg-white/80 backdrop-blur-md border-b border-slate-200 h-16 flex items-center justify-between px-8 sticky top-0 z-20 shadow-sm transition-all">
    <div class="flex items-center gap-4">
        <!-- Konfigurasi dibawah adalah untuk tombol toggle pembuka atau penutup Sidebar navigasi -->
        <button id="sidebarToggle" class="w-10 h-10 bg-slate-50 hover:bg-indigo-50 text-slate-500 hover:text-indigo-600 rounded-xl flex items-center justify-center transition-all focus:outline-none focus:ring-2 focus:ring-indigo-500/20 active:scale-95 shadow-sm border border-slate-100">
            <i class="fa-solid fa-bars-staggered"></i>
        </button>

        <!-- Konfigurasi dibawah adalah judul dinamis yang menjelaskan halaman yang sedang dibuka (contoh: Dashboard) -->
        <h2 class="text-xl font-black text-slate-800 tracking-tighter uppercase flex items-center gap-3">
            <span class="w-2 h-8 bg-indigo-600 rounded-full"></span>
            <?= $title ?? 'Selamat Datang' ?>
        </h2>
    </div>


    <!-- Konfigurasi dibawah adalah kontainer menu sebelah kanan navbar (Berisi Tombol Scan, dan Profile) -->
    <div class="flex items-center space-x-8">
        
        <!-- Konfigurasi dibawah adalah tombol jalan pintas (shortcut) membuka halaman Scan Kamera -->
        <a href="<?= base_url('absensi/scan') ?>" target="_blank" class="hidden lg:flex items-center gap-2.5 px-6 py-2.5 bg-indigo-600 hover:bg-slate-900 text-white rounded-2xl shadow-xl shadow-indigo-100 transition-all font-black text-[10px] uppercase tracking-widest active:scale-95">
            <i class="fa-solid fa-camera-retro text-sm"></i> Buka Scanner Digital
        </a>

        <!-- Pemisah Visual -->
        <div class="hidden sm:block h-6 w-px bg-slate-200"></div>

        <!-- Konfigurasi dibawah adalah blok informasi Nama Pengguna dan Role yang sedang Login -->
        <div class="flex items-center space-x-4">
            <div class="text-right hidden sm:block">
                <p class="text-[11px] font-black text-slate-800 uppercase tracking-tighter leading-none mb-1"><?= session()->get('username') ?></p>
                <div class="flex justify-end">
                    <span class="text-[8px] text-indigo-600 font-black uppercase bg-indigo-50 px-2 py-0.5 rounded-full border border-indigo-100 flex items-center gap-1">
                        <i class="fa-solid fa-shield-check text-[10px]"></i>
                        <?= session()->get('role') ?>
                    </span>
                </div>
            </div>
            
            <!-- Konfigurasi dibawah adalah untuk menampilkan Avatar Pengguna secara acak (Random Avatar) -->
            <div class="relative group">
                <img class="h-10 w-10 rounded-2xl border-2 border-white ring-4 ring-slate-50 group-hover:ring-indigo-100 transition-all object-cover shadow-md bg-white cursor-pointer" 
                     src="https://ui-avatars.com/api/?name=<?= session()->get('username') ?>&background=4f46e5&color=fff&bold=true&rounded=false" alt="Avatar">
                <div class="absolute -bottom-1 -right-1 w-4 h-4 bg-emerald-500 border-2 border-white rounded-full"></div>
            </div>
        </div>
    </div>
</header>
