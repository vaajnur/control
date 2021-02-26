<?php defined('DIRECT') OR exit('No direct script access allowed');

class migrations_model extends Model
{
	public function getmigrations()
	{

		// $res1 = $this->db->query("ALTER TABLE clients_company DROP COLUMN payment_account");
		// $res1 = $this->db->query("ALTER TABLE clients_company ADD COLUMN comment varchar(255)");
		// $res1 = $this->db->query("ALTER TABLE company DROP COLUMN payment_account");
		// $res1 = $this->db->query("ALTER TABLE company ADD COLUMN comment varchar(255)");
		// $res1 = $this->db->query("ALTER TABLE deal DROP COLUMN author");

		// $res1 = $this->db->query("ALTER TABLE transactions ADD COLUMN osnovanie_platezha	varchar(255) NULL , ADD COLUMN dogovor	int(11) NULL , ADD COLUMN k_vydache	varchar(255) NULL , ADD COLUMN data_vydachi	varchar(255) NULL , ADD COLUMN vydano	int(1) NULL , ADD COLUMN komissii_rub	varchar(255) NULL , ADD COLUMN zakryvayushchie_sdelany	int(1) NULL , ADD COLUMN zakryvayushchie_otpravleny	int(1) NULL , ADD COLUMN nomer_kontrakta	varchar(255) NULL , ADD COLUMN otpravleno	int(1) NULL , ADD COLUMN otmecheno	int(1) NULL");

		/*$res1 = $this->db->query("CREATE TABLE `dogovor` (
								  `id` int(11) NOT NULL AUTO_INCREMENT,
								  `number` varchar(255) NOT NULL,
								  `date1` varchar(255) NOT NULL,
								  PRIMARY KEY (`id`)
								)");*/

		// $res1 = $this->db->query("ALTER TABLE transactions ADD COLUMN company	int(11) NULL,  ADD COLUMN  kontragent	int(11) NULL, ADD COLUMN  client	int(11) NULL");


		// $res1 = $this->db->query("ALTER TABLE transactions ADD COLUMN clients_company	int(11) NULL");
		return true;
	}
}
			
