<?php $this->load->view('layouts/header_view'); ?>
   <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="page-title-box d-flex align-items-center justify-content-between">
              <h4 class="page-title">Контрагенты</h4>
              <div class="page-title-right">
                <button
                        type="button"
                        class="btn btn-primary waves-effect width-md waves-light"
                        data-toggle="modal"
                        data-target=".add-kontragent-modal"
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
          <? if(!empty($kontragents)){
            foreach($kontragents as $kontragent){
              // debug($kontragent);
              ?>                    
          <div class="col-xl-3">
            <div class="card-box">
              <div class="d-flex justify-content-end align-items-center pb-1">
                <i class="fas fa-edit mr-1 edit-kontragent" data-toggle="modal" data-target=".edit-kontragent-modal"  data-data='<?=json_encode($kontragent);?>'></i>
                <i class=" fas fa-trash-alt"  data-id="<?=$kontragent->id;?>"></i>
              </div>

              <div class="d-flex justify-content-between align-items-center">
                <h4 class="header-title mt-0 mb-0"><a href="/kontragent-page/<?=$kontragent->id;?>"><?=$kontragent->name;?></a></h4>
              </div>
              <br>
              <div>
                <div>Сделки:</div>
                <span class="text-dark font-weight-bold"><?=$kontragent->deal_count;?></span>
              </div>
              <br>
              <div>
                <div>Транзакции:</div>
                <div class="text-dark font-weight-bold">Вход - <?=$kontragent->transin_count;?></div>
                <div class="text-dark font-weight-bold">Выход - <?=$kontragent->transout_count;?></div>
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

<!-- ADD KONTRAGENT MODAL/FORM -->
<? include 'modals/add-kontragent-modal.php';?>
<!-- EDIT KONTRAGENT MODAL/FORM -->
<? include 'modals/edit-kontragent-modal.php';?>



<?php echo get_js('vendor.min'); ?>
<?php echo get_js('libs/jquery-knob/jquery.knob.min'); ?>
<?php echo get_js('libs/dropify/dropify.min'); ?>
<?php echo get_js('pages/form-fileupload.init'); ?>
<?php echo get_js('script'); ?>


<?php $this->load->view('layouts/footer_view'); ?>