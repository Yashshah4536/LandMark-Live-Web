<div id="add_new_group" class="modal fade" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <form method="post" class="form-horizontal" id="frm_group" name="frm_group" enctype="multipart/form-data" >
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span></button>
          <h4 class="modal-title" id="add_new_title">Group Details</h4>
        </div>
        <div class="modal-body">
          <input type="hidden" id="txt_id" name="txt_id" />
          <div class="row">
            <div class="col-md-12" id="div_ddlStatus">
              <label for="txtGroupName">Group Name</label>
              <input type="text" class="form-control" id="txtGroupName" name="txtGroupName" style="text-transform:uppercase" placeholder="Group Name">
            </div>
            <div class="col-md-12" id="div_txtGroupDetails">
              <label for="txtGroupDetails">Group Details</label>
              <input type="text" class="form-control" id="txtGroupDetails" name="txtGroupDetails" style="text-transform:uppercase" placeholder="Group Details">
            </div>
            <div class="col-md-12" id="div_ddlVatani">
              <label for="ddlVatani">Select Vatani</label>
              <select class="form-control" id="ddlVatani" name="ddlVatani">
              <option value="*" selected="selected">*</option>
              <?php
              $vatanis = get_all_vatani();
              foreach ($vatanis as $vatani)
              {
                  echo '<option value = "' . $vatani->id . '" >' . $vatani->name . '</option>';
              }
              ?>
              </select>
              <span class="help-block err" id="err_ddlVatani"></span>
            </div>
            <div class="col-md-12" id="div_ddlSampraday">
              <label for="ddlSampraday">Select Sampraday</label>
              <select class="form-control" id="ddlSampraday" name="ddlSampraday">
              <option value="*" selected="selected">*</option>
              <?php
              $sampradays = get_all_sampraday();
              foreach ($sampradays as $sampraday)
              {
                  echo '<option value = "' . $sampraday->id . '" >' . $sampraday->name . '</option>';
              }
              ?>
              </select>
              <span class="help-block err" id="err_ddlSampraday"></span>
            </div>
            <div class="col-md-12" id="div_ddlGachchh">
              <label for="ddlGachchh">Select Gachchh</label>
              <select class="form-control" id="ddlGachchh" name="ddlGachchh">
              <option value="*" selected="selected">*</option>
              <?php
              $gachchhs = get_all_gachchh();
              foreach ($gachchhs as $gachchh)
              {
                  echo '<option value = "' . $gachchh->id . '" >' . $gachchh->name . '</option>';
              }
              ?>
              </select>
              <span class="help-block err" id="err_ddlSampraday"></span>
            </div>
            <div class="col-md-12" id="div_txtCity">
              <label for="txtCity">City</label>
              <input type="text" class="form-control" id="txtCity" name="txtCity" placeholder="City" value="*">
            </div>
            <div class="col-md-12" id="div_txtCountry">
              <label for="txtCountry">Country</label>
              <input type="text" class="form-control" id="txtCountry" name="txtCountry" placeholder="Country" value="*">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Save changes</button>
        </div>
      </div>    
    </div>         
  </form>
</div>
