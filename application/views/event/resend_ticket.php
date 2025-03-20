<div id="event_resend_ticket" class="modal fade" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <form method="post" class="form-horizontal" id="frm_event_resend_ticket" name="frm_event_resend_ticket" enctype="multipart/form-data" >
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span></button>
          <h4 class="modal-title" id="add_new_title">Event Whatsapp Tickets</h4>
        </div>
        <div class="modal-body">
          <input type="hidden" id="pfc_ticket_id" name="pfc_ticket_id" />
          <div class="row">
            <div class="col-md-12" id="div_txtMessage">
              <label>Mobile No.<span style="color:red;">*</span></label>
              <input type="text" class="form-control" id="txtMobileNo" name="txtMobileNo" required />
              <span class="help-block err" id="err_txtMessage"></span>
            </div>
            <div class="col-md-12" id="div_txtMessage">
              <label>Message<span style="color:red;">*</span></label>
              <textarea id="txtMessage" name="txtMessage" class="form-control" rows="10" required></textarea>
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
