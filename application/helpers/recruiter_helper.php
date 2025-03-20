<?php

function add($data)
{
    $CI = &get_instance();
    $CI->load->model('Api_Model', 'api_model');

    $params = array();
    $table_name = "tbl_recruiter";

    if ($data->is_add)
    {
        // check if same company name is already registerd
        $company_name = $data->company_name;
        $mobile_no = $data->mobile_no;
        $company_is_exists = $CI->api_model->is_recruiter_company_exists($company_name, $mobile_no);
        if (empty($company_is_exists))
        {
            $params['username'] = $data->username;
            $params['password'] = $data->password;
            $params['company_name'] = $company_name;
            $params['employer_name'] = $data->employer_name;
            $params['address'] = $data->address;
            $params['sector_id'] = $data->sector_id;
            $params['sector_name'] = $data->sector_name;
            $params['landline_no'] = $data->landline_no;
            $params['mobile_no'] = $mobile_no;
            $params['email'] = $data->email;
            $params['is_from'] = $data->is_from;
            $params['created_date'] = date('Y-m-d H:i:s');

            $recruiter_id = $CI->common_model->insert_data($table_name, $params);
            $result['status'] = true;
            $result['message'] = "Your request for profile has been sent to admin for approval.";
        }
        else
        {
            $result['status'] = false;
            $result['message'] = "Recruiter with the same company name associated with same mobile no is already registerd.. Kindly contact admin to register yourself";
        }
    }
    else
    {
        $params['company_name'] = $data->company_name;
        $params['employer_name'] = $data->employer_name;
        $params['address'] = $data->address;
        $params['sector_id'] = $data->sector_id;
        $params['sector_name'] = $data->sector_name;
        $params['mobile_no'] = $data->mobile_no;
        $params['landline_no'] = $data->landline_no;
        $params['email'] = $data->email;
        $params['updated_date'] = date('Y-m-d H:i:s');

        $where = array("id" => $data->recruiter_id);
        $recruiter_id = $CI->common_model->update_records($table_name, $params, $where);
        $result['status'] = true;
        $result['message'] = "Your request for profile has been updated.";
    }
    return $result;
}

function post_job($data)
{
    $CI = &get_instance();
    $CI->load->model('Api_Model', 'api_model');

    $params = array();
    $table_name = "tbl_post_job";


    if ($data->is_add)
    {
        $params['recruiter_id'] = $data->recruiter_id;
        $params['designation'] = $data->designation;
        $params['work_profile'] = $data->work_profile;
        $params['qualification'] = $data->qualification;
        $params['exp_month'] = $data->exp_month;
        $params['exp_year'] = $data->exp_year;
        $params['required'] = $data->required;
        $params['salary_offered'] = $data->salary_offered;
        $params['contact_person'] = $data->contact_person;
        $params['is_from'] = $data->is_from;
        $params['created_date'] = date('Y-m-d H:i:s');

        $recruiter_id = $CI->common_model->insert_data($table_name, $params);
        $result['status'] = true;
        $result['message'] = "Your job requirement successfully added to system";
    }
    else
    {
        $params['designation'] = $data->designation;
        $params['work_profile'] = $data->work_profile;
        $params['qualification'] = $data->qualification;
        $params['exp_month'] = $data->exp_month;
        $params['exp_year'] = $data->exp_year;
        $params['required'] = $data->required;
        $params['salary_offered'] = $data->salary_offered;
        $params['contact_person'] = $data->contact_person;
        $params['updated_date'] = date('Y-m-d H:i:s');

        $where = array("id" => $data->job_id);
        $recruiter_id = $CI->common_model->update_records($table_name, $params, $where);

        $result['status'] = true;
        $result['message'] = "Your job requirement successfully updated to system";
    }
    return $result;
}

function login($username, $password)
{
    $CI = &get_instance();
    $CI->load->model('Api_Model', 'api_model');

    $login_details = $CI->api_model->recruiter_login($username, $password);


    if (!empty($login_details))
    {
        if ($login_details->is_approved)
        {
            $result['status'] = true;
            $result['message'] = "Successfully logged in to system.";
            $result['data'] = $login_details;
        }
        else
        {
            $result['status'] = FALSE;
            $result['message'] = "Looks like admin has not approved your profile yet.";
            $result['data'] = $login_details;
        }
    }
    else
    {
        $result['status'] = FALSE;
        $result['message'] = "Sorry looks like either username or password is wrong.";
        $result['data'] = $login_details;
    }
    return $result;
}

function get_profile($recruiter_id)
{
    $CI = &get_instance();
    $CI->load->model('Api_Model', 'api_model');
    $request = $CI->api_model->get_recruiter_profile($recruiter_id);
    if (!empty($request))
    {
        $result['status'] = true;
        $result['message'] = "Profile details data successfully received.";
        $result['data'] = $request;
    }
    else
    {
        $result['status'] = false;
        $result['message'] = "Looks like there is no profile details available. ";
        $result['data'] = $request;
    }
    return $result;
}

