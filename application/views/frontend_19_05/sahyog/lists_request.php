<div class="text-center">
  <h3 class="text-center">My Sahyog Request</h3> <br />
</div>

<table style="border: 1px solid; width: 100%" border="1" >
  <tr>
    <th style="padding: 10px;">Request Category Name</th>
    <th style="padding: 10px;">Application Date</th>
    <th style="padding: 10px;">Remarks</th>
    <th style="padding: 10px;">Status</th>
  </tr>
  <?php
  foreach ($result['request']->members as $data)
  {
      ?>
      <tr>
        <td colspan="4" style="padding:20px; background-color: #eee;"><strong>Member Name:</strong><?php echo $data->mname; ?></td>
      </tr>
      <?php
      foreach ($data->category as $category)
      {
          ?>
          <tr>
            <!-- course item -->
            <td style="padding: 10px;"><?php echo $category['cname']; ?></td>
            <td><?php echo $category['created_date']; ?></td>
            <td><?php echo $category['remarks']; ?></td>
            <td><?php echo $category['request_status']; ?></td>
          </tr>

          <?php
      }
  }
  ?>
</table>