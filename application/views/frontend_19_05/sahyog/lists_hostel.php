<div class="text-center">
  <h3 class="text-center">My Hostel Request</h3> <br />
</div>

<table style="border: 1px solid; width: 100%" border="1" >
  <tr>
    <th style="padding: 10px;">Applicant Name</th>
    <th style="padding: 10px;">Office Name</th>
    <th style="padding: 10px;">Application Date</th>
    <th style="padding: 10px;">Status</th>
  </tr>
  <?php
  foreach ($requests as $request)
  {
      ?>
      <tr>
        <!-- course item -->
        <td style="padding: 10px;"><?php echo $request->applicant_name; ?></td>
        <td><?php echo $request->office_name; ?></td>
        <td><?php echo $request->created_date; ?></td>
        <td><?php echo $request->status; ?></td>
      </tr>

      <?php
  }
  ?>
</table>