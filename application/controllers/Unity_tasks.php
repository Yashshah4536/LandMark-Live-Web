<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Unity_Tasks extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $data['module'] = 'unity_tasks/index';
        $data['current_page'] = "unity_tasks";
        //$data['module_title'] = "Tasks";
        $data['page_title'] = CLIENT_NAME . " - Tasks";
        $this->load->view('index', $data);
    }

    public function public_tasks()
    {
        $data['module'] = 'unity_tasks/public_tasks';
        $data['current_page'] = "unity_tasks";
        $data['module_title'] = "Public Tasks";
        $data['page_title'] = CLIENT_NAME . " - Public Tasks";
        $this->load->view('index', $data);
    }

    public function lists_public_tasks()
    {
        $status = $this->input->post('status');
        $data = $this->landmark_model->get_group_tasks($status, 0);

        $result['status'] = TRUE;
        $result['current_page'] = "unity_tasks";
        $result['data'] = $data;

        echo json_encode($result);
    }

    public function admin_tasks()
    {
        $data['module'] = 'unity_tasks/admin_tasks';
        $data['current_page'] = "unity_tasks";
        $data['module_title'] = "Admin Tasks";
        $data['page_title'] = CLIENT_NAME . " - Admin Tasks";
        $this->load->view('index', $data);
    }

    public function lists_admin_tasks()
    {
        $status = $this->input->post('status');
        $data = $this->landmark_model->get_group_tasks($status, 1);

        $result['status'] = TRUE;
        $result['current_page'] = "unity_tasks";
        $result['data'] = $data;

        echo json_encode($result);
    }

    public function view_task_details($pfc_no, $status, $type)
    {
        $task_details = $this->landmark_model->get_tasks($pfc_no, $status, $type);
        $task_details = $this->get_task_details($task_details);

        $landline_numbers = $this->landmark_model->get_new_landline_numbers($pfc_no, $status, $type);
        $mobile_numbers = $this->landmark_model->get_new_mobile_numbers($pfc_no, $status, $type);
        $emails = $this->landmark_model->get_new_emails($pfc_no, $status, $type);

        $data['pfc_no'] = $pfc_no;
        $data['status'] = $status;
        $data['details'] = $task_details;
        $data['landline_numbers'] = $landline_numbers;
        $data['mobile_numbers'] = $mobile_numbers;
        $data['emails'] = $emails;
        $data['module'] = 'unity_tasks/view_task_details';
        $data['current_page'] = "unity_tasks";
        $data['module_title'] = "Task Details";
        $data['page_title'] = CLIENT_NAME . " - Task Details";
        $this->load->view('index', $data);
    }

    public function get_task_details($data)
    {
        foreach ($data as $list)
        {
            $field_name = $list->field_name;
            $field_id = null;

            if (strpos($field_name, "#") != null)
            {
                $array = explode("#", $field_name);

                $field_name = $array[0];
                $field_id = $array[1];
            }

            $table_name = "master_pfc_details";

            if ($list->member_id != NULL)
            {
                $table_name = "master_family_details";
            }
            else if (strpos($field_name, "landline") === 0)
            {
                $table_name = "master_pfc_landline_no";

                if ($list->actual_request_type == 1 && $field_name == "landline_id")
                {
                    $field_name = "landline_no";
                    $list->field_value = "";
                }
            }
            else if (strpos($field_name, "mobile") === 0)
            {
                $table_name = "master_pfc_mobile_no";

                if (strpos($field_name, "send_sms") != null)
                    $field_name = substr($field_name, strpos($field_name, "send_sms"));

                if (strpos($field_name, "whatsapp") != null)
                    $field_name = substr($field_name, strpos($field_name, "whatsapp"));

                if ($list->actual_request_type == 1 && $field_name == "mobile_id")
                {
                    $field_name = "mobile_no";
                    $list->field_value = "";
                }
            }
            else if (strpos($field_name, "email") === 0)
            {
                $table_name = "master_pfc_emails";

                if (strpos($field_name, "send_email") != null)
                    $field_name = substr($field_name, strpos($field_name, "send_email"));

                if ($list->actual_request_type == 1 && $field_name == "email_id")
                {
                    $field_name = "email_address";
                    $list->field_value = "";
                }
            }
            
            if ($field_name == 'no_change')
            {
                $list->field_name = $field_name;
                $list->field_original_value = '';
                $list->field_value = "";
            }
            else
            {
                $original_value = $this->landmark_model->get_original_value($list->pfc_no, $list->member_id, $field_name, $field_id, $table_name);

                $list->field_name = $field_name;
                $list->field_original_value = $original_value;
            }

            if ($field_name == "send_sms" || $field_name == "whatsapp" || $field_name == "send_email" || $field_name == "is_exists")
            {
                if ($list->field_original_value == 1)
                    $list->field_original_value = "Yes";
                else if ($list->field_original_value == 0)
                    $list->field_original_value = "No";

                /*if ($list->field_value == 1)
                    $list->field_value = "Yes";
                else if ($list->field_value == 0)
                    $list->field_value = "No";*/
            }
            else if ($field_name == "birthdate" || $field_name == "death_date")
            {
                if ($list->field_original_value != null)
                    $list->field_original_value = date("d/m/Y", strtotime($list->field_original_value));
            }

            if ($field_name == "file_name")
            {
                $list->field_original_value = USER_FILES_URL . $list->field_original_value;
                $list->field_value = USER_FILES_URL . "tmp/" . $list->field_value;

                //$list->field_original_value = '<img src="' . $list->field_original_value . '" width="50px;"/>';
                //$list->field_value = '<img src ="' . $list->field_value . '" width="50px;"/>';
            }
        }

        return $data;
    }

    public function new_family()
    {
        $data['module'] = 'unity_tasks/new_family';
        $data['current_page'] = "unity_tasks";
        $data['module_title'] = "Family Details";
        $data['page_title'] = CLIENT_NAME . " - Family Details";
        $this->load->view('index', $data);
    }

    public function lists_new_family()
    {
        $status = $this->input->post('status');
        $data = $this->landmark_model->get_new_family($status);

        $result['status'] = TRUE;
        $result['current_page'] = "unity_tasks";
        $result['data'] = $data;

        echo json_encode($result);
    }

    public function new_members()
    {
        $data['module'] = 'unity_tasks/new_family_members';
        $data['current_page'] = "unity_tasks";
        $data['module_title'] = "Family Members";
        $data['page_title'] = CLIENT_NAME . " - Family Members";
        $this->load->view('index', $data);
    }

    public function lists_new_members()
    {
        $status = $this->input->post('status');
        $data = $this->landmark_model->get_new_members($status);
        foreach ($data as $family_member)
        {
            if ($family_member->file_name != NULL || $family_member->file_name != "")
            {
                $family_member->file_name = USER_FILES_URL . "tmp/" . $family_member->file_name;
            }
        }

        $result['status'] = TRUE;
        $result['current_page'] = "unity_tasks";
        $result['data'] = $data;

        echo json_encode($result);
    }

    public function change_status_all()
    {
        $status = $this->input->post('status');
        $reason = $this->input->post('reason');

        $str_task_ids = $this->input->post('task_ids');
        if ($str_task_ids != '')
        {
            $task_ids = explode(",", $str_task_ids);
            foreach ($task_ids as $id)
            {
                $data = $this->landmark_model->get_task($id);

                if ($status == 1)
                {
                    if ($data->field_name == 'file_name')
                    {
                        if (!empty($_FILES['value_' . $id]['name']))
                        {
                            $file_status = upload_image($_FILES['value_' . $id], USER_FILES_PATH . "tmp/");
                            $file_name = $file_status['image'];

                            $new_value = $file_name;

                            $params = array();
                            $params['field_value'] = $new_value;

                            $where = array("id" => $id);

                            $this->common_model->update_records("tbl_pfc_requests", $params, $where);
                        }
                    }
                    else if ($data->field_name == 'no_change')
                    {

                    }
                    else
                    {
                        $new_value = $this->input->post('value_' . $id);

                        $params = array();
                        $params['field_value'] = $new_value;

                        $where = array("id" => $id);

                        $this->common_model->update_records("tbl_pfc_requests", $params, $where);
                    }

                    $this->update_details($id, $status);
                }
                else
                {
                    $this->update_status_deathdate($id, $status);
                }

                $this->update_status("tbl_pfc_requests", $id, $status, $data->pfc_no, $reason);
            }
        }

        $str_l_ids = $this->input->post('l_ids');
        if ($str_l_ids != '')
        {
            $l_ids = explode(",", $str_l_ids);
            foreach ($l_ids as $id)
            {
                $data = $this->landmark_model->get_new_landline_number($id);
                if ($status == 1)
                {
                    $l_name = $this->input->post('l_name_' . $id);
                    $l_no = $this->input->post('l_no_' . $id);

                    $params = array();
                    $params['landline_name'] = $l_name;
                    $params['landline_no'] = $l_no;

                    $where = array("id" => $id);

                    $this->common_model->update_records("master_pfc_landline_no_tmp", $params, $where);

                    $data = $this->landmark_model->get_new_landline_number($id);
                    $this->insert_landline_numbers($data->pfc_no, array($data), 0);
                }

                $this->update_status("master_pfc_landline_no_tmp", $id, $status, $data->pfc_no, $reason);
            }
        }

        $str_m_ids = $this->input->post('m_ids');
        if ($str_m_ids != '')
        {
            $m_ids = explode(",", $str_m_ids);
            foreach ($m_ids as $id)
            {
                $data = $this->landmark_model->get_new_mobile_number($id);
                if ($status == 1)
                {
                    $m_name = $this->input->post('m_name_' . $id);
                    $m_no = $this->input->post('m_no_' . $id);
                    $m_send = $this->input->post('m_send_' . $id);
                    $m_whatsapp = $this->input->post('m_whatsapp_' . $id);

                    $params = array();
                    $params['mobile_name'] = $m_name;
                    $params['mobile_no'] = $m_no;
                    $params['send_sms'] = $m_send;
                    $params['whatsapp'] = $m_whatsapp;

                    $where = array("id" => $id);

                    $this->common_model->update_records("master_pfc_mobile_no_tmp", $params, $where);

                    $data = $this->landmark_model->get_new_mobile_number($id);
                    $this->insert_mobile_numbers($data->pfc_no, array($data), 0);
                }

                $this->update_status("master_pfc_mobile_no_tmp", $id, $status, $data->pfc_no, $reason);
            }
        }

        $str_e_ids = $this->input->post('e_ids');
        if ($str_e_ids != '')
        {
            $e_ids = explode(",", $str_e_ids);
            foreach ($e_ids as $id)
            {
                $data = $this->landmark_model->get_new_email($id);
                if ($status == 1)
                {
                    $e_name = $this->input->post('e_name_' . $id);
                    $e_address = $this->input->post('e_address_' . $id);
                    $e_send = $this->input->post('e_send_' . $id);

                    $params = array();
                    $params['email_name'] = $e_name;
                    $params['email_address'] = $e_address;
                    $params['send_email'] = $e_send;

                    $where = array("id" => $id);

                    $this->common_model->update_records("master_pfc_emails_tmp", $params, $where);

                    $data = $this->landmark_model->get_new_email($id);
                    $this->insert_emails($data->pfc_no, array($data), 0);
                }

                $this->update_status("master_pfc_emails_tmp", $id, $status, $data->pfc_no, $reason);
            }
        }

        $result['status'] = TRUE;
        $result['message'] = "Task status changed successfully.";
        $result['current_page'] = "unity_tasks";

        echo json_encode($result);
    }

    private function update_status($table_name, $id, $status, $pfc_no = 0, $reason = '')
    {
        $params = array();
        $params['status'] = $status;
        $params['updated_date'] = date('Y-m-d H:i:s');
        $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

        $where = array("id" => $id);

        $this->common_model->update_records($table_name, $params, $where);

        // SEND SMS
        if ($pfc_no != 0)
        {
            if ($status == 1)
            {
                send_sms_modification(SMS_UNITY_APPROVE, $pfc_no);
            }
            else if ($status == 2)
            {
                send_sms_modification(SMS_UNITY_REJECT, $pfc_no, $reason);
            }
        }
    }

    public function update_details($id, $status)
    {
        $data = $this->landmark_model->get_task($id);

        $field_name = $data->field_name;
        $field_id = null;

        if (strpos($field_name, "#") != null)
        {
            $array = explode("#", $field_name);

            $field_name = $array[0];
            $field_id = $array[1];
        }

        $table_name = "master_pfc_details";

        if ($data->member_id != NULL)
        {
            $table_name = "master_family_details";
        }
        else if (strpos($field_name, "landline") === 0)
        {
            $table_name = "master_pfc_landline_no";
        }
        else if (strpos($field_name, "mobile") === 0)
        {
            $table_name = "master_pfc_mobile_no";

            if (strpos($field_name, "send_sms") != null)
                $field_name = substr($field_name, strpos($field_name, "send_sms"));

            if (strpos($field_name, "whatsapp") != null)
                $field_name = substr($field_name, strpos($field_name, "whatsapp"));
        }
        else if (strpos($field_name, "email") === 0)
        {
            $table_name = "master_pfc_emails";

            if (strpos($field_name, "send_email") != null)
                $field_name = substr($field_name, strpos($field_name, "send_email"));
        }

        if ($data->member_id != NULL)
        {
            if ($field_name == "file_name")
            {
                $original_value = $this->landmark_model->get_original_value($data->pfc_no, $data->member_id, $field_name, $field_id, $table_name);

                rename(USER_FILES_PATH . "tmp/" . $data->field_value, USER_FILES_PATH . $original_value);

                $params = array();
                $params['updated_date'] = date('Y-m-d H:i:s');
                $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];
                
                $where = array("id" => $data->member_id, "pfc_no" => $data->pfc_no);

                $this->common_model->update_records($table_name, $params, $where);
            }
            else if ($field_name == "death_date")
            {
                $params = array();
                $params[$field_name] = convert_date_ymd($data->field_value);
                $params['is_exists'] = 0;
                $params['updated_date'] = date('Y-m-d H:i:s');
                $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];
                
                $where = array("id" => $data->member_id, "pfc_no" => $data->pfc_no);

                $this->common_model->update_records($table_name, $params, $where);

                close_sahyog_request_members($data->member_id, 3, 1, $this->session->userdata['logged_in']['USER_ID']);

                $member_details = $this->landmark_model->get_family_member_details($data->pfc_no, $data->member_id);
                if (strtolower($member_details->relation) == 'self')
                {
                    $total_members = $this->landmark_model->get_existing_family_members_count($data->pfc_no);
                    if ($total_members == 0)
                    {
                        $params = array();
                        $params['is_exists'] = 0;
                        $params['updated_date'] = date('Y-m-d H:i:s');
                        $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];
                        
                        $where = array("pfc_no" => $data->pfc_no);
                        $table_name = "master_pfc_details";

                        $this->common_model->update_records($table_name, $params, $where);                
                    }
                    else if ($total_members > 0)
                    {
                        $this->manage_head_deathdate($data, $status);
                    }
                }
                else
                {
                    $order = 1;

                    $family_members = $this->landmark_model->get_family_members($data->pfc_no);
                    foreach ($family_members as $family_member) 
                    {
                        if ($family_member->id != $data->member_id)
                        {
                            $params = array();
                            $params['display_order'] = $order;
                            
                            $where = array("id" => $family_member->id);
                            $this->common_model->update_records($table_name, $params, $where);

                            $order++;
                        }
                    }

                    $params = array();
                    $params['display_order'] = $order;
                    
                    $where = array("id" => $data->member_id);
                    $this->common_model->update_records($table_name, $params, $where);
                }
            }
            else
            {
                $params = array();
                $params[$field_name] = $data->field_value;
                if ($field_name == "birthdate")
                    $params[$field_name] = convert_date_ymd($data->field_value);
                $params['updated_date'] = date('Y-m-d H:i:s');
                $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];
                
                $where = array("id" => $data->member_id, "pfc_no" => $data->pfc_no);

                $this->common_model->update_records($table_name, $params, $where);

                if ($field_name == 'is_exists' && $data->field_value == 0)
                {
                    close_sahyog_request_members($data->member_id, 3, 1, $this->session->userdata['logged_in']['USER_ID']);
                }
            }
        }
        else if ($field_id != null)
        {
            if ($data->actual_request_type == 1)
            {
                $where = array('id' => $field_id);
                $this->common_model->delete_records($table_name, $where);
            }
            else
            {
                $params = array();
                $params[$field_name] = $data->field_value;
                $params['updated_date'] = date('Y-m-d H:i:s');

                $where = array("id" => $field_id, "pfc_no" => $data->pfc_no);

                $this->common_model->update_records($table_name, $params, $where);
            }
        }
        else
        {
            $params = array();
            $params[$field_name] = $data->field_value;
            $params['updated_date'] = date('Y-m-d H:i:s');
            $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];
            
            $where = array("pfc_no" => $data->pfc_no);

            $this->common_model->update_records($table_name, $params, $where);
        }

        return;
    }

    private function update_status_deathdate($id, $status)
    {
        $data = $this->landmark_model->get_task($id);

        if ($data->member_id != NULL && $data->field_name == "death_date")
        {
            $member_details = $this->landmark_model->get_family_member_details($data->pfc_no, $data->member_id);

            if (strtolower($member_details->relation) == 'self')
            {
                $pfc_details = $this->landmark_model->get_new_family_info($id, $data->pfc_no);        
                $this->update_status("master_pfc_details_tmp", $pfc_details->id, $status);

                $landline_numbers = $this->landmark_model->get_new_family_landline_numbers($pfc_details->id);
                foreach ($landline_numbers as $landline_number)
                {
                    $this->update_status("master_pfc_landline_no_tmp", $landline_number->id, $status);
                }
                
                $mobile_numbers = $this->landmark_model->get_new_family_mobile_numbers($pfc_details->id);
                foreach ($mobile_numbers as $mobile_number)
                {
                    $this->update_status("master_pfc_mobile_no_tmp", $mobile_number->id, $status);
                }
                
                $emails = $this->landmark_model->get_new_family_emails($pfc_details->id);
                foreach ($emails as $email)
                {
                    $this->update_status("master_pfc_emails_tmp", $email->id, $status);
                }
            }
        }
    }

    private function manage_head_deathdate($data, $status)
    {
        // Delete Head from pfc details
        $params = array();
        $params['is_exists'] = 0;
        $params['updated_date'] = date('Y-m-d H:i:s');
        $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];
        
        $where = array("pfc_no" => $data->pfc_no);
        $table_name = "master_pfc_details";

        $id = $this->common_model->update_records($table_name, $params, $where);                

        // Insert New Head Details

        $pfc_details = $this->landmark_model->get_new_family_info($data->id, $data->pfc_no);        
        $pfc_no = $this->insert_family($pfc_details);

        $landline_numbers = $this->landmark_model->get_new_family_landline_numbers($pfc_details->id);
        $this->insert_landline_numbers($pfc_no, $landline_numbers);
        
        $mobile_numbers = $this->landmark_model->get_new_family_mobile_numbers($pfc_details->id);
        $this->insert_mobile_numbers($pfc_no, $mobile_numbers);
        
        $emails = $this->landmark_model->get_new_family_emails($pfc_details->id);
        $this->insert_emails($pfc_no, $emails);
        
        // Update Other Family Members Relation

        $cnt = 1;

        $request_members = $this->landmark_model->get_head_family_members($pfc_details->id, $pfc_no);
        foreach ($request_members as $family_member)
        {
            $params = array();
            $params['relation_with_head'] = $family_member->relation;
            $params['display_order'] = $family_member->display_order;
            $params['marital_status'] = $family_member->marital_status;
            $params['updated_date'] = date('Y-m-d H:i:s');
            $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

            $table_name = "master_family_details";
            $where = array("id" => $family_member->member_id, "pfc_no" => $family_member->pfc_no);

            $this->common_model->update_records($table_name, $params, $where);

            $cnt++;
        }      
        
        // Update Head Self Relation and Display Order at End
        $params = array();
        $params['relation_with_head'] = "Expired";
        $params['display_order'] = $cnt;
        $params['updated_date'] = date('Y-m-d H:i:s');
        $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];
        
        $table_name = "master_family_details";
        $where = array("id" => $data->member_id, "pfc_no" => $data->pfc_no);

        $id = $this->common_model->update_records($table_name, $params, $where);

        // Change Status
        $this->update_status("master_pfc_details_tmp", $pfc_details->id, $status);
        
        foreach ($landline_numbers as $landline_number)
        {
            $this->update_status("master_pfc_landline_no_tmp", $landline_number->id, $status);
        }
        
        foreach ($mobile_numbers as $mobile_number)
        {
            $this->update_status("master_pfc_mobile_no_tmp", $mobile_number->id, $status);
        }
        
        foreach ($emails as $email)
        {
            $this->update_status("master_pfc_emails_tmp", $email->id, $status);
        }
    }

    public function add_member($pfc_id, $pfc_no)
    {
        $data['module'] = 'unity_tasks/add_member';
        $data['current_page'] = "unity_tasks";
        $data['module_title'] = "Add Family Member";
        $data['page_title'] = CLIENT_NAME . " - Add Member Details";
        $data['pfc_id'] = $pfc_id;
        $data['pfc_no'] = $pfc_no;
        $data['member_orders'] = get_new_member_orders($pfc_id);
        $data['relations'] = get_all_relations();
        $data['family_surnames'] = get_all_family_surnames();
        $data['marital_status'] = ['Unmarried', 'Married', 'Separate', 'Divorce', 'Widower', 'Widow'];
        $data['blood_groups'] = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-', "Don't Know"];
        $data['degrees'] = ['Post Graduate', 'Graduate', 'HSC (12th Std)', 'SSC (10th Std)', 'Below SSC', 'Yet to Begin', 'IlLiterate'];
        $data['genders'] = [['M','Male'], ['F','Female']];

        $this->load->view('index', $data);
    }

    public function save_new_member()
    {
        $pfc_id = $this->input->post('pfc_id');
        $pfc_no = $this->input->post('pfc_no');

        $first_name = $this->input->post('txtFirstName');
        $middle_name = $this->input->post('txtMiddleName');
        $family_surname = $this->input->post('txtFamilySurname');
        $relation = $this->input->post('ddlRelationWithHead');
        $marital_status = $this->input->post('ddlMaritalStatus');
        $blood_group = $this->input->post('ddlBloodGroup');
        $degree = $this->input->post('ddlDegree');
        $study_detail = $this->input->post('txtStudyDetail');
        $birth_date = $this->input->post('txtBirthDate');
        $mobile_number = $this->input->post('txtMobileNumber');
        $mobile_send_sms = $this->input->post('ddlMobileSendSms');
        $mobile_whatsapp = $this->input->post('ddlMobileWhatsapp');
        $gender = $this->input->post('ddlGender');
        $present_activity = $this->input->post('txtPresentActivity');
        $fil_name = $this->input->post('txtFILName');
        $fil_vatani = $this->input->post('txtFILVatani');
        $is_exists = $this->input->post('ddlActive');
        $display_order = (int) $this->input->post('ddlOrder');
        $display_order = $display_order + 1;

        $file_name = "";
        if (!empty($_FILES['uploadFile']['name']))
        {
            $file_status = upload_image($_FILES['uploadFile'], USER_FILES_PATH . "tmp/");
            $file_name = $file_status['image'];
        }

        $params = array();
        $params['pfc_no'] = $pfc_id;
        $params['first_name'] = $first_name;
        $params['middle_name'] = $middle_name;
        $params['family_surname'] = $family_surname;
        $params['relation_with_head'] = $relation;
        $params['marital_status'] = $marital_status;
        $params['blood_group'] = $blood_group;
        $params['degree'] = $degree;
        $params['study_detail'] = $study_detail;
        $params['birthdate'] = convert_date_ymd($birth_date);
        $params['mobile_no'] = $mobile_number;
        $params['send_sms'] = $mobile_send_sms;
        $params['whatsapp'] = $mobile_whatsapp;
        $params['gender'] = $gender;
        $params['present_activity'] = $present_activity;
        $params['fil_name'] = $fil_name;
        $params['fil_vatani'] = $fil_vatani;
        $params['is_exists'] = $is_exists;
        $params['display_order'] = $display_order;
        $params['file_name'] = $file_name;
        $params['created_date'] = date('Y-m-d H:i:s');
        $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];

        $table_name = "master_family_details_tmp";
        $this->common_model->insert_data($table_name, $params);

        $result['status'] = TRUE;
        $result['message'] = "Member added successfully.";

        echo json_encode($result);
    }

    public function edit_member($pfc_no, $member_id)
    {
        $family_details = $this->landmark_model->get_new_family_member($member_id);        
        if ($family_details->file_name != NULL || $family_details->file_name != "")
        {
            $family_details->file_name = USER_FILES_URL . "tmp/" . $family_details->file_name;
        }

        $data['module'] = 'unity_tasks/edit_member';
        $data['current_page'] = "unity_tasks";
        $data['module_title'] = "Member Details";
        $data['page_title'] = CLIENT_NAME . " - Edit Member Details";
        $data['family_details'] = $family_details;
        $data['pfc_no'] = $pfc_no;
        $data['pfc_id'] = $family_details->pfc_no;
        $data['relations'] = get_all_relations();
        $data['family_surnames'] = get_all_family_surnames();
        $data['marital_status'] = ['Unmarried', 'Married', 'Separate', 'Divorce', 'Widower', 'Widow'];
        $data['blood_groups'] = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-', "Don't Know"];
        $data['degrees'] = ['Post Graduate', 'Graduate', 'HSC (12th Std)', 'SSC (10th Std)', 'Below SSC', 'Yet to Begin', 'IlLiterate'];
        $data['genders'] = [['M','Male'], ['F','Female']];

        $this->load->view('index', $data);
    }

    public function save_member()
    {
        $pfc_no = $this->input->post('pfc_no');
        $member_id = $this->input->post('member_id');

        $params = array();
        $params['first_name'] = $this->input->post('txtFirstName');
        $params['middle_name'] = $this->input->post('txtMiddleName');
        $params['family_surname'] = $this->input->post('txtFamilySurname');
        $params['relation_with_head'] = $this->input->post('ddlRelationWithHead');
        $params['marital_status'] = $this->input->post('ddlMaritalStatus');
        $params['blood_group'] = $this->input->post('ddlBloodGroup');
        $params['degree'] = $this->input->post('ddlDegree');
        $params['study_detail'] = $this->input->post('txtStudyDetail');
        $params['birthdate'] = convert_date_ymd($this->input->post('txtDateOfBirth'));
        $params['mobile_no'] = $this->input->post('txtMobileNumber');
        $params['send_sms'] = $this->input->post('ddlMobileSendSms');
        $params['whatsapp'] = $this->input->post('ddlMobileWhatsapp');
        $params['gender'] = $this->input->post('ddlGender');
        $params['present_activity'] = $this->input->post('txtPresentActivity');
        $params['fil_name'] = $this->input->post('txtFILName');
        $params['fil_vatani'] = $this->input->post('txtFILVatani');
        $params['is_exists'] = $this->input->post('ddlActive');

        $params['updated_date'] = date('Y-m-d H:i:s');
        $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

        if (!empty($_FILES['uploadFile']['name']))
        {
            $file_status = upload_image($_FILES['uploadFile'], USER_FILES_PATH . "tmp/");
            $file_name = $file_status['image'];
            $params['file_name'] = $file_name;
        }

        $where = array("id" => $member_id);

        $table_name = "master_family_details_tmp";
        $this->common_model->update_records($table_name, $params, $where);

        $result['status'] = TRUE;
        $result['current_page'] = "unity_tasks";
        $result['message'] = "Member details updated successfully.";

        echo json_encode($result);
    }

    public function edit_new_family($pfc_id)
    {
        $pfc_details = $this->landmark_model->get_new_family_details($pfc_id);        
        $pfc_details->landline_numbers = $this->landmark_model->get_new_family_landline_numbers($pfc_id);
        $pfc_details->mobile_numbers = $this->landmark_model->get_new_family_mobile_numbers($pfc_id);
        $pfc_details->emails = $this->landmark_model->get_new_family_emails($pfc_id);
        
        $family_members = $this->landmark_model->get_new_family_members($pfc_id);        
        foreach ($family_members as $family_member)
        {
            if ($family_member->file_name != NULL || $family_member->file_name != "")
            {
                $family_member->file_name = USER_FILES_URL . "tmp/" . $family_member->file_name;
            }
        }

        $pfc_details->groups = get_group_names($pfc_details->country, $pfc_details->city, $pfc_details->vatani, $pfc_details->sampraday, $pfc_details->gachchh);

        $result['module'] = 'unity_tasks/edit_family';
        $result['current_page'] = "unity_tasks";
        $result['module_title'] = "Family Details";
        $result['page_title'] = CLIENT_NAME . " - Family Details";
        $result['pfc_id'] = $pfc_id;
        $result['pfc_no'] = $pfc_details->pfc_no;
        $result['pfc_details'] = $pfc_details;
        $result['family_members'] = $family_members;
        $result['vatanis'] = get_all_vatani();
        $result['sampradays'] = get_all_sampraday();
        $result['gachchhs'] = get_all_gachchh();
        $result['family_surnames'] = get_all_family_surnames();

        $this->load->view('index', $result);
    }

    public function save_new_family()
    {
        $pfc_id = $this->input->post('pfc_id');

        $first_name = $this->input->post('txtFirstName');
        $middle_name = $this->input->post('txtMiddleName');
        $grand_father_name = $this->input->post('txtGrandFatherName');
        $family_surname = $this->input->post('txtFamilySurname');
        $postal_surname = $this->input->post('txtPostalSurname');
        $vatani = $this->input->post('ddlVatani');
        $sampraday = $this->input->post('ddlSampraday');
        $gachchh = $this->input->post('ddlGachchh');
        $address1 = $this->input->post('txtAddress1');
        $address2 = $this->input->post('txtAddress2');
        $address3 = $this->input->post('txtAddress3');
        $sub_city = $this->input->post('txtSubCity');
        $city = $this->input->post('txtCity');
        $state = $this->input->post('txtState');
        $country = $this->input->post('txtCountry');
        $pincode = $this->input->post('txtPincode');

        $params = array();
        $params['first_name'] = $first_name;
        $params['middle_name'] = $middle_name;
        $params['grand_father_name'] = $grand_father_name;
        $params['family_surname'] = $family_surname;
        $params['postal_surname'] = $postal_surname;
        $params['vatani'] = $vatani;
        $params['sampraday'] = $sampraday;
        $params['gachchh'] = $gachchh;
        $params['address1'] = $address1;
        $params['address2'] = $address2;
        $params['address3'] = $address3;
        $params['sub_city'] = $sub_city;
        $params['city'] = $city;
        $params['state'] = $state;
        $params['country'] = $country;
        $params['pincode'] = $pincode;
        $params['updated_date'] = date('Y-m-d H:i:s');
        $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

        $where = array("id" => $pfc_id);

        $table_name = "master_pfc_details_tmp";
        $this->common_model->update_records($table_name, $params, $where);

        $landline_numbers = $this->landmark_model->get_new_family_landline_numbers($pfc_id);

        foreach ($landline_numbers as $landline_number)
        {
            $params['landline_name'] = $this->input->post('txtLandlineName' . $landline_number->id);
            $params['landline_no'] = $this->input->post('txtLandlineNo' . $landline_number->id);
            $params['updated_date'] = date('Y-m-d H:i:s');
            $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

            $where = array("id" => $landline_number->id);

            $table_name = "master_pfc_landline_no_tmp";
            $this->common_model->update_records($table_name, $params, $where);
        }

        $mobile_numbers = $this->landmark_model->get_new_family_mobile_numbers($pfc_id);

        foreach ($mobile_numbers as $mobile_number)
        {
            $params['mobile_name'] = $this->input->post('ddlMobileName' . $mobile_number->id);
            $params['mobile_no'] = $this->input->post('txtMobileNo' . $mobile_number->id);
            $params['send_sms'] = $this->input->post('ddlMobileSendSms' . $mobile_number->id);
            $params['whatsapp'] = $this->input->post('ddlMobileWhatsapp' . $mobile_number->id);
            $params['updated_date'] = date('Y-m-d H:i:s');
            $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

            $where = array("id" => $mobile_number->id);

            $table_name = "master_pfc_mobile_no_tmp";
            $this->common_model->update_records($table_name, $params, $where);
        }

        $emails = $this->landmark_model->get_new_family_emails($pfc_id);

        foreach ($emails as $email)
        {
            $params['email_name'] = $this->input->post('txtEmailName' . $email->id);
            $params['email_address'] = $this->input->post('txtEmailAddress' . $email->id);
            $params['send_email'] = $this->input->post('ddlSendEmail' . $email->id);
            $params['updated_date'] = date('Y-m-d H:i:s');
            $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

            $where = array("id" => $email->id);

            $table_name = "master_pfc_emails_tmp";
            $this->common_model->update_records($table_name, $params, $where);
        }

        $result['status'] = TRUE;
        $result['message'] = "Family details updated successfully.";

        echo json_encode($result);
    }

    public function add_landline()
    {
        $pfc_id = $this->input->post('pfc_id');

        $landline_name = $this->input->post('landline_name');
        $landline_no = $this->input->post('landline_no');

        $params = array();
        $params['pfc_no'] = $pfc_id;
        $params['landline_name'] = $landline_name;
        $params['landline_no'] = $landline_no;
        $params['created_date'] = date('Y-m-d H:i:s');
        $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];

        $table_name = "master_pfc_landline_no_tmp";
        $this->common_model->insert_data($table_name, $params);

        $result['status'] = TRUE;
        $result['message'] = "Landline details added successfully.";

        echo json_encode($result);
    }

    public function add_mobile()
    {
        $pfc_id = $this->input->post('pfc_id');
        $mobile_name = $this->input->post('mobile_name');
        $mobile_no = $this->input->post('mobile_no');
        $mobile_send_sms = $this->input->post('mobile_send_sms');
        $mobile_whatsapp = $this->input->post('mobile_whatsapp');

        $params = array();
        $params['pfc_no'] = $pfc_id;
        $params['mobile_name'] = $mobile_name;
        $params['mobile_no'] = $mobile_no;
        $params['send_sms'] = $mobile_send_sms;
        $params['whatsapp'] = $mobile_whatsapp;
        $params['created_date'] = date('Y-m-d H:i:s');
        $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];

        $table_name = "master_pfc_mobile_no_tmp";
        $this->common_model->insert_data($table_name, $params);

        $result['status'] = TRUE;
        $result['message'] = "Mobile details added successfully.";

        echo json_encode($result);
    }

    public function add_email()
    {
        $pfc_id = $this->input->post('pfc_id');
        $email_name = $this->input->post('email_name');
        $email_address = $this->input->post('email_address');
        $send_email = $this->input->post('send_email');

        $params = array();
        $params['pfc_no'] = $pfc_id;
        $params['email_name'] = $email_name;
        $params['email_address'] = $email_address;
        $params['send_email'] = $send_email;
        $params['created_date'] = date('Y-m-d H:i:s');
        $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];

        $table_name = "master_pfc_emails_tmp";
        $this->common_model->insert_data($table_name, $params);

        $result['status'] = TRUE;
        $result['message'] = "Email details added successfully.";

        echo json_encode($result);
    }

    public function delete_details()
    {
        $id = $this->input->post('id');
        $type = $this->input->post('type');

        if ($type == 'landline')
        {
            $table_name = "master_pfc_landline_no_tmp";
            $where = array('id' => $id);

            $this->common_model->delete_records($table_name, $where);
        }
        else if ($type == 'mobile')
        {
            $table_name = "master_pfc_mobile_no_tmp";
            $where = array('id' => $id);

            $this->common_model->delete_records($table_name, $where);
        }
        else if ($type == 'email')
        {
            $table_name = "master_pfc_emails_tmp";
            $where = array('id' => $id);

            $this->common_model->delete_records($table_name, $where);
        }

        $result['status'] = TRUE;
        $result['message'] = "Details deleted successfully.";

        echo json_encode($result);
    }

    public function view_family($pfc_no)
    {
        $pfc_details = $this->landmark_model->get_pfc_details($pfc_no);        
        $pfc_details->landline_numbers = $this->landmark_model->get_landline_numbers($pfc_no);
        $pfc_details->mobile_numbers = $this->landmark_model->get_mobile_numbers($pfc_no);
        $pfc_details->emails = $this->landmark_model->get_emails($pfc_no);
        
        $family_members = $this->landmark_model->get_family_members($pfc_no);        
        foreach ($family_members as $family_member)
        {
            if ($family_member->file_name != NULL || $family_member->file_name != "")
            {
                $family_member->file_name = USER_FILES_URL . $family_member->file_name;
            }
        }

        $pfc_details->groups = get_group_names($pfc_details->country, $pfc_details->city, $pfc_details->vatani, $pfc_details->sampraday, $pfc_details->gachchh);

        $result['module'] = 'unity_tasks/view_family';
        $result['current_page'] = "unity_tasks";
        $result['module_title'] = "Family Details";
        $result['page_title'] = CLIENT_NAME . " - Family Details";
        $result['pfc_details'] = $pfc_details;
        $result['family_members'] = $family_members;
        $result['pfc_no'] = $pfc_no;

        $this->load->view('index', $result);
    }

    public function view_head($id, $pfc_no)
    {
        $pfc_details = $this->landmark_model->get_new_family_info($id, $pfc_no);        
        $pfc_details->landline_numbers = $this->landmark_model->get_new_family_landline_numbers($pfc_details->id);
        $pfc_details->mobile_numbers = $this->landmark_model->get_new_family_mobile_numbers($pfc_details->id);
        $pfc_details->emails = $this->landmark_model->get_new_family_emails($pfc_details->id);
        
        $request_members = $this->landmark_model->get_head_family_members($pfc_details->id);

        foreach ($request_members as $family_member)
        {
            if ($family_member->file_name != NULL || $family_member->file_name != "")
            {
                $family_member->file_name = USER_FILES_URL . $family_member->file_name;
            }
        }

        $pfc_details->groups = get_group_names($pfc_details->country, $pfc_details->city, $pfc_details->vatani, $pfc_details->sampraday, $pfc_details->gachchh);

        $result['module'] = 'unity_tasks/view_family';
        $result['current_page'] = "unity_tasks";
        $result['module_title'] = "Family Details";
        $result['page_title'] = CLIENT_NAME . " - Family Details";
        $result['pfc_no'] = $pfc_no;
        $result['pfc_details'] = $pfc_details;
        $result['family_members'] = $request_members;

        $this->load->view('index', $result);
    }

    public function change_status_family()
    {
        $id = $this->input->post('id');
        $status = $this->input->post('status');
        $reason = $this->input->post('reason');

        $data = $this->landmark_model->get_new_family_details($id);
        $landline_numbers = $this->landmark_model->get_new_family_landline_numbers($id);
        $mobile_numbers = $this->landmark_model->get_new_family_mobile_numbers($id);
        $emails = $this->landmark_model->get_new_family_emails($id);
        $family_members = $this->landmark_model->get_new_family_members($id);

        if ($status == 1)
        {
            $pfc_no = $this->insert_family($data);

            $this->insert_landline_numbers($pfc_no, $landline_numbers);
            $this->insert_mobile_numbers($pfc_no, $mobile_numbers);
            $this->insert_emails($pfc_no, $emails);
            $this->insert_members($pfc_no, $family_members);
        }

        $this->update_status("master_pfc_details_tmp", $data->id, $status, $pfc_no, $reason);
            
        foreach ($landline_numbers as $landline_number)
        {
            $this->update_status("master_pfc_landline_no_tmp", $landline_number->id, $status);
        }
        
        foreach ($mobile_numbers as $mobile_number)
        {
            $this->update_status("master_pfc_mobile_no_tmp", $mobile_number->id, $status);
        }
        
        foreach ($emails as $email)
        {
            $this->update_status("master_pfc_emails_tmp", $email->id, $status);
        }
        
        foreach ($family_members as $family_member)
        {
            $this->update_status("master_family_details_tmp", $family_member->id, $status);
        }

        $result['status'] = TRUE;
        $result['message'] = "Status changed successfully.";
        $result['current_page'] = "unity_tasks";

        echo json_encode($result);
    }

    public function change_status_member()
    {
        $id = $this->input->post('id');
        $status = $this->input->post('status');
        $reason = $this->input->post('reason');

        $family_member = $this->landmark_model->get_new_family_member($id);

        if ($status == 1)
        {
            $this->update_display_orders($family_member->pfc_no, $family_member->display_order);

            $new_file_name = $family_member->pfc_no . "_" . $family_member->file_name;

            $params = array();
            $params['pfc_no'] = $family_member->pfc_no;
            $params['first_name'] = $family_member->first_name;
            $params['middle_name'] = $family_member->middle_name;
            $params['family_surname'] = $family_member->family_surname;
            $params['relation_with_head'] = $family_member->relation_with_head;
            $params['marital_status'] = $family_member->marital_status;
            $params['blood_group'] = $family_member->blood_group;
            $params['degree'] = $family_member->degree;
            $params['study_detail'] = $family_member->study_detail;
            $params['birthdate'] = $family_member->birthdate;
            $params['mobile_no'] = $family_member->mobile_no;
            $params['send_sms'] = $family_member->send_sms;
            $params['whatsapp'] = $family_member->whatsapp;
            $params['gender'] = $family_member->gender;
            $params['present_activity'] = $family_member->present_activity;
            $params['fil_name'] = $family_member->fil_name;
            $params['fil_vatani'] = $family_member->fil_vatani;
            $params['death_date'] = $family_member->death_date;
            $params['is_exists'] = $family_member->is_exists;
            $params['display_order'] = $family_member->display_order;
            $params['file_name'] = $new_file_name;
            $params['created_date'] = date('Y-m-d H:i:s');

            rename(USER_FILES_PATH . "tmp/" . $family_member->file_name, USER_FILES_PATH . $new_file_name);

            $table_name = "master_family_details";
            $this->common_model->insert_data($table_name, $params);
        }

        $this->update_status("master_family_details_tmp", $id, $status, $family_member->pfc_no, $reason);

        $result['status'] = TRUE;
        $result['message'] = "Status changed successfully.";
        $result['current_page'] = "unity_tasks";

        echo json_encode($result);
    }

    private function update_display_orders($pfc_no, $display_order)
    {
        $family_members = $this->landmark_model->get_other_family_members($pfc_no, $display_order);
        foreach ($family_members as $family_member) 
        {
            $params = array();
            $params['display_order'] = $display_order + 1;
            $params['updated_date'] = date('Y-m-d H:i:s');
            $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

            $where = array("id" => $family_member->id);

            $table_name = "master_family_details";
            return $this->common_model->update_records($table_name, $params, $where);
        }
    }

    public function merge_family()
    {
        $data['module'] = 'unity_tasks/merge_family';
        $data['current_page'] = "unity_tasks";
        $data['module_title'] = "Merge/Move Family";
        $data['page_title'] = CLIENT_NAME . " - Merge/Move Family";
        $this->load->view('index', $data);
    }

    public function lists_merge_family()
    {
        $status = $this->input->post('status');
        $data = $this->landmark_model->get_merge_family_requests($status);

        $result['status'] = TRUE;
        $result['current_page'] = "unity_tasks";
        $result['data'] = $data;

        echo json_encode($result);
    }

    public function view_merge_family($request_id)
    {
        $request_data = $this->landmark_model->get_merge_family_request($request_id);

        $request_members = $this->landmark_model->get_merge_family_members($request_id);        
        foreach ($request_members as $family_member)
        {
            if ($family_member->file_name != NULL || $family_member->file_name != "")
            {
                $family_member->file_name = USER_FILES_URL . $family_member->file_name;
            }
        }

        $data['module'] = 'unity_tasks/view_merge_family';
        $data['request_data'] = $request_data;
        $data['request_members'] = $request_members;
        $data['current_page'] = "unity_tasks";
        $data['module_title'] = "View Merge/Move Family";
        $data['page_title'] = CLIENT_NAME . " - View Merge/Move Family";

        $this->load->view('index', $data);
    }

    public function change_status_merge_family()
    {
        $id = $this->input->post('id');
        $status = $this->input->post('status');
        $reason = $this->input->post('reason');

        $request_data = $this->landmark_model->get_merge_family_request($id);

        if ($status == 1)
        {
            $source_members = $this->landmark_model->get_merge_family_members($id, $request_data->source_pfc);
            $destination_members = $this->landmark_model->get_merge_family_members($id, $request_data->destination_pfc);

            foreach ($destination_members as $family_member)
            {
                $params = array();
                $params['display_order'] = $family_member->display_order;
                $params['updated_date'] = date('Y-m-d H:i:s');
                $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

                $table_name = "master_family_details";
                $where = array("id" => $family_member->member_id);

                $this->common_model->update_records($table_name, $params, $where);
            }       

            foreach ($source_members as $family_member)
            {
                $params = array();
                $params['pfc_no'] = $request_data->destination_pfc;
                $params['relation_with_head'] = $family_member->relation;
                $params['display_order'] = $family_member->display_order;
                $params['updated_date'] = date('Y-m-d H:i:s');
                $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

                $table_name = "master_family_details";
                $where = array("id" => $family_member->member_id);

                $this->common_model->update_records($table_name, $params, $where);
            }       

            if ($request_data->move == 0)
            {
                $params = array();
                $params['is_exists'] = 0;
                $params['updated_date'] = date('Y-m-d H:i:s');
                $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

                $table_name = "master_pfc_details";
                $where = array("pfc_no" => $request_data->source_pfc);

                $this->common_model->update_records($table_name, $params, $where);
            }
        }

        $this->update_status("tbl_pfc_requests_ms", $id, $status, $request_data->destination_pfc, $reason);

        $result['status'] = TRUE;
        $result['message'] = "Task status changed successfully.";
        $result['current_page'] = "unity_tasks";

        echo json_encode($result);
    }

    public function split_family()
    {
        $data['module'] = 'unity_tasks/split_family';
        $data['current_page'] = "unity_tasks";
        $data['module_title'] = "Split Family";
        $data['page_title'] = CLIENT_NAME . " - Split Family";
        $this->load->view('index', $data);
    }

    public function lists_split_family()
    {
        $status = $this->input->post('status');
        $data = $this->landmark_model->get_split_family_requests($status);

        $result['status'] = TRUE;
        $result['current_page'] = "unity_tasks";
        $result['data'] = $data;

        echo json_encode($result);
    }

    public function view_split_family($request_id)
    {
        $request_data = $this->landmark_model->get_split_family_request($request_id);

        $pfc_details = $this->landmark_model->get_new_family_info($request_id);        
        $pfc_details->landline_numbers = $this->landmark_model->get_new_family_landline_numbers($pfc_details->id);
        $pfc_details->mobile_numbers = $this->landmark_model->get_new_family_mobile_numbers($pfc_details->id);
        $pfc_details->emails = $this->landmark_model->get_new_family_emails($pfc_details->id);
        
        $request_members = $this->landmark_model->get_split_family_members($request_id, $request_data->pfc_no);

        foreach ($request_members as $family_member)
        {
            if ($family_member->file_name != NULL || $family_member->file_name != "")
            {
                $family_member->file_name = USER_FILES_URL . $family_member->file_name;
            }
        }

        $pfc_details->groups = get_group_names($pfc_details->country, $pfc_details->city, $pfc_details->vatani, $pfc_details->sampraday, $pfc_details->gachchh);

        $result['module'] = 'unity_tasks/view_family';
        $result['current_page'] = "unity_tasks";
        $result['module_title'] = "Family Details";
        $result['page_title'] = CLIENT_NAME . " - Family Details";
        $result['pfc_no'] = $pfc_details->pfc_no;
        $result['pfc_details'] = $pfc_details;
        $result['family_members'] = $request_members;

        $this->load->view('index', $result);
    }

    public function edit_split_family($request_id)
    {
        $request_data = $this->landmark_model->get_split_family_request($request_id);

        $pfc_details = $this->landmark_model->get_new_family_info($request_id);        
        $pfc_details->landline_numbers = $this->landmark_model->get_new_family_landline_numbers($pfc_details->id);
        $pfc_details->mobile_numbers = $this->landmark_model->get_new_family_mobile_numbers($pfc_details->id);
        $pfc_details->emails = $this->landmark_model->get_new_family_emails($pfc_details->id);
        
        $request_members = $this->landmark_model->get_split_family_members($request_id, $request_data->pfc_no);

        foreach ($request_members as $family_member)
        {
            if ($family_member->file_name != NULL || $family_member->file_name != "")
            {
                $family_member->file_name = USER_FILES_URL . $family_member->file_name;
            }
        }

        $pfc_details->groups = get_group_names($pfc_details->country, $pfc_details->city, $pfc_details->vatani, $pfc_details->sampraday, $pfc_details->gachchh);

        $result['module'] = 'unity_tasks/edit_split_family';
        $result['current_page'] = "unity_tasks";
        $result['module_title'] = "Family Details";
        $result['page_title'] = CLIENT_NAME . " - Family Details";
        $result['request_id'] = $request_id;
        $result['pfc_id'] = $pfc_details->id;
        $result['pfc_no'] = $pfc_details->pfc_no;
        $result['pfc_details'] = $pfc_details;
        $result['family_members'] = $request_members;
        $result['vatanis'] = get_all_vatani();
        $result['sampradays'] = get_all_sampraday();
        $result['gachchhs'] = get_all_gachchh();
        $result['family_surnames'] = get_all_family_surnames();
        $result['relations'] = get_all_relations();

        $this->load->view('index', $result);
    }

    public function save_split_family_new()
    {
        $pfc_id = $this->input->post('pfc_id');

        $first_name = $this->input->post('txtFirstName');
        $middle_name = $this->input->post('txtMiddleName');
        $grand_father_name = $this->input->post('txtGrandFatherName');
        $family_surname = $this->input->post('txtFamilySurname');
        $postal_surname = $this->input->post('txtPostalSurname');
        $vatani = $this->input->post('ddlVatani');
        $sampraday = $this->input->post('ddlSampraday');
        $gachchh = $this->input->post('ddlGachchh');
        $address1 = $this->input->post('txtAddress1');
        $address2 = $this->input->post('txtAddress2');
        $address3 = $this->input->post('txtAddress3');
        $sub_city = $this->input->post('txtSubCity');
        $city = $this->input->post('txtCity');
        $state = $this->input->post('txtState');
        $country = $this->input->post('txtCountry');
        $pincode = $this->input->post('txtPincode');

        $params = array();
        $params['first_name'] = $first_name;
        $params['middle_name'] = $middle_name;
        $params['grand_father_name'] = $grand_father_name;
        $params['family_surname'] = $family_surname;
        $params['postal_surname'] = $postal_surname;
        $params['vatani'] = $vatani;
        $params['sampraday'] = $sampraday;
        $params['gachchh'] = $gachchh;
        $params['address1'] = $address1;
        $params['address2'] = $address2;
        $params['address3'] = $address3;
        $params['sub_city'] = $sub_city;
        $params['city'] = $city;
        $params['state'] = $state;
        $params['country'] = $country;
        $params['pincode'] = $pincode;
        $params['updated_date'] = date('Y-m-d H:i:s');
        $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

        $where = array("id" => $pfc_id);

        $table_name = "master_pfc_details_tmp";
        $this->common_model->update_records($table_name, $params, $where);

        $landline_numbers = $this->landmark_model->get_new_family_landline_numbers($pfc_id);

        foreach ($landline_numbers as $landline_number)
        {
            $params = array();
            $params['landline_name'] = $this->input->post('txtLandlineName' . $landline_number->id);
            $params['landline_no'] = $this->input->post('txtLandlineNo' . $landline_number->id);
            $params['updated_date'] = date('Y-m-d H:i:s');
            $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

            $where = array("id" => $landline_number->id);

            $table_name = "master_pfc_landline_no_tmp";
            $this->common_model->update_records($table_name, $params, $where);
        }

        $mobile_numbers = $this->landmark_model->get_new_family_mobile_numbers($pfc_id);

        foreach ($mobile_numbers as $mobile_number)
        {
            $params = array();
            $params['mobile_name'] = $this->input->post('ddlMobileName' . $mobile_number->id);
            $params['mobile_no'] = $this->input->post('txtMobileNo' . $mobile_number->id);
            $params['send_sms'] = $this->input->post('ddlMobileSendSms' . $mobile_number->id);
            $params['whatsapp'] = $this->input->post('ddlMobileWhatsapp' . $mobile_number->id);
            $params['updated_date'] = date('Y-m-d H:i:s');
            $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

            $where = array("id" => $mobile_number->id);

            $table_name = "master_pfc_mobile_no_tmp";
            $this->common_model->update_records($table_name, $params, $where);
        }

        $emails = $this->landmark_model->get_new_family_emails($pfc_id);

        foreach ($emails as $email)
        {
            $params = array();
            $params['email_name'] = $this->input->post('txtEmailName' . $email->id);
            $params['email_address'] = $this->input->post('txtEmailAddress' . $email->id);
            $params['send_email'] = $this->input->post('ddlSendEmail' . $email->id);
            $params['updated_date'] = date('Y-m-d H:i:s');
            $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

            $where = array("id" => $email->id);

            $table_name = "master_pfc_emails_tmp";
            $this->common_model->update_records($table_name, $params, $where);
        }

        $request_id = $this->input->post('request_id');
        $request_data = $this->landmark_model->get_split_family_request($request_id);

        $request_members = $this->landmark_model->get_split_family_members($request_id, $request_data->pfc_no);

        foreach ($request_members as $request_member)
        {
            $relation = $this->input->post('ddlRelationWithHead' . $request_member->id);

            $display_order = $this->input->post('ddlOrder' . $request_member->id);
            $display_order = (int) $display_order + 1;

            $params = array();
            $params['relation'] = $relation;
            $params['display_order'] = $display_order;  
            $params['updated_date'] = date('Y-m-d H:i:s');
            $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

            $where = array("id" => $request_member->id);

            $table_name = "master_family_details_ms";
            $this->common_model->update_records($table_name, $params, $where);
        }

        $result['status'] = TRUE;
        $result['message'] = "Split Family details updated successfully.";

        echo json_encode($result);
    }

    public function change_status_split_family()
    {
        $id = $this->input->post('id');
        $status = $this->input->post('status');
        $reason = $this->input->post('reason');

        $request_data = $this->landmark_model->get_split_family_request($id);
        $request_family = $this->landmark_model->get_new_family_info($id);

        $landline_numbers = $this->landmark_model->get_new_family_landline_numbers($request_family->id);
        $mobile_numbers = $this->landmark_model->get_new_family_mobile_numbers($request_family->id);
        $emails = $this->landmark_model->get_new_family_emails($request_family->id);

        if ($status == 1)
        {
            $pfc_no = $this->insert_family($request_family);

            $this->insert_landline_numbers($pfc_no, $landline_numbers);
            $this->insert_mobile_numbers($pfc_no, $mobile_numbers);
            $this->insert_emails($pfc_no, $emails);

            $request_members = $this->landmark_model->get_split_family_members($id, $request_data->pfc_no);
            foreach ($request_members as $family_member)
            {
                $params = array();
                $params['pfc_no'] = $pfc_no;
                $params['relation_with_head'] = $family_member->relation;
                $params['display_order'] = $family_member->display_order;
                $params['updated_date'] = date('Y-m-d H:i:s');
                $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

                $table_name = "master_family_details";
                $where = array("id" => $family_member->member_id);

                $this->common_model->update_records($table_name, $params, $where);

                close_sahyog_request_members($family_member->member_id, 3, 1, $this->session->userdata['logged_in']['USER_ID']);
            }       
        }

        $this->update_status("tbl_pfc_requests_ms", $id, $status, $request_data->pfc_no, $reason);

        $this->update_status("master_pfc_details_tmp", $request_family->id, $status);
            
        foreach ($landline_numbers as $landline_number)
        {
            $this->update_status("master_pfc_landline_no_tmp", $landline_number->id, $status);
        }
        
        foreach ($mobile_numbers as $mobile_number)
        {
            $this->update_status("master_pfc_mobile_no_tmp", $mobile_number->id, $status);
        }
        
        foreach ($emails as $email)
        {
            $this->update_status("master_pfc_emails_tmp", $email->id, $status);
        }

        $result['status'] = TRUE;
        $result['message'] = "Task status changed successfully.";
        $result['current_page'] = "unity_tasks";

        echo json_encode($result);
    }

    public function insert_family($data)
    {
        $params = array();
        $params['pfc_no'] = $data->pfc_no;
        $params['first_name'] = $data->first_name;
        $params['middle_name'] = $data->middle_name;
        $params['grand_father_name'] = $data->grand_father_name;
        $params['family_surname'] = $data->family_surname;
        $params['postal_surname'] = $data->postal_surname;
        $params['vatani'] = $data->vatani;
        $params['sampraday'] = $data->sampraday;
        $params['gachchh'] = $data->gachchh;
        $params['address1'] = $data->address1;
        $params['address2'] = $data->address2;
        $params['address3'] = $data->address3;
        $params['sub_city'] = $data->sub_city;
        $params['city'] = $data->city;
        $params['state'] = $data->state;
        $params['country'] = $data->country;
        $params['pincode'] = $data->pincode;
        $params['created_date'] = date('Y-m-d H:i:s');

        $table_name = "master_pfc_details";
        $this->common_model->insert_data($table_name, $params);

        return $data->pfc_no;
    }

    public function insert_landline_numbers($pfc_no, $data, $delete = 1)
    {
        if ($delete == 1)
        {
            $old_data = $this->landmark_model->get_landline_numbers($pfc_no);
            foreach ($old_data as $old_landline_number) 
            {
                $landline_name = $old_landline_number->landline_name;
                $landline_no = $old_landline_number->landline_no;

                $is_exists = 0;

                foreach ($data as $landline_number) 
                {        
                    if ($landline_number->landline_name == $landline_name && $landline_number->landline_no == $landline_no)
                    {
                        $is_exists = 1;
                    }
                }

                if ($is_exists == 0)
                {
                    $table_name = "master_pfc_landline_no";
                    $where = array('id' => $old_landline_number->id);

                    $id = $this->common_model->delete_records($table_name, $where);
                }
            }
        }

        foreach ($data as $landline_number) 
        {
            $landline_name = $landline_number->landline_name;
            $landline_no = $landline_number->landline_no;

            $landline_data = $this->landmark_model->get_landline_number($pfc_no, $landline_name, $landline_no);
            if ($landline_data->id == '')
            {
                $params = array();
                $params['pfc_no'] = $pfc_no;
                $params['landline_name'] = $landline_name;
                $params['landline_no'] = $landline_no;
                $params['created_date'] = date('Y-m-d H:i:s');

                $table_name = "master_pfc_landline_no";
                $this->common_model->insert_data($table_name, $params);
            }
        }
    }

    public function insert_mobile_numbers($pfc_no, $data, $delete = 1)
    {
        if ($delete == 1)
        {
            $old_data = $this->landmark_model->get_mobile_numbers($pfc_no);
            foreach ($old_data as $old_mobile_number) 
            {
                $mobile_name = $old_mobile_number->mobile_name;
                $mobile_no = $old_mobile_number->mobile_no;

                $is_exists = 0;

                foreach ($data as $mobile_number) 
                {        
                    if ($mobile_number->mobile_name == $mobile_name && $mobile_number->mobile_no == $mobile_no)
                    {
                        $is_exists = 1;
                    }
                }

                if ($is_exists == 0)
                {
                    $table_name = "master_pfc_mobile_no";
                    $where = array('id' => $old_mobile_number->id);

                    $id = $this->common_model->delete_records($table_name, $where);
                }
            }
        }

        foreach ($data as $mobile_number) 
        {
            $mobile_name = $mobile_number->mobile_name;
            $mobile_no = $mobile_number->mobile_no;
            $send_sms = $mobile_number->send_sms;
            $whatsapp = $mobile_number->whatsapp;

            $mobile_data = $this->landmark_model->get_mobile_number($pfc_no, $mobile_name, $mobile_no);
            if ($mobile_data->id == '')
            {
                $params = array();
                $params['pfc_no'] = $pfc_no;
                $params['mobile_name'] = $mobile_name;
                $params['mobile_no'] = $mobile_no;
                $params['send_sms'] = $send_sms;
                $params['whatsapp'] = $whatsapp;
                $params['created_date'] = date('Y-m-d H:i:s');

                $table_name = "master_pfc_mobile_no";
                $this->common_model->insert_data($table_name, $params);
            }
            else
            {
                $params['send_sms'] = $send_sms;
                $params['whatsapp'] = $whatsapp;
                $params['updated_date'] = date('Y-m-d H:i:s');

                $where = array('id' => $mobile_data->id);
                
                $table_name = "master_pfc_mobile_no";
                $this->common_model->update_records($table_name, $params, $where);
            }
        }
    }

    public function insert_emails($pfc_no, $data, $delete = 1)
    {
        if ($delete == 1)
        {
            $old_data = $this->landmark_model->get_emails($pfc_no);
            foreach ($old_data as $old_email) 
            {
                $email_name = $old_email->email_name;
                $email_address = $old_email->email_address;

                $is_exists = 0;

                foreach ($data as $email) 
                {        
                    if ($email->email_name == $email_name && $email->email_address == $email_address)
                    {
                        $is_exists = 1;
                    }
                }

                if ($is_exists == 0)
                {
                    $table_name = "master_pfc_emails";
                    $where = array('id' => $old_email->id);

                    $id = $this->common_model->delete_records($table_name, $where);
                }
            }
        }

        foreach ($data as $email) 
        {
            $email_name = $email->email_name;
            $email_address = $email->email_address;
            $send_email = $email->send_email;

            $email_data = $this->landmark_model->get_email($pfc_no, $email_name, $email_address);
            if ($email_data->id == '')
            {
                $params = array();
                $params['pfc_no'] = $pfc_no;
                $params['email_name'] = $email_name;
                $params['email_address'] = $email_address;
                $params['send_email'] = $send_email;
                $params['created_date'] = date('Y-m-d H:i:s');

                $table_name = "master_pfc_emails";
                $this->common_model->insert_data($table_name, $params);
            }
            else
            {
                $params['send_email'] = $send_email;
                $params['updated_date'] = date('Y-m-d H:i:s');

                $where = array('id' => $email_data->id);

                $table_name = "master_pfc_emails";
                $this->common_model->update_records($table_name, $params, $where);
            }
        }
    }

    public function insert_members($pfc_no, $data)
    {
        foreach ($data as $family_member) 
        {
            $new_file_name = $pfc_no . "_" . $family_member->file_name;

            $params = array();
            $params['pfc_no'] = $pfc_no;
            $params['first_name'] = $family_member->first_name;
            $params['middle_name'] = $family_member->middle_name;
            $params['family_surname'] = $family_member->family_surname;
            $params['relation_with_head'] = $family_member->relation_with_head;
            $params['marital_status'] = $family_member->marital_status;
            $params['blood_group'] = $family_member->blood_group;
            $params['degree'] = $family_member->degree;
            $params['study_detail'] = $family_member->study_detail;
            $params['birthdate'] = $family_member->birthdate;
            $params['mobile_no'] = $family_member->mobile_no;
            $params['send_sms'] = $family_member->send_sms;
            $params['whatsapp'] = $family_member->whatsapp;
            $params['gender'] = $family_member->gender;
            $params['present_activity'] = $family_member->present_activity;
            $params['fil_name'] = $family_member->fil_name;
            $params['fil_vatani'] = $family_member->fil_vatani;
            $params['death_date'] = $family_member->death_date;
            $params['is_exists'] = $family_member->is_exists;
            $params['display_order'] = $family_member->display_order;
            $params['file_name'] = $new_file_name;
            $params['created_date'] = date('Y-m-d H:i:s');

            rename(USER_FILES_PATH . "tmp/" . $family_member->file_name, USER_FILES_PATH . $new_file_name);

            $table_name = "master_family_details";
            $this->common_model->insert_data($table_name, $params);
        }
    }
}
