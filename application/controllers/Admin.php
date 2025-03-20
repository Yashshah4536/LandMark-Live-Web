<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $data['module'] = 'admin/index';
        $data['module_title'] = "User Management";
        $data['current_page'] = "admin";
        $data['page_title'] = CLIENT_NAME . " - User management";
        $this->load->view('index', $data);
    }

    public function lists()
    {
        $data = $this->landmark_model->admin_list(2);
        $result['status'] = TRUE;
        $result['current_page'] = "admin";
        $result['data'] = $data;
        echo json_encode($result);
    }

    public function view()
    {
        $result['data'] = $this->landmark_model->admin_details($this->input->post('id'));
        echo json_encode($result);
    }

    public function add()
    {
        $data['module'] = 'admin/add';
        $data['current_page'] = "admin";
        $data['parent_pages'] = get_parent_pages();
        $this->load->view('index', $data);
    }

    public function get_pages()
    {
        $parent_id = $this->input->post('parent_id');
        
        $result['status'] = TRUE;
        $result['html'] = $this->get_page_html($parent_id);

        echo json_encode($result);
    }

    public function get_news_group()
    {
        $group_id = $this->input->post('group_id');

        $result['status'] = TRUE;
        $result['html'] = $this->get_group_html($group_id);

        echo json_encode($result);
    }

    public function edit($id)
    {        
        $parent_pages = get_parent_pages();
        foreach ($parent_pages as $parent_page) 
        {
            $parent_page->html = $this->get_page_html($parent_page->id, $id);
        }

        $data['data'] = $this->landmark_model->admin_details($id);        
        $data['parent_pages'] = $parent_pages;        
        $data['current_page'] = "admin";
        $data['module'] = 'admin/add';
        $this->load->view('index', $data);
    }

    public function delete()
    {
        $id = $this->input->post('id');
        
        $params = array('is_deleted' => 1);
        $where = array('id' => $id);
        
        $table_name = "master_tbl_users";
        $id = $this->common_model->update_records($table_name, $params, $where);
        
        $data['status'] = TRUE;
        $data['message'] = "Admin deleted successfully";
        echo json_encode($data);
    }

    private function get_page_html($parent_id, $user_id = 0)
    {
        $pages = get_pages($parent_id);
        $permissions = $this->landmark_model->get_user_role_permissions($user_id);

        $html = '';

        if (count($pages) > 0)
        {
            $parent_permission = in_array($parent_id, $permissions);

            if ($user_id == 0 || ($user_id != 0 && $parent_permission))
            {
                foreach ($pages as $page) 
                {
                    $page_permission = in_array($page->id, $permissions);

                    if ($user_id == 0)
                        $page_permission = true;
                    
                    $checked = '';
                    if ($page_permission)
                        $checked = 'checked = "checked"';

                    $html .= 
                    '<div class="form-group">' . 
                        '<input type="checkbox" ' . $checked . ' value="' . $page->id . '" id="pages_' . $page->id . '" class="permissions" name="pages[]">' .
                        '&nbsp;&nbsp;' .
                        '<label>' . $page->name . '</label>' . 
                    '</div>';

                    $html .= '<div style="margin-left: 50px;" id="div_pages_' . $page->id . '">';

                    if ($page_permission)
                    {
                        if ($page->slug == "individual_sms" || $page->slug == "pfc_sms" || $page->slug == "group_sms")
                        {
                            $html .= $this->get_sms_templates_html($page, $user_id);    
                        }
                    }    

                    $html .= '</div>';
                }

                if ($parent_id == 4) //ID of "News Management"
                {
                    $news_groups = $this->landmark_model->group_list();

                    $html .= '<br/>';

                    foreach ($news_groups as $news_group) 
                    {
                        $group_html = $this->get_group_html($news_group->id, $user_id);

                        $checked = '';
                        if ($group_html != '')
                            $checked = 'checked = "checked"';  

                        $html .= 
                            '<div class="form-group">
                                <input type="checkbox" ' . $checked . ' value="' . $news_group->id . '" id="groups_' . $news_group->id . '" class="news_group" name="news_group[]">
                                &nbsp;&nbsp;
                                <label>' . $news_group->name . '</label>
                            </div>
                            <div style="margin-left: 25px;" id="div_news_' . $news_group->id . '">
                                ' . $group_html . '
                            </div>';

                    }
                }
            }
        }
        else
        {
            $page = get_page($parent_id);

            if ($page->slug == "individual_sms" || $page->slug == "pfc_sms" || $page->slug == "group_sms")
            {
                $html .= $this->get_sms_templates_html($page);    
            }
            else
            {
                $page_permission = in_array($page->id, $permissions);

                if ($page_permission)
                    $html = 'checked';
            }
        }

        return $html;
    }

    private function get_sms_templates_html($page, $user_id = 0)
    {
        $html = '';

        $sms_templates = $this->landmark_model->get_sms_templates();
        foreach ($sms_templates as $sms_template) 
        {
            $checked = '';
            if ($user_id == 0 || $this->check_sms_permission($user_id, $page->id, $sms_template->id))
            {
                $checked = 'checked = "checked"';  
            }

            $html .= 
                '<div class="form-group">' .
                    '<input type="checkbox" ' . $checked . ' value="' . $sms_template->id . '" id="templates_' . $sms_template->id . '" class="sms_permissions" name="templates_' . $page->id . '[]">' .
                    '&nbsp;&nbsp;' .
                    '<label>' . $sms_template->template_name . '</label>' .
                '</div>';
        }

        return $html;
    }

    private function check_sms_permission($user_id, $page_id, $template_id)
    {
        $sms_permissions = $this->landmark_model->get_sms_permissions($user_id);        

        $permission = false;
        foreach ($sms_permissions as $sms_permission)
        {
            if ($sms_permission->page_id == $page_id && $sms_permission->template_id == $template_id)
            {
                $permission = true;
                break;
            }
        }        

        return $permission;
    }

    private function get_group_html($group_id, $user_id = 0)
    {
        $days = array('Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday');

        $all_day = $this->landmark_model->get_user_news_groups_all_days($group_id, $user_id);
        $schedule = $this->landmark_model->get_users_news_schedule($group_id, $user_id);

        $html = '';

        if ($user_id == 0 || ($user_id != 0 && count($schedule) > 0))
        {
            $checked = '';
            if ($all_day)
                $checked = 'checked = "checked"';

            $html .= 
            '<input type="checkbox" ' . $checked . ' value="' . $group_id . '" class="allow_allday"  name="allow[]"> 
            &nbsp;&nbsp; 
            <label for="allow_role"> Set 24hrs time for all days </label>';

            for ($i = 0; $i < count($days); $i++)
            {
                $start_time = '00:00';
                $end_time = '23:59';

                foreach ($schedule as $news_schedule)
                {
                  if ($news_schedule->week_day == $i)
                  {
                      $start_time = $news_schedule->start_time;
                      $end_time = $news_schedule->end_time;
                      
                      break;
                  }
                }

                $html .= 
                '<div class="form-group">
                <div class="col-md-4">' . $days[$i] . '</div>
                <div class="col-md-4 bootstrap-timepicker">
                  <input type="text" value="' . $start_time . '" name="table[' . $group_id . '][' . $i . '][start]" class="timepicker col-md-9">
                  <div class="input-group-addon">
                    <i class="fa fa-clock-o"></i>
                  </div>
                </div>
                <div class="col-md-4 bootstrap-timepicker">
                  <input type="text" value="' . $end_time . '" name="table[' . $group_id . '][' . $i . '][end]" class="timepicker col-md-9">
                  <div class="input-group-addon">
                    <i class="fa fa-clock-o"></i>
                  </div>
                </div>
                </div>';
            }
        }

        return $html;
    }
    
    public function unlock()
    {
        $id = $this->input->post('id');
        $params = array('attempts' => 0);
        $where = array('id' => $id);
        $table_name = "master_tbl_users";
        $id = $this->common_model->update_records($table_name, $params, $where);
        $data['status'] = TRUE;
        $data['message'] = "Admin unlocked successfully";
        echo json_encode($data);
    }

    public function manage()
    {
        $id = $this->input->post('id');        
        
        $parent_pages = $this->input->post('parent_pages');
        $pages = $this->input->post('pages');

        $params = array();
        $params['name'] = $this->input->post('txtName');
        $params['pfc_no'] = $this->input->post('txtPfcno');
        $params['username'] = $this->input->post('txtUsername');
        $params['password'] = $this->input->post('txtPassword');
        $params['usertype'] = 1;
        $params['email'] = $this->input->post('txtEmail');
        $params['phone_no'] = $this->input->post('txtMobile');
        $params['gender'] = $this->input->post('ddlGender');
        $params['birthdate'] = convert_date_ymd($this->input->post('txtBirthday'));

        $table_name = "master_tbl_users";

        if (empty($id))
        {
            $params['created_date'] = date('Y-m-d H:i:s');
            $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];

            $id = $this->common_model->insert_data($table_name, $params);

            $data['status'] = TRUE;
            $data['message'] = "New admin added successfully";
        }
        else
        {
            $params['created_date'] = date('Y-m-d H:i:s');
            $params['updated_by'] = $this->session->userdata['logged_in']['USER_ID'];

            $where = array('id' => $id);
            $this->common_model->update_records($table_name, $params, $where);

            /* DELETE Permissions */
            $this->landmark_model->delete_permissions($id);

            /* DELETE NEWS Permissions */
            $this->landmark_model->delete_news_roles($id);

            /* DELETE SMS Permissions */
            $this->landmark_model->delete_sms_permissions($id);

            $data['status'] = TRUE;
            $data['message'] = "Admin edited successfully";
        }

        foreach ($parent_pages as $parent_page)
        {
            $params = array();
            $params['user_id'] = $id;
            $params['permission_id'] = $parent_page;
            $params['created_date'] = date('Y-m-d H:i:s');
            $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];

            $this->common_model->insert_data("tbl_role_permissions", $params);
        }

        foreach ($pages as $page)
        {
            $params = array();
            $params['user_id'] = $id;
            $params['permission_id'] = $page;
            $params['created_date'] = date('Y-m-d H:i:s');
            $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];

            $this->common_model->insert_data("tbl_role_permissions", $params);
        }

        foreach ($pages as $page)
        {
            $templates = $this->input->post('templates_' . $page);
            foreach ($templates as $template)
            {
                $params = array();
                $params['user_id'] = $id;
                $params['page_id'] = $page;
                $params['template_id'] = $template;
                $params['created_date'] = date('Y-m-d H:i:s');
                $params['created_by'] = $this->session->userdata['logged_in']['USER_ID'];

                $this->common_model->insert_data("tbl_sms_permissions", $params);
            }
        }

        $allow_all_days = $this->input->post('allow');
        $days_table = $this->input->post('table');

        foreach ($days_table as $key => $value)
        {
            $is_all_days = in_array($key, $allow_all_days);

            $params = array();
            $params['user_id'] = $id;
            $params['group_id'] = $key;

            $start_end_times = $value;

            if ($is_all_days)
            {
                foreach ($start_end_times as $key => $value)
                {
                    $start_time = $value['start'];
                    $end_time = $value['end'];

                    $params['week_day'] = $key;
                    $params['start_time'] = $start_time;
                    $params['end_time'] = $end_time;
                    $params['all_days'] = 1;

                    $table_name = "tbl_users_news_schedule";
                    $this->common_model->insert_data($table_name, $params);
                }
            }
            else
            {
                foreach ($start_end_times as $key => $value)
                {
                    $start_time = $value['start'];
                    $end_time = $value['end'];

                    if (($start_time != "00:00" && $end_time != "00:00") || ($start_time != "00:00" && $end_time != "23:59"))
                    {
                        $params['week_day'] = $key;
                        $params['start_time'] = $start_time;
                        $params['end_time'] = $end_time;

                        $table_name = "tbl_users_news_schedule";
                        $this->common_model->insert_data($table_name, $params);
                    }
                }
            }
        }

        echo json_encode($data);
    }
}
