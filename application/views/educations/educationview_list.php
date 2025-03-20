<?php
foreach ($e_details as $list)
{
    $pdfNo = $list->pfc_no;
    $applicant_name = $list->applicant_name;
    $family_head_no = $list->family_head_no;
    $applicant_no = $list->applicant_no;
    
    $id = $list->id;
    $idss = $list->id;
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
                    <label for="txtName">PFC No:</label> <?php echo $pdfNo; ?>
                  </div>
                  <div class="col-md-3" id="div_txtName">
                    <label for="txtName">Application Name:</label> 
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

              </div> 
            </div>
            <!-- Permissions -->
            <div class="col-md-12">
              <div class="box-header with-border">
                <h3 class="box-title">Education Information</h3>
              </div>

              <div class="box-body" style="    position: relative; overflow: auto;width: 100%;">
                <table id="dt_education1" width="100%" class="table table-bordered table-hover">
                  <thead width="100%">
                    <tr width="100%">
                      <th>Category</th>
                      <th>Sub Category</th>
                      <th>School/Collage</th>
                      <th>Application Date</th>
                      <th>Applied Amount</th>
                      <th>Approved Amount</th>
                      <th>Amount Paid</th>
                      <th>Paid Date</th>
                      <th>Year 1 Amount</th>
                      <th>Year 2 Amount</th>
                      <th>Document</th>
                      <th>Bank Details</th>
                      <th>Status</th>
                      <th>Paid Status</th>
                      <th>Change Status</th>
                    </tr>
                  </thead>
                  <tbody >

                    <?php
                    $CI = & get_instance();
                    ?>
                    <?php
                    foreach ($e_details as $list)
                    {

                        $f_details = $CI->landmark_model->education_requests_new_details_files($list->id);
                        $p_details = $CI->landmark_model->education_requests_new_details_payment($list->id);

                        $paidAmount = 0;
                        $paidAmountStrf = '';
                        $paidAmountDatef = '';

                        foreach ($p_details as $rowPayment)
                        {
                            $paidAmount += $rowPayment->paid_amount;
                            $paidAmountStrf .= $rowPayment->paid_amount . ', ';
                            $paidAmountDatef .= $rowPayment->paid_date . ', ';
                        }

                        $paidAmountStr = trim($paidAmountStrf, ', ');
                        $paidAmountDate = trim($paidAmountDatef, ', ');
                        $FinAmountPaid = $list->approved_amt - $paidAmount;
                        ?>
                      <input type="hidden" id="idsValue" class="idsValue" value="<?php echo $idss; ?>" name="ids" >
                      <tr>
                        <td><?php echo $list->category_name; ?></td>
                        <td><?php echo $list->sub_category_name; ?></td>
                        <td><?php echo $list->college_name; ?></td>
                        <td><?php echo $list->cdate; ?></td>
                        <td><?php echo $list->applicant_amt; ?></td>
                        <td><?php echo $list->approved_amt; ?></td>
                        <td><?php echo $paidAmountStr; ?></td>
                        <td><?php echo $paidAmountDate; ?></td>
                        <td><?php echo $list->year_1; ?></td>
                        <td><?php echo $list->year_2; ?></td>
                        <!--
                        <td>
                        <?php
                        foreach ($f_details as $rowFiles)
                        {
                            if ($rowFiles->file_name != '')
                            {
                                ?>
                                               <a target="_blank" href="<?php echo SITE_URL; ?>apis/<?php echo $rowFiles->file_name; ?>"><i class="fa fa-credit-card i_link" style="cursor: pointer;" title="Document"></i></a>
                                <?php
                            }
                        }
                        ?>
                        </td> -->
                        <td id="documents" data-id="<?php echo $list->id; ?>"><i class="fa fa-file i_link" style="cursor: pointer;" title="Documents"></i></td>
                        <td id="bank" data-id="<?php echo $list->id; ?>"><i class="fa fa-credit-card i_link" style="cursor: pointer;" title="Family Details"></i></td>
                        <td><?php echo $list->status; ?></td>
                        <td> 
                          <?php
                          if ($list->new_status == '1' && $FinAmountPaid > 0)
                          {
                              ?>
                              <span class="btn default btn-xs bg-purple" data-mainamt="<?php echo $FinAmountPaid; ?>" data-name="<?php echo $list->pfc_no; ?>" data-value="<?php echo $FinAmountPaid; ?>"  data-id="<?php echo $list->id; ?>" id="paid_status" ><i class="fa fa-edit i_link" title="Edit"></i>Pay</span>
                          <?php } ?>
                        </td>
                        <td>
                          <?php
                          if ($list->new_status == '2' || $list->new_status == '3' || $list->new_status == '4')
                          {
                              
                          }
                          else
                          {
                              ?>
                              <span class="btn default btn-xs bg-green"  data-remarks="<?php echo $list->remarks; ?>" data-id="<?php echo $list->id; ?>" data-name="<?php echo $list->status; ?>" data-value="<?php echo $list->applicant_amt; ?>" data-pfc="<?php echo $list->pfc_no; ?>"id="approve" ><i class="fa fa-edit i_link" title="Edit"></i>Change Status</span>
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