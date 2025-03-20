<div class="text-center">
  <h3 class="text-center">My Loan Request</h3> <br />
</div>

<table style="border: 1px solid; width: 100%" border="1" >
  <tr>
    <th style="padding: 10px;">Applicant Name</th>
    <th style="padding: 10px;">Applied Amount</th>
    <th style="padding: 10px;">Approved Amount</th>
    <th style="padding: 10px;">Application Date</th>
    <th style="padding: 10px;">Remarks</th>
    <th style="padding: 10px;">Status</th>
  </tr>
  <?php
  foreach ($result->request as $data)
  {
      ?>
      <tr>
        <!-- course item -->
        <td style="padding: 10px;"><?php echo $data->applicant_name; ?></td>
        <td><?php echo $data->loan_amt; ?></td>
        <td><?php echo $data->approved_amt; ?></td>
        <td><?php echo $data->cdate; ?></td>
        <td><?php echo $data->remarks; ?></td>
        <td><?php echo $data->status; ?></td>

      </tr>

      <?php
  }
  ?>
</table>