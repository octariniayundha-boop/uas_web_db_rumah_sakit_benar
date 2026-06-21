<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dokter extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        // Cek login
        if(!$this->session->userdata('login') || $this->session->userdata('role') != 'admin'){
            redirect('auth');
        }

        // Load database
        $this->load->database();
    }

    public function index()
    {
        $data['dokter'] = $this->db->get('dokter')->result();

        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('dokter/index', $data);
        $this->load->view('templates/footer');
    }

    public function tambah()
    {
        if($this->input->post()){

            $data = [
                'nama_dokter'    => $this->input->post('nama_dokter', TRUE),
                'spesialis'      => $this->input->post('spesialis', TRUE),
                'jadwal_praktek' => $this->input->post('jadwal_praktek', TRUE),
                'no_telepon'     => $this->input->post('no_telepon', TRUE)
            ];

            $this->db->insert('dokter', $data);

            $this->session->set_flashdata(
                'success',
                'Data dokter berhasil ditambahkan'
            );

            redirect('dokter');
        }

        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('dokter/tambah');
        $this->load->view('templates/footer');
    }

    public function edit($id_dokter)
    {
        $data['dokter'] = $this->db->get_where(
            'dokter',
            ['id_dokter' => $id_dokter]
        )->row();

        if(!$data['dokter']){
            show_404();
        }

        if($this->input->post()){

            $update = [
                'nama_dokter'    => $this->input->post('nama_dokter', TRUE),
                'spesialis'      => $this->input->post('spesialis', TRUE),
                'jadwal_praktek' => $this->input->post('jadwal_praktek', TRUE),
                'no_telepon'     => $this->input->post('no_telepon', TRUE)
            ];

            $this->db->where('id_dokter', $id_dokter);
            $this->db->update('dokter', $update);

            $this->session->set_flashdata(
                'success',
                'Data dokter berhasil diubah'
            );

            redirect('dokter');
        }

        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('dokter/edit', $data);
        $this->load->view('templates/footer');
    }

    public function hapus($id_dokter)
    {
        $cek = $this->db->get_where(
            'dokter',
            ['id_dokter' => $id_dokter]
        )->row();

        if(!$cek){
            show_404();
        }

        $this->db->where('id_dokter', $id_dokter);
        $this->db->delete('dokter');

        $this->session->set_flashdata(
            'success',
            'Data dokter berhasil dihapus'
        );

        redirect('dokter');
    }
}