<div id="add_new" class="modal fade"  aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <form method="post" class="form-horizontal" id="frm_nonpfc_user" name="frm_nonpfc_user" enctype="multipart/form-data" >
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span></button>
          <h4 class="modal-title" id="add_new_title">Edit Non PFC User details</h4>
        </div>
        <div class="modal-body">
  
          <div class="row form-group">
            <div class="col-xs-6" id="div_txtName">
              <label for="txtName">Name</label>
              <input type="text" class="form-control" id="txtName" name="txtName"   placeholder="Name" />
              <span class="help-block err" id="err_txtName"></span>
            </div>
            <div class="col-xs-6" id="div_ddlRelation">
              <label for="ddlRelation">Relation</label>
              <input type="text" class="form-control" id="ddlRelation" name="ddlRelation"   placeholder="Relation" />
              <span class="help-block err" id="err_ddlRelation"></span>
            </div>
          </div>
          <div class="row form-group">
            <div class="col-xs-6" id="div_txtMobile">
              <label for="txtMobile">Mobile No</label>
              <input type="text" class="form-control" id="txtMobile" name="txtMobile"   placeholder="Mobile No" />
              <span class="help-block err" id="err_txtMobile"></span>
            </div>
            <div class="col-xs-6" id="div_txtEmail">
              <label for="txtEmail">Email</label>
              <input type="text" class="form-control" id="txtEmail" name="txtEmail"   placeholder="Email" />
              <span class="help-block err" id="err_txtEmail"></span>
            </div>
          </div>
          <input type="hidden" id="txt_id" name="txt_id" value="<?php echo $data->id; ?>" />
          <input type="hidden" id="parent_id" name="parent_id" value="<?php echo $data->id; ?>" />
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Update Remarks</button>
        </div>
      </div>    
    </div>         
  </form>
</div>
