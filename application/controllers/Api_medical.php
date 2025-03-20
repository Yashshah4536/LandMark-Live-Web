<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Api_medical extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Api_Model', 'api_model');
        $this->load->model('Common_Model', 'common_model');
    }

    public function add_request()
    {
        $this->load->helper('medical_helper');
        $created_date = date('Y-m-d H:i:s');
        $pfc_no = $this->input->post('pfc_no');
        $this->load->helper('pfc_helper');
        //add_registered_pfc($pfc_no);

        $params->pfc_no = $pfc_no;
        $params->member_name = $this->input->post('member_name');
        $params->expense_type = $this->input->post('expense_type');
        $params->applicant_no = $this->input->post('applicant_no');
        $params->have_mediclaim = $this->input->post('have_mediclaim');
        $params->medical_amt = $this->input->post('medical_amt');
        $params->hospital_name = $this->input->post('hospital_name');
        $params->insurance_company = $this->input->post('insurance_company');
        $params->account_name = $this->input->post('account_name');
        $params->bank_name = $this->input->post('bank_name');
        $params->account_no = $this->input->post('account_no');
        $params->branch_name = $this->input->post('branch_name');
        $params->ifsc_code = $this->input->post('ifsc_code');
        $params->is_add = $this->input->post('is_add');
        $params->request_id = $this->input->post('request_id');
        $params->total_amount = $this->input->post('total_amount');
        $params->gst_amount = $this->input->post('gst_amount');
        $params->gross_total = $this->input->post('gross_total');
        $params->created_date = $created_date;
        $params->bank_files = $_FILES['bank_files'];
        $params->prescription_files = $_FILES['prescription_files'];
        $params->discharge_files = $_FILES['discharge_files'];
        $params->bill_files = $_FILES['bill_files'];
        $params->policy_files = $_FILES['policy_files'];

        $policy_date = $this->input->post('policy_date');
        if (!empty($policy_date))
            $params->policy_date = convert_date_ymd($policy_date);

        $params->bill_file_id = $this->input->post('bill_file_id');
        $params->bill_medical_amt = $this->input->post('bill_medical_amt');

        $params->member_data_id = $this->input->post('member_data_id');
        $params->member_data_amt = $this->input->post('member_data_amt');

        $result = add_request($params);

        echo $result;
    }

    public function get_requests()
    {
        $this->load->helper('medical_helper');
        $pfc_no = $this->input->post('pfc_no');
        $result = get_requests($pfc_no);
        echo $result;
    }

    public function add_insurance_request()
    {
        $this->load->helper('medical_helper');
        $result = add_insurance_request();
        echo $result;
    }

    public function delete_requests()
    {
        $this->load->helper('medical_helper');
        $request_id = $this->input->post('request_id');

        $result = delete_requests($request_id);
        echo $result;
    }

    public function medical_delete_files()
    {
        $this->load->helper('medical_helper');
        $file_id = $this->input->post('file_id');

        $result = delete_files($file_id);
        echo $result;
    }

    public function check_request_exists()
    {
        $this->load->helper('medical_helper');

        $params->pfc_no = $this->input->post('pfc_no');
        $params->member_name = $this->input->post('member_name');
        $params->expense_type = $this->input->post('expense_type');

        $result = check_request_exists($params);
        echo $result;
    }
}
