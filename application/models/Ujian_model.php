<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ujian_model extends CI_Model {

    public function get_pendaftaran_by_mhs($mhs_id) {
        $this->db->select('pendaftaran_ujian.*, jadwal_ujian.tanggal as tgl_ujian, jadwal_ujian.waktu_mulai, jadwal_ujian.ruangan, 
                           p1.nama as p1_nama, p2.nama as p2_nama, p3.nama as p3_nama, p4.nama as p4_nama');
        $this->db->from('pendaftaran_ujian');
        $this->db->join('jadwal_ujian', 'jadwal_ujian.pendaftaran_id = pendaftaran_ujian.id', 'left');
        $this->db->join('dosen_penguji as dp1', 'dp1.jadwal_id = jadwal_ujian.id AND dp1.peran="ketua"', 'left');
        $this->db->join('dosen as p1', 'p1.id = dp1.dosen_id', 'left');
        $this->db->join('dosen_penguji as dp2', 'dp2.jadwal_id = jadwal_ujian.id AND dp2.peran="penguji1"', 'left');
        $this->db->join('dosen as p2', 'p2.id = dp2.dosen_id', 'left');
        $this->db->join('dosen_penguji as dp3', 'dp3.jadwal_id = jadwal_ujian.id AND dp3.peran="penguji2"', 'left');
        $this->db->join('dosen as p3', 'p3.id = dp3.dosen_id', 'left');
        $this->db->join('dosen_penguji as dp4', 'dp4.jadwal_id = jadwal_ujian.id AND dp4.peran="penguji3"', 'left');
        $this->db->join('dosen as p4', 'p4.id = dp4.dosen_id', 'left');
        $this->db->where('pendaftaran_ujian.mahasiswa_id', $mhs_id);
        $this->db->order_by('pendaftaran_ujian.created_at', 'DESC');
        return $this->db->get()->result();
    }

    public function get_jadwal_ujian_dosen($dosen_id) {
        $this->db->select('pendaftaran_ujian.*, mahasiswa.nama as mhs_nama, mahasiswa.nim, pengajuan_judul.judul, 
                           CONCAT(jadwal_ujian.tanggal, " ", jadwal_ujian.waktu_mulai) as jadwal_ujian, jadwal_ujian.ruangan, jadwal_ujian.waktu_mulai');
        $this->db->from('pendaftaran_ujian');
        $this->db->join('mahasiswa', 'mahasiswa.id = pendaftaran_ujian.mahasiswa_id');
        $this->db->join('pengajuan_judul', 'pengajuan_judul.mahasiswa_id = mahasiswa.id AND pengajuan_judul.status_admin="disetujui"', 'left');
        $this->db->join('jadwal_ujian', 'jadwal_ujian.pendaftaran_id = pendaftaran_ujian.id', 'left');
        $this->db->where_in('pendaftaran_ujian.status_admin', ['disetujui', 'dijadwalkan', 'selesai']);
        $this->db->group_start();
            $this->db->join('dosen_penguji', 'dosen_penguji.jadwal_id = jadwal_ujian.id', 'left');
            $this->db->where('dosen_penguji.dosen_id', $dosen_id);
            $this->db->or_where('mahasiswa.dosen_pembimbing1_id', $dosen_id);
        $this->db->group_end();
        $this->db->order_by('jadwal_ujian.tanggal', 'ASC');
        return $this->db->get()->result();
    }

    public function get_pendaftaran_admin() {
        $this->db->select('pendaftaran_ujian.*, mahasiswa.nama as mhs_nama, mahasiswa.nim, pengajuan_judul.judul, jadwal_ujian.tanggal as tgl_ujian, jadwal_ujian.waktu_mulai');
        $this->db->from('pendaftaran_ujian');
        $this->db->join('mahasiswa', 'mahasiswa.id = pendaftaran_ujian.mahasiswa_id');
        $this->db->join('pengajuan_judul', 'pengajuan_judul.mahasiswa_id = mahasiswa.id AND pengajuan_judul.status_admin="disetujui"', 'left');
        $this->db->join('jadwal_ujian', 'jadwal_ujian.pendaftaran_id = pendaftaran_ujian.id', 'left');
        $this->db->order_by('pendaftaran_ujian.created_at', 'DESC');
        return $this->db->get()->result();
    }

    public function get_pendaftaran_by_id($id) {
        $this->db->select('pendaftaran_ujian.*, mahasiswa.nama as mhs_nama, mahasiswa.nim, pengajuan_judul.judul,
                           mahasiswa.dosen_pembimbing1_id, jadwal_ujian.tanggal, jadwal_ujian.waktu_mulai, jadwal_ujian.ruangan,
                           dp1.dosen_id as penguji1_id, dp2.dosen_id as penguji2_id, dp3.dosen_id as penguji3_id, dp4.dosen_id as penguji4_id');
        $this->db->from('pendaftaran_ujian');
        $this->db->join('mahasiswa', 'mahasiswa.id = pendaftaran_ujian.mahasiswa_id');
        $this->db->join('pengajuan_judul', 'pengajuan_judul.mahasiswa_id = mahasiswa.id AND pengajuan_judul.status_final="disetujui"', 'left');
        $this->db->join('jadwal_ujian', 'jadwal_ujian.pendaftaran_id = pendaftaran_ujian.id', 'left');
        $this->db->join('dosen_penguji as dp1', 'dp1.jadwal_id = jadwal_ujian.id AND dp1.peran="ketua"', 'left');
        $this->db->join('dosen_penguji as dp2', 'dp2.jadwal_id = jadwal_ujian.id AND dp2.peran="penguji1"', 'left');
        $this->db->join('dosen_penguji as dp3', 'dp3.jadwal_id = jadwal_ujian.id AND dp3.peran="penguji2"', 'left');
        $this->db->join('dosen_penguji as dp4', 'dp4.jadwal_id = jadwal_ujian.id AND dp4.peran="penguji3"', 'left');
        $this->db->where('pendaftaran_ujian.id', $id);
        return $this->db->get()->row();
    }

    public function get_pendaftaran_dosen_validasi($dosen_id) {
        $this->db->select('pendaftaran_ujian.*, mahasiswa.nama as mhs_nama, mahasiswa.nim, pengajuan_judul.judul');
        $this->db->from('pendaftaran_ujian');
        $this->db->join('mahasiswa', 'mahasiswa.id = pendaftaran_ujian.mahasiswa_id');
        $this->db->join('pengajuan_judul', 'pengajuan_judul.mahasiswa_id = mahasiswa.id AND pengajuan_judul.status_final="disetujui"', 'left');
        $this->db->where('mahasiswa.dosen_pembimbing1_id', $dosen_id);
        $this->db->where('pendaftaran_ujian.status_dosen', 'menunggu');
        $this->db->order_by('pendaftaran_ujian.created_at', 'DESC');
        return $this->db->get()->result();
    }

    public function insert($data) {
        return $this->db->insert('pendaftaran_ujian', $data);
    }

    public function update($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('pendaftaran_ujian', $data);
    }
}
