<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Borrowings extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->check_login();
        $this->load->model('Borrowing_model');
        $this->load->model('Book_model');
        $this->load->model('Member_model');
        $this->load->model('Setting_model');
    }

    private function check_login() {
        if (!$this->session->userdata('admin_logged_in')) {
            redirect('auth/admin_login');
        }
    }

    public function index() {
        $this->Borrowing_model->update_overdue_status();
        
        $config['base_url'] = base_url('admin/borrowings/index');
        $config['total_rows'] = $this->Borrowing_model->count_all();
        $config['per_page'] = 10;
        $config['uri_segment'] = 4;
        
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
        
        $data['title'] = 'Daftar Peminjaman';
        $data['borrowings'] = $this->Borrowing_model->get_all($config['per_page'], $page);
        $data['pagination'] = $this->pagination->create_links();
        
        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar');
        $this->load->view('admin/borrowings/index', $data);
        $this->load->view('admin/templates/footer');
    }

    public function add() {
        if ($this->input->post()) {
            $this->form_validation->set_rules('member_id', 'Anggota', 'required');
            $this->form_validation->set_rules('book_id', 'Buku', 'required');
            $this->form_validation->set_rules('borrow_date', 'Tanggal Pinjam', 'required');

            if ($this->form_validation->run()) {
                $member_id = $this->input->post('member_id');
                $book_id = $this->input->post('book_id');
                
                $max_borrow = $this->Setting_model->get_value('max_borrow');
                $active_count = $this->Borrowing_model->count_member_active_borrowings($member_id);
                
                if ($active_count >= $max_borrow) {
                    $this->session->set_flashdata('error', 'Anggota sudah mencapai batas maksimal peminjaman!');
                    redirect('admin/borrowings/add');
                }
                
                $book = $this->Book_model->get_by_id($book_id);
                if ($book->available <= 0) {
                    $this->session->set_flashdata('error', 'Buku tidak tersedia!');
                    redirect('admin/borrowings/add');
                }
                
                $borrow_date = $this->input->post('borrow_date');
                $duration = $this->Setting_model->get_value('borrow_duration');
                $due_date = date('Y-m-d', strtotime($borrow_date . ' + ' . $duration . ' days'));
                
                $data = [
                    'member_id' => $member_id,
                    'book_id' => $book_id,
                    'borrow_date' => $borrow_date,
                    'due_date' => $due_date,
                    'status' => 'borrowed',
                    'notes' => $this->input->post('notes'),
                    'created_by' => $this->session->userdata('admin_id')
                ];

                if ($this->Borrowing_model->create($data)) {
                    $this->Book_model->update_stock($book_id, 'borrow');
                    $this->session->set_flashdata('success', 'Peminjaman berhasil ditambahkan!');
                    redirect('admin/borrowings');
                } else {
                    $this->session->set_flashdata('error', 'Gagal menambahkan peminjaman!');
                }
            }
        }

        $data['title'] = 'Tambah Peminjaman';
        $data['members'] = $this->Member_model->get_all();
        $data['books'] = $this->Book_model->get_available_books();
        
        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar');
        $this->load->view('admin/borrowings/add', $data);
        $this->load->view('admin/templates/footer');
    }

    public function return_book($id) {
        $borrowing = $this->Borrowing_model->get_by_id($id);
        
        if (!$borrowing) {
            show_404();
        }

        if ($borrowing->status == 'returned') {
            $this->session->set_flashdata('error', 'Buku sudah dikembalikan!');
            redirect('admin/borrowings');
        }

        if ($this->input->post()) {
            $return_date = $this->input->post('return_date');
            
            if ($this->Borrowing_model->return_book($id, $return_date)) {
                $this->Book_model->update_stock($borrowing->book_id, 'return');
                $this->session->set_flashdata('success', 'Buku berhasil dikembalikan!');
                redirect('admin/borrowings');
            } else {
                $this->session->set_flashdata('error', 'Gagal mengembalikan buku!');
            }
        }

        $data['title'] = 'Pengembalian Buku';
        $data['borrowing'] = $borrowing;
        
        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar');
        $this->load->view('admin/borrowings/return', $data);
        $this->load->view('admin/templates/footer');
    }
}
