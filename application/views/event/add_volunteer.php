<div class="row" >
  <div class="col-md-12">
    <form method="post" class="form-horizontal" id="frm_volunteer" name="frm_volunteer" enctype="multipart/form-data" >
      <div class="box box-primary">
        <div class="box-body">
          <div class="row">
            <!-- Staff Information -->
            <div class="col-md-12">
              <div class="box-body">
                <div class="row">
                  <div class="col-md-3" id="div_ddlPFCNo">
                    <label for="ddlPFCNo">PFC No<span style="color:red;">*</span></label>
                    <select class="form-control select2" id="ddlPFCNo" name="ddlPFCNo" required onchange="get_pfc_members();">
                      <option value="">Select PFC No</option>
                      <?php
                      foreach ($pfc_nos as $pfc_no)
                      {
                        $selected = '';
                        if ($details->pfc_no == $pfc_no->id)
                          $selected = 'selected="selected"';

                        echo '<option value = ' . $pfc_no->id . ' ' . $selected . '>' . $pfc_no->name . '</option>';
                      }
                      ?>
                    </select>
                    <span class="help-block err" id="err_ddlPFCNo"></span>
                  </div>
                  <div class="col-md-3" id="div_ddlMember">
                    <label for="ddlMember">Member Name<span style="color:red;">*</span></label>
                    <select class="form-control select2" id="ddlMember" name="ddlMember" required onchange="get_member_details();">
                      <option value=""></option>
                      <?php
                      foreach ($members as $member)
                      {
                        $member_name = $member->first_name . ' ' . $member->middle_name . ' ' . $member->family_surname;

                        $selected = '';
                        if ($details->name == $member_name)
                          $selected = 'selected="selected"';

                        echo '<option value = ' . $member->id . ' ' . $selected . '>' . $member_name . '</option>';
                      }
                      ?>
                    </select>
                    <span class="help-block err" id="err_ddlMember"></span>
                  </div>
                  <div class="col-md-3" id="div_txtMobile">
                    <label for="txtMobile">Mobile No<span style="color:red;">*</span></label>
                    <input type="text" class="form-control" id="txtMobileNo" name="txtMobileNo" placeholder="Mobile No" value="<?php echo $details->mobile_no; ?>" required>
                    <span class="help-block err" id="err_txtMobile"></span>
                  </div>
                  <div class="col-md-3" id="div_txtPassword">
                    <label for="txtPassword">Password<span style="color:red;">*</span></label>
                    <input type="password" class="form-control" id="txtPassword" name="txtPassword" placeholder="Password" required>
                    <span class="help-block err" id="err_txtPassword"></span>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-12" id="div_txtAddress">
                    <label for="txtAddress">Address<span style="color:red;">*</span></label>
                    <input type="text" class="form-control" id="txtAddress" name="txtAddress" placeholder="Address" value="<?php echo $details->address; ?>" required>
                    <span class="help-block err" id="err_txtAddress"></span>
                  </div>
                </div>
              </div> 
            </div>
          </div>
        </div>
        <input type="hidden" id="txt_id" name="txt_id" value="<?php echo $details->id; ?>" />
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
      window.location = SITE_URL + "event/volunteers";
    }

</script>
