<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->_check_role(['mahasiswa']);
        $this->load->model('Dashboard_model');
    }

    public function index()
    {
        $mahasiswa_id = $this->session->userdata('mahasiswa_id');
        $data['title'] = 'Dashboard Mahasiswa - SIMSKRIP';
        $data['page'] = 'dashboard';

        // Data mahasiswa
        $this->load->model('Bimbingan_model');
        $data['mhs'] = $this->Dashboard_model->get_mahasiswa_data($mahasiswa_id);
        $data['status_progres'] = $this->Bimbingan_model->get_status_progres($mahasiswa_id);
        $data['pengajuan'] = $this->Dashboard_model->get_pengajuan_terbaru($mahasiswa_id);
        $data['total_bimbingan'] = $this->Dashboard_model->count_bimbingan($mahasiswa_id);
        $data['bimbingan_terakhir'] = $this->Dashboard_model->get_bimbingan_terakhir($mahasiswa_id);
        $data['jadwal_list'] = $this->Dashboard_model->get_jadwal_mahasiswa($mahasiswa_id);
        $appointments_list = $this->Dashboard_model->get_appointments_mahasiswa($mahasiswa_id);

        // Combine into one timeline
        $events = [];
        foreach ($data['jadwal_list'] as $j) {
            $events[] = (object)[
                'nama' => ucwords(str_replace('_', ' ', $j->jenis)),
                'detail' => $j->ruangan ? $j->ruangan : 'Lokasi TBD',
                'tanggal' => $j->tanggal,
                'waktu' => $j->waktu_mulai,
                'icon' => 'clipboard-check',
                'color' => 'blue'
            ];
        }
        foreach ($appointments_list as $a) {
            $events[] = (object)[
                'nama' => 'Janji Temu: ' . $a->nama_dosen,
                'detail' => $a->lokasi,
                'tanggal' => $a->tanggal,
                'waktu' => $a->jam_mulai,
                'icon' => 'calendar-check',
                'color' => 'accent'
            ];
        }

        // Sort by date
        usort($events, function($a, $b) {
            return strtotime($a->tanggal) - strtotime($b->tanggal);
        });

        $data['timeline_events'] = $events;
        $data['progres_persen'] = $this->Dashboard_model->get_progres_mahasiswa($mahasiswa_id);

        $this->_render('mahasiswa/dashboard', $data);
    }
}
