<div id="add_new" class="modal fade"  aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <form method="post" class="form-horizontal" id="frm_sahyog_loan" name="frm_sahyog_loan" enctype="multipart/form-data" >
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span></button>
          <h4 class="modal-title" id="add_new_title">Change Status for Loan.</h4>
        </div>
        <div class="modal-body">
          <div class="row form-group">
            <div class="col-xs-12" id="div_ddlStatus">
              <label for="ddlStatus">Status</label>
              <select name="ddlStatus" id="ddlStatus" class="form-control" >
                <option value="0">Pending</option>
                <option value="1">Approved</option>
                <option value="2">Disapproved</option>
                <option value="3">Re Apply</option>
                <option value="4">Close</option>
              </select>
              <span class="help-block err" id="err_ddlStatus"></span>
            </div>
          </div>

          <div class="row form-group">
            <div class="col-xs-12" id="div_txtAmount">
              <label for="txtAmount">Amount</label>
              <input type="text" class="form-control" id="txtAmount" name="txtAmount" onblur="input_require($('#txtAmount'), 'Amount cannot be empty');" placeholder="Amount">
              <span class="help-block err" id="err_txtAmount"></span>
            </div>
          </div>
          <div class="row form-group">
            <div class="col-xs-12" id="div_txtRemarks">
              <label for="txtRemarks">Remarks</label>
              <textarea class="form-control" id="txtRemarks" name="txtRemarks" onblur="input_require($('#txtRemarks'), 'Remarks cannot be empty');" placeholder="Remarks"></textarea>
              <span class="help-block err" id="err_txtRemarks"></span>
            </div>
          </div>
          <input type="hidden" id="txt_id" name="txt_id" value="<?php echo $data->id; ?>" />
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Update Remarks</button>
        </div>
      </div>    
    </div>         
  </form>
</div>
