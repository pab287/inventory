<?php defined('BASEPATH') || exit('No direct script access allowed');
class Vehicles_model extends CI_Model {
	protected $loggedUser;
	protected $loggedUserName;

	function __construct() {
		parent::__construct();
		$this->load->model("access_control_model", "acl_model");
		$this->load->model("datatable_model", "dt_model");
		$this->loggedUser = $this->session->userdata('logged_in');
		$this->loggedUserName = $this->loggedUser["firstname"] . " " . $this->loggedUser["lastname"];
		$this->session = $this->core_layout->getCurrentSession();
	}

	function getVehicleCollection(){
		$resultarray = array();
		$this->db->select("*");
		$this->db->from("vehicles");
		$query = $this->db->get();

		if($query->num_rows() > 0):
			foreach($query->result_array() AS $_query):
				$data = array();
				$data["id"] = $_query["id"];
				$data["name"] = $_query["name"];
				$data["plate_no"] = $_query["plate_no"];
				$data["type"] = $_query["type"];
				$resultarray[] = $data;
			endforeach;
		endif;

		return array("data" => $resultarray);
		
	}

	function addVehicle(){
		$post = $this->input->post();
        $post["created_by"] = $this->session["emp_id"];

            $trailAction = "Added new Vehicle";
            $ctr = 1;
            $count = count($post);
            foreach ($post as $key => $value) {
                $trailAction .= " " . strtoupper($key) . ":" . strtoupper($value) . (intval($ctr) < $count ? ", " : " ");
                $ctr++;
            }

            $resultarray = array();
                $query = $this->db->insert("vehicles", $post);
                if ($query) {
                    $this->core_layout->saveLog($trailAction, $this->loggedUserName);
                    $resultarray["response"] = TRUE;
                    $resultarray["toastr_msg"] = "Vehicle successfully saved!";
                } else {
                    $resultarray["response"] = FALSE;
                    $resultarray["toastr_msg"] = "Error processing request.";
                }

            return $resultarray;
	}

	function getVehicleData(){
		$resultset = array();
		$post = $this->input->post();
		if ($post) {
			$query = $this->db->get_where("vehicles", $post);
			if ($query->num_rows() == 1) {
				$row = $query->row();
				$resultset["value"] = $row;
				$resultset["response"] = true;
			} else {
				$resultset["response"] = false;
			}
		} else {
			$resultset["response"] = false;
		}

		return $resultset;
	}

	function updateVehicle(){
		$resultset = array();
		$post = $this->input->post();
		$trailAction = "updated vehicle ";
		$ctr = 1;
		$count = count($post) - 1;
		foreach ($post as $key => $value) {
			if ($key === "id") continue;
			$trailAction .= " " . strtoupper($key) . ":" . strtoupper($value) . (intval($ctr) < $count ? ", " : " ");
			$ctr++;
		}

		if ($post) {
			$where = array();
			$where["id"] = $post["id"];
			unset($post["id"]);
			$post["updated_by"] = $this->session["emp_id"];

			$update = $this->db->update("vehicles", $post, $where);
			if ($update) {
				$this->core_layout->saveLog($trailAction, $this->loggedUserName);
				$resultset["response"] = true;
				$resultset["toastr_msg"] = "Vehicle data has been updated.";
			} else {
				$resultset["response"] = false;
				$resultset["toastr_msg"] = "Failed to update vehicle data!";
			}
		} else {
			$resultset["response"] = false;
			$resultset["toastr_msg"] = "No data found!";
		}

		return $resultset;
	}

}





