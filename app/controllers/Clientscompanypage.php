<?php defined('DIRECT') OR exit('No direct script access allowed');

class Clientscompanypage extends Controller 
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
		$this->asset->set_title('Компания клиента - Контрол');
		$this->upload->config(['upload_path'  => ROOT_DIR . 'public/upload', 
			// 'allowed_types' => 'pdf'
		]);
		$this->load->model('clientscompanypage_model', 'clientscompany', '');
		$user_id = $this->session->get('logined')->id;
		$user_role = $this->session->get('logined')->role;

		if( ($this->input->post('send-new-company') || $this->input->post('send-edit-company') ) && $this->input->request_method() == 'POST'){
			$required_fields = array('name', 'client');
			$another_fields = array('inn', 'kpp', 'ogrn', 'payment_account', 'author');
			$empty_fields = array_filter($required_fields, function($item){
				return $this->input->post($item) == '';
			});
			if(empty($empty_fields)){
				$data = [];
				$all_fields = array_merge($required_fields, $another_fields);
				array_walk($all_fields, function($item, $k) use(&$data){
					if( in_array($item, ['name', 'inn', 'kpp', 'ogrn', 'payment_account']) ){
						$data[$item] = Encrypt($this->input->post($item));
					}elseif($item != 'author'){
						$data[$item] = $this->input->post($item);
					}elseif($item == 'author' && $this->input->post($item, false) != '' ){
						$data[$item] = implode(',' , $this->input->post($item, false));
					}
				});
				// debug($data);
				
				if($user_role != 'admin' && $data['author'] == false){
					$data['author'] = $user_id;		
				}elseif($data['author'] == false){
					$data['author'] = '';
				}
				if( $this->input->post('send-new-company')){
					$res = $this->clientscompany->addCompany($data);
				}elseif($this->input->post('send-edit-company') && $this->input->post('id') > 0){
					$this->clientscompany->updateCompany($data, $this->input->post('id'));
					$res = $this->input->post('id');
				}
				if($res > 0){
					$file_id = [];
					if($_FILES['company_docs_input']['error'] == 0){
						$file = [];
						$this->upload->handle($_FILES['company_docs_input']);
						$file['name'] = Encrypt($_FILES['company_docs_input']['name']);
						$file['path'] = Encrypt('/public/upload/'.$_FILES['company_docs_input']['name']);
						$file['type'] = 'input';
						$file['clients_company'] = $res;
						$file_id[] = $this->clientscompany->addDocs($file);
					}
					/*if($_FILES['company_docs_output']['error'] == 0){
						$file = [];
						$this->upload->handle($_FILES['company_docs_output']);
						$file['name'] = Encrypt($_FILES['company_docs_output']['name']);
						$file['path'] = Encrypt('/public/upload/'.$_FILES['company_docs_output']['name']);
						$file['type'] = 'output';
						$file['clients_company'] = $res;
						$file_id[] = $this->clientscompany->addDocs($file);
					}*/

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
		}elseif($this->input->post('send-delete-company') && $this->input->post('id') > 0){
			$this->clientscompany->deleteCompany($this->input->post('id'));
		}

		$data1['company'] = decryptVals($this->clientscompany->getcompanyById($id));
		$data1['company_docs'] = decryptVals($this->clientscompany->getcompanyDocs($id));
		$data1['company_deals'] = decryptVals($this->clientscompany->getcompanyDeals($id));
		$data1['company_transactions'] = decryptVals($this->clientscompany->getcompanyTransactions($id));

		$data1['clients'] = decryptVals($this->clientscompany->getClients());
		$data1['companies'] = decryptVals($this->clientscompany->getCompanies());
		$data1['kontragents'] = decryptVals($this->clientscompany->getKontragents());
		$data1['operators'] = $this->clientscompany->getOperators();
		
		if(isset($data1['mess']) && $data1['mess']['type'] == 'success')
			redirect($_SERVER['REQUEST_URI']);
		$this->load->view('clients-company-page_view', $data1);
	}
}