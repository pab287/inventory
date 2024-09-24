<?php defined('BASEPATH') OR exit('No direct script access allowed');

    class Max_qty extends MY_Controller {

        public function __construct() {
            parent::__construct();
            $this->load->model('Max_qty_model', 'mx_qty_rpt');
        }

        public function index() {
            $this->core_layout->setPageTitle("Item Max. Qty Report");
            $this->core_layout->setBodyClass("reports max_qty_report");
            $this->core_layout->setPrivilegeName("max_qty_report");

            $this->load->view('core/templates/header');
            $this->load->view('max_qty/index');
            $this->load->view('core/templates/footer');
        }

        function get_max_qty_report_list() {
            $data = json_encode($this->mx_qty_rpt->getMaxQtyReportList());
            echo $data;
        }

        function get_item_max_qty_extension_request_history($itemId) {
            echo json_encode($this->mx_qty_rpt->getItemMaxQtyExtensionRequestHistory($itemId));
        }

        function print_history($itemId) {
            $data = $this->mx_qty_rpt->getItemMaxQtyExtensionRequestHistory($itemId);
            $this->load->view('max_qty/printable/history_template', $data, FALSE);
        }
    }

    /* End of file Max_qty.php */