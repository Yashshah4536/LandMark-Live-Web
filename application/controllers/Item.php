<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Item extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $data['module'] = 'items/index';
        $data['module_title'] = "Item Management";
        $data['page_title'] = CLIENT_NAME . " - Item management";
        $data['current_page'] = "item";
        $this->load->view('index', $data);
    }

    public function lists()
    {
        $data = $this->listing_model->item_list();
        $result['status'] = TRUE;
        $result['data'] = $data;
        $result['current_page'] = "item";
        echo json_encode($result);
    }

    public function edit()
    {
        $data['data'] = $this->listing_model->item_details($this->input->post('id'));
        $data['current_page'] = "item";
        echo json_encode($data);
    }

    public function manage()
    {
        $id = $this->input->post('id');
        $params = array();
        $params['name'] = trim($this->input->post('txtName'));
        $params['unit'] = trim($this->input->post('ddlUnit'));
        $table_name = "master_tbl_items";
        if (empty($id))
        {
            $params['created_date'] = date('Y-m-d H:i:s');
            $id = $this->common_model->insert_data($table_name, $params);
            $data['status'] = TRUE;
            $data['message'] = "Item added successfully";
        }
        else
        {
            $where = array('id' => $id);
            $id = $this->common_model->update_records($table_name, $params, $where);
            $data['status'] = TRUE;
            $data['message'] = "Item edited successfully";
        }
        echo json_encode($data);
    }

    public function delete()
    {
        /*$id = $this->input->post('id');
        $params = array('is_deleted' => 1);
        $where = array('id' => $id);
        $table_name = "master_tbl_items";
        $id = $this->common_model->update_records($table_name, $params, $where);
        $data['status'] = TRUE;
        $data['message'] = "Item deleted successfully";
        echo json_encode($data);*/
        $id = $this->input->post('id');
        $params = array('is_deleted' => 1);
        $where = array('id' => $id);
        $table_name = "master_tbl_items";
        
        
        $query = $this->db->query("SELECT count(*) as cnt from  tbl_vendor_items where item_id = ".$id);
        $r = $query->result_array();
        $cnt =  $r[0]['cnt'];
        if($cnt == 0){
            $id = $this->common_model->update_records($table_name, $params, $where);
            $data['status'] = TRUE;
            $data['message'] = "Item deleted successfully";
        }else{
            $data['status'] = TRUE;
            $data['message'] = "Item can't be deleted due to vendor is assigned the Item.";
        }
        
        
        echo json_encode($data);
    }

    public function import()
    {
        if ($this->input->post('submit'))
        {

            $path = 'uploads/';
            require_once APPPATH . "/third_party/PHPExcel.php";
            $config['upload_path'] = $path;
            $config['allowed_types'] = 'xlsx|xls|csv';
            $config['remove_spaces'] = TRUE;
            $this->load->library('upload', $config);
            $this->upload->initialize($config);
            if (!$this->upload->do_upload('uploadFile'))
            {
                $error = array('error' => $this->upload->display_errors());
            }
            else
            {
                $data = array('upload_data' => $this->upload->data());
            }
            if (empty($error))
            {
                if (!empty($data['upload_data']['file_name']))
                {
                    $import_xls_file = $data['upload_data']['file_name'];
                }
                else
                {
                    $import_xls_file = 0;
                }
                $inputFileName = $path . $import_xls_file;

                try
                {
                    $inputFileType = PHPExcel_IOFactory::identify($inputFileName);
                    $objReader = PHPExcel_IOFactory::createReader($inputFileType);
                    $objPHPExcel = $objReader->load($inputFileName);
                    $allDataInSheet = $objPHPExcel->getActiveSheet()->toArray(null, true, true, true);
                    $flag = true;
                    $i = 0;
                    foreach ($allDataInSheet as $value)
                    {
                        if ($flag)
                        {
                            $flag = false;
                            continue;
                        }
                        $inserdata[$i]['name'] = $value['A'];
                        $i++;

                        $params = array();
                        $params['name'] = $value['A'];
                        $params['unit'] = $value['B'];
                        $table_name = "master_tbl_items";
                        $id = $this->common_model->insert_data($table_name, $params);
                    }
                }
                catch (Exception $e)
                {
                    die('Error loading file "' . pathinfo($inputFileName, PATHINFO_BASENAME)
                            . '": ' . $e->getMessage());
                }
            }
            else
            {
                echo $error['error'];
            }
        }
        header("Location: " . SITE_URL . "item ");
    }

}
