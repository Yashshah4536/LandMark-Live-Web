<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of Core_Model
 *
 * @author DELL-PC
 */
if (!defined('BASEPATH'))
{
    exit('No direct script access allowed');
}

class Core_Model extends CI_Model
{

    protected $_table_name = "";
    protected $_primary_key = "";
    protected $_primary_filter = "";
    protected $_order_by = "";
    public $rules = array();

    function __construct()
    {
        parent::__construct();
    }

    public function selectData($id = NULL, $single = FALSE, $fields = '*')
    {
        try
        {
            if ($id != NULL)
            {
                $filter = $this->_primary_filter;
                $id = $filter($id);
                $this->db->where($this->_primary_key, $id);
                $method = 'row';
            }
            elseif ($single == TRUE)
            {
                $method = 'row';
            }
            else
            {
                $method = 'result';
            }

            $this->db->order_by($this->_order_by);
            return $this->db->get($this->_table_name)->$method();
        }
        catch (PDOException $error)
        {
            echo 'ERROR: ' . $error->getMessage() . ' in ' . __FUNCTION__;
        }
    }

    public function get_order_by($array = NULL)
    {
        try
        {
            if ($array != NULL)
            {
                $this->db->select()->from($this->_table_name)->where($array)->order_by($this->_order_by);
                $query = $this->db->get();
                return $query->result();
            }
            else
            {
                $this->db->select()->from($this->_table_name)->order_by($this->_order_by);
                $query = $this->db->get();
                return $query->result();
            }
        }
        catch (PDOException $error)
        {
            echo 'ERROR: ' . $error->getMessage() . ' in ' . __FUNCTION__;
        }
    }

    public function get($array = NULL, $fields = '*', $single_row = FALSE, $order_by = NULL)
    {
        try
        {
            if ($order_by <> NULL)
            {
                $this->_order_by = $order_by;
            }
            // return multiple rows with condition
            if ($array != NULL)
            {
                $this->db->select($fields)->from($this->_table_name)->where($array)->order_by($this->_order_by);
            }
            else
            {
                $this->db->select($fields)->from($this->_table_name)->order_by($this->_order_by);
            }
            $query = $this->db->get();
            if ($single_row)
            {
                return $query->row();
            }
            else
            {
                return $query->result();
            }
        }
        catch (PDOException $error)
        {
            echo 'ERROR: ' . $error->getMessage() . ' in ' . __FUNCTION__;
        }
    }

    public function get_single($array = NULL, $fields = '*')
    {
        try
        {
            if ($array != NULL)
            {
                $this->db->select($fields)->from($this->_table_name)->where($array);
                $query = $this->db->get();
                return $query->row();
            }
            else
            {
                $this->db->select($fields)->from($this->_table_name)->order_by($this->_order_by);
                $query = $this->db->get();
                return $query->result();
            }
        }
        catch (PDOException $error)
        {
            echo 'ERROR: ' . $error->getMessage() . ' in ' . __FUNCTION__;
        }
    }

    public function insert($array)
    {
        try
        {
            $array = $this->getDatabseFields($array, $this->_table_name);
            $this->db->insert($this->_table_name, $array);
            $id = $this->db->insert_id();
            return $id;
        }
        catch (PDOException $error)
        {
            echo 'ERROR: ' . $error->getMessage() . ' in ' . __FUNCTION__;
        }
    }

    public function update($data, $id = NULL)
    {
        try
        {
            $filter = $this->_primary_filter;
            /* $id = $filter($id); */
            $data = $this->getDatabseFields($data, $this->_table_name);
            $this->db->set($data);
            $this->db->where($this->_primary_key, $id);
            $this->db->update($this->_table_name);
        }
        catch (PDOException $error)
        {
            echo 'ERROR: ' . $error->getMessage() . ' in ' . __FUNCTION__;
        }
    }

    public function update_by_where($data, $where_array)
    {
        try
        {
            $filter = $this->_primary_filter;
            $data = $this->getDatabseFields($data, $this->_table_name);
            $this->db->set($data);
            $this->db->where($where_array);
            $this->db->update($this->_table_name);
        }
        catch (PDOException $error)
        {
            echo 'ERROR: ' . $error->getMessage() . ' in ' . __FUNCTION__;
        }
    }

    public function getDatabseFields($postData, $tableName = '')
    {
        try
        {
            if (empty($tableName))
            {
                $tableName = $this->_table;
            }

            $table_fields = $this->getFields($tableName);

            $final = array_intersect_key($postData, $table_fields);

            return $final;
        }
        catch (PDOException $error)
        {
            echo 'ERROR: ' . $error->getMessage() . ' in ' . __FUNCTION__;
        }
    }

