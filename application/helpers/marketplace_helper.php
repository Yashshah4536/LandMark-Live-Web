<?php

function add($data)
{
    $CI = &get_instance();
    $CI->load->model('Api_Model', 'api_model');

    $params = array();
    $table_name = "tbl_marketplace_profile";
    if ($data->is_add)
    {

        // check if mobile number already registered or not. 

        $is_exits = $CI->api_model->check_seller_profile($data->mobile_no, $data->company_name);

        if (!$is_exits)
        {
            $params['company_name'] = $data->company_name;
            $params['employer_name'] = $data->employer_name;
            $params['address'] = $data->address;
            $params['pfc_no'] = $data->pfc_no;
            $params['landline_no'] = $data->landline_no;
            $params['mobile_no'] = $data->mobile_no;
            $params['email'] = $data->email;
            $params['is_from'] = $data->is_from;
            $params['created_date'] = date('Y-m-d H:i:s');

            $recruiter_id = $CI->common_model->insert_data($table_name, $params);
            $result['status'] = true;
            $result['message'] = "Your request for profile has been sent to admin for approval.";
            // send notification to admins for informing about new profile
            $device_details = $CI->api_model->get_marketplace_users_notification();

            $message = "Dear " . $data->employer_name 
                    . " %0a Your registration request as a seller to Trade Centre is approved. You may now post your products or services.";

            $url = "http://login.shortmsgservice.com/api/sendhttp.php?authkey=1594AWLDM7yng556862fa&mobiles=" . $data->mobile_no . "&message=" . $message . "&sender=LNMARK&route=4";
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_URL, $url);
            $result = curl_exec($ch);
        }
        else
        {
            $result['status'] = FALSE;
            $result['message'] = "Looks like this number is already registered with the system with same company name. Kindly register with another mobile number.";
        }
        //
    }
    else
    {
        $params['company_name'] = $data->company_name;
        $params['employer_name'] = $data->employer_name;
        $params['address'] = $data->address;
        $params['pfc_no'] = $data->pfc_no;
        $params['mobile_no'] = $data->mobile_no;
        $params['landline_no'] = $data->landline_no;
        $params['email'] = $data->email;
        $params['updated_date'] = date('Y-m-d H:i:s');

        $where = array("id" => $data->mp_id);
        $recruiter_id = $CI->common_model->update_records($table_name, $params, $where);
        $result['status'] = true;
        $result['message'] = "Your request for profile has been updated.";
    }
    return $result;
}

function check_profile($pfc_no)
{
    $CI = &get_instance();
    $CI->load->model('Api_Model', 'api_model');

    $data = $CI->api_model->check_mp_profile($pfc_no);
    if (!empty($data))
    {
        if ($data->is_approved)
        {
            $result['status'] = true;
            $result['is_approved'] = true;
            $result['message'] = "Market place profile is approved";
            $result['data'] = $data;
        }
        else
        {
            $result['status'] = FALSE;
            $result['is_approved'] = false;
            $result['message'] = "Looks like admin has not approved your marketplace profile yet.";
            $result['data'] = $data;
        }
    }
    else
    {
        $result['status'] = FALSE;
        $result['message'] = "Looks like you have not created any market place profile yet.";
        $result['data'] = $data;
    }
    return $result;
}

