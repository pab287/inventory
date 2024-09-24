<?php defined('BASEPATH') OR exit('No direct script access allowed');

    class Audit_trail extends MY_Controller {
        public function __construct() {
            parent::__construct();
            $this->load->model('Audit_trail_model', 'trail_model');
        }

        public function index() {
            $this->load->view('core/templates/header');
            $this->load->view('audit_trail/index');
            $this->load->view('core/templates/footer');
        }

        function get_trail_dates() {
            echo json_encode($this->trail_model->getTrailDates());
        }

        function get_trail_date_logs() {
            $file = $this->trail_model->getTrailDateLogs();
            $data = array();

            if (!empty($file)) {
                while (!$file->eof()) {
                    $line = $file->fgets();
                    $lineArr = null;

                    if ($line) {
                        $lineArr = explode("||", $line);
                        array_push($data, array(
                            "time" => date("H:m:s", strtotime($lineArr[0])),
                            "user" => $lineArr[1],
                            "action" => $lineArr[2],
                        ));
                    }
                }
            }

            echo json_encode(array("data" => $data));
        }
    }

    /* End of file Audit_trail.php */
