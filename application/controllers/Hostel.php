<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Hostel extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $data['module'] = 'hostels/index';
        $data['current_page'] = "hostel";
        $data['module_title'] = "Hostel Requests Management";
        $data['page_title'] = CLIENT_NAME . " - Hostel Requests management";
        $this->load->view('index', $data);
    }

    public function lists()
    {
        $status = $this->input->post('status');
        $option = $this->input->post('option');
        $data = $this->landmark_model->hostel_requests($status, $option);
        $result['status'] = TRUE;
        $result['current_page'] = "hostel";
        $result['data'] = $data;
        echo json_encode($result);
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

        $result['current_page'] = "hostel";
        $table_name = "tbl_hostel_requests";
        $where = array("id" => $id);
        $params['status'] = $status;
        $params['remarks'] = $remarks;
        $details = $this->common_model->update_records($table_name, $params, $where);

        $result['status'] = TRUE;
        $result['message'] = "Hostel Request status changed";
        echo json_encode($result);
    }

    public function hostel_report()
    {
        $status = $this->input->get('status');
        $option = $this->input->post('option');
        $this->load->library('excel');
        $listInfo = $this->landmark_model->hostel_requests($status, $option);

        $objPHPExcel = new PHPExcel();
        $objPHPExcel->setActiveSheetIndex(0);
        $objPHPExcel->setActiveSheetIndex(0);
        // set Header

        $range = 'A1:H9999';
        /* $objPHPExcel->getActiveSheet()
          ->getStyle($range)
          ->getNumberFormat()
          ->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT); */
        $objPHPExcel->getActiveSheet()
                ->getStyle($range)
                ->getNumberFormat()
                ->setFormatCode('#');
        $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'PFC No');
        $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Applicant Name');
        $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Occupation');
        $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Mobile No');
        $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Office Name');
        $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Reference Name');
        $objPHPExcel->getActiveSheet()->SetCellValue('G1', 'Status');
        $objPHPExcel->getActiveSheet()->SetCellValue('H1', 'Date of Application');
        $this->cellColor($objPHPExcel, 'A1:H1', 'F28A8C');

        // set Row
        $rowCount = 2;
        foreach ($listInfo as $list)
        {
            $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $list->pfc_no);
            $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $list->applicant_name);
            $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $list->occupation);
            $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $list->mobile_no);
            $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $list->office_name);
            $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $list->reference);
            $objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $list->status);
            $objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $list->cdate);
            $rowCount++;
        }
        foreach (range('A', 'H') as $columnID)
        {
            $objPHPExcel->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }
        $filename = "LL_Hostal_Report" . date("Y-m-d-H-i-s") . ".xls";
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

}
