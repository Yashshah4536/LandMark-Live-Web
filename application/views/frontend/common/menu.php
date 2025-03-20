<aside class="main-sidebar">
  <section class="sidebar">
    <ul class="sidebar-menu">
      <li class="treeview <?php if ($current_page == "") echo "active"; ?>">
        <a href="<?php echo SITE_URL; ?>">
          <i class="fa fa-home"></i> <span>Home</span>
        </a>
      </li>
      <li class="treeview <?php if ($current_page == "admin") echo "active"; ?>">
        <a href="<?php echo SITE_URL; ?>admin/login">
          <i class="fa fa-sign-in"></i> <span>Admin</span>
        </a>
      </li>
      <li class="treeview <?php if ($current_page == "news") echo "active"; ?>">
        <a onclick="check_login(this);" data="<?php echo SITE_URL ?>social/news">
          <i class="fa fa-newspaper-o"></i> <span>News</span>
        </a>
      </li>
      <!--<li class="treeview <?php if ($current_page == "post_news") echo "active"; ?>">
        <a onclick="check_login(this);" data="<?php echo SITE_URL ?>social/news/post_news_login">
          <i class="fa fa-newspaper-o"></i> <span>Post News</span>
        </a>
      </li>-->
      <li class="treeview <?php if ($current_page == "darshika") echo "active"; ?>">
        <a onclick="check_login(this);" data="<?php echo SITE_URL ?>social/darshika">
          <i class="fa fa-book"></i> <span>Darshika</span>
        </a>
      </li>
      <li class="treeview <?php if ($current_page == "melap") echo "active"; ?>">
        <a onclick="check_login(this);" data="<?php echo SITE_URL ?>social/melap">
          <i class="fa fa-handshake-o"></i> <span>Melap</span>
        </a>
      </li>
      <li class="treeview <?php if ($current_page == "vanita") echo "active"; ?>">
        <a onclick="check_login(this);" data="<?php echo SITE_URL ?>social/vanita">
          <i class="fa fa-female"></i> <span>Vanita</span>
        </a>
      </li>
      <li class="treeview <?php if ($current_page == "lifeline") echo "active"; ?>">
        <a onclick="check_login(this);" data="<?php echo SITE_URL ?>social/lifeline">
          <i class="fa fa-book"></i> <span>Lifeline</span>
        </a>
      </li>
      <li class="treeview <?php if ($current_page == "directory") echo "active"; ?>">
        <a onclick="check_login(this);" data="<?php echo SITE_URL ?>social/directory">
          <i class="fa fa-address-book-o"></i> <span>Directory</span>
        </a>
      </li>
    </ul>
  </section>
</aside>
