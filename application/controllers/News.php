<?php

defined('BASEPATH') OR exit('No direct script access allowed');


require_once APPPATH . '/libraries/class/firebase.php';
require_once APPPATH . '/libraries/class/push.php';

class News extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $data['groups'] = get_groups();
        $data['module'] = 'news/index';
        $data['module_title'] = "News Management";
        $data['current_page'] = "news";
        $data['page_title'] = CLIENT_NAME . " - News management";
        $this->load->view('index', $data);
    }

    public function lists()
    {
        $group_id = $this->input->post('group_id');
        $start_date = $this->input->post('start_date');
        $end_date = $this->input->post('end_date');

        if ($start_date != "")
            $start_date = convert_date_ymd($start_date);

        if ($end_date != "")
            $end_date = convert_date_ymd($end_date);

        if (!empty($this->input->post('length')))
        {
            $limit = $this->input->post('length');
        }
        else
        {
            $limit = 10;
        }

        if (!empty($this->input->post('start')))
        {
            $start = $this->input->post('start');
        }
        else
        {
            $start = 0;
        }

        $order = $this->input->post('order')[0]['column'];
        $dir = $this->input->post('order')[0]['dir'];

        if ($order == 2)
            $order_column = 'u.name';
        else if ($order == 3)
            $order_column = 'g.name';
        else if ($order == 4)
            $order_column = 'n.content';
        else if ($order == 5)
            $order_column = 't.name';
        else if ($order == 6)
            $order_column = 'n.id';
        else if ($order == 7)
            $order_column = 'n.created_by';
        else
            $order_column = 'n.id';

        $search = $this->input->post('search')['value'];

        $totalData = $this->landmark_model->allnews_count($group_id, $start_date, $end_date);
        $totalFiltered = $totalData;

        $data = $this->landmark_model->get_news($limit, $start, $order_column, $dir, $search, "", $group_id, $start_date, $end_date);
        foreach ($data as $list) 
        {
            if (!empty($list->content_src))
                $list->content_src = NEWS_URL . $list->content_src;
        }
        //$totalFiltered = $this->landmark_model->get_news_count($search);
        //$data = $this->landmark_model->news_list();
        $result['data'] = $data;
        $result['draw'] = intval($this->input->get('draw'));
        $result['recordsTotal'] = $totalFiltered;
        $result['recordsFiltered'] = $totalFiltered;
        $result['status'] = TRUE;
        $result['current_page'] = "news";
        //$result['data'] = $data;
        echo json_encode($result);
    }

    public function export_news_file()
    {
        $group_id = $this->input->get('group_id');
        $start_date = $this->input->get('start_date');
        $end_date = $this->input->get('end_date');

        if ($start_date != "")
            $start_date = convert_date_ymd($start_date);

        if ($end_date != "")
            $end_date = convert_date_ymd($end_date);

        $data = $this->landmark_model->get_news(0, 0, "", "", "", "", $group_id, $start_date, $end_date);
        export_news('News_' . date('Y_m_d_H_i_s') . '.xls', 'News', $data);
    }

    public function view($id)
    {
        $data['data'] = $this->landmark_model->news_details($id);
        $data['groups'] = get_groups();
        $data['types'] = get_types();
        $data['current_page'] = "news";
        $data['templates'] = $this->landmark_model->get_templates($data['data']->gid);
        $data['module'] = 'news/view';
        $this->load->view('index', $data);
    }

    public function add()
    {
        $data['module'] = 'news/add';
        $data['groups'] = get_groups();
        $data['current_page'] = "news";
        $data['group_show'] = true;
        $data['types'] = get_types();
        $data['pfc_nos'] = get_all_pfc();
        $data['family_groups'] = $this->landmark_model->get_groups();
        $this->load->view('index', $data);
    }

    public function get_pfc_members()
    {
        $pfc_no = $this->input->post('pfc_no');
        $pfc_members = get_pfc_family_members($pfc_no);

        $result['status'] = TRUE;
        $result['pfc_members'] = $pfc_members;

        echo json_encode($result);
    }

    public function edit($id)
    {

        $data['data'] = $this->landmark_model->news_details($id);
        $data['groups'] = get_groups();
        $data['types'] = get_types();
        $data['family_groups'] = $this->landmark_model->get_groups();
        $data['group_show'] = false;
        $data['can_edit'] = true;
        $data['current_page'] = "news";
        $data['templates'] = $this->landmark_model->get_templates($data['data']->gid);
        $data['module'] = 'news/add';
        $this->load->view('index', $data);
    }

    public function delete()
    {
        $id = $this->input->post('id');
        $params = array('is_deleted' => 1);
        $where = array('id' => $id);
        $table_name = "tbl_news";
        $id = $this->common_model->update_records($table_name, $params, $where);
        $data['status'] = TRUE;
        $data['message'] = "News deleted successfully";
        echo json_encode($data);
    }

    public function get_group_names()
    {
        $group_type = $this->input->post('group_type');
        if ($group_type == 1)
            $group_names = $this->landmark_model->get_groups();
        else if($group_type == 2)
            $group_names = $this->landmark_model->get_pfc_groups();

        $result['group_names'] = $group_names;
        $result['status'] = TRUE;

        echo json_encode($result);
    }

    public function manage()
    {
        $id = $this->input->post('id');

        $user_id = $this->session->userdata['logged_in']['USER_ID'];
        $group_id = $this->input->post('ddlGroup');
        $week_day = date('w');
        $current_time = date('H:i:s');
        $can_post = check_can_post_news($user_id, $group_id, $week_day, $current_time);

        $params = array();
        if (!empty($can_post))
        {
            if (isset($_FILES['fuUpload']['name'][0]))
            {
                $file_status = upload_image_news($_FILES['fuUpload'], 'uploads/news');
                if ($file_status)
                {
                    $params['file_name'] = $file_status['image'];
                }
                
                // Store the path of source file 
                $source = 'uploads/news' . $file_status['image'];
                // Store the path of destination file 
                $destination = 'apis/uploads/news' . $file_status['image'];
                copy($source, $destination);
            }

            $params['user_id'] = $this->session->userdata['logged_in']['USER_ID'];
            $params['group_id'] = $this->input->post('ddlGroup');
            $params['type_id'] = $this->input->post('ddlType');
            $params['template_id'] = $this->input->post('ddlTemplate');
            
            $params['send_date'] = get_news_send_date($this->session->userdata['logged_in']['USER_ID'], $this->input->post('ddlGroup'));

            $table_name = "tbl_news";

            if (empty($id))
            {
				$params['content'] = convert_text_link($this->input->post('txtContent'));
                $params['created_date'] = date('Y-m-d H:i:s');
                $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];

                $id = $this->common_model->insert_data($table_name, $params);
								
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
        
        		// $retval = mail($to, $subject, $nmessage, $header);
								
                $data['status'] = TRUE;
                $data['message'] = "News added successfully. Notification will be sent to all users max in 10-15mins";

                if ($this->input->post('is_whatsapp') == 'true')
                    $this->manage_whatsapp($id, $params['content'], $params['file_name']);
            }
            else
            {
				$params['content'] = $this->input->post('txtContent');
                $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];
                $params['updated_date'] = date('Y-m-d H:i:s');

                $where = array('id' => $id);

                $this->common_model->update_records($table_name, $params, $where);

                $data['status'] = TRUE;
                $data['message'] = "News edited successfully";
            }
        }
        else
        {
            $data['status'] = FALSE;
            $data['message'] = "You do not have permission to post / edit news currently.";
        }

        echo json_encode($data);
    }

    public function convert_message($message)
    {
        $message = strip_tags($message);
        $message = str_replace("&nbsp;", ' ', $message);
        $message = str_replace("&amp;", '&', $message);

        return $message;
    }

    public function manage_whatsapp($news_id, $message, $file_name)
    {
        $message = $this->convert_message($message);

        $mobile_type = $this->input->post('ddlMobileType');
        $group_type = $this->input->post('ddlGroupType');
        $group_names = $this->input->post('ddlGroupNames');

        $arr_mobile_numbers = array();
        if (count($group_names) > 0)
        {
            if ($group_type == 1)
            {
                foreach ($group_names as $family_group)
                {
                    $group_pfc_nos = get_pfc_nos($family_group);
                    foreach ($group_pfc_nos as $group_pfc_no) 
                    {
                        $pfc_no = $group_pfc_no->pfc_no;
                        $head_mobile_numbers = $group_pfc_no->head_mobile_nos;
                        $family_mobile_numbers = $group_pfc_no->family_mobile_nos;

                        if ($mobile_type == 0)
                        {
                            $arr_mobile_numbers = array_merge($arr_mobile_numbers, explode(",", $head_mobile_numbers));
                            $arr_mobile_numbers = array_merge($arr_mobile_numbers, explode(",", $head_mobile_numbers));
                        }
                        else if ($mobile_type == 1)
                        {
                            $arr_mobile_numbers = array_merge($arr_mobile_numbers, explode(",", $head_mobile_numbers));
                        }
                        else if ($mobile_type == 2)
                        {
                            $arr_mobile_numbers = array_merge($arr_mobile_numbers, explode(",", $head_mobile_numbers));
                        }
                    }
                }
            }
            else if ($group_type == 2)
            {
                foreach ($group_names as $group_id)
                {
                    $pfc_numbers = explode(",", $this->landmark_model->get_pfc_group($group_id)->pfc_numbers);
                    foreach ($pfc_numbers as $pfc_no) 
                    {
                        if ($mobile_type == 0)
                        {
                            $mobile_numbers = get_whatsapp_mobile_numbers($pfc_no);
                            foreach ($mobile_numbers as $mobile_number) 
                            {
                                $mobile_no = $mobile_number->mobile_no;
                                $mobile_no = str_replace('+', '', $mobile_no);
                                $mobile_no = (strlen($mobile_no) == 10) ? "91" . $mobile_no : $mobile_no;

                                array_push($arr_mobile_numbers, $mobile_no);
                            }

                            $mobile_numbers = get_family_members_whatsapp_mobile_numbers($pfc_no);
                            foreach ($mobile_numbers as $mobile_number) 
                            {
                                $mobile_no = $mobile_number->mobile_no;
                                $mobile_no = str_replace('+', '', $mobile_no);
                                $mobile_no = (strlen($mobile_no) == 10) ? "91" . $mobile_no : $mobile_no;

                                array_push($arr_mobile_numbers, $mobile_no);
                            }
                        }
                        else if ($mobile_type == 1)
                        {
                            $mobile_numbers = get_whatsapp_mobile_numbers($pfc_no);
                            foreach ($mobile_numbers as $mobile_number) 
                            {
                                $mobile_no = $mobile_number->mobile_no;
                                $mobile_no = str_replace('+', '', $mobile_no);
                                $mobile_no = (strlen($mobile_no) == 10) ? "91" . $mobile_no : $mobile_no;

                                array_push($arr_mobile_numbers, $mobile_no);
                            }
                        }
                        else if ($mobile_type == 2)
                        {
                            $mobile_numbers = get_family_members_whatsapp_mobile_numbers($pfc_no);
                            foreach ($mobile_numbers as $mobile_number) 
                            {
                                $mobile_no = $mobile_number->mobile_no;
                                $mobile_no = str_replace('+', '', $mobile_no);
                                $mobile_no = (strlen($mobile_no) == 10) ? "91" . $mobile_no : $mobile_no;

                                array_push($arr_mobile_numbers, $mobile_no);
                            }
                        }
                    }
                }

            }
        }
        else
        {
            if ($mobile_type == 0)
            {
                $mobile_numbers = get_whatsapp_mobile_numbers();
                foreach ($mobile_numbers as $mobile_number) 
                {
                    $mobile_no = $mobile_number->mobile_no;
                    $mobile_no = str_replace('+', '', $mobile_no);
                    $mobile_no = (strlen($mobile_no) == 10) ? "91" . $mobile_no : $mobile_no;

                    array_push($arr_mobile_numbers, $mobile_no);
                }

                $mobile_numbers = get_family_members_whatsapp_mobile_numbers();
                foreach ($mobile_numbers as $mobile_number) 
                {
                    $mobile_no = $mobile_number->mobile_no;
                    $mobile_no = str_replace('+', '', $mobile_no);
                    $mobile_no = (strlen($mobile_no) == 10) ? "91" . $mobile_no : $mobile_no;

                    array_push($arr_mobile_numbers, $mobile_no);
                }
            }
            else if ($mobile_type == 1)
            {
                $mobile_numbers = get_whatsapp_mobile_numbers();
                foreach ($mobile_numbers as $mobile_number) 
                {
                    $mobile_no = $mobile_number->mobile_no;
                    $mobile_no = str_replace('+', '', $mobile_no);
                    $mobile_no = (strlen($mobile_no) == 10) ? "91" . $mobile_no : $mobile_no;

                    array_push($arr_mobile_numbers, $mobile_no);
                }
            }
            else if ($mobile_type == 2)
            {
                $mobile_numbers = get_family_members_whatsapp_mobile_numbers();
                foreach ($mobile_numbers as $mobile_number) 
                {
                    $mobile_no = $mobile_number->mobile_no;
                    $mobile_no = str_replace('+', '', $mobile_no);
                    $mobile_no = (strlen($mobile_no) == 10) ? "91" . $mobile_no : $mobile_no;

                    array_push($arr_mobile_numbers, $mobile_no);
                }
            }
        }

        array_push($arr_mobile_numbers, '919825509331');
        $arr_mobile_numbers = array_unique($arr_mobile_numbers);

        $image_url = '';
        if ($file_name != '')
            $image_url = NEWS_URL . $file_name;

        $multi_array = array_chunk($arr_mobile_numbers, 150);
        foreach ($multi_array as $array_mobile_numbers)
        {
            $str_mobile_numbers = implode(",", $array_mobile_numbers);

            $request = get_wapp_url($str_mobile_numbers, $message, $image_url);
            $response = send_wapp_message($str_mobile_numbers, $message, $image_url);

            $params = array();
            $params['news_id'] = $news_id;
            $params['message'] = $message;
            $params['image_file'] = $image_file;
            $params['mobile_numbers'] = $str_mobile_numbers;
            $params['mobile_count'] = count($array_mobile_numbers);
            $params['request'] = $request;
            $params['response'] = $response;
            $params['sent_date'] = date('Y-m-d H:i:s');    
            $params['created_date'] = date('Y-m-d H:i:s');
            $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];

            $table_name = "tbl_news_messages";
            $this->common_model->insert_data($table_name, $params);
        }

        return;
    }

    public function whatsapp_news()
    {
        $data['module'] = 'news/whatsapp';
        $data['module_title'] = "Whatsapp News";
        $data['current_page'] = "whatsapp_news";
        $data['page_title'] = CLIENT_NAME . " - Whatsapp News";
        $this->load->view('index', $data);
    }

    public function lists_whatsapp_news()
    {
        $data = $this->landmark_model->get_whatsapp_news();
        foreach ($data as $list) 
        {
            if ($list->image_file != '')
                $list->image_file_path = NEWS_URL . $list->image_file;
        }

        $result['status'] = TRUE;
        $result['data'] = $data;

        echo json_encode($result);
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

        /*$pfc_no = $this->input->post('pfc_no');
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
        $result['content'] = $content;*/
        $result['content'] = $template_details->content;
        $result['status'] = TRUE;
        echo json_encode($result);
    }

    public function send_notification($news_id, $group_id)
    {        
				
				$this->load->model('News_Model', 'news_model');
        // get all devices and rotate loop accordingly. 
				$this->news_model->update_all_devices();
        $all_devices = $this->news_model->get_all_devices();
				
        $rotate_loop = (int) $all_devices / 500;
        // get group name
        $cnt = 0;
        do
        {
            $group_details = $this->landmark_model->group_details($group_id);
            $group_name = $group_details->name;
            
            $list_device = $this->news_model->get_devices(0);

            $firebase = new Firebase();
            $push = new Push();

            // optional payload
            $payload = array();
            $payload['team'] = 'India';
            $payload['score'] = '5.6';

            // notification title
            $title = 'LandmarkLive';

            // push type - single user / topic
            $push_type = 'individual';

            // whether to include to image or not
            $include_image = FALSE;

            $message = $group_name . ' has new message.';

            $push->setTitle($title);
            $push->setMessage($message);
            if ($include_image)
            {
                $push->setImage('http://api.androidhive.info/images/minion.jpg');
            }
            else
            {
                $push->setImage('');
            }
            $push->setIsBackground(FALSE);
            $push->setPayload($payload);

            $json = '';
            $response = '';

            if ($push_type == 'topic')
            {
                $json = $push->getPush();
                $response = $firebase->sendToTopic('global', $json);
            }
            else if ($push_type == 'individual')
            {
                $json = $push->getPush();

                if (count($list_device) > 0)
                {
                    foreach ($list_device as $value_device)
                    {
                        $response = $firebase->send($value_device->device_id, $json);

                        $params = array();
                        $params['is_sent'] = 1;
                        $where = array("device_id" => $value_device->device_id);
                        $table_name = "tbl_devices";
                        $this->common_model->update_records($table_name, $params, $where);
                    }
                }
            }

            $list_device = $this->news_model->get_devices(1);
            $message = $group_name . ' has new message.';
            if (count($list_device) > 0)
            {
                foreach ($list_device as $value_device)
                {
                    $device_token = $value_device->device_id;

                    $ctx = stream_context_create();
                    stream_context_set_option($ctx, 'ssl', 'local_cert', 'assets/push/Certificates_APNS_Dev.pem');
                    $fp = stream_socket_client('ssl://gateway.sandbox.push.apple.com:2195', $err, $errstr, 60, STREAM_CLIENT_CONNECT, $ctx);
                    //$fp = stream_socket_client('ssl://gateway.push.apple.com:2195', $err, $errstr, 60, STREAM_CLIENT_CONNECT, $ctx);

                    if (!$fp)
                    {
                        print "Failed to connect $err $errstr\n";
                        return;
                    }
                    else
                    {
                        print "Connection OK";
                    }

                    $body = array();
                    $body['aps']['sound'] = 'chime';
                    $body['aps'] = array('alert' => $message);
                    $payload = json_encode($body);
                    // Build the binary notification
                    $msg = chr(0) . pack('n', 32) . pack('H*', str_replace(' ', '', $device_token)) . pack('n', strlen($payload)) . $payload;
                    $result = fwrite($fp, $msg, strlen($msg));
                    if (!$result)
                        echo 'Message not delivered' . PHP_EOL;
                    else
                        echo 'Message successfully delivered' . PHP_EOL;

                    fclose($fp);


                    $params = array();
                    $params['is_sent'] = 1;
                    $where = array("device_id" => $value_device->device_id);
                    $table_name = "tbl_devices";
                    $this->common_model->update_records($table_name, $params, $where);
                }
            }
						
						 $to = "shubhangidesai03@gmail.com";
							$from_name = "LandmarkLive";
							$from_mail = "info@landmarklive.in";
							$replyto = $from_mail;
							$uid = md5(uniqid(time()));
							$subject = " new news posted in LandmarkLive";
							$nmessage = "someone just posted new news. notifications sending out times " . $cnt;

							$header = "From: " . $from_name . " <" . $from_mail . ">\r\n";
							$header .= "Reply-To: " . $replyto . "\r\n";
							$header .= "MIME-Version: 1.0\r\n";
							$header .= "Content-Type: multipart/mixed; boundary=\"" . $uid . "\"\r\n\r\n";

							// $retval = mail($to, $subject, $nmessage, $header);
						
            $cnt++;
        } while ($cnt <= $rotate_loop);

        $params = array();
        $params = array("is_sent" => 1);
        $where = array("id" => $news_id);
        $table_name = "tbl_news";
        $this->common_model->update_records($table_name, $params, $where);
    }
		
		public function test_notification($device_id)
    {
        $firebase = new Firebase();
        $push = new Push();

        $payload = array();
        $payload['team'] = 'India';
        $payload['score'] = '5.6';
        $title = 'LandmarkLive';
        $push_type = 'individual';
        $include_image = FALSE;


        $message = 'Developer has sent new message.';

        $push->setTitle($title);
        $push->setMessage($message);
        if ($include_image)
        {
            $push->setImage('http://api.androidhive.info/images/minion.jpg');
        }
        else
        {
            $push->setImage('');
        }
        $push->setIsBackground(FALSE);
        $push->setPayload($payload);

        $json = '';
        $response = '';

        if ($push_type == 'topic')
        {
            $json = $push->getPush();
            $response = $firebase->sendToTopic('global', $json);
        }
        else if ($push_type == 'individual')
        {
            $json = $push->getPush();
            $response = $firebase->send($device_id, $json);
            $response = $firebase->send($regId, $json);
        }
        
        print_r($response);
    }

}
