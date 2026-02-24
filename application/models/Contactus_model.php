<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Contactus_model extends CI_Model {

    public function insert_detail($data)
    {
        return $this->db->insert('contact_table', $data);
    }


public function get_total_count($search = '')
{
    if ($search) {
         $this->db->like('id', $search);
        
        $this->db->or_like('name', $search);
        $this->db->or_like('phone', $search);
        $this->db->or_like('email', $search);
         $this->db->or_like('subject', $search);
          $this->db->or_like('message', $search);

        
    }
    return $this->db->count_all_results('contact_table');
}

public function get_filtered_records($search = '', $limit = 6, $offset = 0)
{
    if ($search) {
         
        $this->db->or_like('name', $search);
        $this->db->or_like('phone', $search);
        $this->db->or_like('email', $search);
         $this->db->or_like('subject', $search);
          $this->db->or_like('message', $search);

        
    }
    $this->db->order_by('id', 'DESC');
    $this->db->limit($limit, $offset);
    return $this->db->get('contact_table')->result();
} 
}