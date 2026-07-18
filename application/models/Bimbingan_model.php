<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Bimbingan_model extends CI_Model {

    public function get_bimbingan_by_mahasiswa($mhs_id) {
        $this->db->select('bimbingan.*, dosen.nama as dosen_nama');
        $this->db->from('bimbingan');
        $this->db->join('dosen', 'dosen.id = bimbingan.dosen_id');
        $this->db->where('bimbingan.mahasiswa_id', $mhs_id);
        $this->db->order_by('bimbingan.created_at', 'DESC');
        return $this->db->get()->result();
    }

    public function get_bimbingan_by_dosen($dosen_id) {
        // Mendapatkan daftar mahasiswa bimbingan beserta jumlah bimbingannya
        $this->db->select('mahasiswa.id as mhs_id, mahasiswa.nim, mahasiswa.nama, mahasiswa.prodi, pengajuan_judul.judul,
                           COUNT(bimbingan.id) as total_bimbingan,
                           MAX(bimbingan.created_at) as bimbingan_terakhir');
        $this->db->from('mahasiswa');
        $this->db->join('pengajuan_judul', 'pengajuan_judul.mahasiswa_id = mahasiswa.id AND pengajuan_judul.status_admin = "disetujui"');
        $this->db->join('bimbingan', 'bimbingan.mahasiswa_id = mahasiswa.id AND bimbingan.dosen_id = '.$dosen_id, 'left');
        $this->db->where('(mahasiswa.dosen_pembimbing1_id = '.$dosen_id.' OR mahasiswa.dosen_pembimbing2_id = '.$dosen_id.')');
        $this->db->group_by('mahasiswa.id');
        return $this->db->get()->result();
    }

    public function get_detail_bimbingan_mhs($mhs_id, $dosen_id = null) {
        $this->db->select('bimbingan.*, dosen.nama as dosen_nama');
        $this->db->from('bimbingan');
        $this->db->join('dosen', 'dosen.id = bimbingan.dosen_id');
        $this->db->where('bimbingan.mahasiswa_id', $mhs_id);
        if($dosen_id) {
            $this->db->where('bimbingan.dosen_id', $dosen_id);
        }
        $this->db->order_by('bimbingan.created_at', 'DESC');
        return $this->db->get()->result();
    }

    public function get_bimbingan_by_id($id) {
        $this->db->select('bimbingan.*, mahasiswa.nama as mhs_nama, mahasiswa.nim, dosen.nama as dosen_nama');
        $this->db->from('bimbingan');
        $this->db->join('mahasiswa', 'mahasiswa.id = bimbingan.mahasiswa_id');
        $this->db->join('dosen', 'dosen.id = bimbingan.dosen_id');
        $this->db->where('bimbingan.id', $id);
        return $this->db->get()->row();
    }

    public function get_active_judul($mhs_id) {
        $this->db->where('mahasiswa_id', $mhs_id);
        $this->db->where('status_admin', 'disetujui');
        return $this->db->get('pengajuan_judul')->row();
    }

    public function insert($data) {
        return $this->db->insert('bimbingan', $data);
    }

    public function update($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('bimbingan', $data);
    }

    // Fungsi menghitung status progres: lancar vs terlambat
    // Contoh: Lancar jika jarak bimbingan terakhir kurang dari 30 hari
    public function get_status_progres($mhs_id) {
        $this->db->select('created_at');
        $this->db->where('mahasiswa_id', $mhs_id);
        $this->db->order_by('created_at', 'DESC');
        $this->db->limit(1);
        $last = $this->db->get('bimbingan')->row();

        if(!$last) return 'Belum Bimbingan';

        $last_date = strtotime($last->created_at);
        $now = time();
        $diff = round(($now - $last_date) / (60 * 60 * 24));

        if($diff > 30) {
            return 'Terlambat (Lebih dari 30 hari)';
        } elseif ($diff > 14) {
            return 'Peringatan (Lebih dari 14 hari)';
        } else {
            return 'Lancar';
        }
    }
}
