<?php

class Cron_Model extends Core_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    public function get_all_loan_pfcs()
    {
        $query = "SELECT pfc_no
                                FROM tbl_sahyog_loan where pfc_no < 10000";
        return parent::executeQuery($query);
    }

    public function get_all_registered_pfc()
    {
        $query = "SELECT pfc_no FROM tbl_requests WHERE pfc_no < 10000 GROUP BY pfc_no 
                                UNION DISTINCT SELECT pfc_no FROM tbl_nopfc_sahyog_users WHERE pfc_no IS NOT NULL 
                                UNION DISTINCT SELECT pfc_no FROM tbl_post_ad 
                                UNION DISTINCT SELECT pfc_no FROM tbl_education_requests
                                UNION DISTINCT SELECT pfc_no FROM tbl_hostel_requests
                                UNION DISTINCT SELECT pfc_no FROM tbl_sahyog_loan
                                UNION DISTINCT SELECT pfc_no FROM tbl_jobs";
        return parent::executeQuery($query);
    }

    /*public function get_registered_pfcs()
    {
        $query = " SELECT pfc_no FROM tbl_registered_pfc_nos";
        return parent::executeQuery($query);
    }

    function get_family_details($pfc)
    {

        $url = "http://landmarkunity.com/landmarkdata.asmx/GetPFCDetails?UserName=hiteshsavani&APIKey=45c2ef76-618a-4066-b694-823883541af7&PFC=" . $pfc;
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_URL, $url);
        $result = curl_exec($ch);

        $xml = (array) simplexml_load_string($result) or die("Error: Cannot create object");
        $res = $xml[0];

        $response = json_decode($res, true);
        return $response;
    }*/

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

    function master_api_pfc_details($pfc_no)
    {
        $query = "SELECT pfc_no FROM master_pfc_details WHERE is_exists = 1 AND pfc_no = " . $pfc_no;
        return parent::executeQuery($query, TRUE);
    }

    function master_api_family_members($pfc_no, $first_name, $middle_name, $last_name)
    {
        $query = "SELECT id FROM master_family_details WHERE pfc_no = " . $pfc_no . " AND first_name LIKE'%" . $first_name . "%' AND middle_name LIKE '%" . $middle_name . "%' AND family_surname LIKE '%" . $last_name . "%' ";
        return parent::executeQuery($query, TRUE);
    }

    function master_api_mobile_no($pfc_no, $mobile_no)
    {
        $query = "SELECT id FROM master_pfc_mobile_no WHERE pfc_no = " . $pfc_no . " AND mobile_no LIKE'%" . $mobile_no . "%' ";
        return parent::executeQuery($query, TRUE);
    }

    function master_api_emails($pfc_no, $email_address)
    {
        $query = "SELECT id FROM master_pfc_emails WHERE pfc_no = " . $pfc_no . " AND email_address LIKE'%" . $email_address . "%' ";
        return parent::executeQuery($query, TRUE);
    }

    function get_sahyog_requests_pfc()
    {
        $query = "SELECT id,pfc_no
                                FROM tbl_requests
                                WHERE pfc_no < 10000 GROUP BY pfc_no";
        return parent::executeQuery($query);
    }

    function check_member_name($pfc_no, $member_name)
    {
        $query = "SELECT id, request_id FROM tbl_requests_members WHERE pfc_no = " . $pfc_no . " AND member_name LIKE'%" . $member_name . "%' ";
        return parent::executeQuery($query, TRUE);
    }

    function check_member_exists($pfc_no, $member_id)
    {
        $query = "SELECT id, request_id FROM tbl_requests_members WHERE pfc_no = " . $pfc_no . " AND member_id =" . $member_id;
        return parent::executeQuery($query, TRUE);
    }

    function get_temp_news()
    {
        $query = " SELECT * FROM tmp_news";
        return parent::executeQuery($query);
    }

    function get_requests()
    {
        $query = "select pfc_no, member_id, category_id, `status`, created_by, created_date from tbl_requests_members_category where status = 0";
        return parent::executeQuery($query);
    }

    public function get_family_heads()
    {
        //$query = "select pfc_no, concat(first_name,' ',middle_name,' ',family_surname) as member_name from master_api_family_members where relation_with_head = 'self'";
        $query = " select name as member_name FROM tbl_nopfc_sahyog_users";
        return parent::executeQuery($query);
    }

    /* DATE ADDED ON 21 SEP */

    /*public function check_registered_pfc($pfc_no)
    {
        $query = "SELECT pfc_no FROM tbl_registered_pfc_nos WHERE pfc_no = " . $pfc_no;
        $data = parent::executeQuery($query, true);
        if (!empty($data))
        {
            return $data->pfc_no;
        }
        else
        {
            return 0;
        }
    }*/

    function master_pfc_details($pfc_no)
    {
        $query = "SELECT pfc_no FROM master_pfc_details WHERE is_exists = 1 AND pfc_no = " . $pfc_no;
        return parent::executeQuery($query, TRUE);
    }

    function master_family_details($pfc_no, $first_name, $middle_name, $last_name)
    {
        $query = "SELECT id FROM master_family_details WHERE pfc_no = " . $pfc_no . " AND first_name LIKE'%" . $first_name . "%' AND middle_name LIKE '%" . $middle_name . "%' AND family_surname LIKE '%" . $last_name . "%' ";
        return parent::executeQuery($query, TRUE);
    }

    function master_mobile_no($pfc_no, $mobile_no)
    {
        $query = "SELECT id FROM master_pfc_mobile_no WHERE pfc_no = " . $pfc_no . " AND mobile_no LIKE'%" . $mobile_no . "%' ";
        return parent::executeQuery($query, TRUE);
    }

    function master_emails($pfc_no, $email_address)
    {
        $query = "SELECT id FROM master_pfc_emails WHERE pfc_no = " . $pfc_no . " AND email_address LIKE'%" . $email_address . "%' ";
        return parent::executeQuery($query, TRUE);
    }

    public function get_request_members()
    {
        $query = "SELECT id, pfc_no, member_name FROM tbl_requests_members";
        return parent::executeQuery($query);
    }

    public function get_request_members_medical()
    {
        $query = "SELECT id, pfc_no, member_id, member_name FROM tbl_medical_requests";
        return parent::executeQuery($query);
    }

    public function get_request_members_medical_insurance()
    {
        $query = "SELECT id, pfc_no, member_id, member_name FROM tbl_medical_insurance";
        return parent::executeQuery($query);
    }

    public function get_request_members_education()
    {
        $query = "SELECT id, pfc_no, applicant_name as member_name FROM tbl_education_requests";
        return parent::executeQuery($query);
    }

    public function get_request_members_hostel()
    {
        $query = "SELECT id, pfc_no, name as member_name FROM tbl_hostel_requests";
        return parent::executeQuery($query);
    }

    public function get_request_members_loan()
    {
        $query = "SELECT id, pfc_no, applicant_name as member_name FROM tbl_sahyog_loan";
        return parent::executeQuery($query);
    }

    public function get_request_members_jobs()
    {
        $query = "SELECT id, pfc_no, name as member_name FROM tbl_jobs";
        return parent::executeQuery($query);
    }

    public function get_member_id_from_app($member_name, $pfc_no)
    {
        if ($pfc_no < 10000)
        {
            $query = " SELECT id FROM master_family_details WHERE CONCAT(first_name,' ',family_surname) = '" . $member_name . "' AND pfc_no  = " . $pfc_no;
        }
        else
        {
            $query = "SELECT id FROM tbl_nopfc_sahyog_members WHERE name = '" . $member_name . "' AND non_pfc_no = " . $pfc_no;
        }
        $data = parent::executeQuery($query, true);
        if (empty($data))
        {
            return 0;
        }
        else
        {
            return $data->id;
        }
    }

    public function get_member_id($member_name, $pfc_no)
    {
        if ($pfc_no < 10000)
        {
            $query = " SELECT id FROM master_family_details WHERE CONCAT(first_name,' ',middle_name,' ',family_surname) = '" . $member_name . "' AND pfc_no  = " . $pfc_no;
        }
        else
        {
            $query = "SELECT id FROM tbl_nopfc_sahyog_members WHERE name = '" . $member_name . "' AND non_pfc_no = " . $pfc_no;
        }
        $data = parent::executeQuery($query, true);
        if (empty($data))
        {
            return 0;
        }
        else
        {
            return $data->id;
        }
    }

    public function get_member_name($member_id, $pfc_no)
    {
        if ($pfc_no < 10000)
        {
            $query = " SELECT CONCAT(first_name,' ',middle_name,' ',family_surname) as member_name FROM master_family_details WHERE id = " . $member_id . " AND pfc_no  = " . $pfc_no;
        }
        else
        {
            $query = "SELECT name as member_name FROM tbl_nopfc_sahyog_members WHERE id = " . $member_id . " AND non_pfc_no = " . $pfc_no;
        }
        $data = parent::executeQuery($query, true);
        if (empty($data))
        {
            return 0;
        }
        else
        {
            return $data->member_name;
        }
    }

    public function get_member_name_old($member_id, $pfc_no)
    {
        if ($pfc_no < 10000)
        {
            $query = " SELECT CONCAT(first_name,' ',middle_name,' ',family_surname) as member_name FROM master_family_details_01_05 WHERE id = " . $member_id . " AND pfc_no  = " . $pfc_no;
        }
        else
        {
            $query = "SELECT name as member_name FROM tbl_nopfc_sahyog_members WHERE id = " . $member_id . " AND non_pfc_no = " . $pfc_no;
        }
        $data = parent::executeQuery($query, true);
        if (empty($data))
        {
            return 0;
        }
        else
        {
            return $data->member_name;
        }
    }

    public function get_member_exists($member_id, $pfc_no)
    {
        if ($pfc_no < 10000)
        {
            $query = " SELECT is_exists FROM master_family_details WHERE id = '" . $member_id . "' AND pfc_no  = " . $pfc_no;
        }
        else
        {
            return 1;
        }
        $data = parent::executeQuery($query, true);
        if (empty($data))
        {
            return 0;
        }
        else
        {
            return $data->is_exists;
        }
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

    public function get_scheduled_individual_sms()
    {
        $current_datetime = date('Y-m-d H:i');

        $query = "select sp.id, sp.template_id, sp.pfc_numbers, sp.message
                    FROM tbl_sent_individual_sms sp
                    WHERE sp.scheduled_at IS NOT NULL AND sp.sent_date IS NULL AND sp.scheduled_at <= '" . $current_datetime . "'";

        return parent::executeQuery($query);
    }

    public function get_scheduled_pfc_sms()
    {
        $current_datetime = date('Y-m-d H:i');

        $query = "select sp.id, sp.template_id, sp.pfc_group_id, sp.pfc_numbers, sp.message
                    FROM tbl_sent_pfc_sms sp
                    WHERE sp.scheduled_at IS NOT NULL AND sp.sent_date IS NULL AND sp.scheduled_at <= '" . $current_datetime . "'";

        return parent::executeQuery($query);
    }

    public function get_scheduled_group_sms()
    {
        $current_datetime = date('Y-m-d H:i');

        $query = "select sp.id, sp.template_id, sp.group_names, sp.message
                    FROM tbl_sent_group_sms sp
                    WHERE sp.scheduled_at IS NOT NULL AND sp.sent_date IS NULL AND sp.scheduled_at <= '" . $current_datetime . "'";

        return parent::executeQuery($query);
    }
}
