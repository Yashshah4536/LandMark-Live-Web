<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Medical_help extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $data['module'] = 'medicals/index';
        $data['current_page'] = "medical";
        $data['module_title'] = "Medical Requests Management";
        $data['page_title'] = CLIENT_NAME . " - Medical Requests management";
        $this->load->view('index', $data);
    }

    public function lists()
    {
        $status = $this->input->post('status');
        $option = $this->input->post('option');
        $pfc_no = $this->input->post('pfc_no');

        $data = $this->landmark_model->medical_requests($status, $option, $pfc_no);

        $result['status'] = TRUE;
        $result['current_page'] = "medical";
        $result['data'] = $data;
        echo json_encode($result);
    }

    public function get_medical_pfc_nos()
    {
        $status = $this->input->post('status');
        $option = $this->input->post('option');

        $data = $this->landmark_model->medical_requests_pfcs($status, $option);

        $result['status'] = TRUE;
        $result['pfc_nos'] = $data;
        echo json_encode($result);
    }

    public function view_list($pfc_no, $request_id)
    {
        $details = $this->landmark_model->medical_requests_through_id($request_id);
        $applicant_id = $details->applicant_id;

        $requests = $this->landmark_model->medical_requests_details($pfc_no, $applicant_id, '');
        $year_details = $this->landmark_model->get_medical_requests_yearly($pfc_no, $applicant_id);

        $str_year_details = '';
        foreach ($year_details as $list) 
        {
            if ($str_year_details != '')
                $str_year_details .= ', ';

            $str_year_details .= $list->approved_year . ' => ' . $list->total_amt;
        }

        $result['data'] = $requests;
        $result['year_details'] = $str_year_details;
        $result['module'] = 'medicals/view_list';
        $result['current_page'] = "medical";
        $result['module_title'] = "Medical Requests Management";
        $result['page_title'] = CLIENT_NAME . " - Medical Requests Management";
        $result['details'] = $details;
        $result['pfc_no'] = $pfc_no;

        $this->load->view('index', $result);
    }

    public function get_request()
    {
        $pfc_no = $this->input->post('pfc_no');
        $request_id = $this->input->post('id');

        $details = $this->landmark_model->medical_requests_through_id($request_id);
        $applicant_id = $details->applicant_id;

        $requests = $this->landmark_model->medical_requests_details($pfc_no, $applicant_id, '');

        $data['data'] = $requests;
        $data['status'] = true;
        echo json_encode($data);
    }

    /*public function view_list($pfc_no, $request_id, $is_insurance = 0)
    {
        if ($is_insurance != 1)
        {
            $details = $this->landmark_model->medical_requests_through_id($request_id);
            foreach ($details as $row)
            {
                $applicant_id = $row->applicant_id;
                break;
            }
            $requests = $this->landmark_model->medical_requests_details($pfc_no, $applicant_id, '', $is_insurance);

            if (!empty($requests))
            {
                $result['status'] = true;
                $result['message'] = "Data successfully received";

                // get medical image files
                $cnt = 0;
                foreach ($requests as $request)
                {
                    $data[$cnt] = $request;
                    $medical_files = $this->landmark_model->get_medical_files($request->id);
                    $cnt_prescription = $cnt_discharge = $cnt_bill = $cnt_policy = 0;
                    foreach ($medical_files as $medical_file)
                    {
                        if ($medical_file->file_type == "0")
                        {
                            $data[$cnt]->prescription_files[$cnt_prescription]->file_name = MEDICAL_FILES_URL . $medical_file->file_name;
                            $data[$cnt]->prescription_files[$cnt_prescription++]->file_id = MEDICAL_FILES_URL . $medical_file->id;
                        }
                        if ($medical_file->file_type == "1")
                        {
                            $data[$cnt]->discharge_files[$cnt_discharge]->file_name = MEDICAL_FILES_URL . $medical_file->file_name;
                            $data[$cnt]->discharge_files[$cnt_discharge++]->file_id = MEDICAL_FILES_URL . $medical_file->id;
                        }
                        if ($medical_file->file_type == "2")
                        {
                            $data[$cnt]->bill_files[$cnt_bill]->file_name = MEDICAL_FILES_URL . $medical_file->file_name;
                            $data[$cnt]->bill_files[$cnt_bill++]->file_id = MEDICAL_FILES_URL . $medical_file->id;
                        }
                        if ($medical_file->file_type == "3")
                        {
                            $data[$cnt]->policy_files[$cnt_policy]->file_name = MEDICAL_FILES_URL . $medical_file->file_name;
                            $data[$cnt]->policy_files[$cnt_policy++]->file_id = MEDICAL_FILES_URL . $medical_file->id;
                        }
                    }
                    $data[$cnt]->check_file_name = MEDICAL_CHECK_URL . $request->check_file_name;
                    $cnt++;
                }
                $result['data'] = $data;


                $result['module'] = 'medicals/view_list';
                $result['current_page'] = "index";
                $result['module_title'] = "Medical Requests Management";
                $result['page_title'] = CLIENT_NAME . " - Medical Requests Management";
                $result['details'] = $details;
                $result['pfc_no'] = $pfc_no;

                $this->load->view('index', $result);
            }
        }
        else
        {
            $details = $this->landmark_model->medical_requests_through_id($request_id);
            foreach ($details as $row)
            {
                $applicant_id = $row->applicant_id;
                break;
            }
            $requests = $this->landmark_model->medical_requests_details($pfc_no, $applicant_id, '', $is_insurance);

            if (!empty($requests))
            {
                $result['status'] = true;
                $result['message'] = "Data successfully received";

                // get medical image files
                $cnt = 0;
                foreach ($requests as $request)
                {
                    $data[$cnt] = $request;
                    $medical_files = $this->landmark_model->get_medical_files($request->id);
                    $cnt_prescription = $cnt_discharge = $cnt_bill = $cnt_policy = 0;
                    foreach ($medical_files as $medical_file)
                    {
                        if ($medical_file->file_type == "3")
                        {
                            $data[$cnt]->policy_files[$cnt_policy]->file_name = MEDICAL_FILES_URL . $medical_file->file_name;
                            $data[$cnt]->policy_files[$cnt_policy++]->file_id = MEDICAL_FILES_URL . $medical_file->id;
                        }
                    }
                    $data[$cnt]->check_file_name = MEDICAL_CHECK_URL . $request->check_file_name;
                    $cnt++;
                }
                $result['data'] = $data;


                $result['module'] = 'medicals/view_insurance_list';
                $result['current_page'] = "index";
                $result['module_title'] = "Medical Requests Management";
                $result['page_title'] = CLIENT_NAME . " - Medical Requests Management";
                $result['details'] = $details;
                $result['pfc_no'] = $pfc_no;

                $this->load->view('index', $result);
            }
        }
    }*/

    public function get_bank_details()
    {
        $id = $this->input->post('id');
        $details = $this->landmark_model->get_medical_bank_details($id);
        $result['status'] = TRUE;
        $result['message'] = "Bank Details";
        $result['data'] = $details;
        echo json_encode($result);
    }

    public function update_bank_details()
    {
        $id = $this->input->post('id');

        $txtBankName1 = $this->input->post('txtBankName');
        $txtBranchName1 = $this->input->post('txtBranchName');
        $txtAccountName1 = $this->input->post('txtAccountName');
        $txtAccountNo1 = $this->input->post('txtAccountNo');
        $txtIfsc1 = $this->input->post('txtIfsc');

        $params = array();
        if (!empty($txtBankName1))
        {
            $params['bank_name'] = $txtBankName1;
        }
        if (!empty($txtBranchName1))
        {
            $params['branch_name'] = $txtBranchName1;
        }
        if (!empty($txtAccountName1))
        {
            $params['account_name'] = $txtAccountName1;
        }
        if (!empty($txtAccountNo1))
        {
            $params['account_no'] = $txtAccountNo1;
        }
        if (!empty($txtIfsc1))
        {
            $params['ifsc_code'] = $txtIfsc1;
        }

        if (!empty($_FILES['imgProfile']['name']))
        {
            $file_status = upload_image($_FILES['imgProfile'], MEDICAL_CHECK_PATH);
            $file_name = $file_status['image'];
            $params['check_file_name'] = $file_name;
        }

        if (!empty($txtBankName1) || !empty($txtBranchName1) || !empty($txtAccountName1) || !empty($txtAccountNo1) || !empty($txtIfsc1))
        {
            $where = array("id" => $id);
            $table_name = "tbl_medical_requests";
            $id = $this->common_model->update_records($table_name, $params, $where);
        }

        $result['status'] = TRUE;
        $result['message'] = "Bank Details updated successfully. ";
        $result['data'] = $data;
        echo json_encode($result);
    }

    public function view_files($pfc_no, $request_id)
    {        
        $request_details = $this->landmark_model->medical_requests_through_id($request_id);

        $data_prescription = $data_discharge = $data_bill = $data_policy = array();
        $cnt_prescription = $cnt_discharge = $cnt_bill = $cnt_policy = 0;
        $all_bill_verified = 0;
        
        $medical_files = $this->landmark_model->get_medical_files($request_id);
        foreach ($medical_files as $medical_file)
        {
            if ($medical_file->file_type == "0")
            {
                $data_prescription[$cnt_prescription]->file_name = MEDICAL_FILES_URL . $medical_file->file_name;
                $data_prescription[$cnt_prescription]->row_file_name = $medical_file->file_name;
                $data_prescription[$cnt_prescription++]->file_id = $medical_file->id;
            }
            if ($medical_file->file_type == "1")
            {
                $data_discharge[$cnt_discharge]->file_name = MEDICAL_FILES_URL . $medical_file->file_name;
                $data_discharge[$cnt_discharge]->row_file_name = $medical_file->file_name;
                $data_discharge[$cnt_discharge++]->file_id = $medical_file->id;
            }
            if ($medical_file->file_type == "2")
            {
                $data_bill[$cnt_bill]->file_name = MEDICAL_FILES_URL . $medical_file->file_name;
                $data_bill[$cnt_bill]->row_file_name = $medical_file->file_name;
                $data_bill[$cnt_bill]->medical_amt = $medical_file->medical_amt;
                if ($medical_file->verified_amt > 0 || !empty($medical_file->verified_amt))
                {
                    $data_bill[$cnt_bill]->verified_amt = $medical_file->verified_amt;
                    $data_bill[$cnt_bill]->is_verified = true;
                    $all_bill_verified++;
                }
                else
                {
                    $applicable_amt = $medical_file->medical_amt; //CEIL(($medical_file->medical_amt) / 2);
                    if ($applicable_amt > 100000)
                    {
                        $applicable_amt = 100000;
                    }
                    $data_bill[$cnt_bill]->verified_amt = $applicable_amt;
                }
                $data_bill[$cnt_bill++]->file_id = $medical_file->id;
            }
            if ($medical_file->file_type == "3")
            {
                $data_policy[$cnt_policy]->file_name = MEDICAL_FILES_URL . $medical_file->file_name;
                $data_policy[$cnt_policy]->row_file_name = $medical_file->file_name;
                $data_policy[$cnt_policy++]->file_id = $medical_file->id;
            }
        }

        $cnt_insurance = 0;
        $all_insurance_verified = 0;

        $data_insurance = $this->landmark_model->get_insurance_details($pfc_no, $request_id);
        foreach ($data_insurance as $detail)
        {
            $verified_amt = $detail->verified_amt;
            $data_insurance[$cnt_insurance]->age = get_age($detail->birthdate);

            $data_insurance[$cnt_insurance]->is_verified = 0;
            if ($verified_amt  > 0 || !empty($verified_amt))
            {
                $data_insurance[$cnt_insurance]->is_verified = 1;
                $data_insurance[$cnt_insurance]->verified_amt = $detail->verified_amt;

                $all_insurance_verified++;
            }
            else
            {
                $applicable_amt = $detail->insurance_amount;
                if ($applicable_amt > 100000)
                {
                    $applicable_amt = 100000;
                }
                $data_insurance[$cnt_insurance]->verified_amt = $applicable_amt;
            }

            $cnt_insurance++;
        }

        $result['data_prescription'] = $data_prescription;
        $result['data_discharge'] = $data_discharge;
        $result['data_bill'] = $data_bill;
        $result['data_policy'] = $data_policy;
        $result['data_insurance'] = $data_insurance;
        $result['module'] = 'medicals/view_files';
        $result['current_page'] = "medical";
        $result['module_title'] = "Medical Requests Management";
        $result['page_title'] = CLIENT_NAME . " - Medical Requests Management";
        $result['pfc_no'] = $pfc_no;
        $result['request_id'] = $request_id;
        $result['request_status'] = $request_details->status;
        $result['request_details'] = $request_details;
        $result['all_bill_verified'] = (count($data_bill) == $all_bill_verified);
        $result['all_insurance_verified'] = (count($data_insurance) == $all_insurance_verified);

        $this->load->view('index', $result);
    }

    /*public function view_files($pfc_no, $request_id, $file_type)
    {
        $medical_files = $this->landmark_model->get_medical_files($request_id, $file_type);
        $cnt_prescription = $cnt_discharge = $cnt_bill = $cnt_policy = 0;
        foreach ($medical_files as $medical_file)
        {

            if ($medical_file->file_type == "0" && $file_type == "prescription_files")
            {
                $data[$cnt_prescription]->file_name = MEDICAL_FILES_URL . $medical_file->file_name;
                $data[$cnt_prescription]->row_file_name = $medical_file->file_name;
                $data[$cnt_prescription++]->file_id = $medical_file->id;

                $result['subpage_title'] = "Prescription Files";
            }
            if ($medical_file->file_type == "1" && $file_type == "discharge_files")
            {
                $data[$cnt_discharge]->file_name = MEDICAL_FILES_URL . $medical_file->file_name;
                $data[$cnt_discharge]->row_file_name = $medical_file->file_name;
                $data[$cnt_discharge++]->file_id = $medical_file->id;
                $result['subpage_title'] = "Discharge Files";
            }
            if ($medical_file->file_type == "2" && $file_type == "bill_files")
            {
                $data[$cnt_bill]->file_name = MEDICAL_FILES_URL . $medical_file->file_name;
                $data[$cnt_bill]->row_file_name = $medical_file->file_name;
                $data[$cnt_bill]->medical_amt = $medical_file->medical_amt;
                if ($medical_file->verified_amt > 0 || !empty($medical_file->verified_amt))
                {
                    $data[$cnt_bill]->verified_amt = $medical_file->verified_amt;
                    $data[$cnt_bill]->is_verified = true;
                }
                else
                {
                    $applicable_amt = $medical_file->medical_amt; //CEIL(($medical_file->medical_amt) / 2);
                    if ($applicable_amt > 100000)
                    {
                        $applicable_amt = 100000;
                    }
                    $data[$cnt_bill]->verified_amt = $applicable_amt;
                }
                $data[$cnt_bill++]->file_id = $medical_file->id;
                $result['subpage_title'] = "Bill Files";
            }
            if ($medical_file->file_type == "3" && $file_type == "policy_files")
            {
                $data[$cnt_policy]->file_name = MEDICAL_FILES_URL . $medical_file->file_name;
                $data[$cnt_policy]->row_file_name = $medical_file->file_name;
                $data[$cnt_policy++]->file_id = $medical_file->id;
                $result['subpage_title'] = "Policy Files";
            }
        }
        $result['data'] = $data;


        $result['file_type'] = $file_type;
        $result['module'] = 'medicals/view_files';
        $result['current_page'] = "index";
        $result['module_title'] = "Medical Requests Management";
        $result['page_title'] = CLIENT_NAME . " - Medical Requests Management";
        $result['pfc_no'] = $pfc_no;
        $result['request_id'] = $request_id;

        $this->load->view('index', $result);
    }*/

    public function delete_file()
    {
        $file_id = $this->input->post('id');
        $id = $this->landmark_model->delete_medical_file($file_id);

        $result['status'] = TRUE;
        $result['message'] = "Medical file removed successfully. ";
        $result['data'] = $data;
        echo json_encode($result);
    }

    public function add_file()
    {
        $request_id = $this->input->post('request_id');
        $pfc_no = $this->input->post('pfc_no');
        $file_type = $this->input->post('file_type');
        $amount = $this->input->post('amount');

        if (!empty($_FILES['file_obj']['name']))
        {
            upload_medical_file($_FILES['file_obj'], MEDICAL_FILES_PATH, $request_id, $file_type, $amount);
        }

        $result['status'] = TRUE;
        $result['message'] = "Medical file uploaded successfully. ";

        echo json_encode($result);
    }

    public function verify_bill()
    {
        $file_id = $this->input->post('id');
        $verified_amt = $this->input->post('verified_amt');
        $table_name = "tbl_medical_files";

        $params = array();
        $params['verified_amt'] = $verified_amt;
        $where = array("id" => $file_id);
        $id = $this->common_model->update_records($table_name, $params, $where);
        $result['status'] = TRUE;
        $result['message'] = "Medical bill amount verified successfully. ";

        // get current status of request. 

        $request_details = $this->landmark_model->get_medical_request_status($file_id);
        if ($request_details->status == 0)
        {
            $medical_bill_files = $this->landmark_model->get_medical_bill_files($request_details->request_id);
            if ($medical_bill_files->count == 0)
            {
                $params = array();
                $params['status'] = 1;

                $where = array('id' => $request_details->request_id);
                $table_name = "tbl_medical_requests";
                $request_id = $this->common_model->update_records($table_name, $params, $where);
            }
        }

        echo json_encode($result);
    }

    public function verify_bill_all()
    {
        $request_id = $this->input->post('request_id');

        $file_ids = explode(",", $this->input->post('file_ids'));
        $verified_amts = explode(",", $this->input->post('verified_amts'));

        $table_name = "tbl_medical_files";

        $cnt = 0;
        foreach ($verified_amts as $verified_amt) 
        {
            $params = array();
            $params['verified_amt'] = $verified_amt;
            
            $where = array("id" => $file_ids[$cnt]);
            
            $this->common_model->update_records($table_name, $params, $where);

            $cnt++;
        }

        // get current status of request. 

        $request_details = $this->landmark_model->medical_requests_through_id($request_id);
        if ($request_details->status == 0)
        {
            $medical_bill_files = $this->landmark_model->get_medical_bill_files($request_id);
            if ($medical_bill_files->count == 0)
            {
                $params = array();
                $params['status'] = 1;

                $where = array('id' => $request_id);
                $table_name = "tbl_medical_requests";
                $request_id = $this->common_model->update_records($table_name, $params, $where);
            }
        }

        $result['status'] = TRUE;
        $result['message'] = "All Medical bill amount verified successfully. ";

        echo json_encode($result);
    }

    public function change_status()
    {
        $id = $this->input->post('txt_id');
        $status = $this->input->post('ddlStatus');
        $remarks = $this->input->post('txtRemarks');
        $expense_type = $this->input->post('expense_type');
        $approved_amt = $this->input->post('txtAmount');

        $result['current_page'] = "medical";
        $table_name = "tbl_medical_requests";
        $where = array("id" => $id);
        $params = array();
        $params['status'] = $status;
        $params['remarks'] = $remarks;
        $params['approved_amt'] = $approved_amt;
        $params['approved_date'] = date('Y-m-d H:i:s');
        $details = $this->common_model->update_records($table_name, $params, $where);

        /*
          if ($expense_type == 1 && $status == 1)
          {
          $params = array();
          $params['verified_amt'] = $verified_amt;

          $where = array("request_id" => $id, "medical_amt != 0");

          $table_name = "tbl_medical_files";
          $file_id = $this->common_model->update_records($table_name, $params, $where);
          }
         */
        $result['status'] = TRUE;
        $result['message'] = "Medical Request status changed";
        echo json_encode($result);
    }

    public function disapprove_status()
    {
        $id = $this->input->post('id');
        $status = $this->input->post('status');
        $remarks = $this->input->post('txtRemarks');
        $expense_type = $this->input->post('expense_type');

        $table_name = "tbl_medical_requests";
        $where = array("id" => $id);
        $params = array();
        $params['status'] = $status;
        $params['remarks'] = $remarks;
        $details = $this->common_model->update_records($table_name, $params, $where);

        $result['current_page'] = "medical";
        $result['status'] = TRUE;
        $result['message'] = "Medical Request status changed";

        echo json_encode($result);
    }

    public function paid_amount_add()
    {

        $request_id = $this->input->post('request_id');
        $txtAmountToPay = $this->input->post('txtAmountToPay');
        $txtRemarks = $this->input->post('txtRemarks');
        $is_edit = $this->input->post('is_edit');
        $payment_id = $this->input->post('payment_id');
        $datepicker = $this->input->post('datepicker');
        //is_edit //payment_id

        if ($is_edit)
        {
            $params = array();
            $params['paid_date'] = convert_date_ymd($datepicker);// date('Y-m-d', strtotime($datepicker));
            $where = array("id" => $payment_id);
            $table_name = "tbl_medical_requests_payments";
            $details = $this->common_model->update_records($table_name, $params, $where);
            $result['status'] = TRUE;
            $result['message'] = "Medical Request payment date updated successfully.";

            // get request id from payment id
            $request_id = $this->landmark_model->get_medical_request_id($payment_id);

            $request_staus = $this->landmark_model->check_remaining_medical_payments($request_id);
            
            if ($request_staus->close_request)
            {
                $params = array();
                $params['status'] = 4;
                $where = array("id" => $request_id);
                $table_name = "tbl_medical_requests";
                $details = $this->common_model->update_records($table_name, $params, $where);
                $result['message'] = "Medical Request payment amount added successfully & request is closed now.";
            }
        }
        else
        {
            $table_name = "tbl_medical_requests_payments";

            $params = array();
            $params['paid_amount'] = $txtAmountToPay;
            $params['request_id'] = $request_id;
            $params['remarks'] = $txtRemarks;
            $params['paid_initiate_date'] = convert_date_ymd($datepicker);// date('Y-m-d', strtotime($datepicker));
            $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];

            $details = $this->common_model->insert_data($table_name, $params);

            $result['current_page'] = "medical";
            $result['status'] = TRUE;
            $result['message'] = "Medical request payment amount added successfully";
        }
        echo json_encode($result);
    }

    public function payment_listing()
    {
        $data['module'] = 'medicals/payments';
        $data['module_title'] = "Payment Listing";
        $data['page_title'] = CLIENT_NAME . " - Payment Listing";
        $data['current_page'] = "medical_payments";
        $this->load->view('index', $data);
    }

    public function payement_lists()
    {
        $data = $this->listing_model->medical_payment_list();
        $result['status'] = TRUE;
        $result['data'] = $data;
        $result['current_page'] = "medical_payments";
        echo json_encode($result);
    }

    public function payment_report()
    {
        $data['module'] = 'medicals/payment_report';
        $data['module_title'] = "Payment Report";
        $data['page_title'] = CLIENT_NAME . " - Payment Report";
        $data['current_page'] = "medical_payment_report";
        $this->load->view('index', $data);
    }

    public function payement_report_lists()
    {
        $start_date = convert_date_ymd($this->input->post('start_date'));
        $end_date = convert_date_ymd($this->input->post('end_date'));
        $expense_type = $this->input->post('expense_type');

        $data = $this->listing_model->medical_payment_report_list($start_date, $end_date, $expense_type);

        $result['status'] = TRUE;
        $result['data'] = $data;
        $result['current_page'] = "medical_payment_report";
        echo json_encode($result);
    }

    public function rotate_image()
    {
        $image = $this->input->post('img');
        $rotateFilename = MEDICAL_FILES_PATH . $image; // PATH
        $degrees = 90;
        $fileType = strtolower(substr($image, strrpos($image, '.') + 1));

        if ($fileType == 'png')
        {
            header('Content-type: image/png');
            $source = imagecreatefrompng($rotateFilename);
            $bgColor = imagecolorallocatealpha($source, 255, 255, 255, 127);
            // Rotate
            $rotate = imagerotate($source, $degrees, $bgColor);
            imagesavealpha($rotate, true);
            imagepng($rotate, $rotateFilename);
        }

        if ($fileType == 'jpg' || $fileType == 'jpeg')
        {
            header('Content-type: image/jpeg');
            $source = imagecreatefromjpeg($rotateFilename);
            // Rotate
            $rotate = imagerotate($source, $degrees, 0);
            imagejpeg($rotate, $rotateFilename);
        }

        // Free the memory
        imagedestroy($source);
        imagedestroy($rotate);

        $data['status'] = true;
        $data['message'] = " Image rotated";
        echo json_encode($data);
    }

    /*public function view_insurance_details($pfc_no, $request_id)
    {
        $file_type = "policy_files";

        $medical_files = $this->landmark_model->get_medical_files($request_id, $file_type);
        $cnt_policy = 0;
        foreach ($medical_files as $medical_file)
        {
            if ($medical_file->file_type == "3" && $file_type == "policy_files")
            {
                $files[$cnt_policy]->file_name = MEDICAL_FILES_URL . $medical_file->file_name;
                $files[$cnt_policy]->row_file_name = $medical_file->file_name;
                $files[$cnt_policy++]->file_id = $medical_file->id;
            }
        }

        $details = $this->landmark_model->get_insurance_details($pfc_no, $request_id);
        $cnt = 0;
        foreach ($details as $detail)
        {
            $verified_amt = $detail->verified_amt;
            $details[$cnt]->age = get_age($detail->birthdate);

            /*
            if ($details[$cnt]->age >= 21 && $details[$cnt]->age <= 35)
            {
                $details[$cnt]->verified_amt = 1500;
            }
            if ($details[$cnt]->age >= 36 && $details[$cnt]->age <= 55)
            {
                $details[$cnt]->verified_amt = 2200;
            }
            if ($details[$cnt]->age >= 56 && $details[$cnt]->age < 65)
            {
                $details[$cnt]->verified_amt = 2500;
            }
            if ($details[$cnt]->age >= 65)
            {
                $details[$cnt]->verified_amt = 4000;
            }
            */

      /*      $details[$cnt]->is_verified = 0;
            if ($verified_amt  > 0 || !empty($verified_amt))
            {
                $details[$cnt]->is_verified = 1;
                $details[$cnt]->verified_amt = $detail->verified_amt;
            }
            else
            {
                $applicable_amt = $detail->insurance_amount;
                if ($applicable_amt > 100000)
                {
                    $applicable_amt = 100000;
                }
                $details[$cnt]->verified_amt = $applicable_amt;
            }

            $cnt++;
        }

        $result['data'] = $details;
        $result['files'] = $files;
        $result['subpage_title1'] = "Policy Files";
        $result['subpage_title2'] = "Policy Member Details";
        $result['module'] = 'medicals/insurance_details';
        $result['current_page'] = "index";
        $result['module_title'] = "Medical Requests Management";
        $result['page_title'] = CLIENT_NAME . " - Medical Requests Management";
        $result['pfc_no'] = $pfc_no;
        $result['request_id'] = $request_id;

        $this->load->view('index', $result);
    }*/

    public function verify_amt()
    {
        $file_id = $this->input->post('id');
        $verified_amt = $this->input->post('verified_amt');
        $table_name = "tbl_medical_insurance";

        $params = array();
        $params['verified_amt'] = $verified_amt;
        $where = array("id" => $file_id);
        $id = $this->common_model->update_records($table_name, $params, $where);
        $result['status'] = TRUE;
        $result['message'] = "Insurance amount verified successfully. ";

        // get current status of request. 

        $request_details = $this->landmark_model->get_insurance_request_status($file_id);
        if ($request_details->status == 0)
        {
            $insurance_count = $this->landmark_model->get_insurance_count($request_details->request_id);
            if ($insurance_count->count == 0)
            {
                $params = array();
                $params['status'] = 1;

                $where = array('id' => $request_details->request_id);
                $table_name = "tbl_medical_requests";
                $request_id = $this->common_model->update_records($table_name, $params, $where);
            }
        }

        echo json_encode($result);
    }

    public function verify_amt_all()
    {
        $request_id = $this->input->post('request_id');

        $file_ids = explode(",", $this->input->post('file_ids'));
        $verified_amts = explode(",", $this->input->post('verified_amts'));

        $table_name = "tbl_medical_insurance";

        $cnt = 0;
        foreach ($verified_amts as $verified_amt) 
        {
            $params = array();
            $params['verified_amt'] = $verified_amt;
            
            $where = array("id" => $file_ids[$cnt]);
            
            $id = $this->common_model->update_records($table_name, $params, $where);

            $cnt++;
        }

        // get current status of request. 

        $request_details = $this->landmark_model->medical_requests_through_id($request_id);
        if ($request_details->status == 0)
        {
            $insurance_count = $this->landmark_model->get_insurance_count($request_id);
            if ($insurance_count->count == 0)
            {
                $params = array();
                $params['status'] = 1;

                $where = array('id' => $request_id);
                $table_name = "tbl_medical_requests";
                $request_id = $this->common_model->update_records($table_name, $params, $where);
            }
        }

        $result['status'] = TRUE;
        $result['message'] = "All insurance amount verified successfully. ";

        echo json_encode($result);
    }

    public function insurance_change_status($pfc_no, $request_id, $expense_type)
    {
        $details = $this->landmark_model->get_insurance_details($pfc_no, $request_id);
        $cnt = 0;
        foreach ($details as $detail)
        {
            $details[$cnt]->age = get_age($detail->birthdate);
            
            $details[$cnt]->approve_amt = 0;
            
            if ($details[$cnt]->age >= 21 && $details[$cnt]->age <= 35)
            {
                $details[$cnt]->approve_amt = 1500;
            }
            if ($details[$cnt]->age >= 36 && $details[$cnt]->age <= 55)
            {
                $details[$cnt]->approve_amt = 2200;
            }
            if ($details[$cnt]->age >= 56 && $details[$cnt]->age < 65)
            {
                $details[$cnt]->approve_amt = 2500;
            }
            if ($details[$cnt]->age >= 65)
            {
                $details[$cnt]->approve_amt = 4000;
            }            

            if ($details[$cnt]->approve_amt  > $detail->verified_amt)
            {
                $details[$cnt]->approve_amt = $detail->verified_amt;
            }

            $cnt++;
        }

        $result['data'] = $details;
        $result['subpage_title'] = "Change Status of Medical Requests";
        $result['module'] = 'medicals/insurance_change_status';
        $result['current_page'] = "medical";
        $result['module_title'] = "Medical Requests Management";
        $result['page_title'] = CLIENT_NAME . " - Medical Requests Management";
        $result['pfc_no'] = $pfc_no;
        $result['request_id'] = $request_id;
        $result['expense_type'] = $expense_type;

        $this->load->view('index', $result);
    }

    public function insurance_update_status()
    {
        $id = $this->input->post('txt_id');
        $status = $this->input->post('ddlStatus');
        $remarks = $this->input->post('txtRemarks');
        $expense_type = $this->input->post('expense_type');
        $approved_amt = $this->input->post('txtApprovedAmount');

        $result['current_page'] = "medical";
        $table_name = "tbl_medical_requests";
        $where = array("id" => $id);
        $params = array();
        $params['status'] = $status;
        $params['remarks'] = $remarks;
        $params['approved_amt'] = $approved_amt;
        $params['approved_date'] = date('Y-m-d H:i:s');
        $details = $this->common_model->update_records($table_name, $params, $where);

        $result['status'] = TRUE;
        $result['message'] = "Medical Request status changed";

        echo json_encode($result);
    }

    public function export_payment_report()
    {
        $start_date = convert_date_ymd($this->input->get('start_date'));
        $end_date = convert_date_ymd($this->input->get('end_date'));
        $expense_type = $this->input->get('expense_type');

        $data = $this->listing_model->medical_payment_report_list($start_date, $end_date, $expense_type);        
        export_medical_payments('Medical_Payments_' . date('Y_m_d_H_i_s') . '.xls', 'Medical Payments', $data);
    }
}
