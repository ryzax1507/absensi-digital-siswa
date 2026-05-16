<?= $this->extend('layout/base') ?>

<?= $this->section('content') ?>

<div class="space-y-8">
    <!-- Konfigurasi dibawah adalah blok header halaman Pusat Generate QR CODE (Indigo Gradient style) -->
    <div class="bg-indigo-600 rounded-3xl p-8 text-white shadow-xl shadow-indigo-900/20 relative overflow-hidden no-print transition-all hover:shadow-indigo-500/10">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h2 class="text-3xl font-black tracking-tighter mb-2 uppercase">PUSAT GENERATE QR CODE</h2>
                <p class="text-indigo-100 text-sm font-medium opacity-80 uppercase tracking-widest">Manajemen Massal Kode Identitas Siswa Digital</p>
            </div>
            <div class="flex gap-2">
                <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center text-white-force border border-white/30 shadow-lg">
                    <i class="fa-solid fa-qrcode text-xl text-white-force"></i>
                </div>
            </div>
        </div>
        <i class="fa-solid fa-gear absolute -right-4 -bottom-4 text-9xl text-white/10 opacity-20 rotate-12"></i>
    </div>

    <!-- Konfigurasi dibawah adalah kontainer utama untuk Status & Tombol Generate QR -->
    <!-- Main Content Card -->
    <div class="bg-white rounded-[40px] p-12 shadow-xl shadow-slate-200/50 border border-slate-100 text-center relative overflow-hidden transition-all hover:shadow-2xl hover:shadow-slate-200/60">
        <!-- Decoration -->
        <div class="absolute top-0 right-0 w-64 h-64 bg-indigo-50/50 rounded-full blur-3xl -mr-32 -mt-32"></div>
        <div class="absolute bottom-0 left-0 w-64 h-64 bg-emerald-50/50 rounded-full blur-3xl -ml-32 -mb-32"></div>

        <div class="relative z-10">
            <div class="inline-flex items-center justify-center w-28 h-28 rounded-[32px] bg-slate-50 text-indigo-500 mb-8 border border-slate-100 shadow-xl shadow-indigo-100/50 transition-transform hover:scale-110 duration-500 group">
                <i class="fa-solid fa-arrows-spin text-4xl group-hover:rotate-180 transition-transform duration-700"></i>
            </div>
            
            <h2 class="text-2xl font-black text-slate-800 mb-4 uppercase tracking-tighter"><?= esc($title) ?></h2>
            <p class="text-slate-400 max-w-lg mx-auto mb-12 text-xs font-bold uppercase tracking-widest leading-loose">
                Sinkronisasi ulang atau <span class="text-indigo-600">pembuatan massal</span> seluruh kartu QR siswa secara otomatis untuk memastikan validitas data fisik.
            </p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-3xl mx-auto mb-12 text-left">
                <!-- Konfigurasi dibawah adalah Card Statistik Singkat Berapa QRCode yang sudah terbuat -->
                <!-- Status Populasi -->
                <div class="bg-slate-50 p-8 rounded-[32px] border border-slate-100 shadow-inner group hover:bg-white hover:shadow-xl hover:shadow-slate-200/50 transition-all duration-300">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center text-slate-400 shadow-sm border border-slate-50">
                            <i class="fa-solid fa-users"></i>
                        </div>
                        <h4 class="text-slate-400 text-[9px] font-black uppercase tracking-[0.2em]">Status Populasi</h4>
                    </div>
                    <div class="flex items-baseline gap-2">
                        <h3 class="text-4xl font-black text-slate-800 tracking-tighter"><?= $no_qr ?></h3>
                        <span class="text-slate-300 font-black text-xl">/</span>
                        <span class="text-xl font-black text-slate-400"><?= $total ?></span>
                    </div>
                    <p class="text-[9px] font-black text-indigo-500 mt-2 uppercase tracking-widest bg-indigo-50 inline-block px-2 py-1 rounded-lg">QR Siswa Terverifikasi</p>
                </div>

                <!-- Konfigurasi Card Informasi Format Penyimpanan Berkas QR Code -->
                <!-- Ekstensi File -->
                <div class="bg-indigo-50 p-8 rounded-[32px] border border-indigo-100 shadow-inner group hover:bg-white hover:shadow-xl hover:shadow-indigo-100/50 transition-all duration-300">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center text-indigo-500 shadow-sm border border-indigo-50">
                            <i class="fa-solid fa-file-image"></i>
                        </div>
                        <h4 class="text-indigo-400 text-[9px] font-black uppercase tracking-[0.2em]">Format Sistem</h4>
                    </div>
                    <h3 class="text-4xl font-black text-indigo-600 tracking-tighter">.JPG</h3>
                    <p class="text-[9px] font-black text-slate-400 mt-2 uppercase tracking-widest">RFID Base Image Format</p>
                </div>
            </div>

            <!-- Konfigurasi form eksekusi ke method process untuk men-generate gambar QRCode satu persatu dari data siswa dengan method POST -->
            <form action="<?= base_url('admin/generate/process') ?>" method="POST" id="genForm" class="max-w-md mx-auto">
                <?= csrf_field() ?>
                <button type="submit" onclick="this.innerHTML='<i class=\'fa-solid fa-sync fa-spin mr-2\'></i> MEMPROSES DATA...'; this.disabled=true; document.getElementById('genForm').submit();" class="w-full bg-emerald-600 hover:bg-slate-900 text-white-force px-10 py-5 rounded-[24px] font-black text-xs uppercase tracking-[0.2em] transition-all shadow-xl shadow-emerald-100 flex items-center justify-center gap-3 group active:scale-95">
                    <i class="fa-solid fa-sync text-lg group-hover:rotate-180 transition-transform duration-700"></i> REGENERASI SELURUH KODE QR
                </button>
            </form>
            
            <!-- Konfigurasi dibawah adalah Catatan Peringatan / Pemberitahuan Sistem ketika Tombol Generate di-klik -->
            <div class="mt-12 p-6 bg-rose-50 rounded-[24px] border border-rose-100 max-w-lg mx-auto flex items-start gap-4">
                <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center text-rose-500 shadow-sm border border-rose-50 shrink-0">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <div class="text-left">
                    <p class="text-rose-500 text-[10px] uppercase font-black tracking-widest mb-1 leading-none">Pemberitahuan Sistem</p>
                    <p class="text-slate-500 text-[10px] font-bold leading-relaxed uppercase tracking-wider">Proses ini akan menimpa seluruh file lama. Pastikan koneksi internet stabil dan jangan keluar dari halaman ini hingga proses selesai.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
