<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Api_unity extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Api_Model', 'api_model');

        $this->load->model('Cron_Model', 'cron_model');
        $this->load->model('Common_Model', 'common_model');
    }

    public function get_search_results()
    {
        $pfc_no = $this->input->post('pfc_no');
        $first_name = $this->input->post('first_name');
        $middle_name = $this->input->post('middle_name');
        $family_surname = $this->input->post('family_surname');
        $vatani = $this->input->post('vatani');
        $country = $this->input->post('country');
        $city = $this->input->post('city');

        $data = $this->api_model->get_search_result($pfc_no, $first_name, $middle_name, $family_surname, $vatani, $country, $city);

        $cnt = 0;
        foreach ($data as $detail)
        {
            if ($detail->file_name != '')
            {
                $data[$cnt]->file_name = USER_FILES_URL . $detail->file_name;
            }
            $cnt++;
        }

        $result['data'] = $data;
        $result['status'] = TRUE;
        $result['message'] = "Data successfully received";

        echo json_encode($result);
    }

    public function get_pfc_details()
    {
        $pfc_no = $this->input->post('pfc_no');

        $data = $this->api_model->get_pfc_details($pfc_no);
        $data->landline_numbers = $this->api_model->get_landline_numbers($pfc_no);
        $data->mobile_numbers = $this->api_model->get_mobile_numbers($pfc_no);
        $data->emails = $this->api_model->get_emails($pfc_no);
        $data->family_members = $this->api_model->get_family_members($pfc_no);

        if ($data->file_name != NULL || $data->file_name != "")
        {
            $data->file_name = USER_FILES_URL . $data->file_name;
        }

        $cnt = 0;
        foreach ($data->family_members as $family_member)
        {
            if ($family_member->file_name != NULL || $family_member->file_name != "")
            {
                $data->family_members[$cnt]->file_name = USER_FILES_URL . $family_member->file_name;
            }
            $cnt++;
        }

        $result['data'] = $data;
        $result['status'] = TRUE;
        $result['message'] = "Data successfully received";

        echo json_encode($result);
    }
}
