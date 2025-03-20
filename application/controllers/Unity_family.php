<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Unity_Family extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $data['module'] = 'unity_family/index';
        $data['current_page'] = "unity_family";
        $data['module_title'] = "Family Management";
        $data['page_title'] = CLIENT_NAME . " - Family management";
        $this->load->view('index', $data);
    }

    public function birth_death_book()
    {
        $data['module'] = 'unity/birth_death_book';
        $data['current_page'] = "birth_death_book";
        $data['module_title'] = "Birth / Death Book";
        $data['page_title'] = CLIENT_NAME . " - Birth / Death Book";
        $this->load->view('index', $data);
    }

    public function lists_birth_death_book()
    {
        $type = $this->input->post('type');
        $for_date = $this->input->post('for_date');

        $data = $this->landmark_model->get_birth_death_data($type, $for_date);
        foreach ($data as $detail)
        {
            $detail->age = get_age($detail->actual_birthdate);
        }

        $result['status'] = TRUE;
        $result['current_page'] = "birth_death_book";
        $result['data'] = $data;

        echo json_encode($result);
    }

    public function darshika_close_date()
    {
        $data['module'] = 'unity/index';
        $data['current_page'] = "darshika_close_date";
        $data['module_title'] = "Darshika Close Date";
        $data['page_title'] = CLIENT_NAME . " - Darshika Close Date";
        $this->load->view('index', $data);
    }

    public function lists_darshika_close_date()
    {
        $data = $this->landmark_model->get_darshika_close_date();

        $result['status'] = TRUE;
        $result['current_page'] = "darshika_close_date";
        $result['data'] = $data;

        echo json_encode($result);
    }

    public function add_darshika_close_date()
    {
        $close_date = $this->input->post('close_date');
        $remarks = $this->input->post('remarks');

        $table_name = "tbl_darshika_close_date";

        $params = array();
        $params['close_date'] = convert_date_ymd($close_date);
        $params['remarks'] = $remarks;
        $params['created_date'] = date('Y-m-d H:i:s');
        $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];

        $id = $this->common_model->insert_data($table_name, $params);

        $result['status'] = TRUE;
        $result['current_page'] = "darshika_close_date";
        $result['message'] = "Close Date added successfully.";

        echo json_encode($result);
    }

    public function delete_darshika_close_date()
    {
        $id = $this->input->post('id');

        $table_name = "tbl_darshika_close_date";
        $where = array('id' => $id);

        $id = $this->common_model->delete_records($table_name, $where);

        $result['status'] = TRUE;
        $result['current_page'] = "darshika_close_date";
        $result['message'] = "Close Date deleted successfully.";

        echo json_encode($result);
    }

    public function families()
    {
        $data['module'] = 'unity_family/list_family';
        $data['vatanis'] = get_all_vatani();
        $data['sampradays'] = get_all_sampraday();
        $data['gachchhs'] = get_all_gachchh();
        $data['countries'] = get_all_countries();
        $data['cities'] = get_all_cities();
        $data['pfc_nos'] = get_all_pfc();
        $data['current_page'] = "unity_family";
        $data['module_title'] = "Family Details";
        $data['page_title'] = CLIENT_NAME . " - Family Details";

        $this->load->view('index', $data);
    }

    public function get_family_count()
    {
        $vatani = $this->input->post('vatani');
        $sampraday = $this->input->post('sampraday');
        $gachchh = $this->input->post('gachchh');
        $country = $this->input->post('country');
        $cities = $this->input->post('cities');

        $data = $this->landmark_model->pfc_details($vatani, $sampraday, $gachchh, $country, $cities, 1);

        $result['status'] = TRUE;
        $result['current_page'] = "unity_family";
        $result['count'] = count($data);

        echo json_encode($result);
    }

    public function lists_family()
    {
        $vatani = $this->input->post('vatani');
        $sampraday = $this->input->post('sampraday');
        $gachchh = $this->input->post('gachchh');
        $country = $this->input->post('country');
        $cities = $this->input->post('cities');

        $data = $this->landmark_model->pfc_details($vatani, $sampraday, $gachchh, $country, $cities, 1);

        $result['status'] = TRUE;
        $result['current_page'] = "unity_family";
        $result['data'] = $data;

        echo json_encode($result);
    }

    public function get_cities()
    {
        $country = $this->input->post('country');

        $data = get_country_cities($country);

        $result['status'] = TRUE;
        $result['current_page'] = "unity_family";
        $result['data'] = $data;

        echo json_encode($result);
    }

    public function add_family()
    {
        $data['module'] = 'unity_family/add_family';
        $data['current_page'] = "unity_family";
        $data['module_title'] = "Add Family";
        $data['page_title'] = CLIENT_NAME . " - Family Details";
        $data['vatanis'] = get_all_vatani();
        $data['sampradays'] = get_all_sampraday();
        $data['gachchhs'] = get_all_gachchh();
        $data['relations'] = get_all_relations();
        $data['family_surnames'] = get_all_family_surnames();
        $data['marital_status'] = ['Unmarried', 'Married', 'Separate', 'Divorce', 'Widower', 'Widow'];
        $data['blood_groups'] = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-', "Don't Know"];
        $data['degrees'] = ['Post Graduate', 'Graduate', 'HSC (12th Std)', 'SSC (10th Std)', 'Below SSC', 'Yet to Begin', 'IlLiterate'];
        $data['genders'] = [['M','Male'], ['F','Female']];

        $this->load->view('index', $data);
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

        $data['module'] = 'unity_family/view_family';
        $data['current_page'] = "unity_family";
        $data['module_title'] = "Family Details";
        $data['page_title'] = CLIENT_NAME . " - View Family Details";
        $data['pfc_details'] = $pfc_details;
        $data['family_members'] = $family_members;
        $data['pfc_no'] = $pfc_no;

        $this->load->view('index', $data);
    }

    public function edit_family($pfc_no)
    {
        if (is_request_exists_for_pfc($pfc_no))
        {
            redirect(SITE_URL . "unity_family/families");
        }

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

        $data['module'] = 'unity_family/edit_family';
        $data['current_page'] = "unity_family";
        $data['module_title'] = "Family Details";
        $data['page_title'] = CLIENT_NAME . " - Edit Family Details";
        $data['pfc_details'] = $pfc_details;
        $data['family_members'] = $family_members;
        $data['pfc_no'] = $pfc_no;
        $data['family_surnames'] = get_all_family_surnames();
        $data['vatanis'] = get_all_vatani();
        $data['sampradays'] = get_all_sampraday();
        $data['gachchhs'] = get_all_gachchh();

        $this->load->view('index', $data);
    }

    public function delete_family()
    {
        $pfc_no = $this->input->post('pfc_no');

        $params = array();
        $params['is_exists'] = 0;
        $params['is_deleted'] = 1;
        $params['updated_date'] = date('Y-m-d H:i:s');
        $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

        $where = array('pfc_no' => $pfc_no);

        $table_name = "master_pfc_details";
        $this->common_model->update_records($table_name, $params, $where);

        $params = array();
        $params['is_exists'] = 0;
        $params['is_deleted'] = 1;
        $params['updated_date'] = date('Y-m-d H:i:s');
        $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

        $where = array('pfc_no' => $pfc_no);

        $table_name = "master_family_details";
        $this->common_model->update_records($table_name, $params, $where);

        $params = array();
        $params['is_deleted'] = 1;
        $params['updated_date'] = date('Y-m-d H:i:s');
        $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

        $where = array('pfc_no' => $pfc_no);

        $table_name = "master_pfc_landline_no";
        $this->common_model->update_records($table_name, $params, $where);

        $params = array();
        $params['is_deleted'] = 1;
        $params['updated_date'] = date('Y-m-d H:i:s');
        $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

        $where = array('pfc_no' => $pfc_no);

        $table_name = "master_pfc_mobile_no";
        $this->common_model->update_records($table_name, $params, $where);

        $params = array();
        $params['is_deleted'] = 1;
        $params['updated_date'] = date('Y-m-d H:i:s');
        $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

        $where = array('pfc_no' => $pfc_no);

        $table_name = "master_pfc_emails";
        $this->common_model->update_records($table_name, $params, $where);

        $result['status'] = TRUE;
        $result['current_page'] = "unity_family";
        $result['message'] = "Family deleted successfully.";

        echo json_encode($result);
    }

    public function edit_member($pfc_no, $member_id)
    {
        if (is_member_request_exists($pfc_no, $member_id))
        {
            redirect(SITE_URL . "unity_family/edit_family/" . $pfc_no);
        }

        $family_details = $this->landmark_model->get_family_member_details($pfc_no, $member_id);        
        if ($family_details->file_name != NULL || $family_details->file_name != "")
        {
            $family_details->file_name = USER_FILES_URL . $family_details->file_name;
        }

        $data['module'] = 'unity_family/edit_member';
        $data['current_page'] = "unity_family";
        $data['module_title'] = "Member Details";
        $data['page_title'] = CLIENT_NAME . " - Edit Member Details";
        $data['family_details'] = $family_details;
        $data['pfc_no'] = $pfc_no;
        $data['total_members'] = $this->landmark_model->get_existing_family_members_count($pfc_no);
        $data['relations'] = get_all_relations();
        $data['family_surnames'] = get_all_family_surnames();
        $data['marital_status'] = ['Unmarried', 'Married', 'Separate', 'Divorce', 'Widower', 'Widow'];
        $data['blood_groups'] = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-', "Don't Know"];
        $data['degrees'] = ['Post Graduate', 'Graduate', 'HSC (12th Std)', 'SSC (10th Std)', 'Below SSC', 'Yet to Begin', 'IlLiterate'];
        $data['genders'] = [['M','Male'], ['F','Female']];

        $this->load->view('index', $data);
    }

    public function add_deathdate()
    {
        $pfc_no = $this->input->post('pfc_no');
        $member_id = $this->input->post('id');
        $deathdate = $this->input->post('txtDeathDate');

        $field_display_name = "Death Date";
        $field_name = "death_date";
        $field_value = $deathdate;

        $this->insert_pfc_requests($pfc_no, $member_id, $field_display_name, $field_name, $field_value);

        $result['status'] = TRUE;
        $result['current_page'] = "unity_family";
        $result['message'] = "Request added successfully. Please click Final Submit button for confirmation of all changes.";

        echo json_encode($result);
    }

    public function add_new_head($pfc_no, $member_id, $deathdate)
    {
        $pfc_details = $this->landmark_model->get_pfc_details($pfc_no);        
        $pfc_details->landline_numbers = $this->landmark_model->get_landline_numbers($pfc_no);
        $pfc_details->mobile_numbers = $this->landmark_model->get_mobile_numbers($pfc_no);
        $pfc_details->emails = $this->landmark_model->get_emails($pfc_no);
        
        $cnt = 0;
        $members = array();

        $family_members = $this->landmark_model->get_family_members($pfc_no);      
        foreach ($family_members as $family_member)
        {
            if (strtolower($family_member->relation) == 'self')
                continue;

            if ($family_member->file_name != NULL || $family_member->file_name != "")
            {
                $family_member->file_name = USER_FILES_URL . $family_member->file_name;
            }

            $members[$cnt] = $family_member;
            $cnt++;
        }
        $members = $this->update_display_order($members, 0);

        $data['module'] = 'unity_family/add_new_head';
        $data['current_page'] = "unity_family";
        $data['module_title'] = "Add New Head";
        $data['page_title'] = CLIENT_NAME . " - Add New Head";
        $data['pfc_details'] = $pfc_details;
        $data['family_members'] = $members;
        $data['pfc_no'] = $pfc_no;
        $data['member_id'] = $member_id;
        $data['deathdate'] = str_replace("-", "/", $deathdate);
        $data['relations'] = get_all_relations();
        $data['family_surnames'] = get_all_family_surnames();
        $data['vatanis'] = get_all_vatani();
        $data['sampradays'] = get_all_sampraday();
        $data['gachchhs'] = get_all_gachchh();
        $data['marital_status'] = ['Unmarried', 'Married', 'Separate', 'Divorce', 'Widower', 'Widow'];

        $this->load->view('index', $data);
    }

    public function save_new_head()
    {
        $pfc_no = $this->input->post('pfc_no');
        $member_id = $this->input->post('member_id');
        $deathdate = $this->input->post('deathdate');

        $field_display_name = "Death Date";
        $field_name = "death_date";
        $field_value = $deathdate;

        $request_id = $this->insert_pfc_requests($pfc_no, $member_id, $field_display_name, $field_name, $field_value);

        $pfc_id = $this->insert_pfc_details_tmp($request_id, $pfc_no, 1);

        $landline_data = $this->convert_to_array($this->input->post('landline_data'));
        $this->insert_pfc_landline_no_tmp($pfc_id, $landline_data);

        $mobile_data = $this->convert_to_array($this->input->post('mobile_data'));
        $this->insert_pfc_mobile_no_tmp($pfc_id, $mobile_data);

        $email_data = $this->convert_to_array($this->input->post('email_data'));
        $this->insert_pfc_emails_tmp($pfc_id, $email_data);

        $member_ids = explode(",", $this->input->post('member_ids'));

        foreach ($member_ids as $member_id)
        {
            $relation = $this->input->post('ddlRelationWithHead' . $member_id);

            $display_order = $this->input->post('ddlOrder' . $member_id);
            $display_order = (int) $display_order + 1;

            $marital_status = $this->input->post('ddlMaritalStatus' . $member_id);

            $this->insert_family_details_ms($pfc_id, $member_id, $pfc_no, $relation, $display_order, $marital_status);
        }

        $params = array();
        $params['is_confirm'] = 1;
        $params['updated_date'] = date('Y-m-d H:i:s');
        $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

        $where = array('pfc_no' => $pfc_no, 'status' => 0);
        
        $table_name = "tbl_pfc_requests";
        $this->common_model->update_records($table_name, $params, $where);

        $result['status'] = TRUE;
        $result['current_page'] = "unity_family";
        $result['message'] = "Request added successfully. ";

        echo json_encode($result);
    }

    public function save_member()
    {
        $pfc_no = $this->input->post('pfc_no');
        $member_id = $this->input->post('member_id');

        if (is_member_request_exists($pfc_no, $member_id))
        {
            $result['status'] = FALSE;
            $result['current_page'] = "unity_family";
            $result['message'] = "Request already exists for this member.";

            echo json_encode($result);

            return;
        }

        $family_details = $this->landmark_model->get_family_member_details($pfc_no, $member_id);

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

        $result['status'] = TRUE;
        $result['current_page'] = "unity_family";
        $result['message'] = "Request added successfully. Please click Final Submit button for confirmation of all changes.";

        echo json_encode($result);
    }

    public function save_family()
    {
        $pfc_no = $this->input->post('pfc_no');

        if (is_request_exists_for_pfc($pfc_no))
        {
            $result['status'] = FALSE;
            $result['current_page'] = "unity_family";
            $result['message'] = "Request already exists for the PFC No " . $pfc_no;

            echo json_encode($result);

            return;
        }

        $pfc_details = $this->landmark_model->get_pfc_details($pfc_no);        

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

        $landline_numbers = $this->landmark_model->get_landline_numbers($pfc_no);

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

        $mobile_numbers = $this->landmark_model->get_mobile_numbers($pfc_no);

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
                $field_display_name = "Mobile SMS";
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

        $emails = $this->landmark_model->get_emails($pfc_no);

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

            if ($email_address != $hid_email_address)
            {
                $field_display_name = "Send Email";
                $field_name = "email_send_email#" . $email->id;
                $field_value = $send_email;

                $this->insert_pfc_requests($pfc_no, $member_id, $field_display_name, $field_name, $field_value);
            }
        }

        $result['status'] = TRUE;
        $result['current_page'] = "unity_family";
        $result['message'] = "Request added successfully. Please click Final Submit button for confirmation of all changes.";

        echo json_encode($result);
    }

    public function groups()
    {
        $data['module'] = 'unity_family/groups';
        $data['current_page'] = "manage_groups";
        $data['module_title'] = "Groups";
        $data['page_title'] = CLIENT_NAME . " - Groups";

        $this->load->view('index', $data);
    }

    public function lists_groups()
    {
        $data = $this->landmark_model->get_groups();        

        $result['status'] = TRUE;
        $result['current_page'] = "unity_family";
        $result['data'] = $data;

        echo json_encode($result);
    }

    public function edit_group()
    {
        $data['data'] = $this->landmark_model->get_group($this->input->post('id'));
        $data['current_page'] = "unity_family";
        echo json_encode($data);
    }

    public function manage_group()
    {
        $id = $this->input->post('id');

        $group_name = $this->input->post('group_name');
        $group_details = $this->input->post('group_details');
        $vatani = $this->input->post('vatani');
        $sampraday = $this->input->post('sampraday');
        $gachchh = $this->input->post('gachchh');
        $city = $this->input->post('city');
        $country = $this->input->post('country');

        $table_name = "master_groups";

        $params = array();
        $params['group_name'] = $group_name;
        $params['group_details'] = $group_details;
        $params['vatani'] = $vatani;
        $params['sampraday'] = $sampraday;
        $params['gachchh'] = $gachchh;
        $params['city'] = $city;
        $params['country'] = $country;

        if (empty($id))
        {
            $params['created_date'] = date('Y-m-d H:i:s');
            $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];

            $id = $this->common_model->insert_data($table_name, $params);

            $result['status'] = TRUE;
            $result['current_page'] = "unity_family";
            $result['message'] = "Group added successfully.";
        }
        else
        {
            $params['updated_date'] = date('Y-m-d H:i:s');
            $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

            $where = array('id' => $id);
            
            $id = $this->common_model->update_records($table_name, $params, $where);
            
            $result['status'] = TRUE;
            $result['current_page'] = "unity_family";
            $result['message'] = "Group edited successfully.";
        }

        echo json_encode($result);
    }

    public function delete_group()
    {
        $id = $this->input->post('id');

        $table_name = "master_groups";
        $where = array('id' => $id);

        $id = $this->common_model->delete_records($table_name, $where);

        $result['status'] = TRUE;
        $result['current_page'] = "unity_family";
        $result['message'] = "Group deleted successfully.";

        echo json_encode($result);
    }

    public function relations()
    {
        $data['module'] = 'unity_family/relations';
        $data['current_page'] = "manage_relations";
        $data['module_title'] = "Relations";
        $data['page_title'] = CLIENT_NAME . " - Relations";

        $this->load->view('index', $data);
    }

    public function lists_relations()
    {
        $data = $this->landmark_model->get_relations();        

        $result['status'] = TRUE;
        $result['current_page'] = "unity_family";
        $result['data'] = $data;

        echo json_encode($result);
    }

    public function manage_relation()
    {
        $relation_id = $this->input->post('relation_id');
        $relation_name = $this->input->post('relation_name');
        
        $type = $this->input->post('type');

        $table_name = "master_relations";

        $params = array();
        $params['name'] = $relation_name;

        $data = $this->landmark_model->get_relation($relation_name);
        if ($relation_id == '' && $data->name != '')
        {
            $result['status'] = FALSE;
            $result['current_page'] = "unity_family";
            $result['message'] = "Relation already exists.";
        }        
        else
        {
            if ($relation_id != '' && $type == 'Update')
            {
                $params['updated_date'] = date('Y-m-d H:i:s');
                $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

                $where = array('id' => $relation_id);
                
                $id = $this->common_model->update_records($table_name, $params, $where);
                
                $result['status'] = TRUE;
                $result['current_page'] = "unity_family";
                $result['message'] = "Relation updated successfully.";
            }
            else
            {
                $params['created_date'] = date('Y-m-d H:i:s');
                $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];

                $id = $this->common_model->insert_data($table_name, $params);

                $result['status'] = TRUE;
                $result['current_page'] = "unity_family";
                $result['message'] = "Relation added successfully.";
            }
        }

        echo json_encode($result);
    }

    public function delete_relation()
    {
        $id = $this->input->post('id');

        $table_name = "master_relations";
        $where = array('id' => $id);

        $id = $this->common_model->delete_records($table_name, $where);

        $result['status'] = TRUE;
        $result['current_page'] = "unity_family";
        $result['message'] = "Relation deleted successfully.";

        echo json_encode($result);
    }

    public function family_surnames()
    {
        $data['module'] = 'unity_family/family_surname';
        $data['current_page'] = "manage_family_surnames";
        $data['module_title'] = "Family Surnames";
        $data['page_title'] = CLIENT_NAME . " - Family Surnames";

        $this->load->view('index', $data);
    }

    public function lists_family_surnames()
    {
        $data = $this->landmark_model->get_family_surnames();        

        $result['status'] = TRUE;
        $result['data'] = $data;

        echo json_encode($result);
    }

    public function manage_family_surname()
    {
        $fs_id = $this->input->post('fs_id');
        $fs_name = $this->input->post('fs_name');
        
        $type = $this->input->post('type');

        $table_name = "master_family_surnames";

        $params = array();
        $params['name'] = $fs_name;

        $data = $this->landmark_model->get_family_surname($fs_name);
        if ($fs_id == '' && $data->name != '')
        {
            $result['status'] = FALSE;
            $result['message'] = "Family Surname already exists.";
        }        
        else
        {
            if ($fs_id != '' && $type == 'Update')
            {
                $params['updated_date'] = date('Y-m-d H:i:s');
                $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

                $where = array('id' => $fs_id);
                
                $id = $this->common_model->update_records($table_name, $params, $where);
                
                $result['status'] = TRUE;
                $result['message'] = "Family Surname updated successfully.";
            }
            else
            {
                $params['created_date'] = date('Y-m-d H:i:s');
                $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];

                $id = $this->common_model->insert_data($table_name, $params);

                $result['status'] = TRUE;
                $result['message'] = "Family Surname added successfully.";
            }
        }

        echo json_encode($result);
    }

    public function delete_family_surname()
    {
        $id = $this->input->post('id');

        $table_name = "master_family_surnames";
        $where = array('id' => $id);

        $id = $this->common_model->delete_records($table_name, $where);

        $result['status'] = TRUE;
        $result['message'] = "Family Surname deleted successfully.";

        echo json_encode($result);
    }

    public function delete_request()
    {
        $pfc_no = $this->input->post('pfc_no');

        if (is_request_exists_for_pfc($pfc_no))
        {
            $result['status'] = FALSE;
            $result['current_page'] = "unity_family";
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
        $result['current_page'] = "unity_family";
        $result['message'] = "Request added successfully. Please click Final Submit button for confirmation of all changes.";

        echo json_encode($result);
    }

    public function add_landline()
    {
        $pfc_no = $this->input->post('pfc_no');

        if (is_request_exists_for_pfc($pfc_no))
        {
            $result['status'] = FALSE;
            $result['current_page'] = "unity_family";
            $result['message'] = "Request already exists for the PFC No " . $pfc_no;

            echo json_encode($result);

            return;
        }

        $landline_name = $this->input->post('landline_name');
        $landline_no = $this->input->post('landline_no');

        $params = array();
        $params['pfc_no'] = $pfc_no;
        $params['landline_name'] = $landline_name;
        $params['landline_no'] = $landline_no;
        $params['created_date'] = date('Y-m-d H:i:s');
        $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];

        $table_name = "master_pfc_landline_no_tmp";
        $this->common_model->insert_data($table_name, $params);

        $result['status'] = TRUE;
        $result['current_page'] = "unity_family";
        $result['message'] = "Request added successfully. Please click Final Submit button for confirmation of all changes.";

        echo json_encode($result);
    }

    public function add_mobile()
    {
        $pfc_no = $this->input->post('pfc_no');

        if (is_request_exists_for_pfc($pfc_no))
        {
            $result['status'] = FALSE;
            $result['current_page'] = "unity_family";
            $result['message'] = "Request already exists for the PFC No " . $pfc_no;

            echo json_encode($result);

            return;
        }

        $mobile_name = $this->input->post('mobile_name');
        $mobile_no = $this->input->post('mobile_no');
        $mobile_send_sms = $this->input->post('mobile_send_sms');
        $mobile_whatsapp = $this->input->post('mobile_whatsapp');

        $params = array();
        $params['pfc_no'] = $pfc_no;
        $params['mobile_name'] = $mobile_name;
        $params['mobile_no'] = $mobile_no;
        $params['send_sms'] = $mobile_send_sms;
        $params['whatsapp'] = $mobile_whatsapp;
        $params['created_date'] = date('Y-m-d H:i:s');
        $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];

        $table_name = "master_pfc_mobile_no_tmp";
        $this->common_model->insert_data($table_name, $params);

        $result['status'] = TRUE;
        $result['current_page'] = "unity_family";
        $result['message'] = "Request added successfully. Please click Final Submit button for confirmation of all changes.";

        echo json_encode($result);
    }

    public function add_email()
    {
        $pfc_no = $this->input->post('pfc_no');

        if (is_request_exists_for_pfc($pfc_no))
        {
            $result['status'] = FALSE;
            $result['current_page'] = "unity_family";
            $result['message'] = "Request already exists for the PFC No " . $pfc_no;

            echo json_encode($result);

            return;
        }

        $email_name = $this->input->post('email_name');
        $email_address = $this->input->post('email_address');
        $send_email = $this->input->post('send_email');

        $params = array();
        $params['pfc_no'] = $pfc_no;
        $params['email_name'] = $email_name;
        $params['email_address'] = $email_address;
        $params['send_email'] = $send_email;
        $params['created_date'] = date('Y-m-d H:i:s');
        $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];

        $table_name = "master_pfc_emails_tmp";
        $this->common_model->insert_data($table_name, $params);

        $result['status'] = TRUE;
        $result['current_page'] = "unity_family";
        $result['message'] = "Request added successfully. Please click Final Submit button for confirmation of all changes.";

        echo json_encode($result);
    }

    public function add_member($pfc_no)
    {
        $data['module'] = 'unity_family/add_member';
        $data['current_page'] = "unity_family";
        $data['module_title'] = "Add Family Member";
        $data['page_title'] = CLIENT_NAME . " - Add Member Details";
        $data['pfc_no'] = $pfc_no;
        $data['member_orders'] = get_member_orders($pfc_no);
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
        $pfc_no = $this->input->post('pfc_no');

        if (is_request_exists_for_pfc($pfc_no))
        {
            $result['status'] = FALSE;
            $result['current_page'] = "unity_family";
            $result['message'] = "Request already exists for the PFC No " . $pfc_no;

            echo json_encode($result);

            return;
        }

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
        $params['pfc_no'] = $pfc_no;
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
        $result['current_page'] = "unity_family";
        $result['message'] = "Request added successfully. Please click Final Submit button for confirmation of all changes.";

        echo json_encode($result);
    }

    public function save_new_family()
    {
        $pfc_id = $this->insert_pfc_details_tmp(NULL, '', 0);

        $landline_data = $this->convert_to_array($this->input->post('landline_data'));
        $this->insert_pfc_landline_no_tmp($pfc_id, $landline_data);

        $mobile_data = $this->convert_to_array($this->input->post('mobile_data'));
        $this->insert_pfc_mobile_no_tmp($pfc_id, $mobile_data);

        $email_data = $this->convert_to_array($this->input->post('email_data'));
        $this->insert_pfc_emails_tmp($pfc_id, $email_data);

        $member_data = $this->convert_to_array($this->input->post('member_data'));

        $count = 0;
        foreach ($member_data as $member)
        {
            $file_status = upload_image($_FILES['file' . ($count + 1)], USER_FILES_PATH . "tmp/");
            $file_name = $file_status['image'];

            $params = array();
            $params['pfc_no'] = $pfc_id;
            $params['first_name'] = $member[0];
            $params['middle_name'] = $member[1];
            $params['family_surname'] = $member[2];
            $params['relation_with_head'] = $member[3];
            $params['marital_status'] = $member[4];
            $params['blood_group'] = $member[5];
            $params['degree'] = $member[6];
            $params['study_detail'] = $member[7];
            $params['birthdate'] = $member[8] != '' ? convert_date_ymd($member[8]) : $member[8];
            $params['mobile_no'] = $member[9];
            $params['send_sms'] = $member[10];
            $params['whatsapp'] = $member[11];
            $params['gender'] = $member[12];
            $params['present_activity'] = $member[13];
            $params['fil_name'] = $member[14];
            $params['fil_vatani'] = $member[15];
            $params['is_exists'] = $member[16];
            $params['file_name'] = $file_name;
            $params['pfc_exists'] = 0;
            $params['created_date'] = date('Y-m-d H:i:s');
            $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];

            $table_name = "master_family_details_tmp";
            $this->common_model->insert_data($table_name, $params);

            $count++;
        }

        $result['status'] = TRUE;
        $result['current_page'] = "unity_family";
        $result['message'] = "Request added successfully.";

        echo json_encode($result);
    }

    public function final_submit()
    {
        $pfc_no = $this->input->post('pfc_no');

        if (is_request_exists($pfc_no))
        {
            $this->landmark_model->final_submit($pfc_no);

            /*$params = array();
            $params['is_confirm'] = 1;
            $params['updated_date'] = date('Y-m-d H:i:s');
            $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

            $where = array('pfc_no' => $pfc_no, 'status' => 0);
            
            $table_name = "tbl_pfc_requests";
            $this->common_model->update_records($table_name, $params, $where);

            $params = array();
            $params['is_confirm'] = 1;
            $params['updated_date'] = date('Y-m-d H:i:s');
            $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

            $where = array('pfc_no' => $pfc_no, 'pfc_exists' => 1, 'status' => 0);
            
            $table_name = "master_family_details_tmp";
            $this->common_model->update_records($table_name, $params, $where);

            $params = array();
            $params['is_confirm'] = 1;
            $params['updated_date'] = date('Y-m-d H:i:s');
            $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

            $where = array('pfc_no' => $pfc_no, 'pfc_exists' => 1, 'status' => 0);
            
            $table_name = "master_pfc_landline_no_tmp";
            $this->common_model->update_records($table_name, $params, $where);

            $params = array();
            $params['is_confirm'] = 1;
            $params['updated_date'] = date('Y-m-d H:i:s');
            $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

            $where = array('pfc_no' => $pfc_no, 'pfc_exists' => 1, 'status' => 0);
            
            $table_name = "master_pfc_mobile_no_tmp";
            $this->common_model->update_records($table_name, $params, $where);

            $params = array();
            $params['is_confirm'] = 1;
            $params['updated_date'] = date('Y-m-d H:i:s');
            $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

            $where = array('pfc_no' => $pfc_no, 'pfc_exists' => 1, 'status' => 0);
            
            $table_name = "master_pfc_emails_tmp";
            $this->common_model->update_records($table_name, $params, $where);*/

            $result['status'] = TRUE;
            $result['current_page'] = "unity_family";
            $result['message'] = "All requests have been added successfully.";
        }
        else
        {
            $result['status'] = FALSE;
            $result['message'] = "There are no requests to confirm.";
        }

        echo json_encode($result);
    }

    public function convert_to_array($string)
    {
        $array = array();

        if ($string != '')
        {
            $one=explode("\r\n",$string);         
            foreach ($one as $item)
            {
                if ($item != NULL)
                {
                    $item =str_replace("\r\n", "", $item);
                    $array[] = explode("|",$item);
                }
            }
        }

        return $array;
    }

    public function get_family_members()
    {
        $pfc_no = $this->input->post('pfc_no');

        $family_members = $this->landmark_model->get_family_members($pfc_no);        

        $result['status'] = TRUE;
        $result['current_page'] = "unity_family";
        $result['data'] = $family_members;

        echo json_encode($result);
    }

    public function merge_family()
    {
        $data['module'] = 'unity_family/merge_family';
        $data['pfc_nos'] = get_all_pfc();
        $data['current_page'] = "unity_family";
        $data['module_title'] = "Merge Family";
        $data['page_title'] = CLIENT_NAME . " - Merge Family";

        $this->load->view('index', $data);
    }

    /*public function add_merge_family($src_pfc_no, $dest_pfc_no)
    {
        $member_orders = get_orders($src_pfc_no, $dest_pfc_no);

        $dest_family_members = $this->landmark_model->get_family_members($dest_pfc_no);
        foreach ($dest_family_members as $family_member)
        {
            if ($family_member->file_name != NULL || $family_member->file_name != "")
            {
                $family_member->file_name = USER_FILES_URL . $family_member->file_name;
            }
        }

        $src_family_members = $this->landmark_model->get_family_members($src_pfc_no);
        foreach ($src_family_members as $family_member)
        {
            if ($family_member->file_name != NULL || $family_member->file_name != "")
            {
                $family_member->file_name = USER_FILES_URL . $family_member->file_name;
            }
        }

        $dest_family_members = $this->update_display_order($dest_family_members, 0);
        $src_family_members = $this->update_display_order($src_family_members, count($dest_family_members));

        $data['module'] = 'unity_family/add_merge_family';
        $data['src_pfc'] = $src_pfc_no;
        $data['dest_pfc'] = $dest_pfc_no;
        $data['src_pfc_members'] = $src_family_members;
        $data['dest_pfc_members'] = $dest_family_members;
        $data['member_orders'] = $member_orders;
        $data['relations'] = get_all_relations();
        $data['current_page'] = "unity_family";
        $data['module_title'] = "Merge Family";
        $data['page_title'] = CLIENT_NAME . " - Merge Family";

        $this->load->view('index', $data);
    }*/

    public function update_orders()
    {
        $ids = explode(",", $this->input->post('ids'));
        $names = explode(",", $this->input->post('names'));
        $display_orders = explode(",", $this->input->post('display_orders'));

        $id = $this->input->post('id');
        $name = $this->input->post('name');
        $display_order = $this->input->post('display_order');

        $member_orders = update_orders($ids, $names, $display_orders, $id, $name, $display_order);

        $result['status'] = TRUE;
        $result['member_orders'] = $member_orders;
        echo json_encode($result);
    }

    public function add_merge_family($src_pfc_no, $dest_pfc_no)
    {
        $member_orders = get_orders($src_pfc_no, $dest_pfc_no);

        $cnt = 0;
        $family_members = array();

        $dest_family_members = $this->landmark_model->get_family_members($dest_pfc_no);
        foreach ($dest_family_members as $family_member)
        {
            if ($family_member->file_name != NULL || $family_member->file_name != "")
            {
                $family_member->file_name = USER_FILES_URL . $family_member->file_name;
            }

            $family_member->display_order = $member_orders[$cnt]->display_order;

            $family_members[$cnt] = $family_member;
            $family_members[$cnt]->destination = 1;

            $cnt++;
        }

        $src_family_members = $this->landmark_model->get_family_members($src_pfc_no);
        foreach ($src_family_members as $family_member)
        {
            if ($family_member->file_name != NULL || $family_member->file_name != "")
            {
                $family_member->file_name = USER_FILES_URL . $family_member->file_name;
            }

            $family_member->display_order = $member_orders[$cnt]->display_order;

            $family_members[$cnt] = $family_member;

            $cnt++;
        }

        $data['module'] = 'unity_family/add_merge_family';
        $data['src_pfc'] = $src_pfc_no;
        $data['dest_pfc'] = $dest_pfc_no;
        $data['family_members'] = $family_members;
        $data['member_orders'] = $member_orders;
        $data['relations'] = get_all_relations();
        $data['current_page'] = "unity_family";
        $data['module_title'] = "Merge Family";
        $data['page_title'] = CLIENT_NAME . " - Merge Family";

        $this->load->view('index', $data);
    }

    public function check_display_order($dest_family_members, $src_family_members)
    {
        $display_orders = array();
        $cnt=0;

        foreach ($dest_family_members as $family_member)
        {
            $display_orders[$cnt] = $this->input->post('ddlOrder' . $family_member->id);
            $cnt++;
        }

        foreach ($src_family_members as $family_member)
        {
            $display_orders[$cnt] = $this->input->post('ddlOrder' . $family_member->id);
            $cnt++;
        }

        if (count(array_unique($display_orders)) != count($display_orders))
        {
            return false;
        }

        return true;
    }

    public function save_merge_family()
    {
        $src_pfc_no = $this->input->post('src_pfc_no');
        $dest_pfc_no = $this->input->post('dest_pfc_no');

        $dest_family_members = $this->landmark_model->get_family_members($dest_pfc_no);
        $src_family_members = $this->landmark_model->get_family_members($src_pfc_no);        

        if ($this->check_display_order($dest_family_members, $src_family_members))
        {
            $request_id = $this->insert_pfc_requests_ms($src_pfc_no, $dest_pfc_no);

            foreach ($dest_family_members as $family_member)
            {
                $display_order = $this->input->post('ddlOrder' . $family_member->id);
                $display_order = (int) $display_order + 1;

                $this->insert_family_details_ms($request_id, $family_member->id, $family_member->pfc_no, $family_member->relation, $display_order);
            }

            foreach ($src_family_members as $family_member)
            {
                $relation = $this->input->post('ddlRelationWithHead' . $family_member->id);

                $display_order = $this->input->post('ddlOrder' . $family_member->id);
                $display_order = (int) $display_order + 1;

                $this->insert_family_details_ms($request_id, $family_member->id, $family_member->pfc_no, $relation, $display_order);
            }

            $result['status'] = TRUE;
            $result['current_page'] = "unity_family";
            $result['message'] = "Request added successfully.";
        }
        else
        {
            $result['status'] = FALSE;
            $result['current_page'] = "unity_family";
            $result['message'] = "The order of more than one member is not allowed at same position.";
        }

        echo json_encode($result);
    }

    public function update_display_order($family_members, $order)
    {
        $order = $order + 1;

        foreach ($family_members as $family_member)
        {
            $family_member->display_order = $order;

            $order++;
       }

       return $family_members;
    }

    public function split_family()
    {
        $data['module'] = 'unity_family/split_family';
        $data['pfc_nos'] = get_all_pfc();
        $data['current_page'] = "unity_family";
        $data['module_title'] = "Split Family";
        $data['page_title'] = CLIENT_NAME . " - Split Family";

        $this->load->view('index', $data);
    }

    public function add_split_family($pfc_no, $ids)
    {
        $pfc_details = $this->landmark_model->get_pfc_details($pfc_no);        
        $pfc_details->landline_numbers = $this->landmark_model->get_landline_numbers($pfc_no);
        $pfc_details->mobile_numbers = $this->landmark_model->get_mobile_numbers($pfc_no);
        $pfc_details->emails = $this->landmark_model->get_emails($pfc_no);

        $selected_ids = explode(",", str_replace("|", ",", urldecode($ids)));

        $new_members = array();

        foreach ($selected_ids as $id)
        {
            $member_details = $this->landmark_model->get_family_member_details($pfc_no, $id);
            array_push($new_members, $member_details);
        }

        foreach ($new_members as $family_member)
        {
            if ($family_member->file_name != NULL || $family_member->file_name != "")
            {
                $family_member->file_name = USER_FILES_URL . $family_member->file_name;
            }
        }
        $new_members = $this->update_display_order($new_members, 0);

        $data['module'] = 'unity_family/add_split_family';
        $data['current_page'] = "unity_family";
        $data['module_title'] = "Add Split Family";
        $data['page_title'] = CLIENT_NAME . " - Add Split Family";
        $data['pfc_details'] = $pfc_details;
        $data['members'] = $new_members;
        $data['pfc_no'] = $pfc_no;
        $data['relations'] = get_all_relations();
        $data['family_surnames'] = get_all_family_surnames();
        $data['vatanis'] = get_all_vatani();
        $data['sampradays'] = get_all_sampraday();
        $data['gachchhs'] = get_all_gachchh();

        $this->load->view('index', $data);
    }

    public function save_split_family()
    {
        $pfc_no = $this->input->post('pfc_no');
        $request_id = $this->insert_pfc_requests_ms($pfc_no, NULL);

        $pfc_id = $this->insert_pfc_details_tmp($request_id, '', 1);

        $landline_data = $this->convert_to_array($this->input->post('landline_data'));
        $this->insert_pfc_landline_no_tmp($pfc_id, $landline_data);

        $mobile_data = $this->convert_to_array($this->input->post('mobile_data'));
        $this->insert_pfc_mobile_no_tmp($pfc_id, $mobile_data);

        $email_data = $this->convert_to_array($this->input->post('email_data'));
        $this->insert_pfc_emails_tmp($pfc_id, $email_data);

        $member_ids = explode(",", $this->input->post('member_ids'));

        foreach ($member_ids as $member_id)
        {
            $relation = $this->input->post('ddlRelationWithHead' . $member_id);

            $display_order = $this->input->post('ddlOrder' . $member_id);
            $display_order = (int) $display_order + 1;

            $this->insert_family_details_ms($request_id, $member_id, $pfc_no, $relation, $display_order);
        }

        $result['status'] = TRUE;
        $result['current_page'] = "unity_family";
        $result['message'] = "Request added successfully. ";

        echo json_encode($result);
    }

    public function move_family_members()
    {
        $data['module'] = 'unity_family/move_family_members';
        $data['pfc_nos'] = get_all_pfc();
        $data['current_page'] = "unity_family";
        $data['module_title'] = "Move Family Members";
        $data['page_title'] = CLIENT_NAME . " - Move Family Members";

        $this->load->view('index', $data);
    }

    public function add_move_family_members($src_pfc_no, $dest_pfc_no, $ids)
    {
        $cnt = 0;
        $display_order = 1;

        $member_orders = array();
        $family_members = array();

        $dest_family_members = $this->landmark_model->get_family_members($dest_pfc_no);
        foreach ($dest_family_members as $family_member)
        {
            if ($family_member->file_name != NULL || $family_member->file_name != "")
            {
                $family_member->file_name = USER_FILES_URL . $family_member->file_name;
            }

            $family_member->display_order = $display_order;

            $family_members[$cnt] = $family_member;
            $family_members[$cnt]->destination = 1;

            $member_orders[$cnt]->id = $family_member->id;
            $member_orders[$cnt]->name = $family_member->first_name;
            $member_orders[$cnt]->display_order = $family_member->display_order;

            $display_order++;
            $cnt++;
        }

        $selected_ids = explode(",", str_replace("|", ",", urldecode($ids)));
        $src_family_members = array();

        foreach ($selected_ids as $id)
        {
            $member_details = $this->landmark_model->get_family_member_details($src_pfc_no, $id);
            array_push($src_family_members, $member_details);
        }

        foreach ($src_family_members as $family_member)
        {
            if ($family_member->file_name != NULL || $family_member->file_name != "")
            {
                $family_member->file_name = USER_FILES_URL . $family_member->file_name;
            }

            $family_member->display_order = $display_order;

            $family_members[$cnt] = $family_member;

            $member_orders[$cnt]->id = $family_member->id;
            $member_orders[$cnt]->name = $family_member->name;
            $member_orders[$cnt]->display_order = $family_member->display_order;

            $display_order++;
            $cnt++;
        }

        $data['module'] = 'unity_family/add_move_family_members';
        $data['dest_pfc'] = $dest_pfc_no;
        $data['src_pfc'] = $src_pfc_no;
        $data['src_member_ids'] = $ids;
        $data['family_members'] = $family_members;
        $data['member_orders'] = $member_orders;
        $data['relations'] = get_all_relations();
        $data['current_page'] = "unity_family";
        $data['module_title'] = "Move Family Members";
        $data['page_title'] = CLIENT_NAME . " - Move Family Members";

        $this->load->view('index', $data);
    }

    public function save_move_family_members()
    {
        $src_pfc_no = $this->input->post('src_pfc_no');
        $src_member_ids = $this->input->post('src_member_ids');
        $dest_pfc_no = $this->input->post('dest_pfc_no');

        $dest_family_members = $this->landmark_model->get_family_members($dest_pfc_no);

        $selected_ids = explode(",", str_replace("|", ",", urldecode($src_member_ids)));
        $src_family_members = array();

        foreach ($selected_ids as $id)
        {
            $member_details = $this->landmark_model->get_family_member_details($src_pfc_no, $id);
            array_push($src_family_members, $member_details);
        }

        $request_id = $this->insert_pfc_requests_ms($src_pfc_no, $dest_pfc_no, 1);

        foreach ($dest_family_members as $family_member)
        {
            $display_order = $this->input->post('ddlOrder' . $family_member->id);
            $display_order = (int) $display_order + 1;

            $this->insert_family_details_ms($request_id, $family_member->id, $family_member->pfc_no, $family_member->relation, $display_order);
        }

        foreach ($src_family_members as $family_member)
        {
            $relation = $this->input->post('ddlRelationWithHead' . $family_member->id);

            $display_order = $this->input->post('ddlOrder' . $family_member->id);
            $display_order = (int) $display_order + 1;

            $this->insert_family_details_ms($request_id, $family_member->id, $family_member->pfc_no, $relation, $display_order);
        }

        $result['status'] = TRUE;
        $result['current_page'] = "unity_family";
        $result['message'] = "Request added successfully.";

        echo json_encode($result);
    }

    public function insert_pfc_requests($pfc_no, $member_id, $field_display_name, $field_name, $field_value, $request_type = 0)
    {
        $params = array();
        $params['pfc_no'] = $pfc_no;
        $params['member_id'] = $member_id;
        $params['field_display_name'] = $field_display_name;
        $params['field_name'] = $field_name;
        $params['field_value'] = $field_value;
        $params['request_type'] = $request_type;
        $params['created_date'] = date('Y-m-d H:i:s');
        $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];

        $table_name = "tbl_pfc_requests";
        return $this->common_model->insert_data($table_name, $params);
    }

    public function insert_pfc_requests_ms($src_pfc_no, $dest_pfc_no, $move = 0)
    {
        $params = array();
        $params['source_pfc'] = $src_pfc_no;
        $params['destination_pfc'] = $dest_pfc_no;
        $params['move'] = $move;
        $params['created_date'] = date('Y-m-d H:i:s');
        $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];

        $table_name = "tbl_pfc_requests_ms";
        return $this->common_model->insert_data($table_name, $params);
    }

    public function insert_family_details_ms($request_id, $member_id, $pfc_no, $relation, $order, $marital_status = '')
    {
        $params = array();
        $params['request_id'] = $request_id;
        $params['member_id'] = $member_id;
        $params['pfc_no'] = $pfc_no;
        $params['relation'] = $relation;
        $params['display_order'] = $order;   

        if ($marital_status != '')
        {
            $params['marital_status'] = $marital_status;
            $params['pfc_id'] = 1;   
        }

        $table_name = "master_family_details_ms";
        return $this->common_model->insert_data($table_name, $params);
    }

    public function insert_pfc_details_tmp($request_id, $pfc_no, $pfc_exists)
    {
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

        if ($pfc_no == '')
            $pfc_no = get_new_pfc_no($vatani);

        $params = array();
        $params['request_id'] = $request_id;
        $params['pfc_no'] = $pfc_no;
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
        $params['pfc_exists'] = $pfc_exists;
        $params['created_date'] = date('Y-m-d H:i:s');
        $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];

        $table_name = "master_pfc_details_tmp";
        return $this->common_model->insert_data($table_name, $params);
    }

    public function insert_pfc_landline_no_tmp($pfc_id, $data)
    {
        foreach ($data as $landline)
        {            
            $params = array();
            $params['pfc_no'] = $pfc_id;
            $params['landline_name'] = $landline[0];
            $params['landline_no'] = $landline[1];
            $params['pfc_exists'] = 0;
            $params['created_date'] = date('Y-m-d H:i:s');
            $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];

            $table_name = "master_pfc_landline_no_tmp";
            $this->common_model->insert_data($table_name, $params);
        }
    }

    public function insert_pfc_mobile_no_tmp($pfc_id, $data)
    {
        foreach ($data as $mobile)
        {         
            $params = array();   
            $params['pfc_no'] = $pfc_id;
            $params['mobile_name'] = $mobile[0];
            $params['mobile_no'] = $mobile[1];
            $params['send_sms'] = ($mobile[2] == 'Yes') ? 1 : 0;
            $params['whatsapp'] = ($mobile[3] == 'Yes') ? 1 : 0;
            $params['pfc_exists'] = 0;
            $params['created_date'] = date('Y-m-d H:i:s');
            $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];

            $table_name = "master_pfc_mobile_no_tmp";
            $this->common_model->insert_data($table_name, $params);
        }
    }

    public function insert_pfc_emails_tmp($pfc_id, $data)
    {
        foreach ($data as $email)
        {         
            $params = array();   
            $params['pfc_no'] = $pfc_id;
            $params['email_name'] = $email[0];
            $params['email_address'] = $email[1];
            $params['send_email'] = ($email[2] == 'Yes') ? 1 : 0;
            $params['pfc_exists'] = 0;
            $params['created_date'] = date('Y-m-d H:i:s');
            $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];

            $table_name = "master_pfc_emails_tmp";
            $this->common_model->insert_data($table_name, $params);
        }
    }

    public function check_for_merge_pfc()
    {
        $src_pfc_no = $this->input->post('src_pfc_no');
        $dest_pfc_no = $this->input->post('dest_pfc_no');

        if (is_request_exists_for_pfc($src_pfc_no))
        {        
            $result['status'] = FALSE;
            $result['current_page'] = "unity_family";
            $result['message'] = "Request already exists for the PFC No " . $src_pfc_no;
        }
        else if (is_request_exists_for_pfc($dest_pfc_no))
        {        
            $result['status'] = FALSE;
            $result['current_page'] = "unity_family";
            $result['message'] = "Request already exists for the PFC No " . $dest_pfc_no;
        }
        else
        {
            $result['status'] = TRUE;
            $result['current_page'] = "unity_family";
        }

        echo json_encode($result);
    }

    public function check_for_pfc()
    {
        $pfc_no = $this->input->post('pfc_no');

        if (is_request_exists_for_pfc($pfc_no))
        {        
            $result['status'] = FALSE;
            $result['current_page'] = "unity_family";
            $result['message'] = "Request already exists for the PFC No " . $pfc_no;
        }
        else
        {
            $result['status'] = TRUE;
            $result['current_page'] = "unity_family";
        }

        echo json_encode($result);
    }

    public function check_member_request()
    {
        $pfc_no = $this->input->post('pfc_no');
        $member_id = $this->input->post('member_id');

        if (is_member_request_exists($pfc_no, $member_id))
        {        
            $result['status'] = FALSE;
            $result['current_page'] = "unity_family";
            $result['message'] = "Request already exists for this member.";
        }
        else
        {
            $result['status'] = TRUE;
            $result['current_page'] = "unity_family";
        }

        echo json_encode($result);
    }

    public function get_field_names()
    {
        $type = $this->input->post('type');

        if ($type == 1)
            $fields = ['S', 'G', 'W', 'SN', 'PFC No', 'First Name', 'Middle Name', 'FSN', 'A1', 'A2', 'A3', 'Sub City', 'City', 'Pin', 'PSN', 'State', 'Vatani', 'Grand Father Name', 'Remark', 'Country', 'Is Active', 'Nickname', 'Comment', 'Created On', 'Updated On', 'Mobile Name1', 'Mobile No1', 'Send SMS1', 'Whatsapp1', 'Mobile Name2', 'Mobile No2', 'Send SMS2', 'Whatsapp2', 'Landline Name1', 'Landline No1', 'Email Name1', 'Email Address1', 'Send Email1', 'Email Name2', 'Email Address2', 'Send Email2'];
        else
            $fields = ['PFC No', 'First Name', 'Middle Name', 'FSN', 'Relation With Head', 'Marital Status', 'DateofBirth', 'Age', 'BloodGroup', 'Gender', 'Deathdate', 'Degree', 'Study Detail', 'Mobile No', 'Send SMS', 'Display Order', 'Is Active Member', 'Comment', 'Remark Member', 'Whatsapp', 'Present Activity', 'FatherInLawName', 'FatherInLawVatni', 'Photo', 'Created On', 'Updated On', 'City', 'Country'];

        $result['status'] = TRUE;
        $result['data'] = $fields;

        echo json_encode($result);
    }

    public function send_whatsapp()
    {
        $pfc_data_type = $this->input->post('ddlPFCDataType');
        $pfc_numbers = $this->input->post('ddlPFC');

        $ddlVatani = $this->input->post('vatani');
        $ddlSampraday = $this->input->post('sampraday');
        $ddlGachchh = $this->input->post('gachchh');
        $ddlCountry = $this->input->post('country');
        $ddlCity = $this->input->post('city');

        $message = $this->input->post('txtMessage');

        $image_url = '';
        $all_mobile_numbers = array();
        
        if ($pfc_data_type == 1)
        {
            $details = $this->landmark_model->pfc_details($ddlVatani, $ddlSampraday, $ddlGachchh, $ddlCountry, $ddlCity, 1);
            foreach ($details as $list)
            {
                $whatsapp_mobile_numbers = array();
        
                $mobile_numbers = get_whatsapp_mobile_numbers($list->pfc_no);
                foreach ($mobile_numbers as $mobile_number) 
                {
                    $mobile_no = $mobile_number->mobile_no;
                    $mobile_no = str_replace('+', '', $mobile_no);
                    $mobile_no = (strlen($mobile_no) == 10) ? "91" . $mobile_no : $mobile_no;

                    array_push($whatsapp_mobile_numbers, $mobile_no);
                }

                $whatsapp_mobile_numbers = array_unique($whatsapp_mobile_numbers);
                $str_whatsapp_mobile_numbers = implode(",", $whatsapp_mobile_numbers);

                $pfc_url = SITE_URL . 'families/' . encrypt_string($list->pfc_no);
                $wapp_message = $message . '\r\n' . $pfc_url;

                send_wapp_message($str_whatsapp_mobile_numbers, $wapp_message, $image_url);

                $all_mobile_numbers = array_merge($all_mobile_numbers, $whatsapp_mobile_numbers);
            }
        }
        else
        {
            foreach ($pfc_numbers as $pfc_no)
            {
                $whatsapp_mobile_numbers = array();
        
                $mobile_numbers = get_whatsapp_mobile_numbers($pfc_no);
                foreach ($mobile_numbers as $mobile_number) 
                {
                    $mobile_no = $mobile_number->mobile_no;
                    $mobile_no = str_replace('+', '', $mobile_no);
                    $mobile_no = (strlen($mobile_no) == 10) ? "91" . $mobile_no : $mobile_no;

                    array_push($whatsapp_mobile_numbers, $mobile_no);
                }

                $whatsapp_mobile_numbers = array_unique($whatsapp_mobile_numbers);
                $str_whatsapp_mobile_numbers = implode(",", $whatsapp_mobile_numbers);

                $pfc_url = SITE_URL . 'families/' . encrypt_string($pfc_no);
                $wapp_message = $message . PHP_EOL . PHP_EOL . $pfc_url;

                send_wapp_message($str_whatsapp_mobile_numbers, $wapp_message, $image_url);

                $all_mobile_numbers = array_merge($all_mobile_numbers, $whatsapp_mobile_numbers);
            }
        }

        $params = array();
        $params['message'] = $message;
        $params['mobile_numbers'] = implode(",", $all_mobile_numbers);
        $params['mobile_count'] = count($all_mobile_numbers);
        $params['sent_date'] = date('Y-m-d H:i:s');
        $params['created_date'] = date('Y-m-d H:i:s');
        $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];

        $table_name = 'tbl_pfc_messages';
        $this->common_model->insert_data($table_name, $params);

        $result['status'] = TRUE;
        $result['message'] = 'Whatsapp message sent successfully.';

        echo json_encode($result);
    }

    public function export_all_pfc_details_vcf()
    {
        $active = $this->input->get('active');
        $details = $this->landmark_model->pfc_details('', '', '', '', '', $active);

        $this->export_pfc_vcf_file($details);
    }

    public function export_all_family_members_details_vcf()
    {
        $active = $this->input->get('active');
        $details = $this->landmark_model->family_members_details('', '', '', '', '', $active);

        $this->export_family_members_vcf_file($details);
    }

    public function export_filtered_pfc_details_vcf()
    {
        $ddlVatani = $this->input->get('ddlVatani');
        $ddlSampraday = $this->input->get('ddlSampraday');
        $ddlGachchh = $this->input->get('ddlGachchh');
        $ddlCountry = $this->input->get('ddlCountry');
        $ddlCity = $this->input->get('ddlCity');
        $active = $this->input->get('active');

        $details = $this->landmark_model->pfc_details($ddlVatani, $ddlSampraday, $ddlGachchh, $ddlCountry, $ddlCity, $active);

        $this->export_pfc_vcf_file($details);
    }

    public function export_filtered_family_members_details_vcf()
    {
        $ddlVatani = $this->input->get('ddlVatani');
        $ddlSampraday = $this->input->get('ddlSampraday');
        $ddlGachchh = $this->input->get('ddlGachchh');
        $ddlCountry = $this->input->get('ddlCountry');
        $ddlCity = $this->input->get('ddlCity');
        $active = $this->input->get('active');

        $details = $this->landmark_model->family_members_details($ddlVatani, $ddlSampraday, $ddlGachchh, $ddlCountry, $ddlCity, $active);

        $this->export_family_members_vcf_file($details);
    }

    public function export_pfc_vcf_file($details)
    {
        $this->load->library('PhpVCard');

        $php_vcard = new PhpVCard();

        $vcf_data = '';

        foreach ($details as $list) 
        {
            $list->mobile_numbers = $this->landmark_model->get_mobile_numbers($list->pfc_no);
            $list->emails = $this->landmark_model->get_emails($list->pfc_no);
            $list->family_members = $this->landmark_model->get_family_members($list->pfc_no);

            $vcf_data .= $php_vcard->getCard($list);
        }

        $size = strlen($vcf_data);

        $filename = "PFC_Details_" . date("Y-m-d-H-i-s") . ".vcf";

        header("Content-Type: application/octet-stream");

        header("Content-Length: " . $size);

        header("Content-Disposition: attachment; filename=\"" . $filename . "\"");

        header("Content-Transfer-Encoding: binary");

        echo $vcf_data;
    }

    public function export_family_members_vcf_file($details)
    {
        $this->load->library('PhpVCard');

        $php_vcard = new PhpVCard();

        $vcf_data = '';

        foreach ($details as $list) 
        {
            $vcf_data .= $php_vcard->getMemberCard($list);
        }

        $size = strlen($vcf_data);

        $filename = "Family_Members_Details_" . date("Y-m-d-H-i-s") . ".vcf";

        header("Content-Type: application/octet-stream");

        header("Content-Length: " . $size);

        header("Content-Disposition: attachment; filename=\"" . $filename . "\"");

        header("Content-Transfer-Encoding: binary");

        echo $vcf_data;
    }

    public function export_all_pfc_details()
    {
        $active = $this->input->get('active');
        $details = $this->landmark_model->pfc_details('', '', '', '', '', $active);

        // $arr_fields = explode(",", $fields);
        $this->export_pfc_details($details);
    }

    public function export_filtered_pfc_details()
    {
        $ddlVatani = $this->input->get('ddlVatani');
        $ddlSampraday = $this->input->get('ddlSampraday');
        $ddlGachchh = $this->input->get('ddlGachchh');
        $ddlCountry = $this->input->get('ddlCountry');
        $ddlCity = $this->input->get('ddlCity');
        $active = $this->input->get('active');

        $details = $this->landmark_model->pfc_details($ddlVatani, $ddlSampraday, $ddlGachchh, $ddlCountry, $ddlCity, $active);

        // $arr_fields = explode(",", $fields);
        $this->export_pfc_details($details);
    }

    public function export_pfc_details($details)
    {        
        foreach ($details as $list) 
        {
            $landline_numbers = $this->landmark_model->get_landline_numbers($list->pfc_no);
            $mobile_numbers = $this->landmark_model->get_mobile_numbers($list->pfc_no);
            $emails = $this->landmark_model->get_emails($list->pfc_no);

            if (count($landline_numbers) > 0)
            {
                $list->landline_name1 = $landline_numbers[0]->landline_name;
                $list->landline_no1 = $landline_numbers[0]->landline_no;
            }

            if (count($mobile_numbers) > 0)
            {
                $list->mobile_name1 = $mobile_numbers[0]->mobile_name;
                $list->mobile_no1 = $mobile_numbers[0]->mobile_no;
                $list->send_sms1 = $mobile_numbers[0]->send_sms_name;
                $list->whatsapp1 = $mobile_numbers[0]->whatsapp_name;
            }

            if (count($mobile_numbers) > 1)
            {
                $list->mobile_name2 = $mobile_numbers[1]->mobile_name;
                $list->mobile_no2 = $mobile_numbers[1]->mobile_no;
                $list->send_sms2 = $mobile_numbers[1]->send_sms_name;
                $list->whatsapp2 = $mobile_numbers[1]->whatsapp_name;
            }

            if (count($emails) > 0)
            {
                $list->email_name1 = $emails[0]->email_name;
                $list->email_address1 = $emails[0]->email_address;
                $list->send_email1 = $emails[0]->send_email_name;
            }

            if (count($emails) > 1)
            {
                $list->email_name2 = $emails[1]->email_name;
                $list->email_address2 = $emails[1]->email_address;
                $list->send_email2 = $emails[1]->send_email_name;
            }
        }

        $this->load->library('excel');

        $objPHPExcel = new PHPExcel();
        $objPHPExcel->setActiveSheetIndex(0);

        $range = 'A1:AO9999';
        $objPHPExcel->getActiveSheet()
                ->getStyle($range)
                ->getNumberFormat()
                ->setFormatCode('#');
        $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'S');
        $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'G');
        $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'W');
        $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'SN');
        $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'PFC No');
        $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'First Name');
        $objPHPExcel->getActiveSheet()->SetCellValue('G1', 'Middle Name');
        $objPHPExcel->getActiveSheet()->SetCellValue('H1', 'FSN');
        $objPHPExcel->getActiveSheet()->SetCellValue('I1', 'A1');
        $objPHPExcel->getActiveSheet()->SetCellValue('J1', 'A2');
        $objPHPExcel->getActiveSheet()->SetCellValue('K1', 'A3');
        $objPHPExcel->getActiveSheet()->SetCellValue('L1', 'Sub City');
        $objPHPExcel->getActiveSheet()->SetCellValue('M1', 'City');
        $objPHPExcel->getActiveSheet()->SetCellValue('N1', 'Pin');
        $objPHPExcel->getActiveSheet()->SetCellValue('O1', 'PSN');
        $objPHPExcel->getActiveSheet()->SetCellValue('P1', 'State');
        $objPHPExcel->getActiveSheet()->SetCellValue('Q1', 'Vatani');
        $objPHPExcel->getActiveSheet()->SetCellValue('R1', 'Grand Father Name');
        $objPHPExcel->getActiveSheet()->SetCellValue('S1', 'Remark');
        $objPHPExcel->getActiveSheet()->SetCellValue('T1', 'Country');
        $objPHPExcel->getActiveSheet()->SetCellValue('U1', 'Is Active');
        $objPHPExcel->getActiveSheet()->SetCellValue('V1', 'Nickname');
        $objPHPExcel->getActiveSheet()->SetCellValue('W1', 'Comment');
        $objPHPExcel->getActiveSheet()->SetCellValue('X1', 'Created On');
        $objPHPExcel->getActiveSheet()->SetCellValue('Y1', 'Updated On');
        $objPHPExcel->getActiveSheet()->SetCellValue('Z1', 'Mobile Name1');
        $objPHPExcel->getActiveSheet()->SetCellValue('AA1', 'Mobile No1');
        $objPHPExcel->getActiveSheet()->SetCellValue('AB1', 'Send SMS1');
        $objPHPExcel->getActiveSheet()->SetCellValue('AC1', 'Whatsapp1');
        $objPHPExcel->getActiveSheet()->SetCellValue('AD1', 'Mobile Name2');
        $objPHPExcel->getActiveSheet()->SetCellValue('AE1', 'Mobile No2');
        $objPHPExcel->getActiveSheet()->SetCellValue('AF1', 'Send SMS2');
        $objPHPExcel->getActiveSheet()->SetCellValue('AG1', 'Whatsapp2');
        $objPHPExcel->getActiveSheet()->SetCellValue('AH1', 'Landline Name1');
        $objPHPExcel->getActiveSheet()->SetCellValue('AI1', 'Landline No1');
        $objPHPExcel->getActiveSheet()->SetCellValue('AJ1', 'Email Name1');
        $objPHPExcel->getActiveSheet()->SetCellValue('AK1', 'Email Address1');
        $objPHPExcel->getActiveSheet()->SetCellValue('AL1', 'Send Email1');
        $objPHPExcel->getActiveSheet()->SetCellValue('AM1', 'Email Name2');
        $objPHPExcel->getActiveSheet()->SetCellValue('AN1', 'Email Address2');
        $objPHPExcel->getActiveSheet()->SetCellValue('AO1', 'Send Email2');

        $objPHPExcel->getActiveSheet()->getStyle("A1:" . $objPHPExcel->getActiveSheet()->getHighestDataColumn() . "1")->getFont()->setBold(true);

        $objPHPExcel->getActiveSheet()->getStyle("A1:" . $objPHPExcel->getActiveSheet()->getHighestDataColumn() . "1")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

        $sr_no = 1;
        $rowCount = 2;
        foreach ($details as $list)
        {
            $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $list->sampraday[0]);
            $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $list->gachchh[0]);
            $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, '');
            $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $sr_no);
            $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $list->pfc_no);
            $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $list->first_name);
            $objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $list->middle_name);
            $objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $list->family_surname);
            $objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $list->address1);
            $objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $list->address2);
            $objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $list->address3);
            $objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $list->sub_city);
            $objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $list->city);
            $objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, $list->pincode);
            $objPHPExcel->getActiveSheet()->SetCellValue('O' . $rowCount, $list->postal_surname);
            $objPHPExcel->getActiveSheet()->SetCellValue('P' . $rowCount, $list->state);
            $objPHPExcel->getActiveSheet()->SetCellValue('Q' . $rowCount, $list->vatani);
            $objPHPExcel->getActiveSheet()->SetCellValue('R' . $rowCount, $list->grand_father_name);
            $objPHPExcel->getActiveSheet()->SetCellValue('S' . $rowCount, '');
            $objPHPExcel->getActiveSheet()->SetCellValue('T' . $rowCount, $list->country);
            $objPHPExcel->getActiveSheet()->SetCellValue('U' . $rowCount, $list->active);
            $objPHPExcel->getActiveSheet()->SetCellValue('V' . $rowCount, $list->nick_name);
            $objPHPExcel->getActiveSheet()->SetCellValue('W' . $rowCount, '');
            $objPHPExcel->getActiveSheet()->SetCellValue('X' . $rowCount, $list->created_date);
            $objPHPExcel->getActiveSheet()->SetCellValue('Y' . $rowCount, $list->updated_date);
            $objPHPExcel->getActiveSheet()->SetCellValue('Z' . $rowCount, $list->mobile_name1);
            $objPHPExcel->getActiveSheet()->SetCellValue('AA' . $rowCount, $list->mobile_no1);
            $objPHPExcel->getActiveSheet()->SetCellValue('AB' . $rowCount, $list->send_sms1);
            $objPHPExcel->getActiveSheet()->SetCellValue('AC' . $rowCount, $list->whatsapp1);
            $objPHPExcel->getActiveSheet()->SetCellValue('AD' . $rowCount, $list->mobile_name2);
            $objPHPExcel->getActiveSheet()->SetCellValue('AE' . $rowCount, $list->mobile_no2);
            $objPHPExcel->getActiveSheet()->SetCellValue('AF' . $rowCount, $list->send_sms2);
            $objPHPExcel->getActiveSheet()->SetCellValue('AG' . $rowCount, $list->whatsapp2);
            $objPHPExcel->getActiveSheet()->SetCellValue('AH' . $rowCount, $list->landline_name1);
            $objPHPExcel->getActiveSheet()->SetCellValue('AI' . $rowCount, $list->landline_no1);
            $objPHPExcel->getActiveSheet()->SetCellValue('AJ' . $rowCount, $list->email_name1);
            $objPHPExcel->getActiveSheet()->SetCellValue('AK' . $rowCount, $list->email_address1);
            $objPHPExcel->getActiveSheet()->SetCellValue('AL' . $rowCount, $list->send_email1);
            $objPHPExcel->getActiveSheet()->SetCellValue('AM' . $rowCount, $list->email_name2);
            $objPHPExcel->getActiveSheet()->SetCellValue('AN' . $rowCount, $list->email_address2);
            $objPHPExcel->getActiveSheet()->SetCellValue('AO' . $rowCount, $list->send_email2);

            $objPHPExcel->getActiveSheet()->setCellValueExplicit('I' . $rowCount, $list->address1, PHPExcel_Cell_DataType::TYPE_STRING);
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('N' . $rowCount, $list->pincode, PHPExcel_Cell_DataType::TYPE_STRING);
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('AA' . $rowCount, $list->mobile_no1, PHPExcel_Cell_DataType::TYPE_STRING);
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('AE' . $rowCount, $list->mobile_no2, PHPExcel_Cell_DataType::TYPE_STRING);
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('AI' . $rowCount, $list->landline_no1, PHPExcel_Cell_DataType::TYPE_STRING);

            $objPHPExcel->getActiveSheet()->getStyle('J' . $rowCount)->getAlignment()->setWrapText(true);
            $objPHPExcel->getActiveSheet()->getStyle('K' . $rowCount)->getAlignment()->setWrapText(true);

            $sr_no++;
            $rowCount++;
        }

        foreach ($objPHPExcel->getActiveSheet()->getColumnIterator() as $column) 
        {
            $objPHPExcel->getActiveSheet()->getColumnDimension($column->getColumnIndex())->setAutoSize(true);
        }

        $filename = "PFC_Details_" . date("Y-m-d-H-i-s") . ".xls";

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        ob_clean();
        $objWriter->save('php://output');
    }

    public function export_all_family_members_details()
    {
        $active = $this->input->get('active');
        $details = $this->landmark_model->family_members_details('', '', '', '', '', $active);

        // $arr_fields = explode(",", $fields);
        $this->export_family_members_details($details);
    }

    public function export_filtered_family_members_details()
    {
        $ddlVatani = $this->input->get('ddlVatani');
        $ddlSampraday = $this->input->get('ddlSampraday');
        $ddlGachchh = $this->input->get('ddlGachchh');
        $ddlCountry = $this->input->get('ddlCountry');
        $ddlCity = $this->input->get('ddlCity');
        $active = $this->input->get('active');

        $details = $this->landmark_model->family_members_details($ddlVatani, $ddlSampraday, $ddlGachchh, $ddlCountry, $ddlCity, $active);

        // $arr_fields = explode(",", $fields);
        $this->export_family_members_details($details);
    }

    public function export_family_members_details($details)
    {
        $this->load->library('excel');

        $objPHPExcel = new PHPExcel();
        $objPHPExcel->setActiveSheetIndex(0);

        $range = 'A1:AB9999';
        $objPHPExcel->getActiveSheet()
                ->getStyle($range)
                ->getNumberFormat()
                ->setFormatCode('#');
        $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'PFC No');
        $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'First Name');
        $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Middle Name');
        $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'FSN');
        $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Relation With Head');
        $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Marital Status');
        $objPHPExcel->getActiveSheet()->SetCellValue('G1', 'DateofBirth');
        $objPHPExcel->getActiveSheet()->SetCellValue('H1', 'Age');
        $objPHPExcel->getActiveSheet()->SetCellValue('I1', 'BloodGroup');
        $objPHPExcel->getActiveSheet()->SetCellValue('J1', 'Gender');
        $objPHPExcel->getActiveSheet()->SetCellValue('K1', 'Deathdate');
        $objPHPExcel->getActiveSheet()->SetCellValue('L1', 'Degree');
        $objPHPExcel->getActiveSheet()->SetCellValue('M1', 'Study Detail');
        $objPHPExcel->getActiveSheet()->SetCellValue('N1', 'Mobile No');
        $objPHPExcel->getActiveSheet()->SetCellValue('O1', 'Send SMS');
        $objPHPExcel->getActiveSheet()->SetCellValue('P1', 'Display Order');
        $objPHPExcel->getActiveSheet()->SetCellValue('Q1', 'Is Active Member');
        $objPHPExcel->getActiveSheet()->SetCellValue('R1', 'Comment');
        $objPHPExcel->getActiveSheet()->SetCellValue('S1', 'Remark Member');
        $objPHPExcel->getActiveSheet()->SetCellValue('T1', 'Whatsapp');
        $objPHPExcel->getActiveSheet()->SetCellValue('U1', 'Present Activity');
        $objPHPExcel->getActiveSheet()->SetCellValue('V1', 'FatherInLawName');
        $objPHPExcel->getActiveSheet()->SetCellValue('W1', 'FatherInLawVatni');
        $objPHPExcel->getActiveSheet()->SetCellValue('X1', 'Photo');
        $objPHPExcel->getActiveSheet()->SetCellValue('Y1', 'Created On');
        $objPHPExcel->getActiveSheet()->SetCellValue('Z1', 'Updated On');
        $objPHPExcel->getActiveSheet()->SetCellValue('AA1', 'City');
        $objPHPExcel->getActiveSheet()->SetCellValue('AB1', 'Country');

        $objPHPExcel->getActiveSheet()->getStyle("A1:" . $objPHPExcel->getActiveSheet()->getHighestDataColumn() . "1")->getFont()->setBold(true);

        $objPHPExcel->getActiveSheet()->getStyle("A1:" . $objPHPExcel->getActiveSheet()->getHighestDataColumn() . "1")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

        $rowCount = 2;
        foreach ($details as $list)
        {
            $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $list->pfc_no);
            $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $list->first_name);
            $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $list->middle_name);
            $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $list->family_surname);
            $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $list->relation);
            $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $list->marital_status);
            $objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $list->birthdate);
            $objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $list->age);
            $objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $list->blood_group);
            $objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $list->gender);
            $objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $list->death_date);
            $objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $list->degree);
            $objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $list->study_detail);
            $objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, $list->mobile_no);
            $objPHPExcel->getActiveSheet()->SetCellValue('O' . $rowCount, $list->send_sms_name);
            $objPHPExcel->getActiveSheet()->SetCellValue('P' . $rowCount, $list->display_order);
            $objPHPExcel->getActiveSheet()->SetCellValue('Q' . $rowCount, $list->active);
            $objPHPExcel->getActiveSheet()->SetCellValue('R' . $rowCount, '');
            $objPHPExcel->getActiveSheet()->SetCellValue('S' . $rowCount, '');
            $objPHPExcel->getActiveSheet()->SetCellValue('T' . $rowCount, $list->whatsapp_name);
            $objPHPExcel->getActiveSheet()->SetCellValue('U' . $rowCount, $list->present_activity);
            $objPHPExcel->getActiveSheet()->SetCellValue('V' . $rowCount, $list->fil_name);
            $objPHPExcel->getActiveSheet()->SetCellValue('W' . $rowCount, $list->fil_vatani);
            $objPHPExcel->getActiveSheet()->SetCellValue('X' . $rowCount, $list->file_name);
            $objPHPExcel->getActiveSheet()->SetCellValue('Y' . $rowCount, $list->created_date);
            $objPHPExcel->getActiveSheet()->SetCellValue('Z' . $rowCount, $list->updated_date);
            $objPHPExcel->getActiveSheet()->SetCellValue('AA' . $rowCount, $list->city);
            $objPHPExcel->getActiveSheet()->SetCellValue('AB' . $rowCount, $list->country);

            $objPHPExcel->getActiveSheet()->setCellValueExplicit('H' . $rowCount, $list->age, PHPExcel_Cell_DataType::TYPE_NUMERIC);

            $objPHPExcel->getActiveSheet()->setCellValueExplicit('N' . $rowCount, $list->mobile_no, PHPExcel_Cell_DataType::TYPE_STRING);

            $rowCount++;
        }

        foreach ($objPHPExcel->getActiveSheet()->getColumnIterator() as $column) 
        {
            $objPHPExcel->getActiveSheet()->getColumnDimension($column->getColumnIndex())->setAutoSize(true);
        }

        $filename = "Family_Members_" . date("Y-m-d-H-i-s") . ".xls";

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        ob_clean();
        $objWriter->save('php://output');
    }

    public function view_pfc_messages()
    {
        $data['module'] = 'unity_family/pfc_messages';
        $data['current_page'] = "unity_family";
        $data['module_title'] = "Family Messages";
        $data['page_title'] = CLIENT_NAME . " - Family Messages";

        $this->load->view('index', $data);
    }

    public function lists_pfc_messages()
    {
        $result['status'] = TRUE;
        $result['data'] = $this->landmark_model->get_pfc_messages();

        echo json_encode($result);
    }
}
