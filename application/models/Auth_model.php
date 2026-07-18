<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth_model extends CI_Model {

    public function get_user_by_username($username)
    {
        return $this->db->get_where('users', ['username' => $username])->row();
    }

    public function get_mahasiswa_by_user($user_id)
    {
        return $this->db->get_where('mahasiswa', ['user_id' => $user_id])->row();
    }

    public function get_dosen_by_user($user_id)
    {
        return $this->db->get_where('dosen', ['user_id' => $user_id])->row();
    }

    public function update_last_login($user_id)
    {
        $this->db->where('id', $user_id);
        $this->db->update('users', ['last_login' => date('Y-m-d H:i:s')]);
    }
}
