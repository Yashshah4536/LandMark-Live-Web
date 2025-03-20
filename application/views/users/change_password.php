<div id="change_password" class="modal fade" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <form method="post" class="form-horizontal" id="frm_change_password" name="frm_change_password" enctype="multipart/form-data" >
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span></button>
          <h4 class="modal-title" id="add_new_title">Change Password</h4>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-md-12" id="div_ddlCity">
              <label for="txtOldPassword">Old Password</label>
              <input type="password" class="form-control" id="txtOldPassword" placeholder="Old Password">
              <span class="help-block err" id="err_ddlCity"></span>
            </div>
          </div>
          <div class="row">
            <div class="col-md-12" id="div_ddlCity">
              <label for="txtNewPassword">New Password</label>
              <input type="password" class="form-control" id="txtNewPassword"required placeholder="New Password">
              <span class="help-block err" id="err_ddlCity"></span>
            </div>
          </div>
          <div class="row">
            <div class="col-md-12" id="div_txtConfirmPassword">
              <label for="txtConfirmPassword">Confirm Password</label>
              <input type="password" class="form-control" id="txtConfirmPassword" data-rule-equalTo="txtNewPassword" onblur="check_pwd();" required placeholder="Confirm Password">
              <span class="help-block err" id="err_txtConfirmPassword"></span>
            </div>
          </div>
          <input type="hidden" id="txt_id" name="txt_id" value="<?php echo $data->id; ?>" />
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Save changes</button>
        </div>
      </div>    
    </div>         
  </form>
</div>
