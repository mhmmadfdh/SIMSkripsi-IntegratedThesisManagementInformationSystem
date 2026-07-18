<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jadwal extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->_check_role(['mahasiswa']);
        $this->load->model('Jadwal_model');
        $this->load->model('Dosen_model');
    }

    public function index()
    {
        $data['title'] = 'Cari Jadwal Dosen - SIMSKRIP';
        $data['jadwal_tersedia'] = $this->Jadwal_model->get_available_jadwal();
        
        // Add applicant count for each schedule
        foreach ($data['jadwal_tersedia'] as $j) {
            $j->terisi = $this->Jadwal_model->count_current_bookings($j->id);
            $j->pendaftar = $this->Jadwal_model->get_applicants_by_jadwal($j->id);
        }

        $this->_render('mahasiswa/jadwal/index', $data);
    }

    public function booking()
    {
        $mhs_id = $this->session->userdata('mahasiswa_id');
        $jadwal_id = $this->input->post('jadwal_id', true);
        
        $jadwal = $this->Jadwal_model->get_jadwal_by_id($jadwal_id);
        if (!$jadwal || $jadwal->status != 'aktif') {
            $this->session->set_flashdata('error', 'Jadwal tidak ditemukan atau sudah tidak aktif.');
            redirect('mahasiswa/jadwal');
        }

        // Cek kuota
        $terisi = $this->Jadwal_model->count_current_bookings($jadwal_id);
        if ($terisi >= $jadwal->kuota) {
            $this->session->set_flashdata('error', 'Mohon maaf, kuota jadwal ini sudah penuh.');
            redirect('mahasiswa/jadwal');
        }

        $data = [
            'jadwal_id'    => $jadwal_id,
            'mahasiswa_id' => $mhs_id,
            'keperluan'    => $this->input->post('keperluan', true),
            'status'       => 'booking'
        ];

        if ($this->Jadwal_model->insert_booking($data)) {
            $this->session->set_flashdata('success', 'Berhasil memesan jadwal pertemuan!');
        } else {
            $this->session->set_flashdata('error', 'Gagal memesan jadwal.');
        }
        redirect('mahasiswa/jadwal/riwayat');
    }

    public function riwayat()
    {
        $mhs_id = $this->session->userdata('mahasiswa_id');
        $data['title'] = 'Jadwal Temu Saya - SIMSKRIP';
        $data['booking'] = $this->Jadwal_model->get_booking_by_mahasiswa($mhs_id);

        $this->_render('mahasiswa/jadwal/riwayat', $data);
    }

    public function batal($id)
    {
        $mhs_id = $this->session->userdata('mahasiswa_id');
        if ($this->Jadwal_model->cancel_booking($id, $mhs_id)) {
            $this->session->set_flashdata('success', 'Pemesanan jadwal berhasil dibatalkan.');
        } else {
            $this->session->set_flashdata('error', 'Gagal membatalkan pemesanan.');
        }
        redirect('mahasiswa/jadwal/riwayat');
    }
}
