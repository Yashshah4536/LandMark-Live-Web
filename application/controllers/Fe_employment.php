<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Fe_employment extends Front_Controller
{

    public function __construct()
    {
        parent::__construct();

        $this->load->model('Api_Model', 'api_model');
    }

    public function index()
    {
        $data['module'] = 'frontend/employment/index';
        $this->load->view('frontend/index', $data);
    }

    public function profile()
    {
        $data['module'] = 'frontend/employment/add_profile';
        $this->load->view('frontend/index', $data);
    }

    public function view_resume()
    {
        $pfc_no = $this->session->userdata['PFC_NO'];
        $this->load->helper('job_helper');
        $data['sectors'] = get_sectors();
        $data['jobs'] = get_jobs($pfc_no);
        $data['module'] = 'frontend/employment/view_resume';
        $this->load->view('frontend/index', $data);
    }

    public function view_details($id)
    {
        $this->load->helper('job_helper');
        $job_profile_id = $id;
        $details = get_details($job_profile_id);
        $data['details'] = $details;
        $data['module'] = 'frontend/employment/view_details';
        $this->load->view('frontend/index', $data);
    }

    public function view_jobs()
    {
        $this->load->helper('recruiter_helper');
        $recruiter_id = 0;
        $result = get_posted_jobs($recruiter_id);
        $data['details'] = $result;
        $data['module'] = 'frontend/employment/view_jobs';
        $this->load->view('frontend/index', $data);
        json_encode($result);
    }

}
