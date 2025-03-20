
<div class="row">
  <div class="col-12">
    <!-- teacher category list -->
    <ul class="list-inline text-center filter-controls mb-5">
      <li class="list-inline-item m-3 text-uppercase active" data-filter="all">All</li>
      <?php
      foreach ($sectors['data'] as $sector)
      {
          ?>
          <li class="list-inline-item m-3 text-uppercase" data-filter="<?php echo $sector->id; ?>"><?php echo $sector->name; ?></li>
      <?php } ?>
    </ul>
  </div>
</div>
<div class="row filtr-container" style="padding: 0px; position: relative; width: 100%; display: flex; flex-wrap: wrap; height: 1560.43px;">
  <div class="row filtr-container">
    <!-- hp foreach ($jobs as $job)
    {
        ?>course item -->
    
    <?php  foreach ($jobs as $job)
    {
        ?>
        <div class="col-lg-3 col-sm-6 mb-5 filtr-item" data-category="<?php echo $job->sector_id; ?>" style="opacity: 1; transform: scale(1) translate3d(740px, 1040.28px, 0px); backface-visibility: hidden; perspective: 1000px; transform-style: preserve-3d; position: absolute; transition: all 0.5s ease-out 0ms; max-height: 550px; height: 550px;">
          <div class="card p-0 border-primary rounded-0 hover-shadow">
            <img class="card-img-top rounded-0" src="<?php echo $job->profile_pic_url; ?>" alt="course thumb" style="height: 260px; width: 240px;">
            <div class="card-body">
              <ul class="list-inline mb-2">
                <li class="list-inline-item"><?php echo $job->experience . " " . $job->profile; ?></li>
              </ul>
              <a href="<?php echo SITE_URL . "employment/view_details/" . $job->job_profile_id; ?>">
                <h4 class="card-title"><?php echo $job->name; ?></h4>
              </a>
              <p class="card-text mb-4"><?php echo $job->address;  ?></p>
              <p class="card-text mb-4"><?php echo $job->mobile_no;  ?></p>
              <a href="<?php echo SITE_URL . "employment/view_details/" . $job->job_profile_id; ?>" class="btn btn-primary btn-sm">More Details</a>
            </div>
          </div>
        </div>
<?php }  ?>
    <!-- course item -->
    
  </div>
</div>