<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

require APPPATH . '/libraries/BaseController.php';

/**
 * Class : Login (LoginController)
 * Login class to control to authenticate user credentials and starts user's session.
 * @author : Kishor Mali
 * @version : 1.1
 * @since : 15 November 2016
 */
class Frontold extends BaseController
{

    /**
     * This is default constructor of the class
     */
    public function __construct()
    {
        parent::__construct();
        $this->load->model('front_model');
    }

    /**
     * Index Page for this controller.
     */
    public function index()
    {
        $this->loadViewsFront('frontend/home');
    }

    public function rooms()
    {
        if (@$_SESSION['PFC'] == '')
        {
            $this->loadViewsFront("frontlogin", $this->global, NULL, NULL);
        }
        else
        {
            $this->global['data'] = $this->front_model->getCategoryDetails();
            $this->global['alldata'] = $this->front_model->getSubmittedrequest();
            $this->global['family'] = $this->front_model->getFamilymembers($_SESSION['PFC']);

            $this->loadViewsFront("rooms", $this->global, NULL, NULL);
        }
    }

    public function get_member_detail()
    {
        $mname = $this->input->post('cid');
        $family = $this->front_model->getFamilymembers($_SESSION['PFC']);
        $members = $family['FamilyMembers'];
        $address = $family['Address1'] . " " . $family['Address2'] . " " . $family['Address3'] . " " . $family['SubCity'] . " " . $family['City'] . " " . $family['State'] . " " . $family['Pincode'];
        foreach ($members as $member)
        {
            $name = $member['FirstName'] . ' ' . $member['MiddleName'] . ' ' . $member['FamilySurname'];
            if ($name == $mname)
            {
                $member['address'] = $address;
                $data['status'] = true;
                $data['result'] = $member;
                echo json_encode($data);
            }
        }
    }

    public function hostel_request()
    {
        $params = array();
        $params['pfc'] = $_SESSION['PFC'];
        $params['name'] = $this->input->post('ddlMemberName');
        $params['birth_date'] = $this->input->post('txtDob');
        $params['occupation'] = $this->input->post('txtOccupation');
        $params['mobile'] = $this->input->post('txtMobileNo');
        $params['address_native'] = $this->input->post('txtAddress');
        $params['office_name'] = $this->input->post('txtOfficeName');
        $params['address_office'] = $this->input->post('txtOfficeAddress');
        $params['office_no'] = $this->input->post('txtOfficeContact');
        $params['str_photo'] = $this->input->post('hidImage');
        $params['date_added'] = date('Y-m-d H:i:s');

        $table_name = "tbl_hostel_request";
        $this->db->insert($table_name, $params);

        redirect(base_url('rooms'), 'refresh');
    }

    public function sadharmik()
    {
        if (@$_SESSION['PFC'] == '')
        {
            $this->loadViewsFront("frontlogin", $this->global, NULL, NULL);
        }
        else
        {

            $this->global['data'] = $this->front_model->getCategoryDetails();
            $this->global['alldata'] = $this->front_model->getSubmittedrequest();
            $this->global['family'] = $this->front_model->getFamilymembers($_SESSION['PFC']);

            $this->loadViewsFront("sadharmik", $this->global, NULL, NULL);
        }
    }

    public function login()
    {
        $this->global['data'] = '';

        $this->loadViewsFront("frontlogin", $this->global, NULL, NULL);
    }

    public function login2()
    {
        $this->global['data'] = '';

        $this->loadViewsFront("frontlogin2", $this->global, NULL, NULL);
    }

    public function sendfinalrequest()
    {
        $data = array('flag' => 1);

        $result = $this->front_model->sendfinalrequest($data);

        $error_message = '<div id="sendmessage" style="display:block">Donation request submitted successfully.</div>';
        $this->session->set_flashdata('error_message', $error_message);

        redirect(base_url('sadharmik'), 'refresh');
    }

    public function deleterequest($id)
    {

        $delete = $this->front_model->deleterequest($id);

        $error_message = '<div id="sendmessage" style="display:block">Donation request deleted successfully.</div>';
        $this->session->set_flashdata('error_message', $error_message);

        redirect(base_url('sadharmik'), 'refresh');
    }

