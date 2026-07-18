<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengajuan extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->_check_role(['admin']);
        $this->load->model('Pengajuan_model');
        $this->load->model('Rekomendasi_model');
    }

    public function index()
    {
        $data['title'] = 'Pengajuan Judul - SIMSKRIP';
        $data['all_list'] = $this->Pengajuan_model->get_all_admin();
        $this->_render('admin/pengajuan/index', $data);
    }

    public function detail($id)
    {
        $data['title'] = 'Detail Pengajuan - SIMSKRIP';
        $data['pengajuan'] = $this->Pengajuan_model->get_by_id($id);
        $data['keywords'] = $this->Pengajuan_model->get_keywords($id);
        $this->load->model('Dosen_model');
        $data['dosen_list'] = $this->Dosen_model->get_all_simple();
        
        // Get recommendations for each title
        $kw1 = []; $kw2 = []; $kw3 = [];
        if ($data['keywords']) {
            foreach ($data['keywords'] as $k) {
                if ($k->judul_ke == 1) $kw1[] = $k->keyword;
                if ($k->judul_ke == 2) $kw2[] = $k->keyword;
                if ($k->judul_ke == 3) $kw3[] = $k->keyword;
            }
        }
        
        $data['rekomendasi_1'] = $this->Rekomendasi_model->rekomendasi_dosen($data['pengajuan']->judul, $data['pengajuan']->bidang_penelitian, $kw1);
        $data['rekomendasi_2'] = $this->Rekomendasi_model->rekomendasi_dosen($data['pengajuan']->judul2, $data['pengajuan']->bidang_penelitian2, $kw2);
        $data['rekomendasi_3'] = $this->Rekomendasi_model->rekomendasi_dosen($data['pengajuan']->judul3, $data['pengajuan']->bidang_penelitian3, $kw3);

        $this->_render('admin/pengajuan/detail', $data);
    }

    public function distribusi($id)
    {
        $pengajuan = $this->Pengajuan_model->get_by_id($id);
        if (!$pengajuan) { redirect('admin/pengajuan'); }

        $korektor_id = $pengajuan->dosen_pa_id;

        if (!$korektor_id) {
            $this->session->set_flashdata('error', 'Mahasiswa belum memiliki Penasehat Akademik (PA).');
            redirect('admin/pengajuan');
        }

        $this->Pengajuan_model->update($id, [
            'status_admin' => 'distribusi',
            'dosen_korektor_id' => $korektor_id,
            'status_korektor' => 'proses',
            'status_pa' => 'proses'
        ]);

        // Notifikasi ke Korektor
        $korektor_dosen = $this->db->get_where('dosen', ['id' => $korektor_id])->row();
        if ($korektor_dosen) {
            $this->_send_notification(
                $korektor_dosen->user_id,
                'Tugas Koreksi Judul Baru',
                'Anda ditunjuk sebagai Tim Korektor untuk judul mahasiswa ' . $pengajuan->mhs_nama . '.',
                'info',
                'dosen/pengajuan'
            );
        }

        $this->session->set_flashdata('success', 'Judul berhasil didistribusikan ke Tim Korektor.');
        redirect('admin/pengajuan');
    }

    public function approve($id)
    {
        $pengajuan = $this->Pengajuan_model->get_by_id($id);
        if (!$pengajuan) { redirect('admin/pengajuan'); }

        $status = $this->input->post('status');
        $judul_final = $this->input->post('judul_final'); // 1, 2, or 3
        $catatan = $this->input->post('catatan', true);
        $rekomendasi = $this->input->post('rekomendasi_perbaikan', true);
        $dosbing1 = $this->input->post('dosbing1');
        $dosbing2 = $this->input->post('dosbing2') ?: null;

        $update_data = [
            'status_admin' => $status,
            'status_final' => $status,
            'judul_final' => $judul_final,
            'catatan_admin' => $catatan,
            'rekomendasi_perbaikan' => $rekomendasi,
            'dosen_pembimbing1_id' => $dosbing1,
            'dosen_pembimbing2_id' => $dosbing2,
            'tanggal_respon_admin' => date('Y-m-d H:i:s')
        ];

        $this->Pengajuan_model->update($id, $update_data);

        // Jika disetujui, update status mahasiswa dan assign dosen pembimbing
        if ($status == 'disetujui') {
            $this->db->where('id', $pengajuan->mahasiswa_id)->update('mahasiswa', [
                'status_skripsi' => 'judul_disetujui',
                'dosen_pembimbing1_id' => $dosbing1,
                'dosen_pembimbing2_id' => $dosbing2,
            ]);

            // Buat checklist otomatis
            $this->_create_checklist($pengajuan->mahasiswa_id);
        }

        // Notifikasi ke mahasiswa
        $mhs = $this->db->get_where('mahasiswa', ['id' => $pengajuan->mahasiswa_id])->row();
        if ($mhs) {
            $this->_send_notification(
                $mhs->user_id,
                'Keputusan Final Pengajuan Judul',
                'Pengajuan judul Anda telah ' . $status . ' oleh Admin/Kaprodi.',
                $status == 'disetujui' ? 'success' : 'danger',
                'mahasiswa/pengajuan/detail/' . $id
            );
        }

        $this->_log_activity('Approval Pengajuan', 'Status final: ' . $status . ' untuk pengajuan #' . $id, 'Pengajuan');
        $this->session->set_flashdata('success', 'Pengajuan berhasil di-' . $status . '.');
        redirect('admin/pengajuan');
    }

    /**
     * Buat checklist otomatis untuk mahasiswa
     */
    private function _create_checklist($mahasiswa_id)
    {
        $items = [
            ['item' => 'KRS semester aktif', 'urutan' => 1],
            ['item' => 'Transkrip nilai sementara', 'urutan' => 2],
            ['item' => 'Bukti pembayaran SPP', 'urutan' => 3],
            ['item' => 'Surat persetujuan judul', 'urutan' => 4],
            ['item' => 'Proposal skripsi', 'urutan' => 5],
            ['item' => 'Lembar bimbingan (minimal 8 kali)', 'urutan' => 6],
            ['item' => 'Draft skripsi BAB I - III', 'urutan' => 7],
            ['item' => 'Surat bebas perpustakaan', 'urutan' => 8],
            ['item' => 'Bukti upload jurnal/artikel', 'urutan' => 9],
            ['item' => 'Pas foto terbaru', 'urutan' => 10],
        ];

        foreach ($items as $item) {
            $item['mahasiswa_id'] = $mahasiswa_id;
            $item['created_at'] = date('Y-m-d H:i:s');
            $this->db->insert('checklist_skripsi', $item);
        }
    }
}
