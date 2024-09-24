<?php defined('BASEPATH') OR exit('No direct script access allowed');

    class Workordernumber_model extends CI_Model {
        protected $workordernumberTable = "work_order_number";
        protected $itemsTable = "items";
        protected $loggedUser;
        protected $loggedUserName;

        function __construct() {
            parent::__construct();
            $this->load->model("access_control_model", "acl_model");
            $this->load->model("datatable_model", "dt_model");
            $this->loggedUser = $this->session->userdata('logged_in');
            $this->loggedUserName = $this->loggedUser["firstname"] . " " . $this->loggedUser["lastname"];
        }

        function getWoList() {
            $post = $this->input->post();
            if ($post) {
                $columns = array("id", "ref_no", "description", "status");
                $dir = $post["order"][0]["dir"];
                $order = $columns[$post["order"][0]["column"]];
                $draw = (isset($post['draw']) && $post['draw']) ? $post['draw'] : 0;
                $start = (isset($post["start"]) && $post["start"]) ? $post["start"] : 0;
                $limit = (isset($post["length"]) && $post["length"]) ? $post["length"] : 0;
                $searchValue = (isset($post["search"]["value"]) && $post["search"]["value"]) ? $post["search"]["value"] : "";
                $dtInventoryItems = $this->dt_model->dataTable();
                $dtInventoryItems->setTable("work_order_number");

                $dtInventoryItems->setParameterFields($columns);

                $parameters = array();
                $parameters["status !="] = 2;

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
                        $status = "";
                        switch ($pst->status):
                            case 1:
                                $status = '<span class="btn btn-info m-btn m-btn--icon m-btn--icon-only btn-sm"><i class="la la-check-circle-o"></i></span>';
                                break;
                            default:
                                $status = '<span class="btn btn-danger m-btn m-btn--icon m-btn--icon-only btn-sm"><i class="la la-times-circle"></i></span>';
                                break;
                        endswitch;

                        $nestedData['id'] = $pst->id;
                        $nestedData['ref_no'] = $pst->ref_no;
                        $nestedData['description'] = $pst->description;
                        $nestedData['status'] = $status;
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

        function addWo() {
            $post = $this->input->post();
            $trailAction = "ADDED NEW WORK ORDER ";
            $ctr = 1;
            $count = count($post);
            foreach ($post as $key => $value) {
                $trailAction .= " " . strtoupper($key) . ":" . strtoupper($value) . (intval($ctr) < $count ? ", " : " ");
                $ctr++;
            }

            $resultarray = array();
            if (!$this->checkDuplicate($post)) {
                $query = $this->db->insert("work_order_number", $post);
                if ($query) {
                    $this->core_layout->saveLog($trailAction, $this->loggedUserName);
                    $resultarray["response"] = TRUE;
                    $resultarray["toastr_msg"] = "Work Order successfully saved!";
                } else {
                    $resultarray["response"] = FALSE;
                    $resultarray["toastr_msg"] = "Error processing request.";
                }
            } else {
                $resultarray["response"] = FALSE;
                $resultarray["toastr_msg"] = "Work Order Number already exist!";
            }

            return $resultarray;
        }

        function checkDuplicate($post) {
            $query = $this->db->get_where($this->workordernumberTable, $post);
            return $query->num_rows() == 1 ? true : false;
        }

        function getWoData() {
            $resultset = array();
            $post = $this->input->post();
            if ($post) {
                $query = $this->db->get_where($this->workordernumberTable, $post);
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

        function updateWo() {
            $resultset = array();
            $post = $this->input->post();
            $trailAction = "UPDATED WORK ORDER ";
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

                $update = $this->db->update($this->workordernumberTable, $post, $where);
                if ($update) {
                    $this->core_layout->saveLog($trailAction, $this->loggedUserName);
                    $resultset["response"] = true;
                    $resultset["toastr_msg"] = "Work Order data has been updated.";
                } else {
                    $resultset["response"] = false;
                    $resultset["toastr_msg"] = "Failed to update work order data!";
                }
            } else {
                $resultset["response"] = false;
                $resultset["toastr_msg"] = "No data found!";
            }

            return $resultset;
        }

    }