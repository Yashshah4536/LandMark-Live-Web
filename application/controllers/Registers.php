<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Registers extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Common_Model', 'common_model');
        $this->load->model('Landmark_Model', 'landmark_model');
    }

    public function index()
    {
        $this->load->view('login');
    }

    public function social_service()
    {
        $data['module'] = 'frontend/register_social_service';
        $this->load->view('frontend/index', $data);
    }

    public function sahyog_trust()
    {
        $data['module'] = 'frontend/register_sahyog_trust';
        $this->load->view('frontend/index', $data);
    }

    public function manage_sahyog_user()
    {
        $non_pfc_no = generate_non_pfc_no();
        $params = array();
        $params['name'] = $this->input->post('txtName');
        $params['non_pfc_no'] = $non_pfc_no;
        $params['pfc_no'] = $this->input->post('txtPfc');
        $params['relation'] = $this->input->post('ddlRelation');
        $params['address'] = $this->input->post('txtAddress');
        $params['city'] = $this->input->post('txtCity');
        $params['email'] = $this->input->post('txtEmail');
        $params['mobile_no'] = $this->input->post('txtMobile');
        $params['birthdate'] = convert_date_ymd($this->input->post('txtBirthdate'));
        $params['device_type'] = 2;
        /*   $params['device_id'] = $data->device_id;
          $params['extension'] = $data->extension;
          $params['file_name'] = $filename; */
        $params['created_date'] = date('Y-m-d H:i:s');
        $table_name = "tbl_nopfc_sahyog_users";
        $id = $this->common_model->insert_data($table_name, $params);

        $data['status'] = true;
        $data['message'] = "Congratulations You have successfully registered as NON PFC User. Your NON PFC No is: " . $non_pfc_no;
        $data['module'] = 'frontend/register_sahyog_trust';
        $this->load->view('frontend/index', $data);
    }

    public function manage_social_user()
    {
        $params = array();
        $params['name'] = $this->input->post('txtName');
        $params['native'] = $this->input->post('txtNative');
        $params['age'] = $this->input->post('ddlAge');
        $params['gender'] = $this->input->post('ddlGender');
        $params['city'] = $this->input->post('txtCity');
        $params['email'] = $this->input->post('txtEmail');
        $params['mobile'] = $this->input->post('txtMobile');
        $params['device_type'] = 2;
        $params['created_date'] = date('Y-m-d H:i:s');
        $table_name = "tbl_nopfc_users";
        $id = $this->common_model->insert_data($table_name, $params);

        $data['status'] = true;
        $data['message'] = "Congratulations You have successfully registered";
        $data['module'] = 'frontend/register_social_service';
        $this->load->view('frontend/index', $data);
    }

    public function update_users()
    {
        // get list of all PFC users 
        $user_details = array(6960);
        foreach ($user_details as $user)
        {

            $family = $this->landmark_model->get_pfc_details($user);
            print_r($family);
            $address = $family->address1 . " " . $family->address2 . " " . $family->address3 . " " . $family->sub_city . " " . $family->city . " " . $family->state . " " . $family->pincode;
    
            echo $address;
            //echo "PFC NO : " . $user;
            /*
              $address = $family['Address1'] . " " . $family['Address2'] . " " . $family['Address3'] . " " . $family['SubCity'] . " " . $family['City'] . " " . $family['State'] . " " . $family['Pincode'];
              $family_members = $family['FamilyMembers'];
              $mobile_no = $family['FamilyMobileNos'];
              echo "\n\n Address: " . $address;
              echo "\n\n City: " . $family['City'];
              echo "\n\n Mobile No: " . $mobile_no[0]['MobileNo'];
              echo "\n\n ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ \n\n";
             */
            /*
              $params = array();
              $params['address'] = $address;
              $params['city'] = $family['City'];

              $where = array("pfc_no" => $user->pfc_no);
              $table_name = "tbl_requests";
              $update_id = $this->common_model->update_records($table_name, $params, $where);

              foreach ($family_members as $member)
              {
              $current_name = $member['FirstName'] . ' ' . $member['MiddleName'];
              $updated_name = $member['FirstName'] . ' ' . $member['MiddleName'] . ' ' . $member['FamilySurname'];
              $params = array();
              $params['member_name'] = $updated_name;
              $where = array("member_name" => $current_name, "pfc_no" => $user->pfc_no);
              $table_name = "tbl_requests_members";
              $update_id = $this->common_model->update_records($table_name, $params, $where);
              }
             * 
             */
        }
    }

    public function add_bank_details()
    {

        error_reporting(E_ALL);
        ini_set('display_errors', 1);

        $pfc_no = "10201";
        $json = $this->api_model->get_response($pfc_no);
        $arrData = json_decode($json->json_requests);
        $arrBanks = $arrData->bank_list;
        foreach ($arrBanks as $bank)
        {

            $table_name = "tbl_member_bank_details";
            $params['request_id'] = 367;
            $params['pfc_no'] = $arrData->pfc;
            $params['category_id'] = $bank->category;
            $params['bank'] = $bank->bank;
            $params['branch_name'] = $bank->branch_name;
            $params['account_name'] = $bank->account_name;
            $params['account_no'] = $bank->account_no;
            $params['ifsc_code'] = $bank->ifsc_code;
            $params['extension'] = $bank->extension;
            /* upload image */
            if ($bank->checkString != '')
            {
                define('UPLOAD_DIR', 'uploads/bank_checks/');
                $img = $bank->checkString;
                $file_data = base64_decode($img);
                $iii = uniqid();
                $file = UPLOAD_DIR . $iii . '.' . $bank->extension;
                $filename = 'uploads/bank_checks/' . $iii . '.' . $bank->extension;
                $success = file_put_contents($file, $file_data);
            }
            $params['file_name'] = $filename;
            $params['checkString'] = $bank->checkString;
            $params['created_date'] = date('Y-m-d H:i:s');
            $id = $this->common_model->insert_data($table_name, $params);
        }
    }

}
