<?php defined('DIRECT') OR exit('No direct script access allowed');

class users extends Controller 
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
		$this->asset->set_title('Пользователи - Контрол');
		$this->load->model('users_model', 'users', '');

		// $input = filter_input_array(INPUT_POST);
		// file_put_contents(__DIR__.'/input.log', var_export($input, true));

		if( ($this->input->post('send-new-user') || $this->input->post('action') == 'edit' ) && $this->input->request_method() == 'POST'){
			$required_fields = array('login', 'password', 'role');
			if($this->input->post('action') == 'edit')
				$required_fields = array('login', 'role');
			$another_fields = array();
			$empty_fields = array_filter($required_fields, function($item){
				return $this->input->post($item) == '';
			});
			if(empty($empty_fields)){
				$data = [];
				$all_fields = array_merge($required_fields, $another_fields);
				array_walk($all_fields, function($item, $k) use(&$data){
					if($item == 'password'){
						$data[$item] = md5($this->input->post($item));
					}else{
						$data[$item] = $this->input->post($item);
					}
				});
				// debug($data);
				if($this->input->post('send-new-user') == '1'){
					$res = $this->users->addUser($data);
				}elseif($this->input->post('action') == 'edit' && $this->input->post('id')){
					$this->users->updateUser($data, $this->input->post('id'));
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
		}elseif($this->input->post('action') == 'delete' && $this->input->post('id')){
			$this->users->deleteUser($this->input->post('id'));		
		}
		$data1['users'] = $this->users->getUsers();
		if(isset($data1['mess']) && $data1['mess']['type'] == 'success')
			redirect($_SERVER['REQUEST_URI']);
		$this->load->view('users_view', $data1);	
	}
}