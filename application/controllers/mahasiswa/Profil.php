<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profil extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->_check_role(['mahasiswa']);
        $this->load->model('Mahasiswa_model');
    }

    public function index()
    {
        $mhs_id = $this->session->userdata('mahasiswa_id');
        $data['title'] = 'Profil Saya - SIMSKRIP';
        $data['mhs'] = $this->Mahasiswa_model->get_by_id($mhs_id);

        $this->_render('mahasiswa/profil', $data);
    }

    public function update()
    {
        $mhs_id = $this->session->userdata('mahasiswa_id');
        $mhs_data = [
            'nama'      => $this->input->post('nama', true),
            'email'     => $this->input->post('email', true),
            'no_hp'     => $this->input->post('no_hp', true),
            'alamat'    => $this->input->post('alamat', true),
            'semester'  => $this->input->post('semester', true)
        ];

        $user_data = [
            'email' => $this->input->post('email', true)
        ];

        if ($this->Mahasiswa_model->update($mhs_id, $mhs_data, $user_data)) {
            // Update session if name changed
            $this->session->set_userdata('nama', $mhs_data['nama']);
            $this->session->set_flashdata('success', 'Profil berhasil diperbarui!');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui profil.');
        }
        redirect('mahasiswa/profil');
    }
}
