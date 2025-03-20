<style type="text/css">
#dt_member_report tbody td {
  vertical-align: top;
}  
</style>
<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <div class="box-header">
        <div class="row">
          <div class="col-md-4" id="div_ddlEvent">
            <label for="ddlEvent">Event</label>
            <select class="form-control select2" id="ddlEvent" name="ddlEvent" onchange="get_member_report();">
              <option value="" selected="selected">Select Event</option>
            <?php
            foreach ($events as $event)
            {
              echo '<option value = ' . $event->id . '>' . $event->title . '</option>';
            }
            ?>
            </select>
            <span class="help-block err" id="err_ddlEvent"></span>
          </div>
          <div class="col-md-2" id="div_ddlMemberType">
            <label for="ddlMemberType">Member Type</label>
            <select class="form-control" id="ddlMemberType" name="ddlMemberType" onchange="get_member_report();">
              <option value="" selected="selected">All</option>
              <option value="2">Guests</option>
              <option value="1">Confirmed</option>
              <option value="0">Waiting</option>
            </select>
            <span class="help-block err" id="err_ddlMemberType"></span>
          </div>
          <div class="col-md-2" id="div_ddlTrainType">
            <label for="ddlTrainType">Train Tickets</label>
            <select class="form-control" id="ddlTrainType" name="ddlTrainType" onchange="get_member_report();">
              <option value="" selected="selected">All</option>
              <option value="1">Assigned</option>
              <option value="0">Not Assigned</option>
            </select>
            <span class="help-block err" id="err_ddlTrainType"></span>
          </div>
          <div class="col-md-2" id="div_ddlRequested">
            <label for="ddlRequested">Dharmshala</label>
            <select class="form-control" id="ddlRequested" name="ddlRequested" onchange="get_member_report();">
              <option value="-1" selected="selected">All</option>
              <option value="1">Requested</option>
              <option value="0">Not Requested</option>
            </select>
            <span class="help-block err" id="err_ddlRequested"></span>
          </div>
        </div>
        <div class="row">
          <div class="col-md-6" style="margin-top: 25px;">
            <div class="btn-group">
              <a class="btn btn-block btn-success" data-toggle="modal" onclick="export_excel()"><i class="fa fa-file-excel-o"></i> Export Excel</a>
            </div>
            <div class="btn-group">
              <a class="btn btn-block btn-success" data-toggle="modal" onclick="export_railway_file()"><i class="fa fa-file-excel-o"></i> Export Railway File</a>
            </div>
            <div class="btn-group">
              <a class="btn btn-block btn-primary" data-toggle="modal" onclick="import_train_details()"><i class="fa fa-file"></i> Import Train Details</a>
            </div>
            <div class="btn-group">
              <a class="btn btn-block btn-primary" data-toggle="modal" onclick="import_bus_details()"><i class="fa fa-file"></i> Import Bus Details</a>
            </div>
          </div>
          <div class="col-md-3" style="margin-top: 25px; float: right;">
            <div class="btn-group">
              <a class="btn btn-block btn-success" data-toggle="modal" onclick="send_all_tickets()"><i class="fa fa-whatsapp"></i> Send All Tickets</a>
            </div>
            <div class="btn-group">
              <a class="btn btn-block btn-primary" data-toggle="modal" onclick="view_tickets()"><i class="fa fa-eye"></i> View Sent Tickets</a>
            </div>
          </div>
        </div>
      </div>
      <div class="box-body">
        <table id="dt_member_report" class="table table-bordered table-hover">
          <thead>
            <tr>
              <th>id</th>
              <th>PFC No</th>
              <th>Registration Code</th>
              <th>Member Name</th>
              <th>Gender</th>
              <th>Age</th>
              <th>Mobile No.</th>
              <th>Departure<br/>(Train No./Train Name<br/>Coach No./Seat No./PNR No./City/Time)</th>
              <th>Arrival<br/>(Train No./Train Name<br/>Coach No./Seat No./PNR No./City/Time)</th>
              <th>Departure Bus No.</th>
              <th>Arrival Bus No.</th>
              <th>Dharmshala Name</th>
              <th>Room No.</th>
              <th>Action</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
  </div>
</div>
<?php include_once 'event_train_details.php'; ?>
<?php include_once 'event_assign_train.php'; ?>
<?php include_once 'send_all_tickets.php'; ?>
<?php include_once 'send_ticket.php'; ?>
