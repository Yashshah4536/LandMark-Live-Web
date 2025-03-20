<style type="text/css">
#dt_events tbody td {
  vertical-align: top;
}  
</style>
<div class="row">
  <div class="col-xs-12">
    <div class="box box-primary">
      <div class="box-header">
        <div class="row">
          <input type="hidden" id="event_id" name="event_id" value="<?php echo $details->id; ?>">
          <div class="col-md-4">
            <label>Title : </label> <?php echo $details->title; ?>
          </div>
          <div class="col-md-4">
            <label>Description : </label> <?php echo $details->description; ?>
          </div>
          <div class="col-md-4">
            <label>Organizer : </label> <?php echo $details->organizer; ?>
          </div>
        </div>
        <div class="row">
          <div class="col-md-4">
            <label>Groups : </label> <?php echo $details->groups_names; ?>
          </div>
          <div class="col-md-4">
            <label>Amount : </label> <?php if ($details->is_paid == 1) echo $details->amount . ' / ' . ($details->amount_type == 1 ? 'Family' : 'Member'); ?>
          </div>
          <div class="col-md-2">
            <label>Start Date : </label> <?php echo $details->sdate; ?>
          </div>
          <div class="col-md-2">
            <label>End Date : </label> <?php echo $details->edate; ?>
          </div>
        </div>
        <div class="row">
          <div class="col-md-6">
            <label>Address : </label> <?php echo $details->address; ?>
          </div>
          <div class="col-md-2">
            <label>City : </label> <?php echo $details->city; ?>
          </div>
          <div class="col-md-4">
            <label>Admin Volunteer : </label> <?php echo $details->admin_volunteer_name; ?>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12">
            <label>Volunteers : </label> <?php echo $details->volunteers_names; ?>
          </div>
        </div>
        <div class="row">
          <div class="col-md-4">
            <div class="btn-group">
              <a class="btn btn-block btn-primary" id="import_guests" data-id="<?php echo $details->id; ?>"><i class="fa fa-users i_link"  title="Import Guests"></i> Import Guests</a>
            </div>
            <div class="btn-group">
              <a class="btn btn-block btn-success" id="send_whatsapp" data-id="<?php echo $details->id; ?>" data-code="<?php echo $details->event_code; ?>" ><i class="fa fa-whatsapp i_link" title="Send Whatsapp"></i> Send Whatsapp</a>
            </div>
          </div>
          <div class="col-md-6">
          </div>
          <div class="col-md-2">
            <a href="<?php echo $details->image_file_path; ?>" target="_blank">
              <img src="<?php echo $details->image_file_path; ?>" width="50%">
            </a>
          </div>
        </div>
      </div>
      <div class="box-body">
        <ul class="nav nav-tabs">
          <li class="active"><a href="#members">Members</a></li>
          <li><a data-toggle="tab" href="#whatsapp">Messages</a></li>
          <li><a data-toggle="tab" href="#volunteers">Volunteers</a></li>
          <li><a data-toggle="tab" href="#payment_report">Payment Report</a></li>
          <li><a data-toggle="tab" href="#member_report">Member Report</a></li>
          <li><a data-toggle="tab" href="#view_sent_tickets">View Sent Tickets</a></li>
          <li><a data-toggle="tab" href="#cancel_application">Cancel Application</a></li>
          <li><a data-toggle="tab" href="#dharmshala">Dharmshala</a></li>
          <li><a data-toggle="tab" href="#dharmshala_requests">Dharmshala Requests</a></li>
        </ul>

        <div class="tab-content">
          <div id="members" class="tab-pane fade in active">
            <br/>
            <div class="row">
              <div class="col-md-3">
                <select class="form-control" id="ddlPayment" name="ddlPayment" onchange="get_event_members();">
                  <option value="" selected="selected">All</option>
                  <option value="1">Payment Received</option>
                  <option value="2">Payment Pending</option>
                  <option value="3">Cancelled</option>
                  <option value="4">Refunded</option>
                  <option value="5">Deleted</option>
                </select>
              </div>
              <div class="col-md-4">
                <div class="btn-group">
                  <a class="btn btn-block btn-primary" data-toggle="modal" onclick="export_members_excel()">Export Excel</a>
                </div>
              </div>
            </div>
            <br/>
            <table id="dt_event_members" class="table table-bordered table-hover">
              <thead>
                <tr>
                  <th>id</th>
                  <th>Action</th>
                  <th>Token Number</th>
                  <th>PFC No</th>
                  <th>Member Names</th>
                  <th>Total Members</th>
                  <th>Total Amount</th>
                  <th>Registered Date</th>
                  <th>Received Amount</th>
                  <th>Payment Received Date</th>
                  <th>Refund Amount</th>
                  <th>Refunded Date</th>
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
          <div id="whatsapp" class="tab-pane fade">
            <br/>
            <table id="dt_event_messages" class="table table-bordered table-hover">
              <thead>
                <tr>
                  <th>id</th>
                  <th>Message</th>
                  <th>Image File</th>
                  <th>Send To</th>
                  <th>Mobile Count</th>
                  <th>Mobile Numbers</th>
                  <th>Sent Date</th>
                  <th>Response</th>
                </tr>
              </thead>
            </table>
          </div>
          <div id="volunteers" class="tab-pane fade">
            <br/>
            <form method="post" class="form-horizontal" id="frm_event_volunteers" name="frm_event_volunteers" enctype="multipart/form-data" >
              <div class="row">
                <div class="col-md-12">
                  <label for="ddlVolunteers">Volunteers<span style="color:red;">*</span></label><br/>
                  <select class="form-control select2" id="ddlVolunteers" name="ddlVolunteers[]" multiple required style="width: 100%">
                  <?php
                  foreach ($volunteers as $volunteer)
                  {
                    $selected = '';
                    if (in_array($volunteer->id, $details->volunteer_array))
                      $selected = 'selected="selected"';

                    echo '<option value = ' . $volunteer->id . ' ' . $selected . '>' . $volunteer->name . '</option>';
                  }
                  ?>
                  </select>
                  <span class="help-block err" id="err_ddlVolunteers"></span>
                </div>
              </div>
              <br/>
              <div>
                <button type="submit" class="btn btn-primary">Save</button>
              </div>
            </form>
          </div>
          <div id="payment_report" class="tab-pane fade">
            <br/>
            <div class="row">
              <div class="col-md-4" id="div_ddlVolunteers">
                <label for="ddlVolunteers">Volunteer</label><br/>
                <select class="form-control select2" id="ddlVolunteer" name="ddlVolunteer" style="width: 100%;" onchange="get_payment_report();">
                  <option value="" selected="selected">Select Volunteer</option>
                  <?php
                  foreach ($event_volunteers as $volunteer)
                  {
                    echo '<option value = ' . $volunteer->id . '>' . $volunteer->name . '</option>';
                  }
                  ?>
                </select>
                <span class="help-block err" id="err_ddlVolunteers"></span>
              </div>
              <div class="col-md-4" id="div_ddlVolunteers">
                <label>Select Date</label>
                <input type="text" class="form-control datepicker" id="txtDate" name="txtDate" placeholder="Date" onchange="get_payment_report();">
              </div>
            </div>
            <br/>
              <table id="dt_payment_report" class="table table-bordered table-hover">
                <thead>
                  <tr>
                    <th>id</th>
                    <th>Volunteer Name</th>
                    <th>Token Number</th>
                    <th>PFC No</th>
                    <th>Member Names</th>
                    <th>Total Members</th>
                    <th>Total Amount</th>
                    <th>Registered Date</th>
                    <th>Payment Received Date</th>
                    <th>Refunded Amount</th>
                    <th>Refunded Date</th>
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
                  </tr>
                </tfoot>
              </table>
          </div>
          <div id="member_report" class="tab-pane fade">
            <br/>
            <div class="row">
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
              <div class="col-md-10" style="margin-top: 25px;">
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
              <div class="col-md-2" style="margin-top: 25px; float: right;">
                <div class="btn-group">
                  <a class="btn btn-block btn-success" data-toggle="modal" onclick="send_all_tickets()"><i class="fa fa-whatsapp"></i> Send All Tickets</a>
                </div>
              </div>
            </div>
            <br/>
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
          <div id="view_sent_tickets" class="tab-pane fade">
            <br/>
            <table id="dt_sent_tickets" class="table table-bordered table-hover">
              <thead>
                <tr>
                  <th>id</th>
                  <th>PFC No</th>
                  <th>Mobile No.</th>
                  <th>Total Members</th>
                  <th>Ticket</th>
                  <th>Ticket Sent</th>
                  <th>Sent Date</th>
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
                </tr>
              </tfoot>
            </table>
          </div>
          <div id="cancel_application" class="tab-pane fade">
            <br/>
            <form method="post" class="form-horizontal" id="frm_cancel_application" name="frm_cancel_application" enctype="multipart/form-data" >
              <div class="row">
                <div class="col-md-4" id="div_ddlPFCNo">
                  <label for="ddlPFCNo">PFC No</label><br/>
                  <select class="form-control select2" id="ddlPFCNo" name="ddlPFCNo" style="width: 100%;" onchange="get_event_pfc_members();">
                    <option value="" selected="selected">Select PFC No</option>
                    <?php
                    foreach ($event_pfc_numbers as $event_pfc_number)
                    {
                      echo '<option value = ' . $event_pfc_number->pfc_no . '>' . $event_pfc_number->pfc_no . '</option>';
                    }
                    ?>
                  </select>
                  <span class="help-block err" id="err_ddlPFCNo"></span>
                </div>
              </div>
              <div class="row">
                <div class="col-md-12" id="event_pfc_members">
                  
                </div>
              </div>
              <br/>
              <div>
                <button type="submit" class="btn btn-primary" id="btnSubmit" name="btnSubmit" disabled>Submit</button>
              </div>
            </form>
          </div>
          <div id="dharmshala" class="tab-pane fade">
            <br/>
            <div class="row">
              <div class="col-md-10">
              </div>
              <div class="col-md-2" style="float: right;">
                <div class="btn-group">
                  <a class="btn btn-block btn-primary" data-toggle="modal" id="add_dharmshala">Add New <i class="fa fa-plus"></i></a>
                </div>
              </div> 
            </div>
            <br/>
            <table id="dt_event_dharmshala" class="table table-bordered table-hover">
              <thead>
                <tr>
                  <th>id</th>
                  <th>Event</th>
                  <th>Name</th>
                  <th>Address</th>
                  <th>City</th>
                  <th>Mobile No.</th>
                  <th>Room Details (Capacity - Total Rooms)</th>
                  <th>Action</th>
                </tr>
              </thead>
              </tfoot>
            </table>
          </div>
          <div id="dharmshala_requests" class="tab-pane fade">
            <br/>
            <div class="row">
              <div class="col-md-3">
                <label for="ddlRooms">Rooms Capacity</label>
                <select class="form-control" id="ddlRooms" name="ddlRooms" onchange="get_dharmshala_requests();">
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
            <br/>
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
  </div>
</div>
<?php include_once 'event_guests.php'; ?>
<?php include_once 'send_whatsapp.php'; ?>
<?php include_once 'event_train_details.php'; ?>
<?php include_once 'event_assign_train.php'; ?>
<?php include_once 'send_all_tickets.php'; ?>
<?php include_once 'send_ticket.php'; ?>
<?php include_once 'resend_ticket.php'; ?>
<?php include_once 'event_dharmshala_rooms.php'; ?>
<?php include_once 'add_dharmshala.php'; ?>
<script>
  $('#ddlVolunteers').select2();
</script>
