<?php defined('BASEPATH') OR exit('No direct script access allowed');

    class Scope extends MY_Controller {
        public function __construct() {
            parent::__construct();
            $this->load->model('Scope_model', 'scope');
        }

        public function index() {
            $this->core_layout->setPageTitle("Scope of Work");
            $this->core_layout->setBodyClass("Scope of Work");
            $this->core_layout->setPrivilegeName("scope_of_work");

            $this->core_layout->addCss('plugins/swal/sweetalert2.min.css', TRUE);
            $this->core_layout->addJs('plugins/swal/sweetalert2.all.min.js', TRUE);

            $this->load->view('core/templates/header');
            $this->load->view('scope/index');
            $this->load->view('core/templates/footer');
        }

        function get_scope_list(){
            $data = $this->scope->getScopeList();
            $this->output
                ->set_content_type("json")
                ->set_output(json_encode($data));
        }

        function add_scope(){
            $data = $this->scope->addScope();
            $this->output
                ->set_content_type("json")
                ->set_output(json_encode($data));
        }

        function get_scope($id = 0){
            $data = $this->scope->getScope($id);
            $this->output
                ->set_content_type("json")
                ->set_output(json_encode($data));
        }

        function edit_scope(){
            $data = $this->scope->editScope();
            $this->output
                ->set_content_type("json")
                ->set_output(json_encode($data));
        }

        public function sub() {
            $this->core_layout->setPageTitle("Scope of Work");
            $this->core_layout->setBodyClass("Scope of Work");
            $this->core_layout->setPrivilegeName("scope_of_work_sub");

            $this->core_layout->addCss('plugins/swal/sweetalert2.min.css', TRUE);
            $this->core_layout->addJs('plugins/swal/sweetalert2.all.min.js', TRUE);

            $this->load->view('core/templates/header');
            $this->load->view('scope/sub');
            $this->load->view('core/templates/footer');
        }

        function get_sub_scope_list(){
            $data = $this->scope->getSubScopeList();
            $this->output
                ->set_content_type("json")
                ->set_output(json_encode($data));
        }
        
        function get_all_scope(){
            $data = $this->scope->getAllScope();
            $this->output
                ->set_content_type("json")
                ->set_output(json_encode($data));
        }
        
        function add_sub_scope(){
            $data = $this->scope->addSubScope();
            $this->output
                ->set_content_type("json")
                ->set_output(json_encode($data));
        }

        function get_sub_scope($id = 0){
            $data = $this->scope->getSubScope($id);
            $this->output
                ->set_content_type("json")
                ->set_output(json_encode($data));
        }

        function edit_sub_scope(){
            $data = $this->scope->editSubScope();
            $this->output
                ->set_content_type("json")
                ->set_output(json_encode($data));
        }
        
        function get_all_item(){
            $data = $this->scope->getAllItem();
            $this->output
                ->set_content_type("json")
                ->set_output(json_encode($data));
        }

        function save_for_approval(){
            $data = $this->scope->saveForApproval();
            $this->output
                ->set_content_type("json")
                ->set_output(json_encode($data));
        }

        function get_sub_temp(){
            $data = $this->scope->getSubTemp();
            $this->output
                ->set_content_type("json")
                ->set_output(json_encode($data));
        }

        function approve_temp(){
            $data = $this->scope->approveTemp();
            $this->output
                ->set_content_type("json")
                ->set_output(json_encode($data));
        }

        function disapprove_temp(){
            $data = $this->scope->disapproveTemp();
            $this->output
                ->set_content_type("json")
                ->set_output(json_encode($data));
        }

        function check_for_approval(){
            $data = $this->scope->checkForApproval();
            $this->output
                ->set_content_type("json")
                ->set_output(json_encode($data));
        }

        function get_scope_logs(){
            $data = $this->scope->getScopeLogs();
            $this->output
                ->set_content_type("json")
                ->set_output(json_encode($data));
        }
        
        function add_tag(){
            $data = $this->scope->addTag();
            $this->output
                ->set_content_type("json")
                ->set_output(json_encode($data));
        }
        
        function get_scope_tags(){
            $data = $this->scope->getScopeTags();
            $this->output
                ->set_content_type("json")
                ->set_output(json_encode($data));
        }
        
        function get_tag($id = 0){
            $data = $this->scope->getTag($id);
            $this->output
                ->set_content_type("json")
                ->set_output(json_encode($data));
        }

        function edit_tag(){
            $data = $this->scope->editTag();
            $this->output
                ->set_content_type("json")
                ->set_output(json_encode($data));
        }

        function get_all_tag(){
            $data = $this->scope->getAllTag();
            $this->output
                ->set_content_type("json")
                ->set_output(json_encode($data));
        }
    }