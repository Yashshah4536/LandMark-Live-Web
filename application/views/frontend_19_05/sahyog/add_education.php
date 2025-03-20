<form action="#" >
  <div class="modal-header border-0">
    <h3>Education Request</h3>
  </div>
  <div class="modal-body">
    <div class="row">
      <div class="col-lg-9">
        <div class="row">

          <div class="col-lg-4" >
            <select class="form-control mb-2" id="ddlMemberName" name="ddlMemberName">
              <option value="-1">Category Name</option>
            </select>        
          </div>
          <div class="col-lg-4" >
            <select class="form-control mb-2" id="ddlMemberName" name="ddlMemberName">
              <option value="-1">Select Fees Option</option>
            </select>
          </div>
          <div class="col-lg-4" >
            <input type="text" class="form-control mb-3" id="loginName" name="loginName" placeholder="Previous year1 Bhakti Amount">
          </div>
          <div class="col-lg-4" >
            <input type="text" class="form-control mb-3" id="loginName" name="loginName" placeholder="Previous year2 Bhakti Amount">
          </div>
          <div class="col-lg-4" >
            <select class="form-control mb-3" id="ddlMemberName" name="ddlMemberName">
              <option value="-1">Member Name</option>
            </select>
          </div>
          <div class="col-lg-4" >
            <input type="text" class="form-control mb-3" id="loginName" name="loginName" placeholder="Mobile No">
          </div>
          <div class="col-lg-4" >
            <input type="text" class="form-control mb-3" id="loginName" name="loginName" placeholder="Applicant's mobile number">
          </div>
          <div class="col-lg-4" style="margin-top: 10px">
            <label ><input type="checkbox" value="" >Have you done Minority Registration?</label>
          </div>
           <div class="col-lg-4" style="margin-top: 10px">
          </div>
          <div class="col-lg-12" style="margin-top: 10px">
            <h4>Bank Details</h4> <br />
          </div>
          

          <div class="col-lg-4" >
            <input type="text" class="form-control mb-3" id="loginName" name="loginName" placeholder="Account Holder Name">      
          </div>
          <div class="col-lg-4" >
            <input type="text" class="form-control mb-3" id="loginName" name="loginName" placeholder="Bank Name">
          </div>
          <div class="col-lg-4" > 
            <input type='file' title="Choose a video please" id="aa" onchange="pressed()"><label id="fileLabel">Upload Cheque</label>
          </div>
          <div class="col-lg-4" >
            <input type="text" class="form-control mb-3" id="loginName" name="loginName" placeholder="Bank Name">      
          </div>
          <div class="col-lg-4" >
            <input type="text" class="form-control mb-3" id="loginName" name="loginName" placeholder="Account number">
          </div>
          <div class="col-lg-4" >
            <input type="text" class="form-control mb-3" id="loginName" name="loginName" placeholder="Branch Name">      
          </div>
          <div class="col-lg-4" >
            <input type="text" class="form-control mb-3" id="loginName" name="loginName" placeholder="IFSC Code">
          </div>
        </div>
      </div>
      <div class="col-lg-3">
        <img src="<?php echo FRONT_ASSETS_URL ?>/images/user.png" height="100px" width="100px" />
      </div>

    </div>
    <div class="col-12">
      <button type="submit" class="btn btn-primary">View my request</button>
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