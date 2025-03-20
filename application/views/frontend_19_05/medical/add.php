<form action="#" >
  <div class="modal-header border-0">
    <h3>Medical Request</h3>
  </div>
  <div class="modal-body">
    <div class="row">
      <div class="col-3" >
        <select class="form-control mb-3" id="ddlMemberName" name="ddlMemberName">
          <option value="-1">Applicant's Name</option>
        </select>        
      </div>
      <div class="col-3" >
        <select class="form-control mb-3" id="ddlMemberName" name="ddlMemberName">
          <option value="-1">Expense Type</option>
        </select>
      </div>
      <div class="col-3" >
        <input type="text" class="form-control mb-3" id="loginName" name="loginName" placeholder="Mobile No">
      </div>
      <div class="col-3" >
        <input type="text" class="form-control mb-3" id="loginName" name="loginName" placeholder="Applicant's mobile number">
      </div>
    </div>
    <div class="row">
      <div class="col-3" >
        <input type="text" class="form-control mb-3" id="loginName" name="loginName" placeholder="Doctor / Hospital Name">      
      </div>
      <div class="col-3" > 
        <input type='file' title="Choose a video please" id="aa" onchange="pressed()"><label id="fileLabel">Prescription File</label>

      </div>
      <div class="col-3" >
        <input type="text" class="form-control mb-3" id="loginName" name="loginName" placeholder="Mobile No">
      </div>
      <div class="col-3" >
        <input type="text" class="form-control mb-3" id="loginName" name="loginName" placeholder="Applicant's mobile number">
      </div>
    </div>
  </div>
  <div class="col-12">
    <button type="submit" class="btn btn-primary">Submit my request</button>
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