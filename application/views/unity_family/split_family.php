<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <div class="box-header">
        <div class="col-md-10">
          <h3 class="box-title"></h3>
        </div> 
      </div>
      <!-- /.box-header -->
      <form method="post" class="form-horizontal" id="frm_split_family" name="frm_split_family" enctype="multipart/form-data">
      <div class="box-body">
      <div class="row">
        <div class="col-md-6">
          <label for="ddlVatani">Select PFC:</label>
          <select class="form-control select2" id="ddlPFC" name="ddlPFC" onchange="get_split_family_members();">
          <option value="" selected="selected"></option>
          <?php
          foreach ($pfc_nos as $pfc_no)
          {
              echo '<option value = ' . $pfc_no->id . '>' . $pfc_no->name . '</option>';
          }
          ?>
          </select>
          <span class="help-block err" id="err_ddlPFC"></span>
          <div style="position: relative; overflow: auto;width: 100%;">
            <table id="dt_members" width="50%" class="table table-bordered table-hover">
              <thead width="50%">
                <tr width="50%">
                  <th><input name="select_all" value="1" id="select_all" type="checkbox" indeterminate="" /></th>
                  <th>id</th>
                  <th>Name</th>
                  <th>Relation With Head</th>
                  <th>Gender</th>
                  <th>Mobile Number</th>
                  <th>Active</th>
                </tr>
              </thead>
              <tbody>              
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
      <!-- /.box-body -->
      <div class="box-footer">
        <button type="submit" id="btn_next" class="btn btn-primary">Next</button>
      </div>
    </form>
    </div>
    <!-- /.box -->
  </div>
  <!-- /.col -->
</div>
