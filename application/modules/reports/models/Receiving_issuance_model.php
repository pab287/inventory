<?php defined('BASEPATH') OR exit('No direct script access allowed');
    class Receiving_issuance_model extends CI_Model {
      protected $coreSetupTable = "core_setup";
      public function __construct() {
        parent::__construct();
    }
    function getSiteData(){
      $this->db->from($this->coreSetupTable);
      $this->db->limit(1);
      $query = $this->db->get();
      if($query->num_rows() == 1){
        return $query->row();
      }else{
        return false;
      }
    }

function getTotalReceivingPerItem() {
          $data = array();
          $post = $this->input->post();
          $order_val = array(array("column"=>"0", "dir"=>"desc"));
          $search = (isset($post["search"]['value']) && $post["search"]['value']) ? $post["search"]['value'] : false;
          $limit = (isset($post["length"]) && $post["length"]) ? $post["length"] : 10;
          $offset = (isset($post["start"]) && $post["start"]) ? $post["start"] : 0;
          $sortBy =  (isset($post["columns"]) && $post["columns"])? $post["columns"]: 1;
          $sortOrder = (isset($post["order"]) && $post["order"]) ? $post["order"] : $order_val;
          $dateRange = array(
            'start' => (isset($post["fromDate"]) && $post["fromDate"]) ? date('Y-m-d', strtotime($post["fromDate"])) : null,
            'end' => (isset($post["toDate"]) && $post["toDate"]) ? date('Y-m-d', strtotime($post["toDate"])) : null
        );
          $rowCount = 0;
          $rowData = array();
        
          $rowData = $this->getReceivingData($limit, $offset, $sortBy, $sortOrder, $search,$dateRange);
          $rowCount = $this->get_receiving_item_count($search,$dateRange);
        
          $data["recordsTotal"] = $rowCount;
          $data["recordsFiltered"] = $rowCount;
          $data["data"] = $rowData;
          return $data;
        }
        
        private function getReceivingData($limit, $offset, $sortBy, $sortOrder, $search = null, $dateRange = null)
        {
            $data = array();
            $filterFields = array('items.sku', 'items.name'); 
            $this->db->select("items.id, items.name, items.sku, CONCAT(FORMAT(SUM(receiving_contents.qty), 2), ' ', uom.uom_code) AS total_quantity", FALSE);
            $this->db->from('items');
            $this->db->join('receiving_contents', 'items.id = receiving_contents.item');
            $this->db->join('receiving', 'receiving.id = receiving_contents.receiving_id');
            $this->db->join('uom', 'items.unit = uom.id');
            $this->db->where('receiving.status', 1);
        
            if ($dateRange && $dateRange['start'] && $dateRange['end']) {
                $this->db->where('receiving.received_date >=', $dateRange['start']);
                $this->db->where('receiving.received_date <=', $dateRange['end']);
            }
            $this->db->group_by('items.id, items.name, items.sku');
        
            if ($search) {
                $this->db->group_start();
                foreach ($filterFields as $key => $field) {
                    if ($key == 0) {
                        $this->db->like($field, $search, "both");
                    } else {
                        $this->db->or_like($field, $search, "both");
                    }
                }
                $this->db->group_end();
            }
        
            if ($limit != -1) {
                $this->db->limit($limit, $offset);
            }
        
            $i = $sortOrder[0]['column'];
            $this->db->order_by($sortBy[$i]['data'], $sortOrder[0]['dir']);
        
            $query = $this->db->get();
            if ($query->num_rows() > 0) {
                $data = $query->result();
            }
            return $data;
        }
        
        
        private function  get_receiving_item_count($search,$dateRange){
          $filterFields = array('items.sku', 'items.name'); 
          $this->db->select("items.id, items.name, items.sku, CONCAT(FORMAT(SUM(receiving_contents.qty), 2), ' ', uom.uom_code) AS total_quantity", FALSE);
          $this->db->from('items');
          $this->db->join('receiving_contents', 'items.id = receiving_contents.item');
          $this->db->join('receiving', 'receiving.id = receiving_contents.receiving_id');
          $this->db->join('uom', 'items.unit = uom.id');
          $this->db->where('receiving.status', 1);
          if ($dateRange && $dateRange['start'] && $dateRange['end']) {
            $this->db->where('receiving.received_date >=', $dateRange['start']);
            $this->db->where('receiving.received_date <=', $dateRange['end']);
        }
        $this->db->group_by('items.id, items.name, items.sku');
          if ($search) {
            $this->db->group_start();
            foreach ($filterFields as $key => $field) {
              if ($key == 0) {
                $this->db->like($field, $search, "both");
            } else {
                $this->db->or_like($field, $search, "both");
            }
            }
            $this->db->group_end();
          }
          $query = $this->db->get();
          return $query->num_rows();
        }
        
        
        function getTotalIssuancePerItem(){
          $data = array();
          $post = $this->input->post();
          $order_val = array(array("column"=>"0", "dir"=>"desc"));
          $search = (isset($post["search"]['value']) && $post["search"]['value']) ? $post["search"]['value'] : false;
          $limit = (isset($post["length"]) && $post["length"]) ? $post["length"] : 10;
          $offset = (isset($post["start"]) && $post["start"]) ? $post["start"] : 0;
          $sortBy =  (isset($post["columns"]) && $post["columns"])? $post["columns"]: 1;
          $sortOrder = (isset($post["order"]) && $post["order"]) ? $post["order"] : $order_val;
          $dateRange = array(
            'start' => (isset($post["fromDate"]) && $post["fromDate"]) ? date('Y-m-d', strtotime($post["fromDate"])) : null,
            'end' => (isset($post["toDate"]) && $post["toDate"]) ? date('Y-m-d', strtotime($post["toDate"])) : null
        );
          $rowCount = 0;
          $rowData = array();
          $rowData = $this->getIssuanceData($limit, $offset, $sortBy, $sortOrder, $search,$dateRange);
          $rowCount = $this->get_issuance_item_count($search,$dateRange);
          $data["recordsTotal"] = $rowCount;
          $data["recordsFiltered"] = $rowCount;
          $data["data"] = $rowData;
          return $data;
        }
        
        private function getIssuanceData($limit, $offset, $sortBy, $sortOrder, $search = null,$dateRange = null){
          $data = array();
          $filterFields = array('items.sku', 'items.name'); 
          $this->db->select("items.id, items.name, items.sku, CONCAT(FORMAT(SUM(issuance_contents.qty), 2), ' ', uom.uom_code) AS total_quantity", FALSE);
          $this->db->from('items');
          $this->db->join('issuance_contents', 'items.id = issuance_contents.item');
          $this->db->join('issuance', 'issuance.id = issuance_contents.issuance_id');
          $this->db->join('uom', 'items.unit = uom.id');
          $this->db->where('issuance.status', 1);
          if ($dateRange && $dateRange['start'] && $dateRange['end']) {
            $this->db->where('issuance.issued_date >=', $dateRange['start']);
            $this->db->where('issuance.issued_date <=', $dateRange['end']);
        }
          $this->db->group_by('items.id, items.name, items.sku');
        
          if ($search) {
              $this->db->group_start();
              foreach ($filterFields as $key => $field) {
                  if ($key == 0) {
                      $this->db->like($field, $search, "both");
                  } else {
                      $this->db->or_like($field, $search, "both");
                  }
              }
              $this->db->group_end();
          }
        
          if ($limit != -1) {
              $this->db->limit($limit, $offset);
          }
        
          $i = $sortOrder[0]['column'];
          $this->db->order_by($sortBy[$i]['data'], $sortOrder[0]['dir']);
        
          $query = $this->db->get();
          if ($query->num_rows() > 0) {
              $data = $query->result();
          }
          return $data;
        }
        
        private function  get_issuance_item_count($search,$dateRange){
          $filterFields = array('items.sku', 'items.name'); 
          $this->db->select("items.id, items.name, items.sku, CONCAT(FORMAT(SUM(issuance_contents.qty), 2), ' ', uom.uom_code) AS total_quantity", FALSE);
          $this->db->from('items');
          $this->db->join('issuance_contents', 'items.id = issuance_contents.item');
          $this->db->join('issuance', 'issuance.id = issuance_contents.issuance_id');
          $this->db->join('uom', 'items.unit = uom.id');
          $this->db->where('issuance.status', 1);
          if ($dateRange && $dateRange['start'] && $dateRange['end']) {
            $this->db->where('issuance.issued_date >=', $dateRange['start']);
            $this->db->where('issuance.issued_date <=', $dateRange['end']);
        }
          $this->db->group_by('items.id, items.name, items.sku');
          if ($search) {
            $this->db->group_start();
            foreach ($filterFields as $key => $field) {
              if ($key == 0) {
                $this->db->like($field, $search, "both");
            } else {
                $this->db->or_like($field, $search, "both");
            }
            }
            $this->db->group_end();
          }
          $query = $this->db->get();
          return $query->num_rows();
        }
    }