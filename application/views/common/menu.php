<aside class="main-sidebar">
  <section class="sidebar">
    <div class="user-panel">
      <div class="pull-left image">
        <img src="<?php echo ADMIN_ASSETS_URL; ?>img/user2-160x160.jpg" class="img-circle" alt="User Image1">
      </div>
    </div>
    <ul class="sidebar-menu">
      <li class="treeview <?php if ($current_page == "dashboard") echo "active"; ?>">
        <a href="<?php echo SITE_URL . "dashboard/" . $this->session->userdata['TYPE'] ; ?>">
          <i class="fa fa-dashboard"></i> <span>Dashboard</span>
        </a>
      </li>
      <?php
      // super admin menu
      if ($this->session->userdata['logged_in']['TYPE'] == 2)
      {
      ?>
          <li class=" <?php if ($current_page == "admin") echo "active"; ?>" >
            <a href="<?php echo SITE_URL; ?>admin">
              <i class="fa fa-user-plus"></i> <span>User Management</span>
            </a>
          </li>
          <li class=" <?php if ($current_page == "group") echo "active"; ?>" >
            <a href="<?php echo SITE_URL; ?>group">
              <i class="fa fa-user-plus"></i> <span>News Group Management</span>
            </a>
          </li>
          <li class=" <?php if ($current_page == "template") echo "active"; ?>" >
            <a href="<?php echo SITE_URL; ?>template">
              <i class="fa fa-user-plus"></i> <span>News Template Management</span>
            </a>
          </li>
          <li class=" <?php if ($current_page == "disclaimer") echo "active"; ?>">
            <a href="<?php echo SITE_URL; ?>disclaimer">
              <i class="fa fa-exclamation-circle"></i> <span>Disclaimer</span>
            </a>
          </li>
      <?php 
      }
      ?>
      <?php
      if ($this->session->userdata['logged_in']['TYPE'] == 1 || $this->session->userdata['logged_in']['TYPE'] == 0)
      {
      ?>
        <?php
        $pages_1 = get_user_pages($this->session->userdata['logged_in']['USER_ID'], 1);
        $pages_2 = get_user_pages($this->session->userdata['logged_in']['USER_ID'], 2);

        $parent_pages = get_parent_pages($this->session->userdata['TYPE']);

        if ($this->session->userdata['TYPE'] == 1)
        {
        ?>
          <?php
          if ($pages_2 > 0)
          {
          ?>
            <li class="treeview">
              <a href="<?php echo SITE_URL . "dashboard/2"; ?>">
                <i class="fa fa-home"></i> <span>Landmark Home</span>
              </a>
            </li>
          <?php
          }
          ?>
          <?php
          foreach ($parent_pages as $parent_page) 
          {
          ?>
            <?php
            if (check_role_access($this->session->userdata['logged_in']['USER_ID'], $parent_page->slug)->id != '')
            {
              if (count($parent_page->pages) > 0)
              {
            ?>
            <li class="treeview <?php if (in_array($current_page, $parent_page->slugs)) echo "active"; ?>">
              <a href="#">
                <i class="fa <?php echo $parent_page->icon_name; ?>"></i> <span><?php echo $parent_page->name; ?></span>
                <span class="pull-right-container">
                  <i class="fa fa-angle-left pull-right"></i>
                </span>
              </a>
              <ul class="treeview-menu">
              <?php
              foreach ($parent_page->pages as $page) 
              {
              ?>
                <?php
                if (check_role_access($this->session->userdata['logged_in']['USER_ID'], $page->slug)->id != '')
                {
                ?>
                <li class="<?php if ($current_page == $page->slug) echo "active"; ?>">
                  <a href="<?php echo SITE_URL . $page->url; ?>">
                    <i class="fa <?php echo $page->icon_name; ?>"></i> <span><?php echo $page->name; ?></span>
                  </a>
                </li>
                <?php 
                }
                ?>
              <?php 
              }
              ?>
              </ul>
            </li>
            <?php 
              }
              else
              {
            ?>
              <li class="<?php if ($current_page == $parent_page->slug) echo "active"; ?>">
                <a href="<?php echo SITE_URL . $parent_page->url; ?>">
                  <i class="fa <?php echo $parent_page->icon_name; ?>"></i> <span><?php echo $parent_page->name; ?></span>
                </a>
              </li>
            <?php 
              }
            }
            ?>
          <?php 
          }
          ?>
        <?php       
        }
        ?>
        <?php
        if ($this->session->userdata['TYPE'] == 2)
        {
        ?>  
          <?php
          if ($pages_1 > 0)
          {
          ?>
            <li class="treeview ">
              <a href="<?php echo SITE_URL . "dashboard/1"; ?>">
                <i class="fa fa-home"></i> <span>Sahyog Home</span>
              </a>
            </li>
          <?php       
          }
          ?>
          <?php
          foreach ($parent_pages as $parent_page) 
          {
          ?>
            <?php
            if (check_role_access($this->session->userdata['logged_in']['USER_ID'], $parent_page->slug)->id != '')
            {
              if (count($parent_page->pages) > 0)
              {
            ?>
            <li class="treeview <?php if (in_array($current_page, $parent_page->slugs)) echo "active"; ?>">
              <a href="#">
                <i class="fa <?php echo $parent_page->icon_name; ?>"></i> <span><?php echo $parent_page->name; ?></span>
                <span class="pull-right-container">
                  <i class="fa fa-angle-left pull-right"></i>
                </span>
              </a>
              <ul class="treeview-menu">
              <?php
              foreach ($parent_page->pages as $page) 
              {
              ?>
                <?php
                if (check_role_access($this->session->userdata['logged_in']['USER_ID'], $page->slug)->id != '')
                {
                ?>
                <li class="<?php if ($current_page == $page->slug) echo "active"; ?>">
                  <a href="<?php echo SITE_URL . $page->url; ?>">
                    <i class="fa <?php echo $page->icon_name; ?>"></i> <span><?php echo $page->name; ?></span>
                  </a>
                </li>
                <?php 
                }
                ?>
              <?php 
              }
              ?>
              </ul>
            </li>
            <?php 
              }
              else
              {
            ?>
              <li class="<?php if ($current_page == $parent_page->slug) echo "active"; ?>">
                <a href="<?php echo SITE_URL . $parent_page->url; ?>">
                  <i class="fa <?php echo $parent_page->icon_name; ?>"></i> <span><?php echo $parent_page->name; ?></span>
                </a>
              </li>
            <?php 
              }
            }
            ?>
          <?php 
          }
          ?>
        <?php       
        }
        ?>
      <?php 
      }
      if ($this->session->userdata['logged_in']['TYPE'] == 3 || $this->session->userdata['TYPE'] == 2)
      {
      ?>
        <li class="treeview <?php if (strpos('Event_', $current_page) != '' && strpos('Event_', $current_page) != -1) echo "active"; ?>">
          <a href="#">
            <i class="fa fa-calendar"></i> <span>Events</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <?php
            $events = get_events(0);
            foreach ($events as $event) 
            {
            ?>
            <li class="<?php if ($current_page == 'Event_' . $event->id) echo "active"; ?>">
              <a onclick="manage_event(<?php echo $event->id; ?>);" style="white-space: normal;cursor: pointer;">
                <span><?php echo $event->title; ?></span>
              </a>
            </li>
            <?php
            }
            ?>
<!--             <li class="<?php if ($current_page == 'volunteers') echo "active"; ?>">
              <a href="<?php echo SITE_URL ?>event/volunteers">
                <i class="fa fa-handshake-o"></i> <span>Volunteers</span>
              </a>
            </li>
            <li class="<?php if ($current_page == 'event_manage') echo "active"; ?>">
              <a href="<?php echo SITE_URL ?>event">
                <i class="fa fa-tasks"></i> <span>Manage Events</span>
              </a>
            </li>
            <li class="<?php if ($current_page == 'event_volunteers') echo "active"; ?>">
              <a href="<?php echo SITE_URL ?>event/manage_volunteers">
                <i class="fa fa-handshake-o"></i> <span>Event Volunteers</span>
              </a>
            </li>
            <li class="<?php if ($current_page == 'payment_report') echo "active"; ?>">
              <a href="<?php echo SITE_URL ?>event/payment_report">
                <i class="fa fa-file"></i> <span>Payment Report</span>
              </a>
            </li>
            <li class="<?php if ($current_page == 'member_report') echo "active"; ?>">
              <a href="<?php echo SITE_URL ?>event/member_report">
                <i class="fa fa-users"></i> <span>Member Report</span>
              </a>
            </li>
            <li class="<?php if ($current_page == 'cancel_application') echo "active"; ?>">
              <a href="<?php echo SITE_URL ?>event/cancel_application">
                <i class="fa fa-window-close"></i> <span>Cancel Application</span>
              </a>
            </li>
            <li class="<?php if ($current_page == 'event_dharmshala') echo "active"; ?>">
              <a href="<?php echo SITE_URL ?>event/dharmshala">
                <i class="fa fa-hotel"></i> <span>Event Dharmshala</span>
              </a>
            </li>
            <li class="<?php if ($current_page == 'dharmshala_requests') echo "active"; ?>">
              <a href="<?php echo SITE_URL ?>event/dharmshala_requests">
                <i class="fa fa-hotel"></i> <span>Dharmshala Requests</span>
              </a>
            </li> -->
          </ul>
        </li>
      <?php 
      }
      ?>
    </ul>
  </section>
</aside>
