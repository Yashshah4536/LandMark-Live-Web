<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class User extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
    }

    public function profile()
    {
        $data['details'] = $this->landmark_model->profile_details($this->session->userdata['logged_in']['USER_ID']);
        $data['module'] = 'users/profile';
        $data['module_title'] = "User Profile";
        $data['page_title'] = CLIENT_NAME . " - User Profile";
        $this->load->view('index', $data);
    }

    public function change_password()
    {
        $txtOldPassword = $this->input->post('txtOldPassword');
        $txtNewPassword = $this->input->post('txtNewPassword');
        $username = $this->session->userdata['logged_in']['NAME'];
        $user_id = $this->session->userdata['logged_in']['USER_ID'];

        // check if old password is correct or no. 
        $user_details = $this->landmark_model->check_login($username, $txtOldPassword);
        if (!empty($user_details))
        {
            $params = array();
            $params['password'] = $txtNewPassword;
            $where = array("id" => $user_id);
            $table_name = "master_tbl_users";
            $this->common_model->update_records($table_name, $params, $where);
            $data['status'] = TRUE;
            $data['message'] = "Your Password changed successfully";
        }
        else
        {
            $data['status'] = False;
            $data['message'] = "Old Password is wrong";
        }
        echo json_encode($data);
    }

    public function mobile()
    {
        $data['module'] = 'users/mobile';
        $data['current_page'] = "registered_users";
        $data['module_title'] = "List of Registered users";
        $data['cities'] = get_registered_cities();
        $data['natives'] = get_registered_natives();
        $data['age_groups'] = get_registered_agegroups();
        $data['page_title'] = CLIENT_NAME . " - List of Registered users";
        $this->load->view('index', $data);
    }

    public function visitors()
    {
        $data['module'] = 'users/visitors';
        $data['current_page'] = "registered_visitors";
        $data['module_title'] = "Visitors";
        $data['page_title'] = CLIENT_NAME . " - Visitors";
        $this->load->view('index', $data);
    }

    public function mobile_lists()
    {
        $city_name = $this->input->post('city_name');
        $native = $this->input->post('native');
        $age_group = $this->input->post('age_group');
        $gender = $this->input->post('gender');
        $data = $this->landmark_model->mobile_users_list($city_name, $native, $age_group, $gender);
        $result['status'] = TRUE;
        $result['data'] = $data;
        echo json_encode($result);
    }

    public function block_unblock()
    {
        $id = $this->input->post('id');
        $is_blocked = $this->input->post('is_blocked');
        $table_name = "tbl_nopfc_users";
        $params['is_blocked'] = $is_blocked;
        $where = array("id" => $id);
        $this->common_model->update_records($table_name, $params, $where);
        $result['status'] = true;
        $result['data'] = $data;
        $result['message'] = "User is blocked / unblocked successfully ";
        echo json_encode($result);
    }

    public function visitor_lists()
    {
        $dt_from = convert_date_ymd($this->input->post('txtFrom'));
        $dt_to = convert_date_ymd($this->input->post('txtTo'));


        $data = $this->landmark_model->visitors_list($dt_from, $dt_to);
        $result['status'] = TRUE;
        $result['data'] = $data;
        echo json_encode($result);
    }

    public function otp_details()
    {
        $data['module'] = 'users/otp_details';
        $data['current_page'] = "otp_details";
        $data['module_title'] = "OTP Details";
        $data['page_title'] = CLIENT_NAME . " - OTP Details";
        $this->load->view('index', $data);
    }

    public function otp_lists()
    {
        $data = $this->landmark_model->otp_list();
        $result['status'] = TRUE;
        $result['data'] = $data;
        echo json_encode($result);
    }
}
