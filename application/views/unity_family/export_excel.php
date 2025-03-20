<div id="export_excel" class="modal fade" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <form method="post" class="form-horizontal" id="frm_export_excel" name="frm_export_excel" enctype="multipart/form-data" >
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span></button>
          <h4 class="modal-title" id="add_new_title">Export File</h4>
        </div>
        <div class="modal-body">
          <input type="hidden" id="vatani" name="vatani" />
          <input type="hidden" id="sampraday" name="sampraday" />
          <input type="hidden" id="gachchh" name="gachchh" />
          <input type="hidden" id="country" name="country" />
          <input type="hidden" id="city" name="city" />
          <div class="row">
            <div class="col-md-4" id="div_ddlVatani">
              <select class="form-control" id="ddlFileType" name="ddlFileType">
                <option value="1" selected="selected">All</option>
                <option value="2">Filtered</option>
              </select>
              <span class="help-block err" id="err_ddlVatani"></span>
            </div>
            <div class="col-md-4" id="div_ddlActive">
              <select class="form-control" id="ddlActive" name="ddlActive">
                <option value="">All</option>
                <option value="1" selected="selected">Active</option>
                <option value="0">Inactive</option>
              </select>
              <span class="help-block err" id="err_ddlActive"></span>
            </div>
            <div class="col-md-4" id="div_ddlVatani">
              <select class="form-control" id="ddlDataType" name="ddlDataType" onchange="get_field_names();">
                <option value="1" selected="selected">PFC Details</option>
                <option value="2">Family Member Details</option>
                <option value="3">PFC VCF File</option>
                <option value="4">Family Members VCF File</option>
              </select>
              <span class="help-block err" id="err_ddlVatani"></span>
            </div>
            <div class="col-md-12" id="div_ddlVatani" style="display: none;">
              <label for="ddlFields">Select Fields</label>
              <select class="form-control" id="ddlFields" name="ddlFields" size="10" multiple>              
              </select>
              <span class="help-block err" id="err_ddlVatani"></span>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Export</button>
        </div>
      </div>    
    </div>         
  </form>
</div>
