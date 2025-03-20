<?php // print_r($list);        ?>
<section class="content-header">
  <h1>
    <i class="fa fa-home" aria-hidden="true"></i> Dashboard
    <small>reports & statistics</small>
  </h1>
</section>

<section class="content">
  <div class="row">
    <div class="col-lg-6">
      <div class="box">
        <div class="box-header with-border bg-primary" style="color: #FFFFFF;">
          <h3 class="box-title">Vatani wise Family</h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
          <table class="table table-bordered">
            <tr>
              <th>Vatani</th>
              <th>India</th>
              <th>Foreign</th>
              <th>Active</th>
              <th>Inactive</th>
            </tr>
            <tr>
              <td>Dhanera</td>
              <td><?php echo get_total_families("Dhanera", "India"); ?></td>
              <td><?php echo get_total_families("Dhanera", "Foreign"); ?></td>
              <td><?php echo get_total_families("Dhanera", "", 1); ?></td>
              <td><?php echo get_total_families("Dhanera", "", 0); ?></td>
            </tr>
            <tr>
              <td>Khimat</td>
              <td><?php echo get_total_families("Khimat", "India"); ?></td>
              <td><?php echo get_total_families("Khimat", "Foreign"); ?></td>
              <td><?php echo get_total_families("Khimat", "", 1); ?></td>
              <td><?php echo get_total_families("Khimat", "", 0); ?></td>
            </tr>
            <tr>
              <td>Total</td>
              <td><?php echo get_total_families("", "India"); ?></td>
              <td><?php echo get_total_families("", "Foreign"); ?></td>
              <td><?php echo get_total_families("", "", 1); ?></td>
              <td><?php echo get_total_families("", "", 0); ?></td>
            </tr>            
          </table>
        </div>
        <!-- /.box-body -->
      </div>
    </div>
    <div class="col-lg-6">
      <div class="box">
        <div class="box-header with-border bg-primary" style="color: #FFFFFF;">
          <h3 class="box-title">Vatani wise Family Members</h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
          <table class="table table-bordered">
            <tr>
              <th>Vatani</th>
              <th>India</th>
              <th>Foreign</th>
              <th>Active</th>
              <th>Inactive</th>
            </tr>
            <tr>
              <td>Dhanera</td>
              <td><?php echo get_total_members("Dhanera", "India"); ?></td>
              <td><?php echo get_total_members("Dhanera", "Foreign"); ?></td>
              <td><?php echo get_total_members("Dhanera", "", 1); ?></td>
              <td><?php echo get_total_members("Dhanera", "", 0); ?></td>
            </tr>
            <tr>
              <td>Khimat</td>
              <td><?php echo get_total_members("Khimat", "India"); ?></td>
              <td><?php echo get_total_members("Khimat", "Foreign"); ?></td>
              <td><?php echo get_total_members("Khimat", "", 1); ?></td>
              <td><?php echo get_total_members("Khimat", "", 0); ?></td>
            </tr>
            <tr>
              <td>Total</td>
              <td><?php echo get_total_members("", "India"); ?></td>
              <td><?php echo get_total_members("", "Foreign"); ?></td>
              <td><?php echo get_total_members("", "", 1); ?></td>
              <td><?php echo get_total_members("", "", 0); ?></td>
            </tr>            
          </table>
        </div>
        <!-- /.box-body -->
      </div>
    </div>
  </div>
</section>