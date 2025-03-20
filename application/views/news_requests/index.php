<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <div class="box-header">
        <div class="row">
          <div class="col-md-4" id="div_ddlStatus">
            <label for="ddlStatus">Select Request Status</label>
            <select class="form-control" id="ddlStatus" onchange="get_news_requests();">
              <option value="-1">Show All</option>
              <option value="0" selected="selected">Pending</option>
              <option value="1">Approved</option>
              <option value="2">Rejected</option>
            </select>
            <span class="help-block err" id="err_ddlStatus"></span>
          </div>
        </div>
      </div>
      <div class="box-body">
        <table id="dt_news_requests" class="table table-bordered table-hover">
          <thead>
            <tr>
              <th>id</th>
              <th>News Group</th>
              <th>Description</th>
              <th>Post Type</th>
              <th>Content</th>
              <th>Status</th>
              <th>Created Date</th>
              <th>Action</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
  </div>
</div>