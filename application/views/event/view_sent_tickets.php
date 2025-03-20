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
      </div>
      <div class="box-body">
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
    </div>
  </div>
</div>
<?php include_once 'resend_ticket.php'; ?>
