<?php defined('DIRECT') OR exit('No direct script access allowed');

class company_model extends Model
{

	public function getCompany($user_id)
	{
		$res = $this->db->select('com.id, com.name, com.inn, com.kpp, com.ogrn, com.payment_account, com.author, count(DISTINCT d.id) as deal_count, count(DISTINCT tr_in.id) as transin_count, count(DISTINCT tr_out.id) as transout_count')
         ->from('company as com')
         ->join('deal as d', 'com.id=d.company', 'left')
	     ->join('transactions as tr_in', 'd.id=tr_in.deal AND tr_in.type="input"', 'left')
	     ->join('transactions as tr_out', 'd.id=tr_out.deal AND tr_out.type="output"', 'left')
	     // ->like('com.author', '%'.$user_id.'%')
	     ->where('com.author', $user_id, $user_id == 0 ? '>' : '=')
	     ->group_by('com.id')
         ->get()
         ->results();
         // echo $this->db->last_query();
         // return $this->db->get('company')->results();
		return $res;
	}

	public function getOperators(){
		$res = $this->db->select('*')
         ->from('logins')
         ->where('role', 'operator')
	     ->get()
         ->results();
         return $res;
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

}