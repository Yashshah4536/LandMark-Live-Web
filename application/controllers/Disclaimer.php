<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Disclaimer extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $data['module'] = 'disclaimer/index';
        $data['module_title'] = "Disclaimer Management";
        $data['current_page'] = "disclaimer";
        $data['page_title'] = CLIENT_NAME . " - Disclaimer management";
        $this->load->view('index', $data);
    }

    public function lists()
    {
        $data = $this->listing_model->disclaimer_list();
        $result['status'] = TRUE;
        $result['data'] = $data;
        $result['current_page'] = "disclaimer";
        echo json_encode($result);
    }

    public function view($id)
    {
        $data['data'] = $this->listing_model->disclaimer_details($id);
        $data['current_page'] = "disclaimer";
        $data['module'] = 'disclaimer/view';
        $this->load->view('index', $data);
    }

    public function add()
    {
        $data['module'] = 'disclaimer/add';
        $data['current_page'] = "disclaimer";
        $this->load->view('index', $data);
    }

    public function edit($id)
    {
        $data['data'] = $this->listing_model->disclaimer_details($id);
        $data['can_edit'] = true;
        $data['current_page'] = "disclaimer";
        $data['module'] = 'disclaimer/add';
        $this->load->view('index', $data);
    }

    public function delete()
    {
        $id = $this->input->post('id');
        $params = array('is_deleted' => 1);
        $where = array('id' => $id);
        $table_name = "tbl_disclaimer";
        $id = $this->common_model->update_records($table_name, $params, $where);
        $data['status'] = TRUE;
        $data['message'] = "Disclaimer deleted successfully";
        echo json_encode($data);
    }

    public function manage()
    {
        $id = $this->input->post('id');
        $params = array();

        $params['user_id'] = $this->session->userdata['logged_in']['USER_ID'];
        $params['module'] = $this->input->post('ddlGroup');
        $params['disclaimer_text'] = convert_text_link($this->input->post('txtContent'));
        $table_name = "tbl_disclaimer";

        if (empty($id))
        {
            $params['created_date'] = date('Y-m-d H:i:s');
            $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];
            $id = $this->common_model->insert_data($table_name, $params);
            $data['status'] = TRUE;
            $data['message'] = "Disclaimer added successfully";
        }
        else
        {
            $where = array('id' => $id);
            $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];
            $this->common_model->update_records($table_name, $params, $where);
            $data['status'] = TRUE;
            $data['message'] = "Disclaimer edited successfully";
        }

        echo json_encode($data);
    }

}
