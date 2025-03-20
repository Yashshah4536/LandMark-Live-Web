<style>
  .input-group-addon{padding: 6px 10px;}
  .news_active {   font-weight: bold;
                   border-block-end: 1px solid;
                   padding: 10px; }

  .field-icon {
    float: right;
    margin-left: -25px;
    margin-top: -25px;
    position: relative;
    z-index: 2;
    padding-right: 25px;
  }
</style>

<div class="row" >
  <div class="col-md-12">
    <form method="post" class="form-horizontal" id="frm_user" name="frm_user" action="<?php echo SITE_URL ?>recruiter/manage" enctype="multipart/form-data" >
      <div class="box box-primary">
        <div class="box-body">
          <div class="row">
            <!-- Staff Information -->
            <div class="col-md-12">
              <div class="box-header with-border">

                <h3 class="box-title">Recruiter Information</h3>
              </div>
              <div class="box-body">
                <div class="row">
                  <div class="col-md-3" id="div_company_name">
                    <label for="company_name">Company Name<span style="color:red;">*</span></label>
                    <input type="text" readonly class="form-control" id="company_name" name="company_name" placeholder="Company Name" value="<?php echo $data->company_name; ?>">
                    <span class="help-block err" id="err_company_name"></span>
                  </div>
                  <div class="col-md-3" id="div_employer_name">
                    <label for="employer_name">Employer's Name<span style="color:red;">*</span></label>
                    <input type="text" readonly class="form-control" id="employer_name" name="employer_name" placeholder="Employer's Name" value="<?php echo $data->employer_name; ?>">
                    <span class="help-block err" id="err_employer_name"></span>
                  </div>

                  <div class="col-md-3" id="div_username">
                    <label for="username">Username</label>
                    <input type="text" readonly class="form-control datepicker" id="username" name="username" placeholder="Username" value="<?php echo $data->username; ?>">
                    <span class="help-block err" id="err_username"></span>
                  </div>
                  <div class="col-md-3">
                    <label for="password">Password</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Password" value="<?php echo $data->password; ?>">
                    <span toggle="#password" class="fa fa-fw fa-eye field-icon toggle-password"></span>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-9" id="div_txtUsername">
                    <label for="address">Address</label>
                    <textarea id="address" readonly name="address" class="form-control"><?php echo $data->address; ?></textarea>
                  </div>
                   <div class="col-md-3" id="div_landline_no">
                    <label for="landline_no">Land line No</label>
                    <input type="text" readonly class="form-control" id="landline_no"name="landline_no" placeholder="Land line No" value="<?php echo $data->landline_no; ?>" onblur="input_require($('#txtMobile'), 'Mobile no cannot be empty');validation_mobile($('#txtMobile'), 'Please enter valid mobile number');">
                    <span class="help-block err" id="err_landline_no"></span>
                  </div>
                </div>
                <div class="row">
                 
                  <div class="col-md-3" id="div_mobile_no">
                    <label for="mobile_no">Mobile No</label>
                    <input type="text" readonly class="form-control" id="mobile_no"name="mobile_no" placeholder="Mobile No" value="<?php echo $data->mobile_no; ?>" onblur="input_require($('#txtMobile'), 'Mobile no cannot be empty');validation_mobile($('#txtMobile'), 'Please enter valid mobile number');">
                    <span class="help-block err" id="err_mobile_no"></span>
                  </div>
                  <div class="col-md-3" id="div_email">
                    <label for="email">Email</label>
                    <input type="text" readonly class="form-control" id="email" name="email" placeholder="Email" value="<?php echo $data->email; ?>" onblur="input_require($('#txtEmail'), 'Email cannot be empty');validate_email($('#txtEmail'), 'Please enter valid email');">
                    <span class="help-block err" id="err_email"></span>
                  </div>
                  <div class="col-md-3" id="div_sector_id">
                    <label for="sector_id">Sector</label>
                    <select class="form-control" disabled="true" id="sector_id" name="sector_id">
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
                  <div class="col-md-3" id="div_sector_name">
                    <label for="sector_name">Sector Name</label>
                    <input type="text" disabled="true" class="form-control" id="sector_name"name="sector_name" placeholder="Sector Name" value="<?php echo $data->sector_name; ?>">
                    <span class="help-block err" id="err_sector_name"></span>
                  </div>
                </div>
              </div> 
            </div>
          </div>  

        </div>
        <input type="hidden" id="txt_id" name="txt_id" value="<?php echo $data->id; ?>" />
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
      window.location = SITE_URL + "recruiter";
    }

</script>