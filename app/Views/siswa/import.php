<?= $this->extend('layout/base') ?>

<?= $this->section('content') ?>

<!-- Konfigurasi dibawah adalah untuk styling custom panel area upload drag & drop file CSV -->
<style>
    .dm-uploader {
        border: 2px dashed #cbd5e1; /* slate-300 */
        border-radius: 1.5rem;
        text-align: center;
        padding: 4rem 1rem;
        transition: all 0.2s ease-in-out;
        cursor: pointer;
        position: relative;
        background-color: #f8fafc; /* slate-50 */
    }
    .dm-uploader.active {
        border-color: #4f46e5; /* indigo-600 */
        background-color: rgba(79, 70, 229, 0.05); /* indigo-50 */
    }
    .dm-upload-icon {
        font-size: 3.5rem;
        color: #4f46e5;
        margin-bottom: 1rem;
    }
    .csv-upload-spinner {
        display: none;
        text-align: center;
        margin-top: 1.5rem;
    }
    .list-group-item {
        padding: 0.75rem 1rem;
        border: 1px solid #e2e8f0;
        border-radius: 1rem;
        margin-bottom: 0.5rem;
        font-size: 0.875rem;
        background: white;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    .list-group-item-success {
        background-color: rgba(16, 185, 129, 0.05); 
        border-color: #10b981;
        color: #065f46;
    }
    .list-group-item-danger {
        background-color: rgba(239, 68, 68, 0.05);
        border-color: #ef4444;
        color: #991b1b;
    }
</style>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
    <!-- Konfigurasi dibawah adalah untuk kontainer Kiri (Area Upload Data Import CSV Massal) -->
    <!-- Main upload col -->
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-[40px] p-8 md:p-10 border border-slate-100 shadow-xl shadow-slate-200/50">
            <div class="flex items-center gap-4 mb-6">
                <div class="w-12 h-12 rounded-2xl bg-indigo-600 flex items-center justify-center text-white shadow-lg shadow-indigo-200">
                    <i class="fa-solid fa-file-import text-xl"></i>
                </div>
                <div>
                    <h2 class="text-2xl font-black text-slate-800 uppercase tracking-tighter">Bulk Import Siswa</h2>
                    <p class="text-slate-400 text-xs font-bold uppercase tracking-widest leading-none mt-1">Gunakan file CSV untuk menambah banyak data sekaligus</p>
                </div>
            </div>
            
            <!-- Konfigurasi dibawah adalah untuk area kotak "Drag and Drop" peletakan file excel/csv -->
            <div id="drag-and-drop-zone" class="dm-uploader group transition-all">
                <p class="dm-upload-icon transition-transform group-hover:scale-110">
                    <i class="fa-solid fa-cloud-arrow-up"></i>
                </p>
                <h3 class="text-slate-600 font-black uppercase tracking-widest text-sm mb-4">Seret & Lepas File Di Sini</h3>
                
                <div class="relative inline-block cursor-pointer">
                    <div class="bg-indigo-600 text-white px-8 py-4 rounded-2xl font-black uppercase tracking-widest text-[10px] transition-all inline-flex items-center gap-3 shadow-lg shadow-indigo-100 active:scale-95 group-hover:bg-slate-900">
                        <i class="fa-solid fa-folder-open text-xs"></i>
                        <span>Pilih Dari File Browser</span>
                    </div>
                    <input type="file" title="Click to add Files" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" />
                </div>
            </div>

            <!-- Konfigurasi dibawah adalah untuk efek Loading (Spinner) yang muncul saat proses Upload berlangsung -->
            <div id="csv_upload_spinner" class="csv-upload-spinner">
                <div class="inline-flex items-center gap-3 text-indigo-600 font-black uppercase tracking-widest text-[10px]">
                    <i class="fa-solid fa-circle-notch fa-spin text-xl"></i> 
                    <span class="text-csv-importing italic">Sedang Memproses Data...</span>
                    <span class="text-csv-import-completed hidden text-emerald-500"><i class="fa-solid fa-check-circle mr-2"></i> Proses Selesai!</span>
                </div>
            </div>

            <div class="csv-uploaded-files-container mt-8 max-h-[400px] overflow-y-auto pr-2 custom-scrollbar">
                <ul id="csv_uploaded_files" class="space-y-2"></ul>
            </div>
        </div>
    </div>
    
    <!-- Konfigurasi dibawah adalah untuk Kontainer Kanan yang memuat Panduan Format File dan Tombol Bantuan -->
    <!-- Help Docs Col -->
    <div class="lg:col-span-1 space-y-6">
        <div class="bg-white rounded-[40px] p-8 border border-slate-100 shadow-xl shadow-slate-200/50">
            <h2 class="text-lg font-black text-slate-800 uppercase tracking-tighter mb-1">Panduan Import</h2>
            <p class="text-slate-400 text-[10px] font-bold uppercase tracking-widest mb-6 leading-none">Dokumen pembantu proses import</p>
            
            <div class="space-y-4">
                <div class="p-5 bg-slate-50 rounded-3xl border border-slate-100 space-y-3">
                    <div class="flex items-center gap-3 mb-1">
                        <i class="fa-solid fa-circle-info text-indigo-600"></i>
                        <h4 class="text-[10px] font-black text-slate-800 uppercase tracking-widest">Informasi Penting</h4>
                    </div>
                    <ul class="text-[9px] text-slate-400 font-bold space-y-2 uppercase tracking-widest leading-loose">
                        <li>• Pastikan Nama Kelas <span class="text-indigo-600">Sesuai Exact</span> dengan List Kelas</li>
                        <li>• Gunakan Format <span class="text-indigo-600">CSV (Comma Delimited)</span></li>
                        <li>• Kolom Wajib Ada: <span class="text-slate-800">nis, nama_siswa, nama_kelas, jenis_kelamin</span></li>
                    </ul>
                </div>

                <div class="flex flex-col gap-3">
                    <button type="button" onclick="openModalKelas()" 
                        class="w-full bg-slate-50 border border-slate-200 hover:border-indigo-600 hover:bg-indigo-50 text-indigo-600 px-6 py-4 rounded-2xl font-black uppercase tracking-widest text-[10px] transition-all flex items-center justify-center gap-3">
                        <i class="fa-solid fa-list-ul"></i> Lihat List Nama Kelas
                    </button>
                        
                    <form action="<?= base_url('admin/siswa/downloadCSVFilePost'); ?>" method="post">
                        <?= csrf_field(); ?>
                        <button type="submit" name="submit" value="csv_siswa_template" 
                            class="w-full bg-emerald-500 text-white px-6 py-4 rounded-2xl font-black uppercase tracking-widest text-[10px] transition-all flex items-center justify-center gap-3 shadow-lg shadow-emerald-100 active:scale-95">
                            <i class="fa-solid fa-cloud-download text-xs"></i> Download CSV Template
                        </button>
                    </form>

                    <a href="<?= base_url('admin/siswa') ?>" 
                        class="w-full bg-slate-100 hover:bg-slate-200 text-slate-500 px-6 py-4 rounded-2xl font-black uppercase tracking-widest text-[10px] transition-all flex items-center justify-center gap-3">
                        <i class="fa-solid fa-arrow-left"></i> Kembali Ke Data Siswa
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Konfigurasi dibawah adalah untuk kotak dialog (Modal) yang muncul ketika tombol "Lihat List Nama Kelas" diklik -->
<!-- Modal List Kelas -->
<div id="modalKelasContainer" class="fixed inset-0 bg-slate-900/60 z-[100] hidden flex items-center justify-center backdrop-blur-sm">
    <div class="bg-white rounded-[40px] border border-slate-100 overflow-hidden w-full max-w-xl shadow-2xl relative">
        <div class="flex justify-between items-center p-8 border-b border-slate-50 bg-slate-50/50">
            <div>
                <h5 class="text-xl font-black text-slate-800 uppercase tracking-tighter"><i class="fa-solid fa-school text-indigo-600 mr-2"></i> List Kelas Aktif</h5>
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Salin nama kelas persis seperti berikut</p>
            </div>
            <button type="button" class="text-slate-400 hover:text-rose-500 transition w-10 h-10 flex items-center justify-center rounded-2xl hover:bg-rose-50" onclick="closeModalKelas()">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
        </div>
        <div class="p-8 max-h-[60vh] overflow-y-auto custom-scrollbar">
            <div class="bg-white rounded-3xl border border-slate-100 overflow-hidden">
                <table class="w-full text-left text-[10px] font-bold uppercase tracking-widest text-slate-400">
                    <thead class="bg-indigo-600 text-white">
                        <tr>
                            <th class="px-6 py-4 font-black">ID</th>
                            <th class="px-6 py-4 font-black">Nama Kelas</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        <?php foreach ($kelas as $value) : ?>
                            <tr class="hover:bg-indigo-50/30 transition-all group">
                                <td class="px-6 py-4 text-slate-300 font-mono"><?= $value['id']; ?></td>
                                <td class="px-6 py-4 text-slate-600 font-black uppercase"><?= $value['nama_kelas']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Konfigurasi dibawah adalah untuk memuat file Javascript plugin Uploader Drag & Drop  -->
<script src="<?= base_url('assets/js/plugins/file-uploader/js/jquery.dm-uploader.min.js'); ?>"></script>
<script>
    function openModalKelas() {
        document.getElementById('modalKelasContainer').classList.remove('hidden');
    }
    function closeModalKelas() {
        document.getElementById('modalKelasContainer').classList.add('hidden');
    }

    // Konfigurasi dibawah adalah eksekusi plugin jQuery DM Uploader untuk membaca data file CSV dan mengirim ke controller via AJAX
    $(function() {
        $('#drag-and-drop-zone').dmUploader({
            url: '<?= base_url("admin/siswa/generateCSVObjectPost"); ?>',
            multiple: false,
            extFilter: ["csv"],
            extraData: function(id) {
                return {
                    '<?= csrf_token() ?>': '<?= csrf_hash(); ?>'
                };
            },
            onDragEnter: function() {
                this.classList.add('active');
            },
            onDragLeave: function() {
                this.classList.remove('active');
            },
            onNewFile: function(id, file) {
                $("#csv_upload_spinner").css('display', 'block');
                $("#csv_upload_spinner .text-csv-importing").show();
                $("#csv_upload_spinner i.fa-circle-notch").show();
                $("#csv_upload_spinner .text-csv-import-completed").hide();
                $("#csv_uploaded_files").empty();
            },
            onUploadSuccess: function(id, response) {
                var numberOfItems = 0;
                var txtFileName = "";
                try {
                    var obj = JSON.parse(response);
                    if (obj.result == 1) {
                        numberOfItems = obj.numberOfItems;
                        txtFileName = obj.txtFileName;
                        if (numberOfItems > 0) {
                            addCSVItem(numberOfItems, txtFileName, 1);
                        } else {
                            $("#csv_upload_spinner").hide();
                            Swal.fire({ icon: 'warning', title: 'Oops!', text: 'File CSV kosong atau tidak ada data yang valid.', background: '#1e293b', color: '#f59e0b'});
                        }
                    } else {
                        $("#csv_upload_spinner").hide();
                        Swal.fire({ icon: 'error', title: 'Gagal!', text: 'Gagal mengupload file CSV.', background: '#1e293b', color: '#ef4444'});
                    }

                } catch (e) {
                    $("#csv_upload_spinner").hide();
                    Swal.fire({ icon: 'error', title: 'Error!', text: 'File CSV tidak valid! Pastikan tidak ada karakter aneh atau kutipan ganda yang merusak struktur.', background: '#1e293b', color: '#ef4444'});
                }
            },
            onUploadError: function(id, xhr, status, error) {
                $("#csv_upload_spinner").hide();
                Swal.fire({ icon: 'error', title: 'Upload Gagal!', text: error, background: '#1e293b', color: '#ef4444'});
            }
        });
    });

    function addCSVItem(numberOfItems, txtFileName, index) {
        if (index <= numberOfItems) {
            var data = {
                'txtFileName': txtFileName,
                'index': index,
                '<?= csrf_token() ?>': '<?= csrf_hash(); ?>'
            };
            $.ajax({
                type: "POST",
                url: '<?= base_url("admin/siswa/importCSVItemPost"); ?>',
                data: data,
                success: function(response) {
                    var objSub = JSON.parse(response);
                    if (objSub.result == 1) {
                        $("#csv_uploaded_files").prepend('<li class="list-group-item list-group-item-success"><i class="fa-solid fa-circle-check text-emerald-500"></i> <span class="font-mono text-xs">' + objSub.index + '.</span> <span class="font-black">' + objSub.siswa.nis + '</span> - ' + objSub.siswa.nama_siswa +'</li>');
                    } else {
                        $("#csv_uploaded_files").prepend('<li class="list-group-item list-group-item-danger"><i class="fa-solid fa-circle-xmark text-rose-500"></i> <span class="font-mono text-xs">' + objSub.index + '.</span> GAGAL: ' + (objSub.message || "Cek NIS Duplikat / Nama Kelas") + '</li>');
                    }
                    if (objSub.index == numberOfItems) {
                        $("#csv_upload_spinner .text-csv-importing").hide();
                        $("#csv_upload_spinner i.fa-circle-notch").hide();
                        $("#csv_upload_spinner .text-csv-import-completed").css('display', 'inline-flex');
                        
                        Swal.fire({
                            icon: 'success',
                            title: 'Selesai!',
                            text: 'Proses import ' + numberOfItems + ' data telah selesai.',
                            background: '#ffffff',
                            color: '#1e293b',
                            confirmButtonColor: '#4f46e5'
                        });
                    }
                    index = index + 1;
                    addCSVItem(numberOfItems, txtFileName, index);
                },
                error: function(xhr, status, thrown) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Gangguan Jaringan',
                        text: 'Ada kesalahan pada sistem atau jaringan. Halaman akan dimuat ulang.',
                        background: '#ffffff',
                        color: '#1e293b',
                    }).then(function() {
                        location.reload();
                    });
                },
            });
        }
    }
</script>

<?= $this->endSection() ?>
