<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Common_Model', 'common_model');
        $this->load->model('Landmark_Model', 'landmark_model');
        $this->load->model('Front_Model', 'front_model');
    }

    public function index()
    {
        $this->load->view('login');
    }

    public function front_login()
    {
        $this->load->view('frontend/login');
    }

    public function login()
    {
        $username = $this->input->post('username');
        $password = $this->input->post('password');

        if ($username == '' || empty($username))
        {
            $data['status'] = false;
            $data['message'] = "Username cannot be empty";
            echo json_encode($data);
        }
        else if ($password == '' || empty($password))
        {
            $data['status'] = false;
            $data['message'] = "Password cannot be empty";
            echo json_encode($data);
        }
        else
        {
            /* check username password in database */
            $arr_user_details = $this->landmark_model->check_login($username, $password);
            $volunteer_details = $this->landmark_model->check_volunteer($username, $password);

            if (!empty($arr_user_details))
            {
                // ALLOWED MODULES = 1 means user is allwed to access entire site. 
                $session_data = array
                    (
                    'USER_ID' => $arr_user_details->id,
                    'NAME' => $arr_user_details->username,
                    'TYPE' => $arr_user_details->usertype,
                    'ALLOW_NEWS' => $arr_user_details->schedule_news
                );

                $params = array();
                $params['attempts'] = 0;
                $params['last_login'] = date('Y-m-d H:i:s');
                $where = array("id" => $arr_user_details->id);
                $table_name = "master_tbl_users";
                $this->common_model->update_records($table_name, $params, $where);
                $this->session->set_userdata('logged_in', $session_data);
                //END : create session array

                $type = -1;

                $type_1 = 0;
                $type_2 = 0;

                if ($arr_user_details->usertype == 2)
                {
                    $type = 1;
                }
                else
                {            
                    $type_1 = 0;
                    $type_2 = 0;

                    $pages_1 = get_user_pages($arr_user_details->id, 1);
                    if ($pages_1 > 0)
                        $type_1 = 1;

                    $pages_2 = get_user_pages($arr_user_details->id, 2);
                    if ($pages_2 > 0)
                        $type_2 = 1;

                  if ($type_1 == 1 && $type_2 == 1)
                  {
                    $type = -1;
                  }
                  else if ($type_1 == 1 && $type_2 == 0)
                  {
                    $type = 1;
                  }
                  else if ($type_1 == 0 && $type_2 == 1)
                  {
                    $type = 2;
                  }
                }

                $data['status'] = true;
                $data['type'] = $type;
                $data['message'] = "Logged in successfully";
                echo json_encode($data);
            }
            else if (!empty($volunteer_details))
            {
                // ALLOWED MODULES = 1 means user is allwed to access entire site. 
                $session_data = array
                    (
                    'USER_ID' => $volunteer_details->id,
                    'NAME' => $volunteer_details->name,
                    'TYPE' => 3,
                    'ALLOW_NEWS' => 0
                );

                $this->session->set_userdata('logged_in', $session_data);

                $data['status'] = true;
                $data['type'] = 3;
                $data['volunteer'] = 1;
                $data['message'] = "Logged in successfully";
                echo json_encode($data);
            }
            else
            {
                $attempts = $this->landmark_model->check_attempts($username);
                if (empty($attempts))
                {
                    $data['status'] = false;
                    $data['message'] = "Sorry, looks like you have entered wrong username.";
                    echo json_encode($data);
                }
                else
                {
                    $cnt = (int) $attempts->attempts + 1;
                    if ($cnt <= 3)
                    {
                        $params = array();
                        $params['attempts'] = $cnt;
                        $where = array();
                        $where['id'] = $attempts->id;
                        $table_name = "master_tbl_users";
                        $this->common_model->update_records($table_name, $params, $where);

                        $data['status'] = false;
                        $data['message'] = "Sorry, looks like you have entered wrong password. You have made unsuccessful attempt " . $params['attempts'] . " times.";
                        if ($cnt == 3)
                        {
                            $data['message'] = "Sorry, looks like your account has been locked, kindly contact Admin to unlock your account";
                        }
                        echo json_encode($data);
                    }
                    else
                    {
                        $data['status'] = false;
                        $data['message'] = "Sorry, looks like your account has been locked, kindly contact Admin to unlock your account";
                        echo json_encode($data);
                    }
                }
            }
        }
    }

    public function logout()
    {
        $session_data = array();
        $this->session->unset_userdata('logged_in');
        $this->session->sess_destroy();
        redirect(SITE_URL . 'admin/login/');
    }

    public function front_logout()
    {
        $session_data = array();
        $this->session->unset_userdata('logged_in');
        $this->session->unset_userdata('PFC_NO');
        $this->session->unset_userdata('OTP');
        $this->session->sess_destroy();
        redirect(SITE_URL);
    }

    public function send_otp()
    {
        $pfc_no = $this->input->post('pfc_no');
        $mobile_no = "";
        if ($pfc_no < 10000)
        {
            $mobile_no = get_head_mobile_no($pfc_no)->mobile_no;
            $email_address = get_head_email($pfc_no)->email_address;

            $data['USER_TYPE'] = 0;
        }
        else if ($pfc_no >= 10001 && $pfc_no < 9999999)
        {
            $mobile_no = $this->front_model->check_pfc_no($pfc_no, 1);
            $data['USER_TYPE'] = 1;
        }
        else
        {
            $mobile_no = $this->front_model->check_pfc_no($pfc_no);
            $data['USER_TYPE'] = 2;
        }
        if ($mobile_no != "")
        {
            $otp = rand(111111, 999999);
            $_SESSION['OTP'] = $otp;
            $_SESSION['USER_TYPE'] = $data['USER_TYPE'];

            $result = send_sms_otp($mobile_no, $otp);
 
            $data['status'] = true;
            $data['message'] = "OTP Sent on your registered Mobile No. " . $mobile_no;// . " " . $otp;
        }
        else
        {
            $data['status'] = false;
            $data['message'] = "Opps. Something went wrong. PFC Does not Exists.";
        }
        echo json_encode($data);
    }

    public function verify_otp()
    {
        $pfc_no = $this->input->post('pfc_no');
        $otp = $this->input->post('otp');
        if ($otp != '' && $otp == $this->session->userdata['OTP'])
        {
            $_SESSION['PFC_NO'] = $pfc_no;
            $data['status'] = true;
            $data['message'] = "Logged in successfully.";
        }
        else
        {
            $data['status'] = false;
            $data['message'] = "Incorrect OTP!";
        }
        echo json_encode($data);
    }

}
