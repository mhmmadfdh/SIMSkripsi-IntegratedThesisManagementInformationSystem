<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Bimbingan extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->check_role('dosen');
        $this->load->model('Bimbingan_model');
        $this->load->model('Auth_model');
        $this->load->model('Mahasiswa_model');
    }

    public function index() {
        $dosen_id = $this->session->userdata('dosen_id');
        
        $data['title'] = 'Monitoring Bimbingan';
        $data['mhs_list'] = $this->Bimbingan_model->get_bimbingan_by_dosen($dosen_id);
        
        $this->_render('dosen/bimbingan/index', $data);
    }

    public function detail_mhs($mhs_id) {
        $dosen_id = $this->session->userdata('dosen_id');
        $mhs = $this->Mahasiswa_model->get_by_id($mhs_id);
        
        if(!$mhs || ($mhs->dosen_pembimbing1_id != $dosen_id && $mhs->dosen_pembimbing2_id != $dosen_id)) {
            $this->session->set_flashdata('error', 'Mahasiswa bukan bimbingan Anda.');
            redirect('dosen/bimbingan');
        }

        $data['title'] = 'Detail Bimbingan: ' . $mhs->nama;
        $data['mhs'] = $mhs;
        $data['judul_aktif'] = $this->Bimbingan_model->get_active_judul($mhs_id);
        $data['bimbingan_list'] = $this->Bimbingan_model->get_detail_bimbingan_mhs($mhs_id, $dosen_id);
        $data['status_progres'] = $this->Bimbingan_model->get_status_progres($mhs_id);

        $this->_render('dosen/bimbingan/detail', $data);
    }

    public function validasi($id) {
        $dosen_id = $this->session->userdata('dosen_id');
        $bimbingan = $this->Bimbingan_model->get_bimbingan_by_id($id);

        if(!$bimbingan || $bimbingan->dosen_id != $dosen_id) {
            $this->session->set_flashdata('error', 'Data bimbingan tidak valid atau akses ditolak.');
            redirect('dosen/bimbingan');
        }

        if($this->input->post()) {
            $status = $this->input->post('status'); // divalidasi atau revisi
            $catatan = $this->input->post('catatan_dosen');
            $next_schedule = $this->input->post('next_schedule');

            $data = [
                'status' => $status,
                'catatan_dosen' => $catatan,
                'updated_at' => date('Y-m-d H:i:s')
            ];

            if(!empty($next_schedule)) {
                $data['next_schedule'] = $next_schedule;
            }

            // Bisa juga dosen attach file jika butuh
            if(!empty($_FILES['file_revisi_dosen']['name'])) {
                $upload = $this->_upload_file('file_revisi_dosen', './uploads/', 'pdf|doc|docx|zip', 5120);
                if($upload['status']) {
                    // Update dengan file dari dosen
                    // Note: di DB belum ada dosen_file_revisi, kita akan gunakan jika ada
                    // but for simplicity, we can just log it or require adding field `file_revisi_dosen` mapping.
                    // For now let's assume it updates the same file if needed or user downloads.
                }
            }

            $this->Bimbingan_model->update($id, $data);
            $this->_log_activity('dosen', "Memvalidasi bimbingan #$id dengan status $status");

            // Notifikasi ke Mahasiswa
            $pesan = $status == 'divalidasi' ? 'Bimbingan Anda telah disetujui (ACC).' : 'Dosen memberikan revisi pada bimbingan Anda.';
            $this->_send_notification($bimbingan->mahasiswa_id, 'mahasiswa', 'Update Bimbingan', $pesan, 'mahasiswa/bimbingan');

            $this->session->set_flashdata('success', 'Catatan bimbingan berhasil divalidasi/direview.');
            redirect('dosen/bimbingan/detail_mhs/' . $bimbingan->mahasiswa_id);
        }
    }

    public function acc_proposal($mhs_id) {
        $dosen_id = $this->session->userdata('dosen_id');
        $mhs = $this->Mahasiswa_model->get_by_id($mhs_id);

        if (!$mhs || ($mhs->dosen_pembimbing1_id != $dosen_id && $mhs->dosen_pembimbing2_id != $dosen_id)) {
            $this->session->set_flashdata('error', 'Akses ditolak.');
            redirect('dosen/bimbingan');
        }

        // Tentukan kolom ACC berdasarkan posisi pembimbing
        $col = null;
        if ($mhs->dosen_pembimbing1_id == $dosen_id) {
            $col = 'acc_proposal_dosbing1_at';
        } elseif ($mhs->dosen_pembimbing2_id == $dosen_id) {
            $col = 'acc_proposal_dosbing2_at';
        }

        if (!$col) {
            $this->session->set_flashdata('error', 'Anda bukan pembimbing mahasiswa ini.');
            redirect('dosen/bimbingan');
        }

        // Update ACC
        $this->db->where('id', $mhs_id)->update('mahasiswa', [
            $col => date('Y-m-d H:i:s')
        ]);

        $this->_log_activity('dosen', "Memberikan ACC Proposal (tanda tangan pembimbing) untuk mahasiswa #$mhs_id");

        // Cek apakah KEDUA pembimbing sudah ACC
        $updated_mhs = $this->Mahasiswa_model->get_by_id($mhs_id);
        if ($updated_mhs->acc_proposal_dosbing1_at && $updated_mhs->acc_proposal_dosbing2_at) {
            // Update acc_proposal_at sebagai tanda resmi
            $this->db->where('id', $mhs_id)->update('mahasiswa', [
                'acc_proposal_at' => date('Y-m-d H:i:s')
            ]);

            // Notifikasi ke Mahasiswa
            $this->_send_notification($mhs_id, 'mahasiswa', 'Proposal Di-ACC Pembimbing', 'Selamat! Kedua dosen pembimbing telah menandatangani proposal Anda. Silakan upload proposal yang sudah ditandatangani ke Prodi untuk mendapatkan Surat Pengantar Penelitian.', 'mahasiswa/ujian');

            // Notifikasi ke Admin
            $admin_list = $this->db->get_where('users', ['role' => 'admin'])->result();
            foreach ($admin_list as $adm) {
                $this->_send_notification($adm->id, 'admin', 'Proposal Siap Surat Pengantar', "Mahasiswa {$mhs->nama} telah mendapatkan ACC proposal dari kedua pembimbing. Siap untuk diterbitkan Surat Pengantar Penelitian setelah mahasiswa mengumpulkan proposal.", 'admin/ujian/layanan_dokumen');
            }

            $this->session->set_flashdata('success', 'ACC Proposal berhasil! Kedua pembimbing telah menandatangani. Mahasiswa akan diarahkan untuk mengumpulkan proposal ke prodi.');
        } else {
            // Baru satu pembimbing yang ACC
            $this->_send_notification($mhs_id, 'mahasiswa', 'ACC Proposal Pembimbing', 'Salah satu dosen pembimbing telah menandatangani proposal Anda. Menunggu tanda tangan pembimbing lainnya.', 'mahasiswa/bimbingan');
            $this->session->set_flashdata('success', 'ACC Proposal berhasil diberikan. Menunggu tanda tangan pembimbing lainnya.');
        }

        redirect('dosen/bimbingan/detail_mhs/' . $mhs_id);
    }

    public function acc_skripsi($mhs_id) {
        $dosen_id = $this->session->userdata('dosen_id');
        $mhs = $this->Mahasiswa_model->get_by_id($mhs_id);

        if (!$mhs || ($mhs->dosen_pembimbing1_id != $dosen_id && $mhs->dosen_pembimbing2_id != $dosen_id)) {
            $this->session->set_flashdata('error', 'Akses ditolak.');
            redirect('dosen/bimbingan');
        }

        $this->db->where('id', $mhs_id)->update('mahasiswa', [
            'acc_skripsi_at' => date('Y-m-d H:i:s'),
            'acc_skripsi_by' => $dosen_id
        ]);
        $this->_send_notification($mhs_id, 'mahasiswa', 'Skripsi di-ACC', 'Pembimbing telah memberikan ACC Skripsi (Munaqosya). Silakan mendaftar ujian skripsi.', 'mahasiswa/ujian');
        $this->session->set_flashdata('success', 'ACC Ujian Skripsi berhasil diberikan.');
        redirect('dosen/bimbingan/detail_mhs/' . $mhs_id);
    }
}
