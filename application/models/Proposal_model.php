<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Proposal_model extends CI_Model {

    public function get_proposal_by_mahasiswa($mahasiswa_id)
    {
        return $this->db->get_where('proposal', ['mahasiswa_id' => $mahasiswa_id])->row();
    }

    public function insert_proposal($data)
    {
        return $this->db->insert('proposal', $data);
    }

    public function update_proposal($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('proposal', $data);
    }

    // Checklist requirements
    public function get_checklist($mahasiswa_id)
    {
        $this->db->where('mahasiswa_id', $mahasiswa_id);
        $this->db->order_by('urutan', 'ASC');
        return $this->db->get('checklist_skripsi')->result();
    }

    public function init_checklist($mahasiswa_id)
    {
        // Default requirement items
        $items = [
            'Scan KTM',
            'Transkrip Nilai Terakhir (Lulus > 120 SKS)',
            'Sertifikat TOEFL',
            'Bukti Bebas SPP',
            'Sertifikat Kompetensi / PKKMB'
        ];
        
        $data = [];
        $i = 1;
        foreach($items as $item) {
            $data[] = [
                'mahasiswa_id' => $mahasiswa_id,
                'item'         => $item,
                'is_completed' => 0,
                'urutan'       => $i++
            ];
        }
        if(!empty($data)) {
            $this->db->insert_batch('checklist_skripsi', $data);
        }
    }

    public function update_checklist($id, $mahasiswa_id, $data)
    {
        $this->db->where('id', $id);
        $this->db->where('mahasiswa_id', $mahasiswa_id);
        return $this->db->update('checklist_skripsi', $data);
    }
}
