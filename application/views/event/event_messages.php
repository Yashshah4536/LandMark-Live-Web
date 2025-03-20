<style type="text/css">
#dt_event_messages tbody td {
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
          <div class="col-md-8">
            <label>Address : </label> <?php echo $details->address; ?>
          </div>
          <div class="col-md-4">
            <label>City : </label> <?php echo $details->city; ?>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12">
            <label>Volunteers : </label> <?php echo $details->volunteers_names; ?>
          </div>
        </div>
      </div>
      <div class="box-body">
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
    </div>
  </div>
</div>

