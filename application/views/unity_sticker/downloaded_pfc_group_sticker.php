<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <div class="box-header">
        <div class="col-md-10">
          <h3 class="box-title"></h3>
        </div>
        <div class="row">
          <div class="col-md-3" id="div_ddlUser">
            <label for="ddlUser">Select User</label>
            <select class="form-control" id="ddlUser" onchange="get_downloaded_pfc_group_sticker();">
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
            <label for="ddlPFCGroup">Select PFC Group Name</label>
            <select class="form-control" id="ddlPFCGroup" onchange="get_downloaded_pfc_group_sticker();">
            <option value="" selected="selected">Select PFC Group Name</option>
            <?php
            foreach ($pfc_groups as $pfc_group)
            {
                echo '<option value = ' . $pfc_group->id . '>' . $pfc_group->group_name . '</option>';
            }
            ?>
            </select>
          </div>
          <div class="col-md-3" id="div_txtFromCreatedDate">
            <label for="txtFromCreatedDate">From Created Date</label>
            <input type="text" class="form-control datepicker" id="txtFromCreatedDate" name="txtFromCreatedDate" placeholder="From Created Date">
          </div>
          <div class="col-md-3" id="div_txtToCreatedDate">
            <label for="txtToCreatedDate">To Created Date</label>
            <input type="text" class="form-control datepicker" id="txtToCreatedDate" name="txtToCreatedDate" placeholder="To Created Date" onchange="get_downloaded_pfc_group_sticker();">
          </div>
        </div>
      </div>
      <div class="box-body">
        <table id="dt_downloaded_pfc_group_sticker" width="100%" class="table table-bordered table-hover">
          <thead>
            <tr>
              <th>id</th>
              <th>User</th>
              <th>PFC Group Name</th>
              <th>Created On</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
  </div>
</div>