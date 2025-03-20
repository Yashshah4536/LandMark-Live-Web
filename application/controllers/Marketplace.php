<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Marketplace extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $data['module'] = 'marketplace/index';
        $data['current_page'] = "marketplace";
        $data['module_title'] = "Seller Profile";
        $data['page_title'] = CLIENT_NAME . " - Seller Profile";
        $this->load->view('index', $data);
    }

    public function trade_center()
    {
        $data['module'] = 'marketplace/trade_center';
        $data['current_page'] = "marketplace";
        $data['module_title'] = "Trade Center";
        $data['page_title'] = CLIENT_NAME . " - Trade Center";
        $this->load->view('index', $data);
    }

    public function lists()
    {
        $data = $this->landmark_model->marketplace_lists();

        $result['status'] = TRUE;
        $result['current_page'] = "marketplace";
        $result['data'] = $data;
        echo json_encode($result);
    }

    public function trade_lists()
    {
        $data = $this->landmark_model->trade_lists();

        $result['status'] = TRUE;
        $result['current_page'] = "marketplace";
        $result['data'] = $data;
        echo json_encode($result);
    }

    public function change_status()
    {
        $id = $this->input->post('txt_id');
        $status = $this->input->post('ddlStatus');
        // $remarks = $this->input->post('txtRemarks');
        // $approve_amt = $this->input->post('txtAmount');

        $result['current_page'] = "marketplace";
        $table_name = "tbl_marketplace_profile";
        $where = array("id" => $id);
        $params['is_approved'] = $status;
        //$params['remarks'] = $remarks;

        $details = $this->common_model->update_records($table_name, $params, $where);

        $result['status'] = TRUE;
        $result['message'] = "Seller Profile status changed";
        echo json_encode($result);
    }

    public function delete()
    {
        $id = $this->input->post('id');
        $params = array('is_deleted' => 1);
        $where = array('id' => $id);
        $table_name = "tbl_marketplace_profile";
        $id = $this->common_model->update_records($table_name, $params, $where);
        $data['status'] = TRUE;
        $data['message'] = "Seller Profile deleted successfully";
        echo json_encode($data);
    }

    public function delete1()
    {
        $id = $this->input->post('id');
        $params = array('is_deleted' => 1);
        $where = array('id' => $id);
        $table_name = "tbl_post_ad";
        $id = $this->common_model->update_records($table_name, $params, $where);
        $data['status'] = TRUE;
        $data['message'] = "Trade Center deleted successfully";
        echo json_encode($data);
    }

    public function category()
    {
        $data['module'] = 'marketplace/category_index';
        $data['module_title'] = "Trade Center Category Management";
        $data['page_title'] = CLIENT_NAME . " - Category management";
        $data['current_page'] = "category";
        $this->load->view('index', $data);
    }

    public function category_lists()
    {
        $data = $this->listing_model->trade_center_category_list();
        $result['status'] = TRUE;
        $result['data'] = $data;
        $result['current_page'] = "category";
        echo json_encode($result);
    }

    public function category_manage()
    {
        $id = $this->input->post('id');
        $params = array();

        print_r($_POST);
        print_r($_FILES);

        if (!empty($_FILES['imgCategory']['name']))
        {
            $file_status = upload_image($_FILES['imgCategory'], TRADE_CENTER_PATH);
            $params['icon_img'] = $file_status['image'];
        }

        $params['name'] = trim($this->input->post('txtName'));
        $table_name = "master_tbl_trade_center_category";
        if (empty($id))
        {
            $params['created_date'] = date('Y-m-d H:i:s');
            $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];
            $id = $this->common_model->insert_data($table_name, $params);
            $data['status'] = TRUE;
            $data['message'] = "Category added successfully";
        }
        else
        {
            $where = array('id' => $id);
            $params['updated_date'] = date('Y-m-d H:i:s');
            $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];
            $id = $this->common_model->update_records($table_name, $params, $where);
            $data['status'] = TRUE;
            $data['message'] = "Category edited successfully";
        }
        echo json_encode($data);
    }

    public function category_edit()
    {
        $data['data'] = $this->listing_model->trade_center_category_details($this->input->post('id'));
        $data['current_page'] = "category";
        echo json_encode($data);
    }

    public function category_delete()
    {
        $id = $this->input->post('id');
        $params = array('is_deleted' => 1);
        $where = array('id' => $id);
        $table_name = "master_tbl_trade_center_category";
        $id = $this->common_model->update_records($table_name, $params, $where);
        $data['status'] = TRUE;
        $data['message'] = "Category  deleted successfully";
        echo json_encode($data);
    }

    public function export_report()
    {
        $this->load->library('excel');
        $listInfo = $this->landmark_model->marketplace_lists();

        $data = array();
        $cnt = 0;
        $objPHPExcel = new PHPExcel();
        $objPHPExcel->setActiveSheetIndex(0);
        $objPHPExcel->setActiveSheetIndex(0);
        // set Header

        $range = 'A1:K9999';
        /* $objPHPExcel->getActiveSheet()
          ->getStyle($range)
          ->getNumberFormat()
          ->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT); */
        $objPHPExcel->getActiveSheet()
                ->getStyle($range)
                ->getNumberFormat()
                ->setFormatCode('#');
        $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'PFC No');
        $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Company Name');
        $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Employer Name');
        $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Address');
        $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'CIty');
        $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Email');
        $objPHPExcel->getActiveSheet()->SetCellValue('G1', 'Landline');
        $objPHPExcel->getActiveSheet()->SetCellValue('H1', 'Mobile');
        $objPHPExcel->getActiveSheet()->SetCellValue('I1', 'Created Date');
        $objPHPExcel->getActiveSheet()->SetCellValue('J1', 'Status');
        $this->cellColor($objPHPExcel, 'A1:J1', 'F28A8C');


        // set Row
        $rowCount = 2;
        foreach ($listInfo as $list)
        {
            $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $list->pfc_no);
            $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $list->company_name);
            $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $list->employer_name);
            $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $list->address);
            $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $list->city);
            $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $list->email);
            $objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $list->landline_no);
            $objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $list->mobile_no);
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('H' . $rowCount, $list->mobile_no, PHPExcel_Cell_DataType::TYPE_STRING);
            $objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $list->cdate);
            $objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $list->status);

            $rowCount++;
        }
        foreach (range('A', 'J') as $columnID)
        {
            $objPHPExcel->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }
        $filename = "LL_Marketplace_Sellers_" . date("Y-m-d-H-i-s") . ".xls";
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
