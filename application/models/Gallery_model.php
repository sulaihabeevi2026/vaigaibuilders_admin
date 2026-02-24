<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Gallery_model extends CI_Model {

    public function insert_image($data) {
        return $this->db->insert('image_table', $data);
    }

    public function get_all_images() {
        return $this->db->get('image_table')->result_array();
    }

    public function get_image_by_id($id) {
        return $this->db->where('id', $id)->get('image_table')->row_array();
    }

    public function update_image($id, $data) {
        return $this->db->where('id', $id)->update('image_table', $data);
    }

    public function delete_image($id) {
        return $this->db->where('id', $id)->delete('image_table');
    }
}
