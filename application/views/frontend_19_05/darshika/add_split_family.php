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
      <form method="post" class="form-horizontal" id="frm_add_split_family" name="frm_add_split_family" enctype="multipart/form-data">
      <div class="box-body">
        <input type="hidden" id="pfc_no" name="pfc_no" class="form-control" value="<?php echo $pfc_no; ?>" />
        <table id="dt_add_family" width="100%" class="table">
          <tbody>
            <tr>
                <td>
                  <label>First Name<span style="color:red;">*</span></label>
                  <select class="form-control" required id="ddlFirstName" name="ddlFirstName" onchange="get_head_details();">
                  <option value="-1"></option>
                  <?php
                  foreach ($members as $member)
                  {
                      echo '<option value = "' . $member->id . '" >' . $member->first_name . '</option>';
                  }
                  ?>
                  </select>
                </td>
                <td>
                  <label>Middle Name<span style="color:red;">*</span></label>
                  <input type="text" class="form-control" required id="txtMiddleName" name="txtMiddleName" placeholder="Middle Name" value="">
                  <select class="form-control" style="display: none;" id="ddlMiddleName" name="ddlMiddleName">
                  <option value="-1"></option>
                  <?php
                  foreach ($members as $member)
                  {
                      echo '<option value = "' . $member->id . '" >' . $member->middle_name . '</option>';
                  }
                  ?>
                  </select>
                </td>
                <td>
                  <label>Grand Father Name<span style="color:red;">*</span></label>
                  <input type="text" class="form-control" required id="txtGrandFatherName" name="txtGrandFatherName" placeholder="Grand Father Name" value="">
                </td>
                <td>
                  <label>Family Surname<span style="color:red;">*</span></label>
                  <input type="text" class="form-control" required id="txtFamilySurname" name="txtFamilySurname" placeholder="Family Surname" value="">
                  <select class="form-control" style="display: none;" id="ddlFamilySurname" name="ddlFamilySurname">
                  <option value="-1"></option>
                  <?php
                  foreach ($members as $member)
                  {
                      echo '<option value = "' . $member->id . '" >' . $member->family_surname . '</option>';
                  }
                  ?>
                  </select>
                </td>
            </tr>
            <tr>
                <td>
                  <label>Postal Surname<span style="color:red;">*</span></label>
                  <input type="text" class="form-control" required id="txtPostalSurname" name="txtPostalSurname" placeholder="Postal Surname" value="<?php echo $pfc_details->postal_surname;?>">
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
                  <input type="text" class="form-control" required id="txtAddress1" name="txtAddress1" placeholder="Flat/Bungalow No." value="">
                </td>
                <td>
                  <label>Building/Society Name<span style="color:red;">*</span></label>
                  <input type="text" class="form-control" required id="txtAddress2" name="txtAddress2" placeholder="Building/Society Name" value="">
                </td>
                <td>
                  <label>Road/Area Name<span style="color:red;">*</span></label>
                  <input type="text" class="form-control" required id="txtAddress3" name="txtAddress3" placeholder="Road/Area Name" value="">
                </td>
                <td>
                  <label>Sub City</label>
                  <input type="text" class="form-control" id="txtSubCity" name="txtSubCity" placeholder="Sub City" value="">
                </td>
            </tr>
            <tr>
                <td>
                  <label>City<span style="color:red;">*</span></label>
                  <input type="text" class="form-control" required id="txtCity" name="txtCity" placeholder="City" value="">
                </td>
                <td>
                  <label>State<span style="color:red;">*</span></label>
                  <input type="text" class="form-control" required id="txtState" name="txtState" placeholder="State" value="">
                </td>
                <td>
                  <label>Country<span style="color:red;">*</span></label>
                  <input type="text" class="form-control" required id="txtCountry" name="txtCountry" placeholder="Country" value="">
                </td>
                <td>
                  <label>Pincode<span style="color:red;">*</span></label>
                  <input type="text" class="form-control" required id="txtPincode" name="txtPincode" placeholder="Pincode" value="">
                </td>
            </tr>
          </tbody>
        </table>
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
                    <td><a class="btn btn-xs" style="background: blue; color: white;" id="add_new_landline" name="add_new_landline">    Add</a></td>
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
                    <td><a class="btn btn-xs" style="background: blue; color: white;" id="add_new_email" name="add_new_email">    Add</a></td>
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
                    <td><a class="btn btn-xs" style="background: blue; color: white;" id="add_new_mobile" name="add_new_mobile">    Add</a></td>
                    <select class="form-control" style="display: none;" id="mobile_name" name="mobile_name">
                    <option value="-1"></option>
                    <?php
                    foreach ($members as $member)
                    {
                        echo '<option value = "' . $member->id . '" >' . $member->first_name . '</option>';
                    }
                    ?>
                    </select>
                    <select class="form-control" style="display: none;" id="mobile_number" name="mobile_number">
                    <option value="-1"></option>
                    <?php
                    foreach ($members as $member)
                    {
                        echo '<option value = "' . $member->id . '" >' . $member->mobile_no . '</option>';
                    }
                    ?>
                    </select>
                    <select class="form-control" style="display: none;" id="mobile_send_sms" name="mobile_send_sms">
                    <option value="-1"></option>
                    <?php
                    foreach ($members as $member)
                    {
                        echo '<option value = "' . $member->id . '" >' . $member->send_sms_name . '</option>';
                    }
                    ?>
                    </select>
                    <select class="form-control" style="display: none;" id="mobile_whatsapp" name="mobile_whatsapp">
                    <option value="-1"></option>
                    <?php
                    foreach ($members as $member)
                    {
                        echo '<option value = "' . $member->id . '" >' . $member->whatsapp_name . '</option>';
                    }
                    ?>
                    </select>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
        <div class="row">   
          <div class="col-md-12" style="overflow-x: auto;">       
            <h4 class="box-title">Member Details</h4>
            <table id="dt_new_members" width="100%" class="table table-bordered table-hover">
              <thead width="100%">
                <tr width="100%">
                  <th></th>
                  <th>First Name</th>
                  <th>Middle Name</th>
                  <th>Family Surname</th>
                  <th>Relation With Head</th>
                  <th>Display Order</th>
                  <th>Gender</th>
                  <th>Marital Status</th>
                  <th>Birth Date</th>
                  <th>Mobile Number</th>
                  <th>Father in Law Name</th>
                  <th>Father in Law Vatani</th>
                  <th>Active</th>
                </tr>
              </thead>
              <tbody >
                <?php
                foreach ($members as $family_member)
                {
                ?>
                  <input type="hidden" id="idsValue" class="idsValue" value="<?php echo $family_member->id; ?>" name="ids" >
                  <tr>
                    <td><img src ="<?php echo $family_member->file_name; ?>" width="50px;"/></td>
                    <td><?php echo $family_member->first_name; ?></td>
                    <td><?php echo $family_member->middle_name; ?></td>
                    <td><?php echo $family_member->family_surname; ?></td>
                    <td>
                        <select class="form-control" required id="ddlRelationWithHead<?php echo $family_member->id; ?>" name="ddlRelationWithHead<?php echo $family_member->id; ?>">
                        <option value="-1">Select Relation</option>
                        <?php
                        foreach ($relations as $relation)
                        {
                            $selected = '';
                            if ($relation->name == $family_member->relation)
                            {
                              $selected = 'selected = "selected"';
                            }

                            echo '<option value = "' . $relation->name . '" ' . $selected . '>' . $relation->name . '</option>';
                        }
                        ?>
                      </select>
                    </td>
                    <td>
                        <select class="form-control" required id="ddlOrder<?php echo $family_member->id; ?>" name="ddlOrder<?php echo $family_member->id; ?>">
                        <option value="-1">Select Order</option>
                        <option value="0" <?php if ($family_member->display_order - 1 == 0) echo 'selected="selected"'; ?>></option>
                        <?php
                        foreach ($members as $family_order)
                        {
                            $selected = '';
                            if ($family_order->display_order == $family_member->display_order - 1)
                            {
                              $selected = 'selected = "selected"';
                            }

                            echo '<option value = "' . $family_order->display_order . '" ' . $selected . '>' . $family_order->first_name . '</option>';
                        }
                        ?>
                    </td>
                    <td><?php echo $family_member->gender_name; ?></td>
                    <td><?php echo $family_member->marital_status; ?></td>
                    <td><?php echo $family_member->birthdate; ?></td>
                    <td><?php echo $family_member->mobile_no; ?></td>
                    <td><?php echo $family_member->fil_name; ?></td>
                    <td><?php echo $family_member->fil_vatani; ?></td>
                    <td><?php echo $family_member->active; ?></td>
                  </tr>
                <?php
                }
                ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
      <div class="box-footer">
        <button type="submit" id="btn_add_split_family" class="btn btn-primary">Submit</button>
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
