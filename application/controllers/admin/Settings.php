<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Settings extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->check_login();
        $this->load->model('Setting_model');
        $this->load->model('Fine_model');
    }

    private function check_login() {
        if (!$this->session->userdata('admin_logged_in')) {
            redirect('auth/admin_login');
        }
    }

    public function index() {
        if ($this->input->post()) {
            $settings = $this->input->post('setting');
            
            foreach ($settings as $key => $value) {
                $this->Setting_model->update_by_key($key, $value);
            }
            
            $this->session->set_flashdata('success', 'Pengaturan berhasil diupdate!');
            redirect('admin/settings');
        }

        $data['title'] = 'Pengaturan Sistem';
        $data['settings'] = $this->Setting_model->get_all();
        $data['unpaid_fines'] = $this->Fine_model->get_unpaid_fines();
        
        $this->load->view('admin/templates/header', $data);
        $this->load->view('admin/templates/sidebar');
        $this->load->view('admin/settings/index', $data);
        $this->load->view('admin/templates/footer');
    }

    public function pay_fine($id) {
        if ($this->Fine_model->pay_fine($id, date('Y-m-d'))) {
            $this->session->set_flashdata('success', 'Denda berhasil dibayar!');
        } else {
            $this->session->set_flashdata('error', 'Gagal membayar denda!');
        }
        redirect('admin/settings');
    }
}
