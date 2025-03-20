<style>
  tr.group,
  tr.group:hover {
    background-color: #ddd !important;
  }

  #dt_jobseeker p{
    display:none;
  }
</style>
<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <div class="box-header">
        <div class="col-md-10">
          <h3 class="box-title"></h3>
        </div> 
      </div>
      <div class="box-body">
        <div class="row">
          <div class="col-md-3">
            <label for="ddlSector">Sector</label>
            <select class="form-control" id="ddlSector" name="ddlSector" onchange="get_report();">
              <option value="">Select Sector</option>
              <?php
              $sectors = $sectors['data'];
              foreach ($sectors as $city)
              {
                  echo '<option value="' . $city->id . '">' . $city->name . '</option>';
              }
              ?>
            </select>
          </div>
          <div class="col-md-3 hide">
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
          <div class="col-md-3 hide">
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
          <div class="col-md-3 hide">
            <label for="ddlGender">Gender</label>
            <select class="form-control" id="ddlGender" name="ddlGender" onchange="dt_mobile_users();">
              <option value="">Select</option>
              <option value="0">Male</option>
              <option value="1">Female</option>
            </select>
          </div>
        </div>
      </div>
      <!-- /.box-header -->
      <div class="box-body">
        <div class="row">  
        </div>
        <table id="dt_recruiters" class="table table-bordered table-hover" width="100%">
          <thead>
            <tr>
              <th>id</th>
              <th>Company Name</th>
              <th>Employer Name</th>
              <th>Mobile No</th>
              <th>Sector Name</th>
              <th>Date of Application</th>
              <th>Action</th>
            </tr>
          </thead>
        </table>
      </div>
      <!-- /.box-body -->
    </div>
    <!-- /.box -->
  </div>
  <!-- /.col -->
</div>