<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo CLIENT_NAME; ?> | Families</title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <!-- Bootstrap 3.3.6 -->
    <link rel="stylesheet" href="<?php echo ADMIN_ASSETS_URL; ?>bootstrap/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <!-- Ionicons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/ionicons/2.0.1/css/ionicons.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="<?php echo ADMIN_ASSETS_URL; ?>css/AdminLTE.css">
    <!-- AdminLTE Skins. Choose a skin from the css/skins
         folder instead of downloading all of them to reduce the load. -->
    <link rel="stylesheet" href="<?php echo ADMIN_ASSETS_URL; ?>css/skins/_all-skins.min.css">
    <link rel="stylesheet" type="text/css" href="<?php echo ADMIN_ASSETS_URL; ?>cdns/datatables/datatables.css"/>
 <!-- <link rel="stylesheet" type="text/css" href="<?php echo ADMIN_ASSETS_URL; ?>cdns/datatables/DataTables-1.10.20/css/dataTables.bootstrap.css"/> -->
    <link rel="stylesheet" type="text/css" href="<?php echo ADMIN_ASSETS_URL; ?>cdns/datatables/Buttons-1.6.1/css/buttons.bootstrap.min.css"/>
    
    <link rel="stylesheet" type="text/css" href="<?php echo ADMIN_ASSETS_URL; ?>/cdns/select.dataTables.min.css">
    <link rel="stylesheet" type="text/css" href="<?php echo ADMIN_ASSETS_URL; ?>/cdns/buttons.dataTables.min.css">
    
    <link rel="stylesheet" href="<?php echo ADMIN_ASSETS_URL; ?>plugins/timepicker/bootstrap-timepicker.min.css">
    <!--Datepicker-->
    <link rel="stylesheet" href="<?php echo ADMIN_ASSETS_URL; ?>/plugins/datepicker/datepicker3.css">

    <link rel="stylesheet" href="<?php echo ADMIN_ASSETS_URL; ?>plugins/select2/select2.min.css">

    <link rel="stylesheet" href="<?php echo ADMIN_ASSETS_URL; ?>plugins/colorpicker/bootstrap-colorpicker.min.css">

    <link rel="stylesheet" href="<?php echo ADMIN_ASSETS_URL; ?>plugins/datetimepicker/datetimepicker.css">
    <link rel="stylesheet" href="<?php echo ADMIN_ASSETS_URL; ?>css/AdminLTE.min.css">

    <!-- jQuery 2.2.3 -->
    <script src="<?php echo ADMIN_ASSETS_URL; ?>plugins/jQuery/jquery-2.2.3.min.js"></script>
    <!-- Bootstrap 3.3.6 -->
    <script src="<?php echo ADMIN_ASSETS_URL; ?>bootstrap/js/bootstrap.min.js"></script>
    <!-- iCheck -->
    <script src="<?php echo ADMIN_ASSETS_URL; ?>plugins/iCheck/icheck.min.js"></script>

    <script src="<?php echo ADMIN_ASSETS_URL; ?>plugins/select2/select2.full.min.js"></script>

    <script>
        $(function () {
          $(".select2").select2();
        });
    </script>

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
    <style>
      .approve{
        cursor: pointer;
        font-size: 28px;
        color: lightseagreen;
      }

      .disapprove{
        cursor: pointer;
        font-size: 28px;
        color: lightcoral;
      }


      .loading__wrapper{position: fixed;;top: 0; left: 0;width: 100%; height: 100%;z-index: 9999999; background-color: rgba(37, 56, 88,0.7)}
      .loading__wrapper  svg {

        position: absolute;
        top: 50%;
        left: 50%;
        -webkit-transform: translate(-50%, -50%);
        transform: translate(-50%, -50%);
        width: 60px;
        height: 60px;
      } 
    </style>
    <script>
        var SITE_URL = "<?php echo SITE_URL; ?>";
    </script>
    <?php
    if (is_head_request_exists($pfc_no))
    {
    ?>
    <script>
        $(document).ready(function ()
        {
            $('#head').find('input, select, button, a').attr('disabled','disabled');
        });
    </script>
    <?php
    }
    ?>
  </head>
  <body class="hold-transition skin-blue sidebar-mini">
    <div class="wrapper">
      <?php include_once 'js_constant.php'; ?>
      <div class="content-wrapper" style="margin-left: 0;">
        <!-- Content Header (Page header) -->
        <?php
        if ($request_exists == 1)
        {
        ?>
          <section class="content-header">
            <h1>
              Request already exists for the PFC No <?php echo $pfc_no; ?>.
            </h1>
          </section>
        <?php
        }
        else
        {
        ?>
        <section class="content-header">
          <h1>
            <?php echo $module_title; ?>
          </h1>
        </section>

        <!-- Main content -->
        <section class="content">
          <div class="row">
            <div class="col-xs-12">
              <div class="box box-primary">
                <!-- /.box-header -->
                <form method="post" class="form-horizontal" id="frm_edit_family" name="frm_edit_family" enctype="multipart/form-data">
                <div class="box-body">
                  <div id="head">
                  <h3 class="box-title">PFC : <?php echo $pfc_no; ?></h3>
                  <input type="hidden" id="pfc_no" name="pfc_no" class="form-control" value="<?php echo $pfc_no; ?>" />
                  <div class="row">
                    <div class="col-md-3">
                      <label>First Name<span style="color:red;">*</span></label>
                      <input type="text" class="form-control" required id="txtFirstName" name="txtFirstName" placeholder="First Name" value="<?php echo $pfc_details->first_name; ?>">
                      <span class="help-block err"></span>
                    </div>
                    <div class="col-md-3">
                      <label>Middle Name<span style="color:red;">*</span></label>
                      <input type="text" class="form-control" required id="txtMiddleName" name="txtMiddleName" placeholder="Middle Name" value="<?php echo $pfc_details->middle_name; ?>">
                      <span class="help-block err"></span>
                    </div>
                    <div class="col-md-3">
                      <label>Grand Father Name<span style="color:red;">*</span></label>
                      <input type="text" class="form-control" required id="txtGrandFatherName" name="txtGrandFatherName" placeholder="Grand Father Name" value="<?php echo $pfc_details->grand_father_name; ?>">
                      <span class="help-block err"></span>
                    </div>
                    <div class="col-md-3">
                      <label>Family Surname<span style="color:red;">*</span></label>
                      <select class="form-control" id="txtFamilySurname" name="txtFamilySurname" required>
                        <option value="">Family Surname</option>
                        <?php
                        foreach ($family_surnames as $family_surname)
                        {
                          $selected = '';
                          if ($family_surname->name == $pfc_details->family_surname)
                            $selected = 'selected="selected"';

                          echo '<option value = "' . $family_surname->id . '" ' . $selected . '>' . $family_surname->name . '</option>';
                        }
                        ?>
                      </select>
                      <span class="help-block err"></span>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-3">
                      <label>Postal Surname<span style="color:red;">*</span></label>
                      <input type="text" class="form-control" required id="txtPostalSurname" name="txtPostalSurname" placeholder="Postal Surname" value="<?php echo $pfc_details->postal_surname; ?>">
                      <span class="help-block err"></span>
                    </div>
                    <div class="col-md-3">
                      <label>Vatani<span style="color:red;">*</span></label>
                      <select class="form-control" required id="ddlVatani" name="ddlVatani">
                        <option value="">Vatani</option>
                        <?php
                        foreach ($vatanis as $vatani)
                        {
                          $selected = '';
                          if ($vatani->name == $pfc_details->vatani)
                          {
                            $selected = 'selected = "selected"';
                          }

                          echo '<option value = "' . $vatani->id . '" ' . $selected . ' >' . $vatani->name . '</option>';
                        }
                        ?>
                      </select>
                      <span class="help-block err"></span>
                    </div>
                    <div class="col-md-3">
                      <label>Sampraday<span style="color:red;">*</span></label>
                      <select class="form-control" required id="ddlSampraday" name="ddlSampraday">
                      <option value="">Sampraday</option>
                      <?php
                      foreach ($sampradays as $sampraday)
                      {
                          $selected = '';
                          if ($sampraday->name == $pfc_details->sampraday)
                          {
                            $selected = 'selected = "selected"';
                          }

                          echo '<option value = "' . $sampraday->id . '" ' . $selected . ' >' . $sampraday->name . '</option>';
                      }
                      ?>
                      </select>
                      <span class="help-block err"></span>
                    </div>
                    <div class="col-md-3">
                      <label>Gachchh<span style="color:red;">*</span></label>
                      <select class="form-control" required id="ddlGachchh" name="ddlGachchh">
                      <option value="">Gachchh</option>
                      <?php
                      foreach ($gachchhs as $gachchh)
                      {
                          $selected = '';
                          if ($gachchh->name == $pfc_details->gachchh)
                          {
                            $selected = 'selected = "selected"';
                          }

                          echo '<option value = "' . $gachchh->id . '" ' . $selected . ' >' . $gachchh->name . '</option>';
                      }
                      ?>
                      </select>
                      <span class="help-block err"></span>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-3">
                      <label>Flat/Bungalow No.<span style="color:red;">*</span></label>
                      <input type="text" class="form-control" required id="txtAddress1" name="txtAddress1" placeholder="Flat/Bungalow No." value="<?php echo $pfc_details->address1; ?>">
                      <span class="help-block err"></span>
                    </div>
                    <div class="col-md-3">
                      <label>Building/Society Name<span style="color:red;">*</span></label>
                      <input type="text" class="form-control" required id="txtAddress2" name="txtAddress2" placeholder="Building/Society Name" value="<?php echo $pfc_details->address2; ?>">
                      <span class="help-block err"></span>
                    </div>
                    <div class="col-md-3">
                      <label>Road/Area Name<span style="color:red;">*</span></label>
                      <input type="text" class="form-control" required id="txtAddress3" name="txtAddress3" placeholder="Road/Area Name" value="<?php echo $pfc_details->address3; ?>">
                      <span class="help-block err"></span>
                    </div>
                    <div class="col-md-3">
                      <label>Sub City</label>
                      <input type="text" class="form-control" id="txtSubCity" name="txtSubCity" placeholder="Sub City" value="<?php echo $pfc_details->sub_city; ?>">
                      <span class="help-block err"></span>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-3">
                      <label>City<span style="color:red;">*</span></label>
                      <input type="text" class="form-control" required id="txtCity" name="txtCity" placeholder="City" value="<?php echo $pfc_details->city; ?>">
                      <span class="help-block err"></span>
                    </div>
                    <div class="col-md-3">
                      <label>State<span style="color:red;">*</span></label>
                      <input type="text" class="form-control" required id="txtState" name="txtState" placeholder="State" value="<?php echo $pfc_details->state; ?>">
                      <span class="help-block err"></span>
                    </div>
                    <div class="col-md-3">
                      <label>Country<span style="color:red;">*</span></label>
                      <input type="text" class="form-control" required id="txtCountry" name="txtCountry" placeholder="Country" value="<?php echo $pfc_details->country; ?>">
                      <span class="help-block err"></span>
                    </div>
                    <div class="col-md-3">
                      <label>Pincode<span style="color:red;">*</span></label>
                      <input type="text" class="form-control" required id="txtPincode" name="txtPincode" placeholder="Pincode" value="<?php echo $pfc_details->pincode; ?>">
                      <span class="help-block err"></span>
                    </div>
                  </div>
                  <br/>
                  <div class="row">
                    <div class="col-md-6">
                      <h4 class="box-title">Landline Numbers</h4>
                      <table id="dt_unity_pfc_landline_nos" width="100%" class="table table-bordered table-hover">
                        <thead>
                          <tr>
                            <th>Landline Name</th>
                            <th>Landline Number</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          foreach ($pfc_details->landline_numbers as $landline)
                          {
                          ?>
                            <tr>
                                <td><input type="text" class="form-control" id="txtLandlineName<?php echo $landline->id;?>" name="txtLandlineName<?php echo $landline->id;?>" placeholder="Landline Name" value="<?php echo $landline->landline_name; ?>"></td>
                                <td><input type="text" class="form-control" id="txtLandlineNo<?php echo $landline->id;?>" name="txtLandlineNo<?php echo $landline->id;?>" placeholder="Landline Number" value="<?php echo $landline->landline_no; ?>"></td>
                                <td><a class = "btn default btn-xs bg-red" id="del_landline" name="del_landline" data-id="<?php echo $landline->id; ?>" data-pfc="<?php echo $pfc_no; ?>"><i class="fa fa-trash i_link" title="Delete Landline"> Delete</i></a></td>
                            </tr>
                          <?php
                          }
                          ?>
                          <tr>
                              <td><input type="text" class="form-control" id="txtLandlineName" name="txtLandlineName" placeholder="Landline Name" value=""></td>
                              <td><input type="text" class="form-control" id="txtLandlineNo" name="txtLandlineNo" placeholder="Landline Number" value=""></td>
                              <td><a class = "btn default btn-xs bg-blue" id="add_landline" name="add_landline" data-pfc="<?php echo $pfc_no; ?>" ><i class="fa fa-plus i_link" title="Add Landline">    Add</i></a></td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                    <div class="col-md-6">
                      <h4 class="box-title">Emails</h4>
                      <table id="dt_unity_pfc_emails" width="100%" class="table table-bordered table-hover">
                        <thead>
                          <tr>
                            <th>Email Name</th>
                            <th>Email Address</th>
                            <th>Send Email</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          foreach ($pfc_details->emails as $email)
                          {
                          ?>
                            <tr>
                                <td><input type="text" class="form-control" id="txtEmailName<?php echo $email->id;?>" name="txtEmailName<?php echo $email->id;?>" placeholder="Email Name" value="<?php echo $email->email_name; ?>"></td>
                                <td><input type="text" class="form-control" id="txtEmailAddress<?php echo $email->id;?>" name="txtEmailAddress<?php echo $email->id;?>" placeholder="Email Address" value="<?php echo $email->email_address; ?>"></td>
                                <td>
                                  <select class="form-control" id="ddlSendEmail<?php echo $email->id;?>" name="ddlSendEmail<?php echo $email->id;?>">
                                    <option value = "1" <?php if ($email->send_email == 1) echo 'selected="selected"'; ?> >Yes</option>
                                    <option value = "0" <?php if ($email->send_email == 0) echo 'selected="selected"'; ?> >No</option>
                                  </select>
                                </td>
                                <td><a class = "btn default btn-xs bg-red" id="del_email" name="del_email" data-id="<?php echo $email->id; ?>" data-pfc="<?php echo $pfc_no; ?>"><i class="fa fa-trash i_link" title="Delete Email"> Delete</i></a></td>
                            </tr>
                          <?php
                          }
                          ?>
                          <tr>
                              <td><input type="text" class="form-control" id="txtEmailName" name="txtEmailName" placeholder="Email Name" value=""></td>
                              <td><input type="text" class="form-control" id="txtEmailAddress" name="txtEmailAddress" placeholder="Email Address" value=""></td>
                              <td>
                                <select class="form-control" id="ddlSendEmail" name="ddlSendEmail">
                                  <option value = "1" >Yes</option>
                                  <option value = "0" selected="selected" >No</option>
                                </select>
                              </td>
                              <td><a class = "btn default btn-xs bg-blue" id="add_email" name="add_email" data-pfc="<?php echo $pfc_no; ?>" ><i class="fa fa-plus i_link" title="Add Email">    Add</i></a></td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-12">
                      <h4 class="box-title">Mobile Numbers</h4>
                      <table id="dt_unity_pfc_mobile_nos" width="100%" class="table table-bordered table-hover">
                        <thead>
                          <tr>
                            <th>Mobile Name</th>
                            <th>Mobile Number</th>
                            <th>Send SMS</th>
                            <th>Whatsapp</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          foreach ($pfc_details->mobile_numbers as $mobile)
                          {
                          ?>
                            <tr>
                                <td>
                                  <select class="form-control mname" id="ddlMobileName<?php echo $mobile->id;?>" name="ddlMobileName<?php echo $mobile->id;?>">
                                    <option value = "Head" <?php if ($mobile->mobile_name == 'Head') echo 'selected="selected"';?>>Head</option>
                                    <option value = "Family Member" <?php if ($mobile->mobile_name == 'Family Member') echo 'selected="selected"';?> >Family Member</option>
                                  </select>
                                </td>
                                <td><input type="text" class="form-control" id="txtMobileNo<?php echo $mobile->id;?>" name="txtMobileNo<?php echo $mobile->id;?>" placeholder="Mobile Number" value="<?php echo $mobile->mobile_no; ?>"></td>
                                <td>
                                  <select class="form-control" id="ddlMobileSendSms<?php echo $mobile->id;?>" name="ddlMobileSendSms<?php echo $mobile->id;?>">
                                    <option value = "1" <?php if ($mobile->send_sms == 1) echo 'selected="selected"'; ?> >Yes</option>
                                    <option value = "0" <?php if ($mobile->send_sms == 0) echo 'selected="selected"'; ?> >No</option>
                                  </select>
                                </td>
                                <td>
                                  <select class="form-control" id="ddlMobileWhatsapp<?php echo $mobile->id;?>" name="ddlMobileWhatsapp<?php echo $mobile->id;?>">
                                    <option value = "1" <?php if ($mobile->whatsapp == 1) echo 'selected="selected"'; ?> >Yes</option>
                                    <option value = "0" <?php if ($mobile->whatsapp == 0) echo 'selected="selected"'; ?> >No</option>
                                  </select>
                                </td>
                                <td><a class = "btn default btn-xs bg-red" id="del_mobile" name="del_mobile" data-id="<?php echo $mobile->id; ?>" data-pfc="<?php echo $pfc_no; ?>"><i class="fa fa-trash i_link" title="Delete Mobile"> Delete</i></a></td>
                            </tr>
                          <?php
                          }
                          ?>
                          <tr>
                              <td>
                                <select class="form-control" id="ddlMobileName" name="ddlMobileName">
                                  <option value = "Head" selected="selected" >Head</option>
                                  <option value = "Family Member" >Family Member</option>
                                </select>
                              </td>
                              <td><input type="text" class="form-control" id="txtMobileNo" name="txtMobileNo" placeholder="Mobile Number" value=""></td>
                              <td>
                                <select class="form-control" id="ddlMobileSendSms" name="ddlMobileSendSms">
                                  <option value = "1" >Yes</option>
                                  <option value = "0" selected="selected" >No</option>
                                </select>
                              </td>
                              <td>
                                <select class="form-control" id="ddlMobileWhatsapp" name="ddlMobileWhatsapp">
                                  <option value = "1" >Yes</option>
                                  <option value = "0" selected="selected" >No</option>
                                </select>
                              </td>
                              <td><a class = "btn default btn-xs bg-blue" id="add_mobile" name="add_mobile" data-pfc="<?php echo $pfc_no; ?>" ><i class="fa fa-plus i_link" title="Add Mobile">    Add</i></a></td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-3">
                      <input type="checkbox" id="cbPFCChange" name="cbPFCChange" value="<?php echo $pfc_details->pfc_no; ?>">
                      <label for="cbPFCChange">No Change</label>
                      <span class="help-block err"></span>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <button type="submit" id="btn_submit_pfc_details" class="btn btn-primary">Save Changes</button>
                    </div>
                  </div>
                  </div>
                  <br/>
                  <div class="row">   
                    <div class="col-md-12">       
                      <h4 class="box-title">Member Details</h4>
                      <br/><br/>
                      <div style="position: relative; overflow: auto;width: 100%;">
                      <table id="dt_unity_family_members" width="100%" class="table table-bordered table-hover">
                        <thead width="100%">
                          <tr width="100%">
                            <th></th>
                            <th>First Name</th>
                            <th>Middle Name</th>
                            <th>Family Surname</th>
                            <th>Relation With Head</th>
                            <th>Gender</th>
                            <th>Marital Status</th>
                            <th>Birth Date</th>
                            <th>Mobile Number</th>
                            <th>Father in Law Name</th>
                            <th>Father in Law Vatani</th>
                            <th>Active</th>
                            <th>Action</th>
                          </tr>
                        </thead>
                        <tbody >
                          <?php
                          foreach ($family_members as $family_member)
                          {
                          ?>
                            <tr>
                              <td><img src ="<?php echo $family_member->file_name; ?>" width="50px;"/></td>
                              <td><?php echo $family_member->first_name; ?></td>
                              <td><?php echo $family_member->middle_name; ?></td>
                              <td><?php echo $family_member->family_surname; ?></td>
                              <td><?php echo $family_member->relation; ?></td>
                              <td><?php echo $family_member->gender_name; ?></td>
                              <td><?php echo $family_member->marital_status; ?></td>
                              <td><?php echo $family_member->birthdate; ?></td>
                              <td><?php echo $family_member->mobile_no; ?></td>
                              <td><?php echo $family_member->fil_name; ?></td>
                              <td><?php echo $family_member->fil_vatani; ?></td>
                              <td><?php echo $family_member->active; ?></td>
                              <td>
                                <a class = "btn default btn-xs bg-purple" id="edit_member" name="edit_member" data-id="<?php echo $family_member->member_id; ?>" data-pfc="<?php echo $enc_pfc_no; ?>" data-exists="<?php echo $family_member->request_exists; ?>"><i class="fa fa-edit i_link" title="Edit Member"> Edit</i></a>
                                <input type="hidden" id="idsValue" class="idsValue" value="<?php echo $family_member->id; ?>" name="ids" >
                              </td>
                            </tr>
                          <?php
                          }
                          ?>
                        </tbody>
                      </table>
                      </div>
                    </div>
                  </div>
                </div>
                </form>      
                <!-- /.box-body -->
                  <div class="box-footer">
                    <button type="button" id="btn_final_submit" class="btn btn-primary" onclick="final_submit();">Final Submit</button>
                  </div>
              </div>
              <!-- /.box -->
            </div>
            <!-- /.col -->
          </div>
        </section>
        <?php
        }
        ?>
      </div>
    </div>

    <div class="loading__wrapper hide" id="page_loader">
      <svg width="38" height="38" viewBox="0 0 38 38" xmlns="http://www.w3.org/2000/svg" stroke="#00b05c">
        <g fill="none" fill-rule="evenodd">
          <g transform="translate(1 1)" stroke-width="2">
            <circle  cx="18" cy="18" r="18" stroke="#fff"/>
            <path d="M36 18c0-9.94-8.06-18-18-18">
              <animateTransform
                attributeName="transform"
                type="rotate"
                from="0 18 18"
                to="360 18 18"
                dur="1s"
                repeatCount="indefinite"/>
            </path>
          </g>
        </g>
      </svg>
    </div>
    <script src="<?php echo FRONT_ASSETS_URL; ?>pages/families.js"></script>
  </body>
</html>
