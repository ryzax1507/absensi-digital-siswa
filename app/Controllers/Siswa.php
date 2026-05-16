<?php

// Konfigurasi dibawah adalah untuk mendefinisikan namespace bagi file Controller ini
namespace App\Controllers;

// Konfigurasi dibawah adalah untuk memanggil class bawaan CodeIgniter dan plugin QRCode
use App\Controllers\BaseController;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

// Konfigurasi dibawah adalah untuk membuat Class Siswa yang menangani CRUD manajemen siswa
class Siswa extends BaseController
{
    // Konfigurasi dibawah adalah untuk memuat halaman utama daftar data siswa beserta sistem filternya
    public function index()
    {
        $db = \Config\Database::connect();
        
        $data['title'] = 'Data Siswa';
        
        // Get filters from URL
        $data['filter_kelas'] = $this->request->getGet('kelas');
        $data['filter_jk'] = $this->request->getGet('jk');
        $data['filter_status'] = $this->request->getGet('status');

        try {
            $builder = $db->table('siswa')
                          ->select('siswa.*, kelas.nama_kelas')
                          ->join('kelas', 'kelas.id = siswa.kelas_id', 'left');

            if ($data['filter_kelas']) {
                $builder->where('siswa.kelas_id', $data['filter_kelas']);
            }
            if ($data['filter_jk']) {
                $builder->where('siswa.jk', $data['filter_jk']);
            }
            if ($data['filter_status']) {
                $builder->where('siswa.status', $data['filter_status']);
            }

            $data['siswa'] = $builder->orderBy('siswa.nama_siswa', 'ASC')
                                     ->get()
                                     ->getResultArray();
            
            // Get data for dropdowns
            $data['kelas_list'] = $db->table('kelas')->orderBy('nama_kelas', 'ASC')->get()->getResultArray();
        } catch (\Exception $e) {
            $data['siswa'] = [];
            $data['kelas_list'] = [];
        }

        return view('siswa/index', $data);
    }

    // Konfigurasi dibawah adalah untuk memanggil form halaman penambahan siswa baru
    public function create()
    {
        $db = \Config\Database::connect();
        $data['title'] = 'Tambah Data Siswa';
        
        try {
            $data['kelas'] = $db->table('kelas')->get()->getResultArray();
        } catch (\Exception $e) {
            $data['kelas'] = [];
        }

        return view('siswa/form', $data);
    }

