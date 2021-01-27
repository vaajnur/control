<?php $this->load->view('layouts/header_view'); ?>

      <div class=container-fluid>
        <!-- start page title -->
        <div class=row>
            <div class=col-12>
                <div class=page-title-box d-flex align-items-center justify-content-between>
                    <h4 class=page-title>migrations</h4>

                      <? //debug($);?>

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


<?php echo get_js('vendor.min'); ?>
<?php echo get_js('libs/jquery-knob/jquery.knob.min'); ?>
<?php echo get_js('libs/dropify/dropify.min'); ?>
<?php echo get_js('pages/form-fileupload.init'); ?>
<link href=https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css rel=stylesheet />
<script src=/public/js/libs/select2/select2.js></script>
<script src=/public/js/libs/jquery.inputmask.js></script>
<?php echo get_js('script'); ?>

<?php $this->load->view('layouts/footer_view'); ?>
			
