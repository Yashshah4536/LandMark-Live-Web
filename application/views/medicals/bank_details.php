<div id="bank_details" class="modal fade" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <form method="post" class="form-horizontal" id="frm_bank_details" name="frm_bank_details" enctype="multipart/form-data" >
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span></button>
          <h4 class="modal-title" id="add_new_title">User's Bank Information</h4>
        </div>
        <div class="modal-body">
          <div id="vadil_sanman">
            <div class="row">
              <div class="col-md-6" id="div_txtBankName">
                <label for="txtName">BANK NAME</label>
                <input type="text" class="form-control" id="txtBankName" placeholder="BANK NAME">
                <span class="help-block err" id="err_txtName"></span>
              </div>
              <div class="col-md-6" id="div_txtBranchName">
                <label for="txtEmail">BRANCH NAME</label>
                <input type="text" class="form-control" id="txtBranchName" placeholder="BRANCH NAME">
                <span class="help-block err" id="err_txtEmail"></span>
              </div>
            </div>
            <div class="row">
              <div class="col-md-4" id="div_txtAccountName">
                <label for="txtMobile">ACCOUNT NAME</label>
                <input type="text" class="form-control" id="txtAccountName"placeholder="ACCOUNT NAME">
                <span class="help-block err" id="err_txtMobile"></span>
              </div>
              <div class="col-md-4" id="div_txtAccountNo">
                <label for="txtHno">ACCOUNT NO</label>
                <input type="text" class="form-control" id="txtAccountNo" placeholder="ACCOUNT NO">
                <span class="help-block err" id="err_txtHno"></span>
              </div>

              <div class="col-md-4" id="div_txtIfsc">
                <label for="txtHno">IFSC CODE</label>
                <input type="text" class="form-control" id="txtIfsc" placeholder="IFSC CODE">
                <span class="help-block err" id="err_txtHno"></span>
              </div>

            </div>
            <div class="row">
              <div class="col-md-12">
                <a  id="check" target='_blank'> View Cheque Image
                 <!-- <img src="http://landmarklive.in/apis/uploads/bank_checks/5d95cf60743e7.jpg" width="25%" /> -->
                </a><br/>
                <label for="imgProfile">Upload New Bank Check<span style="color:red;">*</span></label>
                <input type="file" class="form-control" id="imgProfile"name="imgProfile" placeholder="Upload New Bank Check">
              </div>
            </div>
          </div>

          <input type="hidden" id="txt_id" name="txt_id" value="<?php echo $data->id; ?>" />
          <input type="hidden" id="txt_ids" name="txt_ids" value="" />
          <input type="hidden" id="txtpfc_noBank" name="txtpfc_noBank" value="" />
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Save changes</button>
        </div>
      </div>    
    </div>         
  </form>
</div>
