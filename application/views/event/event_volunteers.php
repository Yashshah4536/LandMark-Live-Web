<div class="row" >
  <div class="col-md-12">
    <form method="post" class="form-horizontal" id="frm_event_volunteers" name="frm_event_volunteers" enctype="multipart/form-data" >
      <div class="box box-primary">
        <div class="box-body">
          <div class="row">
            <!-- Staff Information -->
            <div class="col-md-12">
              <div class="box-body">
                <div class="row">
                  <div class="col-md-6" id="div_ddlEvent">
                    <label for="ddlEvent">Event<span style="color:red;">*</span></label>
                    <select class="form-control select2" id="ddlEvent" name="ddlEvent" required onchange="get_event_volunteers();">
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
                  <div class="col-md-6" id="div_ddlVolunteers">
                    <label for="ddlVolunteers">Volunteers<span style="color:red;">*</span></label>
                    <select class="form-control select2" id="ddlVolunteers" name="ddlVolunteers[]" multiple required>
                    <?php
                    foreach ($volunteers as $volunteer)
                    {
                      echo '<option value = ' . $volunteer->id . '>' . $volunteer->name . '</option>';
                    }
                    ?>
                    </select>
                    <span class="help-block err" id="err_ddlVolunteers"></span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <input type="hidden" id="txt_id" name="txt_id" value="<?php echo $details->id; ?>" />
        <div class="box-footer">
          <button type="submit" class="btn btn-primary">Submit</button>
          &nbsp;&nbsp;
          <button type="button" id="btn_back" class="btn btn-primary" onclick="back_click();">Back</button>
        </div>
      </div>      
    </form>
  </div>
  <!-- /.box -->
</div>
<!-- /.col -->
</div>
<script>
    function back_click()
    {
      window.location = SITE_URL + "event";
    }
</script>
