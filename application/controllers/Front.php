<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Front extends Front_Controller
{

    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $data['module'] = 'frontend/home';
        $this->load->view('frontend/index', $data);
    }

    public function event($event_code)
    {
        $event_details = get_event_details_by_code($event_code);
        if (empty($event_details))
        {
            echo "<b>No Event Found.</b>";
            return;
        }

        if ($event_details->image_file != '')
            $event_details->image_file_path = EVENTS_URL . $event_details->image_file;

        $data['details'] = $event_details;
        $this->load->view('frontend/event', $data);
    }

    public function dharmshala($event_code)
    {
        $event_details = get_event_details_by_code($event_code);
        if (empty($event_details))
        {
            echo "<b>No Event Found.</b>";
            return;
        }

        if ($event_details->image_file != '')
            $event_details->image_file_path = EVENTS_URL . $event_details->image_file;

        $data['details'] = $event_details;
        $data['rooms_capacity'] = get_dharmshala_rooms_capacity($event_details->id);
        $this->load->view('frontend/dharmshala', $data);
    }

    public function event_visitor_form()
    {
        $this->load->view('frontend/visitor', $data);
    }

    public function get_pfc_members()
    {
        $pfc_no = $this->input->post('pfc_no');

        $family_members = $this->front_model->get_family_members($pfc_no);
        if (empty($family_members))
        {
            $result['status'] = FALSE;
            $result['message'] = 'No PFC or members Found.';
        }
        else
        {
            $result['status'] = TRUE;
            $result['data'] = $family_members;
        }

        echo json_encode($result);
    }

    public function get_member_details()
    {
        $pfc_no = $this->input->post('pfc_no');
        $member_id = $this->input->post('member_id');

        $details = $this->front_model->get_family_member_details($pfc_no, $member_id);

        $result['status'] = TRUE;
        $result['data'] = $details;

        echo json_encode($result);
    }

    public function check_visitor_validity()
    {
        $event_id = $this->input->post('event_id');
        $mobile = $this->input->post('mobile_no');

        $mobile = (strlen($mobile) == 13) ? str_replace("+91", "", $mobile) : $mobile;
        $mobile = (strlen($mobile) == 12) ? str_replace("91", "", $mobile) : $mobile;

        $visitor_details = $this->front_model->get_visitor_details($event_id, $mobile);
        if (!empty($visitor_details))
        {
            $result['status'] = FALSE;
            $result['message'] = 'You are already registered.';
        }
        else
        {
            $result['status'] = TRUE;
        }

        echo json_encode($result);
    }

    public function register_visitor()
    {
        $event_id = $this->input->post('ddlEvent');
        $pfc_no = $this->input->post('txtPFCNo');
        $name = $this->input->post('txtName');
        $mobile = $this->input->post('txtMobile');
        $gender = $this->input->post('ddlGender');
        $age = $this->input->post('txtAge');

        $event_details = get_event_details($event_id);
        $registration_no = $this->front_model->get_visitor_registration_no($event_id);

        $params = array();
        $params['event_id'] = $event_id;
        $params['registration_no'] = $registration_no;
        $params['pfc_no'] = $pfc_no;
        $params['name'] = $name;
        $params['mobile_no'] = $mobile;
        $params['gender'] = $gender;
        $params['age'] = $age;
        $params['created_date'] = date('Y-m-d H:i:s');
        
        $table_name = 'tbl_visitors';
        $id = $this->common_model->insert_data($table_name, $params);

        $result['status'] = TRUE;
        $result['message'] = 'Your application is submitted. Your registration no. is ' . $registration_no . '.';

        $mobile = (strlen($mobile) == 10) ? "91" . $mobile : $mobile;

        $message = 'Dear ' . $name . '

Thank you for registering to Dhanera Empowerment Exhibition.

Your token no. is ' . $registration_no . '. Kindly save this message to claim your gift voucher in case your token no. is selected in the Lucky Draw. 

We wish you Happy shopping.

Dhanera Sahyog Foundation
and
Dhanera Business Group.';

        $request = get_wapp_url($mobile, $message, $event_details->whatsapp_token);
        $response = send_wapp_message($mobile, $message, $event_details->whatsapp_token);

        $params = array();
        $params['request'] = $request;
        $params['response'] = $response;
        $params['updated_date'] = date('Y-m-d H:i:s');

        $where = array("id" => $id);

        $table_name = 'tbl_visitors';
        $this->common_model->update_records($table_name, $params, $where);

        echo json_encode($result);
    }

    public function check_validity()
    {
        $event_id = $this->input->post('event_id');
        $pfc_no = $this->input->post('pfc_no');

        /*$event_pfc_details = get_event_pfc_details($event_id, $pfc_no);
        if (!empty($event_pfc_details) && $event_pfc_details->is_received == 1)
        {
            $result['status'] = FALSE;
            $result['message'] = 'Your payment has been received for this event.';            
        }
        else
        {*/
            $event_details = get_event_details($event_id);
            $event_groups = explode(",", $event_details->groups_names);

            $pfc_details = $this->front_model->get_pfc_details($pfc_no);
            $pfc_groups = get_group_names($pfc_details->country, $pfc_details->city, $pfc_details->vatani, $pfc_details->sampraday, $pfc_details->gachchh);

            if (count(array_intersect($pfc_groups, $event_groups)) > 0)
            {
                $result['status'] = TRUE;
            }
            else
            {
                $result['status'] = FALSE;
                $result['message'] = 'You are not belongs to the group of this event.';
            }
        //}

        echo json_encode($result);
    }

    public function get_family_members()
    {
        $event_id = $this->input->post('event_id');
        $pfc_no = $this->input->post('pfc_no');

        $event_details = get_event_details($event_id);
        $event_pfc_details = get_event_pfc_details($event_id, $pfc_no);
        $family_members = $this->front_model->get_family_members($pfc_no);

        $event_member_ids = get_event_pfc_member_ids($event_id, $pfc_no);
        if (!empty($event_member_ids))
        {
            foreach ($family_members as $family_member) 
            {
                if ($event_details->age_range_start != 0 && $family_member->age < $event_details->age_range_start)
                {
                    $family_member->checked = 0;
                    $family_member->disabled = 1;
                }
                
                if ($event_details->age_range_end != 0 && $family_member->age > $event_details->age_range_end)
                {
                    $family_member->checked = 0;
                    $family_member->disabled = 1;
                }

                if (in_array($family_member->id, $event_member_ids))
                {
                    $family_member->checked = 1;
                    // if ($event_pfc_details->is_received == 1)
                        $family_member->disabled = 1;
                }
            }
        }

        $result['status'] = TRUE;
        $result['data'] = $family_members;

        echo json_encode($result);
    }

    public function get_confirm_members()
    {
        $event_id = $this->input->post('event_id');
        $pfc_no = $this->input->post('pfc_no');

        $confirm_members = get_confirm_pfc_members($event_id, $pfc_no);
        foreach ($confirm_members as $confirm_member) 
        {
            $confirm_member->checked = 1;
        }

        $confirm_guests = get_confirm_pfc_guests($event_id, $pfc_no);
        foreach ($confirm_guests as $confirm_guest) 
        {
            $confirm_guest->checked = 1;
        }

        $result['status'] = TRUE;
        $result['confirm_members'] = $confirm_members;
        $result['confirm_guests'] = $confirm_guests;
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

    public function submit_application()
    {
        $event_id = $this->input->post('event_id');
        $event_details = get_event_details($event_id);

        $pfc_no = $this->input->post('txtPFCNo');
        $pfc_members = $this->input->post('chkMembers');

        $total_amount = 0;
        if ($event_details->is_paid == 1)
        {
            if ($event_details->amount_type == 1)
                $total_amount = $event_details->amount;
            else if ($event_details->amount_type == 2)
                $total_amount = $event_details->amount * count($pfc_members);
        }

        $event_pfc_details = get_event_pfc_details($event_id, $pfc_no);
        $already_received = $event_pfc_details->is_received;

        if (!empty($event_pfc_details))
        {
            $token_number = $event_pfc_details->token_number;
            $event_pfc_id = $event_pfc_details->id;

            $params = array();
            $params['is_received'] = 0;
            $params['total_amount'] = $total_amount + $event_pfc_details->total_amount;
            $params['updated_date'] = date('Y-m-d H:i:s');

            $where = array("id" => $event_pfc_id);

            $table_name = 'tbl_event_pfcs';
            $this->common_model->update_records($table_name, $params, $where);

            $member_ids = get_event_pfc_member_ids($event_id, $pfc_no, -1);
            foreach ($pfc_members as $pfc_member) 
            {
                if (!in_array($pfc_member, $member_ids))
                {
                    $params = array();
                    $params['event_pfc_id'] = $event_pfc_id;
                    $params['member_id'] = $pfc_member;
                    $params['created_date'] = date('Y-m-d H:i:s');
                    
                    $table_name = 'tbl_event_members';
                    $this->common_model->insert_data($table_name, $params);
                }
            }

            foreach ($event_details->questionnaire as $questionnaire)
            {
                $questionnaire_answers = $this->input->post('ddlQuest_' . $questionnaire->id);

                $params = array();
                $params['answers'] = implode(",", $questionnaire_answers);
                $params['updated_date'] = date('Y-m-d H:i:s');

                $where = array("event_pfc_id" => $event_pfc_id, "questionnaire_id" => $questionnaire->id);

                $table_name = 'tbl_event_member_answers';
                $this->common_model->update_records($table_name, $params, $where);
            }

            $result['status'] = TRUE;
            $result['message'] = 'Your application has been updated. Your token no. is ' . $token_number . '. You have to pay Rs. ' . $total_amount . '. Event Organizer: ' . $event_details->organizer;
        }
        else
        {
            $token_number = time();

            $params = array();
            $params['token_number'] = $token_number;
            $params['event_id'] = $event_id;
            $params['pfc_no'] = $pfc_no;
            $params['total_amount'] = $total_amount;
            $params['created_date'] = date('Y-m-d H:i:s');
            
            $table_name = 'tbl_event_pfcs';
            $event_pfc_id = $this->common_model->insert_data($table_name, $params);

            foreach ($pfc_members as $pfc_member)
            {
                $params = array();
                $params['event_pfc_id'] = $event_pfc_id;
                $params['member_id'] = $pfc_member;
                $params['created_date'] = date('Y-m-d H:i:s');
                
                $table_name = 'tbl_event_members';
                $this->common_model->insert_data($table_name, $params);
            }

            foreach ($event_details->questionnaire as $questionnaire)
            {
                $questionnaire_answers = $this->input->post('ddlQuest_' . $questionnaire->id);

                $params = array();
                $params['event_pfc_id'] = $event_pfc_id;
                $params['questionnaire_id'] = $questionnaire->id;
                $params['answers'] = implode(",", $questionnaire_answers);
                $params['created_date'] = date('Y-m-d H:i:s');
                
                $table_name = 'tbl_event_member_answers';
                $this->common_model->insert_data($table_name, $params);
            }

            $result['status'] = TRUE;
            $result['message'] = 'Your application is submitted. Your token no. is ' . $token_number . '. You have to pay Rs. ' . $total_amount . '. Event Organizer: ' . $event_details->organizer;
        }

        $mobile_no = get_head_mobile_no($pfc_no)->mobile_no;

        $head_details = get_head_details($pfc_no);
        $member_name = $head_details->first_name;

        send_sms_event_registration([$mobile_no], $member_name, $event_details->title, $token_number, 'Rs. ' . $total_amount, $event_details->organizer);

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

        $params = array();
        $params['event_id'] = $event_id;
        $params['room_capacity'] = $room_capacity;
        $params['pfc_no'] = $pfc_no;
        $params['pfc_members'] = implode(",", $pfc_members);
        $params['pfc_guests'] = implode(",", $pfc_guests);
        $params['other_pfc_nos'] = implode(",", $other_pfc_nos);
        $params['other_pfc_members'] = implode(",", $other_pfc_members);
        $params['other_pfc_guests'] = implode(",", $other_pfc_guests);
        $params['created_date'] = date('Y-m-d H:i:s');
        
        $table_name = 'tbl_event_dharmshala_requests';
        $this->common_model->insert_data($table_name, $params);

        if (count($pfc_members) > 0)
            update_pfc_members(implode(",", $pfc_members));

        if (count($pfc_guests) > 0)
            update_pfc_guests(implode(",", $pfc_guests));

        if (count($other_pfc_members) > 0)
            update_pfc_members(implode(",", $other_pfc_members));

        if (count($other_pfc_guests) > 0)
            update_pfc_guests(implode(",", $other_pfc_guests));

        $result['status'] = TRUE;
        $result['message'] = 'Your request for Dharmshala Room is submitted.';

        echo json_encode($result);
    }

    public function edit_family($encrypted_string)
    {
        $pfc_no = decrypt_string($encrypted_string);

        $result['module_title'] = "Edit PFC Details";
        $result['vatanis'] = get_all_vatani();
        $result['sampradays'] = get_all_sampraday();
        $result['gachchhs'] = get_all_gachchh();
        $result['family_surnames'] = get_all_family_surnames();
        $result['pfc_no'] = $pfc_no;
        $result['enc_pfc_no'] = $encrypted_string;
        $result['request_exists'] = is_request_exists_for_pfc($pfc_no);

        if ($result['request_exists'] == 0)
        {
            $pfc_details = $this->front_model->get_pfc_details($pfc_no);        
            $pfc_details->landline_numbers = $this->front_model->get_landline_numbers($pfc_no);
            $pfc_details->mobile_numbers = $this->front_model->get_mobile_numbers($pfc_no);
            $pfc_details->emails = $this->front_model->get_emails($pfc_no);

            if ($pfc_details->file_name != NULL || $pfc_details->file_name != "")
            {
                $pfc_details->file_name = USER_FILES_URL . $pfc_details->file_name;
            }
            
            $family_members = $this->front_model->get_family_members($pfc_no);

            $cnt = 0;
            foreach ($family_members as $detail)
            {
                if ($detail->file_name != NULL || $detail->file_name != "")
                {
                    $family_members[$cnt]->file_name = USER_FILES_URL . $detail->file_name;
                }

                $family_members[$cnt]->member_id = encrypt_string($detail->id);
                $family_members[$cnt]->request_exists = is_member_request_exists($pfc_no, $detail->id);
                $cnt++;
            }
    
            $result['pfc_details'] = $pfc_details;
            $result['family_members'] = $family_members;
        }

        $this->load->view('frontend/edit_family', $result);
    }

    public function edit_family_member($enc_pfc_no, $enc_member_id)
    {
        $pfc_no = decrypt_string($enc_pfc_no);
        $member_id = decrypt_string($enc_member_id);

        if (is_request_exists_for_pfc($pfc_no))
        {
            redirect(SITE_URL . "families/" . $enc_pfc_no);
        }

        $family_details = $this->front_model->get_family_member_details($pfc_no, $member_id);        
        if ($family_details->file_name != NULL || $family_details->file_name != "")
        {
            $family_details->file_name = USER_FILES_URL . $family_details->file_name;
        }

        $result['module_name'] = 'Edit Family Member Details';
        $result['family_details'] = $family_details;
        $result['pfc_no'] = $pfc_no;
        $result['relations'] = get_all_relations();
        $result['family_surnames'] = get_all_family_surnames();
        $result['marital_status'] = ['Unmarried', 'Married', 'Separate', 'Divorce', 'Widower', 'Widow'];
        $result['blood_groups'] = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-', "Don't Know"];
        $result['degrees'] = ['Post Graduate', 'Graduate', 'HSC (12th Std)', 'SSC (10th Std)', 'Below SSC', 'Yet to Begin', 'IlLiterate'];
        $result['genders'] = [['M','Male'], ['F','Female']];

        $this->load->view('frontend/edit_member', $result);
    }

    public function save_family()
    {
        $pfc_no = $this->input->post('pfc_no');

        if (is_request_exists_for_pfc($pfc_no))
        {
            $result['status'] = FALSE;
            $result['current_page'] = "darshika";
            $result['message'] = "Request already exists for the PFC No " . $pfc_no;

            echo json_encode($result);

            return;
        }

        $pfc_details = $this->front_model->get_pfc_details($pfc_no);        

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
        $no_change = $this->input->post('no_change');

        $hid_first_name = $pfc_details->first_name;
        $hid_middle_name = $pfc_details->middle_name;
        $hid_grand_father_name = $pfc_details->grand_father_name;
        $hid_family_surname = $pfc_details->family_surname;
        $hid_postal_surname = $pfc_details->postal_surname;
        $hid_vatani = $pfc_details->vatani;
        $hid_sampraday = $pfc_details->sampraday;
        $hid_gachchh = $pfc_details->gachchh;
        $hid_address1 = $pfc_details->address1;
        $hid_address2 = $pfc_details->address2;
        $hid_address3 = $pfc_details->address3;
        $hid_sub_city = $pfc_details->sub_city;
        $hid_city = $pfc_details->city;
        $hid_state = $pfc_details->state;
        $hid_country = $pfc_details->country;
        $hid_pincode = $pfc_details->pincode;

        $changes_count = 0;

        if ($first_name != $hid_first_name)
            $changes_count++;

        if ($middle_name != $hid_middle_name)
            $changes_count++;

        if ($grand_father_name != $hid_grand_father_name)
            $changes_count++;

        if ($family_surname != $hid_family_surname)
            $changes_count++;

        if ($postal_surname != $hid_postal_surname)
            $changes_count++;

        if ($vatani != $hid_vatani)
            $changes_count++;

        if ($sampraday != $hid_sampraday)
            $changes_count++;

        if ($gachchh != $hid_gachchh)
            $changes_count++;

        if ($address1 != $hid_address1)
            $changes_count++;

        if ($address2 != $hid_address2)
            $changes_count++;

        if ($address3 != $hid_address3)
            $changes_count++;

        if ($sub_city != $hid_sub_city)
            $changes_count++;

        if ($city != $hid_city)
            $changes_count++;

        if ($state != $hid_state)
            $changes_count++;

        if ($country != $hid_country)
            $changes_count++;

        if ($pincode != $hid_pincode)
            $changes_count++;

        $landline_numbers = $this->front_model->get_landline_numbers($pfc_no);

        foreach ($landline_numbers as $landline_number)
        {
            $landline_name = $this->input->post('txtLandlineName' . $landline_number->id);
            $landline_no = $this->input->post('txtLandlineNo' . $landline_number->id);

            $hid_landline_name = $landline_number->landline_name;
            $hid_landline_no = $landline_number->landline_no;

            if ($landline_name != $hid_landline_name)
                $changes_count++;

            if ($landline_no != $hid_landline_no)
                $changes_count++;
        }

        $mobile_numbers = $this->front_model->get_mobile_numbers($pfc_no);

        foreach ($mobile_numbers as $mobile_number)
        {
            $mobile_name = $this->input->post('ddlMobileName' . $mobile_number->id);
            $mobile_no = $this->input->post('txtMobileNo' . $mobile_number->id);
            $send_sms = $this->input->post('ddlMobileSendSms' . $mobile_number->id);
            $whatsapp = $this->input->post('ddlMobileWhatsapp' . $mobile_number->id);

            $hid_mobile_name = $mobile_number->mobile_name;
            $hid_mobile_no = $mobile_number->mobile_no;
            $hid_send_sms = $mobile_number->send_sms;
            $hid_whatsapp = $mobile_number->whatsapp;

            if ($mobile_name != $hid_mobile_name)
                $changes_count++;

            if ($mobile_no != $hid_mobile_no)
                $changes_count++;

            if ($send_sms != $hid_send_sms)
                $changes_count++;

            if ($whatsapp != $hid_whatsapp)
                $changes_count++;
        }

        $emails = $this->front_model->get_emails($pfc_no);

        foreach ($emails as $email)
        {
            $email_name = $this->input->post('txtEmailName' . $email->id);
            $email_address = $this->input->post('txtEmailAddress' . $email->id);
            $send_email = $this->input->post('ddlSendEmail' . $email->id);

            $hid_email_name = $email->email_name;
            $hid_email_address = $email->email_address;
            $hid_send_email = $email->send_email;

            if ($email_name != $hid_email_name)
                $changes_count++;

            if ($email_address != $hid_email_address)
                $changes_count++;

            if ($send_email != $hid_send_email)
                $changes_count++;
        }

        if ($changes_count == 0 && $no_change == 0)
        {
            $result['status'] = FALSE;
            $result['message'] = "Please tick 'No Change' if there is no changes in any details.";

            echo json_encode($result);

            return;
        }

        $member_id = NULL;

        if ($first_name != $hid_first_name)
        {
            $field_display_name = "First Name";
            $field_name = "first_name";
            $field_value = $first_name;

            $this->insert_pfc_requests($pfc_no, $member_id, $field_display_name, $field_name, $field_value);
        }

        if ($middle_name != $hid_middle_name)
        {
            $field_display_name = "Middle Name";
            $field_name = "middle_name";
            $field_value = $middle_name;

            $this->insert_pfc_requests($pfc_no, $member_id, $field_display_name, $field_name, $field_value);
        }

        if ($grand_father_name != $hid_grand_father_name)
        {
            $field_display_name = "Grand Father Name";
            $field_name = "grand_father_name";
            $field_value = $grand_father_name;

            $this->insert_pfc_requests($pfc_no, $member_id, $field_display_name, $field_name, $field_value);
        }

        if ($family_surname != $hid_family_surname)
        {
            $field_display_name = "Family Surname";
            $field_name = "family_surname";
            $field_value = $family_surname;

            $this->insert_pfc_requests($pfc_no, $member_id, $field_display_name, $field_name, $field_value);
        }

        if ($postal_surname != $hid_postal_surname)
        {
            $field_display_name = "Postal Surname";
            $field_name = "postal_surname";
            $field_value = $postal_surname;

            $this->insert_pfc_requests($pfc_no, $member_id, $field_display_name, $field_name, $field_value);
        }

        if ($vatani != $hid_vatani)
        {
            $field_display_name = "Vatani";
            $field_name = "vatani";
            $field_value = $vatani;

            $this->insert_pfc_requests($pfc_no, $member_id, $field_display_name, $field_name, $field_value);
        }

        if ($sampraday != $hid_sampraday)
        {
            $field_display_name = "Sampraday";
            $field_name = "sampraday";
            $field_value = $sampraday;

            $this->insert_pfc_requests($pfc_no, $member_id, $field_display_name, $field_name, $field_value);
        }

        if ($gachchh != $hid_gachchh)
        {
            $field_display_name = "Gachchh";
            $field_name = "gachchh";
            $field_value = $gachchh;

            $this->insert_pfc_requests($pfc_no, $member_id, $field_display_name, $field_name, $field_value);
        }

        if ($address1 != $hid_address1)
        {
            $field_display_name = "Flat/Bungalow No.";
            $field_name = "address1";
            $field_value = $address1;

            $this->insert_pfc_requests($pfc_no, $member_id, $field_display_name, $field_name, $field_value);
        }

        if ($address2 != $hid_address2)
        {
            $field_display_name = "Building/Society Name";
            $field_name = "address2";
            $field_value = $address2;

            $this->insert_pfc_requests($pfc_no, $member_id, $field_display_name, $field_name, $field_value);
        }

        if ($address3 != $hid_address3)
        {
            $field_display_name = "Road/Area Name";
            $field_name = "address3";
            $field_value = $address3;

            $this->insert_pfc_requests($pfc_no, $member_id, $field_display_name, $field_name, $field_value);
        }

        if ($sub_city != $hid_sub_city)
        {
            $field_display_name = "Sub City";
            $field_name = "sub_city";
            $field_value = $sub_city;

            $this->insert_pfc_requests($pfc_no, $member_id, $field_display_name, $field_name, $field_value);
        }

        if ($city != $hid_city)
        {
            $field_display_name = "City";
            $field_name = "city";
            $field_value = $city;

            $this->insert_pfc_requests($pfc_no, $member_id, $field_display_name, $field_name, $field_value);
        }

        if ($state != $hid_state)
        {
            $field_display_name = "State";
            $field_name = "state";
            $field_value = $state;

            $this->insert_pfc_requests($pfc_no, $member_id, $field_display_name, $field_name, $field_value);
        }

        if ($country != $hid_country)
        {
            $field_display_name = "Country";
            $field_name = "country";
            $field_value = $country;

            $this->insert_pfc_requests($pfc_no, $member_id, $field_display_name, $field_name, $field_value);
        }

        if ($pincode != $hid_pincode)
        {
            $field_display_name = "Pincode";
            $field_name = "pincode";
            $field_value = $pincode;

            $this->insert_pfc_requests($pfc_no, $member_id, $field_display_name, $field_name, $field_value);
        }

        $landline_numbers = $this->front_model->get_landline_numbers($pfc_no);

        foreach ($landline_numbers as $landline_number)
        {
            $landline_name = $this->input->post('txtLandlineName' . $landline_number->id);
            $landline_no = $this->input->post('txtLandlineNo' . $landline_number->id);

            $hid_landline_name = $landline_number->landline_name;
            $hid_landline_no = $landline_number->landline_no;

            if ($landline_name != $hid_landline_name)
            {
                $field_display_name = "Landline Name";
                $field_name = "landline_name#" . $landline_number->id;
                $field_value = $landline_name;

                $this->insert_pfc_requests($pfc_no, $member_id, $field_display_name, $field_name, $field_value);
            }

            if ($landline_no != $hid_landline_no)
            {
                $field_display_name = "Landline Number";
                $field_name = "landline_no#" . $landline_number->id;
                $field_value = $landline_no;

                $this->insert_pfc_requests($pfc_no, $member_id, $field_display_name, $field_name, $field_value);
            }
        }

        $mobile_numbers = $this->front_model->get_mobile_numbers($pfc_no);

        foreach ($mobile_numbers as $mobile_number)
        {
            $mobile_name = $this->input->post('ddlMobileName' . $mobile_number->id);
            $mobile_no = $this->input->post('txtMobileNo' . $mobile_number->id);
            $send_sms = $this->input->post('ddlMobileSendSms' . $mobile_number->id);
            $whatsapp = $this->input->post('ddlMobileWhatsapp' . $mobile_number->id);

            $hid_mobile_name = $mobile_number->mobile_name;
            $hid_mobile_no = $mobile_number->mobile_no;
            $hid_send_sms = $mobile_number->send_sms;
            $hid_whatsapp = $mobile_number->whatsapp;

            if ($mobile_name != $hid_mobile_name)
            {
                $field_display_name = "Mobile Name";
                $field_name = "mobile_name#" . $mobile_number->id;
                $field_value = $mobile_name;

                $this->insert_pfc_requests($pfc_no, $member_id, $field_display_name, $field_name, $field_value);
            }

            if ($mobile_no != $hid_mobile_no)
            {
                $field_display_name = "Mobile Number";
                $field_name = "mobile_no#" . $mobile_number->id;
                $field_value = $mobile_no;

                $this->insert_pfc_requests($pfc_no, $member_id, $field_display_name, $field_name, $field_value);
            }

            if ($send_sms != $hid_send_sms)
            {
                $field_display_name = "Mobile Send SMS";
                $field_name = "mobile_send_sms#" . $mobile_number->id;
                $field_value = $send_sms;

                $this->insert_pfc_requests($pfc_no, $member_id, $field_display_name, $field_name, $field_value);
            }

            if ($whatsapp != $hid_whatsapp)
            {
                $field_display_name = "Mobile Whatsapp";
                $field_name = "mobile_whatsapp#" . $mobile_number->id;
                $field_value = $whatsapp;

                $this->insert_pfc_requests($pfc_no, $member_id, $field_display_name, $field_name, $field_value);
            }
        }

        $emails = $this->front_model->get_emails($pfc_no);

        foreach ($emails as $email)
        {
            $email_name = $this->input->post('txtEmailName' . $email->id);
            $email_address = $this->input->post('txtEmailAddress' . $email->id);
            $send_email = $this->input->post('ddlSendEmail' . $email->id);

            $hid_email_name = $email->email_name;
            $hid_email_address = $email->email_address;
            $hid_send_email = $email->send_email;

            if ($email_name != $hid_email_name)
            {
                $field_display_name = "Email Name";
                $field_name = "email_name#" . $email->id;
                $field_value = $email_name;

                $this->insert_pfc_requests($pfc_no, $member_id, $field_display_name, $field_name, $field_value);
            }

            if ($email_address != $hid_email_address)
            {
                $field_display_name = "Email Address";
                $field_name = "email_address#" . $email->id;
                $field_value = $email_address;

                $this->insert_pfc_requests($pfc_no, $member_id, $field_display_name, $field_name, $field_value);
            }

            if ($send_email != $hid_send_email)
            {
                $field_display_name = "Send Email";
                $field_name = "email_send_email#" . $email->id;
                $field_value = $send_email;

                $this->insert_pfc_requests($pfc_no, $member_id, $field_display_name, $field_name, $field_value);
            }
        }

        if ($changes_count == 0 && $no_change == 1)
        {
            $field_display_name = "No Change";
            $field_name = "no_change";
            $field_value = $no_change;

            $this->insert_pfc_requests($pfc_no, $member_id, $field_display_name, $field_name, $field_value);
        }

        $result['status'] = TRUE;
        $result['message'] = "Request added successfully. Please click Final Submit button for confirmation of all changes.";

        echo json_encode($result);
    }

    public function save_member()
    {
        $pfc_no = $this->input->post('pfc_no');
        $member_id = $this->input->post('member_id');

        if (is_member_request_exists($pfc_no, $member_id))
        {
            $result['status'] = FALSE;
            $result['current_page'] = "darshika";
            $result['message'] = "Request already exists for this member.";

            echo json_encode($result);

            return;
        }

        $family_details = $this->front_model->get_family_member_details($pfc_no, $member_id);        

        $first_name = $this->input->post('txtFirstName');
        $middle_name = $this->input->post('txtMiddleName');
        $family_surname = $this->input->post('txtFamilySurname');
        $relation = $this->input->post('ddlRelationWithHead');
        $marital_status = $this->input->post('ddlMaritalStatus');
        $blood_group = $this->input->post('ddlBloodGroup');
        $degree = $this->input->post('ddlDegree');
        $study_detail = $this->input->post('txtStudyDetail');
        $birthdate = $this->input->post('txtDateOfBirth');
        $mobile_number = $this->input->post('txtMobileNumber');
        $mobile_send_sms = $this->input->post('ddlMobileSendSms');
        $mobile_whatsapp = $this->input->post('ddlMobileWhatsapp');
        $gender = $this->input->post('ddlGender');
        $present_activity = $this->input->post('txtPresentActivity');
        $fil_name = $this->input->post('txtFILName');
        $fil_vatani = $this->input->post('txtFILVatani');
        $active = $this->input->post('ddlActive');
        $no_change = $this->input->post('no_change');

        $hid_first_name = $family_details->first_name;
        $hid_middle_name = $family_details->middle_name;
        $hid_family_surname = $family_details->family_surname;
        $hid_relation = $family_details->relation;
        $hid_marital_status = $family_details->marital_status;
        $hid_blood_group = $family_details->blood_group;
        $hid_degree = $family_details->degree;
        $hid_study_detail = $family_details->study_detail;
        $hid_birthdate = $family_details->birthdate;
        $hid_mobile_number = $family_details->mobile_no;
        $hid_mobile_send_sms = $family_details->send_sms;
        $hid_mobile_whatsapp = $family_details->whatsapp;
        $hid_gender = $family_details->gender;
        $hid_present_activity = $family_details->present_activity;
        $hid_fil_name = $family_details->fil_name;
        $hid_fil_vatani = $family_details->fil_vatani;
        $hid_active = $family_details->is_exists;

        $changes_count = 0;

        if ($first_name != $hid_first_name)
            $changes_count++;

        if ($middle_name != $hid_middle_name)
            $changes_count++;

        if ($family_surname != $hid_family_surname)
            $changes_count++;

        if ($relation != $hid_relation)
            $changes_count++;

        if ($marital_status != $hid_marital_status)
            $changes_count++;

        if ($blood_group != $hid_blood_group)
            $changes_count++;

        if ($degree != $hid_degree)
            $changes_count++;

        if ($study_detail != $hid_study_detail)
            $changes_count++;

        if ($birthdate != $hid_birthdate)
            $changes_count++;

        if ($mobile_number != $hid_mobile_number)
            $changes_count++;

        if ($mobile_send_sms != $hid_mobile_send_sms)
            $changes_count++;

        if ($mobile_whatsapp != $hid_mobile_whatsapp)
            $changes_count++;

        if ($gender != $hid_gender)
            $changes_count++;

        if ($present_activity != $hid_present_activity)
            $changes_count++;

        if ($fil_name != $hid_fil_name)
            $changes_count++;

        if ($fil_vatani != $hid_fil_vatani)
            $changes_count++;

        if ($active != $hid_active)
            $changes_count++;

        if (!empty($_FILES['uploadFile']['name']))
            $changes_count++;

        if ($changes_count == 0 && $no_change == 0)
        {
            $result['status'] = FALSE;
            $result['message'] = "Please tick 'No Change' if there is no changes in any details.";

            echo json_encode($result);

            return;
        }

        if ($first_name != $hid_first_name)
        {
            $field_display_name = "First Name";
            $field_name = "first_name";
            $field_value = $first_name;

            $this->insert_pfc_requests($pfc_no, $member_id, $field_display_name, $field_name, $field_value);
        }

        if ($middle_name != $hid_middle_name)
        {
            $field_display_name = "Middle Name";
            $field_name = "middle_name";
            $field_value = $middle_name;

            $this->insert_pfc_requests($pfc_no, $member_id, $field_display_name, $field_name, $field_value);
        }

        if ($family_surname != $hid_family_surname)
        {
            $field_display_name = "Family Surname";
            $field_name = "family_surname";
            $field_value = $family_surname;

            $this->insert_pfc_requests($pfc_no, $member_id, $field_display_name, $field_name, $field_value);
        }

        if ($relation != $hid_relation)
        {
            $field_display_name = "Relation With Head";
            $field_name = "relation_with_head";
            $field_value = $relation;

            $this->insert_pfc_requests($pfc_no, $member_id, $field_display_name, $field_name, $field_value);
        }

        if ($marital_status != $hid_marital_status)
        {
            $field_display_name = "Marital Status";
            $field_name = "marital_status";
            $field_value = $marital_status;

            $this->insert_pfc_requests($pfc_no, $member_id, $field_display_name, $field_name, $field_value);
        }

        if ($blood_group != $hid_blood_group)
        {
            $field_display_name = "Blood Group";
            $field_name = "blood_group";
            $field_value = $blood_group;

            $this->insert_pfc_requests($pfc_no, $member_id, $field_display_name, $field_name, $field_value);
        }

        if ($degree != $hid_degree)
        {
            $field_display_name = "Degree";
            $field_name = "degree";
            $field_value = $degree;

            $this->insert_pfc_requests($pfc_no, $member_id, $field_display_name, $field_name, $field_value);
        }

        if ($study_detail != $hid_study_detail)
        {
            $field_display_name = "Study Detail";
            $field_name = "study_detail";
            $field_value = $study_detail;

            $this->insert_pfc_requests($pfc_no, $member_id, $field_display_name, $field_name, $field_value);
        }

        if ($birthdate != $hid_birthdate)
        {
            $field_display_name = "Birthdate";
            $field_name = "birthdate";
            $field_value = $birthdate;

            $this->insert_pfc_requests($pfc_no, $member_id, $field_display_name, $field_name, $field_value);
        }

        if ($mobile_number != $hid_mobile_number)
        {
            $field_display_name = "Mobile Number";
            $field_name = "mobile_no";
            $field_value = $mobile_number;

            $this->insert_pfc_requests($pfc_no, $member_id, $field_display_name, $field_name, $field_value);
        }

        if ($mobile_send_sms != $hid_mobile_send_sms)
        {
            $field_display_name = "Send SMS";
            $field_name = "send_sms";
            $field_value = $mobile_send_sms;

            $this->insert_pfc_requests($pfc_no, $member_id, $field_display_name, $field_name, $field_value);
        }

        if ($mobile_whatsapp != $hid_mobile_whatsapp)
        {
            $field_display_name = "Whatsapp";
            $field_name = "whatsapp";
            $field_value = $mobile_whatsapp;

            $this->insert_pfc_requests($pfc_no, $member_id, $field_display_name, $field_name, $field_value);
        }

        if ($gender != $hid_gender)
        {
            $field_display_name = "Gender";
            $field_name = "gender";
            $field_value = $gender;

            $this->insert_pfc_requests($pfc_no, $member_id, $field_display_name, $field_name, $field_value);
        }

        if ($present_activity != $hid_present_activity)
        {
            $field_display_name = "Present Activity";
            $field_name = "present_activity";
            $field_value = $present_activity;

            $this->insert_pfc_requests($pfc_no, $member_id, $field_display_name, $field_name, $field_value);
        }

        if ($fil_name != $hid_fil_name)
        {
            $field_display_name = "Father In Law Name";
            $field_name = "fil_name";
            $field_value = $fil_name;

            $this->insert_pfc_requests($pfc_no, $member_id, $field_display_name, $field_name, $field_value);
        }

        if ($fil_vatani != $hid_fil_vatani)
        {
            $field_display_name = "Father In Law Vatani";
            $field_name = "fil_vatani";
            $field_value = $fil_vatani;

            $this->insert_pfc_requests($pfc_no, $member_id, $field_display_name, $field_name, $field_value);
        }

        if ($active != $hid_active)
        {
            $field_display_name = "Active";
            $field_name = "is_exists";
            $field_value = $active;

            $this->insert_pfc_requests($pfc_no, $member_id, $field_display_name, $field_name, $field_value);
        }

        if (!empty($_FILES['uploadFile']['name']))
        {
            $file_status = upload_image($_FILES['uploadFile'], USER_FILES_PATH . "tmp/");
            $file_name = $file_status['image'];

            $field_display_name = "Photo";
            $field_name = "file_name";
            $field_value = $file_name;

            $this->insert_pfc_requests($pfc_no, $member_id, $field_display_name, $field_name, $field_value);
        }

        if ($changes_count == 0 && $no_change == 1)
        {
            $field_display_name = "No Change";
            $field_name = "no_change";
            $field_value = $no_change;

            $this->insert_pfc_requests($pfc_no, $member_id, $field_display_name, $field_name, $field_value);
        }

        $result['enc_pfc_no'] = encrypt_string($pfc_no);
        $result['status'] = TRUE;
        $result['message'] = "Request added successfully. Please click Final Submit button for confirmation of all changes.";

        echo json_encode($result);
    }

    public function add_landline()
    {
        $pfc_no = $this->input->post('pfc_no');

        if (is_request_exists_for_pfc($pfc_no))
        {
            $result['status'] = FALSE;
            $result['current_page'] = "darshika";
            $result['message'] = "Request already exists for the PFC No " . $pfc_no;

            echo json_encode($result);

            return;
        }

        $landline_name = $this->input->post('landline_name');
        $landline_no = $this->input->post('landline_no');

        $params['pfc_no'] = $pfc_no;
        $params['landline_name'] = $landline_name;
        $params['landline_no'] = $landline_no;
        $params['created_date'] = date('Y-m-d H:i:s');

        $table_name = "master_pfc_landline_no_tmp";
        $this->common_model->insert_data($table_name, $params);

        $result['status'] = TRUE;
        $result['message'] = "Request added successfully. Please click Final Submit button for confirmation of all changes.";

        echo json_encode($result);
    }

    public function add_mobile()
    {
        $pfc_no = $this->input->post('pfc_no');

        if (is_request_exists_for_pfc($pfc_no))
        {
            $result['status'] = FALSE;
            $result['current_page'] = "darshika";
            $result['message'] = "Request already exists for the PFC No " . $pfc_no;

            echo json_encode($result);

            return;
        }

        $mobile_name = $this->input->post('mobile_name');
        $mobile_no = $this->input->post('mobile_no');
        $mobile_send_sms = $this->input->post('mobile_send_sms');
        $mobile_whatsapp = $this->input->post('mobile_whatsapp');

        $params['pfc_no'] = $pfc_no;
        $params['mobile_name'] = $mobile_name;
        $params['mobile_no'] = $mobile_no;
        $params['send_sms'] = $mobile_send_sms;
        $params['whatsapp'] = $mobile_whatsapp;
        $params['created_date'] = date('Y-m-d H:i:s');

        $table_name = "master_pfc_mobile_no_tmp";
        $this->common_model->insert_data($table_name, $params);

        $result['status'] = TRUE;
        $result['message'] = "Request added successfully. Please click Final Submit button for confirmation of all changes.";

        echo json_encode($result);
    }

    public function add_email()
    {
        $pfc_no = $this->input->post('pfc_no');

        if (is_request_exists_for_pfc($pfc_no))
        {
            $result['status'] = FALSE;
            $result['current_page'] = "darshika";
            $result['message'] = "Request already exists for the PFC No " . $pfc_no;

            echo json_encode($result);

            return;
        }

        $email_name = $this->input->post('email_name');
        $email_address = $this->input->post('email_address');
        $send_email = $this->input->post('send_email');

        $params['pfc_no'] = $pfc_no;
        $params['email_name'] = $email_name;
        $params['email_address'] = $email_address;
        $params['send_email'] = $send_email;
        $params['created_date'] = date('Y-m-d H:i:s');

        $table_name = "master_pfc_emails_tmp";
        $this->common_model->insert_data($table_name, $params);

        $result['status'] = TRUE;
        $result['message'] = "Request added successfully. Please click Final Submit button for confirmation of all changes.";

        echo json_encode($result);
    }

    public function delete_request()
    {
        $pfc_no = $this->input->post('pfc_no');

        if (is_request_exists_for_pfc($pfc_no))
        {
            $result['status'] = FALSE;
            $result['current_page'] = "darshika";
            $result['message'] = "Request already exists for the PFC No " . $pfc_no;

            echo json_encode($result);

            return;
        }

        $id = $this->input->post('id');
        $member_id = $this->input->post('member_id');
        $field_display_name = $this->input->post('field_display_name');
        $field_name = $this->input->post('field_name') . "#" . $id;

        $request_type = 1;        
        $field_value = $id;

        $this->insert_pfc_requests($pfc_no, $member_id, $field_display_name, $field_name, $field_value, $request_type);

        $result['status'] = TRUE;
        $result['message'] = "Request added successfully. Please click Final Submit button for confirmation of all changes.";

        echo json_encode($result);
    }

    public function insert_pfc_requests($pfc_no, $member_id, $field_display_name, $field_name, $field_value, $request_type = 0)
    {
        $params['pfc_no'] = $pfc_no;
        $params['member_id'] = $member_id;
        $params['field_display_name'] = $field_display_name;
        $params['field_name'] = $field_name;
        $params['field_value'] = $field_value;
        $params['request_type'] = $request_type;
        $params['created_date'] = date('Y-m-d H:i:s');

        $table_name = "tbl_pfc_requests";
        return $this->common_model->insert_data($table_name, $params);
    }

    public function final_submit()
    {
        $total_requests = 0;

        $pfc_no = $this->input->post('pfc_no');
        $total_requests += is_request_exists($pfc_no);

        $family_members = $this->front_model->get_family_members($pfc_no);
        foreach ($family_members as $family_member) 
        {
            $total_requests += is_member_request_exists($pfc_no, $family_member->id);
        }

        if ($total_requests < (count($family_members) + 1))
        {
            $result['status'] = FALSE;
            $result['message'] = "Please tick 'No Change' for each family member and Head if there is no change in data.";

            echo json_encode($result);

            return;
        }

        if (is_request_exists($pfc_no))
        {
            $this->front_model->final_submit($pfc_no);

            $result['status'] = TRUE;
            $result['message'] = "All requests have been added successfully.";

            send_sms_new_request("unity_tasks", $pfc_no, "Family Modification", "", "", "");
        }
        else
        {
            $result['status'] = FALSE;
            $result['message'] = "There are no requests to confirm.";
        }

        echo json_encode($result);
    }

    public function send_otp()
    {
        $mobile_no = $this->input->post('mobile_no');
        if ($mobile_no != "")
        {
            $otp = rand(111111, 999999);
            $_SESSION[$mobile_no . '_OTP'] = $otp;

            if ($mobile_no != "")
            {
                $result = send_sms_otp($mobile_no, $otp);
            }
            
            $data['status'] = true;
            $data['mobile_no'] = $mobile_no;
            $data['message'] = "OTP Sent on your Mobile No.";// . $otp;
        }
        else
        {
            $data['status'] = false;
            $data['message'] = "Opps. Something went wrong. Mobile No. does not Exists.";
        }

        echo json_encode($data);
    }

    public function verify_otp()
    {
        $mobile_no = $this->input->post('mobile_no');
        $otp = $this->input->post('otp');

        if ($otp != '' && $otp == $this->session->userdata[$mobile_no . '_OTP'])
        {
            $data['status'] = true;
            $data['message'] = "Logged in successfully";
        }
        else
        {
            $data['status'] = false;
            $data['message'] = "Incorrect OTP!";
        }

        echo json_encode($data);
    }
}
