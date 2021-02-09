<?php defined('DIRECT') OR exit('No direct script access allowed');

class transactions_model extends Model
{

	public function getTransactions($type, $filter_years , $filter_months, $user_id)
	{
		$res = $this->db->select('t1.id, t1.event_date, t1.deal, t1.type, t1.summa, t1.komissia, t1.currency, t1.course, t1.commentari, d.id as deal_id, d.name as deal_name, d.company, d.kontragent, d.client, cl.name as client_name, com.name as company_name, k.name as kontragent_name, doc.name as document')
         ->from('transactions as t1')
         ->join('deal as d', 't1.deal=d.id', 'left')
	     ->join('client as cl', 'd.client=cl.id', 'left')
         ->join('company as com', 'd.company=com.id', 'left')
         ->join('kontragent as k', 'd.kontragent=k.id', 'left')
         ->join('document as doc', 'doc.deal=d.id', 'left')
         ->where('t1.type', $type, '=')
         ->in('year(t1.event_date)', $filter_years)
         ->in('month(t1.event_date)', $filter_months)
         ->where('com.author', $user_id, $user_id == 0 ? '>' : '=')
         ->get()
         ->results();
         // echo $this->db->last_query();
		return $res;
	}

	/*public function getTransactionsAdmin($type, $filter_years , $filter_months)
	{
		$res = $this->db->select('t1.id, t1.event_date, t1.deal, t1.type, t1.summa, t1.komissia, t1.currency, t1.course, t1.commentari, d.id as deal_id, d.name as deal_name, d.company, d.kontragent, d.client, cl.name as client_name, com.name as company_name, k.name as kontragent_name')
         ->from('transactions as t1')
         ->join('deal as d', 't1.deal=d.id', 'left')
	     ->join('client as cl', 'd.client=cl.id', 'left')
         ->join('company as com', 'd.company=com.id', 'left')
         ->join('kontragent as k', 'd.kontragent=k.id', 'left')
         ->where('t1.type', $type, '=')
         ->in('year(t1.event_date)', $filter_years)
         ->in('month(t1.event_date)', $filter_months)
         ->get()
         ->results();
		return $res;
	}*/

	public function addTransactions($data){
		$this->db->insert('transactions', $data);
		return $this->db->insert_id();
	}

	public function updateTransaction($data, $id){
		$this->db->where('id', $id);
		$this->db->update('transactions', $data);
		var_dump($this->db->last_query());
	}

	public function updateTransactionDeal($data, $id){
		$this->db->where('id', $id);
		$this->db->update('deal', $data);
		var_dump($this->db->last_query());
	}

	public function deleteTransaction($id){
		$this->db->where('id', $id);
		$this->db->delete('transactions');
	}

	public function getDeals($user_id){
		// сделки фильтруются по компаниям операциониста
		$res = $this->db->select('*')
         ->from('deal d')
         ->join('company as com', 'd.company=com.id', 'left')
         ->where('com.author', $user_id, $user_id == 0 ? '>' : '=')
         // ->where('author', $user_id, $user_id == 0 ? '>' : '=')
	     ->get()
         ->results();
         return $res;
	}

	public function getClients(){
		return $this->db->get('client')->results();
	}

	public function getCompanies(){
		return $this->db->get('company')->results();
	}

	public function getKontragents(){
		return $this->db->get('kontragent')->results();
	}
}