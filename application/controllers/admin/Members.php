<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Members extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->check_login();
        $this->load->model('Member_model');
    }

    private function check_login() {
        if (!$this->session->userdata('admin_logged_in')) {
            redirect('auth/admin_login');
        }
    }

    public function index() {
        $config['base_url'] = base_url('admin/members/index');
        $config['total_rows'] = $this->Member_model->count_all();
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
        
        $data['title'] = 'Daftar Anggota';
        $data['members'] = $this->Member_model->get_all($config['per_page'], $page);
        $data['pagination'] = $this->pagination->create_links();
        
        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar');
        $this->load->view('admin/members/index', $data);
        $this->load->view('admin/templates/footer');
    }

    public function add() {
        if ($this->input->post()) {
            $this->form_validation->set_rules('username', 'Username', 'required|is_unique[members.username]');
            $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
            $this->form_validation->set_rules('full_name', 'Nama Lengkap', 'required');
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[members.email]');
            $this->form_validation->set_rules('phone', 'Telepon', 'required');

            if ($this->form_validation->run()) {
                $data = [
                    'username' => $this->input->post('username'),
                    'password' => $this->input->post('password'),
                    'full_name' => $this->input->post('full_name'),
                    'email' => $this->input->post('email'),
                    'phone' => $this->input->post('phone'),
                    'address' => $this->input->post('address'),
                    'gender' => $this->input->post('gender'),
                    'birth_date' => $this->input->post('birth_date'),
                    'join_date' => date('Y-m-d'),
                    'status' => $this->input->post('status')
                ];

                if (!empty($_FILES['photo']['name'])) {
                    $config['upload_path'] = './assets/uploads/members/';
                    $config['allowed_types'] = 'jpg|jpeg|png|gif';
                    $config['max_size'] = 2048;
                    $config['file_name'] = time() . '_' . $_FILES['photo']['name'];

                    if (!is_dir($config['upload_path'])) {
                        mkdir($config['upload_path'], 0777, true);
                    }

                    $this->upload->initialize($config);

                    if ($this->upload->do_upload('photo')) {
                        $upload_data = $this->upload->data();
                        $data['photo'] = $upload_data['file_name'];
                    }
                }

                if ($this->Member_model->create($data)) {
                    $this->session->set_flashdata('success', 'Anggota berhasil ditambahkan!');
                    redirect('admin/members');
                } else {
                    $this->session->set_flashdata('error', 'Gagal menambahkan anggota!');
                }
            }
        }

        $data['title'] = 'Tambah Anggota';
        
        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar');
        $this->load->view('admin/members/add', $data);
        $this->load->view('admin/templates/footer');
    }

    public function edit($id) {
        $data['member'] = $this->Member_model->get_by_id($id);
        
        if (!$data['member']) {
            show_404();
        }

        if ($this->input->post()) {
            $this->form_validation->set_rules('full_name', 'Nama Lengkap', 'required');
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
            $this->form_validation->set_rules('phone', 'Telepon', 'required');

            if ($this->form_validation->run()) {
                $update_data = [
                    'full_name' => $this->input->post('full_name'),
                    'email' => $this->input->post('email'),
                    'phone' => $this->input->post('phone'),
                    'address' => $this->input->post('address'),
                    'gender' => $this->input->post('gender'),
                    'birth_date' => $this->input->post('birth_date'),
                    'status' => $this->input->post('status')
                ];

                if (!empty($this->input->post('password'))) {
                    $update_data['password'] = $this->input->post('password');
                }

                if (!empty($_FILES['photo']['name'])) {
                    $config['upload_path'] = './assets/uploads/members/';
                    $config['allowed_types'] = 'jpg|jpeg|png|gif';
                    $config['max_size'] = 2048;
                    $config['file_name'] = time() . '_' . $_FILES['photo']['name'];

                    if (!is_dir($config['upload_path'])) {
                        mkdir($config['upload_path'], 0777, true);
                    }

                    $this->upload->initialize($config);

                    if ($this->upload->do_upload('photo')) {
                        if ($data['member']->photo && file_exists('./assets/uploads/members/' . $data['member']->photo)) {
                            unlink('./assets/uploads/members/' . $data['member']->photo);
                        }
                        
                        $upload_data = $this->upload->data();
                        $update_data['photo'] = $upload_data['file_name'];
                    }
                }

                if ($this->Member_model->update($id, $update_data)) {
                    $this->session->set_flashdata('success', 'Anggota berhasil diupdate!');
                    redirect('admin/members');
                } else {
                    $this->session->set_flashdata('error', 'Gagal mengupdate anggota!');
                }
            }
        }

        $data['title'] = 'Edit Anggota';
        
        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar');
        $this->load->view('admin/members/edit', $data);
        $this->load->view('admin/templates/footer');
    }

    public function delete($id) {
        $member = $this->Member_model->get_by_id($id);
        
        if ($member) {
            if ($member->photo && file_exists('./assets/uploads/members/' . $member->photo)) {
                unlink('./assets/uploads/members/' . $member->photo);
            }
            
            if ($this->Member_model->delete($id)) {
                $this->session->set_flashdata('success', 'Anggota berhasil dihapus!');
            } else {
                $this->session->set_flashdata('error', 'Gagal menghapus anggota!');
            }
        }
        
        redirect('admin/members');
    }
}
