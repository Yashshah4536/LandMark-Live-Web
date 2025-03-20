<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Fe_seller extends Front_Controller
{

    public function __construct()
    {
        parent::__construct();

        $this->load->model('Api_Model', 'api_model');
    }

    public function index()
    {
        $data['module'] = 'frontend/medical/add';
        $this->load->view('frontend/index', $data);
    }

    public function profile()
    {
        $data['module'] = 'frontend/seller/add_profile';
        $this->load->view('frontend/index', $data);
    }

}
