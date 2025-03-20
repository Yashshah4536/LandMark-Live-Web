<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <form method="post" class="form-horizontal" id="frm_event_dharmshala_edit" name="frm_event_dharmshala_edit" enctype="multipart/form-data" >
        <div class="box-header">
        </div>
        <div class="box-body">
          <div class="row">
            <input type="hidden" id="event_id" name="event_id" value="<?php echo $event_id; ?>">
            <input type="hidden" id="request_id" name="request_id" value="<?php echo $details->id; ?>">
            <div class="col-md-3">
              <label>PFC No.</label>
              <input type="text" class="form-control" value="<?php echo $details->pfc_no; ?>" disabled>
            </div>
            <div class="col-md-3">
              <label>Other PFC Nos.</label>
              <input type="text" class="form-control" value="<?php echo $details->other_pfc_nos; ?>" disabled>
            </div>
          </div>
          <br/>
          <div class="row">
            <div class="col-md-12" id="pfc_members">
              <label>Requested PFC Members</label><br/>
              <?php

              if ($details->pfc_members_names != NULL)
              {
                $pfc_members = explode("<br/>", $details->pfc_members_names);
                foreach ($pfc_members as $list) 
                {
                  echo '<span><input type="checkbox" id="chkMember" name="chkMembers[]" checked disabled value="' . $list . '"> ' . $list . '</span><br/>';
                }
              }

              if ($details->other_pfc_members_names != NULL)
              {
                echo '<br/><label>Requested Other PFC Members</label><br/>';

                $other_pfc_members = explode("<br/>", $details->other_pfc_members_names);
                foreach ($other_pfc_members as $list) 
                {
                  echo '<span><input type="checkbox" id="chkMember" name="chkMembers[]" checked disabled value="' . $list . '"> ' . $list . '</span><br/>';
                }
              }
              ?>
            </div>
          </div>
          <br/>
          <div class="row" id="div_dharmshala">
            <div class="col-md-3" id="div_rooms">
              <label>Dharmshala Rooms Capacity</label>
              <select class="form-control" id="ddlRoomCapacity" name="ddlRoomCapacity">
                <option value="">Select Room Capacity</option>
                <?php
                foreach ($rooms_capacity as $room_capacity) 
                {
                  $selected = '';
                  if ($details->room_capacity == $room_capacity->capacity)
                    $selected = 'selected="selected"';

                  echo '<option value="' . $room_capacity->capacity . '" ' . $selected . '>' . $room_capacity->capacity . '</option>';
                }
                ?>
              </select>
            </div>
            <div class="col-md-3" id="div_other_pfcs">
              <label>Select Other PFC Nos.</label><br/>
              <select class="form-control select2" id="ddlOtherPFC" name="ddlOtherPFC[]" multiple onchange="get_other_pfc_members();" style="width: 100%">
                <?php
                foreach ($confirm_pfc_numbers as $list) 
                {
                  echo '<option value="' . $list->pfc_no . '" >' . $list->pfc_no . '</option>';
                }
                ?>
              </select>
            </div>
          </div>
          <br/>
          <div class="row">
            <div class="col-md-12" id="other_pfc_members">
            </div>
          </div>
          <br/>
          <div class="row" id="div_dharmshala_room">
            <div class="col-md-3" id="div_rooms">
              <label>Select Dharmshala</label>
              <select class="form-control" id="ddlDharmshala" name="ddlDharmshala">
                <option value="">Select Dharmshala</option>
                <?php
                foreach ($dharmshalas as $dharmshala) 
                {
                  $selected = '';
                  if ($details->dharmshala_name == $dharmshala->name)
                    $selected = 'selected="selected"';

                  echo '<option value="' . $dharmshala->name . '" ' . $selected . '>' . $dharmshala->name . '</option>';
                }
                ?>
              </select>
            </div>
            <div class="col-md-3" id="div_other_pfcs">
              <label>Room No.</label><br/>
              <input type="text" class="form-control" id="txtRoomNo" name="txtRoomNo" value="<?php echo $details->room_no; ?>">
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
