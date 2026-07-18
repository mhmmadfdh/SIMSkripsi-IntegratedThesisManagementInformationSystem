<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Bimbingan extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->check_role('mahasiswa');
        $this->load->model('Bimbingan_model');
        $this->load->model('Auth_model');
        $this->load->model('Mahasiswa_model');
        $this->load->model('Dosen_model');
    }

    public function upload()
    {
        $this->index();
    }

    public function index() {
        $mhs_id = $this->session->userdata('mahasiswa_id');
        $judul = $this->Bimbingan_model->get_active_judul($mhs_id);
        
        $data['title'] = 'Bimbingan Skripsi';
        $data['judul_aktif'] = $judul;
        $data['mhs'] = $this->Mahasiswa_model->get_by_id($mhs_id);
        
        if($judul) {
            $data['bimbingan_list'] = $this->Bimbingan_model->get_bimbingan_by_mahasiswa($mhs_id);
            $data['status_progres'] = $this->Bimbingan_model->get_status_progres($mhs_id);
            $data['dosen1'] = $this->Dosen_model->get_by_id($judul->dosen_pembimbing1_id);
        }

        $this->_render('mahasiswa/bimbingan/index', $data);
    }

    public function ajukan() {
        $mhs_id = $this->session->userdata('mahasiswa_id');
        $judul = $this->Bimbingan_model->get_active_judul($mhs_id);

        if(!$judul) {
            $this->session->set_flashdata('error', 'Anda belum memiliki judul yang disetujui.');
            redirect('mahasiswa/bimbingan');
        }

        if($this->input->post()) {
            $this->form_validation->set_rules('bab', 'Bab/Materi', 'required');
            $this->form_validation->set_rules('catatan_mahasiswa', 'Catatan / Deskripsi', 'required');

            if ($this->form_validation->run() == TRUE) {
                // Handle file upload (Proposal/Revisi)
                $file_name = null;
                $form_type = $this->input->post('form_type');
                
                if(!empty($_FILES['file_revisi']['name'])) {
                    $upload = $this->_upload_file('file_revisi', './uploads/', 'pdf', 5120); // max 5MB
                    if($upload['status']) {
                        $file_name = $upload['data']['file_name'];
                    } else {
                        $this->session->set_flashdata('error', $upload['error']);
                        redirect('mahasiswa/bimbingan');
                    }
                } elseif($form_type == 'revisi') {
                    $this->session->set_flashdata('error', 'Silakan pilih file PDF revisi untuk diunggah.');
                    redirect('mahasiswa/bimbingan');
                }

                $data = [
                    'mahasiswa_id' => $mhs_id,
                    'dosen_id' => $judul->dosen_pembimbing1_id, // Default ke dosbing 1 dulu
                    'tipe' => $this->input->post('tipe') ?: 'tatap_muka',
                    'bab' => $this->input->post('bab'),
                    'catatan_mahasiswa' => $this->input->post('catatan_mahasiswa'),
                    'file_revisi' => $file_name,
                    'status' => 'menunggu_validasi',
                    'created_at' => date('Y-m-d H:i:s')
                ];

                $this->Bimbingan_model->insert($data);

                // Update status mahasiswa ke 'bimbingan' jika sebelumnya masih 'judul_disetujui'
                $mhs = $this->Mahasiswa_model->get_by_id($mhs_id);
                if ($mhs && $mhs->status_skripsi == 'judul_disetujui') {
                    $this->Mahasiswa_model->set_status($mhs_id, 'bimbingan');
                }

                $form_type = $this->input->post('form_type');
                $log_message = ($form_type == 'revisi') ? 'Mengunggah file revisi/draft bab: ' : 'Mencatat log konsultasi bab: ';
                $this->_log_activity('mahasiswa', $log_message . $data['bab']);
                
                // Kirim Notifikasi ke Dosen
                $this->_send_notification($judul->dosen_pembimbing1_id, 'dosen', 'Menunggu Validasi Bimbingan', 'Mahasiswa ' . $this->session->userdata('nama') . ' mengajukan catatan bimbingan baru.', 'dosen/bimbingan/detail_mhs/'.$mhs_id);

                $success_msg = ($form_type == 'revisi') ? 'File revisi berhasil diunggah dan diajukan.' : 'Catatan bimbingan berhasil disimpan.';
                $this->session->set_flashdata('success', $success_msg . ' Menunggu validasi dosen.');
                redirect('mahasiswa/bimbingan');
            }
        }
        
        $this->session->set_flashdata('error', 'Lengkapi form dengan benar.');
        redirect('mahasiswa/bimbingan');
    }
    public function upload_proposal_ttd() {
        $mhs_id = $this->session->userdata('mahasiswa_id');
        $mhs = $this->Mahasiswa_model->get_by_id($mhs_id);

        if (!$mhs || !$mhs->acc_proposal_dosbing1_at || !$mhs->acc_proposal_dosbing2_at) {
            $this->session->set_flashdata('error', 'Anda belum mendapatkan ACC dari kedua pembimbing.');
            redirect('mahasiswa/bimbingan');
        }

        if(!empty($_FILES['file_proposal_ttd']['name']) && !empty($_FILES['file_blanko_bimbingan']['name'])) {
            $upload_proposal = $this->_upload_file('file_proposal_ttd', './uploads/', 'pdf', 10240); // max 10MB
            $upload_blanko = $this->_upload_file('file_blanko_bimbingan', './uploads/', 'pdf', 5120); // max 5MB
            
            if($upload_proposal['status'] && $upload_blanko['status']) {
                $file_proposal = $upload_proposal['data']['file_name'];
                $file_blanko = $upload_blanko['data']['file_name'];
                
                // Update file di tabel mahasiswa
                $this->db->where('id', $mhs_id);
                $this->db->update('mahasiswa', [
                    'file_proposal_ttd_pembimbing' => $file_proposal,
                    'file_blanko_bimbingan' => $file_blanko,
                    'status_pengantar_penelitian' => 'menunggu_prodi',
                    'catatan_dokumen' => NULL
                ]);

                $this->_log_activity('mahasiswa', 'Mengunggah proposal TTD dan blanko bimbingan untuk pengantar penelitian.');

                // Notifikasi ke admin
                $admin_list = $this->db->get_where('users', ['role' => 'admin'])->result();
                foreach ($admin_list as $adm) {
                    $this->_send_notification($adm->id, 'admin', 'Pengajuan Pengantar Penelitian', "Mahasiswa {$mhs->nama} telah mengunggah syarat pengantar penelitian. Siap untuk diverifikasi.", 'admin/ujian/layanan_dokumen');
                }

                $this->session->set_flashdata('success', 'Dokumen berhasil diunggah. Menunggu Admin untuk verifikasi.');
            } else {
                $error_msg = (!$upload_proposal['status'] ? $upload_proposal['error'] : '') . ' ' . (!$upload_blanko['status'] ? $upload_blanko['error'] : '');
                $this->session->set_flashdata('error', trim($error_msg));
            }
        } else {
            $this->session->set_flashdata('error', 'Silakan pilih kedua file PDF yang dipersyaratkan.');
        }

        redirect('mahasiswa/bimbingan');
    }
}
