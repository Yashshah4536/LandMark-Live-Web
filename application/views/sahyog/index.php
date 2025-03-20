<style>
  tr.group,
  tr.group:hover {
    background-color: #ddd !important;
  }

  /* Customize the label (the container) */
  .container {
    display: block;
    position: relative;
    padding-left: 35px;
    margin-bottom: 12px;
    cursor: pointer;
    font-size: 22px;
    -webkit-user-select: none;
    -moz-user-select: none;
    -ms-user-select: none;
    user-select: none;
  }

  /* Hide the browser's default checkbox */
  .container input {
    position: absolute;
    opacity: 0;
    cursor: pointer;
    height: 0;
    width: 0;
  }

  /* Create a custom checkbox */
  .checkmark {
    position: absolute;
    top: 0;
    left: 0;
    height: 22px;
    width: 22px;
    background-color: #eee;
  }

  /* On mouse-over, add a grey background color */
  .container:hover input ~ .checkmark {
    background-color: #ccc;
  }

  /* When the checkbox is checked, add a blue background */
  .container input:checked ~ .checkmark {
    background-color: #2196F3;
  }

  /* Create the checkmark/indicator (hidden when not checked) */
  .checkmark:after {
    content: "";
    position: absolute;
    display: none;
  }

  /* Show the checkmark when checked */
  .container input:checked ~ .checkmark:after {
    display: block;
  }

  /* Style the checkmark/indicator */
  .container .checkmark:after {
    left: 9px;
    top: 5px;
    width: 5px;
    height: 10px;
    border: solid white;
    border-width: 0 3px 3px 0;
    -webkit-transform: rotate(45deg);
    -ms-transform: rotate(45deg);
    transform: rotate(45deg);
  }
</style>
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
          <div class="col-md-12" id="div_ddlGender">
            <label for="ddlGender">Color Codes & their meanings in the requests table. </label> <br />
            <span class='label bg-blue'>Total</span>
            <span class='label bg-green'>Approved</span> 
            <span class='label bg-yellow'>Pending</span> 
            <span class='label bg-red'>Disapproved</span> 
            <br />
            <br />
          </div>
        </div>
        <div class="row">
          <div class="col-md-12" id="div_ddlGender">
            <strong>Total PFCs: </strong><span id="total_pfc"></span>
            <strong>Total VS Count:</strong><span id="vs_cnt"></span>
            <strong>Total VP Count:</strong><span id="vp_cnt"></span>
            <strong>Total TB Count:</strong><span id="tb_cnt"></span>
          </div>
        </div>
        <div class="row">
          <div class="col-md-4" id="div_ddlGender">
            <label for="ddlGender">Select PFC / NON PFC</label>
            <select class="form-control" id="ddlOptions" onchange="get_requests();">
              <option value="-1">Show All</option>
              <option value="0" >PFC</option>
              <option value="1">NON PFC</option>
            </select>
            <span class="help-block err" id="err_ddlGender"></span>
          </div>

          <div class="col-md-4" id="div_ddlStatus">
            <label for="ddlStatus">Select Request Status</label>
            <select class="form-control" id="ddlStatus" onchange="get_requests();">
              <option value="-1">Show All</option>
              <option value="0"  >Pending</option>
              <option value="1" selected="selected">Approved</option>
              <option value="2">Disapproved</option>
              <option value="3">Closed</option>
              <option value="4">Not Renewed</option>
            </select>
            <span class="help-block err" id="err_ddlStatus"></span>
          </div>
        </div>
        <div class="row">

          <div class="col-md-3">
            <!--- <button type="submit" class="btn btn-primary" id="summary_report">Save changes</button> -->
            <a class="btn btn-block btn-primary btn-flat" id="summary_report" >Export Landmark Summary Report</a>          
          </div>
          <div class="col-md-3">
            <a class="btn btn-block btn-primary btn-flat" id="detailed_report">Export Landmark Detailed Report</a>         
          </div>
        </div>
      </div>

      <table id="dt_sahyog" class="table table-bordered table-hover">
        <thead>
          <tr>
            <th>ID</th>
            <th>PFC No</th>
            <th>Family Head Name</th>
            <th>Mobile No</th>
            <th>Total Members</th>
            <th>VS</th>
            <th>TB</th>
            <th>VP</th>
            <th>Family Details</th>
            <th>Bank Details</th>
            <th>Address</th>
            <th>Vendor</th>
            <th>City</th>
            <th>Date of Application</th>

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
<?php include_once('bank_details.php'); ?>
<?php include_once('family_details.php'); ?>

<?php include_once('vendor_details.php'); ?>
