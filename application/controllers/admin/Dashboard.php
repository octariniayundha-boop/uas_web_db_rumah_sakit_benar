<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        if(!$this->session->userdata('login') || $this->session->userdata('role') != 'admin'){
            redirect('auth');
        }
    }

   public function index()
{
    $data['title'] = 'Dashboard Rumah Sakit';

    $data['jumlah_dokter']      = $this->db->count_all('dokter');
    $data['jumlah_pasien']      = $this->db->count_all('pasien');
    $data['jumlah_obat']        = $this->db->count_all('obat');
    $data['jumlah_pendaftaran'] = $this->db->count_all('pendaftaran');
    $data['jumlah_rekammedis']  = $this->db->count_all('rekam_medis');

    $data['dokter'] = $this->db
        ->limit(5)
        ->get('dokter')
        ->result();

    $data['pasien'] = $this->db
        ->limit(5)
        ->get('pasien')
        ->result();

    $this->load->view('templates/header',$data);
    $this->load->view('templates/sidebar');
    $this->load->view('templates/topbar');
    $this->load->view('dashboard/index',$data);
    $this->load->view('templates/footer');
}
}