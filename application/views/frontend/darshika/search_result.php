<div class="row">
  <div class="col-xs-12">
    <div class="box">
      <div class="box-header">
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
          else
          {
          ?>
            <div class="col-md-6">
              <h3>Total Records : <?php echo count($details); ?></h3>
            </div>
          <?php
          }
          ?>
        </div>
      </div>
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
            <div class="col-md-3" style="height: 350px; text-align: left; margin-bottom: 15px;">
              <div style="height: 350px; padding: 10px; border-style: solid; border-width: 1px; border-color: gray; border-radius: 10px;">
                <a onclick="show_image(<?php echo $detail->id; ?>);">
                  <img id="photo_img_<?php echo $detail->id; ?>" src="<?php echo $detail->file_name; ?>" width="30%">
                </a>
                <p><strong><?php echo $detail->pfc_no. " : " . $detail->name . " " . $vatani; ?></strong></p>
                <p><strong>Address: </strong><?php echo $detail->address;  ?></p>
                <?php
                if ($detail->mobile_no != '')
                {
                ?>
                  <p><strong>Mobile No: </strong><a href="tel:<?php echo $detail->mobile_no;  ?>"><?php echo $detail->mobile_no;  ?></a></p>
                <?php
                }
                if ($detail->email != '')
                {
                ?>
                  <p><strong>Email: </strong><?php echo $detail->email;  ?></p>
                <?php
                }
                ?>
                <p><strong>Last Updated: </strong><?php echo date('d/m/Y', strtotime($detail->last_updated_date));  ?></p>
                <div style="float: left; position: absolute; bottom: 10px; ">
                  <a href="<?php echo SITE_URL . "social/darshika/search/vastipatrak/" . $detail->pfc_no; ?>" class="btn btn-primary  btn-sm">Vastipatrak</a>
                </div>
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
      window.location = SITE_URL + "social/darshika/search";
    }
</script>
<?php include_once('view_image.php'); ?>
