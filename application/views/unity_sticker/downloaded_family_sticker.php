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
            <select class="form-control" id="ddlUser" name="ddlUser" onchange="get_downloaded_family_sticker();">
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
            <label for="ddlGroup">Select Family Group<span style="color:red;">*</span></label>
            <select class="form-control" id="ddlGroup" name="ddlGroup" onchange="get_downloaded_family_sticker();">
            <option value="">Select Family Group</option>
            <option value="All">All</option>
            <?php
            foreach ($groups as $group)
            {
                echo '<option value = ' . $group->group_name . '>' . str_pad($group->id, 2,'0', STR_PAD_LEFT) . $group->group_name . '</option>';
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
            <input type="text" class="form-control datepicker" id="txtToCreatedDate" name="txtToCreatedDate" placeholder="To Created Date" onchange="get_downloaded_family_sticker();">
          </div>
        </div>
      </div>
      <div class="box-body">
        <table id="dt_downloaded_family_sticker" width="100%" class="table table-bordered table-hover">
          <thead>
            <tr>
              <th>id</th>
              <th>User</th>
              <th>Group Name</th>
              <th>Created On</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
  </div>
</div>