<div class="row" >
  <div class="col-md-12">
    <form method="post" class="form-horizontal" id="frm_template" name="frm_template" enctype="multipart/form-data" >
      <div class="box box-primary">
        <div class="box-body">
          <div class="row">
            <!-- Staff Information -->
            <div class="col-md-12">
              <div class="box-header with-border">
                <h3 class="box-title">Templates</h3>
              </div>
              <div class="box-body">
                <div class="row">
                  <div class="col-md-12" id="div_ddlGroup">
                    <label for="ddlGroup">Group <span style="color:red;">*</span></label>
                    <select id="ddlGroup" name="ddlGroup" onchange="dd_require($('#ddlGroup'), 'Please select group');" onblur="dd_require($('#ddlGroup'), 'Please select group');"  class="form-control select2" style="width: 100%;">
                      <option value="-1">Select</option>
                      <?php
                      foreach ($groups as $group)
                      {
                          if($group->id == $data->group_id)
                          {
                            echo '<option selected value = ' . $group->id . '>' . $group->name . '</option>';
                          }
                          else
                          {
                            echo '<option value = ' . $group->id . '>' . $group->name . '</option>';  
                          }
                          
                      }
                      ?>
                    </select>
                    <span class="help-block err" id="err_ddlGroup"></span>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-12" id="div_txtName">
                    <label for="txtName">Template Name<span style="color:red;">*</span></label>
                    <input type="text" class="form-control" id="txtName" placeholder="Template name" value="<?php echo $data->name; ?>" onblur="input_require($('#txtName'), 'Template name cannot be empty');">
                    <span class="help-block err" id="err_txtName"></span>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-12" id="div_txtContent">
                    <label for="txtContent">Description <span style="color:red;">*</span></label>
                     <textarea name="txtContent" class="form-control required"  id="txtContent" rows="10" cols="80"><?php echo $data->content; ?></textarea>
                    <span class="help-block err" id="err_txtContent"></span>
                  </div>
                  <!--<div class="col-md-8" id="div_txtContent">
                    <input type="hidden" id="hdnTemplate" name="hdnTemplate" />
                    <label for="txtContent">Description <span style="color:red;">*</span></label>
                     <textarea name="txtContent" class="form-control required"  id="txtContent" rows="10" cols="80"><?php echo $data->content; ?></textarea>
                    <span class="help-block err" id="err_txtContent"></span>
                  </div>
                  <div class="col-md-4" id="div_txtTemplate">
                    <input type="button" onclick="get_template_variables();" value="Get Variables"/>
                    <div id="div_update_template" style="float: right; display: none;">                    
                      <input type="button" onclick="update_template();" value="Update Template"/>
                    </div>
                    <table id="dt_variables" width="100%" class="table table-bordered table-hover">
                      <tbody>                      
                      <?php
                      foreach ($data->variables as $variable)
                      {
                      ?>
                        <tr>
                          <input type="hidden" name="idsValue" class="idsValue" value="<?php echo $variable->id ?>">
                          <td><label><?php echo $variable->variable ?></label></td>
                          <td><?php echo $variable->code; ?></td>
                          <td><?php echo $variable->length; ?></td>
                        </tr>
                      <?php
                      }
                      ?>
                      </tbody>
                    </table>
                  </div>-->
                </div>
              </div> 
            </div>
          </div>
        </div>
        <input type="hidden" id="txt_id" name="txt_id" value="<?php echo $data->id; ?>" />
        <div class="box-footer">
          <button type="submit" class="btn btn-primary">Submit</button>
          &nbsp;&nbsp;
          <button type="button" id="btn_back" class="btn btn-primary" onclick="back_click()">Back</button>
        </div>
      </div>      
    </form>
  </div>
  <!-- /.box -->
</div>
<!-- /.col -->
</div>