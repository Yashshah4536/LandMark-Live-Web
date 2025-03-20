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
      </div>
      <div class="box-body">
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
    </div>
  </div>
</div>

