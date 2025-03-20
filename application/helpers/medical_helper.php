<?php

function add_request($data)
{
    $CI = &get_instance();
    $CI->load->model('Api_Model', 'api_model');
    $CI->load->model('Cron_Model', 'cron_model');

    if (empty($data))
    {
        $result['status'] = false;
        $result['message'] = "Input Data is empty.";

        echo json_encode($result);
        return;
    }

    $cnt_prescription_files = count($data->prescription_files['name']);
    $cnt_discharge_files = count($data->discharge_files['name']);
    $cnt_bill_files = count($data->bill_files['name']);
    $cnt_policy_files = count($data->policy_files['name']);

    $expense_type = $data->expense_type;

    $member_data_id_cnt = count($data->member_data_id);
    $member_data_amt_cnt = count($data->member_data_amt);

    if ($data->is_add == 1)
    {
        if ($expense_type == 0 || $expense_type == 3)
        {
            if ($cnt_prescription_files == 0 || $cnt_discharge_files == 0 || $cnt_bill_files == 0)
            {
                $result['status'] = false;
                $result['message'] = "Invalid Request. Valid files not found.";

                echo json_encode($result);
                return;
            }
        }
        else if ($expense_type == 2 || $expense_type == 4)
        {
            if ($cnt_prescription_files == 0 || $cnt_bill_files == 0)
            {
                $result['status'] = false;
                $result['message'] = "Invalid Request. Valid files not found.";

                echo json_encode($result);
                return;
            }
        }
        else if ($expense_type == 1)
        {
            if ($cnt_policy_files == 0)
            {
                $result['status'] = false;
                $result['message'] = "Invalid Request. Valid files not found.";

                echo json_encode($result);
                return;
            }
        }
    }

    if ($expense_type == 1)
    {
        if ($data->total_amount == 0)
        {
            $result['status'] = false;
            $result['message'] = "Insurance amount can not be zero.";

            echo json_encode($result);
            return;
        }
        else if ($member_data_id_cnt == 0 || $member_data_id_cnt != $member_data_amt_cnt)
        {
            $result['status'] = false;
            $result['message'] = "Please enter premium amount of atleast one member.";

            echo json_encode($result);
            return;
        }
    }

    if (!empty($data->bill_medical_amt) && count($data->bill_medical_amt) > 0)
    {
        $bill_amt = array_unique($data->bill_medical_amt);
        if (count($bill_amt) == 1 && $bill_amt[0] == 0)
        {
            $result['status'] = false;
            $result['message'] = "Bill amount can not be zero.";

            echo json_encode($result);
            return;
        }
    }

    $member_id = $CI->cron_model->get_member_id($data->member_name, $data->pfc_no);

    if ($data->is_add == 1)
    {
        $details = $CI->api_model->check_request_exists($data->pfc_no, $member_id, $data->expense_type);
        if (count($details) > 0)
        {
            $result['status'] = false;
            $result['message'] = "Your request for selected category already exists.";

            echo json_encode($result);
            return;
        }

        $table_name = "tbl_medical_requests";
        $params = array();
        $params['pfc_no'] = $data->pfc_no;
        $params['member_id'] = $member_id;
        $params['expense_type'] = $data->expense_type;
        $params['applicant_no'] = $data->applicant_no;
        $params['have_mediclaim'] = $data->have_mediclaim;
        $params['policy_date'] = $data->policy_date;
        $params['medical_amt'] = $data->medical_amt;
        $params['hospital_name'] = $data->hospital_name;
        $params['insurance_company'] = $data->insurance_company;
        $params['account_name'] = $data->account_name;
        $params['bank_name'] = $data->bank_name;
        $params['account_no'] = $data->account_no;
        $params['branch_name'] = $data->branch_name;
        $params['ifsc_code'] = $data->ifsc_code;
        $params["total_amount"] = $data->total_amount;
        $params["gst_amount"] = $data->gst_amount;
        $params["gross_total"] = $data->gross_total;
                
        $bill_file_id = $data->bill_file_id;
        $bill_medical_amt = $data->bill_medical_amt;

        $cnt_bank_files = count($data->bank_files['name']);
        $file_name = upload_image_news($data->bank_files, MEDICAL_CHECK_PATH, $cnt_bank_files);

        $params['check_file_name'] = $file_name['image'];
        $params['created_date'] = $data->created_date;
        $request_id = $CI->common_model->insert_data($table_name, $params);

        $result['request_id'] = $request_id;

        upload_medical_image($data->prescription_files, MEDICAL_FILES_PATH, $cnt_prescription_files, $request_id, 0, 0);

        upload_medical_image($data->discharge_files, MEDICAL_FILES_PATH, $cnt_discharge_files, $request_id, 1, 0);

        upload_medical_image($data->bill_files, MEDICAL_FILES_PATH, $cnt_bill_files, $request_id, 2, $bill_file_id, $bill_medical_amt);

        upload_medical_image($data->policy_files, MEDICAL_FILES_PATH, $cnt_policy_files, $request_id, 3, 0);

        if ($member_data_id_cnt > 0 && $member_data_id_cnt == $member_data_amt_cnt)
        {
            for ($i=0; $i < $member_data_id_cnt; $i++) 
            {
                $member_data_id = $data->member_data_id[$i];
                $member_data_amt = $data->member_data_amt[$i];

                $params = array();
                $params['pfc_no'] = $data->pfc_no;
                $params['member_id'] = $member_data_id;
                $params['insurance_amount'] = $member_data_amt;
                $params["request_id"] = $request_id;
                $params["created_by"] = $data->created_by;
                $params['created_date'] = $data->created_date;

                $table_name = "tbl_medical_insurance";
                $CI->common_model->insert_data($table_name, $params);
            }
        }

        send_sms_new_request("medical", $data->pfc_no, "Medical", get_expense_type($data->expense_type), "", "");
    }
    else
    {
        $table_name = "tbl_medical_requests";
        $params = array();

        $params['applicant_no'] = $data->applicant_no;
        $params['have_mediclaim'] = $data->have_mediclaim;
        $params['policy_date'] = $data->policy_date;
        $params['medical_amt'] = $data->medical_amt;
        $params['hospital_name'] = $data->hospital_name;
        $params['insurance_company'] = $data->insurance_company;
        $params['account_name'] = $data->account_name;
        $params['bank_name'] = $data->bank_name;
        $params['account_no'] = $data->account_no;
        $params['branch_name'] = $data->branch_name;
        $params['ifsc_code'] = $data->ifsc_code;
        $params["total_amount"] = $data->total_amount;
        $params["gst_amount"] = $data->gst_amount;
        $params["gross_total"] = $data->gross_total;
        
        $bill_file_id = $data->bill_file_id;
        $bill_medical_amt = $data->bill_medical_amt;

        $request_id = $data->request_id;

        $cnt_bank_files = count($data->bank_files['name']);
        $file_name = upload_image_news($data->bank_files, MEDICAL_CHECK_PATH, $cnt_bank_files);

        $params['check_file_name'] = $file_name['image'];
        $params['updated_date'] = $data->created_date;

        $where = array('id' => $request_id);
        $id = $CI->common_model->update_records($table_name, $params, $where);

        upload_medical_image($data->prescription_files, MEDICAL_FILES_PATH, $cnt_prescription_files, $request_id, 0, 0);

        upload_medical_image($data->discharge_files, MEDICAL_FILES_PATH, $cnt_discharge_files, $request_id, 1, 0);

        upload_medical_image($data->bill_files, MEDICAL_FILES_PATH, $cnt_bill_files, $request_id, 2, $bill_file_id, $bill_medical_amt);

        upload_medical_image($data->policy_files, MEDICAL_FILES_PATH, $cnt_policy_files, $request_id, 3, 0);

        $cnt_bill_file_id = count($bill_file_id);
        if ($cnt_bill_file_id > 0)
        {
            for ($cnt = 0; $cnt < $cnt_bill_file_id; $cnt++)
            {
                $params = array();
                $params['medical_amt'] = $bill_medical_amt[$cnt];
                $params['updated_date'] = date('Y-m-d H:i:s');

                $where = array('id' => $bill_file_id[$cnt]);
                $CI->common_model->update_records('tbl_medical_files', $params, $where);                
            }
        }

        if ($member_data_id_cnt > 0 && $member_data_id_cnt == $member_data_amt_cnt)
        {
            for ($i=0; $i < $member_data_id_cnt; $i++) 
            {
                $member_data_id = $data->member_data_id[$i];
                $member_data_amt = $data->member_data_amt[$i];

                $check = $CI->api_model->check_insurance_request($request_id, $data->pfc_no, $member_data_id);
                if ($check == NULL)
                {
                    $params = array();
                    $params['pfc_no'] = $data->pfc_no;
                    $params['member_id'] = $member_data_id;
                    $params['insurance_amount'] = $member_data_amt;
                    $params["request_id"] = $request_id;
                    $params["created_by"] = $data->created_by;
                    $params['created_date'] = $data->created_date;

                    $table_name = "tbl_medical_insurance";
                    $CI->common_model->insert_data($table_name, $params);
                }
                else
                {
                    $params = array();
                    $params['insurance_amount'] = $member_data_amt;
                    $params["updated_by"] = $data->created_by;
                    $params['updated_date'] = $data->created_date;

                    $where = array('request_id' => $request_id, 'pfc_no' => $data->pfc_no, 'member_id' => $member_data_id);

                    $table_name = "tbl_medical_insurance";
                    $CI->common_model->update_records($table_name, $params, $where);
                }
            }
        }

        send_sms_new_request("medical", $data->pfc_no, "Medical", get_expense_type($data->expense_type), "", "");
    }

    $result['status'] = true;
    $result['message'] = "Your request for medical loan has been sent to Admin for approval";
    echo json_encode($result);
}

