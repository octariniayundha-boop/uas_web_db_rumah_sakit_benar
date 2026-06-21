<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->helper('url');
        
        // Proteksi: Jika belum login atau role-nya BUKAN user, tendang balik ke halaman login
        if(!$this->session->userdata('login') || $this->session->userdata('role') != 'user'){
            $this->session->set_flashdata('error', 'Silahkan login sebagai user terlebih dahulu');
            redirect('auth');
        }
    }

    public function index()
    {
        // Memanggil file view yang berada di folder: application/views/user/dashboard_user.php
        $this->load->view('user/dashboard');
    }
}