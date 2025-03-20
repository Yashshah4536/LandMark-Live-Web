<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Permission extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
    	$data['module'] = 'permissions/index';
        $data['module_title'] = "Page Management";
        $data['page_title'] = CLIENT_NAME . " - Page management";
        $data['parents'] = get_parent_pages();
        $this->load->view('index', $data);
    }
    public function lists()
    {
        $data = $this->landmark_model->permission_list();
        $result['status'] = TRUE;
        $result['data'] = $data;
        echo json_encode($result);
    }

    public function edit()
    {
        $data['data'] = $this->landmark_model->permission_details($this->input->post('id'));
        echo json_encode($data);
    }

    public function manage()
    {
        $id = $this->input->post('id');
        $params = array();

        $params['name'] = $this->input->post('txtName');
        $params['is_parent'] = $this->input->post('chkParent');
        $params['parent_id'] = $this->input->post('ddlParent');
        
        $table_name = "master_tbl_pages";
        if (empty($id))
        {
            $params['created_date'] = date('Y-m-d H:i:s');
            $id = $this->common_model->insert_data($table_name, $params);
            $data['status'] = TRUE;
            $data['message'] = "New Permission added successfully";
        }
        else
        {
            $where = array('id' => $id);
            $id = $this->common_model->update_records($table_name, $params, $where);
            $data['status'] = TRUE;
            $data['message'] = "Permission edited successfully";
        }
        echo json_encode($data);
    }
}