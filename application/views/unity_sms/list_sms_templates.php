<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <div class="box-header">
        <div class="col-md-10">
          <h3 class="box-title"></h3>
        </div>
        <div class="col-md-2">
          <div class="btn-group">
            <a class="btn btn-block btn-primary" data-toggle="modal" href="<?php echo SITE_URL ?>unity_sms/add_sms_template" onclick="clear_data()">Add New <i class="fa fa-plus"></i></a>
          </div>
        </div> 
      </div>
      <div class="box-body">
        <table id="dt_unity_sms_templates" width="100%" class="table table-bordered table-hover">
          <thead>
            <tr>
              <th>id</th>
              <th>Sender Id</th>
              <th>Template Id</th>
              <th>Template Name</th>
              <th>Template</th>
              <th>Created By</th>
              <th>Created Date</th>
              <th>Action</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
  </div>
</div>