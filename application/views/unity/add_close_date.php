<div id="add_close_date" class="modal fade" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <form method="post" class="form-horizontal" id="frm_close_date" name="frm_close_date" enctype="multipart/form-data" >
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span></button>
          <h4 class="modal-title" id="add_new_title">Add Close Date</h4>
        </div>
        <div class="modal-body">
          <input type="hidden" id="txt_id" name="txt_id" />
          <div class="row">
            <div class="col-md-12" id="div_ddlStatus">
              <label>Close Date</label>
              <input type="text" class="form-control datepicker" id="txtCloseDate" name="txtCloseDate">
            </div>
            <div class="col-md-12" id="div_ddlStatus">
              <label>Remarks</label>
              <textarea type="text" class="form-control" id="txtRemarks" name="txtRemarks"></textarea>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Add</button>
        </div>
      </div>    
    </div>         
  </form>
</div>
