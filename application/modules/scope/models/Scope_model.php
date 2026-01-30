<?php defined('BASEPATH') OR exit('No direct script access allowed');

    class Scope_model extends CI_Model {
        protected $loggedUser;
        protected $loggedUserName;
        protected $currentActions;

        protected $table = 'scope_of_work';
        protected $subTable = 'scope_of_work_sub';
        protected $itemTable = 'items';
        protected $subTempTable = 'scope_of_work_temp';
        protected $subActivityLog = 'scope_of_work_activity_logs';
        protected $employeeTable = 'tblemployees';
        protected $issuanceContentTable = 'issuance_contents';
        protected $database = '';
        protected $logTable = 'user_logs_event';
        protected $uomTable = 'uom';
        protected $tagTable = 'scope_of_work_tags';

        public function __construct() {
            parent::__construct();

            $this->loggedUser = $this->session->userdata('logged_in');
            $this->loggedUserName = $this->loggedUser["firstname"] . " " . $this->loggedUser["lastname"];
            $this->currentActions = $this->core_layout->getCurrentActions();
            $this->database = $this->db->database;
        }

        private function getLoggedInUser() {
            $userdata = $this->session->all_userdata();
            return $userdata['logged_in'];
        }

        public function getScopeList(){
            $resultset = array();
            $post = $this->input->post();
            $order_val = array(array("column"=>"0", "dir"=>"desc"));
            $search = (isset($post["search"]['value']) && $post["search"]['value']) ? $post["search"]['value'] : false;
            $limit = (isset($post["length"]) && $post["length"]) ? $post["length"] : 10;
            $offset = (isset($post["start"]) && $post["start"]) ? $post["start"] : 0;
            $sortBy =  (isset($post["columns"]) && $post["columns"])? $post["columns"]: 1;
            $sortOrder = (isset($post["order"]) && $post["order"]) ? $post["order"] : $order_val;

            $rowCount = 0;
            $rowData = array();

            $rowData = $this->get_item($limit, $offset, $sortBy, $sortOrder, $search);
            $rowCount = $this->get_item_count($search);

            $resultset["recordsTotal"] = $rowCount;
            $resultset["recordsFiltered"] = $rowCount;
            $resultset["data"] = $rowData;

            return $resultset;
        }

        public function get_item($limit, $offset, $sortBy, $sortOrder, $search = null){
            $filterFields = array('description', 'code');
            $resultset = array();

            $this->db->select('id, code, description, status, tags');
            $this->db->where('is_archived', 0);
            $this->db->from($this->table);
            
            if($search){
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

            if($limit != -1){
                $this->db->limit($limit, $offset);
            }

            $i = $sortOrder[0]['column'];
            $this->db->order_by($sortBy[$i]['data'], $sortOrder[0]['dir']);
            $query = $this->db->get();

            if($query->num_rows() > 0){
                $arrData = array();
                foreach( $query->result() as $key => $row ){
                    $row->subs = $this->getAllSub($row->id);
                    
                    $meta = @unserialize($row->tags);
                    $tags = array();

                    if (is_array($meta)) {
                        if (count($meta) > 0) {
                            $tags = $this->getTags($meta, 'table');
                        }
                    }

                    $row->tags = $tags;

                    $arrData[$key] = $row;
                }

                foreach ($arrData as $k => $v) {
                    $resultset[] = $v;
                }
            }

            return $resultset;
        }

        function get_item_count($search){
            $filterFields = array('description', 'code');

            $this->db->select('id, code, description, status');
            $this->db->where('is_archived', 0);
            $this->db->from($this->table);
            
            if($search){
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

        function addScope(){
            $post = $this->input->post();
            $resultSet = array();

            if(isset($post) && $post){
                    $data = array(
                        'code' => trim($post['code']),
                        'description' => trim($post['description']),
                        'tags' => isset($post['project']) && $post['project'] ? serialize(array($post['project'])) : serialize(array()), 
                        'created_by' => $this->loggedUser['emp_id'],
                        'added_dt' => date('Y-m-d H:i:s')
                    );
    
                    $code = trim($post['code']);
                    $description = trim($post['description']);
    
                    $query = $this->db->insert($this->table, $data);
    
                    if($query){
                        $resultSet['state'] = true;
                        $resultSet['msg'] = 'Successfully Added Scope of Work';
    
                        $this->core_layout->saveLog("Added new Scope of Work `$description` with code `$code`", $this->loggedUserName);
                    }else{
                        $resultSet['state'] = false;
                        $resultSet['msg'] = 'Failed to add new Scope of Work.';
    
                        $this->core_layout->saveLog("Failed to add new Scope of Work `$description` with code `$code`", $this->loggedUserName);
                    }
                // }

            }else{
                $resultSet['state'] = false;
                $resultSet['msg'] = 'No Data Found.';
            }

            return $resultSet;
        }

        function getScope($id){
            $resultSet = array();

            $this->db->select('id, code, description, status, tags');
            $this->db->where('id', $id);
            $query = $this->db->from($this->table)->get();

            if($query->num_rows() > 0){
                $row = $query->row();

                $row->tags = @unserialize($row->tags);

                if (is_array($row->tags)) {
                    if (count($row->tags) > 0) {
                        $row->tags = $this->getTags($row->tags);
                    }
                }

                $resultSet['response'] = true;
                $resultSet['data'] = $row;
            }else{
                $resultSet['response'] = false;
                $resultSet['msg'] = 'Failed to fetch data.';
            }

            return $resultSet;
        }

        function editScope(){
            $resultSet = array();

            $post = $this->input->post();

            if($post){
                $id = $post['id'];

                $data = array(
                    'code' => trim($post['code']),
                    'description' => trim($post['description']),
                    'tags' => isset($post['project']) ? serialize($post['project']) : serialize(array()),
                    'updated_by' => $this->loggedUser['emp_id'],
                    'status' => $post['status'],
                    'updated_dt' => date('Y-m-d H:i:s')
                );

                $this->db->where('id', $id);
                $query = $this->db->update($this->table, $data);

                if($query){
                    $resultSet['state'] = true;
                    $resultSet['msg'] = 'Successfully updated current Scope of Work';

                    $this->core_layout->saveLog("Successfully updated Scope of Work with db id `$id`", $this->loggedUserName);
                }else{
                    $resultSet['state'] = false;
                    $resultSet['msg'] = 'Failed to update Current Scope of Work.';

                    $this->core_layout->saveLog("Failed to update Scope of Work with db id `$id`", $this->loggedUserName);
                }
            }else{
                $resultSet['state'] = false;
                $resultSet['msg'] = 'Failed to update Current Scope of Work.';
            }

            return $resultSet;
        }

        public function getSubScopeList(){
            $resultset = array();
            $post = $this->input->post();
            $order_val = array(array("column"=>"0", "dir"=>"desc"));
            $search = (isset($post["search"]['value']) && $post["search"]['value']) ? $post["search"]['value'] : false;
            $limit = (isset($post["length"]) && $post["length"]) ? $post["length"] : 10;
            $offset = (isset($post["start"]) && $post["start"]) ? $post["start"] : 0;
            $sortBy =  (isset($post["columns"]) && $post["columns"])? $post["columns"]: 1;
            $sortOrder = (isset($post["order"]) && $post["order"]) ? $post["order"] : $order_val;

            $rowCount = 0;
            $rowData = array();

            $rowData = $this->get_sub_item($limit, $offset, $sortBy, $sortOrder, $search);
            $rowCount = $this->get_sub_item_count($search);

            $resultset["recordsTotal"] = $rowCount;
            $resultset["recordsFiltered"] = $rowCount;
            $resultset["data"] = $rowData;

            return $resultset;
        }

        public function get_sub_item($limit, $offset, $sortBy, $sortOrder, $search = null){
            $filterFields = array('description', 'code');
            $resultset = array();

            $this->db->select('id, parent_id, code, description, status, item_limit_meta');
            $this->db->where('is_archived', 0);
            $this->db->from($this->subTable);
            
            if($search){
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

            if($limit != -1){
                $this->db->limit($limit, $offset);
            }

            $i = $sortOrder[0]['column'];
            $this->db->order_by($sortBy[$i]['data'], $sortOrder[0]['dir']);
            $query = $this->db->get();

            $arrData = array();

            if($query->num_rows() > 0){
                foreach($query->result() as $key => $rs){
                    $meta = @unserialize($rs->item_limit_meta);
                    $rs->temp = $this->getSubTem($rs->id);

                    $rs->item_limit_meta = $this->getItem($meta, $rs->parent_id, $rs->id, 'table');

                    $arrData[$key] = $rs;
                }

                foreach ($arrData as $k => $v) {
                    $resultset[] = $v;
                }
            }

            return $resultset;
        }

        function get_sub_item_count($search){
            $filterFields = array('description', 'code');

            $this->db->select('id, code, description, status');
            $this->db->where('is_archived', 0);
            $this->db->from($this->subTable);
            
            if($search){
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

        function getAllScope(){
            $get = $this->input->get();

            $this->db->select('id, CONCAT(code, " | ", description) as text');
            $this->db->from($this->table);
            $this->db->where('is_archived', 0);
            $this->db->where('status', 1);

            if(isset($get['q']) && $get['q']){
                $this->db->like('code', $get['q'], 'both');
                $this->db->or_like('description', $get['q'], 'both');
            }

            $query = $this->db->get();

            return $query->result();
        }

        function addSubScope(){
            $post = $this->input->post();
            $resultSet = array();

            if(isset($post) && $post){
                // $checkCode = $this->db->get_where($this->subTable, array('UPPER(code)' => trim(strtoupper($post['code']))));

                // if($checkCode->num_rows() > 0){
                //     $resultSet['state'] = false;
                //     $resultSet['msg'] = 'Code already exist!';
                // } else {
                    $code = trim($post['code']);
                    $description = trim($post['description']);
    
                    $tempArray = array();
                    foreach($post['item_field'] as $key => $row){
                        $tempArray[$key]['item'] = $row;
                    }
    
                    foreach($post['limit_field'] as $key => $row){
                        $tempArray[$key]['limit'] = number_format($row, 2, '.', '');
                    }
                    
                    $data = array(
                        'parent_id' => $post['scope'],
                        'code' => $code,
                        'description' => $description,
                        'item_limit_meta' => @serialize($tempArray),
                        'created_by' => $this->getLoggedInUser()['id'],
                        'added_dt' => date('Y-m-d H:i:s')
                    );
    
                    $query = $this->db->insert($this->subTable, $data);
    
                    if($query){
                        $resultSet['state'] = true;
                        $resultSet['msg'] = 'Successfully Added Sub Scope of Work';
    
                        $this->core_layout->saveLog("Added new Sub Scope of Work `$description` with code `$code`", $this->loggedUserName);
                    }else{
                        $resultSet['state'] = false;
                        $resultSet['msg'] = 'Failed to add new Sub Scope of Work.';
    
                        $this->core_layout->saveLog("Failed to add new Sub Scope of Work `$description` with code `$code`", $this->loggedUserName);
                    }
                // }
            }else{
                $resultSet['state'] = false;
                $resultSet['msg'] = 'No Data Found.';
            }

            return $resultSet;
        }

        function getSubScope($id){
            $resultSet = array();

            $this->db->select('a.id, a.code, a.description, a.status, a.item_limit_meta, a.parent_id, CONCAT(b.code, " | ",  b.description) as text');
            $this->db->where('a.id', $id);
            $this->db->join($this->table.' as b', 'b.id = a.parent_id', 'left');
            $query = $this->db->from($this->subTable.' as a')->get();

            if($query->num_rows() > 0){
                $resultSet['response'] = true;

                $row = $query->row();
                $meta = $this->getItem(@unserialize($row->item_limit_meta), $row->parent_id, $row->id);
                $row->item_limit_meta = $meta;
                $resultSet['data'] = $row;
            }else{
                $resultSet['response'] = false;
                $resultSet['msg'] = 'Failed to fetch data.';
            }

            return $resultSet;
        }

        function editSubScope(){
            $resultSet = array();
            $post = $this->input->post();

            if($post){
                $id = $post['id'];
                $reason = isset($post['reason']) && $post['reason'] ? json_decode($post['reason']) : array();

                $tempArray = array();
                foreach($post['item_field'] as $key => $row){
                    $tempArray[$key]['item'] = $row;
                }

                foreach($post['limit_field'] as $key => $row){
                    $tempArray[$key]['limit'] = number_format($row, 2, '.', '');
                }

                if (count($reason) > 0) {
                    foreach ($tempArray as $key => $value) {
                        foreach ($reason as $k => $v) {
                            if ($value['item'] == $v->item) {
                                $tempArray[$key]['reason'] = $v->reason;
                            }
                        }
                    }
                }

                if (in_array("approving_authority", $this->currentActions)) {
                    $original = $this->getOriginalSubItems($id);
                    $newMsg = "";

                    if (is_array($original)) {
                        $_temp = array();
                        $check_diff = $this->getDifference($tempArray, $original);

                        if (isset($check_diff['new']) && $check_diff['new']) {
                            $newMsg .= 'Employee added new following item(s): ';
                            $tempMessage = array();

                            foreach($check_diff['new'] as $new) {
                                $tempMessage[] = '<strong>'.$this->getItemName($new['item']).'</strong>' . ' with BOQ of <strong>' . $new['limit'] . ' ' . $this->getItemUnit($new['item']) . '</strong>.';
                            }

                            $newMsg .= implode(', ', $tempMessage);

                            $this->core_layout->setEventLog($newMsg, 'New Items', 'update', $this->database, 'user', $this->subTable);
                        }

                        if (isset($check_diff['changed']) && $check_diff['changed']) {
                            $msg = 'Employee changed following item(s): ';
                            $tempMessage = array();

                            foreach($check_diff['changed'] as $changed) {
                                $tempMessage[] = '<strong>'.$this->getItemName($changed['item']).'</strong>' . ' has been changed from <strong>' . $changed['original_value'] . '</strong> to <strong>' . $changed['value'] . ' ' . $this->getItemUnit($changed['item']) . '</strong> with reason: <strong>' . $changed['reason'] . '</strong>.';
                            }

                            $msg .= implode(', ', $tempMessage);

                            $this->core_layout->setEventLog($msg, 'For Approval', 'update', $this->database, 'user', $this->subTable);
                        }
                    }

                    $data = array(
                        'parent_id' => $post['scope'],
                        'code' => trim($post['code']),
                        'description' => trim($post['description']),
                        'item_limit_meta' => @serialize($tempArray),
                        'status' => $post['status'],
                        'updated_by' => $this->loggedUser['emp_id'],
                        'updated_dt' => date('Y-m-d H:i:s')
                    );
    
                    $this->db->where('id', $id);
                    $query = $this->db->update($this->subTable, $data);
    
                    if($query){
                        $resultSet['state'] = true;
                        $resultSet['msg'] = 'Successfully updated current Sub Scope of Work';
    
                        $this->core_layout->saveLog("Successfully updated Sub Scope of Work with db id `$id`", $this->loggedUserName);
                    }else{
                        $resultSet['state'] = false;
                        $resultSet['msg'] = 'Failed to update Current Sub Scope of Work.';
    
                        $this->core_layout->saveLog("Failed to update Sub Scope of Work with db id `$id`", $this->loggedUserName);
                    }
                } else {
                    $original = $this->getOriginalSubItems($id);

                    if (is_array($original)) {
                        $_temp = array();
                        $check_diff = $this->getDifference($tempArray, $original);

                        if (empty($check_diff)) {
                            $data = array(
                                'parent_id' => $post['scope'],
                                'code' => trim($post['code']),
                                'description' => trim($post['description']),
                                'status' => $post['status'],
                                'updated_by' => $this->loggedUser['emp_id'],
                                'updated_dt' => date('Y-m-d H:i:s')
                            );
            
                            $this->db->where('id', $id);
                            $query = $this->db->update($this->subTable, $data);
            
                            if($query){
                                $resultSet['state'] = true;
                                $resultSet['msg'] = 'Successfully updated current Sub Scope of Work';
            
                                $this->core_layout->saveLog("Successfully updated Sub Scope of Work with db id `$id`", $this->loggedUserName);
                            }else{
                                $resultSet['state'] = false;
                                $resultSet['msg'] = 'Failed to update Current Sub Scope of Work.';
            
                                $this->core_layout->saveLog("Failed to update Sub Scope of Work with db id `$id`", $this->loggedUserName);
                            }
                        } else {
                            if (isset($check_diff['new']) && $check_diff['new']) {
                                $_temp = array_merge($original, $check_diff['new']);
                                $msg = 'Employee added new following item(s): ';
                                $tempMessage = array();
    
                                foreach($check_diff['new'] as $new) {
                                    $tempMessage[] = '<strong>'.$this->getItemName($new['item']).'</strong>' . ' with BOQ of <strong>' . $new['limit'] . ' ' . $this->getItemUnit($new['item']) . '</strong>.';
                                }
    
                                $msg .= implode(', ', $tempMessage);
                                
                                $data = array(
                                    'parent_id' => $post['scope'],
                                    'code' => trim($post['code']),
                                    'description' => trim($post['description']),
                                    'item_limit_meta' => @serialize($_temp),
                                    'status' => $post['status'],
                                    'updated_by' => $this->getLoggedInUser()['id'],
                                    'updated_dt' => date('Y-m-d H:i:s')
                                );
                        
                                $this->db->where('id', $id);
                                $query = $this->db->update($this->subTable, $data);
                        
                                if($query){
                                    $this->core_layout->setEventLog($msg, 'New Items', 'success', $this->database, 'user', $this->subTable);
                                    $resultSet['state'] = true;
                                    $resultSet['msg'] = 'Successfully updated current Sub Scope of Work';
                        
                                    $this->core_layout->saveLog("Successfully updated Sub Scope of Work with db id `$id`", $this->loggedUserName);
                                }else{
                                    $resultSet['state'] = false;
                                    $resultSet['msg'] = 'Failed to update Current Sub Scope of Work.';
                        
                                    $this->core_layout->saveLog("Failed to update Sub Scope of Work with db id `$id`", $this->loggedUserName);
                                    $this->core_layout->setEventLog($msg, 'New Items', 'error', $this->database, 'system', $this->subTable);
                                }
                            }
    
                            if (isset($check_diff['changed']) && $check_diff['changed']) {
                                $itemIds = array();
                                $tempItem = array();
    
                                foreach($check_diff['changed'] as $changed) {
                                    array_push($itemIds, $changed['item']);
                                }
    
                                // foreach($check_diff['changed'] as $key => $changed) {
                                //     if ($changed['original_value'] > $changed['value']) {
                                //         if (isset($post['reason']) && $post['reason']) {
                                //             $check_diff['changed'][$key]['reason'] = $post['reason'];
                                //         }
                                //     }
                                // }
    
                                $this->db->select('id, item_id, value, original_value, created_by, created_at');
                                $this->db->where('sub_id', $id);
                                $this->db->where_in('item_id', $itemIds);
                                $this->db->where('status', 0);
                                $this->db->from($this->subTempTable);
                                $this->db->order_by("id", 'desc');
                                $check = $this->db->get();
                                
                                if ($check->num_rows() > 0) {
    
                                    $msg = '<div class="text-left">';
                                        $msg .= "<h3>ITEM(S): </h3>";
                                    $msg .= '</div>';
    
                                    $msg .= "<ul style='text-align: left; list-style: none; padding: 0 0 0 5px'>";
                                    foreach($check->result() as $row) {
                                        $_item = $this->db->select('id, CONCAT(sku, " | ", name) as text')->get_where($this->itemTable, array('id' => $row->item_id))->row();
    
                                        $this->db->reset_query();
    
                                        $_name = $this->db->select('CONCAT(firstname, " ", lastname) as name')->get_where($this->employeeTable, array('id' => $row->created_by))->row();
                                        $tempname = $_name->name ?: 'No Employee Name';
    
                                        $msg .= "<li><strong>".strtoupper($_item->text)."</strong> with pending value of <strong>{$row->value}</strong> is created by <strong>" . strtoupper($tempname) . "</strong> at <strong>" . strtoupper(date('F d, Y h:i A', strtotime($row->created_at))) . "</strong></li>";
                                    }
    
                                    $msg .= '</ul>';
    
                                    $resultSet['data'] = $check_diff['changed'];
                                    $resultSet['state'] = false;
                                    $resultSet['msg'] = 'Update Item limit has already a pending approval.';
                                    $resultSet['message'] = $msg;
                                } else {
                                    $saved = false;
                                    $msg = 'Employee set the item BOQ for approval of the following item(s): ';
                                    $reason = "";
                                    $tempMessage = array();
    
                                    foreach($check_diff['changed'] as $changed) {
                                        // $_reason = null;
                                        // if (isset($post['reason']) && $post['reason']) {
                                        //     if ($changed['value'] < $changed['original_value']) {
                                        //         $_reason = $post['reason'];
                                        //     }
                                        // }

                                        $data = array(
                                            'sub_id' => $id,
                                            'item_id' => $changed['item'],
                                            'value' => $changed['value'],
                                            'original_value' => $changed['original_value'],
                                            'reason' => $changed['reason'],
                                            'created_by' => $this->loggedUser['emp_id'],
                                            'created_at' => date('Y-m-d H:i:s')
                                        );
    
                                        $tempMessage[] = '<strong>'.$this->getItemName($changed['item']).'</strong>' . ' has been changed from <strong>' . $changed['original_value'] . '</strong> to <strong>' . $changed['value'] . ' ' . $this->getItemUnit($changed['item']) . '</strong> with reason of <strong>' . $changed['reason'] . '</strong>.';
    
                                        $saved = $this->db->insert($this->subTempTable, $data);
                                    }
    
                                    // $reason = isset($post['reason']) && $post['reason'] ? $post['reason'] : NULL;
    
                                    $msg .= implode(', ', $tempMessage);
    
                                    // if (isset($reason) && $reason) {
                                    //     $msg .= ' with reason of <strong>' . $reason . '</strong>.';
                                    // }
    
                                    if ($saved) {
                                        $this->core_layout->setEventLog($msg, 'For Approval', 'success', $this->database, 'user', $this->subTable);
                                        $resultSet['state'] = true;
                                        $resultSet['msg'] = 'Updated Item Limit is set for Approval.';
                                    } else {
                                        $this->core_layout->setEventLog($msg, 'For Approval', 'error', $this->database, 'system', $this->subTable);
                                        $resultSet['state'] = false;
                                        $resultSet['msg'] = 'Failed to add the updated item limit.';
                                    }
                                }
                            }
                        }
                    }
                }

            }else{
                $resultSet['state'] = false;
                $resultSet['msg'] = 'Failed to update Current Sub Scope of Work.';
            }

            return $resultSet;
        }

        public function getAllItem(){
            $get = $this->input->get();
            $data = array();

            $this->db->select('id, CONCAT(sku, " | ", name) as text');
            $this->db->where('status', 1);

            if(isset($get['q']) && $get['q']){
                $this->db->group_start();
                $this->db->like('sku', $get['q'], 'both');
                $this->db->or_like('name', $get['q'], 'both');
                $this->db->group_end();
            }

            if(isset($get['items']) && $get['items']){
                $this->db->where_not_in('id', $get['items']);
            }

            $this->db->from($this->itemTable);
            $query = $this->db->get();

            return $query->result();
        }

        function getItem($arr = array(), $parentId, $id, $type = null){
            $result = array();
            $arrData = array();
            if($arr){
                foreach($arr as $key => $rs){
                    $_item = $this->db->select('id, CONCAT(sku, " | ", name) as text')->get_where($this->itemTable, array('id' => $rs['item']));
                    if($_item->num_rows() === 1){
                        $rowItem = $_item->row();
                        $_issuedItem = $this->db
                        ->select('SUM(qty) as total_issued_qty')
                        ->group_by('id')
                        ->get_where($this->issuanceContentTable, 
                            array('item' => $rs['item'], 'scope_id' => $parentId, 'sub_scope_id' => $id))
                        ->row();
                        $rs['text'] = $rowItem->text ? $rowItem->text : 'No Item Name';
                        $rs['limit'] = $type ? number_format($rs['limit'], 2) : number_format($rs['limit'], 2,'.','');
                        $rs['issued_qty'] = isset($_issuedItem->total_issued_qty) && $_issuedItem->total_issued_qty ? number_format($_issuedItem->total_issued_qty, 2,'.','') : 0;
                        $arrData[$key] = $rs;
                    }
                }
                foreach ($arrData as $k => $v) { $result[] = $v; }
            }

            return $result;
        }

        function getAllSub($id){
            $resultSet = array();

            $this->db->select('id, parent_id, code, description, item_limit_meta');
            $this->db->from($this->subTable);
            $this->db->where('parent_id', $id);
            $this->db->where('status', 1);
            $this->db->where('is_archived', 0);
            $query = $this->db->get();

            if ($query->num_rows() > 0) {
                foreach($query->result() as $key => $rs){
                    $meta = @unserialize($rs->item_limit_meta);
                    $rs->item_limit_meta = $this->getItem($meta, $rs->parent_id, $rs->id);
                    $resultSet[] = $rs;
                }
            }

            return $resultSet;
        }

        function getSubTem($id) {
            $this->db->select('id');
            $this->db->where('sub_id', $id);
            $this->db->from($this->subTempTable);
            $query = $this->db->get();

            return $query->num_rows();
        }

        function getOriginalSubItems($id){
            $this->db->select('item_limit_meta');
            $this->db->where('id', $id);
            $this->db->from($this->subTable);
            $query = $this->db->get()->row();

            return @unserialize($query->item_limit_meta);
        }

        function getDifference($temp, $orig){
            $differences = [];

            $array2Assoc = [];
            foreach ($orig as $a2) {
                $array2Assoc[$a2["item"]] = $a2["limit"];
            }

            foreach ($temp as $a1) {
                $item = $a1["item"];
                $limit = $a1['limit'];
                $reason = isset($a1['reason']) ? $a1['reason'] : null;

                if (!isset($array2Assoc[$item])) {
                    $differences['new'][] = ['item' => $item, 'limit' => $limit]; //adds all newly added items
                } elseif ($limit !== $array2Assoc[$item]) {
                    $differences['changed'][] = ['item' => $item, 'value' => $limit, 'original_value' => $array2Assoc[$item], 'reason' => $reason]; //gets all to items to be approve.
                }
            }

            return $differences;
        }

        function saveForApproval(){
            $post = $this->input->post();
            $saved = false;
            $result = array();
            $tempMessage = array();
            $msg = "";
            $reason = "";

            if (isset($post) && $post) {

                if (isset($post['data']) && $post['data']) {
                    $msg = 'Employee set the item BOQ for approval of the following item(s): ';

                    foreach($post['data'] as $row) {
                        // $_reason = null;
                        // if (isset($row['reason']) && $row['reason']) {
                        //     if ($row['value'] < $row['original_value']) {
                        //         $_reason = $row['reason'];
                        //     }
                        // }

                        $data = array(
                            'sub_id' => $post['id'],
                            'item_id' => $row['item'],
                            'value' => $row['value'],
                            'original_value' => $row['original_value'],
                            'reason' => $row['reason'],
                            'created_by' => $this->loggedUser['emp_id'],
                            'created_at' => date('Y-m-d H:i:s')
                        );

                        $saved = $this->db->insert($this->subTempTable, $data);

                        $tempMessage[] = '<strong>'.$this->getItemName($row['item']).'</strong>' . ' has been changed from <strong>' . $row['original_value'] . '</strong> to <strong>' . $row['value'] . ' ' . $this->getItemUnit($row['item']) . '</strong> with reason of <strong>' . $row['reason'] . '</strong>';
                        $reason = isset($row['reason']) && $row['reason'] ? $row['reason'] : NULL;
                    }

                    $msg .= implode(', ', $tempMessage);

                    // if (isset($reason) && $reason) {
                    //     $msg .= ' with reason of <strong>' . $reason . '</strong>.';
                    // }
                    
                    if ($saved) {
                        $this->core_layout->setEventLog($msg, 'For Approval', 'success', $this->database, 'user', $this->subTable);
                        $result['state'] = true;
                        $result['msg'] = 'Updated Item Limit is set for Approval.';
                    } else {
                        $this->core_layout->setEventLog($msg, 'For Approval', 'error', $this->database, 'system', $this->subTable);
                        $result['state'] = false;
                        $result['msg'] = 'Failed to add the updated item limit.';
                    }
                } else {
                    $result['state'] = false;
                    $result['msg'] = 'Failed to add the updated item limit.';
                }
            } else {
                $result['state'] = false;
                $result['msg'] = 'Failed to add the updated item limit.';
            }

            return $result;
        }

        function getSubTemp(){
            $resultset = array();
            $post = $this->input->post();
            $order_val = array(array("column"=>"0", "dir"=>"desc"));
            $search = (isset($post["search"]['value']) && $post["search"]['value']) ? $post["search"]['value'] : false;
            $limit = (isset($post["length"]) && $post["length"]) ? $post["length"] : 10;
            $offset = (isset($post["start"]) && $post["start"]) ? $post["start"] : 0;
            $sortBy =  (isset($post["columns"]) && $post["columns"])? $post["columns"]: 1;
            $sortOrder = (isset($post["order"]) && $post["order"]) ? $post["order"] : $order_val;

            $rowCount = 0;
            $rowData = array();

            $rowData = $this->get_temp_item($limit, $offset, $sortBy, $sortOrder, $search);
            $rowCount = $this->get_temp_item_count($search);

            $resultset["recordsTotal"] = $rowCount;
            $resultset["recordsFiltered"] = $rowCount;
            $resultset["data"] = $rowData;

            return $resultset;
        }

        function get_temp_item($limit, $offset, $sortBy, $sortOrder, $search = null) {
            $result = array();
            $filterFields = array('c.firstname', 'c.lastname', 'b.name', 'b.sku', 'CONCAT(c.firstname, " ", c.lastname)', 'd.code', 'e.code', 'f.code');

            $this->db->select('a.id, a.value as limit, a.original_value, a.status, a.created_by, a.created_at, a.sub_id, a.item_id, a.reason, a.type, a.is_archived, b.name as item_name, b.sku, g.code as sub_code, e.code as project_code, f.code as scope_code, CONCAT(c.firstname, " ", c.lastname) as name, UPPER(CONCAT(d.code, " | ", d.description)) as sub_scope');
            $this->db->join($this->itemTable.' as b', 'b.id = a.item_id', 'LEFT');
            $this->db->join($this->employeeTable.' as c', 'c.id = a.created_by', 'LEFT');
            $this->db->join($this->subTable.' as d', 'd.id = a.sub_id', 'LEFT');
            $this->db->join($this->tagTable.' as e', 'e.id = a.item_id AND a.type = 3', 'LEFT');
            $this->db->join($this->table.' as f', 'f.id = a.item_id AND a.type = 2', 'LEFT');
            $this->db->join($this->subTable.' as g', 'g.id = a.item_id AND a.type = 1', 'LEFT');
            $this->db->from($this->subTempTable.' as a');
            $this->db->where('a.status', 0);

            if($search){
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

            if($limit != -1){
                $this->db->limit($limit, $offset);
            }

            $i = $sortOrder[0]['column'];
            $this->db->order_by($sortBy[$i]['data'], $sortOrder[0]['dir']);
            $query = $this->db->get();

            if($query->num_rows() > 0) {
                $result = $query->result();

                $arrData = array();

                foreach($result as $key => $rs){
                    if ($rs->is_archived == 1) {
                        if ($rs->type == 1) {
                            $rs->item = strtoupper($rs->sub_code);
                        } else if ($rs->type == 2) {
                            $rs->item = strtoupper($rs->scope_code);
                        } else if ($rs->type == 3) {
                            $rs->item = strtoupper($rs->project_code);
                        } else {
                            $rs->item = 'N/A';
                        }

                        $rs->sub_scope = 'Archived';
                    } else {
                        $rs->item = strtoupper($rs->item_name . ' | ' . $rs->sku);
                    }

                    $arrData[$key] = $rs;
                }

                foreach ($arrData as $k => $v) { 
                    $result[$k] = $v; 
                }
            }

            return $result;
        }

        function get_temp_item_count($search = null) {
            $filterFields = array('c.firstname', 'c.lastname', 'b.name', 'b.sku', 'CONCAT(c.firstname, " ", c.lastname)', 'd.code', 'e.code', 'f.code');

            $this->db->select('a.id, a.value as limit, a.original_value, a.status, a.created_by, a.created_at, a.sub_id, a.item_id, a.reason, a.type, a.is_archived, b.name as item_name, b.sku, g.code as sub_code, e.code as project_code, f.code as scope_code, CONCAT(c.firstname, " ", c.lastname) as name, UPPER(CONCAT(d.code, " | ", d.description)) as sub_scope');
            $this->db->join($this->itemTable.' as b', 'b.id = a.item_id', 'LEFT');
            $this->db->join($this->employeeTable.' as c', 'c.id = a.created_by', 'LEFT');
            $this->db->join($this->subTable.' as d', 'd.id = a.sub_id', 'LEFT');
            $this->db->join($this->tagTable.' as e', 'e.id = a.item_id AND a.type = 3', 'LEFT');
            $this->db->join($this->table.' as f', 'f.id = a.item_id AND a.type = 2', 'LEFT');
            $this->db->join($this->subTable.' as g', 'g.id = a.item_id AND a.type = 1', 'LEFT');
            $this->db->from($this->subTempTable.' as a');
            $this->db->where('a.status', 0);

            if($search){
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

        function approveTemp(){
            $post = $this->input->post();
            $temps = $this->db->get_where($this->subTempTable, array('id' => $post['id']))->row();

            $data = array(
                'status' => $post['status'],
                'approved_by' => $this->loggedUser['emp_id'],
                'approved_at' => date('Y-m-d H:i:s')
            );

            if ($post['is_archived'] == 0) {
                $msg = 'Employee approved new BOQ for item <strong>' . $this->getItemName($post['item_id']) . '</strong> in <strong>' . $this->getSubName($post['sub_id']) . '</strong> from <strong>' . $temps->original_value . '</strong> to <strong>' . $temps->value . ' ' . $this->getItemUnit($post['item_id']) . '</strong>.';

                if (isset($temps->reason) && $temps->reason) {
                    $msg .= ' with reason of <strong>' . $temps->reason . '</strong>';
                }

                $this->db->where('id', $post['id']);
                $query = $this->db->update($this->subTempTable, $data);

                if($query) {
                    $_data = array( 'status' => 3);

                    $this->db->where('item_id', $post['item_id']);
                    $this->db->where('sub_id', $post['sub_id']);
                    $this->db->where('id !=', $post['id']);
                    $this->db->update($this->subTempTable, $_data);

                    $this->db->reset_query();

                    $update = $this->update_sub($post['id']);
                    $result['state'] = true;
                    $result['msg'] = 'Item Limit has been Approved.';
                    $this->core_layout->setEventLog($msg, 'Approved', 'success', $this->database, 'user', $this->subTable);
                } else {
                    $result['state'] = false;
                    $result['msg'] = 'Failed to approve Item Limit.';
                    $this->core_layout->setEventLog($msg, 'Approved', 'error', $this->database, 'system', $this->subTable);
                }
            } else {
                $table = '';
                switch ((int) $post['type']) {
                    case 2:
                        $itemType = 'Scope of Work';
                        $table = $this->table;
                        break;
                    case 3:
                        $itemType = 'Project Tag';
                        $table = $this->tagTable;
                        break;
                    default:
                        $itemType = 'Sub Scope of Work';
                        $table = $this->subTable;
                        break;
                }

                $msg = "Employee approved archiving <strong>" . $itemType . "</strong> data <strong>" . $this->getDataCode($post['item_id'], $post['type']) . "</strong>.";

                $this->db->where('id', $post['id']);
                $this->db->where('is_archived', 1);
                $this->db->where('type', $post['type']);
                $query = $this->db->update($this->subTempTable, $data);

                if ($query) {
                    $_data = array('status' => 3);

                    $this->db->where('item_id', $post['item_id']);
                    $this->db->where('sub_id', $post['sub_id']);
                    $this->db->where('type', $post['type']);
                    $this->db->where('is_archived', 1);
                    $this->db->where('id !=', $post['id']);
                    $this->db->update($this->subTempTable, $_data);

                    $this->db->reset_query();

                    $this->archive_item($post['item_id'], $post['type'], $temps->archived_by, $temps->archived_dt);
                    $result['state'] = true;
                    $result['msg'] = 'Data for ' . $itemType . ' has been Archived.';
                    $this->core_layout->setEventLog($msg, 'Approved', 'success', $this->database, 'user', $table);
                } else {
                    $result['state'] = false;
                    $result['msg'] = 'Failed to approve archiving data for ' . $itemType . '.';
                    $this->core_layout->setEventLog($msg, 'Approved', 'error', $this->database, 'system', $table);
                }
            }

            return $result;
        }

        function update_sub($id){
            $result = false;
            $temp = $this->db->select('sub_id, item_id, value, original_value')->get_where($this->subTempTable, array('id' => $id))->row();
            
            $this->db->reset_query();

            $this->db->select('item_limit_meta');
            $this->db->where('id', $temp->sub_id);
            $query = $this->db->get($this->subTable);

            if($query->num_rows() > 0) {
                $row = $query->row();
                $meta = @unserialize($row->item_limit_meta);

                if (is_array($meta)) {
                    foreach ($meta as $key => $value) {
                        if ($value['item'] == $temp->item_id) {
                            $meta[$key]['limit'] = $temp->value;
                        }
                    }

                    $data = array(
                        'item_limit_meta' => serialize($meta)
                    );

                    $this->db->where('id', $temp->sub_id);
                    $query = $this->db->update($this->subTable, $data);

                    if ($query) {
                        $result = true;
                    } else {
                        $result = false;
                    }
                }
            }

            return $result;
        }

        function disapproveTemp(){
            $post = $this->input->post();
            $temps = $this->db->get_where($this->subTempTable, array('id' => $post['id']))->row();

            $data = array(
                'status' => $post['status'],
                'disapproved_by' => $this->loggedUser['emp_id'],
                'disapproved_at' => date('Y-m-d H:i:s')
            );

            if ($post['is_archived'] == 0) {
                $this->db->where('id', $post['id']);
                $query = $this->db->update($this->subTempTable, $data);
    
                $msg = 'Employee disapproved new BOQ for item <strong>' . $this->getItemName($post['item_id']) . '</strong> in <strong>' . $this->getSubName($post['sub_id']) . '</strong> from <strong>' . $temps->original_value . '</strong> to <strong>' . $temps->value . ' ' . $this->getItemUnit($post['item_id']) .'</strong>';
    
                if (isset($temps->reason) && $temps->reason) {
                    $msg .= ' with reason of <strong>' . $temps->reason . '</strong>';
                }
    
                if($query) {
                    $result['state'] = true;
                    $result['msg'] = 'Item Limit has been Disapproved.';
    
                    $this->core_layout->setEventLog($msg, 'Disapproved', 'success', $this->database, 'user', $this->subTable);
                } else {
                    $result['state'] = false;
                    $result['msg'] = 'Failed to disapprove Item Limit.';
    
                    $this->core_layout->setEventLog($msg, 'Disapproved', 'error', $this->database, 'system', $this->subTable);
                }
            } else {
                $table = '';
                switch ($post['type']) {
                    case 2:
                        $itemType = 'Scope of Work';
                        $table = $this->table;
                        break;
                    case 3:
                        $itemType = 'Project Tag';
                        $table = $this->tagTable;
                        break;
                    default:
                        $itemType = 'Sub Scope of Work';
                        $table = $this->subTable;
                        break;
                }

                $this->db->where('id', $post['id']);
                $this->db->where('is_archived', 1);
                $this->db->where('type', $post['type']);
                $query = $this->db->update($this->subTempTable, $data);

                $msg = "Employee disapproved archiving <strong>" . $itemType . "</strong> data <strong>" . $this->getDataCode($post['item_id'], $post['type']) . "</strong>.";

                if ($query) {
                    $result['state'] = true;
                    $result['msg'] = 'Data for ' . $itemType . ' has been Disapproved.';
                    $this->core_layout->setEventLog($msg, 'Disapproved', 'success', $this->database, 'user', $table);
                } else {
                    $result['state'] = false;
                    $result['msg'] = 'Failed to disapprove archiving data for ' . $itemType . '.';
                    $this->core_layout->setEventLog($msg, 'Disapproved', 'error', $this->database, 'system', $table);
                }
            }

            return $result;
        }

        function checkForApproval(){
            $this->db->select('id');
            $this->db->where('status', 0);
            $this->db->from($this->subTempTable);
            $query = $this->db->get();

            return array('count' => $query->num_rows());
        }

        function getItemName($id = 0) {
            $result = 'No Item name';
            if ($id) {
                $this->db->select('UPPER(CONCAT(sku, " | ", name)) as name');
                $this->db->where('id', $id);
                $this->db->from($this->itemTable);
                $query = $this->db->get();

                if ($query->num_rows() > 0) {
                    $result = $query->row()->name;
                }
            }

            return $result;
        }

        function getSubName($id = 0){
            $result = 'No Sub Scope name';
            if ($id) {
                $this->db->select('UPPER(CONCAT(code, " | ", description)) as name');
                $this->db->where('id', $id);
                $this->db->from($this->subTable);
                $query = $this->db->get();

                if ($query->num_rows() > 0) {
                    $result = $query->row()->name;
                }
            }

            return $result;
        }

        function getScopeLogs(){
            $resultset = array();
            $post = $this->input->post();
            $order_val = array(array("column"=>"0", "dir"=>"desc"));
            $search = (isset($post["search"]['value']) && $post["search"]['value']) ? $post["search"]['value'] : false;
            $limit = (isset($post["length"]) && $post["length"]) ? $post["length"] : 10;
            $offset = (isset($post["start"]) && $post["start"]) ? $post["start"] : 0;
            $sortBy =  (isset($post["columns"]) && $post["columns"])? $post["columns"]: 1;
            $sortOrder = (isset($post["order"]) && $post["order"]) ? $post["order"] : $order_val;

            $rowCount = 0;
            $rowData = array();

            $rowData = $this->get_logs_item($limit, $offset, $sortBy, $sortOrder, $search);
            $rowCount = $this->get_logs_item_count($search);

            $resultset["recordsTotal"] = $rowCount;
            $resultset["recordsFiltered"] = $rowCount;
            $resultset["data"] = $rowData;

            return $resultset;
        }

        function get_logs_item($limit, $offset, $sortBy, $sortOrder, $search = null){
            $result = array();
            $filterFields = array('b.firstname', 'b.lastname', 'CONCAT(b.firstname, " ", b.lastname)');

            $this->db->select('a.type, a.user_action, a.user_id, a.log_message, a.created_at, CONCAT(b.firstname, " ", b.lastname) as name');
            
            $this->db->group_start();
                $this->db->where('table_name', $this->subTable);
                $this->db->or_where('table_name', $this->table);
                $this->db->or_where('table_name', $this->tagTable);
            $this->db->group_end();

            $this->db->join($this->employeeTable.' as b', 'b.id = a.user_id', 'LEFT');
            $this->db->from($this->logTable.' as a');

            if($search){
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

            if($limit != -1){
                $this->db->limit($limit, $offset);
            }

            $i = $sortOrder[0]['column'];
            $this->db->order_by($sortBy[$i]['data'], $sortOrder[0]['dir']);
            $query = $this->db->get();

            if ($query->num_rows() > 0) {
                $result = $query->result();
            }

            return $result;
        }

        function get_logs_item_count($search = null) {
            $filterFields = array('b.firstname', 'b.lastname', 'CONCAT(b.firstname, " ", b.lastname)');

            $this->db->select('a.type, a.user_action, a.user_id, a.log_message, a.type, a.created_at, CONCAT(b.firstname, " ", b.lastname) as name');
            
            $this->db->group_start();
                $this->db->where('table_name', $this->subTable);
                $this->db->or_where('table_name', $this->table);
                $this->db->or_where('table_name', $this->tagTable);
            $this->db->group_end();
            
            $this->db->join($this->employeeTable.' as b', 'b.id = a.user_id', 'LEFT');
            $this->db->from($this->logTable.' as a');

            if($search){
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

        function getItemUnit($id = 0) {
            $result = 'No Item Unit';
            if ($id) {
                $this->db->select('b.uom_code as unit');
                $this->db->join($this->uomTable.' as b', 'b.id = a.unit', 'LEFT');
                $this->db->where('a.id', $id);
                $this->db->from($this->itemTable.' as a');
                $query = $this->db->get();

                if ($query->num_rows() > 0) {
                    $result = $query->row()->unit;
                }
            }

            return strtoupper($result);
        }

        function addTag(){
            $resultSet = array();
            $post = $this->input->post();

            $checkCode = $this->db->get_where($this->tagTable, array('UPPER(code)' => trim(strtoupper($post['code'])), 'is_archived' => 0));

            if ($checkCode->num_rows() > 0) {
                $resultSet['state'] = false;
                $resultSet['msg'] = 'Code already exist!';
            } else {
                $data = array(
                    'code' => trim(strtoupper($post['code'])),
                    'description' => trim($post['description']),
                    'created_at' => date('Y-m-d H:i:s'),
                    'created_by' => $this->loggedUser['emp_id'],
                );

                $code = trim($post['code']);
                $description = trim($post['description']);

                $query = $this->db->insert($this->tagTable, $data);

                if($query){
                    $resultSet['state'] = true;
                    $resultSet['msg'] = 'Successfully Added Project Tag';

                    $this->core_layout->saveLog("Added new Project Tag `$description` with code `$code`", $this->loggedUserName);
                }else{
                    $resultSet['state'] = false;
                    $resultSet['msg'] = 'Failed to add new Project Tag.';

                    $this->core_layout->saveLog("Failed to add new Project Tag `$description` with code `$code`", $this->loggedUserName);
                }
            }

            return $resultSet;
        }

        function getScopeTags(){
            $resultset = array();
            $post = $this->input->post();
            $order_val = array(array("column"=>"0", "dir"=>"desc"));
            $search = (isset($post["search"]['value']) && $post["search"]['value']) ? $post["search"]['value'] : false;
            $limit = (isset($post["length"]) && $post["length"]) ? $post["length"] : 10;
            $offset = (isset($post["start"]) && $post["start"]) ? $post["start"] : 0;
            $sortBy =  (isset($post["columns"]) && $post["columns"])? $post["columns"]: 1;
            $sortOrder = (isset($post["order"]) && $post["order"]) ? $post["order"] : $order_val;

            $rowCount = 0;
            $rowData = array();

            $rowData = $this->get_tags_item($limit, $offset, $sortBy, $sortOrder, $search);
            $rowCount = $this->get_tags_item_count($search);

            $resultset["recordsTotal"] = $rowCount;
            $resultset["recordsFiltered"] = $rowCount;
            $resultset["data"] = $rowData;

            return $resultset;
        }

        function get_tags_item($limit, $offset, $sortBy, $sortOrder, $search = null){
            $result = array();
            $filterFields = array('code', 'description');

            $this->db->select("id, code, description, status, created_at, created_by");
            $this->db->where('is_archived', 0);
            $this->db->from($this->tagTable.' as a');

            if($search){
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

            if($limit != -1){
                $this->db->limit($limit, $offset);
            }

            $i = $sortOrder[0]['column'];
            $this->db->order_by($sortBy[$i]['data'], $sortOrder[0]['dir']);
            $query = $this->db->get();

            if ($query->num_rows() > 0) {
                $this->db->select('CONCAT(code, " | ", description) as text, tags');
                $this->db->from($this->table);
                $this->db->where('is_archived', 0);
                $this->db->where('status', 1);

                $_query = $this->db->get();
                $scopes = $_query->result();

                foreach ($query->result() as $row) {
                    $arr = array();

                    if (!empty($scopes) && is_array($scopes)) {
                        foreach($scopes as $rs){
                            $tags = @unserialize($rs->tags);
                            if (is_array($tags) && in_array($row->id, $tags)) {
                                $arr[] = $rs->text;
                            }
                        }
                    }

                    $row->scope = $arr;
                    $result[] = $row;
                }
            }

            return $result;
        }

        function get_tags_item_count($search = null) {
            $result = array();
            $filterFields = array('code', 'description');

            $this->db->select("id, code, description, created_at, created_by");
            $this->db->where('is_archived', 0);
            $this->db->from($this->tagTable.' as a');

            if($search){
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

        function getTag($id){
            $resultSet = array();

            $this->db->select('id, code, description, status');
            $this->db->where('id', $id);
            $query = $this->db->from($this->tagTable)->get();

            if($query->num_rows() > 0){
                $resultSet['response'] = true;
                $resultSet['data'] = $query->row();
            }else{
                $resultSet['response'] = false;
                $resultSet['msg'] = 'Failed to fetch data.';
            }

            return $resultSet;
        }

        function editTag(){
            $resultSet = array();

            $post = $this->input->post();

            if($post){
                $id = $post['id'];

                $data = array(
                    'code' => trim($post['code']),
                    'description' => trim($post['description']),
                    'updated_by' => $this->loggedUser['emp_id'],
                    'status' => $post['status'],
                    'updated_at' => date('Y-m-d H:i:s')
                );

                $this->db->where('id', $id);
                $query = $this->db->update($this->tagTable, $data);

                if($query){
                    $resultSet['state'] = true;
                    $resultSet['msg'] = 'Successfully updated current Project Tag';

                    $this->core_layout->saveLog("Successfully updated Project Tag with db id `$id`", $this->loggedUserName);
                }else{
                    $resultSet['state'] = false;
                    $resultSet['msg'] = 'Failed to update Current Project Tag.';

                    $this->core_layout->saveLog("Failed to update Project Tag with db id `$id`", $this->loggedUserName);
                }
            }else{
                $resultSet['state'] = false;
                $resultSet['msg'] = 'Failed to update Current Project Tag.';
            }

            return $resultSet;
        }

        function getAllTag(){
            $get = $this->input->get();
            $data = array();

            $this->db->select('id, CONCAT(code, " | ", description) as text');
            $this->db->where('status', 1);
            $this->db->where('is_archived', 0);

            if(isset($get['q']) && $get['q']){
                $this->db->like('code', $get['q'], 'both');
                $this->db->or_like('description', $get['q'], 'both');
            }

            $this->db->from($this->tagTable);
            $query = $this->db->get();

            return $query->result();
        }

        function getTags($arr = array(), $type = null){
            $sql = $type ? 'id, code as text' : 'id, CONCAT(code, " | ", description) as text';

            $this->db->select($sql);
            $this->db->from($this->tagTable);
            $this->db->where_in('id', $arr);
            $query = $this->db->get();

            return $query->result();
        }

        function archive() {
            $post = $this->input->post();
            $resultSet = array();

            if ($post) {
                $reason = isset($post['reason']) && $post['reason'] ? trim($post['reason']) : 'no reason provided';
                $type = isset($post['type']) ? $post['type'] : 0;
                $itemType = '';
                
                if ($type == 1) {
                    $itemType = 'Sub Scope of Work';
                } else if ($type == 2) {
                    $itemType = 'Scope of Work';
                } else {
                    $itemType = 'Project Tag';
                }

                $data = array(
                    'item_id' => $post['id'],
                    'status' => 0,
                    'reason' => $reason,
                    'type' => $post['type'],
                    'created_by' => $this->loggedUser['emp_id'],
                    'created_at' => date('Y-m-d H:i:s'),
                    'is_archived' => 1,
                    'archived_by' => $this->loggedUser['emp_id'],
                    'archived_dt' => date('Y-m-d H:i:s')
                );

                $query = $this->db->insert($this->subTempTable, $data);

                if ($query) {
                    $resultSet['state'] = true;
                    $resultSet['msg'] = "Archiving current $itemType and subject for Approval.";

                    $this->core_layout->saveLog("Archiving $itemType with db id `".$post['id']."` for reason: $reason is subject for Approval", $this->loggedUserName);
                } else {
                    $resultSet['state'] = false;
                    $resultSet['msg'] = "Failed to archive current $itemType.";

                    $this->core_layout->saveLog("Failed to archive $itemType with db id `".$post['id']."`", $this->loggedUserName);
                }
            } else {
                $resultSet['state'] = false;
                $resultSet['msg'] = 'Failed to archive current Project Tag.';
            }

            return $resultSet;
        }

        function archive_item($item_id, $type, $archived_by, $archived_at){
            $table = '';
            $result = false;
            if ($type == 1) {
                $table = $this->subTable;
            } else if ($type == 2) {
                $table = $this->table;
            } else {
                $table = $this->tagTable;
            }

            if ($table && $item_id) {
                $data = array(
                    'is_archived' => 1,
                    'archived_by' => $archived_by,
                    'archived_dt' => $archived_at
                );
                $this->db->where('id', $item_id);
                $query = $this->db->update($table, $data);

                if ($query) {
                    $result = true;
                } else {
                    $result = false;
                }
            }

            return $result;
        }

        function getDataCode($id, $type){
            $result = 'No Data code';
            if ($id) {
                $table = '';

                if ((int)$type == 1) {
                    $table = $this->subTable;
                } else if ((int)$type == 2) {
                    $table = $this->table;
                } else {
                    $table = $this->tagTable;
                }

                $this->db->select('code');
                $this->db->where('id', $id);
                $this->db->from($table);
                $query = $this->db->get();

                if ($query->num_rows() > 0) {
                    $result = $query->row()->code;
                }
            }

            return $result;
        }

        function getScopeByTag($id){
            $result = array();
            $this->db->select('CONCAT(code, " | ", description) as text, tags');
            $this->db->from($this->table);
            $this->db->where('is_archived', 0);
            $this->db->where('status', 1);

            $_query = $this->db->get();

            if ($_query->num_rows() > 0) {
                $arr = array();

                foreach($_query->result() as $rs){
                    $tags = @unserialize($rs->tags);
                    if (is_array($tags) && in_array($id, $tags)) {
                        $result[] = $rs->text;
                    }
                }
            }

            return array('scope' => $result);
        }
    }