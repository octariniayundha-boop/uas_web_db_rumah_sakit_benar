<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Obat extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('url');

        // Hanya admin yang boleh mengelola data obat
        if(!$this->session->userdata('login') || $this->session->userdata('role') != 'admin'){
            $this->session->set_flashdata('error', 'Silahkan login sebagai admin terlebih dahulu');
            redirect('auth');
        }
    }

    // =====================
    // LIST OBAT
    // =====================
    public function index()
    {
        $data['obat'] = $this->db->get('obat')->result();
        $this->load->view('obat/index', $data);
    }

    // =====================
    // FORM TAMBAH
    // =====================
    public function tambah()
    {
        $this->load->view('obat/tambah');
    }

    // =====================
    // SIMPAN
    // =====================
    public function simpan()
    {
        $data = [
            'nama_obat' => $this->input->post('nama_obat'),
            'stok'      => $this->input->post('stok'),
            'harga'     => $this->input->post('harga')
        ];

        $this->db->insert('obat', $data);
        redirect('obat');
    }

    // =====================
    // EDIT
    // =====================
    public function edit($id)
    {
        $data['obat'] = $this->db->where('id_obat', $id)->get('obat')->row();
        $this->load->view('obat/edit', $data);
    }

    // =====================
    // UPDATE
    // =====================
    public function update()
    {
        $id = $this->input->post('id_obat');

        $data = [
            'nama_obat' => $this->input->post('nama_obat'),
            'stok'      => $this->input->post('stok'),
            'harga'     => $this->input->post('harga')
        ];

        $this->db->where('id_obat', $id);
        $this->db->update('obat', $data);

        redirect('obat');
    }

    // =====================
    // HAPUS
    // =====================
    public function hapus($id)
    {
        $this->db->where('id_obat', $id);
        $this->db->delete('obat');

        redirect('obat');
    }
}