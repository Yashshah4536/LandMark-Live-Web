<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Fe_darshika extends Front_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('Api_Model', 'api_model');
    }

    public function index()
    {
        $data['module'] = 'frontend/darshika/index';
        $data['module_title'] = "Darshika Book";
        $data['current_page'] = "darshika";
        $data['pfc_nos'] = get_all_pfc_nos();
        $data['first_names'] = get_all_first_names();
        $data['middle_names'] = get_all_middle_names();
        $data['family_surnames'] = get_all_family_surnames();
        $data['vatanis'] = get_all_vatani();
        $data['sub_cities'] = get_all_sub_cities();
        $data['cities'] = get_all_cities();
        $data['countries'] = get_all_countries();
        $this->load->view('frontend/index', $data);
    }

    public function get_all_data()
    {
        $result['status'] = true;
        $result['pfc_nos'] = get_all_pfc_nos();
        $result['first_names'] = get_all_first_names();
        $result['middle_names'] = get_all_middle_names();
        $result['family_surnames'] = get_all_family_surnames();
        $result['vatanis'] = get_all_vatani();
        $result['sub_cities'] = get_all_sub_cities();
        $result['cities'] = get_all_cities();
        $result['countries'] = get_all_countries();

        echo json_encode($result);
    }

    public function get_data()
    {
        $pfc_no = $this->input->post('ddlPFC');
        $first_name = $this->input->post('ddlFirstName');
        $middle_name = $this->input->post('ddlMiddleName');
        $family_surname = $this->input->post('ddlFamilySurname');
        $vatani = $this->input->post('ddlVatani');
        $sub_city = $this->input->post('ddlSubCity');
        $city = $this->input->post('ddlCity');
        $country = $this->input->post('ddlCountry');

        $details = $this->front_model->get_search_data($pfc_no, $first_name, $middle_name, $family_surname, $vatani, $sub_city, $city, $country);

        $pfc_nos = $first_names = $middle_names = $family_surnames = $vatanis = $sub_cities = $cities = $countries = array();

        foreach ($details as $detail)
        {
            array_push($pfc_nos, $detail->pfc_no);
            array_push($vatanis, $detail->vatani);

            if ($detail->first_name != '')
                array_push($first_names, $detail->first_name);

            if ($detail->middle_name != '')
                array_push($middle_names, $detail->middle_name);

            if ($detail->family_surname != '')
                array_push($family_surnames, $detail->family_surname);

            if ($detail->sub_city != '')
                array_push($sub_cities, $detail->sub_city);

            if ($detail->city != '')
                array_push($cities, $detail->city);

            if ($detail->country != '')
                array_push($countries, $detail->country);
        }

        $pfc_nos = array_unique($pfc_nos);
        $first_names = array_unique($first_names);
        $middle_names = array_unique($middle_names);
        $family_surnames = array_unique($family_surnames);
        $vatanis = array_unique($vatanis);
        $sub_cities = array_unique($sub_cities);
        $cities = array_unique($cities);
        $countries = array_unique($countries);

        sort($pfc_nos);
        sort($first_names);
        sort($middle_names);
        sort($family_surnames);
        sort($vatanis);
        sort($sub_cities);
        sort($cities);
        sort($countries);

        $result['status'] = true;
        $result['pfc_nos'] = $pfc_nos;
        $result['first_names'] = $first_names;
        $result['middle_names'] = $middle_names;
        $result['family_surnames'] = $family_surnames;
        $result['vatanis'] = $vatanis;
        $result['sub_cities'] = $sub_cities;
        $result['cities'] = $cities;
        $result['countries'] = $countries;

        echo json_encode($result);
    }

    public function search()
    {
        $pfc_no = $this->input->post('ddlPFC');
        $first_name = $this->input->post('ddlFirstName');
        $middle_name = $this->input->post('ddlMiddleName');
        $family_surname = $this->input->post('ddlFamilySurname');
        $vatani = $this->input->post('ddlVatani');
        $sub_city = $this->input->post('ddlSubCity');
        $city = $this->input->post('ddlCity');
        $country = $this->input->post('ddlCountry');

        $details = $this->front_model->get_search_result($pfc_no, $first_name, $middle_name, $family_surname, $vatani, $sub_city, $city, $country);

        foreach ($details as $detail)
        {
            if ($detail->file_name != '')
            {
                $detail->file_name = USER_FILES_URL . $detail->file_name;
            }
        }

        header("Cache-Control: private, max-age=0");
        header("Expires: -1");

        $data['module'] = 'frontend/darshika/search_result';
        $data['module_title'] = "Darshika Book";
        $data['current_page'] = "darshika";
        $data['details'] = $details;
        $this->load->view('frontend/index', $data);
    }

    public function vastipatrak($pfc_no)
    {
        $pfc_details = $this->front_model->get_pfc_details($pfc_no);
        $details = $this->front_model->get_family_members($pfc_no);
        $cnt = 0;
        foreach ($details as $detail)
        {
            if (strtolower($detail->relation) == 'self')
            {
                $details[$cnt]->address = $pfc_details->address1 . ' ' . $pfc_details->address2 . ' ' . $pfc_details->address3 . ' ' . $pfc_details->sub_city . ' ' . $pfc_details->city . ' - ' . $pfc_details->pincode;

                $details[$cnt]->vatani = $pfc_details->vatani;
            }

            if ($detail->file_name != NULL || $detail->file_name != "")
            {
                $details[$cnt]->file_name = USER_FILES_URL . $detail->file_name;
            }

            $details[$cnt]->age = get_age($detail->actual_birthdate);
            $cnt++;
        }
        $data['module'] = 'frontend/darshika/vastipatrak';
        $data['module_title'] = "Darshika Book";
        $data['current_page'] = "darshika";
        $data['details'] = $details;
        $this->load->view('frontend/index', $data);
    }

    public function add_family()
    {
        $data['module'] = 'frontend/darshika/add_family';
        $data['module_title'] = "Add Family";
        $data['current_page'] = "darshika";
        $data['vatanis'] = get_all_vatani();
        $data['sampradays'] = get_all_sampraday();
        $data['gachchhs'] = get_all_gachchh();
        $data['relations'] = get_all_relations();
        $data['family_surnames'] = get_all_family_surnames();
        $data['marital_status'] = ['Unmarried', 'Married', 'Separate', 'Divorce', 'Widower', 'Widow'];
        $data['blood_groups'] = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-', "Don't Know"];
        $data['degrees'] = ['Post Graduate', 'Graduate', 'HSC (12th Std)', 'SSC (10th Std)', 'Below SSC', 'Yet to Begin', 'IlLiterate'];
        $data['genders'] = [['M','Male'], ['F','Female']];
        $this->load->view('frontend/index', $data);   
    }

    public function modification_login()
    {
        $data['module'] = 'frontend/darshika/modification_login';
        $data['module_title'] = "Darshika Modification Request";
        $data['current_page'] = "darshika";
        $this->load->view('frontend/index', $data);   
    }

    public function merge_family_login()
    {
        $data['module'] = 'frontend/darshika/merge_family_login';
        $data['module_title'] = "Merge Family Request";
        $data['current_page'] = "darshika";
        $this->load->view('frontend/index', $data);   
    }

    public function split_family_login()
    {
        $data['module'] = 'frontend/darshika/split_family_login';
        $data['module_title'] = "Split Family Request";
        $data['current_page'] = "darshika";
        $this->load->view('frontend/index', $data);   
    }

    public function edit_family()
    {
        $pfc_no = $this->session->userdata['PFC_NO_MOD'];

        if (is_request_exists_for_pfc($pfc_no))
        {
            redirect(SITE_URL . "social/darshika");
        }

        if ($pfc_no != '')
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
                $cnt++;
            }

            $result['module'] = 'frontend/darshika/edit_family';
            $result['current_page'] = "darshika";
            $result['vatanis'] = get_all_vatani();
            $result['sampradays'] = get_all_sampraday();
            $result['gachchhs'] = get_all_gachchh();
            $result['family_surnames'] = get_all_family_surnames();
            $result['pfc_details'] = $pfc_details;
            $result['family_members'] = $family_members;
            $result['pfc_no'] = $pfc_no;

            $this->load->view('frontend/index', $result);
        }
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

    public function add_member($pfc_no)
    {
        $result['module'] = 'frontend/darshika/add_member';
        $result['pfc_no'] = $pfc_no;
        $result['member_orders'] = get_member_orders($pfc_no);
        $result['relations'] = get_all_relations();
        $result['family_surnames'] = get_all_family_surnames();
        $result['marital_status'] = ['Unmarried', 'Married', 'Separate', 'Divorce', 'Widower', 'Widow'];
        $result['blood_groups'] = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-', "Don't Know"];
        $result['degrees'] = ['Post Graduate', 'Graduate', 'HSC (12th Std)', 'SSC (10th Std)', 'Below SSC', 'Yet to Begin', 'IlLiterate'];
        $result['genders'] = [['M','Male'], ['F','Female']];

        $this->load->view('frontend/index', $result);
    }

    public function edit_member($pfc_no, $member_id)
    {
        if (is_member_request_exists($pfc_no, $member_id))
        {
            redirect(SITE_URL . "social/darshika/edit_family");
        }

        $family_details = $this->front_model->get_family_member_details($pfc_no, $member_id);        
        if ($family_details->file_name != NULL || $family_details->file_name != "")
        {
            $family_details->file_name = USER_FILES_URL . $family_details->file_name;
        }

        $result['module'] = 'frontend/darshika/edit_member';
        $result['family_details'] = $family_details;
        $result['pfc_no'] = $pfc_no;
        $result['relations'] = get_all_relations();
        $result['family_surnames'] = get_all_family_surnames();
        $result['marital_status'] = ['Unmarried', 'Married', 'Separate', 'Divorce', 'Widower', 'Widow'];
        $result['blood_groups'] = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-', "Don't Know"];
        $result['degrees'] = ['Post Graduate', 'Graduate', 'HSC (12th Std)', 'SSC (10th Std)', 'Below SSC', 'Yet to Begin', 'IlLiterate'];
        $result['genders'] = [['M','Male'], ['F','Female']];

        $this->load->view('frontend/index', $result);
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
        $result['message'] = "Request added successfully. Please click Final Submit button for confirmation of all changes.";

        echo json_encode($result);
    }

    public function save_new_member()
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

        $table_name = "master_family_details_tmp";
        $this->common_model->insert_data($table_name, $params);

        $result['status'] = TRUE;
        $result['message'] = "Request added successfully. Please click Final Submit button for confirmation of all changes.";

        echo json_encode($result);
    }

    public function final_submit()
    {
        $pfc_no = $this->input->post('pfc_no');

        if (is_request_exists($pfc_no))
        {
            $this->front_model->final_submit($pfc_no);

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
            $result['message'] = "All requests have been added successfully.";

            send_sms_new_request("unity_tasks", $pfc_no, "Family Modification", "", "", "");

            $this->session->unset_userdata('PFC_NO_MOD');
            $this->session->unset_userdata('PFC_NO_APP');
        }
        else
        {
            $result['status'] = FALSE;
            $result['message'] = "There are no requests to confirm.";
        }

        echo json_encode($result);
    }

    public function get_family_members()
    {
        $pfc_no = $this->input->post('pfc_no');

        $family_members = $this->front_model->get_family_members($pfc_no);        

        $result['status'] = TRUE;
        $result['data'] = $family_members;

        echo json_encode($result);
    }

    public function merge_family()
    {
        $src_pfc_no = $this->session->userdata['SRC_PFC_NO'];
        $dest_pfc_no = $this->session->userdata['DEST_PFC_NO'];

        if ($src_pfc_no != '' && $dest_pfc_no != '')
        {
            $data['module'] = 'frontend/darshika/merge_family';
            $data['current_page'] = "darshika";
            $data['src_pfc_no'] = $src_pfc_no;
            $data['dest_pfc_no'] = $dest_pfc_no;
            $data['src_family_members'] = $this->front_model->get_family_members($src_pfc_no);
            $data['dest_family_members'] = $this->front_model->get_family_members($dest_pfc_no);
            $data['module_title'] = "Merge Family";
            $data['page_title'] = CLIENT_NAME . " - Merge Family";

            $this->load->view('frontend/index', $data);
        }
    }

    public function add_merge_family($src_pfc_no, $dest_pfc_no)
    {
        $member_orders = get_orders($src_pfc_no, $dest_pfc_no);

        $cnt = 0;
        $family_members = array();

        $dest_family_members = $this->front_model->get_family_members($dest_pfc_no);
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

        $src_family_members = $this->front_model->get_family_members($src_pfc_no);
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

        $data['module'] = 'frontend/darshika/add_merge_family';
        $data['current_page'] = "darshika";
        $data['src_pfc'] = $src_pfc_no;
        $data['dest_pfc'] = $dest_pfc_no;
        $data['family_members'] = $family_members;
        $data['member_orders'] = $member_orders;
        $data['relations'] = get_all_relations();
        $data['module_title'] = "Merge Family";
        $data['page_title'] = CLIENT_NAME . " - Merge Family";

        $this->load->view('frontend/index', $data);
    }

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

    /*public function add_merge_family($src_pfc_no, $dest_pfc_no, $id, $display_order)
    {
        $member_orders = $this->session->userdata['member_orders'];
        
        if ($id == '' && $display_order == '')
        {
            $member_orders = get_orders($src_pfc_no, $dest_pfc_no);
        }

        if ($id != '' && $display_order != '')
        {
            $member_orders = update_member_orders($member_orders, $id, $display_order);
        }

        $cnt = 0;

        $dest_family_members = $this->front_model->get_family_members($dest_pfc_no);
        foreach ($dest_family_members as $family_member)
        {
            if ($family_member->file_name != NULL || $family_member->file_name != "")
            {
                $family_member->file_name = USER_FILES_URL . $family_member->file_name;
            }

            $family_member->display_order = $member_orders[$cnt]->display_order;
            $cnt++;
        }

        $src_family_members = $this->front_model->get_family_members($src_pfc_no);
        foreach ($src_family_members as $family_member)
        {
            if ($family_member->file_name != NULL || $family_member->file_name != "")
            {
                $family_member->file_name = USER_FILES_URL . $family_member->file_name;
            }

            $family_member->display_order = $member_orders[$cnt]->display_order;
            $cnt++;
        }

        $_SESSION['member_orders'] = $member_orders;

        $data['module'] = 'frontend/darshika/add_merge_family';
        $data['current_page'] = "darshika";
        $data['src_pfc'] = $src_pfc_no;
        $data['dest_pfc'] = $dest_pfc_no;
        $data['src_pfc_members'] = $src_family_members;
        $data['dest_pfc_members'] = $dest_family_members;
        $data['member_orders'] = $member_orders;
        $data['relations'] = get_all_relations();
        $data['module_title'] = "Merge Family";
        $data['page_title'] = CLIENT_NAME . " - Merge Family";

        $this->load->view('frontend/index', $data);
    }*/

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

        $dest_family_members = $this->front_model->get_family_members($dest_pfc_no);
        $src_family_members = $this->front_model->get_family_members($src_pfc_no);        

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

            $this->session->unset_userdata('SRC_PFC_NO');
            $this->session->unset_userdata('DEST_PFC_NO');
            $this->session->unset_userdata('PFC_NO_APP');

            $result['status'] = TRUE;
            $result['message'] = "Request added successfully.";
        }
        else
        {
            $result['status'] = FALSE;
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
        $pfc_no = $this->session->userdata['PFC_NO_MOD'];

        $data['module'] = 'frontend/darshika/split_family';
        $data['current_page'] = "darshika";
        $data['pfc_no'] = $pfc_no;
        $data['family_members'] = $this->front_model->get_family_members($pfc_no);
        $data['module_title'] = "Split Family";
        $data['page_title'] = CLIENT_NAME . " - Split Family";

        $this->load->view('frontend/index', $data);
    }

    public function add_split_family($pfc_no, $ids)
    {
        $pfc_details = $this->front_model->get_pfc_details($pfc_no);        
        $pfc_details->landline_numbers = $this->front_model->get_landline_numbers($pfc_no);
        $pfc_details->mobile_numbers = $this->front_model->get_mobile_numbers($pfc_no);
        $pfc_details->emails = $this->front_model->get_emails($pfc_no);

        $selected_ids = explode(",", str_replace("|", ",", urldecode($ids)));

        $new_members = array();

        foreach ($selected_ids as $id)
        {
            $member_details = $this->front_model->get_family_member_details($pfc_no, $id);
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

        $data['module'] = 'frontend/darshika/add_split_family';
        $data['current_page'] = "darshika";
        $data['module_title'] = "Add Split Family";
        $data['page_title'] = CLIENT_NAME . " - Add Split Family";
        $data['pfc_details'] = $pfc_details;
        $data['members'] = $new_members;
        $data['pfc_no'] = $pfc_no;
        $data['relations'] = get_all_relations();
        $data['vatanis'] = get_all_vatani();
        $data['sampradays'] = get_all_sampraday();
        $data['gachchhs'] = get_all_gachchh();
        $data['family_surnames'] = get_all_family_surnames();

        $this->load->view('frontend/index', $data);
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

        $this->session->unset_userdata('PFC_NO_MOD');
        $this->session->unset_userdata('PFC_NO_APP');

        $result['status'] = TRUE;
        $result['message'] = "Request added successfully. ";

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

        $this->session->unset_userdata('PFC_NO_APP');

        $result['status'] = TRUE;
        $result['current_page'] = "darshika";
        $result['message'] = "Request added successfully.";

        echo json_encode($result);
    }

    public function convert_to_array($string)
    {
        $array = array();

        if ($string != '')
        {
            $one=explode("\n",$string);            
            foreach ($one as $item)
            {
                if ($item != NULL)
                    $array[] = explode("|",$item);
            }
        }

        return $array;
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

    public function insert_pfc_requests_ms($src_pfc_no, $dest_pfc_no)
    {
        $params['source_pfc'] = $src_pfc_no;
        $params['destination_pfc'] = $dest_pfc_no;
        $params['created_date'] = date('Y-m-d H:i:s');

        $table_name = "tbl_pfc_requests_ms";
        return $this->common_model->insert_data($table_name, $params);
    }

    public function insert_family_details_ms($request_id, $member_id, $pfc_no, $relation, $order)
    {
        $params['request_id'] = $request_id;
        $params['member_id'] = $member_id;
        $params['pfc_no'] = $pfc_no;
        $params['relation'] = $relation;
        $params['display_order'] = $order;        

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

        $table_name = "master_pfc_details_tmp";
        return $this->common_model->insert_data($table_name, $params);
    }

    public function insert_pfc_landline_no_tmp($pfc_id, $data)
    {
        foreach ($data as $landline)
        {            
            $params['pfc_no'] = $pfc_id;
            $params['landline_name'] = $landline[0];
            $params['landline_no'] = $landline[1];
            $params['pfc_exists'] = 0;
            $params['created_date'] = date('Y-m-d H:i:s');

            $table_name = "master_pfc_landline_no_tmp";
            $this->common_model->insert_data($table_name, $params);
        }
    }

    public function insert_pfc_mobile_no_tmp($pfc_id, $data)
    {
        foreach ($data as $mobile)
        {            
            $params['pfc_no'] = $pfc_id;
            $params['mobile_name'] = $mobile[0];
            $params['mobile_no'] = $mobile[1];
            $params['send_sms'] = $mobile[2] == 'Yes' ? 1 : 0;
            $params['whatsapp'] = $mobile[3] == 'Yes' ? 1 : 0;
            $params['pfc_exists'] = 0;
            $params['created_date'] = date('Y-m-d H:i:s');

            $table_name = "master_pfc_mobile_no_tmp";
            $this->common_model->insert_data($table_name, $params);
        }
    }

    public function insert_pfc_emails_tmp($pfc_id, $data)
    {
        foreach ($data as $email)
        {            
            $params['pfc_no'] = $pfc_id;
            $params['email_name'] = $email[0];
            $params['email_address'] = $email[1];
            $params['send_email'] = $email[2];
            $params['pfc_exists'] = 0;
            $params['created_date'] = date('Y-m-d H:i:s');

            $table_name = "master_pfc_emails_tmp";
            $this->common_model->insert_data($table_name, $params);
        }
    }

    public function check_member_request()
    {
        $pfc_no = $this->input->post('pfc_no');
        $member_id = $this->input->post('member_id');

        if (is_member_request_exists($pfc_no, $member_id))
        {        
            $result['status'] = FALSE;
            $result['current_page'] = "darshika";
            $result['message'] = "Request already exists for this member.";
        }
        else
        {
            $result['status'] = TRUE;
            $result['current_page'] = "darshika";
        }

        echo json_encode($result);
    }
}
