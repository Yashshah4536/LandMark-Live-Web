<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Fe_sahyog extends Front_Controller
{

    public function __construct()
    {
        parent::__construct();

        $this->load->model('Api_Model', 'api_model');
    }

    public function index()
    {
        $pfc_no = $this->session->userdata['PFC_NO'];

        $data['module'] = 'frontend/sahyog/add_request';
        $data['members'] = $this->api_model->get_family_members($pfc_no);
        $this->load->view('frontend/index', $data);
    }

    public function education()
    {
        $data['module'] = 'frontend/sahyog/add_education';
        $this->load->view('frontend/index', $data);
    }

    public function hostel()
    {
        $this->load->helper('member_helper');
        $pfc_no = $this->session->userdata['PFC_NO'];
        $data['member_details'] = get_member_listing($pfc_no);
        $data['module'] = 'frontend/sahyog/add_hostel';
        $this->load->view('frontend/index', $data);
    }

    public function add_hostel()
    {
        $pfc_no = $this->session->userdata['PFC_NO'];
        $member_id = $this->input->post('member_id');
        $this->load->helper('pfc_helper');
        //add_registered_pfc($pfc_no);

        $params = array();
        $params['pfc_no'] = $pfc_no;
        $params['name'] = $member_id;
        $params['office_name'] = $this->input->post('office_name');
        $params['office_address'] = $this->input->post('office_address');
        $params['office_no'] = $this->input->post('office_no');
        $params['reference'] = $this->input->post('reference');
        $params['status'] = 0;
        $params['created_date'] = date('Y-m-d H:i:s');
        $table_name = "tbl_hostel_requests";


        if ($member_id > 0)
        {
            $requestDB = $this->api_model->get_hostel_new($member_id);
            if (count($requestDB) != 0)
            {
                $result['status'] = false;
                $result['message'] = "Looks like, hostel request for speicified member name is already present.";
            }
            else
            {
                $id = $this->common_model->insert_data($table_name, $params);
                $result['status'] = true;
                $result['message'] = "Your hostel request successfully added to system.";
            }
        }
        else
        {
            $result['status'] = false;
            $result['message'] = "Sorry, one or more required values are incomplete.";
        }

        echo json_encode($result);
    }

    public function hostel_lists()
    {
        $pfc_no = $this->session->userdata['PFC_NO'];
        $request = $this->api_model->get_hostel($pfc_no);
        if (!empty($request))
        {
            $result['status'] = true;
            $result['message'] = "Data successfully received";
            $result['data'] = $request;
        }
        else
        {
            $result['status'] = false;
            $result['message'] = "Looks like there is no hostel request yet. ";
            $result['data'] = $request;
        }
        $data['requests'] = $request;
        $data['result'] = $result;
        $data['module'] = 'frontend/sahyog/lists_hostel';

        $this->load->view('frontend/index', $data);
    }

    public function loan()
    {
        $this->load->helper('member_helper');
        $pfc_no = $this->session->userdata['PFC_NO'];
        $data['member_details'] = get_member_listing($pfc_no);
        $data['module'] = 'frontend/sahyog/add_loan';
        $this->load->view('frontend/index', $data);
    }

    public function add_loan()
    {
        $pfc_no = $this->session->userdata['PFC_NO'];
        $this->load->helper('loan_helper');
        $this->load->helper('pfc_helper');

        $this->load->model('Cron_Model', 'cron_model');
        //add_registered_pfc($pfc_no);


        $params->pfc_no = $pfc_no;
        $params->member_id = $this->input->post('ddlMemberName');
        $params->applicant_name = $this->input->post('applicant_name');
        $params->loan_amt = $this->input->post('loan_amt');
        $params->bank = $this->input->post('bank');
        $params->account_name = $this->input->post('account_name');
        $params->account_no = $this->input->post('account_no');
        $params->branch_name = $this->input->post('branch_name');
        $params->ifsc_code = $this->input->post('ifsc_code');
        $params->extension = $this->input->post('extension');
        $params->checkString = $this->input->post('checkString');
        $params->created_by = 0;
        $params->is_from = FROM_WEB;
        $params->files = $_FILES;
        $result = add_loan($params);

        $result['status'] = true;
        $result['message'] = "Data successfully received";

        echo json_encode($result);
    }

    public function loan_lists()
    {
        $pfc_no = $this->session->userdata['PFC_NO'];

        $this->load->helper('loan_helper');
        $result = get_loan($pfc_no);
        $data['result'] = $result;
        $data['module'] = 'frontend/sahyog/lists_loan';

        $this->load->view('frontend/index', $data);
    }

    public function request_lists()
    {
        $pfc_no = $this->session->userdata['PFC_NO'];

        $this->load->helper('sahyog_helper');
        $result = get_sahyog_requests($pfc_no);

        $data['result'] = $result;
        $data['module'] = 'frontend/sahyog/lists_request';

        $this->load->view('frontend/index', $data);
    }

}
