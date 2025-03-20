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
    <form method="post" class="form-horizontal" id="frm_user" name="frm_user" action="<?php echo SITE_URL ?>posted_job/manage" enctype="multipart/form-data" >
      <div class="box box-primary">
        <div class="box-body">
          <div class="row">
            <!-- Staff Information -->
            <div class="col-md-12">
              <div class="box-header with-border">

                <h3 class="box-title">Posted Job Information</h3>
              </div>
              <div class="box-body">
                <div class="row">

                  <div class="col-md-3" id="div_company_name">
                    <label for="designation">Designation<span style="color:red;">*</span></label>
                    <input type="text"  class="form-control" id="designation" name="designation" placeholder="Designation" value="<?php echo $data->designation; ?>">
                    <span class="help-block err" id="err_company_name"></span>
                  </div>
                  <div class="col-md-3" id="div_employer_name">
                    <label for="work_profile">Work profile<span style="color:red;">*</span></label>
                    <input type="text"  class="form-control" id="work_profile" name="work_profile" placeholder="Work profile" value="<?php echo $data->work_profile; ?>">
                    <span class="help-block err" id="err_employer_name"></span>
                  </div>

                  <div class="col-md-3" id="div_username">
                    <label for="qualification">Qualification</label>
                    <input type="text"  class="form-control datepicker" id="qualification" name="qualification" placeholder="Qualification" value="<?php echo $data->qualification; ?>">
                    <span class="help-block err" id="err_username"></span>
                  </div>
                  <div class="col-md-1">
                    <label for="exp_month">Exp Month</label>
                    <input type="text"  class="form-control" id="exp_month" name="exp_month" placeholder="Exp In Month" value="<?php echo $data->exp_month; ?>">
                  </div>
                  <div class="col-md-1">
                    <label for="exp_year">Exp Year</label>
                    <input type="text"  class="form-control" id="exp_year" name="exp_year" placeholder="Exp In Year" value="<?php echo $data->exp_year; ?>">
                  </div>
                </div>
                <?php //designation, work_profile, qualification, exp_month, exp_year, required, salary_offered, contact_person ?>
                <div class="row">
                  <div class="col-md-1" id="div_landline_no">
                    <label for="required">Required</label>
                    <input type="text"  class="form-control" id="required"name="required" placeholder="Required" value="<?php echo $data->required; ?>" onblur="input_require($('#txtMobile'), 'Mobile no cannot be empty');validation_mobile($('#txtMobile'), 'Please enter valid mobile number');">
                    <span class="help-block err" id="err_landline_no"></span>
                  </div>
                  <div class="col-md-3" id="div_mobile_no">
                    <label for="salary_offered">Monthly Salary Offered</label>
                    <input type="text"  class="form-control" id="salary_offered"name="salary_offered" placeholder="Monthly Salary Offered" value="<?php echo $data->salary_offered; ?>" onblur="input_require($('#txtMobile'), 'Mobile no cannot be empty');validation_mobile($('#txtMobile'), 'Please enter valid mobile number');">
                    <span class="help-block err" id="err_mobile_no"></span>
                  </div>
                  <div class="col-md-3" id="div_email">
                    <label for="contact_person">Contact Person</label>
                    <input type="text"  class="form-control" id="email" name="contact_person" placeholder="contact_person" value="<?php echo $data->contact_person; ?>" onblur="input_require($('#txtEmail'), 'Email cannot be empty');validate_email($('#txtEmail'), 'Please enter valid email');">
                    <span class="help-block err" id="err_email"></span>
                  </div>                  
                </div>
              </div> 
            </div>
          </div>  

        </div>
        <input type="hidden" id="txt_id" name="txt_id" value="<?php echo $data->id; ?>" />
        <div class="box-footer">
          <button type="submit" class="btn btn-primary">Save</button>
          &nbsp;&nbsp;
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
      window.location = SITE_URL + "posted_job";
    }

</script>