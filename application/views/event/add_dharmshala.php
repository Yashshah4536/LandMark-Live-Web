<div id="event_add_dharmshala" class="modal fade" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <form method="post" class="form-horizontal" id="frm_dharmshala" name="frm_dharmshala" enctype="multipart/form-data" >
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span></button>
          <h4 class="modal-title" id="add_new_title">Add Dharmshala</h4>
        </div>
        <div class="modal-body">
          <div class="row">
            <!-- Staff Information -->
            <input type="hidden" id="event_id" name="event_id" value="<?php echo $details->id; ?>"/>
            <input type="hidden" id="txt_id" name="txt_id" />
            <div class="col-md-12">
              <div class="box-body">
                <div class="row">
                  <div class="col-md-8" id="div_txtName">
                    <label for="txtName">Name<span style="color:red;">*</span></label>
                    <input type="text" class="form-control" id="txtName" name="txtName" placeholder="Name" value="<?php echo $details->name; ?>" required>
                    <span class="help-block err" id="err_txtName"></span>
                  </div>
                  <div class="col-md-4" id="div_txtMobile">
                    <label for="txtMobile">Mobile No.<span style="color:red;">*</span></label>
                    <input type="text" class="form-control" id="txtMobile" name="txtMobile" placeholder="Mobile No." value="<?php echo $details->mobile_no; ?>" required>
                    <span class="help-block err" id="err_txtMobile"></span>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-8" id="div_txtAddress">
                    <label for="txtAddress">Address<span style="color:red;">*</span></label>
                    <input type="text" class="form-control" id="txtAddress" name="txtAddress" placeholder="Address" value="<?php echo $details->address; ?>" required>
                    <span class="help-block err" id="err_txtAddress"></span>
                  </div>
                  <div class="col-md-4" id="div_txtCity">
                    <label for="txtCity">City<span style="color:red;">*</span></label>
                    <input type="text" class="form-control" id="txtCity" name="txtCity" placeholder="City" value="<?php echo $details->city; ?>" required>
                    <span class="help-block err" id="err_txtCity"></span>
                  </div>
                </div>
                <h3 class="box-title">Rooms Details</h3>
                  <div class="row">
                    <div class="col-md-3" id="div_txtCapacity">
                      <label for="txtCapacity">Capacity</label>
                    </div>
                    <div class="col-md-3" id="div_txtRooms">
                      <label for="txtRooms">No of Rooms</label>
                    </div>
                    <div class="col-md-2" id="div_append">
                      <label for="append">&nbsp;</label><br />
                    </div>
                  </div>
                  <div id="divRoomsExist">
                  </div>
                  <?php
                  foreach ($details->rooms as $room)
                  {
                  ?>
                    <div class="row">
                      <div class="col-md-3" id="div_txtCapacity">
                        <input type="text" class="form-control" id="txtCapacity_<?php echo $room->id; ?>" name="txtCapacity_<?php echo $room->id; ?>" value="<?php echo $room->capacity; ?>" placeholder="Capacity">
                        <span class="help-block err" id="err_txtCapacity"></span>
                      </div>
                      <div class="col-md-3" id="div_txtRooms">
                        <input type="text" class="form-control" id="txtRooms_<?php echo $room->id; ?>" name="txtRooms_<?php echo $room->id; ?>" value="<?php echo $room->rooms; ?>" placeholder="No of Rooms">
                        <span class="help-block err" id="err_txtRooms"></span>
                      </div>
                      <div class="col-md-2" id="div_append">
                        <span class="btn btn-danger" name="delete_room" id="delete_room" data-id="<?php echo $room->id; ?>"><i class="fa fa-trash"></i> Delete</span>
                      </div>
                    </div>
                  <?php 
                  } 
                  ?>
                  <div class="row">
                    <div class="col-md-3" id="div_txtCapacity">
                      <input type="text" class="form-control" id="txtCapacity" name="txtCapacity[]"  placeholder="Capacity">
                      <span class="help-block err" id="err_txtCapacity"></span>
                    </div>
                    <div class="col-md-3" id="div_txtRooms">
                      <input type="text" class="form-control" id="txtRooms" name="txtRooms[]"  placeholder="No of Rooms">
                      <span class="help-block err" id="err_txtRooms"></span>
                    </div>
                    <div class="col-md-2" id="div_append">
                      <span class="glyphicon glyphicon-plus btn btn-primary" name="append" id="append"></span>
                    </div>
                  </div>
                <div id="div_rooms">
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Submit</button>
        </div>
      </div>    
    </div>         
  </form>
</div>
