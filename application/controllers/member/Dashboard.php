<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->check_login();
        $this->load->model('Borrowing_model');
        $this->load->model('Fine_model');
        $this->load->model('Book_model');
    }

    private function check_login() {
        if (!$this->session->userdata('member_logged_in')) {
            redirect('auth/member_login');
        }
    }

    public function index() {
        $member_id = $this->session->userdata('member_id');
        
        $data['title'] = 'Dashboard Anggota';
        $data['active_borrowings'] = $this->Borrowing_model->get_active_borrowings($member_id);
        $data['recent_borrowings'] = $this->Borrowing_model->get_by_member($member_id, 5);
        $data['unpaid_fines'] = $this->Fine_model->get_unpaid_fines($member_id);
        $data['total_unpaid'] = $this->Fine_model->sum_unpaid_amount($member_id);
        
        $this->load->view('member/templates/header', $data);
        $this->load->view('member/templates/sidebar');
        $this->load->view('member/dashboard', $data);
        $this->load->view('member/templates/footer');
    }
}
