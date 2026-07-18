<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Proposal extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->_check_role('mahasiswa');
        $this->load->model('Proposal_model');
        $this->load->model('Pengajuan_model');
    }

    public function index()
    {
        $data['title'] = 'Upload & Checklist Proposal - SIMSKRIP';
        $data['user'] = $this->session->userdata();
        $mhs_id = $this->session->userdata('mahasiswa_id');

        // Get latest approved pengajuan
        $this->db->where('mahasiswa_id', $mhs_id);
        $this->db->where('status_final', 'disetujui');
        $this->db->order_by('id', 'DESC');
        $pengajuan_acc = $this->db->get('pengajuan_judul')->row();

        $data['pengajuan'] = $pengajuan_acc;
        $data['proposal'] = $this->Proposal_model->get_proposal_by_mahasiswa($mhs_id);
        
        // Checklist logic
        $checklist = $this->Proposal_model->get_checklist($mhs_id);
        if (empty($checklist)) {
            $this->Proposal_model->init_checklist($mhs_id);
            $checklist = $this->Proposal_model->get_checklist($mhs_id);
        }
        $data['checklist'] = $checklist;

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('mahasiswa/proposal/index', $data);
        $this->load->view('templates/footer');
    }

    public function upload()
    {
        $mhs_id = $this->session->userdata('mahasiswa_id');
        $pengajuan_id = $this->input->post('pengajuan_id');
        $judul = $this->input->post('judul');

        $config['upload_path']   = './uploads/';
        $config['allowed_types'] = 'pdf|doc|docx';
        $config['max_size']      = 5120; // 5MB
        $config['encrypt_name']  = TRUE;

        $this->load->library('upload', $config);

        if ($this->upload->do_upload('file_proposal')) {
            $upload_data = $this->upload->data();
            $filename = $upload_data['file_name'];

            // Check if exist
            $existing = $this->Proposal_model->get_proposal_by_mahasiswa($mhs_id);
            if ($existing) {
                // Update
                $update_data = [
                    'file_proposal' => $filename,
                    'status' => 'diajukan'
                ];
                $this->Proposal_model->update_proposal($existing->id, $update_data);
                
                // Delete old file if needed
                if($existing->file_proposal && file_exists('./uploads/' . $existing->file_proposal)) {
                    @unlink('./uploads/' . $existing->file_proposal);
                }
            } else {
                // Insert
                $insert_data = [
                    'mahasiswa_id' => $mhs_id,
                    'pengajuan_judul_id' => $pengajuan_id,
                    'judul' => $judul,
                    'file_proposal' => $filename,
                    'status' => 'diajukan',
                    'tanggal_upload' => date('Y-m-d H:i:s')
                ];
                $this->Proposal_model->insert_proposal($insert_data);
            }

            $this->session->set_flashdata('success', 'File proposal berhasil diupload!');
        } else {
            $this->session->set_flashdata('error', $this->upload->display_errors('',''));
        }

        redirect('mahasiswa/proposal');
    }

    public function upload_bukti_syarat()
    {
        $mhs_id = $this->session->userdata('mahasiswa_id');
        $check_id = $this->input->post('checklist_id');

        $config['upload_path']   = './uploads/';
        $config['allowed_types'] = 'pdf|jpg|jpeg|png';
        $config['max_size']      = 2048; // 2MB
        $config['encrypt_name']  = TRUE;

        $this->load->library('upload', $config);

        if ($this->upload->do_upload('file_bukti')) {
            $upload_data = $this->upload->data();
            $filename = $upload_data['file_name'];

            $update_data = [
                'file_bukti' => $filename
            ];
            
            $this->Proposal_model->update_checklist($check_id, $mhs_id, $update_data);
            $this->session->set_flashdata('success', 'Bukti persyaratan berhasil diupload.');
        } else {
            $this->session->set_flashdata('error', $this->upload->display_errors('',''));
        }
        redirect('mahasiswa/proposal');
    }
}
