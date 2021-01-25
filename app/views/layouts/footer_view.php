<?php echo get_js('app'); ?>


<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title" id="myModalLabel">Подтверждение удаления</h4>
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
      </div>
      <div class="modal-body">
        Вы действительно хотите удалить?<br>
      </div>
      <div class="modal-footer" style="text-align: left;">
        <button type="button" class="btn btn-primary delete-product">Да</button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Нет</button>
      </div>
    </div>
  </div>
</div>

<script src="/public/js/libs/parsleyjs/parsley.min.js"></script>
<script src="/public/js/libs/jquery.inputmask.js"></script>
</body>
</html>