<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Borrowing_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function get_all($limit = null, $offset = null) {
        $this->db->select('borrowings.*, members.full_name as member_name, members.member_code, books.title as book_title, books.code as book_code');
        $this->db->join('members', 'members.id = borrowings.member_id');
        $this->db->join('books', 'books.id = borrowings.book_id');
        $this->db->order_by('borrowings.created_at', 'DESC');
        
        if ($limit) {
            $this->db->limit($limit, $offset);
        }
        
        return $this->db->get('borrowings')->result();
    }

    public function count_all() {
        return $this->db->count_all('borrowings');
    }

    public function get_by_id($id) {
        $this->db->select('borrowings.*, members.full_name as member_name, members.member_code, members.phone, books.title as book_title, books.code as book_code, books.author');
        $this->db->join('members', 'members.id = borrowings.member_id');
        $this->db->join('books', 'books.id = borrowings.book_id');
        $this->db->where('borrowings.id', $id);
        return $this->db->get('borrowings')->row();
    }

    public function get_by_member($member_id, $limit = null, $offset = null) {
        $this->db->select('borrowings.*, books.title as book_title, books.code as book_code, books.author, books.cover_image');
        $this->db->join('books', 'books.id = borrowings.book_id');
        $this->db->where('borrowings.member_id', $member_id);
        $this->db->order_by('borrowings.created_at', 'DESC');
        
        if ($limit) {
            $this->db->limit($limit, $offset);
        }
        
        return $this->db->get('borrowings')->result();
    }

    public function get_active_borrowings($member_id = null) {
        $this->db->select('borrowings.*, members.full_name as member_name, books.title as book_title');
        $this->db->join('members', 'members.id = borrowings.member_id');
        $this->db->join('books', 'books.id = borrowings.book_id');
        $this->db->where('borrowings.status', 'borrowed');
        
        if ($member_id) {
            $this->db->where('borrowings.member_id', $member_id);
        }
        
        return $this->db->get('borrowings')->result();
    }

    public function create($data) {
        $data['borrowing_code'] = $this->generate_borrowing_code();
        return $this->db->insert('borrowings', $data);
    }

    public function update($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('borrowings', $data);
    }

    public function return_book($id, $return_date) {
        $borrowing = $this->get_by_id($id);
        
        if ($borrowing) {
            $data = [
                'return_date' => $return_date,
                'status' => 'returned'
            ];
            
            $this->db->where('id', $id);
            $this->db->update('borrowings', $data);
            
            $days_late = $this->calculate_days_late($borrowing->due_date, $return_date);
            
            if ($days_late > 0) {
                $this->load->model('Fine_model');
                $this->Fine_model->create_fine($id, $days_late);
            }
            
            return true;
        }
        
        return false;
    }

    public function calculate_days_late($due_date, $return_date) {
        $due = new DateTime($due_date);
        $return = new DateTime($return_date);
        
        if ($return > $due) {
            $diff = $due->diff($return);
            return $diff->days;
        }
        
        return 0;
    }

    public function generate_borrowing_code() {
        $this->db->select('borrowing_code');
        $this->db->order_by('id', 'DESC');
        $this->db->limit(1);
        $last = $this->db->get('borrowings')->row();
        
        if ($last) {
            $last_number = (int) substr($last->borrowing_code, 3);
            $new_number = $last_number + 1;
        } else {
            $new_number = 1;
        }
        
        return 'BRW' . str_pad($new_number, 4, '0', STR_PAD_LEFT);
    }

    public function update_overdue_status() {
        $today = date('Y-m-d');
        $this->db->where('status', 'borrowed');
        $this->db->where('due_date <', $today);
        return $this->db->update('borrowings', ['status' => 'overdue']);
    }

    public function count_by_status($status) {
        return $this->db->where('status', $status)->count_all_results('borrowings');
    }

    public function count_member_active_borrowings($member_id) {
        $this->db->where('member_id', $member_id);
        $this->db->where_in('status', ['borrowed', 'overdue']);
        return $this->db->count_all_results('borrowings');
    }

    public function get_overdue_borrowings() {
        $this->db->select('borrowings.*, members.full_name as member_name, members.phone, books.title as book_title');
        $this->db->join('members', 'members.id = borrowings.member_id');
        $this->db->join('books', 'books.id = borrowings.book_id');
        $this->db->where('borrowings.status', 'overdue');
        $this->db->order_by('borrowings.due_date', 'ASC');
        return $this->db->get('borrowings')->result();
    }
}
