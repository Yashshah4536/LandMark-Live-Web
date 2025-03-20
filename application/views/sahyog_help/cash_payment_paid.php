<div id="cash_payment_paid" class="modal fade" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <form method="post" class="form-horizontal" id="frm_cash_payment_paid" name="frm_cash_payment_paid" enctype="multipart/form-data" >
    <div class="modal-dialog modal-md">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span></button>
          <h4 class="modal-title" id="add_new_title">Cash Payment Paid</h4>
        </div>
        <input type="hidden" id="txt_help_id" name="txt_help_id" value="" />
          <div class="modal-body">
            <div class="row">
              <div class="col-md-12" id="div_txtCPaidDate">
                <label for="txtCPaidDate">Paid Date<span style="color:red;">*</span></label>
                <input type="text" class="form-control datepicker" id="txtCPaidDate" name="txtCPaidDate" placeholder="Paid Date" required>
                <span class="help-block err" id="err_txtCPaidDate"></span>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
            <button type="submit" id="btnGenerate" class="btn btn-primary">Save</button>
          </div>
        </div>
      </div>    
  </form>
</div>
