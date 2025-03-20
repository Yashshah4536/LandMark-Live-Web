<section class="content">
  <div class="row">
    <div class="col-md-3 col-sm-6 col-xs-12">
      <a href="<?php echo SITE_URL ?>unity_tasks/public_tasks" class="small-box-footer">
        <div class="info-box">
          <span class="info-box-icon bg-yellow"><i class="fa fa-users"></i></span>
          <div class="info-box-content">
            <span class="info-box-text">Public Tasks</span>
            <span class="info-box-number"><?php $count = get_public_tasks_count(); if ($count > 0) echo "Pending (" . $count . ")"; ?></span>
          </div>
          <!-- /.info-box-content -->
        </div>
      </a>
      <!-- /.info-box -->
    </div>
    <div class="col-md-3 col-sm-6 col-xs-12">
      <a href="<?php echo SITE_URL ?>unity_tasks/admin_tasks" class="small-box-footer">
        <div class="info-box">
          <span class="info-box-icon bg-yellow"><i class="fa fa-users"></i></span>
          <div class="info-box-content">
            <span class="info-box-text">Admin Tasks</span>
            <span class="info-box-number"><?php $count = get_admin_tasks_count(); if ($count > 0) echo "Pending (" . $count . ")"; ?></span>
          </div>
          <!-- /.info-box-content -->
        </div>
      </a>
      <!-- /.info-box -->
    </div>
    <div class="col-md-3 col-sm-6 col-xs-12">
      <a href="<?php echo SITE_URL ?>unity_tasks/new_family" class="small-box-footer">
        <div class="info-box">
          <span class="info-box-icon bg-yellow"><i class="fa fa-users"></i></span>
          <div class="info-box-content">
            <span class="info-box-text">New Families</span>
            <span class="info-box-number"><?php $count = get_new_families_count(); if ($count > 0) echo "Pending (" . $count . ")"; ?></span>
          </div>
          <!-- /.info-box-content -->
        </div>
      </a>
      <!-- /.info-box -->
    </div>
    <div class="col-md-3 col-sm-6 col-xs-12">
      <a href="<?php echo SITE_URL ?>unity_tasks/new_members" class="small-box-footer">
        <div class="info-box">
          <span class="info-box-icon bg-yellow"><i class="fa fa-users"></i></span>
          <div class="info-box-content">
            <span class="info-box-text">New Family Members</span>
            <span class="info-box-number"><?php $count = get_new_family_members_count(); if ($count > 0) echo "Pending (" . $count . ")"; ?></span>
          </div>
          <!-- /.info-box-content -->
        </div>
      </a>
      <!-- /.info-box -->
    </div>
  </div>
  <div class="row">
    <div class="col-md-3 col-sm-6 col-xs-12">
      <a href="<?php echo SITE_URL ?>unity_tasks/merge_family" class="small-box-footer">
        <div class="info-box">
          <span class="info-box-icon bg-yellow"><i class="fa fa-users"></i></span>
          <div class="info-box-content">
            <span class="info-box-text">Merge/Move Family Requests</span>
            <span class="info-box-number"><?php $count = get_merge_family_requests_count(); if ($count > 0) echo "Pending (" . $count . ")"; ?></span>
          </div>
          <!-- /.info-box-content -->
        </div>
      </a>
      <!-- /.info-box -->
    </div>
    <div class="col-md-3 col-sm-6 col-xs-12">
      <a href="<?php echo SITE_URL ?>unity_tasks/split_family" class="small-box-footer">
        <div class="info-box">
          <span class="info-box-icon bg-yellow"><i class="fa fa-users"></i></span>
          <div class="info-box-content">
            <span class="info-box-text">Split Family Requests</span>
            <span class="info-box-number"><?php $count = get_split_family_requests_count(); if ($count > 0) echo "Pending (" . $count . ")"; ?></span>
          </div>
          <!-- /.info-box-content -->
        </div>
      </a>
      <!-- /.info-box -->
    </div>
  </div>
</section>