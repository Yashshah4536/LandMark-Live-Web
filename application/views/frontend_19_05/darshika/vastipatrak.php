
<div class="row">
  <div class="col-12">
    <ul class="list-unstyled">
      <!-- notice item -->
      <?php
      foreach ($details as $detail)
      {
          ?>
          <li class="d-md-table mb-4 w-100 border-bottom hover-shadow">
            <div class="d-md-table-cell text-white" style="width:15%">
              <img class="card-img-top rounded-0" src="<?php echo $detail->file_name; ?>" style="" alt="<?php echo $detail->name; ?>">
            </div>
            <div class="d-md-table-cell px-4 vertical-align-middle">
              <a href="javascript:void();" class="h4 mb-3 d-block"><?php echo $detail->first_name; ?></a>
              <div class="row">
                <div class="col-lg-6">
                  <p class="mb-0"><?php echo $detail->gender; ?>/<?php echo $detail->relation; ?></p>
                  <p class="mb-0"><?php echo $detail->marital_status; ?>, <?php echo $detail->present_activity; ?></p>
                  <p class="mb-0"><?php echo $detail->age; ?> Years</p>
                </div>
                <div class="col-lg-6">
                  <p class="mb-0">Education: <?php echo $detail->degree; ?></p>
                  <p class="mb-0">Mobile No: <?php echo $detail->mobile_no; ?></p>
                </div>
              </div>
            </div>
          </li>
      <?php } ?>
    </ul>
  </div>
</div>
