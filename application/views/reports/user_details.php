<div id="bank_details" class="modal fade" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <form method="post" class="form-horizontal" id="frm_bank_details" name="frm_bank_details" enctype="multipart/form-data" >
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span></button>
          <h4 class="modal-title" id="add_new_title">User's Information</h4>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-md-12" id="div_txtName">
              <label for="txtName">Address</label>
              <span id="txtAddress"></span>
            </div>
          </div>
          <div id="vadil_sanman">
            <h3>Bank Details for Vadil Sanman</h3>
            <div class="row">
              <div class="col-md-6" id="div_txtBankName1">
                <label for="txtName">Bank Name</label>
                <input type="text" class="form-control" id="txtBankName1" placeholder="Bank Name">
                <span class="help-block err" id="err_txtName"></span>
              </div>
              <div class="col-md-6" id="div_txtBranchName1">
                <label for="txtEmail">Branch Name</label>
                <input type="text" class="form-control" id="txtBranchName1" placeholder="Branch Name">
                <span class="help-block err" id="err_txtEmail"></span>
              </div>
            </div>
            <div class="row">
              <div class="col-md-4" id="div_txtAccountName1">
                <label for="txtMobile">Account Name</label>
                <input type="text" class="form-control" id="txtAccountName1"placeholder="Account Name">
                <span class="help-block err" id="err_txtMobile"></span>
              </div>
              <div class="col-md-4" id="div_txtAccountNo1">
                <label for="txtHno">Account No</label>
                <input type="text" class="form-control" id="txtAccountNo1" placeholder="Account No">
                <span class="help-block err" id="err_txtHno"></span>
              </div>

              <div class="col-md-4" id="div_txtIfsc1">
                <label for="txtHno">IFSC Code</label>
                <input type="text" class="form-control" id="txtIfsc1" placeholder="IFSC Code">
                <span class="help-block err" id="err_txtHno"></span>
              </div>

            </div>
            <div class="row">
              <div class="col-md-12">
                <a  id="check1" target='_blank'> View Cheque Image </a>
              </div>
            </div>
          </div>
          <div id="vatsalya_purti">
            <h3>Bank Details for Vatsalya Purti</h3>
            <div class="row">
              <div class="col-md-6" id="div_txtName">
                <label for="txtName">Bank Name</label>
                <input type="text" class="form-control" id="txtBankName2" placeholder="Bank Name">
                <span class="help-block err" id="err_txtName"></span>
              </div>
              <div class="col-md-6" id="div_txtEmail">
                <label for="txtEmail">Branch Name</label>
                <input type="text" class="form-control" id="txtBranchName2" placeholder="Branch Name">
                <span class="help-block err" id="err_txtEmail"></span>
              </div>
            </div>
            <div class="row">
              <div class="col-md-4" id="div_txtMobile">
                <label for="txtMobile">Account Name</label>
                <input type="text" class="form-control" id="txtAccountName2"placeholder="Account Name">
                <span class="help-block err" id="err_txtMobile"></span>
              </div>
              <div class="col-md-4" id="div_txtHno">
                <label for="txtHno">Account No</label>
                <input type="text" class="form-control" id="txtAccountNo2" placeholder="Account No">
                <span class="help-block err" id="err_txtHno"></span>
              </div>

              <div class="col-md-4" id="div_txtHno">
                <label for="txtHno">IFSC Code</label>
                <input type="text" class="form-control" id="txtIfsc2" placeholder="IFSC Code">
                <span class="help-block err" id="err_txtHno"></span>
              </div>
            </div>

            <div class="row">
              <div class="col-md-12">
                <a id="check2" target='_blank'> View Cheque Image </a>
              </div>
            </div>
          </div>
          <input type="hidden" id="txt_id" name="txt_id" value="<?php echo $data->id; ?>" />
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Save changes</button>
        </div>
      </div>    
    </div>         
  </form>
</div>
