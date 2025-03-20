
<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <div class="box-header">
        <div class="col-md-8">
          <h3 class="box-title"></h3>
        </div> 

      </div>
      <!-- /.box-header -->
      <div class="box-body">
        <table id="dt_payments" class="table table-bordered table-hover display" width="100%">
          <thead>
            <tr>
              <th>id</th>
              <th>PFC No</th>
              <th>Applicant Name</th>
              <th>Paid Amount</th>
              <th>Action</th>
            </tr>
          </thead>
          <tfoot>
            <tr>
              <th></th>
              <th></th>
              <th></th>
              <th></th>
              <th></th>
            </tr>
          </tfoot>
        </table>
      </div>
      <!-- /.box-body -->
    </div>
    <!-- /.box -->
  </div>
  <!-- /.col -->
</div>
<?php include_once('payment_paid.php'); ?>