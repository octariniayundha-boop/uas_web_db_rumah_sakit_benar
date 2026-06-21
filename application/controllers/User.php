<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->helper(array('url', 'form'));

        if (!$this->session->userdata('login')) {
            redirect('auth');
        }

        if ($this->session->userdata('role') == 'admin') {
            redirect('admin/dashboard');
        }
    }

    // AMBIL ID PASIEN
    private function get_id_pasien()
    {
        $username = $this->session->userdata('username');

        $pasien = $this->db->get_where('pasien', [
            'username' => $username
        ])->row();

        return $pasien ? $pasien->id_pasien : null;
    }

    // DASHBOARD
    public function index()
    {
        $this->load->view('user/dashboard');
    }

    // FORM + SIMPAN DATA
    public function form()
    {
        if ($this->input->post('submit')) {

            $id_pasien = $this->get_id_pasien();

            $data = [
                'id_pasien' => $id_pasien,
                'id_dokter' => $this->input->post('id_dokter'),
                'keluhan_penyakit' => $this->input->post('keluhan'),
                'tanggal_kunjungan' => $this->input->post('tanggal_kunjungan'),
                'jam_kunjungan' => $this->input->post('jam_kunjungan'),
                'status' => 'dalam proses'
            ];

            $this->db->insert('pendaftaran', $data);

            redirect('user/status');
        }

        $data['list_dokter'] = $this->db->get('dokter')->result();

        $data['pasien'] = $this->db->get_where('pasien', [
            'username' => $this->session->userdata('username')
        ])->row();

        $this->load->view('user/form', $data);
    }

    // STATUS PENDAFTARAN
    public function status()
    {
        $id_pasien = $this->get_id_pasien();

        if ($id_pasien) {

            $this->db->select('*');
            $this->db->from('pendaftaran');
            $this->db->where('id_pasien', $id_pasien);
            $this->db->order_by('tanggal_daftar', 'DESC');

            $data['data'] = $this->db->get()->result();

        } else {
            $data['data'] = [];
        }

        $this->load->view('user/status', $data);
    }
}