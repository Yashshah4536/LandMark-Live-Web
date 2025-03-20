<style type="text/css">
#dt_event_visitors tbody td {
  vertical-align: top;
}  
</style>
<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <div class="box-header">
        <div class="col-md-3">
          <select class="form-control" id="ddlEvent" name="ddlEvent" onchange="get_event_visitors();">
            <!-- <option value="-1" selected="selected">All</option> -->
            <?php
            foreach ($events as $event)
            {
              echo '<option value="' . $event->id . '">' . $event->title . '</option>';
            }
            ?>
          </select>
        </div>
        <div class="col-md-6">
          <h3 class="box-title"></h3>
        </div>
        <div class="col-md-3">
          <div class="btn-group">
            <a class="btn btn-block btn-primary" data-toggle="modal" href="<?php echo SITE_URL; ?>event/view_lucky_draws">View Lucky Draws</a>
          </div>
          <div class="btn-group">
            <a class="btn btn-block btn-primary" data-toggle="modal" onclick="lucky_draw();">Lucky Draw</a>
          </div>
        </div>
      </div>
      <div class="box-body">
        <table id="dt_event_visitors" class="table table-bordered table-hover">
          <thead>
            <tr>
              <th>id</th>
              <th>Event Title</th>
              <th>Registration No.</th>
              <th>PFC No.</th>
              <th>Name</th>
              <th>Mobile No.</th>
              <th>Gender</th>
              <th>Age</th>
              <th>Registration Date</th>
              <th>Lucky Draw Winner</th>
            </tr>
          </thead>
        </table>
      </div>
      <div class="box-footer">
        <div class="btn-group">
          <button class="btn btn-block btn-primary" type="button" onclick="export_event_visitors();"><i class="fa fa-file-excel-o"></i> Export Excel</button>
        </div>
      </div>
    </div>
  </div>
</div>
<?php include_once 'lucky_draw.php'; ?>
