<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Event extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('excel');
    }

    public function lists_event_pfc($event_id)
    {
        $event_details = get_event_details($event_id);
        $group_names = explode(",", $event_details->group_names);

        $pfc_nos = array();

        foreach ($group_names as $group_name) 
        {
            $group_pfc_nos = get_pfc_nos($group_name);
            foreach ($group_pfc_nos as $group_pfc_no) 
            {
                $mobile_no = get_head_mobile_no($group_pfc_no->pfc_no)->mobile_no;
                if ($mobile_no == '')
                {
                    $pfc_nos[] = $group_pfc_no->pfc_no;
                }
            }
        }

        print_r($pfc_nos);
    }

    public function index()
    {
        $data['module'] = 'event/index';
        $data['current_page'] = "event_manage";
        $data['module_title'] = "Event Management";
        $data['page_title'] = CLIENT_NAME . " - Event management";
        $this->load->view('index', $data);
    }

    public function lists_events()
    {
        $data = get_events();
        foreach ($data as $list) 
        {
            if ($list->image_file != '')
                $list->image_file_path = EVENTS_URL . $list->image_file;
        }

        $result['status'] = TRUE;
        $result['data'] = $data;

        echo json_encode($result);
    }

    public function add_event()
    {
        $data['module'] = 'event/add_event';
        $data['current_page'] = "event_manage";
        $data['module_title'] = "Add Event";
        $data['page_title'] = CLIENT_NAME . " - Event Management";
        $data['volunteers'] = $this->landmark_model->get_volunteers();
        $data['groups'] = $this->landmark_model->get_groups();
        $this->load->view('index', $data);
    }

    public function edit_event($id)
    {
        $details = get_event_details($id);

        if ($details->image_file != '')
            $details->image_file_path = EVENTS_URL . $details->image_file;

        $data['details'] = $details;
        $data['module'] = 'event/add_event';
        $data['current_page'] = "event_manage";
        $data['module_title'] = "Edit Event";
        $data['page_title'] = CLIENT_NAME . " - Event Management";
        $data['volunteers'] = $this->landmark_model->get_volunteers();
        $data['groups'] = $this->landmark_model->get_groups();
        $this->load->view('index', $data);
    }

    public function save_event()
    {
        $id = $this->input->post('txt_id');

        $params = array();
        $params['is_exhibition'] = 0;

        $is_exhibition = $this->input->post('chkExhibition');
        if (isset($is_exhibition))
            $params['is_exhibition'] = 1;

        $params['title'] = $this->input->post('txtTitle');
        $params['description'] = $this->input->post('txtDescription');
        $params['address'] = $this->input->post('txtAddress');
        $params['city'] = $this->input->post('txtCity');
        $params['start_date'] = convert_date_ymd($this->input->post('txtStartDate'));
        $params['end_date'] = convert_date_ymd($this->input->post('txtEndDate'));
        $params['groups'] = implode(",", $this->input->post('ddlGroups'));
        $params['admin_volunteer'] = $this->input->post('ddlAdminVolunteer');
        $params['age_range_start'] = $this->input->post('txtAgeRangeStart');
        $params['age_range_end'] = $this->input->post('txtAgeRangeEnd');
        $params['organizer'] = $this->input->post('txtOrganizer');
        $params['total_participants'] = $this->input->post('txtParticipants');
        $params['p_starting_no'] = $this->input->post('txtPStartingNo');
        $params['member_selection_type'] = $this->input->post('ddlMemberSelection');
        $params['whatsapp_token'] = $this->input->post('txtWhatsapToken');

        if (!empty($_FILES['txtImage']['name']))
        {
            $file_status = upload_image($_FILES['txtImage'], EVENTS_PATH);
            $params['image_file'] = $file_status['image'];
        }

        $is_paid = $this->input->post('chkPaid');
        if (isset($is_paid))
        {
            $params['is_paid'] = 1;
            $params['amount'] = $this->input->post('txtAmount');
            $params['amount_type'] = $this->input->post('ddlAmountType');

            $params['cancel_charge'] = $this->input->post('txtCancelCharges');
            $params['cancel_charge_detail'] = $this->input->post('ddlCancelChargeDetail');
            $params['cancel_charge_type'] = $this->input->post('ddlCancelChargeType');
        }
        else
        {
            $params['is_paid'] = 0;
            $params['amount'] = NULL;
            $params['amount_type'] = NULL;
        }

        $field_ids = $this->input->post('txtFieldId');
        $field_titles = $this->input->post('txtFieldTitle');
        $field_values = $this->input->post('txtFieldValue');

        $table_name = 'tbl_events';

        if (empty($id))
        {
            $params['event_code'] = time();

            $params['created_date'] = date('Y-m-d H:i:s');
            $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];

            $id = $this->common_model->insert_data($table_name, $params);

            if (count($field_titles) == count($field_values))
            {
                for ($i=0; $i < count($field_titles); $i++) 
                {
                    if ($field_titles[$i] != '' && $field_values[$i] != '')
                    {
                        $params = array();
                        $params['event_id'] = $id;
                        $params['field_title'] = $field_titles[$i];
                        $params['field_values'] = $field_values[$i];
                        $params['created_date'] = date('Y-m-d H:i:s');
                        $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];
                        
                        $table_name = 'tbl_event_questionnaire';
                        $this->common_model->insert_data($table_name, $params);
                    }
                }
            }

            $result['status'] = TRUE;
            $result['message'] = "Event added successfully.";
        }
        else
        {
            $params['updated_date'] = date('Y-m-d H:i:s');
            $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

            $where = array('id' => $id);
            
            $this->common_model->update_records($table_name, $params, $where);

            for ($i=0; $i < count($field_ids); $i++) 
            { 
                if ($field_titles[$i] != '' && $field_values[$i] != '')
                {
                    $params = array();
                    $params['field_title'] = $field_titles[$i];
                    $params['field_values'] = $field_values[$i];
                    $params['updated_date'] = date('Y-m-d H:i:s');
                    $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];
                    
                    $where = array('id' => $field_ids[$i]);

                    $table_name = 'tbl_event_questionnaire';
                    $this->common_model->update_records($table_name, $params, $where);
                }
            }

            if ((count($field_titles) > count($field_ids)) && (count($field_titles) == count($field_values)))
            {
                for ($i=count($field_ids); $i < count($field_titles); $i++) 
                {
                    if ($field_titles[$i] != '' && $field_values[$i] != '')
                    {
                        $params = array();
                        $params['event_id'] = $id;
                        $params['field_title'] = $field_titles[$i];
                        $params['field_values'] = $field_values[$i];
                        $params['created_date'] = date('Y-m-d H:i:s');
                        $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];
                        
                        $table_name = 'tbl_event_questionnaire';
                        $this->common_model->insert_data($table_name, $params);
                    }
                }
            }
            
            $result['status'] = TRUE;
            $result['message'] = "Event edited successfully.";
        }

        echo json_encode($result);
    }

    public function delete_event()
    {
        $id = $this->input->post('id');

        $where = array('id' => $id);

        $table_name = "tbl_events";
        $this->common_model->delete_records($table_name, $where);

        $result['status'] = TRUE;
        $result['message'] = "Event deleted successfully.";

        echo json_encode($result);
    }

    public function delete_event_image()
    {
        $id = $this->input->post('id');

        $params = array();
        $params['image_file'] = NULL;

        $where = array('id' => $id);

        $table_name = "tbl_events";
        $this->common_model->update_records($table_name, $params, $where);

        $result['status'] = TRUE;
        $result['message'] = "Event image deleted successfully.";

        echo json_encode($result);
    }

    public function delete_event_question()
    {
        $id = $this->input->post('id');

        $where = array('id' => $id);

        $table_name = "tbl_event_questionnaire";
        $this->common_model->delete_records($table_name, $where);

        $result['status'] = TRUE;
        $result['message'] = "Event Question deleted successfully.";

        echo json_encode($result);
    }

    public function manage()
    {
        $event_id = $this->input->post('event_id');
        $details = get_event_details($event_id);

        if ($details->image_file != '')
            $details->image_file_path = EVENTS_URL . $details->image_file;

        $volunteers_ids = $event_details->admin_volunteer;
        if ($event_details->volunteers != '')
            $volunteers_ids .= ', ' . $event_details->volunteers;

        $volunteers = $this->landmark_model->get_volunteers($volunteers_ids);

        $event_pfc_numbers = $this->landmark_model->get_event_pfc_numbers($event_id, 1);

        $data['details'] = $details;
        $data['volunteers'] = $this->landmark_model->get_volunteers();
        $data['event_volunteers'] = $volunteers;
        $data['event_pfc_numbers'] = $event_pfc_numbers;
        $data['rooms_capacity'] = get_dharmshala_rooms_capacity($event_id);
        $data['dharmshalas'] = $this->landmark_model->get_event_dharmshala($event_id);
        $data['module'] = 'event/event_manage';
        $data['current_page'] = "Event_" . $event_id;
        $data['module_title'] = "Event Management";
        $data['page_title'] = CLIENT_NAME . " - Event management";
        $this->load->view('index', $data);
    }

    public function view_event_messages($event_id)
    {
        $details = get_event_details($event_id);

        if ($details->image_file != '')
            $details->image_file_path = EVENTS_URL . $details->image_file;

        $data['details'] = $details;
        $data['module'] = 'event/event_messages';
        $data['current_page'] = "event_manage";
        $data['module_title'] = "Event Messages";
        $data['page_title'] = CLIENT_NAME . " - Event Members";
        $this->load->view('index', $data);
    }

    public function lists_event_messages()
    {
        $event_id = $this->input->post('event_id');

        $data = $this->landmark_model->get_event_messages($event_id);
        foreach ($data as $list) 
        {
            if ($list->image_file != '')
                $list->image_file_path = EVENTS_URL . $list->image_file;
        }

        $result['status'] = TRUE;
        $result['data'] = $data;

        echo json_encode($result);
    }

    public function event_members($event_id)
    {
        $details = get_event_details($event_id);

        if ($details->image_file != '')
            $details->image_file_path = EVENTS_URL . $details->image_file;

        $data['details'] = $details;
        $data['module'] = 'event/event_members';
        $data['current_page'] = "event_manage";
        $data['module_title'] = "Event Members";
        $data['page_title'] = CLIENT_NAME . " - Event Members";
        $this->load->view('index', $data);
    }

    public function lists_event_members()
    {
        $event_id = $this->input->post('event_id');
        $payment = $this->input->post('payment');

        $received = -1;
        if ($payment == '')
            $received = -1;
        else if ($payment == 1)
            $received = 1;
        else if ($payment == 2)
            $received = 0;
        else
            $received = $payment;

        $data = get_event_members($event_id, $received);

        $result['status'] = TRUE;
        $result['data'] = $data;

        echo json_encode($result);
    }

    public function payment_received($event_pfc_id, $total_amount)
    {
        $params = array();
        $params['received_amount'] = $total_amount;
        $params['is_received'] = 1;

        if ($this->session->userdata['logged_in']['TYPE'] == 3)
        {
            $params['received_date'] = date('Y-m-d H:i:s');
            $params['received_by'] = $this->session->userdata['logged_in']['USER_ID'];
        }
        else
        {
            $params['updated_date'] = date('Y-m-d H:i:s');
            $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];
        }
        
        $where = array("id" => $event_pfc_id);

        $table_name = "tbl_event_pfcs";
        $this->common_model->update_records($table_name, $params, $where);
    }

    public function confirm_payment()
    {
        $event_id = $this->input->post('event_id');
        $pfc_no = $this->input->post('pfc_no');
        $event_pfc_id = $this->input->post('event_pfc_id');

        $event_pfc_details = get_event_pfc_details($event_id, $pfc_no);

        $this->payment_received($event_pfc_id, $event_pfc_details->total_amount);

        $details = get_event_details($event_id);
        $starting_no = $details->p_starting_no;
        $total_participants = $details->total_participants;

        $c_reg_numbers = [];
        $w_reg_numbers = [];

        $max_number = $total_participants + 1;

        $event_members = $this->landmark_model->get_event_pfc_members($event_pfc_id);
        foreach ($event_members as $event_member) 
        {
            $is_confirm = 1;
            $reg_number = $this->landmark_model->get_event_registration_number($event_id, $is_confirm);
            if ($reg_number == 0)
            {
                $reg_number = $starting_no;

                if ($starting_no == 0)
                    $reg_number = 1;
            }
            else
                $reg_number = $reg_number + 1;

            if ($total_participants != 0 && $reg_number >= $max_number)
            {
                $is_confirm = 0;
                $reg_number = $this->landmark_model->get_event_registration_number($event_id, $is_confirm);

                if ($reg_number == 0)
                    $reg_number = 1;
                else
                    $reg_number = $reg_number + 1;
            }

            if ($is_confirm == 1)
                $c_reg_numbers[] = $reg_number;
            else if ($is_confirm == 0)
                $w_reg_numbers[] = $reg_number;
    
            $params = array();
            $params['registration_number'] = $reg_number;
            $params['is_confirm'] = $is_confirm;
            $params['registration_number_original'] = $reg_number;
            $params['is_confirm_original'] = $is_confirm;
            $params['updated_date'] = date('Y-m-d H:i:s');
            $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];
            
            $where = array("id" => $event_member->id);

            $table_name = "tbl_event_members";
            $this->common_model->update_records($table_name, $params, $where);
        }

        $str_reg_numbers = '';
        if (count($c_reg_numbers) > 0)
            $str_reg_numbers .= 'C-' . min($c_reg_numbers) . ' to ' . max($c_reg_numbers); 
        if (count($w_reg_numbers) > 0)
            $str_reg_numbers .= ', W-' . min($w_reg_numbers) . ' to ' . max($w_reg_numbers); 

        $mobile_no = get_head_mobile_no($pfc_no)->mobile_no;

        $head_details = get_head_details($pfc_no);
        $member_name = $head_details->first_name;

        send_sms_event_payment_received([$mobile_no], $member_name, $details->title, $total_participants, $str_reg_numbers, $details->organizer);

        $result['status'] = TRUE;
        $result['message'] = "Payment received for this member.";

        echo json_encode($result);
    }

    public function refund_payment()
    {
        $event_id = $this->input->post('event_id');
        $pfc_no = $this->input->post('pfc_no');
        $event_pfc_id = $this->input->post('event_pfc_id');

        $params = array();
        $params['is_refunded'] = 1;
        $params['refunded_date'] = date('Y-m-d H:i:s');
        $params['refunded_by'] = $this->session->userdata['logged_in']['USER_ID'];
        $params['updated_date'] = date('Y-m-d H:i:s');
        $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];
        
        $where = array("id" => $event_pfc_id);

        $table_name = "tbl_event_pfcs";
        $this->common_model->update_records($table_name, $params, $where);

        $result['status'] = TRUE;
        $result['message'] = "Payment refunded for this member.";

        echo json_encode($result);
    }

    public function upload_event_guests()
    {
        $event_id = $this->input->post('eg_event_id');
        $event_details = get_event_details($event_id);

        if (isset($_FILES['txtFile']['name']))
        {
            $ext = end(explode('.', $_FILES['txtFile']['name']));
            if ($ext != 'xlsx' && $ext != 'xls' && $ext != 'xlsb' && $ext != 'xlt')
            {
                $result['status'] = FALSE;
                $result['message'] = "File type Not allowed.";

                echo json_encode($result);

                return;
            }

            $file_path = $_FILES['txtFile']['tmp_name'];
            $excel_obj = PHPExcel_IOFactory::load($file_path);

            foreach ($excel_obj->getWorksheetIterator() as $worksheet)
            {
                $donor_name = $worksheet->getCellByColumnAndRow(0, 1)->getValue();
                $guest_name = $worksheet->getCellByColumnAndRow(1, 1)->getValue();
                $gender = $worksheet->getCellByColumnAndRow(2, 1)->getValue();
                $age = $worksheet->getCellByColumnAndRow(3, 1)->getValue();
                $mobile_no = $worksheet->getCellByColumnAndRow(4, 1)->getValue();
                $donor_pfc_no = $worksheet->getCellByColumnAndRow(5, 1)->getValue();

                if ($donor_name != 'Donor Name' || $guest_name != 'Guest Name' || $gender != 'Gender' || $age != 'Age' || $mobile_no != 'Mobile No.' || $donor_pfc_no != 'Donor PFC No.')
                {
                    $result['status'] = FALSE;
                    $result['message'] = "File structure is not valid.";

                    echo json_encode($result);

                    return;
                }

                $totalrow = $worksheet->getHighestRow();
                $totalcolumn = $worksheet->getHighestColumn();

                if ($totalrow > $event_details->p_starting_no)
                {
                    $result['status'] = FALSE;
                    $result['message'] = "Maximum " . ($event_details->p_starting_no - 1) . " guests are allowed.";

                    echo json_encode($result);

                    return;
                }

                for ($i = 2; $i <= $totalrow; $i++)
                {
                    $donor_name = $worksheet->getCellByColumnAndRow(0, $i)->getValue();
                    $guest_name = $worksheet->getCellByColumnAndRow(1, $i)->getValue();
                    $gender = $worksheet->getCellByColumnAndRow(2, $i)->getValue();
                    $age = $worksheet->getCellByColumnAndRow(3, $i)->getValue();
                    $mobile_no = $worksheet->getCellByColumnAndRow(4, $i)->getValue();
                    $donor_pfc_no = $worksheet->getCellByColumnAndRow(5, $i)->getValue();

                    $reg_number = $this->landmark_model->get_event_guest_registration_number($event_id);
                    if ($reg_number == 0)
                        $reg_number = 1;
                    else
                        $reg_number = $reg_number + 1;

                    $params = array();
                    $params['event_id'] = $event_id;
                    $params['donor_name'] = $donor_name;
                    $params['guest_name'] = $guest_name;
                    $params['gender'] = $gender;
                    $params['age'] = $age;
                    $params['mobile_no'] = $mobile_no;
                    $params['donor_pfc_no'] = $donor_pfc_no;

                    $guest_details = $this->landmark_model->check_guest_details($event_id, $params);
                    if (empty($guest_details))
                    {
                        $params['registration_number'] = $reg_number;
                        $params['created_date'] = date('Y-m-d H:i:s');
                        $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];

                        $table_name = "tbl_event_guests";
                        $this->common_model->insert_data($table_name, $params);
                    }
                    else
                    {
                        $params['updated_date'] = date('Y-m-d H:i:s');
                        $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

                        $where = array("id" => $guest_details->id);

                        $table_name = "tbl_event_guests";
                        $this->common_model->update_records($table_name, $params, $where);
                    }
                }
            }
        }

        $result['status'] = TRUE;
        $result['message'] = "Guests uploaded successfully.";

        echo json_encode($result);
    }

    public function send_whatsapp()
    {
        $send_to = $this->input->post('ddlSendTo');
        $send_to_name = $this->input->post('send_to_name');
        $event_id = $this->input->post('event_id');
        $message = $this->input->post('txtMessage');

        $image_file = '';
        if (!empty($_FILES['txtImage']['name']))
        {
            $file_status = upload_image($_FILES['txtImage'], EVENTS_PATH);
            $image_file = $file_status['image'];
        }

        $event_details = get_event_details($event_id);
        $group_names = explode(",", $event_details->group_names);

        $whatsapp_mobile_numbers = array();

        if ($send_to == '')
        {
            foreach ($group_names as $group_name) 
            {
                $group_pfc_nos = get_pfc_nos($group_name);
                foreach ($group_pfc_nos as $group_pfc_no) 
                {
                    $mobile_numbers = get_whatsapp_mobile_numbers($group_pfc_no->pfc_no);
                    foreach ($mobile_numbers as $mobile_number) 
                    {
                        $mobile_no = $mobile_number->mobile_no;
                        $mobile_no = str_replace('+', '', $mobile_no);
                        $mobile_no = (strlen($mobile_no) == 10) ? "91" . $mobile_no : $mobile_no;

                        array_push($whatsapp_mobile_numbers, $mobile_no);
                    }
                }
            }
        }
        else if ($send_to == 1)
        {
            $event_members = $this->landmark_model->get_event_registered_pfc_numbers($event_id);
            foreach ($event_members as $event_member) 
            {
                $mobile_numbers = get_whatsapp_mobile_numbers($event_member->pfc_no);
                foreach ($mobile_numbers as $mobile_number) 
                {
                    $mobile_no = $mobile_number->mobile_no;
                    $mobile_no = str_replace('+', '', $mobile_no);
                    $mobile_no = (strlen($mobile_no) == 10) ? "91" . $mobile_no : $mobile_no;

                    array_push($whatsapp_mobile_numbers, $mobile_no);
                }
            }
        }
        else if ($send_to == 2)
        {
            $event_members = $this->landmark_model->get_event_registered_pfc_numbers($event_id, 1);
            foreach ($event_members as $event_member) 
            {
                $mobile_numbers = get_whatsapp_mobile_numbers($event_member->pfc_no);
                foreach ($mobile_numbers as $mobile_number) 
                {
                    $mobile_no = $mobile_number->mobile_no;
                    $mobile_no = str_replace('+', '', $mobile_no);
                    $mobile_no = (strlen($mobile_no) == 10) ? "91" . $mobile_no : $mobile_no;

                    array_push($whatsapp_mobile_numbers, $mobile_no);
                }
            }
        }
        else if ($send_to == 3)
        {
            $event_members = $this->landmark_model->get_event_registered_pfc_numbers($event_id, 0);
            foreach ($event_members as $event_member) 
            {
                $mobile_numbers = get_whatsapp_mobile_numbers($event_member->pfc_no);
                foreach ($mobile_numbers as $mobile_number) 
                {
                    $mobile_no = $mobile_number->mobile_no;
                    $mobile_no = str_replace('+', '', $mobile_no);
                    $mobile_no = (strlen($mobile_no) == 10) ? "91" . $mobile_no : $mobile_no;

                    array_push($whatsapp_mobile_numbers, $mobile_no);
                }
            }
        }
        else if ($send_to == 4)
        {
            $pfc_numbers = [];

            $event_members = $this->landmark_model->get_event_confirmed_member_list($event_id);
            foreach ($event_members as $event_member) 
            {
                $pfc_numbers[] = $event_member->pfc_no;
            }

            $pfc_numbers = array_unique($pfc_numbers);

            foreach ($pfc_numbers as $pfc_no) 
            {
                $mobile_numbers = get_whatsapp_mobile_numbers($pfc_no);
                foreach ($mobile_numbers as $mobile_number) 
                {
                    $mobile_no = $mobile_number->mobile_no;
                    $mobile_no = str_replace('+', '', $mobile_no);
                    $mobile_no = (strlen($mobile_no) == 10) ? "91" . $mobile_no : $mobile_no;

                    array_push($whatsapp_mobile_numbers, $mobile_no);
                }
            }
        }
        else if ($send_to == 5)
        {
            $event_members = $this->landmark_model->get_event_confirmed_member_list($event_id);
            foreach ($event_members as $event_member) 
            {
                $mobile_no = $event_member->mobile_no;
                if (!empty($mobile_no))
                {
                    $mobile_no = str_replace('+', '', $mobile_no);
                    $mobile_no = (strlen($mobile_no) == 10) ? "91" . $mobile_no : $mobile_no;

                    $whatsapp_mobile_numbers[] = $mobile_no;
                }
            }
        }
        else if ($send_to == 6)
        {
            $volunteer_array = $event_details->volunteer_array;
            foreach ($volunteer_array as $volunteer) 
            {
                $volunteer_details = $this->landmark_model->get_volunteer_details($volunteer);

                $mobile_no = $volunteer_details->mobile_no;
                $mobile_no = str_replace('+', '', $mobile_no);
                $mobile_no = (strlen($mobile_no) == 10) ? "91" . $mobile_no : $mobile_no;

                array_push($whatsapp_mobile_numbers, $mobile_no);
            }
        }

        $whatsapp_mobile_numbers = array_unique($whatsapp_mobile_numbers);

        $image_url = '';
        if ($image_file != '')
            $image_url = EVENTS_URL . $image_file;

        $multi_array = array_chunk($whatsapp_mobile_numbers, 150);
        foreach ($multi_array as $array_mobile_numbers)
        {
            $str_mobile_numbers = implode(",", $array_mobile_numbers);

            $request = get_wapp_url($str_mobile_numbers, $message, $event_details->whatsapp_token, $image_url);
            $response = send_wapp_message($str_mobile_numbers, $message, $event_details->whatsapp_token, $image_url);

            $params = array();
            $params['event_id'] = $event_id;
            $params['send_to'] = $send_to_name;
            $params['message'] = $message;
            $params['image_file'] = $image_file;
            $params['mobile_numbers'] = $str_mobile_numbers;
            $params['mobile_count'] = count($array_mobile_numbers);
            $params['request'] = $request;
            $params['response'] = $response;
            $params['sent_date'] = date('Y-m-d H:i:s');    
            $params['created_date'] = date('Y-m-d H:i:s');
            $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];

            $table_name = "tbl_event_messages";
            $this->common_model->insert_data($table_name, $params);
        }

        $result['status'] = TRUE;
        $result['message'] = "Whatsapp message sent successfully.";

        echo json_encode($result);
    }

    public function get_family_members()
    {
        $pfc_no = $this->input->post('pfc_no');

        $family_members = $this->landmark_model->get_existing_family_members($pfc_no);

        $result['status'] = TRUE;
        $result['data'] = $family_members;

        echo json_encode($result);
    }

    public function get_member_details()
    {
        $pfc_no = $this->input->post('pfc_no');
        $member_id = $this->input->post('member_id');

        $pfc_details = $this->landmark_model->get_pfc_details($pfc_no);
        $member_details = $this->landmark_model->get_family_member_details($pfc_no, $member_id);

        $member_name = $member_details->first_name . ' ' . $member_details->middle_name . ' ' . $member_details->family_surname;

        $details = $this->landmark_model->get_volunteer($pfc_no, $member_name);
        if (!empty($details))
        {
            $result['status'] = FALSE;
            $result['message'] = 'The Volunteer already exists.';
        }
        else
        {
            $result['status'] = TRUE;
            $result['pfc_details'] = $pfc_details;
            $result['member_details'] = $member_details;
        }

        echo json_encode($result);
    }

    public function manage_volunteers()
    {
        $data['module'] = 'event/event_volunteers';
        $data['current_page'] = "event_volunteers";
        $data['module_title'] = "Manage Event Volunteers";
        $data['page_title'] = CLIENT_NAME . " - Event Management";
        $data['events'] = get_events();
        $data['volunteers'] = $this->landmark_model->get_volunteers();
        $this->load->view('index', $data);
    }

    public function get_event_volunteers()
    {
        $event_id = $this->input->post('event_id');

        $event_details = get_event_details($event_id);

        $result['status'] = TRUE;
        $result['volunteers'] = $event_details->volunteer_array;

        echo json_encode($result);
    }

    public function save_event_volunteers()
    {
        $event_id = $this->input->post('event_id');
        $volunteers = implode(",", $this->input->post('ddlVolunteers'));

        $params = array();
        $params['volunteers'] = $volunteers;
        $params['updated_date'] = date('Y-m-d H:i:s');
        $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

        $where = array('id' => $event_id);
        
        $table_name = 'tbl_events';
        $this->common_model->update_records($table_name, $params, $where);

        $result['status'] = TRUE;
        $result['message'] = 'Volunteers updated successfully.';

        echo json_encode($result);
    }

    public function volunteers()
    {
        $data['module'] = 'event/volunteers';
        $data['current_page'] = "volunteers";
        $data['module_title'] = "Volunteers";
        $data['page_title'] = CLIENT_NAME . " - Event Volunteers";
        $this->load->view('index', $data);
    }

    public function lists_volunteers()
    {
        $data = $this->landmark_model->get_volunteers();

        $result['status'] = TRUE;
        $result['data'] = $data;

        echo json_encode($result);
    }

    public function add_volunteer()
    {
        $data['module'] = 'event/add_volunteer';
        $data['current_page'] = "volunteers";
        $data['module_title'] = "Add Volunteer";
        $data['page_title'] = CLIENT_NAME . " - Event Volunteers";
        $data['pfc_nos'] = get_all_pfc_nos();
        $this->load->view('index', $data);
    }

    public function edit_volunteer($id)
    {
        $details = $this->landmark_model->get_volunteer_details($id);
        $family_members = $this->landmark_model->get_existing_family_members($details->pfc_no);

        $data['details'] = $details;
        $data['module'] = 'event/add_volunteer';
        $data['current_page'] = "volunteers";
        $data['module_title'] = "Edit Volunteer";
        $data['page_title'] = CLIENT_NAME . " - Event Volunteers";
        $data['pfc_nos'] = get_all_pfc_nos();
        $data['members'] = $family_members;
        $this->load->view('index', $data);
    }

    public function save_volunteer()
    {
        $id = $this->input->post('txt_id');

        $params = array();
        $params['pfc_no'] = $this->input->post('ddlPFCNo');
        $params['name'] = trim($this->input->post('member_name'));
        $params['mobile_no'] = $this->input->post('txtMobileNo');
        $params['address'] = $this->input->post('txtAddress');

        $table_name = 'tbl_volunteers';

        if (empty($id))
        {
            $params['password'] = $this->input->post('txtPassword');
    
            $params['created_date'] = date('Y-m-d H:i:s');
            $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];

            $id = $this->common_model->insert_data($table_name, $params);

            $result['status'] = TRUE;
            $result['message'] = "Volunteer added successfully.";
        }
        else
        {
            $details = $this->landmark_model->get_volunteer_details($id);
            if ($details->password != $this->input->post('txtPassword'))
            {
                $result['status'] = FALSE;
                $result['message'] = "Password is not correct.";

                echo json_encode($result);

                return;
            }
            else
            {
                $params['updated_date'] = date('Y-m-d H:i:s');
                $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

                $where = array('id' => $id);
                
                $this->common_model->update_records($table_name, $params, $where);
            
                $result['status'] = TRUE;
                $result['message'] = "Volunteer edited successfully.";
            }
        }

        echo json_encode($result);
    }

    public function delete_volunteer()
    {
        $id = $this->input->post('id');

        $where = array('id' => $id);

        $table_name = "tbl_volunteers";
        $this->common_model->delete_records($table_name, $where);

        $result['status'] = TRUE;
        $result['message'] = "Volunteer deleted successfully.";

        echo json_encode($result);
    }

    public function forgot_pwd_volunteer()
    {
        $id = $this->input->post('id');
        $details = $this->landmark_model->get_volunteer_details($id);

        $message = 'Your Password is ' . $details->password;

        $mobile_no = $details->mobile_no;
        $mobile_no = str_replace('+', '', $mobile_no);
        $mobile_no = (strlen($mobile_no) == 10) ? "91" . $mobile_no : $mobile_no;

        $response = send_wapp_message($mobile_no, $message, '');
        if ($response == NULL)
        {
            $result['status'] = FALSE;
            $result['message'] = "Something went wrong.";

            echo json_encode($result);

            return;
        }

        $response = json_decode($response);

        if ($response->status == 'success')
        {
            $result['status'] = TRUE;
            $result['message'] = "The Password has sent to your registered mobile number.";
        }
        else
        {
            $result['status'] = FALSE;
            $result['message'] = "Something went wrong.";
        }

        echo json_encode($result);
    }

    public function get_volunteers()
    {
        $event_id = $this->input->post('event_id');

        $event_details = get_event_details($event_id);

        $volunteers_ids = $event_details->admin_volunteer;
        if ($event_details->volunteers != '')
            $volunteers_ids .= ', ' . $event_details->volunteers;

        $volunteers = $this->landmark_model->get_volunteers($volunteers_ids);

        $result['status'] = TRUE;
        $result['volunteers'] = $volunteers;

        echo json_encode($result);
    }

    public function payment_report()
    {
        $data['module'] = 'event/payment_report';
        $data['current_page'] = "payment_report";
        $data['module_title'] = "Payment Report";
        $data['page_title'] = CLIENT_NAME . " - Payment Report";
        $data['events'] = get_events();
        $data['volunteers'] = $this->landmark_model->get_volunteers();
        $this->load->view('index', $data);
    }

    public function lists_payment_report()
    {
        $event_id = $this->input->post('event_id');
        $volunteer_id = $this->input->post('volunteer_id');
        $date = $this->input->post('date');

        if ($date != '')
            $date = convert_date_ymd($date);

        $data = [];
        if ($event_id != '')
            $data = get_event_members($event_id, 1, $volunteer_id, $date);

        $result['status'] = TRUE;
        $result['data'] = $data;

        echo json_encode($result);
    }

    public function member_report()
    {
        $_SESSION['TICKET_CNT'] = 30;

        $data['module'] = 'event/member_report';
        $data['current_page'] = "member_report";
        $data['module_title'] = "Member Report";
        $data['page_title'] = CLIENT_NAME . " - Member Report";
        $data['events'] = get_events();
        $this->load->view('index', $data);
    }

    public function lists_member_report()
    {
        $event_id = $this->input->post('event_id');
        $is_confirm = $this->input->post('is_confirm');
        $train_type = $this->input->post('train_type');
        $requested = $this->input->post('requested');

        $data = [];
        if ($event_id != '')
            $data = $this->landmark_model->get_event_member_list($event_id, $is_confirm, $train_type, $requested);

        $result['status'] = TRUE;
        $result['data'] = $data;

        echo json_encode($result);
    }

    public function export_event_members_excel()
    {
        $event_id = $this->input->get('event_id');
        $payment = $this->input->get('payment');

        $received = -1;
        if ($payment == '')
            $received = -1;
        else if ($payment == 1)
            $received = 1;
        else if ($payment == 2)
            $received = 0;
        else
            $received = $payment;

        $data = get_event_members($event_id, $received);

        export_event_members_excel_file('Event_Members_' . date('Y_m_d_H_i_s') . '.xls', 'Event Members', $data);
    }

    public function export_event_member_report()
    {
        $event_id = $this->input->get('event_id');
        $is_confirm = $this->input->get('is_confirm');
        $train_type = $this->input->get('train_type');
        $requested = $this->input->get('requested');

        $data = $this->landmark_model->get_event_member_list($event_id, $is_confirm, $train_type, $requested);

        export_event_member_report('Event_Member_Details_' . date('Y_m_d_H_i_s') . '.xls', 'Event Member Details', $data);
    }

    public function export_event_member_railway_file()
    {
        $event_id = $this->input->get('event_id');
        $is_confirm = $this->input->get('is_confirm');
        $train_type = $this->input->get('train_type');
        $requested = $this->input->get('requested');

        $data = $this->landmark_model->get_event_member_list($event_id, $is_confirm, $train_type, $requested);

        export_event_member_railway_file('Event_Member_Railway_Details_' . date('Y_m_d_H_i_s') . '.xls', 'Event Member Details', $data);
    }

    public function upload_event_details()
    {
        $file_type = $this->input->post('file_type');
        if ($file_type == 1)
        {
            $this->upload_event_train_details();
        }
        else if ($file_type == 2)
        {
            $this->upload_event_bus_details();
        }
    }

    private function upload_event_bus_details()
    {
        $event_id = $this->input->post('et_event_id');
        $event_details = get_event_details($event_id);

        if (isset($_FILES['txtFile']['name']))
        {
            $ext = end(explode('.', $_FILES['txtFile']['name']));
            if ($ext != 'xlsx' && $ext != 'xls' && $ext != 'xlsb' && $ext != 'xlt')
            {
                $result['status'] = FALSE;
                $result['message'] = "File type Not allowed.";

                echo json_encode($result);

                return;
            }

            $file_path = $_FILES['txtFile']['tmp_name'];
            $excel_obj = PHPExcel_IOFactory::load($file_path);

            $worksheet = $excel_obj->getSheet(0);

            $registration_code = $worksheet->getCellByColumnAndRow(0, 1)->getValue();
            $d_bus_no = $worksheet->getCellByColumnAndRow(1, 1)->getValue();
            $a_bus_no = $worksheet->getCellByColumnAndRow(2, 1)->getValue();

            if ($registration_code != 'Registration Code' || $d_bus_no != 'Departure Bus No.' || $a_bus_no != 'Arrival Bus No.')
            {
                $result['status'] = FALSE;
                $result['message'] = "File structure is not valid.";

                echo json_encode($result);

                return;
            }

            $totalrow = $worksheet->getHighestRow();
            $totalcolumn = $worksheet->getHighestColumn();

            for ($i = 2; $i <= $totalrow; $i++)
            {
                $registration_code = $worksheet->getCellByColumnAndRow(0, $i)->getValue();
                $d_bus_no = $worksheet->getCellByColumnAndRow(1, $i)->getValue();
                $a_bus_no = $worksheet->getCellByColumnAndRow(2, $i)->getValue();

                $event_member_data = $this->landmark_model->get_event_member_data($event_id, $registration_code);
                if (!empty($event_member_data))
                {
                    $table_name = 'tbl_event_members';
                    if (substr($registration_code, 0, 2) == 'G-')
                        $table_name = 'tbl_event_guests';

                    $params = array();
                    $params['d_bus_no'] = $d_bus_no;
                    $params['a_bus_no'] = $a_bus_no;
                    $params['updated_date'] = date('Y-m-d H:i:s');
                    $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];
                    
                    $where = array("id" => $event_member_data->id);

                    $this->common_model->update_records($table_name, $params, $where);
                }
            }
        }

        $result['status'] = TRUE;
        $result['message'] = "Bus Details uploaded successfully.";

        echo json_encode($result);
    }

    private function upload_event_train_details()
    {
        $event_id = $this->input->post('et_event_id');
        $event_details = get_event_details($event_id);

        if (isset($_FILES['txtFile']['name']))
        {
            $ext = end(explode('.', $_FILES['txtFile']['name']));
            if ($ext != 'xlsx' && $ext != 'xls' && $ext != 'xlsb' && $ext != 'xlt')
            {
                $result['status'] = FALSE;
                $result['message'] = "File type Not allowed.";

                echo json_encode($result);

                return;
            }

            $file_path = $_FILES['txtFile']['tmp_name'];
            $excel_obj = PHPExcel_IOFactory::load($file_path);

            $worksheet = $excel_obj->getSheet(0);

            $registration_code = $worksheet->getCellByColumnAndRow(0, 1)->getValue();
            $d_train_no = $worksheet->getCellByColumnAndRow(1, 1)->getValue();
            $d_train_name = $worksheet->getCellByColumnAndRow(2, 1)->getValue();
            $d_coach_no = $worksheet->getCellByColumnAndRow(3, 1)->getValue();
            $d_seat_no = $worksheet->getCellByColumnAndRow(4, 1)->getValue();
            $d_pnr_no = $worksheet->getCellByColumnAndRow(5, 1)->getValue();
            $d_city = $worksheet->getCellByColumnAndRow(6, 1)->getValue();
            $d_time = $worksheet->getCellByColumnAndRow(7, 1)->getValue();
            $a_train_no = $worksheet->getCellByColumnAndRow(8, 1)->getValue();
            $a_train_name = $worksheet->getCellByColumnAndRow(9, 1)->getValue();
            $a_coach_no = $worksheet->getCellByColumnAndRow(10, 1)->getValue();
            $a_seat_no = $worksheet->getCellByColumnAndRow(11, 1)->getValue();
            $a_pnr_no = $worksheet->getCellByColumnAndRow(12, 1)->getValue();
            $a_city = $worksheet->getCellByColumnAndRow(13, 1)->getValue();
            $a_time = $worksheet->getCellByColumnAndRow(14, 1)->getValue();

            if ($registration_code != 'Registration Code' || $d_train_no != 'Train No. Departure' || $d_train_name != 'Train Name Departure' || $d_coach_no != 'Coach No. Departure' || $d_seat_no != 'Seat No. Departure' || $d_pnr_no != 'PNR No. Departure' || $d_city != 'Departure City' || $d_time != 'Departure Time' || $a_train_no != 'Train No. Arrival' || $a_train_name != 'Train Name Arrival' || $a_coach_no != 'Coach No. Arrival' || $a_seat_no != 'Seat No. Arrival' || $a_pnr_no != 'PNR No. Arrival' || $a_city != 'Arrival City' || $a_time != 'Arrival Time')
            {
                $result['status'] = FALSE;
                $result['message'] = "File structure is not valid.";

                echo json_encode($result);

                return;
            }

            $totalrow = $worksheet->getHighestRow();
            $totalcolumn = $worksheet->getHighestColumn();

            for ($i = 2; $i <= $totalrow; $i++)
            {
                $registration_code = $worksheet->getCellByColumnAndRow(0, $i)->getValue();
                $d_train_no = $worksheet->getCellByColumnAndRow(1, $i)->getValue();
                $d_train_name = $worksheet->getCellByColumnAndRow(2, $i)->getValue();
                $d_coach_no = $worksheet->getCellByColumnAndRow(3, $i)->getValue();
                $d_seat_no = $worksheet->getCellByColumnAndRow(4, $i)->getValue();
                $d_pnr_no = $worksheet->getCellByColumnAndRow(5, $i)->getValue();
                $d_city = $worksheet->getCellByColumnAndRow(6, $i)->getValue();
                $a_train_no = $worksheet->getCellByColumnAndRow(8, $i)->getValue();
                $a_train_name = $worksheet->getCellByColumnAndRow(9, $i)->getValue();
                $a_coach_no = $worksheet->getCellByColumnAndRow(10, $i)->getValue();
                $a_seat_no = $worksheet->getCellByColumnAndRow(11, $i)->getValue();
                $a_pnr_no = $worksheet->getCellByColumnAndRow(12, $i)->getValue();
                $a_city = $worksheet->getCellByColumnAndRow(13, $i)->getValue();

                $d_date_value = $worksheet->getCellByColumnAndRow(7, $i)->getValue();
                $a_date_value = $worksheet->getCellByColumnAndRow(14, $i)->getValue();

                $d_time = '';
                $a_time = '';

                if ($d_date_value != '')
                {
                    $d_date = PHPExcel_Shared_Date::ExcelToPHP($d_date_value);
                    $d_time = gmdate('Y-m-d H:i:s', $d_date);
                }

                if ($a_date_value != '')
                {
                    $a_date = PHPExcel_Shared_Date::ExcelToPHP($a_date_value);
                    $a_time = gmdate('Y-m-d H:i:s', $a_date);
                }

                $d_insert = $a_insert = 0;

                if ($d_train_no != NULL)
                {
                    $params = array();
                    $params['event_id'] = $event_id;
                    $params['d_train_no'] = $d_train_no;
                    $params['d_train_name'] = $d_train_name;
                    $params['d_coach_no'] = $d_coach_no;
                    $params['d_seat_no'] = $d_seat_no;
                    $params['d_pnr_no'] = $d_pnr_no;
                    $params['d_city'] = $d_city;
                    $params['d_time'] = $d_time;

                    $train_details = $this->landmark_model->check_departure_train_details($event_id, $params);
                    if (empty($train_details))
                    {
                        $params['created_date'] = date('Y-m-d H:i:s');
                        $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];

                        $table_name = "tbl_event_train_departure";
                        $departure_id = $this->common_model->insert_data($table_name, $params);

                        $d_insert = 1;
                    }
                    else
                    {
                        $departure_id = $train_details->id;    
                    }
                }

                if ($a_train_no != NULL)
                {
                    $params = array();
                    $params['event_id'] = $event_id;
                    $params['a_train_no'] = $a_train_no;
                    $params['a_train_name'] = $a_train_name;
                    $params['a_coach_no'] = $a_coach_no;
                    $params['a_seat_no'] = $a_seat_no;
                    $params['a_pnr_no'] = $a_pnr_no;
                    $params['a_city'] = $a_city;
                    $params['a_time'] = $a_time;

                    $train_details = $this->landmark_model->check_arrival_train_details($event_id, $params);
                    if (empty($train_details))
                    {
                        $params['created_date'] = date('Y-m-d H:i:s');
                        $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];

                        $table_name = "tbl_event_train_arrival";
                        $arrival_id = $this->common_model->insert_data($table_name, $params);

                        $a_insert = 1;
                    }
                    else
                    {
                        $arrival_id = $train_details->id;
                    }
                }

                if ($d_insert == 1 || $a_insert == 1)
                {
                    $params = array();
                    $params['event_id'] = $event_id;
                    $params['departure_id'] = ($d_insert == 1) ? $departure_id : NULL;
                    $params['arrival_id'] = ($a_insert == 1) ? $arrival_id : NULL;
                    $params['created_date'] = date('Y-m-d H:i:s');
                    $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];

                    $table_name = "tbl_event_train_details";
                    $train_id = $this->common_model->insert_data($table_name, $params);
                }

                $reg_code = substr($registration_code, 0, 2);
                if ($reg_code != 'G-' && $reg_code != 'C-' && $reg_code != 'W-')
                {
                    $params = array();
                    $params['name'] = $registration_code;
                    $params['is_cancelled'] = 1;
                    $params['updated_date'] = date('Y-m-d H:i:s');
                    $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

                    $where = array("id" => $departure_id);

                    $table_name = "tbl_event_train_departure";
                    $this->common_model->update_records($table_name, $params, $where);

                    $params = array();
                    $params['name'] = $registration_code;
                    $params['is_cancelled'] = 1;
                    $params['updated_date'] = date('Y-m-d H:i:s');
                    $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

                    $where = array("id" => $arrival_id);

                    $table_name = "tbl_event_train_arrival";
                    $this->common_model->update_records($table_name, $params, $where);

                    continue;
                }

                $event_member_data = $this->landmark_model->get_event_member_original_data($event_id, $registration_code);
                if (!empty($event_member_data))
                {
                    $is_guest = 0;
                    if (substr($registration_code, 0, 2) == 'G-')
                        $is_guest = 1;

                    $event_member_id = $event_member_data->id;
                    $is_cancelled = 0;
                    if ($is_guest == 0)
                    {
                        if ($event_member_data->is_deleted || $event_member_data->is_cancel)
                            $is_cancelled = 1;
                    }

                    $event_member_train_details = $this->landmark_model->get_event_member_train_details($event_member_id, $is_guest);
                    if (empty($event_member_train_details))
                    {
                        $params = array();
                        $params['event_member_id'] = $event_member_id;
                        $params['is_guest'] = $is_guest;
                        $params['departure_id'] = $departure_id;
                        $params['arrival_id'] = $arrival_id;
                        $params['is_departure'] = $is_cancelled;
                        $params['is_arrival'] = $is_cancelled;
                        $params['created_date'] = date('Y-m-d H:i:s');
                        $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];

                        $table_name = "tbl_event_member_trains";
                        $this->common_model->insert_data($table_name, $params);

                        if (substr($registration_code, 0, 2) == 'W-' && $event_member_data->is_confirm == 0)
                        {
                            $reg_number = $this->landmark_model->get_event_registration_number($event_id, 1);
                            $reg_number = $reg_number + 1;

                            $params = array();
                            $params['registration_number'] = $reg_number;
                            $params['is_confirm'] = 1;
                            $params['updated_date'] = date('Y-m-d H:i:s');
                            $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];
                            
                            $where = array("id" => $event_member_id);

                            $table_name = "tbl_event_members";
                            $this->common_model->update_records($table_name, $params, $where);
                        }
                    }
                    else if ($event_member_train_details->departure_id != $departure_id && $event_member_train_details->arrival_id != $arrival_id)
                    {
                        $params = array();
                        $params['is_cancelled'] = 1;
                        $params['updated_date'] = date('Y-m-d H:i:s');
                        $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

                        $where = array("id" => $event_member_train_details->departure_id);

                        $table_name = "tbl_event_train_departure";
                        $this->common_model->update_records($table_name, $params, $where);

                        $params = array();
                        $params['is_cancelled'] = 1;
                        $params['updated_date'] = date('Y-m-d H:i:s');
                        $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

                        $where = array("id" => $event_member_train_details->arrival_id);

                        $table_name = "tbl_event_train_arrival";
                        $this->common_model->update_records($table_name, $params, $where);

                        $params = array();
                        $params['departure_id'] = $departure_id;
                        $params['arrival_id'] = $arrival_id;
                        $params['is_departure'] = $is_cancelled;
                        $params['is_arrival'] = $is_cancelled;
                        $params['updated_date'] = date('Y-m-d H:i:s');
                        $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

                        $where = array("id" => $event_member_train_details->id);

                        $table_name = "tbl_event_member_trains";
                        $this->common_model->update_records($table_name, $params, $where);
                    }

                    $params = array();
                    $params['name'] = $event_member_data->member_details;

                    if ($is_cancelled)
                        $params['is_cancelled'] = $is_cancelled;

                    $params['updated_date'] = date('Y-m-d H:i:s');
                    $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

                    $where = array("id" => $departure_id);

                    $table_name = "tbl_event_train_departure";
                    $this->common_model->update_records($table_name, $params, $where);

                    $where = array("id" => $arrival_id);

                    $table_name = "tbl_event_train_arrival";
                    $this->common_model->update_records($table_name, $params, $where);
                }
            }
        }

        $result['status'] = TRUE;
        $result['message'] = "Train Details uploaded successfully.";

        echo json_encode($result);
    }

    public function release_departure_train()
    {
        $event_member_id = $this->input->post('event_member_id');
        $train_id = $this->input->post('train_id');
        $is_confirm = $this->input->post('is_confirm');

        $is_guest = 0;
        if ($is_confirm == 2)
            $is_guest = 1;

        $params = array();
        $params['is_cancelled'] = 1;
        $params['updated_date'] = date('Y-m-d H:i:s');
        $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];
        
        $where = array("id" => $train_id);

        $table_name = "tbl_event_train_departure";
        $this->common_model->update_records($table_name, $params, $where);

        $params = array();
        $params['is_departure'] = 1;
        $params['updated_date'] = date('Y-m-d H:i:s');
        $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];
        
        $where = array("event_member_id" => $event_member_id, "is_guest" => $is_guest);

        $table_name = "tbl_event_member_trains";
        $this->common_model->update_records($table_name, $params, $where);

        $result['status'] = TRUE;
        $result['message'] = "Departure Train tickets released successfully.";

        echo json_encode($result);
    }

    public function release_arrival_train()
    {
        $event_member_id = $this->input->post('event_member_id');
        $train_id = $this->input->post('train_id');
        $is_confirm = $this->input->post('is_confirm');

        $is_guest = 0;
        if ($is_confirm == 2)
            $is_guest = 1;

        $params = array();
        $params['is_cancelled'] = 1;
        $params['updated_date'] = date('Y-m-d H:i:s');
        $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];
        
        $where = array("id" => $train_id);

        $table_name = "tbl_event_train_arrival";
        $this->common_model->update_records($table_name, $params, $where);

        $params = array();
        $params['is_arrival'] = 1;
        $params['updated_date'] = date('Y-m-d H:i:s');
        $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];
        
        $where = array("event_member_id" => $event_member_id, "is_guest" => $is_guest);

        $table_name = "tbl_event_member_trains";
        $this->common_model->update_records($table_name, $params, $where);

        $result['status'] = TRUE;
        $result['message'] = "Arrival Train tickets released successfully.";

        echo json_encode($result);
    }

    public function get_event_member_details()
    {
        $event_id = $this->input->post('event_id');
        $event_member_id = $this->input->post('event_member_id');
        $is_confirm = $this->input->post('is_confirm');

        if ($is_confirm == 2)
            $details = $this->landmark_model->get_event_guest_details($event_member_id);
        else
            $details = $this->landmark_model->get_event_member_details($event_member_id);

        $result['status'] = TRUE;
        $result['details'] = $details;

        echo json_encode($result);
    }

    public function lists_cancelled_trains()
    {
        $event_id = $this->input->post('event_id');
        $train_type = $this->input->post('train_type');

        $data = $this->landmark_model->get_event_cancelled_trains($event_id, $train_type);

        $result['status'] = TRUE;
        $result['data'] = $data;

        echo json_encode($result);
    }

    public function assign_event_train_details()
    {
        $assign_type = $this->input->post('assign_type');
        $train_type = $this->input->post('train_type');
        $event_id = $this->input->post('event_id');
        $event_member_id = $this->input->post('event_member_id');
        $event_member_confirm = $this->input->post('event_member_confirm');
        $event_train_id = $this->input->post('train_id');

        $is_guest = 0;
        if ($event_member_confirm == 2)
            $is_guest = 1;

        if ($assign_type == 1)
        {
            $event_member_train_details = $this->landmark_model->get_event_member_train_details($event_member_id, $is_guest);

            $params = array();
            $params['is_cancelled'] = 1;
            $params['updated_date'] = date('Y-m-d H:i:s');
            $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];
            
            $where = array("id" => $event_member_train_details->departure_id);

            $table_name = "tbl_event_train_departure";
            $this->common_model->update_records($table_name, $params, $where);

            $where = array("id" => $event_member_train_details->arrival_id);

            $table_name = "tbl_event_train_arrival";
            $this->common_model->update_records($table_name, $params, $where);

            $train_details = $this->landmark_model->get_event_train_details($event_train_id);

            $params = array();
            $params['departure_id'] = $train_details->departure_id;
            $params['arrival_id'] = $train_details->arrival_id;
            $params['updated_date'] = date('Y-m-d H:i:s');
            $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];
            
            $where = array("id" => $event_member_train_details->id);

            $table_name = "tbl_event_member_trains";
            $this->common_model->update_records($table_name, $params, $where);

            $params = array();
            $params['is_cancelled'] = 0;
            $params['updated_date'] = date('Y-m-d H:i:s');
            $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];
            
            $where = array("id" => $train_details->departure_id);

            $table_name = "tbl_event_train_departure";
            $this->common_model->update_records($table_name, $params, $where);
            
            $where = array("id" => $train_details->arrival_id);

            $table_name = "tbl_event_train_arrival";
            $this->common_model->update_records($table_name, $params, $where);
        }
        else
        {
            if ($train_type == 1)
            {
                $event_member_train_details = $this->landmark_model->get_event_member_train_details($event_member_id, $is_guest);
                if ($event_member_train_details->id == '')
                {
                    $params = array();
                    $params['event_member_id'] = $event_member_id;
                    $params['is_guest'] = $is_guest;
                    $params['departure_id'] = $event_train_id;
                    $params['created_date'] = date('Y-m-d H:i:s');
                    $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];

                    $table_name = "tbl_event_member_trains";
                    $this->common_model->insert_data($table_name, $params);
                }
                else
                {
                    $params = array();
                    $params['departure_id'] = $event_train_id;
                    $params['is_departure'] = 0;
                    $params['updated_date'] = date('Y-m-d H:i:s');
                    $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];
                    
                    $where = array("id" => $event_member_train_details->id);

                    $table_name = "tbl_event_member_trains";
                    $this->common_model->update_records($table_name, $params, $where);
                }

                $params = array();
                $params['is_cancelled'] = 0;
                $params['updated_date'] = date('Y-m-d H:i:s');
                $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];
                
                $where = array("id" => $event_train_id);

                $table_name = "tbl_event_train_departure";
                $this->common_model->update_records($table_name, $params, $where);
            }
            else if ($train_type == 2)
            {
                $event_member_train_details = $this->landmark_model->get_event_member_train_details($event_member_id, $is_guest);
                if ($event_member_train_details->id == '')
                {
                    $params = array();
                    $params['event_member_id'] = $event_member_id;
                    $params['is_guest'] = $is_guest;
                    $params['arrival_id'] = $event_train_id;
                    $params['created_date'] = date('Y-m-d H:i:s');
                    $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];

                    $table_name = "tbl_event_member_trains";
                    $this->common_model->insert_data($table_name, $params);
                }
                else
                {
                    $params = array();
                    $params['arrival_id'] = $event_train_id;
                    $params['is_arrival'] = 0;
                    $params['updated_date'] = date('Y-m-d H:i:s');
                    $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];
                    
                    $where = array("id" => $event_member_train_details->id);

                    $table_name = "tbl_event_member_trains";
                    $this->common_model->update_records($table_name, $params, $where);
                }

                $params = array();
                $params['is_cancelled'] = 0;
                $params['updated_date'] = date('Y-m-d H:i:s');
                $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];
                
                $where = array("id" => $event_train_id);

                $table_name = "tbl_event_train_arrival";
                $this->common_model->update_records($table_name, $params, $where);
            }
            else
            {
                $train_details = $this->landmark_model->get_event_train_details($event_train_id);

                $params = array();
                $params['event_member_id'] = $event_member_id;
                $params['is_guest'] = $is_guest;
                $params['departure_id'] = $train_details->departure_id;
                $params['arrival_id'] = $train_details->arrival_id;
                $params['created_date'] = date('Y-m-d H:i:s');
                $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];

                $table_name = "tbl_event_member_trains";
                $this->common_model->insert_data($table_name, $params);

                $params = array();
                $params['is_cancelled'] = 0;
                $params['updated_date'] = date('Y-m-d H:i:s');
                $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];
                
                $where = array("id" => $train_details->departure_id);

                $table_name = "tbl_event_train_departure";
                $this->common_model->update_records($table_name, $params, $where);
                
                $where = array("id" => $train_details->arrival_id);

                $table_name = "tbl_event_train_arrival";
                $this->common_model->update_records($table_name, $params, $where);
            }

            if ($event_member_confirm == 0)
            {
                $reg_number = $this->landmark_model->get_event_registration_number($event_id, 1);
                $reg_number = $reg_number + 1;

                $params = array();
                $params['registration_number'] = $reg_number;
                $params['is_confirm'] = 1;
                $params['updated_date'] = date('Y-m-d H:i:s');
                $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];
                
                $where = array("id" => $event_member_id);

                $table_name = "tbl_event_members";
                $this->common_model->update_records($table_name, $params, $where);
            }
        }

        $assign_name = 'assigned';
        if ($assign_type == 1)
            $assign_name = 'replaced';

        $result['status'] = TRUE;
        $result['message'] = "Train details " . $assign_name . " successfully.";

        echo json_encode($result);        
    }

    public function test_data()
    {
        $data = $this->landmark_model->get_event_confirmed_member_list(1);

        $pfc_data = [];
        foreach($data as $key => $value)
        {
            $pfc_data[$value->pfc_no][] = $value;
        }

        ksort($pfc_data);

        $arr_keys = array_keys($pfc_data);

        print_r($arr_keys);
    }

    public function send_all_tickets()
    {
        $event_id = $this->input->post('sat_event_id');
        $message = $this->input->post('txtMessage');

        $event_details = get_event_details($event_id);
        $data = $this->landmark_model->get_event_confirmed_member_list($event_id);

        $pfc_data = [];
        foreach($data as $key => $value)
        {
            $pfc_data[$value->pfc_no][] = $value;
        }

        ksort($pfc_data);

        $arr_keys = array_keys($pfc_data);

        $data_cnt = 0;
        $ticket_sent = $this->session->userdata['TICKET_SENT'];
        if (!empty($ticket_sent))
            $data_cnt = $ticket_sent;

        $cnt = 0;
        for ($i=$data_cnt; $i < count($arr_keys); $i++) 
        {
            $pfc_no = $arr_keys[$i];
            $member_data = $pfc_data[$pfc_no];

            $mobile_no = get_head_mobile_no($pfc_no)->mobile_no;
            if (!empty($mobile_no))
            {
                $mobile_no = str_replace('+', '', $mobile_no);
                $mobile_no = (strlen($mobile_no) == 10) ? "91" . $mobile_no : $mobile_no;

                $pfc_ticket_details = $this->landmark_model->get_event_pfc_ticket_details($event_id, $pfc_no);
                if (empty($pfc_ticket_details))
                {
                    $file_name = "DYF_Yatra_Ticket_" . $pfc_no . "_" . count($member_data) . "_" . date('Y_m_d_H_i_s') . ".pdf";
                    $file_path = EVENTS_PATH . 'tickets/' . $file_name;

                    $file_path = export_ticket_pfc($file_path, $member_data);

                    $sent = 0;

                    if ($file_path != '')
                    {
                        $file_url = EVENTS_URL . 'tickets/' . $file_name;
                        $response = send_wapp_message($mobile_no, $message, $event_details->whatsapp_token, '', $file_url);

                        if (strpos($response, '"status":"success"') != null)
                        {
                            $sent = 1;
                        }
                    }
                    
                    $params = array();
                    $params['event_id'] = $event_id;
                    $params['pfc_no'] = $pfc_no;
                    $params['mobile_no'] = $mobile_no;
                    $params['total_members'] = count($member_data);
                    $params['ticket_file'] = $file_name;
                    $params['ticket_sent'] = $sent;
                    $params['response'] = $response;
                    $params['created_date'] = date('Y-m-d H:i:s');
                    $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];

                    $table_name = 'tbl_event_pfcs_tickets';
                    $this->common_model->insert_data($table_name, $params);

                    $cnt++;
                    $data_cnt++;

                    $_SESSION['TICKET_SENT'] = $data_cnt;

                    if ($cnt == $this->session->userdata['TICKET_CNT'])
                        break;
                    else if ($data_cnt == count($pfc_data))
                        $_SESSION['TICKET_SENT'] = 0;
                }
            }
        }

        $result['status'] = TRUE;
        $result['message'] = "Tickets have been sent successfully on whatsapp to " . $data_cnt . " out of " . count($pfc_data) . " pfc numbers.";

        echo json_encode($result);
    }

    public function view_sent_tickets()
    {
        $event_id = $this->input->get('event_id');
        $details = get_event_details($event_id);

        $data['details'] = $details;
        $data['module'] = 'event/view_sent_tickets';
        $data['current_page'] = "member_report";
        $data['module_title'] = "View Sent Tickets";
        $data['page_title'] = CLIENT_NAME . " - View Sent Tickets";
        $this->load->view('index', $data);
    }

    public function lists_sent_tickets()
    {
        $event_id = $this->input->post('event_id');

        $data = $this->landmark_model->get_event_pfc_tickets($event_id);
        foreach ($data as $list) 
        {
            if ($list->ticket_file != NULL)
                $list->ticket_file_url = EVENTS_URL . 'tickets/' . $list->ticket_file;
        }

        $result['status'] = TRUE;
        $result['data'] = $data;

        echo json_encode($result);
    }

    public function resend_ticket()
    {
        $pfc_ticket_id = $this->input->post('pfc_ticket_id');
        $mobile_no = $this->input->post('txtMobileNo');
        $message = $this->input->post('txtMessage');

        $mobile_no = str_replace('+', '', $mobile_no);
        $mobile_no = (strlen($mobile_no) == 10) ? "91" . $mobile_no : $mobile_no;

        $pfc_ticket_details = $this->landmark_model->get_event_pfc_ticket($pfc_ticket_id);

        $event_id = $pfc_ticket_details->event_id;
        $pfc_no = $pfc_ticket_details->pfc_no;

        $event_details = get_event_details($event_id);
        $member_data = $this->landmark_model->get_event_confirmed_member_list($event_id, $pfc_no);

        $file_name = "DYF_Yatra_Ticket_" . $pfc_no . "_" . count($member_data) . "_" . date('Y_m_d_H_i_s') . ".pdf";
        $file_path = EVENTS_PATH . 'tickets/' . $file_name;

        $file_path = export_ticket_pfc($file_path, $member_data);

        $sent = 0;

        if ($file_path != '')
        {
            $file_url = EVENTS_URL . 'tickets/' . $file_name;
            $response = send_wapp_message($mobile_no, $message, $event_details->whatsapp_token, '', $file_url);

            if (strpos($response, '"status":"success"') != null)
            {
                $sent = 1;
            }
        }

        $params = array();
        $params['mobile_no'] = $mobile_no;
        $params['total_members'] = count($member_data);
        $params['ticket_file'] = $file_name;
        $params['ticket_sent'] = $sent;
        $params['response'] = $response;
        $params['updated_date'] = date('Y-m-d H:i:s');
        $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

        $where = array('id' => $pfc_ticket_id);

        $table_name = 'tbl_event_pfcs_tickets';
        $this->common_model->update_records($table_name, $params, $where);

        if ($sent == 1)
        {
            $result['status'] = TRUE;
            $result['message'] = "Ticket has been resent successfully to " . $mobile_no . " on whatsapp.";
        }
        else
        {
            $result['status'] = FALSE;
            $result['message'] = "Something went wrong.";
        }

        echo json_encode($result);
    }

    public function send_ticket()
    {
        $event_member_id = $this->input->post('st_event_member_id');
        $is_confirm = $this->input->post('st_is_confirm');
        $mobile_no = $this->input->post('txtSTMobileNo');
        $message = $this->input->post('txtSTMessage');

        $mobile_no = str_replace('+', '', $mobile_no);
        $mobile_no = (strlen($mobile_no) == 10) ? "91" . $mobile_no : $mobile_no;
        
        if ($is_confirm == 2)
            $member_details = $this->landmark_model->get_event_guest_details($event_member_id);
        else
            $member_details = $this->landmark_model->get_event_member_details($event_member_id);

        $event_details = get_event_details($member_details->event_id);

        $file_name = "DYF_Yatra_Ticket_" . $member_details->registration_number . "_" . date('Y_m_d_H_i_s') . ".pdf";
        $file_path = EVENTS_PATH . 'tickets/' . $file_name;

        $file_path = export_ticket($file_path, $member_details);

        if ($file_path != '')
        {
            $file_url = EVENTS_URL . 'tickets/' . $file_name;
            $response = send_wapp_message($mobile_no, $message, $event_details->whatsapp_token, '', $file_url);

            if (strpos($response, '"status":"success"') != null)
            {
                $result['status'] = TRUE;
                $result['message'] = "Ticket has been sent successfully to " . $mobile_no . " on whatsapp.";
            }
            else
            {
                $result['status'] = FALSE;
                $result['message'] = "Something went wrong.";
            }
        }

        echo json_encode($result);
    }

    public function cancel_application()
    {
        $data['module'] = 'event/cancel_application';
        $data['current_page'] = "cancel_application";
        $data['module_title'] = "Cancel Application";
        $data['page_title'] = CLIENT_NAME . " - Cancel Application";
        $data['events'] = get_events();
        $this->load->view('index', $data);
    }

    public function get_event_pfc_numbers()
    {
        $event_id = $this->input->post('event_id');

        $event_pfc_numbers = $this->landmark_model->get_event_pfc_numbers($event_id, 1);

        $result['status'] = TRUE;
        $result['pfc_numbers'] = $event_pfc_numbers;

        echo json_encode($result);
    }

    public function get_event_pfc_members()
    {
        $event_id = $this->input->post('event_id');
        $pfc_no = $this->input->post('pfc_no');

        $event_pfc_members = $this->landmark_model->get_event_pfc_registered_members($event_id, $pfc_no);
        $event_pfc_guests = $this->landmark_model->get_event_pfc_registered_guests($event_id, $pfc_no);

        $result['status'] = TRUE;
        $result['pfc_members'] = $event_pfc_members;
        $result['pfc_guests'] = $event_pfc_guests;

        echo json_encode($result);
    }

    public function submit_cancel_application()
    {
        $event_id = $this->input->post('ddlEvent');
        $pfc_no = $this->input->post('ddlPFCNo');
        $event_members = $this->input->post('chkEventMembers');
        $event_guests = $this->input->post('chkEventGuests');
        
        $event_details = get_event_details($event_id);

        if (count($event_members) > 0)
        {
            $total_refund_amount = 0;
            if ($event_details->cancel_charge != 0)
            {
                $refund_amount = $cancel_charge;
                if ($event_details->cancel_charge_detail == 2)
                    $refund_amount = $event_details->amount * $event_details->cancel_charge / 100;        

                if ($event_details->cancel_charge_type == 1)
                    $total_refund_amount = $refund_amount;
                else if ($event_details->cancel_charge_type == 2)
                    $total_refund_amount = $refund_amount * count($event_members);
            }
            else
            {
                $refund_amount = $event_details->amount;

                if ($event_details->cancel_charge_type == 1)
                    $total_refund_amount = $refund_amount;
                else if ($event_details->cancel_charge_type == 2)
                    $total_refund_amount = $refund_amount * count($event_members);
            }

            $params = array();
            $params['refund_amount'] = $total_refund_amount;
            $params['is_refunded'] = 0;
            $params['updated_date'] = date('Y-m-d H:i:s');
            $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

            $where = array('event_id' => $event_id, 'pfc_no' => $pfc_no);
            
            $table_name = 'tbl_event_pfcs';
            $this->common_model->update_records($table_name, $params, $where);

            foreach ($event_members as $event_member) 
            {
                $params = array();
                $params['is_cancel'] = 1;
                $params['is_requested'] = 0;
                $params['dharmshala_name'] = NULL;
                $params['room_no'] = NULL;
                $params['cancelled_date'] = date('Y-m-d H:i:s');
                $params['updated_date'] = date('Y-m-d H:i:s');
                $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

                $where = array('id' => $event_member);
                
                $table_name = 'tbl_event_members';
                $this->common_model->update_records($table_name, $params, $where);

                $params = array();
                $params['is_departure'] = 1;
                $params['is_arrival'] = 1;
                $params['updated_date'] = date('Y-m-d H:i:s');
                $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

                $where = array('event_member_id' => $event_member, 'is_guest' => '0');
                
                $table_name = 'tbl_event_member_trains';
                $this->common_model->update_records($table_name, $params, $where);

                $event_member_train_details = $this->landmark_model->get_event_member_train_details($event_member, 0);

                $params = array();
                $params['is_cancelled'] = 1;
                $params['updated_date'] = date('Y-m-d H:i:s');
                $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

                $where = array('id' => $event_member_train_details->departure_id);
                
                $table_name = 'tbl_event_train_departure';
                $this->common_model->update_records($table_name, $params, $where);

                $where = array('id' => $event_member_train_details->arrival_id);
                
                $table_name = 'tbl_event_train_arrival';
                $this->common_model->update_records($table_name, $params, $where);
            }
        }

        foreach ($event_guests as $event_guest) 
        {
            $params = array();
            $params['is_cancel'] = 1;
            $params['is_requested'] = 0;
            $params['dharmshala_name'] = NULL;
            $params['room_no'] = NULL;
            $params['cancelled_date'] = date('Y-m-d H:i:s');
            $params['updated_date'] = date('Y-m-d H:i:s');
            $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

            $where = array('id' => $event_guest);
            
            $table_name = 'tbl_event_guests';
            $this->common_model->update_records($table_name, $params, $where);

            $params = array();
            $params['is_departure'] = 1;
            $params['is_arrival'] = 1;
            $params['updated_date'] = date('Y-m-d H:i:s');
            $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

            $where = array('event_member_id' => $event_guest, 'is_guest' => '1');
            
            $table_name = 'tbl_event_member_trains';
            $this->common_model->update_records($table_name, $params, $where);

            $event_member_train_details = $this->landmark_model->get_event_member_train_details($event_guest, 1);

            $params = array();
            $params['is_cancelled'] = 1;
            $params['updated_date'] = date('Y-m-d H:i:s');
            $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

            $where = array('id' => $event_member_train_details->departure_id);
            
            $table_name = 'tbl_event_train_departure';
            $this->common_model->update_records($table_name, $params, $where);

            $where = array('id' => $event_member_train_details->arrival_id);
            
            $table_name = 'tbl_event_train_arrival';
            $this->common_model->update_records($table_name, $params, $where);
        }

        $this->cancel_event_member_requests($event_id, $event_members);
        $this->cancel_event_guest_requests($event_id, $event_guests);

        $result['status'] = TRUE;
        $result['message'] = "Cancel request has been received.";

        echo json_encode($result);
    }

    private function cancel_event_member_requests($event_id, $event_members)
    {
        if (count($event_members) > 0)
        {
            foreach ($event_members as $event_member) 
            {
                $requests = $this->landmark_model->get_dharmshala_requests_having_member($event_member);
                foreach ($requests as $request) 
                {
                    $pfc_members_arr = explode(",", $request->pfc_members);
                    $other_pfc_members_arr = explode(",", $request->other_pfc_members);

                    $cnt = 0;
                    if (in_array($event_member, $pfc_members_arr))
                    {
                        $index = array_search($event_member, $pfc_members_arr);
                        unset($pfc_members_arr[$index]);

                        $cnt++;
                    }

                    if (in_array($event_member, $other_pfc_members_arr))
                    {
                        $index = array_search($event_member, $other_pfc_members_arr);
                        unset($other_pfc_members_arr[$index]);

                        $cnt++;
                    }
            
                    if ($cnt > 0)
                    {
                        $pfc_members = NULL;
                        if (count($pfc_members_arr) > 0)
                            $pfc_members = implode(",", $pfc_members_arr);

                        $other_pfc_members = NULL;
                        if (count($other_pfc_members_arr) > 0)
                            $other_pfc_members = implode(",", $other_pfc_members_arr);

                        $params = array();
                        $params['pfc_members'] = $pfc_members;
                        $params['other_pfc_members'] = $other_pfc_members;
                        $params['updated_date'] = date('Y-m-d H:i:s');
                        $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

                        $where = array("id" => $request->id);

                        $table_name = "tbl_event_dharmshala_requests";
                        $this->common_model->update_records($table_name, $params, $where);

                        $this->manage_other_pfc_nos($event_id, $request);
                    }
                }
            }
        }

        return;
    }

    private function cancel_event_guest_requests($event_id, $event_guests)
    {
        if (count($event_guests) > 0)
        {
            foreach ($event_guests as $event_guest) 
            {
                $requests = $this->landmark_model->get_dharmshala_requests_having_guest($event_guest);
                foreach ($requests as $request) 
                {
                    $pfc_guests_arr = explode(",", $request->pfc_guests);
                    $other_pfc_guests_arr = explode(",", $request->other_pfc_guests);

                    $cnt = 0;
                    if (in_array($event_guest, $pfc_guests_arr))
                    {
                        $index = array_search($event_guest, $pfc_guests_arr);
                        unset($pfc_guests_arr[$index]);

                        $cnt++;
                    }

                    if (in_array($event_guest, $other_pfc_guests_arr))
                    {
                        $index = array_search($event_guest, $other_pfc_guests_arr);
                        unset($other_pfc_guests_arr[$index]);

                        $cnt++;
                    }
            
                    if ($cnt > 0)
                    {
                        $pfc_guests = NULL;
                        if (count($pfc_guests_arr) > 0)
                            $pfc_guests = implode(",", $pfc_guests_arr);

                        $other_pfc_guests = NULL;
                        if (count($other_pfc_guests_arr) > 0)
                            $other_pfc_guests = implode(",", $other_pfc_guests_arr);

                        $params = array();
                        $params['pfc_guests'] = $pfc_guests;
                        $params['other_pfc_guests'] = $other_pfc_guests;
                        $params['updated_date'] = date('Y-m-d H:i:s');
                        $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

                        $where = array("id" => $request->id);

                        $table_name = "tbl_event_dharmshala_requests";
                        $this->common_model->update_records($table_name, $params, $where);

                        $this->manage_other_pfc_nos($event_id, $request);
                    }
                }
            }
        }

        return;
    }

    private function manage_other_pfc_nos($event_id, $request)
    {
        $remove_pfc_nos = [];

        $other_pfc_nos_arr = explode(",", $request->other_pfc_nos);
        foreach ($other_pfc_nos_arr as $pfc_no) 
        {
            $requested_member_ids = $this->landmark_model->get_requested_members($event_id, $pfc_no)->member_ids;

            $requested_members_arr = explode(",", $requested_member_ids);

            if (empty(array_intersect($other_pfc_members_arr, $requested_members_arr)))
            {
                $remove_pfc_nos[] = $pfc_no;
            }
        }

        foreach ($remove_pfc_nos as $pfc_no) 
        {
            $index = array_search($pfc_no, $other_pfc_nos_arr);
            unset($other_pfc_nos_arr[$index]);
        }

        $other_pfc_nos = NULL;
        if (count($other_pfc_nos_arr) > 0)
        {
            $other_pfc_nos_arr = array_unique($other_pfc_nos_arr);
            $other_pfc_nos = implode(",", $other_pfc_nos_arr);
        }

        if (count($remove_pfc_nos) > 0)
        {
            $params = array();
            $params['other_pfc_nos'] = $other_pfc_nos;
            $params['updated_date'] = date('Y-m-d H:i:s');
            $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

            $where = array("id" => $request->id);

            $table_name = "tbl_event_dharmshala_requests";
            $this->common_model->update_records($table_name, $params, $where);
        }

        return;  
    }

    public function dharmshala()
    {
        $data['module'] = 'event/event_dharmshala';
        $data['current_page'] = "event_dharmshala";
        $data['module_title'] = "Event Dharmshala";
        $data['page_title'] = CLIENT_NAME . " - Event Dharmshala";
        $data['events'] = get_events();
        $this->load->view('index', $data);
    }

    public function lists_event_dharmshala()
    {
        $event_id = $this->input->post('event_id');

        $data = [];
        if ($event_id != '')
            $data = $this->landmark_model->get_event_dharmshala($event_id);

        $result['status'] = TRUE;
        $result['data'] = $data;

        echo json_encode($result);
    }

    public function get_dharmshala_details()
    {
        $id = $this->input->post('id');

        $details = $this->landmark_model->get_event_dharmshala_details($id);

        $result['status'] = TRUE;
        $result['details'] = $details;

        echo json_encode($result);
    }

    public function add_dharmshala()
    {
        $data['module'] = 'event/add_dharmshala';
        $data['current_page'] = "event_dharmshala";
        $data['module_title'] = "Add Event Dharmshala";
        $data['page_title'] = CLIENT_NAME . " - Add Event Dharmshala";
        $data['events'] = get_events();
        $this->load->view('index', $data);
    }

    public function edit_dharmshala($id)
    {
        $data['details'] = $this->landmark_model->get_event_dharmshala_details($id);
        $data['module'] = 'event/add_dharmshala';
        $data['current_page'] = "event_dharmshala";
        $data['module_title'] = "Add Event Dharmshala";
        $data['page_title'] = CLIENT_NAME . " - Add Event Dharmshala";
        $data['events'] = get_events();
        $this->load->view('index', $data);
    }

    public function manage_dharmshala()
    {
        $id = $this->input->post('txt_id');

        $params = array();
        $params['event_id'] = $this->input->post('event_id');
        $params['name'] = $this->input->post('txtName');
        $params['mobile_no'] = $this->input->post('txtMobile');
        $params['address'] = $this->input->post('txtAddress');
        $params['city'] = $this->input->post('txtCity');

        $arrCapacity = $this->input->post('txtCapacity');
        $arrRooms = $this->input->post('txtRooms');

        if (empty($id))
        {
            $params['created_date'] = date('Y-m-d H:i:s');
            $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];

            $table_name = "tbl_event_dharmshala";
            $id = $this->common_model->insert_data($table_name, $params);

            $data['status'] = TRUE;
            $data['message'] = "Dharmshala added successfully.";
        }
        else
        {
            $params['updated_date'] = date('Y-m-d H:i:s');
            $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

            $where = array('id' => $id);

            $table_name = "tbl_event_dharmshala";
            $this->common_model->update_records($table_name, $params, $where);

            $dharmshala_rooms = $this->landmark_model->get_event_dharmshala_rooms($id);
            foreach ($dharmshala_rooms as $room)
            {
                $capacity = $this->input->post('txtCapacity_' . $room->id);
                $rooms = $this->input->post('txtRooms_' . $room->id);

                if ($capacity != '' && $rooms != '')
                {
                    $params = array();
                    $params['capacity'] = $capacity;
                    $params['rooms'] = $rooms;

                    $where = array('id' => $room->id);

                    $table_name = "tbl_event_dharmshala_rooms";
                    $this->common_model->update_records($table_name, $params, $where);
                }
            }

            $data['status'] = TRUE;
            $data['message'] = "Dharmshala edited successfully.";
        }

        $cnt = 0;
        foreach ($arrCapacity as $capacity)
        {
            $rooms = $arrRooms[$cnt];

            if ($capacity != '' && $rooms != '')
            {
                $params = array();
                $params['dharmshala_id'] = $id;
                $params['capacity'] = $capacity;
                $params['rooms'] = $rooms;

                $table_name = "tbl_event_dharmshala_rooms";
                $this->common_model->insert_data($table_name, $params);
            }

            $cnt++;
        }

        echo json_encode($data);
    }

    public function delete_dharmshala()
    {
        $id = $this->input->post('id');

        $this->landmark_model->delete_dharmshala($id);

        $result['status'] = TRUE;
        $result['message'] = "Dharmshala deleted successfully.";

        echo json_encode($result);
    }

    public function delete_room()
    {
        $id = $this->input->post('id');

        $where = array('id' => $id);

        $table_name = "tbl_event_dharmshala_rooms";
        $this->common_model->delete_records($table_name, $where);

        $result['status'] = TRUE;
        $result['message'] = "Dharmshala Room deleted successfully.";

        echo json_encode($result);
    }

    public function get_rooms_capacity()
    {
        $event_id = $this->input->post('event_id');

        $data = get_dharmshala_rooms_capacity($event_id);

        $result['status'] = TRUE;
        $result['data'] = $data;

        echo json_encode($result);
    }

    public function get_dharmshala_request_details()
    {
        $event_id = $this->input->post('event_id');
        $request_id = $this->input->post('request_id');

        $request_details = $this->landmark_model->get_dharmshala_request_details($request_id);

        $result['status'] = TRUE;
        $result['data'] = $request_details;
        $result['rooms_capacity'] = get_dharmshala_rooms_capacity($event_id);
        $result['dharmshalas'] = $this->landmark_model->get_event_dharmshala($event_id);
        $result['confirm_pfc_numbers'] = get_confirm_pfc_numbers($event_id, $request_details->pfc_no);

        echo json_encode($result);
    }

    public function add_dharmshala_request()
    {
        $event_id = $this->input->get('event_id');

        $data['module'] = 'event/add_dharmshala_request';
        $data['current_page'] = "dharmshala_requests";
        $data['module_title'] = "Add Dharmshala Request";
        $data['page_title'] = CLIENT_NAME . " - Add Dharmshala Request";
        $data['event_id'] = $event_id;
        $data['rooms_capacity'] = get_dharmshala_rooms_capacity($event_id);
        $data['dharmshalas'] = $this->landmark_model->get_event_dharmshala($event_id);
        $this->load->view('index', $data);
    }

    public function edit_dharmshala_request()
    {
        $event_id = $this->input->get('event_id');
        $request_id = $this->input->get('id');

        $request_details = $this->landmark_model->get_dharmshala_request_details($request_id);

        $data['module'] = 'event/edit_dharmshala_request';
        $data['current_page'] = "dharmshala_requests";
        $data['module_title'] = "Edit Dharmshala Request";
        $data['page_title'] = CLIENT_NAME . " - Edit Dharmshala Request";
        $data['event_id'] = $event_id;
        $data['rooms_capacity'] = get_dharmshala_rooms_capacity($event_id);
        $data['dharmshalas'] = $this->landmark_model->get_event_dharmshala($event_id);
        $data['confirm_pfc_numbers'] = get_confirm_pfc_numbers($event_id, $request_details->pfc_no);
        $data['details'] = $request_details;
        $this->load->view('index', $data);
    }

    public function get_confirm_members()
    {
        $event_id = $this->input->post('event_id');
        $pfc_no = $this->input->post('pfc_no');

        $confirm_members = get_confirm_pfc_members($event_id, $pfc_no);
        $confirm_guests = get_confirm_pfc_guests($event_id, $pfc_no);

        $result['status'] = TRUE;
        $result['confirm_members'] = $confirm_members;
        $result['confirm_guests'] = $confirm_guests;
        $result['rooms_capacity'] = get_dharmshala_rooms_capacity($event_id);
        $result['dharmshalas'] = $this->landmark_model->get_event_dharmshala($event_id);
        $result['confirm_pfc_numbers'] = get_confirm_pfc_numbers($event_id, $pfc_no);

        echo json_encode($result);
    }

    public function get_other_pfc_members()
    {
        $event_id = $this->input->post('event_id');
        $pfc_nos = explode(",", $this->input->post('pfc_nos'));

        $arr_confirm_members = [];
        foreach ($pfc_nos as $pfc_no) 
        {
            $confirm_members = get_confirm_pfc_members($event_id, $pfc_no);
            $arr_confirm_members = array_merge($arr_confirm_members, $confirm_members);
        }

        $arr_confirm_guests = [];
        foreach ($pfc_nos as $pfc_no) 
        {
            $confirm_guests = get_confirm_pfc_guests($event_id, $pfc_no);
            $arr_confirm_guests = array_merge($arr_confirm_guests, $confirm_guests);
        }

        $result['status'] = TRUE;
        $result['confirm_members'] = $arr_confirm_members;
        $result['confirm_guests'] = $arr_confirm_guests;

        echo json_encode($result);
    }

    public function submit_dharmshala_application()
    {
        $event_id = $this->input->post('event_id');
        $room_capacity = $this->input->post('ddlRoomCapacity');

        $pfc_no = $this->input->post('txtPFCNo');
        $pfc_members = $this->input->post('chkMembers');
        $pfc_guests = $this->input->post('chkGuests');

        $other_pfc_nos = $this->input->post('ddlOtherPFC');
        $other_pfc_members = $this->input->post('chkOtherMembers');
        $other_pfc_guests = $this->input->post('chkOtherGuests');

        $dharmshala_name = $this->input->post('ddlDharmshala');
        $room_no = $this->input->post('txtRoomNo');

        $params = array();
        $params['event_id'] = $event_id;
        $params['room_capacity'] = $room_capacity;
        $params['pfc_no'] = $pfc_no;
        $params['pfc_members'] = implode(",", $pfc_members);
        $params['pfc_guests'] = implode(",", $pfc_guests);
        $params['other_pfc_nos'] = implode(",", $other_pfc_nos);
        $params['other_pfc_members'] = implode(",", $other_pfc_members);
        $params['other_pfc_guests'] = implode(",", $other_pfc_guests);
        $params['dharmshala_name'] = $dharmshala_name;
        $params['room_no'] = $room_no;
        $params['created_date'] = date('Y-m-d H:i:s');
        $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];
        
        $table_name = 'tbl_event_dharmshala_requests';
        $id = $this->common_model->insert_data($table_name, $params);

        if (count($pfc_members) > 0)
            update_pfc_members(implode(",", $pfc_members));

        if (count($pfc_guests) > 0)
            update_pfc_guests(implode(",", $pfc_guests));

        if (count($other_pfc_members) > 0)
            update_pfc_members(implode(",", $other_pfc_members));

        if (count($other_pfc_guests) > 0)
            update_pfc_guests(implode(",", $other_pfc_guests));

        $this->landmark_model->update_room_details($id);

        $result['status'] = TRUE;
        $result['message'] = 'Your request for Dharmshala Room is submitted.';

        echo json_encode($result);
    }

    public function update_dharmshala_application()
    {
        $event_id = $this->input->post('event_id');

        $request_id = $this->input->post('request_id');
        $room_capacity = $this->input->post('ddlRoomCapacity');

        $pfc_members = $this->input->post('chkMembers');
        $pfc_guests = $this->input->post('chkGuests');

        $other_pfc_nos = $this->input->post('ddlOtherPFC');
        $other_pfc_members = $this->input->post('chkOtherMembers');
        $other_pfc_guests = $this->input->post('chkOtherGuests');

        $dharmshala_name = $this->input->post('ddlDharmshala');
        $room_no = $this->input->post('txtRoomNo');

        $request_details = $this->landmark_model->get_dharmshala_request_details($request_id);
        
        $other_pfc_arr = [];
        if ($request_details->other_pfc_nos != NULL)
            $other_pfc_arr = explode(",", $request_details->other_pfc_nos);

        $other_pfc_members_arr = [];
        if ($request_details->other_pfc_members != NULL)
            $other_pfc_members_arr = explode(",", $request_details->other_pfc_members);

        $other_pfc_guests_arr = [];
        if ($request_details->other_pfc_guests != NULL)
            $other_pfc_guests_arr = explode(",", $request_details->other_pfc_guests);

        $params = array();
        $params['room_capacity'] = $room_capacity;
        $params['dharmshala_name'] = $dharmshala_name;
        $params['room_no'] = $room_no;
        $params['updated_date'] = date('Y-m-d H:i:s');
        $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

        if (count($other_pfc_nos) > 0)
        {
            $other_pfc_nos1 = array_merge($other_pfc_arr, $other_pfc_nos);
            $other_pfc_nos = array_unique($other_pfc_nos1);

            $params['other_pfc_nos'] = implode(",", $other_pfc_nos);
        }

        if (count($other_pfc_members) > 0)
        {
            $other_pfc_members1 = array_merge($other_pfc_members_arr, $other_pfc_members);
            $other_pfc_members = array_unique($other_pfc_members1);

            $params['other_pfc_members'] = implode(",", $other_pfc_members);
        }

        if (count($other_pfc_guests) > 0)
        {
            $other_pfc_guest1 = array_merge($other_pfc_guests_arr, $other_pfc_guests);
            $other_pfc_guests = array_unique($other_pfc_guest1);

            $params['other_pfc_guests'] = implode(",", $other_pfc_guests);
        }
        
        $where = array("id" => $request_id);

        $table_name = "tbl_event_dharmshala_requests";
        $this->common_model->update_records($table_name, $params, $where);

        if (count($other_pfc_members) > 0)
            update_pfc_members(implode(",", $other_pfc_members));

        if (count($other_pfc_guests) > 0)
            update_pfc_guests(implode(",", $other_pfc_guests));

        $this->landmark_model->update_room_details($request_id);

        $result['status'] = TRUE;
        $result['message'] = 'Your request for Dharmshala Room is updated.';

        echo json_encode($result);
    }

    public function dharmshala_requests()
    {
        $data['module'] = 'event/dharmshala_requests';
        $data['current_page'] = "dharmshala_requests";
        $data['module_title'] = "Event Dharmshala Requests";
        $data['page_title'] = CLIENT_NAME . " - Event Dharmshala Requests";
        $data['events'] = get_events();
        $data['rooms_capacity'] = get_dharmshala_rooms_capacity($data['events'][0]->id);
        $this->load->view('index', $data);
    }

    public function lists_dharmshala_requests()
    {
        $event_id = $this->input->post('event_id');
        $capacity = $this->input->post('capacity');

        $data = [];
        if ($event_id != '')
            $data = $this->landmark_model->get_dharmshala_requests($event_id, $capacity);

        $result['status'] = TRUE;
        $result['data'] = $data;

        echo json_encode($result);
    }

    public function delete_dharmshala_request()
    {
        $id = $this->input->post('id');

        $this->landmark_model->delete_dharmshala_request($id);
        
        $result['status'] = TRUE;
        $result['message'] = "Dharmshala Request deleted successfully.";

        echo json_encode($result);
    }

    public function export_dharmshala_requests()
    {
        $event_id = $this->input->get('event_id');
        $capacity = $this->input->get('capacity');

        $data = [];
        if ($event_id != '')
            $data = $this->landmark_model->get_dharmshala_requests($event_id, $capacity);

        export_dharmshala_requests('Dharmshala_Requests_' . date('Y_m_d_H_i_s') . '.xls', 'Dharmshala Requests', $data);
    }

    public function upload_event_dharmshala_rooms()
    {
        $event_id = $this->input->post('edr_event_id');
        $event_details = get_event_details($event_id);

        if (isset($_FILES['txtFile']['name']))
        {
            $ext = end(explode('.', $_FILES['txtFile']['name']));
            if ($ext != 'xlsx' && $ext != 'xls' && $ext != 'xlsb' && $ext != 'xlt')
            {
                $result['status'] = FALSE;
                $result['message'] = "File type Not allowed.";

                echo json_encode($result);

                return;
            }

            $file_path = $_FILES['txtFile']['tmp_name'];
            $excel_obj = PHPExcel_IOFactory::load($file_path);

            foreach ($excel_obj->getWorksheetIterator() as $worksheet)
            {
                $id = $worksheet->getCellByColumnAndRow(0, 1)->getValue();
                $pfc_no = $worksheet->getCellByColumnAndRow(1, 1)->getValue();
                $pfc_members = $worksheet->getCellByColumnAndRow(2, 1)->getValue();
                $total_pfc_members = $worksheet->getCellByColumnAndRow(3, 1)->getValue();
                $other_pfc_nos = $worksheet->getCellByColumnAndRow(4, 1)->getValue();
                $other_pfc_members = $worksheet->getCellByColumnAndRow(5, 1)->getValue();
                $other_total_pfc_members = $worksheet->getCellByColumnAndRow(6, 1)->getValue();
                $room_capacity = $worksheet->getCellByColumnAndRow(7, 1)->getValue();
                $requsted_date = $worksheet->getCellByColumnAndRow(8, 1)->getValue();
                $dharmshala_name = $worksheet->getCellByColumnAndRow(9, 1)->getValue();
                $room_no = $worksheet->getCellByColumnAndRow(10, 1)->getValue();

                if ($id != 'Id' || $pfc_no != 'PFC No' || $pfc_members != 'PFC Members' || $total_pfc_members != 'Total PFC Members' || $other_pfc_nos != 'Other PFC Nos.' || $other_pfc_members != 'Other PFC Members' || $other_total_pfc_members != 'Total Other PFC Members' || $room_capacity != 'Selected Room Capacity' || $requsted_date != 'Requested Date' || $dharmshala_name != 'Dharmshala Name' || $room_no != 'Room No.')
                {
                    $result['status'] = FALSE;
                    $result['message'] = "File structure is not valid.";

                    echo json_encode($result);

                    return;
                }

                $totalrow = $worksheet->getHighestRow();
                $totalcolumn = $worksheet->getHighestColumn();

                for ($i = 2; $i <= $totalrow; $i++)
                {
                    $id = $worksheet->getCellByColumnAndRow(0, $i)->getValue();
                    $pfc_no = $worksheet->getCellByColumnAndRow(1, $i)->getValue();
                    $pfc_members = $worksheet->getCellByColumnAndRow(2, $i)->getValue();
                    $total_pfc_members = $worksheet->getCellByColumnAndRow(3, $i)->getValue();
                    $other_pfc_nos = $worksheet->getCellByColumnAndRow(4, $i)->getValue();
                    $other_pfc_members = $worksheet->getCellByColumnAndRow(5, $i)->getValue();
                    $other_total_pfc_members = $worksheet->getCellByColumnAndRow(6, $i)->getValue();
                    $room_capacity = $worksheet->getCellByColumnAndRow(7, $i)->getValue();
                    $requsted_date = $worksheet->getCellByColumnAndRow(8, $i)->getValue();
                    $dharmshala_name = $worksheet->getCellByColumnAndRow(9, $i)->getValue();
                    $room_no = $worksheet->getCellByColumnAndRow(10, $i)->getValue();

                    $params = array();
                    $params['dharmshala_name'] = $dharmshala_name;
                    $params['room_no'] = $room_no;

                    $request_details = $this->landmark_model->get_dharmshala_request_details($id);
                    if (!empty($request_details->id))
                    {
                        $params['updated_date'] = date('Y-m-d H:i:s');
                        $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

                        $where = array("id" => $request_details->id);

                        $table_name = "tbl_event_dharmshala_requests";
                        $this->common_model->update_records($table_name, $params, $where);

                        $this->landmark_model->update_room_details($request_details->id);
                    }
                }
            }
        }

        $result['status'] = TRUE;
        $result['message'] = "Room Details uploaded successfully.";

        echo json_encode($result);
    }

    public function visitors()
    {
        $events = get_events(1);
        
        $event_id = -1;
        if (count($events) > 0)
            $event_id = $events[0]->id;

        $data['module'] = 'event/visitors';
        $data['current_page'] = "event_visitors";
        $data['module_title'] = "Event Visitors";
        $data['page_title'] = CLIENT_NAME . " - Event Visitors";
        $data['events'] = $events;
        $data['visitors'] = $this->landmark_model->get_event_visitors($event_id);
        $data['last_reg_no'] = $this->landmark_model->get_last_registration_no($event_id);
        $this->load->view('index', $data);
    }

    public function lists_event_visitors()
    {
        $event_id = $this->input->post('event_id');
        $data = $this->landmark_model->get_event_visitors($event_id);

        $result['status'] = TRUE;
        $result['data'] = $data;

        echo json_encode($result);
    }

    public function export_event_visitors()
    {
        $event_id = $this->input->get('event_id');
        $data = $this->landmark_model->get_event_visitors($event_id);

        export_event_visitors_excel_file('Event_Visitors_' . date('Y_m_d_H_i_s') . '.xls', 'Event Visitors', $data);
    }

    public function get_event_visitor_numbers()
    {
        $event_id = $this->input->post('event_id');

        $result['status'] = TRUE;
        $result['visitors'] = $this->landmark_model->get_event_visitors($event_id);
        $result['last_reg_no'] = $this->landmark_model->get_last_registration_no($event_id);

        echo json_encode($result);
    }

    public function declare_lucky_winner()
    {        
        $event_id = $this->input->post('ddlEventDraw');
        $from_reg_no = $this->input->post('ddlFrom');
        $to_reg_no = $this->input->post('ddlTo');

        $exclude_reg_nos = [];

        $exclude_visitors = $this->landmark_model->get_event_visitors($event_id, 1);
        foreach ($exclude_visitors as $list) 
        {
            $exclude_reg_nos[] = $list->registration_no;
        }

        $array = range($from_reg_no, $to_reg_no);
        $final_array = array_values(array_diff($array, $exclude_reg_nos));

        $lucky_reg_no = $final_array[rand(0, count($final_array))];

        $params = array();
        $params['event_id'] = $event_id;
        $params['from_reg_no'] = $from_reg_no;
        $params['to_reg_no'] = $to_reg_no;
        $params['lucky_reg_no'] = $lucky_reg_no;
        $params['created_date'] = date('Y-m-d H:i:s');
        $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];
        
        $table_name = 'tbl_visitors_lucky_draw';
        $id = $this->common_model->insert_data($table_name, $params);

        $visitor_details = $this->landmark_model->get_visitor_details($event_id, $lucky_reg_no);

        $mobile = $visitor_details->mobile_no;
        $mobile = (strlen($mobile) == 10) ? "91" . $mobile : $mobile;

        $message = 'Dear ' . $visitor_details->name . '

