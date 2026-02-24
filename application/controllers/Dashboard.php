

 

<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends MY_Controller {
    public function __construct() {
        parent::__construct();
    }

       
    
     public function index() {
        // Loadng dashboard view

        
        // Loadng dashboard view
        $this->load->view('Dashboard');
    }

}

