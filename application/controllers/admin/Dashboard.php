<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->check_login();
        $this->load->model('Report_model');
        $this->load->model('Borrowing_model');
    }

    private function check_login() {
        if (!$this->session->userdata('admin_logged_in')) {
            redirect('auth/admin_login');
        }
    }

    public function index() {
        $this->Borrowing_model->update_overdue_status();
        
        $data['title'] = 'Dashboard Admin';
        $data['stats'] = $this->Report_model->get_dashboard_stats();
        $data['recent_borrowings'] = $this->Borrowing_model->get_all(5);
        $data['overdue_borrowings'] = $this->Borrowing_model->get_overdue_borrowings();
        
        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar');
        $this->load->view('admin/dashboard', $data);
        $this->load->view('admin/templates/footer');
    }
}
