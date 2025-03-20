
<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <div class="box-header">
        <div class="row">
          <div class="col-md-3" id="div_ddldate">
            <label for="ddldate">From Date</label>
            <input type="text" name="txtStartDate" id="txtStartDate" autocomplete="off" class="form-control datepicker" value="<?php echo date('d/m/Y', now()); ?>" onchange="get_payment_report();">
          </div>
          <div class="col-md-3" id="div_ddldate">
            <label for="ddldate">To Date</label>
            <input type="text" name="txtEndDate" id="txtEndDate" autocomplete="off" class="form-control datepicker" value="<?php echo date('d/m/Y', now()); ?>" onchange="get_payment_report();">
          </div>
          <div class="col-md-3" id="div_ddldate">
            <label for="ddldate">Category</label>
            <select class="form-control" id="ddlExpenseType" name="ddlExpenseType" onchange="get_payment_report();">
              <option value="">Select Category</option>
              <?php
              foreach ($categories as $category) 
              {
                echo '<option value="' . $category->id . '">' . $category->name . '</option>';
              }
              ?>
            </select>
          </div>
          <div class="col-md-2">
            <div class="btn-group">
              <a class="btn btn-block btn-primary btn-flat" style="margin-top: 25px;" id="education_payment_report">Export</a>
            </div>
          </div>
        </div>
      </div>
      <!-- /.box-header -->
      <div class="box-body">
        <table id="dt_payment_report" class="table table-bordered table-hover display" width="100%">
          <thead>
            <tr>
              <th>id</th>
              <th>Date of Payment</th>
              <th>PFC No</th>
              <th>Member Name</th>
              <th>Category</th>
              <th>Sub Category</th>
              <th>Amount Paid</th>
              <th>Applied Amount</th>
              <th>Approved Amount</th>
              <th>Application Date</th>
            </tr>
          </thead>
          <tfoot>
            <tr>
              <th></th>
              <th></th>
              <th></th>
              <th></th>
              <th></th>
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