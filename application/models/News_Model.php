<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class News_Model extends Core_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    public function get_all_devices()
    {
        $query = " SELECT count(id) as cnt FROM tbl_devices where is_sent = 0";
        $data = parent::executeQuery($query, true);
        return $data->cnt;
    }

    public function update_all_devices()
    {
        $query = " UPDATE tbl_devices set is_sent = 0 ";
          $this->db->query($query);
    }

    // Used in CRON
    public function get_devices($device_type)
    {
        $query = "SELECT * FROM tbl_devices";
        if ($device_type == 0)
        {
            $where = " WHERE device_type = 0 ";
        }
        else
        {
            $where = " WHERE device_type = 1 ";
        }
        
        $where .= " AND is_sent = 0 LIMIT 0, 500 ";
        $query = $query . $where;
        return parent::executeQuery($query);
    }

    public function get_unsent_news()
    {
      $query = " SELECT id as news_id, group_id FROM tbl_news where is_deleted = 0 AND is_sent = 0";
      return parent::executeQuery($query, true);
    }

    // Used in CRON
    public function get_notifications_newsgroups()
    {
        $current_date = date('Y-m-d');
        $current_time = date('H:i');
        $query = "SELECT *, g.name as group_name, table1.id as news_id FROM tbl_users_news_schedule r 
                    JOIN (SELECT * FROM tbl_news n WHERE is_sent = 0 AND send_date = '" . $current_date . "') AS table1 
                    ON r.user_id = table1.user_id  AND r.group_id = table1.group_id
                    JOIN tbl_news_group g  ON r.group_id = g.id
                    WHERE (r.start_time <= '" . $current_time . "' and r.end_time >= '" . $current_time . "') 
                    AND r.week_day  = (DAYOFWEEK('" . $current_date . "')-1) GROUP BY table1.id";

        return parent::executeQuery($query);
    }

    public function get_scheduled_news()
    {
        $current_datetime = date('Y-m-d H:i');
        $query = "select *, g.name as group_name, r.id as news_id, r.created_date as cdate from tbl_news_schedule r
                            JOIN tbl_news_group g  ON r.group_id = g.id
                            WHERE r.scheduled_at <= '" . $current_datetime . "' AND r.is_sent = 0 AND r.is_deleted = 0";
        return parent::executeQuery($query);
    }

    /*
      function newsgroupsListingCount($searchText = '')
      {
      $this->db->select('*');
      $this->db->from('tbl_news_group');
      $query = $this->db->get();

      return $query->num_rows();
      }

      function groupsListing($searchText = '', $page, $segment)
      {
      $this->db->select('*');
      $this->db->from('tbl_news_group');
      $this->db->order_by('newsGroupId', 'DESC');
      $this->db->limit($page, $segment);
      $query = $this->db->get();

      $result = $query->result();
      return $result;
      }

      function newsListingCount($data = '')
      {
      $this->db->select('*');
      $this->db->from('tbl_news');
      if ($data['searchText'] != '')
      {
      $this->db->like('description', $data['searchText'], 'both');
      }
      if ($data['group'] != '' && $data['group'] != 'all')
      {
      $this->db->where('newsGroupId', $data['group']);
      }
      $query = $this->db->get();

      return $query->num_rows();
      }

      function schedulenewsListingCount($searchText = '')
      {
      $this->db->select('*');
      $this->db->from('tbl_news_schedule');

      if ($searchText != '')
      {
      $this->db->like('description', $searchText, 'both');
      }

      $query = $this->db->get();

      return $query->num_rows();
      }

      function newstmpltListingCount($searchText = '')
      {
      $this->db->select('*');
      $this->db->from('tbl_template');
      $query = $this->db->get();

      return $query->num_rows();
      }

      function templateListing($searchText = '', $page, $segment)
      {
      $this->db->select('*');
      $this->db->from('tbl_template');
      $this->db->order_by('templateId', 'DESC');
      $this->db->limit($page, $segment);
      $query = $this->db->get();

      $result = $query->result();
      return $result;
      }

      function getTemplateDetails($id)
      {
      $this->db->select('*');
      $this->db->from('tbl_template');
      $this->db->where('templateId', $id);
      $query = $this->db->get();

      $result = $query->result();
      return $result;
      }

      function getNewsDetails($id)
      {
      $this->db->select('*');
      $this->db->from('tbl_news');
      $this->db->where('newsId', $id);
      $query = $this->db->get();

      $result = $query->result();
      return $result;
      }

      function getscheduleNewsDetails($id)
      {
      $this->db->select('*');
      $this->db->from('tbl_news_schedule');
      $this->db->where('newsId', $id);
      $query = $this->db->get();

      $result = $query->result();
      return $result;
      }

      function newsListing($data = '', $page, $segment, $userId = '')
      {
      $this->load->helpers('common');

      if ($userId != '')
      {
      $user_details = user_details($userId);
      }
      $this->db->select('*');
      $this->db->from('tbl_news');

      if ($data['searchText'] != '')
      {
      $this->db->like('description', $data['searchText'], 'both');
      }
      if ($data['group'] != '' && $data['group'] != 'all')
      {
      $this->db->where('newsGroupId', $data['group']);
      }

      if ($userId != '')
      {
      if (isset($user_details) && $user_details->roleId != 1 && $user_details->is_news_role == 1)
      {
      $this->db->where('user_id', $userId);
      }
      }

      $this->db->order_by('newsId', 'DESC');
      $this->db->limit($page, $segment);
      $query = $this->db->get();

      $result = $query->result();
      return $result;
      }

      function schedulenewsListing($searchText = '', $page, $segment)
      {
      $this->db->select('*');
      $this->db->from('tbl_news_schedule');
      if ($searchText != '')
      {
      $this->db->like('description', $searchText, 'both');
      }
      $this->db->order_by('newsId', 'DESC');
      $this->db->limit($page, $segment);
      $query = $this->db->get();

      $result = $query->result();
      return $result;
      }

      function newsGroupListing($id = '', $userId = '')
      {
      $this->load->helpers('common');

      if ($userId != '')
      {

      $user_details = user_details($userId);

      if (isset($user_details) && $user_details->roleId != 1 && $user_details->is_news_role == 1)
      {
      $this->db->select('*');
      $this->db->from('tbl_news_group');

      $this->db->join('tbl_users_news_role as unr', 'unr.news_group_id = tbl_news_group.newsGroupId');
      $this->db->where('unr.user_id', $userId);
      $this->db->group_by('unr.news_group_id');
      }
      else
      {
      $this->db->select('*');
      $this->db->from('tbl_news_group');

      if ($id != '')
      {
      $this->db->where('newsGroupId', $id);
      }
      }
      }
      else
      {

      $this->db->select('*');
      $this->db->from('tbl_news_group');

      if ($id != '')
      {
      $this->db->where('newsGroupId', $id);
      }
      }

      $query = $this->db->get();

      $result = $query->result();
      return $result;
      }

      function postTypeListing($id = '')
      {
      $this->db->select('*');
      $this->db->from('tbl_posttype');

      if ($id != '')
      {
      $this->db->where('postTypeId', $id);
      }

      $query = $this->db->get();

      $result = $query->result();
      return $result;
      }

      function tempListing($ngId)
      {
      $this->db->select('*');
      $this->db->from('tbl_template');
      $this->db->where('newsGroupId', $ngId);
      $query = $this->db->get();

      $result = $query->result();
      return $result;
      }

      public function updateNews($data, $newsId)
      {
      return $this->db->update('tbl_news', $data, array('newsId' => $newsId));
      }

      public function deleteNews($id)
      {
      return $this->db->where('newsId', $id)->delete('tbl_news');
      }

      public function submitNews($data)
      {
      return $this->db->insert('tbl_news', $data);
      }

      public function updatescheduleNews($data, $newsId)
      {
      return $this->db->update('tbl_news_schedule', $data, array('newsId' => $newsId));
      }

      public function deleteschedulenews($id)
      {
      return $this->db->where('newsId', $id)->delete('tbl_news_schedule');
      }

      public function submitscheduleNews($data)
      {
      return $this->db->insert('tbl_news_schedule', $data);
      }

      public function updateNewsgroup($data, $ngId)
      {
      return $this->db->update('tbl_news_group', $data, array('newsGroupId' => $ngId));
      }

      public function submitNewsgroup($data)
      {
      return $this->db->insert('tbl_news_group', $data);
      }

      public function deletegroups($id)
      {
      return $this->db->where('newsGroupId', $id)->delete('tbl_news_group');
      }

      public function updateNewstemplate($data, $tId)
      {
      return $this->db->update('tbl_template', $data, array('templateId' => $tId));
      }

      public function submitNewstemplate($data)
      {
      return $this->db->insert('tbl_template', $data);
      }

      public function deletetemplates($id)
      {
      return $this->db->where('templateId', $id)->delete('tbl_template');
      }

      public function getListNew_for_pushnotification()
      {

      $sql = "SELECT tbl_news.newsId, tbl_news.user_id, tbl_news.newsGroupId, (select newsGroupName from tbl_news_group where newsGroupId = tbl_news.newsGroupId) as newsGroupName FROM tbl_news where date(send_date) = date(DATE_ADD(NOW(), INTERVAL 329 MINUTE)) AND ((newsGroupId IN (SELECT news_group_id FROM tbl_users_news_role WHERE days = DAYOFWEEK(DATE_ADD(NOW(), INTERVAL 329 MINUTE)) AND time(end_time) != 0 AND time(start_time) <= time(DATE_ADD(NOW(), INTERVAL 329 MINUTE)) AND time(DATE_ADD(NOW(), INTERVAL 329 MINUTE)) <= time(end_time) GROUP BY news_group_id)) OR tbl_news.user_id = 1) AND is_sent = 0 order by newsId desc";

      $query = $this->db->query($sql);
      $result = $query->result();
      return $result;
      }
     */
}
