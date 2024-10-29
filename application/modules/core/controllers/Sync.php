<?php 
    defined('BASEPATH') OR exit('No direct script access allowed');
    class Sync extends MY_Controller {

        function __construct(){
            parent::__construct();
        }

        function check_sync($hash){
            $date = date('Ymd');
            $access = "direct_access-$date";

            return MD5($access) == $hash ? true : false;
        }
    }