<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Social_service extends Front_Controller
{

    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $data['module'] = 'frontend/social_services/index';
        $this->load->view('frontend/index', $data);
    }

    public function news()
    {
        $data['module'] = 'frontend/social_services/news';
        $data['groups'] = $this->landmark_model->group_list();
        $this->load->view('frontend/index', $data);
    }

    public function news_details()
    {
        $group_id = $this->uri->segment(3);
        $group_details = $this->landmark_model->group_details($group_id);
        $data['news'] = $this->front_model->get_news($group_id);
        $data['group_name'] = $group_details->name;
        $data['module'] = 'frontend/social_services/news_details';
        $this->load->view('frontend/index', $data);
    }

    public function darshika()
    {
        $data['title'] = "Darshika";
        $data['book_url'] = "http://landmarkunity.com/ab.aspx";
        $data['edit_form_url'] = "http://www.landmarkunity.com/FamilyMember.aspx";
        $data['class'] = 'col-lg-4';
        $data['module'] = 'frontend/social_services/darshika';
        $this->load->view('frontend/index', $data);
    }

    public function melap()
    {
        $data['title'] = "Melap";
        $data['book_url'] = "https://landmarkjainunity.com/melap_search.php";
        $data['add_form_url'] = "https://landmarkjainunity.com/melap_reg_step1.php";
        $data['edit_form_url'] = "https://landmarkjainunity.com/melap_reg_new.php";
        $data['class'] = 'col-lg-3';
        $data['module'] = 'frontend/social_services/melap';
        $this->load->view('frontend/index', $data);
    }

    public function vanita()
    {
        $data['title'] = "Vanita";
        $data['book_url'] = "https://landmarkjainunity.com/searchvanita.php";
        $data['edit_form_url'] = "https://landmarkjainunity.com/vanita_registration.php";
        $data['class'] = 'col-lg-3';
        $data['module'] = 'frontend/social_services/vanita';
        $this->load->view('frontend/index', $data);
    }

}
