<?php defined('DIRECT') OR exit('No direct script access allowed');

class login_model extends Model
{
	public function getUser($data){
		$res = $this->db->select('*')
         ->from('logins')
         ->where('login', $data['login'], '=')
         ->where('password', $data['password'], '=')
         ->get()
         ->row();
         // echo $this->db->last_query();
		return $res;
	}

	public function registerUser($data){
		$this->db->insert('logins', $data);
		// var_dump($this->db->last_query());
		return $this->db->insert_id();
	}
}