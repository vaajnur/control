<?php $this->load->view('layouts/header_view'); ?>

      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="page-title-box d-flex align-items-center justify-content-between">
              <h4 class="page-title"><?=$kontragent->name;?></h4>
              <div class="page-title-right">
                <button
                        type="button"
                        class="btn btn-primary waves-effect width-md waves-light edit-kontragent-indetail"
                        data-toggle="modal"
                        data-target=".edit-kontragent-modal"
                        data-data='<?=json_encode($kontragent);?>'
                >Редактировать
                </button>
              </div>
            </div>
          </div>
          <div class="col-xl-6">
            <div class="card-box h-100">
              <h4 class="header-title pb-3">Юридическая информация</h4>
              <div class="mb-3">Адрес компании: <?=$kontragent->company_address;?></div>
              <div class="mb-3">Банк продавца: <?=$kontragent->bank;?></div>
              <div class="mb-3">SWIFT код: <?=$kontragent->swift_code;?></div>
              <div class="mb-3">Адрес банка: <?=$kontragent->bank_address;?></div>
              <div class="mb-3">Номер счета: <?=$kontragent->nomer_cheta;?></div>
            </div>
          </div>
          <div class="col-xl-6">
            <div class="card-box h-100">
              <h4 class="header-title pb-3">Документы</h4>
              <div class="row pt-2">

                <? if(!empty($kontragent_docs)){
                    foreach($kontragent_docs as $doc){ ?>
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
              <div class="page-title-right">
                <button
                        type="button"
                        class="btn btn-primary waves-effect width-md waves-light add-deal-indetail"
                        data-toggle="modal"
                        data-target=".add-deal-modal"
                >Добавить сделку
                </button>
              </div>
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
                          <th>Компания</th>
                          <th>Сумма</th>
                          <th>Документы на вход\выход</th>
                        </tr>
                        </thead>
                        <tbody>
                        <? if(!empty($kontragent_deals)){
                          foreach($kontragent_deals as $deal){ ?>  
                              <tr>
                                <td><?=$deal->id;?></td>
                                <td><?=$deal->date_create;?></td>
                                <td><?=$deal->client_name;?></td>
                                <td><?=$deal->company_name;?></td>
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
              <!-- in -->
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
                    <? if(!empty($kontragent_transactions)){
                      foreach($kontragent_transactions as $trans){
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
              <!-- out -->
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
                            <? if(!empty($kontragent_transactions)){
                      foreach($kontragent_transactions as $trans){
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

  <select id="company" name="company" id="" class="d-none">
    <? if(!empty($companies)){
      $companies1 = [];
      array_walk($companies, function($item) use(&$companies1){ $companies1[$item->id] = $item->name;});
      echo json_encode($companies1);
    }?>              
  </select>

<!-- add deal MODAL/FORM -->
<? include 'modals/add-deal-modal.php';?>
<!-- EDIT kontragent MODAL/FORM -->
<? include 'modals/edit-kontragent-modal.php';?>

<?php echo get_js('vendor.min'); ?>
<?php echo get_js('libs/jquery-tabledit/jquery.tabledit.min'); ?>
<?php echo get_js('pages/tabledit.init'); ?>
<?php echo get_js('libs/jquery-knob/jquery.knob.min'); ?>
<?php echo get_js('libs/dropify/dropify.min'); ?>
<?php echo get_js('pages/form-fileupload.init'); ?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css" rel="stylesheet" />
<!-- <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script> -->
<script src="/public/js/libs/select2/select2.js"></script>


<?php echo get_js('script'); ?>

<?php $this->load->view('layouts/footer_view'); ?>