
<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <div class="box-header">
        <div class="row">
          <div class="col-md-3" id="div_ddldate">
            <label for="ddldate">From Date</label>
            <input type="text" name="txtStartDate" id="txtStartDate" autocomplete="off" class="form-control datepicker" value="<?php echo date('d/m/Y', now()); ?>" onchange="get_payment_report();">
          </div>
          <div class="col-md-3" id="div_ddldate">
            <label for="ddldate">To Date</label>
            <input type="text" name="txtEndDate" id="txtEndDate" autocomplete="off" class="form-control datepicker" value="<?php echo date('d/m/Y', now()); ?>" onchange="get_payment_report();">
          </div>
          <div class="col-md-2">
            <div class="btn-group">
              <a class="btn btn-block btn-primary btn-flat" style="margin-top: 25px;" onclick="export_tally_file();">Export Tally File</a>
            </div>
          </div>
        </div>
      </div>
      <!-- /.box-header -->
    </div>
    <!-- /.box -->
  </div>
  <!-- /.col -->
</div>
