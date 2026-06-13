<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends MX_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Laporan_model');
        $this->load->library('session');
        $this->load->helper(['url']);

        // Proteksi Halaman: Wajib login
        if (!$this->session->userdata('user_id')) {
            $this->session->set_flashdata('error', 'Anda harus masuk terlebih dahulu.');
            redirect('auth/login');
        }
    }

    public function index()
    {
        $user_id = $this->session->userdata('user_id');
        
        // Ambil data statistik kerusakan milik user
        $data['stats'] = $this->Laporan_model->get_stats($user_id);
        
        // Ambil 5 data laporan terbaru milik user
        $data['records'] = $this->Laporan_model->get_by_user_limit($user_id, 5);
        
        $this->load->view('dashboard', $data);
    }
}
