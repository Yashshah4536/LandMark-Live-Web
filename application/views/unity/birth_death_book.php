<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <div class="box-header">
        <div class="col-md-10">
          <h3 class="box-title"></h3>
        </div>
        <div class="row">
          <div class="col-md-3" id="div_ddlUser">
            <select class="form-control" id="ddlType" onchange="get_birth_death_data();">
              <option value="0" selected="selected">Birth</option>
              <option value="1">Death</option>
            </select>
          </div>
          <div class="col-md-3" id="div_txtFromCreatedDate">
            <input type="text" class="form-control datemonth" id="txtDate" name="txtDate" placeholder="Select Date" value="<?php echo date("d/m", now()); ?>">
          </div>
        </div>
      </div>
      <div class="box-body">
        <table id="dt_bith_death_book" width="100%" class="table table-bordered table-hover">
          <thead>
            <tr>
              <th>id</th>
              <th>First Name</th>
              <th>Middle Name</th>
              <th>Family Surname</th>
              <th>Birth Date</th>
              <th>Age</th>
              <th>Vatani</th>
              <th>City</th>
              <th>Mobile No</th>
              <th>PFC</th>
              <th>Expired Date</th>
              <th>Active</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
  </div>
</div>
