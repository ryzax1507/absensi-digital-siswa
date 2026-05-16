<?= $this->extend('layout/base') ?>

<?= $this->section('content') ?>

<div class="space-y-6">
    <!-- Konfigurasi dibawah adalah blok header halaman Form Edit Siswa -->
    <div class="bg-indigo-600 rounded-3xl p-8 text-white shadow-xl shadow-indigo-900/20 relative overflow-hidden no-print">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h2 class="text-3xl font-black tracking-tighter mb-2 uppercase">EDIT DATA SISWA</h2>
                <p class="text-indigo-100 text-sm font-medium opacity-80 uppercase tracking-widest">Pembaruan Informasi Profil Siswa Terdaftar</p>
            </div>
            
            <a href="<?= base_url('admin/siswa') ?>" class="bg-white/20 hover:bg-white/30 backdrop-blur-md text-white-force px-6 py-3 rounded-2xl text-xs font-black uppercase tracking-widest transition-all flex items-center gap-2">
                <i class="fa-solid fa-arrow-left text-white-force"></i> <span class="text-white-force">Kembali ke Daftar</span>
            </a>
        </div>
        <i class="fa-solid fa-user-pen absolute -right-4 -bottom-4 text-9xl text-white/10"></i>
    </div>

    <!-- Konfigurasi dibawah adalah kontainer Card untuk Form Pembaruan Data Siswa -->
    <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden mb-8">
        <div class="p-8 border-b border-slate-50 bg-slate-50/50">
            <h3 class="text-sm font-black text-slate-800 uppercase tracking-widest flex items-center">
                <i class="fa-solid fa-user-edit mr-2 text-indigo-600"></i> Form Pembaruan Data
            </h3>
        </div>
        
        <div class="p-8">
            <!-- Konfigurasi dibawah adalah deklarasi form edit dengan method POST enctype file menuju controller Siswa update -->
            <form action="<?= base_url('admin/siswa/update/' . $siswa['id']) ?>" method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                    <!-- NIS -->
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">NIS / NISN</label>
                        <input type="text" name="nis" value="<?= $siswa['nis'] ?>" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-4 text-slate-700 font-bold focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all" required>
                    </div>
                    
                    <!-- Nama Siswa -->
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Nama Lengkap Siswa</label>
                        <input type="text" name="nama_siswa" value="<?= $siswa['nama_siswa'] ?>" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-4 text-slate-700 font-bold focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all" required>
                    </div>

                    <!-- Kelas -->
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Pilih Kelas</label>
                        <select name="kelas_id" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-4 text-slate-700 font-bold focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all appearance-none" required>
                            <option value="">-- Pilih Kelas --</option>
                            <?php foreach($kelas as $k): ?>
                                <option value="<?= $k['id'] ?>" <?= ($k['id'] == $siswa['kelas_id']) ? 'selected' : '' ?>><?= $k['nama_kelas'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Jenis Kelamin -->
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Jenis Kelamin</label>
                        <div class="flex gap-4">
                            <label class="flex items-center gap-3 cursor-pointer p-4 border border-slate-200 rounded-2xl bg-slate-50 flex-1 transition-all hover:border-indigo-400 group has-[:checked]:bg-indigo-50 has-[:checked]:border-indigo-500">
                                <input type="radio" name="jk" value="1" <?= ($siswa['jk'] == '1') ? 'checked' : '' ?> class="w-5 h-5 text-indigo-600 bg-white border-slate-300 focus:ring-indigo-500" required>
                                <span class="text-slate-600 font-bold text-xs uppercase tracking-widest group-has-[:checked]:text-indigo-700">Laki-laki</span>
                            </label>
                            <label class="flex items-center gap-3 cursor-pointer p-4 border border-slate-200 rounded-2xl bg-slate-50 flex-1 transition-all hover:border-indigo-400 group has-[:checked]:bg-indigo-50 has-[:checked]:border-indigo-500">
                                <input type="radio" name="jk" value="2" <?= ($siswa['jk'] == '2') ? 'checked' : '' ?> class="w-5 h-5 text-indigo-600 bg-white border-slate-300 focus:ring-indigo-500" required>
                                <span class="text-slate-600 font-bold text-xs uppercase tracking-widest group-has-[:checked]:text-indigo-700">Perempuan</span>
                            </label>
                        </div>
                    </div>

                    <!-- No WA Ortu -->
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">No WA Orang Tua</label>
                        <input type="text" name="no_wa_ortu" value="<?= $siswa['no_wa_ortu'] ?>" placeholder="08xxxxxxxx..." class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-4 text-slate-700 font-bold focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                    </div>
                    
                    <!-- Skorsing -->
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Skorsing Sampai Tanggal</label>
                        <input type="date" name="skorsing_until" value="<?= $siswa['skorsing_until'] ?>" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-5 py-4 text-slate-700 font-bold focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all">
                        <input type="hidden" name="status" value="aktif">
                        <p class="text-[9px] text-slate-400 font-bold uppercase mt-1 italic ml-1">Kosongkan jika siswa tidak diskors</p>
                    </div>

                    <!-- Foto Siswa -->
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Foto Siswa</label>
                        <div class="flex items-center gap-6 p-4 border border-slate-200 rounded-2xl bg-slate-50">
                            <div class="w-16 h-16 rounded-2xl overflow-hidden border-4 border-white shadow-md bg-white flex-shrink-0 relative flex items-center justify-center">
                                <?php if(!empty($siswa['foto'])): ?>
                                    <img id="foto-preview" src="<?= base_url('uploads/foto/'.$siswa['foto']) ?>" class="w-full h-full object-cover">
                                    <i id="foto-icon" class="fa-solid fa-camera text-2xl text-slate-300 hidden"></i>
                                <?php else: ?>
                                    <img id="foto-preview" src="" class="w-full h-full object-cover hidden">
                                    <i id="foto-icon" class="fa-solid fa-camera text-2xl text-slate-300"></i>
                                <?php endif; ?>
                            </div>
                            <div class="flex-1">
                                <input type="file" id="foto-input" accept="image/*" class="text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-[10px] file:font-black file:uppercase file:tracking-widest file:bg-indigo-600 file:text-white hover:file:bg-slate-900 transition-all">
                                <p class="text-[9px] text-slate-400 font-bold uppercase mt-2 italic">Format: JPG/PNG, Rekomendasi 1:1</p>
                            </div>
                        </div>
                        <input type="hidden" name="cropped_image" id="cropped_image">
                    </div>
                    
                    <!-- QR & RFID Info -->
                    <div class="space-y-4">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Registrasi QR & RFID Card</label>
                        <div class="flex items-center gap-4 p-4 rounded-2xl bg-indigo-50/50 border border-indigo-100">
                            <div class="w-16 h-16 bg-white p-1 rounded-xl shadow-sm">
                                <img src="<?= base_url('uploads/qr/'.$siswa['rfid'].'.jpg') ?>" class="w-full h-full object-contain" alt="QR">
                            </div>
                            <div>
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest leading-none mb-1">RFID CODE</p>
                                <p class="text-xs font-black text-indigo-700 font-mono tracking-widest"><?= $siswa['rfid'] ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-12 flex items-center justify-end gap-4 border-t border-slate-50 pt-8">
                    <a href="<?= base_url('admin/siswa') ?>" class="px-8 py-4 bg-slate-400 text-white-force rounded-2xl transition-all text-[10px] font-black uppercase tracking-widest shadow-lg shadow-slate-100 active:scale-95 flex items-center justify-center">
                        <span class="text-white-force">Batal</span>
                    </a>
                    <button type="submit" class="px-8 py-4 bg-indigo-600 hover:bg-slate-900 text-white rounded-2xl shadow-xl shadow-indigo-200 transition-all text-[10px] font-black uppercase tracking-widest flex items-center gap-2 active:scale-95">
                        <i class="fa-solid fa-save text-sm"></i> Perbarui Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Konfigurasi dibawah adalah Pop-up Modal untuk melakukan Cropping (Pemotongan) Foto Profil yang akan diubah -->
<div id="cropper-modal" class="fixed inset-0 z-[100] hidden items-center justify-center bg-slate-900/95 backdrop-blur-md p-4">
    <div class="bg-white rounded-[40px] border border-white/20 w-full max-w-2xl overflow-hidden shadow-2xl scale-95 transition-all duration-300">
        <div class="p-6 border-b border-slate-50 flex justify-between items-center bg-slate-50/50">
            <h3 class="text-slate-800 font-black text-sm uppercase tracking-widest flex items-center gap-2">
                <i class="fa-solid fa-crop-simple text-indigo-600"></i> Sesuaikan Foto Profil
            </h3>
            <button type="button" onclick="closeCropper()" class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 hover:bg-rose-500 hover:text-white transition-all"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="p-6 bg-slate-100/50 flex justify-center items-center" style="max-height: 60vh;">
            <img id="image-to-crop" src="" class="max-w-full block" alt="Image to crop">
        </div>
        <div class="p-6 border-t border-slate-50 flex justify-end gap-4 bg-slate-50/50">
            <button type="button" onclick="closeCropper()" class="px-8 py-3.5 bg-slate-200 hover:bg-slate-300 rounded-2xl text-slate-600 text-[10px] font-black uppercase tracking-widest transition-all">Kembali</button>
            <button type="button" id="btn-crop-save" class="px-8 py-3.5 bg-indigo-600 hover:bg-slate-900 rounded-2xl text-white text-[10px] font-black uppercase tracking-widest shadow-xl shadow-indigo-100 transition-all flex items-center gap-2">
                <i class="fa-solid fa-check"></i> Gunakan Foto Ini
            </button>
        </div>
    </div>
</div>

<!-- Konfigurasi dibawah adalah library pendukung eksternal Cropper.js untuk mengedit rasio potrait passphoto -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>

<script>
    let cropper;
    const fotoInput = document.getElementById('foto-input');
    const cropperModal = document.getElementById('cropper-modal');
    const imageToCrop = document.getElementById('image-to-crop');
    const btnCropSave = document.getElementById('btn-crop-save');
    const fotoPreview = document.getElementById('foto-preview');
    const fotoIcon = document.getElementById('foto-icon');
    const croppedImageInput = document.getElementById('cropped_image');

    fotoInput.addEventListener('change', function(e) {
        if(e.target.files && e.target.files[0]) {
            const reader = new FileReader();
            reader.onload = function(event) {
                imageToCrop.src = event.target.result;
                cropperModal.classList.remove('hidden');
                cropperModal.classList.add('flex');
                setTimeout(() => cropperModal.firstElementChild.classList.remove('scale-95'), 10);
                
                if(cropper) { cropper.destroy(); }
                
                cropper = new Cropper(imageToCrop, {
                    aspectRatio: 1,
                    viewMode: 1,
                    autoCropArea: 1,
                    center: true,
                    responsive: true,
                });
            }
            reader.readAsDataURL(e.target.files[0]);
        }
    });

    function closeCropper() {
        cropperModal.firstElementChild.classList.add('scale-95');
        setTimeout(() => {
            cropperModal.classList.add('hidden');
            cropperModal.classList.remove('flex');
        }, 300);
        fotoInput.value = ''; 
        if(cropper) { cropper.destroy(); cropper = null; }
    }

    btnCropSave.addEventListener('click', function() {
        if(!cropper) return;
        const canvas = cropper.getCroppedCanvas({ width: 400, height: 400 });
        const base64Img = canvas.toDataURL('image/jpeg', 0.85);
        croppedImageInput.value = base64Img;
        fotoPreview.src = base64Img;
        fotoPreview.classList.remove('hidden');
        fotoIcon.classList.add('hidden');
        closeCropper();
    });
</script>

<?= $this->endSection() ?>
