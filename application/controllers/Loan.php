<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Loan extends CI_Controller
{

    public function __construct()
    {
        $this->load->model('Api_Model', 'api_model');
        $this->load->model('Common_Model', 'common_model');
    }

    public function add_loan($params)
    {
        print_r($params);
    }

}
