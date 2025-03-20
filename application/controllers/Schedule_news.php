<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Schedule_news extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $data['module'] = 'schedule_news/index';
        $data['module_title'] = "Scheduled News list";
        $data['current_page'] = "schedule_news";
        $data['page_title'] = CLIENT_NAME . " - Schedule News management";
        $this->load->view('index', $data);
    }

    public function lists()
    {
        $data = $this->landmark_model->schedule_news_list();
        foreach ($data as $list) 
        {
            if (!empty($list->content_src))
                $list->content_src = NEWS_URL . $list->content_src;
        }

        $result['status'] = TRUE;
        $result['current_page'] = "schedule_news";
        $result['data'] = $data;
        echo json_encode($result);
    }

    public function view($id)
    {
        $data['data'] = $this->landmark_model->schedule_news_details($id);
        $data['groups'] = get_groups();
        $data['types'] = get_types();
        $data['current_page'] = "schedule_news";
        $data['templates'] = $this->landmark_model->get_templates($data['data']->gid);
        $data['module'] = 'schedule_news/view';
        $this->load->view('index', $data);
    }

    public function add()
    {
        $data['module'] = 'schedule_news/add';
        $data['module_title'] = "Scheduled News";
        $data['groups'] = get_groups();
        $data['current_page'] = "schedule_news";
        $data['types'] = get_types();
        $this->load->view('index', $data);
    }

    public function edit($id)
    {
        $data['data'] = $this->landmark_model->schedule_news_details($id);
        $data['groups'] = get_groups();
        $data['types'] = get_types();
        $data['current_page'] = "schedule_news";
        $data['templates'] = $this->landmark_model->get_templates($data['data']->gid);
        $data['module'] = 'schedule_news/add';
        $this->load->view('index', $data);
    }

    public function delete()
    {
        $id = $this->input->post('id');
        $params = array('is_deleted' => 1);
        $where = array('id' => $id);
        $table_name = "tbl_news_schedule";
        $id = $this->common_model->update_records($table_name, $params, $where);
        $data['status'] = TRUE;
        $data['message'] = "Schedule News deleted successfully";
        echo json_encode($data);
    }

    public function manage()
    {
        $user_id = $this->session->userdata['logged_in']['USER_ID'];
        $group_id = $this->input->post('ddlGroup');
        $scheduled_at = $this->input->post('txtScheduleAt');
        $id = $this->input->post('id');
        $week_day = date('w', strtotime($scheduled_at));
        $current_time = date('H:i:s', strtotime($scheduled_at));
        $can_post = check_can_post_news($user_id, $group_id, $week_day, $current_time);
        
        if (!empty($can_post))
        {
            $file_status = upload_image($_FILES['fuUpload'], 'uploads/news');

            $params = array();
            if (isset($_FILES['fuUpload']['name'][0]))
            {
                $file_status = upload_image_news($_FILES['fuUpload'], 'uploads/news');
                if ($file_status)
                {
                    $params['file_name'] = $file_status['image'];
                }
            }
            $params['user_id'] = $this->session->userdata['logged_in']['USER_ID'];
            $params['group_id'] = $this->input->post('ddlGroup');
            $params['type_id'] = $this->input->post('ddlType');
            $params['template_id'] = $this->input->post('ddlTemplate');
            $params['content'] = $this->input->post('txtContent');
            $params['scheduled_at'] = $this->input->post('txtScheduleAt');
            $table_name = "tbl_news_schedule";

            if (empty($id))
            {
                $params['created_date'] = date('Y-m-d H:i:s');
                $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];
                $id = $this->common_model->insert_data($table_name, $params);
                $data['status'] = TRUE;
                $data['message'] = "News added successfully";
            }
            else
            {
                $where = array('id' => $id);
                $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];
                $this->common_model->update_records($table_name, $params, $where);
                $data['status'] = TRUE;
                $data['message'] = "News edited successfully";
            }
        }
        else
        {
            $data['status'] = FALSE;
            $data['message'] = "You do not have permission to post / edit Schedule news currently.";
        }
        
        echo json_encode($data);
    }

    public function get_templates()
    {
        $result['templates'] = $this->landmark_model->get_templates($this->input->post("gid"));
        $result['status'] = TRUE;
        echo json_encode($result);
    }

}
