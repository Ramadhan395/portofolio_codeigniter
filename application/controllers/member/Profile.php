<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profile extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->check_login();
        $this->load->model('Member_model');
    }

    private function check_login() {
        if (!$this->session->userdata('member_logged_in')) {
            redirect('auth/member_login');
        }
    }

    public function index() {
        $member_id = $this->session->userdata('member_id');
        $data['member'] = $this->Member_model->get_by_id($member_id);
        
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
                    'birth_date' => $this->input->post('birth_date')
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

                if ($this->Member_model->update($member_id, $update_data)) {
                    $this->session->set_flashdata('success', 'Profil berhasil diupdate!');
                    redirect('member/profile');
                } else {
                    $this->session->set_flashdata('error', 'Gagal mengupdate profil!');
                }
            }
        }

        $data['title'] = 'Profil Saya';
        
        $this->load->view('member/templates/header', $data);
        $this->load->view('member/templates/sidebar');
        $this->load->view('member/profile', $data);
        $this->load->view('member/templates/footer');
    }
}
