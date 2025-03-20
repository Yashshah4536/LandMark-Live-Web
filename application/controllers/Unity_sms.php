<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Unity_sms extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
    }

    public function sms_sender()
    {
        $data['module'] = 'unity_sms/list_sender';
        $data['current_page'] = "sms_sender";
        $data['module_title'] = "Sender Id";
        $data['page_title'] = CLIENT_NAME . " - Sender Id";

        $this->load->view('index', $data);
    }

    public function list_sms_sender()
    {
        $result['status'] = TRUE;
        $result['current_page'] = "sms_sender";
        $result['data'] = $this->landmark_model->get_sms_senders();

        echo json_encode($result);
    }

    public function add_sms_sender()
    {
        $data['module'] = 'unity_sms/add_sender';
        $data['current_page'] = "sms_sender";
        $data['module_title'] = "Add SMS Sender Id";
        $data['page_title'] = CLIENT_NAME . " - Add SMS Sender Id";

        $this->load->view('index', $data);
    }

    public function edit_sms_sender($id)
    {
        $sms_sender = $this->landmark_model->get_sms_sender($id);

        $data['module'] = 'unity_sms/add_sender';
        $data['data'] = $sms_sender;
        $data['current_page'] = "sms_sender";
        $data['module_title'] = "Edit SMS Sender Id";
        $data['page_title'] = CLIENT_NAME . " - Edit SMS Sender Id";

        $this->load->view('index', $data);
    }

    public function delete_sms_sender()
    {
        $id = $this->input->post('id');

        $table_name = "master_tbl_sms_sender";
        $where = array('id' => $id);
        
        $id = $this->common_model->delete_records($table_name, $where);
        
        $result['status'] = TRUE;
        $result['current_page'] = "sms_sender";
        $result['message'] = "SMS Sender Id deleted successfully.";

        echo json_encode($result);
    }

    public function manage_sms_sender()
    {
        $id = $this->input->post('id');

        $sender_id = $this->input->post('sender_id');
        $sms_api = $this->input->post('sms_api');
        $auth_key = $this->input->post('auth_key');
        $route = $this->input->post('route');
        $country = $this->input->post('country');
        $pe_id = $this->input->post('pe_id');

        $params = array();
        $params['sender_id'] = $sender_id;
        $params['sms_api'] = $sms_api;
        $params['auth_key'] = $auth_key;
        $params['route'] = $route;
        $params['country'] = $country;
        $params['pe_id'] = $pe_id;

        $table_name = "master_tbl_sms_sender";

        if (empty($id))
        {
            $params['created_date'] = date('Y-m-d H:i:s');
            $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];

            $id = $this->common_model->insert_data($table_name, $params);

            $result['status'] = TRUE;
            $result['current_page'] = "sms_sender";
            $result['message'] = "SMS Sender Id added successfully.";
        }
        else
        {
            $params['updated_date'] = date('Y-m-d H:i:s');
            $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

            $where = array('id' => $id);
            
            $id = $this->common_model->update_records($table_name, $params, $where);
            
            $result['status'] = TRUE;
            $result['current_page'] = "sms_sender";
            $result['message'] = "SMS Sender Id edited successfully.";
        }

        echo json_encode($result);
    }

    public function sms_templates()
    {
        $data['module'] = 'unity_sms/list_sms_templates';
        $data['current_page'] = "sms_templates";
        $data['module_title'] = "SMS Templates";
        $data['page_title'] = CLIENT_NAME . " - SMS Templates";

        $this->load->view('index', $data);
    }

    public function list_sms_templates()
    {
        $result['status'] = TRUE;
        $result['current_page'] = "sms_templates";
        $result['data'] = $this->landmark_model->get_sms_templates();

        echo json_encode($result);
    }

    public function add_sms_template()
    {
        $data['module'] = 'unity_sms/add_template';
        $data['current_page'] = "sms_templates";
        $data['module_title'] = "Add SMS Template";
        $data['page_title'] = CLIENT_NAME . " - Add SMS Template";
        $data['sms_senders'] = $this->landmark_model->get_sms_senders();
        $data['sms_codes'] = get_message_codes();

        $this->load->view('index', $data);
    }

    public function edit_sms_template($id)
    {
        $sms_template = $this->landmark_model->get_sms_template($id);

        $data['module'] = 'unity_sms/add_template';
        $data['data'] = $sms_template;
        $data['current_page'] = "sms_templates";
        $data['module_title'] = "Edit SMS Template";
        $data['page_title'] = CLIENT_NAME . " - Edit SMS Template";
        $data['sms_senders'] = $this->landmark_model->get_sms_senders();
        $data['sms_codes'] = get_message_codes();

        $this->load->view('index', $data);
    }

    public function delete_sms_template()
    {
        $id = $this->input->post('id');

        $this->landmark_model->delete_sms_template_variables($id);

        $table_name = "master_tbl_sms_templates";
        $where = array('id' => $id);
        
        $id = $this->common_model->delete_records($table_name, $where);
        
        $result['status'] = TRUE;
        $result['current_page'] = "sms_templates";
        $result['message'] = "SMS template deleted successfully.";

        echo json_encode($result);
    }

    public function manage_sms_template()
    {
        $id = $this->input->post('id');

        $sender_id = $this->input->post('sender_id');
        $template_id = $this->input->post('template_id');
        $template_name = $this->input->post('template_name');
        $template = $this->input->post('template');

        $str_variables = $this->input->post('variables');
        $str_codes = $this->input->post('codes');
        $str_length = $this->input->post('length');

        $variables = $codes = $length = array();

        if ($str_variables != '')
            $variables = explode(",", $str_variables);

        if ($str_codes != '')
            $codes = explode(",", $str_codes);

        if ($str_length != '')
            $length = explode(",", $str_length);

        $params = array();
        $params['sender_id'] = $sender_id;
        $params['template_id'] = $template_id;
        $params['template_name'] = $template_name;
        $params['template'] = $template;

        $table_name = "master_tbl_sms_templates";

        if (empty($id))
        {
            $params['created_date'] = date('Y-m-d H:i:s');
            $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];

            $id = $this->common_model->insert_data($table_name, $params);

            for ($i=0; $i < count($variables); $i++) 
            { 
                $params = array();
                $params['template_id'] = $id;
                $params['variable'] = $variables[$i];
                $params['code'] = $codes[$i];
                $params['length'] = $length[$i];

                $table_name = "tbl_sms_template_variables";
                $this->common_model->insert_data($table_name, $params);
            }

            $result['status'] = TRUE;
            $result['current_page'] = "sms_templates";
            $result['message'] = "SMS template added successfully.";
        }
        else
        {
            $params['updated_date'] = date('Y-m-d H:i:s');
            $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

            $where = array('id' => $id);
            
            $id = $this->common_model->update_records($table_name, $params, $where);
            
            $result['status'] = TRUE;
            $result['current_page'] = "sms_templates";
            $result['message'] = "SMS template edited successfully.";
        }

        echo json_encode($result);
    }

    public function pfc_groups()
    {
        $data['module'] = 'unity_sms/list_pfc_groups';
        $data['current_page'] = "pfc_groups";
        $data['module_title'] = "PFC Groups";
        $data['page_title'] = CLIENT_NAME . " - PFC Groups";

        $this->load->view('index', $data);
    }

    public function list_pfc_groups()
    {
        $result['status'] = TRUE;
        $result['current_page'] = "pfc_groups";
        $result['data'] = $this->landmark_model->get_pfc_groups();

        echo json_encode($result);
    }

    public function add_pfc_group()
    {
        $data['module'] = 'unity_sms/add_pfc_group';
        $data['current_page'] = "pfc_groups";
        $data['module_title'] = "Add PFC Group";
        $data['page_title'] = CLIENT_NAME . " - Add PFC Group";
        $data['pfc_nos'] = get_all_pfc();

        $this->load->view('index', $data);
    }

    public function edit_pfc_group($id)
    {
        $pfc_group = $this->landmark_model->get_pfc_group($id);

        $data['module'] = 'unity_sms/add_pfc_group';
        $data['data'] = $pfc_group;
        $data['current_page'] = "pfc_groups";
        $data['module_title'] = "Edit PFC Group";
        $data['page_title'] = CLIENT_NAME . " - Edit PFC Group";
        $data['pfc_nos'] = get_all_pfc();

        $this->load->view('index', $data);
    }

    public function delete_pfc_group()
    {
        $id = $this->input->post('id');

        $table_name = "master_tbl_pfc_groups";
        $where = array('id' => $id);
        
        $id = $this->common_model->delete_records($table_name, $where);
        
        $result['status'] = TRUE;
        $result['current_page'] = "pfc_groups";
        $result['message'] = "PFC Group deleted successfully.";

        echo json_encode($result);
    }

    public function manage_pfc_group()
    {
        $id = $this->input->post('id');

        $group_name = $this->input->post('group_name');
        $pfc_numbers = $this->input->post('pfc_numbers');

        $params = array();
        $params['group_name'] = $group_name;
        $params['pfc_numbers'] = implode(", ", $pfc_numbers);

        $table_name = "master_tbl_pfc_groups";

        if (empty($id))
        {
            $params['created_date'] = date('Y-m-d H:i:s');
            $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];

            $id = $this->common_model->insert_data($table_name, $params);

            $result['status'] = TRUE;
            $result['current_page'] = "pfc_groups";
            $result['message'] = "PFC Group added successfully.";
        }
        else
        {
            $params['updated_date'] = date('Y-m-d H:i:s');
            $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

            $where = array('id' => $id);
            
            $id = $this->common_model->update_records($table_name, $params, $where);
            
            $result['status'] = TRUE;
            $result['current_page'] = "pfc_groups";
            $result['message'] = "PFC Group edited successfully.";
        }

        echo json_encode($result);
    }

    public function individual_sms()
    {
        $page_id = 19;
        $user_id = $this->session->userdata['logged_in']['USER_ID'];        

        $data['module'] = 'unity_sms/individual_sms';
        $data['current_page'] = "individual_sms";
        $data['module_title'] = "Individual SMS";
        $data['page_title'] = CLIENT_NAME . " - Individual SMS";
        $data['pfc_nos'] = get_all_pfc();
        $data['sms_templates'] = $this->landmark_model->get_sms_templates_of_user_id($user_id, $page_id);

        $this->load->view('index', $data);
    }

    public function send_individual_sms()
    {
        $template_id = $this->input->post('template_id');
        $selected_pfc = $this->input->post('selected_pfc');
        $message = $this->input->post('message');
        $scheduled_at = $this->input->post('scheduled_at');

        $table_name = "tbl_sent_individual_sms";

        $params = array();
        $params['template_id'] = $template_id;
        $params['pfc_numbers'] = implode(", ", $selected_pfc);
        $params['message'] = $message;
        $params['created_date'] = date('Y-m-d H:i:s');
        $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];

        if ($scheduled_at != '')
        {
            $params['scheduled_at'] = $scheduled_at;
            $sent_sms_id = $this->common_model->insert_data($table_name, $params);
        }
        else
        {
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

            $sms_template = $this->landmark_model->get_sms_template($template_id);
            $response = send_sms($sms_template, $arr_mobile_numbers, $message);

            $params['sms_count'] = $sms_count;
            $params['response'] = $response;
            $params['sent_date'] = date('Y-m-d H:i:s');

            $sent_sms_id = $this->common_model->insert_data($table_name, $params);
        }

        $result['status'] = TRUE;
        $result['current_page'] = "individual_sms";

        if ($scheduled_at == '')
            $result['message'] = "Message sent successfully. ";
        else
            $result['message'] = "Message scheduled successfully. ";

        echo json_encode($result);
    }

    public function pfc_sms()
    {
        $page_id = 20;
        $user_id = $this->session->userdata['logged_in']['USER_ID'];        

        $data['module'] = 'unity_sms/pfc_sms';
        $data['current_page'] = "pfc_sms";
        $data['module_title'] = "PFC SMS";
        $data['page_title'] = CLIENT_NAME . " - PFC SMS";
        $data['pfc_nos'] = get_all_pfc();
        $data['pfc_groups'] = $this->landmark_model->get_pfc_groups();
        $data['sms_templates'] = $this->landmark_model->get_sms_templates_of_user_id($user_id, $page_id);

        $this->load->view('index', $data);
    }

    public function send_pfc_sms()
    {
        $template_id = $this->input->post('template_id');
        $pfc_group_id = $this->input->post('pfc_group_id');
        $selected_pfc = $this->input->post('selected_pfc');
        $message = $this->input->post('message');
        $scheduled_at = $this->input->post('scheduled_at');

        $table_name = "tbl_sent_pfc_sms";

        $params = array();
        $params['template_id'] = $template_id;
        $params['pfc_group_id'] = $pfc_group_id;
        $params['pfc_numbers'] = implode(", ", $selected_pfc);
        $params['message'] = $message;
        $params['created_date'] = date('Y-m-d H:i:s');
        $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];

        if ($scheduled_at != '')
        {
            $params['scheduled_at'] = $scheduled_at;
            $sent_sms_id = $this->common_model->insert_data($table_name, $params);
        }
        else
        {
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

            $sms_template = $this->landmark_model->get_sms_template($template_id);
            $response = send_sms($sms_template, $arr_mobile_numbers, $message);

            $params['sms_count'] = $sms_count;
            $params['response'] = $response;
            $params['sent_date'] = date('Y-m-d H:i:s');

            $sent_sms_id = $this->common_model->insert_data($table_name, $params);
        }

        $result['status'] = TRUE;
        $result['current_page'] = "pfc_sms";

        if ($scheduled_at == '')
            $result['message'] = "Message sent successfully. ";
        else
            $result['message'] = "Message scheduled successfully. ";

        echo json_encode($result);
    }

    public function group_sms()
    {
        $page_id = 21;
        $user_id = $this->session->userdata['logged_in']['USER_ID'];        

        $data['module'] = 'unity_sms/group_sms';
        $data['current_page'] = "group_sms";
        $data['module_title'] = "Group SMS";
        $data['page_title'] = CLIENT_NAME . " - Group SMS";
        $data['pfc_nos'] = get_all_pfc();
        $data['groups'] = $this->landmark_model->get_groups();
        $data['sms_templates'] = $this->landmark_model->get_sms_templates_of_user_id($user_id, $page_id);

        $this->load->view('index', $data);
    }

    public function send_group_sms()
    {
        $template_id = $this->input->post('template_id');
        $selected_group = $this->input->post('selected_group');
        $message = $this->input->post('message');
        $scheduled_at = $this->input->post('scheduled_at');

        $table_name = "tbl_sent_group_sms";

        $params = array();
        $params['template_id'] = $template_id;
        $params['group_names'] = implode(", ", $selected_group);
        $params['message'] = $message;
        $params['created_date'] = date('Y-m-d H:i:s');
        $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];

        if ($scheduled_at != '')
        {
            $params['scheduled_at'] = $scheduled_at;
            $sent_sms_id = $this->common_model->insert_data($table_name, $params);
        }
        else
        {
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

            $sms_template = $this->landmark_model->get_sms_template($template_id);
            $response = send_sms($sms_template, $arr_mobile_numbers, $message);

            $params['sms_count'] = $sms_count;
            $params['response'] = $response;
            $params['sent_date'] = date('Y-m-d H:i:s');

            $sent_sms_id = $this->common_model->insert_data($table_name, $params);
        }

        $result['status'] = TRUE;
        $result['current_page'] = "unity_sms";

        if ($scheduled_at == '')
            $result['message'] = "Message sent successfully. ";
        else
            $result['message'] = "Message scheduled successfully. ";

        echo json_encode($result);
    }

    public function get_pfc_numbers()
    {
        $id = $this->input->post('id');
        $pfc_group = $this->landmark_model->get_pfc_group($id);

        $result['status'] = TRUE;
        $result['pfc_nos'] = get_all_pfc();
        $result['pfc_numbers'] = $pfc_group->pfc_numbers;

        echo json_encode($result);
    }

    public function get_pfc_members()
    {
        $pfc_no = $this->input->post('pfc_no');
        $pfc_members = get_pfc_family_members($pfc_no);

        $result['status'] = TRUE;
        $result['pfc_members'] = $pfc_members;

        echo json_encode($result);
    }

    public function get_message_codes()
    {
        $message_codes = get_message_codes();

        $result['status'] = TRUE;
        $result['message_codes'] = $message_codes;

        echo json_encode($result);
    }

    public function get_message()
    {
        $template_id = $this->input->post('template_id');
        $pfc_no = $this->input->post('pfc_no');
        $family_id = $this->input->post('family_id');

        $sms_template = $this->landmark_model->get_sms_template($template_id);

        $variables = get_sms_template_variables($template_id);
        $variables = convert_variables($variables, $pfc_no, $family_id);

        $message = $sms_template->template;
        $message = convert_message($sms_template->template, $variables);

        $result['status'] = TRUE;
        $result['template_id'] = $sms_template->template_id;
        $result['template_name'] = $sms_template->template_name;
        $result['template'] = $sms_template->template;
        $result['variables'] = $variables;
        $result['message'] = $message;

        echo json_encode($result);
    }

    public function sent_individual_sms()
    {
        $data['module'] = 'unity_sms/sent_individual_sms';
        $data['current_page'] = "sent_individual_sms";
        $data['module_title'] = "Sent Individual SMS";
        $data['page_title'] = CLIENT_NAME . " - Sent Individual SMS";
        $data['users'] = get_individual_sms_users();
        $data['sms_senders'] = get_sms_senders();

        $this->load->view('index', $data);
    }

    public function list_sent_individual_sms()
    {
        $user_id = $this->input->post('user_id');
        $sender_id = $this->input->post('sender_id');
        $from_created_date = $this->input->post('from_created_date');
        $to_created_date = $this->input->post('to_created_date');

        $result['status'] = TRUE;
        $result['current_page'] = "sent_individual_sms";
        $result['data'] = $this->landmark_model->get_sent_individual_sms($user_id, $sender_id, $from_created_date, $to_created_date);

        echo json_encode($result);
    }

    public function sent_pfc_sms()
    {
        $data['module'] = 'unity_sms/sent_pfc_sms';
        $data['current_page'] = "sent_pfc_sms";
        $data['module_title'] = "Sent PFC SMS";
        $data['page_title'] = CLIENT_NAME . " - Sent PFC SMS";
        $data['users'] = get_pfc_sms_users();
        $data['sms_senders'] = get_sms_senders();

        $this->load->view('index', $data);
    }

    public function list_sent_pfc_sms()
    {
        $user_id = $this->input->post('user_id');
        $sender_id = $this->input->post('sender_id');
        $from_created_date = $this->input->post('from_created_date');
        $to_created_date = $this->input->post('to_created_date');

        $result['status'] = TRUE;
        $result['current_page'] = "sent_pfc_sms";
        $result['data'] = $this->landmark_model->get_sent_pfc_sms($user_id, $sender_id, $from_created_date, $to_created_date);

        echo json_encode($result);
    }

    public function sent_group_sms()
    {
        $data['module'] = 'unity_sms/sent_group_sms';
        $data['current_page'] = "sent_group_sms";
        $data['module_title'] = "Sent Group SMS";
        $data['page_title'] = CLIENT_NAME . " - Sent Group SMS";
        $data['users'] = get_group_sms_users();
        $data['sms_senders'] = get_sms_senders();

        $this->load->view('index', $data);
    }

    public function list_sent_group_sms()
    {
        $user_id = $this->input->post('user_id');
        $sender_id = $this->input->post('sender_id');
        $from_created_date = $this->input->post('from_created_date');
        $to_created_date = $this->input->post('to_created_date');

        $result['status'] = TRUE;
        $result['current_page'] = "sent_group_sms";
        $result['data'] = $this->landmark_model->get_sent_group_sms($user_id, $sender_id, $from_created_date, $to_created_date);

        echo json_encode($result);
    }

    public function scheduled_individual_sms()
    {
        $data['module'] = 'unity_sms/scheduled_individual_sms';
        $data['current_page'] = "scheduled_individual_sms";
        $data['module_title'] = "Scheduled Individual SMS";
        $data['page_title'] = CLIENT_NAME . " - Scheduled Individual SMS";
        $data['users'] = get_individual_sms_users();
        $data['sms_senders'] = get_sms_senders();

        $this->load->view('index', $data);
    }

    public function list_scheduled_individual_sms()
    {
        $user_id = $this->input->post('user_id');
        $sender_id = $this->input->post('sender_id');
        $from_scheduled_date = $this->input->post('from_scheduled_date');
        $to_scheduled_date = $this->input->post('to_scheduled_date');

        $result['status'] = TRUE;
        $result['current_page'] = "scheduled_individual_sms";
        $result['data'] = $this->landmark_model->get_scheduled_individual_sms($user_id, $sender_id, $from_scheduled_date, $to_scheduled_date);

        echo json_encode($result);
    }

    public function scheduled_pfc_sms()
    {
        $data['module'] = 'unity_sms/scheduled_pfc_sms';
        $data['current_page'] = "scheduled_pfc_sms";
        $data['module_title'] = "Scheduled PFC SMS";
        $data['page_title'] = CLIENT_NAME . " - Scheduled PFC SMS";
        $data['users'] = get_pfc_sms_users();
        $data['sms_senders'] = get_sms_senders();

        $this->load->view('index', $data);
    }

    public function list_scheduled_pfc_sms()
    {
        $user_id = $this->input->post('user_id');
        $sender_id = $this->input->post('sender_id');
        $from_scheduled_date = $this->input->post('from_scheduled_date');
        $to_scheduled_date = $this->input->post('to_scheduled_date');

        $result['status'] = TRUE;
        $result['current_page'] = "scheduled_pfc_sms";
        $result['data'] = $this->landmark_model->get_scheduled_pfc_sms($user_id, $sender_id, $from_scheduled_date, $to_scheduled_date);

        echo json_encode($result);
    }

    public function scheduled_group_sms()
    {
        $data['module'] = 'unity_sms/scheduled_group_sms';
        $data['current_page'] = "scheduled_group_sms";
        $data['module_title'] = "Scheduled Group SMS";
        $data['page_title'] = CLIENT_NAME . " - Scheduled Group SMS";
        $data['users'] = get_group_sms_users();
        $data['sms_senders'] = get_sms_senders();

        $this->load->view('index', $data);
    }

    public function list_scheduled_group_sms()
    {
        $user_id = $this->input->post('user_id');
        $sender_id = $this->input->post('sender_id');
        $from_scheduled_date = $this->input->post('from_scheduled_date');
        $to_scheduled_date = $this->input->post('to_scheduled_date');

        $result['status'] = TRUE;
        $result['current_page'] = "scheduled_group_sms";
        $result['data'] = $this->landmark_model->get_scheduled_group_sms($user_id, $sender_id, $from_scheduled_date, $to_scheduled_date);

        echo json_encode($result);
    }

    public function delete_scheduled_individual_sms()
    {
        $id = $this->input->post('id');

        $table_name = "tbl_sent_individual_sms";
        $where = array('id' => $id);
        
        $id = $this->common_model->delete_records($table_name, $where);
        
        $result['status'] = TRUE;
        $result['current_page'] = "scheduled_individual_sms";
        $result['message'] = "Scheduled Individual SMS deleted successfully.";

        echo json_encode($result);
    }

    public function delete_scheduled_pfc_sms()
    {
        $id = $this->input->post('id');

        $table_name = "tbl_sent_pfc_sms";
        $where = array('id' => $id);
        
        $id = $this->common_model->delete_records($table_name, $where);
        
        $result['status'] = TRUE;
        $result['current_page'] = "scheduled_pfc_sms";
        $result['message'] = "Scheduled PFC Group SMS deleted successfully.";

        echo json_encode($result);
    }

    public function delete_scheduled_group_sms()
    {
        $id = $this->input->post('id');

        $table_name = "tbl_sent_group_sms";
        $where = array('id' => $id);
        
        $id = $this->common_model->delete_records($table_name, $where);
        
        $result['status'] = TRUE;
        $result['current_page'] = "scheduled_group_sms";
        $result['message'] = "Scheduled Group SMS deleted successfully.";

        echo json_encode($result);
    }
}
