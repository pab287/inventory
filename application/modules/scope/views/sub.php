<?php $actions = $this->core_layout->getCurrentActions(); ?>

<div class="m-content">
    <div class="row">
        <div class="col-lg-12">
            <div class="m-portlet m-portlet--mobile">
                <div class="m-portlet__head">
					<div class="m-portlet__head-caption">
						<div class="m-portlet__head-title">
							<h3 class="m-portlet__head-text">
								Inventory - Sub Scope of Work Masterfile
							</h3>
						</div>
					</div>
					<div class="m-portlet__head-tools" style="position: relative"> 
                        <button type="button" id="notification-approval" class="btn btn-default m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill btnApproving_authority btnApprove" title="Limit for Approval">
                            <i class="la flaticon-bell"></i>
                        </button>

                        <button type="button" id="approval-logs" class="btn btn-default m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill btnApproving_authority btnLogs" title="Approval Trail Logs">
                            <i class="fa flaticon-list-2"></i>
                        </button>
					</div>
				</div>
                <div class="m-portlet__body">
                    <div class="m_datatable m-datatable m-datatable--default m-datatable--loaded m-datatable--scroll">
                        <table class="table table-striped table-bordered" id="table-sub_scope" width="100%">
                            <thead>
                                <tr>
                                    <th>Code</th>
                                    <th>Description</th>
                                    <th>Item Limit</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal-scope_of_work-new" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<form action="<?php echo base_url('scope/add_sub_scope'); ?>" method="POST" id="form-scope-new">
				<div class="modal-header"><h5 class="modal-title">New Scope of Work</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				</div>
				<div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-control-label">Code</label>
                                <input type="text" name="code" class="form-control" data-validation="required" >
                            </div>
                        </div>
                    </div>
					<div class="form-group">
						<label class="form-control-label">Description</label>
                        <textarea name="description" rows="5" class="form-control" data-validation="required"></textarea>
					</div>
                    <div class="form-group mt-5">
                        <label class="form-control-label">Scope of Work</label>
                        <select name="scope" id="scope" class="form-control" data-validation="required"></select>
                    </div>

                    <div id="myRepeatingFields" class="fvrduplicate">
                        <div class="row entry align-items-center">
                            <div class="col-xs-12 col-md-8">
                                <div class="form-group">
                                    <label>Item</label>
                                    <select id="item-1" name="item_field[]" class="form-control" data-validation="required"></select>
                                </div>
                            </div>
                            <div class="col-xs-12 col-md-3">
                                <div class="form-group">
                                    <label>Limit</label>
                                    <input class="form-control" name="limit_field[]" type="number" step="any" style="height: 35px;" data-validation="required">
                                </div>
                            </div>
                            <div class="col-xs-12 col-md-1">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <button type="button" class="btn btn-success btn-sm btnNew btn-add" style="padding: 5px 10px 2px;">
                                        <i class="fa fa-plus" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
				</div>
				<div class="modal-footer">
					<button type="submit" class="btn btn-primary btn-submit btnNew">Save</button>
					<button class="btn btn-danger" data-dismiss="modal">Cancel</button>
				</div>
			</form>
		</div>
	</div>
</div>

