<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Category_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    // Insert Blog
    public function insert_category($data) {
        return $this->db->insert('category_table', $data);
    }

    // Get All category
    public function get_all_category() {
        $this->db->order_by('id', 'DESC');
        return $this->db->get('category_table')->result();
    }

    // Get Single category
    public function get_category($id) {
        return $this->db->get_where('category_table', ['id' => $id])->row();
    }

    // Update category
    public function update_category($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('category_table', $data);
    }

    // Delete category
    public function delete_category($id) {
        return $this->db->delete('category_table', ['id' => $id]);
    }
    public function get_total_count($search = '')
{
    if ($search) {
         $this->db->like('id', $search);
        
        $this->db->or_like('image_title', $search);
      
        
        
    }
    return $this->db->count_all_results('Category_table');
}

public function get_filtered_records($search = '', $limit = 6, $offset = 0)
{
    if ($search) {

         
        $this->db->or_like('image_title', $search);
       

        
    }
    $this->db->order_by('id', 'DESC');
    $this->db->limit($limit, $offset);
    return $this->db->get('Category_table')->result();
}

}