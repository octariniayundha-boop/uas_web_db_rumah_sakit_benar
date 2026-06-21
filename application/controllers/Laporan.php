<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        // Hanya admin yang boleh melihat laporan
        if(!$this->session->userdata('login') || $this->session->userdata('role') != 'admin'){
            $this->session->set_flashdata('error', 'Silahkan login sebagai admin terlebih dahulu');
            redirect('auth');
        }
    }

    // =========================
    // DASHBOARD LAPORAN
    // =========================
    public function index()
    {
        // data tabel laporan (opsional kalau kamu simpan history)
        $data['laporan'] = $this->db->get('laporan')->result();

        // total pendaftaran
        $data['total_daftar'] = $this->db->count_all('pendaftaran');

        // total diterima
        $this->db->where('status', 'disetujui');
        $data['total_diterima'] = $this->db->count_all_results('pendaftaran');

        // total ditolak
        $this->db->where('status', 'ditolak');
        $data['total_ditolak'] = $this->db->count_all_results('pendaftaran');

        $this->load->view('laporan/index', $data);
    }

    // =========================
    // EXPORT CSV
    // =========================
    public function export_csv()
    {
        $data = $this->db->get('pendaftaran')->result();

        header("Content-type: text/csv");
        header("Content-Disposition: attachment; filename=laporan_pendaftaran.csv");

        $output = fopen("php://output", "w");

        fputcsv($output, ["No","ID Pasien","Status","Tanggal Kunjungan"]);

        $no = 1;
        foreach ($data as $row) {
            fputcsv($output, [
                $no++,
                $row->id_pasien,
                $row->status,
                $row->tanggal_kunjungan
            ]);
        }

        fclose($output);
        exit;
    }

    // =========================
    // EXPORT / CETAK PDF
    // Catatan: library Dompdf di folder third_party belum lengkap
    // (dependency-nya belum di-composer install), jadi supaya TIDAK
    // error di server, laporan dicetak lewat halaman print-friendly.
    // Tinggal klik Ctrl+P / Cmd+P di halaman ini lalu pilih
    // "Save as PDF" untuk menyimpan sebagai file PDF.
    // =========================
    public function export_pdf()
    {
        $this->db->select('pendaftaran.*, pasien.nama_pasien, dokter.nama_dokter');
        $this->db->from('pendaftaran');
        $this->db->join('pasien', 'pasien.id_pasien = pendaftaran.id_pasien', 'left');
        $this->db->join('dokter', 'dokter.id_dokter = pendaftaran.id_dokter', 'left');
        $this->db->order_by('pendaftaran.tanggal_daftar', 'DESC');

        $data['pendaftaran'] = $this->db->get()->result();

        $this->load->view('laporan/pdf', $data);
    }
}