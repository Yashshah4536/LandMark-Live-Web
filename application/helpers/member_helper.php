<?php

function get_member_listing($pfc_no)
{
    $CI = &get_instance();
    
    $CI->load->model('Api_Model', 'api_model');
    if ($pfc_no > 10000)
    {
        $user_details = $CI->api_model->get_non_pfc_user_details($pfc_no);
        $member_details = $CI->api_model->get_non_pfc_member_details($pfc_no);
        $cnt = 0;
        $user_details->file_name = NON_PFC_USER_URL . $user_details->file_name;
        foreach ($member_details as $member)
        {
            $member_details[$cnt]->file_name = NON_PFC_USER_URL . $member->file_name;
            $member_details[$cnt]->age = get_age($member->bdate);
            $cnt++;
        }
        $user_details->members = $member_details;
    }
    else
    {
        $user_details = $CI->api_model->get_pfc_user_details($pfc_no);
        $member_details = $CI->api_model->get_pfc_member_details($pfc_no);
        $cnt = 0;
        foreach ($member_details as $member)
        {
            $member_details[$cnt]->age = get_age($member->birthdate);
            $cnt++;
        }
        $user_details->members = $member_details;
    }

    $result['status'] = true;
    $result['message'] = "Non PFC user & their member details ";
    $result['data'] = $user_details;
    return $result;
}
