<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Gallery extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Gallery_model');
        $this->load->library(['session', 'upload']);
        $this->load->helper(['url', 'form']);
    }

    public function index() {
        $this->load->view('addimage');
    }

    public function manage() {
        $data['images'] = $this->Gallery_model->get_all_images();
        $this->load->view('manageimage', $data);
    }

    public function save() {
        if (!empty($_FILES['image_path']['name'])) {
            $upload_path = FCPATH . 'uploads/gallery/';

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
                    'image_path' => base_url('uploads/gallery/' . $upload_data['file_name'])
                ];

                if ($this->Gallery_model->insert_image($data)) {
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

        redirect('Gallery/index');
    }

    public function update($id) {
        $existing = $this->Gallery_model->get_image_by_id($id);

        if (empty($existing)) {
            $this->session->set_flashdata('error', 'Image not found.');
            redirect('Gallery/manage');
        }

        if (!empty($_FILES['image_path']['name'])) {
            $upload_path = FCPATH . 'uploads/gallery/';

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
                $new_path = base_url('uploads/gallery/' . $upload_data['file_name']);

                // Delete old file from disk
                $old_filename = basename($existing['image_path']);
                $old_file = FCPATH . 'uploads/gallery/' . $old_filename;
                if (file_exists($old_file)) {
                    @unlink($old_file);
                }

                $data = ['image_path' => $new_path];

                if ($this->Gallery_model->update_image($id, $data)) {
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

        redirect('Gallery/manage');
    }

    public function delete($id) {
        if ($this->Gallery_model->delete_image($id)) {
            $this->session->set_flashdata('success', 'Image deleted successfully!');
        } else {
            $this->session->set_flashdata('error', 'Delete failed.');
        }
        redirect('Gallery/manage');
    }
}
