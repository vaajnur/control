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
              <? //var_dump($deal);?>
              <h4 class="page-title"><?=$deal->deal_name;?></h4>
              <div class="page-title-right">
                <button
                        type="button"
                        class="btn btn-primary waves-effect width-md waves-light edit-deal-indetail"
                        data-toggle="modal"
                        data-target=".edit-deal-modal"
                        data-data='<?=json_encode($deal);?>'
                >Редактировать
                </button>
              </div>
            </div>
          </div>
          <div class="col-xl-6">
            <div class="card-box">
              <div class="d-flex justify-content-between mb-3">
                <div>Клиент</div>
                <div class="text-dark font-weight-bold"><?=$deal->client_name;?></div>
              </div>
              <div class="d-flex justify-content-between mb-3">
                <div>Компания клиента</div>
                <div class="text-dark font-weight-bold"><?=$deal->clients_company_name;?></div>
              </div>
              <div class="d-flex justify-content-between mb-3">
                <div>Компания</div>
                <div class="text-dark font-weight-bold"><?=$deal->company_name;?></div>
              </div>
              <div class="d-flex justify-content-between mb-3">
                <div>Контрагент</div>
                <div class="text-dark font-weight-bold"><?=$deal->kontragent_name;?></div>
              </div>
              <div class="d-flex justify-content-between mb-3">
                <div>Сумма сделки \ Остаток</div>
                <div class="text-dark font-weight-bold"><?=$deal->summa;?> р.\ Остаток</div>
              </div>
              <div class="d-flex justify-content-between mb-3">
                <div>Комиссия по умолчанию</div>
                <div class="text-dark font-weight-bold"><?=$deal->komissia;?> %</div>
              </div>
              <div class="d-flex justify-content-between">
                <div>Выдача</div>
                <div class="text-dark font-weight-bold"> \ XXXXXX р.</div>
              </div>
            </div>
          </div>
          <div class="col-xl-6">
            <div class="card-box">
              <h4 class="header-title pb-3">Документы</h4>
              <ul class="nav nav-tabs nav-justified border-0">
                <li class="nav-item">
                  <a href="#tab-1" data-toggle="tab" aria-expanded="false"
                     class="nav-link border-right-0 active border-right-radius-0">
                    <span class="d-block d-sm-none">
                      <i class="fas fa-home"></i>
                    </span>
                    <span class="d-none d-sm-block">На вход</span>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="#tab-2" data-toggle="tab" aria-expanded="true" class="nav-link border-left-radius-0">
                    <span class="d-block d-sm-none">
                      <i class="far fa-user"></i>
                    </span>
                    <span class="d-none d-sm-block">На выход</span>
                  </a>
                </li>
              </ul>
              <div class="tab-content border-0 p-0 pt-3 pb-1">
                <!-- DOCUMENTS INPUT - 1 -->
                <div role="tabpanel" class="tab-pane fade active show" id="tab-1">
                  <div class="row">
                    <? if(!empty($deal_docs)){
                      foreach($deal_docs as $doc){
                        if($doc->type == 'input'){?>
                        
                      <div class="col-sm-3 mb-2 mb-md-0 text-center document-block">
                        <div class="document-block-icon-wrap">
                          <i class="far fa-file-pdf fa-4x d-block"></i>
                          <i class="fas fa-trash-alt document-block-close"  data-id="<?=$doc->id;?>"></i>
                        </div>
                        <div class="pt-1 document-block-title"><a target="_blank" href="<? echo($doc->path);?>"><? echo($doc->name);?></a></div>
                      </div>

                      <?}
                      }
                    }?>
                  </div>
                </div>
                <!-- DOCUMENTS OUT 2 -->
                <div role="tabpanel" class="tab-pane fade" id="tab-2">
                  <div class="row">
                    <? if(!empty($deal_docs)){
                      foreach($deal_docs as $doc){
                        if($doc->type == 'output'){?> 
                      <div class="col-sm-3 mb-2 mb-md-0 text-center document-block">
                        <div class="document-block-icon-wrap">
                          <i class="far fa-file-pdf fa-4x d-block"></i>
                          <i class="fas fa-trash-alt document-block-close"  data-id="<?=$doc->id;?>"></i>
                        </div>
                        <div class="pt-1 document-block-title"><a target="_blank" href="<? echo($doc->path);?>"><? echo($doc->name);?></a></div>
                      </div>

                      <?}
                      }
                    }?>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-12">
            <div class="page-title-box d-flex align-items-center justify-content-between">
              <h5 class="page-title">Список транзакций</h5>
              <div class="page-title-right">
                <button
                        type="button"
                        class="btn btn-primary waves-effect width-md waves-light add-trans-indetail"
                        data-toggle="modal"
                        data-target=".add-transaction-modal"
                >Добавить транзакцию
                </button>
              </div>
            </div>
          </div>
          <div class="col-12">
            <ul class="nav nav-tabs transactions-tabs nav-justified border-0">
              <li class="nav-item">
                <a href="#home2" data-toggle="tab" aria-expanded="false"
                   class="nav-link border-right-0 active border-right-radius-0">
                  <span class="d-block d-sm-none"><i class="fas fa-home"></i></span>
                  <span class="d-none d-sm-block">Транзакции вход</span>
                </a>
              </li>
              <li class="nav-item">
                <a href="#profile2" data-toggle="tab" aria-expanded="true" class="nav-link border-left-radius-0">
                  <span class="d-block d-sm-none"><i class="far fa-user"></i></span>
                  <span class="d-none d-sm-block">Транзакции выход</span>
                </a>
              </li>
            </ul>
            <div class="tab-content border-0 p-0">
              <!-- TRANSACTIONS IN -->
              <div role="tabpanel" class="tab-pane fade active show" id="home2">
                <br>
                <div class="row">
                  <div class="col-12">
                    <div class="card">
                      <div class="card-body">
                        <div class="table-responsive">
                          <table class="table table-centered mb-0 table-editable-transaction">
                            <thead>
                            <tr>
                              <th>#</th>
                              <th>Дата проведения</th>
                              <!-- <th>Клиент</th>
                              <th>Компания</th>
                              <th>Контрагент</th> -->
                              <th>Сделка</th>
                              <th>Основание (документ)</th>
                              <th>Сумма</th>
                              <th>Комиссия</th>
                              <th>Комментарий</th>
                            </tr>
                            </thead>

                            <tbody>
                            <? if(!empty($deal_transactions)){
                      foreach($deal_transactions as $trans){
                        if($trans->type == 'input'){?>
                            <tr>
                              <td><?=$trans->id;?></td>
                              <td><?=$trans->event_date;?></td>
                              <!-- <td><?=$trans->client_name;?></td>
                              <td><?=$trans->company_name;?></td>
                              <td><?=$trans->kontragent_name;?></td> -->
                              <td><?=$trans->deal_name;?></td>
                              <td><?=$trans->document;?></td>
                              <td><?=$trans->summa;?> р.</td>
                              <td><?=$trans->komissia;?> %</td>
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
              <!-- TRANSACTIONS OUT -->
              <div role="tabpanel" class="tab-pane fade" id="profile2">
                <br>
                <div class="row">
                  <div class="col-12">
                    <div class="card">
                      <div class="card-body">
                        <div class="table-responsive">
                          <table class="table table-centered mb-0 table-editable-transaction">
                            <thead>
                            <tr>
                              <th>#</th>
                              <th>Дата проведения</th>
                              <!-- <th>Клиент</th>
                              <th>Компания</th>
                              <th>Контрагент</th> -->
                              <th>Сделка</th>
                              <th>Основание (документ)</th>
                              <th>Сумма</th>
                              <th>Курс</th>
                              <th>Комментарий</th>
                            </tr>
                            </thead>

                            <tbody>
                            <? if(!empty($deal_transactions)){
                      foreach($deal_transactions as $trans){
                        if($trans->type == 'output'){?>
                            <tr>
                              <td><?=$trans->id;?></td>
                              <td><?=$trans->event_date;?></td>
                              <!-- <td><?=$trans->client_name;?></td>
                              <td><?=$trans->company_name;?></td>
                              <td><?=$trans->kontragent_name;?></td> -->
                              <td><?=$trans->deal_name;?></td>
                              <td><?=$trans->document;?></td>
                              <td><?=$trans->summa;?> р.</td>
                              <td><?=$trans->course;?></td>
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
    <!-- Footer Start -->
    <footer class="footer">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6">
                   2016 - 2020 &copy;
                </div>
    <!--            <div class="col-md-6">-->
    <!--                <div class="text-md-right footer-links d-none d-sm-block">-->
    <!--                    <a href="javascript:void(0);">About Us</a>-->
    <!--                    <a href="javascript:void(0);">Help</a>-->
    <!--                    <a href="javascript:void(0);">Contact Us</a>-->
    <!--                </div>-->
    <!--            </div>-->
            </div>
        </div>
    </footer>
    <!-- end Footer -->

  </div>
</div>

  <select id="deals" name="deals" id="" class="d-none">
    <? if(!empty($deals)){
      $deals1 = [];
      array_walk($deals, function($item) use(&$deals1){ $deals1[$item->id] = $item->name;});
      echo json_encode($deals1);
    }?>
  </select>

  <!-- <select id="client" name="client" id="" class="d-none">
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

  <select id="kontragent" name="kontragent" id="" class="d-none">
    <? if(!empty($kontragents)){
      $kontragents1 = [];
      array_walk($kontragents, function($item) use(&$kontragents1){ $kontragents1[$item->id] = $item->name;});
      echo json_encode($kontragents1);
    }?>  
  </select> -->


<!-- ADD DEAL MODAL/FORM -->
<? //include 'modals/add-deal-modal.php';?>
<? include 'modals/add-transaction-modal.php';?>
<!-- EDIT DEAL MODAL/FORM -->
<? include 'modals/edit-deal-modal.php';?>


<?php echo get_js('vendor.min'); ?>
<?php echo get_js('libs/jquery-tabledit/jquery.tabledit.min'); ?>
<?php echo get_js('pages/tabledit.init'); ?>
<?php echo get_js('libs/dropify/dropify.min'); ?>
<?php echo get_js('pages/form-fileupload.init'); ?>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css" rel="stylesheet" />
<!-- <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script> -->
<script src="/public/js/libs/select2/select2.js"></script>
<?php echo get_js('script'); ?>

<?php $this->load->view('layouts/footer_view'); ?>