<?php $this->load->view('layouts/header_view'); ?>

      <!-- Start Content-->
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="page-title-box d-flex align-items-center justify-content-between">
              <h4 class="page-title">Документы</h4>
            </div>
          </div>
          <div class="w-100 col-12">
            <div class="row justify-content-between d-flex">
              <div class="col-8 filters-group-wrap">
                <div class="filters-group">
                  <div class="btn-group filter-options">
                    <button id="btn-deal" class="btn btn-outline-dark waves-effect waves-light active" data-filter="deal">По сделкам</button>
                    <button id="btn-company" class="btn btn-outline-dark waves-effect waves-light" data-filter="company">По компаниям</button>
                    <button id="btn-kontragent" class="btn btn-outline-dark waves-effect waves-light" data-filter="kontragent">По контрагентам</button>
                  </div>
                </div>
              </div>
              <div class="col-4">
                <input class="form-control" type="text" name="filtr-search" value="" placeholder="Your search" data-search="">
              </div>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-12 pt-3 pb-5">
            <div class="row filter-container">
              <!-- //////////////////// deal ///////////////// -->
              <? if(!empty($documents_by_deals)){
                foreach($documents_by_deals as $deal){ ?>
              <div class="col filtr-item" data-category='deal'>
                <h5 class="page-title"><?=$deal->deal_name;?></h5>
                <div class="row pt-2">
                  <?
                  $doc_names = $doc_paths = '';
                   if($deal->doc_name != ''){
                    $doc_names = explode('^', $deal->doc_name);
                    $doc_paths = explode('^', $deal->doc_path);
                  
                  array_walk($doc_names, function($item, $k) use($doc_paths){?>
                    <a target="_blank" href="<?=$doc_paths[$k];?>">
                      <div class="col-sm-2 mr-2 text-center document-block bg-light pt-3 pb-3 rounded">
                        <div class="document-block-icon-wrap ">
                          <i class="far fa-file-pdf fa-4x d-block"></i>
                        </div>
                        <figcaption class="pt-1 document-block-title"><?=$item;?></figcaption>
                      </div>
                    </a>
                  <? });
                }
                  ?>

                </div>
              </div>
                  <? }
                }
              ?>
              <!-- ////////////////  company  /////////////////// -->
            <? if(!empty($documents_by_company)){
                foreach($documents_by_company as $company){ ?>
              <div class="col filtr-item" data-category='company'>
                <h5 class="page-title"><?=$company->company_name;?></h5>
                <div class="row pt-2">
                  <?
                  $doc_names = $doc_paths = '';
                   if($company->doc_name != '' || $company->doc2_name != ''){
                    $doc_names = array_filter(explode('^', $company->doc_name.'^'. $company->doc2_name));
                    $doc_paths = array_filter(explode('^', $company->doc_path.'^'. $company->doc2_path));
                  
                  array_walk($doc_names, function($item, $k) use($doc_paths){?>
                    <a target="_blank" href="<?=$doc_paths[$k];?>">
                  <div class="col-sm-2 mr-2 text-center document-block bg-light pt-3 pb-3 rounded position-relative">
                    <div class="document-block-icon-wrap ">
                      <i class="far fa-file-pdf fa-4x d-block"></i>
                    </div>
                    <figcaption class="pt-1 document-block-title"><?=$item;?></figcaption>
                  </div>
                </a>
                  <? });
                }
                  ?>

                </div>
              </div>
                  <? }
                }
              ?>
              <!-- ///////////////////  kontragent ////////////////////  -->
            <? if(!empty($documents_by_kontragent)){
                foreach($documents_by_kontragent as $kontragent){ ?>
              <div class="col filtr-item" data-category='kontragent'>
                <h5 class="page-title"><?=$kontragent->kontragent_name;?></h5>
                <div class="row pt-2">
                  <?
                  $doc_names = $doc_paths = '';
                   if($kontragent->doc_name != '' || $kontragent->doc2_name != ''){
                    $doc_names = array_filter(explode('^', $kontragent->doc_name.'^'. $kontragent->doc2_name));
                    $doc_paths = array_filter(explode('^', $kontragent->doc_path.'^'. $kontragent->doc2_path));
                  
                  array_walk($doc_names, function($item, $k) use($doc_paths){?>
                    <a target="_blank" href="<?=$doc_paths[$k];?>">
                  <div class="col-sm-2 mr-2 text-center document-block bg-light pt-3 pb-3 rounded">
                    <div class="document-block-icon-wrap ">
                      <i class="far fa-file-pdf fa-4x d-block"></i>
                    </div>
                    <figcaption class="pt-1 document-block-title"><?=$item;?></figcaption>
                  </div>
                </a>
                  <? });
                }
                  ?>

                </div>
              </div>
                  <? }
                }
              ?>

            </div>
          </div>
        </div>
        <!--<div class="col-12">
          <h5 class="page-title pt-4">Сделка №2</h5>
          <div class="row pt-2 documents-list">
            <div class="col-sm-2 mr-2 ml-2 mt-3 mb-3 mb-md-0 text-center document-block bg-light pt-3 pb-3 rounded" data-groups='["deal"]'>
              <div class="document-block-icon-wrap ">
                <i class="far fa-file-pdf fa-4x d-block"></i>
              </div>
              <figcaption class="pt-1 document-block-title">Deal</figcaption>
            </div>
            <div class="col-sm-2 mr-2 ml-2 mt-3 mb-3 mb-md-0 text-center document-block bg-light pt-3 pb-3 rounded" data-groups='["company"]'>
              <div class="document-block-icon-wrap ">
                <i class="far fa-file-pdf fa-4x d-block"></i>
              </div>
              <div class="pt-1 document-block-title">Company</div>
            </div>
            <div class="col-sm-2 mr-2 ml-2 mt-3 mb-3 mb-md-0 text-center document-block bg-light pt-3 pb-3 rounded" data-groups='["deal"]'>
              <div class="document-block-icon-wrap ">
                <i class="far fa-file-pdf fa-4x d-block"></i>
              </div>
              <div class="pt-1 document-block-title">Deal</div>
            </div>
            <div class="col-sm-2 mr-2 ml-2 mt-3 mb-3 mb-md-0 text-center document-block bg-light pt-3 pb-3 rounded" data-groups='["deal"]'>
              <div class="document-block-icon-wrap ">
                <i class="far fa-file-pdf fa-4x d-block"></i>
              </div>
              <figcaption class="pt-1 document-block-title">Deal</figcaption>
            </div>
            <div class="col-sm-2 mr-2 ml-2 mt-3 mb-3 mb-md-0 text-center document-block bg-light pt-3 pb-3 rounded" data-groups='["deal"]'>
              <div class="document-block-icon-wrap ">
                <i class="far fa-file-pdf fa-4x d-block"></i>
              </div>
              <div class="pt-1 document-block-title">Deal</div>
            </div>
            <div class="col-sm-2 mr-2 ml-2 mt-3 mb-3 mb-md-0 text-center document-block bg-light pt-3 pb-3 rounded" data-groups='["kontragent"]'>
              <div class="document-block-icon-wrap ">
                <i class="far fa-file-pdf fa-4x d-block"></i>
              </div>
              <div class="pt-1 document-block-title">Kontragent</div>
            </div>
            <div class="col-sm-2 mr-2 ml-2 mt-3 mb-3 mb-md-0 text-center document-block bg-light pt-3 pb-3 rounded" data-groups='["deal"]'>
              <div class="document-block-icon-wrap ">
                <i class="far fa-file-pdf fa-4x d-block"></i>
              </div>
              <figcaption class="pt-1 document-block-title">Deal</figcaption>
            </div>
            <div class="col-sm-2 mr-2 ml-2 mt-3 mb-3 mb-md-0 text-center document-block bg-light pt-3 pb-3 rounded" data-groups='["company"]'>
              <div class="document-block-icon-wrap ">
                <i class="far fa-file-pdf fa-4x d-block"></i>
              </div>
              <div class="pt-1 document-block-title">Company</div>
            </div>
            <div class="col-sm-2 mr-2 ml-2 mt-3 mb-3 mb-md-0 text-center document-block bg-light pt-3 pb-3 rounded" data-groups='["kontragent"]'>
              <div class="document-block-icon-wrap ">
                <i class="far fa-file-pdf fa-4x d-block"></i>
              </div>
              <div class="pt-1 document-block-title">Kontragent</div>
            </div>
          </div>
        </div>-->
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

