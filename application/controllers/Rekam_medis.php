<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Rekam_medis extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        // Hanya admin yang boleh mengelola rekam medis
        if(!$this->session->userdata('login') || $this->session->userdata('role') != 'admin'){
            $this->session->set_flashdata('error', 'Silahkan login sebagai admin terlebih dahulu');
            redirect('auth');
        }
    }

    // =========================
    // TAMPIL DATA
    // =========================
    public function index()
    {
        $this->db->select('rekam_medis.*, pasien.nama_pasien, dokter.nama_dokter');
        $this->db->from('rekam_medis');
        $this->db->join('pasien','pasien.id_pasien = rekam_medis.id_pasien','left');
        $this->db->join('dokter','dokter.id_dokter = rekam_medis.id_dokter','left');

        $data['rekam'] = $this->db->get()->result();

        $this->load->view('rekam_medis/index', $data);
    }

    // =========================
    // FORM TAMBAH
    // =========================
    public function tambah()
    {
        $data['pasien'] = $this->db->get('pasien')->result();
        $data['dokter'] = $this->db->get('dokter')->result();

        $this->load->view('rekam_medis/tambah', $data);
    }

    // =========================
    // SIMPAN
    // =========================
    public function simpan()
    {
        $data = [
            'id_pasien' => $this->input->post('id_pasien'),
            'id_dokter' => $this->input->post('id_dokter'),
            'tanggal'   => $this->input->post('tanggal'),
            'keluhan'   => $this->input->post('keluhan'),
            'diagnosa'  => $this->input->post('diagnosa'),
            'tindakan'  => $this->input->post('tindakan')
        ];

        $this->db->insert('rekam_medis', $data);

        redirect('rekam_medis');
    }
}