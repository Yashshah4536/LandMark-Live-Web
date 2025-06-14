<?php

/**
 * Log Activity for everything
 * @param  string $description Activity Description
 * @param  integer $master_table_id Table Primary Key
 * @param integer $log_type
 */
function log_activity($description, $master_table_id, $log_type)
{
    $CI = & get_instance();
    $insert_parameters = array(
        'description' => $description,
        'master_table_id' => $master_table_id,
        'log_type' => $log_type,
        'created_by' => $CI->session->userdata['logged_in']['USER_ID']
    );
    $CI->db->insert('tbl_activity_log', $insert_parameters);
}

// Added by Shubhangi - DO NOT CHANGE
function upload_image_news($files, $path)
{
    if (!file_exists($path))
    {
        mkdir($path, 0777, true);
    }
    $CI = &get_instance();
    if (count($files['name'][0]) > 0)
    {
        $_FILES['file']['name'] = $files['name'][0];
        $_FILES['file']['type'] = $files['type'][0];
        $_FILES['file']['tmp_name'] = $files['tmp_name'][0];
        $_FILES['file']['error'] = $files['error'][0];
        $_FILES['file']['size'] = $files['size'][0];

        //  File upload configuration
        $config['upload_path'] = $path;
        $config['allowed_types'] = '*';
        $config['max_size'] = 1024 * 50;
        $config['encrypt_name'] = TRUE;
        $config['overwrite'] = FALSE;

        // Load and initialize upload library
        $CI->load->library('upload', $config);
        $CI->upload->initialize($config);

        if ($CI->upload->do_upload('file'))
        {
            $file_data = $CI->upload->data();

            $success = array('success' => 'File uploaded successfully', 'image' => $file_data['file_name'], 'image_ori' => $file_data['orig_name']);
            return $success;
        }
        else
        {
            $error = array('error' => $CI->upload->display_errors());
            return 0;
        }
    }
}

function upload_image($files, $path, $file_name = '')
{
    if (!file_exists($path))
    {
        mkdir($path, 0777, true);
    }
    $CI = &get_instance();
    if (count($files['name']) > 0)
    {
        $_FILES['file']['name'] = $files['name'];
        $_FILES['file']['type'] = $files['type'];
        $_FILES['file']['tmp_name'] = $files['tmp_name'];
        $_FILES['file']['error'] = $files['error'];
        $_FILES['file']['size'] = $files['size'];

        //  File upload configuration
        $config['upload_path'] = $path;
        $config['allowed_types'] = '*';
        $config['max_size'] = 1024 * 50;
        $config['encrypt_name'] = TRUE;
        $config['overwrite'] = FALSE;

        if ($file_name != '')
        {
            $config['file_name'] = $file_name;
            $config['encrypt_name'] = FALSE;
            $config['overwrite'] = TRUE;
        }

        // Load and initialize upload library
        $CI->load->library('upload', $config);
        $CI->upload->initialize($config);

        if ($CI->upload->do_upload('file'))
        {
            $file_data = $CI->upload->data();

            $success = array('success' => 'File uploaded successfully', 'image' => $file_data['file_name'], 'image_ori' => $file_data['orig_name']);
            return $success;
        }
        else
        {
            $error = array('error' => $CI->upload->display_errors());
            return 0;
        }
    }
}

function download_file_global($file_path, $file_ori_name)
{
    if (file_exists($file_path))
    {
        $file_data = file_get_contents($file_path);
        force_download($file_ori_name, $file_data);
    }
}

// Added by Shubhangi - DO NOT CHANGE
function strong_text($text)
{
    return "<strong>" . $text . "</strong>";
}

function encrypt_string($string)
{
    $cipher_method = "AES-128-CTR";

    $options = 0;
    $encryption_iv = '1234567891011121';
    $encryption_key = "GeeksforGeeks";

    $iv_length = openssl_cipher_iv_length($cipher_method);

    return openssl_encrypt($string, $cipher_method, $encryption_key, $options, $encryption_iv);
}

function decrypt_string($encrypted_string)
{
    $cipher_method = "AES-128-CTR";

    $options = 0;
    $decryption_iv = '1234567891011121';
    $decryption_key = "GeeksforGeeks";
      
    $iv_length = openssl_cipher_iv_length($cipher_method);

    return openssl_decrypt($encrypted_string, $cipher_method, $decryption_key, $options, $decryption_iv);
}

function get_image_url($image_name)
{
    if (file_exists(USER_IMAGE_PATH . $image_name))
    {
        return USER_IMAGE_URL . $image_name;
    }
    else
    {
        return DEFAULT_USER_IMAGE;
    }
}

function convert_object_comma_string($data)
{
    $counts = array_map(function ($object)
    {
        return $object->counts;
    }, $data);
    return implode(",", $counts);
}

function convert_date_ymd($date)
{
    $cdate = str_replace('/', '-', $date);
    return date('Y-m-d', strtotime($cdate));
}

function get_parent_pages($type = -1)
{
    $CI = &get_instance();

    $query = "SELECT id, name, parent_id, slug, IFNULL(url, '') as url, IFNULL(icon_name, '') as icon_name, DATE_FORMAT(created_date, '%d/%m/%Y') as cdate FROM master_tbl_pages";

    $where = " WHERE do_show = 1 AND parent_id = 0";

    if ($type != -1)
    {
        $where .= " AND type = " . $type;
    }

    $query = $query . $where;

    $parent_pages = $CI->common_model->executeQuery($query);

    foreach ($parent_pages as $parent_page)
    {
        $slugs = array();

        $pages = get_pages($parent_page->id);
        foreach ($pages as $page) 
        {
            array_push($slugs, $page->slug);
        }

        $parent_page->pages = $pages;
        $parent_page->slugs = $slugs;
    }

    return $parent_pages;
}

function get_pages($parent_id)
{
    $CI = &get_instance();

    $query = "SELECT id, name, parent_id, slug, IFNULL(url, '') as url, IFNULL(icon_name, '') as icon_name, DATE_FORMAT(created_date, '%d/%m/%Y') as cdate FROM master_tbl_pages WHERE do_show = 1 AND parent_id = " . $parent_id;

    return $CI->common_model->executeQuery($query);
}

function get_page($page_id)
{
    $CI = &get_instance();

    $query = "SELECT id, name, parent_id, slug, IFNULL(url, '') as url, IFNULL(icon_name, '') as icon_name, DATE_FORMAT(created_date, '%d/%m/%Y') as cdate FROM master_tbl_pages WHERE do_show = 1 AND id = " . $page_id;

    return $CI->common_model->executeQuery($query, true);
}

function get_user_pages($user_id, $type = -1)
{
    $CI = &get_instance();

    $query = "SELECT count(rp.id) as count
                FROM tbl_role_permissions rp
                LEFT JOIN master_tbl_pages p ON p.id = rp.permission_id";

    $where = " WHERE p.do_show = 1 AND p.parent_id = 0";

    if ($user_id != -1)
    {
        $where .= " AND rp.user_id = " . $user_id;
    }

    if ($type != -1)
    {
        $where .= " AND p.type = " . $type;
    }

    $query = $query . $where . " GROUP BY rp.user_id";

    return $CI->common_model->executeQuery($query, true)->count;
}

function get_groups()
{
    $CI = &get_instance();
    //if ($this->session->userdata['logged_in']['TYPE'] == 0)
    if (!empty($_SESSION['logged_in']['TYPE']) && $_SESSION['logged_in']['TYPE'] == 0)
    {
        $query = "SELECT ng.id, ng.name FROM tbl_users_news_schedule ns JOIN tbl_news_group ng ON ns.group_id = ng.id WHERE is_deleted = 0 AND  ns.user_id = " . $_SESSION['logged_in']['USER_ID'] . " GROUP BY ns.group_id";
    }
    else
    {
        $query = "SELECT id, name FROM tbl_news_group WHERE is_deleted = 0";
    }
    $data = $CI->common_model->executeQuery($query);
    return $data;
}

function get_groups_post_news($ids)
{
    $CI = &get_instance();

    $query = "SELECT id, name FROM tbl_news_group WHERE is_deleted = 0 AND id IN (" . $ids . ")";
    $data = $CI->common_model->executeQuery($query);

    return $data;
}

function get_superadmin_cnt()
{
    $CI = &get_instance();
    $query = "SELECT count(id) as cnt FROM master_tbl_users WHERE usertype = 2";
    $data = $CI->common_model->executeQuery($query, true);
    return $data->cnt;
}

function get_news_cnt()
{
    $CI = &get_instance();
    $query = "SELECT count(id) as cnt FROM tbl_news WHERE is_deleted = 0";
    $data = $CI->common_model->executeQuery($query, true);
    return $data->cnt;
}

function get_newsgroup_cnt()
{
    $CI = &get_instance();
    $query = "SELECT count(id) as cnt FROM tbl_news_group  WHERE is_deleted = 0";
    $data = $CI->common_model->executeQuery($query, true);
    return $data->cnt;
}

function get_templates_cnt()
{
    $CI = &get_instance();
    $query = "SELECT count(id) as cnt FROM master_tbl_templates";
    $data = $CI->common_model->executeQuery($query, true);
    return $data->cnt;
}

function get_types()
{
    $CI = &get_instance();
    $query = "SELECT id, name FROM master_tbl_content_type";
    $data = $CI->common_model->executeQuery($query);
    return $data;
}

function get_city_id($city_name)
{
    $CI = &get_instance();
    $query = "SELECT id FROM master_tbl_cities WHERE name = '" . $city_name . "'";
    $data = $CI->common_model->executeQuery($query, true);
    return $data->id;
}

function get_area_id($area_name)
{
    $CI = &get_instance();
    $query = "SELECT id FROM master_tbl_areas WHERE name = '" . $area_name . "'";
    $data = $CI->common_model->executeQuery($query, true);
    return $data->id;
}

function get_vendor_id($vendor_name)
{
    $CI = &get_instance();
    $query = "SELECT id FROM master_tbl_vendors WHERE name = '" . $vendor_name . "'";
    $data = $CI->common_model->executeQuery($query, true);
    return $data->id;
}

function get_help_vendor_details($help_id, $vendor_id)
{
    $CI = &get_instance();
    $query = "SELECT hv.*, v.name as vendor_name
                FROM tbl_helped_vendors hv
                LEFT JOIN master_tbl_vendors v ON v.id = hv.vendor_id
                WHERE hv.help_id = " . $help_id . " AND hv.vendor_id = " . $vendor_id;

    return $CI->common_model->executeQuery($query, true);
}

function get_item_id($item_name)
{
    $CI = &get_instance();
    $query = "SELECT id FROM master_tbl_items WHERE name = '" . $item_name . "'";
    $data = $CI->common_model->executeQuery($query, true);
    return $data->id;
}

function get_current_events()
{
    $CI = &get_instance();

    $query = "SELECT e.*,
                DATE_FORMAT(e.start_date, '%d/%m/%Y') AS sdate,
                DATE_FORMAT(e.end_date, '%d/%m/%Y') AS edate,
                DATE_FORMAT(e.created_date, '%d/%m/%Y') AS cdate,
                DATE_FORMAT(e.updated_date, '%d/%m/%Y') AS udate
                FROM tbl_events e WHERE is_exhibition = 1 AND CURDATE() BETWEEN e.start_date AND e.end_date ORDER BY e.end_date DESC";    

    return $CI->common_model->executeQuery($query);
}

function get_events($is_exhibition = -1)
{
    $CI = &get_instance();

    $user_id = '';

    $user_type = $CI->session->userdata['logged_in']['TYPE'];
    if ($user_type == 3)
        $user_id = $CI->session->userdata['logged_in']['USER_ID'];

    $query = "SELECT e.*,
                CASE WHEN is_exhibition = 1 THEN
                    CONCAT(e.title, ' (Exhibition)')
                ELSE
                    e.title
                END as title,
                DATE_FORMAT(e.start_date, '%d/%m/%Y') AS sdate,
                DATE_FORMAT(e.end_date, '%d/%m/%Y') AS edate,
                DATE_FORMAT(e.created_date, '%d/%m/%Y') AS cdate,
                DATE_FORMAT(e.updated_date, '%d/%m/%Y') AS udate
                FROM tbl_events e";

    if ($is_exhibition != -1)
    {
        $query .= " WHERE is_exhibition = " . $is_exhibition;
    }
    else
    {
        $query .= " WHERE 1 = 1";
    }

    if ($user_id != '')
    {
        $query .= " AND e.admin_volunteer = " . $user_id . " OR e.volunteers LIKE '%" . $user_id . "%'";
    }

    if ($is_exhibition != -1)
    {
        $query .= " ORDER BY e.end_date DESC";
    }

    $data = $CI->common_model->executeQuery($query);

    foreach ($data as $list) 
    {
        $query = "SELECT GROUP_CONCAT(CONCAT(LPAD(g.id, 2, '0'), g.group_name)) as names
                FROM master_groups g
                WHERE g.id IN (" . $list->groups . ")";

        $list->groups_names = $CI->common_model->executeQuery($query, TRUE)->names;

        $query = "SELECT v.name as name
                FROM tbl_volunteers v
                WHERE v.id = " . $list->admin_volunteer;

        $list->admin_volunteer_name = $CI->common_model->executeQuery($query, TRUE)->name;
        $list->volunteers_names = '';

        if ($list->volunteers != '')
        {
            $query = "SELECT GROUP_CONCAT(v.name SEPARATOR '<br/>') as names
                    FROM tbl_volunteers v
                    WHERE v.id IN (" . $list->volunteers . ")";

            $list->volunteers_names = $CI->common_model->executeQuery($query, TRUE)->names;
        }
    }

    return $data;
}

function get_event_details($id)
{
    $CI = &get_instance();

    $query = "SELECT e.*,
                    DATE_FORMAT(e.start_date, '%d/%m/%Y') AS sdate,
                    DATE_FORMAT(e.end_date, '%d/%m/%Y') AS edate,
                    DATE_FORMAT(e.created_date, '%d/%m/%Y') AS cdate,
                    DATE_FORMAT(e.updated_date, '%d/%m/%Y') AS udate
                    FROM tbl_events e
                    WHERE e.id = " . $id;
    
    $data = $CI->common_model->executeQuery($query, true);

    $data->volunteer_array = explode(",", $data->volunteers);

    $data->group_array = explode(",", $data->groups);

    $query = "SELECT GROUP_CONCAT(g.group_name) as names
                    FROM master_groups g
                    WHERE g.id IN (" . $data->groups . ")";

    $data->group_names = $CI->common_model->executeQuery($query, TRUE)->names;

    $query = "SELECT GROUP_CONCAT(CONCAT(LPAD(g.id, 2, '0'), g.group_name)) as names
                    FROM master_groups g
                    WHERE g.id IN (" . $data->groups . ")";

    $data->groups_names = $CI->common_model->executeQuery($query, TRUE)->names;

    $query = "SELECT v.name as name
            FROM tbl_volunteers v
            WHERE v.id = " . $data->admin_volunteer;

    $data->admin_volunteer_name = $CI->common_model->executeQuery($query, TRUE)->name;

    if ($data->volunteers)
    {
        $query = "SELECT GROUP_CONCAT(v.name  SEPARATOR ', ') as names
                        FROM tbl_volunteers v
                        WHERE v.id IN (" . $data->volunteers . ")";

        $data->volunteers_names = $CI->common_model->executeQuery($query, TRUE)->names;
    }

    $query = "SELECT eq.*,
                    DATE_FORMAT(eq.created_date, '%d/%m/%Y') AS cdate
                    FROM tbl_event_questionnaire eq
                    WHERE eq.event_id = " . $data->id;        

    $data->questionnaire = $CI->common_model->executeQuery($query);

    return $data;
}

function get_event_details_by_code($event_code)
{
    $CI = &get_instance();

    $query = "SELECT e.*,
                    DATE_FORMAT(e.start_date, '%d/%m/%Y') AS sdate,
                    DATE_FORMAT(e.end_date, '%d/%m/%Y') AS edate,
                    DATE_FORMAT(e.created_date, '%d/%m/%Y') AS cdate,
                    DATE_FORMAT(e.updated_date, '%d/%m/%Y') AS udate
                    FROM tbl_events e
                    WHERE e.event_code = " . $event_code;
    
    $data = $CI->common_model->executeQuery($query, true);

    if (!empty($data))
    {
        $data->volunteer_array = explode(",", $data->volunteers);

        $data->group_array = explode(",", $data->groups);

        $query = "SELECT GROUP_CONCAT(CONCAT(LPAD(g.id, 2, '0'), g.group_name)) as names
                        FROM master_groups g
                        WHERE g.id IN (" . $data->groups . ")";

        $data->groups_names = $CI->common_model->executeQuery($query, TRUE)->names;

        $query = "SELECT v.name as name
                FROM tbl_volunteers v
                WHERE v.id = " . $data->admin_volunteer;

        $data->admin_volunteer_name = $CI->common_model->executeQuery($query, TRUE)->name;

        if ($data->volunteers)
        {
            $query = "SELECT GROUP_CONCAT(v.name) as names
                            FROM tbl_volunteers v
                            WHERE v.id IN (" . $data->volunteers . ")";

            $data->volunteers_names = $CI->common_model->executeQuery($query, TRUE)->names;
        }

        $query = "SELECT eq.*,
                        DATE_FORMAT(eq.created_date, '%d/%m/%Y') AS cdate
                        FROM tbl_event_questionnaire eq
                        WHERE eq.event_id = " . $data->id;        

        $data->questionnaire = $CI->common_model->executeQuery($query);
    }

    return $data;
}

