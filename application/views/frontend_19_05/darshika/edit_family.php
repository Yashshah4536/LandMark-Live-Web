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
      <form method="post" class="form-horizontal" id="frm_edit_family" name="frm_edit_family" enctype="multipart/form-data">
      <div class="box-body">
        <h3 class="box-title">PFC : <?php echo $pfc_no; ?></h3>
        <input type="hidden" id="pfc_no" name="pfc_no" class="form-control" value="<?php echo $pfc_no; ?>" />
        <table id="dt_unity_pfc_details" width="100%" class="table">
          <tbody>
            <tr>
                <td>
                  <label>First Name<span style="color:red;">*</span></label>
                  <input type="text" class="form-control" required id="txtFirstName" name="txtFirstName" placeholder="First Name" value="<?php echo $pfc_details->first_name; ?>">
                </td>
                <td>
                  <label>Middle Name<span style="color:red;">*</span></label>
                  <input type="text" class="form-control" required id="txtMiddleName" name="txtMiddleName" placeholder="Middle Name" value="<?php echo $pfc_details->middle_name; ?>">
                </td>
                <td>
                  <label>Grand Father Name<span style="color:red;">*</span></label>
                  <input type="text" class="form-control" required id="txtGrandFatherName" name="txtGrandFatherName" placeholder="Grand Father Name" value="<?php echo $pfc_details->grand_father_name; ?>">
                </td>
                <td>
                  <label>Family Surname<span style="color:red;">*</span></label>
                  <input type="text" class="form-control" required id="txtFamilySurname" name="txtFamilySurname" placeholder="Family Surname" value="<?php echo $pfc_details->family_surname; ?>">
                </td>
            </tr>
            <tr>
                <td>
                  <label>Postal Surname<span style="color:red;">*</span></label>
                  <input type="text" class="form-control" required id="txtPostalSurname" name="txtPostalSurname" placeholder="Postal Surname" value="<?php echo $pfc_details->postal_surname; ?>">
                </td>
                <td>
                  <label>Vatani<span style="color:red;">*</span></label>
                  <select class="form-control" required id="ddlVatani" name="ddlVatani">
                    <option value="-1">Vatani</option>
                    <?php
                    foreach ($vatanis as $vatani)
                    {
                      $selected = '';
                      if ($vatani->name == $pfc_details->vatani)
                      {
                        $selected = 'selected = "selected"';
                      }

                      echo '<option value = "' . $vatani->id . '" ' . $selected . ' >' . $vatani->name . '</option>';
                    }
                    ?>
                  </select>
                </td>
                <td>
                  <label>Sampraday<span style="color:red;">*</span></label>
                  <select class="form-control" required id="ddlSampraday" name="ddlSampraday">
                  <option value="-1">Sampraday</option>
                  <?php
                  foreach ($sampradays as $sampraday)
                  {
                      $selected = '';
                      if ($sampraday->name == $pfc_details->sampraday)
                      {
                        $selected = 'selected = "selected"';
                      }

                      echo '<option value = "' . $sampraday->id . '" ' . $selected . ' >' . $sampraday->name . '</option>';
                  }
                  ?>
                  </select>
                </td>
                <td>
                  <label>Gachchh<span style="color:red;">*</span></label>
                  <select class="form-control" required id="ddlGachchh" name="ddlGachchh">
                  <option value="-1">Gachchh</option>
                  <?php
                  foreach ($gachchhs as $gachchh)
                  {
                      $selected = '';
                      if ($gachchh->name == $pfc_details->gachchh)
                      {
                        $selected = 'selected = "selected"';
                      }

                      echo '<option value = "' . $gachchh->id . '" ' . $selected . ' >' . $gachchh->name . '</option>';
                  }
                  ?>
                  </select>
                </td>
            </tr>
            <tr>
                <td>
                  <label>Flat/Bungalow No.<span style="color:red;">*</span></label>
                  <input type="text" class="form-control" required id="txtAddress1" name="txtAddress1" placeholder="Flat/Bungalow No." value="<?php echo $pfc_details->address1; ?>">
                </td>
                <td>
                  <label>Building/Society Name<span style="color:red;">*</span></label>
                  <input type="text" class="form-control" required id="txtAddress2" name="txtAddress2" placeholder="Building/Society Name" value="<?php echo $pfc_details->address2; ?>">
                </td>
                <td>
                  <label>Road/Area Name<span style="color:red;">*</span></label>
                  <input type="text" class="form-control" required id="txtAddress3" name="txtAddress3" placeholder="Road/Area Name" value="<?php echo $pfc_details->address3; ?>">
                </td>
                <td>
                  <label>Sub City</label>
                  <input type="text" class="form-control" id="txtSubCity" name="txtSubCity" placeholder="Sub City" value="<?php echo $pfc_details->sub_city; ?>">
                </td>
            </tr>
            <tr>
                <td>
                  <label>City<span style="color:red;">*</span></label>
                  <input type="text" class="form-control" required id="txtCity" name="txtCity" placeholder="City" value="<?php echo $pfc_details->city; ?>">
                </td>
                <td>
                  <label>State<span style="color:red;">*</span></label>
                  <input type="text" class="form-control" required id="txtState" name="txtState" placeholder="State" value="<?php echo $pfc_details->state; ?>">
                </td>
                <td>
                  <label>Country<span style="color:red;">*</span></label>
                  <input type="text" class="form-control" required id="txtCountry" name="txtCountry" placeholder="Country" value="<?php echo $pfc_details->country; ?>">
                </td>
                <td>
                  <label>Pincode<span style="color:red;">*</span></label>
                  <input type="text" class="form-control" required id="txtPincode" name="txtPincode" placeholder="Pincode" value="<?php echo $pfc_details->pincode; ?>">
                </td>
            </tr>
          </tbody>
        </table>
        <br/>
        <div class="row">
          <div class="col-md-6">
            <h4 class="box-title">Landline Numbers</h4>
            <table id="dt_unity_pfc_landline_nos" width="100%" class="table table-bordered table-hover">
              <thead>
                <tr>
                  <th>Landline Name</th>
                  <th>Landline Number</th>
                </tr>
              </thead>
              <tbody>
                <?php
                foreach ($pfc_details->landline_numbers as $landline)
                {
                ?>
                  <tr>
                      <td><input type="text" class="form-control" id="txtLandlineName<?php echo $landline->id;?>" name="txtLandlineName<?php echo $landline->id;?>" placeholder="Landline Name" value="<?php echo $landline->landline_name; ?>"></td>
                      <td><input type="text" class="form-control" id="txtLandlineNo<?php echo $landline->id;?>" name="txtLandlineNo<?php echo $landline->id;?>" placeholder="Landline Number" value="<?php echo $landline->landline_no; ?>"></td>
                      <td><a class="btn btn-xs" style="background: red; color: white;" id="del_landline" name="del_landline" data-id="<?php echo $landline->id; ?>" data-pfc="<?php echo $pfc_no; ?>">Delete</a></td>
                  </tr>
                <?php
                }
                ?>
                <tr>
                    <td><input type="text" class="form-control" id="txtLandlineName" name="txtLandlineName" placeholder="Landline Name" value=""></td>
                    <td><input type="text" class="form-control" id="txtLandlineNo" name="txtLandlineNo" placeholder="Landline Number" value=""></td>
                    <td><a class="btn btn-xs" style="background: blue; color: white;" id="add_landline" name="add_landline" data-pfc="<?php echo $pfc_no; ?>" >    Add</a></td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="col-md-6">
            <h4 class="box-title">Emails</h4>
            <table id="dt_unity_pfc_emails" width="100%" class="table table-bordered table-hover">
              <thead>
                <tr>
                  <th>Email Name</th>
                  <th>Email Address</th>
                  <th>Send Email</th>
                </tr>
              </thead>
              <tbody>
                <?php
                foreach ($pfc_details->emails as $email)
                {
                ?>
                  <tr>
                      <td><input type="text" class="form-control" id="txtEmailName<?php echo $email->id;?>" name="txtEmailName<?php echo $email->id;?>" placeholder="Email Name" value="<?php echo $email->email_name; ?>"></td>
                      <td><input type="text" class="form-control" id="txtEmailAddress<?php echo $email->id;?>" name="txtEmailAddress<?php echo $email->id;?>" placeholder="Email Address" value="<?php echo $email->email_address; ?>"></td>
                      <td>
                        <select class="form-control" id="ddlSendEmail<?php echo $email->id;?>" name="ddlSendEmail<?php echo $email->id;?>">
                          <option value = "1" <?php if ($email->send_email == 1) echo 'selected="selected"'; ?> >Yes</option>
                          <option value = "0" <?php if ($email->send_email == 0) echo 'selected="selected"'; ?> >No</option>
                        </select>
                      </td>
                      <td><a class="btn btn-xs" style="background: red; color: white;" id="del_email" name="del_email" data-id="<?php echo $email->id; ?>" data-pfc="<?php echo $pfc_no; ?>"> Delete</a></td>
                  </tr>
                <?php
                }
                ?>
                <tr>
                    <td><input type="text" class="form-control" id="txtEmailName" name="txtEmailName" placeholder="Email Name" value=""></td>
                    <td><input type="text" class="form-control" id="txtEmailAddress" name="txtEmailAddress" placeholder="Email Address" value=""></td>
                    <td>
                      <select class="form-control" id="ddlSendEmail" name="ddlSendEmail">
                        <option value = "1" >Yes</option>
                        <option value = "0" selected="selected" >No</option>
                      </select>
                    </td>
                    <td><a class="btn btn-xs" style="background: blue; color: white;" id="add_email" name="add_email" data-pfc="<?php echo $pfc_no; ?>" >    Add</a></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12">
            <h4 class="box-title">Mobile Numbers</h4>
            <table id="dt_unity_pfc_mobile_nos" width="100%" class="table table-bordered table-hover">
              <thead>
                <tr>
                  <th>Mobile Name</th>
                  <th>Mobile Number</th>
                  <th>Send SMS</th>
                  <th>Whatsapp</th>
                </tr>
              </thead>
              <tbody>
                <?php
                foreach ($pfc_details->mobile_numbers as $mobile)
                {
                ?>
                  <tr>
                      <td><input type="text" class="form-control" id="txtMobileName<?php echo $mobile->id;?>" name="txtMobileName<?php echo $mobile->id;?>" placeholder="Mobile Name" value="<?php echo $mobile->mobile_name; ?>"></td>
                      <td><input type="text" class="form-control" id="txtMobileNo<?php echo $mobile->id;?>" name="txtMobileNo<?php echo $mobile->id;?>" placeholder="Mobile Number" value="<?php echo $mobile->mobile_no; ?>"></td>
                      <td>
                        <select class="form-control" id="ddlMobileSendSms<?php echo $mobile->id;?>" name="ddlMobileSendSms<?php echo $mobile->id;?>">
                          <option value = "1" <?php if ($mobile->send_sms == 1) echo 'selected="selected"'; ?> >Yes</option>
                          <option value = "0" <?php if ($mobile->send_sms == 0) echo 'selected="selected"'; ?> >No</option>
                        </select>
                      </td>
                      <td>
                        <select class="form-control" id="ddlMobileWhatsapp<?php echo $mobile->id;?>" name="ddlMobileWhatsapp<?php echo $mobile->id;?>">
                          <option value = "1" <?php if ($mobile->whatsapp == 1) echo 'selected="selected"'; ?> >Yes</option>
                          <option value = "0" <?php if ($mobile->whatsapp == 0) echo 'selected="selected"'; ?> >No</option>
                        </select>
                      </td>
                      <td><a class="btn btn-xs" style="background: red; color: white;" id="del_mobile" name="del_mobile" data-id="<?php echo $mobile->id; ?>" data-pfc="<?php echo $pfc_no; ?>"> Delete</a></td>
                  </tr>
                <?php
                }
                ?>
                <tr>
                    <td><input type="text" class="form-control" id="txtMobileName" name="txtMobileName" placeholder="Mobile Name" value=""></td>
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
                    <td><a class="btn btn-xs" style="background: blue; color: white;" id="add_mobile" name="add_mobile" data-pfc="<?php echo $pfc_no; ?>" >    Add</a></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
        <div class="row">
          <div class="col-md-6">
            <button type="submit" id="btn_submit_pfc_details" class="btn btn-primary">Save Changes</button>
          </div>
        </div>
        <br/>
        <div class="row">   
          <div class="col-md-12">       
            <h4 class="box-title">Member Details</h4>
            <div style="float: right;">
              <button type="button" id="add_member" data-pfc="<?php echo $pfc_no; ?>" class="btn btn-primary btn-sm mb-3">Add New Member</button>
            </div>
            <br/><br/>
            <table id="dt_unity_family_members" width="100%" class="table table-bordered table-hover">
              <thead width="100%">
                <tr width="100%">
                  <th></th>
                  <th>First Name</th>
                  <th>Middle Name</th>
                  <th>Family Surname</th>
                  <th>Relation With Head</th>
                  <th>Gender</th>
                  <th>Marital Status</th>
                  <th>Birth Date</th>
                  <th>Mobile Number</th>
                  <th>Father in Law Name</th>
                  <th>Father in Law Vatani</th>
                  <th>Active</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody >
                <?php
                foreach ($family_members as $family_member)
                {
                ?>
                  <input type="hidden" id="idsValue" class="idsValue" value="<?php echo $family_member->id; ?>" name="ids" >
                  <tr>
                    <td><img src ="<?php echo $family_member->file_name; ?>" width="50px;"/></td>
                    <td><?php echo $family_member->first_name; ?></td>
                    <td><?php echo $family_member->middle_name; ?></td>
                    <td><?php echo $family_member->family_surname; ?></td>
                    <td><?php echo $family_member->relation; ?></td>
                    <td><?php echo $family_member->gender_name; ?></td>
                    <td><?php echo $family_member->marital_status; ?></td>
                    <td><?php echo $family_member->birthdate; ?></td>
                    <td><?php echo $family_member->mobile_no; ?></td>
                    <td><?php echo $family_member->fil_name; ?></td>
                    <td><?php echo $family_member->fil_vatani; ?></td>
                    <td><?php echo $family_member->active; ?></td>
                    <td><a class="btn btn-xs" style="background: green; color: white;" id="edit_member" name="edit_member" data-id="<?php echo $family_member->id; ?>" data-pfc="<?php echo $pfc_no; ?>" >Edit</a></td>
                  </tr>
                <?php
                }
                ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
      </form>      
      <!-- /.box-body -->
        <div class="box-footer">
          <button type="button" id="btn_back" class="btn btn-primary" onclick="go_back();">Back</button>
        </div>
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
