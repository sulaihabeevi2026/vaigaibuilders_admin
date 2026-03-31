<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Completedproject_model extends CI_Model {

    public function insert_image($data) {
        return $this->db->insert('ongoing_table', $data);
    }

    public function get_all_images() {
        return $this->db->get('ongoing_table')->result_array();
    }

    public function get_image_by_id($id) {
        return $this->db->where('id', $id)->get('ongoing_table')->row_array();
    }

    public function update_image($id, $data) {
        return $this->db->where('id', $id)->update('ongoing_table', $data);
    }

    public function delete_image($id) {
        return $this->db->where('id', $id)->delete('ongoing_table');
    }

    public function insert_mapping($data) {
        return $this->db->insert('complete_project_mapping', $data);
    }

    public function get_mapped_projects() {
        $this->db->select('pm.category_id, c.image_title, GROUP_CONCAT(ot.image_path) as images');
        $this->db->from('complete_project_mapping pm');
        $this->db->join('category_table c', 'c.id = pm.category_id');
        $this->db->join('ongoing_table ot', 'ot.id = pm.image_id'); 
        $this->db->group_by('pm.category_id');
        return $this->db->get()->result_array();
    }

    public function delete_mapping($category_id) {
        return $this->db->where('category_id', $category_id)->delete('complete_project_mapping');
    }

    public function get_mapped_images_by_category($category_id) {
        $this->db->select('image_id');
        $this->db->from('complete_project_mapping');
        $this->db->where('category_id', $category_id);
        $result = $this->db->get()->result_array();
        return array_column($result, 'image_id');
    }
}
