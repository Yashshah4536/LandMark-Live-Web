<div id="add_new" class="modal fade" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <form method="post" class="form-horizontal" id="frm_item" name="frm_item" enctype="multipart/form-data" >
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span></button>
          <h4 class="modal-title" id="add_new_title">Item Details</h4>
        </div>
        <div class="modal-body">

          <div class="row">
            <div class="col-md-12" id="div_txtName">
              <label for="txtName">Item Name</label>
              <input type="text" class="form-control" id="txtName" value="<?php echo $data->name; ?>" onblur="input_require($('#txtName'), 'Name cannot be empty');" placeholder="Name">
              <span class="help-block err" id="err_txtName"></span>
            </div>
          </div>
          <div class="row">
            <div class="col-md-12" id="div_ddlUnit">
              <label for="ddlUnit">Unit</label>
             <!-- <select id="ddlUnit" name="ddlUnit" class="form-control select2" style="width: 100%;">
                <option value="-1">Select</option>
                <?php
                echo '<option value = 0> Kilogram (kg) </option>';
                ?>
              </select> -->
               <input type="text" class="form-control" id="ddlUnit" value="<?php echo $data->unit; ?>" onblur="input_require($('#ddlUnit'), 'Unit cannot be empty');" placeholder="Unit">
              <span class="help-block err" id="err_ddlUnit"></span>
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