    // Konfigurasi dibawah adalah untuk memproses penyimpanan data dari form tambah ke database serta generate QR Code dan RFID
    public function store()
    {
        $db = \Config\Database::connect();
        
        $rules = [
            'nis' => 'required|is_unique[siswa.nis]',
            'nama_siswa' => 'required',
            'kelas_id' => 'required',
            'jk' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Validasi gagal. Pastikan NIS unik dan Jenis Kelamin dipilih.');
        }

        // Generate RFID Code (This will also be used as the QR Code content)
        $jk = $this->request->getPost('jk');
        $rfid_prefix = ($jk == '1') ? 'LK' : 'PR';
        $count = $db->table('siswa')->where('jk', $jk)->countAllResults();
        $urutan = str_pad($count + 1, 3, '0', STR_PAD_LEFT);
        $rfid = $rfid_prefix . '-' . date('Y') . '-' . $urutan . '-' . mt_rand(10, 99);
        $qr_token = $rfid; // Consistent with user request: RFID is the QR content

        // Generate the physical QR Code image and display/save it somewhere
        // We will save it in public/uploads/qr/
        $publicPath = FCPATH . 'uploads/qr/';
        if (!is_dir($publicPath)) {
            mkdir($publicPath, 0755, true);
        }
        
        $qr_image_name = $rfid . '.jpg';
        
        if (class_exists(QRCode::class)) {
            $options = new QROptions([
                'version'    => 5,
                'outputType' => QRCode::OUTPUT_IMAGE_JPG,
                'eccLevel'   => QRCode::ECC_L,
            ]);

            (new QRCode($options))->render($qr_token, $publicPath . $qr_image_name);
        }

        // Handle Image Upload (from CropperJS base64 or regular)
        $nama_foto = null;
        if (!is_dir(FCPATH . 'uploads/foto/')) {
            mkdir(FCPATH . 'uploads/foto/', 0755, true);
        }

        $cropped_image = $this->request->getPost('cropped_image');
        if (!empty($cropped_image)) {
            $image_parts = explode(";base64,", $cropped_image);
            if (count($image_parts) == 2) {
                $image_base64 = base64_decode($image_parts[1]);
                $nama_foto = $this->request->getPost('nis') . '_' . time() . '.jpg';
                file_put_contents(FCPATH . 'uploads/foto/' . $nama_foto, $image_base64);
            }
        } else {
            // Fallback for regular file upload if cropper failed
            $foto = $this->request->getFile('foto');
            if ($foto && $foto->isValid() && !$foto->hasMoved()) {
                $nama_foto = $foto->getRandomName();
                $foto->move(FCPATH . 'uploads/foto/', $nama_foto);
            }
        }

        $data = [
            'nis' => $this->request->getPost('nis'),
            'nama_siswa' => $this->request->getPost('nama_siswa'),
            'kelas_id' => $this->request->getPost('kelas_id'),
            'jk' => $jk,
            'no_wa_ortu' => $this->request->getPost('no_wa_ortu'),
            'foto' => $nama_foto,
            'qr_code' => $qr_token,
            'rfid' => $rfid,
            'status' => 'aktif',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $db->table('siswa')->insert($data);
        return redirect()->to('/admin/siswa')->with('success', 'Data siswa berhasil ditambahkan! QR Code telah di-generate.');
    }

    // Konfigurasi dibawah adalah untuk memproses data guna ditampilkan pada desain ID Card Pelajar
    public function idcard($id)
    {
        $db = \Config\Database::connect();
        
        $builder = $db->table('siswa')
                      ->select('siswa.*, kelas.nama_kelas')
                      ->join('kelas', 'kelas.id = siswa.kelas_id', 'left')
                      ->where('siswa.id', $id);
                      
        $siswa = $builder->get()->getRowArray();
        
        if (!$siswa) {
            return redirect()->to('/admin/siswa')->with('error', 'Data siswa tidak ditemukan.');
        }

        $settings = $db->table('pengaturan')->get()->getResultArray();
        $mapped_settings = [];
        foreach($settings as $s) {
            $mapped_settings[$s['kunci']] = $s['nilai'];
        }

        $data = [
            'title' => 'Cetak Kartu Pelajar',
            'siswa' => $siswa,
            'sekolah' => $mapped_settings
        ];
        
        return view('siswa/idcard', $data);
    }

    // Konfigurasi dibawah adalah untuk memunculkan halaman form ubah data (edit) siswa berdasarkan ID tertentu
    public function edit($id)
    {
        $db = \Config\Database::connect();
        
        $siswa = $db->table('siswa')->where('id', $id)->get()->getRowArray();
        
        if (!$siswa) {
            return redirect()->to('/admin/siswa')->with('error', 'Data siswa tidak ditemukan.');
        }

        $data = [
            'title' => 'Edit Data Siswa',
            'siswa' => $siswa,
            'kelas' => $db->table('kelas')->get()->getResultArray()
        ];
        
        return view('siswa/edit', $data);
    }

    // Konfigurasi dibawah adalah untuk menangani proses pembaruan (update) data siswa yang tersimpan di dalam database
    public function update($id)
    {
        $db = \Config\Database::connect();
        $siswa = $db->table('siswa')->where('id', $id)->get()->getRowArray();

        if (!$siswa) {
            return redirect()->to('/admin/siswa')->with('error', 'Data siswa tidak ditemukan.');
        }

        $rules = [
            'nama_siswa' => 'required',
            'kelas_id'   => 'required',
            'jk'         => 'required'
        ];

        // Only check for unique NIS if it changed
        if ($this->request->getPost('nis') !== $siswa['nis']) {
            $rules['nis'] = 'required|is_unique[siswa.nis]';
        } else {
            $rules['nis'] = 'required';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Validasi gagal. Pastikan data diisi dengan benar dan NIS tidak duplikat.');
        }

        $data = [
            'nis'            => $this->request->getPost('nis'),
            'nama_siswa'     => $this->request->getPost('nama_siswa'),
            'kelas_id'       => $this->request->getPost('kelas_id'),
            'jk'             => $this->request->getPost('jk'),
            'no_wa_ortu'     => $this->request->getPost('no_wa_ortu'),
            'status'         => $this->request->getPost('status') ?? 'aktif',
            'skorsing_until' => $this->request->getPost('skorsing_until') ?: null,
            'updated_at'     => date('Y-m-d H:i:s'),
        ];

        // Handle Image Upload
        $cropped_image = $this->request->getPost('cropped_image');
        if (!empty($cropped_image)) {
            $image_parts = explode(";base64,", $cropped_image);
            if (count($image_parts) == 2) {
                if (!is_dir(FCPATH . 'uploads/foto/')) {
                    mkdir(FCPATH . 'uploads/foto/', 0755, true);
                }
                $image_base64 = base64_decode($image_parts[1]);
                $nama_foto = $this->request->getPost('nis') . '_' . time() . '.jpg';
                file_put_contents(FCPATH . 'uploads/foto/' . $nama_foto, $image_base64);
                $data['foto'] = $nama_foto;
                
                // Hapus foto lama jika ada
                if (!empty($siswa['foto']) && file_exists(FCPATH . 'uploads/foto/' . $siswa['foto'])) {
                    unlink(FCPATH . 'uploads/foto/' . $siswa['foto']);
                }
            }
        } else {
            $foto = $this->request->getFile('foto');
            if ($foto && $foto->isValid() && !$foto->hasMoved()) {
                if (!is_dir(FCPATH . 'uploads/foto/')) {
                    mkdir(FCPATH . 'uploads/foto/', 0755, true);
                }
                $nama_foto = $foto->getRandomName();
                $foto->move(FCPATH . 'uploads/foto/', $nama_foto);
                $data['foto'] = $nama_foto;

                if (!empty($siswa['foto']) && file_exists(FCPATH . 'uploads/foto/' . $siswa['foto'])) {
                    unlink(FCPATH . 'uploads/foto/' . $siswa['foto']);
                }
            }
        }

        $db->table('siswa')->where('id', $id)->update($data);
        return redirect()->to('/admin/siswa')->with('success', 'Data siswa berhasil diperbarui!');
    }

    public function import()
    {
        $db = \Config\Database::connect();
        $data['title'] = 'Import Data Siswa';
        $data['kelas'] = $db->table('kelas')->get()->getResultArray();

        return view('siswa/import', $data);
    }

    public function generateCSVObjectPost()
    {
        // Delete old txt files
        $files = glob(FCPATH . 'uploads/tmp/*.txt');
        if (!empty($files)) {
            foreach ($files as $item) {
                @unlink($item);
            }
        }

        $file = $this->request->getFile('file');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/tmp/', $newName);
            
            $path = FCPATH . 'uploads/tmp/' . $newName;
            $obj = $this->generateCSVObject($path);
            
            if ($obj) {
                echo json_encode([
                    'result' => 1,
                    'numberOfItems' => $obj->numberOfItems,
                    'txtFileName' => $obj->txtFileName,
                ]);
                exit();
            }
        }
        echo json_encode(['result' => 0]);
        exit();
    }