<!--MODALS-->
<div class="modal fade bd-example-modal-lg add-transaction-modal"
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

      <h2 class="text-center">Добавить транзакцию</h2>
      <br>
      <div class="row">
        <div class="col-12">
          <ul class="nav nav-tabs nav-justified border-0">
            <li class="nav-item">
              <a href="#tab-transaction-1" data-toggle="tab" aria-expanded="false"
                 class="nav-link border-right-0 active border-right-radius-0">
                <span class="d-block d-sm-none"><i class="fas fa-home"></i></span>
                <span class="d-none d-sm-block">Транзакции вход</span>
              </a>
            </li>
            <li class="nav-item">
              <a href="#tab-transaction-2" data-toggle="tab" aria-expanded="true" class="nav-link border-left-radius-0">
                <span class="d-block d-sm-none"><i class="far fa-user"></i></span>
                <span class="d-none d-sm-block">Транзакции выход</span>
              </a>
            </li>
          </ul>
          <div class="tab-content border-0 p-0">
            <div role="tabpanel" class="tab-pane fade active show" id="tab-transaction-1">
              <br>
              <form id="add-transaction-form-enter">
                <div class="form-row">
                  <div class="form-group col-md-6">
                    <label for="inputDate1" class="col-form-label">Дата проведения</label>
                    <input class="form-control" id="inputDate1" type="date" name="date" required>
                  </div>
                  <div class="form-group col-md-6">
                    <label for="deal-name" class="col-form-label">Сделка</label>
                    <input type="text" class="form-control" name="deal-name" id="deal-name"
                           placeholder="Название сделки"
                           required>
                  </div>
                </div>
                <div class="form-row">
                  <div class="form-group col-md-6">
                    <label for="sum" class="col-form-label">Сумма</label>
                    <input type="number" class="form-control" name="company" id="sum" placeholder="115 000 р." required>
                  </div>
                  <div class="form-group col-md-6">
                    <label for="commission" class="col-form-label">Комиссия</label>
                    <input type="number" class="form-control" name="contr-agent" id="commission"
                           placeholder='3 000p.' required>
                  </div>
                </div>
                <div class="form-row">
                  <div class="form-group col-12">
                    <label for="text" class="col-form-label">Комментарий</label>
                    <textarea class="form-control" rows="5" style="resize: none;" name="text" id="text"
                              placeholder="Текст"></textarea>
                  </div>
                </div>
                <button type="submit" class="btn btn-block btn--md btn-primary waves-effect waves-light">Добавить
                  транзакцию
                </button>
              </form>
            </div>
            <div role="tabpanel" class="tab-pane fade" id="tab-transaction-2">
              <br>
              <form id="add-transaction-form-outer">
                <div class="form-row">
                  <div class="form-group col-md-6">
                    <label for="inputDate2" class="col-form-label">Дата проведения</label>
                    <input class="form-control" id="inputDate2" type="date" name="date" required>
                  </div>
                  <div class="form-group col-md-6">
                    <label for="deal-name2" class="col-form-label">Сделка</label>
                    <input type="text" class="form-control" name="deal-name" id="deal-name2"
                           placeholder="Название сделки"
                           required>
                  </div>
                </div>
                <div class="form-row">
                  <div class="form-group col-md-6">
                    <label for="sum2" class="col-form-label">Сумма</label>
                    <input type="number" class="form-control" name="company" id="sum2" placeholder="115 000 р."
                           required>
                  </div>
                  <div class="form-group col-md-6">
                    <label for="course" class="col-form-label">Курс</label>
                    <input type="number" class="form-control" name="contr-agent" id="course"
                           placeholder='78.78' required>
                  </div>
                </div>
                <div class="form-row">
                  <div class="form-group col-12">
                    <label for="text2" class="col-form-label">Комментарий</label>
                    <textarea class="form-control" rows="5" style="resize: none;" name="text" id="text2"
                              placeholder="Текст"></textarea>
                  </div>
                </div>
                <button type="submit" class="btn btn-block btn--md btn-primary waves-effect waves-light">Добавить
                  транзакцию
                </button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="modal fade bd-example-modal-lg edit-transaction-modal"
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

      <h2 class="text-center">Редактировать транзакцию</h2>
      <br>
      <div class="row">
        <div class="col-12">
          <ul class="nav nav-tabs nav-justified border-0">
            <li class="nav-item">
              <a href="#tab-transaction-11" data-toggle="tab" aria-expanded="false"
                 class="nav-link border-right-0 active border-right-radius-0">
                <span class="d-block d-sm-none"><i class="fas fa-home"></i></span>
                <span class="d-none d-sm-block">Транзакции вход</span>
              </a>
            </li>
            <li class="nav-item">
              <a href="#tab-transaction-22" data-toggle="tab" aria-expanded="true"
                 class="nav-link border-left-radius-0">
                <span class="d-block d-sm-none"><i class="far fa-user"></i></span>
                <span class="d-none d-sm-block">Транзакции выход</span>
              </a>
            </li>
          </ul>
          <div class="tab-content border-0 p-0">
            <div role="tabpanel" class="tab-pane fade active show" id="tab-transaction-11">
              <br>
              <form id="edit-transaction-form-enter">
                <div class="form-row">
                  <div class="form-group col-md-6">
                    <label for="inputDate3" class="col-form-label">Дата проведения</label>
                    <input class="form-control" id="inputDate3" type="date" name="date" required>
                  </div>
                  <div class="form-group col-md-6">
                    <label for="deal" class="col-form-label">Сделка</label>
                    <input type="text" class="form-control" name="deal" id="deal"
                           placeholder="Название сделки"
                           required>
                  </div>
                </div>
                <div class="form-row">
                  <div class="form-group col-md-6">
                    <label for="summ" class="col-form-label">Сумма</label>
                    <input type="number" class="form-control" name="company" id="summ" placeholder="115 000 р."
                           required>
                  </div>
                  <div class="form-group col-md-6">
                    <label for="commissions" class="col-form-label">Комиссия</label>
                    <input type="number" class="form-control" name="commissions" id="commissions"
                           placeholder='3 000p.' required>
                  </div>
                </div>
                <div class="form-row">
                  <div class="form-group col-12">
                    <label for="text1" class="col-form-label">Комментарий</label>
                    <textarea class="form-control" rows="5" style="resize: none;" name="text" id="text1"
                              placeholder="Текст"></textarea>
                  </div>
                </div>
                <button type="submit" class="btn btn-block btn--md btn-primary waves-effect waves-light">Добавить
                  транзакцию
                </button>
              </form>
            </div>
            <div role="tabpanel" class="tab-pane fade" id="tab-transaction-22">
              <br>
              <form id="edit-transaction-form-outer">
                <div class="form-row">
                  <div class="form-group col-md-6">
                    <label for="inputDate4" class="col-form-label">Дата проведения</label>
                    <input class="form-control" id="inputDate4" type="date" name="date" required>
                  </div>
                  <div class="form-group col-md-6">
                    <label for="deal1" class="col-form-label">Сделка</label>
                    <input type="text" class="form-control" name="deal" id="deal1"
                           placeholder="Название сделки"
                           required>
                  </div>
                </div>
                <div class="form-row">
                  <div class="form-group col-md-6">
                    <label for="sum1" class="col-form-label">Сумма</label>
                    <input type="number" class="form-control" name="sum" id="sum1" placeholder="115 000 р." required>
                  </div>
                  <div class="form-group col-md-6">
                    <label for="course1" class="col-form-label">Курс</label>
                    <input type="number" class="form-control" name="course" id="course1"
                           placeholder='78.78' required>
                  </div>
                </div>
                <div class="form-row">
                  <div class="form-group col-12">
                    <label for="text3" class="col-form-label">Комментарий</label>
                    <textarea class="form-control" rows="5" style="resize: none;" name="text" id="text3"
                              placeholder="Текст"></textarea>
                  </div>
                </div>
                <button type="submit" class="btn btn-block btn--md btn-primary waves-effect waves-light">Сохранить
                </button>
                <button type="submit" class="btn btn-block btn--md btn-danger waves-effect waves-light">Удалить</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Vendor js -->
<?php echo get_js('vendor.min'); ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/filterizr/2.2.4/jquery.filterizr.min.js" integrity="sha512-7g5NUcH79A/d1+q+cj3KTJ31mCUPkD8f58sFEc98H5015295lT+ZBKWkaMeS6Snbu3m2VdfoW4VbSo9hOAJqYw==" crossorigin="anonymous"></script>


<?php $this->load->view('layouts/footer_view'); ?>