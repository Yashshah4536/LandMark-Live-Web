<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Education extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $data['module'] = 'educations/index';
        $data['current_page'] = "education";
        $data['module_title'] = "Education Requests Management";
        $data['page_title'] = CLIENT_NAME . " - Education Requests management";
        $this->load->view('index', $data);
    }

    public function lists()
    {
        $status = $this->input->post('status');
        $option = $this->input->post('option');
        $start_date = $this->input->post('startdate');
        $pfc_no = $this->input->post('pfc_no');

        //$data = $this->landmark_model->education_requests($status, $option);
        $data = $this->landmark_model->education_requests($status, $option, $start_date, $pfc_no);
        if ($status == 10)
        {
            foreach ($data as $k => $row)
            {
                if ($row->paid_amt != '')
                {
                    
                }
                else
                {
                    unset($data[$k]);
                }
            }
        }
        $result['status'] = TRUE;
        $result['current_page'] = "education";
        $result['data'] = $data;
        echo json_encode($result);
    }

    public function get_education_pfc_nos()
    {
        $status = $this->input->post('status');
        $option = $this->input->post('option');
        $start_date = $this->input->post('startdate');

        $data = $this->landmark_model->eduction_requests_pfcs($status, $option, $start_date);

        $result['status'] = TRUE;
        $result['pfc_nos'] = $data;
        echo json_encode($result);
    }

    public function education_view_list($id, $ids)
    {
        $detailsApplication = $this->landmark_model->education_requests_new_details_with_id($ids);

        $appicationName = '';
        foreach ($detailsApplication as $rowApp)
        {
            $appicationName = $rowApp->applicant_id;
            break;
        }
        $e_details = $this->landmark_model->education_requests_new_details($id, $appicationName);
        $data['module'] = 'educations/educationview_list';
        $data['current_page'] = "index";
        $data['module_title'] = "Education Requests Management";
        $data['page_title'] = CLIENT_NAME . " - Education Requests Management";
        $data['e_details'] = $e_details;
        $data['id'] = $id;
        $this->load->view('index', $data);
    }

    public function get_bank_details()
    {
        $id = $this->input->post('id');
        $details = $this->landmark_model->get_education_bank_details($id);
        $result['status'] = TRUE;
        $result['message'] = "Bank Details";
        $result['data'] = $details;
        echo json_encode($result);
    }

    public function delete_bank_check()
    {
        $id = $this->input->post('id');
        $params = array("file_name" => "");
        $where = array("id" => $id);
        $table_name = "tbl_education_requests";
        $id = $this->common_model->update_records($table_name, $params, $where);

        $result['status'] = TRUE;
        $result['message'] = "Bank Check removed successfully. ";
        $result['data'] = $data;
        echo json_encode($result);
    }

    public function delete_file()
    {
        $file_id = $this->input->post('id');
        $id = $this->landmark_model->delete_education_file($file_id);

        $result['status'] = TRUE;
        $result['message'] = "User Document removed successfully. ";
        $result['data'] = $data;
        echo json_encode($result);
    }

    public function add_document()
    {
        $params = array();
        $request_id = $this->input->post('request_id');
        $params['request_id'] = $request_id;

        if (!empty($_FILES['uploadFile']['name']))
        {
            $file_status = upload_image($_FILES['uploadFile'], EDUCATION_CHECK_PATH);
            $params['file_name'] = $file_status['image'];
        }
        $params['description'] = $this->input->post('txtName');
        $table_name = "tbl_education_files";

        $details = $this->common_model->insert_data($table_name, $params);

        $result['current_page'] = "education";
        $result['status'] = TRUE;
        $result['message'] = "Education document added successfully";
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
            $params['bank'] = $txtBankName1;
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
            $file_status = upload_image($_FILES['imgProfile'], EDUCATION_CHECK_PATH);
            $file_name = $file_status['image'];
            $params['file_name'] = str_replace('uploads/education_checks/', '', $file_name);
        }
        if (!empty($txtBankName1) || !empty($txtBranchName1) || !empty($txtAccountName1) || !empty($txtAccountNo1) || !empty($txtIfsc1))
        {
            $where = array("id" => $id);
            $table_name = "tbl_education_requests";
            $id = $this->common_model->update_records($table_name, $params, $where);
        }

        $result['status'] = TRUE;
        $result['message'] = "Bank Details updated successfully. ";
        $result['data'] = $data;
        echo json_encode($result);
    }

    public function change_status()
    {
        $id = $this->input->post('txt_id');
        $status = $this->input->post('ddlStatus');
        $remarks = $this->input->post('txtRemarks');
        $approve_amt = $this->input->post('txtAmount');

        $result['current_page'] = "education";
        $table_name = "tbl_education_requests";
        $where = array("id" => $id);
        $params['status'] = $status;
        $params['remarks'] = $remarks;
        $params['approved_amt'] = $approve_amt;
        $params['approved_date'] = date('Y-m-d H:i:s');

        $details = $this->common_model->update_records($table_name, $params, $where);


        $result['status'] = TRUE;
        $result['message'] = "Education Request status changed";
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
            $params['paid_date'] = convert_date_ymd($datepicker);
            $where = array("id" => $payment_id);
            $table_name = "tbl_education_requests_payment";
            $details = $this->common_model->update_records($table_name, $params, $where);
            $result['status'] = TRUE;
            $result['message'] = "Education Request payment date added successfully";

            // get request id from payment id
            $request_id = $this->landmark_model->get_education_request_id($payment_id);


            $request_staus = $this->landmark_model->check_remaining_payments($request_id);

            if ($request_staus->close_request)
            {
                $params = array();
                $params['status'] = 4;
                $where = array("id" => $request_id);
                $table_name = "tbl_education_requests";
                $details = $this->common_model->update_records($table_name, $params, $where);
                $result['message'] = "Education Request payment amount added successfully & request is closed now ";
            }
        }
        else
        {
            $parts = explode('/', $datepicker);
            $datepicker = $parts[1] . '/' . $parts[0] . '/' . $parts[2];

            $table_name = "tbl_education_requests_payment";

            $params = array();
            $params['paid_amount'] = $txtAmountToPay;
            $params['request_id'] = $request_id;
            $params['remarks'] = $txtRemarks;
            $params['paid_date'] = '0000-00-00 00:00:00';

            $details = $this->common_model->insert_data($table_name, $params);

            $result['current_page'] = "education";
            $result['status'] = TRUE;
            $result['message'] = "Education Request payment amount added successfully";
        }
        echo json_encode($result);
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

    public function get_documents()
    {
        $request_id = $this->input->post('request_id');
        $details = $this->landmark_model->get_documents($request_id);
        $result['details'] = $details;
        $result['status'] = TRUE;
        $result['message'] = "Education Request documents lists";
        echo json_encode($result);
    }

    public function bank_education_report()
    {
        $status = $this->input->get('status');
        // $startdate = $this->input->post('startdate');
        $startdate = $this->input->get('startdate');
        /* if($status == 1)
          { */
        $option = $this->input->post('options');
        $details = $this->landmark_model->get_education_bank_details_final($status, $startdate);

        //print_r($details);die;
        $this->load->library('excel');
        $objPHPExcel = new PHPExcel();
        $objPHPExcel->setActiveSheetIndex(0);
        $objPHPExcel->setActiveSheetIndex(0);
        // set Header
        $range = 'A1:W9999';
        $objPHPExcel->getActiveSheet()
                ->getStyle($range)
                ->getNumberFormat()
                ->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);

        $objPHPExcel->getActiveSheet()->setTitle("INSTRUCTIONS");

        $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Instruction to create the uploadable file');
        $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->SetCellValue('A3', 'Sr. No.');
        $objPHPExcel->getActiveSheet()->SetCellValue('B3', 'Instructions');
        $objPHPExcel->getActiveSheet()->getStyle("A3")->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->getStyle("B3")->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->SetCellValue('A4', '1');
        $objPHPExcel->getActiveSheet()->SetCellValue('B4', 'This file helps in creating the uploadable file for transaction through bulk upload in CIB.');
        $objPHPExcel->getActiveSheet()->SetCellValue('A5', '2');
        $objPHPExcel->getActiveSheet()->SetCellValue('B5', 'All data should be entered into light gold colour shaded cells only. (i.e E1,E2, G1 and A4 to E5004).');
        $objPHPExcel->getActiveSheet()->SetCellValue('A6', '3');
        $objPHPExcel->getActiveSheet()->SetCellValue('B6', 'Cell E1: In this cell, account number should be entered, amount to be reversed in case of failure of transaction. (Mostly this is same as debit account).');
        $objPHPExcel->getActiveSheet()->SetCellValue('A7', '4');
        $objPHPExcel->getActiveSheet()->SetCellValue('B7', 'Cell G1: In this cell, remarks at file level can be entered which will be displayed to checker and during inquiry options.');
        $objPHPExcel->getActiveSheet()->SetCellValue('A8', '5');
        $objPHPExcel->getActiveSheet()->SetCellValue('B8', 'Cell A5 to A5004: In these cells, transaction type should be filled. Only 4 values can be entered into this field depending upon transaction mode. i.e. For fund transfer within bank "WIB", for NEFT "NFT", for RTGS "RTG" and for IMPS "IFC".');


        $objWorkSheet = $objPHPExcel->createSheet(2);
        $objWorkSheet->setTitle("Converter");
        /* $objWorkSheet->SetCellValue('A1', 'Trace Account');
          $objWorkSheet->mergeCells('A1:D1');
          $objWorkSheet->getStyle("A1")->getFill()->applyFromArray(array(
          'type' => PHPExcel_Style_Fill::FILL_SOLID,
          'startcolor' => array(
          'rgb' => '00000'
          )
          ));
          $objWorkSheet->SetCellValue('A2', 'Date of Transaction (Current Date or Future date for scheduled transaction)			');
          $objWorkSheet->mergeCells('A2:D2');
          $objWorkSheet->getStyle("A2")->getFill()->applyFromArray(array(
          'type' => PHPExcel_Style_Fill::FILL_SOLID,
          'startcolor' => array(
          'rgb' => '00000'
          )
          ));

          $objWorkSheet->SetCellValue('E1', '121705001776');
          $objWorkSheet->getStyle("E1")->getFill()->applyFromArray(array(
          'type' => PHPExcel_Style_Fill::FILL_SOLID,
          'startcolor' => array(
          'rgb' => 'FFE699'
          )
          ));
          $objWorkSheet->SetCellValue('E2', date('M d, Y'));
          $objWorkSheet->getStyle("E2")->getFill()->applyFromArray(array(
          'type' => PHPExcel_Style_Fill::FILL_SOLID,
          'startcolor' => array(
          'rgb' => 'FFE699'
          )
          ));

          $styleArray = array(
          'font' => array(
          'bold' => true,
          'color' => array('rgb' => 'FFFFFF'),
          'size' => 11,
          'name' => 'Zurich BT'
          ));
          $objWorkSheet->getStyle('A1')->applyFromArray($styleArray);
          $objWorkSheet->SetCellValue('F1', 'File Reference');
          $objWorkSheet->mergeCells('F1:F2');
          $objWorkSheet->SetCellValue('G1', 'ADHOC');
          $objWorkSheet->mergeCells('G1:H2');
          $objWorkSheet->getStyle("G1")->getFill()->applyFromArray(array(
          'type' => PHPExcel_Style_Fill::FILL_SOLID,
          'startcolor' => array(
          'rgb' => 'FFE699'
          )
          )); */
        $objWorkSheet->SetCellValue('A1', 'Transaction type (Within Bank (WIB)/NEFT (NFT)/RTGS (RTG)/IMPS (IFC))');
        $objWorkSheet->SetCellValue('B1', 'Amount (₹) (Should not be more than 15 digit including decimals and paise)');
        $objWorkSheet->SetCellValue('C1', 'Debit Account no Should be exactly 12 digit');
        $objWorkSheet->SetCellValue('D1', 'IFSC (Always 11 character alphanumeric and 5th character always 0 (zero)) (For ICICI bank accounts keep it blank)');
        $objWorkSheet->SetCellValue('E1', 'Beneficiary Account No (Max length for other bank 34 character alphanumeric and for ICICI Bank 12 digit number )');
        $objWorkSheet->SetCellValue('F1', 'Beneficiary Name (Max length 32 Character) (No Special Character is allowed but Space is allowed)');

        $objWorkSheet->SetCellValue('G1', 'Remarks for Client (should not be more than 21 characters)');
        $objWorkSheet->SetCellValue('H1', 'Remarks for Beneficiary (should not be more than 30 characters)');


        $objWorkSheet->getStyle('A1:A' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
        //$objWorkSheet->getStyle('B4:B' . $objPHPExcel->getActieSheet()->getHighestRow())->getAlignment()->setWrapText(true);
        $objWorkSheet->getStyle('B5:B10485')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
        //$objWorkSheet->getStyle('C4:C' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
        $objWorkSheet->getStyle('C1:C10485')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
        $objWorkSheet->getStyle('D1:D' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
        //$objWorkSheet->getStyle('E4:E' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
        $objWorkSheet->getStyle('E1:E10485')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
        $objWorkSheet->getStyle('F1:F' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
        //$objWorkSheet->getStyle('G4:G' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
        $objWorkSheet->getStyle('G1:G10485')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
        $objWorkSheet->getStyle('H1:H' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);


        $objWorkSheet->getColumnDimension('A')->setWidth(16);
        $objWorkSheet->getColumnDimension('B')->setWidth(16);
        $objWorkSheet->getColumnDimension('C')->setWidth(16);
        $objWorkSheet->getColumnDimension('D')->setWidth(16);
        $objWorkSheet->getColumnDimension('E')->setWidth(16);
        $objWorkSheet->getColumnDimension('F')->setWidth(16);
        $objWorkSheet->getColumnDimension('G')->setWidth(16);
        $objWorkSheet->getColumnDimension('H')->setWidth(16);

        $objWorkSheet->getStyle('A1')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
        $objWorkSheet->getStyle('B1')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
        $objWorkSheet->getStyle('C1')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
        $objWorkSheet->getStyle('D1')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
        $objWorkSheet->getStyle('E1')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
        $objWorkSheet->getStyle('F1')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
        $objWorkSheet->getStyle('G1')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
        $objWorkSheet->getStyle('H1')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
        $styleArray = array(
            'font' => array(
                'bold' => false,
                'color' => array('rgb' => 'FFFFFF'),
                'size' => 11,
                'name' => 'Arial'
            ), 'fill' => array(
                'type' => PHPExcel_Style_Fill::FILL_SOLID,
                'color' => array('rgb' => '000000')
        ));
        $objWorkSheet->getStyle('A1:H1')->applyFromArray($styleArray);




        $file_data = array();
        $file_cnt = 0;


        $row = 0;
        foreach ($details as $list)
        {
            if (strpos($list->bank, "ICICI") !== false)
            {
                $file_data[$file_cnt]->type = "WIB";
            }
            else
            {
                $file_data[$file_cnt]->type = "NFT";
            }
            $name = explode(" ", $list->account_name);
            $remarks = $list->pfc_no;
            $remarks_benf = "DSF";
            $file_data[$file_cnt]->amount = $list->approved_amt;
            $file_data[$file_cnt]->pfc_no = $list->pfc_no;
            $file_data[$file_cnt]->debit_account = "121705001776";
            $file_data[$file_cnt]->member_name = $list->account_name;
            $file_data[$file_cnt]->account_no = $list->account_no;
            $file_data[$file_cnt]->ifsc_code = $list->ifsc_code;
            $file_data[$file_cnt]->row = $row;
            $file_data[$file_cnt]->remarks = $remarks;
            $file_data[$file_cnt]->remarks_benf = $remarks_benf;
            $file_cnt++;
        }

        $rowCount = 2;
        foreach ($file_data as $file)
        {
            $objWorkSheet->SetCellValue('A' . $rowCount, $file->type);
            $objWorkSheet->SetCellValue('B' . $rowCount, $file->amount);
            $objWorkSheet->SetCellValue('C' . $rowCount, $file->debit_account);
            $objWorkSheet->SetCellValue('D' . $rowCount, $file->ifsc_code);
            $objWorkSheet->SetCellValue('E' . $rowCount, trim($file->account_no));
            $objWorkSheet->SetCellValue('F' . $rowCount, $file->member_name);

            $objWorkSheet->SetCellValue('G' . $rowCount, $file->remarks);
            $objWorkSheet->SetCellValue('H' . $rowCount, $file->remarks_benf);
            $rowCount++;
        }
        $staname = '';
        if ($status == 0)
        {
            $staname = 'Pending';
        }
        else if ($status == 1)
        {
            $staname = 'Approved';
        }
        else if ($status == 2)
        {
            $staname = 'DisApproved';
        }
        else if ($status == 3)
        {
            $staname = 'ReApply';
        }
        else if ($status == 4)
        {
            $staname = 'Close';
        }
        //$filename = "LL_" . date("Y-m-d-H-i-s") . "_Sahyog_Loan_Bank_Details.xls";
        $filename = "Education_" . $staname . "_" . date("Y-m-d-H-i-s") . "_Education_Bank_Details.xls";
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        ob_clean();
        $objWriter->save('php://output');
        /* }else{
          $result['status'] = FALSE;
          $result['message'] = "Pending will be not exported. ";
          //$result['data'] = $data;
          echo json_encode($result);
          } */
    }

    public function report()
    {
        $status = $this->input->get('status');
        $option = $this->input->get('options');
        $this->load->library('excel');
        $startdate = $this->input->get('startdate');
        $listInfo = $this->landmark_model->education_requests_report($status, $option, $startdate);

        $objPHPExcel = new PHPExcel();
        $objPHPExcel->setActiveSheetIndex(0);
        $objPHPExcel->setActiveSheetIndex(0);
        // set Header

        $range = 'A1:N9999';
        $objPHPExcel->getActiveSheet()
                ->getStyle($range)
                ->getNumberFormat()
                ->setFormatCode('#');
        $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'PFC NO');
        $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'APPLICANT NAME');
        $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'CATEGORY NAME');
        $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'SUB CATEGORY NAME');
        $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'SCHOOL/COLLEGE NAME');
        $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'APPLIED AMOUNT');
        $objPHPExcel->getActiveSheet()->SetCellValue('G1', 'APPROVED AMOUNT');
        $objPHPExcel->getActiveSheet()->SetCellValue('H1', 'BANK NAME');
        $objPHPExcel->getActiveSheet()->SetCellValue('I1', 'BRANCH NAME');
        $objPHPExcel->getActiveSheet()->SetCellValue('J1', 'IFSC CODE');
        $objPHPExcel->getActiveSheet()->SetCellValue('K1', 'ACCOUNT NAME');
        $objPHPExcel->getActiveSheet()->SetCellValue('L1', 'ACCOUNT NO');
        //$objPHPExcel->getActiveSheet()->SetCellValue('M1', 'CITY');
        $objPHPExcel->getActiveSheet()->SetCellValue('M1', 'DATE OF APPLICATION');
        $this->cellColor($objPHPExcel, 'A1:M1', 'F28A8C');

        // set Row
        $rowCount = 2;
        foreach ($listInfo as $list)
        {
            $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $list->pfc_no);
            $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, strtoupper($list->applicant_name));
            $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, strtoupper($list->category_name));
            $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, strtoupper($list->sub_category_name));
            $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, strtoupper($list->institute_name));
            $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $list->applicant_amt);
            $objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $list->approved_amt);
            $objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, strtoupper($list->bank));
            $objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, strtoupper($list->branch_name));
            $objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $list->ifsc_code);
            $objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, strtoupper($list->account_name));
            $objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $list->account_no);
            //$objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, strtoupper($list->city));
            $objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $list->cdate);
            $rowCount++;
        }
        foreach (range('A', 'M') as $columnID)
        {
            $objPHPExcel->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }
        $staname = '';
        if ($status == 0)
        {
            $staname = 'Pending';
        }
        else if ($status == 1)
        {
            $staname = 'Approved';
        }
        else if ($status == 2)
        {
            $staname = 'DisApproved';
        }
        else if ($status == 3)
        {
            $staname = 'ReApply';
        }
        else if ($status == 4)
        {
            $staname = 'Close';
        }
        $filename = "Education_" . $staname . "_Report" . date("Y-m-d-H-i-s") . ".xls";
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        ob_clean();
        $objWriter->save('php://output');
    }

    public function payment_listing()
    {
        $data['module'] = 'educations/payments';
        $data['module_title'] = "Payment Listing";
        $data['page_title'] = CLIENT_NAME . " - Payment Listing";
        $data['current_page'] = "payment_listing";
        $this->load->view('index', $data);
    }

    public function payement_lists()
    {
        $data = $this->listing_model->payment_list();
        $result['status'] = TRUE;
        $result['data'] = $data;
        $result['current_page'] = "payment_listing";
        echo json_encode($result);
    }

    public function payment_report()
    {
        $data['module'] = 'educations/payment_report';
        $data['module_title'] = "Payment Report";
        $data['page_title'] = CLIENT_NAME . " - Payment Report";
        $data['current_page'] = "payment_report";
        $data['categories'] = $this->landmark_model->get_parent_categories(0);
        $this->load->view('index', $data);
    }

    public function payement_report_lists()
    {
        $start_date = convert_date_ymd($this->input->post('start_date'));
        $end_date = convert_date_ymd($this->input->post('end_date'));
        $expense_type = $this->input->post('expense_type');

        $data = $this->listing_model->payment_report_list($start_date, $end_date, $expense_type);

        $result['status'] = TRUE;
        $result['data'] = $data;
        $result['current_page'] = "payment_report";
        echo json_encode($result);
    }

    public function export_payment_report()
    {
        $start_date = convert_date_ymd($this->input->get('start_date'));
        $end_date = convert_date_ymd($this->input->get('end_date'));
        $expense_type = $this->input->get('expense_type');

        $data = $this->listing_model->payment_report_list($start_date, $end_date, $expense_type);
        export_education_payments('Education_Payments_' . date('Y_m_d_H_i_s') . '.xls', 'Education Payments', $data);
    }
}