function get_expense_type($expense_type)
{
    if ($expense_type == 0)
        return 'Hospitalization Expense';
    else if ($expense_type == 1)
        return 'Health Insurance';
    else if ($expense_type == 2)
        return 'Regular Medicines';
    else if ($expense_type == 3)
        return 'COVID19 Hospitalization';
    else if ($expense_type == 4)
        return 'COVID19 Home Isolation';

    return '';
}

function get_requests($pfc_no)
{
    $CI = &get_instance();
    $CI->load->model('Api_Model', 'api_model');
    $requests = $CI->api_model->get_medical_requests($pfc_no);
    if (!empty($requests))
    {
        $result['status'] = true;
        $result['message'] = "Data successfully received";

        // get medical image files
        $cnt = 0;
        foreach ($requests as $request)
        {
            $data[$cnt] = $request;
            $medical_files = $CI->api_model->get_medical_files($request->id);
            $cnt_prescription = $cnt_discharge = $cnt_bill = $cnt_policy = 0;
            foreach ($medical_files as $medical_file)
            {
                if ($medical_file->file_type == "0")
                {
                    $data[$cnt]->prescription_files[$cnt_prescription]->file_name = MEDICAL_FILES_URL . $medical_file->file_name;
                    $data[$cnt]->prescription_files[$cnt_prescription++]->file_id = $medical_file->id;
                }
                if ($medical_file->file_type == "1")
                {
                    $data[$cnt]->discharge_files[$cnt_discharge]->file_name = MEDICAL_FILES_URL . $medical_file->file_name;
                    $data[$cnt]->discharge_files[$cnt_discharge++]->file_id = $medical_file->id;
                }
                if ($medical_file->file_type == "2")
                {
                    $data[$cnt]->bill_files[$cnt_bill]->file_name = MEDICAL_FILES_URL . $medical_file->file_name;
                    $data[$cnt]->bill_files[$cnt_bill]->medical_amt = $medical_file->medical_amt;
                    $data[$cnt]->bill_files[$cnt_bill++]->file_id = $medical_file->id;
                }
                if ($medical_file->file_type == "3")
                {
                    $data[$cnt]->policy_files[$cnt_policy]->file_name = MEDICAL_FILES_URL . $medical_file->file_name;
                    $data[$cnt]->policy_files[$cnt_policy++]->file_id = $medical_file->id;
                }
            }

            $data[$cnt]->member_insurance_data = array();
            if ($request->expense_type_id == 1)
            {
                $insurance_amounts = $CI->api_model->get_insurance_amount($request->id);
                if ($insurance_amounts)
                {
                    foreach ($insurance_amounts as $key => $amount)
                    {
                        $data[$cnt]->member_insurance_data[$key] = $amount;
                    }
                }
                else
                {
                    // $data[$cnt]->member_insurance_data = ""; 
                }
            }
            else
            {
                // $data[$cnt]->member_insurance_data = ""; 
            }



            $data[$cnt]->check_file_name = MEDICAL_CHECK_URL . $request->check_file_name;
            $cnt++;
        }
        $result['data'] = $data;
    }
    else
    {
        $result['status'] = false;
        $result['message'] = "Looks like there is no medical request yet. ";
        $result['data'] = $request;
    }
    echo json_encode($result);
}

