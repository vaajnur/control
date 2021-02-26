<?php defined('DIRECT') OR exit('No direct script access allowed');

class dogovor_model extends Model
{
	public function getDogovor()
	{
		return $this->db->get('dogovor')->results();
	}

	public function addDogovor($data){
		$this->db->insert('dogovor', $data);
		// var_dump($this->db->last_query());
		return $this->db->insert_id();
	}

	public function updateDogovor($data, $id){
		$this->db->where('id', $id);
		$this->db->update('dogovor', $data);
		// return $this->db->last_query();
	}

	public function deleteDogovor($id){
		$this->db->where('id', $id);
		$this->db->delete('dogovor');
	}

}
			
