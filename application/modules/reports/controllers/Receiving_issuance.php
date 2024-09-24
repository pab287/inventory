<?php 
    defined('BASEPATH') OR exit('No direct script access allowed');

    class Receiving_issuance extends MY_Controller {
      public function __construct() {
        parent::__construct();
        $this->load->model('Receiving_issuance_model', 'riTotal');
    }
    public function index(){
      $data = array();
      $data["items"] = $this->riTotal->getSiteData();
      $this->core_layout->setPageTitle("Receiving and Issuance Total Report");
      $this->load->view('core/templates/header');
      $this->load->view('receiving_issuance_total/index',$data);
      $this->load->view('core/templates/footer');
  }

    }