function get_event_members($event_id, $received = -1, $volunteer_id = '', $date ='')
{
    $CI = &get_instance();

    $query = "SELECT ep.*,
                DATE_FORMAT(ep.created_date, '%d/%m/%Y') AS cdate,
                DATE_FORMAT(ep.created_date, '%Y%m%d') AS created_ordering_date,
                DATE_FORMAT(ep.refunded_date, '%d/%m/%Y') AS rfdate,
                DATE_FORMAT(ep.refunded_date, '%Y%m%d') AS refunded_ordering_date,
                CASE WHEN ep.is_received = 1 THEN
                    CASE WHEN ep.received_by IS NOT NULL THEN
                        DATE_FORMAT(ep.received_date, '%d/%m/%Y')
                    ELSE
                        DATE_FORMAT(ep.updated_date, '%d/%m/%Y')
                    END
                ELSE
                    ''
                END as rdate,
                CASE WHEN ep.is_received = 1 THEN
                    CASE WHEN ep.received_by IS NOT NULL THEN
                        DATE_FORMAT(ep.received_date, '%Y%m%d')
                    ELSE
                        DATE_FORMAT(ep.updated_date, '%Y%m%d')
                    END
                ELSE
                    ''
                END as received_ordering_date,
                CASE WHEN ep.is_received = 1 THEN
                    CASE WHEN ep.received_by IS NOT NULL THEN
                        IFNULL
                        (
                            (SELECT name FROM tbl_volunteers WHERE id = ep.received_by),
                            (SELECT name FROM master_tbl_users WHERE id = ep.received_by)
                        )
                    ELSE
                        (SELECT name FROM master_tbl_users WHERE id = ep.updated_by)
                    END
                ELSE
                    ''
                END as received_by_name,
                CASE WHEN ep.is_refunded = 1 THEN
                    CASE WHEN ep.refunded_by IS NOT NULL THEN
                        IFNULL
                        (  
                            (SELECT name FROM tbl_volunteers WHERE id = ep.refunded_by),
                            (SELECT name FROM master_tbl_users WHERE id = ep.refunded_by)
                        )
                    ELSE
                        (SELECT name FROM master_tbl_users WHERE id = ep.updated_by)
                    END
                ELSE
                    ''
                END as refunded_by_name,
                (SELECT COUNT(id) FROM tbl_event_members WHERE is_cancel = 0 AND is_deleted = 0 AND event_pfc_id = ep.id) as total_members,
                (SELECT COUNT(id) FROM tbl_event_members WHERE is_cancel = 1 AND event_pfc_id = ep.id) as total_cancelled_members,
                (SELECT COUNT(id) FROM tbl_event_members WHERE is_deleted = 1 AND event_pfc_id = ep.id) as total_deleted_members
                FROM tbl_event_pfcs ep
                WHERE ep.event_id = " . $event_id;

    if ($received != -1)
    {
        if ($received == 4)
            $query .= " AND ep.is_refunded = 1";
        else if ($received < 3)   
            $query .= " AND ep.is_received = " . $received;
    }

    if ($volunteer_id != '')
    {
        $query .= " AND ep.received_by IS NOT NULL AND ep.received_by = " . $volunteer_id;
    }

    if ($date != '')
    {
        $query .= " AND ep.received_date IS NOT NULL AND DATE_FORMAT(ep.received_date, '%Y-%m-%d') = '" . $date . "'";
    }

    $query1 = "SELECT table1.* FROM (" . $query . ") table1 WHERE 1 = 1";
    if ($received != -1)
    {
        if ($received == 3)
            $query1 .= " AND table1.total_cancelled_members > 0";
        else if ($received == 5)
            $query1 .= " AND table1.total_deleted_members > 0";
    }

    $data = $CI->common_model->executeQuery($query1);

    foreach ($data as $list) 
    {
        $query = "SELECT GROUP_CONCAT(table1.member_id) as member_ids, 
                        GROUP_CONCAT(table1.member_name SEPARATOR '<br/>') as member_names
                        FROM
                        (
                        SELECT em.event_pfc_id, em.member_id,
                        CASE WHEN em.is_confirm = 1 THEN
                            CONCAT(fd.first_name, ' ', fd.middle_name, ' ', fd.family_surname, ' (C-', LPAD(em.registration_number, 4, 0), ') ', 
                                CASE WHEN em.is_cancel = 1 THEN 
                                    CONCAT('(Cancelled)', ' (', DATE_FORMAT(em.cancelled_date, '%d/%m/%Y'), ')')
                                WHEN em.is_deleted = 1 THEN
                                    '(Deleted)'
                                ELSE
                                    ''
                                END
                                )
                        WHEN em.is_confirm = 0 THEN
                            CONCAT(fd.first_name, ' ', fd.middle_name, ' ', fd.family_surname, ' (W-', LPAD(em.registration_number, 4, 0), ') ', 
                                CASE WHEN em.is_cancel = 1 THEN 
                                    CONCAT('(Cancelled)', ' (', DATE_FORMAT(em.cancelled_date, '%d/%m/%Y'), ')')
                                WHEN em.is_deleted = 1 THEN
                                    '(Deleted)'
                                ELSE
                                    ''
                                END
                                )
                        ELSE
                            CONCAT(fd.first_name, ' ', fd.middle_name, ' ', fd.family_surname, 
                                CASE WHEN em.is_cancel = 1 THEN 
                                    CONCAT(' (Cancelled)', ' (', DATE_FORMAT(em.cancelled_date, '%d/%m/%Y'), ')')
                                WHEN em.is_deleted = 1 THEN
                                    ' (Deleted)'
                                ELSE
                                    ''
                                END
                                )
                        END as member_name
                        FROM tbl_event_members em
                        LEFT JOIN master_family_details fd ON fd.id = em.member_id
                        WHERE em.event_pfc_id = " . $list->id . 
                        ") table1
                        GROUP BY table1.event_pfc_id";

        $member_data = $CI->common_model->executeQuery($query, TRUE);

        $list->member_names = $member_data->member_names;
        // $list->total_members = count(explode(",", $member_data->member_ids));
    }

    return $data;
}

function get_event_pfc_details($event_id, $pfc_no)
{
    $CI = &get_instance();

    $query = "SELECT ep.*
                FROM tbl_event_pfcs ep
                WHERE ep.event_id = " . $event_id . " AND ep.pfc_no = " . $pfc_no;

    return $CI->common_model->executeQuery($query, TRUE);
}

function get_event_pfc_member_ids($event_id, $pfc_no, $is_deleted = 0)
{
    $CI = &get_instance();

    $query = "SELECT GROUP_CONCAT(em.member_id) as member_ids
                FROM tbl_event_members em
                LEFT JOIN tbl_event_pfcs ep ON ep.id = em.event_pfc_id
                WHERE em.is_cancel = 0 AND ep.event_id = " . $event_id . " AND ep.pfc_no = " . $pfc_no;

    if ($is_deleted != -1)
    {
        $query .= " AND em.is_deleted = " . $is_deleted;
    }

    $query .= " GROUP BY em.event_pfc_id";

    return explode(",", $CI->common_model->executeQuery($query, TRUE)->member_ids);
}

function get_confirm_pfc_members($event_id, $pfc_no)
{
    $CI = &get_instance();

    $query = "SELECT em.id, 
                CASE WHEN em.is_confirm = 1 THEN
                    CONCAT('[', ep.pfc_no , '] ', fd.first_name, ' ', fd.middle_name, ' ', fd.family_surname, ' (C-', LPAD(em.registration_number, 4, 0), ')')
                WHEN em.is_confirm = 0 THEN
                    CONCAT('[', ep.pfc_no , '] ', fd.first_name, ' ', fd.middle_name, ' ', fd.family_surname, ' (W-', LPAD(em.registration_number, 4, 0), ')')
                ELSE
                    CONCAT('[', ep.pfc_no , '] ', fd.first_name, ' ', fd.middle_name, ' ', fd.family_surname)
                END as member_name
                FROM tbl_event_members em
                LEFT JOIN tbl_event_pfcs ep ON ep.id = em.event_pfc_id
                LEFT JOIN master_family_details fd ON fd.id = em.member_id
                WHERE em.is_confirm = 1 AND em.is_requested = 0 AND em.is_cancel = 0 AND em.is_deleted = 0 AND ep.event_id = " . $event_id . " AND ep.pfc_no = " . $pfc_no;

    return $CI->common_model->executeQuery($query);
}

function get_confirm_pfc_guests($event_id, $pfc_no)
{
    $CI = &get_instance();

    $query = "SELECT eg.id, 
                CONCAT('[', eg.donor_pfc_no , '] ', eg.guest_name, ' (G-', LPAD(eg.registration_number, 4, 0), ')') as member_name
                FROM tbl_event_guests eg
                WHERE eg.is_requested = 0 AND eg.is_cancel = 0 AND eg.event_id = " . $event_id . " AND eg.donor_pfc_no = " . $pfc_no;

    return $CI->common_model->executeQuery($query);
}

function get_confirm_pfc_numbers($event_id, $pfc_no)
{
    $CI = &get_instance();

    $query1 = "SELECT DISTINCT eg.donor_pfc_no as pfc_no
                FROM tbl_event_guests eg
                WHERE eg.is_requested = 0 AND eg.is_cancel = 0 AND eg.event_id = " . $event_id . " AND eg.donor_pfc_no != " . $pfc_no;

    $query2 = "SELECT DISTINCT ep.pfc_no
                FROM tbl_event_members em
                LEFT JOIN tbl_event_pfcs ep ON ep.id = em.event_pfc_id
                LEFT JOIN master_family_details fd ON fd.id = em.member_id
                WHERE em.is_confirm = 1 AND em.is_requested = 0 AND em.is_cancel = 0 AND em.is_deleted = 0 AND ep.event_id = " . $event_id . " AND ep.pfc_no != " . $pfc_no;

    $query = "SELECT DISTINCT table1.pfc_no FROM 
                (" . $query1 . " UNION " . $query2 . ") table1 ORDER BY table1.pfc_no";

    return $CI->common_model->executeQuery($query);
}

function update_pfc_members($member_ids)
{
    $CI = &get_instance();

    $query = "UPDATE tbl_event_members SET is_requested = 1 WHERE id IN (" . $member_ids . ")";
    $CI->db->query($query);
}

function update_pfc_guests($guest_ids)
{
    $CI = &get_instance();

    $query = "UPDATE tbl_event_guests SET is_requested = 1 WHERE id IN (" . $guest_ids . ")";
    $CI->db->query($query);
}

function get_dharmshala_rooms_capacity($event_id)
{
    $CI = &get_instance();

    $query = "SELECT DISTINCT edr.capacity
                FROM tbl_event_dharmshala_rooms edr
                LEFT JOIN tbl_event_dharmshala ed ON ed.id = edr.dharmshala_id
                WHERE ed.event_id = " . $event_id . " ORDER BY edr.capacity";

    return $CI->common_model->executeQuery($query);
}

function check_role_access($user_id, $slug)
{
    $CI = &get_instance();
    $query = "SELECT rp.id, rp.permission_id, p.name, p.slug
                FROM tbl_role_permissions rp
                JOIN master_tbl_pages p ON rp.permission_id = p.id
                WHERE rp.user_id = " . $user_id . " and p.slug = '" . $slug . "'";
    $data = $CI->common_model->executeQuery($query, true);
    return $data;
}

function get_category_cnt($category_id)
{
    $CI = &get_instance();
    $query = "select IFNULL(count(id),0) as cnt from tbl_requests_members_category where category_id = " . $category_id . " group by category_id";
    $data = $CI->common_model->executeQuery($query, true);
    if (!empty($data))
    {
        return $data->cnt;
    }
    else
    {
        return 0;
    }
}

function convert_text_link($text)
{
    preg_match_all("/[\._a-zA-Z0-9-]+@[\._a-zA-Z0-9-]+/i", $text, $emails);
    preg_match_all("~(?:\+?91|0)(?:\s*\d{3}){2}\s*\d{4}~", $text, $phones);
    preg_match_all('#\bhttps?://[^\s()<>]+(?:\([\w\d]+\)|([^[:punct:]\s]|/))#', $text, $site);
    foreach ($emails[0] as $email => $val)
    {
        $text = str_replace($val, "<a href='mailto:$val'>$val</a>", $text);
    }
    foreach ($phones[0] as $phones => $val)
    {
        $text = str_replace($val, "<a href='tel:$val'>$val</a>", $text);
    }

    foreach ($site[0] as $site => $val)
    {
        $text = str_replace($val, "<a href='$val' target='_blank'>$val</a>", $text);
    }

    return $text;
}

function get_news_send_date($user_id, $group_id)
{
    $ci = & get_instance();
    $ci->load->model('landmark_model');

    $result = $ci->landmark_model->get_user_role($user_id, $group_id);

    $current_day = date('w');
    if (count($result) > 0)
    {
        if ($result->end_time <= '24:00:00' && $current_day == $result->week_day)
        {
            $date = date('Y-m-d');
        }
        else
        {
            $date = date('Y-m-d', strtotime(' +' . $result->week_day . ' days'));
        }
    }
    return $date;
}

function get_age($birthdate)
{
    $from = new DateTime($birthdate);
    $to = new DateTime('today');
    //echo $from->diff($to)->y;
    # procedural
    return date_diff(date_create($birthdate), date_create('today'))->y;
}

function generate_non_pfc_no()
{
    $CI = &get_instance();
    $query = "SELECT MAX(non_pfc_no) as non_pfc_no FROM tbl_nopfc_sahyog_users";
    $data = $CI->common_model->executeQuery($query);
    $count = $data[0]->non_pfc_no;
    if ($count == NULL)
    {
        $code = "10001";
    }
    else
    {
        $code = $count + 1;
    }
    return $code;
}

function get_users_cnt($type)
{
    $CI = &get_instance();
    $query = "SELECT COUNT(id) as cnt FROM tbl_nopfc_users  WHERE device_type  = " . $type;
    $data = $CI->common_model->executeQuery($query, true);
    return $data->cnt;
}

function get_registered_cities()
{
    $CI = &get_instance();
    $query = "SELECT city as name
                        FROM tbl_nopfc_users
                        WHERE city IS NOT NULL
                        GROUP BY city";
    return $CI->common_model->executeQuery($query);
}

function get_registered_natives()
{
    $CI = &get_instance();
    $query = "SELECT native as name
                            FROM tbl_nopfc_users
                            WHERE native IS NOT NULL
                            GROUP BY native";
    return $CI->common_model->executeQuery($query);
}

function get_registered_agegroups()
{
    $CI = &get_instance();
    $query = "SELECT age as name
                            FROM tbl_nopfc_users
                            WHERE age IS NOT NULL
                            GROUP BY age";
    return $CI->common_model->executeQuery($query);
}

function get_cities()
{
    $CI = &get_instance();
    $query = "SELECT id, name FROM master_tbl_cities WHERE is_deleted = 0";
    return $CI->common_model->executeQuery($query);
}

function get_vendors()
{
    $CI = &get_instance();
    $query = "SELECT id, name FROM master_tbl_vendors WHERE is_deleted = 0";
    return $CI->common_model->executeQuery($query);
}

function get_items($is_cash = 0)
{
    $CI = &get_instance();
    $query = "SELECT id, name, unit FROM master_tbl_items WHERE is_deleted = 0";

    if ($is_cash == 1)
    {
        $where = " AND lower(name) = 'cash'";
    }
    $query = $query . $where;
    return $CI->common_model->executeQuery($query);
}

function check_can_post_news($user_id, $group_id, $week_day, $current_time)
{
    $CI = &get_instance();
    $query = "select * from tbl_users_news_schedule where 
                    group_id = " . $group_id . " AND week_day = " . $week_day . " AND '" . $current_time . "' between start_time AND end_time and user_id = " . $user_id;
    return $CI->common_model->executeQuery($query, true);
}

function log_sahyog_request_activity($log_params)
{
    $CI = & get_instance();

    $params = array();
    $params['request_id'] = $log_params['request_id'];
    $params['pfc_no'] = $log_params['pfc_no'];
    $params['member_id'] = $log_params['member_id'];
    $params['category_id'] = $log_params['category_id'];
    $params['status'] = $log_params['status'];
    $params['created'] = $log_params['created'];
    $params['created_by'] = $log_params['created_by'];
    $params['created_date'] = date('Y-m-d H:i:s');

    $table_name = "tbl_sahyog_request_logs";
    $CI->common_model->insert_data($table_name, $params);
}

function get_sahyog_request_all_bank_details($request_id)
{
    $CI = &get_instance();

    $query = "SELECT id, request_id, pfc_no, bank_name, branch_name, ifsc_code, account_name, account_no, 
                cheque_file_name, is_exists,
                DATE_FORMAT(created_date, '%d/%m/%Y') AS cdate
                FROM tbl_sahyog_request_bank_details 
                WHERE request_id = " . $request_id;

    return $CI->common_model->executeQuery($query);
}

function get_sahyog_pfc_all_bank_details($pfc_no)
{
    $CI = &get_instance();

    $query = "SELECT id, request_id, pfc_no, bank_name, branch_name, ifsc_code, account_name, account_no, 
                cheque_file_name, is_exists,
                DATE_FORMAT(created_date, '%d/%m/%Y') AS cdate
                FROM tbl_sahyog_request_bank_details 
                WHERE pfc_no = " . $pfc_no;

    return $CI->common_model->executeQuery($query);
}

function update_sahyog_bank_details_pfc($pfc_no, $updated_by, $updated = 0)
{
    $CI = &get_instance();

    $sahyog_bank_details = get_sahyog_pfc_all_bank_details($pfc_no);
    foreach ($sahyog_bank_details as $bank_details)
    {
        if ($bank_details->is_exists == 1)
        {
            $params = array();
            $params['is_exists'] = 0;
            $params['updated'] = $updated;
            $params['updated_by'] = $updated_by;
            $params['updated_date'] = date('Y-m-d H:i:s');

            $where = array("id" => $bank_details->id);

            $table_name = "tbl_sahyog_request_bank_details";
            $CI->common_model->update_records($table_name, $params, $where);
        }
    }
}

function update_sahyog_bank_details($request_id, $updated_by, $updated = 0)
{
    $CI = &get_instance();

    $sahyog_bank_details = get_sahyog_request_all_bank_details($request_id);
    foreach ($sahyog_bank_details as $bank_details)
    {
        if ($bank_details->is_exists == 1)
        {
            $params = array();
            $params['is_exists'] = 0;
            $params['updated'] = $updated;
            $params['updated_by'] = $updated_by;
            $params['updated_date'] = date('Y-m-d H:i:s');

            $where = array("id" => $bank_details->id);

            $table_name = "tbl_sahyog_request_bank_details";
            $CI->common_model->update_records($table_name, $params, $where);
        }
    }
}

function update_sahyog_expired_requests($renew_date)
{
    $CI = &get_instance();

    $status_not_renewed = 4;

    $query = "SELECT r.id, r.pfc_no FROM tbl_sahyog_requests r
                WHERE r.renewal_date = '" . $renew_date . "'";

    $requests = $CI->common_model->executeQuery($query);

    foreach ($requests as $request)
    {
        $request_id = $request->id;

        // update_sahyog_members($request_id, $status_not_renewed, NULL, NULL);

        $params = array();
        $params['status'] = $status_not_renewed;
        $params['closed_date'] = date('Y-m-d H:i:s');

        $where = array("id" => $request_id);

        $table_name = "tbl_sahyog_requests";
        $CI->common_model->update_records($table_name, $params, $where);
    }
}

function update_sahyog_members($request_id, $status, $closed, $closed_by)
{
    $CI = &get_instance();

    $query = "SELECT * FROM tbl_sahyog_request_members WHERE status = 1 AND request_id = " . $request_id;
    $request_members = $CI->common_model->executeQuery($query);

    foreach ($request_members as $request_member) 
    {
        $params = array();
        $params['status'] = $status;
        $params['closed'] = $closed;
        $params['closed_by'] = $closed_by;
        $params['closed_date'] = date('Y-m-d');

        $where = array("id" => $request_member->id);

        $table_name = "tbl_sahyog_request_members";
        $CI->common_model->update_records($table_name, $params, $where);
    }
}

function close_sahyog_request_members($member_id, $status, $closed, $closed_by)
{
    $CI = &get_instance();

    $params = array();
    $params['status'] = $status;
    $params['closed'] = $closed;
    $params['closed_by'] = $closed_by;
    $params['closed_date'] = date('Y-m-d');

    $where = array("member_id" => $member_id);

    $table_name = "tbl_sahyog_request_members";
    $CI->common_model->update_records($table_name, $params, $where);
}

function check_all_sahyog_members_closed($request_id)
{
    $CI = &get_instance();

    $query = "SELECT count(id) as total FROM tbl_sahyog_request_members WHERE request_id = " . $request_id;
    $total = $CI->common_model->executeQuery($query, true)->total;

    $query = "SELECT count(id) as closed FROM tbl_sahyog_request_members WHERE status != -1 AND status != 0 AND status != 1 AND request_id = " . $request_id;
    $closed = $CI->common_model->executeQuery($query, true)->closed;

    return ($total == $closed);
}

function get_type_id($type_name)
{
    $CI = &get_instance();
    $query = "SELECT id FROM master_tbl_content_type WHERE LOWER(name) = LOWER('$type_name')";
    $data = $CI->common_model->executeQuery($query, true);
    return $data->id;
}

function get_month_name($inp)
{
    return date("F", strtotime(date("d-$inp-y")));
}

function log_requests_activity($data)
{
    // check if there is any change in request update - else no change
    $CI = & get_instance();
    if ($data['request_status'] == NULL)
    {
        $data['request_status'] = 0;
    }
    $query = "SELECT id FROM tbl_requests_members_category WHERE pfc_no = " . $data['pfc_no'] . " AND member_id = " . $data['member_id'] . " AND category_id = " . $data['category_id'] . " AND status = " . $data['request_status'];
    $result = $CI->common_model->executeQuery($query, true);

    if (isset($result))
    {
        $params = array();
        $params['request_id'] = $data['request_id'];
        $params['pfc_no'] = $data['pfc_no'];
        $params['member_id'] = $data['member_id'];
        $params['category_id'] = $data['category_id'];
        $params['request_status'] = $data['request_status'];
        $params['activity'] = $data['activity'];
        $params['created_date'] = $data['created_date'];
        $params['created_by'] = $data['created_by'];
        $params['updated_date'] = date('Y-m-d H:i:s');
        $params['updated_by'] = $_SESSION['logged_in']['USER_ID'];

        $CI->db->insert('tbl_requests_activity_log', $params);
    }
}

function get_recruiter_registered_cities()
{
    $CI = &get_instance();
    $query = "SELECT city as name
                        FROM tbl_registered_recruiters
                        WHERE city IS NOT NULL
                        GROUP BY city";
    return $CI->common_model->executeQuery($query);
}

function get_recruiter_registered_natives()
{
    $CI = &get_instance();
    $query = "SELECT native as name
                            FROM tbl_registered_recruiters
                            WHERE native IS NOT NULL
                            GROUP BY native";
    return $CI->common_model->executeQuery($query);
}

function get_recruiter_registered_agegroups()
{
    $CI = &get_instance();
    $query = "SELECT age as name
                            FROM tbl_registered_recruiters
                            WHERE age IS NOT NULL
                            GROUP BY age";
    return $CI->common_model->executeQuery($query);
}

function get_recruiters()
{
    $CI = &get_instance();
    $query = "SELECT id,  company_name as name
                            FROM tbl_recruiter
                            WHERE company_name IS NOT NULL
                            GROUP BY company_name";
    return $CI->common_model->executeQuery($query);
}

function get_user_address($pfc_no)
{
    $CI = &get_instance();
    if ($pfc_no < 10000)
    {
        $query = "SELECT concat(pd.address1,' ', pd.address2,' ', pd.address3, ' ', pd.city) as address FROM master_pfc_details pd WHERE pd.pfc_no = " . $pfc_no;
    }
    else
    {
        $query = " SELECT concat(address, ' ', city) as address FROM tbl_nopfc_sahyog_users where non_pfc_no = " . $pfc_no;
    }
    $data = $CI->common_model->executeQuery($query, true);
    return $data->address;
}


function upload_medical_image($files, $path, $total_files, $request_id, $file_type, $bill_file_id = NULL, $medical_amt = NULL)
{
    if (!file_exists($path))
    {
        mkdir($path, 0777, true);
    }
    $CI = &get_instance();
    if (count($files['name']) > 0)
    {
        for ($cnt = 0; $cnt < $total_files; $cnt++)
        {
            $_FILES['file']['name'] = $files['name'][$cnt];
            $_FILES['file']['type'] = $files['type'][$cnt];
            $_FILES['file']['tmp_name'] = $files['tmp_name'][$cnt];
            $_FILES['file']['error'] = $files['error'][$cnt];
            $_FILES['file']['size'] = $files['size'][$cnt];

            //  File upload configuration
            $config['upload_path'] = $path;
            $config['allowed_types'] = '*';
            $config['max_size'] = 1024 * 50;
            $config['encrypt_name'] = TRUE;
            $config['overwrite'] = FALSE;

            // Load and initialize upload library
            $CI->load->library('upload', $config);
            $CI->upload->initialize($config);

            if ($CI->upload->do_upload('file'))
            {
                $file_data = $CI->upload->data();

                $params = array();
                $params['request_id'] = $request_id;
                $params['file_type'] = $file_type;
                $params['file_name'] = $file_data['file_name'];

                if (!empty($medical_amt))
                {
                    $params['medical_amt'] = $medical_amt[$cnt];
                }
                else
                {
                    $params['medical_amt'] = 0;
                }

                $file_id = 0;
                if (!empty($bill_file_id))
                {
                    $file_id = $bill_file_id[$cnt];
                }

                if ($file_id == 0)
                {
                    $params['created_date'] = date('Y-m-d H:i:s');
                    $id = $CI->common_model->insert_data('tbl_medical_files', $params);
                }
                else
                {
                    $params['updated_date'] = date('Y-m-d H:i:s');
                    $where = array('id' => $file_id);            

                    $id = $this->common_model->update_records('tbl_medical_files', $params, $where);
                }

                $success = array('success' => 'File uploaded successfully');
            }
            else
            {
                $error = array('error' => $CI->upload->display_errors());
                return $error;
            }
        }
    }
}

function upload_medical_file($files, $path, $request_id, $file_type, $medical_amt = 0)
{
    if (!file_exists($path))
    {
        mkdir($path, 0777, true);
    }
    
    $CI = &get_instance();

    $_FILES['file']['name'] = $files['name'];
    $_FILES['file']['type'] = $files['type'];
    $_FILES['file']['tmp_name'] = $files['tmp_name'];
    $_FILES['file']['error'] = $files['error'];
    $_FILES['file']['size'] = $files['size'];

    //  File upload configuration
    $config['upload_path'] = $path;
    $config['allowed_types'] = '*';
    $config['max_size'] = 1024 * 50;
    $config['encrypt_name'] = TRUE;
    $config['overwrite'] = FALSE;

    // Load and initialize upload library
    $CI->load->library('upload', $config);
    $CI->upload->initialize($config);

    if ($CI->upload->do_upload('file'))
    {
        $file_data = $CI->upload->data();

        $params = array();
        $params['request_id'] = $request_id;
        $params['file_type'] = $file_type;
        $params['file_name'] = $file_data['file_name'];
        $params['medical_amt'] = $medical_amt;

        $params['created_date'] = date('Y-m-d H:i:s');
        $id = $CI->common_model->insert_data('tbl_medical_files', $params);

        $success = array('success' => 'File uploaded successfully');
    }
    else
    {
        $error = array('error' => $CI->upload->display_errors());
        return $error;
    }
}

//* helpers for frontend UNITY */

function get_admin_users($slug)
{
    $CI = &get_instance();

    $query = "SELECT rp.user_id, u.name, u.phone_no
                FROM tbl_role_permissions rp
                LEFT JOIN master_tbl_pages p ON rp.permission_id = p.id
                LEFT JOIN master_tbl_users u ON rp.user_id = u.id
                WHERE p.slug = '" . $slug . "'";

    return $CI->common_model->executeQuery($query);
}

function get_sms_template_from_name($name)
{
    $CI = &get_instance();
    $query = "select mt.id, mt.sender_id, 
                    ms.sender_id as sms_sender_id, ms.sms_api, ms.auth_key, ms.route, ms.country, ms.pe_id, 
                    mt.template_id, mt.template_name, mt.template, u.name as created_by_name, 
                    DATE_FORMAT(mt.created_date, '%d/%m/%Y') AS cdate, 
                    DATE_FORMAT(mt.updated_date, '%d/%m/%Y') AS udate 
                    FROM master_tbl_sms_templates mt
                    LEFT JOIN master_tbl_sms_sender ms ON mt.sender_id = ms.id
                    LEFT JOIN master_tbl_users u ON mt.created_by = u.id
                    WHERE mt.template_name = '" . $name . "'";

    return $CI->common_model->executeQuery($query, true);
}

function get_sms_template_variables($template_id)
{
    $CI = &get_instance();
    $query = "select id, variable, code, length 
                FROM tbl_sms_template_variables
                WHERE template_id = " . $template_id;

    return $CI->common_model->executeQuery($query);
}

function get_template_variables($template_id)
{
    $CI = &get_instance();
    $query = "select id, variable, code, length 
                FROM tbl_template_variables
                WHERE template_id = " . $template_id;

    return $CI->common_model->executeQuery($query);
}

function get_otp($mobile_no, $current_date = '')
{
    $CI = &get_instance();
    $query = "SELECT id, mobile_no, email, otp
                FROM tbl_tmp_otp
                WHERE mobile_no = '" . $mobile_no . "'";

    if ($current_date != '')
    {
        $query .= " AND created_date >= DATE_SUB('" . $current_date . "', INTERVAL 5 MINUTE)";
    }

    return $CI->common_model->executeQuery($query, TRUE);
}

function send_sms_otp($mobile_no, $otp)
{
    $sms_template = get_sms_template_from_name(SMS_OTP);
    if ($sms_template != '')
    {
        $template = $sms_template->template;
        $message = str_replace("{#var#}", $otp, $template);

        $address = str_replace('+', '', $mobile_no);

        $result = send_sms_xml($sms_template, $address, $message);

        $address = (strlen($address) == 10) ? "91" . $address : $address;
        $result = send_wapp_message($address, $message, '');
    }

    return $result;
}

function send_sms_modification($template_name, $pfc_no, $reason = '')
{
    $sms_template = get_sms_template_from_name($template_name);
    if ($sms_template != '')
    {
        $mobile_numbers = get_sms_mobile_numbers($pfc_no);
        $arr_mobile_numbers = array();

        foreach ($mobile_numbers as $mobile_number) 
        {
            array_push($arr_mobile_numbers, str_replace('+', '', $mobile_number->mobile_no));
        }

        if (count($arr_mobile_numbers) > 0)
        {
            $address = implode(",", $arr_mobile_numbers);

            $variables = get_sms_template_variables($sms_template->id);
            $variables = convert_variables($variables, $pfc_no);

            $message = $sms_template->template;
            $message = convert_message($sms_template->template, $variables);

            if (!empty($reason))
                $message = str_replace("[[Text1]]", $reason, $message);

            $result = send_sms_xml($sms_template, $address, $message);
        }
    }

    return $result;
}

function send_sms_new_request($slug, $pfc_no, $text1, $text2, $text3, $text4)
{
    $sms_template = get_sms_template_from_name(SMS_NEW_REQUEST);
    if ($sms_template != '')
    {
        $arr_mobile_numbers = array();

        $admin_users = get_admin_users($slug);
        foreach ($admin_users as $user) 
        {
            array_push($arr_mobile_numbers, str_replace('+', '', $user->phone_no));
        }

        if (count($arr_mobile_numbers) > 0)
        {
            $address = implode(",", $arr_mobile_numbers);

            $message = $sms_template->template;

            $message = str_replace("[[PFC]]", $pfc_no, $message);
            $message = str_replace("[[Text1]]", $text1, $message);
            $message = str_replace("[[Text2]]", $text2, $message);
            $message = str_replace("[[Text3]]", $text3, $message);
            $message = str_replace("[[Text4]]", $text4, $message);

            $result = send_sms_xml($sms_template, $address, $message);
        }
    }

    return $result;
}

function send_sms_event_registration($arr_mobile_numbers, $text1, $text2, $text3, $text4, $text5)
{
    $sms_template = get_sms_template_from_name(SMS_EVENT_REGISTRATION);
    if ($sms_template != '')
    {
        if (count($arr_mobile_numbers) == 1)
        {
            $address = str_replace('+', '', $arr_mobile_numbers[0]);

            $message = $sms_template->template;

            $message = str_replace("[[Text1]]", $text1, $message);
            $message = str_replace("[[Text2]]", $text2, $message);
            $message = str_replace("[[Text3]]", $text3, $message);
            $message = str_replace("[[Text4]]", $text4, $message);
            $message = str_replace("[[Text5]]", $text5, $message);

            // $result = send_sms_xml($sms_template, $address, $message);

            $address = (strlen($address) == 10) ? "91" . $address : $address;
            $result = send_wapp_message($address, $message, '');
        }
    }

    return $result;
}

function send_sms_event_payment_received($arr_mobile_numbers, $text1, $text2, $text3, $text4, $text5)
{
    $sms_template = get_sms_template_from_name(SMS_EVENT_PAYMENT_RECEIVED);
    if ($sms_template != '')
    {
        if (count($arr_mobile_numbers) == 1)
        {
            $address = str_replace('+', '', $arr_mobile_numbers[0]);

            $message = $sms_template->template;

            $message = str_replace("[[Text1]]", $text1, $message);
            $message = str_replace("[[Text2]]", $text2, $message);
            $message = str_replace("[[Text3]]", $text3, $message);
            $message = str_replace("[[Text4]]", $text4, $message);
            $message = str_replace("[[Text5]]", $text5, $message);

            // $result = send_sms_xml($sms_template, $address, $message);

            $address = (strlen($address) == 10) ? "91" . $address : $address;
            $result = send_wapp_message($address, $message, '');
        }
    }

    return $result;
}

function send_sms($sms_template, $arr_mobile_numbers, $message)
{
    if (count($arr_mobile_numbers) > 0)
    {
        $address = '';
        foreach ($arr_mobile_numbers as $mobile_number) 
        {
            if ($address != '')
                $address .= ',';

            $address .= str_replace('+', '', $mobile_number);
        }

        $result = send_sms_xml($sms_template, $address, $message);
    }

    return $result;
}

function send_sms_xml($sms_template, $address, $message)
{
    $url = $sms_template->sms_api;

    $xmlData = 
'<?xml version="1.0" encoding="UTF-8"?>
<!DOCTYPE MESSAGE SYSTEM "http://127.0.0.1/message.dtd" >
<sms>
    <account>
        <username>landmark1</username>
        <apikey>' . $sms_template->auth_key . '</apikey>
    </account>
    <parameters>
        <apirequest>Text</apirequest>
        <route>' . $sms_template->route . '</route>
        <sender>' . $sms_template->sms_sender_id . '</sender>
        <templateid>' . $sms_template->template_id . '</templateid>
        <response>JSON</response>
    </parameters>
    <messages>
        <mobile>' . $address . '</mobile>
        <message>' . $message . '</message>
    </messages>
</sms>';

    $ch = curl_init();

    curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: text/xml"));
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $xmlData);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    
    $result = curl_exec($ch);

    curl_close($ch);

    return json_decode($result)->status;
}

