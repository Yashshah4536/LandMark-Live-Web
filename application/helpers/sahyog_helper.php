<?php

function add_sahyog_request($data)
{
    $CI = &get_instance();
    $CI->load->model('Api_Model', 'api_model');
    $CI->load->model('Common_Model', 'common_model');

    if (empty($data))
    {
        $result['status'] = false;
        $result['message'] = "Input Data is empty.";

        return $result;
    }

    $request_id = $data->request_id;
    $pfc_no = $data->pfc_no;
    $remarks = $data->remarks;
    $requested_by = $data->requested_by;
    $renewal = $data->renewal;

    $head_details = $data->head_details;
    $members = $data->member_list;
    $bank_details = $data->bank_details;

    if ($renewal == 1)
    {
        return manage_sahyog_renewal($data);
    }

    if (empty($members))
    {
        $result['status'] = false;
        $result['message'] = "No member request for renewal.";

        return $result;
    }

    if (empty($request_id))
    {
        $current_date = date('Y-m-d');
        $renewal_date = date('Y-m-d', strtotime("last day of december"));

        if (date('m') == 12)
            $renewal_date = date('Y-m-d', strtotime("last day of december + 1 year"));

        $params = array();
        $params['pfc_no'] = $pfc_no;
        $params['status'] = 0;

        $params['application_date'] = $current_date;
        $params['renewal_date'] = $renewal_date;

        $params['created_by'] = $requested_by;
        $params['created_date'] = $current_date;
        
        $table_name = "tbl_sahyog_requests";
        $request_id = $CI->common_model->insert_data($table_name, $params);

        update_sahyog_bank_details_pfc($pfc_no, $requested_by);
        add_sahyog_bank_details($request_id, $requested_by, $pfc_no, $bank_details);

        add_sahyog_request_head_details($request_id, $requested_by, $pfc_no, $head_details);
        add_sahyog_request_members($request_id, $requested_by, $pfc_no, $members);

        $result['status'] = true;
        $result['message'] = "Your request added successfully.";

        send_sms_new_request("report", $pfc_no, "Sahyog", "", "", "");
    }
    else
    {
        $pfc_update = 1;

        add_sahyog_remarks($request_id, $requested_by, $pfc_no, $remarks);

        $sahyog_bank_details = $CI->api_model->get_sahyog_bank_details($request_id, $bank_details);
        if (!empty($sahyog_bank_details))   
        {
            $cheque_details = $bank_details->cheque_details;
            if ($cheque_details->is_changed == true)
            {
                unlink(SAHYOG_BANK_CHECK_PATH . $sahyog_bank_details->cheque_file_name);

                $file_data = base64_decode($cheque_details->file_data);

                $file_name = SAHYOG_BANK_CHECK_PATH . uniqid() . '.' . $cheque_details->file_extension;
                $success = file_put_contents($file_name, $file_data);

                $params = array();
                $params['cheque_file_name'] = $file_name;
                $params['updated'] = 0;
                $params['updated_by'] = $requested_by;
                $params['updated_date'] = date('Y-m-d H:i:s');

                $where = array("id" => $sahyog_bank_details->id);

                $table_name = "tbl_sahyog_request_bank_details";
                $CI->common_model->update_records($table_name, $params, $where);
            }
        }
        else
        {
            update_sahyog_bank_details($request_id, $requested_by);
            add_sahyog_bank_details($request_id, $requested_by, $pfc_no, $bank_details, $pfc_update);
        }

        // Change status to Closed for unchecked member requests
        update_sahyog_request_members($request_id, $requested_by, $pfc_no, $members, $pfc_update);

        // Add new member/category requests
        add_sahyog_request_members($request_id, $requested_by, $pfc_no, $members, $pfc_update);

        $result['status'] = true;
        $result['message'] = "Your request modified successfully.";

        send_sms_new_request("report", $pfc_no, "Sahyog", "", "", "");
    }

    return $result;
}

