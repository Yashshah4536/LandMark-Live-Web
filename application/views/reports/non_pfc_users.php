<style>
  tr.group,
  tr.group:hover {
    background-color: #ddd !important;
  }

  #dt_non_pfc_users p{
    display:none;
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
        <table id="dt_non_pfc_users" class="table table-bordered table-hover">
          <thead>
            <tr>
              <th>id</th>
              <th>NON PFC No</th>
              <th>Name</th>
              <th>Parent PFC No</th>
              <th>Relation with Parent</th>
              <th>Parent Name</th>
              <th>Mobile No</th>
              <th>Other Family Members</th>
              <th>Created Date</th>
              <th>View</th>
              <th>Delete</th>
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