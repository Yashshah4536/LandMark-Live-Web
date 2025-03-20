<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <div class="box-header">
        <div class="col-md-3" id="div_ddlGroup">
          <label for="ddlGroup">News Group<span style="color:red;">*</span></label>
          <select id="ddlGroup" name="ddlGroup" onchange="get_news();"  class="form-control" style="width: 100%;">
            <option value="-1">Select</option>
            <?php
            foreach ($groups as $group)
            {
              echo '<option value = ' . $group->id . '>' . $group->name . '</option>';
            }
            ?>
          </select>
          <span class="help-block err" id="err_ddlGroup"></span>
        </div>
        <div class="col-md-2">
          <label>Start Date</label>
          <input type="text" class="form-control datepicker" id="txtStartDate" name="txtStartDate">
        </div>
        <div class="col-md-2">
          <label>End Date</label>
          <input type="text" class="form-control datepicker" id="txtEndDate" name="txtEndDate" onchange="get_news();">
        </div>
        <div class="col-md-3" style="margin-top: 25px;">
          <div class="btn-group">
            <a class="btn btn-block btn-success" onclick="export_news_file();"><i class="fa fa-file-excel-o"></i>&nbsp;&nbsp;Export Excel</a>
          </div>
        </div>
        <div class="col-md-2">
          <div class="btn-group">
            <a class="btn btn-block btn-primary" data-toggle="modal" href="<?php echo SITE_URL ?>news/add" onclick="clear_data()">Add New <i class="fa fa-plus"></i></a>
          </div>
        </div> 
      </div>
      <div class="box-body">
        <table id="dt_news" class="table table-bordered table-hover">
          <thead>
            <tr>
              <th>id</th>
              <th>Created Date</th>
              <th>Post By</th>
              <th>News Group</th>
              <th>Description</th>
              <th>Post Type</th>
              <th>Content</th>
              <th>Post Time</th>
              <th>Actions</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
  </div>
</div>