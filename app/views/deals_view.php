<?php $this->load->view('layouts/header_view'); ?>


      <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-flex align-items-center justify-content-between">
                    <h4 class="page-title">Сделки</h4>
                    <div class="page-title-right">
                        <button
                                type="button"
                                class="btn btn-primary waves-effect width-md waves-light"
                                data-toggle="modal"
                                data-target=".add-deal-modal"
                        >Добавить</button>
                    </div>

                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="row">
          <div class="col-12">
              <?if(!empty($mess)){?>
                <div class="alert alert-<?=$mess['type'];?>"><?=$mess['text'];?></div>
              <?}?>
          </div>
          <? if(!empty($deals)){
            foreach($deals as $deal){
              // var_dump(json_encode($deal));
              ?>
          <div class="col-xl-4">
            <div class="card-box">
              <div class="d-flex justify-content-end align-items-center pb-1">
                <i class="fas fa-edit mr-1 edit-deal" data-toggle="modal" data-target=".edit-deal-modal" data-data='<?=json_encode($deal);?>'></i>
                <i class="fas fa-trash-alt" data-id="<?=$deal->id;?>"></i>
              </div>

              <div class="d-flex justify-content-between align-items-center">
                <h4 class="header-title mt-0 mb-0"><?=$deal->deal_name;?></h4>
                <span class="card-date"><?=$deal->date_create;?></span>
              </div>
              <br>
              <!-- <div>
                <div>Клиент</div>
                <div class="text-dark font-weight-bold"><?=$deal->client_name;?></div>
              </div> -->
              <div>
                <div>Компания клиента</div>
                <div class="text-dark font-weight-bold"><?=$deal->clients_company_name;?></div>
              </div>
              <br>
              <div>
                <div>Компания</div>
                <div class="text-dark font-weight-bold"><?=$deal->company_name;?></div>
              </div>
              <br>
              <div>
                <div>Контрагент</div>
                <div class="text-dark font-weight-bold"><?=$deal->kontragent_name;?></div>
              </div>
              <br>
              <div>
                <div>Сумма</div>
                <div class="text-dark font-weight-bold"><?=$deal->summa;?></div>
              </div>
              <br>
              <div>
                <div>Комиссия</div>
                <div class="text-dark font-weight-bold"><?=$deal->komissia;?></div>
              </div>
              <br>
              <div>
                <div>Документы сделки</div>
                <div class="text-dark font-weight-bold"><?=$deal->doc_name;?></div>
                <br>
                <div>
                  <a href="/deal-page/<?=$deal->id;?>" type="button"
                     class="btn btn-block btn--md btn-primary waves-effect waves-light">Перейти
                  </a>
                </div>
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

<!-- ADD DEAL MODAL/FORM -->
<? include 'modals/add-deal-modal.php';?>
<!-- EDIT DEAL MODAL/FORM -->
<? include 'modals/edit-deal-modal.php';?>

<?php echo get_js('vendor.min'); ?>
<?php echo get_js('libs/jquery-knob/jquery.knob.min'); ?>
<?php echo get_js('libs/dropify/dropify.min'); ?>
<?php echo get_js('pages/form-fileupload.init'); ?>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css" rel="stylesheet" />
<!-- <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script> -->
<script src="/public/js/libs/select2/select2.js"></script>
<?php echo get_js('script'); ?>


<?php $this->load->view('layouts/footer_view'); ?>