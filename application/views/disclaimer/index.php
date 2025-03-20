<style>
  .dataTables_wrapper .dataTables_scroll div.dataTables_scrollBody > table > thead > tr > th, .dataTables_wrapper .dataTables_scroll div.dataTables_scrollBody > table > thead > tr > td, .dataTables_wrapper .dataTables_scroll div.dataTables_scrollBody > table > tbody > tr > th, .dataTables_wrapper .dataTables_scroll div.dataTables_scrollBody > table > tbody > tr > td{
    vertical-align: top;
    text-align: left;
  }
</style>
<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <div class="box-header">
        <div class="col-md-10">
          <h3 class="box-title"></h3>
        </div>
        <div class="col-md-2">
          <div class="btn-group">
            <a class="btn btn-block btn-primary" data-toggle="modal" href="<?php echo SITE_URL ?>disclaimer/add" onclick="clear_data()">Add New <i class="fa fa-plus"></i></a>
          </div>
        </div> 
      </div>
      <div class="box-body">
        <table id="dt_disclaimer" class="table table-bordered table-hover display">
          <thead>
            <tr>
              <th>id</th>
              <th>Module</th>
              <th>Description</th>
              <th>Post Time</th>
              <th>Actions</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
  </div>
</div>