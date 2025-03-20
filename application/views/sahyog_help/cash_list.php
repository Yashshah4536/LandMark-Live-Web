<style>

  #dt_cash_help_list p{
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
        <?php
        //    if (hasPrivilege("write", $privilege))
        //     {
        ?>
        <div class="col-md-2 hide">
          <div class="btn-group">
            <a class="btn btn-block btn-primary" data-toggle="modal" href="#frm_help" onclick="clear_data($('#frm_help'), 'Add New Area');">Add New <i class="fa fa-plus"></i></a>

          </div>
        </div>
        <?php //} ?>
      </div>
      <!-- /.box-header -->
      <div class="box-body">
        <table id="dt_cash_help_list" class="table table-bordered table-hover" width="100%">
          <thead>
            <tr>
              <th>id</th>
              <th>Help Months</th>
              <th>Year</th>
              <th>VS Cash Amount</th>
              <th>VP Cash Amount</th>
              <th>TMB Cash Amount</th>
              <th>Addon Cash Amount</th>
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
<?php include_once('cash_payment_paid.php'); ?>
