<?php defined('BASEPATH') || exit('No direct script access allowed');
class Drivers_model extends CI_Model {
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

	function getDriversCollection(){
		$resultarray = array();
		$this->db->select("*");
		$this->db->from("drivers");
		$query = $this->db->get();

		if($query->num_rows() > 0):
			foreach($query->result_array() AS $_query):
				$data = array();
				$data["id"] = $_query["id"];
				$data["name"] = $_query["firstname"] . " " . $_query["lastname"];
				$data["idno"] = $_query["idno"];
				$resultarray[] = $data;
			endforeach;
		endif;

		return array("data" => $resultarray);
	}

	function addDriver(){
		$post = $this->input->post();
		$post["created_by"] = $this->session["emp_id"];

			$trailAction = "Added new driver";
			$ctr = 1;
			$count = count($post);
			foreach ($post as $key => $value) {
				$trailAction .= " " . strtoupper($key) . ":" . strtoupper($value) . (intval($ctr) < $count ? ", " : " ");
				$ctr++;
			}

			$resultarray = array();
			if (!$this->checkIfDriverExist($post)) {
				$query = $this->db->insert("drivers", $post);
				if ($query) {
					$this->core_layout->saveLog($trailAction, $this->loggedUserName);
					$resultarray["response"] = TRUE;
					$resultarray["toastr_msg"] = "Driver successfully saved!";
				} else {
					$resultarray["response"] = FALSE;
					$resultarray["toastr_msg"] = "Error processing request.";
				}
			} else {
                $resultarray["response"] = FALSE;
                $resultarray["toastr_msg"] = "Duplicate driver id number.";
            }


			return $resultarray;
	}

	function checkIfDriverExist($post){
            $query = $this->db->get_where("drivers", $post);
            return $query->num_rows() == 1 ? true : false;
	}

	function getDriverData(){
		$resultset = array();
		$post = $this->input->post();
		if ($post) {
			$query = $this->db->get_where("drivers", $post);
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

	function updateDriver(){
		$resultset = array();
		$post = $this->input->post();
		$trailAction = "updated driver ";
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

			$update = $this->db->update("drivers", $post, $where);
			if ($update) {
				$this->core_layout->saveLog($trailAction, $this->loggedUserName);
				$resultset["response"] = true;
				$resultset["toastr_msg"] = "Driver data has been updated.";
			} else {
				$resultset["response"] = false;
				$resultset["toastr_msg"] = "Failed to update driver data!";
			}
		} else {
			$resultset["response"] = false;
			$resultset["toastr_msg"] = "No data found!";
		}

		return $resultset;
	}

}
