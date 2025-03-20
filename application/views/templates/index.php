<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <div class="box-header">
        <div class="col-md-10">
          <h3 class="box-title"></h3>
        </div>
          <div class="col-md-2">
            <div class="btn-group">
              <a class="btn btn-block btn-primary" data-toggle="modal" href="<?php echo SITE_URL ?>template/add" onclick="clear_data()">Add New <i class="fa fa-plus"></i></a>
            </div>
          </div> 
      </div>
      <div class="box-body">
        <table id="dt_template" class="table table-bordered table-hover">
          <thead>
            <tr>
              <th>id</th>
              <th>Template Name</th>
              <th>News Group</th>
              <th>Content</th>
              <th>Created On</th>
              <th>Actions</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
  </div>
</div>