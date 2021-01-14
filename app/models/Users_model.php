<?php defined('DIRECT') OR exit('No direct script access allowed');

class users_model extends Model
{

	public function getUsers()
	{
		$res = $this->db->select('*')
         ->from('logins')
         ->get()
         ->results();
         return $res;
	}

	public function addUser($data){
		$this->db->insert('logins', $data);
		// debug($this->db->last_query());
		return $this->db->insert_id();
	}

	public function updateuser($data, $id){
		$this->db->where('id', $id);
		$this->db->update('logins', $data);
		// return $this->db->last_query();
	}

	public function deleteuser($id){
		$this->db->where('id', $id);
		$this->db->delete('logins');
	}

}