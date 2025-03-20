<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Fe_login extends Front_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->library('email');
    }

    public function index()
    {
    }

    public function send_otp()
    {
        $pfc_no = $this->input->post('pfc_no');
        
        $mobile_no = "";
        $email_address = "";

        if ($pfc_no < 10000)
        {
            $mobile_no = get_head_mobile_no($pfc_no)->mobile_no;
            $email_address = get_head_email($pfc_no)->email_address;

            $data['USER_TYPE'] = 0;
        }
        else if ($pfc_no >= 10001 && $pfc_no < 9999999)
        {
            $mobile_no = $this->front_model->check_pfc_no($pfc_no, 1);
            $email_address = $this->front_model->check_pfc_email($pfc_no, 1);

            $data['USER_TYPE'] = 1;
        }
        else
        {
            $mobile_no = $this->front_model->check_pfc_no($pfc_no);
            $email_address = $this->front_model->check_pfc_email($pfc_no);

            $data['USER_TYPE'] = 2;
        }

        if ($mobile_no != "" || $email_address != "")
        {
            $otp = rand(111111, 999999);
            $_SESSION[$pfc_no . '_OTP'] = $otp;
            $_SESSION['USER_TYPE'] = $data['USER_TYPE'];

            $table_name = "tbl_tmp_otp";

            $otp_details = get_otp($mobile_no);
            if (empty($otp_details))
            {
                $params = array();
                $params['mobile_no'] = $mobile_no;
                $params['email'] = $email_address;
                $params['otp'] = $otp;
                $params['created_date'] = date('Y-m-d H:i:s');

                $otp_id = $this->common_model->insert_data($table_name, $params);
            }
            else
            {
                $otp_id = $otp_details->id;

                $params = array();
                $params['otp'] = $otp;
                $params['created_date'] = date('Y-m-d H:i:s');

                $where = array('id' => $otp_id);
                $this->common_model->update_records($table_name, $params, $where);
            }

            $params = array();

            if ($mobile_no != "")
            {
                $result = send_sms_otp($mobile_no, $otp);
                $params['response'] = $result;
            }
            
            if ($email_address != '')
            {
                $result = $this->send_mail($email_address, $otp);
                $params['response_email'] = $result;
            }

            $where = array('id' => $otp_id);
            $this->common_model->update_records($table_name, $params, $where);

            $data['status'] = true;
            $data['mobile_no'] = $mobile_no;
            $data['email_address'] = $email_address;
            $data['message'] = "OTP Sent on your registered Mobile No and Email Address. ";// . $otp;
        }
        else
        {
            $data['status'] = false;
            $data['message'] = "Opps. Something went wrong. PFC Does not Exists.";
        }

        echo json_encode($data);
    }

    public function send_mail($email_address, $otp)
    {
        $to = $email_address;
        $from_name = "LandmarkLive";
        $from_mail = "info@landmarklive.in";
        $replyto = $from_mail;
        $uid = md5(uniqid(time()));
        $subject = "Landmark OTP Received!!";
        $message = $otp . " is the One Time Password (OTP) for successful registration.";

        $header = "From: " . $from_name . " <" . $from_mail . ">\r\n";
        // $header .= "Bcc: " . 'kkmshah@gmail.com' . "\r\n";
        $header .= "Reply-To: " . $replyto . "\r\n";
        $header .= "MIME-Version: 1.0\r\n";
        $header .= "Content-Type: text/plain; boundary=\"" . $uid . "\"\r\n\r\n";
                
        $retval = mail($to, $subject, $message, $header);

        return $retval;
    }

    public function send_mail_old($email_address, $otp)
    {
        $config = array();
        $config['useragent'] = "CodeIgniter";
        $config['mailpath'] = "/usr/bin/sendmail";
        $config['protocol'] = "smtp";
        $config['wordwrap'] = TRUE;

        $config['smtp_host'] = 'mail.landmarklive.in';
        $config['smtp_port'] = '25';
        $config['smtp_timeout'] = '7';
        $config['smtp_user'] = 'info@landmarklive.in';
        $config['smtp_pass'] = '#m?O#pC68,7j';
        $config['charset'] = 'utf-8';
        $config['newline'] = "\r\n";
        $config['mailtype'] = 'text'; // or html
        $config['validation'] = TRUE;

        $this->email->initialize($config);

        $to_email = $email_address;
        $from_email = 'info@landmarklive.in';
        $subject = "Landmark OTP Received!!";
        $message = $otp . " is the One Time Password (OTP) for successful registration.";
        $headers = 'From:' . $from_email;

        $this->email->from($from_email, 'Landmark Live');
        $this->email->to($to_email);
        $this->email->subject($subject);
        $this->email->message($message);

        $this->email->send();
    }

    public function verify_otp()
    {
        $pfc_no = $this->input->post('pfc_no');
        $otp = $this->input->post('otp');
        $type = $this->input->post('type');

        if ($otp != '' && $otp == $this->session->userdata[$pfc_no . '_OTP'])
        {
            if (is_request_exists_for_pfc($pfc_no))
            {
                $data['status'] = false;
                $data['message'] = "Request already exists for the PFC No " . $pfc_no;
            }
            else
            {
                if ($type == 1)
                {
                    $_SESSION['SRC_PFC_NO'] = $pfc_no;
                }
                else if ($type == 2)
                {
                    $_SESSION['DEST_PFC_NO'] = $pfc_no;
                }
                else
                {
                    $_SESSION['PFC_NO_MOD'] = $pfc_no;
                }

                $data['status'] = true;
                $data['message'] = "Logged in successfully";
            }
        }
        else
        {
            $data['status'] = false;
            $data['message'] = "Incorrect OTP!";
        }

        echo json_encode($data);
    }
}
