<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Job_portal extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $data['module'] = 'job_portal/index';
        $data['current_page'] = "job_portal";
        $data['module_title'] = "Job Portal Management";
        $data['page_title'] = CLIENT_NAME . " - Job Portal management";
        $this->load->view('index', $data);
    }
}