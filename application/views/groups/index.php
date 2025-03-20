
<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <div class="box-header">
        <div class="col-md-10">
          <h3 class="box-title"></h3>
        </div> 
          <div class="col-md-2">
            <div class="btn-group">
              <a class="btn btn-block btn-primary" data-toggle="modal" href="#add_new" onclick="clear_data($('#frm_group'), 'Add New Group');">Add New <i class="fa fa-plus"></i></a>
            </div>
          </div>
      </div>
      <!-- /.box-header -->
      <div class="box-body">
        <table id="dt_group" class="table table-bordered table-hover">
          <thead>
            <tr>
              <th>id</th>
              <th>Group Name</th>
              <th>Text Color</th>
              <th>Created Date</th>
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
<?php include_once('add.php'); ?>
<?php include_once('view.php'); ?>