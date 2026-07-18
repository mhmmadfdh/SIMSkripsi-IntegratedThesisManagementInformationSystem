<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengajuan extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->_check_role(['mahasiswa']);
        $this->load->model('Pengajuan_model');
        $this->load->model('Rekomendasi_model');
        $this->load->model('Dosen_model');
        $this->load->model('Mahasiswa_model');
    }

    public function index()
    {
        $data['title'] = 'Pengajuan Judul - SIMSKRIP';
        $mahasiswa_id = $this->session->userdata('mahasiswa_id');
        $data['pengajuan_list'] = $this->Pengajuan_model->get_by_mahasiswa($mahasiswa_id);
        $this->_render('mahasiswa/pengajuan/index', $data);
    }

    public function form()
    {
        $this->create();
    }

    public function create()
    {
        $data['title'] = 'Ajukan Judul Skripsi - SIMSKRIP';
        $data['dosen_list'] = $this->Dosen_model->get_all_simple();
        $mahasiswa_id = $this->session->userdata('mahasiswa_id');

        // Cek batas pengajuan
        $max = $this->db->get_where('pengaturan', ['key_name' => 'max_pengajuan_judul'])->row();
        $count = $this->Pengajuan_model->count_pengajuan_mahasiswa($mahasiswa_id);
        if ($max && $count >= intval($max->value)) {
            $this->session->set_flashdata('error', 'Anda sudah mencapai batas maksimal pengajuan judul (' . $max->value . ' kali).');
            redirect('mahasiswa/pengajuan');
        }

        $this->form_validation->set_rules('judul', 'Judul 1', 'required|trim|min_length[10]');
        $this->form_validation->set_rules('deskripsi', 'Deskripsi 1', 'required|trim');
        $this->form_validation->set_rules('judul2', 'Judul 2', 'required|trim|min_length[10]');
        $this->form_validation->set_rules('deskripsi2', 'Deskripsi 2', 'required|trim');
        $this->form_validation->set_rules('judul3', 'Judul 3', 'required|trim|min_length[10]');
        $this->form_validation->set_rules('deskripsi3', 'Deskripsi 3', 'required|trim');

        if ($this->form_validation->run() == FALSE) {
            $this->_render('mahasiswa/pengajuan/form', $data);
        } else {
            $keywords1 = explode(',', $this->input->post('keywords', true));
            $keywords2 = explode(',', $this->input->post('keywords2', true));
            $keywords3 = explode(',', $this->input->post('keywords3', true));
            $mhs = $this->Mahasiswa_model->get_by_id($mahasiswa_id);
            if (!$mhs->dosen_pa_id) {
                $this->session->set_flashdata('error', 'Anda belum memiliki Penasehat Akademik (PA). Silakan hubungi prodi.');
                redirect('mahasiswa/pengajuan');
            }

            // Handle Upload Proposal Mini
            $file_proposal_mini = null;
            if (!empty($_FILES['file_proposal_mini']['name'])) {
                $config['upload_path']   = './assets/uploads/proposal/';
                $config['allowed_types'] = '*';
                $config['max_size']      = 5120; // 5MB
                $config['file_name']     = 'Proposal_Mini_' . time() . '_' . $mhs->nim;

                $this->load->library('upload', $config);

                if (!$this->upload->do_upload('file_proposal_mini')) {
                    $this->session->set_flashdata('error', $this->upload->display_errors('',''));
                    redirect('mahasiswa/pengajuan/form');
                } else {
                    $upload_data = $this->upload->data();
                    $file_proposal_mini = $upload_data['file_name'];
                }
            } else {
                $this->session->set_flashdata('error', 'File Proposal Mini wajib diunggah.');
                redirect('mahasiswa/pengajuan/form');
            }

            $pengajuan_data = [
                'mahasiswa_id'        => $mahasiswa_id,
                'judul'               => $this->input->post('judul', true),
                'deskripsi'           => $this->input->post('deskripsi', true),
                'judul2'              => $this->input->post('judul2', true),
                'deskripsi2'          => $this->input->post('deskripsi2', true),
                'judul3'              => $this->input->post('judul3', true),
                'deskripsi3'          => $this->input->post('deskripsi3', true),
                'file_proposal_mini'  => $file_proposal_mini,
                'bidang_penelitian'   => $this->input->post('bidang', true),
                'bidang_penelitian2'  => $this->input->post('bidang2', true),
                'bidang_penelitian3'  => $this->input->post('bidang3', true),
                'dosen_pa_id'         => $mhs->dosen_pa_id,
                'status_admin'        => 'menunggu', // Menunggu Admin Distribusi ke PA
            ];

            // Rekomendasi dosen tidak lagi dihitung di sisi mahasiswa (pindah ke Admin)
            $pengajuan_data['rekomendasi_dosen_id'] = null;

            $id = $this->Pengajuan_model->create($pengajuan_data);

            if ($id) {
                // Simpan keywords
                $this->Pengajuan_model->add_keywords($id, $keywords1, 1);
                $this->Pengajuan_model->add_keywords($id, $keywords2, 2);
                $this->Pengajuan_model->add_keywords($id, $keywords3, 3);

                // Update status mahasiswa
                $this->db->where('id', $mahasiswa_id)->update('mahasiswa', ['status_skripsi' => 'pengajuan_judul']);

                // Kirim notifikasi ke Admin
                $this->_send_notification(
                    1, // Admin ID (asumsi 1)
                    'Pengajuan Judul Baru (3 Judul)',
                    'Mahasiswa ' . $this->session->userdata('nama') . ' mengajukan 3 pilihan judul skripsi.',
                    'info',
                    'admin/pengajuan'
                );

                $this->_log_activity('Pengajuan Judul', 'Mengajukan 3 judul skripsi', 'Pengajuan');
                $this->session->set_flashdata('success', 'Judul skripsi berhasil diajukan!');
                redirect('mahasiswa/pengajuan');
            }
        }
    }

    public function detail($id)
    {
        $data['title'] = 'Detail Pengajuan - SIMSKRIP';
        $data['pengajuan'] = $this->Pengajuan_model->get_by_id($id);
        
        if (!$data['pengajuan'] || $data['pengajuan']->mahasiswa_id != $this->session->userdata('mahasiswa_id')) {
            redirect('mahasiswa/pengajuan');
        }

        $data['keywords'] = $this->Pengajuan_model->get_keywords($id);

        $this->_render('mahasiswa/pengajuan/detail', $data);
    }
}
