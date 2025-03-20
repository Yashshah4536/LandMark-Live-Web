<div class="modal fade" id="loginModal" tabindex="-1" role="dialog" aria-hidden="true">
  <form method="post" class="form-horizontal" id="frm_front_login" name="frm_front_login" enctype="multipart/form-data" >
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title" id="add_new_title">Login</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span></button>
        </div>
        <div class="modal-body login-box-body">
          <div class="alert alert-danger hide" id="danger_msg_div">
            <button class="close" data-close="alert"></button>
            <span id="danger_msg"></span>
          </div>
          <div class="alert alert-success hide" id="success_msg_div">
            <button class="close" data-close="alert"></button>
            <span id="success_msg"></span>
          </div>
          <div class="row form-group">  
            <div class="col-md-12" id="div_txtPfc">
              <label>Enter PFC No</label>
              <input type="text" class="form-control" id="txtPfc" placeholder="Enter PFC No" value="<?php echo $data->email; ?>" onblur="validate_email($('#txtEmail'), 'Please enter valid email');">
              <span class="help-block err" id="err_txtPfc"></span>
              <a id="send_otp" href="" onclick="send_otp();" class="pull-right"> Send OTP</a>  
            </div>
          </div>
          <div class="row form-group">  
            <div class="col-md-12" id="div_txtPfc">
              <label>Enter OTP</label>
              <input type="text" class="form-control" id="txtOtp" placeholder="Enter OTP" value="<?php echo $data->email; ?>" onblur="validate_email($('#txtEmail'), 'Please enter valid email');">
              <span class="help-block err" id="err_txtPfc"></span>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
          <button type="submit" id="btnFrontLogin" name="btnFrontLogin" class="btn btn-primary">Login</button>
        </div>
      </div>    
    </div>         
  </form>
</div>