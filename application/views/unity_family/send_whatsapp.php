<div id="unity_send_whatsapp" class="modal fade" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <form method="post" class="form-horizontal" id="frm_send_whatsapp" name="frm_send_whatsapp" enctype="multipart/form-data" >
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span></button>
          <h4 class="modal-title" id="add_new_title">Whatsapp Message</h4>
        </div>
        <div class="modal-body">
          <input type="hidden" id="vatani1" name="vatani" />
          <input type="hidden" id="sampraday1" name="sampraday" />
          <input type="hidden" id="gachchh1" name="gachchh" />
          <input type="hidden" id="country1" name="country" />
          <input type="hidden" id="city1" name="city" />
          <div class="row">
            <div class="col-md-6" id="div_ddlVatani">
              <select class="form-control" id="ddlPFCDataType" name="ddlPFCDataType" onchange="change_data_type();">
                <option value="1" selected="selected">Filtered</option>
                <option value="2">Individual PFC Numbers</option>
              </select>
              <span class="help-block err" id="err_ddlVatani"></span>
            </div>
            <div class="col-md-6" id="div_ddlPFC">
              <select class="form-control select2" id="ddlPFC" name="ddlPFC[]" multiple style="width: 100%">
              <?php
              foreach ($pfc_nos as $pfc_no)
              {
                  echo '<option value = ' . $pfc_no->id . '>' . $pfc_no->id . '</option>';
              }
              ?>
              </select>
              <span class="help-block err" id="err_ddlPFC"></span>
            </div>
            <div class="col-md-12" id="div_txtMessage">
              <label>Message<span style="color:red;">*</span></label>
              <textarea id="txtMessage" name="txtMessage" class="form-control" rows="10" required></textarea>
              <span class="help-block err" id="err_txtMessage"></span>
            </div>
            <div class="col-md-12" id="div_txtMessage">
              <input type="text" class="form-control" value="[[URL]]" readonly>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Send</button>
        </div>
      </div>    
    </div>         
  </form>
</div>
