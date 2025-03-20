<form method="post" class="form-horizontal" id="frm_cash_help" name="frm_cash_help" enctype="multipart/form-data" >

  <div class="row">
    <div class="col-xs-12">
      <div class="box">
        <div class="box-header">
          <div class="col-md-10">
            <h3 class="box-title"></h3>
          </div> 
        </div>
        <!-- /.box-header -->
        <div class="box-body">

          <div class="row">
            <div class="col-md-4" id="div_ddlMonth">
              <label for="ddlMonth">Select Month</label>
              <select class="form-control select2" name="ddlMonth" id="ddlMonth" onblur="dd_require($('#ddlMonth'), 'Please select Month');" onchange="dd_require($('#ddlMonth'), 'Please select Month');">
                <option value=""></option>
                <option value="1">January</option>
                <option value="2">February</option>
                <option value="3">March</option>
                <option value="4">April</option>
                <option value="5">May</option>
                <option value="6">June</option>
                <option value="7">July</option>
                <option value="8">August</option>
                <option value="9">September</option>
                <option value="10">October</option>
                <option value="11">November</option>
                <option value="12">December</option>
              </select>
              <span class="help-block err" id="err_ddlMonth"></span>
            </div>
            <div class="col-md-4" id="div_ddlYear">
              <label for="ddlYear">Select Year</label>
              <select class="form-control select2" name="ddlYear" id="ddlYear" >
                <?php
                $cnt = 2020;
                do
                {
                    echo "  <option value=" . $cnt . " >" . $cnt . "</option>";
                    $cnt++;
                }
                while ($cnt <= 2050);
                ?>

              </select>
              <span class="help-block err" id="err_ddlGender"></span>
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
              <select class="form-control select2" multiple="" name="ddlVendors" id="ddlVendors">
                <?php
                foreach ($vendors as $vendor)
                {
                    //if ($vendor->name != 'cash')
                   // {
                        echo '<option value = ' . $vendor->id . '>' . $vendor->name . '</option>';
                    //}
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
          <input type="hidden" id="is_cash" name="is_cash" value="1" />
          <div>
            <div class="col-md-12 has-error"><span class="help-block err" id="err_permission"></span></div>
          </div>
          <div class="row">
            <div class="col-md-3">
              <button type="submit" id="btnGenerate" class="btn btn-primary">Save Help</button>  
            </div>
          </div>
        </div>
      </div>
      <!-- /.box-body -->
    </div>
    <!-- /.box -->
  </div>
</form>
<!-- /.col -->
</div>
