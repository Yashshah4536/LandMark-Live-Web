<div id="generate_bank_file" class="modal fade" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <form method="post" class="form-horizontal" id="frm_generate_bank_file" name="frm_generate_bank_file" enctype="multipart/form-data" >
    <div class="modal-dialog modal-md">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span></button>
          <h4 class="modal-title" id="add_new_title">Generate Bank File</h4>
        </div>
        <input type="hidden" id="txtB_help_id" name="txtB_help_id" value="" />
          <div class="modal-body">
            <div class="row">
              <div class="col-md-12" id="div_ddlVendors">
                <label for="ddlBVendors">Select Vendors</label>
                <select class="form-control select2" multiple="" name="ddlBVendors" id="ddlBVendors" style="width: 100%;">
                  <?php
                  foreach ($vendors as $vendor)
                  {
                    echo '<option value = ' . $vendor->id . '>' . $vendor->name . '</option>';
                  }
                  ?>
                </select>
                <span class="help-block err" id="err_ddlVendors"></span>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
            <button type="submit" id="btnGenerate" class="btn btn-primary">Download File</button>
          </div>
        </div>
      </div>    
  </form>
</div>
