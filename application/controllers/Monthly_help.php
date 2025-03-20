<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Monthly_help extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $data['module'] = 'monthly_help/index';
        $data['module_title'] = "Generate Monthly Help";
        $data['page_title'] = CLIENT_NAME . " - Generate Monthly Help";
        //       $data['parents'] = get_parent_pages();
        // $role = check_role_access($this->session->userdata['logged_in']['USER_ID'], 'group');
        //    $data = $data + set_privilege($role);
        $data['current_page'] = "monthly_help";
        $this->load->view('index', $data);
    }

    public function delete()
    {
        $id = $this->input->post('id');
        $params = array('is_deleted' => 1);
        $where = array('id' => $id);
        $table_name = "tbl_monthly_help";
        $id = $this->common_model->update_records($table_name, $params, $where);
        $data['status'] = TRUE;
        $data['message'] = "Monthly Help Deleted Successfully";
        echo json_encode($data);
    }

    public function generate()
    {
        $params = array();
        $months = $this->input->post('ddlMonth');
        $params['year'] =  $this->input->post('ddlYear');
        $arr_months = explode(",", $months);
        //print_r($arr_months);
         $help_exists = $this->landmark_model->check_monthly_help($arr_months[0], $arr_months[1], $arr_months[2]);
        //print_r($help_exists);
        //die;
        if (empty($help_exists))
        {


            $params['months'] = $months;
            $params['months_cnt'] = count($arr_months);
            $params['vadil_amt'] = $this->input->post('txtVadilAmt');
            $params['monthly_amt'] = $this->input->post('txtMonthlyAmt');
            $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];
            $params['created_date'] = date('Y-m-d H:i:s');

            $table_name = "tbl_monthly_help";
            $help_id = $this->common_model->insert_data($table_name, $params);
            $data['status'] = TRUE;
            $data['message'] = "Help Generated Successfully";
        }
        else
        {
            $data['status'] = FALSE;
            $data['message'] = "Monthly Help Already Exists";
        }
        echo json_encode($data);
    }

    public function list_helps()
    {
        $data['module'] = 'monthly_help/list';
        $data['module_title'] = "List for generated Monthly Helps";
        $data['page_title'] = CLIENT_NAME . " - List for generated Monthly Helps";
        $data['current_page'] = "list_monthly_helps";
        $this->load->view('index', $data);
    }

    public function helps()
    {
        // get list of helps
        $helps = $this->landmark_model->get_monthly_helps();
        $cnt = 0;
        foreach ($helps as $help)
        {
            $month_names = "";
            $months = explode(",", $help->months);
            foreach ($months as $month)
            {
                $month_names .= get_month_name($month) . ",";
            }
            $helps[$cnt]->month_names = substr_replace($month_names, "", -1);
            $cnt++;
        }
        $result['status'] = TRUE;
        $result['data'] = $helps;
        $result['current_page'] = "help_lists";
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

    public function download_help($id)
    {
        $this->load->library('excel');
        $monthly_help = $this->landmark_model->get_monthly_help_details($id);
        $details = $this->landmark_model->monthly_help_family_details();
        $objPHPExcel = new PHPExcel();
        $objPHPExcel->setActiveSheetIndex(0);
        $objPHPExcel->setActiveSheetIndex(0);
        // set Header
        $range = 'A1:W9999';
        $objPHPExcel->getActiveSheet()
                ->getStyle($range)
                ->getNumberFormat()
                ->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);

        $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Sr No');
        $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'PFC No');
        $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Family Head Name');
        $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Mobile No');
        $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'VS');
        $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'VS Base Amount');
        $objPHPExcel->getActiveSheet()->SetCellValue('G1', '');
        $objPHPExcel->getActiveSheet()->SetCellValue('H1', 'VP');
        $objPHPExcel->getActiveSheet()->SetCellValue('I1', 'VP Base Amount');
        $objPHPExcel->getActiveSheet()->SetCellValue('J1', '');
        $objPHPExcel->getActiveSheet()->SetCellValue('K1', 'Total Amount');
        $objPHPExcel->getActiveSheet()->SetCellValue('L1', 'VS Bank Name');
        $objPHPExcel->getActiveSheet()->SetCellValue('M1', 'VS Account Name');
        $objPHPExcel->getActiveSheet()->SetCellValue('N1', 'VS Account No');
        $objPHPExcel->getActiveSheet()->SetCellValue('O1', 'VS Branch Name');
        $objPHPExcel->getActiveSheet()->SetCellValue('P1', 'VS IFSC Code');
        $objPHPExcel->getActiveSheet()->SetCellValue('Q1', 'VP Bank Name');
        $objPHPExcel->getActiveSheet()->SetCellValue('R1', 'VP Account Name');
        $objPHPExcel->getActiveSheet()->SetCellValue('S1', 'VP Account No');
        $objPHPExcel->getActiveSheet()->SetCellValue('T1', 'VP Branch Name');
        $objPHPExcel->getActiveSheet()->SetCellValue('U1', 'VP IFSC Code');
        $objPHPExcel->getActiveSheet()->SetCellValue('V1', 'Address');
        $objPHPExcel->getActiveSheet()->SetCellValue('W1', 'City');
        $objPHPExcel->getActiveSheet()->SetCellValue('X1', 'Date of Application');
        $this->cellColor($objPHPExcel, 'A1:X1', 'F28A8C');
        $rowCount = 2;
        $rowCountSr = 1;
		
		$monthly_help_sum = 0;
		$monthly_help_vs_sum = 0;
		$monthly_help_vp_sum = 0;
		$monthly_help_j_sum = 0;
		$monthly_help_g_sum = 0;
		$monthly_help_valid_sum = 0;
		$total_amt_sum = 0;
        foreach ($details as $list)
        {
            if ($list->member_name <> "" && ($list->vp_cnt > 0 || $list->vs_cnt > 0))
            {
                $total_amt = (($list->vs_cnt * $monthly_help->vadil_amt * $monthly_help->months_cnt) + ($list->vp_cnt * $monthly_help->monthly_amt * $monthly_help->months_cnt));

                $monthly_amt = $total_amt / $monthly_help->months_cnt;
                if ($monthly_amt < 2000)
                {
                    $monthly_amt = 2000;
                    $total_amt = $monthly_amt * $monthly_help->months_cnt;
                }
				$monthly_help_sum += $monthly_help->vadil_amt;
				$monthly_help_vs_sum += $list->vs_cnt;
				$monthly_help_vp_sum += $list->vp_cnt;
				$monthly_help_j_sum += $list->vp_cnt * $monthly_help->monthly_amt * $monthly_help->months_cnt;
				$monthly_help_g_sum += ($list->vs_cnt * $monthly_help->vadil_amt * $monthly_help->months_cnt);
				$monthly_help_valid_sum += $monthly_help->monthly_amt;
				$total_amt_sum += $total_amt;
				
                $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $rowCountSr);
				$rowCountSr++;
                $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $list->pfc_no);
                $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $list->member_name);
                $objPHPExcel->getActiveSheet()->setCellValueExplicit('D' . $rowCount, $list->mobile_no, PHPExcel_Cell_DataType::TYPE_STRING);
                $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $list->vs_cnt);
                $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $monthly_help->vadil_amt);
                $objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, ($list->vs_cnt * $monthly_help->vadil_amt * $monthly_help->months_cnt));
                $objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $list->vp_cnt);
                //$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $list->vp_cnt);
                //$objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $list->vp_cnt);
                $objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $monthly_help->monthly_amt);
                $objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, ($list->vp_cnt * $monthly_help->monthly_amt * $monthly_help->months_cnt));
                $objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $total_amt);
                $objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $list->vs_bank);
                $objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $list->vs_account_name);
                $objPHPExcel->getActiveSheet()->setCellValueExplicit('N' . $rowCount, $list->vs_account_no, PHPExcel_Cell_DataType::TYPE_STRING);
                $objPHPExcel->getActiveSheet()->SetCellValue('O' . $rowCount, $list->vs_branch_name);
                $objPHPExcel->getActiveSheet()->SetCellValue('P' . $rowCount, $list->vs_ifsc_code);
                $objPHPExcel->getActiveSheet()->SetCellValue('Q' . $rowCount, $list->vp_bank);
                $objPHPExcel->getActiveSheet()->SetCellValue('R' . $rowCount, $list->vp_account_name);
                $objPHPExcel->getActiveSheet()->setCellValueExplicit('S' . $rowCount, $list->vp_account_no, PHPExcel_Cell_DataType::TYPE_STRING);
                $objPHPExcel->getActiveSheet()->SetCellValue('T' . $rowCount, $list->vp_branch_name);
                $objPHPExcel->getActiveSheet()->SetCellValue('U' . $rowCount, $list->vp_ifsc_code);
                $objPHPExcel->getActiveSheet()->SetCellValue('V' . $rowCount, $list->address);
                $objPHPExcel->getActiveSheet()->getStyle('V' . $rowCount)->getAlignment()->setWrapText(true);
                $objPHPExcel->getActiveSheet()->SetCellValue('W' . $rowCount, $list->city);
                $objPHPExcel->getActiveSheet()->SetCellValue('X' . $rowCount, $list->cdate);

                $rowCount++;
            }
			
			
			
        }
		$newRowCount = $rowCount + 1;
		$objPHPExcel->getActiveSheet()->SetCellValue('E' . $newRowCount, $monthly_help_vs_sum);
		$objPHPExcel->getActiveSheet()->getStyle('E' . $newRowCount)->getFont()->setBold(true);
		$objPHPExcel->getActiveSheet()->SetCellValue('F' . $newRowCount, $monthly_help_sum);
		$objPHPExcel->getActiveSheet()->getStyle('F' . $newRowCount)->getFont()->setBold(true);
		$objPHPExcel->getActiveSheet()->SetCellValue('H' . $newRowCount, $monthly_help_vp_sum);
		$objPHPExcel->getActiveSheet()->getStyle('H' . $newRowCount)->getFont()->setBold(true);
		$objPHPExcel->getActiveSheet()->SetCellValue('J' . $newRowCount, $monthly_help_j_sum);
		$objPHPExcel->getActiveSheet()->getStyle('J' . $newRowCount)->getFont()->setBold(true);
		$objPHPExcel->getActiveSheet()->SetCellValue('I' . $newRowCount, $monthly_help_valid_sum);
		$objPHPExcel->getActiveSheet()->getStyle('I' . $newRowCount)->getFont()->setBold(true);
		$objPHPExcel->getActiveSheet()->SetCellValue('K' . $newRowCount, $total_amt_sum);
		$objPHPExcel->getActiveSheet()->getStyle('K' . $newRowCount)->getFont()->setBold(true);
		$objPHPExcel->getActiveSheet()->SetCellValue('G' . $newRowCount, $monthly_help_g_sum);
		$objPHPExcel->getActiveSheet()->getStyle('G' . $newRowCount)->getFont()->setBold(true);
		
        foreach (range('A', 'X') as $columnID)
        {
            $objPHPExcel->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }
        $filename = "LL_" . date("Y-m-d-H-i-s") . "_Sahyog_Monthly_help.xls";
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        ob_clean();
        $objWriter->save('php://output');
    }

    public function bank_file($id)
    {
     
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

        /*$objWorkSheet->getStyle('A4:A' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
        $objWorkSheet->getStyle('B4:B' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
        $objWorkSheet->getStyle('C4:C' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
        $objWorkSheet->getStyle('D4:D' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
        $objWorkSheet->getStyle('E4:E' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
        $objWorkSheet->getStyle('F4:F' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
        $objWorkSheet->getStyle('G4:G' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
        $objWorkSheet->getStyle('H4:H' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);*/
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
        $objWorkSheet->getColumnDimension('C')->setWidth(20);
        $objWorkSheet->getColumnDimension('D')->setWidth(20);
        $objWorkSheet->getColumnDimension('E')->setWidth(25);
        $objWorkSheet->getColumnDimension('F')->setWidth(25);
        $objWorkSheet->getColumnDimension('G')->setWidth(25);
        $objWorkSheet->getColumnDimension('H')->setWidth(25);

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
                'color' => array('rgb' => '000000'),
                'size' => 10,
                'name' => 'Caliri'
            ), 'fill' => array(
                'type' => PHPExcel_Style_Fill::FILL_SOLID,
                'color' => array('rgb' => 'FFFFFF')
        ));
        $objWorkSheet->getStyle('A1:H1')->applyFromArray($styleArray);

        $monthly_help = $this->landmark_model->get_monthly_help_details($id);


        $arrMonths = explode(",", $monthly_help->months);
        foreach ($arrMonths as $month)
        {
            $month_names .= get_month_name($month) . "-";
        }
        $month_names = substr_replace($month_names, "", -1);
        $month_names = $month_names . " 2020";

        $details = $this->landmark_model->monthly_help_family_details();
        $file_data = array();
        $file_cnt = 0;



        $row = 0;
        foreach ($details as $list)
        {
            if ($list->member_name <> "" && ($list->vp_cnt > 0 || $list->vs_cnt > 0))
            {
                $total_amt = (($list->vs_cnt * $monthly_help->vadil_amt * $monthly_help->months_cnt) + ($list->vp_cnt * $monthly_help->monthly_amt * $monthly_help->months_cnt));

                $monthly_amt = $total_amt / $monthly_help->months_cnt;
                if ($monthly_amt < 2000)
                {
                    $monthly_amt = 2000;
                    $total_amt = $monthly_amt * $monthly_help->months_cnt;
                }

                if ($list->vs_account_no == $list->vp_account_no)
                {
                    if (strpos($list->vp_bank, "ICICI") !== false)
                    {
                        $file_data[$file_cnt]->type = "WIB";
                    }
                    else
                    {
                        $file_data[$file_cnt]->type = "NFT";
                    }
                    $name = explode(" ", $list->vp_account_name);
                    $remarks = $list->pfc_no . " " . $month_names;
                    $remarks_benf = "DSF " . $month_names;
                    $file_data[$file_cnt]->amount = $total_amt;
                    $file_data[$file_cnt]->pfc_no = $list->pfc_no;
                    $file_data[$file_cnt]->debit_account = "121705001776";
                    $file_data[$file_cnt]->member_name = $list->vp_account_name;
                    $file_data[$file_cnt]->account_no = $list->vp_account_no;
                    $file_data[$file_cnt]->ifsc_code = $list->vp_ifsc_code;
                    $file_data[$file_cnt]->remarks = $list->vp_ifsc_code;
                    $file_data[$file_cnt]->same = "same details";
                    $file_data[$file_cnt]->row = $row;
                    $file_data[$file_cnt]->remarks = $remarks;
                    $file_data[$file_cnt]->remarks_benf = $remarks_benf;
                    $file_cnt++;
                }
                else
                {
                    if (!empty($list->vs_bank))
                    {
                        if (strpos($list->vs_bank, "ICICI") !== false)
                        {
                            $file_data[$file_cnt]->type = "WIB";
                        }
                        else
                        {
                            $file_data[$file_cnt]->type = "NFT";
                        }
                        $remarks = $list->pfc_no . " " . $month_names;
                        $remarks_benf = "DSF " . $month_names;
                        $file_data[$file_cnt]->amount = $list->vs_cnt * $monthly_help->vadil_amt * $monthly_help->months_cnt;
                        $file_data[$file_cnt]->pfc_no = $list->pfc_no;
                        $file_data[$file_cnt]->debit_account = "121705001776";
                        $file_data[$file_cnt]->member_name = $list->vs_account_name;
                        $file_data[$file_cnt]->account_no = $list->vs_account_no;
                        $file_data[$file_cnt]->ifsc_code = $list->vs_ifsc_code;
                        $file_data[$file_cnt]->same = "vs present";
                        $file_data[$file_cnt]->row = $row;
                        $file_data[$file_cnt]->bank = $list->vs_bank;
                        $file_data[$file_cnt]->remarks = $remarks;
                        $file_data[$file_cnt]->remarks_benf = $remarks_benf;
                        $file_cnt++;
                    }

                    if (!empty($list->vp_bank))
                    {
                        if (strpos($list->vp_bank, "ICICI") !== false)
                        {
                            $file_data[$file_cnt]->type = "WIB";
                        }
                        else
                        {
                            $file_data[$file_cnt]->type = "NFT";
                        }
                        if($list->vp_cnt * $monthly_help->monthly_amt * $monthly_help->months_cnt < 2000)
                        {
                            $amt = 2000;
                        }else{
                            $amt = $list->vp_cnt * $monthly_help->monthly_amt * $monthly_help->months_cnt;
                        }
                        $remarks = $list->pfc_no . " " . $month_names;
                        $remarks_benf = "DSF " . $month_names;
                        $file_data[$file_cnt]->amount = $amt;
                        $file_data[$file_cnt]->pfc_no = $list->pfc_no;
                        $file_data[$file_cnt]->debit_account = "121705001776";
                        $file_data[$file_cnt]->member_name = $list->vp_account_name;
                        $file_data[$file_cnt]->account_no = $list->vp_account_no;
                        $file_data[$file_cnt]->ifsc_code = $list->vp_ifsc_code;
                        $file_data[$file_cnt]->same = "vp present";
                        $file_data[$file_cnt]->row = $row;
                        $file_data[$file_cnt]->bank = $list->vp_bank;
                        $file_data[$file_cnt]->remarks = strtoupper($remarks);
                        $file_data[$file_cnt]->remarks_benf = strtoupper($remarks_benf);
                        $file_cnt++;
                    }
                }
            }
            $row++;
        }
        $rowCount = 2;
        foreach ($file_data as $file)
        {
            $objWorkSheet->SetCellValue('A' . $rowCount, $file->type);
            $objWorkSheet->SetCellValue('B' . $rowCount, $file->amount);
            $objWorkSheet->setCellValueExplicit('C' . $rowCount, $file->debit_account,PHPExcel_Cell_DataType::TYPE_STRING);
            $objWorkSheet->SetCellValue('D' . $rowCount, $file->ifsc_code);
            $objWorkSheet->setCellValueExplicit('E' . $rowCount, $file->account_no,PHPExcel_Cell_DataType::TYPE_STRING);
            $objWorkSheet->SetCellValue('F' . $rowCount, $file->member_name);
            
            $objWorkSheet->SetCellValue('G' . $rowCount, strtoupper($file->remarks));
            $objWorkSheet->SetCellValue('H' . $rowCount, strtoupper($file->remarks_benf));
            $rowCount++;
        }

        $filename = "LL_" . date("Y-m-d-H-i-s") . "_Sahyog_Monthly_Bank_Details.xls";
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        ob_clean();
        $objWriter->save('php://output');
    }

}
