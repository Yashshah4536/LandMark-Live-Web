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
            <select class="form-control" id="ddlUser" onchange="get_sent_pfc_sms();">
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
            <select class="form-control" id="ddlSender" onchange="get_sent_pfc_sms();">
            <option value="" selected="selected">Select Sender</option>
            <?php
            foreach ($sms_senders as $sms_sender)
            {
                echo '<option value = "' . $sms_sender->id . '">' . $sms_sender->sender_id . '</option>';
            }
            ?>
            </select>
          </div>
          <div class="col-md-3" id="div_txtFromCreatedDate">
            <label for="ddlVatani">From Created Date</label>
            <input type="text" class="form-control datepicker" id="txtFromCreatedDate" name="txtFromCreatedDate" placeholder="From Created Date">
          </div>
          <div class="col-md-3" id="div_txtToCreatedDate">
            <label for="ddlVatani">To Created Date</label>
            <input type="text" class="form-control datepicker" id="txtToCreatedDate" name="txtToCreatedDate" placeholder="To Created Date" onchange="get_sent_pfc_sms();">
          </div>
        </div>
      </div>
      <div class="box-body">
        <table id="dt_unity_sent_pfc_sms" width="100%" class="table table-bordered table-hover">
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
              <th>Response</th>
              <th>Sent Time</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
  </div>
</div>