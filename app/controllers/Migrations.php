<?php defined('DIRECT') OR exit('No direct script access allowed');

class migrations extends Controller 
{
	public function __construct()
	{
		parent::__construct();
	}

	public function index()
	{	
		if($this->session->get('logined') == false){
			redirect('/login');
		}

		if($this->session->get('logined')->role != 'admin'){
			redirect('/');
		}else{
			$this->asset->set_title('migrations - Контрол');
			$this->load->model('migrations_model', 'migrations', '');
			$data1 = [];
			$data1['migrations'] = $this->migrations->getmigrations();
			$this->load->view('migrations_view', $data1);
		}
	}
}
			