function send_sms_xml_old($sms_template, $address, $message)
{
    $url = $sms_template->sms_api;

    $xmlData = "<MESSAGE>
                    <AUTHKEY>" . $sms_template->auth_key . "</AUTHKEY>
                    <SENDER>" . $sms_template->sms_sender_id . "</SENDER>
                    <ROUTE>" . $sms_template->route . "</ROUTE>
                    <COUNTRY>" . $sms_template->country . "</COUNTRY>
                    <PE_ID>" . $sms_template->pe_id . "</PE_ID>
                    <DLT_TE_ID>" . $sms_template->template_id . "</DLT_TE_ID>
                    <SMS TEXT='" . urlencode($message) . "'>
                        " . $address . "
                    </SMS>
                </MESSAGE>
                ";

    $ch = curl_init();

    curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: text/xml"));
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $xmlData);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_URL, $url);
    
    $result = curl_exec($ch);

    curl_close($ch);

    return $result;
}

function send_sms_old($sms_template, $mobile_numbers, $message)
{
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

    $url = $sms_template->sms_api . "&mobiles=" . $mobile_numbers . "&message=" . urlencode($message) . "&sender=" . $sms_template->sms_sender_id . "&route=" . $sms_template->route . "&country=" . $sms_template->country . "&PE_ID=" . $sms_template->pe_id . "&DLT_TE_ID=" . $sms_template->template_id;

    curl_setopt($ch, CURLOPT_URL, $url);
    $result = curl_exec($ch);

    curl_close($ch);

    return $result;
}

function get_wapp_url($mobile_numbers, $message, $token = '', $image_url = '', $pdf_file = '')
{
    if (!$token)
        $token = 'bVRKckRvUjFRbytNTDdSUmNMWXBhUT09';

    $message = urldecode($message);
    $url = "https://int.chatway.in/api/send-file";
    if ($image_url == '' && $pdf_file == '')
        $url = "https://int.chatway.in/api/send-msg";

    $file_xml = '';

    if ($image_url != '')
    {
        $file_xml = 
'<file_url>' . $image_url . '</file_url>
<file_name>sample.png</file_name>';
    }

    if ($pdf_file != '')
    {
        $file_xml = 
'<file_url>' . $pdf_file . '</file_url>
<file_name>sample.pdf</file_name>';
    }

    $xmlData = 
'<request>
<username>Landmarklive</username>
<number>' . $mobile_numbers . '</number>
<message>
<![CDATA[' . $message . ']]>
</message>
<token>' . $token . '</token>
' . $file_xml . '
</request>';

    return $url . '\n\n' . $xmlData;
}

function send_wapp_message($mobile_numbers, $message, $token = '', $image_url = '', $pdf_file = '')
{
    if (!$token)
        $token = 'bVRKckRvUjFRbytNTDdSUmNMWXBhUT09';

    $message = urldecode($message);
    $url = "https://int.chatway.in/api/send-file";
    if ($image_url == '' && $pdf_file == '')
        $url = "https://int.chatway.in/api/send-msg";

    $file_xml = '';

    if ($image_url != '')
    {
        $file_xml = 
'<file_url>' . $image_url . '</file_url>
<file_name>sample.png</file_name>';
    }

    if ($pdf_file != '')
    {
        $file_xml = 
'<file_url>' . $pdf_file . '</file_url>
<file_name>sample.pdf</file_name>';
    }

    $xmlData = 
'<request>
<username>Landmarklive</username>
<number>' . $mobile_numbers . '</number>
<message>
<![CDATA[' . $message . ']]>
</message>
<token>' . $token . '</token>
' . $file_xml . '
</request>';

    $ch = curl_init();

    curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: text/xml"));
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $xmlData);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    
    $result = curl_exec($ch);

    curl_close($ch);

    return $result;
}

function get_wapp_url_old($mobile_numbers, $message, $image_url, $pdf_file = '')
{
    $url = 'http://148.251.129.118/whatsapp/api/send?apikey=b34d840b5caf4c23aeb65867e757a2af';
    $url .= '&mobile=' . $mobile_numbers . '&msg=' . urlencode($message);

    if ($image_url != '')
        $url .= "&img1=" . $image_url;

    if ($pdf_file != '')
        $url .= "&pdf=" . $pdf_file;

    return $url;
}

