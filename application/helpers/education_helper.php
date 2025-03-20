<?php

function add_education($data)
{
    $CI = &get_instance();
    $CI->load->model('Api_Model', 'api_model');
    $CI->load->model('Cron_Model', 'cron_model');
    $filename = '';
    if ($data->checkString != '' && $data->is_from == FROM_APP)
    {
        // upload bank check 
        define('UPLOAD_DIR', EDUCATION_CHECK_PATH);
        $img = $data->checkString;
        $file_data = base64_decode($img);
        $iii = uniqid();
        $file = UPLOAD_DIR . $iii . '.' . $data->extension;
        $filename = $iii . '.' . $data->extension;
        $success = file_put_contents($file, $file_data);
    }
    $member_id = $CI->cron_model->get_member_id($data->applicant_name, $data->pfc_no);
    if ($filename || !$is_add)
    {
        if ($data->pfc_no != "" && $data->applicant_name != "" &&
                $data->bank != "" &&
                $data->account_name != "" && $data->account_no != "" &&
                $data->branch_name != "" && $data->ifsc_code != "")
        {

            $table_name = "tbl_education_requests";

            $params = array();
            $params['pfc_no'] = $data->pfc_no;
            $params['applicant_name'] = $member_id;
            $params['category_id'] = $data->category_id;
            $params['sub_category_id'] = $data->sub_category_id;
            $params['sub_category_name'] = $data->sub_category_name;
            $params['year_1'] = $data->year_1;
            $params['year_2'] = $data->year_2;
            $params['is_minority'] = $data->is_minority;
            $params['bank'] = $data->bank;
            $params['account_name'] = $data->account_name;
            $params['account_no'] = $data->account_no;
            $params['branch_name'] = $data->branch_name;
            $params['ifsc_code'] = $data->ifsc_code;
            $params['extension'] = $data->extension;
            $params['family_head_no'] = $data->family_head_no;
            $params['applicant_no'] = $data->applicant_no;
            $params['created_by'] = 0;
            $params['is_from'] = $data->is_from;
            $params['created_date'] = date('Y-m-d H:i:s');
            $params['file_name'] = $filename;

            // for SCHOOL
            if ($data->fee_type == 1)
            {
                $params['institute_name'] = $data->school_name;
                $params['institute_amount'] = $data->school_amount;
                $params['applicant_amt'] = $data->school_amount;
                $params['fee_type'] = 1;

                if ($data->is_add)
                {
                    $requestDB = $CI->api_model->get_education_new($data->applicant_name, $data->category_id, $data->sub_category_id, $data->fee_type);
                    if (count($requestDB) != 0)
                    {
                        $result['status'] = false;
                        $result['message'] = "This request is already there.";
                    }
                    else
                    {
                        $table_name = "tbl_education_requests";
                        $request_id = $CI->common_model->insert_data($table_name, $params);

                        $education_files = $data->school_files;
                        if (count($education_files) < 5)
                        {
                            foreach ($education_files as $education_file)
                            {
                                define('UPLOAD_DIR', EDUCATION_CHECK_PATH);
                                $img = $education_file->checkString;
                                $file_data = base64_decode($img);
                                $iii = uniqid();
                                $file = UPLOAD_DIR . $iii . '.' . $education_file->extension;
                                $edu_filename = $iii . '.' . $education_file->extension;
                                $success = file_put_contents($file, $file_data);

                                $file_params = array();
                                $file_params['request_id'] = $request_id;
                                $file_params['file_name'] = $edu_filename;
                                $file_params['file_for'] = 'school';
                                $file_params['description'] = $education_file->description;
                                $table_name = "tbl_education_files";
                                $id = $CI->common_model->insert_data($table_name, $file_params);
                            }
                        }
                        $result['status'] = true;


                        $result['message'] = "Your request for education loan has been sent to Admin for approval";
                    }
                }
                else
                {
                    $params = array();
                    $params['year_1'] = $data->year_1;
                    $params['year_2'] = $data->year_2;
                    $params['is_minority'] = $data->is_minority;
                    $params['bank'] = $data->bank;
                    $params['account_name'] = $data->account_name;
                    $params['account_no'] = $data->account_no;
                    $params['branch_name'] = $data->branch_name;
                    $params['ifsc_code'] = $data->ifsc_code;
                    $params['extension'] = $data->extension;
                    $params['applicant_no'] = $data->applicant_no;
                    $params['is_from'] = $data->is_from;
                    $params['updated_date'] = date('Y-m-d H:i:s');
                    $params['institute_name'] = $data->school_name;
                    $params['institute_amount'] = $data->school_amount;
                    $params['fee_type'] = 1;
                    $request_id = $data->request_id;
                    $where = array("id" => $data->request_id);
                    $r_id = $CI->common_model->update_records($table_name, $params, $where);

                    $education_files = $data->school_files;
                    if (count($education_files) < 5)
                    {
                        foreach ($education_files as $education_file)
                        {
                            define('UPLOAD_DIR', EDUCATION_CHECK_PATH);
                            $img = $education_file->checkString;
                            $file_data = base64_decode($img);
                            $iii = uniqid();
                            $file = UPLOAD_DIR . $iii . '.' . $education_file->extension;
                            $edu_filename = $iii . '.' . $education_file->extension;
                            $success = file_put_contents($file, $file_data);

                            $file_params = array();
                            $file_params['request_id'] = $request_id;
                            $file_params['file_name'] = $edu_filename;
                            $file_params['file_for'] = 'school';
                            $file_params['description'] = $education_file->description;
                            $table_name = "tbl_education_files";
                            $id = $CI->common_model->insert_data($table_name, $file_params);
                        }
                    }

                    $result['status'] = true;
                    $result['message'] = "Your request for Education Loan has been Updates";
                }
            }

            // FOR TUTION
            if ($data->fee_type == 2)
            {
                $params['institute_name'] = $data->tution_name;
                $params['institute_amount'] = $data->tution_amount; //$data->college_name; 
                $params['applicant_amt'] = $data->tution_amount;
                $params['fee_type'] = 2;

                if ($data->is_add)
                {
                    $requestDB = $CI->api_model->get_education_new($data->applicant_name, $data->category_id, $data->sub_category_id, $data->fee_type);
                    if (count($requestDB) != 0)
                    {
                        $result['status'] = false;
                        $result['message'] = "This request is already there.";
                    }
                    else
                    {
                        $table_name = "tbl_education_requests";
                        $request_id = $CI->common_model->insert_data($table_name, $params);


                        $tution_files = $data->tution_files;
                        //	echo count($tution_education_files);
                        if (count($tution_files) < 5)
                        {
                            foreach ($tution_files as $tution_file)
                            {
                                define('UPLOAD_DIR', EDUCATION_CHECK_PATH);
                                $img1 = $tution_file->checkString;
                                $file_data1 = base64_decode($img1);
                                $iii1 = uniqid();
                                $file1 = UPLOAD_DIR . $iii1 . '.' . $tution_file->extension;
                                $edu_filename1 = $iii1 . '.' . $tution_file->extension;
                                $success = file_put_contents($file1, $file_data1);

                                $file_params = array();
                                $file_params['request_id'] = $request_id;
                                $file_params['file_for'] = 'tution';
                                $file_params['file_name'] = $edu_filename1;
                                $file_params['description'] = $tution_file->description;
                                $table_name = "tbl_education_files";
                                $id = $CI->common_model->insert_data($table_name, $file_params);
                            }
                        }
                        $result['status'] = true;

                        $result['message'] = "Your request for education loan has been sent to Admin for approval";
                    }
                }
                else
                {
                    $params = array();
                    $params['year_1'] = $data->year_1;
                    $params['year_2'] = $data->year_2;
                    $params['is_minority'] = $data->is_minority;
                    $params['bank'] = $data->bank;
                    $params['account_name'] = $data->account_name;
                    $params['account_no'] = $data->account_no;
                    $params['branch_name'] = $data->branch_name;
                    $params['ifsc_code'] = $data->ifsc_code;
                    $params['extension'] = $data->extension;
                    $params['applicant_no'] = $data->applicant_no;
                    $params['is_from'] = $data->is_from;
                    $params['updated_date'] = date('Y-m-d H:i:s');
                    $params['institute_name'] = $data->tution_name;
                    $params['institute_amount'] = $data->tution_amount; //$data->college_name; 
                    $params['fee_type'] = 2;
                    $request_id = $data->request_id;
                    $where = array("id" => $data->request_id);
                    $r_id = $CI->common_model->update_records($table_name, $params, $where);
                    $result['status'] = true;
                    $result['message'] = "Your request for Education Loan has been Updates";

                    $tution_files = $data->tution_files;
                    //	echo count($tution_education_files);
                    if (count($tution_files) < 5)
                    {
                        foreach ($tution_files as $tution_file)
                        {
                            define('UPLOAD_DIR', EDUCATION_CHECK_PATH);
                            $img1 = $tution_file->checkString;
                            $file_data1 = base64_decode($img1);
                            $iii1 = uniqid();
                            $file1 = UPLOAD_DIR . $iii1 . '.' . $tution_file->extension;
                            $edu_filename1 = $iii1 . '.' . $tution_file->extension;
                            $success = file_put_contents($file1, $file_data1);

                            $file_params = array();
                            $file_params['request_id'] = $request_id;
                            $file_params['file_for'] = 'tution';
                            $file_params['file_name'] = $edu_filename1;
                            $file_params['description'] = $tution_file->description;
                            $table_name = "tbl_education_files";
                            $id = $CI->common_model->insert_data($table_name, $file_params);
                        }
                    }
                }
            }


            // FOR BOTH
            if ($data->fee_type == 3)
            {

                $params['institute_name'] = $data->school_name;
                $params['institute_amount'] = $data->school_amount; //$data->college_name; 
                $params['applicant_amt'] = $data->school_amount;
                $params['fee_type'] = 1;

                if ($data->is_add)
                {
                    $requestDB = $CI->api_model->get_education_new($data->applicant_name, $data->category_id, $data->sub_category_id, 1);
                    if (count($requestDB) != 0)
                    {
                        $result['status'] = false;
                        $result['message'] = "This request is already there.";
                    }
                    else
                    {
                        $table_name = "tbl_education_requests";
                        $request_id = $CI->common_model->insert_data($table_name, $params);
                        $education_files = $data->school_files;
                        if (count($education_files) < 5)
                        {
                            foreach ($education_files as $education_file)
                            {
                                define('UPLOAD_DIR', EDUCATION_CHECK_PATH);
                                $img = $education_file->checkString;
                                $file_data = base64_decode($img);
                                $iii = uniqid();
                                $file = UPLOAD_DIR . $iii . '.' . $education_file->extension;
                                $edu_filename = $iii . '.' . $education_file->extension;
                                $success = file_put_contents($file, $file_data);

                                $file_params = array();
                                $file_params['request_id'] = $request_id;
                                $file_params['file_name'] = $edu_filename;
                                $file_params['file_for'] = 'school';
                                $file_params['description'] = $education_file->description;
                                $table_name = "tbl_education_files";
                                $id = $CI->common_model->insert_data($table_name, $file_params);
                            }
                        }

                        $result['status'] = true;

                        $result['message'] = "Your request for education loan has been sent to Admin for approval";
                    }
                }


                $params['institute_name'] = $data->tution_name;
                $params['institute_amount'] = $data->tution_amount; //$data->college_name; 

                $params['applicant_amt'] = $data->tution_amount;
                $params['fee_type'] = 2;

                if ($data->is_add)
                {
                    $requestDB = $CI->api_model->get_education_new($data->applicant_name, $data->category_id, $data->sub_category_id, 2);
                    if (count($requestDB) != 0)
                    {
                        $result['status'] = false;
                        $result['message'] = "This request is already there.";
                    }
                    else
                    {
                        $table_name = "tbl_education_requests";
                        $request_id = $CI->common_model->insert_data($table_name, $params);

                        $tution_files = $data->tution_files;
                        //	echo count($tution_education_files);
                        if (count($tution_files) < 5)
                        {
                            foreach ($tution_files as $tution_file)
                            {
                                define('UPLOAD_DIR', EDUCATION_CHECK_PATH);
                                $img1 = $tution_file->checkString;
                                $file_data1 = base64_decode($img1);
                                $iii1 = uniqid();
                                $file1 = UPLOAD_DIR . $iii1 . '.' . $tution_file->extension;
                                $edu_filename1 = $iii1 . '.' . $tution_file->extension;
                                $success = file_put_contents($file1, $file_data1);

                                $file_params = array();
                                $file_params['request_id'] = $request_id;
                                $file_params['file_for'] = 'tution';
                                $file_params['file_name'] = $edu_filename1;
                                $file_params['description'] = $tution_file->description;
                                $table_name = "tbl_education_files";
                                $id = $CI->common_model->insert_data($table_name, $file_params);
                            }
                        }

                        $result['status'] = true;
                        $result['message'] = "Your request for education loan has been sent to Admin for approval";
                    }
                }
            }
        }
        else
        {
            $result['status'] = false;
            $result['message'] = "Sorry, one or more required values for bank are incomplete.";
        }
    }
    else
    {
        $result['status'] = false;
        $result['message'] = "Sorry, something went wrong in uploading bank check";
    }

    echo json_encode($result);
}

