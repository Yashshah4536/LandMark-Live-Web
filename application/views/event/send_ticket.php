<div id="event_send_ticket" class="modal fade" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <form method="post" class="form-horizontal" id="frm_event_send_ticket" name="frm_event_send_ticket" enctype="multipart/form-data" >
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span></button>
          <h4 class="modal-title" id="add_new_title">Event Whatsapp Tickets</h4>
        </div>
        <div class="modal-body">
          <input type="hidden" id="st_event_member_id" name="st_event_member_id" />
          <input type="hidden" id="st_is_confirm" name="st_is_confirm" />
          <div class="row">
            <div class="col-md-12" id="div_txtMessage">
              <label>Mobile No.<span style="color:red;">*</span></label>
              <input type="text" class="form-control" id="txtSTMobileNo" name="txtSTMobileNo" required />
              <span class="help-block err" id="err_txtMessage"></span>
            </div>
            <div class="col-md-12" id="div_txtMessage">
              <label>Message<span style="color:red;">*</span></label>
              <textarea id="txtSTMessage" name="txtSTMessage" class="form-control" rows="10" required></textarea>
              <span class="help-block err" id="err_txtMessage"></span>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Send</button>
        </div>
      </div>    
    </div>         
  </form>
</div>
