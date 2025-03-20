<section class="content">
  <div class="row">
    <!--  <div class="col-lg-3 col-xs-6">
      
      <div class="small-box bg-aqua">
        <div class="inner">
          <h3></h3>
          <p>List of all Sahayog Requests with PFC</p>
        </div>
        <a href="<?php echo SITE_URL ?>report/sahyog_requests" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
      </div>
    </div>-->
    <!--
    <div class="col-lg-3 col-xs-6">
      
      <div class="small-box bg-green">
        <div class="inner">
          <h3></h3>
          <p>List of all Sahayog Requests</p>
        </div>
        <a href="<?php echo SITE_URL ?>report/nopfc_sahyog_requests" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
      </div>
    </div>
    -->
  </div>
  <div class="row">
    <div class="col-md-3 col-sm-6 col-xs-12">
      <a href="<?php echo SITE_URL ?>sahyog" class="small-box-footer">
        <div class="info-box">
          <span class="info-box-icon bg-yellow"><i class="fa fa-files-o"></i></span>
          <div class="info-box-content">
            <span class="info-box-text">All Family Requests</span>
            <span class="info-box-number"></span>
          </div>
          <!-- /.info-box-content -->
        </div>
      </a>
      <!-- /.info-box -->
    </div>
    <div class="col-md-3 col-sm-6 col-xs-12">
      <a href="<?php echo SITE_URL ?>report/non_pfc_users" class="small-box-footer">
        <div class="info-box">
          <span class="info-box-icon bg-blue"><i class="fa fa-users"></i></span>
          <div class="info-box-content">
            <span class="info-box-text">Manage NON PFC Familes</span>
            <span class="info-box-number"></span>
          </div>
          <!-- /.info-box-content -->
        </div>
      </a>
      <!-- /.info-box -->
    </div>
  </div>
  <h4>Inappropriate PFC Details</h4>
  <div class="row">
    <div class="col-lg-6 col-xs-6">
      <table class="table table-bordered table-hover"> 
        <tr>
          <th>
            PFC No
          </th>
          <th>
            Family Count in Dhanera App
          </th>

          <th>
            Family Count in Landmark App
          </th>
        </tr>
        <?php
        if(!empty($lists)) {
        foreach ($lists as $list)
        {
            echo '<tr>';
            echo " <td>$list->pfc_no</td>";
            echo "<td>$list->api_cnt</td>";
            echo "<td>$list->request_cnt</td>";
            echo "</tr>";
        } }
        else
        {
            echo '<tr>';
            echo " <td colspan=3>As of now there are no mismatch count in Dhanera App Family member counts & Landmark App family member counts</td>";
            echo "</tr>";
        }
        ?>
      </table>
    </div></div>
  <?php
  if (0)
  {
      ?>
      <h4>PFC Request Management</h4>
      <div class="row">
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-yellow">
            <div class="inner">
              <h3>&nbsp;</h3>
              <p>List of Pending Requests</p>
            </div>
            <div class="icon">
              <i class="ion ion-stats-bars"></i>
            </div>
            <a href="#" class="small-box-footer">
              <a href="<?php echo SITE_URL ?>report/sahyog_pending_requests" class="small-box-footer">View Details<i class="fa fa-arrow-circle-right"></i></a>
            </a>
          </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-aqua">
            <div class="inner">
              <h3>&nbsp;</h3>
              <p>List of Approved Requests</p>
            </div>
            <div class="icon">
              <i class="ion ion-stats-bars"></i>
            </div>
            <a href="#" class="small-box-footer">
              <a href="<?php echo SITE_URL ?>report/sahyog_approved_requests" class="small-box-footer">View Details<i class="fa fa-arrow-circle-right"></i></a>
            </a>
          </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-red">
            <div class="inner">
              <h3>&nbsp;</h3>
              <p>List of Disapproved Requests</p>
            </div>
            <div class="icon">
              <i class="ion ion-stats-bars"></i>
            </div>
            <a href="#" class="small-box-footer">
              <a href="<?php echo SITE_URL ?>report/sahyog_disapproved_requests" class="small-box-footer">View Details<i class="fa fa-arrow-circle-right"></i></a>
            </a>
          </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-green">
            <div class="inner">
              <h3>&nbsp;</h3>
              <p>List of Closed Requests</p>
            </div>
            <div class="icon">
              <i class="ion ion-stats-bars"></i>
            </div>
            <a href="#" class="small-box-footer">
              <a href="<?php echo SITE_URL ?>report/sahyog_delivered_requests" class="small-box-footer">View Details<i class="fa fa-arrow-circle-right"></i></a>
            </a>
          </div>
        </div>
        <!-- ./col -->
      </div>

      <h4>NON PFC Request Management</h4>
      <div class="row">
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-yellow">
            <div class="inner">
              <h3>&nbsp;</h3>
              <p>List of NON PFC Pending Requests</p>
            </div>
            <div class="icon">
              <i class="ion ion-stats-bars"></i>
            </div>
            <a href="#" class="small-box-footer">
              <a href="<?php echo SITE_URL ?>report/non_pfc_sahyog_pending_requests" class="small-box-footer">View Details<i class="fa fa-arrow-circle-right"></i></a>
            </a>
          </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-aqua">
            <div class="inner">
              <h3>&nbsp;</h3>
              <p>List of NON PFC Approved Requests</p>
            </div>
            <div class="icon">
              <i class="ion ion-stats-bars"></i>
            </div>
            <a href="#" class="small-box-footer">
              <a href="<?php echo SITE_URL ?>report/non_pfc_sahyog_approved_requests" class="small-box-footer">View Details<i class="fa fa-arrow-circle-right"></i></a>
            </a>
          </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-red">
            <div class="inner">
              <h3>&nbsp;</h3>
              <p>List of NON PFC Disapproved Requests</p>
            </div>
            <div class="icon">
              <i class="ion ion-stats-bars"></i>
            </div>
            <a href="#" class="small-box-footer">
              <a href="<?php echo SITE_URL ?>report/non_pfc_sahyog_disapproved_requests" class="small-box-footer">View Details<i class="fa fa-arrow-circle-right"></i></a>
            </a>
          </div>
        </div>
        <!-- ./col -->
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-green">
            <div class="inner">
              <h3>&nbsp;</h3>
              <p>List of NON PFC Closed Requests</p>
            </div>
            <div class="icon">
              <i class="ion ion-stats-bars"></i>
            </div>
            <a href="#" class="small-box-footer">
              <a href="<?php echo SITE_URL ?>report/non_pfc_sahyog_under_process_requests" class="small-box-footer">View Details<i class="fa fa-arrow-circle-right"></i></a>
            </a>
          </div>
        </div>
        <!-- ./col -->
      </div>
      <h4>NON PFC Users Management</h4>
      <div class="row">
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-yellow">
            <div class="inner">
              <h3>&nbsp;</h3>
              <p>List of NON PFC Users</p>
            </div>
            <div class="icon">
              <i class="ion ion-stats-bars"></i>
            </div>
            <a href="#" class="small-box-footer">
              <a href="<?php echo SITE_URL ?>report/non_pfc_users" class="small-box-footer">View Details<i class="fa fa-arrow-circle-right"></i></a>
            </a>
          </div>
        </div>
        <!-- ./col -->
      </div>
      <div class="row" style="display: none;">
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-yellow">
            <div class="inner">
              <h3><?php echo get_category_cnt(1); ?></h3>
              <p>Vadil Sanman (Pension Scheme)</p>
            </div>
          <!--  <a href="<?php echo base_url(); ?>userListing" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a> -->
          </div>
        </div><!-- ./col -->
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-red">
            <div class="inner">
              <h3><?php echo get_category_cnt(2); ?></h3>
              <p>Tri - Monthly Bhakti</p>
            </div>
            <a href="#" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div><!-- ./col -->
        <div class="col-lg-3 col-xs-6">
          <!-- small box -->
          <div class="small-box bg-red">
            <div class="inner">
              <h3><?php echo get_category_cnt(3); ?></h3>
              <p>Vatsalya Purti</p>
            </div>
            <a href="#" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div><!-- ./col -->
      </div>
  <?php } ?>
</section>