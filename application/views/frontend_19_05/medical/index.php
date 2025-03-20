<?php $requests = $data; ?>

<div class="text-center">
  <h3 class="text-center">My Medical Request</h3> <br />
</div>

<table style="border: 1px solid; width: 100%" border="1" >
  <tr>
    <th style="padding: 10px;">Applicant Name</th>
    <th style="padding: 10px;">Expense Type</th>
    <th style="padding: 10px;">Health Insurance Company</th>
    <th style="padding: 10px;">Mobile No</th>
    <th style="padding: 10px;">Applicant Mobile No</th>
    <th style="padding: 10px;">Application Date</th>
    <th style="padding: 10px;">Status</th>
  </tr>
  <?php
  foreach ($requests as $request)
  {
      ?>
      <tr>
        <!-- course item -->
        <td style="padding: 10px;"><?php echo $request->member_name; ?></td>
        <td><?php echo $request->expense_type; ?></td>
        <td><?php echo $request->insurance_company; ?></td>
        <td><?php echo $request->mobile_no; ?></td>
        <td><?php echo $request->applicant_no; ?></td>
        <td><?php echo $request->created_date; ?></td>
        <td><?php echo $request->status; ?></td>
      </tr>

      <?php
  }
  ?>
</table>