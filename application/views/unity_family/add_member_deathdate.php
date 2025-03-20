<div id="add_deathdate" class="modal fade" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <form method="post" class="form-horizontal" id="frm_deathdate" name="frm_deathdate" enctype="multipart/form-data" >
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span></button>
          <h4 class="modal-title" id="add_new_title">Add Death Date</h4>
        </div>
        <div class="modal-body">
          <input type="hidden" id="txt_id" name="txt_id" />
          <input type="hidden" id="txt_pfc" name="txt_pfc" />
          <input type="hidden" id="txt_relation" name="txt_relation" />
          <input type="hidden" id="total_members" name="total_members" />
          <div class="row">
            <div class="col-md-12" id="div_ddlStatus">
              <label>Death Date<span style="color:red;">*</span></label><br/>
              <input type="text" class="form-control datepicker" id="txtDeathDate" name="txtDeathDate" placeholder="Death Date" required>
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