    public function importCSVItemPost()
    {
        $txtFileName = $this->request->getPost('txtFileName');
        $index = $this->request->getPost('index');
        
        $response = $this->importCSVItem($txtFileName, $index);
        
        if ($response['result'] == 1) {
            echo json_encode([
                'result' => 1,
                'siswa' => $response['data'],
                'index' => $index
            ]);
        } else {
            echo json_encode([
                'result' => 0,
                'index' => $index,
                'message' => $response['message'] ?? 'Gagal memproses data.'
            ]);
        }
        exit();
    }

    public function downloadCSVFilePost()
    {
        $submit = $this->request->getPost('submit');
        if ($submit == 'csv_siswa_template') {
            return $this->response->download(FCPATH . 'assets/file/csv_siswa_template.csv', null);
        }
    }

    // Helper functions for CSV Processing (adapted from backup model/common)
    private function generateCSVObject($filePath)
    {
        $array = [];
        $fields = [];
        $txtName = uniqid() . '.txt';
        $i = 0;
        
        $handle = fopen($filePath, 'r');
        if ($handle) {
            $firstLine = fgets($handle);
            $delimiter = (strpos($firstLine, ';') !== false) ? ';' : ',';
            rewind($handle);

            while (($row = fgetcsv($handle, 10000, $delimiter)) !== false) {
                if (empty($row) || (count($row) === 1 && trim($row[0]) === '')) {
                    continue;
                }
                
                if (empty($fields)) {
                    $fields = array_map(function($val) {
                        $clean = preg_replace('/^\xEF\xBB\xBF/', '', $val);
                        return trim(trim($clean), '"\' ');
                    }, $row);
                    continue;
                }
                
                foreach ($row as $k => $value) {
                    if (!empty($fields[$k])) {
                        $array[$i][$fields[$k]] = trim(trim($value), '"\' ');
                    }
                }
                $i++;
            }
            fclose($handle);
            
            if (!empty($array)) {
                $txtFile = fopen(FCPATH . 'uploads/tmp/' . $txtName, 'w');
                fwrite($txtFile, serialize($array));
                fclose($txtFile);
                
                $obj = new \stdClass();
                $obj->numberOfItems = count($array);
                $obj->txtFileName = $txtName;
                @unlink($filePath);
                return $obj;
            }
        }
        return false;
    }

