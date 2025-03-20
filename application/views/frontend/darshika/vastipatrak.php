<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <div class="box-body">
        <div class="row">
          <?php  

          $cnt = 0;

          foreach ($details as $detail)
          {
            $vatani = $detail->vatani;
            if ($vatani == "Dhanera")
              $vatani = "(DNR)";
            else if ($vatani == "Khimat")
              $vatani = "(KMT)";
          ?>
            <div class="col-md-3" style="text-align: left; margin-bottom: 15px;">
              <div style="padding: 10px; border-style: solid; border-width: 1px; border-color: gray; border-radius: 10px;">
                <a onclick="show_image(<?php echo $detail->id; ?>);">
                  <img id="photo_img_<?php echo $detail->id; ?>" src="<?php echo $detail->file_name; ?>" width="30%">
                </a>
                <p><strong><?php echo $detail->first_name . " " . $detail->middle_name . " " . $detail->family_surname . " (" . $detail->gender . ")"; ?></strong></p>
                <?php 
                if (!empty($detail->address))
                {
                ?>
                  <p><strong>Address: </strong><?php echo $detail->address;  ?></p>
                <?php
                } 
                ?>
                <p><?php echo $detail->relation; ?> / <?php echo $detail->marital_status; ?> / <?php echo $detail->age; ?> Years</p>
                <p>DOB: <?php echo $detail->birthdate; ?></p>
                <p>Present Activity: <?php echo $detail->present_activity; ?></p>
                <p>Education: <?php echo $detail->degree; if ($detail->study_detail != '') echo ', ' . $detail->study_detail; ?></p>
                <?php
                if ($detail->mobile_no != '')
                {
                ?>
                  <p>Mobile No: <a href="tel:<?php echo $detail->mobile_no;  ?>"><?php echo $detail->mobile_no; ?></a></p>
                <?php
                }
                ?>
              </div>
            </div>
          <?php
            $cnt++;

            if (($cnt % 4) == 0)
            {
              echo '</div><div class="row">';
            }      
          }  
          ?>
        </div>
      </div>
      <div class="box-footer">
        <button type="button" id="btn_back" class="btn btn-primary" onclick="go_back();">Back</button>
      </div>
    </div>
  </div>
</div>
<script>
    function go_back()
    {
      history.go(-1);
    }
</script>
<?php include_once('view_image.php'); ?>
