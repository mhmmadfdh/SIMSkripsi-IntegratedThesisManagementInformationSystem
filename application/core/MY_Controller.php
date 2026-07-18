<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller {

    protected $role;
    protected $user_data;

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Cek apakah user sudah login
     */
    protected function _check_login()
    {
        if (!$this->session->userdata('is_logged_in')) {
            redirect('auth/login');
        }
        $this->user_data = [
            'user_id'  => $this->session->userdata('user_id'),
            'username' => $this->session->userdata('username'),
            'role'     => $this->session->userdata('role'),
            'nama'     => $this->session->userdata('nama'),
            'foto'     => $this->session->userdata('foto'),
        ];
    }

    /**
     * Cek role user (RBAC)
     */
    protected function _check_role($allowed_roles = [])
    {
        $this->_check_login();
        
        // Ensure allowed_roles is an array (PHP 8 compatibility)
        if (!is_array($allowed_roles)) {
            $allowed_roles = [$allowed_roles];
        }

        if (!in_array($this->session->userdata('role'), $allowed_roles)) {
            $this->session->set_flashdata('error', 'Anda tidak memiliki akses ke halaman ini.');
            redirect('auth/blocked');
        }
    }

    /**
     * Load view dengan template
     */
    protected function _render($view, $data = [])
    {
        $data['user'] = $this->user_data;
        $data['notifikasi_count'] = $this->_count_unread_notifications();
        $data['notifikasi_list'] = $this->_get_recent_notifications();
        
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view($view, $data);
        $this->load->view('templates/footer', $data);
    }

    /**
     * Log aktivitas user (Audit Trail)
     */
    protected function _log_activity($aktivitas, $deskripsi = '', $modul = '')
    {
        $this->db->insert('log_aktivitas', [
            'user_id'    => $this->session->userdata('user_id'),
            'aktivitas'  => $aktivitas,
            'deskripsi'  => $deskripsi,
            'modul'      => $modul,
            'ip_address' => $this->input->ip_address(),
            'user_agent' => $this->input->user_agent(),
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }

    protected function _send_notification($user_id, $judul, $pesan, $tipe = 'info', $link = '')
    {
        // Handle incorrect legacy signature: _send_notification($target_id, $role, $judul, $pesan, $link)
        if (in_array($judul, ['mahasiswa', 'dosen', 'admin'])) {
            $role = $judul;
            $real_judul = $pesan;
            $real_pesan = $tipe;
            $real_tipe = 'info'; // Default because tipe was skipped
            $real_link = $link;
            
            // Resolve actual user_id from dosen/mahasiswa tables
            if ($role == 'mahasiswa') {
                $mhs = $this->db->get_where('mahasiswa', ['id' => $user_id])->row();
                $user_id = $mhs ? $mhs->user_id : $user_id;
            } elseif ($role == 'dosen') {
                $dsn = $this->db->get_where('dosen', ['id' => $user_id])->row();
                $user_id = $dsn ? $dsn->user_id : $user_id;
            }

            $judul = $real_judul;
            $pesan = $real_pesan;
            $tipe = $real_tipe;
            $link = $real_link;
        }

        $this->db->insert('notifikasi', [
            'user_id'    => $user_id,
            'judul'      => $judul,
            'pesan'      => $pesan,
            'tipe'       => $tipe,
            'link'       => $link,
            'is_read'    => 0,
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Alias for _check_role
     */
    protected function check_role($allowed_roles = [])
    {
        $this->_check_role($allowed_roles);
    }

    /**
     * Alias for _log_activity
     */
    protected function log_activity($aktivitas, $deskripsi = '', $modul = '')
    {
        $this->_log_activity($aktivitas, $deskripsi, $modul);
    }

    /**
     * Alias for _send_notification
     */
    protected function send_notification($user_id, $judul, $pesan, $tipe = 'info', $link = '')
    {
        $this->_send_notification($user_id, $judul, $pesan, $tipe, $link);
    }

    /**
     * Hitung notifikasi belum dibaca
     */
    protected function _count_unread_notifications()
    {
        $user_id = $this->session->userdata('user_id');
        if (!$user_id) return 0;
        return $this->db->where(['user_id' => $user_id, 'is_read' => 0])->count_all_results('notifikasi');
    }

    /**
     * Ambil notifikasi terbaru
     */
    protected function _get_recent_notifications($limit = 5)
    {
        $user_id = $this->session->userdata('user_id');
        if (!$user_id) return [];
        return $this->db->where('user_id', $user_id)
                        ->order_by('created_at', 'DESC')
                        ->limit($limit)
                        ->get('notifikasi')
                        ->result();
    }

    /**
     * Upload file
     */
    protected function _upload_file($field_name, $upload_path, $allowed_types = 'pdf|doc|docx|xls|xlsx', $max_size = 10240)
    {
        if (!is_dir($upload_path)) {
            mkdir($upload_path, 0777, true);
        }

        $config['upload_path']   = $upload_path;
        $config['allowed_types'] = $allowed_types;
        $config['max_size']      = $max_size;
        $config['encrypt_name']  = true;

        $this->load->library('upload', $config);

        if ($this->upload->do_upload($field_name)) {
            return ['status' => true, 'data' => $this->upload->data()];
        } else {
            return ['status' => false, 'error' => $this->upload->display_errors('', '')];
        }
    }
}
