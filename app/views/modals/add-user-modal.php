<!-- modal ADD USER -->
<div class="modal fade bd-example-modal-lg modal-add-user"
     tabindex="-1"
     style="display: none;"
     aria-hidden="true">
  <div class="modal-dialog modal-sm">
    <div class="modal-content p-4 mh-100 h-100">
      <div class="float-right">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">×</span>
        </button>
      </div>
      <h3 class="text-center">Добавить пользователя</h3>
      <br>
      <form id="" name="" action="" method="post" enctype="multipart/form-data">
        <div class='row'>
          <div class='col-12'>
            <div class="form-row">
              <div class="form-group w-100">
                <label class="col-form-label w-100">Логин*:</label>
                <input name='login' type="text" class="form-control" placeholder="Логин" data-parsley-error-message="Введите логин." required required>
              </div>
              <!-- <div class="form-group w-100">
                <label class="col-form-label w-100">Имя</label>
                <input name='name' type="name" class="form-control" placeholder="Имя">
              </div> -->
              <div class="form-group w-100">
                <label class="col-form-label w-100">Пароль*:</label>
                <input name='password' type="password" class="form-control" placeholder="Пароль" data-parsley-error-message="Введите пароль." required required>
              </div>
              <div class="form-group w-100">
                <label class="col-form-label w-100">Роль*:</label>
                <select name="role" class="custom-select" data-parsley-error-message="Выберете роль." required required>
                  <option selected></option>
                  <option value="admin">admin</option>
                  <option value="operator">operator</option>
              </select>
              </div>
              <div class="form-group w-100 pt-2">
                <button  type="submit" name="send-new-user" value="1" class='btn btn-block btn-primary'>Сохранить</button>
                </button>
              </div>
            </div>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
</div>