<?php defined('DIRECT') OR exit('No direct script access allowed');

class documents_model extends Model
{

	public function getDocsByDeals(){
 		$res = $this->db->select('t1.id, t1.name as deal_name, t1.date_create, t1.summa, group_concat(t5.name SEPARATOR "^") as doc_name, group_concat(t5.path SEPARATOR "^") as doc_path')
         ->from('deal as t1')
         ->join('document as t5', 't1.id=t5.deal', 'right')
         ->where('t1.id', 0, '>')
         ->group_by('t1.id')
         // ->order_by('t1.name', 'asc')
         ->get()
         ->results();
         // echo $this->db->last_query();
         return $res;
	}

	public function getDocsByCompany(){
		$res1 = $this->db->select('com.id, com.name as company_name, com.inn, com.kpp, com.ogrn, com.payment_account, group_concat(distinct doc.name  SEPARATOR "^") as doc_name, group_concat(distinct doc2.name  SEPARATOR "^") as doc2_name, group_concat(distinct doc.path  SEPARATOR "^") as doc_path, group_concat(distinct doc2.path  SEPARATOR "^") as doc2_path')
         ->from('company as com')
         ->join('deal as d', 'com.id=d.company', 'left')
	     ->join('document as doc', 'd.id=doc.deal', 'left')
	     ->join('document as doc2', 'doc2.company=com.id', 'left')
	     // ->where('com.id', 0, '>')
	     ->where('doc.name', 0, '>')
	     ->or_where('doc2.name', 0, '>')	     
	     ->group_by('com.id')
	     // ->order_by('com.id', 'desc')
         ->get()
         ->results();
		
		return $res1;
	}

	public function getDocsByKontragent(){

		$res1 = $this->db->select('k.id, k.name as kontragent_name, group_concat(distinct doc.name  SEPARATOR "^") as doc_name, group_concat(distinct doc2.name  SEPARATOR "^") as doc2_name, group_concat(distinct doc.path  SEPARATOR "^") as doc_path, group_concat(distinct doc2.path  SEPARATOR "^") as doc2_path')
         ->from('kontragent as k')
         ->join('deal as d', 'k.id=d.kontragent', 'left')
	     ->join('document as doc', 'd.id=doc.deal', 'left')
         ->join('document as doc2', 'doc2.kontragent=k.id', 'left')	     
	     // ->where('k.id', 0, '>')
	     ->where('doc.name', 0, '>')
	     ->or_where('doc2.name', 0, '>')	     	     
	     ->group_by('k.id')
         ->get()
         ->results();

		return $res1;
	}

	public function deleteDoc($id){
		$this->db->where('id', $id);
		$this->db->delete('document');
	}
}