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
					<div class="m-portlet__head-tools">
					</div>
				</div>
                <div class="m-portlet__body">
                    <div class="m_datatable m-datatable m-datatable--default m-datatable--loaded m-datatable--scroll">
                        <table class="table table-striped table-bordered" id="table-inventory_category" width="100%">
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
	<div class="modal-dialog modal-m" role="document">
		<div class="modal-content">
			<form action="<?php echo base_url('scope/add_sub_scope'); ?>" method="POST" id="form-scope-new">
				<div class="modal-header"><h5 class="modal-title">New Scope of Work</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				</div>
				<div class="modal-body">
					<div class="form-group">
						<label class="form-control-label">Code</label>
						<input type="text" name="code" class="form-control" data-validation="required" >
					</div>
					<div class="form-group">
						<label class="form-control-label">Description</label>
                        <textarea name="description" rows="5" class="form-control" data-validation="required"></textarea>
					</div>
                    <div class="form-group">
                        <label class="form-control-label">Scope of Work</label>
                        <select name="scope" id="scope" class="form-control" data-validation="required"></select>
                    </div>

                    <div id="myRepeatingFields" class="fvrduplicate">
                        <div class="row entry align-items-center">
                            <div class="col-xs-12 col-md-6">
                                <div class="form-group">
                                    <label>Item</label>
                                    <select id="item-1" name="item_field[]" class="form-control" data-validation="required"></select>
                                </div>
                            </div>
                            <div class="col-xs-12 col-md-4">
                                <div class="form-group">
                                    <label>Limit</label>
                                    <input class="form-control" name="limit_field[]" type="text" style="height: 35px;" data-validation="required">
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
                    <!-- <div class="form-group">
						<label class="form-control-label">Item Limit</label>
						<input type="text" id="number-only" name="item_limit" class="form-control" data-validation="required">
					</div> -->
                    <!-- <div class="form-group row mb-0">
                        <div class="col-md-6">
                            <label for="">Limit Items:</label>
                        </div>
                        <div class="col-md-6 text-right">
                            <button type="button" id="btn-repeat" class="btn btn-success btnNew btn-sm">Add</button>
                        </div>
                    </div> -->
                    <!-- <div id="repeater" class="duplicate">
                        <div class="row align-items-center entry">
                            <div class="form-group col-md-6">
                                <label class="form-control-label">Item</label>
                                <select id="" class="form-control" data-validation="required">>
                                    <option value="">Select Item</option>
                                </select>
                            </div>
                            <div class="form-group col-md-4">
                                <label class="form-control-label">Limit</label>
                                <input type="text" id="number-only" name="item_limit" class="form-control" data-validation="required">
                            </div>
                            <div class="form-group col-md-2 mb-0" style="margin-top: 10px">
                                <span class="remove-meu svg-icon svg-icon-danger svg-icon-2hx" id="remove" data-row="row_2">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <rect opacity="0.3" x="2" y="2" width="20" height="20" rx="5" fill="currentColor"></rect>
                                        <rect x="7" y="15.3137" width="12" height="2" rx="1" transform="rotate(-45 7 15.3137)" fill="currentColor"></rect>
                                        <rect x="8.41422" y="7" width="12" height="2" rx="1" transform="rotate(45 8.41422 7)" fill="currentColor"></rect>
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </div> -->
				</div>
				<div class="modal-footer">
					<button type="submit" class="btn btn-primary btn-submit btnSave">Save</button>
					<button class="btn btn-danger" data-dismiss="modal">Cancel</button>
				</div>
			</form>
		</div>
	</div>
</div>

<div class="modal fade" id="modal-scope_of_work-edit" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-m" role="document">
		<div class="modal-content">
			<form action="<?php echo base_url('scope/edit_sub_scope'); ?>" method="POST" id="form-scope-edit">
                <input type="hidden" id="id" name="id">
				<div class="modal-header"><h5 class="modal-title">Edit Scope of Work</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				</div>
				<div class="modal-body">
					<div class="form-group">
						<label class="form-control-label">Code</label>
						<input type="text" name="code" class="form-control" data-validation="required" >
					</div>
					<div class="form-group">
						<label class="form-control-label">Description</label>
                        <textarea name="description" rows="5" class="form-control" data-validation="required"></textarea>
					</div>
                    <div class="form-group">
                        <label class="form-control-label">Scope of Work</label>
                        <select name="scope" id="scope-edit" class="form-control" data-validation="required"></select>
                    </div>
                    <div class="form-group">
						<label class="form-control-label">Item Limit</label>
						<input type="text" id="number-only-edit" name="item_limit" class="form-control" data-validation="required">
					</div>

                    <div class="form-group">
						<label class="form-control-label">Status</label>
						<div class="m-radio-inline">
							<label class="m-radio">
								<input type="radio" name="status" id="active" value="1">
									Active
								<span></span>
							</label>
							<label class="m-radio">
								<input type="radio" name="status" id="disable" value="0">
									Disable
								<span></span>
							</label>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="submit" class="btn btn-primary btn-submit btnSave">Save</button>
					<button class="btn btn-danger" data-dismiss="modal">Cancel</button>
				</div>
			</form>
		</div>
	</div>
