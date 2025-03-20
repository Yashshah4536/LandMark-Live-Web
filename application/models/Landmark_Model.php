<?php

class Landmark_Model extends Core_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    public function update_all_devices()
    {
        $query = " UPDATE tbl_devices set is_sent = 0 ";
          $this->db->query($query);
    }

    public function permission_list($user_id = 0)
    {

        if ($this->session->userdata['logged_in']['TYPE'] == 2)
        {
            $query = "SELECT p1.id AS id, p1.name AS name, IFNULL(p2.name,'-') AS parent_name, DATE_FORMAT(p1.created_date, '%d/%m/%Y') AS cdate
          FROM master_tbl_pages p1
          LEFT JOIN master_tbl_pages p2 ON p1.parent_id = p2.id
          WHERE p1.is_parent = 1
          ORDER BY id";
        }
        else
        {
            $query = "SELECT p1.id AS id, p1.name AS name, IFNULL(p2.name,'-') AS parent_name, DATE_FORMAT(p1.created_date, '%d/%m/%Y') AS cdate
          FROM master_tbl_pages p1
          LEFT JOIN master_tbl_pages p2 ON p1.parent_id = p2.id
          JOIN tbl_role_permissions rp ON rp.permission_id = p1.id
          WHERE rp.user_id = " . $user_id . " and p1.do_show = 1
          ORDER BY p1.id";
        }
        $data = parent::executeQuery($query);
        if (empty($data))
        {
            return array();
        }
        else
        {
            return $data;
        }
    }

    public function permission_details($id)
    {
        $query = "SELECT * FROM master_tbl_pages WHERE id = " . $id;
        $data = parent::executeQuery($query, true);
        if (empty($data))
        {
            return array();
        }
        else
        {
            return $data;
        }
    }

    public function group_list()
    {
        $query = "SELECT id, name, text_color, icon_name, DATE_FORMAT(created_date, '%d/%m/%Y') AS cdate FROM tbl_news_group WHERE is_deleted = 0 ORDER BY ID";
        $data = parent::executeQuery($query);
        if (empty($data))
        {
            return array();
        }
        else
        {
            return $data;
        }
    }

    public function group_details($id)
    {
        $query = "SELECT id, name, text_color, DATE_FORMAT(created_date, '%d/%m/%Y') AS cdate FROM tbl_news_group WHERE id = " . $id;
        $data = parent::executeQuery($query, true);
        if (empty($data))
        {
            return array();
        }
        else
        {
            return $data;
        }
    }

    public function template_list()
    {
        $query = "SELECT t.id, t.name, t.content, DATE_FORMAT(t.created_date, '%d/%m/%Y') AS cdate, 
                    (SELECT name FROM tbl_news_group WHERE id = t.group_id) as gname/*,
                    IFNULL((SELECT count(id) FROM tbl_template_variables WHERE template_id = t.id group by t.id), 0) as variables_count*/
                    FROM master_tbl_templates t";
        $data = parent::executeQuery($query);
        if (empty($data))
        {
            return array();
        }
        else
        {
            return $data;
        }
    }

    public function template_details($id)
    {
        $query = "SELECT t.id, t.group_id, (SELECT name FROM tbl_news_group WHERE id = t.group_id) as gname, t.name, t.content, DATE_FORMAT(t.created_date, '%d/%m/%Y') AS cdate FROM master_tbl_templates t WHERE t.id = " . $id;
        $data = parent::executeQuery($query, true);
        if (empty($data))
        {
            return array();
        }
        else
        {
            return $data;
        }
    }

    public function check_login($username, $password)
    {
        $query = "SELECT id, username, usertype, schedule_news, attempts FROM master_tbl_users WHERE BINARY username = '" . $username . "' AND BINARY password = '" . $password . "' AND attempts < 3 AND is_deleted = 0";
        return parent::executeQuery($query, TRUE);
    }

    public function check_attempts($username)
    {
        // check attempt through user name. 
        $query = "SELECT id, attempts FROM master_tbl_users WHERE username = '" . $username . "' ";
        return parent::executeQuery($query, TRUE);
    }

    public function get_user_role_permissions($user_id)
    {
        $query = "SELECT permission_id FROM tbl_role_permissions WHERE user_id = " . $user_id;
        $permissions = parent::executeQuery($query);

        $arr_permissions = array();
        foreach ($permissions as $permission) 
        {
            array_push($arr_permissions, $permission->permission_id);
        }

        return $arr_permissions;
    }

    public function get_sms_permissions($user_id)
    {
        $query = "SELECT page_id, template_id FROM tbl_sms_permissions WHERE user_id = " . $user_id;
        return parent::executeQuery($query);
    }

    public function check_role_permission($permission, $user_id)
    {
        $query = "SELECT count(id) AS cnt FROM tbl_role_permissions WHERE user_id = " . $user_id . " AND permission_id =" . $permission;
        $data = parent::executeQuery($query, TRUE);
        return $data->cnt;
    }

    public function get_subcategory($id)
    {
        $query = "SELECT id FROM master_tbl_pages WHERE parent_id = " . $id;
        return parent::executeQuery($query);
    }

    public function admin_list($user_type = 0)
    {
        if ($user_type == 0)
        {
            $query = "SELECT id, attempts, username as uname, name, email, phone_no, profile_pic, 
                        DATE_FORMAT(last_login,'%d-%m-%Y %H:%i:%s') as last_login, 
                        DATE_FORMAT(birthdate, '%d/%m/%Y') AS birthday 
                        FROM master_tbl_users WHERE is_deleted = 0 AND usertype = 0";
        }
        else
        {
            $query = "SELECT id, attempts, username as uname, name, email, phone_no, profile_pic,
                        DATE_FORMAT(last_login,'%d-%m-%Y %H:%i:%s') as last_login,
                        DATE_FORMAT(birthdate, '%d/%m/%Y') AS birthday
                        FROM master_tbl_users WHERE is_deleted = 0 AND usertype != 2";
        }

        $data = parent::executeQuery($query);
        if (empty($data))
        {
            return array();
        }
        else
        {
            return $data;
        }
    }

    public function admin_details($id)
    {
        $query = "SELECT id, username, password, name, email, phone_no, gender, DATE_FORMAT(birthdate, '%d/%m/%Y') AS birthday, schedule_news, profile_pic FROM master_tbl_users WHERE id = " . $id;
        $data = parent::executeQuery($query, true);
        if (empty($data))
        {
            return array();
        }
        else
        {
            return $data;
        }
    }

    /*public function role_permission_list($user_id, $flag)
    {
        $where = '';
        if ($flag == 1)
        {
            $where = " AND can_read = 1";
        }
        if ($flag == 2)
        {
            $where = " AND can_write = 1";
        }
        if ($flag == 3)
        {
            $where = " AND can_edit = 1";
        }
        if ($flag == 4)
        {
            $where = " AND can_delete = 1";
        }
        $query = "SELECT permission_id FROM tbl_role_permissions WHERE user_id =" . $user_id . $where;

        $count_array = parent::executeQuery($query);
        if (count($count_array) > 0)
        {
            $new_array = array();
            foreach ($count_array as $key => $count_array)
            {
                $data = $count_array->permission_id;
                array_push($new_array, $data);
            }
            return $new_array;
        }
        else
        {
            return array();
        }
    }*/

    public function get_templates($group_id)
    {
        $query = "SELECT id, name FROM master_tbl_templates WHERE group_id = " . $group_id;

        return parent::executeQuery($query);
    }

    /*public function news_list()
    {
        if ($this->session->userdata['logged_in']['TYPE'] == 0)
        {
            $query = "SELECT n.id, u.name AS posted_by, g.name AS group_name, n.type_id,
                    t.name AS type_name, tp.name, n.content, DATE_FORMAT(n.created_date, '%d-%m-%Y %H:%i:%s') AS cdate, n.created_date,
                    case when (date_add(n.created_date, interval 1 day) > now()) then 1 else 0 end as can_edit,
                    IFNULL(n.file_name,'') as  content_src
                    FROM tbl_news n
                    LEFT JOIN master_tbl_users u ON n.user_id = u.id
                    LEFT JOIN tbl_news_group g ON n.group_id = g.id
                    LEFT JOIN master_tbl_content_type t ON n.type_id = t.id
                    LEFT JOIN master_tbl_templates tp ON n.template_id = tp.id WHERE n.is_deleted = 0 AND g.is_deleted = 0 AND n.is_schedule = 0 AND n.user_id = " . $this->session->userdata['logged_in']['USER_ID'] . " ORDER BY n.created_date";
        }
        else
        {
            $query = "SELECT n.id, u.name AS posted_by, g.name AS group_name,  n.type_id,
                    t.name AS type_name, tp.name, n.content, DATE_FORMAT(n.created_date, '%d-%m-%Y %H:%i:%s') AS cdate, n.created_date,
                    case when (date_add(n.created_date, interval 1 day) > now()) then 1 else 0 end as can_edit,
                     IFNULL(n.file_name,'') as  content_src
                    FROM tbl_news n
                    LEFT JOIN master_tbl_users u ON n.user_id = u.id
                    LEFT JOIN tbl_news_group g ON n.group_id = g.id
                    LEFT JOIN master_tbl_content_type t ON n.type_id = t.id
                    LEFT JOIN master_tbl_templates tp ON n.template_id = tp.id WHERE n.is_deleted = 0 AND g.is_deleted = 0  AND n.is_schedule = 0 ORDER BY n.created_date";
        }

        $data = parent::executeQuery($query);
        if (empty($data))
        {
            return array();
        }
        else
        {
            return $data;
        }
    }*/

    public function news_details($id)
    {
        $query = "SELECT n.id, n.group_id as gid, n.type_id as tid, n.template_id as tpid, g.name AS group_name, n.content, IFNULL(n.file_name,'') as  content_src FROM tbl_news n
                            LEFT JOIN tbl_news_group g ON n.group_id = g.id
                            WHERE n.id = " . $id;
        $data = parent::executeQuery($query, true);
        if (empty($data))
        {
            return array();
        }
        else
        {
            if (!empty($data->content_src))
                $data->content_src = NEWS_URL . $data->content_src;
            
            return $data;
        }
    }

    public function schedule_news_list()
    {
        $query = "SELECT n.id, u.name AS posted_by, g.name AS group_name, IFNULL(n.file_name,'') as content_src, 
                    n.type_id, t.name AS type_name, tp.name, n.content, 
                    CASE WHEN (SELECT count(ns.id) FROM tbl_users_news_schedule ns WHERE ns.user_id = " . $this->session->userdata['logged_in']['USER_ID'] . " AND ns.group_id = n.group_id GROUP BY ns.group_id) > 0 THEN
                        1
                    ELSE
                        0
                    END as can_edit,
                    DATE_FORMAT(n.scheduled_at, '%d-%m-%Y %H:%i:%s') as scheduled_at, 
                    DATE_FORMAT(n.created_date, '%d-%m-%Y %H:%i:%s') AS cdate
                    FROM tbl_news_schedule n
                    JOIN master_tbl_users u ON n.user_id = u.id
                    LEFT JOIN tbl_news_group g ON n.group_id = g.id
                    LEFT JOIN master_tbl_content_type t ON n.type_id = t.id
                    LEFT JOIN master_tbl_templates tp ON n.template_id = tp.id WHERE n.is_deleted = 0 AND n.is_sent = 0";

        $data = parent::executeQuery($query);
        if (empty($data))
        {
            return array();
        }
        else
        {
            return $data;
        }
    }

    public function schedule_news_details($id)
    {
        $query = "SELECT id, group_id as gid, type_id as tid, template_id as tpid, content, IFNULL(file_name,'') as  content_src,  scheduled_at FROM tbl_news_schedule WHERE id = " . $id;
        $data = parent::executeQuery($query, true);
        if (empty($data))
        {
            return array();
        }
        else
        {
            if (!empty($data->content_src))
                $data->content_src = NEWS_URL . $data->content_src;
            
            return $data;
        }
    }

    public function get_users_news_schedule($group_id, $user_id = 0)
    {
        $query = "SELECT n.group_id, n.week_day, n.start_time, n.end_time, n.all_days
                                FROM tbl_users_news_schedule n
                                JOIN tbl_news_group g ON n.group_id = g.id
                                WHERE n.user_id = " . $user_id . " AND n.group_id = " . $group_id;
        return parent::executeQuery($query);
    }

    public function get_user_news_groups_all_days($group_id, $user_id = 0)
    {
        $query = "SELECT n.all_days FROM tbl_users_news_schedule n
                                JOIN tbl_news_group g ON n.group_id = g.id
                                WHERE n.user_id = " . $user_id . " AND n.group_id = " . $group_id . " GROUP BY n.all_days";
        $data = parent::executeQuery($query, true);
        return $data->all_days;
    }

    public function sahyog_requests($cid, $status, $non_pfc)
    {

        if (!$non_pfc)
        {
            if ($status == 2)
            {

                $query = "SELECT rmc.id AS id, r.pfc_no, c.name AS cname,                     
                                IFNULL(mb.bank,'') as bank, IFNULL(mb.account_name,'') as account_name, IFNULL(mb.branch_name,'') as branch_name, 
                                IFNULL(mb.ifsc_code,'') as ifsc_code, IFNULL(mb.account_no,'') as account_no,
                                DATE_FORMAT(rmc.created_date, '%d/%m/%Y %H:%i %p') AS cdate, rmc.created_date,  mb.file_name,
                                rmc.status AS `status`, 
                                concat(pd.address1,' ', pd.address2,' ', pd.address3) as address, pd.city, 
                                CONCAT(u.name,'<br/>', DATE_FORMAT(rmc.updated_date, '%d/%m/%Y %H:%i %p')) as updated_by,
                                fd.mobile_no as mobile_no,
                                CONCAT(fd.first_name,' ', fd.middle_name,' ', fd.family_surname) as mname
                                FROM tbl_requests r
                                JOIN tbl_requests_members rm ON r.id = rm.request_id
                                JOIN tbl_requests_members_category_log rmc ON rm.id = rmc.member_id
                                LEFT JOIN tbl_member_bank_details mb on mb.pfc_no = rm.pfc_no and mb.category_id = rmc.category_id
                                LEFT JOIN master_tbl_users u ON u.id = rmc.updated_by
                                LEFT JOIN master_family_details fd ON fd.id = rm.member_id
                                LEFT JOIN master_pfc_details pd ON pd.pfc_no = r.pfc_no AND pd.is_exists = 1
                                JOIN master_tbl_category c ON rmc.category_id = c.id WHERE r.pfc_no < 10001 AND rmc.is_deleted = 0 ";
            }
            else
            {

                $query = "SELECT rmc.id AS id, r.pfc_no, c.name AS cname, 
                                fd.mobile_no as mobile_no,
                                IFNULL(mb.bank,'') as bank, IFNULL(mb.account_name,'') as account_name, IFNULL(mb.branch_name,'') as branch_name, 
                                IFNULL(mb.ifsc_code,'') as ifsc_code, IFNULL(mb.account_no,'') as account_no,
                                DATE_FORMAT(rmc.created_date, '%d/%m/%Y %H:%i %p') AS cdate, rmc.created_date, mb.file_name,
                                rmc.status AS `status`, 
                                concat(pd.address1,' ', pd.address2,' ', pd.address3) as address, pd.city,  
                                CONCAT(u.name, '<br/>', DATE_FORMAT(rmc.updated_date, '%d/%m/%Y %H:%i %p')) as updated_by,
                                CONCAT(fd.first_name,' ', fd.middle_name,' ', fd.family_surname) as mname
                                FROM tbl_requests r
                                JOIN tbl_requests_members rm ON r.id = rm.request_id
                                JOIN tbl_requests_members_category rmc ON rm.id = rmc.member_id
                                LEFT JOIN master_tbl_users u ON u.id = rmc.updated_by
                                LEFT JOIN tbl_member_bank_details mb on mb.pfc_no = rm.pfc_no and mb.category_id = rmc.category_id
                                LEFT JOIN master_family_details fd ON fd.id = rm.member_id
                                LEFT JOIN master_pfc_details pd ON pd.pfc_no = r.pfc_no AND pd.is_exists = 1
                                JOIN master_tbl_category c ON rmc.category_id = c.id WHERE r.pfc_no < 10001 AND rmc.is_deleted = 0 ";
            }
        }
        else
        {
            if ($status == 2)
            {
                $query = "SELECT rmc.id AS id, r.pfc_no, rm.member_name as mname, c.name AS cname, 
                    IFNULL((SELECT mobile_no FROM tbl_nopfc_sahyog_members WHERE name = rm.member_name AND non_pfc_no = r.pfc_no),(SELECT mobile_no FROM tbl_nopfc_sahyog_users WHERE name = rm.member_name AND non_pfc_no = r.pfc_no))as mobile_no,
            IFNULL(mb.bank,'') as bank, IFNULL(mb.account_name,'') as account_name, IFNULL(mb.branch_name,'') as branch_name, 
IFNULL(mb.ifsc_code,'') as ifsc_code, IFNULL(mb.account_no,'') as account_no, mb.file_name,
DATE_FORMAT(rmc.created_date, '%d/%m/%Y %H:%i %p') AS cdate, rmc.created_date, nsu.address, nsu.city,
                                rmc.status AS `status`, CONCAT(u.name,'<br/>', DATE_FORMAT(rmc.updated_date, '%d/%m/%Y %H:%i %p')) as updated_by
                                FROM tbl_requests r
                                JOIN tbl_nopfc_sahyog_users nsu  ON nsu.non_pfc_no = r.pfc_no
                                JOIN tbl_requests_members rm ON r.id = rm.request_id
                                JOIN tbl_requests_members_category_log rmc ON rm.id = rmc.member_id
                                 LEFT JOIN master_tbl_users u ON u.id = rmc.updated_by
                                LEFT JOIN tbl_member_bank_details mb on mb.pfc_no = rm.pfc_no and mb.category_id = rmc.category_id
                                JOIN master_tbl_category c ON rmc.category_id = c.id WHERE r.pfc_no >=10001 AND rmc.is_deleted = 0 ";
            }
            else
            {
                $query = "SELECT rmc.id AS id, r.pfc_no, rm.member_name as mname, c.name AS cname, 
                    IFNULL((SELECT mobile_no FROM tbl_nopfc_sahyog_members WHERE name = rm.member_name AND non_pfc_no = r.pfc_no),(SELECT mobile_no FROM tbl_nopfc_sahyog_users WHERE name = rm.member_name AND non_pfc_no = r.pfc_no)) as mobile_no,
            IFNULL(mb.bank,'') as bank, IFNULL(mb.account_name,'') as account_name, IFNULL(mb.branch_name,'') as branch_name, 
IFNULL(mb.ifsc_code,'') as ifsc_code, IFNULL(mb.account_no,'') as account_no, mb.file_name,
DATE_FORMAT(rmc.created_date, '%d/%m/%Y %H:%i %p') AS cdate, rmc.created_date, nsu.address, nsu.city,
                                rmc.status AS `status`, CONCAT(u.name, '<br/>', DATE_FORMAT(rmc.updated_date, '%d/%m/%Y %H:%i %p')) as updated_by
                                FROM tbl_requests r
                                JOIN tbl_nopfc_sahyog_users nsu  ON nsu.non_pfc_no = r.pfc_no
                                JOIN tbl_requests_members rm ON r.id = rm.request_id
                                JOIN tbl_requests_members_category rmc ON rm.id = rmc.member_id
                                 LEFT JOIN master_tbl_users u ON u.id = rmc.updated_by
                                LEFT JOIN tbl_member_bank_details mb on mb.pfc_no = rm.pfc_no and mb.category_id = rmc.category_id
                                JOIN master_tbl_category c ON rmc.category_id = c.id WHERE r.pfc_no >=10001 AND rmc.is_deleted = 0 ";
            }
        }
        $where = " ";
        if (isset($cid) && $cid <> 0)
        {
            $where .= " AND rmc.category_id = " . $cid;
        }

        if (isset($status))
        {
            $where .= " AND rmc.status = " . $status;
        }
        $query = $query . $where . " ORDER BY rmc.created_date DESC";
        return parent::executeQuery($query);
    }

    public function get_category_request($id)
    {
        $query = "SELECT * FROM tbl_requests_members_category WHERE id = " . $id;
        return parent::executeQuery($query, TRUE);
    }

    public function check_all_category_deleted($member_id)
    {
        $query = "SELECT (
                                SELECT COUNT(id)
                                FROM tbl_requests_members_category
                                WHERE member_id = " . $member_id . ")  as total_categories, 
                                (
                                SELECT COUNT(id)
                                FROM tbl_requests_members_category
                                WHERE member_id = " . $member_id . " AND is_deleted = 1) as deleted_categories";
        return parent::executeQuery($query, TRUE);
    }

    public function sahyog_requests_pfc($cid, $status, $non_pfc)
    {
        if (!$non_pfc)
        {
            if ($status == 2)
            {
                $query = "SELECT r.pfc_no
                                FROM tbl_requests r
                                JOIN tbl_requests_members rm ON r.id = rm.request_id
                                JOIN tbl_requests_members_category_log rmc ON rm.id = rmc.member_id
                                LEFT JOIN tbl_member_bank_details mb on mb.pfc_no = rm.pfc_no and mb.category_id = rmc.category_id
                                JOIN master_tbl_category c ON rmc.category_id = c.id WHERE r.pfc_no < 10001";
            }
            else
            {
                $query = "SELECT r.pfc_no
                                FROM tbl_requests r
                                JOIN tbl_requests_members rm ON r.id = rm.request_id
                                JOIN tbl_requests_members_category rmc ON rm.id = rmc.member_id
                                LEFT JOIN tbl_member_bank_details mb on mb.pfc_no = rm.pfc_no and mb.category_id = rmc.category_id
                                JOIN master_tbl_category c ON rmc.category_id = c.id WHERE r.pfc_no < 10001";
            }
        }
        else
        {
            if ($status == 2)
            {
                $query = "SELECT r.pfc_no
                                FROM tbl_requests r
                                JOIN tbl_nopfc_sahyog_users nsu  ON nsu.non_pfc_no = r.pfc_no
                                JOIN tbl_requests_members rm ON r.id = rm.request_id
                                JOIN tbl_requests_members_category_log rmc ON rm.id = rmc.member_id
                                LEFT JOIN tbl_member_bank_details mb on mb.pfc_no = rm.pfc_no and mb.category_id = rmc.category_id
                                JOIN master_tbl_category c ON rmc.category_id = c.id WHERE r.pfc_no >= 10001";
            }
            else
            {
                $query = "SELECT r.pfc_no
                                FROM tbl_requests r
                                JOIN tbl_nopfc_sahyog_users nsu  ON nsu.non_pfc_no = r.pfc_no
                                JOIN tbl_requests_members rm ON r.id = rm.request_id
                                JOIN tbl_requests_members_category rmc ON rm.id = rmc.member_id
                                LEFT JOIN tbl_member_bank_details mb on mb.pfc_no = rm.pfc_no and mb.category_id = rmc.category_id
                                JOIN master_tbl_category c ON rmc.category_id = c.id WHERE r.pfc_no >= 10001";
            }
        }
        $where = "   ";
        if (isset($cid) && $cid <> 0)
        {
            $where .= " AND rmc.category_id = " . $cid;
        }

        if (isset($status))
        {
            $where .= " AND rmc.status = " . $status;
        }
        $query = $query . $where . " GROUP BY r.pfc_no ORDER BY rmc.created_date DESC";
        return parent::executeQuery($query);
    }

    public function mobile_users_list($city_name, $native, $age_group, $gender)
    {
        $query = "SELECT id, name, native, age, (case when gender=0 then 'Male' else 'Female' end) as gender, city, mobile,(case when  device_type = 0 then 'Android' else 'iPhone' end) as device_type, email, "
                . "created_date, DATE_FORMAT(last_login,'%d-%m-%Y %H:%i %p') as last_login,  is_blocked, DATE_FORMAT(created_date, '%d/%m/%Y %H:%i %p') AS cdate FROM tbl_nopfc_users WHERE 1 =1 ";
        $where = " ";
        if (!empty($city_name))
        {
            $where .= " AND city LIKE '%" . $city_name . "%'";
        }
        if (!empty($city_name))
        {
            $where .= " AND native LIKE '%" . $native . "%'";
        }
        if (!empty($city_name))
        {
            $where .= " AND age LIKE '%" . $age_group . "%'";
        }
        if (!empty($city_name))
        {
            $where .= " AND gender LIKE '%" . $gender . "%'";
        }
        $query = $query . $where;
        return parent::executeQuery($query);
    }

    public function visitors_list($dt_from, $dt_to)
    {

        $query = "select l.user_id as id, count(l.id) cnt, (select DATE_FORMAT(login_datetime,'%d-%m-%Y %H:%i %p') FROM tbl_login_activity where id = max(l.id)) as last_login, date_format(l.login_datetime, '%d/%m/%Y') as cdate,
                                u.device_id, u.mobile,(case when u.device_type = 0 then 'Android' else 'iPhone' end) as device_type, u.email
                                from tbl_login_activity  l
                                JOIN tbl_nopfc_users u ON l.user_id = u.id";
        $where = " WHERE 1 = 1";

        if (($dt_from != "" && $dt_to != "") && ($dt_from != "1970-01-01" && $dt_to != "1970-01-01"))
        {
            $where .= " AND DATE_FORMAT(l.login_datetime,'%Y-%m-%d') BETWEEN '" . $dt_from . "' AND '" . $dt_to . "'";
        }
        $group_by = " group by l.user_id, date_format(l.login_datetime, '%Y-%m-%d') ";
        $query = $query . $where . $group_by;

        return parent::executeQuery($query);
    }

    public function otp_list()
    {
        $query = "SELECT *, DATE_FORMAT(created_date, '%d/%m/%Y %H:%i:%s') as cdate
                    FROM tbl_tmp_otp ORDER BY created_date DESC";

        return parent::executeQuery($query);
    }

    public function get_user_role($user_id, $group_id)
    {
        $query = "SELECT *
                                FROM tbl_users_news_schedule
                                WHERE user_id = " . $user_id . " AND group_id = " . $group_id . " AND week_day >= (DAYOFWEEK(DATE_ADD(NOW(), INTERVAL 329 MINUTE)) - 1)
                                LIMIT 1";
        return parent::executeQuery($query, true);
    }

    public function get_non_pfc_list()
    {
        $query = "SELECT u.id, u.non_pfc_no, u.name, u.pfc_no, CASE WHEN u.relation=0 THEN 'Daughter' ELSE 'Sister' END AS relation, 
                                (SELECT CONCAT(first_name, ' ', middle_name, ' ', family_surname)
                                    FROM master_family_details
                                    WHERE pfc_no = u.pfc_no AND relation_with_head LIKE '%Self%' limit 1) AS parent_name,
                                u.mobile_no,  DATE_FORMAT(u.created_date,'%d/%m/%Y') AS cdate,u.created_date,
                                (SELECT COUNT(id)
                                    FROM tbl_nopfc_sahyog_members
                                    WHERE non_pfc_no = u.non_pfc_no) AS member_count
                                FROM tbl_nopfc_sahyog_users as u
                                WHERE pfc_no IS NOT NULL";
        return parent::executeQuery($query);
    }

    public function nonpfc_user_details($id)
    {
        $query = "SELECT id, non_pfc_no, name, pfc_no, CASE WHEN relation=0 THEN 'Daughter' ELSE 'Sister' END AS relation,
                                address, city, mobile_no, email, DATE_FORMAT(birthdate, '%d/%m/%Y') AS birthdate, adhar_img, file_name, adhar_no
                                FROM tbl_nopfc_sahyog_users
                                WHERE id = " . $id;
        return parent::executeQuery($query, true);
    }

    public function nonpfc_member_details($non_pfc_no)
    {
        $query = "SELECT id, non_pfc_no, name, CASE 
                            WHEN relation=0 THEN 'Husband' 
                            WHEN relation = 1 THEN 'Daughter' 
                            WHEN relation = 2 THEN 'Son' 
                            WHEN relation = 3 THEN 'Mother in Law' 
                            WHEN relation = 4 THEN 'Father in Law' 
                            WHEN relation = 5 THEN 'Sister in Law'                            
                            ELSE 'Self' END AS relation,
                        mobile_no, DATE_FORMAT(birthdate, '%d/%m/%Y') AS birthdate, email, file_name
                        FROM tbl_nopfc_sahyog_members
                        WHERE non_pfc_no =" . $non_pfc_no;
        return parent::executeQuery($query);
    }

    public function delete_permissions($id)
    {
        $query = "DELETE FROM tbl_role_permissions WHERE user_id = " . $id;
        $this->db->query($query);
    }

    public function delete_sms_permissions($id)
    {
        $query = "DELETE FROM tbl_sms_permissions WHERE user_id = " . $id;
        $this->db->query($query);
    }

    public function delete_news_roles($id)
    {
        $query = "DELETE FROM tbl_users_news_schedule WHERE user_id = " . $id;
        $this->db->query($query);
    }

    public function delete_news_schedule($user_id)
    {
        $query = "DELETE FROM tbl_users_news_schedule WHERE user_id = " . $user_id;
        $this->db->query($query);
    }

    public function delete_non_pfc_user($non_pfc_no)
    {
        // delete non pfc user head
        $query = "DELETE FROM tbl_nopfc_sahyog_users WHERE non_pfc_no = " . $non_pfc_no;
        $this->db->query($query);

        // delete non pfc members 
        $query = "DELETE FROM tbl_nopfc_sahyog_members WHERE non_pfc_no = " . $non_pfc_no;
        $this->db->query($query);

        $query = "DELETE FROM tbl_requests_members WHERE pfc_no = " . $non_pfc_no;
        $this->db->query($query);
    }

    public function delete_non_pfc_member($id)
    {
        // get non_pfc_member details to delete. 
        $query = "select * from tbl_nopfc_sahyog_members WHERE id = " . $id;
        $data = parent::executeQuery($query, true);

        // delete entry from request members table. 
        $query = "DELETE FROM tbl_requests_members WHERE pfc_no = " . $data->non_pfc_no . " AND member_name LIKE '%" . $data->name . "%' ";
        $this->db->query($query);

        $query = "DELETE FROM tbl_nopfc_sahyog_members WHERE id = " . $id;
        $this->db->query($query);
    }

    public function allnews_count($group_id = -1, $start_date = "", $end_date = "")
    {
        $query = "SELECT COUNT(id) as total_news FROM tbl_news WHERE is_deleted = 0";

        if ($group_id != -1)
            $query .= " AND group_id = " . $group_id;

        if ($start_date != "" && $end_date != "")
            $query .= " AND DATE_FORMAT(created_date, '%Y-%m-%d') BETWEEN '" . $start_date . "' AND '" . $end_date . "'";

        $data = parent::executeQuery($query, TRUE);
        return $data->total_news;
    }

    /*public function get_news_requests($status)
    {
        $query = "SELECT n.id, n.pfc_no, g.name AS group_name,  n.type_id,
                    t.name AS type_name, tp.name, n.content, 
                    DATE_FORMAT(n.created_date, '%d/%m/%Y %H:%i:%s') AS cdate,
                    IFNULL(n.file_name,'') as content_src, n.status as actual_status,
                    CASE WHEN n.status = 0 THEN 'Pending' WHEN n.status = 1 THEN 'Approved' WHEN n.status = 2 THEN 'Rejected' ELSE '' END as status,
                    CASE WHEN (SELECT count(ns.id) FROM tbl_users_news_schedule ns WHERE ns.user_id = " . $this->session->userdata['logged_in']['USER_ID'] . " AND ns.group_id = n.group_id GROUP BY ns.group_id) > 0 THEN
                        1
                    ELSE
                        0
                    END as can_edit
                    FROM tbl_news_requests n
                    LEFT JOIN tbl_news_group g ON n.group_id = g.id
                    LEFT JOIN master_tbl_content_type t ON n.type_id = t.id
                    LEFT JOIN master_tbl_templates tp ON n.template_id = tp.id 
                    WHERE n.is_deleted = 0 AND status = " . $status . "
                    ORDER BY n.id DESC, n.created_date DESC";

        $data = parent::executeQuery($query);
        if (empty($data))
        {
            return array();
        }
        else
        {
            return $data;
        }
    }

    public function get_news_request($id)
    {
        $query = "SELECT n.id, n.pfc_no, n.group_id as gid, n.type_id as tid, n.template_id as tpid, 
                    g.name AS group_name, n.content, n.file_name, IFNULL(n.file_name,'') as content_src
                    FROM tbl_news_requests n
                    LEFT JOIN tbl_news_group g ON n.group_id = g.id
                    WHERE n.id = " . $id;
        $data = parent::executeQuery($query, true);
        if (empty($data))
        {
            return array();
        }
        else
        {
            if (!empty($data->content_src))
                $data->content_src = NEWS_URL . $data->content_src;
            
            return $data;
        }
    }*/

    public function get_news($limit, $start, $order, $dir, $search = "", $search_val = "", $group_id = -1, $start_date = "", $end_date = "")
    {
        $query = "SELECT n.id, u.name AS posted_by, g.name AS group_name,  n.type_id,
                    t.name AS type_name, tp.name, n.content, n.created_date, 
                    DATE_FORMAT(n.created_date, '%d-%m-%Y %H:%i:%s') AS cdate,                    
                    CASE WHEN (SELECT count(ns.id) FROM tbl_users_news_schedule ns WHERE ns.user_id = " . $this->session->userdata['logged_in']['USER_ID'] . " AND ns.group_id = n.group_id GROUP BY ns.group_id) > 0 THEN
                        1
                    ELSE
                        0
                    END as can_edit,
                    IFNULL(n.file_name,'') as content_src
                    FROM tbl_news n
                    LEFT JOIN master_tbl_users u ON n.user_id = u.id
                    LEFT JOIN tbl_news_group g ON n.group_id = g.id
                    LEFT JOIN master_tbl_content_type t ON n.type_id = t.id
                    LEFT JOIN master_tbl_templates tp ON n.template_id = tp.id WHERE n.is_deleted = 0  ";

        $where = "";
        if (!empty($search))
        {
            $where .= " AND (g.name LIKE '%" . $search . "%' OR n.content LIKE'%" . $search . "%') ";
        }

        if ($group_id != -1)
        {
            $where .= " AND n.group_id = " . $group_id;
        }

        if ($start_date != "" && $end_date != "")
        {
            $where .= " AND DATE_FORMAT(n.created_date, '%Y-%m-%d') BETWEEN '" . $start_date . "' AND '" . $end_date . "'";
        }

        $order_by = " ORDER BY n.id DESC, n.created_date DESC";

        if (!empty($order) && !empty($dir))
        {
            $order_by = " ORDER BY " . $order . " " . $dir;
        }

        if (!empty($limit))
        {
            $order_by .= " LIMIT " . $start . ", " . $limit;
        }

        $query = $query . $where . $order_by;

        $data = parent::executeQuery($query);
        if (empty($data))
        {
            return array();
        }
        else
        {
            return $data;
        }
    }

    public function get_whatsapp_news()
    {
        $query = "SELECT em.*, IFNULL(em.image_file, '') as image_file,
                    CASE WHEN em.response LIKE '%\"status\":\"success\"%' OR em.response LIKE '%<status>success</status>%' THEN
                        '<b style=\'color: green;\'>SUCCESS</b>'
                    ELSE
                        '<b style=\'color: red;\'>FAILED</b>'
                    END as response_msg,
                    DATE_FORMAT(em.sent_date, '%d/%m/%Y %H:%i:%s') AS sdate,
                    DATE_FORMAT(em.sent_date, '%Y%M%d%H%i%s') AS send_ording_date,
                    DATE_FORMAT(em.created_date, '%d/%m/%Y') AS cdate
                    FROM tbl_news_messages em";

        return parent::executeQuery($query);
    }

    public function get_areas($city_id)
    {
        $query = " SELECT id, name FROM master_tbl_areas WHERE (city_id = " . $city_id . "  OR city_id = 0) AND is_deleted = 0";
        return parent::executeQuery($query);
    }

    public function get_vendor_family_count_tb($vendor_id)
    {

        $query = "SELECT r.pfc_no, COUNT(rmc.pfc_no) AS family_cnt,
                                (CASE WHEN r.pfc_no < 10000 THEN CONCAT(pd.address1,' ', pd.address2,' ', pd.address3,' ', IFNULL(pd.sub_city, '')) ELSE nsu.address END) as address,
                                (CASE WHEN r.pfc_no < 10000 THEN CONCAT(fd.first_name,' ', fd.middle_name,' ', fd.family_surname) ELSE nsm.name END) as member_name,
                                (CASE WHEN r.pfc_no < 10000 THEN pd.city ELSE nsu.city  END) as city,
                                (CASE WHEN r.pfc_no < 10000 THEN fd.mobile_no ELSE nsm.mobile_no END) as mobile_no,
                                (CASE WHEN r.pfc_no < 10000 THEN CONCAT(pd.first_name,' ', pd.middle_name,' ', pd.family_surname) ELSE nsu.name END) as family_head
                                FROM tbl_requests_members_category rmc
                                JOIN tbl_requests_members m ON m.id = rmc.member_id
                                JOIN tbl_requests r ON m.request_id = r.id
                                LEFT JOIN master_family_details fd ON fd.id = m.member_id AND r.pfc_no < 10000
                                LEFT JOIN tbl_nopfc_sahyog_members nsm ON nsm.id = m.member_id AND r.pfc_no >= 10000
                                LEFT JOIN master_pfc_details pd ON pd.pfc_no = r.pfc_no AND pd.is_exists = 1 AND r.pfc_no < 10000
                                LEFT JOIN tbl_nopfc_sahyog_users nsu ON nsu.non_pfc_no = r.pfc_no AND  nsu.non_pfc_no >= 10000";

        if ($vendor_id == 7)
        {
            $where = " WHERE rmc.category_id = 2 AND rmc.status = 1 AND rmc.is_deleted = 0 ";
        }
        else
        {
            $where = " WHERE rmc.category_id = 2 AND rmc.status = 1 AND rmc.is_deleted = 0 AND r.vendor_id = " . $vendor_id;
        }
        $group_by = " GROUP BY rmc.pfc_no";

        $query = $query . $where . $group_by;
        return parent::executeQuery($query);
    }

    public function get_vendor_items($vendor_id)
    {
        $query = "SELECT vi.item_id, i.name as item_name, i.unit as item_unit
                    FROM tbl_vendor_items vi
                    LEFT JOIN master_tbl_items i ON i.id = vi.item_id
                    WHERE vi.vendor_id = " . $vendor_id;

        return parent::executeQuery($query);
    }

    public function get_vendor_item_rates_for_help($vendor_id, $help_id)
    {
        $query = "SELECT hi.item_id, i.name AS iname, hi.qty_pers_month  as base_qty, vi.rate, vi.weight, vi.unit, h.total_months
                                    FROM tbl_helped_items hi
                                    JOIN master_tbl_items i ON hi.item_id = i.id
                                    JOIN tbl_vendor_items vi ON vi.item_id = hi.item_id
                                    JOIN tbl_help h ON h.id = hi.help_id
                                    WHERE vi.vendor_id = " . $vendor_id . " AND hi.help_id= " . $help_id . " group by hi.item_id";
        return parent::executeQuery($query);
    }

    public function get_qty_single_person_per_month($help_id)
    {
        $query = " SELECT hi.item_id, hi.qty_pers_month, i.name, i.unit
                                FROM tbl_helped_items hi
                                JOIN master_tbl_items i ON 
                                hi.item_id = i.id
                                WHERE hi.help_id = " . $help_id;
        return parent::executeQuery($query);
    }

    public function get_item_packets_master($vendor_id, $item_id)
    {
        $query = " SELECT item_id, rate, weight, unit
                                FROM tbl_vendor_items
                                WHERE vendor_id = $vendor_id AND item_id =  $item_id  AND is_deleted = 0 ORDER BY weight DESC";
        return parent::executeQuery($query);
    }

    public function vendor_ids()
    {
        $query = "select id from master_tbl_vendors where is_deleted = 0";
        return parent::executeQuery($query);
    }

    public function get_last_help_id()
    {
        $query = "select id from tbl_help order by id desc limit 1";
        $data = parent::executeQuery($query, true);
        return $data->id;
    }

    public function profile_details($id)
    {
        $query = " SELECT name, username, date_format(birthdate, '%d/%m/%Y') as birthday,  (CASE WHEN usertype = 0 THEN 'Normal Admin' WHEN usertype = 1 THEN 'Master Admin' WHEN usertype = 2 THEN 'Super Admin' END) AS role, email, phone_no, profile_pic
                                FROM master_tbl_users
                                WHERE id =" . $id;
        return parent::executeQuery($query, true);
    }

    public function get_helps()
    {
        $query = "SELECT h.*, u.name AS created_by, 
                    date_format(h.created_date,'%d/%m/%Y') as cdate 
                    FROM tbl_help h 
                    LEFT JOIN master_tbl_users u ON h.created_by = u.id
                    ORDER BY h.id DESC";

        return parent::executeQuery($query);
    }

    public function get_help_items($help_id)
    {
        $query = "SELECT hi.*, i.name as item_name, i.unit as item_unit 
                    FROM tbl_helped_items hi
                    LEFT JOIN master_tbl_items i ON i.id = hi.item_id
                    WHERE help_id = " . $help_id;

        return parent::executeQuery($query);
    }

    public function get_help_details($help_id, $vendor_id = 0)
    {
        $query = "select *, DATE_FORMAT(created_date, '%d/%m/%Y') as cdate FROM tbl_help where id = " . $help_id;
        $data = parent::executeQuery($query, true);

        if (!empty($data))
        {
            $month_names = "";
            $months = explode(",", $data->months);

            foreach ($months as $month)
            {
                $month_names .= get_month_name($month) . ",";
            }

            $data->month_names = substr_replace($month_names, "", -1);

            if ($vendor_id != 0)
            {
                $data->vendor_name = $this->get_vendor_name($vendor_id);
                $data->vendor_items = $this->get_helped_items($data->id, $vendor_id);
            }
        }

        return $data;
    }

    public function get_helped_items($help_id, $vendor_id)
    {
        $query = "SELECT hv.id, hv.help_id, hv.vendor_id, v.name as vendor_name
                    FROM tbl_helped_vendors hv
                    LEFT JOIN master_tbl_vendors v ON v.id = hv.vendor_id
                    WHERE hv.help_id = " . $help_id . " AND hv.vendor_id = " . $vendor_id;

        $data = parent::executeQuery($query, true);
        if (!empty($data))
        {
            $query = "SELECT hi.id, hi.help_vendor_id, hi.item_id, hi.qty_person_month, hi.rate_unit,
                        i.name as item_name, i.unit as item_unit
                        FROM tbl_helped_vendor_items hi
                        LEFT JOIN master_tbl_items i ON i.id = hi.item_id 
                        WHERE hi.help_vendor_id = " . $data->id;

            return parent::executeQuery($query);
        }

        return array();
    }

    public function get_helped_vendors($help_id)
    {
        $query = "SELECT hv.id, hv.help_id, hv.vendor_id, v.name as vendor_name
                    FROM tbl_helped_vendors hv
                    LEFT JOIN master_tbl_vendors v ON v.id = hv.vendor_id
                    WHERE hv.help_id = " . $help_id;

        return parent::executeQuery($query);
    }

    public function get_helped_vendor_details($help_id, $vendor_id)
    {
        $query = "SELECT hv.*, v.name as vendor_name,
                    IFNULL(DATE_FORMAT(hv.payable_date, '%d/%m/%Y'), '') as payabledate,
                    IFNULL(DATE_FORMAT(hv.paid_date, '%d/%m/%Y'), '') as paiddate
                    FROM tbl_helped_vendors hv
                    LEFT JOIN master_tbl_vendors v ON v.id = hv.vendor_id
                    WHERE hv.help_id = " . $help_id . " AND hv.vendor_id = " . $vendor_id;

        return parent::executeQuery($query, true);
    }

    public function get_helped_vendor_ids($help_id, $is_paid = 0)
    {
        $query = "SELECT id, help_id, vendor_id FROM tbl_helped_vendors WHERE help_id = " . $help_id;

        if ($is_paid == 1)
        {
            $query .= " AND paid_amount IS NOT NULL AND paid_date IS NOT NULL";
        }

        $data = parent::executeQuery($query);

        if (!empty($data))
        {
            foreach ($data as $list) 
            {
                $vendors[] = $list->vendor_id;
            }

            return $vendors;
        }
        else
        {
            return array();
        }
    }

    public function delete_vendor_items($help_vendor_id)
    {
        $query = "DELETE FROM tbl_helped_vendor_items WHERE help_vendor_id = " . $help_vendor_id;
        $this->db->query($query);
    }

    public function delete_help($help_id)
    {
        $helped_vendors = $this->get_helped_vendors($help_id);
        foreach ($helped_vendors as $helped_vendor) 
        {
            $this->delete_vendor_items($helped_vendor->id);
        }

        $query = "DELETE FROM tbl_helped_vendors WHERE help_id = " . $help_id;
        $this->db->query($query);

        $query = "DELETE FROM tbl_helped_items WHERE help_id = " . $help_id;
        $this->db->query($query);

        $query = "DELETE FROM tbl_help WHERE id = " . $help_id;
        $this->db->query($query);
    }

    public function get_cash_helps()
    {
        $query = "SELECT h.*, u.name AS created_by, 
                    date_format(h.created_date,'%d/%m/%Y') as cdate,
                    IFNULL(date_format(h.paid_date,'%d/%m/%Y'), '') as paiddate
                    FROM tbl_cash_help h 
                    LEFT JOIN master_tbl_users u ON h.created_by = u.id
                    WHERE h.is_deleted = 0
                    ORDER BY h.id DESC";

        return parent::executeQuery($query);
    }

    public function get_monthly_helps()
    {
        $query = " SELECT m.id, m.months, m.year, m.monthly_amt, m.vadil_amt, u.name AS created_by, DATE_FORMAT(m.created_date, '%d/%m/%Y') AS cdate, m.created_date
                            FROM tbl_monthly_help m
                            JOIN master_tbl_users u ON m.created_by = u.id AND m.is_deleted = 0";
        return parent::executeQuery($query);
    }

    public function get_help($year, $months)
    {
        $query = "select id from tbl_help where year = " . $year . " AND months = '" . $months ."'";

        return parent::executeQuery($query, true);
    }

    public function check_monthly_help($month1, $month2, $month3)
    {
        $str = '';
        if ($month1 != '')
        {
            $str .= ' instr(months,' . $month1 . ') and ';
        }
        if ($month2 != '')
        {
            $str .= ' instr(months,' . $month2 . ') and ';
        }
        if ($month3 != '')
        {
            $str .= ' instr(months,' . $month3 . ') and ';
        }
        $query = 'select * from tbl_monthly_help where ' . $str . '  is_deleted = 0 ';

        return parent::executeQuery($query);
    }

    public function get_help_months($id)
    {
        $query = "select months from tbl_help where id = " . $id;
        $data = parent::executeQuery($query, true);
        return $data->months;
    }

    public function get_help_year($id)
    {
        $query = "select year from tbl_help where id = " . $id;
        $data = parent::executeQuery($query, true);
        return $data->year;
    }

    public function get_help_date($id)
    {
        $query = "select DATE_FORMAT(created_date, '%d/%m/%Y') AS cdate from tbl_help where id = " . $id;
        $data = parent::executeQuery($query, true);
        return $data->cdate;
    }

    public function get_monthly_help_details($id)
    {
        $query = " select * from tbl_monthly_help where id = " . $id;
        return parent::executeQuery($query, true);
    }

    public function get_cash_help_details($id)
    {
        $query = " select * from tbl_cash_help where id = " . $id;
        return parent::executeQuery($query, true);
    }

    public function get_addon_help_details($id)
    {
        $query = " select * from tbl_addon_help where id = " . $id;
        return parent::executeQuery($query, true);
    }

    public function get_addon_helps()
    {
        $query = " SELECT m.id, m.months, m.year, m.monthly_amt, m.vadil_amt, u.name AS created_by, DATE_FORMAT(m.created_date, '%d/%m/%Y') AS cdate, m.created_date
                            FROM tbl_addon_help m
                            JOIN master_tbl_users u ON m.created_by = u.id AND m.is_deleted = 0 ";
        return parent::executeQuery($query);
    }

    public function monthly_help_family_details()
    {
        /*
          $query = "SELECT r.id, r.pfc_no, UPPER(r.member_name) as member_name, UPPER(IFNULL(r.remarks,'')) as remarks,
          IFNULL((SELECT DATE_FORMAT(NOW(), '%Y') - DATE_FORMAT(birthdate, '%Y') - (DATE_FORMAT(NOW(), '00-%m-%d') < DATE_FORMAT(birthdate, '00-%m-%d'))
          FROM master_family_details WHERE CONCAT(first_name, ' ', middle_name, ' ', family_surname) = r.member_name limit 1),
          (SELECT DATE_FORMAT(NOW(), '%Y') - DATE_FORMAT(birthdate, '%Y') - (DATE_FORMAT(NOW(), '00-%m-%d') < DATE_FORMAT(birthdate, '00-%m-%d'))
          FROM tbl_nopfc_sahyog_members WHERE name = r.member_name limit 1)) as age,
          (select count(id)  FROM tbl_requests_members_category WHERE pfc_no = r.pfc_no AND category_id = 1 AND is_deleted = 0 AND status = 1) as vs_cnt,
          (select count(id)  FROM tbl_requests_members_category WHERE pfc_no = r.pfc_no AND category_id = 3 AND is_deleted = 0 AND status = 1) as vp_cnt,
          upper((select bank from tbl_member_bank_details WHERE pfc_no = r.pfc_no and category_id = 1)) as vs_bank,
          upper((select account_name from tbl_member_bank_details WHERE pfc_no = r.pfc_no and category_id = 1)) as vs_account_name,
          upper((select account_no from tbl_member_bank_details WHERE pfc_no = r.pfc_no and category_id = 1)) as vs_account_no,
          upper((select branch_name from tbl_member_bank_details WHERE pfc_no = r.pfc_no and category_id = 1)) as vs_branch_name,
          upper((select ifsc_code from tbl_member_bank_details WHERE pfc_no = r.pfc_no and category_id = 1)) as vs_ifsc_code,
          upper((select bank from tbl_member_bank_details WHERE pfc_no = r.pfc_no and category_id = 3)) as vp_bank,
          upper((select account_name from tbl_member_bank_details WHERE pfc_no = r.pfc_no and category_id = 3)) as vp_account_name,
          upper((select account_no from tbl_member_bank_details WHERE pfc_no = r.pfc_no and category_id = 3)) as vp_account_no,
          upper((select branch_name from tbl_member_bank_details WHERE pfc_no = r.pfc_no and category_id = 3)) as vp_branch_name,
          upper((select ifsc_code from tbl_member_bank_details WHERE pfc_no = r.pfc_no and category_id = 3)) as vp_ifsc_code,


          UPPER(tr.address) as address, UPPER(tr.city) as city,
          UPPER(
          IFNULL(
          (SELECT mobile_no FROM master_pfc_mobile_no WHERE pfc_no = r.pfc_no AND mobile_name = 'Head' limit 1),
          IFNULL(
          (SELECT mobile_no FROM tbl_nopfc_sahyog_members WHERE non_pfc_no = r.pfc_no limit 1),
          IFNULL(
          (SELECT mobile_no FROM master_family_details WHERE CONCAT(first_name, ' ', middle_name, ' ', family_surname) = r.member_name limit 1),
          IFNULL(
          (SELECT mobile_no FROM tbl_nopfc_sahyog_members WHERE name = r.member_name),
          (SELECT mobile_no FROM tbl_nopfc_sahyog_users WHERE name = r.member_name limit 1)

          )
          ))))  as mobile_no,
          tr.created_date, DATE_FORMAT(tr.created_date, '%d/%m/%Y') as cdate
          FROM tbl_requests_members r
          JOIN tbl_requests tr ON r.pfc_no = tr.pfc_no
          LEFT JOIN master_pfc_details apd ON r.pfc_no = apd.pfc_no where tr.request_type = 0
          and r.is_head = 1
          ORDER BY tr.pfc_no";
         * 
         */
        $query = "SELECT r.id, r.pfc_no,  UPPER(IFNULL(r.remarks,'')) as remarks,                                
                                IFNULL((SELECT DATE_FORMAT(NOW(), '%Y') - DATE_FORMAT(birthdate, '%Y') - (DATE_FORMAT(NOW(), '00-%m-%d') < DATE_FORMAT(birthdate, '00-%m-%d'))
                                FROM master_family_details WHERE id = r.member_id limit 1),
                                (SELECT DATE_FORMAT(NOW(), '%Y') - DATE_FORMAT(birthdate, '%Y') - (DATE_FORMAT(NOW(), '00-%m-%d') < DATE_FORMAT(birthdate, '00-%m-%d'))
                                FROM tbl_nopfc_sahyog_members WHERE id = r.member_id limit 1)) as age,  
                                (select count(id)  FROM tbl_requests_members_category WHERE pfc_no = r.pfc_no AND category_id = 1 AND is_deleted = 0 AND status = 1) as vs_cnt,
                                (select count(id)  FROM tbl_requests_members_category WHERE pfc_no = r.pfc_no AND category_id = 3 AND is_deleted = 0 AND status = 1) as vp_cnt,                             
                                upper((select bank from tbl_member_bank_details WHERE pfc_no = r.pfc_no and category_id = 1)) as vs_bank,
                                upper((select account_name from tbl_member_bank_details WHERE pfc_no = r.pfc_no and category_id = 1)) as vs_account_name,
                                upper((select account_no from tbl_member_bank_details WHERE pfc_no = r.pfc_no and category_id = 1)) as vs_account_no,
                                upper((select branch_name from tbl_member_bank_details WHERE pfc_no = r.pfc_no and category_id = 1)) as vs_branch_name,
                                upper((select ifsc_code from tbl_member_bank_details WHERE pfc_no = r.pfc_no and category_id = 1)) as vs_ifsc_code,
                                upper((select bank from tbl_member_bank_details WHERE pfc_no = r.pfc_no and category_id = 3)) as vp_bank,
                                upper((select account_name from tbl_member_bank_details WHERE pfc_no = r.pfc_no and category_id = 3)) as vp_account_name,
                                upper((select account_no from tbl_member_bank_details WHERE pfc_no = r.pfc_no and category_id = 3)) as vp_account_no,
                                upper((select branch_name from tbl_member_bank_details WHERE pfc_no = r.pfc_no and category_id = 3)) as vp_branch_name,
                                upper((select ifsc_code from tbl_member_bank_details WHERE pfc_no = r.pfc_no and category_id = 3)) as vp_ifsc_code,

                                (CASE WHEN tr.pfc_no < 10000 THEN CONCAT(pd.address1,' ', pd.address2,' ', pd.address3) ELSE nsu.address END) as address,
                                (CASE WHEN tr.pfc_no < 10000 THEN CONCAT(fd.first_name,' ', fd.middle_name,' ', fd.family_surname) ELSE nsm.name END) as member_name,
                                (CASE WHEN tr.pfc_no < 10000 THEN pd.city ELSE nsu.city  END) as city,

                                                                     (CASE WHEN tr.pfc_no < 10000 THEN fd.mobile_no ELSE nsm.mobile_no END) as mobile_no,
                                                                              tr.created_date, DATE_FORMAT(tr.created_date, '%d/%m/%Y') as cdate
                                                                   FROM tbl_requests_members r 
                                                                   JOIN tbl_requests tr ON r.pfc_no = tr.pfc_no

                                LEFT JOIN master_family_details fd ON fd.id = r.member_id AND tr.pfc_no < 10000
                                LEFT JOIN tbl_nopfc_sahyog_members nsm ON nsm.id = r.member_id AND tr.pfc_no >= 10000
                                LEFT JOIN master_pfc_details pd ON pd.pfc_no = tr.pfc_no AND pd.is_exists = 1 AND tr.pfc_no < 10000
                                LEFT JOIN tbl_nopfc_sahyog_users nsu ON nsu.non_pfc_no = tr.pfc_no AND  nsu.non_pfc_no >= 10000
                                where tr.request_type = 0 

                                                                   and fd.relation_with_head = 'Self'
                                                                   ORDER BY tr.pfc_no";
        return parent::executeQuery($query);
    }

    public function get_vendors()
    {
        $query = " select v.id, v.name, c.name as cname from master_tbl_vendors v LEFT JOIN master_tbl_cities c ON c.id = v.city_id where  v.is_deleted = 0 ";
        return parent::executeQuery($query);
    }

    public function get_vendor_name($id)
    {
        $query = "select name from master_tbl_vendors where id = " . $id;
        $data = parent::executeQuery($query, true);
        return $data->name;
    }

    public function get_vendor_details($id)
    {
        $query = "SELECT * FROM master_tbl_vendors WHERE id = " . $id;
        return parent::executeQuery($query, true);
    }

    public function get_sms_mobile_no($option)
    {
        // send sms to all
        if ($option == 1)
        {
            $query = "select mobile_no from master_pfc_mobile_no where is_deleted = 0 AND mobile_name = 'Head' 
                                    and pfc_no IN (select pfc_no from tbl_requests where pfc_no < 10000)
                                    UNION select mobile_no from tbl_nopfc_sahyog_users where non_pfc_no IN (select pfc_no from tbl_requests where pfc_no >= 10000)
                                    UNION select phone_no from master_tbl_users where usertype = 1";
        }
        // send sms to all  Sahyog - VS
        if ($option == 2)
        {
            $query = "select mobile_no from master_pfc_mobile_no where is_deleted = 0 AND mobile_name = 'Head' 
                                    and pfc_no IN (select pfc_no from tbl_requests_members_category where category_id =1 and pfc_no < 10000 group by pfc_no)
                                    UNION select mobile_no from tbl_nopfc_sahyog_users where non_pfc_no IN 
                                    (select pfc_no from tbl_requests_members_category where category_id =1 and pfc_no >= 10000 group by pfc_no)
                                    UNION select phone_no from master_tbl_users where usertype = 1";
        }

        // send sms to all  Sahyog - TM
        if ($option == 3)
        {
            $query = "select mobile_no from master_pfc_mobile_no where is_deleted = 0 AND mobile_name = 'Head' 
                                    and pfc_no IN (select pfc_no from tbl_requests_members_category where category_id =2 and pfc_no < 10000 group by pfc_no)
                                    UNION select mobile_no from tbl_nopfc_sahyog_users where non_pfc_no IN 
                                    (select pfc_no from tbl_requests_members_category where category_id =2 and pfc_no >= 10000 group by pfc_no)
                                    UNION select phone_no from master_tbl_users where usertype = 1";
        }

        // send sms to all  Sahyog - VP
        if ($option == 4)
        {
            $query = "select mobile_no from master_pfc_mobile_no where is_deleted = 0 AND mobile_name = 'Head' 
                                    and pfc_no IN (select pfc_no from tbl_requests_members_category where category_id =3 and pfc_no < 10000 group by pfc_no)
                                    UNION select mobile_no from tbl_nopfc_sahyog_users where non_pfc_no IN 
                                    (select pfc_no from tbl_requests_members_category where category_id =3 and pfc_no >= 10000 group by pfc_no)
                                    UNION select phone_no from master_tbl_users where usertype = 1";
        }


        // send sms to all  Sahyog - Loan
        if ($option == 5)
        {
            $query = "select mobile_no from master_pfc_mobile_no where is_deleted = 0 AND mobile_name = 'Head' 
                                    and pfc_no IN (select pfc_no from tbl_sahyog_loan where  pfc_no < 10000 group by pfc_no)
                                    UNION select mobile_no from tbl_nopfc_sahyog_users where non_pfc_no IN 
                                    (select pfc_no from tbl_sahyog_loan where  pfc_no >= 10000 group by pfc_no)
                                    UNION select phone_no from master_tbl_users where usertype = 1";
        }

        return parent::executeQuery($query);
    }

    public function get_non_pfc_member($id, $parent_id)
    {
        if ($id <> $parent_id)
        {
            $query = "select name, relation, mobile_no, email from tbl_nopfc_sahyog_members where id = " . $id;
        }
        else
        {
            $query = "select name, relation, mobile_no, email from tbl_nopfc_sahyog_users where id = " . $parent_id;
        }
        return parent::executeQuery($query, true);
    }

    public function education_requests_new_custom($pfc, $name)
    {
        $query = "select  CONCAT(sum(e.applicant_amt),' (',count(e.id),') ') as  applicant_amt from tbl_education_requests e  where e.pfc_no = " . $pfc . "  AND e.applicant_name ='" . $name . "' and e.status in (0,1)";

        return parent::executeQuery($query);
    }

    public function education_requests_new_details_files($ids)
    {
        $query = "select * from tbl_education_files";

        $where = "  ";
        if ($ids)
        {
            $where .= " WHERE request_id=" . $ids;
        }
        $query = $query . $where . ' ';
        return parent::executeQuery($query);
    }

    public function education_requests_new_details_payment($ids)
    {
        $query = "select id, request_id, paid_amount, remarks, date_format(paid_date, '%d/%m/%Y') as paid_date from tbl_education_requests_payment";

        $where = "  ";
        if ($ids)
        {
            $where .= " WHERE request_id=" . $ids;
        }
        $query = $query . $where . ' ';
        return parent::executeQuery($query);
    }

    public function get_social_users()
    {
        $query = "select  user_id from tbl_role_permissions where user_id IN (select id from master_tbl_users where usertype =1) and permission_id = 1";
        return parent::executeQuery($query);
    }

    public function requested_pfc_count()
    {
        $query = " SELECT pfc_no, COUNT(id) as request_cnt FROM tbl_requests_members WHERE pfc_no < 10000 AND is_exists = 1 GROUP BY pfc_no ORDER BY pfc_no";
        return parent::executeQuery($query);
    }

    public function third_party_count($pfc_no)
    {
        $query = "SELECT COUNT(id) as api_cnt FROM master_family_details WHERE pfc_no = " . $pfc_no . " AND is_exists = 1 GROUP BY pfc_no ORDER BY pfc_no";
        return parent::executeQuery($query, true);
    }

    public function registered_recruiters_list($city_name, $native, $age_group, $gender)
    {
        $query = "SELECT id, name, native, age, (case when gender=0 then 'Male' else 'Female' end) as gender, city, mobile,(case when  device_type = 0 then 'Android' else 'iPhone' end) as device_type, email, "
                . "created_date, DATE_FORMAT(last_login,'%d-%m-%Y %H:%i %p') as last_login,  is_blocked, DATE_FORMAT(created_date, '%d/%m/%Y %H:%i %p') AS cdate FROM tbl_registered_recruiters WHERE 1 =1 ";
        $where = " ";
        if (!empty($city_name))
        {
            $where .= " AND city LIKE '%" . $city_name . "%'";
        }
        if (!empty($city_name))
        {
            $where .= " AND native LIKE '%" . $native . "%'";
        }
        if (!empty($city_name))
        {
            $where .= " AND age LIKE '%" . $age_group . "%'";
        }
        if (!empty($city_name))
        {
            $where .= " AND gender LIKE '%" . $gender . "%'";
        }
        $query = $query . $where;
        $data = parent::executeQuery($query);
        if (empty($data))
        {
            return array();
        }
        else
        {
            return $data;
        }
    }

    public function get_listing_generated_helps()
    {
        $query = "SELECT h.id, h.months, h.year, 
                    GROUP_CONCAT(CONCAT_WS(' (',mi.name,CONCAT_WS(' ',hi.qty_person_month, mi.unit)),')') as namemonth
                    FROM tbl_help h 
                    LEFT JOIN tbl_helped_items hi ON hi.help_id = h.id 
                    LEFT JOIN master_tbl_items mi ON mi.id = hi.item_id 
                    GROUP BY h.id";
        return parent::executeQuery($query);
    }

    public function marketplace_lists()
    {
        $query = "select rmc.*, pd.city, date_format(rmc.created_date,'%d/%m/%Y %H:%i') as cdate, "
                . "(case when rmc.is_approved = 0 then 'Pending' when rmc.is_approved = 1 then 'Approved' when rmc.is_approved = 2 then 'Disapproved' when rmc.is_approved = 4 then 'Closed' else 'Not Requested' end) as `status` "
                . "from tbl_marketplace_profile rmc  LEFT JOIN master_pfc_details pd ON rmc.pfc_no = pd.pfc_no AND pd.is_exists = 1 "
                . "where rmc.is_deleted=0";

        return parent::executeQuery($query);
    }

    public function trade_lists()
    {
        $query = "select rmc.pfc_no,rmc.id,rmc.name as names,rmc.description,rmc.keywords, GROUP_CONCAT(im.img_name) as documents, rmc.is_verified from tbl_post_ad rmc left join tbl_post_ad_images as im on rmc.id = im.ad_id where rmc.is_deleted=0 GROUP BY rmc.id";

        return parent::executeQuery($query);
    }

    public function check_vendor_help($help_id, $vendor_id)
    {

        $query = " SELECT ID FROM tbl_helped_vendors WHERE help_id = " . $help_id . " AND vendor_id = " . $vendor_id;

        echo $query;
        return parent::executeQuery($query, true);
    }

    public function cash_help_family_details()
    {
        $query = "SELECT r.id, r.pfc_no, tr.vendor_id, v.name as vendor_name,  UPPER(IFNULL(r.remarks,'')) AS remarks, 
                                    (
                                   SELECT COUNT(id)
                                   FROM tbl_requests_members_category
                                   WHERE pfc_no = r.pfc_no AND category_id = 1 AND is_deleted = 0 AND STATUS = 1) AS vs_cnt,
                                    (
                                   SELECT COUNT(id)
                                   FROM tbl_requests_members_category
                                   WHERE pfc_no = r.pfc_no AND category_id = 2 AND is_deleted = 0 AND STATUS = 1) AS tmb_cnt,
                                    (
                                   SELECT COUNT(id)
                                   FROM tbl_requests_members_category
                                   WHERE pfc_no = r.pfc_no AND category_id = 3 AND is_deleted = 0 AND STATUS = 1) AS vp_cnt, 
                                   (
                                   SELECT COUNT(id)
                                   FROM tbl_requests_members
                                   WHERE pfc_no = r.pfc_no AND is_deleted = 0) AS family_cnt,

                                   UPPER((
                                   SELECT bank
                                   FROM tbl_member_bank_details
                                   WHERE pfc_no = r.pfc_no AND category_id = 1 AND is_exists = 1)) AS vs_bank, UPPER((
                                   SELECT account_name
                                   FROM tbl_member_bank_details
                                   WHERE pfc_no = r.pfc_no AND category_id = 1 AND is_exists = 1)) AS vs_account_name, UPPER((
                                   SELECT account_no
                                   FROM tbl_member_bank_details
                                   WHERE pfc_no = r.pfc_no AND category_id = 1 AND is_exists = 1)) AS vs_account_no, UPPER((
                                   SELECT branch_name
                                   FROM tbl_member_bank_details
                                   WHERE pfc_no = r.pfc_no AND category_id = 1 AND is_exists = 1)) AS vs_branch_name, UPPER((
                                   SELECT ifsc_code
                                   FROM tbl_member_bank_details
                                   WHERE pfc_no = r.pfc_no AND category_id = 1 AND is_exists = 1)) AS vs_ifsc_code, UPPER((
                                   SELECT bank
                                   FROM tbl_member_bank_details
                                   WHERE pfc_no = r.pfc_no AND category_id = 3 AND is_exists = 1)) AS vp_bank, UPPER((
                                   SELECT account_name
                                   FROM tbl_member_bank_details
                                   WHERE pfc_no = r.pfc_no AND category_id = 3 AND is_exists = 1)) AS vp_account_name, UPPER((
                                   SELECT account_no
                                   FROM tbl_member_bank_details
                                   WHERE pfc_no = r.pfc_no AND category_id = 3 AND is_exists = 1)) AS vp_account_no, UPPER((
                                   SELECT branch_name
                                   FROM tbl_member_bank_details
                                   WHERE pfc_no = r.pfc_no AND category_id = 3 AND is_exists = 1)) AS vp_branch_name, UPPER((
                                   SELECT ifsc_code
                                   FROM tbl_member_bank_details
                                   WHERE pfc_no = r.pfc_no AND category_id = 3 AND is_exists = 1)) AS vp_ifsc_code, 
                                    tr.created_date, DATE_FORMAT(tr.created_date, '%d/%m/%Y') AS cdate,

                                   (CASE WHEN tr.pfc_no < 10000 THEN CONCAT(pd.address1,' ', pd.address2,' ', pd.address3) ELSE nsu.address END) as address,
                                   (CASE WHEN tr.pfc_no < 10000 THEN CONCAT(fd.first_name,' ', fd.middle_name,' ', fd.family_surname) ELSE nsu.name END) as member_name,
                                   (CASE WHEN tr.pfc_no < 10000 THEN pd.city ELSE nsu.city  END) as city,
                                   (CASE WHEN tr.pfc_no < 10000 THEN fd.mobile_no ELSE nsm.mobile_no END) as mobile_no

                                   FROM tbl_requests_members r
                                   JOIN tbl_requests tr ON r.pfc_no = tr.pfc_no
                                   LEFT JOIN master_pfc_details apd ON r.pfc_no = apd.pfc_no AND apd.is_exists = 1
                                   LEFT JOIN master_tbl_vendors v ON tr.vendor_id = v.id
                                   LEFT JOIN master_family_details fd ON fd.id = r.member_id AND tr.pfc_no < 10000   AND fd.relation_with_head = 'Self'
                                   LEFT JOIN tbl_nopfc_sahyog_members nsm ON nsm.id = r.member_id AND tr.pfc_no >= 10000
                                   LEFT JOIN master_pfc_details pd ON pd.pfc_no =  tr.pfc_no AND pd.is_exists = 1 AND tr.pfc_no < 10000
                                   LEFT JOIN tbl_nopfc_sahyog_users nsu ON nsu.non_pfc_no = tr.pfc_no AND  nsu.non_pfc_no >= 10000

                                   WHERE tr.request_type = 0 and if(tr.pfc_no < 10000, fd.relation_with_head = 'self' ,nsm.relation  = '6')
                                  GROUP BY tr.pfc_no ORDER BY tr.pfc_no ";
        return parent::executeQuery($query);
    }

    public function get_export_education_bank_details($startdate)
    {
        $query = "select e.id, e.pfc_no, upper(e.bank) as bank, upper(e.account_name) as account_name, e.account_no, upper(e.branch_name) as branch_name, upper(e.ifsc_code) as ifsc_code, erp.paid_amount as approved_amt from tbl_education_requests  e JOIN tbl_education_requests_payment erp ON
                                e.id = erp.request_id
                                where  erp.paid_date = '0000-00-00 00:00:00' ";
        $where = '';
        if ($startdate != '')
        {
            $d = str_replace('/', '-', $startdate);
            $startdate = date('Y-m-d 00:00:01', strtotime($d));

            $where .= " AND erp.paid_date >= '" . $startdate . "' ";
        }

        $query = $query . $where;
        return parent::executeQuery($query);
    }

    /* EDUCATION MODULE QUERIES - START */

    public function get_parent_categories($module)
    {
        $query = "SELECT id, name, parent_id FROM master_tbl_category 
                WHERE is_deleted = 0 AND parent_id = 0 AND module = " . $module . " order by sort_order";
        return parent::executeQuery($query);
    }

    public function education_requests($status, $option, $startdate, $pfc_no)
    {
        $query = "SELECT e.id, e.pfc_no, SUM(e.approved_amt) AS approved_amt,
                    SUM(e.applicant_amt) as applied_amt, COUNT(e.id) as total_requests,
                    CONCAT(DATE_FORMAT(e.created_date,'%Y%m%d'),'=', DATE_FORMAT(e.created_date,'%d-%m-%Y')) as cdate,
                    DATE_FORMAT(e.approved_date, '%d/%m/%Y') AS approval_date,
                    DATE_FORMAT(e.created_date, '%d/%m/%Y') AS cdate1,
                    e.approved_date, e.created_date,  
                    (SELECT sum(paid_amount) FROM tbl_education_requests_payment where request_id = e.id) as paid_amt,
                    CASE WHEN e.pfc_no >= 10000 THEN
                        (SELECT name FROM tbl_nopfc_sahyog_members where id = e.applicant_name) 
                    ELSE 
                        (SELECT CONCAT(pd.first_name, ' ', pd.middle_name, ' ', pd.family_surname) FROM master_family_details pd WHERE pd.id = e.applicant_name)
                    END as applicant_name
                    FROM tbl_education_requests e";

        $where = " WHERE 1 = 1 ";
        if ($status != -1)
        {
            $where .= " AND e.status = " . $status;
        }
        else
        {
            $where .= " AND e.status in (0)";
        }

        if ($option == 0)
        {
            $where .= " AND e.pfc_no < 10000 ";
        }

        if ($option == 1)
        {
            $where .= " AND e.pfc_no >= 10000";
        }
        
        if ($startdate != '')
        {
            $d = str_replace('/', '-', $startdate);
            $startdate = date('Y-m-d 00:00:01', strtotime($d));
            $where .= " AND e.approved_date >= '" . $startdate . "' ";
        }

        if ($pfc_no != '')
        {
            $where .= " AND e.pfc_no = " . $pfc_no;
        }

        $group_by = " GROUP BY pfc_no, applicant_name";
        $query = $query . $where . $group_by;

        return parent::executeQuery($query);
    }

    public function eduction_requests_pfcs($status, $option, $startdate)
    {
        $query = "SELECT DISTINCT e.pfc_no
                    FROM tbl_education_requests e";

        $where = " WHERE 1 = 1 ";
        if ($status != -1)
        {
            $where .= " AND e.status = " . $status;
        }
        else
        {
            $where .= " AND e.status in (0)";
        }

        if ($option == 0)
        {
            $where .= " AND e.pfc_no < 10000 ";
        }

        if ($option == 1)
        {
            $where .= " AND e.pfc_no >= 10000";
        }
        
        if ($startdate != '')
        {
            $d = str_replace('/', '-', $startdate);
            $startdate = date('Y-m-d 00:00:01', strtotime($d));
            $where .= " AND e.approved_date >= '" . $startdate . "' ";
        }

        $group_by = " GROUP BY e.pfc_no ORDER BY e.pfc_no";
        $query = $query . $where . $group_by;

        return parent::executeQuery($query);
    }

    public function education_requests_new_details_with_id($ids)
    {
        $query = "SELECT CASE WHEN e.pfc_no >= 10000 THEN
                                (SELECT name FROM tbl_nopfc_sahyog_members where id = e.applicant_name) ELSE 
                                (SELECT CONCAT(pd.first_name, ' ', pd.middle_name, ' ', pd.family_surname) as name FROM master_family_details pd 
                                        WHERE pd.id = e.applicant_name)
                                 END as applicant_name, applicant_name as applicant_id FROM tbl_education_requests e";

        $where = "  ";
        if ($ids)
        {
            $where .= " WHERE e.id=" . $ids;
        }
        $query = $query . $where . ' ';
        return parent::executeQuery($query);
    }

    public function education_requests_new_details($option, $appname)
    {
        $query = "SELECT e.remarks,e.status AS new_status,ef.file_name AS document_file,e.bank,
                                e.account_name,e.account_no,e.branch_name,e.ifsc_code, e.id, e.pfc_no, 
                                e.applicant_amt, e.approved_amt, e.institute_name AS college_name, e.year_1, e.year_2, 
                                (CASE WHEN e.status = 0 THEN 'Pending' WHEN e.status = 1 THEN 'Approved' WHEN e.status = 2 THEN 'Disapproved' WHEN e.status = 3 THEN 'Re Applied' WHEN e.status = 4 THEN 'Closed' END) AS `status`
                                ,c.name AS category_name, IFNULL(c1.name,e.sub_category_name) AS sub_category_name, 
                                e.created_date, DATE_FORMAT(e.created_date,'%d/%m/%Y') AS cdate, 
                                (CASE WHEN e.pfc_no >= 10000 THEN
                                    (SELECT mobile_no FROM tbl_nopfc_sahyog_users where non_pfc_no = e.pfc_no) ELSE 
                                    (SELECT mobile_no FROM master_pfc_mobile_no WHERE is_deleted = 0 AND pfc_no = e.pfc_no AND mobile_name = 'Head' LIMIT 1) END) as family_head_no, 
                                e.applicant_no,
                                CASE WHEN e.pfc_no >= 10000 THEN
                                        (SELECT name FROM tbl_nopfc_sahyog_members where id = e.applicant_name) ELSE 
                                        (SELECT CONCAT(pd.first_name, ' ', pd.middle_name, ' ', pd.family_surname) as name FROM master_family_details pd 
                                                WHERE pd.id = e.applicant_name)
                                         END as applicant_name
                                FROM tbl_education_requests e
                                LEFT JOIN master_tbl_category c ON e.category_id = c.id
                                LEFT JOIN master_tbl_category c1 ON e.sub_category_id = c1.id
                                LEFT JOIN tbl_education_files ef ON e.id = ef.request_id";

        $where = " WHERE 1 = 1 ";
        if ($option)
        {
            $where .= " AND e.pfc_no=" . $option;
        }
        if ($appname)
        {
            $where .= " AND e.applicant_name='" . $appname . "'";
        }
        $query = $query . $where . '  group by e.id';
        // $query = $query . $where. ' ';
        return parent::executeQuery($query);
    }

    public function get_education_bank_details($id)
    {
        $query = "SELECT id,pfc_no,bank, account_name, account_no, branch_name, ifsc_code,file_name
                            FROM tbl_education_requests
                            WHERE id = " . $id;
        return parent::executeQuery($query, true);
    }

    public function delete_education_file($file_id)
    {
        $query = "DELETE FROM tbl_education_files WHERE id = " . $file_id;
        $this->db->query($query);
    }

    public function get_education_request_id($payment_id)
    {
        $query = "SELECT request_id FROM tbl_education_requests_payment where id = " . $payment_id;
        $data = parent::executeQuery($query, true);
        return $data->request_id;
    }

    public function check_remaining_payments($request_id)
    {
        $query = "select e.approved_amt, sum(ep.paid_amount), (case when e.approved_amt = sum(ep.paid_amount) then 1 else 0 end) close_request from tbl_education_requests e 
                                    left JOIN tbl_education_requests_payment ep on e.id = ep.request_id 
                                    where e.id = " . $request_id;
        return parent::executeQuery($query, true);
    }

    public function get_documents($request_id)
    {
        $query = "select id, file_name, description, file_for from tbl_education_files where request_id = " . $request_id;
        return parent::executeQuery($query);
    }

    public function get_education_bank_details_final($status, $startdate)
    {

        $where = '';

        $query = "SELECT id,pfc_no,bank, account_name, account_no, branch_name, ifsc_code,file_name,pfc_no,approved_amt
                            FROM tbl_education_requests WHERE ";
        if ($status == -1)
        {
            $where .= '  status in (0,1,2,3,4)';
        }
        if ($status == 0)
        {
            $where .= "  status = 0";
        }
        if ($status == 1)
        {
            $where .= " status = 1";
        }
        if ($status == 2)
        {
            $where .= "  status = 2";
        }
        if ($startdate != '')
        {
            $d = str_replace('/', '-', $startdate);
            $startdate = date('Y-m-d 00:00:01', strtotime($d));

            // $where .= " AND DATE_FORMAT(created_date,'%Y-%m-%d') >= DATE_FORMAT('".$startdate."','%Y-%m-%d')";
            $where .= " AND created_date >= '" . $startdate . "' ";
        }
        $query = $query . $where;

        return parent::executeQuery($query);
    }

    public function education_requests_report($status, $option, $startdate)
    {
        $query = "SELECT e.pfc_no, e.applicant_amt, e.approved_amt, e.institute_name,
                    (select name from master_tbl_category where id = e.category_id) as category_name, 
                    IFNULL((select name from master_tbl_category where id = e.sub_category_id),'') as sub_category_name,
                    e.account_name, e.account_no, e.bank, e.branch_name, e.ifsc_code, 
                    (select sum(paid_amount) from tbl_education_requests_payment where request_id = e.id and paid_date != '0000-00-00 00:00:00') as paid_amt,
                    CASE WHEN e.pfc_no >= 10000 THEN
                        (SELECT name FROM tbl_nopfc_sahyog_members where id = e.applicant_name) 
                    ELSE 
                        (SELECT CONCAT(pd.first_name, ' ', pd.middle_name, ' ', pd.family_surname) as name FROM master_family_details pd WHERE pd.id = e.applicant_name)
                    END as applicant_name,
                    DATE_FORMAT(e.created_date, '%d/%m/%Y') AS cdate
                    FROM tbl_education_requests e  ";
        $where = " WHERE 1 = 1 ";
        if ($status != -1)
        {
            $where .= " AND e.status = " . $status;
        }
        else
        {
            $where .= " AND e.status in (0)";
        }

        if ($option == 0)
        {
            $where .= " AND e.pfc_no < 10000 ";
        }

        if ($option == 1)
        {
            $where .= " AND e.pfc_no >= 10000";
        }
        if ($startdate != '')
        {
            $d = str_replace('/', '-', $startdate);
            $startdate = date('Y-m-d 00:00:01', strtotime($d));
            $where .= " AND e.approved_date >= '" . $startdate . "' ";
        }
        $query = $query . $where . $group_by;

        return parent::executeQuery($query);
    }

    /* EDUCATION MODULE QUERIES - END */

    /* HOSTEL MODULE QUERIES - START */

    public function hostel_requests($status, $option)
    {
        $query = "SELECT h.reference,h.id, h.pfc_no, h.name as applicant_id, h.office_name, 
                                (CASE WHEN h.status = 0 THEN 'Pending' WHEN h.status = 1 THEN 'Approved' WHEN h.status = 2 THEN 'Disapproved' END) AS `status`,  
                                h.status as actual_status,
                                DATE_FORMAT(h.created_date, '%Y/%m/%d %H:%i %p') AS cdate, h.created_date,
                                CASE WHEN h.pfc_no <= 10000 THEN CONCAT(fd.first_name,' ',fd.middle_name,' ', fd.family_surname) ELSE nsm.name END as applicant_name,
                                CASE WHEN h.pfc_no <= 10000 THEN fd.present_activity ELSE '' END as occupation, 
                                CASE WHEN h.pfc_no <= 10000 THEN fd.mobile_no ELSE nsm.mobile_no END  as mobile_no,
                                CASE WHEN h.pfc_no <= 10000 THEN CONCAT(pd.address1,' ', pd.address2,' ',pd.address3) ELSE nsu.address END as address
                                FROM tbl_hostel_requests  h
                                LEFT JOIN master_family_details fd ON h.name = fd.id AND h.pfc_no <= 10000
                                LEFT JOIN tbl_nopfc_sahyog_members nsm ON h.name = nsm.id AND h.pfc_no > 10000
                                LEFT JOIN master_pfc_details pd ON h.pfc_no = pd.pfc_no AND pd.is_exists = 1 AND h.pfc_no <= 10000
                                LEFT JOIN tbl_nopfc_sahyog_users nsu ON h.pfc_no = nsu.non_pfc_no AND h.pfc_no > 10000";
        $where = " WHERE h.is_deleted = 0 ";
        if ($status == 0)
        {
            $where .= " AND h.status = 0";
        }
        if ($status == 1)
        {
            $where .= " AND h.status = 1";
        }
        if ($status == 2)
        {
            $where .= " AND h.status = 2";
        }

        if ($option == 0)
        {
            $where .= " AND h.pfc_no < 10000 ";
        }

        if ($option == 1)
        {
            $where .= " AND h.pfc_no >= 10000";
        }
        $query = $query . $where . " ORDER BY h.created_date DESC ";
        return parent::executeQuery($query);
    }

    /* HOSTEL MODULE QUERIES - END */

    /* SAHYOG TRUST MODULE QUERIES - START */

    public function get_renew_details()
    {
        $query = "SELECT *, 
                    DATE_FORMAT(renew_date, '%d/%m/%Y') as rdate
                    FROM tbl_sahyog_renew";

        return parent::executeQuery($query, true);
    }

    public function get_sahyog_request($request_id)
    {
        $query = "SELECT r.id, r.pfc_no, r.vendor_id, r.status, r.remarks, 
                    DATE_FORMAT(r.created_date, '%d/%m/%Y') as cdate,
                    DATE_FORMAT(r.renewal_date, '%d/%m/%Y') as rdate
                    FROM tbl_sahyog_requests r
                    WHERE r.id = " . $request_id;

        return parent::executeQuery($query, true);
    }

    public function get_sahyog_requests($option, $status = -1, $till_date = '')
    {
        $query = "
        SELECT r.id, r.pfc_no, r.status, r.vendor_id, v.name as vendor_name,  
        (SELECT COUNT(id) FROM tbl_sahyog_request_members WHERE request_id = r.id AND category_id = 1 AND (status = -1 OR status = 0 OR status = 1 OR status = 2 OR status = 3)) AS vs,
        (SELECT COUNT(id) FROM tbl_sahyog_request_members WHERE request_id = r.id AND category_id = 1 AND status = 1) AS a_vs,
        (SELECT COUNT(id) FROM tbl_sahyog_request_members WHERE request_id = r.id AND category_id = 1 AND status = -1) AS pc_vs,
        (SELECT COUNT(id) FROM tbl_sahyog_request_members WHERE request_id = r.id AND category_id = 1 AND status = 0) AS p_vs,
        (SELECT COUNT(id) FROM tbl_sahyog_request_members WHERE request_id = r.id AND category_id = 1 AND status = 2) AS d_vs,
        (SELECT COUNT(id) FROM tbl_sahyog_request_members WHERE request_id = r.id AND category_id = 1 AND status = 3) AS c_vs,
        (SELECT COUNT(id) FROM tbl_sahyog_request_members WHERE request_id = r.id AND category_id = 2 AND (status = -1 OR status = 0 OR status = 1 OR status = 2 OR status = 3)) AS tb,
        (SELECT COUNT(id) FROM tbl_sahyog_request_members WHERE request_id = r.id AND category_id = 2 AND status = 1) AS a_tb,
        (SELECT COUNT(id) FROM tbl_sahyog_request_members WHERE request_id = r.id AND category_id = 2 AND status = -1) AS pc_tb,
        (SELECT COUNT(id) FROM tbl_sahyog_request_members WHERE request_id = r.id AND category_id = 2 AND status = 0) AS p_tb,
        (SELECT COUNT(id) FROM tbl_sahyog_request_members WHERE request_id = r.id AND category_id = 2 AND status = 2) AS d_tb,
        (SELECT COUNT(id) FROM tbl_sahyog_request_members WHERE request_id = r.id AND category_id = 2 AND status = 3) AS c_tb,
        (SELECT COUNT(id) FROM tbl_sahyog_request_members WHERE request_id = r.id AND category_id = 3 AND (status = -1 OR status = 0 OR status = 1 OR status = 2 OR status = 3)) AS vp,
        (SELECT COUNT(id) FROM tbl_sahyog_request_members WHERE request_id = r.id AND category_id = 3 AND status = 1) AS a_vp,
        (SELECT COUNT(id) FROM tbl_sahyog_request_members WHERE request_id = r.id AND category_id = 3 AND status = -1) AS pc_vp,
        (SELECT COUNT(id) FROM tbl_sahyog_request_members WHERE request_id = r.id AND category_id = 3 AND status = 0) AS p_vp,
        (SELECT COUNT(id) FROM tbl_sahyog_request_members WHERE request_id = r.id AND category_id = 3 AND status = 2) AS d_vp,
        (SELECT COUNT(id) FROM tbl_sahyog_request_members WHERE request_id = r.id AND category_id = 3 AND status = 3) AS c_vp,
        UPPER((select CONCAT('Bank Name: ',bank_name,' \n Account Name: ',account_name, ' \nAccount No: ', account_no, ' \nBranch Name: ', branch_name, ' \nIFCSC Code: ',ifsc_code) from tbl_sahyog_request_bank_details WHERE request_id = r.id and is_exists = 1)) as bank_details,
        IFNULL(DATE_FORMAT(r.application_date, '%d/%m/%Y'), '') as application_date,
        IFNULL(DATE_FORMAT(r.created_date, '%d/%m/%Y'), '') as created_date,
        CASE WHEN r.pfc_no < 10000 THEN
            (SELECT count(id) FROM master_family_details WHERE pfc_no = r.pfc_no AND is_exists = 1)
        ELSE
            (SELECT count(id) FROM tbl_nopfc_sahyog_members WHERE non_pfc_no = r.pfc_no)
        END as total_members,
        CASE WHEN r.pfc_no < 10000 THEN
            (SELECT CONCAT(first_name, ' ', middle_name, ' ', family_surname) AS name FROM master_pfc_details WHERE pfc_no = r.pfc_no AND is_exists = 1)
        ELSE
            (SELECT name FROM tbl_nopfc_sahyog_users WHERE non_pfc_no = r.pfc_no)
        END as name,
        CASE WHEN r.pfc_no < 10000 THEN
            (SELECT CONCAT(address1,' ', address2,' ', address3) as address FROM master_pfc_details WHERE pfc_no = r.pfc_no AND is_exists = 1)
        ELSE
            (SELECT address FROM tbl_nopfc_sahyog_users WHERE non_pfc_no = r.pfc_no)
        END as address,
        CASE WHEN r.pfc_no < 10000 THEN
            (SELECT city FROM master_pfc_details WHERE pfc_no = r.pfc_no AND is_exists = 1)
        ELSE
            (SELECT city FROM tbl_nopfc_sahyog_users WHERE non_pfc_no = r.pfc_no)
        END as city,
        CASE WHEN r.pfc_no < 10000 THEN
            (SELECT mobile_no FROM master_pfc_mobile_no WHERE is_deleted = 0 AND pfc_no = r.pfc_no AND mobile_name = 'Head' limit 1)
        ELSE
            (SELECT mobile_no FROM tbl_nopfc_sahyog_users WHERE non_pfc_no = r.pfc_no limit 1)
        END as mobile_no
        FROM tbl_sahyog_requests r
        LEFT JOIN master_tbl_vendors v ON v.id = r.vendor_id";

        $where = " WHERE 1 = 1";

        if ($status != -1)
        {
            $where .= " AND r.status = " . $status;
        }

        if ($option == "0")
        {
            $where .= " AND r.pfc_no < 10000 ";
        }
        else if ($option == "1")
        {
            $where .= " AND r.pfc_no >= 10000 ";
        }
        else
        {
        }

        if ($till_date != '')
        {
            $d = str_replace('/', '-', $till_date);
            $till_date = date('Y-m-d', strtotime($d));

            $where .= " AND r.created_date <= DATE_FORMAT('" . $till_date . "', '%Y-%m-%d')";
        }

        $order_by = " ORDER BY r.pfc_no";
        $query = $query . $where . $order_by;

        return parent::executeQuery($query);
    }

    public function get_sahyog_request_members_count($request_id)
    {
        $query = "SELECT count(rm.id) as count                    
                    FROM tbl_sahyog_request_members rm
                    WHERE rm.status = 1 AND rm.request_id = " . $request_id . " GROUP BY rm.member_id";

        return parent::executeQuery($query, true)->count;
    }

    public function get_sahyog_request_members($request_id)
    {
        $query = "SELECT rm.id, rm.request_id, rm.pfc_no, rm.member_id,
                    CASE WHEN rm.pfc_no < 10000 THEN
                        (SELECT CONCAT(first_name, ' ', middle_name, ' ', family_surname) from master_family_details WHERE id = rm.member_id)
                    ELSE
                        (SELECT CONCAT(first_name, ' ', middle_name, ' ', family_surname) from master_family_details WHERE id = rm.member_id)
                    END as member_name,
                    CASE WHEN rm.pfc_no < 10000 THEN
                        (SELECT mobile_no from master_family_details WHERE id = rm.member_id)
                    ELSE
                        (SELECT mobile_no from tbl_nopfc_sahyog_users WHERE id = rm.member_id)
                    END as mobile_no,
                    CASE WHEN rm.pfc_no < 10000 THEN
                        (SELECT TIMESTAMPDIFF(YEAR, birthdate, CURDATE()) from master_family_details WHERE id = rm.member_id)
                    ELSE
                        (SELECT TIMESTAMPDIFF(YEAR, birthdate, CURDATE()) from tbl_nopfc_sahyog_users WHERE id = rm.member_id)
                    END as age
                    FROM tbl_sahyog_request_members rm
                    WHERE rm.request_id = " . $request_id . " GROUP BY rm.member_id";

        return parent::executeQuery($query);
    }

    public function get_sahyog_member_categories($request_id, $member_id)
    {
        $query = "SELECT rm.id, rm.status, rm.category_id, c.name as category_name,
                    DATE_FORMAT(rm.created_date, '%d/%m/%Y') AS cdate
                    FROM tbl_sahyog_request_members rm
                    LEFT JOIN master_tbl_category c ON c.id = rm.category_id
                    WHERE rm.request_id = " . $request_id . " AND rm.member_id = " . $member_id;

        return parent::executeQuery($query);
    }

    public function get_sahyog_bank_details($request_id)
    {
        $query = "SELECT id, request_id, pfc_no, bank_name, branch_name, ifsc_code, account_name, account_no, 
                    cheque_file_name, is_exists, status,
                    DATE_FORMAT(created_date, '%d/%m/%Y') AS cdate
                    FROM tbl_sahyog_request_bank_details 
                    WHERE is_exists = 1 AND request_id = " . $request_id;

        return parent::executeQuery($query, true);
    }

    public function get_sahyog_members_activity_details($request_id)
    {
        $query = "SELECT rm.id, rm.status as actual_status, rm.category_id, c.name as category_name,
                    CASE WHEN rm.pfc_no < 10000 THEN
                        (SELECT CONCAT(first_name, ' ', middle_name, ' ', family_surname) AS name FROM master_family_details WHERE id = rm.member_id AND is_exists = 1)
                    ELSE
                        (SELECT name FROM tbl_nopfc_sahyog_users WHERE non_pfc_no = rm.pfc_no)
                    END as member_name,
                    CASE 
                        WHEN rm.status = -1 THEN
                            'Pending for Closed'
                        WHEN rm.status = 0 THEN
                            'Pending'
                        WHEN rm.status = 1 THEN
                            'Approved'
                        WHEN rm.status = 2 THEN
                            'Rejected'
                        WHEN rm.status = 3 THEN
                            'Closed'
                        WHEN rm.status = 4 THEN
                            'Not Renewed'
                        WHEN rm.status = 5 THEN
                            'Renewed'
                        ELSE
                            ''
                    END as status,
                    CASE WHEN rm.created = 1 THEN
                        (SELECT name FROM master_tbl_users WHERE id = rm.created_by)
                    ELSE
                        CASE WHEN rm.pfc_no < 10000 THEN
                            (SELECT CONCAT(first_name, ' ', middle_name, ' ', family_surname) AS name FROM master_family_details WHERE id = rm.created_by AND is_exists = 1)
                        ELSE
                            (SELECT name FROM tbl_nopfc_sahyog_users WHERE non_pfc_no = rm.created_by)
                        END
                    END as created_by,
                    CASE WHEN rm.closed = 1 THEN
                        (SELECT name FROM master_tbl_users WHERE id = rm.closed_by)
                    ELSE
                        CASE WHEN rm.pfc_no < 10000 THEN
                            (SELECT CONCAT(first_name, ' ', middle_name, ' ', family_surname) AS name FROM master_family_details WHERE id = rm.closed_by AND is_exists = 1)
                        ELSE
                            (SELECT name FROM tbl_nopfc_sahyog_users WHERE non_pfc_no = rm.closed_by)
                        END
                    END as closed_by,
                    IFNULL((SELECT name FROM master_tbl_users WHERE id = rm.approved_by), '') as approved_by,
                    IFNULL(DATE_FORMAT(rm.created_date, '%d/%m/%Y'), '') AS created_date,
                    IFNULL(DATE_FORMAT(rm.approved_date, '%d/%m/%Y'), '') AS approved_date,
                    IFNULL(DATE_FORMAT(rm.closed_date, '%d/%m/%Y'), '') AS closed_date,
                    IFNULL(DATE_FORMAT(rm.application_date, '%d/%m/%Y'), '') AS application_date
                    FROM tbl_sahyog_request_members rm
                    LEFT JOIN master_tbl_category c ON c.id = rm.category_id
                    WHERE rm.request_id = " . $request_id;

        return parent::executeQuery($query);
    }

    public function get_sahyog_bank_activity_details($request_id)
    {
        $query = "SELECT rb.id, rb.request_id, rb.pfc_no, rb.bank_name, rb.branch_name, rb.ifsc_code, 
                    rb.account_name, rb.account_no, rb.cheque_file_name, rb.is_exists,
                    CASE WHEN rb.is_exists = 1 THEN
                        'Yes'
                    ELSE
                        'No'
                    END as active,
                    CASE WHEN rb.created = 1 THEN
                        (SELECT name FROM master_tbl_users WHERE id = rb.created_by)
                    ELSE
                        CASE WHEN rb.pfc_no < 10000 THEN
                            (SELECT CONCAT(first_name, ' ', middle_name, ' ', family_surname) AS name FROM master_family_details WHERE id = rb.created_by AND is_exists = 1)
                        ELSE
                            (SELECT name FROM tbl_nopfc_sahyog_users WHERE non_pfc_no = rb.created_by)
                        END
                    END as created_by,
                    CASE WHEN rb.updated = 1 THEN
                        (SELECT name FROM master_tbl_users WHERE id = rb.updated_by)
                    ELSE
                        CASE WHEN rb.pfc_no < 10000 THEN
                            (SELECT CONCAT(first_name, ' ', middle_name, ' ', family_surname) AS name FROM master_family_details WHERE id = rb.updated_by AND is_exists = 1)
                        ELSE
                            (SELECT name FROM tbl_nopfc_sahyog_users WHERE non_pfc_no = rb.updated_by)
                        END
                    END as updated_by,
                    IFNULL(DATE_FORMAT(rb.created_date, '%d/%m/%Y'), '') AS created_date,
                    IFNULL(DATE_FORMAT(rb.updated_date, '%d/%m/%Y'), '') AS updated_date
                    FROM tbl_sahyog_request_bank_details rb
                    WHERE rb.request_id = " . $request_id;

        return parent::executeQuery($query);
    }

    public function get_user_bank_details_sahyog($pfc_no, $is_exists = -1)
    {
        $query = "SELECT b.id, b.pfc_no, b.is_exists, b.category_id, b.bank, b.account_name, b.account_no, b.branch_name, b.ifsc_code, b.file_name, r.vendor_id as vid
                                FROM tbl_requests r
                                JOIN tbl_member_bank_details b ON r.id = b.request_id";

        $where = " WHERE r.pfc_no = " . $pfc_no . " AND r.request_type = 0";
        if ($is_exists != -1)
        {
            $where .= " AND b.is_exists = " . $is_exists;
        }

        $query = $query . $where;

        return parent::executeQuery($query);
    }

    public function get_sahyog_scheme_total($start_date = '', $end_date = '')
    {
        $query = "SELECT ch.id, ch.month, ch.year, ch.paid_date,
                    SUM(ch.vs_amount) as total_vs_amount,
                    SUM(ch.vp_amount) as total_vp_amount,
                    SUM(ch.tb_amount) as total_tb_amount
                    FROM tbl_cash_help ch
                    WHERE ch.paid_date IS NOT NULL";

        if ($start_date != '' && $end_date != '')
        {
            $query .= " AND ch.paid_date BETWEEN '" . $start_date . "' AND '" . $end_date . "'";
        }

        $query .= " GROUP BY ch.paid_date ORDER BY ch.paid_date";

        return parent::executeQuery($query);
    }

    public function get_vendor_sahyog_scheme_total($start_date = '', $end_date = '')
    {
        $query = "SELECT hv.id, h.months, h.year, hv.paid_date,
                    GROUP_CONCAT(v.name) as vendor_names,
                    SUM(hv.paid_amount) as total_amount
                    FROM tbl_helped_vendors hv
                    LEFT JOIN tbl_help h ON h.id = hv.help_id
                    LEFT JOIN master_tbl_vendors v ON v.id = hv.vendor_id
                    WHERE hv.paid_date IS NOT NULL";

        if ($start_date != '' && $end_date != '')
        {
            $query .= " AND hv.paid_date BETWEEN '" . $start_date . "' AND '" . $end_date . "'";
        }

        $query .= " GROUP BY hv.paid_date ORDER BY hv.paid_date";

        return parent::executeQuery($query);
    }

    /* SAHYOG TRUST MODULE QUERIES - END */


    /* SAHYOG LOAN MODULE QUERIES - START */

    public function get_sahyog_loan_details($status, $option, $startdate)
    {
        $query = "SELECT s.id, s.pfc_no,s.loan_amt,
                                (CASE WHEN s.pfc_no <= 10000 THEN (select count(id) from master_family_details where pfc_no = s.pfc_no AND is_exists = 1) else (select count(id)+1 from tbl_nopfc_sahyog_members where non_pfc_no = s.pfc_no) end) as family_cnt, 
                                s.bank, s.account_name, s.account_no, s.branch_name, s.ifsc_code, s.file_name,
                                (CASE WHEN STATUS = 0 THEN 'Pending' WHEN STATUS = 1 THEN 'Approved' WHEN STATUS = 2 THEN 'Disapproved' END) as status, approved_amt, 
                                DATE_FORMAT(s.created_date,'%d-%m-%Y') AS cdate1, CONCAT(DATE_FORMAT(s.created_date,'%Y%m%d'),'=', DATE_FORMAT(s.created_date,'%d-%m-%Y')) as cdate,
                                (CASE WHEN s.pfc_no < 10000 THEN CONCAT(fd.first_name,' ', fd.middle_name,' ', fd.family_surname) ELSE nsm.name END) as applicant_name,
                                (CASE WHEN s.pfc_no < 10000 THEN pd.city ELSE nsu.city  END) as city,
                                (CASE WHEN s.pfc_no < 10000 THEN CONCAT(pd.first_name,' ',pd.middle_name,' ',pd.family_surname) ELSE nsu.name END) as family_head,
                                (CASE WHEN s.pfc_no < 10000 THEN fd.mobile_no ELSE nsm.mobile_no END) as mobile_no
                                FROM tbl_sahyog_loan s
                                LEFT JOIN master_family_details fd ON fd.id = s.applicant_name AND s.pfc_no < 10000
                                LEFT JOIN tbl_nopfc_sahyog_members nsm ON nsm.id = s.applicant_name AND s.pfc_no >= 10000
                                LEFT JOIN master_pfc_details pd ON pd.pfc_no =  s.pfc_no AND pd.is_exists = 1 AND s.pfc_no < 10000
                                LEFT JOIN tbl_nopfc_sahyog_users nsu ON nsu.non_pfc_no = s.pfc_no AND  nsu.non_pfc_no >= 10000";
        $where = " WHERE 1 = 1 ";
        if ($status == 0)
        {
            $where .= " AND s.status = 0";
        }
        if ($status == 1)
        {
            $where .= " AND s.status = 1";
        }
        if ($status == 2)
        {
            $where .= " AND s.status = 2";
        }

        if ($option == 0)
        {
            $where .= " AND s.pfc_no < 10000 ";
        }

        if ($option == 1)
        {
            $where .= " AND s. pfc_no >= 10000";
        }
        if ($startdate != '')
        {
//            $d = “23/09/2013”;
            $d = str_replace('/', '-', $startdate);
            $startdate = date('Y-m-d', strtotime($d));

            $where .= " AND DATE_FORMAT(s.created_date,'%Y-%m-%d') >= DATE_FORMAT('" . $startdate . "','%Y-%m-%d')";
        }
        $query = $query . $where;
        return parent::executeQuery($query);
    }

    public function get_loan_bank_details($id)
    {
        $query = "SELECT bank, account_name, account_no, branch_name, ifsc_code,file_name
                            FROM tbl_sahyog_loan
                            WHERE id = " . $id;
        return parent::executeQuery($query, true);
    }

    /* SAHYOG LOAN MODULE QUERIES - END */

    /* SAHYOG MEDICAL MODULE QUERIES - START */

    public function medical_requests($status, $option, $pfc_no)
    {
        $query = "SELECT r.id, r.pfc_no, r.member_id, r.expense_type, r.applicant_no, r.have_mediclaim, r.medical_amt, 
                    r.hospital_name, r.insurance_company, 
                    r.account_name, r.bank_name, r.account_no, r.branch_name, r.ifsc_code, r.check_file_name,
                    CASE when r.pfc_no < 10000 THEN 
                        (SELECT concat(first_name, ' ', middle_name,' ', family_surname) FROM master_family_details WHERE id = r.member_id) 
                    ELSE 
                        (SELECT name FROM tbl_nopfc_sahyog_members WHERE id = r.member_id)
                    END AS member_name,
                    CASE WHEN r.expense_type = 0 THEN 
                        'Hospitalization Expense' 
                    WHEN r.expense_type = 1 THEN 
                        'Health Insurance' 
                    WHEN r.expense_type = 2 THEN 
                        'Regular Medicines'
                    WHEN r.expense_type = 3 THEN 
                        'COVID19 Hospitalization' 
                    WHEN r.expense_type = 4 THEN 
                        'COVID19 Home Isolation' 
                    ELSE 
                        '' 
                    END as expense_type_name,
                    CASE WHEN r.expense_type = 1 THEN  
                        (select sum(insurance_amount) from tbl_medical_insurance where request_id = r.id) 
                    ELSE
                        (select sum(medical_amt) from tbl_medical_files where request_id = r.id)
                    END as applied_amount,
                    CASE WHEN r.expense_type = 1 THEN  
                        (select sum(verified_amt) from tbl_medical_insurance where request_id = r.id) 
                    ELSE
                        (select sum(verified_amt) from tbl_medical_files where request_id = r.id)
                    END as verified_amount,
                    r.approved_amt as approved_amount,
                    IFNULL(SUM(mrp.paid_amount), 0) AS paid_amount, r.status as actual_status,
                    DATE_FORMAT(mrp.paid_date,'%d/%m/%Y') as paid_date,
                    DATE_FORMAT(r.created_date,'%d/%m/%Y') as application_date
                    FROM tbl_medical_requests r
                    LEFT JOIN tbl_medical_requests_payments mrp ON r.id = mrp.request_id";

        $where = " where  r.is_deleted = 0 ";
        if ($status != -1)
        {
            $where .= " AND r.status = " . $status;
        }
        else
        {
            $where .= " AND r.status in (0)";
        }

        if ($option == 0)
        {
            $where .= " AND r.pfc_no < 10000 ";
        }

        if ($option == 1)
        {
            $where .= " AND r.pfc_no >= 10000";
        }

        if ($pfc_no != '')
        {
            $where .= " AND r.pfc_no = " . $pfc_no;
        }

        $group_by = " GROUP BY r.id";
        $query = $query . $where . $group_by;

        return parent::executeQuery($query);
    }

    public function medical_requests_pfcs($status, $option)
    {
        $query = "SELECT DISTINCT r.pfc_no
                    FROM tbl_medical_requests r
                    LEFT JOIN tbl_medical_requests_payments mrp ON r.id = mrp.request_id";

        $where = " where  r.is_deleted = 0 ";
        if ($status != -1)
        {
            $where .= " AND r.status = " . $status;
        }
        else
        {
            $where .= " AND r.status in (0)";
        }

        if ($option == 0)
        {
            $where .= " AND r.pfc_no < 10000 ";
        }

        if ($option == 1)
        {
            $where .= " AND r.pfc_no >= 10000";
        }

        $group_by = " GROUP BY r.id, r.pfc_no ORDER BY r.pfc_no";
        $query = $query . $where . $group_by;

        return parent::executeQuery($query);
    }

    public function medical_requests_through_id($request_id)
    {
        $query = "SELECT CASE WHEN r.pfc_no >= 10000 THEN
                                (SELECT name FROM tbl_nopfc_sahyog_members where non_pfc_no = r.pfc_no AND id = r.member_id) ELSE 
                                (SELECT CONCAT(pd.first_name, ' ', pd.middle_name, ' ', pd.family_surname) as name FROM master_family_details pd 
                                        WHERE pd.id = r.member_id)
                                 END as applicant_name, member_id as applicant_id, status, expense_type,
                                 CASE WHEN r.expense_type = 1 THEN  
                                    (select sum(verified_amt) from tbl_medical_insurance where request_id = r.id) 
                                ELSE
                                    (select sum(verified_amt) from tbl_medical_files where request_id = r.id)
                                END as verified_amt
                                 FROM tbl_medical_requests r";

        $where = "  ";
        if ($request_id != '')
        {
            $where .= " WHERE r.id = " . $request_id;
        }
        $query = $query . $where . ' ';
        return parent::executeQuery($query, true);
    }

    public function medical_requests_details($pfc_no, $member_id, $request_id)
    {
        $query = "select r.id, r.pfc_no, r.member_id, r.expense_type as expense_type_id, r.applicant_no, r.have_mediclaim, r.medical_amt, r.account_name, r.bank_name, r.account_no, r.branch_name, 
                        CASE WHEN r.expense_type = 1 THEN r.insurance_company ELSE r.hospital_name END as name,
                        CASE WHEN r.expense_type = 0 THEN 'Hospitalization Expense' WHEN r.expense_type = 1 THEN 'Health Insurance' WHEN r.expense_type = 2 THEN 'Regular Medicines' WHEN r.expense_type = 3 THEN 'COVID19 Hospitalization' WHEN r.expense_type = 4 THEN 'COVID19 Home Isolation' ELSE '' END as expense_type, '' as remarks,
                        date_format(r.created_date,'%d/%m/%Y') as application_date, r.status as actual_status,
                        CASE WHEN r.status = 0 THEN 'Pending' WHEN r.status = 1 THEN 'Verified' WHEN r.status = 2 THEN 'Approved' WHEN r.status = 3 THEN 'Disapproved' ELSE 'Closed' END as status,
                        CASE WHEN r.expense_type = 1 THEN  
                            (select sum(insurance_amount) from tbl_medical_insurance where request_id = r.id) 
                        ELSE
                            (select sum(medical_amt) from tbl_medical_files where request_id = r.id)
                        END as applied_amt,
                        CASE WHEN r.expense_type = 1 THEN  
                            (select sum(verified_amt) from tbl_medical_insurance where request_id = r.id) 
                        ELSE
                            (select sum(verified_amt) from tbl_medical_files where request_id = r.id)
                        END as verified_amt,
                        r.approved_amt,
                        IFNULL(sum(rp.paid_amount),0) as total_paid_amt,
                        IFNULL(GROUP_CONCAT(rp.paid_amount),0) as paid_amt,
                        IFNULL(GROUP_CONCAT(DATE_FORMAT(rp.paid_date,'%d-%m-%Y')),'') as paid_date,
                        r.ifsc_code, r.check_file_name, case when r.pfc_no < 10000 then concat(fd.first_name, ' ', fd.middle_name,' ', fd.family_surname) else nsm.name end as member_name, 
                        (CASE WHEN r.pfc_no >= 10000 THEN
                            (SELECT mobile_no FROM tbl_nopfc_sahyog_users where non_pfc_no = r.pfc_no) 
                        ELSE 
                            (SELECT mobile_no FROM master_pfc_mobile_no WHERE is_deleted = 0 AND pfc_no = r.pfc_no AND mobile_name = 'Head' LIMIT 1) 
                        END) as family_head_no, 
                        case when r.pfc_no < 10000 then fd.mobile_no else nsm.mobile_no end as mobile_no
                        from tbl_medical_requests r 
                        left join tbl_medical_requests_payments rp ON rp.request_id = r.id
                        left join master_family_details fd ON fd.id = r.member_id AND r.pfc_no < 10000
                        left join tbl_nopfc_sahyog_members nsm ON nsm.id = r.member_id AND r.pfc_no > 10000 ";

        $where = " WHERE r.is_deleted = 0 ";
        if ($pfc_no)
        {
            $where .= " AND r.pfc_no=" . $pfc_no;
        }
        if ($member_id)
        {
            $where .= " AND r.member_id=" . $member_id;
        }
        if ($request_id)
        {
            $where .= " AND r.id=" . $request_id;
        }
        $query = $query . $where . '  group by r.id ORDER BY r.created_date DESC';
        return parent::executeQuery($query);
    }

    public function get_medical_requests_yearly($pfc_no = '', $member_id = '')
    {
        $query = "SELECT pfc_no, member_id,
                      YEAR(approved_date) as approved_year,
                      IFNULL(SUM(approved_amt), 0.00) AS total_amt
                    FROM tbl_medical_requests
                    WHERE is_deleted = 0 AND (status = 2 OR status = 4)";

        if ($pfc_no != '')
        {
            $query .= " AND pfc_no = " . $pfc_no;
        }

        if ($member_id != '')
        {
            $query .= " AND member_id = " . $member_id;
        }

        $query .= " GROUP BY pfc_no, member_id, approved_year";

        return parent::executeQuery($query);
    }

    public function get_medical_requests($pfc_no)
    {
        $query = "select r.id, r.pfc_no, r.member_id, r.expense_type as expense_type_id, r.applicant_no, r.have_mediclaim, r.medical_amt, r.hospital_name, r.insurance_company, r.account_name, r.bank_name, r.account_no, r.branch_name, 
                            CASE WHEN r.expense_type = 0 THEN 'Hospitalization Expense' WHEN r.expense_type = 1 THEN 'Health Insurance' WHEN r.expense_type = 2 THEN 'Regular Medicines' WHEN r.expense_type = 3 THEN 'COVID19 Hospitalization' WHEN r.expense_type = 4 THEN 'COVID19 Home Isolation' ELSE '' END as expense_type, r.status, '' as remarks,
                            r.ifsc_code, r.check_file_name, case when r.pfc_no < 10000 then concat(fd.first_name, ' ', fd.middle_name,' ', fd.family_surname) else nsm.name end as member_name, case when r.pfc_no < 10000 then fd.mobile_no else nsm.mobile_no end as mobile_no
                            from tbl_medical_requests r 
                            left join master_family_details fd ON fd.id = r.member_id AND r.pfc_no < 10000
                            left join tbl_nopfc_sahyog_members nsm ON nsm.id = r.member_id AND r.pfc_no > 10000
                            where r.pfc_no = " . $pfc_no . " and r.is_deleted = 0";
        return parent::executeQuery($query);
    }

    public function get_medical_files($request_id, $file_type = -1)
    {
        $query = " SELECT id, request_id, file_type, file_name,medical_amt, verified_amt FROM tbl_medical_files";
        
        $where = " where request_id =  " . $request_id;
        if ($file_type != -1)
        {
            $where .= " AND file_type = " . $file_type;
        }

        $query = $query . $where;

        return parent::executeQuery($query);
    }

    public function get_medical_bank_details($request_id)
    {
        $query = "SELECT id, pfc_no, bank_name, account_name, account_no, branch_name, ifsc_code, check_file_name as file_name
                            FROM tbl_medical_requests
                            WHERE id = " . $request_id;
        return parent::executeQuery($query, true);
    }

    public function delete_medical_file($file_id)
    {
        $query = "DELETE FROM tbl_medical_files WHERE id = " . $file_id;
        $this->db->query($query);
    }

    public function get_export_medical_bank_details($startdate)
    {
        $query = "select e.id, e.pfc_no, upper(e.bank_name) as bank, upper(e.account_name) as account_name, e.account_no, upper(e.branch_name) as branch_name, 
            upper(e.ifsc_code) as ifsc_code, erp.paid_amount as approved_amt from tbl_medical_requests  e JOIN tbl_medical_requests_payments erp ON
                                e.id = erp.request_id ";
        //     where  erp.paid_date = '0000-00-00 00:00:00' ";
        $where = ' WHERE erp.paid_date IS NULL';
        if ($startdate != '')
        {
            $d = str_replace('/', '-', $startdate);
            $startdate = date('Y-m-d', strtotime($d));

            $where .= " AND erp.paid_initiate_date >= '" . $startdate . "' ";
        }

        $query = $query . $where;
        return parent::executeQuery($query);
    }

    public function get_medical_request_id($payment_id)
    {
        $query = "SELECT request_id FROM tbl_medical_requests_payments where id = " . $payment_id;
        $data = parent::executeQuery($query, true);
        return $data->request_id;
    }

    public function check_remaining_medical_payments($request_id)
    {
        $query = "select e.approved_amt, sum(ep.paid_amount), (case when e.approved_amt = sum(ep.paid_amount) then 1 else 0 end) close_request from tbl_medical_requests e 
                                    left JOIN tbl_medical_requests_payments ep on e.id = ep.request_id 
                                    where e.id = " . $request_id;
        return parent::executeQuery($query, true);
    }

    public function get_medical_request_status($file_id)
    {
        $query = "select f.request_id, mr.`status` from tbl_medical_files f 
                                left join tbl_medical_requests mr ON f.request_id = mr.id
                                where f.id =" . $file_id;
        return parent::executeQuery($query, true);
    }

    public function get_medical_bill_files($request_id)
    {
        $query = " SELECT COUNT(id) as count FROM tbl_medical_files where  request_id =  " . $request_id . " AND file_type = 2 AND verified_amt IS NULL";
        return parent::executeQuery($query, true);
    }

    public function get_insurance_request_status($id)
    {
        $query = "select f.request_id, mr.`status` from tbl_medical_insurance f 
                                left join tbl_medical_requests mr ON f.request_id = mr.id
                                where f.id =" . $id;
        return parent::executeQuery($query, true);
    }

    public function get_insurance_count($request_id)
    {
        $query = " SELECT COUNT(id) as count FROM tbl_medical_insurance where  request_id =  " . $request_id . " AND insurance_amount IS NOT NULL AND verified_amt IS NULL";
        return parent::executeQuery($query, true);
    }

    public function get_insurance_details($pfc_no, $request_id)
    {
        $query = " select mi.id, mi.request_id, mi.pfc_no, 
        case when mi.pfc_no < 10000 then concat(fd.first_name, ' ', fd.middle_name,' ', fd.family_surname) else (select name from tbl_nopfc_sahyog_members where id = mi.member_id) end as member_name, 
                                mi.insurance_amount, fd.birthdate, mi.verified_amt
                                from tbl_medical_insurance mi 
                                left join master_family_details fd ON mi.member_id = fd.id
                                where mi.request_id = " . $request_id . " and mi.pfc_no = " . $pfc_no . " AND mi.insurance_amount IS NOT NULL";
        return parent::executeQuery($query);
    }

    /* SAHYOG MEDICAL MODULE QUERIES - END */

    /* LANDMARK UNITY MODULE QUERIES - START */

    public function final_submit($pfc_no)
    {
        $query = "UPDATE tbl_pfc_requests SET is_confirm = 1, updated_date = '" . date('Y-m-d H:i:s') . "', updated_by = " . $this->session->userdata['logged_in']['USER_ID'] . " WHERE pfc_no = " . $pfc_no . " AND status = 0 AND DATE_FORMAT(created_date, '%Y-%m-%d') = CURDATE()";

        $this->db->query($query);

        $query = "UPDATE master_family_details_tmp SET is_confirm = 1, updated_date = '" . date('Y-m-d H:i:s') . "', updated_by = " . $this->session->userdata['logged_in']['USER_ID'] . " WHERE pfc_no = " . $pfc_no . " AND status = 0 AND pfc_exists = 1 AND DATE_FORMAT(created_date, '%Y-%m-%d') = CURDATE()";

        $this->db->query($query);

        $query = "UPDATE master_pfc_landline_no_tmp SET is_confirm = 1, updated_date = '" . date('Y-m-d H:i:s') . "', updated_by = " . $this->session->userdata['logged_in']['USER_ID'] . " WHERE pfc_no = " . $pfc_no . " AND status = 0 AND pfc_exists = 1 AND DATE_FORMAT(created_date, '%Y-%m-%d') = CURDATE()";

        $this->db->query($query);

        $query = "UPDATE master_pfc_mobile_no_tmp SET is_confirm = 1, updated_date = '" . date('Y-m-d H:i:s') . "', updated_by = " . $this->session->userdata['logged_in']['USER_ID'] . " WHERE pfc_no = " . $pfc_no . " AND status = 0 AND pfc_exists = 1 AND DATE_FORMAT(created_date, '%Y-%m-%d') = CURDATE()";

        $this->db->query($query);

        $query = "UPDATE master_pfc_emails_tmp SET is_confirm = 1, updated_date = '" . date('Y-m-d H:i:s') . "', updated_by = " . $this->session->userdata['logged_in']['USER_ID'] . " WHERE pfc_no = " . $pfc_no . " AND status = 0 AND pfc_exists = 1 AND DATE_FORMAT(created_date, '%Y-%m-%d') = CURDATE()";

        $this->db->query($query);
    }

    public function get_birth_death_data($type, $for_date)
    {
        $query = "select fd.id, fd.pfc_no, fd.first_name, fd.middle_name, fd.family_surname, 
                        IFNULL(fd.birthdate, '') as actual_birthdate,
                        IFNULL(DATE_FORMAT(fd.birthdate, '%d/%m/%Y'),'') as birthdate, 
                        IFNULL(DATE_FORMAT(fd.death_date, '%d/%m/%Y'),'') as death_date, 
                        pd.city, pd.vatani,
                        CASE WHEN fd.death_date IS NOT NULL THEN 
                            IFNULL(pmn.mobile_no, '')
                        ELSE 
                            CASE WHEN fd.mobile_no IS NULL OR fd.mobile_no = '' THEN
                                pmn.mobile_no
                            ELSE
                                fd.mobile_no
                            END
                        END as mobile_no,
                        CASE WHEN fd.death_date IS NOT NULL THEN 
                            pmn.whatsapp
                        ELSE 
                            CASE WHEN fd.mobile_no IS NULL OR fd.mobile_no = '' THEN
                                pmn.whatsapp
                            ELSE
                                fd.whatsapp
                            END
                        END as whatsapp,
                        CASE WHEN fd.death_date IS NOT NULL THEN 
                            1
                        ELSE 
                            CASE WHEN fd.mobile_no IS NULL OR fd.mobile_no = '' THEN
                                1
                            ELSE
                                0
                            END
                        END as mobile_type,
                        fd.is_exists, 
                        CASE WHEN pd.is_exists = '1' THEN 'Y' ELSE 'N' END as active_pfc,
                        CASE WHEN fd.is_exists = '1' THEN 'Y' ELSE 'N' END as active_member
                        from master_family_details fd
                        left join master_pfc_details pd ON fd.pfc_no = pd.pfc_no AND pd.is_exists = 1
                        LEFT JOIN master_pfc_mobile_no pmn on pmn.is_deleted = 0 AND fd.pfc_no = pmn.pfc_no and pmn.mobile_name = 'Head'";

        $where = " WHERE fd.is_deleted = 0";

        if ($type == 0)
        {
            $where .= " AND fd.birthdate IS NOT NULL";

            if ($for_date != '')
            {
                $where .= " AND DATE_FORMAT(fd.birthdate, '%d/%m') = '" . $for_date . "'";
            }
        }
        
        if ($type == 1)
        {
            $where .= " AND fd.death_date IS NOT NULL";

            if ($for_date != '')
            {
                $where .= " AND DATE_FORMAT(fd.death_date, '%d/%m') = '" . $for_date . "'";
            }
        }

        $order_by = " ORDER BY fd.display_order ASC";

        $query = $query . $where . $order_by;

        return parent::executeQuery($query);
    }

    public function get_darshika_close_date()
    {
        $query = "select id, DATE_FORMAT(close_date, '%d/%m/%Y') as close_date, remarks, created_by, DATE_FORMAT(created_date, '%d/%m/%Y') as cdate from tbl_darshika_close_date";

        return parent::executeQuery($query);
    }

    public function pfc_details($vatani, $sampraday, $gachchh, $country, $cities, $active = '')
    {
        $query = "SELECT pd.id, pd.pfc_no, pd.vatani, pd.sampraday, pd.gachchh, pd.first_name, pd.middle_name, 
                    pd.grand_father_name, pd.family_surname, pd.postal_surname, pd.nick_name, pd.is_exists,
                    IFNULL(pd.address1,'') as address1, IFNULL(pd.address2,'') as address2, 
                    IFNULL(pd.address3,'') as address3, IFNULL(pd.sub_city,'') as sub_city, 
                    IFNULL(pd.city,'') as city, IFNULL(pd.pincode,'') as pincode, 
                    IFNULL(pd.state,'') as state, IFNULL(pd.country,'') as country, 
                    CASE WHEN pd.is_exists = '1' THEN 'Yes' ELSE 'No' END as active,
                    IFNULL(DATE_FORMAT(pd.created_date, '%d/%m/%Y %h:%i'),'') as created_date, 
                    IFNULL(DATE_FORMAT(pd.updated_date, '%d/%m/%Y %h:%i'),'') as updated_date 
                    FROM master_pfc_details as pd";

        $where = " WHERE 1 = 1 ";
        if ($vatani != "")
        {
            $where .= " AND pd.vatani = '" . $vatani . "'";
        }
        if ($sampraday != "")
        {
            $where .= " AND pd.sampraday = '" . $sampraday . "'";
        }
        if ($gachchh != "")
        {
            $where .= " AND pd.gachchh = '" . $gachchh . "'";
        }
        if ($country != "")
        {
            $where .= " AND pd.country = '" . $country . "'";
        }
        if ($cities != "")
        {
            $where .= " AND pd.city IN (" . $cities . ")";
        }
        if ($active != "")
        {
            $where .= " AND pd.is_exists = " . $active;
        }

        $group_by = " GROUP BY pd.pfc_no";
        $query = $query . $where . $group_by;

        return parent::executeQuery($query);
    }

    public function family_members_details($vatani, $sampraday, $gachchh, $country, $cities, $active = '')
    {
        $query = "SELECT fd.id, fd.pfc_no, fd.first_name, fd.middle_name, fd.family_surname, 
                        fd.mobile_no, fd.send_sms, fd.whatsapp, 
                        IFNULL(fd.relation_with_head,'') as relation, IFNULL(fd.gender,'') as gender, 
                        IFNULL(fd.marital_status,'') as marital_status, 
                        IFNULL(DATE_FORMAT(fd.birthdate, '%d/%m/%Y'),'') as birthdate, 
                        TIMESTAMPDIFF(YEAR, fd.birthdate, CURDATE()) as age,
                        IFNULL(fd.degree,'') as degree, IFNULL(fd.study_detail,'') as study_detail, 
                        IFNULL(fd.present_activity,'') as present_activity, 
                        IFNULL(fd.blood_group,'') as blood_group, 
                        IFNULL(fd.fil_name, '') as fil_name, IFNULL(fd.fil_vatani, '') as fil_vatani, 
                        IFNULL(DATE_FORMAT(fd.death_date, '%d/%m/%Y'),'') as death_date, 
                        IFNULL(fd.file_name,'') as file_name,                        
                        CASE WHEN fd.gender = 'M' THEN 'Male' WHEN fd.gender = 'F' THEN 'Female' ELSE '' END as gender_name,
                        CASE WHEN fd.send_sms = 1 THEN 'Yes' ELSE 'No' END as send_sms_name,
                        CASE WHEN fd.whatsapp = 1 THEN 'Yes' ELSE 'No' END as whatsapp_name,
                        CASE WHEN fd.is_exists = '1' THEN 'Yes' ELSE 'No' END as active,
                        IFNULL(DATE_FORMAT(fd.created_date, '%d/%m/%Y %h:%i'),'') as created_date, 
                        IFNULL(DATE_FORMAT(fd.updated_date, '%d/%m/%Y %h:%i'),'') as updated_date, 
                        fd.is_exists, fd.display_order, pd.city, pd.country
                        FROM master_family_details fd
                        LEFT JOIN master_pfc_details pd ON pd.pfc_no = fd.pfc_no";

        $where = " WHERE fd.is_deleted = 0 ";
        if ($vatani != "")
        {
            $where .= " AND pd.vatani = '" . $vatani . "'";
        }
        if ($sampraday != "")
        {
            $where .= " AND pd.sampraday = '" . $sampraday . "'";
        }
        if ($gachchh != "")
        {
            $where .= " AND pd.gachchh = '" . $gachchh . "'";
        }
        if ($country != "")
        {
            $where .= " AND pd.country = '" . $country . "'";
        }
        if ($cities != "")
        {
            $where .= " AND pd.city IN (" . $cities . ")";
        }
        if ($active != "")
        {
            $where .= " AND fd.is_exists = " . $active;
        }

        $order_by = " ORDER BY fd.pfc_no, fd.display_order";
        $query = $query . $where . $order_by;

        return parent::executeQuery($query);
    }

    public function get_pfc_details($pfc_no)
    {
        $query = "SELECT pd.pfc_no, pd.vatani, pd.sampraday, pd.gachchh, pd.first_name, pd.middle_name, pd.grand_father_name, pd.family_surname, pd.postal_surname, pd.nick_name, 
                                IFNULL(pd.address1,'') as address1, IFNULL(pd.address2,'') as address2, 
                                IFNULL(pd.address3,'') as address3, IFNULL(pd.sub_city,'') as sub_city, 
                                IFNULL(pd.city,'') as city, IFNULL(pd.pincode,'') as pincode, 
                                IFNULL(pd.state,'') as state, IFNULL(pd.country,'') as country, IFNULL(fd.file_name,'') as file_name
                                FROM master_pfc_details as pd
                                LEFT JOIN master_family_details fd ON pd.pfc_no = fd.pfc_no AND fd.is_exists = 1 AND fd.relation_with_head = 'SELF'";

        $where = " WHERE pd.is_exists = 1 ";
        if ($pfc_no != '')
        {
            $where .= " AND pd.pfc_no = " . $pfc_no;
        }

        $order_by = " ORDER BY pd.pfc_no ";

        $query = $query . $where . $order_by;

        return parent::executeQuery($query, true);
    }

    public function get_landline_numbers($pfc_no)
    {
        $query = "SELECT id, IFNULL(landline_name, '') as landline_name, IFNULL(landline_no, '') as landline_no
                                FROM master_pfc_landline_no";

        $where = " WHERE is_deleted = 0 ";
        if ($pfc_no != '')
        {
            $where .= " AND pfc_no = " . $pfc_no;
        }

        $order_by = " ORDER BY pfc_no ";

        $query = $query . $where . $order_by;

        return parent::executeQuery($query);
    }

    public function get_mobile_numbers($pfc_no)
    {
        $query = "SELECT id, IFNULL(mobile_name, '') as mobile_name, IFNULL(mobile_no, '') as mobile_no, send_sms, whatsapp,
                                CASE WHEN send_sms = '1' THEN 'Yes' ELSE 'No' END as send_sms_name,
                                CASE WHEN whatsapp = '1' THEN 'Yes' ELSE 'No' END as whatsapp_name
                                FROM master_pfc_mobile_no";

        $where = " WHERE is_deleted = 0 ";
        if ($pfc_no != '')
        {
            $where .= " AND pfc_no = " . $pfc_no;
        }

        $order_by = " ORDER BY pfc_no ";

        $query = $query . $where . $order_by;

        return parent::executeQuery($query);
    }

    public function get_emails($pfc_no)
    {
        $query = "SELECT id, IFNULL(email_name, '') as email_name, IFNULL(email_address, '') as email_address, send_email,
                                CASE WHEN send_email = '1' THEN 'Yes' ELSE 'No' END as send_email_name
                                FROM master_pfc_emails";

        $where = " WHERE is_deleted = 0 ";
        if ($pfc_no != '')
        {
            $where .= " AND pfc_no = " . $pfc_no;
        }

        $order_by = " ORDER BY pfc_no ";

        $query = $query . $where . $order_by;

        return parent::executeQuery($query);
    }

    public function get_existing_family_members_count($pfc_no)
    {
        $query = "SELECT COUNT(id) as count FROM master_family_details 
                    WHERE is_exists = 1 AND pfc_no =  " . $pfc_no;

        return parent::executeQuery($query, TRUE)->count;
    }

    public function get_existing_family_members($pfc_no)
    {
        $query = " select id, pfc_no, first_name, middle_name, family_surname, mobile_no, send_sms, whatsapp, 
                                IFNULL(relation_with_head,'') as relation, IFNULL(gender,'') as gender, 
                                ifnull(marital_status,'') as marital_status, birthdate as actual_birthdate, ifnull(DATE_FORMAT(birthdate, '%d/%m/%Y'),'') as birthdate, 
                                ifnull(degree,'') as degree, ifnull(study_detail,'') as study_detail, 
                                ifnull(present_activity,'') as present_activity, ifnull(blood_group,'') as blood_group, 
                                ifnull(fil_name, '') as fil_name, ifnull(fil_vatani, '') as fil_vatani, 
                                ifnull(DATE_FORMAT(death_date, '%d/%m/%Y'),'') as death_date, ifnull(file_name,'') as file_name,
                                CASE WHEN gender = 'M' THEN 'Male' WHEN gender = 'F' THEN 'Female' ELSE '' END as gender_name,
                                CASE WHEN send_sms = 1 THEN 'Yes' ELSE 'No' END as send_sms_name,
                                CASE WHEN whatsapp = 1 THEN 'Yes' ELSE 'No' END as whatsapp_name,
                                is_exists, CASE WHEN is_exists = '1' THEN 'Yes' ELSE 'No' END as active, file_name
                                from master_family_details where is_exists = 1 AND pfc_no =  " . $pfc_no . " ORDER BY display_order ASC";

        return parent::executeQuery($query);
    }

    public function get_family_members($pfc_no)
    {
        $query = " select id, pfc_no, first_name, middle_name, family_surname, mobile_no, send_sms, whatsapp, 
                                IFNULL(relation_with_head,'') as relation, IFNULL(gender,'') as gender, 
                                ifnull(marital_status,'') as marital_status, ifnull(DATE_FORMAT(birthdate, '%d/%m/%Y'),'') as birthdate, 
                                TIMESTAMPDIFF(YEAR, birthdate, CURDATE()) as age,
                                ifnull(degree,'') as degree, ifnull(study_detail,'') as study_detail, 
                                ifnull(present_activity,'') as present_activity, ifnull(blood_group,'') as blood_group, 
                                ifnull(fil_name, '') as fil_name, ifnull(fil_vatani, '') as fil_vatani, 
                                ifnull(DATE_FORMAT(death_date, '%d/%m/%Y'),'') as death_date, ifnull(file_name,'') as file_name,
                                CASE WHEN gender = 'M' THEN 'Male' WHEN gender = 'F' THEN 'Female' ELSE '' END as gender_name,
                                CASE WHEN send_sms = 1 THEN 'Yes' ELSE 'No' END as send_sms_name,
                                CASE WHEN whatsapp = 1 THEN 'Yes' ELSE 'No' END as whatsapp_name,
                                is_exists, CASE WHEN is_exists = '1' THEN 'Yes' ELSE 'No' END as active, file_name
                                from master_family_details where pfc_no =  " . $pfc_no . " AND death_date IS NULL ORDER BY display_order ASC";
                                
        $query1 = " select id, pfc_no, first_name, middle_name, family_surname, mobile_no, send_sms, whatsapp, 
                                IFNULL(relation_with_head,'') as relation, IFNULL(gender,'') as gender, 
                                ifnull(marital_status,'') as marital_status, ifnull(DATE_FORMAT(birthdate, '%d/%m/%Y'),'') as birthdate, 
                                TIMESTAMPDIFF(YEAR, birthdate, CURDATE()) as age,
                                ifnull(degree,'') as degree, ifnull(study_detail,'') as study_detail, 
                                ifnull(present_activity,'') as present_activity, ifnull(blood_group,'') as blood_group, 
                                ifnull(fil_name, '') as fil_name, ifnull(fil_vatani, '') as fil_vatani, 
                                ifnull(DATE_FORMAT(death_date, '%d/%m/%Y'),'') as death_date, ifnull(file_name,'') as file_name,
                                CASE WHEN gender = 'M' THEN 'Male' WHEN gender = 'F' THEN 'Female' ELSE '' END as gender_name,
                                CASE WHEN send_sms = 1 THEN 'Yes' ELSE 'No' END as send_sms_name,
                                CASE WHEN whatsapp = 1 THEN 'Yes' ELSE 'No' END as whatsapp_name,
                                is_exists, CASE WHEN is_exists = '1' THEN 'Yes' ELSE 'No' END as active, file_name
                                from master_family_details where pfc_no =  " . $pfc_no . " AND death_date IS NOT NULL ORDER BY display_order ASC";

        $data = parent::executeQuery($query);
        $data1 = parent::executeQuery($query1);
        
        return array_merge((array) $data, (array) $data1);
    }

    public function get_other_family_members($pfc_no, $display_order)
    {
        $query = " select id, pfc_no, first_name, middle_name, family_surname, mobile_no, send_sms, whatsapp, 
                                IFNULL(relation_with_head,'') as relation, IFNULL(gender,'') as gender, 
                                ifnull(marital_status,'') as marital_status, ifnull(DATE_FORMAT(birthdate, '%d/%m/%Y'),'') as birthdate, 
                                ifnull(degree,'') as degree, ifnull(study_detail,'') as study_detail, 
                                ifnull(present_activity,'') as present_activity, ifnull(blood_group,'') as blood_group, 
                                ifnull(fil_name, '') as fil_name, ifnull(fil_vatani, '') as fil_vatani, 
                                ifnull(DATE_FORMAT(death_date, '%d/%m/%Y'),'') as death_date, ifnull(file_name,'') as file_name,
                                CASE WHEN gender = 'M' THEN 'Male' WHEN gender = 'F' THEN 'Female' ELSE '' END as gender_name,
                                CASE WHEN send_sms = 1 THEN 'Yes' ELSE 'No' END as send_sms_name,
                                CASE WHEN whatsapp = 1 THEN 'Yes' ELSE 'No' END as whatsapp_name,
                                is_exists, CASE WHEN is_exists = '1' THEN 'Yes' ELSE 'No' END as active, file_name
                                from master_family_details where pfc_no =  " . $pfc_no . " AND display_order >= " . $display_order;

        return parent::executeQuery($query);
    }

    public function get_family_member_details($pfc_no, $member_id)
    {
        $query = " select id, pfc_no, first_name, middle_name, family_surname, mobile_no, send_sms, whatsapp, 
                                IFNULL(relation_with_head,'') as relation, IFNULL(gender,'') as gender, 
                                ifnull(marital_status,'') as marital_status, ifnull(DATE_FORMAT(birthdate, '%d/%m/%Y'),'') as birthdate, 
                                ifnull(degree,'') as degree, ifnull(study_detail,'') as study_detail, 
                                ifnull(present_activity,'') as present_activity, ifnull(blood_group,'') as blood_group, 
                                ifnull(fil_name, '') as fil_name, ifnull(fil_vatani, '') as fil_vatani, 
                                ifnull(DATE_FORMAT(death_date, '%d/%m/%Y'),'') as death_date, ifnull(file_name,'') as file_name,
                                CASE WHEN gender = 'M' THEN 'Male' WHEN gender = 'F' THEN 'Female' ELSE '' END as gender_name,
                                CASE WHEN send_sms = 1 THEN 'Yes' ELSE 'No' END as send_sms_name,
                                CASE WHEN whatsapp = 1 THEN 'Yes' ELSE 'No' END as whatsapp_name,
                                is_exists, CASE WHEN is_exists = '1' THEN 'Yes' ELSE 'No' END as active
                                from master_family_details where pfc_no =  " . $pfc_no . " AND id = " . $member_id;

        return parent::executeQuery($query, true);
    }

    public function get_landline_number($pfc_no, $landline_name, $landline_no)
    {
        $query = "SELECT id FROM master_pfc_landline_no
                    WHERE pfc_no = " . $pfc_no . " AND landline_name = '" . $landline_name . "' AND landline_no = " . $landline_no;

        return parent::executeQuery($query, true);
    }

    public function get_mobile_number($pfc_no, $mobile_name, $mobile_no)
    {
        $query = "SELECT id FROM master_pfc_mobile_no
                    WHERE pfc_no = " . $pfc_no . " AND mobile_name = '" . $mobile_name . "' AND mobile_no = '" . $mobile_no . "'";

        return parent::executeQuery($query, true);
    }

    public function get_email($pfc_no, $email_name, $email_address)
    {
        $query = "SELECT id FROM master_pfc_emails
                    WHERE pfc_no = " . $pfc_no . " AND email_name = '" . $email_name . "' AND email_address = '" . $email_address . "'";

        return parent::executeQuery($query, true);
    }

    public function get_relations()
    {
        $query = "SELECT id, name, created_by, DATE_FORMAT(created_date, '%d/%m/%Y') as created_date, updated_by, DATE_FORMAT(updated_date, '%d/%m/%Y') as updated_date FROM master_relations";

        return parent::executeQuery($query);
    }

    public function get_relation($name)
    {
        $query = "SELECT id, name, created_by, DATE_FORMAT(created_date, '%d/%m/%Y') as created_date, updated_by, DATE_FORMAT(updated_date, '%d/%m/%Y') as updated_date FROM master_relations";

        $where = '';
        if ($name != '')
        {
            $where .= " WHERE name = '" . $name . "'";
        }

        $query = $query . $where;

        return parent::executeQuery($query, true);
    }

    public function get_family_surnames()
    {
        $query = "SELECT id, name, created_by, DATE_FORMAT(created_date, '%d/%m/%Y') as created_date, updated_by, DATE_FORMAT(updated_date, '%d/%m/%Y') as updated_date FROM master_family_surnames";

        return parent::executeQuery($query);
    }

    public function get_family_surname($name)
    {
        $query = "SELECT id, name, created_by, DATE_FORMAT(created_date, '%d/%m/%Y') as created_date, updated_by, DATE_FORMAT(updated_date, '%d/%m/%Y') as updated_date FROM master_family_surnames";

        $where = '';
        if ($name != '')
        {
            $where .= " WHERE name = '" . $name . "'";
        }

        $query = $query . $where;

        return parent::executeQuery($query, true);
    }

    public function get_groups()
    {
        $query = "SELECT id, group_name, group_details, vatani, sampraday, gachchh, city, country, created_by, DATE_FORMAT(created_date, '%d/%m/%Y') as created_date, updated_by, DATE_FORMAT(updated_date, '%d/%m/%Y') as updated_date FROM master_groups";

        return parent::executeQuery($query);
    }

    public function get_group($id)
    {
        $query = "SELECT id, group_name, group_details, vatani, sampraday, gachchh, city, country, created_by, DATE_FORMAT(created_date, '%d/%m/%Y') as created_date, updated_by, DATE_FORMAT(updated_date, '%d/%m/%Y') as updated_date FROM master_groups WHERE id = " . $id;

        return parent::executeQuery($query, true);
    }

    public function get_group_tasks($status, $type = -1)
    {
        $created_by = '';
        if ($type == 0)
        {
            $created_by = " AND created_by IS NULL";
        }
        else if ($type == 1)
        {
            $created_by = " AND created_by IS NOT NULL";
        }

        $query = "SELECT table1.pfc_no, table1.head_name, table1.created_date, table1.cdate, table1.udate
                    FROM
                    (
                        SELECT pfc_no,  
                        (SELECT CONCAT(pd.first_name, ' ', pd.middle_name, ' ', pd.family_surname) as name FROM master_pfc_details pd where pd.pfc_no = pr.pfc_no AND pd.is_exists = 1) as head_name, 
                        DATE_FORMAT(created_date, '%d/%m/%Y') AS cdate, created_date,
                        DATE_FORMAT(updated_date, '%d/%m/%Y') AS udate 
                        FROM tbl_pfc_requests pr
                        WHERE is_confirm = 1 AND status = " . $status . $created_by . 
                        " UNION
                        SELECT pfc_no,  
                        (SELECT CONCAT(pd.first_name, ' ', pd.middle_name, ' ', pd.family_surname) as name FROM master_pfc_details pd where pd.pfc_no = pl.pfc_no AND pd.is_exists = 1) as head_name, 
                        DATE_FORMAT(created_date, '%d/%m/%Y') AS cdate, created_date,
                        DATE_FORMAT(updated_date, '%d/%m/%Y') AS udate 
                        FROM master_pfc_landline_no_tmp pl
                        WHERE is_confirm = 1 AND pfc_exists = 1 AND status = " . $status . $created_by .
                        " UNION
                        SELECT pfc_no,  
                        (SELECT CONCAT(pd.first_name, ' ', pd.middle_name, ' ', pd.family_surname) as name FROM master_pfc_details pd where pd.pfc_no = pm.pfc_no AND pd.is_exists = 1) as head_name, 
                        DATE_FORMAT(created_date, '%d/%m/%Y') AS cdate, created_date,
                        DATE_FORMAT(updated_date, '%d/%m/%Y') AS udate 
                        FROM master_pfc_mobile_no_tmp pm
                        WHERE is_confirm = 1 AND pfc_exists = 1 AND status = " . $status . $created_by . 
                        " UNION
                        SELECT pfc_no,  
                        (SELECT CONCAT(pd.first_name, ' ', pd.middle_name, ' ', pd.family_surname) as name FROM master_pfc_details pd where pd.pfc_no = pe.pfc_no AND pd.is_exists = 1) as head_name, 
                        DATE_FORMAT(created_date, '%d/%m/%Y') AS cdate, created_date,
                        DATE_FORMAT(updated_date, '%d/%m/%Y') AS udate 
                        FROM master_pfc_emails_tmp pe
                        WHERE is_confirm = 1 AND pfc_exists = 1 AND status = " . $status . $created_by . "
                    ) table1 group by table1.pfc_no order by table1.created_date DESC";

        return parent::executeQuery($query);
    }

    public function get_tasks($pfc_no, $status, $type = -1)
    {
        $query = "SELECT CASE WHEN pc.member_id IS NOT NULL THEN
                                (SELECT CONCAT(fd.first_name, ' ', fd.middle_name, ' ', fd.family_surname) as name FROM master_family_details fd WHERE fd.id = pc.member_id) ELSE
                                (SELECT CONCAT(pd.first_name, ' ', pd.middle_name, ' ', pd.family_surname) as name FROM master_pfc_details pd where pd.pfc_no = pc.pfc_no AND pd.is_exists = 1) END as member_name,
                                pc.id, pc.pfc_no, pc.member_id, pc.field_display_name, pc.field_name, pc.field_value, pc.status as actual_status,
                                CASE WHEN pc.member_id IS NOT NULL THEN
                                (SELECT LOWER(relation_with_head) as relation FROM master_family_details fd WHERE fd.id = pc.member_id) END as relation,
                                CASE WHEN pc.status = 0 THEN 'Pending' WHEN pc.status = 1 THEN 'Approved' ELSE 'Rejected' END as status, pc.request_type as actual_request_type,
                                CASE WHEN pc.request_type = 1 THEN 'Delete' ELSE 'Update' END as request_type, 
                                pc.created_by,
                                CASE WHEN pc.created_by IS NOT NULL THEN (SELECT name from master_tbl_users WHERE id = pc.created_by) ELSE '' END AS created_by_name, 
                                DATE_FORMAT(pc.created_date, '%d/%m/%Y') AS cdate, DATE_FORMAT(pc.updated_date, '%d/%m/%Y') AS udate 
                                FROM tbl_pfc_requests pc";

        $where = " where pc.is_confirm = 1 ";

        if ($pfc_no != -1)
        {
            $where .= " AND pc.pfc_no = " . $pfc_no;
        }

        if ($status != -1)
        {
            $where .= " AND pc.status = " . $status;
        }

        if ($type == 0)
        {
            $where .= " AND pc.created_by IS NULL";
        }
        else if ($type == 1)
        {
            $where .= " AND pc.created_by IS NOT NULL";
        }

        $query = $query . $where;

        return parent::executeQuery($query);
    }

    public function get_task($id) 
    {
        $query = "SELECT CASE WHEN pc.member_id IS NOT NULL THEN
                                (SELECT CONCAT(fd.first_name, ' ', fd.middle_name, ' ', fd.family_surname) as name FROM master_family_details fd WHERE fd.id = pc.member_id) ELSE
                                (SELECT CONCAT(pd.first_name, ' ', pd.middle_name, ' ', pd.family_surname) as name FROM master_pfc_details pd where pd.pfc_no = pc.pfc_no AND pd.is_exists = 1)
                                 END as member_name, pc.id, pc.pfc_no, pc.member_id, pc.field_display_name, pc.field_name, pc.field_value, pc.status as actual_status,
                                CASE WHEN pc.status = 0 THEN 'Pending' WHEN pc.status = 1 THEN 'Approved' ELSE 'Rejected' END as status, pc.request_type as actual_request_type,
                                CASE WHEN pc.request_type = 1 THEN 'Delete' ELSE 'Update' END as request_type FROM tbl_pfc_requests pc";

        $where = " where pc.is_confirm = 1 ";
        if ($id != -1)
        {
            $where .= " AND pc.id = " . $id;
        }

        $query = $query . $where;

        return parent::executeQuery($query, true);
    }

    public function get_original_value($pfc_no, $member_id, $field_name, $field_id, $table_name)
    {
        $query = "select " . $field_name . " as original_value FROM " . $table_name;

        $where = " where pfc_no = " . $pfc_no;
        if ($member_id != NULL)
        {
            $where .= " AND id = " . $member_id;
        }
        else if ($field_id != NULL)
        {
            $where .= " AND id = " . $field_id;
        }

        $query = $query . $where;

        $data = parent::executeQuery($query, 1);

        return $data->original_value;
    }

    /*public function calculate_group($country, $city, $vatani, $sampraday, $gachchh)
    {
        $group = $this->get_group($city_vatani_code);
        $groups = array();

        $global_code = '';
        $country_code = strtoupper(substr($country, 0, 1));
        $city_code = strtoupper(substr($city, 0, 1));
        $vatani_code = strtoupper(substr($vatani, 0, 1));
        $sampraday_code = strtoupper(substr($sampraday, 0, 1));
        $gachchh_code = strtoupper(substr($gachchh, 0, 1));

        $city_vatani_code = $city_code . $vatani_code;
        $city_vatani_sampraday_code = $sampraday_code == "D" ? $city_vatani_code . $sampraday_code : '';
        $city_vatani_gachhh_code = $city_vatani_code . $gachchh_code;

        if ($country != 'India')
            $country_code = 'N';

        $group = $this->get_group($city_vatani_code);
        if ($group == '')
        {
            if ($country == 'India')
            {
                $country_code = 'R' . $country_code;
            }
        }
        else
        {
            if ($country == 'India')
            {
                $country_code = 'A' . $country_code;
                $global_code = 'AIDK';
            }
        }                

        $country_vatani_code = $country_code . $vatani_code;
        $country_vatani_sampraday_code = $sampraday_code == "D" ? $country_vatani_code . $sampraday_code : '';
        $country_vatani_gachhh_code = $country_vatani_code . $gachchh_code;

        array_push($groups, $this->get_group($country_vatani_code));
        array_push($groups, $this->get_group($country_vatani_sampraday_code));
        array_push($groups, $this->get_group($country_vatani_gachhh_code));

        array_push($groups, $this->get_group($city_vatani_code));
        array_push($groups, $this->get_group($city_vatani_sampraday_code));
        array_push($groups, $this->get_group($city_vatani_gachhh_code));

        array_push($groups, $this->get_group($global_code));

        return array_filter($groups);
    }*/

    public function get_new_family($status, $type = -1)
    {
        $query = "select pdt.id, pdt.pfc_no, pdt.first_name, pdt.middle_name, pdt.family_surname, pdt.postal_surname, pdt.vatani, pdt.sampraday, pdt.gachchh, pdt.city, pdt.country, pdt.status as actual_status, pdt.pfc_exists,
                                CASE WHEN pdt.status = 0 THEN 'Pending' WHEN pdt.status = 1 THEN 'Approved' ELSE 'Rejected' END as status, 
                                DATE_FORMAT(pdt.created_date, '%d/%m/%Y') AS cdate, DATE_FORMAT(pdt.updated_date, '%d/%m/%Y') AS udate,
                                pdt.created_by, u.name as created_by_name 
                                from master_pfc_details_tmp pdt
                                LEFT JOIN master_tbl_users u ON u.id = pdt.created_by";

        $where = " where pdt.pfc_exists = 0 ";
        if ($status != -1)
        {
            $where .= " AND pdt.status = " . $status;
        }

        if ($type == 0)
        {
            $where .= " AND pdt.created_by IS NULL";
        }
        else if ($type == 1)
        {
            $where .= " AND pdt.created_by IS NOT NULL";
        }

        $query = $query . $where . $group_by;

        return parent::executeQuery($query);
    }

    public function get_new_members($status, $type = -1)
    {
        $query = "select fdt.id, fdt.pfc_no, fdt.first_name, fdt.middle_name, fdt.family_surname, fdt.mobile_no, fdt.send_sms, fdt.whatsapp, 
                                IFNULL(fdt.relation_with_head,'') as relation, IFNULL(fdt.gender,'') as gender, 
                                ifnull(fdt.marital_status,'') as marital_status, ifnull(DATE_FORMAT(fdt.birthdate, '%d/%m/%Y'),'') as birthdate, 
                                ifnull(fdt.degree,'') as degree, ifnull(fdt.study_detail,'') as study_detail, 
                                ifnull(fdt.present_activity,'') as present_activity, ifnull(fdt.blood_group,'') as blood_group, 
                                ifnull(fdt.fil_name, '') as fil_name, ifnull(fdt.fil_vatani, '') as fil_vatani, 
                                ifnull(DATE_FORMAT(fdt.death_date, '%d/%m/%Y'),'') as death_date, ifnull(fdt.file_name,'') as file_name,
                                CASE WHEN fdt.gender = 'M' THEN 'Male' WHEN fdt.gender = 'F' THEN 'Female' ELSE '' END as gender_name,
                                CASE WHEN fdt.send_sms = 1 THEN 'Yes' ELSE 'No' END as send_sms_name,
                                CASE WHEN fdt.whatsapp = 1 THEN 'Yes' ELSE 'No' END as whatsapp_name,
                                fdt.is_exists, 
                                CASE WHEN fdt.is_exists = '1' THEN 'Yes' ELSE 'No' END as active, 
                                fdt.file_name, fdt.status as actual_status, fdt.pfc_exists,
                                CASE WHEN fdt.status = 0 THEN 'Pending' WHEN fdt.status = 1 THEN 'Approved' ELSE 'Rejected' END as status, 
                                DATE_FORMAT(fdt.created_date, '%d/%m/%Y') AS cdate, DATE_FORMAT(fdt.updated_date, '%d/%m/%Y') AS udate,
                                fdt.created_by, u.name as created_by_name
                                from master_family_details_tmp fdt
                                LEFT JOIN master_tbl_users u ON u.id = fdt.created_by";

        $where = " where fdt.pfc_exists = 1 AND fdt.is_confirm = 1 ";
        if ($status != -1)
        {
            $where .= " AND fdt.status = " . $status;
        }

        if ($type == 0)
        {
            $where .= " AND fdt.created_by IS NULL";
        }
        else if ($type == 1)
        {
            $where .= " AND fdt.created_by IS NOT NULL";
        }

        $query = $query . $where;

        return parent::executeQuery($query);
    }

    public function get_new_landline_numbers($pfc_no, $status, $type = -1)
    {
        $query = "SELECT plt.id, plt.pfc_no, plt.landline_name, plt.landline_no, plt.status as actual_status, plt.pfc_exists,
                                CASE WHEN plt.status = 0 THEN 'Pending' WHEN plt.status = 1 THEN 'Approved' ELSE 'Rejected' END as status, 
                                DATE_FORMAT(plt.created_date, '%d/%m/%Y') AS cdate, DATE_FORMAT(plt.updated_date, '%d/%m/%Y') AS udate,
                                plt.created_by, u.name as created_by_name
                                FROM master_pfc_landline_no_tmp plt
                                LEFT JOIN master_tbl_users u ON u.id = plt.created_by";

        $where = " where plt.pfc_exists = 1 AND plt.is_confirm = 1 ";
        
        if ($pfc_no != -1)
        {
            $where .= " AND plt.pfc_no = " . $pfc_no;
        }
        
        if ($status != -1)
        {
            $where .= " AND plt.status = " . $status;
        }

        if ($type == 0)
        {
            $where .= " AND plt.created_by IS NULL";
        }
        else if ($type == 1)
        {
            $where .= " AND plt.created_by IS NOT NULL";
        }

        $query = $query . $where;

        return parent::executeQuery($query);
    }

    public function get_new_mobile_numbers($pfc_no, $status, $type = -1)
    {
        $query = "SELECT pmt.id, pmt.pfc_no, pmt.mobile_name, pmt.mobile_no, pmt.send_sms, pmt.whatsapp, 
                                pmt.status as actual_status, pmt.pfc_exists,
                                CASE WHEN pmt.send_sms = 1 THEN 'Yes' ELSE 'No' END as send_sms_name,
                                CASE WHEN pmt.whatsapp = 1 THEN 'Yes' ELSE 'No' END as whatsapp_name,
                                CASE WHEN pmt.status = 0 THEN 'Pending' WHEN pmt.status = 1 THEN 'Approved' ELSE 'Rejected' END as status, 
                                DATE_FORMAT(pmt.created_date, '%d/%m/%Y') AS cdate, DATE_FORMAT(pmt.updated_date, '%d/%m/%Y') AS udate,
                                pmt.created_by, u.name as created_by_name
                                FROM master_pfc_mobile_no_tmp pmt
                                LEFT JOIN master_tbl_users u ON u.id = pmt.created_by";

        $where = " where pmt.pfc_exists = 1 AND pmt.is_confirm = 1 ";

        if ($pfc_no != -1)
        {
            $where .= " AND pmt.pfc_no = " . $pfc_no;
        }

        if ($status != -1)
        {
            $where .= " AND pmt.status = " . $status;
        }

        if ($type == 0)
        {
            $where .= " AND pmt.created_by IS NULL";
        }
        else if ($type == 1)
        {
            $where .= " AND pmt.created_by IS NOT NULL";
        }

        $query = $query . $where;

        return parent::executeQuery($query);
    }

    public function get_new_emails($pfc_no, $status, $type = -1)
    {
        $query = "SELECT pet.id, pet.pfc_no, pet.email_name, pet.email_address, pet.send_email, 
                                pet.status as actual_status, pet.pfc_exists,
                                CASE WHEN pet.send_email = 1 THEN 'Yes' ELSE 'No' END as send_email_name,
                                CASE WHEN pet.status = 0 THEN 'Pending' WHEN pet.status = 1 THEN 'Approved' ELSE 'Rejected' END as status, 
                                DATE_FORMAT(pet.created_date, '%d/%m/%Y') AS cdate, DATE_FORMAT(pet.updated_date, '%d/%m/%Y') AS udate,
                                pet.created_by, u.name as created_by_name
                                FROM master_pfc_emails_tmp pet
                                LEFT JOIN master_tbl_users u ON u.id = pet.created_by";

        $where = " where pet.pfc_exists = 1 AND pet.is_confirm = 1 ";

        if ($pfc_no != -1)
        {
            $where .= " AND pet.pfc_no = " . $pfc_no;
        }

        if ($status != -1)
        {
            $where .= " AND pet.status = " . $status;
        }

        if ($type == 0)
        {
            $where .= " AND pet.created_by IS NULL";
        }
        else if ($type == 1)
        {
            $where .= " AND pet.created_by IS NOT NULL";
        }

        $query = $query . $where;

        return parent::executeQuery($query);
    }

    public function get_new_family_info($request_id, $pfc_no = '')
    {
        $query = "SELECT pd.id, pd.pfc_no, pd.vatani, pd.sampraday, pd.gachchh, pd.first_name, pd.middle_name, pd.grand_father_name, pd.family_surname, pd.postal_surname, pd.nick_name, 
                                IFNULL(pd.address1,'') as address1, IFNULL(pd.address2,'') as address2, 
                                IFNULL(pd.address3,'') as address3, IFNULL(pd.sub_city,'') as sub_city, 
                                IFNULL(pd.city,'') as city, IFNULL(pd.pincode,'') as pincode, 
                                IFNULL(pd.state,'') as state, IFNULL(pd.country,'') as country
                                FROM master_pfc_details_tmp as pd ";

        $where = " where 1 = 1";
        if ($request_id != -1)
        {
            $where .= " AND pd.request_id = " . $request_id;
        }
        if ($pfc_no != '')
        {
            $where .= " AND pd.pfc_no = " . $pfc_no;
        }

        $query = $query . $where . $group_by;

        return parent::executeQuery($query, true);
    }

    public function get_new_family_landline_numbers($pfc_no)
    {
        $query = "SELECT id, IFNULL(landline_name, '') as landline_name, IFNULL(landline_no, '') as landline_no
                                FROM master_pfc_landline_no_tmp";

        $where = " WHERE 1 = 1 ";
        if ($pfc_no != '')
        {
            $where .= " AND pfc_no = " . $pfc_no;
        }

        $order_by = " ORDER BY pfc_no ";

        $query = $query . $where . $order_by;

        return parent::executeQuery($query);
    }

    public function get_new_family_mobile_numbers($pfc_no)
    {
        $query = "SELECT id, IFNULL(mobile_name, '') as mobile_name, IFNULL(mobile_no, '') as mobile_no, send_sms, whatsapp,
                                CASE WHEN send_sms = '1' THEN 'Yes' ELSE 'No' END as send_sms_name,
                                CASE WHEN whatsapp = '1' THEN 'Yes' ELSE 'No' END as whatsapp_name
                                FROM master_pfc_mobile_no_tmp";

        $where = " WHERE 1 = 1 ";
        if ($pfc_no != '')
        {
            $where .= " AND pfc_no = " . $pfc_no;
        }

        $order_by = " ORDER BY pfc_no ";

        $query = $query . $where . $order_by;

        return parent::executeQuery($query);
    }

    public function get_new_family_emails($pfc_no)
    {
        $query = "SELECT id, IFNULL(email_name, '') as email_name, IFNULL(email_address, '') as email_address, send_email,
                                CASE WHEN send_email = '1' THEN 'Yes' ELSE 'No' END as send_email_name
                                FROM master_pfc_emails_tmp";

        $where = " WHERE 1 = 1 ";
        if ($pfc_no != '')
        {
            $where .= " AND pfc_no = " . $pfc_no;
        }

        $order_by = " ORDER BY pfc_no ";

        $query = $query . $where . $order_by;

        return parent::executeQuery($query);
    }

    public function get_new_family_members($pfc_no)
    {
        $query = " select id, first_name, middle_name, family_surname, mobile_no, send_sms, whatsapp, 
                                IFNULL(relation_with_head,'') as relation, IFNULL(gender,'') as gender, 
                                ifnull(marital_status,'') as marital_status, ifnull(DATE_FORMAT(birthdate, '%d/%m/%Y'),'') as birthdate, 
                                ifnull(degree,'') as degree, ifnull(study_detail,'') as study_detail, 
                                ifnull(present_activity,'') as present_activity, ifnull(blood_group,'') as blood_group, 
                                ifnull(fil_name, '') as fil_name, ifnull(fil_vatani, '') as fil_vatani, 
                                ifnull(DATE_FORMAT(death_date, '%d/%m/%Y'),'') as death_date, ifnull(file_name,'') as file_name,
                                CASE WHEN gender = 'M' THEN 'Male' WHEN gender = 'F' THEN 'Female' ELSE '' END as gender_name,
                                CASE WHEN send_sms = 1 THEN 'Yes' ELSE 'No' END as send_sms_name,
                                CASE WHEN whatsapp = 1 THEN 'Yes' ELSE 'No' END as whatsapp_name,
                                is_exists, CASE WHEN is_exists = '1' THEN 'Yes' ELSE 'No' END as active, file_name
                                from master_family_details_tmp where pfc_no =  " . $pfc_no;

        return parent::executeQuery($query);
    }

    public function get_new_family_details($id)
    {
        $query = "SELECT pd.id, pd.pfc_no, pd.vatani, pd.sampraday, pd.gachchh, pd.first_name, pd.middle_name, pd.grand_father_name, pd.family_surname, pd.postal_surname, pd.nick_name, 
                                IFNULL(pd.address1,'') as address1, IFNULL(pd.address2,'') as address2, 
                                IFNULL(pd.address3,'') as address3, IFNULL(pd.sub_city,'') as sub_city, 
                                IFNULL(pd.city,'') as city, IFNULL(pd.pincode,'') as pincode, 
                                IFNULL(pd.state,'') as state, IFNULL(pd.country,'') as country
                                FROM master_pfc_details_tmp as pd";

        $where = " WHERE 1 = 1 ";
        if ($id != '')
        {
            $where .= " AND pd.id = " . $id;
        }

        $query = $query . $where;

        return parent::executeQuery($query, true);
    }

    public function get_new_family_member($id)
    {
        $query = " select id, pfc_no, first_name, middle_name, family_surname, mobile_no, send_sms, whatsapp, relation_with_head, gender, marital_status, birthdate, degree, study_detail, present_activity, blood_group, fil_name, fil_vatani, death_date, file_name, display_order, is_exists from master_family_details_tmp where id = " . $id;

        return parent::executeQuery($query, true);
    }

    public function get_new_landline_number($id)
    {
        $query = "SELECT id, pfc_no, landline_name, landline_no FROM master_pfc_landline_no_tmp where id = " . $id;

        return parent::executeQuery($query, true);
    }

    public function get_new_mobile_number($id)
    {
        $query = "SELECT id, pfc_no, mobile_name, mobile_no, send_sms, whatsapp FROM master_pfc_mobile_no_tmp where id = " . $id;

        return parent::executeQuery($query, true);
    }

    public function get_new_email($id)
    {
        $query = "SELECT id, pfc_no, email_name, email_address, send_email FROM master_pfc_emails_tmp where id = " . $id;

        return parent::executeQuery($query, true);
    }

    public function get_merge_family_requests($status)
    {
        $query = "SELECT r.id, r.source_pfc, r.destination_pfc, CONCAT(pc.first_name, ' ', pc.middle_name, ' ', pc.family_surname) as source_name, CONCAT(pd.first_name, ' ', pd.middle_name, ' ', pd.family_surname) as destination_name, r.status as actual_status,
                                CASE WHEN r.status = 0 THEN 'Pending' WHEN r.status = 1 THEN 'Approved' ELSE 'Rejected' END as status, r.created_by, u.name AS created_by_name, DATE_FORMAT(r.created_date, '%d/%m/%Y') AS cdate, DATE_FORMAT(r.updated_date, '%d/%m/%Y') AS udate FROM tbl_pfc_requests_ms r
                                LEFT JOIN master_pfc_details pc ON r.source_pfc = pc.pfc_no AND pc.is_exists = 1
                                LEFT JOIN master_pfc_details pd ON r.destination_pfc = pd.pfc_no AND pd.is_exists = 1
                                LEFT JOIN master_tbl_users u ON r.created_by = u.id";

        $where = " where r.destination_pfc IS NOT NULL ";
        if ($status != -1)
        {
            $where .= " AND r.status = " . $status;
        }

        $query = $query . $where;

        return parent::executeQuery($query);
    }

    public function get_merge_family_request($id)
    {
        $query = "SELECT r.id, r.source_pfc, r.destination_pfc, r.move, CONCAT(pc.first_name, ' ', pc.middle_name, ' ', pc.family_surname) as source_name, CONCAT(pd.first_name, ' ', pd.middle_name, ' ', pd.family_surname) as destination_name, r.status as actual_status,
                                CASE WHEN r.status = 0 THEN 'Pending' WHEN r.status = 1 THEN 'Approved' ELSE 'Rejected' END as status, r.created_by, u.name AS created_by_name, DATE_FORMAT(r.created_date, '%d/%m/%Y') AS cdate, DATE_FORMAT(r.updated_date, '%d/%m/%Y') AS udate FROM tbl_pfc_requests_ms r
                                LEFT JOIN master_pfc_details pc ON r.source_pfc = pc.pfc_no AND pc.is_exists = 1
                                LEFT JOIN master_pfc_details pd ON r.destination_pfc = pd.pfc_no AND pd.is_exists = 1
                                LEFT JOIN master_tbl_users u ON r.created_by = u.id where r.id = " . $id;

        return parent::executeQuery($query, true);
    }

    public function get_merge_family_members($request_id, $pfc_no = '')
    {
        $query = "SELECT fdms.id, fdms.member_id, fdms.pfc_no, CONCAT(fd.first_name, ' ', fd.middle_name, ' ', fd.family_surname) as member_name, fd.file_name, fdms.relation, fdms.display_order
                                FROM master_family_details_ms fdms
                                LEFT JOIN master_family_details fd ON fdms.member_id = fd.id";

        $where = " where fdms.pfc_id = 0 AND fdms.request_id = " . $request_id;
        if ($pfc_no != '')
        {
            $where .= " AND fdms.pfc_no = " . $pfc_no;
        }

        $order_by = " ORDER BY display_order ASC";

        $query = $query . $where . $order_by;

        return parent::executeQuery($query);
    }

    public function get_split_family_requests($status)
    {
        $query = "SELECT r.id, r.source_pfc as pfc_no, pdt.pfc_no as new_pfc_no,
                        CONCAT(pc.first_name, ' ', pc.middle_name, ' ', pc.family_surname) as name, 
                        r.status as actual_status,
                        CASE WHEN r.status = 0 THEN 'Pending' WHEN r.status = 1 THEN 'Approved' ELSE 'Rejected' END as status, 
                        r.created_by, u.name AS created_by_name, 
                        DATE_FORMAT(r.created_date, '%d/%m/%Y') AS cdate, 
                        DATE_FORMAT(r.updated_date, '%d/%m/%Y') AS udate 
                        FROM tbl_pfc_requests_ms r
                        LEFT JOIN master_pfc_details_tmp pdt ON r.id = pdt.request_id
                        LEFT JOIN master_pfc_details pc ON r.source_pfc = pc.pfc_no AND pc.is_exists = 1
                        LEFT JOIN master_pfc_details pd ON r.destination_pfc = pd.pfc_no AND pd.is_exists = 1
                        LEFT JOIN master_tbl_users u ON r.created_by = u.id";

        $where = " where r.destination_pfc IS NULL ";
        if ($status != -1)
        {
            $where .= " AND r.status = " . $status;
        }

        $query = $query . $where;

        return parent::executeQuery($query);
    }

    public function get_split_family_request($id)
    {
        $query = "SELECT r.id, r.source_pfc as pfc_no, CONCAT(pc.first_name, ' ', pc.middle_name, ' ', pc.family_surname) as name, r.status as actual_status,
                                CASE WHEN r.status = 0 THEN 'Pending' WHEN r.status = 1 THEN 'Approved' ELSE 'Rejected' END as status, r.created_by, u.name AS created_by_name, DATE_FORMAT(r.created_date, '%d/%m/%Y') AS cdate, DATE_FORMAT(r.updated_date, '%d/%m/%Y') AS udate FROM tbl_pfc_requests_ms r
                                LEFT JOIN master_pfc_details pc ON r.source_pfc = pc.pfc_no AND pc.is_exists = 1
                                LEFT JOIN master_pfc_details pd ON r.destination_pfc = pd.pfc_no AND pd.is_exists = 1
                                LEFT JOIN master_tbl_users u ON r.created_by = u.id where r.id = " . $id;

        return parent::executeQuery($query, true);
    }

    public function get_split_family_members($request_id, $pfc_no)
    {
        $query = "select fd.id, fd.pfc_no, fd.first_name, fd.middle_name, fd.family_surname, fd.mobile_no, fd.send_sms, fd.whatsapp, 
                                IFNULL(fd.relation_with_head,'') as relation, IFNULL(fd.gender,'') as gender, 
                                ifnull(fd.marital_status,'') as marital_status, ifnull(DATE_FORMAT(fd.birthdate, '%d/%m/%Y'),'') as birthdate, 
                                ifnull(fd.degree,'') as degree, ifnull(fd.study_detail,'') as study_detail, 
                                ifnull(fd.present_activity,'') as present_activity, ifnull(fd.blood_group,'') as blood_group, 
                                ifnull(fd.fil_name, '') as fil_name, ifnull(fd.fil_vatani, '') as fil_vatani, 
                                ifnull(DATE_FORMAT(fd.death_date, '%d/%m/%Y'),'') as death_date, ifnull(fd.file_name,'') as file_name,
                                CASE WHEN fd.gender = 'M' THEN 'Male' WHEN fd.gender = 'F' THEN 'Female' ELSE '' END as gender_name,
                                CASE WHEN fd.send_sms = 1 THEN 'Yes' ELSE 'No' END as send_sms_name,
                                CASE WHEN fd.whatsapp = 1 THEN 'Yes' ELSE 'No' END as whatsapp_name,
                                fd.is_exists, CASE WHEN fd.is_exists = '1' THEN 'Yes' ELSE 'No' END as active, fdms.id, fdms.member_id, fdms.relation, fdms.display_order
                                FROM master_family_details_ms fdms
                                LEFT JOIN master_family_details fd ON fdms.member_id = fd.id";

        $where = " where fdms.pfc_id = 0 AND fdms.request_id = " . $request_id;
        if ($pfc_no != '')
        {
            $where .= " AND fdms.pfc_no = " . $pfc_no;
        }

        $query = $query . $where;

        return parent::executeQuery($query);
    }

    public function get_head_family_members($request_id, $pfc_no)
    {
        $query = "select fdms.id, fdms.member_id, fdms.pfc_no, fdms.relation, fdms.display_order, 
                                IFNULL(fdms.marital_status, '') as marital_status
                                FROM master_family_details_ms fdms";

        $where = " where fdms.pfc_id = 1 AND fdms.request_id = " . $request_id;
        if ($pfc_no != '')
        {
            $where .= " AND fdms.pfc_no = " . $pfc_no;
        }

        $query = $query . $where;

        return parent::executeQuery($query);
    }

    public function get_sms_senders()
    {
        $query = "select ms.id, ms.sender_id, ms.sms_api, ms.auth_key, ms.route, ms.country, ms.pe_id, u.name as created_by_name, 
                    DATE_FORMAT(ms.created_date, '%d/%m/%Y') AS cdate, 
                    DATE_FORMAT(ms.updated_date, '%d/%m/%Y') AS udate 
                    FROM master_tbl_sms_sender ms
                    LEFT JOIN master_tbl_users u ON ms.created_by = u.id";

        return parent::executeQuery($query);
    }

    public function get_sms_sender($id)
    {
        $query = "select ms.id, ms.sender_id, ms.sms_api, ms.auth_key, ms.route, ms.country, ms.pe_id, u.name as created_by_name, 
                    DATE_FORMAT(ms.created_date, '%d/%m/%Y') AS cdate, 
                    DATE_FORMAT(ms.updated_date, '%d/%m/%Y') AS udate 
                    FROM master_tbl_sms_sender ms
                    LEFT JOIN master_tbl_users u ON ms.created_by = u.id
                    WHERE ms.id = " . $id;

        return parent::executeQuery($query, true);
    }

    public function get_sms_templates()
    {
        $query = "select mt.id, mt.sender_id, 
                    ms.sender_id as sms_sender_id, ms.sms_api, ms.auth_key, ms.route, ms.country, ms.pe_id, 
                    mt.template_id, mt.template_name, mt.template, u.name as created_by_name, 
                    DATE_FORMAT(mt.created_date, '%d/%m/%Y') AS cdate, 
                    DATE_FORMAT(mt.updated_date, '%d/%m/%Y') AS udate 
                    FROM master_tbl_sms_templates mt
                    LEFT JOIN master_tbl_sms_sender ms ON mt.sender_id = ms.id
                    LEFT JOIN master_tbl_users u ON mt.created_by = u.id";

        return parent::executeQuery($query);
    }

    public function get_sms_template($id)
    {
        $query = "select mt.id, mt.sender_id, 
                    ms.sender_id as sms_sender_id, ms.sms_api, ms.auth_key, ms.route, ms.country, ms.pe_id, 
                    mt.template_id, mt.template_name, mt.template, u.name as created_by_name, 
                    DATE_FORMAT(mt.created_date, '%d/%m/%Y') AS cdate, 
                    DATE_FORMAT(mt.updated_date, '%d/%m/%Y') AS udate 
                    FROM master_tbl_sms_templates mt
                    LEFT JOIN master_tbl_sms_sender ms ON mt.sender_id = ms.id
                    LEFT JOIN master_tbl_users u ON mt.created_by = u.id
                    WHERE mt.id = " . $id;

        return parent::executeQuery($query, true);
    }

    public function delete_sms_template_variables($template_id)
    {
        $query = "DELETE FROM tbl_sms_template_variables WHERE template_id = " . $template_id;
        $this->db->query($query);
    }

    public function get_sms_templates_of_user_id($user_id, $page_id)
    {
        $query = "select mt.id, mt.sender_id, ms.sender_id as sms_sender_id, 
                    mt.template_id, mt.template_name, mt.template
                    FROM master_tbl_sms_templates mt
                    LEFT JOIN tbl_sms_permissions sp ON sp.template_id = mt.id
                    LEFT JOIN master_tbl_sms_sender ms ON mt.sender_id = ms.id
                    WHERE sp.user_id = " . $user_id . " AND sp.page_id = " . $page_id;

        return parent::executeQuery($query);
    }

    public function get_pfc_groups()
    {
        $query = "select mg.id, mg.group_name, mg.pfc_numbers, u.name as created_by_name, 
                    DATE_FORMAT(mg.created_date, '%d/%m/%Y') AS cdate, 
                    DATE_FORMAT(mg.updated_date, '%d/%m/%Y') AS udate 
                    FROM master_tbl_pfc_groups mg
                    LEFT JOIN master_tbl_users u ON mg.created_by = u.id";

        return parent::executeQuery($query);
    }

    public function get_pfc_group($id)
    {
        $query = "select mg.id, mg.group_name, mg.pfc_numbers, u.name as created_by_name, 
                    DATE_FORMAT(mg.created_date, '%d/%m/%Y') AS cdate, 
                    DATE_FORMAT(mg.updated_date, '%d/%m/%Y') AS udate 
                    FROM master_tbl_pfc_groups mg
                    LEFT JOIN master_tbl_users u ON mg.created_by = u.id
                    WHERE mg.id = " . $id;

        return parent::executeQuery($query, true);
    }

    public function get_sent_individual_sms($user_id, $sender_id, $from_created_date, $to_created_date)
    {
        $query = "select sp.id, ms.sender_id, sp.pfc_numbers, sp.message, sp.sms_count, sp.response,
                    u.name as created_by_name, 
                    DATE_FORMAT(sp.sent_date, '%d/%m/%Y %h:%i:%S') AS sent_date, 
                    DATE_FORMAT(sp.created_date, '%d/%m/%Y %h:%i:%S') AS created_date, 
                    DATE_FORMAT(sp.updated_date, '%d/%m/%Y %h:%i:%S') AS updated_date
                    FROM tbl_sent_individual_sms sp
                    LEFT JOIN master_tbl_sms_templates mt ON mt.id = sp.template_id
                    LEFT JOIN master_tbl_sms_sender ms ON ms.id = mt.sender_id
                    LEFT JOIN master_tbl_users u ON u.id = sp.created_by";

        $where = " WHERE sp.sent_date IS NOT NULL";
        if ($user_id != "")
        {
            $where .= " AND sp.created_by = " . $user_id;
        }

        if ($sender_id != '')
        {
            $where .= " AND ms.id = '" . $sender_id . "'";
        }

        if ($from_created_date != '' && $to_created_date != '')
        {
            $where .= " AND sp.created_date BETWEEN '" . convert_date_ymd($from_created_date) . " 00:00:00' AND '" . convert_date_ymd($to_created_date) . " 23:59:59'";
        }

        $query = $query . $where;

        return parent::executeQuery($query);
    }

    public function get_sent_pfc_sms($user_id, $sender_id, $from_created_date, $to_created_date)
    {
        $query = "select sp.id, ms.sender_id, mp.group_name, sp.pfc_numbers, sp.message, sp.sms_count, sp.response,
                    u.name as created_by_name, 
                    DATE_FORMAT(sp.sent_date, '%d/%m/%Y %h:%i:%S') AS sent_date, 
                    DATE_FORMAT(sp.created_date, '%d/%m/%Y %h:%i:%S') AS created_date, 
                    DATE_FORMAT(sp.updated_date, '%d/%m/%Y %h:%i:%S') AS updated_date
                    FROM tbl_sent_pfc_sms sp
                    LEFT JOIN master_tbl_sms_templates mt ON mt.id = sp.template_id
                    LEFT JOIN master_tbl_pfc_groups mp ON mp.id = sp.pfc_group_id
                    LEFT JOIN master_tbl_sms_sender ms ON ms.id = mt.sender_id
                    LEFT JOIN master_tbl_users u ON u.id = sp.created_by";

        $where = " WHERE sp.sent_date IS NOT NULL";
        if ($user_id != "")
        {
            $where .= " AND sp.created_by = " . $user_id;
        }

        if ($sender_id != '')
        {
            $where .= " AND ms.id = '" . $sender_id . "'";
        }

        if ($from_created_date != '' && $to_created_date != '')
        {
            $where .= " AND sp.created_date BETWEEN '" . convert_date_ymd($from_created_date) . " 00:00:00' AND '" . convert_date_ymd($to_created_date) . " 23:59:59'";
        }

        $query = $query . $where;

        return parent::executeQuery($query);
    }

    public function get_sent_group_sms($user_id, $sender_id, $from_created_date, $to_created_date)
    {
        $query = "select sg.id, ms.sender_id, sg.group_names, sg.message, sg.sms_count, sg.response,
                    u.name as created_by_name, 
                    DATE_FORMAT(sg.sent_date, '%d/%m/%Y %h:%i:%S') AS sent_date, 
                    DATE_FORMAT(sg.created_date, '%d/%m/%Y %h:%i:%S') AS created_date, 
                    DATE_FORMAT(sg.updated_date, '%d/%m/%Y %h:%i:%S') AS updated_date
                    FROM tbl_sent_group_sms sg
                    LEFT JOIN master_tbl_sms_templates mt ON mt.id = sg.template_id
                    LEFT JOIN master_tbl_sms_sender ms ON ms.id = mt.sender_id
                    LEFT JOIN master_tbl_users u ON u.id = sg.created_by";

        $where = " WHERE sg.sent_date IS NOT NULL";
        if ($user_id != "")
        {
            $where .= " AND sg.created_by = " . $user_id;
        }

        if ($sender_id != '')
        {
            $where .= " AND ms.id = '" . $sender_id . "'";
        }

        if ($from_created_date != '' && $to_created_date != '')
        {
            $where .= " AND sg.created_date BETWEEN '" . convert_date_ymd($from_created_date) . " 00:00:00' AND '" . convert_date_ymd($to_created_date) . " 23:59:59'";
        }

        $query = $query . $where;

        return parent::executeQuery($query);
    }

    public function get_scheduled_individual_sms($user_id, $sender_id, $from_scheduled_date, $to_scheduled_date)
    {
        $query = "select sp.id, ms.sender_id, sp.pfc_numbers, sp.message, sp.sms_count, sp.response,
                    u.name as created_by_name, 
                    DATE_FORMAT(sp.scheduled_at, '%d/%m/%Y %h:%i:%S') AS scheduled_at, 
                    DATE_FORMAT(sp.sent_date, '%d/%m/%Y %h:%i:%S') AS sent_date, 
                    DATE_FORMAT(sp.created_date, '%d/%m/%Y %h:%i:%S') AS created_date, 
                    DATE_FORMAT(sp.updated_date, '%d/%m/%Y %h:%i:%S') AS updated_date 
                    FROM tbl_sent_individual_sms sp
                    LEFT JOIN master_tbl_sms_templates mt ON mt.id = sp.template_id
                    LEFT JOIN master_tbl_sms_sender ms ON ms.id = mt.sender_id
                    LEFT JOIN master_tbl_users u ON u.id = sp.created_by";

        $where = " WHERE sp.scheduled_at IS NOT NULL";
        if ($user_id != "")
        {
            $where .= " AND sp.created_by = " . $user_id;
        }

        if ($sender_id != '')
        {
            $where .= " AND ms.id = '" . $sender_id . "'";
        }

        if ($from_scheduled_date != '' && $to_scheduled_date != '')
        {
            $where .= " AND sp.scheduled_at BETWEEN '" . convert_date_ymd($from_scheduled_date) . " 00:00:00' AND '" . convert_date_ymd($to_scheduled_date) . " 23:59:59'";
        }

        $query = $query . $where;

        return parent::executeQuery($query);
    }

    public function get_scheduled_pfc_sms($user_id, $sender_id, $from_scheduled_date, $to_scheduled_date)
    {
        $query = "select sp.id, ms.sender_id, mp.group_name, sp.pfc_numbers, sp.message, sp.sms_count, sp.response,
                    u.name as created_by_name, 
                    DATE_FORMAT(sp.scheduled_at, '%d/%m/%Y %h:%i:%S') AS scheduled_at, 
                    DATE_FORMAT(sp.sent_date, '%d/%m/%Y %h:%i:%S') AS sent_date, 
                    DATE_FORMAT(sp.created_date, '%d/%m/%Y %h:%i:%S') AS created_date, 
                    DATE_FORMAT(sp.updated_date, '%d/%m/%Y %h:%i:%S') AS updated_date 
                    FROM tbl_sent_pfc_sms sp
                    LEFT JOIN master_tbl_sms_templates mt ON mt.id = sp.template_id
                    LEFT JOIN master_tbl_pfc_groups mp ON mp.id = sp.pfc_group_id
                    LEFT JOIN master_tbl_sms_sender ms ON ms.id = mt.sender_id
                    LEFT JOIN master_tbl_users u ON u.id = sp.created_by";

        $where = " WHERE sp.scheduled_at IS NOT NULL";
        if ($user_id != "")
        {
            $where .= " AND sp.created_by = " . $user_id;
        }

        if ($sender_id != '')
        {
            $where .= " AND ms.id = '" . $sender_id . "'";
        }

        if ($from_scheduled_date != '' && $to_scheduled_date != '')
        {
            $where .= " AND sp.scheduled_at BETWEEN '" . convert_date_ymd($from_scheduled_date) . " 00:00:00' AND '" . convert_date_ymd($to_scheduled_date) . " 23:59:59'";
        }

        $query = $query . $where;

        return parent::executeQuery($query);
    }

    public function get_scheduled_group_sms($user_id, $sender_id, $from_scheduled_date, $to_scheduled_date)
    {
        $query = "select sg.id, ms.sender_id, sg.group_names, sg.message, sg.sms_count, sg.response,
                    u.name as created_by_name, 
                    DATE_FORMAT(sg.scheduled_at, '%d/%m/%Y %h:%i:%S') AS scheduled_at, 
                    DATE_FORMAT(sg.sent_date, '%d/%m/%Y %h:%i:%S') AS sent_date, 
                    DATE_FORMAT(sg.created_date, '%d/%m/%Y %h:%i:%S') AS created_date, 
                    DATE_FORMAT(sg.updated_date, '%d/%m/%Y %h:%i:%S') AS updated_date 
                    FROM tbl_sent_group_sms sg
                    LEFT JOIN master_tbl_sms_templates mt ON mt.id = sg.template_id
                    LEFT JOIN master_tbl_sms_sender ms ON ms.id = mt.sender_id
                    LEFT JOIN master_tbl_users u ON u.id = sg.created_by";

        $where = " WHERE sg.scheduled_at IS NOT NULL";
        if ($user_id != "")
        {
            $where .= " AND sg.created_by = " . $user_id;
        }

        if ($sender_id != '')
        {
            $where .= " AND ms.id = '" . $sender_id . "'";
        }

        if ($from_scheduled_date != '' && $to_scheduled_date != '')
        {
            $where .= " AND sg.scheduled_at BETWEEN '" . convert_date_ymd($from_scheduled_date) . " 00:00:00' AND '" . convert_date_ymd($to_scheduled_date) . " 23:59:59'";
        }

        $query = $query . $where;

        return parent::executeQuery($query);
    }

    public function get_pfc_group_sticker($user_id, $pfc_group_id, $from_created_date, $to_created_date)
    {
        $query = "select sp.id, mp.group_name, u.name as created_by_name, 
                    DATE_FORMAT(sp.created_date, '%d/%m/%Y %h:%i:%S') AS created_date
                    FROM tbl_pfc_group_stickers sp
                    LEFT JOIN master_tbl_pfc_groups mp ON mp.id = sp.pfc_group_id
                    LEFT JOIN master_tbl_users u ON u.id = sp.created_by";

        $where = " WHERE 1 = 1";
        if ($user_id != "")
        {
            $where .= " AND sp.created_by = " . $user_id;
        }

        if ($pfc_group_id != '')
        {
            $where .= " AND sp.pfc_group_id = '" . $pfc_group_id . "'";
        }

        if ($from_created_date != '' && $to_created_date != '')
        {
            $where .= " AND sp.created_date BETWEEN '" . convert_date_ymd($from_created_date) . " 00:00:00' AND '" . convert_date_ymd($to_created_date) . " 23:59:59'";
        }

        $query = $query . $where;

        return parent::executeQuery($query);
    }

    public function get_family_sticker($user_id, $group_name, $from_created_date, $to_created_date)
    {
        $query = "select sp.id, sp.group_name, u.name as created_by_name, 
                    DATE_FORMAT(sp.created_date, '%d/%m/%Y %h:%i:%S') AS created_date
                    FROM tbl_family_stickers sp
                    LEFT JOIN master_tbl_users u ON u.id = sp.created_by";

        $where = " WHERE 1 = 1";
        if ($user_id != "")
        {
            $where .= " AND sp.created_by = " . $user_id;
        }

        if ($group_name != '')
        {
            $where .= " AND sp.group_name = '" . $group_name . "'";
        }

        if ($from_created_date != '' && $to_created_date != '')
        {
            $where .= " AND sp.created_date BETWEEN '" . convert_date_ymd($from_created_date) . " 00:00:00' AND '" . convert_date_ymd($to_created_date) . " 23:59:59'";
        }

        $query = $query . $where;

        return parent::executeQuery($query);
    }

    /* LANDMARK UNITY MODULE QUERIES - END */

    public function get_melap_details($SN, $pfc_no = '')
    {
        $query = "SELECT *,
                    DATE_FORMAT(Date_of_Birth, '%d/%m/%Y') as birthdate,
                    TIMESTAMPDIFF(YEAR, Date_of_Birth, CURDATE()) as age,
                    DATE_FORMAT(updated_on, '%d/%m/%Y') as udate
                    FROM melap_import
                    WHERE SN = " . $SN;

        if ($pfc_no != '')
        {
            $query .= " AND Landmark_Pfc = " . $pfc_no;
        }

        return parent::executeQuery($query, TRUE);
    }

    public function get_melap_pending_tasks()
    {
        $query = "SELECT *, 
                    DATE_FORMAT(created_on, '%d/%m/%Y %H:%i:%s') AS cdate,
                    DATE_FORMAT(created_on,'%Y%m%d') odate
                    FROM melap WHERE entry_type != 'Old' AND status = 0";

        return parent::executeQuery($query);
    }

    public function get_melap_approved_tasks($active = '')
    {
        $query = "SELECT *, 
                    DATE_FORMAT(Date_Of_Birth, '%d/%m/%Y') AS dob,
                    DATE_FORMAT(updated_on, '%d/%m/%Y %H:%i:%s') AS udate,
                    DATE_FORMAT(updated_on,'%Y%m%d') odate,
                    CASE WHEN Is_Active = 1 THEN 'Yes' ELSE 'No' END as active
                    FROM melap_import";

        if ($active != '')
        {
            $query .= " WHERE Is_Active = " . $active;
        }

        return parent::executeQuery($query);
    }

    public function get_melap_rejected_tasks()
    {
        $query = "SELECT *, 
                    DATE_FORMAT(created_on, '%d/%m/%Y %H:%i:%s') AS cdate,
                    DATE_FORMAT(created_on,'%Y%m%d') odate
                    FROM melap WHERE entry_type != 'Old' AND status = 2";

        return parent::executeQuery($query);
    }

    public function get_melap_task($id)
    {
        $query = "SELECT *,
                    DATE_FORMAT(Date_of_Birth, '%d/%m/%Y') as birthdate,
                    TIMESTAMPDIFF(YEAR, Date_of_Birth, CURDATE()) as age,
                    DATE_FORMAT(created_on, '%d/%m/%Y') as cdate
                    FROM melap
                    WHERE id = " . $id;

        return parent::executeQuery($query, TRUE);
    }

    public function get_similar_melap_data($name, $birthdate)
    {
        $query = "SELECT *,
                    DATE_FORMAT(Date_of_Birth, '%d/%m/%Y') as birthdate
                    FROM melap_import
                    WHERE Candidate_Name LIKE '%" . $name . "%' OR 
                    (MONTH(Date_Of_Birth) = MONTH('" . $birthdate . "') AND DAY(Date_Of_Birth) = DAY('" . $birthdate . "'))";

        return parent::executeQuery($query);
    }

    public function get_event_questionnaire($event_id)
    {
        $query = "SELECT eq.*,
                    DATE_FORMAT(eq.created_date, '%d/%m/%Y') AS cdate
                    FROM tbl_event_questionnaire eq
                    WHERE eq.event_id = " . $event_id;        

        return parent::executeQuery($query);
    }

    public function get_event_messages($event_id)
    {
        $query = "SELECT em.*,
                    CASE WHEN em.response LIKE '%\"status\":\"success\"%' OR em.response LIKE '%<status>success</status>%' THEN
                        '<b style=\'color: green;\'>SUCCESS</b>'
                    ELSE
                        '<b style=\'color: red;\'>FAILED</b>'
                    END as response_msg,
                    DATE_FORMAT(em.sent_date, '%d/%m/%Y %H:%i:%s') AS sdate,
                    DATE_FORMAT(em.sent_date, '%Y%M%d%H%i%s') AS send_ording_date,
                    DATE_FORMAT(em.created_date, '%d/%m/%Y') AS cdate
                    FROM tbl_event_messages em
                    WHERE em.event_id = " . $event_id;        

        return parent::executeQuery($query);
    }

    public function get_volunteers($ids = '')
    {
        $query = "SELECT v.*,
                    DATE_FORMAT(v.created_date, '%d/%m/%Y') AS cdate
                    FROM tbl_volunteers v"; 

        if ($ids != '')
        {
            $query .= " WHERE v.id IN (" . $ids . ")";
        }       

        return parent::executeQuery($query);
    }

    public function get_volunteer_details($id)
    {
        $query = "SELECT v.*,
                    DATE_FORMAT(v.created_date, '%d/%m/%Y') AS cdate
                    FROM tbl_volunteers v
                    WHERE v.id = " . $id;        

        return parent::executeQuery($query, TRUE);
    }

    public function get_volunteer($pfc_no, $name = '')
    {
        $query = "SELECT v.*,
                    DATE_FORMAT(v.created_date, '%d/%m/%Y') AS cdate
                    FROM tbl_volunteers v
                    WHERE v.pfc_no = '" . $pfc_no . "'";

        if ($name != '')
        {
            $query .= " AND v.name = '" . $name . "'";
        }

        return parent::executeQuery($query, TRUE);
    }

    public function check_volunteer($mobile_no, $password)
    {
        $query = "SELECT v.*,
                    DATE_FORMAT(v.created_date, '%d/%m/%Y') AS cdate
                    FROM tbl_volunteers v
                    WHERE v.mobile_no LIKE '%" . $mobile_no . "' AND BINARY v.password = '" . $password . "'";

        return parent::executeQuery($query, TRUE);
    }

    public function get_event_pfc_tickets($event_id)
    {
        $query = "SELECT *,
                    CASE WHEN ticket_sent = 1 THEN 'Yes' ELSE 'No' END as sent_name,
                    DATE_FORMAT(created_date, '%d/%m/%Y %H:%i:%s') as sent_date,
                    DATE_FORMAT(created_date, '%Y%m%d%H%i%s') as sent_ordering_date
                    FROM tbl_event_pfcs_tickets WHERE event_id = " . $event_id;
        return parent::executeQuery($query);
    }

    public function get_event_pfc_ticket($id)
    {
        $query = "SELECT * FROM tbl_event_pfcs_tickets WHERE id = " . $id;
        return parent::executeQuery($query, TRUE);
    }

    public function get_event_pfc_ticket_details($event_id, $pfc_no)
    {
        $query = "SELECT * FROM tbl_event_pfcs_tickets WHERE event_id = " . $event_id . " AND pfc_no = " . $pfc_no;
        return parent::executeQuery($query, TRUE);
    }

    public function get_event_confirmed_member_list($event_id, $pfc_no = '')
    {
        $query1 = "SELECT eg.id, eg.donor_pfc_no as pfc_no, '' as member_id, 
                    eg.registration_number as reg_number, '2' as is_confirm,
                    CONCAT('G-', LPAD(eg.registration_number, 4, 0)) as registration_number,
                    CONCAT(eg.guest_name, ' (', eg.donor_name, ') ') as member_name,
                    eg.age as age, eg.gender, eg.mobile_no,
                    eg.d_bus_no, eg.a_bus_no, eg.dharmshala_name, eg.room_no, eg.is_requested,
                    emt.departure_id, emt.arrival_id, emt.is_departure, emt.is_arrival,
                    etd.d_train_no, etd.d_train_name, etd.d_city, 
                    etd.d_coach_no, etd.d_seat_no, etd.d_pnr_no,
                    IFNULL(DATE_FORMAT(etd.d_time, '%d/%m/%Y %h:%i:%s %p'), '') as d_time,
                    eta.a_train_no, eta.a_train_name, eta.a_city, 
                    eta.a_coach_no, eta.a_seat_no, eta.a_pnr_no, 
                    IFNULL(DATE_FORMAT(eta.a_time, '%d/%m/%Y %h:%i:%s %p'), '') as a_time
                    FROM tbl_event_guests eg
                    LEFT JOIN tbl_event_member_trains emt ON emt.event_member_id = eg.id AND emt.is_guest = 1
                    LEFT JOIN tbl_event_train_departure etd ON etd.id = emt.departure_id
                    LEFT JOIN tbl_event_train_arrival eta ON eta.id = emt.arrival_id
                    WHERE eg.is_cancel = 0 AND (emt.departure_id IS NOT NULL OR emt.arrival_id IS NOT NULL) AND eg.event_id = " . $event_id;

        $query2 = "SELECT em.id, ep.pfc_no, em.member_id, em.registration_number as reg_number, em.is_confirm, 
                    CASE WHEN em.is_confirm = 1 THEN
                        CONCAT('C-', LPAD(em.registration_number, 4, 0))
                    WHEN em.is_confirm = 0 THEN
                        CONCAT('W-', LPAD(em.registration_number, 4, 0))
                    ELSE
                        ''
                    END as registration_number,
                    CONCAT(fd.first_name, ' ', fd.middle_name, ' ', fd.family_surname) as member_name,
                    TIMESTAMPDIFF(YEAR, fd.birthdate, CURDATE()) as age, fd.gender, fd.mobile_no,
                    em.d_bus_no, em.a_bus_no, em.dharmshala_name, em.room_no, em.is_requested,
                    emt.departure_id, emt.arrival_id, emt.is_departure, emt.is_arrival,
                    etd.d_train_no, etd.d_train_name, etd.d_city, 
                    etd.d_coach_no, etd.d_seat_no, etd.d_pnr_no,
                    IFNULL(DATE_FORMAT(etd.d_time, '%d/%m/%Y %h:%i:%s %p'), '') as d_time,
                    eta.a_train_no, eta.a_train_name, eta.a_city, 
                    eta.a_coach_no, eta.a_seat_no, eta.a_pnr_no, 
                    IFNULL(DATE_FORMAT(eta.a_time, '%d/%m/%Y %h:%i:%s %p'), '') as a_time
                    FROM tbl_event_members em
                    LEFT JOIN tbl_event_member_trains emt ON emt.event_member_id = em.id AND emt.is_guest = 0
                    LEFT JOIN tbl_event_train_departure etd ON etd.id = emt.departure_id
                    LEFT JOIN tbl_event_train_arrival eta ON eta.id = emt.arrival_id
                    LEFT JOIN tbl_event_pfcs ep ON ep.id = em.event_pfc_id
                    LEFT JOIN master_family_details fd ON fd.id = em.member_id
                    LEFT JOIN master_pfc_details pd ON pd.pfc_no = fd.pfc_no AND pd.is_exists = 1
                    WHERE ep.is_received = 1 AND em.is_confirm = 1 AND em.is_deleted = 0 AND em.is_cancel = 0 AND (emt.departure_id IS NOT NULL OR emt.arrival_id IS NOT NULL) AND ep.event_id = " . $event_id;

        $query = "SELECT table1.*                    
                    FROM 
                    (" . $query1 . " UNION " . $query2 . ") table1
                    WHERE 1 = 1";

        if ($pfc_no != '')
            $query .= " AND table1.pfc_no = " . $pfc_no;

        $query .= " ORDER BY table1.is_confirm DESC, table1.reg_number ASC";

        return parent::executeQuery($query);
    }

    public function get_event_member_list($event_id, $is_confirm = -1, $train_type = '', $requested = -1)
    {
        $query1 = "SELECT eg.id, eg.donor_pfc_no as pfc_no, '' as member_id, 
                    eg.registration_number as reg_number, '2' as is_confirm,
                    CONCAT('G-', LPAD(eg.registration_number, 4, 0)) as registration_number, '' as first_name,
                    CONCAT(eg.guest_name, ' (', eg.donor_name, ') ') as member_name,
                    '' as birth_date, eg.age as age, eg.gender, eg.mobile_no, '' as address,
                    CASE WHEN emt.is_departure = 1 THEN
                        '<span style=\"color:red;\"><b>Released</b></span>'
                    WHEN emt.departure_id IS NOT NULL AND emt.is_departure = 0 THEN
                        IFNULL
                        (
                            CONCAT
                            (
                                etd.d_train_no, ' / ', etd.d_train_name, '<br/>', 
                                etd.d_coach_no, ' / ', etd.d_seat_no, ' / ', etd.d_pnr_no, '<br/>', 
                                IFNULL(etd.d_city, ''), '<br/>', 
                                IFNULL(DATE_FORMAT(etd.d_time, '%d/%m/%Y %h:%i:%s %p'), '')
                            )
                        , '')                    
                    ELSE
                        ''
                    END as departure,
                    CASE WHEN emt.is_arrival = 1 THEN
                        '<span style=\"color:red;\"><b>Released</b></span>'
                    WHEN emt.arrival_id IS NOT NULL AND emt.is_arrival = 0 THEN
                        IFNULL
                        (
                            CONCAT
                            (
                                eta.a_train_no, ' / ', eta.a_train_name, '<br/>', 
                                eta.a_coach_no, ' / ', eta.a_seat_no, ' / ', eta.a_pnr_no, '<br/>', 
                                IFNULL(eta.a_city, ''), '<br/>', 
                                IFNULL(DATE_FORMAT(eta.a_time, '%d/%m/%Y %h:%i:%s %p'), '')
                            )
                        , '')                    
                    ELSE
                        ''
                    END as arrival, eg.d_bus_no, eg.a_bus_no, eg.dharmshala_name, eg.room_no, eg.is_requested,
                    emt.id as member_train_id, emt.departure_id, emt.arrival_id, emt.is_departure, emt.is_arrival,
                    etd.d_train_no, etd.d_train_name, etd.d_city, 
                    etd.d_coach_no, etd.d_seat_no, etd.d_pnr_no,
                    IFNULL(DATE_FORMAT(etd.d_time, '%d/%m/%Y %h:%i:%s %p'), '') as d_time,
                    eta.a_train_no, eta.a_train_name, eta.a_city, 
                    eta.a_coach_no, eta.a_seat_no, eta.a_pnr_no, 
                    IFNULL(DATE_FORMAT(eta.a_time, '%d/%m/%Y %h:%i:%s %p'), '') as a_time
                    FROM tbl_event_guests eg
                    LEFT JOIN tbl_event_member_trains emt ON emt.event_member_id = eg.id AND emt.is_guest = 1
                    LEFT JOIN tbl_event_train_departure etd ON etd.id = emt.departure_id
                    LEFT JOIN tbl_event_train_arrival eta ON eta.id = emt.arrival_id
                    WHERE eg.is_cancel = 0 AND eg.event_id = " . $event_id;

        if ($train_type != '')
        {
            if ($train_type == 1)
                $query1 .= " AND (emt.departure_id IS NOT NULL OR emt.arrival_id IS NOT NULL)";
            else if ($train_type == 0)
                $query1 .= " AND emt.departure_id IS NULL AND emt.arrival_id IS NULL";
        }

        $query2 = "SELECT em.id, ep.pfc_no, em.member_id, em.registration_number as reg_number, em.is_confirm, 
                    CASE WHEN em.is_confirm = 1 THEN
                        CONCAT('C-', LPAD(em.registration_number, 4, 0))
                    WHEN em.is_confirm = 0 THEN
                        CONCAT('W-', LPAD(em.registration_number, 4, 0))
                    ELSE
                        ''
                    END as registration_number,
                    fd.first_name as first_name,
                    CONCAT(fd.first_name, ' ', fd.middle_name, ' ', fd.family_surname) as member_name,
                    DATE_FORMAT(fd.birthdate, '%d/%m/%Y') as birth_date,
                    TIMESTAMPDIFF(YEAR, fd.birthdate, CURDATE()) as age, fd.gender, fd.mobile_no,
                    CONCAT(pd.address1,', ', pd.address2,', ', pd.address3, ', ', pd.city, ' ', pd.pincode) as address,
                    CASE WHEN emt.is_departure = 1 THEN
                        '<span style=\"color:red;\"><b>Released</b></span>'
                    WHEN emt.departure_id IS NOT NULL AND emt.is_departure = 0 THEN
                        IFNULL
                        (
                            CONCAT
                            (
                                etd.d_train_no, ' / ', etd.d_train_name, '<br/>', 
                                etd.d_coach_no, ' / ', etd.d_seat_no, ' / ', etd.d_pnr_no, '<br/>', 
                                IFNULL(etd.d_city, ''), '<br/>', 
                                IFNULL(DATE_FORMAT(etd.d_time, '%d/%m/%Y %h:%i:%s %p'), '')
                            )
                        , '')                    
                    ELSE
                        ''
                    END as departure,
                    CASE WHEN emt.is_arrival = 1 THEN
                        '<span style=\"color:red;\"><b>Released</b></span>'
                    WHEN emt.is_arrival IS NOT NULL AND emt.is_arrival = 0 THEN
                        IFNULL
                        (
                            CONCAT
                            (
                                eta.a_train_no, ' / ', eta.a_train_name, '<br/>', 
                                eta.a_coach_no, ' / ', eta.a_seat_no, ' / ', eta.a_pnr_no, '<br/>', 
                                IFNULL(eta.a_city, ''), '<br/>', 
                                IFNULL(DATE_FORMAT(eta.a_time, '%d/%m/%Y %h:%i:%s %p'), '')
                            )
                        , '')                    
                    ELSE
                        ''
                    END as arrival, em.d_bus_no, em.a_bus_no, em.dharmshala_name, em.room_no, em.is_requested,
                    emt.id as member_train_id, emt.departure_id, emt.arrival_id, emt.is_departure, emt.is_arrival,
                    etd.d_train_no, etd.d_train_name, etd.d_city, 
                    etd.d_coach_no, etd.d_seat_no, etd.d_pnr_no,
                    IFNULL(DATE_FORMAT(etd.d_time, '%d/%m/%Y %h:%i:%s %p'), '') as d_time,
                    eta.a_train_no, eta.a_train_name, eta.a_city, 
                    eta.a_coach_no, eta.a_seat_no, eta.a_pnr_no, 
                    IFNULL(DATE_FORMAT(eta.a_time, '%d/%m/%Y %h:%i:%s %p'), '') as a_time
                    FROM tbl_event_members em
                    LEFT JOIN tbl_event_member_trains emt ON emt.event_member_id = em.id AND emt.is_guest = 0
                    LEFT JOIN tbl_event_train_departure etd ON etd.id = emt.departure_id
                    LEFT JOIN tbl_event_train_arrival eta ON eta.id = emt.arrival_id
                    LEFT JOIN tbl_event_pfcs ep ON ep.id = em.event_pfc_id
                    LEFT JOIN master_family_details fd ON fd.id = em.member_id
                    LEFT JOIN master_pfc_details pd ON pd.pfc_no = fd.pfc_no AND pd.is_exists = 1
                    WHERE ep.is_received = 1 AND em.is_confirm != -1 AND em.is_deleted = 0 AND em.is_cancel = 0 AND ep.event_id = " . $event_id;

        if ($train_type != '')
        {
            if ($train_type == 1)
                $query2 .= " AND (emt.departure_id IS NOT NULL OR emt.arrival_id IS NOT NULL)";
            else if ($train_type == 0)
                $query2 .= " AND emt.departure_id IS NULL AND emt.arrival_id IS NULL";
        }

        $query = "SELECT table1.*,
                    (
                        SELECT COUNT(et.id) 
                        FROM tbl_event_train_details et 
                        LEFT JOIN tbl_event_train_departure etd ON etd.id = et.departure_id 
                        LEFT JOIN tbl_event_train_arrival eta ON eta.id = et.arrival_id
                        WHERE et.departure_id IS NOT NULL AND et.arrival_id IS NOT NULL AND etd.is_cancelled = 1 AND eta.is_cancelled = 1
                    ) as cancelled_trains,
                    (SELECT COUNT(id) FROM tbl_event_train_departure WHERE is_cancelled = 1) as cancelled_departure,
                    (SELECT COUNT(id) FROM tbl_event_train_arrival WHERE is_cancelled = 1) as cancelled_arrival
                    FROM 
                    (" . $query1 . " UNION " . $query2 . ") table1
                    WHERE 1 = 1";

        if ($is_confirm != -1 && $is_confirm != '')
        {
            $query .= " AND table1.is_confirm = " . $is_confirm;
        }

        if ($requested != -1)
        {
            $query .= " AND table1.is_requested = " . $requested;
        }

        $query .= " ORDER BY table1.is_confirm DESC, table1.reg_number ASC";

        return parent::executeQuery($query);
    }

    public function get_event_member_details($event_member_id)
    {
        $query = "SELECT em.*, ep.event_id, ep.pfc_no,
                    CASE WHEN em.is_confirm = 1 THEN
                        CONCAT('C-', LPAD(em.registration_number, 4, 0))
                    WHEN em.is_confirm = 0 THEN
                        CONCAT('W-', LPAD(em.registration_number, 4, 0))
                    ELSE
                        ''
                    END as registration_number,
                    CONCAT(fd.first_name, ' ', fd.middle_name, ' ', fd.family_surname) as member_name,
                    fd.gender, TIMESTAMPDIFF(YEAR, fd.birthdate, CURDATE()) as age,
                    etd.d_train_no, etd.d_train_name, etd.d_city, 
                    etd.d_coach_no, etd.d_seat_no, etd.d_pnr_no,
                    IFNULL(DATE_FORMAT(etd.d_time, '%d/%m/%Y %h:%i:%s %p'), '') as d_time,
                    eta.a_train_no, eta.a_train_name, eta.a_city, 
                    eta.a_coach_no, eta.a_seat_no, eta.a_pnr_no, 
                    IFNULL(DATE_FORMAT(eta.a_time, '%d/%m/%Y %h:%i:%s %p'), '') as a_time
                    FROM tbl_event_members em
                    LEFT JOIN tbl_event_pfcs ep ON ep.id = em.event_pfc_id
                    LEFT JOIN master_family_details fd ON fd.id = em.member_id
                    LEFT JOIN tbl_event_member_trains emt ON emt.event_member_id = em.id AND emt.is_guest = 0
                    LEFT JOIN tbl_event_train_departure etd ON etd.id = emt.departure_id AND emt.is_departure = 0
                    LEFT JOIN tbl_event_train_arrival eta ON eta.id = emt.arrival_id AND emt.is_arrival = 0
                    WHERE em.id = " . $event_member_id;

        return parent::executeQuery($query, TRUE);    
    }

    public function get_event_guest_details($event_guest_id)
    {
        $query = "SELECT eg.*, eg.donor_pfc_no as pfc_no, '' as member_id, 
                    eg.registration_number as reg_number, '2' as is_confirm,
                    CONCAT('G-', LPAD(eg.registration_number, 4, 0)) as registration_number, '' as first_name,
                    CONCAT(eg.guest_name, ' (', eg.donor_name, ') ') as member_name,
                    '' as birth_date, eg.age as age, eg.gender, eg.mobile_no,
                    etd.d_train_no, etd.d_train_name, etd.d_city, 
                    etd.d_coach_no, etd.d_seat_no, etd.d_pnr_no,
                    IFNULL(DATE_FORMAT(etd.d_time, '%d/%m/%Y %h:%i:%s %p'), '') as d_time,
                    eta.a_train_no, eta.a_train_name, eta.a_city, 
                    eta.a_coach_no, eta.a_seat_no, eta.a_pnr_no, 
                    IFNULL(DATE_FORMAT(eta.a_time, '%d/%m/%Y %h:%i:%s %p'), '') as a_time
                    FROM tbl_event_guests eg
                    LEFT JOIN tbl_event_member_trains emt ON emt.event_member_id = eg.id AND emt.is_guest = 1
                    LEFT JOIN tbl_event_train_departure etd ON etd.id = emt.departure_id AND emt.is_departure = 0
                    LEFT JOIN tbl_event_train_arrival eta ON eta.id = emt.arrival_id AND emt.is_arrival = 0
                    WHERE eg.id = " . $event_guest_id;

        return parent::executeQuery($query, TRUE);    
    }

    public function get_event_pfc_members($event_pfc_id)
    {
        $query = "SELECT em.*
                    FROM tbl_event_members em
                    WHERE em.is_deleted = 0 AND em.is_confirm = -1 AND em.is_cancel = 0 AND em.event_pfc_id = " . $event_pfc_id;

        return parent::executeQuery($query);
    }

    public function get_event_registered_pfc_numbers($event_id, $is_received = -1)
    {
        $query = "SELECT DISTINCT ep.*
                    FROM tbl_event_pfcs ep
                    WHERE ep.event_id = " . $event_id;

        if ($is_received != -1)
        {
            $query .= " AND ep.is_received = " . $is_received;
        }

        return parent::executeQuery($query);
    }

    public function get_event_pfc_numbers($event_id)
    {
        $query1 = "SELECT DISTINCT eg.donor_pfc_no as pfc_no
                    FROM tbl_event_guests eg
                    WHERE eg.event_id = " . $event_id;

        $query2 = "SELECT DISTINCT ep.pfc_no as pfc_no
                    FROM tbl_event_pfcs ep
                    WHERE ep.event_id = " . $event_id;

        $query = "SELECT DISTINCT table1.pfc_no FROM
                    (" . $query1 . " UNION " . $query2 . ") table1 ORDER BY table1.pfc_no";

        return parent::executeQuery($query);
    }

    public function get_event_pfc_registered_members($event_id, $pfc_no)
    {
        $query = "SELECT em.id,
                    CASE WHEN em.is_confirm = 1 THEN
                        CONCAT(fd.first_name, ' ', fd.middle_name, ' ', fd.family_surname, ' (C-', LPAD(em.registration_number, 4, 0), ')')
                    WHEN em.is_confirm = 0 THEN
                        CONCAT(fd.first_name, ' ', fd.middle_name, ' ', fd.family_surname, ' (W-', LPAD(em.registration_number, 4, 0), ')')
                    ELSE
                        CONCAT(fd.first_name, ' ', fd.middle_name, ' ', fd.family_surname)
                    END as member_name
                    FROM tbl_event_members em
                    LEFT JOIN tbl_event_pfcs ep ON ep.id = em.event_pfc_id
                    LEFT JOIN master_family_details fd ON fd.id = em.member_id
                    WHERE ep.is_received = 1 AND em.is_deleted = 0 AND em.is_confirm != -1 AND em.is_cancel = 0 AND ep.event_id = " . $event_id . " AND ep.pfc_no = " . $pfc_no;

        return parent::executeQuery($query);
    }

    public function get_event_pfc_registered_guests($event_id, $pfc_no)
    {
        $query = "SELECT eg.id,
                    CONCAT(eg.guest_name, ' (G-', LPAD(eg.registration_number, 4, 0), ')') as member_name
                    FROM tbl_event_guests eg
                    WHERE eg.is_cancel = 0 AND eg.event_id = " . $event_id . " AND eg.donor_pfc_no = " . $pfc_no;

        return parent::executeQuery($query);
    }

    public function get_event_registration_number($event_id, $is_confirm)
    {
        if ($is_confirm == 0)
        {
            $query = "SELECT IFNULL(MAX(em.registration_number_original), 0) as registration_number
                    FROM tbl_event_members em
                    LEFT JOIN tbl_event_pfcs ep ON ep.id = em.event_pfc_id
                    WHERE ep.is_received = 1 AND em.is_deleted = 0 AND ep.event_id = " . $event_id . " AND em.is_confirm_original = " . $is_confirm;
        }
        else
        {
            $query = "SELECT IFNULL(MAX(em.registration_number), 0) as registration_number
                    FROM tbl_event_members em
                    LEFT JOIN tbl_event_pfcs ep ON ep.id = em.event_pfc_id
                    WHERE ep.is_received = 1 AND em.is_deleted = 0 AND ep.event_id = " . $event_id . " AND em.is_confirm = " . $is_confirm;
        }

        return parent::executeQuery($query, TRUE)->registration_number;
    }

    public function get_event_guest_registration_number($event_id)
    {
        $query = "SELECT IFNULL(MAX(eg.registration_number), 0) as registration_number
                    FROM tbl_event_guests eg
                    WHERE eg.event_id = " . $event_id;

        return parent::executeQuery($query, TRUE)->registration_number;
    }

    public function check_guest_details($event_id, $params)
    {
        $query = "SELECT eg.id
                    FROM tbl_event_guests eg
                    WHERE eg.event_id = " . $event_id . " 
                    AND eg.donor_name = '" . $params['donor_name'] . "' AND eg.guest_name = '" . $params['guest_name'] . "' 
                    AND eg.gender = '" . $params['gender'] . "' AND eg.age = " . $params['age'];

        return parent::executeQuery($query, TRUE);
    }

    public function check_departure_train_details($event_id, $params)
    {
        $query = "SELECT etd.id
                    FROM tbl_event_train_departure etd
                    WHERE etd.event_id = " . $event_id . " 
                    AND etd.d_train_no = '" . $params['d_train_no'] . "' AND etd.d_train_name = '" . $params['d_train_name'] . "' 
                    AND etd.d_coach_no = '" . $params['d_coach_no'] . "' AND etd.d_seat_no = '" . $params['d_seat_no'] . "' 
                    AND etd.d_pnr_no = '" . $params['d_pnr_no'] . "' AND etd.d_city = '" . $params['d_city'] . "' 
                    AND etd.d_time = '" . $params['d_time'] . "'";

        return parent::executeQuery($query, TRUE);
    }

    public function check_arrival_train_details($event_id, $params)
    {
        $query = "SELECT eta.id
                    FROM tbl_event_train_arrival eta
                    WHERE eta.event_id = " . $event_id . " 
                    AND eta.a_train_no = '" . $params['a_train_no'] . "' 
                    AND eta.a_train_name = '" . $params['a_train_name'] . "' AND eta.a_coach_no = '" . $params['a_coach_no'] . "' 
                    AND eta.a_seat_no = '" . $params['a_seat_no'] . "' AND eta.a_pnr_no = '" . $params['a_pnr_no'] . "' 
                    AND eta.a_city = '" . $params['a_city'] . "' AND eta.a_time = '" . $params['a_time'] . "'";

        return parent::executeQuery($query, TRUE);
    }

    public function get_event_cancelled_trains($event_id, $train_type = 0)
    {
        if ($train_type == 1)
        {
            $query = "SELECT etd.id, etd.name as member_details,
                    IFNULL
                    (
                        CONCAT
                        (
                            etd.d_train_no, ' / ', etd.d_train_name, ' / ', etd.d_city, '<br/>', 
                            etd.d_coach_no, ' / ', etd.d_seat_no, ' / ', etd.d_pnr_no, '<br/>', 
                            IFNULL(DATE_FORMAT(etd.d_time, '%d/%m/%Y %h:%i:%s %p'), '')
                        )
                    , '') as departure,
                    '' as arrival
                    FROM tbl_event_train_departure etd
                    WHERE etd.is_cancelled = 1 AND etd.event_id = " . $event_id;
        }
        else if ($train_type == 2)
        {
            $query = "SELECT eta.id, eta.name as member_details,
                    '' as departure,
                    IFNULL
                    (
                        CONCAT
                        (
                            eta.a_train_no, ' / ', eta.a_train_name, ' / ', eta.a_city, '<br/>', 
                            eta.a_coach_no, ' / ', eta.a_seat_no, ' / ', eta.a_pnr_no, '<br/>', 
                            IFNULL(DATE_FORMAT(eta.a_time, '%d/%m/%Y %h:%i:%s %p'), '')
                        )
                    , '') as arrival
                    FROM tbl_event_train_arrival eta
                    WHERE eta.is_cancelled = 1 AND eta.event_id = " . $event_id;
        }
        else
        {
            $query = "SELECT et.id, etd.name as member_details,
                    IFNULL
                    (
                        CONCAT
                        (
                            etd.d_train_no, ' / ', etd.d_train_name, ' / ', etd.d_city, '<br/>', 
                            etd.d_coach_no, ' / ', etd.d_seat_no, ' / ', etd.d_pnr_no, '<br/>', 
                            IFNULL(DATE_FORMAT(etd.d_time, '%d/%m/%Y %h:%i:%s %p'), '')
                        )
                    , '') as departure,
                    IFNULL
                    (
                        CONCAT
                        (
                            eta.a_train_no, ' / ', eta.a_train_name, ' / ', eta.a_city, '<br/>', 
                            eta.a_coach_no, ' / ', eta.a_seat_no, ' / ', eta.a_pnr_no, '<br/>', 
                            IFNULL(DATE_FORMAT(eta.a_time, '%d/%m/%Y %h:%i:%s %p'), '')
                        )
                    , '') as arrival
                    FROM tbl_event_train_details et
                    LEFT JOIN tbl_event_train_departure etd ON etd.id = et.departure_id
                    LEFT JOIN tbl_event_train_arrival eta ON eta.id = et.arrival_id
                    WHERE et.departure_id IS NOT NULL AND et.arrival_id IS NOT NULL AND etd.is_cancelled = 1 AND eta.is_cancelled = 1 AND et.event_id = " . $event_id;
        }

        return parent::executeQuery($query);
    }

    public function get_event_member_train_details($event_member_id, $is_guest)
    {
        $query = "SELECT emt.*
                    FROM tbl_event_member_trains emt
                    WHERE emt.event_member_id = " . $event_member_id . " AND emt.is_guest = " . $is_guest;

        return parent::executeQuery($query, TRUE);
    }

    public function get_event_train_details($train_id)
    {
        $query = "SELECT et.*
                    FROM tbl_event_train_details et
                    WHERE et.id = " . $train_id;

        return parent::executeQuery($query, TRUE);
    }

    public function get_event_member_data($event_id, $registration_code)
    {
        $registration_number = substr($registration_code, 2);

        if (substr($registration_code, 0, 2) == 'G-')
        {
            $query = "SELECT eg.*, 
                        CONCAT
                        (
                            'G-', LPAD(eg.registration_number, 4, 0), ' ', 
                            CONCAT(eg.guest_name, ' (', eg.donor_name, ') '), 
                            ' (', eg.gender, ') (', eg.age, ')'
                        ) as member_details
                        FROM tbl_event_guests eg
                        WHERE eg.event_id = " . $event_id . " AND eg.registration_number = " . $registration_number;

            return parent::executeQuery($query, TRUE);
        }
        else
        {
            $is_confirm = -1;
            if (substr($registration_code, 0, 2) == 'C-')
            {
                $is_confirm = 1;
            }
            else if (substr($registration_code, 0 ,2) == 'W-')
            {
                $is_confirm = 0;
            }

            if ($is_confirm != -1)
            {
                $query = "SELECT em.*,
                            CONCAT
                            (
                                CASE WHEN em.is_confirm_original = 1 THEN
                                    CONCAT('C-', LPAD(em.registration_number_original, 4, 0))
                                WHEN em.is_confirm_original = 0 THEN
                                    CONCAT('W-', LPAD(em.registration_number_original, 4, 0))
                                ELSE
                                    ''
                                END, ' ',
                                CONCAT(fd.first_name, ' ', fd.middle_name, ' ', fd.family_surname),
                                ' (', fd.gender, ') (', TIMESTAMPDIFF(YEAR, fd.birthdate, CURDATE()), ')'
                            ) as member_details
                            FROM tbl_event_members em
                            LEFT JOIN tbl_event_pfcs ep ON ep.id = em.event_pfc_id
                            LEFT JOIN master_family_details fd ON fd.id = em.member_id
                            WHERE ep.event_id = " . $event_id . " AND em.is_confirm = " . $is_confirm . " AND em.registration_number = " . $registration_number;

                return parent::executeQuery($query, TRUE);
            }
        }

        return -1;
    }

    public function get_event_member_original_data($event_id, $registration_code)
    {
        $registration_number = substr($registration_code, 2);

        if (substr($registration_code, 0, 2) == 'G-')
        {
            $query = "SELECT eg.*, 
                        CONCAT
                        (
                            'G-', LPAD(eg.registration_number, 4, 0), ' ', 
                            CONCAT(eg.guest_name, ' (', eg.donor_name, ') '), 
                            ' (', eg.gender, ') (', eg.age, ')'
                        ) as member_details
                        FROM tbl_event_guests eg
                        WHERE eg.event_id = " . $event_id . " AND eg.registration_number = " . $registration_number;

            return parent::executeQuery($query, TRUE);
        }
        else
        {
            $is_confirm = -1;
            if (substr($registration_code, 0, 2) == 'C-')
            {
                $is_confirm = 1;
            }
            else if (substr($registration_code, 0 ,2) == 'W-')
            {
                $is_confirm = 0;
            }

            if ($is_confirm != -1)
            {
                $query = "SELECT em.*,
                            CONCAT
                            (
                                CASE WHEN em.is_confirm_original = 1 THEN
                                    CONCAT('C-', LPAD(em.registration_number_original, 4, 0))
                                WHEN em.is_confirm_original = 0 THEN
                                    CONCAT('W-', LPAD(em.registration_number_original, 4, 0))
                                ELSE
                                    ''
                                END, ' ',
                                CONCAT(fd.first_name, ' ', fd.middle_name, ' ', fd.family_surname),
                                ' (', fd.gender, ') (', TIMESTAMPDIFF(YEAR, fd.birthdate, CURDATE()), ')'
                            ) as member_details
                            FROM tbl_event_members em
                            LEFT JOIN tbl_event_pfcs ep ON ep.id = em.event_pfc_id
                            LEFT JOIN master_family_details fd ON fd.id = em.member_id
                            WHERE ep.event_id = " . $event_id . " AND em.is_confirm_original = " . $is_confirm . " AND em.registration_number_original = " . $registration_number;

                return parent::executeQuery($query, TRUE);
            }
        }

        return -1;
    }

    public function get_event_dharmshala($event_id = '')
    {
        $query = "SELECT ed.*, e.title as event_title,
                    (SELECT GROUP_CONCAT(CONCAT(capacity, ' - ', rooms) SEPARATOR '<br/>') as room_details FROM tbl_event_dharmshala_rooms WHERE dharmshala_id = ed.id) as room_details
                    FROM tbl_event_dharmshala ed
                    LEFT JOIN tbl_events e ON e.id = ed.event_id";

        if ($event_id != '') 
            $query .= " WHERE ed.event_id = " . $event_id;

        return parent::executeQuery($query);
    }

    public function get_event_dharmshala_details($id)
    {
        $query = "SELECT ed.*
                    FROM tbl_event_dharmshala ed
                    WHERE ed.id = " . $id;

        $details = parent::executeQuery($query, TRUE);
        $details->rooms = $this->get_event_dharmshala_rooms($details->id);

        return $details;
    }

    public function get_event_dharmshala_rooms($id)
    {
        $query = "SELECT * FROM tbl_event_dharmshala_rooms WHERE dharmshala_id = " . $id;
        return parent::executeQuery($query);        
    }

    public function delete_dharmshala($id)
    {
        $query = "DELETE FROM tbl_event_dharmshala_rooms WHERE dharmshala_id = " . $id;
        $this->db->query($query);

        $query = "DELETE FROM tbl_event_dharmshala WHERE id = " . $id;
        $this->db->query($query);
    }

    public function get_dharmshala_requests($event_id = '', $capacity = '')
    {
        $query = "SELECT *, 
                    DATE_FORMAT(created_date, '%d/%m/%Y') as r_date,
                    DATE_FORMAT(created_date, '%Y%m%d%H%i%s') as ordering_date
                    FROM tbl_event_dharmshala_requests WHERE 1 = 1";

        if ($event_id != '') 
            $query .= " AND event_id = " . $event_id;

        if ($capacity != '') 
            $query .= " AND room_capacity = " . $capacity;

        $data = parent::executeQuery($query);
        foreach ($data as $list)
        {
            $this->get_request_pfc_details($list);
        }

        return $data;
    }

    public function get_dharmshala_request_details($id)
    {
        $query = "SELECT *, 
                    DATE_FORMAT(created_date, '%d/%m/%Y') as r_date,
                    DATE_FORMAT(created_date, '%Y%m%d%H%i%s') as ordering_date
                    FROM tbl_event_dharmshala_requests WHERE id = " . $id;

        $data = parent::executeQuery($query, TRUE);

        $this->get_request_pfc_details($data);

        return $data;
    }

    private function get_request_pfc_details($list)
    {
        $pfc_members_names = '';
        $other_pfc_members_names = '';

        $total_pfc_members = 0;
        $total_other_pfc_members = 0;

        if ($list->pfc_members != NULL)
        {
            $query = "SELECT GROUP_CONCAT(CONCAT('(C-', LPAD(em.registration_number, 4, 0), ') ', fd.first_name, ' ', fd.middle_name, ' ', fd.family_surname, ' [', fd.gender, ']', ' [', TIMESTAMPDIFF(YEAR, fd.birthdate, CURDATE()), ']') SEPARATOR '<br/>') as names
                        FROM tbl_event_members em
                        LEFT JOIN master_family_details fd ON fd.id = em.member_id
                        WHERE em.id IN (" . $list->pfc_members . ")";

            $pfc_members_names = parent::executeQuery($query, TRUE)->names;
            $total_pfc_members += count(explode(",", $list->pfc_members));
        }

        if ($list->pfc_guests != NULL)
        {
            $query = "SELECT GROUP_CONCAT(CONCAT('(G-', LPAD(eg.registration_number, 4, 0), ') ', eg.guest_name, ' [', eg.donor_pfc_no, ']', ' [', eg.gender, ']', ' [', eg.age, ']') SEPARATOR '<br/>') as names
                        FROM tbl_event_guests eg
                        WHERE eg.id IN (" . $list->pfc_guests . ")";

            $pfc_guests_names = parent::executeQuery($query, TRUE)->names;

            if ($pfc_members_names != '' && $pfc_guests_names != '')
                $pfc_members_names .= '<br/>';

            $pfc_members_names .= $pfc_guests_names;
            $total_pfc_members += count(explode(",", $list->pfc_guests));
        }

        $list->pfc_members_names = $pfc_members_names;
        $list->total_pfc_members = $total_pfc_members;

        if ($list->other_pfc_members != NULL)
        {
            $query = "SELECT GROUP_CONCAT(CONCAT('(C-', LPAD(em.registration_number, 4, 0), ') ', fd.first_name, ' ', fd.middle_name, ' ', fd.family_surname, ' [', ep.pfc_no, ']', ' [', fd.gender, ']', ' [', TIMESTAMPDIFF(YEAR, fd.birthdate, CURDATE()), ']') SEPARATOR '<br/>') as names
                        FROM tbl_event_members em
                        LEFT JOIN tbl_event_pfcs ep ON ep.id = em.event_pfc_id
                        LEFT JOIN master_family_details fd ON fd.id = em.member_id
                        WHERE em.id IN (" . $list->other_pfc_members . ")";

            $other_pfc_members_names = parent::executeQuery($query, TRUE)->names;
            $total_other_pfc_members += count(explode(",", $list->other_pfc_members));
        }

        if ($list->other_pfc_guests != NULL)
        {
            $query = "SELECT GROUP_CONCAT(CONCAT('(G-', LPAD(eg.registration_number, 4, 0), ') ', eg.guest_name, ' [', eg.donor_pfc_no, ']', ' [', eg.gender, ']', ' [', eg.age, ']') SEPARATOR '<br/>') as names
                        FROM tbl_event_guests eg
                        WHERE eg.id IN (" . $list->other_pfc_guests . ")";

            $other_pfc_guests_names = parent::executeQuery($query, TRUE)->names;

            if ($other_pfc_members_names != '' && $other_pfc_guests_names != '')
                $other_pfc_members_names .= '<br/>';

            $other_pfc_members_names .= $other_pfc_guests_names;
            $total_other_pfc_members += count(explode(",", $list->other_pfc_guests));
        }

        $list->other_pfc_members_names = $other_pfc_members_names;
        $list->total_other_pfc_members = $total_other_pfc_members;

        $total_members = $total_pfc_members + $total_other_pfc_members;
        if ($total_members < $list->room_capacity)
            $list->room_capacity_value = '<b style="color: red;">' . $list->room_capacity . '</b>';
        else
            $list->room_capacity_value = $list->room_capacity;
    }

    public function delete_dharmshala_request($id)
    {
        $details = $this->get_dharmshala_request_details($id);

        if ($details->pfc_members != NULL)
        {
            $query = "UPDATE tbl_event_members SET is_requested = 0, dharmshala_name = NULL, room_no = NULL WHERE id IN (" . $details->pfc_members . ")";
            $this->db->query($query);
        }

        if ($details->pfc_guests != NULL)
        {
            $query = "UPDATE tbl_event_guests SET is_requested = 0, dharmshala_name = NULL, room_no = NULL WHERE id IN (" . $details->pfc_guests . ")";
            $this->db->query($query);
        }

        if ($details->other_pfc_members != NULL)
        {
            $query = "UPDATE tbl_event_members SET is_requested = 0, dharmshala_name = NULL, room_no = NULL WHERE id IN (" . $details->other_pfc_members . ")";
            $this->db->query($query);
        }

        if ($details->other_pfc_guests != NULL)
        {
            $query = "UPDATE tbl_event_guests SET is_requested = 0, dharmshala_name = NULL, room_no = NULL WHERE id IN (" . $details->other_pfc_guests . ")";
            $this->db->query($query);
        }

        $query = "DELETE FROM tbl_event_dharmshala_requests WHERE id = " . $id;
        $this->db->query($query);
    }

    public function update_room_details($id)
    {
        $details = $this->get_dharmshala_request_details($id);

        if ($details->pfc_members != NULL)
        {
            $query = "UPDATE tbl_event_members SET is_requested = 1, dharmshala_name = '" . $details->dharmshala_name . "', room_no = '" . $details->room_no . "' WHERE id IN (" . $details->pfc_members . ")";
            $this->db->query($query);
        }

        if ($details->pfc_guests != NULL)
        {
            $query = "UPDATE tbl_event_guests SET is_requested = 1, dharmshala_name = '" . $details->dharmshala_name . "', room_no = '" . $details->room_no . "' WHERE id IN (" . $details->pfc_guests . ")";
            $this->db->query($query);
        }

        if ($details->other_pfc_members != NULL)
        {
            $query = "UPDATE tbl_event_members SET is_requested = 1, dharmshala_name = '" . $details->dharmshala_name . "', room_no = '" . $details->room_no . "' WHERE id IN (" . $details->other_pfc_members . ")";
            $this->db->query($query);
        }

        if ($details->other_pfc_guests != NULL)
        {
            $query = "UPDATE tbl_event_guests SET is_requested = 1, dharmshala_name = '" . $details->dharmshala_name . "', room_no = '" . $details->room_no . "' WHERE id IN (" . $details->other_pfc_guests . ")";
            $this->db->query($query);
        }
    }

    public function get_requested_members($event_id, $pfc_no)
    {
        $query1 = "SELECT GROUP_CONCAT(eg.id) as member_ids, eg.donor_pfc_no as pfc_no
                    FROM tbl_event_guests eg
                    WHERE eg.event_id = " . $event_id . " AND eg.donor_pfc_no = '" . $pfc_no . "'
                     GROUP BY eg.donor_pfc_no";

        $query2 = "SELECT GROUP_CONCAT(em.id) as member_ids, ep.pfc_no as pfc_no
                    FROM tbl_event_members em
                    LEFT JOIN tbl_event_pfcs ep ON ep.id = em.event_pfc_id
                    WHERE ep.event_id = " . $event_id . " AND ep.pfc_no = '" . $pfc_no . "'
                     GROUP BY ep.pfc_no";

        $query = "SELECT GROUP_CONCAT(table1.member_ids) as member_ids 
                    FROM (" . $query1 . " UNION " . $query2 . ") as table1
                     GROUP BY table1.pfc_no";

        return parent::executeQuery($query);
    }

    public function get_dharmshala_requests_having_member($member_id)
    {
        $query = "SELECT * FROM tbl_event_dharmshala_requests WHERE pfc_members LIKE '%" . $member_id . "%' OR other_pfc_members LIKE '%" . $member_id . "%'";

        return parent::executeQuery($query);
    }

    public function get_dharmshala_requests_having_guest($member_id)
    {
        $query = "SELECT * FROM tbl_event_dharmshala_requests WHERE pfc_guests LIKE '%" . $member_id . "%' OR other_pfc_guests LIKE '%" . $member_id . "%'";

        return parent::executeQuery($query);
    }

    public function get_event_visitors($event_id = -1, $is_cancelled = -1)
    {
        $query = "SELECT v.*, e.title as event_title,
                    DATE_FORMAT(v.created_date, '%d/%m/%Y') AS cdate
                    FROM tbl_visitors v
                    LEFT JOIN tbl_events e ON e.id = v.event_id
                    WHERE 1 = 1";

        if ($event_id != -1)
        {
            $query .= " AND event_id = " . $event_id;
        }

        if ($is_cancelled != -1)
        {
            $query .= " AND is_cancelled = " . $is_cancelled;
        }

        return parent::executeQuery($query);
    }

    public function get_last_registration_no($event_id)
    {
        $query = "SELECT MAX(registration_no) as reg_no FROM tbl_visitors WHERE event_id = " . $event_id;

        return parent::executeQuery($query, true)->reg_no;
    }

    public function get_visitor_details($event_id, $reg_no)
    {
        $query = "SELECT * FROM tbl_visitors WHERE event_id = " . $event_id . " AND registration_no = " . $reg_no;

        return parent::executeQuery($query, true);
    }

    public function get_lucky_draws($event_id)
    {
        $query = "SELECT vld.*, e.title as event_title,
                    CONCAT(vld.lucky_reg_no, '<br/>', v.name, ' (', v.mobile_no, ')') as lucky_visitor_details,
                    DATE_FORMAT(vld.created_date, '%d/%m/%Y') AS cdate
                    FROM tbl_visitors_lucky_draw vld
                    LEFT JOIN tbl_visitors v ON v.registration_no = vld.lucky_reg_no
                    LEFT JOIN tbl_events e ON e.id = v.event_id
                    WHERE 1 = 1";

        if ($event_id != -1)
        {
            $query .= " AND vld.event_id = " . $event_id;
        }        

        return parent::executeQuery($query);
    }

    public function get_pfc_messages()
    {
        $query = "SELECT pm.*,
                    DATE_FORMAT(pm.sent_date, '%d/%m/%Y %H:%i:%s') AS sdate,
                    DATE_FORMAT(pm.sent_date, '%Y%M%d%H%i%s') AS send_ording_date,
                    DATE_FORMAT(pm.created_date, '%d/%m/%Y') AS cdate
                    FROM tbl_pfc_messages pm";        

        return parent::executeQuery($query);
    }
}
