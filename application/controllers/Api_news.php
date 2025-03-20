<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Api_news extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Api_Model', 'api_model');
        $this->load->model('Common_Model', 'common_model');
    }

    public function get_newsgroup()
    {
        $groups = $this->api_model->get_newsgroups();
        $result['status'] = true;
        $result['message'] = "List of all news groups.";
        $result['data'] = $groups;
        echo json_encode($result);
    }

    public function get_news()
    {
        $page_no = $this->input->post('page_no');
        $gid = $this->input->post('gid');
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
        } /*
          if ($page_no <= 5)
          {
          $limit = 10;
          if ($page_no > 1)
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
          $result['data'] = $news;
          } */
        else
        {
            $result['total_news'] = "";
            $result['page_count'] = "";
            $result['status'] = false;
            $result['message'] = "List of news.";
            $result['data'] = "";
        }
        header('Content-type: application/json');
        echo json_encode($result);
    }

    public function import_news()
    {
        $all_news = $this->api_model->get_temp_news();

        foreach ($all_news as $news)
        {
            $params = array();
            $params['id'] = $news->id;
            $params['group_id'] = $news->group_id;
            $params['post_time'] = convert_fulldate($news->post_time);
            if (!empty($news->news_text))
            {
                $params['news_text'] = $news->news_text;
            }
            else
            {
                $params['news_text'] = $news->news_text_new;
            }
            $table_name = "tmp_news1";
            $id = $this->common_model->insert_data($table_name, $params);

            $params = array();
            $where = array('id' => $news->id);
            $params['is_imported'] = 1;
            $table_name = "tmp_news";
            $id = $this->common_model->update_records($table_name, $params, $where);
        }
    }

}
