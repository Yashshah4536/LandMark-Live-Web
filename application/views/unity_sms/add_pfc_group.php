<div class="row" >
  <div class="col-md-12 col-sm-12 col-xs-12">
    <form method="post" class="form-horizontal" id="frm_pfc_group" name="frm_pfc_group" enctype="multipart/form-data" >
      <div class="box box-primary">
        <div class="box-body">
          <div class="row">
            <!-- Staff Information -->
            <div class="col-md-12  col-sm-12 col-xs-12">
              <div class="box-body">
                <div class="row">                  
                  <div class="col-md-4" id="div_txtGroupName">
                    <label for="txtGroupName">Group Name<span style="color:red;">*</span></label>
                    <input type="text" class="form-control" required id="txtGroupName" name="txtGroupName" placeholder="" value="<?php echo $data->group_name; ?>">
                    <span class="help-block err" id="err_txtGroupName"></span>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-4 " id="div_ddlPFC">
                    <label for="ddlPFC">PFC Number<span style="color:red;">*</span></label>
                    <select class="form-control select2" multiple="multiple" id="ddlPFC" name="ddlPFC">
                    <?php
                    $pfc_numbers = explode(", ", $data->pfc_numbers);
                    foreach ($pfc_nos as $pfc_no)
                    {
                        $selected = '';
                        if (in_array($pfc_no->id, $pfc_numbers))
                        {
                          $selected = 'selected = "selected"';
                        }

                        echo '<option value = ' . $pfc_no->id . ' ' . $selected . '>' . $pfc_no->id . '</option>';
                    }
                    ?>
                    </select>
                    <span class="help-block err" id="err_ddlPFC"></span>
                  </div>
                </div>
              </div> 
            </div>
          </div>
        </div>
        <input type="hidden" id="txt_id" name="txt_id" value="<?php echo $data->id; ?>" />
        <div class="box-footer">
          <button type="submit" class="btn btn-primary">Save</button>
          <button type="button" id="btn_back" class="btn btn-primary" onclick="go_back()">Back</button>
        </div>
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
