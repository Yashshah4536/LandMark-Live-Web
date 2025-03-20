<div id="add_new" class="modal fade"  aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <form method="post" class="form-horizontal" id="frm_education" name="frm_education" enctype="multipart/form-data" >
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span></button>
          <h4 class="modal-title" id="add_new_title">Change Status for Education Request.</h4>
        </div>
        <div class="modal-body">
          <div class="row form-group">
            <div class="col-xs-12" id="div_ddlStatus">
              <label for="ddlStatus">Status</label>
              <select name="ddlStatus" id="ddlStatus" class="form-control" >
                <option value="0">Pending</option>
                <option value="1">Approved</option>
                <option value="2">Disapproved</option>
              </select>
              <span class="help-block err" id="err_ddlStatus"></span>
            </div>
          </div>
          <div class="row form-group">
            <div class="col-xs-12" id="div_txtRemarks">
              <label for="txtRemarks">Remarks</label>
              <input type="text" class="form-control" id="txtRemarks" name="txtRemarks" placeholder="Remarks" >
              <span class="help-block err" id="err_txtRemarks"></span>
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
