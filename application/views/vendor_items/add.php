<div id="add_new" class="modal fade" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <form method="post" class="form-horizontal" id="frm_vendor_items" name="frm_vendor_items" enctype="multipart/form-data" >
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span></button>
          <h4 class="modal-title" id="add_new_title">Items for Vendor Association</h4>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-md-12" id="div_ddlName">
              <label for="ddlName">Vendor Name</label>
              <select id="ddlName" name="ddlName" class="form-control select2" style="width: 100%;">
                <option value="-1">Select</option>
                <?php
                foreach ($vendors as $vendor)
                {
                    if ($vendor->id == $data->vid)
                    {
                        echo '<option selected value = ' . $vendor->id . '>' . $vendor->name . '</option>';
                    }
                    else
                    {
                        echo '<option value = ' . $vendor->id . '>' . $vendor->name . '</option>';
                    }
                }
                ?>
              </select>
              <span class="help-block err" id="err_ddlName"></span>
            </div>
          </div>
          <div class="row">
            <div class="col-md-12" id="div_ddlItem">
              <label for="ddlItem">Item Name</label>
              <select id="ddlItem" name="ddlItem" class="form-control select2" style="width: 100%;">
                <option value="-1">Select</option>
                <?php
                foreach ($items as $item)
                {
                    if ($item->id == $data->vid)
                    {
                        echo '<option selected value = ' . $item->id . '>' . $item->name . '</option>';
                    }
                    else
                    {
                        echo '<option value = ' . $item->id . '>' . $item->name . '</option>';
                    }
                }
                ?>
              </select>
              <span class="help-block err" id="err_ddlItem"></span>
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
