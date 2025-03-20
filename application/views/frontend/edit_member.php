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
  </head>
  <body class="hold-transition skin-blue sidebar-mini">
    <div class="wrapper">
      <?php include_once 'js_constant.php'; ?>
      <div class="content-wrapper" style="margin-left: 0;">
        <!-- Content Header (Page header) -->
        <section class="content-header">
          <h1>
            <?php echo $module_title; ?>

          </h1>
          <ol class="breadcrumb hide" >
            <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Forms</a></li>
            <li class="active">General Elements</li>
          </ol>
        </section>

        <!-- Main content -->
        <section class="content">
          <div class="row">
            <div class="col-xs-12">
              <div class="box box-primary">
                <!-- /.box-header -->
                <form method="post" class="form-horizontal" id="frm_edit_member" name="frm_edit_member" enctype="multipart/form-data">
                <div class="box-body">
                  <h3 class="box-title">PFC : <?php echo $pfc_no; ?> </h3>
                  <input type="hidden" id="pfc_no" name="pfc_no" class="form-control" value="<?php echo $pfc_no; ?>" />
                  <input type="hidden" id="member_id" name="member_id" class="form-control" value="<?php echo $family_details->id; ?>" />
                  <div class="row">
                    <div class="col-md-3">
                      <label>First Name<span style="color:red;">*</span></label>
                      <input type="text" class="form-control" required id="txtFirstName" name="txtFirstName" placeholder="First Name" value="<?php echo $family_details->first_name; ?>">
                      <span class="help-block err"></span>
                    </div>
                    <div class="col-md-3">
                      <label>Middle Name<span style="color:red;">*</span></label>
                      <input type="text" class="form-control" required id="txtMiddleName" name="txtMiddleName" placeholder="Middle Name" value="<?php echo $family_details->middle_name; ?>">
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
                          if ($family_surname->name == $family_details->family_surname)
                            $selected = 'selected="selected"';

                          echo '<option value = "' . $family_surname->id . '" ' . $selected . '>' . $family_surname->name . '</option>';
                        }
                        ?>
                      </select>
                      <span class="help-block err"></span>
                    </div>
                    <div class="col-md-3">
                      <label>Relation With Head<span style="color:red;">*</span></label>
                      <select class="form-control" required id="ddlRelationWithHead" name="ddlRelationWithHead">
                        <option value="">Select Relation</option>
                        <?php
                        foreach ($relations as $relation)
                        {
                            $selected = '';
                            if ($relation->name == $family_details->relation)
                            {
                              $selected = 'selected = "selected"';
                            }

                            echo '<option value = "' . $relation->name . '" ' . $selected . '>' . $relation->name . '</option>';
                        }
                        ?>
                      </select>
                      <span class="help-block err"></span>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-3">
                      <label>Marital Status<span style="color:red;">*</span></label>
                      <select class="form-control" required id="ddlMaritalStatus" name="ddlMaritalStatus">
                        <option value="">Select Marital Status</option>
                        <?php
                        foreach ($marital_status as $status)
                        {
                            $selected = '';
                            if ($status == $family_details->marital_status)
                            {
                              $selected = 'selected = "selected"';
                            }

                            echo '<option value = "' . $status . '" ' . $selected . '>' . $status . '</option>';
                        }
                        ?>
                      </select>
                      <span class="help-block err"></span>
                    </div>
                    <div class="col-md-3">
                      <label>Blood Group<span style="color:red;">*</span></label>
                      <select class="form-control" required id="ddlBloodGroup" name="ddlBloodGroup">
                        <option value="">Select Blood Group</option>
                        <?php
                        foreach ($blood_groups as $blood_group)
                        {
                            $selected = '';
                            if ($blood_group == $family_details->blood_group)
                            {
                              $selected = 'selected = "selected"';
                            }

                            echo '<option value = "' . $blood_group . '" ' . $selected . '>' . $blood_group . '</option>';
                        }
                        ?>
                      </select>
                      <span class="help-block err"></span>
                    </div>
                    <div class="col-md-3">
                      <label>Degree<span style="color:red;">*</span></label>
                      <select class="form-control" required id="ddlDegree" name="ddlDegree">
                        <option value="">Select Degree</option>
                        <?php
                        foreach ($degrees as $degree)
                        {
                            $selected = '';
                            if ($degree == $family_details->degree)
                            {
                              $selected = 'selected = "selected"';
                            }

                            echo '<option value = "' . $degree . '" ' . $selected . '>' . $degree . '</option>';
                        }
                        ?>
                      </select>
                      <span class="help-block err"></span>
                    </div>
                    <div class="col-md-3">
                      <label>Study Detail</label>
                      <input type="text" class="form-control" id="txtStudyDetail" name="txtStudyDetail" placeholder="Study Detail" value="<?php echo $family_details->study_detail; ?>">
                      <span class="help-block err"></span>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-2">
                      <label>Date of Birth<span style="color:red;">*</span></label>
                      <input type="text" class="form-control datepicker" required id="txtDateOfBirth" name="txtDateOfBirth" placeholder="Date of Birth" value="<?php echo $family_details->birthdate; ?>">
                      <span class="help-block err"></span>
                    </div>
                    <div class="col-md-1" style="margin-top: 25px; padding-left: 2px; padding-right: 2px;">
                      <input type="checkbox" id="cbNoMobile" name="cbNoMobile" onclick="show_mobile_number('txtMobileNumber', 'ddlMobileSendSms', 'ddlMobileWhatsapp');" <?php if ($family_details->mobile_no == '') echo "checked"; ?>> <label for="cbNoMobile">No Mobile</label>
                    </div>
                    <div class="col-md-3">
                      <label>Mobile Number<span style="color:red;">*</span></label>
                      <input type="text" class="form-control" id="txtMobileNumber" name="txtMobileNumber" placeholder="Mobile Number" value="<?php echo $family_details->mobile_no; ?>" <?php if ($family_details->mobile_no == '') echo "disabled"; ?>>
                      <span class="help-block err"></span>
                    </div>
                    <div class="col-md-3">
                      <label>Send SMS?<span style="color:red;">*</span></label>
                      <select class="form-control" id="ddlMobileSendSms" name="ddlMobileSendSms" <?php if ($family_details->mobile_no == '') echo "disabled"; ?>>
                        <option value = "1" <?php if ($family_details->send_sms == 1) echo 'selected="selected"';?> >Yes</option>
                        <option value = "0" <?php if ($family_details->send_sms == 0) echo 'selected="selected"';?> >No</option>
                      </select>
                      <span class="help-block err"></span>
                    </div>
                    <div class="col-md-3">
                      <label>Mobile Number Has Whatsapp?<span style="color:red;">*</span></label>
                      <select class="form-control" id="ddlMobileWhatsapp" name="ddlMobileWhatsapp" <?php if ($family_details->mobile_no == '') echo "disabled"; ?>>
                        <option value = "1" <?php if ($family_details->whatsapp == 1) echo 'selected="selected"';?> >Yes</option>
                        <option value = "0" <?php if ($family_details->whatsapp == 0) echo 'selected="selected"';?> >No</option>
                      </select>
                      <span class="help-block err"></span>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-3">
                      <label>Gender<span style="color:red;">*</span></label>
                      <select class="form-control" required id="ddlGender" name="ddlGender">
                        <option value="">Select Gender</option>
                        <?php
                        foreach ($genders as $gender)
                        {
                            $selected = '';
                            if ($gender[0] == $family_details->gender)
                            {
                              $selected = 'selected = "selected"';
                            }

                            echo '<option value = "' . $gender[0] . '" ' . $selected . '>' . $gender[1] . '</option>';
                        }
                        ?>
                      </select>
                      <span class="help-block err"></span>
                    </div>
                    <div class="col-md-3">
                      <label>Present Activity</label>
                      <input type="text" class="form-control" id="txtPresentActivity" name="txtPresentActivity" placeholder="Present Activity" value="<?php echo $family_details->present_activity; ?>">
                      <span class="help-block err"></span>
                    </div>
                    <div class="col-md-3">
                      <label>Father In Law Name</label>
                      <input type="text" class="form-control" id="txtFILName" name="txtFILName" placeholder="Father In Law Name" value="<?php echo $family_details->fil_name; ?>" <?php if($family_details->gender == 'F' && $family_details->marital_status == 'Married') echo 'readonly'; ?>>
                      <span class="help-block err"></span>
                    </div>
                    <div class="col-md-3">
                      <label>Father In Law Vatani</label>
                      <input type="text" class="form-control" id="txtFILVatani" name="txtFILVatani" placeholder="Father In Law Vatani" value="<?php echo $family_details->fil_vatani; ?>" <?php if($family_details->gender == 'F' && $family_details->marital_status == 'Married') echo 'readonly'; ?>>
                      <span class="help-block err"></span>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-3">
                      <label>Active<span style="color:red;">*</span></label>
                      <select class="form-control" required id="ddlActive" name="ddlActive">
                        <option value = "1" <?php if ($family_details->is_exists == 1) echo 'selected="selected"';?> >Yes</option>
                        <option value = "0" <?php if ($family_details->is_exists == 0) echo 'selected="selected"';?> >No</option>
                      </select>
                      <span class="help-block err"></span>
                    </div>
                    <div class="col-md-3">
                      <label>Upload Photo<span style="color:red;">*</span></label>
                      <input type="file" class="form-control mb-3" id="uploadFile" name="uploadFile">
                      <span class="help-block err"></span>
                    </div>
                    <div class="col-md-3">
                      <img class="card-img-top rounded-0" src="<?php echo $family_details->file_name; ?>" alt="<?php echo $family_details->name; ?>" width="20%">
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-3">
                      <input type="checkbox" id="cbMemberChange" name="cbMemberChange" value="<?php echo $family_details->id; ?>">
                      <label for="cbMemberChange">No Change</label>
                      <span class="help-block err"></span>
                    </div>
                  </div>
                </div>
                <div class="box-footer">
                  <button type="submit" id="btn_submit_family_details" class="btn btn-primary">Save Changes</button>
                </div>
              </form>
                <!-- /.box-body -->
              </div>
              <!-- /.box -->
            </div>
            <!-- /.col -->
          </div>
        </section>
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
