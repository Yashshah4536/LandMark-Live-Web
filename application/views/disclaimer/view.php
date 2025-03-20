<div class="row" >
  <div class="col-md-12">
    <form method="post" class="form-horizontal" id="frm_news" name="frm_news" enctype="multipart/form-data" >
      <div class="box box-primary">
        <div class="box-body">
          <div class="row">
            <!-- Staff Information -->
            <div class="col-md-12">
              <div class="box-header with-border">
                <h3 class="box-title">View News</h3>
              </div>
              <div class="box-body">
                <div class="row">
                  <div class="col-md-4" id="div_ddlGroup">
                    <?php
                    foreach ($groups as $group)
                    {
                        if ($group->id == $data->gid)
                        {
                            $group_name = $group->name;
                        }
                    }
                    ?>
                    <label for="ddlGroup">News Group:</label>    <?php echo $group_name; ?>
                  </div>
                  <div class="col-md-4" id="div_ddlType">
                    <?php
                    foreach ($types as $type)
                    {
                        if ($type->id == $data->tid)
                        {
                            $type_name = $type->name;
                        }
                    }
                    ?>
                    <label for="ddlType">Post Type: </label>    <?php echo $type_name; ?>
                  </div>
                  <div class="col-md-4">
                        <?php  if ($data->tid == 2) {  ?>
                      <img src='<?php echo SITE_URL; ?>uploads/<?php echo $data->content_src; ?>' width="100px;" />
                      <?php }  else if ($data->tid > 2)  {  ?>
                      <a href="<?php echo SITE_URL; ?>uploads/<?php echo $data->content_src; ?>" target="_blank">Click Here</a>
                  <?php }  ?>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-12" id="div_ddlTemplate">
                    <?php
                    foreach ($templates as $template)
                    {
                        if ($template->id == $data->tpid)
                        {
                            $template_name = $template->name;
                        }
                    }
                    ?>
                    <label for="ddlTemplate">Template Name: </label>  <?php echo $template_name; ?>
                  </div>
                  <div class="col-md-12" id="div_txtContent">
                    <label for="txtContent">Description: </label>   <?php echo $data->content; ?>
                  </div>
                </div>
              </div> 
            </div>
          </div>
        </div>
        <input type="hidden" id="txt_id" name="txt_id" value="<?php echo $data->id; ?>" />
        <div class="box-footer">
          <a href=" <?php echo SITE_URL; ?>news/edit/<?php echo $data->id; ?>" class="btn btn-primary">Edit</a>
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