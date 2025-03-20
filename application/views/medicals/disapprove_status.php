<div id="add_new_disapprove" class="modal fade"  aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <form method="post" class="form-horizontal" id="frm_medical_disapprove" name="frm_medical_disapprove" enctype="multipart/form-data" >
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span></button>
          <h4 class="modal-title" id="add_new_title">Disapprove Medical Requests</h4>
        </div>
        <div class="modal-body">
          <div class="row form-group">
            <div class="col-xs-12" id="div_txtRemarks">
              <label for="textRemarks">Remarks</label>
              <textarea class="form-control" id="textRemarks" name="textRemarks" onblur="input_require($('#textRemarks'), 'Remarks cannot be empty');" placeholder="Remarks"></textarea>
              <span class="help-block err" id="err_txtRemarks"></span>
            </div>
          </div>
          <input type="hidden" id="status" name="status" value="3" />
          <input type="hidden" id="expense_type" name="expense_type" value="" />
          <input type="hidden" id="txt_id" name="txt_id" value="<?php echo $data->id; ?>" />
          <input type="hidden" id="txtPfc" name="txtPfc" value="" />
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Update</button>
        </div>
      </div>    
    </div>         
  </form>
</div>
