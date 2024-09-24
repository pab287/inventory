<?php defined('BASEPATH') OR exit('No direct script access allowed');

    class Barcode extends MY_Controller {
        public function __construct() {
            parent::__construct();
            $this->load->model('Barcode_model', 'barcode_m');
        }

        public function generator() {
            /*$this->core_layout->setPageTitle("Barcode Generator");
            $this->core_layout->setBodyClass("reports barcode_generator");
            $this->core_layout->setPrivilegeName("barcode_generator");*/

            $data["items"] = $this->barcode_m->getItemsForSelect();

            $this->load->view('core/templates/header');
            $this->load->view('barcode/generate', $data);
            $this->load->view('core/templates/footer');
        }

        function get_items_for_barcode() {
            echo json_encode($this->barcode_m->getItemsForBarcode());
        }

        function get_items_for_select() {
            echo json_encode(array("results" => $this->barcode_m->getItemsForSelect()));
        }
    }

    /* End of file Barcode.php */
