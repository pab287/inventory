<?php defined('BASEPATH') || exit('No direct script access allowed');
class Drivers extends MY_Controller {
	function __construct() {
		parent::__construct();
		date_default_timezone_set("Asia/Manila");
		$this->load->model("drivers/drivers_model","drivers");
	}

	public function index() {
		$this->core_layout->setPageTitle("Drivers - Index");
		$this->core_layout->setBodyClass("drivers index");
		$this->core_layout->setPrivilegeName("drivers");

		$this->load->view('core/templates/header');
		$this->load->view('drivers/index');
		$this->load->view('core/templates/footer');
	}

	function add_driver(){
		$data = $this->drivers->addDriver();
		$this->output
			->set_content_type('json')
			->set_output(json_encode($data));
	}

	function get_drivers_collection(){
		$data = $this->drivers->getDriversCollection();
		$this->output
			->set_content_type('json')
			->set_output(json_encode($data));
	}

	function get_driver_data(){
		$data = $this->drivers->getDriverData();
		$this->output
			->set_content_type('json')
			->set_output(json_encode($data));
	}

	function update_driver(){
		$data = $this->drivers->updateDriver();
		$this->output
			->set_content_type('json')
			->set_output(json_encode($data));
	}
}
