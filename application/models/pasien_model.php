<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pasien_model extends CI_Model {

    private $table = 'pasien';

    // Ambil semua data pasien
    public function get_all()
    {
        return $this->db->get($this->table)->result();
    }

    // Ambil data pasien berdasarkan ID
    public function get_by_id($id)
    {
        return $this->db->get_where($this->table, ['id_pasien' => $id])->row();
    }

    // Tambah data pasien
    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    // Update data pasien
    public function update($id, $data)
    {
        $this->db->where('id_pasien', $id);
        return $this->db->update($this->table, $data);
    }

    // Hapus data pasien
    public function delete($id)
    {
        $this->db->where('id_pasien', $id);
        return $this->db->delete($this->table);
    }

    // Hitung total pasien
    public function count_all()
    {
        return $this->db->count_all($this->table);
    }
}