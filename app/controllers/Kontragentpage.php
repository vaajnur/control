<?php defined('DIRECT') OR exit('No direct script access allowed');

class kontragentpage extends Controller 
{
	public function __construct()
	{
		parent::__construct();
	}

	public function index($id)
	{
		if($this->session->get('logined') == false){
			redirect('/login');
		}		
		$this->asset->set_title('Контрагент - Контрол');
		$this->upload->config(['upload_path'  => ROOT_DIR . 'public/upload', 
			// 'allowed_types' => 'pdf'
		]);
		// $this->load->helper('decrypt');
		$this->load->model('kontragentpage_model', 'kontragent', '');
		if( ($this->input->post('send-new-kontragent') ||  $this->input->post('send-edit-kontragent') ) && $this->input->request_method() == 'POST'){
			$required_fields = array('name', 'company_address', 'bank', 'swift_code', 'bank_address', 'nomer_cheta');
			$another_fields = array();
			$empty_fields = array_filter($required_fields, function($item){
				return $this->input->post($item) == '';
			});
			if(empty($empty_fields)){
				$data = [];
				$all_fields = array_merge($required_fields, $another_fields);
				array_walk($all_fields, function($item, $k) use(&$data){
					// if( in_array($item, ['name', 'inn', 'kpp', 'ogrn', 'payment_account']) ){
						$data[$item] = Encrypt($this->input->post($item));
					// }else{
						// $data[$item] = $this->input->post($item);
					// }
				});
				// var_dump($data);
				if( $this->input->post('send-new-kontragent')){
					$res = $this->kontragent->addKontragent($data);
				}elseif($this->input->post('send-edit-kontragent') && $this->input->post('id') > 0 ){
					$this->kontragent->updateKontragent($data, $this->input->post('id'));
					$res = $this->input->post('id');
				}
				if($res > 0){
					$file_id = [];
					if(isset($_FILES['kontragent_docs_input']) && $_FILES['kontragent_docs_input']['error'] == 0){
						// debug($_FILES);
						$file = [];
						$this->upload->handle($_FILES['kontragent_docs_input']);
						$file['name'] = Encrypt($_FILES['kontragent_docs_input']['name']);
						$file['path'] = Encrypt('/public/upload/'.$_FILES['kontragent_docs_input']['name']);
						$file['type'] = 'input';
						$file['kontragent'] = $res;
						$file_id[] = $this->kontragent->addDocs($file);
					}
					/*if(isset($_FILES['kontragent_docs_output']) && $_FILES['kontragent_docs_output']['error'] == 0){
						$file = [];
						$this->upload->handle($_FILES['kontragent_docs_output']);
						$file['name'] = Encrypt($_FILES['kontragent_docs_output']['name']);
						$file['path'] = Encrypt('/public/upload/'.$_FILES['kontragent_docs_output']['name']);
						$file['type'] = 'output';
						$file['kontragent'] = $res;
						$file_id[] = $this->kontragent->addDocs($file);
					}	*/				
					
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
		}elseif($this->input->post('send-delete-kontragent') && $this->input->post('id') > 0){
			$this->kontragent->deleteKontragent($this->input->post('id'));
		}

		$input = filter_input_array(INPUT_POST);
		// file_put_contents(__DIR__.'/input.log', var_export($input, true));
		// var_dump($this->session->get('logined', $res));
		// $this->upload->config(['upload_path'  => ROOT_DIR . 'public/upload', 'allowed_types' => 'pdf']);
		$this->load->model('Deals_model', 'deals', '');
		if(  ( $this->input->post('send-new-deal') || $this->input->post('send-edit-deal')) && $this->input->request_method() == 'POST'){
			$required_fields = array(
				'date_create', 'name'
			);
			$another_fields = array(
				'client', 'company', 'kontragent', 'summa',
			);
			$empty_fields = array_filter($required_fields, function($item){
				return $this->input->post($item) == '';
			});
			if(empty($empty_fields)){
				$data = [];
				$all_fields = array_merge($required_fields, $another_fields);
				array_walk($all_fields, function($item, $k) use(&$data){
					if( in_array($item, ['name', 'summa']) )
						$data[$item] = $this->Encrypt($this->input->post($item));
					else
						$data[$item] = $this->input->post($item);
				});
				// var_dump($data);
				if( $this->input->post('send-new-deal')){
					$res = $this->deals->addDeal($data);
				}elseif( $this->input->post('send-edit-deal') && $this->input->post('id') > 0){
					$this->deals->updateDeal($data, $this->input->post('id'));
					$res = $this->input->post('id');
				}
				// var_dump($res);
				if($res > 0){
					$file_id = [];
					if(isset($_FILES['deal_docs_input']) && $_FILES['deal_docs_input']['error'] == 0){
						$file = [];
						$this->upload->handle($_FILES['deal_docs_input']);
						$file['name'] = Encrypt($_FILES['deal_docs_input']['name']);
						$file['path'] = Encrypt('/public/upload/'.$_FILES['deal_docs_input']['name']);
						$file['type'] = 'input';
						$file['deal'] = $res;
						$file_id[] = $this->deals->addDocs($file);
					}
					if(isset($_FILES['deal_docs_output']) && $_FILES['deal_docs_output']['error'] == 0){
						$file = [];
						$this->upload->handle($_FILES['deal_docs_output']);
						$file['name'] = Encrypt($_FILES['deal_docs_output']['name']);
						$file['path'] = Encrypt('/public/upload/'.$_FILES['deal_docs_output']['name']);
						$file['type'] = 'output';
						$file['deal'] = $res;
						$file_id[] = $this->deals->addDocs($file);
					}
					// var_dump($file_id);
					// $data['`docs`'] = implode('|', $file_id);
					$data1['mess']['text'] = 'insert success!';
					$data1['mess']['type'] = 'success';
				}else{
					$data1['mess']['text'] = 'insert error!';
					$data1['mess']['type'] = 'danger';
				}
			}else{
				$data1['mess']['text'] = 'empty fields!</br>';
				$data1['mess']['text'] .= implode('<br>', $empty_fields);		
			}
		}elseif($this->input->post('action') ==  'edit' && $input['id'] > 0 ){
			$id = $input['id']; 
			$data2['date_create'] = $input['date_create'];
			$data2['client'] = $input['client'];
			if($input['company'] > 0)
				$data2['company'] = $input['company'];
			if($input['kontragent'] > 0 )
				$data2['kontragent'] = $input['kontragent'];
			$data2['summa'] = Encrypt($input['summa']);
			$this->deals->updateDeal($data2, $id);
			// print_r($input);
			die();
		}elseif( ( $this->input->post('send-delete-deal') || $this->input->post('action') == 'delete' ) && $this->input->request_method() == 'POST' && $this->input->post('id') > 0){
			$this->deals->deleteDeal($this->input->post('id'));
		}
		
		$data1['kontragent'] = decryptVals($this->kontragent->getKontragentById($id));
		// debug($data1['kontragent']);
		$data1['kontragent_docs'] = decryptVals($this->kontragent->getKontragentDocs($id));
		$data1['kontragent_deals'] = decryptVals($this->kontragent->getKontragentDeals($id));		
		$data1['kontragent_transactions'] = decryptVals($this->kontragent->getKontragentTransactions($id));
		$data1['clients'] = decryptVals($this->kontragent->getClients());
		$data1['companies'] = decryptVals($this->kontragent->getCompanies());
		$data1['kontragents'] = decryptVals($this->kontragent->getKontragents());
		if(isset($data1['mess']) && $data1['mess']['type'] == 'success')
			redirect($_SERVER['REQUEST_URI']);
		$this->load->view('kontragent-page_view', $data1);
	}
}