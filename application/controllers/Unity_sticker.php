<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Unity_sticker extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
    }

    public function pfc_group_sticker()
    {
        $data['module'] = 'unity_sticker/pfc_group_sticker';
        $data['current_page'] = "pfc_group_sticker";
        $data['module_title'] = "Print PFC Group Stickers";
        $data['page_title'] = CLIENT_NAME . " - Print PFC Group Stickers";
        $data['pfc_groups'] = $this->landmark_model->get_pfc_groups();

        $this->load->view('index', $data);
    }

    public function family_sticker()
    {
        $data['module'] = 'unity_sticker/family_sticker';
        $data['current_page'] = "family_sticker";
        $data['module_title'] = "Print Family Stickers";
        $data['page_title'] = CLIENT_NAME . " - Print Family Stickers";
        $data['groups'] = $this->landmark_model->get_groups();
        $data['countries'] = get_all_countries();
        $data['family_surnames'] = get_all_family_surnames();

        $this->load->view('index', $data);
    }

    public function get_cities()
    {
        $country = $this->input->post('country');

        $result['status'] = TRUE;
        $result['cities'] = get_country_cities($country);

        echo json_encode($result);
    }

    public function get_sub_cities()
    {
        $city = $this->input->post('city');

        $result['status'] = TRUE;
        $result['sub_cities'] = get_city_sub_cities($city);

        echo json_encode($result);
    }

    public function get_pfc_numbers()
    {
        $id = $this->input->post('id');
        $pfc_group = $this->landmark_model->get_pfc_group($id);

        $result['status'] = TRUE;
        $result['pfc_nos'] = get_all_pfc();
        $result['pfc_numbers'] = $pfc_group->pfc_numbers;

        echo json_encode($result);
    }

    public function get_pfc_group_details()
    {
        $id = $this->input->post('id');
        $pfc_group = $this->landmark_model->get_pfc_group($id);

        $pfc_data = array();
        $cnt = 0;

        $pfc_group_member_details = get_pfc_group_member_details($pfc_group->pfc_numbers);

        $pfc_numbers = explode(",", $pfc_group->pfc_numbers);
        foreach ($pfc_group_member_details as $pfc_details) 
        { 
            $head_mobile = get_head_mobile_no($pfc_details->pfc_no);

            $pfc_details->head_mobile_no = $head_mobile->mobile_no;
            $pfc_details->head_whatsapp = $head_mobile->whatsapp == 1 ? '(W)' : '';

            $pfc_data[$cnt] = $pfc_details;
            $cnt++;
        }

        $result['status'] = TRUE;
        $result['data'] = $pfc_data;

        echo json_encode($result);
    }

    public function get_family_group_details()
    {
        $group_id = $this->input->post('group_id');
        $sort_by1 = $this->input->post('sort_by1');
        $sort_by2 = $this->input->post('sort_by2');
        $sort_by3 = $this->input->post('sort_by3');
        $family_surnames = $this->input->post('family_surnames');
        $places = $this->input->post('places');

        $pfc_data = array();
        $cnt = 0;

        $group_pfc_details = $this->get_family_group_pfc_details($group_id, $sort_by1, $sort_by2, $sort_by3, $family_surnames, $places);
        foreach ($group_pfc_details as $pfc_details) 
        { 
            $head_mobile = get_head_mobile_no($pfc_details->pfc_no);

            $pfc_details->head_mobile_no = $head_mobile->mobile_no;
            $pfc_details->head_whatsapp = $head_mobile->whatsapp == 1 ? '(W)' : '';

            $pfc_data[$cnt] = $pfc_details;
            $cnt++;
        }

        $result['status'] = TRUE;
        $result['data'] = $pfc_data;

        echo json_encode($result);
    }

    public function get_family_group_pfc_details($group_id, $sort_by1, $sort_by2, $sort_by3, $family_surnames, $places)
    {
        if ($family_surnames != '')
        {
            $arr_family_surnames = explode(",", $family_surnames);
            $count = 0;
            foreach ($arr_family_surnames as $family_surname) 
            {
                $arr_family_surnames[$count] = "'" . $family_surname . "'";
                $count++;
            }

            $family_surnames = implode(",", $arr_family_surnames);
        }

        $arr_filters = array();

        if ($places != '')
        {
            $arr_places = explode(";", $places);
            foreach ($arr_places as $arr_place) 
            {
                $arr_filters[] = explode(",", $arr_place); 
            }

            $arr_filters = array_unique($arr_filters);
        }

        if ($group_id == 0)
        {
            $groups = $this->landmark_model->get_groups();
            foreach ($groups as $group) 
            {
                $group_pfc_details = get_customized_pfc_details($group->group_name, $sort_by1, $sort_by2, $sort_by3, $family_surnames, $arr_filters);
            }
        }
        else
        {
            $group_details = $this->landmark_model->get_group($group_id);
            $group_pfc_details = get_customized_pfc_details($group_details->group_name, $sort_by1, $sort_by2, $sort_by3, $family_surnames, $arr_filters);
        }

        return $group_pfc_details;
    }

    public function print_pfc_group_stickers($pfc_group_id)
    {
        $pfc_group = $this->landmark_model->get_pfc_group($pfc_group_id);

        $params = array();
        $params['pfc_group_id'] = $pfc_group_id;
        $params['created_date'] = date('Y-m-d H:i:s');
        $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];

        $table_name = "tbl_pfc_group_stickers";
        $this->common_model->insert_data($table_name, $params);

        // $pfc_numbers = explode(",", $pfc_group->pfc_numbers);
        $pfc_group_member_details = get_pfc_group_member_details($pfc_group->pfc_numbers);

        $file_name = "PFC_Group_" . $pfc_group->group_name . "_" . date("Y_m_d_H_i_s") . ".docx";

        $this->print_stickers($pfc_group_member_details, $file_name);
    }

    public function print_family_stickers()
    {
        $group_id = $this->input->get('group');
        $sort_by1 = $this->input->get('sort1');
        $sort_by2 = $this->input->get('sort2');
        $sort_by3 = $this->input->get('sort3');
        $family_surnames = $this->input->get('family_surnames');
        $places = $this->input->get('places');

        $family_surnames = urldecode($family_surnames);
        $places = urldecode($places);

        if ($sort_by1 == 'null')
            $sort_by1 = '';

        if ($sort_by2 == 'null')
            $sort_by2 = '';

        if ($sort_by3 == 'null')
            $sort_by3 = '';

        if ($family_surnames == 'null')
            $family_surnames = '';

        if ($places == 'null')
            $places = '';

        $table_name = "tbl_family_stickers";

        $params = array();
        $params['group_name'] = "All";
        $params['created_date'] = date('Y-m-d H:i:s');
        $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];

        if ($group_id != 0)
        {
            $group_details = $this->landmark_model->get_group($group_id);
            $params['group_name'] = $group_details->group_name;
        }

        $this->common_model->insert_data($table_name, $params);

        $group_pfc_details = $this->get_family_group_pfc_details($group_id, $sort_by1, $sort_by2, $sort_by3, $family_surnames, $places);
        foreach ($group_pfc_details as $pfc_details) 
        { 
            $head_mobile = get_head_mobile_no($pfc_details->pfc_no);

            $pfc_details->head_mobile_no = $head_mobile->mobile_no;
            $pfc_details->head_whatsapp = $head_mobile->whatsapp == 1 ? '(W)' : '';
        }

        $file_name = "Family_" . str_pad($group_details->id, 2,'0', STR_PAD_LEFT) . $group_details->group_name . "_" . date("Y_m_d_H_i_s") . ".docx";

        $this->print_stickers($group_pfc_details, $file_name);
    }

    private function print_stickers($pfc_details_list, $file_name)
    {
        $this->load->library('Phpword');

        $phpWord = new \PhpOffice\PhpWord\PhpWord();
        $phpWord->getCompatibility()->setOoxmlVersion(14);
        $phpWord->getCompatibility()->setOoxmlVersion(15);

        $converter = new \PhpOffice\PhpWord\Shared\Converter();

        $paper = new \PhpOffice\PhpWord\Style\Paper();
        $paper->setSize('A4');

        $section = $phpWord->addSection([
            'pageSizeW' => $converter->cmToTwip(21.00),
            'pageSizeH' => $converter->cmToTwip(29.70),
            'marginLeft' => $converter->cmToTwip(0.62), 
            'marginRight' => $converter->cmToTwip(0.62),
            'marginTop' => $converter->cmToTwip(1.25), 
            'marginBottom' => $converter->cmToTwip(0.0),
        ]);

        $cell_width = $converter->cmToTwip(6.40);
        $row_height = $converter->cmToTwip(3.40);

        $paragraph_style = [
            'spaceBefore' => 0,
            'spaceAfter' => 0,
            'lineHeight' => 1,
            'align' => center,
            'indentation' => array('left' => $converter->cmToTwip(0.25), 'right' => $converter->cmToTwip(0.25)),
        ];

        $name_style = [
            'name' => 'Calibri',
            'size' => '10.5',
            'color' => 'FF0000',
            'bold' => true
        ];

        $address_style = [
            'name' => 'Calibri',
            'size' => '8.5',
            'color' => '0000FF',
            'bold' => false
        ];

        $city_style = [
            'name' => 'Calibri',
            'size' => '10',
            'color' => 'FF0000',
            'bold' => true
        ];

        $mobile_data_style = [
            'name' => 'Calibri',
            'size' => '8',
            'color' => '0000FF',
            'bold' => false
        ];

        $mobile_data_bold_style = [
            'name' => 'Calibri',
            'size' => '8',
            'color' => '0000FF',
            'bold' => true
        ];

        $other_data_style = [
            'name' => 'Calibri',
            'size' => '6.5',
            'color' => '0000FF',
            'bold' => false
        ];

        $cnt = 0;
        $total = count($pfc_details_list);

        if ($total > 0)
        {
            //$parent_table_styles = array('valign' => 'center', 'cellMarginRight' => 200);
            //$phpWord->addTableStyle('parent_table_styles', $parent_table_styles);

            //Add a parent table     
            $parent_table = $section->addTable();

            //Add a row to the parent table
            $parent_table_row = $parent_table->addRow($row_height);

            foreach ($pfc_details_list as $pfc_details) 
            { 
                $pfc_no = $pfc_details->pfc_no;
                $head_mobile = get_head_mobile_no($pfc_no);

                $sampraday = substr($pfc_details->sampraday, 0, 1);
                $whatsapp = $head_mobile->whatsapp == 1 ? 'W' : '';

                //Add a cell to that parent table row
                /*$parent_table_row_cell = $parent_table_row->addCell($cell_width, ['valign' => 'center']);
        
                $table = $parent_table_row_cell->addTable();

                $table->addRow($row_height);*/
                $cell = $parent_table_row->addCell($cell_width, ['valign' => 'center'])->addTextRun($paragraph_style);

                $cell->addText(htmlspecialchars($pfc_details->first_name . " " . $pfc_details->middle_name . " " . $pfc_details->postal_surname), $name_style, $paragraph_style);

                $cell->addTextBreak(null, $paragraph_style);
                
                $address1 = $pfc_details->address1 . " " . $pfc_details->address2;
                $address2 = $pfc_details->address3;

                if (strlen($address1) > 40)
                {
                    $pos = strrpos($address1, " ");

                    $str1 = substr($address1, 0, $pos);
                    $str2 = substr($address1, $pos);

                    $address1 = $str1;
                    $address2 = $str2 . ", " . $address2;
                }

                $cell->addText(htmlspecialchars($address1), $address_style, $paragraph_style);

                $cell->addTextBreak(null, $paragraph_style);
                
                $cell->addText(htmlspecialchars($address2), $address_style, $paragraph_style);

                $cell->addTextBreak(null, $paragraph_style);

                $cell->addText(htmlspecialchars($pfc_details->sub_city . " " . $pfc_details->city . " " . $pfc_details->pincode), $city_style, $paragraph_style);

                $cell->addTextBreak(null, $paragraph_style);

                $cell->addText(htmlspecialchars("Cell: " . $head_mobile->mobile_no . " PFC: " . $pfc_no), $mobile_data_style, $paragraph_style);

                $cell->addText(htmlspecialchars(" " . $whatsapp), $mobile_data_bold_style, $paragraph_style);

                $cell->addTextBreak(null, $paragraph_style);

                $cell->addText(htmlspecialchars($sampraday . ", " . ($cnt + 1) . ", " . $pfc_details->family_surname . ", " . "Land Mark" . ", " . date('d/m/Y')), $other_data_style, $paragraph_style);

                $cnt++;

                if ($cnt < $total && ($cnt % 3) == 0)
                {
                    $parent_table_row = $parent_table->addRow($row_height);
                } 
            }
        }
        else
        {
            $section->addText("No records found for the selected filters.", $paragraph_style);
        }

        $objWriter = \PhpOffice\PhpWord\IOFactory::createWriter($phpWord, 'Word2007');
        ob_clean();
        $objWriter->save($file_name);

        // send results to browser to download
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename= ' . $file_name);
        header('Content-Transfer-Encoding: binary');
        header('Cache-Control: max-age=0');

        flush();
        readfile($file_name);
        unlink($file_name); // deletes the temporary file
    }

    public function downloaded_pfc_group_sticker()
    {
        $data['module'] = 'unity_sticker/downloaded_pfc_group_sticker';
        $data['current_page'] = "downloaded_pfc_group_sticker";
        $data['module_title'] = "Downloaded PFC Group Stickers";
        $data['page_title'] = CLIENT_NAME . " - Downloaded PFC Group Stickers";
        $data['pfc_groups'] = $this->landmark_model->get_pfc_groups();
        $data['users'] = get_pfc_sms_users();

        $this->load->view('index', $data);
    }

    public function downloaded_family_sticker()
    {
        $data['module'] = 'unity_sticker/downloaded_family_sticker';
        $data['current_page'] = "downloaded_family_sticker";
        $data['module_title'] = "Downloaded Family Stickers";
        $data['page_title'] = CLIENT_NAME . " - Downloaded Family Stickers";
        $data['groups'] = $this->landmark_model->get_groups();
        $data['users'] = get_pfc_sms_users();

        $this->load->view('index', $data);
    }

    public function list_downloaded_pfc_group_sticker()
    {
        $user_id = $this->input->post('user_id');
        $pfc_group_id = $this->input->post('pfc_group_id');
        $from_created_date = $this->input->post('from_created_date');
        $to_created_date = $this->input->post('to_created_date');

        $result['status'] = TRUE;
        $result['current_page'] = "downloaded_pfc_group_sticker";
        $result['data'] = $this->landmark_model->get_pfc_group_sticker($user_id, $pfc_group_id, $from_created_date, $to_created_date);

        echo json_encode($result);
    }

    public function list_downloaded_family_sticker()
    {
        $user_id = $this->input->post('user_id');
        $group_name = $this->input->post('group_name');
        $from_created_date = $this->input->post('from_created_date');
        $to_created_date = $this->input->post('to_created_date');

        $result['status'] = TRUE;
        $result['current_page'] = "downloaded_family_sticker";
        $result['data'] = $this->landmark_model->get_family_sticker($user_id, $group_name, $from_created_date, $to_created_date);

        echo json_encode($result);
    }
}
