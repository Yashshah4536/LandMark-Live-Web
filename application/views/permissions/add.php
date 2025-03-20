<div id="add_new" class="modal fade" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <form method="post" class="form-horizontal" id="frm_permission" name="frm_permission" enctype="multipart/form-data" >
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">×</span></button>
        <h4 class="modal-title" id="add_new_title">Page's Permission Information</h4>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-md-12" id="div_txtName">
            <label for="txtName">Name</label>
            <input type="text" class="form-control" id="txtName" onblur="input_require($('#txtName'),'Name cannot be empty');" placeholder="Name">
            <span class="help-block err" id="err_txtName"></span>
          </div>
        </div>
        <div class="row">          
          <div class="col-md-12" id="div_chkParent">
            <input type="checkbox" checked="true" id="chkParent">
            <label for="chkParent">Is this page a parent page?
            </label> <span style="font-size: 11px; font-weight: bold; color: red;">(check if yes)</span>
            <span class="help-block err" id="err_chkParent"></span>
          </div>
        </div>
        <div class="row">          
          <div class="col-md-12" id="div_ddlParent" style="display: none;">
            <label>Select Parent Page</label>
            <select id="ddlParent" name="ddlParent" class="form-control select2" style="width: 100%;">
              <option value="-1">Select Parent Page</option>
              <?php
              foreach ($parents as $parent)
              {
                  echo '<option value = ' . $parent->id . '>' . $parent->name . '</option>';
              }
              ?>
            </select>
            <span class="help-block err" id="err_ddlParent"></span>
          </div>
        </div>
        <input type="hidden" id="txt_id" name="txt_id" value="<?php echo $data->id; ?>" />
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Save changes</button>
      </div>
    </div>    
  </div>         
</form>
</div>
