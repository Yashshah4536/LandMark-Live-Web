<div id="payment_paid" class="modal fade" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <form method="post" class="form-horizontal" id="frm_payment_paid" name="frm_payment_paid" enctype="multipart/form-data" >
    <div class="modal-dialog modal-md">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span></button>
          <h4 class="modal-title" id="add_new_title">Payment Paid</h4>
        </div>
        <input type="hidden" id="txtP_help_id" name="txtP_help_id" value="" />
        <input type="hidden" id="txtP_vendor_id" name="txtP_vendor_id" value="" />
        <div id="request_bank_details">
          <div class="modal-body">
            <div class="row">
              <div class="col-md-12" id="div_txtPVendorName">
                <label for="txtPVendorName">Vendor Name</label>
                <input type="text" class="form-control" id="txtPVendorName" readonly>
                <span class="help-block err" id="txtPVendorName"></span>
              </div>
              <div class="col-md-12" id="div_txtPActualAmount">
                <label for="txtPActualAmount">Actual Amount</label>
                <input type="text" class="form-control" id="txtPActualAmount" readonly>
                <span class="help-block err" id="txtPActualAmount"></span>
              </div>
              <div class="col-md-12" id="div_txtPPayableAmount">
                <label for="txtPPayableAmount">Payable Amount</label>
                <input type="text" class="form-control" id="txtPPayableAmount" readonly>
                <span class="help-block err" id="txtPPayableAmount"></span>
              </div>
              <div class="col-md-12" id="div_txtPPayableDate">
                <label for="txtPPayableDate">Payable Date</label>
                <input type="text" class="form-control" id="txtPPayableDate" readonly>
                <span class="help-block err" id="txtPPayableDate"></span>
              </div>
              <div class="col-md-12" id="div_txtPPaidAmount">
                <label for="txtPPaidAmount">Paid Amount<span style="color:red;">*</span></label>
                <input type="text" class="form-control" id="txtPPaidAmount" name="txtPPaidAmount" placeholder="Paid Amount" required>
                <span class="help-block err" id="err_txtPPaidAmount"></span>
              </div>
              <div class="col-md-12" id="div_txtPPaidDate">
                <label for="txtPPaidDate">Paid Date<span style="color:red;">*</span></label>
                <input type="text" class="form-control datepicker" id="txtPPaidDate" name="txtPPaidDate" placeholder="Paid Date" required>
                <span class="help-block err" id="err_txtPPaidDate"></span>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
            <button type="submit" id="btnSave" class="btn btn-primary">Save</button>
          </div>
        </div>
      </div>    
    </div>         
  </form>
</div>
