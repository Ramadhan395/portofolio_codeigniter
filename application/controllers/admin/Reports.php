<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reports extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->check_login();
        $this->load->model('Report_model');
    }

    private function check_login() {
        if (!$this->session->userdata('admin_logged_in')) {
            redirect('auth/admin_login');
        }
    }

    public function borrowings() {
        $start_date = $this->input->get('start_date');
        $end_date = $this->input->get('end_date');
        $status = $this->input->get('status');
        
        $data['title'] = 'Laporan Peminjaman';
        $data['borrowings'] = $this->Report_model->get_borrowing_report($start_date, $end_date, $status);
        $data['start_date'] = $start_date;
        $data['end_date'] = $end_date;
        $data['status'] = $status;
        
        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar');
        $this->load->view('admin/reports/borrowings', $data);
        $this->load->view('admin/templates/footer');
    }

    public function popular_books() {
        $data['title'] = 'Laporan Buku Populer';
        $data['books'] = $this->Report_model->get_popular_books(10);
        
        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar');
        $this->load->view('admin/reports/popular_books', $data);
        $this->load->view('admin/templates/footer');
    }
}
