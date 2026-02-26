<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ongoingproject extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Ongoingproject_model');
        $this->load->library(['session', 'upload']);
        $this->load->helper(['url', 'form']);
    }

    public function index() {
        $this->load->view('ongoing_project');
    }

    public function manage() {
        $data['images'] = $this->Ongoingproject_model->get_all_images();
        $this->load->view('manageimage', $data);
    }

    public function save() {
        if (!empty($_FILES['image_path']['name'])) {
            $upload_path = FCPATH . 'uploads/Ongoingproject/';

            if (!is_dir($upload_path)) {
                mkdir($upload_path, 0755, TRUE);
            }

            $config['upload_path']   = $upload_path;
            $config['allowed_types'] = 'gif|jpg|jpeg|png|webp';
            $config['max_size']      = 5120; // 5 MB
            $config['encrypt_name']  = TRUE;

            $this->upload->initialize($config);

            if ($this->upload->do_upload('image_path')) {
                $upload_data = $this->upload->data();

                // Save full URL path to image_table
                $data = [
                    'image_path' => base_url('uploads/Ongoingproject/' . $upload_data['file_name'])
                ];

                if ($this->Ongoingproject_model->insert_image($data)) {
                    $this->session->set_flashdata('success', 'Image uploaded and saved successfully!');
                } else {
                    $this->session->set_flashdata('error', 'Failed to save image to database.');
                }
            } else {
                $this->session->set_flashdata('error', $this->upload->display_errors('', ''));
            }
        } else {
            $this->session->set_flashdata('error', 'Please select an image to upload.');
        }

        redirect('Ongoingproject/index');
    }

    public function update($id) {
        $existing = $this->Ongoingproject_model->get_image_by_id($id);

        if (empty($existing)) {
            $this->session->set_flashdata('error', 'Image not found.');
            redirect('Ongoingproject/manage');
        }

        if (!empty($_FILES['image_path']['name'])) {
            $upload_path = FCPATH . 'uploads/Ongoingproject/';

            if (!is_dir($upload_path)) {
                mkdir($upload_path, 0755, TRUE);
            }

            $config['upload_path']   = $upload_path;
            $config['allowed_types'] = 'gif|jpg|jpeg|png|webp';
            $config['max_size']      = 5120; // 5 MB
            $config['encrypt_name']  = TRUE;

            $this->upload->initialize($config);

            if ($this->upload->do_upload('image_path')) {
                $upload_data = $this->upload->data();
                $new_path = base_url('uploads/Ongoingproject/' . $upload_data['file_name']);

                // Delete old file from disk
                $old_filename = basename($existing['image_path']);
                $old_file = FCPATH . 'uploads/Ongoingproject/' . $old_filename;
                if (file_exists($old_file)) {
                    @unlink($old_file);
                }

                $data = ['image_path' => $new_path];

                if ($this->Ongoingproject_model->update_image($id, $data)) {
                    $this->session->set_flashdata('success', 'Image updated successfully!');
                } else {
                    $this->session->set_flashdata('error', 'Failed to update image in database.');
                }
            } else {
                $this->session->set_flashdata('error', $this->upload->display_errors('', ''));
            }
        } else {
            $this->session->set_flashdata('error', 'Please select a new image to upload.');
        }

        redirect('Ongoingproject/manage');
    }

    public function delete($id) {
        if ($this->Ongoingproject_model->delete_image($id)) {
            $this->session->set_flashdata('success', 'Image deleted successfully!');
        } else {
            $this->session->set_flashdata('error', 'Delete failed.');
        }
        redirect('Ongoingproject/manage');
    }

    public function imageblog() {
        $this->load->model('Category_model');
        $data['categories'] = $this->Category_model->get_all_category();
        $data['images'] = $this->Ongoingproject_model->get_all_images(); // From Ongoing_table
        $this->load->view('ongoing_imageblog', $data);
    }

    public function save_mapping() {
        $category_id = $this->input->post('category_id');
        $image_ids = $this->input->post('image_ids');

        if ($category_id && !empty($image_ids)) {
            // Clear existing mapping for this category if you want to replace it
            $this->db->delete('project_mapping', array('category_id' => $category_id));

            foreach ($image_ids as $img_id) {
                $data = array(
                    'category_id' => $category_id,
                    'image_id' => $img_id
                );
                $this->Ongoingproject_model->insert_mapping($data);
            }
            $this->session->set_flashdata('success', 'Project mapping saved successfully!');
        } else {
            $this->session->set_flashdata('error', 'Please select a category and at least one image.');
        }
        redirect('Ongoingproject/manage_mapping');
    }

    public function manage_mapping() {
        $data['mappings'] = $this->Ongoingproject_model->get_mapped_projects();
        $this->load->view('manage_ongoing_mapping', $data);
    }

    public function edit_mapping($category_id) {
        $this->load->model('Category_model');
        $data['categories'] = $this->Category_model->get_all_category();
        $data['images'] = $this->Ongoingproject_model->get_all_images();
        $data['selected_category'] = $this->Category_model->get_category($category_id);
        $data['selected_images'] = $this->Ongoingproject_model->get_mapped_images_by_category($category_id);
        $this->load->view('ongoing_imageblog', $data);
    }

    public function delete_mapping($category_id) {
        if ($this->Ongoingproject_model->delete_mapping($category_id)) {
            $this->session->set_flashdata('success', 'Project mapping deleted successfully!');
        } else {
            $this->session->set_flashdata('error', 'Delete failed.');
        }
        redirect('Ongoingproject/manage_mapping');
    }
}
