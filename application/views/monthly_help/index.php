<form method="post" class="form-horizontal" id="frm_help" name="frm_help" enctype="multipart/form-data" >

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
              <select class="form-control select2" multiple="" name="ddlMonth" id="ddlMonth" onblur="dd_require($('#ddlMonth'), 'Please select Month');" onchange="dd_require($('#ddlMonth'), 'Please select Month');">
              <option value="1" >January</option>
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
              <select class="form-control select2" name="ddlYear" id="ddlYear">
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
            <div class="col-md-6" id="div_txtVadilAmt">
              <label for="txtVadilAmt">VS Help Amount</label>
              <input type="text" class="form-control" id="txtVadilAmt" name="txtVadilAmt" onblur="input_require($('#txtVadilAmt'), 'Vadil Monthly amount cannot be empty');" placeholder="Vadil Monthly Help Amount">
              <span class="help-block err" id="err_txtVadilAmt"></span>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6" id="div_txtMonthlyAmt">
              <label for="txtMonthlyAmt">VP Help Amount</label>
              <input type="text" class="form-control" id="txtMonthlyAmt" name="txtMonthlyAmt" onblur="input_require($('#txtMonthlyAmt'), 'Monthly amount cannot be empty');" placeholder="Monthly Help Amount">
              <span class="help-block err" id="err_txtMonthlyAmt"></span>
            </div>
          </div>
          <div class="row">
            <div class="col-md-3">
              <button type="submit" class="btn btn-primary">Save Help</button>  
            </div>
            <div class="col-md-3 hide">
              <a class="btn btn-block btn-primary btn-flat" href="<?php echo SITE_URL ?>monthly_help/facilitate_help">Generate & Download Help Report</a>         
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
