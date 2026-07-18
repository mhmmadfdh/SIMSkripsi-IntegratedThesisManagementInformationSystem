<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->_check_role('admin');
        $this->load->model('Mahasiswa_model');
        $this->load->model('Dosen_model');
        $this->load->model('Pengajuan_model');
        $this->load->model('Arsip_model');
    }

    public function index()
    {
        $data['title'] = 'Laporan & Dokumen - SIMSKRIP';
        $data['user'] = $this->session->userdata();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('admin/laporan/index', $data);
        $this->load->view('templates/footer');
    }

    public function generate_mahasiswa()
    {
        $format = $this->input->post('format');
        $mahasiswa = $this->Mahasiswa_model->get_all();

        if ($format == 'excel') {
            $this->_export_excel_mahasiswa($mahasiswa);
        } else {
            // PDF output via browser print or simple HTML view for printing
            $data['title'] = 'Laporan Data Mahasiswa';
            $data['data'] = $mahasiswa;
            $this->load->view('admin/laporan/print_mahasiswa', $data);
        }
    }

    public function generate_skripsi()
    {
        $format = $this->input->post('format');
        $tahun = $this->input->post('tahun');
        
        $this->db->select('arsip_skripsi.*, mahasiswa.nama, mahasiswa.nim');
        $this->db->from('arsip_skripsi');
        $this->db->join('mahasiswa', 'mahasiswa.id = arsip_skripsi.mahasiswa_id');
        if ($tahun) $this->db->where('arsip_skripsi.tahun_lulus', $tahun);
        $arsip = $this->db->get()->result();

        if ($format == 'excel') {
            $this->_export_excel_skripsi($arsip);
        } else {
            $data['title'] = 'Laporan Arsip Skripsi Tahun ' . ($tahun ? $tahun : 'Semua');
            $data['data'] = $arsip;
            $this->load->view('admin/laporan/print_skripsi', $data);
        }
    }

    // Helper method for Excel generation (CSV format for simplicity without heavy library dependency)
    private function _export_excel_mahasiswa($data)
    {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=laporan_mahasiswa.csv');
        $output = fopen('php://output', 'w');
        fputcsv($output, ['NIM', 'Nama', 'Angkatan', 'Prodi', 'Status']);
        foreach($data as $m) {
            fputcsv($output, [$m->nim, $m->nama, $m->angkatan, $m->prodi, str_replace('_', ' ', $m->status_skripsi)]);
        }
        fclose($output);
    }

    private function _export_excel_skripsi($data)
    {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=laporan_arsip_skripsi.csv');
        $output = fopen('php://output', 'w');
        fputcsv($output, ['Tahun', 'NIM', 'Nama', 'Judul', 'Pembimbing 1', 'Pembimbing 2']);
        foreach($data as $a) {
            fputcsv($output, [$a->tahun_lulus, $a->nim, $a->nama, $a->judul, $a->dosen_pembimbing1, $a->dosen_pembimbing2]);
        }
        fclose($output);
    }

    // --- GENERATE SURAT & DOKUMEN ---

    public function surat_persetujuan($id)
    {
        $this->db->select('pengajuan_judul.*, mahasiswa.nama, mahasiswa.nim, mahasiswa.prodi, d1.nama as dosbing1, d2.nama as dosbing2');
        $this->db->from('pengajuan_judul');
        $this->db->join('mahasiswa', 'mahasiswa.id = pengajuan_judul.mahasiswa_id');
        $this->db->join('dosen d1', 'd1.id = pengajuan_judul.dosen_pembimbing1_id', 'left');
        $this->db->join('dosen d2', 'd2.id = pengajuan_judul.dosen_pembimbing2_id', 'left');
        $this->db->where('pengajuan_judul.id', $id);
        $data['p'] = $this->db->get()->row();

        if(!$data['p']) show_404();

        $data['title'] = 'Surat Persetujuan Judul Skripsi';
        $this->load->view('admin/laporan/surat_persetujuan', $data);
    }

    public function berita_acara($id)
    {
        $this->db->select('pendaftaran_ujian.*, mahasiswa.nama, mahasiswa.nim, mahasiswa.prodi, jadwal_ujian.tanggal, jadwal_ujian.waktu_mulai, jadwal_ujian.ruangan');
        $this->db->from('pendaftaran_ujian');
        $this->db->join('mahasiswa', 'mahasiswa.id = pendaftaran_ujian.mahasiswa_id');
        $this->db->join('jadwal_ujian', 'jadwal_ujian.pendaftaran_id = pendaftaran_ujian.id', 'left');
        $this->db->where('pendaftaran_ujian.id', $id);
        $data['u'] = $this->db->get()->row();

        if(!$data['u']) show_404();

        $data['title'] = 'Berita Acara ' . strtoupper($data['u']->jenis);
        $this->load->view('admin/laporan/berita_acara', $data);
    }
}
