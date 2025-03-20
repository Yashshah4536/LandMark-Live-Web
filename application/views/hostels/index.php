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

          <div class="col-md-4" id="div_ddlGender">
            <label for="ddlGender">Select PFC / NON PFC</label>
            <select class="form-control" id="ddlOptions" onchange="get_report();">
              <option value="-1">Show All</option>
              <option value="0" >PFC</option>
              <option value="1">NON PFC</option>
            </select>
            <span class="help-block err" id="err_ddlGender"></span>
          </div>
          <div class="col-md-4" id="div_ddlStatus">
            <label for="ddlStatus">Select Request Status</label>
            <select class="form-control" id="ddlStatus" onchange="get_report();">
              <option value="-1">Show All</option>
              <option value="0"  >Pending</option>
              <option value="1" selected="selected">Approved</option>
              <option value="2">Disapproved</option>
              <option value="3">Re Applied</option>
              <option value="4">Closed</option>
            </select>
            <span class="help-block err" id="err_ddlStatus"></span>
          </div>
        </div>

        <div class="row">
          <div class="col-md-3">
            <a class="btn btn-block btn-primary btn-flat" id="hostel_report" >Export Report</a>          
          </div>
          
        </div>
      </div>
      <!-- /.box-header -->
      <div class="box-body">
        <table id="dt_hostel" class="table table-bordered table-hover" width="100%">
          <thead>
            <tr>
              <th>id</th>
              <th>PFC No</th>
              <th>Applicant Name</th>
              <th>Occupation</th>
              <th>Mobile No</th>
              <th>Office Name</th>
			  <th>Reference Name</th>
              <th>Status</th>
              <th>Date of Application</th>
              <th>Change status</th>
            </tr>
          </thead>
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