<?= $this->extend('layout/base') ?>

<?= $this->section('content') ?>

<div class="space-y-8">
    <!-- Konfigurasi dibawah adalah blok header halaman Galeri ID Card / Kode QR (Indigo Gradient style) -->
    <div class="bg-indigo-600 rounded-3xl p-8 text-white shadow-xl shadow-indigo-900/20 relative overflow-hidden no-print transition-all hover:shadow-indigo-500/10">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h2 class="text-3xl font-black tracking-tighter mb-2 uppercase">ID CARD SISWA (DIGITAL)</h2>
                <p class="text-indigo-100 text-sm font-medium opacity-80 uppercase tracking-widest">Katalog Kode QR untuk Akses Absensi Mandiri</p>
            </div>
            <div class="flex gap-2">
                <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center text-white-force border border-white/30 shadow-lg">
                    <i class="fa-solid fa-address-card text-xl text-white-force"></i>
                </div>
            </div>
        </div>
        <i class="fa-solid fa-qrcode absolute -right-4 -bottom-4 text-9xl text-white/10 opacity-20 rotate-12"></i>
    </div>

    <!-- Konfigurasi dibawah adalah kontainer form filter untuk Memilih Kelas dan Tombol Aksi (Cetak/Download) -->
    <!-- Filter Card Section -->
    <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 p-8 no-print transition-all">
        <form action="<?= base_url('admin/qr-siswa') ?>" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-6 items-end">
            
            <div class="md:col-span-5 space-y-2">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Pilih Kelas</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                        <i class="fa-solid fa-layer-group text-indigo-500"></i>
                    </div>
                    <select name="kelas_id" onchange="this.form.submit()" class="w-full bg-slate-50 border border-slate-200 rounded-2xl pl-12 pr-5 py-3.5 text-slate-700 font-bold focus:outline-none focus:border-indigo-500 transition-all text-sm appearance-none" required>
                        <option value="">-- DAFTAR KELAS --</option>
                        <?php foreach($kelas as $k): ?>
                            <option value="<?= $k['id'] ?>" <?= ($kelas_id == $k['id']) ? 'selected' : '' ?>><?= $k['nama_kelas'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="md:col-span-7 flex flex-wrap gap-3">
                <button type="button" onclick="window.print()" class="flex-1 py-4 bg-slate-800 hover:bg-slate-900 text-white-force rounded-2xl shadow-xl shadow-slate-100 transition-all text-[10px] font-black uppercase tracking-[0.2em] flex items-center justify-center gap-2 active:scale-95">
                    <i class="fa-solid fa-print"></i> CETAK GALERI
                </button>
                
                <?php if($kelas_id): ?>
                <a href="<?= base_url('admin/qr-siswa/download-zip?kelas_id='.$kelas_id) ?>" class="flex-1 py-4 bg-indigo-600 hover:bg-indigo-700 text-white-force rounded-2xl shadow-xl shadow-indigo-100 transition-all text-[10px] font-black uppercase tracking-[0.2em] flex items-center justify-center gap-2 active:scale-95">
                    <i class="fa-solid fa-file-zipper"></i> DOWNLOAD ZIP
                </a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <?php if($kelas_id && !empty($siswa)): ?>
    <!-- Printable Grid Container -->
    <div class="idcard-wrapper printable">
        <?php foreach($siswa as $s): ?>
        
        <!-- Konfigurasi dibawah adalah Struktur Desain Kartu Bagian Depan (Biodata, Foto, Tanda Tangan) -->
        <!-- FRONT SIDE -->
        <div class="card-container">
            <div class="gradient-top"></div>
            <svg class="wave-bg" viewBox="0 0 800 500" preserveAspectRatio="none">
                <path d="M0,100 Q200,200 400,100 T800,100 L800,500 L0,500 Z" fill="#0c4ea8" />
                <path d="M0,150 Q200,250 400,150 T800,150 L800,500 L0,500 Z" fill="#0c4ea8" opacity="0.5"/>
            </svg>

            <img src="<?= isset($sekolah['LOGO_APLIKASI']) && !empty($sekolah['LOGO_APLIKASI']) ? base_url('assets/img/logo/' . $sekolah['LOGO_APLIKASI']) : 'https://upload.wikimedia.org/wikipedia/commons/9/9c/Logo_Tut_Wuri_Handayani.png' ?>" alt="" class="watermark-logo" onerror="this.onerror=null;this.src='https://upload.wikimedia.org/wikipedia/commons/9/9c/Logo_Tut_Wuri_Handayani.png';">

            <div class="header">
                <div class="header-text">
                    <div class="dinas"><?= esc(strtoupper($sekolah['DINAS_TERKAIT'] ?? 'DINAS PENDIDIKAN PROVINSI/KABUPATEN')) ?></div>
                    <div class="school"><?= esc(strtoupper($sekolah['NAMA_SEKOLAH'] ?? 'NAMA JENJANG SEKOLAH')) ?></div>
                    <div class="address text-[3pt]"><?= esc($sekolah['ALAMAT_SEKOLAH'] ?? 'Alamat Sekolah / Instansi') ?></div>
                </div>
            </div>
            
            <div class="title z-10 relative">KARTU PELAJAR</div>
            
            <div class="content z-10 relative">
                <div class="photo-container">
                    <img src="<?= !empty($s['foto']) ? base_url('uploads/foto/' . $s['foto']) : 'https://ui-avatars.com/api/?name=' . urlencode($s['nama_siswa']) . '&background=0c4ea8&color=fff&bold=true' ?>" alt="Foto Siswa">
                </div>
                
                <div class="biodata">
                    <table>
                        <tr>
                            <td>NISN/NIS</td>
                            <td>:</td>
                            <td><?= esc($s['nis']) ?></td>
                        </tr>
                        <tr>
                            <td>Nama</td>
                            <td>:</td>
                            <td><?= esc($s['nama_siswa']) ?></td>
                        </tr>
                        <tr>
                            <td>Kelas</td>
                            <td>:</td>
                            <td><?= esc($s['nama_kelas'] ?? '-') ?></td>
                        </tr>
                        <tr>
                            <td>Jenis Kelamin</td>
                            <td>:</td>
                            <td><?= ($s['jk'] == '1') ? 'Laki-Laki' : 'Perempuan' ?></td>
                        </tr>
                        <tr>
                            <td>Kontak/Alamat</td>
                            <td>:</td>
                            <td style="line-height:1.2; font-size: 5.5pt;"><?= esc($s['no_wa_ortu'] ?? 'Bekasi') ?></td>
                        </tr>
                    </table>
                </div>
            </div>
            
            <div class="signature z-10 relative">
                <div style="font-size: 4pt; margin-bottom: 2px;">Terbitan <?= date('d M Y') ?></div>
                <div style="font-size: 4.5pt;">Kepala Sekolah,</div>
                <div style="position: relative; height: 12mm; display: flex; justify-content: center; align-items: center; margin: 1px 0;">
                    <?php if(isset($sekolah['TANDA_TANGAN']) && !empty($sekolah['TANDA_TANGAN'])): ?>
                        <img src="<?= base_url('assets/img/ttd/' . $sekolah['TANDA_TANGAN']) ?>" alt="" style="max-height: 100%; max-width: 100%; opacity: 0.9;" onerror="this.onerror=null;this.style.display='none';">
                    <?php else: ?>
                        <img src="https://upload.wikimedia.org/wikipedia/commons/f/fa/Signature_of_John_Hancock.svg" alt="" style="max-height: 100%; max-width: 100%; opacity: 0.8;">
                    <?php endif; ?>
                </div>
                <div><u><b style="font-size: 4.5pt;"><?= esc($sekolah['KEPALA_SEKOLAH'] ?? 'Nama Kepala Sekolah') ?></b></u></div>
                <div style="margin-top: 1px; font-size: 4pt;">NIP. <?= esc($sekolah['NIP_KEPALA_SEKOLAH'] ?? '-') ?></div>
            </div>
            
            <div class="footer">
                Berlaku Selama Menjadi Siswa
            </div>
        </div>

        <!-- Konfigurasi dibawah adalah Struktur Desain Kartu Bagian Belakang yang memuat Gambar Barcode QR -->
        <!-- BACK SIDE -->
        <div class="card-container back-side">
            <div class="back-header">
                KARTU ABSENSI DIGITAL
            </div>
            <div class="qr-section" style="flex: 1; display: flex; flex-direction: column; justify-content: center; align-items: center; padding: 2mm;">
                <div class="qr-container" style="width: 32mm; height: 32mm; margin-bottom: 3px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                    <img src="<?= base_url('uploads/qr/' . $s['qr_code'] . '.jpg') ?>" alt="QR Code" onerror="this.src='https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=<?= urlencode($s['qr_code'] ?? $s['nis']) ?>'">
                </div>
                <div style="font-size: 7pt; margin-top: 1px; font-weight: 900; color: #0c4ea8; letter-spacing: 0.5px; text-align: center;">KODE PENGGUNA</div>
                <div style="font-size: 4.5pt; margin-top: 1px; color: #1e293b; text-align: center; max-width: 90%; font-weight: 700; line-height: 1.2;">Harap tempelkan kode QR ini pada mesin scanner saat datang dan pulang.</div>
            </div>
            <div style="height: 3mm; background-color: #0c4ea8; width: 100%;"></div>
        </div>
        
        <?php endforeach; ?>
    </div>
    <?php elseif($kelas_id): ?>
    <div class="bg-white rounded-[40px] p-20 shadow-xl shadow-slate-200/50 border border-slate-100 text-center">
        <div class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-rose-50 text-rose-500 mb-6 border-4 border-white shadow-xl">
            <i class="fa-solid fa-users-slash text-3xl"></i>
        </div>
        <p class="text-slate-400 font-black text-xs uppercase tracking-widest italic">Tidak ada data siswa ditemukan di kelas ini.</p>
    </div>
    <?php else: ?>
    <!-- Initial Empty State -->
    <div class="bg-white rounded-[40px] p-20 shadow-xl shadow-slate-200/50 border border-slate-100 text-center transition-all hover:scale-[1.01]">
        <div class="inline-flex items-center justify-center w-32 h-32 rounded-full bg-indigo-50 text-indigo-500 mb-8 border-4 border-white shadow-xl">
            <i class="fa-solid fa-address-card text-4xl animate-bounce"></i>
        </div>
        <h3 class="text-2xl font-black text-slate-800 mb-4 uppercase tracking-tighter">Galeri Kartu QR</h3>
        <p class="text-slate-400 max-w-sm mx-auto text-xs font-bold uppercase tracking-widest leading-loose">
            Pilih <span class="text-indigo-600">ruang kelas</span> pada menu di atas untuk menampilkan seluruh katalog kartu QR siswa yang siap digunakan.
        </p>
    </div>
    <?php endif; ?>
</div>

<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700;900&display=swap" rel="stylesheet">
<!-- Konfigurasi dibawah adalah CSS Custom layout ID Card agar ukuran sangat presisi standar internasional (86mm x 54mm) -->
<style>
    .idcard-wrapper * {
        box-sizing: border-box;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
        font-family: 'Roboto', sans-serif;
    }
    .idcard-wrapper {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        justify-content: center;
        background: #f8fafc;
        padding: 20px;
        border-radius: 24px;
    }
    .idcard-wrapper .card-container {
        width: 86mm;
        height: 54mm;
        background-color: #fff;
        border-radius: 4mm;
        overflow: hidden;
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        position: relative;
        display: flex;
        flex-direction: column;
        border: 1px solid #e2e8f0;
        flex-shrink: 0;
    }
    .idcard-wrapper .header {
        background-color: #0c4ea8;
        color: #fff;
        padding: 3mm 2mm;
        display: flex;
        align-items: center;
        border-bottom: 3px solid #002e77;
    }
    .idcard-wrapper .watermark-logo {
        position: absolute;
        top: 55%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 38mm;
        height: 38mm;
        object-fit: contain;
        opacity: 0.15;
        z-index: 1;
    }
    .idcard-wrapper .header-text {
        flex: 1;
        text-align: center;
        line-height: 1.1;
    }
    .idcard-wrapper .dinas {
        font-size: 6.5pt;
        letter-spacing: 0.5px;
        font-weight: 700;
    }
    .idcard-wrapper .school {
        font-size: 10pt;
        font-weight: 900;
        margin: 1px 0;
        letter-spacing: 0.2px;
        text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
    }
    .idcard-wrapper .address {
        font-size: 4pt;
        opacity: 0.9;
        margin-top: 2px;
        line-height: 1.2;
    }
    
    .idcard-wrapper .title {
        text-align: center;
        font-weight: 900;
        font-size: 8pt;
        margin-top: 2.5mm;
        margin-bottom: 1.5mm;
        color: #0c4ea8;
        letter-spacing: 1px;
        position: relative;
        z-index: 10;
    }
    .idcard-wrapper .title::after {
        content: "";
        display: block;
        width: 30mm;
        height: 1.5px;
        background-color: #0c4ea8;
        margin: 0 auto;
        margin-top: 1px;
    }
    
    .idcard-wrapper .content {
        display: flex;
        padding: 0 4mm;
        gap: 3mm;
        position: relative;
        z-index: 10;
    }
    .idcard-wrapper .photo-container {
        width: 18mm;
        height: 24mm;
        background-color: #eee;
        border: 2px solid #fff;
        box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        flex-shrink: 0;
        border-radius: 1mm;
        overflow: hidden;
        position: relative;
    }
    .idcard-wrapper .photo-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .idcard-wrapper .biodata {
        flex: 1;
        font-size: 5.5pt;
        line-height: 1.3;
        color: #1e293b;
        font-weight: 700;
        padding-top: 1px;
        text-align: left;
    }
    .idcard-wrapper .biodata table {
        width: 100%;
        border-collapse: collapse;
    }
    .idcard-wrapper .biodata td {
        vertical-align: top;
        padding-bottom: 2px;
    }
    .idcard-wrapper .biodata td:first-child {
        width: 38%;
        font-weight: 700;
        color: #333;
    }
    .idcard-wrapper .biodata td:nth-child(2) {
        width: 4%;
        text-align: center;
        color: #333;
    }
    .idcard-wrapper .biodata td:nth-child(3) {
        color: #000;
    }
    
    .idcard-wrapper .footer {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 4.5mm;
        background-color: #0c4ea8;
        color: #fff;
        font-size: 5pt;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        letter-spacing: 0.5px;
    }
    
    .idcard-wrapper .signature {
        position: absolute;
        bottom: 4.5mm;
        right: 2mm;
        text-align: center;
        font-size: 4.5pt;
        color: #000;
        width: 32mm;
        z-index: 10;
    }
    
    .idcard-wrapper .wave-bg {
        position: absolute;
        bottom: 0;
        right: 0;
        width: 100%;
        height: 60%;
        z-index: 0;
        opacity: 0.05;
        object-fit: cover;
    }
    
    .idcard-wrapper .gradient-top {
        position: absolute;
        top: 15mm;
        left: 0;
        width: 100%;
        height: 25mm;
        background: linear-gradient(180deg, rgba(12,78,168,0.05) 0%, rgba(255,255,255,0) 100%);
        z-index: 0;
    }
    
    .idcard-wrapper .back-side {
        background-color: #fff;
        padding: 0;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .idcard-wrapper .back-header {
        background-color: #0c4ea8;
        color: #fff;
        text-align: center;
        padding: 3mm 0;
        font-size: 9pt;
        font-weight: 900;
        letter-spacing: 1px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .idcard-wrapper .back-content {
        padding: 3mm 5mm;
        font-size: 6pt;
        line-height: 1.5;
        flex: 1;
        position: relative;
        z-index: 10;
        text-align: left;
    }
    .idcard-wrapper .qr-section {
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
        padding-bottom: 2mm;
    }
    .idcard-wrapper .qr-container {
        width: 20mm;
        height: 20mm;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #fff;
        padding: 1mm;
        border-radius: 2mm;
        border: 1px solid #ccc;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .idcard-wrapper .qr-container img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }
    .idcard-wrapper .rules-list {
        padding-left: 3mm;
        margin-bottom: 2mm;
        color: #1e293b;
        font-weight: 700;
        margin-top: 0;
    }
    .idcard-wrapper .rules-list li {
        margin-bottom: 0.5mm;
        text-align: justify;
    }

@media print {
    @page { size: A4 portrait; margin: 1cm; }
    body { background: white !important; margin: 0; padding: 0; }
    aside, header, form, nav, .bg-indigo-600, #sidebar, .header-nav, .no-print { display: none !important; }
    main { padding: 0 !important; margin: 0 !important; width: 100% !important; background: white; }
    
    .idcard-wrapper {
        display: flex !important;
        flex-wrap: wrap !important;
        gap: 5mm !important;
        justify-content: flex-start !important;
        visibility: visible !important;
        background: white !important;
        padding: 0 !important;
    }
    
    .idcard-wrapper .card-container {
        box-shadow: none !important;
        border: 0.5px solid #ccc !important;
        page-break-inside: avoid !important;
        margin-bottom: 0 !important;
    }
    
    img { print-color-adjust: exact; -webkit-print-color-adjust: exact; }
}
</style>

<?= $this->endSection() ?>