function send_wapp_message_old($mobile_numbers, $message, $image_url, $pdf_file = '')
{
    $url = 'http://148.251.129.118/whatsapp/api/send?apikey=b34d840b5caf4c23aeb65867e757a2af';
    $url .= '&mobile=' . $mobile_numbers . '&msg=' . urlencode($message);

    if ($image_url != '')
        $url .= "&img1=" . $image_url;

    if ($pdf_file != '')
        $url .= "&pdf=" . $pdf_file;

    $ch = curl_init();

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_URL, $url);
    
    $result = curl_exec($ch);

    curl_close($ch);

    return $result;
}

function get_new_pfc_no($vatani)
{
    $CI = &get_instance();
    $query = "SELECT MAX(pfc_no) + 1 as pfc_no FROM master_pfc_details_tmp WHERE (request_id IS NULL OR request_id IN (SELECT id FROM tbl_pfc_requests_ms WHERE destination_pfc IS NULL)) AND vatani like '" . $vatani . "'";
    //$query = "SELECT MAX(pfc_no) + 1 as pfc_no FROM master_pfc_details_tmp ORDER BY id";
    $data = $CI->common_model->executeQuery($query, true);
    
    $pfc_no = $data->pfc_no;

    if ($pfc_no == '')
    {
        $query = "SELECT MAX(pfc_no) + 1 as pfc_no FROM master_pfc_details WHERE vatani like '" . $vatani . "'";
        //$query = "SELECT MAX(pfc_no) + 1 as pfc_no FROM master_pfc_details ORDER BY id";
        $data = $CI->common_model->executeQuery($query, true);
        $pfc_no = $data->pfc_no;        
    }

    return $pfc_no;
}

function get_all_pfc()
{
    $CI = &get_instance();
    $query = " SELECT pfc_no as id, CONCAT(pfc_no, ' - ', first_name, ' ', middle_name, ' ', family_surname) as name FROM master_pfc_details WHERE is_exists = 1 AND pfc_no IS NOT NULL GROUP BY pfc_no";
    $data = $CI->common_model->executeQuery($query);
    return $data;
}

function get_pfc_family_members($pfc_no)
{
    $CI = &get_instance();
    $query = " SELECT id, CONCAT(first_name, ' ', middle_name, ' ', family_surname) as name FROM master_family_details WHERE is_exists = 1 AND pfc_no = " . $pfc_no;
    $data = $CI->common_model->executeQuery($query);
    return $data;
}

function get_member_orders($pfc_no)
{
    $CI = &get_instance();
    $query = " SELECT id, display_order, first_name as name FROM master_family_details WHERE first_name IS NOT NULL AND pfc_no = " . $pfc_no . " ORDER BY display_order ASC ";
    $data = $CI->common_model->executeQuery($query);
    return $data;
}

function get_new_member_orders($pfc_no)
{
    $CI = &get_instance();
    $query = " SELECT id, display_order, first_name as name FROM master_family_details_tmp WHERE first_name IS NOT NULL AND pfc_no = " . $pfc_no . " ORDER BY display_order ASC ";
    $data = $CI->common_model->executeQuery($query);
    return $data;
}

function get_orders($src_pfc_no, $dest_pfc_no)
{
    $cnt = 0;
    $display_order = 1;
    $member_orders = array();

    $dest_family_members = get_member_orders($dest_pfc_no);
    foreach ($dest_family_members as $family_member)
    {
        $member_orders[$cnt]->id = $family_member->id;
        $member_orders[$cnt]->name = $family_member->name;
        $member_orders[$cnt]->display_order = $display_order;

        $display_order++;
        $cnt++;
    }

    $src_family_members = get_member_orders($src_pfc_no);
    foreach ($src_family_members as $family_member)
    {
        $member_orders[$cnt]->id = $family_member->id;
        $member_orders[$cnt]->name = $family_member->name;
        $member_orders[$cnt]->display_order = $display_order;

        $display_order++;
        $cnt++;
    }

    return $member_orders;
}

function display_orders($member_orders)
{
    foreach ($member_orders as $member_order)
    {
        echo "<br/>" . $member_order->name . " " . $member_order->display_order;
    }
}

function update_orders($ids, $names, $display_orders, $id, $name, $display_order)
{
    $src_position = -1;

    $src_display_order = 0;
    $dest_display_order = $display_order;

    $new_display_orders = array();

    for ($i=0; $i < count($ids); $i++)
    {
        if ($ids[$i] == $id)
        {
            $src_position = $i;
            $src_display_order = $display_orders[$i];
        }

        $new_display_orders[$i] = $display_orders[$i];
    }

    if ($src_position != -1)
    {
        if ($src_display_order < $dest_display_order)
        {
            for ($i=0; $i < count($ids); $i++)
            {
                if ($display_orders[$i] > $src_display_order && $display_orders[$i] <= $dest_display_order)
                {
                    $new_display_orders[$i] = $new_display_orders[$i] - 1;   
                }
            }

            $new_display_orders[$src_position] = $dest_display_order;
        }

        if ($src_display_order > $dest_display_order)
        {
            for ($i=0; $i < count($ids); $i++)
            {
                if ($display_orders[$i] < $src_display_order && $display_orders[$i] > $dest_display_order)
                {
                    $new_display_orders[$i] = $new_display_orders[$i] + 1;   
                }
            }

            $new_display_orders[$src_position] = $dest_display_order + 1;
        }
    }

    $member_orders = array();

    for ($i=0; $i < count($ids); $i++) 
    { 
        $member_orders[$i]->id = $ids[$i];
        $member_orders[$i]->name = $names[$i];
        $member_orders[$i]->display_order = $new_display_orders[$i];
    }

    return $member_orders;
}

/*function update_member_orders($member_orders, $id, $display_order)
{
    $member_display_order = 0;
    $new_member_orders = array();

    $cnt = 0;
    foreach ($member_orders as $member_order)
    {
        if ($member_order->id == $id)
        {
            $member_display_order = $member_order->display_order;
        }

        $new_member_orders[$cnt]->id = $member_order->id;
        $new_member_orders[$cnt]->name = $member_order->name;
        $new_member_orders[$cnt]->display_order = $member_order->display_order;

        $cnt++;
    }

    //echo "<br/> Member Order " . $member_display_order . " " . $display_order;
    $order = $display_order + 1;

    $cnt = 0;
    foreach ($member_orders as $member_order)
    {
        //echo "<br/> Name " . $member_order->name . " " . $member_order->display_order;
        if ($member_order->display_order > $member_display_order)
        {
            $new_member_orders[$cnt]->display_order = $order;
            $order++;
        }

        $cnt++;
    }

    $cnt = 0;
    foreach ($member_orders as $member_order)
    {
        //echo "<br/> Name " . $member_order->name . " " . $member_order->display_order;
        if ($member_order->display_order >= $display_order && $member_order->display_order < $member_display_order)
        {
            $new_member_orders[$cnt]->display_order = $order;
            $order++;
        }

        $cnt++;
    }

    $cnt = 0;
    foreach ($member_orders as $member_order)
    {
        if ($member_order->display_order == $member_display_order)
            $new_member_orders[$cnt]->display_order = $display_order;

        $cnt++;
    }

    return $new_member_orders;
}*/

function get_close_date()
{
    $CI = &get_instance();
    $query = "SELECT id, DATE_FORMAT(close_date, '%d/%m/%Y') as close_date, remarks FROM tbl_darshika_close_date WHERE close_date >= CURDATE() order by id desc LIMIT 1";
    $data = $CI->common_model->executeQuery($query, true);
    return $data;
}

function get_all_pfc_nos()
{
    $CI = &get_instance();
    $query = " SELECT pfc_no as id, pfc_no as name FROM master_pfc_details WHERE is_exists = 1 AND pfc_no IS NOT NULL GROUP BY pfc_no";
    $data = $CI->common_model->executeQuery($query);
    return $data;
}

function get_all_first_names()
{
    $CI = &get_instance();
    $query = " SELECT first_name as id, first_name as name FROM master_pfc_details  WHERE is_exists = 1 AND first_name IS NOT NULL group by first_name";
    $data = $CI->common_model->executeQuery($query);
    return $data;
}

function get_all_middle_names()
{
    $CI = &get_instance();
    $query = " SELECT middle_name as id, middle_name as name FROM master_pfc_details  WHERE is_exists = 1 AND middle_name IS NOT NULL group by middle_name";
    $data = $CI->common_model->executeQuery($query);
    return $data;
}

function get_all_family_first_names()
{
    $CI = &get_instance();
    $query = " SELECT first_name as id, first_name as name FROM master_family_details WHERE is_exists = 1 AND first_name IS NOT NULL group by first_name";
    $data = $CI->common_model->executeQuery($query);
    return $data;
}

function get_all_family_middle_names()
{
    $CI = &get_instance();
    $query = " SELECT middle_name as id, middle_name as name FROM master_family_details WHERE is_exists = 1 AND middle_name IS NOT NULL group by middle_name";
    $data = $CI->common_model->executeQuery($query);
    return $data;
}

function get_all_family_surnames()
{
    $CI = &get_instance();
    $query = " SELECT name as id, name as name FROM master_family_surnames";
    $data = $CI->common_model->executeQuery($query);
    return $data;
}

function get_all_vatani()
{
    $CI = &get_instance();
    $query = " SELECT vatani as id, vatani as name FROM master_pfc_details WHERE is_exists = 1 AND vatani IS NOT NULL  GROUP BY vatani";
    $data = $CI->common_model->executeQuery($query);
    return $data;
}

function get_all_sampraday()
{
    $CI = &get_instance();
    $query = " SELECT sampraday as id, sampraday as name FROM master_pfc_details WHERE is_exists = 1 AND sampraday IS NOT NULL  GROUP BY sampraday";
    $data = $CI->common_model->executeQuery($query);
    return $data;
}

function get_all_gachchh()
{
    $CI = &get_instance();
    $query = " SELECT gachchh as id, gachchh as name FROM master_pfc_details WHERE is_exists = 1 AND gachchh IS NOT NULL  GROUP BY gachchh";
    $data = $CI->common_model->executeQuery($query);
    return $data;
}

function get_all_countries()
{
    $CI = &get_instance();
    $query = " SELECT country as id, country as name FROM master_pfc_details WHERE is_exists = 1 AND country IS NOT NULL  GROUP BY country";
    $data = $CI->common_model->executeQuery($query);
    return $data;
}

function get_all_cities()
{
    $CI = &get_instance();
    $query = " SELECT city as id, city as name FROM master_pfc_details WHERE is_exists = 1 AND city IS NOT NULL  GROUP BY city";
    $data = $CI->common_model->executeQuery($query);
    return $data;
}

function get_country_cities($country)
{
    $CI = &get_instance();
    $query = " SELECT city as id, city as name FROM master_pfc_details WHERE is_exists = 1 AND city IS NOT NULL AND country = '" . $country . "' GROUP BY city";
    $data = $CI->common_model->executeQuery($query);
    return $data;
}

function get_all_sub_cities()
{
    $CI = &get_instance();
    $query = " SELECT sub_city as id, sub_city as name FROM master_pfc_details WHERE is_exists = 1 AND sub_city IS NOT NULL  GROUP BY sub_city";
    $data = $CI->common_model->executeQuery($query);
    return $data;
}

function get_city_sub_cities($city)
{
    $CI = &get_instance();
    $query = " SELECT sub_city as id, sub_city as name FROM master_pfc_details WHERE is_exists = 1 AND sub_city IS NOT NULL AND city = '" . $city . "' GROUP BY sub_city";
    $data = $CI->common_model->executeQuery($query);
    return $data;
}

function get_all_relations()
{
    $CI = &get_instance();
    $query = " SELECT id, name FROM master_relations";
    $data = $CI->common_model->executeQuery($query);
    return $data;
}

function get_heights()
{
    $heights = [
          ["4.06", "4.6ft(137.6 cm)"],
          ["4.07", "4.7ft(139.70 cm)"],
          ["4.08", "4.8ft(142.24 cm)"],
          ["4.09", "4.9ft(144.78 cm)"],
          ["4.10", "4.10ft(147.32 cm)"],
          ["4.11", "4.11ft(149.86 cm)"],
          ["5.0", "5.0ft(152.40 cm)"],
          ["5.01", "5.1ft(154.94 cm)"],
          ["5.02", "5.2ft(157.48 cm)"],
          ["5.03", "5.3ft(160.02 cm)"],
          ["5.04", "5.4ft(162.56 cm)"],
          ["5.05", "5.5ft(165.10 cm)"],
          ["5.06", "5.6ft(167.64 cm)"],
          ["5.07", "5.7ft(170.18 cm)"],
          ["5.08", "5.8ft(172.72 cm)"],
          ["5.09", "5.9ft(175.26 cm)"],
          ["5.10", "5.10ft(177.80 cm)"],
          ["5.11", "5.11ft(180.34 cm)"],
          ["6.0", "6.0ft(182.88 cm)"],
          ["6.01", "6.1ft(185.42 cm)"],
          ["6.02", "6.2ft(187.96 cm)"],
          ["6.03", "6.3ft(190.50 cm)"],
          ["6.04", "6.4ft(193.04 cm)"],
          ["6.05", "6.5ft(195.58 cm)"],
          ["6.06", "6.6ft(198.12 cm)"]];

    return $heights;
}

function get_public_tasks_count()
{
    $CI = &get_instance();

    $query = "SELECT DISTINCT pfc_no FROM tbl_pfc_requests WHERE created_by IS NULL AND status = 0 AND is_confirm = 1
              UNION
              SELECT DISTINCT pfc_no FROM master_pfc_landline_no_tmp WHERE created_by IS NULL AND pfc_exists = 1 AND status = 0 AND is_confirm = 1
              UNION
              SELECT DISTINCT pfc_no FROM master_pfc_mobile_no_tmp WHERE created_by IS NULL AND pfc_exists = 1 AND status = 0 AND is_confirm = 1
              UNION
              SELECT DISTINCT pfc_no FROM master_pfc_emails_tmp WHERE created_by IS NULL AND pfc_exists = 1 AND status = 0 AND is_confirm = 1";

    $data = $CI->common_model->executeQuery($query);
    return count($data);
}

function get_admin_tasks_count()
{
    $CI = &get_instance();

    $query = "SELECT DISTINCT pfc_no FROM tbl_pfc_requests WHERE created_by IS NOT NULL AND status = 0 AND is_confirm = 1
              UNION
              SELECT DISTINCT pfc_no FROM master_pfc_landline_no_tmp WHERE created_by IS NOT NULL AND pfc_exists = 1 AND status = 0 AND is_confirm = 1
              UNION
              SELECT DISTINCT pfc_no FROM master_pfc_mobile_no_tmp WHERE created_by IS NOT NULL AND pfc_exists = 1 AND status = 0 AND is_confirm = 1
              UNION
              SELECT DISTINCT pfc_no FROM master_pfc_emails_tmp WHERE created_by IS NOT NULL AND pfc_exists = 1 AND status = 0 AND is_confirm = 1";

    $data = $CI->common_model->executeQuery($query);
    return count($data);
}

function get_merge_family_requests_count()
{
    $CI = &get_instance();
    $query = " SELECT count(id) as count FROM tbl_pfc_requests_ms WHERE destination_pfc IS NOT NULL AND status = 0";
    $data = $CI->common_model->executeQuery($query, true);
    return $data->count;
}

function get_split_family_requests_count()
{
    $CI = &get_instance();
    $query = " SELECT count(id) as count FROM tbl_pfc_requests_ms WHERE destination_pfc IS NULL AND status = 0";
    $data = $CI->common_model->executeQuery($query, true);
    return $data->count;
}

function get_new_families_count()
{
    $CI = &get_instance();
    $query = " SELECT count(id) as count FROM master_pfc_details_tmp WHERE pfc_exists = 0 AND status = 0";
    $data = $CI->common_model->executeQuery($query, true);
    return $data->count;
}

function get_new_family_members_count()
{
    $CI = &get_instance();
    $query = " SELECT count(id) as count FROM master_family_details_tmp WHERE pfc_exists = 1 AND status = 0 AND is_confirm = 1";
    $data = $CI->common_model->executeQuery($query, true);
    return $data->count;
}

function get_total_families($vatani, $country, $is_exists = -1)
{
    $CI = &get_instance();

    $query = " select count(pd.id) as cnt_family from master_pfc_details pd ";
    $where = " WHERE 1 = 1 ";
    
    if ($vatani != "")
    {
        $where .= " AND pd.vatani = '" . $vatani . "'";
    }

    if ($country == 'Foreign')
    {
        $where .= " AND pd.country != 'India' ";
    }
    else if ($country != "")
    {
        $where .= " AND pd.country = '" . $country . "' ";
    }

    if ($is_exists != -1)
    {
        $where .= " AND pd.is_exists = " . $is_exists;
    }

    $query = $query . $where;

    $data = $CI->common_model->executeQuery($query, true);
    return $data->cnt_family;
}

function get_total_members($vatani, $country, $is_exists = -1)
{
    $CI = &get_instance();
    $query = " select count(fd.id) as cnt_members from master_pfc_details pd left join master_family_details fd on pd.pfc_no = fd.pfc_no  ";

    $where = " WHERE 1 = 1 ";
    
    if ($vatani != "")
    {
        $where .= " AND pd.vatani = '" . $vatani . "'";
    }

    if ($country == 'Foreign')
    {
        $where .= " AND pd.country != 'India' ";
    }
    else if ($country != "")
    {
        $where .= " AND pd.country = '" . $country . "' ";
    }

    if ($is_exists != -1)
    {
        $where .= " AND fd.is_exists = " . $is_exists;
    }

    $query = $query . $where;

    $data = $CI->common_model->executeQuery($query, true);
    return $data->cnt_members;
}

function is_member_request_exists($pfc_no, $member_id = '')
{
    $CI = &get_instance();
    $query = "SELECT count(id) as count FROM tbl_pfc_requests WHERE status = 0 AND DATE_FORMAT(created_date, '%Y-%m-%d') = CURDATE() AND pfc_no = " . $pfc_no;

    if ($member_id != '')
    {
        $query .= " AND member_id = " . $member_id;
    }
    
    $data = $CI->common_model->executeQuery($query, true);

    if ($data->count > 0)
        return 1;

    return 0;
}

function is_head_request_exists($pfc_no)
{
    $CI = &get_instance();
    $query = "SELECT count(id) as count FROM tbl_pfc_requests WHERE status = 0 AND DATE_FORMAT(created_date, '%Y-%m-%d') = CURDATE() AND pfc_no = " . $pfc_no . " AND member_id IS NULL";
    $data = $CI->common_model->executeQuery($query, true);

    if ($data->count > 0)
        return 1;

    return 0;
}

