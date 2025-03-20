<div class="row">
  <div class="col-xs-12">
    <form method="post" class="form-horizontal" id="frm_cancel_application" name="frm_cancel_application" enctype="multipart/form-data" >
      <div class="box">
        <div class="box-header">
          <div class="row">
            <div class="col-md-4" id="div_ddlEvent">
              <label for="ddlEvent">Event</label>
              <select class="form-control select2" id="ddlEvent" name="ddlEvent" onchange="get_event_pfc_numbers();">
                <option value="" selected="selected">Select Event</option>
              <?php
              foreach ($events as $event)
              {
                echo '<option value = ' . $event->id . '>' . $event->title . '</option>';
              }
              ?>
              </select>
              <span class="help-block err" id="err_ddlEvent"></span>
            </div>
            <div class="col-md-4" id="div_ddlPFCNo">
              <label for="ddlPFCNo">PFC No</label>
              <select class="form-control select2" id="ddlPFCNo" name="ddlPFCNo" onchange="get_event_pfc_members();">
                <option value="" selected="selected">Select PFC No</option>
              </select>
              <span class="help-block err" id="err_ddlPFCNo"></span>
            </div>
          </div>
        </div>
        <div class="box-body">
          <div class="row">
            <div class="col-md-12" id="event_pfc_members">
              
            </div>
          </div>
        </div>
        <div class="box-footer">
          <button type="submit" class="btn btn-primary" id="btnSubmit" name="btnSubmit" disabled>Submit</button>
        </div>
      </div>
    </form>
  </div>
</div>

