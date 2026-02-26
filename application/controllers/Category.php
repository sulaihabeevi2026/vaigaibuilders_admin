<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Category extends MY_Controller {

    public function __construct()
{
    parent::__construct();
    $this->load->helper('url');
    $this->load->model('Category_model');
    $this->load->library('session');

}


    public function index()
     {
        $this->load->view('addcategory');
     }


    // Save Method
    public function save() {

        $image_title = $this->input->post('image_title');

        // Validation
        if (empty($image_title)) {
            $this->session->set_flashdata('error', 'Image Title is required!');
            redirect('Category/index');
        }

        // Insert Data
        $data = array(
            'image_title' => $image_title,
           
        );

        $insert = $this->db->insert('category_table', $data); // change table name if needed

        if ($insert) {
            $this->session->set_flashdata('success', 'Category Added Successfully!');
        } else {
            $this->session->set_flashdata('error', 'Something went wrong!');
        }

        redirect('Category/index');
    }

    
    public function manage()
    {
    $this->load->library('pagination');

    // Get search query from GET parameter
    $search = $this->input->get('search', true) ?? '';
    $search = trim((string) $search);
    $search = preg_replace('/[^\P{C}]+/u', '', $search); 

    // Get total rows from model
    $total_rows = $this->Category_model->get_total_count($search);

    // Force pagination links to show even if only 1 record
    if ($total_rows <= 3) { // 3 = per_page
        $total_rows = 4;     // Force at least one pagination link
    }

    // Pagination settings
    $config['base_url'] = site_url('Category/index?search=' . urlencode($search));
    $config['total_rows'] = $total_rows;
    $config['per_page'] = 5;
    $config['page_query_string'] = true;
    $config['query_string_segment'] = 'page';

    // Bootstrap 5 pagination
    $config['full_tag_open'] = '<ul class="pagination">';
    $config['full_tag_close'] = '</ul>';
    $config['first_tag_open'] = '<li class="page-item">';
    $config['first_tag_close'] = '</li>';
    $config['first_link'] = '<i class="tf-icon bx bx-chevrons-left"></i>';
    $config['last_tag_open'] = '<li class="page-item">';
    $config['last_tag_close'] = '</li>';
    $config['last_link'] = '<i class="tf-icon bx bx-chevrons-right"></i>';
    $config['next_tag_open'] = '<li class="page-item">';
    $config['next_tag_close'] = '</li>';
    $config['next_link'] = '<i class="tf-icon bx bx-chevron-right"></i>';
    $config['prev_tag_open'] = '<li class="page-item">';
    $config['prev_tag_close'] = '</li>';
    $config['prev_link'] = '<i class="tf-icon bx bx-chevron-left"></i>';
    $config['cur_tag_open'] = '<li class="page-item active"><a class="page-link" href="#">';
    $config['cur_tag_close'] = '</a></li>';
    $config['num_tag_open'] = '<li class="page-item">';
    $config['num_tag_close'] = '</li>';
    $config['attributes'] = ['class' => 'page-link'];

    $this->pagination->initialize($config);

    // Current page
    $page = (int) $this->input->get('page');
    $page = ($page) ? $page : 0;

    // Get records for current page
    $data['category'] = $this->Category_model->get_filtered_records($search, $config['per_page'], $page);
    $data['pagination_links'] = $this->pagination->create_links();
    $data['search'] = $search;

    $this->load->view('managecategory', $data);
 }


}