function is_request_exists($pfc_no)
{
    $CI = &get_instance();

    $query = "SELECT count(id) as count FROM tbl_pfc_requests WHERE status = 0 AND DATE_FORMAT(created_date, '%Y-%m-%d') = CURDATE() AND pfc_no = " . $pfc_no;
    $data = $CI->common_model->executeQuery($query, true);

    if ($data->count > 0)
        return 1;

    $query = "SELECT count(id) as count FROM master_family_details_tmp WHERE status = 0 AND pfc_exists = 1 AND DATE_FORMAT(created_date, '%Y-%m-%d') = CURDATE() AND pfc_no = " . $pfc_no;
    $data = $CI->common_model->executeQuery($query, true);

    if ($data->count > 0)
        return 1;

    $query = "SELECT count(id) as count FROM master_pfc_landline_no_tmp WHERE status = 0 AND pfc_exists = 1 AND DATE_FORMAT(created_date, '%Y-%m-%d') = CURDATE() AND pfc_no = " . $pfc_no;
    $data = $CI->common_model->executeQuery($query, true);

    if ($data->count > 0)
        return 1;

    $query = "SELECT count(id) as count FROM master_pfc_mobile_no_tmp WHERE status = 0 AND pfc_exists = 1 AND DATE_FORMAT(created_date, '%Y-%m-%d') = CURDATE() AND pfc_no = " . $pfc_no;
    $data = $CI->common_model->executeQuery($query, true);

    if ($data->count > 0)
        return 1;

    $query = "SELECT count(id) as count FROM master_pfc_emails_tmp WHERE status = 0 AND pfc_exists = 1 AND DATE_FORMAT(created_date, '%Y-%m-%d') = CURDATE() AND pfc_no = " . $pfc_no;
    $data = $CI->common_model->executeQuery($query, true);

    if ($data->count > 0)
        return 1;

    return 0;
}

function is_request_exists_for_pfc($pfc_no)
{
    $CI = &get_instance();
    $query = "SELECT id FROM tbl_pfc_requests WHERE status = 0 AND is_confirm = 1 AND pfc_no = " . $pfc_no;
    $data = $CI->common_model->executeQuery($query, true);

    if ($data->id != '')
        return 1;

    $query = "SELECT id FROM tbl_pfc_requests_ms WHERE (status = 0 AND source_pfc = " . $pfc_no . ") OR (status = 0 AND destination_pfc = " . $pfc_no . ")";
    $data = $CI->common_model->executeQuery($query, true);

    if ($data->id != '')
        return 1;

    $query = "SELECT id FROM master_pfc_details_tmp WHERE status = 0 AND pfc_no = " . $pfc_no;
    $data = $CI->common_model->executeQuery($query, true);

    if ($data->id != '')
        return 1;

    $query = "SELECT id FROM master_family_details_tmp WHERE status = 0 AND is_confirm = 1 AND pfc_exists = 1 AND pfc_no = " . $pfc_no;
    $data = $CI->common_model->executeQuery($query, true);

    if ($data->id != '')
        return 1;

    $query = "SELECT id FROM master_pfc_landline_no_tmp WHERE status = 0 AND is_confirm = 1 AND pfc_exists = 1 AND pfc_no = " . $pfc_no;
    $data = $CI->common_model->executeQuery($query, true);

    if ($data->id != '')
        return 1;

    $query = "SELECT id FROM master_pfc_mobile_no_tmp WHERE status = 0 AND is_confirm = 1 AND pfc_exists = 1 AND pfc_no = " . $pfc_no;
    $data = $CI->common_model->executeQuery($query, true);

    if ($data->id != '')
        return 1;

    $query = "SELECT id FROM master_pfc_emails_tmp WHERE status = 0 AND is_confirm = 1 AND pfc_exists = 1 AND pfc_no = " . $pfc_no;
    $data = $CI->common_model->executeQuery($query, true);

    if ($data->id != '')
        return 1;

    return 0;
}

function get_head_details($pfc_no)
{
    $CI = &get_instance();
    $query = "SELECT * FROM master_pfc_details";

    $where = " WHERE 1 = 1 ";
    if ($pfc_no != '')
    {
        $where .= " AND pfc_no = " . $pfc_no;
    }

    $order_by = " ORDER BY pfc_no ";

    $query = $query . $where . $order_by;

    return $CI->common_model->executeQuery($query, true);
}

function get_head_mobile_no($pfc_no)
{
    $CI = &get_instance();
    $query = "SELECT IFNULL(mobile_no, '') as mobile_no, whatsapp FROM master_pfc_mobile_no";

    $where = " WHERE mobile_name = 'Head' ";
    if ($pfc_no != '')
    {
        $where .= " AND pfc_no = " . $pfc_no;
    }

    $order_by = " ORDER BY pfc_no ";

    $query = $query . $where . $order_by;

    return $CI->common_model->executeQuery($query, true);
}

function get_head_email($pfc_no)
{
    $CI = &get_instance();
    $query = "SELECT IFNULL(email_address, '') as email_address FROM master_pfc_emails";

    $where = " WHERE 1 = 1 ";
    if ($pfc_no != '')
    {
        $where .= " AND pfc_no = " . $pfc_no;
    }

    $order_by = " ORDER BY pfc_no ";

    $query = $query . $where . $order_by;

    return $CI->common_model->executeQuery($query, true);
}

function get_sms_mobile_numbers($pfc_no)
{
    $CI = &get_instance();
    $query = "SELECT IFNULL(mobile_no, '') as mobile_no FROM master_pfc_mobile_no";

    $where = " WHERE send_sms = 1 ";
    if ($pfc_no != '')
    {
        $where .= " AND pfc_no = " . $pfc_no;
    }

    $order_by = " ORDER BY pfc_no ";

    $query = $query . $where . $order_by;

    return $CI->common_model->executeQuery($query);
}

function get_whatsapp_mobile_numbers($pfc_no)
{
    $CI = &get_instance();
    $query = "SELECT IFNULL(mobile_no, '') as mobile_no FROM master_pfc_mobile_no";

    $where = " WHERE whatsapp = 1 ";
    if ($pfc_no != '')
    {
        $where .= " AND pfc_no = " . $pfc_no;
    }

    $order_by = " ORDER BY pfc_no ";

    $query = $query . $where . $order_by;

    return $CI->common_model->executeQuery($query);
}

function get_family_members_whatsapp_mobile_numbers($pfc_no)
{
    $CI = &get_instance();
    $query = "SELECT IFNULL(mobile_no, '') as mobile_no FROM master_family_details";

    $where = " WHERE whatsapp = 1 ";
    if ($pfc_no != '')
    {
        $where .= " AND pfc_no = " . $pfc_no;
    }

    $order_by = " ORDER BY pfc_no ";

    $query = $query . $where . $order_by;

    return $CI->common_model->executeQuery($query);
}

function get_individual_sms_users()
{
    $CI = &get_instance();

    $query = "select s.created_by as id, u.name as name
                    FROM tbl_sent_individual_sms s
                    LEFT JOIN master_tbl_users u ON u.id = s.created_by GROUP BY s.created_by";

    return $CI->common_model->executeQuery($query);
}

function get_pfc_sms_users()
{
    $CI = &get_instance();

    $query = "select s.created_by as id, u.name as name
                    FROM tbl_sent_pfc_sms s
                    LEFT JOIN master_tbl_users u ON u.id = s.created_by GROUP BY s.created_by";

    return $CI->common_model->executeQuery($query);
}

function get_group_sms_users()
{
    $CI = &get_instance();

    $query = "select s.created_by as id, u.name as name
                    FROM tbl_sent_group_sms s
                    LEFT JOIN master_tbl_users u ON u.id = s.created_by GROUP BY s.created_by";

    return $CI->common_model->executeQuery($query);
}

function get_sms_senders()
{
    $CI = &get_instance();

    $query = "select id, sender_id FROM master_tbl_sms_sender";

    return $CI->common_model->executeQuery($query);
}

function get_pfc_nos($group_name)
{
    $CI = &get_instance();

    $query = "SELECT pd.id, pd.pfc_no,
                (SELECT GROUP_CONCAT(IF(LENGTH(REPLACE(IFNULL(mobile_no, ''), '+', '')) = 10, CONCAT('91', REPLACE(IFNULL(mobile_no, ''), '+', '')), REPLACE(IFNULL(mobile_no, ''), '+', ''))) as mobile_nos FROM master_pfc_mobile_no WHERE whatsapp = 1 AND pfc_no = pd.pfc_no) as head_mobile_nos,
                (SELECT GROUP_CONCAT(IF(LENGTH(REPLACE(IFNULL(mobile_no, ''), '+', '')) = 10, CONCAT('91', REPLACE(IFNULL(mobile_no, ''), '+', '')), REPLACE(IFNULL(mobile_no, ''), '+', ''))) as mobile_nos FROM master_family_details WHERE whatsapp = 1 AND pfc_no = pd.pfc_no) as family_mobile_nos
        FROM master_pfc_details pd where pd.is_exists = 1 AND '" . $group_name . "' IN (SELECT g.group_name FROM master_groups g WHERE 1 = 1
        AND (g.vatani = pd.vatani OR g.vatani = '*')
        AND (g.sampraday = pd.sampraday OR g.sampraday = '*')
        AND (g.gachchh = pd.gachchh OR g.gachchh = '*')
        AND (g.city like CONCAT('%', pd.city, '%') OR g.city = '*' OR IF ((SELECT count(id) FROM master_groups where city like CONCAT('%', pd.city, '%')) = 0, g.city='', g.city='*'))
        AND (g.country = pd.country OR g.country = '*' OR IF (pd.country NOT IN (SELECT DISTINCT country FROM master_groups where country != ''), g.country='', g.country='*')))";

    return $CI->common_model->executeQuery($query);
}

function get_pfc_group_member_details($pfc_numbers)
{
    $CI = &get_instance();

    $query = "SELECT pd.id, pd.pfc_no, pd.vatani, pd.sampraday, pd.gachchh, pd.first_name, pd.middle_name, pd.grand_father_name,
        pd.family_surname, pd.postal_surname, pd.nick_name, 
        IFNULL(pd.address1,'') as address1, IFNULL(pd.address2,'') as address2, 
        IFNULL(pd.address3,'') as address3, IFNULL(pd.sub_city,'') as sub_city, 
        IFNULL(pd.city,'') as city, IFNULL(pd.pincode,'') as pincode, 
        IFNULL(pd.state,'') as state, IFNULL(pd.country,'') as country, IFNULL(fd.file_name,'') as file_name
        FROM master_pfc_details pd 
        LEFT JOIN master_family_details fd ON pd.pfc_no = fd.pfc_no AND fd.is_exists = 1 AND fd.relation_with_head = 'SELF'
        where pd.is_exists = 1 AND pd.pfc_no IN (" . $pfc_numbers . ") ORDER BY pd.pfc_no";

    return $CI->common_model->executeQuery($query);
}

function get_customized_pfc_details($group_name, $sort_by1, $sort_by2, $sort_by3, $family_surnames, $places)
{
    $CI = &get_instance();

    $condition = '';

    if ($family_surnames != '')
    {
        $condition .= " AND pd.family_surname IN (" . $family_surnames . ") ";
    }

    foreach ($places as $place) 
    {
        if ($place[0] != '')
        {
            $condition .= " AND pd.country = '" . $place[0] . "'";
        }

        if ($place[1] != '')
        {
            $condition .= " AND pd.city = '" . $place[1] . "'";
        }
        
        if ($place[2] != '')
        {
            $condition .= " AND pd.sub_city = '" . $place[2] . "'";
        }
    }

    $query = "SELECT pd.id, pd.pfc_no, pd.vatani, pd.sampraday, pd.gachchh, pd.first_name, pd.middle_name, pd.grand_father_name,
        pd.family_surname, pd.postal_surname, pd.nick_name, 
        IFNULL(pd.address1,'') as address1, IFNULL(pd.address2,'') as address2, 
        IFNULL(pd.address3,'') as address3, IFNULL(pd.sub_city,'') as sub_city, 
        IFNULL(pd.city,'') as city, IFNULL(pd.pincode,'') as pincode, 
        IFNULL(pd.state,'') as state, IFNULL(pd.country,'') as country, IFNULL(fd.file_name,'') as file_name
        FROM master_pfc_details pd 
        LEFT JOIN master_family_details fd ON pd.pfc_no = fd.pfc_no AND fd.is_exists = 1 AND fd.relation_with_head = 'SELF'
        where pd.is_exists = 1 " . $condition . "
        AND '" . $group_name . "' IN (SELECT g.group_name FROM master_groups g WHERE 1 = 1
        AND (g.vatani = pd.vatani OR g.vatani = '*')
        AND (g.sampraday = pd.sampraday OR g.sampraday = '*')
        AND (g.gachchh = pd.gachchh OR g.gachchh = '*')
        AND (g.city like CONCAT('%', pd.city, '%') OR g.city = '*' OR IF ((SELECT count(id) FROM master_groups where city like CONCAT('%', pd.city, '%')) = 0, g.city='', g.city='*'))
        AND (g.country = pd.country OR g.country = '*' OR IF (pd.country NOT IN (SELECT DISTINCT country FROM master_groups where country != ''), g.country='', g.country='*')))";

    if (!empty($sort_by1))
    {
        $query .= " ORDER BY pd." . $sort_by1;

        if (!empty($sort_by2))
        {
            $query .= " , pd." . $sort_by2;
        }

        if (!empty($sort_by3))
        {
            $query .= " , pd." . $sort_by3 . " ASC";
        }
    }
    else
    {
        $query .= " ORDER BY pd.pfc_no";
    }

    // echo $query . '<br/><br/><br/>';

    return $CI->common_model->executeQuery($query);
}

function get_group_names($country, $city, $vatani, $sampraday, $gachchh)
{
    $data = get_family_groups($country, $city, $vatani, $sampraday, $gachchh);

    $groups = array();
    foreach ($data as $list) 
    {
        array_push($groups, str_pad($list->id,2,'0',STR_PAD_LEFT) . $list->group_name);
    }

    return $groups;
}

function get_family_groups($country, $city, $vatani, $sampraday, $gachchh)
{
    $CI = &get_instance();

    $query = "SELECT id, group_name, group_details, vatani, sampraday, gachchh, city, country, created_by, DATE_FORMAT(created_date, '%d/%m/%Y') as created_date, updated_by, DATE_FORMAT(updated_date, '%d/%m/%Y') as updated_date FROM master_groups";

    $where = " WHERE 1 = 1";

    if ($vatani != '')
    {
        $where .= " AND (vatani = '" . $vatani . "' OR vatani = '*')";
    }
    if ($sampraday != '')
    {
        $where .= " AND (sampraday = '" . $sampraday . "' OR sampraday = '*')";
    }
    if ($gachchh != '')
    {
        $where .= " AND (gachchh = '" . $gachchh . "' OR gachchh = '*')";
    }
    if ($city != '')
    {
        $where .= " AND (city LIKE '%" . $city . "%' OR city = '*' OR IF ((SELECT count(id) FROM master_groups where city LIKE '%" . $city . "%') = 0, city='', city='*'))";
    }
    if ($country != '')
    {
        $where .= " AND (country = '" . $country . "' OR country = '*' OR IF ('" . $country . "' NOT IN (SELECT DISTINCT country FROM master_groups where country != ''), country='', country='*'))";
    }

    $query = $query . $where;

    return $CI->common_model->executeQuery($query);
}

function is_request_exists_for_melap($SN)
{
    $CI = &get_instance();
    $query = "SELECT COUNT(id) as count FROM melap WHERE status = 0 AND SN = " . $SN;
    $data = $CI->common_model->executeQuery($query, true);

    return $data->count;
}


function get_melap_pending_requests()
{
    $CI = &get_instance();

    $query = "SELECT COUNT(id) as count FROM melap WHERE entry_type != 'Old' AND status = 0";

    return $CI->common_model->executeQuery($query, true)->count;
}

function get_melap_approved_requests()
{
    $CI = &get_instance();

    $query = "SELECT COUNT(SN) as count FROM melap_import";

    return $CI->common_model->executeQuery($query, true)->count;
}

function get_melap_reject_requests()
{
    $CI = &get_instance();

    $query = "SELECT COUNT(id) as count FROM melap WHERE entry_type != 'Old' AND status = 2";

    return $CI->common_model->executeQuery($query, true)->count;
}

function get_melap_active_boys()
{
    $CI = &get_instance();

    $query = "SELECT COUNT(SN) as count FROM melap_import WHERE Is_Active = 1 AND Sex = 'Boy'";

    return $CI->common_model->executeQuery($query, true)->count;
}

function get_melap_active_girls()
{
    $CI = &get_instance();

    $query = "SELECT COUNT(SN) as count FROM melap_import WHERE Is_Active = 1 AND Sex = 'Girl'";

    return $CI->common_model->executeQuery($query, true)->count;
}

function get_melap_active_numbers()
{
    $CI = &get_instance();

    $query = "SELECT SN FROM melap_import WHERE Is_Active = 1";

    return $CI->common_model->executeQuery($query);
}

function get_melap_deactive_numbers()
{
    $CI = &get_instance();

    $query = "SELECT COUNT(SN) as count FROM melap_import WHERE Is_Active = 0";

    return $CI->common_model->executeQuery($query, true)->count;
}

function get_message_codes()
{
    $CI = &get_instance();    
    $query = "SELECT id, code, code_name FROM master_tbl_sms_code";    
    return $CI->common_model->executeQuery($query);
}

/*function get_variables($template, $pfc_no, $family_id = -1)
{
    $data = get_data($pfc_no, $family_id);

    $cnt = 0;
    $variables = array();

    $message_codes = get_message_codes();
    foreach ($message_codes as $message_code) 
    {
        $code = $message_code->code;
        $length = $message_code->length;
        
        if (strpos($template, $code) != NULL)
        {
            $value = '';

            if (!empty($data))
                $value = get_value($code, $length, $data);

            $variables[$cnt]->name = $code;
            $variables[$cnt]->length = $length;
            $variables[$cnt]->value = $value;
            $cnt++;
        }
    }

    return $variables;
}*/

function convert_variables($variables, $pfc_no, $family_id = -1)
{
    $data = get_data($pfc_no, $family_id);

    foreach ($variables as $variable) 
    {
        $code = $variable->code;
        $length = $variable->length;
        
        $value = '';

        if (!empty($data))
            $value = get_value($code, $length, $data);

        $variable->value = $value;
    }

    return $variables;
}

function convert_message($template, $variables)
{
    foreach ($variables as $variable) 
    {
        $code = $variable->code;
        $value = strtoupper($variable->value);

        //if ($value != '')
            $template = str_replace($code, $value, $template);
    }

    return $template;
}

function get_data($pfc_no, $family_id)
{
    $CI = &get_instance();
    
    $query = "SELECT pd.id, pd.vatani, pd.pfc_no, pd.first_name, pd.middle_name, pd.family_surname, pd.postal_surname, pd.grand_father_name, pd.address1, pd.address2, pd.address3, pd.sub_city, pd.city, pd.pincode, pd.state, pd.country, fd.birthdate as actual_birthdate,
        ifnull(DATE_FORMAT(fd.birthdate, '%d/%m/%Y'),'') as birthdate, pm.mobile_no        
        FROM master_pfc_details pd
        LEFT JOIN master_family_details fd ON pd.pfc_no = fd.pfc_no AND fd.is_exists = 1 AND fd.relation_with_head = 'Self'
        LEFT JOIN master_pfc_mobile_no pm ON pd.pfc_no = pm.pfc_no and pm.mobile_name = 'Head'
        WHERE pd.pfc_no = " . $pfc_no;

    if ($family_id != -1)
    {
        $query = "SELECT pd.id, pd.vatani, pd.pfc_no, fd.first_name, fd.middle_name, fd.family_surname, pd.postal_surname, pd.grand_father_name, pd.address1, pd.address2, pd.address3, pd.sub_city, pd.city, pd.pincode, pd.state, pd.country, fd.birthdate as actual_birthdate,
            ifnull(DATE_FORMAT(fd.birthdate, '%d/%m/%Y'),'') as birthdate, 
            CASE WHEN fd.relation_with_head = 'Self' THEN pm.mobile_no ELSE fd.mobile_no END as mobile_no       
            FROM master_family_details fd
            LEFT JOIN master_pfc_details pd ON pd.pfc_no = fd.pfc_no
            LEFT JOIN master_pfc_mobile_no pm ON pd.pfc_no = pm.pfc_no and pm.mobile_name = 'Head'
            WHERE fd.id = " . $family_id . " AND pd.pfc_no = " . $pfc_no;
    }
    
    return $CI->common_model->executeQuery($query, true);
}

