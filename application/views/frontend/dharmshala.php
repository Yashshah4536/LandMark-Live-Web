<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo CLIENT_NAME; ?> | Events</title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <!-- Bootstrap 3.3.6 -->
    <link rel="stylesheet" href="<?php echo ADMIN_ASSETS_URL; ?>bootstrap/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.5.0/css/font-awesome.min.css">
    <!-- Ionicons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/ionicons/2.0.1/css/ionicons.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="<?php echo ADMIN_ASSETS_URL; ?>css/AdminLTE.min.css">
    <!-- iCheck -->
    <link rel="stylesheet" href="<?php echo ADMIN_ASSETS_URL; ?>plugins/iCheck/square/blue.css">

    <link rel="stylesheet" href="<?php echo ADMIN_ASSETS_URL; ?>plugins/select2/select2.min.css">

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

          $('input').iCheck({
            checkboxClass: 'icheckbox_square-blue',
            radioClass: 'iradio_square-blue',
            increaseArea: '20%' // optional
          });
        });
    </script>

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
    <script>
        var SITE_URL = "<?php echo SITE_URL; ?>";
    </script>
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
  </head>
  <body class="hold-transition login-page">
    <section class="content">
      <div class="row" >
        <div class="col-md-12">
          <form method="post" class="form-horizontal" id="frm_event_dharmshala" name="frm_event_dharmshala" enctype="multipart/form-data" >
            <div class="box box-primary">
              <div class="box-header">
                <h1 style="color: blue;"><b><?php echo $details->title; ?></b></h1>
                <input type="hidden" id="event_id" name="event_id" value="<?php echo $details->id; ?>">
              </div>
              <div class="box-body" style="font-size: 15px;">
                <div class="row">
                  <div class="col-md-12">
                    <label>Description : </label>
                    <span style="color: blue;"><?php echo $details->description; ?></span>
                  </div>
                  <div class="col-md-12">
                    <label>Address : </label>
                    <span style="color: blue;"><?php echo $details->address; ?></span>
                  </div>
                  <div class="col-md-12">
                    <label>City : </label>
                    <span style="color: blue;"><?php echo $details->city; ?></span>
                  </div>
                  <div class="col-md-12">
                    <label>Start Date : </label>
                    <span style="color: blue;"><?php echo $details->sdate; ?></span>
                  </div>
                  <div class="col-md-12">
                    <label>End Date : </label>
                    <span style="color: blue;"><?php echo $details->edate; ?></span>
                  </div>
                  <div class="col-md-12">
                    <label>Groups : </label>
                    <span style="color: blue;"><?php echo $details->groups_names; ?></span>
                  </div>
                  <div class="col-md-12">
                    <label>Volunteers : </label>
                    <span style="color: blue;"><?php echo $details->volunteers_names; ?></span>
                  </div>
                  <div class="col-md-12">
                    <label>Organizer : </label>
                    <span style="color: blue;"><?php echo $details->organizer; ?></span>
                  </div>
                </div>
                <?php
                if ($details->image_file != '')
                {
                ?>
                <div class="row">
                  <div class="col-md-12">
                    <a href="<?php echo $details->image_file_path ?>" target="_blank">
                      <img src="<?php echo $details->image_file_path ?>" width="30%">
                    </a>
                  </div>
                </div>      
                <?php
                }
                ?>
                <br/>
                <div class="alert alert-danger hide" id="danger_msg_div">
                  <button class="close" data-close="alert"></button>
                  <span id="danger_msg"></span>
                </div>
                <div class="alert alert-success hide" id="success_msg_div">
                  <button class="close" data-close="alert"></button>
                  <span id="success_msg"></span>
                </div>
                <div class="row">
                  <div class="col-md-3">
                    <label>Enter PFC No.<span style="color:red;">*</span></label>
                    <input type="text" class="form-control" id="txtPFCNo" name="txtPFCNo" placeholder="Enter PFC No">
                  </div>
                  <div id="div_details" style="display: none;">
                  <div class="col-md-3">
                    <label>Mobile No</label>
                    <input type="text" class="form-control" id="txtMobileNo" name="txtMobileNo" disabled="true">
                  </div>
                  <div class="col-md-3">
                    <label>Email</label>
                    <input type="text" class="form-control" id="txtEmail" name="txtEmail" disabled="true">
                  </div>
                  </div>
                </div>
                <br/>
                <div class="row" id="div_send_otp">
                  <div class="col-md-1">
                    <a type="button" id="send_otp" name="send_otp" class="btn btn-primary btn-block btn-flat" onclick="send_otp();">Get OTP</a>  
                  </div>
                </div>
                <div class="row" id="div_verify_otp" style="display: none;">
                  <div class="col-md-3">
                    <label>Enter OTP</label>
                    <input type="text" class="form-control" id="txtOTP" placeholder="Enter OTP">
                  </div>
                  <div class="col-md-1">
                    <a type="button" id="verify_otp" name="verify_otp" class="btn btn-primary btn-block btn-flat" onclick="verify_otp(1);" style="margin-top: 25px;">Verify OTP</a>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-12" id="pfc_members">
                    
                  </div>
                </div>
                <br/>
                <div class="row" id="div_dharmshala" style="display: none;">
                  <div class="col-md-3" id="div_rooms">
                    <label>Dharmshala Rooms Capacity</label>
                    <select class="form-control" id="ddlRoomCapacity" name="ddlRoomCapacity">
                      <option value="">Select Room Capacity</option>
                      <?php
                      foreach ($rooms_capacity as $room_capacity) 
                      {
                        echo '<option value="' . $room_capacity->capacity . '">' . $room_capacity->capacity . '</option>';
                      }
                      ?>
                    </select>
                  </div>
                  <div class="col-md-3" id="div_other_pfcs">
                    <label>Select Other PFC Nos.</label><br/>
                    <select class="form-control select2" id="ddlOtherPFC" name="ddlOtherPFC[]" multiple onchange="get_other_pfc_members();" style="width: 100%">
                      <option></option>
                    </select>
                  </div>
                </div>
                <br/>
                <div class="row">
                  <div class="col-md-12" id="other_pfc_members">
                    
                  </div>
                </div>
              </div>
              <div class="box-footer" id="div_submit" style="display: none;">
                <input type="submit" id="btnSubmit" name="btnSubmit" class="btn btn-primary" onclick="submit_application();" value="Submit"/>
              </div>
            </div>
          </form>
        </div>
      </div>
    </section>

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
    <script src="<?php echo FRONT_ASSETS_URL; ?>pages/event.js?version=<?php echo time(); ?>"></script>
  </body>
</html>
