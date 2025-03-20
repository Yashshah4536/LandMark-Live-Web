<div class="row" >
  <div class="col-md-12 col-sm-12 col-xs-12">
    <form method="post" class="form-horizontal" id="frm_sms_sender" name="frm_sms_sender" enctype="multipart/form-data" >
      <div class="box box-primary">
        <div class="box-body">
          <div class="row">
            <!-- Staff Information -->
            <div class="col-md-12  col-sm-12 col-xs-12">
              <div class="box-body">
                <div class="row">                  
                  <div class="col-md-4" id="div_txtSenderId">
                    <label for="txtSenderId">Sender Id<span style="color:red;">*</span></label>
                    <input type="text" class="form-control" required id="txtSenderId" name="txtSenderId" placeholder="Sender Id" style="text-transform:uppercase" value="<?php echo $data->sender_id; ?>">
                    <span class="help-block err" id="err_txtSenderId"></span>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-8" id="div_txtSMS_API">
                    <label for="txtSMS_API">SMS API<span style="color:red;">*</span></label>
                    <input type="text" class="form-control" required id="txtSMS_API" name="txtSMS_API" placeholder="" value="<?php echo $data->sms_api; ?>">
                    <span class="help-block err" id="err_txtSMS_API"></span>
                  </div>
                  <div class="col-md-4" id="div_txtAuthKey">
                    <label for="txtAuthKey">Auth Key<span style="color:red;">*</span></label>
                    <input type="text" class="form-control" required id="txtAuthKey" name="txtAuthKey" placeholder="" value="<?php echo $data->auth_key; ?>">
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-4" id="div_txtRoute">
                    <label for="txtRoute">Route<span style="color:red;">*</span></label>
                    <input type="text" class="form-control" required id="txtRoute" name="txtRoute" placeholder="" value="<?php echo $data->route; ?>">
                  </div>
                  <div class="col-md-4" id="div_txtCountry">
                    <label for="txtCountry">Country<span style="color:red;">*</span></label>
                    <input type="text" class="form-control" required id="txtCountry" name="txtCountry" placeholder="" value="<?php echo $data->country; ?>">
                  </div>
                  <div class="col-md-4" id="div_txtPEID">
                    <label for="txtPEID">PE ID<span style="color:red;">*</span></label>
                    <input type="text" class="form-control" required id="txtPEID" name="txtPEID" placeholder="" value="<?php echo $data->pe_id; ?>">
                  </div>
                </div>
              </div> 
            </div>
          </div>
        </div>
        <input type="hidden" id="txt_id" name="txt_id" value="<?php echo $data->id; ?>" />
        <div class="box-footer">
          <button type="submit" class="btn btn-primary">Save</button>
          <button type="button" id="btn_back" class="btn btn-primary" onclick="go_back()">Back</button>
        </div>
      </div>      
    </form>
  </div>
  <!-- /.box -->
</div>
<!-- /.col -->
</div>
<script>
    function go_back()
    {
      history.go(-1);
    }
</script>
