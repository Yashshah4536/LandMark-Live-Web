<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Fe_news extends Front_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('Api_Model', 'api_model');
    }

    public function index()
    {
    }

    public function post_news_login()
    {
        $data['module'] = 'frontend/news/post_news_login';
        $data['current_page'] = "post_news";
        $this->load->view('frontend/index', $data);
    }

    public function post_news()
    {
        $data['module'] = 'frontend/news/post_news';
        $data['current_page'] = "post_news";
        $data['group_show'] = true;
        $data['groups'] = get_groups_post_news("1");
        $data['pfc_members'] = get_pfc_family_members($this->session->userdata['PFC_NO_MOD']);
        $data['types'] = get_types();
        $this->load->view('frontend/index', $data);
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

        $pfc_no = $this->session->userdata['PFC_NO_MOD'];
        $member_id = $this->input->post('member_id');

        $variables = get_template_variables($template_details->id);
        if (count($variables) > 0)
        {
            $variables = convert_variables($variables, $pfc_no, $member_id);
            $content = convert_message($template_details->content, $variables);
        }
        else
        {
            $content = $template_details->content;
        }

        $result['template'] = $template_details->content;
        $result['variables'] = $variables;
        $result['content'] = $content;
        $result['status'] = TRUE;

        echo json_encode($result);
    }

    public function send_request()
    {
        $id = $this->input->post('id');

        $group_id = $this->input->post('ddlGroup');

        $params = array();
        $params['pfc_no'] = $this->session->userdata['PFC_NO_MOD'];
        $params['group_id'] = $this->input->post('ddlGroup');
        $params['type_id'] = $this->input->post('ddlType');
        $params['template_id'] = $this->input->post('ddlTemplate');
        $params['content'] = convert_text_link($this->input->post('txtContent'));

        $params['created_date'] = date('Y-m-d H:i:s');

        if (isset($_FILES['fuUpload']['name'][0]))
        {
            $file_status = upload_image_news($_FILES['fuUpload'], 'uploads/news');
            if ($file_status)
            {
                $params['file_name'] = $file_status['image'];
            }
        }

        $table_name = "tbl_news_requests";
        $this->common_model->insert_data($table_name, $params);

        $to = "kkmshah@gmail.com";
        $from_name = "LandmarkLive";
        $from_mail = "info@landmarklive.in";
        $replyto = $from_mail;
        $uid = md5(uniqid(time()));
        $subject = " New news request in LandmarkLive";
        $nmessage = "Request to post the news";

        $header = "From: " . $from_name . " <" . $from_mail . ">\r\n";
        $header .= "Reply-To: " . $replyto . "\r\n";
        $header .= "MIME-Version: 1.0\r\n";
        $header .= "Content-Type: multipart/mixed; boundary=\"" . $uid . "\"\r\n\r\n";
                
        // $retval = mail($to, $subject, $nmessage, $header);

        $this->session->unset_userdata('PFC_NO_MOD');
        $this->session->unset_userdata('PFC_NO_APP');

        $data['status'] = TRUE;
        $data['message'] = "Request to post news added successfully.";

        echo json_encode($data);
    }
}
