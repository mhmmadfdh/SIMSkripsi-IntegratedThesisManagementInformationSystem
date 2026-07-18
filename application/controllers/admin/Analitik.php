<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Analitik extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->_check_role(['admin']);
        $this->load->model('Dashboard_model');
    }

    public function index()
    {
        $data['title'] = 'Analitik & Monitoring - SIMSKRIP';
        $data['user'] = $this->session->userdata();
        
        $data['prediksi'] = $this->Dashboard_model->get_prediksi_kelulusan();
        $data['beban_dosen'] = $this->Dashboard_model->get_beban_dosen();
        $data['status_dist'] = $this->Dashboard_model->get_status_distribution();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('admin/analitik/index', $data);
        $this->load->view('templates/footer');
    }
}
