<?php defined('BASEPATH') OR exit('No direct script access allowed');

    class Barcode_model extends CI_Model {
        function getItemsForBarcode() {
            $filter = $this->input->post("filter");
            $filter = !empty($filter) ? array_filter($filter) : $filter;

            $this->db->select("items.*, UCASE(items.sku) sku");
            $this->db->where("status", 1);
            $this->db->where("sku !=", "N/A");
            $this->db->where("sku IS NOT NULL", NULL, FALSE);
            $this->db->where("sku !=", "");
            if (sizeof($filter) > 0) {
                $this->db->where_in("items.id", $filter);
            }
            $this->db->order_by("items.name", "ASC");
            $query = $this->db->get("items items");
            return array(
                "data" => $query->result()
            );
        }

        function getItemsForSelect() {
            $q = isset($_GET['q']) ? $_GET['q'] : '';

            $this->db->select("items.id , UCASE(items.sku) text, 
                               CONCAT('<div class=\"m--font-boldest2 m--regular-font-size-sm1\">', UCASE(items.sku), '</div>', 
                               '<div class=\"m--font-bolder\">', UCASE(items.name), '</div>') html");
            $this->db->where("status", 1);
            $this->db->where("sku !=", "N/A");
            $this->db->where("sku IS NOT NULL", NULL, FALSE);
            $this->db->where("sku !=", "");

            $this->db->like("CONCAT(items.sku, items.name)", $q, "BOTH");

            $this->db->order_by("items.name", "ASC");
            return $this->db->get("items items")->result();
        }
    }

    /* End of file .php */