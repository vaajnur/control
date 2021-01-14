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
                    <input class="form-control" id="inputDate1" type="date" name="event_date" data-parsley-error-message="Введите дату." required>
                  </div>
                  <div class="form-group col-md-6">
                    <!-- DEAL -->
                    <label for="deal-name" class="col-form-label">Сделка</label>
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
                    <? endif;?>            
                  </div>
                </div>
                <div class="form-row">
                  <div class="form-group col-md-6">
                    <label for="sum" class="col-form-label">Сумма</label>
                    <input type="number" class="form-control" name="summa" id="sum" placeholder="Введите сумму" data-parsley-error-message="Введите сумму." required>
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
                           data-parsley-required
                           >
                  </div>
                  <?}?>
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
                            <input class="form-control" id="inputDate2" type="date" name="event_date" data-parsley-error-message="Введите дату проведения" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="deal-name2" class="col-form-label">Сделка</label>
                            <!-- DEAL -->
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
                              <? endif;?>  
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="sum2" class="col-form-label">Сумма</label>
                            <input type="number" class="form-control" name="summa" id="sum2" placeholder="Введите сумму" data-parsley-error-message="Введите сумму." required>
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
                                   data-parsley-required
                                  >
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-12">
                            <label for="text2" class="col-form-label">Комментарий</label>
                            <textarea class="form-control" rows="5" style="resize: none;" name="commentari" id="text2" placeholder="Введите комментарий"></textarea>
                        </div>
                    </div>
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
