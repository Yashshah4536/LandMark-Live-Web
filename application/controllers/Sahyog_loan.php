<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Sahyog_loan extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $data['module'] = 'sahyog_loan/index';
        $data['module_title'] = "Generate Sahyog Loan";
        $data['page_title'] = CLIENT_NAME . " - Sahyog Loan Report";
        //       $data['parents'] = get_parent_pages();
        // $role = check_role_access($this->session->userdata['logged_in']['USER_ID'], 'group');
        //    $data = $data + set_privilege($role);
        $data['items'] = get_items();
        $data['current_page'] = "sahyog_loan";
        $this->load->view('index', $data);
    }

    public function lists()
    {
        $status = $this->input->post('status');
        $option = $this->input->post('option');
        $startdate = $this->input->post('startdate');
        $requests = $this->landmark_model->get_sahyog_loan_details($status, $option, $startdate);

        $result['status'] = TRUE;
        $result['data'] = $requests;
        $data['current_page'] = "sahyog_loan";
        echo json_encode($result);
    }

    public function change_status()
    {
        $id = $this->input->post('txt_id');
        $status = $this->input->post('ddlStatus');
        $remarks = $this->input->post('txtRemarks');
        $approve_amt = $this->input->post('txtAmount');

        $result['current_page'] = "sahyog_loan";
        $table_name = "tbl_sahyog_loan";
        $where = array("id" => $id);
        $params['status'] = $status;
        $params['remarks'] = $remarks;
        $params['approved_amt'] = $approve_amt;

        $details = $this->common_model->update_records($table_name, $params, $where);


        $result['status'] = TRUE;
        $result['message'] = "Loan status changed";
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

    public function get_bank_details()
    {
        $id = $this->input->post('id');
        $details = $this->landmark_model->get_loan_bank_details($id);
        $result['status'] = TRUE;
        $result['message'] = "Bank Details";
        $result['data'] = $details;
        echo json_encode($result);
    }

    public function bank_loan_report()
    {
        $status = $this->input->get('status');
        $option = $this->input->get('options');
        $startdate = $this->input->get('startdate');
        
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
        /*$objWorkSheet->SetCellValue('A1', 'Trace Account');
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
        ));*/
        $objWorkSheet->SetCellValue('A1', 'Transaction type (Within Bank (WIB)/NEFT (NFT)/RTGS (RTG)/IMPS (IFC))');
        $objWorkSheet->SetCellValue('B1', 'Amount (₹) (Should not be more than 15 digit including decimals and paise)');
        $objWorkSheet->SetCellValue('C1', 'Debit Account no Should be exactly 12 digit');
        $objWorkSheet->SetCellValue('D1', 'IFSC (Always 11 character alphanumeric and 5th character always 0 (zero)) (For ICICI bank accounts keep it blank)');
        $objWorkSheet->SetCellValue('E1', 'Beneficiary Account No (Max length for other bank 34 character alphanumeric and for ICICI Bank 12 digit number )');
        $objWorkSheet->SetCellValue('F1', 'Beneficiary Name (Max length 32 Character) (No Special Character is allowed but Space is allowed)');
        
        $objWorkSheet->SetCellValue('G1', 'Remarks for Client (should not be more than 21 characters)');
        $objWorkSheet->SetCellValue('H1', 'Remarks for Beneficiary (should not be more than 30 characters)');

        /*$objWorkSheet->getStyle('A1:A' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
        $objWorkSheet->getStyle('B1:B' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
        $objWorkSheet->getStyle('C1:C' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
        $objWorkSheet->getStyle('D1:D' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
        $objWorkSheet->getStyle('E1:E' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
        $objWorkSheet->getStyle('F1:F' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
        $objWorkSheet->getStyle('G1:G' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
        $objWorkSheet->getStyle('H1:H' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);*/
        $objWorkSheet->getStyle('A1:A' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
        //$objWorkSheet->getStyle('B4:B' . $objPHPExcel->getActieSheet()->getHighestRow())->getAlignment()->setWrapText(true);
        $objWorkSheet->getStyle('B2:B10485')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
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



        $details = $this->landmark_model->get_sahyog_loan_details($status, $option,$startdate);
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
            $objWorkSheet->SetCellValue('E' . $rowCount, $file->account_no);
            $objWorkSheet->SetCellValue('F' . $rowCount, strtoupper($file->member_name));
            
            $objWorkSheet->SetCellValue('G' . $rowCount, strtoupper($file->remarks));
            $objWorkSheet->SetCellValue('H' . $rowCount, strtoupper($file->remarks_benf));
            $rowCount++;
        }

        $filename = "LL_" . date("Y-m-d-H-i-s") . "_Sahyog_Loan_Bank_Details.xls";
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        ob_clean();
        $objWriter->save('php://output');
    }

    public function loan_report()
    {
        $status = $this->input->get('status');
        $option = $this->input->get('option');
        $startdate = $this->input->get('startdate');
        $this->load->library('excel');
        $listInfo = $this->landmark_model->get_sahyog_loan_details($status, $option,$startdate);

        $objPHPExcel = new PHPExcel();
        $objPHPExcel->setActiveSheetIndex(0);
        $objPHPExcel->setActiveSheetIndex(0);
        // set Header

        $range = 'A1:N9999';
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
        $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Applicant Name');
        $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Total Members');
        $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Mobile No');
        $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Loan Amount');
        $objPHPExcel->getActiveSheet()->SetCellValue('G1', 'Approved Amount');
        $objPHPExcel->getActiveSheet()->SetCellValue('H1', 'Bank Name');
        $objPHPExcel->getActiveSheet()->SetCellValue('I1', 'Branch Name');
        $objPHPExcel->getActiveSheet()->SetCellValue('J1', 'IFSC Code');
        $objPHPExcel->getActiveSheet()->SetCellValue('K1', 'Account Name');
        $objPHPExcel->getActiveSheet()->SetCellValue('L1', 'Account No');
        $objPHPExcel->getActiveSheet()->SetCellValue('M1', 'City');
        $objPHPExcel->getActiveSheet()->SetCellValue('N1', 'Date of Application');
        $this->cellColor($objPHPExcel, 'A1:N1', 'F28A8C');

        // set Row
        $rowCount = 2;
        foreach ($listInfo as $list)
        {
            $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $list->pfc_no);
            $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $list->family_head);
            $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $list->applicant_name);
            $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $list->family_cnt);
            $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $list->mobile_no);
            $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $list->loan_amt);
            $objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $list->approved_amt);
            $objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $list->bank);
            $objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $list->branch_name);
            $objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $list->ifsc_code);
            $objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $list->account_name);
            $objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $list->account_no);
            $objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $list->city);
            $objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, $list->cdate);

            $rowCount++;
        }
        foreach (range('A', 'N') as $columnID)
        {
            $objPHPExcel->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }
        $filename = "LL_Loan_Report" . date("Y-m-d-H-i-s") . ".xls";
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        ob_clean();
        $objWriter->save('php://output');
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

        if (!empty($txtBankName1) || !empty($txtBranchName1) || !empty($txtAccountName1) || !empty($txtAccountNo1) || !empty($txtIfsc1))
        {
            $where = array("id" => $id);
            $table_name = "tbl_sahyog_loan";
            $id = $this->common_model->update_records($table_name, $params, $where);
        }

        $result['status'] = TRUE;
        $result['message'] = "Bank Details updated successfully. ";
        $result['data'] = $data;
        echo json_encode($result);
    }

}