    private function importCSVItem($txtFileName, $index)
    {
        $filePath = FCPATH . 'uploads/tmp/' . $txtFileName;
        if (!file_exists($filePath)) return ['result' => 0, 'message' => 'File temporary tidak ditemukan.'];

        $content = file_get_contents($filePath);
        $array = @unserialize($content);
        
        if (!empty($array)) {
            $i = 1;
            $db = \Config\Database::connect();
            
            foreach ($array as $item) {
                if ($i == $index) {
                    $nis = $item['nis'] ?? null;
                    $nama = $item['nama_siswa'] ?? ($item['nama'] ?? null);
                    $jk_raw = strtoupper($item['jenis_kelamin'] ?? ($item['kelamin'] ?? 'L'));
                    $kelas_nama = $item['nama_kelas'] ?? ($item['kelas'] ?? null);
                    $wa = $item['no_hp'] ?? ($item['no_wa'] ?? null);

                    if (empty($nis) || empty($nama)) return ['result' => 0, 'message' => 'NIS atau Nama Kosong.'];

                    // Parse JK
                    $jk = ($jk_raw == 'L' || $jk_raw == 'LAKI-LAKI') ? '1' : '2';

                    // Get Kelas ID
                    $kelas_res = $db->table('kelas')->where('nama_kelas', $kelas_nama)->get()->getRowArray();
                    $kelas_id = $kelas_res ? $kelas_res['id'] : null;

                    if (!$kelas_id) {
                        return [
                            'result' => 0, 
                            'message' => "Kelas/Jurusan '{$kelas_nama}' belum dibuat di sistem. Harap buat di menu Kelas terlebih dahulu."
                        ];
                    }

                    // Check duplicate
                    $exists = $db->table('siswa')->where('nis', $nis)->countAllResults();
                    if ($exists > 0) return ['result' => 0, 'message' => "NIS '{$nis}' sudah terdaftar (Duplikat)."];

                    // Generate RFID & QR (using project logic)
                    $rfid_prefix = ($jk == '1') ? 'LK' : 'PR';
                    $count = $db->table('siswa')->where('jk', $jk)->countAllResults();
                    $urutan = str_pad($count + 1, 3, '0', STR_PAD_LEFT);
                    $rfid = $rfid_prefix . '-' . date('Y') . '-' . $urutan . '-' . mt_rand(10, 99);
                    
                    $data = [
                        'nis' => $nis,
                        'nama_siswa' => $nama,
                        'kelas_id' => $kelas_id,
                        'jk' => $jk,
                        'no_wa_ortu' => $wa,
                        'rfid' => $rfid,
                        'qr_code' => $rfid,
                        'status' => 'aktif',
                        'created_at' => date('Y-m-d H:i:s'),
                        'updated_at' => date('Y-m-d H:i:s'),
                    ];

                    // Generate QR
                    $this->generateQR($rfid);

                    if ($db->table('siswa')->insert($data)) {
                        return ['result' => 1, 'data' => $data];
                    }
                    return ['result' => 0, 'message' => 'Gagal input ke database.'];
                }
                $i++;
            }
        }
        return ['result' => 0, 'message' => 'Data tidak ditemukan dalam file.'];
    }

