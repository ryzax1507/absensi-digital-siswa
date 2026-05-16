<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scanner Absensi Siswa - SMKN 4 TAKALAR</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/html5-qrcode"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- FontAwesome for generic icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-[#00bbff] min-h-screen p-4 flex flex-col justify-center items-center">

<div class="w-full max-w-[1100px] flex flex-col gap-6">
    <!-- Main Card -->
    <div class="bg-white rounded-[20px] shadow-[0_15px_35px_rgba(0,0,0,0.25)] w-full overflow-hidden flex flex-col">
        
        <!-- Konfigurasi dibawah adalah blok Header Halaman Scanner yang memuat Logo, Nama Sekolah, dan Navigasi Acction -->
        <!-- Modern Header -->
        <div class="flex flex-col lg:flex-row justify-between items-center bg-gray-50 p-6 border-b border-gray-200">
            <!-- Logo & Title -->
            <div class="flex flex-col items-center lg:items-start text-center lg:text-left mb-4 lg:mb-0">
                <img src="<?= get_logo_url() ?>" alt="Logo" class="h-16 object-contain mb-2" onerror="this.src='https://ui-avatars.com/api/?name=S+4&background=0284c7&color=fff&rounded=true'">
                <h3 class="m-0 font-extrabold text-slate-800 text-xl uppercase tracking-tighter"><?= get_setting('NAMA_SEKOLAH', 'SMKN 4 TAKALAR') ?></h3>
                <span class="font-bold text-blue-500 text-lg">E-Absensi Digital</span>
            </div>

            <!-- Clock Core -->
            <div class="flex flex-col items-center text-center mb-4 lg:mb-0">
                <small class="uppercase font-bold text-slate-400 tracking-widest text-xs mb-1">
                    Sistem Absensi Digital
                </small>
                <h1 id="clock" class="m-0 font-extrabold text-blue-500 leading-none" style="font-size: 3.5rem;">
                    00:00:00
                </h1>
                <div class="text-slate-500 font-bold mt-1"><?= date('d F Y') ?></div>
            </div>

            <!-- Nav Actions -->
            <div class="flex flex-col items-center justify-center">
                <div class="flex flex-wrap justify-center gap-3 mb-2">
                    <a href="<?= base_url('/admin/dashboard') ?>" class="px-4 py-2 bg-slate-500 hover:bg-slate-600 text-white font-bold rounded-lg shadow-sm text-sm transition-colors flex items-center">
                        <i class="fa-solid fa-gauge-high mr-2"></i> Dashboard
                    </a>
                    <?php if(session()->get('role')): ?>
                        <a href="<?= base_url('/auth/logout') ?>" class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white font-bold rounded-lg shadow-sm text-sm transition-colors flex items-center">
                            <i class="fa-solid fa-right-from-bracket mr-2"></i> Logout
                        </a>
                    <?php else: ?>
                        <a href="<?= base_url('/auth') ?>" class="px-4 py-2 bg-indigo-500 hover:bg-indigo-600 text-white font-bold rounded-lg shadow-sm text-sm transition-colors flex items-center">
                            <i class="fa-solid fa-user-shield mr-2"></i> Petugas
                        </a>
                    <?php endif; ?>
                </div>
                <div class="mt-2 text-center w-full">
                    <div class="inline-flex w-full items-center justify-center px-4 py-2.5 bg-emerald-500 text-white shadow rounded-full font-bold">
                        <i class="fa-solid fa-robot mr-2"></i> Mode: Cerdas (Otomatis)
                    </div>
                </div>
            </div>
        </div>

        <!-- Konfigurasi dibawah adalah Kontainer Utama yang membagi layar menjadi 2 bagian: Area Kamera dan Area Informasi -->
        <!-- Camera and Info Row -->
        <div class="flex flex-col lg:flex-row w-full h-full">
            
            <!-- Konfigurasi dibawah adalah Panel Kiri untuk Menampilkan Viewfinder Kamera dan Input RFID -->
            <!-- Area Kamera (Kiri) -->
            <div class="w-full lg:w-7/12 p-6 bg-white">
                <div class="flex flex-wrap justify-between items-center mb-4 gap-4">
                    <label class="inline-flex items-center cursor-pointer">
                        <input type="checkbox" id="toggleKamera" class="sr-only peer" checked>
                        <div class="relative w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        <span class="ms-3 text-sm font-bold text-gray-900">Kamera Aktif</span>
                    </label>

                    <div id="cameraSection" class="relative">
                        <select id="pilihKamera" class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md shadow-sm bg-slate-50 border hidden hidden-select">
                            <option selected>Cari Kamera...</option>
                        </select>
                    </div>
                </div>

                <div class="w-full aspect-video bg-black rounded-xl relative overflow-hidden flex items-center justify-center mb-5 border-4 border-slate-700 shadow-inner">
                    <div id="searching" class="absolute z-10 text-white text-center">
                        <i class="fa-solid fa-circle-notch fa-spin text-3xl mb-2 text-blue-500"></i>
                        <h4 class="font-bold">Mencari Kamera...</h4>
                    </div>
                    <div id="reader" class="w-full h-full object-cover"></div>
                </div>

                <!-- RFID Section -->
                <div class="mt-6 flex flex-col items-center">
                    <div id="rfidStatus" class="mb-3">
                        <span id="statusBadge" class="inline-flex items-center px-4 py-1.5 rounded-full text-sm font-bold bg-slate-500 text-white shadow">
                            <i class="fa-brands fa-usb mr-2 text-lg"></i> <span id="statusText">RFID Reader: Menunggu...</span>
                        </span>
                    </div>
                    <div class="relative w-full max-w-sm">
                        <div class="absolute inset-y-0 start-0 flex items-center ps-4 pointer-events-none">
                            <i class="fa-solid fa-keyboard text-slate-400"></i>
                        </div>
                        <input type="text" id="rfidInput" class="bg-gray-50 border-2 border-gray-300 text-gray-900 text-center text-lg rounded-xl focus:ring-blue-500 focus:border-blue-500 block w-full ps-10 p-3 shadow-sm transition-all" placeholder="Tempel kartu RFID di sini..." autocomplete="off">
                    </div>
                    <small class="text-slate-500 text-center block mt-3 font-medium">
                        Pastikan list di atas berwarna <b class="text-emerald-500">Hijau</b> saat memindai kartu.
                    </small>
                </div>
            </div>

            <!-- Konfigurasi dibawah adalah Panel Kanan untuk Menampilkan Aturan Jadwal, Petunjuk Teknis, dan Log Hasil Pindai -->
            <!-- Area Info (Kanan) -->
            <div class="w-full lg:w-5/12 bg-slate-50 p-6 border-t lg:border-t-0 lg:border-l border-gray-200 flex flex-col h-full">
                <!-- Informasi Jam Masuk -->
                <div class="bg-[#2bb97f] text-white rounded-2xl shadow-sm mb-5 border-none p-4">
                    <div class="text-center mb-4">
                        <span class="font-bold text-base flex items-center justify-center">
                            <i class="fa-regular fa-clock mr-2 text-lg"></i> Masuk Sekolah: Senin s/d Jum'at
                        </span>
                    </div>
                    <div class="flex justify-center divide-x divide-white/30">
                        <div class="flex-1 px-2 flex flex-col items-center justify-center">
                            <i class="fa-solid fa-right-to-bracket mb-1 text-2xl"></i>
                            <span class="block font-bold mb-1 text-sm">Masuk</span>
                            <span class="text-xl font-extrabold">08:00</span>
                        </div>
                        <div class="flex-1 px-2 flex flex-col items-center justify-center">
                            <i class="fa-solid fa-person-walking-arrow-right mb-1 text-2xl"></i>
                            <span class="block font-bold mb-1 text-sm">Keluar</span>
                            <span class="text-xl font-extrabold">15:30</span>
                        </div>
                    </div>
                </div>

                <!-- Petunjuk -->
                <div class="bg-blue-50 border border-blue-200 text-blue-800 rounded-xl p-4 shadow-sm mb-5">
                    <h4 class="font-bold flex items-center mb-2"><i class="fa-solid fa-circle-info mr-2"></i> Petunjuk</h4>
                    <ul class="list-disc pl-5 text-sm space-y-1 font-medium">
                        <li>Arahkan QR Code ke kamera (jarak 10-20cm).</li>
                        <li>Atau tempelkan kartu pada alat RFID Reader.</li>
                        <li>Data otomatis muncul di hasil absensi.</li>
                    </ul>
                </div>

                <!-- Hasil Absensi Panel -->
                <div class="flex-grow flex flex-col">
                    <h5 class="font-extrabold text-slate-800 border-b border-gray-300 pb-3 mb-4">Hasil Pindai Absensi</h5>
                    
                    <div id="hasilScan" class="flex-grow flex flex-col">
                        <!-- Default Empty State -->
                        <div id="empty-state" class="text-center text-slate-400 py-10 my-auto flex flex-col items-center justify-center">
                            <i class="fa-solid fa-qrcode text-6xl opacity-30 mb-4"></i>
                            <p class="font-medium">Belum ada data yang discan.</p>
                        </div>

                        <!-- Data Result Template (Hidden by default) -->
                        <div id="result-card" class="bg-white border rounded-xl p-5 text-center shadow-lg relative overflow-hidden hidden">
                            <!-- Status Bar Top -->
                            <div id="res-status-bar" class="absolute top-0 left-0 w-full h-1 bg-indigo-500"></div>
                            
                            <h4 class="text-xs font-bold text-slate-400 mb-3 uppercase tracking-widest">Absensi Diproses</h4>
                            
                            <div class="flex flex-col items-center justify-center">
                                <!-- Photo -->
                                <div class="w-20 h-20 rounded-full overflow-hidden border border-slate-300 shadow bg-slate-100 flex items-center justify-center mb-3">
                                    <img id="res-foto" src="" alt="Foto Siswa" class="w-full h-full object-cover hidden">
                                    <i id="res-foto-placeholder" class="fa-solid fa-user text-3xl text-slate-400"></i>
                                </div>
                                
                                <h2 class="text-slate-800 font-extrabold text-xl mb-4 leading-tight" id="res-nama">-</h2>

                                <!-- Detail Waktu -->
                                <div class="grid grid-cols-2 gap-3 w-full text-center border-t border-b border-slate-100 py-3 mb-4">
                                    <div class="px-2">
                                        <p class="text-[10px] text-slate-400 uppercase font-black tracking-widest mb-1">Jam Masuk</p>
                                        <p class="text-slate-700 font-black text-lg leading-none" id="res-waktu-masuk">--:--</p>
                                    </div>
                                    <div class="px-2 border-l border-slate-100">
                                        <p class="text-[10px] text-slate-400 uppercase font-black tracking-widest mb-1">Jam Pulang</p>
                                        <p class="text-slate-700 font-black text-lg leading-none" id="res-waktu-pulang">--:--</p>
                                    </div>
                                </div>
                                
                                <div class="w-full bg-slate-50 p-3 rounded-lg border border-slate-200 flex items-center justify-between">
                                    <span class="text-slate-500 text-xs font-bold uppercase tracking-tighter">Status</span>
                                    <span id="res-catatan" class="text-sm font-extrabold px-3 py-1 rounded-full">-</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> <!-- End Main Card -->

    <!-- Konfigurasi dibawah adalah Card Statistik Singkat (Tepat Waktu, Terlambat, dll) pada bagian bawah halaman -->
    <!-- Statistik Absensi -->
    <div class="bg-white rounded-[20px] shadow-[0_15px_35px_rgba(0,0,0,0.15)] w-full max-w-[900px] mx-auto p-6 md:p-8">
        <h5 class="text-center font-extrabold mb-6 text-slate-800 text-lg flex items-center justify-center gap-2">
            <i class="fa-solid fa-chart-column text-blue-500"></i> Statistik Kehadiran Hari Ini
        </h5>
        
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-center">
            <!-- Total -->
            <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 shadow-sm">
                <h2 class="text-blue-600 font-black text-3xl mb-1" id="stat-total">0</h2>
                <span class="text-slate-500 text-xs font-bold tracking-wide uppercase block">Total Absensi</span>
            </div>
            <!-- Tepat Waktu -->
            <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-4 shadow-sm">
                <h2 class="text-emerald-600 font-black text-3xl mb-1" id="stat-tepat-waktu">0</h2>
                <span class="text-slate-500 text-xs font-bold tracking-wide uppercase block">Tepat Waktu</span>
            </div>
            <!-- Terlambat -->
            <div class="bg-rose-50 border border-rose-200 rounded-xl p-4 shadow-sm">
                <h2 class="text-rose-600 font-black text-3xl mb-1" id="stat-terlambat">0</h2>
                <span class="text-slate-500 text-xs font-bold tracking-wide uppercase block">Terlambat</span>
            </div>
            <!-- Sudah Pulang -->
            <div class="bg-indigo-50 border border-indigo-200 rounded-xl p-4 shadow-sm">
                <h2 class="text-indigo-600 font-black text-3xl mb-1" id="stat-sudah-pulang">0</h2>
                <span class="text-slate-500 text-xs font-bold tracking-wide uppercase block">Sudah Pulang</span>
            </div>
        </div>
    </div>
