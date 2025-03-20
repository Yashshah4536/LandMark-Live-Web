
<div class="row">
  <div class="col-12">
    <ul class="list-unstyled">
      <!-- notice item -->
      <?php
      foreach ($details['data'] as $detail)
      {
          ?>
          <li class="d-md-table mb-4 w-100 border-bottom hover-shadow">
            <div class="d-md-table-cell text-center p-4 bg-primary text-white mb-4 mb-md-0"><strong>Posted Date</strong> <br /><br /><span class="h5 d-block"><?php echo $detail->cdate; ?></span></div>
            <div class="d-md-table-cell px-4 vertical-align-middle mb-4 mb-md-0">
              <a href="javascript:void();" class="h4 mb-3 d-block"><?php echo $detail->company_name; ?></a>
              <div class="row">
                <div class="col-lg-6">
                  <p class="mb-0">Designation: <?php echo $detail->designation; ?></p>
                  <p class="mb-0">Work profile: <?php echo $detail->work_profile; ?></p>
                  <p class="mb-0">Qualification: <?php echo $detail->qualification; ?></p>
                  <p class="mb-0">Required: <?php echo $detail->required; ?></p>
                </div>
                <div class="col-lg-6">
                  <p class="mb-0">Monthly Salary: <?php echo $detail->salary_offered; ?></p>
                  <p class="mb-0">Contact Person: <?php echo $detail->contact_person; ?></p>
                  <p class="mb-0">Sector: <?php echo $detail->sector_name; ?></p>
                </div>
              </div>
            </div>
            <div class="d-md-table-cell text-right pr-0 pr-md-4"><a href="notice-single.html" class="btn btn-primary">Apply</a></div>
          </li>
      <?php } ?>
    </ul>
  </div>
</div>