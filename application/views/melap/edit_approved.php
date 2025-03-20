<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <!-- /.box-header -->
      <form method="post" class="form-horizontal" id="frm_melap_modification_approved" name="frm_melap_modification_approved" enctype="multipart/form-data">
        <?php
        if (empty($details))
        {
        ?>
        <div class="box-body">
          <div class="row">
            <div class="col-md-12">
              <h3>No Details Exists.</h3>
            </div>
          </div>
        </div>
        <?php
        }
        else
        {
        ?>
      <div class="box-body">
        <h3 class="box-title">SN : <?php echo $details->SN; ?></h3>
        <br/>
        <input type="hidden" id="txtSN" name="txtSN" value="<?php echo $details->SN; ?>">
        <div class="row">
          <div class="col-md-4">
            <label>1.Gender<span style="color:red;">*</span></label>
            <select class="form-control" id="ddlGender" name="ddlGender" required>
              <option value="">Select Gender</option>
              <?php
              foreach ($genders as $gender)
              {
                $selected = '';
                if ($details->Sex == $gender)
                  $selected = 'selected="selected"';

                  echo '<option value = "' . $gender . '" ' . $selected . '>' . $gender . '</option>';
              }
              ?>
            </select>
            <span class="help-block err"></span>
          </div>
          <div class="col-md-4">
            <label>2.Candidate Name<span style="color:red;">*</span></label>
            <input type="text" class="form-control" id="txtName" name="txtName" placeholder="Candidate Name" value="<?php echo $details->Candidate_Name; ?>" required>
            <span class="help-block err"></span>
          </div>
          <div class="col-md-4">
            <label>3.Father Name<span style="color:red;">*</span></label>
            <input type="text" class="form-control" id="txtFatherName" name="txtFatherName" placeholder="Father Name" value="<?php echo $details->Father_Name; ?>" required>
            <span class="help-block err"></span>
          </div>
        </div>
        <div class="row">
          <div class="col-md-4">
            <label>4.Grand Father Name<span style="color:red;">*</span></label>
            <input type="text" class="form-control" id="txtGrandFatherName" name="txtGrandFatherName" placeholder="Grand Father Name" value="<?php echo $details->Grand_Father; ?>" required>
            <span class="help-block err"></span>
          </div>
          <div class="col-md-4">
            <label>5.Great GrandFather Name<span style="color:red;">*</span></label>
            <input type="text" class="form-control" id="txtGreatGrandFatherName" name="txtGreatGrandFatherName" placeholder="Great GrandFather Name" value="<?php echo $details->Great_Grand_Father; ?>" required>
            <span class="help-block err"></span>
          </div>
          <div class="col-md-4">
            <label>6.Family Surname<span style="color:red;">*</span></label>
            <select class="form-control" id="txtFamilySurname" name="txtFamilySurname" required>
              <option value="">Family Surname</option>
              <?php
              foreach ($family_surnames as $family_surname)
              {
                $selected = '';
                if ($details->Family_Surname == $family_surname->id)
                  $selected = 'selected="selected"';

                echo '<option value = "' . $family_surname->id . '" '. $selected . '>' . $family_surname->name . '</option>';
              }
              ?>
              <option value="Other">Other</option>
            </select>
            <span class="help-block err"></span>
          </div>
        </div>
        <div class="row">
          <div class="col-md-4">
            <label>7.Postal Surname</label>
            <input type="text" class="form-control" id="txtPostalSurname" name="txtPostalSurname" placeholder="Postal Surname" value="<?php echo $details->Postal_Surname; ?>">
            <span class="help-block err"></span>
          </div>
          <div class="col-md-4">
            <label>8.Mother Name<span style="color:red;">*</span></label>
            <input type="text" class="form-control" id="txtMotherName" name="txtMotherName" placeholder="Mother Name" value="<?php echo $details->Mother_Name; ?>" required>
            <span class="help-block err"></span>
          </div>
          <div class="col-md-4">
            <label>9.Grand Mother Name<span style="color:red;">*</span></label>
            <input type="text" class="form-control" id="txtGrandMotherName" name="txtGrandMotherName" placeholder="Grand Mother Name" value="<?php echo $details->Grand_Mother; ?>" required>
            <span class="help-block err"></span>
          </div>
        </div>
        <div class="row">
          <div class="col-md-4">
            <label>10.No Of Brothers(Except Candidate)</label>
            <select class="form-control" id="ddlBrothers" name="ddlBrothers">
              <option value="">Select</option>
              <?php
              for ($i=0; $i < 10; $i++) 
              { 
                $selected = '';
                if ($details->No_Of_Brothers == $i)
                  $selected = 'selected="selected"';

                echo '<option value = "' . $i . '" ' . $selected . '>' . $i . '</option>';
              }
              ?>
            </select>
            <span class="help-block err"></span>
          </div>
          <div class="col-md-4">
            <label>11.No Of Sisters</label>
            <select class="form-control" id="ddlSisters" name="ddlSisters">
              <option value="">Select</option>
              <?php
              for ($i=0; $i < 10; $i++) 
              { 
                $selected = '';
                if ($details->No_Of_Sisters == $i)
                  $selected = 'selected="selected"';

                echo '<option value = "' . $i . '" ' . $selected . '>' . $i . '</option>';
              }
              ?>
            </select>
            <span class="help-block err"></span>
          </div>
        </div>
        <div class="row">
          <div class="col-md-4">
            <label>12.Candidate Native<span style="color:red;">*</span></label>
            <select class="form-control" required id="ddlNative" name="ddlNative">
              <option value="">Select</option>
              <?php
              foreach ($vatanis as $vatani)
              {
                $selected = '';
                if ($details->Native_Place == $vatani->id)
                  $selected = 'selected="selected"';

                echo '<option value = "' . $vatani->id . '" ' . $selected . '>' . $vatani->name . '</option>';
              }
              ?>
              <option value="Other">Other</option>
            </select>
            <span class="help-block err"></span>
          </div>
          <div class="col-md-4">
            <label>13.Gachchh<span style="color:red;">*</span></label>
            <select class="form-control" required id="ddlGachchh" name="ddlGachchh">
            <option value="">Select</option>
            <?php
            foreach ($gachchhs as $gachchh)
            {
                $selected = '';
                if ($details->Gachchh == $gachchh->id)
                  $selected = 'selected="selected"';

                echo '<option value = "' . $gachchh->id . '" ' . $selected . '>' . $gachchh->name . '</option>';
            }
            ?>
              <option value="Jain Other">Jain Other</option>
              <option value="Other Religion">Other Religion</option>
            </select>
            <span class="help-block err"></span>
          </div>
          <div class="col-md-4">
            <label>14.Date Of Birth<span style="color:red;">*</span></label>
            <input type="text" class="form-control datepicker" id="txtBirthDate" name="txtBirthDate" placeholder="Date of Birth" value="<?php echo $details->birthdate ?>" required>
            <span class="help-block err"></span>
          </div>
        </div>
        <div class="row">
          <div class="col-md-4">
            <label>15.Height<span style="color:red;">*</span></label>
            <select class="form-control" id="ddlHeight" name="ddlHeight" required>
              <option value="">Select</option>
              <?php
              foreach ($heights as $height)
              {
                $selected = '';
                if ($details->Height == $height[0])
                  $selected = 'selected="selected"';

                echo '<option value="' . $height[0] . '" ' . $selected . '>' . $height[1] . '</option>';
              }
              ?>
            </select>
            <span class="help-block err"></span>
          </div>
          <div class="col-md-4">
            <label>16.Marital Status<span style="color:red;">*</span></label>
            <select class="form-control" id="ddlMaritalStatus" name="ddlMaritalStatus" required>
              <option value="">Select</option>
              <?php
              foreach ($marital_status as $status)
              {
                $selected = '';
                if ($details->Maritial_Status == $status)
                  $selected = 'selected="selected"';

                  echo '<option value = "' . $status . '" ' . $selected . '>' . $status . '</option>';
              }
              ?>
            </select>
            <span class="help-block err"></span>
          </div>
          <div class="col-md-4">
            <label>17.Food<span style="color:red;">*</span></label>
            <select class="form-control" id="ddlFood" name="ddlFood">
              <option value="">Select</option>
              <?php
              foreach ($foods as $food)
              {
                $selected = '';
                if ($details->Food == $food)
                  $selected = 'selected="selected"';

                  echo '<option value = "' . $food . '" ' . $selected . '>' . $food . '</option>';
              }
              ?>
            </select>
            <span class="help-block err"></span>
          </div>
        </div>
        <div class="row">
          <div class="col-md-4">
            <label>18.Running Study Details</label>
            <input type="text" class="form-control" id="txtStudyDetail" name="txtStudyDetail" placeholder="Study Detail" value="<?php echo $details->Study_Running; ?>">
            <span class="help-block err"></span>
          </div>
          <div class="col-md-4">
            <label>19.Degree<span style="color:red;">*</span></label>
            <select class="form-control" id="ddlDegree" name="ddlDegree" required>
              <option value="">Select</option>
              <?php
              foreach ($degrees as $degree)
              {
                $selected = '';
                if ($details->Degree == $degree)
                  $selected = 'selected="selected"';

                  echo '<option value = "' . $degree . '" ' . $selected . '>' . $degree . '</option>';
              }
              ?>
            </select>
            <span class="help-block err"></span>
          </div>
          <div class="col-md-4">
            <label>20.Degree Details</label>
            <input type="text" class="form-control" id="txtDegreeDetail" name="txtDegreeDetail" placeholder="Degree Detail" value="<?php echo $details->Degree_Details; ?>">
            <span class="help-block err"></span>
          </div>
        </div>
        <div class="row">
          <div class="col-md-4">
            <label>21.Blood Group<span style="color:red;">*</span></label>
            <select class="form-control" id="ddlBloodGroup" name="ddlBloodGroup">
              <option value="">Select</option>
              <?php
              foreach ($blood_groups as $blood_group)
              {
                $selected = '';
                if ($details->Blood_Group == $blood_group)
                  $selected = 'selected="selected"';

                  echo '<option value = "' . $blood_group . '" ' . $selected . '>' . $blood_group . '</option>';
              }
              ?>
            </select>
            <span class="help-block err"></span>
          </div>
          <div class="col-md-4">
            <label>22.Physical Disablity</label><br/>
            <input type="checkbox" id="cbSpecial" name="cbSpecial" value="1" <?php if ($details->Special == 'Yes') echo 'checked'; ?> >
            <span class="help-block err"></span>
          </div>
        </div>
        <div class="row">
          <div class="col-md-4">
            <label>23.Candidate Present Work<span style="color:red;">*</span></label>
            <select class="form-control" id="ddlPresentWork" name="ddlPresentWork[]" multiple required>
              <?php
              $arr = explode(",", $details->Present_Work);

              foreach ($present_works as $work) 
              {
                $selected = '';
                if (in_array($work, $arr))
                  $selected = 'selected="selected"';

                echo '<option value="' . $work . '" ' . $selected . '>' . $work . '</option>';
              }
              ?>
            </select>
            <span class="help-block err"></span>
          </div>
          <div class="col-md-4">
            <label>24.Type of Business</label>
            <input type="text" class="form-control" id="txtBusinessType" name="txtBusinessType" placeholder="" value="<?php echo $details->Type_Of_Business; ?>">
            <span class="help-block err"></span>
          </div>
          <div class="col-md-4">
            <label>25.Business Company Name</label>
            <input type="text" class="form-control" id="txtBusinessCompanyName" name="txtBusinessCompanyName" placeholder="" value="<?php echo $details->Business_Company_Name; ?>">
            <span class="help-block err"></span>
          </div>
        </div>
        <div class="row">
          <div class="col-md-4">
            <label>26.Type Of Job</label>
            <input type="text" class="form-control" id="txtJobType" name="txtJobType" placeholder="" value="<?php echo $details->Type_Of_Job; ?>">
            <span class="help-block err"></span>
          </div>
          <div class="col-md-4">
            <label>27.Job Post</label>
            <input type="text" class="form-control" id="txtJobPost" name="txtJobPost" placeholder="" value="<?php echo $details->Post_Of_Job; ?>">
            <span class="help-block err"></span>
          </div>
          <div class="col-md-4">
            <label>28.Job Company Name</label>
            <input type="text" class="form-control" id="txtJobCompanyName" name="txtJobCompanyName" placeholder="" value="<?php echo $details->Job_Company_Name; ?>">
            <span class="help-block err"></span>
          </div>
        </div>
        <div class="row">
          <div class="col-md-4">
            <label>29.Stay City<span style="color:red;">*</span></label>
            <input type="text" class="form-control" id="txtStayCity" name="txtStayCity" placeholder="" value="<?php echo $details->Stay_City; ?>" required>
            <span class="help-block err"></span>
          </div>
          <div class="col-md-4">
            <label>30.Stay Country<span style="color:red;">*</span></label>
            <input type="text" class="form-control" id="txtStayCountry" name="txtStayCountry" placeholder="" value="<?php echo $details->Stay_Country; ?>" required>
            <span class="help-block err"></span>
          </div>
        </div>
        <div class="row">
          <div class="col-md-4">
            <label>31.Believe in Janmakshar<span style="color:red;">*</span></label>
            <select class="form-control" id="ddlJanmakshar" name="ddlJanmakshar" required>
              <option value="">Select</option>
              <option value="Yes" <?php if ($details->Janmakshar == 'Yes') echo 'selected'; ?>>Yes</option>
              <option value="No" <?php if ($details->Janmakshar == 'No') echo 'selected'; ?>>No</option>
              <option value="Anything" <?php if ($details->Janmakshar == 'Anything') echo 'selected'; ?>>Anything</option>
            </select>
            <span class="help-block err"></span>
          </div>
          <div class="col-md-4">
            <label>32.Wish to Match Janmakshar<span style="color:red;">*</span></label>
            <select class="form-control" id="ddlMatchJanmakshar" name="ddlMatchJanmakshar" required>
              <option value="">Select</option>
              <option value="Yes" <?php if ($details->Kundali_Melap == 'Yes') echo 'selected'; ?>>Yes</option>
              <option value="No" <?php if ($details->Kundali_Melap == 'No') echo 'selected'; ?>>No</option>
              <option value="Anything" <?php if ($details->Kundali_Melap == 'Anything') echo 'selected'; ?>>Anything</option>
            </select>
            <span class="help-block err"></span>
          </div>
        </div>
        <div class="row">
          <div class="col-md-4">
            <label>33.Mosal Grandfather Name<span style="color:red;">*</span></label>
            <input type="text" class="form-control" id="txtMosalGrandfatherName" name="txtMosalGrandfatherName" value="<?php echo $details->Mosal_Grand_Father; ?>" required>
            <span class="help-block err"></span>
          </div>
          <div class="col-md-4">
            <label>34.Mosal Great Grandfather Name<span style="color:red;">*</span></label>
            <input type="text" class="form-control" id="txtMosalGreatGrandfatherName" name="txtMosalGreatGrandfatherName" value="<?php echo $details->Mosal_Great_Grand_Father; ?>" required>
            <span class="help-block err"></span>
          </div>
          <div class="col-md-4">
            <label>35.Mosal Grandmother Name<span style="color:red;">*</span></label>
            <input type="text" class="form-control" id="txtMosalGrandmotherName" name="txtMosalGrandmotherName" value="<?php echo $details->Mosal_Grand_Mother; ?>" required>
            <span class="help-block err"></span>
          </div>
        </div>
        <div class="row">
          <div class="col-md-4">
            <label>36.Mosal Family Surname<span style="color:red;">*</span></label>
            <input type="text" class="form-control" id="txtMosalFamilySurname" name="txtMosalFamilySurname" value="<?php echo $details->Mosal_Family_Surname; ?>" required>
            <span class="help-block err"></span>
          </div>
          <div class="col-md-4">
            <label>37.Mosal Native<span style="color:red;">*</span></label>
            <input type="text" class="form-control" id="txtMosalNative" name="txtMosalNative" value="<?php echo $details->Mosal_Native; ?>" required>
            <span class="help-block err"></span>
          </div>
          <div class="col-md-4">
            <label>38.Mosal Religion<span style="color:red;">*</span></label>
            <input type="text" class="form-control" id="txtMosalReligion" name="txtMosalReligion" value="<?php echo $details->Mosal_Religion; ?>" required>
            <span class="help-block err"></span>
          </div>
        </div>
        <div class="row">
          <div class="col-md-4">
            <label>39.Responsible Contact Person<span style="color:red;">*</span></label>
            <input type="text" class="form-control" id="txtResponsibleContactPerson" name="txtResponsibleContactPerson" value="<?php echo $details->Vadil_Name; ?>" required>
            <span class="help-block err"></span>
          </div>
          <div class="col-md-4">
            <label>40.Relation with Candidate</label>
            <input type="text" class="form-control" id="txtRelation" name="txtRelation" value="<?php echo $details->Relation; ?>">
            <span class="help-block err"></span>
          </div>
        </div>
        <div class="row">
          <div class="col-md-4">
            <label>41.Mobile<span style="color:red;">*</span></label>
            <input type="text" class="form-control" id="txtMobileNumber" name="txtMobileNumber" value="<?php echo $details->Mobile; ?>" required>
            <input type="checkbox" id="cbWhatsapp" name="cbWhatsapp" value="1" <?php if ($details->Is_Whatsapp == 1) echo 'checked'; ?>><label for="cbWhatsapp"> Tick if on WhatsApp</label>
            <span class="help-block err"></span>
          </div>
          <div class="col-md-4">
            <label>42.Landline</label>
            <input type="text" class="form-control" id="txtLandline" name="txtLandline" value="<?php echo $details->Landline; ?>" >
            <span class="help-block err"></span>
          </div>
          <div class="col-md-4">
            <label>43.Landmark Pfc<span style="color:red;">*</span></label>
            <input type="text" class="form-control" id="txtLandmarkPfc" name="txtLandmarkPfc" value="<?php echo $details->Landmark_Pfc; ?>" required>
            <span class="help-block err"></span>
          </div>
        </div>
        <br/>
        <div class="row">
          <div class="col-md-4">
            <label>44.Candidate Photo<span style="color:red;">*</span></label>
            <input type="file" class="form-control" id="txtCandidatePhoto" name="txtCandidatePhoto" accept="image/jpeg">
            <br/>
            <a href="<?php echo $details->Candidate_Photo_Url; ?>">
              <img src="<?php echo $details->Candidate_Photo_Url; ?>" style="width: 150px;">
            </a>
            <span class="help-block err"></span>
          </div>
          <div class="col-md-4">
            <label>45.Candidate Father Photo<span style="color:red;">*</span></label>
            <input type="file" class="form-control" id="txtCandidateFatherPhoto" name="txtCandidateFatherPhoto" accept="image/jpeg">
            <br/>
            <a href="<?php echo $details->Candidate_Father_Photo_Url; ?>">
              <img src="<?php echo $details->Candidate_Father_Photo_Url; ?>" style="width: 150px;">
            </a>
            <span class="help-block err"></span>
          </div>
          <div class="col-md-4">
            <label>46.Candidate Mother Photo<span style="color:red;">*</span></label>
            <input type="file" class="form-control" id="txtCandidateMotherPhoto" name="txtCandidateMotherPhoto" accept="image/jpeg">
            <br/>
            <a href="<?php echo $details->Candidate_Mother_Photo_Url; ?>">
              <img src="<?php echo $details->Candidate_Mother_Photo_Url; ?>" style="width: 150px;">
            </a>
            <span class="help-block err"></span>
          </div>
        </div>
        <div class="row">
          <div class="col-md-4">
            <label>OTP Mobile</label>
            <input type="text" class="form-control" id="txtOTPMobile" name="txtOTPMobile" value="<?php echo $details->otpmobile; ?>">
            <span class="help-block err"></span>
          </div>
          <div class="col-md-4">
            <label>OTP Email</label>
            <input type="text" class="form-control" id="txtOTPEmail" name="txtOTPEmail" value="<?php echo $details->otpemail; ?>">
            <span class="help-block err"></span>
          </div>
          <div class="col-md-4">
            <label>Active<span style="color:red;">*</span></label>
            <select class="form-control" id="ddlActive" name="ddlActive" required>
              <option value="1" <?php if ($details->Is_Active == '1') echo 'selected'; ?>>Active</option>
              <option value="0" <?php if ($details->Is_Active == '0') echo 'selected'; ?>>Deactive</option>
            </select>
            <span class="help-block err"></span>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12">
            <label>Remarks</label>
            <textarea class="form-control" id="txtRemarks" name="txtRemarks" placeholder="Remarks" rows="5"><?php echo $details->Remark; ?></textarea>
            <span class="help-block err"></span>
          </div>
        </div>
      </div>
      <div class="box-footer">
        <button type="submit" class="btn btn-primary">Update</button>
        <button type="button" id="btn_back" class="btn btn-primary" onclick="go_back();">Back</button>
      </div>
      <?php
        }
      ?>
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
