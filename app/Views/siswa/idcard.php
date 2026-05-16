<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ID CARD - <?= esc($siswa['nama_siswa']) ?></title>
    <!-- Use Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700;900&display=swap" rel="stylesheet">
    <!-- Pengaturan gaya CSS untuk tampilan ID Card -->
    <style>
        /* Konfigurasi dibawah adalah untuk reset styling dasar dan penggunaan font */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
            font-family: 'Roboto', sans-serif;
        }
        body {
            background-color: #f8fafc;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px;
            gap: 20px;
        }
        .card-container {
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
        }
        /* FRONT SIDE */
        .header {
            background-color: #0c4ea8;
            color: #fff;
            padding: 3mm 2mm;
            display: flex;
            align-items: center;
            border-bottom: 3px solid #002e77;
        }
        .watermark-logo {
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
        .header-text {
            flex: 1;
            text-align: center;
            line-height: 1.1;
        }
        .dinas {
            font-size: 6.5pt;
            letter-spacing: 0.5px;
            font-weight: 700;
        }
        .school {
            font-size: 10pt;
            font-weight: 900;
            margin: 1px 0;
            letter-spacing: 0.2px;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
        }
        .address {
            font-size: 4pt;
            opacity: 0.9;
            margin-top: 2px;
            line-height: 1.2;
        }
        
        .title {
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
        .title::after {
            content: "";
            display: block;
            width: 30mm;
            height: 1.5px;
            background-color: #0c4ea8;
            margin: 0 auto;
            margin-top: 1px;
        }
        
        .content {
            display: flex;
            padding: 0 4mm;
            gap: 3mm;
            position: relative;
            z-index: 10;
        }
        .photo-container {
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
        .photo-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .biodata {
            flex: 1;
            font-size: 5.5pt;
            line-height: 1.3;
            color: #1e293b;
            font-weight: 700;
            padding-top: 1px;
        }
        .biodata table {
            width: 100%;
            border-collapse: collapse;
        }
        .biodata td {
            vertical-align: top;
            padding-bottom: 2px;
        }
        .biodata td:first-child {
            width: 38%;
            font-weight: 700;
            color: #333;
        }
        .biodata td:nth-child(2) {
            width: 4%;
            text-align: center;
            color: #333;
        }
        .biodata td:nth-child(3) {
            color: #000;
        }
        
        .footer {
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
        
        .signature {
            position: absolute;
            bottom: 4.5mm;
            right: 2mm;
            text-align: center;
            font-size: 4.5pt;
            color: #000;
            width: 32mm;
            z-index: 10;
        }
        .signature-stamp {
            position: absolute;
            width: 18mm;
            height: 18mm;
            opacity: 0.6;
            left: -5mm;
            top: 2mm;
            transform: rotate(-15deg);
            z-index: -1;
        }
        .signature img {
            height: 8mm;
            margin: -2px 0;
            position: relative;
            z-index: 1;
        }
        .signature u {
            font-weight: 900;
            text-decoration-thickness: 1px;
        }
        
        /* Watermark / Back Design */
        .wave-bg {
            position: absolute;
            bottom: 0;
            right: 0;
            width: 100%;
            height: 60%;
            z-index: 0;
            opacity: 0.05;
            object-fit: cover;
        }
        
        .gradient-top {
            position: absolute;
            top: 15mm;
            left: 0;
            width: 100%;
            height: 25mm;
            background: linear-gradient(180deg, rgba(12,78,168,0.05) 0%, rgba(255,255,255,0) 100%);
            z-index: 0;
        }
        
        /* BACK SIDE */
        .back-side {
            background-color: #fff;
            padding: 0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .back-header {
            background-color: #0c4ea8;
            color: #fff;
            text-align: center;
            padding: 3mm 0;
            font-size: 9pt;
            font-weight: 900;
            letter-spacing: 1px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .back-content {
            padding: 3mm 5mm;
            font-size: 6pt;
            line-height: 1.5;
            flex: 1;
            position: relative;
            z-index: 10;
        }
        
        .qr-section {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            padding-bottom: 2mm;
        }
        
        .qr-container {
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
        
        .qr-container img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        
        .rules-list {
            padding-left: 3mm;
            margin-bottom: 2mm;
            color: #1e293b;
            font-weight: 700;
        }
        .rules-list li {
            margin-bottom: 0.5mm;
            text-align: justify;
        }
        
        /* Konfigurasi dibawah adalah aturan khusus saat halaman dicetak (nge-print) */
        @media print {
            body {
                background-color: transparent;
                padding: 0;
                display: block;
            }
            .card-container {
                box-shadow: none;
                border: 0.5px solid #ccc;
                margin-bottom: 5mm;
            }
            .no-print {
                display: none !important;
            }
            .page-break {
                page-break-after: always;
            }
        }
        
        .btn-print {
            padding: 12px 24px;
            background-color: #4f46e5;
            color: #fff;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 900;
            margin-bottom: 20px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.3);
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .btn-print:hover {
            background-color: #4338ca;
            transform: translateY(-2px);
            box-shadow: 0 15px 20px -3px rgba(79, 70, 229, 0.4);
        }
        
        .print-instructions {
            background: #fff;
            padding: 15px 25px;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            font-size: 13px;
            color: #475569;
            max-width: 600px;
            text-align: center;
            border: 1px solid #e2e8f0;
        }
    </style>
</head>
<body>

    <!-- Konfigurasi dibawah adalah untuk instruksi pencetakan yang tidak akan muncul di kertas hasil cetak -->
    <div class="print-instructions no-print">
        <strong>Panduan Cetak:</strong><br>
        1. Klik tombol "Cetak ID Card" di bawah.<br>
        2. Pada jendela Print, pastikan opsi <strong>"Background graphics" (Grafik Latar Belakang)</strong> dicentang.<br>
        3. Atur Margin ke "None" atau "Default" dan pastikan Scale 100%.<br>
        4. Ukuran kartu sudah disesuaikan dengan standar ID Card (86mm x 54mm).
    </div>

    <!-- Konfigurasi dibawah adalah untuk tombol pencetak ID Card -->
    <button onclick="window.print()" class="btn-print no-print">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" width="20" height="20"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
        Cetak ID Card
    </button>

    <!-- BAGIAN DEPAN ID CARD -->
    <!-- Konfigurasi dibawah adalah untuk kontainer utama sisi depan kartu -->
    <div class="card-container">
        <!-- Konfigurasi dibawah adalah untuk dekorasi efek gradasi di bagian atas -->
        <div class="gradient-top"></div>
        
        <!-- Konfigurasi dibawah adalah untuk animasi/desain gelombang latar belakang (SVG) -->
        <svg class="wave-bg" viewBox="0 0 800 500" preserveAspectRatio="none">
            <path d="M0,100 Q200,200 400,100 T800,100 L800,500 L0,500 Z" fill="#0c4ea8" />
            <path d="M0,150 Q200,250 400,150 T800,150 L800,500 L0,500 Z" fill="#0c4ea8" opacity="0.5"/>
        </svg>

        <!-- Konfigurasi dibawah adalah untuk menampilkan logo sekolah sebagai watermark transparan -->
        <img src="<?= isset($sekolah['LOGO_APLIKASI']) && !empty($sekolah['LOGO_APLIKASI']) ? base_url('assets/img/logo/' . $sekolah['LOGO_APLIKASI']) : 'https://upload.wikimedia.org/wikipedia/commons/9/9c/Logo_Tut_Wuri_Handayani.png' ?>" alt="" class="watermark-logo" onerror="this.onerror=null;this.src='https://upload.wikimedia.org/wikipedia/commons/9/9c/Logo_Tut_Wuri_Handayani.png';">

        <!-- Konfigurasi dibawah adalah untuk teks header kartu (Dinas, Sekolah, Alamat) -->
        <div class="header">
            <div class="header-text">
                <div class="dinas"><?= esc(strtoupper($sekolah['DINAS_TERKAIT'] ?? 'DINAS PENDIDIKAN PROVINSI/KABUPATEN')) ?></div>
                <div class="school"><?= esc(strtoupper($sekolah['NAMA_SEKOLAH'] ?? 'NAMA JENJANG SEKOLAH')) ?></div>
                <div class="address text-[3pt]"><?= esc($sekolah['ALAMAT_SEKOLAH'] ?? 'Alamat Sekolah / Instansi') ?></div>
            </div>
        </div>
        
        <!-- Konfigurasi dibawah adalah untuk teks judul KARTU PELAJAR -->
        <div class="title z-10 relative">KARTU PELAJAR</div>
        
        <!-- Konfigurasi dibawah adalah untuk tata letak konten utama -->
        <div class="content z-10 relative">
            <!-- Konfigurasi dibawah adalah untuk membingkai dan menampilkan foto siswa -->
            <div class="photo-container">
                <img src="<?= !empty($siswa['foto']) ? base_url('uploads/foto/' . $siswa['foto']) : 'https://ui-avatars.com/api/?name=' . urlencode($siswa['nama_siswa']) . '&background=0c4ea8&color=fff&bold=true' ?>" alt="Foto Siswa">
            </div>
            
            <!-- Konfigurasi dibawah adalah untuk tabel biodata siswa -->
            <div class="biodata">
                <table>
                    <tr>
                        <td>NISN/NIS</td>
                        <td>:</td>
                        <td><?= esc($siswa['nis']) ?></td>
                    </tr>
                    <tr>
                        <td>Nama</td>
                        <td>:</td>
                        <td><?= esc($siswa['nama_siswa']) ?></td>
                    </tr>
                    <tr>
                        <td>Kelas</td>
                        <td>:</td>
                        <td><?= esc($siswa['nama_kelas'] ?? '-') ?></td>
                    </tr>
                    <tr>
                        <td>Jenis Kelamin</td>
                        <td>:</td>
                        <td><?= ($siswa['jk'] == '1') ? 'Laki-Laki' : 'Perempuan' ?></td>
                    </tr>
                    <tr>
                        <td>Kontak/Alamat</td>
                        <td>:</td>
                        <td style="line-height:1.2; font-size: 5.5pt;"><?= esc($siswa['no_wa_ortu'] ?? 'Bekasi') ?></td>
                    </tr>
                </table>
            </div>
        </div>
        
        <!-- Konfigurasi dibawah adalah untuk letak tanda tangan Kepala Sekolah -->
        <div class="signature z-10 relative">
            <div style="font-size: 4pt; margin-bottom: 2px;">Terbitan <?= date('d M Y') ?></div>
            <div style="font-size: 4.5pt;">Kepala Sekolah,</div>
            <!-- Konfigurasi dibawah adalah untuk gambar file tanda tangan -->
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

    <!-- BAGIAN BELAKANG ID CARD -->
    <!-- Konfigurasi dibawah adalah untuk kontainer sisi belakang kartu yang otomatis pindah halaman saat di print -->
    <div class="card-container back-side page-break">
        <!-- Konfigurasi dibawah adalah untuk header sisi belakang (KARTU ABSENSI DIGITAL) -->
        <div class="back-header">
            KARTU ABSENSI DIGITAL
        </div>
        <!-- Konfigurasi dibawah adalah untuk area QR Code yang akan di-scan oleh sistem presensi -->
        <div class="qr-section" style="flex: 1; display: flex; flex-direction: column; justify-content: center; align-items: center; padding: 2mm;">
            <div class="qr-container" style="width: 32mm; height: 32mm; margin-bottom: 3px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                <!-- Konfigurasi dibawah adalah untuk menampilkan gambar QR Code milik siswa -->
                <img src="<?= base_url('uploads/qr/' . $siswa['qr_code'] . '.jpg') ?>" alt="QR Code" onerror="this.src='https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=<?= urlencode($siswa['qr_code'] ?? $siswa['nis']) ?>'">
            </div>
            <div style="font-size: 7pt; margin-top: 1px; font-weight: 900; color: #0c4ea8; letter-spacing: 0.5px; text-align: center;">KODE PENGGUNA</div>
            <div style="font-size: 4.5pt; margin-top: 1px; color: #1e293b; text-align: center; max-width: 90%; font-weight: 700; line-height: 1.2;">Harap tempelkan kode QR ini pada mesin scanner saat datang dan pulang.</div>
        </div>
        <div style="height: 3mm; background-color: #0c4ea8; width: 100%;"></div>
    </div>

</body>
</html>
