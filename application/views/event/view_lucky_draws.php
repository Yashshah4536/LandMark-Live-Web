<style type="text/css">
#dt_lucky_draws tbody td {
  vertical-align: top;
}  
</style>
<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <div class="box-header">
        <div class="col-md-3">
          <select class="form-control" id="ddlEvent" name="ddlEvent" onchange="get_lucky_draws();">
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
      <div class="box-body">
        <table id="dt_lucky_draws" class="table table-bordered table-hover">
          <thead>
            <tr>
              <th>id</th>
              <th>Event Title</th>
              <th>From Registration No.</th>
              <th>To Registration No.</th>
              <th>Lucky Winner Details</th>
              <th>Date</th>
            </tr>
          </thead>
        </table>
      </div>
      <div class="box-footer">
        <div class="btn-group">
          <button class="btn btn-block btn-primary" type="button" onclick="export_lucky_draws();"><i class="fa fa-file-excel-o"></i> Export Excel</button>
        </div>
      </div>
    </div>
  </div>
</div>
