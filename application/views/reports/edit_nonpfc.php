<div class="row" >
  <div class="col-md-12 col-sm-12 col-xs-12">
    <form method="post" class="form-horizontal" id="frm_nonpfc_head" name="frm_nonpfc_head" enctype="multipart/form-data" >
      <div class="box box-primary">
        <div class="box-body">
          <div class="row">
            <!-- Staff Information -->
            <div class="col-md-12  col-sm-12 col-xs-12">
              <div class="box-header with-border">
                <h3 class="box-title">Edit Non PFC Head Details</h3>
              </div>
              <div class="box-body">
                <div class="row">

                  <div class="col-xs-6" id="div_txtName">
                    <label for="txtName">Name</label>
                    <input type="text" class="form-control" id="txtName1" name="txtName"   placeholder="Name" value="<?php echo $data->name; ?>" />
                    <span class="help-block err" id="err_txtName"></span>
                  </div>
                  <div class="col-xs-6" id="div_ddlRelation">
                    <label for="ddlRelation">Relation</label>
                    <input type="text" class="form-control" id="ddlRelation1" name="ddlRelation" disabled="true"   placeholder="Relation" value="<?php echo $data->relation; ?>" />
                    <span class="help-block err" id="err_ddlRelation"></span>
                  </div>
                </div>
                <div class="row">
                  <div class="col-xs-6" id="div_txtMobile">
                    <label for="txtMobile">Mobile No</label>
                    <input type="text" class="form-control" id="txtMobile1" name="txtMobile"   placeholder="Mobile No" value="<?php echo $data->mobile_no; ?>" />
                    <span class="help-block err" id="err_txtMobile"></span>
                  </div>
                  <div class="col-xs-6" id="div_txtEmail">
                    <label for="txtEmail">Email</label>
                    <input type="text" class="form-control" id="txtEmail1" name="txtEmail"   placeholder="Email" value="<?php echo $data->email; ?>" />
                    <span class="help-block err" id="err_txtEmail"></span>
                  </div>
                </div>
                <div class="row">
                  <div class="col-xs-12" id="div_txtAddress">
                    <label for="txtAddress">Address</label>
                    <textarea name="txtAddress" class="form-control" id="txtAddress"  placeholder="Address" ><?php echo $data->address; ?></textarea>
                    <span class="help-block err" id="err_txtAddress"></span>
                  </div>
                </div>
              </div> 
            </div>
          </div>
        </div>
        <input type="hidden" id="txt_id" name="txt_id" value="<?php echo $data->id; ?>" />
        <div class="box-footer">
          <button type="submit" class="btn btn-primary">Send</button>
          &nbsp;&nbsp;
          <button type="button" id="btn_back" class="btn btn-primary" onclick="back_click()">Back</button>
        </div>
      </div>      
    </form>
  </div>
  <!-- /.box -->
</div>
<!-- /.col -->
</div>