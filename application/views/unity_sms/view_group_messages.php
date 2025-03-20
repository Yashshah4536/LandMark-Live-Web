<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <div class="box-header">
        <div class="col-md-10">
          <h3 class="box-title"></h3>
        </div>
        <div class="row">
          <div class="col-md-4">
            <label for="ddlVatani">Sender Id : </label>
            <?php if (count($data) > 0) echo $data[0]->sender_id; ?>
          </div>
          <div class="col-md-4">
            <label for="ddlVatani">PFC Group Name : </label>
            <?php if (count($data) > 0) echo $data[0]->group_name; ?>
          </div>
          <div class="col-md-4">
            <label for="ddlVatani">User : </label>
            <?php if (count($data) > 0) echo $data[0]->created_by_name; ?>
          </div>
        </div>
      </div>
      <div class="box-body">
        <table id="dt_unity_view_pfc_sms" width="100%" class="table table-bordered table-hover">
          <thead>
            <tr>
              <th>Group Name</th>
              <th>PFC No</th>
              <th>Mobile Numbers</th>
              <th>Message</th>
              <th>Sent Time</th>
            </tr>
          </thead>
          <tbody>
            <?php
            foreach ($data as $list) 
            {
            ?>
              <tr>
                <td><?php echo $list->group_name;?></td>
                <td><?php echo $list->pfc_no;?></td>
                <td><?php echo $list->mobile_numbers;?></td>
                <td><?php echo $list->message;?></td>
                <td><?php echo $list->sent_date;?></td>
              </tr>
            <?php
            }
            ?>
          </tbody>
        </table>
      </div>
      <div class="box-footer">
        <button type="button" id="btn_back" class="btn btn-primary" onclick="go_back()">Back</button>
      </div>
    </div>
  </div>
</div>
<script>
    function go_back()
    {
      history.go(-1);
    }
</script>
