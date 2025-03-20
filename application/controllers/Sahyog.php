<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Sahyog extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $data['module'] = 'sahyog/index';
        $data['current_page'] = "report";
        $data['module_title'] = "Sahyog Requests Management";
        $data['page_title'] = CLIENT_NAME . " - Requests management";
        $data['vendors'] = get_vendors();
        $this->load->view('index', $data);
    }

    public function lists()
    {
        $option = $this->input->post('option');
        $status = $this->input->post('status');

        $details = $this->landmark_model->get_sahyog_requests($option, $status);

        $result['status'] = TRUE;
        $result['data'] = $details;

        echo json_encode($result);
    }

    public function get_counts()
    {
        $option = $this->input->post('option');
        $status = $this->input->post('status');

        $details = $this->landmark_model->get_sahyog_requests($option, $status);

        $pfc_cnt = $vs_cnt = $tb_cnt = $vp_cnt = 0;

        foreach ($details as $detail) 
        {
            if ($status == -1)
            {
                $vs_cnt += $detail->vs;
                $tb_cnt += $detail->tb;
                $vp_cnt += $detail->vp;
            }
            else if ($status == 0)
            {
                $vs_cnt += $detail->pc_vs;
                $tb_cnt += $detail->pc_tb;
                $vp_cnt += $detail->pc_vp;

                $vs_cnt += $detail->p_vs;
                $tb_cnt += $detail->p_tb;
                $vp_cnt += $detail->p_vp;
            }
            else if ($status == 1)
            {
                $vs_cnt += $detail->a_vs;
                $tb_cnt += $detail->a_tb;
                $vp_cnt += $detail->a_vp;
            }
            else if ($status == 2)
            {
                $vs_cnt += $detail->d_vs;
                $tb_cnt += $detail->d_tb;
                $vp_cnt += $detail->d_vp;
            }
            else if ($status == 3)
            {
                $vs_cnt += $detail->c_vs;
                $tb_cnt += $detail->c_tb;
                $vp_cnt += $detail->c_vp;
            }

            if ($vs_cnt > 0 || $tb_cnt > 0 || $vp_cnt > 0)
                $pfc_cnt++;
        }

        $result['pfc_cnt'] = $pfc_cnt;
        $result['vs_cnt'] = $vs_cnt;
        $result['tb_cnt'] = $tb_cnt;
        $result['vp_cnt'] = $vp_cnt;

        $result['status'] = TRUE;
        echo json_encode($result);
    }

    public function get_bank_details()
    {
        $request_id = $this->input->post('request_id');

        $bank_detatils = $this->landmark_model->get_sahyog_bank_details($request_id);
        $bank_detatils->cheque_file_name = SITE_URL . $bank_detatils->cheque_file_name;

        $bank_detatils->address = get_user_address($bank_detatils->pfc_no);

        $result['status'] = TRUE;
        $result['message'] = "Member details";
        $result['data'] = $bank_detatils;
        echo json_encode($result);
    }

    public function update_bank_details()
    {
        $id = $this->input->post('id');
        $request_id = $this->input->post('request_id');

        $bank_detatils = $this->landmark_model->get_sahyog_bank_details($request_id);

        $bank_name = $this->input->post('txtBankName');
        $branch_name = $this->input->post('txtBranchName');
        $account_name = $this->input->post('txtAccountName');
        $account_no = $this->input->post('txtAccountNo');
        $ifsc_code = $this->input->post('txtIfsc');

        $params = array();
        $params['bank_name'] = $bank_name;
        $params['branch_name'] = $branch_name;
        $params['ifsc_code'] = $ifsc_code;
        $params['account_name'] = $account_name;
        $params['account_no'] = $account_no;

        if (!empty($_FILES['imgProfile']['name']))
        {
            $file_status = upload_image($_FILES['imgProfile'], SAHYOG_BANK_CHECK_PATH);
            $file_name = $file_status['image'];
            $params['cheque_file_name'] = SAHYOG_BANK_CHECK_PATH . $file_name;
        }

        if ($bank_detatils->bank_name != $bank_name || $bank_detatils->branch_name != $branch_name || $bank_detatils->account_name != $account_name || $bank_detatils->account_no != $account_no || $bank_detatils->ifsc_code != $ifsc_code)
        {      
            update_sahyog_bank_details($request_id, $this->session->userdata['logged_in']['USER_ID'], 1);

            $params['request_id'] = $request_id;
            $params['pfc_no'] = $bank_detatils->pfc_no;
            $params['created'] = 1;
            $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];
            $params['created_date'] = date('Y-m-d H:i:s');

            $table_name = "tbl_sahyog_request_bank_details";
            $this->common_model->insert_data($table_name, $params);
        }
        else
        {
            $params['updated'] = 1;
            $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];
            $params['updated_date'] = date('Y-m-d H:i:s');

            $where = array("id" => $id);

            $table_name = "tbl_sahyog_request_bank_details";
            $this->common_model->update_records($table_name, $params, $where);
        }

        $result['status'] = TRUE;
        $result['message'] = "Bank Details updated successfully. ";

        echo json_encode($result);
    }

    public function update_vendor_details()
    {
        $pfc_no = $this->input->post('pfc_no');
        $vendor_id = $this->input->post('ddlName');

        if ($vendor_id != -1)
        {
            $params = array();
            $params['vendor_id'] = $vendor_id;

            $where = array();
            $where['pfc_no'] = $pfc_no;
            $where['request_type'] = 0;
            $table_name = "tbl_requests";
            $id = $this->common_model->update_records($table_name, $params, $where);
        }

        $result['status'] = TRUE;
        $result['message'] = "Vendor Details updated successfully. ";
        $result['data'] = $data;
        echo json_encode($result);
    }

    public function get_family_details()
    {
        $request_id = $this->input->post('request_id');

        $sahyog_request = $this->landmark_model->get_sahyog_request($request_id);
        if (!empty($sahyog_request))
        {
            $pfc_no = $sahyog_request->pfc_no;

            if ($pfc_no < 10000)
                $family_members = $this->landmark_model->get_family_members($pfc_no);
            else
                $family_members = $this->landmark_model->nonpfc_member_details($pfc_no);

            $cnt = 0;
            $request_members = array();

            foreach ($family_members as $family_member) 
            {
                $request_members[$cnt]->member_id = $family_member->id;

                if ($pfc_no < 10000)
                    $request_members[$cnt]->name = $family_member->first_name . " " . $family_member->middle_name . " " . $family_member->family_surname;
                else
                    $request_members[$cnt]->name = $family_member->name;

                $request_members[$cnt]->vs = -1;
                $request_members[$cnt]->tb = 0;
                $request_members[$cnt]->vp = 0;

                $request_members[$cnt]->vs_status = 0;
                $request_members[$cnt]->tb_status = 0;
                $request_members[$cnt]->vp_status = 0;

                if ($family_member->age < 3)
                    $request_members[$cnt]->tb = -1;

                if ($family_member->age > 65)
                    $request_members[$cnt]->vs = 0;

                $category_list = $this->landmark_model->get_sahyog_member_categories($request_id, $family_member->id);
                foreach ($category_list as $category) 
                {
                    if ($category->category_id == 1)
                    {
                        $request_members[$cnt]->vs = 1;
                        $request_members[$cnt]->vs_status = $category->status;
                    }
                    else if ($category->category_id == 2)
                    {
                        $request_members[$cnt]->tb = 1;
                        $request_members[$cnt]->tb_status = $category->status;
                    }
                    else if ($category->category_id == 3)
                    {
                        $request_members[$cnt]->vp = 1;
                        $request_members[$cnt]->vp_status = $category->status;
                    }
                }

                $cnt++;
            }
        }

        $result['status'] = TRUE;

        $result['sahyog_request'] = $sahyog_request;
        $result['request_members'] = $request_members;

        echo json_encode($result);
    }

    public function update_requests()
    {
        $request_id = $this->input->post('request_id');
        $pfc_no = $this->input->post('pfc_no');

        $vendor_id = $this->input->post('ddlName');
        $remarks = $this->input->post('txtRemarks');

        $arr_hid_status_1 = $this->input->post('hid_status_1');
        $arr_hid_status_2 = $this->input->post('hid_status_2');
        $arr_hid_status_3 = $this->input->post('hid_status_3');

        $arr_status_1 = $this->input->post('status_1');
        $arr_status_2 = $this->input->post('status_2');
        $arr_status_3 = $this->input->post('status_3');

        if (count($arr_status_2) > 0 && $vendor_id == 0)
        {
            $result['status'] = FALSE;
            $result['message'] = "Please select vendor.";
            echo json_encode($result);

            return;
        }

        foreach ($arr_hid_status_1 as $key => $hid_status) 
        {
            $current_status = $arr_status_1[$key];
            $status = -1;

            if ($hid_status == 'null' || $hid_status == 4)
            {
                if (!empty($current_status))
                {
                    $params = array();
                    $params['request_id'] = $request_id;
                    $params['pfc_no'] = $pfc_no;
                    $params['member_id'] = $key;
                    $params['category_id'] = 1;
                    $params['status'] = 1;
                    $params['created'] = 1;
                    $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];
                    $params['created_date'] = date('Y-m-d H:i:s');
                    $params['approved_by'] = $this->session->userdata['logged_in']['USER_ID'];
                    $params['approved_date'] = date('Y-m-d H:i:s');

                    $table_name = "tbl_sahyog_request_members";
                    $CI->common_model->insert_data($table_name, $params);

                    log_sahyog_request_activity($params);

                    $request_status[] = 1;
                }
            }
            else 
            {
                if ($hid_status == -1)
                {
                    if (!empty($current_status))
                    {
                        $status = 3;
                        $request_status[] = 1;
                    }
                    else
                    {
                        $status = 1;
                        $request_status[] = 1;
                    }
                }
                else if ($hid_status == 0)
                {
                    if (!empty($current_status))
                    {
                        $status = 1;
                        $request_status[] = 1;
                    }
                    else
                    {
                        $status = 2;
                        $request_status[] = 2;
                    }
                }
                else if ($hid_status == 1)
                {
                    if (empty($current_status))
                    {
                        $status = 3;
                        $request_status[] = 3;
                    }
                }
                else if ($hid_status == 2)
                {
                    if (!empty($current_status))
                    {
                        $status = 3;
                        $request_status[] = 3;
                    }
                }

                if ($status != -1)
                {
                    $params = array();
                    $params['status'] = $status;

                    if ($status == 3)
                    {
                        $params['closed'] = 1;
                        $params['closed_by'] = $this->session->userdata['logged_in']['USER_ID'];
                        $params['closed_date'] = date('Y-m-d');
                    }
                    else
                    {
                        $params['approved_by'] = $this->session->userdata['logged_in']['USER_ID'];
                        $params['approved_date'] = date('Y-m-d H:i:s');
                    }

                    $where = array("member_id" => $key, "category_id" => "1", "status" => $hid_status);

                    $table_name = "tbl_sahyog_request_members";
                    $this->common_model->update_records($table_name, $params, $where);

                    $log_params = array();
                    $log_params['request_id'] = $request_id;
                    $log_params['pfc_no'] = $pfc_no;
                    $log_params['member_id'] = $key;
                    $log_params['category_id'] = 1;
                    $log_params['status'] = $status;
                    $log_params['created'] = 1;
                    $log_params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];
                    $log_params['created_date'] = date('Y-m-d H:i:s');

                    log_sahyog_request_activity($log_params);
                }
            }
        }

        foreach ($arr_hid_status_2 as $key => $hid_status) 
        {
            $current_status = $arr_status_2[$key];
            $status = -1;
            
            if ($hid_status == 'null')
            {
                if (!empty($current_status))
                {
                    $params = array();
                    $params['request_id'] = $request_id;
                    $params['pfc_no'] = $pfc_no;
                    $params['member_id'] = $key;
                    $params['category_id'] = 2;
                    $params['status'] = 1;
                    $params['created'] = 1;
                    $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];
                    $params['created_date'] = date('Y-m-d H:i:s');
                    $params['approved_by'] = $this->session->userdata['logged_in']['USER_ID'];
                    $params['approved_date'] = date('Y-m-d H:i:s');

                    $table_name = "tbl_sahyog_request_members";
                    $CI->common_model->insert_data($table_name, $params);

                    log_sahyog_request_activity($params);

                    $request_status[] = 1;
                }
            }
            else
            { 
                if ($hid_status == -1)
                {
                    if (!empty($current_status))
                    {
                        $status = 3;
                        $request_status[] = 1;
                    }
                    else
                    {
                        $status = 1;
                        $request_status[] = 1;
                    }
                }
                else if ($hid_status == 0)
                {
                    if (!empty($current_status))
                    {
                        $status = 1;
                        $request_status[] = 1;
                    }
                    else
                    {
                        $status = 2;
                        $request_status[] = 2;
                    }
                }
                else if ($hid_status == 1)
                {
                    if (empty($current_status))
                    {
                        $status = 3;
                        $request_status[] = 3;
                    }
                }
                else if ($hid_status == 2)
                {
                    if (!empty($current_status))
                    {
                        $status = 3;
                        $request_status[] = 3;
                    }
                }

                if ($status != -1)
                {
                    $params = array();
                    $params['status'] = $status;

                    if ($status == 3)
                    {
                        $params['closed'] = 1;
                        $params['closed_by'] = $this->session->userdata['logged_in']['USER_ID'];
                        $params['closed_date'] = date('Y-m-d');
                    }
                    else
                    {
                        $params['approved_by'] = $this->session->userdata['logged_in']['USER_ID'];
                        $params['approved_date'] = date('Y-m-d H:i:s');
                    }

                    $where = array("member_id" => $key, "category_id" => "2", "status" => $hid_status);

                    $table_name = "tbl_sahyog_request_members";
                    $this->common_model->update_records($table_name, $params, $where);

                    $log_params = array();
                    $log_params['request_id'] = $request_id;
                    $log_params['pfc_no'] = $pfc_no;
                    $log_params['member_id'] = $key;
                    $log_params['category_id'] = 2;
                    $log_params['status'] = $status;
                    $log_params['created'] = 1;
                    $log_params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];
                    $log_params['created_date'] = date('Y-m-d H:i:s');

                    log_sahyog_request_activity($log_params);
                }
            }
        }

        foreach ($arr_hid_status_3 as $key => $hid_status) 
        {
            $current_status = $arr_status_3[$key];
            $status = -1;
            
            if ($hid_status == 'null')
            {
                if (!empty($current_status))
                {
                    $params = array();
                    $params['request_id'] = $request_id;
                    $params['pfc_no'] = $pfc_no;
                    $params['member_id'] = $key;
                    $params['category_id'] = 3;
                    $params['status'] = 1;
                    $params['created'] = 1;
                    $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];
                    $params['created_date'] = date('Y-m-d H:i:s');
                    $params['approved_by'] = $this->session->userdata['logged_in']['USER_ID'];
                    $params['approved_date'] = date('Y-m-d H:i:s');

                    $table_name = "tbl_sahyog_request_members";
                    $CI->common_model->insert_data($table_name, $params);

                    log_sahyog_request_activity($params);

                    $request_status[] = 1;
                }
            }
            else 
            {
                if ($hid_status == -1)
                {
                    if (!empty($current_status))
                    {
                        $status = 3;
                        $request_status[] = 1;
                    }
                    else
                    {
                        $status = 1;
                        $request_status[] = 1;
                    }
                }
                else if ($hid_status == 0)
                {
                    if (!empty($current_status))
                    {
                        $status = 1;
                        $request_status[] = 1;
                    }
                    else
                    {
                        $status = 2;
                        $request_status[] = 2;
                    }
                }
                else if ($hid_status == 1)
                {
                    if (empty($current_status))
                    {
                        $status = 3;
                        $request_status[] = 3;
                    }
                }
                else if ($hid_status == 2)
                {
                    if (!empty($current_status))
                    {
                        $status = 3;
                        $request_status[] = 3;
                    }
                }

                if ($status != -1)
                {
                    $params = array();
                    $params['status'] = $status;

                    if ($status == 3)
                    {
                        $params['closed'] = 1;
                        $params['closed_by'] = $this->session->userdata['logged_in']['USER_ID'];
                        $params['closed_date'] = date('Y-m-d');
                    }
                    else
                    {
                        $params['approved_by'] = $this->session->userdata['logged_in']['USER_ID'];
                        $params['approved_date'] = date('Y-m-d H:i:s');
                    }

                    $where = array("member_id" => $key, "category_id" => "3", "status" => $hid_status);

                    $table_name = "tbl_sahyog_request_members";
                    $this->common_model->update_records($table_name, $params, $where);

                    $log_params = array();
                    $log_params['request_id'] = $request_id;
                    $log_params['pfc_no'] = $pfc_no;
                    $log_params['member_id'] = $key;
                    $log_params['category_id'] = 3;
                    $log_params['status'] = $status;
                    $log_params['created'] = 1;
                    $log_params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];
                    $log_params['created_date'] = date('Y-m-d H:i:s');

                    log_sahyog_request_activity($log_params);
                }
            }
        }

        $status_request = -1;
        $request_status = array_unique($request_status);

        if (count($request_status) == 1)
        {
            if ($request_status[0] == 1 || $request_status[0] == 2)
                $status_request = $request_status[0];
        }
        else if (in_array(1, $request_status))
        {
            $status_request = 1;
        }

        if ($status_request != -1)
        {
            $params = array();
            $params['status'] = $status_request;
            $params['approved_by'] = $this->session->userdata['logged_in']['USER_ID'];
            $params['approved_date'] = date('Y-m-d H:i:s');

            if ($status_request == 2)
                $params['renewal_date'] = NULL;

            if (!empty($remarks))
                $params['remarks'] = $remarks;
            
            if ($vendor_id != 0)
                $params['vendor_id'] = $vendor_id;

            $where = array("id" => $request_id);

            $table_name = "tbl_sahyog_requests";
            $this->common_model->update_records($table_name, $params, $where);

            $result['status'] = TRUE;
            $result['message'] = "Requests status updated successfully";
        }
        else if ($vendor_id != 0)
        {
            $params = array();
            $params['vendor_id'] = $vendor_id;
            $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];
            $params['updated_date'] = date('Y-m-d H:i:s');

            $where = array("id" => $request_id);

            $table_name = "tbl_sahyog_requests";
            $this->common_model->update_records($table_name, $params, $where);

            $result['status'] = TRUE;
            $result['message'] = "Requests status updated successfully";
        }

        if(check_all_sahyog_members_closed($request_id))
        {
            $params = array();
            $params['status'] = 3;
            $params['closed'] = 1;
            $params['closed_by'] = $this->session->userdata['logged_in']['USER_ID'];
            $params['closed_date'] = date('Y-m-d');

            $where = array("id" => $request_id);

            $table_name = "tbl_sahyog_requests";
            $this->common_model->update_records($table_name, $params, $where);
        }

        echo json_encode($result);
    }

    public function approve_bank_details()
    {
        $id = $this->input->post('id');
        $request_id = $this->input->post('request_id');

        $bank_detatils = $this->landmark_model->get_sahyog_bank_details($request_id);

        $bank_name = $this->input->post('txtBankName');
        $branch_name = $this->input->post('txtBranchName');
        $account_name = $this->input->post('txtAccountName');
        $account_no = $this->input->post('txtAccountNo');
        $ifsc_code = $this->input->post('txtIfsc');

        $params = array();
        $params['bank_name'] = $bank_name;
        $params['branch_name'] = $branch_name;
        $params['ifsc_code'] = $ifsc_code;
        $params['account_name'] = $account_name;
        $params['account_no'] = $account_no;
        $params['status'] = 1;

        if ($bank_detatils->bank_name != $bank_name || $bank_detatils->branch_name != $branch_name || $bank_detatils->account_name != $account_name || $bank_detatils->account_no != $account_no || $bank_detatils->ifsc_code != $ifsc_code)
        {      
            update_sahyog_bank_details($request_id, $this->session->userdata['logged_in']['USER_ID'], 1);

            $params['request_id'] = $request_id;
            $params['pfc_no'] = $bank_detatils->pfc_no;
            $params['created'] = 1;
            $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];
            $params['created_date'] = date('Y-m-d H:i:s');

            $table_name = "tbl_sahyog_request_bank_details";
            $this->common_model->insert_data($table_name, $params);
        }
        else
        {
            $params['updated'] = 1;
            $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];
            $params['updated_date'] = date('Y-m-d H:i:s');

            $where = array("id" => $id);

            $table_name = "tbl_sahyog_request_bank_details";
            $this->common_model->update_records($table_name, $params, $where);
        }

        $params = array();
        $params['status'] = 1;
        $params['approved_by'] = $this->session->userdata['logged_in']['USER_ID'];
        $params['approved_date'] = date('Y-m-d H:i:s');

        $where = array("id" => $request_id);

        $table_name = "tbl_sahyog_requests";
        $this->common_model->update_records($table_name, $params, $where);

        $result['status'] = TRUE;
        $result['message'] = "Requests status updated successfully";
        echo json_encode($result);
    }

    public function activity_details()
    {
        $request_id = $this->input->post('request_id');
        $data = $this->landmark_model->get_sahyog_members_activity_details($request_id);

        $result['status'] = TRUE;
        $result['message'] = "Activity details";
        $result['data'] = $data;
        echo json_encode($result);
    }

    public function activity_bank_details()
    {
        $request_id = $this->input->post('request_id');
        $data = $this->landmark_model->get_sahyog_bank_activity_details($request_id);

        $result['status'] = TRUE;
        $result['message'] = "Activity details";
        $result['data'] = $data;
        echo json_encode($result);
    }

    public function export_summary()
    {
        $option = $this->input->get('options');
        $status = $this->input->get('status');

        $details = $this->landmark_model->get_sahyog_requests($option, $status);

        $this->load->library('excel');

        $objPHPExcel = new PHPExcel();
        $objPHPExcel->setActiveSheetIndex(0);
        $objPHPExcel->setActiveSheetIndex(0);
        // set Header

        $range = 'A1:J9999';
        /* $objPHPExcel->getActiveSheet()
          ->getStyle($range)
          ->getNumberFormat()
          ->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT); */
        $objPHPExcel->getActiveSheet()
                ->getStyle($range)
                ->getNumberFormat()
                ->setFormatCode('#');
        $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'PFC No');
        $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Family Head Name');
        $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Mobile No');
        $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'TMB');
        $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'VS');
        $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'VP');
        $objPHPExcel->getActiveSheet()->SetCellValue('G1', 'Bank Details');
        $objPHPExcel->getActiveSheet()->SetCellValue('H1', 'Address');
        $objPHPExcel->getActiveSheet()->SetCellValue('I1', 'City');
        $objPHPExcel->getActiveSheet()->SetCellValue('J1', 'Date of Application');
        $this->cellColor($objPHPExcel, 'A1:J1', 'F28A8C');

        // set Row
        $rowCount = 2;
        foreach ($details as $list)
        {
            $bank_details = $this->landmark_model->get_sahyog_bank_details($list->id);

            $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $list->pfc_no);
            $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $list->name);
            $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $list->mobile_no);
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('C' . $rowCount, $list->mobile_no, PHPExcel_Cell_DataType::TYPE_STRING);
            $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $list->tb);
            $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $list->vs);
            $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $list->vp);
            $objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $list->bank_details);
            $objPHPExcel->getActiveSheet()->getStyle('G' . $rowCount)->getAlignment()->setWrapText(true);
            $objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $list->address);
            $objPHPExcel->getActiveSheet()->getStyle('H' . $rowCount)->getAlignment()->setWrapText(true);
            $objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $list->city);
            $objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $list->application_date);

            $rowCount++;
        }

        foreach (range('A', 'J') as $columnID)
        {
            $objPHPExcel->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $filename = "Landmark_Live_Summary_" . date("Y-m-d-H-i-s") . ".xls";

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        ob_clean();
        $objWriter->save('php://output');
    }

    public function export_detailed()
    {
        $option = $this->input->get('options');
        $status = $this->input->get('status');

        $details = $this->landmark_model->get_sahyog_requests($option, $status);

        $this->load->library('excel');

        $objPHPExcel = new PHPExcel();
        $objPHPExcel->setActiveSheetIndex(0);
        $objPHPExcel->setActiveSheetIndex(0);
        // set Header
        $range = 'A1:K9999';
        $objPHPExcel->getActiveSheet()
                ->getStyle($range)
                ->getNumberFormat()
                ->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);

        $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'PFC No');
        $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Member Name');
        $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Mobile No');
        $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Age');
        $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'TMB');
        $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'VS');
        $objPHPExcel->getActiveSheet()->SetCellValue('G1', 'VP');
        $objPHPExcel->getActiveSheet()->SetCellValue('H1', 'Bank Details');
        $objPHPExcel->getActiveSheet()->SetCellValue('I1', 'Address');
        $objPHPExcel->getActiveSheet()->SetCellValue('J1', 'City');
        $objPHPExcel->getActiveSheet()->SetCellValue('K1', 'Date of Application');
        $this->cellColor($objPHPExcel, 'A1:K1', 'F28A8C');

        // set Row
        $rowCount = 2;

        foreach ($details as $list)
        {
            $request_id = $list->id;

            $request_members = $this->landmark_model->get_sahyog_request_members($request_id);
            foreach ($request_members as $request_member) 
            {
                $member_id = $request_member->member_id;
                $member_name = $request_member->member_name;
                $mobile_no = $request_member->mobile_no;
                $age = $request_member->age;

                $vs_status = 0;
                $tb_status = 0;
                $vp_status = 0;

                $category_list = $this->landmark_model->get_sahyog_member_categories($request_id, $member_id);
                foreach ($category_list as $category) 
                {
                    if ($category->category_id == 1)
                    {
                        $vs_status = $category->status;
                    }
                    else if ($category->category_id == 2)
                    {
                        $tb_status = $category->status;
                    }
                    else if ($category->category_id == 3)
                    {
                        $vp_status = $category->status;
                    }
                }

                $vs = "No";
                $tb = "No";
                $vp = "No";

                if ($vs_status == 1)
                {
                    $vs = "Yes";
                }
                if ($tb_status == 1)
                {
                    $tb = "Yes";
                }
                if ($vp_status == 1)
                {
                    $vp = "Yes";
                }
                
                $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $list->pfc_no);
                $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $member_name);
                $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $mobile_no);
                $objPHPExcel->getActiveSheet()->setCellValueExplicit('C' . $rowCount, $mobile_no, PHPExcel_Cell_DataType::TYPE_STRING);
                $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $age);
                $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $tb);
                $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $vs);
                $objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $vp);
                $objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $list->bank_details);
                $objPHPExcel->getActiveSheet()->getStyle('H' . $rowCount)->getAlignment()->setWrapText(true);
                $objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $list->address);
                $objPHPExcel->getActiveSheet()->getStyle('I' . $rowCount)->getAlignment()->setWrapText(true);
                $objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $list->city);
                $objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $list->application_date);

                $rowCount++;
            }
        }

        foreach (range('A', 'K') as $columnID)
        {
            $objPHPExcel->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $filename = "Landmark_Live_Detailed_Report_" . date("Y-m-d-H-i-s") . ".xls";

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        ob_clean();
        $objWriter->save('php://output');
    }

    function cellColor($objPHPExcel, $cells, $color)
    {

        $objPHPExcel->getActiveSheet()->getStyle($cells)->getFill()->applyFromArray(array(
            'type' => PHPExcel_Style_Fill::FILL_SOLID,
            'startcolor' => array(
                'rgb' => $color
            )
        ));
    }

    public function renew()
    {
        $data['details'] = $this->landmark_model->get_renew_details();
        $data['module'] = 'sahyog/renew';
        $data['current_page'] = "renew";
        $data['module_title'] = "Sahyog Request Renew Details";
        $data['page_title'] = CLIENT_NAME . " - Sahyog Request Renew Details";        
        $this->load->view('index', $data);
    }

    public function update_renew()
    {
        $id = $this->input->post('txt_id');

        $params = array();
        $params['renew_date'] = convert_date_ymd($this->input->post('txtDate'));
        $params['message'] = $this->input->post('txtMessage');

        if (empty($id))
        {      
            $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];
            $params['created_date'] = date('Y-m-d H:i:s');

            $table_name = "tbl_sahyog_renew";
            $this->common_model->insert_data($table_name, $params);

            $result['status'] = TRUE;
            $result['message'] = "Renew Details inserted successfully.";
        }
        else
        {
            $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];
            $params['updated_date'] = date('Y-m-d H:i:s');

            $where = array("id" => $id);

            $table_name = "tbl_sahyog_renew";
            $this->common_model->update_records($table_name, $params, $where);

            $result['status'] = TRUE;
            $result['message'] = "Renew Details updated successfully.";
        }

        $params = array();
        $params['renewal_date'] = convert_date_ymd($this->input->post('txtDate'));

        $where = array("status" => 1);

        $table_name = "tbl_sahyog_requests";
        $this->common_model->update_records($table_name, $params, $where);

        echo json_encode($result);
    }
}
