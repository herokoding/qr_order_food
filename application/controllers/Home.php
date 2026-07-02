<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        // Load any required models, libraries, or helpers here


    }

    public function index()
    {
        $data = array(
            'title' => 'Home Page',
            // Add any other data you want to pass to the view
        );

        $this->load->view('home_view', $data);
    }
}