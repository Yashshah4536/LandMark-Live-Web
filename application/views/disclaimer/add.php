<div class="row" >
  <div class="col-md-12 col-sm-12 col-xs-12">
    <form method="post" class="form-horizontal" id="frm_disclaimer" name="frm_disclaimer" enctype="multipart/form-data" >
      <div class="box box-primary">
        <div class="box-body">
          <div class="row">
            <!-- Staff Information -->
            <div class="col-md-12  col-sm-12 col-xs-12">
              <div class="box-header with-border">
                <h3 class="box-title">Add Disclaimer</h3>
              </div>
              <div class="box-body">
                <div class="row">
                  <div class="col-md-4 " id="div_ddlGroup">
                    <label for="ddlGroup">Module Name<span style="color:red;">*</span></label>
                    <select id="ddlGroup" name="ddlGroup"  class="form-control select2" style="width: 100%;">
                      <option value="-1">Select</option>
                      <option value ="1">Trade Center - Seller</option>
                      <option value ="2">Trade Center - Buyer</option>
                      <option value ="3">Recruiter</option>
                      <option value ="4">Employment</option>
                    </select>
                    <span class="help-block err" id="err_ddlGroup"></span>
                  </div>
                </div>
                <div class="row">

                  <div class="col-md-12" id="div_txtContent">
                    <label for="txtContent">Description<span style="color:red;">*</span></label>
                    <textarea name="txtContent" class="form-control required"  id="txtContent" rows="10" cols="80"><?php echo $data->content; ?></textarea>
                    <span class="help-block err" id="err_txtContent"></span>
                  </div>
                </div>
              </div> 
            </div>
          </div>
        </div>
        <input type="hidden" id="txt_id" name="txt_id" value="<?php echo $data->id; ?>" />
        <div class="box-footer">
          <?php
          if ($can_edit)
          {
              ?>
              <button type="submit" class="btn btn-primary">Save</button>
              <?php
          }
          else
          {
              ?>
              <button type="submit" class="btn btn-primary">Save</button>
          <?php } ?>
          &nbsp;&nbsp;
          <button type="button" id="btn_back" class="btn btn-primary" onclick="back_click()">Back</button>
        </div>
      </div>      
    </form>
  </div>
  <!-- /.box -->
</div>
<!-- /.col -->
</div>