function get_sahyog_renew_details()
{
    $CI = &get_instance();

    $query = "SELECT *, DATE_FORMAT(renew_date, '%d/%m/%Y') as rdate FROM tbl_sahyog_renew";
    return $CI->common_model->executeQuery($query, TRUE);
}

function manage_sahyog_renewal($data)
{
    $CI = &get_instance();
    $CI->load->model('Api_Model', 'api_model');
    $CI->load->model('Common_Model', 'common_model');

    if (empty($data))
    {
        $result['status'] = false;
        $result['message'] = "Input Data is empty.";

        return $result;
    }

    $request_id = $data->request_id;
    $pfc_no = $data->pfc_no;
    $remarks = $data->remarks;
    $requested_by = $data->requested_by;

    $members = $data->member_list;
    $bank_details = $data->bank_details;

    if (empty($members))
    {
        $result['status'] = false;
        $result['message'] = "No member request for renewal.";

        return $result;
    }

    $sahyog_request = $CI->api_model->get_sahyog_request($request_id);

    if (!empty($sahyog_request))
    {
        $current_date = get_sahyog_renew_details()->renew_date;

        $params = array();
        $params['status'] = 0;
        $params['approved_by'] = NULL;
        $params['approved_date'] = NULL;
        $params['renewal_date'] = date('Y-m-d', strtotime(date("Y-m-d", strtotime($current_date)) . " + 1 year"));

        $params['updated_by'] = $requested_by;
        $params['updated_date'] = $current_date;

        $where = array("id" => $request_id);
        
        $table_name = "tbl_sahyog_requests";
        $CI->common_model->update_records($table_name, $params, $where);

        add_sahyog_remarks($request_id, $requested_by, $pfc_no, $remarks);

        $sahyog_bank_details = $CI->api_model->get_sahyog_bank_details($request_id, $bank_details);
        if (!empty($sahyog_bank_details))   
        {
            $cheque_details = $bank_details->cheque_details;
            if ($cheque_details->is_changed == true)
            {
                unlink(SAHYOG_BANK_CHECK_PATH . $sahyog_bank_details->cheque_file_name);

                $file_data = base64_decode($cheque_details->file_data);

                $file_name = SAHYOG_BANK_CHECK_PATH . uniqid() . '.' . $cheque_details->file_extension;
                $success = file_put_contents($file_name, $file_data);

                $params = array();
                $params['cheque_file_name'] = $file_name;
                $params['updated'] = 0;
                $params['updated_by'] = $requested_by;
                $params['updated_date'] = date('Y-m-d H:i:s');

                $where = array("id" => $sahyog_bank_details->id);

                $table_name = "tbl_sahyog_request_bank_details";
                $CI->common_model->update_records($table_name, $params, $where);
            }
        }
        else
        {
            update_sahyog_bank_details($request_id, $requested_by);
            add_sahyog_bank_details($request_id, $requested_by, $pfc_no, $bank_details);
        }

        // Change status to Closed for unchecked member requests
        update_sahyog_request_members($request_id, $requested_by, $pfc_no, $members);

        // Add new member/category requests
        add_sahyog_request_members($request_id, $requested_by, $pfc_no, $members, 0, 1);

        $result['status'] = true;
        $result['message'] = "Your request renewed successfully.";
    }

    return $result;
}

function add_sahyog_remarks($request_id, $requested_by, $pfc_no, $remarks)
{
    $CI = &get_instance();
    $CI->load->model('Common_Model', 'common_model');

    $params = array();
    $params['request_id'] = $request_id;
    $params['pfc_no'] = $pfc_no;
    $params['remarks'] = $remarks;
    $params['created_by'] = $requested_by;
    $params['created_date'] = date('Y-m-d H:i:s');

    $table_name = "tbl_sahyog_request_remarks";
    $CI->common_model->insert_data($table_name, $params);
}

