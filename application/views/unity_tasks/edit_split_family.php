<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <!-- /.box-header -->
      <form method="post" class="form-horizontal" id="frm_edit_split_family" name="frm_edit_split_family" enctype="multipart/form-data">
      <div class="box-body">
        <h3 class="box-title">PFC : <?php echo $pfc_no; ?></h3>
        <input type="hidden" id="pfc_no" name="pfc_no" class="form-control" value="<?php echo $pfc_no; ?>" />
        <input type="hidden" id="pfc_id" name="pfc_id" class="form-control" value="<?php echo $pfc_id; ?>" />
        <input type="hidden" id="request_id" name="request_id" class="form-control" value="<?php echo $request_id; ?>" />
        <div class="row">
          <div class="col-md-3">
            <label>First Name<span style="color:red;">*</span></label>
            <input type="text" class="form-control" required id="txtFirstName" name="txtFirstName" placeholder="First Name" value="<?php echo $pfc_details->first_name; ?>">
          </div>
          <div class="col-md-3">
            <label>Middle Name<span style="color:red;">*</span></label>
            <input type="text" class="form-control" required id="txtMiddleName" name="txtMiddleName" placeholder="Middle Name" value="<?php echo $pfc_details->middle_name; ?>">
          </div>
          <div class="col-md-3">
            <label>Grand Father Name<span style="color:red;">*</span></label>
            <input type="text" class="form-control" required id="txtGrandFatherName" name="txtGrandFatherName" placeholder="Grand Father Name" value="<?php echo $pfc_details->grand_father_name; ?>">
          </div>
          <div class="col-md-3">
            <label>Family Surname<span style="color:red;">*</span></label>
            <select class="form-control" id="txtFamilySurname" name="txtFamilySurname" required>
              <option value="">Family Surname</option>
              <?php
              foreach ($family_surnames as $family_surname)
              {
                $selected = '';
                if ($family_surname->name == $pfc_details->family_surname)
                  $selected = 'selected="selected"';

                echo '<option value = "' . $family_surname->id . '" ' . $selected . '>' . $family_surname->name . '</option>';
              }
              ?>
            </select>
          </div>
        </div>
        <div class="row">
          <div class="col-md-3">
            <label>Postal Surname<span style="color:red;">*</span></label>
            <input type="text" class="form-control" required id="txtPostalSurname" name="txtPostalSurname" placeholder="Postal Surname" value="<?php echo $pfc_details->postal_surname; ?>">
          </div>
          <div class="col-md-3">
            <label>Vatani<span style="color:red;">*</span></label>
            <select class="form-control" required id="ddlVatani" name="ddlVatani">
              <option value="">Vatani</option>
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
          </div>
          <div class="col-md-3">
            <label>Sampraday<span style="color:red;">*</span></label>
            <select class="form-control" required id="ddlSampraday" name="ddlSampraday">
            <option value="">Sampraday</option>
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
          </div>
          <div class="col-md-3">
            <label>Gachchh<span style="color:red;">*</span></label>
            <select class="form-control" required id="ddlGachchh" name="ddlGachchh">
            <option value="">Gachchh</option>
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
          </div>
        </div>
        <div class="row">
          <div class="col-md-3">
            <label>Flat/Bungalow No.<span style="color:red;">*</span></label>
            <input type="text" class="form-control" required id="txtAddress1" name="txtAddress1" placeholder="Flat/Bungalow No." value="<?php echo $pfc_details->address1; ?>">
          </div>
          <div class="col-md-3">
            <label>Building/Society Name<span style="color:red;">*</span></label>
            <input type="text" class="form-control" required id="txtAddress2" name="txtAddress2" placeholder="Building/Society Name" value="<?php echo $pfc_details->address2; ?>">
          </div>
          <div class="col-md-3">
            <label>Road/Area Name<span style="color:red;">*</span></label>
            <input type="text" class="form-control" required id="txtAddress3" name="txtAddress3" placeholder="Road/Area Name" value="<?php echo $pfc_details->address3; ?>">
          </div>
          <div class="col-md-3">
            <label>Sub City</label>
            <input type="text" class="form-control" id="txtSubCity" name="txtSubCity" placeholder="Sub City" value="<?php echo $pfc_details->sub_city; ?>">
          </div>
        </div>
        <div class="row">
          <div class="col-md-3">
            <label>City<span style="color:red;">*</span></label>
            <input type="text" class="form-control" required id="txtCity" name="txtCity" placeholder="City" value="<?php echo $pfc_details->city; ?>">
          </div>
          <div class="col-md-3">
            <label>State<span style="color:red;">*</span></label>
            <input type="text" class="form-control" required id="txtState" name="txtState" placeholder="State" value="<?php echo $pfc_details->state; ?>">
          </div>
          <div class="col-md-3">
            <label>Country<span style="color:red;">*</span></label>
            <input type="text" class="form-control" required id="txtCountry" name="txtCountry" placeholder="Country" value="<?php echo $pfc_details->country; ?>">
          </div>
          <div class="col-md-3">
            <label>Pincode<span style="color:red;">*</span></label>
            <input type="text" class="form-control" required id="txtPincode" name="txtPincode" placeholder="Pincode" value="<?php echo $pfc_details->pincode; ?>">
          </div>
        </div>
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
                      <td><a class = "btn default btn-xs bg-red" id="del_landline_new" name="del_landline_new" data-id="<?php echo $landline->id; ?>" data-pfc-id="<?php echo $pfc_id; ?>"><i class="fa fa-trash i_link" title="Delete Landline"> Delete</i></a></td>
                  </tr>
                <?php
                }
                ?>
                <tr>
                    <td><input type="text" class="form-control" id="txtLandlineName" name="txtLandlineName" placeholder="Landline Name" value=""></td>
                    <td><input type="text" class="form-control" id="txtLandlineNo" name="txtLandlineNo" placeholder="Landline Number" value=""></td>
                    <td><a class = "btn default btn-xs bg-blue" id="add_landline_new" name="add_landline_new" data-pfc-id="<?php echo $pfc_id; ?>" ><i class="fa fa-plus i_link" title="Add Landline">    Add</i></a></td>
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
                          <option value = "1" <?php if ($email->send_email == 1) echo 'selected="selected"';?>>Yes</option>
                          <option value = "0" <?php if ($email->send_email == 0) echo 'selected="selected"';?>>No</option>
                        </select>
                      </td>
                      <td><a class = "btn default btn-xs bg-red" id="del_email_new" name="del_email_new" data-id="<?php echo $email->id; ?>" data-pfc-id="<?php echo $pfc_id; ?>"><i class="fa fa-trash i_link" title="Delete Email"> Delete</i></a></td>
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
                    <td><a class = "btn default btn-xs bg-blue" id="add_email_new" name="add_email_new" data-pfc-id="<?php echo $pfc_id; ?>" ><i class="fa fa-plus i_link" title="Add Email">    Add</i></a></td>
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
                      <td>
                        <select class="form-control mname" id="ddlMobileName<?php echo $mobile->id;?>" name="ddlMobileName<?php echo $mobile->id;?>">
                          <option value = "Head" <?php if ($mobile->mobile_name == 'Head') echo 'selected="selected"';?>>Head</option>
                          <option value = "Family Member" <?php if ($mobile->mobile_name == 'Family Member') echo 'selected="selected"';?> >Family Member</option>
                        </select>
                      </td>
                      <td><input type="text" class="form-control" id="txtMobileNo<?php echo $mobile->id;?>" name="txtMobileNo<?php echo $mobile->id;?>" placeholder="Mobile Number" value="<?php echo $mobile->mobile_no; ?>"></td>
                      <td>
                        <select class="form-control" id="ddlMobileSendSms<?php echo $mobile->id;?>" name="ddlMobileSendSms<?php echo $mobile->id;?>">
                          <option value = "1" <?php if ($mobile->send_sms == 1) echo 'selected="selected"';?>>Yes</option>
                          <option value = "0" <?php if ($mobile->send_sms == 0) echo 'selected="selected"';?>>No</option>
                        </select>
                      </td>
                      <td>
                        <select class="form-control" id="ddlMobileWhatsapp<?php echo $mobile->id;?>" name="ddlMobileWhatsapp<?php echo $mobile->id;?>">
                          <option value = "1" <?php if ($mobile->whatsapp == 1) echo 'selected="selected"';?>>Yes</option>
                          <option value = "0" <?php if ($mobile->whatsapp == 0) echo 'selected="selected"';?>>No</option>
                        </select>
                      </td>
                      <td><a class = "btn default btn-xs bg-red" id="del_mobile_new" name="del_mobile_new" data-id="<?php echo $mobile->id; ?>" data-pfc-id="<?php echo $pfc_id; ?>"><i class="fa fa-trash i_link" title="Delete Mobile"> Delete</i></a></td>
                  </tr>
                <?php
                }
                ?>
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
                    <td><a class = "btn default btn-xs bg-blue" id="add_mobile_new" name="add_mobile_new" data-pfc-id="<?php echo $pfc_id; ?>" ><i class="fa fa-plus i_link" title="Add Mobile">    Add</i></a></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
        <div class="row">   
          <div class="col-md-12" style="position: relative; overflow: auto;width: 100%;">       
            <h4 class="box-title">Member Details</h4>
            <table id="dt_unity_family_members" width="100%" class="table table-bordered table-hover">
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
                foreach ($family_members as $family_member)
                {
                ?>
                  <input type="hidden" id="ids" name="ids" class="ids" value="<?php echo $family_member->id; ?>" >
                  <input type="hidden" id="names" name="ids" class="names" value="<?php echo $family_member->first_name; ?>" >
                  <input type="hidden" id="display_orders" name="display_orders" class="display_orders" value="<?php echo $family_member->display_order; ?>" >
                  <tr>
                    <td><img src ="<?php echo $family_member->file_name; ?>" width="50px;"/></td>
                    <td><?php echo $family_member->first_name; ?></td>
                    <td><?php echo $family_member->middle_name; ?></td>
                    <td><?php echo $family_member->family_surname; ?></td>
                    <td>
                        <select class="form-control relation" required id="ddlRelationWithHead<?php echo $family_member->id; ?>" name="ddlRelationWithHead<?php echo $family_member->id; ?>">
                        <option value="">Select Relation</option>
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
                        <select class="form-control" required id="ddlOrder<?php echo $family_member->id; ?>" name="ddlOrder<?php echo $family_member->id; ?>" data-id="<?php echo $family_member->id; ?>" onchange="update_orders(this);">
                        <option value="-1">Select Order</option>
                        <option value="0" <?php if ($family_member->display_order - 1 == 0) echo 'selected="selected"'; ?>></option>
                        <?php
                        foreach ($family_members as $family_order)
                        {
                            $selected = '';
                            if ($family_order->display_order == $family_member->display_order - 1)
                            {
                              $selected = 'selected = "selected"';
                            }

                            echo '<option value = "' . $family_order->display_order . '" ' . $selected . '>' . $family_order->first_name . '</option>';
                        }
                        ?>
                        </select>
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
