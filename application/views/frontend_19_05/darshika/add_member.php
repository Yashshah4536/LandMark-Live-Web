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
      <form method="post" class="form-horizontal" id="frm_add_member" name="frm_add_member" enctype="multipart/form-data">
      <div class="box-body">
        <h3 class="box-title">PFC : <?php echo $pfc_no; ?> </h3>
        <input type="hidden" id="pfc_no" name="pfc_no" class="form-control" value="<?php echo $pfc_no; ?>" />
        <table id="dt_unity_family_member_details" width="100%" class="table">
          <tbody>
            <tr>
                <td>
                  <label>First Name<span style="color:red;">*</span></label>
                  <input type="text" class="form-control" required id="txtFirstName" name="txtFirstName" placeholder="First Name" value="">
                </td>
                <td>
                  <label>Middle Name<span style="color:red;">*</span></label>
                  <input type="text" class="form-control" required id="txtMiddleName" name="txtMiddleName" placeholder="Middle Name" value="">
                </td>
                <td>
                  <label>Family Surname<span style="color:red;">*</span></label>
                  <input type="text" class="form-control" required id="txtFamilySurname" name="txtFamilySurname" placeholder="Family Surname" value="">
                </td>
                <td>
                  <label>Relation With Head<span style="color:red;">*</span></label>
                  <select class="form-control" required id="ddlRelationWithHead" name="ddlRelationWithHead">
                    <option value="-1">Select Relation</option>
                    <?php
                    foreach ($relations as $relation)
                    {
                        echo '<option value = "' . $relation->name . '">' . $relation->name . '</option>';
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
                        echo '<option value = "' . $status . '">' . $status . '</option>';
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
                        echo '<option value = "' . $blood_group . '">' . $blood_group . '</option>';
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
                        echo '<option value = "' . $degree . '">' . $degree . '</option>';
                    }
                    ?>
                  </select>
                </td>
                <td>
                  <label>Study Detail</label>
                  <input type="text" class="form-control" id="txtStudyDetail" name="txtStudyDetail" placeholder="Study Detail" value="">
                </td>
            </tr>
            <tr>
                <td>
                  <label>Date of Birth<span style="color:red;">*</span></label>
                  <input type="text" class="form-control datepicker" required id="txtBirthDate" name="txtBirthDate" placeholder="Date of Birth">
                </td>
                <td>
                  <label>Mobile Number<span style="color:red;">*</span></label>
                  <input type="text" class="form-control" required id="txtMobileNumber" name="txtMobileNumber" placeholder="Mobile Number" value="">
                </td>
                <td>
                  <label>Send SMS?<span style="color:red;">*</span></label>
                  <select class="form-control" required id="ddlMobileSendSms" name="ddlMobileSendSms">
                    <option value = "1" >Yes</option>
                    <option value = "0" selected="selected" >No</option>
                  </select>
                </td>
                <td>
                  <label>Mobile Number Has Whatsapp?<span style="color:red;">*</span></label>
                  <select class="form-control" required id="ddlMobileWhatsapp" name="ddlMobileWhatsapp">
                    <option value = "1" >Yes</option>
                    <option value = "0" selected="selected" >No</option>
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
                        echo '<option value = "' . $gender[0] . '">' . $gender[1] . '</option>';
                    }
                    ?>
                  </select>
                </td>
                <td>
                  <label>Present Activity</label>
                  <input type="text" class="form-control" id="txtPresentActivity" name="txtPresentActivity" placeholder="Present Activity" value="">
                </td>
                <td>
                  <label>Father In Law Name</label>
                  <input type="text" class="form-control" id="txtFILName" name="txtFILName" placeholder="Father In Law Name" value="">
                </td>
                <td>
                  <label>Father In Law Vatani</label>
                  <input type="text" class="form-control" id="txtFILVatani" name="txtFILVatani" placeholder="Father In Law Vatani" value="">
                </td>
            </tr>
            <tr>
                <td>
                  <label>Active<span style="color:red;">*</span></label>
                  <select class="form-control" required id="ddlActive" name="ddlActive">
                    <option value = "1" >Yes</option>
                    <option value = "0" selected="selected" >No</option>
                  </select>
                </td>
                <td>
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
                </td>
            </tr>
          </tbody>
        </table>
        <br/>
        <table width="50%" class="table">
          <tbody>
            <tr>
              <td>
                <label>Upload Photo<span style="color:red;">*</span></label>
                <input type="file" class="form-control" required id="uploadFile" name="uploadFile">
              </td>
            </tr>
          </tbody>
        </table>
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
