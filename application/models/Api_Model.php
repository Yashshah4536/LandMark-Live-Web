<?php

class Api_Model extends Core_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    /*public function get_otp_template()
    {
        $query = "select mt.id, ms.sender_id as sender_id, CONCAT('http://login.shortmsgservice.com/api/sendhttp.php?authkey=', ms.auth_key) as api_url, ms.route, ms.country, ms.pe_id, 
                    mt.template_id, mt.template_name, mt.template
                    FROM master_tbl_sms_templates mt
                    LEFT JOIN master_tbl_sms_sender ms ON mt.sender_id = ms.id
                    WHERE mt.template_name = '" . SMS_OTP . "'";

        return parent::executeQuery($query, true);
    }*/

    public function get_otp($mobile_no, $current_date = '')
    {
        $query = "SELECT id, mobile_no, email, otp
                    FROM tbl_tmp_otp
                    WHERE mobile_no = '" . $mobile_no . "'";

        if ($current_date != '')
        {
            $query .= " AND created_date >= DATE_SUB('" . $current_date . "', INTERVAL 5 MINUTE)";
        }

        return parent::executeQuery($query, TRUE);
    }

    public function device_exists($id)
    {
        $query = "SELECT id FROM tbl_devices WHERE device_id = '" . $id . "'";
        return parent::executeQuery($query, true);
    }

    public function get_nonpfc_no($mobile_no)
    {
        $query = "SELECT non_pfc_no FROM tbl_nopfc_sahyog_users WHERE mobile_no LIKE '%" . $mobile_no . "%' ";
        return parent::executeQuery($query);
    }

    public function get_sahyog_request($request_id)
    {
        $query = "SELECT r.id, r.pfc_no, r.vendor_id, r.status, r.remarks, 
                    IFNULL(DATE_FORMAT(r.application_date, '%d/%m/%Y'), '') as application_date,
                    IFNULL(DATE_FORMAT(r.renewal_date, '%d/%m/%Y'), '') as renewal_date,
                    IFNULL(DATE_FORMAT(r.closed_date, '%d/%m/%Y'), '') as closed_date,
                    IFNULL(DATE_FORMAT(r.created_date, '%d/%m/%Y'), '') as created_date
                    FROM tbl_sahyog_requests r
                    WHERE r.id = " . $request_id;

        return parent::executeQuery($query, true);
    }

    public function get_sahyog_requests($pfc_no)
    {
        $query = "SELECT r.id, r.pfc_no, r.vendor_id, v.name as vendor_name, r.status as actual_status,
                    CASE 
                        WHEN r.status = 0 THEN
                            'Pending'
                        WHEN r.status = 1 THEN
                            'Approved'
                        WHEN r.status = 2 THEN
                            'Rejected'
                        WHEN r.status = 3 THEN
                            'Closed'
                        WHEN r.status = 4 THEN
                            'Not Renewed'
                        WHEN r.status = 5 THEN
                            'Renewed'
                        ELSE
                            ''
                    END as status,
                    CASE WHEN r.status = 0 OR r.status = 1 THEN
                        CASE WHEN DATEDIFF(r.renewal_date, CURDATE()) <= 30 THEN
                            1
                        ELSE
                            0
                        END
                    ELSE
                        0
                    END as renewal_show, 
                    CASE WHEN r.pfc_no < 10000 THEN
                        (SELECT CONCAT(address1,' ', address2,' ', address3) as address FROM master_pfc_details WHERE pfc_no = r.pfc_no AND is_exists = 1)
                    ELSE
                        (SELECT address FROM tbl_nopfc_sahyog_users WHERE non_pfc_no = r.pfc_no)
                    END as address,
                    UPPER((select CONCAT('Bank Name: ',bank_name,' \n Account Name: ',account_name, ' \nAccount No: ', account_no, ' \nBranch Name: ', branch_name, ' \nIFCSC Code: ',ifsc_code) from tbl_sahyog_request_bank_details WHERE request_id = r.id and is_exists = 1)) as bank_details,
                    CASE WHEN r.pfc_no < 10000 THEN
                        (SELECT CONCAT(first_name, ' ', middle_name, ' ', family_surname) from master_family_details WHERE id = r.created_by)
                    ELSE
                        (SELECT name from tbl_nopfc_sahyog_members WHERE id = r.created_by)
                    END as created_by,
                    CASE WHEN r.pfc_no < 10000 THEN
                        (SELECT CONCAT(first_name, ' ', middle_name, ' ', family_surname) from master_family_details WHERE id = r.updated_by)
                    ELSE
                        (SELECT name from tbl_nopfc_sahyog_members WHERE id = r.updated_by)
                    END as updated_by,
                    IFNULL(DATE_FORMAT(r.created_date, '%d/%m/%Y'), '') AS created_date,
                    IFNULL(DATE_FORMAT(r.approved_date, '%d/%m/%Y'), '') AS approved_date,
                    IFNULL(DATE_FORMAT(r.updated_date, '%d/%m/%Y'), '') AS updated_date,
                    IFNULL(DATE_FORMAT(r.application_date, '%d/%m/%Y'), '') AS application_date,
                    IFNULL(DATE_FORMAT(r.renewal_date, '%d/%m/%Y'), '') AS renewal_date,
                    IFNULL(DATE_FORMAT(r.closed_date, '%d/%m/%Y'), '') as closed_date
                    FROM tbl_sahyog_requests r
                    LEFT JOIN master_tbl_vendors v ON v.id = r.vendor_id
                    WHERE r.pfc_no = " . $pfc_no;

        return parent::executeQuery($query);
    }

    public function get_sahyog_request_members_details($request_id)
    {
        $query = "SELECT id, request_id, member_id, category_id,
                    DATE_FORMAT(created_date, '%d/%m/%Y') AS cdate
                    FROM tbl_sahyog_request_members
                    WHERE status = 1 AND request_id = " . $request_id;

        return parent::executeQuery($query);
    }

    public function get_sahyog_request_members($request_id)
    {
        $query = "SELECT rm.id, rm.request_id, rm.pfc_no, rm.member_id,
                    CASE WHEN rm.pfc_no < 10000 THEN
                        (SELECT CONCAT(first_name, ' ', middle_name, ' ', family_surname) from master_family_details WHERE id = rm.member_id)
                    ELSE
                        (SELECT name from tbl_nopfc_sahyog_members WHERE id = rm.member_id)
                    END as member_name
                    FROM tbl_sahyog_request_members rm
                    WHERE rm.request_id = " . $request_id . " GROUP BY rm.member_id";

        return parent::executeQuery($query);
    }

    public function get_sahyog_request_member_categories($request_id, $member_id)
    {
        $query = "SELECT rm.id, rm.request_id, rm.pfc_no, 
                    rm.category_id, c.name as category_name, rm.status as actual_status,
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
                    IFNULL(DATE_FORMAT(rm.application_date, '%d/%m/%Y'), '') AS application_date,
                    IFNULL(DATE_FORMAT(rm.created_date, '%d/%m/%Y'), '') AS created_date,
                    IFNULL(DATE_FORMAT(rm.approved_date, '%d/%m/%Y'), '') AS approved_date,
                    IFNULL(DATE_FORMAT(rm.closed_date, '%d/%m/%Y'), '') AS closed_date
                    FROM tbl_sahyog_request_members rm
                    LEFT JOIN master_tbl_category c ON c.id = rm.category_id
                    WHERE rm.request_id = " . $request_id . " AND rm.member_id = " . $member_id . " ORDER BY rm.status ASC";

        return parent::executeQuery($query);
    }

    public function get_sahyog_request_bank_details($request_id)
    {
        $query = "SELECT id, request_id, pfc_no, bank_name, branch_name, ifsc_code, account_name, account_no, 
                    cheque_file_name, is_exists,
                    IFNULL(DATE_FORMAT(created_date, '%d/%m/%Y'), '') AS created_date,
                    IFNULL(DATE_FORMAT(updated_date, '%d/%m/%Y'), '') AS updated_date
                    FROM tbl_sahyog_request_bank_details 
                    WHERE is_exists = 1 AND request_id = " . $request_id;

        return parent::executeQuery($query, true);
    }

    public function get_sahyog_pfc_bank_details($pfc_no)
    {
        $query = "SELECT id, request_id, pfc_no, bank_name, branch_name, ifsc_code, account_name, account_no, 
                    cheque_file_name, is_exists,
                    IFNULL(DATE_FORMAT(created_date, '%d/%m/%Y'), '') AS created_date,
                    IFNULL(DATE_FORMAT(updated_date, '%d/%m/%Y'), '') AS updated_date
                    FROM tbl_sahyog_request_bank_details 
                    WHERE is_exists = 1 AND pfc_no = " . $pfc_no;

        return parent::executeQuery($query, true);
    }

    public function get_sahyog_request_member($request_id, $member_id, $category_id)
    {
        $query = "SELECT id, request_id, member_id, category_id, status 
                    FROM tbl_sahyog_request_members 
                    WHERE (status = 0 OR status = 1) AND request_id = " . $request_id . " AND member_id = " . $member_id . " AND category_id = " . $category_id;

        return parent::executeQuery($query, true);
    }

    public function get_sahyog_bank_details($request_id, $bank)
    {
        $query = "SELECT * FROM tbl_sahyog_request_bank_details WHERE request_id = " . $request_id . 
        " AND bank_name = '" . $bank->bank_name . "'" .
        " AND branch_name = '" . $bank->branch_name . "'" .
        " AND account_name = '" . $bank->account_name . "'" . 
        " AND account_no = '" . $bank->account_no . "'" .
        " AND ifsc_code = '" . $bank->ifsc_code . "'";
        return parent::executeQuery($query, TRUE);
    }

    public function get_request($pfc_no)
    {
        $query = "SELECT id, pfc_no, description as des, case when status=0 then 'Pending' when status = 1 then 'Approved' else '' end as request_status, created_date as cdate  FROM tbl_requests WHERE pfc_no = " . $pfc_no;
        return parent::executeQuery($query, true);
    }

    public function get_request_list($pfc_no)
    {
        $query = "SELECT id, pfc_no, description as des, case when status=0 then 'Pending' when status = 1 then 'Approved' else '' end as request_status, created_date as cdate  FROM tbl_requests WHERE pfc_no = " . $pfc_no . " ORDER BY id DESC";
        return parent::executeQuery($query);
    }

    public function get_request_files($request_id)
    {
        $query = "SELECT id as fid, file_name as fname, extension as ext, file_string as fstr FROM tbl_requests_files WHERE request_id = " . $request_id;
        return parent::executeQuery($query);
    }

    public function get_request_member($member_id)
    {
        $query = "SELECT r.id, r.request_id, r.pfc_no, r.member_id, r.member_name, r.is_exists, r.is_deleted 
                FROM tbl_requests_members r WHERE r.member_id = " . $member_id;
        
        return parent::executeQuery($query, true);
    }

    public function get_request_members($request_id)
    {
        $query = "SELECT r.id as mid,  r.member_id, (CASE when r.pfc_no < 10000 then CONCAT(fd.first_name,' ',fd.middle_name,' ', fd.family_surname) ELSE nsm.name END) as mname ,
                 case when r.is_deleted = 0 then 'false' else 'true' end as is_deleted, IFNULL(r.remarks,'') as remarks  
                FROM tbl_requests_members r 
                LEFT JOIN master_family_details fd  ON fd.id = r.member_id AND r.pfc_no < 10000
                LEFT JOIN tbl_nopfc_sahyog_members  nsm ON nsm.id = r.member_id AND r.pfc_no > 10000 WHERE r.request_id = " . $request_id . " AND r.is_exists = 1 ";
        return parent::executeQuery($query);
    }

    public function get_request_categrories($member_id)
    {
        $query = "SELECT tc.id as cid, tc.name AS cname,  c.created_date as cdate,
                                case when c.is_deleted = 0 then 'false' else 'true' end as is_deleted, 
                                case when c.status=0 && c.is_deleted = 0 then 'Pending' 
                                        when c.status = 1 then 'Approved' 
                                        when c.status = 0 && c.is_deleted = 1 then 'Open' 
                                        when c.status = 4 then 'Closed' 
                                        else '' end as request_status, IFNULL(remarks,'') as remarks,
                                        DATE_FORMAT(c.created_date, '%d/%m/%Y %H:%i %p') as  created_date
                    FROM tbl_requests_members_category c JOIN master_tbl_category tc ON c.category_id = tc.id WHERE c.member_id = " . $member_id . " ORDER BY c.created_date ";
        return parent::executeQuery($query);
    }

    public function get_disapproved_categories($member_id)
    {
        $query = "SELECT tc.id as cid, tc.name AS cname,  c.created_date, 
                                case when c.is_deleted = 0 then 'false' else 'true' end as is_deleted, 
                                case when c.status=0 && c.is_deleted = 0 then 'Pending' when c.status = 1 then 'Approved' when c.status=2 then 'Disapproved' when c.status=0 && c.is_deleted = 1 then 'Open' else '' end as request_status, IFNULL(remarks,'') as remarks,
                                DATE_FORMAT(c.created_date, '%d/%m/%Y %H:%i %p') as cdate
                    FROM tbl_requests_members_category_log c JOIN master_tbl_category tc ON c.category_id = tc.id WHERE c.member_id = " . $member_id . " ORDER BY c.created_date ";
        return parent::executeQuery($query);
    }

    public function get_deleted_member_ids($pfc_no)
    {
        $query = "SELECT group_concat(id) as ids FROM tbl_requests_members WHERE is_exists = 0 AND pfc_no = " . $pfc_no;
        return parent::executeQuery($query, true);
    }

    public function delete_requests_category($member_ids)
    {
        $query = "UPDATE tbl_requests_members_category SET is_deleted = 1 WHERE member_id IN (" . $member_ids . ")";
        $this->db->query($query);
    }

    public function delete_requests_members($member_ids)
    {
        $query = "UPDATE tbl_requests_members SET is_deleted = 1 WHERE id IN (" . $member_ids . ")";
        $this->db->query($query);
    }

    public function check_sahyog_requests($pfc_no)
    {
        $query = "SELECT id, created_date as cdate FROM tbl_requests_members_category WHERE pfc_no = " . $pfc_no;
        return parent::executeQuery($query, true);
    }

    public function check_requests($pfc_no)
    {
        $query = "SELECT id, created_date as cdate FROM tbl_requests WHERE pfc_no = " . $pfc_no;
        return parent::executeQuery($query, true);
    }

    public function check_mname($mname, $pfc_no)
    {
        $query = "select id from tbl_requests_members where member_id= " . $mname . " AND pfc_no = '" . $pfc_no . "'";
        return parent::executeQuery($query, true);
    }

    public function check_member_category($member_id, $category_id)
    {
        $query = "SELECT id, status, is_deleted FROM tbl_requests_members_category WHERE member_id = " . $member_id . " AND category_id = " . $category_id;

        return parent::executeQuery($query, true);
    }

    public function get_bank_details($pfc_no, $is_exists = -1)
    {
        $query = "SELECT b.id, b.pfc_no, b.is_exists, b.category_id, b.bank, b.account_name, b.account_no, b.branch_name, b.ifsc_code, b.file_name, b.extension, tc.name as cateory_name 
                            FROM tbl_member_bank_details b
                            JOIN  master_tbl_category tc ON b.category_id = tc.id";
        $where = " WHERE b.pfc_no = " . $pfc_no;
        if ($is_exists != -1)
        {
            $where .= " AND b.is_exists = " . $is_exists;
        }

        $query = $query . $where;

        return parent::executeQuery($query);
    }

    public function get_categories($module)
    {
        $query = "SELECT id, name, parent_id FROM master_tbl_category WHERE module = " . $module . " AND is_deleted = 0 order by sort_order";
        return parent::executeQuery($query);
    }

    public function get_category($id)
    {
        $query = "SELECT id, name, parent_id FROM master_tbl_category WHERE id = " . $id . " AND is_deleted = 0 order by sort_order";
        return parent::executeQuery($query, true);
    }

    public function get_professions()
    {
        $query = "SELECT id, name FROM master_tbl_profession WHERE is_deleted = 0 order by sort_order";
        return parent::executeQuery($query);
    }

    public function get_events()
    {
        $query = "SELECT id, name FROM master_tbl_events";
        return parent::executeQuery($query);
    }

    public function get_newsgroups()
    {
        $query = "select ng.id as newsGroupId, ng.name as newsGroupName, ng.text_color as textcolor, ng.icon_name,  DATE_FORMAT(ng.created_date,'%Y-%m-%d') as created
                                    from tbl_news a  
                                inner join
                                (select group_id, max(id) as maxid from tbl_news group by group_id) b
                                on a.id = b.maxid
                                LEFT JOIN tbl_news_group ng ON ng.id = a.group_id 
                                where ng.is_deleted = 0
                                order by b.maxid desc";
        return parent::executeQuery($query);
    }

    public function get_temp_news()
    {
        $query = "select * from tmp_news where id = 285";
        return parent::executeQuery($query);
    }

    public function get_news($gid, $start, $limit)
    {
        $query = "SELECT n.id  as newsId, '' as fileUpload, u.name as postBy, n.group_id AS newsGroupId, n.type_id AS tid, 
                                n.template_id as templateId, t.name AS postType, g.name AS newsGroupName, g.text_color, n.content as description, 
                                IFNULL(n.file_name,'') as fileUpload,
                                DATE_FORMAT(n.created_date,'%d-%m-%Y %h:%i %p IST') as postTime, DATE_FORMAT(n.created_date, '%d/%m/%Y') AS cdate
                                FROM tbl_news n
                                JOIN tbl_news_group g ON g.id = n.group_id
                                JOIN master_tbl_content_type t ON t.id = n.type_id 
                                JOIN master_tbl_users u on u.id = n.user_id  ";
        $where = " WHERE n.is_deleted = 0 AND g.is_deleted = 0  ";
        if ($gid <> 0)
        {
            $where .= " AND n.group_id = " . $gid;
        }
        else
        {
            $where .= " AND (select count(*) from tbl_news as b where b.group_id = n.group_id and b.created_date >= n.created_date) <= 50 ";
        }

        $query = $query . $where . " ORDER BY n.created_date DESC LIMIT " . $start . ", " . $limit;
        return parent::executeQuery($query);
    }

    public function check_bank($pfc_no, $category_id)
    {
        $query = "SELECT id FROM tbl_member_bank_details WHERE pfc_no = " . $pfc_no . " AND category_id = " . $category_id;
        return parent::executeQuery($query, TRUE);
    }

    public function check_bank_details($pfc_no, $bank)
    {
        $query = "SELECT id, is_exists FROM tbl_member_bank_details WHERE pfc_no = " . $pfc_no . 
        " AND bank = '" . $bank->bank . "'" .
        " AND branch_name = '" . $bank->branch_name . "'" .
        " AND account_name = '" . $bank->account_name . "'" . 
        " AND account_no = '" . $bank->account_no . "'" .
        " AND ifsc_code = '" . $bank->ifsc_code . "'";
        return parent::executeQuery($query, TRUE);
    }

    public function get_non_pfc_user_details($non_pfc_no)
    {
        $query = "SELECT id, non_pfc_no, pfc_no,name, relation, address, city, mobile_no, email, DATE_FORMAT(birthdate,'%d-%m-%Y') as birthdate, file_name, extension
                            FROM tbl_nopfc_sahyog_users
                            WHERE non_pfc_no = " . $non_pfc_no;
        return parent::executeQuery($query, TRUE);
    }

    public function get_non_pfc_member_details($non_pfc_no)
    {
        $query = "SELECT id, name, relation, mobile_no, DATE_FORMAT(birthdate,'%d-%m-%Y') as birthdate, email, file_name, extension, birthdate as bdate
                            FROM tbl_nopfc_sahyog_members
                            WHERE non_pfc_no = " . $non_pfc_no . " AND relation <> 6";
        return parent::executeQuery($query);
    }

    public function get_non_pfc_members($non_pfc_no)
    {
        $query = "SELECT id, name, relation, mobile_no, email, file_name, extension,
                    DATE_FORMAT(birthdate,'%d-%m-%Y') as birthdate, 
                    DATE_FORMAT(FROM_DAYS(DATEDIFF(CURRENT_DATE, birthdate)), '%y') as age                    
                    FROM tbl_nopfc_sahyog_members
                    WHERE non_pfc_no = " . $non_pfc_no;

        return parent::executeQuery($query);
    }

    /*function get_family_details($pfc)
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

    function get_request_id($pfc_no)
    {
        $query = "SELECT id FROM tbl_requests WHERE pfc_no = " . $pfc_no;
        $data = parent::executeQuery($query, true);
        return $data->id;
    }

    public function check_education_request($pfc_no, $member_name, $category_id)
    {
        $query = "SELECT r.id
                            FROM tbl_requests r
                            LEFT JOIN tbl_education_requests e ON r.id = e.request_id
                            WHERE r.pfc_no = " . $pfc_no . " AND e.member_name LIKE '%" . $member_name . "%' AND e.category_id = " . $category_id;
        return parent::executeQuery($query);
    }

    public function my_education_request($pfc_no)
    {
        $query = "SELECT r.id, r.pfc_no, e.member_name, c.name as category_name, c1.name as sub_category_name, r.description, 
                                    e.amount, e.school, 
                                    b.bank,  b.branch_name, b.account_name, b.account_no, b.ifsc_code, e.account_no, e.year_1, e.year_2, e.is_minority, b.file_name, r.`status`
                                    FROM tbl_requests r
                                    LEFT JOIN tbl_education_requests e ON r.id = e.request_id
                                    LEFT JOIN master_tbl_category c ON e.category_id = c.id
                                    LEFT JOIN master_tbl_category c1 ON e.sub_category_id = c1.id
                                    LEFT JOIN tbl_member_bank_details b ON b.request_id = r.id
                                WHERE r.pfc_no = " . $pfc_no . " and r.request_type = 1";
        return parent::executeQuery($query);
    }

    public function get_files($request_id)
    {
        $query = "SELECT * FROM tbl_requests_files WHERE request_id = " . $request_id;
        return parent::executeQuery($query);
    }

    public function nopfc_login($mobile_no, $device_id)
    {
        $query = "SELECT is_blocked, id FROM tbl_nopfc_users WHERE mobile = '" . $mobile_no . "' AND device_id = '" . $device_id . "'";
        return parent::executeQuery($query, TRUE);
    }

    public function allnews_count($gid)
    {
        $query = "SELECT COUNT(id) as total_news FROM tbl_news ";

        $where = " WHERE is_deleted = 0";
        if ($gid <> 0)
        {
            $where .= " AND group_id = " . $gid;
        }
        $query = $query . $where;
        $data = parent::executeQuery($query, TRUE);
        return $data->total_news;
    }

    public function check_non_pfc_sahyog_user($mobile_no)
    {
        $query = " SELECT id FROM tbl_nopfc_sahyog_users WHERE mobile_no = '" . $mobile_no . "'";
        $data = parent::executeQuery($query, TRUE);
        return $data->id;
    }

    public function check_loan_exists($pfc_no)
    {
        $query = "SELECT id  FROM tbl_sahyog_loan WHERE pfc_no = " . $pfc_no . " AND status NOT IN (3,4) order by id desc";
        return parent::executeQuery($query, TRUE);
    }

    public function get_loan_status($pfc_no)
    {
        $query = "SELECT status FROM tbl_sahyog_loan where pfc_no = " . $pfc_no . " order by id desc";
        $data = parent::executeQuery($query, TRUE);
        return $data->status;
    }

    public function get_sahyog_loans($pfc_no)
    {
        $query = "SELECT s.pfc_no, s.loan_amt, 
                                (CASE WHEN STATUS = 0 THEN 'Pending' WHEN STATUS = 1 THEN 'Approved' WHEN STATUS = 2 THEN 'Disapproved' WHEN s.status = 3 then 'Re apply' when s.status = 4 then 'closed'  END) as status , 
                                approved_amt, DATE_FORMAT(s.created_date,'%d-%m-%Y') AS cdate, remarks, applicant_name as applicant_id,
                                (CASE WHEN s.pfc_no > 10000 THEN nsm.name ELSE CONCAT(fd.first_name,' ',fd.middle_name,' ', fd.family_surname) END) as applicant_name,
                                (CASE WHEN s.pfc_no > 10000 THEN nsu.name ELSE CONCAT(pd.first_name,' ',pd.middle_name,' ', pd.family_surname) END) as family_head
                                FROM tbl_sahyog_loan s 
                                LEFT JOIN master_pfc_details pd ON pd.pfc_no = s.pfc_no AND pd.is_exists = 1 AND s.pfc_no < 10000
                                LEFT JOIN master_family_details fd ON fd.id = s.applicant_name AND s.pfc_no < 10000
                                LEFT JOIN tbl_nopfc_sahyog_users nsu ON nsu.non_pfc_no = s.pfc_no AND s.pfc_no >= 10000
                                LEFT JOIN tbl_nopfc_sahyog_members nsm ON nsm.id = s.applicant_name AND s.pfc_no >= 10000
                                WHERE s.pfc_no =  " . $pfc_no . " order by s.id desc";
        return parent::executeQuery($query);
    }

    public function get_loan_details($pfc_no)
    {
        $query = "select s.applicant_name, s.loan_amt, s.approved_amt,
(CASE WHEN s.pfc_no <= 10000 THEN (
                                SELECT CONCAT(first_name,' ',middle_name,' ',family_surname)
                                FROM master_family_details
                                WHERE pfc_no = s.pfc_no AND relation_with_head = 'Self') ELSE (
                                SELECT name
                                FROM tbl_nopfc_sahyog_users
                                WHERE non_pfc_no = s.pfc_no) END) AS family_head,
(CASE WHEN s.STATUS = 0 THEN 'Pending' WHEN s.STATUS = 1 THEN 'Approved' WHEN s.STATUS = 2 THEN 'Disapproved'  WHEN s.status = 3 then 'Re apply' when s.status = 4 then 'closed' END) as status, date_format(s.updated_date,'%d/%m/%Y') as udate
from tbl_sahyog_loan s
where s.pfc_no = " . $pfc_no . " AND s.status = 1" . " order by id desc";
        return parent::executeQuery($query, true);
    }

    public function get_last_monthly_help()
    {
        $query = "SELECT YEAR, months, months_cnt, vadil_amt, monthly_amt, DATE_FORMAT(created_date, '%d/%m/%Y') AS cdate, created_date
                                FROM tbl_monthly_help
                                ORDER BY id DESC";
        return parent::executeQuery($query, true);
    }

    public function check_pfc_requests($pfc_no)
    {
        $query = "select (select count(id) from tbl_requests_members_category where pfc_no = $pfc_no and status = 1 and category_id = 1) as vs,
                            (select count(id) from tbl_requests_members_category where pfc_no = $pfc_no and status = 1 and category_id = 3) as vp,
                            (select count(id) from tbl_requests_members_category where pfc_no = $pfc_no and status = 1 and category_id = 2) as tm,
                            (select created_date from tbl_requests_members_category where pfc_no = $pfc_no and status = 1 and category_id = 1   order by created_date desc limit  0,1) as vs_dt,
                            (select created_date from tbl_requests_members_category where pfc_no = $pfc_no and status = 1 and category_id = 3  order by created_date desc limit  0,1) as vp_dt,
                            (select created_date from tbl_requests_members_category where pfc_no = $pfc_no and status = 1 and category_id = 2  order by created_date desc limit  0,1) as tm_dt";
        return parent::executeQuery($query, true);
    }

    public function get_vendor_family_count_tb($vendor_id, $pfc_no)
    {
        $query = " SELECT r.pfc_no, COUNT(rmc.pfc_no) AS family_cnt,r.address,
                                (select member_name from tbl_requests_members where pfc_no = r.pfc_no and is_head = 1 limit 1)  as family_head, 
                                r.city, (CASE WHEN r.pfc_no >= 10000 THEN (SELECT mobile_no FROM tbl_nopfc_sahyog_users WHERE non_pfc_no = r.pfc_no ORDER BY ID DESC LIMIT 1 )  ELSE
                                (SELECT mobile_no FROM master_api_mobile_no WHERE pfc_no = r.pfc_no AND mobile_name = 'Head'ORDER BY ID DESC  LIMIT 1 ) END) AS mobile_no
                                FROM tbl_requests_members_category rmc
                                JOIN tbl_requests_members m ON m.id = rmc.member_id
                                JOIN tbl_requests r ON m.request_id = r.id
                                WHERE rmc.category_id = 2 AND rmc.status = 1 AND r.vendor_id = " . $vendor_id . " AND r.pfc_no = " . $pfc_no . "
                                GROUP BY rmc.pfc_no";
        return parent::executeQuery($query);
    }

    public function get_vendor_item_rates_for_help($vendor_id, $help_id)
    {
        $query = "SELECT hi.item_id, i.name AS iname, hi.qty_pers_month  as base_qty, vi.rate, vi.weight, vi.unit, h.total_months
                                    FROM tbl_helped_items hi
                                    JOIN master_tbl_items i ON hi.item_id = i.id
                                    JOIN tbl_vendor_items vi ON vi.item_id = hi.item_id
                                    JOIN tbl_help h ON h.id = hi.help_id
                                    WHERE vi.vendor_id = " . $vendor_id . " AND hi.help_id= " . $help_id;
        return parent::executeQuery($query);
    }

    public function get_help_months($id)
    {
        $query = "select months from tbl_help where id = " . $id;
        $data = parent::executeQuery($query, true);
        return $data->months;
    }

    public function get_vendor_name($id)
    {
        $query = "select name from master_tbl_vendors where id = " . $id;
        $data = parent::executeQuery($query, true);
        return $data->name;
    }

    public function get_last_help()
    {
        $query = "select * from tbl_help order by id desc limit 1";
        return parent::executeQuery($query, true);
    }

    public function get_user_vendor($pfc_no)
    {
        $query = "select vendor_id from tbl_requests where pfc_no = " . $pfc_no;
        $data = parent::executeQuery($query, true);

        return $data->vendor_id;
    }

    public function get_pfc_bank_details($pfc_no, $category_id)
    {
        $query = "select account_no, bank from tbl_member_bank_details where pfc_no = " . $pfc_no . " and category_id = " . $category_id;
        return parent::executeQuery($query, true);
    }

    public function get_education_school($pfc_no)
    {
        $type = "select fee_type from tbl_education_requests where pfc_no = " . $pfc_no;
        $type = parent::executeQuery($type, TRUE);
        if ($type->fee_type == 1)
        {
            $query1 = "select tef.file_name as file_path,tef.description, tef.id as file_id,e.fee_type from tbl_education_files tef left join tbl_education_requests e on tef.request_id = e.id where e.pfc_no = " .
                    $pfc_no . "   order by tef.request_id desc";
            return parent::executeQuery($query1);
        }
        else
        {
            return "0";
        }
        //die;
    }

    public function get_education_tution($pfc_no)
    {
        $type = "select fee_type from tbl_education_requests where pfc_no = " . $pfc_no;
        $type = parent::executeQuery($type, TRUE);
        if ($type->fee_type == 2)
        {
            $query1 = "select tef.file_name as file_path,tef.description, tef.id as file_id,e.fee_type from tbl_education_files tef left join tbl_education_requests e on tef.request_id = e.id where e.pfc_no = " .
                    $pfc_no . "   order by tef.request_id desc";
            return parent::executeQuery($query1);
        }
        else
        {
            return 0;
        }
    }

    public function get_education_both($pfc_no)
    {
        $type = "select fee_type from tbl_education_requests where pfc_no = " . $pfc_no;
        $type = parent::executeQuery($type, TRUE);
        if ($type->fee_type == 3)
        {
            $query1 = "select tef.file_name as file_path,tef.description, tef.id as file_id,e.fee_type  from tbl_education_files tef left join tbl_education_requests e on tef.request_id = e.id where e.pfc_no = " .
                    $pfc_no . "   order by tef.request_id desc";
            return parent::executeQuery($query1);
        }
        else
        {
            return 0;
        }
    }

    public function get_educationRequests($pfc_no)
    {
        $query = "SELECT `tbl_education_requests`.*, `master_tbl_category`.`name` as `category_name` FROM `tbl_education_requests` JOIN `master_tbl_category` ON `master_tbl_category`.`id`=`tbl_education_requests`.`category_id` WHERE `tbl_education_requests`.`pfc_no` = '" . $pfc_no . "'";
        $res = parent::executeQuery($query);
        if (!empty($res))
        {
            $result['status'] = true;
            $result['message'] = "Data successfully received";
            $result['data'] = $res;
            for ($i = 0; isset($res[$i]->id); $i++)
            {
                if ($res[$i]->status == 0)
                {
                    $res[$i]->status = "Pending";
                }
                else if ($res[$i]->status == 1)
                {
                    $res[$i]->status = "Approved";
                }
                else if ($res[$i]->status == 2)
                {
                    $res[$i]->status = "Disapproved";
                }
                else if ($res[$i]->status == 3)
                {
                    $res[$i]->status = "Re Apply";
                }
                else if ($res[$i]->status == 4)
                {
                    $res[$i]->status = "Close";
                }

                if ($res[$i]->fee_type == '1' || $res[$i]->fee_type == '3')
                {
                    $query = "SELECT * FROM `tbl_education_files` WHERE file_for ='school'  AND  request_id=" . $res[$i]->id;
                    $res[$i]->school_files = @parent::executeQuery($query);
                }
                else
                {
                    $res[$i]->school_files = [];
                }
                if ($res[$i]->fee_type == '2' || $res[$i]->fee_type == '3')
                {
                    $query = "SELECT * FROM `tbl_education_files` WHERE file_for ='tution'  AND  request_id=" . $res[$i]->id;
                    $res[$i]->tution_files = @parent::executeQuery($query);
                }
                else
                {
                    $res[$i]->tution_files = [];
                }
            }
        }
        else
        {
            $result['status'] = false;
            $result['message'] = "Looks like there is no education request yet. ";
            $result['data'] = $res;
        }
        return $result;
    }

    public function get_education($pfc_no)
    {
        $query = "SELECT e.id, e.pfc_no, e.category_id, e.sub_category_id, c.name AS category_name, 
                                (CASE WHEN e.sub_category_id = 0 THEN e.sub_category_name else sc.name end) AS sub_category_name, 
                                e.institute_name, e.institute_amount,
                                 e.fee_type, (CASE WHEN e.fee_type = 1 THEN 'School' WHEN e.fee_type = 2 THEN 'Tution' END) AS fee_type_name,
                                 e.applicant_no, e.bank, UPPER(e.account_name) AS account_name, e.account_no, UPPER(e.branch_name) AS branch_name, e.`status`, UPPER(e.ifsc_code) AS ifsc_code, e.file_name, e.approved_amt, e.remarks,
                                    (CASE WHEN e.pfc_no <= 10000 THEN (
                                SELECT CONCAT(first_name,' ',middle_name,' ',family_surname)
                                FROM master_family_details
                                WHERE pfc_no = e.pfc_no AND relation_with_head = 'Self'
                                LIMIT 1) ELSE (
                                SELECT name
                                FROM tbl_nopfc_sahyog_users
                                WHERE non_pfc_no = e.pfc_no) END) AS family_head, 
                                 e.year_1, e.year_2, e.is_minority,
                                 (CASE WHEN e.`status` = 0 THEN 'Pending' WHEN e.status = 1 THEN 'Approved' WHEN e.`status` = 2 THEN 'Disapproved' END) AS status_text,
                                 e.created_date, DATE_FORMAT(e.created_date, '%d/%m/%Y') AS cdate, '' AS paid_amt, '' AS pay_remarks,
                                UPPER((CASE WHEN e.pfc_no > 10000 THEN nsm.name ELSE CONCAT(fd.first_name,' ',fd.middle_name,' ', fd.family_surname) END)) as applicant_name,
                                UPPER((CASE WHEN e.pfc_no > 10000 THEN nsu.name ELSE CONCAT(pd.first_name,' ',pd.middle_name,' ', pd.family_surname) END)) as family_head,
                                (CASE WHEN e.pfc_no > 10000 THEN nsu.mobile_no ELSE (SELECT mobile_no FROM master_pfc_mobile_no WHERE is_deleted = 0 AND pfc_no = e.pfc_no AND mobile_name = 'Head') END) as family_head_no
                                FROM tbl_education_requests e
                                LEFT JOIN master_tbl_category c ON c.id = e.category_id
                                LEFT JOIN master_tbl_category sc ON sc.id = e.sub_category_id
                                LEFT JOIN master_pfc_details pd ON pd.pfc_no = e.pfc_no AND pd.is_exists = 1 AND e.pfc_no < 10000
                                LEFT JOIN master_family_details fd ON fd.id = e.applicant_name AND e.pfc_no < 10000
                                LEFT JOIN tbl_nopfc_sahyog_users nsu ON nsu.non_pfc_no = e.pfc_no AND e.pfc_no >= 10000
                                LEFT JOIN tbl_nopfc_sahyog_members nsm ON nsm.id = e.applicant_name AND e.pfc_no >= 10000 where e.pfc_no =" . $pfc_no;
        return parent::executeQuery($query);
    }

    public function get_education_files($request_id)
    {
        $query = "select id, file_name, description from tbl_education_files where request_id = " . $request_id;
        return parent::executeQuery($query);
    }

    public function get_education_file($ad_id)
    {
        $query = "SELECT count(*) as cnt FROM tbl_education_files   WHERE id = " . $ad_id;
        $data = parent::executeQuery($query, TRUE);
        return $data->cnt;
    }

    public function get_education_new($applicant_name, $cat, $subCat, $fee_type)
    {
        $query = "SELECT id FROM tbl_education_requests e WHERE e.applicant_name = '" . $applicant_name . "' AND e.category_id = " . $cat . " AND e.sub_category_id = " . $subCat . "  AND e.fee_type = " . $fee_type;
        return parent::executeQuery($query);
    }

    public function get_hostel_new($name)
    {
        $query = "SELECT id FROM tbl_hostel_requests e WHERE e.name = " . $name;
        return parent::executeQuery($query);
    }

    public function get_response($pfc_no)
    {
        $query = " select * from tbl_request_json where pfc_no = " . $pfc_no;
        return parent::executeQuery($query, true);
    }

    public function check_pfc_bank_exists($pfc_no)
    {
        $query = "SELECT id FROM tbl_member_bank_details WHERE pfc_no = " . $pfc_no . " AND category_id IN (1,3) ";
        return parent::executeQuery($query, TRUE);
    }

    public function delete_pfc_request($pfc_no)
    {
        $query = "DELETE FROM tbl_requests WHERE pfc_no = " . $pfc_no;
        $this->db->query($query);

        $query = "DELETE FROM tbl_requests_members WHERE pfc_no = " . $pfc_no;
        $this->db->query($query);

        $query = "DELETE FROM tbl_requests_members_category WHERE pfc_no = " . $pfc_no;
        $this->db->query($query);
    }

    public function delete_job_details($job_profile_id)
    {
        $query = "DELETE FROM tbl_jobs_languages WHERE job_id = " . $job_profile_id;
        $this->db->query($query);

        $query = "DELETE FROM tbl_jobs_skills WHERE job_id = " . $job_profile_id;
        $this->db->query($query);
    }

    public function get_sectors()
    {
        $query = "SELECT id, name FROM master_tbl_sector WHERE is_deleted = 0";
        return parent::executeQuery($query);
    }

    public function get_soft_skills()
    {
        $query = "SELECT id, name FROM master_tbl_soft_skills WHERE is_deleted = 0";
        return parent::executeQuery($query);
    }

    public function get_languages()
    {
        $query = "SELECT id, name FROM master_tbl_languages WHERE is_deleted = 0";
        return parent::executeQuery($query);
    }

    public function get_experiences()
    {
        $query = "SELECT id, name FROM master_tbl_experience WHERE is_deleted = 0";
        return parent::executeQuery($query);
    }

    public function get_jobs($pfc_no = 0, $sector_id = 0)
    {
        if ($pfc_no == 0)
        {
            $query = "SELECT j.id AS job_profile_id, 
                                    j.pfc_no, j.landline_no, j.email, j.edu_details, 
                                    j.hobbies, e.name AS experience, j.profile, j.exp_from, j.exp_to, j.company_name, j.designation, j.job_profile, j.core_competence,
                                    (CASE WHEN j.gender = 0 THEN 'Male' ELSE 'Female' END) AS gender, j.profile_pic_url, 
                                    (case when j.sector_id = 5 THEN (select sector_name from tbl_jobs where id = j.id) else s.name end) as sector_name,
                                    j.sector_id, j.experience as experience_id, DATE_FORMAT(j.created_date, '%d/%m/%Y') AS cdate,
                                    UPPER((CASE WHEN j.pfc_no > 10000 THEN nsm.name ELSE CONCAT(fd.first_name,' ',fd.middle_name,' ', fd.family_surname) END)) as name,
                                     CASE WHEN j.pfc_no > 10000 THEN DATE_FORMAT(nsm.birthdate,'%d/%m/%Y') ELSE DATE_FORMAT(fd.birthdate,'%d/%m/%Y') END as birthdate,
                                    CASE WHEN j.pfc_no > 10000 THEN nsu.address ELSE CONCAT(ifnull(pd.address1,''),' ',ifnull(pd.address2,''),' ',ifnull(pd.address3,''), ' ', ifnull(pd.sub_city,''), ' ', ifnull(pd.city,''), ' ', ifnull(pd.pincode,'')) END as address,
                                    CASE WHEN j.pfc_no > 10000 THEN nsm.mobile_no ELSE fd.mobile_no END as mobile_no
                                    FROM tbl_jobs j
                                    LEFT JOIN master_tbl_experience e ON j.experience = e.id
                                    LEFT JOIN master_tbl_sector s ON j.sector_id = s.id 
                                    LEFT JOIN master_pfc_details pd ON pd.pfc_no = j.pfc_no AND pd.is_exists = 1 AND j.pfc_no < 10000
                                    LEFT JOIN master_family_details fd ON fd.id = j.name AND j.pfc_no < 10000
                                    LEFT JOIN tbl_nopfc_sahyog_users nsu ON nsu.non_pfc_no = j.pfc_no AND j.pfc_no >= 10000
                                    LEFT JOIN tbl_nopfc_sahyog_members nsm ON nsm.id = j.name AND j.pfc_no >= 10000";
            $where = " WHERE j.is_deleted = 0 ";
            if ($sector_id > 0)
            {
                $where .= " AND j.sector_id = " . $sector_id;
            }

            $order_by = " ORDER BY j.created_date DESC ";
            $query = $query . $where . $order_by;

            return parent::executeQuery($query);
        }
        else
        {
            $query = "SELECT j.id AS job_profile_id, 
                                    j.pfc_no,   j.landline_no, j.email, j.edu_details, 
                                    j.hobbies, e.name AS experience, j.profile, j.exp_from, j.exp_to, j.company_name, j.designation, j.job_profile, j.core_competence,
                                    (CASE WHEN j.gender = 0 THEN 'Male' ELSE 'Female' END) AS gender, j.profile_pic_url, 
                                    (case when j.sector_id = 5 THEN (select sector_name from tbl_jobs where id = j.id) else s.name end) as sector_name,
                                    j.sector_id, j.experience as experience_id, DATE_FORMAT(j.created_date, '%d/%m/%Y') AS cdate,
                                    UPPER((CASE WHEN j.pfc_no > 10000 THEN nsm.name ELSE CONCAT(fd.first_name,' ',fd.middle_name,' ', fd.family_surname) END)) as name,
                                     CASE WHEN j.pfc_no > 10000 THEN DATE_FORMAT(nsm.birthdate,'%d/%m/%Y') ELSE DATE_FORMAT(fd.birthdate,'%d/%m/%Y') END as birthdate,
                                    CASE WHEN j.pfc_no > 10000 THEN nsu.address ELSE CONCAT(ifnull(pd.address1,''),' ',ifnull(pd.address2,''),' ',ifnull(pd.address3,''), ' ', ifnull(pd.sub_city,''), ' ', ifnull(pd.city,''), ' ', ifnull(pd.pincode,'')) END as address,
                                    CASE WHEN j.pfc_no > 10000 THEN nsm.mobile_no ELSE fd.mobile_no END as mobile_no
                                    FROM tbl_jobs j
                                    LEFT JOIN master_tbl_experience e ON j.experience = e.id
                                    LEFT JOIN master_tbl_sector s ON j.sector_id = s.id 
                    LEFT JOIN master_pfc_details pd ON pd.pfc_no = j.pfc_no AND pd.is_exists = 1 AND j.pfc_no < 10000
                                    LEFT JOIN master_family_details fd ON fd.id = j.name AND j.pfc_no < 10000
                                    LEFT JOIN tbl_nopfc_sahyog_users nsu ON nsu.non_pfc_no = j.pfc_no AND j.pfc_no >= 10000
                                    LEFT JOIN tbl_nopfc_sahyog_members nsm ON nsm.id = j.name AND j.pfc_no >= 10000";
            $where = " WHERE j.is_deleted = 0 AND j.pfc_no = " . $pfc_no;
            if ($sector_id > 0)
            {
                $where .= " AND j.sector_id = " . $sector_id;
            }

            $order_by = " ORDER BY j.created_date DESC ";
            $query = $query . $where . $order_by;
            $pfc_data = parent::executeQuery($query);

            $query = "SELECT j.id AS job_profile_id, 
                                    j.pfc_no,  j.landline_no, j.email, j.edu_details, 
                                    j.hobbies, e.name AS experience, j.profile, j.exp_from, j.exp_to, j.company_name, j.designation, j.job_profile, j.core_competence,
                                    (CASE WHEN j.gender = 0 THEN 'Male' ELSE 'Female' END) AS gender, j.profile_pic_url, 
                                    (case when j.sector_id = 5 THEN (select sector_name from tbl_jobs where id = j.id) else s.name end) as sector_name,
                                    j.sector_id, j.experience as experience_id, DATE_FORMAT(j.created_date, '%d/%m/%Y') AS cdate,
        UPPER((CASE WHEN j.pfc_no > 10000 THEN nsm.name ELSE CONCAT(fd.first_name,' ',fd.middle_name,' ', fd.family_surname) END)) as name,
                                     CASE WHEN j.pfc_no > 10000 THEN DATE_FORMAT(nsm.birthdate,'%d/%m/%Y') ELSE DATE_FORMAT(fd.birthdate,'%d/%m/%Y') END as birthdate,
                                    CASE WHEN j.pfc_no > 10000 THEN nsu.address ELSE CONCAT(ifnull(pd.address1,''),' ',ifnull(pd.address2,''),' ',ifnull(pd.address3,''), ' ', ifnull(pd.sub_city,''), ' ', ifnull(pd.city,''), ' ', ifnull(pd.pincode,'')) END as address,
                                    CASE WHEN j.pfc_no > 10000 THEN nsm.mobile_no ELSE fd.mobile_no END as mobile_no
                                    FROM tbl_jobs j
                                    LEFT JOIN master_tbl_experience e ON j.experience = e.id
                                    LEFT JOIN master_tbl_sector s ON j.sector_id = s.id 
                                    LEFT JOIN master_pfc_details pd ON pd.pfc_no = j.pfc_no AND pd.is_exists = 1 AND j.pfc_no < 10000
                                    LEFT JOIN master_family_details fd ON fd.id = j.name AND j.pfc_no < 10000
                                    LEFT JOIN tbl_nopfc_sahyog_users nsu ON nsu.non_pfc_no = j.pfc_no AND j.pfc_no >= 10000
                                    LEFT JOIN tbl_nopfc_sahyog_members nsm ON nsm.id = j.name AND j.pfc_no >= 10000";
            $where = " WHERE j.is_deleted = 0 AND j.pfc_no <> " . $pfc_no;
            if ($sector_id > 0)
            {
                $where .= " AND j.sector_id = " . $sector_id;
            }

            $order_by = " ORDER BY j.created_date DESC ";
            $query = $query . $where . $order_by;
            $no_pfc_data = parent::executeQuery($query);

            $data = array_merge((array) $pfc_data, (array) $no_pfc_data);

            return $data;
        }
    }

    public function get_details($job_id)
    {
        $query = "SELECT j.id AS job_profile_id, 
                                    j.pfc_no, j.name, j.landline_no, j.email, j.edu_details, 
                                    j.hobbies, e.name AS experience, j.profile, j.exp_from, j.exp_to, j.company_name, j.designation, j.job_profile, j.core_competence,
                                    (CASE WHEN j.gender = 0 THEN 'Male' ELSE 'Female' END) AS gender, j.profile_pic_url, 
                                    (case when j.sector_id = 5 THEN (select sector_name from tbl_jobs where id = j.id) else s.name end) as sector_name,
                                    j.sector_id, j.experience as experience_id, DATE_FORMAT(j.created_date, '%d/%m/%Y') AS cdate,
                                    IFNULL((select 1 from tbl_applied_jobs where job_profile_id = " . $job_id . "),0) as is_applied,
                                     UPPER((CASE WHEN j.pfc_no > 10000 THEN nsm.name ELSE CONCAT(fd.first_name,' ',fd.middle_name,' ', fd.family_surname) END)) as name,
                                    CASE WHEN j.pfc_no > 10000 THEN DATE_FORMAT(nsm.birthdate,'%d/%m/%Y') ELSE DATE_FORMAT(fd.birthdate,'%d/%m/%Y') END as birthdate,
                                    CASE WHEN j.pfc_no > 10000 THEN nsu.address ELSE CONCAT(ifnull(pd.address1,''),' ',ifnull(pd.address2,''),' ',ifnull(pd.address3,''), ' ', ifnull(pd.sub_city,''), ' ', ifnull(pd.city,''), ' ', ifnull(pd.pincode,'')) END as address,
                                    CASE WHEN j.pfc_no > 10000 THEN nsm.mobile_no ELSE fd.mobile_no END as mobile_no
                                FROM tbl_jobs j
                                LEFT JOIN master_tbl_experience e ON j.experience = e.id
                                LEFT JOIN master_tbl_sector s ON j.sector_id = s.id 
                                 LEFT JOIN master_pfc_details pd ON pd.pfc_no = j.pfc_no AND pd.is_exists = 1 AND j.pfc_no < 10000
                                 LEFT JOIN master_family_details fd ON fd.id = j.name AND j.pfc_no < 10000
                                 LEFT JOIN tbl_nopfc_sahyog_users nsu ON nsu.non_pfc_no = j.pfc_no AND j.pfc_no >= 10000
                                 LEFT JOIN tbl_nopfc_sahyog_members nsm ON nsm.id = j.name AND j.pfc_no >= 10000
                                            WHERE j.id = " . $job_id . " AND j.is_deleted = 0 ";
        return parent::executeQuery($query, true);
    }

    public function get_skills($job_id, $get_array = false)
    {
        if ($get_array)
        {
            $query = "SELECT s.name as name, s.id
                                FROM tbl_jobs_skills js
                                LEFT JOIN master_tbl_soft_skills s ON js.skill_id = s.id
                                WHERE js.job_id = " . $job_id;
            return parent::executeQuery($query);
        }
        else
        {
            $query = "SELECT GROUP_CONCAT(s.name) as name
                                FROM tbl_jobs_skills js
                                LEFT JOIN master_tbl_soft_skills s ON js.skill_id = s.id
                                WHERE js.job_id = " . $job_id;
            return parent::executeQuery($query, true);
        }
    }

    public function get_jobs_languages($job_id, $get_array = false)
    {
        if ($get_array)
        {
            $query = "SELECT s.name as name, s.id
                                FROM tbl_jobs_languages js
                                LEFT JOIN master_tbl_languages s ON js.language_id = s.id
                                WHERE js.job_id = " . $job_id;
            return parent::executeQuery($query);
        }
        else
        {
            $query = "SELECT GROUP_CONCAT(s.name) as name
                                FROM tbl_jobs_languages js
                                LEFT JOIN master_tbl_languages s ON js.language_id = s.id
                                WHERE js.job_id = " . $job_id;
            return parent::executeQuery($query, true);
        }
    }

    public function recruiter_login($username, $password)
    {
        $query = "SELECT id as recruiter_id, username, is_approved FROM tbl_recruiter WHERE BINARY username = '" . $username . "' AND BINARY password = '" . $password . "'";
        return parent::executeQuery($query, TRUE);
    }

    public function get_recruiter_profile($recruiter_id)
    {
        $query = " SELECT r.id, r.company_name, r.employer_name, r.address, r.username, r.password,
                                (CASE WHEN r.sector_id = 5 THEN (SELECT sector_name FROM tbl_recruiter WHERE id = r.id) ELSE s.name END) AS sector_name,
                                r.sector_id, r.landline_no, r.mobile_no, r.email
                                FROM tbl_recruiter r
                                LEFT JOIN master_tbl_sector s ON r.sector_id = s.id
                                WHERE r.id =" . $recruiter_id;
        return parent::executeQuery($query, TRUE);
    }

    public function get_recruiter_profiles($cname = 0, $sector_id = 0)
    {
        $query = " SELECT r.id, r.company_name, r.employer_name, r.address, 
                                (CASE WHEN r.sector_id = 5 THEN (SELECT sector_name FROM tbl_recruiter WHERE id = r.id) ELSE s.name END) AS sector_name,
                                r.sector_id, r.landline_no, r.mobile_no, r.email, date_format(r.created_date,'%d/%m/%Y') as cdate, r.is_approved
                                FROM tbl_recruiter r
                                LEFT JOIN master_tbl_sector s ON r.sector_id = s.id WHERE r.is_deleted = 0 ";
        if ($cname > 0)
        {
            $where = " AND r.company_name = '" . $cname . "'";
        }

        if ($sector_id > 0)
        {
            $where = " AND r.sector_id = " . $sector_id;
        }
        $query = $query . $where;
        return parent::executeQuery($query);
    }

    public function get_posted_jobs($recruiter_id = 0)
    {
        $query = "SELECT p.recruiter_id, p.id as job_id, r.company_name, r.landline_no, p.designation, r.employer_name,
                                    p.work_profile, p.qualification, p.exp_month, p.exp_year, p.required, p.salary_offered, p.contact_person, (CASE WHEN r.sector_id = 5 THEN (SELECT sector_name FROM tbl_recruiter WHERE id = r.id) ELSE s.name END) AS sector_name,
                                r.sector_id, date_format(r.created_date,'%d/%m/%Y') as cdate
                                    FROM tbl_post_job p
                            JOIN tbl_recruiter r ON p.recruiter_id = r.id LEFT JOIN master_tbl_sector s ON r.sector_id = s.id  ";

        $where = " WHERE 1 = 1  AND p.is_deleted = 0";
        if ($recruiter_id > 0)
        {
            $where .= " AND p.recruiter_id = " . $recruiter_id;
        }
        $query = $query . $where;
        return parent::executeQuery($query);
    }

    public function get_posted_job_details($job_id, $recruiter_id = 0)
    {
        $query = " SELECT id, designation, work_profile, qualification, exp_month, exp_year, required, salary_offered, contact_person FROM tbl_post_job WHERE id = " . $job_id;
        if ($recruiter_id > 0)
        {
            $where .= "  AND recruiter_id = " . $recruiter_id;
        }
        $query = $query . $where;
        return parent::executeQuery($query, TRUE);
    }

    public function check_job_profile($pfc_no, $name)
    {
        $query = " select id from tbl_jobs where pfc_no = " . $pfc_no . " AND name = " . $name . " AND is_deleted = 0";
        return parent::executeQuery($query, TRUE);
    }

    public function get_pfc_members($pfc_no)
    {
        $query = " select j.id as job_profile_id, 
                                UPPER((CASE WHEN j.pfc_no > 10000 THEN nsm.name ELSE CONCAT(fd.first_name,' ',fd.middle_name,' ', fd.family_surname) END)) as name
                                from tbl_jobs j 
                                LEFT JOIN master_family_details fd ON fd.id = j.name AND j.pfc_no < 10000
                                LEFT JOIN tbl_nopfc_sahyog_members nsm ON nsm.id = j.name AND j.pfc_no >= 10000
                                where j.pfc_no =  " . $pfc_no . " AND j.is_deleted = 0";
        return parent::executeQuery($query);
    }

    public function registered_login($mobile_no, $device_id)
    {
        $query = "SELECT is_blocked, id FROM tbl_registered_recruiters WHERE mobile = '" . $mobile_no . "' AND device_id = '" . $device_id . "'";
        return parent::executeQuery($query, TRUE);
    }

    public function get_comments($ad_id)
    {
        $query = "select a.id, a.ad_id, a.commentor_pfc, a.comment, (CASE WHEN a.commentor_pfc <= 10000 THEN (
                                SELECT CONCAT(first_name,' ',middle_name,' ',family_surname)
                                FROM master_family_details
                                WHERE pfc_no = a.commentor_pfc AND relation_with_head = 'Self' limit 1) ELSE (
                                SELECT name
                                FROM tbl_nopfc_sahyog_users
                                WHERE non_pfc_no = a.commentor_pfc limit 1) END) AS commentor_name,                                
                                (CASE WHEN a.commentor_pfc <= 10000 THEN (
                                SELECT photo_url
                                FROM master_family_details
                                WHERE pfc_no = a.commentor_pfc AND relation_with_head = 'Self' limit 1) ELSE (
                                SELECT file_name
                                FROM tbl_nopfc_sahyog_users
                                WHERE non_pfc_no = a.commentor_pfc limit 1) END) AS commentor_url,
                                date_format(a.created_date,'%d/%m/%Y %H:%i') as posted_date from tbl_ad_comments a where a.ad_id = " . $ad_id;
        return parent::executeQuery($query);
    }

    public function delete_education_request($request_id)
    {
        $query = "DELETE FROM tbl_education_requests WHERE id = " . $request_id;
        $this->db->query($query);

        $query = "DELETE FROM tbl_education_files WHERE request_id = " . $request_id;
        $this->db->query($query);
    }

    /* ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ market place QUERIES ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~ */

    public function check_mp_profile($pfc_no)
    {
        $query = " SELECT id as mp_id, is_approved FROM tbl_marketplace_profile WHERE pfc_no = " . $pfc_no;
        return parent::executeQuery($query, TRUE);
    }

    public function get_profile_details($pfc_no)
    {
        $query = "select id as mpid, company_name, employer_name, address, pfc_no, landline_no, mobile_no, email from tbl_marketplace_profile where is_approved = 1 AND pfc_no = " . $pfc_no;
        return parent::executeQuery($query, true);
    }

    public function get_post_data_by_pfc($pfc_no)
    {
        //$query = " select *, date_format(created_date, '%d/%m/%Y %H:%i') as posted_date from tbl_post_ad where is_deleted = 0";
        $query = "select s.id, s.name, s.description, s.keywords, s.pfc_no, (CASE WHEN s.pfc_no <= 10000 THEN (
                                SELECT CONCAT(first_name,' ',middle_name,' ',family_surname)
                                FROM master_family_details
                                WHERE pfc_no = s.pfc_no AND relation_with_head = 'Self' limit 1) ELSE (
                                SELECT name
                                FROM tbl_nopfc_sahyog_users
                                WHERE non_pfc_no = s.pfc_no limit 1) END) AS family_head, date_format(s.created_date, '%d/%m/%Y %H:%i') as posted_date, s.video_url, s.weblink, s.price,
                                s.category_id, tc.name as category_name, date_format(s.created_date, '%d/%m/%Y %H:%i') as posted_date
                                from tbl_post_ad s 
                                LEFT JOIN master_tbl_trade_center_category tc ON s.category_id = tc.id WHERE s.is_deleted = 0";
        $where = '';
        if ($pfc_no)
        {
            $where .= " AND s.pfc_no = " . $pfc_no;
        }
        $query1 = $query . $where;
        $pfc_data = parent::executeQuery($query1);
        //return parent::executeQuery($query, TRUE);
        $data = array_merge((array) $pfc_data);
        return $data;
    }

    public function get_ad_images($ad_id)
    {
        $query = "select id, img_name from tbl_post_ad_images where ad_id =  " . $ad_id . " AND is_image = 1";
        return parent::executeQuery($query);
    }

    public function get_ad_files($ad_id)
    {
        $query = "select id, img_name, description  from tbl_post_ad_images where ad_id =  " . $ad_id . " AND is_image = 0";
        return parent::executeQuery($query);
    }

    public function delete_image($image_id)
    {
        $query = "DELETE FROM tbl_post_ad WHERE id = " . $image_id;
        $this->db->query($query);
    }

    public function delete_image_new($image_id)
    {
        $query = "DELETE FROM tbl_post_ad_images WHERE id = " . $image_id;
        $this->db->query($query);
    }

    public function get_ads_lists_all($pfc_no = 0, $category_id = 0)
    {
        $query = "select s.id, s.name, s.description, s.keywords, s.pfc_no, (CASE WHEN s.pfc_no <= 10000 THEN (
                                SELECT CONCAT(first_name,' ',middle_name,' ',family_surname)
                                FROM master_family_details
                                WHERE pfc_no = s.pfc_no AND relation_with_head = 'Self' limit 1) ELSE (
                                SELECT name
                                FROM tbl_nopfc_sahyog_users
                                WHERE non_pfc_no = s.pfc_no limit 1) END) AS family_head, date_format(s.created_date, '%d/%m/%Y %H:%i') as posted_date,
                                s.video_url, s.weblink, s.price, s.category_id, tc.name as category_name
                                from tbl_post_ad s 
                                LEFT JOIN master_tbl_trade_center_category tc ON s.category_id = tc.id";

        $where = " where s.is_deleted = 0 ";
        if ($pfc_no > 0)
        {
            $where .= " AND s.pfc_no = " . $pfc_no;
        }

        if ($category_id > 0)
        {
            $where .= " AND s.category_id = " . $category_id;
        }
        $query = $query . $where;
        $pfc_data = parent::executeQuery($query);

        $query = "select s.id, s.name, s.description, s.keywords, s.pfc_no, (CASE WHEN s.pfc_no <= 10000 THEN (
                                SELECT CONCAT(first_name,' ',middle_name,' ',family_surname)
                                FROM master_family_details
                                WHERE pfc_no = s.pfc_no AND relation_with_head = 'Self' limit 1) ELSE (
                                SELECT name
                                FROM tbl_nopfc_sahyog_users
                                WHERE non_pfc_no = s.pfc_no limit 1) END) AS family_head, date_format(s.created_date, '%d/%m/%Y %H:%i') as posted_date, 
                                s.video_url, s.weblink, s.price, s.category_id, tc.name as category_name from tbl_post_ad s 
                                LEFT JOIN master_tbl_trade_center_category tc ON s.category_id = tc.id";

        $where = " where s.is_deleted = 0 ";
        if ($pfc_no > 0)
        {
            $where .= " AND s.pfc_no <> " . $pfc_no;
        }
        if ($category_id > 0)
        {
            $where .= " AND s.category_id = " . $category_id;
        }
        $query = $query . $where;
        $no_pfc_data = parent::executeQuery($query);
        $data = array_merge((array) $pfc_data, (array) $no_pfc_data);
        return $data;
    }

    public function get_ads_lists($pfc_no, $ad_id)
    {
        $query = "select s.id, s.name, s.description, s.keywords, s.pfc_no, (CASE WHEN s.pfc_no <= 10000 THEN (
                                SELECT CONCAT(first_name,' ',middle_name,' ',family_surname)
                                FROM master_family_details
                                WHERE pfc_no = s.pfc_no AND relation_with_head = 'Self' limit 1) ELSE (
                                SELECT name
                                FROM tbl_nopfc_sahyog_users
                                WHERE non_pfc_no = s.pfc_no limit 1) END) AS family_head, date_format(s.created_date, '%d/%m/%Y %H:%i') as posted_date, s.video_url, s.weblink, s.price,
                                s.category_id, tc.name as category_name
                                from tbl_post_ad s 
                                LEFT JOIN master_tbl_trade_center_category tc ON s.category_id = tc.id";

        $where = " where s.is_deleted = 0 ";
        if ($pfc_no > 0)
        {
            $where .= " AND s.pfc_no = " . $pfc_no . " AND  s.id = " . $ad_id;
        }
        $query = $query . $where;

        $first_row = parent::executeQuery($query);

        $query = "select s.id, s.name, s.description, s.keywords, s.pfc_no, (CASE WHEN s.pfc_no <= 10000 THEN (
                                SELECT CONCAT(first_name,' ',middle_name,' ',family_surname)
                                FROM master_family_details
                                WHERE pfc_no = s.pfc_no AND relation_with_head = 'Self' limit 1) ELSE (
                                SELECT name
                                FROM tbl_nopfc_sahyog_users
                                WHERE non_pfc_no = s.pfc_no limit 1) END) AS family_head, date_format(s.created_date, '%d/%m/%Y %H:%i') as posted_date, s.video_url, s.weblink, s.price,
                                s.category_id, tc.name as category_name
                                from tbl_post_ad s 
                                LEFT JOIN master_tbl_trade_center_category tc ON s.category_id = tc.id";

        $where = " where s.is_deleted = 0 ";
        if ($pfc_no > 0)
        {
            $where .= " AND s.pfc_no = " . $pfc_no . " AND  s.id <> " . $ad_id;
        }
        $query = $query . $where;
        $rest_rows = parent::executeQuery($query);

        $data = array_merge((array) $first_row, (array) $rest_rows);
        return $data;
    }

    public function get_trade_center_categories()
    {
        $query = " SELECT id, icon_img, name, created_date, 
            IFNULL((select count(id) FROM tbl_post_ad where category_id = master_tbl_trade_center_category.id group by category_id),0) as product_cnt,
                        date_format(created_date, '%d/%m/%Y') as cdate FROM master_tbl_trade_center_category WHERE is_deleted = 0";
        return parent::executeQuery($query);
    }

    public function get_search_ads($keyword)
    {
        $query = "select s.id, s.name, s.description, s.keywords, s.pfc_no, (CASE WHEN s.pfc_no <= 10000 THEN (
                                SELECT CONCAT(first_name,' ',middle_name,' ',family_surname)
                                FROM master_family_details
                                WHERE pfc_no = s.pfc_no AND relation_with_head = 'Self' limit 1) ELSE (
                                SELECT name
                                FROM tbl_nopfc_sahyog_users
                                WHERE non_pfc_no = s.pfc_no limit 1) END) AS family_head, date_format(s.created_date, '%d/%m/%Y %H:%i') as posted_date,
                                s.video_url, s.weblink, s.price, s.category_id, tc.name as category_name
                                from tbl_post_ad s 
                                LEFT JOIN master_tbl_trade_center_category tc ON s.category_id = tc.id";

        $where = " where s.is_deleted = 0 AND s.keywords LIKE '%" . $keyword . "%'";
        /*
          if ($pfc_no > 0)
          {
          $where .= " AND s.pfc_no = " . $pfc_no;
          }
          $query = $query . $where;
          $pfc_data = parent::executeQuery($query);

          $query = "select s.id, s.name, s.description, s.keywords, s.pfc_no, (CASE WHEN s.pfc_no <= 10000 THEN (
          SELECT CONCAT(first_name,' ',middle_name,' ',family_surname)
          FROM master_family_details
          WHERE pfc_no = s.pfc_no AND relation_with_head = 'Self' limit 1) ELSE (
          SELECT name
          FROM tbl_nopfc_sahyog_users
          WHERE non_pfc_no = s.pfc_no limit 1) END) AS family_head, date_format(s.created_date, '%d/%m/%Y %H:%i') as posted_date,
          s.video_url, s.weblink, s.price, s.category_id, tc.name as category_name from tbl_post_ad s
          LEFT JOIN master_tbl_trade_center_category tc ON s.category_id = tc.id";

          $where = " where s.is_deleted = 0 AND s.keywords LIKE '%" . $keyword . "%'";
          if ($pfc_no > 0)
          {
          $where .= " AND s.pfc_no <> " . $pfc_no;
          } */
        $query = $query . $where;
        $data = parent::executeQuery($query);
        //$data = array_merge((array) $pfc_data, (array) $no_pfc_data);
        return $data;
    }

    public function seller_posted_ads_lists($pfc_no)
    {
        $query = " select s.id, s.name, s.pfc_no, date_format(s.created_date, '%d/%m/%Y %H:%i') as posted_date, 
                                (select img_name FROM tbl_post_ad_images where ad_id = s.id and is_image = 1 limit 0,1) as img
                                from tbl_post_ad s where s.is_deleted = 0
                                and s.pfc_no = " . $pfc_no;
        return parent::executeQuery($query);
    }

    public function get_user_chats($sender_pfc, $receiver_pfc, $ad_id)
    {
        $query = "select c.sent_from, c.seller_pfc_no, c.buyer_pfc_no, c.message, date_format(c.created_date, '%d/%m/%Y %H:%i:%s') as sent_at,

                                                    (CASE WHEN c.sent_from = 0 THEN c.sender_name else '' end) AS seller_name,
                                                    (CASE WHEN c.sent_from = 1 THEN c.sender_name else '' END) AS buyer_name,
                                                                  (CASE WHEN c.buyer_pfc_no <= 10000 THEN (
                                SELECT photo_url
                                FROM master_family_details
                                WHERE pfc_no = c.buyer_pfc_no AND relation_with_head = 'Self' limit 1) ELSE (
                                SELECT file_name
                                FROM tbl_nopfc_sahyog_users
                                WHERE non_pfc_no = c.buyer_pfc_no limit 1) END) AS buyer_image_url, 
                                          (CASE WHEN c.seller_pfc_no <= 10000 THEN (
                                SELECT photo_url
                                FROM master_family_details
                                WHERE pfc_no = c.seller_pfc_no AND relation_with_head = 'Self' limit 1) ELSE (
                                SELECT file_name
                                FROM tbl_nopfc_sahyog_users
                                WHERE non_pfc_no = c.seller_pfc_no limit 1) END) AS seller_image_url        from                                        
                            tbl_tc_chats c where ((c.seller_pfc_no = " . $sender_pfc . " or c.buyer_pfc_no = " . $sender_pfc . ") and (c.seller_pfc_no = " . $receiver_pfc . " or c.buyer_pfc_no = " . $receiver_pfc . ")) and c.ad_id = " . $ad_id . " order by c.created_date";
        return parent::executeQuery($query);
    }

    public function chats_initiated_by_pfc($pfc_no, $is_buyer)
    {
        if (!$is_buyer)
        {
            $query = "select s.id, s.name, date_format(s.created_date, '%d/%m/%Y %H:%i') as posted_date, 
                                (select img_name FROM tbl_post_ad_images where ad_id = s.id and is_image = 1 limit 0,1) as img 
                                from tbl_tc_chats ac JOIN tbl_post_ad s ON ac.ad_id = s.id
                                where ac.seller_pfc_no = " . $pfc_no . " GROUP BY ac.ad_id";
        }
        else
        {
            $query = "select s.id, s.name, date_format(s.created_date, '%d/%m/%Y %H:%i') as posted_date, 
                                (select img_name FROM tbl_post_ad_images where ad_id = s.id and is_image = 1 limit 0,1) as img 
                                from tbl_tc_chats ac JOIN tbl_post_ad s ON ac.ad_id = s.id
                                where ac.buyer_pfc_no = " . $pfc_no . " GROUP BY ac.ad_id";
        }
        return parent::executeQuery($query);
    }

    public function get_unread_messages_count($pfc_no)
    {
        $query = "select count(id) as unread_cnt from tbl_tc_chats where buyer_pfc_no = " . $pfc_no . " AND is_read = 0 group by buyer_pfc_no";
        $data = parent::executeQuery($query, true);
        return $data->unread_cnt;
    }

    public function get_user_chat_lists($ad_id, $pfc_no, $is_buyer)
    {
        if (!$is_buyer)
        {
            $query = "SELECT t1.buyer_pfc_no as pfc_no, t1.sender_name as name, (
                                    SELECT IFNULL(COUNT(id),0)
                                    FROM tbl_tc_chats
                                    WHERE buyer_pfc_no = t1.buyer_pfc_no AND sent_from = 1 AND is_read = 0 AND ad_id = " . $ad_id . ") AS unread_cnt
                                    FROM tbl_tc_chats t1
                                    WHERE t1.id IN(
                                    SELECT MAX(id)
                                    FROM tbl_tc_chats
                                    WHERE seller_pfc_no = " . $pfc_no . " AND ad_id = " . $ad_id . " AND sent_from = 1
                                    GROUP BY buyer_pfc_no);";
        }
        else
        {
            $query = "SELECT t1.seller_pfc_no as pfc_no, t1.sender_name as name, (
                                    SELECT IFNULL(COUNT(id),0)
                                    FROM tbl_tc_chats
                                    WHERE seller_pfc_no = t1.seller_pfc_no AND sent_from = 0 AND is_read = 0 AND ad_id = " . $ad_id . ") AS unread_cnt
                                    FROM tbl_tc_chats t1
                                    WHERE t1.id IN(
                                    SELECT MAX(id)
                                    FROM tbl_tc_chats
                                    WHERE buyer_pfc_no = " . $pfc_no . " AND ad_id = " . $ad_id . " AND sent_from = 0
                                    GROUP BY seller_pfc_no);";
        }
        return parent::executeQuery($query);
    }

    public function check_disclaimer($pfc_no, $is_from)
    {
        if ($is_from == "1")
        {
            $query = "SELECT disclaimer_approved as disclaimer_status FROM tbl_marketplace_profile WHERE pfc_no = " . $pfc_no . " LIMIT 1";
        }

        // trade center buyer
        if ($is_from == "2")
        {
            if ($pfc_no > 10000)
            {
                $query = "SELECT disclaimer_approved as disclaimer_status FROM tbl_nopfc_sahyog_users WHERE non_pfc_no = " . $pfc_no . " LIMIT 1";
            }
            else
            {
                $query = "SELECT tc_disclaimer_buyer as disclaimer_status FROM master_pfc_details WHERE is_exists = 1 AND pfc_no = " . $pfc_no . " LIMIT 1";
            }
        }
        $data = parent::executeQuery($query, true);
        return $data->disclaimer_status;
    }

    public function get_disclaimer_text($is_from)
    {
        $query = "SELECT disclaimer_text FROM tbl_disclaimer where module = " . $is_from;
        $data = parent::executeQuery($query, true);
        return $data->disclaimer_text;
    }

    public function get_hostel($pfc_no)
    {
        $query = "SELECT h.reference,h.id, h.pfc_no, h.name as applicant_id, h.office_name, 
                                (CASE WHEN h.status = 0 THEN 'Pending' WHEN h.status = 1 THEN 'Approved' WHEN h.status = 2 THEN 'Disapproved' END) AS `status`,  
                                h.status as actual_status,
                                DATE_FORMAT(h.created_date, '%Y/%m/%d %H:%i %p') AS cdate, h.created_date,
                                CASE WHEN h.pfc_no <= 10000 THEN CONCAT(fd.first_name,' ',fd.middle_name,' ', fd.family_surname) ELSE nsm.name END as applicant_name,
                                CASE WHEN h.pfc_no <= 10000 THEN fd.present_activity ELSE h.occupation END as occupation, 
                                CASE WHEN h.pfc_no <= 10000 THEN fd.mobile_no ELSE nsm.mobile_no END  as mobile_no,
                                CASE WHEN h.pfc_no <= 10000 THEN CONCAT(pd.address1,' ', pd.address2,' ',pd.address3) ELSE nsu.address END as address
                                FROM tbl_hostel_requests  h
                                LEFT JOIN master_family_details fd ON h.name = fd.id AND h.pfc_no <= 10000
                                LEFT JOIN tbl_nopfc_sahyog_members nsm ON h.name = nsm.id AND h.pfc_no > 10000
                                LEFT JOIN master_pfc_details pd ON h.pfc_no = pd.pfc_no AND pd.is_exists = 1 AND h.pfc_no <= 10000
                                LEFT JOIN tbl_nopfc_sahyog_users nsu ON h.pfc_no = nsu.non_pfc_no AND h.pfc_no > 10000 WHERE h.is_deleted = 0 AND h.pfc_no = " . $pfc_no;
        return parent::executeQuery($query);
    }

    public function get_marketplace_users_notification()
    {
        $query = "select device_id, device_type FROM tbl_devices d where d.pfc_no IN (
                            select pfc_no from  master_tbl_users u  
                            LEFT JOIN tbl_role_permissions r ON u.id = r.user_id
                            WHERE r.permission_id= 28)";
        return parent::executeQuery($query);
    }

    public function get_all_non_pfcs()
    {
        $query = "SELECT non_pfc_no, name, mobile_no, birthdate, email, file_name, extension, device_type, device_id  FROM tbl_nopfc_sahyog_users";
        return parent::executeQuery($query);
    }

    public function get_medical_requests($pfc_no)
    {
        $query = "select r.id, r.pfc_no, r.member_id, r.expense_type as expense_type_id, date_format(r.policy_date,'%d-%m-%Y') as policy_date, r.applicant_no, r.have_mediclaim, r.medical_amt, 
            r.hospital_name, r.insurance_company, r.account_name, r.bank_name, r.account_no, r.branch_name,
            r.total_amount, r.gst_amount, r.gross_total, 
                                CASE WHEN r.expense_type = 0 THEN 'Hospitalization Expense' WHEN r.expense_type = 1 THEN 'Health Insurance' WHEN r.expense_type = 2 THEN 'Regular Medicines' WHEN r.expense_type = 3 THEN 'COVID19 Hospitalization' WHEN r.expense_type = 4 THEN 'COVID19 Home Isolation' ELSE '' END as expense_type, 
                                r.status, '' as remarks,
                                (CASE when r.status = 0 then 'Pending' when r.status = 1 then 'Verified' when r.status = 2 then 'Approved' when r.status = 3 then 'Disapproved' else '' end) as status_text,
                                date_format(r.created_date,'%d-%m-%Y') as created_date,
                            r.ifsc_code, r.check_file_name, case when r.pfc_no < 10000 then concat(fd.first_name, ' ', fd.middle_name,' ', fd.family_surname) else nsm.name end as member_name, case when r.pfc_no < 10000 then fd.mobile_no else nsm.mobile_no end as mobile_no
                            from tbl_medical_requests r 
                            left join master_family_details fd ON fd.id = r.member_id AND r.pfc_no < 10000
                            left join tbl_nopfc_sahyog_members nsm ON nsm.id = r.member_id AND r.pfc_no > 10000
                            where r.pfc_no = " . $pfc_no . " and r.is_deleted = 0";
        return parent::executeQuery($query);
    }

    public function get_medical_files($request_id)
    {
        $query = " SELECT id, request_id, file_type, file_name,medical_amt FROM tbl_medical_files where request_id =  " . $request_id;
        return parent::executeQuery($query);
    }

    public function get_insurance_amount($request_id)
    {
        $query = "SELECT case when mi.pfc_no < 10000 then concat(fd.first_name,' ', fd.middle_name, ' ', fd.family_surname) ELSE nsm.name END as member_name, mi.member_id, mi.insurance_amount as insurance_amout 
                FROM tbl_medical_insurance mi 
                left join master_family_details fd ON mi.member_id = fd.id
                left join tbl_nopfc_sahyog_members nsm ON mi.member_id = nsm.id
                where mi.request_id =  " . $request_id;
        return parent::executeQuery($query);
    }

    public function check_request_exists($pfc_no, $member_id, $expense_type)
    {
        if ($expense_type == 1)
        {
            $query = "SELECT id FROM tbl_medical_requests 
                    WHERE is_deleted = 0 AND pfc_no = " . $pfc_no . " AND member_id = " . $member_id . 
                    " AND expense_type = " . $expense_type . " AND (status = 0 OR status = 1)";
                    // (status != 3 AND policy_date IS NOT NULL AND DATE_ADD(policy_date, INTERVAL 1 YEAR) > CURDATE())";
        }
        else
        {
            $query = "SELECT id FROM tbl_medical_requests 
                        WHERE is_deleted = 0 AND  pfc_no = " . $pfc_no . " AND member_id = " . $member_id . 
                        " AND expense_type = " . $expense_type . " AND (status = 0 OR status = 1)";
        }

        return parent::executeQuery($query);
    }

    public function get_pfc_user_details($pfc_no)
    {
        $query = "SELECT fd.id, fd.pfc_no, CONCAT(fd.first_name, ' ', fd.middle_name, ' ', fd.family_surname) as  name, 
                                '' as relation, concat(fd.address1, ' ', fd.address2,' ', fd.address3) as address, fd.city, 
                                (select mobile_no from master_pfc_mobile_no where is_deleted = 0 AND pfc_no = fd.pfc_no and mobile_name = 'Head') as mobile_no , 
                                (select email_address from master_pfc_emails where is_deleted = 0 AND pfc_no = fd.pfc_no limit 1) as email
                                FROM master_pfc_details fd
                                WHERE fd.is_exists = 1 AND fd.pfc_no = " . $pfc_no;
        return parent::executeQuery($query, TRUE);
    }

    public function get_pfc_member_details($non_pfc_no)
    {
        $query = "select fd.id, fd.pfc_no, concat(fd.first_name, ' ', fd.middle_name,' ', fd.family_surname) as name,
                                fd.relation_with_head as relation, fd.mobile_no, DATE_FORMAT(fd.birthdate,'%d-%m-%Y') as birthdate,
                                fd.gender, fd.photo_url as file_name, fd.present_activity as occupation
                                from master_family_details fd where fd.pfc_no =  " . $non_pfc_no;
        return parent::executeQuery($query);
    }

    public function check_seller_profile($mobile_no, $company_name)
    {
        $query = "SELECT id FROM tbl_marketplace_profile WHERE mobile_no = '" . $mobile_no . "' AND company_name = '" . $company_name . "'";
        $data = parent::executeQuery($query, true);
        return $data->id;
    }

    public function is_recruiter_company_exists($company_name, $mobile_no)
    {
        $query = "SELECT id FROM tbl_recruiter WHERE company_name = '" . $company_name . "'";
        $data = parent::executeQuery($query, true);
        return $data->id;
    }

    public function check_insurance_request($request_id,$pfc_no,$member_id)
    {
        $query = "SELECT id  FROM tbl_medical_insurance WHERE pfc_no = " . $pfc_no . " AND request_id = " . $request_id . " AND member_id = " . $member_id;
        return parent::executeQuery($query, TRUE);
    }

    /* UNITY QUERIES */

    public function get_search_result($pfc_no, $first_name, $middle_name, $family_surname, $vatani, $country, $city)
    {
        $query = "SELECT pd.pfc_no, pd.vatani, concat(pd.first_name, ' ', pd.middle_name, ' ', pd.family_surname) as name, 
                                concat(IFNULL(pd.address1,''), ' ', IFNULL(pd.address2,''), ' ', IFNULL(pd.address3,''), ' ', 
                                 IFNULL(pd.sub_city,''), ' ', IFNULL(pd.city,''), ' - ', IFNULL(pd.pincode,'')) as address,
                                 IFNULL(fd.file_name,'') as file_name,
                                IFNULL(pd.city,'') as city, IFNULL(pd.country,'') as country, IFNULL(pe.email_address,'') as email, IFNULL(pmn.mobile_no,'') as mobile_no
                                FROM master_pfc_details as pd
                                LEFT JOIN master_pfc_emails pe ON pe.is_deleted = 0 AND pd.pfc_no = pe.pfc_no
                                LEFT JOIN master_family_details fd ON fd.is_deleted = 0 AND pd.pfc_no = fd.pfc_no AND fd.is_exists = 1 AND fd.relation_with_head = 'SELF'
                                LEFT JOIN  master_pfc_mobile_no pmn on pmn.is_deleted = 0 AND pd.pfc_no = pmn.pfc_no and pmn.mobile_name = 'Head'";

        $where = " WHERE pd.is_exists = 1 ";
        if ($pfc_no != '')
        {
            $where .= " AND pd.pfc_no = " . $pfc_no;
        }

        if ($first_name != '')
        {
            $where .= " AND pd.first_name LIKE '%" . $first_name . "%'";
        }
        if ($middle_name != '')
        {
            $where .= " AND pd.middle_name LIKE '%" . $middle_name . "%'";
        }
        if ($family_surname != 0)
        {
            $where .= " AND pd.family_surname LIKE '%" . $family_surname . "%'";
        }
        if ($vatani != 0)
        {
            $where .= " AND pd.vatani LIKE '%" . $vatani . "%'";
        }
        if ($country != 0)
        {
            $where .= " AND pd.country LIKE '%" . $country . "%'";
        }
        if ($city != 0)
        {
            $where .= " AND pd.city LIKE '%" . $city . "%'";
        }

        $order_by = " ORDER BY pd.pfc_no ";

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

    public function get_family_members($pfc_no)
    {
        $query = " select id, pfc_no, first_name, middle_name, family_surname, mobile_no, send_sms, whatsapp, 
                                IFNULL(relation_with_head,'') as relation, IFNULL(gender,'') as gender, 
                                ifnull(marital_status,'') as marital_status, ifnull(DATE_FORMAT(birthdate, '%d/%m/%Y'),'') as birthdate, 
                                DATE_FORMAT(FROM_DAYS(DATEDIFF(CURRENT_DATE, birthdate)), '%y') as age, 
                                ifnull(degree,'') as degree, ifnull(study_detail,'') as study_detail, 
                                ifnull(present_activity,'') as present_activity, ifnull(blood_group,'') as blood_group, 
                                ifnull(fil_name, '') as fil_name, ifnull(fil_vatani, '') as fil_vatani, 
                                ifnull(DATE_FORMAT(death_date, '%d/%m/%Y'),'') as death_date, ifnull(file_name,'') as file_name,
                                CASE WHEN gender = 'M' THEN 'Male' WHEN gender = 'F' THEN 'Female' ELSE '' END as gender_name,
                                CASE WHEN send_sms = 1 THEN 'Yes' ELSE 'No' END as send_sms_name,
                                CASE WHEN whatsapp = 1 THEN 'Yes' ELSE 'No' END as whatsapp_name,
                                is_exists, CASE WHEN is_exists = '1' THEN 'Yes' ELSE 'No' END as active, file_name
                                from master_family_details";

        $where = " WHERE is_exists = 1 ";
        if ($pfc_no != '')
        {
            $where .= " AND pfc_no = " . $pfc_no;
        }

        $query = $query . $where;

        return parent::executeQuery($query);
    }
}
