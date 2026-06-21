<?php
class Rekam_medis_model extends CI_Model
{
    public function get_all()
    {
        return $this->db
            ->select('rekam_medis.*, pasien.nama_pasien, dokter.nama_dokter')
            ->from('rekam_medis')
            ->join('pasien', 'pasien.id_pasien = rekam_medis.id_pasien')
            ->join('dokter', 'dokter.id_dokter = rekam_medis.id_dokter')
            ->get()
            ->result();
    }

    public function insert($data)
    {
        return $this->db->insert('rekam_medis', $data);
    }

    public function get_by_id($id)
    {
        return $this->db->get_where('rekam_medis', [
            'id_rekam' => $id
        ])->row();
    }

    public function update($id, $data)
    {
        $this->db->where('id_rekam', $id);
        return $this->db->update('rekam_medis', $data);
    }

    public function delete($id)
    {
        $this->db->where('id_rekam', $id);
        return $this->db->delete('rekam_medis');
    }
}