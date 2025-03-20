<div class="row justify-content-center">
  <!-- course item -->
  <div class="col-lg-2 col-sm-6 mb-5" style="text-align: center;">
    <a href="<?php echo SITE_URL ?>social/news_details/0">
      <div class="card p-0 border-primary rounded-0 hover-shadow">
        <img class="card-img-top rounded-0" src="<?php echo FRONT_ASSETS_URL ?>images/newss.png" alt="all" style="width: 70%; margin-left: 20%;" >
        <h4 class="card-title" style="font-size: 13px;">All</h4>
      </div>
    </a>
  </div>
  <?php
  foreach ($groups as $group)
  {
      ?>
      <div class="col-lg-2 col-sm-6 mb-5" style="text-align: center;">
        <a href="<?php echo SITE_URL ?>social/news_details/<?php echo $group->newsGroupId; ?>">
          <div class="card p-0 border-primary rounded-0 hover-shadow">
            <img class="card-img-top rounded-0" src="<?php echo FRONT_ASSETS_URL ?>images/<?php echo $group->icon_name; ?>" alt="<?php echo $group->newsGroupName ?>" style="width: 70%; margin-left: 20%;" >
            <h4 class="card-title" style="font-size: 13px; color:<?php echo $group->textcolor; ?>"><?php echo $group->newsGroupName ?></h4>
          </div>
        </a>
      </div>
  <?php } ?>
</div>