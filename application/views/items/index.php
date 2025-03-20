<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <div class="box-header">
        <div class="col-md-10">
          <h3 class="box-title"></h3>
        </div> 
        <?php
        //    if (hasPrivilege("write", $privilege))
        //     {
        ?>
        <div class="col-md-2">
          <div class="btn-group">
            <a class="btn btn-block btn-primary" data-toggle="modal" href="#add_new" onclick="clear_data($('#frm_item'), 'Add New Item');">Add New <i class="fa fa-plus"></i></a>
          
            <a class="btn btn-block btn-primary" data-toggle="modal" href="#import_new" onclick="clear_data($('#frm_import_item'), 'Import Data from Excel');">Improt Excel <i class="fa fa-upload"></i></a>
          </div>
        </div>
        <?php //} ?>
      </div>
      <!-- /.box-header -->
      <div class="box-body">
        <table id="dt_item" class="table table-bordered table-hover" width="100%">
          <thead>
            <tr>
              <th>id</th>
              <th>Item Name</th>
              <th>Unit</th>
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

<?php include_once('import.php'); ?>