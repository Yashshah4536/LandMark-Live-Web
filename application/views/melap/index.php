<section class="content">
  <div class="row">
    <div class="col-lg-3 col-xs-12">
      <!-- small box -->
      <div class="small-box bg-aqua">
        <div class="inner">
          <h3><?php echo get_melap_approved_requests(); ?></h3>
          <p>Melap Approved Entry</p>
        </div>
        <div class="icon">
          <i class="fa fa-users"></i>
        </div>
      </div>
    </div><!-- ./col -->
    <div class="col-lg-3 col-xs-12">
      <!-- small box -->
      <div class="small-box bg-aqua">
        <div class="inner">
          <h3><?php echo get_melap_deactive_numbers(); ?></h3>
          <p>Melap Engaged Entry</p>
        </div>
        <div class="icon">
          <i class="fa fa-users"></i>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-xs-12">
      <!-- small box -->
      <div class="small-box bg-aqua">
        <div class="inner">
          <h3><?php echo get_melap_active_boys(); ?></h3>
          <p>Melap Active Boys</p>
        </div>
        <div class="icon">
          <i class="fa fa-users"></i>
        </div>
      </div>
    </div><!-- ./col -->
    <div class="col-lg-3 col-xs-12">
      <!-- small box -->
      <div class="small-box bg-aqua">
        <div class="inner">
          <h3><?php echo get_melap_active_girls(); ?></h3>
          <p>Melap Active Girls</p>
        </div>
        <div class="icon">
          <i class="fa fa-users"></i>
        </div>
      </div>
    </div>
  </div>
  <br/><br/>
  <div class="row">
    <div class="col-md-3 col-sm-6 col-xs-12">
      <a href="<?php echo SITE_URL ?>melap/pending_tasks" class="small-box-footer">
        <div class="info-box">
          <span class="info-box-icon bg-yellow"><i class="fa fa-users"></i></span>
          <div class="info-box-content">
            <span class="info-box-text">Pending Tasks</span>
            <span class="info-box-number"><?php $count = get_melap_pending_requests(); if ($count > 0) echo "Pending (" . $count . ")"; ?></span>
          </div>
          <!-- /.info-box-content -->
        </div>
      </a>
      <!-- /.info-box -->
    </div>
    <div class="col-md-3 col-sm-6 col-xs-12">
      <a href="<?php echo SITE_URL ?>melap/approved_tasks" class="small-box-footer">
        <div class="info-box">
          <span class="info-box-icon bg-yellow"><i class="fa fa-users"></i></span>
          <div class="info-box-content">
            <span class="info-box-text">Approved Tasks</span>
            <span class="info-box-number"><?php $count = get_melap_approved_requests(); if ($count > 0) echo "Approved (" . $count . ")"; ?></span>
          </div>
          <!-- /.info-box-content -->
        </div>
      </a>
      <!-- /.info-box -->
    </div>
    <div class="col-md-3 col-sm-6 col-xs-12">
      <a href="<?php echo SITE_URL ?>melap/rejected_tasks" class="small-box-footer">
        <div class="info-box">
          <span class="info-box-icon bg-yellow"><i class="fa fa-users"></i></span>
          <div class="info-box-content">
            <span class="info-box-text">Rejected Tasks</span>
            <span class="info-box-number"><?php $count = get_melap_reject_requests(); if ($count > 0) echo "Rejected (" . $count . ")"; ?></span>
          </div>
          <!-- /.info-box-content -->
        </div>
      </a>
      <!-- /.info-box -->
    </div>
  </div>
</section>