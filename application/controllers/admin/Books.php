<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Books extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->check_login();
        $this->load->model('Book_model');
        $this->load->model('Category_model');
    }

    private function check_login() {
        if (!$this->session->userdata('admin_logged_in')) {
            redirect('auth/admin_login');
        }
    }

    public function index() {
        $config['base_url'] = base_url('admin/books/index');
        $config['total_rows'] = $this->Book_model->count_all();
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
        
        $data['title'] = 'Daftar Buku';
        $data['books'] = $this->Book_model->get_all($config['per_page'], $page);
        $data['pagination'] = $this->pagination->create_links();
        
        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar');
        $this->load->view('admin/books/index', $data);
        $this->load->view('admin/templates/footer');
    }

    public function add() {
        if ($this->input->post()) {
            $this->form_validation->set_rules('title', 'Judul Buku', 'required');
            $this->form_validation->set_rules('author', 'Penulis', 'required');
            $this->form_validation->set_rules('category_id', 'Kategori', 'required');
            $this->form_validation->set_rules('stock', 'Stok', 'required|numeric');

            if ($this->form_validation->run()) {
                $data = [
                    'title' => $this->input->post('title'),
                    'author' => $this->input->post('author'),
                    'publisher' => $this->input->post('publisher'),
                    'publication_year' => $this->input->post('publication_year'),
                    'isbn' => $this->input->post('isbn'),
                    'category_id' => $this->input->post('category_id'),
                    'stock' => $this->input->post('stock'),
                    'description' => $this->input->post('description')
                ];

                if (!empty($_FILES['cover_image']['name'])) {
                    $config['upload_path'] = './assets/uploads/books/';
                    $config['allowed_types'] = 'jpg|jpeg|png|gif';
                    $config['max_size'] = 2048;
                    $config['file_name'] = time() . '_' . $_FILES['cover_image']['name'];

                    if (!is_dir($config['upload_path'])) {
                        mkdir($config['upload_path'], 0777, true);
                    }

                    $this->upload->initialize($config);

                    if ($this->upload->do_upload('cover_image')) {
                        $upload_data = $this->upload->data();
                        $data['cover_image'] = $upload_data['file_name'];
                    }
                }

                if ($this->Book_model->create($data)) {
                    $this->session->set_flashdata('success', 'Buku berhasil ditambahkan!');
                    redirect('admin/books');
                } else {
                    $this->session->set_flashdata('error', 'Gagal menambahkan buku!');
                }
            }
        }

        $data['title'] = 'Tambah Buku';
        $data['categories'] = $this->Category_model->get_all();
        
        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar');
        $this->load->view('admin/books/add', $data);
        $this->load->view('admin/templates/footer');
    }

    public function edit($id) {
        $data['book'] = $this->Book_model->get_by_id($id);
        
        if (!$data['book']) {
            show_404();
        }

        if ($this->input->post()) {
            $this->form_validation->set_rules('title', 'Judul Buku', 'required');
            $this->form_validation->set_rules('author', 'Penulis', 'required');
            $this->form_validation->set_rules('category_id', 'Kategori', 'required');
            $this->form_validation->set_rules('stock', 'Stok', 'required|numeric');

            if ($this->form_validation->run()) {
                $update_data = [
                    'title' => $this->input->post('title'),
                    'author' => $this->input->post('author'),
                    'publisher' => $this->input->post('publisher'),
                    'publication_year' => $this->input->post('publication_year'),
                    'isbn' => $this->input->post('isbn'),
                    'category_id' => $this->input->post('category_id'),
                    'stock' => $this->input->post('stock'),
                    'description' => $this->input->post('description')
                ];

                $borrowed = $data['book']->stock - $data['book']->available;
                $update_data['available'] = $update_data['stock'] - $borrowed;

                if (!empty($_FILES['cover_image']['name'])) {
                    $config['upload_path'] = './assets/uploads/books/';
                    $config['allowed_types'] = 'jpg|jpeg|png|gif';
                    $config['max_size'] = 2048;
                    $config['file_name'] = time() . '_' . $_FILES['cover_image']['name'];

                    if (!is_dir($config['upload_path'])) {
                        mkdir($config['upload_path'], 0777, true);
                    }

                    $this->upload->initialize($config);

                    if ($this->upload->do_upload('cover_image')) {
                        if ($data['book']->cover_image && file_exists('./assets/uploads/books/' . $data['book']->cover_image)) {
                            unlink('./assets/uploads/books/' . $data['book']->cover_image);
                        }
                        
                        $upload_data = $this->upload->data();
                        $update_data['cover_image'] = $upload_data['file_name'];
                    }
                }

                if ($this->Book_model->update($id, $update_data)) {
                    $this->session->set_flashdata('success', 'Buku berhasil diupdate!');
                    redirect('admin/books');
                } else {
                    $this->session->set_flashdata('error', 'Gagal mengupdate buku!');
                }
            }
        }

        $data['title'] = 'Edit Buku';
        $data['categories'] = $this->Category_model->get_all();
        
        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar');
        $this->load->view('admin/books/edit', $data);
        $this->load->view('admin/templates/footer');
    }

    public function delete($id) {
        $book = $this->Book_model->get_by_id($id);
        
        if ($book) {
            if ($book->cover_image && file_exists('./assets/uploads/books/' . $book->cover_image)) {
                unlink('./assets/uploads/books/' . $book->cover_image);
            }
            
            if ($this->Book_model->delete($id)) {
                $this->session->set_flashdata('success', 'Buku berhasil dihapus!');
            } else {
                $this->session->set_flashdata('error', 'Gagal menghapus buku!');
            }
        }
        
        redirect('admin/books');
    }
}
