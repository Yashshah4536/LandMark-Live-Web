<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <!-- /.box-header -->
      <form method="post" class="form-horizontal" id="frm_edit_member" name="frm_edit_member" enctype="multipart/form-data">
      <div class="box-body">
        <h3 class="box-title">PFC : <?php echo $pfc_no; ?> </h3>
        <input type="hidden" id="pfc_no" name="pfc_no" class="form-control" value="<?php echo $pfc_no; ?>" />
        <input type="hidden" id="member_id" name="member_id" class="form-control" value="<?php echo $family_details->id; ?>"/>
        <input type="hidden" id="total_members" name="total_members" class="form-control" value="<?php echo $total_members; ?>"/>
        <div class="row">
          <div class="col-md-3 mt-30">
            <label>First Name<span style="color:red;">*</span></label>
            <input type="text" class="form-control" required id="txtFirstName" name="txtFirstName" placeholder="First Name" value="<?php echo $family_details->first_name; ?>">
          </div>
          <div class="col-md-3">
            <label>Middle Name<span style="color:red;">*</span></label>
            <input type="text" class="form-control" required id="txtMiddleName" name="txtMiddleName" placeholder="Middle Name" value="<?php echo $family_details->middle_name; ?>">
          </div>
          <div class="col-md-3">
            <label>Family Surname<span style="color:red;">*</span></label>
            <select class="form-control" id="txtFamilySurname" name="txtFamilySurname" required>
              <option value="">Family Surname</option>
              <?php
              foreach ($family_surnames as $family_surname)
              {
                $selected = '';
                if ($family_surname->name == $family_details->family_surname)
                  $selected = 'selected="selected"';

                echo '<option value = "' . $family_surname->id . '" ' . $selected . '>' . $family_surname->name . '</option>';
              }
              ?>
            </select>
          </div>
          <div class="col-md-3">
            <label>Relation With Head<span style="color:red;">*</span></label>
            <select class="form-control" required id="ddlRelationWithHead" name="ddlRelationWithHead">
              <option value="">Select Relation</option>
              <?php
              foreach ($relations as $relation)
              {
                  $selected = '';
                  if ($relation->name == $family_details->relation)
                  {
                    $selected = 'selected = "selected"';
                  }

                  echo '<option value = "' . $relation->name . '" ' . $selected . '>' . $relation->name . '</option>';
              }
              ?>
            </select>
          </div>
        </div>
        <div class="row">
          <div class="col-md-3">
            <label>Marital Status<span style="color:red;">*</span></label>
            <select class="form-control" required id="ddlMaritalStatus" name="ddlMaritalStatus">
              <option value="">Select Marital Status</option>
              <?php
              foreach ($marital_status as $status)
              {
                  $selected = '';
                  if ($status == $family_details->marital_status)
                  {
                    $selected = 'selected = "selected"';
                  }

                  echo '<option value = "' . $status . '" ' . $selected . '>' . $status . '</option>';
              }
              ?>
            </select>
          </div>
          <div class="col-md-3">
            <label>Blood Group<span style="color:red;">*</span></label>
            <select class="form-control" required id="ddlBloodGroup" name="ddlBloodGroup">
              <option value="">Select Blood Group</option>
              <?php
              foreach ($blood_groups as $blood_group)
              {
                  $selected = '';
                  if ($blood_group == $family_details->blood_group)
                  {
                    $selected = 'selected = "selected"';
                  }

                  echo '<option value = "' . $blood_group . '" ' . $selected . '>' . $blood_group . '</option>';
              }
              ?>
            </select>
          </div>
          <div class="col-md-3">
            <label>Degree<span style="color:red;">*</span></label>
            <select class="form-control" required id="ddlDegree" name="ddlDegree">
              <option value="">Select Degree</option>
              <?php
              foreach ($degrees as $degree)
              {
                  $selected = '';
                  if ($degree == $family_details->degree)
                  {
                    $selected = 'selected = "selected"';
                  }

                  echo '<option value = "' . $degree . '" ' . $selected . '>' . $degree . '</option>';
              }
              ?>
            </select>
          </div>
          <div class="col-md-3">
            <label>Study Detail</label>
            <input type="text" class="form-control" id="txtStudyDetail" name="txtStudyDetail" placeholder="Study Detail" value="<?php echo $family_details->study_detail; ?>">
          </div>
        </div>
        <div class="row">
          <div class="col-md-2">
            <label>Date of Birth<span style="color:red;">*</span></label>
            <input type="text" class="form-control datepicker" required id="txtDateOfBirth" name="txtDateOfBirth" placeholder="Date of Birth" value="<?php echo $family_details->birthdate; ?>">
          </div>
          <div class="col-md-1" style="margin-top: 25px; padding-left: 2px; padding-right: 2px;">
            <input type="checkbox" id="cbNoMobile" name="cbNoMobile" onclick="show_mobile_number('txtMobileNumber', 'ddlMobileSendSms', 'ddlMobileWhatsapp');" <?php if ($family_details->mobile_no == '') echo "checked"; ?>> <label for="cbNoMobile">No Mobile</label>
          </div>
          <div class="col-md-3">
            <label>Mobile Number<span style="color:red;">*</span></label>
            <input type="text" class="form-control" id="txtMobileNumber" name="txtMobileNumber" placeholder="Mobile Number" value="<?php echo $family_details->mobile_no; ?>" <?php if ($family_details->mobile_no == '') echo "disabled"; ?>>
          </div>
          <div class="col-md-3">
            <label>Send SMS?<span style="color:red;">*</span></label>
            <select class="form-control" id="ddlMobileSendSms" name="ddlMobileSendSms" <?php if ($family_details->mobile_no == '') echo "disabled"; ?>>
              <option value = "1" <?php if ($family_details->send_sms == 1) echo 'selected="selected"';?>>Yes</option>
              <option value = "0" <?php if ($family_details->send_sms == 0) echo 'selected="selected"';?>>No</option>
            </select>
          </div>
          <div class="col-md-3">
            <label>Mobile Number Has Whatsapp?<span style="color:red;">*</span></label>
            <select class="form-control" id="ddlMobileWhatsapp" name="ddlMobileWhatsapp" <?php if ($family_details->mobile_no == '') echo "disabled"; ?>>
              <option value = "1" <?php if ($family_details->whatsapp == 1) echo 'selected="selected"';?>>Yes</option>
              <option value = "0" <?php if ($family_details->whatsapp == 0) echo 'selected="selected"';?>>No</option>
            </select>
          </div>
        </div>
        <div class="row">
          <div class="col-md-3">
            <label>Gender<span style="color:red;">*</span></label>
            <select class="form-control" required id="ddlGender" name="ddlGender">
              <option value="">Select Gender</option>
              <?php
              foreach ($genders as $gender)
              {
                  $selected = '';
                  if ($gender[0] == $family_details->gender)
                  {
                    $selected = 'selected = "selected"';
                  }

                  echo '<option value = "' . $gender[0] . '" ' . $selected . '>' . $gender[1] . '</option>';
              }
              ?>
            </select>
          </div>
          <div class="col-md-3">
            <label>Present Activity</label>
            <input type="text" class="form-control" id="txtPresentActivity" name="txtPresentActivity" placeholder="Present Activity" value="<?php echo $family_details->present_activity; ?>">
          </div>
          <div class="col-md-3">
            <label>Father In Law Name</label>
            <input type="text" class="form-control" id="txtFILName" name="txtFILName" placeholder="Father In Law Name" value="<?php echo $family_details->fil_name; ?>" <?php if($family_details->gender == 'F' && $family_details->marital_status == 'Married') echo 'Disabled'; ?>>
          </div>
          <div class="col-md-3">
            <label>Father In Law Vatani</label>
            <input type="text" class="form-control" id="txtFILVatani" name="txtFILVatani" placeholder="Father In Law Vatani" value="<?php echo $family_details->fil_vatani; ?>" <?php if($family_details->gender == 'F' && $family_details->marital_status == 'Married') echo 'Disabled'; ?>>
          </div>
        </div>
        <div class="row">
          <div class="col-md-3">
            <label>Active<span style="color:red;">*</span></label>
            <select class="form-control" required id="ddlActive" name="ddlActive">
              <option value = "1" <?php if($family_details->is_exists == 1) echo 'selected="selected"'; ?> >Yes</option>
              <option value = "0" <?php if($family_details->is_exists == 0) echo 'selected="selected"'; ?> >No</option>
            </select>
          </div>
          <div class="col-md-3">
            <?php
            if ($family_details->death_date == '')
            {
            ?>
            <br/>
            <a class="" data-toggle="modal" id="deathdate" data-id="<?php echo $family_details->id; ?>" data-pfc="<?php echo $pfc_no; ?>" onclick="clear_data($('#frm_deathdate'), 'Add Death Date');">Add Death Date</a>
            <?php
            }
            else
            {
            ?>
            <label>Death Date</label>
            <input type="text" class="form-control" readonly="readonly" value="<?php echo $family_details->death_date; ?>">
            <?php
            }
            ?>
          </div>
          <div class="col-md-3">
            <label>Upload Photo<span style="color:red;">*</span></label>
            <input type="file" class="form-control mb-3" id="uploadFile" name="uploadFile">
          </div>
          <div class="col-md-3">
            <br/>
            <img class="card-img-top rounded-0" src="<?php echo $family_details->file_name; ?>" alt="<?php echo $family_details->name; ?>" width="25%">
          </div>
        </div>
        <br/>
      </div>
      <div class="box-footer">
        <button type="submit" id="btn_submit_family_details" class="btn btn-primary">Save Changes</button>
        <button type="button" id="btn_back" class="btn btn-primary" onclick="go_back();">Back</button>
      </div>
    </form>
      <!-- /.box-body -->
    </div>
    <!-- /.box -->
  </div>
  <!-- /.col -->
</div>
<script>
    function go_back()
    {
      history.go(-1);
    }
</script>
<?php include_once('add_member_deathdate.php'); ?>
