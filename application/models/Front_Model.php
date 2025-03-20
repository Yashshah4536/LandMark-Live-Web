<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Front_model extends Core_Model
{
    /* New Functions by Shubhangi */

    public function get_news($gid)
    {
        $query = "SELECT n.id  as newsId, '' as fileUpload, u.name as postBy, n.group_id AS newsGroupId, n.type_id AS tid, n.template_id as templateId, t.name AS postType, g.name AS newsGroupName, g.text_color, n.content as description, n.created_date as postTime, DATE_FORMAT(n.created_date, '%d/%m/%Y') AS cdate
                                FROM tbl_news n
                                JOIN tbl_news_group g ON g.id = n.group_id
                                JOIN master_tbl_content_type t ON t.id = n.type_id 
                                JOIN master_tbl_users u on u.id = n.user_id ";
        $where = " WHERE n.is_deleted = 0 ";
        if ($gid <> 0)
        {
            $where = " AND n.group_id = " . $gid;
        }

        $query = $query . $where . " ORDER BY n.created_date DESC";
        return parent::executeQuery($query);
    }

    public function get_categories($module_id)
    {
        $query = "SELECT id, name FROM master_tbl_category WHERE is_parent = 1 AND module = " . $module_id;
        return parent::executeQuery($query);
    }

    public function check_pfc_no($pfc_no, $non_pfc = 0)
    {
        if ($non_pfc == 1)
        {
            $query = "SELECT mobile_no FROM tbl_nopfc_sahyog_users WHERE non_pfc_no = " . $pfc_no;
        }
        else
        {
            // get mobile number from social service user
            $query = "SELECT mobile as mobile_no FROM tbl_nopfc_users WHERE mobile = '" . $pfc_no . "'";
        }

        $data = parent::executeQuery($query, TRUE);
        return $data->mobile_no;
    }

    public function check_pfc_email($pfc_no, $non_pfc = 0)
    {
        if ($non_pfc == 1)
        {
            $query = "SELECT IFNULL(email, '') as email_address FROM tbl_nopfc_sahyog_users WHERE non_pfc_no = " . $pfc_no;
        }
        else
        {
            // get mobile number from social service user
            $query = "SELECT IFNULL(email, '') as email_address FROM tbl_nopfc_users WHERE mobile = '" . $pfc_no . "'";
        }
        
        $data = parent::executeQuery($query, TRUE);
        return $data->email_address;
    }

    /* End of New functions by Shubhangi */

    function getCategoryDetails()
    {

        $this->db->select('*');
        $this->db->from('tbl_cat');
        $this->db->where('parent_cat', 0);
        $this->db->where('isDeleted', 0);
        $this->db->where('module', 'sadharmik');
        $query = $this->db->get();
        $result = $query->result();
        return $result;
    }

    function geteduCategoryDetails()
    {

        $this->db->select('*');
        $this->db->from('tbl_cat');
        $this->db->where('parent_cat', 0);
        $this->db->where('isDeleted', 0);
        $this->db->where('module', 'education');
        $query = $this->db->get();
        $result = $query->result();
        return $result;
    }

    function getEventsDetails()
    {

        $this->db->select('*');
        $this->db->from('tbl_events');
        $query = $this->db->get();
        $result = $query->result();
        return $result;
    }

    function sendfinalrequest($data)
    {
        return $this->db->update('tbl_request', $data, array('pfc' => $_SESSION['PFC']));
    }

    function getSubmittedrequest()
    {

        $this->db->select('*');
        $this->db->from('tbl_request');
        $this->db->where('pfc', $_SESSION['PFC']);
        $this->db->where('flag', '');
        $this->db->order_by('id', 'DESC');
        $query = $this->db->get();
        $result = $query->result();
        return $result;
    }

    function getSubmittedfinalrequest()
    {

        $this->db->select('*');
        $this->db->from('tbl_request');
        $this->db->where('pfc', $_SESSION['PFC']);
        $this->db->where('flag', '1');
        $this->db->order_by('id', 'DESC');
        $query = $this->db->get();
        $result = $query->result();
        return $result;
    }

    function geteduSubmittedrequest()
    {

        $this->db->select('*');
        $this->db->from('tbl_education_request');
        $this->db->where('pfc', $_SESSION['PFC']);
        $this->db->where('flag', '');
        $query = $this->db->get();
        $result = $query->result();
        return $result;
    }

    function sendrequest($data)
    {
        return $this->db->insert('tbl_request', $data);
    }

    function sendedurequest($data)
    {
        return $this->db->insert('tbl_education_request', $data);
    }

    function senddonation($data)
    {
        return $this->db->insert('tbl_donation', $data);
    }

    function getFamilymembers($pfc)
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
    }

    function getCatdetail($id)
    {

        $this->db->select('*');
        $this->db->from('tbl_cat');
        $this->db->where('id', $id);
        $query = $this->db->get();
        $result = $query->result();
        return $result;
    }

    function getSubcat($id)
    {

        $this->db->select('*');
        $this->db->from('tbl_cat');
        $this->db->where('parent_cat', $id);
        $this->db->where('isDeleted', 0);
        $query = $this->db->get();
        $result = $query->result();
        return $result;
    }

    function deleterequest($id)
    {
        return $this->db->where('id', $id)->delete('tbl_request');
    }

    function deleteedurequest($id)
    {
        return $this->db->where('id', $id)->delete('tbl_education_request');
    }

    function sendedufinalrequest($data)
    {
        return $this->db->update('tbl_education_request', $data, array('pfc' => $_SESSION['PFC']));
    }

    function getNewsGroups($newsGroupId = 0)
    {
        $this->db->select('newsGroupId, newsGroupName, textcolor');
        $this->db->from('tbl_news_group');

        if (!empty($newsGroupId) && $newsGroupId <> 0)
        {
            $this->db->where('newsGroupId', $newsGroupId);
        }
        $query = $this->db->get();
        $result = $query->result();
        return $result;
    }

    function getNews($newsGroupId)
    {
        $this->db->select('*');
        $this->db->from('tbl_news');
        if (!empty($newsGroupId) && $newsGroupId <> 0)
        {
            $this->db->where('newsGroupId', $newsGroupId);
        }
        $query = $this->db->get();
        $result = $query->result();
        return $result;
    }

    /* UNITY FRONT END QUERIES START */

    public function get_search_data_lifeline($family_surname, $vatani, $sub_city, $city, $country)
    {
        $query = "SELECT pfc_no, vatani,
                    IFNULL(family_surname,'') as family_surname,
                    IFNULL(sub_city,'') as sub_city,
                    IFNULL(city,'') as city,
                    IFNULL(country,'') as country
                    FROM master_pfc_details";

        $where = " WHERE is_exists = 1 ";

        if ($family_surname != "")
        {
            $where .= " AND family_surname LIKE '%" . $family_surname . "%'";
        }
        
        if ($vatani != "")
        {
            $where .= " AND vatani LIKE '%" . $vatani . "%'";
        }
        
        if ($sub_city != "")
        {
            $where .= " AND sub_city LIKE '%" . $sub_city . "%'";
        }
        
        if ($city != "")
        {
            $where .= " AND city LIKE '%" . $city . "%'";
        }
        
        if ($country != "")
        {
            $where .= " AND country LIKE '%" . $country . "%'";
        }

        $order_by = " ORDER BY pfc_no ";

        $query = $query . $where . $order_by;

        return parent::executeQuery($query);
    }

    public function get_search_data_directory($first_name, $middle_name, $family_surname, $vatani, $sub_city, $city, $country)
    {
        $query = "SELECT pd.pfc_no, pd.vatani,
                    IFNULL(fd.first_name,'') as first_name,
                    IFNULL(fd.middle_name,'') as middle_name,
                    IFNULL(pd.family_surname,'') as family_surname,
                    IFNULL(pd.sub_city,'') as sub_city,
                    IFNULL(pd.city,'') as city,
                    IFNULL(pd.country,'') as country
                    FROM master_family_details fd
                    LEFT JOIN master_pfc_details pd ON pd.pfc_no = fd.pfc_no";

        $where = " WHERE fd.is_exists = 1 ";

        if ($first_name != "")
        {
            $where .= " AND fd.first_name = '" . $first_name . "'";
        }
        
        if ($middle_name != "")
        {
            $where .= " AND fd.middle_name = '" . $middle_name . "'";
        }
        
        if ($family_surname != "")
        {
            $where .= " AND pd.family_surname LIKE '%" . $family_surname . "%'";
        }
        
        if ($vatani != "")
        {
            $where .= " AND pd.vatani LIKE '%" . $vatani . "%'";
        }
        
        if ($sub_city != "")
        {
            $where .= " AND pd.sub_city LIKE '%" . $sub_city . "%'";
        }
        
        if ($city != "")
        {
            $where .= " AND pd.city LIKE '%" . $city . "%'";
        }
        
        if ($country != "")
        {
            $where .= " AND pd.country LIKE '%" . $country . "%'";
        }

        $order_by = " ORDER BY fd.pfc_no ";

        $query = $query . $where . $order_by;

        return parent::executeQuery($query);
    }

    public function get_search_result_lifeline($family_surname, $vatani, $sub_city, $city, $country, $blood_group, $min_age, $max_age)
    {
        $query = "SELECT pd.id, pd.pfc_no, pd.vatani, fd.blood_group, fd.gender,
                    IFNULL(DATE_FORMAT(fd.birthdate, '%d/%m/%Y'),'') as birthdate, 
                    TIMESTAMPDIFF(YEAR, fd.birthdate, CURDATE()) as age,
                    CONCAT(IFNULL(pd.sub_city,''), ', ', IFNULL(pd.city,''), ', ', IFNULL(pd.country,'')) as address,
                    IFNULL(pd.city,'') as city, IFNULL(pd.country,'') as country, 
                    IFNULL(fd.file_name,'') as file_name,
                    CONCAT(fd.first_name, ' ', fd.middle_name, ' ', fd.family_surname) as name,
                    CASE WHEN fd.mobile_no IS NULL OR fd.mobile_no = '' THEN
                        pmn.mobile_no
                    ELSE
                        fd.mobile_no
                    END as mobile_no,
                    CASE WHEN fd.mobile_no IS NULL OR fd.mobile_no = '' THEN
                        pmn.whatsapp
                    ELSE
                        fd.whatsapp
                    END as whatsapp
                    FROM master_pfc_details as pd
                    LEFT JOIN master_family_details fd ON pd.pfc_no = fd.pfc_no
                    LEFT JOIN master_pfc_mobile_no pmn ON fd.pfc_no = pmn.pfc_no and pmn.mobile_name = 'Head'";

        $where = " WHERE pd.is_exists = 1 AND fd.is_exists = 1 ";

        if ($family_surname != "")
        {
            $where .= " AND pd.family_surname LIKE '%" . $family_surname . "%'";
        }
        
        if ($vatani != "")
        {
            $where .= " AND pd.vatani LIKE '%" . $vatani . "%'";
        }
        
        if ($sub_city != "")
        {
            $where .= " AND pd.sub_city LIKE '%" . $sub_city . "%'";
        }
        
        if ($city != "")
        {
            $where .= " AND pd.city LIKE '%" . $city . "%'";
        }
        
        if ($country != "")
        {
            $where .= " AND pd.country LIKE '%" . $country . "%'";
        }

        if ($blood_group != "")
        {
            $where .= " AND fd.blood_group = '" . $blood_group . "'";
        }

        if ($min_age != "")
        {
            $where .= " AND TIMESTAMPDIFF(YEAR, fd.birthdate, CURDATE()) >= " . $min_age;
        }

        if ($max_age != "")
        {
            $where .= " AND TIMESTAMPDIFF(YEAR, fd.birthdate, CURDATE()) <= " . $max_age;
        }

        $order_by = " group by fd.id ORDER BY fd.blood_group";

        $query = $query . $where . $order_by;

        return parent::executeQuery($query);
    }

    public function get_search_result_directory($first_name, $middle_name, $family_surname, $sub_city, $city, $country, $gender, $mobile_no)
    {
        $query = "SELECT pd.id, pd.pfc_no, pd.vatani, fd.blood_group, fd.gender,
                    IFNULL(DATE_FORMAT(fd.birthdate, '%d/%m/%Y'),'') as birthdate, 
                    TIMESTAMPDIFF(YEAR, fd.birthdate, CURDATE()) as age,
                    CONCAT(IFNULL(pd.sub_city,''), ', ', IFNULL(pd.city,''), ', ', IFNULL(pd.country,'')) as address,
                    IFNULL(pd.city,'') as city, IFNULL(pd.country,'') as country, 
                    IFNULL(fd.file_name,'') as file_name,
                    CONCAT(fd.first_name, ' ', fd.middle_name, ' ', fd.family_surname) as name,
                    CASE WHEN fd.mobile_no IS NULL OR fd.mobile_no = '' THEN
                        pmn.mobile_no
                    ELSE
                        fd.mobile_no
                    END as mobile_no,
                    CASE WHEN fd.mobile_no IS NULL OR fd.mobile_no = '' THEN
                        pmn.whatsapp
                    ELSE
                        fd.whatsapp
                    END as whatsapp
                    FROM master_pfc_details as pd
                    LEFT JOIN master_family_details fd ON pd.pfc_no = fd.pfc_no
                    LEFT JOIN master_pfc_mobile_no pmn on fd.pfc_no = pmn.pfc_no and pmn.mobile_name = 'Head'";

        $where = " WHERE pd.is_exists = 1 AND fd.is_exists = 1 ";

        if ($first_name != "")
        {
            $where .= " AND fd.first_name = '" . $first_name . "'";
        }

        if ($middle_name != "")
        {
            $where .= " AND fd.middle_name = '" . $middle_name . "'";
        }

        if ($family_surname != "")
        {
            $where .= " AND pd.family_surname LIKE '%" . $family_surname . "%'";
        }
        
        if ($sub_city != "")
        {
            $where .= " AND pd.sub_city LIKE '%" . $sub_city . "%'";
        }
        
        if ($city != "")
        {
            $where .= " AND pd.city LIKE '%" . $city . "%'";
        }
        
        if ($country != "")
        {
            $where .= " AND pd.country LIKE '%" . $country . "%'";
        }

        if ($gender != "")
        {
            $where .= " AND fd.gender = '" . $gender . "'";
        }

        if ($mobile_no != "")
        {
            $where .= " AND fd.mobile_no LIKE '%" . $mobile_no . "%'";
        }

        $order_by = " group by fd.id ORDER BY fd.first_name";

        $query = $query . $where . $order_by;

        return parent::executeQuery($query);
    }

    public function get_search_data($pfc_no, $first_name, $middle_name, $family_surname, $vatani, $sub_city, $city, $country)
    {
        $query = "SELECT pfc_no, vatani,
                    IFNULL(first_name,'') as first_name,
                    IFNULL(middle_name,'') as middle_name,
                    IFNULL(family_surname,'') as family_surname,
                    IFNULL(sub_city,'') as sub_city,
                    IFNULL(city,'') as city,
                    IFNULL(country,'') as country
                    FROM master_pfc_details";

        $where = " WHERE is_exists = 1 ";

        if ($pfc_no != "")
        {
            $where .= " AND pfc_no = " . $pfc_no;
        }

        if ($first_name != "")
        {
            $where .= " AND first_name LIKE '%" . $first_name . "%'";
        }

        if ($middle_name != "")
        {
            $where .= " AND middle_name LIKE '%" . $middle_name . "%'";
        }

        if ($family_surname != "")
        {
            $where .= " AND family_surname LIKE '%" . $family_surname . "%'";
        }
        
        if ($vatani != "")
        {
            $where .= " AND vatani LIKE '%" . $vatani . "%'";
        }
        
        if ($sub_city != "")
        {
            $where .= " AND sub_city LIKE '%" . $sub_city . "%'";
        }
        
        if ($city != "")
        {
            $where .= " AND city LIKE '%" . $city . "%'";
        }
        
        if ($country != "")
        {
            $where .= " AND country LIKE '%" . $country . "%'";
        }

        $order_by = " ORDER BY pfc_no ";

        $query = $query . $where . $order_by;

        return parent::executeQuery($query);
    }

    public function get_search_result($pfc_no, $first_name, $middle_name, $family_surname, $vatani, $sub_city, $city, $country)
    {
        $query = "SELECT pd.id, pd.pfc_no, pd.vatani, 
                    CONCAT(pd.first_name, ' ', pd.middle_name, ' ', pd.family_surname) as name, 
                    CONCAT(IFNULL(pd.address1,''), ' ', IFNULL(pd.address2,''), ' ', IFNULL(pd.address3,''), ' ', IFNULL(pd.sub_city,''), ' ', IFNULL(pd.city,''), ' - ', IFNULL(pd.pincode,'')) as address,
                    IFNULL(pd.city,'') as city, IFNULL(pd.country,'') as country, 
                    IFNULL(pe.email_address,'') as email, IFNULL(pmn.mobile_no,'') as mobile_no, 
                    IFNULL(fd.file_name,'') as file_name,
                    CASE WHEN pd.updated_date IS NOT NULL THEN 
                        CASE WHEN MAX(fd1.updated_date) > pd.updated_date THEN 
                            MAX(fd1.updated_date) 
                        ELSE 
                            pd.updated_date 
                        END 
                    ELSE
                        MAX(fd1.updated_date)
                    END as last_updated_date
                    FROM master_pfc_details as pd
                    LEFT JOIN master_family_details fd ON pd.pfc_no = fd.pfc_no AND fd.is_exists = 1 AND fd.relation_with_head = 'SELF'
                    LEFT JOIN master_family_details fd1 ON pd.pfc_no = fd1.pfc_no
                    LEFT JOIN master_pfc_emails pe ON pd.pfc_no = pe.pfc_no
                    LEFT JOIN master_pfc_mobile_no pmn on pd.pfc_no = pmn.pfc_no and pmn.mobile_name = 'Head'";

        $where = " WHERE pd.is_exists = 1";

        if ($pfc_no != "")
        {
            $where .= " AND pd.pfc_no = " . $pfc_no;
        }

        if ($first_name != "")
        {
            $where .= " AND pd.first_name LIKE '%" . $first_name . "%'";
        }

        if ($middle_name != "")
        {
            $where .= " AND pd.middle_name LIKE '%" . $middle_name . "%'";
        }

        if ($family_surname != "")
        {
            $where .= " AND pd.family_surname LIKE '%" . $family_surname . "%'";
        }
        
        if ($vatani != "")
        {
            $where .= " AND pd.vatani LIKE '%" . $vatani . "%'";
        }
        
        if ($sub_city != "")
        {
            $where .= " AND pd.sub_city LIKE '%" . $sub_city . "%'";
        }
        
        if ($city != "")
        {
            $where .= " AND pd.city LIKE '%" . $city . "%'";
        }
        
        if ($country != "")
        {
            $where .= " AND pd.country LIKE '%" . $country . "%'";
        }

        $order_by = " group by fd1.pfc_no ORDER BY pd.pfc_no ";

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

        $where = " WHERE 1 = 1 ";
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

        $where = " WHERE 1 = 1 ";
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

        $where = " WHERE 1 = 1 ";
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
                                ifnull(marital_status,'') as marital_status, birthdate as actual_birthdate, ifnull(DATE_FORMAT(birthdate, '%d/%m/%Y'),'') as birthdate, 
                                TIMESTAMPDIFF(YEAR, birthdate, CURDATE()) as age,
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

    public function get_family_member_details($pfc_no, $member_id)
    {
        $query = " select id, first_name, middle_name, family_surname, mobile_no, send_sms, whatsapp, 
                                IFNULL(relation_with_head,'') as relation, IFNULL(gender,'') as gender, 
                                ifnull(marital_status,'') as marital_status, birthdate as actual_birthdate, ifnull(DATE_FORMAT(birthdate, '%d/%m/%Y'),'') as birthdate, 
                                TIMESTAMPDIFF(YEAR, birthdate, CURDATE()) as age,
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

    public function get_familyDetails($family_id)
    {
        $query = " select id, first_name, middle_name, family_surname, mobile_no, send_sms, whatsapp, 
                                IFNULL(relation_with_head,'') as relation, IFNULL(gender,'') as gender, 
                                ifnull(marital_status,'') as marital_status, birthdate as actual_birthdate, ifnull(DATE_FORMAT(birthdate, '%d/%m/%Y'),'') as birthdate, 
                                ifnull(degree,'') as degree, ifnull(study_detail,'') as study_detail, 
                                ifnull(present_activity,'') as present_activity, ifnull(blood_group,'') as blood_group, 
                                ifnull(fil_name, '') as fil_name, ifnull(fil_vatani, '') as fil_vatani, 
                                ifnull(DATE_FORMAT(death_date, '%d/%m/%Y'),'') as death_date, ifnull(file_name,'') as file_name,
                                CASE WHEN gender = 'M' THEN 'Male' WHEN gender = 'F' THEN 'Female' ELSE '' END as gender_name,
                                CASE WHEN send_sms = 1 THEN 'Yes' ELSE 'No' END as send_sms_name,
                                CASE WHEN whatsapp = 1 THEN 'Yes' ELSE 'No' END as whatsapp_name,
                                is_exists, CASE WHEN is_exists = '1' THEN 'Yes' ELSE 'No' END as active
                                from master_family_details where id = " . $family_id;

        return parent::executeQuery($query, true);
    }

    public function final_submit($pfc_no)
    {
        $query = "UPDATE tbl_pfc_requests SET is_confirm = 1, updated_date = '" . date('Y-m-d H:i:s') . "' WHERE pfc_no = " . $pfc_no . " AND status = 0 AND DATE_FORMAT(created_date, '%Y-%m-%d') = CURDATE()";

        $this->db->query($query);

        $query = "UPDATE master_family_details_tmp SET is_confirm = 1, updated_date = '" . date('Y-m-d H:i:s') . "' WHERE pfc_no = " . $pfc_no . " AND status = 0 AND pfc_exists = 1 AND DATE_FORMAT(created_date, '%Y-%m-%d') = CURDATE()";

        $this->db->query($query);

        $query = "UPDATE master_pfc_landline_no_tmp SET is_confirm = 1, updated_date = '" . date('Y-m-d H:i:s') . "' WHERE pfc_no = " . $pfc_no . " AND status = 0 AND pfc_exists = 1 AND DATE_FORMAT(created_date, '%Y-%m-%d') = CURDATE()";

        $this->db->query($query);

        $query = "UPDATE master_pfc_mobile_no_tmp SET is_confirm = 1, updated_date = '" . date('Y-m-d H:i:s') . "' WHERE pfc_no = " . $pfc_no . " AND status = 0 AND pfc_exists = 1 AND DATE_FORMAT(created_date, '%Y-%m-%d') = CURDATE()";

        $this->db->query($query);

        $query = "UPDATE master_pfc_emails_tmp SET is_confirm = 1, updated_date = '" . date('Y-m-d H:i:s') . "' WHERE pfc_no = " . $pfc_no . " AND status = 0 AND pfc_exists = 1 AND DATE_FORMAT(created_date, '%Y-%m-%d') = CURDATE()";

        $this->db->query($query);
    }

    public function get_visitor_details($event_id, $mobile_no)
    {
        $query = "SELECT * FROM tbl_visitors WHERE event_id = " . $event_id . " AND mobile_no LIKE '%" . $mobile_no . "'";

        return parent::executeQuery($query, true);
    }

    public function get_visitor_registration_no($event_id)
    {
        $query = "SELECT MAX(registration_no) + 1 as registration_number FROM tbl_visitors WHERE event_id = " . $event_id;

        $data = parent::executeQuery($query, true);

        if (empty($data->registration_number))
            return 1001;
        else
            return $data->registration_number;
    }

    public function get_melap_search_result($number, $gender, $from_year, $to_year, $name, $father_name, $mother_name, $family_surnames, $degree, $marital_status, $from_height, $to_height)
    {
        $query = "SELECT *,
                    TIMESTAMPDIFF(YEAR, Date_of_Birth, CURDATE()) as age
                    FROM melap_import";

        $where = " WHERE Is_Active = 1";

        if ($number != "")
        {
            $where .= " AND SN = " . $number;
        }

        if ($gender != "")
        {
            $where .= " AND Sex = '" . $gender . "'";
        }

        if ($from_year != "")
        {
            $where .= " AND YEAR(Date_Of_Birth) >= " . $from_year;
        }

        if ($to_year != "")
        {
            $where .= " AND YEAR(Date_Of_Birth) <= " . $to_year;
        }
        
        if ($name != "")
        {
            $where .= " AND Candidate_Name = '" . $name . "'";
        }
        
        if ($father_name != "")
        {
            $where .= " AND Father_Name = '" . $father_name . "'";
        }
        
        if ($mother_name != "")
        {
            $where .= " AND Mother_Name = '" . $mother_name . "'";
        }
        
        if ($family_surnames != "")
        {
            $where .= " AND Family_Surname IN ('" . $family_surnames . "')";
        }
        
        if ($degree != "")
        {
            $where .= " AND Degree IN ('" . $degree . "')";
        }
        
        if ($marital_status != "")
        {
            $where .= " AND Maritial_Status IN ('" . $marital_status . "')";
        }
        
        if ($from_height != "")
        {
            $where .= " AND Height >= " . $from_height;
        }
        
        if ($to_height != "")
        {
            $where .= " AND Height <= " . $to_height;
        }
        
        $order_by = " ORDER BY SN";

        $query = $query . $where . $order_by;

        return parent::executeQuery($query);
    }

    public function get_melap_details($id, $pfc_no = '')
    {
        $query = "SELECT *,
                    DATE_FORMAT(Date_of_Birth, '%d/%m/%Y') as birthdate,
                    TIMESTAMPDIFF(YEAR, Date_of_Birth, CURDATE()) as age,
                    DATE_FORMAT(updated_on, '%d/%m/%Y') as udate
                    FROM melap_import
                    WHERE Is_Active = 1 AND SN = " . $id;

        if ($pfc_no != '')
        {
            $query .= " AND Landmark_Pfc = " . $pfc_no;
        }

        return parent::executeQuery($query, TRUE);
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
    }

    public function get_group($group_code)
    {
        $query = "SELECT id, CONCAT(lpad(id,2,'0'), group_name) as group_name, group_details, created_by, DATE_FORMAT(created_date, '%d/%m/%Y') as created_date FROM master_groups WHERE group_name = '" . $group_code . "'";

        return parent::executeQuery($query, true)->group_name;
    }*/
}

?>