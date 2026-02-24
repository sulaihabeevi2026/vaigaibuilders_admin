<?php
defined('BASEPATH') OR exit('No direct script access allowed');



class User extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->helper('url');
    }
//profile 
    public function profile() {
        $user_id = $this->session->userdata('user_id');
        $data['user'] = $this->User_model->get_user_by_id($user_id);
        $this->load->view('myprofile', $data);
    }

    public function update_profile() {
        $user_id = $this->session->userdata('user_id');
        $email = $this->input->post('email');
        $password = $this->input->post('password');
        $password_confirm = $this->input->post('password_confirm');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->session->set_flashdata('error', 'Invalid email address.');
            redirect('user/profile');
        }

        if (!empty($password)) {
            if ($password !== $password_confirm) {
                $this->session->set_flashdata('error', 'Passwords do not match.');
                redirect('user/profile');
            }
            if (strlen($password) < 10) {
                $this->session->set_flashdata('error', 'Password must be at least 10 characters.');
                redirect('user/profile');
            }
        }

        $updated = $this->User_model->update_profile($user_id, $email, $password);

        if ($updated) {
            $this->session->set_flashdata('success', 'Profile updated successfully.');
        } else {
            $this->session->set_flashdata('error', 'Failed to update profile.');
        }

        redirect('user/profile');
    }
}
