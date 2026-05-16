<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Konfigurasi dibawah adalah untuk menampilkan judul dinamis halaman web -->
    <title><?= $title ?? 'Admin E-Absensi' ?></title>
    <!-- Konfigurasi dibawah adalah untuk memuat framework CSS Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Konfigurasi dibawah adalah untuk memuat icon fontawesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Konfigurasi dibawah adalah untuk library popup SweetAlert2 dan jQuery -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <?php 
        // Konfigurasi dibawah adalah untuk mengambil pengaturan tema yang aktif dari database
        $tema = get_setting('TEMA_WARNA', 'light');
    ?>
    <style>
        :root {
            --bg-body: #f8fafc;
            --bg-card: #ffffff;
            --bg-nav: rgba(255, 255, 255, 0.82);
            --bg-sidebar: #ffffff;
            --text-main: #1e293b;
            --text-dim: #475569;
            --text-muted: #94a3b8;
            --border-color: #f1f5f9;
        }

        /* DARK MODE DEFINITION */
        .dark-theme {
            --bg-body: #0a0f1c; 
            --bg-card: #151c2f; 
            --bg-nav: rgba(21, 28, 47, 0.85);
            --bg-sidebar: #0f172a;
            --text-main: #f8fafc; /* Brighter white for main text */
            --text-dim: #cbd5e1;  /* Lighter gray for secondary text */
            --text-muted: #94a3b8; /* Visible gray for muted text */
            --border-color: #1e293b;
        }

        body { 
            background-color: var(--bg-body) !important; 
            color: var(--text-main) !important;
            transition: background-color 0.4s cubic-bezier(0.4, 0, 0.2, 1), color 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* --- DARK MODE SPECIFIC OVERRIDES --- */
        /* These only apply when .dark-theme class is present on body */
        
        .dark-theme .bg-white { background-color: var(--bg-card) !important; }
        
        .dark-theme .bg-slate-50, 
        .dark-theme .bg-slate-100, 
        .dark-theme .bg-slate-50\/50, 
        .dark-theme .bg-slate-100\/50,
        .dark-theme .bg-slate-100\/80 { background-color: var(--bg-body) !important; }
        
        .dark-theme .bg-slate-50\/80 { background-color: var(--bg-nav) !important; }
        .dark-theme .bg-indigo-50, .dark-theme .bg-indigo-50\/50 { background-color: rgba(79, 70, 229, 0.15) !important; }
        .dark-theme .bg-emerald-50, .dark-theme .bg-emerald-50\/50 { background-color: rgba(16, 185, 129, 0.15) !important; }
        .dark-theme .bg-amber-50, .dark-theme .bg-amber-50\/50 { background-color: rgba(245, 158, 11, 0.15) !important; }
        .dark-theme .bg-rose-50, .dark-theme .bg-rose-50\/50 { background-color: rgba(244, 63, 94, 0.15) !important; }
        .dark-theme .bg-sky-50, .dark-theme .bg-sky-50\/50 { background-color: rgba(14, 165, 233, 0.15) !important; }
        .dark-theme .bg-blue-50, .dark-theme .bg-blue-50\/50 { background-color: rgba(59, 130, 246, 0.15) !important; }
        
        /* Text Color Overrides for Readability */
        .dark-theme .text-slate-900, 
        .dark-theme .text-slate-800,
        .dark-theme .text-slate-700 { color: var(--text-main) !important; }
        
        .dark-theme .text-slate-600, 
        .dark-theme .text-slate-500 { color: var(--text-dim) !important; }
        
        .dark-theme .text-slate-400, 
        .dark-theme .text-slate-300 { color: var(--text-muted) !important; }

        /* Status colors specifically for Dark Mode cards */
        .dark-theme .text-rose-600 { color: #fb7185 !important; } /* Lighter rose/pink for dark mode */
        .dark-theme .text-emerald-600 { color: #34d399 !important; } /* Lighter emerald for dark mode */
        .dark-theme .border-rose-100 { border-color: rgba(244, 63, 94, 0.2) !important; }
        .dark-theme .border-emerald-100 { border-color: rgba(16, 185, 129, 0.2) !important; }
        .dark-theme td, .dark-theme th { color: var(--text-dim) !important; }
        .dark-theme .text-xs.font-black { color: var(--text-main) !important; }
        
        /* Border Overrides */
        .dark-theme .border-slate-100, 
        .dark-theme .border-slate-200, 
        .dark-theme .border-slate-50 { border-color: var(--border-color) !important; }
        .dark-theme .divide-slate-50 > * + * { border-color: var(--border-color) !important; }
        
        /* Component Specifics */
        .dark-theme input, .dark-theme select, .dark-theme textarea {
            background-color: #0f172a !important;
            border-color: #1e293b !important;
            color: #f8fafc !important;
        }

        .dark-theme .shadow-xl, .dark-theme .shadow-lg { 
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.6), 0 10px 10px -5px rgba(0, 0, 0, 0.4) !important; 
        }
        
        .dark-theme table thead tr th { background-color: #1e293b !important; border-color: #334155 !important; color: #f1f5f9 !important; }
        .dark-theme table tbody tr:hover { background-color: rgba(79, 70, 229, 0.1) !important; }

        .dark-theme aside { background-color: var(--bg-sidebar) !important; border-right: 1px solid var(--border-color) !important; }
        .dark-theme header { background-color: var(--bg-nav) !important; border-bottom: 1px solid var(--border-color) !important; }
        
        /* Modal and Overlays */
        .dark-theme .bg-slate-900\/60 { background-color: rgba(2, 6, 23, 0.8) !important; }

        /* Fix for radio selection in Dark Mode */
        .dark-theme .peer:checked + div { background-color: #1e293b !important; border-color: #4f46e5 !important; }

        /* Permanent Helpers */
        .text-white-force { color: #ffffff !important; }

        /* Sidebar Mini Styles - Desktop Only */
        @media (min-width: 768px) {
            body.sidebar-mini aside {
                width: 5rem !important; /* w-20 */
            }
            body.sidebar-mini aside .h-16 {
                padding: 0;
                justify-content: center;
            }
            body.sidebar-mini aside .h-16 span.font-black, 
            body.sidebar-mini aside nav p.text-\[10px\],
            body.sidebar-mini aside nav span.text-xs,
            body.sidebar-mini aside .p-6.border-t span.text-\[10px\] {
                display: none !important;
            }
            body.sidebar-mini aside .h-16 img {
                margin-right: 0 !important;
            }
            body.sidebar-mini aside nav a {
                justify-content: center;
                padding-left: 0;
                padding-right: 0;
                position: relative;
            }
            body.sidebar-mini aside nav a i {
                margin: 0 !important;
                font-size: 1.125rem; /* text-lg */
            }
            body.sidebar-mini aside .p-6.border-t a {
                padding-left: 0;
                padding-right: 0;
            }
            body.sidebar-mini aside .p-6.border-t a i {
                font-size: 1.25rem;
            }

            /* Tooltip for mini sidebar hover - optional enhancement */
            body.sidebar-mini aside nav a:hover::after,
            body.sidebar-mini aside .p-6.border-t a:hover::after {
                content: attr(data-tooltip);
                position: absolute;
                left: 100%;
                top: 50%;
                transform: translateY(-50%);
                margin-left: 10px;
                background-color: #1e293b;
                color: #fff;
                padding: 6px 12px;
                border-radius: 8px;
                font-size: 10px;
                font-weight: 900;
                text-transform: uppercase;
                letter-spacing: 0.1em;
                white-space: nowrap;
                z-index: 50;
                pointer-events: none;
                opacity: 1;
                box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            }
            .dark-theme.sidebar-mini aside nav a:hover::after,
            .dark-theme.sidebar-mini aside .p-6.border-t a:hover::after {
                background-color: #fff;
                color: #1e293b;
            }
        }

        /* Mobile Sidebar Overlay */
        #mobile-overlay {
            display: none;
        }
        body.sidebar-mobile-open #mobile-overlay {
            display: block;
        }
        @media (max-width: 767px) {
            body.sidebar-mobile-open aside {
                transform: translateX(0) !important;
            }
        }
    </style>
</head>
<body class="<?= ($tema == 'dark') ? 'dark-theme' : '' ?> bg-slate-50 text-slate-900 antialiased h-screen flex overflow-hidden selection:bg-indigo-500 selection:text-white">
    
    <!-- Mobile Overlay -->
    <div id="mobile-overlay" class="fixed inset-0 bg-slate-900/50 z-[50] backdrop-blur-sm transition-opacity duration-300"></div>

    <!-- Sidebar Element -->
    <?= $this->include('layout/sidebar') ?>

    <!-- Main Content Wrapper -->
    <div class="flex-1 flex flex-col h-screen overflow-hidden">
        
        <!-- Navbar Element -->
        <?= $this->include('layout/navbar') ?>

        <!-- Main Scrollable Area -->
        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-slate-100/50 p-6">
            
            <?php if(session()->getFlashdata('success')): ?>
                <script>
                    Swal.fire({ icon: 'success', title: 'Berhasil!', text: "<?= session()->getFlashdata('success') ?>", background: '#ffffff', color: '#1e293b', timer: 3000, showConfirmButton: false});
                </script>
            <?php endif; ?>
            
            <?php if(session()->getFlashdata('error')): ?>
                <script>
                    Swal.fire({ icon: 'error', title: 'Gagal!', text: "<?= session()->getFlashdata('error') ?>", background: '#ffffff', color: '#1e293b', timer: 3000, showConfirmButton: false});
                </script>
            <?php endif; ?>

            <!-- Konten Halaman -->
            <?= $this->renderSection('content') ?>
            
        </main>
    </div>

    <!-- Script for interactive layout -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const body = document.body;
            const sidebarToggle = document.getElementById('sidebarToggle');
            const mobileOverlay = document.getElementById('mobile-overlay');
            
            // Check localStorage for saved preference
            const isSidebarMini = localStorage.getItem('sidebar_mini');
            
            // Apply initial state based on preference (default: expanded)
            if (isSidebarMini === 'true') {
                body.classList.add('sidebar-mini');
            }
            
            // Konfigurasi dibawah adalah untuk menyimpan pengaturan ukuran sidebar ke LocalStorage browser
            if(sidebarToggle) {
                sidebarToggle.addEventListener('click', () => {
                    if (window.innerWidth < 768) {
                        body.classList.toggle('sidebar-mobile-open');
                    } else {
                        body.classList.toggle('sidebar-mini');
                        
                        // Save preference
                        if (body.classList.contains('sidebar-mini')) {
                            localStorage.setItem('sidebar_mini', 'true');
                        } else {
                            localStorage.setItem('sidebar_mini', 'false');
                        }
                    }
                });
            }

            // Close mobile sidebar when clicking overlay
            if(mobileOverlay) {
                mobileOverlay.addEventListener('click', () => {
                    body.classList.remove('sidebar-mobile-open');
                });
            }
        });
    </script>
</body>
</html>