</div>

<script>
    var _currentActions = <?php echo json_encode($actions); ?>;
    var _csrf_token = "<?php echo $this->security->get_csrf_token_name(); ?>";
    var _csrf_hash = "<?php echo $this->security->get_csrf_hash(); ?>";

    var table = $("table").DataTable({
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
            { data: "item_limit_meta" },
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
                render: function ( data, type, row, meta ) { return itemDatatableActions(row.id); },
            }
        ],
        order: [[ 0, "desc" ]],
        initComplete: function(settings, json){
            if(typeof roleActionUpdate == "function"){ roleActionUpdate(); }
        }
    });

    $("div.toolbar").html('<button type="button" id="inventory_item-new" class="m-portlet__nav-link btn m-btn--square btn-success btnNew" data-toggle="modal" onclick="addScope()"><i class="fa fa-plus"></i> New </button>');

    function itemDatatableActions($id){
        if($id){
            var _actionButton ="";
            if(typeof _currentActions !== "undefined" && jQuery.inArray("edit", _currentActions) !== -1){
                _actionButton += " <button type='button' class='btn btn-default m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill btnEditItem' data-id='"+$id+"'><i class='la la-edit'></i></button>";				
            }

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

        $.ajax({
            url: "<?php echo site_url("scope/get_sub_scope"); ?>" + '/' + _dataId,
            type: "get",
            dataType: "json",
            // data: { id: _dataId },
            success: function(json){
                if(json.response){
                    $("#modal-scope_of_work-edit").modal("show");
                    
                    $("#form-scope-edit input[name=id]").val(json.data.id);
                    $("#form-scope-edit input[name=code]").val(json.data.code);
                    $("#form-scope-edit textarea[name=description]").val(json.data.description);
                    $("#form-scope-edit input[name=item_limit]").val(json.data.item_limit);

                    if(json.data.status == 1){
                        $("#active").prop("checked", true);
                    }else{
                        $("#disable").prop("checked", true);
                    }

                    select2Scope('#scope-edit', true, json.data);
                }else{
                    toastr.error(json.msg, "Error ", 5000);
                }
            }
            
        });	
    });

    $.validate({
        form : '#form-scope-edit',
        lang: 'en',
        onSuccess : function(form) {
            $.ajax({
                url: form[0].action,
                type: "POST",
                data: $("#form-scope-edit").serialize(),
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
                    $("#modal-scope_of_work-edit").modal("hide");
                    table.ajax.reload();

                }
            });
            return false;
        },
    });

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

    function select2Items(targetElement, select2Destroy = false){
        const currentTarget = $(targetElement);
        const select2Init = currentTarget.data('select2');

        if(typeof currentTarget !== "undefined" && currentTarget.length == 1){
            if(typeof select2Init !== "undefined"){ currentTarget.select2('destroy'); }
            if(select2Destroy){
                currentTarget.empty(); 
                currentTarget.off('select2:select');
            }

            currentTarget.select2({
                placeholder: { id: '-1', text: 'Select an option' },
                width: '100%',
                ajax: {
                    url: '<?php echo base_url('scope/get_all_item'); ?>',
                    delay: 250,
                    processResults: function (data) {
                        return { results: data };
                    }
                },
                dropdownParent: $("#modal-scope_of_work-new")
            }).on("select2:select", function(e){
                var self = $(e.target);
                self.validate();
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
        select2Items('#item-' + count, true);

        controlForm.find('.entry:not(:last) .btn-add')
            .removeClass('btn-add').addClass('btn-remove')
            .removeClass('btn-success').addClass('btn-danger')
            .html('<i class="fa fa-minus" aria-hidden="true"></i>');
    }).on('click', '.btn-remove', function(e) {
        e.preventDefault();
        $(this).parents('.entry:first').remove();
        return false;
    });
</script>