<style>
  tr.group,
  tr.group:hover {
    background-color: #ddd !important;
  }
</style>
<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <!-- /.box-header -->
      <form method="post" class="form-horizontal" id="frm_edit_member" name="frm_edit_member" enctype="multipart/form-data">
      <div class="box-body">
        <h3 class="box-title">PFC : <?php echo $pfc_no; ?> </h3>
        <input type="hidden" id="pfc_no" name="pfc_no" class="form-control" value="<?php echo $pfc_no; ?>" />
        <input type="hidden" id="member_id" name="member_id" class="form-control" value="<?php echo $family_details->id; ?>" />
        <table id="dt_unity_family_member_details" width="100%" class="table">
          <tbody>
            <tr>
                <td>
                  <label>First Name<span style="color:red;">*</span></label>
                  <input type="text" class="form-control" required id="txtFirstName" name="txtFirstName" placeholder="First Name" value="<?php echo $family_details->first_name; ?>">
                </td>
                <td>
                  <label>Middle Name<span style="color:red;">*</span></label>
                  <input type="text" class="form-control" required id="txtMiddleName" name="txtMiddleName" placeholder="Middle Name" value="<?php echo $family_details->middle_name; ?>">
                </td>
                <td>
                  <label>Family Surname<span style="color:red;">*</span></label>
                  <input type="text" class="form-control" required id="txtFamilySurname" name="txtFamilySurname" placeholder="Family Surname" value="<?php echo $family_details->family_surname; ?>">
                </td>
                <td>
                  <label>Relation With Head<span style="color:red;">*</span></label>
                  <select class="form-control" required id="ddlRelationWithHead" name="ddlRelationWithHead">
                    <option value="-1">Select Relation</option>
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
                </td>
            </tr>
            <tr>
                <td>
                  <label>Marital Status<span style="color:red;">*</span></label>
                  <select class="form-control" required id="ddlMaritalStatus" name="ddlMaritalStatus">
                    <option value="-1">Select Marital Status</option>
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
                </td>
                <td>
                  <label>Blood Group<span style="color:red;">*</span></label>
                  <select class="form-control" required id="ddlBloodGroup" name="ddlBloodGroup">
                    <option value="-1">Select Blood Group</option>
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
                </td>
                <td>
                  <label>Degree<span style="color:red;">*</span></label>
                  <select class="form-control" required id="ddlDegree" name="ddlDegree">
                    <option value="-1">Select Degree</option>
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
                </td>
                <td>
                  <label>Study Detail</label>
                  <input type="text" class="form-control" id="txtStudyDetail" name="txtStudyDetail" placeholder="Study Detail" value="<?php echo $family_details->study_detail; ?>">
                </td>
            </tr>
            <tr>
                <td>
                  <label>Date of Birth<span style="color:red;">*</span></label>
                  <input type="text" class="form-control datepicker" required id="txtDateOfBirth" name="txtDateOfBirth" placeholder="Date of Birth" value="<?php echo $family_details->birthdate; ?>">
                </td>
                <td>
                  <label>Mobile Number<span style="color:red;">*</span></label>
                  <input type="text" class="form-control" required id="txtMobileNumber" name="txtMobileNumber" placeholder="Mobile Number" value="<?php echo $family_details->mobile_no; ?>">
                </td>
                <td>
                  <label>Send SMS?<span style="color:red;">*</span></label>
                  <select class="form-control" required id="ddlMobileSendSms" name="ddlMobileSendSms">
                    <option value = "1" <?php if ($family_details->send_sms == 1) echo 'selected="selected"';?> >Yes</option>
                    <option value = "0" <?php if ($family_details->send_sms == 0) echo 'selected="selected"';?> >No</option>
                  </select>
                </td>
                <td>
                  <label>Mobile Number Has Whatsapp?<span style="color:red;">*</span></label>
                  <select class="form-control" required id="ddlMobileWhatsapp" name="ddlMobileWhatsapp">
                    <option value = "1" <?php if ($family_details->whatsapp == 1) echo 'selected="selected"';?> >Yes</option>
                    <option value = "0" <?php if ($family_details->whatsapp == 0) echo 'selected="selected"';?> >No</option>
                  </select>
                </td>
            </tr>
            <tr>
                <td>
                  <label>Gender<span style="color:red;">*</span></label>
                  <select class="form-control" required id="ddlGender" name="ddlGender">
                    <option value="-1">Select Gender</option>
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
                </td>
                <td>
                  <label>Present Activity</label>
                  <input type="text" class="form-control" id="txtPresentActivity" name="txtPresentActivity" placeholder="Present Activity" value="<?php echo $family_details->present_activity; ?>">
                </td>
                <td>
                  <label>Father In Law Name</label>
                  <input type="text" class="form-control" id="txtFILName" name="txtFILName" placeholder="Father In Law Name" value="<?php echo $family_details->fil_name; ?>">
                </td>
                <td>
                  <label>Father In Law Vatani</label>
                  <input type="text" class="form-control" id="txtFILVatani" name="txtFILVatani" placeholder="Father In Law Vatani" value="<?php echo $family_details->fil_vatani; ?>">
                </td>
            </tr>
            <tr>
                <td>
                  <label>Active<span style="color:red;">*</span></label>
                  <select class="form-control" required id="ddlActive" name="ddlActive">
                    <option value = "1" <?php if ($family_details->is_exists == 1) echo 'selected="selected"';?> >Yes</option>
                    <option value = "0" <?php if ($family_details->is_exists == 0) echo 'selected="selected"';?> >No</option>
                  </select>
                </td>
            </tr>
          </tbody>
        </table>
        <div class="row">
          <div class="col-6">
            <label>Upload Photo<span style="color:red;">*</span></label>
            <input type="file" class="form-control mb-3" id="uploadFile" name="uploadFile">
          </div>
          <div class="col-3">
            <img class="card-img-top rounded-0" src="<?php echo $family_details->file_name; ?>" alt="<?php echo $family_details->name; ?>" width="20%">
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
