#!/bin/bash

name=$1
controller='app/controllers/'${name^}'.php'
model='app/models/'${name^}'_model.php'
view='app/views/'$name'_view.php'

		if ! echo "<?php defined('DIRECT') OR exit('No direct script access allowed');

class $name extends Controller 
{
	public function __construct()
	{
		parent::__construct();
	}

	public function index()
	{	
		if(\$this->session->get('logined') == false){
			redirect('/login');
		}

		if(\$this->session->get('logined')->role != 'admin')
			redirect('/');
		\$this->asset->set_title('$name - Контрол');
		\$this->load->model('${name}_model', '$name', '');
		\$data1 = [];
		\$data1['$name'] = decryptVals(\$this->$name->get$name());
		\$this->load->view('${name}_view', \$data1);
	}
}
			" > $controller
		then
			echo -e $"There is an ERROR create $controller file"
			exit;
		else
			echo -e $"\n controller Created\n"
		fi

## ################################################################ MODEL

		if ! echo "<?php defined('DIRECT') OR exit('No direct script access allowed');

class ${name}_model extends Model
{
	public function get$name()
	{
		// return \$this->db->get('$name')->results();
	}
}
			" > $model
		then
			echo -e $"There is an ERROR create $model file"
			exit;
		else
			echo -e $"\n model Created\n"
		fi


# ################################################# VIEW

		if ! echo "<?php \$this->load->view('layouts/header_view'); ?>

      <div class="container-fluid">
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-flex align-items-center justify-content-between">
                    <h4 class="page-title">$name</h4>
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


<?php echo get_js('vendor.min'); ?>
<?php echo get_js('libs/jquery-knob/jquery.knob.min'); ?>
<?php echo get_js('libs/dropify/dropify.min'); ?>
<?php echo get_js('pages/form-fileupload.init'); ?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css" rel="stylesheet" />
<script src="/public/js/libs/select2/select2.js"></script>
<script src="/public/js/libs/jquery.inputmask.js"></script>
<?php echo get_js('script'); ?>

<?php \$this->load->view('layouts/footer_view'); ?>
			" > $view
		then
			echo -e $"There is an ERROR create $view file"
			exit;
		else
			echo -e $"\n view Created\n"
		fi


echo 'please add route for final actions!'