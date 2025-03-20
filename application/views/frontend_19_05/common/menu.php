
<!-- header -->
<header class="fixed-top header">
  <!-- top header -->
  <div class="top-header py-2 bg-white">
    <div class="container">
      <div class="row no-gutters">
        <div class="col-lg-4 text-center text-lg-left">
          <a class="text-color mr-3" href="callto:+919924299412"><strong>CALL</strong> +91 99242 99412</a>
          <ul class="list-inline d-inline">
            <li class="list-inline-item mx-0"><a class="d-inline-block p-2 text-color" href="#"><i class="ti-facebook"></i></a></li>
            <li class="list-inline-item mx-0"><a class="d-inline-block p-2 text-color" href="#"><i class="ti-twitter-alt"></i></a></li>
            <li class="list-inline-item mx-0"><a class="d-inline-block p-2 text-color" href="#"><i class="ti-linkedin"></i></a></li>
            <li class="list-inline-item mx-0"><a class="d-inline-block p-2 text-color" href="#"><i class="ti-instagram"></i></a></li>
          </ul>
        </div>
        <div class="col-lg-8 text-center text-lg-right">
          <ul class="list-inline">
            <?php
            // if($this->session->userdata('role') == '') {
            if ($this->session->userdata['PFC_NO'] == '')
            {
                ?>
                <li class="list-inline-item"><a class="text-uppercase text-color p-sm-2 py-2 px-0 d-inline-block" href="#" data-toggle="modal" data-target="#loginModal">login</a></li>
                <li class="list-inline-item"><a class="text-uppercase text-color p-sm-2 py-2 px-0 d-inline-block" href="#" data-toggle="modal" data-target="#signupModal">register</a></li>
                <?php
            }
            else
            {
                ?>
                <li class="list-inline-item"><a class="text-uppercase text-color p-sm-2 py-2 px-0 d-inline-block" href="<?php echo SITE_URL; ?>login/front_logout" > Sign out</a></li>
            <?php } ?>


          </ul>
        </div>
      </div>
    </div>
  </div>
  <!-- navbar -->
  <div class="navigation w-100">
    <div class="container">
      <nav class="navbar navbar-expand-lg navbar-dark p-0">
        <a class="navbar-brand" href="<?php echo SITE_URL; ?>"><img src="<?php echo FRONT_ASSETS_URL; ?>images/logo.jpg" alt="logo" width="70%"></a>
        <button class="navbar-toggler rounded-0" type="button" data-toggle="collapse" data-target="#navigation"
                aria-controls="navigation" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navigation">
          <ul class="navbar-nav ml-auto text-center">
            <li class="nav-item active">
              <a class="nav-link" href="<?php echo SITE_URL; ?>">Home</a>
            </li>
            <li class="nav-item @@about dropdown view">
              <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown"
                 aria-haspopup="true" aria-expanded="false">Social</a>
              <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                <a class="dropdown-item" onclick="check_login(1, this);" data="<?php echo SITE_URL ?>social/news">News</a>
                <a class="dropdown-item" onclick="check_login(1, this);" data="<?php echo SITE_URL ?>social/darshika">Darshika</a>
                <a class="dropdown-item" onclick="check_login(1, this);"  data="<?php echo SITE_URL ?>social/melap">Melap</a>
                <a class="dropdown-item" onclick="check_login(1, this);"  data="<?php echo SITE_URL ?>social/vanita">Vanita</a>
                <a class="dropdown-item" onclick="check_login(1, this);"  data="http://landmarkunity.com/bgb.aspx" target="_blank">Lifeline</a>
                <a class="dropdown-item" onclick="check_login(1, this);"  data="http://landmarkunity.com/pd.aspx" target="_blank">Directory</a>
              </div>
            </li>
            <li class="nav-item @@courses dropdown view">
              <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown"
                 aria-haspopup="true" aria-expanded="false">Sahyog Trust</a>
              <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                <a class="dropdown-item" onclick="check_login(1, this);"  data="<?php echo SITE_URL ?>sahyog/request">Sahyog</a>
                <a class="dropdown-item" onclick="check_login(1, this);"  data="<?php echo SITE_URL ?>sahyog/education">Education</a>
                <a class="dropdown-item" onclick="check_login(1, this);"  data="<?php echo SITE_URL ?>sahyog/hostel">Hostel</a>
                <a class="dropdown-item" onclick="check_login(1, this);"  data="<?php echo SITE_URL ?>sahyog/loan">Loan</a>
              </div>
            </li>
            <li class="nav-item @@events dropdown view">
              <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown"
                 aria-haspopup="true" aria-expanded="false">Employment</a>
              <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                <a class="dropdown-item" onclick="check_login(1, this);"  data="<?php echo SITE_URL ?>/employment/create_profile">Create Profile</a>
                <a class="dropdown-item" onclick="check_login(1, this);"  data="<?php echo SITE_URL ?>/employment/view_resume">View Resume</a>
                <a class="dropdown-item" onclick="check_login(1, this);"  data="<?php echo SITE_URL ?>/employment/view_jobs">View Jobs</a>                
              </div>
            </li>
            <li class="nav-item @@events dropdown view">
              <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown"
                 aria-haspopup="true" aria-expanded="false">Recruiter</a>
              <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                <a class="dropdown-item" onclick="check_login(1, this);"  data="<?php echo SITE_URL ?>recruiter/view_resume">View Resume</a>
                <a class="dropdown-item" onclick="check_login(1, this);"  data="<?php echo SITE_URL ?>recruiter/uploaded_profile">View uploaded profile</a>
              </div>
            </li>
            <li class="nav-item @@events dropdown view">
              <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown"
                 aria-haspopup="true" aria-expanded="false">Trade center</a>
              <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                <a class="dropdown-item" onclick="check_login(1, this);"  data="<?php echo SITE_URL ?>trade_center/seller">Seller</a>
                <a class="dropdown-item"onclick="check_login(1, this);"   data="<?php echo SITE_URL ?>trade_center/buyer">Buyer</a>
              </div>
            </li>
            <li class="nav-item">
              <a class="nav-link" onclick="check_login(1, this);"  data="<?php echo SITE_URL ?>medical">Medical</a>
            </li>
          </ul>
        </div>
      </nav>
    </div>
  </div>
</header>
<!-- /header -->