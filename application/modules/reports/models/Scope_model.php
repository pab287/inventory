<?php defined('BASEPATH') OR exit('No direct script access allowed');
    class Scope_model extends CI_Model {
        protected $scopeTable = 'scope_of_work';
        protected $subScopeTable = 'scope_of_work_sub';
        protected $issuanceContentTable = 'issuance_contents';
        protected $itemTable = 'items';

        public function __construct(){
            parent::__construct();
        }

        function getAllScope(){
            $get = $this->input->get();

            $this->db->select('id, CONCAT(code, " | ", description) as text');
            $this->db->from($this->scopeTable);
            $this->db->where('status', 1);

            if(isset($get['q']) && $get['q']){
                $this->db->like('code', $get['q'], 'both');
                $this->db->or_like('description', $get['q'], 'both');
            }

            $query = $this->db->get();

            return $query->result();
        }
        
        function getAllSubScope($parentId){
            $get = $this->input->get();

            $this->db->select('id, CONCAT(code, " | ", description) as text');
            $this->db->from($this->subScopeTable);
            $this->db->where('status', 1);
            $this->db->where('parent_id', $parentId);

            if(isset($get['q']) && $get['q']){
                $this->db->like('code', $get['q'], 'both');
                $this->db->or_like('description', $get['q'], 'both');
            }

            $query = $this->db->get();
            return $query->result();
        }
        
        function getScopeReport(){
            $result = array();
            $arrData = array();
            $post = $this->input->post();

            $this->db->select('CONCAT(b.code, " | ", b.description) as scope, CONCAT(c.code, " | ", c.description) as sub_scope, COUNT(a.sub_scope_id) as total, item_limit_meta');
            $this->db->from($this->issuanceContentTable.' a');
            $this->db->join($this->scopeTable.' b', 'b.id = a.scope_id', 'LEFT');
            $this->db->join($this->subScopeTable.' c', 'c.id = a.sub_scope_id', 'LEFT');

            if(isset($post['sub_scope']) && $post['sub_scope']){
                $this->db->where('a.sub_scope_id', $post['sub_scope']);
            }else{
                if(isset($post['scope']) && $post['scope']){
                    $this->db->where('a.scope_id', $post['scope']);
                }else{
                    $this->db->where('a.scope_id !=', 0);
                    $this->db->where('a.sub_scope_id !=', 0);
                }
            }

            $this->db->group_by('a.id');
            $this->db->order_by('b.code', 'ASC');
            $query = $this->db->get();

            if($query->num_rows() > 0){
                foreach($query->result() as $key => $rs){
                    $rs->has_sub_scope = $this->hasScope();
                    $rs->scope = strtoupper($rs->scope);
                    $rs->sub_scope = strtoupper($rs->sub_scope);

                    $meta = @unserialize($rs->item_limit_meta);
                    $rs->item_limit_meta = $this->getItem($meta);

                    $arrData[$key] = $rs;
                }

                foreach ($arrData as $k => $v) {
                    $result[] = $v;
                }
            }

            return array('data' => $result, 'generate_by' => $post['generate_report']);
        }

        function hasScope(){
            $this->db->select('COUNT(id) as total');
            $this->db->from($this->issuanceContentTable);
            $this->db->where('scope_id !=', 0);
            $this->db->where('sub_scope_id != ', 0);
            $query = $this->db->get()->row();

            return $query->total;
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
    }