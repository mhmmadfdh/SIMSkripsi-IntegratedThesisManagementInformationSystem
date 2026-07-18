<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengajuan extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->_check_role(['dosen']);
        $this->load->model('Pengajuan_model');
    }

    public function index()
    {
        $data['title'] = 'Koreksi Judul (PA) - SIMSKRIP';
        $dosen_id = $this->session->userdata('dosen_id');
        
        // Data sebagai Penasehat Akademik (Fokus Utama Sekarang)
        $data['pending_pa'] = $this->Pengajuan_model->get_pending_pa($dosen_id);
        $data['all_pa'] = $this->Pengajuan_model->get_all_pa($dosen_id);
        
        // Data lama sebagai Pembimbing (Tetap ada untuk historis/skenario lain)
        $data['pending_list'] = $this->Pengajuan_model->get_pending_dosen($dosen_id);
        $data['all_list'] = $this->Pengajuan_model->get_all_dosen($dosen_id);
        
        $this->_render('dosen/pengajuan/index', $data);
    }

    public function detail($id)
    {
        $data['title'] = 'Detail Koleksi Judul - SIMSKRIP';
        $data['pengajuan'] = $this->Pengajuan_model->get_by_id($id);
        $data['keywords'] = $this->Pengajuan_model->get_keywords($id);
        
        if (!$data['pengajuan']) {
            redirect('dosen/pengajuan');
        }

        $this->_render('dosen/pengajuan/detail', $data);
    }

    public function koreksi($id)
    {
        $pengajuan = $this->Pengajuan_model->get_by_id($id);
        if (!$pengajuan) { redirect('dosen/pengajuan'); }

        $catatan = $this->input->post('catatan_pa', true);
        
        $this->Pengajuan_model->koreksi_pa($id, $catatan);

        // Notifikasi ke Admin bahwa PA sudah selesai koreksi
        $admins = $this->db->get_where('users', ['role' => 'admin'])->result();
        foreach ($admins as $admin) {
            $this->_send_notification(
                $admin->id,
                'Koreksi PA Selesai',
                'Dosen ' . $this->session->userdata('nama') . ' telah menyelesaikan koreksi judul mahasiswa ' . $pengajuan->mhs_nama,
                'success',
                'admin/pengajuan/detail/' . $id
            );
        }

        $this->_log_activity('Koreksi PA', 'Memberikan koreksi untuk pengajuan #' . $id, 'Pengajuan');
        $this->session->set_flashdata('success', 'Hasil koreksi berhasil dikirim ke Program Studi.');
        redirect('dosen/pengajuan');
    }

    // Metode lama untuk approval pembimbing
    public function approve($id)
    {
        $pengajuan = $this->Pengajuan_model->get_by_id($id);
        if (!$pengajuan) { redirect('dosen/pengajuan'); }

        $status = $this->input->post('status'); 
        $catatan = $this->input->post('catatan', true);
        $this->Pengajuan_model->approve_dosen($id, $status, $catatan);
        redirect('dosen/pengajuan');
    }
}
