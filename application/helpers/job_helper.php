<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

function add($data)
{
    $CI = &get_instance();
    $CI->load->model('Api_Model', 'api_model');
    $CI->load->model('Cron_Model', 'cron_model');
    $filename = '';

    if ($data->is_add)
    {
        $member_id = $CI->cron_model->get_member_id($data->name, $data->pfc_no);
        // check if the member name request for same pfc is present or no. 
        $job_profile_id = $CI->api_model->check_job_profile($data->pfc_no, $member_id);
        if (empty($job_profile_id))
        {
            
            if ($member_id > 0)
            {
                $params = array();
                $params['pfc_no'] = $data->pfc_no;
                $params['name'] = $member_id;
                $params['birthdate'] = convert_date_ymd($data->birthdate);
                $params['gender'] = $data->gender;
                $params['address'] = $data->address;
                $params['mobile_no'] = $data->mobile_no;
                $params['landline_no'] = $data->landline_no;
                $params['email'] = $data->email;
                $params['edu_details'] = $data->edu_details;
                $params['hobbies'] = $data->hobbies;
                $params['experience'] = $data->experience;
                $params['profile'] = $data->profile;
                $params['exp_from'] = convert_date_ymd($data->exp_from);
                $params['exp_to'] = convert_date_ymd($data->exp_to);
                $params['sector_id'] = $data->sector_id;
                $params['sector_name'] = $data->sector_name;
                $params['company_name'] = $data->company_name;
                $params['designation'] = $data->designation;
                $params['job_profile'] = $data->job_profile;
                $params['core_competence'] = $data->core_competence;
                $params['profile_pic_url'] = $data->profile_pic_url;
                $params['created_date'] = date('Y-m-d H:i:s');
                $table_name = "tbl_jobs";
                $job_id = $CI->common_model->insert_data($table_name, $params);

                foreach ($data->skills as $skill)
                {
                    $params = array();
                    $params['job_id'] = $job_id;
                    $params['skill_id'] = $skill->id;

                    $table_name = "tbl_jobs_skills";
                    $skill_id = $CI->common_model->insert_data($table_name, $params);
                }

                foreach ($data->languages as $language)
                {
                    $params = array();
                    $params['job_id'] = $job_id;
                    $params['language_id'] = $language->id;

                    $table_name = "tbl_jobs_languages";
                    $language_id = $CI->common_model->insert_data($table_name, $params);
                }
                $result['status'] = true;
                $result['message'] = "Your request for Job has beed added to system.";
            }
            else
            {
                $result['status'] = false;
                $result['message'] = "Looks like something went, please contact admin";
            }
        }
        else
        {
            $result['status'] = false;
            $result['message'] = "Looks like you have already created profile for the same member.";
        }
    }
    else
    {
        $job_profile_id = $data->job_profile_id;
        $params = array();
        $params['landline_no'] = $data->landline_no;
        $params['edu_details'] = $data->edu_details;
        $params['hobbies'] = $data->hobbies;
        $params['experience'] = $data->experience;
        $params['profile'] = $data->profile;
        $params['sector_id'] = $data->sector_id;
        $params['sector_name'] = $data->sector_name;
        $params['exp_from'] = $data->exp_from;
        $params['exp_to'] = $data->exp_to;
        $params['company_name'] = $data->company_name;
        $params['designation'] = $data->designation;
        $params['job_profile'] = $data->job_profile;
        $params['core_competence'] = $data->core_competence;
        $params['profile_pic_url'] = $data->profile_pic_url;
        $params['updated_date'] = date('Y-m-d H:i:s');
        $where = array("id" => $job_profile_id);
        $table_name = "tbl_jobs";
        $job_id = $CI->common_model->update_records($table_name, $params, $where);

        // delete existing 

        $CI->api_model->delete_job_details($job_profile_id);
        foreach ($data->skills as $skill)
        {
            $params = array();
            $params['job_id'] = $job_profile_id;
            $params['skill_id'] = $skill->id;

            $table_name = "tbl_jobs_skills";
            $skill_id = $CI->common_model->insert_data($table_name, $params);
        }

        foreach ($data->languages as $language)
        {
            $params = array();
            $params['job_id'] = $job_profile_id;
            $params['language_id'] = $language->id;

            $table_name = "tbl_jobs_languages";
            $language_id = $CI->common_model->insert_data($table_name, $params);
        }
        $result['status'] = true;
        $result['message'] = "Your request for Job has beed added to system.";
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

function get_soft_skills()
{
    $CI = &get_instance();
    $CI->load->model('Api_Model', 'api_model');
    $request = $CI->api_model->get_soft_skills();
    if (!empty($request))
    {
        $result['status'] = true;
        $result['message'] = "Data successfully received";
        $result['data'] = $request;
    }
    else
    {
        $result['status'] = false;
        $result['message'] = "Looks like there is no soft skills available yet. ";
        $result['data'] = $request;
    }
    return $result;
}

function get_languages()
{
    $CI = &get_instance();
    $CI->load->model('Api_Model', 'api_model');
    $request = $CI->api_model->get_languages();
    if (!empty($request))
    {
        $result['status'] = true;
        $result['message'] = "Data successfully received";
        $result['data'] = $request;
    }
    else
    {
        $result['status'] = false;
        $result['message'] = "Looks like there is languages available yet. ";
        $result['data'] = $request;
    }
    return $result;
}

function get_experiences()
{
    $CI = &get_instance();
    $CI->load->model('Api_Model', 'api_model');
    $request = $CI->api_model->get_experiences();
    if (!empty($request))
    {
        $result['status'] = true;
        $result['message'] = "Data successfully received";
        $result['data'] = $request;
    }
    else
    {
        $result['status'] = false;
        $result['message'] = "Looks like there is no experience available yet. ";
        $result['data'] = $request;
    }
    return $result;
}

function get_jobs($pfc_no = 0, $sector_id = 0)
{
    $CI = &get_instance();
    $CI->load->model('Api_Model', 'api_model');
    $jobs = $CI->api_model->get_jobs($pfc_no, $sector_id);
    $cnt = 0;
    foreach ($jobs as $job)
    {
        $skills = $CI->api_model->get_skills($job->job_profile_id);
        $languages = $CI->api_model->get_jobs_languages($job->job_profile_id);
        $jobs[$cnt]->skills = $skills->name;
        $jobs[$cnt]->languages = $languages->name;
        $jobs[$cnt]->arrSkills = $CI->api_model->get_skills($job->job_profile_id, true);
        $jobs[$cnt]->arrLanguages = $CI->api_model->get_jobs_languages($job->job_profile_id, true);
        if ($job->pfc_no == $pfc_no)
        {
            $jobs[$cnt]->can_edit = true;
        }
        else
        {
            $jobs[$cnt]->can_edit = false;
        }
        $cnt++;
    }
    return $jobs;
}

function get_details($job_profile_id)
{
    $CI = &get_instance();
    $CI->load->model('Api_Model', 'api_model');
    $jobs = $CI->api_model->get_details($job_profile_id);

    $skills = $CI->api_model->get_skills($job_profile_id);
    $languages = $CI->api_model->get_jobs_languages($job_profile_id);
    $jobs->skills = $skills->name;
    $jobs->languages = $languages->name;

    $jobs->arrSkills = $CI->api_model->get_skills($job_profile_id, true);
    $jobs->arrLanguages = $CI->api_model->get_jobs_languages($job_profile_id, true);
    if ($jobs->pfc_no == $pfc_no)
    {
        $jobs->can_edit = true;
    }
    else
    {
        $jobs->can_edit = false;
    }
    return $jobs;
}

function get_pfc_members($pfc_no)
{
    $CI = &get_instance();
    $CI->load->model('Api_Model', 'api_model');
    $members = $CI->api_model->get_pfc_members($pfc_no);
    if (!empty($members))
    {
        $result['status'] = true;
        $result['message'] = "Data successfully received";
        $result['data'] = $members;
    }
    else
    {
        $result['status'] = false;
        $result['message'] = "Looks like there is no job profiles created.  ";
        $result['data'] = $members;
    }
    return $result;
}

function apply_job($job_profile_id, $job_id)
{
    $CI = &get_instance();
    $CI->load->model('Api_Model', 'api_model');
    $params['job_profile_id'] = $job_profile_id;
    $params['job_id'] = $job_id;
    $params['created_date'] = date('Y-m-d H:i:s');
    $table_name = "tbl_applied_jobs";
    $applied_id = $CI->common_model->insert_data($table_name, $params);
    $result['status'] = true;
    $result['message'] = "Successfully applied for the job";
    return $result;
}

function delete($id)
{
    $CI = &get_instance();
    $params = array('is_deleted' => 1);
    $where = array('id' => $id);
    $table_name = "tbl_jobs";
    $id = $CI->common_model->update_records($table_name, $params, $where);
    $data['status'] = TRUE;
    $data['message'] = "Job Profile deleted successfully";
    return $data;
}
