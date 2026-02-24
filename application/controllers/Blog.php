<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Blog extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Blog_model');
        $this->load->library(['session', 'upload']);
        $this->load->helper(['url', 'form', 'text']);
    }

    public function index() {
        $this->load->view('addblog');
    }

    public function manage() {
        $data['blogs'] = $this->Blog_model->get_all_blogs();
        $this->load->view('manageblog', $data);
    }
    public function save() {

        // --- Handle Featured Image Upload ---
        $featured_image = '';

        if (!empty($_FILES['featured_image']['name'])) {
            $upload_path = FCPATH . 'uploads/blog_images/';

            // Create folder if it doesn't exist
            if (!is_dir($upload_path)) {
                mkdir($upload_path, 0755, TRUE);
            }

            $config['upload_path']   = $upload_path;
            $config['allowed_types'] = 'gif|jpg|jpeg|png|webp';
            $config['max_size']      = 5120; // 5 MB
            $config['encrypt_name']  = TRUE;

            $this->upload->initialize($config);

            if ($this->upload->do_upload('featured_image')) {
                $upload_data    = $this->upload->data();
                $featured_image =base_url('uploads/blog_images/'.$upload_data['file_name']);
            } else {
                $this->session->set_flashdata('error', $this->upload->display_errors('', ''));
                redirect('Blog');
                return;
            }
        }

        // --- Generate Slug ---
        $blog_title = $this->input->post('blog_title', TRUE);
        $slug = strtolower(url_title($blog_title));

        // --- Collect Form Data ---
        $data = [
            'blog_title'       => $blog_title,
            'slug'             => $slug,
            'featured_image'   => $featured_image,
            'blog_editor'      => $this->input->post('blog_editor', FALSE),
            'meta_title'       => $this->input->post('meta_title', TRUE),
            'meta_description' => $this->input->post('meta_description', TRUE),
            'meta_keyword'     => $this->input->post('meta_keyword', TRUE),
        ];

        // --- Save to Database ---
        if ($this->Blog_model->insert_blog($data)) {
            $this->session->set_flashdata('success', 'Blog added successfully!');
        } else {
            $this->session->set_flashdata('error', 'Something went wrong. Please try again.');
        }

        redirect('Blog');
    }

    public function edit($id) {
        $data['blog'] = $this->Blog_model->get_blog_by_id($id);
        if (empty($data['blog'])) {
            show_404();
        }
        $this->load->view('editblog', $data);
    }

    public function update() {
        $id = $this->input->post('id');
        $old_blog = $this->Blog_model->get_blog_by_id($id);

        // --- Handle Featured Image Upload ---
        $featured_image = $old_blog['featured_image'];

        if (!empty($_FILES['featured_image']['name'])) {
            $upload_path = FCPATH . 'uploads/blog_images/';

            if (!is_dir($upload_path)) {
                mkdir($upload_path, 0755, TRUE);
            }

            $config['upload_path']   = $upload_path;
            $config['allowed_types'] = 'gif|jpg|jpeg|png|webp';
            $config['max_size']      = 5120;
            $config['encrypt_name']  = TRUE;

            $this->upload->initialize($config);

            if ($this->upload->do_upload('featured_image')) {
                $upload_data    = $this->upload->data();
                $featured_image = base_url('uploads/blog_images/' . $upload_data['file_name']);
            } else {
                $this->session->set_flashdata('error', $this->upload->display_errors('', ''));
                redirect('Blog/edit/' . $id);
                return;
            }
        }

        $blog_title = $this->input->post('blog_title', TRUE);
        $slug = strtolower(url_title($blog_title));

        $data = [
            'blog_title'       => $blog_title,
            'slug'             => $slug,
            'featured_image'   => $featured_image,
            'blog_editor'      => $this->input->post('blog_editor', FALSE),
            'meta_title'       => $this->input->post('meta_title', TRUE),
            'meta_description' => $this->input->post('meta_description', TRUE),
            'meta_keyword'     => $this->input->post('meta_keyword', TRUE),
        ];

        if ($this->Blog_model->update_blog($id, $data)) {
            $this->session->set_flashdata('success', 'Blog updated successfully!');
        } else {
            $this->session->set_flashdata('error', 'Update failed.');
        }

        redirect('Blog/manage');
    }

    public function delete($id) {
        if ($this->Blog_model->delete_blog($id)) {
            $this->session->set_flashdata('success', 'Blog deleted successfully!');
        } else {
            $this->session->set_flashdata('error', 'Delete failed.');
        }
        redirect('Blog/manage');
    }

    public function view($id) {
        $data['blog'] = $this->Blog_model->get_blog_by_id($id);
        if (empty($data['blog'])) {
            show_404();
        }
        $this->load->view('viewblog', $data);
    }
}