function post_ad($data)
{
    $CI = &get_instance();
    $CI->load->model('Api_Model', 'api_model');
    $CI->load->model('Cron_Model', 'cron_model');
    $params = array();
    $table_name = "tbl_post_ad";
    $arrAds = $data->ad_images;
    $arrFiles = $data->ad_files;
    if ($data->is_add)
    {
        $member_id = 0;
        // upload video if there is any
        $member_id = $CI->cron_model->get_member_id_from_app($data->posted_by, $data->pfc_no);
        if ($data->video_checkString != '')
        {
            define('UPLOAD_DIR', 'uploads/ads/');
            $img = $data->video_checkString;
            $file_data = base64_decode($img);
            $iii = uniqid();
            $file = UPLOAD_DIR . $iii . '.' . $data->video_extension;
            $video_url = 'uploads/ads/' . $iii . '.' . $data->video_extension;
            $success = file_put_contents($file, $file_data);
            $params['video_url'] = $video_url;
        }
        $params['name'] = $data->name;
        $params['description'] = $data->description;
        $params['keywords'] = $data->keywords;
        $params['pfc_no'] = $data->pfc_no;
        $params['weblink'] = $data->weblink;

        $params['price'] = $data->price;
        $params['category_id'] = $data->category_id;
        $params['is_from'] = $data->is_from;
        $params['created_date'] = date('Y-m-d H:i:s');
        $params['created_by'] = $member_id;
        $ad_id = $CI->common_model->insert_data($table_name, $params);

        // upload ad images. 
        foreach ($arrAds as $ad)
        {
            if ($ad->checkString != '')
            {
                define('UPLOAD_DIR', 'uploads/ads/');
                $img = $ad->checkString;
                $file_data = base64_decode($img);
                $iii = uniqid();
                $file = UPLOAD_DIR . $iii . '.' . $ad->extension;
                $filename = 'uploads/ads/' . $iii . '.' . $ad->extension;
                $success = file_put_contents($file, $file_data);
            }
            $table_name = "tbl_post_ad_images";
            $params = array();
            $params['ad_id'] = $ad_id;
            $params['img_name'] = $filename;
            $id = $CI->common_model->insert_data($table_name, $params);
        }

        foreach ($arrFiles as $ad)
        {
            if ($ad->checkString != '')
            {
                define('UPLOAD_DIR', 'uploads/ads/');
                $img = $ad->checkString;
                $file_data = base64_decode($img);
                $iii = uniqid();
                $file = UPLOAD_DIR . $iii . '.' . $ad->extension;
                $filename = 'uploads/ads/' . $iii . '.' . $ad->extension;
                $success = file_put_contents($file, $file_data);
            }
            $table_name = "tbl_post_ad_images";
            $params = array();
            $params['ad_id'] = $ad_id;
            $params['img_name'] = $filename;
            $params['description'] = $ad->description;
            $params['is_image'] = 0;
            $id = $CI->common_model->insert_data($table_name, $params);
        }
        $result['status'] = true;
        $result['message'] = "Your advertisement is successfully added to system ";
    }
    else
    {
        $params['name'] = $data->name;
        $params['description'] = $data->description;
        $params['keywords'] = $data->keywords;
        $params['pfc_no'] = $data->pfc_no;
        $params['weblink'] = $data->weblink;

        $params['price'] = $data->price;
        $params['category_id'] = $data->category_id;
        $params['updated_date'] = date('Y-m-d H:i:s');

        if ($data->video_checkString != '')
        {
            define('UPLOAD_DIR', 'uploads/ads/');
            $img = $data->video_checkString;
            $file_data = base64_decode($img);
            $iii = uniqid();
            $file = UPLOAD_DIR . $iii . '.' . $data->video_extension;
            $video_url = 'uploads/ads/' . $iii . '.' . $data->video_extension;
            $success = file_put_contents($file, $file_data);
            $params['video_url'] = $video_url;
        }

        $where = array("id" => $data->ad_id);
        $id = $CI->common_model->update_records($table_name, $params, $where);

        // upload ad images. 
        foreach ($arrAds as $ad)
        {
            if ($ad->checkString != '')
            {
                define('UPLOAD_DIR', 'uploads/ads/');
                $img = $ad->checkString;
                $file_data = base64_decode($img);
                $iii = uniqid();
                $file = UPLOAD_DIR . $iii . '.' . $ad->extension;
                $filename = 'uploads/ads/' . $iii . '.' . $ad->extension;
                $success = file_put_contents($file, $file_data);
            }
            $table_name = "tbl_post_ad_images";
            $params = array();
            $params['ad_id'] = $data->ad_id;
            $params['img_name'] = $filename;
            $id = $CI->common_model->insert_data($table_name, $params);
        }

        foreach ($arrFiles as $ad)
        {
            if ($ad->checkString != '')
            {
                define('UPLOAD_DIR', 'uploads/ads/');
                $img = $ad->checkString;
                $file_data = base64_decode($img);
                $iii = uniqid();
                $file = UPLOAD_DIR . $iii . '.' . $ad->extension;
                $filename = 'uploads/ads/' . $iii . '.' . $ad->extension;
                $success = file_put_contents($file, $file_data);
            }
            $table_name = "tbl_post_ad_images";
            $params = array();
            $params['ad_id'] = $ad_id;
            $params['img_name'] = $filename;
            $params['description'] = $ad->description;
            $params['is_image'] = 0;
            $id = $CI->common_model->insert_data($table_name, $params);
        }
        $result['status'] = true;
        $result['message'] = "Your advertisement is successfully editted";
    }
    return $result;
}

