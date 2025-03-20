<?php

function get_hostel($pfc_no)
{
    $CI = &get_instance();
    $CI->load->model('Api_Model', 'api_model');
    $request = $CI->api_model->get_hostel($pfc_no);
    if (!empty($request))
    {
        $result['status'] = true;
        $result['message'] = "Data successfully received";
        $result['data'] = $request;
    }
    else
    {
        $result['status'] = false;
        $result['message'] = "Looks like there is no hostel request yet. ";
        $result['data'] = $request;
    }
    echo json_encode($result);
}
