<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <div class="box-body">
        <form method="post" class="form-horizontal" id="frm_darshika" name="frm_darshika" action="<?php echo SITE_URL ?>social/directory/search/result" enctype="multipart/form-data" >
          <div class="row">
            <div class="col-md-3">
              <label for="ddlFirstName">First Name</label>
              <select class="form-control select2" id="ddlFirstName" name="ddlFirstName" onchange="get_directory_data();">
              <option value="" selected="selected"></option>
              <?php
              foreach ($first_names as $first_name)
              {
                  echo '<option value = ' . $first_name->id . '>' . $first_name->name . '</option>';
              }
              ?>
              </select>
            </div>
            <div class="col-md-3">
              <label for="ddlMiddleName">Middle Name</label>
              <select class="form-control select2" id="ddlMiddleName" name="ddlMiddleName" onchange="get_directory_data();">
              <option value="" selected="selected"></option>
              <?php
              foreach ($middle_names as $middle_name)
              {
                  echo '<option value = ' . $middle_name->id . '>' . $middle_name->name . '</option>';
              }
              ?>
              </select>
            </div>
            <div class="col-md-3">
              <label for="ddlFamilySurname">Family Surname</label>
              <select class="form-control select2" id="ddlFamilySurname" name="ddlFamilySurname" onchange="get_directory_data();">
              <option value="" selected="selected"></option>
              <?php
              foreach ($family_surnames as $family_surname)
              {
                  echo '<option value = ' . $family_surname->id . '>' . $family_surname->name . '</option>';
              }
              ?>
            </select>
            </div>
            <div class="col-md-3">
              <label for="ddlGender">Gender</label>
              <select class="form-control select2" id="ddlGender" name="ddlGender">
                <option value="" selected="selected"></option>
                <option value = 'M'>Male</option>
                <option value = 'F'>Female</option>
              </select>
            </div>
          </div>
          <br/>
          <div class="row">
            <div class="col-md-3">
              <label for="txtMobileNo">Enter Mobile Number</label>
              <input type="text" class="form-control" id="txtMobileNo" name="txtMobileNo">
            </div>
            <div class="col-md-3">
              <label for="ddlCountry">Country</label>
              <select class="form-control select2" id="ddlCountry" name="ddlCountry" onchange="get_directory_data();">
              <option value="" selected="selected"></option>
              <?php
              foreach ($countries as $country)
              {
                  echo '<option value = ' . $country->id . '>' . $country->name . '</option>';
              }
              ?>
              </select>
            </div>
            <div class="col-md-3">
              <label for="ddlCity">City</label>
              <select class="form-control select2" id="ddlCity" name="ddlCity" onchange="get_directory_data();">
              <option value="" selected="selected"></option>
              <?php
              foreach ($cities as $city)
              {
                  echo '<option value = ' . $city->id . '>' . $city->name . '</option>';
              }
              ?>
              </select>
            </div>
            <div class="col-md-3">
              <label for="ddlSubCity">Sub City</label>
              <select class="form-control select2" id="ddlSubCity" name="ddlSubCity" onchange="get_directory_data();">
              <option value="" selected="selected"></option>
              <?php
              foreach ($sub_cities as $sub_city)
              {
                  echo '<option value = ' . $sub_city->id . '>' . $sub_city->name . '</option>';
              }
              ?>
              </select>
            </div>
          </div>
          <br/>
          <div class="row">
            <div class="col-md-2">
              <button type="submit" class="btn btn-primary">Search Member</button>
              <button type="button" class="btn btn-primary" onclick="get_directory_all_data();">Reset</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