function profile_list($pfc_no)
{
    $CI = &get_instance();
    $CI->load->model('Api_Model', 'api_model');
    $request = $CI->api_model->get_profile_details($pfc_no);
    if (!empty($request))
    {
        $result['status'] = true;
        $result['message'] = "Data successfully received";
        $result['data'] = $request;
    }
    else
    {
        $result['status'] = false;
        $result['message'] = "Looks like there is profile created yet. ";
        $result['data'] = $request;
    }
    return $result;
}

function get_post_ads_by_pfc($pfc_no)
{
    $CI = &get_instance();
    $CI->load->model('Api_Model', 'api_model');
    $request = $CI->api_model->get_post_data_by_pfc($pfc_no);
    if (!empty($request))
    {
        $result['status'] = true;
        $result['message'] = "Data successfully received";
        //$result['data'] = $request;
        $cnt = 0;
        foreach ($request as $details)
        {

            $images = $CI->api_model->get_ad_images($details->id);
            $icnt = 0;
            foreach ($images as $image)
            {
                $images[$icnt]->img_url = SITE_URL . $image->img_name;
                $icnt++;
            }
            $request[$cnt]->ad_images = $images;
            $request[$cnt]->video_url = SITE_URL . $details->video_url;
            $files = $CI->api_model->get_ad_files($details->id);
            $icnt = 0;
            foreach ($files as $file)
            {
                $files[$icnt]->img_url = SITE_URL . $file->img_name;
                $icnt++;
            }
            $request[$cnt]->ad_files = $files;
            if ($details->pfc_no == $pfc_no)
            {
                $request[$cnt]->can_edit = true;
            }
            else
            {
                $request[$cnt]->can_edit = false;
            }
            $cnt++;
        }
        $result['data'] = $request;
    }
    else
    {
        $result['status'] = false;
        $result['message'] = "Looks like there is profile created yet. ";
        $result['data'] = $request;
    }
    return $result;
}

function delete_image($image_id)
{
    $CI = &get_instance();
    $CI->load->model('Api_Model', 'api_model');
    $CI->api_model->delete_image_new($image_id);
    $result['status'] = true;
    $result['message'] = "Image deleted. ";
    return $result;
}

function delete($ad_id)
{
    $CI = &get_instance();
    $params = array('is_deleted' => 1);
    $where = array('id' => $ad_id);
    $table_name = "tbl_post_ad";
    $id = $CI->common_model->update_records($table_name, $params, $where);
    $data['status'] = TRUE;
    $data['message'] = "Posted ad deleted successfully";

    return $data;
}

