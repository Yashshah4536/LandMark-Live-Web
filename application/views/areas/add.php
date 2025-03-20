<div id="add_new" class="modal fade" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <form method="post" class="form-horizontal" id="frm_area" name="frm_area" enctype="multipart/form-data" >
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span></button>
          <h4 class="modal-title" id="add_new_title">Area Details</h4>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-md-12" id="div_ddlCity">
              <label for="ddlCity">City</label>
              <select id="ddlCity" name="ddlCity" class="form-control select2" style="width: 100%;">
                <option value="-1">Select</option>
                <?php
                foreach ($cities as $city)
                {
                    if ($city->id == $data->cid)
                    {
                        echo '<option selected value = ' . $city->id . '>' . $city->name . '</option>';
                    }
                    else
                    {
                        echo '<option value = ' . $city->id . '>' . $city->name . '</option>';
                    }
                }
                ?>
              </select>
              <span class="help-block err" id="err_ddlCity"></span>
            </div>
          </div>
          <div class="row">
            <div class="col-md-12" id="div_txtName">
              <label for="txtName">Area Name</label>
              <input type="text" class="form-control" id="txtName" value="<?php echo $data->name; ?>" onblur="input_require($('#txtName'), 'Name cannot be empty');" placeholder="Name">
              <span class="help-block err" id="err_txtName"></span>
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
