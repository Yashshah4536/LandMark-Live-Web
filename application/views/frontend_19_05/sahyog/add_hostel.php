<?php
$members = $member_details['data']->members;
?>
<form name="frm_hostel" id="frm_hostel" method="post"  enctype="multipart/form-data">
  <div class="modal-header border-0">
    <h3>Hostel Request</h3>
  </div>
  <div class="modal-body">
    <div class="row">
      <div class="col-lg-9">
        <div class="row">
          <div class="col-lg-4" >
            <select class="form-control mb-3" id="ddlMemberName" name="ddlMemberName" onchange="set_member_details(this);">
              <option value="-1">Member Name</option>
              <?php
              foreach ($members as $member)
              {
                  echo "<option value=" . $member->id . " data-address='" . $member_details['data']->address . "' data-dob='" . $member->birthdate . "' data-img='" . $member->file_name . "' data-mobile='" . $member->mobile_no . "' data-occupation='" . $member->occupation . "'>" . $member->name . "</option>";
              }
              ?>

            </select>
          </div>
          <div class="col-lg-4" >
            <input type="text" class="form-control mb-3" id="txtDob" name="txtDob" placeholder="Date of Birth">
          </div>
          <div class="col-lg-4" >
            <input type="text" class="form-control mb-3" id="txtOccupation" name="txtOccupation" placeholder="Occupation">
          </div>

          <div class="col-lg-4" >
            <input type="text" class="form-control mb-3" id="txtMobile" name="txtMobile" placeholder="Mobile No">
          </div>
          <div class="col-lg-4" >
            <input type="text" class="form-control mb-3" id="txtAddress" name="txtAddress" placeholder="Permanent Address">
          </div>
          <div class="col-lg-4" >
            <input type="text" class="form-control mb-3" id="txtReference" name="txtReference" placeholder="Reference">
          </div>

          <div class="col-lg-4" >
            <input type="text" class="form-control mb-3" id="txtOffice" name="txtOffice" placeholder="Office Name">
          </div>
          <div class="col-lg-4" >
            <input type="text" class="form-control mb-3" id="txtOfficeAddress" name="txtOfficeAddress" placeholder="Address of Office">
          </div>
          <div class="col-lg-4" >
            <input type="text" class="form-control mb-3" id="txtOfficeContact" name="txtOfficeContact" placeholder="Office Contact No.">
          </div>
        </div>
      </div>
      <div class="col-lg-3">
        <img id="imgUser" name="imgUser" src="<?php echo FRONT_ASSETS_URL ?>/images/user.png" height="100px" width="100px" />
      </div>
    </div>
    <div class="col-12">
      <a href="<?php echo SITE_URL ?>sahyog/hostel/lists" class="btn btn-primary" >View my request</a>
      <button type="submit" class="btn btn-primary" id="btnSubmitHostelRequest" name="btnSubmitHostelRequest">Submit my request</button>
    </div>
  </div>
</form>
<script>
    window.pressed = function () {
      var a = document.getElementById('aa');
      if (a.value == "")
      {
        fileLabel.innerHTML = "Prescription File";
      } else
      {
        var theSplit = a.value.split('\\');
        fileLabel.innerHTML = theSplit[theSplit.length - 1];
      }
    };


</script>
<style>
  input[type=file]{
    width:90px;
    color:transparent;
  }
</style>