function add_insurance_request()
{
    $CI = &get_instance();
    $CI->load->model('Api_Model', 'api_model');
    $CI->load->model('Cron_Model', 'cron_model');
    $data = json_decode(file_get_contents('php://input'), true);

    $table_name = "tbl_medical_requests";
    $update_params["total_amount"] = $data["total_amount"];
    $update_params["gst_amount"] = $data["gst_amount"];
    $update_params["gross_total"] = $data["gross_total"];
    $where_params["id"] = $data["request_id"];
    $CI->common_model->update_records($table_name, $update_params, $where_params);

    foreach ($data["member_data"] as $key => $member)
    {
        $member_id = $CI->cron_model->get_member_id($member["name"], $data["pfc_no"]);
        $check = $CI->api_model->check_insurance_request($data["request_id"], $data["pfc_no"], $member_id);
        if ($check == NULL)
        {
            $params = array();
            $params['pfc_no'] = $data["pfc_no"];
            $params['member_id'] = $member_id;
            $params['member_name'] = $member["name"];
            $params['insurance_amount'] = $member["amount"];
            $params["request_id"] = $data["request_id"];
            $params["created_by"] = $data["created_by"];

            $table_name = "tbl_medical_insurance";
            $request_id = $CI->common_model->insert_data($table_name, $params);
        }
        else
        {

            $table_name = "tbl_medical_insurance";
            $update_params1["insurance_amount"] = $member["amount"];
            $update_params1["updated_by"] = $data["created_by"];
            $where_params1["request_id"] = $data["request_id"];
            $where_params1["pfc_no"] = $data["pfc_no"];
            $where_params1["member_id"] = $member_id;
            $ans = $CI->common_model->update_records($table_name, $update_params1, $where_params1);
        }
    }
    $result['status'] = true;
    $result['message'] = "Your request for member medical insurance amount has been save";
    echo json_encode($result);
}

