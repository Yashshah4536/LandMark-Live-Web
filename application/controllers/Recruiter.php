<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Recruiter extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('recruiter_helper');
    }

    public function index()
    {
        $data['module'] = 'recruiters/index';
        $data['current_page'] = "job_portal";
        $data['module_title'] = "Recruiter's Profile Management";
        $data['page_title'] = CLIENT_NAME . " - Recruiter's Profile management";
        $data['sectors'] = get_sectors();
        $this->load->view('index', $data);
    }

    public function lists()
    {
        $cname = $this->input->post('cname');
        $sector_id = $this->input->post('sector_id');
        $data = get_recruiter_profiles($cname, $sector_id);
        $result['status'] = TRUE;
        $result['current_page'] = "job_portal";
        $result['data'] = $data['data'];
        echo json_encode($result);
    }

    public function view($id)
    {
        $data['sectors'] = get_sectors();
        $result = get_profile($id);
        $data['data'] = $result['data'];
        $data['current_page'] = "job_portal";
        $data['module'] = 'recruiters/view';
        $this->load->view('index', $data);
    }

    public function edit($id)
    {
        $data['sectors'] = get_sectors();
        $result = get_profile($id);
        $data['current_page'] = "job_portal";
        $data['data'] = $result['data'];
        $data['module'] = 'recruiters/add';
        $this->load->view('index', $data);
    }

    public function manage()
    {
        $this->load->helper('recruiter_helper');
        $params->company_name = $this->input->post('company_name');
        $params->employer_name = $this->input->post('employer_name');
        $params->address = $this->input->post('address');
        $params->sector_id = $this->input->post('sector_id');
        $params->landline_no = $this->input->post('landline_no');
        $params->mobile_no = $this->input->post('mobile_no');
        $params->email = $this->input->post('email');
        $params->sector_name = $this->input->post('sector_name');
        $params->is_add = false;
        $params->recruiter_id = $this->input->post('txt_id');

        $result = add($params);

        header('location: ' . SITE_URL . 'recruiter');
    }

    public function delete()
    {
        $id = $this->input->post('id');
        $data = delete($id);
        echo json_encode($data);
    }

    public function change_status()
    {
        $id = $this->input->post('id');
        $params = array('is_approved' => 1);
        $where = array('id' => $id);
        $table_name = "tbl_recruiter";
        $id = $this->common_model->update_records($table_name, $params, $where);
        $data['status'] = TRUE;
        $data['message'] = "Job Profile approved successfully";
        echo json_encode($data);
    }

    public function register()
    {
        $data['module'] = 'recruiters/register_list';
        $data['current_page'] = "recruiter";
        $data['module_title'] = "Registered Recruiters Management";
        $data['cities'] = get_recruiter_registered_cities();
        $data['natives'] = get_recruiter_registered_natives();
        $data['age_groups'] = get_recruiter_registered_agegroups();
        $data['page_title'] = CLIENT_NAME . " - Registered Recruite's management";
        $this->load->view('index', $data);
    }

    public function register_lists()
    {
        $city_name = $this->input->post('city_name');
        $native = $this->input->post('native');
        $age_group = $this->input->post('age_group');
        $gender = $this->input->post('gender');
        $data = $this->landmark_model->registered_recruiters_list($city_name, $native, $age_group, $gender);
        $result['status'] = TRUE;
        $result['data'] = $data;
        echo json_encode($result);
    }

    public function block_unblock()
    {
        $id = $this->input->post('id');
        $is_blocked = $this->input->post('is_blocked');
        $table_name = "tbl_registered_recruiters";
        $params['is_blocked'] = $is_blocked;
        $where = array("id" => $id);
        $this->common_model->update_records($table_name, $params, $where);
        $result['status'] = true;
        $result['data'] = $data;
        $result['message'] = "Registered Recruiter is blocked / unblocked successfully ";
        echo json_encode($result);
    }

}
