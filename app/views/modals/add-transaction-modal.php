<div class="modal fade bd-example-modal-lg add-transaction-modal modal-add"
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

            <!-- ****************** ВХОД ******************  -->

            <div role="tabpanel" class="tab-pane fade active show" id="tab-transaction-1">
              <br>
              <form name="" action="" method="post" enctype="multipart/form-data" id="add-transaction-form-enter">
                <input type="hidden" name="type" value="input">

                <div class="form-row">
                  <div class="form-group col-md-6">
                    <label for="inputDate1" class="col-form-label">Дата проведения</label>
                    <input class="form-control" 
                           id="inputDate1" 
                           type="date" 
                           name="event_date" 
                           >
                  </div>
                  <!-- <div class="form-group col-md-6"> -->
                    <!-- DEAL -->
                    <!-- <label for="deal-name" class="col-form-label">Сделка</label>
                    <? if(isset($deal)): ?>
                      <select disabled id="deal1" name="deal" id="" class="select2 form-control">
                            <option value="<?=$deal->id;?>"><?=$deal->deal_name;?></option>
                      </select>     
                      <input type="hidden" name="deal" value="<?=$deal->id;?>">    
                    <? else:?>
                    <select id="deal1" name="deal" id="" class="select2 form-control">
                      <? if(!empty($deals)){
                        foreach($deals as $deal1){?>
                          <option value="<?=$deal1->id;?>"><?=$deal1->name;?></option>
                        <?}
                      }?>              
                    </select>        
                    <? endif;?>  -->           
                  <!-- </div> -->
                  <div class="form-group col-md-6">
                      <label for="company" class="col-form-label">Компания</label>
                      <select id="company" 
                              name="company" 
                              class="select2 form-control" 
                              tabindex="0" 
                              aria-hidden="false"
                              >
                            <? if(!empty($companies)){
                              foreach($companies as $id => $name){?>
                                <option value="<?=$id;?>"><?=$name;?></option>
                              <?}
                            }?>     
                      </select>
                  </div>
                </div>

                <div class="form-row">
                  <div class="form-group col-md-6">
                    <label for="name" class="col-form-label">Компания клиента</label>
                    <select id="clients_company" name="clients_company" id="" class="select2 form-control" data-parsley-error-message="Выберете название компании." data-parsley-required>
                      <? if(!empty($clients_company)){
                        foreach($clients_company as $id => $name){?>
                          <option value="<?=$id;?>"><?=$name;?></option>
                        <?}
                      }?>
                    </select>
                  </div>
                  <!-- <div class="form-group col-md-6">
                    <label for="contr-agent" class="col-form-label">Контрагент</label>
                    <select id="kontragent" 
                            name="kontragent" 
                            class="select2 form-control" 
                            tabindex="0" 
                            aria-hidden="false"
                            >
                        <? if(!empty($kontragents)){
                          foreach($kontragents as $id => $name){?>
                            <option value="<?=$id;?>"><?=$name;?></option>
                          <?}
                        }?> 
                    </select>
                  </div> -->
                  <div class="form-group col-md-6">
                    <label for="sum" class="col-form-label">Сумма</label>
                    <input type="number" 
                           class="form-control" 
                           name="summa" 
                           id="sum" 
                           placeholder="Введите сумму" 
                           >
                  </div>
                </div>

                <div class="form-row">
                  <div class="form-group col-md-6">
                    <label for="name" class="col-form-label">Клиент</label>
                    <select id="client" 
                            name="client" 
                            class="select2 form-control" 
                            tabindex="0" 
                            aria-hidden="false">
                        <? if(!empty($clients)){
                          foreach($clients as $id => $name){?>
                            <option value="<?=$id;?>"><?=$name;?></option>
                          <?}
                        }?>
                    </select>
                  </div>

                  <? if($this->session->get('logined')->role == 'admin'){?>
                  <div class="form-group col-md-6">
                    <label for="commission" class="col-form-label">Комиссия %</label>
                    <input type="text" 
                          value="<?=isset($deal)?$deal->komissia:'';?>"
                           class="form-control" 
                           name="komissia" 
                           id="commission"
                           placeholder='Введите комиссию в %' 

                           data-inputmask="'mask': '9[9][9]'"
                           data-inputmask-clearmaskonlostfocus="true"
                           data-inputmask-regex="^[0-9][0-9]?$|^100$"

                           data-parsley-required-message="Введите комиссию 0-100." 
                           data-parsley-pattern="^[0-9][0-9]?$|^100$" 
                           data-parsley-pattern-message="Комиссия 0-100" 
                           >
                  </div>
                  <?}?>
                </div>

                <div class="form-row">
                  <div class="form-group col-md-6">
                    <label for="company" class="col-form-label">Основание платежа</label>
                    <input type="text" 
                           class="form-control" 
                           name="osnovanie_platezha" 
                           placeholder="Введите основание платежа" 
                           data-parsley-error-message="Введите основание платежа." 
                           >
                  </div>
                  <div class="form-group col-md-6">
                    <label for="contract" class="col-form-label">Договор</label>
                    <select id="contract" 
                            name="dogovor" 
                            class="select2 form-control" 
                            tabindex="0" 
                            aria-hidden="false">
                      <? if(!empty($dogovors)){
                          foreach($dogovors as $id => $number){?>
                            <option value="<?=$id;?>"><?=$number;?></option>
                          <?}
                        }?>                    
                      </select>
                  </div>
                </div>

                <div class="form-row">
                  <!-- <div class="form-group col-md-6">
                    <label for="to-issue" class="col-form-label">К Выдаче</label>
                    <input type="text"
                           id="to-issue" 
                           class="form-control" 
                           name="k_vydache" 
                           placeholder="К Выдаче" 
                           data-parsley-error-message="К Выдаче." 
                           >
                  </div> -->
                  <!-- <div class="form-group col-md-6">
                    <label for="commission-rub" class="col-form-label">Комиссии руб</label>
                    <input type="text" 
                           id="commission-rub"
                           class="form-control" 
                           name="komissii_rub" 
                           placeholder="Комиссии руб" 
                           >
                  </div> -->
                </div>
                <div class="form-row">
                  <!-- <div class="form-group col-md-6">
                    <label for="date-to-issue" class="col-form-label">Дата выдачи</label>
                    <input type="text" 
                           id="date-to-issue"
                           class="form-control" 
                           name="data_vydachi" 
                           placeholder="Дата выдачи" 
                           >
                  </div> -->
                </div>
                <div class='form-row'>
                  <div class="form-group col-md-6">
                    <div class="checkbox">
                        <input id="issued" 
                              name="vydano" 
                               type="checkbox"  
                               value="1" 
                               data-parsley-multiple="issued">
                        <label for="issued">Выдано</label>
                    </div>
                    <div class="checkbox">
                        <input id="cover-made" 
                               type="checkbox" 
                               name="zakryvayushchie_sdelany"  
                               value="1" 
                               data-parsley-multiple="cover-made">
                        <label for="cover-made">Закрывающие сделаны</label>
                    </div>
                    <div class="checkbox">
                        <input id="closing sent" 
                               type="checkbox" 
                               value="1" 
                               name="zakryvayushchie_otpravleny" 
                               data-parsley-multiple="closing sent">
                        <label for="closing sent">Закрывающие отправлены</label>
                    </div>
                  </div>
                </div>
                <div class="form-row">
                  <div class="form-group col-12">
                    <label for="text" class="col-form-label">Комментарий</label>
                    <textarea class="form-control" rows="5" style="resize: none;" name="commentari" id="text" placeholder="Введите комментарий"></textarea>
                  </div>
                </div>
                <button type="submit" name="send-new-transaction-input" value="input" class="btn btn-block btn--md btn-primary waves-effect waves-light">Добавить
                    транзакцию
                </button>
              </form>
            </div>

            <!-- ****************** ВЫХОД ******************  -->
            
            <div role="tabpanel" class="tab-pane fade" id="tab-transaction-2">
              <br>
                <form name="" action="" method="post" enctype="multipart/form-data" id="add-transaction-form-outer">
                  <input type="hidden" name="type" value="output">
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="inputDate2" class="col-form-label">Дата проведения</label>
                            <input class="form-control" 
                                   id="inputDate2" 
                                   type="date" 
                                   name="event_date" 
                                   data-parsley-error-message="Введите дату проведения" 
                                   >
                        </div>
                        <div class="form-group col-md-6">
                            <label for="company" class="col-form-label">Компания</label>
                            <select id="company" 
                                    name="company" 
                                    class="select2 form-control" 
                                    data-parsley-error-message="Введите компанию." 
                                    tabindex="0" 
                                    aria-hidden="false"
                                    >
                                    <? if(!empty($companies)){
                                      foreach($companies as $id => $name){?>
                                        <option value="<?=$id;?>"><?=$name;?></option>
                                      <?}
                                    }?>    
                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="sum2" class="col-form-label">Сумма</label>
                            <input type="number" 
                                   class="form-control" 
                                   name="summa" 
                                   id="sum2" 
                                   placeholder="Введите сумму" 
                                   data-parsley-error-message="Введите сумму." 
                                   >
                        </div>
                        <div class="form-group col-md-6">
                            <label for="course" class="col-form-label">Курс</label>
                            <input type="text" 
                                   class="form-control" 
                                   name="course" 
                                   id="course"
                                   placeholder='Введите курс' 
                                   data-parsley-required-message="Введите курс." 
                                   data-parsley-pattern="^[0-9,.;]+$" 
                                   data-parsley-pattern-message="Только цифры." 
                                  >
                        </div>
                    </div>
                    <div class="form-row">
                      <div class="form-group col-md-6">
                          <label for="contract-number" class="col-form-label">Номер контракта</label>
                          <input class="form-control" 
                                 id="contract-number" 
                                 type="text" 
                                 name="nomer_kontrakta" 
                                 data-parsley-error-message="Введите номер контракта"  
                                 >
                      </div>
                    </div>
                    <div class='form-row'>
                        <div class="form-group col-md-6">
                          <div class="checkbox">
                              <input id="sending" 
                                     type="checkbox" 
                                     name="otpravleno"  
                                     value="1" 
                                     data-parsley-multiple="sending">
                              <label for="sending">Отправлено</label>
                          </div>
                          <div class="checkbox">
                              <input id="check" 
                                     type="checkbox" 
                                     name="otmecheno" 
                                     value="1"  
                                     data-parsley-multiple="check">
                              <label for="check">Отмечено</label>
                          </div>
                        </div>
                      </div>
                    <!-- <div class="form-row">
                        <div class="form-group col-12">
                            <label for="text2" class="col-form-label">Комментарий</label>
                            <textarea class="form-control" rows="5" style="resize: none;" name="commentari" id="text2" placeholder="Введите комментарий"></textarea>
                        </div>
                    </div> -->
                    <button type="submit" name="send-new-transaction-output" value="1" class="btn btn-block btn--md btn-primary waves-effect waves-light">Добавить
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
