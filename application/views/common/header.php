<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta http-equiv="pragma" content="no-cache" />
    <title>Landmark Live</title>
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <!-- Bootstrap 3.3.6 -->
    <link rel="stylesheet" href="<?php echo ADMIN_ASSETS_URL; ?>bootstrap/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <!-- Ionicons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/ionicons/2.0.1/css/ionicons.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="<?php echo ADMIN_ASSETS_URL; ?>css/AdminLTE.css">
    <!-- AdminLTE Skins. Choose a skin from the css/skins
         folder instead of downloading all of them to reduce the load. -->
    <link rel="stylesheet" href="<?php echo ADMIN_ASSETS_URL; ?>css/skins/_all-skins.min.css">
    <link rel="stylesheet" type="text/css" href="<?php echo ADMIN_ASSETS_URL; ?>cdns/datatables/datatables.css"/>
    <link rel="stylesheet" type="text/css" href="<?php echo ADMIN_ASSETS_URL; ?>/cdns/buttons.dataTables.min.css">
 <!-- <link rel="stylesheet" type="text/css" href="<?php echo ADMIN_ASSETS_URL; ?>cdns/datatables/DataTables-1.10.20/css/dataTables.bootstrap.css"/> -->
    <link rel="stylesheet" type="text/css" href="<?php echo ADMIN_ASSETS_URL; ?>cdns/datatables/Buttons-1.6.1/css/buttons.bootstrap.min.css"/>
    <!--
        <link rel="stylesheet" type="text/css" href="<?php echo ADMIN_ASSETS_URL; ?>plugins/datatables/dataTables.bootstrap.css"/>
        <link rel="stylesheet" type="text/css" href="<?php echo ADMIN_ASSETS_URL; ?>plugins/bootstrap-toastr/toastr.min.css"/>
    
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/select/1.3.0/css/select.dataTables.min.css">
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.5.6/css/buttons.dataTables.min.css">
    -->
		
		
    <link rel="stylesheet" type="text/css" href="<?php echo ADMIN_ASSETS_URL; ?>/cdns/select.dataTables.min.css">
    <link rel="stylesheet" type="text/css" href="<?php echo ADMIN_ASSETS_URL; ?>/cdns/buttons.dataTables.min.css">
		
    <link rel="stylesheet" href="<?php echo ADMIN_ASSETS_URL; ?>plugins/timepicker/bootstrap-timepicker.min.css">
    <!--Datepicker-->
    <link rel="stylesheet" href="<?php echo ADMIN_ASSETS_URL; ?>/plugins/datepicker/datepicker3.css">

    <link rel="stylesheet" href="<?php echo ADMIN_ASSETS_URL; ?>plugins/select2/select2.min.css">

    <link rel="stylesheet" href="<?php echo ADMIN_ASSETS_URL; ?>plugins/colorpicker/bootstrap-colorpicker.min.css">

    <link rel="stylesheet" href="<?php echo ADMIN_ASSETS_URL; ?>plugins/datetimepicker/datetimepicker.css">
    <link rel="stylesheet" href="<?php echo ADMIN_ASSETS_URL; ?>css/AdminLTE.min.css">

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
    <style>
      .approve{
        cursor: pointer;
        font-size: 28px;
        color: lightseagreen;
      }

      .disapprove{
        cursor: pointer;
        font-size: 28px;
        color: lightcoral;
      }


      .loading__wrapper{position: fixed;;top: 0; left: 0;width: 100%; height: 100%;z-index: 9999999; background-color: rgba(37, 56, 88,0.7)}
      .loading__wrapper  svg {

        position: absolute;
        top: 50%;
        left: 50%;
        -webkit-transform: translate(-50%, -50%);
        transform: translate(-50%, -50%);
        width: 60px;
        height: 60px;
      } 
    </style>
    <style>
      .shubhangi { 
        white-space: pre-wrap;      /* CSS3 */   
        white-space: -moz-pre-wrap; /* Firefox */    
        white-space: -pre-wrap;     /* Opera <7 */   
        white-space: -o-pre-wrap;   /* Opera 7 */    
        word-wrap: break-word;      /* IE */
        width: 45%;

        word-wrap: break-word;
        word-break: break-all;
      }
      table.dataTable tbody tr td {
      }
    </style>
  </head>
  <body class="hold-transition skin-blue sidebar-mini">
    <div class="wrapper">
      <?php include_once 'js_constant.php'; ?>
      <?php include_once 'top_nav.php'; ?>
      <?php include_once 'menu.php'; ?>
      <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
          <h1>
            <?php echo $module_title; ?>

          </h1>
          <ol class="breadcrumb hide" >
            <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Forms</a></li>
            <li class="active">General Elements</li>
          </ol>
        </section>

        <!-- Main content -->
        <section class="content">