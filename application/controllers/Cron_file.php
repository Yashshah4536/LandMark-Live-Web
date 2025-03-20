<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

require_once APPPATH . '/libraries/class/firebase.php';
require_once APPPATH . '/libraries/class/push.php';

class Cron_file extends Core_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('News_Model', 'news_model');
        $this->load->model('Cron_Model', 'cron_model');
        $this->load->model('Common_Model', 'common_model');
        $this->load->model('Landmark_Model', 'landmark_model');
    }

    // public function test_notification()
    // {        
    //     $news_details = $this->news_model->get_unsent_news();
    //     $news_id = $news_details->news_id;
    //     $group_id = $news_details->group_id;

    //     echo $news_id;
    // }

    public function send_notification()
    {        
        $news_details = $this->news_model->get_unsent_news();
        $news_id = $news_details->news_id;
        $group_id = $news_details->group_id;

        if ($news_id == null)
            return;

        $group_details = $this->landmark_model->group_details($group_id);
        $group_name = $group_details->name;
        
        // get all devices and rotate loop accordingly. 
        $all_devices = $this->news_model->get_all_devices();
        echo $all_devices;
        
        $rotate_loop = intdiv($all_devices, 500);
        echo $rotate_loop;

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

        $json = $push->getPush();


        $body = array();
        $body['aps']['sound'] = 'chime';
        $body['aps'] = array('alert' => $message);

        $payload = json_encode($body);

        $cnt = 0;
        do
        {
            $total_devices = 0;
            $total_sent_count = 0;

            $list_device = $this->news_model->get_devices(0);

            if ($push_type == 'topic')
            {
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

                        $total_sent_count++;
                    }
                }
            }

            $total_devices += count($list_device);

            $list_device = $this->news_model->get_devices(1);
            if (count($list_device) > 0)
            {
                foreach ($list_device as $value_device)
                {
                    $device_token = $value_device->device_id;

                    $ctx = stream_context_create();
                    stream_context_set_option($ctx, 'ssl', 'local_cert', 'assets/push/Certificates_APNS_Dev.pem');
                    $fp = stream_socket_client('ssl://gateway.sandbox.push.apple.com:2195', $err, $errstr, 60, STREAM_CLIENT_CONNECT, $ctx);

                    /*if (!$fp)
                    {
                        print "Failed to connect $err $errstr\n";
                        return;
                    }
                    else
                    {
                        print "Connection OK";
                    }*/
                    //$fp = stream_socket_client('ssl://gateway.push.apple.com:2195', $err, $errstr, 60, STREAM_CLIENT_CONNECT, $ctx);

                    if ($fp)
                    {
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

                        $total_sent_count++;
                    }
                }
            }

            $total_devices += count($list_device);
                        
            $to = "kkmshah@gmail.com";
            $from_name = "LandmarkLive";
            $from_mail = "info@landmarklive.in";
            $replyto = $from_mail;
            $uid = md5(uniqid(time()));
            $subject = " CRON Executed for sending notifications. Group: " . $group_name . " and ID: " . $news_id;
            $nmessage = "New news posted. Notifications sending (" . $cnt . "/" . $rotate_loop . ") ";

            $header = "From: " . $from_name . " <" . $from_mail . ">\r\n";
            $header .= "Reply-To: " . $replyto . "\r\n";
            $header .= "MIME-Version: 1.0\r\n";
            $header .= "Content-Type: multipart/mixed; boundary=\"" . $uid . "\"\r\n\r\n";

            // $retval = mail($to, $subject, $nmessage, $header);
                        
            $cnt++;

        } while ($cnt <= $rotate_loop);
                
        if(($cnt - 1) == $rotate_loop)
        {                   
            $params = array();
            $params = array("is_sent" => 1);
            $where = array("id" => $news_id);
            $table_name = "tbl_news";
            $this->common_model->update_records($table_name, $params, $where);

            $this->news_model->update_all_devices();
        }
    }

    public function schedule_news()
    {
        // get current schedule news
        $list_news = $this->news_model->get_scheduled_news();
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

        if (count($list_news) > 0)
        {
            foreach ($list_news as $value)
            {
                // notification message
                $message = $value->group_name . ' has new message.';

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
                           // $response = $firebase->send($value_device->device_id, $json);
                            //echo "\n\n Notification sent to " . $value_device->device_id;
                        }
                    }
//$regId = file_get_contents(dirname(dirname(dirname(__FILE__))).'/api/parameter.txt');
//$response = $firebase->send($regId, $json); 
                }

