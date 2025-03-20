<style type="text/css">
#dt_dharmshala_requests tbody td {
  vertical-align: top;
}  
</style>
<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <div class="box-header">
        <div class="row">
          <div class="col-md-4">
            <label for="ddlEvent">Event</label>
            <select class="form-control select2" id="ddlEvent" name="ddlEvent" onchange="get_rooms_capacity();get_dharmshala_requests();">
            <?php
            foreach ($events as $event)
            {
              echo '<option value = ' . $event->id . '>' . $event->title . '</option>';
            }
            ?>
            </select>
            <span class="help-block err" id="err_ddlEvent"></span>
          </div>
          <div class="col-md-3">
            <label for="ddlRooms">Rooms Capacity</label>
            <select class="form-control select2" id="ddlRooms" name="ddlRooms" onchange="get_dharmshala_requests();">
              <option value="" selected="selected">Select Room Capacity</option>
              <?php
              foreach ($rooms_capacity as $room_capacity)
              {
                echo '<option value = ' . $room_capacity->capacity . '>' . $room_capacity->capacity . '</option>';
              }
              ?>
            </select>
            <span class="help-block err" id="err_ddlEvent"></span>
          </div>
          <div class="col-md-3" style="margin-top: 25px;">
            <div class="btn-group">
              <a class="btn btn-block btn-success" data-toggle="modal" onclick="export_dharmshala_requests()"><i class="fa fa-file-excel-o"></i> Export Excel</a>
            </div>
            <div class="btn-group">
              <a class="btn btn-block btn-primary" data-toggle="modal" onclick="import_room_details()">Import Room Details</a>
            </div>
          </div>
          <div class="col-md-2" style="margin-top: 25px;float: right;">
            <div class="btn-group">
              <a class="btn btn-block btn-primary" data-toggle="modal" onclick="add_dharmshala_request()">Add New Request</a>
            </div>
          </div>
        </div>
      </div>
      <div class="box-body">
        <table id="dt_dharmshala_requests" class="table table-bordered table-hover">
          <thead>
            <tr>
              <th>id</th>
              <th>PFC No.</th>
              <th>PFC Members</th>
              <th>Total PFC Members</th>
              <th>Other PFC Nos.</th>
              <th>Other PFC Members</th>
              <th>Total Other PFC Members</th>
              <th>Selected Room Capacity</th>
              <th>Requested Date</th>
              <th>Dharmshala Name</th>
              <th>Room No.</th>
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
    </div>
  </div>
</div>
<?php include_once 'event_dharmshala_rooms.php'; ?>
