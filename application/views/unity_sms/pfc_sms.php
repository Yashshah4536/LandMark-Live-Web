<div class="row" >
  <div class="col-md-12 col-sm-12 col-xs-12">
    <form method="post" class="form-horizontal" id="frm_send_pfc_sms" name="frm_send_pfc_sms" enctype="multipart/form-data" >
      <div class="box box-primary">
        <div class="box-body">
          <div class="row">
            <!-- Staff Information -->
            <div class="col-md-12  col-sm-12 col-xs-12">
              <div class="box-body">
                <div class="row">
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
                </div>
                <div class="row">
                  <div class="col-md-4" id="div_ddlSMSTemplates">
                    <label for="ddlSMSTemplates">SMS Templates<span style="color:red;">*</span></label>
                    <select class="form-control" id="ddlSMSTemplates" name="ddlSMSTemplates" required onchange="get_message();">
                    <option value="" selected="selected"></option>
                    <?php
                    foreach ($sms_templates as $sms_template)
                    {
                        echo '<option value=' . $sms_template->id . ' data-sender="' . $sms_template->sms_sender_id . '">' . $sms_template->template_name . '</option>';
                    }
                    ?>
                    </select>
                    <span class="help-block err" id="err_ddlSMSTemplates"></span>
                  </div>
                  <div class="col-md-4" id="div_txtSenderId">
                    <label for="txtSenderId">Sender Id</label>
                    <input type="text" class="form-control" id="txtSenderId" name="txtSenderId" readonly>
                    <span class="help-block err" id="err_txtSenderId"></span>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-4" id="div_ddlPFCGroup">
                    <label for="ddlPFCGroup">PFC Group Name<span style="color:red;">*</span></label>
                    <select class="form-control" id="ddlPFCGroup" name="ddlPFCGroup" required onchange="get_pfc_numbers();">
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
                    <select class="form-control select2" required multiple="multiple" disabled="true" id="ddlPFC" name="ddlPFC">
                    </select>
                    <span class="help-block err" id="err_ddlPFC"></span>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-6" id="div_txtTemplate">
                    <input type="hidden" id="txtTemplate" name="txtTemplate" />
                    <label for="txtMessage">Message<span style="color:red;">*</span></label>
                    <div style="float: right;"><span id="msg_count">0 characters</span></div>
                    <textarea class="form-control" id="txtMessage" name="txtMessage" readonly="readonly" rows="10" cols="80"></textarea>
                    <span class="help-block err" id="err_txtMessage"></span>
                    <div class="row">
                      <div class="col-md-6" id="div_txtTemplate">
                        <label>Template Name</label>
                        <div id="div_templatename"></div>
                      </div>
                      <div class="col-md-6" id="div_txtTemplate">
                        <label>Template Id</label>
                        <div id="div_templateid"></div>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6" id="div_txtTemplate">
                    <label for="txtMessage">Variables</label>
                    <table id="dt_variables" width="100%" class="table table-bordered table-hover">
                      <tbody>
                        
                      </tbody>
                    </table>
                  </div>
                </div>
                <br/><br/>
                <div class="row">
                  <div class="col-md-2">
                    <input type="checkbox" id="cbScheduleSms" name="cbScheduleSms" value="Schedule SMS" onclick="show_schedule();"> 
                    Schedule SMS
                  </div>
                  <div class="col-md-3" id="div_schedule_sms" style="display: none;">
                    <label for="txtScheduleAt">Schedule At<span style="color:red;">*</span></label>
                    <input size="16" type="text"  id="txtScheduleAt" name="txtScheduleAt" value="" readonly class="form_datetime form-control">
                  </div>
                </div>
              </div> 
            </div>
          </div>
        </div>
        <div class="box-footer">
          <button type="submit" id="send_sms" class="btn btn-primary">Send SMS</button>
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
