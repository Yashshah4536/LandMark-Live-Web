<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Import_data extends CI_Controller
{

    var $created_date = "";

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Cron_Model', 'cron_model');
				$this->load->model('Api_Model', 'api_model');
        $this->load->model('Common_Model', 'common_model');
        $this->created_date = date('Y-m-d H:i:s');
    }

    /*public function add_registered_pfc_nos()
    {
        $pfc_nos = $this->cron_model->get_all_registered_pfc();

        foreach ($pfc_nos as $pfc_no)
        {
            $pfc_no = $pfc_no->pfc_no;
            // insert data in registered pfc no table if not already inserted. 
            $this->add_registered_pfc($pfc_no);
            $family_details = $this->cron_model->get_family_details($pfc_no);

            $mobile_nos = $family_details['FamilyMobileNos'];
            $emails = $family_details['FamilyEmailIds'];
            $family_members = $family_details['FamilyMembers'];

            // ADD DETAILS TO MASTER TABLE IF ALREADY INSERTED UPDATE THE DATA. 
            $this->add_pfc_details($family_details, $pfc_no);

            $this->add_pfc_mobile_nos($mobile_nos, $pfc_no);

            $this->add_pfc_emails($emails, $pfc_no);

            $this->add_family_members($family_members, $pfc_no);
        }
    }*/

    /*public function add_registered_pfc($pfc_no)
    {
        $is_pfc_exists = $this->cron_model->check_registered_pfc($pfc_no);
        if (!$is_pfc_exists)
        {
            $params = array();
            $params['pfc_no'] = $pfc_no;
            $params['created_date'] = $this->created_date;
            $table_name = "tbl_registered_pfc_nos";
            $pfc_id = $this->common_model->insert_data($table_name, $params);
        }
    }*/

    public function add_pfc_details($family_details, $pfc_no)
    {
        $params = array();
        $params['pfc_no'] = $pfc_no;
        $params['vatani'] = $family_details['Vatni'];
        $params['sampraday'] = $family_details['Sampraday'];
        $params['gachchh'] = $family_details['Gachchh'];
        $params['first_name'] = $family_details['FirstName'];
        $params['middle_name'] = $family_details['MiddleName'];
        $params['grand_father_name'] = $family_details['GrandFatherName'];
        $params['family_surname'] = $family_details['FamilySurname'];
        $params['postal_surname'] = $family_details['PostalSurname'];
        $params['nick_name'] = $family_details['Nickname'];
        $params['address1'] = $family_details['Address1'];
        $params['address2'] = $family_details['Address2'];
        $params['address3'] = $family_details['Address3'];
        $params['sub_city'] = $family_details['SubCity'];
        $params['city'] = $family_details['City'];
        $params['state'] = $family_details['State'];
        $params['pincode'] = $family_details['Pincode'];
        $params['country'] = $family_details['Country'];
        $table_name = "master_pfc_details";

        // check if pfc details are already inserted or no
        $check_master_pfc_details = $this->cron_model->master_pfc_details($pfc_no);
        if (empty($check_master_pfc_details))
        {
            $params['created_date'] = $this->created_date;
            $id = $this->common_model->insert_data($table_name, $params);
        }
        else
        {
            $params['updated_date'] = $this->created_date;
            $where = array('pfc_no' => $check_master_pfc_details->pfc_no);
            $this->common_model->update_records($table_name, $params, $where);
        }
    }

    public function add_pfc_mobile_nos($mobile_nos, $pfc_no)
    {
        foreach ($mobile_nos as $mobile_no)
        {
            $params = array();
            $params['pfc_no'] = $pfc_no;
            $params['mobile_name'] = $mobile_no['MobileName'];
            $params['mobile_no'] = $mobile_no['MobileNo'];
            $params['whatsapp'] = $mobile_no['Whatsapp'];
            $table_name = "master_pfc_mobile_no";

            $check_master_mobile_no = $this->cron_model->master_mobile_no($pfc_no, $mobile_no['MobileNo']);
            if (empty($check_master_mobile_no))
            {
                $params['created_date'] = $this->created_date;
                $id = $this->common_model->insert_data($table_name, $params);
            }
            else
            {
                $params['updated_date'] = $this->created_date;
                $where = array('id' => $check_master_mobile_no->id);
                $this->common_model->update_records($table_name, $params, $where);
            }
        }
    }

    public function add_pfc_emails($emails, $pfc_no)
    {
        foreach ($emails as $email)
        {
            $params = array();
            $params['pfc_no'] = $pfc_no;
            $params['email_name'] = $email['EmailName'];
            $params['email_address'] = $email['EmailAddress'];
            $table_name = "master_pfc_emails";
            $id = $this->common_model->insert_data($table_name, $params);

            $check_master_api_emails = $this->cron_model->master_emails($pfc_no, $email['EmailAddress']);
            if (empty($check_master_api_emails))
            {
                $params['created_date'] = $this->created_date;
                $id = $this->common_model->insert_data($table_name, $params);
            }
            else
            {
                $params['updated_date'] = $this->created_date;
                $where = array('id' => $check_master_api_emails->id);
                $this->common_model->update_records($table_name, $params, $where);
            }
        }
    }

    public function add_family_members($family_members, $pfc_no)
    {
        $params = array();
        $params = array("is_exists" => "0");
        $where = array("pfc_no" => $pfc_no);
        $table_name = "master_family_details";
        $this->common_model->update_records($table_name, $params, $where);

        foreach ($family_members as $member)
        {
            $params = array();
            $params['pfc_no'] = $pfc_no;
            $params['first_name'] = $member['FirstName'];
            $params['middle_name'] = $member['MiddleName'];
            $params['family_surname'] = $member['FamilySurname'];
            $params['relation_with_head'] = $member['RelationWithHead'];
            $params['marital_status'] = $member['MaritalStatus'];
            $params['birthdate'] = convert_date_ymd($member['DateofBirth']);
            $params['blood_group'] = $member['BloodGroup'];
            $params['degree'] = $member['Degree'];
            $params['study_detail'] = $member['StudyDetail'];
            $params['mobile_no'] = $member['MobileNo'];
            $params['gender'] = $member['Gender'];
            $params['death_date'] = $member['DeathDate'];
            $params['whatsapp'] = $member['Whatsapp'];
            $params['present_activity'] = $member['PresentActivity'];
            $params['fil_name'] = $member['FatherInLawName'];
            $params['fil_vatani'] = $member['FatherInLawVatni'];
            $params['photo_url'] = $member['Photo'];
            $table_name = "master_family_details";

            $check_master_api_family_members = $this->cron_model->master_family_details($pfc_no, $member['FirstName'], $member['MiddleName'], $member['FamilySurname']);
            if (empty($check_master_api_family_members))
            {
                $params['created_date'] = $this->created_date;
                $id = $this->common_model->insert_data($table_name, $params);
            }
            else
            {
                $params['is_exists'] = 1;
                $params['updated_date'] = $this->created_date;
                $where = array('id' => $check_master_api_family_members->id);
                $this->common_model->update_records($table_name, $params, $where);
            }
        }
    }

    public function assign_member_id()
    {
        $members = $this->cron_model->get_request_members();
        foreach ($members as $member)
        {
            $member_id = $this->cron_model->get_member_id($member->member_name, $member->pfc_no);
            if ($member_id > 0)
            {
                $params = array('member_id' => $member_id);
                $where = array("id" => $member->id);
                $table_name = "tbl_requests_members";
                $this->common_model->update_records($table_name, $params, $where);
            }

            echo "<br/>Req " . $member->id . " pfc_no " . $member->pfc_no . " name " . $member->member_name . " " . $member_id;
        }
    }

    public function assign_member_id_medical()
    {
        $members = $this->cron_model->get_request_members_medical();
        foreach ($members as $member)
        {
            $member_id = $this->cron_model->get_member_id($member->member_name, $member->pfc_no);
            if ($member_id > 0)
            {
                $params = array('member_id' => $member_id);
                $where = array("id" => $member->id);
                $table_name = "tbl_medical_requests";
                $this->common_model->update_records($table_name, $params, $where);
            }

            echo "<br/>Req " . $member->id . " pfc_no " . $member->pfc_no . " name " . $member->member_name . " " . $member_id;
        }
    }

    public function assign_member_name_medical()
    {
        $members = $this->cron_model->get_request_members_medical();
        foreach ($members as $member)
        {
            $member_name = $this->cron_model->get_member_name($member->member_id, $member->pfc_no);
            if ($member_name != '')
            {
                $params = array('member_name' => $member_name);
                $where = array("id" => $member->id);
                $table_name = "tbl_medical_requests";
                $this->common_model->update_records($table_name, $params, $where);
            }

            echo "<br/>Req " . $member->id . " pfc_no " . $member->pfc_no . " id " . $member->member_id . " " . $member_name;
        }
    }

    public function assign_member_id_medical_insurance()
    {
        $members = $this->cron_model->get_request_members_medical_insurance();
        foreach ($members as $member)
        {
            $member_id = $this->cron_model->get_member_id($member->member_name, $member->pfc_no);
            if ($member_id > 0)
            {
                $params = array('member_id' => $member_id);
                $where = array("id" => $member->id);
                $table_name = "tbl_medical_insurance";
                $this->common_model->update_records($table_name, $params, $where);
            }

            echo "<br/>Req " . $member->id . " pfc_no " . $member->pfc_no . " name " . $member->member_name . " " . $member_id;
        }
    }

    public function assign_member_id_education()
    {
        $members = $this->cron_model->get_request_members_education();
        foreach ($members as $member)
        {
            $member_name = $this->cron_model->get_member_name_old($member->member_name, $member->pfc_no);
            $member_id = $this->cron_model->get_member_id($member_name, $member->pfc_no);
            if ($member_id > 0)
            {
                $params = array('applicant_name' => $member_id);
                $where = array("id" => $member->id);
                $table_name = "tbl_education_requests";
                $this->common_model->update_records($table_name, $params, $where);
            }

            echo "<br/>Req " . $member->id . " pfc_no " . $member->pfc_no . " name " . $member_name . " " . $member_id;
        }
    }

    public function assign_member_id_hostel()
    {
        $members = $this->cron_model->get_request_members_hostel();
        foreach ($members as $member)
        {
            if ($member->member_name > 0)
            {
                $member_name = $this->cron_model->get_member_name_old($member->member_name, $member->pfc_no);
                $member_id = $this->cron_model->get_member_id($member_name, $member->pfc_no);
                if ($member_id > 0)
                {
                    $params = array('name' => $member_id);
                    $where = array("id" => $member->id);
                    $table_name = "tbl_hostel_requests";
                    $this->common_model->update_records($table_name, $params, $where);
                }

                echo "<br/>Req " . $member->id . " pfc_no " . $member->pfc_no . " name " . $member_name . " " . $member_id;
            }
        }
    }

    public function assign_member_id_loan()
    {
        $members = $this->cron_model->get_request_members_loan();
        foreach ($members as $member)
        {
            $member_id = $this->cron_model->get_member_id($member->member_name, $member->pfc_no);
            if ($member_id > 0)
            {
                $params = array('applicant_name' => $member_id);
                $where = array("id" => $member->id);
                $table_name = "tbl_sahyog_loan";
                $this->common_model->update_records($table_name, $params, $where);
            }
        }
    }

    public function assign_member_id_jobs()
    {
        $members = $this->cron_model->get_request_members_jobs();
        foreach ($members as $member)
        {
            if ($member->member_name > 0)
            {
                $member_name = $this->cron_model->get_member_name_old($member->member_name, $member->pfc_no);
                $member_id = $this->cron_model->get_member_id($member_name, $member->pfc_no);
                if ($member_id > 0)
                {
                    $params = array('name' => $member_id);
                    $where = array("id" => $member->id);
                    $table_name = "tbl_jobs";
                    $this->common_model->update_records($table_name, $params, $where);
                }

                echo "<br/>Req " . $member->id . " pfc_no " . $member->pfc_no . " name " . $member_name . " " . $member_id;
            }
        }
    }
		
		
    public function add_non_pfc_self_members()
    {
        $all_non_pfcs = $this->api_model->get_all_non_pfcs();
        foreach ($all_non_pfcs as $data)
        {
//SELECT non_pfc_no, name, mobile_no, birthdate, email, file_name, extension, device_type, device_id  FROM tbl_nopfc_sahyog_users
            $params = array();
            $params['name'] = $data->name;
            $params['non_pfc_no'] = $data->non_pfc_no;
            $params['relation'] = 6; // SELF
            $params['mobile_no'] = $data->mobile_no;
            $params['birthdate'] = $data->birthdate;
            $params['email'] = $data->email;
            $params['device_type'] = $data->device_type;
            $params['device_id'] = $data->device_id;
            $params['extension'] = $data->extension;
            $params['file_name'] = $data->filename;
            $params['created_date'] = date('Y-m-d H:i:s');
            $table_name = "tbl_nopfc_sahyog_members";
            $member_id = $this->common_model->insert_data($table_name, $params);
        }
    }

}
