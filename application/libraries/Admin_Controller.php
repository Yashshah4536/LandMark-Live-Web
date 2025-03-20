<?php

class Admin_Controller extends Core_Controller
{

    public function __construct()
    {
        parent::__construct();
        
        $controller_name = $this->router->fetch_class(); 
        if ($controller_name != "welcome")
        {
            if (!$this->session->userdata('logged_in'))
            {
                redirect(SITE_URL);
            }
        }

        $this->load->model('Landmark_Model', 'landmark_model');
        $this->load->model('Listing_Model', 'listing_model');
        $this->load->model('Common_Model', 'common_model');        
    }

}