function delete_requests($id)
{
    $CI = &get_instance();

    $params = array();
    $params['is_deleted'] = 1;

    $where = array('id' => $id);

    $table_name = "tbl_medical_requests";
    $CI->common_model->update_records($table_name, $params, $where);

    $result['status'] = true;
    $result['message'] = "Request deleted successfully.";
    
    echo json_encode($result);
}

function delete_files($id)
{
    $CI = &get_instance();

    $table_name = "tbl_medical_files";
    $where = array('id' => $id);

    $CI->common_model->delete_records($table_name, $where);

    $result['status'] = true;
    $result['message'] = "File deleted successfully.";
    
    echo json_encode($result);
}

function check_request_exists($data)
{
    $CI = &get_instance();
    $CI->load->model('Cron_Model', 'cron_model');
    $CI->load->model('Api_Model', 'api_model');

    $pfc_no = $data->pfc_no;
    $member_name = $data->member_name;
    $expense_type = $data->expense_type;
    $member_id = $CI->cron_model->get_member_id($member_name, $pfc_no);

    $details = $CI->api_model->check_request_exists($pfc_no, $member_id, $expense_type);

    if (count($details) == 0)
    {
        $result['status'] = true;
    }
    else
    {
        $result['status'] = false;
        $result['message'] = "Your request for selected category already exists.";
    }

    echo json_encode($result);
}
