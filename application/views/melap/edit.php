<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <!-- /.box-header -->
      <form method="post" class="form-horizontal" id="frm_melap_modification" name="frm_melap_modification" enctype="multipart/form-data">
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
        <div class="row">
          <div class="col-md-8">
            <h3 class="box-title">SN : <?php echo $details->SN; ?></h3>
            <input type="hidden" id="txtId" name="txtId" value="<?php echo $details->id; ?>">
            <input type="hidden" id="txtSN" name="txtSN" value="<?php echo $details->SN; ?>">
            <div class="row">
              <div class="col-md-4">
                <?php $style = $details->Sex != $m_details->Sex ? 'style="color: red;"' : ''; ?>
                <label <?php echo $style; ?>>1.Gender<span style="color:red;">*</span></label>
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
                <?php $style = $details->Candidate_Name != $m_details->Candidate_Name ? 'style="color: red;"' : ''; ?>
                <label <?php echo $style; ?>>2.Candidate Name<span style="color:red;">*</span></label>
                <input type="text" class="form-control" id="txtName" name="txtName" placeholder="Candidate Name" value="<?php echo $details->Candidate_Name; ?>" required>
                <span class="help-block err"></span>
              </div>
              <div class="col-md-4">
                <?php $style = $details->Father_Name != $m_details->Father_Name ? 'style="color: red;"' : ''; ?>
                <label <?php echo $style; ?>>3.Father Name<span style="color:red;">*</span></label>
                <input type="text" class="form-control" id="txtFatherName" name="txtFatherName" placeholder="Father Name" value="<?php echo $details->Father_Name; ?>" required>
                <span class="help-block err"></span>
              </div>
            </div>
            <div class="row">
              <div class="col-md-4">
                <?php $style = $details->Grand_Father != $m_details->Grand_Father ? 'style="color: red;"' : ''; ?>
                <label <?php echo $style; ?>>4.Grand Father Name<span style="color:red;">*</span></label>
                <input type="text" class="form-control" id="txtGrandFatherName" name="txtGrandFatherName" placeholder="Grand Father Name" value="<?php echo $details->Grand_Father; ?>" required>
                <span class="help-block err"></span>
              </div>
              <div class="col-md-4">
                <?php $style = $details->Great_Grand_Father != $m_details->Great_Grand_Father ? 'style="color: red;"' : ''; ?>
                <label <?php echo $style; ?>>5.Great GrandFather Name<span style="color:red;">*</span></label>
                <input type="text" class="form-control" id="txtGreatGrandFatherName" name="txtGreatGrandFatherName" placeholder="Great GrandFather Name" value="<?php echo $details->Great_Grand_Father; ?>" required>
                <span class="help-block err"></span>
              </div>
              <div class="col-md-4">
                <?php $style = $details->Family_Surname != $m_details->Family_Surname ? 'style="color: red;"' : ''; ?>
                <label <?php echo $style; ?>>6.Family Surname<span style="color:red;">*</span></label>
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
                <?php $style = $details->Postal_Surname != $m_details->Postal_Surname ? 'style="color: red;"' : ''; ?>
                <label <?php echo $style; ?>>7.Postal Surname</label>
                <input type="text" class="form-control" id="txtPostalSurname" name="txtPostalSurname" placeholder="Postal Surname" value="<?php echo $details->Postal_Surname; ?>">
                <span class="help-block err"></span>
              </div>
              <div class="col-md-4">
                <?php $style = $details->Mother_Name != $m_details->Mother_Name ? 'style="color: red;"' : ''; ?>
                <label <?php echo $style; ?>>8.Mother Name<span style="color:red;">*</span></label>
                <input type="text" class="form-control" id="txtMotherName" name="txtMotherName" placeholder="Mother Name" value="<?php echo $details->Mother_Name; ?>" required>
                <span class="help-block err"></span>
              </div>
              <div class="col-md-4">
                <?php $style = $details->Grand_Mother != $m_details->Grand_Mother ? 'style="color: red;"' : ''; ?>
                <label <?php echo $style; ?>>9.Grand Mother Name<span style="color:red;">*</span></label>
                <input type="text" class="form-control" id="txtGrandMotherName" name="txtGrandMotherName" placeholder="Grand Mother Name" value="<?php echo $details->Grand_Mother; ?>" required>
                <span class="help-block err"></span>
              </div>
            </div>
            <div class="row">
              <div class="col-md-4">
                <?php $style = $details->No_Of_Brothers != $m_details->No_Of_Brothers ? 'style="color: red;"' : ''; ?>
                <label <?php echo $style; ?>>10.No Of Brothers(Except Candidate)</label>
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
                <?php $style = $details->No_Of_Sisters != $m_details->No_Of_Sisters ? 'style="color: red;"' : ''; ?>
                <label <?php echo $style; ?>>11.No Of Sisters</label>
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
                <?php $style = $details->Native_Place != $m_details->Native_Place ? 'style="color: red;"' : ''; ?>
                <label <?php echo $style; ?>>12.Candidate Native<span style="color:red;">*</span></label>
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
                <?php $style = $details->Gachchh != $m_details->Gachchh ? 'style="color: red;"' : ''; ?>
                <label <?php echo $style; ?>>13.Gachchh<span style="color:red;">*</span></label>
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
                <?php $style = $details->birthdate != $m_details->birthdate ? 'style="color: red;"' : ''; ?>
                <label <?php echo $style; ?>>14.Date Of Birth<span style="color:red;">*</span></label>
                <input type="text" class="form-control datepicker" id="txtBirthDate" name="txtBirthDate" placeholder="Date of Birth" value="<?php echo $details->birthdate ?>" required>
                <span class="help-block err"></span>
              </div>
            </div>
            <div class="row">
              <div class="col-md-4">
                <?php $style = $details->Height != $m_details->Height ? 'style="color: red;"' : ''; ?>
                <label <?php echo $style; ?>>15.Height<span style="color:red;">*</span></label>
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
                <?php $style = $details->Maritial_Status != $m_details->Maritial_Status ? 'style="color: red;"' : ''; ?>
                <label <?php echo $style; ?>>16.Marital Status<span style="color:red;">*</span></label>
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
                <?php $style = $details->Food != $m_details->Food ? 'style="color: red;"' : ''; ?>
                <label <?php echo $style; ?>>17.Food<span style="color:red;">*</span></label>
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
                <?php $style = $details->Study_Running != $m_details->Study_Running ? 'style="color: red;"' : ''; ?>
                <label <?php echo $style; ?>>18.Running Study Details</label>
                <input type="text" class="form-control" id="txtStudyDetail" name="txtStudyDetail" placeholder="Study Detail" value="<?php echo $details->Study_Running; ?>">
                <span class="help-block err"></span>
              </div>
              <div class="col-md-4">
                <?php $style = $details->Degree != $m_details->Degree ? 'style="color: red;"' : ''; ?>
                <label <?php echo $style; ?>>19.Degree<span style="color:red;">*</span></label>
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
                <?php $style = $details->Degree_Details != $m_details->Degree_Details ? 'style="color: red;"' : ''; ?>
                <label <?php echo $style; ?>>20.Degree Details</label>
                <input type="text" class="form-control" id="txtDegreeDetail" name="txtDegreeDetail" placeholder="Degree Detail" value="<?php echo $details->Degree_Details; ?>">
                <span class="help-block err"></span>
              </div>
            </div>
            <div class="row">
              <div class="col-md-4">
                <?php $style = $details->Blood_Group != $m_details->Blood_Group ? 'style="color: red;"' : ''; ?>
                <label <?php echo $style; ?>>21.Blood Group<span style="color:red;">*</span></label>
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
                <?php $style = $details->Special != $m_details->Special ? 'style="color: red;"' : ''; ?>
                <label <?php echo $style; ?>>22.Physical Disablity</label><br/>
                <input type="checkbox" id="cbSpecial" name="cbSpecial" value="1" <?php if ($details->Special == 'Yes') echo 'checked'; ?> >
                <span class="help-block err"></span>
              </div>
            </div>
            <div class="row">
              <div class="col-md-4">
                <?php $style = $details->Present_Work != $m_details->Present_Work ? 'style="color: red;"' : ''; ?>
                <label <?php echo $style; ?>>23.Candidate Present Work<span style="color:red;">*</span></label>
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
                <?php $style = $details->Type_Of_Business != $m_details->Type_Of_Business ? 'style="color: red;"' : ''; ?>
                <label <?php echo $style; ?>>24.Type of Business</label>
                <input type="text" class="form-control" id="txtBusinessType" name="txtBusinessType" placeholder="" value="<?php echo $details->Type_Of_Business; ?>">
                <span class="help-block err"></span>
              </div>
              <div class="col-md-4">
                <?php $style = $details->Business_Company_Name != $m_details->Business_Company_Name ? 'style="color: red;"' : ''; ?>
                <label <?php echo $style; ?>>25.Business Company Name</label>
                <input type="text" class="form-control" id="txtBusinessCompanyName" name="txtBusinessCompanyName" placeholder="" value="<?php echo $details->Business_Company_Name; ?>">
                <span class="help-block err"></span>
              </div>
            </div>
            <div class="row">
              <div class="col-md-4">
                <?php $style = $details->Type_Of_Job != $m_details->Type_Of_Job ? 'style="color: red;"' : ''; ?>
                <label <?php echo $style; ?>>26.Type Of Job</label>
                <input type="text" class="form-control" id="txtJobType" name="txtJobType" placeholder="" value="<?php echo $details->Type_Of_Job; ?>">
                <span class="help-block err"></span>
              </div>
              <div class="col-md-4">
                <?php $style = $details->Post_Of_Job != $m_details->Post_Of_Job ? 'style="color: red;"' : ''; ?>
                <label <?php echo $style; ?>>27.Job Post</label>
                <input type="text" class="form-control" id="txtJobPost" name="txtJobPost" placeholder="" value="<?php echo $details->Post_Of_Job; ?>">
                <span class="help-block err"></span>
              </div>
              <div class="col-md-4">
                <?php $style = $details->Job_Company_Name != $m_details->Job_Company_Name ? 'style="color: red;"' : ''; ?>
                <label <?php echo $style; ?>>28.Job Company Name</label>
                <input type="text" class="form-control" id="txtJobCompanyName" name="txtJobCompanyName" placeholder="" value="<?php echo $details->Job_Company_Name; ?>">
                <span class="help-block err"></span>
              </div>
            </div>
            <div class="row">
              <div class="col-md-4">
                <?php $style = $details->Stay_City != $m_details->Stay_City ? 'style="color: red;"' : ''; ?>
                <label <?php echo $style; ?>>29.Stay City<span style="color:red;">*</span></label>
                <input type="text" class="form-control" id="txtStayCity" name="txtStayCity" placeholder="" value="<?php echo $details->Stay_City; ?>" required>
                <span class="help-block err"></span>
              </div>
              <div class="col-md-4">
                <?php $style = $details->Stay_Country != $m_details->Stay_Country ? 'style="color: red;"' : ''; ?>
                <label <?php echo $style; ?>>30.Stay Country<span style="color:red;">*</span></label>
                <input type="text" class="form-control" id="txtStayCountry" name="txtStayCountry" placeholder="" value="<?php echo $details->Stay_Country; ?>" required>
                <span class="help-block err"></span>
              </div>
            </div>
            <div class="row">
              <div class="col-md-4">
                <?php $style = $details->Janmakshar != $m_details->Janmakshar ? 'style="color: red;"' : ''; ?>
                <label <?php echo $style; ?>>31.Believe in Janmakshar<span style="color:red;">*</span></label>
                <select class="form-control" id="ddlJanmakshar" name="ddlJanmakshar" required>
                  <option value="">Select</option>
                  <option value="Yes" <?php if ($details->Janmakshar == 'Yes') echo 'selected'; ?>>Yes</option>
                  <option value="No" <?php if ($details->Janmakshar == 'No') echo 'selected'; ?>>No</option>
                  <option value="Anything" <?php if ($details->Janmakshar == 'Anything') echo 'selected'; ?>>Anything</option>
                </select>
                <span class="help-block err"></span>
              </div>
              <div class="col-md-4">
                <?php $style = $details->Kundali_Melap != $m_details->Kundali_Melap ? 'style="color: red;"' : ''; ?>
                <label <?php echo $style; ?>>32.Wish to Match Janmakshar<span style="color:red;">*</span></label>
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
                <?php $style = $details->Mosal_Grand_Father != $m_details->Mosal_Grand_Father ? 'style="color: red;"' : ''; ?>
                <label <?php echo $style; ?>>33.Mosal Grandfather Name<span style="color:red;">*</span></label>
                <input type="text" class="form-control" id="txtMosalGrandfatherName" name="txtMosalGrandfatherName" value="<?php echo $details->Mosal_Grand_Father; ?>" required>
                <span class="help-block err"></span>
              </div>
              <div class="col-md-4">
                <?php $style = $details->Mosal_Great_Grand_Father != $m_details->Mosal_Great_Grand_Father ? 'style="color: red;"' : ''; ?>
                <label <?php echo $style; ?>>34.Mosal Great Grandfather Name<span style="color:red;">*</span></label>
                <input type="text" class="form-control" id="txtMosalGreatGrandfatherName" name="txtMosalGreatGrandfatherName" value="<?php echo $details->Mosal_Great_Grand_Father; ?>" required>
                <span class="help-block err"></span>
              </div>
              <div class="col-md-4">
                <?php $style = $details->Mosal_Grand_Mother != $m_details->Mosal_Grand_Mother ? 'style="color: red;"' : ''; ?>
                <label <?php echo $style; ?>>35.Mosal Grandmother Name<span style="color:red;">*</span></label>
                <input type="text" class="form-control" id="txtMosalGrandmotherName" name="txtMosalGrandmotherName" value="<?php echo $details->Mosal_Grand_Mother; ?>" required>
                <span class="help-block err"></span>
              </div>
            </div>
            <div class="row">
              <div class="col-md-4">
                <?php $style = $details->Mosal_Family_Surname != $m_details->Mosal_Family_Surname ? 'style="color: red;"' : ''; ?>
                <label <?php echo $style; ?>>36.Mosal Family Surname<span style="color:red;">*</span></label>
                <input type="text" class="form-control" id="txtMosalFamilySurname" name="txtMosalFamilySurname" value="<?php echo $details->Mosal_Family_Surname; ?>" required>
                <span class="help-block err"></span>
              </div>
              <div class="col-md-4">
                <?php $style = $details->Mosal_Native != $m_details->Mosal_Native ? 'style="color: red;"' : ''; ?>
                <label <?php echo $style; ?>>37.Mosal Native<span style="color:red;">*</span></label>
                <input type="text" class="form-control" id="txtMosalNative" name="txtMosalNative" value="<?php echo $details->Mosal_Native; ?>" required>
                <span class="help-block err"></span>
              </div>
              <div class="col-md-4">
                <?php $style = $details->Mosal_Religion != $m_details->Mosal_Religion ? 'style="color: red;"' : ''; ?>
                <label <?php echo $style; ?>>38.Mosal Religion<span style="color:red;">*</span></label>
                <input type="text" class="form-control" id="txtMosalReligion" name="txtMosalReligion" value="<?php echo $details->Mosal_Religion; ?>" required>
                <span class="help-block err"></span>
              </div>
            </div>
            <div class="row">
              <div class="col-md-4">
                <?php $style = $details->Vadil_Name != $m_details->Vadil_Name ? 'style="color: red;"' : ''; ?>
                <label <?php echo $style; ?>>39.Responsible Contact Person<span style="color:red;">*</span></label>
                <input type="text" class="form-control" id="txtResponsibleContactPerson" name="txtResponsibleContactPerson" value="<?php echo $details->Vadil_Name; ?>" required>
                <span class="help-block err"></span>
              </div>
              <div class="col-md-4">
                <?php $style = $details->Relation != $m_details->Relation ? 'style="color: red;"' : ''; ?>
                <label <?php echo $style; ?>>40.Relation with Candidate</label>
                <input type="text" class="form-control" id="txtRelation" name="txtRelation" value="<?php echo $details->Relation; ?>">
                <span class="help-block err"></span>
              </div>
            </div>
            <div class="row">
              <div class="col-md-4">
                <?php $style = $details->Mobile != $m_details->Mobile ? 'style="color: red;"' : ''; ?>
                <label <?php echo $style; ?>>41.Mobile<span style="color:red;">*</span></label>
                <input type="text" class="form-control" id="txtMobileNumber" name="txtMobileNumber" value="<?php echo $details->Mobile; ?>" required>
                <?php $style = $details->Is_Whatsapp != $m_details->Is_Whatsapp ? 'style="color: red;"' : ''; ?>
                <input type="checkbox" id="cbWhatsapp" name="cbWhatsapp" value="1" <?php if ($details->Is_Whatsapp == 1) echo 'checked'; ?>><label <?php echo $style; ?> for="cbWhatsapp"> Tick if on WhatsApp</label>
                <span class="help-block err"></span>
              </div>
              <div class="col-md-4">
                <?php $style = $details->LandLine != $m_details->LandLine ? 'style="color: red;"' : ''; ?>
                <label <?php echo $style; ?>>42.Landline</label>
                <input type="text" class="form-control" id="txtLandline" name="txtLandline" value="<?php echo $details->LandLine; ?>" >
                <span class="help-block err"></span>
              </div>
              <div class="col-md-4">
                <?php $style = $details->Landmark_Pfc != $m_details->Landmark_Pfc ? 'style="color: red;"' : ''; ?>
                <label <?php echo $style; ?>>43.Landmark Pfc<span style="color:red;">*</span></label>
                <input type="text" class="form-control" id="txtLandmarkPfc" name="txtLandmarkPfc" value="<?php echo $details->Landmark_Pfc; ?>" required>
                <span class="help-block err"></span>
              </div>
            </div>
            <br/>
            <div class="row">
              <div class="col-md-4">
                <?php $style = $details->Candidate_Photo != "" && $details->Candidate_Photo != $m_details->Candidate_Photo ? 'style="color: red;"' : ''; ?>
                <label <?php echo $style; ?>>44.Candidate Photo<span style="color:red;">*</span></label>
                <input type="file" class="form-control" id="txtCandidatePhoto" name="txtCandidatePhoto" accept="image/jpeg">
                <br/>
                <a href="<?php echo $m_details->Candidate_Photo_Url; ?>">
                  <img src="<?php echo $m_details->Candidate_Photo_Url; ?>" class="img-rounded img-responsive" width="80%">
                </a>
                <br/><br/>
                <a href="<?php echo $details->Candidate_Photo_Url; ?>">
                  <img src="<?php echo $details->Candidate_Photo_Url; ?>" class="img-rounded img-responsive" width="80%">
                </a>
                <span class="help-block err"></span>
              </div>
              <div class="col-md-4">
                <?php $style = $details->Candidate_Father_Photo != "" && $details->Candidate_Father_Photo != $m_details->Candidate_Father_Photo ? 'style="color: red;"' : ''; ?>
                <label <?php echo $style; ?>>45.Candidate Father Photo<span style="color:red;">*</span></label>
                <input type="file" class="form-control" id="txtCandidateFatherPhoto" name="txtCandidateFatherPhoto" accept="image/jpeg">
                <br/>
                <a href="<?php echo $m_details->Candidate_Father_Photo_Url; ?>">
                  <img src="<?php echo $m_details->Candidate_Father_Photo_Url; ?>" class="img-rounded img-responsive" width="80%">
                </a>
                <br/><br/>
                <a href="<?php echo $details->Candidate_Father_Photo_Url; ?>">
                  <img src="<?php echo $details->Candidate_Father_Photo_Url; ?>" class="img-rounded img-responsive" width="80%">
                </a>
                <span class="help-block err"></span>
              </div>
              <div class="col-md-4">
                <?php $style = $details->Candidate_Mother_Photo != "" && $details->Candidate_Mother_Photo != $m_details->Candidate_Mother_Photo ? 'style="color: red;"' : ''; ?>
                <label <?php echo $style; ?>>46.Candidate Mother Photo<span style="color:red;">*</span></label>
                <input type="file" class="form-control" id="txtCandidateMotherPhoto" name="txtCandidateMotherPhoto" accept="image/jpeg">
                <br/>
                <a href="<?php echo $m_details->Candidate_Mother_Photo_Url; ?>">
                  <img src="<?php echo $m_details->Candidate_Mother_Photo_Url; ?>" class="img-rounded img-responsive" width="80%">
                </a>
                <br/><br/>
                <a href="<?php echo $details->Candidate_Mother_Photo_Url; ?>">
                  <img src="<?php echo $details->Candidate_Mother_Photo_Url; ?>" class="img-rounded img-responsive" width="80%">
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
            </div>
            <div class="row">
              <div class="col-md-12">
                <label>Remarks</label>
                <textarea class="form-control" id="txtRemarks" name="txtRemarks" placeholder="Remarks" rows="5"><?php echo $details->Remark; ?></textarea>
                <span class="help-block err"></span>
              </div>
            </div>
          </div>
          <br/>
          <div class="col-md-4">
            <h3 class="box-title">Similar Records Found</h3>
            <br/>
            <div class="row">
              <?php
              $cnt = 0;
              foreach ($similar_data as $detail)
              {
              ?>
                <div class="col-md-12" style="text-align: left; margin-bottom: 15px;">
                  <div style="padding: 5px; border-style: solid; border-width: 1px; border-color: gray; border-radius: 10px;">
                    <div class="row">
                      <div class="col-md-4">
                        <a class="img-responsive" href="melap_view_detail.php?sn=c4ca4238a0b923820dcc509a6f75849b" data-fancybox-group="gallery19276" title="">
                          <img src="<?php echo $detail->Candidate_Photo_Url; ?>" alt="" class="img-rounded img-responsive">
                        </a>
                      </div>
                      <div class="col-md-8">
                        <p>
                          <strong><?php echo $detail->SN . ", " . $detail->Candidate_Name; ?></strong>
                          <?php echo " " . $detail->Father_Name . " " . $detail->Family_Surname; ?><br/>
                          <?php echo $detail->Mother_Name; ?><br/>
                          <?php echo $detail->birthdate . ", " . $detail->Height . " ft"; ?><br/>
                          <?php echo $detail->Stay_City . ", " . $detail->Degree; ?><br/><br/>
                          <a href="<?php echo SITE_URL . "social/melap/search/result/details/" . $detail->SN; ?>" class="btn btn-primary btn-sm">View Detail</a>
                        </p>
                      </div>
                    </div>
                  </div>
                </div>
              <?php
                $cnt++;

                if (($cnt % 1) == 0)
                {
                  echo '</div><div class="row">';
                }      
              }  
              ?>
            </div>
          </div>
        </div>
      </div>
      <div class="box-footer">
        <button type="submit" class="btn btn-primary">Approve & SMS</button>
        <button type="button" class="btn btn-primary" onclick="reject_task(<?php echo $details->id; ?>, <?php echo $details->SN; ?>);">Reject & SMS</button>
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
