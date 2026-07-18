<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa_model extends CI_Model {

    public function get_all() {
        return $this->db->select('mahasiswa.*, users.username, users.is_active, d1.nama as dosbing1_nama, d2.nama as dosbing2_nama, dpa.nama as pa_nama')
                        ->join('users', 'users.id = mahasiswa.user_id')
                        ->join('dosen d1', 'd1.id = mahasiswa.dosen_pembimbing1_id', 'left')
                        ->join('dosen d2', 'd2.id = mahasiswa.dosen_pembimbing2_id', 'left')
                        ->join('dosen dpa', 'dpa.id = mahasiswa.dosen_pa_id', 'left')
                        ->order_by('mahasiswa.nama', 'ASC')
                        ->get('mahasiswa')
                        ->result();
    }

    public function get_by_id($id) {
        return $this->db->select('mahasiswa.*, users.username, users.is_active, users.email as user_email, dpa.nama as pa_nama')
                        ->join('users', 'users.id = mahasiswa.user_id')
                        ->join('dosen dpa', 'dpa.id = mahasiswa.dosen_pa_id', 'left')
                        ->where('mahasiswa.id', $id)
                        ->get('mahasiswa')
                        ->row();
    }

    public function create($user_data, $mhs_data) {
        $this->db->trans_start();
        $this->db->insert('users', $user_data);
        $user_id = $this->db->insert_id();
        $mhs_data['user_id'] = $user_id;
        $this->db->insert('mahasiswa', $mhs_data);
        $mhs_id = $this->db->insert_id();
        $this->db->trans_complete();
        return $this->db->trans_status() ? $mhs_id : false;
    }

    public function update($id, $mhs_data, $user_data = []) {
        $this->db->trans_start();
        $this->db->where('id', $id)->update('mahasiswa', $mhs_data);
        if (!empty($user_data)) {
            $mhs = $this->get_by_id($id);
            if ($mhs) {
                $this->db->where('id', $mhs->user_id)->update('users', $user_data);
            }
        }
        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    public function delete($id) {
        $mhs = $this->get_by_id($id);
        if ($mhs) {
            $this->db->trans_start();
            $this->db->where('id', $id)->delete('mahasiswa');
            $this->db->where('id', $mhs->user_id)->delete('users');
            $this->db->trans_complete();
            return $this->db->trans_status();
        }
        return false;
    }

    public function count_all() {
        return $this->db->count_all('mahasiswa');
    }

    public function is_nim_exists($nim, $exclude_id = null) {
        if ($exclude_id) $this->db->where('id !=', $exclude_id);
        return $this->db->where('nim', $nim)->count_all_results('mahasiswa') > 0;
    }

    public function set_status($id, $status) {
        return $this->db->where('id', $id)->update('mahasiswa', ['status_skripsi' => $status]);
    }
}
