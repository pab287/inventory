<?php defined('BASEPATH') || exit('No direct script access allowed');
class Vehicles extends MY_Controller {
	function __construct() {
		parent::__construct();
		date_default_timezone_set("Asia/Manila");
		$this->load->model("vehicles/vehicles_model","vehicles");
	}

	public function index() {
		$this->core_layout->setPageTitle("Vehicles - Index");
		$this->core_layout->setBodyClass("vehicles index");
		$this->core_layout->setPrivilegeName("vehicles");

		$this->load->view('core/templates/header');
		$this->load->view('vehicles/index');
		$this->load->view('core/templates/footer');
	}
	
	function get_vehicle_collection(){
		$data = $this->vehicles->getVehicleCollection();
		$this->output
			->set_content_type('json')
			->set_output(json_encode($data));
	}

	function add_vehicle(){
		$data = $this->vehicles->addVehicle();
		$this->output
			->set_content_type('json')
			->set_output(json_encode($data));
	}

	function get_vehicle_data(){
		$data = $this->vehicles->getVehicleData();
		$this->output
			->set_content_type('json')
			->set_output(json_encode($data));
	}

	function update_vehicle(){
		$data = $this->vehicles->updateVehicle();
		$this->output
			->set_content_type('json')
			->set_output(json_encode($data));
	}
}
