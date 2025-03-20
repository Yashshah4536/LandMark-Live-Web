<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
    }

    public function index($type)
    {
        $_SESSION['TYPE'] = $type;

        if ($type == 1)
        {
            $data['module'] = 'dashboard1';
            $data['current_page'] = "dashboard";

            $details = $this->landmark_model->get_sahyog_requests('');

            $pending_cnt = $approved_cnt = 0;
            foreach ($details as $detail)
            {
                if ($detail->name <> "")
                {
                    if ($detail->p_vs > 0 || $detail->p_tb > 0 || $detail->p_vp > 0)
                    {
                        $pending_cnt++;
                    }

                    if ($detail->a_vs > 0 || $detail->a_tb > 0 || $detail->a_vp > 0)
                    {
                        $approved_cnt ++;
                    }
                }
            }

            $data['pending_cnt'] = $pending_cnt;
            $data['approved_cnt'] = $approved_cnt;

            $this->load->view('index', $data);
        }
        else if ($type == 2)
        {
            $data['module'] = 'dashboard2';
            $data['current_page'] = "dashboard";

            $this->load->view('index', $data);
        }
        else if ($type == 3)
        {
            $data['module'] = 'dashboard3';
            $data['current_page'] = "dashboard";

            $this->load->view('index', $data);
        }
    }

}
