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
          <div class="col-xl-4">
            <div class="card-box">
              <div class="d-flex justify-content-end align-items-center pb-1">
                <i class="fas fa-edit mr-1" data-toggle="modal" data-target=".edit-deal-modal"></i>
                <i class="fas fa-trash-alt"></i>
              </div>

              <div class="d-flex justify-content-between align-items-center">
                <h4 class="header-title mt-0 mb-0">Сделка</h4>
                <span class="card-date">30.10.2020</span>
              </div>
              <br>
              <div>
                <div>Клиент</div>
                <div class="text-dark font-weight-bold">Имя клиента</div>
              </div>
              <br>
              <div>
                <div>Компания</div>
                <div class="text-dark font-weight-bold">Название компании</div>
              </div>
              <br>
              <div>
                <div>Контрагент</div>
                <div class="text-dark font-weight-bold">ООО “Название контрагента”</div>
              </div>
              <br>
              <div>
                <div>Сумма</div>
                <div class="text-dark font-weight-bold">115тр.</div>
              </div>
              <br>
              <div>
                <div>Документы сделки</div>
                <br>
                <div>
                  <a href="/deal-page" type="button"
                     class="btn btn-block btn--md btn-primary waves-effect waves-light">Перейти
                  </a>
                </div>
              </div>
            </div>
          </div>
          <div class="col-xl-4">
            <div class="card-box">
              <div class="d-flex justify-content-end align-items-center pb-1">
                <i class="fas fa-edit mr-1" data-toggle="modal" data-target=".edit-deal-modal"></i>
                <i class="fas fa-trash-alt"></i>
              </div>

              <div class="d-flex justify-content-between align-items-center">
                <h4 class="header-title mt-0 mb-0">Сделка</h4>
                <span class="card-date">30.10.2020</span>
              </div>
              <br>
              <div>
                <div>Клиент</div>
                <div class="text-dark font-weight-bold">Имя клиента</div>
              </div>
              <br>
              <div>
                <div>Компания</div>
                <div class="text-dark font-weight-bold">Название компании</div>
              </div>
              <br>
              <div>
                <div>Контрагент</div>
                <div class="text-dark font-weight-bold">ООО “Название контрагента”</div>
              </div>
              <br>
              <div>
                <div>Сумма</div>
                <div class="text-dark font-weight-bold">115тр.</div>
              </div>
              <br>
              <div>
                <div>Документы сделки</div>
                <br>
                <div>
                  <a href="/deal-page" type="button"
                     class="btn btn-block btn--md btn-primary waves-effect waves-light">Перейти
                  </a>
                </div>
              </div>
            </div>
          </div>
          <div class="col-xl-4">
            <div class="card-box">
              <div class="d-flex justify-content-end align-items-center pb-1">
                <i class="fas fa-edit mr-1" data-toggle="modal" data-target=".edit-deal-modal"></i>
                <i class="fas fa-trash-alt"></i>
              </div>

              <div class="d-flex justify-content-between align-items-center">
                <h4 class="header-title mt-0 mb-0">Сделка</h4>
                <span class="card-date">30.10.2020</span>
              </div>
              <br>
              <div>
                <div>Клиент</div>
                <div class="text-dark font-weight-bold">Имя клиента</div>
              </div>
              <br>
              <div>
                <div>Компания</div>
                <div class="text-dark font-weight-bold">Название компании</div>
              </div>
              <br>
              <div>
                <div>Контрагент</div>
                <div class="text-dark font-weight-bold">ООО “Название контрагента”</div>
              </div>
              <br>
              <div>
                <div>Сумма</div>
                <div class="text-dark font-weight-bold">115тр.</div>
              </div>
              <br>
              <div>
                <div>Документы сделки</div>
                <br>
                <div>
                  <a href="/deal-page" type="button"
                     class="btn btn-block btn--md btn-primary waves-effect waves-light">Перейти
                  </a>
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

<!-- ADD DEAL MODAL/FORM -->
<div class="modal fade bd-example-modal-lg add-deal-modal"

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
            <label for="inputDate" class="col-form-label">Дата</label>
            <input class="form-control" id="inputDate" type="date" name="date" required>
          </div>
          <div class="form-group col-md-6">
            <label for="deal-name" class="col-form-label">Название сделки</label>
            <input type="text" class="form-control" name="deal-name" id="deal-name" placeholder="Название сделки"
                   required>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group col-md-6">
            <label for="name" class="col-form-label">Клиент</label>
            <input type="text" class="form-control" name="name" id="name" placeholder="Имя клиента" required>
          </div>
          <div class="form-group col-md-6">
            <label for="company" class="col-form-label">Компания</label>
            <input type="text" class="form-control" name="company" id="company" placeholder='ООО "Название сделки"' required>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group col-md-6">
            <label for="contr-agent" class="col-form-label">Контрагент</label>
            <input type="text" class="form-control" name="contr-agent" id="contr-agent"
                   placeholder='"ООО Название контрагента"' required>
          </div>
          <div class="form-group col-md-6">
            <label for="sum" class="col-form-label">Сумма</label>
            <input type="text" class="form-control" name="company" id="sum" placeholder="115 000 р." required>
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
                <input id="in-enter" type="file" class="dropify" data-allowed-file-extensions="pdf" data-max-file-size="5M" multiple/>
                <!--<div class="row pt-4 pb-4">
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
                </div>-->
              </div>
              <div role="tabpanel" class="tab-pane fade" id="profile2">
                <br>
                <input id="in-exit" type="file" class="dropify" data-allowed-file-extensions="pdf" data-max-file-size="5M" multiple/>
                <!--<div class="row pt-4 pb-4">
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
                </div>-->
              </div>
            </div>
          </div>
        </div>
        <button type="submit" class="btn btn-block btn--md btn-primary waves-effect waves-light">Добавить сделку
        </button>
      </form>

    </div>
  </div>
