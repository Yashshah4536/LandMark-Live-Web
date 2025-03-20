<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <!-- /.box-header -->
      <form method="post" class="form-horizontal" id="frm_melap_registration" name="frm_melap_registration" enctype="multipart/form-data">
      <div class="box-body">
        <div class="row">
          <div class="col-md-4">
            <label>1.Gender<span style="color:red;">*</span></label>
            <select class="form-control" id="ddlGender" name="ddlGender" required>
              <option value="">Select Gender</option>
              <?php
              foreach ($genders as $gender)
              {
                  echo '<option value = "' . $gender . '">' . $gender . '</option>';
              }
              ?>
            </select>
            <span class="help-block err"></span>
          </div>
          <div class="col-md-4">
            <label>2.Candidate Name<span style="color:red;">*</span></label>
            <input type="text" class="form-control" id="txtName" name="txtName" placeholder="Candidate Name" value="" required>
            <span class="help-block err"></span>
          </div>
          <div class="col-md-4">
            <label>3.Father Name<span style="color:red;">*</span></label>
            <input type="text" class="form-control" id="txtFatherName" name="txtFatherName" placeholder="Father Name" value="" required>
            <span class="help-block err"></span>
          </div>
        </div>
        <div class="row">
          <div class="col-md-4">
            <label>4.Grand Father Name<span style="color:red;">*</span></label>
            <input type="text" class="form-control" id="txtGrandFatherName" name="txtGrandFatherName" placeholder="Grand Father Name" value="" required>
            <span class="help-block err"></span>
          </div>
          <div class="col-md-4">
            <label>5.Great GrandFather Name<span style="color:red;">*</span></label>
            <input type="text" class="form-control" id="txtGreatGrandFatherName" name="txtGreatGrandFatherName" placeholder="Great GrandFather Name" value="" required>
            <span class="help-block err"></span>
          </div>
          <div class="col-md-4">
            <label>6.Family Surname<span style="color:red;">*</span></label>
            <select class="form-control" id="txtFamilySurname" name="txtFamilySurname" required>
              <option value="">Family Surname</option>
              <?php
              foreach ($family_surnames as $family_surname)
              {
                echo '<option value = "' . $family_surname->id . '" >' . $family_surname->name . '</option>';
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
            <input type="text" class="form-control" id="txtPostalSurname" name="txtPostalSurname" placeholder="Postal Surname" value="">
            <span class="help-block err"></span>
          </div>
          <div class="col-md-4">
            <label>8.Mother Name<span style="color:red;">*</span></label>
            <input type="text" class="form-control" id="txtMotherName" name="txtMotherName" placeholder="Mother Name" value="" required>
            <span class="help-block err"></span>
          </div>
          <div class="col-md-4">
            <label>9.Grand Mother Name<span style="color:red;">*</span></label>
            <input type="text" class="form-control" id="txtGrandMotherName" name="txtGrandMotherName" placeholder="Grand Mother Name" value="" required>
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
                echo '<option value = "' . $i . '" >' . $i . '</option>';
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
                echo '<option value = "' . $i . '" >' . $i . '</option>';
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
                echo '<option value = "' . $vatani->id . '" >' . $vatani->name . '</option>';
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
                echo '<option value = "' . $gachchh->id . '" >' . $gachchh->name . '</option>';
            }
            ?>
              <option value="Jain Other">Jain Other</option>
              <option value="Other Religion">Other Religion</option>
            </select>
            <span class="help-block err"></span>
          </div>
          <div class="col-md-4">
            <label>14.Date Of Birth<span style="color:red;">*</span></label>
            <input type="text" class="form-control datepicker" id="txtBirthDate" name="txtBirthDate" placeholder="Date of Birth" required>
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
                echo '<option value="' . $height[0] . '">' . $height[1] . '</option>';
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
                  echo '<option value = "' . $status . '">' . $status . '</option>';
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
                  echo '<option value = "' . $food . '">' . $food . '</option>';
              }
              ?>
            </select>
            <span class="help-block err"></span>
          </div>
        </div>
        <div class="row">
          <div class="col-md-4">
            <label>18.Running Study Details</label>
            <input type="text" class="form-control" id="txtStudyDetail" name="txtStudyDetail" placeholder="Study Detail" value="">
            <span class="help-block err"></span>
          </div>
          <div class="col-md-4">
            <label>19.Degree<span style="color:red;">*</span></label>
            <select class="form-control" id="ddlDegree" name="ddlDegree" required>
              <option value="">Select</option>
              <?php
              foreach ($degrees as $degree)
              {
                  echo '<option value = "' . $degree . '">' . $degree . '</option>';
              }
              ?>
            </select>
            <span class="help-block err"></span>
          </div>
          <div class="col-md-4">
            <label>20.Degree Details</label>
            <input type="text" class="form-control" id="txtDegreeDetail" name="txtDegreeDetail" placeholder="Degree Detail" value="">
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
                  echo '<option value = "' . $blood_group . '">' . $blood_group . '</option>';
              }
              ?>
            </select>
            <span class="help-block err"></span>
          </div>
          <div class="col-md-4">
            <label>22.Physical Disablity</label><br/>
            <input type="checkbox" id="cbSpecial" name="cbSpecial" value="1">
            <span class="help-block err"></span>
          </div>
        </div>
        <div class="row">
          <div class="col-md-4">
            <label>23.Candidate Present Work<span style="color:red;">*</span></label>
            <select class="form-control" id="ddlPresentWork" name="ddlPresentWork[]" multiple required>
              <option value="Business">Business</option>
              <option value="Job">Job</option>
              <option value="Service">Gruhkarya</option>
              <option value="Study">Study</option>
              <option value="Other">Other</option>
            </select>
            <span class="help-block err"></span>
          </div>
          <div class="col-md-4">
            <label>24.Type of Business</label>
            <input type="text" class="form-control" id="txtBusinessType" name="txtBusinessType" placeholder="" value="">
            <span class="help-block err"></span>
          </div>
          <div class="col-md-4">
            <label>25.Business Company Name</label>
            <input type="text" class="form-control" id="txtBusinessCompanyName" name="txtBusinessCompanyName" placeholder="" value="">
            <span class="help-block err"></span>
          </div>
        </div>
        <div class="row">
          <div class="col-md-4">
            <label>26.Type Of Job</label>
            <input type="text" class="form-control" id="txtJobType" name="txtJobType" placeholder="" value="">
            <span class="help-block err"></span>
          </div>
          <div class="col-md-4">
            <label>27.Job Post</label>
            <input type="text" class="form-control" id="txtJobPost" name="txtJobPost" placeholder="" value="">
            <span class="help-block err"></span>
          </div>
          <div class="col-md-4">
            <label>28.Job Company Name</label>
            <input type="text" class="form-control" id="txtJobCompanyName" name="txtJobCompanyName" placeholder="" value="">
            <span class="help-block err"></span>
          </div>
        </div>
        <div class="row">
          <div class="col-md-4">
            <label>29.Stay City<span style="color:red;">*</span></label>
            <input type="text" class="form-control" id="txtStayCity" name="txtStayCity" placeholder="" value="" required>
            <span class="help-block err"></span>
          </div>
          <div class="col-md-4">
            <label>30.Stay Country<span style="color:red;">*</span></label>
            <input type="text" class="form-control" id="txtStayCountry" name="txtStayCountry" placeholder="" value="" required>
            <span class="help-block err"></span>
          </div>
        </div>
        <div class="row">
          <div class="col-md-4">
            <label>31.Believe in Janmakshar<span style="color:red;">*</span></label>
            <select class="form-control" id="ddlJanmakshar" name="ddlJanmakshar" required>
              <option value="">Select</option>
              <option value="Yes">Yes</option>
              <option value="No">No</option>
              <option value="Anything">Anything</option>
            </select>
            <span class="help-block err"></span>
          </div>
          <div class="col-md-4">
            <label>32.Wish to Match Janmakshar<span style="color:red;">*</span></label>
            <select class="form-control" id="ddlMatchJanmakshar" name="ddlMatchJanmakshar" required>
              <option value="">Select</option>
              <option value="Yes">Yes</option>
              <option value="No">No</option>
              <option value="Anything">Anything</option>
            </select>
            <span class="help-block err"></span>
          </div>
        </div>
        <div class="row">
          <div class="col-md-4">
            <label>33.Mosal Grandfather Name<span style="color:red;">*</span></label>
            <input type="text" class="form-control" id="txtMosalGrandfatherName" name="txtMosalGrandfatherName" value="" required>
            <span class="help-block err"></span>
          </div>
          <div class="col-md-4">
            <label>34.Mosal Great Grandfather Name<span style="color:red;">*</span></label>
            <input type="text" class="form-control" id="txtMosalGreatGrandfatherName" name="txtMosalGreatGrandfatherName" value="" required>
            <span class="help-block err"></span>
          </div>
          <div class="col-md-4">
            <label>35.Mosal Grandmother Name<span style="color:red;">*</span></label>
            <input type="text" class="form-control" id="txtMosalGrandmotherName" name="txtMosalGrandmotherName" value="" required>
            <span class="help-block err"></span>
          </div>
        </div>
        <div class="row">
          <div class="col-md-4">
            <label>36.Mosal Family Surname<span style="color:red;">*</span></label>
            <input type="text" class="form-control" id="txtMosalFamilySurname" name="txtMosalFamilySurname" value="" required>
            <span class="help-block err"></span>
          </div>
          <div class="col-md-4">
            <label>37.Mosal Native<span style="color:red;">*</span></label>
            <input type="text" class="form-control" id="txtMosalNative" name="txtMosalNative" value="" required>
            <span class="help-block err"></span>
          </div>
          <div class="col-md-4">
            <label>38.Mosal Religion<span style="color:red;">*</span></label>
            <input type="text" class="form-control" id="txtMosalReligion" name="txtMosalReligion" value="" required>
            <span class="help-block err"></span>
          </div>
        </div>
        <div class="row">
          <div class="col-md-4">
            <label>39.Responsible Contact Person<span style="color:red;">*</span></label>
            <input type="text" class="form-control" id="txtResponsibleContactPerson" name="txtResponsibleContactPerson" value="" required>
            <span class="help-block err"></span>
          </div>
          <div class="col-md-4">
            <label>40.Relation with Candidate</label>
            <input type="text" class="form-control" id="txtRelation" name="txtRelation" value="">
            <span class="help-block err"></span>
          </div>
        </div>
        <div class="row">
          <div class="col-md-4">
            <label>41.Mobile<span style="color:red;">*</span></label>
            <input type="text" class="form-control" id="txtMobileNumber" name="txtMobileNumber" value="" required>
            <input type="checkbox" id="cbWhatsapp" name="cbWhatsapp" value="1"><label for="cbWhatsapp"> Tick if on WhatsApp</label>
            <span class="help-block err"></span>
          </div>
          <div class="col-md-4">
            <label>42.Landline<span style="color:red;">*</span></label>
            <input type="text" class="form-control" id="txtLandline" name="txtLandline" value="" required>
            <span class="help-block err"></span>
          </div>
          <div class="col-md-4">
            <label>43.Landmark Pfc<span style="color:red;">*</span></label>
            <input type="text" class="form-control" id="txtLandmarkPfc" name="txtLandmarkPfc" value="" required>
            <span class="help-block err"></span>
          </div>
        </div>
        <br/>
        <div class="row">
          <div class="col-md-4">
            <label>44.Candidate Photo<span style="color:red;">*</span></label>
            <input type="file" class="form-control" id="txtCandidatePhoto" name="txtCandidatePhoto" accept="image/jpeg" required>
            <span class="help-block err"></span>
          </div>
          <div class="col-md-4">
            <label>45.Candidate Father Photo<span style="color:red;">*</span></label>
            <input type="file" class="form-control" id="txtCandidateFatherPhoto" name="txtCandidateFatherPhoto" accept="image/jpeg" required>
            <span class="help-block err"></span>
          </div>
          <div class="col-md-4">
            <label>46.Candidate Mother Photo<span style="color:red;">*</span></label>
            <input type="file" class="form-control" id="txtCandidateMotherPhoto" name="txtCandidateMotherPhoto" accept="image/jpeg" required>
            <span class="help-block err"></span>
          </div>
        </div>
      </div>
      <div class="box-footer">
        <button type="submit" class="btn btn-primary">Submit</button>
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
