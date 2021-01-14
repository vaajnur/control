<?php defined('DIRECT') OR exit('No direct script access allowed');

class kontragenty_model extends Model
{

	public function getKontragent()
	{
		$res = $this->db->select('k.id, k.name, k.company_address, k.bank, k.swift_code, k.bank_address, k.nomer_cheta, count(DISTINCT d.id) as deal_count, count(DISTINCT tr_in.id) as transin_count, count(DISTINCT tr_out.id) as transout_count')
         ->from('kontragent as k')
         ->join('deal as d', 'k.id=d.kontragent', 'left')
	     ->join('transactions as tr_in', 'd.id=tr_in.deal AND tr_in.type="input"', 'left')
	     ->join('transactions as tr_out', 'd.id=tr_out.deal AND tr_out.type="output"', 'left')	     
	     ->group_by('k.id')
         ->get()
         ->results();
         // var_dump($this->db->last_query());
		return $res;
		// return $this->db->get('kontragent')->results();
	}

	public function addKontragent($data){
		$this->db->insert('kontragent', $data);
		// var_dump($this->db->last_query());
		return $this->db->insert_id();
	}

	public function updateKontragent($data, $id){
		$this->db->where('id', $id);
		$this->db->update('kontragent', $data);
		// return $this->db->last_query();
	}

	public function deleteKontragent($id){
		$this->db->where('id', $id);
		$this->db->delete('kontragent');
	}


	public function addDocs($file){
		$this->db->insert('document', $file);
		// var_dump($this->db->last_query());
		return $this->db->insert_id();		
	}
	
	

}