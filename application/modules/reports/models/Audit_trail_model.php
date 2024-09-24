<?php defined('BASEPATH') OR exit('No direct script access allowed');

    class Audit_trail_model extends CI_Model {
        public function __construct() {
            parent::__construct();
            $this->load->helper('directory');
            $this->load->helper('file');
        }

        function getTrailDates() {
            $filenames = directory_map('./uploads/access_log/');

            $filesArr = array();
            foreach ($filenames as $file) {
                $_file = explode(".", $file);
                $dateStr = $_file[0];
                $year = substr($dateStr, 0, 4);
                $month = substr($dateStr, 4, 2);
                $date = substr($dateStr, 6, 2);
                $date_formatted = date('Y-m-d', strtotime($year . "-" . $month . "-" . $date));
                array_push($filesArr, $date_formatted);
            }

            usort($filesArr, function ($a, $b) {
                if ($a[1] == $b[1]) return 0;
                return strtotime($a[1]) - strtotime($b[1]);
            });

            $dates = array_map(function ($arr) {
                return array("date" => $arr);
            }, $filesArr);

            return array(
                "data" => $dates
            );
        }

        function getTrailDateLogs() {
            $date = $this->input->post("date");
            $filename = implode("", explode("-", $date)) . ".txt";
            $path = "./uploads/access_log/" . $filename;

            if (!file_exists($path)) return null;

            $file = new SplFileObject($path);
            return $file;
        }
    }

    /* End of file .php */
