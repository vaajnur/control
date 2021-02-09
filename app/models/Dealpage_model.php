<?php defined('DIRECT') OR exit('No direct script access allowed');

class dealpage_model extends Model
{

	public function getDealById($id){
		$res = $this->db->select('t1.id, t1.name as deal_name, t1.date_create, t1.summa, t1.komissia, t2.name as clients_company_name, t3.name as company_name, t4.name as kontragent_name, t5.name as clients_company_name')
         ->from('deal as t1')
         ->join('clients_company as t2', 't1.clients_company=t2.id', 'left')
         ->join('company as t3', 't1.company=t3.id', 'left')
         ->join('kontragent as t4', 't1.kontragent=t4.id', 'left')
         ->join('clients_company as t5', 't1.clients_company=t5.id', 'left')
         ->where('t1.id', $id)
         ->get()
         ->row();
         // var_dump($this->db->last_query());
		return $res;
	}

	public function getDealDocs($id){
		return $this->db->select('*')
         ->from('document')
         ->where('deal', $id)
         ->get()
         ->results();		
	}

	public function getDealTransactions($id)
	{
		$res = $this->db->select('t1.id, t1.event_date, t1.deal, t1.type, t1.summa, t1.komissia, t1.currency, t1.course, t1.commentari, d.id as deal_id, d.name as deal_name, d.company, d.kontragent, d.client, cl.name as client_name, com.name as company_name, k.name as kontragent_name, doc.name as document')
         ->from('transactions as t1')
         ->join('deal as d', 't1.deal=d.id', 'left')
	     ->join('client as cl', 'd.client=cl.id', 'left')
         ->join('company as com', 'd.company=com.id', 'left')
         ->join('kontragent as k', 'd.kontragent=k.id', 'left')
         ->join('document as doc', 'doc.deal=d.id', 'left')
         ->where('t1.deal', $id)
         ->get()
         ->results();
         // var_dump($this->db->last_query());
		return $res;
	}

	public function getDeals($user_id)
	{
		$res = $this->db->select('t1.id, t1.name')
         ->from('deal as t1')
         ->join('company as t3', 't1.company=t3.id', 'left')
         ->where('t3.author', $user_id, $user_id == 0 ? '>' : '=')
         ->group_by('t1.id')
         ->get()
         ->results();
         // echo $this->db->last_query();
         return $res;
	}

	public function addDeal($data){
		$this->db->insert('deal', $data);
		// var_dump($this->db->last_query());
		return $this->db->insert_id();
	}

	public function updateDeal($data, $id){
		$this->db->where('id', $id);
		$this->db->update('deal', $data);
		// return $this->db->last_query();
	}

	public function deleteDeal($id){
		$this->db->where('id', $id);
		$this->db->delete('deal');
	}

	public function addDocs($file){
		$this->db->insert('document', $file);
		// var_dump($this->db->last_query());
		return $this->db->insert_id();		
	}

	public function getClients(){
		return $this->db->get('client')->results();
	}

	public function getClientsCompany(){
		return $this->db->get('clients_company')->results();
	}	

	public function getCompanies(){
		return $this->db->get('company')->results();
	}

	public function getKontragents(){
		return $this->db->get('kontragent')->results();
	}


}