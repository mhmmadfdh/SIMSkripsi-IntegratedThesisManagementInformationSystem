<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profil extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->_check_role(['admin']);
    }

    public function index()
    {
        $user_id = $this->session->userdata('user_id');
        $data['title'] = 'Profil Administrator - SIMSKRIP';
        $data['user_data'] = $this->db->get_where('users', ['id' => $user_id])->row();

        $this->_render('admin/profil', $data);
    }

    public function update()
    {
        $user_id = $this->session->userdata('user_id');
        $user_data = $this->db->get_where('users', ['id' => $user_id])->row();

        $data = [
            'email' => $this->input->post('email', true),
        ];

        $new_username = $this->input->post('username', true);
        if ($new_username && $new_username != $user_data->username) {
            $existing = $this->db->get_where('users', ['username' => $new_username, 'id !=' => $user_id])->row();
            if ($existing) {
                $this->session->set_flashdata('error', 'Username sudah digunakan.');
                redirect('admin/profil');
            }
            $data['username'] = $new_username;
        }
        
        $this->db->where('id', $user_id);
        if ($this->db->update('users', $data)) {
            $this->session->set_flashdata('success', 'Profil admin berhasil diperbarui!');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui profil.');
        }
        redirect('admin/profil');
    }
}
