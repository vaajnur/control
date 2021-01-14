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

		// file_put_contents(__DIR__.'/input.log', var_export($input, true));
		
		$this->load->model('transactions_model', 'transactions', '');
		$user_id = $this->session->get('logined')->id;
		$user_role = $this->session->get('logined')->role;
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
				// $date_event = new \DateTime($this->input->post('event_date'));
				// $data['year'] = (int)$date_event->format('Y');
				// $data['month'] = (int)$date_event->format('m');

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
			$trans_data['event_date'] = $input['event_date'];
			$trans_data['deal'] = $input['deal'];
			$trans_data['summa'] = Encrypt($input['summa']);
			$trans_data['course'] = $input['komissia'];
			$trans_data['komissia'] = Encrypt($input['komissia']);
			$trans_data['commentari'] = $input['commentari'];
			$this->transactions->updateTransaction($trans_data, $id);
			// $deal_data['client'] = $input['client'];
			// $deal_data['company'] = $input['company'];
			// $deal_data['kontragent'] = $input['kontragent'];
			// $this->transactions->updateTransactionDeal($deal_data, $input['deal']);
			// print_r($input);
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
		$data1['transactions_out'] = decryptVals($this->transactions->getTransactions('output', $filter_years , $filter_months, $user_id));			
	
		$data1['deals'] = decryptVals($this->transactions->getDeals($user_id));

		$data1['clients'] = decryptVals($this->transactions->getClients());
		$data1['companies'] = decryptVals($this->transactions->getCompanies());
		$data1['kontragents'] = decryptVals($this->transactions->getKontragents());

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