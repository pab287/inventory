<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Workordernumber extends MY_Controller {
	function __construct(){
		parent::__construct();
		$this->load->model("Workordernumber/Workordernumber_model","workordernumber");
		$this->load->model("core/settings_model", "settings");
		
		date_default_timezone_set('Asia/Manila');
	}
	
	function index(){
		$this->core_layout->setPageTitle("Masterfile - Work Order Number");
		$this->core_layout->setBodyClass("masterfile work_order_number");
		$this->core_layout->setPrivilegeName("workordernumber");
		
		$this->load->view('core/templates/header');
		$this->load->view('index');
		$this->load->view('core/templates/footer');
	}

	function get_wo_list(){
		$post = $this->input->post();
		$data = $this->workordernumber->getWoList($post);
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
	}

	function add_wo(){
		$data = $this->workordernumber->addWo();
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
	}

	function get_wo_data(){
		$data = $this->workordernumber->getWoData();
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
	}

	function update_wo(){
		$data = $this->workordernumber->updateWo();
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
	}

}