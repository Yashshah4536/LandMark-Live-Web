<div class="row filtr-container" style="padding: 0px; position: relative; width: 100%; display: flex; flex-wrap: wrap; height: 1560.43px;">
  <div class="row filtr-container">
    <!-- hp foreach ($jobs as $job)
    {
        ?>course item -->
    
    <?php  foreach ($details as $detail)
    {
        ?>
        <div class="col-lg-3 col-sm-6 mb-5 filtr-item" data-category="<?php echo $job->sector_id; ?>" style="opacity: 1; transform: scale(1) translate3d(740px, 1040.28px, 0px); backface-visibility: hidden; perspective: 1000px; transform-style: preserve-3d; position: absolute; transition: all 0.5s ease-out 0ms; max-height: 550px; height: 550px;">
          <div class="card p-0 border-primary rounded-0 hover-shadow">
            <img class="card-img-top rounded-0" src="<?php echo $detail->file_name; ?>" alt="<?php echo $detail->name; ?>" style="height: 260px; width: 240px;">
            <div class="card-body">
              <ul class="list-inline mb-2">
                <li class="list-inline-item"><?php echo $detail->pfc_no. " : " . $detail->name; ?></li>
              </ul>
              <a href="<?php echo SITE_URL . "social/darshika/search/vastipatrak/" . $detail->pfc_no; ?>">
                <h4 class="card-title"><?php echo $job->name; ?></h4>
              </a>
              <p class="card-title mb-4"><strong>Address:</strong><?php echo $detail->address;  ?></p>
              <p class="card-title mb-4"><strong>Mobile No:</strong><?php echo $detail->mobile_no;  ?></p>
              <p class="card-title mb-4"><strong>Email:</strong><?php echo $detail->email;  ?></p>
              <a href="<?php echo SITE_URL . "social/darshika/search/vastipatrak/" . $detail->pfc_no; ?>" class="btn btn-primary btn-sm">Vastipatrak</a>
            </div>
          </div>
        </div>
<?php }  ?>
    <!-- course item -->
    
  </div>
</div>