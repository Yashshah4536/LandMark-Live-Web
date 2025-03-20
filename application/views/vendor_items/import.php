<div id="import_new" class="modal fade" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <form  action="<?php echo SITE_URL; ?>vendor_item/import" method="post" class="form-horizontal" id="frm_import_vendor_items" name="frm_import_city" enctype="multipart/form-data" >
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span></button>
          <h4 class="modal-title" id="add_new_title">City Details</h4>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-md-12" id="div_txtName">
              <label for="txtName" style="color:red">Please wait for a while after clicking on the import data button. We will refresh the page once file is imported.</label> <br /><br />

            </div>
          </div>
          <div class="row">
            <div class="col-md-12" id="div_txtName">
              <label for="txtName">Upload File</label>
              <input type="file" name="uploadFile" value="" />
              <span class="help-block err" id="err_txtName"></span>
            </div>
          </div>
          <input type="hidden" id="txt_id" name="txt_id" value="<?php echo $data->id; ?>" />
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
          <button type="submit" name="submit" value="Upload" class="btn btn-primary">Import Data</button>
        </div>
      </div>    
    </div>         
  </form>
</div>