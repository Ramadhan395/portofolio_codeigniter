<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Fine_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function get_all() {
        $this->db->select('fines.*, borrowings.borrowing_code, members.full_name as member_name, books.title as book_title');
        $this->db->join('borrowings', 'borrowings.id = fines.borrowing_id');
        $this->db->join('members', 'members.id = borrowings.member_id');
        $this->db->join('books', 'books.id = borrowings.book_id');
        $this->db->order_by('fines.created_at', 'DESC');
        return $this->db->get('fines')->result();
    }

    public function get_by_id($id) {
        $this->db->select('fines.*, borrowings.borrowing_code, members.full_name as member_name, books.title as book_title');
        $this->db->join('borrowings', 'borrowings.id = fines.borrowing_id');
        $this->db->join('members', 'members.id = borrowings.member_id');
        $this->db->join('books', 'books.id = borrowings.book_id');
        $this->db->where('fines.id', $id);
        return $this->db->get('fines')->row();
    }

    public function get_by_borrowing($borrowing_id) {
        return $this->db->get_where('fines', ['borrowing_id' => $borrowing_id])->row();
    }

    public function get_by_member($member_id) {
        $this->db->select('fines.*, borrowings.borrowing_code, books.title as book_title');
        $this->db->join('borrowings', 'borrowings.id = fines.borrowing_id');
        $this->db->join('books', 'books.id = borrowings.book_id');
        $this->db->where('borrowings.member_id', $member_id);
        $this->db->order_by('fines.created_at', 'DESC');
        return $this->db->get('fines')->result();
    }

    public function create_fine($borrowing_id, $days_late) {
        $this->load->model('Setting_model');
        $fine_per_day = $this->Setting_model->get_value('fine_per_day');
        
        $amount = $days_late * $fine_per_day;
        
        $data = [
            'borrowing_id' => $borrowing_id,
            'amount' => $amount,
            'days_late' => $days_late,
            'status' => 'unpaid'
        ];
        
        return $this->db->insert('fines', $data);
    }

    public function pay_fine($id, $paid_date) {
        $data = [
            'status' => 'paid',
            'paid_date' => $paid_date
        ];
        
        $this->db->where('id', $id);
        return $this->db->update('fines', $data);
    }

    public function get_unpaid_fines($member_id = null) {
        $this->db->select('fines.*, borrowings.borrowing_code, members.full_name as member_name, books.title as book_title');
        $this->db->join('borrowings', 'borrowings.id = fines.borrowing_id');
        $this->db->join('members', 'members.id = borrowings.member_id');
        $this->db->join('books', 'books.id = borrowings.book_id');
        $this->db->where('fines.status', 'unpaid');
        
        if ($member_id) {
            $this->db->where('borrowings.member_id', $member_id);
        }
        
        return $this->db->get('fines')->result();
    }

    public function count_unpaid() {
        return $this->db->where('status', 'unpaid')->count_all_results('fines');
    }

    public function sum_unpaid_amount($member_id = null) {
        $this->db->select_sum('amount');
        $this->db->where('status', 'unpaid');
        
        if ($member_id) {
            $this->db->join('borrowings', 'borrowings.id = fines.borrowing_id');
            $this->db->where('borrowings.member_id', $member_id);
        }
        
        $result = $this->db->get('fines')->row();
        return $result->amount ? $result->amount : 0;
    }
}
