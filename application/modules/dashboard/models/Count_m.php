<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Count_m extends CI_Model {

	var $table = 'receiving';
	var $table2 = 'issuance';

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}	

	public function count_active1()
	{
		$this->db->from($this->table);
		// $array = array('status' => '1');
		// $this->db->where($array);
		$this->db->where('status','1');
		//$this->db->where('status','Closed');
		return $this->db->count_all_results();
	}
	public function count_archive1()
	{
		$this->db->from($this->table);
		$array = array('status' => '0');
		$this->db->where($array);
		//$this->db->where('status','Acknowledged');
		//$this->db->where('status','Closed');
		return $this->db->count_all_results();
	}
	public function count_active2()
	{
		$this->db->from($this->table2);
		// $array = array('status' => '1');
		// $this->db->where($array);
		$this->db->where('status','1');
		//$this->db->where('status','Closed');
		return $this->db->count_all_results();
	}
	public function count_archive2()
	{
		$this->db->from($this->table2);
		$array = array('status' => '0');
		$this->db->where($array);
		//$this->db->where('status','Acknowledged');
		//$this->db->where('status','Closed');
		return $this->db->count_all_results();
	}


}
