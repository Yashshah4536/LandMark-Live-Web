<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <div class="box-header">
        <div class="col-md-8">
          <h3 class="box-title"></h3>
        </div> 
        <div class="col-md-4">
          <div class="btn-group">
            <a class="btn btn-block btn-primary" data-toggle="modal" href="#add_new" onclick="clear_data($('#frm_city'), 'Add New Category');">Add New <i class="fa fa-plus"></i></a>
         
           </div>
        </div>
        <?php //} ?>
      </div>
      <!-- /.box-header -->
      <div class="box-body">
        <table id="dt_category" class="table table-bordered table-hover display" width="100%">
          <thead>
            <tr>
              <th>id</th>
              <th>Parent Category Name</th>
              <th>Category Name</th>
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