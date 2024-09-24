<?php defined('BASEPATH') OR exit('No direct script access allowed');

    class Issuance_model extends CI_Model {
        protected $issuanceTable = "issuance";
        protected $itemsTable = "items";
        protected $loggedUser;
        protected $loggedUserName;
        private $db_debug;

        function __construct() {
            parent::__construct();
            $this->load->model("access_control_model", "acl_model");
            $this->load->model("datatable_model", "dt_model");
            $this->load->model("inventory/Inventory_checking_model", "inv_check");
			$this->load->model("inventory/items_model", "items");
            $this->loggedUser = $this->session->userdata('logged_in');
            $this->loggedUserName = $this->loggedUser["firstname"] . " " . $this->loggedUser["lastname"];
            $this->db_debug = $this->db->db_debug;
            date_default_timezone_set("Asia/Manila");
        }

        function getDefaultChargedTo() {
            $query = $this->db->get("core_setup");
            $row = $query->row();

            if (isset($row->charged_to)) {
                return $row->charged_to;
            } else {
                return false;
            }
        }

        function getIssuanceList() {
            $post = $this->input->post();
            if ($post) {
                $columns = array("issuance.id", "issuance.reference_no", "issuance.ws_no", "contractors.name", "issuance.received_by",
                    "issuance.charge_to", "issuance.created_by", "issuance.created_at", "issuance.issued_date", "issuance.work_number");
                $dir = $post["order"][0]["dir"];
                $order = $columns[$post["order"][0]["column"]];
                $draw = (isset($post['draw']) && $post['draw']) ? $post['draw'] : 0;
                $start = (isset($post["start"]) && $post["start"]) ? $post["start"] : 0;
                $limit = (isset($post["length"]) && $post["length"]) ? $post["length"] : 0;
                $searchValue = (isset($post["search"]["value"]) && $post["search"]["value"]) ? $post["search"]["value"] : "";
                $dtInventoryItems = $this->dt_model->dataTable();
                $dtInventoryItems->setTable("issuance");

                $dtInventoryItems->setParameterFields($columns);

                $joinTable = array();
                $joinTable["table"]["contractors"] = "contractors";
                $joinTable["fields"][] = "issuance.issued_to = contractors.id";
                $joinTable["field_loc"][] = "LEFT";

                $dtInventoryItems->setJoinTable($joinTable);
                $dtInventoryItems->setWhereInField("issuance.id");

                $whereParams = array();
                $whereParams["issuance.status"] = 1;
                $dtInventoryItems->setWhereParameters($whereParams);

                $totalData = $dtInventoryItems->dtAllPostsCount();
                $totalFiltered = $totalData;

                if (empty($searchValue)) {
                    $posts = $dtInventoryItems->dtAllPosts($limit, $start, $order, $dir);
                } else {
                    $posts = $dtInventoryItems->dtSearch($limit, $start, $searchValue, $order, $dir);
                    $totalFiltered = $dtInventoryItems->dtPostSearchCount($searchValue);
                }

                $data = array();
                if (!empty($posts)) {
                    foreach ($posts as $pst) {
                        $userData = $this->core_layout->getUserData($pst->created_by);
                        $displayName = (isset($userData["display_name_1"]) && $userData["display_name_1"]) ? $userData["display_name_1"] : "---";

                        $nestedData['id'] = $pst->id;
                        $nestedData['reference_no'] = $pst->reference_no;
                        $nestedData['ws_no'] = $pst->ws_no;
                        $nestedData['name'] = $pst->name;
                        $nestedData['received_by'] = $pst->received_by;
                        $nestedData['charge_to'] = $pst->charge_to;
                        $nestedData['issued_date'] = date("m/d/Y", strtotime($pst->issued_date));
                        $nestedData['issued_time'] = date("H:i", strtotime($pst->issued_date));
                        $nestedData['created_by'] = $displayName;
                        $nestedData['work_number'] = $pst->work_number;
                        $data[] = $nestedData;
                    }
                }
                $json_data = array(
                    "draw" => intval($draw),
                    "recordsTotal" => intval($totalData),
                    "recordsFiltered" => intval($totalFiltered),
                    "data" => $data,
                );

                return $json_data;
            } else {
                return array(
                    "draw" => 1,
                    "recordsTotal" => 0,
                    "recordsFiltered" => 0,
                    "data" => array(),
                );
            }
        }

        function getIssuanceContentTemp() {
            $userData = $this->session->userdata();

            $resultarray = array();
            $query = $this->db->query("SELECT issuance_contents_temp.id,issuance_contents_temp.qty,issuance_contents_temp.purpose,items.name,items.sku,uom.uom_code FROM ((issuance_contents_temp INNER JOIN items ON issuance_contents_temp.item = items.id) LEFT JOIN uom ON uom.id = items.unit) WHERE items.default_as_fuel = 'checked'");

            if ($query) {
                foreach ($query->result_array() as $_query) {
                    $data = array();
                    $data[] = $_query["qty"];
                    $data[] = $_query["sku"];
                    $data[] = $_query["name"];
                    $data[] = $_query["uom_code"];
                    $data[] = $_query["purpose"];	
                    $action = "";
                    $action .= "<button type='button' class='btn btn-default m-btn m-btn--hover-success m-btn--icon m-btn--icon-only m-btn--pill btnEditItem' data-id='" . $_query["id"] . "'><i class='la la-edit'></i></button> ";
                    //$action .= "<button type='button' class='btn btn-default m-btn m-btn--hover-danger m-btn--icon m-btn--icon-only m-btn--pill btnRemoveItem' data-id='" . $_query["id"] . "'><i class='la la-trash'></i></button>";
                    $data[] = $action;

                    $resultarray[] = $data;
                }
            }
            return array("data" => $resultarray);
        }

        function addIssuanceContentTemp() {
            $userData = $this->session->userdata();
            $post = $this->input->post();

            $qty = $this->input->post("qty");
            $cb = (int)(isset($post["cb_negative_variance_input"]) ? 1 : 0);
            $pi_id = $this->input->post("pi_id");
            $pi_contents_id = $this->input->post("pi_contents_id");
            $pi_contents_id = empty($pi_contents_id) ? null : $pi_contents_id;
            //$issuance_bal = $this->issuance_running_balance($post['item'], $post['qty']);
            $post["logged_id"] = $userData["logged_in"]["id"];
            //$post["running_balance"] = $issuance_bal['running_balance'];
            unset($post["cb_negative_variance_input"], $post["pi_id"], $post["pi_contents_id"]);
            if ($cb === 1) {
                $post["pi_contents_id"] = $pi_contents_id;
            }

            if ($post) {
                $checkItemIfSelected = $this->checkItemIfSelected($post["item"]);
                if ($checkItemIfSelected) {
                    $checkqty = $this->checkqty($post["qty"], $post["item"]);
                    if ($checkqty) {
                        $session = $this->core_layout->getCurrentSession();
                            
                        $insertItem = $this->db->insert("issuance_contents_temp", $post);
                        if ($insertItem) {
                            $update = true;
                            if ($cb === 1) {
                                $this->db->set("moving_variance", "CAST(moving_variance AS DECIMAL(10,2)) + $qty", FALSE);
                                $this->db->where("id", $pi_contents_id);
                                $update = $this->db->update("physical_inventory_contents");
                            }

                            if ($update) {
                                $result["response"] = TRUE;
                                $result["toastr_msg"] = "Item successfully added.";
                            } else {
                                $resultarray["toastr_msg"] = "Error received item.";
                                $resultarray["status"] = FALSE;
                            }
                        } else {
                            $result["response"] = FALSE;
                            $result["toastr_msg"] = "Error processing request!";
                        }
                    } else {
                        $result["response"] = FALSE;
                        $result["toastr_msg"] = "Insufficient stocks!";
                    }
                } else {
                    $result["response"] = FALSE;
                    $result["toastr_msg"] = "Item already selected!";
                }
            } else {
                $result["response"] = FALSE;
                $result["toastr_msg"] = "No available data for saving!";
            }

            return $result;
        }

        function autoAddIssuanceContentTemp() {
            $userData = $this->session->userdata();
            $post = $this->input->post();

            $post["logged_id"] = $userData["logged_in"]["id"];
            $getStockData = $this->crud->load(array('status' => 1, "sku" => $post["sku"]), "items");
            if ($post && !empty($getStockData)) {
                $checkItemIfSelected = $this->checkItemIfSelected($getStockData["id"]);
                if ($checkItemIfSelected) {
                    $checkqty = $this->checkqty($post["qty"], $getStockData["id"]);
                    if ($checkqty) {
                        $session = $this->core_layout->getCurrentSession();
                        unset($post["sku"]);
                        $post["item"] = $getStockData["id"];
                        $insertItem = $this->db->insert("issuance_contents_temp", $post);
                        if ($insertItem) {
                            $result["response"] = TRUE;
                            $result["toastr_msg"] = "Item successfully added.";
                        } else {
                            $result["response"] = FALSE;
                            $result["toastr_msg"] = "Error processing request!";
                        }
                    } else {
                        $result["response"] = FALSE;
                        $result["toastr_msg"] = "Insufficient stocks!";
                    }
                } else {
                    $result["response"] = FALSE;
                    $result["toastr_msg"] = "Item already selected!";
                }
            } else {
                $result["response"] = FALSE;
                $result["toastr_msg"] = "No available data for saving!";
            }

            return $result;
        }

        function getItemData($post = array()) {
            if (isset($post["id"]) && $post["id"]) {
                $query = $this->db->query("SELECT items.id, items.name, items.sku, items.qty, items.reorder_qty,items.reorder_qty_level, uom.uom_code FROM items LEFT JOIN uom ON items.unit = uom.id WHERE items.id = {$post['id']}");
                if ($query->num_rows() == 1) {
                    $row = $query->row_array();
                    if (isset($row["qty"], $row["reorder_qty_level"]) && $row["qty"] <= $row["reorder_qty_level"] && $row["reorder_qty_level"] > 0) {
                        $row["pop_message"] = "This item `{$row['name']}` has reached its minimum re-order limit of ({$row['reorder_qty_level']}) {$row['uom_code']}, current quantity is {$row['qty']} {$row['uom_code']}.";
                    }

                    return $row;
                } else {
                    return false;
                }
            } else {
                return false;
            }
            /* return $query ? $query->row_array() : false; */
        }

        function checkqty($qty = 0, $item = NULL) {
            $issueItem = false;
            $query = $this->db->get_where($this->itemsTable, array("id" => $item));
            if ($query->num_rows() == 1) {
                $row = $query->row();

                $stockQty = floatval($row->qty);
                $neededQty = floatval($qty);
                $beginningQty = floatval($row->beginning_qty);

                if ($beginningQty == 0) {
                    $issueItem = true;
                }
                if ($beginningQty > 0 && ($neededQty<= $stockQty)) {
                    $issueItem = true;
                }

                if($neededQty > $stockQty){
                    $issueItem = false;
                }
            }

            return $issueItem;
        }

        function checkItemIfSelected($item = NULL) {
            $query = $this->db->query("SELECT * FROM issuance_contents_temp WHERE item = {$item}");
            return $query->num_rows() == 0 ? true : false;
        }

		function getDefaultFuel(){
            $query = $this->db->query("SELECT `id`,`name`,`status`,`qty` FROM items WHERE default_as_fuel = 'checked'");
			return $query->num_rows() > 0 ? $query->row_array() : null;
		}

		function series($year, $month) {
			$this->db->select('ref_series');
			$this->db->from('fuel_issuance');
			$this->db->where('ref_yr', $year);
			$this->db->where('ref_month', $month);
			$this->db->order_by('ref_series', 'asc');
			$query = $this->db->get();
			return $query->result();
		}

		function insertFuelIssuance(){
			$date = date("Y-m-d H:i:s");

			$this->db->db_debug = FALSE;
            $post = $this->input->post();
			$this->db->trans_begin();
			$resultarray = array();
			$session = $this->core_layout->getCurrentSession();
			$year = substr($date, 2, 2);
			$month = substr($date, 5, 2);

			$list = $this->series($year, $month);

			$series = '';
			$a = sizeof($list) - 1;
			if (!empty($list) > 0) {
				$x = $list[$a]->ref_series;
				$series = intval($x) + 1;
				if (strlen($series) == 1) {
					$series = '000' . $series;
				} else if (strlen($series) == 2) {
					$series = '00' . $series;
				} else if (strlen($series) == 3) {
					$series = '0' . $series;
				}
			} else {
				$series = '0001';
			}
			$coreData = $this->settings->getSettingsData();
            $siteCode = (isset($coreData->site_code) && $coreData->site_code) ? strtoupper($coreData->site_code) : "";
			$referenceNumber = "FIS-{$siteCode}{$year}-{$month}-{$series}";

            $post["created_by"] = $session["emp_id"];
            $post["issuance_date"] = (isset($post["issued_date"]) && $post["issued_date"]) ? date("Y-m-d H:i:00", strtotime($post["issued_date"])) : date("Y-m-d H:i:00");
			$post["item_id"] = $this->getDefaultFuel()["id"];
			$post["status"] = 1;
			$post["ref_yr"] = $year;
			$post["ref_series"] = $series;
			$post["ref_month"] = $month;
			$post["reference_no"] = $referenceNumber;

			$checkworknumber = $this->checkwork_number($post["work_number"]);
            if (!$checkworknumber) {
                $this->db->insert("work_order_number", array("ref_no" => $post["work_number"]));
            }
			
			if($post["totalizer_start"] < $post["totalizer_end"]):
				if($post):
					$insertIssuanceData = $this->db->insert("fuel_issuance", $post);
					$issuance_id = $this->db->insert_id();
					$resultarray["id"] = $issuance_id;
						if($insertIssuanceData):
							$this->updateItem(array("qty"=>$post["qty"],"item"=>$this->getDefaultFuel()["id"]));
							$this->core_layout->saveLog("CREATED A fuel ISSUANCE TRANSACTION WITH REFERENCE NO.:" . $post["reference_no"], $this->loggedUserName);
							$resultarray["status"] = TRUE;
							$resultarray["toastr_msg"] = "Data successfully saved.";
						else:
							$resultarray["status"] = FALSE;
							$resultarray["message"] = "Error inserting post data.";
						endif;
				else:
					$resultarray["status"] = FALSE;
					$resultarray["message"] = "Error processing post data.";
				endif;
			else:
				$resultarray["status"] = FALSE;
				$resultarray["message"] = "Please check totalizer information.";
			endif;

			if ($this->db->trans_status() === TRUE) {
                $this->db->trans_commit();
            } else {
                $resultarray["status"] = FALSE;
                $resultarray["message"] = $this->db->error()["message"];
                $this->db->trans_rollback();
            }

            $this->db->db_debug = $this->db_debug;
			return $resultarray;
		}

        function saveIssuance() {
            $this->db->db_debug = FALSE;
            $userData = $this->session->userdata();
            $post = $this->input->post();

            $this->db->trans_begin();

            $checkworknumber = $this->checkwork_number($post["work_number"]);
            if (!$checkworknumber) {
                $insertWo = $this->db->insert("work_order_number", array("ref_no" => $post["work_number"]));
            }
            $resultarray = array();
            $session = $this->core_layout->getCurrentSession();
            $post["created_by"] = $session["emp_id"];
            $post["issued_date"] = (isset($post["issued_date"]) && $post["issued_date"]) ? date("Y-m-d H:i:00", strtotime($post["issued_date"])) : date("Y-m-d H:i:00");

            $post["received_by"] = strtoupper($post["received_by"]);
            $post["charge_to"] = strtoupper($post["charge_to"]);
            $post["ws_no"] = strtoupper($post["ws_no"]);
            $post["reference_no"] = $this->getrefGen();

            $query = $this->db->insert("issuance", $post);
            $issuance_id = $this->db->insert_id();
            $resultarray["id"] = $issuance_id;

            $getContentTemp = $this->db->get_where('issuance_contents_temp', array("logged_id" => $userData["logged_in"]["id"]));
            $data = $getContentTemp->row_array();

            if ($query) {
                foreach ($getContentTemp->result_array() as $_getContentTemp) {

                    $issuanceData = array(
                        'issuance_id' => $issuance_id,
                        "item" => $_getContentTemp["item"],
                        "qty" => $_getContentTemp["qty"],
                        "purpose" => $_getContentTemp["purpose"],
                        "pi_contents_id" => $_getContentTemp["pi_contents_id"]);
                    
                    $this->db->insert("issuance_contents", $issuanceData);
                    

                    if (!empty($_getContentTemp["pi_contents_id"]) && $_getContentTemp["pi_contents_id"] != NULL) {
                        $this->updateItem(array("qty" => $_getContentTemp["qty"], "item" => $_getContentTemp["item"]));

                        $validation = $this->physical_inventory_validation_of_item($_getContentTemp["item"]);

                        if (intval($validation["success"]) === 0) {
                            $this->db->trans_rollback();
                            $resultarray["status"] = FALSE;
                            $resultarray["toastr_msg"] = $validation["message"];

                            $this->db->db_debug = $this->db_debug;
                            return $resultarray;
                        }
                    }
                    $this->updateItem(array("qty"=>$_getContentTemp["qty"],"item"=>$_getContentTemp["item"]));
                    $this->db->delete('receiving_contents_temp', array('id' => $_getContentTemp['id']));
                }
                //$this->db->update("items", array("qty" => $data["running_balance"]), array("id" => $data["item"]));
				
                $this->db->query("TRUNCATE TABLE issuance_contents_temp");
                $this->items->updatecheckInBalance();
                $this->core_layout->saveLog("CREATED AN ISSUANCE TRANSACTION WITH REFERENCE NO.:" . $post["reference_no"], $this->loggedUserName);
                $resultarray["status"] = TRUE;
                $resultarray["toastr_msg"] = "Data successfully saved.";
            } else {
                $resultarray["status"] = FALSE;
                $resultarray["toastr_msg"] = "Error processing request.";
            }

            if ($this->db->trans_status() === TRUE) {
                $this->db->trans_commit();
            } else {
                $resultarray["status"] = FALSE;
                $resultarray["toastr_msg"] = $this->db->error()["message"];
                $this->db->trans_rollback();
            }

            $this->db->db_debug = $this->db_debug;
            return $resultarray;
        }

		function getFuelIssuances(){
			$this->db->select("fuel_issuance.id, fuel_issuance.reference_no, fuel_issuance.work_number, fuel_issuance.accomplishment, fuel_issuance.remarks, fuel_issuance.meter, fuel_issuance.totalizer_start, fuel_issuance.totalizer_end, fuel_issuance.totalizer_reading_time, fuel_issuance.issuance_date, fuel_issuance.qty,fuel_issuance.created_by, CONCAT(drivers.firstname,' ', drivers.lastname) AS driver_name, vehicles.name AS vehicle_name, CONCAT(e.firstname,' ',e.lastname) AS issued_by, projects.name AS charge_to");
			$this->db->from("fuel_issuance");
			$this->db->join("drivers","drivers.id = fuel_issuance.issued_to", "LEFT");
			$this->db->join("vehicles","vehicles.id = fuel_issuance.vehicle_id", "LEFT");
			$this->db->join("projects","projects.id = fuel_issuance.charge_to", "LEFT");
			$this->db->join("tblemployees e","e.id = fuel_issuance.created_by", "LEFT");
			$this->db->where("fuel_issuance.status",1);
			$query = $this->db->get();

			return $query->num_rows() > 0 ? array("data"=>$query->result_array()) : array("data"=>array());
		}

		function getFisData($id = null){
			$fis_id = isset($id) && $id ? $id : $this->input->post("id");
			$this->db->select("fuel_issuance.id, fuel_issuance.reference_no, fuel_issuance.item_id, fuel_issuance.work_number, fuel_issuance.accomplishment, fuel_issuance.remarks, fuel_issuance.meter, fuel_issuance.totalizer_start, fuel_issuance.totalizer_end, fuel_issuance.totalizer_reading_time, fuel_issuance.issuance_date, fuel_issuance.qty,fuel_issuance.created_by, CONCAT(drivers.firstname,' ', drivers.lastname) AS driver_name, vehicles.name AS vehicle_name, CONCAT(e.firstname,' ',e.lastname) AS issued_by, projects.name AS charge_to");
			$this->db->from("fuel_issuance");
			$this->db->join("drivers","drivers.id = fuel_issuance.issued_to", "LEFT");
			$this->db->join("vehicles","vehicles.id = fuel_issuance.vehicle_id", "LEFT");
			$this->db->join("projects","projects.id = fuel_issuance.charge_to", "LEFT");
			$this->db->join("tblemployees e","e.id = fuel_issuance.created_by", "LEFT");
			$this->db->where("fuel_issuance.id",$fis_id);
			$query = $this->db->get();
			return isset($id) && $id ? $query->row_array() : $query->row();
		}

        private function physical_inventory_validation_of_item($item_id) {
            // invalidate pending physical inventory of item when an issuance or receiving is created
            $this->db->db_debug = FALSE;
            $this->db->trans_begin();

            $this->db->select("pi_c.*");
            $this->db->join("physical_inventory p", "p.id = pi_c.pi_id", "INNER");
            $this->db->where("pi_c.item_id", $item_id);
            $this->db->where("p.status", 0);
            $pi_content_row = $this->db->get("physical_inventory_contents pi_c")->row();

            if (!empty($pi_content_row)) {
                $pi_id = $pi_content_row->pi_id;

                $this->db->reset_query();

                $this->db->where("id", $pi_content_row->id);
                $this->db->set("status", "invalid");
                $this->db->set("status_remarks", "An issuance has been created.");
                $this->db->update("physical_inventory_contents");

                $this->db->reset_query();

                // check if all contents is invalidated then mark physical inventory parent also as invalidated
                $this->db->join("physical_inventory p", "p.id = pi_c.pi_id", "INNER");
                $this->db->where("pi_c.pi_id", $pi_id);
                $this->db->where("p.`status`", 0);
                $content_ctr = $this->db->count_all_results("physical_inventory_contents pi_c");

                $this->db->reset_query();

                $this->db->join("physical_inventory p", "p.id = pi_c.pi_id", "INNER");
                $this->db->where("pi_c.pi_id", $pi_id);
                $this->db->where("p.`status`", 0);
                $this->db->where("pi_c.`status`", "invalid");
                $invalid_ctr = $this->db->count_all_results("physical_inventory_contents pi_c");

                $this->db->reset_query();

                if (intval($invalid_ctr) >= intval($content_ctr)) {
                    $this->db->where("id", $pi_id);
                    $this->db->set("status", 3);
                    $this->db->update("physical_inventory");
                }
            }

            $message = null;
            if ($this->db->trans_status() === TRUE) {
                $this->db->trans_commit();
                $message = array("success" => 1, "message" => null);
            } else {
                $this->db->trans_rollback();
                $message = array("success" => 0, "message" => $this->db->error()["message"]);
            }

            $this->db->db_debug = $this->db_debug;
            return $message;
        }

        function updateItem($data = array()) {
            $qty = 0;
            $getItemQty = $this->db->query("SELECT qty FROM items WHERE id = {$data['item']}");
            $itemData = $getItemQty->row_array();
            $qty = $itemData["qty"] - $data["qty"];

            $this->db->set(array("qty" => $qty));
            $this->db->where(array("id" => $data["item"]));
            $query = $this->db->update("items");

            return $query ? true : false;
        }

        function udpdateIssuanceRowContent() {
            $resultSet = array();
            $post = $this->input->post();
            $pi_contents_id_prev = $post["pi_contents_id_prev"];
            $pi_contents_id = $post["pi_contents_id"];
            // $pi_id = $post["pi_id"];
            //$issuance = $this->issuance_running_balance($item_id, $qty);
            $id = $post["id"];
            $cb = $this->input->post("update_cb_negative_variance_input");
            $qty_prev = $post["qty_prev"];
            $qty = $post["qty"];
            $item_id = $post["item_id"];
            //$post['running_balance'] = $issuance['running_balance'];
            unset($post["pi_contents_id_prev"], $post["pi_id"], $post["id"], $post["update_cb_negative_variance_input"],
                $post["item_id"], $post["qty_prev"]);

            $this->db->trans_begin();

            if (isset($pi_id) && !empty($cb)) {
                if ((int)$pi_contents_id !== (int)$pi_contents_id_prev) {
                    $post["pi_contents_id"] = $pi_contents_id;
                    $this->db->set("moving_variance", "CAST(moving_variance AS DECIMAL(10,2)) + " . $qty, FALSE);
                    $this->db->where("id", $pi_contents_id);
                    $this->db->update("physical_inventory_contents");
                    $this->db->reset_query();

                    // return variance from other PI
                    if (!empty($pi_contents_id_prev)) {
                        $this->db->set("moving_variance", "CAST(moving_variance AS DECIMAL(10,2)) - " . $qty_prev, FALSE);
                        $this->db->where("id", $pi_contents_id_prev);
                        $this->db->update("physical_inventory_contents");
                        $this->db->reset_query();
                    }
                } else {
                    $addtl_qty = $qty_prev - $qty;
                    $addtl_qty = $addtl_qty < 0 ? abs($addtl_qty) : -$addtl_qty;
                    $this->db->set("moving_variance", "CAST(moving_variance AS DECIMAL(10,2)) + " . $addtl_qty, FALSE);
                    $this->db->where("id", $pi_contents_id_prev);
                    $this->db->update("physical_inventory_contents");
                    $this->db->reset_query();
                }
            } else {
                if (!empty($pi_contents_id_prev)) {
                    $this->db->set("moving_variance", "CAST(moving_variance AS DECIMAL(10,2)) - " . $qty_prev, FALSE);
                    $this->db->where("id", $pi_contents_id_prev);
                    $this->db->update("physical_inventory_contents");
                    $this->db->reset_query();

                    $post["pi_contents_id"] = null;
                }
            }

            if (isset($post) && $post) {
                $resultarray["pi_contents_id"] = isset($post["pi_contents_id"]) ? $post["pi_contents_id"] : null;
				$checkqty = $this->checkqty($post["qty"], $item_id);
                if ($checkqty) {
					$update = $this->db->update("issuance_contents_temp", $post, array("id" => $id));
					if ($update) {
						$resultSet["response"] = TRUE;
					} else {
						$resultSet["response"] = FALSE;
						}
				}else{
					$resultSet["response"] = FALSE;
					$resultSet["toastr_msg"] = "Insufficient stocks!";
				}
            } else {
                $resultSet["response"] = FALSE;
            }

            if ($this->db->trans_status() === TRUE) {
                $this->db->trans_commit();
            } else {
                $this->db->trans_rollback();
            }

            return $resultSet;
        }

        function getIssuance($post = array()) {
            $query = $this->db->query("SELECT issuance.id,issuance.issued_date,issuance.charge_to, 
                                        issuance.approved_by,issuance.work_number,issuance.received_by,issuance.reference_no, 
                                        issuance.ws_no,contractors.name, issuance.created_at FROM issuance LEFT JOIN contractors ON issuance.issued_to = contractors.id 
                                        WHERE issuance.id = {$post['id']}");
            return $query ? $query->row_array() : false;
        }

        function getIssuanceContent($post = array()) {
            $resultarray = array();
            $this->db->select("issuance_contents.id, issuance_contents.qty, issuance_contents.purpose, 
                               items.name, items.sku, uom.uom_code, 
                               issuance_contents.pi_contents_id, pi_contents.pi_id, `pi`.ref_no");
            $this->db->join("items", "issuance_contents.item = items.id", "INNER");
            $this->db->join("uom", "uom.id = items.unit", "LEFT");
            $this->db->join("physical_inventory_contents pi_contents", "pi_contents.id = issuance_contents.pi_contents_id", "LEFT");
            $this->db->join("physical_inventory `pi`", "`pi`.`id` = `pi_contents`.pi_id", "LEFT");
            $this->db->where("issuance_contents.issuance_id", $post["id"]);
            $query = $this->db->get("issuance_contents");

            if ($query) {
                foreach ($query->result_array() as $_query) {
                    $data = array();
                    $data[] = $_query["sku"];
                    $data[] = $_query["uom_code"];
                    $data[] = $_query["qty"];
                    $data[] = $_query["name"];
                    $data[] = $_query["purpose"];
                    $data[] = $_query["pi_id"];
                    $data[] = $_query["ref_no"];

                    $resultarray[] = $data;
                }
            }
            return array("data" => $resultarray);
        }

        function checkwork_number($ref_no = NULL) {
            $sql = $this->db->query("SELECT * FROM work_order_number WHERE ref_no = '{$ref_no}'");
            $query = $sql->row_array();

            return $query;
        }

        function getIssuanceContentData() {
            $post = $this->input->post();

            $draw = (isset($post['draw']) && $post['draw']) ? $post['draw'] : 0;
            $recordsTotal = 0;

            $resultset = array();
            $data = array();

            $SQL_query = "";
            $SQL_query .= "SELECT issuance_contents.id,issuance_contents.qty,issuance_contents.purpose,items.name,items.sku,uom.uom_code, issuance_contents.pi_contents_id, pi.ref_no, pi.id pi_id ";
            $SQL_query .= "FROM ((issuance_contents INNER JOIN items ON issuance_contents.item = items.id) LEFT JOIN uom ON uom.id = items.unit ";
            $SQL_query .= "LEFT JOIN physical_inventory_contents pi_contents ON pi_contents.id = issuance_contents.pi_contents_id ";
            $SQL_query .= "LEFT JOIN physical_inventory pi ON pi.id = pi_contents.pi_id) ";
            $SQL_query .= "WHERE issuance_contents.issuance_id = {$post['id']}";

            $query = $this->db->query($SQL_query);
            if ($query->num_rows() > 0) {
                $recordsTotal = $query->num_rows();

                foreach ($query->result_array() as $_query) {
                    $row = array();
                    $row[] = trim($_query["sku"]);
                    $row[] = $_query["uom_code"];
                    $row[] = $_query["qty"];
                    $row[] = trim($_query["name"]);
                    $row[] = $_query["purpose"];
                    $action = "";
                    $action .= "<button type='button' class='btn btn-default m-btn m-btn--hover-success m-btn--icon m-btn--icon-only m-btn--pill btnEditItem' 
                    data-id='" . $_query["id"] . "' data-pi-id='" . $_query['pi_id'] . "'><i class='la la-edit'></i></button> ";
                    $row[] = $action;
                    $row[] = $_query['ref_no'];
                    $row[] = $_query['pi_id'];
                    $data[] = $row;
                }
            }

            $resultset["draw"] = intval($draw);
            $resultset["recordsTotal"] = intval($recordsTotal);
            $resultset["recordsFiltered"] = intval($recordsTotal);
            $resultset["data"] = $data;

            return array("data" => $data);
        }

        function removeItemContentTemp() {
            $resultarray = array();
            $post = $this->input->post();

            $content = $this->db->get_where("issuance_contents_temp", array("id" => $post["id"]))->row();
            $this->db->reset_query();
            $query = $this->db->delete("issuance_contents_temp", $post);

            if ($query) {
                if (!empty($content->pi_contents_id)) {
                    $this->db->set("moving_variance", "moving_variance - " . $content->qty, FALSE);
                    $this->db->where("id", $content->pi_contents_id);
                    $this->db->update("physical_inventory_contents");
                }

                $resultarray["toastr_msg"] = "Item successfully removed.";
                $resultarray["status"] = TRUE;
            } else {
                $resultarray["toastr_msg"] = "Error received item.";
                $resultarray["status"] = FALSE;
            }
            return $resultarray;
        }

        function getIssuanceRowContent() {
            $resultset = array();
            $post = $this->input->post();
            if (isset($post["id"]) && $post["id"]) {
                $this->db->select("a.id, a.purpose, a.qty, name, b.sku, c.uom_code as unit, a.item, a.pi_contents_id");
                $this->db->from("issuance_contents_temp a");
                $this->db->join("items b", "b.id = a.item", "left");
                $this->db->join("uom c", "c.id = b.unit", "left");
                $this->db->where("a.id", $post["id"]);
                $query = $this->db->get();

                if ($query->num_rows() == 1) {
                    $row = $query->row();

                    $this->db->reset_query();

                    $pi = $this->db
                        ->select("pi.id id, pi.ref_no")
                        ->where("pi_contents.id", $row->pi_contents_id)
                        ->join("physical_inventory pi", "pi.id = pi_contents.pi_id", "INNER")
                        ->get("physical_inventory_contents pi_contents")
                        ->result_array();
                    
                    $resultset["value"] = $row;
                    $resultset["response"] = true;
                    $resultset["pi"] = $pi;

                } else {
                    $resultset["response"] = false;
                }
            } else {
                $resultset["response"] = false;
            }
            return $resultset;
        }

        function updateIssuanceData() {
            $post = $this->input->post();
            $resultarray = array();

            $where = array();
            $where["id"] = $post["id"];
            unset($post["id"]);

            $issuance = $this->db->get_where($this->issuanceTable, $where)->row();
            $trailAction = "UPDATED ISSUANCE WIH REFERENCE NO.:$issuance->reference_no, CHARGED TO:$issuance->charge_to INTO " . $post["charge_to"];

            $query = $this->db->update("issuance", $post, $where);

            if ($query) {
                $this->core_layout->saveLog($trailAction, $this->loggedUserName);
                $resultarray["response"] = TRUE;
                $resultarray["toastr_msg"] = "Issuance successfully updated.";
            } else {
                $resultarray["response"] = FALSE;
                $resultarray["toastr_msg"] = "Error processing request.";
            }

            return $resultarray;
        }

        function getIssuanceItemData() {
            $post = $this->input->post();

            $this->db->select("ic.purpose, ic.id, items.name, items.sku, ic.qty, pi.id pi_id, ic.pi_contents_id, pi.ref_no, pi_contents.variance");
            $this->db->where("ic.id", $post['id']);
            $this->db->join("items", "items.id = ic.item", "INNER");
            $this->db->join("physical_inventory_contents pi_contents", "pi_contents.id = ic.pi_contents_id", "LEFT");
            $this->db->join("physical_inventory pi", "pi.id = pi_contents.pi_id", "LEFT");
            $query = $this->db->get("issuance_contents ic")->row_array();

            return $query;
        }

        function updateIssuanceItem() {
            $post = $this->input->post();
            $trailAction = "";
            $id = $post["id"];
            $old_qty = $this->input->post("old_qty");
            $new_qty = $this->input->post("new_qty");
            $new_qty_remarks = $this->input->post("new_qty_remarks");
            $update_qty_toggle = $this->input->post("update_qty_toggle");
            //$running_bal = $this->issuance_running_balance($id, $new_qty);

            $item = $this->db->select("ic.*, i.reference_no, items.sku, ic.purpose")
                ->join("issuance i", "i.id = ic.issuance_id", "INNER")
                ->join("items items", "items.id = ic.item", "INNER")
                ->where("ic.id", $id)
                ->get("issuance_contents ic")->row();

            $this->db->reset_query();

            if ($update_qty_toggle == "true") {
                $this->inv_check->saveTransQtyUpdateRequest("issuance", $id, $old_qty, $new_qty, null, null, $new_qty_remarks);
                $trailAction = "CREATED A REQUEST TO UPDATE QTY FOR ITEM SKU:$item->sku IN ISSUANCE WITH REFERENCE NO.:$item->reference_no FROM OLD QTY:$old_qty TO NEW QTY:$new_qty";
                if ($item->purpose !== $post["purpose"]) {
                    $trailAction .= " AND UPDATED PURPOSE FROM $item->purpose TO " . $post["purpose"];
                }
            } else {
                $trailAction = "UPDATED PURPOSE IN ISSUANCE WITH REFERENCE NO.:$item->reference_no FROM $item->purpose TO " . $post["purpose"];
            }

            $this->db->set(array("purpose" => $post["purpose"]));
            $this->db->set(array("qty" => $new_qty));
            //$this->db->set(array("running_balance" => $running_bal['running_balance']));
            $this->db->where(array("id" => $id));
            $query = $this->db->update("issuance_contents");

            if ($query) {
                $this->core_layout->saveLog($trailAction, $this->loggedUserName);
                $resultarray["response"] = TRUE;
                $resultarray["toastr_msg"] = $update_qty_toggle == "true" ? "Update Qty. request saved & remarks successfully updated." : "Issuance remarks successfully updated.";
            } else {
                $resultarray["response"] = FALSE;
                $resultarray["toastr_msg"] = "Error processing request.";
            }

            return $resultarray;
        }

        function getAllReceivedBy() {
            $arrData = array();
            $this->db->select("received_by");
            $this->db->from("issuance");
            $this->db->order_by("received_by", "ASC");
            $this->db->group_by("received_by");
            $query = $this->db->get();

            if ($query->num_rows() > 0) {
                foreach ($query->result() as $rs) {
                    $arrData[] = $rs->received_by;
                }
            }

            return $arrData;
        }

        function getAllChargedTo() {
            $arrData = array();
            $this->db->select("charge_to");
            $this->db->from("issuance");
            $this->db->order_by("charge_to", "ASC");
            $this->db->group_by("charge_to");
            $query = $this->db->get();

            if ($query->num_rows() > 0) {
                foreach ($query->result() as $rs) {
                    $arrData[] = $rs->charge_to;
                }
            }

            return $arrData;
        }

        function getAllApprovedBy() {
            $arrData = array();
            $this->db->select("approved_by");
            $this->db->from("issuance");
            $this->db->order_by("approved_by", "ASC");
            $this->db->group_by("approved_by");
            $query = $this->db->get();

            if ($query->num_rows() > 0) {
                foreach ($query->result() as $rs) {
                    $arrData[] = $rs->approved_by;
                }
            }

            return $arrData;
        }

        function getAllWon() {
            $arrData = array();
            $this->db->select("ref_no");
            $this->db->from("work_order_number");
            $this->db->order_by("ref_no", "ASC");
            $this->db->group_by("ref_no");
            $this->db->where("status", 1);
            $query = $this->db->get();

            if ($query->num_rows() > 0) {
                foreach ($query->result() as $rs) {
                    $arrData[] = $rs->ref_no;
                }
            }

            return $arrData;
        }

        function cancelIssuance() {
            $post = $this->input->post();
            $resultset = array();
            if ($post) {
                $session = $this->core_layout->getCurrentSession();

                $where = array();
                $where["id"] = $post["id"];

                $issuance = $this->db->get_where("fuel_issuance", $where)->row();

                $data = array();
                $data["status"] = 3;
                $data["cancel_remarks"] = $post["cancel_remarks"];
                $data["cancelled_by"] = $session["emp_id"];
                $data["cancelled_at"] = date("Y-m-d H:i:s");

                $update = $this->db->update("fuel_issuance", $data, $where);
                if ($update) {
                    $this->core_layout->saveLog("CANCELLED ISSUANCE TRANSACTION WITH REFERENCE NO.:$issuance->reference_no", $this->loggedUserName);
                    $resultset["response"] = true;
                    $resultset["toastr_msg"] = "Fuel issuabce has been cancelled.";
                } else {
                    $resultset["response"] = false;
                    $resultset["toastr_msg"] = "Failed to cancel fuel issuance.";
                }
            } else {
                $resultset["response"] = false;
                $resultset["toastr_msg"] = "No data found!";
            }

            return $resultset;
        }

		function getFuelPendingCancellation(){
			$this->db->select("fuel_issuance.id, fuel_issuance.reference_no, fuel_issuance.ws_no, fuel_issuance.work_number, fuel_issuance.accomplishment, fuel_issuance.remarks, fuel_issuance.meter, fuel_issuance.totalizer_start, fuel_issuance.totalizer_end, fuel_issuance.totalizer_reading_time, fuel_issuance.issuance_date, fuel_issuance.qty,fuel_issuance.created_by, CONCAT(drivers.firstname,' ', drivers.lastname) AS driver_name, vehicles.name AS vehicle_name, CONCAT(e.firstname,' ',e.lastname) AS issued_by, CONCAT(f.firstname, ,f.lastname) AS cancelled_name, fuel_issuance.cancel_remarks, projects.name AS charge_to");
			$this->db->from("fuel_issuance");
			$this->db->join("drivers","drivers.id = fuel_issuance.issued_to", "LEFT");
			$this->db->join("vehicles","vehicles.id = fuel_issuance.vehicle_id", "LEFT");
			$this->db->join("tblemployees e","e.id = fuel_issuance.created_by", "LEFT");
			$this->db->join("tblemployees f","f.id = fuel_issuance.cancelled_by", "LEFT");
			$this->db->join("projects","projects.id = fuel_issuance.charge_to", "LEFT");
			$this->db->where("fuel_issuance.status",3);
			$query = $this->db->get();

			return $query->num_rows() > 0 ? array("data"=>$query->result_array()) : array("data"=>array());
		}

		function execCancel(){
			$post = $this->input->post();
			$fisData = $this->getFisData($post["id"]);
			$session = $this->core_layout->getCurrentSession();
			$data = array();
			$result = array();
                
			if($post["type"] == "approve"):
				$data["status"] = 0;
				$data["approve_cancel_by"] = $session["emp_id"];
				$data["approve_cancel_at"] = date("Y-m-d H:i:s");
				$this->db->update("fuel_issuance", $data, array("id"=>$post["id"]));
				$this->updateItemReplenish(array("item"=>$fisData["item_id"],"qty"=>$fisData["qty"]));
				$this->core_layout->saveLog("Approved cancellation of fuel issuance with reference # ".$fisData["reference_no"], $this->loggedUserName);

				$result["msg"] = "Successfully approved cancellation of fuel issuance";
			else:
				$data["status"] = 1;
				$data["disapprove_cancel_by"] = $session["emp_id"];
				$data["disapprove_cancel_at"] = date("Y-m-d H:i:s");
				$this->db->update("fuel_issuance", $data, array("id"=>$post["id"]));
				$this->core_layout->saveLog("Disapproved cancellation of fuel issuance with reference # ".$fisData["reference_no"], $this->loggedUserName);
				$result["msg"] = "Successfully disapproved cancellation of fuel issuance";
			endif;

			return $result;
		}

        function updateItemReplenish($data = array()) {
            $qty = 0;
            $getItemQty = $this->db->query("SELECT qty FROM items WHERE id = {$data['item']}");
            $itemData = $getItemQty->row_array();
            $qty = $itemData["qty"] + $data["qty"];

            $this->db->set(array("qty" => $qty));
            $this->db->where(array("id" => $data["item"]));
            $query = $this->db->update("items");

            return $query ? true : false;
        }

        function getrefGen() {
			$this->db->select('id');
			$this->db->from('issuance');
			$this->db->like("reference_no","FIS");
			$countData = $this->db->count_all_results();
            $countData = $countData + 1;
            $coreData = $this->settings->getSettingsData();
            $siteCode = (isset($coreData->site_code) && $coreData->site_code) ? strtoupper($coreData->site_code) : "";
            $countData = str_pad($countData, 5, '0', STR_PAD_LEFT);
            return ($siteCode) ? "FIS-{$siteCode}-{$countData}" : "FIS-{$countData}";
        }

		function countPendingFuelCancellation(){
			return $this->db->where(array("status"=>3))->from("fuel_issuance")->count_all_results();
		}

        function getIssuanceArchives() {
            $post = $this->input->post();
            if ($post) {
                $columns = array("issuance.id", "issuance.reference_no", "issuance.ws_no", "contractors.name", "issuance.received_by", "issuance.charge_to", "issuance.created_by", "issuance.created_at", "issuance.issued_date", "issuance.status", "issuance.cancel_remarks", "issuance.cancelled_by", "issuance.cancelled_at");
                $dir = $post["order"][0]["dir"];
                $order = $columns[$post["order"][0]["column"]];
                $draw = (isset($post['draw']) && $post['draw']) ? $post['draw'] : 0;
                $start = (isset($post["start"]) && $post["start"]) ? $post["start"] : 0;
                $limit = (isset($post["length"]) && $post["length"]) ? $post["length"] : 0;
                $searchValue = (isset($post["search"]["value"]) && $post["search"]["value"]) ? $post["search"]["value"] : "";
                $dtInventoryItems = $this->dt_model->dataTable();
                $dtInventoryItems->setTable("issuance");

                $dtInventoryItems->setParameterFields($columns);

                $joinTable = array();
                $joinTable["table"]["contractors"] = "contractors";
                $joinTable["fields"][] = "issuance.issued_to = contractors.id";
                $joinTable["field_loc"][] = "LEFT";

                $dtInventoryItems->setJoinTable($joinTable);
                $dtInventoryItems->setWhereInField("issuance.id");

                $whereParams = array();
                $whereParams["issuance.status"] = 0;
                $dtInventoryItems->setWhereParameters($whereParams);
                $dtInventoryItems->searchParameterFields("FIS");

                $totalData = $dtInventoryItems->dtAllPostsCount();
                $totalFiltered = $totalData;

                if (empty($searchValue)) {
                    $posts = $dtInventoryItems->dtAllPosts($limit, $start, $order, $dir);
                } else {
                    $posts = $dtInventoryItems->dtSearch($limit, $start, $searchValue, $order, $dir);
                    $totalFiltered = $dtInventoryItems->dtPostSearchCount($searchValue);
                }

                $data = array();
                if (!empty($posts)) {
                    foreach ($posts as $pst) {
                        $userData = $this->core_layout->getUserData($pst->cancelled_by);
                        $displayName = (isset($userData["display_name_1"]) && $userData["display_name_1"]) ? $userData["display_name_1"] : "---";

                        $nestedData['id'] = $pst->id;
                        $nestedData['reference_no'] = $pst->reference_no;
                        $nestedData['ws_no'] = $pst->ws_no;
                        $nestedData['name'] = $pst->name;
                        $nestedData['cancelled_date'] = date("m/d/Y", strtotime($pst->cancelled_at));
                        $nestedData['cancelled_time'] = date("H:i", strtotime($pst->cancelled_at));
                        $nestedData['cancelled_by'] = $displayName;
                        $nestedData['cancel_remarks'] = $pst->cancel_remarks;
                        $nestedData['btn'] = "<button type='button' class='btn btn-default m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill btnViewarchivedContents' data-id='" . $pst->id . "'><i class='la  la-file-text'></i></button>";
                        $data[] = $nestedData;
                    }
                }
                $json_data = array(
                    "draw" => intval($draw),
                    "recordsTotal" => intval($totalData),
                    "recordsFiltered" => intval($totalFiltered),
                    "data" => $data,
                );

                return $json_data;
            } else {
                return array(
                    "draw" => 1,
                    "recordsTotal" => 0,
                    "recordsFiltered" => 0,
                    "data" => array(),
                );
            }
        }

        function generateIssuanceReport() {
            $post = $this->input->post();
            $resultarray = array();

            $this->db->select($post['selectedflds']);
            $this->db->from('issuance');

            if ($post['filters'] != "") {
                $this->db->where($post['filters']);
            }

            if ($post['orderbyfld'] != "") {
                $this->db->order_by($post['orderbyfld'], $post['order_by']);
            }
            $query = $this->db->get();

            foreach ($query->result_array() as $_query) {

                if (isset($_query["status"])) {
                    if ($_query["status"] = "1") {
                        $_query["status"] = '<span class="m-badge m-badge--success m-badge--wide">Active</span>';
                    } else {
                        $_query["status"] = '<span class="m-badge m-badge--danger m-badge--wide">Disabled</span>';
                    }
                }

                if (isset($_query["issued_to"])) {
                    $data = $this->crud->load(array("id" => $_query["issued_to"]), "contractors");
                    $_query["issued_to"] = isset($data) ? $data["name"] : "N/A";
                }

                if (isset($_query["created_by"])) {
                    $data = $this->crud->load(array("id" => $_query["created_by"]), "tblemployees");
                    $_query["created_by"] = isset($data) ? $data["firstname"] . " " . $data["lastname"] : "N/A";
                }

                $resultarray[] = $_query;
            }
            return array("data" => $resultarray);
        }

        function contractorsList() {
            $this->db->select("*");
            $this->db->from("contractors");
            $this->db->where("status", "1");
            $query = $this->db->get();
            $data = "{";
            if ($query->num_rows() > 0) {
                foreach ($query->result_array() as $_query) {
                    $data .= $_query["id"] . ":'" . $_query['name'] . "', ";
                }
            }
            $data .= "}";
            echo $data;
        }

        function usersList() {
            $this->db->select("id, CONCAT(firstname,' ',lastname) AS name");
            $this->db->from("tblemployees");
            $this->db->where("employee_status", "Active");
            $query = $this->db->get();
            $data = "{";
            if ($query->num_rows() > 0) {
                foreach ($query->result_array() as $_query) {
                    $data .= $_query["id"] . ":'" . $_query['name'] . "', ";
                }
            }
            $data .= "}";
            echo $data;
        }

        function addIssuanceReceivedByRecipient() {
            $this->db->db_debug = false;
            $resultSet = array();

            $post = json_decode(json_encode($this->input->post()));
            $id = $post->id;
            $reference_no = $post->reference_no;
            unset($post->id, $post->reference_no);

            $this->db->where("id", $id);
            $this->db->set("received_by", "IF(received_by IS NULL OR received_by = '', '" . $post->received_by . "', 
                            CONCAT(received_by, '/', '" . $post->received_by . "'))", FALSE);
            $this->db->set("updated_by", $this->loggedUser["emp_id"]);
            $this->db->set("updated_at", date("Y-m-d H:i:s"));

            if ($this->db->update("issuance")) {
                $resultSet["success"] = true;
                $resultSet["message"] = "Issuance receiver successfully updated.";
                $resultSet["title"] = "Receiver Updated.";

                $this->db->reset_query();
                $this->core_layout->saveLog("ADDED RECEIVER: " . $post->received_by . " FOR ISSUANCE WITH REFERENCE NO: " . $reference_no, $this->loggedUserName);
            } else {
                $resultSet["success"] = false;
                $resultSet["message"] = $this->db->error()["message"];
                $resultSet["title"] = "DB Error occurred.";
            }

            $resultSet["received_by"] = $this->db->get_where("issuance", array("id" => $id))->row("received_by");

            return $resultSet;
        }
        
        private function issuance_running_balance($id, $qty){
            $running_bal = 0;
            $result = array();
            $item_qty = $this->issuance_get_item_qty($id);
            $running_bal = $item_qty - $qty;
            if($running_bal >= 0){
                $issuance = $running_bal;
            }else{
                $issuance = 0;
            }
            $result["qty"] = $qty;
            $result["item_qty"] = $item_qty;
            $result["running_balance"] = $issuance;
            return $result;
        }
        private function issuance_get_item_qty($id){
            $this->db->select("qty");
            $this->db->where("id", $id);
            $item_data = $this->db->get("items");
            $item_qty = $item_data->row_array();
            return $item_qty['qty'];
        }

		function setDefaultFuel(){

			$this->db->query("TRUNCATE TABLE issuance_contents_temp");

			$this->db->select();
			$this->db->from("items");
			$this->db->where("default_as_fuel","checked");
			$query = $this->db->get();

			if($query->num_rows() > 0){
				foreach($query->result_array() as $_query):
					$data = array();

					$data["qty"] = 0;
					$data["item"] = $_query["id"];
					$data["purpose"] = "";
					$data["logged_id"] = $this->loggedUser["id"];
					$this->db->insert("issuance_contents_temp", $data);
				endforeach;
			}
		}
    }
