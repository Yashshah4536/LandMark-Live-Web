<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Api_donation extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Api_Model', 'api_model');
        $this->load->model('Common_Model', 'common_model');
    }

    public function add()
    {
        $json = $this->security->xss_clean($this->input->raw_input_stream);
        $data = json_decode($json);
        $params = array();
        $params['pfc_no'] = $data->pfc;
        $params['name'] = $data->member_name;
        $params['broadcast_name'] = $data->donor_name;
        $params['event_id'] = $data->event;
        $params['amount'] = $data->amount;
        $params['mobile'] = $data->phone;
        $params['email'] = $data->email;
        $params['address'] = $data->address;
        $params['city'] = $data->city;
        $params['state'] = $data->state;
        $params['country'] = $data->country;
        $params['pincode'] = $data->pincode;
        $params['created_date'] = date('Y-m-d H:i:s');
        $table_name = "tbl_donation";
        $id = $this->common_model->insert_data($table_name, $params);

        $result['status'] = true;
        $result['message'] = "New Donation successfully added";
        echo json_encode($result);
    }

}
