<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Api_category extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Api_Model', 'api_model');
        $this->load->model('Common_Model', 'common_model');
    }

    public function get()
    {
        $module = $this->input->post('module');
        $categories = $this->api_model->get_categories($module);
        $childs = array();

        foreach ($categories as $item)
        {
            $childs[$item->parent_id][] = $item;
        }

        foreach ($categories as $item)
        {
            if (isset($childs[$item->id]))
            {
                $item->sub = $childs[$item->id];
            }
        }
        $result['status'] = true;
        $result['message'] = "List of categories & their sub categories.";
        $result['data'] = $childs[0];
        echo json_encode($result);
    }

}
