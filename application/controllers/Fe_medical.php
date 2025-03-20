<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Fe_medical extends Front_Controller
{

    public function __construct()
    {
        parent::__construct();

        $this->load->model('Api_Model', 'api_model');
    }

    public function index()
    {
        $data['module'] = 'frontend/medical/index';
        $this->load->view('frontend/index', $data);
    }

    public function medical_lists()
    {
        $this->load->helper('medical_helper');
        $pfc_no = $this->session->userdata['PFC_NO'];
        $requests = $this->api_model->get_medical_requests($pfc_no);
        if (!empty($requests))
        {
            $result['status'] = true;
            $result['message'] = "Data successfully received";

            // get medical image files
            $cnt = 0;
            foreach ($requests as $request)
            {
                $data[$cnt] = $request;
                $medical_files = $this->api_model->get_medical_files($request->id);
                $cnt_prescription = $cnt_discharge = $cnt_bill = $cnt_policy = 0;
                foreach ($medical_files as $medical_file)
                {
                    if ($medical_file->file_type == "0")
                    {
                        $data[$cnt]->prescription_files[$cnt_prescription]->file_name = MEDICAL_FILES_URL . $medical_file->file_name;
                        $data[$cnt]->prescription_files[$cnt_prescription++]->file_id = MEDICAL_FILES_URL . $medical_file->id;
                    }
                    if ($medical_file->file_type == "1")
                    {
                        $data[$cnt]->discharge_files[$cnt_discharge]->file_name = MEDICAL_FILES_URL . $medical_file->file_name;
                        $data[$cnt]->discharge_files[$cnt_discharge++]->file_id = MEDICAL_FILES_URL . $medical_file->id;
                    }
                    if ($medical_file->file_type == "2")
                    {
                        $data[$cnt]->bill_files[$cnt_bill]->file_name = MEDICAL_FILES_URL . $medical_file->file_name;
                        $data[$cnt]->bill_files[$cnt_bill++]->file_id = MEDICAL_FILES_URL . $medical_file->id;
                    }
                    if ($medical_file->file_type == "3")
                    {
                        $data[$cnt]->policy_files[$cnt_policy]->file_name = MEDICAL_FILES_URL . $medical_file->file_name;
                        $data[$cnt]->policy_files[$cnt_policy++]->file_id = MEDICAL_FILES_URL . $medical_file->id;
                    }
                }
                $data[$cnt]->check_file_name = MEDICAL_CHECK_URL . $request->check_file_name;
                $cnt++;
            }
            $result['data'] = $data;
        }
        else
        {
            $result['status'] = false;
            $result['message'] = "Looks like there is no medical request yet. ";
            $result['data'] = $request;
        }

        $result['module'] = 'frontend/medical/index';
        $this->load->view('frontend/index', $result);
    }

}
