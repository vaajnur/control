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
              <div class="mb-3">Клиент: <?=$company->client_name;?></div>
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
<!--              <div class="page-title-right">-->
<!--                <button-->
<!--                        type="button"-->
<!--                        class="btn btn-primary waves-effect width-md waves-light"-->
<!--                        data-toggle="modal"-->
<!--                        data-target=".add-deal-modal"-->
<!--                >Добавить сделку-->
<!--                </button>-->
<!--              </div>-->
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

<!--<div class="modal fade bd-example-modal-lg edit-kontragent-modal"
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

      <h2 class="text-center">Редактировать контрагента</h2>
      <br>
      <form id="edit-kontragent-form">
        <div class="form-row">
          <div class="form-group col-md-6">
            <label for="company1" class="col-form-label">Название контрагента</label>
            <input type="text" class="form-control" name="company" id="company1" placeholder='ООО "Название компании"'>
          </div>
          <div class="col-12"><label class="col-form-label">Юридическая информация</label></div>
        </div>
        <div class="form-row">
          <div class="form-group col-md-6">
            <label for="inn1" class="col-form-label">ИНН:</label>
            <input type="number" class="form-control" name="inn" id="inn1" placeholder="631894234507">
          </div>
          <div class="form-group col-md-6">
            <label for="kpp1" class="col-form-label">КПП:</label>
            <input type="number" class="form-control" name="kpp" id="kpp1" placeholder="631153001">
          </div>
        </div>
        <div class="form-row">
          <div class="form-group col-md-6">
            <label for="ogrn1" class="col-form-label">ОГРН:</label>
            <input type="number" class="form-control" name="ogrn" id="ogrn1" placeholder="631894234507">
          </div>
          <div class="form-group col-md-6">
            <label for="checking-account" class="col-form-label">Расчётный счёт:</label>
            <input type="number" class="form-control" name="checking-account" id="checking-account"
                   placeholder="631153001">
          </div>
        </div>

        <div class="form-row">
          <div class="form-group col-12">
            <label class="col-form-label">Добавить документы</label>
            <ul class="nav nav-tabs nav-justified border-0">
              <li class="nav-item">
                <a href="#home3" data-toggle="tab" aria-expanded="false"
                   class="nav-link border-right-0 active border-right-radius-0">
                  <span class="d-block d-sm-none"><i class="fas fa-home"></i></span>
                  <span class="d-none d-sm-block">На вход</span>
                </a>
              </li>
              <li class="nav-item">
                <a href="#profile3" data-toggle="tab" aria-expanded="true" class="nav-link border-left-radius-0">
                  <span class="d-block d-sm-none"><i class="far fa-user"></i></span>
                  <span class="d-none d-sm-block">На выход</span>
                </a>
              </li>
            </ul>
            <div class="tab-content border-0 p-0">
              <div role="tabpanel" class="tab-pane fade active show" id="home3">
                <br>
                <input id="in-enter1" type="file" class="dropify" data-allowed-file-extensions="*"
                       data-max-file-size="5M"/>
                &lt;!&ndash;<div class="row pt-4 pb-4">
                  <div class="col-sm-3 mb-2 mb-md-0 text-center document-block">
                    <div class="document-block-icon-wrap">
                      <i class="far fa-file-pdf fa-4x d-block"></i>
                      <i class="fas fa-trash-alt document-block-close"></i>
                    </div>
                    <div class="pt-1 document-block-title">Регистрация</div>
                  </div>
                  <div class="col-sm-3 mb-2 mb-md-0 text-center document-block">
                    <div class="document-block-icon-wrap">
                      <i class="far fa-file-pdf fa-4x d-block"></i>
                      <i class="fas fa-trash-alt document-block-close"></i>
                    </div>
                    <div class="pt-1 document-block-title">Регистрация</div>
                  </div>
                  <div class="col-sm-3 mb-2 mb-md-0 text-center document-block">
                    <div class="document-block-icon-wrap">
                      <i class="far fa-file-pdf fa-4x d-block"></i>
                      <i class="fas fa-trash-alt document-block-close"></i>
                    </div>
                    <div class="pt-1 document-block-title">Регистрация</div>
                  </div>
                  <div class="col-sm-3 mb-2 mb-md-0 text-center document-block">
                    <div class="document-block-icon-wrap">
                      <i class="far fa-file-pdf fa-4x d-block"></i>
                      <i class="fas fa-trash-alt document-block-close"></i>
                    </div>
                    <div class="pt-1 document-block-title">Регистрация</div>
                  </div>
                </div>
                <div class="form-row">
                  <div class="form-group col-12">
                    <button type="button" class="btn btn-block btn&#45;&#45;md btn-primary waves-effect waves-light">Добавить
                    </button>
                  </div>
                </div>&ndash;&gt;
              </div>
              <div role="tabpanel" class="tab-pane fade" id="profile3">
                <br>
                <input id="in-exit1" type="file" class="dropify" data-allowed-file-extensions="*"
                       data-max-file-size="5M"/>
                &lt;!&ndash;<div class="row pt-4 pb-4">
                  <div class="col-sm-3 mb-2 mb-md-0 text-center document-block">
                    <div class="document-block-icon-wrap">
                      <i class="far fa-file-pdf fa-4x d-block"></i>
                      <i class="fas fa-trash-alt document-block-close"></i>
                    </div>
                    <div class="pt-1 document-block-title">Регистрация</div>
                  </div>
                  <div class="col-sm-3 mb-2 mb-md-0 text-center document-block">
                    <div class="document-block-icon-wrap">
                      <i class="far fa-file-pdf fa-4x d-block"></i>
                      <i class="fas fa-trash-alt document-block-close"></i>
                    </div>
                    <div class="pt-1 document-block-title">Регистрация</div>
                  </div>
                  <div class="col-sm-3 mb-2 mb-md-0 text-center document-block">
                    <div class="document-block-icon-wrap">
                      <i class="far fa-file-pdf fa-4x d-block"></i>
                      <i class="fas fa-trash-alt document-block-close"></i>
                    </div>
                    <div class="pt-1 document-block-title">Регистрация</div>
                  </div>
                  <div class="col-sm-3 mb-2 mb-md-0 text-center document-block">
                    <div class="document-block-icon-wrap">
                      <i class="far fa-file-pdf fa-4x d-block"></i>
                      <i class="fas fa-trash-alt document-block-close"></i>
                    </div>
                    <div class="pt-1 document-block-title">Регистрация</div>
                  </div>
                </div>
                <div class="form-row">
                  <div class="form-group col-12">
                    <button type="button" class="btn btn-block btn&#45;&#45;md btn-primary waves-effect waves-light">Добавить
                    </button>
                  </div>
                </div>&ndash;&gt;
              </div>
            </div>
          </div>
        </div>
        <button type="submit" class="btn btn-block btn&#45;&#45;md btn-primary waves-effect waves-light">Сохранить</button>
        <button type="submit" class="btn btn-block btn&#45;&#45;md btn-danger waves-effect waves-light">Удалить</button>
      </form>
    </div>
  </div>
