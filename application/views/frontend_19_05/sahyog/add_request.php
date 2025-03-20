<?php
$members = $member_details['data']->members;
?>
<form method="post" class="form-horizontal" id="frm_request" name="frm_request" enctype="multipart/form-data" >
  <div class="modal-header border-0">
    <h3>Apply for Sahyog Request</h3>
  </div>
  <?php if(0) { ?>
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
            <input type="text" class="form-control mb-3" id="txtLoanAmt" name="txtLoanAmt" placeholder="Loan Amount">
          </div>
          <div class="col-lg-4" >
          </div>
          <div class="col-lg-4" style="margin-top: 10px">
          </div>
          <div class="col-lg-4" style="margin-top: 10px">
          </div>
          <div class="col-lg-12" style="margin-top: 10px">
            <h4>Bank Details</h4> <br />
          </div>


          <div class="col-lg-4" >
            <input type="text" class="form-control mb-3" id="txtAccountName" name="txtAccountName" placeholder="Account Holder Name">      
          </div>
          <div class="col-lg-4" >
            <input type="text" class="form-control mb-3" id="txtBank" name="txtBank" placeholder="Bank Name">
          </div>
          <div class="col-lg-4" > 
            <input type="file"  id="fuUpload[]"name="fuUpload[]" placeholder="Upload File">
          </div>
          <div class="col-lg-4" >
            <input type="text" class="form-control mb-3" id="txtAccountNo" name="txtAccountNo" placeholder="Account number">
          </div>
          <div class="col-lg-4" >
            <input type="text" class="form-control mb-3" id="txtBranchName" name="txtBranchName" placeholder="Branch Name">      
          </div>
          <div class="col-lg-4" >
            <input type="text" class="form-control mb-3" id="txtIfsc" name="txtIfsc" placeholder="IFSC Code">
          </div>
        </div>
      </div>

      <div class="col-lg-3">
        <img id="imgUser" name="imgUser" src="<?php echo FRONT_ASSETS_URL ?>/images/user.png" height="100px" width="100px" />
      </div>
    </div> 
  <?php } ?>
    <div class="col-12">
      <a href="<?php echo SITE_URL ?>sahyog/request/lists" class="btn btn-primary" >View my request</a>
      <button type="submit"  class="btn btn-primary">Submit my request</button>
    </div>
  </div>
  
</form>
<style>
  input[type=file]{
    width:90px;
    color:transparent;
  }
</style>