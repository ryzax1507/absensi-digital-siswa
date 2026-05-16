<?= $this->extend('layout/base') ?>

<?= $this->section('content') ?>

<div class="space-y-8 pb-12">
    <!-- Konfigurasi dibawah adalah blok header halaman Pengaturan Sistem (Indigo Gradient style) -->
    <div class="bg-indigo-600 rounded-3xl p-8 text-white shadow-xl shadow-indigo-900/20 relative overflow-hidden transition-all hover:shadow-indigo-500/10">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h2 class="text-3xl font-black tracking-tighter mb-2 uppercase">PENGATURAN SISTEM</h2>
                <p class="text-indigo-100 text-sm font-medium opacity-80 uppercase tracking-widest">Konfigurasi Identitas, Integrasi & Kendali Sekolah</p>
            </div>
            <div class="flex gap-2">
                <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center text-white-force border border-white/30 shadow-lg">
                    <i class="fa-solid fa-cogs text-xl"></i>
                </div>
            </div>
        </div>
        <i class="fa-solid fa-sliders absolute -right-4 -bottom-4 text-9xl text-white/10 opacity-20 rotate-12"></i>
    </div>

    <!-- Konfigurasi dibawah adalah kontainer Card untuk Form Pengaturan Identitas & Branding Sekolah -->
    <!-- Branding & Identity -->
    <div class="bg-white rounded-[40px] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden transition-all hover:shadow-2xl hover:shadow-slate-200/60">
        <div class="p-8 border-b border-slate-50 bg-slate-50/50 flex items-center justify-between">
            <div>
                <h3 class="text-sm font-black text-slate-800 uppercase tracking-widest flex items-center">
                    <i class="fa-solid fa-building-columns mr-3 text-indigo-600"></i> Identitas & Branding Aplikasi
                </h3>
                <p class="text-[9px] text-slate-400 font-black uppercase tracking-widest mt-1">Personalisasi Nama & Atribut Sekolah</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600 border border-indigo-100">
                <i class="fa-solid fa-palette"></i>
            </div>
        </div>
        <!-- Konfigurasi dibawah adalah form update dengan enctype berupa multipart file untuk menyimpan data text & gambar logo -->
        <form action="<?= base_url('admin/pengaturan/update') ?>" method="POST" enctype="multipart/form-data" class="p-8">
            <?= csrf_field() ?>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <!-- Col 1: Text Inputs -->
                <div class="space-y-8">
                    <div class="space-y-3">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Nama Sekolah / Instansi</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                                <i class="fa-solid fa-school text-indigo-500"></i>
                            </div>
                            <input type="text" name="nama_sekolah" value="<?= $mapped['NAMA_SEKOLAH'] ?? 'SMKN 4 TAKALAR' ?>" class="w-full bg-slate-50 border border-slate-200 rounded-2xl pl-12 pr-5 py-4 text-slate-700 font-bold focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all text-sm" placeholder="Masukkan nama sekolah...">
                        </div>
                    </div>
                    
                    <div class="space-y-3">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Dinas Terkait (Kop Surat)</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                                <i class="fa-solid fa-building text-indigo-500"></i>
                            </div>
                            <input type="text" name="dinas_terkait" value="<?= $mapped['DINAS_TERKAIT'] ?? 'DINAS PENDIDIKAN PROV. SULAWESI SELATAN' ?>" class="w-full bg-slate-50 border border-slate-200 rounded-2xl pl-12 pr-5 py-3 text-slate-700 font-bold focus:outline-none focus:border-indigo-500 transition-all text-sm" placeholder="Dinas Pendidikan...">
                        </div>
                    </div>

                    <div class="space-y-3">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Alamat Sekolah</label>
                        <div class="relative">
                            <div class="absolute top-3 left-0 pl-5 flex items-start pointer-events-none">
                                <i class="fa-solid fa-location-dot text-indigo-500"></i>
                            </div>
                            <textarea name="alamat_sekolah" class="w-full bg-slate-50 border border-slate-200 rounded-2xl pl-12 pr-5 py-3 text-slate-700 font-bold focus:outline-none focus:border-indigo-500 transition-all text-sm resize-none h-20" placeholder="Jl. ..."><?= $mapped['ALAMAT_SEKOLAH'] ?? 'Jl. Poros Takalar-Makassar' ?></textarea>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-3">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Nama Kepala Sekolah</label>
                            <input type="text" name="kepala_sekolah" value="<?= $mapped['KEPALA_SEKOLAH'] ?? 'Nama Kepsek, S.Pd' ?>" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-3 text-slate-700 font-bold focus:outline-none focus:border-indigo-500 transition-all text-sm">
                        </div>
                        <div class="space-y-3">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">NIP Kepala Sekolah</label>
                            <input type="text" name="nip_kepala_sekolah" value="<?= $mapped['NIP_KEPALA_SEKOLAH'] ?? '-' ?>" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-3 text-slate-700 font-bold focus:outline-none focus:border-indigo-500 transition-all text-sm">
                        </div>
                    </div>
                    
                    <div class="space-y-3">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Preferensi Tema Sistem</label>
                        <div class="grid grid-cols-2 gap-4">
                            <label class="relative cursor-pointer group">
                                <input type="radio" name="tema_warna" value="dark" <?= (isset($mapped['TEMA_WARNA']) && $mapped['TEMA_WARNA'] == 'dark') ? 'checked' : '' ?> class="sr-only peer">
                                <div class="p-5 bg-slate-50 border border-slate-200 rounded-2xl peer-checked:border-indigo-500 peer-checked:bg-white peer-checked:shadow-lg peer-checked:shadow-indigo-100 transition-all hover:bg-white">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 rounded-xl bg-slate-800 flex items-center justify-center text-indigo-400 group-hover:scale-110 transition-transform shadow-md">
                                            <i class="fa-solid fa-moon"></i>
                                        </div>
                                        <div class="flex flex-col">
                                            <span class="text-[10px] font-black text-slate-800 uppercase tracking-tighter">Dark Mode</span>
                                            <span class="text-[8px] font-bold text-slate-400 uppercase tracking-widest mt-0.5">Mewah & Solid</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="absolute top-2 right-2 hidden peer-checked:block text-indigo-600">
                                    <i class="fa-solid fa-circle-check text-xs"></i>
                                </div>
                            </label>
                            <label class="relative cursor-pointer group">
                                <input type="radio" name="tema_warna" value="light" <?= (!isset($mapped['TEMA_WARNA']) || $mapped['TEMA_WARNA'] == 'light') ? 'checked' : '' ?> class="sr-only peer">
                                <div class="p-5 bg-slate-50 border border-slate-200 rounded-2xl peer-checked:border-indigo-500 peer-checked:bg-white peer-checked:shadow-lg peer-checked:shadow-indigo-100 transition-all hover:bg-white">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center text-amber-500 group-hover:scale-110 transition-transform shadow-md border border-slate-100">
                                            <i class="fa-solid fa-sun"></i>
                                        </div>
                                        <div class="flex flex-col">
                                            <span class="text-[10px] font-black text-slate-800 uppercase tracking-tighter">Light Mode</span>
                                            <span class="text-[8px] font-bold text-slate-400 uppercase tracking-widest mt-0.5">Bersih & Elegan</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="absolute top-2 right-2 hidden peer-checked:block text-indigo-600">
                                    <i class="fa-solid fa-circle-check text-xs"></i>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

                    <div class="space-y-6">
                        <div class="bg-indigo-50/50 rounded-[32px] p-8 border border-indigo-100 flex flex-col items-center relative overflow-hidden group">
                            <div class="absolute top-0 right-0 p-4 opacity-10">
                                <i class="fa-solid fa-camera-retro text-7xl text-indigo-600"></i>
                            </div>
                            
                            <label class="text-[10px] font-black text-indigo-400 uppercase tracking-[0.2em] mb-6 relative z-10 w-full text-center">Logo Sekolah (PNG/JPG)</label>
                            <div class="relative group/logo z-10">
                                <div class="w-40 h-40 rounded-[32px] bg-white border-2 border-dashed border-indigo-200 flex items-center justify-center overflow-hidden mb-6 transition-all group-hover/logo:border-indigo-500 shadow-xl shadow-indigo-100/50">
                                    <?php if(isset($mapped['LOGO_APLIKASI']) && !empty($mapped['LOGO_APLIKASI'])): ?>
                                        <img id="logo-preview" src="<?= base_url('assets/img/logo/' . $mapped['LOGO_APLIKASI']) ?>" class="w-full h-full object-contain p-4 group-hover/logo:scale-110 transition-all duration-500">
                                    <?php else: ?>
                                        <img id="logo-preview" src="<?= base_url('assets/img/sidebar/logo.png') ?>" class="w-full h-full object-contain p-4" onerror="this.src='https://ui-avatars.com/api/?name=LOGO&background=f8fafc&color=4f46e5&bold=true'">
                                    <?php endif; ?>
                                    
                                    <!-- Overlay Upload -->
                                    <div class="absolute inset-0 bg-indigo-600/60 opacity-0 group-hover/logo:opacity-100 flex flex-col items-center justify-center transition-all cursor-pointer">
                                        <i class="fa-solid fa-camera text-white-force text-3xl mb-1"></i>
                                        <span class="text-[8px] font-black text-white-force uppercase tracking-widest">Ganti Logo</span>
                                    </div>
                                    <input type="file" name="logo_aplikasi" onchange="previewLogo(this)" class="absolute inset-0 opacity-0 cursor-pointer">
                                </div>
                            </div>
                            <p class="text-[9px] text-slate-400 text-center leading-loose font-bold uppercase tracking-widest max-w-xs relative z-10">Format: <span class="text-indigo-600">PNG Transparan</span> / 1:1 Aspect Ratio.<br>Maksimal: 2MB.</p>
                        </div>
                        
                        <div class="bg-indigo-50/50 rounded-[32px] p-8 border border-indigo-100 flex flex-col items-center relative overflow-hidden group">
                            <label class="text-[10px] font-black text-indigo-400 uppercase tracking-[0.2em] mb-4 relative z-10 w-full text-center">Tanda Tangan Kepsek</label>
                            <div class="relative group/ttd z-10 w-full">
                                <div class="w-full h-24 rounded-2xl bg-white border-2 border-dashed border-indigo-200 flex items-center justify-center overflow-hidden mb-4 transition-all group-hover/ttd:border-indigo-500 shadow-xl shadow-indigo-100/50">
                                    <?php if(isset($mapped['TANDA_TANGAN']) && !empty($mapped['TANDA_TANGAN'])): ?>
                                        <img id="ttd-preview" src="<?= base_url('assets/img/ttd/' . $mapped['TANDA_TANGAN']) ?>" class="h-full object-contain p-2 group-hover/ttd:scale-105 transition-all duration-500">
                                    <?php else: ?>
                                        <span id="ttd-preview-empty" class="text-xs font-bold text-slate-300">Belum Ada Tanda Tangan</span>
                                        <img id="ttd-preview" src="" class="h-full object-contain p-2 hidden">
                                    <?php endif; ?>
                                    <input type="file" name="tanda_tangan" onchange="previewTtd(this)" class="absolute inset-0 opacity-0 cursor-pointer text-[0px]">
                                </div>
                            </div>
                        </div>
                    </div>
            </div>

            <div class="mt-12 pt-8 border-t border-slate-50 flex justify-center md:justify-end">
                <button type="submit" class="w-full md:w-auto px-10 py-5 bg-indigo-600 hover:bg-slate-900 text-white-force rounded-2xl font-black uppercase tracking-[0.2em] transition-all shadow-xl shadow-indigo-100 flex items-center justify-center gap-3 active:scale-95 group">
                    <i class="fa-solid fa-floppy-disk text-lg group-hover:animate-bounce"></i> SIMPAN PERUBAHAN BRANDING
                </button>
            </div>
        </form>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Konfigurasi dibawah adalah blok pengaturan untuk Integrasi WhatsApp API (Gateway Notifikasi) -->
        <!-- WhatsApp API Settings -->
        <div class="bg-white rounded-[40px] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden transform hover:scale-[1.01] transition-all">
            <div class="p-8 border-b border-slate-50 bg-slate-50/50 flex items-center justify-between">
                <h3 class="text-sm font-black text-slate-800 uppercase tracking-widest flex items-center">
                    <i class="fa-brands fa-whatsapp mr-3 text-emerald-600 text-xl"></i> Integrasi WA Gateway
                </h3>
                <span class="px-2 py-1 bg-emerald-50 text-emerald-600 rounded-lg text-[8px] font-black uppercase tracking-widest border border-emerald-100">Aktif</span>
            </div>
            
            <div class="p-8">
                <!-- Konfigurasi form untuk mengupdate vendor WA API beserta Token Key (Kredensial) -->
                <form action="<?= base_url('admin/pengaturan/update') ?>" method="POST" class="space-y-6">
                    <?= csrf_field() ?>
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Jenis Provider API</label>
                        <select name="wa_gateway" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-4 text-slate-700 font-bold focus:outline-none focus:border-indigo-500 transition-all text-sm appearance-none">
                            <option value="fonnte" <?= (isset($mapped['WA_GATEWAY']) && $mapped['WA_GATEWAY'] == 'fonnte') ? 'selected' : '' ?>>FONNTE (Rekomendasi Utama)</option>
                            <option value="wablas" <?= (isset($mapped['WA_GATEWAY']) && $mapped['WA_GATEWAY'] == 'wablas') ? 'selected' : '' ?>>WABLAS GATEWAY</option>
                        </select>
                    </div>

                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">API Token / Device Key</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                                <i class="fa-solid fa-key text-emerald-500"></i>
                            </div>
                            <input type="password" name="wa_token" value="<?= $mapped['WA_TOKEN'] ?? '' ?>" class="w-full bg-slate-50 border border-slate-200 rounded-2xl pl-12 pr-5 py-4 text-slate-700 font-mono text-sm focus:outline-none focus:border-emerald-500 ring-emerald-500/10 transition-all" placeholder="••••••••••••••••••••" required>
                        </div>
                    </div>

                    <button type="submit" class="w-full py-5 bg-emerald-600 hover:bg-slate-900 text-white-force rounded-2xl font-black uppercase tracking-widest transition-all shadow-xl shadow-emerald-100 flex items-center justify-center gap-3 active:scale-95">
                        <i class="fa-solid fa-shield-halved text-lg"></i> UPDATE KREDENSI
                    </button>
                </form>
            </div>
        </div>

        <!-- Konfigurasi dibawah adalah Panel Akses Cepat (Shortcut) untuk menuju halaman Menu Kontrol lain seperti Jadwal Absensi -->
        <!-- Rules & Quick Control -->
        <div class="bg-white rounded-[40px] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
            <div class="p-8 border-b border-slate-50 bg-slate-50/50 flex items-center justify-between">
                <h3 class="text-sm font-black text-slate-800 uppercase tracking-widest flex items-center">
                    <i class="fa-solid fa-scale-balanced mr-3 text-amber-500 text-xl"></i> Kontrol Peraturan
                </h3>
            </div>
            <div class="p-8 space-y-8">
                <div class="p-6 bg-indigo-50/50 border border-indigo-100 rounded-[32px] group hover:bg-white hover:shadow-xl hover:shadow-indigo-50 transition-all">
                    <div class="flex items-center gap-5 mb-5">
                        <div class="w-12 h-12 bg-indigo-600 rounded-2xl text-white-force shadow-lg shadow-indigo-200 flex items-center justify-center group-hover:rotate-12 transition-transform">
                            <i class="fa-solid fa-clock-rotate-left text-lg text-white-force"></i>
                        </div>
                        <div>
                            <h4 class="text-slate-800 font-black text-sm uppercase tracking-tighter">Penjadwalan Absensi</h4>
                            <p class="text-[9px] text-slate-400 font-bold uppercase tracking-widest mt-0.5">Atur Batas Toleransi Masuk</p>
                        </div>
                    </div>
                    <a href="<?= base_url('admin/jadwal') ?>" class="flex items-center justify-center w-full py-4 bg-indigo-600 hover:bg-slate-900 text-white-force rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] transition-all shadow-lg active:scale-95">
                        KONFIGURASI JADWAL <i class="fa-solid fa-arrow-right-long ml-2 animate-pulse"></i>
                    </a>
                </div>

                <div class="p-6 bg-slate-50 rounded-[32px] border border-slate-100 flex items-start gap-5">
                    <div class="w-12 h-12 bg-white rounded-2xl text-slate-400 shadow-sm border border-slate-100 flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-circle-nodes"></i>
                    </div>
                    <div>
                        <h4 class="text-slate-800 font-black text-[11px] mb-1 uppercase tracking-tighter">Sinkronisasi Headless</h4>
                        <p class="text-[9px] text-slate-400 font-bold leading-loose uppercase tracking-widest">Seluruh identitas sekolah akan terintegrasi secara instan pada header laporan, kartu QR, dan meta-data sistem.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Konfigurasi dibawah adalah Skrip JavaScript untuk membuat pratinjau image (Preview) sebelum gambar Logo / Tanda Tangan disubmit -->
<script>
function previewLogo(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('logo-preview').src = e.target.result;
        }
        reader.readAsDataURL(input.files[0]);
    }
}

function previewTtd(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('ttd-preview').src = e.target.result;
            document.getElementById('ttd-preview').classList.remove('hidden');
            var emptyLabel = document.getElementById('ttd-preview-empty');
            if (emptyLabel) emptyLabel.classList.add('hidden');
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
<?= $this->endSection() ?>
