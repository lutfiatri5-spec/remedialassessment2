<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan extends MX_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Laporan_model');
        $this->load->library('session');
        $this->load->helper(['url', 'form']);

        // Proteksi Halaman: Wajib login
        if (!$this->session->userdata('user_id')) {
            $this->session->set_flashdata('error', 'Anda harus masuk terlebih dahulu.');
            redirect('auth/login');
        }
    }

    // 1. Tampilkan List Laporan milik user yang login
    public function index()
    {
        $user_id = $this->session->userdata('user_id');
        $data['records'] = $this->Laporan_model->get_by_user($user_id);
        $this->load->view('laporan/list', $data);
    }

    // 2. Tambah Laporan Baru
    public function tambah()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $lokasi = $this->input->post('lokasi_fasilitas');
            $waktu = $this->input->post('waktu_laporan');
            $jumlah = (int)$this->input->post('jumlah_fasilitas_rusak');
            $deskripsi = $this->input->post('deskripsi');

            if (empty($lokasi) || empty($waktu)) {
                $this->session->set_flashdata('error', 'Lokasi fasilitas dan Waktu laporan wajib diisi.');
                redirect('laporan/tambah');
            }

            // Hitung status kerusakan otomatis:
            // 1-2 -> Ringan
            // 3-5 -> Sedang
            // >5  -> Berat
            $status = 'Ringan';
            if ($jumlah > 5) {
                $status = 'Berat';
            } elseif ($jumlah >= 3) {
                $status = 'Sedang';
            }

            $simpan_data = [
                'user_id' => $this->session->userdata('user_id'),
                'lokasi_fasilitas' => htmlspecialchars($lokasi),
                'waktu_laporan' => $waktu,
                'jumlah_fasilitas_rusak' => $jumlah,
                'status_kerusakan' => $status,
                'deskripsi' => htmlspecialchars($deskripsi)
            ];

            // Proses Upload Foto Bukti
            if (!empty($_FILES['foto_bukti']['name'])) {
                $config['upload_path']   = './uploads/';
                $config['allowed_types'] = 'gif|jpg|png|jpeg';
                $config['max_size']      = 2048; // 2MB
                $config['file_name']     = 'foto_' . time() . '_' . uniqid();
                
                if (!is_dir($config['upload_path'])) {
                    mkdir($config['upload_path'], 0755, true);
                }

                $this->load->library('upload', $config);
                if ($this->upload->do_upload('foto_bukti')) {
                    $simpan_data['foto_bukti'] = $this->upload->data('file_name');
                } else {
                    $this->session->set_flashdata('error', 'Gagal upload foto: ' . $this->upload->display_errors('', ''));
                    redirect('laporan/tambah');
                }
            } else {
                $this->session->set_flashdata('error', 'Foto bukti kerusakan wajib diunggah.');
                redirect('laporan/tambah');
            }

            $this->Laporan_model->insert($simpan_data);
            $this->session->set_flashdata('sukses', 'Laporan kerusakan berhasil ditambahkan!');
            redirect('laporan');
        }

        $this->load->view('laporan/form');
    }

    // 3. Edit Laporan
    public function edit($id)
    {
        $record = $this->Laporan_model->get_by_id($id);
        if (!$record || $record->user_id != $this->session->userdata('user_id')) {
            $this->session->set_flashdata('error', 'Laporan tidak ditemukan atau Anda tidak memiliki akses.');
            redirect('laporan');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $lokasi = $this->input->post('lokasi_fasilitas');
            $waktu = $this->input->post('waktu_laporan');
            $jumlah = (int)$this->input->post('jumlah_fasilitas_rusak');
            $deskripsi = $this->input->post('deskripsi');

            if (empty($lokasi) || empty($waktu)) {
                $this->session->set_flashdata('error', 'Lokasi fasilitas dan Waktu laporan wajib diisi.');
                redirect('laporan/edit/' . $id);
            }

            // Hitung status kerusakan otomatis:
            // 1-2 -> Ringan
            // 3-5 -> Sedang
            // >5  -> Berat
            $status = 'Ringan';
            if ($jumlah > 5) {
                $status = 'Berat';
            } elseif ($jumlah >= 3) {
                $status = 'Sedang';
            }

            $update_data = [
                'lokasi_fasilitas' => htmlspecialchars($lokasi),
                'waktu_laporan' => $waktu,
                'jumlah_fasilitas_rusak' => $jumlah,
                'status_kerusakan' => $status,
                'deskripsi' => htmlspecialchars($deskripsi)
            ];

            // Proses Upload Foto Baru jika ada
            if (!empty($_FILES['foto_bukti']['name'])) {
                $config['upload_path']   = './uploads/';
                $config['allowed_types'] = 'gif|jpg|png|jpeg';
                $config['max_size']      = 2048;
                $config['file_name']     = 'foto_' . time() . '_' . uniqid();

                $this->load->library('upload', $config);
                if ($this->upload->do_upload('foto_bukti')) {
                    // Hapus foto bukti lama dari disk
                    $old_file = FCPATH . 'uploads/' . $record->foto_bukti;
                    if (file_exists($old_file) && is_file($old_file)) {
                        unlink($old_file);
                    }
                    
                    $update_data['foto_bukti'] = $this->upload->data('file_name');
                } else {
                    $this->session->set_flashdata('error', 'Gagal upload foto baru: ' . $this->upload->display_errors('', ''));
                    redirect('laporan/edit/' . $id);
                }
            }

            $this->Laporan_model->update($id, $update_data);
            $this->session->set_flashdata('sukses', 'Laporan kerusakan berhasil diperbarui!');
            redirect('laporan');
        }

        $data['record'] = $record;
        $this->load->view('laporan/form', $data);
    }

    // 4. Hapus Laporan
    public function hapus($id)
    {
        $record = $this->Laporan_model->get_by_id($id);
        if (!$record || $record->user_id != $this->session->userdata('user_id')) {
            $this->session->set_flashdata('error', 'Laporan tidak ditemukan atau Anda tidak memiliki akses.');
            redirect('laporan');
        }

        // Hapus file foto dari server
        $file_path = FCPATH . 'uploads/' . $record->foto_bukti;
        if (file_exists($file_path) && is_file($file_path)) {
            unlink($file_path);
        }

        $this->Laporan_model->delete($id);
        $this->session->set_flashdata('sukses', 'Laporan kerusakan berhasil dihapus!');
        redirect('laporan');
    }
}
