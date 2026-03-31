<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Completedproject extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Completedproject_model');
        $this->load->library(['session', 'upload']);
        $this->load->helper(['url', 'form']);
    }

    public function imageblog() {
        $this->load->model('Category_model');
        $data['categories'] = $this->Category_model->get_all_category();
        $data['images'] = $this->Completedproject_model->get_all_images(); // From ongoing_table
        $this->load->view('complete_imageblog', $data);
    }

    public function save_mapping() {
        $category_id = $this->input->post('category_id');
        $image_ids = $this->input->post('image_ids');

        if ($category_id && !empty($image_ids)) {
            $this->db->delete('complete_project_mapping', array('category_id' => $category_id));

            foreach ($image_ids as $img_id) {
                $data = array(
                    'category_id' => $category_id,
                    'image_id' => $img_id
                );
                $this->Completedproject_model->insert_mapping($data);
            }
            $this->session->set_flashdata('success', 'Project mapping saved successfully!');
        } else {
            $this->session->set_flashdata('error', 'Please select a category and at least one image.');
        }
        redirect('Completedproject/manage_mapping');
    }

    public function manage_mapping() {
        $data['mappings'] = $this->Completedproject_model->get_mapped_projects();
        $this->load->view('manage_complete_mapping', $data);
    }

    public function edit_mapping($category_id) {
        $this->load->model('Category_model');
        $data['categories'] = $this->Category_model->get_all_category();
        $data['images'] = $this->Completedproject_model->get_all_images();
        $data['selected_category'] = $this->Category_model->get_category($category_id);
        $data['selected_images'] = $this->Completedproject_model->get_mapped_images_by_category($category_id);
        $this->load->view('complete_imageblog', $data);
    }

    public function delete_mapping($category_id) {
        if ($this->Completedproject_model->delete_mapping($category_id)) {
            $this->session->set_flashdata('success', 'Project mapping deleted successfully!');
        } else {
            $this->session->set_flashdata('error', 'Delete failed.');
        }
        redirect('Completedproject/manage_mapping');
    }
}
