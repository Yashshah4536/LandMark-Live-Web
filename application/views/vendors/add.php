<div id="add_new" class="modal fade" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <form method="post" class="form-horizontal" id="frm_vendor" name="frm_vendor" enctype="multipart/form-data" >
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span></button>
          <h4 class="modal-title" id="add_new_title">Vendor Details</h4>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-md-6" id="div_txtName">
              <label for="txtName">Vendor Name</label>
              <input type="text" class="form-control" id="txtName" name="txtName" onblur="input_require($('#txtName'), 'Name cannot be empty');" placeholder="Name">
              <span class="help-block err" id="err_txtName"></span>
            </div>
            <div class="col-md-6" id="div_txtMobile">
              <label for="txtMobile">Mobile No</label>
              <input type="text" class="form-control" id="txtMobile" name="txtMobile" onblur="input_require($('#txtMobile'), 'Mobile No cannot be empty');" placeholder="Mobile No">
              <span class="help-block err" id="err_txtMobile"></span>
            </div>
          </div>
          <div class="row">
            <div class="col-md-12" id="div_txtAddress">
              <label for="txtAddress">Address</label>
              <input type="text" class="form-control" id="txtAddress" name="txtAddress" name="txtAddress">
              <span class="help-block err" id="err_txtName"></span>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6" id="div_txtEmail">
              <label for="txtEmail">Email</label>
              <input type="text" class="form-control" id="txtEmail" name="txtEmail" onblur="input_require($('#txtEmail'), 'Email cannot be empty');" placeholder="Email">
              <span class="help-block err" id="err_txtName"></span>
            </div>
            <div class="col-md-6" id="div_ddlCity">
              <label for="ddlCity">City</label>
              <select id="ddlCity" name="ddlCity" onchange="get_areas($('#ddlCity'));" class="form-control select2" style="width: 100%;">
                <option value="-1">Select</option>
                <?php
                foreach ($cities as $city)
                {
                  echo '<option value = ' . $city->id . '>' . $city->name . '</option>';
                }
                ?>
              </select>
              <span class="help-block err" id="err_ddlCity"></span>
            </div>
          </div>
          <div class="row">

            <div class="col-md-6" id="div_ddlArea">
              <label for="ddlArea">Area</label>
              <select id="ddlArea" name="ddlArea" class="form-control select2" style="width: 100%;">
                <option value="-1">Select</option>                
              </select>
              <span class="help-block err" id="err_ddlArea"></span>
            </div>
            <div class="col-md-6" id="div_txtOthers">
              <label for="txtOthers">Others</label>
              <input type="text" class="form-control" id="txtOthers" name="txtOthers" placeholder="Others">
              <span class="help-block err" id="err_txtOthers"></span>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6" id="div_txtBankName" style="padding-right: 5px;">
              <label for="txtBankName">Bank Name<span style="color:red;">*</span></label>
              <input type="text" class="form-control" id="txtBankName" name="txtBankName" required placeholder="Bank Name">
              <span class="help-block err" id="err_txtName"></span>
            </div>
            <div class="col-md-6" id="div_txtBranchName" style="padding-left: 5px;">
              <label for="txtBranchName">Branch Name<span style="color:red;">*</span></label>
              <input type="text" class="form-control" id="txtBranchName" name="txtBranchName" required placeholder="Branch Name">
              <span class="help-block err" id="err_txtEmail"></span>
            </div>
          </div>
          <div class="row">
            <div class="col-md-4" id="div_txtAccountName" style="padding-right: 5px;">
              <label for="txtAccountName">Account Name<span style="color:red;">*</span></label>
              <input type="text" class="form-control" id="txtAccountName" name="txtAccountName" required placeholder="Account Name">
              <span class="help-block err" id="err_txtMobile"></span>
            </div>
            <div class="col-md-4" id="div_txtAccountNo" style="padding-left: 5px;padding-right: 5px;">
              <label for="txtAccountNo">Account No<span style="color:red;">*</span></label>
              <input type="text" class="form-control" id="txtAccountNo" name="txtAccountNo" required placeholder="Account No">
              <span class="help-block err" id="err_txtHno"></span>
            </div>

            <div class="col-md-4" id="div_txtIfsc" style="padding-left: 5px;">
              <label for="txtIfsc">IFSC Code<span style="color:red;">*</span></label>
              <input type="text" class="form-control" id="txtIfsc" name="txtIfsc" required placeholder="IFSC Code">
              <span class="help-block err" id="err_txtHno"></span>
            </div>
          </div>
          <div class="row">
            <div class="col-md-12">
              <label for="txtIfsc">Cheque Image</label>
              <input type="file" class="form-control" id="txtImage" name="txtImage">
            </div>
            <div class="col-md-12">
              <a id="cheque" name="cheque" target='_blank'>               
              </a>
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
