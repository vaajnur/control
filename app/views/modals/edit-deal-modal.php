<!-- EDIT DEAL MODAL/FORM -->
<div class="modal fade bd-example-modal-lg edit-deal-modal modal-edit"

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
      <form id="edit-deal-form"  name="" action="" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id" value="">
        <div class="form-row">
          <div class="form-group col-md-6">
            <label for="inputDate1" class="col-form-label">Дата</label>
            <input class="form-control" id="inputDate1" type="date" name="date_create" data-parsley-error-message="Введите дату." required>
          </div>
          <div class="form-group col-md-6">
            <label for="deal-name1" class="col-form-label">Название сделки</label>
            <input type="text" class="form-control" name="name" id="deal-name1" placeholder="Введите название сделки"
                   data-parsley-error-message="Введите название сделки." required>
          </div>
        </div>
        <div class="form-row">

          <div class="form-group col-md-6">
            <label for="name" class="col-form-label">Компания клиента</label>
            <select id="clients_company" name="clients_company" id="" class="select2 form-control" data-parsley-error-message="Выберете название компании." data-parsley-required>
              <? if(!empty($clients_company)){
                foreach($clients_company as $client_company){?>
                  <option value="<?=$client_company->id;?>"><?=$client_company->name;?></option>
                <?}
              }?>
            </select>
          </div>


<!--           <div class="form-group col-md-6">
            <label for="name-client" class="col-form-label">Клиент</label>
            <select id="client" name="client" id="" class="select2 form-control" data-parsley-validate-if-empty="true" data-parsley-minSelect="2" required>
              <? if(!empty($clients)){
                foreach($clients as $client){?>
                  <option value="<?=$client->id;?>"><?=$client->name;?></option>
                <?}
              }?>
            </select>
          </div> -->


          <div class="form-group col-md-6">
            <label for="company-name" class="col-form-label">Компания</label>
            <select id="company" name="company" id="" class="select2 form-control" data-parsley-error-message="Введите компанию." data-parsley-required>
              <? if(!empty($companies)){
                foreach($companies as $company){?>
                  <option value="<?=$company->id;?>"><?=$company->name;?></option>
                <?}
              }?>              
            </select>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group col-md-6">
            <label for="contr-agent-name" class="col-form-label">Контрагент</label>
            <select id="kontragent" name="kontragent" id="" class="select2 form-control" data-parsley-error-message="Выберете контрагента." data-parsley-required>
              <? if(!empty($kontragents)){
                foreach($kontragents as $kontragent){?>
                  <option value="<?=$kontragent->id;?>"><?=$kontragent->name;?></option>
                <?}
              }?>  
            </select>
          </div>
          <div class="form-group col-md-6">
            <label for="summ" class="col-form-label">Сумма</label>
            <input type="number" class="form-control" name="summa" id="summ" placeholder="Введите сумму" data-parsley-error-message="Введите сумму." required>
          </div>
        </div>
          <!-- Комиссия -->
          <? if($this->session->get('logined')->role == 'admin'){?>
          <div class="form-group col-md-6">
            <label for="komissia" class="col-form-label">Комиссия %</label>
            <input type="text" 
                  value=""
                   class="form-control" 
                   name="komissia" 
                   id="commission"
                   placeholder='Введите комиссию' 

                   data-inputmask="'mask': '9[9][9]'"
                   data-inputmask-clearmaskonlostfocus="true"
                   data-inputmask-regex="^[0-9][0-9]?$|^100$"

                   data-parsley-required-message="Введите комиссию." 
                   data-parsley-pattern="^[0-9][0-9]?$|^100$" 
                   data-parsley-pattern-message="Комиссия 0-100" 
                   >
          </div>
          <?}?>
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
                <input id="in-enter-dnd" name="deal_docs_input" type="file" class="dropify" data-allowed-file-extensions="*" data-max-file-size="50M" multiple/>
              </div>
              <div role="tabpanel" class="tab-pane fade" id="profile3">
                <br>
                <input id="in-exit-dnd" name="deal_docs_output" type="file" class="dropify" data-allowed-file-extensions="*" data-max-file-size="50M" multiple/>
              </div>
            </div>
          </div>
        </div>

        <button type="submit"  name="send-edit-deal" value="1" class="btn btn-block btn--md btn-primary waves-effect waves-light">Сохранить</button>
        <button type="submit"  name="send-delete-deal" value="1" class="btn btn-block btn--md btn-danger waves-effect waves-light">Удалить</button>
      </form>

    </div>
  </div>
</div>
