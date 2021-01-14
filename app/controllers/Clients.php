<?php defined('DIRECT') OR exit('No direct script access allowed');

class Clients extends Controller 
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

		if($this->session->get('logined')->role != 'admin')
			redirect('/');
		$this->asset->set_title('Клиенты - Контрол');
		$this->load->model('clients_model', 'clients', '');
		if( ($this->input->post('send-new-client') || $this->input->post('edit-client') ) && $this->input->request_method() == 'POST'){
			$required_fields = array('name');
			$another_fields = array();
			$empty_fields = array_filter($required_fields, function($item){
				return $this->input->post($item) == '';
			});
			if(empty($empty_fields)){
				$data = [];
				$all_fields = array_merge($required_fields, $another_fields);
				array_walk($all_fields, function($item, $k) use(&$data){
					$data[$item] = Encrypt($this->input->post($item));
				});
				// debug($data);
				if($this->input->post('send-new-client') == '1'){
					$res = $this->clients->addClient($data);
				}
				elseif($this->input->post('edit-client') && $this->input->post('id')){
					$this->clients->updateClient($data, $this->input->post('id'));
					$res = 1;
				}

				if($res > 0){
					$data1['mess']['text'] = 'insert success!';
					$data1['mess']['type'] = 'success';
				}else{
					$data1['mess']['text'] = 'insert error!';
					$data1['mess']['type'] = 'danger';
				}
			}else{
				$data1['mess']['type'] = 'danger';
				$data1['mess']['text'] = 'empty fields!</br>';
				$data1['mess']['text'] .= implode('<br>', $empty_fields);		
			}
		}elseif($this->input->post('delete-client') && $this->input->post('id')){
			$this->clients->deleteClient($this->input->post('id'));		
		}
		$data1['clients'] = decryptVals($this->clients->getClients(), ['name']);
		if(isset($data1['mess']) && $data1['mess']['type'] == 'success')
			redirect($_SERVER['REQUEST_URI']);
		$this->load->view('clients_view', $data1);
	}
}