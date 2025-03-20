<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Send_sms extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $data['module'] = 'sms/index';
        $data['current_page'] = "send_sms";
        $data['module_title'] = "Send Bulk SMS";
        $data['page_title'] = CLIENT_NAME . " - Send Bulk SMS";
        $this->load->view('index', $data);
    }

    public function send()
    {

        $category = $this->input->post('ddlCategory');
        $message = $this->input->post('txtSms');
        $mobile_nos = $this->landmark_model->get_sms_mobile_no($category);
        foreach ($mobile_nos as $sms)
        {
            $url = "http://login.shortmsgservice.com/api/sendhttp.php?authkey=1594AWLDM7yng556862fa&mobiles=" . $sms->mobile_no . "&message=" . $message . "&sender=LNMARK&route=4";
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_URL, $url);
            $result = curl_exec($ch);
        }
        $data['status'] = TRUE;
        $data['message'] = "SMS Sent to all users successfully.";
    }

}
