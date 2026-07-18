<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Proposal extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->_check_role('admin');
        $this->load->model('Proposal_model');
        $this->load->model('Mahasiswa_model');
    }

    public function index()
    {
        $data['title'] = 'Verifikasi Proposal - SIMSKRIP';
        $data['user'] = $this->session->userdata();

        // Get all proposal and checklists
        // For simplicity we use query builder here
        $this->db->select('proposal.*, mahasiswa.nama, mahasiswa.nim');
        $this->db->from('proposal');
        $this->db->join('mahasiswa', 'mahasiswa.id = proposal.mahasiswa_id');
        $this->db->order_by('proposal.created_at', 'DESC');
        $data['proposals'] = $this->db->get()->result();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('admin/proposal/index', $data);
        $this->load->view('templates/footer');
    }

    public function verifikasi($id)
    {
        $data['title'] = 'Detail Verifikasi Proposal';
        $data['user'] = $this->session->userdata();

        $this->db->select('proposal.*, mahasiswa.nama, mahasiswa.nim');
        $this->db->from('proposal');
        $this->db->join('mahasiswa', 'mahasiswa.id = proposal.mahasiswa_id');
        $this->db->where('proposal.id', $id);
        $proposal = $this->db->get()->row();

        if(!$proposal) show_404();
        
        $data['proposal'] = $proposal;
        $data['checklist'] = $this->Proposal_model->get_checklist($proposal->mahasiswa_id);

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('admin/proposal/detail', $data);
        $this->load->view('templates/footer');
    }

    public function update_checklist()
    {
        $check_id = $this->input->post('checklist_id');
        $mhs_id = $this->input->post('mahasiswa_id');
        $prop_id = $this->input->post('proposal_id');
        $status = $this->input->post('status'); // 1 or 0
        $keterangan = $this->input->post('keterangan');

        $data = [
            'is_completed' => $status,
            'keterangan' => $keterangan,
            'verified_by' => $this->session->userdata('user_id'),
            'verified_at' => date('Y-m-d H:i:s')
        ];

        $this->Proposal_model->update_checklist($check_id, $mhs_id, $data);
        $this->session->set_flashdata('success', 'Status checklist berhasil diupdate.');
        redirect('admin/proposal/verifikasi/'.$prop_id);
    }

    public function final_decision()
    {
        $prop_id = $this->input->post('proposal_id');
        $status = $this->input->post('status'); // disetujui, ditolak, direvisi
        $catatan = $this->input->post('catatan_admin');

        $data = [
            'status' => $status,
            'catatan_admin' => $catatan,
            'tanggal_verifikasi' => date('Y-m-d H:i:s')
        ];

        $this->Proposal_model->update_proposal($prop_id, $data);
        
        // Update status mahasiswa secara otomatis
        $proposal = $this->db->get_where('proposal', ['id' => $prop_id])->row();
        if ($proposal) {
            $new_mhs_status = ($status == 'disetujui') ? 'seminar_proposal' : (($status == 'direvisi') ? 'revisi_proposal' : null);
            if ($new_mhs_status) {
                $this->Mahasiswa_model->set_status($proposal->mahasiswa_id, $new_mhs_status);
                
                // [NEW] OTOMATIS DAFTAR SEMINAR PROPOSAL JIKA DISETUJUI
                if ($status == 'disetujui') {
                    // Cek apakah sudah ada pendaftaran seminar proposal
                    $cek_daftar = $this->db->get_where('pendaftaran_ujian', [
                        'mahasiswa_id' => $proposal->mahasiswa_id,
                        'jenis' => 'seminar_proposal'
                    ])->row();

                    if (!$cek_daftar) {
                        $this->db->insert('pendaftaran_ujian', [
                            'mahasiswa_id' => $proposal->mahasiswa_id,
                            'jenis' => 'seminar_proposal',
                            'file_draft' => $proposal->file_proposal,
                            'status_dosen' => 'disetujui', // Otomatis bypass karena proposal sudah disetujui admin
                            'status_admin' => 'menunggu',  // Menunggu dijadwalkan
                            'created_at' => date('Y-m-d H:i:s')
                        ]);
                    }
                }
            }
        }
        
        // Notification
        $proposal = $this->db->get_where('proposal', ['id' => $prop_id])->row();
        $this->_send_notification($proposal->mahasiswa_id, 'mahasiswa', "Proposal skripsi Anda telah diperiksa Admin dengan status: " . strtoupper($status), "mahasiswa/proposal");

        $this->session->set_flashdata('success', 'Keputusan akhir proposal berhasil ditetapkan.');
        redirect('admin/proposal');
    }
}
