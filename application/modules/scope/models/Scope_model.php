<?php defined('BASEPATH') OR exit('No direct script access allowed');

    class Scope_model extends CI_Model {
        protected $loggedUser;
        protected $loggedUserName;

        protected $table = 'scope_of_work';
        protected $subTable = 'scope_of_work_sub';
        protected $itemTable = 'items';

        public function __construct() {
            parent::__construct();

            $this->loggedUser = $this->session->userdata('logged_in');
            $this->loggedUserName = $this->loggedUser["firstname"] . " " . $this->loggedUser["lastname"];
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

            $this->db->select('id, code, description, status');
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
                    'created_by' => $this->getLoggedInUser()['id'],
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
            }else{
                $resultSet['state'] = false;
                $resultSet['msg'] = 'No Data Found.';
            }

            return $resultSet;
        }

        function getScope($id){
            $resultSet = array();

            $this->db->select('id, code, description, status');
            $this->db->where('id', $id);
            $query = $this->db->from($this->table)->get();

            if($query->num_rows() > 0){
                $resultSet['response'] = true;
                $resultSet['data'] = $query->row();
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
                    'updated_by' => $this->getLoggedInUser()['id'],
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

            $this->db->select('id, code, description, status, item_limit_meta');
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

                    $rs->item_limit_meta = $this->getItem($meta);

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
                $code = trim($post['code']);
                $description = trim($post['description']);

                $tempArray = array();
                foreach($post['item_field'] as $key => $row){
                    $tempArray[$key]['item'] = $row;
                }

                foreach($post['limit_field'] as $key => $row){
                    $tempArray[$key]['limit'] = $row;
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
                $meta = $this->getItem(@unserialize($row->item_limit_meta));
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

                $tempArray = array();
                foreach($post['item_field'] as $key => $row){
                    $tempArray[$key]['item'] = $row;
                }

                foreach($post['limit_field'] as $key => $row){
                    $tempArray[$key]['limit'] = $row;
                }

                $data = array(
                    'parent_id' => $post['scope'],
                    'code' => trim($post['code']),
                    'description' => trim($post['description']),
                    'item_limit_meta' => @serialize($tempArray),
                    'status' => $post['status'],
                    'updated_by' => $this->getLoggedInUser()['id'],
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

            if(isset($get['items']) && $get['items']){
                $this->db->where_not_in('id', $get['items']);
            }

            if(isset($get['q']) && $get['q']){
                $this->db->like('sku', $get['q'], 'both');
                $this->db->or_like('name', $get['q'], 'both');
            }

            $this->db->from($this->itemTable);
            $query = $this->db->get();

            return $query->result();
        }

        function getItem($arr = array()){
            $result = array();

            $arrData = array();
            if($arr){

                foreach($arr as $key => $rs){
                    $_item = $this->db->select('id, CONCAT(sku, " | ", name) as text')->get_where($this->itemTable, array('id' => $rs['item']))->row();
                    $rs['text'] = $_item->text;
                    $arrData[$key] = $rs;
                }

                foreach ($arrData as $k => $v) {
                    $result[] = $v;
                }
            }

            return $result;
        }

        function getAllSub($id){
            $resultSet = array();

            $this->db->select('code, description, item_limit_meta');
            $this->db->from($this->subTable);
            $this->db->where('parent_id', $id);
            $this->db->where('status', 1);
            $query = $this->db->get();

            if ($query->num_rows() > 0) {
                foreach($query->result() as $key => $rs){
                    $meta = @unserialize($rs->item_limit_meta);
                    $rs->item_limit_meta = $this->getItem($meta);
                    $resultSet[] = $rs;
                }
            }

            return $resultSet;
        }
    }