<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Setting_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function get_all() {
        return $this->db->get('settings')->result();
    }

    public function get_by_key($key) {
        return $this->db->get_where('settings', ['setting_key' => $key])->row();
    }

    public function get_value($key) {
        $setting = $this->get_by_key($key);
        return $setting ? $setting->setting_value : null;
    }

    public function update_by_key($key, $value) {
        $this->db->where('setting_key', $key);
        return $this->db->update('settings', ['setting_value' => $value]);
    }

    public function create($data) {
        return $this->db->insert('settings', $data);
    }

    public function delete_by_key($key) {
        return $this->db->delete('settings', ['setting_key' => $key]);
    }
}
