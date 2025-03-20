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
      </div>
      <!-- /.box-header -->
      <div class="box-body">

        <div class="row">

          <div class="col-md-3">
            <!--- <button type="submit" class="btn btn-primary" id="summary_report">Save changes</button> -->
            <a class="btn btn-block btn-primary btn-flat" id="export_report" >Export Seller Report</a>          
          </div>
        </div>
      </div>
      <table id="dt_marketplace" width="100%" class="table table-bordered table-hover">
        <thead width="100%">
          <tr width="100%">
            <th>id</th>
            <th>PFC No</th>
            <th>Company Name</th>
            <th>Employer Name</th>
            <th>Address</th>
            <th>City</th>
            <th>Email</th>
            <th>Landline</th>
            <th>Mobile</th>
            <th>Created Date</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
      </table>

      <!-- /.box-body -->
    </div>
    <!-- /.box -->
  </div>
  <!-- /.col -->
</div>
<?php include_once('change_status.php'); ?>