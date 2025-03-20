<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <div class="box-header">
        <div class="col-md-10">
          <h3 class="box-title"></h3>
        </div>
        <div class="col-md-2">
          <div class="btn-group">
           <!-- <a class="btn btn-block btn-primary" data-toggle="modal" href="<?php echo SITE_URL ?>user/add" onclick="clear_data()">Add New <i class="fa fa-plus"></i></a>-->
          </div>
        </div> 
      </div>
      <div class="box-body">
        <div class="row">
          <div class="col-md-3">
            <label for="ddlCities">Registered Cities</label>
            <select class="form-control" id="ddlCities" name="ddlCities" onchange="dt_mobile_users();">
              <option value="">Select City</option>
              <?php
              foreach ($cities as $city)
              {
                  echo '<option value="' . $city->name . '">' . $city->name . '</option>';
              }
              ?>
            </select>
          </div>
          <div class="col-md-3">
            <label for="ddlNative">Registered Natives</label>
            <select class="form-control" id="ddlNative" name="ddlNative" onchange="dt_mobile_users();">
              <option value="">Select Native Place</option>
              <?php
              foreach ($natives as $native)
              {
                  echo '<option value="' . $native->name . '">' . $native->name . '</option>';
              }
              ?>
            </select>
          </div>
          <div class="col-md-3">
            <label for="ddlAges">Registered Age groups</label>
            <select class="form-control" id="ddlAges" name="ddlAges" onchange="dt_mobile_users();">
              <option value="">Select Age Group</option>
              <?php
              foreach ($age_groups as $age)
              {
                  echo '<option value="' . $age->name . '">' . $age->name . '</option>';
              }
              ?>
            </select>
          </div>
          <div class="col-md-3">
            <label for="ddlGender">Gender</label>
            <select class="form-control" id="ddlGender" name="ddlGender" onchange="dt_mobile_users();">
              <option value="">Select</option>
              <option value="0">Male</option>
              <option value="1">Female</option>
            </select>
          </div>
        </div>
      </div>
      <div class="box-body">
        <table id="dt_registerd_recruiters" class="table table-bordered table-hover" width="100%">
          <thead>
            <tr>
              <th>id</th>
              <th>Mobile Number</th>
              <th>Email</th>
              <th>City</th>
              <th>Native</th>
              <th>Gender</th>
              <th>Age Group</th>
              <th>Type</th>
              <th>Last Login Date</th>
              <th>Action</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
  </div>
</div>