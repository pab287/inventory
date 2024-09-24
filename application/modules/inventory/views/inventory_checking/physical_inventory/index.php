<div class="m-content">
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">Inventory - Physical Inventory</h3>
                </div>
            </div>
            <div class="m-portlet__head-tools">
                <button class="btn btn-default m-btn m-btn--icon btnView_by_sku"
                        onclick="window.location.assign('<?= base_url('inventory/physical_inventory_list_by_sku') ?>')">
                    <span>
                        <i class="fa fa-qrcode"></i>
                        <span>SKU LISTING</span>
                    </span>
                </button>
            </div>
        </div>
        <div class="m-portlet__body">
            <div class="row">
                <div class="col-xl-2 col-lg-2 col-md-2 col-sm-12 order-2 order-xl-1">
                    <div class="d-flex flex-row">
                        <div class="flex-grow-0 flex-shrink-0">
                            <a class="btn btn-success m-btn m-btn--icon m-btn--square btnNew"
                               href="<?= base_url('inventory/new_physical_inventory') ?>">
                                <span>
                                    <i class="fa fa-plus"></i>
                                    <span>New</span>
                                </span>
                            </a>
                        </div>
                        <div class="form-group ml-2 flex-grow-1 flex-shrink-0">
                            <select name="status" id="status" class="form-control">
                                <option value="-1">All</option>
                                <option value="0">Pending</option>
                                <option value="1">Verified</option>
                                <option value="2">Cancelled</option>
                                <option value="3">Void</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 offset-xl-7 offset-lg-7 offset-md-7 offset-sm-0 order-1 order-xl-2">
                    <div class="m-input-icon m-input-icon--left m-input-icon--right">
                        <input type="text" class="form-control m-input auto-height normal-case-placeholder clearable-search-box"
                               placeholder="Search here...">
                        <span class="m-input-icon__icon m-input-icon__icon--left">
                            <span>
                                <i class="la la-search"></i>
                            </span>
                        </span>
                        <span class="m-input-icon__icon m-input-icon__icon--right clear-search">
                            <span>
                                <i class="la la-close"></i>
                            </span>
                        </span>
                    </div>
                </div>
            </div>

            <div class="table-responsive-sm pt-4">
                <table class="table table-hover table-bordered"
                       width="100%"
                       id="tbl-pi-list">
                    <thead>
                    <tr>
                        <td>REFERENCE No.</td>
                        <td>REMARKS</td>
                        <td>STATUS</td>
                        <td>CREATED BY</td>
                        <td>VERIFIED BY</td>
                        <td>ACTIONS</td>
                    </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" tabindex="-1" role="dialog" id="modal-confirm-physical-inventory">
    <form action="" id="frm-physical-inventory-confirmation">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Modal title</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>Modal body text goes here.</p>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary btnApproval">Yes</button>
                    <button type="button" class="btn btn-danger btnApproval" data-dismiss="modal">No</button>
                </div>
            </div>
        </div>
    </form>
</div>

<?php
	$privilegeName = $this->core_layout->getPrivilegeName();
	$_actions = array();
	if($privilegeName){				
		$actions = $this->core_layout->generatePrivilegeAction();
		if(isset($actions[$privilegeName]) && $actions[$privilegeName]){
			$_actions = $actions[$privilegeName];
		}
		if(isset($actions["global_privileges"]) && $actions["global_privileges"]){
			foreach($actions["global_privileges"] as $privilege){
				if(!in_array($privilege, $_actions)){
					$_actions[] = $privilege;
				}
			}
		}
		
		$defaultPrivileges = $this->core_layout->listXml();
		if($defaultPrivileges){
			foreach($defaultPrivileges as $privilege){
				$nPrivilege = "btn".ucwords(strtolower($privilege));
				if(!in_array($nPrivilege, $_actions)){
					$_actions[] = $nPrivilege;
				}
			}
		}
	}
?>
<script>
	var _actions = <?php echo json_encode($_actions); ?>;
	
	var _currentPage = $(".m-content");
	/* var _buttons = _currentPage.find("button, a.btn"); */
	var _buttons = _currentPage.find("button[type=button].btn, a.btn");
	
	var _modalPage = $(".modal");
	var _modalButtons = _modalPage.find("button[type=submit], button[type=button].btn, a.btn");
	
	var _currentTable = _currentPage.find("table.dataTable");
	if(typeof _buttons !== "undefined"){
		_buttons.each(function(ii, vv){
			var found = false;
			var currentAction = $(vv);
			_actions.forEach(function(value, key){
				currentClass = currentAction.hasClass(value);
				if(currentClass){ found = true; }
			});
			
			if(found == false){ currentAction.remove(); }
		});
	}

	//init validate upload form
    $.validate({
        form: '#form-update_password',
        lang: 'en',
        onSuccess: function (form) {
            $.ajax({
                url: form[0].action,
                type: "POST",
                data: $("#form-update_password").serialize(),
                beforeSend: function () {
                    $(".btn-submit").addClass("m-btn--custom m-loader m-loader--light m-loader--right");
                },
                success: function (data) {
                    if (data.status) {
                        toastr.success(data.msg, "Password update.", 5000);
                    } else {
                        toastr.error(data.msg, "Error updating password.", 5000);
                    }
                    $(".btn-submit").removeClass("m-btn--custom m-loader m-loader--light m-loader--right");

                }
            });
            return false;
        },
    });
	
	if(typeof _modalButtons !== "undefined"){
		_modalButtons.each(function(ii, vv){
			var found = false;
			var currentAction = $(vv);
			_actions.forEach(function(value, key){
				currentClass = currentAction.hasClass(value);
				if(currentClass){ found = true; }
			});
			
			if(found == false){ currentAction.remove(); }
		});
	}
</script>

<script type="text/javascript" src="<?= base_url('assets/js/inventory_checking/physical_inventory.script.js') ?>"></script>