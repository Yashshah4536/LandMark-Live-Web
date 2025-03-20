<form method="post" class="form-horizontal" id="frm_add_tmb_help" name="frm_add_tmb_help" enctype="multipart/form-data">
  <div class="row">
    <div class="col-xs-12">
      <div class="box">
        <div class="box-header">

          <div class="row">
            <div class="col-md-4" id="div_ddlMonth">
              <label for="ddlMonth">Select Month</label>
              <select class="form-control select2" multiple="" name="ddlMonth" id="ddlMonth" onblur="dd_require($('#ddlMonth'), 'Please select Month');" onchange="dd_require($('#ddlMonth'), 'Please select Month');">
                <option value="1" >January</option>
                <option value="2">February</option>
                <option value="3">March</option>
                <option value="4">April</option>
                <option value="5">May</option>
                <option value="6">June</option>
                <option value="7">July</option>
                <option value="8">August</option>
                <option value="9">September</option>
                <option value="10">October</option>
                <option value="11">November</option>
                <option value="12">December</option>
              </select>
              <span class="help-block err" id="err_ddlMonth"></span>
            </div>
            <div class="col-md-4" id="div_ddlYear">
              <label for="ddlYear">Select Year</label>
              <select class="form-control select2" name="ddlYear" id="ddlYear" onchange="check_help();">
                <?php
                $cnt = 2020;
                do
                {
                    echo "  <option value=" . $cnt . " >" . $cnt . "</option>";
                    $cnt++;
                }
                while ($cnt <= 2050);
                ?>
              </select>
              <span class="help-block err" id="err_ddlGender"></span>
            </div>
          </div>
        </div>
        <div class="box-body">
          <div class="row">
            <div class="col-md-12">
              <table id="dt_items" class="table table-bordered table-hover" width="100%">
                <thead>
                  <tr>
                      <th></th>
                      <th>Item Name</th>
                      <th>Item Unit</th>
                      <th>Qty/Person/Month</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  foreach ($items as $item) 
                  {
                  ?>
                    <tr>
                      <td>
                        <input type="checkbox" class="items" id="chkItem" name="item[]" value="<?php echo $item->id; ?>" <?php if ($item->checked == 1) echo "checked"; ?>/>
                      </td>
                      <td>
                        <label><?php echo $item->name; ?></label>
                      </td>
                      <td>
                        <label><?php echo $item->unit; ?></label>
                      </td>
                      <td>
                        <input type="text" class="form-control" id="txtItemQty_<?php echo $item->id; ?>" name="item_qty[<?php echo $item->id; ?>]" value="<?php echo $item->qty_person_month; ?>" <?php if ($item->checked == 0) echo "disabled"; ?>>
                      </td>
                    </tr>
                  <?php
                  }
                  ?>
                </tbody>
              </table>
            </div>
          </div>
          <div class="row">
            <div class="col-md-3">
              <button type="submit" class="btn btn-primary">Save Help</button>  
            </div>
          </div>
        </div>
      </div>
      <!-- /.box-body -->
    </div>
    <!-- /.box -->
  </div>
</form>
<!-- /.col -->
</div>
