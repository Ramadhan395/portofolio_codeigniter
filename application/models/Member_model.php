<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Member_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function login($username, $password) {
        $this->db->where('username', $username);
        $this->db->where('status', 'active');
        $member = $this->db->get('members')->row();
        
        if ($member && password_verify($password, $member->password)) {
            return $member;
        }
        return false;
    }

    public function get_all($limit = null, $offset = null) {
        if ($limit) {
            $this->db->limit($limit, $offset);
        }
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get('members')->result();
    }

    public function count_all() {
        return $this->db->count_all('members');
    }

    public function search($keyword, $limit = null, $offset = null) {
        $this->db->like('member_code', $keyword);
        $this->db->or_like('full_name', $keyword);
        $this->db->or_like('email', $keyword);
        $this->db->or_like('phone', $keyword);
        
        if ($limit) {
            $this->db->limit($limit, $offset);
        }
        return $this->db->get('members')->result();
    }

    public function count_search($keyword) {
        $this->db->like('member_code', $keyword);
        $this->db->or_like('full_name', $keyword);
        $this->db->or_like('email', $keyword);
        $this->db->or_like('phone', $keyword);
        return $this->db->count_all_results('members');
    }

    public function get_by_id($id) {
        return $this->db->get_where('members', ['id' => $id])->row();
    }

    public function get_by_username($username) {
        return $this->db->get_where('members', ['username' => $username])->row();
    }

    public function create($data) {
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        $data['member_code'] = $this->generate_member_code();
        return $this->db->insert('members', $data);
    }

    public function update($id, $data) {
        if (isset($data['password']) && !empty($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        } else {
            unset($data['password']);
        }
        $this->db->where('id', $id);
        return $this->db->update('members', $data);
    }

    public function delete($id) {
        return $this->db->delete('members', ['id' => $id]);
    }

    public function generate_member_code() {
        $this->db->select('member_code');
        $this->db->order_by('id', 'DESC');
        $this->db->limit(1);
        $last = $this->db->get('members')->row();
        
        if ($last) {
            $last_number = (int) substr($last->member_code, 1);
            $new_number = $last_number + 1;
        } else {
            $new_number = 1;
        }
        
        return 'M' . str_pad($new_number, 3, '0', STR_PAD_LEFT);
    }

    public function count_active() {
        return $this->db->where('status', 'active')->count_all_results('members');
    }
}
