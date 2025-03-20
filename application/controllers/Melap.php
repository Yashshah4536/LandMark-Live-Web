<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Melap extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $data['module'] = 'melap/index';
        $data['current_page'] = "melap_tasks";
        $data['page_title'] = CLIENT_NAME . " - Tasks";
        $this->load->view('index', $data);
    }

    public function pending_tasks()
    {
        $data['module'] = 'melap/pending_tasks';
        $data['current_page'] = "melap_tasks";
        $data['module_title'] = "Pending Tasks";
        $data['page_title'] = CLIENT_NAME . " - Pending Tasks";
        $this->load->view('index', $data);
    }

    public function lists_pending_tasks()
    {
        $data = $this->landmark_model->get_melap_pending_tasks();

        $result['status'] = TRUE;
        $result['current_page'] = "melap_tasks";
        $result['data'] = $data;

        echo json_encode($result);
    }

    public function approved_tasks()
    {
        $data['module'] = 'melap/approved_tasks';
        $data['current_page'] = "melap_tasks";
        $data['module_title'] = "Approved Tasks";
        $data['page_title'] = CLIENT_NAME . " - Approved Tasks";
        $this->load->view('index', $data);
    }

    public function lists_approved_tasks()
    {
        $active = $this->input->post('active');
        $data = $this->landmark_model->get_melap_approved_tasks($active);

        $result['status'] = TRUE;
        $result['current_page'] = "melap_tasks";
        $result['data'] = $data;

        echo json_encode($result);
    }

    public function rejected_tasks()
    {
        $data['module'] = 'melap/rejected_tasks';
        $data['current_page'] = "melap_tasks";
        $data['module_title'] = "Rejected Tasks";
        $data['page_title'] = CLIENT_NAME . " - Rejected Tasks";
        $this->load->view('index', $data);
    }

    public function lists_rejected_tasks()
    {
        $data = $this->landmark_model->get_melap_rejected_tasks();

        $result['status'] = TRUE;
        $result['current_page'] = "melap_tasks";
        $result['data'] = $data;

        echo json_encode($result);
    }

    public function change_active()
    {
        $SN = $this->input->post('SN');
        $is_active = $this->input->post('Is_Active');

        $params = array();
        $params['Is_Active'] = $is_active;
        $params['Disactive_Date'] = NULL;

        if ($is_active == 0)
        {
            $params['Disactive_Date'] = date('Y-m-d');
        }

        $where = array('SN' => $SN);

        $table_name = "melap_import";
        $this->common_model->update_records($table_name, $params, $where);

        $result['status'] = true;
        $result['message'] = $is_active == 1 ? "Candidate activated successfully." : "Candidate deactivated successfully.";

        echo json_encode($result);
    }

    public function edit_approved($id)
    {
        $details = $this->landmark_model->get_melap_details($id);

        if ($details->Candidate_Photo != '')
        {
            $details->Candidate_Photo_Url = MELAP_FILES_URL . 'tmp/' . $details->Candidate_Photo;
        }

        if ($details->Candidate_Father_Photo != '')
        {
            $details->Candidate_Father_Photo_Url = MELAP_FILES_URL . 'tmp/' . $details->Candidate_Father_Photo;
        }

        if ($details->Candidate_Mother_Photo != '')
        {
            $details->Candidate_Mother_Photo_Url = MELAP_FILES_URL . 'tmp/' . $details->Candidate_Mother_Photo;
        }

        $data['details'] = $details;
        $data['module'] = 'melap/edit_approved';
        $data['module_title'] = "Edit Melap Details";
        $data['current_page'] = "melap_tasks";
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
        $this->load->view('index', $data);
    }

    public function manage_update()
    {
        $SN = $this->input->post("txtSN");

        $params = array();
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
        $params['otpmobile'] = $this->input->post("txtOTPMobile");
        $params['otpemail'] = $this->input->post("txtOTPEmail");
        $params['Remark'] = $this->input->post("txtRemarks");
        $params['Is_Active'] = $this->input->post("ddlActive");
        $params['Disactive_Date'] = NULL;
        $params['updated_on'] = date('Y-m-d H:i:s');

        if ($params['Is_Active'] == 0)
        {
            $params['Disactive_Date'] = date('Y-m-d');
        }

        if (!empty($_FILES['txtCandidatePhoto']['name']))
        {
            upload_image($_FILES['txtCandidatePhoto'], MELAP_FILES_PATH, $SN . "_1.jpg");
            $params['Candidate_Photo'] = $SN . "_1.jpg";
        }

        if (!empty($_FILES['txtCandidateFatherPhoto']['name']))
        {
            upload_image($_FILES['txtCandidateFatherPhoto'], MELAP_FILES_PATH, $SN . "_2.jpg");
            $params['Candidate_Father_Photo'] = $SN . "_2.jpg";
        }

        if (!empty($_FILES['txtCandidateMotherPhoto']['name']))
        {
            upload_image($_FILES['txtCandidateMotherPhoto'], MELAP_FILES_PATH, $SN . "_3.jpg");
            $params['Candidate_Mother_Photo'] = $SN . "_3.jpg";
        }

        $where = array('SN' => $SN);

        $table_name = "melap_import";
        $this->common_model->update_records($table_name, $params, $where);

        $result['status'] = TRUE;
        $result['current_page'] = "melap_tasks";
        $result['message'] = "Melap details updated successfully.";

        echo json_encode($result);
    }

    public function test_melap($id)
    {
        $task_details = $this->landmark_model->get_melap_task($id);
        $details = $this->landmark_model->get_melap_details($task_details->SN);

        $task_array = (Array) $task_details;
        $details_array = (Array) $details;

        // $details_unique = array_diff_assoc($details_array, $task_array);
        $details_unique = array_diff_assoc($task_array, $details_array);

        echo "<br/><br/>APPROVED details:<br/><br/>";
        print_r($details);
        echo "<br/><br/>TASK details:<br/><br/>";
        print_r($task_details);
        echo "<br/><br/>Fields unique to details:<br/><br/>";
        print_r($details_unique);
    }

    public function edit($id)
    {
        $task_details = $this->landmark_model->get_melap_task($id);
        $details = $this->landmark_model->get_melap_details($task_details->SN);

        if ($task_details->Candidate_Photo != '')
        {
            $task_details->Candidate_Photo_Url = MELAP_FILES_URL . 'tmp/' . $task_details->Candidate_Photo;
        }

        if ($task_details->Candidate_Father_Photo != '')
        {
            $task_details->Candidate_Father_Photo_Url = MELAP_FILES_URL . 'tmp/' . $task_details->Candidate_Father_Photo;
        }

        if ($task_details->Candidate_Mother_Photo != '')
        {
            $task_details->Candidate_Mother_Photo_Url = MELAP_FILES_URL . 'tmp/' . $task_details->Candidate_Mother_Photo;
        }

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

        $similar_data = $this->landmark_model->get_similar_melap_data($task_details->Candidate_Name, $task_details->Date_Of_Birth);

        foreach ($similar_data as $detail)
        {
            if ($detail->Candidate_Photo != '')
            {
                if (file_exists(MELAP_FILES_PATH . $detail->Candidate_Photo))
                    $detail->Candidate_Photo_Url = MELAP_FILES_URL . $detail->Candidate_Photo;
                else
                    $detail->Candidate_Photo_Url = MELAP_FILES_URL . 'no_user.jpg';
            }
        }

        $data['m_details'] = $details;
        $data['details'] = $task_details;
        $data['similar_data'] = $similar_data;
        $data['module'] = 'melap/edit';
        $data['module_title'] = "Edit Melap Task";
        $data['current_page'] = "melap_tasks";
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
        $this->load->view('index', $data);
    }

    public function approve_new_task()
    {
        $id = $this->input->post("txtId");

        $params = array();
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
        $params['otpmobile'] = $this->input->post("txtOTPMobile");
        $params['otpemail'] = $this->input->post("txtOTPEmail");
        $params['Remark'] = $this->input->post("txtRemarks");
        $params['updated_on'] = date('Y-m-d H:i:s');

        $table_name = "melap_import";
        $SN = $this->common_model->insert_data($table_name, $params);

        $params = array();

        if (!empty($_FILES['txtCandidatePhoto']['name']))
        {
            upload_image($_FILES['txtCandidatePhoto'], MELAP_FILES_PATH, $SN . "_1.jpg");
            $params['Candidate_Photo'] = $SN . "_1.jpg";
        }

        if (!empty($_FILES['txtCandidateFatherPhoto']['name']))
        {
            upload_image($_FILES['txtCandidateFatherPhoto'], MELAP_FILES_PATH, $SN . "_2.jpg");
            $params['Candidate_Father_Photo'] = $SN . "_2.jpg";
        }

        if (!empty($_FILES['txtCandidateMotherPhoto']['name']))
        {
            upload_image($_FILES['txtCandidateMotherPhoto'], MELAP_FILES_PATH, $SN . "_3.jpg");
            $params['Candidate_Mother_Photo'] = $SN . "_3.jpg";
        }

        $details = $this->landmark_model->get_melap_task($id);
        if ($details->Candidate_Photo != '')
        {
            copy(MELAP_FILES_PATH . 'tmp/' . $details->Candidate_Photo, MELAP_FILES_PATH . $SN . "_1.jpg");
            $params['Candidate_Photo'] = $SN . "_1.jpg";
        }

        if ($details->Candidate_Father_Photo != '')
        {
            copy(MELAP_FILES_PATH . 'tmp/' . $details->Candidate_Father_Photo, MELAP_FILES_PATH . $SN . "_2.jpg");
            $params['Candidate_Father_Photo'] = $SN . "_2.jpg";
        }

        if ($details->Candidate_Mother_Photo != '')
        {
            copy(MELAP_FILES_PATH . 'tmp/' . $details->Candidate_Mother_Photo, MELAP_FILES_PATH . $SN . "_3.jpg");
            $params['Candidate_Mother_Photo'] = $SN . "_3.jpg";
        }

        if (!empty($_FILES['txtCandidatePhoto']['name']) || !empty($_FILES['txtCandidateFatherPhoto']['name']) || !empty($_FILES['txtCandidateMotherPhoto']['name']) || $details->Candidate_Photo != '' || $details->Candidate_Father_Photo != '' || $details->Candidate_Mother_Photo != '')
        {
            $where = array('SN' => $SN);

            $table_name = "melap_import";
            $this->common_model->update_records($table_name, $params, $where);
        }

        $params = array();
        $params['status'] = 1;
        $params['Remark'] = $this->input->post("txtRemarks");

        $table_name = "melap";

        $where = array("id" => $id);
        $this->common_model->update_records($table_name, $params, $where);

        $result['status'] = TRUE;
        $result['current_page'] = "melap_tasks";
        $result['message'] = "New Melap Request approved successfully.";

        echo json_encode($result);
    }

    public function reject_new_task()
    {
        $id = $this->input->post("txtId");

        $params = array();
        $params['status'] = 2;
        $params['Remark'] = $this->input->post("txtRemarks");

        $table_name = "melap";

        $where = array("id" => $id);
        $this->common_model->update_records($table_name, $params, $where);

        $result['status'] = TRUE;
        $result['current_page'] = "melap_tasks";
        $result['message'] = "New Melap Request rejected successfully.";

        echo json_encode($result);
    }

    public function approve_modification_task()
    {
        $id = $this->input->post("txtId");
        $SN = $this->input->post("txtSN");

        $params = array();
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
        $params['otpmobile'] = $this->input->post("txtOTPMobile");
        $params['otpemail'] = $this->input->post("txtOTPEmail");
        $params['Remark'] = $this->input->post("txtRemarks");
        $params['updated_on'] = date('Y-m-d H:i:s');

        $table_name = "melap_import";

        $where = array("SN" => $SN);
        $this->common_model->update_records($table_name, $params, $where);

        $params = array();

        if (!empty($_FILES['txtCandidatePhoto']['name']))
        {
            upload_image($_FILES['txtCandidatePhoto'], MELAP_FILES_PATH, $SN . "_1.jpg");
            $params['Candidate_Photo'] = $SN . "_1.jpg";
        }

        if (!empty($_FILES['txtCandidateFatherPhoto']['name']))
        {
            upload_image($_FILES['txtCandidateFatherPhoto'], MELAP_FILES_PATH, $SN . "_2.jpg");
            $params['Candidate_Father_Photo'] = $SN . "_2.jpg";
        }

        if (!empty($_FILES['txtCandidateMotherPhoto']['name']))
        {
            upload_image($_FILES['txtCandidateMotherPhoto'], MELAP_FILES_PATH, $SN . "_3.jpg");
            $params['Candidate_Mother_Photo'] = $SN . "_3.jpg";
        }

        $details = $this->landmark_model->get_melap_task($id);
        if ($details->Candidate_Photo != '')
        {
            copy(MELAP_FILES_PATH . 'tmp/' . $details->Candidate_Photo, MELAP_FILES_PATH . $SN . "_1.jpg");
            $params['Candidate_Photo'] = $SN . "_1.jpg";
        }

        if ($details->Candidate_Father_Photo != '')
        {
            copy(MELAP_FILES_PATH . 'tmp/' . $details->Candidate_Father_Photo, MELAP_FILES_PATH . $SN . "_2.jpg");
            $params['Candidate_Father_Photo'] = $SN . "_2.jpg";
        }

        if ($details->Candidate_Mother_Photo != '')
        {
            copy(MELAP_FILES_PATH . 'tmp/' . $details->Candidate_Mother_Photo, MELAP_FILES_PATH . $SN . "_3.jpg");
            $params['Candidate_Mother_Photo'] = $SN . "_3.jpg";
        }

        if (!empty($_FILES['txtCandidatePhoto']['name']) || !empty($_FILES['txtCandidateFatherPhoto']['name']) || !empty($_FILES['txtCandidateMotherPhoto']['name']) || $details->Candidate_Photo != '' || $details->Candidate_Father_Photo != '' || $details->Candidate_Mother_Photo != '')
        {
            $where = array('SN' => $SN);

            $table_name = "melap_import";
            $this->common_model->update_records($table_name, $params, $where);
        }

        $params = array();
        $params['status'] = 1;
        $params['Remark'] = $this->input->post("txtRemarks");

        $table_name = "melap";

        $where = array("id" => $id);
        $this->common_model->update_records($table_name, $params, $where);

        $result['status'] = TRUE;
        $result['current_page'] = "melap_tasks";
        $result['message'] = "Modification Request approved successfully.";

        echo json_encode($result);
    }

    public function reject_modification_task()
    {
        $id = $this->input->post("txtId");
        $SN = $this->input->post("txtSN");

        $params = array();
        $params['status'] = 2;
        $params['Remark'] = $this->input->post("txtRemarks");

        $table_name = "melap";

        $where = array("id" => $id);
        $this->common_model->update_records($table_name, $params, $where);

        $result['status'] = TRUE;
        $result['current_page'] = "melap_tasks";
        $result['message'] = "Modification Request rejected successfully.";

        echo json_encode($result);
    }

    public function view_details($id)
    {
        $details = $this->landmark_model->get_melap_details($id);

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

        $data['details'] = $details;
        $data['module'] = 'melap/view';
        $data['module_title'] = "Melap Details";
        $data['current_page'] = "melap_tasks";
        $data['page_title'] = CLIENT_NAME . " - Melap Details";
        $this->load->view('index', $data);
    }
}
