
<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <div class="box-header">
        <div class="col-md-10">
          <h3 class="box-title"></h3>
        </div> 
        <div class="row">
          <div class="col-md-4" id="div_ddldate">
            <label for="ddldate">Select Date to Export Report</label>
            <input type="text" name="ddlStartdate" id="ddlStartdate" autocomplete="off" class="form-control datepicker">
          </div>
          <div class="col-md-3">
            <a class="btn btn-block btn-primary btn-flat" style="margin-top: 25px;" id="bank_medical_report" >Export Report for Bank</a>          
          </div>
        </div>
      </div>
      <!-- /.box-header -->
      <div class="box-body">
        <table id="dt_payments" class="table table-bordered table-hover display" width="100%">
          <thead>
            <tr>
              <th>id</th>
              <th>PFC No</th>
              <th>Applicant Name</th>
              <th>Expense Type</th>
              <th>Payment Initiate Date</th>
              <th>Paid Amount</th>
              <th>Action</th>
            </tr>
          </thead>
          <tfoot>
            <tr>
              <th></th>
              <th></th>
              <th></th>
              <th></th>
              <th></th>
              <th></th>
              <th></th>
            </tr>
          </tfoot>
        </table>
      </div>
      <!-- /.box-body -->
    </div>
    <!-- /.box -->
  </div>
  <!-- /.col -->
</div>
<?php include_once('payment_paid.php'); ?>