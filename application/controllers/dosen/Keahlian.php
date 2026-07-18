<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Keahlian extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->_check_role(['dosen']);
        $this->load->model('Dosen_model');
    }

    public function index()
    {
        $dosen_id = $this->session->userdata('dosen_id');
        $data['title'] = 'Kelola Keahlian & Jurnal - SIMSKRIP';
        $data['dsn'] = $this->Dosen_model->get_by_id($dosen_id);
        $data['keahlian'] = $this->Dosen_model->get_keahlian($dosen_id);
        $data['jurnal'] = $this->Dosen_model->get_jurnal($dosen_id);

        $this->_render('dosen/keahlian', $data);
    }

    public function tambah_keahlian()
    {
        $dosen_id = $this->session->userdata('dosen_id');
        $keyword = $this->input->post('keyword', true);
        
        if ($keyword) {
            $this->Dosen_model->add_keahlian($dosen_id, $keyword);
            $this->session->set_flashdata('success', 'Keahlian berhasil ditambah!');
        }
        redirect('dosen/keahlian');
    }

    public function hapus_keahlian($id)
    {
        $dosen_id = $this->session->userdata('dosen_id');
        $keahlian = $this->db->get_where('keahlian_dosen', ['id' => $id, 'dosen_id' => $dosen_id])->row();
        
        if ($keahlian) {
            $this->Dosen_model->delete_keahlian($id);
            $this->session->set_flashdata('success', 'Keahlian berhasil dihapus!');
        }
        redirect('dosen/keahlian');
    }

    public function tambah_jurnal()
    {
        $dosen_id = $this->session->userdata('dosen_id');
        $data = [
            'dosen_id'    => $dosen_id,
            'judul'       => $this->input->post('judul', true),
            'nama_jurnal' => $this->input->post('nama_jurnal', true),
            'tahun'       => $this->input->post('tahun', true),
            'url'         => $this->input->post('url', true),
            'keywords'    => $this->input->post('keywords', true),
            'abstrak'     => $this->input->post('abstrak', true)
        ];

        if ($data['judul']) {
            $this->Dosen_model->add_jurnal($data);
            $this->session->set_flashdata('success', 'Data jurnal berhasil ditambah!');
        }
        redirect('dosen/keahlian');
    }

    public function hapus_jurnal($id)
    {
        $dosen_id = $this->session->userdata('dosen_id');
        $jurnal = $this->db->get_where('jurnal_dosen', ['id' => $id, 'dosen_id' => $dosen_id])->row();

        if ($jurnal) {
            $this->Dosen_model->delete_jurnal($id);
            $this->session->set_flashdata('success', 'Data jurnal berhasil dihapus!');
        }
        redirect('dosen/keahlian');
    }
}
