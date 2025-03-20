<?php
/*
  echo "<pre>";
  print_r($data);
  exit(); */
foreach ($data as $list)
{
    $pfc_no = $list->pfc_no;
    $applicant_name = $list->member_name;
    $family_head_no = $list->family_head_no;
    $applicant_no = $list->mobile_no;
    break;
}
?>

<div class="row" >
  <div class="col-md-12">
    <form method="post" class="form-horizontal" id="frm_admin" name="frm_admin" enctype="multipart/form-data" >
      <div class="box box-primary">
        <div class="box-body">
          <div class="row">
            <!-- Staff Information -->
            <div class="col-md-12">
              <div class="box-body">
                <div class="row">
                  <div class="col-md-3" id="div_txtName">
                    <label for="txtName">PFC No:</label> <?php echo $pfc_no; ?>
                  </div>
                  <div class="col-md-3" id="div_txtName">
                    <label for="txtName">Applicant Name:</label> 
                    <?php echo $applicant_name; ?>
                  </div>
                  <div class="col-md-3" id="div_txtName">
                    <label for="txtName">Famliy Head No:</label> 
                    <?php echo $family_head_no; ?>
                  </div>
                  <div class="col-md-3" id="div_txtName">
                    <label for="txtName">Applicant No:</label> 
                    <?php echo $applicant_no; ?>
                  </div>
                </div>
                <?php 
                if ($year_details != '')
                {
                ?>
                <div class="row">
                  <div class="col-md-12">
                    <label>Yearly Total Approved Amount : </label> <?php echo $year_details; ?>
                  </div>
                </div>
                <?php
                }
                ?>
              </div> 
            </div>
            <!-- Permissions -->
            <div class="col-md-12">
              <div class="box-header with-border">
                <h3 class="box-title">Medical Request Information</h3>
              </div>

              <div class="box-body" style="    position: relative; overflow: auto;width: 100%;">
                <table id="dt_medical_requests" width="100%" class="table table-bordered table-hover">
                  <thead width="100%">
                    <tr width="100%">
                      <th>Expense Type</th>
                      <th>Application Date</th>
                      <th>Hospital Name /<br/>Insurance Company Name</th>
                      <th>Applied Amount</th>
                      <th>Verified Amount</th>
                      <th>Approved Amount</th>
                      <th>Amount Paid</th>
                      <th>Paid Date</th>
                      <th>Documents</th>
                      <th>Bank Details</th>
                      <th>Status</th>
                      <th>Paid Status</th>
                      <th>Change Status</th>
                    </tr>
                  </thead>
                  <tbody >
                    <?php
                    foreach ($data as $list)
                    {
                        ?>
                      <input type="hidden" id="idsValue" class="idsValue" value="<?php echo $id; ?>" name="ids" >
                      <tr>
                        <td><?php echo $list->expense_type; ?></td>
                        <td><?php echo $list->application_date; ?></td>
                        <td><?php echo $list->name; ?></td>
                        <td><?php echo $list->applied_amt; ?></td>
                        <td><?php echo $list->verified_amt; ?></td>
                        <td><?php echo $list->approved_amt; ?></td>
                        <td><?php echo str_replace(',', '<br />', $list->paid_amt); ?></td>
                        <td><?php echo str_replace(',', '<br />', $list->paid_date); ?></td>
                        <td>                              
                          <a href="<?php echo SITE_URL ?>medical_help/view_files/<?php echo $list->pfc_no . "/" . $list->id; ?>">View</a>
                        </td>
                        <td id="bank" data-id="<?php echo $list->id; ?>"><i class="fa fa-credit-card i_link" style="cursor: pointer;" id="bank" title="Family Details"></i></td>
                        <td><?php echo $list->status; ?></td>
                        <td> 
                          <?php
                          if ($list->actual_status == '2' && $list->total_paid_amt < $list->approved_amt)
                          {
                              ?>
                              <span class="btn default btn-xs bg-purple" data-approved-amt="<?php echo $list->approved_amt; ?>" data-name="<?php echo $list->pfc_no; ?>" data-paid-amt="<?php echo $list->total_paid_amt; ?>"  data-id="<?php echo $list->id; ?>" id="paid_status" ><i class="fa fa-edit i_link" title="Pay"></i>Pay</span>
                          <?php } ?>
                        </td>
                        <td>
                          <?php
                          if ($list->actual_status == '0')
                          { ?>
                              <span class = "btn default btn-xs bg-red" data-type = "<?php echo $list->expense_type_id; ?>" data-remarks = "<?php echo "$list->remarks"; ?>" data-id = "<?php echo $list->id; ?>" data-name = "<?php echo $list->actual_status; ?>" data-value = "<?php echo $list->verified_amt; ?>" data-pfc = "<?php echo $list->pfc_no; ?>" id = "disapprove" ><i class = "fa fa-edit i_link" title = "Edit"></i>Disapprove</span>
                          <?php
                          }
                          else if ($list->actual_status == '1')
                          { 
                            if ($list->expense_type_id == 1)
                            { ?>
                                <a class = "btn default btn-xs bg-green" href = "<?php echo SITE_URL ?>medical_help/insurance_change_status/<?php echo $list->pfc_no . "/" . $list->id . "/" . $list->expense_type_id; ?>" ><i class = "fa fa-edit i_link" title = "Edit"></i>Change Status</a>
                            <?php 
                            }
                            else
                            {?>
                              <span class = "btn default btn-xs bg-green" data-type = "<?php echo $list->expense_type_id; ?>" data-remarks = "<?php echo $list->remarks; ?>" data-id = "<?php echo $list->id; ?>" data-name = "<?php echo $list->status; ?>" data-value = "<?php echo $list->verified_amt; ?>" data-pfc = "<?php echo $list->pfc_no; ?>"id = "approve" ><i class = "fa fa-edit i_link" title = "Edit"></i>Change Status</span>
                          <?php
                            }
                          }
                          else
                          {
                              ?>

                          <?php } ?>
                        </td>
                      </tr> 
                  <?php } ?>
                  </tbody>
                </table>
              </div>


            </div>
          </div>

        </div>
        <input type="hidden" id="parent_id" name="parent_id" value="<?php echo $id; ?>" />
        <div class="box-footer">
          <button type="button" id="btn_back" class="btn btn-primary" onclick="go_back();">Back</button>
        </div>

      </div>      
    </form>
  </div>

  <!-- /.box -->
</div>
<!-- /.col -->
</div>
<?php include_once('change_status.php'); ?>
<?php include_once('disapprove_status.php'); ?>
<?php include_once('payment_paid.php'); ?>
<?php include_once('bank_details.php'); ?>
<?php include_once('documents.php'); ?>
<script>
    $(document).ready(function () {
      $('#dt_education1').DataTable({

      });
    });
    function go_back()
    {
      history.go(-1);
    }</script>