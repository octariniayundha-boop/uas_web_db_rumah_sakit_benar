<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pasien extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->helper(array('url','form')); // FIX site_url & form

        // Hanya admin yang boleh mengelola data pasien
        if(!$this->session->userdata('login') || $this->session->userdata('role') != 'admin'){
            $this->session->set_flashdata('error', 'Silahkan login sebagai admin terlebih dahulu');
            redirect('auth');
        }
    }

    // =====================
    // LIST PASIEN
    // =====================
    public function index()
    {
        $data['pasien'] = $this->db->get('pasien')->result();
        $this->load->view('pasien/index', $data);
    }

    // =====================
    // FORM EDIT
    // =====================
    public function edit($id)
    {
        $data['pasien'] = $this->db
            ->where('id_pasien', $id)
            ->get('pasien')
            ->row();

        $this->load->view('pasien/edit', $data);
    }

    // =====================
    // UPDATE DATA
    // =====================
    public function update()
    {
        // DEBUG (kalau error aktifkan ini dulu)
        // echo "<pre>"; print_r($_POST); die;

        $id = $this->input->post('id_pasien');

        $data = [
            'nama_pasien'   => $this->input->post('nama_pasien'),
            'tanggal_lahir' => $this->input->post('tanggal_lahir'),
            'alamat'        => $this->input->post('alamat'),
            'no_telepon'    => $this->input->post('no_telepon')
        ];

        $this->db->where('id_pasien', $id);
        $this->db->update('pasien', $data);

        redirect('pasien');
    }

    // =====================
    // TAMBAH
    // =====================
    public function tambah()
    {
        $data['list_dokter'] = $this->db->get('dokter')->result();
        $this->load->view('pasien/tambah', $data);
    }

    // =====================
    // SIMPAN
    // =====================
    public function simpan()
    {
        $data = [
            'nama_pasien'   => $this->input->post('nama_pasien'),
            'tanggal_lahir' => $this->input->post('tanggal_lahir'),
            'alamat'        => $this->input->post('alamat'),
            'no_telepon'    => $this->input->post('no_telepon')
        ];

        $this->db->insert('pasien', $data);

        redirect('pasien');
    }

    // =====================
    // HAPUS
    // =====================
    public function hapus($id)
    {
        $this->db->where('id_pasien', $id);
        $this->db->delete('pasien');

        redirect('pasien');
    }
}