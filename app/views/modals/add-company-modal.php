<div class="modal fade bd-example-modal-lg add-company-modal"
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

      <h2 class="text-center">Добавить компанию</h2>
      <br>
      <form id="add-company-form"  name="" action="" method="post" enctype="multipart/form-data">
        <div class="form-row">
          <div class="form-group col-md-6">
            <label for="company" class="col-form-label">Название компании</label>
            <input type="text" class="form-control" name="name" id="company" placeholder='Введите название компании' data-parsley-error-message="Введите название компании." required>
          </div>

                  <? //debug($operators);?>
          <?
          if($this->session->get('logined')->role == 'admin'){?>
            <div class="form-group col-md-6">
              <label for="company" class="col-form-label">Операционист</label>
              <select class="select2 select2-multiple form-control" multiple="multiple" multiple data-placeholder="Введите операциониста" name="author[]">
                  <?
                  if(!empty($operators)){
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
            <label for="inn" class="col-form-label">ИНН:</label>
            <input type="text" 
                   class="form-control" 
                   name="inn" 
                   id="inn" 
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
            <label for="kpp" class="col-form-label">КПП:</label>
            <input type="text" 
                   class="form-control" 
                   name="kpp" 
                   id="kpp" 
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
            <label for="ogrn" class="col-form-label">ОГРН:</label>
            <input type="text" 
                   class="form-control" 
                   name="ogrn" 
                   id="ogrn" 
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
            <label for="checking-account2" class="col-form-label">Расчётный счёт:</label>
            <input type="text" 
                   class="form-control" 
                   name="payment_account" 
                   id="checking-account2"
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
            <input id="in-enter" name="company_docs_input" type="file" class="dropify" data-allowed-file-extensions="*" data-max-file-size="50M"/>
            <!-- <div class="tab-content border-0 p-0">
              <div role="tabpanel" class="tab-pane fade active show" id="home2">
                <br>
                <input id="in-enter" name="company_docs_input" type="file" class="dropify" data-allowed-file-extensions="*" data-max-file-size="5M"/>
              </div>
              <div role="tabpanel" class="tab-pane fade" id="profile2">
                <br>
                <input id="in-exit" name="company_docs_output" type="file" class="dropify" data-allowed-file-extensions="*" data-max-file-size="5M"/>
               
              </div>
            </div> -->
          </div>
        </div>
        <button type="submit" name="send-new-company" value="1" class="btn btn-block btn--md btn-primary waves-effect waves-light">Добавить компанию
        </button>
      </form>

    </div>
  </div>
</div>