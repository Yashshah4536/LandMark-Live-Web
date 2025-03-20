<form method="post" class="form-horizontal" id="frm_sms" name="frm_sms" enctype="multipart/form-data" >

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
              <label for="ddlCategory">Select Category</label>
              <select class="form-control select2" name="ddlCategory" id="ddlCategory" onblur="dd_require($('#ddlCategory'), 'Please select Category');" onchange="dd_require($('#ddlCategory'), 'Please select Category');">
                <option value="1" >All</option>
                <option value="2">Sahyog - VS</option>
                <option value="3">Sahyog - TM</option>
                <option value="4">Sahyog - VP</option>
                <option value="5">Sahyog - Loan</option>
              </select>
              <span class="help-block err" id="err_ddlMonth"></span>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6" id="div_txtVadilAmt">
              <label for="txtSms">SMS Text</label>
              <input type="text" class="form-control" id="txtSms" name="txtSms" onblur="input_require($('#txtSms'), 'SMS text cannot be empty');">
              <span class="help-block err" id="err_txtVadilAmt"></span>
            </div>
          </div>
          <div class="row">
            <div class="col-md-3">
              <button type="submit" class="btn btn-primary">Send SMS</button>  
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
