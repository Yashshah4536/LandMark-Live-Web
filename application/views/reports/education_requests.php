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
        <table id="dt_education" class="table table-bordered table-hover">
          <thead>
            <tr>
              <th>id</th>
              <th>PFC No</th>
              <th>Member Name</th>
              <th>Category Name</th>
              <th>Subcategory Name</th>
              <th>Amount</th>
              <th>School</th>
              <th>Status</th>
              <th>Date of Application</th>
              <th>Created Date</th>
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

<?php include_once('education_remarks.php'); ?>