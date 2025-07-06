<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Api_sahyog extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Api_Model', 'api_model');
        $this->load->model('Cron_Model', 'cron_model');
        $this->load->model('Common_Model', 'common_model');
    }

    public function get_pfc_head_details()
    {
        $pfc_no = $this->input->post('pfc_no');

        $data = $this->api_model->get_pfc_details($pfc_no);

        $result['status'] = TRUE;
        $result['message'] = "Data successfully received";
        $result['data'] = $data;

        echo json_encode($result);
    }

    public function get_sahyog_pfc_members()
    {
        $pfc_no = $this->input->post('pfc_no');
        if ($pfc_no >= 10000)
        {
            $family_members = $this->api_model->get_non_pfc_members($pfc_no);
        }
        else
        {
            $family_members = $this->api_model->get_family_members($pfc_no);
        }

        $cnt = 0;
        foreach ($family_members as $family_member)
        {
            if ($pfc_no < 10000)
            {
                $family_members[$cnt]->name = $family_member->first_name . ' ' . $family_member->middle_name . ' ' . $family_member->family_surname;
            }

            if ($family_member->file_name != NULL || $family_member->file_name != "")
            {
                $family_members[$cnt]->file_name = USER_FILES_URL . $family_member->file_name;
            }

            $family_members[$cnt]->vs_show = 0;
            $family_members[$cnt]->vp_show = 1;
            $family_members[$cnt]->tb_show = 1;

            if ($family_member->age < 3)
                $family_members[$cnt]->tb_show = 0;

            if ($family_member->age > 65)
                $family_members[$cnt]->vs_show = 1;

            $cnt++;
        }

        $result['data'] = $family_members;
        $result['status'] = TRUE;
        $result['message'] = "Data successfully received";

        echo json_encode($result);
    }

    public function get_renew_details()
    {
        $this->load->helper('sahyog_helper');

        $details = get_sahyog_renew_details();

        $result['status'] = TRUE;
        $result['data'] = $details;        

        echo json_encode($result);
    }

    public function sahyog_add()
    {
        $this->load->helper('sahyog_helper');

        $json = $this->security->xss_clean($this->input->raw_input_stream);
        $data = json_decode($json);

        $result = add_sahyog_request($data);
        
        echo json_encode($result);
    }

    public function sahyog_close()
    {
        $this->load->helper('sahyog_helper');

        $request_id = $this->input->post('request_id');
        $requested_by = $this->input->post('requested_by');

        $result = close_sahyog_request($request_id, $requested_by);
        
        echo json_encode($result);
    }

    public function sahyog_get()
    {
        $this->load->helper('sahyog_helper');

        $pfc_no = $this->input->post('pfc_no');
        $result = get_sahyog_requests($pfc_no);

        echo json_encode($result);
    }

    public function sahyog_get_bank()
    {
        $request_id = $this->input->post('request_id');

        $bank_details = $this->api_model->get_sahyog_request_bank_details($request_id);
        $bank_details->cheque_file_name = SITE_URL . $bank_details->cheque_file_name;

        $result['status'] = true;
        $result['data'] = $bank_details;
        $result['message'] = "Data successfully received.";

        echo json_encode($result);
    }

    public function sahyog_get_bank_pfc()
    {
        $request_id = $this->input->post('pfc_no');

        $bank_details = $this->api_model->get_sahyog_pfc_bank_details($request_id);
        if (!empty($bank_details))
            $bank_details->cheque_file_name = SITE_URL . $bank_details->cheque_file_name;

        $result['status'] = true;
        $result['data'] = $bank_details;
        $result['message'] = "Data successfully received.";

        echo json_encode($result);
    }
}
