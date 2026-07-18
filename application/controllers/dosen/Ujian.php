<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ujian extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->check_role('dosen');
        $this->load->model('Ujian_model');
        $this->load->model('Mahasiswa_model');
    }

    public function index() {
        $dosen_id = $this->session->userdata('dosen_id');
        
        $data['title'] = 'Validasi & Jadwal Ujian';
        // Ujian yang perlu divalidasi (sebagai pembimbing)
        $data['validasi_list'] = $this->Ujian_model->get_pendaftaran_dosen_validasi($dosen_id);
        // Jadwal ujian di mana dosen menjadi penguji
        $data['jadwal_menguji'] = $this->Ujian_model->get_jadwal_ujian_dosen($dosen_id);
        
        $this->_render('dosen/ujian/index', $data);
    }

    public function approve($id) {
        $dosen_id = $this->session->userdata('dosen_id');
        $pendaftaran = $this->Ujian_model->get_pendaftaran_by_id($id);

        if(!$pendaftaran || $pendaftaran->dosen_pembimbing1_id != $dosen_id) {
            $this->session->set_flashdata('error', 'Akses ditolak.');
            redirect('dosen/ujian');
        }

        if($this->input->post()) {
            $status = $this->input->post('status'); // disetujui / ditolak
            $data = [
                'status_dosen' => $status,
                'updated_at' => date('Y-m-d H:i:s')
            ];

            $this->Ujian_model->update($id, $data);
            $this->_log_activity('dosen', "Memvalidasi pendaftaran ujian #$id menjadi $status");

            // Notifikasi ke Mhs
            $this->_send_notification($pendaftaran->mahasiswa_id, 'mahasiswa', 'Update Pendaftaran Ujian', "Status pendaftaran {$pendaftaran->jenis} Anda: $status oleh pembimbing.", 'mahasiswa/ujian');

            // Jika disetujui, notifikasi ke Admin/Kaprodi
            if($status == 'disetujui') {
                // Asumsi admin_id bisa dicari atau notif role 'admin'
                $kaprodi = $this->db->get_where('dosen', ['is_kaprodi' => 1])->row();
                if($kaprodi) {
                    $this->_send_notification($kaprodi->id, 'admin', 'Jadwalkan Ujian', "Mahasiswa {$pendaftaran->mhs_nama} telah di-ACC ujian {$pendaftaran->jenis}. Harap jadwalkan.", 'admin/ujian');
                }
            }

            $this->session->set_flashdata('success', "Pendaftaran pendaftaran telah $status.");
            redirect('dosen/ujian');
        }
    }

    public function penilaian($id) {
        $dosen_id = $this->session->userdata('dosen_id');
        $this->load->model('Penilaian_model');
        
        $pendaftaran = $this->Ujian_model->get_pendaftaran_by_id($id);
        
        // Memastikan dosen login adalah penguji 1, 2, 3, atau 4
        if(!$pendaftaran || ($pendaftaran->penguji1_id != $dosen_id && $pendaftaran->penguji2_id != $dosen_id && $pendaftaran->penguji3_id != $dosen_id && (isset($pendaftaran->penguji4_id) && $pendaftaran->penguji4_id != $dosen_id))) {
            $this->session->set_flashdata('error', 'Akses ditolak. Anda bukan penguji pada ujian ini.');
            redirect('dosen/ujian');
        }

        $data['title'] = 'Input Form Penilaian Ujian';
        $data['pendaftaran'] = $pendaftaran;
        // Ambil nilai yang sudah pernah diinput Dosen ini jika ada
        $data['nilai_saya'] = $this->Penilaian_model->get_nilai_dosen($id, $dosen_id);
        
        $this->_render('dosen/ujian/penilaian', $data);
    }

    public function simpan_nilai($id) {
        $dosen_id = $this->session->userdata('dosen_id');
        $this->load->model('Penilaian_model');

        if($this->input->post()) {
            $catatan = $this->input->post('catatan_revisi');
            $acc = $this->input->post('acc_revisi') ? 1 : 0;

            $data_nilai = [
                'pendaftaran_id' => $id,
                'dosen_id' => $dosen_id,
                'catatan_revisi' => $catatan,
                'acc_revisi' => $acc
            ];

            $this->Penilaian_model->simpan_nilai($data_nilai);
            
            // Update status mahasiswa ke 'selesai' jika ujian skripsi
            $pendaftaran = $this->Ujian_model->get_pendaftaran_by_id($id);
            if ($pendaftaran && $pendaftaran->jenis == 'ujian_skripsi') {
                $this->Mahasiswa_model->set_status($pendaftaran->mahasiswa_id, 'selesai');
            }

            $this->_log_activity('dosen', "Menginput/update nilai pada ujian #$id");

            $this->session->set_flashdata('success', 'Nilai ujian berhasil disimpan.');
            redirect('dosen/ujian/penilaian/'.$id);
        }
    }
    public function acc_munaqosyah($id) {
        $dosen_id = $this->session->userdata('dosen_id');
        $pendaftaran = $this->Ujian_model->get_pendaftaran_by_id($id);

        if(!$pendaftaran) {
            $this->session->set_flashdata('error', 'Data tidak ditemukan.');
            redirect('dosen/ujian');
        }

        $col = null;
        if($pendaftaran->penguji1_id == $dosen_id) $col = 'acc_munaqosyah_p1';
        elseif($pendaftaran->penguji2_id == $dosen_id) $col = 'acc_munaqosyah_p2';
        elseif($pendaftaran->penguji3_id == $dosen_id) $col = 'acc_munaqosyah_p3';
        elseif(isset($pendaftaran->penguji4_id) && $pendaftaran->penguji4_id == $dosen_id) $col = 'acc_munaqosyah_p4';

        if(!$col) {
            $this->session->set_flashdata('error', 'Akses ditolak. Anda bukan penguji di sini.');
            redirect('dosen/ujian');
        }

        $this->Ujian_model->update($id, [
            $col => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        $this->_log_activity('dosen', "Memberikan ACC Munaqosyah (Digital Sign) untuk pendaftaran #$id");
        $this->session->set_flashdata('success', 'ACC Munaqosyah berhasil diberikan secara digital.');
        redirect('dosen/ujian/penilaian/'.$id);
    }

    public function acc_proposal($id) {
        $dosen_id = $this->session->userdata('dosen_id');
        $pendaftaran = $this->Ujian_model->get_pendaftaran_by_id($id);

        if(!$pendaftaran) {
            $this->session->set_flashdata('error', 'Data tidak ditemukan.');
            redirect('dosen/ujian');
        }

        $col = null;
        if($pendaftaran->penguji1_id == $dosen_id) $col = 'acc_proposal_p1';
        elseif($pendaftaran->penguji2_id == $dosen_id) $col = 'acc_proposal_p2';

        if(!$col) {
            $this->session->set_flashdata('error', 'Akses ditolak. Anda bukan penguji proposal ini.');
            redirect('dosen/ujian');
        }

        $this->Ujian_model->update($id, [
            $col => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        // Cek apakah kedua penguji sudah memberikan ACC
        $updated_pendaftaran = $this->Ujian_model->get_pendaftaran_by_id($id);
        if ($updated_pendaftaran->acc_proposal_p1 && $updated_pendaftaran->acc_proposal_p2) {
            // Update status mahasiswa ke tahap selanjutnya (Bimbingan)
            $this->db->where('id', $updated_pendaftaran->mahasiswa_id)->update('mahasiswa', [
                'acc_proposal_at' => date('Y-m-d H:i:s'),
                'status_skripsi' => 'bimbingan'
            ]);
            
            // Notifikasi ke Mahasiswa
            $this->_send_notification($updated_pendaftaran->mahasiswa_id, 'mahasiswa', 'Revisi Proposal Di-ACC', 'Selamat! Perbaikan proposal Anda telah disetujui oleh kedua penguji. Silakan tunggu SK Pembimbing diterbitkan.', 'mahasiswa/dashboard');
            
            // Notifikasi ke Admin
            $admin_list = $this->db->get_where('users', ['role' => 'admin'])->result();
            foreach ($admin_list as $adm) {
                $this->_send_notification($adm->id, 'admin', 'Revisi Selesai', "Mahasiswa {$updated_pendaftaran->mhs_nama} telah menyelesaikan revisi proposal (ACC Penyeminar). Menunggu Mahasiswa upload BA untuk SK Pembimbing.", 'admin/ujian/layanan_dokumen');
            }
        }

        $this->_log_activity('dosen', "Memberikan ACC Hasil Perbaikan Proposal untuk pendaftaran #$id");
        $this->session->set_flashdata('success', 'ACC Perbaikan Proposal berhasil diberikan secara digital.');
        redirect('dosen/ujian/penilaian/'.$id);
    }

    public function acc_skripsi_cetak($id) {
        $dosen_id = $this->session->userdata('dosen_id');
        $pendaftaran = $this->Ujian_model->get_pendaftaran_by_id($id);

        if(!$pendaftaran) {
            $this->session->set_flashdata('error', 'Data tidak ditemukan.');
            redirect('dosen/ujian');
        }

        $col = null;
        if($pendaftaran->penguji1_id == $dosen_id) $col = 'acc_cetak_p1';
        elseif($pendaftaran->penguji2_id == $dosen_id) $col = 'acc_cetak_p2';
        elseif($pendaftaran->penguji3_id == $dosen_id) $col = 'acc_cetak_p3';
        elseif(isset($pendaftaran->penguji4_id) && $pendaftaran->penguji4_id == $dosen_id) $col = 'acc_cetak_p4';

        if(!$col) {
            $this->session->set_flashdata('error', 'Akses ditolak. Anda bukan penguji di sini.');
            redirect('dosen/ujian');
        }

        $this->Ujian_model->update($id, [
            $col => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        // Cek apakah semua penguji sudah ACC cetak -> notif ke Dekan
        $updated = $this->Ujian_model->get_pendaftaran_by_id($id);
        $all_acc = ($updated->acc_cetak_p1 && $updated->acc_cetak_p2);
        // Penguji 3 & 4 optional
        if($updated->penguji3_id && !$updated->acc_cetak_p3) $all_acc = false;
        if(isset($updated->penguji4_id) && $updated->penguji4_id && !$updated->acc_cetak_p4) $all_acc = false;

        if($all_acc) {
            // Notif ke Dekan
            $dekan_list = $this->db->where_in('jabatan_struktural', ['Dekan', 'Wakil Dekan'])->get('dosen')->result();
            foreach($dekan_list as $dekan) {
                $this->_send_notification($dekan->id, 'dosen', 'ACC Skripsi Cetak', "Semua penguji telah meng-ACC skripsi cetak mahasiswa {$updated->mhs_nama}. Menunggu ACC Dekan.", 'dosen/persetujuan');
            }
        }

        $this->_log_activity('dosen', "Memberikan ACC Skripsi Cetak (Digital Sign) untuk pendaftaran #$id");
        $this->session->set_flashdata('success', 'ACC Skripsi Cetak berhasil diberikan secara digital.');
        redirect('dosen/ujian/penilaian/'.$id);
    }
}
