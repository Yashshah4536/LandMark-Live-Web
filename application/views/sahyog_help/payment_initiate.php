<div id="payment_initiate" class="modal fade" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <form method="post" class="form-horizontal" id="frm_payment_initiate" name="frm_payment_initiate" enctype="multipart/form-data" >
    <div class="modal-dialog modal-md">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span></button>
          <h4 class="modal-title" id="add_new_title">Payment Initiate</h4>
        </div>
        <input type="hidden" id="txt_help_id" name="txt_help_id" value="" />
        <input type="hidden" id="txt_vendor_id" name="txt_vendor_id" value="" />
        <div class="modal-body">
          <div class="row">
            <div class="col-md-12" id="div_txtVendorName">
              <label for="txtVendorName">Vendor Name</label>
              <input type="text" class="form-control" id="txtVendorName" readonly>
              <span class="help-block err" id="txtVendorName"></span>
            </div>
            <div class="col-md-12" id="div_txtActualAmount">
              <label for="txtActualAmount">Actual Amount</label>
              <input type="text" class="form-control" id="txtActualAmount" readonly>
              <span class="help-block err" id="txtActualAmount"></span>
            </div>
            <div class="col-md-12" id="div_txtPayableAmount">
              <label for="txtPayableAmount">Payable Amount<span style="color:red;">*</span></label>
              <input type="text" class="form-control" id="txtPayableAmount" name="txtPayableAmount" placeholder="Payable Amount" required>
              <span class="help-block err" id="err_txtPayableAmount"></span>
            </div>
            <div class="col-md-12" id="div_txtPayableDate">
              <label for="txtPayableDate">Payable Date<span style="color:red;">*</span></label>
              <input type="text" class="form-control datepicker" id="txtPayableDate" name="txtPayableDate" placeholder="Payable Date" required>
              <span class="help-block err" id="err_txtPayableAmount"></span>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
          <button type="submit" id="btnSave" class="btn btn-primary">Save</button>
        </div>
      </div>    
    </div>         
  </form>
</div>
