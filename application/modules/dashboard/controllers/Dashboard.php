<?php defined('BASEPATH') OR exit('No direct script access allowed');

    class Dashboard extends MY_Controller {
        protected $startWeek = "";
        protected $endWeek = "";
        protected $startMonth = "";
        protected $endMonth = "";

        function __construct() {
            parent::__construct();
            $this->authenticate->doRedirect();
            $this->core_layout->setBodyClass("dashboard");
            $this->core_layout->setPrivilegeName("dashboard");

            $this->startWeek = date("Y-m-d", strtotime("monday this week"));
            $this->endWeek = date("Y-m-d", strtotime("sunday this week"));

            $this->startMonth = date("Y-m-1");
            $this->endMonth = date("Y-m-t");
            $this->load->model("dashboard/count_m", "count_m");
            $this->load->model("dashboard/Inventory_statistic_model", "inv_stat");

            date_default_timezone_set('Asia/Manila');
        }

        public function index() {
            $receivedToday = $this->getReceivedItemToday();
            $issuedToday = $this->getIssuedItemToday();

            $receivedWeekly = $this->getReceivedItemWeekly();
            $issuedWeekly = $this->getIssuedItemWeekly();

            $receivedMonthly = $this->getReceivedItemMonthly();
            $issuedMonthly = $this->getIssuedItemMonthly();

            $arrData = array();
            $arrData["received_today"] = $receivedToday;
            $arrData["issued_today"] = $issuedToday;

            $arrData["received_weekly"] = $receivedWeekly;
            $arrData["issued_weekly"] = $issuedWeekly;

            $arrData["received_monthly"] = $receivedMonthly;
            $arrData["issued_monthly"] = $issuedMonthly;

            $arrData["list"] = array(
                "priority" => $this->db
                    ->select("id, name")
                    ->where("status", 1)
                    ->get('priority')->result(),
                "category" => $this->db
                    ->select("id, name")
                    ->where("status", 1)
                    ->get('category')->result()
            );

            // start amcharts4
            $this->core_layout->addJs("plugins/amcharts4/core.js");
            $this->core_layout->addJs("plugins/amcharts4/charts.js");
            $this->core_layout->addJs("plugins/amcharts4/themes/material.js");
            $this->core_layout->addJs("plugins/amcharts4/themes/animated.js");
            $this->core_layout->addJs("plugins/amcharts4/themes/material.js");
            // end amcharts4

            // start datatable-button scripts
            $this->core_layout->addJs("plugins/datatable-buttons/dataTables.buttons.min.js");
            $this->core_layout->addJs("plugins/datatable-buttons/pdfmake.min.js");
            $this->core_layout->addJs("plugins/datatable-buttons/buttons.html5.min.js");
            $this->core_layout->addJs("plugins/datatable-buttons/jszip.min.js");
            $this->core_layout->addJs("plugins/datatable-buttons/vfs_fonts.js");
            // end datatable-button scripts

            $this->load->view('core/templates/header');
            $this->load->view('index', $arrData);
            $this->load->view('core/templates/footer');
        }



        function get_total_receiving_perItem(){
          $data = $this->inv_stat->getTotalReceivingPerItem();
          echo json_encode($data);
        }
        function get_total_issuance_perItem(){
          $data = $this->inv_stat->getTotalIssuancePerItem();
          echo json_encode($data);
        }
        
        function count1() {
            $data = $this->count_m->count_active1();
            echo json_encode($data);
        }

        function count2() {
            $data = $this->count_m->count_archive1();
            echo json_encode($data);
        }

        function count3() {
            $data = $this->count_m->count_active2();
            echo json_encode($data);
        }

        function count4() {
            $data = $this->count_m->count_archive2();
            echo json_encode($data);
        }

        function getReceivedItemToday() {
            $arrData = array();
            $dateToday = date("Y-m-d");
            $this->db->select("a.qty, b.*, c.name, c.sku");
            $this->db->from("receiving_contents a");
            $this->db->join("receiving b", "b.id = a.receiving_id", "left");
            $this->db->join("items c", "c.id = a.item", "left");
            $this->db->like("b.created_at", $dateToday);
            $this->db->order_by("b.created_at", "DESC");
            $query = $this->db->get();

            if ($query->num_rows() > 0) {
                foreach ($query->result() as $rs) {
                    $userData = $this->core_layout->getUserData($rs->created_by);
                    $displayName = (isset($userData["display_name_1"]) && $userData["display_name_1"]) ? $userData["display_name_1"] : "---";
                    $rs->created_by = $displayName;
                    $arrData[] = $rs;
                }
            }

            return $arrData;
        }

        function getIssuedItemToday() {
            $arrData = array();
            $dateToday = date("Y-m-d");
            $this->db->select("a.qty, b.*, c.name, c.sku, d.name as contractor");
            $this->db->from("issuance_contents a");
            $this->db->join("issuance b", "b.id = a.issuance_id", "left");
            $this->db->join("items c", "c.id = a.item", "left");
            $this->db->join("contractors d", "d.id = b.issued_to", "left");
            $this->db->like("b.created_at", $dateToday);
            $this->db->order_by("b.created_at", "DESC");
            $query = $this->db->get();

            if ($query->num_rows() > 0) {
                foreach ($query->result() as $rs) {
                    $userData = $this->core_layout->getUserData($rs->created_by);
                    $displayName = (isset($userData["display_name_1"]) && $userData["display_name_1"]) ? $userData["display_name_1"] : "---";
                    $rs->created_by = $displayName;
                    $arrData[] = $rs;
                }
            }

            return $arrData;
        }

        function getReceivedItemWeekly() {
            $arrData = array();
            $dateToday = date("Y-m-d");
            $this->db->select("a.qty, b.*, c.name, c.sku");
            $this->db->from("receiving_contents a");
            $this->db->join("receiving b", "b.id = a.receiving_id", "left");
            $this->db->join("items c", "c.id = a.item", "left");
            $this->db->where("b.created_at >=", $this->startWeek);
            $this->db->where("b.created_at <=", $this->endWeek);
            $this->db->order_by("b.created_at", "DESC");
            $query = $this->db->get();

            if ($query->num_rows() > 0) {
                foreach ($query->result() as $rs) {
                    $userData = $this->core_layout->getUserData($rs->created_by);
                    $displayName = (isset($userData["display_name_1"]) && $userData["display_name_1"]) ? $userData["display_name_1"] : "---";
                    $rs->created_by = $displayName;
                    $arrData[] = $rs;
                }
            }

            return $arrData;
        }

        function getIssuedItemWeekly() {

            $arrData = array();
            $dateToday = date("Y-m-d");
            $this->db->select("a.qty, b.*, c.name, c.sku, d.name as contractor");
            $this->db->from("issuance_contents a");
            $this->db->join("issuance b", "b.id = a.issuance_id", "left");
            $this->db->join("items c", "c.id = a.item", "left");
            $this->db->join("contractors d", "d.id = b.issued_to", "left");
            $this->db->where("b.created_at >=", $this->startWeek);
            $this->db->where("b.created_at <=", $this->endWeek);
            $this->db->order_by("b.created_at", "DESC");
            $query = $this->db->get();

            if ($query->num_rows() > 0) {
                foreach ($query->result() as $rs) {
                    $userData = $this->core_layout->getUserData($rs->created_by);
                    $displayName = (isset($userData["display_name_1"]) && $userData["display_name_1"]) ? $userData["display_name_1"] : "---";
                    $rs->created_by = $displayName;
                    $arrData[] = $rs;
                }
            }

            return $arrData;
        }

        function getReceivedItemMonthly() {
            $arrData = array();
            $dateToday = date("Y-m-d");
            $this->db->select("a.qty, b.*, c.name, c.sku");
            $this->db->from("receiving_contents a");
            $this->db->join("receiving b", "b.id = a.receiving_id", "left");
            $this->db->join("items c", "c.id = a.item", "left");
            $this->db->where("b.created_at >=", $this->startMonth);
            $this->db->where("b.created_at <=", $this->endMonth);
            $this->db->order_by("b.created_at", "DESC");
            $query = $this->db->get();

            if ($query->num_rows() > 0) {
                foreach ($query->result() as $rs) {
                    $userData = $this->core_layout->getUserData($rs->created_by);
                    $displayName = (isset($userData["display_name_1"]) && $userData["display_name_1"]) ? $userData["display_name_1"] : "---";
                    $rs->created_by = $displayName;
                    $arrData[] = $rs;
                }
            }

            return $arrData;
        }

        function getIssuedItemMonthly() {

            $arrData = array();
            $dateToday = date("Y-m-d");
            $this->db->select("a.qty, b.*, c.name, c.sku, d.name as contractor");
            $this->db->from("issuance_contents a");
            $this->db->join("issuance b", "b.id = a.issuance_id", "left");
            $this->db->join("items c", "c.id = a.item", "left");
            $this->db->join("contractors d", "d.id = b.issued_to", "left");
            $this->db->where("b.created_at >=", $this->startMonth);
            $this->db->where("b.created_at <=", $this->endMonth);
            $this->db->order_by("b.created_at", "DESC");
            $query = $this->db->get();

            if ($query->num_rows() > 0) {
                foreach ($query->result() as $rs) {
                    $userData = $this->core_layout->getUserData($rs->created_by);
                    $displayName = (isset($userData["display_name_1"]) && $userData["display_name_1"]) ? $userData["display_name_1"] : "---";
                    $rs->created_by = $displayName;
                    $arrData[] = $rs;
                }
            }

            return $arrData;
        }

        function get_inventory_statistics($offset, $size) {
            $data = $this->inv_stat->getInventoryStatistics($offset, $size);
            echo json_encode($data);
        }

        function get_inventory_statistics_tabular_representation() {
            $data = $this->inv_stat->getInventoryStatisticsTabularRepresentation();
        }

        function get_nearing_minimum_items($offset, $size) {
            $data = $this->inv_stat->getNearingMinimumItems($offset, $size);
            echo json_encode($data);
        }

        function get_inventory_with_and_without_min_qty_count() {
            $data = $this->inv_stat->getInventoryWithAndWithoutMinQtyCount();
            echo json_encode($data);
        }

        function get_inventory_with_and_without_max_qty_count() {
            $data = $this->inv_stat->getInventoryWithAndWithoutMaxQtyCount();
            echo json_encode($data);
        }

        function get_inventory_with_and_without_reorder_qty_count() {
            $data = $this->inv_stat->getInventoryWithAndWithoutReorderQtyCount();
            echo json_encode($data);
        }

        function get_inventory_with_and_without_critical_level_count() {
            $data = $this->inv_stat->getInventoryWithAndWithoutCriticalLevelCount();
            echo json_encode($data);
        }

        function get_inventory_items_form_min_qty_setting($withMinQty = 1) {
            $data = $this->inv_stat->getInventoryItemsFormMinQtySetting($withMinQty);
            echo json_encode($data);
        }

        function get_inventory_items_form_max_qty_setting($withMaxQty = 1) {
            $data = $this->inv_stat->getInventoryItemsFormMaxQtySetting($withMaxQty);
            echo json_encode($data);
        }

        function get_inventory_items_form_reorder_qty_setting($withReorderQty = 1) {
            $data = $this->inv_stat->getInventoryItemsFormReorderQtySetting($withReorderQty);
            echo json_encode($data);
        }

        function get_inventory_items_form_critical_level_percentage_setting($withCriticalLevelPercentage = 1) {
            $data = $this->inv_stat->getInventoryItemsFormCriticalLevelPercentageSetting($withCriticalLevelPercentage);
            echo json_encode($data);
        }

        function get_inventory_items_header_for_stock_storage_life() {
            $data = $this->inv_stat->getInventoryItemsHeaderForStockStorageLife();
            echo json_encode($data);
        }

        function get_inventory_items_for_stock_storage_life($export = 0) {
            $data = $this->inv_stat->getInventoryItemsForStockStorageLife($export);
            echo json_encode($data);
        }

        function get_inventory_items_for_nearing_min_qty($export = 0) {
            $data = $this->inv_stat->getInventoryItemsForNearingMinQty($export);
            echo json_encode($data);
        }

        function get_color_setting() {
            $nonConditional = $this->input->post("nonConditional");
            $data = $this->inv_stat->getColorSetting($nonConditional);
            echo json_encode($data);
        }

        function get_legends() {
            // $data = $this->inv_stat->($nonConditional);
            //echo json_encode($data);
        }

		function get_average_inventory_graph(){
			$data = $this->inv_stat->getAverageInventoryGraph();
            $this->output
                ->set_content_type("json")
                ->set_output(json_encode($data));
		}

		function get_cancelled_transactions(){
			$data = $this->inv_stat->getCancelledTransactions();
            $this->output
                ->set_content_type("json")
                ->set_output(json_encode($data));
		}
		
		function get_active_transactions(){
			$data = $this->inv_stat->getActiveTransactions();
            $this->output
                ->set_content_type("json")
                ->set_output(json_encode($data));
		}

        function get_scope_of_work(){
            $data = $this->inv_stat->getScopeOfWork();
            $this->output
                ->set_content_type("json")
                ->set_output(json_encode($data));
        }
		
        function get_all_tags(){
            $data = $this->inv_stat->getAllTags();
            $this->output
                ->set_content_type("json")
                ->set_output(json_encode($data));
        }
    }
