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
            <select class="form-control select2" id="ddlPFCNo" name="ddlPFCNo" onchange="get_report();">
              <option value="">Select PFC No</option>
            </select>
            <span class="help-block err" id="err_ddlGender"></span>
          </div>
          <div class="col-md-3" id="div_ddlStatus">
            <label for="ddlStatus">Select Request Status</label>
            <select class="form-control" id="ddlStatus" onchange="get_report_pfcs();get_report();">
              
              <option value="0"  selected="selected">Pending</option>
              <option value="1" >Approved</option>
              <!--          <option value="10" >Paid Amount</option> -->

              <option value="2">Disapproved</option>
              <option value="4">Closed</option>
							 <option value="5">Close with balance</option>
            </select>
            <span class="help-block err" id="err_ddlStatus"></span>
          </div>
          <div class="col-md-3" id="div_ddldate">
            <label for="ddldate">Select Date to Export Report</label>
            <input type="text" name="ddlStartdate" id="ddlStartdate" autocomplete="off" onchange="get_report_pfcs();get_report();" class="form-control datepicker">
          </div>
        </div>

        <div class="row">
          <div class="col-md-3">
            <a class="btn btn-block btn-primary btn-flat" id="education_report" >Export Report</a>          
          </div>
          <div class="col-md-3">
            <a class="btn btn-block btn-primary btn-flat" id="bank_education_report" >Export Report for Bank</a>          
          </div>
        </div>
      </div>
      <!-- /.box-header -->
      <div class="box-body">
        <table id="dt_education" width="100%" class="table table-bordered table-hover">
          <thead width="100%">
            <tr width="100%">
              <th>id</th>
              <th>PFC No</th>
              <th>Applicant Name</th>
              <th>Date of Application</th>
              <th>Applied Amount(Requests)</th>
              <th>Approved Amount</th>  <!--uploads/education_checks/5ec6a38797fab.jpg pfc 7186-->
              <th>Date of Approval</th>
              <th>Paid Amount</th>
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