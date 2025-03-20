<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <!-- /.box-header -->
      <form method="post" class="form-horizontal" id="frm_add_family" name="frm_add_family" enctype="multipart/form-data">
      <div class="box-body">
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
            <label>Grand Father Name<span style="color:red;">*</span></label>
            <input type="text" class="form-control" required id="txtGrandFatherName" name="txtGrandFatherName" placeholder="Grand Father Name" value="">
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
        </div>
        <div class="row">
          <div class="col-md-3">
            <label>Postal Surname<span style="color:red;">*</span></label>
            <input type="text" class="form-control" required id="txtPostalSurname" name="txtPostalSurname" placeholder="Postal Surname" value="">
          </div>
          <div class="col-md-3">
            <label>Vatani<span style="color:red;">*</span></label>
            <select class="form-control" required id="ddlVatani" name="ddlVatani">
              <option value="">Vatani</option>
              <?php
              foreach ($vatanis as $vatani)
              {
                echo '<option value = "' . $vatani->id . '" >' . $vatani->name . '</option>';
              }
              ?>
            </select>
          </div>
          <div class="col-md-3">
            <label>Sampraday<span style="color:red;">*</span></label>
            <select class="form-control" required id="ddlSampraday" name="ddlSampraday">
            <option value="">Sampraday</option>
            <?php
            foreach ($sampradays as $sampraday)
            {
                echo '<option value = "' . $sampraday->id . '" >' . $sampraday->name . '</option>';
            }
            ?>
            </select>
          </div>
          <div class="col-md-3">
            <label>Gachchh<span style="color:red;">*</span></label>
            <select class="form-control" required id="ddlGachchh" name="ddlGachchh">
            <option value="">Gachchh</option>
            <?php
            foreach ($gachchhs as $gachchh)
            {
                echo '<option value = "' . $gachchh->id . '" >' . $gachchh->name . '</option>';
            }
            ?>
            </select>
          </div>
        </div>
        <div class="row">
          <div class="col-md-3">
            <label>Flat/Bungalow No.<span style="color:red;">*</span></label>
            <input type="text" class="form-control" required id="txtAddress1" name="txtAddress1" placeholder="Flat/Bungalow No." value="">
          </div>
          <div class="col-md-3">
            <label>Building/Society Name<span style="color:red;">*</span></label>
            <input type="text" class="form-control" required id="txtAddress2" name="txtAddress2" placeholder="Building/Society Name" value="">
          </div>
          <div class="col-md-3">
            <label>Road/Area Name<span style="color:red;">*</span></label>
            <input type="text" class="form-control" required id="txtAddress3" name="txtAddress3" placeholder="Road/Area Name" value="">
          </div>
          <div class="col-md-3">
            <label>Sub City</label>
            <input type="text" class="form-control" id="txtSubCity" name="txtSubCity" placeholder="Sub City" value="">
          </div>
        </div>
        <div class="row">
          <div class="col-md-3">
            <label>City<span style="color:red;">*</span></label>
            <input type="text" class="form-control" required id="txtCity" name="txtCity" placeholder="City" value="">
          </div>
          <div class="col-md-3">
            <label>State<span style="color:red;">*</span></label>
            <input type="text" class="form-control" required id="txtState" name="txtState" placeholder="State" value="">
          </div>
          <div class="col-md-3">
            <label>Country<span style="color:red;">*</span></label>
            <input type="text" class="form-control" required id="txtCountry" name="txtCountry" placeholder="Country" value="">
          </div>
          <div class="col-md-3">
            <label>Pincode<span style="color:red;">*</span></label>
            <input type="text" class="form-control" required id="txtPincode" name="txtPincode" placeholder="Pincode" value="">
          </div>
        </div>
        <br/>
        <div class="row">
          <div class="col-md-6">
            <h4 class="box-title">Landline Numbers</h4>
            <table id="dt_new_landline_nos" width="100%" class="table table-bordered table-hover">
              <thead>
                <tr>
                  <th>Landline Name</th>
                  <th>Landline Number</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                    <td><input type="text" class="form-control" id="txtLandlineName" name="txtLandlineName" placeholder="Landline Name" value=""></td>
                    <td><input type="text" class="form-control" id="txtLandlineNo" name="txtLandlineNo" placeholder="Landline Number" value=""></td>
                    <td><a class = "btn default btn-xs bg-blue" id="add_new_landline" name="add_new_landline"><i class="fa fa-plus i_link" title="Add Landline">    Add</i></a></td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="col-md-6">
            <h4 class="box-title">Emails</h4>
            <table id="dt_new_emails" width="100%" class="table table-bordered table-hover">
              <thead>
                <tr>
                  <th>Email Name</th>
                  <th>Email Address</th>
                  <th>Send Email</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                    <td><input type="text" class="form-control" id="txtEmailName" name="txtEmailName" placeholder="Email Name" value=""></td>
                    <td><input type="text" class="form-control" id="txtEmailAddress" name="txtEmailAddress" placeholder="Email Address" value=""></td>
                    <td>
                      <select class="form-control" id="ddlSendEmail" name="ddlSendEmail">
                        <option value = "1" >Yes</option>
                        <option value = "0" selected="selected" >No</option>
                      </select>
                    </td>
                    <td><a class = "btn default btn-xs bg-blue" id="add_new_email" name="add_new_email" ><i class="fa fa-plus i_link" title="Add Email">    Add</i></a></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
        <div class="row">
          <div class="col-md-6">
            <h4 class="box-title">Mobile Numbers</h4>
            <table id="dt_new_mobile_nos" width="100%" class="table table-bordered table-hover">
              <thead>
                <tr>
                  <th>Mobile Name</th>
                  <th>Mobile Number</th>
                  <th>Send SMS</th>
                  <th>Whatsapp</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                    <td>
                      <select class="form-control" id="ddlMobileName" name="ddlMobileName">
                        <option value = "Head" selected="selected" >Head</option>
                        <option value = "Family Member" >Family Member</option>
                      </select>
                    </td>
                    <td><input type="text" class="form-control" id="txtMobileNo" name="txtMobileNo" placeholder="Mobile Number" value=""></td>
                    <td>
                      <select class="form-control" id="ddlMobileSendSms" name="ddlMobileSendSms">
                        <option value = "1" >Yes</option>
                        <option value = "0" selected="selected" >No</option>
                      </select>
                    </td>
                    <td>
                      <select class="form-control" id="ddlMobileWhatsapp" name="ddlMobileWhatsapp">
                        <option value = "1" >Yes</option>
                        <option value = "0" selected="selected" >No</option>
                      </select>
                    </td>
                    <td><a class = "btn default btn-xs bg-blue" id="add_new_mobile" name="add_new_mobile" ><i class="fa fa-plus i_link" title="Add Mobile">    Add</i></a></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12">       
            <h4 class="box-title">Member Details</h4>
            <div class="row">
              <div class="col-md-3">
                <label>First Name<span style="color:red;">*</span></label>
                <input type="text" class="form-control" id="txtFirstNameMember" name="txtFirstNameMember" placeholder="First Name" value="">
              </div>
              <div class="col-md-3">
                <label>Middle Name<span style="color:red;">*</span></label>
                <input type="text" class="form-control" id="txtMiddleNameMember" name="txtMiddleNameMember" placeholder="Middle Name" value="">
              </div>
              <div class="col-md-3">
                <label>Family Surname<span style="color:red;">*</span></label>
                <select class="form-control" id="txtFamilySurnameMember" name="txtFamilySurnameMember">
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
                <select class="form-control" id="ddlRelationWithHead" name="ddlRelationWithHead">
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
                <select class="form-control" id="ddlMaritalStatus" name="ddlMaritalStatus">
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
                <select class="form-control" id="ddlBloodGroup" name="ddlBloodGroup">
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
                <select class="form-control" id="ddlDegree" name="ddlDegree">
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
                <input type="text" class="form-control datepicker" id="txtBirthDate" name="txtBirthDate" placeholder="Date of Birth">
              </div>
              <div class="col-md-1" style="margin-top: 25px; padding-left: 2px; padding-right: 2px;">
                <input type="checkbox" id="cbNoMobile" name="cbNoMobile" onclick="show_mobile_number('txtMobileNumber', 'ddlMobileSendSmsMember', 'ddlMobileWhatsappMember');"> <label for="cbNoMobile">No Mobile</label>
              </div>
              <div class="col-md-3">
                <label>Mobile Number<span style="color:red;">*</span></label>
                <input type="text" class="form-control" id="txtMobileNumber" name="txtMobileNumber" placeholder="Mobile Number" value="">
              </div>
              <div class="col-md-3">
                <label>Send SMS?<span style="color:red;">*</span></label>
                <select class="form-control" id="ddlMobileSendSmsMember" name="ddlMobileSendSmsMember">
                  <option value = "1" >Yes</option>
                  <option value = "0" selected="selected" >No</option>
                </select>
              </div>
              <div class="col-md-3">
                <label>Mobile Number Has Whatsapp?<span style="color:red;">*</span></label>
                <select class="form-control" id="ddlMobileWhatsappMember" name="ddlMobileWhatsappMember">
                  <option value = "1" >Yes</option>
                  <option value = "0" selected="selected" >No</option>
                </select>
              </div>
            </div>
            <div class="row">
              <div class="col-md-3">
                <label>Gender<span style="color:red;">*</span></label>
                <select class="form-control" id="ddlGender" name="ddlGender">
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
                <select class="form-control" id="ddlActive" name="ddlActive">
                  <option value = "1" >Yes</option>
                  <option value = "0" selected="selected" >No</option>
                </select>
              </div>
              <div class="col-md-3">
                <label>Upload Photo<span style="color:red;">*</span></label>
                <input type="file" class="form-control" id="uploadFile" name="uploadFile">
              </div>
            </div>
          </div>
        </div>
        <br/>
        <div class="row">
          <div class="col-md-12">       
            <div style="float: right;">
              <button type="button" id="add_new_member" name="add_new_member" class="btn btn-primary">Add New Member</button>
            </div>
          </div>
        </div>
        <br/>
        <div class="row">   
          <div class="col-md-12" style="position: relative; overflow: auto;width: 100%;">       
            <table id="dt_new_members" width="100%" class="table table-bordered table-hover">
              <thead width="100%">
                <tr width="100%">
                  <th>Photo</th>
                  <th>First Name</th>
                  <th>Middle Name</th>
                  <th>Family Surname</th>
                  <th>Relation With Head</th>
                  <th>Marital Status</th>
                  <th>Blood Group</th>
                  <th>Degree</th>
                  <th>Study Detail</th>
                  <th>Birth Date</th>
                  <th>Mobile Number</th>
                  <th>Send SMS</th>
                  <th>Whatsapp</th>
                  <th>Gender</th>
                  <th>Present Activity</th>
                  <th>Father in Law Name</th>
                  <th>Father in Law Vatani</th>
                  <th>Active</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <tr></tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
      <div class="box-footer">
        <button type="submit" id="btn_add_family" class="btn btn-primary">Submit</button>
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
