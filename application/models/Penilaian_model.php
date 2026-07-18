<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Penilaian_model extends CI_Model {

    public function get_penilaian_by_pendaftaran($pendaftaran_id) {
        $this->db->select('penilaian.*, dosen.nama as penguji_nama');
        $this->db->from('penilaian');
        $this->db->join('dosen', 'dosen.id = penilaian.dosen_id');
        $this->db->where('penilaian.pendaftaran_id', $pendaftaran_id);
        return $this->db->get()->result();
    }

    public function get_nilai_dosen($pendaftaran_id, $dosen_id) {
        return $this->db->get_where('penilaian', [
            'pendaftaran_id' => $pendaftaran_id,
            'dosen_id' => $dosen_id
        ])->row();
    }

    public function simpan_nilai($data) {
        // Cek apakah sudah ada
        $exist = $this->get_nilai_dosen($data['pendaftaran_id'], $data['dosen_id']);
        if($exist) {
            $this->db->where('id', $exist->id);
            return $this->db->update('penilaian', [
                'nilai_angka' => $data['nilai_angka'],
                'catatan_revisi' => $data['catatan_revisi'],
                'acc_revisi' => isset($data['acc_revisi']) ? $data['acc_revisi'] : 0,
                'updated_at' => date('Y-m-d H:i:s')
            ]);
        } else {
            return $this->db->insert('penilaian', $data);
        }
    }

    public function get_rata_rata_nilai($pendaftaran_id) {
        $this->db->select_avg('nilai_angka', 'rata_rata');
        $this->db->where('pendaftaran_id', $pendaftaran_id);
        $res = $this->db->get('penilaian')->row();
        return $res ? round($res->rata_rata, 1) : 0;
    }
}