</div>
<!-- EDIT DEAL MODAL/FORM -->
<div class="modal fade bd-example-modal-lg edit-deal-modal"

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

      <h2 class="text-center">Редактировать сделку</h2>
      <br>
      <form id="edit-deal-form">
        <div class="form-row">
          <div class="form-group col-md-6">
            <label for="inputDate1" class="col-form-label">Дата</label>
            <input class="form-control" id="inputDate1" type="date" name="date" required>
          </div>
          <div class="form-group col-md-6">
            <label for="deal-name1" class="col-form-label">Название сделки</label>
            <input type="text" class="form-control" name="deal-name" id="deal-name1" placeholder="Название сделки"
                   required>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group col-md-6">
            <label for="name-client" class="col-form-label">Клиент</label>
            <input type="text" class="form-control" name="name" id="name-client" placeholder="Имя клиента" required>
          </div>
          <div class="form-group col-md-6">
            <label for="company-name" class="col-form-label">Компания</label>
            <input type="text" class="form-control" name="company" id="company-name"
                   placeholder='ООО "Название сделки"' required>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group col-md-6">
            <label for="contr-agent-name" class="col-form-label">Контрагент</label>
            <input type="text" class="form-control" name="contr-agent" id="contr-agent-name"
                   placeholder='"ООО Название контрагента"' required>
          </div>
          <div class="form-group col-md-6">
            <label for="summ" class="col-form-label">Сумма</label>
            <input required type="number" class="form-control" name="company" id="summ" placeholder="115 000 р." >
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
                <input id="in-enter-dnd" type="file" class="dropify" data-allowed-file-extensions="pdf" data-max-file-size="5M" multiple/>
<!--                <div class="row pt-4 pb-4">-->
<!--                  <div class="col-sm-3 mb-2 mb-md-0 text-center document-block">-->
<!--                    <div class="document-block-icon-wrap">-->
<!--                      <i class="far fa-file-pdf fa-4x d-block"></i>-->
<!--                      <i class="fas fa-trash-alt document-block-close"></i>-->
<!--                    </div>-->
<!--                    <div class="pt-1 document-block-title">Регистрация</div>-->
<!--                  </div>-->
<!--                  <div class="col-sm-3 mb-2 mb-md-0 text-center document-block">-->
<!--                    <div class="document-block-icon-wrap">-->
<!--                      <i class="far fa-file-pdf fa-4x d-block"></i>-->
<!--                      <i class="fas fa-trash-alt document-block-close"></i>-->
<!--                    </div>-->
<!--                    <div class="pt-1 document-block-title">Регистрация</div>-->
<!--                  </div>-->
<!--                  <div class="col-sm-3 mb-2 mb-md-0 text-center document-block">-->
<!--                    <div class="document-block-icon-wrap">-->
<!--                      <i class="far fa-file-pdf fa-4x d-block"></i>-->
<!--                      <i class="fas fa-trash-alt document-block-close"></i>-->
<!--                    </div>-->
<!--                    <div class="pt-1 document-block-title">Регистрация</div>-->
<!--                  </div>-->
<!--                  <div class="col-sm-3 mb-2 mb-md-0 text-center document-block">-->
<!--                    <div class="document-block-icon-wrap">-->
<!--                      <i class="far fa-file-pdf fa-4x d-block"></i>-->
<!--                      <i class="fas fa-trash-alt document-block-close"></i>-->
<!--                    </div>-->
<!--                    <div class="pt-1 document-block-title">Регистрация</div>-->
<!--                  </div>-->
<!--                </div>-->
<!--                <div class="form-row">-->
<!--                  <div class="form-group col-12">-->
<!--                    <button type="button" class="btn btn-block btn&#45;&#45;md btn-primary waves-effect waves-light">Добавить-->
<!--                    </button>-->
<!--                  </div>-->
<!--                </div>-->
              </div>
              <div role="tabpanel" class="tab-pane fade" id="profile3">
                <br>
                <input id="in-exit-dnd" type="file" class="dropify" data-allowed-file-extensions="pdf" data-max-file-size="5M" multiple/>
                <!--<div class="row pt-4 pb-4">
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
                </div>-->
              </div>
            </div>
          </div>
        </div>

        <button type="submit" class="btn btn-block btn--md btn-primary waves-effect waves-light">Сохранить</button>
        <button type="submit" class="btn btn-block btn--md btn-danger waves-effect waves-light">Удалить</button>
      </form>

    </div>
  </div>
</div>

<?php echo get_js('vendor.min'); ?>
<?php echo get_js('libs/jquery-knob/jquery.knob.min'); ?>
<?php echo get_js('libs/dropify/dropify.min'); ?>
<?php echo get_js('pages/form-fileupload.init'); ?>


<?php $this->load->view('layouts/footer_view'); ?>