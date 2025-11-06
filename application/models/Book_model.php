<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Book_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function get_all($limit = null, $offset = null) {
        $this->db->select('books.*, categories.name as category_name');
        $this->db->join('categories', 'categories.id = books.category_id', 'left');
        $this->db->order_by('books.created_at', 'DESC');
        
        if ($limit) {
            $this->db->limit($limit, $offset);
        }
        
        return $this->db->get('books')->result();
    }

    public function count_all() {
        return $this->db->count_all('books');
    }

    public function search($keyword, $category_id = null, $limit = null, $offset = null) {
        $this->db->select('books.*, categories.name as category_name');
        $this->db->join('categories', 'categories.id = books.category_id', 'left');
        
        $this->db->group_start();
        $this->db->like('books.code', $keyword);
        $this->db->or_like('books.title', $keyword);
        $this->db->or_like('books.author', $keyword);
        $this->db->or_like('books.publisher', $keyword);
        $this->db->group_end();
        
        if ($category_id) {
            $this->db->where('books.category_id', $category_id);
        }
        
        if ($limit) {
            $this->db->limit($limit, $offset);
        }
        
        return $this->db->get('books')->result();
    }

    public function count_search($keyword, $category_id = null) {
        $this->db->like('code', $keyword);
        $this->db->or_like('title', $keyword);
        $this->db->or_like('author', $keyword);
        $this->db->or_like('publisher', $keyword);
        
        if ($category_id) {
            $this->db->where('category_id', $category_id);
        }
        
        return $this->db->count_all_results('books');
    }

    public function get_by_id($id) {
        $this->db->select('books.*, categories.name as category_name');
        $this->db->join('categories', 'categories.id = books.category_id', 'left');
        $this->db->where('books.id', $id);
        return $this->db->get('books')->row();
    }

    public function get_available_books($limit = null, $offset = null) {
        $this->db->select('books.*, categories.name as category_name');
        $this->db->join('categories', 'categories.id = books.category_id', 'left');
        $this->db->where('books.available >', 0);
        $this->db->order_by('books.title', 'ASC');
        
        if ($limit) {
            $this->db->limit($limit, $offset);
        }
        
        return $this->db->get('books')->result();
    }

    public function create($data) {
        $data['code'] = $this->generate_book_code();
        $data['available'] = $data['stock'];
        return $this->db->insert('books', $data);
    }

    public function update($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('books', $data);
    }

    public function delete($id) {
        return $this->db->delete('books', ['id' => $id]);
    }

    public function generate_book_code() {
        $this->db->select('code');
        $this->db->order_by('id', 'DESC');
        $this->db->limit(1);
        $last = $this->db->get('books')->row();
        
        if ($last) {
            $last_number = (int) substr($last->code, 2);
            $new_number = $last_number + 1;
        } else {
            $new_number = 1;
        }
        
        return 'BK' . str_pad($new_number, 3, '0', STR_PAD_LEFT);
    }

    public function update_stock($book_id, $type = 'borrow') {
        $book = $this->get_by_id($book_id);
        if ($book) {
            if ($type == 'borrow') {
                $available = $book->available - 1;
            } else {
                $available = $book->available + 1;
            }
            
            $this->db->where('id', $book_id);
            return $this->db->update('books', ['available' => $available]);
        }
        return false;
    }

    public function count_total_books() {
        $this->db->select_sum('stock');
        $result = $this->db->get('books')->row();
        return $result->stock ? $result->stock : 0;
    }

    public function count_available_books() {
        $this->db->select_sum('available');
        $result = $this->db->get('books')->row();
        return $result->available ? $result->available : 0;
    }
}
