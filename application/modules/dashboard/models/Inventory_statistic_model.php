<?php
    defined('BASEPATH') or exit('No direct script access allowed');

    class Inventory_statistic_model extends CI_Model {

        protected $scopeTable = 'scope_of_work';
        protected $subScopeTable = 'scope_of_work_sub';
        protected $itemTable = 'items';
        protected $tagTable = 'scope_of_work_tags';
        protected $issuanceContentTable = 'issuance_contents';
        protected $receivingContentTable = 'receiving_contents';

        public function __construct() {
            parent::__construct();
            $this->load->database();
			$this->load->model("inventory/items_model", "items");
        }

        function getTotalReceivingPerItem() {
          $data = array();
          $post = $this->input->post();
          $order_val = array(array("column"=>"0", "dir"=>"desc"));
          $search = (isset($post["search"]['value']) && $post["search"]['value']) ? $post["search"]['value'] : false;
          $limit = (isset($post["length"]) && $post["length"]) ? $post["length"] : 10;
          $offset = (isset($post["start"]) && $post["start"]) ? $post["start"] : 0;
          $sortBy =  (isset($post["columns"]) && $post["columns"])? $post["columns"]: 1;
          $sortOrder = (isset($post["order"]) && $post["order"]) ? $post["order"] : $order_val;
          $dateRange = array(
            'start' => (isset($post["fromDate"]) && $post["fromDate"]) ? date('Y-m-d', strtotime($post["fromDate"])) : null,
            'end' => (isset($post["toDate"]) && $post["toDate"]) ? date('Y-m-d', strtotime($post["toDate"])) : null
        );
          $rowCount = 0;
          $rowData = array();
        
          $rowData = $this->getReceivingData($limit, $offset, $sortBy, $sortOrder, $search,$dateRange);
          $rowCount = $this->get_receiving_item_count($search,$dateRange);
        
          $data["recordsTotal"] = $rowCount;
          $data["recordsFiltered"] = $rowCount;
          $data["data"] = $rowData;
          return $data;
        }
        
        private function getReceivingData($limit, $offset, $sortBy, $sortOrder, $search = null, $dateRange = null){
            $data = array();
            $filterFields = array('items.sku', 'items.name'); 
            $this->db->select("items.id, items.name, items.sku, CONCAT(FORMAT(SUM(receiving_contents.qty), 2), ' ', uom.uom_code) AS total_quantity", FALSE);
            $this->db->from('items');
            $this->db->join('receiving_contents', 'items.id = receiving_contents.item');
            $this->db->join('receiving', 'receiving.id = receiving_contents.receiving_id');
            $this->db->join('uom', 'items.unit = uom.id');
            $this->db->where('receiving.status', 1);
            if ($dateRange && $dateRange['start'] && $dateRange['end']) {
              $this->db->where('receiving.received_date >=', $dateRange['start']);
              $this->db->where('receiving.received_date <=', $dateRange['end']);
          }
          $this->db->group_by('items.id, items.name, items.sku');
        
            if ($search) {
                $this->db->group_start();
                foreach ($filterFields as $key => $field) {
                    if ($key == 0) {
                        $this->db->like($field, $search, "both");
                    } else {
                        $this->db->or_like($field, $search, "both");
                    }
                }
                $this->db->group_end();
            }
        
            if ($limit != -1) {
                $this->db->limit($limit, $offset);
            }
        
            $i = $sortOrder[0]['column'];
            $this->db->order_by($sortBy[$i]['data'], $sortOrder[0]['dir']);
        
            $query = $this->db->get();
            if ($query->num_rows() > 0) {
                $data = $query->result();
            }
            return $data;
        }
        
        private function  get_receiving_item_count($search,$dateRange){
          $filterFields = array('items.sku', 'items.name'); 
          $this->db->select("items.id, items.name, items.sku, CONCAT(FORMAT(SUM(receiving_contents.qty), 2), ' ', uom.uom_code) AS total_quantity", FALSE);
          $this->db->from('items');
          $this->db->join('receiving_contents', 'items.id = receiving_contents.item');
          $this->db->join('receiving', 'receiving.id = receiving_contents.receiving_id');
          $this->db->join('uom', 'items.unit = uom.id');
          $this->db->where('receiving.status', 1);
          if ($dateRange && $dateRange['start'] && $dateRange['end']) {
            $this->db->where('receiving.received_date >=', $dateRange['start']);
            $this->db->where('receiving.received_date <=', $dateRange['end']);
        }
        $this->db->group_by('items.id, items.name, items.sku');
          if ($search) {
            $this->db->group_start();
            foreach ($filterFields as $key => $field) {
              if ($key == 0) {
                $this->db->like($field, $search, "both");
            } else {
                $this->db->or_like($field, $search, "both");
            }
            }
            $this->db->group_end();
          }
          $query = $this->db->get();
          return $query->num_rows();
        }
        
        
        function getTotalIssuancePerItem(){
          $data = array();
          $post = $this->input->post();
          $order_val = array(array("column"=>"0", "dir"=>"desc"));
          $search = (isset($post["search"]['value']) && $post["search"]['value']) ? $post["search"]['value'] : false;
          $limit = (isset($post["length"]) && $post["length"]) ? $post["length"] : 10;
          $offset = (isset($post["start"]) && $post["start"]) ? $post["start"] : 0;
          $sortBy =  (isset($post["columns"]) && $post["columns"])? $post["columns"]: 1;
          $sortOrder = (isset($post["order"]) && $post["order"]) ? $post["order"] : $order_val;
          $dateRange = array(
            'start' => (isset($post["fromDate"]) && $post["fromDate"]) ? date('Y-m-d', strtotime($post["fromDate"])) : null,
            'end' => (isset($post["toDate"]) && $post["toDate"]) ? date('Y-m-d', strtotime($post["toDate"])) : null
        );
          $rowCount = 0;
          $rowData = array();
          $rowData = $this->getIssuanceData($limit, $offset, $sortBy, $sortOrder, $search,$dateRange);
          $rowCount = $this->get_issuance_item_count($search,$dateRange);
          $data["recordsTotal"] = $rowCount;
          $data["recordsFiltered"] = $rowCount;
          $data["data"] = $rowData;
          return $data;
        }
        
        private function getIssuanceData($limit, $offset, $sortBy, $sortOrder, $search = null,$dateRange = null){
          $data = array();
          $filterFields = array('items.sku', 'items.name');
          $this->db->select("items.id, items.name, items.sku, CONCAT(FORMAT(SUM(issuance_contents.qty), 2), ' ', uom.uom_code) AS total_quantity", FALSE);
          $this->db->from('items');
          $this->db->join('issuance_contents', 'items.id = issuance_contents.item');
          $this->db->join('issuance', 'issuance.id = issuance_contents.issuance_id');
          $this->db->join('uom', 'items.unit = uom.id');
          $this->db->where('issuance.status', 1);
          if ($dateRange && $dateRange['start'] && $dateRange['end']) {
            $this->db->where('issuance.issued_date >=', $dateRange['start']);
            $this->db->where('issuance.issued_date <=', $dateRange['end']);
        }
          $this->db->group_by('items.id, items.name, items.sku');
        
          if ($search) {
              $this->db->group_start();
              foreach ($filterFields as $key => $field) {
                  if ($key == 0) {
                      $this->db->like($field, $search, "both");
                  } else {
                      $this->db->or_like($field, $search, "both");
                  }
              }
              $this->db->group_end();
          }
        
          if ($limit != -1) {
              $this->db->limit($limit, $offset);
          }
        
          $i = $sortOrder[0]['column'];
          $this->db->order_by($sortBy[$i]['data'], $sortOrder[0]['dir']);
        
          $query = $this->db->get();
          if ($query->num_rows() > 0) {
              $data = $query->result();
          }
          return $data;
        }
        
        private function  get_issuance_item_count($search,$dateRange){
          $filterFields = array('items.sku', 'items.name');
          $this->db->select("items.id, items.name, items.sku, CONCAT(FORMAT(SUM(issuance_contents.qty), 2), ' ', uom.uom_code) AS total_quantity", FALSE);
          $this->db->from('items');
          $this->db->join('issuance_contents', 'items.id = issuance_contents.item');
          $this->db->join('issuance', 'issuance.id = issuance_contents.issuance_id');
          $this->db->join('uom', 'items.unit = uom.id');
          $this->db->where('issuance.status', 1);
          if ($dateRange && $dateRange['start'] && $dateRange['end']) {
            $this->db->where('issuance.issued_date >=', $dateRange['start']);
            $this->db->where('issuance.issued_date <=', $dateRange['end']);
        }
          $this->db->group_by('items.id, items.name, items.sku');
          if ($search) {
            $this->db->group_start();
            foreach ($filterFields as $key => $field) {
              if ($key == 0) {
                $this->db->like($field, $search, "both");
            } else {
                $this->db->or_like($field, $search, "both");
            }
            }
            $this->db->group_end();
          }
          $query = $this->db->get();
          return $query->num_rows();
        }
        



        function getInventoryStatisticsTabularRepresentation() {
            $this->db->select("items.id, items.name, items.qty current_qty, items.beginning_qty, items.min_qty");
            $this->db->where('status', 1);
            $this->db->order_by('id', 'asc');
            $this->db->limit(100, 0);

            $q = $this->db->get("items");
            $items = $q->result();

            $data = array();

            foreach ($items as $item) {
                $min_qty = $item->min_qty;
                $current_qty = $item->current_qty;
                $beginning = $item->beginning_qty;
                $total_issued_qty = $this->db
                    ->select("CAST(SUM(ic.qty) AS DECIMAL(10,2)) total_issued_qty")
                    ->join("issuance", "issuance.id = ic.issuance_id", "inner")
                    ->join("items", "items.id = ic.item", "inner")
                    ->where("issuance.`status`", 1)
                    ->where("items.id", $item->id)
                    ->group_by("items.id")
                    ->get("issuance_contents ic")
                    ->row("total_issued_qty") ?: 0; // ?: 0 return 0 if no query value

                $total_received_qty = $this->db
                    ->select("CAST(SUM(rc.qty) AS DECIMAL(10,2)) total_received_qty")
                    ->join("receiving r", "rc.receiving_id = r.id", "inner")
                    ->join("items i", "rc.item = i.id", "inner")
                    ->where("r.`status`", 1)
                    ->where("i.id", $item->id)
                    ->group_by("i.id")
                    ->get("receiving_contents rc")
                    ->row("total_received_qty") ?: 0; // ?: 0 return 0 if no query value

                $issued_beginning_current_qty_combined = $current_qty + $beginning + $total_issued_qty;

                // echo $item->name . "<br/>";
                // echo "MINIMUM QTY: " . $min_qty . "<br/>";
                // echo "TOTAL ISSUED QTY: " . $total_issued_qty . "<br/>";
                // echo "ISSUED + BEGINNIG + CURRENT QTY: " . $issued_beginning_current_qty_combined . "<br/>";
                // echo "TOTAL RECEIVED QTY: " . $total_received_qty . "<br/>";
                // echo "<br/>";

                $val = array();

                $val["category"] = $item->name . " ($current_qty)";
                $val["value1"] = ((int)$min_qty > $current_qty) ? $current_qty : $min_qty;
                $val["value2"] = 0;

                $this->db->select("DATE(r.received_date) received_date, 
                        DATEDIFF(CURDATE(), DATE(r.received_date)) elapsed_days,i.name, rc.id, 
                        rc.receiving_id, rc.item, rc.unit_price, CAST(SUM(rc.qty) AS DECIMAL(10,2)) qty");
                $this->db->join("receiving r", "rc.receiving_id = r.id", "inner");
                $this->db->join("items i", "rc.item = i.id", "inner");
                $this->db->where("r.`status`", 1);
                $this->db->where("i.id", $item->id);
                $this->db->group_by("DATE(r.received_date), i.name");
                $this->db->order_by("DATE(r.received_date) ASC, r.id ASC");
                $q = $this->db->get("receiving_contents rc");

                echo "ISSUED: <b>" . $total_issued_qty . "</b>";
                echo "<br/>";
                echo "CURRENT: <b>" . $current_qty . "</b>";
                echo "<br/>";
                echo "MIN. QTY: <b>" . $min_qty . "</b>";
                echo "<br/>";
                echo "<br/>";

                echo "<table width='100%' border='1' cellspacing='0' cellpadding='2' bordercolor='#E0E0E0'>";
                echo "    <thead>";
                echo "        <tr>";
                echo "            <th width='20%' align='center'>Date Received</th>";
                echo "            <th width='20%' align='center'>Days Old</th>";
                echo "            <th width='20%' align='center'>Name</th>";
                echo "            <th width='20%' align='center'>Qty</th>";
                echo "            <th width='20%' align='center'>Issued</th>";
                echo "        </tr>";
                echo "    </thead>";
                echo "    <tbody>";
                foreach ($q->result() as $item) {
                    echo "<tr>";
                    echo "  <td align='center'>$item->received_date</td>";
                    echo "  <td align='center'>$item->elapsed_days</td>";
                    echo "  <td align='center'>$item->name</td>";
                    echo "  <td align='center' style='font-weight: bold;'>$item->qty</td>";
                    $issued = $total_issued_qty >= $item->qty ? 0 : ($total_issued_qty < 0 ? $item->qty : $item->qty - $total_issued_qty);
                    $total_issued_qty -= $item->qty;
                    $item->issued = $issued;
                    echo "  <td align='center'>$issued</td>";
                    echo "</tr>";
                }
                echo "    </tbody>";
                echo "</table>";

                $current_arr = array_filter($q->result(), function ($item) {
                    return $item->issued >= 1;
                });

                echo "<br/>";
                echo "<br/>";
                echo "MINIMUM QTY: <b>" . $min_qty . "</b>";
                echo "<br/><br/>";
                echo "<table width='100%' border='1' cellspacing='0' cellpadding='2' bordercolor='#E0E0E0'>";
                echo "    <thead>";
                echo "        <tr>";
                echo "            <th width='20%' align='center'>Date Received</th>";
                echo "            <th width='20%' align='center'>Days Old</th>";
                echo "            <th width='20%' align='center'>Name</th>";
                echo "            <th width='20%' align='center'>Current</th>";
                echo "            <th width='20%' align='center'>Remaining</th>";
                echo "        </tr>";
                echo "    </thead>";
                echo "    <tbody>";

                foreach ($current_arr as $item) {
                    echo "<tr>";
                    echo "  <td align='center'>$item->received_date</td>";
                    echo "  <td align='center'>$item->elapsed_days</td>";
                    echo "  <td align='center'>$item->name</td>";
                    $current = $min_qty >= $item->issued ? 0 : ($min_qty < 0 ? $item->issued : $item->issued - $min_qty);
                    $min_qty -= $item->issued;
                    $item->current = $current;
                    echo "  <td align='center'>$item->issued</td>";
                    echo "  <td align='center'>$item->current</td>";
                    echo "</tr>";
                }
                echo "    </tbody>";
                echo "</table>";

                $above_mq = array_filter($current_arr, function ($item) {
                    return $item->current > 0;
                });

                $conditions = $this->db->select("min, max, order")
                    ->where("non_conditional", 0)
                    ->get("setting_inventory_graph")
                    ->result_array();

                foreach ($conditions as $condition) {
                    $order = $condition["order"] + 2;
                    $val["value" . $order] = 0;
                }

                $total = 0;
                foreach ($above_mq as $item) {
                    $order = 0;
                    $settled = 0;
                    foreach ($conditions as $condition) {
                        if ($condition["max"] > 0) {
                            if ($item->elapsed_days >= $condition["min"] && $item->elapsed_days <= $condition["max"]) {
                                $order = $condition["order"] + 2;
                                $val["value" . $order] = isset($val["value" . $order]) ? $val["value" . $order] + $item->current : $item->current;
                            } elseif ($item->elapsed_days < $condition["min"] && $settled === 0) {
                                $settled = 1;
                                $val["value2"] = isset($val["value2"]) ? $val["value2"] + $item->current : $item->current;
                            }
                        } else {
                            if ($item->elapsed_days >= $condition["min"]) {
                                $order = $condition["order"] + 2;
                                $val["value" . $order] = isset($val["value" . $order]) ? $val["value" . $order] + $item->current : $item->current;
                            } elseif ($item->elapsed_days < $condition["min"] && $settled === 0) {
                                $settled = 1;
                                $val["value2"] = isset($val["value2"]) ? $val["value2"] + $item->current : $item->current;
                            }
                        }
                    }
                }

                array_push($data, $val);
                echo "<br/><br/>";
            }

            foreach ($data as $row) {
                echo json_encode($row);
                echo "<br/><br/>";
            }
        }


        function getInventoryStatistics($offset, $size) {
            $offset -= 1;
            $search = $this->input->post('search');
            $filter = $this->input->post('filter');
            $sort = $this->input->post('sort');
            $priority = $filter["priority"];
            $category = $filter["category"];

            $this->db->select("items.id, items.sku, UCASE(items.name) name, items.qty current_qty, items.beginning_qty, items.min_qty");
            $this->db->join("priority", "priority.id = items.priority_id", "left");
            $this->db->where('items.status', 1);

            if (!empty($priority)) {
                $this->db->where("items.priority_id", $priority);
            }

            if (!empty($category)) {
                $this->db->where("items.category_id", $category);
            }

            $this->db->group_start();
            $this->db->like("items.name", $search);
            $this->db->or_like("items.sku", $search);
            $this->db->group_end();

            $this->db->limit($size, ($offset * $size));

            if (!empty($sort)) {
                foreach ($sort as $_sort) {
                    if ($_sort["field"] === "priority.name") {
                        $this->db->order_by("priority.name IS NULL, priority.name " . $_sort["order"], NULL, FALSE);
                    } else {
                        $this->db->order_by($_sort["field"], $_sort["order"]);
                    }
                }
            }

            // $this->db->order_by("items.id", "ASC");

            $q = $this->db->get("items");
            $items = $q->result();

            $qq = $this->db->last_query();

            $this->db->reset_query();

            $colors = null;

            // return $this->db->last_query();

            $data = array();

            foreach ($items as $item) {
                $min_qty = $item->min_qty;
                $current_qty = round(($item->current_qty - $item->beginning_qty), 2);
                $beginning = $item->beginning_qty;
                $total_issued_qty = $this->db
                    ->select("CAST(SUM(ic.qty) AS DECIMAL(10,2)) total_issued_qty")
                    ->join("issuance", "issuance.id = ic.issuance_id", "inner")
                    ->join("items", "items.id = ic.item", "inner")
                    ->where("issuance.`status`", 1)
                    ->where("items.id", $item->id)
                    ->group_by("items.id")
                    ->get("issuance_contents ic")
                    ->row("total_issued_qty") ?: 0; // ?: 0 return 0 if no query value

                $total_received_qty = $this->db
                    ->select("CAST(SUM(rc.qty) AS DECIMAL(10,2)) total_received_qty")
                    ->join("receiving r", "rc.receiving_id = r.id", "inner")
                    ->join("items i", "rc.item = i.id", "inner")
                    ->where("r.`status`", 1)
                    ->where("i.id", $item->id)
                    ->group_by("i.id")
                    ->get("receiving_contents rc")
                    ->row("total_received_qty") ?: 0; // ?: 0 return 0 if no query value

                $issued_beginning_current_qty_combined = $current_qty + $beginning + $total_issued_qty;

                $val = array();

                $val["sku"] = $item->sku;
                $val["item_description"] = $item->name . " ($current_qty)";
                $val["min_qty"] = $min_qty > $current_qty ? ($current_qty > 0 ? $current_qty : 0) : $min_qty;
                $val["above_min_qty"] = 0;
                $val["curr_qty"] = $current_qty;

                $this->db->select("DATE(r.received_date) received_date, 
                        DATEDIFF(CURDATE(), DATE(r.received_date)) elapsed_days,i.name, rc.id, 
                        rc.receiving_id, rc.item, rc.unit_price, CAST(SUM(rc.qty) AS DECIMAL(10,2)) qty");
                $this->db->join("receiving r", "rc.receiving_id = r.id", "inner");
                $this->db->join("items i", "rc.item = i.id", "inner");
                $this->db->where("r.`status`", 1);
                $this->db->where("i.id", $item->id);
                $this->db->group_by("DATE(r.received_date), i.name");
                $this->db->order_by("DATE(r.received_date) ASC, r.id ASC");
                $q = $this->db->get("receiving_contents rc");

                foreach ($q->result() as $item) {
                    $issued = $total_issued_qty >= $item->qty ? 0 : ($total_issued_qty < 0 ? $item->qty : $item->qty - $total_issued_qty);
                    $total_issued_qty -= $item->qty;
                    $item->issued = $issued;
                }

                $current_arr = array_filter($q->result(), function ($item) {
                    return $item->issued >= 1;
                });

                foreach ($current_arr as $item) {
                    $current = $min_qty >= $item->issued ? 0 : ($min_qty < 0 ? $item->issued : $item->issued - $min_qty);
                    $min_qty -= $item->issued;
                    $item->current = $current;
                }

                $above_mq = array_filter($current_arr, function ($item) {
                    return $item->current > 0;
                });

                $conditions = $this->db->select("min, max, order, color, description")
                    ->where("non_conditional", 0)
                    ->get("setting_inventory_graph")
                    ->result_array();

                $non_conditionals = $this->db->select("min, max, order, color, description")
                    ->where("non_conditional", 1)
                    ->order_by("order", "asc")
                    ->get("setting_inventory_graph")
                    ->result();

                $colors = array(
                    "min_qty" => $non_conditionals[0]->color,
                    "above_min_qty" => $non_conditionals[1]->color,
                );

                foreach ($conditions as $condition) {
                    /*$order = $condition["order"] + 2;
                    $val["value" . $order] = 0;
                    $colors["value" . $order] = $condition["color"];*/
                    $description = str_replace(".", "", $condition["description"]);
                    $description = strtolower(str_replace(" ", "_", $description));
                    $val[$description] = 0;
                    $colors[$description] = $condition["color"];
                }

                $total = 0;
                foreach ($above_mq as $item) {
                    $order = 0;
                    $settled = 0;
                    foreach ($conditions as $condition) {
                        $description = str_replace(".", "", $condition["description"]);
                        $description = strtolower(str_replace(" ", "_", $description));

                        $colors[$description] = $condition["color"];
                        if (((double)$condition["max"]) > 0) {
                            if ($item->elapsed_days >= ((double)$condition["min"]) && $item->elapsed_days <= ((double)$condition["max"])) {
                                $order = $condition["order"] + 2;
                                // $val["value" . $order] = isset($val["value" . $order]) ? round($val["value" . $order] + $item->current, 2) : $item->current;
                                $val[$description] = isset($val[$description]) ? round($val[$description] + $item->current, 2) : $item->current;
                            }
                        } else {
                            if ($item->elapsed_days >= ((double)$condition["min"])) {
                                $order = $condition["order"] + 2;
                                // $val["value" . $order] = isset($val["value" . $order]) ? round($val["value" . $order] + $item->current, 2) : $item->current;
                                $val[$description] = isset($val[$description]) ? round($val[$description] + $item->current, 2) : $item->current;
                            }
                        }
                    }
                }

                $total_rem_qty = array_reduce($above_mq, function ($carry, $item) {
                    return $carry += $item->qty;
                }, 0);

                $current_qty_reduction = $current_qty;

                if ($current_qty_reduction > 0) {
                    foreach ($val as $key => $value) {
                        if ($key === 'item_description' || $key === 'above_min_qty') {
                            continue;
                        } else {
                            /**
                             * Original
                             * $current_qty_reduction -= $value;
                             * 
                             * Error message: A non-numeric value encountered
                             */
                            
                             $current_qty_reduction -= ((int)$value);
                        }
                    }
                    $val["above_min_qty"] = ($current_qty_reduction < 0) ? 0 : ($current_qty_reduction);
                }


                array_push($data, $val);
            }

            $legend = $this->db->order_by("order", "ASC")->get("setting_inventory_graph")->result();

            $this->db->reset_query();

            if (!empty($priority)) {
                $this->db->where("items.priority_id", $priority);
            }
            if (!empty($category)) {
                $this->db->where("items.category_id", $category);
            }

            $this->db->join("priority", "priority.id = items.priority_id", "left");
            $total = $this->db->where("items.status", 1)
                ->group_start()
                ->like("items.name", $search)->or_like("items.sku", $search)
                ->group_end()
                ->count_all_results("items");

            $last = ceil($total / $size);
            $start = ($size * $offset) + 1;
            $end = $size * ($offset + 1);
            return array(
                "data" => $data,
                "colors" => $colors,
                "legend" => $legend,
                "total" => $total,
                "eof" => $last,
                "start" => $start,
                "end" => $end,
                // "qq" => $qq,
            );
        }

        function getNearingMinimumItems($offset, $size) {
            $min_percentage = 50;

            $offset -= 1;
            $search = $this->input->post('search');
            $filter = $this->input->post('filter');
            $sort = $this->input->post('sort');
            $priority = $filter["priority"];
            $category = $filter["category"];

            $this->db->select('items.id, items.name namex, items.qty, 
                            items.min_qty, 
                            (items.min_qty * (items.critical_level_percentage/100)) + items.min_qty nearing_min_qty_trigger');
            $this->db->where('items.status', 1);
            $this->db->where("((items.min_qty * (items.critical_level_percentage/100)) + items.min_qty) >= items.qty", NULL, FALSE);
            $this->db->where('items.min_qty >', 0);

            if (!empty($priority)) {
                $this->db->where("items.priority_id", $priority);
            }

            if (!empty($category)) {
                $this->db->where("items.category_id", $category);
            }

            if (!empty($sort)) {
                foreach ($sort as $_sort) {
                    if ($_sort["field"] === "priority.name") {
                        $this->db->order_by("priority.name IS NULL, priority.name " . $_sort["order"], NULL, FALSE);
                    } else {
                        $this->db->order_by($_sort["field"], $_sort["order"]);
                    }
                }
            }

            $this->db->join("priority", "priority.id = items.priority_id", "left");
            $this->db->group_start();
            $this->db->like("items.name", $search);
            $this->db->or_like("items.sku", $search);
            $this->db->group_end();

            $this->db->limit($size, ($offset * $size));

            $q = $this->db->get("items");
            $items = $q->result();

            $sql = $this->db->last_query();

            $this->db->reset_query();

            if (!empty($priority)) {
                $this->db->where("items.priority_id", $priority);
            }
            if (!empty($category)) {
                $this->db->where("items.category_id", $category);
            }

            $this->db->where('items.status', 1);
            $this->db->where("((items.min_qty * (items.critical_level_percentage/100)) + items.min_qty) >= items.qty", NULL, FALSE);
            $this->db->where('items.min_qty >', 0);
            $this->db->join("priority", "priority.id = items.priority_id", "left");

            $total = $this->db
                ->group_start()
                ->like("items.name", $search)->or_like("items.sku", $search)
                ->group_end()
                ->count_all_results("items");

            $last = ceil($total / $size);
            $start = ($size * $offset) + 1;
            $end = $size * ($offset + 1);

            $non_conditionals = $this->db->select("min, max, order, color")
                ->where("non_conditional", 1)
                ->order_by("order", "asc")
                ->get("setting_inventory_graph")
                ->result();

            $colors = array(
                "min_qty" => $non_conditionals[0]->color,
                "qty" => $non_conditionals[1]->color,
            );

            $legend = $this->db->where("non_conditional", 1)->get("setting_inventory_graph")->result();

            return array(
                "data" => $items,
                "colors" => $colors,
                "total" => $total,
                "eof" => $last,
                "start" => $start,
                "end" => $end,
                "legend" => $legend,
                // "sql" => $sql
            );
        }

        function getInventoryWithAndWithoutMinQtyCount() {
            $result = array();
            $this->db->where("min_qty <=", 0);
            $this->db->where("status", 1);
            $without_min_qty = $this->db->count_all_results("items");
            array_push($result, array("value" => $without_min_qty, "key" => "Without Minimum Qty."));


            $this->db->reset_query();

            $this->db->where("min_qty >", 0);
            $this->db->where("status", 1);
            $with_min_qty = $this->db->count_all_results("items");
            array_push($result, array("value" => $with_min_qty, "key" => "With Minimum Qty."));

            return $result;
        }

        function getInventoryWithAndWithoutMaxQtyCount() {
            $result = array();
            $this->db->where("max_qty <=", 0);
            $this->db->where("status", 1);
            $without_max_qty = $this->db->count_all_results("items");
            array_push($result, array("value" => $without_max_qty, "key" => "Without Maximum Qty."));


            $this->db->reset_query();

            $this->db->where("max_qty >", 0);
            $this->db->where("status", 1);
            $with_max_qty = $this->db->count_all_results("items");
            array_push($result, array("value" => $with_max_qty, "key" => "With Maximum Qty."));

            return $result;
        }

        function getInventoryWithAndWithoutReorderQtyCount() {
            $result = array();
            $this->db->group_start();
            $this->db->where("reorder_qty <=", 0);
            $this->db->or_where("reorder_qty IS NULL", NULL, FALSE);
            $this->db->group_end();

            $this->db->where("status", 1);
            $without_reorder_qty = $this->db->count_all_results("items");
            array_push($result, array("value" => $without_reorder_qty, "key" => "Without Reorder Qty."));


            $this->db->reset_query();

            $this->db->group_start();
            $this->db->where("reorder_qty >", 0);
            $this->db->where("reorder_qty IS NOT NULL", NULL, FALSE);
            $this->db->group_end();

            $this->db->where("status", 1);
            $with_reoder_qty = $this->db->count_all_results("items");
            array_push($result, array("value" => $with_reoder_qty, "key" => "With Reorder Qty."));

            return $result;
        }

        function getInventoryWithAndWithoutCriticalLevelCount() {
            $result = array();
            $this->db->where("critical_level_Percentage <=", 0);
            $this->db->where("status", 1);
            $without_critical_level = $this->db->count_all_results("items");
            array_push($result, array("value" => $without_critical_level, "key" => "Without Critical Level"));

            $this->db->reset_query();

            $this->db->where("critical_level_Percentage >", 0);
            $this->db->where("status", 1);
            $with_critical_level = $this->db->count_all_results("items");
            array_push($result, array("value" => $with_critical_level, "key" => "With Critical Level"));

            return $result;
        }

        function getInventoryItemsFormMinQtySetting($withMinQty) {
            $post = $this->input->post();
            $draw = isset($post["draw"]) ? $post["draw"] : "";
            $columns = isset($post["columns"]) ? $post["columns"] : "";
            $order = isset($post["order"]) ? $post["order"] : "";
            $start = isset($post["start"]) ? $post["start"] : "";
            $length = isset($post["length"]) ? $post["length"] : "";
            $search = isset($post["search"]) ? $post["search"] : "";
            $field = isset($post["order"]) ? $columns[$order[0]["column"]]["data"] : "";
            $sort_dir = isset($post["order"]) ? $order[0]["dir"] : "";

            $resultSet = array();

            if ((int)$withMinQty === 1) {
                $this->db->where("min_qty >", 0);
            } else {
                $this->db->where("min_qty <=", 0);
            }
            $this->db->where("status", 1);

            /*$this->db->group_start();
            $this->db->like("CONCAT(sku, name)", $search["value"], "both");
            $this->db->group_end();

            if ($length >= 0) {
                $this->db->limit($length, $start);
            }*/

            $this->db->select("UCASE(sku) sku, UCASE(name) name, min_qty");

            $this->db->order_by($field, $sort_dir);

            $resultSet["data"] = $this->db->get("items")->result();
            $resultSet["sql"] = $this->db->last_query();
            $resultSet["draw"] = $draw;
            $resultSet["recordsTotal"] = $this->getTotalInventoryItemsForMinQtySetting($withMinQty);
            $resultSet["recordsFiltered"] = $this->getTotalInventoryItemsForMinQtySetting($withMinQty);

            return $resultSet;
        }

        private function getTotalInventoryItemsForMinQtySetting($withMinQty) {
            if ((int)$withMinQty === 1) {
                $this->db->where("min_qty >", 0);
            } else {
                $this->db->where("min_qty <=", 0);
            }

            $this->db->where("status", 1);
            $this->db->select("sku, name, min_qty");

            return $this->db->count_all_results("items");
        }

        function getInventoryItemsFormMaxQtySetting($withMaxQty) {
            $post = $this->input->post();
            $draw = isset($post["draw"]) ? $post["draw"] : "";
            $columns = isset($post["columns"]) ? $post["columns"] : "";
            $order = isset($post["order"]) ? $post["order"] : "";
            $start = isset($post["start"]) ? $post["start"] : "";
            $length = isset($post["length"]) ? $post["length"] : "";
            $search = isset($post["search"]) ? $post["search"] : "";
            $field = isset($post["order"]) ? $columns[$order[0]["column"]]["data"] : "";
            $sort_dir = isset($post["order"]) ? $order[0]["dir"] : "";

            $resultSet = array();

            if ((int)$withMaxQty === 1) {
                $this->db->where("max_qty >", 0);
            } else {
                $this->db->where("max_qty <=", 0);
            }
            $this->db->where("status", 1);

            /*$this->db->group_start();
            $this->db->like("CONCAT(sku, name)", $search["value"], "both");
            $this->db->group_end();

            if ($length >= 0) {
                $this->db->limit($length, $start);
            }*/

            $this->db->select("UCASE(sku) sku, UCASE(name) name, max_qty");

            $this->db->order_by($field, $sort_dir);

            $resultSet["data"] = $this->db->get("items")->result();
            $resultSet["sql"] = $this->db->last_query();
            $resultSet["draw"] = $draw;
            $resultSet["recordsTotal"] = $this->getTotalInventoryItemsForMaxQtySetting($withMaxQty);
            $resultSet["recordsFiltered"] = $this->getTotalInventoryItemsForMaxQtySetting($withMaxQty);

            return $resultSet;
        }

        private function getTotalInventoryItemsForMaxQtySetting($withMinQty) {
            if ((int)$withMinQty === 1) {
                $this->db->where("max_qty >", 0);
            } else {
                $this->db->where("max_qty <=", 0);
            }

            $this->db->where("status", 1);
            $this->db->select("sku, name, min_qty");

            return $this->db->count_all_results("items");
        }

        function getInventoryItemsFormReorderQtySetting($withReorderQty) {
            $post = $this->input->post();
            $draw = isset($post["draw"]) ? $post["draw"] : "";
            $columns = isset($post["columns"]) ? $post["columns"] : "";
            $order = isset($post["order"]) ? $post["order"] : "";
            $start = isset($post["start"]) ? $post["start"] : "";
            $length = isset($post["length"]) ? $post["length"] : "";
            $search = isset($post["search"]) ? $post["search"] : "";
            $field = isset($post["order"]) ? $columns[$order[0]["column"]]["data"] : "";
            $sort_dir = isset($post["order"]) ? $order[0]["dir"] : "";

            $resultSet = array();

            if ((int)$withReorderQty === 1) {
                $this->db->group_start();
                $this->db->where("reorder_qty >", 0);
                $this->db->where("reorder_qty IS NOT NULL", NULL, FALSE);
                $this->db->group_end();
            } else {
                $this->db->group_start();
                $this->db->where("reorder_qty <=", 0);
                $this->db->or_where("reorder_qty IS NULL", NULL, FALSE);
                $this->db->group_end();
            }

            $this->db->where("status", 1);
            /*$this->db->group_start();
            $this->db->like("CONCAT(sku, name)", $search["value"], "both");
            $this->db->group_end();

            if ($length >= 0) {
                $this->db->limit($length, $start);
            }*/

            $this->db->select("UCASE(sku) sku, UCASE(name) name, reorder_qty");

            $this->db->order_by($field, $sort_dir);

            $resultSet["data"] = $this->db->get("items")->result();
            $resultSet["sql"] = $this->db->last_query();
            $resultSet["draw"] = $draw;
            $resultSet["recordsTotal"] = $this->getTotalInventoryItemsForReorderQtySetting($withReorderQty);
            $resultSet["recordsFiltered"] = $this->getTotalInventoryItemsForReorderQtySetting($withReorderQty);

            return $resultSet;
        }

        private function getTotalInventoryItemsForReorderQtySetting($withReorderQty) {
            if ((int)$withReorderQty === 1) {
                $this->db->group_start();
                $this->db->where("reorder_qty >", 0);
                $this->db->where("reorder_qty IS NOT NULL", NULL, FALSE);
                $this->db->group_end();
            } else {
                $this->db->group_start();
                $this->db->where("reorder_qty <=", 0);
                $this->db->or_where("reorder_qty IS NULL", NULL, FALSE);
                $this->db->group_end();
            }

            $this->db->where("status", 1);
            return $this->db->count_all_results("items");
        }

        function getInventoryItemsFormCriticalLevelPercentageSetting($withCriticalLevelPercentage) {
            $post = $this->input->post();
            $draw = isset($post["draw"]) ? $post["draw"] : "";
            $columns = isset($post["columns"]) ? $post["columns"] : "";
            $order = isset($post["order"]) ? $post["order"] : "";
            $start = isset($post["start"]) ? $post["start"] : "";
            $length = isset($post["length"]) ? $post["length"] : "";
            $search = isset($post["search"]) ? $post["search"] : "";
            $field = isset($post["order"]) ? $columns[$order[0]["column"]]["data"] : "";
            $sort_dir = isset($post["order"]) ? $order[0]["dir"] : "";

            $resultSet = array();

            if ((int)$withCriticalLevelPercentage === 1) {
                $this->db->where("critical_level_percentage >", 0);
            } else {
                $this->db->where("critical_level_percentage <=", 0);
            }

            $this->db->where("status", 1);
            /*$this->db->group_start();
            $this->db->like("CONCAT(sku, name)", $search["value"], "both");
            $this->db->group_end();

            if ($length >= 0) {
                $this->db->limit($length, $start);
            }*/

            $this->db->select("UCASE(sku) sku, UCASE(name) name, reorder_qty");

            $this->db->order_by($field, $sort_dir);

            $resultSet["data"] = $this->db->get("items")->result();
            $resultSet["sql"] = $this->db->last_query();
            $resultSet["draw"] = $draw;
            $resultSet["recordsTotal"] = $this->getTotalInventoryItemsCriticalLevelPercentageSetting($withCriticalLevelPercentage);
            $resultSet["recordsFiltered"] = $this->getTotalInventoryItemsCriticalLevelPercentageSetting($withCriticalLevelPercentage);

            return $resultSet;
        }

        private function getTotalInventoryItemsCriticalLevelPercentageSetting($withCriticalLevelPercentage) {
            if ((int)$withCriticalLevelPercentage === 1) {
                $this->db->where("critical_level_percentage >", 0);
            } else {
                $this->db->where("critical_level_percentage <=", 0);
            }

            $this->db->where("status", 1);
            $this->db->select("sku, name, min_qty");

            return $this->db->count_all_results("items");
        }

        function getInventoryItemsForStockStorageLife($export) {
            $_search = $this->input->post('search');
            $initial_search = $this->input->post('initial_search');
            $search = $_search["value"];
            $filter = $this->input->post('filter');
            $sort = $this->input->post('sort');
            $priority = $filter["priority"];
            $category = $filter["category"];
            $start = $this->input->post("start");
            $length = $this->input->post("length");

            $this->db->select("items.id, items.sku, items.name, items.qty current_qty, items.beginning_qty, items.min_qty");
            $this->db->join("priority", "priority.id = items.priority_id", "left");
            $this->db->where('items.status', 1);

            if (!empty($priority)) {
                $this->db->where("items.priority_id", $priority);
            }

            if (!empty($category)) {
                $this->db->where("items.category_id", $category);
            }

            if (!(empty($initial_search)) && empty($search)) {
                $this->db->group_start();
                $this->db->like("items.name", $initial_search);
                $this->db->or_like("items.sku", $initial_search);
                $this->db->group_end();
            } else {
                $this->db->group_start();
                $this->db->like("items.name", $search);
                $this->db->or_like("items.sku", $search);
                $this->db->group_end();

                $this->db->group_start();
                $this->db->like("items.name", $initial_search);
                $this->db->or_like("items.sku", $initial_search);
                $this->db->group_end();
            }


            if (!empty($sort)) {
                foreach ($sort as $_sort) {
                    if ($_sort["field"] === "priority.name") {
                        $this->db->order_by("priority.name IS NULL, priority.name " . $_sort["order"], NULL, FALSE);
                    } else {
                        $this->db->order_by($_sort["field"], $_sort["order"]);
                    }
                }
            }

            if (intval($export) === 0) {
                if ($length >= 0) {
                    $this->db->limit($length, $start);
                }
            }

            $q = $this->db->get("items");
            $items = $q->result();

            $qq = $this->db->last_query();

            $this->db->reset_query();

            $colors = null;

            // return $this->db->last_query();

            $data = array();
            $columns = array();

            foreach ($items as $item) {
                $min_qty = $item->min_qty;
                $current_qty = round(($item->current_qty - $item->beginning_qty), 2);
                $beginning = $item->beginning_qty;
                $total_issued_qty = $this->db
                    ->select("CAST(SUM(ic.qty) AS DECIMAL(10,2)) total_issued_qty")
                    ->join("issuance", "issuance.id = ic.issuance_id", "inner")
                    ->join("items", "items.id = ic.item", "inner")
                    ->where("issuance.`status`", 1)
                    ->where("items.id", $item->id)
                    ->group_by("items.id")
                    ->get("issuance_contents ic")
                    ->row("total_issued_qty") ?: 0; // ?: 0 return 0 if no query value

                $total_received_qty = $this->db
                    ->select("CAST(SUM(rc.qty) AS DECIMAL(10,2)) total_received_qty")
                    ->join("receiving r", "rc.receiving_id = r.id", "inner")
                    ->join("items i", "rc.item = i.id", "inner")
                    ->where("r.`status`", 1)
                    ->where("i.id", $item->id)
                    ->group_by("i.id")
                    ->get("receiving_contents rc")
                    ->row("total_received_qty") ?: 0; // ?: 0 return 0 if no query value

                $issued_beginning_current_qty_combined = $current_qty + $beginning + $total_issued_qty;

                $val = array();

                $val["sku"] = strtoupper($item->sku);
                $val["item_description"] = strtoupper($item->name); // . " ($current_qty)";
                $val["curr_qty"] = $current_qty;
                $val["min_qty"] = $min_qty;
                $val["above_min_qty"] = 0;

                $this->db->select("DATE(r.received_date) received_date, 
                        DATEDIFF(CURDATE(), DATE(r.received_date)) elapsed_days,i.name, rc.id, 
                        rc.receiving_id, rc.item, rc.unit_price, CAST(SUM(rc.qty) AS DECIMAL(10,2)) qty");
                $this->db->join("receiving r", "rc.receiving_id = r.id", "inner");
                $this->db->join("items i", "rc.item = i.id", "inner");
                $this->db->where("r.`status`", 1);
                $this->db->where("i.id", $item->id);
                $this->db->group_by("DATE(r.received_date), i.name");
                $this->db->order_by("DATE(r.received_date) ASC, r.id ASC");
                $q = $this->db->get("receiving_contents rc");

                foreach ($q->result() as $item) {
                    $issued = $total_issued_qty >= $item->qty ? 0 : ($total_issued_qty < 0 ? $item->qty : $item->qty - $total_issued_qty);
                    $total_issued_qty -= $item->qty;
                    $item->issued = $issued;
                }

                $current_arr = array_filter($q->result(), function ($item) {
                    return $item->issued >= 1;
                });

                foreach ($current_arr as $item) {
                    $current = $min_qty >= $item->issued ? 0 : ($min_qty < 0 ? $item->issued : $item->issued - $min_qty);
                    $min_qty -= $item->issued;
                    $item->current = $current;
                }

                $above_mq = array_filter($current_arr, function ($item) {
                    return $item->current > 0;
                });

                $conditions = $this->db->select("min, max, order, color, description")
                    ->where("non_conditional", 0)
                    ->get("setting_inventory_graph")
                    ->result_array();

                $non_conditionals = $this->db->select("min, max, order, color, description")
                    ->where("non_conditional", 1)
                    ->order_by("order", "asc")
                    ->get("setting_inventory_graph")
                    ->result();

                foreach ($conditions as $condition) {
                    $description = str_replace(".", "", $condition["description"]);
                    $description = strtolower(str_replace(" ", "_", $description));
                    $val[$description] = 0;
                }

                $total = 0;
                foreach ($above_mq as $item) {
                    $order = 0;
                    $settled = 0;
                    foreach ($conditions as $condition) {
                        $description = str_replace(".", "", $condition["description"]);
                        $description = strtolower(str_replace(" ", "_", $description));

                        if (((double)$condition["max"]) > 0) {
                            if ($item->elapsed_days >= ((double)$condition["min"])
                                && $item->elapsed_days <= ((double)$condition["max"])) {
                                $val[$description] = isset($val[$description]) ? round($val[$description] + $item->current, 2) : $item->current;
                            }
                        } else {
                            if ($item->elapsed_days >= ((double)$condition["min"])) {
                                $val[$description] = isset($val[$description]) ? round($val[$description] + $item->current, 2) : $item->current;
                            }
                        }
                    }
                }

                $total_rem_qty = array_reduce($above_mq, function ($carry, $item) {
                    return $carry += $item->qty;
                }, 0);

                $current_qty_reduction = $current_qty;

                if ($current_qty_reduction > 0) {
                    foreach ($val as $key => $value) {
                        if ($key === 'item_description'
                            || $key === 'above_min_qty'
                            || $key === 'curr_qty'
                            || $key === 'sku') {
                            continue;
                        } else {
                            if ($key === 'min_qty') {
                                $current_qty_reduction -= ($min_qty > $current_qty ? $current_qty : $value);
                            } else {
                                $current_qty_reduction -= $value;
                            }
                        }
                    }
                    $val["above_min_qty"] = ($current_qty_reduction < 0) ? 0 : ($current_qty_reduction);
                }

                foreach ($val as $key => $value) {
                    if (is_numeric($value)) {
                        $val[$key] = $this->_number_format($value, 2);
                    }
                }

                array_push($data, $val);
            }

            $this->db->reset_query();

            return array(
                "data" => $data,
                "recordsTotal" => $this->getTotalInventoryItemsForStockStorageLife($priority, $category, $search, $initial_search, $sort),
                "recordsFiltered" => $this->getTotalInventoryItemsForStockStorageLife($priority, $category, $search, $initial_search, $sort),
            );
        }

        private function getTotalInventoryItemsForStockStorageLife($priority, $category, $search, $initial_search, $sort) {
            $this->db->select("items.id, items.sku, items.name, items.qty current_qty, items.beginning_qty, items.min_qty");
            $this->db->join("priority", "priority.id = items.priority_id", "left");
            $this->db->where('items.status', 1);

            if (!empty($priority)) {
                $this->db->where("items.priority_id", $priority);
            }

            if (!empty($category)) {
                $this->db->where("items.category_id", $category);
            }

            if (!(empty($initial_search)) && empty($search)) {
                $this->db->group_start();
                $this->db->like("items.name", $initial_search);
                $this->db->or_like("items.sku", $initial_search);
                $this->db->group_end();
            } else {
                $this->db->group_start();
                $this->db->like("items.name", $search);
                $this->db->or_like("items.sku", $search);
                $this->db->group_end();

                $this->db->group_start();
                $this->db->like("items.name", $initial_search);
                $this->db->or_like("items.sku", $initial_search);
                $this->db->group_end();
            }

            if (!empty($sort)) {
                foreach ($sort as $_sort) {
                    if ($_sort["field"] === "priority.name") {
                        $this->db->order_by("priority.name IS NULL, priority.name " . $_sort["order"], NULL, FALSE);
                    } else {
                        $this->db->order_by($_sort["field"], $_sort["order"]);
                    }
                }
            }

            return $this->db->count_all_results("items");
        }

        function getInventoryItemsHeaderForStockStorageLife() {
            $headers = array(
                array("data" => "sku", "name" => "sku"),
                array("data" => "item_description", "name" => "item description"),
                array("data" => "curr_qty", "name" => "curr. qty."),
            );
            $settings = $this->db->select("description")->get("setting_inventory_graph")->result();
            foreach ($settings as $setting) {
                $description = str_replace(".", "", $setting->description);
                $description = strtolower(str_replace(" ", "_", $description));
                array_push($headers, array("data" => $description, "name" => $setting->description));
            }

            foreach ($headers as $i => $value) {
                $headers[$i]["name"] = strtoupper($value["name"]);
            }

            return $headers;
        }

        function getInventoryItemsForNearingMinQty($export = 0) {
            $_search = $this->input->post('search');
            $initial_search = $this->input->post('initial_search');
            $search = $_search["value"];
            $filter = $this->input->post('filter');
            $sort = $this->input->post('sort');
            $priority = $filter["priority"];
            $category = $filter["category"];

            $start = $this->input->post("start");
            $length = $this->input->post("length");

            $this->db->select('items.id, UCASE(items.sku) sku, UCASE(items.name) name, items.qty, 
                            items.min_qty, 
                            (items.min_qty * (items.critical_level_percentage/100)) + items.min_qty nearing_min_qty_trigger');
            $this->db->where('items.status', 1);
            $this->db->where("((items.min_qty * (items.critical_level_percentage/100)) + items.min_qty) >= items.qty", NULL, FALSE);
            $this->db->where('items.min_qty >', 0);

            if (!empty($priority)) {
                $this->db->where("items.priority_id", $priority);
            }

            if (!empty($category)) {
                $this->db->where("items.category_id", $category);
            }

            if (!empty($sort)) {
                foreach ($sort as $_sort) {
                    if ($_sort["field"] === "priority.name") {
                        $this->db->order_by("priority.name IS NULL, priority.name " . $_sort["order"], NULL, FALSE);
                    } else {
                        $this->db->order_by($_sort["field"], $_sort["order"]);
                    }
                }
            }

            $this->db->join("priority", "priority.id = items.priority_id", "left");

            if (!(empty($initial_search)) && empty($search)) {
                $this->db->group_start();
                $this->db->like("items.name", $initial_search);
                $this->db->or_like("items.sku", $initial_search);
                $this->db->group_end();
            } else {
                $this->db->group_start();
                $this->db->like("items.name", $search);
                $this->db->or_like("items.sku", $search);
                $this->db->group_end();

                $this->db->group_start();
                $this->db->like("items.name", $initial_search);
                $this->db->or_like("items.sku", $initial_search);
                $this->db->group_end();
            }

            if (intval($export) === 0) {
                if ($length >= 0) {
                    $this->db->limit($length, $start);
                }
            }

            $q = $this->db->get("items");
            $items = $q->result();

            return array(
                "data" => $items,
                "recordsFiltered" => $this->getTotalInventoryItemsForNearingMinQty($priority, $sort, $initial_search, $search),
                "recordsTotal" => $this->getTotalInventoryItemsForNearingMinQty($priority, $sort, $initial_search, $search),
            );
        }

        private function getTotalInventoryItemsForNearingMinQty($priority, $sort, $initial_search, $search) {
            $this->db->select('items.id, items.sku, items.name, items.qty, 
                            items.min_qty, 
                            (items.min_qty * (items.critical_level_percentage/100)) + items.min_qty nearing_min_qty_trigger');
            $this->db->where('items.status', 1);
            $this->db->where("((items.min_qty * (items.critical_level_percentage/100)) + items.min_qty) >= items.qty", NULL, FALSE);
            $this->db->where('items.min_qty >', 0);

            if (!empty($priority)) {
                $this->db->where("items.priority_id", $priority);
            }

            if (!empty($category)) {
                $this->db->where("items.category_id", $category);
            }

            if (!empty($sort)) {
                foreach ($sort as $_sort) {
                    if ($_sort["field"] === "priority.name") {
                        $this->db->order_by("priority.name IS NULL, priority.name " . $_sort["order"], NULL, FALSE);
                    } else {
                        $this->db->order_by($_sort["field"], $_sort["order"]);
                    }
                }
            }

            $this->db->join("priority", "priority.id = items.priority_id", "left");

            if (!(empty($initial_search)) && empty($search)) {
                $this->db->group_start();
                $this->db->like("items.name", $initial_search);
                $this->db->or_like("items.sku", $initial_search);
                $this->db->group_end();
            } else {
                $this->db->group_start();
                $this->db->like("items.name", $search);
                $this->db->or_like("items.sku", $search);
                $this->db->group_end();

                $this->db->group_start();
                $this->db->like("items.name", $initial_search);
                $this->db->or_like("items.sku", $initial_search);
                $this->db->group_end();
            }

            return $this->db->count_all_results("items");
        }

        private function _number_format($number, $decimal) {
            return number_format($number, $decimal, '.', ',');
        }

        function getColorSetting(array $nonConditional) {
            $this->db->where_in("non_conditional", $nonConditional);
            $data = $this->db->get("setting_inventory_graph")->result();
            return $data;
        }

		function getItemBeginBal($itemid = null){
            $this->db->select("beginning_qty");
            $this->db->from("items");
            $this->db->where("id",$itemid);
            $query = $this->db->get();
			return $query->row_array()["beginning_qty"];
		}

		function getAverageInventoryGraph(){
			$result = array();
			for ($m=1; $m<=12; $m++) {
				$data = array();
				$date_start = date("m/d/Y", mktime(0, 0, 0, $m, 1));
				$date_end = date("m/d/Y", mktime(0, 0, 0, $m, 0));
				$daterange =  date('m/d/Y',strtotime($date_start.' -1 year')). " - " .date('m/d/Y',strtotime($date_end.' -1 year'));
				$data["date"] = $date_end;
				$sum = 0;
				$aveData = $this->items->getAverageInventoryRange(array('daterange'=>$daterange));
				foreach ($aveData['data'] as $_aveData) {
					$sum += $_aveData['average_inventory'];
				}
				$data["value"] = $sum;
				$result[] = $data;
				
			}

			return $result;
		}

		function getCancelledTransactions(){
			$result = array();
			for ($m=1; $m<=12; $m++) {
				$data = array();
				$date_start = date("m/d/Y", mktime(0, 0, 0, $m, 1));
				$date_end = date("m/d/Y", mktime(0, 0, 0, $m, 0));
				$daterange =  date('m/d/Y',strtotime($date_start.' -1 year')). " - " .date('m/d/Y',strtotime($date_end.' -1 year'));

				$data["date"] = $date_end;
				$data["cancelledIssuance"] = $this->getIssuanceTransactionCount($daterange, "cancelled");
				$data["cancelledReceiving"] = $this->getReceivingTransactionCount($daterange, "cancelled");
				$result[] = $data;
			}

			return $result;
		}

		function getActiveTransactions(){
			$result = array();
			for ($m=1; $m<=12; $m++) {
				$data = array();
				$date_start = date("m/d/Y", mktime(0, 0, 0, $m, 1));
				$date_end = date("F", mktime(0, 0, 0, $m, 0));
				$daterange =  date('m/d/Y',strtotime($date_start.' -1 year')). " - " .date('m/d/Y',strtotime($date_end.' -1 year'));

				$data["category"] = $date_end;
				$data["issuance"] = $this->getIssuanceTransactionCount($daterange, "active");
				$data["receiving"] = $this->getReceivingTransactionCount($daterange, "active");
				$result[] = $data;
			}

			return $result;
		}

        private function getIssuanceTransactionCount($daterange = null, $status = null){
			$dates = explode(" - ", $daterange);
			$start_date = date_format(date_create($dates[0]),"Y-m-d");
			$end_date = date_format(date_create($dates[1]),"Y-m-d");

			$this->db->select("id,status");
			$this->db->from("issuance");
			$this->db->where('cancelled_at >=', $start_date);
			$this->db->where('cancelled_at <=', $end_date);
			if($status === "cancelled"):
				$this->db->where("status", 0);
				$this->db->where("status", 2);
			else:
				$this->db->where("status", 1);
			endif;

			$query = $this->db->get();
			return $query->num_rows();
		}

		private function getReceivingTransactionCount($daterange = null, $status = null){
			$dates = explode(" - ", $daterange);
			$start_date = date_format(date_create($dates[0]),"Y-m-d");
			$end_date = date_format(date_create($dates[1]),"Y-m-d");

			$this->db->select("id,status");
			$this->db->from("receiving");
			$this->db->where('cancelled_at >=', $start_date);
			$this->db->where('cancelled_at <=', $end_date);
			if($status === "cancelled"):
				$this->db->where("status", 0);
				$this->db->where("status", 2);
			else:
				$this->db->where("status", 1);
			endif;

			$query = $this->db->get();
			return $query->num_rows();
		}

        public function getScopeofWork(){
            $result = array();
            $arrData = array();
            $get = $this->input->get();
            $itemId = isset($get['items']) && $get['items'] ? $get['items'] : null;
            $subScopeIds = isset($get['items']) && $get['items'] ? $this->getSubScopeByItems($get['items']) : array();
            $tag = isset($get['tag']) && $get['tag'] ? $get['tag'] : null;
            $tagIds = isset($get['tag']) && $get['tag'] ? $this->getScopeByTags($get['tag']) : array();

            $this->db->select("a.id as sub_scope_id, CONCAT(b.code, ' | ', b.description) as scope, b.id as scope_id, CONCAT(a.code, ' | ', a.description) as sub_scope, item_limit_meta");
            $this->db->from($this->subScopeTable.' as a');
            $this->db->join($this->scopeTable.' as b', 'b.id = a.parent_id', 'LEFT');

            if(isset($get['sub_scope']) && $get['sub_scope']){
                $this->db->where('a.id', $post['sub_scope']);
            }

            if(isset($get['scope']) && $get['scope']){
                $this->db->where('b.id', $post['scope']);
            }

            if ($itemId){
                if (count($subScopeIds) > 0) {
                    $this->db->where_in('a.id', $subScopeIds);
                }
            }

            if ($tag) {
                if (count($tagIds) > 0) {
                    $this->db->where_in('b.id', $tagIds);
                } else {
                    $this->db->where('b.id', 0);
                }
            }

            $this->db->group_by('a.id');
            $this->db->order_by('b.code', 'ASC');
            $query = $this->db->get();

            if ($query->num_rows() > 0) {
                foreach ($query->result() as $key => $rs) {
                    $meta = @unserialize($rs->item_limit_meta);

                    foreach($meta as $k => $v){
                        $_item = $this->db->select('id, CONCAT(sku, " | ", name) as text')->get_where($this->itemTable, array('id' => $v['item']))->row();
                        $_total = $this->db->select('IFNULL(SUM(qty), 0) as total')->get_where($this->issuanceContentTable, array('scope_id' => $rs->scope_id, 'sub_scope_id' => $rs->sub_scope_id, 'item' => $v['item']))->row();
                        $_total_received = $this->db->select('IFNULL(SUM(qty), 0) as total')->get_where($this->receivingContentTable, array('item' => $v['item']))->row();

                        $total_remaining = $v['limit'] - $_total->total;
                        $num = $this->getPercentage($total_remaining, $v['limit'], $_total->total);
                        $total_percentage = round($num, 2);

                        $v['item'] = $_item->id;
                        $v['text'] = strtoupper($_item->text);
                        $v['scope'] = strtoupper($rs->scope);
                        $v['sub_scope'] = strtoupper($rs->sub_scope);
                        $v['total_issued'] = $_total->total ?? 0;
                        $v['overall_total'] = $total_percentage;
                        $v['chartText'] = $v['sub_scope']. ' - '.$v['text'];
                        $v['limit'] = $v['limit'];
                        $v['total_received'] = $_total_received->total ?? 0;
                        $v['total_received_issued'] = $this->getPercentageReceivingIssuance($_total->total,  $_total_received->total);

                        if ($itemId) {
                            if (intval($v['item']) == intval($itemId)) {
                                $arrData[$k] = $v;
                            }
                        } else {
                            $arrData[$k] = $v;
                        }
                    }
                    
                    foreach ($arrData as $k => $v) {
                        $result[] = $v;
                    }
                }
            }

            $uniqueData = [];
            $seenKeys = [];

            foreach ($result as $entry) {
                $key = $entry['item'] . '|' . strtoupper($entry['scope']) . '|' . strtoupper($entry['sub_scope']); // Create unique key from scope & sub_scope

                if (!isset($seenKeys[$key])) {
                    $uniqueData[] = $entry;
                    $seenKeys[$key] = true; // Mark this combination as seen
                }
            }

            $result = $uniqueData;

            $result = $this->groupDataByScope($result);
            return array('data' => $result);
        }

        function getPercentage($remaining, $limit, $issued){
            if ($issued == 0) {
                return 100; // Avoid division by zero
            }
            if ($issued == $limit) {
                return 0; // Special case: If issued equals limit, return 0%
            }
            return ($remaining / $limit) * 100;
        }

        function getPercentageReceivingIssuance($issued, $recieved){
            if ($recieved == 0) {
                return 0; // Avoid division by zero
            }
        
            $remaining = $recieved - $issued;
            $remainingPercentage = ($remaining / $recieved) * 100;

            return round($remainingPercentage, 2);
        }

        function getSubScopeByItems($item = 0, $parent = 0, $child = 0){
            $result = array();
            $this->db->select('id, item_limit_meta');
            
            if ($parent) { $this->db->where('parent_id', $parent); }
            if ($child) { $this->db->where('id', $child); }

            $this->db->from($this->subScopeTable);
            $query = $this->db->get();

            if ($query->num_rows() > 0) {
                foreach ($query->result() as $key => $rs) {
                    $meta = @unserialize($rs->item_limit_meta);

                    if (is_array($meta)) {
                        foreach ($meta as $k => $v) {

                            if ($v['item'] == $item) {
                                $result[] = $rs->id;
                            }
                        }
                    }
                }
            }

            return $result;
        }

        function getScopeByTags($id = 0){
            $result = array();

            $this->db->select('id, tags');
            $this->db->from($this->scopeTable);
            $query = $this->db->get();

            if ($query->num_rows() > 0) {
                foreach ($query->result() as $key => $rs) {
                    $meta = @unserialize($rs->tags);

                    if (is_array($meta)) {
                        foreach ($meta as $k => $v) {
                            if ($v == $id) {
                                $result[] = $rs->id;
                            }
                        }
                    }
                }
            }

            $this->db->reset_query();

            return $result;
        }

        function groupDataByScope(array $items): array {
            $groupedData = [];
        
            foreach ($items as $item) {
                $scope = $item['scope'];
                $subScope = $item['sub_scope'];
        
                // Initialize scope if not set
                if (!isset($groupedData[$scope])) {
                    $groupedData[$scope] = [];
                }
        
                // Initialize sub-scope if not set
                if (!isset($groupedData[$scope][$subScope])) {
                    $groupedData[$scope][$subScope] = [];
                }
        
                // Remove scope and sub_scope keys since they are used as array keys
                unset($item['scope'], $item['sub_scope']);
        
                // Add item to grouped array
                $groupedData[$scope][$subScope][] = $item;
            }
        
            return $groupedData;
        }

        function getAllTags(){
            $get = $this->input->get();
            $result = array();

            $this->db->select('id, CONCAT(code, " | ", description) as text');
            $this->db->where('status', 1);

            if (isset($get['q']) && $get['q']) {
                $this->db->like('code', $get['q']);
                $this->db->or_like('description', $get['q']);
            }

            $this->db->from($this->tagTable);
            $this->db->order_by('code', 'asc');
            $query = $this->db->get();

            if ($query->num_rows() > 0) {
                $result = $query->result();
            }

            return $result;
        }

    }
