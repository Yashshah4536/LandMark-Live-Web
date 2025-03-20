<div id="document_details" class="modal fade" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <form method="post" class="form-horizontal" id="frm_document_details" name="frm_document_details" enctype="multipart/form-data" >
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span></button>
          <h4 class="modal-title" id="add_new_title">User's Documents</h4>
        </div>
        <div class="modal-body">
          <div id="uploaded_docs">

          </div>

          <div>
            <div class="row">
              <div class="col-md-6" id="div_txtBankName">
                <label for="txtName">File Name</label>
                <input type="text" class="form-control" id="txtName" placeholder="File Name">
                <span class="help-block err" id="err_txtName"></span>
              </div>
              <div class="col-md-6" id="div_txtBranchName">
                <label for="imgProfile">Upload New Document<span style="color:red;">*</span></label>
                <input type="file" class="form-control" id="uploadFile" name="uploadFile" placeholder="Upload New Document" accept="image/*">
                <span class="help-block err" id="err_txtEmail"></span>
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