function get_all_ads($pfc_no_new = 0, $category_id = 0)
{
    $CI = &get_instance();
    $CI->load->model('Api_Model', 'api_model');
    $request = $CI->api_model->get_ads_lists_all($pfc_no_new, $category_id);
    if (!empty($request))
    {
        $result['status'] = true;
        $result['message'] = "Data successfully received";

        $cnt = 0;
        foreach ($request as $details)
        {

            $images = $CI->api_model->get_ad_images($details->id);
            $icnt = 0;
            foreach ($images as $image)
            {
                $images[$icnt]->img_url = SITE_URL . $image->img_name;
                $icnt++;
            }
            $request[$cnt]->ad_images = $images;
            $request[$cnt]->video_url = SITE_URL . $details->video_url;
            $files = $CI->api_model->get_ad_files($details->id);
            $icnt = 0;
            foreach ($files as $file)
            {
                $files[$icnt]->img_url = SITE_URL . $file->img_name;
                $icnt++;
            }
            $request[$cnt]->ad_files = $files;


            if ($details->pfc_no == $pfc_no_new)
            {
                $request[$cnt]->can_edit = true;
            }
            else
            {
                $request[$cnt]->can_edit = false;
            }
            $cnt++;
        }
        $result['data'] = $request;
    }
    else
    {
        $result['status'] = false;
        $result['message'] = "Looks like there is not ad posted yet. ";
        $result['data'] = $request;
    }
    return $result;
}

function get_ads_lists($ad_id = 0, $pfc_no)
{
    $CI = &get_instance();
    $CI->load->model('Api_Model', 'api_model');
    $request = $CI->api_model->get_ads_lists($pfc_no, $ad_id);
    if (!empty($request))
    {
        $result['status'] = true;
        $result['message'] = "Data successfully received";

        $cnt = 0;
        foreach ($request as $details)
        {

            $images = $CI->api_model->get_ad_images($details->id);
            $icnt = 0;
            foreach ($images as $image)
            {
                $images[$icnt]->img_url = SITE_URL . $image->img_name;
                $icnt++;
            }
            $request[$cnt]->ad_images = $images;
            if ($details->video_url != "")
            {
                $request[$cnt]->video_url = SITE_URL . $details->video_url;
            }


            $files = $CI->api_model->get_ad_files($details->id);
            $icnt = 0;
            foreach ($files as $file)
            {
                $files[$icnt]->img_url = SITE_URL . $file->img_name;
                $icnt++;
            }
            $request[$cnt]->ad_files = $files;
            $cnt++;
        }
        $result['data'] = $request;
    }
    else
    {
        $result['status'] = false;
        $result['message'] = "Looks like there is not ad posted yet. ";
        $result['data'] = $request;
    }
    return $result;
}

function get_trade_center_categories()
{
    $CI = &get_instance();
    $CI->load->model('Api_Model', 'api_model');
    $request = $CI->api_model->get_trade_center_categories();
    if (!empty($request))
    {
        $result['status'] = true;
        $result['message'] = "Data successfully received";
        $cnt = 0;
        foreach ($request as $details)
        {
            if ($details->icon_img != NULL)
            {
                $request[$cnt]->icon_img = TRADE_CENTER_URL . $details->icon_img;
                $cnt++;
            }
        }
        $result['data'] = $request;
    }
    else
    {
        $result['status'] = false;
        $result['message'] = "Looks like there is not trade center category added yet. ";
        $result['data'] = $request;
    }
    return $result;
}

function get_searched_ads($keyword)
{
    $CI = &get_instance();
    $CI->load->model('Api_Model', 'api_model');
    $request = $CI->api_model->get_search_ads($keyword);
    if (!empty($request))
    {
        $result['status'] = true;
        $result['message'] = "Data successfully received";
        $result['data'] = $request;
    }
    else
    {
        $result['status'] = false;
        $result['message'] = "Looks like there is not trade center category added yet. ";
        $result['data'] = $request;
    }
    return $result;
}

function seller_posted_ads_lists($pfc_no)
{
    $CI = &get_instance();
    $CI->load->model('Api_Model', 'api_model');
    $request = $CI->api_model->seller_posted_ads_lists($pfc_no);
    if (!empty($request))
    {
        $result['status'] = true;
        $result['message'] = "Data successfully received";

        $cnt = 0;
        foreach ($request as $details)
        {
            $request[$cnt]->ad_image = SITE_URL . $details->img;
            $cnt++;
        }
        $result['data'] = $request;
    }
    else
    {
        $result['status'] = false;
        $result['message'] = "Looks like there is not ad posted yet by this PFC ";
        $result['data'] = $request;
    }
    return $result;
}

