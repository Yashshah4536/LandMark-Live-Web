<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <form method="post" class="form-horizontal" id="frm_event_dharmshala" name="frm_event_dharmshala" enctype="multipart/form-data" >
        <div class="box-header">
        </div>
        <div class="box-body">
          <div class="row">
            <input type="hidden" id="event_id" name="event_id" value="<?php echo $event_id; ?>">
            <div class="col-md-3">
              <label>Enter PFC No.<span style="color:red;">*</span></label>
              <input type="text" class="form-control" id="txtPFCNo" name="txtPFCNo" placeholder="Enter PFC No">
            </div>
          </div>
          <br/>
          <div class="row">
            <div class="col-md-12" id="pfc_members">
              
            </div>
          </div>
          <br/>
          <div class="row" id="div_dharmshala" style="display: none;">
            <div class="col-md-3" id="div_rooms">
              <label>Dharmshala Rooms Capacity</label>
              <select class="form-control" id="ddlRoomCapacity" name="ddlRoomCapacity">
                <option value="">Select Room Capacity</option>
                <?php
                foreach ($rooms_capacity as $room_capacity) 
                {
                  echo '<option value="' . $room_capacity->capacity . '">' . $room_capacity->capacity . '</option>';
                }
                ?>
              </select>
            </div>
            <div class="col-md-3" id="div_other_pfcs">
              <label>Select Other PFC Nos.</label><br/>
              <select class="form-control select2" id="ddlOtherPFC" name="ddlOtherPFC[]" multiple onchange="get_other_pfc_members();" style="width: 100%">
                <option></option>
              </select>
            </div>
          </div>
          <br/>
          <div class="row">
            <div class="col-md-12" id="other_pfc_members">
              
            </div>
          </div>
          <br/>
          <div class="row" id="div_dharmshala_room" style="display: none;">
            <div class="col-md-3" id="div_rooms">
              <label>Select Dharmshala</label>
              <select class="form-control" id="ddlDharmshala" name="ddlDharmshala">
                <option value="">Select Dharmshala</option>
                <?php
                foreach ($dharmshalas as $dharmshala) 
                {
                  echo '<option value="' . $dharmshala->name . '">' . $dharmshala->name . '</option>';
                }
                ?>
              </select>
            </div>
            <div class="col-md-3" id="div_other_pfcs">
              <label>Room No.</label><br/>
              <input type="text" class="form-control" id="txtRoomNo" name="txtRoomNo">
            </div>
          </div>
        </div>
        <div class="box-footer" id="div_submit">
          <input type="submit" id="btnSubmit" name="btnSubmit" class="btn btn-primary" value="Submit"/>
        </div>
      </form>
    </div>
  </div>
</div>
