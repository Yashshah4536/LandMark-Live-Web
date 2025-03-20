<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <div class="box-body">
        <form method="post" class="form-horizontal" id="frm_melap_search" name="frm_melap_search" action="<?php echo SITE_URL ?>social/melap/search/result" enctype="multipart/form-data" >
          <div class="row">
            <div class="col-md-3">
              <label>Serial Number</label>
              <select class="form-control select2" id="ddlNumber" name="ddlNumber">
                <option value="">Select Serial Number</option>
                <?php
                foreach ($numbers as $number)
                {
                    echo '<option value = ' . $number->SN . '>' . $number->SN . '</option>';
                }
                ?>
              </select>
              <span class="help-block err"></span>
            </div>
            <div class="col-md-3">
              <label>Select Gender</label>
              <select class="form-control" id="ddlGender" name="ddlGender">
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
            <div class="col-md-3">
              <label>From Year</label>
              <input type="text" class="form-control" id="txtFromYear" name="txtFromYear" placeholder="From Year">
              <span class="help-block err"></span>
            </div>
            <div class="col-md-3">
              <label>To Year</label>
              <input type="text" class="form-control" id="txtToYear" name="txtToYear" placeholder="To Year">
              <span class="help-block err"></span>
            </div>
          </div>
          <div class="row">
            <div class="col-md-3">
              <label>Candidate Name</label>
              <input type="text" class="form-control" id="txtName" name="txtName" placeholder="Candidate Name">
              <span class="help-block err"></span>
            </div>
            <div class="col-md-3">
              <label>Candidate Father Name</label>
              <input type="text" class="form-control" id="txtFatherName" name="txtFatherName" placeholder="Candidate Father Name">
              <span class="help-block err"></span>
            </div>
            <div class="col-md-3">
              <label>Candidate Mother Name</label>
              <input type="text" class="form-control" id="txtMotherName" name="txtMotherName" placeholder="Candidate Mother Name">
              <span class="help-block err"></span>
            </div>
            <div class="col-md-3">
              <label for="ddlFamilySurname">Family Surname</label>
              <select class="form-control" id="ddlFamilySurname" name="ddlFamilySurname" multiple>
                <?php
                foreach ($family_surnames as $family_surname)
                {
                    echo '<option value = ' . $family_surname->id . '>' . $family_surname->name . '</option>';
                }
                ?>
              </select>
              <span class="help-block err"></span>
            </div>
          </div>
          <div class="row">
            <div class="col-md-3">
              <label>Select Degree</label>
              <select class="form-control" id="ddlDegree" name="ddlDegree" multiple>
                <option value="">Select Degree</option>
                <?php
                foreach ($degrees as $degree)
                {
                    echo '<option value = "' . $degree . '">' . $degree . '</option>';
                }
                ?>
              </select>
              <span class="help-block err"></span>
            </div>
            <div class="col-md-3">
              <label>Select Marital Status</label>
              <select class="form-control" id="ddlMaritalStatus" name="ddlMaritalStatus" multiple>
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
            <div class="col-md-3">
              <label>From Height</label>
              <select class="form-control" id="ddlFromHeight" name="ddlFromHeight">
                <option value="">From Height</option>
                <option value="4.06">4.6ft(137.6 cm)</option>
                <option value="4.07">4.7ft(139.70 cm)</option>
                <option value="4.08">4.8ft(142.24 cm)</option>
                <option value="4.09">4.9ft(144.78 cm)</option>
                <option value="4.10">4.10ft(147.32 cm)</option>
                <option value="4.11">4.11ft(149.86 cm)</option>
                <option value="5.0">5.0ft(152.40 cm)</option>
                <option value="5.01">5.1ft(154.94 cm)</option>
                <option value="5.02">5.2ft(157.48 cm)</option>
                <option value="5.03">5.3ft(160.02 cm)</option>
                <option value="5.04">5.4ft(162.56 cm)</option>
                <option value="5.05">5.5ft(165.10 cm)</option>
                <option value="5.06">5.6ft(167.64 cm)</option>
                <option value="5.07">5.7ft(170.18 cm)</option>
                <option value="5.08">5.8ft(172.72 cm)</option>
                <option value="5.09">5.9ft(175.26 cm)</option>
                <option value="5.10">5.10ft(177.80 cm)</option>
                <option value="5.11">5.11ft(180.34 cm)</option>
                <option value="6.0">6.0ft(182.88 cm)</option>
                <option value="6.01">6.1ft(185.42 cm)</option>
                <option value="6.02">6.2ft(187.96 cm)</option>
                <option value="6.03">6.3ft(190.50 cm)</option>
                <option value="6.04">6.4ft(193.04 cm)</option>
                <option value="6.05">6.5ft(195.58 cm)</option>
                <option value="6.06">6.6ft(198.12 cm)</option>
              </select>
              <span class="help-block err"></span>
            </div>
            <div class="col-md-3">
              <label>To Height</label>
              <select class="form-control" id="ddlToHeight" name="ddlToHeight">
                <option value="">To Height</option>
                <option value="4.06">4.6ft(137.6 cm)</option>
                <option value="4.07">4.7ft(139.70 cm)</option>
                <option value="4.08">4.8ft(142.24 cm)</option>
                <option value="4.09">4.9ft(144.78 cm)</option>
                <option value="4.10">4.10ft(147.32 cm)</option>
                <option value="4.11">4.11ft(149.86 cm)</option>
                <option value="5.0">5.0ft(152.40 cm)</option>
                <option value="5.01">5.1ft(154.94 cm)</option>
                <option value="5.02">5.2ft(157.48 cm)</option>
                <option value="5.03">5.3ft(160.02 cm)</option>
                <option value="5.04">5.4ft(162.56 cm)</option>
                <option value="5.05">5.5ft(165.10 cm)</option>
                <option value="5.06">5.6ft(167.64 cm)</option>
                <option value="5.07">5.7ft(170.18 cm)</option>
                <option value="5.08">5.8ft(172.72 cm)</option>
                <option value="5.09">5.9ft(175.26 cm)</option>
                <option value="5.10">5.10ft(177.80 cm)</option>
                <option value="5.11">5.11ft(180.34 cm)</option>
                <option value="6.0">6.0ft(182.88 cm)</option>
                <option value="6.01">6.1ft(185.42 cm)</option>
                <option value="6.02">6.2ft(187.96 cm)</option>
                <option value="6.03">6.3ft(190.50 cm)</option>
                <option value="6.04">6.4ft(193.04 cm)</option>
                <option value="6.05">6.5ft(195.58 cm)</option>
                <option value="6.06">6.6ft(198.12 cm)</option>
              </select>
              <span class="help-block err"></span>
            </div>
          </div>
          <br/>
          <div class="row">
            <div class="col-md-2">
              <button type="submit" class="btn btn-primary">Search</button>
              <button type="button" id="btn_back" class="btn btn-primary" onclick="go_back();">Back</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<script>
    function go_back()
    {
      history.go(-1);
    }
</script>
