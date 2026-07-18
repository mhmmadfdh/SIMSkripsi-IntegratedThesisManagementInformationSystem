<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->_check_role(['admin']);
        $this->load->model('Mahasiswa_model');
        $this->load->model('Dosen_model');
    }

    public function index()
    {
        $data['title'] = 'Data Mahasiswa - SIMSKRIP';
        $data['mahasiswa_list'] = $this->Mahasiswa_model->get_all();
        $this->_render('admin/mahasiswa/index', $data);
    }

    public function create()
    {
        $data['title'] = 'Tambah Mahasiswa - SIMSKRIP';
        $data['dosen_list'] = $this->Dosen_model->get_all_simple();
        
        $this->form_validation->set_rules('nim', 'NIM', 'required|trim|is_unique[mahasiswa.nim]');
        $this->form_validation->set_rules('nama', 'Nama', 'required|trim');
        $this->form_validation->set_rules('username', 'Username', 'required|trim|is_unique[users.username]');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[users.email]');
        
        if ($this->form_validation->run() == FALSE) {
            $this->_render('admin/mahasiswa/form', $data);
        } else {
            $user_data = [
                'username'   => $this->input->post('username', true),
                'password'   => password_hash($this->input->post('password') ?: 'password123', PASSWORD_DEFAULT),
                'email'      => $this->input->post('email', true),
                'role'       => 'mahasiswa',
                'is_active'  => 1,
                'created_at' => date('Y-m-d H:i:s')
            ];

            $mhs_data = [
                'nim'       => $this->input->post('nim', true),
                'nama'      => $this->input->post('nama', true),
                'email'     => $this->input->post('email', true),
                'no_hp'     => $this->input->post('no_hp', true),
                'prodi'     => $this->input->post('prodi', true),
                'fakultas'  => $this->input->post('fakultas', true),
                'angkatan'  => $this->input->post('angkatan', true),
                'semester'  => $this->input->post('semester', true),
                'dosen_pembimbing1_id' => $this->input->post('dosbing1') ?: null,
                'dosen_pembimbing2_id' => $this->input->post('dosbing2') ?: null,
                'dosen_pa_id'          => $this->input->post('dosen_pa') ?: null,
            ];

            if ($this->Mahasiswa_model->create($user_data, $mhs_data)) {
                $this->_log_activity('Tambah Mahasiswa', 'Menambah mahasiswa: ' . $mhs_data['nama'], 'Mahasiswa');
                $this->session->set_flashdata('success', 'Data mahasiswa berhasil ditambahkan!');
                redirect('admin/mahasiswa');
            } else {
                $this->session->set_flashdata('error', 'Gagal menambahkan data mahasiswa.');
                redirect('admin/mahasiswa/create');
            }
        }
    }

    public function edit($id)
    {
        $data['title'] = 'Edit Mahasiswa - SIMSKRIP';
        $data['mhs'] = $this->Mahasiswa_model->get_by_id($id);
        $data['dosen_list'] = $this->Dosen_model->get_all_simple();
        
        if (!$data['mhs']) {
            $this->session->set_flashdata('error', 'Data mahasiswa tidak ditemukan.');
            redirect('admin/mahasiswa');
        }
        
        $this->form_validation->set_rules('nim', 'NIM', 'required|trim');
        $this->form_validation->set_rules('nama', 'Nama', 'required|trim');
        
        if ($this->input->post('username') != $data['mhs']->username) {
            $this->form_validation->set_rules('username', 'Username', 'required|trim|is_unique[users.username]');
        } else {
            $this->form_validation->set_rules('username', 'Username', 'required|trim');
        }
        
        if ($this->form_validation->run() == FALSE) {
            $this->_render('admin/mahasiswa/form', $data);
        } else {
            $mhs_data = [
                'nim'       => $this->input->post('nim', true),
                'nama'      => $this->input->post('nama', true),
                'email'     => $this->input->post('email', true),
                'no_hp'     => $this->input->post('no_hp', true),
                'prodi'     => $this->input->post('prodi', true),
                'fakultas'  => $this->input->post('fakultas', true),
                'angkatan'  => $this->input->post('angkatan', true),
                'semester'  => $this->input->post('semester', true),
                'alamat'    => $this->input->post('alamat', true),
                'status_skripsi' => $this->input->post('status_skripsi', true),
                'dosen_pembimbing1_id' => $this->input->post('dosbing1') ?: null,
                'dosen_pembimbing2_id' => $this->input->post('dosbing2') ?: null,
                'dosen_pa_id'          => $this->input->post('dosen_pa') ?: null,
            ];

            $user_data = [];
            if ($this->input->post('username')) {
                $user_data['username'] = $this->input->post('username', true);
            }
            if ($this->input->post('password')) {
                $user_data['password'] = password_hash($this->input->post('password'), PASSWORD_DEFAULT);
            }

            if ($this->Mahasiswa_model->update($id, $mhs_data, $user_data)) {
                $this->_log_activity('Edit Mahasiswa', 'Mengedit mahasiswa: ' . $mhs_data['nama'], 'Mahasiswa');
                $this->session->set_flashdata('success', 'Data mahasiswa berhasil diperbarui!');
                redirect('admin/mahasiswa');
            } else {
                $this->session->set_flashdata('error', 'Gagal memperbarui data.');
                redirect('admin/mahasiswa/edit/' . $id);
            }
        }
    }

    public function delete($id)
    {
        $mhs = $this->Mahasiswa_model->get_by_id($id);
        if ($mhs && $this->Mahasiswa_model->delete($id)) {
            $this->_log_activity('Hapus Mahasiswa', 'Menghapus mahasiswa: ' . $mhs->nama, 'Mahasiswa');
            $this->session->set_flashdata('success', 'Data mahasiswa berhasil dihapus.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus data.');
        }
        redirect('admin/mahasiswa');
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
                if(count($row) < 5) continue;

                $nim      = trim($row[0]);
                $nama     = trim($row[1]);
                $email    = trim($row[2]);
                $prodi    = isset($row[3]) ? trim($row[3]) : '';
                $fakultas = isset($row[4]) ? trim($row[4]) : '';
                $angkatan = isset($row[5]) ? trim($row[5]) : '';
                $semester = isset($row[6]) ? trim($row[6]) : '';
                $no_hp    = isset($row[7]) ? trim($row[7]) : '';
                $alamat   = isset($row[8]) ? trim($row[8]) : '';
                $password = (isset($row[9]) && trim($row[9]) !== '') ? trim($row[9]) : 'password123';

                // Data User
                $user_data = [
                    'username'  => $nim,
                    'password'  => password_hash($password, PASSWORD_DEFAULT),
                    'email'     => $email,
                    'role'      => 'mahasiswa',
                    'is_active' => 1
                ];

                // Data Mahasiswa
                $mhs_data = [
                    'nim'      => $nim,
                    'nama'     => $nama,
                    'email'    => $email,
                    'prodi'    => $prodi,
                    'fakultas' => $fakultas,
                    'angkatan' => $angkatan,
                    'semester' => $semester,
                    'no_hp'    => $no_hp,
                    'alamat'   => $alamat
                ];

                if ($this->Mahasiswa_model->create($user_data, $mhs_data)) {
                    $success_count++;
                } else {
                    $fail_count++;
                }
            }
            @unlink($file_path);
            $this->session->set_flashdata('success', "$success_count data mahasiswa berhasil diimport. $fail_count gagal.");
        } else {
            $this->session->set_flashdata('error', $this->upload->display_errors());
        }
        redirect('admin/mahasiswa');
    }
}