function get_user_chat_lists($ad_id, $pfc_no, $is_buyer)
{
    $CI = &get_instance();
    $CI->load->model('Api_Model', 'api_model');
    $request = $CI->api_model->get_user_chat_lists($ad_id, $pfc_no, $is_buyer);
    if (!empty($request))
    {
        $cnt = 0;
        foreach ($request as $details)
        {
            if ($details->unread_cnt != 0)
            {
                $request[$cnt]->name = $details->name . " (" . $details->unread_cnt . ")";
            }
            $cnt++;
        }
        $result['status'] = true;
        $result['message'] = "Data successfully received";
        $result['data'] = $request;
    }
    else
    {
        $result['status'] = false;
        $result['message'] = "Looks like there is not comment added yet. ";
        $result['data'] = $request;
    }
    return $result;
}

function add_chat_message($data)
{
    $CI = &get_instance();
    $CI->load->model('Api_Model', 'api_model');
    $params = array();
    $table_name = "tbl_tc_chats";
    $params['seller_pfc_no'] = $data->seller_pfc_no;
    $params['buyer_pfc_no'] = $data->buyer_pfc_no;
    $params['sent_from'] = $data->sent_from;
    $params['sender_name'] = $data->sender_name;
    $params['message'] = $data->message;
    $params['created_date'] = $data->created_date;
    $params['created_by'] = $data->created_by;
    $params['ad_id'] = $data->ad_id;
    $id = $CI->common_model->insert_data($table_name, $params);
    $result['status'] = true;
    $result['message'] = "Your chat message added";
    return $result;
}

function get_user_chats($sender_pfc, $receiver_pfc, $ad_id)
{
    $CI = &get_instance();
    $CI->load->model('Api_Model', 'api_model');
    $request = $CI->api_model->get_user_chats($sender_pfc, $receiver_pfc, $ad_id);
    if (!empty($request))
    {
        $result['status'] = true;
        $result['message'] = "Data successfully received";
        $result['data'] = $request;
    }
    else
    {
        $result['status'] = false;
        $result['message'] = "Looks like there is not chat started yet. ";
        $result['data'] = $request;
    }
    return $result;
}

function chats_initiated_by_pfc($pfc_no, $is_buyer)
{
    $CI = &get_instance();
    $CI->load->model('Api_Model', 'api_model');
    $request = $CI->api_model->chats_initiated_by_pfc($pfc_no, $is_buyer);

    if (!empty($request))
    {
        $cnt = 0;
        foreach ($request as $details)
        {
            $request[$cnt]->img = SITE_URL . $details->img;
            $cnt++;
        }
        $result['status'] = true;
        $result['message'] = "Data successfully received";
        $result['data'] = $request;
    }
    else
    {
        $result['status'] = false;
        $result['message'] = "Looks like there is not comment added yet to any product. ";
        $result['data'] = $request;
    }
    return $result;
}

function read_user_chats($sender_pfc, $receiver_pfc, $ad_id, $is_buyer)
{
    $CI = &get_instance();
    $table_name = "tbl_tc_chats";
    $params['is_read'] = 1;
    if ($is_buyer == 1)
    {
        $where = array("seller_pfc_no" => $receiver_pfc, "buyer_pfc_no" => $sender_pfc, "ad_id" => $ad_id, 'sent_from <>' => $is_buyer);
    }
    else
    {
        $where = array("seller_pfc_no" => $sender_pfc, "buyer_pfc_no" => $receiver_pfc, "ad_id" => $ad_id, 'sent_from <>' => $is_buyer);
    }
    $recruiter_id = $CI->common_model->update_records($table_name, $params, $where);
    $result['status'] = true;
    $result['message'] = "Messages updated";
    return $result;
}