function get_posted_jobs($recruiter_id)
{
    $CI = &get_instance();
    $CI->load->model('Api_Model', 'api_model');
    $jobs = $CI->api_model->get_posted_jobs($recruiter_id);
    if (!empty($jobs))
    {
        $cnt = 0;
        foreach ($jobs as $job)
        {

            if ($job->recruiter_id == $recruiter_id)
            {
                $jobs[$cnt]->can_edit = true;
            }
            else
            {
                $jobs[$cnt]->can_edit = false;
            }
            $jobs[$cnt]->recruiter_id = $job->recruiter_id;
            $jobs[$cnt]->company_name = $job->company_name;
            $jobs[$cnt]->landline_no = $job->landline_no;
            $jobs[$cnt]->designation = $job->designation;
            $jobs[$cnt]->work_profile = $job->work_profile;
            $jobs[$cnt]->qualification = $job->qualification;
            $jobs[$cnt]->exp_month = $job->exp_month;
            $jobs[$cnt]->exp_year = $job->exp_year;
            $jobs[$cnt]->required = $job->required;
            $jobs[$cnt]->salary_offered = $job->salary_offered;
            $jobs[$cnt]->contact_person = $job->contact_person;


            $cnt++;
        }
        $result['status'] = true;
        $result['message'] = "Data successfully received";
        $result['data'] = $jobs;
    }
    else
    {
        $result['status'] = false;
        $result['message'] = "Looks like no job posted yet";
        $result['data'] = $jobs;
    }
    return $result;
}

function get_posted_job_details($job_id, $recruiter_id = 0)
{
    $CI = &get_instance();
    $CI->load->model('Api_Model', 'api_model');
    $request = $CI->api_model->get_posted_job_details($job_id, $recruiter_id);
    if (!empty($request))
    {
        $result['status'] = true;
        $result['message'] = "Data successfully received";
        $result['data'] = $request;
    }
    else
    {
        $result['status'] = false;
        $result['message'] = "Looks like there is no job details available. ";
        $result['data'] = $request;
    }
    return $result;
}

function get_recruiter_profiles($cname = 0, $sector_id = 0)
{
    $CI = &get_instance();
    $CI->load->model('Api_Model', 'api_model');
    $request = $CI->api_model->get_recruiter_profiles($cname, $sector_id);
    if (!empty($request))
    {
        $result['status'] = true;
        $result['message'] = "Data successfully received";
        $result['data'] = $request;
    }
    else
    {
        $result['status'] = false;
        $result['message'] = "Looks like there is no job details available. ";
        $result['data'] = $request;
    }
    return $result;
}

function get_sectors()
{
    $CI = &get_instance();
    $CI->load->model('Api_Model', 'api_model');
    $request = $CI->api_model->get_sectors();
    if (!empty($request))
    {
        $result['status'] = true;
        $result['message'] = "Data successfully received";
        $result['data'] = $request;
    }
    else
    {
        $result['status'] = false;
        $result['message'] = "Looks like there is no sectors available yet. ";
        $result['data'] = $request;
    }
    return $result;
}

function delete($id)
{
    $CI = &get_instance();
    $params = array('is_deleted' => 1);
    $where = array('id' => $id);
    $table_name = "tbl_post_job";
    $id = $CI->common_model->update_records($table_name, $params, $where);
    $data['status'] = TRUE;
    $data['message'] = "Posted job deleted successfully";

    return $data;
}

function registers($data)
{
    $CI = &get_instance();
    $params = array();
    $params['name'] = $data->name;
    $params['native'] = $data->native;
    $params['age'] = $data->age;
    $params['gender'] = $data->gender;
    $params['city'] = $data->city;
    $params['mobile'] = $data->mobile;
    $params['email'] = $data->email;
    $params['device_type'] = $data->device_type;

    $params['device_id'] = $data->device_id;
    $params['created_date'] = date('Y-m-d H:i:s');
    $table_name = "tbl_registered_recruiters";
    $id = $CI->common_model->insert_data($table_name, $params);

    $result['status'] = true;
    $result['message'] = "New registration for recruitment successfully done.";
    return $result;
}

function registered_login($mobile_no, $device_id)
{
    $CI = &get_instance();
    $CI->load->model('Api_Model', 'api_model');
    $login = $CI->api_model->registered_login($mobile_no, $device_id);

    if (empty($login))
    {
        $result['status'] = TRUE;
        $result['message'] = "Not registered for recruitment access";
    }
    else
    {
        if ($login->is_blocked)
        {
            $result['status'] = FALSE;
            $result['message'] = "Sorry, looks like admin has blocked you. Kindly contact Admin";
        }
        else
        {
            $result['status'] = TRUE;
            $result['message'] = "Congratulations you can access the app";

            $params = array();
            $params['user_id'] = $login->id;
            $params['login_datetime'] = date('Y-m-d H:i:s');
            $table_name = "tbl_recruiter_login_activity";
            $id = $CI->common_model->insert_data($table_name, $params);
        }
    }
    return $result;
}
