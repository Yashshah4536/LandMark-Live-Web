<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <!-- /.box-header -->
      <form method="post" class="form-horizontal" id="frm_add_member_new" name="frm_add_member_new" enctype="multipart/form-data">
      <div class="box-body">
        <h3 class="box-title">PFC : <?php echo $pfc_no; ?> </h3>
        <input type="hidden" id="pfc_no" name="pfc_no" class="form-control" value="<?php echo $pfc_no; ?>" />
        <input type="hidden" id="pfc_id" name="pfc_id" class="form-control" value="<?php echo $pfc_id; ?>" />
        <div class="row">
          <div class="col-md-3">
            <label>First Name<span style="color:red;">*</span></label>
            <input type="text" class="form-control" required id="txtFirstName" name="txtFirstName" placeholder="First Name" value="">
          </div>
          <div class="col-md-3">
            <label>Middle Name<span style="color:red;">*</span></label>
            <input type="text" class="form-control" required id="txtMiddleName" name="txtMiddleName" placeholder="Middle Name" value="">
          </div>
          <div class="col-md-3">
            <label>Family Surname<span style="color:red;">*</span></label>
            <select class="form-control" id="txtFamilySurname" name="txtFamilySurname" required>
              <option value="">Family Surname</option>
              <?php
              foreach ($family_surnames as $family_surname)
              {
                echo '<option value = "' . $family_surname->id . '" >' . $family_surname->name . '</option>';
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
                  echo '<option value = "' . $relation->name . '">' . $relation->name . '</option>';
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
                  echo '<option value = "' . $status . '">' . $status . '</option>';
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
                  echo '<option value = "' . $blood_group . '">' . $blood_group . '</option>';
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
                  echo '<option value = "' . $degree . '">' . $degree . '</option>';
              }
              ?>
            </select>
          </div>
          <div class="col-md-3">
            <label>Study Detail</label>
            <input type="text" class="form-control" id="txtStudyDetail" name="txtStudyDetail" placeholder="Study Detail" value="">
          </div>
        </div>
        <div class="row">
          <div class="col-md-2">
            <label>Date of Birth<span style="color:red;">*</span></label>
            <input type="text" class="form-control datepicker" required id="txtBirthDate" name="txtBirthDate" placeholder="Date of Birth">
          </div>
          <div class="col-md-1" style="margin-top: 25px; padding-left: 2px; padding-right: 2px;">
            <input type="checkbox" id="cbNoMobile" name="cbNoMobile" onclick="show_mobile_number('txtMobileNumber', 'ddlMobileSendSms', 'ddlMobileWhatsapp');"> <label for="cbNoMobile">No Mobile</label>
          </div>
          <div class="col-md-3">
            <label>Mobile Number<span style="color:red;">*</span></label>
            <input type="text" class="form-control" id="txtMobileNumber" name="txtMobileNumber" placeholder="Mobile Number" value="">
          </div>
          <div class="col-md-3">
            <label>Send SMS?<span style="color:red;">*</span></label>
            <select class="form-control" id="ddlMobileSendSms" name="ddlMobileSendSms">
              <option value = "1" >Yes</option>
              <option value = "0" selected="selected" >No</option>
            </select>
          </div>
          <div class="col-md-3">
            <label>Mobile Number Has Whatsapp?<span style="color:red;">*</span></label>
            <select class="form-control" id="ddlMobileWhatsapp" name="ddlMobileWhatsapp">
              <option value = "1" >Yes</option>
              <option value = "0" selected="selected" >No</option>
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
                  echo '<option value = "' . $gender[0] . '">' . $gender[1] . '</option>';
              }
              ?>
            </select>
          </div>
          <div class="col-md-3">
            <label>Present Activity</label>
            <input type="text" class="form-control" id="txtPresentActivity" name="txtPresentActivity" placeholder="Present Activity" value="">
          </div>
          <div class="col-md-3">
            <label>Father In Law Name</label>
            <input type="text" class="form-control" id="txtFILName" name="txtFILName" placeholder="Father In Law Name" value="">
          </div>
          <div class="col-md-3">
            <label>Father In Law Vatani</label>
            <input type="text" class="form-control" id="txtFILVatani" name="txtFILVatani" placeholder="Father In Law Vatani" value="">
          </div>
        </div>
        <div class="row">
          <div class="col-md-3">
            <label>Active<span style="color:red;">*</span></label>
            <select class="form-control" required id="ddlActive" name="ddlActive">
              <option value = "1" >Yes</option>
              <option value = "0" selected="selected" >No</option>
            </select>
          </div>
          <div class="col-md-3">
            <label>Add After<span style="color:red;">*</span></label>
            <select class="form-control" required id="ddlOrder" name="ddlOrder">
              <option value="-1"></option>
              <?php
              foreach ($member_orders as $member_order)
              {
                  echo '<option value = "' . $member_order->display_order . '">' . $member_order->name . '</option>';
              }
              ?>
            </select>
          </div>
          <div class="col-md-3">
            <label>Upload Photo<span style="color:red;">*</span></label>
            <input type="file" class="form-control" required id="uploadFile" name="uploadFile">
          </div>
        </div>
      </div>
      <div class="box-footer">
        <button type="submit" id="btn_add_member" class="btn btn-primary">Submit</button>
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
