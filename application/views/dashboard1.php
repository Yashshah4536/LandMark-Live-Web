<?php // print_r($list);        ?>
<section class="content-header">
  <h1>
    <i class="fa fa-home" aria-hidden="true"></i> Dashboard
    <small>reports & statistics</small>
  </h1>
</section>

<section class="content">
  <div class="row">

    <div class="col-lg-3 col-xs-12">
      <!-- small box -->
      <div class="small-box bg-aqua">
        <div class="inner">
          <h3><?php echo get_superadmin_cnt(); ?></h3>
          <p>Total Super Admins</p>
        </div>
        <div class="icon">
          <i class="fa fa-users"></i>
        </div>
        <a href="#" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
      </div>
    </div><!-- ./col -->
    <?php
    if ($this->session->userdata['logged_in']['TYPE'] != 2)
    {
        ?>
        <?php
        if ($list[0]->id == 1)
        {
            ?>
            <div class="col-lg-3 col-xs-12">
              <!-- small box -->
              <div class="small-box bg-green">
                <div class="inner">
                  <h3><?php echo get_news_cnt(); ?></h3>
                  <p>Total News</p>
                </div>
                <div class="icon">
                  <i class="fa fa-newspaper-o"></i>
                </div>
                <a href="<?php echo SITE_URL ?>news" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
              </div>
            </div><!-- ./col -->
            <div class="col-lg-3 col-xs-12">
              <!-- small box -->
              <div class="small-box bg-yellow">
                <div class="inner">
                  <h3><?php echo get_newsgroup_cnt(); ?></h3>
                  <p>News Groups</p>
                </div>
                <div class="icon">
                  <i class="fa fa-newspaper-o"></i>
                </div>
                <a href="<?php echo SITE_URL ?>group" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
              </div>
            </div><!-- ./col -->
            <?php
        }
        if ($list[0]->id == 2)
        {
            ?>
            <div class="col-lg-3 col-xs-12">
              <!-- small box -->
              <div class="small-box bg-green">
                <div class="inner">
                  <h3><?php echo $pending_cnt; ?></h3>
                  <p>Pending Requests</p>
                </div>
                <div class="icon">
                  <i class="fa fa-newspaper-o"></i>
                </div>
                <a href="<?php echo SITE_URL ?>sahyog" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
              </div>
            </div><!-- ./col -->
            <div class="col-lg-3 col-xs-12">
              <!-- small box -->
              <div class="small-box bg-yellow">
                <div class="inner">
                  <h3><?php echo $approved_cnt; ?></h3>
                  <p>Approved Requests</p>
                </div>
                <div class="icon">
                  <i class="fa fa-newspaper-o"></i>
                </div>
                <a href="<?php echo SITE_URL ?>sahyog" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
              </div>
            </div>

            <?php
        }
    }
    ?>
    <?php
    if (0)
    {
        ?>
        <div class="col-lg-3 col-xs-12">
          <!-- small box -->
          <div class="small-box bg-red">
            <div class="inner">
              <h3><?php echo get_templates_cnt(); ?></h3>
              <p>Templates</p>
            </div>
            <div class="icon">
              <i class="fa fa-newspaper-o"></i>
            </div>
            <a href="<?php echo SITE_URL ?>template" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div><!-- ./col -->
    <?php } ?>
  </div>
  <h3>
    Mobile App Users Details
  </h3>
  <div class="row">
    <div class="col-lg-3 col-xs-12">
      <!-- small box -->
      <div class="small-box bg-aqua">
        <div class="inner">
          <h3><?php echo get_users_cnt(0); ?></h3>
          <p>Android users</p>
        </div>
        <div class="icon">
          <i class="fa fa-users"></i>
        </div>
      </div>
    </div><!-- ./col -->
    <div class="col-lg-3 col-xs-12">
      <!-- small box -->
      <div class="small-box bg-green">
        <div class="inner">
          <h3><?php echo get_users_cnt(1); ?></h3>
          <p>iPhone App users</p>
        </div>
        <div class="icon">
          <i class="fa fa-users"></i>
        </div>
      </div>
    </div>
  </div>
</section>