<form method="post" class="form-horizontal" id="frm_generate_help" name="frm_generate_help" enctype="multipart/form-data" >
  <div class="row">
    <div class="col-xs-12">
      <div class="box">
        <div class="box-header">
          <div class="row">
            <input type="hidden" id="help_id" value="<?php echo $help_details->id; ?>">
            <div class="col-md-4" id="div_ddlMonth">
              <label>Month Names : </label>
              <?php echo $help_details->month_names; ?>
            </div>
            <div class="col-md-4" id="div_ddlYear">
              <label>Year :</label>
              <?php echo $help_details->year; ?>
            </div>
          </div>
          <div class="row">
            <div class="col-md-4" id="div_ddlVendors">
              <label for="ddlVendors">Select Vendors</label>
              <select class="form-control select2" name="ddlVendors" id="ddlVendors" onchange="get_vendor_items();">
                <option value=""></option>
                <?php
                foreach ($vendors as $vendor)
                {
                    if ($vendor->name != 'cash')
                    {
                        echo '<option value = ' . $vendor->id . '>' . $vendor->name . '</option>';
                    }
                }
                ?>
              </select>
              <span class="help-block err" id="err_ddlGender"></span>
            </div>
          </div>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
          <div class="row">
            <div class="col-md-12">
              <table id="dt_items" class="table table-bordered table-hover" width="100%">
                <thead>
                  <tr>
                      <th>Item Name</th>
                      <th>Item Unit</th>
                      <th>Qty/Person/Month</th>
                      <th>Rate/Unit</th>
                  </tr>
                </thead>
                <tbody>                  
                </tbody>
              </table>
            </div>
          </div>
          <div class="row">
            <div class="col-md-3">
              <button type="submit" id="btnGenerate" class="btn btn-primary">Generate Help</button>  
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
