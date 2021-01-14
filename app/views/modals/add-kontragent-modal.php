<!-- ADD KONTRAGENT MODAL/FORM -->
<div class="modal fade bd-example-modal-lg add-kontragent-modal"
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
      <form id="add-kontragent-form"  name="" action="" method="post" enctype="multipart/form-data">
        <div class="form-row">
          <div class="form-group col-md-6">
            <label for="company" class="col-form-label">Название контрагента</label>
            <input type="text" class="form-control" name="name" id="company" placeholder='Введите название контрагента' data-parsley-error-message="Введите название контрагента." required>
          </div>
          <div class="col-12"><label class="col-form-label">Юридическая информация</label></div>
        </div>
        <div class="form-row">
          <div class="form-group col-md-6">
<!--             <label for="inn" class="col-form-label">ИНН:</label>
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
                   > -->
                   <label class="col-form-label" for="company_address">Адрес компании:</label>
                   <textarea class="form-control"  name="company_address" id="company_address" cols="3" rows="10"></textarea>
          </div>
          <div class="form-group col-md-6">
            <!-- <label for="kpp" class="col-form-label">КПП:</label>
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
                   > -->
                   <label class="col-form-label" for="bank">Банк продавца:</label>
                   <input class="form-control"  type="text" value="" name="bank" id="bank" placeholder="">
          </div>
        </div>
        <div class="form-row">
          <div class="form-group col-md-6">
            <!-- <label for="ogrn" class="col-form-label">ОГРН:</label>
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
                   > -->
                   <label class="col-form-label" for="swift_code">SWIFT код:</label>
                   <input class="form-control"  type="text" value="" name="swift_code" id="swift_code" placeholder="">                   
          </div>
          <div class="form-group col-md-6">
            <!-- <label for="checking-account2" class="col-form-label">Расчётный счёт:</label>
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
                   > -->
                   <label class="col-form-label" for="bank_address">Адрес банка:</label>
                   <input class="form-control"  type="text" value="" name="bank_address" id="bank_address" placeholder="">                   
          </div>
        </div>
        <div class="form-row">
          <div class="form-group col-md-6">
               <label  class="col-form-label"  for="nomer_cheta">Номер счета:</label>
               <input  class="form-control"   type="text" value="" name="nomer_cheta" id="nomer_cheta" placeholder="">
          </div>
        </div>

        <div class="form-row">
          <div class="form-group col-12">
            <label class="col-form-label">Добавить документы</label>
            <input id="in-exit" type="file" name="kontragent_docs_output" class="dropify" data-allowed-file-extensions="*"
                       data-max-file-size="50M"/>
          </div>
        </div>
        <button type="submit"  name="send-new-kontragent" value="1" class="btn btn-block btn--md btn-primary waves-effect waves-light">Добавить контрагента
        </button>
      </form>

    </div>
  </div>
</div>