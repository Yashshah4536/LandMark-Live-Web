
<link href="https://www.jquery-az.com/jquery/css/jquery.multiselect.css" rel="stylesheet" type="text/css">
<style>
  .ms-options-wrap > .ms-options > ul li.selected label,
  .ms-options-wrap > .ms-options > ul label:hover {
    background-color: #63B1B1;
  }
  .ms-options ul{
    list-style: none;
    padding-left: 7px;
  }
  #footer {
    width: 100%;
    bottom: 0;
    position: relative;
  }
</style>

<link rel="stylesheet" href="<?php echo SITE_URL; ?>assets/plugins/select2/select2.min.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.10.2/jquery.min.js"></script>

<section id="sahyog_trust" class="section-bg wow fadeInUp">
  <section id="about">
    <div class="container">
      <div class="section-header">
        <h3>Sahyog</h3>
        <p>My Sahyog Loan Request</p>
      </div>
      <table style="width: 100%;   border: 1px solid; border-color: #000; text-align:  center; text-transform: uppercase;" cellspacing="2" cellpadding="3" border = 1>
        <tr>
          <th>Family Head Name</th>
          <th>Applicant Name</th>
          <th>Loan Applied Amt</th>
          <th>Approved Amt</th>
          <th>Status</th>
          <th>Remarks</th>
          <th>Applied Date</th>
        </tr>
        <?php
        foreach ($result as $data)
        {
            echo '<tr>';
            echo '<td>' . $data->family_head . '</td>';
            echo '<td>' . $data->applicant_name . '</td>';
            echo '<td>' . $data->loan_amt . '</td>';
            echo '<td>' . $data->approved_amt . '</td>';
            echo '<td>' . $data->status . '</td>';
            echo '<td>' . $data->remarks . '</td>';
            echo '<td>' . $data->cdate . '</td>';
            echo '</tr>';
        }
        ?>
      </table>
      <br /><br /><br /><br /><br /><br /><br /><br />
    </div>
  </section>

</section>