function get_value($code, $length, $data)
{
    $vatani = $data->vatani;
    if ($vatani == 'Dhanera')
        $vatani = 'DNR';
    else if ($vatani == 'Khimat')
        $vatani = 'KMT';

    if ($code == '[[PFC]]')
        return substr($data->pfc_no, 0);
    else if ($code == '[[FirstName]]')
        return substr($data->first_name, 0);
    else if ($code == '[[MiddleName]]')
        return substr($data->middle_name, 0);
    else if ($code == '[[FamilySurname]]')
        return substr($data->family_surname, 0);
    else if ($code == '[[PostalSurname]]')
        return substr($data->postal_surname, 0);
    else if ($code == '[[MobileNumber]]')
        return substr($data->mobile_no, 0);
    else if ($code == '[[Address1]]')
        return substr($data->address1, 0);
    else if ($code == '[[Address2]]')
        return substr($data->address2, 0);
    else if ($code == '[[Address3]]')
        return substr($data->address3, 0);
    else if ($code == '[[SubCity]]')
        return substr($data->sub_city, 0);
    else if ($code == '[[City]]')
        return substr($data->city, 0);
    else if ($code == '[[Pincode]]')
        return substr($data->pincode, 0);
    else if ($code == '[[State]]')
        return substr($data->state, 0);
    else if ($code == '[[Country]]')
        return substr($data->country, 0);
    else if ($code == '[[Birthdate]]')
        return substr($data->birthdate, 0);
    else if ($code == '[[Age]]')
        return substr(get_age($data->actual_birthdate), 0);
    else if ($code == '[[Name]]')
        return substr(($data->first_name . ' ' . $data->middle_name . ' ' . $data->family_surname), 0);
    else if ($code == '[[Address]]')
        return substr(($data->address1 . ', ' . $data->address2 . ', ' . $data->address3 . ' ' . $data->sub_city . ' ' . $data->city), 0);
    else if ($code == '[[Vatani]]')
        return substr(($vatani), 0);
    else if ($code == '[[GrandFather]]')
        return substr(($data->grand_father_name), 0);

    return '';
}

function convert_template_content($pfc_no, $member_id, $content)
{
    $data = get_data($pfc_no, $member_id);

    $vatani = $data->vatani;
    if ($vatani == 'Dhanera')
        $vatani = 'DNR';
    else if ($vatani == 'Khimat')
        $vatani = 'KMT';

    $content = str_replace("[[Vatani]]", $vatani, $content);   
    $content = str_replace("[[PFC]]", $data->pfc_no, $content);   
    $content = str_replace("[[Name]]", $data->first_name . ' ' . $data->middle_name . ' ' . $data->family_surname, $content);   
    $content = str_replace("[[Address]]", $data->address1 . ', ' . $data->address2 . ', ' . $data->address3 . ' ' . $data->sub_city . ' ' . $data->city, $content);
    $content = str_replace("[[Age]]", get_age($data->actual_birthdate), $content);

    return $content;
}

