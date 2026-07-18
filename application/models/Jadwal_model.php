<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jadwal_model extends CI_Model {

    // --- MANAJEMEN JADWAL (DOSEN) ---

    public function get_jadwal_by_dosen($dosen_id)
    {
        return $this->db->where('dosen_id', $dosen_id)
                        ->order_by('tanggal', 'DESC')
                        ->order_by('jam_mulai', 'DESC')
                        ->get('jadwal_dosen')
                        ->result();
    }

    public function insert_jadwal($data)
    {
        return $this->db->insert('jadwal_dosen', $data);
    }

    public function update_jadwal($id, $data)
    {
        return $this->db->where('id', $id)->update('jadwal_dosen', $data);
    }

    public function get_jadwal_by_id($id)
    {
        return $this->db->get_where('jadwal_dosen', ['id' => $id])->row();
    }

    // --- MANAJEMEN BOOKING (MAHASISWA) ---

    public function get_available_jadwal()
    {
        // Get active schedules that haven't passed today's date
        $this->db->select('jadwal_dosen.*, dosen.nama as nama_dosen');
        $this->db->from('jadwal_dosen');
        $this->db->join('dosen', 'dosen.id = jadwal_dosen.dosen_id');
        $this->db->where('jadwal_dosen.status', 'aktif');
        $this->db->where('jadwal_dosen.tanggal >=', date('Y-m-d'));
        return $this->db->get()->result();
    }

    public function get_jadwal_dosen_detail($dosen_id)
    {
        return $this->db->where(['dosen_id' => $dosen_id, 'status' => 'aktif'])
                        ->where('tanggal >=', date('Y-m-d'))
                        ->get('jadwal_dosen')
                        ->result();
    }

    public function insert_booking($data)
    {
        return $this->db->insert('booking_jadwal', $data);
    }

    public function get_booking_by_mahasiswa($mhs_id)
    {
        $this->db->select('booking_jadwal.*, jadwal_dosen.tanggal, jadwal_dosen.jam_mulai, jadwal_dosen.jam_selesai, jadwal_dosen.lokasi, dosen.nama as nama_dosen');
        $this->db->from('booking_jadwal');
        $this->db->join('jadwal_dosen', 'jadwal_dosen.id = booking_jadwal.jadwal_id');
        $this->db->join('dosen', 'dosen.id = jadwal_dosen.dosen_id');
        $this->db->where('booking_jadwal.mahasiswa_id', $mhs_id);
        $this->db->order_by('jadwal_dosen.tanggal', 'DESC');
        return $this->db->get()->result();
    }

    public function get_applicants_by_jadwal($jadwal_id)
    {
        $this->db->select('booking_jadwal.*, mahasiswa.nama, mahasiswa.nim, mahasiswa.prodi');
        $this->db->from('booking_jadwal');
        $this->db->join('mahasiswa', 'mahasiswa.id = booking_jadwal.mahasiswa_id');
        $this->db->where('jadwal_id', $jadwal_id);
        $this->db->where('booking_jadwal.status !=', 'batal');
        return $this->db->get()->result();
    }

    public function count_current_bookings($jadwal_id)
    {
        return $this->db->where(['jadwal_id' => $jadwal_id, 'status' => 'booking'])->count_all_results('booking_jadwal');
    }

    public function cancel_booking($id, $mhs_id)
    {
        return $this->db->where(['id' => $id, 'mahasiswa_id' => $mhs_id])->update('booking_jadwal', ['status' => 'batal']);
    }
}
