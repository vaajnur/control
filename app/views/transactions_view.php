<?php $this->load->view('layouts/header_view'); ?>

      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="page-title-box d-flex align-items-center justify-content-between">
              <h4 class="page-title">Транзакции</h4>
              <div class="page-title-right">
                <button
                        type="button"
                        class="btn btn-primary waves-effect width-md waves-light"
                        data-toggle="modal"
                        data-target=".add-transaction-modal"
                >Добавить
                </button>
              </div>
            </div>
          </div>

          <div class="col-12">
              <?if(!empty($mess)){?>
                <div class="alert alert-<?=$mess['type'];?>"><?=$mess['text'];?></div>
              <?}?>
          </div>

          <div class="col-12 mb-3">
            <div class="btn-group btn-group-years m-b-10">
              <a href="#" data-year="2020" class="btn btn-outline-dark  waves-effect waves-light">2020</a>
              <a href="#" data-year="2021" class="btn btn-outline-dark waves-effect waves-light">2021</a>
            </div>
          </div>
          <div class="col-12 mb-3">
            <div class="btn-group btn-group-months m-b-10">
              <a href="#" data-month="1" class="btn btn-outline-dark waves-effect waves-light">Январь</a>
              <a href="#" data-month="2" class="btn btn-outline-dark waves-effect waves-light">Февраль</a>
              <a href="#" data-month="3" class="btn btn-outline-dark waves-effect waves-light">Март</a>
              <a href="#" data-month="4" class="btn btn-outline-dark waves-effect waves-light">Апрель</a>
              <a href="#" data-month="5" class="btn btn-outline-dark waves-effect waves-light">Май</a>
              <a href="#" data-month="6" class="btn btn-outline-dark waves-effect waves-light">Июнь</a>
              <a href="#" data-month="7" class="btn btn-outline-dark waves-effect waves-light">Июль</a>
              <a href="#" data-month="8" class="btn btn-outline-dark waves-effect waves-light">Август</a>
              <a href="#" data-month="9" class="btn btn-outline-dark waves-effect waves-light">Сентябрь</a>
              <a href="#" data-month="10" class="btn btn-outline-dark waves-effect waves-light">Октябрь</a>
              <a href="#" data-month="11" class="btn btn-outline-dark waves-effect waves-light">Ноябрь</a>
              <a href="#" data-month="12" class="btn btn-outline-dark waves-effect waves-light">Декабрь</a>
            </div>
          </div>
          <div class="col-12">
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
            <div class="tab-content trans-cont1-ajax border-0 p-0">
              <!-- //////////////////////// INPUT ////////////////////////  -->
              <div role="tabpanel" class="tab-pane fade active show" id="home4">
                <br>
                <div class="row">
                  <div class="col-12">
                    <div class="card">
                      <div class="">
                        <div class="table-responsive">
                          <table class="table table-centered mb-0 table-editable-transaction-in">
                            <thead>
                            <tr>
                              <th>#</th>
                              <th>Дата </th>
                              <th>Компания </th>
                              <th>Сумма </th>
                              <!-- <th>Контрагент </th> -->
                              <th>Компании клиента </th>
                              <th>Клиент </th>
                              <th>Комиссия </th>
                              <th>Основание платежа </th>
                              <th>Договор </th>
                              <th>К Выдаче </th>
                              <th>Дата выдачи </th>
                              <th>Выдано </th>
                              <th>Комментарий </th>
                              <th>Комиссии руб. </th>
                              <th>Закрывающие сделаны </th>
                              <th>Закрывающие отправлены </th>
                            </tr>
                            </thead>



                            <tbody>
                              <? if(!empty($transactions_in)){
                                // var_dump($transactions_in);
                                foreach($transactions_in as $trans_in){?>
                                  <tr>
                                    <td><?=$trans_in->id;?></td>
                                    <td><?=$trans_in->event_date;?></td>
                                    <td><?=$trans_in->company_name;?></td>
                                    <td><?=$trans_in->summa;?> </td>
                                    <td><?=$trans_in->clients_company;?></td>
                                    <td><?=$trans_in->client_name;?></td>
                                    <td><?=$trans_in->komissia;?> </td>
                                    <td><?=$trans_in->osnovanie_platezha;?> </td>
                                    <td><?=$trans_in->dogovor_number;?> </td>
                                    <td><?=$trans_in->k_vydache;?> </td>
                                    <td><?=$trans_in->data_vydachi;?> </td>
                                    <td><?=$trans_in->vydano;?> </td>
                                    <td><?=$trans_in->commentari;?> </td>
                                    <td><?=$trans_in->komissii_rub;?></td>
                                    <td><?=$trans_in->zakryvayushchie_sdelany;?></td>
                                    <td><?=$trans_in->zakryvayushchie_otpravleny;?></td>
                                    <!-- <td><?=$trans_in->deal_name;?></td> -->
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
              <!-- ///////////////////// OUTPUT //////////////// -->
              <div role="tabpanel" class="tab-pane fade" id="profile4">
                <br>
                <div class="row">
                  <div class="col-12">
                    <div class="card">
                      <div class="card-body">
                        <div class="table-responsive">
                          <table class="table table-centered mb-0 table-editable-transaction-out">
                            <thead>
                            <tr>
                              <th>#</th>
                              <th>Дата </th>
                              <th>Компания </th>
                              <th>Сумма </th>
                              <th>Курс </th>
                              <th>Номер контракта </th>
                              <th>Отправлено  </th>
                              <th>Отмечено </th>
                            </tr>
                            </thead>

                            <tbody>
                              <? if(!empty($transactions_out)){
                                // var_dump($transactions_out);
                                foreach($transactions_out as $trans_out){?>
                                  <tr>
                                    <td><?=$trans_out->id;?></td>
                                    <td><?=$trans_out->event_date;?></td>
                                    <td><?=$trans_out->company_name;?></td>
                                    <td><?=$trans_out->summa;?></td>
                                    <td><?=$trans_out->course;?></td>
                                    <td><?=$trans_out->nomer_kontrakta;?></td>
                                    <td><?=$trans_out->otpravleno;?></td>
                                    <td><?=$trans_out->otmecheno;?></td>
                                    <!-- <td><?=$trans_out->client_name;?></td> -->
                                    <!-- <td><?=$trans_out->kontragent_name;?></td> -->
                                    <!-- <td><?=$trans_out->deal_name;?></td> -->
                                    <!-- <td><?=$trans_out->document;?></td> -->
                                    <!-- <td><?=$trans_out->commentari;?></td> -->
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

  <select id="deals" name="deals" id="" class="d-none">
    <? if(!empty($deals)){
      echo json_encode($deals);
    }?>
  </select>

  <select id="client" name="client" id="" class="d-none">
    <? if(!empty($clients)){
      echo json_encode($clients);
    }?>
  </select>

  <select id="company" name="company" id="" class="d-none">
    <? if(!empty($companies)){
      echo json_encode($companies);
    }?>              
  </select>
  
  <select id="clients_company" name="clients_company" id="" class="d-none">
    <? if(!empty($clients_company)){
      echo json_encode($clients_company);
    }?>              
  </select>

  <select id="kontragent" name="kontragent" id="" class="d-none">
    <? if(!empty($kontragents)){
      echo json_encode($kontragents);
    }?>  
  </select>

  <select id="dogovor" name="dogovor" id="" class="d-none">
    <? if(!empty($dogovors)){
      echo json_encode($dogovors);
    }?>  
  </select>

<!-- ADD TRANSACTION MODAL/FORM -->
<? include 'modals/add-transaction-modal.php';?>
<!-- EDIT TRANSACTION MODAL/FORM -->
<? include 'modals/edit-transaction-modal.php';?>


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