<?php defined('DIRECT') OR exit('No direct script access allowed');

class deals_model extends Model
{

	public function getDeals($user_id)
	{
		$res = $this->db->select('t1.id, t1.name as deal_name, t1.date_create, t1.summa, t1.komissia, t2.name as clients_company_name, t3.name as company_name, t4.name as kontragent_name, group_concat(t5.name  SEPARATOR "^") as doc_name')
         ->from('deal as t1')
         ->join('clients_company as t2', 't1.clients_company=t2.id', 'left')
         ->join('company as t3', 't1.company=t3.id', 'left')
         ->join('kontragent as t4', 't1.kontragent=t4.id', 'left')
         ->join('document as t5', 't1.id=t5.deal', 'left')
         ->where('t3.author', $user_id, $user_id == 0 ? '>' : '=')
         ->group_by('t1.id')
         // ->order_by('t1.name', 'asc')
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
		// var_dump($this->db->last_query());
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

}