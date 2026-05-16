<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - E-Absensi Siswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-4 selection:bg-indigo-500 selection:text-white relative overflow-hidden">
<?php helper('settings'); ?>

    <!-- Konfigurasi dibawah adalah efek dekorasi latar belakang abstrak warna-warni yang bergerak (blob) -->
    <div class="absolute -top-40 -right-40 w-96 h-96 bg-indigo-600 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob"></div>
    <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-blue-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000"></div>

    <div class="bg-white/80 backdrop-blur-2xl rounded-[40px] shadow-2xl shadow-indigo-900/10 overflow-hidden max-w-[1000px] w-full border border-white/50 relative z-10 flex flex-col md:flex-row">
        
        <!-- Konfigurasi dibawah adalah bagian sebelah kiri dari layout utama halaman login yang memuat logo dan nama sekolah -->
        <div class="w-full md:w-5/12 bg-indigo-600 p-12 text-white flex flex-col justify-between relative overflow-hidden">
            <!-- Konfigurasi dibawah adalah gambar transparan berulang (pattern overlay) untuk mempercantik panel biru -->
            <div class="absolute inset-0 opacity-10 mix-blend-overlay" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'1\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
            
            <div class="relative z-10">
                <div class="w-20 h-20 bg-white shadow-xl shadow-indigo-900/20 rounded-2xl flex items-center justify-center p-2 mb-8 transform -rotate-3 hover:rotate-0 transition-transform">
                    <img src="<?= get_logo_url() ?>" alt="Logo Sekolah" class="w-full h-full object-contain">
                </div>
                <h1 class="text-3xl lg:text-4xl font-black mb-4 tracking-tighter leading-tight uppercase drop-shadow-md">
                    <?= get_setting('NAMA_SEKOLAH', 'SMKN 4 TAKALAR') ?>
                    <br><span class="text-indigo-200">E-ABSENSI PINTAR</span>
                </h1>
                <p class="text-indigo-100 text-sm leading-relaxed font-medium">Platform manajemen kehadiran digital yang cerdas, cepat, dan terintegrasi penuh untuk produktivitas pendidikan.</p>
            </div>
            
            <div class="relative z-10 mt-12 md:mt-0">
                <div class="flex items-center gap-4">
                    <div class="text-2xl"><i class="fa-brands fa-cloudscale opacity-50"></i></div>
                    <div class="text-[10px] font-black uppercase tracking-widest text-indigo-200">
                        Secure Access &bull; v2.0
                    </div>
                </div>
            </div>
        </div>

        <!-- Konfigurasi dibawah adalah kontainer Form Login di sebelah Kanan Layar yang berisi inputan -->
        <div class="w-full md:w-7/12 p-8 md:p-14 relative flex flex-col justify-center">
            <div class="mb-10 text-center md:text-left">
                <h2 class="text-2xl font-black text-slate-800 tracking-tight">Selamat Datang Kembali</h2>
                <p class="text-slate-500 text-sm mt-1 font-medium">Silakan otentikasi identitas Anda untuk melanjutkan.</p>
            </div>

            <?php if(session()->getFlashdata('error')): ?>
                <!-- Konfigurasi dibawah adalah untuk elemen peringatan jika kata sandi atau username salah -->
                <div class="bg-rose-50 border border-rose-100 text-rose-600 px-4 py-3 rounded-2xl mb-6 flex items-center gap-3 text-sm font-bold shadow-sm animate-pulse">
                    <i class="fa-solid fa-circle-exclamation shrink-0"></i>
                    <p><?= session()->getFlashdata('error'); ?></p>
                </div>
            <?php endif; ?>
            
            <?php if(session()->getFlashdata('success')): ?>
                <!-- Konfigurasi dibawah adalah pemberitahuan berhasil misal saat pergantian kata sandi jika ada -->
                <div class="bg-emerald-50 border border-emerald-100 text-emerald-600 px-4 py-3 rounded-2xl mb-6 flex items-center gap-3 text-sm font-bold shadow-sm">
                    <i class="fa-solid fa-check-circle shrink-0"></i>
                    <p><?= session()->getFlashdata('success'); ?></p>
                </div>
            <?php endif; ?>

            <!-- Konfigurasi dibawah adalah form untuk mengirimkan data login yang diinput pengguna menuju ke Auth Controller -->
            <form action="<?= base_url('auth/process_login') ?>" method="POST" class="space-y-6">
                <?= csrf_field() ?>
                
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1" for="username">Username Identitas</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600 transition-colors">
                            <i class="fa-solid fa-user-shield"></i>
                        </div>
                        <input class="w-full bg-slate-50 border border-slate-200 text-slate-900 rounded-2xl pl-12 pr-4 py-4 text-sm font-semibold focus:outline-none focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 transition-all shadow-sm" 
                               id="username" name="username" type="text" placeholder="Masukkan ID pengguna" required autocomplete="off">
                    </div>
                </div>
                
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1" for="password">Kata Sandi (Password)</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600 transition-colors">
                            <i class="fa-solid fa-lock"></i>
                        </div>
                        <input class="w-full bg-slate-50 border border-slate-200 text-slate-900 rounded-2xl pl-12 pr-12 py-4 text-sm font-bold focus:outline-none focus:border-indigo-500 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 transition-all shadow-sm font-mono tracking-widest" 
                               id="password" name="password" type="password" placeholder="••••••••" required>
                        <!-- Optional password visibility toggle logic can be added here if needed in future -->
                    </div>
                </div>

                <div class="pt-4">
                    <button class="w-full bg-indigo-600 hover:bg-slate-900 text-white font-black py-4 px-6 rounded-2xl text-xs uppercase tracking-[0.2em] shadow-xl shadow-indigo-600/30 hover:shadow-slate-900/30 transition-all duration-300 ease-in-out transform active:scale-95 flex items-center justify-center gap-3 group" type="submit">
                        <span>Otentikasi Sistem</span>
                        <i class="fa-solid fa-arrow-right-to-bracket group-hover:translate-x-1 transition-transform"></i>
                    </button>
                </div>
            </form>
            
            <div class="mt-10 text-center">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">&copy; <?= date('Y') ?> SMKN 4 TAKALAR. All rights reserved.</p>
            </div>
        </div>
    </div>

    <!-- Konfigurasi dibawah adalah script untuk mendefinisikan kustom animasi di tailwind yang digunakan untuk pergerakan elemen background abstrak di laman utama -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    animation: {
                        blob: "blob 7s infinite",
                    },
                    keyframes: {
                        blob: {
                            "0%": { transform: "translate(0px, 0px) scale(1)" },
                            "33%": { transform: "translate(30px, -50px) scale(1.1)" },
                            "66%": { transform: "translate(-20px, 20px) scale(0.9)" },
                            "100%": { transform: "translate(0px, 0px) scale(1)" },
                        }
                    }
                }
            }
        }
    </script>
</body>
</html>
