<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Api_dboard extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Api_Model', 'api_model');
        $this->load->model('Common_Model', 'common_model');
    }

    public function allow_access()
    {
        // if user has sahyog request - do no allow sahyog loan
        $pfc_no = $this->input->post('pfc_no');
        $check_loan = $this->api_model->check_loan_exists($pfc_no);


        // check if any requests exists. 
        $check_request = $this->api_model->check_sahyog_requests($pfc_no);
        if (empty($check_loan) && empty($check_request))
        {

            $result['allow_loan'] = true;
            $result['allow_request'] = true;
        }

        if (empty($check_loan) && !empty($check_request))
        {

            $result['allow_loan'] = false;
            $result['allow_request'] = true;
        }

        if (!empty($check_loan) && empty($check_request))
        {

            $result['allow_loan'] = true;
            $result['allow_request'] = false;
        }
        echo json_encode($result);
    }

    public function index()
    {
        //error_reporting(E_ALL);
        //ini_set('display_errors', 1);
        $pfc_no = $this->input->post('pfc_no');

        $loan_details = $this->api_model->get_loan_details($pfc_no);

        $monthly_help = $this->api_model->get_last_monthly_help();
        $arrMonths = explode(",", $monthly_help->months);
        $month_names = "";
        foreach ($arrMonths as $month)
        {
            $month_names .= get_month_name($month) . "-";
        }
        $month_names = substr_replace($month_names, "", -1);

        // check if this PFC has any VS & VP help.
        $check_requests = $this->api_model->check_pfc_requests($pfc_no);

        if (empty($loan_details))
        {

            $helps = array();
            $cnt = 0;
            if ($check_requests->tm > 0 && $check_requests->tm_dt < $monthly_help->created_date)
            {
                $file_name = $this->tm_pdf($pfc_no);
                //$file_name = "";
                $result['sahyog_tm'] = 'http://landmarklive.in/uploads/help_pdfs/' . $file_name;
                $result['tm_title'] = "TRIMASIK BHAKTI";
                $result['status'] = true;
                $result['message'] = "Dashboard details for given PFC. ";
            }
            else
            {
                $result['status'] = false;
                $result['message'] = "Looks like you do not have any approved request.";
            }
            if ($check_requests->vs > 0 && $check_requests->vs_dt < $monthly_help->created_date)
            {
                // get vs bank details
                $result['vs_vp_title'] = "VATSALYA PURTI / VADIL SANMAN";
                $bank = $this->api_model->get_pfc_bank_details($pfc_no, 1);
                //Vadil Sanman Amount Rs. __ for the month of __ transferred on __ in your account no. __ of __ bank. Please check after 3 days. If amount not received, please contact us.
                $vadil_amt = $check_requests->vs * $monthly_help->vadil_amt;
                //  $helps[$cnt++]->msg = "Vadil Sanman Amount Rs $vadil_amt for the Month $month_names of transferred on $monthly_help->cdate in your account no. $bank->account_no of $bank->bank bank. Please check after 3 days. If amount not received, please contact us";
                $result['status'] = true;
                $result['message'] = "Dashboard details for given PFC. ";
            }
            else
            {
                $result['status'] = false;
                $result['message'] = "Looks like you do not have any approved request.";
            }

            if ($check_requests->vp > 0 && $check_requests->vp_dt < $monthly_help->created_date)
            {
                $result['vs_vp_title'] = "VATSALYA PURTI / VADIL SANMAN";
                $bank = $this->api_model->get_pfc_bank_details($pfc_no, 3);
                $monthly_amt = ($check_requests->vp * $monthly_help->monthly_amt);
                //Vatsalya Purti Amount Rs. __ for the month of __ transferred on __ in your account no. __ of __ bank. Please check after 3 days. If amount not received, please contact us. 
                // $helps[$cnt++]->msg = "Vatsalya Purti Amount Rs. $monthly_amt for the month of __ transferred on $monthly_help->cdate in your account no. $bank->account_no of $bank->bank bank. Please check after 3 days. If amount not received, please contact us.";
                $result['status'] = true;
                $result['message'] = "Dashboard details for given PFC. ";
            }
            else
            {
                $result['status'] = false;
                $result['message'] = "Looks like you do not have any approved request.";
            }
            if (!empty($helps))
            {
                $result['loan_title'] = "SAHYOG LOAN";
                //     $result['helps'] = $helps;
                $result['status'] = false;
                $result['message'] = "Dashboard details to show. ";
            }
            else
            {
                $result['status'] = false;
                $result['message'] = "Looks like you do not have any approved request.";
            }
        }
        else
        {
            $result['loan_details'] = "Your loan is approved for " . $loan_details->approved_amt . " on " . $loan_details->udate;
            $result['status'] = true;
            $result['message'] = "Dashboard details for given PFC. ";
        }
        echo json_encode($result);
    }

    public function tm_pdf($pfc_no)
    {
        // get last help for the user. 
        $last_help = $this->api_model->get_last_help();
        $help_id = $last_help->id;

        $vendor_id = $this->api_model->get_user_vendor($pfc_no);
        $arr_family_details = $this->api_model->get_vendor_family_count_tb($vendor_id, $pfc_no);
        $arr_vendor_item_rates = $this->api_model->get_vendor_item_rates_for_help($vendor_id, $help_id);

        $months = $this->api_model->get_help_months($help_id);
        $vendor_name = $this->api_model->get_vendor_name($vendor_id);
        $arrMonths = explode(",", $months);
        $month_names = "";
        foreach ($arrMonths as $month)
        {
            $month_names .= get_month_name($month) . "-";
        }
        $month_names = substr_replace($month_names, "", -1);
        $month_names = $month_names . "-2020";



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

        foreach ($arr_family_details as $family)
        {
            $set_html = ' <table class = "table"  width = "100%" border = "1"  cellpadding="5" style="text-align: center;
"  rules = "all" >
                                                <tr style="">
                                                  <th colspan="3" ><strong>tri monthly bhakti [' . $month_names . ']</strong></th>
                                                  <th><strong>Date</strong></th>
                                                </tr>
                                                <tr>
                                                  <th colspan="3"><strong>DISPATCH ORDER</strong></th>
                                                  <th>25/03/2020</th>
                                                </tr>
                                                <tr><td colspan="4">&nbsp;</td></tr>
                                                <tr>
                                                  <th><strong>Vendor Name</strong></th>
                                                  <td colspan="3">' . $vendor_name . '</td>
                                                </tr>
                                                <tr><td colspan="4">&nbsp;</td></tr>
                                                <tr>
                                                  <th><strong>NAME OF FAMILY HEAD</strong></th>
                                                  <td colspan="3">' . $family->family_head . '</td>
                                                </tr>
                                                <tr>
                                                  <th><strong>PFC NO</strong></th>
                                                  <td>' . $family->pfc_no . '</td>
                                                  <th><strong>FAMILY MEMBERS</strong></th>
                                                  <td>' . $family->family_cnt . '</td>
                                                </tr>
                                                <tr>
                                                  <th><strong>ADDRESS</strong></th>
                                                  <td colspan="3">' . $family->address . '</td>
                                                </tr>
                                                <tr>
                                                  <th><strong>CITY</strong></th>
                                                  <td colspan="3">' . $family->city . '</td>
                                                </tr>
                                                <tr><td colspan="4"><br/><br /></td></tr>
                                                <tr><th colspan="4"><strong>ORDER DETAILS</strong></th></tr>
                                                <tr>
                                                  <th><strong>SR. NO</strong></th>
                                                  <th><strong>ITEM</strong></th>
                                                  <th><strong>QUANTITY</strong></th>
                                                  <th><strong>UNIT</strong></th>
                                                </tr>';
            $items = '';
            $cnt = 1;
            foreach ($arr_vendor_item_rates as $item)
            {
                $items = $items . '<tr>
                                                  <td>' . $cnt++ . '</td>
                                                  <td>' . $item->iname . '</td>
                                                  <td>' . ($item->base_qty * $item->total_months * $family->family_cnt) . '</td>
                                                  <td>' . $item->unit . '</td>
                                                </tr>';
            }
            $set_html = $set_html . $items .
                    '<tr><td colspan="4"><br/><br /></td></tr>
                                                <tr><td colspan="2">&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td></tr>
                                                <tr><th colspan="2">Receiver Signature</th><th>Date</th><th>Mobile Number</th></tr>
                                              </table>
                                              </td>
                                              </tr>
                                              </table> <br /><br /><br />';
            $tcpdf->writeHTMLCell(0, 0, '', '', $set_html, 0, 1, 0, true, '', true);
        }
        ob_clean();
        //$tcpdf->Output('example_002.pdf', 'I');
        $file_name = 'Dispatch_Order_' . $pfc_no . '.pdf';
        $tcpdf->Output($_SERVER['DOCUMENT_ROOT'] . 'uploads/help_pdfs/' . $file_name, 'F');
        return $file_name;
    }

    public function check_disclaimer()
    {
        $pfc_no = $this->input->post('pfc_no');
        $is_from = $this->input->post('is_from');
        $result = $this->api_model->check_disclaimer($pfc_no, $is_from);
        if ($result == 0 && $result != null)
        {
            $disclaimer_text = $this->api_model->get_disclaimer_text($is_from);
        }

        $data['status'] = TRUE;
        $data['message'] = "Disclaimer data";
        $data['disclaimer_status'] = $result;
        $data['disclaimer_text'] = $disclaimer_text;
        echo json_encode($data);
    }

    public function approve_disclaimer()
    {
        $pfc_no = $this->input->post('pfc_no');
        $is_from = $this->input->post('is_from');

        // trade center seller
        if ($is_from == "1")
        {

            //tbl_marketplace_profile
            $table_name = "tbl_marketplace_profile";
            $where = array('pfc_no' => $pfc_no);
            $params['disclaimer_approved'] = 1;
            $this->common_model->update_records($table_name, $params, $where);
        }

        // trade center buyer
        if ($is_from == "2")
        {
            if ($pfc_no > 10000)
            {
                $table_name = "tbl_nopfc_sahyog_users";
                $where = array('non_pfc_no' => $pfc_no);
                $params['disclaimer_approved'] = 1;
                $this->common_model->update_records($table_name, $params, $where);
            }
            else
            {
                $table_name = "master_pfc_details";
                $where = array('pfc_no' => $pfc_no);
                $params['tc_disclaimer_buyer'] = 1;
                $this->common_model->update_records($table_name, $params, $where);
            }
        }

        // recuiter
        if ($is_from == "3")
        {
            
        }

        // employment
        if ($is_from == "4")
        {
            
        }
        $data['status'] = TRUE;
        $data['message'] = "Disclaimer approved successfully";

        echo json_encode($data);
    }
}
