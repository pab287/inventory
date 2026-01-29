<?php  defined('BASEPATH') || exit('No direct script access allowed');
    class Sync extends MY_Controller {
        protected $mdb;
        function __construct(){
            parent::__construct();
            $this->mdb = $this->load->database('master', true);
            $this->load->model("core/Sync_model", 'sync');
            date_default_timezone_set('Asia/Manila');
        }

        function check_sync($hash){
            $date = date('Ymd');
            $access = "direct_access-$date";
            $response = MD5($access) == $hash ? true : false;
            $data = array();
            echo json_encode(array('response' => $response));
        }

        function get_company_items(){
            $data = $this->sync->get_all_data();
            $this->output
            ->set_content_type('json')
            ->set_output(json_encode($data));
        }

         public function update_master_record(){
            $updatedRecords = [];
            $notFound = [];
            $this->db->select("group_concat(id) as id");
            $roles = $this->db->get_where("user_role", array("status"=>1));
            $this->db->reset_query();
            if($roles->num_rows() > 0 && $roles->row()->id != ""){
                $idx = explode(",", $roles->row()->id);
                $this->db->select("id, emp_id, username, group_id");
                $this->db->where("master_id", 0);
                $this->db->where_in("role_id", $idx);
                $qTemp = $this->db->get("tblusers");
                $this->db->reset_query();
                
                if($qTemp->num_rows() > 0){
                    foreach ($qTemp->result() as $user) {
                        $qq = $this->mdb->get_where("tblusers", array("emp_id"=>$user->emp_id, "username"=>$user->username));
                        $this->mdb->reset_query();

                        if($qq->num_rows() === 1){
                            $emp_id = $qq->row()->emp_id;
                            $updated = $this->db->update("tblusers", array("master_id"=>$emp_id), array("id"=>$user->id));
                            if($updated && $this->db->affected_rows() > 0){
                                $updatedRecords[] = $user;
                            }
                        }else{
                            $notFound[] = $user;
                        }
                    }
                }
                
                if(is_array($notFound) && !empty($notFound)){
                    foreach ($notFound as $kk => $nf) {
                        $qnf = $this->mdb->get_where("tblusers", array("username"=>$nf->username, "group_id"=>$nf->group_id));
                        $this->mdb->reset_query();

                        if($qnf->num_rows() === 1){
                            $emp_id = $qnf->row()->emp_id;
                            $updatedNext = $this->db->update("tblusers", array("master_id"=>$emp_id), array("id"=>$nf->id));
                            if($updatedNext && $this->db->affected_rows() > 0){
                                $updatedRecords[] = $nf;
                            }
                            unset($notFound[$kk]);
                        }
                    }
                }
            }

            echo json_encode(array("updated_records"=>$updatedRecords, "not_found"=>$notFound));
        }

        public function update_logs(){
            $arrCounter = [];
            $this->db->select("id, emp_id, master_id");
            $users = $this->db->get_where("tblusers", array("master_id !="=>0));
            if($users->num_rows() > 0){
                foreach ($users->result() as $user) {
                    if($user->emp_id != $user->master_id){
                        $this->db->select("id, created_by, updated_by, archive_by, restored_by, approved_by");
                        $this->db->from("items");
                        $this->db->where("created_by", $user->emp_id);
                        $this->db->or_where("updated_by", $user->emp_id);
                        $this->db->or_where("archive_by", $user->emp_id);
                        $this->db->or_where("restored_by", $user->emp_id);
                        $this->db->or_where("approved_by", $user->emp_id);
                        $qItem = $this->db->get();
                        if($qItem->num_rows() > 0){
                            $updateCount = 0;
                            foreach ($qItem->result() as $resultItem) {
                                $arrToUpdate = [];
                                if($resultItem->created_by == $user->emp_id){
                                    $arrToUpdate["created_by"] = $user->master_id;
                                }
                                if($resultItem->updated_by == $user->emp_id){
                                    $arrToUpdate["updated_by"] = $user->master_id;
                                }
                                if($resultItem->archive_by == $user->emp_id){
                                    $arrToUpdate["archive_by"] = $user->master_id;
                                }
                                if($resultItem->restored_by == $user->emp_id){
                                    $arrToUpdate["restored_by"] = $user->master_id;
                                }
                                if($resultItem->approved_by == $user->emp_id){
                                    $arrToUpdate["approved_by"] = $user->master_id;
                                }
                                
                                $updated = $this->db->update("items", $arrToUpdate, array("id"=>$resultItem->id));
                                if($updated && $this->db->affected_rows() > 0){
                                    $updateCount++;
                                }
                            }

                            $arrCounter["items"] = $updateCount;
                        }
                        $this->db->reset_query();

                        $this->db->select("id, created_by, updated_by, approved_by, cancelled_by");
                        $this->db->from("issuance");
                        $this->db->where("created_by", $user->emp_id);
                        $this->db->or_where("updated_by", $user->emp_id);
                        $this->db->or_where("approved_by", $user->emp_id);
                        $this->db->or_where("cancelled_by", $user->emp_id);
                        $qIssuance = $this->db->get();
                        if($qIssuance->num_rows() > 0){
                            $issuanceCount = 0;
                            foreach ($qIssuance->result() as $issuance) {
                                $arrToUpdate = [];
                                if($issuance->created_by == $user->emp_id){
                                    $arrToUpdate["created_by"] = $user->master_id;
                                }
                                if($issuance->updated_by == $user->emp_id){
                                    $arrToUpdate["updated_by"] = $user->master_id;
                                }
                                if($issuance->approved_by == $user->emp_id){
                                    $arrToUpdate["approved_by"] = $user->master_id;
                                }
                                if($issuance->cancelled_by == $user->emp_id){
                                    $arrToUpdate["cancelled_by"] = $user->master_id;
                                }
                                
                                $updated = $this->db->update("issuance", $arrToUpdate, array("id"=>$issuance->id));
                                if($updated && $this->db->affected_rows() > 0){
                                    $issuanceCount++;
                                }
                            }

                            $arrCounter["issuance"] = $issuanceCount;
                        }
                        $this->db->reset_query();

                        $this->db->select("id, created_by, cancelled_by");
                        $this->db->from("receiving");
                        $this->db->where("created_by", $user->emp_id);
                        $this->db->or_where("cancelled_by", $user->emp_id);
                        $qReceiving = $this->db->get();
                        if($qReceiving->num_rows() > 0){
                            $receivingCount = 0;
                            foreach ($qReceiving->result() as $receiving) {
                                $arrToUpdate = [];
                                if($receiving->created_by == $user->emp_id){
                                    $arrToUpdate["created_by"] = $user->master_id;
                                }
                                if($receiving->cancelled_by == $user->emp_id){
                                    $arrToUpdate["cancelled_by"] = $user->master_id;
                                }
                                
                                $updated = $this->db->update("receiving", $arrToUpdate, array("id"=>$receiving->id));
                                if($updated && $this->db->affected_rows() > 0){
                                    $receivingCount++;
                                }
                            }

                            $arrCounter["receiving"] = $receivingCount;
                        }
                        $this->db->reset_query();

                        $this->db->select("id, created_by, confirmed_by");
                        $this->db->from("transaction_qty_update_history");
                        $this->db->where("created_by", $user->emp_id);
                        $this->db->or_where("confirmed_by", $user->emp_id);
                        $qTransaction = $this->db->get();
                        if($qTransaction->num_rows() > 0){
                            $transactionCount = 0;
                            foreach ($qTransaction->result() as $transaction) {
                                $arrToUpdate = [];
                                if($transaction->created_by == $user->emp_id){
                                    $arrToUpdate["created_by"] = $user->master_id;
                                }
                                if($transaction->confirmed_by == $user->emp_id){
                                    $arrToUpdate["confirmed_by"] = $user->master_id;
                                }
                                
                                $updated = $this->db->update("transaction_qty_update_history", $arrToUpdate, array("id"=>$transaction->id));
                                if($updated && $this->db->affected_rows() > 0){
                                    $transactionCount++;
                                }
                            }

                            $arrCounter["transaction"] = $transactionCount;
                        }

                        $this->db->update("tblusers", array("emp_id"=>$user->master_id), array("id"=>$user->id));
                    }
                }
            }

            echo json_encode($arrCounter);
        }
    }