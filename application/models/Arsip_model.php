<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Arsip_model extends CI_Model {

    public function get_all_arsip()
    {
        $this->db->select('arsip_skripsi.*, mahasiswa.nama, mahasiswa.nim, mahasiswa.prodi');
        $this->db->from('arsip_skripsi');
        $this->db->join('mahasiswa', 'mahasiswa.id = arsip_skripsi.mahasiswa_id');
        $this->db->order_by('arsip_skripsi.tahun_lulus', 'DESC');
        $this->db->order_by('arsip_skripsi.created_at', 'DESC');
        return $this->db->get()->result();
    }

    public function get_arsip_by_id($id)
    {
        $this->db->select('arsip_skripsi.*, mahasiswa.nama, mahasiswa.nim, mahasiswa.prodi');
        $this->db->from('arsip_skripsi');
        $this->db->join('mahasiswa', 'mahasiswa.id = arsip_skripsi.mahasiswa_id');
        $this->db->where('arsip_skripsi.id', $id);
        return $this->db->get()->row();
    }

    public function insert_arsip($data)
    {
        return $this->db->insert('arsip_skripsi', $data);
    }

    public function update_arsip($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('arsip_skripsi', $data);
    }

    public function delete_arsip($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('arsip_skripsi');
    }
}
