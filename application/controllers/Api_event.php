<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Api_event extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Api_Model', 'api_model');
        $this->load->model('Common_Model', 'common_model');
    }

    public function get()
    {
        $events = $this->api_model->get_events();
        $result['status'] = true;
        $result['message'] = "List of all events.";
        $result['data'] = $events;
        echo json_encode($result);
    }

}
