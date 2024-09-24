<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Item_issuance_velocity_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();

        //Do your magic here
    }

    function getItemsForIssuanceVelocity()
    {
        /*$columns = $this->input->post("columns");
        $order = $this->input->post("order");
        $start = $this->input->post("start");
        $length = $this->input->post("length");
        $search = $this->input->post("search");
        $draw = (int)$this->input->post("draw");

        $order_field = $columns[$order[0]["column"]]["data"];
        $order_dir = $order[0]["dir"];*/

        $this->db->select("UCASE(items.sku) sku, UCASE(items.name) name, uom.uom_code, 
                           COALESCE(CAST(sum(CASE WHEN issuance.`status`=1 THEN ic.qty ELSE 0 END) AS DECIMAL(10,2)),0) as total_issued_qty, 
                           min(DATE(issuance.issued_date)) as first_issuance, 
                           max(DATE(issuance.issued_date)) as last_issuance, 
                           COALESCE(DATEDIFF(max(DATE(issuance.issued_date)), min(DATE(issuance.issued_date))), 0) as timespan, 
                           COALESCE(CAST(sum(CASE WHEN issuance.`status`=1 THEN ic.qty ELSE 0 END) / 
                           DATEDIFF(max(DATE(issuance.issued_date)), 
                           min(DATE(issuance.issued_date))) AS DECIMAL(10,2)), 0) as average_per_day");
        $this->db->join("issuance_contents ic", "items.id = ic.item", "left");
        $this->db->join("issuance", "ic.issuance_id = issuance.id", "left");
        $this->db->join("uom", "uom.id = items.unit", "inner");
        $this->db->group_by("items.id");

        /*$this->db->like("CONCAT(items.sku, items.name, uom.uom_code)", $search["value"], "both");
        $this->db->order_by($order_field, $order_dir, FALSE);
        $this->db->limit($length, $start);*/

        $q = $this->db->get("items");

        $resultSet = array();
        $resultSet["data"] = $q->result();

        /*$resultSet["recordsTotal"] = $this->getTotalItemsForIssuanceVelocity($search["value"]);
        $resultSet["recordsFiltered"] = $this->getTotalItemsForIssuanceVelocity($search["value"]);*/

        // $resultSet["sql"] = $this->db->last_query();

        return $resultSet;
    }

    /*private function getTotalItemsForIssuanceVelocity($search)
    {
        $this->db->select("items.*");
        $this->db->join("issuance_contents ic", "items.id = ic.item", "left");
        $this->db->join("issuance", "ic.issuance_id = issuance.id", "left");
        $this->db->join("uom", "uom.id = items.unit", "inner");
        $this->db->group_by("items.id");
        $this->db->like("CONCAT(items.sku, items.name, uom.uom_code)", $search, "both");
        return $this->db->count_all_results("items");
    }*/
}

/* End of file .php */