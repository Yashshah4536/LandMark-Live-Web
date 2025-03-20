<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <div class="box-header">
        <div class="col-md-10">
          <h3 class="box-title"></h3>
        </div>
        <div class="row">
          <div class="col-md-3" id="div_ddlUser">
            <label for="ddlVatani">Select User</label>
            <select class="form-control" id="ddlUser" onchange="get_scheduled_pfc_sms();">
            <option value="" selected="selected">Select User</option>
            <?php
            foreach ($users as $user)
            {
                echo '<option value = ' . $user->id . '>' . $user->name . '</option>';
            }
            ?>
            </select>
          </div>
          <div class="col-md-3" id="div_ddlSender">
            <label for="ddlVatani">Select Sender</label>
            <select class="form-control" id="ddlSender" onchange="get_scheduled_pfc_sms();">
            <option value="" selected="selected">Select Sender</option>
            <?php
            foreach ($sms_senders as $sms_sender)
            {
                echo '<option value = "' . $sms_sender->id . '">' . $sms_sender->sender_id . '</option>';
            }
            ?>
            </select>
          </div>
          <div class="col-md-3" id="div_txtFromScheduledDate">
            <label for="ddlVatani">From Scheduled Date</label>
            <input type="text" class="form-control datepicker" id="txtFromScheduledDate" name="txtFromScheduledDate" placeholder="From Scheduled Date">
          </div>
          <div class="col-md-3" id="div_txtToScheduledDate">
            <label for="ddlVatani">To Scheduled Date</label>
            <input type="text" class="form-control datepicker" id="txtToScheduledDate" name="txtToScheduledDate" placeholder="To Scheduled Date" onchange="get_scheduled_pfc_sms();">
          </div>
        </div>
      </div>
      <div class="box-body">
        <table id="dt_unity_scheduled_pfc_sms" width="100%" class="table table-bordered table-hover">
          <thead>
            <tr>
              <th>id</th>
              <th>User</th>
              <th>Sender Id</th>
              <th>Group Name</th>
              <th>PFC Numbers</th>
              <th>Message</th>
              <th>SMS Count</th>
              <th>Created On</th>
              <th>Scheduled At</th>
              <th>Response</th>
              <th>Sent Time</th>
              <th>Action</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
  </div>
</div>