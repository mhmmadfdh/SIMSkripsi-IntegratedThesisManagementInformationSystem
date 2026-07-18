<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dosen_model extends CI_Model {

    public function get_all() {
        return $this->db->select('dosen.*, users.username, users.is_active')
                        ->join('users', 'users.id = dosen.user_id')
                        ->order_by('dosen.nama', 'ASC')
                        ->get('dosen')
                        ->result();
    }

    public function get_by_id($id) {
        return $this->db->select('dosen.*, users.username, users.is_active, users.email as user_email')
                        ->join('users', 'users.id = dosen.user_id')
                        ->where('dosen.id', $id)
                        ->get('dosen')
                        ->row();
    }

    public function get_all_simple() {
        return $this->db->select('id, nama, nidn')->order_by('nama', 'ASC')->get('dosen')->result();
    }

    public function create($user_data, $dosen_data) {
        $this->db->trans_start();
        $this->db->insert('users', $user_data);
        $user_id = $this->db->insert_id();
        $dosen_data['user_id'] = $user_id;
        $this->db->insert('dosen', $dosen_data);
        $dosen_id = $this->db->insert_id();
        $this->db->trans_complete();
        return $this->db->trans_status() ? $dosen_id : false;
    }

    public function update($id, $dosen_data, $user_data = []) {
        $this->db->trans_start();
        $this->db->where('id', $id)->update('dosen', $dosen_data);
        if (!empty($user_data)) {
            $dsn = $this->get_by_id($id);
            if ($dsn) {
                $this->db->where('id', $dsn->user_id)->update('users', $user_data);
            }
        }
        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    public function delete($id) {
        $dsn = $this->get_by_id($id);
        if ($dsn) {
            $this->db->trans_start();
            $this->db->where('id', $id)->delete('dosen');
            $this->db->where('id', $dsn->user_id)->delete('users');
            $this->db->trans_complete();
            return $this->db->trans_status();
        }
        return false;
    }

    public function get_keahlian($dosen_id) {
        return $this->db->where('dosen_id', $dosen_id)->get('keahlian_dosen')->result();
    }

    public function add_keahlian($dosen_id, $keyword) {
        return $this->db->insert('keahlian_dosen', ['dosen_id' => $dosen_id, 'keyword' => $keyword]);
    }

    public function delete_keahlian($id) {
        return $this->db->where('id', $id)->delete('keahlian_dosen');
    }

    public function get_jurnal($dosen_id) {
        return $this->db->where('dosen_id', $dosen_id)->order_by('tahun', 'DESC')->get('jurnal_dosen')->result();
    }

    public function add_jurnal($data) {
        return $this->db->insert('jurnal_dosen', $data);
    }

    public function delete_jurnal($id) {
        return $this->db->where('id', $id)->delete('jurnal_dosen');
    }

    public function count_bimbingan_aktif($dosen_id) {
        return $this->db->group_start()
                        ->where('dosen_pembimbing1_id', $dosen_id)
                        ->or_where('dosen_pembimbing2_id', $dosen_id)
                        ->group_end()
                        ->where('status_skripsi !=', 'selesai')
                        ->count_all_results('mahasiswa');
    }
}