    public function sendrequest()
    {
        $family = $this->front_model->getFamilymembers($_SESSION['PFC']);
        $members = $family['FamilyMembers'];
        // print_r($members);
        $pfc_no = $_SESSION['PFC'];

        $params = array();
        $params['pfc_no'] = $pfc_no;
        $params['description'] = "";
        $params['created_date'] = date('Y-m-d H:i:s');
        $table_name = "tbl_requests";
        $this->db->insert($table_name, $params);
        $request_id = $this->db->insert_id();

        $params = array();
        $table_name = "tbl_member_bank_details";
        $params['request_id'] = $request_id;
        $params['pfc_no'] = $pfc_no;
        $params['category_id'] = 87; // for pension category
        $params['bank'] = $this->input->post('bank_name');
        $params['branch_name'] = $this->input->post('branch_name');
        $params['account_name'] = $this->input->post('account_name');
        $params['account_no'] = $this->input->post('ac_no');
        $params['ifsc_code'] = $this->input->post('ifcs_code');
        $bank_id = $this->db->insert($table_name, $params);

        $params = array();
        $table_name = "tbl_member_bank_details";
        $params['request_id'] = $request_id;
        $params['pfc_no'] = $pfc_no;
        $params['category_id'] = 90; // for pension category
        $params['bank'] = $this->input->post('bank_name1');
        $params['branch_name'] = $this->input->post('branch_name1');
        $params['account_name'] = $this->input->post('account_name1');
        $params['account_no'] = $this->input->post('ac_no1');
        $params['ifsc_code'] = $this->input->post('ifcs_code1');
        $bank_id = $this->db->insert($table_name, $params);


        $cnt = 1;
        $params = array();
        foreach ($members as $member)
        {
            // print_r($member);

            $name = $member['FirstName'] . ' ' . $member['MiddleName'] . ' ' . $member['FamilySurname'];
            if ($name == $this->input->post('txt_name_' . $cnt))
            {
                $this->db->select('id');
                $this->db->from('tbl_requests_members');
                $this->db->where('member_name', $name);
                $this->db->where('pfc_no', $pfc_no);
                $query = $this->db->get();
                $result = $query->result();

                if (!empty($result))
                {
                    $member_id = $result[0]->id;
                }
                else
                {
                    $params = array();
                    $params['request_id'] = $request_id;
                    $params['member_name'] = $name;
                    $params['pfc_no'] = $pfc_no;
                    $table_name = "tbl_requests_members";
                    $this->db->insert($table_name, $params);
                    $member_id = $this->db->insert_id();
                }
                $categories = $this->input->post('category_' . $cnt);
                foreach ($categories as $category)
                {
                    $params = array();

                    $params['member_id'] = $member_id;
                    $params['category_id'] = $category;
                    $table_name = "tbl_requests_members_category";
                    $mem_cat_id = $this->db->insert($table_name, $params);
                }
            }
            $cnt++;
        }
        redirect(base_url('sadharmik'), 'refresh');
        /*
         * 
         * //$this->db->insert('tbl_request', $data);
          $member = @implode(",", $this->input->post('member'));
          $category = $this->input->post('category');
          $subcategory = @implode(",", $this->input->post('subcategory'));
          $filename = $this->input->post('filename');
          $unit = $this->input->post('unit');
          $documents = $_FILES;

          $date = date("Y-m-d H:i:s");
          $pfc = $_SESSION['PFC'];

          $docs = $documents['upload']['name'];
          $docname = '';
          if ($docs[0] != '')
          {
          for ($k = 0; $k < count($docs); $k++)
          {
          move_uploaded_file($documents['upload']['tmp_name'][$k], 'assets/upload/' . $docs[$k]);
          $docname .= 'assets/upload/' . $docs[$k] . ',';
          }
          }

          $data = array('member' => $member,
          'category' => $category,
          'subcategory' => $subcategory,
          'filename' => $filename,
          'unit' => $unit,
          'date' => $date,
          'pfc' => $pfc,
          'documents' => $docname);

          $result = $this->front_model->sendrequest($data);

          //$error_message = '<div id="sendmessage" style="display:block">Donation request submitted successfully.</div>';
          //$this->session->set_flashdata('error_message', $error_message);

          redirect(base_url('sadharmik'), 'refresh'); */
    }

