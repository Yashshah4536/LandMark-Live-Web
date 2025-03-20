<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Sahyog_trust extends Front_Controller
{

    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $data['module'] = 'frontend/sahyog_trust/index';
        $this->load->view('frontend/index', $data);
    }

    public function sahyog()
    {
        $data['module'] = 'frontend/sahyog_trust/sahyog_index';
        $this->load->view('frontend/index', $data);
    }

    public function add_sahyog_requests()
    {
        $family_members = $this->landmark_model->get_family_members($this->session->userdata['PFC_NO']);
        //$family_members = $family_details['FamilyMembers'];
        $cnt = 0;
        foreach ($family_members as $member)
        {
            $members[$cnt]->name = $member->first_name . ' ' . $member->middle_name . ' ' . $member->family_surname;
            $members[$cnt]->age = get_age(convert_date_ymd($member->birthdate));
            $cnt++;
        }
        $data['family'] = $members;
        $data['categories'] = $this->front_model->get_categories(1);
        $data['module'] = 'frontend/sahyog_trust/add_sahyog_request';
        $this->load->view('frontend/index', $data);
    }

    public function manage_sahyog_requests()
    {
        $members = $this->landmark_model->get_family_members($this->session->userdata['PFC_NO']);
        //$members = $family_details['FamilyMembers'];
        $pfc_no = $this->session->userdata['PFC_NO'];

        $params = array();
        $params['pfc_no'] = $pfc_no;
        $params['description'] = "";
        $params['created_date'] = date('Y-m-d H:i:s');
        $table_name = "tbl_requests";
        $this->db->insert($table_name, $params);
        $request_id = $this->db->insert_id();

        $params = array();
        $table_name = "tbl_member_bank_details";
        $params['request_id'] = $request_id;
        $params['pfc_no'] = $pfc_no;
        $params['category_id'] = 1; // for pension category
        $params['bank'] = $this->input->post('bank_name');
        $params['branch_name'] = $this->input->post('branch_name');
        $params['account_name'] = $this->input->post('account_name');
        $params['account_no'] = $this->input->post('ac_no');
        $params['ifsc_code'] = $this->input->post('ifcs_code');
        $bank_id = $this->db->insert($table_name, $params);

        $params = array();
        $table_name = "tbl_member_bank_details";
        $params['request_id'] = $request_id;
        $params['pfc_no'] = $pfc_no;
        $params['category_id'] = 3; // for pension category
        $params['bank'] = $this->input->post('bank_name1');
        $params['branch_name'] = $this->input->post('branch_name1');
        $params['account_name'] = $this->input->post('account_name1');
        $params['account_no'] = $this->input->post('ac_no1');
        $params['ifsc_code'] = $this->input->post('ifcs_code1');
        $bank_id = $this->db->insert($table_name, $params);


        $cnt = 1;
        $params = array();
        foreach ($members as $member)
        {
            $name = $member->first_name . ' ' . $member->middle_name . ' ' . $member->family_surname;
            if ($name == $this->input->post('txt_name_' . $cnt))
            {
                $this->db->select('id');
                $this->db->from('tbl_requests_members');
                $this->db->where('member_name', $name);
                $this->db->where('pfc_no', $pfc_no);
                $query = $this->db->get();
                $result = $query->result();

                if (!empty($result))
                {
                    $member_id = $result[0]->id;
                }
                else
                {
                    $params = array();
                    $params['request_id'] = $request_id;
                    $params['member_name'] = $name;
                    $params['pfc_no'] = $pfc_no;
                    $table_name = "tbl_requests_members";
                    $this->db->insert($table_name, $params);
                    $member_id = $this->db->insert_id();
                }
                $categories = $this->input->post('category_' . $cnt);
                foreach ($categories as $category)
                {
                    $params = array();

                    $params['member_id'] = $member_id;
                    $params['category_id'] = $category;
                    $params['requested_from'] = 1;
                    $params['created_date'] = date('Y-m-d H:i:s');
                    $table_name = "tbl_requests_members_category";
                    $mem_cat_id = $this->db->insert($table_name, $params);
                }
            }
            $cnt++;
        }
        redirect(SITE_URL . 'sahyog_trust/sahyog', 'refresh');
    }

    public function education()
    {
        $data['module'] = 'frontend/sahyog_trust/education_index';
        $this->load->view('frontend/index', $data);
    }

    public function add_education_requests()
    {
        $family_members = $this->landmark_model->get_family_members($this->session->userdata['PFC_NO']);
        //$family_members = $family_details['FamilyMembers'];
        $cnt = 0;
        foreach ($family_members as $member)
        {
            $members[$cnt]->name = $member->first_name . ' ' . $member->middle_name . ' ' . $member->family_surname;
            $members[$cnt]->age = get_age(convert_date_ymd($member->birthdate));
            $cnt++;
        }
        $data['family'] = $members;
        $data['categories'] = $this->front_model->get_categories(0);
        $data['module'] = 'frontend/sahyog_trust/add_education_request';
        $this->load->view('frontend/index', $data);
    }

    public function hostel()
    {
        $data['module'] = 'frontend/sahyog_trust/hostel_index';
        $this->load->view('frontend/index', $data);
    }

    public function add_hostel_requests()
    {
        $family_members = $this->landmark_model->get_family_members($this->session->userdata['PFC_NO']);
        //$family_members = $family_details['FamilyMembers'];
        $cnt = 0;
        foreach ($family_members as $member)
        {
            $members[$cnt]->name = $member->first_name . ' ' . $member->middle_name . ' ' . $member->family_surname;
            $members[$cnt]->age = get_age(convert_date_ymd($member->birthdate));
            $cnt++;
        }
        $data['family'] = $members;
        $data['categories'] = $this->front_model->get_categories(0);
        $data['module'] = 'frontend/sahyog_trust/add_hostel_request';
        $this->load->view('frontend/index', $data);
    }

    public function manage_hostel_request()
    {
        $params = array();
        $params['pfc_no'] = $this->session->userdata['PFC_NO'];
        $params['name'] = $this->input->post('ddlMemberName');
        $params['dob'] = convert_date_ymd($this->input->post('txtDob'));
        $params['occupation'] = $this->input->post('txtOccupation');
        $params['occupation'] = $this->input->post('txtMobileNo');
        $params['native_address'] = $this->input->post('txtAddress');
        $params['office_name'] = $this->input->post('txtOfficeName');
        $params['office_address'] = $this->input->post('txtOfficeAddress');
        $params['office_no'] = $this->input->post('txtOfficeContact');
        $params['reference'] = $this->input->post('txtReference');
        $params['str_photo'] = $this->input->post('hidImage');
        $params['created_date'] = date('Y-m-d H:i:s');
        $table_name = "tbl_hostel_requests";
        $id = $this->common_model->insert_data($table_name, $params);

        redirect(SITE_URL . 'sahyog_trust/hostel', 'refresh');
    }

    public function get_member_detail()
    {
        $mname = $this->input->post('cid');
        $family = $this->landmark_model->get_pfc_details($this->session->userdata['PFC_NO']);
        $address = $family->address1 . " " . $family->address2 . " " . $family->address3 . " " . $family->sub_city . " " . $family->city . " " . $family->state . " " . $family->pincode;

        $members = $this->landmark_model->get_family_members($this->session->userdata['PFC_NO']);
        foreach ($members as $member)
        {
            $name = $member->first_name . ' ' . $member->middle_name . ' ' . $member->family_surname;
            if ($name == $mname)
            {
                $member['address'] = $address;
                $data['status'] = true;
                $data['result'] = $member;
                echo json_encode($data);
            }
        }
    }

    public function loan()
    {
        $this->load->helper('loan_helper');
        $pfc_no = $this->session->userdata['PFC_NO'];
        $result = get_loan($pfc_no);


        if (empty($result->request))
        {

            $family_members = $this->landmark_model->get_family_members($pfc_no);
            //$family_members = $family_details['FamilyMembers'];
            $cnt = 0;
            foreach ($family_members as $member)
            {
                $members[$cnt]->name = $member->first_name . ' ' . $member->middle_name . ' ' . $member->family_surname;
                $members[$cnt]->age = get_age(convert_date_ymd($member->birthdate));
                $cnt++;
            }
            $data['family'] = $members;
            $data['categories'] = $this->front_model->get_categories(1);
            $data['module'] = 'frontend/sahyog_trust/add_sahyog_loan';
            $this->load->view('frontend/index', $data);
        }
        else
        {
            $data['result'] = $result->request;
            $data['module'] = 'frontend/sahyog_trust/loan_index';
            $this->load->view('frontend/index', $data);
        }
    }

    public function manage_loan()
    {
        $params->pfc_no = $this->session->userdata['PFC_NO'];
        $params->applicant_name = $this->input->post('txtApplicantName');
        $params->loan_amt = $this->input->post('txtAmount');
        $params->account_name = $this->input->post('txtAccountName');
        $params->account_no = $this->input->post('txtAccountNo');
        $params->bank = $this->input->post('txtBank');
        $params->branch_name = $this->input->post('txtBranchName');
        $params->ifsc_code = $this->input->post('txtCode');
        $params->is_from = FROM_WEB;
        $params->files = $_FILES;
        $this->load->helper('loan_helper');
        $result = add_loan($params);
        
        header('Location:' .SITE_URL . 'sahyog_trust/loan');
    }

    public function manage_education()
    {
        $params->pfc_no = $this->session->userdata['PFC_NO'];
        $params->applicant_name = $this->input->post('txtApplicantName');
        $params->category_id = $this->input->post('ddlCategory');
        $params->sub_category_id = $this->input->post('ddlSubCategory');
        $params->college_name = $this->input->post('txtCollegeName');
        $params->applicant_amt = $this->input->post('txtAmount');
        $params->account_name = $this->input->post('txtAccountName');
        $params->account_no = $this->input->post('txtAccountNo');
        $params->bank = $this->input->post('txtBank');
        $params->branch_name = $this->input->post('txtBranchName');
        $params->ifsc_code = $this->input->post('txtCode');
        $params->is_from = FROM_WEB;
        $params->files = $_FILES;
        $this->load->helper('education_helper');
        $result = add_education($params);
    }

}
