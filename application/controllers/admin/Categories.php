<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Categories extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->check_login();
        $this->load->model('Category_model');
    }

    private function check_login() {
        if (!$this->session->userdata('admin_logged_in')) {
            redirect('auth/admin_login');
        }
    }

    public function index() {
        if ($this->input->post()) {
            $this->form_validation->set_rules('name', 'Nama Kategori', 'required');

            if ($this->form_validation->run()) {
                $data = [
                    'name' => $this->input->post('name'),
                    'description' => $this->input->post('description')
                ];

                if ($this->Category_model->create($data)) {
                    $this->session->set_flashdata('success', 'Kategori berhasil ditambahkan!');
                } else {
                    $this->session->set_flashdata('error', 'Gagal menambahkan kategori!');
                }
                redirect('admin/categories');
            }
        }

        $data['title'] = 'Manajemen Kategori';
        $data['categories'] = $this->Category_model->get_all();
        
        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar');
        $this->load->view('admin/categories/index', $data);
        $this->load->view('admin/templates/footer');
    }

    public function edit($id) {
        $category = $this->Category_model->get_by_id($id);
        
        if (!$category) {
            show_404();
        }

        if ($this->input->post()) {
            $this->form_validation->set_rules('name', 'Nama Kategori', 'required');

            if ($this->form_validation->run()) {
                $data = [
                    'name' => $this->input->post('name'),
                    'description' => $this->input->post('description')
                ];

                if ($this->Category_model->update($id, $data)) {
                    $this->session->set_flashdata('success', 'Kategori berhasil diupdate!');
                } else {
                    $this->session->set_flashdata('error', 'Gagal mengupdate kategori!');
                }
                redirect('admin/categories');
            }
        }

        $data['title'] = 'Edit Kategori';
        $data['category'] = $category;
        
        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar');
        $this->load->view('admin/categories/edit', $data);
        $this->load->view('admin/templates/footer');
    }

    public function delete($id) {
        $count = $this->Category_model->count_books_by_category($id);
        
        if ($count > 0) {
            $this->session->set_flashdata('error', 'Kategori tidak dapat dihapus karena masih memiliki buku!');
        } else {
            if ($this->Category_model->delete($id)) {
                $this->session->set_flashdata('success', 'Kategori berhasil dihapus!');
            } else {
                $this->session->set_flashdata('error', 'Gagal menghapus kategori!');
            }
        }
        
        redirect('admin/categories');
    }
}
