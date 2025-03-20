<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Landmark</title>
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta content="" name="keywords">
  <meta content="" name="description">

  <!-- Favicons -->
  <link href="<?php echo base_url(); ?>assets/frontend/img/favicon.png" rel="icon">
  <link href="<?php echo base_url(); ?>assets/frontend/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,700,700i|Montserrat:300,400,500,700" rel="stylesheet">

  <!-- Bootstrap CSS File -->
  <link href="<?php echo base_url(); ?>assets/frontend/lib/bootstrap/css/bootstrap.min.css" rel="stylesheet">

  <!-- Libraries CSS Files -->
  <link href="<?php echo base_url(); ?>assets/frontend/lib/font-awesome/css/font-awesome.min.css" rel="stylesheet">
  <link href="<?php echo base_url(); ?>assets/frontend/lib/animate/animate.min.css" rel="stylesheet">
  <link href="<?php echo base_url(); ?>assets/frontend/lib/ionicons/css/ionicons.min.css" rel="stylesheet">
  <link href="<?php echo base_url(); ?>assets/frontend/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
  <link href="<?php echo base_url(); ?>assets/frontend/lib/lightbox/css/lightbox.min.css" rel="stylesheet">

  <!-- Main Stylesheet File -->
  <link href="<?php echo base_url(); ?>assets/frontend/css/style.css" rel="stylesheet">

  <!-- =======================================================
    Theme Name: BizPage
    Theme URL: https://bootstrapmade.com/bizpage-bootstrap-business-template/
    Author: BootstrapMade.com
    License: https://bootstrapmade.com/license/
  ======================================================= -->
</head>

<body>

  <!--==========================
    Header
  ============================-->
  <header id="header"  >
    <div class="container-fluid">

      <div id="logo" class="pull-left">
        <h1><a href="#intro" class="scrollto">Landmark</a></h1>
        <!-- Uncomment below if you prefer to use an image logo -->
      <!-- <a href="#intro"><img src="<?php echo base_url(); ?>assets/frontend/img/logo.png" alt="" title="" width="250" /></a>--> 
      </div>

      <nav id="nav-menu-container">
        <ul class="nav-menu">
          <li class="menu-active"><a href="<?php echo base_url(); ?>">Home</a></li>
          <li><a href="<?php echo base_url();?>social-service">Social Service</a>
            <!-- <ul>
              <li><a href="#">News</a></li>
              <li><a href="http://landmarkunity.com/ab.aspx" target="_blank">Darshika</a></li>
              <li><a href="https://landmarkjainunity.com/melap_search.php" target="_blank">Melap</a></li>
              <li><a href="https://landmarkjainunity.com/searchvanita.php" target="_blank">Vanita</a></li>
              <li><a href="http://landmarkunity.com/bgb.aspx" target="_blank">Life line</a></li>
              <li><a href="http://landmarkunity.com/pd.aspx" target="_blank">Directory</a></li>
            </ul> -->
          </li>
          <li><a href="<?php echo base_url();?>dhanera-sahyog-trust">Dhanera Sahyog Trust</a>
            <!-- <ul>
              <li><a href="<?php echo base_url();?>sadharmik">Sahyog</a></li>
              <li><a href="<?php echo base_url();?>education">Education</a></li>
              <li><a href="#">Health Care</a></li>
              <li><a href="<?php echo base_url();?>donor">Sahyog Donor</a></li>
              <li><a href="#">Rooms</a></li>
            </ul> -->
          </li>
          <li><a href="<?php echo base_url();?>dhanera-panjrapole">Dhanera Panjrapole</a>
            <!-- <ul>
              <li><a href="<?php echo base_url();?>donor">Sahyog Donor</a></li>
              <li><a href="#">Live Stock</a></li>
              <li><a href="#">Donation Updates</a></li>
            </ul> -->
          </li>
          <!-- <li><a href="<?php echo base_url(); ?>donor">Donor</a></li>
		      <li><a href="<?php echo base_url(); ?>education">Education</a></li>
          <li><a href="#">Employment</a></li>
          <li><a href="#">Market Place</a></li>
          <li><a href="#">Panjrapol</a></li>
          <li><a href="#">Stock</a></li> -->
          <!--<li><a href="#">Contact</a></li>-->
		  <?php // if($this->session->userdata('role') == '') {
			if(@$_SESSION['PFC'] == ''){
		  ?>
		  <li><a href="<?php echo base_url(); ?>frontlogin">Login</a></li>
		  <?php } else {  ?>
		  <li><a href="<?php echo base_url(); ?>logout1" > Sign out</a></li>
		  <?php } ?>
        </ul>
      </nav><!-- #nav-menu-container -->
    </div>
  </header><!-- #header -->
