<div class="row" >
  <div class="col-md-12">
    <form method="post" class="form-horizontal" id="frm_news" name="frm_news" enctype="multipart/form-data" >
      <div class="box box-primary">
        <div class="box-body">
          <div class="row">
            <!-- Staff Information -->
            <div class="col-md-12">
              <div class="box-header with-border">
                <h3 class="box-title">Add Scheduled News</h3>
              </div>
              <div class="box-body">
                <div class="row">
                  <div class="col-md-4" id="div_ddlGroup">
                    <label for="ddlGroup">News Group <span style="color:red;">*</span></label>
                    <select id="ddlGroup" name="ddlGroup" onchange="get_templates($('#ddlGroup'));"  class="form-control select2" style="width: 100%;">
                      <option value="-1">Select News Group</option>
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
                  <div class="col-md-4" id="div_ddlType">
                    <label for="ddlType">Post Type<span style="color:red;">*</span></label>
                    <select id="ddlType" name="ddlType" class="form-control select2" style="width: 100%;" onchange='show_fileupload($("#ddlType"));'>
                      <option value="-1">Select Content Type</option>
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
                  <div class="row">
                    <div class="col-md-6" id="div_ddlTemplate">
                      <label for="ddlTemplate">Template Name<span style="color:red;">*</span></label>
                      <select id="ddlTemplate" name="ddlTemplate" class="form-control select2" style="width: 100%;">
                        <option value="-1">Select Template</option>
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
                    <div class="col-md-6" >
                      <label for="txtScheduleAt">Schedule At<span style="color:red;">*</span></label>
                      <input size="16" type="text"  id="txtScheduleAt" name="txtScheduleAt" value="<?php echo $data->scheduled_at; ?>" readonly class="form_datetime form-control">
                    </div>
                    <div class="col-md-12" id="div_txtContent">
                      <label for="txtContent">Description<span style="color:red;">*</span></label>
                      <textarea name="txtContent" class="form-control required"  id="txtContent" rows="10" cols="80"><?php echo $data->content; ?></textarea>
                      <span class="help-block err" id="err_txtContent"></span>
                    </div>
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