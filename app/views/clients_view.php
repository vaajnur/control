<?php $this->load->view('layouts/header_view'); ?>

      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="page-title-box d-flex align-items-center justify-content-between">
              <h4 class="page-title">Клиенты</h4>
              <div class="page-title-right">
                <button
                        type="button"
                        class="btn btn-primary waves-effect width-md waves-light"
                        data-toggle="modal"
                        data-target=".add-client-modal"
                >Добавить
                </button>
              </div>

            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-12">
              <?if(!empty($mess)){?>
                <div class="alert alert-<?=$mess['type'];?>"><?=$mess['text'];?></div>
              <?}?>
          </div>
          <? if(!empty($clients)){
            foreach($clients as $client){
              // var_dump($client);
              ?>
              <div class="col-xl-3">
                <div class="card-box">
                  <div class="d-flex justify-content-end align-items-center pb-1">
                    <i class="fas fa-edit mr-1 edit-client" data-toggle="modal" data-target=".edit-client-modal"  data-data='<?=json_encode($client);?>'></i>
                    <i class="fas fa-trash-alt" data-id="<?=$client->id;?>"></i>
                  </div>

                  <div class="d-flex justify-content-between align-items-center">
                    <h4 class="header-title mt-0 mb-0"><?=$client->name;?></h4>
                  </div>
                  <br>
                  <div>
                    <span>Сделки:</span>
                    <span class="text-dark font-weight-bold"><?=$client->deal_count;?></span>
                  </div>
                </div>
              </div>
              <?}
          }?>
        </div>
      </div>
    </div>
    <footer class="footer">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-6">
            2016 - 2020 &copy;
          </div>
        </div>
      </div>
    </footer>
  </div>
</div>

<!-- ADD CLIENT MODAL/FORM -->
<div class="modal fade bd-example-modal-sm add-client-modal"
     tabindex="-1"
     role="dialog"
     aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content p-4">
      <div class="float-right">
        <button type="button"
                class="close"
                data-dismiss="modal"
                aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <h2 class="text-center">Добавить клиента</h2>
      <br>
      <form id="add-сlient-form" name="" action="" method="post" enctype="multipart/form-data">
        <div class="form-row">
          <div class="form-group col-12">
            <label for="name" class="col-form-label">Клиент</label>
            <input type="text" class="form-control" name="name" id="name" placeholder="Имя клиента" data-parsley-error-message="Введите имя клиента." required>
          </div>
        </div>
        <button type="submit" name="send-new-client" value="1" class="btn btn-block btn--md btn-primary waves-effect waves-light">Добавить клиента
        </button>
      </form>
    </div>
  </div>
</div>
<!-- EDIT CLIENT MODAL/FORM -->
<div class="modal fade bd-example-modal-sm edit-client-modal modal-edit"
     tabindex="-1"
     role="dialog"
     aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content p-4">
      <div class="float-right">
        <button type="button"
                class="close"
                data-dismiss="modal"
                aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <h2 class="text-center">Редактировать клиента</h2>
      <br>
      <form id="edit-сlient-form" name="" action="" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id" value="">
        <div class="form-row">
          <div class="form-group col-12">
            <label for="name1" class="col-form-label">Клиент</label>
            <input type="text" class="form-control" name="name" id="name1" placeholder="Имя клиента" data-parsley-error-message="Введите имя клиента." required>
          </div>
        </div>
        <button type="submit" name="edit-client" value="1" class="btn btn-block btn--md btn-primary waves-effect waves-light">Сохранить</button>
        <button type="submit" name="delete-client" value="1" class="btn btn-block btn--md btn-danger waves-effect waves-light">Удалить</button>
      </form>
    </div>
  </div>
</div>

<?php echo get_js('vendor.min'); ?>
<?php echo get_js('libs/jquery-knob/jquery.knob.min'); ?>
<?php echo get_js('libs/dropify/dropify.min'); ?>
<?php echo get_js('pages/form-fileupload.init'); ?>
<?php echo get_js('script'); ?>


<?php $this->load->view('layouts/footer_view'); ?>