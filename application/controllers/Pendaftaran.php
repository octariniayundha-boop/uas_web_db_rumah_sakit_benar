<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pendaftaran extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        // Hanya admin yang boleh mengelola pendaftaran
        if(!$this->session->userdata('login') || $this->session->userdata('role') != 'admin'){
            $this->session->set_flashdata('error', 'Silahkan login sebagai admin terlebih dahulu');
            redirect('auth');
        }
    }

    // =========================
    // LIST DATA
    // =========================
    public function index()
    {
        $this->db->select('
            pendaftaran.*,
            pasien.nama_pasien,
            dokter.nama_dokter
        ');

        $this->db->from('pendaftaran');
        $this->db->join('pasien', 'pasien.id_pasien = pendaftaran.id_pasien', 'left');
        $this->db->join('dokter', 'dokter.id_dokter = pendaftaran.id_dokter', 'left');
        $this->db->order_by('pendaftaran.tanggal_daftar', 'DESC');

        $data['pendaftaran'] = $this->db->get()->result();

        $this->load->view('pendaftaran/index', $data);
    }

    // =========================
    // FORM TAMBAH
    // =========================
    public function tambah()
    {
        $data['pasien'] = $this->db->get('pasien')->result();
        $data['dokter'] = $this->db->get('dokter')->result();

        $this->load->view('pendaftaran/tambah', $data);
    }

    // =========================
    // SIMPAN
    // =========================
    public function simpan()
    {
        $data = [
            'id_pasien'        => $this->input->post('id_pasien'),
            'id_dokter'        => $this->input->post('id_dokter'),
            'keluhan_penyakit' => $this->input->post('keluhan_penyakit'),
            'tanggal_kunjungan'=> $this->input->post('tanggal_kunjungan'),
            'status'           => 'dalam proses',
            'tanggal_daftar'   => date('Y-m-d H:i:s')
        ];

        $this->db->insert('pendaftaran', $data);

        redirect('pendaftaran');
    }

    // =========================
    // EDIT
    // =========================
    public function edit($id)
    {
        $this->db->where('id_pendaftaran', $id);
        $data['pendaftaran'] = $this->db->get('pendaftaran')->row();

        $data['pasien'] = $this->db->get('pasien')->result();
        $data['dokter'] = $this->db->get('dokter')->result();

        $this->load->view('pendaftaran/edit', $data);
    }

    // =========================
    // UPDATE (FIX AMAN)
    // =========================
    public function update()
    {
        $id = $this->input->post('id_pendaftaran');

        $data = [
            'id_pasien'        => $this->input->post('id_pasien'),
            'id_dokter'        => $this->input->post('id_dokter'),
            'keluhan_penyakit' => $this->input->post('keluhan_penyakit'),
            'tanggal_kunjungan'=> $this->input->post('tanggal_kunjungan')
        ];

        $this->db->where('id_pendaftaran', $id);
        $this->db->update('pendaftaran', $data);

        redirect('pendaftaran');
    }

    // =========================
    // SETUJUI
    // =========================
    public function setujui($id)
    {
        $this->db->where('id_pendaftaran', $id);
        $this->db->update('pendaftaran', ['status' => 'Disetujui']);

        redirect('pendaftaran');
    }

    // =========================
    // TOLAK
    // =========================
    public function tolak($id)
    {
        $this->db->where('id_pendaftaran', $id);
        $this->db->update('pendaftaran', ['status' => 'Ditolak']);

        redirect('pendaftaran');
    }

    // =========================
    // HAPUS
    // =========================
    public function hapus($id)
    {
        $this->db->where('id_pendaftaran', $id);
        $this->db->delete('pendaftaran');

        redirect('pendaftaran');
    }
}