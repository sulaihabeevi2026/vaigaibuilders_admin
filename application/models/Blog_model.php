<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Blog_model extends CI_Model {

    public function insert_blog($data) {
        return $this->db->insert('blog_table', $data);
    }

    public function get_all_blogs() {
        return $this->db->get('blog_table')->result_array();
    }
    public function get_blog_by_id($id) {
        return $this->db->get_where('blog_table', ['id' => $id])->row_array();
    }

    public function update_blog($id, $data) {
        return $this->db->where('id', $id)->update('blog_table', $data);
    }

    public function delete_blog($id) {
        return $this->db->where('id', $id)->delete('blog_table');
    }

}
