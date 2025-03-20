<div id="bank_details" class="modal fade" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <form method="post" class="form-horizontal" id="frm_bank_details" name="frm_bank_details" enctype="multipart/form-data" >
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span></button>
          <h4 class="modal-title" id="add_new_title">Bank Details</h4>
          <span class="pull-right" style="cursor: pointer; color:skyblue;" id="activity_bank">View Activity Status</span>
        </div>
        <input type="hidden" id="request_id" name="request_id" value="" />
        <div id="request_bank_details">
          <div class="modal-body">
            <div class="row">
              <div class="col-md-12" id="div_txtName">
                <label for="txtName">Address</label>
                <span id="txtAddress"></span>
              </div>
            </div>
            <div id="bank_details">
              <div class="row">
                <div class="col-md-6" id="div_txtBankName">
                  <label for="txtBankName">Bank Name<span style="color:red;">*</span></label>
                  <input type="text" class="form-control" id="txtBankName" required placeholder="Bank Name">
                  <span class="help-block err" id="err_txtName"></span>
                </div>
                <div class="col-md-6" id="div_txtBranchName">
                  <label for="txtBranchName">Branch Name<span style="color:red;">*</span></label>
                  <input type="text" class="form-control" id="txtBranchName" required placeholder="Branch Name">
                  <span class="help-block err" id="err_txtEmail"></span>
                </div>
              </div>
              <div class="row">
                <div class="col-md-4" id="div_txtAccountName">
                  <label for="txtAccountName">Account Name<span style="color:red;">*</span></label>
                  <input type="text" class="form-control" id="txtAccountName" required placeholder="Account Name">
                  <span class="help-block err" id="err_txtMobile"></span>
                </div>
                <div class="col-md-4" id="div_txtAccountNo">
                  <label for="txtAccountNo">Account No<span style="color:red;">*</span></label>
                  <input type="text" class="form-control" id="txtAccountNo" required placeholder="Account No">
                  <span class="help-block err" id="err_txtHno"></span>
                </div>

                <div class="col-md-4" id="div_txtIfsc">
                  <label for="txtIfsc">IFSC Code<span style="color:red;">*</span></label>
                  <input type="text" class="form-control" id="txtIfsc" required placeholder="IFSC Code">
                  <span class="help-block err" id="err_txtHno"></span>
                </div>

              </div>
              <div class="row">
                <div class="col-md-12">
                  <a id="cheque" target='_blank'> View Cheque Image
                   <!-- <img src="http://landmarklive.in/apis/uploads/bank_checks/5d95cf60743e7.jpg" width="25%" /> -->
                  </a><br/>
                  <label for="imgProfile">Upload New Bank Check<span style="color:red;">*</span></label>
                  <input type="file" class="form-control" id="imgProfile"name="imgProfile" placeholder="Upload New Bank Check">
                </div>
              </div>
            </div>
            <input type="hidden" id="txt_id" name="txt_id" value="<?php echo $data->id; ?>" />
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary" id="btnApprove" onclick="approve_bank_details();">Approve</button>
            <button type="submit" class="btn btn-primary">Save changes</button>
          </div>
        </div>

        <div id="bank_activity_details">
          <div class="modal-body">
            <div id="">
              <div class="row form-group">
                <div class="col-md-2" id="div_txtName" style="margin-right: 5px;">
                  <label for="txtName">Bank Name</label>
                  <span id="txtAddress"></span>
                </div>
                <div class="col-md-1" id="div_txtName" style="margin-left: 5px;margin-right: 5px;">
                  <label for="txtName">Bank Branch</label>
                  <span id="txtAddress"></span>
                </div>
                <div class="col-md-1" id="div_txtName" style="margin-left: 5px;margin-right: 5px;">
                  <label for="txtName">IFSC</label>
                  <span id="txtAddress"></span>
                </div>
                <div class="col-md-2" id="div_txtName" style="margin-left: 5px;margin-right: 5px;">
                  <label for="txtName">Account Name</label>
                  <span id="txtAddress"></span>
                </div>
                <div class="col-md-1" id="div_txtName" style="margin-left: 5px;margin-right: 5px;">
                  <label for="txtName">Account No</label>
                  <span id="txtAddress"></span>
                </div>
                <div class="col-md-1" id="div_txtName" style="margin-left: 5px;margin-right: 5px;">
                  <label for="txtName">Active</label>
                  <span id="txtAddress"></span>
                </div>
                <div class="col-md-2" id="div_txtName" style="margin-left: 5px;margin-right: 5px;">
                  <label for="txtName">Created</label>
                  <span id="txtAddress"></span>
                </div>
                <div class="col-md-2" id="div_txtName" style="margin-left: 5px;margin-right: 5px;">
                  <label for="txtName">Updated</label>
                  <span id="txtAddress"></span>
                </div>
              </div>
              <div id="activity_details_bank" style="max-height: 400px; overflow-x: hidden;">
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default pull-left" id="close_bank_activity">Close</button>
          </div>
        </div>
      </div>    
    </div>         
  </form>
</div>