function add_sahyog_bank_details($request_id, $requested_by, $pfc_no, $bank, $pfc_update = 0)
{
    $CI = &get_instance();
    $CI->load->model('Common_Model', 'common_model');

    $params = array();
    $params['request_id'] = $request_id;
    $params['pfc_no'] = $pfc_no;
    $params['bank_name'] = $bank->bank_name;
    $params['branch_name'] = $bank->branch_name;
    $params['ifsc_code'] = $bank->ifsc_code;
    $params['account_name'] = $bank->account_name;
    $params['account_no'] = $bank->account_no;

    $cheque_details = $bank->cheque_details;
    $file_data = base64_decode($cheque_details->file_data);

    $file_name = SAHYOG_BANK_CHECK_PATH . uniqid() . '.' . $cheque_details->file_extension;
    $success = file_put_contents($file_name, $file_data);

    $params['cheque_file_name'] = $file_name;
    $params['is_exists'] = 1;
    $params['status'] = ($pfc_update == 0) ? 1 : 0;

    $params['created'] = 0;
    $params['created_by'] = $requested_by;
    $params['created_date'] = date('Y-m-d H:i:s');

    $table_name = "tbl_sahyog_request_bank_details";
    $CI->common_model->insert_data($table_name, $params);

    if ($pfc_update == 1)
        update_sahyog_request($request_id, $requested_by);
}

function add_sahyog_request_head_details($request_id, $requested_by, $pfc_no, $head_details)
{
    $CI = &get_instance();
    $CI->load->model('Api_Model', 'api_model');
    $CI->load->model('Common_Model', 'common_model');

    if ($head_details)
    {
        $params = array();
        $params['request_id'] = $request_id;
        $params['pfc_no'] = $pfc_no;
        $params['income_type'] = $head_details->income_type;
        $params['earning_type'] = $head_details->earning_type;
        $params['company_name'] = $head_details->company_name;
        $params['designation'] = $head_details->designation;
        $params['profession'] = $head_details->profession;
        $params['monthly_income'] = $head_details->monthly_income;
        $params['created'] = 0;
        $params['created_by'] = $requested_by;
        $params['created_date'] = date('Y-m-d H:i:s');

        $table_name = "tbl_sahyog_request_head_details";
        $CI->common_model->insert_data($table_name, $params);

        log_sahyog_request_activity($params);
    }
}

function add_sahyog_request_members($request_id, $requested_by, $pfc_no, $members, $pfc_update = 0, $renewal = 0)
{
    $CI = &get_instance();
    $CI->load->model('Api_Model', 'api_model');
    $CI->load->model('Common_Model', 'common_model');

    foreach ($members as $member)
    {
        $member_id = $member->member_id;
        $category_list = $member->category_list;

        foreach ($category_list as $category)
        {
            $category_id = $category->category_id;

            $request_member = $CI->api_model->get_sahyog_request_member($request_id, $member_id, $category_id);
            $empty = empty($request_member->id);

            if (!$empty && $renewal == 1)
            {
                $params = array();
                $params['status'] = 5;
                $params['closed'] = 0;
                $params['closed_by'] = $requested_by;
                $params['closed_date'] = date('Y-m-d');
                
                $where = array("id" => $request_member->id);

                $table_name = "tbl_sahyog_request_members";
                $CI->common_model->update_records($table_name, $params, $where);

                $params = array();
                $params['request_id'] = $request_id;
                $params['pfc_no'] = $pfc_no;
                $params['member_id'] = $member_id;
                $params['category_id'] = $category_id;
                $params['status'] = 5;
                $params['created'] = 0;
                $params['created_by'] = $requested_by;
                $params['created_date'] = date('Y-m-d H:i:s');

                log_sahyog_request_activity($params);
            }

            if ($empty || $renewal == 1)
            {
                $params = array();
                $params['request_id'] = $request_id;
                $params['pfc_no'] = $pfc_no;
                $params['member_id'] = $member_id;
                $params['category_id'] = $category_id;
                $params['status'] = 0;
                $params['application_date'] = date('Y-m-d');
                $params['created'] = 0;
                $params['created_by'] = $requested_by;
                $params['created_date'] = date('Y-m-d H:i:s');

                $table_name = "tbl_sahyog_request_members";
                $CI->common_model->insert_data($table_name, $params);

                log_sahyog_request_activity($params);

                if ($pfc_update == 1)
                    update_sahyog_request($request_id, $requested_by);
            }
        }
    }
}

