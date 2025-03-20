<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <div class="box-header">
        <div class="col-md-10">
          <h3 class="box-title"></h3>
        </div> 
        <div class="col-md-12">
          <div class="btn-group" style="float: right;">
            <a class="btn btn-block btn-primary" data-toggle="modal" href="#add_close_date" onclick="clear_data($('#frm_close_date'), 'Add Close Date');">Add New <i class="fa fa-plus"></i></a>
         
           </div>
        </div>
      </div>
      <div class="box-body">
        <table id="dt_darshika_close_dates" width="100%" class="table table-bordered table-hover">
          <thead>
            <tr>
              <th>Id</th>
              <th>Close Date</th>
              <th>Remarks</th>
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
<?php include_once('add_close_date.php'); ?>
