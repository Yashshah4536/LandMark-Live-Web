<div class="row" >
  <div class="col-md-12">
    <form method="post" class="form-horizontal" id="frm_event" name="frm_event" enctype="multipart/form-data" >
      <div class="box box-primary">
        <div class="box-body">
          <div class="row">
            <!-- Staff Information -->
            <div class="col-md-12">
              <div class="box-body">
                <div class="row">
                  <div class="col-md-6" id="div_txtImage">
                    <label><input type="checkbox" id="chkExhibition" name="chkExhibition" <?php if ($details->is_exhibition == 1) echo "checked"; ?>> Exhibition Event</label>
                  </div>                  
                </div>
                <div class="row">
                  <div class="col-md-6" id="div_txtTitle">
                    <label for="txtTitle">Title<span style="color:red;">*</span></label>
                    <input type="text" class="form-control" id="txtTitle" name="txtTitle" placeholder="Title" value="<?php echo $details->title; ?>" required>
                    <span class="help-block err" id="err_txtTitle"></span>
                  </div>
                  <div class="col-md-6" id="div_txtDescription">
                    <label for="txtDescription">Description<span style="color:red;">*</span></label>
                    <input type="text" class="form-control" id="txtDescription" name="txtDescription" placeholder="Description" value="<?php echo $details->description; ?>" required>
                    <span class="help-block err" id="err_txtDescription"></span>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-6" id="div_txtAddress">
                    <label for="txtAddress">Address<span style="color:red;">*</span></label>
                    <input type="text" class="form-control" id="txtAddress" name="txtAddress" placeholder="Address" value="<?php echo $details->address; ?>" required>
                    <span class="help-block err" id="err_txtAddress"></span>
                  </div>
                  <div class="col-md-6" id="div_txtCity">
                    <label for="txtCity">City<span style="color:red;">*</span></label>
                    <input type="text" class="form-control" id="txtCity" name="txtCity" placeholder="City" value="<?php echo $details->city; ?>" required>
                    <span class="help-block err" id="err_txtCity"></span>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-6" id="div_txtStartDate">
                    <label for="txtStartDate">Start Date<span style="color:red;">*</span></label>
                    <input type="text" class="form-control datepicker" id="txtStartDate" name="txtStartDate" placeholder="Start Date" value="<?php echo $details->sdate; ?>" required>
                    <span class="help-block err" id="err_txtStartDate"></span>
                  </div>
                  <div class="col-md-6" id="div_txtEndDate">
                    <label for="txtEndDate">End Date<span style="color:red;">*</span></label>
                    <input type="text" class="form-control datepicker" id="txtEndDate" name="txtEndDate" placeholder="End Date" value="<?php echo $details->edate; ?>" required>
                    <span class="help-block err" id="err_txtEndDate"></span>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-6" id="div_ddlGroups">
                    <label for="ddlGroups">Groups<span style="color:red;">*</span></label>
                    <select class="form-control select2" id="ddlGroups" name="ddlGroups[]" multiple required>
                    <?php
                    foreach ($groups as $group)
                    {
                      $selected = '';
                      if (in_array($group->id, $details->group_array))
                        $selected = 'selected="selected"';

                      echo '<option value = ' . $group->id . ' ' . $selected . '>' . str_pad($group->id, 2,'0', STR_PAD_LEFT) . $group->group_name . '</option>';
                    }
                    ?>
                    </select>
                    <span class="help-block err" id="err_ddlGroups"></span>
                  </div>
                  <div class="col-md-6" id="div_ddlVolunteers">
                    <label for="ddlVolunteers">Admin Volunteer<span style="color:red;">*</span></label>
                    <select class="form-control select2" id="ddlAdminVolunteer" name="ddlAdminVolunteer" required>
                      <option value="">Select Admin Volunteer</option>
                    <?php
                    foreach ($volunteers as $volunteer)
                    {
                      $selected = '';
                      if ($details->admin_volunteer == $volunteer->id)
                        $selected = 'selected="selected"';

                      echo '<option value = ' . $volunteer->id . ' ' . $selected . '>' . $volunteer->name . '</option>';
                    }
                    ?>
                    </select>
                    <span class="help-block err" id="err_ddlVolunteers"></span>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-6" id="div_txtAgeRangeStart">
                    <label for="txtAgeRangeStart">Age Range Start</label>
                    <input type="text" class="form-control" id="txtAgeRangeStart" name="txtAgeRangeStart" placeholder="Age Range Start" value="<?php echo $details->age_range_start; ?>">
                    <span class="help-block err" id="err_ddlGroups"></span>
                  </div>
                  <div class="col-md-6" id="div_txtAgeRangeEnd">
                    <label for="txtAgeRangeEnd">Age Range End</label>
                    <input type="text" class="form-control" id="txtAgeRangeEnd" name="txtAgeRangeEnd" placeholder="Age Range Start" value="<?php echo $details->age_range_end; ?>">
                    <span class="help-block err" id="err_txtAgeRangeEnd"></span>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-6" id="div_txtOrganizer">
                    <label for="txtOrganizer">Organizer<span style="color:red;">*</span></label>
                    <input type="text" class="form-control" id="txtOrganizer" name="txtOrganizer" placeholder="Organizer" value="<?php echo $details->organizer; ?>" required>
                    <span class="help-block err" id="err_txtOrganizer"></span>
                  </div>
                  <div class="col-md-6" id="div_txtImage">
                    <label for="txtImage">Image</label>
                    <input type="file" class="form-control" id="txtImage" name="txtImage" placeholder="Image">
                    <span class="help-block err" id="err_txtImage"></span>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-3" id="div_txtParticipants">
                    <label for="txtParticipants">Total Participants</label>
                    <input type="text" class="form-control" id="txtParticipants" name="txtParticipants" placeholder="Total Participants" value="<?php echo $details->total_participants; ?>">
                    <span class="help-block err" id="err_txtParticipants"></span>
                  </div>
                  <div class="col-md-3" id="div_txtPStartingNo">
                    <label for="txtPStartingNo">Participant Starting No.</label>
                    <input type="text" class="form-control" id="txtPStartingNo" name="txtPStartingNo" placeholder="Participant Starting Number" value="<?php echo $details->p_starting_no; ?>">
                    <span class="help-block err" id="err_txtPStartingNo"></span>
                  </div>
                  <div class="col-md-3" id="div_ddlMemberSelection">
                    <label for="txtPStartingNo">Member Selection Type</label>
                    <select class="form-control" id="ddlMemberSelection" name="ddlMemberSelection">
                      <?php
                      $selected1 = '';
                      $selected2 = '';
                      
                      if (!empty($details->member_selection_type))
                      {
                        if ($details->member_selection_type == 1)
                          $selected1 = 'selected="selected"';
                        else if ($details->member_selection_type == 2)
                          $selected2 = 'selected="selected"';
                      }
                      ?>
                      <option value="1" <?php echo $selected1; ?>>Multiple</option>
                      <option value="2" <?php echo $selected2; ?>>Single</option>
                    </select>
                    <span class="help-block err" id="err_ddlMemberSelection"></span>
                  </div>
                  <div class="col-md-3" id="div_txtWhatsapToken">
                    <label for="txtWhatsapToken">Whatsapp Mobile Token</label>
                    <input type="text" class="form-control" id="txtWhatsapToken" name="txtWhatsapToken" placeholder="Whatspp Mobile Token" value="<?php echo $details->whatsapp_token; ?>">
                    <span class="help-block err" id="err_txtWhatsapToken"></span>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-6" id="div_txtImage">
                    <label><input type="checkbox" id="chkPaid" name="chkPaid" <?php if ($details->is_paid == 1) echo "checked"; ?> onclick="show_paid_event();"> Paid Event</label>
                  </div>                  
                </div>
                <div class="row" id="divPaidEvent">
                  <div class="col-md-6" id="div_txtAmount">
                    <label for="txtAmount">Amount<span style="color:red;">*</span></label>
                    <input type="text" class="form-control" id="txtAmount" name="txtAmount" placeholder="Amount" onblur="only_number($('#txtAmount'), 'Please enter valid amount.');" value="<?php echo $details->amount; ?>" <?php if ($details->is_paid != 1) echo "disabled"; ?>>
                    <span class="help-block err" id="err_txtAmount"></span>
                  </div>
                  <div class="col-md-6" id="div_ddlVolunteers">
                    <label for="ddlAmountType">Amount Type<span style="color:red;">*</span></label>
                    <select class="form-control" id="ddlAmountType" name="ddlAmountType" <?php if ($details->is_paid != 1) echo "disabled"; ?>>
                      <?php
                      $selected1 = 'selected="selected"';
                      $selected2 = '';
                      
                      if (!empty($details->amount_type))
                      {
                        if ($details->amount_type == 1)
                          $selected1 = 'selected="selected"';
                        else if ($details->amount_type == 2)
                          $selected2 = 'selected="selected"';
                      }
                      ?>
                      <option value="1" <?php echo $selected1; ?>>Per Family</option>
                      <option value="2" <?php echo $selected2; ?>>Per Member</option>
                    </select>
                    <span class="help-block err" id="err_ddlVolunteers"></span>
                  </div>
                  <div class="col-md-4" id="div_txtCancelCharges">
                    <label for="txtCancelCharges">Cancellation Charges</label>
                    <input type="text" class="form-control" id="txtCancelCharges" name="txtCancelCharges" placeholder="Cancellation Charges" value="0.00" <?php if ($details->is_paid != 1) echo "disabled"; ?>>
                    <span class="help-block err" id="err_txtCancelCharges"></span>
                  </div>
                  <div class="col-md-4" id="div_ddlCancelChargeDetail">
                    <label for="ddlCancelChargeDetail">Cancellation Charge Detail</label>
                    <select class="form-control" id="ddlCancelChargeDetail" name="ddlCancelChargeDetail" <?php if ($details->is_paid != 1) echo "disabled"; ?>>
                      <?php
                      $selected1 = 'selected="selected"';
                      $selected2 = '';
                      
                      if (!empty($details->cancel_charge_detail))
                      {
                        if ($details->cancel_charge_detail == 1)
                          $selected1 = 'selected="selected"';
                        else if ($details->cancel_charge_detail == 2)
                          $selected2 = 'selected="selected"';
                      }
                      ?>
                      <option value="1" <?php echo $selected1; ?>>Rs</option>
                      <option value="2" <?php echo $selected2; ?>>Percentage</option>
                    </select>
                    <span class="help-block err" id="err_ddlCancelChargeDetail"></span>
                  </div>
                  <div class="col-md-4" id="div_ddlCancelChargeType">
                    <label for="ddlCancelChargeType">Cancellation Charge Type</label>
                    <select class="form-control" id="ddlCancelChargeType" name="ddlCancelChargeType" <?php if ($details->is_paid != 1) echo "disabled"; ?>>
                      <?php
                      $selected1 = 'selected="selected"';
                      $selected2 = '';
                      
                      if (!empty($details->cancel_charge_type))
                      {
                        if ($details->cancel_charge_type == 1)
                          $selected1 = 'selected="selected"';
                        else if ($details->cancel_charge_type == 2)
                          $selected2 = 'selected="selected"';
                      }
                      ?>
                      <option value="1" <?php echo $selected1; ?>>Per Family</option>
                      <option value="2" <?php echo $selected2; ?>>Per Member</option>
                    </select>
                    <span class="help-block err" id="err_ddlCancelChargeType"></span>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-6">
                  <?php
                  if ($details->image_file != null) 
                  {
                  ?>
                    <img src="<?php echo $details->image_file_path; ?>" width="50%">
                  <?php
                  }
                  ?>
                  </div>
                </div>
                <br/>
                <div class="questionnaire_details">
                  <div class="row">
                    <div class="col-md-6">
                      <h3>Questionnaire</h3>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-5">
                      <label>Field Title</label>
                    </div>
                    <div class="col-md-5">
                      <label>Field Values</label>
                    </div>
                  </div>
                  <?php
                  $count = 0;
                  foreach ($details->questionnaire as $questionnaire) 
                  {
                  ?>
                    <input type="hidden" id="txtFieldId_<?php echo $count; ?>" name="txtFieldId[]" value="<?php echo $questionnaire->id; ?>">
                    <div class="row">
                      <div class="col-md-5">
                        <input type="text" class="form-control" id="txtFieldTitle_<?php echo $count; ?>" name="txtFieldTitle[]" placeholder="Field Title" value="<?php echo $questionnaire->field_title; ?>">
                        <span class="help-block err" id="err_txtAmount"></span>
                      </div>
                      <div class="col-md-5">
                        <input type="text" class="form-control" id="txtFieldValues_<?php echo $count; ?>" name="txtFieldValue[]" placeholder="Field Values" value="<?php echo $questionnaire->field_values; ?>">
                        <span class="help-block err" id="err_txtAmount"></span>
                      </div>
                      <div class="col-md-2">
                        <button type="button" id="btnDeleteQue" class="btn btn-danger" data-id="<?php echo $questionnaire->id; ?>">Delete</button>
                      </div>
                    </div>
                  <?php
                    $count++;
                  }
                  ?>
                  <div class="row">
                    <div class="col-md-5">
                      <input type="text" class="form-control" id="txtFieldTitle_<?php echo $count; ?>" name="txtFieldTitle[]" placeholder="Field Title">
                      <span class="help-block err" id="err_txtAmount"></span>
                    </div>
                    <div class="col-md-5">
                      <input type="text" class="form-control" id="txtFieldValues_<?php echo $count; ?>" name="txtFieldValue[]" placeholder="Field Values">
                      <span class="help-block err" id="err_txtAmount"></span>
                    </div>
                    <div class="col-md-2">
                      <button type="button" id="btnAddQue" class="btn btn-primary" data="<?php echo ($count + 1); ?>">Add New</button>
                    </div>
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
      window.location = SITE_URL + "event";
    }
</script>
