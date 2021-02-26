<?php defined('DIRECT') OR exit('No direct script access allowed');

class dealpage extends Controller 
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
		$this->asset->set_title('Сделка - Контрол');

		$this->load->model('Dealpage_model', 'deals', '');

		$this->upload->config(['upload_path'  => ROOT_DIR . 'public/upload', 
			// 'allowed_types' => 'pdf'
		]);
		$user_id = $this->session->get('logined')->id;
		$user_role = $this->session->get('logined')->role;
		

		if(  ( $this->input->post('send-new-deal') || $this->input->post('send-edit-deal')) && $this->input->request_method() == 'POST'){
			$required_fields = array(
				'date_create', 'name', 'clients_company', 'company', 'kontragent'
			);
			$another_fields = array(
				'summa', 'komissia'
			);
			$empty_fields = array_filter($required_fields, function($item){
				return $this->input->post($item) == '';
			});
			if(empty($empty_fields)){
				$data = [];
				$all_fields = array_merge($required_fields, $another_fields);
				array_walk($all_fields, function($item, $k) use(&$data){
					if( in_array($item, ['name', 'summa', 'komissia']) )
						$data[$item] = Encrypt($this->input->post($item));
					else
						$data[$item] = $this->input->post($item);
				});
				// debug($data);
				// $data['author'] = '1';
				if( $this->input->post('send-new-deal')){
					// if($user_role != 'admin')
						// $data['author'] = $user_id;
					$res = $this->deals->addDeal($data);
				}elseif( $this->input->post('send-edit-deal') && $this->input->post('id') > 0){
					$this->deals->updateDeal($data, $this->input->post('id'));
					$res = $this->input->post('id');
				}
				// debug($res);
				if($res > 0){
					$file_id = [];
					if($_FILES['deal_docs_input']['error'] == 0){
						$file = [];
						$this->upload->handle($_FILES['deal_docs_input']);
						$file['name'] = Encrypt($_FILES['deal_docs_input']['name']);
						$file['path'] = Encrypt('/public/upload/'.$_FILES['deal_docs_input']['name']);
						$file['type'] = 'input';
						$file['deal'] = $res;
						$file_id[] = $this->deals->addDocs($file);
					}
					if($_FILES['deal_docs_output']['error'] == 0){
						$file = [];
						$this->upload->handle($_FILES['deal_docs_output']);
						$file['name'] = Encrypt($_FILES['deal_docs_output']['name']);
						$file['path'] = Encrypt('/public/upload/'.$_FILES['deal_docs_output']['name']);
						$file['type'] = 'output';
						$file['deal'] = $res;
						$file_id[] = $this->deals->addDocs($file);
					}
					// debug($file_id);
					// $data['`docs`'] = implode('|', $file_id);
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
		}elseif($this->input->post('send-delete-deal') && $this->input->request_method() == 'POST' && $this->input->post('id') > 0){
			$this->deals->deleteDeal($this->input->post('id'));
		}

		$input = filter_input_array(INPUT_POST);
		// file_put_contents(__DIR__.'/input.log', var_export($input, true));
		$this->load->model('transactions_model', 'transactions', '');
		if( ($this->input->post('send-new-transaction-input') || $this->input->post('send-new-transaction-output')  ) && $this->input->request_method() == 'POST'){
			if($this->input->post('send-new-transaction-input') != null){
				$required_fields = $user_role == 'admin' ?  array(
					'event_date', 'deal', 'summa', 'komissia', 'type'
				) : ['event_date', 'deal', 'summa', 'type'];
			}elseif($this->input->post('send-new-transaction-output') != null){
				$required_fields = array(
					'event_date', 'deal', 'summa', 'type', 'course'
				);
			}
			$another_fields = array(
				'commentari'
			);
			$empty_fields = array_filter($required_fields, function($item){
				return $this->input->post($item) == '';
			});
			if(empty($empty_fields)){
				$data = [];
				$all_fields = array_merge($required_fields, $another_fields);
				array_walk($all_fields, function($item, $k) use(&$data){
					if( in_array($item, ['komissia', 'summa']) )
						$data[$item] = Encrypt($this->input->post($item));
					else
						$data[$item] = $this->input->post($item);
				});
				// debug($data);
				$res = $this->transactions->addTransactions($data);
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
		}elseif($this->input->post('action') ==  'edit' && $input['id'] > 0){
			$id = $input['id']; 
			$trans_data['event_date'] = $input['event_date'];
			$trans_data['deal'] = $input['deal'];
			$trans_data['summa'] = Encrypt($input['summa']);
			$trans_data['komissia'] = Encrypt($input['komissia']);
			$trans_data['commentari'] = $input['commentari'];
			$this->transactions->updateTransaction($trans_data, $id);
			$deal_data['client'] = $input['client'];
			$deal_data['company'] = $input['company'];
			$deal_data['kontragent'] = $input['kontragent'];
			$this->transactions->updateTransactionDeal($deal_data, $input['deal']);
			// print_r($input);
			die();
		}elseif($this->input->post('action') ==  'delete' && $this->input->post('id') > 0){
			$this->transactions->deleteTransaction($this->input->post('id'));
		}

		$data1['deal'] = decryptVals($this->deals->getDealById($id));
		$data1['deal_docs'] = decryptVals($this->deals->getDealDocs($id));
		$data1['deal_transactions'] = decryptVals($this->deals->getDealTransactions($id));			
		// для селекта в транзакциях
		$data1['deals'] = decryptVals($this->deals->getDeals($user_role == 'admin' ? '0' : $user_id));		
		// debug($data1['deals']);
		// для селектов в редактировании сделки
		$data1['clients'] = decryptVals($this->deals->getClients());	
		$data1['clients_company'] = decryptVals($this->deals->getClientsCompany());	
		$data1['companies'] = decryptVals($this->deals->getCompanies());
		$data1['kontragents'] = decryptVals($this->deals->getKontragents());		
		// debug($data1['deal_docs']);
		if(isset($data1['mess']) && $data1['mess']['type'] == 'success')
			redirect($_SERVER['REQUEST_URI']);
		$this->load->view('deal-page_view', $data1);
	}
}