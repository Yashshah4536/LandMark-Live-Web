<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Group extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $data['module'] = 'groups/index';
        $data['module_title'] = "News Group Management";
        $data['page_title'] = CLIENT_NAME . " - News Group management";
        $data['current_page'] = "group";
        $this->load->view('index', $data);
    }

    public function lists()
    {
        $data = $this->landmark_model->group_list();
        $result['status'] = TRUE;
        $result['data'] = $data;
        $result['current_page'] = "group";
        echo json_encode($result);
    }

    public function edit()
    {
        $data['data'] = $this->landmark_model->group_details($this->input->post('id'));
        $data['current_page'] = "group";
        echo json_encode($data);
    }

    public function manage()
    {
        $id = $this->input->post('id');
        $params = array();

        $params['name'] = trim($this->input->post('txtName'));
        $params['text_color'] = trim($this->input->post('txtColor'));
        $table_name = "tbl_news_group";
        if (empty($id))
        {
            $params['created_date'] = date('Y-m-d H:i:s');
            $id = $this->common_model->insert_data($table_name, $params);

            // add permission to master level users. 
            $users = $this->landmark_model->get_social_users();
            foreach ($users as $user)
            {
                $days = array('Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday');
                for ($i = 0; $i < count($days); $i++)
                {
                    $params['week_day'] = $i;
                    $params['start_time'] = "00:00";
                    $params['end_time'] = "23:00";
                    $params['all_days'] = 1;
                    $params['user_id'] = $user->user_id;
                    $params['group_id'] = $id;
                    $table_name = "tbl_users_news_schedule";
                    $news_id = $this->common_model->insert_data($table_name, $params);
                }
            }

            $data['status'] = TRUE;
            $data['message'] = "New group added successfully";
        }
        else
        {
            $where = array('id' => $id);
            $update_id = $this->common_model->update_records($table_name, $params, $where);
            
          
            
            $data['status'] = TRUE;
            $data['message'] = "News group edited successfully";
        }
        echo json_encode($data);
    }

    public function delete()
    {
        $id = $this->input->post('id');
        $params = array('is_deleted' => 1);
        $where = array('id' => $id);
        $table_name = "tbl_news_group";
        $id = $this->common_model->update_records($table_name, $params, $where);
        $data['status'] = TRUE;
        $data['message'] = "News Group deleted successfully";
        echo json_encode($data);
    }

}
