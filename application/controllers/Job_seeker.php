<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Job_seeker extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('job_helper');
    }

    public function index()
    {
        $data['module'] = 'job_seekers/index';
        $data['current_page'] = "job_portal";
        $data['module_title'] = "Job Seekers' Requests Management";
        $data['sectors'] = get_sectors();
        $data['page_title'] = CLIENT_NAME . " - Job Seekers' Requests management";
        $this->load->view('index', $data);
    }

    public function lists()
    {
        $pfc_no = 0;
        $sector_id = $this->input->post('sector_id');
        $data = get_jobs($pfc_no, $sector_id);
        $result['status'] = TRUE;
        $result['current_page'] = "job_portal";
        $result['data'] = $data;
        echo json_encode($result);
    }

    public function view($id)
    {
        $data['sectors'] = get_sectors();
        $data['skills'] = get_soft_skills();
        $data['languages'] = get_languages();
        $data['experiences'] = get_experiences();
        $data['data'] = get_details($id);
        $data['module'] = 'job_seekers/view';
        $this->load->view('index', $data);
    }

    public function edit($id)
    {
        $data['sectors'] = get_sectors();
        $data['skills'] = get_soft_skills();
        $data['languages'] = get_languages();
        $data['experiences'] = get_experiences();
        $data['data'] = get_details($id);
        $data['module'] = 'job_seekers/add';
        $this->load->view('index', $data);
    }

    public function delete()
    {
        $id = $this->input->post('id');
        $data = delete($id);
        echo json_encode($data);
    }

}
