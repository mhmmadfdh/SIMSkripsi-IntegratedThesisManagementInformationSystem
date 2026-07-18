<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengajuan_model extends CI_Model {

    // ====== MAHASISWA ======
    public function get_by_mahasiswa($mahasiswa_id) {
        return $this->db->select('pengajuan_judul.*, d1.nama as dosbing1_nama, d2.nama as dosbing2_nama, dr.nama as rekomendasi_nama, dpa.nama as pa_nama')
                        ->join('dosen d1', 'd1.id = pengajuan_judul.dosen_pembimbing1_id', 'left')
                        ->join('dosen d2', 'd2.id = pengajuan_judul.dosen_pembimbing2_id', 'left')
                        ->join('dosen dr', 'dr.id = pengajuan_judul.rekomendasi_dosen_id', 'left')
                        ->join('dosen dpa', 'dpa.id = pengajuan_judul.dosen_pa_id', 'left')
                        ->where('mahasiswa_id', $mahasiswa_id)
                        ->order_by('created_at', 'DESC')
                        ->get('pengajuan_judul')
                        ->result();
    }

    public function get_by_id($id) {
        return $this->db->select('pengajuan_judul.*, mahasiswa.nama as mhs_nama, mahasiswa.nim, d1.nama as dosbing1_nama, d2.nama as dosbing2_nama, dpa.nama as pa_nama')
                        ->join('mahasiswa', 'mahasiswa.id = pengajuan_judul.mahasiswa_id')
                        ->join('dosen d1', 'd1.id = pengajuan_judul.dosen_pembimbing1_id', 'left')
                        ->join('dosen d2', 'd2.id = pengajuan_judul.dosen_pembimbing2_id', 'left')
                        ->join('dosen dpa', 'dpa.id = pengajuan_judul.dosen_pa_id', 'left')
                        ->where('pengajuan_judul.id', $id)
                        ->get('pengajuan_judul')
                        ->row();
    }

    public function create($data) {
        // Hitung pengajuan ke berapa
        $count = $this->db->where('mahasiswa_id', $data['mahasiswa_id'])->count_all_results('pengajuan_judul');
        $data['pengajuan_ke'] = $count + 1;
        $data['created_at'] = date('Y-m-d H:i:s');
        
        $this->db->insert('pengajuan_judul', $data);
        return $this->db->insert_id();
    }

    public function update($id, $data) {
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->db->where('id', $id)->update('pengajuan_judul', $data);
    }

    // ====== KEYWORDS ======
    public function add_keywords($pengajuan_id, $keywords = [], $judul_ke = 1) {
        foreach ($keywords as $kw) {
            $kw = trim($kw);
            if (!empty($kw)) {
                $this->db->insert('judul_keywords', [
                    'pengajuan_id' => $pengajuan_id,
                    'judul_ke' => $judul_ke,
                    'keyword' => $kw
                ]);
            }
        }
    }

    public function get_keywords($pengajuan_id, $judul_ke = null) {
        $this->db->where('pengajuan_id', $pengajuan_id);
        if ($judul_ke !== null) {
            $this->db->where('judul_ke', $judul_ke);
        }
        return $this->db->get('judul_keywords')->result();
    }

    // ====== DOSEN ======
    public function get_pending_dosen($dosen_id) {
        return $this->db->select('pengajuan_judul.*, mahasiswa.nama as mhs_nama, mahasiswa.nim')
                        ->join('mahasiswa', 'mahasiswa.id = pengajuan_judul.mahasiswa_id')
                        ->where('pengajuan_judul.status_dosen', 'menunggu')
                        ->group_start()
                            ->where('pengajuan_judul.dosen_pembimbing1_id', $dosen_id)
                            ->or_where('pengajuan_judul.dosen_pembimbing2_id', $dosen_id)
                        ->group_end()
                        ->order_by('pengajuan_judul.created_at', 'DESC')
                        ->get('pengajuan_judul')
                        ->result();
    }

    public function get_all_dosen($dosen_id) {
        return $this->db->select('pengajuan_judul.*, mahasiswa.nama as mhs_nama, mahasiswa.nim')
                        ->join('mahasiswa', 'mahasiswa.id = pengajuan_judul.mahasiswa_id')
                        ->group_start()
                            ->where('pengajuan_judul.dosen_pembimbing1_id', $dosen_id)
                            ->or_where('pengajuan_judul.dosen_pembimbing2_id', $dosen_id)
                        ->group_end()
                        ->order_by('pengajuan_judul.created_at', 'DESC')
                        ->get('pengajuan_judul')
                        ->result();
    }

    public function get_pending_pa($dosen_id) {
        return $this->db->select('pengajuan_judul.*, mahasiswa.nama as mhs_nama, mahasiswa.nim')
                        ->join('mahasiswa', 'mahasiswa.id = pengajuan_judul.mahasiswa_id')
                        ->where('pengajuan_judul.dosen_korektor_id', $dosen_id)
                        ->where('pengajuan_judul.status_admin', 'distribusi')
                        ->where('pengajuan_judul.status_korektor', 'proses')
                        ->order_by('pengajuan_judul.created_at', 'DESC')
                        ->get('pengajuan_judul')
                        ->result();
    }

    public function get_all_pa($dosen_id) {
        return $this->db->select('pengajuan_judul.*, mahasiswa.nama as mhs_nama, mahasiswa.nim')
                        ->join('mahasiswa', 'mahasiswa.id = pengajuan_judul.mahasiswa_id')
                        ->where('pengajuan_judul.dosen_korektor_id', $dosen_id)
                        ->order_by('pengajuan_judul.created_at', 'DESC')
                        ->get('pengajuan_judul')
                        ->result();
    }

    public function koreksi_pa($id, $catatan) {
        return $this->update($id, [
            'status_korektor' => 'selesai',
            'catatan_korektor' => $catatan,
            'status_pa' => 'selesai',
            'catatan_pa' => $catatan,
            'tanggal_respon_pa' => date('Y-m-d H:i:s')
        ]);
    }

    public function approve_dosen($id, $status, $catatan = '') {
        return $this->update($id, [
            'status_dosen' => $status,
            'catatan_dosen' => $catatan,
            'tanggal_respon_dosen' => date('Y-m-d H:i:s')
        ]);
    }

    // ====== ADMIN ======
    public function get_all_admin() {
        return $this->db->select('pengajuan_judul.*, mahasiswa.nama as mhs_nama, mahasiswa.nim, d1.nama as dosbing1_nama, dpa.nama as pa_nama')
                        ->join('mahasiswa', 'mahasiswa.id = pengajuan_judul.mahasiswa_id')
                        ->join('dosen d1', 'd1.id = pengajuan_judul.dosen_pembimbing1_id', 'left')
                        ->join('dosen dpa', 'dpa.id = pengajuan_judul.dosen_pa_id', 'left')
                        ->order_by('pengajuan_judul.created_at', 'DESC')
                        ->get('pengajuan_judul')
                        ->result();
    }

    public function get_pending_admin() {
        return $this->db->select('pengajuan_judul.*, mahasiswa.nama as mhs_nama, mahasiswa.nim, dpa.nama as pa_nama')
                        ->join('mahasiswa', 'mahasiswa.id = pengajuan_judul.mahasiswa_id')
                        ->join('dosen dpa', 'dpa.id = pengajuan_judul.dosen_pa_id', 'left')
                        ->group_start()
                            ->where('pengajuan_judul.status_admin', 'menunggu')
                            ->or_where('pengajuan_judul.status_pa', 'selesai')
                        ->group_end()
                        ->order_by('pengajuan_judul.created_at', 'DESC')
                        ->get('pengajuan_judul')
                        ->result();
    }

    public function approve_admin($id, $status, $catatan = '', $rekomendasi = '') {
        $data = [
            'status_admin' => $status,
            'catatan_admin' => $catatan,
            'tanggal_respon_admin' => date('Y-m-d H:i:s'),
            'status_final' => $status
        ];
        if (!empty($rekomendasi)) {
            $data['rekomendasi_perbaikan'] = $rekomendasi;
        }
        return $this->update($id, $data);
    }

    public function count_pengajuan_mahasiswa($mahasiswa_id) {
        return $this->db->where('mahasiswa_id', $mahasiswa_id)->count_all_results('pengajuan_judul');
    }
}
