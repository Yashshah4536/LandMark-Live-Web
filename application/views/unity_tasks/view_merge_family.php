<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <!-- /.box-header -->
      <form method="post" class="form-horizontal" id="frm_add_merge_family" name="frm_add_merge_family" enctype="multipart/form-data">
      <div class="box-body">
        <h3 class="box-title"><?php echo $request_data->source_pfc; ?> => <?php echo $request_data->destination_pfc; ?></h3>
        <div class="row">   
          <div class="col-md-12" style="position: relative; overflow: auto;width: 100%;">       
            <table id="dt_merge_family_members" width="100%" class="table table-bordered table-hover">
              <thead width="100%">
                <tr width="100%">
                  <th></th>
                  <th>PFC No</th>
                  <th>Name</th>
                  <th>Relation With Head</th>
                  <th>Display Order</th>
                </tr>
              </thead>
              <tbody >
                <?php
                foreach ($request_members as $family_member)
                {
                ?>
                  <tr>
                    <td>
                      <img src ="<?php echo $family_member->file_name; ?>" width="50px;"/>
                    </td>
                    <td>
                       <?php echo $family_member->pfc_no; ?> 
                    </td>
                    <td>
                      <?php echo $family_member->member_name; ?>                        
                    </td>
                    <td>
                       <?php echo $family_member->relation; ?> 
                    </td>
                    <td>
                       <?php echo $family_member->display_order; ?> 
                    </td>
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
          <button type="button" id="btn_back" class="btn btn-primary" onclick="go_back();">Back</button>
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
