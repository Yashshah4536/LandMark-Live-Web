<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Vendor extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $data['module'] = 'vendors/index';
        $data['module_title'] = "Vendor Management";
        $data['page_title'] = CLIENT_NAME . " - Vendor management";
        //       $data['parents'] = get_parent_pages();
        // $role = check_role_access($this->session->userdata['logged_in']['USER_ID'], 'group');
        //    $data = $data + set_privilege($role);
        $data['cities'] = get_cities();
        $data['current_page'] = "vendor";
        $this->load->view('index', $data);
    }

    public function lists()
    {
        $data = $this->listing_model->vendor_list();
        $result['status'] = TRUE;
        $result['data'] = $data;
        $result['current_page'] = "vendor";
        echo json_encode($result);
    }

    public function edit()
    {
        $details = $this->listing_model->vendor_details($this->input->post('id'));
        $details->cheque_file_url = SAHYOG_BANK_CHECK_URL . $details->cheque_file_name;

        $data['data'] = $details;
        $data['current_page'] = "vendor";
        echo json_encode($data);
    }

    public function manage()
    {
        $id = $this->input->post('txt_id');

        $params = array();
        $params['name'] = trim($this->input->post('txtName'));
        $params['mobile_no'] = trim($this->input->post('txtMobile'));
        $params['address'] = trim($this->input->post('txtAddress'));
        $params['email'] = trim($this->input->post('txtEmail'));
        $params['city_id'] = trim($this->input->post('ddlCity'));
        $params['area_id'] = trim($this->input->post('ddlArea'));
        $params['others'] = trim($this->input->post('txtOthers'));
        $params['bank_name'] = trim($this->input->post('txtBankName'));
        $params['branch_name'] = trim($this->input->post('txtBranchName'));
        $params['ifsc_code'] = trim($this->input->post('txtIfsc'));
        $params['account_name'] = trim($this->input->post('txtAccountName'));
        $params['account_no'] = trim($this->input->post('txtAccountNo'));

        $file_status = upload_image($_FILES['txtImage'], SAHYOG_BANK_CHECK_PATH);
        $params['cheque_file_name'] = $file_status['image'];

        $table_name = "master_tbl_vendors";

        if (empty($id))
        {
            $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];
            $params['created_date'] = date('Y-m-d H:i:s');
            
            $id = $this->common_model->insert_data($table_name, $params);
            
            $data['status'] = TRUE;
            $data['message'] = "Vendor added successfully";

            // create folder for each vendors. 
            mkdir(VENDORS_PATH . $id);
        }
        else
        {
            $where = array('id' => $id);
            $this->common_model->update_records($table_name, $params, $where);

            $data['status'] = TRUE;
            $data['message'] = "Vendor edited successfully";
            // create folder for each vendors. 
        }
        echo json_encode($data);
    }

    public function delete()
    {
        $id = $this->input->post('id');
        $params = array('is_deleted' => 1);
        $where = array('id' => $id);
        $table_name = "master_tbl_vendors";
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
                        $params['name'] = $value['A'];
                        $params['mobile_no'] = $value['B'];
                        $params['address'] = $value['C'];
                        $params['email'] = $value['D'];
                        $params['city_id'] = get_city_id($value['E']);
                        $params['area_id'] = get_area_id($value['F']);
                        $table_name = "master_tbl_vendors";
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
