<div class="row" >
  <div class="col-md-12">
    <form method="post" class="form-horizontal" id="frm_admin" name="frm_admin" enctype="multipart/form-data" >
      <div class="box box-primary">
        <div class="box-body">
          <div class="row">
            <!-- Staff Information -->
            <div class="col-md-12">
            <?php
            if (count($data_prescription) > 0)
            {
            ?>
              <div class="box-header">
                <h3><?php echo "Prescription Files"; ?></h3>
                <div>
                  <?php
                  if ($request_status == 0)
                  {
                  ?>
                    <a class="btn default btn-xs bg-blue" data-id="<?php echo $request_id; ?>" data-pfc="<?php echo $pfc_no; ?>" data-type="0" id="add_img" data-toggle="modal"><i class="fa fa-plus i_link" title="Add Image"></i> Add Image</a>
                  <?php
                  }
                  ?>
                </div>
              </div>
              <div class="box-body">
                <div class="row">
                  <?php
                  foreach ($data_prescription as $file)
                  {
                  ?>
                    <div class="col-md-2" id="div_txtName">
                      <input type="hidden" id="idsValue_prescription" class="idsValue_prescription" value="<?php echo $file->file_id; ?>" >
                      <a  href="<?php echo $file->file_name ?>" target="_blank" >
                        <img src ="<?php echo $file->file_name ?>" height="100px" width="100px"/> 
                      </a>
                      <div>
                        <br/>
                        <span class="btn default btn-xs bg-green"  data-id="<?php echo $file->row_file_name; ?>" data-pfc="<?php echo $pfc_no; ?>"id="rotate_img" ><i class="fa fa-undo i_link" title="Rotate"></i>Rotate</span>
                        <?php
                        if ($request_status == 0)
                        {
                        ?>
                        <span class="btn default btn-xs bg-red"  data-id="<?php echo $file->file_id; ?>" data-pfc="<?php echo $pfc_no; ?>"id="delete_file" ><i class="fa fa-trash i_link" title="Delete"></i>Delete</span>
                        <?php
                        }
                        ?>
                        <br/><br/>
                      </div>
                    </div>
                  <?php
                  }
                  ?>
                </div>
              </div>
            <?php
            }
            ?>
            </div>
            <div class="col-md-12">
            <?php
            if (count($data_discharge) > 0)
            {
            ?>
              <div class="box-header">
                <h3><?php echo "Discharge Files"; ?></h3>
                <div>
                  <?php
                  if ($request_status == 0)
                  {
                  ?>
                    <a class="btn default btn-xs bg-blue"  data-id="<?php echo $request_id; ?>" data-pfc="<?php echo $pfc_no; ?>" data-type="1" id="add_img" data-toggle="modal"><i class="fa fa-plus i_link" title="Add Image"></i> Add Image</a>
                  <?php
                  }
                  ?>
                </div>
              </div>
              <div class="box-body">
                <div class="row">
                  <?php
                  foreach ($data_discharge as $file)
                  {
                  ?>
                    <div class="col-md-2" id="div_txtName">
                      <input type="hidden" id="idsValue_discharge" class="idsValue_discharge" value="<?php echo $file->file_id; ?>" >
                      <a  href="<?php echo $file->file_name ?>" target="_blank" >
                        <img src ="<?php echo $file->file_name ?>" height="100px" width="100px"/> 
                      </a>
                      <div>
                        <br/>
                        <span class="btn default btn-xs bg-green"  data-id="<?php echo $file->row_file_name; ?>" data-pfc="<?php echo $pfc_no; ?>"id="rotate_img" ><i class="fa fa-undo i_link" title="Rotate"></i>Rotate</span>
                        <?php
                        if ($request_status == 0)
                        {
                        ?>
                        <span class="btn default btn-xs bg-red"  data-id="<?php echo $file->file_id; ?>" data-pfc="<?php echo $pfc_no; ?>"id="delete_file" ><i class="fa fa-trash i_link" title="Delete"></i>Delete</span>
                        <?php
                        }
                        ?>
                        <br/><br/>
                      </div>
                    </div>
                  <?php
                  }
                  ?>
                </div>
              </div>
            <?php
            }
            ?>
            </div>
            <div class="col-md-12">
            <?php
            if (count($data_bill) > 0)
            {
            ?>
              <div class="box-header">
                <h3><?php echo "Bill Files"; ?></h3>
                <div>
                  <?php
                  if ($request_status == 0)
                  {
                  ?>
                    <a class="btn default btn-xs bg-blue"  data-id="<?php echo $request_id; ?>" data-pfc="<?php echo $pfc_no; ?>" data-type="2" id="add_img" data-toggle="modal"><i class="fa fa-plus i_link" title="Add Image"></i> Add Image</a>
                  <?php
                  }
                  ?>
                  <span class="btn default btn-xs bg-green" data-id="<?php echo $request_id; ?>" data-pfc="<?php echo $pfc_no; ?>" id="verify_bill_all" ><i class="fa fa-check i_link" title="Verify All"></i><?php if ($all_bill_verified == 1)  { echo "Verified"; } else { echo "Verify All"; } ?></span>
                  <br/><br/>
                </div>
              </div>
              <div class="box-body">
                <div class="row">
                  <?php
                  foreach ($data_bill as $file)
                  {
                  ?>
                    <div class="col-md-2" id="div_txtName">
                      <input type="hidden" id="idsValue_bill" class="idsValue_bill" value="<?php echo $file->file_id; ?>" >
                      <a  href="<?php echo $file->file_name ?>" target="_blank" >
                        <img src ="<?php echo $file->file_name ?>" height="100px" width="100px"/> 
                      </a>
                      <label>Applied Amount</label>
                      <input type="text" id="txtApplied_Amt_Bill<?php echo $file->file_id; ?>" value="<?php echo $file->medical_amt; ?>" disabled='true'/>

                      <label>Verify Amount</label>
                      <input type="hidden" id="hidVerified_Amt_Bill<?php echo $file->file_id; ?>" value="<?php echo $file->verified_amt; ?>" />
                      <input type="text" id="txtVerified_Amt_Bill<?php echo $file->file_id; ?>" value="<?php echo $file->verified_amt; ?>" <?php if ($file->is_verified == 1) { ?>disabled='true' <?php } ?>/>

                      <div>
                        <br/>
                        <span class="btn default btn-xs bg-green"  data-id="<?php echo $file->file_id; ?>" data-pfc="<?php echo $pfc_no; ?>"id="verify_bill" ><i class="fa fa-check i_link" title="Verify"></i><?php if ($file->is_verified == 1)  { echo "Verified"; } else { echo "Verify"; } ?></span>
                        <span class="btn default btn-xs bg-green"  data-id="<?php echo $file->row_file_name; ?>" data-pfc="<?php echo $pfc_no; ?>"id="rotate_img" ><i class="fa fa-undo i_link" title="Rotate"></i>Rotate</span>
                        <?php
                        if ($request_status == 0)
                        {
                        ?>
                        <span class="btn default btn-xs bg-red"  data-id="<?php echo $file->file_id; ?>" data-pfc="<?php echo $pfc_no; ?>"id="delete_file" ><i class="fa fa-trash i_link" title="Delete"></i>Delete</span>
                        <?php
                        }
                        ?>
                        <br/><br/>
                      </div>
                    </div>
                  <?php
                  }
                  ?>
                </div>
              </div>
            <?php
            }
            ?>
            </div>
            <div class="col-md-12">
            <?php
            if (count($data_policy) > 0)
            {
            ?>
              <div class="box-header">
                <h3><?php echo "Policy Files"; ?></h3>
                <div>
                  <?php
                  if ($request_status == 0)
                  {
                  ?>
                    <a class="btn default btn-xs bg-blue"  data-id="<?php echo $request_id; ?>" data-pfc="<?php echo $pfc_no; ?>" data-type="3" id="add_img" data-toggle="modal"><i class="fa fa-plus i_link" title="Add Image"></i> Add Image</a>
                  <?php
                  }
                  ?>
                </div>
              </div>
              <div class="box-body">
                <div class="row">
                  <?php
                  foreach ($data_policy as $file)
                  {
                  ?>
                    <div class="col-md-2" id="div_txtName">
                      <input type="hidden" id="idsValue_policy" class="idsValue_policy" value="<?php echo $file->file_id; ?>" >
                      <a  href="<?php echo $file->file_name ?>" target="_blank" >
                        <img src ="<?php echo $file->file_name ?>" height="100px" width="100px"/> 
                      </a>
                      <div>
                        <br/>
                        <span class="btn default btn-xs bg-green"  data-id="<?php echo $file->row_file_name; ?>" data-pfc="<?php echo $pfc_no; ?>"id="rotate_img" ><i class="fa fa-undo i_link" title="Rotate"></i>Rotate</span>
                        <?php
                        if ($request_status == 0)
                        {
                        ?>
                        <span class="btn default btn-xs bg-red"  data-id="<?php echo $file->file_id; ?>" data-pfc="<?php echo $pfc_no; ?>"id="delete_file" ><i class="fa fa-trash i_link" title="Delete"></i>Delete</span>
                        <?php
                        }
                        ?>
                        <br/><br/>
                      </div>
                    </div>
                  <?php
                  }
                  ?>
                </div>
              </div>
            <?php
            }
            ?>
            </div>
            <div class="col-md-12">
            <?php
            if (count($data_insurance) > 0)
            {
            ?>
              <div class="box-header"><h3><?php echo "Policy Member Details"; ?></h3></div>
              <div class="box-body" style="position: relative; overflow: auto;width: 100%;">
                <table id="dt_medical_requests" width="100%" class="table table-bordered table-hover">
                  <thead width="100%">
                    <tr width="100%">
                      <th>Member Name</th>
                      <th>Insurance Amount</th>
                      <th>Verify Amount</th>
                      <th>
                        <span class="btn default btn-xs bg-green" data-id="<?php echo $request_id; ?>" data-pfc="<?php echo $pfc_no; ?>" id="verify_amt_all" ><i class="fa fa-check i_link" title="Verify"></i><?php if ($all_insurance_verified == 1)  { echo "Verified"; } else { echo "Verify All"; } ?></span>
                      </th>
                    </tr>
                  </thead>
                  <tbody >
                  <?php
                  foreach ($data_insurance as $list)
                  {
                  ?>
                    <tr>
                      <input type="hidden" id="idsValue_insurance" class="idsValue_insurance" value="<?php echo $list->id; ?>" >
                      <td><?php echo $list->member_name; ?></td>
                      <td><?php echo $list->insurance_amount; ?></td>
                      <td>  
                        <input type="hidden" id="hidVerified_Amt_<?php echo $list->id; ?>" value="<?php echo $list->verified_amt; ?>" />
                        <input type="text" id="txtVerified_Amt_<?php echo $list->id; ?>" value="<?php echo $list->verified_amt; ?>" <?php if ($list->is_verified == 1) { ?>disabled='true' <?php } ?>/>
                      </td>
                      <td> 
                        <span class="btn default btn-xs bg-green"  data-id="<?php echo $list->id; ?>" data-pfc="<?php echo $pfc_no; ?>"id="verify_amt" ><i class="fa fa-check i_link" title="Verify"></i><?php if ($list->is_verified == 1)  { echo "Verified"; } else { echo "Verify"; } ?></span>
                      </td>
                    </tr>
                  <?php 
                  } 
                  ?>
                  </tbody>
                </table>
              </div>
            <?php
            }
            ?>
            </div>
          </div>
        </div>
        <div class="box-footer">
          <button type="button" id="btn_back" class="btn btn-primary" onclick="go_back();">Back</button>
          <?php
          if (count($data_insurance) > 0 && $all_insurance_verified == 1 && $request_status == 1)
          {
          ?>
            <button type="button" id="btn_approve_now" class="btn btn-primary" onclick="window.location = '<?php echo SITE_URL ?>medical_help/insurance_change_status/<?php echo $pfc_no ?>/<?php echo $request_id ?>/1'">Approve Now</button>
          <?php
          }
          else if (count($data_bill) > 0 && $all_bill_verified == 1 && $request_status == 1)
          {
          ?>
            <button type="button" id="approve_status" class="btn btn-primary" data-type="<?php echo $request_details->expense_type; ?>" data-remarks="" data-id="<?php echo $request_id; ?>" data-value="<?php echo $request_details->verified_amt; ?>" data-pfc="<?php echo $pfc_no; ?>">Approve Now</button>
          <?php
          }
          ?>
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
<?php include_once('add_image.php'); ?>
<?php include_once('change_status.php'); ?>
