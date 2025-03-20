<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Fe_melap extends Front_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('Api_Model', 'api_model');
    }

    public function search()
    {
        $data['module'] = 'frontend/melap/search';
        $data['module_title'] = "Melap Search";
        $data['current_page'] = "melap";
        $data['numbers'] = get_melap_active_numbers();
        $data['genders'] = ['Boy','Girl'];
        $data['family_surnames'] = get_all_family_surnames();
        $data['degrees'] = ['Post Graduate', 'Graduate', 'HSC (12th Std)', 'SSC (10th Std)', 'Below SSC'];
        $data['marital_status'] = ['Unmarried', 'Engagement Break', 'Divorce', 'Widower', 'Widow'];
        $this->load->view('frontend/index', $data);
    }

    public function search_result()
    {
        $number = $this->input->post("ddlNumber");
        $gender = $this->input->post("ddlGender");
        $from_year = $this->input->post("txtFromYear");
        $to_year = $this->input->post("txtToYear");
        $name = $this->input->post("txtName");
        $father_name = $this->input->post("txtFatherName");
        $mother_name = $this->input->post("txtMotherName");
        $family_surnames = implode(",", $this->input->post("ddlFamilySurname"));
        $degree = implode(",", $this->input->post("ddlDegree"));
        $marital_status = implode(",", $this->input->post("ddlMaritalStatus"));
        $from_height = $this->input->post("ddlFromHeight");
        $to_height = $this->input->post("ddlToHeight");

        $details = $this->front_model->get_melap_search_result($number, $gender, $from_year, $to_year, $name, $father_name, $mother_name, $family_surnames, $degree, $marital_status, $from_height, $to_height);

        foreach ($details as $detail)
        {
            if ($detail->Candidate_Photo != '')
            {
                if (file_exists(MELAP_FILES_PATH . $detail->Candidate_Photo))
                    $detail->Candidate_Photo_Url = MELAP_FILES_URL . $detail->Candidate_Photo;
                else
                    $detail->Candidate_Photo_Url = MELAP_FILES_URL . 'no_user.jpg';
            }
        }

        header("Cache-Control: private, max-age=0");
        header("Expires: -1");

        $data['module'] = 'frontend/melap/search_result';
        $data['module_title'] = "Melap Search Result";
        $data['current_page'] = "melap";
        $data['details'] = $details;
        $this->load->view('frontend/index', $data);
    }

    public function search_result_details($id)
    {
        $details = $this->front_model->get_melap_details($id);

        if ($details->Candidate_Photo != '')
        {
            if (file_exists(MELAP_FILES_PATH . $details->Candidate_Photo))
                $details->Candidate_Photo_Url = MELAP_FILES_URL . $details->Candidate_Photo;
            else
                $details->Candidate_Photo_Url = MELAP_FILES_URL . 'no_user.jpg';
        }

        if ($details->Candidate_Father_Photo != '')
        {
            if (file_exists(MELAP_FILES_PATH . $details->Candidate_Father_Photo))
                $details->Candidate_Father_Photo_Url = MELAP_FILES_URL . $details->Candidate_Father_Photo;
            else
                $details->Candidate_Father_Photo_Url = MELAP_FILES_URL . 'no_user.jpg';
        }

        if ($details->Candidate_Mother_Photo != '')
        {
            if (file_exists(MELAP_FILES_PATH . $details->Candidate_Mother_Photo))
                $details->Candidate_Mother_Photo_Url = MELAP_FILES_URL . $details->Candidate_Mother_Photo;
            else
                $details->Candidate_Mother_Photo_Url = MELAP_FILES_URL . 'no_user.jpg';
        }

        header("Cache-Control: private, max-age=0");
        header("Expires: -1");

        $data['module'] = 'frontend/melap/search_result_details';
        $data['module_title'] = "Melap Details";
        $data['current_page'] = "melap";
        $data['details'] = $details;
        $this->load->view('frontend/index', $data);
    }

    public function new_registration()
    {
        $data['module'] = 'frontend/melap/new_registration';
        $data['module_title'] = "Melap Registration";
        $data['current_page'] = "melap";
        $data['genders'] = ['Boy','Girl'];
        $data['family_surnames'] = get_all_family_surnames();
        $data['vatanis'] = get_all_vatani();
        $data['sampradays'] = get_all_sampraday();
        $data['gachchhs'] = get_all_gachchh();
        $data['heights'] = get_heights();
        $data['marital_status'] = ['Unmarried', 'Engagement Break', 'Divorce', 'Widower', 'Widow'];
        $data['foods'] = ['Strictly Jain', 'Regular', 'Chaturmas Jain'];
        $data['degrees'] = ['Post Graduate', 'Graduate', 'HSC (12th Std)', 'SSC (10th Std)', 'Below SSC'];
        $data['blood_groups'] = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-', "Don't Know"];
        $this->load->view('frontend/index', $data);
    }

    public function save_new_registration()
    {
        $entry_type = "New";

        $params = array();
        $params['SN'] = 0;
        $params['Sex'] = $this->input->post("ddlGender");
        $params['Candidate_Name'] = $this->input->post("txtName");
        $params['Family_Surname'] = $this->input->post("txtFamilySurname");
        $params['Postal_Surname'] = $this->input->post("txtPostalSurname");
        $params['Father_Name'] = $this->input->post("txtFatherName");
        $params['Mother_Name'] = $this->input->post("txtMotherName");
        $params['Grand_Father'] = $this->input->post("txtGrandFatherName");
        $params['Great_Grand_Father'] = $this->input->post("txtGreatGrandFatherName");
        $params['Grand_Mother'] = $this->input->post("txtGrandMotherName");
        $params['No_Of_Brothers'] = $this->input->post("ddlBrothers");
        $params['No_Of_Sisters'] = $this->input->post("ddlSisters");
        $params['Native_Place'] = $this->input->post("ddlNative");
        $params['Gachchh'] = $this->input->post("ddlGachchh");
        $params['Date_Of_Birth'] = convert_date_ymd($this->input->post("txtBirthDate"));
        $params['Height'] = $this->input->post("ddlHeight");
        $params['Maritial_Status'] = $this->input->post("ddlMaritalStatus");
        $params['Food'] = $this->input->post("ddlFood");
        $params['Study_Running'] = $this->input->post("txtStudyDetail");
        $params['Degree'] = $this->input->post("ddlDegree");
        $params['Degree_Details'] = $this->input->post("txtDegreeDetail");
        $params['Blood_Group'] = $this->input->post("ddlBloodGroup");
        $params['Special'] = ($this->input->post("cbSpecial") == 1) ? "Yes" : "No";
        $params['Present_Work'] = implode(",", $this->input->post("ddlPresentWork"));
        $params['Type_Of_Business'] = $this->input->post("txtBusinessType");
        $params['Business_Company_Name'] = $this->input->post("txtBusinessCompanyName");
        $params['Type_Of_Job'] = $this->input->post("txtJobType");
        $params['Post_Of_Job'] = $this->input->post("txtJobPost");
        $params['Job_Company_Name'] = $this->input->post("txtJobCompanyName");
        $params['Stay_City'] = $this->input->post("txtStayCity");
        $params['Stay_Country'] = $this->input->post("txtStayCountry");
        $params['Janmakshar'] = $this->input->post("ddlJanmakshar");
        $params['Kundali_Melap'] = $this->input->post("ddlMatchJanmakshar");
        // $params['Kudali'] = $this->input->post("txtName");
        $params['Mosal_Grand_Father'] = $this->input->post("txtMosalGrandfatherName");
        $params['Mosal_Great_Grand_Father'] = $this->input->post("txtMosalGreatGrandfatherName");
        $params['Mosal_Grand_Mother'] = $this->input->post("txtMosalGrandmotherName");
        $params['Mosal_Family_Surname'] = $this->input->post("txtMosalFamilySurname");
        $params['Mosal_Native'] = $this->input->post("txtMosalNative");
        $params['Mosal_Religion'] = $this->input->post("txtMosalReligion");
        $params['Vadil_Name'] = $this->input->post("txtResponsibleContactPerson");
        $params['Relation'] = $this->input->post("txtRelation");
        $params['Mobile'] = $this->input->post("txtMobileNumber");
        $params['Is_Whatsapp'] = ($this->input->post("cbWhatsapp") == 1) ? 1 : 0;
        $params['LandLine'] = $this->input->post("txtLandline");
        $params['Landmark_Pfc'] = $this->input->post("txtLandmarkPfc");
        $params['entry_type'] = $entry_type;
        $params['status'] = 0;
        $params['created_on'] = date('Y-m-d H:i:s');

        $table_name = "melap";
        $id = $this->common_model->insert_data($table_name, $params);

        $params = array();
        $params['Candidate_Photo'] = $id . "_1.jpg";
        $params['Candidate_Father_Photo'] = $id . "_2.jpg";
        $params['Candidate_Mother_Photo'] = $id . "_3.jpg";

        if (!empty($_FILES['txtCandidatePhoto']['name']))
        {
            upload_image($_FILES['txtCandidatePhoto'], MELAP_FILES_PATH . "tmp/", $id . "_1.jpg");
        }

        if (!empty($_FILES['txtCandidateFatherPhoto']['name']))
        {
            upload_image($_FILES['txtCandidateFatherPhoto'], MELAP_FILES_PATH . "tmp/", $id . "_2.jpg");
        }

        if (!empty($_FILES['txtCandidateMotherPhoto']['name']))
        {
            upload_image($_FILES['txtCandidateMotherPhoto'], MELAP_FILES_PATH . "tmp/", $id . "_3.jpg");
        }

        $where = array('id' => $id);

        $table_name = "melap";
        $this->common_model->update_records($table_name, $params, $where);

        $this->send_mail_request($entry_type);

        $result['status'] = TRUE;
        $result['current_page'] = "melap";
        $result['message'] = "Request added successfully.";

        echo json_encode($result);
    }

    public function modification_login()
    {
        $data['module'] = 'frontend/melap/modification_login';
        $data['module_title'] = "Melap Modification Request";
        $data['current_page'] = "melap";
        $this->load->view('frontend/index', $data);   
    }

    public function send_otp()
    {
        $pfc_no = $this->session->userdata['PFC_NO'];
        $SN = $this->input->post('SN');

        $melap_details = $this->front_model->get_melap_details($SN);
        
        if (!empty($melap_details))
        {
            $mobile_no = $melap_details->otpmobile;
            $email = $melap_details->otpemail;

            if ($mobile_no == '' && $email == '')
            {
                $data['status'] = false;
                $data['message'] = "Opps. Something went wrong. Mobile and Email do not Exists.";

                echo json_encode($data);

                return;
            }

            $otp = rand(111111, 999999);
            $_SESSION[$SN . '_OTP'] = $otp;

            if ($mobile_no != "")
            {
                $result = send_sms_otp($mobile_no, $otp);
            }
            
            if ($email != '')
            {
                $this->send_mail($email_address, $otp);
            }

            $data['status'] = true;
            $data['mobile_no'] = $mobile_no;
            $data['email_address'] = $email;
            $data['message'] = "OTP Sent on your registered Mobile No and Email Address.";// . $otp;
        }
        else
        {
            $data['status'] = false;
            $data['message'] = "Opps. Something went wrong. SN does not Exists.";
        }

        echo json_encode($data);
    }

    public function send_mail($email_address, $otp)
    {
        $to = $email_address;
        $from_name = "LandmarkLive";
        $from_mail = "info@landmarklive.in";
        $replyto = $from_mail;
        $uid = md5(uniqid(time()));
        $subject = "Landmark OTP Received!!";
        $message = $otp . " is the One Time Password (OTP) for successful registration.";

        $header = "From: " . $from_name . " <" . $from_mail . ">\r\n";
        // $header .= "Bcc: " . 'kkmshah@gmail.com' . "\r\n";
        $header .= "Reply-To: " . $replyto . "\r\n";
        $header .= "MIME-Version: 1.0\r\n";
        $header .= "Content-Type: text/plain; boundary=\"" . $uid . "\"\r\n\r\n";
                
        $retval = mail($to, $subject, $message, $header);
    }

    public function verify_otp()
    {
        $SN = $this->input->post('SN');
        $otp = $this->input->post('otp');

        if ($otp != '' && $otp == $this->session->userdata[$SN . '_OTP'])
        {
            if (is_request_exists_for_melap($SN) > 0)
            {
                $data['status'] = false;
                $data['message'] = "Request already exists for the No " . $SN;
            }
            else
            {
                $_SESSION['SN_MOD'] = $SN;

                $data['status'] = true;
                $data['message'] = "Logged in successfully";
            }
        }
        else
        {
            $data['status'] = false;
            $data['message'] = "Incorrect OTP!";
        }

        echo json_encode($data);
    }

    public function modification_form()
    {
        $SN = $this->session->userdata['SN_MOD'];

        if ($SN != '')
        {
            $details = $this->front_model->get_melap_details($SN);
            if ($details->Candidate_Photo != '')
            {
                $details->Candidate_Photo_Url = MELAP_FILES_URL . $details->Candidate_Photo;
            }

            if ($details->Candidate_Father_Photo != '')
            {
                $details->Candidate_Father_Photo_Url = MELAP_FILES_URL . $details->Candidate_Father_Photo;
            }

            if ($details->Candidate_Mother_Photo != '')
            {
                $details->Candidate_Mother_Photo_Url = MELAP_FILES_URL . $details->Candidate_Mother_Photo;
            }

            $data['details'] = $details;
            $data['module'] = 'frontend/melap/modification_form';
            $data['module_title'] = "Melap Modification Form";
            $data['current_page'] = "melap";
            $data['genders'] = ['Boy','Girl'];
            $data['family_surnames'] = get_all_family_surnames();
            $data['vatanis'] = get_all_vatani();
            $data['sampradays'] = get_all_sampraday();
            $data['gachchhs'] = get_all_gachchh();
            $data['heights'] = get_heights();
            $data['marital_status'] = ['Unmarried', 'Engagement Break', 'Divorce', 'Widower', 'Widow'];
            $data['foods'] = ['Strictly Jain', 'Regular', 'Chaturmas Jain'];
            $data['degrees'] = ['Post Graduate', 'Graduate', 'HSC (12th Std)', 'SSC (10th Std)', 'Below SSC'];
            $data['blood_groups'] = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-', "Don't Know"];
            $data['present_works'] = ['Business', 'Job', 'Gruhkarya', 'Study', 'Other'];
            $this->load->view('frontend/index', $data);
        }
    }

    public function submit_modification_form()
    {
        $entry_type = "Modification";

        $SN = $this->input->post("txtSN");
        $details = $this->front_model->get_melap_details($SN);

        $params = array();
        $params['SN'] = $SN;
        $params['Sex'] = $this->input->post("ddlGender");
        $params['Candidate_Name'] = $this->input->post("txtName");
        $params['Family_Surname'] = $this->input->post("txtFamilySurname");
        $params['Postal_Surname'] = $this->input->post("txtPostalSurname");
        $params['Father_Name'] = $this->input->post("txtFatherName");
        $params['Mother_Name'] = $this->input->post("txtMotherName");
        $params['Grand_Father'] = $this->input->post("txtGrandFatherName");
        $params['Great_Grand_Father'] = $this->input->post("txtGreatGrandFatherName");
        $params['Grand_Mother'] = $this->input->post("txtGrandMotherName");
        $params['No_Of_Brothers'] = $this->input->post("ddlBrothers");
        $params['No_Of_Sisters'] = $this->input->post("ddlSisters");
        $params['Native_Place'] = $this->input->post("ddlNative");
        $params['Gachchh'] = $this->input->post("ddlGachchh");
        $params['Date_Of_Birth'] = convert_date_ymd($this->input->post("txtBirthDate"));
        $params['Height'] = $this->input->post("ddlHeight");
        $params['Maritial_Status'] = $this->input->post("ddlMaritalStatus");
        $params['Food'] = $this->input->post("ddlFood");
        $params['Study_Running'] = $this->input->post("txtStudyDetail");
        $params['Degree'] = $this->input->post("ddlDegree");
        $params['Degree_Details'] = $this->input->post("txtDegreeDetail");
        $params['Blood_Group'] = $this->input->post("ddlBloodGroup");
        $params['Special'] = ($this->input->post("cbSpecial") == 1) ? "Yes" : "No";
        $params['Present_Work'] = implode(",", $this->input->post("ddlPresentWork"));
        $params['Type_Of_Business'] = $this->input->post("txtBusinessType");
        $params['Business_Company_Name'] = $this->input->post("txtBusinessCompanyName");
        $params['Type_Of_Job'] = $this->input->post("txtJobType");
        $params['Post_Of_Job'] = $this->input->post("txtJobPost");
        $params['Job_Company_Name'] = $this->input->post("txtJobCompanyName");
        $params['Stay_City'] = $this->input->post("txtStayCity");
        $params['Stay_Country'] = $this->input->post("txtStayCountry");
        $params['Janmakshar'] = $this->input->post("ddlJanmakshar");
        $params['Kundali_Melap'] = $this->input->post("ddlMatchJanmakshar");
        // $params['Kudali'] = $this->input->post("txtName");
        $params['Mosal_Grand_Father'] = $this->input->post("txtMosalGrandfatherName");
        $params['Mosal_Great_Grand_Father'] = $this->input->post("txtMosalGreatGrandfatherName");
        $params['Mosal_Grand_Mother'] = $this->input->post("txtMosalGrandmotherName");
        $params['Mosal_Family_Surname'] = $this->input->post("txtMosalFamilySurname");
        $params['Mosal_Native'] = $this->input->post("txtMosalNative");
        $params['Mosal_Religion'] = $this->input->post("txtMosalReligion");
        $params['Vadil_Name'] = $this->input->post("txtResponsibleContactPerson");
        $params['Relation'] = $this->input->post("txtRelation");
        $params['Mobile'] = $this->input->post("txtMobileNumber");
        $params['Is_Whatsapp'] = ($this->input->post("cbWhatsapp") == 1) ? 1 : 0;
        $params['LandLine'] = $this->input->post("txtLandline");
        $params['Landmark_Pfc'] = $this->input->post("txtLandmarkPfc");
        $params['entry_type'] = $entry_type;
        $params['otpmobile'] = $details->otpmobile;
        $params['otpemail'] = $details->otpemail;
        $params['status'] = 0;
        $params['created_on'] = date('Y-m-d H:i:s');

        $table_name = "melap";
        $id = $this->common_model->insert_data($table_name, $params);

        $params = array();

        if (!empty($_FILES['txtCandidatePhoto']['name']))
        {
            upload_image($_FILES['txtCandidatePhoto'], MELAP_FILES_PATH . "tmp/", $id . "_1.jpg");
            $params['Candidate_Photo'] = $id . "_1.jpg";
        }

        if (!empty($_FILES['txtCandidateFatherPhoto']['name']))
        {
            upload_image($_FILES['txtCandidateFatherPhoto'], MELAP_FILES_PATH . "tmp/", $id . "_2.jpg");
            $params['Candidate_Father_Photo'] = $id . "_2.jpg";
        }

        if (!empty($_FILES['txtCandidateMotherPhoto']['name']))
        {
            upload_image($_FILES['txtCandidateMotherPhoto'], MELAP_FILES_PATH . "tmp/", $id . "_3.jpg");
            $params['Candidate_Mother_Photo'] = $id . "_3.jpg";
        }

        if (!empty($_FILES['txtCandidatePhoto']['name']) || !empty($_FILES['txtCandidateFatherPhoto']['name']) || !empty($_FILES['txtCandidateMotherPhoto']['name']))
        {
            $where = array('id' => $id);

            $table_name = "melap";
            $this->common_model->update_records($table_name, $params, $where);
        }

        $this->send_mail_request($entry_type, $SN);

        $result['status'] = TRUE;
        $result['current_page'] = "melap";
        $result['message'] = "Modification Request added successfully.";

        echo json_encode($result);
    }

    public function send_mail_request($entry_type, $SN = '')
    {
        $to = "bharat_jogani@yahoo.in";
        $from_name = "LandmarkLive";
        $from_mail = "info@landmarklive.in";
        $replyto = $from_mail;
        $uid = md5(uniqid(time()));
        $subject = "Landmark New Melap Request!!";
        $message = "New Melap Request entry has been received.";

        if ($entry_type == 'Modification')
        {
            $subject = "Landmark Melap Modification Request!!";
            $message = "Melap Modification Request for SN " . $SN . " has been received.";
        }

        $header = "From: " . $from_name . " <" . $from_mail . ">\r\n";
        // $header .= "Bcc: " . 'kkmshah@gmail.com' . "\r\n";
        $header .= "Reply-To: " . $replyto . "\r\n";
        $header .= "MIME-Version: 1.0\r\n";
        $header .= "Content-Type: text/plain; boundary=\"" . $uid . "\"\r\n\r\n";
                
        $retval = mail($to, $subject, $message, $header);

        return $retval;
    }
}