    public function pfcapi()
    {
        $pfc = "6802";

        $otp = "143143";
        $_SESSION['otp'] = $otp;

        $this->global['msg'] = 'Please verify your mobile!!';
        $this->global['pfc'] = $pfc;

        $this->loadViewsFront("frontlogin2", NULL, $this->global, NULL);
    }

    public function pfcapi_OLD()
    {

        $pfc = $this->input->post('pfc');

        $url = "http://landmarkunity.com/landmarkdata.asmx/GetPFCDetails?UserName=hiteshsavani&APIKey=45c2ef76-618a-4066-b694-823883541af7&PFC=" . $pfc;
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_URL, $url);
        $result = curl_exec($ch);

        $xml = (array) simplexml_load_string($result) or die("Error: Cannot create object");
        $res = $xml[0];

        $response = json_decode($res, true);

        $headmobile = $response['FamilyMobileNos'][0]['MobileNo'];

        $otp = rand(111111, 999999);
        $_SESSION['otp'] = $otp;

        //$url = "http://login.shortmsgservice.com/api/sendhttp.php?authkey=3505AJRqxEBBUjmS59fffc05&mobiles=".$headmobile."&message=".$otp."&sender=savani&route=4"; 
        $url = "http://login.shortmsgservice.com/api/sendhttp.php?authkey=1594AWLDM7yng556862fa&mobiles=" . $headmobile . "&message=" . $otp . "&sender=LNMARK&route=4";
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_URL, $url);
        $result = curl_exec($ch);

        //echo "<pre>"; print_r($response); exit;

        $this->global['msg'] = 'Please verify your mobile!!';
        $this->global['pfc'] = $pfc;

        $this->loadViewsFront("frontlogin2", NULL, $this->global, NULL);
    }

    public function verifyotp()
    {
        $pfc = $this->input->post('pfc');
        $otp = $this->input->post('otp');

        if ($otp == $_SESSION['otp'])
        {
            $_SESSION['PFC'] = $pfc;

            $this->global['msg'] = 'Login Successfully!!';
            $this->global['pfc'] = $pfc;

            redirect(base_url('/'), 'refresh');
        }
        else
        {
            $this->global['errmsg'] = 'Mobile number is not verified!!';
            $this->global['pfc'] = $pfc;

            $this->loadViewsFront("frontlogin2", NULL, $this->global, NULL);
        }
    }

    public function donor()
    {
        $this->global['data'] = $this->front_model->getEventsDetails();

        if (@$_SESSION['PFC'] != '')
        {
            $this->global['family'] = $this->front_model->getFamilymembers($_SESSION['PFC']);
        }
        $this->loadViewsFront("donor", $this->global, NULL, NULL);
    }

    public function view_sadharmikrequest()
    {
        if (@$_SESSION['PFC'] == '')
        {
            $this->loadViewsFront("frontlogin", $this->global, NULL, NULL);
        }
        else
        {

            $this->global['alldata'] = $this->front_model->getSubmittedfinalrequest();

            $this->loadViewsFront("view_sadharmikrequest", $this->global, NULL, NULL);
        }
    }

    public function senddonation()
    {
        $donorname = $this->input->post('donorname');
        $donateby = $this->input->post('donateby');
        $event = $this->input->post('event');
        $amount = $this->input->post('amount');
        $mobile = $this->input->post('mobile');
        $email = $this->input->post('email');
        $address = $this->input->post('address');
        $city = $this->input->post('city');
        $state = $this->input->post('state');
        $country = $this->input->post('country');
        $pincode = $this->input->post('pincode');
        $date = date("Y-m-d H:i:s");
        $pfc = @$_SESSION['PFC'];

        $data = array('donorname' => $donorname,
            'donateby' => $donateby,
            'event' => $event,
            'amount' => $amount,
            'mobile' => $mobile,
            'email' => $email,
            'address' => $address,
            'city' => $city,
            'state' => $state,
            'country' => $country,
            'pincode' => $pincode,
            'date_added' => $date,
            'pfc' => $pfc);

        $result = $this->front_model->senddonation($data);
        $error_message = '<div id="sendmessage" style="display:block">Thank You!!! Your Donation is submitted successfully.</div>';
        $this->session->set_flashdata('error_message', $error_message);
        redirect(base_url('donor'), 'refresh');
    }

    public function logout1()
    {
        $_SESSION['PFC'] = '';
        $this->global['data'] = '';

        $this->loadViewsFront("frontlogin", $this->global, NULL, NULL);
    }

    public function getSubcat()
    {
        $cid = $this->input->post('cid');
        $result = $this->front_model->getSubcat($cid);

        $html = '';
        $rand = rand(00, 99);
        $p = count($result);

        if ($p > 0)
        {
            $html .= '<select id="subcategory_' . $rand . '" name="subcategory[]" class="form-control" onchange="getinnersubcat(' . $rand . ')">
					<option value="" selected>Select subcategory</option>';
            for ($i = 0; $i < $p; $i++)
            {
                $html .= '<option data-typeid="' . $result[$i]->id . '" value="' . $result[$i]->cat_name . '">' . $result[$i]->cat_name . '</option>';
            }
            $html .= '</select><br/>';
        }
        echo $html;
        exit;
    }

    public function getUnit()
    {
        $cid = $this->input->post('cid');
        $result = $this->front_model->getCatdetail($cid);

        echo $result[0]->cat_unit;
        exit;
    }

    public function education()
    {
        if (@$_SESSION['PFC'] == '')
        {
            $this->loadViewsFront("frontlogin", $this->global, NULL, NULL);
        }
        else
        {

            $this->global['data'] = $this->front_model->geteduCategoryDetails();
            $this->global['alldata'] = $this->front_model->geteduSubmittedrequest();
            $this->global['family'] = $this->front_model->getFamilymembers($_SESSION['PFC']);

            $this->loadViewsFront("education", $this->global, NULL, NULL);
        }
    }

    public function sendeducationrequest()
    {
        $member = @implode(",", $this->input->post('member'));
        $category = $this->input->post('category');
        $subcategory = @implode(",", $this->input->post('subcategory'));
        $filename = $this->input->post('filename');
        $documents = $_FILES['upload'];
        $amount = $this->input->post('amount');
        $bank_details = $this->input->post('bank_details');
        $school_name = $this->input->post('school_name');
        $cheque = $_FILES['chequephoto'];

        $account_name = $this->input->post('account_name');
        $bank_name = $this->input->post('bank_name');
        $account_no = $this->input->post('ac_no');
        $bank_branch = $this->input->post('branch_name');
        $ifsc_code = $this->input->post('ifcs_code');



        $date = date("Y-m-d H:i:s");
        $pfc = $_SESSION['PFC'];

        $docs = $documents['name'];
        $docname = '';
        if ($docs[0] != '')
        {
            for ($k = 0; $k < count($docs); $k++)
            {
                move_uploaded_file($documents['tmp_name'][$k], 'assets/upload/' . $docs[$k]);
                $docname .= 'assets/upload/' . $docs[$k] . ',';
            }
        }

        $chequedocs = $cheque['name'];
        $chequedocname = '';
        if ($chequedocs[0] != '')
        {
            for ($n = 0; $n < count($chequedocs); $n++)
            {
                move_uploaded_file($cheque['tmp_name'][$n], 'assets/upload/' . $chequedocs[$n]);
                $chequedocname .= 'assets/upload/' . $chequedocs[$n] . ',';
            }
        }


        $data = array('member' => $member,
            'category' => $category,
            'subcategory' => $subcategory,
            'filename' => $filename,
            'date' => $date,
            'pfc' => $pfc,
            'documents' => $docname,
            'amount' => $amount,
            'bank_details' => $bank_details,
            'school_name' => $school_name,
            'chequephoto' => $chequedocname,
            'account_name' => $account_name,
            'bank_name' => $bank_name,
            'account_no' => $account_no,
            'bank_branch' => $bank_branch,
            'ifsc_code' => $ifsc_code
        );

        $result = $this->front_model->sendedurequest($data);

        $error_message = '<div id="sendmessage" style="display:block">Education Donation request submitted successfully.</div>';
        $this->session->set_flashdata('error_message', $error_message);

        redirect(base_url('education'), 'refresh');
    }

    public function deleteedurequest($id)
    {

        $delete = $this->front_model->deleteedurequest($id);

        $error_message = '<div id="sendmessage" style="display:block">Education Donation request deleted successfully.</div>';
        $this->session->set_flashdata('error_message', $error_message);

        redirect(base_url('education'), 'refresh');
    }

    public function sendedufinalrequest()
    {
        $data = array('flag' => 1);

        $result = $this->front_model->sendedufinalrequest($data);

        $error_message = '<div id="sendmessage" style="display:block">Education Donation request submitted successfully.</div>';
        $this->session->set_flashdata('error_message', $error_message);

        redirect(base_url('education'), 'refresh');
    }

    public function social_service()
    {
        if (@$_SESSION['PFC'] == '')
        {
            $this->loadViewsFront("frontlogin", $this->global, NULL, NULL);
        }
        else
        {

            $this->global['data'] = $this->front_model->getCategoryDetails();
            $this->global['alldata'] = $this->front_model->getSubmittedrequest();
            $this->global['family'] = $this->front_model->getFamilymembers($_SESSION['PFC']);

            $this->loadViewsFront("social_service", $this->global, NULL, NULL);
        }
    }

    public function dhanera_sahyog_trust()
    {
        if (@$_SESSION['PFC'] == '')
        {
            $this->loadViewsFront("frontlogin", $this->global, NULL, NULL);
        }
        else
        {

            $this->global['data'] = $this->front_model->getCategoryDetails();
            $this->global['alldata'] = $this->front_model->getSubmittedrequest();
            $this->global['family'] = $this->front_model->getFamilymembers($_SESSION['PFC']);

            $this->loadViewsFront("dhanera_sahyog_trust", $this->global, NULL, NULL);
        }
    }

    public function dhanera_panjrapole()
    {
        if (@$_SESSION['PFC'] == '')
        {
            $this->loadViewsFront("frontlogin", $this->global, NULL, NULL);
        }
        else
        {

            $this->global['data'] = $this->front_model->getCategoryDetails();
            $this->global['alldata'] = $this->front_model->getSubmittedrequest();
            $this->global['family'] = $this->front_model->getFamilymembers($_SESSION['PFC']);

            $this->loadViewsFront("dhanera_panjrapole", $this->global, NULL, NULL);
        }
    }

    public function sub_services($service_type)
    {
        if (@$_SESSION['PFC'] == '')
        {
            $this->loadViewsFront("frontlogin", $this->global, NULL, NULL);
        }
        else
        {
            if ($service_type == "news")
            {
                $this->global['data'] = $this->front_model->getNewsGroups();
                /* echo "<pre>"; print_r($this->global); die(); */
                $this->loadViewsFront("news_sub_page", $this->global, NULL, NULL);
            }
            else
            {
                $this->global['data'] = $this->front_model->getCategoryDetails();
                $this->global['alldata'] = $this->front_model->getSubmittedrequest();
                $this->global['family'] = $this->front_model->getFamilymembers($_SESSION['PFC']);

                /* echo "<pre>"; print_r($this->global); die(); */
                $this->loadViewsFront("social_sub_page", $this->global, NULL, NULL);
            }
        }
    }

    public function newsListing($news_group_id)
    {
        if (@$_SESSION['PFC'] == '')
        {
            $this->loadViewsFront("frontlogin", $this->global, NULL, NULL);
        }
        else
        {
            $groupDetails = $this->front_model->getNewsGroups($news_group_id);
            if ($news_group_id == 0)
            {
                $this->global['group'] = "All News";
            }
            else
            {
                $this->global['group'] = $groupDetails[0]->newsGroupName;
            }
            $this->global['data'] = $this->front_model->getNews($news_group_id);
            /* echo "<pre>"; print_r($this->global); die(); */
            $this->loadViewsFront("news_front_listing", $this->global, NULL, NULL);
        }
    }

}

?>