<?php 
    defined('BASEPATH') OR exit('No direct script access allowed');
    class Sync_model extends CI_Model{

        protected $itemTable = 'items';
        protected $categoryTable = 'category';

        function __construct(){
            parent::__construct();
        }

        function get_all_data(){
            $resultset = array();

            $this->db->select('a.id, a.name, a.sku, a.inventory_sku, a.qty, b.name as category_name, a.image');
            $this->db->from($this->itemTable.' as a');
            $this->db->join($this->categoryTable.' as b', 'b.id = a.category_id', 'LEFT');
            $this->db->where('a.status', 1);

            $query = $this->db->get();

            $arrData = array();

            if($query->num_rows() > 0){
                foreach($query->result() as $key => $rs){
                    $temp_path = realpath("uploads/images/stocks/$rs->image");
                    $img = null;

                    $_data = $this->getRunningBalance($rs->id);
                    
                    $rs->in = $_data['in'];
                    $rs->out = $_data['out'];
                    $rs->running_balance = $_data['rb'];

                    if(!empty($rs->image) && $rs->image){
                        if(file_exists($temp_path)){
                            $img = base_url("uploads/images/stocks/$rs->image");
                        }
                    }
                    
                    $rs->image = $rs->image ? $rs->image : NULL;
                    $rs->image_path = $img;

                    $arrData[$key] = $rs;
                }

                foreach ($arrData as $k => $v) {
                    $result[] = $v;
                }
            }

            return array('data' => $result);
        }

        function getRunningBalance($id){
            $temp_in = 0;
            $temp_out = 0;
            $resultarray = array();

            $sqlSelect = "SELECT issuance_contents.qty, issuance.reference_no, issuance.issued_date as transaction_date FROM issuance 
                LEFT JOIN issuance_contents ON issuance.id = issuance_contents.issuance_id 
                LEFT JOIN items ON items.id=issuance_contents.item 
                WHERE issuance_contents.item = {$id} AND issuance.status = 1 
                UNION ALL
                SELECT receiving_contents.qty, receiving.reference_no, receiving.received_date as transaction_date FROM receiving 
                LEFT JOIN receiving_contents ON receiving.id = receiving_contents.receiving_id 
                LEFT JOIN items ON items.id=receiving_contents.item 
                WHERE receiving_contents.item = {$id} AND receiving.status = 1
                UNION ALL
                SELECT physical_inventory_contents.variance as qty, physical_inventory.ref_no as reference_no, physical_inventory.date_confirmed as transaction_date FROM physical_inventory 
                LEFT JOIN physical_inventory_contents ON physical_inventory.id = physical_inventory_contents.pi_id 
                LEFT JOIN items ON items.id=physical_inventory_contents.item_id 
                WHERE physical_inventory_contents.item_id = {$id} AND physical_inventory.status = 1 AND physical_inventory_contents.status = 'valid'
                ORDER BY transaction_date ASC";
            
            $q = $this->db->query($sqlSelect);

            $rb = $this->getItemBeginBal($id);

            $indexes = array();
            if($q->num_rows() > 0){
                foreach($q->result_array() as $key => $_query){
                    $string = $_query["reference_no"];
                    $indexes[$key] = $key;
                    $data = array();

                    if($string[0] == "P"){
                        $tempQty = $_query["qty"];
                        $absQty = abs($tempQty);

                        if(floatval($tempQty) < 0){
                            $temp_out = $temp_out + $absQty; 
                            $rb = $rb - $absQty;
                        }else{ 
                            $temp_in = $temp_in + $absQty; 
                            $rb = $rb + $absQty;
                        }
                    }else if($string[0] == "I" || $string[0] == "F"){
                        $temp_out = $temp_out + $_query["qty"];
                        $rb = $rb - $_query["qty"];
                    }else{
                        $temp_in = $temp_in + $_query["qty"];
                        $rb = $rb + $_query["qty"];
                    }
                }
            }
            return array('in' => $temp_in, 2, 'out' => $temp_out, 2, 'rb' => $rb, 2);
        }

        function getItemBeginBal($itemid = null){
            $this->db->select("beginning_qty, qty");
            $this->db->from("items");
            $this->db->where("id",$itemid);
            $query = $this->db->get();
            $row = $query->row();

            $result = (isset($row->beginning_qty) && $row->beginning_qty != null) ? $row->beginning_qty : $row;
            return $result;
		}
    }