//  $this->news_model->updateNews(array('is_sent'=>1),$value->newsId);
            }
        }
        $list_news = $this->news_model->get_scheduled_news();
        $list_device = $this->news_model->get_devices(1);


//print_r($list_device);
        if (count($list_news) > 0)
        {
            foreach ($list_news as $value)
            {
// notification message
                $message = $value->group_name . ' has new message.';
                if (count($list_device) > 0)
                {
                    foreach ($list_device as $value_device)
                    {
                        /*$device_token = $value_device->device_id;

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

                        fclose($fp);*/
                    }
                }

                $params = array();
                $params = array("is_sent" => 1);
                $where = array("id" => $value->news_id);
                $table_name = "tbl_news_schedule";
                $this->common_model->update_records($table_name, $params, $where);


                $params = array();
                $params['user_id'] = $value->user_id;
                $params['group_id'] = $value->group_id;
                $params['type_id'] = $value->type_id;
                $params['template_id'] = $value->template_id;
                $params['file_name'] = $value->file_name;
                $params['content'] = $value->content;
                $params['is_deleted'] = $value->is_deleted;
                $params['is_sent'] = 1;
                $params['send_date'] = $value->scheduled_at;
                $params['is_schedule'] = 1;
                $params['created_by'] = $value->created_by;
                $params['created_date'] = $value->scheduled_at;
                $table_name = "tbl_news";
                $id = $this->common_model->insert_data($table_name, $params);
            }
        }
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

    public function check_sahyog_expired_requests()
    {
        $renew_details = $this->landmark_model->get_renew_details();
        if ($renew_details->is_processed == 0 && $renew_details->renew_date < date('Y-m-d'))
        {
            update_sahyog_expired_requests($renew_details->renew_date);

            $params = array();
            $params['is_processed'] = 1;
            $params['updated_date'] = date('Y-m-d H:i:s');

            $where = array("id" => $renew_details->id);

            $table_name = "tbl_sahyog_renew";
            $this->common_model->update_records($table_name, $params, $where);
        }

        $to = "kkmshah@gmail.com";
        $from_name = "LandmarkLive";
        $from_mail = "info@landmarklive.in";
        $replyto = $from_mail;
        $uid = md5(uniqid(time()));
        $subject = "CRON Executed for checking sahyog expired requests.";
        $nmessage = "Renew Details: Renew Date : " . $renew_details->renew_date . " Processed : " . $renew_details->is_processed;

        $header = "From: " . $from_name . " <" . $from_mail . ">\r\n";
        $header .= "Reply-To: " . $replyto . "\r\n";
        $header .= "MIME-Version: 1.0\r\n";
        $header .= "Content-Type: multipart/mixed; boundary=\"" . $uid . "\"\r\n\r\n";

        // mail($to, $subject, $nmessage, $header);
    }

    public function schedule_unity_sms()
    {
        $this->schedule_individual_sms();
        $this->schedule_pfc_sms();
        $this->schedule_group_sms();
    }

    private function schedule_individual_sms()
    {        
        $scheduled_individual_sms = $this->cron_model->get_scheduled_individual_sms();
        if (count($scheduled_individual_sms) > 0)
        {
            foreach ($scheduled_individual_sms as $sms)
            {
                $sms_id = $sms->id;
                $message = $sms->message;
                $template_id = $sms->template_id;

                $selected_pfc = explode(", ", $sms->pfc_numbers);

                $arr_mobile_numbers = array();
                foreach ($selected_pfc as $pfc_no) 
                {
                    $mobile_numbers = get_sms_mobile_numbers($pfc_no);
                    foreach ($mobile_numbers as $mobile_number) 
                    {
                        array_push($arr_mobile_numbers, $mobile_number->mobile_no);
                    }
                }

                $sms_count = count($arr_mobile_numbers);
                if (strlen($message) > 160)
                    $sms_count = $sms_count * 2;

                $sms_template = $this->cron_model->get_sms_template($template_id);
                $response = send_sms($sms_template, $arr_mobile_numbers, $message);

                $params = array();
                $params['sms_count'] = $sms_count;
                $params['response'] = $response;
                $params['sent_date'] = date('Y-m-d H:i:s');

                $where = array('id' => $sms_id);

                $table_name = "tbl_sent_individual_sms";
                $this->common_model->update_records($table_name, $params, $where);
            }
        }
    }

    private function schedule_pfc_sms()
    {        
        $scheduled_pfc_sms = $this->cron_model->get_scheduled_pfc_sms();
        if (count($scheduled_pfc_sms) > 0)
        {
            foreach ($scheduled_pfc_sms as $sms)
            {
                $sms_id = $sms->id;
                $message = $sms->message;
                $template_id = $sms->template_id;

                $selected_pfc = explode(", ", $sms->pfc_numbers);

                $arr_mobile_numbers = array();
                foreach ($selected_pfc as $pfc_no) 
                {
                    $mobile_numbers = get_sms_mobile_numbers($pfc_no);
                    foreach ($mobile_numbers as $mobile_number) 
                    {
                        array_push($arr_mobile_numbers, $mobile_number->mobile_no);
                    }
                }

                $sms_count = count($arr_mobile_numbers);
                if (strlen($message) > 160)
                    $sms_count = $sms_count * 2;

                $sms_template = $this->cron_model->get_sms_template($template_id);
                $response = send_sms($sms_template, $arr_mobile_numbers, $message);

                $params = array();
                $params['sms_count'] = $sms_count;
                $params['response'] = $response;
                $params['sent_date'] = date('Y-m-d H:i:s');

                $where = array('id' => $sms_id);

                $table_name = "tbl_sent_pfc_sms";
                $this->common_model->update_records($table_name, $params, $where);
            }
        }
    }

    private function schedule_group_sms()
    {        
        $scheduled_group_sms = $this->cron_model->get_scheduled_group_sms();
        if (count($scheduled_group_sms) > 0)
        {
            foreach ($scheduled_group_sms as $sms)
            {
                $sms_id = $sms->id;
                $message = $sms->message;
                $template_id = $sms->template_id;

                $selected_group = explode(", ", $sms->group_names);

                $arr_mobile_numbers = array();
                foreach ($selected_group as $group_name) 
                {
                    $group_pfc_nos = get_pfc_nos($group_name);
                    foreach ($group_pfc_nos as $group_pfc_no) 
                    {
                        $pfc_no = $group_pfc_no->pfc_no;

                        $mobile_numbers = get_sms_mobile_numbers($pfc_no);
                        foreach ($mobile_numbers as $mobile_number) 
                        {
                            array_push($arr_mobile_numbers, $mobile_number->mobile_no);
                        }
                    }
                }

                $sms_count = count($arr_mobile_numbers);
                if (strlen($message) > 160)
                    $sms_count = $sms_count * 2;

                $sms_template = $this->cron_model->get_sms_template($template_id);
                $response = send_sms($sms_template, $arr_mobile_numbers, $message);

                $params = array();
                $params['sms_count'] = $sms_count;
                $params['response'] = $response;
                $params['sent_date'] = date('Y-m-d H:i:s');

                $where = array('id' => $sms_id);

                $table_name = "tbl_sent_group_sms";
                $this->common_model->update_records($table_name, $params, $where);
            }
        }
    }
}

?>