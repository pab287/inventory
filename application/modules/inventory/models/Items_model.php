<?php defined('BASEPATH') OR exit('No direct script access allowed');

    class Items_model extends CI_Model {
        protected $itemsTable = "items";
        protected $uomTable = "uom";
        protected $employeesTable = "gccmaster.tblemployees";
        protected $loggedUser;
        protected $loggedUserName;

        function __construct() {
            parent::__construct();
            $this->load->model("access_control_model", "acl_model");
            $this->load->model("datatable_model", "dt_model");
			$this->load->model("contractors/contractors_model", "contractors");
            $this->loggedUser = $this->session->userdata('logged_in');
            /**
             * Original Code
             * Issue : Throw session error when logging out because the session is null
             * Error Message : Trying to access array offset on value of type null
             * 
             * 
             * $this->loggedUserName = $this->loggedUser["firstname"] . " " . $this->loggedUser["lastname"]
             * 
             * 
             */
            
            // New Code Start
            // Put it on condition if the session has value or not
            ($this->loggedUserName != NULL) ? $this->loggedUserName = $this->loggedUser["firstname"] . " " . $this->loggedUser["lastname"] : '';
            // New Code End
        }

        function addInventoryItems() {
            $post = $this->input->post();

            if(!file_exists('uploads/images/stocks')){
                mkdir('uploads/images/stocks', 0777, true);
            }

            $uploads_dir = realpath('uploads/images/stocks');
            // $uploads_dir = realpath('./uploads/images/stocks');

            $trailAction = "ADDED NEW ITEM ";
            $ctr = 1;
            $count = count($post);
            foreach ($post as $key => $value) {
                $trailAction .= " " . strtoupper($key) . ":" . strtoupper($value) . (intval($ctr) < $count ? ", " : " ");
                $ctr++;
            }

            $post['image'] = $_FILES['image']['name'];

            if ($post) {
                $checksku = $this->checkInventoryCode($post);
                if ($checksku) {
                    if (!isset($post["sku"])) {
                        $post["sku"] = $this->core_layout->generateCode();
                    }

                    if (isset($post["beginning_qty"]) && $post["beginning_qty"] > 0) {
                        $post["qty"] = $post["beginning_qty"];
                    }

                    $session = $this->core_layout->getCurrentSession();
                    $post["created_by"] = $session["emp_id"];
                    $post["initial_max_qty"] = $post["max_qty"];
					$post["status"] = "4";

                    $insert = $this->db->insert($this->itemsTable, $post);
                    move_uploaded_file($_FILES['image']['tmp_name'], $uploads_dir . '/' . $_FILES['image']['name']);

                    if ($insert) {
                        $this->core_layout->saveLog($trailAction, $this->loggedUserName);

                        $result["response"] = true;
                        $result["toastr_msg"] = "Iventory Item has been saved.";
                    } else {
                        $result["response"] = false;
                        $result["toastr_msg"] = "Error in saving iventory item!";
                    }
                } else {
                    $result["response"] = false;
                    $result["toastr_msg"] = "Iventory Item code already exist!";
                }
            } else {
                $result["response"] = false;
                $result["toastr_msg"] = "No available data for saving!";
            }

            return $result;
        }

        function getInventoryItemData() {
            $post = $this->input->post();
            $resultset = array();
            if (isset($post["id"]) && $post["id"]) {
                $query = $this->db->get_where($this->itemsTable, $post);
                if ($query->num_rows() == 1) {
                    $resultset["response"] = true;
                    $resultset["value"] = $query->row_array();
                } else {
                    $resultset["response"] = false;
                }
            } else {
                $resultset["response"] = false;
            }
            return $resultset;
        }

        function updateInventoryItems() {
            $post = $this->input->post();
            $result = array();

            $trailAction = "UPDATED ITEM ";
            $ctr = 1;
            $count = count($post) - 1;
            foreach ($post as $key => $value) {
                if ($key === "id") continue;
                $trailAction .= " " . strtoupper($key) . ":" . strtoupper($value) . (intval($ctr) < $count ? ", " : " ");
                $ctr++;
            }

            if(!file_exists('uploads/images/stocks')){
                mkdir('uploads/images/stocks', 0777, true);
            }

            $uploads_dir = realpath('uploads/images/stocks');
            // $uploads_dir = realpath('./uploads/images/stocks');

            $post['image'] = $_FILES['image']['name'];

            if (isset($post["id"]) && $post["id"]) {
                $id = $post["id"];
                unset($post["id"]);

				if(isset($post["default_as_fuel"]) && $post["default_as_fuel"] == "on"){
					$post["default_as_fuel"] = "checked";
				}else{
					$post["default_as_fuel"] = "";
				}

                $session = $this->core_layout->getCurrentSession();
                $post["updated_by"] = $session["emp_id"];
                $post["updated_at"] = date("Y-m-d H:i:s");

                if (doubleval($post["max_qty"]) > 0) {
                    $post["initial_max_qty"] = $post["max_qty"];
                }


                $update = $this->db->update($this->itemsTable, $post, array("id" => $id));
                move_uploaded_file($_FILES['image']['tmp_name'], $uploads_dir . '/' . $_FILES['image']['name']);
                if ($update) {
                    $this->core_layout->saveLog($trailAction, $this->loggedUserName);

                    $result["response"] = true;
                    $result["toastr_msg"] = "Inventory item has been updated.";
                } else {
                    $result["response"] = false;
                    $result["toastr_msg"] = "Error in updating inventory item!";
                }
            } else {
                $result["response"] = false;
                $result["toastr_msg"] = "No available data for saving!";
            }

            return $result;
        }

        function removeInventoryItem() {
            $post = $this->input->post();
            $result = array();
            if (isset($post["id"]) && $post["id"]) {
                $item = $this->db->get_where($this->itemsTable, array("id" => $post["id"]))->row();
                $trailAction = "DELETED AN ITEM SKU:" . $item->sku . ", NAME:" . $item->name;
                $this->db->delete($this->itemsTable, array('id' => $post['id']));
                if (!$this->db->affected_rows()) {
                    $result["response"] = false;
                    $result["toastr_msg"] = "Error! ID [{$post['id']}] not found";
                } else {
                    $this->core_layout->saveLog($trailAction, $this->loggedUserName);
                    $result["response"] = true;
                    $result["toastr_msg"] = "Inventory item has been removed.";
                }
            } else {
                $result["response"] = false;
                $result["toastr_msg"] = "No available data for removal!";
            }

            return $result;
        }

        function archiveInventoryItem() {
            $post = $this->input->post();
            $result = array();

            $item = $this->db->get_where($this->itemsTable, array("id" => $post["id"]))->row();

            if (isset($post["id"]) && $post["id"]) {
                $session = $this->core_layout->getCurrentSession();
                $post["archive_by"] = $session["emp_id"];
                $post["archive_date"] = date("Y-m-d H:i:s");
                $post["status"] = 0;

                $update = $this->db->update($this->itemsTable, $post, array("id" => $post["id"]));
                if (!$this->db->affected_rows()) {
                    $result["response"] = false;
                    $result["toastr_msg"] = "Error! ID [{$post['id']}] not found";
                } else {
                    $this->core_layout->saveLog("ARCHIVED ITEM WITH SKU:$item->sku, NAME:$item->name", $this->loggedUserName);
                    $result["response"] = true;
                    $result["toastr_msg"] = "Inventory item has been archived.";
                }
            } else {
                $result["response"] = false;
                $result["toastr_msg"] = "No available data for archiving!";
            }

            return $result;
        }

        function getItemsList1() {
            $post = $this->input->post();

            $dir = isset($post["order"][0]["dir"]) ? $post["order"][0]["dir"] : "DESC";
            $cols = isset($post["columns"]) ? $post["columns"] : [];
            $order_index = isset($post["order"]) ? $post["order"][0]["column"] : 0;
            $order = !empty($cols) ? $cols[$order_index]["data"] : "items.id";
            $draw = (isset($post['draw']) && $post['draw']) ? $post['draw'] : 0;
            $start = (isset($post["start"]) && $post["start"]) ? $post["start"] : 0;
            $limit = (isset($post["length"]) && $post["length"]) ? $post["length"] : 0;
            $searchValue = (isset($post["search"]["value"]) && $post["search"]["value"]) ? $post["search"]["value"] : "";
            $filter = (isset($post['filtered']) && $post['filtered']) ? $post['filtered'] : "";

            $resultSet = array(
                "draw" => 1,
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "data" => array(),
            );

            if (!empty($post) && $post) {
                $this->db->select("items.id, items.sku, items.image, 
                                   items.name, items.category_id, items.priority_id, uom.uom_code, 
                                   uom.uom_desc, items.reorder_qty, items.reorder_qty_level, items.beginning_qty, 
                                   items.status, items.min_qty, items.max_qty, 
                                   items.critical_level_percentage, IFNULL(cat.name, 'N/A') category, 
                                   IFNULL(prio.name, 'N/A') priority, items.updated_at,
                                   (items.critical_level_percentage / 100) as critical_percentage, 
                                   CAST(((items.critical_level_percentage / 100) * items.min_qty) AS DECIMAL(10, 2)) as in_critical, items.qty");
                $this->db->join($this->uomTable . " uom", "uom.id = items.unit", "LEFT");
                $this->db->join("category cat", "cat.id=items.category_id", "LEFT");
                $this->db->join("priority prio", "prio.id=items.priority_id", "LEFT");

                if($filter == 'minlevel'){
                    $this->db->where("items.qty","min_qty");
                }

                if($filter == 'reorder'){
                    $this->db->where("items.qty","reorder_qty_level");
                }

                if (intval($order_index) === 0) {
                    $this->db->order_by("items.updated_at", "DESC");
                } else {
                    $this->db->order_by($order, $dir);
                }

                if (intval($limit) > 0) {
                    $this->db->limit($limit, $start);
                }

                $searchFields = "CONCAT(items.sku, items.name, IFNULL(cat.name, ''), IFNULL(prio.name, ''), IFNULL(uom.uom_code, ''), IFNULL(uom.uom_desc, ''))";
                $this->db->like($searchFields, $searchValue, "BOTH");
                $this->db->where("items.status", 1);
                $query = $this->db->get("items items");
                $data = array();
                $uploads_dir = site_url("uploads/images/stocks");

                foreach ($query->result() as $item) {
                    $item->qty = number_format($item->qty, (($item->qty - floor($item->qty)) > 0 ? 2 : 0), ".", ",");
                    $item->beginning_qty = number_format($item->beginning_qty, (($item->beginning_qty - floor($item->beginning_qty)) > 0 ? 2 : 0), ".", ",");
                    $item->reorder_qty = number_format($item->reorder_qty, (($item->reorder_qty - floor($item->reorder_qty)) > 0 ? 2 : 0), ".", ",");
                    $item->min_qty = number_format($item->min_qty, (($item->min_qty - floor($item->min_qty)) > 0 ? 2 : 0), ".", ",");
                    $item->max_qty = number_format($item->max_qty, (($item->max_qty - floor($item->max_qty)) > 0 ? 2 : 0), ".", ",");

                    $img = !empty($item->image) ? $item->image : "no image.png";
                    $item->image = "<a class='image-link' href='" . $uploads_dir . '/' . $img . "' data-lightbox='" . $img . "'>
                                       <img class='image' src='" . $uploads_dir . '/' . $img . "' alt='" . $img . "' width='50px'/>
                                    </a>";

                    if($filter != 'critical'){
                        array_push($data, $item);
                    }else{
                        $perQty = 0;
                        $perQty = (floatval($item->critical_level_percentage) / 100) * floatval($item->min_qty);

                        if($item->qty > $perQty){
                            array_push($data, $item);
                        }
                    }
                }

                $resultSet["data"] = $data;
                $resultSet["draw"] = $draw;
                $resultSet["recordsTotal"] = $this->getItemsListCount($searchFields, $searchValue, $filter);
                $resultSet["recordsFiltered"] = $this->getItemsListCount($searchFields, $searchValue, $filter);
            }

            return $resultSet;
        }

        function getItemsList(){
            $post = $this->input->post();
            $resultSet = array();

            $dir = isset($post["order"][0]["dir"]) ? $post["order"][0]["dir"] : "DESC";
            $cols = isset($post["columns"]) ? $post["columns"] : [];
            $order_index = isset($post["order"]) ? $post["order"][0]["column"] : 0;
            $order = !empty($cols) ? $cols[$order_index]["data"] : "items.id";
            $draw = (isset($post['draw']) && $post['draw']) ? $post['draw'] : 0;
            $start = (isset($post["start"]) && $post["start"]) ? $post["start"] : 0;
            $limit = (isset($post["length"]) && $post["length"]) ? $post["length"] : 0;
            $searchValue = (isset($post["search"]["value"]) && $post["search"]["value"]) ? $post["search"]["value"] : "";
            $filter = (isset($post['filtered']) && $post['filtered']) ? $post['filtered'] : "";
            $searchFields = "CONCAT(items.sku, items.name, IFNULL(cat.name, ''), IFNULL(prio.name, ''), IFNULL(uom.uom_code, ''), IFNULL(uom.uom_desc, ''))";

            $data = $this->getAllItems($searchFields, $searchValue, $order_index, $order, $dir, $limit, $start, $filter);
            $rowCount = $this->getItemsListCount($searchFields, $searchValue, $filter);

            $resultSet = array(
                'data' => $data,
                'recordsTotal' => $rowCount,
                'recordsFiltered' => $rowCount,
            );

            return $resultSet;
        }

        private function getAllItems($searchFields, $searchValue, $order_index, $order, $dir, $limit, $start, $filter){
            $resultSet = array();
            $uploads_dir = site_url("uploads/images/stocks");

            $select = "items.id, items.sku, items.image, items.name, items.category_id, items.priority_id, uom.uom_code, uom.uom_desc, items.reorder_qty, items.reorder_qty_level, items.beginning_qty, 
                    items.status, items.min_qty, items.max_qty, 
                    items.critical_level_percentage, IFNULL(cat.name, 'N/A') category, 
                    IFNULL(prio.name, 'N/A') priority, items.updated_at,
                    (items.critical_level_percentage / 100) as critical_percentage, 
                    CAST(((items.critical_level_percentage / 100) * items.min_qty) AS DECIMAL(10, 2)) as in_critical, items.qty, items.inventory_sku";

            $this->db->select($select);
            $this->db->from('items as items');
            $this->db->join($this->uomTable . " uom", "uom.id = items.unit", "LEFT");
            $this->db->join("category cat", "cat.id=items.category_id", "LEFT");
            $this->db->join("priority prio", "prio.id=items.priority_id", "LEFT");

            if($filter == 'minlevel'){
                // $this->db->where("items.qty <=","items.min_qty");
                $this->db->where('CAST(items.qty AS DECIMAL(10,2)) <= CAST(items.min_qty AS DECIMAL(10,2))', NULL, FALSE);
            }
            
            if($filter == 'reorder'){
                // $this->db->where("items.qty <=","items.reorder_qty_level");
                $this->db->where('CAST(items.qty AS DECIMAL(10,2)) <= CAST(items.reorder_qty_level AS DECIMAL(10,2))', NULL, FALSE);
            }

            if($filter == 'critical'){
                $this->db->where('CAST(items.qty AS DECIMAL(10, 2)) <= CAST(((items.critical_level_percentage / 100) * items.min_qty) AS DECIMAL(10, 2))', NULL, FALSE);
            }

            $this->db->like($searchFields, $searchValue, "BOTH");
            $this->db->where("items.status", 1);

            if (intval($order_index) === 0) {
                $this->db->order_by("items.updated_at", "DESC");
            } else {
                $this->db->order_by($order, $dir);
            }

            if (intval($limit) > 0) {
                $this->db->limit($limit, $start);
            }

            $query = $this->db->get();

            if($query->num_rows() > 0){
                foreach ($query->result() as $item) {
                    $_qty = $item->qty;
                    $item->qty = number_format($item->qty, (($item->qty - floor($item->qty)) > 0 ? 2 : 0), ".", ",");
                    $item->beginning_qty = number_format($item->beginning_qty, (($item->beginning_qty - floor($item->beginning_qty)) > 0 ? 2 : 0), ".", ",");
                    $item->reorder_qty = number_format($item->reorder_qty, (($item->reorder_qty - floor($item->reorder_qty)) > 0 ? 2 : 0), ".", ",");
                    $item->min_qty = number_format($item->min_qty, (($item->min_qty - floor($item->min_qty)) > 0 ? 2 : 0), ".", ",");
                    $item->max_qty = number_format($item->max_qty, (($item->max_qty - floor($item->max_qty)) > 0 ? 2 : 0), ".", ",");

                    $img = !empty($item->image) ? $item->image : "no image.png";
                    $item->image = "<a class='image-link' href='" . $uploads_dir . '/' . $img . "' data-lightbox='" . $img . "'>
                                       <img class='image' src='" . $uploads_dir . '/' . $img . "' alt='" . $img . "' width='50px'/>
                                    </a>";

                    array_push($resultSet, $item);
                }
            }

            return $resultSet;
        }

        private function getItemsListCount($searchFields, $searchValue, $filter) {
            $count = 0;
            $this->db->select("items.id, items.min_qty, items.critical_level_percentage, (items.critical_level_percentage / 100) as critical_percentage, 
                        CAST(((items.critical_level_percentage / 100) * items.min_qty) AS DECIMAL(10, 2)) as in_critical, items.qty");
            $this->db->from('items');
            $this->db->join($this->uomTable . " uom", "uom.id = items.unit", "LEFT");
            $this->db->join("category cat", "cat.id = items.category_id", "LEFT");
            $this->db->join("priority prio", "prio.id = items.priority_id", "LEFT");
            $this->db->like($searchFields, $searchValue, "BOTH");
            
            if($filter == 'minlevel'){
                // $this->db->where("items.qty <=","items.min_qty");
                $this->db->where('CAST(items.qty AS DECIMAL(10,2)) <= CAST(items.min_qty AS DECIMAL(10,2))', NULL, FALSE);
            }

            if($filter == 'reorder'){
                // $this->db->where("items.qty <=","reorder_qty_level");
                $this->db->where('CAST(items.qty AS DECIMAL(10,2)) <= CAST(items.reorder_qty_level AS DECIMAL(10,2))', NULL, FALSE);
            }

            if($filter == 'critical'){
                $this->db->where('CAST(items.qty AS DECIMAL(10, 2)) <= CAST(((items.critical_level_percentage / 100) * items.min_qty) AS DECIMAL(10, 2))', NULL, FALSE);
            }

            $this->db->where("items.status", 1);
            $query = $this->db->get();
            $count = $query->num_rows();

            // if($filter != 'critical'){
            //     $count = $query->num_rows();
            // }else{
            //     $data = array();
            //     if($query->num_rows() > 0){
            //         foreach($query->result() as $item){

            //             if(floatval($item->in_critical) <= floatval($item->qty)){
            //                 array_push($data, $item);
            //             }
            //         }

            //         $count = count($data);
            //     }
            // }

            return $count;

            // $this->db->join($this->uomTable . " uom", "uom.id = items.unit", "INNER");
            // $this->db->join("category cat", "cat.id=items.category_id", "LEFT");
            // $this->db->join("priority prio", "prio.id=items.priority_id", "LEFT");
            // $this->db->like($searchFields, $searchValue, "BOTH");
            // $this->db->where("items.status", 1);
            // return $this->db->count_all_results("items items");
        }

        function getItemsListOld() {
            $post = $this->input->post();

            if ($post) {
                $columns = array("items.id",
                    "items.sku", "items.qty", "items.image",
                    "items.name", "items.category_id", "items.priority_id", "uom.uom_code",
                    "uom.uom_desc", "items.reorder_qty", "items.reorder_qty_level", "items.beginning_qty",
                    "items.status", "items.min_qty", "items.max_qty", "items.critical_level_percentage");
                // "IFNULL(cat.name, 'N/A') category", "IFNULL(prio.name, 'N/A') priority"

                $dir = $post["order"][0]["dir"];
                $cols = isset($post["columns"]) ? $post["columns"] : [];
                $order_index = $post["order"][0]["column"];
                $order = !empty($cols) ? $cols[$order_index]["data"] : "items.id";
                $draw = (isset($post['draw']) && $post['draw']) ? $post['draw'] : 0;
                $start = (isset($post["start"]) && $post["start"]) ? $post["start"] : 0;
                $limit = (isset($post["length"]) && $post["length"]) ? $post["length"] : 0;
                $searchValue = (isset($post["search"]["value"]) && $post["search"]["value"]) ? $post["search"]["value"] : "";
                $dtInventoryItems = $this->dt_model->dataTable();
                $dtInventoryItems->setTable($this->itemsTable);
                $dtInventoryItems->setTableAlias("items");

                $dtInventoryItems->setParameterFields($columns);

                $joinTable = array();
                $joinTable["table"][$this->uomTable] = "uom";
                $joinTable["fields"][] = "uom.id=items.unit";
                $joinTable["field_loc"][] = "LEFT";

                $dtInventoryItems->setJoinTable($joinTable);
                $dtInventoryItems->setWhereInField("items.id");

                $parameters = array();
                $parameters["items.status"] = 1;

                $dtInventoryItems->setWhereParameters($parameters);

                $totalData = $dtInventoryItems->dtAllPostsCount();
                $totalFiltered = $totalData;

                if (empty($searchValue)) {
                    $posts = $dtInventoryItems->dtAllPosts($limit, $start, $order, $dir);
                } else {
                    $posts = $dtInventoryItems->dtSearch($limit, $start, $searchValue, $order, $dir);
                    $totalFiltered = $dtInventoryItems->dtPostSearchCount($searchValue);
                }
                $uploads_dir = site_url("uploads/images/stocks");
                $data = array();
                if (!empty($posts)) {
                    foreach ($posts as $pst) {
                        $qty = $pst->qty;
                        $beginning_qty = $pst->beginning_qty;
                        $reorderQty = $pst->reorder_qty;

                        $isFloatQty = $this->isFloatValue($qty);
                        $isFloatBeggQty = $this->isFloatValue($beginning_qty);
                        $isFloatReorderQty = $this->isFloatValue($reorderQty);

                        $img = $pst->image ? $pst->image : "no image.png";
                        /*** $totalQty = $qty + $beginning_qty;
                         * $totalQty = (is_float($totalQty))? number_format($totalQty, 2, ".", ","): number_format(intval($totalQty), 0, "", ","); ***/

                        $totalQty = ($isFloatQty) ? number_format($qty, 2, ".", ",") : number_format(intval($qty), 0, "", ",");
                        $totalBegQty = ($isFloatBeggQty) ? number_format($pst->beginning_qty, 2, ".", ",") : number_format(intval($pst->beginning_qty), 0, "", ",");
                        $totalReorderQty = ($isFloatReorderQty) ? number_format($pst->reorder_qty, 2, ".", ",") : number_format(intval($pst->reorder_qty), 0, "", ",");
                        $getCategory = $this->crud->load(array("id" => $pst->category_id), 'category');
                        $getPriority = $this->crud->load(array("id" => $pst->priority_id), 'priority');

                        $isFloat = (is_float($qty) == true) ? "true" : "false";
                        $nestedData['id'] = $pst->id;
                        $nestedData['image'] = "<a class='image-link' href='" . $uploads_dir . '/' . $img . "' data-lightbox='" . $img . "'><img class='image' src='" . $uploads_dir . '/' . $img . "' alt='" . $img . "' width='50px' /></a>";
                        $nestedData['sku'] = $pst->sku;
                        $nestedData['name'] = $pst->name;
                        $nestedData['uom_desc'] = $pst->uom_desc;
                        $nestedData['uom_code'] = $pst->uom_code;

                        $nestedData['category'] = isset($getCategory["name"]) ? $getCategory["name"] : "N/A";
                        $nestedData['priority'] = isset($getPriority["name"]) ? $getPriority["name"] : "N/A";

                        $nestedData['qty'] = $totalQty;
                        $nestedData['reorder_qty'] = $totalReorderQty;
                        $nestedData['min_qty'] = $pst->min_qty;
                        $nestedData['max_qty'] = $pst->max_qty;
                        $nestedData['critical_level_percentage'] = $pst->critical_level_percentage;
                        $nestedData['beginning_qty'] = $totalBegQty;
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

        public function isFloatValue($value = null) {
            if ($value) {
                $splitValue = explode(".", $value);
                if (count($splitValue) == 2) {
                    $decimal = intval($splitValue[1]);
                    if ($decimal > 0) {
                        return true;
                    } else {
                        return false;
                    }
                } else {
                    return false;
                }
            } else {
                return false;
            }
        }

        function getArchivedList() {
            $post = $this->input->post();
            if ($post) {
                $columns = array("items.id", "items.sku", "items.inventory_sku", "items.qty", "items.name", "uom.uom_desc", "items.reorder_qty", "items.beginning_qty", "items.status", "items.archive_by", "items.archive_date");
                $dir = $post["order"][0]["dir"];
                $order = $columns[$post["order"][0]["column"]];
                $draw = (isset($post['draw']) && $post['draw']) ? $post['draw'] : 0;
                $start = (isset($post["start"]) && $post["start"]) ? $post["start"] : 0;
                $limit = (isset($post["length"]) && $post["length"]) ? $post["length"] : 0;
                $searchValue = (isset($post["search"]["value"]) && $post["search"]["value"]) ? $post["search"]["value"] : "";
                $dtInventoryItems = $this->dt_model->dataTable();
                $dtInventoryItems->setTable($this->itemsTable);
                $dtInventoryItems->setTableAlias("items");

                $dtInventoryItems->setParameterFields($columns);
                $dtInventoryItems->setCustomSelectFields("UCASE(CONCAT(emp.lastname,
                    CASE WHEN emp.suffix != 'N/A' AND emp.suffix !='NONE' AND emp.suffix !='' AND emp.suffix IS NOT NULL THEN CONCAT(' ', emp.suffix) ELSE ''  END, ', ',
                    emp.firstname, ' ', CASE WHEN emp.middlename != 'N/A' AND emp.middlename != 'NONE'
                    AND emp.middlename !='' AND emp.middlename IS NOT NULL THEN CONCAT(SUBSTR(emp.middlename, 1, 1), '.') ELSE '' END)) as archived_by_name");

                $joinTable = array();
                $joinTable["table"][$this->uomTable] = "uom";
                $joinTable["fields"][] = "uom.id=items.unit";
                $joinTable["field_loc"][] = "LEFT";

                $joinTable["table"][$this->employeesTable] = "emp";
                $joinTable["fields"][] = "emp.id = items.archive_by";
                $joinTable["field_loc"][] = "LEFT";

                $dtInventoryItems->setJoinTable($joinTable);
                $dtInventoryItems->setWhereInField("items.id");

                $parameters = array();
                $parameters["items.status"] = 0;

                $dtInventoryItems->setWhereParameters($parameters);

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
                        /*** $userData = $this->core_layout->getUserData($pst->archive_by);
                        $displayName = (isset($userData["display_name_1"]) && $userData["display_name_1"]) ? $userData["display_name_1"] : "---"; ***/

                        $nestedData['id'] = $pst->id;
                        $nestedData['sku'] = $pst->sku;
                        $nestedData['inventory_sku'] = $pst->inventory_sku;
                        $nestedData['name'] = $pst->name;
                        $nestedData['archived_by'] = $pst->archived_by_name;
                        $nestedData['archived_date'] = date("F d, Y h:i:s", strtotime($pst->archive_date));
                        /*** $nestedData['remarks'] = "dsf"; ***/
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

		function getNewStocks(){
			$resultarray = array();
			$data = array();
            $this->db->select("items.*, UCASE(CONCAT(emp.lastname,
                CASE WHEN emp.suffix != 'N/A' AND emp.suffix !='NONE' AND emp.suffix !='' AND emp.suffix IS NOT NULL THEN CONCAT(' ', emp.suffix) ELSE ''  END, ', ',
                emp.firstname, ' ', CASE WHEN emp.middlename != 'N/A' AND emp.middlename != 'NONE'
                AND emp.middlename !='' AND emp.middlename IS NOT NULL THEN CONCAT(SUBSTR(emp.middlename, 1, 1), '.') ELSE '' END)) as created_by_name");
			$this->db->from("items");
            $this->db->join($this->employeesTable." emp", "emp.id = items.created_by", "LEFT");
			$this->db->where("status","4");
			$query = $this->db->get();
			
			if($query->num_rows() > 0):
				foreach($query->result_array() as $_query):
					/*** $userData = $this->core_layout->getUserData($_query["created_by"]);
                    $displayName = (isset($userData["display_name_1"]) && $userData["display_name_1"]) ? $userData["display_name_1"] : "---"; ***/

					$row["id"] = $_query["id"];
					$row["sku"] = $_query["sku"];
                    $row["inventory_sku"] = $_query["inventory_sku"];
					$row["name"] = $_query["name"];
					$row["created_at"] = $_query["created_at"];
					$row["created_by"] = $_query["created_by_name"];
					$data[] = $row;
				endforeach;
			endif;

			return array(
				"data" => $data,
			);

		}

        private function checkInventoryCode($data = array()) {
            if ($data) {
                $query = $this->db->get_where($this->itemsTable, array("sku" => $data["sku"]));
				return $query->num_rows() == 0 ? true : false;
            } else {
                return false;
            }
        }

		private function checkProjectName($data = array()) {
            if ($data) {
                $query = $this->db->get_where("projects", array("name" => $data["name"]));
				return $query->num_rows() == 0 ? true : false;
            } else {
                return false;
            }
        }

        private function checkInventoryCode_oldcode($data = array()) {
            $response = array(
                'valid' => false,
                'message' => 'SKU already exist.'
            );

            if ($data) {
                $query = $this->db->get_where($this->itemsTable, array("sku" => $data["sku"]));
                if ($query->num_rows() == 0) {
                    $response = array(
                        'valid' => true,
                    );
                } else {
                    $response = array(
                        'valid' => false,
                        'message' => 'SKU already exist.'
                    );
                }
            } else {
                $response = array(
                    'valid' => false,
                    'message' => 'SKU already exist.'
                );
            }

            return $response;
        }

        function getIssuanceItems() {
            $post = $this->input->post();

            if (isset($post["daterange"])) {
                $dates = explode(" - ", $post["daterange"]);
                $start_date = date("Y-m-d", strtotime($dates[0]));
                $end_date = date("Y-m-d", strtotime($dates[1]));

                if (isset($post['contractor'])) {
                    $query = $this->db->query("SELECT issuance.work_number, issuance.id,issuance.status, 
                                                IF(issuance.approved_by != '',issuance.approved_by, 'N/A') AS approved_by,issuance.reference_no,
                                                issuance.cancel_remarks,contractors.name as contractor_name,contractors.id,issuance.issued_to,DATE_FORMAT(issuance.issued_date, '%m/%d/%y') as issued_date, 
                                                issuance_contents.item,issuance_contents.qty,UPPER(issuance_contents.purpose) AS purpose,UPPER(items.name) AS name,
                                                UPPER(items.sku) AS sku,items.id,items.unit,IF(uom.uom_code != '',uom.uom_code, 'N/A') AS uom_code, issuance.ws_no
                                                FROM ((issuance LEFT JOIN issuance_contents ON issuance.id = issuance_contents.issuance_id) 
                                                    LEFT JOIN items ON issuance_contents.item = items.id) 
                                                    LEFT JOIN uom ON items.unit = uom.id LEFT JOIN contractors ON contractors.id = issuance.issued_to 
                                                WHERE (DATE(issuance.issued_date) BETWEEN '" . $start_date . "' AND '" . $end_date . "') AND 
                                                    issuance.issued_to = " . $post['contractor']);
                } else {
                    $query = $this->db->query("SELECT issuance.work_number, issuance.id,issuance.status, 
                                               IF(issuance.approved_by != '',issuance.approved_by, 'N/A') AS approved_by, issuance.cancel_remarks, 
                                               issuance.reference_no, contractors.name as contractor_name,contractors.id,issuance.issued_to, 
                                               DATE_FORMAT(issuance.issued_date, '%m/%d/%y') as issued_date, issuance_contents.item,issuance_contents.qty, 
                                               UPPER(issuance_contents.purpose) AS purpose,UPPER(items.name) AS name, 
                                               UPPER(items.sku) AS sku,items.id,items.unit,IF(uom.uom_code != '',uom.uom_code, 'N/A') AS uom_code, issuance.ws_no
                                                FROM ((issuance LEFT JOIN issuance_contents ON issuance.id = issuance_contents.issuance_id) 
                                                    LEFT JOIN items ON issuance_contents.item = items.id) 
                                                    LEFT JOIN uom ON items.unit = uom.id LEFT JOIN contractors ON contractors.id = issuance.issued_to 
                                                    WHERE (DATE(issuance.issued_date) BETWEEN '" . $start_date . "' AND '" . $end_date . "')");
                }
                return array("data" => $query->result_array());
            } else {
                return array("data" => array());
            }
        }

        function getReceiveItems() {
            $post = $this->input->post();

            if (isset($post["daterange"])) {
                $dates = explode(" - ", $post["daterange"]);
                $start_date = date("Y-m-d", strtotime($dates[0]));
                $end_date = date("Y-m-d", strtotime($dates[1]));
                $sku = $post["sku"];

                $this->db->select("receiving.remarks, receiving.supplier, receiving.id, receiving.reference_no, 
                                   receiving.invoice_dr_no, receiving.status, DATE_FORMAT(received_date,'%m/%d/%Y') received_date, 
                                   receiving_contents.item, receiving_contents.qty, UPPER(items.name) AS name, UPPER(items.sku) as sku, 
                                   items.id,items.unit,IF(uom.uom_code != '',uom.uom_code, 'N/A') AS uom_code, receiving.po_no");
                $this->db->join("receiving_contents", "receiving.id = receiving_contents.receiving_id", "LEFT");
                $this->db->join("items", "receiving_contents.item = items.id", "LEFT");
                $this->db->join("uom", "items.unit = uom.id", "LEFT");
                $this->db->where("DATE(receiving.received_date) BETWEEN '$start_date' AND '$end_date'", NULL, FALSE);
                if (!empty($sku)) {
                    $this->db->where("items.sku", $sku);
                }

                $query = $this->db->get("receiving");
                return array("data" => $query->result_array());
            } else {
                return array("data" => array());
            }
        }

        function getInventoryData() {
            $post = $this->input->post();
            $resultset = array();
            $data = array();
            $fromDt = date("Y-m-d");
            $toDt = date("Y-m-d", strtotime("+1 day"));
            $BFreferenceDate = date("Y-m-d");

            if (isset($post["date_range"]) && $post["date_range"]) {
                $_dates = explode("-", $post["date_range"]);
                if (count($_dates) == 2) {
                    $_dates[0] = trim($_dates[0]);
                    $_dates[1] = trim($_dates[1]);
                    $fromDate = date("Y-m-d", strtotime($_dates[0]));
                    $toDate = date("Y-m-d", strtotime("+1 day", strtotime($_dates[1])));

                    $BFreferenceDate = date("Y-m-d", strtotime("-1 day", strtotime($_dates[0])));

                    $fromDt = $fromDate;
                    $toDt = $toDate;
                }

                $sqlSelect = "SELECT items.id, items.name, items.sku, items.beginning_qty, IF(uom.uom_code != '',uom.uom_code, 'N/A') AS uom_code, IFNULL((SELECT SUM(receiving_contents.qty) from receiving_contents LEFT JOIN receiving ON receiving.id = receiving_contents.receiving_id WHERE receiving_contents.item = items.id AND receiving.status = 1 AND receiving.received_date BETWEEN '{$fromDt}' AND '{$toDt}'), 0) AS inventoryIn, IFNULL((SELECT SUM(issuance_contents.qty) from issuance_contents LEFT JOIN issuance ON issuance.id = issuance_contents.issuance_id WHERE issuance_contents.item = items.id AND issuance.status = 1 AND issuance.issued_date BETWEEN '{$fromDt}' AND '{$toDt}'), 0) AS inventoryOut, (IFNULL(items.beginning_qty, 0) + IFNULL((SELECT SUM(receiving_contents.qty) from receiving_contents LEFT JOIN receiving ON receiving.id = receiving_contents.receiving_id WHERE receiving_contents.item = items.id AND receiving.status = 1 AND receiving.received_date BETWEEN '{$fromDt}' AND '{$toDt}'), 0) - IFNULL((SELECT SUM(issuance_contents.qty) from issuance_contents LEFT JOIN issuance ON issuance.id = issuance_contents.issuance_id WHERE issuance_contents.item = items.id AND issuance.status = 1 AND issuance.issued_date BETWEEN '{$fromDt}' AND '{$toDt}'), 0)) AS balance FROM items LEFT JOIN uom ON items.unit=uom.id LEFT JOIN issuance_contents ON issuance_contents.item = items.id LEFT JOIN receiving_contents ON receiving_contents.item = items.id GROUP BY items.id";

                $getStockCollection = $this->db->query($sqlSelect);
                if ($getStockCollection->num_rows() > 0) {
                    foreach ($getStockCollection->result() as $rs) {
                        $newBalance = 0;
                        $rs->balance_forwarded = is_float(floatval($this->getBalanceForwarded($fromDt, $rs->sku))) ? number_format(floatval($this->getBalanceForwarded($fromDt, $rs->sku)), 2, ".", ",") : number_format($this->getBalanceForwarded($fromDt, $rs->sku), 0, "", ",");
                        $newBalance = $this->getBalanceForwarded($fromDt, $rs->sku) + $rs->inventoryIn;
                        $newBalance = $newBalance - $rs->inventoryOut;
                        $rs->beginning_qty = is_float(floatval($rs->beginning_qty)) ? number_format(floatval($rs->beginning_qty), 2, ".", ",") : number_format($rs->beginning_qty, 0, "", ",");
                        $rs->inventoryIn = is_float(floatval($rs->inventoryIn)) ? number_format(floatval($rs->inventoryIn), 2, ".", ",") : number_format($rs->inventoryIn, 0, "", ",");
                        $rs->inventoryOut = is_float(floatval($rs->inventoryOut)) ? number_format(floatval($rs->inventoryOut), 2, ".", ",") : number_format($rs->inventoryOut, 0, "", ",");
                        //$rs->balance = is_float(floatval($rs->balance))? number_format(floatval($rs->balance), 2, ".", ","): number_format($rs->balance, 0, "", ",");
                        //$this->updateStockQty($rs->id,$newBalance);
                        $rs->balance = is_float(floatval($newBalance)) ? number_format(floatval($newBalance), 2, ".", ",") : number_format($newBalance, 0, "", ",");
                        $data[] = $rs;
                    }
                }
            }
            $resultset["data"] = $data;
            $resultset["dates"] = array("date_from" => $fromDt, "date_to" => $toDt);

            return $resultset;
        }

        function getInventoryDatarework() {
            $post = $this->input->post();
            $resultarray = array();
            $getItemCollection = $this->crud->getCollection(array("status" => 1), "items");
            if (isset($post["date_range"]) && $post["date_range"]) {
                $dates = $post["date_range"];
                if ($getItemCollection) {
                    foreach ($getItemCollection as $_getItemCollection) {
                        $data = array();
                        // $this->db->select("IF(pi_c.qty<0, SUM(abs(pi_c.qty)+count), SUM(pi_c.variance)) total");
                        $this->db->select("SUM(pi_c.variance) total");
                        $this->db->where("pi_c.item_id", $_getItemCollection["id"]);
                        $this->db->where("pi_c.variance >", 0);
                        $this->db->where("p.status", 1);
                        $this->db->join("physical_inventory p", "p.id = pi_c.pi_id", "INNER");
                        $positiveVariances = $this->db->get("physical_inventory_contents pi_c")->row("total");

                        $this->db->reset_query();

                        $this->db->select("SUM(pi_c.variance) total");
                        $this->db->where("pi_c.item_id", $_getItemCollection["id"]);
                        $this->db->where("pi_c.variance <", 0);
                        $this->db->where("p.status", 1);
                        $this->db->join("physical_inventory p", "p.id = pi_c.pi_id", "INNER");
                        $negativeVariance = $this->db->get("physical_inventory_contents pi_c")->row("total");

                        //$balance = $this->getInventoryIn($_getItemCollection["id"],$dates) - $this->getInventoryOut($_getItemCollection["id"],$dates);
                        $BFbalance = 0;
                        $Curbalance = 0;
                        $inventoryIn = $this->getInventoryIn($_getItemCollection["id"], $dates);
                        $inventoryOut = $this->getInventoryOut($_getItemCollection["id"], $dates);

                        $BFbalance = (($inventoryIn["BFin"] - $inventoryOut["BFout"]) + $_getItemCollection["beginning_qty"] + $positiveVariances) + $negativeVariance;

                        $Curbalance = $BFbalance + $inventoryIn["in"];
                        $Curbalance = $Curbalance - $inventoryOut["out"];

                        $data["id"] = $_getItemCollection["id"];
                        $data["name"] = strtoupper($_getItemCollection["name"]);
                        $data["sku"] = strtoupper($_getItemCollection["sku"]);
                        $data["inventory_sku"] = strtoupper($_getItemCollection["inventory_sku"]);
                        $data["beginning_qty"] = $_getItemCollection["beginning_qty"];
                        $data["uom_code"] = $this->getUom($_getItemCollection["unit"]);
                        $data["inventoryIn"] = number_format(floatval($inventoryIn["in"]), 2, ".", ",");
                        $data["inventoryOut"] = number_format(floatval($inventoryOut["out"]), 2, ".", ",");
                        $data["balance_forwarded"] = number_format(floatval($BFbalance), 2, ".", ",");
                        $data["balance"] = number_format(floatval($Curbalance), 2, ".", ",");

                        // $this->updateStockQty($_getItemCollection["id"], $Curbalance);

                        $resultarray[] = $data;
                    }
                }
            }

            return array("data" => $resultarray);
        }

        private function getUom($id) {
            // ============================================================
            /**
             * Orignal
             * 
             * //code start
             * $query = $this->db->query("SELECT * FROM uom WHERE id = {$id}");
             * $res = $query->row_array();
             * return ($res["uom_code"] != "") ? $res["uom_code"] : "N/A";
             * //code end
             * 
             * Error message: Trying to access array offset on value of type null
             */

            // New code start
            $code = array();

            $this->db->select('*');
            $this->db->where('id', $id);
            $query = $this->db->get('uom');
            $res = $query->result();
            
            foreach ($res as $row) : $code = $row->uom_code; endforeach;
            return ($code != "") ? $code : "N/A";
            // New code end
            // ============================================================
        }

        private function getInventoryIn($id, $dates) {
            $_dates = explode("-", $dates);
            $data = array();
            if (count($_dates) == 2) {
                $_dates[0] = trim($_dates[0]);
                $_dates[1] = trim($_dates[1]);
                $fromDate = date("Y-m-d", strtotime($_dates[0]));
                $toDate = date("Y-m-d", strtotime($_dates[1]));

                $BFreferenceDate = date("Y-m-d", strtotime("-1 day", strtotime($_dates[0])));

                $fromDt = $fromDate;
                //$toDt = $BFreferenceDate;
                $toDt = $toDate;
            }

            $query = $this->db->query("SELECT SUM(receiving_contents.qty) as inventoryin FROM receiving_contents LEFT JOIN receiving ON receiving.id = receiving_contents.receiving_id WHERE receiving.status = 1 AND (DATE(receiving.received_date) BETWEEN '{$fromDt}' AND '{$toDt}') AND receiving_contents.item = {$id} AND (receiving_contents.pi_contents_id IS NULL OR receiving_contents.pi_contents_id = 0)");

            $BFquery = $this->db->query("SELECT SUM(receiving_contents.qty) as inventoryin FROM receiving_contents LEFT JOIN receiving ON receiving.id = receiving_contents.receiving_id WHERE receiving.status = 1 AND (DATE(receiving.received_date) < '{$fromDt}') AND receiving_contents.item = {$id} AND (receiving_contents.pi_contents_id IS NULL OR receiving_contents.pi_contents_id = 0)");

            $res = $query->row_array();
            $BFres = $BFquery->row_array();
            $data["in"] = $res["inventoryin"] ? $res["inventoryin"] : 0;
            $data["BFin"] = $BFres["inventoryin"] ? $BFres["inventoryin"] : 0;

            return $data;
        }

        private function getInventoryOut($id, $dates) {
            $_dates = explode("-", $dates);
            $data = array();
            if (count($_dates) == 2) {
                $_dates[0] = trim($_dates[0]);
                $_dates[1] = trim($_dates[1]);
                $fromDate = date("Y-m-d", strtotime($_dates[0]));
                $toDate = date("Y-m-d", strtotime($_dates[1]));

                $BFreferenceDate = date("Y-m-d", strtotime("-1 day", strtotime($_dates[0])));

                $fromDt = $fromDate;
                $toDt = $toDate;
            }

            $query = $this->db->query("SELECT SUM(issuance_contents.qty) as inventoryout FROM issuance_contents LEFT JOIN issuance ON issuance.id = issuance_contents.issuance_id WHERE issuance.status = 1 AND (DATE(issuance.issued_date) BETWEEN '{$fromDt}' AND '{$toDt}') AND issuance_contents.item = {$id} AND (issuance_contents.pi_contents_id IS NULL OR issuance_contents.pi_contents_id = 0)");

            $BFquery = $this->db->query("SELECT SUM(issuance_contents.qty) as inventoryout FROM issuance_contents LEFT JOIN issuance ON issuance.id = issuance_contents.issuance_id WHERE issuance.status = 1 AND (DATE(issuance.issued_date) < '{$fromDt}') AND issuance_contents.item = {$id} AND (issuance_contents.pi_contents_id IS NULL OR issuance_contents.pi_contents_id = 0)");

            $res = $query->row_array();
            $BFres = $BFquery->row_array();
            $data["out"] = $res["inventoryout"] ? $res["inventoryout"] : 0;
            $data["BFout"] = $BFres["inventoryout"] ? $BFres["inventoryout"] : 0;

            return $data;
        }

        private function updateStockQty($id = NULL, $qty = 0) {
            $this->db->query("UPDATE items SET qty = '{$qty}' WHERE id = '{$id}'");
        }

        private function getBalanceForwarded($date = NULL, $stocksku = NULL) {
            $sqlSelect = "SELECT items.id, items.name,items.beginning_qty, items.sku, IF(uom.uom_code != '', uom.uom_code, 'N/A')  AS uom_code, Ifnull((SELECT SUM(qty) FROM receiving_contents left join receiving  ON receiving.id = receiving_contents.receiving_id WHERE  receiving_contents.item = items.id AND receiving.status = 1 AND receiving.received_date < '{$date}'), 0) AS inventoryIn, Ifnull((SELECT SUM(qty) FROM issuance_contents left join issuance ON issuance.id = issuance_contents.issuance_id WHERE  issuance_contents.item = items.id AND issuance.status = 1 AND issuance.issued_date < '{$date}'), 0)  AS inventoryOut, ( Ifnull((SELECT SUM(qty) FROM  receiving_contents left join receiving ON receiving.id = receiving_contents.receiving_id WHERE  receiving_contents.item = items.id AND receiving.status = 1 AND receiving.received_date < '{$date}'), 0) - Ifnull((SELECT SUM(qty) FROM   issuance_contents left join issuance ON issuance.id = issuance_contents.issuance_id WHERE  issuance_contents.item = items.id AND issuance.status = 1 AND issuance.issued_date < '{$date}'), 0) ) AS balance FROM items left join uom ON items.unit = uom.id left join issuance_contents ON issuance_contents.item = items.id left join receiving_contents ON receiving_contents.item = items.id WHERE items.sku = '{$stocksku}' GROUP BY items.id";

            $query = $this->db->query($sqlSelect);
            $data = $query->row_array();
            return $data["balance"] + $data["beginning_qty"];
        }

        function select2GetCurrentItems() {
            $post = $this->input->post();

            $resultset = array();
            $this->db->select("id, CONCAT(sku, ' | ', name) as text");
            $this->db->from($this->itemsTable);

            $this->db->where("beginning_qty ", 0);

            if (isset($post["term"]) && $post["term"]) {
                $this->db->group_start();
                $this->db->like("sku", $post["term"], "both");
                $this->db->or_like("name", $post["term"], "both");
                $this->db->group_end();
            }

            $query = $this->db->get();

            if ($query->num_rows() > 0) {
                $resultset["results"] = $query->result_array();
            } else {
                $resultset["results"] = array();
            }

            return $resultset;
        }

        function getSearchedItem() {
            $resultset = array();
            $post = $this->input->post();
            if ($post) {
                $query = $this->db->get_where($this->itemsTable, $post);
                if ($query->num_rows() == 1) {
                    $row = $query->row();
                    $row->current_qty = $row->reorder_qty;
                    $input = "";
                    $input .= "<div class='form-group m-form__group row'>";
                    $input .= "<input type='number' name='needed_qty[{$row->id}]' value='0' class='form-control' style='padding-top: 0; padding-bottom: 0;' />";
                    $input .= "</div>";
                    $row->needed_qty = $input;
                    $row->action = "<button class='btn btn-danger btn-sm btnRemoveRow'><i class='fa fa-trash'></i></button>";
                    $resultset["data"] = $row;
                }
            }

            return $resultset;
        }

        function getSearchedItemBq() {
            $resultset = array();
            $post = $this->input->post();
            if ($post) {
                $query = $this->db->get_where($this->itemsTable, $post);
                if ($query->num_rows() == 1) {
                    $row = $query->row();
                    $row->current_qty = $row->beginning_qty;
                    $input = "";
                    $input .= "<div class='form-group m-form__group row'>";
                    $input .= "<input type='number' id='begin_bal' min='0' name='needed_qty[{$row->id}]' value='0' class='form-control' style='padding-top: 0; padding-bottom: 0;' />";
                    $input .= "</div>";
                    $row->needed_qty = $input;
                    $row->action = "<button class='btn btn-danger btn-sm btnRemoveRow'><i class='fa fa-trash'></i></button>";
                    $resultset["data"] = $row;
                }
            }

            return $resultset;
        }

        function setReorderedItems() {
            $resultset = array();
            $post = $this->input->post();
            if (isset($post["needed_qty"]) && $post["needed_qty"]) {
                $hasUpdates = false;
                foreach ($post["needed_qty"] as $id => $value) {
                    $where = array();
                    $where["id"] = $id;

                    $data = array();
                    $data["reorder_qty"] = $value;

                    $row = $this->db->get_where($this->itemsTable, $where)->row();
                    $trailAction = "BATCH SET RE-ORDER QTY, SKU:" . $row->sku . ", NAME:" . $row->name .
                        ", PREVIOUS RE-ORDER QTY:" . $row->reorder_qty . ", RE-ORDER QTY:" . $data["reorder_qty"];
                    $this->db->reset_query();

                    $update = $this->db->update($this->itemsTable, $data, $where);
                    if ($update) {
                        $this->core_layout->saveLog($trailAction, $this->loggedUserName);
                        $hasUpdates = true;
                    }
                }

                if ($hasUpdates) {
                    $resultset["response"] = true;
                } else {
                    $resultset["response"] = false;
                }
            } else {
                $resultset["response"] = false;
            }

            return $resultset;
        }

        function setBeginningItems() {
            $resultset = array();
            $post = $this->input->post();
            if (isset($post["needed_qty"]) && $post["needed_qty"]) {
                $hasUpdates = false;
                foreach ($post["needed_qty"] as $id => $value) {
                    $where = array();
                    $where["id"] = $id;

                    $qty = 0;
                    $query = $this->db->get_where($this->itemsTable, $where);
                    $row = null;
                    if ($query->num_rows() == 1) {
                        $row = $query->row();
                        $qty = $row->qty;
                    }

                    $totalQty = floatval($qty) + floatval($value);

                    $data = array();
                    $data["qty"] = $totalQty;
                    $data["beginning_qty"] = $value;

                    $trailAction = "BATCH SET BEGINNING QTY, SKU:" . $row->sku . ", NAME:" . $row->name . ", PREVIOUS BEGINNING QTY:" . $row->beginning_qty .
                        ", BEGINNING QTY:" . $data["beginning_qty"];

                    $update = $this->db->update($this->itemsTable, $data, $where);
                    if ($update) {
                        $this->core_layout->saveLog($trailAction, $this->loggedUserName);
                        $hasUpdates = true;
                    }
                }

                if ($hasUpdates) {
                    $resultset["response"] = true;
                } else {
                    $resultset["response"] = false;
                }
            } else {
                $resultset["response"] = false;
            }

            return $resultset;
        }

        function setHistoryList() {
			$post = $this->input->post();
            $resultarray = array();

            $sort = (isset($post['sort'])) && $post['sort'] ? $post['sort'] : 'DESC';
            $date = isset($post["dates"]) && $post["dates"] ? explode(" / ",$post["dates"]) : null;
            $issuance_date = $date ? " AND issuance.issued_date BETWEEN '{$dates[0]}' AND '{$dates[1]}'" : "";
            $receiving_date = $date ? " AND receiving.received_date BETWEEN '{$dates[0]}' AND '{$dates[1]}'" : "";

            if(isset($post["dates"]) && $post["dates"]):
				$dates = explode(" / ",$post["dates"]);

				$sqlSelect = "SELECT issuance.id, issuance.reference_no, issuance.issued_date as transaction_date, issuance_contents.qty, issuance_contents.item, 
                issuance_contents.purpose, items.sku,items.name FROM issuance 
                LEFT JOIN issuance_contents ON issuance.id = issuance_contents.issuance_id 
                LEFT JOIN items ON items.id=issuance_contents.item 
                WHERE issuance_contents.item = {$post['id']} AND issuance.status = 1 AND issuance.issued_date BETWEEN '{$dates[0]}' AND '{$dates[1]}'
                UNION ALL
                SELECT receiving.id, receiving.reference_no, receiving.received_date as transaction_date, receiving_contents.qty, receiving_contents.item, 
                receiving.remarks, items.sku, items.name FROM receiving 
                LEFT JOIN receiving_contents ON receiving.id = receiving_contents.receiving_id 
                LEFT JOIN items ON items.id=receiving_contents.item 
                WHERE receiving_contents.item = {$post['id']} AND receiving.status = 1 AND receiving.received_date BETWEEN '{$dates[0]}' AND '{$dates[1]}'
                UNION ALL
                SELECT physical_inventory.id, physical_inventory.ref_no as reference_no, physical_inventory.date_confirmed as transaction_date, 
                physical_inventory_contents.variance as qty, physical_inventory_contents.item_id as item, physical_inventory_contents.moving_variance, 
                items.sku, items.name FROM physical_inventory 
                LEFT JOIN physical_inventory_contents ON physical_inventory.id = physical_inventory_contents.pi_id
                LEFT JOIN items ON items.id=physical_inventory_contents.item_id
                WHERE physical_inventory_contents.item_id = {$post['id']} AND physical_inventory.status = 1 AND physical_inventory_contents.status = 'valid'
                ORDER BY transaction_date ASC";

			else:

				$sqlSelect = "SELECT issuance.id, issuance.reference_no, issuance.issued_date as transaction_date, issuance_contents.qty, issuance_contents.item, 
                issuance_contents.purpose, items.sku,items.name FROM issuance 
                LEFT JOIN issuance_contents ON issuance.id = issuance_contents.issuance_id 
                LEFT JOIN items ON items.id=issuance_contents.item 
                WHERE issuance_contents.item = {$post['id']} AND issuance.status = 1 
                UNION ALL
                SELECT receiving.id, receiving.reference_no, receiving.received_date as transaction_date, receiving_contents.qty, receiving_contents.item, 
                receiving.remarks, items.sku, items.name FROM receiving 
                LEFT JOIN receiving_contents ON receiving.id = receiving_contents.receiving_id 
                LEFT JOIN items ON items.id=receiving_contents.item 
                WHERE receiving_contents.item = {$post['id']} AND receiving.status = 1
                UNION ALL
                SELECT physical_inventory.id, physical_inventory.ref_no as reference_no, physical_inventory.date_confirmed as transaction_date, 
                physical_inventory_contents.variance as qty, physical_inventory_contents.item_id as item, physical_inventory_contents.moving_variance, 
                items.sku, items.name FROM physical_inventory 
                LEFT JOIN physical_inventory_contents ON physical_inventory.id = physical_inventory_contents.pi_id
                LEFT JOIN items ON items.id=physical_inventory_contents.item_id
                WHERE physical_inventory_contents.item_id = {$post['id']} AND physical_inventory.status = 1 AND physical_inventory_contents.status = 'valid'
                ORDER BY transaction_date ASC";

			endif;

            $query = $this->db->query($sqlSelect);

            $rb = $this->getItemBeginBal($post['id']);
            $pupose = "";

            $indexes = array();
            if($query->num_rows() > 0){
                foreach($query->result_array() as $key => $_query){
                    $indexes[$key] = $key;
                    $data = array();
                    $string = $_query["reference_no"];

                    if($string[0] == "P"){
                        $tempQty = $_query["qty"];
                        $absQty = abs($tempQty);
                        if(floatval($tempQty) < 0){ $rb = $rb - $absQty; }
                        else{ $rb = $rb + $absQty; }
                    }else if($string[0] == "I" || $string[0] == "F"){
                        $rb = $rb - $_query["qty"];
                    }else{
                        $rb = $rb + $_query["qty"];
                    }

                    $data["running_balance"] = number_format($rb, 2);
                    $data["id"] = $_query["id"];
                    $data["transaction_date"] = $_query["transaction_date"];
                    $data["item"] = $_query["item"];
                    $data["name"] = $_query["name"];
                    $data["qty"] = $_query["qty"];
                    $data["reference_no"] = $_query["reference_no"];
                    $data["purpose"] = isset($_query["purpose"]) ? $_query["purpose"] : $_query["remarks"] ;
                    $data["in"] = $string[0] == "R" ? $_query["qty"] : "";
                    $data["out"] = $string[0] == "I" || $string[0] == "F" ? $_query["qty"] : "";
                    $data["sku"] = $_query["sku"];
                    $data["index"] = $key;
                    
					$resultarray[] = $data;
                }
            }

            if($sort == 'DESC'){
                array_multisort($indexes, SORT_DESC, $resultarray);
            }

            return array("data"=>$resultarray);
		}
        
        function setHistoryListV1() {
			$post = $this->input->post();
            $resultarray = array();

			if(isset($post["dates"]) && $post["dates"]):
				$dates = explode(" / ",$post["dates"]);

				$sqlSelect = "SELECT issuance.id, issuance.reference_no, issuance.issued_date as transaction_date, issuance_contents.qty, issuance_contents.item, 
                issuance_contents.purpose, items.sku,items.name FROM issuance 
                LEFT JOIN issuance_contents ON issuance.id = issuance_contents.issuance_id 
                LEFT JOIN items ON items.id=issuance_contents.item 
                WHERE issuance_contents.item = {$post['id']} AND issuance.status = 1 AND issuance.issued_date BETWEEN '{$dates[0]}' AND '{$dates[1]}'
                UNION ALL
                SELECT receiving.id, receiving.reference_no, receiving.received_date as transaction_date, receiving_contents.qty, receiving_contents.item, 
                receiving.remarks, items.sku, items.name FROM receiving 
                LEFT JOIN receiving_contents ON receiving.id = receiving_contents.receiving_id 
                LEFT JOIN items ON items.id=receiving_contents.item 
                WHERE receiving_contents.item = {$post['id']} AND receiving.status = 1 AND receiving.received_date BETWEEN '{$dates[0]}' AND '{$dates[1]}'
                UNION ALL
                SELECT physical_inventory.id, physical_inventory.ref_no as reference_no, physical_inventory.date_confirmed as transaction_date, 
                physical_inventory_contents.variance as qty, physical_inventory_contents.item_id as item, physical_inventory_contents.moving_variance, 
                items.sku, items.name FROM physical_inventory 
                LEFT JOIN physical_inventory_contents ON physical_inventory.id = physical_inventory_contents.pi_id 
                LEFT JOIN items ON items.id=physical_inventory_contents.item_id 
                WHERE physical_inventory_contents.item_id = {$post['id']} AND physical_inventory.status = 1 AND physical_inventory_contents.status = 'valid'
                ORDER BY transaction_date ASC";


			else:

				$sqlSelect = "SELECT issuance.id, issuance.reference_no, issuance.issued_date as transaction_date, issuance_contents.qty, issuance_contents.item, 
                issuance_contents.purpose, items.sku,items.name FROM issuance 
                LEFT JOIN issuance_contents ON issuance.id = issuance_contents.issuance_id 
                LEFT JOIN items ON items.id=issuance_contents.item 
                WHERE issuance_contents.item = {$post['id']} AND issuance.status = 1 
                UNION ALL
                SELECT receiving.id, receiving.reference_no, receiving.received_date as transaction_date, receiving_contents.qty, receiving_contents.item, 
                receiving.remarks, items.sku, items.name FROM receiving 
                LEFT JOIN receiving_contents ON receiving.id = receiving_contents.receiving_id 
                LEFT JOIN items ON items.id=receiving_contents.item 
                WHERE receiving_contents.item = {$post['id']} AND receiving.status = 1
                UNION ALL
                SELECT physical_inventory.id, physical_inventory.ref_no as reference_no, physical_inventory.date_confirmed as transaction_date, 
                physical_inventory_contents.variance as qty, physical_inventory_contents.item_id as item, physical_inventory_contents.moving_variance, 
                items.sku, items.name FROM physical_inventory 
                LEFT JOIN physical_inventory_contents ON physical_inventory.id = physical_inventory_contents.pi_id 
                LEFT JOIN items ON items.id=physical_inventory_contents.item_id 
                WHERE physical_inventory_contents.item_id = {$post['id']} AND physical_inventory.status = 1 AND physical_inventory_contents.status = 'valid'
                ORDER BY transaction_date ASC";

			endif;

            $query = $this->db->query($sqlSelect);
            
            $rb = $this->getItemBeginBal($post['id']);
			$pupose = "";
            
            $indexes = array();
			if($query->num_rows() > 0){
				foreach($query->result_array() as $key => $_query){
                    $indexes[$key] = $key;
                    $data = array();
                    $string = $_query["reference_no"];
                    if($string[0] == "P"){
                        $tempQty = $_query["qty"];
                        $absQty = abs($tempQty);
                        if(floatval($tempQty) < 0){ $rb = $rb - $absQty; }
                        else{ $rb = $rb + $absQty; }
                    }else if($string[0] == "I" || $string[0] == "F"){
						$rb = $rb - $_query["qty"];
					}else{
                        $rb = $rb + $_query["qty"];
                    }

                    $data["running_balance"] = number_format($rb, 2);
                    $data["id"] = $_query["id"];
                    $data["transaction_date"] = $_query["transaction_date"];
                    $data["item"] = $_query["item"];
                    $data["name"] = $_query["name"];
                    $data["qty"] = $_query["qty"];
                    $data["reference_no"] = $_query["reference_no"];
                    $data["purpose"] = isset($_query["purpose"]) ? $_query["purpose"] : $_query["remarks"] ;
                    $data["in"] = $string[0] == "R" ? $_query["qty"] : "";
                    $data["out"] = $string[0] == "I" || $string[0] == "F" ? $_query["qty"] : "";
                    $data["sku"] = $_query["sku"];
                    $data["index"] = $key;
                    
					$resultarray[] = $data;
					
				}
            }
            
            // array_multisort($indexes, SORT_DESC, $resultarray);
            // $tempSort = ($sort == 'DESC') ? SORT_ASC : SORT_DESC;
            array_multisort($indexes, SORT_DESC, $resultarray);
            //return $query->num_rows() > 0 ? array("data" => $query->result_array()) : array("data" => array());
            return array("data"=>$resultarray);
		}

        function getItemBeginBal($itemid = null, $sort = 'ASC'){
            $this->db->select("beginning_qty, qty");
            $this->db->from("items");
            $this->db->where("id",$itemid);
            $query = $this->db->get();
            $row = $query->row();

            $result = (isset($row->beginning_qty) && $row->beginning_qty != null) ? $row->beginning_qty : $row;
            // if($sort == 'ASC'){
            // }else{
            //     $result = (isset($row->qty) && $row->qty != null) ? $row->qty : $row;
            // }

            return $result;
		}

		function getItemBeginBalv1($itemid = null){
            $this->db->select("beginning_qty");
            $this->db->from("items");
            $this->db->where("id",$itemid);
            // $this->db->order_by('id', $sort);
            $query = $this->db->get();
            // ============================================================
            /**
             * Orignal
             * 
             * //code start
             * return $query->row_array()["beginning_qty"];
             * //code end
             * 
             * Error message: Trying to access array offset on value of type null
             */

            // New code start
            $result = (isset($query->row_array()["beginning_qty"]) && $query->row_array()["beginning_qty"] != null) ? $query->row_array()["beginning_qty"] : $query->row_array();
            return $result;
            // New code end
            // ============================================================
		}

        function updateBeginningQuantity() {
            $count = 0;
            $query = $this->db->get_where("items", array("qty" => 0, "beginning_qty >" => 0));
            if ($query->num_rows() > 0) {
                foreach ($query->result() as $rs) {
                    $begBal = $rs->beginning_qty;
                    $update = $this->db->update("items", array("qty" => $begBal), array("id" => $rs->id));
                    if ($update) {
                        $count++;
                    }
                }
            }

            return $count;
        }

        function generateStocksReport() {
            $post = $this->input->post();
            $resultarray = array();

            $this->db->select($post['selectedflds']);
            $this->db->from('items');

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

                if (isset($_query["unit"])) {
                    $uom = $this->crud->load(array("id" => $_query["unit"]), "uom");
                    $_query["unit"] = $uom["uom_code"];
                }

                if (isset($_query["category_id"])) {
                    $data = $this->crud->load(array("id" => $_query["category_id"]), "category");
                    $_query["category_id"] = isset($data) ? $data["name"] : "N/A";
                }

                if (isset($_query["priority_id"])) {
                    $data = $this->crud->load(array("id" => $_query["priority_id"]), "priority");
                    $_query["priority_id"] = isset($data) ? $data["name"] : "N/A";
                }

                $resultarray[] = $_query;
            }


            //return $resultarray;

            return array("data" => $resultarray);
        }


        function categoryList() {
            $this->db->select("id,name");
            $this->db->from("category");
            $this->db->where("status", 1);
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

        function priorityList() {
            $this->db->select("id,name");
            $this->db->from("priority");
            $this->db->where("status", 1);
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

        function uomList() {
            $this->db->select("id,uom_code");
            $this->db->from("uom");
            $query = $this->db->get();
            $data = "{";
            if ($query->num_rows() > 0) {
                foreach ($query->result_array() as $_query) {
                    $data .= $_query["id"] . ":'" . $_query['uom_code'] . "', ";
                }
            }
            $data .= "}";
            echo $data;
        }

        function restoreItem($id) {
            $session = $this->core_layout->getCurrentSession();
            $post = array();
            $post["restored_by"] = $session["emp_id"];
            $post["restored_date"] = date("Y-m-d H:i:s");
            $post["status"] = 1;
            $this->db->set($post);
            $this->db->where("id", $id);
            return $this->db->update("items");
        }

        function checkDuplicateSku($sku) {
            $this->db->where("sku", $sku);
            return $this->db->get("items")->row();
        }

		function getstocksCollection(){
			$this->db->select("*");
			$this->db->from("items");
			$this->db->where("status",1);
			$query = $this->db->get();
			return $query;
		}

		function getRunningBalance($id){
            $resultarray = array();
            
            $sqlSelect = "SELECT issuance.id, issuance.reference_no, issuance.issued_date as transaction_date, issuance_contents.qty, issuance_contents.item, 
                issuance_contents.running_balance,items.sku,items.name FROM issuance 
                LEFT JOIN issuance_contents ON issuance.id = issuance_contents.issuance_id 
                LEFT JOIN items ON items.id=issuance_contents.item 
                WHERE issuance_contents.item = {$id} AND issuance.status = 1 
                UNION ALL
                SELECT receiving.id, receiving.reference_no, receiving.received_date as transaction_date, receiving_contents.qty, receiving_contents.item, 
                receiving_contents.running_balance, items.sku, items.name FROM receiving 
                LEFT JOIN receiving_contents ON receiving.id = receiving_contents.receiving_id 
                LEFT JOIN items ON items.id=receiving_contents.item 
                WHERE receiving_contents.item = {$id} AND receiving.status = 1
                UNION ALL
                SELECT physical_inventory.id, physical_inventory.ref_no as reference_no, physical_inventory.date_confirmed as transaction_date, 
                physical_inventory_contents.variance as qty, physical_inventory_contents.item_id as item, physical_inventory_contents.moving_variance, 
                items.sku, items.name FROM physical_inventory 
                LEFT JOIN physical_inventory_contents ON physical_inventory.id = physical_inventory_contents.pi_id 
                LEFT JOIN items ON items.id=physical_inventory_contents.item_id 
                WHERE physical_inventory_contents.item_id = {$id} AND physical_inventory.status = 1 AND physical_inventory_contents.status = 'valid'
                ORDER BY transaction_date ASC";

            $query = $this->db->query($sqlSelect);
            
            $rb = $this->getItemBeginBal($id);
            
            $indexes = array();
			if($query->num_rows() > 0){
				foreach($query->result_array() as $key => $_query){
                    $indexes[$key] = $key;
                    $data = array();
                    $string = $_query["reference_no"];
                    if($string[0] == "P"){
                        $tempQty = $_query["qty"];
                        $absQty = abs($tempQty);
                        if(floatval($tempQty) < 0){ $rb = $rb - $absQty; }
                        else{ $rb = $rb + $absQty; }
                    }else if($string[0] == "I" || $string[0] == "F"){
						$rb = $rb - $_query["qty"];
					}else{
                        $rb = $rb + $_query["qty"];
                    }

                    $data["running_balance"] = $rb;
                    $data["id"] = $_query["id"];
                    $data["transaction_date"] = $_query["transaction_date"];
                    $data["item"] = $_query["item"];
                    $data["name"] = $_query["name"];
                    $data["qty"] = $_query["qty"];
                    $data["reference_no"] = $_query["reference_no"];
                    $data["sku"] = $_query["sku"];
                    $data["index"] = $key;
                    
					$resultarray[] = $data;
					
				}
            }
            
            array_multisort($indexes, SORT_DESC, $resultarray);
            //return $query->num_rows() > 0 ? array("data" => $query->result_array()) : array("data" => array());
            return array("data"=>$resultarray);
		}

		function updatecheckInBalance(){
			$stocksCollection = $this->getstocksCollection();

			if($stocksCollection->num_rows() > 0):
				foreach($stocksCollection->result_array() as $_stocksCollection):
					$runningBalance = $this->getRunningBalance($_stocksCollection['id']);
					//var_dump($runningBalance['data'][0]);
					$runBal = isset($runningBalance['data'][0]) && $runningBalance['data'][0] ? $runningBalance['data'][0]['running_balance'] : 0;
					$this->updateStockQtypublic($_stocksCollection['id'],$runBal);
				endforeach;
			endif;
		}

		public function updateStockQtypublic($id = NULL, $qty = 0) {
            $this->db->query("UPDATE items SET qty = '{$qty}' WHERE id = '{$id}'");
        }

		function getNoReOrderLevelCollection(){
			$this->db->select("*");
			$this->db->from("items");
			$this->db->where("reorder_qty_level","0");
			$this->db->or_where("reorder_qty_level","IS NULL");
			$query = $this->db->get();
	
			return $query->result_array();
		}
	
		function approveNewStock(){
			$resultarray = array();
			$session = $this->core_layout->getCurrentSession();
			$post = $this->input->post();
			$id = $post["id"];
			unset($post["id"]);
			unset($post["_csrf_token"]);
			$post["status"] = 1;
			$post["approved_by"] = $session["emp_id"];
			$post["approved_at"] = date("Y-m-d H:i:s");
			$trailAction = "APPROVED NEW STOCK";
		
			$this->db->where('id', $id);
			$query = $this->db->update('items', $post);
	
			if($query){
				$this->core_layout->saveLog($trailAction, $this->loggedUserName);
				$resultarray["status"] = TRUE;
				$resultarray["msg"] = "New Stock has been approved.";
			}else{
				$resultarray["status"] = FALSE;
				$resultarray["msg"] = "Error processing request.";
			}
	
			return $resultarray;
		}
	
		function unapproveNewStock(){
			$resultarray = array();
			$session = $this->core_layout->getCurrentSession();
			$post = $this->input->post();
			$id = $post["id"];
			unset($post["id"]);
			unset($post["_csrf_token"]);
			$post["status"] = 3;
			$post["disapproved_by"] = $session["emp_id"];
			$post["disapproved_at"] = date("Y-m-d H:i:s");
			$trailAction = "UNAPPROVED NEW STOCK";
		
			$this->db->where('id', $id);
			$query = $this->db->update('items', $post);
	
			if($query){
				$this->core_layout->saveLog($trailAction, $this->loggedUserName);
				$resultarray["status"] = TRUE;
				$resultarray["msg"] = "New Stock has been unapproved.";
			}else{
				$resultarray["status"] = FALSE;
				$resultarray["msg"] = "Error processing request.";
			}
	
			return $resultarray;
		}
	
		function getnewStockCount(){
			$this->db->select("*");
			$this->db->from("items");
			$this->db->where("status","4");
			$query = $this->db->get();
	
			return array("count"=>$query->num_rows());
		}

		function getFastMovingRange(){
			$post = $this->input->post();
			$stocksCollection = $this->getstocksCollection();
			$resultset = array();
				if($stocksCollection->num_rows() > 0):
					foreach($stocksCollection->result_array() as $_stocksCollection):
						$data = array();
						$data["stock_code"] = strtoupper($_stocksCollection["sku"]);
						$data["stock_name"] = strtoupper($_stocksCollection["name"]);
						$data["transactions"] = $this->getTransactionCount($_stocksCollection["id"], $post["daterange"]);

						$resultset[] = $data;
					endforeach;
				endif;
				return array("data"=>$resultset);
		}

		private function getTransactionCount($id = null, $date = null){
			if($date):
				$dates = explode(" - ",$date);
				$sqlSelect = "SELECT issuance.id, issuance.reference_no, issuance.issued_date as transaction_date, issuance_contents.qty, issuance_contents.item, 
                issuance_contents.purpose, items.sku,items.name FROM issuance 
                LEFT JOIN issuance_contents ON issuance.id = issuance_contents.issuance_id 
                LEFT JOIN items ON items.id=issuance_contents.item 
                WHERE issuance_contents.item = {$id} AND issuance.status = 1 AND issuance.issued_date BETWEEN '{$dates[0]}' AND '{$dates[1]}'
                UNION ALL
                SELECT receiving.id, receiving.reference_no, receiving.received_date as transaction_date, receiving_contents.qty, receiving_contents.item, 
                receiving.remarks, items.sku, items.name FROM receiving 
                LEFT JOIN receiving_contents ON receiving.id = receiving_contents.receiving_id 
                LEFT JOIN items ON items.id=receiving_contents.item 
                WHERE receiving_contents.item = {$id} AND receiving.status = 1 AND receiving.received_date BETWEEN '{$dates[0]}' AND '{$dates[1]}'
                UNION ALL
                SELECT physical_inventory.id, physical_inventory.ref_no as reference_no, physical_inventory.date_confirmed as transaction_date, 
                physical_inventory_contents.variance as qty, physical_inventory_contents.item_id as item, physical_inventory_contents.moving_variance, 
                items.sku, items.name FROM physical_inventory 
                LEFT JOIN physical_inventory_contents ON physical_inventory.id = physical_inventory_contents.pi_id 
                LEFT JOIN items ON items.id=physical_inventory_contents.item_id 
                WHERE physical_inventory_contents.item_id = {$id} AND physical_inventory.status = 1 AND physical_inventory_contents.status = 'valid'
                ORDER BY transaction_date ASC";

			else:	

				$sqlSelect = "SELECT issuance.id, issuance.reference_no, issuance.issued_date as transaction_date, issuance_contents.qty, issuance_contents.item, 
                issuance_contents.purpose, items.sku,items.name FROM issuance 
                LEFT JOIN issuance_contents ON issuance.id = issuance_contents.issuance_id 
                LEFT JOIN items ON items.id=issuance_contents.item 
                WHERE issuance_contents.item = {$id} AND issuance.status = 1 
                UNION ALL
                SELECT receiving.id, receiving.reference_no, receiving.received_date as transaction_date, receiving_contents.qty, receiving_contents.item, 
                receiving.remarks, items.sku, items.name FROM receiving 
                LEFT JOIN receiving_contents ON receiving.id = receiving_contents.receiving_id 
                LEFT JOIN items ON items.id=receiving_contents.item 
                WHERE receiving_contents.item = {$id} AND receiving.status = 1
                UNION ALL
                SELECT physical_inventory.id, physical_inventory.date_confirmed as transaction_date, physical_inventory_contents.variance as qty, physical_inventory_contents.item_id as item, 
				FROM physical_inventory 
                LEFT JOIN physical_inventory_contents ON physical_inventory.id = physical_inventory_contents.pi_id 
                LEFT JOIN items ON items.id=physical_inventory_contents.item_id 
                WHERE physical_inventory_contents.item_id = {$id} AND physical_inventory.status = 1 AND physical_inventory_contents.status = 'valid'
                ORDER BY transaction_date ASC";

				endif;
				$query = $this->db->query($sqlSelect);
				return $query->num_rows();
		}

		function getAverageInventoryRange($data = array()){
			$post = $this->input->post() ? $this->input->post() : $data;
			$stocksCollection = $this->getstocksCollection();
			$resultset = array();
				if($stocksCollection->num_rows() > 0 && $post["daterange"]):
					$dates = explode(" - ",$post["daterange"]);
					foreach($stocksCollection->result_array() as $_stocksCollection):
						$data = array();
						$beginbalance = $this->getBeginBalance($_stocksCollection["id"], $dates[0]);
						$endingbalance = $this->getEndingBalance($_stocksCollection["id"], $post["daterange"]);

						$bi = !empty($beginbalance) ? $beginbalance[0]["running_balance"] : 0;
						$ei = !empty($endingbalance) ? $endingbalance[0]["running_balance"] : 0;
						$ai = ($bi + $ei) / 2;

						$data["stock_code"] = strtoupper($_stocksCollection["sku"]);
						$data["stock_name"] = strtoupper($_stocksCollection["name"]);
						$data["average_inventory"] = $ai;
						$resultset[] = $data;
					endforeach;
				endif;

			return array("data"=>$resultset);
		}

		private function getBeginBalance($id = null, $date = null){
			$resultarray = array();
			$date = date_create($date);
			$date = date_format($date, "Y-m-d");
			$sqlSelect = "SELECT issuance.id, issuance.reference_no, issuance.issued_date as transaction_date, issuance_contents.qty, issuance_contents.item 
                FROM issuance 
                LEFT JOIN issuance_contents ON issuance.id = issuance_contents.issuance_id 
                LEFT JOIN items ON items.id=issuance_contents.item 
                WHERE issuance_contents.item = {$id} AND issuance.status = 1 AND issuance.issued_date BETWEEN '1984-01-01' AND '{$date}'
                UNION ALL
                SELECT receiving.id, receiving.reference_no, receiving.received_date as transaction_date, receiving_contents.qty, receiving_contents.item
             	FROM receiving 
                LEFT JOIN receiving_contents ON receiving.id = receiving_contents.receiving_id 
                LEFT JOIN items ON items.id=receiving_contents.item 
                WHERE receiving_contents.item = {$id} AND receiving.status = 1 AND receiving.received_date BETWEEN '1984-01-01' AND '{$date}'
                ORDER BY transaction_date ASC";

				$query = $this->db->query($sqlSelect);

				$rb = $this->getItemBeginBal($id);
            
            $indexes = array();
			if($query->num_rows() > 0){
				foreach($query->result_array() as $key => $_query){
                    $indexes[$key] = $key;
                    $data = array();
                    $string = $_query["reference_no"];
                    if($string[0] == "P"){
                        $tempQty = $_query["qty"];
                        $absQty = abs($tempQty);
                        if(floatval($tempQty) < 0){ $rb = $rb - $absQty; }
                        else{ $rb = $rb + $absQty; }
                    }else if($string[0] == "I" || $string[0] == "F"){
						$rb = $rb - $_query["qty"];
					}else{
                        $rb = $rb + $_query["qty"];
                    }

                    $data["running_balance"] = $rb;
                    $data["id"] = $_query["id"];
                    $data["transaction_date"] = $_query["transaction_date"];
                    $data["item"] = $_query["item"];
                    $data["qty"] = $_query["qty"];
                    $data["index"] = $key;
                    
					$resultarray[] = $data;
					
				}
            }
			array_multisort($indexes, SORT_DESC, $resultarray);
				return $resultarray;
		}

		private function getEndingBalance($id = null, $dates = null){
			$resultarray = array();
			$dates = explode(" - ",$dates);
			$begindate = date_format(date_create($dates[0]),"Y-m-d");
			$enddate = date_format(date_create($dates[1]),"Y-m-d");
			$sqlSelect = "SELECT issuance.id, issuance.reference_no, issuance.issued_date as transaction_date, issuance_contents.qty, issuance_contents.item
				FROM issuance 
                LEFT JOIN issuance_contents ON issuance.id = issuance_contents.issuance_id 
                LEFT JOIN items ON items.id=issuance_contents.item 
                WHERE issuance_contents.item = {$id} AND issuance.status = 1 AND issuance.issued_date BETWEEN '{$begindate}' AND '{$enddate}'
                UNION ALL
                SELECT receiving.id, receiving.reference_no, receiving.received_date as transaction_date, receiving_contents.qty, receiving_contents.item
                FROM receiving 
                LEFT JOIN receiving_contents ON receiving.id = receiving_contents.receiving_id 
                LEFT JOIN items ON items.id=receiving_contents.item 
                WHERE receiving_contents.item = {$id} AND receiving.status = 1 AND receiving.received_date BETWEEN '{$begindate}' AND '{$enddate}'
                ORDER BY transaction_date ASC";

				$query = $this->db->query($sqlSelect);

				$rb = $this->getItemBeginBal($id);
            
            $indexes = array();
			if($query->num_rows() > 0){
				foreach($query->result_array() as $key => $_query){
                    $indexes[$key] = $key;
                    $data = array();
                    $string = $_query["reference_no"];
                    if($string[0] == "P"){
                        $tempQty = $_query["qty"];
                        $absQty = abs($tempQty);
                        if(floatval($tempQty) < 0){ $rb = $rb - $absQty; }
                        else{ $rb = $rb + $absQty; }
                    }else if($string[0] == "I" || $string[0] == "F"){
						$rb = $rb - $_query["qty"];
					}else{
                        $rb = $rb + $_query["qty"];
                    }

                    $data["running_balance"] = $rb;
                    $data["id"] = $_query["id"];
                    $data["transaction_date"] = $_query["transaction_date"];
                    $data["item"] = $_query["item"];
                    $data["qty"] = $_query["qty"];
                    $data["index"] = $key;
                    
					$resultarray[] = $data;
					
				}
            }
			array_multisort($indexes, SORT_DESC, $resultarray);
				return $resultarray;
		}

		function getCancelledOrder(){
			$stocksCollection = $this->getstocksCollection();
			$resultset = array();
				if($stocksCollection->num_rows()):
					foreach($stocksCollection->result_array() as $_stocksCollection):
						$data = array();
						$data["stock_code"] = strtoupper($_stocksCollection["sku"]);
						$data["stock_name"] = strtoupper($_stocksCollection["name"]);
						$data["no_of_transaction"] = $this->getCancelledTransactionCount($_stocksCollection["id"]);
						$data["btn"] = '<button type="button" id="viewCancelledTransactions" class="m-portlet__nav-link btn m-btn--square btn-success btnView" data-toggle="modal" data-target="#modal-view_cancelled_transactions" date-id="'.$_stocksCollection["id"].'"><i class="fa fa-list"></i> View </button>';
						$resultset[] = $data;
					endforeach;
				endif;

				return array("data"=>$resultset);
		}

		private function getCancelledTransactionCount($id){
			$this->db->select("*");
			$this->db->from("issuance_contents");
			$this->db->join("issuance", "issuance.id=issuance_contents.issuance_id", "LEFT");
			$this->db->where("issuance.status",0);
			$this->db->where("issuance_contents.item",$id);
			$query = $this->db->get();
			return $query->num_rows();
		}

		function getRequestperCustomer(){
			$post = $this->input->post();
			$resultset = array();
			$contractorCollection = $this->contractors->getContractorCollection();
			if($contractorCollection->num_rows() > 0):
				foreach($contractorCollection->result_array() as $_contractorCollection):
					$data = array();
					$data["customer"] = $_contractorCollection["name"];
					$data["no_of_transaction"] = $this->getNumberofIssuance($_contractorCollection["id"], $post["daterange"]);
					$resultset[] = $data;
				endforeach;
                
			endif;

			return array("data"=>$resultset);
		}

		private function getNumberofIssuance($id = null, $date = null){
			if($id):
				if($date):
					$dates = explode(" - ",$date);
					$begindate = date_format(date_create($dates[0]),"Y-m-d");
					$enddate = date_format(date_create($dates[1]),"Y-m-d");
				else:
					$begindate = date_format(date_create("1984-01-01"),"Y-m-d");
					$enddate = date("Y-m-d");
				endif;
				$this->db->select("*");
				$this->db->from("issuance");
				$this->db->where("issued_to", $id);
				$this->db->where('issued_date >=', $begindate);
				$this->db->where('issued_date <=', $enddate);
				$query = $this->db->get();
				return $query->num_rows();
			else:
				return 0;
			endif;
		}

		public function getMinLevelCount(){
			$this->db->select("id");
			$this->db->from("items");
			// $this->db->where("qty <=","min_qty");
            $this->db->where('CAST(qty AS DECIMAL(10,2)) <= CAST(min_qty AS DECIMAL(10,2))', NULL, FALSE);
			$this->db->where("status",1);
			$query = $this->db->get();
			return $query->num_rows();
		}

		public function getCritLevelCountv1(){
			$this->db->select("id,qty,min_qty,critical_level_percentage");
			$this->db->from("items");
			$this->db->where("status",1);
			$query = $this->db->get();

			$data = array();
			if($query->num_rows() > 0):
				foreach($query->result_array() as $_query):
					$perQty = 0;
					$perQty = ($_query["critical_level_percentage"] / 100) * $_query["min_qty"];
					$data[] = $_query["qty"] > $perQty ? "crit" : "non_crit";
				endforeach;
			endif;
			$actualcount =  array_count_values($data);
			return $actualcount["crit"];
		}

        public function getCritLevelCount(){
            $data = array();

			$this->db->select("(critical_level_percentage / 100) as critical_percentage, min_qty, CAST(((critical_level_percentage / 100) * min_qty) AS DECIMAL(10, 2)) as in_critical, qty");
			$this->db->from("items");
			$this->db->where("status",1);
            $this->db->where('CAST(qty AS DECIMAL(10, 2)) <= CAST(((critical_level_percentage / 100) * min_qty) AS DECIMAL(10, 2))', NULL, FALSE);
			$query = $this->db->get();

            // if($query->num_rows() > 0){
            //     foreach($query->result() as $row){
            //         $_qty = 0;

            //         if(floatval($row->in_critical) <= floatval($row->qty)){
            //             array_push($data, $row);
            //         }
            //     }
            // }

            // $inCritical = count($data);
            // return $inCritical;
            return $query->num_rows();
		}

		public function getReorderLevelCount(){
			$this->db->select("id");
			$this->db->from("items");
            $this->db->where('CAST(qty AS DECIMAL(10,2)) <= CAST(min_qty AS DECIMAL(10,2))', NULL, FALSE);
			// $this->db->where("qty <=","reorder_qty_level");
			$this->db->where("status",1);
			$query = $this->db->get();
			return $query->num_rows();
		}

		function getProjectCollection(){
			$this->db->select("*");
			$this->db->from("projects");
			$query = $this->db->get();
			return $query->num_rows() > 0 ? array("data"=>$query->result_array()) : array("data"=>array());
		}

		function addProject(){
			$post = $this->input->post();
			$session = $this->core_layout->getCurrentSession();
			$result = array();
			if($post){
				$checksku = $this->checkProjectName($post);
                if ($checksku) {
					$post["status"] = 1;
					$post["created_by"] = $session["emp_id"];
					$insert = $this->db->insert("projects", $post);
					$this->core_layout->saveLog("New project has benn created.", $this->loggedUserName);
					if($insert){
						$result["response"] = true;
						$result["toastr_msg"] = "Project successfully saved!";
					}else{
						$result["response"] = false;
						$result["toastr_msg"] = "Error processing request!";
					}
				}else{
					$result["response"] = false;
					$result["toastr_msg"] = "Project name already exist!";
				}
			}else{
				$result["response"] = false;
				$result["toastr_msg"] = "No data found!";
			}
			return $result;
		}

		function getProjectData(){
			$resultset = array();
			$post = $this->input->post();
			if ($post) {
				$query = $this->db->get_where("projects", $post);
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

		function updateProject(){
			$resultset = array();
			$session = $this->core_layout->getCurrentSession();
			$post = $this->input->post();
			$trailAction = "updated project ";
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
				$post["updated_by"] = $session["emp_id"];
				$checksku = $this->checkProjectName($post);
                if ($checksku) {
					$update = $this->db->update("projects", $post, $where);
					if ($update) {
						$this->core_layout->saveLog($trailAction, $this->loggedUserName);
						$resultset["response"] = true;
						$resultset["toastr_msg"] = "Project data has been updated.";
					} else {
						$resultset["response"] = false;
						$resultset["toastr_msg"] = "Failed to update project data!";
					}
				}else{
					$resultset["response"] = false;
					$resultset["toastr_msg"] = "Project name already exist!";
				}
			} else {
				$resultset["response"] = false;
				$resultset["toastr_msg"] = "No data found!";
			}

			return $resultset;
		}

        function checkDuplicateInventorySku($sku) {
            $this->db->where("inventory_sku", $sku);
            return $this->db->get("items")->row();
        }
    }

	