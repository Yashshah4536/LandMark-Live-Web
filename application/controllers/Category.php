<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Category extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $data['module'] = 'category/index';
        $data['module_title'] = "Category Management";
		$dataParent = $this->listing_model->category_list_parent();
		$data['dataParent'] = $dataParent;
        $data['page_title'] = CLIENT_NAME . " - Category management";
        $data['current_page'] = "category";
        $this->load->view('index', $data);
    }

    public function lists()
    {
        $data = $this->listing_model->category_list();
        $result['status'] = TRUE;
		$result['data'] = $data;
        $result['current_page'] = "category";
        echo json_encode($result);
    }

    public function edit()
    {
        $data['data'] = $this->listing_model->category_details($this->input->post('id'));
        $data['current_page'] = "category";
        echo json_encode($data);
    }

    public function manage()
    {
        $id = $this->input->post('id');
        $params = array();

        $params['name'] = trim($this->input->post('txtName'));
        $params['parent_id'] = trim($this->input->post('parent_id'));
		if($params['parent_id'] == 0){
			$params['is_parent'] = 1;
		}else{
			$params['is_parent'] = 0;
		}
		$params['module'] = 0;
        $table_name = "master_tbl_category";
        if (empty($id))
        {
            $params['created_date'] = date('Y-m-d H:i:s');
            $id = $this->common_model->insert_data($table_name, $params);
            $data['status'] = TRUE;
            $data['message'] = "Category added successfully";
        }
        else
        {
            $where = array('id' => $id);
            $id = $this->common_model->update_records($table_name, $params, $where);
            $data['status'] = TRUE;
            $data['message'] = "Category edited successfully";
        }
        echo json_encode($data);
    }

    public function delete()
    {
        $id = $this->input->post('id');
        $params = array('is_deleted' => 1);
        $where = array('id' => $id);
        $table_name = "master_tbl_category";
        $id = $this->common_model->update_records($table_name, $params, $where);
        $data['status'] = TRUE;
        $data['message'] = "Category  deleted successfully";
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
                        $table_name = "master_tbl_category";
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

        header("Location: " . SITE_URL . "category");
    }

}
