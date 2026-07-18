<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Auth_model');
    }

    public function index()
    {
        $this->login();
    }

    /**
     * Halaman Login
     */
    public function login()
    {
        // Jika sudah login, redirect ke dashboard
        if ($this->session->userdata('is_logged_in')) {
            $role = $this->session->userdata('role');
            redirect($role . '/dashboard');
        }

        $this->form_validation->set_rules('username', 'Username', 'required|trim');
        $this->form_validation->set_rules('password', 'Password', 'required|trim');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Login - SIMSKRIP';
            $this->load->view('auth/login', $data);
        } else {
            $username = $this->input->post('username', true);
            $password = $this->input->post('password', true);
            
            $user = $this->Auth_model->get_user_by_username($username);
            
            if ($user) {
                if (!$user->is_active) {
                    $this->session->set_flashdata('error', 'Akun Anda tidak aktif. Hubungi admin.');
                    redirect('auth/login');
                }

                if (password_verify($password, $user->password)) {
                    // Set session
                    $session_data = [
                        'user_id'      => $user->id,
                        'username'     => $user->username,
                        'email'        => $user->email,
                        'role'         => $user->role,
                        'foto'         => $user->foto,
                        'is_logged_in' => TRUE
                    ];

                    // Ambil nama berdasarkan role
                    if ($user->role == 'mahasiswa') {
                        $mhs = $this->Auth_model->get_mahasiswa_by_user($user->id);
                        if ($mhs) {
                            $session_data['nama'] = $mhs->nama;
                            $session_data['mahasiswa_id'] = $mhs->id;
                            $session_data['nim'] = $mhs->nim;
                        }
                    } elseif ($user->role == 'dosen') {
                        $dsn = $this->Auth_model->get_dosen_by_user($user->id);
                        if ($dsn) {
                            $session_data['nama'] = $dsn->nama;
                            $session_data['dosen_id'] = $dsn->id;
                            $session_data['nidn'] = $dsn->nidn;
                            $session_data['jabatan_struktural'] = $dsn->jabatan_struktural;
                        }
                    } else {
                        $session_data['nama'] = 'Administrator';
                    }

                    $this->session->set_userdata($session_data);

                    // Update last login
                    $this->Auth_model->update_last_login($user->id);

                    // Log aktivitas
                    $this->db->insert('log_aktivitas', [
                        'user_id'    => $user->id,
                        'aktivitas'  => 'Login',
                        'deskripsi'  => 'User ' . $user->username . ' berhasil login',
                        'modul'      => 'Auth',
                        'ip_address' => $this->input->ip_address(),
                        'user_agent' => $this->input->user_agent(),
                        'created_at' => date('Y-m-d H:i:s')
                    ]);

                    // Redirect berdasarkan role
                    redirect($user->role . '/dashboard');
                } else {
                    $this->session->set_flashdata('error', 'Password salah!');
                    redirect('auth/login');
                }
            } else {
                $this->session->set_flashdata('error', 'Username tidak ditemukan!');
                redirect('auth/login');
            }
        }
    }

    /**
     * Logout
     */
    public function logout()
    {
        // Log aktivitas
        if ($this->session->userdata('user_id')) {
            $this->db->insert('log_aktivitas', [
                'user_id'    => $this->session->userdata('user_id'),
                'aktivitas'  => 'Logout',
                'deskripsi'  => 'User ' . $this->session->userdata('username') . ' logout',
                'modul'      => 'Auth',
                'ip_address' => $this->input->ip_address(),
                'user_agent' => $this->input->user_agent(),
                'created_at' => date('Y-m-d H:i:s')
            ]);
        }

        $this->session->sess_destroy();
        $this->session->set_flashdata('success', 'Anda berhasil logout.');
        redirect('auth/login');
    }

    /**
     * Blocked access
     */
    public function blocked()
    {
        $data['title'] = 'Akses Ditolak';
        $this->load->view('auth/blocked', $data);
    }
}
