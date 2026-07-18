<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dosen extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->_check_role(['admin']);
        $this->load->model('Dosen_model');
    }

    public function index()
    {
        $data['title'] = 'Data Dosen - SIMSKRIP';
        $data['dosen_list'] = $this->Dosen_model->get_all();
        $this->_render('admin/dosen/index', $data);
    }

    public function create()
    {
        $data['title'] = 'Tambah Dosen - SIMSKRIP';
        
        $this->form_validation->set_rules('nidn', 'NIDN', 'required|trim|is_unique[dosen.nidn]');
        $this->form_validation->set_rules('nama', 'Nama', 'required|trim');
        $this->form_validation->set_rules('username', 'Username', 'required|trim|is_unique[users.username]');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[users.email]');
        
        if ($this->form_validation->run() == FALSE) {
            $this->_render('admin/dosen/form', $data);
        } else {
            $user_data = [
                'username'   => $this->input->post('username', true),
                'password'   => password_hash($this->input->post('password') ?: 'password123', PASSWORD_DEFAULT),
                'email'      => $this->input->post('email', true),
                'role'       => 'dosen',
                'is_active'  => 1,
                'created_at' => date('Y-m-d H:i:s')
            ];

            $dosen_data = [
                'nidn'      => $this->input->post('nidn', true),
                'nama'      => $this->input->post('nama', true),
                'email'     => $this->input->post('email', true),
                'no_hp'     => $this->input->post('no_hp', true),
                'prodi'     => $this->input->post('prodi', true),
                'fakultas'  => $this->input->post('fakultas', true),
                'jabatan_fungsional' => $this->input->post('jabatan', true),
                'jabatan_struktural' => $this->input->post('jabatan_struktural', true) ?: 'Dosen Biasa',
                'pangkat'   => $this->input->post('pangkat', true),
                'kuota_bimbingan' => $this->input->post('kuota') ?: 10,
                'is_kaprodi' => ($this->input->post('jabatan_struktural') == 'Ketua Program Studi') ? 1 : 0,
            ];

            if ($this->Dosen_model->create($user_data, $dosen_data)) {
                $this->_log_activity('Tambah Dosen', 'Menambah dosen: ' . $dosen_data['nama'], 'Dosen');
                $this->session->set_flashdata('success', 'Data dosen berhasil ditambahkan!');
                redirect('admin/dosen');
            } else {
                $this->session->set_flashdata('error', 'Gagal menambahkan data dosen.');
                redirect('admin/dosen/create');
            }
        }
    }

    public function edit($id)
    {
        $data['title'] = 'Edit Dosen - SIMSKRIP';
        $data['dsn'] = $this->Dosen_model->get_by_id($id);
        
        if (!$data['dsn']) {
            $this->session->set_flashdata('error', 'Data dosen tidak ditemukan.');
            redirect('admin/dosen');
        }
        
        $this->form_validation->set_rules('nidn', 'NIDN', 'required|trim');
        $this->form_validation->set_rules('nama', 'Nama', 'required|trim');
        
        if ($this->input->post('username') != $data['dsn']->username) {
            $this->form_validation->set_rules('username', 'Username', 'required|trim|is_unique[users.username]');
        } else {
            $this->form_validation->set_rules('username', 'Username', 'required|trim');
        }
        
        if ($this->form_validation->run() == FALSE) {
            $data['keahlian'] = $this->Dosen_model->get_keahlian($id);
            $data['jurnal'] = $this->Dosen_model->get_jurnal($id);
            $this->_render('admin/dosen/form', $data);
        } else {
            $dosen_data = [
                'nidn'      => $this->input->post('nidn', true),
                'nama'      => $this->input->post('nama', true),
                'email'     => $this->input->post('email', true),
                'no_hp'     => $this->input->post('no_hp', true),
                'prodi'     => $this->input->post('prodi', true),
                'fakultas'  => $this->input->post('fakultas', true),
                'jabatan_fungsional' => $this->input->post('jabatan', true),
                'jabatan_struktural' => $this->input->post('jabatan_struktural', true) ?: 'Dosen Biasa',
                'pangkat'   => $this->input->post('pangkat', true),
                'kuota_bimbingan' => $this->input->post('kuota') ?: 10,
                'is_kaprodi' => ($this->input->post('jabatan_struktural') == 'Ketua Program Studi') ? 1 : 0,
            ];

            $user_data = [];
            if ($this->input->post('username')) {
                $user_data['username'] = $this->input->post('username', true);
            }
            if ($this->input->post('password')) {
                $user_data['password'] = password_hash($this->input->post('password'), PASSWORD_DEFAULT);
            }

            if ($this->Dosen_model->update($id, $dosen_data, $user_data)) {
                $this->_log_activity('Edit Dosen', 'Mengedit dosen: ' . $dosen_data['nama'], 'Dosen');
                $this->session->set_flashdata('success', 'Data dosen berhasil diperbarui!');
                redirect('admin/dosen');
            }
        }
    }

    public function delete($id)
    {
        $dsn = $this->Dosen_model->get_by_id($id);
        if ($dsn && $this->Dosen_model->delete($id)) {
            $this->_log_activity('Hapus Dosen', 'Menghapus dosen: ' . $dsn->nama, 'Dosen');
            $this->session->set_flashdata('success', 'Data dosen berhasil dihapus.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus data.');
        }
        redirect('admin/dosen');
    }

    public function import()
    {
        $config['upload_path']   = './uploads/';
        $config['allowed_types'] = 'csv';
        $config['max_size']      = 2048;
        
        $this->load->library('upload', $config);

        if ($this->upload->do_upload('file_csv')) {
            $file_data = $this->upload->data();
            $file_path = './uploads/' . $file_data['file_name'];
            
            $csv_data = array_map('str_getcsv', file($file_path));
            array_shift($csv_data); // Remove header

            $success_count = 0;
            $fail_count = 0;

            foreach ($csv_data as $row) {
                if(count($row) < 4) continue;

                $nidn     = trim($row[0]);
                $nama     = trim($row[1]);
                $email    = trim($row[2]);
                $fakultas = isset($row[3]) ? trim($row[3]) : '';
                $prodi    = isset($row[4]) ? trim($row[4]) : '';
                $jabatan  = isset($row[5]) ? trim($row[5]) : '';
                $pangkat  = isset($row[6]) ? trim($row[6]) : '';
                $no_hp    = isset($row[7]) ? trim($row[7]) : '';
                $password = (isset($row[8]) && trim($row[8]) !== '') ? trim($row[8]) : 'password123';

                // Data User
                $user_data = [
                    'username'  => $nidn,
                    'password'  => password_hash($password, PASSWORD_DEFAULT),
                    'email'     => $email,
                    'role'      => 'dosen',
                    'is_active' => 1
                ];

                // Data Dosen
                $dosen_data = [
                    'nidn'      => $nidn,
                    'nama'      => $nama,
                    'email'     => $email,
                    'prodi'     => $prodi,
                    'jabatan_fungsional' => $jabatan,
                    'no_hp'     => $no_hp,
                    'fakultas'  => $fakultas,
                    'pangkat'   => $pangkat,
                    'kuota_bimbingan' => 10
                ];

                if ($this->Dosen_model->create($user_data, $dosen_data)) {
                    $success_count++;
                } else {
                    $fail_count++;
                }
            }
            @unlink($file_path);
            $this->session->set_flashdata('success', "$success_count data dosen berhasil diimport. $fail_count gagal.");
        } else {
            $this->session->set_flashdata('error', $this->upload->display_errors());
        }
        redirect('admin/dosen');
    }
}
