<?php $this->load->view('layouts/header_view'); ?>


      <div class="container-fluid">
        <div class="row">

          <div class="col-12">
              <?if(!empty($mess)){?>
                <div class="alert alert-<?=$mess['type'];?>"><?=$mess['text'];?></div>
              <?}?>
          </div>

          <div class="col-12">
            <div class="page-title-box d-flex align-items-center justify-content-between">
              <h4 class="page-title"><?=$company->name;?></h4>
              <div class="page-title-right">
                <button
                        type="button"
                        class="btn btn-primary waves-effect width-md waves-light edit-company-indetail"
                        data-toggle="modal"
                        data-target=".edit-company-modal"
                        data-data='<?=json_encode($company);?>'
                >Редактировать
                </button>
              </div>
            </div>
          </div>
          <div class="col-xl-6">
            <div class="card-box h-100">
              <h4 class="header-title pb-3">Юридическая информация</h4>
              <div class="mb-3">ИНН: <?=$company->inn;?></div>
              <div class="mb-3">КПП: <?=$company->kpp;?></div>
              <div class="mb-3">ОГРН: <?=$company->ogrn;?></div>
              <!-- <div class="mb-3">Расчётный счёт: <?//=$company->payment_account;?></div> -->
              <div class="mb-3">Комментарий: <?=$company->comment;?></div>
            </div>
          </div>
          <div class="col-xl-6">
            <div class="card-box h-100">
              <h4 class="header-title pb-3">Документы</h4>
              <div class="row pt-2">
                <? if(!empty($company_docs)){
                    foreach($company_docs as $doc){ ?>
                      <div class="col-sm-3 mb-2 mb-md-0 text-center document-block">
                        <div class="document-block-icon-wrap">
                          <a href="<?=$doc->path;?>"><i class="far fa-file-pdf fa-4x d-block"></i></a>
                          <i class="fas fa-trash-alt document-block-close" data-id="<?=$doc->id;?>"></i>
                        </div>
                        <div class="pt-1 document-block-title"><?=$doc->name;?></div>
                      </div>
                    <?}
                }?>
              </div>
            </div>
          </div>
          <div class="col-12">
            <div class="page-title-box d-flex align-items-center justify-content-between">
              <h5 class="page-title">Список сделок</h5>
            </div>
            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-body">
                    <div class="table-responsive">
                      <table class="table table-centered mb-0 table-editable-deals1">
                        <thead>
                        <tr>
                          <th>#</th>
                          <th>Дата</th>
                          <th>Клиент</th>
                          <th>Контрагент</th>
                          <th>Сумма</th>
                          <th>Документы на вход\выход</th>
                        </tr>
                        </thead>
                        <tbody>
                        <? if(!empty($company_deals)){
                          foreach($company_deals as $deal){ ?>  
                              <tr>
                                <td><?=$deal->id;?></td>
                                <td><?=$deal->date_create;?></td>
                                <td><?=$deal->client_name;?></td>
                                <td><?=$deal->kontragent_name;?></td>
                                <td><?=$deal->summa;?> р.</td>
                                <td><?=$deal->docs;?></td>
                              </tr>
                            <?}
                        }?>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-12">
            <div class="page-title-box d-flex align-items-center justify-content-between">
              <h5 class="page-title">Список транзакций</h5>
            </div>
            <ul class="nav nav-tabs transactions-tabs nav-justified border-0">
              <li class="nav-item">
                <a href="#home4" data-toggle="tab" aria-expanded="false"
                   class="nav-link border-right-0 active border-right-radius-0">
                  <span class="d-block d-sm-none"><i class="fas fa-home"></i></span>
                  <span class="d-none d-sm-block">Транзакции вход</span>
                </a>
              </li>
              <li class="nav-item">
                <a href="#profile4" data-toggle="tab" aria-expanded="true" class="nav-link border-left-radius-0">
                  <span class="d-block d-sm-none"><i class="far fa-user"></i></span>
                  <span class="d-none d-sm-block">Транзакции выход</span>
                </a>
              </li>
            </ul>
            <div class="tab-content border-0 p-0">
              <!-- INPUT -->
              <div role="tabpanel" class="tab-pane fade active show" id="home4">
                <br>
                <div class="row">
                  <div class="col-12">
                    <div class="card">
                      <div class="card-body">
                        <div class="table-responsive">
                          <table class="table table-centered mb-0 table-editable">
                            <thead>
                            <tr>
                              <th>#</th>
                              <th>Дата проведения</th>
                              <th>Клиент</th>
                              <th>Компания</th>
                              <th>Контрагент</th>
                              <th>Сделка</th>
                              <th>Основание (документ)</th>
                              <th>Сумма</th>
                              <th>Комиссия</th>
                              <th>Комментарий</th>
                            </tr>
                            </thead>

                            <tbody>
                    <? if(!empty($company_transactions)){
                      foreach($company_transactions as $trans){
                        if($trans->type == 'input'){?>
                            <tr>
                              <td><?=$trans->id;?></td>
                              <td><?=$trans->event_date;?></td>
                              <td><?=$trans->client_name;?></td>
                              <td><?=$trans->company_name;?></td>
                              <td><?=$trans->kontragent_name;?></td>
                              <td><?=$trans->deal_name;?></td>
                              <td><?=$trans->trans_doc;?></td>
                              <td><?=$trans->summa;?> р.</td>
                              <td><?=$trans->komissia;?> р.</td>
                              <td><?=$trans->commentari;?></td>
                            </tr>
                           <?}
                            }
                          }?>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <!-- OUTPUT -->
              <div role="tabpanel" class="tab-pane fade" id="profile4">
                <br>
                <div class="row">
                  <div class="col-12">
                    <div class="card">
                      <div class="card-body">
                        <div class="table-responsive">
                          <table class="table table-centered mb-0 table-editable">
                            <thead>
                            <tr>
                              <th>#</th>
                              <th>Дата проведения</th>
                              <th>Клиент</th>
                              <th>Компания</th>
                              <th>Контрагент</th>
                              <th>Сделка</th>
                              <th>Основание (документ)</th>
                              <th>Сумма</th>
                              <th>Комиссия</th>
                              <th>Комментарий</th>
                            </tr>
                            </thead>

                            <tbody>
                            <? if(!empty($company_transactions)){
                      foreach($company_transactions as $trans){
                        if($trans->type == 'output'){?>
                            <tr>
                              <td><?=$trans->id;?></td>
                              <td><?=$trans->event_date;?></td>
                              <td><?=$trans->client_name;?></td>
                              <td><?=$trans->company_name;?></td>
                              <td><?=$trans->kontragent_name;?></td>
                              <td><?=$trans->deal_name;?></td>
                              <td><?=$trans->trans_doc;?></td>
                              <td><?=$trans->summa;?> р.</td>
                              <td><?=$trans->komissia;?> р.</td>
                              <td><?=$trans->commentari;?></td>
                            </tr>
                           <?}
                            }
                          }?>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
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


  <select id="client" name="client" id="" class="d-none">
    <? if(!empty($clients)){
      $clients1 = [];
      array_walk($clients, function($item) use(&$clients1){ $clients1[$item->id] = $item->name;});
      echo json_encode($clients1);
    }?>
  </select>

  <select id="kontragent" name="kontragent" id="" class="d-none">
    <? if(!empty($kontragents)){
      $kontragents1 = [];
      array_walk($kontragents, function($item) use(&$kontragents1){ $kontragents1[$item->id] = $item->name;});
      echo json_encode($kontragents1);
    }?>  
  </select>

<!-- EDIT company MODAL/FORM -->
<? include 'modals/edit-company-modal.php';?>

<?php echo get_js('vendor.min'); ?>
<?php echo get_js('libs/jquery-tabledit/jquery.tabledit.min'); ?>
<?php echo get_js('pages/tabledit.init'); ?>
<?php echo get_js('libs/jquery-knob/jquery.knob.min'); ?>
<?php echo get_js('libs/dropify/dropify.min'); ?>
<?php echo get_js('pages/form-fileupload.init'); ?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css" rel="stylesheet" />
<!-- <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script> -->
<script src="/public/js/libs/select2/select2.js"></script>
<script src="/public/js/libs/jquery.inputmask.js"></script>
<?php echo get_js('script'); ?>

<?php $this->load->view('layouts/footer_view'); ?>