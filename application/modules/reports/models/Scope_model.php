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

            $this->db->select("a.id as sub_scope_id, CONCAT(b.code, ' | ', b.description) as scope, b.id as scope_id, CONCAT(a.code, ' | ', a.description) as sub_scope, item_limit_meta");
            $this->db->from($this->subScopeTable.' as a');
            $this->db->join($this->scopeTable.' as b', 'b.id = a.parent_id', 'LEFT');
            // $this->db->join($this->issuanceContentTable.' c', 'c.sub_scope_id = a.id', 'LEFT');

            if(isset($post['sub_scope']) && $post['sub_scope']){
                $this->db->where('a.id', $post['sub_scope']);
            }

            if(isset($post['scope']) && $post['scope']){
                $this->db->where('b.id', $post['scope']);
            }

            $this->db->group_by('a.id');
            $this->db->order_by('a.code', 'ASC');
            $query = $this->db->get();

            if ($query->num_rows() > 0) {
                foreach ($query->result() as $key => $rs) {
                    $rs->has_sub_scope = $this->hasScope();

                    $meta = @unserialize($rs->item_limit_meta);

                    foreach($meta as $k => $v){
                        $_item = $this->db->select('id, CONCAT(sku, " | ", name) as text')->get_where($this->itemTable, array('id' => $v['item']))->row();
                        $_total = $this->db->select('IFNULL(SUM(qty), 0) as total')->get_where($this->issuanceContentTable, array('scope_id' => $rs->scope_id, 'sub_scope_id' => $rs->sub_scope_id, 'item' => $v['item']))->row();

                        $total_remaining = $v['limit'] - $_total->total;
                        $num = $this->getPercentage($_total->total, $v['limit']);
                        $total_percentage = round($num, 2);

                        $v['text'] = $_item->text;
                        $v['scope'] = strtoupper($rs->scope);
                        $v['sub_scope'] = strtoupper($rs->sub_scope);
                        $v['total'] = number_format($_total->total, 2) ?? 0;
                        $v['overall_total'] = $post['generate_total'] == 'percentage' ? $total_percentage.'%' : number_format($total_remaining, 2);
                        $v['chartText'] = $v['sub_scope']. ' - '.$v['text'];
                        $v['limit'] = number_format($v['limit'], 2);

                        $arrData[$k] = $v;
                    }
                    
                    foreach ($arrData as $k => $v) {
                        $result[] = $v;
                    }
                }
            }

            return array('data' => $result, 'generate_by' => $post['generate_report'], 'total_by' => $post['generate_total']);
        }
        
        function getScopeReportv1(){
            $result = array();
            $arrData = array();
            $post = $this->input->post();

            $this->db->select("a.id, CONCAT(b.code, ' | ', b.description) as scope, CONCAT(a.code, ' | ', a.description) as sub_scope, COUNT(c.sub_scope_id) as total, item_limit_meta");
            $this->db->from($this->subScopeTable.' as a');
            $this->db->join($this->scopeTable.' as b', 'b.id = a.parent_id', 'LEFT');
            $this->db->join($this->issuanceContentTable.' c', 'c.sub_scope_id = a.id', 'LEFT');

            if(isset($post['sub_scope']) && $post['sub_scope']){
                $this->db->where('c.sub_scope_id', $post['sub_scope']);
            }else{
                if(isset($post['scope']) && $post['scope']){
                    $this->db->where('c.scope_id', $post['scope']);
                }
            }

            $this->db->group_by('a.id');
            $this->db->order_by('a.code', 'ASC');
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
            $this->db->where('sub_scope_id !=', 0);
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

        function getPercentage($issued, $limit){
            if ($issued == 0) {
                return 100; // Avoid division by zero
            }
            if ($issued == $limit) {
                return 0; // Special case: If issued equals limit, return 0%
            }
            return ($issued / $limit) * 100;
        }
    }