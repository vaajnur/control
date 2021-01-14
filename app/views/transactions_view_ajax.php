<div class="tab-content border-0 p-0 trans-cont1-ajax">
  <!-- in -->
  <div role="tabpanel" class="tab-pane fade" id="home4">
    <br>
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-centered mb-0 table-editable-transaction">
                <thead>
                <tr>
                  <th>#</th>
                  <th>Дата проведения</th>
                  <!-- <th>Клиент</th>
                  <th>Компания</th>
                  <th>Контрагент</th> -->
                  <th>Сделка</th>
                  <th>Основание (документ)</th>
                  <th>Сумма</th>
                  <th>Комиссия %</th>
                  <th>Комментарий</th>
                </tr>
                </thead>

                <tbody>
                  <? if(!empty($transactions_in)){
                    // var_dump($transactions_in);
                    foreach($transactions_in as $trans_in){?>
                      <tr>
                        <td><?=$trans_in->id;?></td>
                        <td><?=$trans_in->event_date;?></td>
                        <!-- <td><?=$trans_in->client_name;?></td>
                        <td><?=$trans_in->company_name;?></td>
                        <td><?=$trans_in->kontragent_name;?></td> -->
                        <td><?=$trans_in->deal_name;?></td>
                        <td>№ <?=$trans_in->document;?>  от <?=$trans_in->event_date;?></td>
                        <td><?=$trans_in->summa;?> </td>
                        <td><?=$trans_in->komissia;?> </td>
                        <td><?=$trans_in->commentari;?></td>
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
  <!-- output -->
  <div role="tabpanel" class="tab-pane fade" id="profile4">
    <br>
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-centered mb-0 table-editable-transaction">
                <thead>
                <tr>
                  <th>#</th>
                  <th>Дата проведения</th>
                  <!-- <th>Клиент</th>
                  <th>Компания</th>
                  <th>Контрагент</th> -->
                  <th>Сделка</th>
                  <th>Основание (документ)</th>
                  <th>Сумма</th>
                  <th>Комиссия</th>
                  <th>Комментарий</th>
                </tr>
                </thead>

                <tbody>
                  <? if(!empty($transactions_out)){
                    // var_dump($transactions_out);
                    foreach($transactions_out as $trans_out){?>
                      <tr>
                        <td><?=$trans_out->id;?></td>
                        <td><?=$trans_out->event_date;?></td>
                        <!-- <td><?=$trans_out->client_name;?></td>
                        <td><?=$trans_out->company_name;?></td>
                        <td><?=$trans_out->kontragent_name;?></td> -->
                        <td><?=$trans_out->deal_name;?></td>
                        <td>№ <?=$trans_out->document;?>  от <?=$trans_out->event_date;?></td>
                        <td><?=$trans_out->summa;?></td>
                        <td><?=$trans_out->komissia;?></td>
                        <td><?=$trans_out->commentari;?></td>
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

  <select id="deals" name="deals" id="" class="d-none">
    <? if(!empty($deals)){
      $deals1 = [];
      array_walk($deals, function($item) use(&$deals1){ $deals1[$item->id] = $item->name;});
      echo json_encode($deals1);
    }?>
  </select>

  <select id="client" name="client" id="" class="d-none">
    <? if(!empty($clients)){
      $clients1 = [];
      array_walk($clients, function($item) use(&$clients1){ $clients1[$item->id] = $item->name;});
      echo json_encode($clients1);
    }?>
  </select>

  <select id="company" name="company" id="" class="d-none">
    <? if(!empty($companies)){
      $companies1 = [];
      array_walk($companies, function($item) use(&$companies1){ $companies1[$item->id] = $item->name;});
      echo json_encode($companies1);
    }?>              
  </select>

  <select id="kontragent" name="kontragent" id="" class="d-none">
    <? if(!empty($kontragents)){
      $kontragents1 = [];
      array_walk($kontragents, function($item) use(&$kontragents1){ $kontragents1[$item->id] = $item->name;});
      echo json_encode($kontragents1);
    }?>  
  </select>