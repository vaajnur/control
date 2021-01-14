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
              <a href="#tab-transaction-22" data-toggle="tab" aria-expanded="true" class="nav-link border-left-radius-0">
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
                           placeholder="Введите название сделки"
                           required>
                  </div>
                </div>
                <div class="form-row">
                  <div class="form-group col-md-6">
                    <label for="summ" class="col-form-label">Сумма</label>
                    <input type="number" class="form-control" name="company" id="summ" placeholder="Введите сумму" required>
                  </div>
                  <? if($this->session->get('logined')->role == 'admin'){?>
                  <div class="form-group col-md-6">
                    <label for="commissions" class="col-form-label">Комиссия</label>
                    <input type="text" 
                           class="form-control" 
                           name="commissions" 
                           id="commissions"
                           placeholder='Введите комиссию' 
                           
                           data-inputmask="'mask': '9[9][9]'"
                           data-inputmask-clearmaskonlostfocus="true"
                           data-inputmask-regex="^[0-9][0-9]?$|^100$"

                           data-parsley-required-message="Введите комиссию." 
                           data-parsley-pattern="^[0-9][0-9]?$|^100$" 
                           data-parsley-pattern-message="Комиссия 0-100" 
                           data-parsley-required
                           >
                  </div>
                  <?}?>
                </div>
                <div class="form-row">
                  <div class="form-group col-12">
                    <label for="text1" class="col-form-label">Комментарий</label>
                    <textarea class="form-control" rows="5" style="resize: none;" name="text" id="text1" placeholder="Введите комментарий"></textarea>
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
                           placeholder="Введите название сделки"
                           required>
                  </div>
                </div>
                <div class="form-row">
                  <div class="form-group col-md-6">
                    <label for="sum1" class="col-form-label">Сумма</label>
                    <input type="number" class="form-control" name="sum" id="sum1" placeholder="Введите сумму" required>
                  </div>
                  <div class="form-group col-md-6">
                    <label for="course1" class="col-form-label">Курс</label>
                    <input type="number" class="form-control" name="course" id="course1"
                           placeholder='Введите курс' required>
                  </div>
                </div>
                <div class="form-row">
                  <div class="form-group col-12">
                    <label for="text3" class="col-form-label">Комментарий</label>
                    <textarea class="form-control" rows="5" style="resize: none;" name="text" id="text3" placeholder="Введите комментарий"></textarea>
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