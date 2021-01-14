<?php defined('DIRECT') OR exit('No direct script access allowed');

class companypage_model extends Model
{

	public function getcompanyById($id){
		$res = $this->db->select('*')
         ->from('company')
         ->where('id', $id)
         ->get()
         ->row();
         // var_dump($this->db->last_query());
         // var_dump($res);
		return $res;
	}

	public function getcompanyDeals($id){
		return $this->db->select('d.id, d.name, d.date_create, d.summa, cl.name as client_name, k.name as kontragent_name, count(doc.id) as docs')
		->from('deal d')
		->join('client as cl', 'd.client=cl.id', 'left')
		->join('kontragent as k', 'd.kontragent=k.id', 'left')
		->join('document as doc', 'doc.deal=d.id', 'left')
		->where('d.company', $id)
		->group_by('d.id')
		->get()
		->results();
	}

	public function getcompanyDocs($id){
		$res1 = $this->db->select('*')
         ->from('document')
         ->where('company', $id)
         ->get()
         ->results();
         // echo "<pre>";
         // print_r($res1);
         // echo "</pre>";

         $res2 = $this->db->select('t1.*')
         ->from('document as t1')
         ->join('deal as t2', 't1.deal=t2.id', 'left')
         // ->join('deal as t2', 't1.deal=t2.id and t2.company='.$id, 'inner')
         ->where('t2.company', $id)
         ->get()
         ->results();

         // echo "<pre>";
         // print_r($res2);
         // echo "</pre>";
         
         $res = array_merge($res1, $res2);
         // print_r($res);
         return $res;
	}

	public function getcompanyTransactions($id)
	{

		$res = $this->db->select('t1.id, t1.event_date, t1.deal, t1.type, t1.summa, t1.komissia, t1.currency, t1.course, t1.commentari, d.id as deal_id, d.name as deal_name, d.company, d.kontragent, d.client, cl.name as client_name, com.name as company_name, k.name as kontragent_name')
         ->from('transactions as t1')
         ->join('deal as d', 't1.deal=d.id and d.company='.$id, 'right')
	     ->join('client as cl', 'd.client=cl.id', 'left')
         ->join('company as com', 'd.company=com.id', 'left')
         ->join('kontragent as k', 'd.kontragent=k.id', 'left')
         ->get()
         ->results();
         /*echo "<pre>";
         print_r($res);
         echo "</pre>";*/
		return $res;
	}

	public function getcompanys()
	{
		return $this->db->get('company')->results();
	}

	public function addCompany($data){
		$this->db->insert('company', $data);
		// var_dump($this->db->last_query());
		return $this->db->insert_id();
	}

	public function updateCompany($data, $id){
		$this->db->where('id', $id);
		$this->db->update('company', $data);
		// return $this->db->last_query();
	}

	public function deleteCompany($id){
		$this->db->where('id', $id);
		$this->db->delete('company');
	}

	public function addDocs($file){
		$this->db->insert('document', $file);
		// var_dump($this->db->last_query());
		return $this->db->insert_id();		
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

	public function getOperators(){
		$res = $this->db->select('*')
         ->from('logins')
         ->where('role', 'operator')
	     ->get()
         ->results();
         return $res;
	}	

}