<div class="modal fade" id="modal-scope_of_work-edit" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<form action="<?php echo base_url('scope/edit_sub_scope'); ?>" method="POST" id="form-scope-edit">
                <input type="hidden" id="id" name="id" :value="row.id">
				<div class="modal-header"><h5 class="modal-title">Edit Scope of Work</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				</div>
				<div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-control-label">Code</label>
                                <input type="text" name="code" class="form-control" data-validation="required" :value="row.code">
                            </div>
                        </div>
                    </div>
					<div class="form-group">
						<label class="form-control-label">Description</label>
                        <textarea name="description" rows="5" class="form-control" data-validation="required" :value="row.description"></textarea>
					</div>
                    <div class="form-group mt-5">
                        <label class="form-control-label">Scope of Work</label>
                        <select name="scope" id="scope-edit" class="form-control" data-validation="required"></select>
                    </div>

                    <div id="myRepeatingFieldsEdit" class="fvrduplicateEdit">
                        <template v-if="!isEmpty(row.item_limit_meta)">
                            <template v-for="(item, index) in row.item_limit_meta">
                                <div class="row entry align-items-center">
                                    <div class="col-xs-12 col-md-8">
                                        <div class="form-group">
                                            <label>Item</label>
                                            <select :id="'item-edit-' + (index + 1)" class="form-control" data-validation="required" disabled></select>
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-md-3">
                                        <div class="form-group">
                                            <label>Limit</label>
                                            <input class="form-control" name="limit_field[]" type="number" style="height: 35px;" data-validation="required" step="any" :value="item.limit" @blur="checkLimit($event, item)">
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-md-1">
                                        <template v-if="((limit_count - 1) == index)">
                                            <div class="form-group">
                                                <label>&nbsp;</label>
                                                <button type="button" class="btn btn-success btn-sm btnNew btn-add-edit isAdded" style="padding: 5px 10px 2px;">
                                                    <i class="fa fa-plus" aria-hidden="true"></i>
                                                </button>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </template>
                        </template>
                        <template v-else>
                            <div class="row entry align-items-center">
                                <div class="col-xs-12 col-md-8">
                                    <div class="form-group">
                                        <label>Item</label>
                                        <select id="item-edit-1" class="form-control" data-validation="required"></select>
                                    </div>
                                </div>
                                <div class="col-xs-12 col-md-3">
                                    <div class="form-group">
                                        <label>Limit</label>
                                        <input class="form-control" name="limit_field[]" type="number" style="height: 35px;" data-validation="required">
                                    </div>
                                </div>
                                <div class="col-xs-12 col-md-1">
                                    <div class="form-group">
                                        <label>&nbsp;</label>
                                        <button type="button" class="btn btn-success btn-sm btnNew btn-add-edit" style="padding: 5px 10px 2px;">
                                            <i class="fa fa-plus" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                    <div class="form-group">
						<label class="form-control-label">Status</label>
						<div class="m-radio-inline">
							<label class="m-radio">
								<input type="radio" name="status" id="active" value="1" :checked="row.status == 1 ? 'checked' : false">
									Active
								<span></span>
							</label>
							<label class="m-radio">
								<input type="radio" name="status" id="disable" value="0" :checked="row.status == 0 ? 'checked' : false">
									Disable
								<span></span>
							</label>
						</div>
					</div>
				</div>
				<div class="modal-footer">
                    <?php if (in_array('approving_authority', $actions)): ?>
                        <button type="submit" class="btn btn-primary btn-submit btnApproving_authority">Save and Approve</button>
                    <?php else: ?>
                        <button type="submit" class="btn btn-primary btn-submit btnEdit">Save</button>
                    <?php endif; ?>
					<button class="btn btn-danger" data-dismiss="modal">Cancel</button>
				</div>
			</form>
		</div>
	</div>
</div>

<div class="modal fade" id="modal-scope-of-work-approve" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" id="modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">For Approval</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="m_datatable m-datatable m-datatable--default m-datatable--loaded m-datatable--scroll">
                    <table class="table table-striped table-bordered" id="table-sub_temp" width="100%">
                        <colgroup>
                            <col width="30%" />
                            <col width="10%" />
                            <col width="10%" />
                            <col width="10%" />
                            <col width="10%" />
                            <col width="18%" />
                            <col width="5%" />
                        </colgroup>
                        <thead>
                            <th></th>
                            <th></th>
                            <th>Item</th>
                            <th>Limit</th>
                            <th>Original Limit</th>
                            <th>Reason</th>
                            <th>Status</th>
                            <th>Created By</th>
                            <th>Action</th>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal-logs" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" id="modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Trail Logs</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="m_datatable m-datatable m-datatable--default m-datatable--loaded m-datatable--scroll">
                    <table class="table table-striped table-bordered" id="table-logs" width="100%">
                        <colgroup>
                            <col width="20%" />
                            <col width="45%" />
                            <col width="10%" />
                            <col width="10%" />
                            <col width="15%" />
                        </colgroup>
                        <thead>
                            <th>User</th>
                            <th>Description</th>
                            <th>Action</th>
                            <th>Type</th>
                            <th>Date</th>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .bell {
        position: absolute;
        top: 54% !important;
        left: 48% !important;
        transform: translate(-50%, -50%);
        animation-name: bell-ring;
        animation-duration: 2s;
        animation-iteration-count: infinite;
    }

    .swal2-input-label{
        margin: 0 !important;
        font-weight: 700;
    }

    .swal2-textarea{
        margin-top: 5px !important;
    }

    @keyframes bell-ring {
        0% { transform: translate(-50%, -50%); }
        5%, 15% { transform: translate(-50%, -50%) rotate(25deg); }
        10%, 20% { transform: translate(-50%, -50%) rotate(-25deg); }
        25%  { transform: translate(-50%, -50%) rotate(0deg); }
        100% { transform: translate(-50%, -50%) rotate(0deg); }
    }

    @media (min-width: 1244px) {
        #modal-xl {
            max-width: 1563px;
        }
    }