function export_news($file_name, $title, $data)
{
    $CI = &get_instance();    
    $CI->load->library('excel');

    $objPHPExcel = new PHPExcel();
    $objPHPExcel->setActiveSheetIndex(0);

    $objWorkSheet = $objPHPExcel->getActiveSheet();
    $objPHPExcel->getActiveSheet()->setTitle($title);

    $objWorkSheet->SetCellValue('A1', 'Sr No.');
    $objWorkSheet->SetCellValue('B1', 'Post By');
    $objWorkSheet->SetCellValue('C1', 'News Group');
    $objWorkSheet->SetCellValue('D1', 'Description');
    $objWorkSheet->SetCellValue('E1', 'Post Type');
    $objWorkSheet->SetCellValue('F1', 'Post Time');

    $objWorkSheet->getStyle("A1:F1")->getFont()->setBold(true);
    $objWorkSheet->getStyle("A1:F1")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

    $objWorkSheet->getColumnDimension('A')->setWidth(19.56);
    $objWorkSheet->getColumnDimension('B')->setWidth(19.56);
    $objWorkSheet->getColumnDimension('C')->setWidth(19.56);
    $objWorkSheet->getColumnDimension('D')->setWidth(50.00);
    $objWorkSheet->getColumnDimension('E')->setWidth(19.56);
    $objWorkSheet->getColumnDimension('F')->setWidth(19.56);
    
    $styleArray = array(
        'font' => array(
            'color' => array('rgb' => '000000'),
            'size' => 11,
            'name' => 'Calibri'
        ), 'fill' => array(
            'type' => PHPExcel_Style_Fill::FILL_SOLID,
            'color' => array('rgb' => 'F28A8C')
    ));
    $objWorkSheet->getStyle('A1:F1')->applyFromArray($styleArray);

    $rowCount = 2;
    $cnt = 1;
    foreach ($data as $list)
    {
        $objWorkSheet->SetCellValue('A' . $rowCount, $cnt);
        $objWorkSheet->SetCellValue('B' . $rowCount, $list->posted_by);
        $objWorkSheet->SetCellValue('C' . $rowCount, $list->group_name);
        $objWorkSheet->SetCellValue('D' . $rowCount, strip_tags(str_replace('&nbsp;', ' ', str_replace('<br/>', PHP_EOL, $list->content))));
        $objWorkSheet->SetCellValue('E' . $rowCount, $list->type_name);
        $objWorkSheet->SetCellValue('F' . $rowCount, $list->cdate);

        $cnt++;
        $rowCount++;
    }

    $objWorkSheet->getStyle('A1:A' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('B1:B' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('C1:C' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('D1:D' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('E1:E' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('F1:F' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);

    $objWorkSheet->getStyle('A1:A' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('B1:B' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('C1:C' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('D1:D' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('E1:E' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('F1:F' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);

    $objWorkSheet->getStyle('A2:A' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('B2:B' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('C2:C' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('D2:D' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('E2:E' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('F2:F' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);

    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment;filename="' . $file_name . '"');
    header('Cache-Control: max-age=0');

    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
    $objWriter->setPreCalculateFormulas(true);
    ob_clean();
    $objWriter->save('php://output');
}

function export_education_payments($file_name, $title, $data)
{
    $CI = &get_instance();    
    $CI->load->library('excel');

    $objPHPExcel = new PHPExcel();
    $objPHPExcel->setActiveSheetIndex(0);

    $objWorkSheet = $objPHPExcel->getActiveSheet();
    $objPHPExcel->getActiveSheet()->setTitle($title);

    $objWorkSheet->SetCellValue('A1', 'Date of Payment');
    $objWorkSheet->SetCellValue('B1', 'PFC No');
    $objWorkSheet->SetCellValue('C1', 'Member Name');
    $objWorkSheet->SetCellValue('D1', 'Category');
    $objWorkSheet->SetCellValue('E1', 'Sub Category');
    $objWorkSheet->SetCellValue('F1', 'Amount Paid');
    $objWorkSheet->SetCellValue('G1', 'Applied Amount');
    $objWorkSheet->SetCellValue('H1', 'Approved Amount');
    $objWorkSheet->SetCellValue('I1', 'Application Date');

    $objWorkSheet->getStyle("A1:I1")->getFont()->setBold(true);
    $objWorkSheet->getStyle("A1:I1")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

    $objWorkSheet->getColumnDimension('A')->setWidth(19.56);
    $objWorkSheet->getColumnDimension('B')->setWidth(19.56);
    $objWorkSheet->getColumnDimension('C')->setWidth(30.00);
    $objWorkSheet->getColumnDimension('D')->setWidth(25.00);
    $objWorkSheet->getColumnDimension('E')->setWidth(25.00);
    $objWorkSheet->getColumnDimension('F')->setWidth(19.56);
    $objWorkSheet->getColumnDimension('G')->setWidth(19.56);
    $objWorkSheet->getColumnDimension('H')->setWidth(19.56);
    $objWorkSheet->getColumnDimension('I')->setWidth(19.56);

    $objWorkSheet->getStyle('A1:A' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('B1:B' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('C1:C' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('D1:D' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('E1:E' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('F1:F' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('G1:G' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('H1:H' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('I1:I' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);

    $objWorkSheet->getStyle('A1:A' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('B1:B' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('C1:C' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('D1:D' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('E1:E' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('F1:F' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('G1:G' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('H1:H' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('I1:I' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);

    $objWorkSheet->getStyle('A2:A' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('B2:B' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('C2:C' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('D2:D' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('E2:E' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('F2:F' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
    $objWorkSheet->getStyle('G2:G' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
    $objWorkSheet->getStyle('H2:H' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
    $objWorkSheet->getStyle('I2:I' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    
    $styleArray = array(
        'font' => array(
            'color' => array('rgb' => '000000'),
            'size' => 11,
            'name' => 'Calibri'
        ), 'fill' => array(
            'type' => PHPExcel_Style_Fill::FILL_SOLID,
            'color' => array('rgb' => 'F28A8C')
    ));
    $objWorkSheet->getStyle('A1:I1')->applyFromArray($styleArray);

    $rowCount = 2;
    foreach ($data as $list)
    {
        $objWorkSheet->SetCellValue('A' . $rowCount, $list->paid_date);
        $objWorkSheet->SetCellValue('B' . $rowCount, $list->pfc_no);
        $objWorkSheet->SetCellValue('C' . $rowCount, $list->applicant_name);
        $objWorkSheet->SetCellValue('D' . $rowCount, $list->category);
        $objWorkSheet->SetCellValue('E' . $rowCount, $list->sub_category);
        $objWorkSheet->SetCellValue('F' . $rowCount, $list->paid_amount);
        $objWorkSheet->SetCellValue('G' . $rowCount, $list->applied_amount);
        $objWorkSheet->SetCellValue('H' . $rowCount, $list->approved_amount);
        $objWorkSheet->SetCellValue('I' . $rowCount, $list->application_date);

        $rowCount++;
    }

    $total = $rowCount - 1;

    $rowCount++;

    $objWorkSheet->SetCellValue('F' . $rowCount, '=SUM(F2:F' . $total . ')');
    $objWorkSheet->getStyle('F' . $rowCount)->getFont()->setBold(true);

    $objWorkSheet->SetCellValue('G' . $rowCount, '=SUM(G2:G' . $total . ')');
    $objWorkSheet->getStyle('G' . $rowCount)->getFont()->setBold(true);

    $objWorkSheet->SetCellValue('H' . $rowCount, '=SUM(H2:H' . $total . ')');
    $objWorkSheet->getStyle('H' . $rowCount)->getFont()->setBold(true);

    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment;filename="' . $file_name . '"');
    header('Cache-Control: max-age=0');

    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
    $objWriter->setPreCalculateFormulas(true);
    ob_clean();
    $objWriter->save('php://output');
}

function export_medical_payments($file_name, $title, $data)
{
    $CI = &get_instance();    
    $CI->load->library('excel');

    $objPHPExcel = new PHPExcel();
    $objPHPExcel->setActiveSheetIndex(0);

    $objWorkSheet = $objPHPExcel->getActiveSheet();
    $objPHPExcel->getActiveSheet()->setTitle($title);

    $objWorkSheet->SetCellValue('A1', 'Date of Payment');
    $objWorkSheet->SetCellValue('B1', 'PFC No');
    $objWorkSheet->SetCellValue('C1', 'Member Name');
    $objWorkSheet->SetCellValue('D1', 'Expense Type');
    $objWorkSheet->SetCellValue('E1', 'Amount Paid');
    $objWorkSheet->SetCellValue('F1', 'Applied Amount');
    $objWorkSheet->SetCellValue('G1', 'Verified Amount');
    $objWorkSheet->SetCellValue('H1', 'Approved Amount');
    $objWorkSheet->SetCellValue('I1', 'Application Date');

    $objWorkSheet->getStyle("A1:I1")->getFont()->setBold(true);
    $objWorkSheet->getStyle("A1:I1")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

    $objWorkSheet->getColumnDimension('A')->setWidth(19.56);
    $objWorkSheet->getColumnDimension('B')->setWidth(19.56);
    $objWorkSheet->getColumnDimension('C')->setWidth(30.00);
    $objWorkSheet->getColumnDimension('D')->setWidth(25.00);
    $objWorkSheet->getColumnDimension('E')->setWidth(19.56);
    $objWorkSheet->getColumnDimension('F')->setWidth(19.56);
    $objWorkSheet->getColumnDimension('G')->setWidth(19.56);
    $objWorkSheet->getColumnDimension('H')->setWidth(19.56);
    $objWorkSheet->getColumnDimension('I')->setWidth(19.56);

    $objWorkSheet->getStyle('A1:A' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('B1:B' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('C1:C' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('D1:D' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('E1:E' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('F1:F' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('G1:G' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('H1:H' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('I1:I' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);

    $objWorkSheet->getStyle('A1:A' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('B1:B' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('C1:C' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('D1:D' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('E1:E' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('F1:F' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('G1:G' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('H1:H' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('I1:I' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);

    $objWorkSheet->getStyle('A2:A' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('B2:B' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('C2:C' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('D2:D' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('E2:E' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
    $objWorkSheet->getStyle('F2:F' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
    $objWorkSheet->getStyle('G2:G' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
    $objWorkSheet->getStyle('H2:H' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
    $objWorkSheet->getStyle('I2:I' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    
    $styleArray = array(
        'font' => array(
            'color' => array('rgb' => '000000'),
            'size' => 11,
            'name' => 'Calibri'
        ), 'fill' => array(
            'type' => PHPExcel_Style_Fill::FILL_SOLID,
            'color' => array('rgb' => 'F28A8C')
    ));
    $objWorkSheet->getStyle('A1:I1')->applyFromArray($styleArray);

    $rowCount = 2;
    foreach ($data as $list)
    {
        $objWorkSheet->SetCellValue('A' . $rowCount, $list->paid_date);
        $objWorkSheet->SetCellValue('B' . $rowCount, $list->pfc_no);
        $objWorkSheet->SetCellValue('C' . $rowCount, $list->applicant_name);
        $objWorkSheet->SetCellValue('D' . $rowCount, $list->expense_type);
        $objWorkSheet->SetCellValue('E' . $rowCount, $list->paid_amount);
        $objWorkSheet->SetCellValue('F' . $rowCount, $list->applied_amount);
        $objWorkSheet->SetCellValue('G' . $rowCount, $list->verified_amount);
        $objWorkSheet->SetCellValue('H' . $rowCount, $list->approved_amount);
        $objWorkSheet->SetCellValue('I' . $rowCount, $list->application_date);

        $rowCount++;
    }

    $total = $rowCount - 1;

    $rowCount++;

    $objWorkSheet->SetCellValue('E' . $rowCount, '=SUM(E2:E' . $total . ')');
    $objWorkSheet->getStyle('E' . $rowCount)->getFont()->setBold(true);

    $objWorkSheet->SetCellValue('F' . $rowCount, '=SUM(F2:F' . $total . ')');
    $objWorkSheet->getStyle('F' . $rowCount)->getFont()->setBold(true);

    $objWorkSheet->SetCellValue('G' . $rowCount, '=SUM(G2:G' . $total . ')');
    $objWorkSheet->getStyle('G' . $rowCount)->getFont()->setBold(true);

    $objWorkSheet->SetCellValue('H' . $rowCount, '=SUM(H2:H' . $total . ')');
    $objWorkSheet->getStyle('H' . $rowCount)->getFont()->setBold(true);

    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment;filename="' . $file_name . '"');
    header('Cache-Control: max-age=0');

    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
    $objWriter->setPreCalculateFormulas(true);
    ob_clean();
    $objWriter->save('php://output');
}

function export_event_members_excel_file($file_name, $title, $data)
{
    $CI = &get_instance();    
    $CI->load->library('excel');

    $objPHPExcel = new PHPExcel();
    $objPHPExcel->setActiveSheetIndex(0);

    $objWorkSheet = $objPHPExcel->getActiveSheet();
    $objPHPExcel->getActiveSheet()->setTitle($title);

    $objWorkSheet->SetCellValue('A1', 'Token Number');
    $objWorkSheet->SetCellValue('B1', 'PFC No');
    $objWorkSheet->SetCellValue('C1', 'Member Names');
    $objWorkSheet->SetCellValue('D1', 'Total Members');
    $objWorkSheet->SetCellValue('E1', 'Total Amount');
    $objWorkSheet->SetCellValue('F1', 'Registered Date');
    $objWorkSheet->SetCellValue('G1', 'Received Amount');
    $objWorkSheet->SetCellValue('H1', 'Payment Received Date');
    $objWorkSheet->SetCellValue('I1', 'Refund Amount');
    $objWorkSheet->SetCellValue('J1', 'Refunded Date');

    $objWorkSheet->getStyle("A1:J1")->getFont()->setBold(true);
    $objWorkSheet->getStyle("A1:J1")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

    $objWorkSheet->getColumnDimension('A')->setWidth(12.00);
    $objWorkSheet->getColumnDimension('B')->setWidth(12.00);
    $objWorkSheet->getColumnDimension('C')->setWidth(40.00);
    $objWorkSheet->getColumnDimension('D')->setWidth(10.00);
    $objWorkSheet->getColumnDimension('E')->setWidth(19.56);
    $objWorkSheet->getColumnDimension('F')->setWidth(19.56);
    $objWorkSheet->getColumnDimension('G')->setWidth(19.56);
    $objWorkSheet->getColumnDimension('H')->setWidth(19.56);
    $objWorkSheet->getColumnDimension('I')->setWidth(19.56);
    $objWorkSheet->getColumnDimension('J')->setWidth(19.56);
   
    $styleArray = array(
        'font' => array(
            'color' => array('rgb' => '000000'),
            'size' => 11,
            'name' => 'Calibri'
        ), 'fill' => array(
            'type' => PHPExcel_Style_Fill::FILL_SOLID,
            'color' => array('rgb' => 'F28A8C')
    ));
    $objWorkSheet->getStyle('A1:J1')->applyFromArray($styleArray);

    $rowCount = 2;
    foreach ($data as $list)
    {
        $objWorkSheet->SetCellValue('A' . $rowCount, $list->token_number);
        $objWorkSheet->SetCellValue('B' . $rowCount, $list->pfc_no);
        $objWorkSheet->SetCellValue('C' . $rowCount, str_replace('<br/>', PHP_EOL, $list->member_names));
        $objWorkSheet->SetCellValue('D' . $rowCount, $list->total_members);
        $objWorkSheet->SetCellValue('E' . $rowCount, $list->total_amount);
        $objWorkSheet->SetCellValue('F' . $rowCount, $list->cdate);
        $objWorkSheet->SetCellValue('G' . $rowCount, $list->received_amount);
        $objWorkSheet->SetCellValue('H' . $rowCount, $list->rdate);
        $objWorkSheet->SetCellValue('I' . $rowCount, $list->refund_amount);
        $objWorkSheet->SetCellValue('J' . $rowCount, $list->rfdate);

        $rowCount++;
    }

    $objWorkSheet->getStyle('A2:A' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('B2:B' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('C2:C' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('D2:D' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('E2:E' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('F2:F' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('G2:G' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('H2:H' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('I2:I' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('J2:J' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);

    $objWorkSheet->getStyle('A1:A' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('B1:B' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('C1:C' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('D1:D' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('E1:E' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('F1:F' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP); 
    $objWorkSheet->getStyle('G1:G' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP); 
    $objWorkSheet->getStyle('H1:H' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP); 
    $objWorkSheet->getStyle('I1:I' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP); 
    $objWorkSheet->getStyle('J1:J' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP); 

    $objWorkSheet->getStyle('A1:A' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('B1:B' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('C1:C' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('D1:D' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('E1:E' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('F1:F' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('G1:G' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('H1:H' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('I1:I' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('J1:J' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);

    $objPHPExcel->getActiveSheet()->setSelectedCell('A1');

    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment;filename="' . $file_name . '"');
    header('Cache-Control: max-age=0');

    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
    $objWriter->setPreCalculateFormulas(true);
    ob_clean();
    $objWriter->save('php://output');
}

function export_event_member_report($file_name, $title, $data)
{
    $CI = &get_instance();    
    $CI->load->library('excel');

    $objPHPExcel = new PHPExcel();
    $objPHPExcel->setActiveSheetIndex(0);

    $objWorkSheet = $objPHPExcel->getActiveSheet();
    $objPHPExcel->getActiveSheet()->setTitle($title);

    $objWorkSheet->SetCellValue('A1', 'PFC No');
    $objWorkSheet->SetCellValue('B1', 'Registration Code');
    $objWorkSheet->SetCellValue('C1', 'Member Name');
    $objWorkSheet->SetCellValue('D1', 'Gender');
    $objWorkSheet->SetCellValue('E1', 'Age');
    $objWorkSheet->SetCellValue('F1', 'Mobile No');
    $objWorkSheet->SetCellValue('G1', 'Departure Train No.');
    $objWorkSheet->SetCellValue('H1', 'Departure Train Name');
    $objWorkSheet->SetCellValue('I1', 'Departure Coach No.');
    $objWorkSheet->SetCellValue('J1', 'Departure Seat No.');
    $objWorkSheet->SetCellValue('K1', 'Departure PNR No.');
    $objWorkSheet->SetCellValue('L1', 'Departure City');
    $objWorkSheet->SetCellValue('M1', 'Departure Time');
    $objWorkSheet->SetCellValue('N1', 'Arrival Train No.');
    $objWorkSheet->SetCellValue('O1', 'Arrival Train Name');
    $objWorkSheet->SetCellValue('P1', 'Arrival Coach No.');
    $objWorkSheet->SetCellValue('Q1', 'Arrival Seat No.');
    $objWorkSheet->SetCellValue('R1', 'Arrival PNR No.');
    $objWorkSheet->SetCellValue('S1', 'Arrival City');
    $objWorkSheet->SetCellValue('T1', 'Arrival Time');
    $objWorkSheet->SetCellValue('U1', 'Departure Bus No.');
    $objWorkSheet->SetCellValue('V1', 'Arrival Bus No.');
    $objWorkSheet->SetCellValue('W1', 'Dharmshala Name');
    $objWorkSheet->SetCellValue('X1', 'Room No.');

    $objWorkSheet->getStyle("A1:X1")->getFont()->setBold(true);
    $objWorkSheet->getStyle("A1:X1")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

    $objWorkSheet->getColumnDimension('A')->setWidth(12.00);
    $objWorkSheet->getColumnDimension('B')->setWidth(12.00);
    $objWorkSheet->getColumnDimension('C')->setWidth(60.00);
    $objWorkSheet->getColumnDimension('D')->setWidth(10.00);
    $objWorkSheet->getColumnDimension('E')->setWidth(10.00);
    $objWorkSheet->getColumnDimension('F')->setWidth(19.56);
    $objWorkSheet->getColumnDimension('G')->setWidth(20.00);
    $objWorkSheet->getColumnDimension('H')->setWidth(25.00);
    $objWorkSheet->getColumnDimension('I')->setWidth(20.00);
    $objWorkSheet->getColumnDimension('J')->setWidth(20.00);
    $objWorkSheet->getColumnDimension('K')->setWidth(20.00);
    $objWorkSheet->getColumnDimension('L')->setWidth(20.00);
    $objWorkSheet->getColumnDimension('M')->setWidth(25.00);
    $objWorkSheet->getColumnDimension('N')->setWidth(20.00);
    $objWorkSheet->getColumnDimension('O')->setWidth(25.00);
    $objWorkSheet->getColumnDimension('P')->setWidth(20.00);
    $objWorkSheet->getColumnDimension('Q')->setWidth(20.00);
    $objWorkSheet->getColumnDimension('R')->setWidth(20.00);
    $objWorkSheet->getColumnDimension('S')->setWidth(20.00);
    $objWorkSheet->getColumnDimension('T')->setWidth(25.00);
    $objWorkSheet->getColumnDimension('U')->setWidth(20.00);
    $objWorkSheet->getColumnDimension('V')->setWidth(20.00);
    $objWorkSheet->getColumnDimension('W')->setWidth(20.00);
    $objWorkSheet->getColumnDimension('X')->setWidth(20.00);
   
    $styleArray = array(
        'font' => array(
            'color' => array('rgb' => '000000'),
            'size' => 11,
            'name' => 'Calibri'
        ), 'fill' => array(
            'type' => PHPExcel_Style_Fill::FILL_SOLID,
            'color' => array('rgb' => 'F28A8C')
    ));
    $objWorkSheet->getStyle('A1:X1')->applyFromArray($styleArray);

    $rowCount = 2;
    foreach ($data as $list)
    {
        $d_train_no = $d_train_name = $d_coach_no = $d_seat_no = $d_pnr_no = $d_city = $d_time = '';
        $a_train_no = $a_train_name = $a_coach_no = $a_seat_no = $a_pnr_no = $a_city = $a_time = '';

        if ($list->is_departure == 0)
        {
            $d_train_no = $list->d_train_no;
            $d_train_name = $list->d_train_name;
            $d_coach_no = $list->d_coach_no;
            $d_seat_no = $list->d_seat_no;
            $d_pnr_no = $list->d_pnr_no;
            $d_city = $list->d_city;
            $d_time = $list->d_time;
        }

        if ($list->is_arrival == 0)
        {
            $a_train_no = $list->a_train_no;
            $a_train_name = $list->a_train_name;
            $a_coach_no = $list->a_coach_no;
            $a_seat_no = $list->a_seat_no;
            $a_pnr_no = $list->a_pnr_no;
            $a_city = $list->a_city;
            $a_time = $list->a_time;
        }

        $objWorkSheet->SetCellValue('A' . $rowCount, $list->pfc_no);
        $objWorkSheet->SetCellValue('B' . $rowCount, $list->registration_number);
        $objWorkSheet->SetCellValue('C' . $rowCount, $list->member_name);
        $objWorkSheet->SetCellValue('D' . $rowCount, $list->gender);
        $objWorkSheet->SetCellValue('E' . $rowCount, $list->age);
        $objWorkSheet->SetCellValue('F' . $rowCount, $list->mobile_no);
        $objWorkSheet->SetCellValue('G' . $rowCount, $d_train_no);
        $objWorkSheet->SetCellValue('H' . $rowCount, $d_train_name);
        $objWorkSheet->SetCellValue('I' . $rowCount, $d_coach_no);
        $objWorkSheet->SetCellValue('J' . $rowCount, $d_seat_no);
        $objWorkSheet->SetCellValue('K' . $rowCount, $d_pnr_no);
        $objWorkSheet->SetCellValue('L' . $rowCount, $d_city);
        $objWorkSheet->SetCellValue('M' . $rowCount, $d_time);
        $objWorkSheet->SetCellValue('N' . $rowCount, $a_train_no);
        $objWorkSheet->SetCellValue('O' . $rowCount, $a_train_name);
        $objWorkSheet->SetCellValue('P' . $rowCount, $a_coach_no);
        $objWorkSheet->SetCellValue('Q' . $rowCount, $a_seat_no);
        $objWorkSheet->SetCellValue('R' . $rowCount, $a_pnr_no);
        $objWorkSheet->SetCellValue('S' . $rowCount, $a_city);
        $objWorkSheet->SetCellValue('T' . $rowCount, $a_time);
        $objWorkSheet->SetCellValue('U' . $rowCount, $list->d_bus_no);
        $objWorkSheet->SetCellValue('V' . $rowCount, $list->a_bus_no);
        $objWorkSheet->SetCellValue('W' . $rowCount, $list->dharmshala_name);
        $objWorkSheet->SetCellValue('X' . $rowCount, $list->room_no);

        $objWorkSheet->setCellValueExplicit('F' . $rowCount, $list->mobile_no, PHPExcel_Cell_DataType::TYPE_STRING);

        $rowCount++;
    }

    $objWorkSheet->getStyle('A2:A' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('B2:B' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('C2:C' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('D2:D' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('E2:E' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('F2:F' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('G2:G' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('H2:H' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('I2:I' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('J2:J' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('K2:K' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('L2:L' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('M2:M' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('N2:N' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('O2:O' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('P2:P' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('Q2:Q' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('R2:R' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('S2:S' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('T2:T' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('U2:U' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('V2:V' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('W2:W' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('X2:X' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);

    $objWorkSheet->getStyle('A1:A' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('B1:B' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('C1:C' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('D1:D' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('E1:E' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('F1:F' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP); 
    $objWorkSheet->getStyle('G1:G' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP); 
    $objWorkSheet->getStyle('H1:H' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP); 
    $objWorkSheet->getStyle('I1:I' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP); 
    $objWorkSheet->getStyle('J1:J' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP); 
    $objWorkSheet->getStyle('K1:K' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP); 
    $objWorkSheet->getStyle('L1:L' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP); 
    $objWorkSheet->getStyle('M1:M' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP); 
    $objWorkSheet->getStyle('N1:N' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP); 
    $objWorkSheet->getStyle('O1:O' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP); 
    $objWorkSheet->getStyle('P1:P' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP); 
    $objWorkSheet->getStyle('Q1:Q' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP); 
    $objWorkSheet->getStyle('R1:R' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP); 
    $objWorkSheet->getStyle('S1:S' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP); 
    $objWorkSheet->getStyle('T1:T' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP); 
    $objWorkSheet->getStyle('U1:U' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP); 
    $objWorkSheet->getStyle('V1:V' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP); 
    $objWorkSheet->getStyle('W1:W' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP); 
    $objWorkSheet->getStyle('X1:X' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP); 

    $objWorkSheet->getStyle('A1:A' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('B1:B' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('C1:C' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('D1:D' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('E1:E' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('F1:F' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('G1:G' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('H1:H' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('I1:I' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('J1:J' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('K1:K' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('L1:L' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('M1:M' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('N1:N' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('O1:O' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('P1:P' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('Q1:Q' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('R1:R' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('S1:S' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('T1:T' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('U1:U' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('V1:V' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('W1:W' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('X1:X' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);

    $objPHPExcel->getActiveSheet()->setSelectedCell('A1');

    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment;filename="' . $file_name . '"');
    header('Cache-Control: max-age=0');

    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
    $objWriter->setPreCalculateFormulas(true);
    ob_clean();
    $objWriter->save('php://output');
}

function export_event_member_railway_file($file_name, $title, $data)
{
    $CI = &get_instance();    
    $CI->load->library('excel');

    $objPHPExcel = new PHPExcel();
    $objPHPExcel->setActiveSheetIndex(0);

    $objWorkSheet = $objPHPExcel->getActiveSheet();
    $objPHPExcel->getActiveSheet()->setTitle($title);

    $objWorkSheet->SetCellValue('A1', 'No');
    $objWorkSheet->SetCellValue('B1', 'PFC No');
    $objWorkSheet->SetCellValue('C1', 'Registration Code');
    $objWorkSheet->SetCellValue('D1', 'Member Name');
    $objWorkSheet->SetCellValue('E1', 'Railway Name');
    $objWorkSheet->SetCellValue('F1', 'Gender');
    $objWorkSheet->SetCellValue('G1', 'Age');
    $objWorkSheet->SetCellValue('H1', 'Birthdate');
    $objWorkSheet->SetCellValue('I1', 'Mobile No');
    $objWorkSheet->SetCellValue('J1', 'Address');

    $objWorkSheet->getStyle("A1:J1")->getFont()->setBold(true);
    $objWorkSheet->getStyle("A1:J1")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

    $objWorkSheet->getColumnDimension('A')->setWidth(8.00);
    $objWorkSheet->getColumnDimension('B')->setWidth(12.00);
    $objWorkSheet->getColumnDimension('C')->setWidth(12.00);
    $objWorkSheet->getColumnDimension('D')->setWidth(30.00);
    $objWorkSheet->getColumnDimension('E')->setWidth(20.00);
    $objWorkSheet->getColumnDimension('F')->setWidth(10.00);
    $objWorkSheet->getColumnDimension('G')->setWidth(10.00);
    $objWorkSheet->getColumnDimension('H')->setWidth(19.56);
    $objWorkSheet->getColumnDimension('I')->setWidth(19.56);
    $objWorkSheet->getColumnDimension('J')->setWidth(60.00);
   
    $styleArray = array(
        'font' => array(
            'color' => array('rgb' => '000000'),
            'size' => 11,
            'name' => 'Calibri'
        ), 'fill' => array(
            'type' => PHPExcel_Style_Fill::FILL_SOLID,
            'color' => array('rgb' => 'F28A8C')
    ));
    $objWorkSheet->getStyle('A1:J1')->applyFromArray($styleArray);

    $rowCount = 2;
    $index = 1;

    foreach ($data as $list)
    {
        $objWorkSheet->SetCellValue('A' . $rowCount, $index);
        $objWorkSheet->SetCellValue('B' . $rowCount, $list->pfc_no);
        $objWorkSheet->SetCellValue('C' . $rowCount, $list->registration_number);
        $objWorkSheet->SetCellValue('D' . $rowCount, $list->member_name);
        $objWorkSheet->SetCellValue('E' . $rowCount, $list->first_name);
        $objWorkSheet->SetCellValue('F' . $rowCount, $list->gender);
        $objWorkSheet->SetCellValue('G' . $rowCount, $list->age);
        $objWorkSheet->SetCellValue('H' . $rowCount, $list->birth_date);
        $objWorkSheet->SetCellValue('I' . $rowCount, $list->mobile_no);
        $objWorkSheet->SetCellValue('J' . $rowCount, $list->address);

        $objWorkSheet->setCellValueExplicit('I' . $rowCount, $list->mobile_no, PHPExcel_Cell_DataType::TYPE_STRING);

        $index++;
        $rowCount++;
    }

    $objWorkSheet->getStyle('A2:A' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('B2:B' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('C2:C' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('D2:D' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('E2:E' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('F2:F' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('G2:G' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('H2:H' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('I2:I' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('J2:J' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);

    $objWorkSheet->getStyle('A1:A' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('B1:B' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('C1:C' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('D1:D' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('E1:E' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('F1:F' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('G1:G' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('H1:H' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('I1:I' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('J1:J' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);

    $objWorkSheet->getStyle('A1:A' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('B1:B' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('C1:C' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('D1:D' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('E1:E' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('F1:F' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('G1:G' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('H1:H' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('I1:I' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('J1:J' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);

    $objPHPExcel->getActiveSheet()->setSelectedCell('A1');
 
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment;filename="' . $file_name . '"');
    header('Cache-Control: max-age=0');

    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
    $objWriter->setPreCalculateFormulas(true);
    ob_clean();
    $objWriter->save('php://output');
}

function export_dharmshala_requests($file_name, $title, $data)
{
    $CI = &get_instance();    
    $CI->load->library('excel');

    $objPHPExcel = new PHPExcel();
    $objPHPExcel->setActiveSheetIndex(0);

    $objWorkSheet = $objPHPExcel->getActiveSheet();
    $objPHPExcel->getActiveSheet()->setTitle($title);

    $objWorkSheet->SetCellValue('A1', 'Id');
    $objWorkSheet->SetCellValue('B1', 'PFC No');
    $objWorkSheet->SetCellValue('C1', 'PFC Members');
    $objWorkSheet->SetCellValue('D1', 'Total PFC Members');
    $objWorkSheet->SetCellValue('E1', 'Other PFC Nos.');
    $objWorkSheet->SetCellValue('F1', 'Other PFC Members');
    $objWorkSheet->SetCellValue('G1', 'Total Other PFC Members');
    $objWorkSheet->SetCellValue('H1', 'Selected Room Capacity');
    $objWorkSheet->SetCellValue('I1', 'Requested Date');
    $objWorkSheet->SetCellValue('J1', 'Dharmshala Name');
    $objWorkSheet->SetCellValue('K1', 'Room No.');

    $objWorkSheet->getStyle("A1:K1")->getFont()->setBold(true);
    $objWorkSheet->getStyle("A1:K1")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

    $objWorkSheet->getColumnDimension('A')->setWidth(10.00);
    $objWorkSheet->getColumnDimension('B')->setWidth(12.00);
    $objWorkSheet->getColumnDimension('C')->setWidth(50.00);
    $objWorkSheet->getColumnDimension('D')->setWidth(12.00);
    $objWorkSheet->getColumnDimension('E')->setWidth(25.00);
    $objWorkSheet->getColumnDimension('F')->setWidth(50.00);
    $objWorkSheet->getColumnDimension('G')->setWidth(12.00);
    $objWorkSheet->getColumnDimension('H')->setWidth(10.00);
    $objWorkSheet->getColumnDimension('I')->setWidth(20.00);
    $objWorkSheet->getColumnDimension('J')->setWidth(20.00);
    $objWorkSheet->getColumnDimension('K')->setWidth(20.00);
   
    $styleArray = array(
        'font' => array(
            'color' => array('rgb' => '000000'),
            'size' => 11,
            'name' => 'Calibri'
        ), 'fill' => array(
            'type' => PHPExcel_Style_Fill::FILL_SOLID,
            'color' => array('rgb' => 'F28A8C')
    ));
    $objWorkSheet->getStyle('A1:K1')->applyFromArray($styleArray);

    $rowCount = 2;
    foreach ($data as $list)
    {
        $objWorkSheet->SetCellValue('A' . $rowCount, $list->id);
        $objWorkSheet->SetCellValue('B' . $rowCount, $list->pfc_no);
        $objWorkSheet->SetCellValue('C' . $rowCount, str_replace('<br/>', PHP_EOL, $list->pfc_members_names));
        $objWorkSheet->SetCellValue('D' . $rowCount, $list->total_pfc_members);
        $objWorkSheet->SetCellValue('E' . $rowCount, $list->other_pfc_nos);
        $objWorkSheet->SetCellValue('F' . $rowCount, str_replace('<br/>', PHP_EOL, $list->other_pfc_members_names));
        $objWorkSheet->SetCellValue('G' . $rowCount, $list->total_other_pfc_members);
        $objWorkSheet->SetCellValue('H' . $rowCount, $list->room_capacity);
        $objWorkSheet->SetCellValue('I' . $rowCount, $list->r_date);
        $objWorkSheet->SetCellValue('J' . $rowCount, $list->dharmshala_name);
        $objWorkSheet->SetCellValue('K' . $rowCount, $list->room_no);

        $rowCount++;
    }

    $objWorkSheet->getStyle('A2:A' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('B2:B' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('C2:C' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('D2:D' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('E2:E' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('F2:F' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('G2:G' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('H2:H' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('I2:I' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('J2:J' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('K2:K' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);

    $objWorkSheet->getStyle('A1:A' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('B1:B' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('C1:C' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('D1:D' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('E1:E' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('F1:F' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('G1:G' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('H1:H' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('I1:I' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('J1:J' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('K1:K' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);

    $objWorkSheet->getStyle('A1:A' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('B1:B' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('C1:C' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('D1:D' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('E1:E' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('F1:F' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('G1:G' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('H1:H' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('I1:I' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('J1:J' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('K1:K' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);

    $objPHPExcel->getActiveSheet()->setSelectedCell('A1');

    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment;filename="' . $file_name . '"');
    header('Cache-Control: max-age=0');

    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
    $objWriter->setPreCalculateFormulas(true);
    ob_clean();
    $objWriter->save('php://output');
}

function export_event_visitors_excel_file($file_name, $title, $data)
{
    $CI = &get_instance();    
    $CI->load->library('excel');

    $objPHPExcel = new PHPExcel();
    $objPHPExcel->setActiveSheetIndex(0);

    $objWorkSheet = $objPHPExcel->getActiveSheet();
    $objPHPExcel->getActiveSheet()->setTitle($title);

    $objWorkSheet->SetCellValue('A1', 'Event Title');
    $objWorkSheet->SetCellValue('B1', 'Registration Number');
    $objWorkSheet->SetCellValue('C1', 'PFC No');
    $objWorkSheet->SetCellValue('D1', 'Member Name');
    $objWorkSheet->SetCellValue('E1', 'Mobile No.');
    $objWorkSheet->SetCellValue('F1', 'Gender');
    $objWorkSheet->SetCellValue('G1', 'Age');
    $objWorkSheet->SetCellValue('H1', 'Registration Date');

    $objWorkSheet->getStyle("A1:H1")->getFont()->setBold(true);
    $objWorkSheet->getStyle("A1:H1")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

    $objWorkSheet->getColumnDimension('A')->setWidth(30.00);
    $objWorkSheet->getColumnDimension('B')->setWidth(12.00);
    $objWorkSheet->getColumnDimension('C')->setWidth(12.00);
    $objWorkSheet->getColumnDimension('D')->setWidth(40.00);
    $objWorkSheet->getColumnDimension('E')->setWidth(19.56);
    $objWorkSheet->getColumnDimension('F')->setWidth(12.00);
    $objWorkSheet->getColumnDimension('G')->setWidth(12.00);
    $objWorkSheet->getColumnDimension('H')->setWidth(15.00);
   
    $styleArray = array(
        'font' => array(
            'color' => array('rgb' => '000000'),
            'size' => 11,
            'name' => 'Calibri'
        ), 'fill' => array(
            'type' => PHPExcel_Style_Fill::FILL_SOLID,
            'color' => array('rgb' => 'F28A8C')
    ));
    $objWorkSheet->getStyle('A1:H1')->applyFromArray($styleArray);

    $rowCount = 2;
    foreach ($data as $list)
    {
        $objWorkSheet->SetCellValue('A' . $rowCount, $list->event_title);
        $objWorkSheet->SetCellValue('B' . $rowCount, $list->registration_no);
        $objWorkSheet->SetCellValue('C' . $rowCount, $list->pfc_no);
        $objWorkSheet->SetCellValue('D' . $rowCount, $list->name);
        $objWorkSheet->SetCellValue('E' . $rowCount, $list->mobile_no);
        $objWorkSheet->SetCellValue('F' . $rowCount, $list->gender);
        $objWorkSheet->SetCellValue('G' . $rowCount, $list->age);
        $objWorkSheet->SetCellValue('H' . $rowCount, $list->cdate);

        $objWorkSheet->setCellValueExplicit('E' . $rowCount, $list->mobile_no, PHPExcel_Cell_DataType::TYPE_STRING);

        $rowCount++;
    }

    $objWorkSheet->getStyle('A2:A' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('B2:B' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('C2:C' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('D2:D' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('E2:E' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('F2:F' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('G2:G' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('H2:H' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);

    $objWorkSheet->getStyle('A1:A' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('B1:B' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('C1:C' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('D1:D' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('E1:E' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('F1:F' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP); 
    $objWorkSheet->getStyle('G1:G' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP); 
    $objWorkSheet->getStyle('H1:H' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP); 

    $objWorkSheet->getStyle('A1:A' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('B1:B' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('C1:C' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('D1:D' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('E1:E' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('F1:F' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('G1:G' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('H1:H' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);

    $objPHPExcel->getActiveSheet()->setSelectedCell('A1');

    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment;filename="' . $file_name . '"');
    header('Cache-Control: max-age=0');

    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
    $objWriter->setPreCalculateFormulas(true);
    ob_clean();
    $objWriter->save('php://output');
}

function export_lucky_draws_excel_file($file_name, $title, $data)
{
    $CI = &get_instance();    
    $CI->load->library('excel');

    $objPHPExcel = new PHPExcel();
    $objPHPExcel->setActiveSheetIndex(0);

    $objWorkSheet = $objPHPExcel->getActiveSheet();
    $objPHPExcel->getActiveSheet()->setTitle($title);

    $objWorkSheet->SetCellValue('A1', 'Event Title');
    $objWorkSheet->SetCellValue('B1', 'From Registration No.');
    $objWorkSheet->SetCellValue('C1', 'To Registration No.');
    $objWorkSheet->SetCellValue('D1', 'Lucky Winner Details');
    $objWorkSheet->SetCellValue('E1', 'Date');

    $objWorkSheet->getStyle("A1:E1")->getFont()->setBold(true);
    $objWorkSheet->getStyle("A1:E1")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

    $objWorkSheet->getColumnDimension('A')->setWidth(30.00);
    $objWorkSheet->getColumnDimension('B')->setWidth(15.00);
    $objWorkSheet->getColumnDimension('C')->setWidth(15.00);
    $objWorkSheet->getColumnDimension('D')->setWidth(50.00);
    $objWorkSheet->getColumnDimension('E')->setWidth(15.00);
   
    $styleArray = array(
        'font' => array(
            'color' => array('rgb' => '000000'),
            'size' => 11,
            'name' => 'Calibri'
        ), 'fill' => array(
            'type' => PHPExcel_Style_Fill::FILL_SOLID,
            'color' => array('rgb' => 'F28A8C')
    ));
    $objWorkSheet->getStyle('A1:E1')->applyFromArray($styleArray);

    $rowCount = 2;
    foreach ($data as $list)
    {
        $objWorkSheet->SetCellValue('A' . $rowCount, $list->event_title);
        $objWorkSheet->SetCellValue('B' . $rowCount, $list->from_reg_no);
        $objWorkSheet->SetCellValue('C' . $rowCount, $list->to_reg_no);
        $objWorkSheet->SetCellValue('D' . $rowCount, str_replace("<br/>", PHP_EOL, $list->lucky_visitor_details));
        $objWorkSheet->SetCellValue('E' . $rowCount, $list->cdate);

        $rowCount++;
    }

    $objWorkSheet->getStyle('A2:A' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('B2:B' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('C2:C' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('D2:D' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
    $objWorkSheet->getStyle('E2:E' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);

    $objWorkSheet->getStyle('A1:A' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('B1:B' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('C1:C' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('D1:D' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
    $objWorkSheet->getStyle('E1:E' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);

    $objWorkSheet->getStyle('A1:A' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('B1:B' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('C1:C' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('D1:D' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
    $objWorkSheet->getStyle('E1:E' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);

    $objPHPExcel->getActiveSheet()->setSelectedCell('A1');

    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment;filename="' . $file_name . '"');
    header('Cache-Control: max-age=0');

    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
    $objWriter->setPreCalculateFormulas(true);
    ob_clean();
    $objWriter->save('php://output');
}

function get_ticket_html($member_details)
{
    $d_train_no = $d_train_name = $d_time = $d_coach_no = $d_seat_no = '';
    $a_train_no = $a_train_name = $a_time = $a_coach_no = $a_seat_no = '';

    if ($member_details->is_departure == 0)
    {
        $d_train_no = $member_details->d_train_no;
        $d_train_name = $member_details->d_train_name;
        $d_time = $member_details->d_time;
        $d_coach_no = $member_details->d_coach_no;
        $d_seat_no = $member_details->d_seat_no;
    }

    if ($member_details->is_arrival == 0)
    {
        $a_train_no = $member_details->a_train_no;
        $a_train_name = $member_details->a_train_name;
        $a_time = $member_details->a_time;
        $a_coach_no = $member_details->a_coach_no;
        $a_seat_no = $member_details->a_seat_no;
    }

    $set_html = '
    <div style="text-align: center;">
        <p>
            <span style="font-size: 25px;"><b>શ્રી ધાનેરા યુથ ફેડરેશન (મુંબઈ)</b></span><br/>
            <span style="font-size: 10px;">આયોજિત</span><br/>
            <span style="font-size: 18px;"><b>શ્રી અંતરીક્ષજી તીર્થ યાત્રા પ્રવાસ</b></span><br/>
            <span style="font-size: 15px;">યાત્રિક પાસ</span>
        </p>
    </div>
    <br/>
    <div class="col-md-12">
        <b>યાત્રિક નંબર:&nbsp;&nbsp;</b>
        <u>&nbsp;&nbsp;' . $member_details->registration_number . '&nbsp;&nbsp;</u>
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <b>યાત્રિક નું નામ:&nbsp;&nbsp;</b>
        <u>&nbsp;&nbsp;' . $member_details->member_name . '&nbsp;&nbsp;</u>
    </div>
    <br/>
    <div class="col-md-12">
        <b>PFC નંબર:&nbsp;&nbsp;</b>
        <u>&nbsp;&nbsp;' . $member_details->pfc_no . '&nbsp;&nbsp;</u>
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <b>ઉંમર:&nbsp;&nbsp;</b>
        <u>&nbsp;&nbsp;' . $member_details->age . '&nbsp;&nbsp;</u>
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <b>Gender:&nbsp;&nbsp;</b>
        <u>&nbsp;&nbsp;' . $member_details->gender . '&nbsp;&nbsp;</u>
    </div>
    <br/>
    <div style="text-align: center;font-size: 16px;"><b>ટ્રેન વિગત</b></div>
    <div class="col-md-12">
        <table class="table" width="100%" border="1" cellspacing="0" style="text-align: center;">
            <thead>
                <tr>
                    <th>Source</th>
                    <th>Destination</th> 
                    <th>ટ્રેન નંબર</th>
                    <th>ટ્રેન નું નામ</th>  
                    <th>સમય</th> 
                    <th>કોચ નંબર</th> 
                    <th>સીટ નંબર</th> 
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>મુંબઈ</td>
                    <td>અકોલા</td>
                    <td>' . $d_train_no . '</td>
                    <td>' . $d_train_name . '</td>
                    <td>' . $d_time . '</td>
                    <td>' . $d_coach_no . '</td>
                    <td>' . $d_seat_no . '</td>
                </tr>
                <tr>
                    <td>અકોલા</td>
                    <td>મુંબઈ</td>
                    <td>' . $a_train_no . '</td>
                    <td>' . $a_train_name . '</td>
                    <td>' . $a_time . '</td>
                    <td>' . $a_coach_no . '</td>
                    <td>' . $a_seat_no . '</td>
                </tr>
            </tbody>
        </table>
    </div>
    <br/>
    <div style="text-align: center;font-size: 16px;"><b>બસ વિગત</b></div>
    <div class="col-md-12">
        <table class="table" width="100%" border="1" cellspacing="0" style="text-align: center;">
            <thead>
                <tr>
                    <th>Source</th>
                    <th>Destination</th> 
                    <th>બસ નંબર</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>અકોલા</td>
                    <td>અંતરીક્ષજી</td>
                    <td>' . $member_details->d_bus_no . '</td>
                </tr>
                <tr>
                    <td>અંતરીક્ષજી</td>
                    <td>અકોલા</td>
                    <td>' . $member_details->a_bus_no . '</td>
                </tr>
            </tbody>
        </table>
    </div>
    <br/>
    <div class="col-md-12">
        <b>ધર્મશાળા વિંગ નંબર:&nbsp;&nbsp;</b>
        <u>&nbsp;&nbsp;' . $member_details->dharmshala_name . '&nbsp;&nbsp;</u>
        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <b>રૂમ નંબર:&nbsp;&nbsp;</b>
        <u>&nbsp;&nbsp;' . $member_details->room_no . '&nbsp;&nbsp;</u>
    </div>
    <br/>
    <p>
    <b>નિયમો તથા સૂચનાઓ:</b><br/><br/>
૧. યાત્રિકે પોતાના ટ્રેનના સમયના એક કલાક પહેલા CSTM સ્ટેશને હાજર થવું. CSTM સ્ટેશને અમારા કાર્યકર્તા ને મળીને આપના પરિવાર ના સભ્યો ની નોંધ કરાવવી.<br/>
૨. સર્વે યાત્રીકોને CSTM સ્ટેશને થી જ ટ્રેન માં બેસવું. દાદર અથવા થાણા થી ટ્રેનમાં બેસવાનો આગ્રહ રાખવો નહીં.<br/>
૩. ટ્રેન માટે બેડિંગ તથા ઠંડી થી સંરક્ષણ માટે જરૂરિયાત મુજબ પુરતી વ્યવસ્થા રાખશો.<br/>
૪. અકોલા મુકામે ટ્રેન માંથી ઉતરીને તુરંત જ બસ પાર્કિંગમાં પહોંચી પોતાની બસમાં બેસી જવા વિનંતી.<br/>
૫. અંતરીક્ષજી પહોંચીને પોતાની જ રૂમમાં પોતાનો સમાન ગોઠવવો. આપના સહ-યાત્રિકને આપના થકી કોઈ પણ તકલીફ ન પહોંચે તેની કાળજી લેવા વિનંતી.<br/>
૬. સંસ્થા દ્વારા ગોઠવાયેલ દરેક કાર્યક્રમમાં આપની સમયસર હાજરી અપેક્ષિત છે.<br/>
૭. કોઈપણ આગોતરી જાણકારી વગર કાર્યક્રમમાં ફેરફાર, યાત્રિકની ટ્રેન/બસ/ધર્મશાળા એલોટમેન્ટ સુવિધામાં ફેરફાર કરવાનો હક સંસ્થાને રહેશે.<br/>
૮. ટ્રેન માં આપને જો lower berth એલોટ થઇ હોય અને આપના કોચમાં કોઈ વડીલને ઉપરની berth એલોટ થઇ હોય તો તેમને નીચેની berth આપશો તેવી અમો આપ તત્ત્પર અર્હેશો તેવી અમો આપને વિનંતી કરીએ છીએ.<br/>
૯. આપને તા. ૨૫-૨-૨૦૨૩ અને તા. ૨૬-૨-૨૦૨૩ ના રોજ એકાસણા-બેસણા કરવાની ભાવના હોય તો શ્રી રાજેશ કમાલીયા નો ૯૩૨૨૨૭૩૫૦૮ પર સંપર્ક કરવા વિનંતી.<br/>
૧૦. ટ્રેન ટિકિટ વિષે કોઈ પણ પૃચ્છા કરવી હોય તો અમારા ટ્રેન કાર્યકર્તા નો સંપર્ક કરવા વિનંતી.
ટ્રેન નંબર ૧૨૧૦૫-૧૨૧૦૬ – રાજેશ કમાલીયા – ૯૩૨૨૨૭૩૫૦૮
ટ્રેન નંબર ૧૨૧૧૧-૧૨૧૧૨ – સંજય વારૈયા – ૮૦૮૦૯૯૮૩૮૩
ટ્રેન નંબર ૧૨૮૦૯-૧૨૧૫૨ – લલિત શિરોઇઆ – ૭૭૧૫૯૬૦૯૯૦<br/>
૧૧. ટ્રેન માં આપને જે સીટ ફાળવી છે તે જ સીટ પર બેસવા માટે વિનંતી છે. અંદરો અંદર સીટ અદલાબદલી (ફક્ત વડીલની સુવિધા માટે સિવાય) ન કરવા વિનંતી. આપની ટિકિટ અમો ચેક કરાવીશું. TC સાથે કોઈપણ પ્રકારની રકઝક માં ઉતરવું નહીં.<br/>
૧૨. ધર્મશાળામાં આપની સાથે અન્ય પરિવાર હોય તો તેમને અસુવીધાનું કારણ બનવું નહીં તેવી વિનંતી છે. ખાસ કરીને રૂમને લોક કરવા બાબતે ધ્યાન આપવું.<br/>
૧૩. આપની સગવડતા જાળવવા અમો કટિબદ્ધ છીએ. આપને ઉત્તમ સેવા પ્રદાન કરી શકીએ તે માટે જણાવેલ સૂચનોને ધ્યાનમાં લેશો અને નિયમોનું ચુસ્તપણે પાલન કરશો તેવી નમ્ર વિનંતી છે.
    </p>
    ';

    return $set_html;
}

function export_ticket_pfc($file_name, $data)
{
    $CI = &get_instance();

    $html = 
    '<META HTTP-EQUIV=\"content-type\" CONTENT=\"text/html;\">
    <html>
    <body style="line-height: 1.25em;">';

    $cnt = 0;
    foreach ($data as $list) 
    {
        if ($cnt > 0)
            $html .= '<div style="page-break-before:always;">';
        else
            $html .= '<div>';

        $is_guest = 0;
        if ($list->is_confirm == 2)
            $is_guest = 1;

        $html .= get_ticket_html($list);

        $cnt++;

        $html .= '</div>';
    }

    $html .= 
    '</body>
    </html>';

    download_pdf_file($html, $file_name, 'F');

    return $file_name;
}

function export_ticket($file_name, $member_details)
{
    $html = 
    '<META HTTP-EQUIV=\"content-type\" CONTENT=\"text/html;\">
    <html>
    <body style="line-height: 1.25em;">
    <div>';
    
    $html .= get_ticket_html($member_details);

    $html .= 
    '</div>
    </body>
    </html>';

    download_pdf_file($html, $file_name, 'F');

    return $file_name;
}

function download_pdf_file($html_data, $file_name, $save_mode = 'D', $settings = [])
{
    $CI = &get_instance();
    $CI->load->library('M_pdf');

    $mpdf = new \Mpdf\Mpdf($settings);    

    $mpdf->autoScriptToLang = true;
    $mpdf->autoLangToFont = true;
    
    $mpdf->WriteHTML($html_data);

    $mpdf->Output($file_name, $save_mode);
}
