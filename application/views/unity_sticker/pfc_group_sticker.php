<div class="row" >
  <div class="col-md-12 col-sm-12 col-xs-12">
    <form method="post" class="form-horizontal" id="frm_pfc_group_sticker" name="frm_pfc_group_sticker" enctype="multipart/form-data" >
      <div class="box box-primary">
        <div class="box-body">
          <div class="row">
            <!-- Staff Information -->
            <div class="col-md-12 col-sm-12 col-xs-12">
              <div class="box-body">
                <div class="row">
                  <div class="col-md-3" id="div_ddlPFCGroup">
                    <label for="ddlPFCGroup">PFC Group Name<span style="color:red;">*</span></label>
                    <select class="form-control" id="ddlPFCGroup" name="ddlPFCGroup" onchange="get_pfc_numbers();get_pfc_group_details();">
                    <option value=""></option>
                    <?php
                    foreach ($pfc_groups as $pfc_group)
                    {
                        echo '<option value = ' . $pfc_group->id . '>' . $pfc_group->group_name . '</option>';
                    }
                    ?>
                    </select>
                    <span class="help-block err" id="err_ddlPFCGroup"></span>
                  </div>
                  <div class="col-md-4" id="div_ddlPFC">
                    <label for="ddlPFC">PFC Numbers<span style="color:red;">*</span></label>
                    <select class="form-control select2" multiple="multiple" disabled="readonly" id="ddlPFC" name="ddlPFC">
                    </select>
                    <span class="help-block err" id="err_ddlPFC"></span>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-12">
                    <table id="dt_pfc_group_stickers" width="100%" class="table table-bordered table-hover">
                      <thead width="100%">
                        <tr width="100%">
                          <th>PFC No</th>
                          <th>Name</th>
                          <th>Address</th>
                          <th>SubCity</th>
                          <th>City</th>
                          <th>Pincode</th>
                          <th>Mobile Number</th>
                        </tr>
                      </thead>
                    </table>
                  </div>
                </div>
              </div> 
            </div>
          </div>
        </div>
        <div class="box-footer">
          <button type="submit" class="btn btn-primary">Print</button>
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
