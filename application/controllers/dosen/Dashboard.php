<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->_check_role(['dosen']);
        $this->load->model('Dashboard_model');
    }

    public function index()
    {
        $dosen_id = $this->session->userdata('dosen_id');
        $data['title'] = 'Dashboard Dosen - SIMSKRIP';
        $data['page'] = 'dashboard';

        // Statistik
        $data['total_bimbingan'] = $this->Dashboard_model->count_mahasiswa_bimbingan($dosen_id);
        $data['pengajuan_pending'] = $this->Dashboard_model->count_pengajuan_pending_dosen($dosen_id);
        $data['pendaftaran_pending'] = $this->Dashboard_model->count_pendaftaran_pending_dosen($dosen_id);
        $data['mahasiswa_list'] = $this->Dashboard_model->get_mahasiswa_bimbingan($dosen_id);
        $jadwal_list = $this->Dashboard_model->get_jadwal_dosen($dosen_id);
        $appointments_list = $this->Dashboard_model->get_appointments_dosen($dosen_id);

        // Combine into one timeline
        $events = [];
        foreach ($jadwal_list as $j) {
            $events[] = (object)[
                'nama' => $j->nama_mahasiswa,
                'jenis' => $j->jenis,
                'tanggal' => $j->tanggal,
                'icon' => 'clipboard-check',
                'color' => 'red'
            ];
        }
        foreach ($appointments_list as $a) {
            $events[] = (object)[
                'nama' => $a->nama_mahasiswa,
                'jenis' => 'Janji Temu',
                'tanggal' => $a->tanggal,
                'icon' => 'calendar-check',
                'color' => 'blue'
            ];
        }

        // Sort by date
        usort($events, function($a, $b) {
            return strtotime($a->tanggal) - strtotime($b->tanggal);
        });

        $data['timeline_events'] = $events;
        $data['prediksi_list'] = $this->Dashboard_model->get_prediksi_kelulusan($dosen_id);

        $this->_render('dosen/dashboard', $data);
    }
}
