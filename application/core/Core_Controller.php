<?php

class Core_Controller extends CI_Controller
{

    public $data = array();

    public function __construct()
    {

        parent::__construct();
        $this->data['errors'] = array();
        $this->data['language'] = 'english';
    }

}
