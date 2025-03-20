<div id="lucky_draw" class="modal fade" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <form method="post" class="form-horizontal" id="frm_lucky_draw" name="frm_lucky_draw" enctype="multipart/form-data" >
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span></button>
          <h4 class="modal-title" id="add_new_title">Lucky Draw</h4>
        </div>
        <div class="modal-body">
          <div class="row">
            <!-- Staff Information -->
            <div class="col-md-12">
              <div class="box-body">
                <div class="row">
                  <div class="col-md-12">
                    <label for="ddlEventDraw">Event</label><br/>
                    <select class="form-control" id="ddlEventDraw" name="ddlEventDraw" onchange="get_event_visitor_numbers();">
                      <!-- <option value="-1" selected="selected">All</option> -->
                      <?php
                      foreach ($events as $event)
                      {
                        echo '<option value="' . $event->id . '">' . $event->title . '</option>';
                      }
                      ?>
                    </select>
                  </div>
                </div>
                <br/>
                <div class="row">
                  <div class="col-md-12">
                    <label>Last Registration Number: <span id="last_reg_no"><?php echo $last_reg_no; ?></span></label>
                  </div>
                </div>
                <br/>
                <?php
                $reg_numbers = '';
                foreach ($visitors as $list) 
                {
                  $reg_numbers .= '<option value="' . $list->registration_no . '">' . $list->registration_no . '</option>';
                }
                ?>
                <div class="row">
                  <div class="col-md-6" id="div_txtFrom">
                    <label for="txtFrom">From<span style="color:red;">*</span></label><br/>
                    <select class="form-control select2" id="ddlFrom" name="ddlFrom" style="width: 100%" required>
                      <option value="">Select</option>
                      <?php echo $reg_numbers; ?>
                    </select>
                    <span class="help-block err" id="err_txtName"></span>
                  </div>
                  <div class="col-md-6" id="div_txtTo">
                    <label for="txtTo">To<span style="color:red;">*</span></label><br/>
                    <select class="form-control select2" id="ddlTo" name="ddlTo" style="width: 100%" required>
                      <option value="">Select</option>
                      <?php echo $reg_numbers; ?>
                    </select>
                    <span class="help-block err" id="err_txtName"></span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Declare Lucky Winner</button>
        </div>
      </div>    
    </div>         
  </form>
</div>
