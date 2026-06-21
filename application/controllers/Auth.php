<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->library('session');
        $this->load->helper(array('url','form'));
        $this->load->model('Auth_model');
    }

    public function index()
    {
        $this->load->view('auth/login');
    }

    public function proses()
    {
        $username = trim($this->input->post('username'));
        $password = trim($this->input->post('password'));

        if($username == '' || $password == ''){
            $this->session->set_flashdata('error','Username dan Password wajib diisi');
            redirect('auth');
            return;
        }

        // LOGIN CEK DATABASE USERS
        $user = $this->Auth_model->cek_login($username, $password);

        if($user){

            // SESSION FIX
            $this->session->set_userdata([
                'id' => $user->id,
                'username' => $user->username,
                'nama' => $user->nama,
                'role' => $user->role,
                'login' => TRUE
            ]);

            // REDIRECT BERDASARKAN ROLE
            if($user->role == 'admin'){
                redirect('admin/dashboard');
            } else {
                redirect('user'); // Melempar ke Controller User.php
            }

        } else {
            $this->session->set_flashdata('error','Username atau Password salah');
            redirect('auth');
        }
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth');
    }
}