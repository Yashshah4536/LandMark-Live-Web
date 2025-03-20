<div id="add_reject_reason" class="modal fade" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <form method="post" class="form-horizontal" id="frm_rejectreason" name="frm_rejectreason" enctype="multipart/form-data" >
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span></button>
          <h4 class="modal-title" id="add_new_title">Reject Reason</h4>
        </div>
        <div class="modal-body">
          <input type="hidden" id="txt_id" name="txt_id" />
          <input type="hidden" id="txt_type" name="txt_type" />
          <div class="row">
            <div class="col-md-12" id="div_ddlStatus">
              <label>Reason</label><br/>
              <select class="form-control" id="ddlReason" name="ddlReason" required>
                <option value="">Select Reason</option>
                <option value="Wrong Address">Wrong Address</option>
                <option value="Wrong Other Details">Wrong Other Details</option>
              </select>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Submit</button>
        </div>
      </div>    
    </div>         
  </form>
</div>
