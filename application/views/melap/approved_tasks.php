<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <div class="box-header">
        <div class="col-md-10">
          <h3 class="box-title"></h3>
        </div> 
        <div class="row">
          <div class="col-md-3" id="div_ddlUser">
            <select class="form-control" id="ddlActive" name="ddlActive" onchange="get_melap_approved_tasks();">
              <option value="">All</option>
              <option value="1">Active</option>
              <option value="0">Deactive</option>
            </select>
          </div>
      </div>
      <!-- /.box-header -->
      <div class="box-body">
        <table id="dt_approved_tasks" width="100%" class="table table-bordered table-hover">
          <thead width="100%">
            <tr width="100%">
              <th>#</th>
              <th>SN</th>
              <th>Gender</th>
              <th>Name</th>
              <th>Father Name</th>
              <th>Family Surname</th>
              <th>Mother Name</th>
              <th>Date of Birth</th>
              <th>Stay City</th>
              <th>Is Active</th>
              <th>Updated On</th>
              <th>Active/Deactive</th>
              <th>Action</th>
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
