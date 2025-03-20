<div id="event_send_whatsapp" class="modal fade" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <form method="post" class="form-horizontal" id="frm_event_send_whatsapp" name="frm_event_send_whatsapp" enctype="multipart/form-data" >
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span></button>
          <h4 class="modal-title" id="add_new_title">Event Whatsapp Message</h4>
        </div>
        <div class="modal-body">
          <input type="hidden" id="event_id" name="event_id" value="<?php echo $details->id; ?>"/>
          <div class="row">
            <div class="col-md-12" id="div_txtImage">
              <label>Send To<span style="color:red;">*</span></label>
              <select class="form-control" id="ddlSendTo" name="ddlSendTo">
                <option value="" selected="selected">Group Members</option>
                <option value="1">Registered Members</option>
                <option value="2">Payment Received Members</option>
                <option value="3">Payment Pending Members</option>
                <option value="4">Confirmed PFC Heads</option>
                <option value="5">Confirmed Members</option>
                <option value="6">Volunteers</option>
              </select>
              <span class="help-block err" id="err_txtImage"></span>
            </div>
            <div class="col-md-12" id="div_txtMessage">
              <label>Message<span style="color:red;">*</span></label>
              <textarea id="txtMessage" name="txtMessage" class="form-control" rows="10" required></textarea>
              <span class="help-block err" id="err_txtMessage"></span>
            </div>
            <div class="col-md-12" id="div_txtImage">
              <label>Image</label>
              <input type="file" id="txtImage" name="txtImage" class="form-control"/>
              <span class="help-block err" id="err_txtImage"></span>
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
