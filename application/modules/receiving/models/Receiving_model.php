<?php defined('BASEPATH') || exit('No direct script access allowed');

    class Receiving_model extends CI_Model {
        protected $receivingTable = "receiving";
        protected $employeesTable = "gccmaster.tblemployees";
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
        }

        function getReceivingList() {
            $post = $this->input->post();
            if ($post) {
                $columns = array("receiving.id", "receiving.reference_no", "receiving.supplier", "receiving.invoice_dr_no", "receiving.po_no", "receiving.received_date", "receiving.created_by", "receiving.remarks");
                $dir = $post["order"][0]["dir"];
                $order = $columns[$post["order"][0]["column"]];
                $draw = (isset($post['draw']) && $post['draw']) ? $post['draw'] : 0;
                $start = (isset($post["start"]) && $post["start"]) ? $post["start"] : 0;
                $limit = (isset($post["length"]) && $post["length"]) ? $post["length"] : 0;
                $searchValue = (isset($post["search"]["value"]) && $post["search"]["value"]) ? $post["search"]["value"] : "";
                $dtInventoryItems = $this->dt_model->dataTable();
                $dtInventoryItems->setTable("receiving");

                $dtInventoryItems->setParameterFields($columns);
                $dtInventoryItems->setCustomSelectFields("UCASE(CONCAT(emp.lastname,
                    CASE WHEN emp.suffix != 'N/A' AND emp.suffix !='NONE' AND emp.suffix !='' AND emp.suffix IS NOT NULL THEN CONCAT(' ', emp.suffix) ELSE ''  END, ', ',
                    emp.firstname, ' ', CASE WHEN emp.middlename != 'N/A' AND emp.middlename != 'NONE'
                    AND emp.middlename !='' AND emp.middlename IS NOT NULL THEN CONCAT(SUBSTR(emp.middlename, 1, 1), '.') ELSE '' END)) as received_by_name");

                $joinTable = array();
                $joinTable["table"][$this->employeesTable] = "emp";
                $joinTable["fields"][] = "emp.id = receiving.created_by";
                $joinTable["field_loc"][] = "LEFT";

                $dtInventoryItems->setJoinTable($joinTable);
                $dtInventoryItems->setWhereInField("receiving.id");

                $whereParams = array();
                $whereParams["status"] = 1;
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
                        /*** $userData = $this->core_layout->getUserData($pst->created_by);
                        $displayName = (isset($userData["display_name_1"]) && $userData["display_name_1"]) ? $userData["display_name_1"] : "---"; ***/

                        $nestedData['id'] = $pst->id;
                        $nestedData['reference_no'] = $pst->reference_no;
                        $nestedData['invoice_dr_no'] = $pst->invoice_dr_no;
                        $nestedData['po_no'] = $pst->po_no;
                        $nestedData['supplier'] = $pst->supplier;
                        $nestedData['received_date'] = $pst->received_date != "0000-00-00 00:00:00" ? date("Y/m/d", strtotime($pst->received_date)) : "--";
                        $nestedData['received_time'] = $pst->received_date != "0000-00-00 00:00:00" ? date("H:i", strtotime($pst->received_date)) : "--";
                        $nestedData['created_by'] = $pst->received_by_name;
                        $nestedData['remarks'] = $pst->remarks;
                        $data[] = $nestedData;
                    }
                }
                return array(
                    "draw" => intval($draw),
                    "recordsTotal" => intval($totalData),
                    "recordsFiltered" => intval($totalFiltered),
                    "data" => $data,
                );

            } else {
                return array(
                    "draw" => 1,
                    "recordsTotal" => 0,
                    "recordsFiltered" => 0,
                    "data" => array(),
                );
            }
        }

        function getItemData($post = array()) {
            $userData = $this->session->userdata();
            $query = $this->db->query("SELECT items.id,items.name,items.sku,items.qty, UCASE(uom.uom_code) uom_code, max_qty
                                       FROM items LEFT JOIN uom ON items.unit = uom.id WHERE items.id = {$post['id']}");
            $total_received = $this->getItemTotalReceivedQty($post["id"]);
            $total_in_received_temp = $this->getItemQtyInTempReceivingContents($post["id"]);
            $item = $query->row_array();
            $allowed_qty = 0;

            if (doubleval($item["max_qty"]) > 0) {
                if (doubleval($item["max_qty"]) > doubleval($total_received)) {
                    $allowed_qty = doubleval($item["max_qty"]) - (doubleval($total_received) + doubleval($total_in_received_temp));
                    $allowed_qty = ($allowed_qty < 0) ? 0 : $allowed_qty;
                }
            }

            $total_scope_limit = $this->getItemTotalScopeLimit($post["id"]) ? $this->getItemTotalScopeLimit($post["id"]) : false;
            $total_item_limit_in_temp = $this->getItemTotalScopeLimitInTemp($post["id"], $userData["logged_in"]["id"]) ? $this->getItemTotalScopeLimitInTemp($post["id"], $userData["logged_in"]["id"]) : false;
            $currentQty = $this->db->select("qty")->get_where("items", array("id" => $post["id"]))->row();

            return
                array(
                    "details" => $item,
                    "received" => number_format($total_received, 2),
                    "allowed_qty" => number_format($allowed_qty, 2),
                    "has_max_qty_setting" => (doubleval($item["max_qty"]) > 0),
                    'total_scope_limit' => $total_scope_limit,
                    'total_item_limit_in_temp' => $total_item_limit_in_temp,
                    'current_item_qty' => $currentQty->qty
                );
        }

        private function getItemTotalReceivedQty($item_id) {
            $this->db->select_sum("qty");
            $this->db->where("item", $item_id);
            return $this->db->get("receiving_contents")->row("qty");
        }

        private function getItemQtyInTempReceivingContents($item_id) {
            $this->db->select_sum("qty");
            $this->db->where("item", $item_id);
            return $this->db->get("receiving_contents_temp")->row("qty");
        }

        function getReceivingContentTemp() {
            $userData = $this->session->userdata();
            $resultarray = array();
            $query = $this->db->query("SELECT 
                receiving_contents_temp.id, 
                receiving_contents_temp.qty, 
                FORMAT(receiving_contents_temp.unit_price,2) as unit_price,
                items.name,
                items.sku,
                uom.uom_code,
                receiving_contents_temp.pi_contents_id,
                receiving_contents_temp.expiration_date
            FROM ((receiving_contents_temp INNER JOIN items ON receiving_contents_temp.item = items.id) 
            LEFT JOIN uom ON uom.id = items.unit) 
            WHERE receiving_contents_temp.logged_id = {$userData["logged_in"]["id"]}");

            if ($query) {
                foreach ($query->result_array() as $_query) {
                    $data = array();
                    $data[] = strtoupper($_query["sku"]);
                    $data[] = $_query["expiration_date"] ? date('Y/m/d', strtotime($_query["expiration_date"])) : ' No Expiration Date.';
                    $data[] = strtoupper($_query["name"]);
                    $data[] = strtoupper($_query["uom_code"]);
                    $data[] = $_query["qty"];
                    $data[] = strtoupper($_query["unit_price"]);
                    $data[] = "<button type='button' data-toggle='modal' 
                                        data-target='#_modalItemEdit' 
                                        class='btn btn-default m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill btnEdit btnEditItem' 
                                        data-id='" . $_query["id"] . "' data-pi-contents-id='" . $_query["pi_contents_id"] . "'>
                                            <i class='la la-edit'></i>
                               </button> 
                               <button type='button' 
                                        class='btn btn-default m-btn m-btn--hover-danger m-btn--icon m-btn--icon-only m-btn--pill btnDelete btnRemoveItem' 
                                        data-id='" . $_query["id"] . "'>
                                            <i class='la la-trash'></i>
                               </button>";

                    $resultarray[] = $data;
                }
            }
            return array("data" => $resultarray);
        }

        function getReceivingContent($post = array()) {
            $resultarray = array();
            $this->db->select("receiving_contents.id, receiving_contents.qty, receiving_contents.unit_price, 
                               receiving_contents.qty * receiving_contents.unit_price as amount, items.name, items.sku, uom.uom_code,
                               pi_contents.pi_id, pi.ref_no", FALSE);
            $this->db->join("items", "receiving_contents.item = items.id", "INNER");
            $this->db->join("uom", "uom.id = items.unit", "LEFT");
            $this->db->join("physical_inventory_contents pi_contents", "pi_contents.id=receiving_contents.pi_contents_id", "LEFT");
            $this->db->join("physical_inventory pi", "pi_contents.pi_id=pi.id", "LEFT");
            $this->db->where("receiving_contents.receiving_id", $post['id']);
            $query = $this->db->get("receiving_contents");

            $total = 0;
            $data = array();

            if ($query) {
                foreach ($query->result_array() as $_query) {
                    $rowAmount = $_query["amount"];

                    $rowData = array();
                    $rowData[] = strtoupper($_query["sku"]);
                    $rowData[] = strtoupper($_query["name"]);
                    $rowData[] = strtoupper($_query["uom_code"]);
                    $rowData[] = $_query["qty"];
                    $rowData[] = $_query["unit_price"];
                    $rowData[] = number_format($rowAmount, 2, ".", ",");
                    $rowData[] = "";
                    $rowData[] = $_query["pi_id"];
                    $rowData[] = $_query["ref_no"];

                    $total += $rowAmount;
                    $data[] = $rowData;
                }
            }

            $resultarray["data"] = $data;
            $resultarray["total"] = number_format($total, 2, ".", ",");

            return $resultarray;
        }

        function saveReceiving($post = array()) {
            $userData = $this->session->userdata();
            $resultarray = array();
            $post = $this->input->post();

            $session = $this->core_layout->getCurrentSession();
            $post["created_by"] = $session["emp_id"];
            $post["received_date"] = date("Y-m-d H:i:00", strtotime($post["received_date"]));
            $post["supplier"] = strtoupper($post["supplier"]);
            $post["project_name"] = strtoupper($post["project_name"]);
            $post["invoice_dr_no"] = strtoupper($post["invoice_dr_no"]);
            $post["po_no"] = strtoupper($post["po_no"]);
            $post["remarks"] = strtoupper($post["remarks"]);
            $post["reference_no"] = $this->getrefGen();

            $trailAction = "CREATED RECEIVING TRANSACTION WITH REFERENCE NO.:" . $post["reference_no"];

            $query = $this->db->insert("receiving", $post);

            $receiving_id = $this->db->insert_id();
            $getContentTemp = $this->db->get_where('receiving_contents_temp', array("logged_id" => $userData["logged_in"]["id"]));
            $_receivingContentTemp = $getContentTemp->row_array();
            
            if ($query) {
                foreach ($getContentTemp->result_array() as $_getContentTemp) {
                    $this->db->insert("receiving_contents", array(
                            'receiving_id' => $receiving_id,
                            "item" => $_getContentTemp["item"],
                            "qty" => $_getContentTemp["qty"],
                            "expiration_date" => $_getContentTemp["expiration_date"] ? date("Y/m/d", strtotime($_getContentTemp["expiration_date"])) : null,
                            "unit_price" => $_getContentTemp["unit_price"],
                            "pi_contents_id" => $_getContentTemp["pi_contents_id"],
                    ));
                    
                    if (empty($_getContentTemp["pi_contents_id"])) {

                        $validation = $this->physical_inventory_validation_of_item($_getContentTemp["item"]);

                        if (intval($validation["success"]) === 0) {
                            $this->db->trans_rollback();
                            $resultarray["status"] = FALSE;
                            $resultarray["toastr_msg"] = $validation["message"];

                            $this->db->db_debug = $this->db_debug;
                            return $resultarray;
                        }
                    }

                    $this->updateItem(array("qty" => $_getContentTemp["qty"], "item" => $_getContentTemp["item"]));
                   // $this->db->update("items",array("qty" => $_getContentTemp["running_balance"]),array("id" => $_receivingContentTemp["item"]));
                    $this->db->delete('receiving_contents_temp', array('id' => $_getContentTemp['id']));
                }
                
                //$this->db->query("TRUNCATE TABLE receiving_contents_temp");
				$this->items->updatecheckInBalance();
                $this->core_layout->saveLog($trailAction, $this->loggedUserName);
                $resultarray["status"] = TRUE;
                $resultarray["toastr_msg"] = "Data successfully saved.";
                $resultarray["id"] = $receiving_id;
            } else {
                $resultarray["status"] = FALSE;
                $resultarray["toastr_msg"] = "Error processing request.";
            }

            return $resultarray;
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
                $this->db->set("status_remarks", "A receiving has been created.");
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
            $qty = (float)$itemData["qty"] + (float)$data["qty"];

            $this->db->set(array("qty" => $qty));
            $this->db->where("id" , $data["item"]);
            $query = $this->db->update("items");

            return $query ? true : false;
        }

        function getReceiving($post = array()) {
            $query = $this->db->get_where('receiving', $post);
            return $query ? $query->row_array() : false;
        }

        function addReceivingContentTemp() {
            $userData = $this->session->userdata();
            $resultArray = array();
            $postData = $this->input->post();
            $postData["logged_id"] = $userData["logged_in"]["id"];
            $usePositiveVariance = isset($postData["cb_positive_variance_input"]) ? 1 : 0;

            if (isset($postData["expiration_date"]) && $postData["expiration_date"]) {
                if ($this->checkItemIfSelected($postData["item"], $postData["expiration_date"], $postData['unit_price'])) {
                    $data = array(
                        "item" => $postData["item"],
                        "qty" => $postData["qty"],
                        "expiration_date" => $postData["expiration_date"] ? date("Y-m-d", strtotime($postData["expiration_date"])) : null,
                        "unit_price" => $postData["unit_price"],
                        "logged_id" => $postData["logged_id"],
                    );

                    if (!empty($postData["pi_contents_id"]) && $usePositiveVariance) {
                        $data["pi_contents_id"] = $postData["pi_contents_id"];
                    }

                    $query = $this->crud->insert($data, "receiving_contents_temp");

                    if ($query) {
                        $update = true;
                        $quantity = $postData["qty"];
                        if ($usePositiveVariance) {
                            $this->db->set("moving_variance", "moving_variance - $quantity", FALSE);
                            $this->db->where("id", $postData["pi_contents_id"]);
                            $update = $this->db->update("physical_inventory_contents");
                        }

                        if ($update) {
                            $resultArray["toastr_msg"] = "Item successfully added.";
                            $resultArray["status"] = true;
                        } else {
                            $resultArray["toastr_msg"] = "Error received item.";
                            $resultArray["status"] = false;
                        }
                    }
                } else {
                    $resultArray["toastr_msg"] = "Item already exists.";
                    $resultArray["status"] = false;
                }
                // else {
                //     $this->db->select("qty, id");
                //     $getTemp = $this->db->get_where("receiving_contents_temp", array("item" => $postData["item"], "expiration_date" => date("Y-m-d", strtotime($postData["expiration_date"]))))->row();

                //     $quantity = !empty($getTemp) ? $getTemp->qty + $postData["qty"] : $postData["qty"];
                //     $data = array("qty" => $quantity);

                //     $this->db->where("id", $getTemp->id);
                //     $query = $this->db->update("receiving_contents_temp", $data);

                //     if ($query) {
                //         if (!empty($postData["pi_contents_id"]) && $usePositiveVariance) {
                //             $data["pi_contents_id"] = $postData["pi_contents_id"];
                //         }

                //         $update = true;
                //         $quantity = $postData["qty"];
                //         if ($usePositiveVariance) {
                //             $this->db->set("moving_variance", "moving_variance - $quantity", FALSE);
                //             $this->db->where("id", $postData["pi_contents_id"]);
                //             $update = $this->db->update("physical_inventory_contents");
                //         }

                //         $resultArray["status"] = true;
                //         $resultArray["toastr_msg"] = "Item was successfully updated.";
                //     } else {
                //         $resultArray["status"] = false;
                //         $resultArray["toastr_msg"] = "Item failed to update";
                //     }
                // }
            } else {
                if ($this->checkItemIfSelected($postData["item"])) {
                    $data = array(
                        "item" => $postData["item"],
                        "qty" => $postData["qty"],
                        "unit_price" => $postData["unit_price"],
                        "logged_id" => $postData["logged_id"],
                    );

                    if (!empty($postData["pi_contents_id"]) && $usePositiveVariance) {
                        $data["pi_contents_id"] = $postData["pi_contents_id"];
                    }

                    $query = $this->crud->insert($data, "receiving_contents_temp");

                    if ($query) {
                        $update = true;
                        $quantity = $postData["qty"];
                        if ($usePositiveVariance) {
                            $this->db->set("moving_variance", "moving_variance - $quantity", FALSE);
                            $this->db->where("id", $postData["pi_contents_id"]);
                            $update = $this->db->update("physical_inventory_contents");
                        }

                        if ($update) {
                            $resultArray["toastr_msg"] = "Item successfully added.";
                            $resultArray["status"] = true;
                        } else {
                            $resultArray["toastr_msg"] = "Error received item.";
                            $resultArray["status"] = false;
                        }
                    } else {
                        $resultArray["status"] = false;
                        $resultArray["toastr_msg"] = "Error received item.";
                    }
                } else {
                    $resultArray["status"] = false;
                    $resultArray["toastr_msg"] = "Item already selected!";
                }
            }

            return $resultArray;
        }

        function addReceivingContentTempv1() {
            $userData = $this->session->userdata();
            $resultarray = array();
            $post = $this->input->post();
            $post["logged_id"] = $userData["logged_in"]["id"];
            $cb = isset($post["cb_positive_variance_input"]) ? 1 : 0;
            $temp_runningbal = array();
            if($this->checkItemIfSelected($post["item"])){
                //$temp_runningbal = $this->receiving_running_balance($post["item"], $post["qty"]);
                $data = array(
                    "item" => $post["item"],
                    "qty" => $post["qty"],
                    "unit_price" => $post["unit_price"],
                    "logged_id" => $post["logged_id"],
                    //"running_balance" => $temp_runningbal['running_balance'],
                );
    
                if (!empty($post["pi_contents_id"]) && ((int)$cb === 1)) {
                    $data["pi_contents_id"] = $post["pi_contents_id"];
                }
    
                $query = $this->crud->insert($data, "receiving_contents_temp");
    
                if ($query) {
                    $update = true;
                    $qty = $post['qty'];
                    if (((int)$cb === 1)) {
                        $this->db->set("moving_variance", "moving_variance - $qty", FALSE);
                        $this->db->where("id", $post["pi_contents_id"]);
                        $update = $this->db->update("physical_inventory_contents");
                    }
    
                    if ($update) {
                        $resultarray["toastr_msg"] = "Item successfully added.";
                        $resultarray["status"] = TRUE;
                    } else {
                        $resultarray["toastr_msg"] = "Error received item.";
                        $resultarray["status"] = FALSE;
                    }
                } else {
                    $resultarray["toastr_msg"] = "Error received item.";
                    $resultarray["status"] = FALSE;
                }
            }else{
                $resultarray["response"] = FALSE;
                $resultarray["toastr_msg"] = "Item already selected!";
            }

            //$resultarray['running_balance'] = $temp_runningbal;
            return $resultarray;
        }

        function autoAddReceivingContentTemp() {
            $userData = $this->session->userdata();
            $resultarray = array();
            $post = $this->input->post();
            $getStockData = $this->crud->load(array('status' => 1, "sku" => $post["sku"]), "items");
            $post["logged_id"] = $userData["logged_in"]["id"];
            // $checkItemifSelected = $this->checkItemifSelected($post["item"]);
            if ($getStockData) {
                $query = $this->crud->insert(array("item" => $getStockData["id"], "qty" => $post["qty"], "unit_price" => $post["unit_price"], "logged_id" => $post["logged_id"]), "receiving_contents_temp");
                if ($query) {
                    $resultarray["toastr_msg"] = "Item successfully added.";
                    $resultarray["status"] = TRUE;
                } else {
                    $resultarray["toastr_msg"] = "Error received item.";
                    $resultarray["status"] = FALSE;
                }
            } else {
                $resultarray["toastr_msg"] = "Item Not Found!";
                $resultarray["status"] = FALSE;
            }

            return $resultarray;
        }

        function checkItemifSelected($item = NULL, $date = NULL, $unit = NULL) {
            if ($item) {

                $_where = $date ? " AND unit_price = '{$unit}'" : "";
                $_date = $date ? " AND DATE(expiration_date) = {$date}" : " AND expiration_date IS NULL";

                $this->db->from("receiving_contents_temp");
                $this->db->where("item", $item);

                if ($date) {
                    $this->db->where("DATE(expiration_date)", $date);
                } else {
                    $this->db->where("expiration_date IS NULL");
                }

                $query = $this->db->get();

                return $query->num_rows() == 0 ? true : false;
            }
        }

        function removeItemContentTemp() {
            $resultarray = array();
            $post = $this->input->post();

            $temp = $this->db->get_where("receiving_contents_temp", $post)->row();

            $this->db->reset_query();

            $query = $this->db->delete("receiving_contents_temp", $post);
            if ($query) {
                $this->db->set("moving_variance", "moving_variance + " . $temp->qty, FALSE);
                $this->db->where("id", $temp->pi_contents_id);
                $update = $this->db->update("physical_inventory_contents");

                if ($update) {
                    $resultarray["toastr_msg"] = "Item successfully removed.";
                    $resultarray["status"] = TRUE;
                } else {
                    $resultarray["toastr_msg"] = "Error received item.";
                    $resultarray["status"] = FALSE;
                }
            } else {
                $resultarray["toastr_msg"] = "Error received item.";
                $resultarray["status"] = FALSE;
            }
            return $resultarray;
        }

        function getItem() {
            $post = $this->input->post();
            $resultarray = array();
            $query = $this->db->query("SELECT receiving_contents_temp.id,receiving_contents_temp.qty, items.max_qty,receiving_contents_temp.item,
                receiving_contents_temp.unit_price, receiving_contents_temp.logged_id, items.name,items.sku,uom.uom_code, receiving_contents_temp.pi_contents_id, date_format(receiving_contents_temp.expiration_date, '%Y/%m/%d') as expiration_date FROM 
                ((receiving_contents_temp INNER JOIN items ON receiving_contents_temp.item = items.id) 
                LEFT JOIN uom ON uom.id = items.unit) WHERE receiving_contents_temp.id = {$post['id']}");

            $rc_contents = $query->row_array();

            $total_received = $this->getItemTotalReceivedQty($rc_contents["item"]);
            $total_in_received_temp = $this->getItemQtyInTempReceivingContents($rc_contents["item"]);
            $allowed_qty = 0;

            if (doubleval($rc_contents["max_qty"]) > 0) {
                if (doubleval($rc_contents["max_qty"]) > doubleval($total_received)) {
                    $allowed_qty = doubleval($rc_contents["max_qty"]) - (doubleval($total_received)); // (doubleval($total_received) + doubleval($total_in_received_temp));
                    $allowed_qty = ($allowed_qty < 0) ? 0 : $allowed_qty;
                }
            }

            $total_scope_limit = $this->getItemTotalScopeLimit($rc_contents["item"]) ? $this->getItemTotalScopeLimit($rc_contents["item"]) : false;
            $total_item_limit_in_temp = $this->getItemTotalScopeLimitInTemp($rc_contents["item"], $rc_contents['logged_id']) ? $this->getItemTotalScopeLimitInTemp($rc_contents["item"], $rc_contents['logged_id']) : false;
            $currentQty = $this->db->select("qty")->get_where("items", array("id" => $rc_contents["item"]))->row();

            //here
            if ($query) {
                $pi = $this->db
                    ->select("pi.id id, pi.ref_no")
                    ->where("pi_contents.id", $rc_contents["pi_contents_id"])
                    ->join("physical_inventory pi", "pi.id = pi_contents.pi_id", "INNER")
                    ->get("physical_inventory_contents pi_contents")
                    ->row();

                $resultarray["response"] = TRUE;
                $resultarray["value"] = $rc_contents;
                $resultarray["received"] = number_format($total_received, 2);
                $resultarray["allowed_qty"] = number_format($allowed_qty, 2);
                $resultarray["has_max_qty_setting"] = (doubleval($rc_contents["max_qty"]) > 0);
                $resultarray["pi"] = $pi;
                $resultarray['total_scope_limit'] = $total_scope_limit;
                $resultarray['total_item_limit_in_temp'] = $total_item_limit_in_temp;
                $resultarray['current_item_qty'] = $currentQty->qty ?? 0;
            } else {
                $resultarray["response"] = FALSE;
                $resultarray["value"] = "Error processing request.";
                $resultarray["received"] = 0;
                $resultarray["allowed_qty"] = 0;
                $resultarray["has_max_qty_setting"] = false;
                $resultarray["pi"] = null;
                $resultarray['total_scope_limit'] = false;
                $resultarray['total_item_limit_in_temp'] = false;
                $resultarray['current_item_qty'] = 0;
            }

            return $resultarray;
        }

        function updateReceivingContentTemp() {
            $post = $this->input->post();
            $pi_id = $this->input->post("pi_id");
            $pi_contents_id = $this->input->post("pi_contents_id");
            $pi_contents_id_prev = $this->input->post("pi_contents_id_prev");
            $cb = $this->input->post("update_cb_positive_variance_input");
            $qty_prev = $this->input->post("qty_prev");
            $qty = $post["qty"];
            $unit_price = $post["unit_price"];
            $expiration = $post['expiration_date'];
            //$running_bal = $this->receiving_running_balance($post["item_id"], $post["qty"]);
            $resultarray = array();
            $data = array("qty" => $qty, "unit_price" => $unit_price, 'expiration_date' => $expiration);

            $this->db->trans_begin();

            if (isset($pi_id) && !empty($cb)) {
                if ((int)$pi_contents_id !== (int)$pi_contents_id_prev) {
                    $data["pi_contents_id"] = $pi_contents_id;
                    $this->db->set("moving_variance", "moving_variance - " . $qty, FALSE);
                    $this->db->where("id", $pi_contents_id);
                    $this->db->update("physical_inventory_contents");
                    $this->db->reset_query();

                    // return variance from other PI
                    if (!empty($pi_contents_id_prev)) {
                        $this->db->set("moving_variance", "moving_variance + " . $qty_prev, FALSE);
                        $this->db->where("id", $pi_contents_id_prev);
                        $this->db->update("physical_inventory_contents");
                        $this->db->reset_query();
                    }
                } else {
                    $addtl_qty = $qty_prev - $qty;
                    $this->db->set("moving_variance", "CAST(moving_variance AS DECIMAL(10,2)) + " . $addtl_qty, FALSE);
                    $this->db->where("id", $pi_contents_id_prev);
                    $this->db->update("physical_inventory_contents");
                    $this->db->reset_query();
                }
            } else {
                if (!empty($pi_contents_id_prev)) {
                    $this->db->set("moving_variance", "CAST(moving_variance AS DECIMAL(10,2)) + " . $qty_prev, FALSE);
                    $this->db->where("id", $pi_contents_id_prev);
                    $this->db->update("physical_inventory_contents");
                    $this->db->reset_query();

                    $data["pi_contents_id"] = null;
                }
            }
            

            $this->db->set($data);
            $this->db->where(array("id" => $post["id"]));
            $query = $this->db->update("receiving_contents_temp");

            $resultarray["pi_contents_id"] = isset($data["pi_contents_id"]) ? $data["pi_contents_id"] : null;

            if ($query) {
                $resultarray["toastr_msg"] = "Item successfully updated.";
                $resultarray["status"] = TRUE;
            } else {
                $resultarray["toastr_msg"] = "Error updating item.";
                $resultarray["status"] = FALSE;
            }

            if ($this->db->trans_status() === TRUE) {
                $this->db->trans_commit();
            } else {
                $this->db->trans_rollback();
            }

            return $resultarray;
        }

        function getAllSuppliers() {
            $arrData = array();
            $this->db->select("supplier");
            $this->db->from("receiving");
            $this->db->order_by("supplier", "ASC");
            $this->db->group_by("supplier");
            $query = $this->db->get();

            if ($query->num_rows() > 0) {
                foreach ($query->result() as $rs) {
                    $arrData[] = $rs->supplier;
                }
            }

            return $arrData;
        }

        function getReceivingContentById($receiving_id = NULL) {
            $query = $this->db->query("SELECT * FROM receiving_contents WHERE receiving_id = {$receiving_id}");
            return $query ? $query->result_array() : NULL;
        }

        function cancelReceiving() {
            $post = $this->input->post();
			if ($post) {
				$resultset = array();
				$session = $this->core_layout->getCurrentSession();
				$where = array();
				$where["id"] = $post["id"];
				$data = array();
				$data["status"] = 3; // 3 for pending cancellation
				$data["cancel_remarks"] = $post["cancel_remarks"];
				$data["cancelled_by"] = $session["emp_id"];
				$data["cancelled_at"] = date("Y-m-d H:i:s");

				$update = $this->db->update($this->receivingTable, $data, $where);
				if ($update) {
					$rcv = $this->db->get_where($this->receivingTable, $where)->row();
                    $trailAction = "CANCELLED RECEIVING TRANSACTION WITH REFERENCE NO.:" . $rcv->reference_no;
                    $this->core_layout->saveLog($trailAction, $this->loggedUserName);
                    $resultset["response"] = true;
                    $resultset["toastr_msg"] = "Receiving Transaction has been cancelled.";
				}else{
					$resultset["response"] = false;
                    $resultset["toastr_msg"] = "Failed to cancel receiving transaction";
				}
			}else{
				$resultset["response"] = false;
				$resultset["toastr_msg"] = "No data found!";
			}
			return $resultset;
        }

		function approveCancel($id = null){
            $resultset = array();
            if ($id) {
                $session = $this->core_layout->getCurrentSession();

                $where = array();
                $where["id"] = $id;

                $getContents = $this->db->get_where('receiving_contents', array("receiving_id" => $id));
                foreach ($getContents->result_array() as $_getContents) {
                    if (empty($_getContents["pi_contents_id"])) {
                        $this->updateItemReplenish(array("qty" => $_getContents["qty"], "item" => $_getContents["item"]));
                    } else {
                        $this->db->set("moving_variance", "moving_variance + " . $_getContents["qty"], FALSE);
                        $this->db->where("id", $_getContents["pi_contents_id"]);
                        $this->db->update("physical_inventory_contents");
                        $this->db->reset_query();
                    }
                }

                $data = array();
                $data["status"] = 0;
				$data["approve_cancel_by"] = $session["emp_id"];
				$data["approve_cancel_at"] = date("Y-m-d H:i:s");

                $update = $this->db->update($this->receivingTable, $data, $where);
                if ($update) {
                    $rcv = $this->db->get_where($this->receivingTable, $where)->row();
                    $trailAction = "CANCELLED RECEIVING TRANSACTION WITH REFERENCE NO.:" . $rcv->reference_no;
                    $this->core_layout->saveLog($trailAction, $this->loggedUserName);
                    $resultset["response"] = true;
                    $resultset["toastr_msg"] = "Receiving Transaction has been completely cancelled.";
                } else {
                    $resultset["response"] = false;
                    $resultset["toastr_msg"] = "Failed to cancel receiving report";
                }
            } else {
                $resultset["response"] = false;
                $resultset["toastr_msg"] = "No data found!";
            }

            return $resultset;
		}

		function disapproveCancel($id = null){
			$post = $this->input->post();
			if ($post) {
				$resultset = array();
				$session = $this->core_layout->getCurrentSession();
				$where = array();
				$where["id"] = $post["id"];
				$data = array();
				$data["status"] = 1; // 3 for pending cancellation
				$data["disapprove_cancel_remarks"] = $post["cancel_remarks"];
				$data["disapprove_cancel_by"] = $session["emp_id"];
				$data["disapprove_cancel_at"] = date("Y-m-d H:i:s");

				$update = $this->db->update($this->receivingTable, $data, $where);
				if ($update) {
					$rcv = $this->db->get_where($this->receivingTable, $where)->row();
                    $trailAction = "A CANCELLATION REQUEST FOR RECEIVING TRANSACTION WITH REFERENCE NO.:" . $rcv->reference_no. "HAS BEEN DISAPPROVED.";
                    $this->core_layout->saveLog($trailAction, $this->loggedUserName);
                    $resultset["response"] = true;
                    $resultset["toastr_msg"] = "A Cancellation Request for Receiving Transaction has been disapproved.";
				}else{
					$resultset["response"] = false;
                    $resultset["toastr_msg"] = "Failed to disapprove cancellation of receiving transaction";
				}
			}else{
				$resultset["response"] = false;
				$resultset["toastr_msg"] = "No data found!";
			}
			return $resultset;
		}

        function updateItemReplenish($data = array()) {
            $qty = 0;
            $getItemQty = $this->db->query("SELECT qty FROM items WHERE id = {$data['item']}");
            $itemData = $getItemQty->row_array();
            $qty = $itemData["qty"] - $data["qty"];

            $this->db->set(array("qty" => $qty));
            $this->db->where(array("id" => $data["item"]));
            $query = $this->db->update("items");

            return $query ? true : false;
        }

        function getrefGen() {
            $countData = $this->db->count_all_results('receiving');
            $countData = $countData + 1;
            $coreData = $this->settings->getSettingsData();
            $siteCode = (isset($coreData->site_code) && $coreData->site_code) ? strtoupper($coreData->site_code) : "";
            $countData = str_pad($countData, 5, '0', STR_PAD_LEFT);
            $refgen = ($siteCode) ? "RR-{$siteCode}-{$countData}" : "RR-{$countData}";

            return $refgen;
        }

        function getReceivingArchives() {
            $post = $this->input->post();
            if ($post) {
                $columns = array("receiving.id", "receiving.reference_no", "receiving.supplier", "receiving.invoice_dr_no", "receiving.received_date", "receiving.created_by", "receiving.status", "receiving.cancelled_by", "receiving.cancelled_at", "receiving.cancel_remarks");
                $dir = $post["order"][0]["dir"];
                $order = $columns[$post["order"][0]["column"]];
                $draw = (isset($post['draw']) && $post['draw']) ? $post['draw'] : 0;
                $start = (isset($post["start"]) && $post["start"]) ? $post["start"] : 0;
                $limit = (isset($post["length"]) && $post["length"]) ? $post["length"] : 0;
                $searchValue = (isset($post["search"]["value"]) && $post["search"]["value"]) ? $post["search"]["value"] : "";
                $dtInventoryItems = $this->dt_model->dataTable();
                $dtInventoryItems->setTable("receiving");

                $dtInventoryItems->setParameterFields($columns);
                $dtInventoryItems->setCustomSelectFields("UCASE(CONCAT(emp.lastname,
                    CASE WHEN emp.suffix != 'N/A' AND emp.suffix !='NONE' AND emp.suffix !='' AND emp.suffix IS NOT NULL THEN CONCAT(' ', emp.suffix) ELSE ''  END, ', ',
                    emp.firstname, ' ', CASE WHEN emp.middlename != 'N/A' AND emp.middlename != 'NONE'
                    AND emp.middlename !='' AND emp.middlename IS NOT NULL THEN CONCAT(SUBSTR(emp.middlename, 1, 1), '.') ELSE '' END)) as cancelled_by_name");
                
                $joinTable = array();
                $joinTable["table"][$this->employeesTable] = "emp";
                $joinTable["fields"][] = "emp.id = receiving.cancelled_by";
                $joinTable["field_loc"][] = "LEFT";

                $dtInventoryItems->setJoinTable($joinTable);
                $dtInventoryItems->setWhereInField("receiving.id");

                $whereParams = array();
                $whereParams["status"] = 0;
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
                        /*** $userData = $this->core_layout->getUserData($pst->cancelled_by);
                        $displayName = (isset($userData["display_name_1"]) && $userData["display_name_1"]) ? $userData["display_name_1"] : "---"; ***/

                        $nestedData['id'] = $pst->id;
                        $nestedData['reference_no'] = $pst->reference_no;
                        $nestedData['supplier'] = $pst->supplier;
                        $nestedData['cancelled_date'] = $pst->cancelled_at != "0000-00-00 00:00:00" ? date("m/d/Y", strtotime($pst->cancelled_at)) : "--";
                        $nestedData['cancelled_time'] = $pst->cancelled_at != "0000-00-00 00:00:00" ? date("H:i", strtotime($pst->cancelled_at)) : "--";
                        $nestedData['cancelled_by'] = $pst->cancelled_by_name;
                        $nestedData['cancel_remarks'] = $pst->cancel_remarks;
                        $nestedData['btn'] = "<button type='button' title='View Transaction' class='btn btn-default m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill btnViewarchivedContents' data-id='" . $pst->id . "'><i class='la     la-file-text'></i></button>";
                        $data[] = $nestedData;
                    }
                }
                return array(
                    "draw" => intval($draw),
                    "recordsTotal" => intval($totalData),
                    "recordsFiltered" => intval($totalFiltered),
                    "data" => $data,
                );
            } else {
                return array(
                    "draw" => 1,
                    "recordsTotal" => 0,
                    "recordsFiltered" => 0,
                    "data" => array(),
                );
            }
        }

        function generateReceivingReport() {
            $post = $this->input->post();
            $resultarray = array();

            $this->db->select($post['selectedflds']);
            $this->db->from('receiving');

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

                $resultarray[] = $_query;
            }
            return array("data" => $resultarray);
        }

        function getReceivingDetails($id) {
            $data = array();
            $this->db->select("rcv.*, emp.lastname, emp.firstname, emp.middlename, emp.suffix");
            $this->db->join("tblemployees emp", "emp.id = rcv.created_by", "INNER");
            $this->db->where("rcv.id", $id);
            $details = $this->db->get("receiving rcv")->row();
            $data["details"] = $details;
            $fname = array(
                "lastname" => $details->lastname,
                "firstname" => $details->firstname,
                "middlename" => $details->middlename,
                "suffix" => $details->suffix,
            );
            $data["details"]->received_by = $this->core_layout->getDisplayName($fname)["display_name_1"];

            return $data;
        }

        function getEditReceivingContents($id) {
            $data = array();
            $post = $this->input->post();
            $start = $post["start"];
            $length = $post["length"];
            $order = $post["order"];
            $columns = $post["columns"];

            if ((int)$length >= 1) {
                $this->db->limit($length, $start);
            }

            if (!empty($order)) {
                $colIndex = $order[0]["column"];
                $dir = $order[0]["dir"];
                $column = $columns[$colIndex]["data"];
                $this->db->order_by($column, $dir);
            }

            $this->db->select("items.name, items.sku, rcv_contents.*, uom.uom_code, pi.id pi_id, pi.ref_no pi_ref_no");
            $this->db->join("items items", "items.id = rcv_contents.item", "INNER");
            $this->db->join("uom uom", "uom.id = items.unit", "INNER");
            $this->db->join("physical_inventory_contents pi_contents", "pi_contents.id = rcv_contents.pi_contents_id", "LEFT");
            $this->db->join("physical_inventory pi", "pi.id = pi_contents.pi_id", "LEFT");
            $this->db->where("rcv_contents.receiving_id", $id);
            $query = $this->db->get("receiving_contents rcv_contents");

            $data["data"] = $query->result();
            $data["recordsFiltered"] = $this->getReceivingContentsCount($id);
            $data["recordsTotal"] = $this->getReceivingContentsCount($id);
            return $data;
        }

        private function getReceivingContentsCount($id) {
            $this->db->join("items items", "items.id = rcv_contents.item", "INNER");
            $this->db->join("uom uom", "uom.id = items.unit", "INNER");
            $this->db->join("physical_inventory_contents pi_contents", "pi_contents.id = rcv_contents.pi_contents_id", "LEFT");
            $this->db->join("physical_inventory pi", "pi.id = pi_contents.pi_id", "LEFT");
            $this->db->where("rcv_contents.receiving_id", $id);
            $ctr = $this->db->count_all_results("receiving_contents rcv_contents");
            return $ctr;
        }

        function getReceivingItemDetails($id) {
            $this->db->select("items.name, items.sku, rcv_contents.*, uom.uom_code, pi_contents.variance, pi_contents.moving_variance");
            $this->db->join("items items", "items.id = rcv_contents.item", "INNER");
            $this->db->join("uom uom", "uom.id = items.unit", "INNER");
            $this->db->join("physical_inventory_contents pi_contents", "pi_contents.id = rcv_contents.pi_contents_id", "LEFT");
            $this->db->where("rcv_contents.id", $id);
            $query = $this->db->get("receiving_contents rcv_contents");

            return $query->row();
        }

        function updateReceivingItem() {
            $post = $this->input->post();
            //$running_bal = $this->receiving_running_balance($id, $edit_qty);

            $id = $post["id"];
            $_old_qty = $this->input->post("old_qty");
            $_qty_change = $this->input->post("qty_change");
            $_old_price = $this->input->post("old_price");
            $_price_change = $this->input->post("price_change");
            $remarks = $this->input->post("remarks");
            $edit_qty = $this->input->post("edit_qty");
            $edit_price = $this->input->post("edit_price");
            //$running_balance = $running_bal['running_balance'];

            $price_change = !empty($_price_change) ? $_price_change : null;
            $old_price = !empty($_price_change) ? $_old_price : null;

            $qty_change = !empty($_qty_change) ? $_qty_change : null;
            $old_qty = !empty($_qty_change) ? $_old_qty : null;

            if (!empty($_price_change) || !empty($_qty_change)) {
                $request = $this->inv_check->saveTransQtyUpdateRequest("receiving", $id, $old_qty, $qty_change, $old_price, $price_change, $remarks);
                if ($request) {
                    $row = $this->db->select("rcv.reference_no, rcv_contents.*, items.sku, items.name")
                        ->join($this->receivingTable . " rcv", "rcv.id = rcv_contents.receiving_id", "INNER")
                        ->join("items items", "items.id = rcv_contents.item", "INNER")
                        ->where("rcv_contents.id", $id)
                        ->get("receiving_contents rcv_contents")->row();
                    $trailAction = "CREATED AN UPDATE REQUEST FOR AN ITEM WITH SKU:$row->sku IN RECEIVING WITH REFERENCE NO.:$row->reference_no";
                    $this->core_layout->saveLog($trailAction, $this->loggedUserName);
                    return 1;
                } else {
                    return 3;
                }
            }

            return 2;
        }

        function updateReceivingRemarks() {
            $post = $this->input->post();
            $id = $post["id"];
            $remarks = $post["remarks"];

            $rcv = $this->db->get_where($this->receivingTable, array("id" => $id))->row();
            $this->db->reset_query();

            $this->db->set("remarks", $remarks);
            $this->db->where("id", $id);
            if ($this->db->update("receiving")) {
                $trailAction = "UPDATED REMARKS FOR RECEIVING TRANSACTION WITH REFERENCE NO.:" . $rcv->reference_no;
                $this->core_layout->saveLog($trailAction, $this->loggedUserName);
                return true;
            }

            return false;
        }

        function maxQtyChecking() {
            $post = $this->input->post();
            $this->db->where("items.sku", $post["sku"]);
            $id = $this->db->get("items items")->row("id");

            return $this->getItemData(array("id" => $id));
        }

        // solving running balance fetching item id and temp qty
        private function receiving_running_balance($id = null, $qty = null){
            $running_bal = 0;
            $result = array();
            $item_qty = $this->get_item_qty($id);
            $running_bal = $item_qty + $qty;
            $result["qty"] = $qty;
            $result["item_qty"] = $item_qty;
            $result["running_balance"] = $running_bal;
            return $result;
        }
        private function get_item_qty($id){
            $this->db->select("qty");
            $this->db->where("id", $id);
            $item_data = $this->db->get("items");
            $item_qty = $item_data->row_array();
            return $item_qty['qty'];
        }

		function getReceivingPendingCancellationCollection(){
			$post = $this->input->post();
            if ($post) {
                $columns = array("receiving.id", "receiving.reference_no", "receiving.supplier", "receiving.invoice_dr_no", "receiving.received_date", "receiving.created_by", "receiving.status", "receiving.cancelled_by", "receiving.cancelled_at", "receiving.cancel_remarks");
                $dir = $post["order"][0]["dir"];
                $order = $columns[$post["order"][0]["column"]];
                $draw = (isset($post['draw']) && $post['draw']) ? $post['draw'] : 0;
                $start = (isset($post["start"]) && $post["start"]) ? $post["start"] : 0;
                $limit = (isset($post["length"]) && $post["length"]) ? $post["length"] : 0;
                $searchValue = (isset($post["search"]["value"]) && $post["search"]["value"]) ? $post["search"]["value"] : "";
                $dtInventoryItems = $this->dt_model->dataTable();
                $dtInventoryItems->setTable("receiving");

                $dtInventoryItems->setParameterFields($columns);
                $dtInventoryItems->setCustomSelectFields("UCASE(CONCAT(emp.lastname,
                    CASE WHEN emp.suffix != 'N/A' AND emp.suffix !='NONE' AND emp.suffix !='' AND emp.suffix IS NOT NULL THEN CONCAT(' ', emp.suffix) ELSE ''  END, ', ',
                    emp.firstname, ' ', CASE WHEN emp.middlename != 'N/A' AND emp.middlename != 'NONE'
                    AND emp.middlename !='' AND emp.middlename IS NOT NULL THEN CONCAT(SUBSTR(emp.middlename, 1, 1), '.') ELSE '' END)) as cancelled_by_name");

                $joinTable = array();
                $joinTable["table"][$this->employeesTable] = "emp";
                $joinTable["fields"][] = "emp.id = receiving.cancelled_by";
                $joinTable["field_loc"][] = "LEFT";

                $dtInventoryItems->setJoinTable($joinTable);
                $dtInventoryItems->setWhereInField("receiving.id");

                $whereParams = array();
                $whereParams["status"] = 3;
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
                        /*** $userData = $this->core_layout->getUserData($pst->cancelled_by);
                        $displayName = (isset($userData["display_name_1"]) && $userData["display_name_1"]) ? $userData["display_name_1"] : "---"; ***/

                        $nestedData['id'] = $pst->id;
                        $nestedData['reference_no'] = $pst->reference_no;
                        $nestedData['cancelled_date'] = $pst->cancelled_at != "0000-00-00 00:00:00" ? date("m/d/Y H:i", strtotime($pst->cancelled_at)) : "--";
                        $nestedData['cancelled_by'] = $pst->cancelled_by_name;
                        $nestedData['cancel_remarks'] = $pst->cancel_remarks;
                        $nestedData['btn'] = "<button type='button' title='View Transaction' class='btn btn-default m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill btnEditItem' data-id='" . $pst->id . "'><i class='la la-file-text'></i></button> <button type='button' title='Approve Cancellation' class='btn btn-default m-btn m-btn--hover-success m-btn--icon m-btn--icon-only m-btn--pill btnApproveCancel' data-id='" . $pst->id . "'><i class='fa fa-thumbs-o-up'></i></button> <button type='button' title='Dispprove Cancellation' class='btn btn-default m-btn m-btn--hover-danger m-btn--icon m-btn--icon-only m-btn--pill btnDisapproveCancel' data-id='" . $pst->id . "'><i class='fa fa-thumbs-o-down'></i></button>";
                        $data[] = $nestedData;
                    }
                }
                return array(
                    "draw" => intval($draw),
                    "recordsTotal" => intval($totalData),
                    "recordsFiltered" => intval($totalFiltered),
                    "data" => $data,
                );
            } else {
                return array(
                    "draw" => 1,
                    "recordsTotal" => 0,
                    "recordsFiltered" => 0,
                    "data" => array(),
                );
            }
		}

		function doCancellation(){
			$post = $this->input->post();
			if($post["submissionType"] == "approve"){
				return $this->approveCancel($post["id"]);
			}elseif($post["submissionType"] == "disapprove"){
				return $this->disapproveCancel($post["id"]);
			}
		}

        function getItemTotalScopeLimit($id) {
            $total = null;
            $_tempTotal = 0;

            $this->db->select('item_limit_meta');
            $this->db->where('status', 1);
            $this->db->from('scope_of_work_sub');
            $query = $this->db->get();

            if ($query->num_rows() > 0) {
                foreach ($query->result() as $row) {
                    $meta = @unserialize($row->item_limit_meta);

                    if (is_array($meta)) {
                        foreach ($meta as $key => $value) {
                            if ($value['item'] == $id) {
                                $_tempTotal += $value['limit'];
                            }
                        }
                    }
                }
            }

            return $_tempTotal;
        }

        function getItemTotalScopeLimitInTemp($id, $logged_id) {
            $this->db->select('SUM(qty) as total');
            $this->db->where('item', $id);
            $this->db->where('logged_id', $logged_id);
            $this->db->from('receiving_contents_temp');
            $query = $this->db->get();

            return floatval($query->row()->total);
        }

    }
