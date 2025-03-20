<style type="text/css">
#dt_cancelled_trains tbody td {
  vertical-align: top;
}  
</style>
<div id="event_assign_train" class="modal fade" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <form method="post" class="form-horizontal" id="frm_event_assign_train" name="frm_event_assign_train" enctype="multipart/form-data" >
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span></button>
          <h4 class="modal-title" id="add_new_title">Event Train Details</h4>
        </div>
        <div class="modal-body">
          <input type="hidden" id="assign_type" name="assign_type" />
          <input type="hidden" id="event_id" name="event_id" />
          <input type="hidden" id="event_member_id" name="event_member_id" />
          <input type="hidden" id="event_member_confirm" name="event_member_confirm" />
          <input type="hidden" id="train_type" name="train_type" />
          <div class="row">
            <div class="col-md-3">
              <label>Registration Code: </label>
              <span id="reg_code"></span>
            </div>
            <div class="col-md-3">
              <label>PFC No.: </label>
              <span id="pfc_no"></span>
            </div>
            <div class="col-md-6">
              <label>Member Name: </label>
              <span id="member_name"></span>
            </div>
          </div>
          <br/>
          <div class="row">
            <div class="col-md-12" style="height: 500px; overflow: auto;">
              <table id="dt_cancelled_trains" class="table table-bordered table-hover">
                <thead>
                  <tr>
                    <th></th>
                    <th>Member Details</th>
                    <th>Departure</th>
                    <th>Arrival</th>
                  </tr>
                </thead>
              </table>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
          <button type="submit" id="btnSubmit" class="btn btn-primary">Assign</button>
        </div>
      </div>    
    </div>         
  </form>
</div>
