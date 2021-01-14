<?php $this->load->view('layouts/header_view'); ?>

      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="page-title-box d-flex align-items-center justify-content-between">
              <h4 class="page-title">Компании</h4>
              <div class="page-title-right">
                <button
                        type="button"
                        class="btn btn-primary waves-effect width-md waves-light"
                        data-toggle="modal"
                        data-target=".add-company-modal"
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
          <? if(!empty($companies)){
            foreach($companies as $company){
              // var_dump($company);
              ?>
              <div class="col-xl-3">
                <div class="card-box">
                  <div class="d-flex justify-content-end align-items-center pb-1">
                    <i class="fas fa-edit mr-1 edit-company" data-toggle="modal" data-target=".edit-company-modal" data-data='<?=json_encode($company);?>'></i>
                    <i class=" fas fa-trash-alt"  data-id="<?=$company->id;?>"></i>
                  </div>

                  <div class="d-flex justify-content-between align-items-center">
                    <h4 class="header-title mt-0 mb-0"><a href="/company-page/<?=$company->id;?>"><?=$company->name;?></a></h4>
                  </div>
                  <br>
                  <div>
                    <div>Сделки:</div>
                    <span class="text-dark font-weight-bold"><?=$company->deal_count;?></span>
                  </div>
                  <br>
                  <div>
                    <div>Транзакции:</div>
                    <div class="text-dark font-weight-bold">Вход - <?=$company->transin_count;?></div>
                    <div class="text-dark font-weight-bold">Выход - <?=$company->transout_count;?></div>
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

<!-- ADD COMPANY MODAL/FORM -->
<? include 'modals/add-company-modal.php';?>
<!-- EDIT COMPANY MODAL/FORM -->
<? include 'modals/edit-company-modal.php';?>


<?php echo get_js('vendor.min'); ?>
<?php echo get_js('libs/jquery-knob/jquery.knob.min'); ?>
<?php echo get_js('libs/dropify/dropify.min'); ?>
<?php echo get_js('pages/form-fileupload.init'); ?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css" rel="stylesheet" />
<!-- <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script> -->
<script src="/public/js/libs/select2/select2.js"></script>
<script src="/public/js/libs/jquery.inputmask.js"></script>
<?php echo get_js('script'); ?>

<?php $this->load->view('layouts/footer_view'); ?>