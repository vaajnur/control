<?php defined('DIRECT') OR exit('No direct script access allowed');

class login extends Controller 
{
	public function __construct()
	{
		parent::__construct();
	}

	public function index()
	{
		$this->asset->set_title('Вход - Контрол');
		$data1 = [];
		if($this->input->post('send-login') && $this->input->request_method() == 'POST'){
			$this->load->model('Login_model', 'login', '');
			$required_fields = array('login', 'password');
			$empty_fields = array_filter($required_fields, function($item){
				return $this->input->post($item) == '';
			});
			if(empty($empty_fields)){
				$data = [];
				array_walk($required_fields, function($item, $k) use(&$data){
					if($item == 'password'){
						$data[$item] = md5($this->input->post($item));
					}else{
						$data[$item] = $this->input->post($item);
					}
				});
				// var_dump($data);
				$res = $this->login->getUser($data);
				if($res){
					$data1['mess']['text'] = 'enter success!';
					$data1['mess']['type'] = 'success';
					$this->session->set('logined', $res);
					redirect('/');
				}else{
					$data1['mess']['text'] = 'enter error!';
					$data1['mess']['type'] = 'danger';
				}
			}else{
				$data1['mess']['type'] = 'danger';
				$data1['mess']['text'] = 'empty fields!</br>';
				$data1['mess']['text'] .= implode('<br>', $empty_fields);		
			}
		}
		$this->load->view('pages-login_view', $data1);
	}

	public function register()
	{
		if($this->input->post('send-register') && $this->input->request_method() == 'POST'){
			$this->load->model('Login_model', 'login', '');
			$required_fields = array('login', 'password', 'agree');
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
				unset($data['agree']);
				// var_dump($data);
				$data['role'] = 'admin';
				$res = $this->login->registerUser($data);
				if($res > 0){
					$data1['mess']['text'] = 'Register success!';
					$data1['mess']['type'] = 'success';
					redirect('login', '1');
				}else{
					$data1['mess']['text'] = 'Register error!';
					$data1['mess']['type'] = 'danger';
				}
			}else{
				$data1['mess']['text'] = 'empty fields!</br>';
				$data1['mess']['text'] .= implode('<br>', $empty_fields);		
				$data1['mess']['type'] = 'danger';
			}
		}
		$this->load->view('pages-register_view', $data1);
	}

	 function logout(){
		$this->session->set('logined', false);
		redirect('/');
	}

}