</div>-->
<!--<div class="modal fade bd-example-modal-lg add-kontragent-modal"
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

      <h2 class="text-center">Добавить контрагента</h2>
      <br>
      <form id="add-kontragent-form">
        <div class="form-row">
          <div class="form-group col-md-6">
            <label for="company" class="col-form-label">Название компании</label>
            <input type="text" class="form-control" name="company" id="company" placeholder='ООО "Название компании"'>
          </div>
          <div class="col-12"><label class="col-form-label">Юридическая информация</label></div>
        </div>
        <div class="form-row">
          <div class="form-group col-md-6">
            <label for="inn" class="col-form-label">ИНН:</label>
            <input type="number" class="form-control" name="inn" id="inn" placeholder="631894234507">
          </div>
          <div class="form-group col-md-6">
            <label for="kpp" class="col-form-label">КПП:</label>
            <input type="number" class="form-control" name="kpp" id="kpp" placeholder="631153001">
          </div>
        </div>
        <div class="form-row">
          <div class="form-group col-md-6">
            <label for="ogrn" class="col-form-label">ОГРН:</label>
            <input type="number" class="form-control" name="ogrn" id="ogrn" placeholder="631894234507">
          </div>
          <div class="form-group col-md-6">
            <label for="checking-account2" class="col-form-label">Расчётный счёт:</label>
            <input type="number" class="form-control" name="checking-account" id="checking-account2"
                   placeholder="631153001">
          </div>
        </div>

        <div class="form-row">
          <div class="form-group col-12">
            <label class="col-form-label">Добавить документы</label>
            <ul class="nav nav-tabs nav-justified border-0">
              <li class="nav-item">
                <a href="#home2" data-toggle="tab" aria-expanded="false"
                   class="nav-link border-right-0 active border-right-radius-0">
                  <span class="d-block d-sm-none"><i class="fas fa-home"></i></span>
                  <span class="d-none d-sm-block">На вход</span>
                </a>
              </li>
              <li class="nav-item">
                <a href="#profile2" data-toggle="tab" aria-expanded="true" class="nav-link border-left-radius-0">
                  <span class="d-block d-sm-none"><i class="far fa-user"></i></span>
                  <span class="d-none d-sm-block">На выход</span>
                </a>
              </li>
            </ul>
            <div class="tab-content border-0 p-0">
              <div role="tabpanel" class="tab-pane fade active show" id="home2">
                <br>
                <input id="in-enter" type="file" class="dropify" data-allowed-file-extensions="*"
                       data-max-file-size="5M"/>
                &lt;!&ndash;<div class="row pt-4 pb-4">
                  <div class="col-sm-3 mb-2 mb-md-0 text-center document-block">
                    <div class="document-block-icon-wrap">
                      <i class="far fa-file-pdf fa-4x d-block"></i>
                      <i class="fas fa-trash-alt document-block-close"></i>
                    </div>
                    <div class="pt-1 document-block-title">Регистрация</div>
                  </div>
                  <div class="col-sm-3 mb-2 mb-md-0 text-center document-block">
                    <div class="document-block-icon-wrap">
                      <i class="far fa-file-pdf fa-4x d-block"></i>
                      <i class="fas fa-trash-alt document-block-close"></i>
                    </div>
                    <div class="pt-1 document-block-title">Регистрация</div>
                  </div>
                  <div class="col-sm-3 mb-2 mb-md-0 text-center document-block">
                    <div class="document-block-icon-wrap">
                      <i class="far fa-file-pdf fa-4x d-block"></i>
                      <i class="fas fa-trash-alt document-block-close"></i>
                    </div>
                    <div class="pt-1 document-block-title">Регистрация</div>
                  </div>
                  <div class="col-sm-3 mb-2 mb-md-0 text-center document-block">
                    <div class="document-block-icon-wrap">
                      <i class="far fa-file-pdf fa-4x d-block"></i>
                      <i class="fas fa-trash-alt document-block-close"></i>
                    </div>
                    <div class="pt-1 document-block-title">Регистрация</div>
                  </div>
                </div>
                <div class="form-row">
                  <div class="form-group col-12">
                    <button type="button" class="btn btn-block btn&#45;&#45;md btn-primary waves-effect waves-light">Добавить
                    </button>
                  </div>
                </div>&ndash;&gt;
              </div>
              <div role="tabpanel" class="tab-pane fade" id="profile2">
                <br>
                <input id="in-exit" type="file" class="dropify" data-allowed-file-extensions="*"
                       data-max-file-size="5M"/>
                &lt;!&ndash; <div class="row pt-4 pb-4">
                   <div class="col-sm-3 mb-2 mb-md-0 text-center document-block">
                     <div class="document-block-icon-wrap">
                       <i class="far fa-file-pdf fa-4x d-block"></i>
                       <i class="fas fa-trash-alt document-block-close"></i>
                     </div>
                     <div class="pt-1 document-block-title">Регистрация</div>
                   </div>
                   <div class="col-sm-3 mb-2 mb-md-0 text-center document-block">
                     <div class="document-block-icon-wrap">
                       <i class="far fa-file-pdf fa-4x d-block"></i>
                       <i class="fas fa-trash-alt document-block-close"></i>
                     </div>
                     <div class="pt-1 document-block-title">Регистрация</div>
                   </div>
                   <div class="col-sm-3 mb-2 mb-md-0 text-center document-block">
                     <div class="document-block-icon-wrap">
                       <i class="far fa-file-pdf fa-4x d-block"></i>
                       <i class="fas fa-trash-alt document-block-close"></i>
                     </div>
                     <div class="pt-1 document-block-title">Регистрация</div>
                   </div>
                   <div class="col-sm-3 mb-2 mb-md-0 text-center document-block">
                     <div class="document-block-icon-wrap">
                       <i class="far fa-file-pdf fa-4x d-block"></i>
                       <i class="fas fa-trash-alt document-block-close"></i>
                     </div>
                     <div class="pt-1 document-block-title">Регистрация</div>
                   </div>
                 </div>
                 <div class="form-row">
                   <div class="form-group col-12">
                     <button type="button" class="btn btn-block btn&#45;&#45;md btn-primary waves-effect waves-light">Добавить
                     </button>
                   </div>
                 </div>&ndash;&gt;
              </div>
            </div>
          </div>
        </div>
        <button type="submit" class="btn btn-block btn&#45;&#45;md btn-primary waves-effect waves-light">Добавить компанию
        </button>
      </form>

    </div>
  </div>
