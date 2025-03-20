<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo CLIENT_NAME; ?> | Event Visitors</title>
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

    <script src="<?php echo ADMIN_ASSETS_URL; ?>plugins/select2/select2.full.min.js"></script>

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
          <form method="post" class="form-horizontal" id="frm_visitor" name="frm_visitor" enctype="multipart/form-data" >
            <div class="box box-primary">
              <div class="box-header">
                <?php
                $events = get_current_events();
                if (count($events) == 0)
                {
                  echo '<h1 style="color: blue;">No Exhibion/Event currently available for registration.</h1>';
                }
                else
                {
                  echo '<h1 style="color: blue;">Event Visitors</h1>';
                }                
                ?>
              </div>
              <?php
              if (count($events) > 0)
              {
              ?>
              <div class="box-body" style="font-size: 15px;">
                <div class="row">
                  <div class="col-md-4">
                    <label>Event<span style="color:red;">*</span></label>
                    <select class="form-control" id="ddlEvent" name="ddlEvent">
                      <!-- <option value="-1" selected="selected">All</option> -->
                      <?php
                      foreach ($events as $event)
                      {
                        echo '<option value="' . $event->id . '">' . $event->title . '</option>';
                      }
                      ?>
                    </select>
                  </div>
                </div>
                <br/>
                <div class="row">
                  <div class="col-md-6">
                    <label style="font-size: 20px;">Are you a visitor?</label>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                    <input type="checkbox" id="cbPFCNo" name="cbPFCNo" value="1" style="width: 20px; height: 20px;" onclick="show_visitor_form();">
                  </div>
                </div>
                <br/>
                <div id="pfc_member">
                  <div class="row">
                    <div class="col-md-3">
                      <label>Enter PFC No.<span style="color:red;">*</span></label>
                      <input type="text" class="form-control" id="txtPFCNo" name="txtPFCNo" placeholder="Enter PFC No">
                    </div>
                    <div class="col-md-1">
                      <a type="button" class="btn btn-primary btn-block btn-flat" style="margin-top: 25px;" onclick="get_pfc_members();">Members</a>
                    </div>
                  </div>
                  <br/>
                  <div class="row">
                    <div class="col-md-3" id="members" style="display: none;">
                      <label>PFC Members<span style="color:red;">*</span></label>
                      <select class="form-control" id="ddlPFCMembers" name="ddlPFCMembers" required disabled onchange="get_pfc_member_details();">
                      </select>
                    </div>
                  </div>
                </div>
                <div id="member_details" style="display: none;">
                  <div class="row">
                    <div class="col-md-3" id="div_name" style="margin-top: 10px;display: none;">
                      <label>Name<span style="color:red;">*</span></label>
                      <input class="form-control" type="text" id="txtName" name="txtName" required>
                    </div>
                    <div class="col-md-3" style="margin-top: 10px;">
                      <label>Gender<span style="color:red;">*</span></label>
                      <select class="form-control" id="ddlGender" name="ddlGender" required>
                        <option value="">Select</option>
                        <option value="M">Male</option>
                        <option value="F">Female</option>
                      </select>
                    </div>
                    <div class="col-md-3" style="margin-top: 10px;">
                      <label>Age<span style="color:red;">*</span></label>
                      <input class="form-control" type="text" id="txtAge" name="txtAge" required>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-3" style="margin-top: 10px;">
                      <label>Mobile No.<span style="color:red;">*</span></label>
                      <input class="form-control" type="text" id="txtMobile" name="txtMobile" required>
                    </div>
                    <div class="col-md-1" id="div_send_otp">
                      <a type="button" class="btn btn-primary btn-block btn-flat" style="margin-top: 35px;" onclick="send_otp();">Send OTP</a>  
                    </div>
                  </div>
                  <br/>
                  <div class="alert alert-danger hide" id="danger_msg_div">
                    <button class="close" data-close="alert"></button>
                    <span id="danger_msg"></span>
                  </div>
                  <div class="alert alert-success hide" id="success_msg_div">
                    <button class="close" data-close="alert"></button>
                    <span id="success_msg"></span>
                  </div>
                  <div class="row" id="div_verify_otp" style="display: none;">
                    <div class="col-md-3">
                      <label>Enter OTP</label>
                      <input type="text" class="form-control" id="txtOTP" placeholder="Enter OTP">
                    </div>
                  </div>
                </div>
              </div>
              <?php
              }
              ?>
              <div class="box-footer" id="div_submit" style="display: none;">
                <input type="submit" id="verify_otp" name="verify_otp" class="btn btn-primary" onclick="submit_application();" value="Verify OTP & Submit" />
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
    <script src="<?php echo FRONT_ASSETS_URL; ?>pages/visitor.js"></script>
  </body>
</html>
