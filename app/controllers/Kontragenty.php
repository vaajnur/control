<?php defined('DIRECT') OR exit('No direct script access allowed');

class kontragenty extends Controller 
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
		$this->asset->set_title('Контрагенты - Контрол');
		$this->upload->config(['upload_path'  => ROOT_DIR . 'public/upload', 
			// 'allowed_types' => 'pdf'
		]);
		$this->load->model('kontragenty_model', 'kontragent', '');
		if( ($this->input->post('send-new-kontragent') ||  $this->input->post('send-edit-kontragent') ) && $this->input->request_method() == 'POST'){
			$required_fields = array('name');
			$another_fields = array('company_address', 'bank', 'swift_code', 'bank_address', 'nomer_cheta');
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
					if($_FILES['kontragent_docs_input']['error'] == 0){
						$file = [];
						$this->upload->handle($_FILES['kontragent_docs_input']);
						$file['name'] = Encrypt($_FILES['kontragent_docs_input']['name']);
						$file['path'] = Encrypt('/public/upload/'.$_FILES['kontragent_docs_input']['name']);
						$file['type'] = 'input';
						$file['kontragent'] = $res;
						$file_id[] = $this->kontragent->addDocs($file);
					}
					/*if($_FILES['kontragent_docs_output']['error'] == 0){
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
		$data1['kontragents'] = decryptVals($this->kontragent->getKontragent());
		if(isset($data1['mess']) && $data1['mess']['type'] == 'success')
			redirect($_SERVER['REQUEST_URI']);
		$this->load->view('kontragenty_view', $data1);
	}


}