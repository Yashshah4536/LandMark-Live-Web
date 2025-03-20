<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <div class="box-header">
        <div class="col-md-2" style="float: right;">
          <div class="btn-group">
            <a class="btn btn-block btn-primary" href="<?php echo SITE_URL . "sahyog_help/add_tmb_help"; ?>">Add TMB Help <i class="fa fa-plus"></i></a>
          </div>
        </div>
      </div>
      <!-- /.box-header -->
      <div class="box-body">
        <table id="dt_tmb_help" class="table table-bordered table-hover" width="100%">
          <thead>
            <tr>
              <th>id</th>
              <th>Help Months</th>
              <th>Year</th>
              <th>Vendors</th>
              <th>Created By</th>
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
<?php include_once('edit_cash_help.php'); ?>
