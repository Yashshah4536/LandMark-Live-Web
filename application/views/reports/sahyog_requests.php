<style>
  tr.group,
  tr.group:hover {
    background-color: #ddd !important;
  }

  #dt_sahyog p{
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
      </div>
      <!-- /.box-header -->
      <div class="box-body">
        <div class="row">  
          <div class="col-xs-4" id="div_ddlCategory">
            <label for="ddlCategory">Category Name</label>
            <select name="ddlCategory" id="ddlCategory" class="form-control" onchange="get_sahyog_report(<?php
            if (isset($status))
            {
                echo $status;
            }
            ?>, <?php
            if (isset($non_pfc))
            {
                echo $non_pfc;
            }
            ?>);" >
              <option value="0">Select Category</option>
              <option value="1">VADIL SANMAN</option>
              <option value="2">TRI-MONTHLY BHAKTI</option>
              <option value="3">VATSALYA PURTI</option>
            </select>
            <span class="help-block err" id="err_ddlCategory"></span>
          </div>
        </div>
        <table id="dt_sahyog" class="table table-bordered table-hover">
          <thead>
            <tr>
              <th>id</th>
              <th>PFC No</th>
              <th>Member Name</th>
              <th>Mobile No</th>
              <th>Category Name</th>
              <th>Bank Details</th>
              <th>Address</th>
              <th>City</th>
              <th>Status</th>
              <th>Date of Application</th>
              <th>Updated Date</th>
              <th>Created Date</th>
              <th>Change status</th>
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
<?php include_once('change_status.php'); ?>
<?php include_once('user_details.php'); ?>