<?php defined('BASEPATH') OR exit('No direct script access allowed');

    class Max_qty_model extends CI_Model {
        protected $maxQtyExtensionRequestsTable = "max_qty_extension_requests";
        protected $itemsTable = "items";

        public function __construct() {
            parent::__construct();
        }

        function getMaxQtyReportList() {
            $this->db->select("mx_req.id, items.sku, UCASE(items.name) name, items.initial_max_qty, items.max_qty, items.created_at,
                               (items.max_qty - items.initial_max_qty) variance, COUNT(mx_req.item_id) times_extended, items.id itemId");
            $this->db->join($this->maxQtyExtensionRequestsTable . " mx_req", "mx_req.item_id = items.id AND mx_req.status = 1", "LEFT");
            $this->db->where("items.status", 1);
            $this->db->group_by("items.id");
            $query = $this->db->get($this->itemsTable . " items");

            return array(
                "data" => $query->result(),
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
            );
        }

        function getItemMaxQtyExtensionRequestHistory($itemId) {
            $this->db->where("mx_req.item_id", $itemId);
            $this->db->select("mx_req.*, CONCAT(emp.firstname, ' ', emp.firstname) _confirmed_by, 
                               CONCAT(emp2.firstname, ' ', emp2.firstname) _created_by");
            $this->db->join("tblemployees emp", "emp.id = mx_req.confirmed_by", "LEFT");
            $this->db->join("tblemployees emp2", "emp2.id = mx_req.created_by", "INNER");
            $this->db->order_by("mx_req.confirmed_at", "DESC");
            $history = $this->db->get($this->maxQtyExtensionRequestsTable . " mx_req")->result();
            $sql = $this->db->last_query();

            $this->db->reset_query(); 

            $this->db->where("items.id", $itemId); 
            $item = $this->db->get($this->itemsTable . " items")->row();

            return array(
                "item" => $item,
                "history" => $history
            );
        }
    }

    /* End of file .php */