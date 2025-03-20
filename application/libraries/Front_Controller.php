<?php

class Front_Controller extends Core_Controller
{

    public function __construct()
    {
        parent::__construct();
        
        $controller_name = $this->router->fetch_class();
        $method_name = $this->router->fetch_method();

        if ($controller_name != "front" && $controller_name != "fe_login")
        {
            if ($method_name == "split_family" || $method_name == "add_split_family" || $method_name == "edit_family" || $method_name == "edit_member" || $method_name == "add_member")
            {
                if (!$this->session->userdata['PFC_NO_MOD'])
                {
                    redirect(SITE_URL . "social/darshika");
                }
            }
            else if ($method_name == "merge_family" || $method_name == "add_merge_family")
            {
                if (!$this->session->userdata['SRC_PFC_NO'] && !$this->session->userdata['DEST_PFC_NO'])
                {
                    redirect(SITE_URL . "social/darshika");
                }
            }
            /*else if ($method_name == "post_news")
            {
                if (!$this->session->userdata['PFC_NO_MOD'])
                {
                    redirect(SITE_URL . "social/news/post_news_login");
                }
            }
            else if (!$this->session->userdata['PFC_NO'] && !$this->session->userdata['PFC_NO_APP'])
            {
                redirect(SITE_URL);
            }*/
        }

        $this->load->model('Landmark_Model', 'landmark_model');
        $this->load->model('Common_Model', 'common_model');
        $this->load->model('Front_Model', 'front_model');
    }
}
