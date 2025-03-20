<style>
  .field-icon {
    float: right;
    margin-left: -25px;
    margin-top: -25px;
    position: relative;
    z-index: 2;
    padding-right: 25px;
  }

  .container{
    padding-top:50px;
    margin: auto;
  }
</style>
<div class="row" >
  <div class="col-md-12">
    <form method="post" class="form-horizontal" id="frm_admin" name="frm_admin" enctype="multipart/form-data" >
      <div class="box box-primary">
        <div class="box-body">
          <div class="row">
            <!-- Staff Information -->
            <div class="col-md-12">
              <div class="box-header with-border">
                <h3 class="box-title">Admin Information</h3>
              </div>
              <div class="box-body">
                <div class="row">
                  <div class="col-md-8" id="div_txtName">
                    <label for="txtName">Name</label>
                    <input type="text" class="form-control" id="txtName" placeholder="Name" value="<?php echo $data->name; ?>" onblur="input_require($('#txtName'), 'Name cannot be empty');only_text($('#txtName'), 'Please enter characters only');">
                    <span class="help-block err" id="err_txtName"></span>
                  </div>
                  <div class="col-md-4" id="div_txtPfcno">
                    <label for="txtPfcno">PFC No</label>
                    <input type="text" class="form-control" id="txtPfcno" placeholder="PFC No" value="<?php echo $data->pfc_no; ?>">
                    <span class="help-block err" id="err_txtPfcno"></span>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-6" id="div_txtUsername">
                    <label for="txtUsername">Username</label>
                    <input type="text" class="form-control" id="txtUsername" placeholder="Username" value="<?php echo $data->username; ?>" onblur="input_require($('#txtUsername'), 'Username cannot be empty');">
                    <span class="help-block err" id="err_txtUsername"></span>
                  </div>
                  <div class="col-md-6" id="div_txtPassword">
                    <label for="txtPassword">Password</label>
                    <input type="password" class="form-control" id="txtPassword" placeholder="Password" value="<?php echo $data->password; ?>" onblur="input_require($('#txtPassword'), 'Password cannot be empty');validate_password($('#txtPassword'), 'Password must be atleast 1 small letter, 1 capital letter and 1 number');">
                    <span toggle="#txtPassword" class="fa fa-fw fa-eye field-icon toggle-password"></span>
                    <span class="help-block err" id="err_txtPassword"></span>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-6" id="div_txtMobile">
                    <label for="txtMobile">Mobile No</label>
                    <input type="text" class="form-control" id="txtMobile" placeholder="Mobile No" value="<?php echo $data->phone_no; ?>" onblur="input_require($('#txtMobile'), 'Mobile no cannot be empty');validation_mobile($('#txtMobile'), 'Please enter valid mobile number');">
                    <span class="help-block err" id="err_txtMobile"></span>
                  </div>
                  <div class="col-md-6" id="div_txtEmail">
                    <label for="txtEmail">Email</label>
                    <input type="text" class="form-control" id="txtEmail" placeholder="Email" value="<?php echo $data->email; ?>" onblur="input_require($('#txtEmail'), 'Email cannot be empty');validate_email($('#txtEmail'), 'Please enter valid email');">
                    <span class="help-block err" id="err_txtEmail"></span>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-6" id="div_ddlGender">
                    <label for="ddlGender">Gender</label>
                    <select class="form-control" id="ddlGender">
                      <option value="-1">Select</option>
                      <option value="0" <?php
                      if (isset($data->gender) && $data->gender == 0)
                      {
                          echo "selected='selected'";
                      }
                      ?>>Male</option>
                      <option value="1" <?php
                      if (isset($data->gender) && $data->gender == 1)
                      {
                          echo "selected='selected'";
                      }
                      ?>>Female</option>
                    </select>
                    <span class="help-block err" id="err_ddlGender"></span>
                  </div>
                  <div class="col-md-6" id="div_txtBirthday">
                    <label for="txtBirthday">Birthday</label>
                    <input type="text" class="form-control datepicker" id="txtBirthday" placeholder="Birthday" value="<?php echo $data->birthday; ?>">
                    <span class="help-block err" id="err_txtBirthday"></span>
                  </div>
                </div>
              </div> 
            </div>
            <!-- Permissions -->
            <div class="col-md-12">
              <div class="box-header with-border" id="div_txtPermissions">
                <h3 class="box-title">Admin Page Permissions</h3>
                <span class="help-block err" id="err_txtPermissions"></span>
              </div>
              <div class="box-body">
                <div class="row form-group">
                  <div class="col-md-12">
                    <div id="tbody_id">
                      <?php
                      foreach ($parent_pages as $parent_page)
                      {
                        $checked = '';
                        if ($parent_page->html == 'checked')
                        {
                          $checked = 'checked = "checked"';
                          $parent_page->html = '';
                        }
                        else if ($parent_page->html != '')
                          $checked = 'checked = "checked"';
                      ?>
                        <div class="form-group">
                          <input type="checkbox" <?php echo $checked; ?> value="<?php echo $parent_page->id; ?>" id="parent_pages_<?php echo $parent_page->id; ?>" class="permissions" name="parent_pages[]">
                          &nbsp;&nbsp;
                          <label><?php echo $parent_page->name; ?></label>
                        </div>
                        <div style="margin-left: 25px;" id="div_pages_<?php echo $parent_page->id ?>">
                          <?php echo $parent_page->html; ?>
                        </div>
                      <?php
                      }
                      ?>
                    </div>
                    <div>
                      <div class="col-md-12 has-error"><span class="help-block err" id="err_permission"></span></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="row">
          </div>
        </div>
        <input type="hidden" id="txt_id" name="txt_id" value="<?php echo $data->id; ?>" />
        <div class="box-footer">
          <button type="submit" class="btn btn-primary">Submit</button>
          &nbsp;&nbsp;
          <button type="button" id="btn_back" class="btn btn-primary" onclick="back_click();">Back</button>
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
      window.location = SITE_URL + "admin";
    }

</script>
