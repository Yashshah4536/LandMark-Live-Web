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
          ?>
            <div class="col-md-4" style="text-align: left; margin-bottom: 15px;">
              <div style="padding: 5px; border-style: solid; border-width: 1px; border-color: gray; border-radius: 10px;">
                <div class="row">
                  <div class="col-md-4">
                    <a class="img-responsive" href="melap_view_detail.php?sn=c4ca4238a0b923820dcc509a6f75849b" data-fancybox-group="gallery19276" title="">
                      <img src="<?php echo $detail->Candidate_Photo_Url; ?>" alt="" class="img-rounded img-responsive">
                    </a>
<!--                     <a onclick="show_image(<?php echo $detail->id; ?>);">
                      <img id="photo_img_<?php echo $detail->id; ?>" src="<?php echo $detail->Candidate_Photo_Url; ?>" width="50%">
                    </a>
 -->                  </div>
                  <div class="col-md-8">
                    <p>
                      <strong><?php echo $detail->SN . ", " . $detail->Candidate_Name; ?></strong>
                      <?php echo " " . $detail->Father_Name . " " . $detail->Family_Surname; ?><br/>
                      <?php echo $detail->Mother_Name; ?><br/>
                      <?php echo $detail->age . " Yrs" . ", " . $detail->Height . " ft"; ?><br/>
                      <?php echo $detail->Stay_City . ", " . $detail->Degree; ?><br/><br/>
                      <a href="<?php echo SITE_URL . "social/melap/search/result/details/" . $detail->SN; ?>" class="btn btn-primary btn-sm">View Detail</a>
                    </p>
                  </div>
                </div>
              </div>
            </div>
          <?php
            $cnt++;

            if (($cnt % 3) == 0)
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
      window.location = SITE_URL + "social/melap/search";
    }
</script>
<?php include_once('view_image.php'); ?>