function update_sahyog_request($request_id, $requested_by)
{
    $CI = &get_instance();
    $CI->load->model('Common_Model', 'common_model');

    $params = array();
    $params['status'] = 0;
    $params['approved_by'] = NULL;
    $params['approved_date'] = NULL;
    $params['updated_by'] = $requested_by;
    $params['updated_date'] = date('Y-m-d');

    $where = array("id" => $request_id);
    
    $table_name = "tbl_sahyog_requests";
    $CI->common_model->update_records($table_name, $params, $where);
}

function update_sahyog_request_members($request_id, $requested_by, $pfc_no, $members, $pfc_update = 0)
{
    $CI = &get_instance();
    $CI->load->model('Api_Model', 'api_model');
    $CI->load->model('Common_Model', 'common_model');

    $request_members = $CI->api_model->get_sahyog_request_members_details($request_id);
    foreach ($request_members as $request_member) 
    {
        $member_id = $request_member->member_id;
        $category_id = $request_member->category_id;

        $exists = get_member_category_exists($members, $member_id, $category_id);
        if ($exists == 0)
        {
            $params = array();
            $params['status'] = -1;
            $params['updated_by'] = $requested_by;
            $params['updated_date'] = date('Y-m-d');
            
            $where = array("id" => $request_member->id);

            $table_name = "tbl_sahyog_request_members";
            $CI->common_model->update_records($table_name, $params, $where);

            $params = array();
            $params['request_id'] = $request_id;
            $params['pfc_no'] = $pfc_no;
            $params['member_id'] = $member_id;
            $params['category_id'] = $category_id;
            $params['status'] = -1;
            $params['created'] = 0;
            $params['created_by'] = $requested_by;
            $params['created_date'] = date('Y-m-d H:i:s');

            log_sahyog_request_activity($params);

            if ($pfc_update == 1)
                update_sahyog_request($request_id, $requested_by);
        }
    }
}

function get_member_category_exists($arrMembers, $member_id, $category_id)
{
    foreach ($arrMembers as $member)
    {
        $memberid = $member->member_id;
        $category_list = $member->category_list;

        foreach ($category_list as $category)
        {
            $categoryid = $category->category_id;
            if ($memberid == $member_id && $categoryid == $category_id)
                return 1;
        }
    }

    return 0;
}

function get_sahyog_requests($pfc_no)
{
    $CI = &get_instance();
    $CI->load->model('Api_Model', 'api_model');

    $sahyog_requests = $CI->api_model->get_sahyog_requests($pfc_no);
    foreach ($sahyog_requests as $sahyog_request) 
    {
        $request_id = $sahyog_request->id;

        $request_members = $CI->api_model->get_sahyog_request_members($request_id);
        foreach ($request_members as $request_member) 
        {
            $member_id = $request_member->member_id;

            $request_member->category_list = $CI->api_model->get_sahyog_request_member_categories($request_id, $member_id);
        }

        $sahyog_request->members = $request_members;
    }

    $result['status'] = true;
    $result['requests'] = $sahyog_requests;
    $result['message'] = "Data successfully received.";

    return $result;
}

function close_sahyog_request($request_id, $requested_by)
{
    $CI = &get_instance();
    $CI->load->model('Api_Model', 'api_model');

    $status_closed = 3;

    update_sahyog_members($request_id, $status_closed, 0, $requested_by);

    $params = array();
    $params['status'] = $status_closed;
    $params['closed_date'] = date('Y-m-d H:i:s');

    $where = array("id" => $request_id);

    $table_name = "tbl_sahyog_requests";
    $CI->common_model->update_records($table_name, $params, $where);

    $result['status'] = true;
    $result['message'] = "Sahyog Request closed successfully.";

    return $result;
}
