<?php 
    defined('BASEPATH') OR exit('No direct script access allowed');
    class Sync extends MY_Controller {

        function __construct(){
            parent::__construct();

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
    }