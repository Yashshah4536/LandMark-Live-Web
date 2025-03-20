<div id="edit_cash_help" class="modal fade" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <form method="post" class="form-horizontal" id="frm_regenerate_cash_help" name="frm_regenerate_cash_help" enctype="multipart/form-data" >
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span></button>
          <h4 class="modal-title" id="add_new_title">Cash Help</h4>
          <span class="pull-right" style="cursor: pointer; color:skyblue;" id="activity_bank">View Activity Status</span>
        </div>
        <input type="hidden" id="request_id" name="request_id" value="" />
        <div id="request_bank_details">
          <div class="modal-body">
            <div class="row">
              <div class="col-md-6" id="div_txtMonthName">
                <label for="txtMonthName">Month Name</label>
                <input type="text" class="form-control" id="txtMonthName" readonly>
                <span id="txtMonthName"></span>
              </div>
              <div class="col-md-6" id="div_txtYear">
                <label for="txtYear">Year</label>
                <input type="text" class="form-control" id="txtYear" readonly>
                <span id="txtYear"></span>
              </div>
            </div>
            <div class="row">
              <div class="col-md-4" id="div_txtTbHelpAmt">
                <label for="txtTbHelpAmt">TMB Cash Help Amount</label>
                <input type="text" class="form-control" id="txtTbHelpAmt" name="txtTbHelpAmt" placeholder="TMB Help Amount">
                <span class="help-block err" id="err_txtTbHelpAmt"></span>
              </div>
              <div class="col-md-8" id="div_ddlVendors">
                <label for="ddlVendors">Select Vendors</label>
                <select class="form-control select2" multiple="" name="ddlVendors" id="ddlVendors" style="width: 100%;">
                  <?php
                  foreach ($vendors as $vendor)
                  {
                    echo '<option value = ' . $vendor->id . '>' . $vendor->name . '</option>';
                  }
                  ?>
                </select>
                <span class="help-block err" id="err_ddlVendors"></span>
              </div>
            </div>
            <div class="row">
              <div class="col-md-4" id="div_txtVsHelpAmt">
                <label for="txtVsHelpAmt">VS Cash Help Amount</label>
                <input type="text" class="form-control" id="txtVsHelpAmt" name="txtVsHelpAmt" onblur="input_require($('#txtVsHelpAmt'), 'VS Help amount cannot be empty');" placeholder="VS Cash Help Amount">
                <span class="help-block err" id="err_txtVsHelpAmt"></span>
              </div>

              <div class="col-md-4" id="div_txtVpHelpAmt">
                <label for="txtVpHelpAmt">VP Cash Help Amount</label>
                <input type="text" class="form-control" id="txtVpHelpAmt" name="txtVpHelpAmt" onblur="input_require($('#txtVpHelpAmt'), 'VP Help amount cannot be empty');" placeholder="VP Cash Help Amount">
                <span class="help-block err" id="err_txtVpHelpAmt"></span>
              </div>

              <div class="col-md-4" id="div_txtAddHelpAmt">
                <label for="txtAddHelpAmt">Additional Cash Help Amount</label>
                <input type="text" class="form-control" id="txtAddHelpAmt" name="txtAddHelpAmt" onblur="input_require($('#txtAddHelpAmt'), 'Additional Cash Help Amount cannot be empty');" placeholder="Additional Cash Help Amount">
                <span class="help-block err" id="err_txtAddHelpAmt"></span>
              </div>
            </div>
            <input type="hidden" id="txt_id" name="txt_id" value="<?php echo $data->id; ?>" />
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
            <button type="submit" id="btnGenerate" class="btn btn-primary">Regenerate</button>
          </div>
        </div>
      </div>    
    </div>         
  </form>
</div>
