<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <div class="box-header">
        <div class="col-md-10">
          <h3 class="box-title"></h3>
        </div> 
        <div class="row">
          <div class="col-md-4" id="div_txtRelationName">
            <label for="txtRelationName">Relation Name</label>
            <input type="text" class="form-control" id="txtRelationName" name="txtRelationName" placeholder="Relation Name">
            <input type="hidden" id="txtRelationId" name="txtRelationId">
          </div>
          <div class="col-md-2">
            <button style="margin-top: 25px;" type="button" id="btn_add_relation" class="btn btn-primary">Add New</button>
          </div>
        </div>
      </div>
      <div class="box-body">
        <table id="dt_relations" width="100%" class="table table-bordered table-hover">
          <thead>
            <tr>
              <th>Id</th>
              <th>Relation Name</th>
              <th>Created Date</th>
              <th>Action</th>
            </tr>
          </thead>
        </table>
      </div>
      <!-- /.box-body -->
        <div class="box-footer">
          <button type="button" id="btn_back" class="btn btn-primary" onclick="go_back();">Back</button>
        </div>
    </div>
    <!-- /.box -->
  </div>
  <!-- /.col -->
</div>
<script>
    function go_back()
    {
      history.go(-1);
    }
</script>
