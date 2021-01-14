<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
            <?   
  if($this->asset->get_title())
      echo $this->asset->get_title() . "\n";
  else
      echo '<title>Сервис</title>';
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

    <body class="authentication-bg">
        <div class="account-pages mt-5 mb-5">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-8 col-lg-6 col-xl-5">
                        <div class="card">
                            <div class="card-body p-4">
                                <div class="text-center mb-4">
                                    <h4 class="text-uppercase mt-0">Авторизация</h4>
                                </div>

                              <div class="col-12">
                                  <?if(!empty($mess)){?>
                                    <div class="alert alert-<?=$mess['type'];?>"><?=$mess['text'];?></div>
                                  <?}?>
                              </div>                                

                                <form id="login" name="" action="" method="post" enctype="multipart/form-data">

                                    <div class="form-group mb-3">
                                        <label for="login">Логин</label>
                                        <input class="form-control" type="text" id="login" name="login" required="" placeholder="Логин">
                                    </div>

                                    <div class="form-group mb-3">
                                        <label for="password">Пароль</label>
                                        <input class="form-control" type="password" name="password" required="" id="password" placeholder="******">
                                    </div>

                                    <div class="form-group mb-3">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input" id="checkbox-signin" name="remember" checked>
                                            <label class="custom-control-label" for="checkbox-signin">Remember me</label>
                                        </div>
                                    </div>

                                    <div class="form-group mb-0 text-center">
                                        <button class="btn btn-primary btn-block" type="submit" name="send-login" value="1">Войти</button>
                                    </div>

                                </form>

                            </div> <!-- end card-body -->
                        </div>
                        <!-- end card -->

                        <!-- <div class="row mt-3">
                            <div class="col-12 text-center">
                                <p> <a href="pages-recoverpw.html" class="text-muted ml-1"><i class="fa fa-lock mr-1"></i>Забыли пароль?</a></p>
                                <p class="text-muted">Нет доступа? <a href="/register" class="text-dark ml-1"><b>Зарегестрироваться</b></a></p>
                            </div> 
                        </div> -->
                        <!-- end row -->

                    </div> <!-- end col -->
                </div>
                <!-- end row -->
            </div>
            <!-- end container -->
        </div>
        <!-- end page -->


        <!-- Vendor js -->
        <?php echo get_js('vendor.min'); ?>

        <!-- App js -->
        <?php echo get_js('app.min'); ?>

    </body>
</html>
