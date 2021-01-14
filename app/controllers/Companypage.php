<?php defined('DIRECT') OR exit('No direct script access allowed');

class companypage extends Controller 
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
		$this->asset->set_title('Компания - Контрол');
		$this->upload->config(['upload_path'  => ROOT_DIR . 'public/upload', 
			// 'allowed_types' => 'pdf'
		]);
		$this->load->model('companypage_model', 'company', '');
		$user_id = $this->session->get('logined')->id;
		$user_role = $this->session->get('logined')->role;

		if( ($this->input->post('send-new-company') || $this->input->post('send-edit-company') ) && $this->input->request_method() == 'POST'){
			$required_fields = array('name');
			$another_fields = array('inn', 'kpp', 'ogrn', 'payment_account');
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
					$res = $this->company->addCompany($data);
				}elseif($this->input->post('send-edit-company') && $this->input->post('id') > 0){
					$this->company->updateCompany($data, $this->input->post('id'));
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
						$file['company'] = $res;
						$file_id[] = $this->company->addDocs($file);
					}
					if($_FILES['company_docs_output']['error'] == 0){
						$file = [];
						$this->upload->handle($_FILES['company_docs_output']);
						$file['name'] = Encrypt($_FILES['company_docs_output']['name']);
						$file['path'] = Encrypt('/public/upload/'.$_FILES['company_docs_output']['name']);
						$file['type'] = 'output';
						$file['company'] = $res;
						$file_id[] = $this->company->addDocs($file);
					}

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
			$this->company->deleteCompany($this->input->post('id'));
		}

		$data1['company'] = decryptVals($this->company->getcompanyById($id));
		$data1['company_docs'] = decryptVals($this->company->getcompanyDocs($id));
		$data1['company_deals'] = decryptVals($this->company->getcompanyDeals($id));
		$data1['company_transactions'] = decryptVals($this->company->getcompanyTransactions($id));

		$data1['clients'] = decryptVals($this->company->getClients());
		$data1['companies'] = decryptVals($this->company->getCompanies());
		$data1['kontragents'] = decryptVals($this->company->getKontragents());
		$data1['operators'] = $this->company->getOperators();
		
		if(isset($data1['mess']) && $data1['mess']['type'] == 'success')
			redirect($_SERVER['REQUEST_URI']);
		$this->load->view('company-page_view', $data1);
	}
}