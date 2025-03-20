<?php

class Common_Model extends Core_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    public function insert_data($table_name, $insert_params)
    {
        $this->_table_name = $table_name;
        return parent::insert($insert_params);
    }

    public function get_records($table_name, $fields, $where_params, $single_row = FALSE, $order_by = FALSE)
    {
        $this->_table_name = $table_name;
        return parent::get($where_params, $fields, $single_row, $order_by);
    }

    public function get_records_query($query)
    {
        return parent::executeQuery($query);
    }

    public function update_records($table_name, $update_params, $where_params)
    {
        $this->_table_name = $table_name;
        return parent::update_by_where($update_params, $where_params);
    }

    public function delete_records($table_name, $where_params)
    {
        $this->_table_name = $table_name;
        parent::delete_by_where($where_params);
    }

    public function get_common_mail_template($template_name = false)
    {
        if ($template_name == false)
        {
            $query = "SELECT email_body FROM tbl_email_templates WHERE template_name = 'BASIC STRUCTURE'";
        }
        else
        {
            $template_name = trim($template_name);
            $query = "SELECT email_body FROM tbl_email_templates WHERE template_name = '$template_name'";
        }
        $template = $this->common_model->get_records_query($query);
        $template = $template[0];
        return $template->email_body;
    }

    public function add_notification($insert_parameters, $user_id, $notification_msg, $job_title, $send_bcc = FALSE, $no_email = FALSE)
    {
        $new_notification_id = $this->insert_data('tbl_notifications', $insert_parameters);

        if (!$no_email)
        {
            $mail_status = $this->send_notification_email($user_id, $notification_msg, $job_title, $send_bcc);
        }
    }

    public function send_notification_email($user_id, $notification_msg, $subject, $BCC = FALSE)
    {
        /* get user detail */
        $user_detail = get_user_details($user_id);
        $first_name = $user_detail[0]['first_name'];
        $last_name = $user_detail[0]['last_name'];
        $user_email = $user_detail[0]['username'];
        $user_name = $first_name . " " . $last_name;

        /* get email template */
        $template = $this->get_common_mail_template();

        /* Replace Variables */
        $template = str_replace('[SITE_URL]', LOGIN_URL, $template);
        $template = str_replace('[USER_NAME]', $user_name, $template);
        $template = str_replace('[MESSAGE]', $notification_msg, $template);

        return $this->elastic_send_email($user_email, $subject, $template);
    }

    public function elastic_send_email($to_email, $email_subject, $email_body)
    {
        //Load email library
        $this->load->library('email');

        //SMTP & mail configuration
        $config = array(
            'protocol' => 'smtp',
            'smtp_host' => 'smtp.elasticemail.com',
            'smtp_port' => 2525,
            'smtp_user' => 'info@oridle.com',
            'smtp_pass' => 'f72d19ca-ccf3-4452-a4b5-38b9981db195',
            'mailtype' => 'html',
            'charset' => 'utf-8'
        );

        $this->email->initialize($config);
        $this->email->set_mailtype("html");
        $this->email->set_newline("\r\n");

        $this->email->to($to_email);
        $this->email->from('notifications@oridle.com', 'Notifications');
        $this->email->subject($email_subject);
        $this->email->message($email_body);

        //Send email
        if ($this->email->send())
        {
            return "success";
        }
        else
        {
            return "failure";
        }
    }

    public function entry_in_activity_log($description, $master_table_id, $log_type)
    {
        $param = array();
        $param['description'] = $description;
        $param['master_table_id'] = $master_table_id;
        $param['log_type'] = $log_type;
        $param['created_by'] = $this->session->userdata['logged_in']['USER_ID'];
        $new_id = $this->insert_data('tbl_activity_log', $param);
        return $new_id;
    }

    public function set_db_date_format($date)
    {
        $convert_date = str_replace('/', '-', $date);
        $converted_date = date('Y-m-d', strtotime($convert_date));
        return $converted_date;
    }

}
