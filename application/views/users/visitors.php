
<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <div class="box-header">
        <div class="col-md-10">
          <h3 class="box-title"></h3>
        </div>

        <div class="row">
          <div class="col-md-3" id="div_txtFrom">
            <label for="txtFrom">From Date</label>
            <input type="text" class="form-control datepicker" onchange="dt_visitors();"  id="txtFrom" name="txtFrom" placeholder="From Date" >
            <span class="help-block err" id="err_txtFrom"></span>
          </div>
          <div class="col-md-3" id="div_txtTo">
            <label for="txtTo">To date</label>
            <input type="text" class="form-control datepicker" onchange="dt_visitors();" id="txtTo" name="txtTo" placeholder="To  date" >
            <span class="help-block err" id="err_txtTo"></span>
          </div>
        </div>
      </div>
      <div class="box-body">
        <table id="dt_visitors" class="table table-bordered table-hover">
          <thead>
            <tr>
              <th>id</th>
              <th>Mobile No</th>
              <th>Email</th>
              <th>Visit Count</th>
              <th class="shubhangi">Device ID</th>
              <th>Device Type</th>
              <th>Last Login Date n Time</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
  </div>
</div>