</div>-->
<!--<div class="modal fade bd-example-modal-lg add-deal-modal"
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

      <h2 class="text-center">Добавить сделку</h2>
      <br>
      <form id="add-deal-form">
        <div class="form-row">
          <div class="form-group col-md-6">
            <label for="inputDate1" class="col-form-label">Дата</label>
            <input class="form-control" id="inputDate1" type="date" name="date" required="">
          </div>
          <div class="form-group col-md-6">
            <label for="client-name" class="col-form-label">Клиент</label>
            <input type="text" class="form-control" name="client-name" id="client-name" placeholder="Имя клиента"
                   required="">
          </div>
        </div>
        <div class="form-row">
          <div class="form-group col-md-6">
            <label for="company-name" class="col-form-label">Компания</label>
            <input class="form-control" id="company-name" type="text" name="company-name"
                   placeholder='ООО "Название компании"' required="">
          </div>
          <div class="form-group col-md-6">
            <label for="sum" class="col-form-label">Сумма</label>
            <input type="number" class="form-control" name="sum" id="sum" placeholder="10 000р." required="">
          </div>
        </div>
        <div class="form-row">
          <div class="form-group col-md-6">
            <label for="docs" class="col-form-label">Документы на вход\выход</label>
            <input type="number" class="form-control" name="docs" id="docs" placeholder="3/2" required="">
          </div>
        </div>
        <button
                type="submit"
                class="btn btn-block btn&#45;&#45;md btn-primary waves-effect waves-light">Добавить сделку
        </button>
      </form>
    </div>
  </div>
</div>-->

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
<? include 'modals/edit-clients-company-modal.php';?>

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