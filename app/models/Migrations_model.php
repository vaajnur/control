<?php defined('DIRECT') OR exit('No direct script access allowed');

class migrations_model extends Model
{
	public function getmigrations()
	{

		// $res1 = $this->db->query("ALTER TABLE clients_company DROP COLUMN payment_account");
		// $res1 = $this->db->query("ALTER TABLE clients_company ADD COLUMN comment varchar(255)");
		// $res1 = $this->db->query("ALTER TABLE company DROP COLUMN payment_account");
		// $res1 = $this->db->query("ALTER TABLE company ADD COLUMN comment varchar(255)");
		$res1 = $this->db->query("ALTER TABLE deal DROP COLUMN author");
		return true;
		// return $this->db->get('migrations')->results();
	}
}
			
