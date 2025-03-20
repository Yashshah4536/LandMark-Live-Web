<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <div class="box-header">
        <div class="col-md-10">
          <h3 class="box-title"></h3>
        </div> 
        <div class="col-md-4">
          <div class="btn-group">
            <a class="btn btn-block btn-primary" data-toggle="modal" href="#add_new_group" onclick="clear_data($('#frm_group'), 'Add New Group');">Add New <i class="fa fa-plus"></i></a>
         
           </div>
        </div>
      </div>
      <div class="box-body">
        <table id="dt_groups" width="100%" class="table table-bordered table-hover">
          <thead>
            <tr>
              <th>Id</th>
              <th>Group Name</th>
              <th>Group Details</th>
              <th>Vatani</th>
              <th>Sampraday</th>
              <th>Gachchh</th>
              <th>City</th>
              <th>Country</th>
              <th>Created Date</th>
              <th>Action</th>
            </tr>
          </thead>
        </table>
      </div>
      <!-- /.box-body -->
        <div class="box-footer">
          <button type="button" id="btn_back" class="btn btn-primary" onclick="go_back();">Back</button>
        </div>
    </div>
    <!-- /.box -->
  </div>
  <!-- /.col -->
</div>
<script>
    function go_back()
    {
      history.go(-1);
    }
</script>
<?php include_once('add_group.php'); ?>
