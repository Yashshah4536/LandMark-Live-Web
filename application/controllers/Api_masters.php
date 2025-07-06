<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Api_masters extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Api_Model', 'api_model');
        $this->load->model('Common_Model', 'common_model');
    }

    public function profession_get()
    {
        $professions = $this->api_model->get_professions();

        $result['status'] = true;
        $result['message'] = "List of professions.";
        $result['data'] = $professions;
        echo json_encode($result);
    }

}
