<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan_model extends CI_Model {

    private $table = 'laporan';

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_all()
    {
        $this->db->order_by('waktu_laporan', 'DESC');
        return $this->db->get($this->table)->result();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where($this->table, ['id' => $id])->row();
    }

    public function get_by_user($user_id)
    {
        $this->db->where('user_id', $user_id);
        $this->db->order_by('waktu_laporan', 'DESC');
        return $this->db->get($this->table)->result();
    }

    public function get_by_user_limit($user_id, $limit)
    {
        $this->db->where('user_id', $user_id);
        $this->db->order_by('waktu_laporan', 'DESC');
        $this->db->limit($limit);
        return $this->db->get($this->table)->result();
    }

    public function insert($data)
    {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function update($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }

    public function delete($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete($this->table);
    }

    public function get_stats($user_id)
    {
        $this->db->where('user_id', $user_id);
        $total = $this->db->count_all_results($this->table);
        
        $this->db->where('user_id', $user_id);
        $this->db->where('status_kerusakan', 'Ringan');
        $ringan = $this->db->count_all_results($this->table);
        
        $this->db->where('user_id', $user_id);
        $this->db->where('status_kerusakan', 'Sedang');
        $sedang = $this->db->count_all_results($this->table);
        
        $this->db->where('user_id', $user_id);
        $this->db->where('status_kerusakan', 'Berat');
        $berat = $this->db->count_all_results($this->table);

        return [
            'total' => $total,
            'Ringan' => $ringan,
            'Sedang' => $sedang,
            'Berat' => $berat
        ];
    }
}
