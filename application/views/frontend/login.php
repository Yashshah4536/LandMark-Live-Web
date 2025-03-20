<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?php echo CLIENT_NAME; ?> | Log in</title>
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

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
    <script>
        var SITE_URL = "<?php echo SITE_URL; ?>";
    </script>
  </head>
  <body class="hold-transition login-page">
    <div class="login-box">
      <div class="login-logo">
        <b>Landmark </b>LIVE
      </div>
      <!-- /.login-logo -->
      <div class="login-box-body">
        <p class="login-box-msg">Sign in to start your session</p>
        <form method="post" id="frm_front_login">
          <div class="alert alert-danger hide" id="danger_msg_div">
            <button class="close" data-close="alert"></button>
            <span id="danger_msg"></span>
          </div>
          <div class="alert alert-success hide" id="success_msg_div">
            <button class="close" data-close="alert"></button>
            <span id="success_msg"></span>
          </div>
          <div class="form-group has-feedback">
            <label>Enter PFC No</label>
            <input type="text" class="form-control" id="txtPfc" placeholder="Enter PFC No">
          </div>
          <div class="row" id="div_send_otp">
            <div class="col-xs-4">
              <a type="button" id="send_otp" class="btn btn-primary btn-block btn-flat" onclick="send_otp();">Send OTP</a>  
            </div>
          </div>
          <div class="form-group has-feedback" id="div_otp" style="display: none;">
            <label>Enter OTP</label>
            <input type="text" class="form-control" id="txtOtp" placeholder="Enter OTP">
            <span class="help-block err" id="err_txtPfc"></span>
          </div>
          <div class="row" id="div_login" style="display: none;">
            <div class="col-xs-4">
              <input type="submit" id="btnLogin" name="btnLogin" class="btn btn-primary btn-block btn-flat" value="Sign In"/>
            </div>
          </div>
        </form>

      </div>
      <!-- /.login-box-body -->
    </div>
    <!-- /.login-box -->

    <!-- jQuery 2.2.3 -->
    <script src="<?php echo ADMIN_ASSETS_URL; ?>plugins/jQuery/jquery-2.2.3.min.js"></script>
    <!-- Bootstrap 3.3.6 -->
    <script src="<?php echo ADMIN_ASSETS_URL; ?>bootstrap/js/bootstrap.min.js"></script>
    <!-- iCheck -->
    <script src="<?php echo ADMIN_ASSETS_URL; ?>plugins/iCheck/icheck.min.js"></script>
    <script>
        $(function () {
          $('input').iCheck({
            checkboxClass: 'icheckbox_square-blue',
            radioClass: 'iradio_square-blue',
            increaseArea: '20%' // optional
          });
        });
    </script>
    <script src="<?php echo ADMIN_ASSETS_URL; ?>pages/login.js"></script>
  </body>
</html>
