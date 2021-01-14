<?php defined('DIRECT') OR exit('No direct script access allowed');

class documents extends Controller 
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
		$this->asset->set_title('Документы - Контрол');		
		$this->load->model('documents_model', 'documents', '');
		$data1 = [];
		$data1['documents_by_deals'] = decryptVals($this->documents->getDocsByDeals());
		$data1['documents_by_company'] = decryptVals($this->documents->getDocsByCompany());
		$data1['documents_by_kontragent'] = decryptVals($this->documents->getDocsByKontragent());
		$this->load->view('documents_view', $data1);
	}

	public function delete(){
		$this->load->model('documents_model', 'documents', '');
		if($this->input->post('delete-doc') && $this->input->request_method() == 'POST' && $this->input->post('id') > 0){
			$this->documents->deleteDoc($this->input->post('id'));
		}
	}

}