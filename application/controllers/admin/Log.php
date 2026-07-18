<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Log extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->_check_role('admin');
    }

    public function index()
    {
        $data['title'] = 'Log Aktivitas Sistem - SIMSKRIP';
        $data['user'] = $this->session->userdata();

        $this->db->select('log_aktivitas.*, users.username, users.role');
        $this->db->from('log_aktivitas');
        $this->db->join('users', 'users.id = log_aktivitas.user_id', 'left');
        $this->db->order_by('log_aktivitas.created_at', 'DESC');
        $this->db->limit(500); // Limit to last 500 logs
        $data['logs'] = $this->db->get()->result();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('admin/log/index', $data);
        $this->load->view('templates/footer');
    }

    public function clear()
    {
        $this->db->empty_table('log_aktivitas');
        $this->session->set_flashdata('success', 'Seluruh log aktivitas telah dibersihkan.');
        redirect('admin/log');
    }
}
