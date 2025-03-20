<style type="text/css">
#dt_events tbody td {
  vertical-align: top;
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
              <a class="btn btn-block btn-primary" data-toggle="modal" href="<?php echo SITE_URL ?>event/add_event" onclick="clear_data()">Add New <i class="fa fa-plus"></i></a>
            </div>
          </div> 
      </div>
      <div class="box-body">
        <table id="dt_events" class="table table-bordered table-hover">
          <thead>
            <tr>
              <th>id</th>
              <th>Action</th>
              <th>Title</th>
              <th>Address</th>
              <th>City</th>
              <th>Start Date</th>
              <th>End Date</th>
              <th>Groups</th>
              <th>Admin Volunteer</th>
              <th>Volunteers</th>
              <th>Organizer</th>
              <th>Image</th>
              <th>Paid Amount</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
  </div>
</div>
<?php include_once 'event_guests.php'; ?>
<?php include_once 'send_whatsapp.php'; ?>
