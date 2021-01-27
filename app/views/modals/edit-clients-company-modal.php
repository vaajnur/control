<!-- EDIT company MODAL/FORM -->
<div class="modal fade bd-example-modal-lg edit-company-modal modal-edit"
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

      <h2 class="text-center">Редактировать компанию клиента</h2>
      <br>
      <form id="edit-company-form"  name="" action="" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id" value="">
        <div class="form-row">
          <div class="form-group col-md-6">
            <label for="company1" class="col-form-label">Название компании клиента</label>
            <input type="text" class="form-control" name="name" id="company1" placeholder='Введите название компании клиента' data-parsley-error-message="Введите название компании клиента." required>
          </div>
          
          <div class="form-group col-md-6">
            <label for="name" class="col-form-label">Клиент</label>
            <select id="client" name="client" id="" class="select2 form-control">
              <? if(!empty($clients)){
                foreach($clients as $client){?>
                  <option value="<?=$client->id;?>"><?=$client->name;?></option>
                <?}
              }?>
            </select>
          </div>
          <?
          if($this->session->get('logined')->role == 'admin'){?>
            <div class="form-group col-md-6">
              <label for="company" class="col-form-label">Операционист</label>
              <select class="select2 select2-multiple form-control" multiple="multiple" multiple data-placeholder="Введите операциониста" name="author[]">
                  <? if(!empty($operators)){
                    foreach($operators as $opera){?>
                      <option value="<?=$opera->id;?>"><?=$opera->login;?></option>
                    <?}
                  }?>
              </select>
            </div>
          <?}?>
          
          <div class="col-12"><label class="col-form-label">Юридическая информация</label></div>
        </div>
        <div class="form-row">
          <div class="form-group col-md-6">
            <label for="inn1" class="col-form-label">ИНН:</label>
            <input type="text" 
                   class="form-control" 
                   name="inn" 
                   id="inn1" 
                   placeholder="Введите ИНН" 

                   data-inputmask="'mask': '9999999999[99]'"
                   data-inputmask-clearmaskonlostfocus="true"
                   data-inputmask-regex="^[\d+]{10,12}$"
                   
                   data-parsley-required-message="Введите ИНН." 
                   data-parsley-pattern="^[\d+]{10,12}$" 
                   data-parsley-pattern-message="ИНН должен содержать 10 или 12 цифр." 
                   data-parsley-required 
                   >
          </div>
          <div class="form-group col-md-6">
            <label for="kpp1" class="col-form-label">КПП:</label>
            <input type="text" 
                   class="form-control" 
                   name="kpp" 
                   id="kpp1" 
                   placeholder="Введите КПП" 

                   data-inputmask="'mask': '999999999'"
                   data-inputmask-clearmaskonlostfocus="true"
                   data-inputmask-regex="^([0-9]{9})?$"
                   
                   data-parsley-required-message="Введите КПП." 
                   data-parsley-pattern="^([0-9]{9})?$" 
                   data-parsley-pattern-message="КПП должен содержать 9 цифр." 
                   data-parsley-required
                   >
          </div>
        </div>
        <div class="form-row">
          <div class="form-group col-md-6">
            <label for="ogrn1" class="col-form-label">ОГРН:</label>
            <input type="text" 
                   class="form-control" 
                   name="ogrn" 
                   id="ogrn1" 
                   placeholder="Введите ОГРН" 

                   data-inputmask="'mask': '9999999999999'"
                   data-inputmask-clearmaskonlostfocus="true"
                   data-inputmask-regex="^([0-9]{13})?$"
                   
                   data-parsley-required-message="Введите ОГРН." 
                   data-parsley-pattern="^([0-9]{13})?$" 
                   data-parsley-pattern-message="ОГРН должен содержать 13 цифр." 
                   data-parsley-required 
                   >
          </div>
          <!-- <div class="form-group col-md-6">
            <label for="checking-account" class="col-form-label">Расчётный счёт:</label>
            <input type="text" 
                   class="form-control" 
                   name="payment_account" 
                   id="checking-account"
                   placeholder="Введите РС" 

                   data-inputmask="'mask': '99999999999999999999'"
                   data-inputmask-clearmaskonlostfocus="true"
                   data-inputmask-regex="^([0-9]{20})?$"

                   data-parsley-required-message="Введите расчетный счет." 
                   data-parsley-pattern="^([0-9]{20})?$" 
                   data-parsley-pattern-message="РС должен содержать 20 цифр." 
                   data-parsley-required
                   >
          </div> -->
        </div>
        <div class="form-row">
            <div class="form-group col-md-12">
              <label for="text" class="col-form-label">Комментарий</label>
              <textarea class="form-control" rows="5" style="resize: none;" name="comment" id="text" placeholder="Введите комментарий"></textarea>
            </div>
        </div>

        <div class="form-row">
          <div class="form-group col-12">
            <label class="col-form-label">Добавить документы</label>
            <input id="in-enter1" type="file" name="company_docs_input" class="dropify" data-allowed-file-extensions="*" data-max-file-size="50M"/>
            <!-- <ul class="nav nav-tabs nav-justified border-0">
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
            </ul> -->
            <!-- <div class="tab-content border-0 p-0">
              <div role="tabpanel" class="tab-pane fade active show" id="home3">
                <br>
                <input id="in-enter1" type="file" name="company_docs_input" class="dropify" data-allowed-file-extensions="*" data-max-file-size="50M"/>
              </div>
              <div role="tabpanel" class="tab-pane fade" id="profile3">
                <br>
                <input id="in-exit1" type="file" name="company_docs_output" class="dropify" data-allowed-file-extensions="*" data-max-file-size="5M"/>
              </div>
            </div> -->
          </div>
        </div>
        <button type="submit"  name="send-edit-company" value="1" class="btn btn-block btn--md btn-primary waves-effect waves-light">Сохранить</button>
        <button type="submit" name="send-delete-company" value="1"  class="btn btn-block btn--md btn-danger waves-effect waves-light">Удалить</button>
      </form>
    </div>
  </div>
</div>