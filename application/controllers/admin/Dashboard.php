<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->_check_role(['admin']);
        $this->load->model('Dashboard_model');
    }

    public function index()
    {
        $data['title'] = 'Dashboard Admin - SIMSKRIP';
        $data['page'] = 'dashboard';

        // Statistik
        $data['total_mahasiswa'] = $this->Dashboard_model->count_mahasiswa();
        $data['total_dosen'] = $this->Dashboard_model->count_dosen();
        $data['pengajuan_pending'] = $this->Dashboard_model->count_pengajuan_pending();
        $data['pengajuan_disetujui'] = $this->Dashboard_model->count_pengajuan_disetujui();
        $data['pendaftaran_pending'] = $this->Dashboard_model->count_pendaftaran_pending();
        $data['skripsi_selesai'] = $this->Dashboard_model->count_skripsi_selesai();
        $data['ujian_hari_ini'] = $this->db->where('tanggal', date('Y-m-d'))->count_all_results('jadwal_ujian');

        // Chart data
        $data['status_distribution'] = $this->Dashboard_model->get_status_distribution();
        $data['monthly_stats'] = $this->Dashboard_model->get_monthly_stats();
        $data['beban_dosen'] = $this->Dashboard_model->get_beban_dosen();

        // Aktivitas terbaru
        $data['recent_activities'] = $this->Dashboard_model->get_recent_activities(8);

        $this->_render('admin/dashboard', $data);
    }
}
