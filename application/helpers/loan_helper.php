<?php

function add_loan($data)
{
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    $CI = &get_instance();
    $CI->load->model('Api_Model', 'api_model');
    $CI->load->model('Cron_Model', 'cron_model');
    $filename = '';
    $check_loan = $CI->api_model->check_loan_exists($data->pfc_no);
    if (empty($check_loan))
    {
        $member_id = $CI->cron_model->get_member_id($data->applicant_name, $data->pfc_no);
// check if user has already requested for sahyog request. 
        $check_request = $CI->api_model->check_sahyog_requests($data->pfc_no);
        if (empty($check_request))
        {
            if ($data->checkString != '' && $data->is_from == FROM_APP)
            {
                define('UPLOAD_DIR', SAHYOG_LOAN_CHECK_PATH);
                $img = $data->checkString;
                $file_data = base64_decode($img);
                $iii = uniqid();
                $file = UPLOAD_DIR . $iii . '.' . $data->extension;
                $filename = $iii . '.' . $data->extension;
                $success = file_put_contents($file, $file_data);
            }
            if (!empty($data->files) && $data->is_from == FROM_WEB)
            {
                $file_status = upload_image($data->files['upload'], SAHYOG_LOAN_CHECK_PATH);
                if ($file_status)
                {
                    $filename = $file_status['image'];
                }
            }
            if ($filename)
            {
                if ($data->loan_amt <= 25000)
                {
// check if all parameters are filled or no. 
                    if ($data->pfc_no != "" && $data->applicant_name != "" &&
                            $data->loan_amt != "" && $data->bank != "" &&
                            $data->account_name != "" && $data->account_no != "" &&
                            $data->branch_name != "" && $data->ifsc_code != "" && $member_id > 0)
                    {
                        $params = array();
                        $params['pfc_no'] = $data->pfc_no;
                        $params['applicant_name'] = $member_id;
                        $params['loan_amt'] = $data->loan_amt;
                        $params['bank'] = $data->bank;
                        $params['account_name'] = $data->account_name;
                        $params['account_no'] = $data->account_no;
                        $params['branch_name'] = $data->branch_name;
                        $params['ifsc_code'] = $data->ifsc_code;
                        $params['extension'] = $data->extension;
                        $params['created_by'] = 0;
                        $params['is_from'] = $data->is_from;
                        $params['created_date'] = date('Y-m-d H:i:s');
                        $params['file_name'] = $filename;
                        $table_name = "tbl_sahyog_loan";
                        $id = $CI->common_model->insert_data($table_name, $params);
                        $result['status'] = true;
                        $result['message'] = "Your request for loan has been sent to Admin for approval";
                    }
                    else
                    {
                        $result['status'] = false;
                        $result['message'] = "Sorry, one or more required values are incomplete.";
                    }
                }
                else
                {
                    $result['status'] = false;
                    $result['message'] = "Sorry, you can not request for loan more than 25000 Rs.";
                }
            }
            else
            {
                $result['status'] = false;
                $result['message'] = "Sorry, something went wrong in uploading bank check";
            }
        }
        else
        {
            $result['status'] = false;
            $result['message'] = "Looks like you have already applied for sahyog request. .";
        }
    }
    else
    {
        $result['status'] = false;
        $result['message'] = "Looks like you have already applied for loan.";
    }
    echo json_encode($result);
}

function get_loan($pfc_no)
{
    $CI = &get_instance();
    $CI->load->model('Api_Model', 'api_model');
    $request = $CI->api_model->get_sahyog_loans($pfc_no);
    if (!empty($request))
    {
        $result->status = true;
        $result->message = "Data successfully received";
        $result->request = $request;
    }
    else
    {
        $result->status = false;
        $result->message = "Looks like there is no loan request yet. ";
        $result->request = $request;
    }
    return $result;
}
