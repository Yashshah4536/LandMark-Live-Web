<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Api_registers extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Api_Model', 'api_model');
        $this->load->model('Common_Model', 'common_model');

        $this->load->library('email');
    }

    public function add()
    {
        $json = $this->input->post('data');
        $json = stripslashes($json);
        $arrData = json_decode($json);

        $json = $this->security->xss_clean($this->input->raw_input_stream);
        $data = json_decode($json);

        $params = array();
        $params['name'] = $data->name;
        $params['native'] = $data->native;
        $params['age'] = $data->age;
        $params['gender'] = $data->gender;
        $params['city'] = $data->city;
        $params['mobile'] = $data->mobile;
        $params['email'] = $data->email;
        $params['device_type'] = $data->device_type;

        $params['device_id'] = $data->device_id;
        $params['created_date'] = date('Y-m-d H:i:s');
        $table_name = "tbl_nopfc_users";
        $id = $this->common_model->insert_data($table_name, $params);

        $result['status'] = true;
        $result['message'] = "New user without PFC reigsterd successfully";
        echo json_encode($result);
    }

    public function send_mail()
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

        $to_email = $this->input->post('email');
        $otp = $this->input->post('otp');
        $from_email = 'info@landmarklive.in';
        $subject = "Landmark OTP Received!!";
        $message = "OTP for Login into Landmark is - " . $otp;
        $headers = 'From:' . $from_email;


        $this->email->from($from_email, 'Landmark Live');
        $this->email->to($to_email);
        $this->email->subject($subject);
        $this->email->message($message);



        if ($this->email->send())
        {
            $data['status'] = true;
            $data['message'] = "Email sent to specified user";
        }
        else
        {
            $data['status'] = false;
            $data['message'] = "Email not sent, something went wrong.";
        }

        echo json_encode($data);
    }

    public function nopfc_sahyog_user()
    {
        $json = $this->input->post('data');
        $json = stripslashes($json);
        $arrData = json_decode($json);

        $json = $this->security->xss_clean($this->input->raw_input_stream);
        $data = json_decode($json);

        if (empty($data))
        {
            $result['status'] = false;
            $result['message'] = "Input Data is empty.";

            echo json_encode($result);
            return;
        }

        $non_pfc_no = generate_non_pfc_no();

        // check if user is already registered or not. 
        $user_exists = $this->api_model->check_non_pfc_sahyog_user($data->mobile_no);

        if (empty($user_exists))
        {
            $created_date = date('Y-m-d H:i:s');
            $params = array();
            $params['name'] = $data->name;
            $params['non_pfc_no'] = $non_pfc_no;
            $params['pfc_no'] = $data->pfc_no;
            $params['relation'] = $data->relation;
            $params['address'] = $data->address;
            $params['city'] = $data->city;
            $params['email'] = $data->email;
            $params['mobile_no'] = $data->mobile_no;
            $params['birthdate'] = convert_date_ymd($data->birthdate);
            $params['device_type'] = $data->device_type;
            $params['device_id'] = $data->device_id;
            $params['native'] = $data->native;
            $params['adhar_no'] = $data->adhar_no;

            $params['extension'] = $data->extension;
            if (isset($data->file_name))
            {
                define('UPLOAD_DIR', 'uploads/non_pfc_users/');
                $img = $data->file_name;
                $file_data = base64_decode($img);
                $iii = $non_pfc_no . "_" . uniqid();
                $file = UPLOAD_DIR . $iii . '.' . $data->extension;
                $filename = 'uploads/non_pfc_users/' . $iii . '.' . $data->extension;
                $success = file_put_contents($file, $file_data);
            }
            $params['file_name'] = $filename;

            if (isset($data->adhar_img))
            {
                define('UPLOAD_DIR', 'uploads/non_pfc_users/');
                $img = $data->adhar_img;
                $file_data = base64_decode($img);
                $iii = "ADHAR_" . $non_pfc_no . "_" . uniqid();
                $file = UPLOAD_DIR . $iii . '.' . $data->adhar_extension;
                $adhar_filename = 'uploads/non_pfc_users/' . $iii . '.' . $data->adhar_extension;
                $success = file_put_contents($file, $file_data);
            }
            $params['adhar_img'] = $adhar_filename;
            $params['created_date'] = $created_date;
            $table_name = "tbl_nopfc_sahyog_users";
            $id = $this->common_model->insert_data($table_name, $params);

            $result['status'] = true;
            $result['message'] = "New sahyog user reigsterd successfully YOUR NON PFC NO is = " . $non_pfc_no;
        }
        else
        {
            $result['status'] = false;
            $result['message'] = "Looks like this mobile number is already registered. ";
        }
        echo json_encode($result);
    }

    public function nonpfc_sahyog_member()
    {
        $json = $this->input->post('data');
        $json = stripslashes($json);
        $arrData = json_decode($json);

        $json = $this->security->xss_clean($this->input->raw_input_stream);
        $data = json_decode($json);

        if (empty($data))
        {
            $result['status'] = false;
            $result['message'] = "Input Data is empty.";

            echo json_encode($result);
            return;
        }

        $non_pfc_no = $data->non_pfc_no;
        $created_date = date('Y-m-d H:i:s');
        $params = array();
        $params['name'] = $data->name;
        $params['non_pfc_no'] = $data->non_pfc_no;
        $params['relation'] = $data->relation;
        $params['mobile_no'] = $data->mobile_no;
        $params['birthdate'] = convert_date_ymd($data->birthdate);
        $params['email'] = $data->email;
        $params['device_type'] = $data->device_type;
        $params['device_id'] = $data->device_id;
        $params['extension'] = $data->extension;
        if (isset($data->file_name))
        {
            define('UPLOAD_DIR', NON_PFC_USER_PATH);
            $img = $data->file_name;
            $file_data = base64_decode($img);
            $iii = $non_pfc_no . "_" . uniqid();
            $file = UPLOAD_DIR . $iii . '.' . $data->extension;
            $filename = $iii . '.' . $data->extension;
            $success = file_put_contents($file, $file_data);
        }
        $params['file_name'] = $filename;

        $params['created_date'] = date('Y-m-d H:i:s');
        $table_name = "tbl_nopfc_sahyog_members";
        $id = $this->common_model->insert_data($table_name, $params);

        $result['status'] = true;
        $result['message'] = "New sahyog member added successfully";
        echo json_encode($result);
    }

    public function get_non_pfc_user_details()
    {
        $non_pfc_no = $this->input->post('non_pfc_no');
        $user_details = $this->api_model->get_non_pfc_user_details($non_pfc_no);
        $member_details = $this->api_model->get_non_pfc_member_details($non_pfc_no);
        $cnt = 0;
        $user_details->file_name = NON_PFC_USER_URL . $user_details->file_name;
        foreach ($member_details as $member)
        {
            $member_details[$cnt]->file_name = NON_PFC_USER_URL . $member->file_name;
            $member_details[$cnt]->age = get_age($member->bdate);
            $cnt++;
        }
        $user_details->members = $member_details;

        $result['status'] = true;
        $result['message'] = "Non PFC user & their member details ";
        $result['data'] = $user_details;
        echo json_encode($result);
    }

    public function get_nonpfc_no()
    {
        $mobile_no = $this->input->post('mobile_no');
        $nonpfc_no = $this->api_model->get_nonpfc_no($mobile_no);
        if (!empty($nonpfc_no))
        {
            $result['status'] = true;
            $result['message'] = "Success";
            $result['data'] = $nonpfc_no;
        }
        else
        {
            $result['status'] = false;
            $result['message'] = "Looks like there is no NON PFC number associated with given mobile no";
        }
        echo json_encode($result);
    }

    public function nopfc_login()
    {
        $mobile_no = $this->input->post('mobile_no');
        $device_id = $this->input->post('device_id');

        $login = $this->api_model->nopfc_login($mobile_no, $device_id);

        if (empty($login))
        {
            $result['status'] = TRUE;
            $result['message'] = "Not registered for social access";
        }
        else
        {
            if ($login->is_blocked)
            {
                $result['status'] = FALSE;
                $result['message'] = "Sorry, looks like admin has blocked you. Kindly contact Admin";
            }
            else
            {
                $result['status'] = TRUE;
                $result['message'] = "Congratulations you can access the app";

                $params = array();
                $params['user_id'] = $login->id;
                $params['login_datetime'] = date('Y-m-d H:i:s');
                $table_name = "tbl_login_activity";
                $id = $this->common_model->insert_data($table_name, $params);
            }
        }

        echo json_encode($result);
    }

}
