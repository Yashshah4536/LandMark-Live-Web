<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Api_recruiter extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Api_Model', 'api_model');
        $this->load->model('Common_Model', 'common_model');
        // error_reporting(E_ALL);
        //ini_set('display_errors', 1);
    }

    public function index()
    {
        
    }

    public function add()
    {
        $this->load->helper('recruiter_helper');

        $created_date = date('Y-m-d H:i:s');
        $json = $this->security->xss_clean($this->input->raw_input_stream);
        $data = json_decode($json);

        $params->username = $data->username;
        $params->password = $data->password;
        $params->company_name = $data->company_name;
        $params->employer_name = $data->employer_name;
        $params->address = $data->address;
        $params->sector_id = $data->sector_id;
        $params->sector_name = $data->sector_name;
        $params->landline_no = $data->landline_no;
        $params->mobile_no = $data->mobile_no;
        $params->email = $data->email;
        $params->created_by = 0;
        $params->is_from = FROM_APP;
        $params->is_add = $data->add;
        $params->recruiter_id = $data->recruiter_id;

        $result = add($params);
        echo json_encode($result);
    }

    public function post_job()
    {
        $this->load->helper('recruiter_helper');

        $created_date = date('Y-m-d H:i:s');
        $json = $this->security->xss_clean($this->input->raw_input_stream);
        $data = json_decode($json);

        $params->designation = $data->designation;
        $params->work_profile = $data->work_profile;
        $params->qualification = $data->qualification;
        $params->exp_month = $data->exp_month;
        $params->exp_year = $data->exp_year;
        $params->required = $data->required;
        $params->salary_offered = $data->salary_offered;
        $params->contact_person = $data->contact_person;
        $params->created_by = 0;
        $params->is_from = FROM_APP;
        $params->is_add = $data->add;
        $params->recruiter_id = $data->recruiter_id;
        $params->job_id = $data->job_id;

        $result = post_job($params);
        echo json_encode($result);
    }

    public function login()
    {
        $this->load->helper('recruiter_helper');

        $username = $this->input->post('username');
        $password = $this->input->post('password');

        $result = login($username, $password);
        echo json_encode($result);
    }

    public function get_profile()
    {
        $this->load->helper('recruiter_helper');
        $recruiter_id = $this->input->post('recruiter_id');
        $result = get_profile($recruiter_id);
        echo json_encode($result);
    }

    public function get_posted_jobs()
    {
        $this->load->helper('recruiter_helper');
        $recruiter_id = $this->input->post('recruiter_id');
        $result = get_posted_jobs($recruiter_id);
        echo json_encode($result);
    }

    public function get_posted_job_details()
    {
        $this->load->helper('recruiter_helper');
        $recruiter_id = $this->input->post('recruiter_id');
        $job_id = $this->input->post('job_id');
        $result = get_posted_job_details($job_id, $recruiter_id);
        echo json_encode($result);
    }

    public function delete()
    {
        $this->load->helper('recruiter_helper');
        $recruiter_id = $this->input->post('job_id');
        $result = delete($recruiter_id);
        echo json_encode($result);
    }

    public function register_user()
    {
        $this->load->helper('recruiter_helper');
        $json = $this->input->post('data');
        $json = stripslashes($json);
        $arrData = json_decode($json);

        $json = $this->security->xss_clean($this->input->raw_input_stream);
        $data = json_decode($json);


        $result = registers($data);
        echo json_encode($result);
    }

    public function registered_login()
    {
        $this->load->helper('recruiter_helper');
        $mobile_no = $this->input->post('mobile_no');
        $device_id = $this->input->post('device_id');

        
        $result = registered_login($mobile_no, $device_id);

        echo json_encode($result);
    }

}
