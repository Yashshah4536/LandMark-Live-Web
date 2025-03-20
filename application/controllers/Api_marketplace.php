<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Api_marketplace extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Api_Model', 'api_model');
        $this->load->model('Common_Model', 'common_model');
        // error_reporting(E_ALL);
        //ini_set('display_errors', 1);
    }

    public function index()
    {
        
    }

    public function add()
    {
        $this->load->helper('marketplace_helper');

        $created_date = date('Y-m-d H:i:s');
        $json = $this->security->xss_clean($this->input->raw_input_stream);
        $data = json_decode($json);

        $params->company_name = $data->company_name;
        $params->employer_name = $data->employer_name;
        $params->address = $data->address;
        $params->pfc_no = $data->pfc_no;
        $params->landline_no = $data->landline_no;
        $params->mobile_no = $data->mobile_no;
        $params->email = $data->email;
        $params->created_by = 0;
        $params->is_from = FROM_APP;
        $params->is_add = $data->add;
        $params->mp_id = $data->mp_id;

        $result = add($params);
        echo json_encode($result);
    }

    public function check_profile()
    {
        $this->load->helper('marketplace_helper');
        $pfc_no = $this->input->post('pfc_no');
        $result = check_profile($pfc_no);
        echo json_encode($result);
    }

    public function profile_list()
    {
        $this->load->helper('marketplace_helper');
        $pfc_no = $this->input->post('pfc_no');
        $result = profile_list($pfc_no);
        echo json_encode($result);
    }

    /* GET LIST OF ADS POSTED BY SPECIFIC PFC FOR A SPECIFIC CATEGORY  IF NO CATEGORY PASSED, SEND LIST OF ALL POSTED ADS BY PFC NO. */

    public function ads_lists()
    {
        $this->load->helper('marketplace_helper');
        $pfc_no = $this->input->post('pfc_no');
        $category_id = $this->input->post('category_id');
        $result = get_all_ads($pfc_no, $category_id);
		echo json_encode($result);
    }

    public function ad_details()
    {
        $this->load->helper('marketplace_helper');
        $ad_id = $this->input->post('ad_id');
        $pfc_no = $this->input->post('pfc_no');
        $result = get_ads_lists($ad_id, $pfc_no);
        echo json_encode($result);
    }

    public function post_ad()
    {
        $this->load->helper('marketplace_helper');

        $created_date = date('Y-m-d H:i:s');
        $json = $this->security->xss_clean($this->input->raw_input_stream);
        $data = json_decode($json);

        $params->name = $data->name;
        $params->description = $data->description;
        $params->keywords = $data->keywords;
        $params->pfc_no = $data->pfc_no;
        $params->weblink = $data->weblink;
        $params->video_checkString = $data->video_checkString;
        $params->video_extension = $data->video_extension;

        $params->price = $data->price;
        $params->category_id = $data->category_id;
        $params->ad_images = $data->ad_images_list;
        $params->ad_files = $data->ad_files;
        $params->is_from = FROM_APP;
        $params->is_add = $data->is_add;
        $params->ad_id = $data->ad_id;

        $result = post_ad($params);
        echo json_encode($result);
    }

    public function delete_image()
    {
        $this->load->helper('marketplace_helper');
        $image_id = $this->input->post('image_id');
        $result = delete_image($image_id);
        echo json_encode($result);
    }

    public function delete_ad()
    {
        $this->load->helper('marketplace_helper');
        $ad_id = $this->input->post('ad_id');
        $result = delete($ad_id);
        echo json_encode($result);
    }

    public function get_trade_center_categories()
    {
        $this->load->helper('marketplace_helper');
        $result = get_trade_center_categories();
        echo json_encode($result);
    }

    public function post_ads_by_pfc()
    {
        $this->load->helper('marketplace_helper');
        $pfc_no = $this->input->post('pfc_no');
        //$result = get_ads_lists();
        $result = get_post_ads_by_pfc($pfc_no);
        echo json_encode($result);
        //get_ads_lists
    }

    public function search_ads()
    {
        $this->load->helper('marketplace_helper');
        $keyword = $this->input->post('keyword');
        $result = get_searched_ads($keyword);
        echo json_encode($result);
    }

    public function seller_posted_ads_lists()
    {
        $this->load->helper('marketplace_helper');
        $pfc_no = $this->input->post('pfc_no');
        $result = seller_posted_ads_lists($pfc_no);
        echo json_encode($result);
    }

    public function ad_commentators()
    {
        $this->load->helper('marketplace_helper');
        $ad_id = $this->input->post('ad_id');
        $pfc_no = $this->input->post('pfc_no');
        $result = ad_commentators($ad_id, $pfc_no);
        echo json_encode($result);
    }

    /* Add chat messages for communication */

    public function add_chat_message()
    {
        $this->load->helper('marketplace_helper');

        $created_date = date('Y-m-d H:i:s');
        $json = $this->security->xss_clean($this->input->raw_input_stream);
        $data = json_decode($json);
        $params->seller_pfc_no = $data->seller_pfc_no;
        $params->buyer_pfc_no = $data->buyer_pfc_no;
        $params->sent_from = $data->sent_from;
        $params->message = $data->message;
        $params->sender_name = $data->sender_name;
        $params->created_date = $created_date;
        $params->ad_id = $data->ad_id;
        $params->created_by = $data->created_by;
        $result = add_chat_message($params);
        echo json_encode($result);
    }

    public function get_user_chats()
    {
        $this->load->helper('marketplace_helper');
        $sender_pfc = $this->input->post('sender_pfc');
        $receiver_pfc = $this->input->post('receiver_pfc');
        $ad_id = $this->input->post('ad_id');
        $result = get_user_chats($sender_pfc, $receiver_pfc, $ad_id);
        echo json_encode($result);
    }

    /* Get  List of Ads where the PFC has initiated the chats. */

    public function chats_initiated_by_pfc()
    {
        $this->load->helper('marketplace_helper');
        $pfc_no = $this->input->post('pfc_no');
        $is_buyer = $this->input->post('is_buyer');
        $result = chats_initiated_by_pfc($pfc_no, $is_buyer);
        echo json_encode($result);
}

    public function get_user_chat_lists()
    {
        $this->load->helper('marketplace_helper');
        $ad_id = $this->input->post('ad_id');
        $pfc_no = $this->input->post('pfc_no');
        $is_buyer = $this->input->post('is_buyer');
        $result = get_user_chat_lists($ad_id, $pfc_no, $is_buyer);
        echo json_encode($result);
    }

    public function read_user_chats()
    {
        $this->load->helper('marketplace_helper');
        $sender_pfc = $this->input->post('sender_pfc');
        $receiver_pfc = $this->input->post('receiver_pfc');
        $ad_id = $this->input->post('ad_id');
        $is_buyer = $this->input->post('is_buyer');
        $result = read_user_chats($sender_pfc, $receiver_pfc, $ad_id, $is_buyer);
        echo json_encode($result);
    }

}
