<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <div class="box-header">
        <div class="col-md-10">
          <h3 class="box-title"></h3>
        </div> 

        <div class="row">
          <div class="col-md-4" id="div_ddlStatus">
            <label for="ddlStatus">Select Request Status</label>
            <select class="form-control" id="ddlStatus" onchange="get_split_family();">

              <option value="0"  selected="selected">Pending</option>
              <option value="1">Approved</option>
              <option value="2">Rejected</option>
            </select>
            <span class="help-block err" id="err_ddlStatus"></span>
          </div>
        </div>
      </div>

      <!-- /.box-header -->
      <div class="box-body">
        <table id="dt_split_family_requests" width="100%" class="table table-bordered table-hover">
          <thead width="100%">
            <tr width="100%">
              <th>id</th>
              <th>PFC No</th>
              <th>Name</th>
              <th>Status</th>
              <th>New PFC No</th>
              <th>Created By</th>
              <th>Application Date</th>
              <th>Operation Date</th>
              <th>Action</th>
              <th>View</th>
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
<?php include_once('add_reject_reason.php'); ?>
