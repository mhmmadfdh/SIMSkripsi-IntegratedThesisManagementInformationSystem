<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jadwal extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->_check_role(['dosen']);
        $this->load->model('Jadwal_model');
    }

    public function index()
    {
        $dosen_id = $this->session->userdata('dosen_id');
        $data['title'] = 'Manajemen Jadwal Temu - SIMSKRIP';
        $data['jadwal'] = $this->Jadwal_model->get_jadwal_by_dosen($dosen_id);

        foreach ($data['jadwal'] as $j) {
            $j->pendaftar_count = $this->Jadwal_model->count_current_bookings($j->id);
            $j->pendaftar = $this->Jadwal_model->get_applicants_by_jadwal($j->id);
        }

        $this->_render('dosen/jadwal/index', $data);
    }

    public function store()
    {
        $dosen_id = $this->session->userdata('dosen_id');
        $data = [
            'dosen_id'    => $dosen_id,
            'tanggal'     => $this->input->post('tanggal', true),
            'jam_mulai'   => $this->input->post('jam_mulai', true),
            'jam_selesai' => $this->input->post('jam_selesai', true),
            'lokasi'      => $this->input->post('lokasi', true) ? $this->input->post('lokasi', true) : 'Ruang Dosen',
            'kuota'       => $this->input->post('kuota', true) ? $this->input->post('kuota', true) : 5,
            'catatan'     => $this->input->post('catatan', true),
            'status'      => 'aktif'
        ];

        if ($this->Jadwal_model->insert_jadwal($data)) {
            $this->session->set_flashdata('success', 'Jadwal ketersediaan berhasil ditambahkan!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menambahkan jadwal.');
        }
        redirect('dosen/jadwal');
    }

    public function batal($id)
    {
        $dosen_id = $this->session->userdata('dosen_id');
        $jadwal = $this->Jadwal_model->get_jadwal_by_id($id);

        if ($jadwal && $jadwal->dosen_id == $dosen_id) {
            $this->Jadwal_model->update_jadwal($id, ['status' => 'dibatalkan']);
            $this->session->set_flashdata('success', 'Jadwal berhasil dibatalkan.');
        } else {
            $this->session->set_flashdata('error', 'Akses ditolak.');
        }
        redirect('dosen/jadwal');
    }
}
