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
      <!-- /.box-header -->
      <div class="box-body">
        <div class="row">
          <div class="col-md-3">
            <label for="ddlCities">Registered Companies</label>
            <select class="form-control" id="ddlCities" name="ddlCities" onchange="get_report();">
              <option value="">Select Company</option>
              <?php
              foreach ($companies as $city)
              {
                  echo '<option value="' . $city->id . '">' . $city->name . '</option>';
              }
              ?>
            </select>
          </div>
          <div class="col-md-3 hide">
            <label for="ddlNative">Registered Natives</label>
            <select class="form-control" id="ddlNative" name="ddlNative" onchange="get_report();">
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
            <select class="form-control" id="ddlAges" name="ddlAges" onchange="get_report();">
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
            <select class="form-control" id="ddlGender" name="ddlGender" onchange="dt_registerd_recruiters();">
              <option value="">Select</option>
              <option value="0">Male</option>
              <option value="1">Female</option>
            </select>
          </div>
        </div>


      </div>
      <div class="box-body">
        <div class="row">
          <div class="col-md-3">
            <a class="btn btn-block btn-primary btn-flat" id="posted_jobs_report" >Export Posted Jobs</a>          
          </div>
        </div>
      </div>
      <div class="box-body">
        <div class="row">  
        </div>
        <table id="dt_posted_jobs" class="table table-bordered table-hover" width="100%">
          <thead>
            <tr>
              <th>id</th>
              <th>Company Name</th>
              <th>Employer Name</th>
              <th>Designation</th>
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