</style>

<script>
    var _currentActions = <?php echo json_encode($actions); ?>;
    var _csrf_token = "<?php echo $this->security->get_csrf_token_name(); ?>";
    var _csrf_hash = "<?php echo $this->security->get_csrf_hash(); ?>";
    var selectedItems = [];
    var selectedItemsEdit = [];

    var table = $("#table-sub_scope").DataTable({
        dom: '<"toolbar">frtlip',
        serverSide: true,
        processing: true,
        ajax: {
            url: "<?php echo base_url("scope/get_sub_scope_list"); ?>",
            type: "post",
            dataType: "json",
            data: {  _csrf_token : _csrf_hash }
        },
        columns: [
            { data: "code", width: '20%' },
            { data: "description" },
            { data: "item_limit_meta", width: '30%',
                render: function(data){
                    let html = ``;

                    html += `<div class="limits">`;
                        html += `<ul class="m-0" style="padding-left: 20px">`;
                            $.each(data, function(index, value){
                                html += `<li>${value.text}: <strong>${value.limit}</strong></li>`;
                            });
                        html += `</ul>`;
                    html += `</div>`;

                    if(jQuery.isEmptyObject(data)){
                        html = 'No Selected Items';
                    }

                    return html;
                }
            },
            { data: 'status',
                render: function(data){
                    var html = ``;
                    html = data == 1 ? '<span class="m-badge m-badge--success m-badge--wide">Active</span>' : '<span class="m-badge m-badge--grey m-danger--wide">Disabled</span>';

                    return html;
                }
            },
            { data: null },
        ],
        columnDefs: [
            {
                data: null,
                defaultContent: "",
                targets: -1,
                orderable: false,
                render: function ( data, type, row, meta ) { return itemDatatableActions(row.id, row.temp); },
            }
        ],
        order: [[ 0, "desc" ]],
        initComplete: function(settings, json){
            if(typeof roleActionUpdate == "function"){ roleActionUpdate(); }
        }
    });

    $("div.toolbar").html('<button type="button" id="inventory_item-new" class="m-portlet__nav-link btn m-btn--square btn-success btnNew" data-toggle="modal" onclick="addScope()"><i class="fa fa-plus"></i> New </button>');
    $('div.toolbar').addClass("mb-3");

    function itemDatatableActions($id, tempCount = 0){
        if($id){
            var _actionButton ="";
            _actionButton += " <button type='button' class='btn btn-default m-btn m-btn--hover-warning m-btn--icon m-btn--icon-only m-btn--pill btnEdit btnEditItem mr-1' data-id='"+$id+"'><i class='la la-edit'></i></button>";
            
            // if(typeof _currentActions !== "undefined" && jQuery.inArray("approving_authority", _currentActions) !== -1){

            //     if (tempCount) {
            //         _actionButton += `<button type="button" class="btn btn-default m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill btnApproving_authority btnApprove" data-id='${$id}'><i class="la flaticon-bell bell"></i></button>`;
            //     }
            // }

            return _actionButton;
        }else{ return false; }
    }

    function addScope(){
        $('#modal-scope_of_work-new').modal();

        select2Scope('#scope', true);
        select2Items('#item-1', true);
    }

    function select2Scope(targetElement , select2Destroy = false, formData = {}){
        const currentTarget = $(targetElement);
        const select2Init = currentTarget.data('select2');

        if(typeof currentTarget !== "undefined" && currentTarget.length == 1){
            if(typeof select2Init !== "undefined"){ currentTarget.select2('destroy'); }
            if(select2Destroy){ currentTarget.empty(); }

            if(typeof formData.parent_id != 'undefined' && formData.parent_id){
                const select2Option = new Option(formData.text, formData.parent_id, false, true);
                currentTarget.html(select2Option);
            }

            currentTarget.select2({
                placeholder: { id: '-1', text: 'Select an option' },
                width: '100%',
                ajax: {
                    url: '<?php echo base_url('scope/get_all_scope'); ?>',
                    delay: 250,
                    processResults: function (data) {
                        return { results: data };
                    }
                }
            }).on("select2:select", function(e){
                var self = $(e.target);
                self.validate();
            });
        }
    }

    $.validate({
        form : '#form-scope-new',
        lang: 'en',
        onSuccess: function(form){
            $.ajax({
                url: form[0].action,
                type: "POST",
                data: $("#form-scope-new").serialize(),
                beforeSend: function(){
                    $(".btn-submit").addClass("m-btn--custom m-loader m-loader--light m-loader--right");
                },
                success: function(data){
                    if(data.state){
                        toastr.success(data.msg, "Notice", 5000);
                    }else{
                        toastr.error(data.msg, "Notice", 5000);
                    }
                    $(".btn-submit").removeClass("m-btn--custom m-loader m-loader--light m-loader--right");
                    $("#modal-scope_of_work-new").modal("hide");
                    table.ajax.reload();

                }
            });

            return false;
        }
    });

    jQuery(document).on("click", ".btnEditItem", function(){
        var _dataId = $(this).data("id");

        if(typeof $('.cloned-item') != 'undefined' && $(".cloned-item").length > 0){
            $(".cloned-item").remove();
        }

        $.ajax({
            url: "<?php echo site_url("scope/get_sub_scope"); ?>" + '/' + _dataId,
            type: "get",
            dataType: "json",
            // data: { id: _dataId },
            success: function(json){
                if(json.response){
                    $("#modal-scope_of_work-edit").modal("show");
                    
                    vmData.row = Object.assign({}, json.data);
                    vmData.limit_count = json.data.item_limit_meta.length;
                    select2Scope('#scope-edit', true, json.data);
                    selectedItemsEdit = [];

                    if(vmData.limit_count > 0){
                        $.each(json.data.item_limit_meta, function(index, value){
                            selectedItemsEdit.push(value.item);
                            setTimeout( function(){
                                select2ItemsEdit('#item-edit-' + (index + 1), true, value, selectedItemsEdit);
                            }, 500);
                        });
                    }else{
                        setTimeout( function(){
                            select2ItemsEdit('#item-edit-1', true);
                        }, 500);
                    }
                    
                    $.validate({
                        form : '#form-scope-edit',
                        lang: 'en',
                        onSuccess : function(form) {
                            let has_deducted = false;
                            var reason = '';

                            if (!vmData.isEmpty(vmData.deducted_items)) {
                                has_deducted = true;
                                var html = ``;

                                html += '<h5 style="text-align: left; ">ITEM(s)</h5>';
                                html += '<ul style="text-align: left; list-style: none; padding: 0 0 5px">';
                                $.each(vmData.deducted_items, function(index, value){
                                    // html += `<li>${value.text}: <strong>${value.limit}</strong></li>`;
                                    html += '<li style="margin-bottom: 10px">';
                                        html += `<p class="m-0">${ value.text.toUpperCase() }</p>`;
                                        html += `<p class="mb-0 mt-0 ml-2"><small><strong>Original Value:</strong> ${value.limit}</small> - <small><strong>Deducted Value:</strong> ${value.new_value}</small></p>`;
                                    html += '</li>';
                                });
                                html += '</ul>';
                                
                                swal.fire({
                                    title: "<h5>Found some item(s) with a deducted limit value. Still want to continue?</h5>",
                                    html: html,
                                    icon: "warning",
                                    showCancelButton: true,
                                    confirmButtonText: "Continue",
                                    confirmButtonColor: "#3085d6",
                                    cancelButtonColor: "#d33",
                                    allowOutsideClick: false,
                                    input: "textarea",
                                    inputLabel: "REASON FOR DEDUCTING THE LIMIT VALUE",
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        if (result.value) {
                                            reason = result.value;
                                            editSub(form, selectedItemsEdit, reason, json);
                                        } else {
                                            Swal.fire({
                                                'title': 'Reason is required.',
                                                'text': 'Updated item limit will not be saved for approval.',
                                                'icon': 'warning'
                                            })
                                        }
                                    }
                                })
                            }

                            if (!has_deducted) {
                                editSub(form, selectedItemsEdit, '', json);
                            }
                            return false;
                        },
                    });
                }else{
                    toastr.error(json.msg, "Error ", 5000);
                }
            }
            
        });	
    });

    function editSub(form, select2ItemsEdit, reason = '', json){
        var _data = $("#form-scope-edit").serialize();

        $.each(selectedItemsEdit, function(index, value){
            _data += "&item_field%5B%5D=" + value;
        });

        if (reason && reason != '') {
            _data += "&reason=" + reason;
        }

        $.ajax({
            url: form[0].action,
            type: "POST",
            data: _data,
            beforeSend: function(){
                $(".btn-submit").addClass("m-btn--custom m-loader m-loader--light m-loader--right");
            },
            success: function(data){
                $(".btn-submit").removeClass("m-btn--custom m-loader m-loader--light m-loader--right");

                if(data.state){
                    toastr.success(data.msg, "Notice", 5000);

                    $("#modal-scope_of_work-edit").modal("hide");
                    table.ajax.reload();
                    vmData.row = Object.assign({});

                }else{
                    toastr.error(data.msg, "Notice", 5000);

                    if (typeof data.data !== 'undefined' && data.data) {
                        
                        Swal.fire({
                            title: "<h5>Found some item(s) with pending approval. Still want to continue?</h5>",
                            html: data.message,
                            icon: "question",
                            showCancelButton: true,
                            confirmButtonText: "Continue",
                            confirmButtonColor: "#3085d6",
                            cancelButtonColor: "#d33",
                            allowOutsideClick: false
                        }).then((result) => {
                            if (result.isConfirmed) {
                                $.ajax({
                                    url: '<?=base_url('scope/save_for_approval') ?>',
                                    type: 'POST',
                                    datatype: 'JSON',
                                    data: {
                                        _csrf_token : _csrf_hash,
                                        data: data.data,
                                        id: json.data.id
                                    },
                                    beforeSend: function(){
                                        $(".btn-submit").addClass("m-btn--custom m-loader m-loader--light m-loader--right");
                                    },
                                    success: function(response){
                                        $(".btn-submit").removeClass("m-btn--custom m-loader m-loader--light m-loader--right");

                                        if (response.state) {
                                            toastr.success(response.msg, "Notice", 5000);

                                            $("#modal-scope_of_work-edit").modal("hide");
                                            table.ajax.reload();
                                            vmData.row = Object.assign({});
                                        } else {
                                            toastr.error(response.msg, "Notice", 5000);
                                        }
                                    }
                                });
                            } else {
                                Swal.fire({
                                    'title': 'Cancelled',
                                    'text': 'Updated item limit will not be saved for approval.',
                                    'icon': 'error'
                                })
                            }
                        });
                    }
                }
                
            }
        });
    }

    $('#number-only').keypress( function(e){
        var charCode = (e.which) ? e.which : e.keyCode    
    
        if (String.fromCharCode(charCode).match(/[^0-9]/g)){
            return false;     
        }
    });
    
    $('#number-only-edit').keypress( function(e){
        var charCode = (e.which) ? e.which : e.keyCode    
    
        if (String.fromCharCode(charCode).match(/[^0-9]/g)){
            return false;     
        }
    });

    function select2Items(targetElement, select2Destroy = false, formData = {}){
        const currentTarget = $(targetElement);
        const select2Init = currentTarget.data('select2');

        if(typeof currentTarget !== "undefined" && currentTarget.length == 1){
            if(typeof select2Init !== "undefined"){ currentTarget.select2('destroy'); }
            if(select2Destroy){ currentTarget.empty();  currentTarget.off('select2:select'); }

            currentTarget.select2({
                placeholder: { id: '-1', text: 'Select an option' },
                width: '100%',
                ajax: {
                    url: '<?php echo base_url('scope/get_all_item'); ?>',
                    data: function(params){
                        var query = {
                            items: formData,
                            q: params.term
                        }

                        return query;
                    },
                    delay: 250,
                    processResults: function (data) {
                        return { results: data };
                    }
                },
                dropdownParent: $("#myRepeatingFields")
            }).on("select2:select", function(e){
                var self = $(e.target);
                self.validate();

                selectedItems.push(e.params.data.id);
            });

            if(select2Destroy == false){ currentTarget.val("").trigger("change"); }
        }
    }
    
    function select2ItemsEdit(targetElement, select2Destroy = false, formData = {}, selected = {}){
        const currentTarget = $(targetElement);
        const select2Init = currentTarget.data('select2');

        if(typeof currentTarget !== "undefined" && currentTarget.length == 1){
            if(typeof select2Init !== "undefined"){ currentTarget.select2('destroy'); }
            if(select2Destroy){ currentTarget.empty();  currentTarget.off('select2:select'); }

            if(typeof formData.item != 'undefined' && formData.item){
                const option = new Option(formData.text, formData.item, true, true);
                currentTarget.html(option);
            }

            currentTarget.select2({
                placeholder: { id: '-1', text: 'Select an option' },
                width: '100%',
                ajax: {
                    url: '<?php echo base_url('scope/get_all_item'); ?>',
                    data: function(params){
                        var query = {
                            items: selected,
                            q: params.term
                        }

                        return query;
                    },
                    delay: 250,
                    processResults: function (data) {
                        return { results: data };
                    }
                },
                dropdownParent: $("#myRepeatingFieldsEdit")
            }).on("select2:select", function(e){
                var self = $(e.target);
                self.validate();

                selectedItemsEdit.push(e.params.data.id);
            });

            if(select2Destroy == false){ currentTarget.val("").trigger("change"); }
        }
    }

    var count = 1;
    $(document).on('click', '.btn-add', function(e) {
        e.preventDefault();
        count = count + 1;

        var controlForm = $('.fvrduplicate:first'),
            currentEntry = $(this).parents('.entry:first'),
            newEntry = $(currentEntry.clone()).appendTo(controlForm);
        
        if(newEntry.find('.select2.select2-container').length > 0){
            newEntry.find('.select2.select2-container').remove();
        }

        newEntry.find('input').val('');
        newEntry.find('select').removeAttr('id').attr('id', 'item-' + count);
        select2Items('#item-' + count, true, selectedItems);

        controlForm.find('.entry:not(:last) .btn-add')
            .removeClass('btn-add').addClass('btn-remove')
            .removeClass('btn-success').addClass('btn-danger')
            .html('<i class="fa fa-minus" aria-hidden="true"></i>');
    }).on('click', '.btn-remove', function(e) {
        e.preventDefault();

        var toRemove = $(this).parents('.entry:first').find('select').val();
        var index = getIndex(selectedItems, toRemove);
        selectedItems.splice(index, 1);

        $(this).parents('.entry:first').remove();
        return false;
    });

    var vmData = new Vue({
        el: "#modal-scope_of_work-edit",
        data: { row: {}, limit_count: 0, deducted_items: [] },
        methods: {
            isEmpty(arr){
                return jQuery.isEmptyObject(arr) ? true : false;
            }, checkLimit(e, arr){
                var instance = this;
                var val = e.target.value;

                if (typeof _currentActions !== "undefined" && jQuery.inArray("approving_authority", _currentActions) == -1) {
                    if (parseFloat(val) < parseFloat(arr.limit)) {
                        var total_remaining = parseFloat(arr.limit) - parseFloat(arr.issued_qty);

                        if (parseFloat(val) > parseFloat(total_remaining) && parseFloat(arr.issued_qty) > 0) {

                            swal.fire({
                                title: 'Cannot exceed total remaining quantity.',
                                text: 'Remaining quantity: ' + total_remaining,
                                icon: 'warning',
                                showConfirmButton: true,
                            });
                            
                            $(e.target).val(arr.limit);
                        } else {
                            if (!instance.hasDuplicate(instance.deducted_items, arr.item)){
                                arr.new_value = val;
                                instance.deducted_items.push(arr);
                            } else {
                                var index = instance.getIndex(instance.deducted_items, arr.item);
                                
                                arr.new_value = val;
                                instance.deducted_items[index] = arr;
                            }
                        }
                    }
                } else {
                    if (parseFloat(val) < parseFloat(arr.limit)) {
                        var total_remaining = parseFloat(arr.limit) - parseFloat(arr.issued_qty);

                        if (parseFloat(val) > parseFloat(total_remaining) && parseFloat(arr.issued_qty) > 0) {
                            swal.fire({
                                title: 'Cannot exceed total remaining quantity.',
                                text: 'Remaining quantity: ' + total_remaining,
                                icon: 'warning',
                                showConfirmButton: true,
                            });
                            
                            $(e.target).val(arr.limit);
                        }
                    }
                }
            }, hasDuplicate(arr, val){
                for (const obj of arr) {
                    if (parseInt(obj.item) == parseInt(val)) {
                        return true;
                    }
                }

                return false;
            }, getIndex(arr, val){
                var index; 
        
                arr.findIndex(function (entry, i) { 
                    if (entry.item == val) { 
                        index = i; 
                        return true; 
                    } 
                }); 
                
                return index;
            }
        }
    });

    var editcount = 1;
    $(document).on('click', '.btn-add-edit', function(e) {
        e.preventDefault();

        editcount = editcount > vmData.limit_count ? editcount + 1 : editcount + vmData.limit_count;

        var controlForm = $('.fvrduplicateEdit:first'),
            currentEntry = $(this).parents('.entry:first'),
            newEntry = $(currentEntry.clone()).appendTo(controlForm);
        
        if(newEntry.find('.select2.select2-container').length > 0){
            newEntry.find('.select2.select2-container').remove();
        }

        newEntry.find('input').val('');
        newEntry.find('select').removeAttr('id').attr('id', 'item-edit-' + editcount).prop('disabled', false);
        newEntry.addClass('cloned-item');
        newEntry.find('button').removeClass("isAdded");
        select2ItemsEdit('#item-edit-' + editcount, true, {}, selectedItemsEdit);

        controlForm.find('.entry:not(:last) .btn-add-edit:not(.isAdded)')
            .removeClass('btn-add-edit').addClass('btn-remove-edit')
            .removeClass('btn-success').addClass('btn-danger')
            .html('<i class="fa fa-minus" aria-hidden="true"></i>');
        
        controlForm.find('.btn-add-edit.isAdded').hide();
    }).on('click', '.btn-remove-edit', function(e) {
        e.preventDefault();

        var toRemove = $(this).parents('.entry:first').find('select').val() ?? false;

        if (toRemove) {
            var index = getIndex(selectedItemsEdit, toRemove);
            selectedItemsEdit.splice(index, 1);
        }

        $(this).parents('.entry:first').remove();
        return false;
    });

    function getIndex(arr, val){
        var index; 
  
        arr.findIndex(function (entry, i) { 
            if (entry == val) { 
                index = i; 
                return true; 
            } 
        }); 
        
        return index;
    }

    $(document).on('click', '.btnApprove', function(e){
        $("#modal-scope-of-work-approve").modal();
        tempTable.ajax.reload();
    });

    var tempTable = $("#table-sub_temp").DataTable({
        deferLoading: true,
        serverSide: true,
        processing: true,
        destroy: true,
        retrieve: true,
        ajax: {
            url: "<?php echo base_url("scope/get_sub_temp"); ?>",
            type: "post",
            dataType: "json",
            data: function (d) {
                d.csrf_token = _csrf_hash;

                return d;
            }
        },
        order: [[ 1, "desc" ]],
        columns: [
            { data: 'sub_scope', visible: false },
            { data: 'created_at', visible: false },
            { data: 'item', width: '40%' },
            { data: 'limit', width: '13%' },
            { data: 'original_value', width: '13%' },
            { data: 'reason', width: '10%',
                render: function (data) {
                    return data ?? ' --- ';
                }
            },
            { data: 'status', width: '10%', 
                render: function (data) {
                   return tableStatus(data);
                }
            },
            { data: 'firstname', width: '18%',
                render: function(data, type, row, meta){
                    html = ``;

                    html += `<p class="m-0"><strong>${row.name}</strong></p>`;
                    html += `<p class="m-0">${ moment(row.created_at).format('LLL') }</p>`;

                    return html;
                }
            },
            { data: null, width: '5%',
                render: function(data, type, row, meta) {
                    var html = ``;
                    var item = JSON.stringify(Object.assign({}, {'item': row.item, 'item_id': row.item_id, 'sub_id': row.sub_id }));

                    html += `<button type="button" id="approve" class="btn btn-default m-btn m-btn--hover-success m-btn--icon m-btn--icon-only m-btn--pill btnApproving_authority mr-1" data-id="${row.id}" data-item='${item}'><i class="fa fa-thumbs-up"></i></button>`;

                    html += `<button type="button" id="disapprove" class="btn btn-default m-btn m-btn--hover-danger m-btn--icon m-btn--icon-only m-btn--pill btnApproving_authority" data-id="${row.id}" data-item='${item}'><i class="fa fa-thumbs-down"></i></button>`;

                    return html;
                }
            }
        ],
        drawCallback: function(settings){
            var api = this.api();
            var rows = api.rows({ page: 'current' }).nodes();
            var last = null;
    
            api.column(0, { page: 'current' }).data().each(function (group, i) {
                if (last !== group) {
                    $(rows).eq(i).before(
                        '<tr class="group">' +
                            '<td colspan="7">' +
                                'SUB SCOPE OF WORK: ' +group +
                            '</td>' +
                        '</tr>'
                    );

                    last = group;
                }
            });
        }
    });

    function tableStatus(data){
        switch(data) {
            case 1:
                html = '<span class="m-badge m-badge--success m-badge--wide text-white">Approved</span>';
                break;
            case 2:
                html = '<span class="m-badge m-badge--danger m-badge--wide text-white">Disapproved</span>';
                break;
            case 3:
                html = '<span class="m-badge m-badge--metal m-badge--wide text-white">Cancelled</span>';
                break;
            default:
                html = '<span class="m-badge m-badge--warning m-badge--wide text-white">Pending</span>';
                break;
        }

        return html;
    }

    $(document).on('click', '#approve', function(){
        var id = $(this).data('id');
        var item = $(this).data('item');

        var html = '';

        html += '<p>You are about to approve a new limit. Do you want to continue?</p>';
        html += '<small><strong class="text-danger">Note:</strong> All item <strong>`' + item.item.toUpperCase() + '`</strong> with the same status of <strong class="text-warning">`PENDING`</strong> will be <strong class="text-danger">CANCELLED</strong>.</small>';

        swal.fire({
            title : 'Are you sure?',
            html : html,
            icon : 'question',
            showCancelButton: true,
            confirmButtonText: "Approve",
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            allowOutsideClick: false
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url : '<?=base_url('scope/approve_temp') ?>',
                    type : 'POST',
                    datatype: 'JSON',
                    data: {
                        _csrf_token : _csrf_hash,
                        id: id,
                        item_id : item.item_id,
                        status: 1,
                        sub_id: item.sub_id
                    },
                    beforeSend: function (){
                        $(".btn-submit").addClass("m-btn--custom m-loader m-loader--light m-loader--right");
                    },
                    success: function (response) {
                        if (response.state) {
                            swal.fire({
                                title : 'Success',
                                text : response.msg,
                                icon : 'success',
                                timer : 2000,
                                showConfirmButton : false
                            });

                            checkForApproval();
                            tempTable.ajax.reload();
                            table.ajax.reload();
                        } else {
                            toastr.error(response.msg, "Approve Error.", {timeOut: 10000});
                        }
                    }
                })
            }
        })
    });

    $(document).on('click', '#disapprove', function(){
        var id = $(this).data('id');
        var item = $(this).data('item');

        var html = '';

        html += '<p>You are about to disapprove a new limit. Do you want to continue?</p>';

        swal.fire({
            title : 'Are you sure?',
            html : html,
            icon : 'question',
            showCancelButton: true,
            confirmButtonText: "Disapprove",
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            allowOutsideClick: false
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url : '<?=base_url('scope/disapprove_temp') ?>',
                    type : 'POST',
                    datatype: 'JSON',
                    data: {
                        _csrf_token : _csrf_hash,
                        id: id,
                        item_id : item.item_id,
                        status: 2,
                        sub_id: item.sub_id
                    },
                    beforeSend: function (){
                        $(".btn-submit").addClass("m-btn--custom m-loader m-loader--light m-loader--right");
                    },
                    success: function (response) {
                        if (response.state) {
                            swal.fire({
                                title : 'Success',
                                text : response.msg,
                                icon : 'success',
                                timer : 2000,
                                showConfirmButton : false
                            });

                            checkForApproval();
                            tempTable.ajax.reload();
                        } else {
                            toastr.error(response.msg, "Disapprove Error.", {timeOut: 10000});
                        }
                    }
                })
            }
        })
    });
    
    if(typeof _currentActions !== "undefined" && jQuery.inArray("approving_authority", _currentActions) !== -1){
        checkForApproval();
    }

    function checkForApproval() {
        $.ajax({
            url: '<?=base_url('scope/check_for_approval') ?>',
            type: 'GET',
            datatype: 'JSON',
            success: function (response) {
                if (response.count > 0) {
                    $("#notification-approval i").addClass("bell");
                    $("#notification-approval").show();
                } else {
                    $("#notification-approval i").removeClass("bell");
                    $("#notification-approval").hide();
                }
            }
        })
    }

    $(document).ready(function() {
        $(window).keydown(function(event){
            if( (event.keyCode == 13)) {
                event.preventDefault();
                return false;
            }
        });
    });

    $(document).on('click', '#approval-logs', function(){

        $("#modal-logs").modal();
        logTable.ajax.reload();
    });
    
    var logTable = $("#table-logs").DataTable({
        deferLoading: true,
        serverSide: true,
        processing: true,
        destroy: true,
        retrieve: true,
        ajax: {
            url: "<?php echo base_url("scope/get_scope_logs"); ?>",
            type: "post",
            dataType: "json",
            data: function (d) {
                d.csrf_token = _csrf_hash;

                return d;
            }
        },
        order: [[ 4, "desc" ]],
        columns: [
            { data: "name", },
            { data: "log_message", },
            { data: "user_action", },
            { data: "type", },
            { data: "created_at", 
                render: function (data) {
                   return moment(data).format('LLL');
                }
            },
        ]
    });
</script>