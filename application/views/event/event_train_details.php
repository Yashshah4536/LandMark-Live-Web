<div id="event_train_details" class="modal fade" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <form method="post" class="form-horizontal" id="frm_event_train_details" name="frm_event_train_details" enctype="multipart/form-data" >
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span></button>
          <h4 class="modal-title" id="add_new_title">Event Train Details</h4>
        </div>
        <div class="modal-body">
          <input type="hidden" id="et_event_id" name="et_event_id" />
          <input type="hidden" id="file_type" name="file_type" />
          <div class="row">
            <div class="col-md-12" id="div_txtFile">
              <label>Import File<span style="color:red;">*</span></label>
              <input type="file" id="txtFile" name="txtFile" class="form-control" accept=".xlsx" required/>
              <span class="help-block err" id="err_txtFile"></span>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Upload</button>
        </div>
      </div>    
    </div>         
  </form>
</div>