</div>

<!-- Footer Copyright -->
<div class="fixed bottom-3 w-full text-center text-white/50 text-xs font-medium tracking-wider pointer-events-none">
    &copy; <?= date('Y') ?> Sistem Absensi Digital Sektor Pendidikan
</div>


<!-- Konfigurasi dibawah adalah sekumpulan fungsi JavaScript (AJAX, Waktu Realtime, HTML5 QR Code) untuk menjalankan scanner -->
<script>
    // --- CLOCK SCRIPT ---
    function updateClock() {
        const now = new Date();
        const h = String(now.getHours()).padStart(2, '0');
        const m = String(now.getMinutes()).padStart(2, '0');
        const s = String(now.getSeconds()).padStart(2, '0');
        const clockElement = document.getElementById('clock');
        if(clockElement) clockElement.innerText = h + ":" + m + ":" + s;
    }
    setInterval(updateClock, 1000);
    updateClock();

    // --- RFID FOCUS SCRIPT ---
    $(document).ready(function () {
        const rfidInput = $('#rfidInput');
        const statusBadge = $('#statusBadge');
        const statusText = $('#statusText');

        function updateStatus(focused) {
            if (focused) {
                statusBadge.removeClass('bg-slate-500').addClass('bg-emerald-500');
                statusText.text('RFID Reader: Siap');
                rfidInput.addClass('ring-2 ring-emerald-500 border-emerald-500 bg-emerald-50 text-emerald-900').removeClass('border-gray-300 bg-gray-50');
            } else {
                statusBadge.removeClass('bg-emerald-500').addClass('bg-rose-500');
                statusText.text('Reader: Tidak Fokus (Klik Sini)');
                rfidInput.addClass('ring-2 ring-rose-500 border-rose-500 bg-rose-50 text-rose-900').removeClass('ring-emerald-500 border-emerald-500 bg-emerald-50 text-emerald-900 border-gray-300 bg-gray-50');
            }
        }

        rfidInput.focus();
        updateStatus(true);

        rfidInput.on('focus', function () { updateStatus(true); });
        rfidInput.on('blur', function () {
            updateStatus(false);
            // Autofocus back if nothing else clicked
            setTimeout(() => {
                if (!$('#pilihKamera').is(':focus')) rfidInput.focus();
            }, 3000);
        });

        $(document).on('click', function (e) {
            if (!$(e.target).closest('#pilihKamera').length && !$(e.target).closest('#toggleKamera').length) {
                rfidInput.focus();
            }
        });

        fetchStatistics();
    });

    // --- STATISTICS FETCHING ---
    function fetchStatistics() {
        $.ajax({
            url: "<?= base_url('absensi/getStats') ?>",
            type: 'GET',
            dataType: 'json',
            success: function (res) {
                $('#stat-total').text(res.total);
                $('#stat-tepat-waktu').text(res.tepat_waktu);
                $('#stat-terlambat').text(res.terlambat);
                $('#stat-sudah-pulang').text(res.sudah_pulang);
            }
        });
    }

    // --- SCANNER AJAX SUBMIT ---
    let isProcessing = false;
    let scanCooldown = 3000;
    
    // Play beep sound if you provide an audio tag or construct it
    const successBeep = new Audio('data:audio/mp3;base64,//OExAAAAANIAAAAAExBTUUzLjEwMKqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqqq'); // Fallback placeholder, just log if fails.

    function processScan(code) {
        if(isProcessing) return;
        isProcessing = true;
        $('#rfidInput').val(''); // Clear input

        const Toast = Swal.mixin({
            toast: true, position: 'top-end', showConfirmButton: false, timer: 2000,
            timerProgressBar: true, background: '#ffffff', color: '#1e293b'
        });

        // Tembak AJAX ke backend
        $.ajax({
            url: "<?= base_url('absensi/process_qr') ?>",
            type: "POST", data: { qr_token: code }, dataType: "json",
            success: function(res) {
                try { successBeep.play().catch(e => {}); } catch(e){} // Play beep silently if possible

                $('#empty-state').addClass('hidden');
                $('#result-card').removeClass('hidden');

                if(res.status == 'success') {
                    Toast.fire({ icon: 'success', title: res.message });
                    
                    $('#res-nama').text(res.data.nama_siswa);
                    $('#res-nisn').text(res.data.nis);
                    $('#res-waktu-masuk').text(res.absen.waktu_masuk);
                    $('#res-waktu-pulang').text(res.absen.waktu_pulang);
                    $('#res-catatan').text(res.absen.status_teks);

                    let statusBar = $('#res-status-bar');
                    let resCatatan = $('#res-catatan');
                    
                    if (res.absen.status_teks === 'Tepat Waktu' || res.message.includes('Pulang')) {
                        statusBar.removeClass('bg-amber-500 bg-red-500').addClass('bg-emerald-500');
                        resCatatan.removeClass('bg-amber-100 text-amber-700 bg-red-100 text-red-700').addClass('bg-emerald-100 text-emerald-700');
                    } else {
                        statusBar.removeClass('bg-emerald-500 bg-red-500').addClass('bg-amber-500');
                        resCatatan.removeClass('bg-emerald-100 text-emerald-700 bg-red-100 text-red-700').addClass('bg-amber-100 text-amber-700');
                    }

                    if(res.data.foto) {
                        $('#res-foto').attr('src', '<?= base_url('uploads/foto/') ?>' + res.data.foto).removeClass('hidden');
                        $('#res-foto-placeholder').addClass('hidden');
                    } else {
                        $('#res-foto').addClass('hidden');
                        $('#res-foto-placeholder').removeClass('hidden');
                    }
                    fetchStatistics();
                } else if(res.status == 'warning') {
                     Toast.fire({ icon: 'info', title: res.message });
                     $('#res-catatan').text(res.message).removeClass('bg-emerald-100 bg-red-100 text-emerald-700 text-red-700').addClass('bg-amber-100 text-amber-700');
                } else {
                     Toast.fire({ icon: 'error', title: res.message });
                     $('#res-catatan').text('DITOLAK/ERROR').removeClass('bg-emerald-100 bg-amber-100 text-emerald-700 text-amber-700').addClass('bg-red-100 text-red-700');
                }
                
                setTimeout(() => { 
                    isProcessing = false; 
                    $('#result-card').addClass('hidden');
                    $('#empty-state').removeClass('hidden');
                }, scanCooldown);
            },
            error: function() {
                Toast.fire({ icon: 'error', title: 'Koneksi ke server gagal!' });
                setTimeout(() => { isProcessing = false; }, scanCooldown);
            }
        });
    }

    // RFID Submit Line
    $('#rfidInput').on('keypress', function (e) {
        if (e.which == 13) {
            let code = $(this).val().trim();
            if (code.length > 0) {
                processScan(code);
            }
        }
    });

    // --- HTML5 QR CODE CAMERA SCRIPT ---
    let html5QrcodeScanner;
    
    function initQrCamera() {
        if(html5QrcodeScanner) {
            html5QrcodeScanner.clear(); 
        }
        html5QrcodeScanner = new Html5QrcodeScanner("reader", { fps: 15, qrbox: {width: 250, height: 250}, videoConstraints: { facingMode: "environment" }});
        
        $('#searching').addClass('hidden');
        $('#pilihKamera').removeClass('hidden'); // Since internal html5 renders select box we just remove UI blocks.
        
        html5QrcodeScanner.render(function(decodedText, decodedResult) {
            if(!isProcessing) {
                processScan(decodedText);
            }
        });
    }

    if($('#toggleKamera').is(':checked')) {
        initQrCamera();
    }

    $('#toggleKamera').on('change', function() {
        if(this.checked) {
            initQrCamera();
        } else {
            if(html5QrcodeScanner) {
                html5QrcodeScanner.clear();
                $('#reader').html('');
                $('#searching').removeClass('hidden').html('<i class="fa-solid fa-camera-slash text-3xl mb-2 text-slate-500"></i><h4 class="font-bold text-slate-400">Kamera Dimatikan</h4>');
            }
        }
    });
</script>

<!-- Konfigurasi dibawah adalah Gaya CSS tambahan untuk me-reset tampilan HTML5 QR Code bawaan library -->
<style>
/* Reset some generated UI bits from HTML5QRCode to match Tailwind styling */
#reader {
    width: 100%;
    height: 100%;
    overflow: hidden;
}
#reader select {
    display: block; width: 100%; border: 1px solid #d1d5db; padding: 0.5rem; border-radius: 0.5rem; margin-bottom: 0.5rem; font-size: 0.875rem; color: #1f2937;
}
#reader button {
    display: inline-block; padding: 0.5rem 1rem; border-radius: 0.5rem; background-color: #3b82f6; color: white; font-weight: 600; font-size: 0.875rem; border: none; cursor: pointer; transition: background-color 0.2s;
}
#reader button:hover { background-color: #2563eb; }
#reader img { display: none; }

/* Force video to cover the entire container */
#reader video {
    object-fit: cover !important;
    width: 100% !important;
    height: 100% !important;
    min-height: 100% !important;
}
</style>

</body>
</html>
