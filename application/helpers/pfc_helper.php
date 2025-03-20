<?php

/*function add_registered_pfc($pfc_no)
{
    $created_date = date('Y-m-d H:i:s');
    $CI = &get_instance();
    $CI->load->model('Cron_Model', 'cron_model');
    $is_pfc_exists = $CI->cron_model->check_registered_pfc($pfc_no);
    if (!$is_pfc_exists)
    {
        $params = array();
        $params['pfc_no'] = $pfc_no;
        $params['created_date'] = $created_date;
        $table_name = "tbl_registered_pfc_nos";
        $pfc_id = $CI->common_model->insert_data($table_name, $params);

        $family_details = $CI->cron_model->get_family_details($pfc_no);
        $mobile_nos = $family_details['FamilyMobileNos'];
        $emails = $family_details['FamilyEmailIds'];
        $family_members = $family_details['FamilyMembers'];

        // ADD DETAILS TO MASTER TABLE IF ALREADY INSERTED UPDATE THE DATA. 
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
        $check_master_pfc_details = $CI->cron_model->master_pfc_details($pfc_no);
        if (empty($check_master_pfc_details))
        {
            $params['created_date'] = $created_date;
            $id = $CI->common_model->insert_data($table_name, $params);
        }
        else
        {
            $params['updated_date'] = $created_date;
            $where = array('pfc_no' => $check_master_pfc_details->pfc_no);
            $CI->common_model->update_records($table_name, $params, $where);
        }

        foreach ($mobile_nos as $mobile_no)
        {
            $params = array();
            $params['pfc_no'] = $pfc_no;
            $params['mobile_name'] = $mobile_no['MobileName'];
            $params['mobile_no'] = $mobile_no['MobileNo'];
            $params['whatsapp'] = $mobile_no['Whatsapp'];
            $table_name = "master_pfc_mobile_no";

            $check_master_mobile_no = $CI->cron_model->master_mobile_no($pfc_no, $mobile_no['MobileNo']);
            if (empty($check_master_mobile_no))
            {
                $params['created_date'] = $created_date;
                $id = $CI->common_model->insert_data($table_name, $params);
            }
            else
            {
                $params['updated_date'] = $created_date;
                $where = array('id' => $check_master_mobile_no->id);
                $CI->common_model->update_records($table_name, $params, $where);
            }
        }

        foreach ($emails as $email)
        {
            $params = array();
            $params['pfc_no'] = $pfc_no;
            $params['email_name'] = $email['EmailName'];
            $params['email_address'] = $email['EmailAddress'];
            $table_name = "master_pfc_emails";
            $id = $CI->common_model->insert_data($table_name, $params);

            $check_master_api_emails = $CI->cron_model->master_emails($pfc_no, $email['EmailAddress']);
            if (empty($check_master_api_emails))
            {
                $params['created_date'] = $created_date;
                $id = $CI->common_model->insert_data($table_name, $params);
            }
            else
            {
                $params['updated_date'] = $created_date;
                $where = array('id' => $check_master_api_emails->id);
                $CI->common_model->update_records($table_name, $params, $where);
            }
        }

        $params = array();
        $params = array("is_exists" => "0");
        $where = array("pfc_no" => $pfc_no);
        $table_name = "master_family_details";
        $CI->common_model->update_records($table_name, $params, $where);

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

            $check_master_api_family_members = $CI->cron_model->master_family_details($pfc_no, $member['FirstName'], $member['MiddleName'], $member['FamilySurname']);
            if (empty($check_master_api_family_members))
            {
                $params['created_date'] = $created_date;
                $id = $CI->common_model->insert_data($table_name, $params);
            }
            else
            {
                $params['is_exists'] = 1;
                $params['updated_date'] = $created_date;
                $where = array('id' => $check_master_api_family_members->id);
                $CI->common_model->update_records($table_name, $params, $where);
            }
        }
        return $pfc_id;
    }
    else
    {
        return 0;
    }
}*/

?>