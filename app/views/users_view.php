<?php $this->load->view('layouts/header_view'); ?>

    <div class="content-page">
    <div class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="page-title-box d-flex align-items-center justify-content-between">
              <h4 class="page-title">Пользователи</h4>
              <div class="page-title-right">
                <button
                    type="button"
                    data-toggle='modal'
                    data-target='.modal-add-user'
                    class="btn btn-block btn--md btn-primary waves-effect waves-light add-user-btn">Добавить
              пользователя
            </button>
              </div>
            </div>
          </div>
        </div>

          <div class="col-12">
              <?if(!empty($mess)){?>
                <div class="alert alert-<?=$mess['type'];?>"><?=$mess['text'];?></div>
              <?}?>
          </div>

        <div class='row'>
          <div class='col-12 pt-2'>
            <div class='card-box'>
              <table id="datatable-clients"
                     class="table w-100 table-bordered table-editable-users dt-responsive nowrap dataTable no-footer dtr-inline">
                <thead>
                <tr>
                  <th>#</th>
                  <th>Логин</th>
                  <th>Роль</th>
                </tr>
                </thead>
                <tbody>

                <? if(!empty($users)){?>
                  <? foreach($users as $user){?>
                  <tr>
                    <td><?=$user->id;?></td>
                    <td><?=$user->login;?></td>
                    <td><?=$user->role;?></td>
                  </tr>
                  <?}?>  
                <?}?>
                </tbody>
              </table>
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

<!-- ADD TRANSACTION MODAL/FORM -->
<? include 'modals/add-user-modal.php';?>
<!-- EDIT TRANSACTION MODAL/FORM -->
<? include 'modals/edit-user-modal.php';?>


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