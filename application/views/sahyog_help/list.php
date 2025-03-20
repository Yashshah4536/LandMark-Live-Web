
<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <div class="box-header">
        <div class="col-md-10">
          <h3 class="box-title"></h3>
        </div> 
      </div>
      <!-- /.box-header -->
      <div class="box-body">
        <table  class="table table-bordered table-hover" border="1">
          <tr>
            <th>Year</th>
            <th>Months</th>
            <?php
            foreach ($vendors as $vendor)
            {
                echo '<th>' . $vendor->name . '</th>';
            }
            ?>
            <th>Action</th>
          </tr>
          <?php
          foreach ($helps as $help)
          {
            $paid = 0;

              echo '<tr>';
              echo '<td>' . $help->year . '</td>';
              echo '<td>' . $help->month_names . '</td>';
              foreach ($vendors as $vendor)
              {
                  if (in_array($vendor->id, $help->vendor_ids))
                  {
                    $details = get_help_vendor_details($help->id, $vendor->id);

                    echo '<td>';
                    echo '<a href="' . SITE_URL . '/sahyog_help/download_tmb_report?help_id=' . $help->id . '&vendor_id=' . $vendor->id . '"><span class="btn default btn-xs bg-purple" id="download" ><i class="fa fa-download i_link" title="Download"></i> Download TMB Report</span></a> &nbsp;&nbsp;';
                    echo '<a href="' . SITE_URL . '/sahyog_help/download_billing?help_id=' . $help->id . '&vendor_id=' . $vendor->id . '"><span class="btn default btn-xs bg-purple" id="download" ><i class="fa fa-arrow-circle-down i_link" title="Billing"></i> Download Billing</span></a>';
                    echo '<br/>';

                    if ($details->payable_amount == '' && $details->payable_date == '')
                    {
                      echo '<a onclick="payment_initiate(' . $help->id . ', ' . $vendor->id . ');"><span class="btn default btn-xs bg-blue"><i class="fa fa-credit-card i_link" title="Payment Initiate"></i> Payment Initiate</span></a> &nbsp;&nbsp;';
                    }
                    else
                    {
                      echo '<a onclick="payment_paid(' . $help->id . ', ' . $vendor->id . ');"><span class="btn default btn-xs bg-blue"><i class="fa fa-credit-card i_link" title="Payment Paid"></i> Payment Paid</span></a>';
                    }
                    echo '</td>';

                    if ($details->paid_amount != '' && $details->paid_date != '')
                    {
                      $paid = 1;
                    }
                  }
                  else
                  {
                      echo "<td> Report N/A </td>";
                  }
              }
              echo '<td>';

              if ($paid == 1)
              {
                echo '<a onclick="bank_file(' . $help->id . ', \'' . implode(",", $help->paid_vendor_ids) . '\');"><span class="btn default btn-xs bg-purple" id="delete" ><i class="fa fa-download i_link" title="Delete"></i> Bank File</span></a><br/>';
              }
              echo '<a onclick="delete_help(' . $help->id . ');"><span class="btn default btn-xs bg-red" id="delete" ><i class="fa fa-trash i_link" title="Delete"></i> Delete</span></a>';
              echo '</td>';
              echo '</tr>';
          }
          ?>
        </table>
      </div>
      <!-- /.box-body -->
    </div>
    <!-- /.box -->
  </div>
  <!-- /.col -->
</div>
<?php include_once('payment_initiate.php'); ?>
<?php include_once('payment_paid.php'); ?>
<?php include_once('generate_bank_file.php'); ?>
