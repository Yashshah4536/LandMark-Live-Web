<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Api_job extends CI_Controller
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
        $this->load->helper('job_helper');
        $this->load->helper('pfc_helper');
        $created_date = date('Y-m-d H:i:s');
        $json = $this->security->xss_clean($this->input->raw_input_stream);
        $data = json_decode($json);

        //add_registered_pfc($data->pfc_no);

        $params->pfc_no = $data->pfc_no;
        $params->name = $data->name;
        $params->birthdate = $data->birthdate;
        $params->gender = $data->gender;
        $params->address = $data->address;
        $params->mobile_no = $data->mobile_no;
        $params->landline_no = $data->landline_no;
        $params->email = $data->email;
        $params->edu_details = $data->edu_details;
        $params->hobbies = $data->hobbies;
        $params->sector_id = $data->sector_id;
        $params->sector_name = $data->sector_name;
        $params->experience = $data->experience;
        $params->profile = $data->profile;
        $params->exp_from = $data->exp_year;
        $params->exp_to = $data->exp_month;
        $params->company_name = $data->company_name;
        $params->designation = $data->designation;
        $params->job_profile = $data->job_profile;
        $params->core_competence = $data->core_competence;
        $params->languages = $data->languages;
        $params->skills = $data->skills;
        $params->profile_pic_url = $data->profile_pic_url;
        $params->created_by = 0;
        $params->is_from = FROM_APP;
        $params->is_add = $data->add;
        $params->job_profile_id = $data->job_profile_id;

        $result = add($params);
        echo json_encode($result);
    }

    public function get_masters()
    {
        $this->load->helper('job_helper');
        $result->sectors = get_sectors();
        $result->skills = get_soft_skills();
        $result->languages = get_languages();
        $result->experiences = get_experiences();
        echo json_encode($result);
    }

    public function get()
    {
        $this->load->helper('job_helper');
        $pfc_no = $this->input->post('pfc_no');

        $result->list_jobs = get_jobs($pfc_no);
        echo json_encode($result);
    }

    public function get_details()
    {
        $this->load->helper('job_helper');
        $job_profile_id = $this->input->post('job_profile_id');

        $result->details = get_details($job_profile_id);
        echo json_encode($result);
    }

    public function get_members()
    {
        $this->load->helper('job_helper');
        $job_profile_id = $this->input->post('pfc_no');

        $result = get_pfc_members($job_profile_id);
        echo json_encode($result);
    }

    public function apply_job()
    {
        $this->load->helper('job_helper');
        $job_profile_id = $this->input->post('job_profile_id');
        $job_id = $this->input->post('job_id');
        $result = apply_job($job_profile_id, $job_id);
        echo json_encode($result);
    }

    public function delete()
    {
        $this->load->helper('job_helper');
        $job_profile_id = $this->input->post('job_profile_id');
        $result = delete($job_profile_id);
        echo json_encode($result);
    }

}
