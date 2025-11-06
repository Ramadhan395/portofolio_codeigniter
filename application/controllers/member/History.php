<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class History extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->check_login();
        $this->load->model('Borrowing_model');
        $this->load->model('Fine_model');
    }

    private function check_login() {
        if (!$this->session->userdata('member_logged_in')) {
            redirect('auth/member_login');
        }
    }

    public function index() {
        $member_id = $this->session->userdata('member_id');
        
        $data['title'] = 'Riwayat Peminjaman';
        $data['borrowings'] = $this->Borrowing_model->get_by_member($member_id);
        $data['fines'] = $this->Fine_model->get_by_member($member_id);
        
        $this->load->view('member/templates/header', $data);
        $this->load->view('member/templates/sidebar');
        $this->load->view('member/history', $data);
        $this->load->view('member/templates/footer');
    }
}
