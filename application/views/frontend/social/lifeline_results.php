<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <div class="box-body">
        <div class="row">
          <?php  
          if (count($details) == 0)
          {
          ?>
            <div class="col-md-6">
              <h3>No Results Found!</h3>
            </div>
          <?php
          }
          $cnt = 0;
          foreach ($details as $detail)
          {
          ?>
            <div class="col-md-3" style="height: 300px; text-align: left; margin-bottom: 15px;">
              <div style="height: 300px; padding: 10px; border-style: solid; border-width: 1px; border-color: gray; border-radius: 10px;">
                <a onclick="show_image(<?php echo $detail->id; ?>);">
                  <img id="photo_img_<?php echo $detail->id; ?>" src="<?php echo $detail->file_name; ?>" width="30%">
                </a>
                <p>
                  <strong><?php echo $detail->pfc_no. " : " . $detail->name; ?></strong><br/>
                  <?php echo $detail->address; ?><br/>
                  <?php echo "(" . $detail->gender . "/" . $detail->age . ")"; ?>
                </p>
                <?php
                if ($detail->mobile_no != '')
                {
                ?>
                  <p><strong>Mobile No: </strong><a href="tel:<?php echo $detail->mobile_no; ?>"><?php echo $detail->mobile_no; ?></a><?php if ($detail->whatsapp == 1) echo " (W)"; ?></p>
                <?php
                }
                ?>
                <p><strong>Blood Group: </strong><?php echo $detail->blood_group; ?></p>
                <p><strong>Birth Date: </strong><?php echo $detail->birthdate; ?></p>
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
      window.location = SITE_URL + "social/lifeline";
    }
</script>
<?php include_once('view_image.php'); ?>
