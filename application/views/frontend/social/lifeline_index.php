<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <div class="box-body">
        <form method="post" class="form-horizontal" id="frm_darshika" name="frm_darshika" action="<?php echo SITE_URL ?>social/lifeline/search/result" enctype="multipart/form-data" >
          <div class="row">
            <div class="col-md-3">
              <label for="ddlBloodGroup">Blood Group</label>
              <select class="form-control select2" id="ddlBloodGroup" name="ddlBloodGroup">
              <option value="" selected="selected"></option>
              <?php
              foreach ($blood_groups as $blood_group)
              {
                  echo '<option value = ' . $blood_group . '>' . $blood_group . '</option>';
              }
              ?>
              </select>
            </div>
            <div class="col-md-3">
              <label for="ddlFamilySurname">Family Surname</label>
              <select class="form-control select2" id="ddlFamilySurname" name="ddlFamilySurname" onchange="get_lifeline_data();">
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
              <label for="ddlVatani">Vatani</label>
              <select class="form-control select2" id="ddlVatani" name="ddlVatani" onchange="get_lifeline_data();">
              <option value="" selected="selected"></option>
              <?php
              foreach ($vatanis as $vatani)
              {
                  echo '<option value = ' . $vatani->id . '>' . $vatani->name . '</option>';
              }
              ?>
              </select>
            </div>
          </div>
          <br/>
          <div class="row">
            <div class="col-md-3">
              <label for="txtMinimumAge">Enter Minimum Age</label>
              <input type="text" class="form-control" id="txtMinimumAge" name="txtMinimumAge">
            </div>
            <div class="col-md-3">
              <label for="txtMaximumAge">Enter Maximum Age</label>
              <input type="text" class="form-control" id="txtMaximumAge" name="txtMaximumAge">
            </div>
          </div>
          <br/>
          <div class="row">
            <div class="col-md-3">
              <label for="ddlCountry">Country</label>
              <select class="form-control select2" id="ddlCountry" name="ddlCountry" onchange="get_lifeline_data();">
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
              <select class="form-control select2" id="ddlCity" name="ddlCity" onchange="get_lifeline_data();">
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
              <select class="form-control select2" id="ddlSubCity" name="ddlSubCity" onchange="get_lifeline_data();">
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
              <button type="button" class="btn btn-primary" onclick="get_lifeline_all_data();">Reset</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
