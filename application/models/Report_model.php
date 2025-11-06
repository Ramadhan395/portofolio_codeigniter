<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Report_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function get_borrowing_report($start_date = null, $end_date = null, $status = null) {
        $this->db->select('borrowings.*, members.full_name as member_name, members.member_code, books.title as book_title, books.code as book_code');
        $this->db->join('members', 'members.id = borrowings.member_id');
        $this->db->join('books', 'books.id = borrowings.book_id');
        
        if ($start_date && $end_date) {
            $this->db->where('borrowings.borrow_date >=', $start_date);
            $this->db->where('borrowings.borrow_date <=', $end_date);
        }
        
        if ($status) {
            $this->db->where('borrowings.status', $status);
        }
        
        $this->db->order_by('borrowings.borrow_date', 'DESC');
        return $this->db->get('borrowings')->result();
    }

    public function get_popular_books($limit = 10) {
        $this->db->select('books.*, categories.name as category_name, COUNT(borrowings.id) as borrow_count');
        $this->db->join('borrowings', 'borrowings.book_id = books.id');
        $this->db->join('categories', 'categories.id = books.category_id', 'left');
        $this->db->group_by('books.id');
        $this->db->order_by('borrow_count', 'DESC');
        $this->db->limit($limit);
        return $this->db->get('books')->result();
    }

    public function get_member_statistics() {
        $this->db->select('members.*, COUNT(borrowings.id) as total_borrowings');
        $this->db->join('borrowings', 'borrowings.member_id = members.id', 'left');
        $this->db->group_by('members.id');
        $this->db->order_by('total_borrowings', 'DESC');
        return $this->db->get('members')->result();
    }

    public function get_monthly_statistics($year) {
        $this->db->select('MONTH(borrow_date) as month, COUNT(*) as total');
        $this->db->where('YEAR(borrow_date)', $year);
        $this->db->group_by('MONTH(borrow_date)');
        $this->db->order_by('month', 'ASC');
        return $this->db->get('borrowings')->result();
    }

    public function get_fine_report($start_date = null, $end_date = null, $status = null) {
        $this->db->select('fines.*, borrowings.borrowing_code, members.full_name as member_name, members.member_code, books.title as book_title');
        $this->db->join('borrowings', 'borrowings.id = fines.borrowing_id');
        $this->db->join('members', 'members.id = borrowings.member_id');
        $this->db->join('books', 'books.id = borrowings.book_id');
        
        if ($start_date && $end_date) {
            $this->db->where('fines.created_at >=', $start_date);
            $this->db->where('fines.created_at <=', $end_date);
        }
        
        if ($status) {
            $this->db->where('fines.status', $status);
        }
        
        $this->db->order_by('fines.created_at', 'DESC');
        return $this->db->get('fines')->result();
    }

    public function get_dashboard_stats() {
        $stats = [];
        
        $stats['total_books'] = $this->db->count_all('books');
        $stats['total_members'] = $this->db->count_all('members');
        $stats['active_borrowings'] = $this->db->where('status', 'borrowed')->count_all_results('borrowings');
        $stats['overdue_borrowings'] = $this->db->where('status', 'overdue')->count_all_results('borrowings');
        
        $this->db->select_sum('stock');
        $result = $this->db->get('books')->row();
        $stats['total_book_copies'] = $result->stock ? $result->stock : 0;
        
        $this->db->select_sum('available');
        $result = $this->db->get('books')->row();
        $stats['available_books'] = $result->available ? $result->available : 0;
        
        $stats['unpaid_fines'] = $this->db->where('status', 'unpaid')->count_all_results('fines');
        
        $this->db->select_sum('amount');
        $this->db->where('status', 'unpaid');
        $result = $this->db->get('fines')->row();
        $stats['total_unpaid_amount'] = $result->amount ? $result->amount : 0;
        
        return $stats;
    }
}
