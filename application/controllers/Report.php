<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Report extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $data['module'] = 'reports/index';
        $data['current_page'] = "report";
        $pfc_list = array();
        $cnt = 0;

        /*$requested_details = $this->landmark_model->requested_pfc_count();
        foreach ($requested_details as $requested)
        {
            $api_details = $this->landmark_model->third_party_count($requested->pfc_no);
            if ($api_details->api_cnt != $requested->request_cnt)
            {
                $pfc_list[$cnt]->pfc_no = $requested->pfc_no;
                $pfc_list[$cnt]->api_cnt = $api_details->api_cnt;
                $pfc_list[$cnt]->request_cnt = $requested->request_cnt;
                $cnt++;
            }
        }*/
        $data['lists'] = $pfc_list;
        $data['module_title'] = "Requests Management";
        $data['page_title'] = CLIENT_NAME . " - Requests management";
        $this->load->view('index', $data);
    }

    public function education()
    {
        $data['module'] = 'reports/education_index';
        $data['current_page'] = "education";
        $data['module_title'] = "Education Requests Management";
        $data['page_title'] = CLIENT_NAME . " - Education Requests management";
        $this->load->view('index', $data);
    }

    public function hostel()
    {
        $data['module'] = 'reports/hostel_index';
        $data['current_page'] = "hostel";
        $data['module_title'] = "Hostel Requests Management";
        $data['page_title'] = CLIENT_NAME . " - Hostel Requests management";
        $this->load->view('index', $data);
    }

    public function sahyog_requests()
    {
        $data['module'] = 'reports/sahyog_requests';
        $data['current_page'] = "sahyog";
        $data['module_title'] = "Requests Management";
        $data['page_title'] = CLIENT_NAME . " - Requests management";
        $this->load->view('index', $data);
    }

    public function sahyog_pending_requests()
    {
        $data['module'] = 'reports/sahyog_requests';
        $data['status'] = 0;
        $data['non_pfc'] = false;
        $data['current_page'] = "sahyog";
        $data['module_title'] = "Sahyog Pending Requests Management";
        $data['page_title'] = CLIENT_NAME . " - Sahyog Disapproved Requests management";
        $this->load->view('index', $data);
    }

    public function sahyog_approved_requests()
    {
        $data['module'] = 'reports/sahyog_requests';
        $data['status'] = 1;
        $data['non_pfc'] = false;
        $data['current_page'] = "sahyog";
        $data['module_title'] = "Sahyog Approved Requests Management";
        $data['page_title'] = CLIENT_NAME . " - Sahyog Approved Requests  management";
        $this->load->view('index', $data);
    }

    public function sahyog_disapproved_requests()
    {
        $data['module'] = 'reports/sahyog_requests';
        $data['status'] = 2;
        $data['non_pfc'] = false;
        $data['current_page'] = "sahyog";
        $data['module_title'] = "Sahyog Disapproved Requests Management";
        $data['page_title'] = CLIENT_NAME . " - Sahyog Disapproved Requests management";
        $this->load->view('index', $data);
    }

    public function sahyog_under_process_requests()
    {
        $data['module'] = 'reports/sahyog_requests';
        $data['status'] = 3;
        $data['non_pfc'] = false;
        $data['current_page'] = "sahyog";
        $data['module_title'] = "Sahyog Under Process Requests Management";
        $data['page_title'] = CLIENT_NAME . " - Sahyog Under Process Requests management";
        $this->load->view('index', $data);
    }

    public function sahyog_delivered_requests()
    {
        $data['module'] = 'reports/sahyog_requests';
        $data['status'] = 4;
        $data['non_pfc'] = false;
        $data['current_page'] = "sahyog";
        $data['module_title'] = "Sahyog Delivered Requests Management";
        $data['page_title'] = CLIENT_NAME . " - Sahyog Delivered Requests  management";
        $this->load->view('index', $data);
    }

    public function non_pfc_sahyog_pending_requests()
    {
        $data['module'] = 'reports/sahyog_requests';
        $data['status'] = 0;
        $data['non_pfc'] = true;
        $data['current_page'] = "sahyog";
        $data['module_title'] = "NON PFC Sahyog Pending Requests Management";
        $data['page_title'] = CLIENT_NAME . " - Sahyog Disapproved Requests management";
        $this->load->view('index', $data);
    }

    public function non_pfc_sahyog_approved_requests()
    {
        $data['module'] = 'reports/sahyog_requests';
        $data['status'] = 1;
        $data['non_pfc'] = true;
        $data['current_page'] = "sahyog";
        $data['module_title'] = "NON PFC Sahyog Approved Requests Management";
        $data['page_title'] = CLIENT_NAME . " - Sahyog Approved Requests  management";
        $this->load->view('index', $data);
    }

    public function non_pfc_sahyog_disapproved_requests()
    {
        $data['module'] = 'reports/sahyog_requests';
        $data['status'] = 2;
        $data['non_pfc'] = true;
        $data['current_page'] = "sahyog";
        $data['module_title'] = "NON PFC Sahyog Disapproved Requests Management";
        $data['page_title'] = CLIENT_NAME . " - Sahyog Disapproved Requests management";
        $this->load->view('index', $data);
    }

    public function non_pfc_sahyog_under_process_requests()
    {
        $data['module'] = 'reports/sahyog_requests';
        $data['status'] = 3;
        $data['non_pfc'] = true;
        $data['current_page'] = "sahyog";
        $data['module_title'] = "NON PFC Sahyog Under Process Requests Management";
        $data['page_title'] = CLIENT_NAME . " - Sahyog Under Process Requests management";
        $this->load->view('index', $data);
    }

    public function non_pfc_sahyog_delivered_requests()
    {
        $data['module'] = 'reports/sahyog_requests';
        $data['status'] = 4;
        $data['non_pfc'] = true;
        $data['current_page'] = "sahyog";
        $data['module_title'] = "NON PFC Sahyog Delivered Requests Management";
        $data['page_title'] = CLIENT_NAME . " - Sahyog Delivered Requests  management";
        $this->load->view('index', $data);
    }

    public function nopfc_sahyog_requests()
    {
        $data['module'] = 'reports/requests_nopfc';
        $data['current_page'] = "sahyog";
        $data['module_title'] = "Requests Management";
        $data['page_title'] = CLIENT_NAME . " - Requests management";
        $this->load->view('index', $data);
    }

    public function sahyog_lists()
    {
        $cid = $this->input->post('cid');
        $status = $this->input->post('status');
        $non_pfc = $this->input->post('non_pfc');
        //
        $requests = $this->landmark_model->sahyog_requests($cid, $status, $non_pfc);
        $arr_pfclist = $this->landmark_model->sahyog_requests_pfc($cid, $status, $non_pfc);

        /*
          if (!$non_pfc)
          {
          foreach ($arr_pfclist as $key => $value)
          {
          $family = $this->landmark_model->get_family_details($value->pfc_no);
          $address = $family['Address1'] . " " . $family['Address2'] . " " . $family['Address3'] . " " . $family['SubCity'] . " " . $family['City'] . " " . $family['State'] . " " . $family['Pincode'];
          foreach ($requests as $details)
          {
          if ($details->pfc_no == $value->pfc_no)
          {
          $details->address = $address;
          $details->city = $family['City'];
          $data[] = $details;
          }
          }
          }
          } */

        $result['current_page'] = "sahyog";
        $result['status'] = TRUE;
        $result['data'] = $requests;
        echo json_encode($result);
    }

    public function education_requests()
    {
        $data['module'] = 'reports/education_requests';
        $data['module_title'] = "Education Requests Management";
        $data['current_page'] = "education";
        $data['page_title'] = CLIENT_NAME . " - Education Requests management";
        $this->load->view('index', $data);
    }

    public function nopfc_education_requests()
    {
        $data['module'] = 'reports/education_requests_nopfc';
        $data['module_title'] = "Education Requests Management";
        $data['current_page'] = "education";
        $data['page_title'] = CLIENT_NAME . " - Education Requests management";
        $this->load->view('index', $data);
    }

    public function education_lists()
    {
        $data = $this->landmark_model->education_requests();
        $result['status'] = TRUE;
        $result['current_page'] = "education";
        $result['data'] = $data;
        echo json_encode($result);
    }

    public function hostel_requests()
    {
        $data['module'] = 'reports/hostel_requests';
        $data['module_title'] = "Hostel Requests Management";
        $data['current_page'] = "hostel";
        $data['page_title'] = CLIENT_NAME . " - Hostel Requests management";
        $this->load->view('index', $data);
    }

    public function nopfc_hostel_requests()
    {
        $data['module'] = 'reports/hostel_requests_nopfc';
        $data['module_title'] = "Hostel Requests Management";
        $data['current_page'] = "hostel";
        $data['page_title'] = CLIENT_NAME . " - Hostel Requests management";
        $this->load->view('index', $data);
    }

    public function hostel_lists()
    {
        $data = $this->landmark_model->hostel_requests();
        $result['status'] = TRUE;
        $result['data'] = $data;
        $result['current_page'] = "hostel";
        echo json_encode($result);
    }

    public function change_status()
    {
        $id = $this->input->post('id');
        $where = array('id' => $id);

        // add entries to LOG table 
        if ($this->input->post('ddlStatus') == 2 || $this->input->post('ddlStatus') == 0)
        {
            // fetch entire request record - add it to LOG table & remove it from category table. 
            $request_data = $this->landmark_model->get_category_request($id);
            $params = array();
            $params['member_id'] = $request_data->member_id;
            $params['category_id'] = $request_data->category_id;
            $params['is_deleted'] = $request_data->is_deleted;
            $params['status'] = $this->input->post('ddlStatus');
            $params['remarks'] = $this->input->post('txtRemarks');
            $params['created_by'] = $request_data->created_by;
            $params['created_date'] = $request_data->created_date;
            $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];
            $params['updated_date'] = date('Y-m-d H:i:s');
            $table_name = "tbl_requests_members_category_log";
            $insert_id = $this->common_model->insert_data($table_name, $params, $where);
        }
        $params = array();
        $params['remarks'] = $this->input->post('txtRemarks');
        if ($this->input->post('ddlStatus') == 2 || $this->input->post('ddlStatus') == 0)
        {
            $params['is_deleted'] = 1;
            $params['remarks'] = "";
        }
        $params['status'] = $this->input->post('ddlStatus');
        $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];
        $params['updated_date'] = date('Y-m-d H:i:s');
        $table_name = "tbl_requests_members_category";
        $update_id = $this->common_model->update_records($table_name, $params, $where);

        // check if all categories for member is deleted - update member status as deleted. 
        $request_data = $this->landmark_model->get_category_request($id);
        $delete_member = $this->landmark_model->check_all_category_deleted($request_data->member_id);
        if ($delete_member->deleted_categories == $delete_member->total_categories)
        {
            // update member status as deleted. 
            $table_name = "tbl_requests_members";
            $params["is_deleted"] = 1;
            $where = array("id" => $request_data->member_id);
            $id = $this->common_model->update_records($table_name, $params, $where);
        }
        $data['status'] = TRUE;
        $data['message'] = "Request status changed successfully";
        echo json_encode($data);
    }

    public function change_hostel_status()
    {
        $id = $this->input->post('id');
        $where = array('id' => $id);
        $params = array();
        $params['remarks'] = $this->input->post('txtRemarks');
        $params['status'] = $this->input->post('ddlStatus');
        $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];
        $params['updated_date'] = date('Y-m-d H:i:s');
        $table_name = "tbl_hostel_requests";
        $id = $this->common_model->update_records($table_name, $params, $where);
        $data['status'] = TRUE;
        $data['message'] = "Request status changed successfully";
        echo json_encode($data);
    }

    public function non_pfc_users()
    {
        $data['module'] = 'reports/non_pfc_users';
        $data['current_page'] = "non_pfc_users";
        $data['module_title'] = "List of NON PFC Users";
        $data['page_title'] = CLIENT_NAME . " - List of NON PFC Users";
        $this->load->view('index', $data);
    }

    public function non_pfc_lists()
    {
        $data = $this->landmark_model->get_non_pfc_list();
        $result['status'] = TRUE;
        $result['data'] = $data;
        $result['current_page'] = "non_pfc_users";
        echo json_encode($result);
    }

    public function non_pfc_view($id)
    {
        $user_details = $this->landmark_model->nonpfc_user_details($id);
        $member_details = $this->landmark_model->nonpfc_member_details($user_details->non_pfc_no);
        $data['module'] = 'reports/nonpfc_view';
        $data['current_page'] = "non_pfc_users";
        $data['module_title'] = "NON PFC User details";
        $data['page_title'] = CLIENT_NAME . " - NON PFC User details";
        $data['member_details'] = $member_details;
        $data['user_details'] = $user_details;
        $data['id'] = $id;
        $this->load->view('index', $data);
    }

    public function non_pfc_delete()
    {
        $non_pfc_no = $this->input->post('non_pfc_no');
        // delete non pfc head user along with all members. 
        $this->landmark_model->delete_non_pfc_user($non_pfc_no);
        $result['status'] = TRUE;
        $result['message'] = "NON PFC user successfully deleted";
        $result['current_page'] = "non_pfc_users";
        echo json_encode($result);
    }

    public function non_pfc_member_delete()
    {
        $id = $this->input->post('id');
        // delete non pfc head user along with all members. 
        $this->landmark_model->delete_non_pfc_member($id);
        $result['status'] = TRUE;
        $result['message'] = "Member successfully deleted";
        $result['current_page'] = "non_pfc_users";
        echo json_encode($result);
    }

    public function get_user_details()
    {
        $pfc_no = $this->input->post('pfc_no');
        $data['address'] = get_user_address($pfc_no);
        $bank_detatils = $this->landmark_model->get_user_bank_details_sahyog($pfc_no);
        foreach ($bank_detatils as $bank)
        {
            if ($bank->category_id == 1)
            {
                $data['txtBankName1'] = $bank->bank;
                $data['txtBranchName1'] = $bank->branch_name;
                $data['txtAccountName1'] = $bank->account_name;
                $data['txtAccountNo1'] = $bank->account_no;
                $data['txtIfsc1'] = $bank->ifsc_code;
                $data['check1'] = SITE_URL . $bank->file_name;
            }
            if ($bank->category_id == 3)
            {
                $data['txtBankName2'] = $bank->bank;
                $data['txtBranchName2'] = $bank->branch_name;
                $data['txtAccountName2'] = $bank->account_name;
                $data['txtAccountNo2'] = $bank->account_no;
                $data['txtIfsc2'] = $bank->ifsc_code;
                $data['check2'] = SITE_URL . $bank->file_name;
            }
        }
        $result['status'] = TRUE;
        $result['message'] = "Member details";
        $result['data'] = $data;
        echo json_encode($result);
    }

    public function delete_hostel_request()
    {
        $id = $this->input->post('id');
        $params = array("is_deleted" => 1);
        $where = array("id" => $id);
        $table_name = "tbl_hostel_requests";
        $id = $this->common_model->update_records($table_name, $params, $where);
        $result['status'] = TRUE;
        $result['message'] = "Hostel Request Deleted Successfully !!";
        $result['data'] = $id;
        echo json_encode($result);
    }

    public function approve_hostel_request()
    {
        $id = $this->input->post('id');
        $params = array("status" => 1);
        $where = array("id" => $id);
        $table_name = "tbl_hostel_requests";
        $id = $this->common_model->update_records($table_name, $params, $where);
        $result['status'] = TRUE;
        $result['message'] = "Hostel Request Accepted Successfully !!";
        $result['data'] = $id;
        echo json_encode($result);
    }

    public function disapprove_hostel_request()
    {
        $id = $this->input->post('id');
        $remarks = $this->input->post('txtRemarks');
        $params = array("status" => 2, "remarks" => $remarks);
        $where = array("id" => $id);
        $table_name = "tbl_hostel_requests";
        $id = $this->common_model->update_records($table_name, $params, $where);
        $result['status'] = TRUE;
        $result['message'] = "Hostel Request Disapproved Successfully !!";
        $result['data'] = $id;
        echo json_encode($result);
    }

    public function delete_education_request()
    {
        $id = $this->input->post('id');
        $params = array("is_deleted" => 1);
        $where = array("id" => $id);
        $table_name = "tbl_education_requests";
        $id = $this->common_model->update_records($table_name, $params, $where);
        $result['status'] = TRUE;
        $result['message'] = "Education Request Deleted Successfully !!";
        $result['data'] = $id;
        echo json_encode($result);
    }

    public function approve_education_request()
    {
        $id = $this->input->post('id');
        $params = array("status" => 1);
        $where = array("id" => $id);
        $table_name = "tbl_education_requests";
        $id = $this->common_model->update_records($table_name, $params, $where);
        $result['status'] = TRUE;
        $result['message'] = "Education Request Accepted Successfully !!";
        $result['data'] = $id;
        echo json_encode($result);
    }

    public function disapprove_education_request()
    {
        $id = $this->input->post('id');
        $remarks = $this->input->post('txtRemarks');
        $params = array("status" => 2, "remarks" => $remarks);
        $where = array("id" => $id);
        $table_name = "tbl_education_requests";
        $id = $this->common_model->update_records($table_name, $params, $where);
        $result['status'] = TRUE;
        $result['message'] = "Education Request Disapproved Successfully !!";
        $result['data'] = $id;
        echo json_encode($result);
    }

    public function get_non_pfc_member()
    {
        $id = $this->input->post('id');
        $parent_id = $this->input->post('parent_id');
        $details = $this->landmark_model->get_non_pfc_member($id, $parent_id);
        $result['status'] = TRUE;
        $result['message'] = "NON PFC Member Details";
        $result['details'] = $details;
        echo json_encode($result);
    }

    public function update_non_pfc_user_details()
    {
        $non_pfc_id = $this->input->post("id");
        $parent_id = $this->input->post("parent_id");

        if ($non_pfc_id <> $parent_id)
        {
            $params = array();
            $params['name'] = $this->input->post("txtName");
            $params['mobile_no'] = $this->input->post("txtMobile");
            $params['email'] = $this->input->post("txtEmail");
            $where = array("id" => $this->input->post("id"));

            $table_name = "tbl_nopfc_sahyog_members";
            $id = $this->common_model->update_records($table_name, $params, $where);
        }
        else
        {
            $params = array();
            $params['name'] = $this->input->post("txtName");
            $params['mobile_no'] = $this->input->post("txtMobile");
            $params['email'] = $this->input->post("txtEmail");
            $where = array("id" => $parent_id);
            $table_name = "tbl_nopfc_sahyog_users";
            $id = $this->common_model->update_records($table_name, $params, $where);
        }

        $result['status'] = TRUE;
        $result['message'] = "Non PFC member details updated !!";
        $result['data'] = $id;
        echo json_encode($result);
    }

    public function non_pfc_edit($parent_id)
    {
        $data['data'] = $this->landmark_model->nonpfc_user_details($parent_id);

        $data['current_page'] = "";
        $data['module'] = 'reports/edit_nonpfc';
        $this->load->view('index', $data);
    }

    public function manage_nonpfc_head()
    {
        $id = $this->input->post("id");
        $params = array();
        $params['name'] = $this->input->post("txtName");
        $params['mobile_no'] = $this->input->post("txtMobile");
        $params['email'] = $this->input->post("txtEmail");
        $params['address'] = $this->input->post("txtAddress");
        $where = array("id" => $id);
        $table_name = "tbl_nopfc_sahyog_users";
        $id = $this->common_model->update_records($table_name, $params, $where);

        $result['status'] = TRUE;
        $result['message'] = "Non PFC Family Head details updated !!";
        $result['data'] = $id;
        echo json_encode($result);
    }

    public function tally()
    {
        $data['module'] = 'reports/tally';
        $data['current_page'] = "export_tally";
        $data['module_title'] = "Export Tally File";
        $data['page_title'] = CLIENT_NAME . " - Export Tally File";
        $this->load->view('index', $data);
    }

    public function export_tally_file()
    {
        $start_date = convert_date_ymd($this->input->get('start_date'));
        $end_date = convert_date_ymd($this->input->get('end_date'));

        $medical_xml = $this->get_medical_xml($start_date, $end_date);
        $education_xml = $this->get_education_xml($start_date, $end_date);
        $sahyog_scheme_xml = $this->get_sahyog_scheme_xml($start_date, $end_date);
        $vendor_payment_sahyog_scheme_xml = $this->get_vendor_payment_sahyog_scheme_xml($start_date, $end_date);
        
        if ($medical_xml == '' && $education_xml == '' && $sahyog_scheme_xml == '' && $vendor_payment_sahyog_scheme_xml == '')
        {
            echo '<script>alert("No data available."); window.history.back();</script>';
            return;
        }

        $vouchers_xml = 
'<ENVELOPE>
 <HEADER>
  <TALLYREQUEST>Import Data</TALLYREQUEST>
 </HEADER>
 <BODY>
  <IMPORTDATA>
   <REQUESTDESC>
    <REPORTNAME>Vouchers</REPORTNAME>
    <STATICVARIABLES>
     <SVCURRENTCOMPANY>Dhanera Sahyog Foundation</SVCURRENTCOMPANY>
    </STATICVARIABLES>
   </REQUESTDESC>
   <REQUESTDATA>';

        if ($medical_xml != '')
            $vouchers_xml .= '
    ' . $medical_xml . '';

        if ($education_xml != '')
            $vouchers_xml .= '
    ' . $education_xml;

        if ($sahyog_scheme_xml != '')
            $vouchers_xml .= '
    ' . $sahyog_scheme_xml;

        if ($vendor_payment_sahyog_scheme_xml != '')
            $vouchers_xml .= '
    ' . $vendor_payment_sahyog_scheme_xml;

        $vouchers_xml .= 
    '<TALLYMESSAGE xmlns:UDF="TallyUDF">
     <COMPANY>
      <REMOTECMPINFO.LIST MERGE="Yes">
       <NAME>9d92abd1-26e9-4491-a3cd-bce62284bc4f</NAME>
       <REMOTECMPNAME>Dhanera Sahyog Foundation</REMOTECMPNAME>
       <REMOTECMPSTATE>Maharashtra</REMOTECMPSTATE>
      </REMOTECMPINFO.LIST>
     </COMPANY>
    </TALLYMESSAGE>
    <TALLYMESSAGE xmlns:UDF="TallyUDF">
     <COMPANY>
      <REMOTECMPINFO.LIST MERGE="Yes">
       <NAME>9d92abd1-26e9-4491-a3cd-bce62284bc4f</NAME>
       <REMOTECMPNAME>Dhanera Sahyog Foundation</REMOTECMPNAME>
       <REMOTECMPSTATE>Maharashtra</REMOTECMPSTATE>
      </REMOTECMPINFO.LIST>
     </COMPANY>
    </TALLYMESSAGE>
   </REQUESTDATA>
  </IMPORTDATA>
 </BODY>
</ENVELOPE>';

        $filename = "TALLY_" . $start_date . "_" . $end_date . "_" . date('Y_m_d_H_i_s') . ".xml";

        header('Content-Type: application/xml');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        echo $vouchers_xml;
    }

    private function get_medical_xml($start_date, $end_date)
    {
        $vouchers_xml = '';
        $data = $this->listing_model->medical_payment_report_total($start_date, $end_date);

        foreach ($data as $list) 
        {
            $narration = '';
            $categories = '';

            $total_amt = 0;

            foreach ($list->payments as $payment) 
            {
                if ($categories != '')
                    $categories .= '
        ';

                $categories .= 
        '<COSTCENTREALLOCATIONS.LIST>
         <NAME>' . $payment->expense_type_name . '</NAME>
         <AMOUNT>-' . $payment->paid_amount . '</AMOUNT>
        </COSTCENTREALLOCATIONS.LIST>';

                if ($narration != '')
                    $narration .= ', ';

                $narration .= $payment->expense_type_code . '-' . $payment->count . ' - ' . $payment->paid_amount;

                $total_amt += $payment->paid_amount;
            }

            $total_amt = number_format($total_amt, 2, '.', '');

            $cdate = date('Ymd', strtotime($list->paid_date));

            $remote_key = '9d92abd1-26e9-4491-a3cd-bce62284bc4f-' . str_pad(mt_rand(1,99999999),8,'0',STR_PAD_LEFT);
            $voucher_key = '9d92abd1-26e9-4491-a3cd-bce62284bc4f-0000aed1:' . str_pad(mt_rand(1,99999999),8,'0',STR_PAD_LEFT);

            if ($vouchers_xml != '')
                $vouchers_xml .= '
    ';

        $vouchers_xml .=
    '<TALLYMESSAGE xmlns:UDF="TallyUDF">
     <VOUCHER REMOTEID="' . $remote_key . '" VCHKEY="' . $voucher_key . '" VCHTYPE="Payment" ACTION="Create" OBJVIEW="Accounting Voucher View">
      <OLDAUDITENTRYIDS.LIST TYPE="Number">
       <OLDAUDITENTRYIDS>-1</OLDAUDITENTRYIDS>
      </OLDAUDITENTRYIDS.LIST>
      <DATE>' . $cdate . '</DATE>
      <GUID>' . $remote_key . '</GUID>
      <NARRATION>' . $narration . '</NARRATION>
      <VOUCHERTYPENAME>Payment</VOUCHERTYPENAME>
      <VOUCHERNUMBER></VOUCHERNUMBER>
      <PARTYLEDGERNAME>ICICI Account No. 121705001782</PARTYLEDGERNAME>
      <CSTFORMISSUETYPE/>
      <CSTFORMRECVTYPE/>
      <FBTPAYMENTTYPE>Default</FBTPAYMENTTYPE>
      <PERSISTEDVIEW>Accounting Voucher View</PERSISTEDVIEW>
      <VCHGSTCLASS/>
      <ENTEREDBY></ENTEREDBY>
      <DIFFACTUALQTY>No</DIFFACTUALQTY>
      <ISMSTFROMSYNC>No</ISMSTFROMSYNC>
      <ASORIGINAL>No</ASORIGINAL>
      <AUDITED>No</AUDITED>
      <FORJOBCOSTING>No</FORJOBCOSTING>
      <ISOPTIONAL>No</ISOPTIONAL>
      <EFFECTIVEDATE>' . $cdate . '</EFFECTIVEDATE>
      <USEFOREXCISE>No</USEFOREXCISE>
      <ISFORJOBWORKIN>No</ISFORJOBWORKIN>
      <ALLOWCONSUMPTION>No</ALLOWCONSUMPTION>
      <USEFORINTEREST>No</USEFORINTEREST>
      <USEFORGAINLOSS>No</USEFORGAINLOSS>
      <USEFORGODOWNTRANSFER>No</USEFORGODOWNTRANSFER>
      <USEFORCOMPOUND>No</USEFORCOMPOUND>
      <USEFORSERVICETAX>No</USEFORSERVICETAX>
      <ISEXCISEVOUCHER>No</ISEXCISEVOUCHER>
      <EXCISETAXOVERRIDE>No</EXCISETAXOVERRIDE>
      <USEFORTAXUNITTRANSFER>No</USEFORTAXUNITTRANSFER>
      <EXCISEOPENING>No</EXCISEOPENING>
      <USEFORFINALPRODUCTION>No</USEFORFINALPRODUCTION>
      <ISTDSOVERRIDDEN>No</ISTDSOVERRIDDEN>
      <ISTCSOVERRIDDEN>No</ISTCSOVERRIDDEN>
      <ISTDSTCSCASHVCH>No</ISTDSTCSCASHVCH>
      <INCLUDEADVPYMTVCH>No</INCLUDEADVPYMTVCH>
      <ISSUBWORKSCONTRACT>No</ISSUBWORKSCONTRACT>
      <ISVATOVERRIDDEN>No</ISVATOVERRIDDEN>
      <IGNOREORIGVCHDATE>No</IGNOREORIGVCHDATE>
      <ISVATPAIDATCUSTOMS>No</ISVATPAIDATCUSTOMS>
      <ISDECLAREDTOCUSTOMS>No</ISDECLAREDTOCUSTOMS>
      <ISSERVICETAXOVERRIDDEN>No</ISSERVICETAXOVERRIDDEN>
      <ISISDVOUCHER>No</ISISDVOUCHER>
      <ISEXCISEOVERRIDDEN>No</ISEXCISEOVERRIDDEN>
      <ISEXCISESUPPLYVCH>No</ISEXCISESUPPLYVCH>
      <ISGSTOVERRIDDEN>No</ISGSTOVERRIDDEN>
      <GSTNOTEXPORTED>No</GSTNOTEXPORTED>
      <ISVATPRINCIPALACCOUNT>No</ISVATPRINCIPALACCOUNT>
      <ISBOENOTAPPLICABLE>No</ISBOENOTAPPLICABLE>
      <ISSHIPPINGWITHINSTATE>No</ISSHIPPINGWITHINSTATE>
      <ISOVERSEASTOURISTTRANS>No</ISOVERSEASTOURISTTRANS>
      <ISDESIGNATEDZONEPARTY>No</ISDESIGNATEDZONEPARTY>
      <ISCANCELLED>No</ISCANCELLED>
      <HASCASHFLOW>Yes</HASCASHFLOW>
      <ISPOSTDATED>No</ISPOSTDATED>
      <USETRACKINGNUMBER>No</USETRACKINGNUMBER>
      <ISINVOICE>No</ISINVOICE>
      <MFGJOURNAL>No</MFGJOURNAL>
      <HASDISCOUNTS>No</HASDISCOUNTS>
      <ASPAYSLIP>No</ASPAYSLIP>
      <ISCOSTCENTRE>No</ISCOSTCENTRE>
      <ISSTXNONREALIZEDVCH>No</ISSTXNONREALIZEDVCH>
      <ISEXCISEMANUFACTURERON>No</ISEXCISEMANUFACTURERON>
      <ISBLANKCHEQUE>No</ISBLANKCHEQUE>
      <ISVOID>No</ISVOID>
      <ISONHOLD>No</ISONHOLD>
      <ORDERLINESTATUS>No</ORDERLINESTATUS>
      <VATISAGNSTCANCSALES>No</VATISAGNSTCANCSALES>
      <VATISPURCEXEMPTED>No</VATISPURCEXEMPTED>
      <ISVATRESTAXINVOICE>No</ISVATRESTAXINVOICE>
      <VATISASSESABLECALCVCH>No</VATISASSESABLECALCVCH>
      <ISVATDUTYPAID>Yes</ISVATDUTYPAID>
      <ISDELIVERYSAMEASCONSIGNEE>No</ISDELIVERYSAMEASCONSIGNEE>
      <ISDISPATCHSAMEASCONSIGNOR>No</ISDISPATCHSAMEASCONSIGNOR>
      <ISDELETED>No</ISDELETED>
      <CHANGEVCHMODE>No</CHANGEVCHMODE>
      <ALTERID></ALTERID>
      <MASTERID></MASTERID>
      <VOUCHERKEY></VOUCHERKEY>
      <EXCLUDEDTAXATIONS.LIST>      </EXCLUDEDTAXATIONS.LIST>
      <OLDAUDITENTRIES.LIST>      </OLDAUDITENTRIES.LIST>
      <ACCOUNTAUDITENTRIES.LIST>      </ACCOUNTAUDITENTRIES.LIST>
      <AUDITENTRIES.LIST>      </AUDITENTRIES.LIST>
      <DUTYHEADDETAILS.LIST>      </DUTYHEADDETAILS.LIST>
      <SUPPLEMENTARYDUTYHEADDETAILS.LIST>      </SUPPLEMENTARYDUTYHEADDETAILS.LIST>
      <EWAYBILLDETAILS.LIST>      </EWAYBILLDETAILS.LIST>
      <INVOICEDELNOTES.LIST>      </INVOICEDELNOTES.LIST>
      <INVOICEORDERLIST.LIST>      </INVOICEORDERLIST.LIST>
      <INVOICEINDENTLIST.LIST>      </INVOICEINDENTLIST.LIST>
      <ATTENDANCEENTRIES.LIST>      </ATTENDANCEENTRIES.LIST>
      <ORIGINVOICEDETAILS.LIST>      </ORIGINVOICEDETAILS.LIST>
      <INVOICEEXPORTLIST.LIST>      </INVOICEEXPORTLIST.LIST>
      <ALLLEDGERENTRIES.LIST>
       <OLDAUDITENTRYIDS.LIST TYPE="Number">
        <OLDAUDITENTRYIDS>-1</OLDAUDITENTRYIDS>
       </OLDAUDITENTRYIDS.LIST>
       <LEDGERNAME>Medical Expenses</LEDGERNAME>
       <GSTCLASS/>
       <ISDEEMEDPOSITIVE>Yes</ISDEEMEDPOSITIVE>
       <LEDGERFROMITEM>No</LEDGERFROMITEM>
       <REMOVEZEROENTRIES>No</REMOVEZEROENTRIES>
       <ISPARTYLEDGER>No</ISPARTYLEDGER>
       <ISLASTDEEMEDPOSITIVE>Yes</ISLASTDEEMEDPOSITIVE>
       <ISCAPVATTAXALTERED>No</ISCAPVATTAXALTERED>
       <ISCAPVATNOTCLAIMED>No</ISCAPVATNOTCLAIMED>
       <AMOUNT>-' . $total_amt . '</AMOUNT>
       <VATEXPAMOUNT>-' . $total_amt . '</VATEXPAMOUNT>
       <SERVICETAXDETAILS.LIST>       </SERVICETAXDETAILS.LIST>
       <CATEGORYALLOCATIONS.LIST>
        <CATEGORY>Primary Cost Category</CATEGORY>
        <ISDEEMEDPOSITIVE>Yes</ISDEEMEDPOSITIVE>
        ' . $categories . '
       </CATEGORYALLOCATIONS.LIST>
       <BANKALLOCATIONS.LIST>       </BANKALLOCATIONS.LIST>
       <BILLALLOCATIONS.LIST>       </BILLALLOCATIONS.LIST>
       <INTERESTCOLLECTION.LIST>       </INTERESTCOLLECTION.LIST>
       <OLDAUDITENTRIES.LIST>       </OLDAUDITENTRIES.LIST>
       <ACCOUNTAUDITENTRIES.LIST>       </ACCOUNTAUDITENTRIES.LIST>
       <AUDITENTRIES.LIST>       </AUDITENTRIES.LIST>
       <INPUTCRALLOCS.LIST>       </INPUTCRALLOCS.LIST>
       <DUTYHEADDETAILS.LIST>       </DUTYHEADDETAILS.LIST>
       <EXCISEDUTYHEADDETAILS.LIST>       </EXCISEDUTYHEADDETAILS.LIST>
       <RATEDETAILS.LIST>       </RATEDETAILS.LIST>
       <SUMMARYALLOCS.LIST>       </SUMMARYALLOCS.LIST>
       <STPYMTDETAILS.LIST>       </STPYMTDETAILS.LIST>
       <EXCISEPAYMENTALLOCATIONS.LIST>       </EXCISEPAYMENTALLOCATIONS.LIST>
       <TAXBILLALLOCATIONS.LIST>       </TAXBILLALLOCATIONS.LIST>
       <TAXOBJECTALLOCATIONS.LIST>       </TAXOBJECTALLOCATIONS.LIST>
       <TDSEXPENSEALLOCATIONS.LIST>       </TDSEXPENSEALLOCATIONS.LIST>
       <VATSTATUTORYDETAILS.LIST>       </VATSTATUTORYDETAILS.LIST>
       <COSTTRACKALLOCATIONS.LIST>       </COSTTRACKALLOCATIONS.LIST>
       <REFVOUCHERDETAILS.LIST>       </REFVOUCHERDETAILS.LIST>
       <INVOICEWISEDETAILS.LIST>       </INVOICEWISEDETAILS.LIST>
       <VATITCDETAILS.LIST>       </VATITCDETAILS.LIST>
       <ADVANCETAXDETAILS.LIST>       </ADVANCETAXDETAILS.LIST>
      </ALLLEDGERENTRIES.LIST>
      <ALLLEDGERENTRIES.LIST>
       <OLDAUDITENTRYIDS.LIST TYPE="Number">
        <OLDAUDITENTRYIDS>-1</OLDAUDITENTRYIDS>
       </OLDAUDITENTRYIDS.LIST>
       <LEDGERNAME>ICICI Account No. 121705001782</LEDGERNAME>
       <GSTCLASS/>
       <ISDEEMEDPOSITIVE>No</ISDEEMEDPOSITIVE>
       <LEDGERFROMITEM>No</LEDGERFROMITEM>
       <REMOVEZEROENTRIES>No</REMOVEZEROENTRIES>
       <ISPARTYLEDGER>Yes</ISPARTYLEDGER>
       <ISLASTDEEMEDPOSITIVE>No</ISLASTDEEMEDPOSITIVE>
       <ISCAPVATTAXALTERED>No</ISCAPVATTAXALTERED>
       <ISCAPVATNOTCLAIMED>No</ISCAPVATNOTCLAIMED>
       <AMOUNT>' . $total_amt . '</AMOUNT>
       <VATEXPAMOUNT>' . $total_amt . '</VATEXPAMOUNT>
       <SERVICETAXDETAILS.LIST>       </SERVICETAXDETAILS.LIST>
       <BANKALLOCATIONS.LIST>
        <DATE>' . $cdate . '</DATE>
        <INSTRUMENTDATE>' . $cdate . '</INSTRUMENTDATE>
        <NAME>d9fb1d78-b4a5-48cc-95c9-6034e43ae682</NAME>
        <TRANSACTIONTYPE>Cheque</TRANSACTIONTYPE>
        <PAYMENTFAVOURING>Sahyog Scheme</PAYMENTFAVOURING>
        <CHEQUECROSSCOMMENT>A/c Payee</CHEQUECROSSCOMMENT>
        <UNIQUEREFERENCENUMBER>54XgFllXndXKLLku</UNIQUEREFERENCENUMBER>
        <STATUS>No</STATUS>
        <PAYMENTMODE>Transacted</PAYMENTMODE>
        <SECONDARYSTATUS/>
        <BANKPARTYNAME>Medical Expenses</BANKPARTYNAME>
        <ISCONNECTEDPAYMENT>No</ISCONNECTEDPAYMENT>
        <ISSPLIT>No</ISSPLIT>
        <ISCONTRACTUSED>No</ISCONTRACTUSED>
        <ISACCEPTEDWITHWARNING>No</ISACCEPTEDWITHWARNING>
        <ISTRANSFORCED>No</ISTRANSFORCED>
        <AMOUNT>' . $total_amt . '</AMOUNT>
        <CONTRACTDETAILS.LIST>        </CONTRACTDETAILS.LIST>
        <BANKSTATUSINFO.LIST>        </BANKSTATUSINFO.LIST>
       </BANKALLOCATIONS.LIST>
       <BILLALLOCATIONS.LIST>       </BILLALLOCATIONS.LIST>
       <INTERESTCOLLECTION.LIST>       </INTERESTCOLLECTION.LIST>
       <OLDAUDITENTRIES.LIST>       </OLDAUDITENTRIES.LIST>
       <ACCOUNTAUDITENTRIES.LIST>       </ACCOUNTAUDITENTRIES.LIST>
       <AUDITENTRIES.LIST>       </AUDITENTRIES.LIST>
       <INPUTCRALLOCS.LIST>       </INPUTCRALLOCS.LIST>
       <DUTYHEADDETAILS.LIST>       </DUTYHEADDETAILS.LIST>
       <EXCISEDUTYHEADDETAILS.LIST>       </EXCISEDUTYHEADDETAILS.LIST>
       <RATEDETAILS.LIST>       </RATEDETAILS.LIST>
       <SUMMARYALLOCS.LIST>       </SUMMARYALLOCS.LIST>
       <STPYMTDETAILS.LIST>       </STPYMTDETAILS.LIST>
       <EXCISEPAYMENTALLOCATIONS.LIST>       </EXCISEPAYMENTALLOCATIONS.LIST>
       <TAXBILLALLOCATIONS.LIST>       </TAXBILLALLOCATIONS.LIST>
       <TAXOBJECTALLOCATIONS.LIST>       </TAXOBJECTALLOCATIONS.LIST>
       <TDSEXPENSEALLOCATIONS.LIST>       </TDSEXPENSEALLOCATIONS.LIST>
       <VATSTATUTORYDETAILS.LIST>       </VATSTATUTORYDETAILS.LIST>
       <COSTTRACKALLOCATIONS.LIST>       </COSTTRACKALLOCATIONS.LIST>
       <REFVOUCHERDETAILS.LIST>       </REFVOUCHERDETAILS.LIST>
       <INVOICEWISEDETAILS.LIST>       </INVOICEWISEDETAILS.LIST>
       <VATITCDETAILS.LIST>       </VATITCDETAILS.LIST>
       <ADVANCETAXDETAILS.LIST>       </ADVANCETAXDETAILS.LIST>
      </ALLLEDGERENTRIES.LIST>
      <PAYROLLMODEOFPAYMENT.LIST>      </PAYROLLMODEOFPAYMENT.LIST>
      <ATTDRECORDS.LIST>      </ATTDRECORDS.LIST>
      <GSTEWAYCONSIGNORADDRESS.LIST>      </GSTEWAYCONSIGNORADDRESS.LIST>
      <GSTEWAYCONSIGNEEADDRESS.LIST>      </GSTEWAYCONSIGNEEADDRESS.LIST>
      <TEMPGSTRATEDETAILS.LIST>      </TEMPGSTRATEDETAILS.LIST>
     </VOUCHER>
    </TALLYMESSAGE>';
        }

        return $vouchers_xml;
    }

    private function get_education_xml($start_date, $end_date)
    {
        $vouchers_xml = '';
        $data = $this->listing_model->payment_report_total($start_date, $end_date);

        foreach ($data as $list) 
        {
            $narration = '';
            $categories = '';

            $total_amt = 0;

            foreach ($list->payments as $payment) 
            {
                if ($categories != '')
                    $categories .= '
        ';

                $categories .= 
        '<COSTCENTREALLOCATIONS.LIST>
         <NAME>' . $payment->category_name . '</NAME>
         <AMOUNT>-' . $payment->paid_amount . '</AMOUNT>
        </COSTCENTREALLOCATIONS.LIST>';

                if ($narration != '')
                    $narration .= ', ';

                $narration .= $payment->category_code . '-' . $payment->count . ' - ' . $payment->paid_amount;

                $total_amt += $payment->paid_amount;
            }

            $total_amt = number_format($total_amt, 2, '.', '');

            $cdate = date('Ymd', strtotime($list->paid_date));

            $remote_key = '9d92abd1-26e9-4491-a3cd-bce62284bc4f-' . str_pad(mt_rand(1,99999999),8,'0',STR_PAD_LEFT);
            $voucher_key = '9d92abd1-26e9-4491-a3cd-bce62284bc4f-0000aed1:' . str_pad(mt_rand(1,99999999),8,'0',STR_PAD_LEFT);

            if ($vouchers_xml != '')
                $vouchers_xml .= '
    ';

        $vouchers_xml .=
    '<TALLYMESSAGE xmlns:UDF="TallyUDF">
     <VOUCHER REMOTEID="' . $remote_key . '" VCHKEY="' . $voucher_key . '" VCHTYPE="Payment" ACTION="Create" OBJVIEW="Accounting Voucher View">
      <OLDAUDITENTRYIDS.LIST TYPE="Number">
       <OLDAUDITENTRYIDS>-1</OLDAUDITENTRYIDS>
      </OLDAUDITENTRYIDS.LIST>
      <DATE>' . $cdate . '</DATE>
      <GUID>' . $remote_key . '</GUID>
      <NARRATION>' . $narration . '</NARRATION>
      <VOUCHERTYPENAME>Payment</VOUCHERTYPENAME>
      <VOUCHERNUMBER></VOUCHERNUMBER>
      <PARTYLEDGERNAME>ICICI Account No. 121705001781</PARTYLEDGERNAME>
      <CSTFORMISSUETYPE/>
      <CSTFORMRECVTYPE/>
      <FBTPAYMENTTYPE>Default</FBTPAYMENTTYPE>
      <PERSISTEDVIEW>Accounting Voucher View</PERSISTEDVIEW>
      <VCHGSTCLASS/>
      <ENTEREDBY></ENTEREDBY>
      <DIFFACTUALQTY>No</DIFFACTUALQTY>
      <ISMSTFROMSYNC>No</ISMSTFROMSYNC>
      <ASORIGINAL>No</ASORIGINAL>
      <AUDITED>No</AUDITED>
      <FORJOBCOSTING>No</FORJOBCOSTING>
      <ISOPTIONAL>No</ISOPTIONAL>
      <EFFECTIVEDATE>' . $cdate . '</EFFECTIVEDATE>
      <USEFOREXCISE>No</USEFOREXCISE>
      <ISFORJOBWORKIN>No</ISFORJOBWORKIN>
      <ALLOWCONSUMPTION>No</ALLOWCONSUMPTION>
      <USEFORINTEREST>No</USEFORINTEREST>
      <USEFORGAINLOSS>No</USEFORGAINLOSS>
      <USEFORGODOWNTRANSFER>No</USEFORGODOWNTRANSFER>
      <USEFORCOMPOUND>No</USEFORCOMPOUND>
      <USEFORSERVICETAX>No</USEFORSERVICETAX>
      <ISEXCISEVOUCHER>No</ISEXCISEVOUCHER>
      <EXCISETAXOVERRIDE>No</EXCISETAXOVERRIDE>
      <USEFORTAXUNITTRANSFER>No</USEFORTAXUNITTRANSFER>
      <EXCISEOPENING>No</EXCISEOPENING>
      <USEFORFINALPRODUCTION>No</USEFORFINALPRODUCTION>
      <ISTDSOVERRIDDEN>No</ISTDSOVERRIDDEN>
      <ISTCSOVERRIDDEN>No</ISTCSOVERRIDDEN>
      <ISTDSTCSCASHVCH>No</ISTDSTCSCASHVCH>
      <INCLUDEADVPYMTVCH>No</INCLUDEADVPYMTVCH>
      <ISSUBWORKSCONTRACT>No</ISSUBWORKSCONTRACT>
      <ISVATOVERRIDDEN>No</ISVATOVERRIDDEN>
      <IGNOREORIGVCHDATE>No</IGNOREORIGVCHDATE>
      <ISVATPAIDATCUSTOMS>No</ISVATPAIDATCUSTOMS>
      <ISDECLAREDTOCUSTOMS>No</ISDECLAREDTOCUSTOMS>
      <ISSERVICETAXOVERRIDDEN>No</ISSERVICETAXOVERRIDDEN>
      <ISISDVOUCHER>No</ISISDVOUCHER>
      <ISEXCISEOVERRIDDEN>No</ISEXCISEOVERRIDDEN>
      <ISEXCISESUPPLYVCH>No</ISEXCISESUPPLYVCH>
      <ISGSTOVERRIDDEN>No</ISGSTOVERRIDDEN>
      <GSTNOTEXPORTED>No</GSTNOTEXPORTED>
      <ISVATPRINCIPALACCOUNT>No</ISVATPRINCIPALACCOUNT>
      <ISBOENOTAPPLICABLE>No</ISBOENOTAPPLICABLE>
      <ISSHIPPINGWITHINSTATE>No</ISSHIPPINGWITHINSTATE>
      <ISOVERSEASTOURISTTRANS>No</ISOVERSEASTOURISTTRANS>
      <ISDESIGNATEDZONEPARTY>No</ISDESIGNATEDZONEPARTY>
      <ISCANCELLED>No</ISCANCELLED>
      <HASCASHFLOW>Yes</HASCASHFLOW>
      <ISPOSTDATED>No</ISPOSTDATED>
      <USETRACKINGNUMBER>No</USETRACKINGNUMBER>
      <ISINVOICE>No</ISINVOICE>
      <MFGJOURNAL>No</MFGJOURNAL>
      <HASDISCOUNTS>No</HASDISCOUNTS>
      <ASPAYSLIP>No</ASPAYSLIP>
      <ISCOSTCENTRE>No</ISCOSTCENTRE>
      <ISSTXNONREALIZEDVCH>No</ISSTXNONREALIZEDVCH>
      <ISEXCISEMANUFACTURERON>No</ISEXCISEMANUFACTURERON>
      <ISBLANKCHEQUE>No</ISBLANKCHEQUE>
      <ISVOID>No</ISVOID>
      <ISONHOLD>No</ISONHOLD>
      <ORDERLINESTATUS>No</ORDERLINESTATUS>
      <VATISAGNSTCANCSALES>No</VATISAGNSTCANCSALES>
      <VATISPURCEXEMPTED>No</VATISPURCEXEMPTED>
      <ISVATRESTAXINVOICE>No</ISVATRESTAXINVOICE>
      <VATISASSESABLECALCVCH>No</VATISASSESABLECALCVCH>
      <ISVATDUTYPAID>Yes</ISVATDUTYPAID>
      <ISDELIVERYSAMEASCONSIGNEE>No</ISDELIVERYSAMEASCONSIGNEE>
      <ISDISPATCHSAMEASCONSIGNOR>No</ISDISPATCHSAMEASCONSIGNOR>
      <ISDELETED>No</ISDELETED>
      <CHANGEVCHMODE>No</CHANGEVCHMODE>
      <ALTERID></ALTERID>
      <MASTERID></MASTERID>
      <VOUCHERKEY></VOUCHERKEY>
      <EXCLUDEDTAXATIONS.LIST>      </EXCLUDEDTAXATIONS.LIST>
      <OLDAUDITENTRIES.LIST>      </OLDAUDITENTRIES.LIST>
      <ACCOUNTAUDITENTRIES.LIST>      </ACCOUNTAUDITENTRIES.LIST>
      <AUDITENTRIES.LIST>      </AUDITENTRIES.LIST>
      <DUTYHEADDETAILS.LIST>      </DUTYHEADDETAILS.LIST>
      <SUPPLEMENTARYDUTYHEADDETAILS.LIST>      </SUPPLEMENTARYDUTYHEADDETAILS.LIST>
      <EWAYBILLDETAILS.LIST>      </EWAYBILLDETAILS.LIST>
      <INVOICEDELNOTES.LIST>      </INVOICEDELNOTES.LIST>
      <INVOICEORDERLIST.LIST>      </INVOICEORDERLIST.LIST>
      <INVOICEINDENTLIST.LIST>      </INVOICEINDENTLIST.LIST>
      <ATTENDANCEENTRIES.LIST>      </ATTENDANCEENTRIES.LIST>
      <ORIGINVOICEDETAILS.LIST>      </ORIGINVOICEDETAILS.LIST>
      <INVOICEEXPORTLIST.LIST>      </INVOICEEXPORTLIST.LIST>
      <ALLLEDGERENTRIES.LIST>
       <OLDAUDITENTRYIDS.LIST TYPE="Number">
        <OLDAUDITENTRYIDS>-1</OLDAUDITENTRYIDS>
       </OLDAUDITENTRYIDS.LIST>
       <LEDGERNAME>Education Scheme</LEDGERNAME>
       <GSTCLASS/>
       <ISDEEMEDPOSITIVE>Yes</ISDEEMEDPOSITIVE>
       <LEDGERFROMITEM>No</LEDGERFROMITEM>
       <REMOVEZEROENTRIES>No</REMOVEZEROENTRIES>
       <ISPARTYLEDGER>No</ISPARTYLEDGER>
       <ISLASTDEEMEDPOSITIVE>Yes</ISLASTDEEMEDPOSITIVE>
       <ISCAPVATTAXALTERED>No</ISCAPVATTAXALTERED>
       <ISCAPVATNOTCLAIMED>No</ISCAPVATNOTCLAIMED>
       <AMOUNT>-' . $total_amt . '</AMOUNT>
       <VATEXPAMOUNT>-' . $total_amt . '</VATEXPAMOUNT>
       <SERVICETAXDETAILS.LIST>       </SERVICETAXDETAILS.LIST>
       <CATEGORYALLOCATIONS.LIST>
        <CATEGORY>Primary Cost Category</CATEGORY>
        <ISDEEMEDPOSITIVE>Yes</ISDEEMEDPOSITIVE>
        ' . $categories . '
       </CATEGORYALLOCATIONS.LIST>
       <BANKALLOCATIONS.LIST>       </BANKALLOCATIONS.LIST>
       <BILLALLOCATIONS.LIST>       </BILLALLOCATIONS.LIST>
       <INTERESTCOLLECTION.LIST>       </INTERESTCOLLECTION.LIST>
       <OLDAUDITENTRIES.LIST>       </OLDAUDITENTRIES.LIST>
       <ACCOUNTAUDITENTRIES.LIST>       </ACCOUNTAUDITENTRIES.LIST>
       <AUDITENTRIES.LIST>       </AUDITENTRIES.LIST>
       <INPUTCRALLOCS.LIST>       </INPUTCRALLOCS.LIST>
       <DUTYHEADDETAILS.LIST>       </DUTYHEADDETAILS.LIST>
       <EXCISEDUTYHEADDETAILS.LIST>       </EXCISEDUTYHEADDETAILS.LIST>
       <RATEDETAILS.LIST>       </RATEDETAILS.LIST>
       <SUMMARYALLOCS.LIST>       </SUMMARYALLOCS.LIST>
       <STPYMTDETAILS.LIST>       </STPYMTDETAILS.LIST>
       <EXCISEPAYMENTALLOCATIONS.LIST>       </EXCISEPAYMENTALLOCATIONS.LIST>
       <TAXBILLALLOCATIONS.LIST>       </TAXBILLALLOCATIONS.LIST>
       <TAXOBJECTALLOCATIONS.LIST>       </TAXOBJECTALLOCATIONS.LIST>
       <TDSEXPENSEALLOCATIONS.LIST>       </TDSEXPENSEALLOCATIONS.LIST>
       <VATSTATUTORYDETAILS.LIST>       </VATSTATUTORYDETAILS.LIST>
       <COSTTRACKALLOCATIONS.LIST>       </COSTTRACKALLOCATIONS.LIST>
       <REFVOUCHERDETAILS.LIST>       </REFVOUCHERDETAILS.LIST>
       <INVOICEWISEDETAILS.LIST>       </INVOICEWISEDETAILS.LIST>
       <VATITCDETAILS.LIST>       </VATITCDETAILS.LIST>
       <ADVANCETAXDETAILS.LIST>       </ADVANCETAXDETAILS.LIST>
      </ALLLEDGERENTRIES.LIST>
      <ALLLEDGERENTRIES.LIST>
       <OLDAUDITENTRYIDS.LIST TYPE="Number">
        <OLDAUDITENTRYIDS>-1</OLDAUDITENTRYIDS>
       </OLDAUDITENTRYIDS.LIST>
       <LEDGERNAME>ICICI Account No. 121705001781</LEDGERNAME>
       <GSTCLASS/>
       <ISDEEMEDPOSITIVE>No</ISDEEMEDPOSITIVE>
       <LEDGERFROMITEM>No</LEDGERFROMITEM>
       <REMOVEZEROENTRIES>No</REMOVEZEROENTRIES>
       <ISPARTYLEDGER>Yes</ISPARTYLEDGER>
       <ISLASTDEEMEDPOSITIVE>No</ISLASTDEEMEDPOSITIVE>
       <ISCAPVATTAXALTERED>No</ISCAPVATTAXALTERED>
       <ISCAPVATNOTCLAIMED>No</ISCAPVATNOTCLAIMED>
       <AMOUNT>' . $total_amt . '</AMOUNT>
       <VATEXPAMOUNT>' . $total_amt . '</VATEXPAMOUNT>
       <SERVICETAXDETAILS.LIST>       </SERVICETAXDETAILS.LIST>
       <BANKALLOCATIONS.LIST>
        <DATE>' . $cdate . '</DATE>
        <INSTRUMENTDATE>' . $cdate . '</INSTRUMENTDATE>
        <NAME>ba5604a4-965b-499c-8121-95ef7f4deb0d</NAME>
        <TRANSACTIONTYPE>Cheque</TRANSACTIONTYPE>
        <PAYMENTFAVOURING>Sahyog Scheme</PAYMENTFAVOURING>
        <CHEQUECROSSCOMMENT>A/c Payee</CHEQUECROSSCOMMENT>
        <UNIQUEREFERENCENUMBER>54Xj8doVndXKLLku</UNIQUEREFERENCENUMBER>
        <STATUS>No</STATUS>
        <PAYMENTMODE>Transacted</PAYMENTMODE>
        <SECONDARYSTATUS/>
        <BANKPARTYNAME>Education Scheme</BANKPARTYNAME>
        <ISCONNECTEDPAYMENT>No</ISCONNECTEDPAYMENT>
        <ISSPLIT>No</ISSPLIT>
        <ISCONTRACTUSED>No</ISCONTRACTUSED>
        <ISACCEPTEDWITHWARNING>No</ISACCEPTEDWITHWARNING>
        <ISTRANSFORCED>No</ISTRANSFORCED>
        <AMOUNT>' . $total_amt . '</AMOUNT>
        <CONTRACTDETAILS.LIST>        </CONTRACTDETAILS.LIST>
        <BANKSTATUSINFO.LIST>        </BANKSTATUSINFO.LIST>
       </BANKALLOCATIONS.LIST>
       <BILLALLOCATIONS.LIST>       </BILLALLOCATIONS.LIST>
       <INTERESTCOLLECTION.LIST>       </INTERESTCOLLECTION.LIST>
       <OLDAUDITENTRIES.LIST>       </OLDAUDITENTRIES.LIST>
       <ACCOUNTAUDITENTRIES.LIST>       </ACCOUNTAUDITENTRIES.LIST>
       <AUDITENTRIES.LIST>       </AUDITENTRIES.LIST>
       <INPUTCRALLOCS.LIST>       </INPUTCRALLOCS.LIST>
       <DUTYHEADDETAILS.LIST>       </DUTYHEADDETAILS.LIST>
       <EXCISEDUTYHEADDETAILS.LIST>       </EXCISEDUTYHEADDETAILS.LIST>
       <RATEDETAILS.LIST>       </RATEDETAILS.LIST>
       <SUMMARYALLOCS.LIST>       </SUMMARYALLOCS.LIST>
       <STPYMTDETAILS.LIST>       </STPYMTDETAILS.LIST>
       <EXCISEPAYMENTALLOCATIONS.LIST>       </EXCISEPAYMENTALLOCATIONS.LIST>
       <TAXBILLALLOCATIONS.LIST>       </TAXBILLALLOCATIONS.LIST>
       <TAXOBJECTALLOCATIONS.LIST>       </TAXOBJECTALLOCATIONS.LIST>
       <TDSEXPENSEALLOCATIONS.LIST>       </TDSEXPENSEALLOCATIONS.LIST>
       <VATSTATUTORYDETAILS.LIST>       </VATSTATUTORYDETAILS.LIST>
       <COSTTRACKALLOCATIONS.LIST>       </COSTTRACKALLOCATIONS.LIST>
       <REFVOUCHERDETAILS.LIST>       </REFVOUCHERDETAILS.LIST>
       <INVOICEWISEDETAILS.LIST>       </INVOICEWISEDETAILS.LIST>
       <VATITCDETAILS.LIST>       </VATITCDETAILS.LIST>
       <ADVANCETAXDETAILS.LIST>       </ADVANCETAXDETAILS.LIST>
      </ALLLEDGERENTRIES.LIST>
      <PAYROLLMODEOFPAYMENT.LIST>      </PAYROLLMODEOFPAYMENT.LIST>
      <ATTDRECORDS.LIST>      </ATTDRECORDS.LIST>
      <GSTEWAYCONSIGNORADDRESS.LIST>      </GSTEWAYCONSIGNORADDRESS.LIST>
      <GSTEWAYCONSIGNEEADDRESS.LIST>      </GSTEWAYCONSIGNEEADDRESS.LIST>
      <TEMPGSTRATEDETAILS.LIST>      </TEMPGSTRATEDETAILS.LIST>
     </VOUCHER>
    </TALLYMESSAGE>';
        }

        return $vouchers_xml;
    }

    private function get_sahyog_scheme_xml($start_date, $end_date)
    {
        $vouchers_xml = '';
        $data = $this->landmark_model->get_sahyog_scheme_total($start_date, $end_date);
        if (empty($data))
            return $vouchers_xml;

        foreach ($data as $list) 
        {
            $narration = '';
            $categories = '';

            $total_amt = 0;

            $categories .= 
            '<COSTCENTREALLOCATIONS.LIST>
             <NAME>' . 'Vadil Sanman' . '</NAME>
             <AMOUNT>-' . number_format($list->total_vs_amount, 2, '.', '') . '</AMOUNT>
            </COSTCENTREALLOCATIONS.LIST>
            <COSTCENTREALLOCATIONS.LIST>
             <NAME>' . 'Vatsalya Purti' . '</NAME>
             <AMOUNT>-' . number_format($list->total_vp_amount, 2, '.', '') . '</AMOUNT>
            </COSTCENTREALLOCATIONS.LIST>
            <COSTCENTREALLOCATIONS.LIST>
             <NAME>' . 'Tri-Masik Bhakti' . '</NAME>
             <AMOUNT>-' . number_format($list->total_tb_amount, 2, '.', '') . '</AMOUNT>
            </COSTCENTREALLOCATIONS.LIST>';

            $narration .= get_month_name($list->month) . ' ' . $list->year;
            $narration .= ' - ';
            $narration .= 'VS' . ' ' . $list->total_vs_amount . ', ';
            $narration .= 'VP' . ' ' . $list->total_vp_amount . ', ';
            $narration .= 'TMB' . ' ' . $list->total_tb_amount;

            $total_amt += $list->total_vs_amount;
            $total_amt += $list->total_vp_amount;
            $total_amt += $list->total_tb_amount;

            $total_amt = number_format($total_amt, 2, '.', '');

            $cdate = date('Ymd', strtotime($list->paid_date));

            $remote_key = '9d92abd1-26e9-4491-a3cd-bce62284bc4f-' . str_pad(mt_rand(1,99999999),8,'0',STR_PAD_LEFT);
            $voucher_key = '9d92abd1-26e9-4491-a3cd-bce62284bc4f-0000af2d:' . str_pad(mt_rand(1,99999999),8,'0',STR_PAD_LEFT);

            if ($vouchers_xml != '')
                $vouchers_xml .= '
    ';

        $vouchers_xml .=
    '<TALLYMESSAGE xmlns:UDF="TallyUDF">
     <VOUCHER REMOTEID="' . $remote_key . '" VCHKEY="' . $voucher_key . '" VCHTYPE="Payment" ACTION="Create" OBJVIEW="Accounting Voucher View">
      <OLDAUDITENTRYIDS.LIST TYPE="Number">
       <OLDAUDITENTRYIDS>-1</OLDAUDITENTRYIDS>
      </OLDAUDITENTRYIDS.LIST>
      <DATE>' . $cdate . '</DATE>
      <GUID>' . $remote_key . '</GUID>
      <NARRATION>' . $narration . '</NARRATION>
      <VOUCHERTYPENAME>Payment</VOUCHERTYPENAME>
      <VOUCHERNUMBER></VOUCHERNUMBER>
      <PARTYLEDGERNAME>ICICI Account No. 121705001776</PARTYLEDGERNAME>
      <CSTFORMISSUETYPE/>
      <CSTFORMRECVTYPE/>
      <FBTPAYMENTTYPE>Default</FBTPAYMENTTYPE>
      <PERSISTEDVIEW>Accounting Voucher View</PERSISTEDVIEW>
      <VCHGSTCLASS/>
      <ENTEREDBY>hitesh</ENTEREDBY>
      <DIFFACTUALQTY>No</DIFFACTUALQTY>
      <ISMSTFROMSYNC>No</ISMSTFROMSYNC>
      <ASORIGINAL>No</ASORIGINAL>
      <AUDITED>No</AUDITED>
      <FORJOBCOSTING>No</FORJOBCOSTING>
      <ISOPTIONAL>No</ISOPTIONAL>
      <EFFECTIVEDATE>' . $cdate . '</EFFECTIVEDATE>
      <USEFOREXCISE>No</USEFOREXCISE>
      <ISFORJOBWORKIN>No</ISFORJOBWORKIN>
      <ALLOWCONSUMPTION>No</ALLOWCONSUMPTION>
      <USEFORINTEREST>No</USEFORINTEREST>
      <USEFORGAINLOSS>No</USEFORGAINLOSS>
      <USEFORGODOWNTRANSFER>No</USEFORGODOWNTRANSFER>
      <USEFORCOMPOUND>No</USEFORCOMPOUND>
      <USEFORSERVICETAX>No</USEFORSERVICETAX>
      <ISEXCISEVOUCHER>No</ISEXCISEVOUCHER>
      <EXCISETAXOVERRIDE>No</EXCISETAXOVERRIDE>
      <USEFORTAXUNITTRANSFER>No</USEFORTAXUNITTRANSFER>
      <EXCISEOPENING>No</EXCISEOPENING>
      <USEFORFINALPRODUCTION>No</USEFORFINALPRODUCTION>
      <ISTDSOVERRIDDEN>No</ISTDSOVERRIDDEN>
      <ISTCSOVERRIDDEN>No</ISTCSOVERRIDDEN>
      <ISTDSTCSCASHVCH>No</ISTDSTCSCASHVCH>
      <INCLUDEADVPYMTVCH>No</INCLUDEADVPYMTVCH>
      <ISSUBWORKSCONTRACT>No</ISSUBWORKSCONTRACT>
      <ISVATOVERRIDDEN>No</ISVATOVERRIDDEN>
      <IGNOREORIGVCHDATE>No</IGNOREORIGVCHDATE>
      <ISVATPAIDATCUSTOMS>No</ISVATPAIDATCUSTOMS>
      <ISDECLAREDTOCUSTOMS>No</ISDECLAREDTOCUSTOMS>
      <ISSERVICETAXOVERRIDDEN>No</ISSERVICETAXOVERRIDDEN>
      <ISISDVOUCHER>No</ISISDVOUCHER>
      <ISEXCISEOVERRIDDEN>No</ISEXCISEOVERRIDDEN>
      <ISEXCISESUPPLYVCH>No</ISEXCISESUPPLYVCH>
      <ISGSTOVERRIDDEN>No</ISGSTOVERRIDDEN>
      <GSTNOTEXPORTED>No</GSTNOTEXPORTED>
      <ISVATPRINCIPALACCOUNT>No</ISVATPRINCIPALACCOUNT>
      <ISBOENOTAPPLICABLE>No</ISBOENOTAPPLICABLE>
      <ISSHIPPINGWITHINSTATE>No</ISSHIPPINGWITHINSTATE>
      <ISOVERSEASTOURISTTRANS>No</ISOVERSEASTOURISTTRANS>
      <ISDESIGNATEDZONEPARTY>No</ISDESIGNATEDZONEPARTY>
      <ISCANCELLED>No</ISCANCELLED>
      <HASCASHFLOW>Yes</HASCASHFLOW>
      <ISPOSTDATED>No</ISPOSTDATED>
      <USETRACKINGNUMBER>No</USETRACKINGNUMBER>
      <ISINVOICE>No</ISINVOICE>
      <MFGJOURNAL>No</MFGJOURNAL>
      <HASDISCOUNTS>No</HASDISCOUNTS>
      <ASPAYSLIP>No</ASPAYSLIP>
      <ISCOSTCENTRE>No</ISCOSTCENTRE>
      <ISSTXNONREALIZEDVCH>No</ISSTXNONREALIZEDVCH>
      <ISEXCISEMANUFACTURERON>No</ISEXCISEMANUFACTURERON>
      <ISBLANKCHEQUE>No</ISBLANKCHEQUE>
      <ISVOID>No</ISVOID>
      <ISONHOLD>No</ISONHOLD>
      <ORDERLINESTATUS>No</ORDERLINESTATUS>
      <VATISAGNSTCANCSALES>No</VATISAGNSTCANCSALES>
      <VATISPURCEXEMPTED>No</VATISPURCEXEMPTED>
      <ISVATRESTAXINVOICE>No</ISVATRESTAXINVOICE>
      <VATISASSESABLECALCVCH>No</VATISASSESABLECALCVCH>
      <ISVATDUTYPAID>Yes</ISVATDUTYPAID>
      <ISDELIVERYSAMEASCONSIGNEE>No</ISDELIVERYSAMEASCONSIGNEE>
      <ISDISPATCHSAMEASCONSIGNOR>No</ISDISPATCHSAMEASCONSIGNOR>
      <ISDELETED>No</ISDELETED>
      <CHANGEVCHMODE>No</CHANGEVCHMODE>
      <ALTERID></ALTERID>
      <MASTERID></MASTERID>
      <VOUCHERKEY></VOUCHERKEY>
      <EXCLUDEDTAXATIONS.LIST>      </EXCLUDEDTAXATIONS.LIST>
      <OLDAUDITENTRIES.LIST>      </OLDAUDITENTRIES.LIST>
      <ACCOUNTAUDITENTRIES.LIST>      </ACCOUNTAUDITENTRIES.LIST>
      <AUDITENTRIES.LIST>      </AUDITENTRIES.LIST>
      <DUTYHEADDETAILS.LIST>      </DUTYHEADDETAILS.LIST>
      <SUPPLEMENTARYDUTYHEADDETAILS.LIST>      </SUPPLEMENTARYDUTYHEADDETAILS.LIST>
      <EWAYBILLDETAILS.LIST>      </EWAYBILLDETAILS.LIST>
      <INVOICEDELNOTES.LIST>      </INVOICEDELNOTES.LIST>
      <INVOICEORDERLIST.LIST>      </INVOICEORDERLIST.LIST>
      <INVOICEINDENTLIST.LIST>      </INVOICEINDENTLIST.LIST>
      <ATTENDANCEENTRIES.LIST>      </ATTENDANCEENTRIES.LIST>
      <ORIGINVOICEDETAILS.LIST>      </ORIGINVOICEDETAILS.LIST>
      <INVOICEEXPORTLIST.LIST>      </INVOICEEXPORTLIST.LIST>
      <ALLLEDGERENTRIES.LIST>
       <OLDAUDITENTRYIDS.LIST TYPE="Number">
        <OLDAUDITENTRYIDS>-1</OLDAUDITENTRYIDS>
       </OLDAUDITENTRYIDS.LIST>
       <LEDGERNAME>Sahyog Scheme</LEDGERNAME>
       <GSTCLASS/>
       <ISDEEMEDPOSITIVE>Yes</ISDEEMEDPOSITIVE>
       <LEDGERFROMITEM>No</LEDGERFROMITEM>
       <REMOVEZEROENTRIES>No</REMOVEZEROENTRIES>
       <ISPARTYLEDGER>No</ISPARTYLEDGER>
       <ISLASTDEEMEDPOSITIVE>Yes</ISLASTDEEMEDPOSITIVE>
       <ISCAPVATTAXALTERED>No</ISCAPVATTAXALTERED>
       <ISCAPVATNOTCLAIMED>No</ISCAPVATNOTCLAIMED>
       <AMOUNT>-' . $total_amt . '</AMOUNT>
       <VATEXPAMOUNT>-' . $total_amt . '</VATEXPAMOUNT>
       <SERVICETAXDETAILS.LIST>       </SERVICETAXDETAILS.LIST>
       <CATEGORYALLOCATIONS.LIST>
        <CATEGORY>Primary Cost Category</CATEGORY>
        <ISDEEMEDPOSITIVE>Yes</ISDEEMEDPOSITIVE>
        ' . $categories . '
       </CATEGORYALLOCATIONS.LIST>
       <BANKALLOCATIONS.LIST>       </BANKALLOCATIONS.LIST>
       <BILLALLOCATIONS.LIST>       </BILLALLOCATIONS.LIST>
       <INTERESTCOLLECTION.LIST>       </INTERESTCOLLECTION.LIST>
       <OLDAUDITENTRIES.LIST>       </OLDAUDITENTRIES.LIST>
       <ACCOUNTAUDITENTRIES.LIST>       </ACCOUNTAUDITENTRIES.LIST>
       <AUDITENTRIES.LIST>       </AUDITENTRIES.LIST>
       <INPUTCRALLOCS.LIST>       </INPUTCRALLOCS.LIST>
       <DUTYHEADDETAILS.LIST>       </DUTYHEADDETAILS.LIST>
       <EXCISEDUTYHEADDETAILS.LIST>       </EXCISEDUTYHEADDETAILS.LIST>
       <RATEDETAILS.LIST>       </RATEDETAILS.LIST>
       <SUMMARYALLOCS.LIST>       </SUMMARYALLOCS.LIST>
       <STPYMTDETAILS.LIST>       </STPYMTDETAILS.LIST>
       <EXCISEPAYMENTALLOCATIONS.LIST>       </EXCISEPAYMENTALLOCATIONS.LIST>
       <TAXBILLALLOCATIONS.LIST>       </TAXBILLALLOCATIONS.LIST>
       <TAXOBJECTALLOCATIONS.LIST>       </TAXOBJECTALLOCATIONS.LIST>
       <TDSEXPENSEALLOCATIONS.LIST>       </TDSEXPENSEALLOCATIONS.LIST>
       <VATSTATUTORYDETAILS.LIST>       </VATSTATUTORYDETAILS.LIST>
       <COSTTRACKALLOCATIONS.LIST>       </COSTTRACKALLOCATIONS.LIST>
       <REFVOUCHERDETAILS.LIST>       </REFVOUCHERDETAILS.LIST>
       <INVOICEWISEDETAILS.LIST>       </INVOICEWISEDETAILS.LIST>
       <VATITCDETAILS.LIST>       </VATITCDETAILS.LIST>
       <ADVANCETAXDETAILS.LIST>       </ADVANCETAXDETAILS.LIST>
      </ALLLEDGERENTRIES.LIST>
      <ALLLEDGERENTRIES.LIST>
       <OLDAUDITENTRYIDS.LIST TYPE="Number">
        <OLDAUDITENTRYIDS>-1</OLDAUDITENTRYIDS>
       </OLDAUDITENTRYIDS.LIST>
       <LEDGERNAME>ICICI Account No. 121705001776</LEDGERNAME>
       <GSTCLASS/>
       <ISDEEMEDPOSITIVE>No</ISDEEMEDPOSITIVE>
       <LEDGERFROMITEM>No</LEDGERFROMITEM>
       <REMOVEZEROENTRIES>No</REMOVEZEROENTRIES>
       <ISPARTYLEDGER>Yes</ISPARTYLEDGER>
       <ISLASTDEEMEDPOSITIVE>No</ISLASTDEEMEDPOSITIVE>
       <ISCAPVATTAXALTERED>No</ISCAPVATTAXALTERED>
       <ISCAPVATNOTCLAIMED>No</ISCAPVATNOTCLAIMED>
       <AMOUNT>' . $total_amt . '</AMOUNT>
       <VATEXPAMOUNT>' . $total_amt . '</VATEXPAMOUNT>
       <SERVICETAXDETAILS.LIST>       </SERVICETAXDETAILS.LIST>
       <BANKALLOCATIONS.LIST>
        <DATE>' . $cdate . '</DATE>
        <INSTRUMENTDATE>' . $cdate . '</INSTRUMENTDATE>
        <NAME>7e40b295-a460-4449-b3bd-9790ce98f4de</NAME>
        <TRANSACTIONTYPE>Cheque</TRANSACTIONTYPE>
        <PAYMENTFAVOURING>Sahyog Scheme</PAYMENTFAVOURING>
        <CHEQUECROSSCOMMENT>A/c Payee</CHEQUECROSSCOMMENT>
        <UNIQUEREFERENCENUMBER>54Xkh21vndXKLLku</UNIQUEREFERENCENUMBER>
        <STATUS>No</STATUS>
        <PAYMENTMODE>Transacted</PAYMENTMODE>
        <SECONDARYSTATUS/>
        <BANKPARTYNAME>Sahyog Scheme</BANKPARTYNAME>
        <ISCONNECTEDPAYMENT>No</ISCONNECTEDPAYMENT>
        <ISSPLIT>No</ISSPLIT>
        <ISCONTRACTUSED>No</ISCONTRACTUSED>
        <ISACCEPTEDWITHWARNING>No</ISACCEPTEDWITHWARNING>
        <ISTRANSFORCED>No</ISTRANSFORCED>
        <AMOUNT>' . $total_amt . '</AMOUNT>
        <CONTRACTDETAILS.LIST>        </CONTRACTDETAILS.LIST>
        <BANKSTATUSINFO.LIST>        </BANKSTATUSINFO.LIST>
       </BANKALLOCATIONS.LIST>
       <BILLALLOCATIONS.LIST>       </BILLALLOCATIONS.LIST>
       <INTERESTCOLLECTION.LIST>       </INTERESTCOLLECTION.LIST>
       <OLDAUDITENTRIES.LIST>       </OLDAUDITENTRIES.LIST>
       <ACCOUNTAUDITENTRIES.LIST>       </ACCOUNTAUDITENTRIES.LIST>
       <AUDITENTRIES.LIST>       </AUDITENTRIES.LIST>
       <INPUTCRALLOCS.LIST>       </INPUTCRALLOCS.LIST>
       <DUTYHEADDETAILS.LIST>       </DUTYHEADDETAILS.LIST>
       <EXCISEDUTYHEADDETAILS.LIST>       </EXCISEDUTYHEADDETAILS.LIST>
       <RATEDETAILS.LIST>       </RATEDETAILS.LIST>
       <SUMMARYALLOCS.LIST>       </SUMMARYALLOCS.LIST>
       <STPYMTDETAILS.LIST>       </STPYMTDETAILS.LIST>
       <EXCISEPAYMENTALLOCATIONS.LIST>       </EXCISEPAYMENTALLOCATIONS.LIST>
       <TAXBILLALLOCATIONS.LIST>       </TAXBILLALLOCATIONS.LIST>
       <TAXOBJECTALLOCATIONS.LIST>       </TAXOBJECTALLOCATIONS.LIST>
       <TDSEXPENSEALLOCATIONS.LIST>       </TDSEXPENSEALLOCATIONS.LIST>
       <VATSTATUTORYDETAILS.LIST>       </VATSTATUTORYDETAILS.LIST>
       <COSTTRACKALLOCATIONS.LIST>       </COSTTRACKALLOCATIONS.LIST>
       <REFVOUCHERDETAILS.LIST>       </REFVOUCHERDETAILS.LIST>
       <INVOICEWISEDETAILS.LIST>       </INVOICEWISEDETAILS.LIST>
       <VATITCDETAILS.LIST>       </VATITCDETAILS.LIST>
       <ADVANCETAXDETAILS.LIST>       </ADVANCETAXDETAILS.LIST>
      </ALLLEDGERENTRIES.LIST>
      <PAYROLLMODEOFPAYMENT.LIST>      </PAYROLLMODEOFPAYMENT.LIST>
      <ATTDRECORDS.LIST>      </ATTDRECORDS.LIST>
      <GSTEWAYCONSIGNORADDRESS.LIST>      </GSTEWAYCONSIGNORADDRESS.LIST>
      <GSTEWAYCONSIGNEEADDRESS.LIST>      </GSTEWAYCONSIGNEEADDRESS.LIST>
      <TEMPGSTRATEDETAILS.LIST>      </TEMPGSTRATEDETAILS.LIST>
     </VOUCHER>
    </TALLYMESSAGE>';
        }

        return $vouchers_xml;
    }

    private function get_vendor_payment_sahyog_scheme_xml($start_date, $end_date)
    {
        $vouchers_xml = '';
        $data = $this->landmark_model->get_vendor_sahyog_scheme_total($start_date, $end_date);
        if (empty($data))
            return $vouchers_xml;

        foreach ($data as $list) 
        {
            $narration = '';
            $categories = '';

            $total_amt = 0;

            $categories .= 
            '<COSTCENTREALLOCATIONS.LIST>
             <NAME>' . 'Tri-Masik Bhakti' . '</NAME>
             <AMOUNT>-' . number_format($list->total_amount, 2, '.', '') . '</AMOUNT>
            </COSTCENTREALLOCATIONS.LIST>';

            $month_names = "";
            $months = explode(",", $list->months);

            foreach ($months as $month)
            {
                $month_names .= get_month_name($month) . ",";
            }

            $narration .= 'TMB' . ' ' . $month_names . ' ' . $list->year;
            $narration .= ' - ';
            $narration .= $list->vendor_names;

            $total_amt += $list->total_amount;

            $total_amt = number_format($total_amt, 2, '.', '');

            $cdate = date('Ymd', strtotime($list->paid_date));

            $remote_key = '9d92abd1-26e9-4491-a3cd-bce62284bc4f-' . str_pad(mt_rand(1,99999999),8,'0',STR_PAD_LEFT);
            $voucher_key = '9d92abd1-26e9-4491-a3cd-bce62284bc4f-0000af1e:' . str_pad(mt_rand(1,99999999),8,'0',STR_PAD_LEFT);

            if ($vouchers_xml != '')
                $vouchers_xml .= '
    ';

        $vouchers_xml .=
    '<TALLYMESSAGE xmlns:UDF="TallyUDF">
     <VOUCHER REMOTEID="' . $remote_key . '" VCHKEY="' . $voucher_key . '" VCHTYPE="Payment" ACTION="Create" OBJVIEW="Accounting Voucher View">
      <OLDAUDITENTRYIDS.LIST TYPE="Number">
       <OLDAUDITENTRYIDS>-1</OLDAUDITENTRYIDS>
      </OLDAUDITENTRYIDS.LIST>
      <DATE>' . $cdate . '</DATE>
      <GUID>' . $remote_key . '</GUID>
      <NARRATION>' . $narration . '</NARRATION>
      <VOUCHERTYPENAME>Payment</VOUCHERTYPENAME>
      <VOUCHERNUMBER></VOUCHERNUMBER>
      <PARTYLEDGERNAME>ICICI Account No. 121705001776</PARTYLEDGERNAME>
      <CSTFORMISSUETYPE/>
      <CSTFORMRECVTYPE/>
      <FBTPAYMENTTYPE>Default</FBTPAYMENTTYPE>
      <PERSISTEDVIEW>Accounting Voucher View</PERSISTEDVIEW>
      <VCHGSTCLASS/>
      <ENTEREDBY>hitesh</ENTEREDBY>
      <DIFFACTUALQTY>No</DIFFACTUALQTY>
      <ISMSTFROMSYNC>No</ISMSTFROMSYNC>
      <ASORIGINAL>No</ASORIGINAL>
      <AUDITED>No</AUDITED>
      <FORJOBCOSTING>No</FORJOBCOSTING>
      <ISOPTIONAL>No</ISOPTIONAL>
      <EFFECTIVEDATE>' . $cdate . '</EFFECTIVEDATE>
      <USEFOREXCISE>No</USEFOREXCISE>
      <ISFORJOBWORKIN>No</ISFORJOBWORKIN>
      <ALLOWCONSUMPTION>No</ALLOWCONSUMPTION>
      <USEFORINTEREST>No</USEFORINTEREST>
      <USEFORGAINLOSS>No</USEFORGAINLOSS>
      <USEFORGODOWNTRANSFER>No</USEFORGODOWNTRANSFER>
      <USEFORCOMPOUND>No</USEFORCOMPOUND>
      <USEFORSERVICETAX>No</USEFORSERVICETAX>
      <ISEXCISEVOUCHER>No</ISEXCISEVOUCHER>
      <EXCISETAXOVERRIDE>No</EXCISETAXOVERRIDE>
      <USEFORTAXUNITTRANSFER>No</USEFORTAXUNITTRANSFER>
      <EXCISEOPENING>No</EXCISEOPENING>
      <USEFORFINALPRODUCTION>No</USEFORFINALPRODUCTION>
      <ISTDSOVERRIDDEN>No</ISTDSOVERRIDDEN>
      <ISTCSOVERRIDDEN>No</ISTCSOVERRIDDEN>
      <ISTDSTCSCASHVCH>No</ISTDSTCSCASHVCH>
      <INCLUDEADVPYMTVCH>No</INCLUDEADVPYMTVCH>
      <ISSUBWORKSCONTRACT>No</ISSUBWORKSCONTRACT>
      <ISVATOVERRIDDEN>No</ISVATOVERRIDDEN>
      <IGNOREORIGVCHDATE>No</IGNOREORIGVCHDATE>
      <ISVATPAIDATCUSTOMS>No</ISVATPAIDATCUSTOMS>
      <ISDECLAREDTOCUSTOMS>No</ISDECLAREDTOCUSTOMS>
      <ISSERVICETAXOVERRIDDEN>No</ISSERVICETAXOVERRIDDEN>
      <ISISDVOUCHER>No</ISISDVOUCHER>
      <ISEXCISEOVERRIDDEN>No</ISEXCISEOVERRIDDEN>
      <ISEXCISESUPPLYVCH>No</ISEXCISESUPPLYVCH>
      <ISGSTOVERRIDDEN>No</ISGSTOVERRIDDEN>
      <GSTNOTEXPORTED>No</GSTNOTEXPORTED>
      <ISVATPRINCIPALACCOUNT>No</ISVATPRINCIPALACCOUNT>
      <ISBOENOTAPPLICABLE>No</ISBOENOTAPPLICABLE>
      <ISSHIPPINGWITHINSTATE>No</ISSHIPPINGWITHINSTATE>
      <ISOVERSEASTOURISTTRANS>No</ISOVERSEASTOURISTTRANS>
      <ISDESIGNATEDZONEPARTY>No</ISDESIGNATEDZONEPARTY>
      <ISCANCELLED>No</ISCANCELLED>
      <HASCASHFLOW>Yes</HASCASHFLOW>
      <ISPOSTDATED>No</ISPOSTDATED>
      <USETRACKINGNUMBER>No</USETRACKINGNUMBER>
      <ISINVOICE>No</ISINVOICE>
      <MFGJOURNAL>No</MFGJOURNAL>
      <HASDISCOUNTS>No</HASDISCOUNTS>
      <ASPAYSLIP>No</ASPAYSLIP>
      <ISCOSTCENTRE>No</ISCOSTCENTRE>
      <ISSTXNONREALIZEDVCH>No</ISSTXNONREALIZEDVCH>
      <ISEXCISEMANUFACTURERON>No</ISEXCISEMANUFACTURERON>
      <ISBLANKCHEQUE>No</ISBLANKCHEQUE>
      <ISVOID>No</ISVOID>
      <ISONHOLD>No</ISONHOLD>
      <ORDERLINESTATUS>No</ORDERLINESTATUS>
      <VATISAGNSTCANCSALES>No</VATISAGNSTCANCSALES>
      <VATISPURCEXEMPTED>No</VATISPURCEXEMPTED>
      <ISVATRESTAXINVOICE>No</ISVATRESTAXINVOICE>
      <VATISASSESABLECALCVCH>No</VATISASSESABLECALCVCH>
      <ISVATDUTYPAID>Yes</ISVATDUTYPAID>
      <ISDELIVERYSAMEASCONSIGNEE>No</ISDELIVERYSAMEASCONSIGNEE>
      <ISDISPATCHSAMEASCONSIGNOR>No</ISDISPATCHSAMEASCONSIGNOR>
      <ISDELETED>No</ISDELETED>
      <CHANGEVCHMODE>No</CHANGEVCHMODE>
      <ALTERID></ALTERID>
      <MASTERID></MASTERID>
      <VOUCHERKEY></VOUCHERKEY>
      <EXCLUDEDTAXATIONS.LIST>      </EXCLUDEDTAXATIONS.LIST>
      <OLDAUDITENTRIES.LIST>      </OLDAUDITENTRIES.LIST>
      <ACCOUNTAUDITENTRIES.LIST>      </ACCOUNTAUDITENTRIES.LIST>
      <AUDITENTRIES.LIST>      </AUDITENTRIES.LIST>
      <DUTYHEADDETAILS.LIST>      </DUTYHEADDETAILS.LIST>
      <SUPPLEMENTARYDUTYHEADDETAILS.LIST>      </SUPPLEMENTARYDUTYHEADDETAILS.LIST>
      <EWAYBILLDETAILS.LIST>      </EWAYBILLDETAILS.LIST>
      <INVOICEDELNOTES.LIST>      </INVOICEDELNOTES.LIST>
      <INVOICEORDERLIST.LIST>      </INVOICEORDERLIST.LIST>
      <INVOICEINDENTLIST.LIST>      </INVOICEINDENTLIST.LIST>
      <ATTENDANCEENTRIES.LIST>      </ATTENDANCEENTRIES.LIST>
      <ORIGINVOICEDETAILS.LIST>      </ORIGINVOICEDETAILS.LIST>
      <INVOICEEXPORTLIST.LIST>      </INVOICEEXPORTLIST.LIST>
      <ALLLEDGERENTRIES.LIST>
       <OLDAUDITENTRYIDS.LIST TYPE="Number">
        <OLDAUDITENTRYIDS>-1</OLDAUDITENTRYIDS>
       </OLDAUDITENTRYIDS.LIST>
       <LEDGERNAME>Sahyog Scheme</LEDGERNAME>
       <GSTCLASS/>
       <ISDEEMEDPOSITIVE>Yes</ISDEEMEDPOSITIVE>
       <LEDGERFROMITEM>No</LEDGERFROMITEM>
       <REMOVEZEROENTRIES>No</REMOVEZEROENTRIES>
       <ISPARTYLEDGER>No</ISPARTYLEDGER>
       <ISLASTDEEMEDPOSITIVE>Yes</ISLASTDEEMEDPOSITIVE>
       <ISCAPVATTAXALTERED>No</ISCAPVATTAXALTERED>
       <ISCAPVATNOTCLAIMED>No</ISCAPVATNOTCLAIMED>
       <AMOUNT>-' . $total_amt . '</AMOUNT>
       <VATEXPAMOUNT>-' . $total_amt . '</VATEXPAMOUNT>
       <SERVICETAXDETAILS.LIST>       </SERVICETAXDETAILS.LIST>
       <CATEGORYALLOCATIONS.LIST>
        <CATEGORY>Primary Cost Category</CATEGORY>
        <ISDEEMEDPOSITIVE>Yes</ISDEEMEDPOSITIVE>
        ' . $categories . '
       </CATEGORYALLOCATIONS.LIST>
       <BANKALLOCATIONS.LIST>       </BANKALLOCATIONS.LIST>
       <BILLALLOCATIONS.LIST>       </BILLALLOCATIONS.LIST>
       <INTERESTCOLLECTION.LIST>       </INTERESTCOLLECTION.LIST>
       <OLDAUDITENTRIES.LIST>       </OLDAUDITENTRIES.LIST>
       <ACCOUNTAUDITENTRIES.LIST>       </ACCOUNTAUDITENTRIES.LIST>
       <AUDITENTRIES.LIST>       </AUDITENTRIES.LIST>
       <INPUTCRALLOCS.LIST>       </INPUTCRALLOCS.LIST>
       <DUTYHEADDETAILS.LIST>       </DUTYHEADDETAILS.LIST>
       <EXCISEDUTYHEADDETAILS.LIST>       </EXCISEDUTYHEADDETAILS.LIST>
       <RATEDETAILS.LIST>       </RATEDETAILS.LIST>
       <SUMMARYALLOCS.LIST>       </SUMMARYALLOCS.LIST>
       <STPYMTDETAILS.LIST>       </STPYMTDETAILS.LIST>
       <EXCISEPAYMENTALLOCATIONS.LIST>       </EXCISEPAYMENTALLOCATIONS.LIST>
       <TAXBILLALLOCATIONS.LIST>       </TAXBILLALLOCATIONS.LIST>
       <TAXOBJECTALLOCATIONS.LIST>       </TAXOBJECTALLOCATIONS.LIST>
       <TDSEXPENSEALLOCATIONS.LIST>       </TDSEXPENSEALLOCATIONS.LIST>
       <VATSTATUTORYDETAILS.LIST>       </VATSTATUTORYDETAILS.LIST>
       <COSTTRACKALLOCATIONS.LIST>       </COSTTRACKALLOCATIONS.LIST>
       <REFVOUCHERDETAILS.LIST>       </REFVOUCHERDETAILS.LIST>
       <INVOICEWISEDETAILS.LIST>       </INVOICEWISEDETAILS.LIST>
       <VATITCDETAILS.LIST>       </VATITCDETAILS.LIST>
       <ADVANCETAXDETAILS.LIST>       </ADVANCETAXDETAILS.LIST>
      </ALLLEDGERENTRIES.LIST>
      <ALLLEDGERENTRIES.LIST>
       <OLDAUDITENTRYIDS.LIST TYPE="Number">
        <OLDAUDITENTRYIDS>-1</OLDAUDITENTRYIDS>
       </OLDAUDITENTRYIDS.LIST>
       <LEDGERNAME>ICICI Account No. 121705001776</LEDGERNAME>
       <GSTCLASS/>
       <ISDEEMEDPOSITIVE>No</ISDEEMEDPOSITIVE>
       <LEDGERFROMITEM>No</LEDGERFROMITEM>
       <REMOVEZEROENTRIES>No</REMOVEZEROENTRIES>
       <ISPARTYLEDGER>Yes</ISPARTYLEDGER>
       <ISLASTDEEMEDPOSITIVE>No</ISLASTDEEMEDPOSITIVE>
       <ISCAPVATTAXALTERED>No</ISCAPVATTAXALTERED>
       <ISCAPVATNOTCLAIMED>No</ISCAPVATNOTCLAIMED>
       <AMOUNT>' . $total_amt . '</AMOUNT>
       <VATEXPAMOUNT>' . $total_amt . '</VATEXPAMOUNT>
       <SERVICETAXDETAILS.LIST>       </SERVICETAXDETAILS.LIST>
       <BANKALLOCATIONS.LIST>
        <DATE>' . $cdate . '</DATE>
        <INSTRUMENTDATE>' . $cdate . '</INSTRUMENTDATE>
        <NAME>1129fe84-e87f-4486-bf54-c7e706eb8556</NAME>
        <TRANSACTIONTYPE>Cheque</TRANSACTIONTYPE>
        <PAYMENTFAVOURING>Sahyog Scheme</PAYMENTFAVOURING>
        <CHEQUECROSSCOMMENT>A/c Payee</CHEQUECROSSCOMMENT>
        <UNIQUEREFERENCENUMBER>54XkmQOhndXKLLku</UNIQUEREFERENCENUMBER>
        <STATUS>No</STATUS>
        <PAYMENTMODE>Transacted</PAYMENTMODE>
        <SECONDARYSTATUS/>
        <BANKPARTYNAME>Sahyog Scheme</BANKPARTYNAME>
        <ISCONNECTEDPAYMENT>No</ISCONNECTEDPAYMENT>
        <ISSPLIT>No</ISSPLIT>
        <ISCONTRACTUSED>No</ISCONTRACTUSED>
        <ISACCEPTEDWITHWARNING>No</ISACCEPTEDWITHWARNING>
        <ISTRANSFORCED>No</ISTRANSFORCED>
        <AMOUNT>' . $total_amt . '</AMOUNT>
        <CONTRACTDETAILS.LIST>        </CONTRACTDETAILS.LIST>
        <BANKSTATUSINFO.LIST>        </BANKSTATUSINFO.LIST>
       </BANKALLOCATIONS.LIST>
       <BILLALLOCATIONS.LIST>       </BILLALLOCATIONS.LIST>
       <INTERESTCOLLECTION.LIST>       </INTERESTCOLLECTION.LIST>
       <OLDAUDITENTRIES.LIST>       </OLDAUDITENTRIES.LIST>
       <ACCOUNTAUDITENTRIES.LIST>       </ACCOUNTAUDITENTRIES.LIST>
       <AUDITENTRIES.LIST>       </AUDITENTRIES.LIST>
       <INPUTCRALLOCS.LIST>       </INPUTCRALLOCS.LIST>
       <DUTYHEADDETAILS.LIST>       </DUTYHEADDETAILS.LIST>
       <EXCISEDUTYHEADDETAILS.LIST>       </EXCISEDUTYHEADDETAILS.LIST>
       <RATEDETAILS.LIST>       </RATEDETAILS.LIST>
       <SUMMARYALLOCS.LIST>       </SUMMARYALLOCS.LIST>
       <STPYMTDETAILS.LIST>       </STPYMTDETAILS.LIST>
       <EXCISEPAYMENTALLOCATIONS.LIST>       </EXCISEPAYMENTALLOCATIONS.LIST>
       <TAXBILLALLOCATIONS.LIST>       </TAXBILLALLOCATIONS.LIST>
       <TAXOBJECTALLOCATIONS.LIST>       </TAXOBJECTALLOCATIONS.LIST>
       <TDSEXPENSEALLOCATIONS.LIST>       </TDSEXPENSEALLOCATIONS.LIST>
       <VATSTATUTORYDETAILS.LIST>       </VATSTATUTORYDETAILS.LIST>
       <COSTTRACKALLOCATIONS.LIST>       </COSTTRACKALLOCATIONS.LIST>
       <REFVOUCHERDETAILS.LIST>       </REFVOUCHERDETAILS.LIST>
       <INVOICEWISEDETAILS.LIST>       </INVOICEWISEDETAILS.LIST>
       <VATITCDETAILS.LIST>       </VATITCDETAILS.LIST>
       <ADVANCETAXDETAILS.LIST>       </ADVANCETAXDETAILS.LIST>
      </ALLLEDGERENTRIES.LIST>
      <PAYROLLMODEOFPAYMENT.LIST>      </PAYROLLMODEOFPAYMENT.LIST>
      <ATTDRECORDS.LIST>      </ATTDRECORDS.LIST>
      <GSTEWAYCONSIGNORADDRESS.LIST>      </GSTEWAYCONSIGNORADDRESS.LIST>
      <GSTEWAYCONSIGNEEADDRESS.LIST>      </GSTEWAYCONSIGNEEADDRESS.LIST>
      <TEMPGSTRATEDETAILS.LIST>      </TEMPGSTRATEDETAILS.LIST>
     </VOUCHER>
    </TALLYMESSAGE>';
        }

        return $vouchers_xml;
    }
}
