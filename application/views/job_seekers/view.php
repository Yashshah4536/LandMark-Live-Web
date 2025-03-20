<style>
  .input-group-addon{padding: 6px 10px;}
  .news_active {   font-weight: bold;
                   border-block-end: 1px solid;
                   padding: 10px; }
  </style> 

  <div class="row" >
  <div class="col-md-12">
    <form method="post" class="form-horizontal" id="frm_user" name="frm_user" action="<?php echo SITE_URL ?>job_seeker/manage" enctype="multipart/form-data" >
      <div class="box box-primary">
        <div class="box-body">
          <div class="row">
            <!-- Staff Information -->
            <div class="col-md-12">
              <div class="box-header with-border">

                <h3 class="box-title">Job Seeker Information</h3>
              </div>
              <div class="box-body">
                <div class="row">
                  <div class="col-md-4" id="div_txtName">
                    <label for="txtName">Name<span style="color:red;">*</span></label>
                    <input type="text" class="form-control" id="txtName" readonly name="txtName" placeholder="Name" value="<?php echo $data->name; ?>">
                    <span class="help-block err" id="err_txtName"></span>
                  </div>
                  <div class="col-md-1" id="div_txtName">
                    <label for="txtName">Gender<span style="color:red;">*</span></label>
                    <input type="text" class="form-control" id="txtName" readonly name="txtName" placeholder="Name" value="<?php echo $data->gender; ?>">
                    <span class="help-block err" id="err_txtName"></span>
                  </div>

                  <div class="col-md-2" id="div_txtBirthday">
                    <label for="txtBirthday">Birthday</label>
                    <input type="text" class="form-control datepicker" readonly id="txtBirthday" name="txtBirthday" placeholder="Birthday" value="<?php echo $data->birthday; ?>">
                    <span class="help-block err" id="err_txtBirthday"></span>
                  </div>
                  <div class="col-md-2">
                    <label for="txtBirthday">Profile Picture</label>
                    <img src ="<?php echo $data->profile_pic_url; ?>" width="100px;"/>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-6" id="div_txtUsername">
                    <label for="txtUsername">Address</label>
                    <textarea class="form-control" readonly><?php echo $data->address; ?></textarea>
                  </div>
                  <div class="col-md-6" id="div_txtUsername">
                    <label for="txtUsername">Education Details</label>
                    <textarea class="form-control" readonly><?php echo $data->edu_details; ?></textarea>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-3" id="div_txtMobile">
                    <label for="txtMobile">Land line No</label>
                    <input type="text" class="form-control" readonly  id="txtMobile"name="txtMobile" placeholder="Mobile No" value="<?php echo $data->landline_no; ?>" onblur="input_require($('#txtMobile'), 'Mobile no cannot be empty');validation_mobile($('#txtMobile'), 'Please enter valid mobile number');">
                    <span class="help-block err" id="err_txtMobile"></span>
                  </div>
                  <div class="col-md-3" id="div_txtMobile">
                    <label for="txtMobile">Mobile No</label>
                    <input type="text" class="form-control" readonly id="txtMobile"name="txtMobile" placeholder="Mobile No" value="<?php echo $data->mobile_no; ?>" onblur="input_require($('#txtMobile'), 'Mobile no cannot be empty');validation_mobile($('#txtMobile'), 'Please enter valid mobile number');">
                    <span class="help-block err" id="err_txtMobile"></span>
                  </div>
                  <div class="col-md-3" id="div_txtEmail">
                    <label for="txtEmail">Email</label>
                    <input type="text" class="form-control" readonly  id="txtEmail" name="txtEmail" placeholder="Email" value="<?php echo $data->email; ?>" onblur="input_require($('#txtEmail'), 'Email cannot be empty');validate_email($('#txtEmail'), 'Please enter valid email');">
                    <span class="help-block err" id="err_txtEmail"></span>
                  </div>
                  <div class="col-md-3" id="div_txtEmail">
                    <label for="txtEmail">Language</label>
                    <select class="form-control select2" multiple disabled="true">
                      <option value="0">Select Language</option>
                      <?php
                      $languages = $languages['data'];
                      foreach ($languages as $language)
                      {
                          if (strpos($data->languages, $language->name) !== false)
                          {
                              echo '<option value = ' . $language->id . ' selected>' . $language->name . '</option>';
                          }
                          else
                          {
                              echo '<option value = ' . $language->id . '>' . $language->name . '</option>';
                          }
                      }
                      ?>
                    </select>
                  </div>
                </div>
              </div> 
            </div>
          </div>  
          <div class="row">
            <!-- Staff Information -->
            <div class="col-md-12">
              <div class="box-header with-border">
                <h3 class="box-title">Professional Details</h3>
              </div>
              <div class="box-body">

                <div class="row">
                  <div class="col-md-3" id="div_txtMobile">
                    <label for="txtMobile">Sector</label>
                    <select class="form-control select2" disabled="true">
                      <option value="0">Select Sector</option>
                      <?php
                      $sectors = $sectors['data'];
                      foreach ($sectors as $sector)
                      {
                          if ($sector->id == $data->sector_id)
                          {
                              echo '<option value = ' . $sector->id . ' selected>' . $sector->name . '</option>';
                          }
                          else
                          {
                              echo '<option value = ' . $sector->id . '>' . $sector->name . '</option>';
                          }
                      }
                      ?>
                    </select>
                  </div>
                  <div class="col-md-3" id="div_txtMobile">
                    <label for="txtMobile">Experience</label>
                    <select class="form-control select2" disabled="true">
                      <option value="0">Select Experience</option>
                      <?php
                      $experiences = $experiences['data'];
                      foreach ($experiences as $experience)
                      {
                          echo '<option value = ' . $experience->id . '>' . $experience->name . '</option>';
                      }
                      ?>
                    </select>
                  </div>
                  <div class="col-md-3" id="div_txtEmail">
                    <label for="txtEmail">Soft Skills</label>
                    <select class="form-control select2" multiple disabled="true">
                      <option value="0">Select Skills</option>
                      <?php
                      $skills = $skills['data'];
                      foreach ($skills as $skill)
                      {
                          if (strpos($data->skills, $skill->name) !== false)
                          {
                              echo '<option value = ' . $skill->id . ' selected>' . $skill->name . '</option>';
                          }
                          else
                          {
                              echo '<option value = ' . $skill->id . '>' . $skill->name . '</option>';
                          }
                      }
                      ?>
                    </select>
                  </div>
                  <div class="col-md-3" id="div_txtEmail">
                    <label for="txtEmail">Core Competance</label>
                    <input type="text" readonly class="form-control" id="txtEmail" name="txtEmail" placeholder="Email" value="<?php echo $data->core_competence; ?>" onblur="input_require($('#txtEmail'), 'Email cannot be empty');validate_email($('#txtEmail'), 'Please enter valid email');">
                    <span class="help-block err" id="err_txtEmail"></span>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-3" id="div_txtMobile">
                    <label for="txtMobile">Company Name</label>
                    <input type="text" readonly class="form-control" id="txtMobile"name="txtMobile" placeholder="Mobile No" value="<?php echo $data->company_name; ?>" onblur="input_require($('#txtMobile'), 'Mobile no cannot be empty');validation_mobile($('#txtMobile'), 'Please enter valid mobile number');">
                    <span class="help-block err" id="err_txtMobile"></span>
                  </div>
                  <div class="col-md-3" id="div_txtMobile">
                    <label for="txtMobile">Designation</label>
                    <input type="text"  readonly class="form-control" id="txtMobile"name="txtMobile" placeholder="Mobile No" value="<?php echo $data->designation; ?>" onblur="input_require($('#txtMobile'), 'Mobile no cannot be empty');validation_mobile($('#txtMobile'), 'Please enter valid mobile number');">
                    <span class="help-block err" id="err_txtMobile"></span>
                  </div>
                  <div class="col-md-3" id="div_txtEmail">
                    <label for="txtEmail">From</label>
                    <input type="text" readonly class="form-control" id="txtEmail" name="txtEmail" placeholder="Email" value="<?php echo $data->exp_from; ?>" onblur="input_require($('#txtEmail'), 'Email cannot be empty');validate_email($('#txtEmail'), 'Please enter valid email');">
                    <span class="help-block err" id="err_txtEmail"></span>
                  </div>
                  <div class="col-md-3" id="div_txtEmail">
                    <label for="txtEmail">To</label>
                    <input type="text"readonly  class="form-control" id="txtEmail" name="txtEmail" placeholder="Email" value="<?php echo $data->exp_to; ?>" onblur="input_require($('#txtEmail'), 'Email cannot be empty');validate_email($('#txtEmail'), 'Please enter valid email');">
                    <span class="help-block err" id="err_txtEmail"></span>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-6" id="div_txtUsername">
                    <label for="txtUsername">Profile Summary</label>
                    <textarea class="form-control" readonly ><?php echo $data->profile; ?></textarea>
                  </div>
                  <div class="col-md-6" id="div_txtUsername">
                    <label for="txtUsername">Job Profile</label>
                    <textarea class="form-control" readonly ><?php echo $data->job_profile; ?></textarea>
                  </div>
                </div>
              </div> 
            </div>
          </div>   
        </div>
        <input type="hidden" id="txt_id" name="txt_id" value="<?php echo $data->job_profile_id; ?>" />
        <div class="box-footer">
          <button type="button" id="btn_back" class="btn btn-primary" onclick="back_click()">Back</button>
        </div>
      </div>      
    </form>
  </div>
  <!-- /.box -->
</div>
<!-- /.col -->
</div>


<script>

    function back_click()
    {
      window.location = SITE_URL + "job_seeker";
    }

</script>