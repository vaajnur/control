<?php defined('DIRECT') OR exit('No direct script access allowed');

class clients_model extends Model
{
	public function getClients()
	{
		$res = $this->db->select('cl.id, cl.name, count(d.id) as deal_count')
         ->from('client as cl')
         ->join('clients_company as cl_com', 'cl.id=cl_com.client', 'left')
         ->join('deal as d', 'cl_com.id=d.clients_company', 'left')
	     ->group_by('cl.id')
         ->get()
         ->results();
         return $res;
	}

	public function addClient($data){
		$this->db->insert('client', $data);
		// var_dump($this->db->last_query());
		return $this->db->insert_id();
	}

	public function updateClient($data, $id){
		$this->db->where('id', $id);
		$this->db->update('client', $data);
		// return $this->db->last_query();
	}

	public function deleteClient($id){
		$this->db->where('id', $id);
		$this->db->delete('client');
	}

}