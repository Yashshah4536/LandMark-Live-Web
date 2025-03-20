<div class="row">
  <div class="col-xs-12">
    <div class="box">

      <!-- /.box-header -->
      <form method="post" class="form-horizontal" id="frm_merge_family" name="frm_merge_family" enctype="multipart/form-data">
      <input type="hidden" id="src_pfc_no" name="src_pfc_no" class="form-control" value="<?php echo $src_pfc_no; ?>" />
      <input type="hidden" id="dest_pfc_no" name="dest_pfc_no" class="form-control" value="<?php echo $dest_pfc_no; ?>" />
      <div class="box-body">
      <div class="row">
        <div class="col-md-6">
          <div class="row">
            <div class="col-md-6">
              <label>Source PFC No. <?php echo $src_pfc_no; ?></label>
            </div>
          </div>
          <div style="position: relative; overflow: auto;width: 100%;">
          <table id="dt_source_members" width="50%" class="table table-bordered table-hover">
            <thead width="50%">
              <tr width="50%">
                <th>Name</th>
                <th>Relation With Head</th>
                <th>Gender</th>
                <th>Mobile Number</th>
                <th>Active</th>
              </tr>
            </thead>
            <tbody>
            <?php
            foreach ($src_family_members as $family_member) 
            {
            ?>
              <tr>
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
        <div class="col-md-6">
          <div class="row">
            <div class="col-md-6">
              <label>Destination PFC No. <?php echo $dest_pfc_no; ?></label>
            </div>
          </div>
          <div style="position: relative; overflow: auto;width: 100%;">
          <table id="dt_destination_members" width="50%" class="table table-bordered table-hover">
            <thead width="50%">
              <tr width="50%">
                <th>Name</th>
                <th>Relation With Head</th>
                <th>Gender</th>
                <th>Mobile Number</th>
                <th>Active</th>
              </tr>
            </thead>
            <tbody>
            <?php
            foreach ($dest_family_members as $family_member) 
            {
            ?>
              <tr>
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
    </div>
      <!-- /.box-body -->
      <div class="box-footer">
        <button type="button" id="btn_back" class="btn btn-primary" onclick="go_back();">Back</button>
        <button type="submit" id="btn_next" class="btn btn-primary">Next</button>
      </div>
    </form>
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
