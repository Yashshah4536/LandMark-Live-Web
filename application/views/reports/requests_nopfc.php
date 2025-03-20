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
            <select name="ddlCategory" id="ddlCategory" class="form-control" onchange="get_nopfc_sahyog_report();" >
              <option value="0">Select Category</option>
              <option value="87">VADIL SANMAN</option>
              <option value="89">TRI-MONTHLY BHAKTI</option>
              <option value="90">VATSALYA PURTI</option>
            </select>
            <span class="help-block err" id="err_ddlCategory"></span>
          </div>
        </div>
        <table id="dt_nopfc_sahyog" class="table table-bordered table-hover">
          <thead>
            <tr>
              <th>id</th>
              <th>PFC No</th>
              <th>Member Name</th>
              <th>Category Name</th>
              <th>Status</th>
              <th>Created Date</th>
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
<?php include_once('change_status.php'); ?>