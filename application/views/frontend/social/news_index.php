<div class="row">
  <!-- course item -->
  <div class="col-md-2 text-center" style="margin-bottom: 10px;">
    <a href="<?php echo SITE_URL ?>social/news_details/0">
      <img src="<?php echo FRONT_ASSETS_URL ?>images/newss.png" alt="News" width="100px" height="100px" >
      <span class="info-box-number">All</span>
    </a>
  </div>
  <?php
  foreach ($groups as $group)
  {
  ?>
    <div class="col-md-2 text-center" style="margin-bottom: 10px;">
      <a href="<?php echo SITE_URL ?>social/news_details/<?php echo $group->newsGroupId; ?>">
        <img src="<?php echo FRONT_ASSETS_URL ?>images/<?php echo $group->icon_name; ?>" alt="<?php echo $group->newsGroupName ?>" width="100px" height="100px" >
        <span class="info-box-number" style="color:<?php echo $group->textcolor; ?>"><?php echo $group->newsGroupName ?></span>
      </a>
    </div>
  <?php 
  } 
  ?>
</div>
