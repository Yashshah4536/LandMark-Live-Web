<style>
  tr.group,
  tr.group:hover {
    background-color: #ddd !important;
  }
</style>
<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <div class="box-header">
        <div class="col-md-10">
          <h3 class="box-title"></h3>
        </div> 

        <div class="row">
          <div class="col-md-3" id="div_ddlGender">
            <label for="ddlGender">Select PFC / NON PFC</label>
            <select class="form-control" id="ddlOptions" onchange="get_report_pfcs();get_report();">
              <option value="-1">Show All</option>
              <option value="0" >PFC</option>
              <option value="1">NON PFC</option>
            </select>
            <span class="help-block err" id="err_ddlGender"></span>
          </div>
          <div class="col-md-3" id="div_ddlGender">
            <label for="ddlGender">Select PFC No</label>
            <select class="form-control select2" id="ddlPFCNos" name="ddlPFCNos" onchange="get_report();">
              <option value="">Select PFC No</option>
            </select>
            <span class="help-block err" id="err_ddlGender"></span>
          </div>
          <div class="col-md-3" id="div_ddlStatus">
            <label for="ddlStatus">Select Request Status</label>
            <select class="form-control" id="ddlStatus" onchange="get_report_pfcs();get_report();">

              <option value="0"  selected="selected">Pending</option>
              <option value="1" >Verified</option>
              <option value="2" >Approved</option>
              <option value="3">Disapproved</option>
              <option value="4">Closed</option>
            </select>
            <span class="help-block err" id="err_ddlStatus"></span>
          </div>
        </div>
      </div>

      <!-- /.box-header -->
      <div class="box-body">
        <table id="dt_medical" width="100%" class="table table-bordered table-hover">
          <thead width="100%">
            <tr width="100%">
              <th>id</th>
              <th>PFC No</th>
              <th>Member Name</th>
              <th>Expense Type</th>
              <th>Date of Application</th>
              <th>Amount Applied</th>
              <th>Amount Verified</th>
              <th>Amount Approved</th>
              <th>Amount Paid</th>
              <th>Date of Payment</th>
              <th>View</th>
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
<?php include_once('change_status.php'); ?>
<?php include_once('bank_details.php'); ?>
<?php include_once('view_request.php'); ?>
<?php include_once('payment_paid.php'); ?>
