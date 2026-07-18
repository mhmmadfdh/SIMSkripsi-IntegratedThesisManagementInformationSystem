<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Persetujuan extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->check_role('dosen');
        
        // Cek apakah jabatannya Dekan / Wakil Dekan
        $jabatan = $this->session->userdata('jabatan_struktural');
        if($jabatan != 'Dekan' && $jabatan != 'Wakil Dekan') {
            $this->session->set_flashdata('error', 'Akses ditolak. Halaman ini hanya untuk Dekan / Wakil Dekan.');
            redirect('dosen/dashboard');
        }
        $this->load->model('Ujian_model');
    }

    public function index() {
        $data['title'] = 'Persetujuan Dekan';
        
        // Tab 1: Surat Pengantar Penelitian
        $this->db->select('m.*, d1.nama as dosbing1_nama, d2.nama as dosbing2_nama');
        $this->db->from('mahasiswa m');
        $this->db->join('dosen d1', 'm.dosen_pembimbing1_id = d1.id', 'left');
        $this->db->join('dosen d2', 'm.dosen_pembimbing2_id = d2.id', 'left');
        $this->db->where_in('m.status_pengantar_penelitian', ['menunggu_dekan', 'menunggu_penerbitan', 'selesai']);
        $this->db->order_by('FIELD(m.status_pengantar_penelitian, "menunggu_dekan", "menunggu_penerbitan", "selesai")');
        $this->db->order_by('m.updated_at', 'DESC');
        $data['mhs_list'] = $this->db->get()->result();

        $this->_render('dosen/persetujuan/index', $data);
    }

    // === ACC Surat Pengantar Penelitian ===
    public function acc_surat($mahasiswa_id) {
        $this->db->where('id', $mahasiswa_id)->update('mahasiswa', [
            'status_pengantar_penelitian' => 'menunggu_penerbitan',
            'acc_dekan_at' => date('Y-m-d H:i:s'),
            'acc_dekan_by' => $this->session->userdata('dosen_id'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        $mhs = $this->db->get_where('mahasiswa', ['id' => $mahasiswa_id])->row();

        $admin_list = $this->db->get_where('users', ['role' => 'admin'])->result();
        foreach($admin_list as $adm) {
            $this->_send_notification($adm->id, 'admin', 'Pengantar Penelitian ACC Dekan', "Dekan telah menyetujui penerbitan surat pengantar untuk {$mhs->nama}. Silakan terbitkan suratnya.", 'admin/ujian/layanan_dokumen');
        }

        $this->session->set_flashdata('success', 'Berhasil memberikan ACC digital pada surat pengantar penelitian mahasiswa tersebut.');
        redirect('dosen/persetujuan');
    }

    public function tolak_surat($mahasiswa_id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $catatan = $this->input->post('catatan');

            $this->db->where('id', $mahasiswa_id)->update('mahasiswa', [
                'status_pengantar_penelitian' => 'ditolak',
                'catatan_dokumen' => "Ditolak oleh Dekan: " . $catatan,
                'file_blanko_bimbingan' => null,
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            $this->_send_notification($mahasiswa_id, 'mahasiswa', 'Surat Pengantar Ditolak', 'Pengajuan surat pengantar ditolak oleh Dekan. Silakan periksa hal. Bimbingan.', 'mahasiswa/bimbingan');
            
            $admin_list = $this->db->get_where('users', ['role' => 'admin'])->result();
            foreach($admin_list as $adm) {
                $this->_send_notification($adm->id, 'admin', 'Surat Pengantar Ditolak Dekan', "Dekan menolak pengajuan surat pengantar untuk mahasiswa ID $mahasiswa_id.", 'admin/ujian/layanan_dokumen');
            }

            $this->session->set_flashdata('success', 'Pengajuan surat berhasil ditolak dan dikembalikan.');
        }
        redirect('dosen/persetujuan');
    }
}
