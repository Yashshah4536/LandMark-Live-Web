<div id="frm_help" class="modal fade" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <form method="post" class="form-horizontal" id="frm_help" name="frm_help" enctype="multipart/form-data" >
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span></button>
          <h4 class="modal-title" id="add_new_title">Generate VS/VP Monthly Help</h4>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-md-8" id="div_ddlMonth">
              <label for="ddlMonth">Select Month</label>
              <select class="form-control select2" multiple="" style="width: 100%;" name="ddlMonth" id="ddlMonth" onblur="dd_require($('#ddlMonth'), 'Please select Month');" onchange="dd_require($('#ddlMonth'), 'Please select Month');">
                <option value="1" >Jan</option>
                <option value="2">Feb</option>
                <option value="3">Mar</option>
                <option value="4">Apr</option>
                <option value="5">May</option>
                <option value="6">June</option>
                <option value="7">July</option>
                <option value="8">Aug</option>
                <option value="9">Sep</option>
                <option value="10">Oct</option>
                <option value="11">Nov</option>
                <option value="12">Dec</option>
              </select>
              <span class="help-block err" id="err_ddlMonth"></span>
            </div>
            <div class="col-md-4" id="div_ddlYear">
              <label for="ddlYear">Select Year</label>
              <select class="form-control select2" multiple="" name="ddlYear" id="ddlYear" disabled="">
                <option value="-1" selected="">2020</option>
              </select>
              <span class="help-block err" id="err_ddlGender"></span>
            </div>
          </div>
          <div class="row">
            <div class="col-md-12" id="div_txtVadilAmt">
              <label for="txtVadilAmt">VS Help Amount</label>
              <input type="text" class="form-control" id="txtVadilAmt" name="txtVadilAmt" onblur="input_require($('#txtVadilAmt'), 'Vadil Monthly amount cannot be empty');" placeholder="Vadil Monthly Help Amount">
              <span class="help-block err" id="err_txtVadilAmt"></span>
            </div>
            <div class="col-md-12" id="div_txtMonthlyAmt">
              <label for="txtMonthlyAmt">VP Help Amount</label>
              <input type="text" class="form-control" id="txtMonthlyAmt" name="txtMonthlyAmt" onblur="input_require($('#txtMonthlyAmt'), 'Monthly amount cannot be empty');" placeholder="Monthly Help Amount">
              <span class="help-block err" id="err_txtMonthlyAmt"></span>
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
