<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_dokter extends CI_Model {
    public function count_all() {
        return $this->db->count_all('dokter');
    }
}