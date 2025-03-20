<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Vendor_item extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $data['module'] = 'vendor_items/index';
        $data['module_title'] = "Items for Vendor Management";
        $data['page_title'] = CLIENT_NAME . " - Items for Vendor management";
        //       $data['parents'] = get_parent_pages();
        // $role = check_role_access($this->session->userdata['logged_in']['USER_ID'], 'group');
        //    $data = $data + set_privilege($role);
        $data['vendors'] = get_vendors();
        $data['items'] = get_items();
        $data['current_page'] = "vendor_item";
        $this->load->view('index', $data);
    }

    public function lists()
    {
        $data = $this->listing_model->vendor_items_list();
        $result['status'] = TRUE;
        $result['data'] = $data;
        $result['current_page'] = "vendor";
        echo json_encode($result);
    }

    public function manage()
    {
        $id = $this->input->post('id');

        $params = array();
        $params['vendor_id'] = trim($this->input->post('ddlName'));
        $params['item_id'] = trim($this->input->post('ddlItem'));

        $table_name = "tbl_vendor_items";

        if (empty($id))
        {
            $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];
            $params['created_date'] = date('Y-m-d H:i:s');

            $id = $this->common_model->insert_data($table_name, $params);

            $data['status'] = TRUE;
            $data['message'] = "Vendor Item added successfully";
        }
        else
        {
            $where = array('id' => $id);
            $id = $this->common_model->update_records($table_name, $params, $where);

            $data['status'] = TRUE;
            $data['message'] = "Vendor Item edited successfully";
        }

        echo json_encode($data);
    }

    public function delete()
    {
        $id = $this->input->post('id');
        $params = array('is_deleted' => 1);
        $where = array('id' => $id);
        $table_name = "tbl_vendor_items";
        $id = $this->common_model->update_records($table_name, $params, $where);
        $data['status'] = TRUE;
        $data['message'] = "Vendor deleted successfully";
        echo json_encode($data);
    }

    public function get_areas()
    {
        $city_id = $this->input->post('cid');
        $result = $this->landmark_model->get_areas($city_id);
        $data['areas'] = $result;
        $data['status'] = TRUE;
        $data['message'] = "Areas for city sent";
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
                        $params['vendor_id'] = get_vendor_id($value['A']);
                        $params['item_id'] = get_item_id($value['B']);
                        $params['rate'] = $value['C'];
                        $params['unit'] = $value['D'];
                        $params['weight'] = $value['E'];
                        
                        $table_name = "tbl_vendor_items";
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
