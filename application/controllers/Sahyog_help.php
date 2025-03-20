<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Sahyog_help extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $data['module'] = 'sahyog_help/help_type';
        $data['module_title'] = "Generate Sahyog Help";
        $data['page_title'] = CLIENT_NAME . " - Generate Sahyog Help";
        $data['current_page'] = "sahyog_help";
        $this->load->view('index', $data);
    }

    public function cash_help()
    {
        $data['module'] = 'sahyog_help/cash_index';
        $data['module_title'] = "Generate Sahyog Help";
        $data['page_title'] = CLIENT_NAME . " - Generate Sahyog Help";
        $data['vendors'] = $this->landmark_model->get_vendors();
        $data['items'] = get_items(1);
        $data['current_page'] = "sahyog_help";
        $this->load->view('index', $data);
    }

    public function tmb_help()
    {
        $data['module'] = 'sahyog_help/list_tmb_help';
        $data['module_title'] = "Generate Sahyog Help";
        $data['page_title'] = CLIENT_NAME . " - Generate Sahyog Help";
        $data['current_page'] = "sahyog_help";
        $this->load->view('index', $data);
    }

    public function add_tmb_help()
    {
        $items = get_items();

        $help_id = $this->landmark_model->get_last_help_id();
        if (!empty($help_id))
        {
            $help_items = $this->landmark_model->get_help_items($help_id);
            foreach ($items as $item) 
            {
                foreach ($help_items as $help_item) 
                {
                    if($item->id == $help_item->item_id)
                    {
                        $item->checked = 1;
                        $item->qty_person_month = $help_item->qty_person_month;
                    }
                }
            }
        }

        $data['module'] = 'sahyog_help/add_tmb_help';
        $data['module_title'] = "Add Sahyog Help";
        $data['page_title'] = CLIENT_NAME . " - Add Sahyog Help";
        $data['items'] = $items;
        $data['current_page'] = "sahyog_help";
        $this->load->view('index', $data);
    }

    public function generate_tmb_help($help_id)
    {
        $help_details = $this->landmark_model->get_help_details($help_id);
        $help_items = $this->landmark_model->get_help_items($help_id);

        $data['module'] = 'sahyog_help/generate_tmb_help';
        $data['module_title'] = "Add Sahyog Help";
        $data['page_title'] = CLIENT_NAME . " - Add Sahyog Help";
        $data['help_details'] = $help_details;
        $data['help_items'] = $help_items;
        $data['vendors'] = $this->landmark_model->get_vendors();
        $data['current_page'] = "sahyog_help";
        $this->load->view('index', $data);
    }

    public function tmb_help_list()
    {
        $helps = $this->landmark_model->get_helps();
        foreach ($helps as $help)
        {
            $month_names = "";
            $months = explode(",", $help->months);

            foreach ($months as $month)
            {
                $month_names .= get_month_name($month) . ",";
            }

            $help->month_names = substr_replace($month_names, "", -1);

            $vendor_names = "";

            $helped_vendors = $this->landmark_model->get_helped_vendors($help->id);
            foreach ($helped_vendors as $helped_vendor)
            {
                $vendor_names .= $helped_vendor->vendor_name . ",";
            }

            if (!empty($vendor_names))
                $vendor_names = substr_replace($vendor_names, "", -1);

            $help->vendor_names = $vendor_names;
        }

        $result['status'] = TRUE;
        $result['data'] = $helps;
        $result['current_page'] = "sahyog_help";
        echo json_encode($result);
    }

    public function check_help()
    {
        $months = $this->input->post('ddlMonth');
        $year = $this->input->post('ddlYear');

        $help_id = $this->landmark_model->get_help($year, $months);
        if (empty($help_id))
        {
            $data['status'] = TRUE;
        }
        else
        {
            $data['status'] = FALSE;
            $data['message'] = "The help for the selected time period is already generated.";
        }

        echo json_encode($data);
    }

    public function save_tmb_help()
    {
        $months = $this->input->post('ddlMonth');
        $arr_months = explode(",", $months);

        $year = $this->input->post('ddlYear');

        $arr_item = $this->input->post('item');
        $arr_item_qty = $this->input->post('item_qty');

        $help_id = $this->landmark_model->get_help($year, $months);
        if (empty($help_id))
        {
            $params = array();
            $params['year'] = $year;
            $params['months'] = $months;
            $params['total_months'] = count($arr_months);
            $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];
            $params['created_date'] = date('Y-m-d H:i:s');

            $table_name = "tbl_help";
            $help_id = $this->common_model->insert_data($table_name, $params);
        }
        else
        {
            $help_id = $help_id->id;
        }

        foreach ($arr_item as $item)
        {
            $params = array();
            $params['help_id'] = $help_id;
            $params['item_id'] = $item;
            $params['qty_person_month'] = $arr_item_qty[$item];
            $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];
            $params['created_date'] = date('Y-m-d H:i:s');

            $table_name = "tbl_helped_items";
            $this->common_model->insert_data($table_name, $params);
        }

        $data['status'] = TRUE;
        $data['message'] = "Help saved successfully";

        echo json_encode($data);
    }

    public function get_vendor_items()
    {
        $help_id = $this->input->post('help_id');
        $vendor_id = $this->input->post('vendor_id');

        $vendor_items = $this->landmark_model->get_helped_items($help_id, $vendor_id);
        if (count($vendor_items) == 0)
        {
            $vendor_items = $this->landmark_model->get_help_items($help_id);
        }

        $data['status'] = TRUE;
        $data['vendor_items'] = $vendor_items;

        echo json_encode($data);
    }

    public function get_helped_vendor_details()
    {
        $help_id = $this->input->post('help_id');
        $vendor_id = $this->input->post('vendor_id');

        $result['data'] = $this->landmark_model->get_helped_vendor_details($help_id, $vendor_id);
        $result['status'] = TRUE;

        echo json_encode($result);
    }

    public function save_payment_initiate()
    {
        $help_id = $this->input->post('txt_help_id');
        $vendor_id = $this->input->post('txt_vendor_id');
        $payable_amount = $this->input->post('txtPayableAmount');
        $payable_date = convert_date_ymd($this->input->post('txtPayableDate'));

        $params = array();
        $params['payable_amount'] = $payable_amount;
        $params['payable_date'] = $payable_date;

        $where = array('help_id' => $help_id, 'vendor_id' => $vendor_id);
        
        $table_name = "tbl_helped_vendors";
        $this->common_model->update_records($table_name, $params, $where);

        $data['status'] = TRUE;
        $data['message'] = "Payment details submitted successfully.";

        echo json_encode($data);
    }

    public function save_payment_paid()
    {
        $help_id = $this->input->post('txtP_help_id');
        $vendor_id = $this->input->post('txtP_vendor_id');
        $paid_amount = $this->input->post('txtPPaidAmount');
        $paid_date = convert_date_ymd($this->input->post('txtPPaidDate'));

        $params = array();
        $params['paid_amount'] = $paid_amount;
        $params['paid_date'] = $paid_date;

        $where = array('help_id' => $help_id, 'vendor_id' => $vendor_id);
        
        $table_name = "tbl_helped_vendors";
        $this->common_model->update_records($table_name, $params, $where);

        $data['status'] = TRUE;
        $data['message'] = "Payment details submitted successfully.";

        echo json_encode($data);
    }

    public function generate_help()
    {
        $help_id = $this->input->post('help_id');
        $vendor_id = $this->input->post('ddlVendors');

        $arr_item = $this->input->post('item');
        $arr_item_qty = $this->input->post('item_qty');
        $arr_item_rate = $this->input->post('item_rate');

        $help_vendor_id = $this->landmark_model->get_helped_vendor_details($help_id, $vendor_id);
        if (empty($help_vendor_id))
        {
            $params = array();
            $params['help_id'] = $help_id;
            $params['vendor_id'] = $vendor_id;
            $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];
            $params['created_date'] = date('Y-m-d H:i:s');

            $table_name = "tbl_helped_vendors";
            $help_vendor_id = $this->common_model->insert_data($table_name, $params);
        }
        else
        {
            $help_vendor_id = $help_vendor_id->id;
            $this->landmark_model->delete_vendor_items($help_vendor_id);
        }

        foreach ($arr_item as $item)
        {
            $params = array();
            $params['help_vendor_id'] = $help_vendor_id;
            $params['item_id'] = $item;
            $params['qty_person_month'] = $arr_item_qty[$item];
            $params['rate_unit'] = $arr_item_rate[$item];
            $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];
            $params['created_date'] = date('Y-m-d H:i:s');

            $table_name = "tbl_helped_vendor_items";
            $this->common_model->insert_data($table_name, $params);
        }

        $this->delete_files(VENDORS_PATH . $vendor_id . "/" . $help_id . "/");
        mkdir(VENDORS_PATH . $vendor_id . "/" . $help_id, 0777, true);

        $this->generate_tmb_pdf($help_id, $vendor_id);
        $this->generate_tmb_report($help_id, $vendor_id);
        $this->generate_billing($help_id, $vendor_id);

        $data['status'] = TRUE;
        $data['message'] = "Help Generated Successfully.";

        echo json_encode($data);
    }

    public function cash_help_list()
    {
        $data['module'] = 'sahyog_help/cash_list';
        $data['module_title'] = "List for generated Help";
        $data['page_title'] = CLIENT_NAME . " - List for generated Help";
        $data['current_page'] = "cash_help";
        $data['vendors'] = $this->landmark_model->get_vendors();
        $this->load->view('index', $data);
    }

    public function cash_list_help()
    {
        $helps = $this->landmark_model->get_cash_helps();

        foreach ($helps as $help)
        {
            $help->month_name = get_month_name($help->month);

            $vendor_names = "";
            $vendors = explode(",", $help->vendors);
            foreach ($vendors as $vendor)
            {
                $vendor_names .= $this->landmark_model->get_vendor_name($vendor) . ",";
            }

            $help->vendor_names = substr_replace($vendor_names, "", -1);
        }

        $result['status'] = TRUE;
        $result['data'] = $helps;
        $result['current_page'] = "help_lists";
        echo json_encode($result);
    }

    public function save_cash_payment_paid()
    {
        $id = $this->input->post('txt_help_id');
        $paid_date = convert_date_ymd($this->input->post('txtCPaidDate'));

        $params = array();
        $params['paid_date'] = $paid_date;

        $where = array('id' => $id);
        
        $table_name = "tbl_cash_help";
        $this->common_model->update_records($table_name, $params, $where);

        $data['status'] = TRUE;
        $data['message'] = "Payment date submitted successfully.";

        echo json_encode($data);
    }

    public function list_helps()
    {
        $helps = $this->landmark_model->get_helps();
        $vendors = $this->landmark_model->get_vendors();

        foreach ($helps as $help)
        {
            $month_names = "";
            $months = explode(",", $help->months);

            foreach ($months as $month)
            {
                $month_names .= get_month_name($month) . ",";
            }

            $help->month_names = substr_replace($month_names, "", -1);
            $help->vendor_ids = $this->landmark_model->get_helped_vendor_ids($help->id);
            $help->paid_vendor_ids = $this->landmark_model->get_helped_vendor_ids($help->id, 1);
        }

        $data['vendors'] = $vendors;
        $data['helps'] = $helps;

        $data['module'] = 'sahyog_help/list';
        $data['module_title'] = "List for generated Help";
        $data['page_title'] = CLIENT_NAME . " - List for generated Help";
        $data['current_page'] = "help_lists";
        $this->load->view('index', $data);
    }

    public function generate_tmb_pdf($help_id, $vendor_id)
    {
        $help_details = $this->landmark_model->get_help_details($help_id, $vendor_id);
        $month_names = str_replace(",", "-", $help_details->month_names) . "" . $help_details->year;

        $cnt = 0;
        $data = array();

        $this->load->library('Pdf');

        $tcpdf = new Pdf();
        $tcpdf->SetCreator(PDF_CREATOR);
        $tcpdf->SetAuthor('Landmark Live');
        $tcpdf->setFooterData(array(0, 65, 0), array(0, 65, 127));
        $tcpdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));
        $tcpdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
        $tcpdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
        $tcpdf->SetHeaderMargin(PDF_MARGIN_HEADER);
        $tcpdf->SetFooterMargin(PDF_MARGIN_FOOTER);
        $tcpdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
        $tcpdf->setImageScale(PDF_IMAGE_SCALE_RATIO);
        if (@file_exists(dirname(__FILE__) . '/lang/eng.php'))
        {
            require_once(dirname(__FILE__) . '/lang/eng.php');
            $tcpdf->setLanguageArray($l);
        }
        $tcpdf->setFontSubsetting(true);
        $tcpdf->SetFont('helvetica', '', 10, '', true);
        $tcpdf->AddPage();
        $tcpdf->setTextShadow(array('enabled' => true, 'depth_w' => 0.2, 'depth_h' => 0.2, 'color' => array(196, 197, 198), 'opacity' => 1, 'blend_mode' => 'Normal'));

        $details = $this->landmark_model->get_sahyog_requests(-1, 1, $help_details->cdate);
        foreach ($details as $list)
        {
            if ($list->vendor_id == $vendor_id && $list->a_tb > 0)
            {
                $total_members = $list->a_tb;
    
                $set_html = '
                    <table class="table" width="100%" border="1" cellpadding="5" style="text-align: center;" rules="all">
                        <tr style="">
                          <th colspan="3" ><strong>TRI MONTHLY BHAKTI  [' . strtoupper($month_names) . ']</strong></th>
                          <th><strong>DATE</strong></th>
                        </tr>
                        <tr>
                          <th colspan="3"><strong>DISPATCH ORDER</strong></th>
                          <th>' . $help_details->cdate . '</th>
                        </tr>
                        <tr><td colspan="4">&nbsp;</td></tr>
                        <tr>
                          <th><strong>VENDER NAME</strong></th>
                          <td colspan="3">' . strtoupper($help_details->vendor_name) . '</td>
                        </tr>
                        <tr><td colspan="4">&nbsp;</td></tr>
                        <tr>
                          <th><strong>NAME OF FAMILY HEAD</strong></th>
                          <td colspan="3">' . strtoupper($list->name) . '</td>
                        </tr>
                        <tr>
                          <th><strong>PFC NO</strong></th>
                          <td>' . $list->pfc_no . '</td>
                          <th><strong>FAMILY MEMBERS</strong></th>
                          <td>' . $total_members . '</td>
                        </tr>
                        <tr>
                          <th><strong>ADDRESS</strong></th>
                          <td colspan="3">' . strtoupper($list->address) . '</td>
                        </tr>
                        <tr>
                          <th><strong>CITY</strong></th>
                          <td colspan="3">' . strtoupper($list->city) . '</td>
                        </tr>
                        <tr><td colspan="4"><br/><br /></td></tr>
                        <tr><th colspan="4"><strong>ORDER DETAILS</strong></th></tr>
                        <tr>
                          <th><strong>SR. NO</strong></th>
                          <th><strong>ITEM</strong></th>
                          <th><strong>QUANTITY</strong></th>
                          <th><strong>UNIT</strong></th>
                        </tr>';

                $cnt = 1;
                $html_items = '';

                $items = $help_details->vendor_items;
                foreach ($items as $item) 
                {
                    $item_qty = $item->qty_person_month * $total_members * $help_details->total_months;

                    $html_items .= '
                        <tr>
                          <td>' . $cnt++ . '</td>
                          <td>' . strtoupper($item->item_name) . '</td>
                          <td>' . ($item_qty) . '</td>
                          <td>' . strtoupper($item->item_unit) . '</td>
                        </tr>';
                }
    
                $set_html .= $html_items .
                        '<tr>
                            <td colspan="4"><br/><br /></td>
                        </tr>
                        <tr>
                            <td colspan="2">&nbsp;</td>
                            <td>&nbsp;</td>
                            <td>&nbsp;</td>
                        </tr>
                        <tr>
                            <th colspan="2">RECEIVER SIGNATURE</th>
                            <th>DATE</th>
                            <th>MOBILE NUMBER</th>
                        </tr>
                        <tr>
                            <th colspan="2"></th>
                            <th></th>
                            <th>' . $list->mobile_no . '</th>
                        </tr>
                    </table>
                    <br /><br /><br />';

                $tcpdf->writeHTMLCell(0, 0, '', '', $set_html, 0, 1, 0, true, '', true);
                $tcpdf->AddPage();
            }
        }

        $file_name = "Dispatch_Order.pdf";

        ob_clean();
        $tcpdf->Output($_SERVER['DOCUMENT_ROOT'] . '/' . VENDORS_PATH . $vendor_id . '/' . $help_id . '/' . $file_name, 'F');

        $params = array();
        $params['tmb_pdf_file_name'] = $file_name;

        $where = array('help_id' => $help_id, 'vendor_id' => $vendor_id);
        
        $table_name = "tbl_helped_vendors";
        $this->common_model->update_records($table_name, $params, $where);
    }

    public function generate_tmb_report($help_id, $vendor_id)
    {
        $help_details = $this->landmark_model->get_help_details($help_id, $vendor_id);
        $month_names = str_replace(",", "-", $help_details->month_names) . "" . $help_details->year;

        $title = array();
        $title[0]->pfc_no = "PFC NO";
        $title[0]->family_head = "Family Head name";
        $title[0]->family_cnt = "No. of People";
        $title[0]->mobile_no = "Mobile";
        $title[0]->city = "City";

        $cnt = 0;
        $data = array();

        $total_members = 0;
        $final_amount = 0;

        $details = $this->landmark_model->get_sahyog_requests(-1, 1, $help_details->cdate);
        foreach ($details as $list)
        {
            if ($list->vendor_id == $vendor_id && $list->a_tb > 0)
            {
                $members_cnt = $list->a_tb;
                $total_members += $members_cnt;

                $data[$cnt]->pfc_no = $list->pfc_no;
                $data[$cnt]->name = $list->name;
                $data[$cnt]->members_cnt = $members_cnt;
                $data[$cnt]->mobile_no = '`' . $list->mobile_no . '`';
                $data[$cnt]->city = $list->city;

                $total_amount = 0;

                $items = $help_details->vendor_items;
                foreach ($items as $item) 
                {
                    $item_qty = $item->qty_person_month * $members_cnt * $help_details->total_months;
                    $item_amt = $item_qty * $item->rate_unit;

                    $total_amount += $item_amt;

                    $key_item_name = str_replace(" ", "_", strtolower($item->item_name));
                    $key_item_amt = $key_item_name . "_amt";

                    $data[$cnt]->$key_item_name = $item_qty;
                    $data[$cnt]->$key_item_amt = $item_amt;

                    $title[0]->$key_item_name = $item->item_name;
                    $title[0]->$key_item_amt = $item->item_name . " Amt";
                }
    
                $title[0]->total = "Total";
                $data[$cnt]->total = $total_amount;

                $final_amount += $total_amount;
                $cnt++;
            }
        }

        $this->load->library('excel');

        $objPHPExcel = new PHPExcel();
        $objPHPExcel->setActiveSheetIndex(0);
        $objPHPExcel->setActiveSheetIndex(0);

        $objPHPExcel->getActiveSheet()->setCellValue("B2", "VENDOR NAME");
        $objPHPExcel->getActiveSheet()->setCellValue("D2", $vendor_name);

        $objPHPExcel->getActiveSheet()->setCellValue("H2", "TRI MASIK BHAKTI");
        $objPHPExcel->getActiveSheet()->setCellValue("M2", $month_names);

        $row = 4;
        $col = 0;

        $last_col = 0;
        foreach ($title[0] as $key => $value)
        {
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $value);
            $last_col = $col;
            $col++;
        }

        $objPHPExcel->getActiveSheet()->getStyle("A2:" . $objPHPExcel->getActiveSheet()->getHighestDataColumn() . "2")->getFont()->setBold(true);

        // make first top line bold 
        $objPHPExcel->getActiveSheet()->getStyle("A4:" . $objPHPExcel->getActiveSheet()->getHighestDataColumn() . "4")->getFont()->setBold(true);

        $row = 6; // 1-based index
        $col = 0;
        foreach ($data as $list)
        {
            foreach ($list as $key => $value)
            {
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $value);

                if ($col > 4)
                {
                    if ($col % 2 == 0)
                    {

                        $objPHPExcel->getActiveSheet()->getStyle($this->get_cell_alphabate($col) . "1:" . $this->get_cell_alphabate($col) . '999')->getFill()->applyFromArray(array(
                            'type' => PHPExcel_Style_Fill::FILL_SOLID,
                            'startcolor' => array(
                                'rgb' => 'FFF2CC'
                            )
                        ));
                    }
                    else
                    {

                        $objPHPExcel->getActiveSheet()->getStyle($this->get_cell_alphabate($col) . "1:" . $this->get_cell_alphabate($col) . '999')->getFill()->applyFromArray(array(
                            'type' => PHPExcel_Style_Fill::FILL_SOLID,
                            'startcolor' => array(
                                'rgb' => 'DDEBF7'
                            )
                        ));
                    }
                }

                $col++;
            }

            $col = 0;
            $row++;
        }

        $last_row = $row - 1;
        $total_row = $last_row + 2;

        $col = 0;

        $objPHPExcel->getActiveSheet()->setCellValue($this->get_cell_alphabate(1) . $total_row, "Total");
        $objPHPExcel->getActiveSheet()->getStyle($this->get_cell_alphabate(1) . $total_row)->getFont()->setBold(true);

        $objPHPExcel->getActiveSheet()->setCellValue($this->get_cell_alphabate(2) . $total_row, "=SUM(" . $this->get_cell_alphabate(2) . "6:" . $this->get_cell_alphabate(2) . $last_row . ")");
        $objPHPExcel->getActiveSheet()->getStyle($this->get_cell_alphabate(2) . $total_row)->getFont()->setBold(true);

        foreach ($data as $list)
        {
            foreach ($list as $key => $value)
            {
                if ($col >= 6)
                {
                    if ($col % 2 == 0)
                    {
                        $objPHPExcel->getActiveSheet()->getStyle($this->get_cell_alphabate($col) . $total_row)->getFont()->setBold(true);
                        $objPHPExcel->getActiveSheet()->setCellValue($this->get_cell_alphabate($col) . $total_row, "=SUM(" . $this->get_cell_alphabate($col) . "6:" . $this->get_cell_alphabate($col) . $last_row . ")");
                    }

                    if ($col == $last_col)
                    {
                        $objPHPExcel->getActiveSheet()->getStyle($this->get_cell_alphabate($last_col) . $total_row)->getFont()->setBold(true);
                        $objPHPExcel->getActiveSheet()->setCellValue($this->get_cell_alphabate($last_col) . $total_row, "=SUM(" . $this->get_cell_alphabate($last_col) . "6:" . $this->get_cell_alphabate($last_col) . $last_row . ")");
                    }
                }

                $col++;
            }

            $col = 0;
        }

        $file_name = $help_details->vendor_name . '_' . $month_names . "_Report.xls";

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        ob_clean();
        $objWriter->save(str_replace(__FILE__, VENDORS_PATH . '/' . $vendor_id . '/' . $help_id . '/' . $file_name, __FILE__));

        $params = array();
        $params['total_pfc'] = count($data);
        $params['total_members'] = $total_members;
        $params['total_amount'] = $final_amount;
        $params['tmb_report_file_name'] = $file_name;

        $where = array('help_id' => $help_id, 'vendor_id' => $vendor_id);
        
        $table_name = "tbl_helped_vendors";
        $this->common_model->update_records($table_name, $params, $where);
    }

    public function generate_billing($help_id, $vendor_id)
    {
        $help_details = $this->landmark_model->get_help_details($help_id, $vendor_id);
        $month_names = str_replace(",", "-", $help_details->month_names) . "" . $help_details->year;

        $title = array();
        $title[0]->pfc_no = "PFC NO";
        $title[0]->family_head = "Family Head name";
        $title[0]->family_cnt = "No. of People";
        $title[0]->mobile_no = "Mobile";
        $title[0]->city = "City";

        $this->load->library('excel');

        $objPHPExcel = new PHPExcel();
        $objPHPExcel->setActiveSheetIndex(0);
        $objPHPExcel->setActiveSheetIndex(0);

        $range = 'A1:K9999';
        $objPHPExcel->getActiveSheet()->getStyle($range)->getNumberFormat()->setFormatCode('#');
        $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Vendor Name');
        $objPHPExcel->getActiveSheet()->SetCellValue('B1', $help_details->vendor_name);
        $objPHPExcel->getActiveSheet()->SetCellValue('C1', '');
        $objPHPExcel->getActiveSheet()->SetCellValue('D1', $month_names);
        $objPHPExcel->getActiveSheet()->SetCellValue('A2', 'Item Name');
        $objPHPExcel->getActiveSheet()->SetCellValue('B2', 'Base Price');
        $objPHPExcel->getActiveSheet()->SetCellValue('C2', 'Total Qty');
        $objPHPExcel->getActiveSheet()->SetCellValue('D2', 'Total Amt');

        $objPHPExcel->getActiveSheet()->getStyle("A1:D2")->getFont()->setBold(true);

        $total_members = 0;

        $details = $this->landmark_model->get_sahyog_requests(-1, 1, $help_details->cdate);
        foreach ($details as $list)
        {
            if ($list->vendor_id == $vendor_id && $list->a_tb > 0)
            {
                $total_members += $list->a_tb;
            }
        }

        $rowCount = 3;

        $items = $help_details->vendor_items;
        foreach ($items as $item) 
        {
            $item_qty = $item->qty_person_month * $total_members * $help_details->total_months;
            $item_amt = $item_qty * $item->rate_unit;

            $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $item->item_name);
            $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $item->rate_unit);
            $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, ((int) $item_qty));
            $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, ($item_amt));

            $rowCount++;
        }

        foreach (range('A', 'D') as $columnID)
        {
            $objPHPExcel->getActiveSheet()->getColumnDimension($columnID)->setAutoSize(true);
        }

        $total_items = $rowCount - 1;

        $objPHPExcel->getActiveSheet()->setCellValue("A" . $rowCount, "Total");
        $objPHPExcel->getActiveSheet()->setCellValue("C" . $rowCount, "=SUM(C3:C" . $total_items . ")");
        $objPHPExcel->getActiveSheet()->setCellValue("D" . $rowCount, "=SUM(D3:D" . $total_items . ")");

        $objPHPExcel->getActiveSheet()->getStyle("A" . $rowCount . ":" . "D" . $rowCount)->getFont()->setBold(true);

        $file_name = $help_details->vendor_name . '_' . $month_names . "_Billing.xls";

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        ob_clean();
        $objWriter->save(str_replace(__FILE__, VENDORS_PATH . '/' . $vendor_id . '/' . $help_id . '/' . $file_name, __FILE__));

        $params = array();
        $params['billing_file_name'] = $file_name;

        $where = array('help_id' => $help_id, 'vendor_id' => $vendor_id);
        
        $table_name = "tbl_helped_vendors";
        $this->common_model->update_records($table_name, $params, $where);
    }

    public function generate_vendor_bank_file()
    {
        $help_id = $this->input->get('help_id');
        $vendor_ids = $this->input->get('vendor_ids');

        $arr_vendor_ids = explode(",", $vendor_ids);

        $help_details = $this->landmark_model->get_help_details($help_id);
        $month_names = str_replace(",", "-", $help_details->months) . "" . $help_details->year;

        $file_reference = "DSF " . $month_names;

        $sahyog_trust_bank_account_no = "121705001776";

        $cnt = 0;
        $file_data = array();

        foreach ($arr_vendor_ids as $vendor_id) 
        {
            $help_vendor_details = $this->landmark_model->get_helped_vendor_details($help_id, $vendor_id);
            $vendor_details = $this->landmark_model->get_vendor_details($vendor_id);

            if ($help_vendor_details->paid_amount != '' && $help_vendor_details->paid_date != '')
            {
                $file_data[$cnt]->debit_account = $sahyog_trust_bank_account_no;

                if (strpos($vendor_details->bank_name, "ICICI") !== false)
                {
                    $file_data[$cnt]->type = "WIB";
                    $file_data[$cnt]->ifsc_code = "";
                }
                else
                {
                    $file_data[$cnt]->type = "NFT";
                    $file_data[$cnt]->ifsc_code = $vendor_details->ifsc_code;
                }

                $file_data[$cnt]->account_no = $vendor_details->account_no;
                $file_data[$cnt]->member_name = $vendor_details->account_name;
                $file_data[$cnt]->amount = $help_vendor_details->paid_amount;

                $file_data[$cnt]->remarks = $month_names;
                $file_data[$cnt]->remarks_benf = "DSF " . $month_names;

                $cnt++;
            }
        }

        $file_name = "LL_" . date("Y-m-d-H-i-s") . '_' . $month_names . "_Sahyog_Vendor_Bank_Details.xls";
        $this->common_format($file_name, $file_data, $sahyog_trust_bank_account_no, $file_reference, VENDORS_PATH);

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="' . $file_name . '"');
        header('Cache-Control: max-age=0');

        ob_clean();
        readfile(VENDORS_PATH . $file_name);
    }

    public function download_tmb_report()
    {
        $help_id = $this->input->get('help_id');
        $vendor_id = $this->input->get('vendor_id');

        $help_details = $this->landmark_model->get_help_details($help_id, $vendor_id);
        $month_names = str_replace(",", "-", $help_details->month_names) . "" . $help_details->year;

        $dir_path = VENDORS_PATH . '/' . $vendor_id . '/' . $help_id;
        $zip_file = $dir_path . '/' . $help_details->vendor_name . '_' . $month_names . ".zip";

        // Get real path for our folder
        $rootPath = realpath($dir_path);

        // Initialize archive object
        $zip = new ZipArchive();
        $zip->open($zip_file, ZipArchive::CREATE | ZipArchive::OVERWRITE);

        // Create recursive directory iterator
        /** @var SplFileInfo[] $files */
        $files = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($rootPath), RecursiveIteratorIterator::LEAVES_ONLY
        );

        $help_vendor_details = $this->landmark_model->get_helped_vendor_details($help_id, $vendor_id);

        foreach ($files as $name => $file)
        {
            $file_name = $file->getFilename();
            // Skip directories (they would be added automatically)
            if (!$file->isDir())
            {
                // Get real and relative path for current file
                $filePath = $file->getRealPath();
                $relativePath = substr($filePath, strlen($rootPath) + 1);

                if ($file_name == $help_vendor_details->tmb_pdf_file_name || $file_name == $help_vendor_details->tmb_report_file_name)
                {
                    // Add current file to archive
                    $zip->addFile($filePath, $relativePath);
                }
            }
        }

        // Zip archive will be created only after closing object
        $zip->close();

        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename=' . basename($zip_file));
        header('Content-Transfer-Encoding: binary');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($zip_file));

        ob_clean();
        readfile($zip_file);
        
        unlink($zip_file);
    }

    public function download_billing()
    {
        $help_id = $this->input->get('help_id');
        $vendor_id = $this->input->get('vendor_id');

        $help_vendor_details = $this->landmark_model->get_helped_vendor_details($help_id, $vendor_id);

        $file_name = $help_vendor_details->billing_file_name;

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="' . $file_name . '"');
        header('Cache-Control: max-age=0');

        ob_clean();
        readfile(VENDORS_PATH . '/' . $vendor_id . '/' . $help_id . '/' . $file_name);
    }

    public function delete_files($target)
    {
        if (is_dir($target))
        {
            $files = glob($target . '*', GLOB_MARK); //GLOB_MARK adds a slash to directories returned

            foreach ($files as $file)
            {
                $this->delete_files($file);
            }

            rmdir($target);
        }
        elseif (is_file($target))
        {
            unlink($target);
        }
    }

    public function delete()
    {
        $help_id = $this->input->post('id');
        $this->landmark_model->delete_help($help_id);

        $data['status'] = TRUE;
        $data['message'] = "Help Deleted Successfully";
        echo json_encode($data);
    }

    public function get_cell_alphabate($count)
    {
        $alpha = array();
        $alpha[0] = "A";
        $alpha[1] = "B";
        $alpha[2] = "C";
        $alpha[3] = "D";
        $alpha[4] = "E";
        $alpha[5] = "F";
        $alpha[6] = "G";
        $alpha[7] = "H";
        $alpha[8] = "I";
        $alpha[9] = "J";
        $alpha[10] = "K";
        $alpha[11] = "L";
        $alpha[12] = "M";
        $alpha[13] = "N";
        $alpha[14] = "O";
        $alpha[15] = "P";
        $alpha[16] = "Q";
        $alpha[17] = "R";
        $alpha[18] = "S";
        $alpha[19] = "T";
        $alpha[20] = "U";
        $alpha[21] = "V";
        $alpha[22] = "W";
        $alpha[23] = "X";
        $alpha[24] = "Y";
        $alpha[25] = "Z";
        $alpha[26] = "AA";
        $alpha[27] = "AB";
        $alpha[28] = "AC";
        $alpha[29] = "AD";
        $alpha[30] = "AE";
        $alpha[31] = "AF";
        $alpha[32] = "AG";
		$alpha[33] = "AH";
		$alpha[34] = "AI";
		$alpha[35] = "AJ";
		$alpha[36] = "AK";
		$alpha[37] = "AL";
		$alpha[38] = "AM";
		$alpha[39] = "AN";
		$alpha[40] = "AO";
		$alpha[41] = "AP";
		$alpha[42] = "AQ";
		$alpha[43] = "AR";
		$alpha[44] = "AS";
		$alpha[45] = "AT";
		$alpha[46] = "AU";
		$alpha[47] = "AV";
		$alpha[48] = "AW";
		$alpha[49] = "AX";
		$alpha[50] = "AY";
		$alpha[51] = "AZ";

        return $alpha[$count];
    }

    public function get_cash_help()
    {
        $id = $this->input->post('id');

        $cash_help = $this->landmark_model->get_cash_help_details($id);
        $cash_help->month_name = get_month_name($cash_help->month);

        $result['status'] = TRUE;
        $result['data'] = $cash_help;

        echo json_encode($result);
    }

    public function facilitate_cash_help()
    {
        $params = array();
        $params['month'] = $this->input->post('ddlMonth');
        $params['year'] = $this->input->post('ddlYear');

        $params['vendors'] = $this->input->post('ddlVendors');
        $params['tb_help_amt'] = $this->input->post('txtTbHelpAmt');
        $params['vs_help_amt'] = $this->input->post('txtVsHelpAmt');
        $params['vp_help_amt'] = $this->input->post('txtVpHelpAmt');
        $params['add_help_amt'] = $this->input->post('txtAddHelpAmt');

        $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];
        $params['created_date'] = date('Y-m-d H:i:s');

        $table_name = "tbl_cash_help";
        $id = $this->common_model->insert_data($table_name, $params);

        $this->generate_cash_help($id);
        $this->generate_bank_file($id);

        $data['status'] = TRUE;
        $data['message'] = "Help Generated Successfully";

        echo json_encode($data);
    }

    public function regenerate_cash_help()
    {
        $id = $this->input->post('txt_id');

        $params = array();
        $params['vendors'] = $this->input->post('ddlVendors');
        $params['tb_help_amt'] = $this->input->post('txtTbHelpAmt');
        $params['vs_help_amt'] = $this->input->post('txtVsHelpAmt');
        $params['vp_help_amt'] = $this->input->post('txtVpHelpAmt');
        $params['add_help_amt'] = $this->input->post('txtAddHelpAmt');

        $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];
        $params['updated_date'] = date('Y-m-d H:i:s');

        $where = array('id' => $id);
        
        $table_name = "tbl_cash_help";
        $this->common_model->update_records($table_name, $params, $where);

        $this->generate_cash_help($id);
        $this->generate_bank_file($id);

        $data['status'] = TRUE;
        $data['message'] = "Help regenerated Successfully";

        echo json_encode($data);
    }

    public function generate_cash_help($id)
    {
        $cash_help = $this->landmark_model->get_cash_help_details($id);

        $arr_vendors = explode(",", $cash_help->vendors);

        $details = $this->landmark_model->get_sahyog_requests(-1, 1, $cash_help->created_date);
        if (count($details) == 0)
            return;

        $this->load->library('excel');

        $objPHPExcel = new PHPExcel();
        $objPHPExcel->setActiveSheetIndex(0);
        $objPHPExcel->setActiveSheetIndex(0);
        // set Header
        $range = 'A1:Z9999';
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
        $objPHPExcel->getActiveSheet()->SetCellValue('K1', 'TMB');
        $objPHPExcel->getActiveSheet()->SetCellValue('L1', 'TMB Base Amount');
        $objPHPExcel->getActiveSheet()->SetCellValue('M1', '');
        $objPHPExcel->getActiveSheet()->SetCellValue('N1', 'Family Count');
        $objPHPExcel->getActiveSheet()->SetCellValue('O1', 'Addon Cash Amount');
        $objPHPExcel->getActiveSheet()->SetCellValue('P1', '');
        $objPHPExcel->getActiveSheet()->SetCellValue('Q1', 'Total Amount');
        $objPHPExcel->getActiveSheet()->SetCellValue('R1', 'Bank Name');
        $objPHPExcel->getActiveSheet()->SetCellValue('S1', 'Account Name');
        $objPHPExcel->getActiveSheet()->SetCellValue('T1', 'Account No');
        $objPHPExcel->getActiveSheet()->SetCellValue('U1', 'Branch Name');
        $objPHPExcel->getActiveSheet()->SetCellValue('V1', 'IFSC Code');
        $objPHPExcel->getActiveSheet()->SetCellValue('W1', 'Address');
        $objPHPExcel->getActiveSheet()->SetCellValue('X1', 'City');
        $objPHPExcel->getActiveSheet()->SetCellValue('Y1', 'Vendor Name');
        $objPHPExcel->getActiveSheet()->SetCellValue('Z1', 'Date of Application');
        $this->cellColor($objPHPExcel, 'A1:Z1', 'F28A8C');

        $total_vs_count = 0;
        $total_vp_count = 0;
        $total_tb_count = 0;
        $total_add_count = 0;

        $total_vs_amount = 0;
        $total_vp_amount = 0;
        $total_tb_amount = 0;
        $total_add_amount = 0;

        $total_amount = 0;

        $sr_no = 1;
        $rowCount = 2;

        foreach ($details as $list)
        {
            $vs_help_amt = $cash_help->vs_help_amt;
            $vp_help_amt = $cash_help->vp_help_amt;
            $tb_help_amt = $cash_help->tb_help_amt;
            $add_help_amt = $cash_help->add_help_amt;

            $vs_cnt = $list->a_vs;
            $vp_cnt = $list->a_vp;
            $add_count = $this->landmark_model->get_sahyog_request_members_count($list->id);

            $tb_cnt = 0;
            $tb_amt = 0;

            $vs_amt = $vs_cnt * $vs_help_amt;
            $vp_amt = $vp_cnt * $vp_help_amt;

            if ($vp_amt < 2000 && $vs_cnt == 0)
            {
                $vp_amt = 2000;
            }
    
            if (in_array($list->vendor_id, $arr_vendors))
            {
                $tb_cnt = $list->a_tb;    
                $tb_amt = $tb_cnt * $tb_help_amt;
            }
            else
            {
                $tb_help_amt = 0;
                $add_count -= 1;
            }

            if ($cash_help->add_help_amt != 0)
            {
                $add_amt = $add_count * $add_help_amt;
            }
            else
            {
                $add_count = 0;
            }

            $tot_amt = $vs_amt + $vp_amt + $tb_amt + $add_amt;

            $total_vs_count += $vs_cnt;
            $total_vp_count += $vp_cnt;
            $total_tb_count += $tb_cnt;
            $total_add_count += $add_count;

            $total_vs_amount += $vs_amt;
            $total_vp_amount += $vp_amt;
            $total_tb_amount += $tb_amt;
            $total_add_amount += $add_amt;

            $total_amount += $tot_amt;

            $bank_details = $this->landmark_model->get_sahyog_bank_details($list->id);

            $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $sr_no);
            $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $list->pfc_no);
            $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $list->name);
            $objPHPExcel->getActiveSheet()->setCellValueExplicit('D' . $rowCount, $list->mobile_no, PHPExcel_Cell_DataType::TYPE_STRING);

            $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $vs_cnt);
            $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $vs_help_amt);
            $objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $vs_amt);

            $objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $vp_cnt);
            $objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $vp_help_amt);
            $objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $vp_amt);

            $objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $tb_cnt);
            $objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $tb_help_amt);
            $objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $tb_amt);

            $objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, $add_count);
            $objPHPExcel->getActiveSheet()->SetCellValue('O' . $rowCount, $add_help_amt);
            $objPHPExcel->getActiveSheet()->SetCellValue('P' . $rowCount, $add_amt);

            $objPHPExcel->getActiveSheet()->SetCellValue('Q' . $rowCount, $tot_amt);

            $objPHPExcel->getActiveSheet()->SetCellValue('R' . $rowCount, $bank_details->bank_name);
            $objPHPExcel->getActiveSheet()->SetCellValue('S' . $rowCount, $bank_details->account_name);
            $objPHPExcel->getActiveSheet()->SetCellValue('T' . $rowCount, $bank_details->account_no);
            $objPHPExcel->getActiveSheet()->SetCellValue('U' . $rowCount, $bank_details->branch_name);
            $objPHPExcel->getActiveSheet()->SetCellValue('V' . $rowCount, $bank_details->ifsc_code);

            $objPHPExcel->getActiveSheet()->SetCellValue('W' . $rowCount, $list->address);

            $objPHPExcel->getActiveSheet()->SetCellValue('X' . $rowCount, $list->city);
            $objPHPExcel->getActiveSheet()->SetCellValue('Y' . $rowCount, $list->vendor_name);
            $objPHPExcel->getActiveSheet()->SetCellValue('Z' . $rowCount, $list->application_date);

            $sr_no++;
            $rowCount++;
        }

        $newRowCount = $rowCount + 1;

        $objPHPExcel->getActiveSheet()->SetCellValue('E' . $newRowCount, '=SUM(E2:E' . $rowCount . ')');
        $objPHPExcel->getActiveSheet()->getStyle('E' . $newRowCount)->getFont()->setBold(true);

        $objPHPExcel->getActiveSheet()->SetCellValue('G' . $newRowCount, '=SUM(G2:G' . $rowCount . ')');
        $objPHPExcel->getActiveSheet()->getStyle('G' . $newRowCount)->getFont()->setBold(true);

        $objPHPExcel->getActiveSheet()->SetCellValue('H' . $newRowCount, '=SUM(H2:H' . $rowCount . ')');
        $objPHPExcel->getActiveSheet()->getStyle('H' . $newRowCount)->getFont()->setBold(true);

        $objPHPExcel->getActiveSheet()->SetCellValue('J' . $newRowCount, '=SUM(J2:J' . $rowCount . ')');
        $objPHPExcel->getActiveSheet()->getStyle('J' . $newRowCount)->getFont()->setBold(true);
        
        $objPHPExcel->getActiveSheet()->SetCellValue('K' . $newRowCount, '=SUM(K2:K' . $rowCount . ')');
        $objPHPExcel->getActiveSheet()->getStyle('K' . $newRowCount)->getFont()->setBold(true);
                
        $objPHPExcel->getActiveSheet()->SetCellValue('M' . $newRowCount, '=SUM(M2:M' . $rowCount . ')');
        $objPHPExcel->getActiveSheet()->getStyle('M' . $newRowCount)->getFont()->setBold(true);

        $objPHPExcel->getActiveSheet()->SetCellValue('N' . $newRowCount, '=SUM(N2:N' . $rowCount . ')');
        $objPHPExcel->getActiveSheet()->getStyle('N' . $newRowCount)->getFont()->setBold(true);

        $objPHPExcel->getActiveSheet()->SetCellValue('P' . $newRowCount, '=SUM(P2:P' . $rowCount . ')');
        $objPHPExcel->getActiveSheet()->getStyle('P' . $newRowCount)->getFont()->setBold(true);
                
        $objPHPExcel->getActiveSheet()->SetCellValue('Q' . $newRowCount, '=SUM(Q2:Q' . $rowCount . ')');
        $objPHPExcel->getActiveSheet()->getStyle('Q' . $newRowCount)->getFont()->setBold(true);
                
        $file_name = "LL_" . date("Y-m-d-H-i-s") . "_Sahyog_Cash_help.xls";

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        ob_clean();
        $objWriter->save(str_replace(__FILE__, SAHYOG_HELP_PATH . $file_name, __FILE__));

        $params = array();
        $params['vs_count'] = $total_vs_count;
        $params['vs_amount'] = $total_vs_amount;
        $params['vp_count'] = $total_vp_count;
        $params['vp_amount'] = $total_vp_amount;
        $params['tb_count'] = $total_tb_count;
        $params['tb_amount'] = $total_tb_amount;
        $params['add_count'] = $total_add_count;
        $params['add_amount'] = $total_add_amount;
        $params['total_amount'] = $total_amount;
        $params['file_name'] = $file_name;

        $where = array('id' => $id);
        
        $table_name = "tbl_cash_help";
        $this->common_model->update_records($table_name, $params, $where);
    }

    public function generate_bank_file($id)
    {
        $cash_help = $this->landmark_model->get_cash_help_details($id);

        $year = $cash_help->year;
        $month_name = get_month_name($cash_help->month);
        $arr_vendors = explode(",", $cash_help->vendors);

        $details = $this->landmark_model->get_sahyog_requests(-1, 1, $cash_help->created_date);
        if (count($details) == 0)
            return;

        $file_reference = "DSF " . substr($month_name, 0, 3)  . " " . substr($year, -2);

        $cnt = 0;
        $file_data = array();

        $sahyog_trust_bank_account_no = "121705001776";
        foreach ($details as $list)
        {
            $vs_help_amt = $cash_help->vs_help_amt;
            $vp_help_amt = $cash_help->vp_help_amt;
            $tb_help_amt = $cash_help->tb_help_amt;
            $add_help_amt = $cash_help->add_help_amt;

            $vs_cnt = $list->a_vs;
            $vp_cnt = $list->a_vp;
            $add_count = $this->landmark_model->get_sahyog_request_members_count($list->id);

            $tb_cnt = 0;
            $tb_amt = 0;

            $vs_amt = $vs_cnt * $vs_help_amt;
            $vp_amt = $vp_cnt * $vp_help_amt;

            if ($vp_amt < 2000 && $vs_cnt == 0)
            {
                $vp_amt = 2000;
            }
    
            if (in_array($list->vendor_id, $arr_vendors))
            {
                $tb_cnt = $list->a_tb;
                $tb_amt = $tb_cnt * $tb_help_amt;
            }

            if ($cash_help->add_help_amt != 0)
            {
                $add_amt = $add_count * $add_help_amt;
            }

            $tot_amt = $vs_amt + $vp_amt + $tb_amt + $add_amt;

            $bank_details = $this->landmark_model->get_sahyog_bank_details($list->id);

            $file_data[$cnt]->pfc_no = $list->pfc_no;
            $file_data[$cnt]->debit_account = $sahyog_trust_bank_account_no;

            if (strpos($bank_details->bank_name, "ICICI") !== false)
            {
                $file_data[$cnt]->type = "WIB";
                $file_data[$cnt]->ifsc_code = "";
            }
            else
            {
                $file_data[$cnt]->type = "NFT";
                $file_data[$cnt]->ifsc_code = $bank_details->ifsc_code;
            }

            $file_data[$cnt]->account_no = $bank_details->account_no;
            $file_data[$cnt]->member_name = $bank_details->account_name;
            $file_data[$cnt]->amount = $tot_amt;

            $file_data[$cnt]->remarks = $list->pfc_no . " " . $month_name . "" . $year;
            $file_data[$cnt]->remarks_benf = "DSF " . $month_name . "" . $year;
            
            $cnt++;
        }

        $file_name = "LL_" . date("Y-m-d-H-i-s") . "_Sahyog_Cash_Bank_Details.xls";
        $this->common_format($file_name, $file_data, $sahyog_trust_bank_account_no, $file_reference);

        $params = array();
        $params['bank_file_name'] = $file_name;

        $where = array('id' => $id);
        
        $table_name = "tbl_cash_help";
        $this->common_model->update_records($table_name, $params, $where);
    }

    public function common_format($file_name, $file_data, $sahyog_trust_bank_account_no, $file_reference, $file_path = '')
    {
        $this->load->library('excel');
        $objPHPExcel = new PHPExcel();
        $objPHPExcel->setActiveSheetIndex(0);
        $objPHPExcel->setActiveSheetIndex(0);
// set Header
        $range = 'A1:J9999';
        $objPHPExcel->getActiveSheet()
                ->getStyle($range)
                ->getNumberFormat()
                ->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);

        $objPHPExcel->getActiveSheet()->setTitle("INSTRUCTIONS");

        $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Instruction to create the uploadable file');
        $objPHPExcel->getActiveSheet()->SetCellValue('A3', 'Sr. No.');
        $objPHPExcel->getActiveSheet()->SetCellValue('B3', 'Instructions');
        $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);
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

        $objWorkSheet->mergeCellsByColumnAndRow(0, 1, 3, 1);
        $objWorkSheet->SetCellValue('A1', 'Trace Account →
(Where amount to be reversed in case of transaction failure)');

        $objWorkSheet->mergeCellsByColumnAndRow(0, 2, 3, 2);
        $objWorkSheet->SetCellValue('A2', 'Date of Transaction (Current Date or Future date for scheduled transaction)');

        $objWorkSheet->SetCellValue('F1', 'File Reference →
Maximum 10 character');
        $objWorkSheet->mergeCells('F1:F2');
        
        $objWorkSheet->getRowDimension('1')->setRowHeight(30.00);
        $objWorkSheet->getRowDimension('2')->setRowHeight(30.00);

        $objWorkSheet->SetCellValue('E1', $sahyog_trust_bank_account_no);
        $objWorkSheet->setCellValueExplicit('E2', '=TODAY()');

        $objWorkSheet->mergeCellsByColumnAndRow(6, 1, 7, 2);

        $objWorkSheet->SetCellValue('G1', $file_reference);

        $objWorkSheet->SetCellValue('J1', 'OutPut (from J4 to last line having data) to be copied and pasted into notepad and save as .txt file.');

        $objWorkSheet->SetCellValue('A4', 'Transaction type 
                                            (Within Bank (WIB)/
                                            NEFT (NFT)/
                                            RTGS (RTG)/
                                            IMPS (IFC))');
        $objWorkSheet->SetCellValue('B4', 'Debit Account no Should be exactly 12 digit');
        $objWorkSheet->SetCellValue('C4', 'IFSC (Always 11 character alphanumeric and 5th character always 0 (zero)) (For ICICI bank accounts keep it blank)');
        $objWorkSheet->SetCellValue('D4', 'Beneficiary Account No (Max length for other bank 34 character alphanumeric and for ICICI Bank 12 digit number )');
        $objWorkSheet->SetCellValue('E4', 'Beneficiary Name (Max length 32 Character) (No Special Character is allowed but Space is allowed)');
        $objWorkSheet->SetCellValue('F4', 'Amount (₹) (Should not be more than 15 digit including decimals and paise)');
        $objWorkSheet->SetCellValue('G4', 'Remarks for Client (should not be more than 21 characters)');
        $objWorkSheet->SetCellValue('H4', 'Remarks for Beneficiary (should not be more than 30 characters)');

        $objWorkSheet->setCellValueExplicit('J4', '=IF(AND(LEN(E1)=12,ISNUMBER(VALUE(E1)),ISERROR(MATCH("Please correct data",$J$5:$J$5004,0)),ISNUMBER(E2),E2>=TODAY(),LEN(G1)<11,LEN(SUM(IFERROR(ROUND($F$5:$F$5004,2),0)))<16),"FHR|0011|"&E1&"|INR|"&SUM(IFERROR(ROUND($F$5:$F$5004,2),0))&"|"&COUNT($F$5:$F$5004)&"|"&TEXT(E2,"mm/dd/yyyy")&"|"&G1&"^","Please correct data")');

        $objWorkSheet->getColumnDimension('A')->setWidth(19.56);
        $objWorkSheet->getColumnDimension('B')->setWidth(19.56);
        $objWorkSheet->getColumnDimension('C')->setWidth(19.56);
        $objWorkSheet->getColumnDimension('D')->setWidth(19.56);
        $objWorkSheet->getColumnDimension('E')->setWidth(30.11);
        $objWorkSheet->getColumnDimension('F')->setWidth(30.11);
        $objWorkSheet->getColumnDimension('G')->setWidth(19.56);
        $objWorkSheet->getColumnDimension('H')->setWidth(19.56);
        $objWorkSheet->getColumnDimension('J')->setWidth(100.00);
        $objWorkSheet->getColumnDimension('I')->setWidth(00.50);

        $objWorkSheet->getStyle('A1')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $objWorkSheet->getStyle('A2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $objWorkSheet->getStyle('E1')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $objWorkSheet->getStyle('E2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $objWorkSheet->getStyle('F1')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $objWorkSheet->getStyle('G1')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

        $objWorkSheet->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
        $objWorkSheet->getStyle('A2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
        $objWorkSheet->getStyle('E1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
        $objWorkSheet->getStyle('E2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
        $objWorkSheet->getStyle('F1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
        $objWorkSheet->getStyle('G1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

        $objWorkSheet->getStyle('A4')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $objWorkSheet->getStyle('B4')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $objWorkSheet->getStyle('C4')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $objWorkSheet->getStyle('D4')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $objWorkSheet->getStyle('E4')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $objWorkSheet->getStyle('F4')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $objWorkSheet->getStyle('G4')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $objWorkSheet->getStyle('H4')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $objWorkSheet->getStyle('J1')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

        $rowCount = 5;
        foreach ($file_data as $file)
        {
            $objWorkSheet->SetCellValue('A' . $rowCount, $file->type);
            $objWorkSheet->SetCellValue('B' . $rowCount, $file->debit_account, PHPExcel_Cell_DataType::TYPE_STRING);
            $objWorkSheet->SetCellValue('C' . $rowCount, trim($file->ifsc_code));
            $objWorkSheet->setCellValueExplicit('D' . $rowCount, trim($file->account_no), PHPExcel_Cell_DataType::TYPE_STRING);
            $objWorkSheet->SetCellValue('E' . $rowCount, $file->member_name);
            $objWorkSheet->SetCellValue('F' . $rowCount, $file->amount);

            $objWorkSheet->SetCellValue('G' . $rowCount, strtoupper(mb_substr($file->remarks,0,21)));
            $objWorkSheet->SetCellValue('H' . $rowCount, strtoupper(mb_substr($file->remarks_benf,0,30)));
            $objWorkSheet->setCellValueExplicit('J' . $rowCount, '=IF(AND(ISBLANK(A' . $rowCount . '),ISBLANK(B' . $rowCount . '),ISBLANK(C' . $rowCount . '),ISBLANK(D' . $rowCount . '),ISBLANK(E' . $rowCount . '),ISBLANK(F' . $rowCount . '),ISBLANK(G' . $rowCount . ')),"",IF(AND(OR(A' . $rowCount . '="WIB",A' . $rowCount . '="NFT",A' . $rowCount . '="RTG",A' . $rowCount . '="IFC"),LEN(B' . $rowCount . ')=12,ISNUMBER(VALUE(B' . $rowCount . ')),IF(A' . $rowCount . '="WIB",ISBLANK(C' . $rowCount . '),AND(LEN(C' . $rowCount . ')=11,MID(C' . $rowCount . ',5,1)="0")),IF(A' . $rowCount . '="WIB",AND(LEN(D' . $rowCount . ')=12,ISNUMBER(VALUE(D' . $rowCount . '))),LEN(D' . $rowCount . ')<35),IF(ISNUMBER(F' . $rowCount . '),LEN(ROUND(F' . $rowCount . ',2))<16),LEN(G' . $rowCount . ')<31,IF(A' . $rowCount . '="WIB",OR(COUNTA(A' . $rowCount . ':G' . $rowCount . ')=6,COUNTA(A' . $rowCount . ':G' . $rowCount . ')=7),COUNTA(A' . $rowCount . ':G' . $rowCount . ')=7)),IF(A' . $rowCount . '="WIB","APW","APO")&"|"&A' . $rowCount . '&"|"&ROUND(F' . $rowCount . ',2)&"|INR|"&B' . $rowCount . '&"|0011|"&IF(A' . $rowCount . '="WIB","ICIC0000011",C' . $rowCount . ')&"|"&D' . $rowCount . '&"|0011|"&E' . $rowCount . '&"|"&G' . $rowCount . '&"|"&H' . $rowCount . '&"^","Please correct data"))');
            $objWorkSheet->getCell('J' . $rowCount)->getCalculatedValue();

            $rowCount++;
        }

        $objWorkSheet->getStyle('A1:A' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
        $objWorkSheet->getStyle('B1:B' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
        $objWorkSheet->getStyle('C1:C' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
        $objWorkSheet->getStyle('D1:D' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
        $objWorkSheet->getStyle('E1:E' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
        $objWorkSheet->getStyle('F1:F' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
        $objWorkSheet->getStyle('G1:G' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
        $objWorkSheet->getStyle('H1:H' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);

        $objWorkSheet->getStyle('B4:B' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
        $objWorkSheet->getStyle('C4:C' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
        $objWorkSheet->getStyle('E4:E' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
        $objWorkSheet->getStyle('F5:F' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
        $objWorkSheet->getStyle('G4:G' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);

        $objPHPExcel->getActiveSheet()->getStyle('A1:A' . $rowCount)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);
        $objPHPExcel->getActiveSheet()->getStyle('B1:B' . $rowCount)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_GENERAL);
        $objPHPExcel->getActiveSheet()->getStyle('C1:C' . $rowCount)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_NUMBER);
        $objPHPExcel->getActiveSheet()->getStyle('D1:D' . $rowCount)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);
        $objPHPExcel->getActiveSheet()->getStyle('E1:E' . $rowCount)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);
        $objPHPExcel->getActiveSheet()->getStyle('F1:F' . $rowCount)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);
        $objPHPExcel->getActiveSheet()->getStyle('G1:G' . $rowCount)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);
        $objPHPExcel->getActiveSheet()->getStyle('H1:H' . $rowCount)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);
        
        $objPHPExcel->getActiveSheet()->getStyle('E2')->getNumberFormat()->setFormatCode('mmmm dd", "yyyy');
        
        $styleArray = array(
            'font' => array(
                'color' => array('rgb' => 'FFFFFF'),
                'size' => 11,
                'name' => 'Calibri'
            ), 'fill' => array(
                'type' => PHPExcel_Style_Fill::FILL_SOLID,
                'color' => array('rgb' => '000000')
        ));
        $objWorkSheet->getStyle('A4:H4')->applyFromArray($styleArray);
        $objWorkSheet->getStyle('A1:D2')->applyFromArray($styleArray);
        $objWorkSheet->getStyle('F1:F2')->applyFromArray($styleArray);
        
        $styleArray1 = array(
            'font' => array(
                'color' => array('rgb' => '000000'),
                'size' => 10,
                'name' => 'Calibri'
            ), 'fill' => array(
                'type' => PHPExcel_Style_Fill::FILL_SOLID,
                'color' => array('rgb' => 'FFE699')
        ));
        $objWorkSheet->getStyle('A5:H' . $rowCount)->applyFromArray($styleArray1);
        $objWorkSheet->getStyle('E1:E2')->applyFromArray($styleArray1);
        $objWorkSheet->getStyle('G1:H2')->applyFromArray($styleArray1);
        
        $styleArray2 = array(
            'font' => array(
                'color' => array('rgb' => '000000'),
                'size' => 10,
                'name' => 'Calibri'
            ), 'fill' => array(
                'type' => PHPExcel_Style_Fill::FILL_SOLID,
                'color' => array('rgb' => 'C5E0B4')
        ));
        $objWorkSheet->getStyle('J4:J' . $rowCount)->applyFromArray($styleArray2);
        
        $styleArray3 = array(
            'font' => array(
                'color' => array('rgb' => '000000'),
                'size' => 10,
                'name' => 'Calibri'
            ), 'fill' => array(
                'type' => PHPExcel_Style_Fill::FILL_SOLID,
                'color' => array('rgb' => 'C00000')
        ));
        $objWorkSheet->getStyle('I1:I' . $rowCount)->applyFromArray($styleArray3);

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->setPreCalculateFormulas(true);
        ob_clean();

        if ($file_path == '')
            $file_path = SAHYOG_HELP_PATH;

        $objWriter->save(str_replace(__FILE__, $file_path . $file_name, __FILE__));
    }

    public function download_cash_help($id)
    {
        $cash_help = $this->landmark_model->get_cash_help_details($id);
        $file_name = $cash_help->file_name;

        if ($file_name != NULL)
        {
            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment;filename="' . $file_name . '"');
            header('Cache-Control: max-age=0');

            ob_clean();
            readfile(SAHYOG_HELP_URL . $file_name);
        }
    }

    public function download_bank_file($id)
    {
        $cash_help = $this->landmark_model->get_cash_help_details($id);
        $file_name = $cash_help->bank_file_name;

        if ($file_name != NULL)
        {
            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment;filename="' . $file_name . '"');
            header('Cache-Control: max-age=0');

            ob_clean();
            readfile(SAHYOG_HELP_URL . $file_name);
        }
    }

    public function listing_generated_helps()
    {
        $data['module'] = 'sahyog_help/listing_generated_helps';
        $data['module_title'] = "Listing for generated Help";
        $data['page_title'] = CLIENT_NAME . " - Listing for generated Help";
        $data['current_page'] = "listing_generated_helps";
        $this->load->view('index', $data);
    }

    public function listshelp()
    {
        $gen_help = $this->landmark_model->get_listing_generated_helps();
        $cnt = 0;
        foreach ($gen_help as $help)
        {
            $month_names = "";
            $months = explode(",", $help->months);
            //print_r($months);
            foreach ($months as $month)
            {
                $month_names .= get_month_name($month) . ",";
            }
            $gen_help[$cnt]->months = substr_replace($month_names, "", -1);
            $cnt++;
        }
        //print_r($gen_help);//die;
        $data['months'] = $gen_help;
        //echo "<PRE>";
        // print_r($data);die;
        //$data = $this->landmark_model->get_listing_generated_helps();
        $result['status'] = TRUE;
        $result['data'] = $data['months'];
        $result['current_page'] = "listing_generated_helps";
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
		
	public function delete_cash_help()
    {
        $id = $this->input->post('id');
        $params = array('is_deleted' => 1);
        $where = array('id' => $id);
        $table_name = "tbl_cash_help";
        $id = $this->common_model->update_records($table_name, $params, $where);
        $data['status'] = TRUE;
        $data['message'] = "Cash Help Deleted Successfully";
        echo json_encode($data);
    }
}
