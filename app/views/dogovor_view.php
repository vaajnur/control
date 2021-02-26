<?php $this->load->view('layouts/header_view'); ?>

      <div class=container-fluid>
        <!-- start page title -->
        <div class=row>
            <div class="col-12">
            <div class="page-title-box d-flex align-items-center justify-content-between">
              <h4 class="page-title">dogovor</h4>
              <div class="page-title-right">
                <button type="button" class="btn btn-primary waves-effect width-md waves-light" 
                data-toggle="modal" data-target=".add-contract-modal">Добавить
                </button>
              </div>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-12">
              <?if(!empty($mess)){?>
                <div class="alert alert-<?=$mess['type'];?>"><?=$mess['text'];?></div>
              <?}?>
          </div>
          <div class="col-12">
              <div class="card">
                <div class="table-responsive">
                  <table class="table table-striped mb-0" id="contracts-table">
                      <thead>
                      <tr>
                          <th>#</th>
                          <th>Номер договора</th>
                          <th>Дата</th>
                      </tr>
                      </thead>
                      <tbody>
                   <? if(!empty($dogovor)){
                    foreach($dogovor as $dog){
                      ?>
                      <tr>
                          <td><?=$dog->id;?></td>
                          <td><?=$dog->number;?></td>
                          <td><?=$dog->date1;?></td>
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
    <footer class=footer>
      <div class=container-fluid>
        <div class=row>
          <div class=col-md-6>
            2016 - 2020 &copy;
          </div>
        </div>
      </div>
    </footer>
  </div>
</div>


<div class="modal fade bd-example-modal-sm add-contract-modal" 
	 tabindex="-1" 
	 role="dialog" 
	 aria-modal="true" 
	 style="display: none;">
  <div class="modal-dialog modal-lg">
    <div class="modal-content p-4">
      <div class="float-right">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">×</span>
        </button>
      </div>

      <h2 class="text-center">Добавить договор</h2>
      <br>
      <form id="" name="" action="" method="post" enctype="multipart/form-data" novalidate="">
        <div class="form-row">
          <div class="form-group col-md-6">
            <label for="contract-number" class="col-form-label">Номер договора</label>
            <input type="text" 
        		   class="form-control" 
        		   name="number" 
        		   id="contract-number" 
        		   placeholder="Номер договора" 
        		   >
          </div>
          <div class="form-group col-md-6">
            <label for="inputDate1" class="col-form-label">Дата проведения</label>
            <input class="form-control" id="inputDate1" type="date" name="date1">
          </div>
        </div>
        <button type="submit" 
    			name="add-new-contract" 
    			value="1" 
    			class="btn btn-block btn--md btn-primary waves-effect waves-light"
    			>Добавить договор
        </button>
      </form>
    </div>
  </div>
</div>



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
			
