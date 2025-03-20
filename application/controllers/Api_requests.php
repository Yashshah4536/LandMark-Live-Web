<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Api_requests extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Api_Model', 'api_model');

        $this->load->model('Cron_Model', 'cron_model');
        $this->load->model('Common_Model', 'common_model');
    }

    public function validate_request($arrBanks, $arrMembers)
    {
        $is_bank_exists = false;
        $is_vs = false;
        $is_vp = false;
        $is_tm = false;
        $is_exists = array();
        $cnt = 0;
        $is_exists[$cnt]->bank = false;
        foreach ($arrBanks as $bank)
        {
            if ($bank->bank == "" && $bank->account_name == "" && $bank->account_no == "" && $bank->branch_name == "" && $bank->ifsc_code == "" && $bank->extension == "" && $bank->checkString == "")
            {
                $is_bank_exists = false;
                $is_exists[$cnt]->bank = false;
            }
            else
            {
                $is_bank_exists = true;
                $is_exists[$cnt]->bank = true;
                break;
            }
            echo "bank exists" . $is_bank_exists;
        }

        foreach ($arrMembers as $members)
        {

            $arrCategories = $members->category_list;
            foreach ($arrCategories as $categories)
            {

                if ($categories->category == 1 && !$categories->is_deleted)
                {
                    $is_vs = true;
                    $is_exists[$cnt]->vs = $is_vs;

                    break;
                }
                if ($categories->category == 2 && !$categories->is_deleted)
                {
                    $is_tm = true;
                    $is_exists[$cnt]->tm = $is_tm;
                    break;
                }
                if ($categories->category == 3 && !$categories->is_deleted)
                {
                    $is_vp = true;
                    $is_exists[$cnt]->vp = $is_vp;
                    break;
                }
            }
        }

        if (!$is_bank_exists && !$is_vs && !$is_vp && $is_tm)
        {
            $is_exists[$cnt]->bank = true;
            $is_exists[$cnt]->vs = $is_vs;
            $is_exists[$cnt]->vs = $is_vp;
            $is_exists[$cnt]->vs = $is_tm;
        }
        return $is_exists[$cnt];
    }

    public function sahyog_add()
    {
        $this->load->helper('sahyog_helper');

        $json = $this->security->xss_clean($this->input->raw_input_stream);
        $arrData = json_decode($json);
        $this->load->helper('pfc_helper');
        //add_registered_pfc($arrData->pfc);
        $result = add_request($arrData);

        send_sms_new_request("report", $arrData->pfc, "Sahyog", "", "", "");

        if (0)
        {
            $arrMembers = $arrData->member_list;
            $arrBanks = $arrData->bank_list;
            $alreadyExists = false;
            $cnt = 0;
            $is_bank_empty = true;

            $params = array();
            $params['json_requests'] = $json;
            $params['pfc_no'] = $arrData->pfc;
            $params['created_date'] = date('Y-m-d H:i:s');
            $table_name = "tbl_request_json";
            $json_id = $this->common_model->insert_data($table_name, $params);

            $is_valid = $this->validate_request($arrBanks, $arrMembers);
            $request_id = $this->api_model->check_requests($arrData->pfc);
            if (1)
            {

                // check if request already added for same PFC 

                if (empty($request_id))
                {
                    // get address & city of PFC number. 
                    $family = $this->landmark_model->get_pfc_details($this->session->userdata['PFC_NO']);
                    $address = $family->address1 . " " . $family->address2 . " " . $family->address3 . " " . $family->sub_city . " " . $family->city . " " . $family->state . " " . $family->pincode;

                    $params['pfc_no'] = $arrData->pfc;
                    $params['description'] = $arrData->description;
                    $params['address'] = $address;
                    $params['city'] = $family->city;
                    $params['created_date'] = date('Y-m-d H:i:s');
                    $table_name = "tbl_requests";
                    $request_id = $this->common_model->insert_data($table_name, $params);


                    foreach ($arrBanks as $bank)
                    {

                        $table_name = "tbl_member_bank_details";
                        $params['request_id'] = $request_id;
                        $params['pfc_no'] = $arrData->pfc;
                        $params['category_id'] = $bank->category;
                        $params['bank'] = $bank->bank;
                        $params['branch_name'] = $bank->branch_name;
                        $params['account_name'] = $bank->account_name;
                        $params['account_no'] = $bank->account_no;
                        $params['ifsc_code'] = $bank->ifsc_code;
                        $params['extension'] = $bank->extension;
                        /* upload image */
                        if ($bank->checkString != '')
                        {
                            define('UPLOAD_DIR', 'uploads/bank_checks/');
                            $img = $bank->checkString;
                            $file_data = base64_decode($img);
                            $iii = uniqid();
                            $file = UPLOAD_DIR . $iii . '.' . $bank->extension;
                            $filename = 'uploads/bank_checks/' . $iii . '.' . $bank->extension;
                            $success = file_put_contents($file, $file_data);
                        }
                        $params['file_name'] = $filename;
                        $params['checkString'] = $bank->checkString;
                        $params['created_date'] = date('Y-m-d H:i:s');
                        $id = $this->common_model->insert_data($table_name, $params);
                        $is_bank_empty = false;
                        $result['status'] = true;
                    }
                }
                else
                {
                    $request_id = $request_id->id;
                    //update request details
                    $params['description'] = isset($arrData->description) ? $arrData->description : '';
                    $params['updated_date'] = date('Y-m-d H:i:s');
                    $where = array("id" => $request_id);
                    $table_name = "tbl_requests";
                    $id = $this->common_model->update_records($table_name, $params, $where);

                    // check bank details available or no 
                    foreach ($arrBanks as $bank)
                    {
                        $bankDetails = $this->api_model->check_bank($arrData->pfc, $bank->category);
                        if (isset($bankDetails))
                        {
                            // bank details are already present udpate details. 
                            $params = array();
                            $params['bank'] = $bank->bank;
                            $params['branch_name'] = $bank->branch_name;
                            $params['account_name'] = $bank->account_name;
                            $params['account_no'] = $bank->account_no;
                            $params['ifsc_code'] = $bank->ifsc_code;

                            /* upload image */
                            if ($bank->is_changed)
                            {
                                if ($bank->checkString != '')
                                {
                                    define('UPLOAD_DIR', 'uploads/bank_checks/');
                                    $img = $bank->checkString;
                                    $file_data = base64_decode($img);
                                    $iii = uniqid();
                                    $file = UPLOAD_DIR . $iii . '.' . $bank->extension;
                                    $filename = 'uploads/bank_checks/' . $iii . '.' . $bank->extension;
                                    $success = file_put_contents($file, $file_data);
                                }
                                $params['extension'] = $bank->extension;
                                $params['file_name'] = $filename;
                                $params['checkString'] = $bank->checkString;
                            }

                            $where = array("id" => $bankDetails->id);
                            $table_name = "tbl_member_bank_details";
                            $id = $this->common_model->update_records($table_name, $params, $where);
                        }
                        else
                        {
                            // insert bank details
                            $table_name = "tbl_member_bank_details";
                            $params['request_id'] = $request_id;
                            $params['pfc_no'] = $arrData->pfc;
                            $params['category_id'] = $bank->category;
                            $params['bank'] = $bank->bank;
                            $params['branch_name'] = $bank->branch_name;
                            $params['account_name'] = $bank->account_name;
                            $params['account_no'] = $bank->account_no;
                            $params['ifsc_code'] = $bank->ifsc_code;

                            /* upload image */
                            if ($bank->checkString != '')
                            {
                                define('UPLOAD_DIR', 'uploads/bank_checks/');
                                $img = $bank->checkString;
                                $file_data = base64_decode($img);
                                $iii = uniqid();
                                $file = UPLOAD_DIR . $iii . '.' . $bank->extension;
                                $filename = 'uploads/bank_checks/' . $iii . '.' . $bank->extension;
                                $success = file_put_contents($file, $file_data);
                            }
                            $params['extension'] = $bank->extension;
                            $params['file_name'] = $filename;
                            $params['checkString'] = $bank->checkString;
                            $params['created_date'] = date('Y-m-d H:i:s');
                            $id = $this->common_model->insert_data($table_name, $params);
                        }
                    }
                }

                foreach ($arrMembers as $members)
                {
// check if the same member has already any running request for same cateogyr. 
                    $mname = $this->api_model->check_mname($members->member, $arrData->pfc);
                    $member_id = 0;
                    if (isset($mname))
                    {
                        $params = array();
                        $params['is_deleted'] = $members->is_deleted ? 1 : 0;
                        $table_name = "tbl_requests_members";
                        $where = array('id' => $mname->id);
                        $id = $this->common_model->update_records($table_name, $params, $where);
                        $member_id = $mname->id;
                    }
                    else
                    {
                        $params = array();
                        $params['request_id'] = $request_id;
                        $params['member_name'] = $members->member;
                        $params['pfc_no'] = $arrData->pfc;
                        $params['is_deleted'] = $members->is_deleted ? 1 : 0;
                        $table_name = "tbl_requests_members";
                        $member_id = $this->common_model->insert_data($table_name, $params);
                    }

                    $arrCategories = $members->category_list;
                    foreach ($arrCategories as $categories)
                    {
                        // check if request exists for same member & same category
                        $rmcExists = $this->api_model->check_member_category($member_id, $categories->category);
                        if (isset($rmcExists))
                        {
                            //$alreadyExists = "Some or all requests for same member(s) and category(s) were duplicated";

                            if ($rmcExists->is_deleted != $categories->is_deleted)
                            {
                                $alreadyExists = true;
                                $params = array();
                                $log_params = array();
                                $params['is_deleted'] = $categories->is_deleted ? 1 : 0;

                                if ($rmcExists->status != 1)
                                {
                                    $params['status'] = 0;
                                    $params["remarks"] = $categories->remarks;
                                    $log_params['activity_log'] = "Request updated to back to pending state";
                                }
                                if ($categories->status == 4)
                                {
                                    $params['status'] = 4;
                                    $params["remarks"] = $categories->remarks;
                                    $log_params['activity_log'] = "User has closed the request. Request status is marked as Closed By User";
                                }
                                $params['pfc_no'] = $arrData->pfc;
                                $params['created_by'] = $categories->created_by;
                                $params['created_date'] = $categories->created_date;
                                $params['updated_date'] = date('Y-m-d H:i:s');
                                $table_name = "tbl_requests_members_category";
                                $where = array('id' => $rmcExists->id);
                                $id = $this->common_model->update_records($table_name, $params, $where);
                            }
                        }
                        else
                        {
                            $cnt++;
                            $params = array();
                            $params['member_id'] = $member_id;
                            $params['category_id'] = $categories->category;
                            $params['is_deleted'] = $categories->is_deleted ? 1 : 0;
                            $params['pfc_no'] = $arrData->pfc;
                            $params['status'] = 0;
                            $params['created_by'] = $categories->created_by;
                            $params['created_date'] = $categories->created_date;
                            $params['requested_from'] = 0;
                            $table_name = "tbl_requests_members_category";
                            $id = $this->common_model->insert_data($table_name, $params);
                        }
                    }
                    //	echo "<pre> ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~";
                }

                /*
                  $arrFiles = $arrData->files;
                  foreach ($arrFiles as $files_list)
                  {
                  $params['request_id'] = $request_id;
                  $params['file_name'] = $files_list->file;
                  $params['extension'] = $files_list->extension;
                  $params['file_string'] = $files_list->fileString;
                  $table_name = "tbl_requests_files";
                  $id = $this->common_model->insert_data($table_name, $params);
                  }
                 */

                if ($request_id > 0)
                {
                    $result['status'] = true;
                    $result['alreadyExists'] = $alreadyExists;
                    $result['message'] = "Your request successfully added to system.";
                }
                else
                {
                    $result['status'] = false;
                    $result['message'] = "Something went wrong while submitting request";
                }

                if ($cnt == 0)
                {
                    // $result['message'] = "Looks like you have already requested for the same members & categories.";
                    $result['message'] = "Your request successfully added to system.";
                }
            }
            else
            {
                $result['status'] = false;
                $result['message'] = "One or more required bank details are not entered. ";
            }
        }
        echo json_encode($result);
    }

    public function sahyog_get_bank()
    {
        $pfc_no = $this->input->post('pfc_no');
        $bank_details = $this->api_model->get_bank_details($pfc_no, 1);
        if (!empty($bank_details))
        {
            foreach ($bank_details as $bank)
            {
                $bank->file_name = SITE_URL . $bank->file_name;
                $data[] = $bank;
            }
            $result['status'] = true;
            $result['message'] = "Data successfully received";
            $result['data'] = $data;
            echo json_encode($result);
        }
        else
        {
            $result['status'] = false;
            $result['message'] = "Data not available";
            echo json_encode($result);
        }
    }

    public function sahyog_get()
    {
        $this->load->helper('sahyog_helper');
        $pfc_no = $this->input->post('pfc_no');
        $result = get_sahyog_requests($pfc_no);
        echo json_encode($result);
    }

    public function sahyog_lists()
    {
        $pfc_no = $this->input->post('pfc_no');
        $request = $this->api_model->get_request_list($pfc_no);
        $result['status'] = true;
        $result['message'] = "Data successfully received";
        $result['request'] = $request;
        echo json_encode($result);
    }

    public function sahyog_change_status()
    {
        $table_name = "tbl_requests";
        $params = array('status' => $this->input->post('status'));
        $where = array('request_id' => $this->input->post('request_id'));
        $id = $this->common_model->update_records($table_name, $params, $where);
        $result['status'] = true;
        $result['message'] = "Sahyog Request status changed successfully";
        echo json_encode($result);
    }

    public function my_education_request()
    {
        
        $pfc_no = $this->input->post('pfc_no');
        $requests = $this->api_model->my_education_request($pfc_no);

        $cnt = 0;
        foreach ($requests as $data)
        {
            $files = $this->api_model->get_files($data->id);
            $cnt_file = 0;
            foreach ($files as $file)
            {
                $tmp_file[$cnt_file]->url = SITE_URL . $file->file_name;
                $cnt_file++;
            }
            $requests[$cnt]->cheque_url = SITE_URL . $requests->file_name;
            $requests[$cnt]->files = $tmp_file;
            $cnt++;
        }


        $result['status'] = true;
        $result['message'] = "List of education requests";
        $result['data'] = $requests;
        echo json_encode($result);
    }

    public function hostel_terms_conditions()
    {
        $data->title = "આવાસ નિયમો";
        $data->content = "1) ઉપરોક્ત યોજનાનો લાભ લેવા ઈચ્છનાર વ્યક્તિઓએ અગાઉથી જણાવવાનું રહેશે.\n2) સંસ્થાની રૂમમાં ખાલી જગ્યામાં 'વહેલો તે પહેલો' ના નિયમ મુજબ જગ્યા ફાળવવામાં આવશે.\n3) આ રૂમમાં રહેલ ફર્નિચર તેમજ અન્ય સુવિધાને હાનિ-નુકશાન પહોંચાડનારે તેની પૂરી કેિંમત આપવાની રહેશે.\n4) આ જગામાં રહેનારે જુગાર-સટ્ટો-શરતો જેવી પ્રવૃત્તિ ચલાવાશે નહીં. તથા નશાખોરી જેવી અસામાજીક પ્રવૃત્તિનો સખત નિષેધ છે. આવી પ્રવૃત્તિ કરનાર ને જગા તાત્કાલિક દલીલ કર્યા વગર ખાલી કરાવવામાં આવશે.\n5) અહીં રહેનારે પોતાના પૈસા-જોખમ તથા કપડાં વિ. અન્ય કિંમતી વસ્તુઓ પોતેજ સાચવવાની રહેશે. સંસ્થા તે માટે કોઈપણ પ્રકારે જવાબદાર રહેશે નહીં.\n6) મજકૂર જગામાં રાત્રે 10-30 થી 11-00 પહેલાં આવી જવાનું રહેશે.\n7) તમારી સાથે રહેલા સાથીઓને અગવડ ન પડે તેમજ વિરોધ ન નોંધાવે તે રીતનું વર્તન રાખવાનું રહેશે.\n8) જો તમારી વિરૂદ્ધ પાંચ સભ્યો ફરીયાદ કરશે તો પણ તમોએ ભરેલ પૈસા જે સમય બાકી હોય તે પ્રમાણે નીકળતી રકમ પરત કરીને ખાલી કરાવવામાં આવશે.\n9) ઉપરોક્ત નિયમોમાં સંસ્થાને જ્યારે પણ ફેરફાર કરવાની જરૂરયાત જણાશે ત્યારે ફેરફાર કરવાનો હક રહેશે અને ફેરફાર કરાયેલ નિયમો દરેક સભ્યને બંધનકર્તા રહેશે. અનુકુળતા અનુસાર નિયમોમાં ફેરફાર કરવા સંસ્થા સ્વંતત્ર છે.\n10) કોઈપણ સંજોગોમાં સંસ્થાનો નિયમ અંતિમ રહેશે.\n\nહું આ નિયમોનો બંધનકર્તા છું";

        $result['status'] = TRUE;
        $result['data'] = $data;

        echo json_encode($result);
    }

    public function hostel_add()
    {
        $json = $this->security->xss_clean($this->input->raw_input_stream);
        $data = json_decode($json);
 $this->load->helper('pfc_helper');
        //add_registered_pfc($data->pfc_no);
        // get member id FROM name & pfc_no
        $member_id = $this->cron_model->get_member_id($data->name, $data->pfc_no);

        if ($member_id > 0)
        {
            $params = array();
            $params['pfc_no'] = $data->pfc_no;
            $params['name'] = $member_id;
            $params['office_name'] = $data->office_name;
            $params['office_address'] = $data->address_office;
            $params['office_no'] = $data->office_no;
            $params['occupation'] = $data->occupation;
            $params['reference'] = $data->ref;
            $params['status'] = 0;
            $params['created_date'] = date('Y-m-d H:i:s');
            $table_name = "tbl_hostel_requests";

            if ($data->name != '')
            {
                $requestDB = $this->api_model->get_hostel_new($member_id);
                if (count($requestDB) != 0)
                {
                    $result['status'] = false;
                    $result['message'] = "Looks like, hostel request for speicified member name is already present.";
                }
                else
                {
                    $id = $this->common_model->insert_data($table_name, $params);
                    $result['status'] = true;
                    $result['message'] = "Your hostel request successfully added to system.";

                    send_sms_new_request("hostel", $data->pfc_no, "Hostel", "", "", "");
                }
            }
            else
            {
                $result['status'] = false;
                $result['message'] = "Sorry, one or more required values are incomplete.";
            }
        }
        else
        {
            $result['status'] = false;
            $result['message'] = "Sorry, something went wrong we could not add your request. Please contact admin.";
        }


        echo json_encode($result);
    }

    public function get_version()
    {
        //$data=array(
        // 'updated_version'=>$_POST['updated_version'],
        // 'updated_date'=>$_POST['updated_date']
        // );
        $query = $this->db->query("SELECT updated_version,ios_updated_version,updated_version_name FROM tbl_version");
        $r = $query->result_array();
        $msg = array('message' => 'success', 'status' => '1', 'data' => array('version-data' => $r));
        echo json_encode($msg);
    }

    /*public function get_otp_template()
    {
        $result['status'] = true;
        $result['data'] = $this->api_model->get_otp_template();
        echo json_encode($result);
    }*/

    public function send_otp()
    {
        $pfc_no = $this->input->post('pfc_no');

        $mobile_no = $this->input->post('mobile_no');
        $email = $this->input->post('email');

        $otp = rand(111111, 999999);

        if (!empty($pfc_no) && $pfc_no == '6208')
            $otp = 123456;

        $table_name = "tbl_tmp_otp";

        $otp_details = $this->api_model->get_otp($mobile_no);
        if (empty($otp_details))
        {
            $params = array();
            $params['mobile_no'] = $mobile_no;
            $params['email'] = $email;
            $params['otp'] = $otp;
            $params['created_date'] = date('Y-m-d H:i:s');

            $otp_id = $this->common_model->insert_data($table_name, $params);
        }
        else
        {
            $otp_id = $otp_details->id;

            $params = array();
            $params['otp'] = $otp;
            $params['created_date'] = date('Y-m-d H:i:s');

            $where = array('id' => $otp_id);
            $this->common_model->update_records($table_name, $params, $where);
        }

        $params = array();

        $response = send_sms_otp($mobile_no, $otp);
        $params['response'] = $response;

        if (!empty($email))
        {
            $email_response = $this->send_mail($email, $otp);
            $params['response_email'] = $email_response;
        }

        $where = array('id' => $otp_id);
        $this->common_model->update_records($table_name, $params, $where);

        $result['status'] = TRUE;
        $result['response'] = $response;
        $result['message'] = 'OTP sent successfully to mobile number ' . $mobile_no . ' .';

        echo json_encode($result);
    }

    public function send_mail($email_address, $otp)
    {
        $to = $email_address;
        $from_name = "LandmarkLive";
        $from_mail = "info@landmarklive.in";
        $replyto = $from_mail;
        $uid = md5(uniqid(time()));
        $subject = "Landmark OTP Received!!";
        $message = $otp . " is the One Time Password (OTP) for successful registration.";

        $header = "From: " . $from_name . " <" . $from_mail . ">\r\n";
        // $header .= "Bcc: " . 'kkmshah@gmail.com' . "\r\n";
        $header .= "Reply-To: " . $replyto . "\r\n";
        $header .= "MIME-Version: 1.0\r\n";
        $header .= "Content-Type: text/plain; boundary=\"" . $uid . "\"\r\n\r\n";
                
        $retval = mail($to, $subject, $message, $header);

        return $retval;
    }

    public function verify_otp()
    {
        $mobile_no = $this->input->post('mobile_no');
        $otp = $this->input->post('otp');

        $otp_details = $this->api_model->get_otp($mobile_no, date('Y-m-d H:i:s'));
        if (!empty($otp_details) && $otp_details->otp == $otp)
        {
            $result['status'] = TRUE;
            $result['message'] = 'OTP verified successfully.';
        }
        else
        {
            $result['status'] = FALSE;
            $result['message'] = 'OTP is wrong.';
        }

        echo json_encode($result);
    }

    public function get_module_url($pfc_no, $module_name = '')
    {
        if ($module_name == '')
        {
            $module_name = $pfc_no;
            $pfc_no = 6208;
        }

        $_SESSION['PFC_NO_APP'] = $pfc_no;

        if ($pfc_no < 10000)
        {
            $_SESSION['USER_TYPE'] = 0;
        }
        else if ($pfc_no >= 10001 && $pfc_no < 9999999)
        {
            $_SESSION['USER_TYPE'] = 1;
        }
        else
        {
            $_SESSION['USER_TYPE'] = 2;
        }

        $url = SITE_URL;
        if ($this->session->userdata['PFC_NO_APP'])
        {
            if ($module_name == 'lifeline')
                $url = SITE_URL . "social/lifeline";

            else if ($module_name == 'directory')
                $url = SITE_URL . "social/directory";

            else if ($module_name == 'darshika_book')
                $url = SITE_URL . "social/darshika/search";

            else if ($module_name == 'darshika_add_family')
                $url = SITE_URL . "social/darshika/add_family";

            else if ($module_name == 'darshika_modification')
                $url = SITE_URL . "social/darshika/modification_login";

            else if ($module_name == 'darshika_merge_family')
                $url = SITE_URL . "social/darshika/merge_family_login";

            else if ($module_name == 'darshika_split_family')
                $url = SITE_URL . "social/darshika/split_family_login";

            else if ($module_name == 'post_news')
                $url = SITE_URL . "social/news/post_news_login";

            else if ($module_name == 'melap_book')
                $url = SITE_URL . "social/melap/search";

            else if ($module_name == 'melap_modification')
                $url = SITE_URL . "social/melap/modification_login";

            else if ($module_name == 'melap_new_entry')
                $url = SITE_URL . "social/melap/new_registration";

            else if ($module_name == 'vanita_book')
                $url = "https://landmarkjainunity.com/searchvanita.php";

            else if ($module_name == 'vanita_modification')
                $url = "https://landmarkjainunity.com/vanita_registration.php";

            else if ($module_name == 'vanita_new_entry')
                $url = "https://landmarkjainunity.com/vanita_registration.php";
        }

        redirect($url);
    }

    public function clear_app_session()
    {
        $this->session->unset_userdata('PFC_NO_APP');
    }

    public function update_checks()
    {
        // get check image 
        $bank_details = $this->api_model->get_check_details();
        foreach ($bank_details as $bank)
        {
            if ($bank->checkString != '')
            {
                define('UPLOAD_DIR', 'uploads/bank_checks/');
                $img = $bank->checkString;
                $file_data = base64_decode($img);
                $iii = uniqid();
                $file = UPLOAD_DIR . $iii . '.' . $bank->extension;
                $filename = 'uploads/bank_checks/' . $iii . '.' . $bank->extension;
                $success = file_put_contents($file, $file_data);
            }
            $params = array();
            $params['file_name'] = $filename;

            $where = array("id" => $bank->id);
            $table_name = "tbl_member_bank_details";
            $bank_id = $this->common_model->update_records($table_name, $params, $where);
        }
    }

    // COMMON CODE IS USED THROUGH HELPER
    public function sahyog_loan()
    {
        $this->load->helper('loan_helper');

        $json = $this->security->xss_clean($this->input->raw_input_stream);
        $data = json_decode($json);
        $this->load->helper('pfc_helper');
        //add_registered_pfc($data->pfc_no);
        
        $params->pfc_no = $data->pfc_no;
        $params->applicant_name = $data->applicant_name;
        $params->loan_amt = $data->loan_amt;
        $params->bank = $data->bank;
        $params->account_name = $data->account_name;
        $params->account_no = $data->account_no;
        $params->branch_name = $data->branch_name;
        $params->ifsc_code = $data->ifsc_code;
        $params->extension = $data->extension;
        $params->checkString = $data->checkString;
        $params->created_by = 0;
        $params->is_from = FROM_APP;

        $result = add_loan($params);

        echo $result;
    }

    // COMMON CODE IS USED THROUGH HELPER
    public function get_sahyog_loans()
    {
        $this->load->helper('loan_helper');
        $pfc_no = $this->input->post('pfc_no');
        $result = get_loan($pfc_no);
        echo json_encode($result);
    }

    public function loan_status()
    {
        $pfc_no = $this->input->post('pfc_no');
        $request = $this->api_model->get_loan_status($pfc_no);
        $result['status'] = true;
        $result['message'] = "Data successfully received";
        $result['request'] = $request;
        echo json_encode($result);
    }

    // COMMON CODE IS USED THROUGH HELPER
    public function education_add()
    {
        $this->load->helper('education_helper');

        $created_date = date('Y-m-d H:i:s');
        $json = $this->security->xss_clean($this->input->raw_input_stream);
        $data = json_decode($json);
        $this->load->helper('pfc_helper');
        //add_registered_pfc($data->pfc_no);
        $params->pfc_no = $data->pfc_no;
        $params->applicant_name = $data->applicant_name;
        $params->category_id = $data->category_id;
        $params->sub_category_id = $data->sub_category_id;
        $params->sub_category_name = $data->sub_category_name;
        $params->school_amount = $data->school_amount;
        $params->school_name = $data->school_name;
        $params->tution_amount = $data->tution_amount;
        $params->tution_name = $data->tution_name;

        $params->year_1 = $data->year_1;
        $params->year_2 = $data->year_2;
        $params->is_minority = $data->is_minority;
        $params->bank = $data->bank;
        $params->account_name = $data->account_name;
        $params->account_no = $data->account_no;
        $params->branch_name = $data->branch_name;
        $params->ifsc_code = $data->ifsc_code;
        $params->extension = $data->extension;
        $params->checkString = $data->checkString;
        $params->school_files = $data->school_files;
        $params->tution_files = $data->tution_files;
        $params->created_by = $data->created_by;
        $params->family_head_no = $data->family_head_no;
        $params->applicant_no = $data->applicant_no;
        $params->is_add = $data->is_add;
        $params->fee_type = $data->fee_type;
        $params->request_id = $data->request_id;
        $params->is_from = FROM_APP;

        $result = add_education($params);

        $category = $this->api_model->get_category($data->category_id);

        send_sms_new_request("education", $data->pfc_no, "Education", $category->name, "", "");

        echo $result;
    }

    // COMMON CODE IS USED THROUGH HELPER
    public function get_my_education_requests()
    {
        $this->load->helper('education_helper');
        $pfc_no = $this->input->post('pfc_no');
        $result = get_education($pfc_no);
        echo $result;
    }

    public function education_delete()
    {
        $this->load->helper('education_helper');
        $id = $this->input->post('id');
        $result = delete_education($id);
        echo json_encode($result);
    }

    public function education_delete_files()
    {
        $this->load->helper('education_helper');
        $id = $this->input->post('file_id');
        $result = delete_education_files($id);
        echo json_encode($result);
    }

    public function delete_education_requests()
    {
        $this->load->helper('education_helper');
        $id = $this->input->post('request_id');
        $result = delete_education_requests($id);
        echo json_encode($result);
    }

    public function hostel_view()
    {
        $this->load->helper('hostel_helper');
        $pfc_no = $this->input->post('pfc_no');
        $result = get_hostel($pfc_no);
        echo $result;
    }

}
