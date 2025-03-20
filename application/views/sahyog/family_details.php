<div id="family_details" class="modal fade" aria-hidden="true" data-backdrop="static" data-keyboard="false">
  <form method="post" class="form-horizontal" id="frm_family_details" name="frm_family_details" enctype="multipart/form-data" >
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span></button>
          <h4 class="modal-title" id="add_new_title">User's Information</h4> 
          <span class="pull-right" style="cursor: pointer; color:skyblue;" id="activity">View Activity Status</span>
        </div>
        <input type="hidden" id="request_id" name="request_id" value="" />
        <input type="hidden" id="pfc_no" name="pfc_no" value="" />
        <div id="member_family_details">

          <div class="modal-body">

            <div id="vadil_sanman">

              <div class="row form-group">
                <div class="col-md-4 col-xs-4" id="div_txtName">
                  <label for="txtName">Name</label>
                  <span id="txtAddress"></span>
                </div>
                <div class="col-md-1 col-xs-1" id="div_txtName">
                  <label for="txtName">VS</label>
                  <span id="txtAddress"></span>
                </div>
                <div class="col-md-1 col-xs-1" id="div_txtName">
                  <label for="txtName">TB</label>
                  <span id="txtAddress"></span>
                </div>
                <div class="col-md-1 col-xs-1" id="div_txtName">
                  <label for="txtName">VP</label>
                  <span id="txtAddress"></span>
                </div>
              </div>
              <div id="member_details">
              </div>
              <div class="row">
                <div class="col-md-12  col-xs-12" id="div_ddlName">
                  <label for="ddlName">Remarks</label>
                  <input type="text" class="form-control" id="txtRemarks" name="txtRemarks" value="" />
                  <span id="txtAddress"></span> 
                </div>
              </div>
              <div class="row">
                <div class="col-md-12  col-xs-12" id="div_ddlName">
                  <label for="ddlName">Vendor Name</label>
                  <select id="ddlName" name="ddlName" class="form-control" style="width: 100%;">
                    <option value="0">Select</option>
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
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary">Process Request</button>
          </div>
        </div>

        <div id="member_activity_details">
          <div class="modal-body">
            <div id="vadil_sanman">
              <div class="row form-group">
                <div class="col-md-2" id="div_txtName">
                  <label for="txtName">Name</label>
                  <span id="txtAddress"></span>
                </div>
                <div class="col-md-3" id="div_txtName">
                  <label for="txtName">Category Name</label>
                  <span id="txtAddress"></span>
                </div>
                <div class="col-md-1" id="div_txtName">
                  <label for="txtName">Status</label>
                  <span id="txtAddress"></span>
                </div>
                <div class="col-md-2" id="div_txtName">
                  <label for="txtName">Created</label>
                  <span id="txtAddress"></span>
                </div>
                <div class="col-md-2" id="div_txtName">
                  <label for="txtName">Approved</label>
                  <span id="txtAddress"></span>
                </div>
                <div class="col-md-2" id="div_txtName">
                  <label for="txtName">Closed</label>
                  <span id="txtAddress"></span>
                </div>
              </div>
              <div id="activity_details" style="max-height: 400px; overflow-x: hidden;">
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default pull-left" id="close_activity">Close</button>
          </div>
        </div>
      </div>    
    </div>         
  </form>
</div>