function get_education($pfc_no)
{
    $CI = &get_instance();
    $CI->load->model('Api_Model', 'api_model');
    $requests = $CI->api_model->get_education($pfc_no);

    if (!empty($requests))
    {
        $result['status'] = true;
        $result['message'] = "Data successfully received";

        $cnt = 0;
        foreach ($requests as $request)
        {
            $data[$cnt] = $request;
            $education_files = $CI->api_model->get_education_files($request->id);
            if ($request->fee_type == "1")
            {
                $data[$cnt]->school_files = $education_files;
            }
            if ($request->fee_type == "2")
            {
                $data[$cnt]->tution_files = $education_files;
            }

            if ($request->status == 0)
            {
                $data[$cnt]->can_edit = true;
            }
            else
            {
                $data[$cnt]->can_edit = false;
            }
            $cnt++;
        }
        $result['data'] = $data;
    }
    else
    {
        $result['status'] = false;
        $result['message'] = "Looks like there is no education request yet. ";
        $result['data'] = $request;
    }
    //echo $result;
    echo json_encode($result);
}

function delete_education($ad_id)
{
    $CI = &get_instance();
    $params = array('is_deleted' => 1);
    $where = array('id' => $ad_id);
    $table_name = "tbl_education_requests";
    $id = $CI->common_model->update_records($table_name, $params, $where);
    $data['status'] = TRUE;
    $data['message'] = "Education request deleted successfully";

    return $data;
}

function delete_education_files($ad_id)
{

    $CI = &get_instance();
    $request = $CI->api_model->get_education_file($ad_id);

    if ($request != 0)
    {
        //$params = array('is_deleted' => 1);
        $where = array('id' => $ad_id);
        $table_name = "tbl_education_files";
        $id = $CI->common_model->delete_records($table_name, $where);
        $data['status'] = TRUE;
        $data['message'] = "Education File request deleted successfully";
    }
    else
    {
        $data['status'] = false;
        $data['message'] = "Education file already deleted.";
        //$data['data'] = $request;
    }
    return $data;
}

function delete_education_requests($request_id)
{
    $CI = &get_instance();
    $requests = $CI->api_model->delete_education_request($request_id);
    $data['status'] = TRUE;
    $data['message'] = "Education request deleted successfully";
    return $data;
}
