<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <div class="box-header">
        <div class="col-md-10">
          <h3 class="box-title"></h3>
        </div> 
      </div>

      <!-- /.box-header -->
      <form method="post" class="form-horizontal" id="frm_move_family_members" name="frm_move_family_members" enctype="multipart/form-data">
      <div class="box-body">
      <div class="row">
        <div class="col-md-6">
          <label for="ddlVatani">Source PFC:</label>
          <select class="form-control select2" id="ddlSourcePFC" name="ddlSourcePFC" onchange="get_move_family_members();">
          <option value="" selected="selected"></option>
          <?php
          foreach ($pfc_nos as $pfc_no)
          {
              echo '<option value = ' . $pfc_no->id . '>' . $pfc_no->name . '</option>';
          }
          ?>
          </select>
          <span class="help-block err" id="err_ddlSourcePFC"></span>
          <div style="position: relative; overflow: auto;width: 100%;">       
            <table id="dt_move_members" width="50%" class="table table-bordered table-hover">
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
            </table>
          </div>
        </div>
        <div class="col-md-6">
          <label for="ddlVatani">Destination PFC:</label>
          <select class="form-control select2" id="ddlDestPFC" name="ddlDestPFC" onchange="get_destination_family_members();">
          <option value="" selected="selected"></option>
          <?php
          foreach ($pfc_nos as $pfc_no)
          {
              echo '<option value = ' . $pfc_no->id . '>' . $pfc_no->name . '</option>';
          }
          ?>
          </select>
          <span class="help-block err" id="err_ddlDestPFC"></span>
          <div style="position: relative; overflow: auto;width: 100%;">       
            <table id="dt_destination_members" width="50%" class="table table-bordered table-hover">
              <thead width="50%">
                <tr width="50%">
                  <th>id</th>
                  <th>Name</th>
                  <th>Relation With Head</th>
                  <th>Gender</th>
                  <th>Mobile Number</th>
                  <th>Active</th>
                </tr>
              </thead>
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
