<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Template extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $data['module'] = 'templates/index';
        $data['module_title'] = "Templates List";
        $data["current_page"] = "template";
        $data['page_title'] = CLIENT_NAME . " -Templates List";
        $this->load->view('index', $data);
    }

    public function lists()
    {
        $data = $this->landmark_model->template_list();
        $result['status'] = TRUE;
        $result['data'] = $data;
        $result["current_page"] = "template";
        echo json_encode($result);
    }

    public function get_message_codes()
    {
        $message_codes = get_message_codes();

        $result['status'] = TRUE;
        $result['message_codes'] = $message_codes;

        echo json_encode($result);
    }

    public function add()
    {
        $data['module'] = 'templates/add';
        $data['groups'] = get_groups();
        $data["current_page"] = "template";
        $this->load->view('index', $data);
    }

    public function edit($id)
    {

        $data['data'] = $this->landmark_model->template_details($id);
        $data['groups'] = get_groups();
        $data['module'] = 'templates/add';
        $data["current_page"] = "template";
        $this->load->view('index', $data);
    }

    public function delete()
    {
        $id = $this->input->post('id');
        $params = array('is_deleted' => 1);
        $where = array('id' => $id);
        $table_name = "master_tbl_templates";
        $id = $this->common_model->update_records($table_name, $params, $where);
        $data['status'] = TRUE;
        $data['message'] = "Template deleted successfully";
        echo json_encode($data);
    }

    public function manage()
    {
        $id = $this->input->post('id');

        /*$str_variables = $this->input->post('variables');
        $str_codes = $this->input->post('codes');
        $str_length = $this->input->post('length');

        $variables = $codes = $length = array();

        if ($str_variables != '')
            $variables = explode(",", $str_variables);

        if ($str_codes != '')
            $codes = explode(",", $str_codes);

        if ($str_length != '')
            $length = explode(",", $str_length);*/

        $params = array();
        $params['group_id'] = $this->input->post('ddlGroup');
        $params['name'] = $this->input->post('txtName');
        $params['content'] = $this->input->post('txtContent');

        $table_name = "master_tbl_templates";

        if (empty($id))
        {
            $params['created_date'] = date('Y-m-d H:i:s');
            $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];

            $id = $this->common_model->insert_data($table_name, $params);

            /*for ($i=0; $i < count($variables); $i++) 
            { 
                $params = array();
                $params['template_id'] = $id;
                $params['variable'] = $variables[$i];
                $params['code'] = $codes[$i];
                $params['length'] = $length[$i];

                $table_name = "tbl_template_variables";
                $this->common_model->insert_data($table_name, $params);
            }*/

            $data['status'] = TRUE;
            $data['message'] = "New template added successfully";
        }
        else
        {
            $where = array('id' => $id);
            $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];
            $this->common_model->update_records($table_name, $params, $where);
            $data['status'] = TRUE;
            $data['message'] = "Template edited successfully";
        }
        echo json_encode($data);
    }

}
