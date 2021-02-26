<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />

    <?   
  if($this->asset->get_title())
      echo $this->asset->get_title() . "\n";
  else
      echo '<title>Контрол</title>';
    if($this->asset->get_meta()) {
      foreach($this->asset->get_meta() as $meta_tag) {
        echo $meta_tag . "\n";
      }
    }
    // Favicon
    if($this->asset->get_favicon())
      echo $this->asset->get_favicon() . "\n";
      ?>        
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta content="A fully featured admin theme which can be used to build CRM, CMS, etc." name="description" />
  <meta content="Coderthemes" name="author" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <!-- App favicon -->
  <link rel="shortcut icon" href="<?php echo BASE_DIR; ?>/public/images/favicon.ico">

  <!-- Bootstrap Css -->
  <?php echo get_css('bootstrap.min'); ?>
  <!-- Icons Css -->
  <?php echo get_css('icons.min'); ?>
  <!-- App Css-->
  <?php echo get_css('app.min'); ?>
  <?php echo get_css('libs/dropify/dropify.min'); ?>

</head>

<body data-layout="horizontal" data-topbar="dark">

<!-- Begin page -->
<div id="wrapper">

  <!-- Navigation Bar-->
  <header id="topnav">

      <div class="topbar-menu pt-2 pb-2">
          <div class="container-fluid d-flex align-items-center justify-content-between">
              <div id="navigation">
                  <!-- Navigation Menu-->
                  <ul class="navigation-menu">

                      <li class="has-submenu">
                          <a href="/">Главная</a>
                      </li>

                      <!-- <li class="has-submenu">
                          <a href="/deals">Сделки</a>
                      </li> -->

                      <li class="has-submenu">
                          <a href="/transactions">Транзакции</a>
                      </li>
                      <? if($this->session->get('logined')->role == 'admin'){?>
                      <li class="has-submenu">
                          <a href="/clients">Клиенты</a>
                      </li>
                      <?}?>
                      <li class="has-submenu">
                          <a href="/clients-company">Компании клиентов</a>
                      </li>                      
                      <li class="has-submenu">
                          <a href="/company">Компании</a>
                      </li>
                      <li class="has-submenu">
                          <a href="/kontragenty">Контрагенты</a>
                      </li>

                      <li class="has-submenu">
                          <a href="/documents">Документы</a>
                      </li>

                      <li class="has-submenu">
                          <a href="/dogovor">Договора</a>
                      </li>
                      <? if($this->session->get('logined')->role == 'admin'){?>
                      <li class="has-submenu">
                          <a href="/users">Пользователи</a>
                      </li>
                      <?}?>
                  </ul>
                  <!-- End navigation menu -->

                  <div class="clearfix"></div>
              </div>
              <ul class="list-unstyled topnav-menu float-right mb-0 d-flex d-lg-block align-items-center justify-content-between">
                  <li class="dropdown notification-list">
                      <!-- Mobile menu toggle-->
                      <a class="navbar-toggle nav-link">
                          <div class="lines">
                              <span></span>
                              <span></span>
                              <span></span>
                          </div>
                      </a>
                      <!-- End mobile menu toggle-->
                  </li>
                  <li class="dropdown notification-list">
                      <a class="nav-link dropdown-toggle nav-user mr-0 waves-effect" data-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                          <!-- <img src="assets/images/users/user-1.jpg" alt="user-image" class="rounded-circle"> -->
                          <span class="pro-user-name ml-1">
                              <?=$this->session->get('logined')->login;?> <i class="mdi mdi-chevron-down"></i>
                          </span>
                      </a>
                      <div class="dropdown-menu dropdown-menu-right profile-dropdown ">


                          <!-- item-->
                          <a href="/logout" class="dropdown-item notify-item">
                              <i class="fe-log-out"></i>
                              <span>Выход</span>
                          </a>

                      </div>
                  </li>
              </ul>
          </div>
      </div>

  </header>
  <!-- End Navigation Bar-->


  <!-- ============================================================== -->
  <!-- Start Page Content here -->
  <!-- ============================================================== -->

  <div class="content-page">
    <div class="content">