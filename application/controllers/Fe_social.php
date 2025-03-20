<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Fe_social extends Front_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('Api_Model', 'api_model');
    }

    public function index()
    {
        $data['module'] = 'frontend/social/index';
        $this->load->view('frontend/index', $data);
    }

    public function test_reg()
    {
        $params = array();
        $params['SN'] = 0;
        $params['Sex'] = 'Boy';
        $params['Name'] = "TestName";
        $params['FSN'] = "FSN";
        $params['PSN'] = "PSN";
        $params['Father'] = "Father";
        $params['Mother'] = "Mother";
        $params['Grand Father'] = "GF";

        $table_name = "melap";
        echo $this->common_model->insert_data($table_name, $params);
    }

    public function news()
    {
        $data['module'] = 'frontend/social/news_index';
        $data['current_page'] = "news";
        $data['groups'] = $this->api_model->get_newsgroups();
        $this->load->view('frontend/index', $data);
    }

    public function news_details($group_id)
    {
        $page_no = 1;
        $gid = $group_id;
        $page_no = $page_no - 1;
        if ($page_no < 5 && $gid != 0)
        {
            $limit = 10;
            if ($page_no > 0)
            {
                $start = $page_no * $limit;
            }
            else
            {
                $start = 0;
            }

            $news = $this->api_model->get_news($gid, $start, $limit);
            $total_news = $this->api_model->allnews_count($gid);
            $result['total_news'] = $total_news;
            $result['page_count'] = ceil($total_news / 10);
            $result['status'] = true;
            $result['message'] = "List of news.";
            $cnt = 0;
            foreach ($news as $detail)
            {
                $news[$cnt]->fileUpload = NEWS_URL . $detail->fileUpload;
                $cnt++;
            }
            $result['data'] = $news;
        }
        else if ($page_no < 45 && $gid == 0)
        {
            $limit = 10;
            if ($page_no > 0)
            {
                $start = $page_no * $limit;
            }
            else
            {
                $start = 0;
            }

            $news = $this->api_model->get_news($gid, $start, $limit);
            $total_news = $this->api_model->allnews_count($gid);
            $result['total_news'] = $total_news;
            $result['page_count'] = ceil($total_news / 10);
            $result['status'] = true;
            $result['message'] = "List of news.";

            $cnt = 0;
            foreach ($news as $detail)
            {
                $news[$cnt]->fileUpload = NEWS_URL . $detail->fileUpload;
                $cnt++;
            }

            $result['data'] = $news;
        }
        else
        {
            $result['total_news'] = "";
            $result['page_count'] = "";
            $result['status'] = false;
            $result['message'] = "List of news.";
            $result['data'] = "";
        }

        $result['module'] = 'frontend/social/news_details';
        $result['current_page'] = "news";
        $this->load->view('frontend/index', $result);
    }

    public function darshika()
    {
        $data['module'] = 'frontend/social/darshika_index';
        $data['current_page'] = "darshika";
        $this->load->view('frontend/index', $data);
    }

    public function melap()
    {
        $data['module'] = 'frontend/social/melap_index';
        $data['current_page'] = "melap";
        $this->load->view('frontend/index', $data);
    }

    public function vanita()
    {
        $data['module'] = 'frontend/social/vanita_index';
        $data['current_page'] = "vanita";
        $this->load->view('frontend/index', $data);
    }

    public function lifeline()
    {
        $data['module'] = 'frontend/social/lifeline_index';
        $data['module_title'] = "Lifeline Book";
        $data['current_page'] = "lifeline";
        $data['blood_groups'] = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-', "Don't Know"];
        $data['family_surnames'] = get_all_family_surnames();
        $data['vatanis'] = get_all_vatani();
        $data['sub_cities'] = get_all_sub_cities();
        $data['cities'] = get_all_cities();
        $data['countries'] = get_all_countries();
        $this->load->view('frontend/index', $data);
    }

    public function get_lifeline_all_data()
    {
        $result['status'] = true;
        $result['family_surnames'] = get_all_family_surnames();
        $result['vatanis'] = get_all_vatani();
        $result['sub_cities'] = get_all_sub_cities();
        $result['cities'] = get_all_cities();
        $result['countries'] = get_all_countries();

        echo json_encode($result);
    }

    public function get_lifeline_data()
    {
        $family_surname = $this->input->post('ddlFamilySurname');
        $vatani = $this->input->post('ddlVatani');
        $sub_city = $this->input->post('ddlSubCity');
        $city = $this->input->post('ddlCity');
        $country = $this->input->post('ddlCountry');

        $details = $this->front_model->get_search_data_lifeline($family_surname, $vatani, $sub_city, $city, $country);

        $family_surnames = $vatanis = $sub_cities = $cities = $countries = array();

        foreach ($details as $detail)
        {
            array_push($vatanis, $detail->vatani);

            if ($detail->family_surname != '')
                array_push($family_surnames, $detail->family_surname);

            if ($detail->sub_city != '')
                array_push($sub_cities, $detail->sub_city);

            if ($detail->city != '')
                array_push($cities, $detail->city);

            if ($detail->country != '')
                array_push($countries, $detail->country);
        }

        $family_surnames = array_unique($family_surnames);
        $vatanis = array_unique($vatanis);
        $sub_cities = array_unique($sub_cities);
        $cities = array_unique($cities);
        $countries = array_unique($countries);

        sort($family_surnames);
        sort($vatanis);
        sort($sub_cities);
        sort($cities);
        sort($countries);

        $result['status'] = true;
        $result['family_surnames'] = $family_surnames;
        $result['vatanis'] = $vatanis;
        $result['sub_cities'] = $sub_cities;
        $result['cities'] = $cities;
        $result['countries'] = $countries;

        echo json_encode($result);
    }

    public function search_lifeline()
    {
        $blood_group = $this->input->post('ddlBloodGroup');
        $family_surname = $this->input->post('ddlFamilySurname');
        $vatani = $this->input->post('ddlVatani');
        $sub_city = $this->input->post('ddlSubCity');
        $city = $this->input->post('ddlCity');
        $country = $this->input->post('ddlCountry');

        $min_age = $this->input->post('txtMinimumAge');
        $max_age = $this->input->post('txtMaximumAge');

        $details = $this->front_model->get_search_result_lifeline($family_surname, $vatani, $sub_city, $city, $country, $blood_group, $min_age, $max_age);

        foreach ($details as $detail)
        {
            if ($detail->file_name != '')
            {
                $detail->file_name = USER_FILES_URL . $detail->file_name;
            }
        }

        header("Cache-Control: private, max-age=0");
        header("Expires: -1");

        $data['module'] = 'frontend/social/lifeline_results';
        $data['module_title'] = "Lifeline Book";
        $data['current_page'] = "lifeline";
        $data['details'] = $details;
        $this->load->view('frontend/index', $data);
    }

    public function directory()
    {
        $data['module'] = 'frontend/social/directory_index';
        $data['module_title'] = "Phone Directory";
        $data['current_page'] = "directory";
        $data['first_names'] = get_all_family_first_names();
        $data['middle_names'] = get_all_family_middle_names();
        $data['family_surnames'] = get_all_family_surnames();
        $data['sub_cities'] = get_all_sub_cities();
        $data['cities'] = get_all_cities();
        $data['countries'] = get_all_countries();
        $this->load->view('frontend/index', $data);
    }

    public function get_directory_all_data()
    {
        $result['status'] = true;
        $result['first_names'] = get_all_family_first_names();
        $result['middle_names'] = get_all_family_middle_names();
        $result['family_surnames'] = get_all_family_surnames();
        $result['sub_cities'] = get_all_sub_cities();
        $result['cities'] = get_all_cities();
        $result['countries'] = get_all_countries();

        echo json_encode($result);
    }

    public function get_directory_data()
    {
        $first_name = $this->input->post('ddlFirstName');
        $middle_name = $this->input->post('ddlMiddleName');
        $family_surname = $this->input->post('ddlFamilySurname');
        $sub_city = $this->input->post('ddlSubCity');
        $city = $this->input->post('ddlCity');
        $country = $this->input->post('ddlCountry');

        $details = $this->front_model->get_search_data_directory($first_name, $middle_name, $family_surname, "", $sub_city, $city, $country);

        $first_names = $middle_names = $family_surnames = $sub_cities = $cities = $countries = array();

        foreach ($details as $detail)
        {
            if ($detail->first_name != '')
                array_push($first_names, $detail->first_name);

            if ($detail->middle_name != '')
                array_push($middle_names, $detail->middle_name);

            if ($detail->family_surname != '')
                array_push($family_surnames, $detail->family_surname);

            if ($detail->sub_city != '')
                array_push($sub_cities, $detail->sub_city);

            if ($detail->city != '')
                array_push($cities, $detail->city);

            if ($detail->country != '')
                array_push($countries, $detail->country);
        }

        $first_names = array_unique($first_names);
        $middle_names = array_unique($middle_names);
        $family_surnames = array_unique($family_surnames);
        $sub_cities = array_unique($sub_cities);
        $cities = array_unique($cities);
        $countries = array_unique($countries);

        sort($first_names);
        sort($middle_names);
        sort($family_surnames);
        sort($sub_cities);
        sort($cities);
        sort($countries);

        $result['status'] = true;
        $result['first_names'] = $first_names;
        $result['middle_names'] = $middle_names;
        $result['family_surnames'] = $family_surnames;
        $result['sub_cities'] = $sub_cities;
        $result['cities'] = $cities;
        $result['countries'] = $countries;

        echo json_encode($result);
    }

    public function search_directory()
    {
        $gender = $this->input->post('ddlGender');
        $first_name = $this->input->post('ddlFirstName');
        $middle_name = $this->input->post('ddlMiddleName');
        $family_surname = $this->input->post('ddlFamilySurname');
        $sub_city = $this->input->post('ddlSubCity');
        $city = $this->input->post('ddlCity');
        $country = $this->input->post('ddlCountry');
        $mobile_no = $this->input->post('txtMobileNo');

        $details = $this->front_model->get_search_result_directory($first_name, $middle_name, $family_surname, $sub_city, $city, $country, $gender, $mobile_no);

        foreach ($details as $detail)
        {
            if ($detail->file_name != '')
            {
                $detail->file_name = USER_FILES_URL . $detail->file_name;
            }
        }

        header("Cache-Control: private, max-age=0");
        header("Expires: -1");

        $data['module'] = 'frontend/social/directory_results';
        $data['module_title'] = "Phone Directory";
        $data['current_page'] = "directory";
        $data['details'] = $details;
        $this->load->view('frontend/index', $data);
    }
}
