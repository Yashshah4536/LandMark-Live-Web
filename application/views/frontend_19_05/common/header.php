<!DOCTYPE html>
<html lang="zxx">

  <head>
    <meta charset="utf-8">
    <title>Landmark Live</title>

    <!-- mobile responsive meta -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

    <!-- ** Plugins Needed for the Project ** -->
    <!-- Bootstrap -->
    <link rel="stylesheet" href="<?php echo FRONT_ASSETS_URL; ?>plugins/bootstrap/bootstrap.min.css">
    <!-- slick slider -->
    <link rel="stylesheet" href="<?php echo FRONT_ASSETS_URL; ?>plugins/slick/slick.css">
    <!-- themefy-icon -->
    <link rel="stylesheet" href="<?php echo FRONT_ASSETS_URL; ?>plugins/themify-icons/themify-icons.css">
    <!-- animation css -->
    <link rel="stylesheet" href="<?php echo FRONT_ASSETS_URL; ?>plugins/animate/animate.css">
    <!-- aos -->
    <link rel="stylesheet" href="<?php echo FRONT_ASSETS_URL; ?>plugins/aos/aos.css">
    <!-- venobox popup -->
    <link rel="stylesheet" href="<?php echo FRONT_ASSETS_URL; ?>plugins/venobox/venobox.css">

    <!-- Main Stylesheet -->
    <link href="<?php echo FRONT_ASSETS_URL; ?>css/style.css" rel="stylesheet">


    <!-- jQuery -->
    <script src="<?php echo FRONT_ASSETS_URL; ?>plugins/jQuery/jquery.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="<?php echo FRONT_ASSETS_URL; ?>plugins/bootstrap/bootstrap.min.js"></script>
    <!--Favicon-->
    <link rel="shortcut icon" href="<?php echo FRONT_ASSETS_URL; ?>images/favicon.png" type="image/x-icon">
    <link rel="icon" href="<?php echo FRONT_ASSETS_URL; ?>images/favicon.png" type="image/x-icon">
    <style>
      body { font-family: "Verdana" !important; font-size: 12px;}
      .form-control { font-size: 12px; font-family: "Verdana";}
      .hide {display:none;}
    </style>

    <script type="text/javascript">
        var SITE_URL = '<?php echo SITE_URL; ?>';
        var ADMIN_ASSETS_URL = '<?php echo ADMIN_ASSETS_URL; ?>';
    </script>
  </head>

  <body>
    <!-- preloader start 
    <div class="preloader">
      <img src="<?php echo FRONT_ASSETS_URL; ?>images/preloader.gif" alt="preloader">
    </div>-->
    <?php include_once 'menu.php'; ?>
    <?php include_once 'login.php'; ?>
    <?php include_once 'register_non_pfc.php'; ?>
    <script>
        $('a[href$="#loginModal"]').on("click", function () {
          $('#loginModal').modal('show');
        });

        function check_login(id, e)
        {
          var redirect_url = $(e).attr("data");
          var pfc_no = "<?php echo $this->session->userdata['PFC_NO']; ?>";
          if (pfc_no == '')
          {
            $('#loginModal').modal('show');
          } else
          {
            window.location = redirect_url;
          }

        }
    </script>
    <?php
    $controller_name = $this->uri->segment(1);
    if ($controller_name)
    {
        ?>
        <!-- page title -->
        <section class="page-title-section overlay" data-background="<?php echo FRONT_ASSETS_URL ?>images/banner/banner_2.png">
          <div class="container">
            <div class="row">
              <div class="col-md-8">
                <ul class="list-inline custom-breadcrumb">
                  <li class="list-inline-item"><a class="h2 text-primary font-secondary" href="@@page-link"><?php echo $module_title; ?></a></li>
                  <li class="list-inline-item text-white h3 font-secondary @@nasted"></li>
                </ul>
                <p class="text-lighten"></p>
              </div>
            </div>
          </div>
        </section>
        <!-- /page title -->
        <!-- courses -->
        <section class="section">
          <div class="container">
        <?php } ?>