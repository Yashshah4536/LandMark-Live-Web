<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <div class="box-body">
        <h3 class="box-title">PFC : <?php echo $pfc_no; ?></h3>
        <div class="row">
          <div class="col-md-3">
            <label>First Name</label>
            <span class="form-control"><?php echo $pfc_details->first_name; ?></span>
          </div>
          <div class="col-md-3">
            <label>Middle Name</label>
            <span class="form-control"><?php echo $pfc_details->middle_name; ?></span>
          </div>
          <div class="col-md-3">
            <label>Grand Father Name</label>
            <span class="form-control"><?php echo $pfc_details->grand_father_name; ?></span>
          </div>
          <div class="col-md-3">
            <label>Family Surname</label>
            <span class="form-control"><?php echo $pfc_details->family_surname; ?></span>
          </div>
        </div>
        <div class="row">
          <div class="col-md-3">
            <label>Postal Surname</label>
            <span class="form-control"><?php echo $pfc_details->postal_surname; ?></span>
          </div>
          <div class="col-md-3">
            <label>Vatani</label>
            <span class="form-control"><?php echo $pfc_details->vatani; ?></span>
          </div>
          <div class="col-md-3">
            <label>Sampraday</label>
            <span class="form-control"><?php echo $pfc_details->sampraday; ?></span>
          </div>
          <div class="col-md-3">
            <label>Gachchh</label>
            <span class="form-control"><?php echo $pfc_details->gachchh; ?></span>
          </div>
        </div>
        <div class="row">
          <div class="col-md-3">
            <label>Flat/Bungalow No.</label>
            <span class="form-control"><?php echo $pfc_details->address1; ?></span>
          </div>
          <div class="col-md-3">
            <label>Building/Society Name</label>
            <span class="form-control"><?php echo $pfc_details->address2; ?></span>
          </div>
          <div class="col-md-3">
            <label>Road/Area Name</label>
            <span class="form-control"><?php echo $pfc_details->address3; ?></span>
          </div>
          <div class="col-md-3">
            <label>Sub City</label>
            <span class="form-control"><?php echo $pfc_details->sub_city; ?></span>
          </div>
        </div>
        <div class="row">
          <div class="col-md-3">
            <label>City</label>
            <span class="form-control"><?php echo $pfc_details->city; ?></span>
          </div>
          <div class="col-md-3">
            <label>State</label>
            <span class="form-control"><?php echo $pfc_details->state; ?></span>
          </div>
          <div class="col-md-3">
            <label>Country</label>
            <span class="form-control"><?php echo $pfc_details->country; ?></span>
          </div>
          <div class="col-md-3">
            <label>Pincode</label>
            <span class="form-control"><?php echo $pfc_details->pincode; ?></span>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12">
            <label>Groups</label>
            <span class="form-control"><?php echo implode(", ", $pfc_details->groups); ?></span>
          </div>
        </div>
        <br/>
        <div class="row">
          <div class="col-md-4">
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
                      <td><?php echo $landline->landline_name; ?></td>
                      <td><?php echo $landline->landline_no; ?></td>
                  </tr>
                <?php
                }
                ?>
              </tbody>
            </table>
            </div>
            <div class="col-md-4">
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
                        <td><?php echo $mobile->mobile_name; ?></td>
                        <td><?php echo $mobile->mobile_no; ?></td>
                        <td><?php echo $mobile->send_sms_name; ?></td>
                        <td><?php echo $mobile->whatsapp_name; ?></td>
                    </tr>
                  <?php
                  }
                  ?>
                </tbody>
              </table>
            </div>
            <div class="col-md-4">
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
                        <td><?php echo $email->email_name; ?></td>
                        <td><?php echo $email->email_address; ?></td>
                        <td><?php echo $email->send_email_name; ?></td>
                    </tr>
                  <?php
                  }
                  ?>
                </tbody>
              </table>
            </div>
          </div>
          <div class="row">   
            <div class="col-md-12">       
              <h4 class="box-title">Member Details</h4>
              <div style="position: relative; overflow: auto;width: 100%;">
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
                    <th>Blood Group</th>
                    <th>Degree</th>
                    <th>Study Detail</th>
                    <th>Present Activity</th>
                    <th>Mobile Number</th>
                    <th>Send SMS</th>
                    <th>Whatsapp</th>
                    <th>Father in Law Name</th>
                    <th>Father in Law Vatani</th>
                    <th>Death Date</th>
                    <th>Active</th>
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
                      <td><?php echo $family_member->blood_group; ?></td>
                      <td><?php echo $family_member->degree; ?></td>
                      <td><?php echo $family_member->study_detail; ?></td>
                      <td><?php echo $family_member->present_activity; ?></td>
                      <td><?php echo $family_member->mobile_no; ?></td>
                      <td><?php echo $family_member->send_sms_name; ?></td>
                      <td><?php echo $family_member->whatsapp_name; ?></td>
                      <td><?php echo $family_member->fil_name; ?></td>
                      <td><?php echo $family_member->fil_vatani; ?></td>
                      <td><?php echo $family_member->death_date; ?></td>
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
        </div>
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
