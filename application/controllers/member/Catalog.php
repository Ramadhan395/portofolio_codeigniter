<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Catalog extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->check_login();
        $this->load->model('Book_model');
        $this->load->model('Category_model');
    }

    private function check_login() {
        if (!$this->session->userdata('member_logged_in')) {
            redirect('auth/member_login');
        }
    }

    public function index() {
        $keyword = $this->input->get('keyword');
        $category_id = $this->input->get('category_id');
        
        $config['base_url'] = base_url('member/catalog/index');
        
        if ($keyword || $category_id) {
            $config['total_rows'] = $this->Book_model->count_search($keyword, $category_id);
        } else {
            $config['total_rows'] = $this->Book_model->count_all();
        }
        
        $config['per_page'] = 12;
        $config['uri_segment'] = 4;
        $config['reuse_query_string'] = TRUE;
        
        $config['full_tag_open'] = '<ul class="pagination">';
        $config['full_tag_close'] = '</ul>';
        $config['first_link'] = 'First';
        $config['last_link'] = 'Last';
        $config['first_tag_open'] = '<li class="page-item">';
        $config['first_tag_close'] = '</li>';
        $config['prev_link'] = '&laquo';
        $config['prev_tag_open'] = '<li class="page-item">';
        $config['prev_tag_close'] = '</li>';
        $config['next_link'] = '&raquo';
        $config['next_tag_open'] = '<li class="page-item">';
        $config['next_tag_close'] = '</li>';
        $config['last_tag_open'] = '<li class="page-item">';
        $config['last_tag_close'] = '</li>';
        $config['cur_tag_open'] = '<li class="page-item active"><a class="page-link" href="#">';
        $config['cur_tag_close'] = '</a></li>';
        $config['num_tag_open'] = '<li class="page-item">';
        $config['num_tag_close'] = '</li>';
        $config['attributes'] = array('class' => 'page-link');

        $this->pagination->initialize($config);
        
        $page = ($this->uri->segment(4)) ? $this->uri->segment(4) : 0;
        
        if ($keyword || $category_id) {
            $data['books'] = $this->Book_model->search($keyword, $category_id, $config['per_page'], $page);
        } else {
            $data['books'] = $this->Book_model->get_all($config['per_page'], $page);
        }
        
        $data['title'] = 'Katalog Buku';
        $data['categories'] = $this->Category_model->get_all();
        $data['pagination'] = $this->pagination->create_links();
        $data['keyword'] = $keyword;
        $data['category_id'] = $category_id;
        
        $this->load->view('member/templates/header', $data);
        $this->load->view('member/templates/sidebar');
        $this->load->view('member/catalog', $data);
        $this->load->view('member/templates/footer');
    }

    public function detail($id) {
        $data['book'] = $this->Book_model->get_by_id($id);
        
        if (!$data['book']) {
            show_404();
        }
        
        $data['title'] = 'Detail Buku';
        
        $this->load->view('member/templates/header', $data);
        $this->load->view('member/templates/sidebar');
        $this->load->view('member/catalog_detail', $data);
        $this->load->view('member/templates/footer');
    }
}
