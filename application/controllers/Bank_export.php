<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Bank_export extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
    }

    public function cash_help($id)
    {
        $monthly_help = $this->landmark_model->get_cash_help_details($id);
				$year = $monthly_help->year;
        $arr_vendors = explode(",", $monthly_help->vendors);
        $arrMonths = explode(",", $monthly_help->months);
        foreach ($arrMonths as $month)
        {
            $month_names .= get_month_name($month) . "-";
        }
        $month_names = substr_replace($month_names, "", -1);
        $file_reference = "DSF " . substr($month_names, 0, 3)  . " " . substr($year, -2);
        $month_names = $month_names . "" . $year;
        $details = $this->landmark_model->cash_help_family_details();
        $file_data = array();
        $file_cnt = 0;
        $row = 0;
        $sahyog_trust_bank_account_no = "121705001776";
        foreach ($details as $list)
        {

            $total_amt = 0;
            if (1 && ($list->vp_cnt > 0 || $list->vs_cnt > 0 || $list->tmb_cnt > 0))
            {
                /*
                  $total_amt = (($list->vs_cnt * $monthly_help->vadil_amt * $monthly_help->months_cnt)
                  + ($list->vp_cnt * $monthly_help->monthly_amt * $monthly_help->months_cnt)
                  + ($list->family_cnt * $monthly_help->addon_cash_amt * $monthly_help->months_cnt));
                 */
                $total_amt = ($list->vs_cnt * $monthly_help->vadil_amt * $monthly_help->months_cnt) + ($list->vp_cnt * $monthly_help->monthly_amt * $monthly_help->months_cnt);

                if ($total_amt < 2000)
                {
                    $total_amt = 2000;
                }

                if ($monthly_help->addon_cash_amt > 0)
                {
                    $total_amt = $total_amt + ($list->family_cnt * $monthly_help->addon_cash_amt * $monthly_help->months_cnt);
                }

                if (in_array($list->vendor_id, $arr_vendors))
                {
                    $total_amt = $total_amt + ($list->tmb_cnt * $monthly_help->tmb_amt * $monthly_help->months_cnt);
                }
                $monthly_amt = $total_amt / $monthly_help->months_cnt;
								
								
							if (strpos($list->vp_bank, "ICICI") !== false)
							{
									$file_data[$file_cnt]->type = "WIB";
									$file_data[$file_cnt]->ifsc_code = "";
							}
							else
							{
									$file_data[$file_cnt]->type = "NFT";
									$file_data[$file_cnt]->ifsc_code = $list->vp_ifsc_code;
							}
							$name = explode(" ", $list->vp_account_name);
							$remarks = $list->pfc_no . " " . $month_names;
							$remarks_benf = "DSF " . $month_names;
							$file_data[$file_cnt]->amount = $total_amt;
							$file_data[$file_cnt]->pfc_no = $list->pfc_no;
							$file_data[$file_cnt]->debit_account = $sahyog_trust_bank_account_no;
							$file_data[$file_cnt]->member_name = $list->vp_account_name;
							$file_data[$file_cnt]->account_no = $list->vp_account_no;
							
							$file_data[$file_cnt]->remarks = $list->vp_ifsc_code;
							$file_data[$file_cnt]->same = "same details";
							$file_data[$file_cnt]->row = $row;
							$file_data[$file_cnt]->remarks = $remarks;
							$file_data[$file_cnt]->remarks_benf = $remarks_benf;
							$file_cnt++;

							/*
                if ($list->vs_account_no == $list->vp_account_no)
                {
                   
                }
                else
                {
                    if (!empty($list->vs_bank))
                    {
                        if (strpos($list->vs_bank, "ICICI") !== false)
                        {
                            $file_data[$file_cnt]->type = "WIB";
                        }
                        else
                        {
                            $file_data[$file_cnt]->type = "NFT";
                        }

                        $amt = 0;

                        $amt = ($list->vs_cnt * $monthly_help->vadil_amt * $monthly_help->months_cnt);

                        if ($amt < 2000)
                        {
                            $amt = 2000;
                        }
                        if ($monthly_help->addon_cash_amt > 0)
                        {
                            $amt = $amt + ($list->family_cnt * $monthly_help->addon_cash_amt * $monthly_help->months_cnt);
                        }



                        $remarks = $list->pfc_no . " " . $month_names;
                        $remarks_benf = "DSF " . $month_names;
                        $file_data[$file_cnt]->amount = $amt;
                        $file_data[$file_cnt]->pfc_no = $list->pfc_no;
                        $file_data[$file_cnt]->debit_account = $sahyog_trust_bank_account_no;
                        $file_data[$file_cnt]->member_name = $list->vs_account_name;
                        $file_data[$file_cnt]->account_no = $list->vs_account_no;
                        $file_data[$file_cnt]->ifsc_code = $list->vs_ifsc_code;
                        $file_data[$file_cnt]->same = "vs present";
                        $file_data[$file_cnt]->row = $row;
                        $file_data[$file_cnt]->bank = $list->vs_bank;
                        $file_data[$file_cnt]->remarks = $remarks;
                        $file_data[$file_cnt]->remarks_benf = $remarks_benf;
                        $file_cnt++;
                    }

                    if (!empty($list->vp_bank))
                    {
                        if (strpos($list->vp_bank, "ICICI") !== false)
                        {
                            $file_data[$file_cnt]->type = "WIB";
                        }
                        else
                        {
                            $file_data[$file_cnt]->type = "NFT";
                        }
                        $amt = 0;

                        $amt = ($list->vp_cnt * $monthly_help->monthly_amt * $monthly_help->months_cnt);

                        if ($amt < 2000)
                        {
                            $amt = 2000;
                        }
                        if ($monthly_help->addon_cash_amt > 0)
                        {
                            $amt = $amt + ($list->family_cnt * $monthly_help->addon_cash_amt * $monthly_help->months_cnt);
                        }


                        if (in_array($list->vendor_id, $arr_vendors))
                        {
                            $amt = $amt + ($list->tmb_cnt * $monthly_help->tmb_amt * $monthly_help->months_cnt);
                        }

                        $remarks = $list->pfc_no . " " . $month_names;
                        $remarks_benf = "DSF " . $month_names;
                        $file_data[$file_cnt]->amount = $amt;
                        $file_data[$file_cnt]->pfc_no = $list->pfc_no;
                        $file_data[$file_cnt]->debit_account = $sahyog_trust_bank_account_no;
                        $file_data[$file_cnt]->member_name = $list->vp_account_name;
                        $file_data[$file_cnt]->account_no = $list->vp_account_no;
                        $file_data[$file_cnt]->ifsc_code = $list->vp_ifsc_code;
                        $file_data[$file_cnt]->same = "vp present";
                        $file_data[$file_cnt]->row = $row;
                        $file_data[$file_cnt]->bank = $list->vp_bank;
                        $file_data[$file_cnt]->remarks = strtoupper($remarks);
                        $file_data[$file_cnt]->remarks_benf = strtoupper($remarks_benf);
                        $file_cnt++;
                    }
                }
								
								*/
            }
            $row++;
        }

        $file_name = "LL_" . date("Y-m-d-H-i-s") . "_Sahyog_Cash_Bank_Details.xls";
        $this->common_format($file_name, $file_data, $sahyog_trust_bank_account_no, $file_reference);
    }

    public function addon_help($id)
    {
        $monthly_help = $this->landmark_model->get_addon_help_details($id);
				$year = $monthly_help->year;
        $arrMonths = explode(",", $monthly_help->months);
        foreach ($arrMonths as $month)
        {
            $month_names .= get_month_name($month) . "-";
        }
        $month_names = substr_replace($month_names, "", -1);
        $file_reference = "DSF " . substr($month_names, 0, 3)  . " " . substr($year, -2);
        $month_names = $month_names . "" . $year;
        $details = $this->landmark_model->monthly_help_family_details();
        $file_data = array();
        $file_cnt = 0;
        $row = 0;
        $sahyog_trust_bank_account_no = "121705001776";
        foreach ($details as $list)
        {
            if ($list->member_name <> "" && ($list->vp_cnt > 0 || $list->vs_cnt > 0))
            {
                $total_amt = (($list->vs_cnt * $monthly_help->vadil_amt * $monthly_help->months_cnt) + ($list->vp_cnt * $monthly_help->monthly_amt * $monthly_help->months_cnt));

                $monthly_amt = $total_amt / $monthly_help->months_cnt;
                if ($monthly_amt < 2000)
                {
                    $monthly_amt = 2000;
                    $total_amt = $monthly_amt * $monthly_help->months_cnt;
                }

                if ($list->vs_account_no == $list->vp_account_no)
                {
                    if (strpos($list->vp_bank, "ICICI") !== false)
                    {
                        $file_data[$file_cnt]->type = "WIB";
												$file_data[$file_cnt]->ifsc_code = "";
                    }
                    else
                    {
                        $file_data[$file_cnt]->type = "NFT";
												$file_data[$file_cnt]->ifsc_code = $list->vp_ifsc_code;
                    }
                    $name = explode(" ", $list->vp_account_name);
                    $remarks = $list->pfc_no . " " . $month_names;
                    $remarks_benf = "DSF " . $month_names;
                    $file_data[$file_cnt]->amount = $total_amt;
                    $file_data[$file_cnt]->pfc_no = $list->pfc_no;
                    $file_data[$file_cnt]->debit_account = $sahyog_trust_bank_account_no;
                    $file_data[$file_cnt]->member_name = $list->vp_account_name;
                    $file_data[$file_cnt]->account_no = $list->vp_account_no;
                    
                    $file_data[$file_cnt]->remarks = $list->vp_ifsc_code;
                    $file_data[$file_cnt]->same = "same details";
                    $file_data[$file_cnt]->row = $row;
                    $file_data[$file_cnt]->remarks = $remarks;
                    $file_data[$file_cnt]->remarks_benf = $remarks_benf;
                    $file_cnt++;
                }
                else
                {
                    if (!empty($list->vs_bank))
                    {
                        if (strpos($list->vs_bank, "ICICI") !== false)
                        {
                            $file_data[$file_cnt]->type = "WIB";
														$file_data[$file_cnt]->ifsc_code = "";
                        }
                        else
                        {
                            $file_data[$file_cnt]->type = "NFT";
														$file_data[$file_cnt]->ifsc_code = $list->vs_ifsc_code;
                        }
                        $remarks = $list->pfc_no . " " . $month_names;
                        $remarks_benf = "DSF " . $month_names;
                        $file_data[$file_cnt]->amount = $list->vs_cnt * $monthly_help->vadil_amt * $monthly_help->months_cnt;
                        $file_data[$file_cnt]->pfc_no = $list->pfc_no;
                        $file_data[$file_cnt]->debit_account = $sahyog_trust_bank_account_no;
                        $file_data[$file_cnt]->member_name = $list->vs_account_name;
                        $file_data[$file_cnt]->account_no = $list->vs_account_no;
                        
                        $file_data[$file_cnt]->same = "vs present";
                        $file_data[$file_cnt]->row = $row;
                        $file_data[$file_cnt]->bank = $list->vs_bank;
                        $file_data[$file_cnt]->remarks = $remarks;
                        $file_data[$file_cnt]->remarks_benf = $remarks_benf;
                        $file_cnt++;
                    }

                    if (!empty($list->vp_bank))
                    {
                        if (strpos($list->vp_bank, "ICICI") !== false)
                        {
                            $file_data[$file_cnt]->type = "WIB";
														$file_data[$file_cnt]->ifsc_code = "";
                        }
                        else
                        {
                            $file_data[$file_cnt]->type = "NFT";
														$file_data[$file_cnt]->ifsc_code = $list->vp_ifsc_code;
                        }
                        /* if($list->vp_cnt * $monthly_help->monthly_amt * $monthly_help->months_cnt < 2000)
                          {
                          $amt  = 2000;
                          }else{
                          $amt = $list->vp_cnt * $monthly_help->monthly_amt * $monthly_help->months_cnt;
                          } */
                        $remarks = $list->pfc_no . " " . $month_names;
                        $remarks_benf = "DSF " . $month_names;
                        $file_data[$file_cnt]->amount = $list->vp_cnt * $monthly_help->monthly_amt * $monthly_help->months_cnt;
                        $file_data[$file_cnt]->pfc_no = $list->pfc_no;
                        $file_data[$file_cnt]->debit_account = $sahyog_trust_bank_account_no;
                        $file_data[$file_cnt]->member_name = $list->vp_account_name;
                        $file_data[$file_cnt]->account_no = $list->vp_account_no;
                        
                        $file_data[$file_cnt]->same = "vp present";
                        $file_data[$file_cnt]->row = $row;
                        $file_data[$file_cnt]->bank = $list->vp_bank;
                        $file_data[$file_cnt]->remarks = $remarks;
                        $file_data[$file_cnt]->remarks_benf = $remarks_benf;
                        $file_cnt++;
                    }
                }
            }
            $row++;
        }

        $file_name = "LL_" . date("Y-m-d-H-i-s") . "_Sahyog_Addon_Bank_Details.xls";

        $this->common_format($file_name, $file_data, $sahyog_trust_bank_account_no, $file_reference);
    }

    public function monthly_help($id)
    {
        $monthly_help = $this->landmark_model->get_monthly_help_details($id);
				$year = $monthly_help->year;
        $arrMonths = explode(",", $monthly_help->months);
        foreach ($arrMonths as $month)
        {
            $month_names .= get_month_name($month) . "-";
        }
        $month_names = substr_replace($month_names, "", -1);
        $file_reference = "DSF " . substr($month_names, 0, 3)  . " " . substr($year, -2);
        $month_names = $month_names . "" . $year;

        $details = $this->landmark_model->monthly_help_family_details();
        $file_data = array();
        $file_cnt = 0;
        $row = 0;
        $sahyog_trust_bank_account_no = "121705001776";
        foreach ($details as $list)
        {
            if ($list->member_name <> "" && ($list->vp_cnt > 0 || $list->vs_cnt > 0))
            {
                $total_amt = (($list->vs_cnt * $monthly_help->vadil_amt * $monthly_help->months_cnt) + ($list->vp_cnt * $monthly_help->monthly_amt * $monthly_help->months_cnt));

                $monthly_amt = $total_amt / $monthly_help->months_cnt;
                if ($monthly_amt < 2000)
                {
                    $monthly_amt = 2000;
                    $total_amt = $monthly_amt * $monthly_help->months_cnt;
                }

                if ($list->vs_account_no == $list->vp_account_no)
                {
                    if (strpos($list->vp_bank, "ICICI") !== false)
                    {
                        $file_data[$file_cnt]->type = "WIB";
												$file_data[$file_cnt]->ifsc_code = "";
                    }
                    else
                    {
                        $file_data[$file_cnt]->type = "NFT";
												$file_data[$file_cnt]->ifsc_code = $list->vp_ifsc_code;
                    }
                    $name = explode(" ", $list->vp_account_name);
                    $remarks = $list->pfc_no . " " . $month_names;
                    $remarks_benf = "DSF " . $month_names;
                    $file_data[$file_cnt]->amount = $total_amt;
                    $file_data[$file_cnt]->pfc_no = $list->pfc_no;
                    $file_data[$file_cnt]->debit_account = $sahyog_trust_bank_account_no;
                    $file_data[$file_cnt]->member_name = $list->vp_account_name;
                    $file_data[$file_cnt]->account_no = $list->vp_account_no;
                    
                    $file_data[$file_cnt]->remarks = $list->vp_ifsc_code;
                    $file_data[$file_cnt]->same = "same details";
                    $file_data[$file_cnt]->row = $row;
                    $file_data[$file_cnt]->remarks = $remarks;
                    $file_data[$file_cnt]->remarks_benf = $remarks_benf;
                    $file_cnt++;
                }
                else
                {
                    if (!empty($list->vs_bank))
                    {
                        if (strpos($list->vs_bank, "ICICI") !== false)
                        {
                            $file_data[$file_cnt]->type = "WIB";
														$file_data[$file_cnt]->ifsc_code = "";
                        }
                        else
                        {
                            $file_data[$file_cnt]->type = "NFT";
														$file_data[$file_cnt]->ifsc_code = $list->vs_ifsc_code;
                        }
                        $remarks = $list->pfc_no . " " . $month_names;
                        $remarks_benf = "DSF " . $month_names;
                        $file_data[$file_cnt]->amount = $list->vs_cnt * $monthly_help->vadil_amt * $monthly_help->months_cnt;
                        $file_data[$file_cnt]->pfc_no = $list->pfc_no;
                        $file_data[$file_cnt]->debit_account = $sahyog_trust_bank_account_no;
                        $file_data[$file_cnt]->member_name = $list->vs_account_name;
                        $file_data[$file_cnt]->account_no = $list->vs_account_no;
                        
                        $file_data[$file_cnt]->same = "vs present";
                        $file_data[$file_cnt]->row = $row;
                        $file_data[$file_cnt]->bank = $list->vs_bank;
                        $file_data[$file_cnt]->remarks = $remarks;
                        $file_data[$file_cnt]->remarks_benf = $remarks_benf;
                        $file_cnt++;
                    }

                    if (!empty($list->vp_bank))
                    {
                        if (strpos($list->vp_bank, "ICICI") !== false)
                        {
                            $file_data[$file_cnt]->type = "WIB";
														$file_data[$file_cnt]->ifsc_code = "";
                        }
                        else
                        {
                            $file_data[$file_cnt]->type = "NFT";
														$file_data[$file_cnt]->ifsc_code = $list->vp_ifsc_code;
                        }
                        if ($list->vp_cnt * $monthly_help->monthly_amt * $monthly_help->months_cnt < 2000)
                        {
                            $amt = 2000;
                        }
                        else
                        {
                            $amt = $list->vp_cnt * $monthly_help->monthly_amt * $monthly_help->months_cnt;
                        }
                        $remarks = $list->pfc_no . " " . $month_names;
                        $remarks_benf = "DSF " . $month_names;
                        $file_data[$file_cnt]->amount = $amt;
                        $file_data[$file_cnt]->pfc_no = $list->pfc_no;
                        $file_data[$file_cnt]->debit_account = $sahyog_trust_bank_account_no;
                        $file_data[$file_cnt]->member_name = $list->vp_account_name;
                        $file_data[$file_cnt]->account_no = $list->vp_account_no;
                        
                        $file_data[$file_cnt]->same = "vp present";
                        $file_data[$file_cnt]->row = $row;
                        $file_data[$file_cnt]->bank = $list->vp_bank;
                        $file_data[$file_cnt]->remarks = strtoupper($remarks);
                        $file_data[$file_cnt]->remarks_benf = strtoupper($remarks_benf);
                        $file_cnt++;
                    }
                }
            }
            $row++;
        }

        $file_name = "LL_" . date("Y-m-d-H-i-s") . "_Sahyog_Monthly_Bank_Details.xls";

        $this->common_format($file_name, $file_data, $sahyog_trust_bank_account_no, $file_reference);
    }

    public function sahyog_loan()
    {
        $status = $this->input->get('status');
        $option = $this->input->get('options');
        $startdate = $this->input->get('startdate');
        $file_reference = "DSF " . date('M') . ' ' . substr(date('Y'), -2);

        $details = $this->landmark_model->get_sahyog_loan_details($status, $option, $startdate);
        $file_data = array();
        $file_cnt = 0;
        $row = 0;
        $sahyog_trust_bank_account_no = "121705001776";
        foreach ($details as $list)
        {
            if (strpos($list->bank, "ICICI") !== false)
            {
                $file_data[$file_cnt]->type = "WIB";
								$file_data[$file_cnt]->ifsc_code = "";
            }
            else
            {
                $file_data[$file_cnt]->type = "NFT";
								$file_data[$file_cnt]->ifsc_code = $list->ifsc_code;
            }
            $name = explode(" ", $list->account_name);
            $remarks = $list->pfc_no;
            $remarks_benf = "DSF ";
            $file_data[$file_cnt]->amount = $list->approved_amt;
            $file_data[$file_cnt]->pfc_no = $list->pfc_no;
            $file_data[$file_cnt]->debit_account = $sahyog_trust_bank_account_no;
            $file_data[$file_cnt]->member_name = $list->account_name;
            $file_data[$file_cnt]->account_no = $list->account_no;
            
            $file_data[$file_cnt]->row = $row;
            $file_data[$file_cnt]->remarks = $remarks;
            $file_data[$file_cnt]->remarks_benf = $remarks_benf;
            $file_cnt++;
        }

        $file_name = "LL_" . date("Y-m-d-H-i-s") . "_Sahyog_Loan_Bank_Details.xls";
        $this->common_format($file_name, $file_data, $sahyog_trust_bank_account_no, $file_reference);
    }

    public function education()
    {
        $status = $this->input->get('status');
        $startdate = $this->input->get('startdate');
        $option = $this->input->get('options');
        $file_reference = "DSF " . date('M') . ' ' . substr(date('Y'), -2);

        $details = $this->landmark_model->get_export_education_bank_details($startdate);
        $file_data = array();
        $file_cnt = 0;
        $row = 0;
        $sahyog_education_bank_account_no = "121705001781";
        foreach ($details as $list)
        {
            if (strpos($list->bank, "ICICI") !== false)
            {
                $file_data[$file_cnt]->type = "WIB";
								$file_data[$file_cnt]->ifsc_code = "";
            }
            else
            {
                $file_data[$file_cnt]->type = "NFT";
								 $file_data[$file_cnt]->ifsc_code = $list->ifsc_code;
            }
            $name = explode(" ", $list->account_name);
            $remarks = $list->pfc_no;
            $remarks_benf = "DSF Education ";
            $file_data[$file_cnt]->amount = $list->approved_amt;
            $file_data[$file_cnt]->pfc_no = $list->pfc_no;
            $file_data[$file_cnt]->debit_account = $sahyog_education_bank_account_no;
            $file_data[$file_cnt]->member_name = $list->account_name;
            $file_data[$file_cnt]->account_no = $list->account_no;
            
            $file_data[$file_cnt]->row = $row;
            $file_data[$file_cnt]->remarks = $remarks;
            $file_data[$file_cnt]->remarks_benf = $remarks_benf;
            $file_cnt++;
        }
        $file_name = "Education_" . $staname . "_" . date("Y-m-d-H-i-s") . "_Education_Bank_Details.xls";
        $this->common_format($file_name, $file_data, $sahyog_education_bank_account_no, $file_reference);
    }

    public function medical()
    {
        $status = $this->input->get('status');
        $startdate = $this->input->get('startdate');
        $option = $this->input->get('options');
        $file_reference = "DSF " . date('M') . ' ' . substr(date('Y'), -2);

        $details = $this->landmark_model->get_export_medical_bank_details($startdate);
        $file_data = array();
        $file_cnt = 0;
        $row = 0;
        $sahyog_medical_bank_account_no = "121705001782";
        foreach ($details as $list)
        {
            if (strpos($list->bank, "ICICI") !== false)
            {
                $file_data[$file_cnt]->type = "WIB";
                $file_data[$file_cnt]->ifsc_code = "";
            }
            else
            {
                $file_data[$file_cnt]->type = "NFT";
                $file_data[$file_cnt]->ifsc_code = $list->ifsc_code;
            }
            $name = explode(" ", $list->account_name);
            $remarks = $list->pfc_no;
            $remarks_benf = "DSF Medical ";
            $file_data[$file_cnt]->amount = $list->approved_amt;
            $file_data[$file_cnt]->pfc_no = $list->pfc_no;
            $file_data[$file_cnt]->debit_account = $sahyog_medical_bank_account_no;
            $file_data[$file_cnt]->member_name = $list->account_name;
            $file_data[$file_cnt]->account_no = $list->account_no;
            
            $file_data[$file_cnt]->row = $row;
            $file_data[$file_cnt]->remarks = $remarks;
            $file_data[$file_cnt]->remarks_benf = $remarks_benf;
            $file_cnt++;
        }
        $file_name = "Medical_" . $staname . "_" . date("Y-m-d-H-i-s") . "_Medical_Bank_Details.xls";
        $this->common_format($file_name, $file_data, $sahyog_medical_bank_account_no, $file_reference);
    }												 

    public function common_format($file_name, $file_data, $sahyog_trust_bank_account_no, $file_reference)
    {
        $this->load->library('excel');
        $objPHPExcel = new PHPExcel();
        $objPHPExcel->setActiveSheetIndex(0);
        $objPHPExcel->setActiveSheetIndex(0);
// set Header
        $range = 'A1:W9999';
        $objPHPExcel->getActiveSheet()
                ->getStyle($range)
                ->getNumberFormat()
                ->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);

        $objPHPExcel->getActiveSheet()->setTitle("INSTRUCTIONS");

        $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Instruction to create the uploadable file');
        $objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->SetCellValue('A3', 'Sr. No.');
        $objPHPExcel->getActiveSheet()->SetCellValue('B3', 'Instructions');
        $objPHPExcel->getActiveSheet()->getStyle("A3")->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->getStyle("B3")->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->SetCellValue('A4', '1');
        $objPHPExcel->getActiveSheet()->SetCellValue('B4', 'This file helps in creating the uploadable file for transaction through bulk upload in CIB.');
        $objPHPExcel->getActiveSheet()->SetCellValue('A5', '2');
        $objPHPExcel->getActiveSheet()->SetCellValue('B5', 'All data should be entered into light gold colour shaded cells only. (i.e E1,E2, G1 and A4 to E5004).');
        $objPHPExcel->getActiveSheet()->SetCellValue('A6', '3');
        $objPHPExcel->getActiveSheet()->SetCellValue('B6', 'Cell E1: In this cell, account number should be entered, amount to be reversed in case of failure of transaction. (Mostly this is same as debit account).');
        $objPHPExcel->getActiveSheet()->SetCellValue('A7', '4');
        $objPHPExcel->getActiveSheet()->SetCellValue('B7', 'Cell G1: In this cell, remarks at file level can be entered which will be displayed to checker and during inquiry options.');
        $objPHPExcel->getActiveSheet()->SetCellValue('A8', '5');
        $objPHPExcel->getActiveSheet()->SetCellValue('B8', 'Cell A5 to A5004: In these cells, transaction type should be filled. Only 4 values can be entered into this field depending upon transaction mode. i.e. For fund transfer within bank "WIB", for NEFT "NFT", for RTGS "RTG" and for IMPS "IFC".');


        $objWorkSheet = $objPHPExcel->createSheet(2);
        $objWorkSheet->setTitle("Converter");

        $objWorkSheet->mergeCellsByColumnAndRow(0, 1, 3, 1);
        $objWorkSheet->SetCellValue('A1', 'Trace Account →
(Where amount to be reversed in case of transaction failure)');

        $objWorkSheet->mergeCellsByColumnAndRow(0, 2, 3, 2);
        $objWorkSheet->SetCellValue('A2', 'Date of Transaction (Current Date or Future date for scheduled transaction)');

        $objWorkSheet->SetCellValue('F1', 'File Reference →
Maximum 10 character');
        $objWorkSheet->mergeCells('F1:F2');
        
        $objWorkSheet->getRowDimension('1')->setRowHeight(30.00);
        $objWorkSheet->getRowDimension('2')->setRowHeight(30.00);

        $objWorkSheet->SetCellValue('E1', $sahyog_trust_bank_account_no);
        $objWorkSheet->setCellValueExplicit('E2', '=TODAY()');

        $objWorkSheet->mergeCellsByColumnAndRow(6, 1, 7, 2);

        $objWorkSheet->SetCellValue('G1', $file_reference);

        $objWorkSheet->SetCellValue('A4', 'Transaction type 
(Within Bank (WIB)/
NEFT (NFT)/
RTGS (RTG)/
IMPS (IFC))');
        $objWorkSheet->SetCellValue('B4', 'Debit Account no Should be exactly 12 digit');
        $objWorkSheet->SetCellValue('C4', 'IFSC (Always 11 character alphanumeric and 5th character always 0 (zero)) (For ICICI bank accounts keep it blank)');
        $objWorkSheet->SetCellValue('D4', 'Beneficiary Account No (Max length for other bank 34 character alphanumeric and for ICICI Bank 12 digit number )');
        $objWorkSheet->SetCellValue('E4', 'Beneficiary Name (Max length 32 Character) (No Special Character is allowed but Space is allowed)');
        $objWorkSheet->SetCellValue('F4', 'Amount (₹) (Should not be more than 15 digit including decimals and paise)');
        $objWorkSheet->SetCellValue('G4', 'Remarks for Client (should not be more than 21 characters)');
        $objWorkSheet->SetCellValue('H4', 'Remarks for Beneficiary (should not be more than 30 characters)');

        $objWorkSheet->SetCellValue('J1', 'OutPut (from J4 to last line having data) to be copied and pasted into notepad and save as .txt file.');
        $objWorkSheet->setCellValueExplicit('J4', '=IF(AND(LEN(E1)=12,ISNUMBER(VALUE(E1)),ISERROR(MATCH("Please correct data",$J$5:$J$5004,0)),ISNUMBER(E2),E2>=TODAY(),LEN(G1)<11,LEN(SUM(IFERROR(ROUND($F$5:$F$5004,2),0)))<16),"FHR|0011|"&E1&"|INR|"&SUM(IFERROR(ROUND($F$5:$F$5004,2),0))&"|"&COUNT($F$5:$F$5004)&"|"&TEXT(E2,"mm/dd/yyyy")&"|"&G1&"^","Please correct data")');

        $objWorkSheet->getStyle('A1:A' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
        $objWorkSheet->getStyle('B1:B' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
        $objWorkSheet->getStyle('C1:C' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
        $objWorkSheet->getStyle('D1:D' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
        $objWorkSheet->getStyle('E1:E' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
        $objWorkSheet->getStyle('F1:F' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
        $objWorkSheet->getStyle('G1:G' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
        $objWorkSheet->getStyle('H1:H' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);

        $objWorkSheet->getStyle('B4:B10485')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
//$objWorkSheet->getStyle('C4:C' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
        $objWorkSheet->getStyle('C4:C10485')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
        $objWorkSheet->getStyle('D4:D' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
//$objWorkSheet->getStyle('E4:E' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
        $objWorkSheet->getStyle('E4:E10485')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
        $objWorkSheet->getStyle('F5:F' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
        $objWorkSheet->getStyle('F4:F' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
//$objWorkSheet->getStyle('G4:G' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);
        $objWorkSheet->getStyle('G4:G10485')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
        $objWorkSheet->getStyle('H4:H' . $objPHPExcel->getActiveSheet()->getHighestRow())->getAlignment()->setWrapText(true);

        $objWorkSheet->getColumnDimension('A')->setWidth(19.56);
        $objWorkSheet->getColumnDimension('B')->setWidth(19.56);
        $objWorkSheet->getColumnDimension('C')->setWidth(19.56);
        $objWorkSheet->getColumnDimension('D')->setWidth(19.56);
        $objWorkSheet->getColumnDimension('E')->setWidth(30.11);
        $objWorkSheet->getColumnDimension('F')->setWidth(30.11);
        $objWorkSheet->getColumnDimension('G')->setWidth(19.56);
        $objWorkSheet->getColumnDimension('H')->setWidth(19.56);
        $objWorkSheet->getColumnDimension('J')->setWidth(100.00);
        $objWorkSheet->getColumnDimension('I')->setWidth(00.50);

        $objWorkSheet->getStyle('A1')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $objWorkSheet->getStyle('A2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $objWorkSheet->getStyle('E1')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $objWorkSheet->getStyle('E2')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $objWorkSheet->getStyle('F1')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $objWorkSheet->getStyle('G1')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

        $objWorkSheet->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
        $objWorkSheet->getStyle('A2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
        $objWorkSheet->getStyle('E1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
        $objWorkSheet->getStyle('E2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
        $objWorkSheet->getStyle('F1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
        $objWorkSheet->getStyle('G1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

        $objWorkSheet->getStyle('A4')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $objWorkSheet->getStyle('B4')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $objWorkSheet->getStyle('C4')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $objWorkSheet->getStyle('D4')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $objWorkSheet->getStyle('E4')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $objWorkSheet->getStyle('F4')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $objWorkSheet->getStyle('G4')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $objWorkSheet->getStyle('H4')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $objWorkSheet->getStyle('J1')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        
        $styleArray = array(
            'font' => array(
                'color' => array('rgb' => 'FFFFFF'),
                'size' => 11,
                'name' => 'Calibri'
            ), 'fill' => array(
                'type' => PHPExcel_Style_Fill::FILL_SOLID,
                'color' => array('rgb' => '000000')
        ));
        $objWorkSheet->getStyle('A4:H4')->applyFromArray($styleArray);
        $objWorkSheet->getStyle('A1:D2')->applyFromArray($styleArray);
        $objWorkSheet->getStyle('F1:F2')->applyFromArray($styleArray);
        
        $styleArray1 = array(
            'font' => array(
                'color' => array('rgb' => '000000'),
                'size' => 10,
                'name' => 'Calibri'
            ), 'fill' => array(
                'type' => PHPExcel_Style_Fill::FILL_SOLID,
                'color' => array('rgb' => 'FFE699')
        ));
        $objWorkSheet->getStyle('A5:H9999')->applyFromArray($styleArray1);
        $objWorkSheet->getStyle('E1:E2')->applyFromArray($styleArray1);
        $objWorkSheet->getStyle('G1:H2')->applyFromArray($styleArray1);
        
        $styleArray2 = array(
            'font' => array(
                'color' => array('rgb' => '000000'),
                'size' => 10,
                'name' => 'Calibri'
            ), 'fill' => array(
                'type' => PHPExcel_Style_Fill::FILL_SOLID,
                'color' => array('rgb' => 'C5E0B4')
        ));
        $objWorkSheet->getStyle('J4:J9999')->applyFromArray($styleArray2);
        
        $styleArray3 = array(
            'font' => array(
                'color' => array('rgb' => '000000'),
                'size' => 10,
                'name' => 'Calibri'
            ), 'fill' => array(
                'type' => PHPExcel_Style_Fill::FILL_SOLID,
                'color' => array('rgb' => 'C00000')
        ));
        $objWorkSheet->getStyle('I')->applyFromArray($styleArray3);

				$objPHPExcel->getActiveSheet()->getStyle('A1:A9999')->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);
				$objPHPExcel->getActiveSheet()->getStyle('B1:B9999')->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_GENERAL);
				$objPHPExcel->getActiveSheet()->getStyle('C1:C9999')->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_NUMBER);
				$objPHPExcel->getActiveSheet()->getStyle('D1:D9999')->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);
				$objPHPExcel->getActiveSheet()->getStyle('E1:E9999')->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);
				$objPHPExcel->getActiveSheet()->getStyle('F1:F9999')->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);
				$objPHPExcel->getActiveSheet()->getStyle('G1:G9999')->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);
				$objPHPExcel->getActiveSheet()->getStyle('H1:H9999')->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_TEXT);

                $objPHPExcel->getActiveSheet()->getStyle('E2')->getNumberFormat()->setFormatCode('mmmm dd", "yyyy');

        $rowCount = 5;
        foreach ($file_data as $file)
        {
            $objWorkSheet->SetCellValue('A' . $rowCount, $file->type);
					//	$objPHPExcel->getActiveSheet()->getStyle('B' . $rowCount)->getNumberFormat()->setFormatCode('#,##0.00');
					$objWorkSheet->SetCellValue('B' . $rowCount, $file->debit_account, PHPExcel_Cell_DataType::TYPE_STRING);
			//		$objPHPExcel->getActiveSheet()->getStyle('C' . $rowCount)->getNumberFormat()->setFormatCode(PHPExcel_Style_NumberFormat::FORMAT_NUMBER);

            //$objWorkSheet->setCellValueExplicit('C' . $rowCount, $file->debit_account, PHPExcel_Cell_DataType::TYPE_NUMBER);
/*
$objPHPExcel->getActiveSheet()
    ->getStyle('A1')
    ->getNumberFormat()
    ->setFormatCode(
        PHPExcel_Style_NumberFormat::FORMAT_TEXT
    );*/
            $objWorkSheet->SetCellValue('C' . $rowCount, trim($file->ifsc_code));
            $objWorkSheet->setCellValueExplicit('D' . $rowCount, trim($file->account_no), PHPExcel_Cell_DataType::TYPE_STRING);
            $objWorkSheet->SetCellValue('E' . $rowCount, $file->member_name);
            $objWorkSheet->SetCellValue('F' . $rowCount, $file->amount);

            $objWorkSheet->SetCellValue('G' . $rowCount, strtoupper(mb_substr($file->remarks,0,21)));
            $objWorkSheet->SetCellValue('H' . $rowCount, strtoupper(mb_substr($file->remarks_benf,0,30)));
            $objWorkSheet->setCellValueExplicit('J' . $rowCount, '=IF(AND(ISBLANK(A' . $rowCount . '),ISBLANK(B' . $rowCount . '),ISBLANK(C' . $rowCount . '),ISBLANK(D' . $rowCount . '),ISBLANK(E' . $rowCount . '),ISBLANK(F' . $rowCount . '),ISBLANK(G' . $rowCount . ')),"",IF(AND(OR(A' . $rowCount . '="WIB",A' . $rowCount . '="NFT",A' . $rowCount . '="RTG",A' . $rowCount . '="IFC"),LEN(B' . $rowCount . ')=12,ISNUMBER(VALUE(B' . $rowCount . ')),IF(A' . $rowCount . '="WIB",ISBLANK(C' . $rowCount . '),AND(LEN(C' . $rowCount . ')=11,MID(C' . $rowCount . ',5,1)="0")),IF(A' . $rowCount . '="WIB",AND(LEN(D' . $rowCount . ')=12,ISNUMBER(VALUE(D' . $rowCount . '))),LEN(D' . $rowCount . ')<35),IF(ISNUMBER(F' . $rowCount . '),LEN(ROUND(F' . $rowCount . ',2))<16),LEN(G' . $rowCount . ')<31,IF(A' . $rowCount . '="WIB",OR(COUNTA(A' . $rowCount . ':G' . $rowCount . ')=6,COUNTA(A' . $rowCount . ':G' . $rowCount . ')=7),COUNTA(A' . $rowCount . ':G' . $rowCount . ')=7)),IF(A' . $rowCount . '="WIB","APW","APO")&"|"&A' . $rowCount . '&"|"&ROUND(F' . $rowCount . ',2)&"|INR|"&B' . $rowCount . '&"|0011|"&IF(A' . $rowCount . '="WIB","ICIC0000011",C' . $rowCount . ')&"|"&D' . $rowCount . '&"|0011|"&E' . $rowCount . '&"|"&G' . $rowCount . '&"|"&H' . $rowCount . '&"^","Please correct data"))');
            $objWorkSheet->getCell('J' . $rowCount)->getCalculatedValue();
            $rowCount++;
        }
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="' . $file_name . '"');
        header('Cache-Control: max-age=0');

        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->setPreCalculateFormulas(true);
        ob_clean();
        $objWriter->save('php://output');
    }
}
