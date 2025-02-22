<?php defined('BASEPATH') OR exit('No direct script access allowed');

    class Reports extends MY_Controller {
        function __construct() {
            parent::__construct();
            $this->core_layout->addJs("plugins/daterange_picker/daterangepicker.min.js");
            $this->core_layout->addCss("plugins/daterange_picker/daterangepicker.css");
            $this->load->model('Receiving_issuance_model', 'riTotal');
            $this->load->model("Inventory/Items_model", "items_model");
            $this->load->model("Contractors/Contractors_model", "contractors_model");
            $this->load->model("Item_issuance_velocity_model", "velocity");
            $this->load->model('Scope_model', 'scope');
        }

        public function index() {
            $this->load->view('core/templates/header');
            $this->load->view('index');
            $this->load->view('core/templates/footer');
        }

        public function archive() {
            $this->core_layout->setPageTitle("Reports - Receiving Report Archive");
            $this->core_layout->setBodyClass("reports receiving_report archive");
            $this->core_layout->setPrivilegeName("archive_receiving_report");
            $this->load->view('core/templates/header');
            $this->load->view('Archive/index');
            $this->load->view('core/templates/footer');
        }

        public function inventory_report() {
            $this->core_layout->setPageTitle("Reports - Inventory Report");
            $this->core_layout->setBodyClass("reports inventory_report");
            $this->core_layout->setPrivilegeName("inventory_report");
            $this->load->view('core/templates/header');
            $this->load->view('inventory/index');
            $this->load->view('core/templates/footer');
        }

        public function issuance_report() {
            $this->core_layout->setPageTitle("Reports - Issuance Report");
            $this->core_layout->setBodyClass("reports issuance_report");
            $this->core_layout->setPrivilegeName("issuance_report");
            $this->load->view('core/templates/header');
            $this->load->view('issuance/index');
            $this->load->view('core/templates/footer');
        }

        public function receiving_report() {
            $this->core_layout->setPageTitle("Reports - Receiving Report");
            $this->core_layout->setBodyClass("reports receiving_report");
            $this->core_layout->setPrivilegeName("receiving_report");
            $this->load->view('core/templates/header');
            $this->load->view('receiving/index');
            $this->load->view('core/templates/footer');
        }

        public function item_issuance_velocity() {
            $this->core_layout->setPageTitle("Reports - Item Issuance Velocity");
            $this->core_layout->setBodyClass("reports item_issuance_velocity");
            $this->core_layout->setPrivilegeName("item_issuance_velocity");

            // start datatable-button scripts
            $this->core_layout->addJs("plugins/datatable-buttons/dataTables.buttons.min.js");
            $this->core_layout->addJs("plugins/datatable-buttons/pdfmake.min.js");
            $this->core_layout->addJs("plugins/datatable-buttons/buttons.html5.min.js");
            $this->core_layout->addJs("plugins/datatable-buttons/jszip.min.js");
            $this->core_layout->addJs("plugins/datatable-buttons/vfs_fonts.js");
            // end datatable-button scripts

            $this->load->view('core/templates/header');
            $this->load->view('item_issuance_velocity/index');
            $this->load->view('core/templates/footer');
        }

		public function fast_moving() {
            $this->core_layout->setPageTitle("Reports - Fast Moving Report");
            $this->core_layout->setBodyClass("reports fast_moving_report");
            $this->core_layout->setPrivilegeName("fast_moving_report");
            $this->load->view('core/templates/header');
            $this->load->view('fast_moving/index');
            $this->load->view('core/templates/footer');
        }

		public function average_inventory() {
            $this->core_layout->setPageTitle("Reports - Average Inventory Report");
            $this->core_layout->setBodyClass("reports average_inventory_report");
            $this->core_layout->setPrivilegeName("average_inventory_report");
            $this->load->view('core/templates/header');
            $this->load->view('average_inventory/index');
            $this->load->view('core/templates/footer');
        }

		public function cancelled_order() {
            $this->core_layout->setPageTitle("Reports - Cancelled Order Report");
            $this->core_layout->setBodyClass("reports cancelled_order_report");
            $this->core_layout->setPrivilegeName("cancelled_order_report");
            $this->load->view('core/templates/header');
            $this->load->view('cancelled_order/index');
            $this->load->view('core/templates/footer');
        }

		public function request_per_customer() {
            $this->core_layout->setPageTitle("Reports - Request per Customer Report");
            $this->core_layout->setBodyClass("reports request_per_customer_report");
            $this->core_layout->setPrivilegeName("request_per_customer_report");
            $this->load->view('core/templates/header');
            $this->load->view('request_per_customer/index');
            $this->load->view('core/templates/footer');
        }

		public function fuel_statistics() {
            $this->core_layout->setPageTitle("Reports - Fuel Statistics");
            $this->core_layout->setBodyClass("reports fuel_statistics");
            $this->core_layout->setPrivilegeName("fuel_statistics");
            $this->load->view('core/templates/header');
            $this->load->view('reports/fuel_statistics/index');
            $this->load->view('core/templates/footer');
        }

        function get_total_receiving_perItem(){
          $data = $this->riTotal->getTotalReceivingPerItem();
          echo json_encode($data);
        }
        function get_total_issuance_perItem(){
          $data = $this->riTotal->getTotalIssuancePerItem();
          echo json_encode($data);
        }



        function get_item_list() {
            $data = $this->items_model->getInventoryData();
            $this->output
                ->set_content_type('json')
                ->set_output(json_encode($data));
        }

        function issuance_data() {
            $data = $this->items_model->getIssuanceItems();
            $this->output
                ->set_content_type('json')
                ->set_output(json_encode($data));
        }

        function receiving_data() {
            $resultset = array();
            $resultset = $this->items_model->getReceiveItems();

            $this->output
                ->set_content_type('json')
                ->set_output(json_encode($resultset));
        }

        function get_archive() {
            $resultset = array();
            $resultset = $this->items_model->get_archive();

            $this->output
                ->set_content_type('json')
                ->set_output(json_encode($resultset));
        }

        function get_inout($today = null) {
            $data = array();
            $query = $this->db->get_where("items", array("status" => 1));
            if ($query->num_rows() > 0) {
                foreach ($query->result() as $rs) {
                    $irr = $this->getReceivingTotalDaily($today, $rs->id);
                    $iss = $this->getIssuanceTotalDaily($today, $rs->id);

                    $rowData = array();
                    $rowData["id"] = $rs->id;
                    $rowData["stock_code"] = $rs->sku;
                    $rowData["name"] = $rs->name;
                    $rowData["inv_in"] = $irr;
                    $rowData["inv_out"] = $iss;
                    $data[] = $rowData;
                }
            }

            echo "<pre>";
            var_dump($data);
        }

        function getIssuanceTotalDaily($today = null, $id = null) {
            $totalQty = 0;
            $this->db->select_sum("a.qty");
            $this->db->from("issuance_contents as a");
            $this->db->join("issuance as b", "b.id = a.issuance_id", "left");
            $this->db->where("a.item", $id);
            $this->db->group_start();
            $this->db->where("b.issued_date >=", date("Y-m-d", strtotime($today)));
            $this->db->where("b.issued_date <=", date("Y-m-d", strtotime("+1 day", strtotime($today))));
            $this->db->group_end();

            $query = $this->db->get();

            if ($query->num_rows() == 1) {
                $row = $query->row();
                if ($row->qty) {
                    $totalQty = $row->qty;
                }
            }

            return $totalQty;
        }

        function getReceivingTotalDaily($today = null, $id = null) {
            $totalQty = 0;
            $this->db->select_sum("a.qty");
            $this->db->select("DATE_FORMAT(b.received_date, '%Y-%m-%d') as received_date, a.item");
            $this->db->from("receiving_contents as a");
            $this->db->join("receiving as b", "b.id = a.receiving_id", "left");
            $this->db->where("a.item", $id);
            $this->db->group_start();
            $this->db->where("b.received_date >=", date("Y-m-d", strtotime($today)));
            $this->db->where("b.received_date <=", date("Y-m-d", strtotime("+1 day", strtotime($today))));
            $this->db->group_end();

            $query = $this->db->get();

            if ($query->num_rows() == 1) {
                $row = $query->row();
                if ($row->qty) {
                    $totalQty = $row->qty;
                }
            }

            return $totalQty;
        }

        function getInventoryDatarework() {
            $data = $this->items_model->getInventoryDatarework();
            $this->output
                ->set_content_type('json')
                ->set_output(json_encode($data));
        }

        function get_items_for_issuance_velocity() {
            $data = $this->velocity->getItemsForIssuanceVelocity();
            echo json_encode($data);
        }

		function get_fast_moving_range(){
			$data = $this->items_model->getFastMovingRange();
            $this->output
                ->set_content_type('json')
                ->set_output(json_encode($data));
		}

		function get_average_inventory_range(){
			$data = $this->items_model->getAverageInventoryRange();
            $this->output
                ->set_content_type('json')
                ->set_output(json_encode($data));
		}

		function get_cancelled_order(){
			$data = $this->items_model->getCancelledOrder();
            $this->output
                ->set_content_type('json')
                ->set_output(json_encode($data));
		}

		function get_request_per_customer(){
			$data = $this->items_model->getRequestperCustomer();
            $this->output
                ->set_content_type('json')
                ->set_output(json_encode($data));
		}

        public function scope_report() {
            // $this->core_layout->addJs("plugins/datatable-buttons/dataTables.buttons.min.js");
            // $this->core_layout->addJs("plugins/datatable-buttons/pdfmake.min.js");
            // $this->core_layout->addJs("plugins/datatable-buttons/buttons.html5.min.js");
            // $this->core_layout->addJs("plugins/datatable-buttons/jszip.min.js");
            // $this->core_layout->addJs("plugins/datatable-buttons/vfs_fonts.js");
            $this->core_layout->addJs("js/dataTables.rowGroup.min.js");

            // start amcharts4
            $this->core_layout->addJs("plugins/amcharts4/core.js");
            $this->core_layout->addJs("plugins/amcharts4/charts.js");
            $this->core_layout->addJs("plugins/amcharts4/themes/material.js");
            $this->core_layout->addJs("plugins/amcharts4/themes/animated.js");
            $this->core_layout->addJs("plugins/amcharts4/themes/material.js");
            // end amcharts4
            
            $this->core_layout->setPageTitle("Reports - Scope of Work Report");
            $this->core_layout->setBodyClass("reports scope_report");
            $this->core_layout->setPrivilegeName("scope_report");
            $this->load->view('core/templates/header');
            $this->load->view('scope/index');
            $this->load->view('core/templates/footer');
        }

        function get_all_scope(){
            $data = $this->scope->getAllScope();
            $this->output
                ->set_content_type("json")
                ->set_output(json_encode($data));
        }
        
        function get_all_sub_scope($id = 0){
            $data = $this->scope->getAllSubScope($id);
            $this->output
                ->set_content_type("json")
                ->set_output(json_encode($data));
        }
        
        function get_scope_report(){
            $data = $this->scope->getScopeReport();
            $this->output
                ->set_content_type("json")
                ->set_output(json_encode($data));
        }
        
        function get_all_items($parent = 0, $child = 0){
            $data = $this->scope->getAllItems($parent, $child);
            $this->output
                ->set_content_type("json")
                ->set_output(json_encode($data));
        }
        
        function get_all_tags(){
            $data = $this->scope->getAllTags();
            $this->output
                ->set_content_type("json")
                ->set_output(json_encode($data));
        }
    }
