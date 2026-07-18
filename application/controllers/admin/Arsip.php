<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Arsip extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->_check_role('admin');
        $this->load->model('Arsip_model');
        $this->load->model('Mahasiswa_model');
    }

    public function index()
    {
        $data['title'] = 'Arsip Skripsi Digital - SIMSKRIP';
        $data['user'] = $this->session->userdata();
        $data['arsip'] = $this->Arsip_model->get_all_arsip();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('admin/arsip/index', $data);
        $this->load->view('templates/footer');
    }

    public function create()
    {
        $data['title'] = 'Tambah Arsip Skripsi';
        $data['user'] = $this->session->userdata();
        $data['mahasiswa'] = $this->Mahasiswa_model->get_all();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('admin/arsip/form', $data);
        $this->load->view('templates/footer');
    }

    public function store()
    {
        $post = $this->input->post();
        
        // Handle File Uploads (Skripsi & Jurnal)
        $config['upload_path']   = './uploads/';
        $config['allowed_types'] = 'pdf';
        $config['max_size']      = 10240; // 10MB
        $config['encrypt_name']  = TRUE;

        $this->load->library('upload', $config);

        $file_skripsi = null;
        $file_jurnal = null;

        if (!empty($_FILES['file_skripsi']['name'])) {
            if ($this->upload->do_upload('file_skripsi')) {
                $file_skripsi = $this->upload->data('file_name');
            }
        }

        if (!empty($_FILES['file_jurnal']['name'])) {
            if ($this->upload->do_upload('file_jurnal')) {
                $file_jurnal = $this->upload->data('file_name');
            }
        }

        $data = [
            'mahasiswa_id'      => $post['mahasiswa_id'],
            'judul'             => $post['judul'],
            'abstrak'           => $post['abstrak'],
            'kata_kunci'        => $post['kata_kunci'],
            'dosen_pembimbing1' => $post['dosen_pembimbing1'],
            'dosen_pembimbing2' => $post['dosen_pembimbing2'],
            'tahun_lulus'       => $post['tahun_lulus'],
            'file_skripsi'      => $file_skripsi,
            'file_jurnal'       => $file_jurnal
        ];

        $this->Arsip_model->insert_arsip($data);
        $this->session->set_flashdata('success', 'Arsip skripsi berhasil ditambahkan!');
        redirect('admin/arsip');
    }

    public function hapus($id)
    {
        $arsip = $this->Arsip_model->get_arsip_by_id($id);
        if($arsip) {
            // Delete files physically
            if($arsip->file_skripsi && file_exists('./uploads/' . $arsip->file_skripsi)) {
                @unlink('./uploads/' . $arsip->file_skripsi);
            }
            if($arsip->file_jurnal && file_exists('./uploads/' . $arsip->file_jurnal)) {
                @unlink('./uploads/' . $arsip->file_jurnal);
            }

            $this->Arsip_model->delete_arsip($id);
            $this->session->set_flashdata('success', 'Arsip berhasil dihapus!');
        }
        redirect('admin/arsip');
    }
}
