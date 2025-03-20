<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Posted_job extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('recruiter_helper');
    }

    public function index()
    {
        $data['module'] = 'posted_jobs/index';
        $data['current_page'] = "job_portal";
        $data['module_title'] = "Posted Jobs Management";
        $data['companies'] = get_recruiters();
        $data['page_title'] = CLIENT_NAME . " - Posted Jobs Management";
        $this->load->view('index', $data);
    }

    public function lists()
    {
        $pfc_no = 0;
        $pfc_no = $this->input->post('cname');
        $data = get_posted_jobs($pfc_no);
        $result['status'] = TRUE;
        $result['current_page'] = "job_portal";
        $result['data'] = $data['data'];

        echo json_encode($result);
    }

    public function view($id)
    {
        $data['sectors'] = get_sectors();
        $result = get_posted_job_details($id);
        $data['data'] = $result['data'];
        $data['module'] = 'posted_jobs/view';
        $this->load->view('index', $data);
    }

    public function edit($id)
    {
        $result = get_posted_job_details($id);
        $data['data'] = $result['data'];
        $data['module'] = 'posted_jobs/add';
        $this->load->view('index', $data);
    }

    public function manage()
    {
        $params->designation = $this->input->post('designation');
        $params->work_profile = $this->input->post('work_profile');
        $params->qualification = $this->input->post('qualification');
        $params->exp_month = $this->input->post('exp_month');
        $params->exp_year = $this->input->post('exp_year');
        $params->required = $this->input->post('required');
        $params->salary_offered = $this->input->post('salary_offered');
        $params->contact_person = $this->input->post('contact_person');
        $params->created_by = 0;
        $params->is_add = 0;
        $params->job_id = $this->input->post('txt_id');

        $result = post_job($params);
        header('Location:' . SITE_URL . 'posted_job');
    }

    public function delete()
    {
        $id = $this->input->post('id');
        $params = array('is_deleted' => 1);
        $where = array('id' => $id);
        $table_name = "tbl_jobs";
        $id = $this->common_model->update_records($table_name, $params, $where);
        $data['status'] = TRUE;
        $data['message'] = "Job Profile deleted successfully";
        echo json_encode($data);
    }

    public function report()
    {
        $status = $this->input->get('status');
        $option = $this->input->post('option');
        $this->load->library('excel');
        //$listInfo = $this->landmark_model->get_sahyog_loan_details($status, $option);

        $pfc_no = 0;

        $posted_jobs = get_posted_jobs($pfc_no);

        $listInfo = $posted_jobs['data'];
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
        $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Company Name');
        $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Designation');
        $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Employer Name');
        $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Work Profile');
        $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Qualification');
        $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Exp Month');
        $objPHPExcel->getActiveSheet()->SetCellValue('G1', 'Exp Year');
        $objPHPExcel->getActiveSheet()->SetCellValue('H1', 'Required ');
        $objPHPExcel->getActiveSheet()->SetCellValue('I1', 'Monthly Salary Offered');
        $objPHPExcel->getActiveSheet()->SetCellValue('J1', 'Landline No');
        $objPHPExcel->getActiveSheet()->SetCellValue('K1', 'Contact Person');
        $objPHPExcel->getActiveSheet()->SetCellValue('L1', 'Sector Name');
        $objPHPExcel->getActiveSheet()->SetCellValue('M1', 'Date of Application');
        $this->cellColor($objPHPExcel, 'A1:M1', 'F28A8C');

        // set Row
        $rowCount = 2;
        foreach ($listInfo as $list)
        {
            $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $list->company_name);
            $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $list->designation);
            $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $list->employer_name);
            $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $list->work_profile);
            $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $list->qualification);
            $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $list->exp_month);
            $objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $list->exp_year);
            $objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $list->required);
            $objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $list->salary_offered);
            $objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $list->landline_no);
            $objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $list->contact_person);
            $objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $list->sector_name);
            $objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $list->cdate);

            $rowCount++;
        }
        foreach (range('A', 'M') as $columnID)
        {
            $objPHPExcel->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }
        $filename = "LL_Posted_Jobs_Report" . date("Y-m-d-H-i-s") . ".xls";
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
