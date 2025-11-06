<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->model('Member_model');
    }

    public function admin_login() {
        if ($this->session->userdata('admin_logged_in')) {
            redirect('admin/dashboard');
        }

        if ($this->input->post()) {
            $this->form_validation->set_rules('username', 'Username', 'required');
            $this->form_validation->set_rules('password', 'Password', 'required');

            if ($this->form_validation->run()) {
                $username = $this->input->post('username');
                $password = $this->input->post('password');

                $user = $this->User_model->login($username, $password);

                if ($user) {
                    $session_data = [
                        'admin_id' => $user->id,
                        'admin_username' => $user->username,
                        'admin_name' => $user->full_name,
                        'admin_role' => $user->role,
                        'admin_logged_in' => TRUE
                    ];
                    $this->session->set_userdata($session_data);
                    redirect('admin/dashboard');
                } else {
                    $this->session->set_flashdata('error', 'Username atau password salah!');
                }
            }
        }

        $this->load->view('auth/admin_login');
    }

    public function member_login() {
        if ($this->session->userdata('member_logged_in')) {
            redirect('member/dashboard');
        }

        if ($this->input->post()) {
            $this->form_validation->set_rules('username', 'Username', 'required');
            $this->form_validation->set_rules('password', 'Password', 'required');

            if ($this->form_validation->run()) {
                $username = $this->input->post('username');
                $password = $this->input->post('password');

                $member = $this->Member_model->login($username, $password);

                if ($member) {
                    $session_data = [
                        'member_id' => $member->id,
                        'member_username' => $member->username,
                        'member_name' => $member->full_name,
                        'member_code' => $member->member_code,
                        'member_logged_in' => TRUE
                    ];
                    $this->session->set_userdata($session_data);
                    redirect('member/dashboard');
                } else {
                    $this->session->set_flashdata('error', 'Username atau password salah atau akun tidak aktif!');
                }
            }
        }

        $this->load->view('auth/member_login');
    }

    public function admin_logout() {
        $this->session->unset_userdata('admin_id');
        $this->session->unset_userdata('admin_username');
        $this->session->unset_userdata('admin_name');
        $this->session->unset_userdata('admin_role');
        $this->session->unset_userdata('admin_logged_in');
        $this->session->set_flashdata('success', 'Anda berhasil logout!');
        redirect('auth/admin_login');
    }

    public function member_logout() {
        $this->session->unset_userdata('member_id');
        $this->session->unset_userdata('member_username');
        $this->session->unset_userdata('member_name');
        $this->session->unset_userdata('member_code');
        $this->session->unset_userdata('member_logged_in');
        $this->session->set_flashdata('success', 'Anda berhasil logout!');
        redirect('auth/member_login');
    }
}
