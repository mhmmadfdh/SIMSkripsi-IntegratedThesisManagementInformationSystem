<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profil extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->_check_role(['dosen']);
        $this->load->model('Dosen_model');
    }

    public function index()
    {
        $dosen_id = $this->session->userdata('dosen_id');
        $data['title'] = 'Profil Saya - SIMSKRIP';
        $data['dsn'] = $this->Dosen_model->get_by_id($dosen_id);

        $this->_render('dosen/profil', $data);
    }

    public function update()
    {
        $dosen_id = $this->session->userdata('dosen_id');
        $dosen_data = [
            'nama'      => $this->input->post('nama', true),
            'email'     => $this->input->post('email', true),
            'no_hp'     => $this->input->post('no_hp', true),
            'prodi'     => $this->input->post('prodi', true),
            'fakultas'  => $this->input->post('fakultas', true),
            'jabatan_fungsional' => $this->input->post('jabatan', true),
            'pangkat'   => $this->input->post('pangkat', true)
        ];

        if ($this->Dosen_model->update($dosen_id, $dosen_data)) {
            // Update session if name changed
            $this->session->set_userdata('nama', $dosen_data['nama']);
            $this->session->set_flashdata('success', 'Profil berhasil diperbarui!');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui profil.');
        }
        redirect('dosen/profil');
    }


}
