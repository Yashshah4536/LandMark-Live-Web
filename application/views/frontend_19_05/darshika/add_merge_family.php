<style>
  tr.group,
  tr.group:hover {
    background-color: #ddd !important;
  }
</style>
<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <!-- /.box-header -->
      <form method="post" class="form-horizontal" id="frm_add_merge_family" name="frm_add_merge_family" enctype="multipart/form-data">
      <div class="box-body">
        <h3 class="box-title"><?php echo $src_pfc; ?> => <?php echo $dest_pfc; ?></h3>
        <input type="hidden" id="src_pfc_no" name="src_pfc_no" class="form-control" value="<?php echo $src_pfc; ?>" />
        <input type="hidden" id="dest_pfc_no" name="dest_pfc_no" class="form-control" value="<?php echo $dest_pfc; ?>" />
        <div class="row">   
          <div class="col-md-12">       
            <table id="dt_merge_family_members" width="100%" class="table table-bordered table-hover">
              <thead width="100%">
                <tr width="100%">
                  <th></th>
                  <th>PFC No</th>
                  <th>Name</th>
                  <th>Relation With Head</th>
                  <th style="text-align: center;" >Display Order</th>
                  <th>Order After</th>
                </tr>
              </thead>
              <tbody >
                <?php
                foreach ($dest_pfc_members as $family_member)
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
                      <?php echo $family_member->first_name . " " . $family_member->middle_name . " " . $family_member->family_surname; ?>                        
                    </td>
                    <td>
                       <?php echo $family_member->relation; ?> 
                    </td>
                    <td style="text-align: center;" >
                    <input type="hidden" id="hidOrder<?php echo $family_member->id; ?>" name="hidOrder<?php echo $family_member->id; ?>" class="form-control" value="<?php echo $family_member->display_order; ?>" />
                      <?php echo $family_member->display_order; ?>
                    </td>
                    <td>
                        <select class="form-control" required id="ddlOrder<?php echo $family_member->id; ?>" name="ddlOrder<?php echo $family_member->id; ?>" data-id="<?php echo $family_member->id; ?>" onchange="update_order(this);">
                        <option value="-1">Select Order</option>
                        <option value="0" <?php if ($family_member->display_order - 1 == 0) echo 'selected="selected"'; ?>></option>
                        <?php
                        foreach ($member_orders as $member_order)
                        {
                            $selected = '';
                            if ($member_order->display_order == $family_member->display_order - 1)
                            {
                              $selected = 'selected = "selected"';
                            }

                            echo '<option value = "' . $member_order->display_order . '" ' . $selected . '>' . $member_order->name . '</option>';
                        }
                        ?>
                    </td>
                  </tr>
                <?php
                }
                foreach ($src_pfc_members as $family_member)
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
                      <?php echo $family_member->first_name . " " . $family_member->middle_name . " " . $family_member->family_surname; ?>                        
                    </td>
                    <td>
                        <select class="form-control" required id="ddlRelationWithHead<?php echo $family_member->id; ?>" name="ddlRelationWithHead<?php echo $family_member->id; ?>">
                        <option value="-1">Select Relation</option>
                        <?php
                        foreach ($relations as $relation)
                        {
                            $selected = '';
                            if ($relation->name == $family_member->relation)
                            {
                              $selected = 'selected = "selected"';
                            }

                            echo '<option value = "' . $relation->name . '" ' . $selected . '>' . $relation->name . '</option>';
                        }
                        ?>
                      </select>
                    </td>
                    <td style="text-align: center;" >
                      <input type="hidden" id="hidOrder<?php echo $family_member->id; ?>" name="hidOrder<?php echo $family_member->id; ?>" class="form-control" value="<?php echo $family_member->display_order; ?>" />
                      <?php echo $family_member->display_order; ?>
                    </td>
                    <td>
                        <select class="form-control" required id="ddlOrder<?php echo $family_member->id; ?>" name="ddlOrder<?php echo $family_member->id; ?>" data-id="<?php echo $family_member->id; ?>" onchange="update_order(this);">
                        <option value="-1">Select Order</option>
                        <option value="0" <?php if ($family_member->display_order - 1 == 0) echo 'selected="selected"'; ?>></option>
                        <?php
                        foreach ($member_orders as $member_order)
                        {
                            $selected = '';
                            if ($member_order->display_order == $family_member->display_order - 1)
                            {
                              $selected = 'selected = "selected"';
                            }

                            echo '<option value = "' . $member_order->display_order . '" ' . $selected . '>' . $member_order->name . '</option>';
                        }
                        ?>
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
          <button type="button" id="btn_cancel" class="btn btn-primary" onclick="cancel();">Cancel</button>
          <button type="submit" id="btn_merge" class="btn btn-primary">Merge</button>
        </div>
      </form>      
    </div>
    <!-- /.box -->
  </div>
  <!-- /.col -->
</div>
<script>
    function cancel()
    {
      window.location = SITE_URL + "social/darshika/merge_family_login";
    }
</script>