Congratulations!

You have been a lucky draw winner. You are entitled to gift vouchers worth Rs. 500.00, which you can redeem against shopping at any of our stalls.

We thank you for visiting Dhanera Empowerment Exhibition. We hope you had a pleasant shopping experience.

Rules and Regulations:

1. The gift voucher can be redeemed against Goods or Services purchased at the exhibition only. Cash redemption is not possible.
2. No claim will be entertained for the loss of the gift voucher.';

        $request = get_wapp_url($mobile, $message);
        $response = send_wapp_message($mobile, $message);

        $params = array();
        $params['request'] = $request;
        $params['response'] = $response;
        $params['updated_date'] = date('Y-m-d H:i:s');

        $where = array("id" => $id);

        $table_name = 'tbl_visitors_lucky_draw';
        $this->common_model->update_records($table_name, $params, $where);

        $params = array();
        $params['is_cancelled'] = 1;
        $params['updated_date'] = date('Y-m-d H:i:s');

        $where = array("id" => $visitor_details->id);

        $table_name = 'tbl_visitors';
        $this->common_model->update_records($table_name, $params, $where);

        $result['status'] = TRUE;
        $result['message'] = "The Lucky Draw Winner is " . $lucky_reg_no . ".";

        echo json_encode($result);
    }

    public function view_lucky_draws()
    {
        $data['module'] = 'event/view_lucky_draws';
        $data['current_page'] = "event_visitors";
        $data['module_title'] = "View Lucky Draws";
        $data['page_title'] = CLIENT_NAME . " - View Lucky Draws";
        $data['events'] = get_events(1);
        $this->load->view('index', $data);
    }

    public function lists_lucky_draws()
    {
        $event_id = $this->input->post('event_id');
        $data = $this->landmark_model->get_lucky_draws($event_id);

        $result['status'] = TRUE;
        $result['data'] = $data;

        echo json_encode($result);
    }

    public function export_lucky_draws()
    {
        $event_id = $this->input->get('event_id');
        $data = $this->landmark_model->get_lucky_draws($event_id);

        export_lucky_draws_excel_file('Visitors_Lucky_Draws_' . date('Y_m_d_H_i_s') . '.xls', 'Visitors Lucky Draws', $data);
    }
}
