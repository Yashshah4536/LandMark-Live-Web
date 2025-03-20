<style>
  tr.group,
  tr.group:hover {
    background-color: #ddd !important;
  }
</style>
<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <div class="box-header">
        <div class="col-md-10">
          <h3 class="box-title"></h3>
          <p>PFC No. <?php echo $pfc_no; ?></p>
        </div> 
      </div>

      <!-- /.box-header -->
      <form method="post" class="form-horizontal" id="frm_split_family" name="frm_split_family" enctype="multipart/form-data">
      <input type="hidden" id="pfc_no" name="pfc_no" class="form-control" value="<?php echo $pfc_no; ?>" />
      <div class="box-body">
      <div class="row">
        <div class="col-md-6">
          <span class="help-block err" id="err_ddlPFC"></span>
          <table id="dt_members" width="50%" class="table table-bordered table-hover">
            <thead width="50%">
              <tr width="50%">
                <th><input name="select_all" value="1" id="select_all" type="checkbox" indeterminate="" /></th>
                <th>Name</th>
                <th>Relation With Head</th>
                <th>Gender</th>
                <th>Mobile Number</th>
                <th>Active</th>
              </tr>
            </thead>
            <tbody>
            <?php
            foreach ($family_members as $family_member) 
            {
            ?>
              <tr>
                <td><input type="checkbox" name="id[]" value="<?php echo $family_member->id; ?>"></td>
                <td><?php echo $family_member->first_name . " " . $family_member->middle_name . " " . $family_member->family_surname; ?></td>
                <td><?php echo $family_member->relation; ?></td>
                <td><?php echo $family_member->gender_name; ?></td>
                <td><?php echo $family_member->mobile_no; ?></td>
                <td><?php echo $family_member->active; ?></td>
              </tr>
            <?php
            }
            ?>             
            </tbody>
          </table>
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
