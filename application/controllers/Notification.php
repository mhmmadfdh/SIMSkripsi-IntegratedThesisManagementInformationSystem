<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Notification extends MY_Controller {

    public function __construct() {
        parent::__construct();
        // Pastikan user sudah login
        if(!$this->session->userdata('is_logged_in')) {
            if ($this->input->is_ajax_request()) {
                echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
            } else {
                redirect('auth/login');
            }
            exit;
        }
    }

    public function get_unread() {
        $user_id = $this->session->userdata('user_id');

        $this->db->where('user_id', $user_id);
        $this->db->where('is_read', 0);
        $this->db->order_by('created_at', 'DESC');
        $notifs = $this->db->get('notifikasi')->result();

        $data = [
            'status' => 'success',
            'count' => count($notifs),
            'data' => $notifs
        ];

        header('Content-Type: application/json');
        echo json_encode($data);
    }

    public function mark_read($id) {
        $user_id = $this->session->userdata('user_id');
        
        $this->db->where('id', $id);
        $this->db->where('user_id', $user_id);
        $this->db->update('notifikasi', ['is_read' => 1]);

        $notif = $this->db->get_where('notifikasi', ['id' => $id])->row();
        
        if($notif && $notif->link) {
            redirect($notif->link);
        } else {
            redirect($_SERVER['HTTP_REFERER']);
        }
    }

    public function mark_all_read() {
        $user_id = $this->session->userdata('user_id');

        $this->db->where('user_id', $user_id);
        $this->db->update('notifikasi', ['is_read' => 1]);

        redirect($_SERVER['HTTP_REFERER']);
    }

    public function index() {
        $user_id = $this->session->userdata('user_id');
        
        // Ambil semua notifikasi untuk user ini, urut dari yang terbaru
        $this->db->where('user_id', $user_id);
        $this->db->order_by('created_at', 'DESC');
        $data['semua_notifikasi'] = $this->db->get('notifikasi')->result();
        
        // Hitung notif yang belum dibaca
        $this->db->where('user_id', $user_id);
        $this->db->where('is_read', 0);
        $data['notifikasi_count'] = $this->db->count_all_results('notifikasi');
        
        $data['title'] = 'Timeline Pemberitahuan';
        
        $this->_render('notifikasi_list', $data);
    }
}
