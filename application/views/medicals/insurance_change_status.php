<div class="row" >
  <div class="col-md-12">
    <form method="post" class="form-horizontal" id="frm_insurance_change_status" name="frm_insurance_change_status" enctype="multipart/form-data" >
      <div class="box box-primary">
        <div class="box-body">
          <div class="row">
            <!-- Staff Information -->
            <div class="col-md-12">
              <div class="box-header"><h3><?php echo $subpage_title; ?></h3></div>
              <div class="box-body">
                <div class="row">
                  <div class="col-md-2" id="div_txtName">
                    <label for="ddlStatus">Status</label>
                    <select name="ddlStatus" id="ddlStatus" class="form-control" >
                      <option value="-1"></option>
                      <option value="2">Approved</option>
                      <option value="3">Disapproved</option>
                    </select>
                    <span class="help-block err" id="err_ddlStatus"></span>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-2" id="div_txtName">
                    <label for="txtRemarks">Remarks</label>
                    <textarea class="form-control" id="txtRemarks" name="txtRemarks" onblur="input_require($('#txtRemarks'), 'Remarks cannot be empty');" placeholder="Remarks"></textarea>
                    <span class="help-block err" id="err_txtRemarks"></span>
                  </div>
                </div>
                <div class="row">
                  <div class="box-body" style="position: relative; overflow: auto;width: 100%;">
                    <table id="dt_medical_requests" width="100%" class="table table-bordered table-hover">
                      <thead width="100%">
                        <tr width="100%">

                          <th>Member Name</th>
                          <th>Age</th>
                          <th>Verified Amount</th>
                          <th>Approve Amount</th>
                          <th></th>
                        </tr>
                      </thead>
                      <tbody >
                        <?php
                        foreach ($data as $list)
                        {
                            ?>
                        <tr>
                          <td><?php echo $list->member_name; ?></td>
                          <td><?php echo $list->age; ?></td>
                          <td><?php echo $list->verified_amt; ?></td>
                          <td>  <input type="hidden" id="hidVerified_Amt_<?php echo $list->id; ?>" value="<?php echo $list->verified_amt; ?>" />
                            <input type="text" id="txtApprove_Amt_<?php echo $list->id; ?>" value="<?php echo $list->approve_amt; ?>" /></td>
                          <td><span class="btn default btn-xs bg-green"  data-id="<?php echo $list->id; ?>" data-pfc="<?php echo $pfc_no; ?>" id="approve_amt" ><i class="fa fa-check i_link" title="Approve"></i>Approve</span></td>
                        </tr>
                        <?php } ?>
                        <tr>
                          <td></td>
                          <td></td>
                          <td><b>Total Approved Amount : </b></td>
                          <td>
                            <input type="text" id="txtTotal_Approved_Amt" disabled="true" value="0"/></td>
                          <td></td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
              <input type="hidden" id="expense_type" name="expense_type" value="<?php echo $expense_type; ?>" />
              <input type="hidden" id="txt_id" name="txt_id" value="<?php echo $request_id; ?>" />
              <input type="hidden" id="txtPfc" name="txtPfc" value="<?php echo $pfc_no; ?>" />
            </div>
          </div>
        </div>
        <div class="box-footer">
          <button type="submit" class="btn btn-primary">Update</button>
          <button type="button" id="btn_back" class="btn btn-primary" onclick="go_back();">Back</button>
        </div>
      </div>
    </form>
  </div>
</div>
<script>
    function go_back()
    {
      window.history.back();
    }
</script>
