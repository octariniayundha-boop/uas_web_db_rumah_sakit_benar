<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_pendaftaran extends CI_Model {

    // Menghitung total seluruh pendaftaran
    public function count_all() {
        return $this->db->count_all('pendaftaran');
    }

    // Menghitung berdasarkan status (dalam proses, disetujui, ditolak)
    public function count_by_status($status) {
        $this->db->where('status', $status);
        return $this->db->count_all_results('pendaftaran');
    }
    
    // Mengambil semua data pendaftaran digabung dengan data dokter
    public function get_all_pendaftaran() {
        $this->db->select('pendaftaran.*, dokter.nama_dokter, dokter.spesialis');
        $this->db->from('pendaftaran');
        
        // BAGIAN INI YANG DIUBAH: dokter.id diganti menjadi dokter.id_dokter
        $this->db->join('dokter', 'pendaftaran.id_dokter = dokter.id_dokter', 'left'); 
        
        $this->db->order_by('pendaftaran.tanggal_daftar', 'DESC');
        return $this->db->get()->result_array();
    }

    // Fungsi untuk simpan data dari form web
    public function insert_pendaftaran($data) {
        return $this->db->insert('pendaftaran', $data);
    }
}