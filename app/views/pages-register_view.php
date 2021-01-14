<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <title>Log in | Adminto - Responsive Bootstrap 4 Admin Dashboard</title>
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
                                    <h4 class="text-uppercase mt-0">регистраиця</h4>
                                </div>

                              <div class="col-12">
                                  <?if(!empty($mess)){?>
                                    <div class="alert alert-<?=$mess['type'];?>"><?=$mess['text'];?></div>
                                  <?}?>
                              </div>        

                                <form name="" action="" method="post" enctype="multipart/form-data">

                                    <div class="form-group">
                                        <label for="fullname">Имя</label>
                                        <input class="form-control" type="text" id="fullname" placeholder="Имя" name="name" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="emailaddress">Логин</label>
                                        <input class="form-control" type="text" id="emailaddress" name="login" required placeholder="логин">
                                    </div>
                                    <div class="form-group">
                                        <label for="password">Пароль</label>
                                        <input class="form-control" type="password" name="password" required id="password" placeholder="Пароль">
                                    </div>
                                    <div class="form-group">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" name="agree" class="custom-control-input" id="checkbox-signup">
                                            <label class="custom-control-label" for="checkbox-signup">Я принимаю <a href="javascript: void(0);" class="text-dark">условия использования</a></label>
                                        </div>
                                    </div>
                                    <div class="form-group mb-0 text-center">
                                        <button class="btn btn-primary btn-block" type="submit"  name="send-register" value="1">Зарегистрироваться</button>
                                    </div>

                                </form>

                            </div> <!-- end card-body -->
                        </div>
                        <!-- end card -->

                        <div class="row mt-3">
                            <div class="col-12 text-center">
                                <p class="text-muted">Уже зарегестрированы?  <a href="/login" class="text-dark ml-1">Войти</a></p>
                            </div> <!-- end col -->
                        </div>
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
