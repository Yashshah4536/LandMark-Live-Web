<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class News_requests extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $data['module'] = 'news_requests/index';
        $data['module_title'] = "News Requests Management";
        $data['current_page'] = "news_requests";
        $data['page_title'] = CLIENT_NAME . " - News Requests management";
        $this->load->view('index', $data);
    }

    public function lists()
    {
        $status = $this->input->post('status');

        $data = $this->landmark_model->get_news_requests($status);
        foreach ($data as $list) 
        {
            if (!empty($list->content_src))
                $list->content_src = NEWS_URL . $list->content_src;
        }

        $result['data'] = $data;
        $result['status'] = TRUE;
        $result['current_page'] = "news_requests";

        echo json_encode($result);
    }

    public function view($id)
    {
        $data['data'] = $this->landmark_model->get_news_request($id);
        $data['groups'] = get_groups_post_news("1");
        $data['types'] = get_types();
        $data['current_page'] = "news_requests";
        $data['templates'] = $this->landmark_model->get_templates($data['data']->gid);
        $data['module'] = 'news_requests/view';
        $this->load->view('index', $data);
    }

    public function edit($id)
    {
        $data['data'] = $this->landmark_model->get_news_request($id);
        $data['groups'] = get_groups_post_news("1");
        $data['types'] = get_types();
        $data['group_show'] = false;
        $data['can_edit'] = true;
        $data['current_page'] = "news_requests";
        $data['templates'] = $this->landmark_model->get_templates($data['data']->gid);
        $data['module'] = 'news_requests/add';
        $this->load->view('index', $data);
    }

    public function delete()
    {
        $id = $this->input->post('id');
        
        $params = array('is_deleted' => 1);
        $where = array('id' => $id);
        
        $table_name = "tbl_news_requests";
        $id = $this->common_model->update_records($table_name, $params, $where);

        $data['status'] = TRUE;
        $data['message'] = "News request deleted successfully";
        echo json_encode($data);
    }

    public function approve()
    {
        $id = $this->input->post('id');

        $news_request = $this->landmark_model->get_news_request($id);
        $group_id = $news_request->gid;

        $user_id = $this->session->userdata['logged_in']['USER_ID'];

        $week_day = date('w');
        $current_time = date('H:i:s');
        $can_post = check_can_post_news($user_id, $group_id, $week_day, $current_time);

        $params = array();
        if (!empty($can_post))
        {
            $params = array();
            $params['user_id'] = $user_id;
            $params['group_id'] = $group_id;
            $params['type_id'] = $news_request->tid;
            $params['template_id'] = $news_request->tpid;            
            $params['send_date'] = get_news_send_date($user_id, $group_id);
            $params['content'] = $news_request->content;
            $params['file_name'] = $news_request->file_name;
            $params['created_date'] = date('Y-m-d H:i:s');
            $params['created_by'] = $user_id;

            $table_name = "tbl_news";
            $this->common_model->insert_data($table_name, $params);
        
            $params = array('status' => 1);
            $where = array('id' => $id);
            
            $table_name = "tbl_news_requests";
            $this->common_model->update_records($table_name, $params, $where);
                                
            $this->landmark_model->update_all_devices();
    
            $to = "kkmshah@gmail.com";
            $from_name = "LandmarkLive";
            $from_mail = "info@landmarklive.in";
            $replyto = $from_mail;
            $uid = md5(uniqid(time()));
            $subject = " new news posted in LandmarkLive";
            $nmessage = "someone just posted new news ";

            $header = "From: " . $from_name . " <" . $from_mail . ">\r\n";
            $header .= "Reply-To: " . $replyto . "\r\n";
            $header .= "MIME-Version: 1.0\r\n";
            $header .= "Content-Type: multipart/mixed; boundary=\"" . $uid . "\"\r\n\r\n";
                    
            //$retval = mail($to, $subject, $nmessage, $header);
                                
            $data['status'] = TRUE;
            $data['message'] = "News added successfully. Notification will be sent to all users max in 10-15mins";
        }
        else
        {
            $data['status'] = FALSE;
            $data['message'] = "You do not have permission to post / edit news currently.";
        }

        echo json_encode($data);
    }

    public function reject()
    {
        $id = $this->input->post('id');
        
        $params = array('status' => 2);
        $where = array('id' => $id);
        
        $table_name = "tbl_news_requests";
        $this->common_model->update_records($table_name, $params, $where);

        $data['status'] = TRUE;
        $data['message'] = "News request rejected successfully.";
        echo json_encode($data);
    }

    public function manage()
    {
        $id = $this->input->post('id');
        
        $params = array();

        if (isset($_FILES['fuUpload']['name'][0]))
        {
            $file_status = upload_image_news($_FILES['fuUpload'], 'uploads/news');
            if ($file_status)
            {
                $params['file_name'] = $file_status['image'];
            }
        }

        $params['group_id'] = $this->input->post('ddlGroup');
        $params['type_id'] = $this->input->post('ddlType');
        $params['template_id'] = $this->input->post('ddlTemplate');
        $params['content'] = $this->input->post('txtContent');
        $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];
        $params['updated_date'] = date('Y-m-d H:i:s');

        $table_name = "tbl_news_requests";

        $where = array('id' => $id);
        $this->common_model->update_records($table_name, $params, $where);

        $data['status'] = TRUE;
        $data['message'] = "News edited successfully";

        echo json_encode($data);
    }

    public function get_templates()
    {
        $result['templates'] = $this->landmark_model->get_templates($this->input->post("gid"));
        $result['status'] = TRUE;
        echo json_encode($result);
    }

    public function get_template_content()
    {
        $template_id = $this->input->post('tid');
        $template_details = $this->landmark_model->template_details($template_id);
        $result['content'] = $template_details->content;
        $result['status'] = TRUE;
        echo json_encode($result);
    }
}
