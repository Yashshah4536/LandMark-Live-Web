<style type="text/css">
#dt_event_dharmshala tbody td {
  vertical-align: top;
}  
</style>
<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <div class="box-header">
        <div class="row">
          <div class="col-md-4">
            <label for="ddlEvent">Event</label>
            <select class="form-control select2" id="ddlEvent" name="ddlEvent" onchange="get_event_dharmshala();">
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
          <div class="col-md-6">
          </div>
          <div class="col-md-2" style="float: right;">
            <div class="btn-group">
              <a class="btn btn-block btn-primary" data-toggle="modal" href="<?php echo SITE_URL ?>event/add_dharmshala" onclick="clear_data()">Add New <i class="fa fa-plus"></i></a>
            </div>
          </div> 
        </div>
      </div>
      <div class="box-body">
        <table id="dt_event_dharmshala" class="table table-bordered table-hover">
          <thead>
            <tr>
              <th>id</th>
              <th>Event</th>
              <th>Name</th>
              <th>Address</th>
              <th>City</th>
              <th>Mobile No.</th>
              <th>Room Details (Capacity - Total Rooms)</th>
              <th>Action</th>
            </tr>
          </thead>
          </tfoot>
        </table>
      </div>
    </div>
  </div>
</div>