    private function generateQR($rfid)
    {
        $publicPath = FCPATH . 'uploads/qr/';
        if (!is_dir($publicPath)) {
            mkdir($publicPath, 0755, true);
        }
        $qr_image_name = $rfid . '.jpg';
        if (class_exists(QRCode::class)) {
            $options = new QROptions([
                'version'    => 5,
                'outputType' => QRCode::OUTPUT_IMAGE_JPG,
                'eccLevel'   => QRCode::ECC_L,
            ]);
            (new QRCode($options))->render($rfid, $publicPath . $qr_image_name);
        }
    }

    // Konfigurasi dibawah adalah untuk memproses penghapusan satu data siswa beserta file foto dan QR code nya
    public function delete($id)
    {
        $db = \Config\Database::connect();
        
        // Periksa apakah data ada untuk menghapus file (opsional, tapi bagus untuk kebersihan)
        $siswa = $db->table('siswa')->where('id', $id)->get()->getRowArray();
        if ($siswa) {
            if (!empty($siswa['foto']) && file_exists(FCPATH . 'uploads/foto/' . $siswa['foto'])) {
                @unlink(FCPATH . 'uploads/foto/' . $siswa['foto']);
            }
            if (!empty($siswa['rfid']) && file_exists(FCPATH . 'uploads/qr/' . $siswa['rfid'] . '.jpg')) {
                @unlink(FCPATH . 'uploads/qr/' . $siswa['rfid'] . '.jpg');
            }
            $db->table('siswa')->delete(['id' => $id]);
        }
        
        return redirect()->to('/admin/siswa')->with('success', 'Data siswa berhasil dihapus.');
    }

    // Konfigurasi dibawah adalah untuk melakukan proses hapus data siswa secara massal dalam satu klik
    public function bulkDelete()
    {
        $ids = $this->request->getPost('student_ids');
        
        if (empty($ids) || !is_array($ids)) {
            return redirect()->back()->with('error', 'Pilih data yang ingin dihapus terlebih dahulu.');
        }

        $db = \Config\Database::connect();
        $successCount = 0;

        foreach ($ids as $id) {
            $siswa = $db->table('siswa')->where('id', $id)->get()->getRowArray();
            if ($siswa) {
                if (!empty($siswa['foto']) && file_exists(FCPATH . 'uploads/foto/' . $siswa['foto'])) {
                    @unlink(FCPATH . 'uploads/foto/' . $siswa['foto']);
                }
                if (!empty($siswa['rfid']) && file_exists(FCPATH . 'uploads/qr/' . $siswa['rfid'] . '.jpg')) {
                    @unlink(FCPATH . 'uploads/qr/' . $siswa['rfid'] . '.jpg');
                }
                if ($db->table('siswa')->delete(['id' => $id])) {
                    $successCount++;
                }
            }
        }

        return redirect()->to('/admin/siswa')->with('success', "$successCount data siswa berhasil dihapus secara massal.");
    }
}

