<?php defined('BASEPATH') OR exit('No direct script access allowed');

    class Inventory extends MY_Controller {
        function __construct() {
            parent::__construct();
            $this->load->model("inventory/uom_model");
            $this->load->model("inventory/items_model");
            $this->load->model("inventory/category_model");
            $this->load->model("inventory/priority_model");
            $this->load->model("inventory/Inventory_checking_model", "inv_checking");
            date_default_timezone_set("Asia/Manila");
        }

        public function update_stock_items() {
            $this->core_layout->setPageTitle("Inventory - Update Stock Items");
            $this->core_layout->setBodyClass("inventory inventory_update_item");
            $this->core_layout->setPrivilegeName("inventory_update_item");

            $this->core_layout->addJs("plugins/fileupload/js/vendor/jquery.ui.widget.js");
            $this->core_layout->addJs("plugins/fileupload/js/jquery.iframe-transport.js");
            $this->core_layout->addJs("plugins/fileupload/js/jquery.fileupload.js");
            $this->core_layout->addCss("plugins/fileupload/css/jquery.fileupload.css");

            $this->load->view('core/templates/header');
            $this->load->view('items/update_items');
            $this->load->view('core/templates/footer');
        }

        public function index() {
            $this->load->view('core/templates/header');
            $this->load->view('index');
            $this->load->view('core/templates/footer');
        }

        public function items($data = null) {
            $arrData = array();
            if($data){
                $arrData['q'] = $data;
            }

            $this->core_layout->setPageTitle("Inventory - Items");
            $this->core_layout->setBodyClass("inventory inventory_items");
            $this->core_layout->setPrivilegeName("inventory_items");

            $this->core_layout->addJs("plugins/fileupload/js/vendor/jquery.ui.widget.js");
            $this->core_layout->addJs("plugins/fileupload/js/jquery.iframe-transport.js");
            $this->core_layout->addJs("plugins/fileupload/js/jquery.fileupload.js");
            $this->core_layout->addCss("plugins/fileupload/css/jquery.fileupload.css");
            $this->load->view('core/templates/header');
            $this->load->view('items/index', $arrData);
            $this->load->view('core/templates/footer');
        }

        function add_item() {
            $resultset = array();
            $resultset = $this->items_model->addInventoryItems();

            $this->output
                ->set_content_type('json')
                ->set_output(json_encode($resultset));
        }

        public function get_item_list() {
            $data = $this->items_model->getItemsList();
            $this->output
                ->set_content_type('json')
                ->set_output(json_encode($data));
        }

        public function get_archive_list() {
            $data = $this->items_model->getArchivedList();
            $this->output
                ->set_content_type('json')
                ->set_output(json_encode($data));
        }

        public function uom() {
            $this->core_layout->setPageTitle("Inventory - Uom");
            $this->core_layout->setBodyClass("inventory inventory_uom");
            $this->core_layout->setPrivilegeName("inventory_uom");

            $this->load->view('core/templates/header');
            $this->load->view('uom/index');
            $this->load->view('core/templates/footer');
        }

        function add_uom() {
            $resultset = array();
            $resultset = $this->uom_model->addInventoryUom();

            $this->output
                ->set_content_type('json')
                ->set_output(json_encode($resultset));
        }

        public function get_uom_list() {
            $data = $this->uom_model->getUomList();
            $this->output
                ->set_content_type('json')
                ->set_output(json_encode($data));
        }

        public function get_inventory_uom() {
            $data = $this->uom_model->getInventoryUomItem();
            $this->output
                ->set_content_type('json')
                ->set_output(json_encode($data));
        }

        public function get_inventory_item() {
            $data = $this->items_model->getInventoryItemData();
            $this->output
                ->set_content_type('json')
                ->set_output(json_encode($data));
        }

        /** update section **/
        function update_uom() {
            $resultset = array();
            $resultset = $this->uom_model->updateInventoryUom();

            $this->output
                ->set_content_type('json')
                ->set_output(json_encode($resultset));
        }

        function update_items() {
            $resultset = array();
            $resultset = $this->items_model->updateInventoryItems();

            $this->output
                ->set_content_type('json')
                ->set_output(json_encode($resultset));
        }

        function generate_stocks_report() {
            $resultset = array();
            $resultset = $this->items_model->generateStocksReport();

            $this->output
                ->set_content_type('json')
                ->set_output(json_encode($resultset));
        }

        /** update section **/

        function remove_uom() {
            $resultset = array();
            $resultset = $this->uom_model->removeInventoryUom();

            $this->output
                ->set_content_type('json')
                ->set_output(json_encode($resultset));
        }

        function remove_item() {
            $resultset = array();
            $resultset = $this->items_model->removeInventoryItem();

            $this->output
                ->set_content_type('json')
                ->set_output(json_encode($resultset));
        }

        function archive_item() {
            $resultset = array();
            $resultset = $this->items_model->archiveInventoryItem();

            $this->output
                ->set_content_type('json')
                ->set_output(json_encode($resultset));
        }

        public function checkInventoryCode() {
            $data = $this->items_model->checkInventoryCode();
            $this->output
                ->set_content_type("json")
                ->set_output(json_encode($data));
        }

        function get_issuance_items() {
            $resultset = array();
            $resultset = $this->items_model->getIssuanceItems();

            $this->output
                ->set_content_type('json')
                ->set_output(json_encode($resultset));
        }

        function select2_get_current_items() {
            $resultset = array();
            $resultset = $this->items_model->select2GetCurrentItems();

            $this->output
                ->set_content_type('json')
                ->set_output(json_encode($resultset));
        }

        function get_searched_item() {
            $resultset = array();
            $resultset = $this->items_model->getSearchedItem();

            $this->output
                ->set_content_type('json')
                ->set_output(json_encode($resultset));
        }

        function get_searched_item_bq() {
            $resultset = array();
            $resultset = $this->items_model->getSearchedItemBq();

            $this->output
                ->set_content_type('json')
                ->set_output(json_encode($resultset));
        }

        function set_reorder_items() {
            $resultset = array();
            $resultset = $this->items_model->setReorderedItems();

            $this->output
                ->set_content_type('json')
                ->set_output(json_encode($resultset));
        }

        function set_beginning_items() {
            $resultset = array();
            $resultset = $this->items_model->setBeginningItems();

            $this->output
                ->set_content_type('json')
                ->set_output(json_encode($resultset));
        }

        function get_history_list() {
            $resultset = array();
            $resultset = $this->items_model->setHistoryList();

            $this->output
                ->set_content_type('json')
                ->set_output(json_encode($resultset));
        }

        function readExcel() {
            $this->load->library('csvreader');
            $result = $this->csvreader->parse_file(base_url('uploads/stocks/12345.csv'));

            $data['csvData'] = $result;
            echo "<pre>";
            var_dump($data);
            //$this->load->view('view_csv', $data);
        }

        function moveUploadedFile() {
            echo "<pre>";
            $config['upload_path'] = './uploads/stocks';
            $config['allowed_types'] = 'csv';
            $config['max_size'] = '100';

            $this->load->library('upload', $config);

            if (!$this->upload->do_upload()) {
                $error = array('error' => $this->upload->display_errors());
                var_dump($error);
            } else {
                $data = array('upload_data' => $this->upload->data());
                var_dump($data);
            }
        }

        function update_qty() {
            $data = $this->items_model->updateBeginningQuantity();
            echo $data;
        }

        function category() {
            $this->core_layout->setPageTitle("Inventory - Category");
            $this->core_layout->setBodyClass("inventory inventory_category");
            $this->core_layout->setPrivilegeName("inventory_category");

            $this->load->view('core/templates/header');
            $this->load->view('category/index');
            $this->load->view('core/templates/footer');
        }

        function get_category_list() {
            $data = $this->category_model->getCategoryList();
            $this->output
                ->set_content_type("json")
                ->set_output(json_encode($data));
        }

        function add_category() {
            $data = $this->category_model->addCategory();
            $this->output
                ->set_content_type("json")
                ->set_output(json_encode($data));
        }

        function edit_category() {
            $data = $this->category_model->editCategory();
            $this->output
                ->set_content_type("json")
                ->set_output(json_encode($data));
        }

        function get_category() {
            $data = $this->category_model->getCategory();
            $this->output
                ->set_content_type("json")
                ->set_output(json_encode($data));
        }

        function assign_stocks($cat_id = null) {
            $data = $this->category_model->assignStocks($cat_id);
            $this->output
                ->set_content_type("json")
                ->set_output(json_encode($data));
        }

        function selectStock() {
            $data = $this->category_model->selectStocks();
            $this->output
                ->set_content_type("json")
                ->set_output(json_encode($data));
        }

        function deselectStock() {
            $data = $this->category_model->deselectStocks();
            $this->output
                ->set_content_type("json")
                ->set_output(json_encode($data));
        }

        function priority() {
            $this->core_layout->setPageTitle("Inventory - Priority");
            $this->core_layout->setBodyClass("inventory inventory_priority");
            $this->core_layout->setPrivilegeName("inventory_priority");

            $this->load->view('core/templates/header');
            $this->load->view('priority/index');
            $this->load->view('core/templates/footer');
        }

        function get_priority_list() {
            $data = $this->priority_model->getPriorityList();
            $this->output
                ->set_content_type("json")
                ->set_output(json_encode($data));
        }

        function add_priority() {
            $data = $this->priority_model->addPriority();
            $this->output
                ->set_content_type("json")
                ->set_output(json_encode($data));
        }

        function edit_priority() {
            $data = $this->priority_model->editPriority();
            $this->output
                ->set_content_type("json")
                ->set_output(json_encode($data));
        }

        function get_priority() {
            $data = $this->priority_model->getPriority();
            $this->output
                ->set_content_type("json")
                ->set_output(json_encode($data));
        }

        function assign_stocks_prio($cat_id = null) {
            $data = $this->priority_model->assignStocksPrio($cat_id);
            $this->output
                ->set_content_type("json")
                ->set_output(json_encode($data));
        }

        function selectStockPrio() {
            $data = $this->priority_model->selectStocks();
            $this->output
                ->set_content_type("json")
                ->set_output(json_encode($data));
        }

        function deselectStockPrio() {
            $data = $this->priority_model->deselectStocks();
            $this->output
                ->set_content_type("json")
                ->set_output(json_encode($data));
        }

        public function physical_inventory() {
            $this->core_layout->setPageTitle("Physical Inventory");
            $this->core_layout->setBodyClass("inventory_checking physical_inventory");
            $this->core_layout->setPrivilegeName("physical_inventory");

            $this->load->view('core/templates/header');
            $this->load->view('inventory_checking/physical_inventory/index');
            $this->load->view('core/templates/footer');
        }

        public function physical_inventory_list_by_sku() {
            $this->core_layout->setPageTitle("Physical Inventory list by SKU");
            $this->core_layout->setBodyClass("inventory_checking physical_inventory");
            $this->core_layout->setPrivilegeName("physical_inventory");

            $this->load->view('core/templates/header');
            $this->load->view('inventory_checking/physical_inventory/itemized');
            $this->load->view('core/templates/footer');
        }

        public function transaction_updates() {
            $this->core_layout->setPageTitle("Qty. Updates");
            $this->core_layout->setBodyClass("inventory_checking trans_updates");
            $this->core_layout->setPrivilegeName("trans_updates");

            $this->load->view('core/templates/header');
            $this->load->view('trans_updates/index');
            $this->load->view('core/templates/footer');
        }

        public function max_qty_extension() {
            $this->core_layout->setPageTitle("Max. Qty. Extension");
            $this->core_layout->setBodyClass("inventory_checking max_qty_extension");
            $this->core_layout->setPrivilegeName("max_qty_extension");

            $this->load->view('core/templates/header');
            $this->load->view('max_qty_extension/index');
            $this->load->view('core/templates/footer');
        }

        public function new_physical_inventory() {
            $this->core_layout->setPageTitle("New Physical Inventory");
            $this->core_layout->setBodyClass("inventory_checking physical_inventory/new");
            $this->core_layout->setPrivilegeName("physical_inventory");

            $data["user"] = json_decode(json_encode($this->session->userdata["logged_in"]));
            $data["ref_no"] = $this->inv_checking->generateNewPiRefNo();

            $this->load->view('core/templates/header');
            $this->load->view('inventory_checking/physical_inventory/new', $data);
            $this->load->view('core/templates/footer');
        }

        function edit_physical_inventory($id) {
            $this->core_layout->setPageTitle("Edit Physical Inventory");
            $this->core_layout->setBodyClass("inventory_checking physical_inventory/edit");
            $this->core_layout->setPrivilegeName("physical_inventory");

            $data["data"] = $this->inv_checking->getPhysicalInventoryDetails($id);

            $this->load->view('core/templates/header');
            $this->load->view('inventory_checking/physical_inventory/edit', $data);
            $this->load->view('core/templates/footer');
        }

        public function adjustments() {
            $this->core_layout->setPageTitle("Inventory Adjustment");
            $this->core_layout->setBodyClass("inventory_checking adjustments");
            $this->core_layout->setPrivilegeName("adjustments");

            $this->load->view('core/templates/header');
            $this->load->view('inventory_checking/adjustments/index');
            $this->load->view('core/templates/footer');
        }

		public function projects() {
            $this->core_layout->setPageTitle("Inventory Projects");
            $this->core_layout->setBodyClass("gccis-projects projects");
            $this->core_layout->setPrivilegeName("projects");

            $this->load->view('core/templates/header');
            $this->load->view('inventory/projects/index');
            $this->load->view('core/templates/footer');
        }

        function get_inventory_items() {
            $data = $this->inv_checking->getInventoryItems();
            echo json_encode(array("results" => $data));
        }

        function get_item_list_infinite_scroll($offset, $size) {
            $data = $this->inv_checking->getItemListInfiniteScroll($offset, $size);
            echo json_encode($data);
        }

        function save_physical_inventory() {
            $data = $this->inv_checking->savePhysicalInventory();
            echo json_encode($data);
        }

        function update_physical_inventory() {
            $data = $this->inv_checking->updatePhysicalInventory();
            echo json_encode($data);
        }

        function get_physical_inventory_list() {
            echo json_encode($this->inv_checking->getPhysicalInventoryList());
        }

        function delete_physical_inventory_content($content_id) {
            echo json_encode($this->inv_checking->deletePhysicalInventoryContent($content_id));
        }

        function confirm_physical_inventory($pi_id, $status) {
            echo json_encode($this->inv_checking->confirmPhysicalInventory($pi_id, $status));
        }

        function get_physical_inventories_for_select() {
            $q = $this->input->get("q");
            echo json_encode($this->inv_checking->getPhysicalInventoriesForSelect($q));
        }

        function get_item_variance_from_pi($pi_id, $item_id) {
            echo json_encode($this->inv_checking->getItemVarianceFromPi($pi_id, $item_id));
        }

        function transaction_updates_list() {
            echo json_encode($this->inv_checking->transactionUpdatesList());
        }

        function confirm_trans_update_request() {
            echo json_encode($this->inv_checking->confirmTransUpdateRequest());
        }

        function get_inventory_item_scanned() {
            echo json_encode($this->inv_checking->getInventoryItemScanned());
        }

        function generate() {
            echo json_encode($this->inv_checking->generateNewPiRefNo());
        }


        function get_item($item_id) {
            echo json_encode($this->inv_checking->getItem($item_id));
        }

        function get_physical_inventory_history($item_id) {
            echo json_encode($this->inv_checking->getPhysicalInventoryHistory($item_id));
        }

        function get_transaction_details_for_pi_history($trans_ref_no, $item_id) {
            echo json_encode($this->inv_checking->getTransactionDetailsForPiHistory($trans_ref_no, $item_id));
        }

        function get_transaction_tabular_listing($pi_contents_id, $item_id) {
            echo json_encode($this->inv_checking->getTransactionTabularListing($pi_contents_id, $item_id));
        }

        function get_max_qty_requests() {
            echo json_encode($this->inv_checking->getMaxQtyRequests());
        }

        function get_max_qty_request($id) {
            echo json_encode($this->inv_checking->getMaxQtyRequest($id));
        }

        function get_item_list_for_select_on_max_extension_request() {
            echo json_encode($this->inv_checking->getItemListForSelectOnMaxExtensionRequest());
        }

        function save_max_qty_extension_request() {
            echo json_encode($this->inv_checking->saveMaxQtyExtensionRequest());
        }

        function edit_max_qty_extension_request() {
            echo json_encode($this->inv_checking->editMaxQtyExtensionRequest());
        }

        function confirm_extension_request($id, $status) {
            echo json_encode($this->inv_checking->confirmExtensionRequest($id, $status));
        }

        function get_physical_inventory_list_by_sku($export = 0) {
            echo json_encode($this->inv_checking->getPhysicalInventoryListBySku($export));
        }

        function restore_item($id) {
            echo json_encode($this->items_model->restoreItem($id));
        }

        function check_duplicate_sku() {
            $sku = $this->input->post('sku');
            echo json_encode($this->items_model->checkDuplicateSku($sku));
        }

		function get_new_stocks() {
            $data = $this->items_model->getNewStocks();
            $this->output
                ->set_content_type("json")
                ->set_output(json_encode($data));
        }

		function approve_new_stock(){
			$data = $this->items_model->approveNewStock();
            $this->output
                ->set_content_type("json")
                ->set_output(json_encode($data));
		}

		function unapprove_new_stock(){
			$data = $this->items_model->unapproveNewStock();
            $this->output
                ->set_content_type("json")
                ->set_output(json_encode($data));
		}

		function get_new_stock_count(){
			$data = $this->items_model->getnewStockCount();
            $this->output
                ->set_content_type("json")
                ->set_output(json_encode($data));
		}

		function get_project_collection(){
			$data = $this->items_model->getProjectCollection();
            $this->output
                ->set_content_type("json")
                ->set_output(json_encode($data));
		}

		function add_project(){
			$data = $this->items_model->addProject();
            $this->output
                ->set_content_type("json")
                ->set_output(json_encode($data));
		}

		function get_project_data(){
			$data = $this->items_model->getProjectData();
            $this->output
                ->set_content_type("json")
                ->set_output(json_encode($data));
		}

		function update_project(){
			$data = $this->items_model->updateProject();
            $this->output
                ->set_content_type("json")
                ->set_output(json_encode($data));
		}

		function checkInBalance(){
			echo "<pre>";
			$stocksCollection = $this->items_model->getstocksCollection();

			if($stocksCollection->num_rows() > 0):
				foreach($stocksCollection->result_array() as $_stocksCollection):
					$runningBalance = $this->items_model->getRunningBalance($_stocksCollection['id']);
					//var_dump($runningBalance['data'][0]);
					$runBal = isset($runningBalance['data'][0]) && $runningBalance['data'][0] ? $runningBalance['data'][0]['running_balance'] : 0;
					echo $_stocksCollection['name']." | ".$_stocksCollection['sku']." | ".$_stocksCollection['qty']." - ".number_format($runBal,2,".","");
					echo "<br>";
				endforeach;
			endif;
		}

		function updatecheckInBalance(){
			echo "<pre>";
			$stocksCollection = $this->items_model->getstocksCollection();

			if($stocksCollection->num_rows() > 0):
				foreach($stocksCollection->result_array() as $_stocksCollection):
					$runningBalance = $this->items_model->getRunningBalance($_stocksCollection['id']);
					//var_dump($runningBalance['data'][0]);
					$runBal = isset($runningBalance['data'][0]) && $runningBalance['data'][0] ? $runningBalance['data'][0]['running_balance'] : 0;
					$this->items_model->updateStockQtypublic($_stocksCollection['id'],$runBal);
				endforeach;
			endif;
		}

        function check_duplicate_inventory_sku() {
            $sku = $this->input->post('sku');
            echo json_encode($this->items_model->checkDuplicateInventorySku($sku));
        }
    }
