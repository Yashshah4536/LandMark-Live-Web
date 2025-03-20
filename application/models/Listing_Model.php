<?php

class Listing_Model extends Core_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    public function city_list()
    {
        $query = "SELECT id, name FROM master_tbl_cities WHERE is_deleted = 0 ORDER BY ID";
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

    public function city_details($id)
    {
        $query = "SELECT id, name  FROM master_tbl_cities WHERE id = " . $id;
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

    public function area_list()
    {
        $query = "SELECT a.id, a.name, c.name as cname FROM master_tbl_areas a JOIN master_tbl_cities c ON a.city_id = c.id WHERE a.is_deleted = 0 ORDER BY a.ID";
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

    public function area_details($id)
    {
        $query = "SELECT a.id, a.name, c.id as cid,  c.name as cname FROM master_tbl_areas a JOIN master_tbl_cities c ON a.city_id = c.id  WHERE a.id = " . $id;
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

    public function item_list()
    {
        $query = "SELECT id, name, unit FROM master_tbl_items WHERE is_deleted = 0 ORDER BY ID";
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

    public function item_details($id)
    {
        $query = "SELECT id, name, unit  FROM master_tbl_items WHERE id = " . $id;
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

    public function vendor_list()
    {
        //$query = "SELECT v.id, v.name, v.mobile_no as mobile, v.address, v.email,  c.name as cname, a.name as aname FROM master_tbl_vendors v LEFT JOIN master_tbl_areas a ON a.id = v.area_id LEFT JOIN master_tbl_cities c ON v.city_id = c.id WHERE v.is_deleted = 0 ORDER BY v.ID";
        $query = "SELECT v.*, 
                (SELECT name FROM master_tbl_cities WHERE id = v.city_id) as cname, 
                (SELECT name FROM master_tbl_areas WHERE id = v.area_id) as aname, 
                (SELECT COUNT(r.pfc_no) FROM tbl_sahyog_requests r WHERE r.vendor_id = v.id) as fcnt, 
                (
                    SELECT count(*) FROM tbl_sahyog_requests r1 
                    LEFT JOIN tbl_sahyog_request_members rmc on r1.id = rmc.request_id 
                    WHERE r1.vendor_id = v.id AND rmc.status = 1 AND rmc.category_id = 2
                ) as mcnt 
                FROM master_tbl_vendors v 
                WHERE v.is_deleted = 0 ORDER BY v.id";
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

    public function vendor_details($id)
    {
        $query = "SELECT v.*,
                    (SELECT name FROM master_tbl_cities WHERE id = v.city_id) as cname, 
                    (SELECT name FROM master_tbl_areas WHERE id = v.area_id) as aname
                    FROM master_tbl_vendors v
                    WHERE v.id = " . $id;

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

    public function vendor_items_list()
    {
        $query = "SELECT vi.id, vi.vendor_id, vi.item_id, 
                        upper(v.name) AS vendor_name, upper(i.name) AS item_name, upper(i.unit) AS item_unit
                        FROM tbl_vendor_items vi
                        JOIN master_tbl_vendors v ON v.id = vi.vendor_id
                        JOIN master_tbl_items i ON i.id = vi.item_id WHERE vi.is_deleted = 0 ORDER BY vendor_name ASC";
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

    public function vendor_items_details($id)
    {
        $query = "SELECT vi.id, vi.vendor_id, vi.item_id, 
                        v.name AS vendor_name, i.name AS item_name, i.unit as item_unit
                        FROM tbl_vendor_items vi
                        JOIN master_tbl_vendors v ON v.id = vi.vendor_id
                        JOIN master_tbl_items i ON i.id = vi.item_id WHERE vi.id = " . $id;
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

    public function category_list()
    {
        $query = "SELECT e.id, e.name,m.name as mname,e.parent_id FROM master_tbl_category e left join master_tbl_category m on e.parent_id=m.id WHERE e.is_deleted = 0 and e.module = 0 ORDER BY e.parent_id";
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

    public function category_list_parent()
    {
        $query = "SELECT id, name,parent_id  FROM master_tbl_category WHERE is_parent = 1 and module = 0 order by name ";
        $data = $this->db->query($query); //parent::executeQuery($query);
        if (empty($data))
        {
            return array();
        }
        else
        {
            return $data->result_array();
        }
    }

    public function trade_center_category_list()
    {
        $query = "SELECT id, name, created_date, date_format(created_date, '%d/%m/%Y') as cdate FROM master_tbl_trade_center_category WHERE is_deleted= 0 order by id desc";
        $data = $this->db->query($query); //parent::executeQuery($query);
        if (empty($data))
        {
            return array();
        }
        else
        {
            return $data->result_array();
        }
    }
     public function trade_center_category_details($id)
    {
        $query = "SELECT id, name   FROM master_tbl_trade_center_category WHERE id = " . $id;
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

    public function category_details($id)
    {
        $query = "SELECT id, name,parent_id  FROM master_tbl_category WHERE id = " . $id;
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
		
		
    public function payment_list()
    {
        $query = "SELECT erp.id, e.pfc_no, UPPER(e.bank) AS bank, UPPER(e.account_name) AS account_name, 
                    e.account_no, UPPER(e.branch_name) AS branch_name, UPPER(e.ifsc_code) AS ifsc_code, 
                    CASE WHEN e.pfc_no >= 10000 THEN
                        (SELECT name FROM tbl_nopfc_sahyog_members where non_pfc_no = e.pfc_no AND id = e.applicant_name) 
                    ELSE 
                        (SELECT CONCAT(fd.first_name, ' ', fd.middle_name, ' ', fd.family_surname) as applicant_name FROM master_family_details fd WHERE fd.id = e.applicant_name) 
                    END as applicant_name, erp.paid_amount AS approved_amt
                    FROM tbl_education_requests e
                    JOIN tbl_education_requests_payment erp ON e.id = erp.request_id
                    WHERE e.status = 1 AND erp.paid_date = '0000-00-00 00:00:00'";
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

    public function payment_report_list($start_date = '', $end_date = '', $expense_type = '')
    {
        $query = "SELECT erp.id, e.pfc_no, SUM(erp.paid_amount) AS paid_amount, 
                    CASE WHEN e.pfc_no >= 10000 THEN
                        (SELECT name FROM tbl_nopfc_sahyog_members where non_pfc_no = e.pfc_no AND id = e.applicant_name) 
                    ELSE 
                        (SELECT CONCAT(fd.first_name, ' ', fd.middle_name, ' ', fd.family_surname) as applicant_name FROM master_family_details fd WHERE fd.id = e.applicant_name) 
                    END as applicant_name,
                    (SELECT name FROM master_tbl_category WHERE id = e.category_id) as category,
                    (SELECT name FROM master_tbl_category WHERE id = e.sub_category_id) as sub_category,
                    e.applicant_amt as applied_amount,
                    e.approved_amt as approved_amount,
                    DATE_FORMAT(erp.paid_date,'%d/%m/%Y') as paid_date,
                    DATE_FORMAT(e.created_date,'%d/%m/%Y') as application_date
                    FROM tbl_education_requests e
                    LEFT JOIN tbl_education_requests_payment erp ON e.id = erp.request_id
                    WHERE erp.paid_date != '0000-00-00 00:00:00'";

        if ($expense_type != '')
        {
            $query .= " AND e.category_id = " . $expense_type;
        }

        if ($start_date != '' && $end_date != '')
        {
            $query .= " AND erp.paid_date BETWEEN '" . $start_date . "' AND '" . $end_date . "'";
        }

        $query .= " GROUP BY e.id";

        return parent::executeQuery($query);
    }

    public function payment_report_total($start_date = '', $end_date = '')
    {
        $query = "SELECT erp.paid_date
                    FROM tbl_education_requests_payment erp
                    WHERE erp.paid_date != '0000-00-00 00:00:00'";

        if ($start_date != '' && $end_date != '')
        {
            $query .= " AND erp.paid_date BETWEEN '" . $start_date . "' AND '" . $end_date . "'";
        }

        $query .= " GROUP BY erp.paid_date ORDER BY erp.paid_date";

        $data = parent::executeQuery($query);

        foreach ($data as $list)
        {
            $query1 = "SELECT e.category_id, 
                        IFNULL(COUNT(erp.id), 0) AS count, 
                        IFNULL(SUM(erp.paid_amount), 0.00) AS paid_amount,
                        CASE WHEN e.category_id = 8 THEN 
                            'UG' 
                        WHEN e.category_id = 9 THEN 
                            'SCH' 
                        WHEN e.category_id = 18 THEN 
                            'SCH' 
                        WHEN e.category_id = 23 THEN 
                            'PG' 
                        ELSE '' END as category_code,
                        CASE WHEN e.category_id = 8 THEN 
                            'Undergraduate Amount' 
                        WHEN e.category_id = 9 THEN 
                            'Scholarship' 
                        WHEN e.category_id = 18 THEN 
                            'Scholarship' 
                        WHEN e.category_id = 23 THEN 
                            'Post Graduate Amount' 
                        ELSE '' END as category_name
                        FROM tbl_education_requests e
                        LEFT JOIN tbl_education_requests_payment erp ON e.id = erp.request_id
                        WHERE erp.paid_date = '" . $list->paid_date . "'
                         GROUP BY e.category_id";

            $query = "SELECT table1.category_id, table1.category_code, table1.category_name,
                        IFNULL(SUM(table1.count), 0) AS count, 
                        IFNULL(SUM(table1.paid_amount), 0.00) AS paid_amount
                        FROM 
                        (" . $query1 . ")
                         table1
                         GROUP BY table1.category_code";

            $list->payments = parent::executeQuery($query);
        }

        return $data;
    }
    
    public function medical_payment_list()
    {
        $query = "SELECT mrp.id, CASE WHEN e.pfc_no >= 10000 THEN
                                (SELECT name FROM tbl_nopfc_sahyog_members where non_pfc_no = e.pfc_no AND id = e.member_id) ELSE 
                                (SELECT CONCAT(fd.first_name, ' ', fd.middle_name, ' ', fd.family_surname) as applicant_name FROM master_family_details fd WHERE fd.id = e.member_id) 
                                END as applicant_name,
                                CASE WHEN e.expense_type = 0 THEN 'Hospitalization Expense' WHEN e.expense_type = 1 THEN 'Health Insurance' WHEN e.expense_type = 2 THEN 'Regular Medicines' WHEN e.expense_type = 3 THEN 'COVID19 Hospitalization' WHEN e.expense_type = 4 THEN 'COVID19 Home Isolation' ELSE '' END as expense_type,
                                e.pfc_no, mrp.paid_amount AS approved_amt,
                                DATE_FORMAT(mrp.paid_initiate_date,'%d/%m/%Y') as paid_initiate_date
                                FROM tbl_medical_requests e
                                JOIN tbl_medical_requests_payments mrp ON e.id = mrp.request_id
                                WHERE e.status = 2 AND mrp.paid_date IS NULL";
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
    
    public function medical_payment_report_list($start_date = '', $end_date = '', $expense_type = '')
    {
        $query = "SELECT mrp.id, e.pfc_no, SUM(mrp.paid_amount) AS paid_amount,
                        CASE WHEN e.pfc_no >= 10000 THEN
                            (SELECT name FROM tbl_nopfc_sahyog_members where non_pfc_no = e.pfc_no AND id = e.member_id) 
                        ELSE 
                            (SELECT CONCAT(fd.first_name, ' ', fd.middle_name, ' ', fd.family_surname) as applicant_name FROM master_family_details fd WHERE fd.id = e.member_id) 
                        END as applicant_name,
                        CASE WHEN e.expense_type = 0 THEN 
                            'Hospitalization Expense' 
                        WHEN e.expense_type = 1 THEN 
                            'Health Insurance' 
                        WHEN e.expense_type = 2 THEN 
                            'Regular Medicines' 
                        WHEN e.expense_type = 3 THEN 
                            'COVID19 Hospitalization' 
                        WHEN e.expense_type = 4 THEN 
                            'COVID19 Home Isolation' 
                        ELSE '' END as expense_type,
                        CASE WHEN e.expense_type = 1 THEN  
                            (select sum(insurance_amount) from tbl_medical_insurance where request_id = e.id) 
                        ELSE
                            (select sum(medical_amt) from tbl_medical_files where request_id = e.id)
                        END as applied_amount,
                        CASE WHEN e.expense_type = 1 THEN  
                            (select sum(verified_amt) from tbl_medical_insurance where request_id = e.id) 
                        ELSE
                            (select sum(verified_amt) from tbl_medical_files where request_id = e.id)
                        END as verified_amount,
                        e.approved_amt as approved_amount,
                        DATE_FORMAT(mrp.paid_date,'%d/%m/%Y') as paid_date,
                        DATE_FORMAT(e.created_date,'%d/%m/%Y') as application_date
                        FROM tbl_medical_requests e
                        LEFT JOIN tbl_medical_requests_payments mrp ON e.id = mrp.request_id
                        WHERE mrp.paid_date IS NOT NULL";

        if ($expense_type != '')
        {
            $query .= " AND e.expense_type = " . $expense_type;
        }

        if ($start_date != '' && $end_date != '')
        {
            $query .= " AND mrp.paid_date BETWEEN '" . $start_date . "' AND '" . $end_date . "'";
        }

        $query .= " GROUP BY e.id";

        return parent::executeQuery($query);
    }
    
    public function medical_payment_report_total($start_date = '', $end_date = '')
    {
        $query = "SELECT mrp.paid_date
                        FROM tbl_medical_requests_payments mrp
                        WHERE mrp.paid_date IS NOT NULL";

        if ($start_date != '' && $end_date != '')
        {
            $query .= " AND mrp.paid_date BETWEEN '" . $start_date . "' AND '" . $end_date . "'";
        }

        $query .= " GROUP BY mrp.paid_date ORDER BY mrp.paid_date";

        $data = parent::executeQuery($query);

        foreach ($data as $list) 
        {
            $query = "SELECT e.expense_type, IFNULL(COUNT(mrp.id), 0) as count, IFNULL(SUM(mrp.paid_amount), 0.00) AS paid_amount,
                        CASE WHEN e.expense_type = 0 THEN 
                            'HE' 
                        WHEN e.expense_type = 1 THEN 
                            'HI' 
                        WHEN e.expense_type = 2 THEN 
                            'RM' 
                        WHEN e.expense_type = 3 THEN 
                            'CH' 
                        WHEN e.expense_type = 4 THEN 
                            'CHI' 
                        ELSE '' END as expense_type_code,
                        CASE WHEN e.expense_type = 0 THEN 
                            'Hospitalisation Expenses' 
                        WHEN e.expense_type = 1 THEN 
                            'Health Insurance' 
                        WHEN e.expense_type = 2 THEN 
                            'Regular Medicines' 
                        WHEN e.expense_type = 3 THEN 
                            'Covid-19 Hospitalisation' 
                        WHEN e.expense_type = 4 THEN 
                            'Home Quarantine' 
                        ELSE '' END as expense_type_name
                        FROM tbl_medical_requests e
                        LEFT JOIN tbl_medical_requests_payments mrp ON e.id = mrp.request_id
                        WHERE mrp.paid_date = '" . $list->paid_date . "'
                         GROUP BY e.expense_type";

            $list->payments = parent::executeQuery($query);
        }

        return $data;
    }

    public function disclaimer_list()
    {
        $query = "SELECT id, module, disclaimer_text as content, date_format(created_date, '%d/%m/%Y') as cdate FROM tbl_disclaimer WHERE is_deleted = 0 ORDER BY ID";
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

    public function disclaimer_details($id)
    {
        $query = "SELECT id, module, disclaimer_text as content  FROM tbl_disclaimer WHERE id = " . $id;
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
}
