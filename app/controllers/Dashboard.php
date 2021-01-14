<?php defined('DIRECT') OR exit('No direct script access allowed');

class Dashboard extends Controller 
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
		
		$this->asset->set_title('Dashboard - Контрол');
		$this->load->model('Dashboard_model', 'Dashboard', '');
		$data1 = [];
		$data1['Dashboard'] = decryptVals($this->Dashboard->getDashboard());
		$this->load->view('Dashboard_view', $data1);
	}
}
			
