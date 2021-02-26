<?php defined('DIRECT') OR exit('No direct script access allowed');

class transactions extends Controller 
{
	public function __construct()
	{
		parent::__construct();
	}

	public function index($year = null, $month = null)
	{
		if($this->session->get('logined') == false){
			redirect('/login');
		}
		$this->asset->set_title('Транзакции - Контрол');
		$input = filter_input_array(INPUT_POST);

		file_put_contents(__DIR__.'/input.log', var_export($input, true));
		
		$this->load->model('transactions_model', 'transactions', '');
		$user_id = $this->session->get('logined')->id;
		$user_role = $this->session->get('logined')->role;
		if( ($this->input->post('send-new-transaction-input') || $this->input->post('send-new-transaction-output')  ) && $this->input->request_method() == 'POST'){
			// input ----------
			if($this->input->post('send-new-transaction-input') != null){
				$required_fields = array();
			}// out ----------
			elseif($this->input->post('send-new-transaction-output') != null){
				$required_fields = array();
			}
			$another_fields = array(
				'event_date', 'type', 'summa', 'komissia', 'currency', 'course', 'commentari', 'company', 'clients_company', 'kontragent', 'client', 'osnovanie_platezha', 'dogovor', 'vydano', 'zakryvayushchie_sdelany', 'zakryvayushchie_otpravleny', 'nomer_kontrakta', 'otpravleno', 'otmecheno'
			);
			$empty_fields = array_filter($required_fields, function($item){
				return $this->input->post($item) == '';
			});
			if(empty($empty_fields)){
				$data = [];
				$all_fields = array_merge($required_fields, $another_fields);
				array_walk($all_fields, function($item, $k) use(&$data){
					if($this->input->post($item, false) != ''){
						if( in_array($item, ['komissia', 'summa']) ){
							$data[$item] = Encrypt($this->input->post($item));
						}elseif($item == 'event_date'){
							// change date format
							$date_1 = new \datetime($this->input->post($item));
							$data[$item] = $date_1->format('Y-m-d');
						}
						else{
							$data[$item] = $this->input->post($item);
						}
					}
				});
				// formulas
				$sum = (float)str_replace(',', '.' , $this->input->post('summa'));
				$komissia = (float)$this->input->post('komissia');
				$data['k_vydache'] = $sum - $sum/100*$komissia;
				$data['komissii_rub'] = $sum - $data['k_vydache'];
				$date_event = new \DateTime($this->input->post('event_date'));
				if($data['event_date'] == '')
					$data['event_date'] = $date_event->format('Y-m-d');
				// debug($data['event_date']);
				$date_v = new \DateTime($data['event_date']);
				$date_v->modify('+4 day');
				$data['data_vydachi'] = $date_v->format('Y-m-d');

				// var_dump($data);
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
			$another_fields = array(
				'event_date', 'type', 'summa', 'komissia', 'currency', 'course', 'commentari', 'company', 'clients_company', 'kontragent', 'client', 'osnovanie_platezha', 'dogovor', 'k_vydache', 'data_vydachi', 'vydano', 'komissii_rub', 'zakryvayushchie_sdelany', 'zakryvayushchie_otpravleny', 'nomer_kontrakta', 'otpravleno', 'otmecheno'
			);
			array_walk($another_fields, function($item, $k) use(&$data){
				if($this->input->post($item, false) != ''){
					if( in_array($item, ['komissia', 'summa']) ){
						$data[$item] = Encrypt($this->input->post($item));
					}elseif($item == 'event_date'){
						// change date format
						$date_1 = new \datetime($this->input->post($item));
						$data[$item] = $date_1->format('Y-m-d');
					}
					else{
						$data[$item] = $this->input->post($item);
					}
				}
			});
			// formulas
			$sum = (float)str_replace(',', '.' , $this->input->post('summa'));
			$komissia = (float)$this->input->post('komissia');
			$data['k_vydache'] = $sum - $sum/100*$komissia;
			$data['komissii_rub'] = $sum - $data['k_vydache'];
			$date_event = new \DateTime($this->input->post('event_date'));
			if($data['event_date'] == '')
				$data['event_date'] = $date_event->format('Y-m-d');
			// debug($data['event_date']);
			$date_v = new \DateTime($data['event_date']);
			$date_v->modify('+4 day');
			$data['data_vydachi'] = $date_v->format('Y-m-d');

			$this->transactions->updateTransaction($data, $id);
			die();
		}elseif($this->input->post('action') ==  'delete' && $this->input->post('id') > 0){
			$this->transactions->deleteTransaction($this->input->post('id'));
		}

		// поля фильтрации
			$filter_years = [2020, 2021];
			$filter_months = range(1, 12, 1);
			if($year != false)
				$filter_years = explode('_', $year);
			if($month != false)
				$filter_months = explode('_', $month);			
		$user_id = $user_role == 'admin' ? '0' : $user_id;

		$data1['transactions_in'] = decryptVals($this->transactions->getTransactions('input', $filter_years , $filter_months, $user_id));
		// change date 1
		array_walk($data1['transactions_in'], function(&$item){
			$date_1 = new  \datetime($item->event_date);
			$date_2 = new  \datetime($item->data_vydachi);
			$item->event_date = $date_1->format('d.m.Y');
			$item->data_vydachi = $date_2->format('d.m.Y');
		});
		// debug($data1['transactions_in']);
		$data1['transactions_out'] = decryptVals($this->transactions->getTransactions('output', $filter_years , $filter_months, $user_id));			
		// change date 2
		array_walk($data1['transactions_out'], function(&$item){
			$date_1 = new  \datetime($item->event_date);
			$item->event_date = $date_1->format('d.m.Y');
		});
		// debug($data1);

		// $data1['deals'] = decryptVals($this->transactions->getDeals($user_id));

		$data1['clients'] = decryptVals($this->transactions->getClients());
		if(!empty($data1['clients'])){
	      $clients1 = [];
	      array_walk($data1['clients'], function($item) use(&$clients1){ $clients1[$item->id] = $item->name;});
	      $data1['clients'] = $clients1;
		}
		$data1['companies'] = decryptVals($this->transactions->getCompanies($user_role == 'admin' ? '0' : $user_id));
		if(!empty($data1['companies'])){
	      $companies1 = [];
	      array_walk($data1['companies'], function($item) use(&$companies1){ $companies1[$item->id] = $item->name;});
	      $data1['companies'] = $companies1;
		}
		$data1['kontragents'] = decryptVals($this->transactions->getKontragents());
		if(!empty($data1['kontragents'])){
	      $kontragents1 = [];
	      array_walk($data1['kontragents'], function($item) use(&$kontragents1){ $kontragents1[$item->id] = $item->name;});
	      $data1['kontragents'] = $kontragents1;
		}
		$data1['dogovors'] = $this->transactions->getDogovors();
		// debug($data1['dogovors']);
		if(!empty($data1['dogovors'])){
	      $dogovors1 = [];
	      array_walk($data1['dogovors'], function($item) use(&$dogovors1){ $dogovors1[$item->id] = $item->number;});
	      $data1['dogovors'] = $dogovors1;
		}
		$data1['clients_company'] = decryptVals($this->transactions->getClientsCompany());
		if(!empty($data1['clients_company'])){
	      $clients_company1 = [];
	      array_walk($data1['clients_company'], function($item) use(&$clients_company1){ $clients_company1[$item->id] = $item->name;});
	      $data1['clients_company'] = $clients_company1;
		}

		// ajax вывод для фильтрации
		// if($this->input->post('filter-table') === 'true'){
		// 	$this->load->view('transactions_view_ajax', $data1);
		// 	exit;
		// }
		if(isset($data1['mess']) && $data1['mess']['type'] == 'success')
			redirect($_SERVER['REQUEST_URI']);
		$this->load->view('transactions_view', $data1);
	}

}