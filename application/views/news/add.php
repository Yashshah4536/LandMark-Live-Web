<div class="row" >
  <div class="col-md-12 col-sm-12 col-xs-12">
    <form method="post" class="form-horizontal" id="frm_news" name="frm_news" enctype="multipart/form-data" >
      <div class="box box-primary">
        <div class="box-body">
          <div class="row">
            <!-- Staff Information -->
            <div class="col-md-12  col-sm-12 col-xs-12">
              <div class="box-header with-border">
                <h3 class="box-title">Add News</h3>
              </div>
              <div class="box-body">
                <!--<div class="row">
                  <div class="col-md-4" id="div_ddlPFC">
                    <label for="ddlPFC">Message PFC Number</label>
                    <select class="form-control select2" id="ddlPFCNo" name="ddlPFCNo" onchange="get_pfc_members();">
                    <option value="" selected="selected"></option>
                    <?php
                    foreach ($pfc_nos as $pfc_no)
                    {
                        echo '<option value = ' . $pfc_no->id . '>' . $pfc_no->id . '</option>';
                    }
                    ?>
                    </select>
                    <span class="help-block err" id="err_ddlPFC"></span>
                  </div>
                  <div class="col-md-4" id="div_ddlPFCMembers">
                    <label for="ddlPFCMembers">Message PFC Member</label>
                    <select class="form-control" id="ddlPFCMembers" name="ddlPFCMembers">
                    </select>
                    <span class="help-block err" id="err_ddlPFCMembers"></span>
                  </div>
                </div>-->
                <div class="row">
                  <?php
                  if ($this->session->userdata['logged_in']['TYPE'] != 0 || $group_show == true)
                  {
                      ?>
                      <div class="col-md-4 " id="div_ddlGroup">
                        <label for="ddlGroup">News Group<span style="color:red;">*</span></label>
                        <select id="ddlGroup" name="ddlGroup" onchange="get_templates($('#ddlGroup'));"  class="form-control" style="width: 100%;">
                          <option value="-1">Select</option>
                          <?php
                          foreach ($groups as $group)
                          {
                              if ($group->id == $data->gid)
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
                      <?php
                  }
                  else
                  {
                      ?>
                      <div class="col-md-4" id="div_ddlGroup">
                        <label for="ddlGroup">News Group<span style="color:red;">*</span></label>
                        <select id="ddlGroup" name="ddlGroup" disabled=""  class="form-control" style="width: 100%;">
                          <option value="-1">Select</option>
                          <?php
                          echo '<option selected value = ' . $data->gid . '>' . $data->group_name . '</option>';
                          ?>
                        </select>
                        <span class="help-block err" id="err_ddlGroup"></span>
                      </div>
                  <?php } ?>
                  <div class="col-md-4" id="div_ddlType">
                    <label for="ddlType">Post Type<span style="color:red;">*</span></label>
                    <select id="ddlType" name="ddlType" class="form-control" style="width: 100%;" onchange='show_fileupload($("#ddlType"));'>
                      <option value="-1">Select</option>
                      <?php
                      foreach ($types as $type)
                      {
                          if ($type->id == $data->tid)
                          {
                              echo '<option selected value = ' . $type->id . '>' . $type->name . '</option>';
                          }
                          else
                          {
                              echo '<option value = ' . $type->id . '>' . $type->name . '</option>';
                          }
                      }
                      ?>
                    </select>
                    <span class="help-block err" id="err_ddlType"></span>
                  </div>
                  <?php
                  if ($data->tid == 2)
                  {
                      ?>
                      <img src='<?php echo $data->content_src; ?>' width="100px;" />
                      <div class="col-md-4" id="div_fuUpload">
                        <label for="fuUpload">Upload File<span style="color:red;">*</span></label>
                        <input type="file" class="form-control" id="fuUpload[]"name="fuUpload[]" placeholder="Upload File">
                        <span class="help-block err" id="err_fuUpload"></span>
                      </div>
                      <?php
                  }
                  else if ($data->tid > 2)
                  {
                      ?>
                      <a href="<?php echo SITE_URL; ?>apis/uploads/news/<?php echo $data->content_src; ?>" target="_blank">Click Here</a>
                      <div class="col-md-4" id="div_fuUpload">
                        <label for="fuUpload">Upload File<span style="color:red;">*</span></label>
                        <input type="file" class="form-control" id="fuUpload[]"name="fuUpload[]" placeholder="Upload File">
                        <span class="help-block err" id="err_fuUpload"></span>
                      </div>
                  <?php } ?>
                  <div class="col-md-4" id="div_fuUpload" style="display:none;">
                    <label for="fuUpload">Upload File<span style="color:red;">*</span></label>
                    <input type="file" class="form-control" id="fuUpload[]"name="fuUpload[]" placeholder="Upload File">
                    <span class="help-block err" id="err_fuUpload"></span>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-12" id="div_ddlTemplate">
                    <label for="ddlTemplate">Template Name</label>
                    <select id="ddlTemplate" name="ddlTemplate" onchange="get_template_content();" class="form-control" style="width: 100%;">
                      <option value="-1">Select</option>
                      <?php
                      foreach ($templates as $template)
                      {
                          if ($template->id == $data->tpid)
                          {
                              echo '<option selected value = ' . $template->id . '>' . $template->name . '</option>';
                          }
                          else
                          {
                              echo '<option value = ' . $template->id . '>' . $template->name . '</option>';
                          }
                      }
                      ?>
                    </select>
                    <span class="help-block err" id="err_txtName"></span>
                  </div>
                  <div class="col-md-12" id="div_txtContent">
                    <label for="txtContent">Description<span style="color:red;">*</span></label>
                    <textarea name="txtContent" class="form-control required"  id="txtContent" rows="10" cols="80"><?php echo $data->content; ?></textarea>
                    <span class="help-block err" id="err_txtContent"></span>
                  </div>
                  <!--<div class="col-md-8" id="div_txtContent">
                    <input type="hidden" id="txtTemplate" name="txtTemplate" />
                    <label for="txtContent">Description<span style="color:red;">*</span></label>
                    <textarea name="txtContent" class="form-control required"  id="txtContent" rows="10" cols="80"><?php echo $data->content; ?></textarea>
                    <span class="help-block err" id="err_txtContent"></span>
                  </div>
                  <?php
                  if ($can_edit)
                  {
                  }
                  else
                  {
                  ?>
                  <div class="col-md-4" id="div_txtTemplate">
                    <label for="txtMessage">Variables</label>
                    <table id="dt_variables" width="100%" class="table table-bordered table-hover">
                      <tbody>
                      </tbody>
                    </table>
                  </div>
                  <?php
                  }
                  ?>-->
                </div>
                <?php
                if (empty($data) && check_role_access($this->session->userdata['logged_in']['USER_ID'], 'whatsapp_news')->id != '')
                {
                ?>
                <div class="row">
                  <div class="col-md-2">
                    <input type="checkbox" id="cbWhatsapp" name="cbWhatsapp" onchange="check_whatsapp();">
                    <label for="cbWhatsapp"> Whatsapp</label>
                    <span class="help-block err" id="err_cbWhatsapp"></span>
                  </div>
                  <div class="col-md-2" id="div_ddlMobileType">
                    <select class="form-control" id="ddlMobileType" name="ddlMobileType">
                      <option value="0">All</option>
                      <option value="1" selected="selected">Head</option>
                      <option value="2">Family Members</option>
                    </select>
                    <span class="help-block err" id="err_ddlMobileType"></span>
                  </div>
                  <div class="col-md-2" id="div_ddlGroupType">
                    <select class="form-control" id="ddlGroupType" name="ddlGroupType" onchange="get_group_names();">
                      <option value="1" selected="selected">Family Groups</option>
                      <option value="2">PFC Groups</option>
                    </select>
                    <span class="help-block err" id="err_ddlGroupType"></span>
                  </div>
                  <div class="col-md-3" id="div_ddlGroupNames">
                    <select class="form-control select2" id="ddlGroupNames" name="ddlGroupNames[]" multiple>
                    <?php
                    foreach ($family_groups as $group)
                    {
                        echo '<option value = ' . $group->group_name . '>' . str_pad($group->id, 2,'0', STR_PAD_LEFT) . $group->group_name . '</option>';
                    }
                    ?>
                    </select>
                    <span class="help-block err" id="err_ddlGroupNames"></span>
                  </div>
                </div>
                <?php
                }
                ?>
              </div> 
            </div>
          </div>
        </div>
        <input type="hidden" id="txt_id" name="txt_id" value="<?php echo $data->id; ?>" />
        <div class="box-footer">
          <?php
          if ($can_edit)
          {
              ?>
              <button type="submit" class="btn btn-primary">Save</button>
              <?php
          }
          else
          {
              ?>
              <button type="submit" class="btn btn-primary">Send</button>
          <?php } ?>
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