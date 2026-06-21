<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->helper('url');

        // proteksi admin
        if ($this->session->userdata('role') != 'admin') {
            redirect('auth');
        }
    }

    // =====================
    // DASHBOARD PENDAFTARAN
    // =====================
    public function pendaftaran()
    {
        $this->db->select('
            pendaftaran.*,
            pasien.nama_pasien,
            dokter.nama_dokter,
            dokter.spesialis
        ');

        $this->db->from('pendaftaran');
        $this->db->join('pasien', 'pasien.id_pasien = pendaftaran.id_pasien', 'left');
        $this->db->join('dokter', 'dokter.id_dokter = pendaftaran.id_dokter', 'left');
        $this->db->order_by('pendaftaran.tanggal_daftar', 'DESC');

        $data['data'] = $this->db->get()->result();

        $this->load->view('admin/pendaftaran', $data);
    }
}