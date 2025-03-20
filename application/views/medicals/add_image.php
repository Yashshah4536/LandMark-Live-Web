<div id="add_new_image" class="modal fade" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <form method="post" class="form-horizontal" id="frm_add_image" name="frm_add_image" enctype="multipart/form-data" >
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span></button>
          <h4 class="modal-title" id="add_new_title">Add Image</h4>
        </div>
        <div class="modal-body">
          <div class="row">
            <input type="hidden" id="request_id" name="request_id" />
            <input type="hidden" id="pfc_no" name="pfc_no" />
            <input type="hidden" id="file_type" name="file_type" />
            <div class="col-md-10">
              <label>Upload Image</label>
              <input type="file" class="form-control" id="uploadFile" name="uploadFile">
            </div>
            <div class="col-md-4" id="div_txtAmount">
              <label>Amount</label>
              <input type="text" class="form-control" id="txtAmount" name="txtAmount" />
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Save changes</button>
        </div>
      </div>    
    </div>         
  </form>
</div>