    public function getFields($tableName = '')
    {
        try
        {
            $query = $this->db->query("SHOW COLUMNS FROM " . $tableName);
            foreach ($query->result() as $row)
            {
                $table_fields[$row->Field] = $row->Field;
            }
            return $table_fields;
        }
        catch (PDOException $error)
        {
            echo 'ERROR: ' . $error->getMessage() . ' in ' . __FUNCTION__;
        }
    }

    public function delete($id)
    {
        try
        {
            $filter = $this->_primary_filter;
            $id = $filter($id);

            if (!$id)
            {
                return FALSE;
            }
            $this->db->where($this->_primary_key, $id);
            $this->db->limit(1);
            $this->db->delete($this->_table_name);
        }
        catch (PDOException $error)
        {
            echo 'ERROR: ' . $error->getMessage() . ' in ' . __FUNCTION__;
        }
    }

    public function delete_by_where($array, $limit = 1)
    {
        try
        {
            $this->db->where($array);
            $this->db->limit($limit);
            $this->db->delete($this->_table_name);
        }
        catch (PDOException $error)
        {
            echo 'ERROR: ' . $error->getMessage() . ' in ' . __FUNCTION__;
        }
    }

    public function hash($string)
    {
        try
        {
            return hash("sha512", $string . config_item("encryption_key"));
        }
        catch (PDOException $error)
        {
            echo 'ERROR: ' . $error->getMessage() . ' in ' . __FUNCTION__;
        }
    }

    public function get_by_table_name($tableName = '', $order = '', $array = NULL, $fields = '*')
    {
        try
        {
            if ($array != NULL)
            {
                $this->db->where($array);
            }
            $method = 'result';
            $this->db->order_by($order);
            return $this->db->get($tableName)->$method();
        }
        catch (PDOException $error)
        {
            echo 'ERROR: ' . $error->getMessage() . ' in ' . __FUNCTION__;
        }
    }

    public function executeQuery($query, $single = NULL)
    {
        try
        {
            if ($single == 1)
            {
                return $this->db->query($query)->row();
            }
            else
            {
                return $this->db->query($query)->result();
            }
        }
        catch (PDOException $error)
        {
            echo 'ERROR: ' . $error->getMessage() . ' in ' . __FUNCTION__;
        }
    }

    /*     * ********************************************************************* */

    public function get_chat($array = NULL, $fields = '*')
    {
        $this->db2 = $this->load->database('new_db', TRUE);
        try
        {
            if ($array != NULL)
            {
                $this->db2->select($fields)->from($this->_table_name)->where($array);
            }
            else
            {
                $this->db2->select($fields)->from($this->_table_name);
            }
            $query = $this->db2->get();
            return $query->result();
        }
        catch (PDOException $error)
        {
            echo 'ERROR: ' . $error->getMessage() . ' in ' . __FUNCTION__;
        }
    }

    public function insert_chat($array)
    {
        $this->db2 = $this->load->database('new_db', TRUE);
        try
        {
            $array = $this->getDatabseFields_chat($array, $this->_table_name);
            $this->db2->insert($this->_table_name, $array);
            $id = $this->db2->insert_id();
            return $id;
        }
        catch (PDOException $error)
        {
            echo 'ERROR: ' . $error->getMessage() . ' in ' . __FUNCTION__;
        }
    }

    public function update_by_where_chat($data, $where_array)
    {
        $this->db2 = $this->load->database('new_db', TRUE);
        try
        {
            $filter = $this->_primary_filter;
            $data = $this->getDatabseFields_chat($data, $this->_table_name);
            $this->db2->set($data);
            $this->db2->where($where_array);
            $this->db2->update($this->_table_name);
        }
        catch (PDOException $error)
        {
            echo 'ERROR: ' . $error->getMessage() . ' in ' . __FUNCTION__;
        }
    }

    public function getDatabseFields_chat($postData, $tableName = '')
    {
        try
        {
            if (empty($tableName))
            {
                $tableName = $this->_table;
            }

            $table_fields = $this->getFields_chat($tableName);

            $final = array_intersect_key($postData, $table_fields);

            return $final;
        }
        catch (PDOException $error)
        {
            echo 'ERROR: ' . $error->getMessage() . ' in ' . __FUNCTION__;
        }
    }

    public function getFields_chat($tableName = '')
    {
        $this->db2 = $this->load->database('new_db', TRUE);
        try
        {
            $query = $this->db2->query("SHOW COLUMNS FROM " . $tableName);
            foreach ($query->result() as $row)
            {
                $table_fields[$row->Field] = $row->Field;
            }
            return $table_fields;
        }
        catch (PDOException $error)
        {
            echo 'ERROR: ' . $error->getMessage() . ' in ' . __FUNCTION__;
        }
    }

    public function executeQuery_chat($query)
    {
        $this->db2 = $this->load->database('new_db', TRUE);
        try
        {
            return $this->db2->query($query)->result();
        }
        catch (PDOException $error)
        {
            echo 'ERROR: ' . $error->getMessage() . ' in ' . __FUNCTION__;
        }
    }

}
