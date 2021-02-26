<?php defined('DIRECT') OR exit('No direct script access allowed');

class dogovor extends Controller 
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

		$this->asset->set_title('Договор - Контрол');
		$this->load->model('dogovor_model', 'dogovor', '');

		// $input = filter_input_array(INPUT_POST);
		// file_put_contents(__DIR__.'/input.log', var_export($input, true));

		if( $this->input->post('add-new-contract')   && $this->input->request_method() == 'POST'){
			$required_fields = array();
			$another_fields = array('number', 'date1');
			$empty_fields = array_filter($required_fields, function($item){
				return $this->input->post($item) == '';
			});
			if(empty($empty_fields)){
				$data = [];
				$all_fields = array_merge($required_fields, $another_fields);
				array_walk($all_fields, function($item, $k) use(&$data){
					// $data[$item] = Encrypt($this->input->post($item));
					$data[$item] = $this->input->post($item);
				});
				// debug($data);
				$res = $this->dogovor->addDogovor($data);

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
		}elseif($this->input->post('action') ==  'edit' && $this->input->post('id') > 0){
			$data['number'] = $this->input->post('number');
			$data['date1'] = $this->input->post('date1');
			$this->dogovor->updateDogovor($data, $this->input->post('id'));
			die();
		}elseif($this->input->post('action') == 'delete' && $this->input->post('id') > 0){
			$this->dogovor->deletedogovor($this->input->post('id'));		
		}

		$data1['dogovor'] = decryptVals($this->dogovor->getdogovor());
		// change date 1
		array_walk($data1['dogovor'], function(&$item){
			$date_1 = new  datetime($item->date1);
			$item->date1 = $date_1->format('d.m.Y');
		});
		if(isset($data1['mess']) && $data1['mess']['type'] == 'success')
			redirect($_SERVER['REQUEST_URI']);
		$this->load->view('dogovor_view', $data1);
	}
}
			
