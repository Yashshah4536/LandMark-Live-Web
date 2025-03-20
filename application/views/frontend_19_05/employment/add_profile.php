<form action="#" >
  <div class="modal-header border-0">
    <h3>Create Employment Profile</h3>
  </div>
  <div class="modal-body">
    <div class="row">
      <div class="col-lg-9">
        <div class="row">
          <div class="col-lg-4" >
            <select class="form-control mb-3" id="ddlMemberName" name="ddlMemberName">
              <option value="-1">Member Name</option>
            </select>
          </div>
          <div class="col-lg-4" >
            <input type="text" class="form-control mb-3" id="loginName" name="loginName" placeholder="Date of Birth">
          </div>
          <div class="col-lg-4" >
            <select class="form-control mb-3" id="ddlMemberName" name="ddlMemberName">
              <option value="-1">Select Gender</option>
            </select>
          </div>

          <div class="col-lg-4" >
            <input type="text" class="form-control mb-3" id="loginName" name="loginName" placeholder="Permanent Address">
          </div>
          <div class="col-lg-4" >
            <input type="text" class="form-control mb-3" id="loginName" name="loginName" placeholder="Mobile No">
          </div>
          <div class="col-lg-4" >
            <input type="text" class="form-control mb-3" id="loginName" name="loginName" placeholder="Landline No">
          </div>
          <div class="col-lg-4" >
            <input type="text" class="form-control mb-3" id="loginName" name="loginName" placeholder="Email">
          </div>

          <div class="col-lg-8" >
            <input type="text" class="form-control mb-3" id="loginName" name="loginName" placeholder="Education Details">
          </div>
          <div class="col-lg-4" >
            <select class="form-control mb-3" id="ddlMemberName" name="ddlMemberName">
              <option value="-1">Languages Known</option>
            </select>
          </div>
          <div class="col-lg-8" >
            <input type="text" class="form-control mb-3" id="loginName" name="loginName" placeholder="Hobbies">
          </div>
          <div class="col-lg-12" style="margin-top: 10px">
            <h4>Professional Details</h4> <br />
          </div>

          <div class="col-lg-4" >
            <select class="form-control mb-3" id="ddlMemberName" name="ddlMemberName">
              <option value="-1">Sector where seeking job</option>
            </select>
          </div>

          <div class="col-lg-4" >
            <select class="form-control mb-3" id="ddlMemberName" name="ddlMemberName">
              <option value="-1">Select Experience</option>
            </select>
          </div>

          <div class="col-lg-2" >
            <input type="text" class="form-control mb-3" id="loginName" name="loginName" placeholder="Exp year">
          </div>

          <div class="col-lg-2" >
            <input type="text" class="form-control mb-3" id="loginName" name="loginName" placeholder="Exp Month">
          </div>

          <div class="col-lg-3" >
            <input type="text" class="form-control mb-3" id="loginName" name="loginName" placeholder="Company name">
          </div>

          <div class="col-lg-3" >
            <input type="text" class="form-control mb-3" id="loginName" name="loginName" placeholder="Designation">
          </div>

          <div class="col-lg-3" >
            <input type="text" class="form-control mb-3" id="loginName" name="loginName" placeholder="Core Competencies">
          </div>

          <div class="col-lg-3" >
            <select class="form-control mb-3" id="ddlMemberName" name="ddlMemberName">
              <option value="-1">Soft skills</option>
            </select>
          </div>
          <div class="col-lg-12" >
            <textarea name="message" id="message"  class="form-control mb-3" placeholder="Profile Summary"></textarea>
          </div>
          <div class="col-lg-12" >
            <textarea name="message" id="message"  class="form-control mb-3" placeholder="Job Profile"></textarea>
          </div>
        </div>
      </div>
      <div class="col-lg-3">
        <img src="<?php echo FRONT_ASSETS_URL ?>/images/user.png" height="100px" width="100px" />
      </div>
    </div>
    <div class="col-12">
      <button type="submit" class="btn btn-primary">Create My Profile</button>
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