<?php defined('DIRECT') OR exit('No direct script access allowed');

class transactions_model extends Model
{

	public function getTransactions($type, $filter_years , $filter_months, $user_id)
	{
		$res = $this->db->select("t1.*, cl.name as client_name, com.name as company_name, k.name as clients_company, dog.number as dogovor_number,  case when vydano='0' then 'Нет' when vydano=1 then 'Да' end as vydano, case when zakryvayushchie_sdelany='0' then 'Нет' when zakryvayushchie_sdelany=1 then 'Да' end as zakryvayushchie_sdelany, case when zakryvayushchie_otpravleny='0' then 'Нет' when zakryvayushchie_otpravleny=1 then 'Да' end as zakryvayushchie_otpravleny, case when otpravleno='0' then 'Нет' when otpravleno=1 then 'Да' end as otpravleno, case when otmecheno='0' then 'Нет' when otmecheno=1 then 'Да' end as otmecheno")
         ->from('transactions as t1')
         // ->join('deal as d', 't1.deal=d.id', 'left')
	     ->join('client as cl', 't1.client=cl.id', 'left')
         ->join('company as com', 't1.company=com.id', 'left')
         ->join('clients_company as k', 't1.clients_company=k.id', 'left')
         ->join('dogovor as dog', 't1.dogovor=dog.id', 'left')
         // ->join('document as doc', 'doc.deal=d.id', 'left')
         ->where('t1.type', $type, '=')
         ->in('year(t1.event_date)', $filter_years)
         ->in('month(t1.event_date)', $filter_months)
         ->where('com.author', $user_id, $user_id == 0 ? '>' : '=')
         ->get()
         ->results();
         // echo $this->db->last_query();
		return $res;
	}

	public function addTransactions($data){
		$this->db->insert('transactions', $data);
		return $this->db->insert_id();
	}

	public function updateTransaction($data, $id){
		$this->db->where('id', $id);
		$this->db->update('transactions', $data);
		var_dump($this->db->last_query());
	}

	/*public function updateTransactionDeal($data, $id){
		$this->db->where('id', $id);
		$this->db->update('deal', $data);
		var_dump($this->db->last_query());
	}*/

	public function deleteTransaction($id){
		$this->db->where('id', $id);
		$this->db->delete('transactions');
	}

	/*public function getDeals($user_id){
		// сделки фильтруются по компаниям операциониста
		$res = $this->db->select('*')
         ->from('deal d')
         ->join('company as com', 'd.company=com.id', 'left')
         ->where('com.author', $user_id, $user_id == 0 ? '>' : '=')
         // ->where('author', $user_id, $user_id == 0 ? '>' : '=')
	     ->get()
         ->results();
         return $res;
	}*/

	public function getClients(){
		return $this->db->get('client')->results();
	}

	public function getClientsCompany(){
		return $this->db->get('clients_company')->results();
	}

	public function getCompanies($user_id){
		$res = $this->db->select('*')
         ->from('company')
         ->where('author', $user_id, $user_id == 0 ? '>' : '=')
	     ->get()
         ->results();
         return $res;
		// return $this->db->get('company')->results();
	}

	public function getKontragents(){
		return $this->db->get('kontragent')->results();
	}

	public function getDogovors(){
		return $this->db->get('dogovor')->results();
	}
}