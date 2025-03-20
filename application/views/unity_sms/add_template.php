<div class="row" >
  <div class="col-md-12 col-sm-12 col-xs-12">
    <form method="post" class="form-horizontal" id="frm_sms_template" name="frm_sms_template" enctype="multipart/form-data" >
      <div class="box box-primary">
        <div class="box-body">
          <div class="row">
            <!-- Staff Information -->
            <div class="col-md-12  col-sm-12 col-xs-12">
              <div class="box-body">
                <div class="row">                  
                  <div class="col-md-4" id="div_ddlSenderId">
                    <label for="ddlSenderId">Sender Id<span style="color:red;">*</span></label>
                    <select class="form-control" id="ddlSenderId" name="ddlSenderId">
                    <option value="" selected="selected"></option>
                    <?php
                    foreach ($sms_senders as $sms_sender)
                    {
                        $selected = '';
                        if ($sms_sender->id == $data->sender_id)
                        {
                          $selected = 'selected = "selected"';
                        }

                        echo '<option value = ' . $sms_sender->id . ' ' . $selected . '>' . $sms_sender->sender_id . '</option>';
                    }
                    ?>
                    </select>
                  </div>
                  <div class="col-md-4" id="div_txtTemplateId">
                    <label for="txtTemplateId">Template Id (DLT_TE_ID)<span style="color:red;">*</span></label>
                    <input type="text" class="form-control" required id="txtTemplateId" name="txtTemplateId" placeholder="" value="<?php echo $data->template_id; ?>">
                    <span class="help-block err" id="err_txtTemplateId"></span>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-4" id="div_txtTemplateName">
                    <label for="txtTemplateName">Template Name<span style="color:red;">*</span></label>
                    <input type="text" class="form-control" required id="txtTemplateName" name="txtTemplateName" placeholder="" value="<?php echo $data->template_name; ?>">
                    <span class="help-block err" id="err_txtTemplateName"></span>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-8" id="div_txtTemplate">
                    <input type="hidden" id="hdnTemplate" name="hdnTemplate" />
                    <span class="help-block err" id="err_txtMessage"></span>
                    <div style="float: right;"><span id="msg_count">0 characters</span></div>
                    <label for="txtTemplate">Template<span style="color:red;">*</span></label>
                    <textarea class="form-control" required id="txtTemplate" name="txtTemplate" rows="10" cols="80" onchange="show_count();"><?php echo $data->template; ?></textarea>
                    <span class="help-block err" id="err_txtTemplate"></span>
                  </div>
                  <div class="col-md-4" id="div_txtTemplate">
                    <input type="button" onclick="get_variables();" value="Get Variables"/>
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
    <h3> Message Code </h3>
    <table class="table table-bordered table-hover">
      <thead>
        <th></th>
        <th></th>
        <th></th>
      </thead>
      <tbody>
        <?php
        foreach ($sms_codes as $sms_code)
        {
        ?>
          <tr>
            <td><?php echo $sms_code->code_name; ?></td>
            <td><?php echo $sms_code->code; ?></td>
          </tr>
        <?php
        }
        ?>
      </tbody>
    </table>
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
