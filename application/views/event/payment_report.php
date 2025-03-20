<style type="text/css">
#dt_event_members tbody td {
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
            <select class="form-control select2" id="ddlEvent" name="ddlEvent" onchange="get_event_payment_volunteers();get_payment_report();">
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
          <div class="col-md-4" id="div_ddlVolunteers">
            <label for="ddlVolunteers">Volunteer</label>
            <select class="form-control select2" id="ddlVolunteer" name="ddlVolunteer" onchange="get_payment_report();">
              <option value="" selected="selected">Select Volunteer</option>
            </select>
            <span class="help-block err" id="err_ddlVolunteers"></span>
          </div>
          <div class="col-md-4" id="div_ddlVolunteers">
            <label>Select Date</label>
            <input type="text" class="form-control datepicker" id="txtDate" name="txtDate" placeholder="Date" onchange="get_payment_report();">
          </div>
        </div>
      </div>
      <div class="box-body">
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
    </div>
  </div>
</div>

