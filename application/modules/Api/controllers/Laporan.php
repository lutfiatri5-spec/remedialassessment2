<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan extends MX_Controller {

    public function __construct()
    {
        parent::__construct();
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Headers: Authorization, Content-Type, Accept, X-Requested-With");
        header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            http_response_code(200);
            exit;
        }
        $this->load->model('Laporan_model');
        $this->load->library('jwt');
    }

    /**
     * Helper untuk validasi JWT token dari header
     */
    private function _verify_token()
    {
        $token = $this->jwt->get_token_from_request();
        if (!$token) {
            http_response_code(401);
            echo json_encode([
                'status' => false,
                'message' => 'Token JWT tidak ditemukan. Sila masukkan token.'
            ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
            exit;
        }

        $decoded = $this->jwt->verify($token);
        if (!$decoded) {
            http_response_code(401);
            echo json_encode([
                'status' => false,
                'message' => 'Token JWT tidak valid atau sudah kadaluwarsa.'
            ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
            exit;
        }

        return $decoded; // Mengembalikan data user hasil decode
    }

    /**
     * Endpoint Statistik Kerusakan (GET /api/laporan/stats)
     */
    public function stats()
    {
        header('Content-Type: application/json; charset=utf-8');
        $user = $this->_verify_token(); // Proteksi JWT

        try {
            $stats = $this->Laporan_model->get_stats($user->id);
            http_response_code(200);
            echo json_encode([
                'status' => true,
                'message' => 'Statistik berhasil dimuat',
                'stats' => $stats
            ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
            exit;
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'status' => false,
                'message' => 'Terjadi kesalahan server: ' . $e->getMessage()
            ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
            exit;
        }
    }

    /**
     * Dispatcher Utama untuk CRUD (GET, POST, PUT, DELETE)
     * URL: /api/laporan atau /api/laporan/:id
     */
    public function handle($id = null)
    {
        header('Content-Type: application/json; charset=utf-8');
        
        // Proteksi JWT dan ambil data user login
        $user = $this->_verify_token();

        $method = $_SERVER['REQUEST_METHOD'];

        // Cek method spoofing dari FormData React / Postman (misal POST dengan _method = PUT)
        if ($method === 'POST' && $this->input->post('_method') === 'PUT') {
            $method = 'PUT';
        }

        try {
            switch ($method) {
                case 'GET':
                    if ($id) {
                        // Tampilkan detail satu data
                        $record = $this->Laporan_model->get_by_id($id);
                        if (!$record || $record->user_id != $user->id) {
                            http_response_code(404);
                            echo json_encode(['status' => false, 'message' => 'Data tidak ditemukan'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
                            exit;
                        }
                        
                        // Lampirkan URL foto lengkap untuk React
                        $record->foto_bukti_url = base_url('uploads/' . $record->foto_bukti);
                        
                        http_response_code(200);
                        echo json_encode(['status' => true, 'data' => $record], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
                    } else {
                        // Tampilkan semua data laporan milik user yang sedang login
                        $records = $this->Laporan_model->get_by_user($user->id);
                        
                        // Lampirkan URL foto lengkap untuk React
                        foreach ($records as &$row) {
                            $row->foto_bukti_url = base_url('uploads/' . $row->foto_bukti);
                        }
                        
                        http_response_code(200);
                        echo json_encode(['status' => true, 'data' => $records], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
                    }
                    exit;

                case 'POST':
                    // CREATE: Tambah Data Baru
                    $lokasi = $this->input->post('lokasi_fasilitas');
                    $waktu = $this->input->post('waktu_laporan');
                    $jumlah = (int)$this->input->post('jumlah_fasilitas_rusak');
                    $deskripsi = $this->input->post('deskripsi');

                    if (empty($lokasi) || empty($waktu)) {
                        http_response_code(400);
                        echo json_encode(['status' => false, 'message' => 'Lokasi Fasilitas dan Waktu Laporan wajib diisi'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
                        exit;
                    }

                    // Otomatisasi Status Kerusakan sesuai Soal 5
                    $status = 'Ringan';
                    if ($jumlah > 5) {
                        $status = 'Berat';
                    } elseif ($jumlah >= 3) {
                        $status = 'Sedang';
                    }

                    $insert_data = [
                        'user_id' => $user->id,
                        'lokasi_fasilitas' => htmlspecialchars($lokasi),
                        'waktu_laporan' => $waktu,
                        'jumlah_fasilitas_rusak' => $jumlah,
                        'status_kerusakan' => $status,
                        'deskripsi' => htmlspecialchars($deskripsi)
                    ];

                    // Upload File Foto Bukti
                    if (!empty($_FILES['foto_bukti']['name'])) {
                        $config['upload_path']   = './uploads/';
                        $config['allowed_types'] = 'gif|jpg|png|jpeg';
                        $config['max_size']      = 2048;
                        $config['file_name']     = 'foto_' . time() . '_' . uniqid();

                        if (!is_dir($config['upload_path'])) {
                            mkdir($config['upload_path'], 0755, true);
                        }

                        $this->load->library('upload', $config);
                        if ($this->upload->do_upload('foto_bukti')) {
                            $insert_data['foto_bukti'] = $this->upload->data('file_name');
                        } else {
                            http_response_code(400);
                            echo json_encode(['status' => false, 'message' => 'Gagal upload foto: ' . $this->upload->display_errors('', '')], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
                            exit;
                        }
                    } else {
                        http_response_code(400);
                        echo json_encode(['status' => false, 'message' => 'Foto bukti kerusakan wajib diunggah.'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
                        exit;
                    }

                    $new_id = $this->Laporan_model->insert($insert_data);
                    
                    $insert_data['id'] = $new_id;
                    $insert_data['foto_bukti_url'] = base_url('uploads/' . $insert_data['foto_bukti']);

                    http_response_code(201);
                    echo json_encode([
                        'status' => true,
                        'message' => 'Data Laporan berhasil ditambahkan',
                        'data' => $insert_data
                    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
                    exit;

                case 'PUT':
                    // UPDATE: Edit Data
                    if (!$id) {
                        http_response_code(400);
                        echo json_encode(['status' => false, 'message' => 'ID data wajib disertakan'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
                        exit;
                    }

                    $record = $this->Laporan_model->get_by_id($id);
                    if (!$record || $record->user_id != $user->id) {
                        http_response_code(403);
                        echo json_encode(['status' => false, 'message' => 'Data tidak ditemukan atau Anda tidak berhak mengubahnya'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
                        exit;
                    }

                    // Kumpulkan data input
                    $lokasi = $this->input->post('lokasi_fasilitas');
                    $waktu = $this->input->post('waktu_laporan');
                    $jumlah = $this->input->post('jumlah_fasilitas_rusak');
                    $deskripsi = $this->input->post('deskripsi');

                    $update_data = [];
                    if ($lokasi !== null) $update_data['lokasi_fasilitas'] = htmlspecialchars($lokasi);
                    if ($waktu !== null) $update_data['waktu_laporan'] = $waktu;
                    if ($jumlah !== null) {
                        $jumlah = (int)$jumlah;
                        $update_data['jumlah_fasilitas_rusak'] = $jumlah;
                        
                        $status = 'Ringan';
                        if ($jumlah > 5) $status = 'Berat';
                        elseif ($jumlah >= 3) $status = 'Sedang';
                        $update_data['status_kerusakan'] = $status;
                    }
                    if ($deskripsi !== null) $update_data['deskripsi'] = htmlspecialchars($deskripsi);

                    // Upload File Foto Baru (jika diupload)
                    if (!empty($_FILES['foto_bukti']['name'])) {
                        $config['upload_path']   = './uploads/';
                        $config['allowed_types'] = 'gif|jpg|png|jpeg';
                        $config['max_size']      = 2048;
                        $config['file_name']     = 'foto_' . time() . '_' . uniqid();

                        $this->load->library('upload', $config);
                        if ($this->upload->do_upload('foto_bukti')) {
                            // Hapus berkas lama
                            $old_file = FCPATH . 'uploads/' . $record->foto_bukti;
                            if (file_exists($old_file) && is_file($old_file)) {
                                unlink($old_file);
                            }
                            $update_data['foto_bukti'] = $this->upload->data('file_name');
                        } else {
                            http_response_code(400);
                            echo json_encode(['status' => false, 'message' => 'Gagal upload foto baru: ' . $this->upload->display_errors('', '')], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
                            exit;
                        }
                    }

                    $this->Laporan_model->update($id, $update_data);
                    http_response_code(200);
                    echo json_encode(['status' => true, 'message' => 'Data laporan berhasil diperbarui'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
                    exit;

                case 'DELETE':
                    // DELETE: Hapus Data
                    if (!$id) {
                        http_response_code(400);
                        echo json_encode(['status' => false, 'message' => 'ID data wajib disertakan'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
                        exit;
                    }

                    $record = $this->Laporan_model->get_by_id($id);
                    if (!$record || $record->user_id != $user->id) {
                        http_response_code(403);
                        echo json_encode(['status' => false, 'message' => 'Data tidak ditemukan atau Anda tidak berhak menghapusnya'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
                        exit;
                    }

                    // Hapus file fisik foto
                    $file_path = FCPATH . 'uploads/' . $record->foto_bukti;
                    if (file_exists($file_path) && is_file($file_path)) {
                        unlink($file_path);
                    }

                    $this->Laporan_model->delete($id);
                    http_response_code(200);
                    echo json_encode(['status' => true, 'message' => 'Data laporan berhasil dihapus'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
                    exit;

                default:
                    http_response_code(405);
                    echo json_encode(['status' => false, 'message' => 'Metode HTTP tidak diijinkan'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
                    exit;
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['status' => false, 'message' => 'Terjadi kesalahan server: ' . $e->getMessage()], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
            exit;
        }
    }
}
