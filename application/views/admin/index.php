<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <div class="box-header">
        <div class="col-md-10">
          <h3 class="box-title"></h3>
        </div>
          <div class="col-md-2">
            <div class="btn-group">
              <a class="btn btn-block btn-primary" data-toggle="modal" href="<?php echo SITE_URL ?>admin/add" onclick="clear_data()">Add New <i class="fa fa-plus"></i></a>
            </div>
          </div> 
      </div>
      <div class="box-body">
        <table id="dt_admin" class="table table-bordered table-hover">
          <thead>
            <tr>
              <th>id</th>
              <th>Username</th>
              <th>Name</th>
              <th>Email</th>
              <th>Mobile No</th>
              <th>Birthday</th>
              <th>Action</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
  </div>
</div>