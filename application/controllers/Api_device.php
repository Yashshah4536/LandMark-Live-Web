<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Api_device extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Api_Model', 'api_model');
        $this->load->model('Common_Model', 'common_model');
    }

    public function add()
    {
        $pfc_no = $this->input->post('pfc_no');
        $device_id = $this->input->post('device_id');
        $device_type = $this->input->post('device_type');

        $is_exists = $this->api_model->device_exists($device_id);

        if (count($is_exists) > 0)
        {
            $result['status'] = false;
            $result['message'] = "Device Already Exists to system";
        }
        else
        {
            $params['pfc_no'] = $pfc_no;
            $params['device_id'] = $device_id;
            $params['device_type'] = $device_type;
            $table_name = "tbl_devices";
            $id = $this->common_model->insert_data($table_name, $params);

            $result['status'] = true;
            $result['message'] = "Your Device ID successfully added to system.";
        }
        echo json_encode($result);
    }

}
