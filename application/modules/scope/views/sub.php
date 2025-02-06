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
                                    <input class="form-control" name="limit_field[]" type="number" style="height: 35px;" data-validation="required">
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
					<button type="submit" class="btn btn-primary btn-submit btnSave">Save</button>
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
                                            <input class="form-control" name="limit_field[]" type="number" style="height: 35px;" data-validation="required" :value="item.limit" @blur="checkLimit($event, item.limit)">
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
    var selectedItems = [];
    var selectedItemsEdit = [];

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
                render: function ( data, type, row, meta ) { return itemDatatableActions(row.id); },
            }
        ],
        order: [[ 0, "desc" ]],
        initComplete: function(settings, json){
            if(typeof roleActionUpdate == "function"){ roleActionUpdate(); }
        }
    });

    $("div.toolbar").html('<button type="button" id="inventory_item-new" class="m-portlet__nav-link btn m-btn--square btn-success btnNew" data-toggle="modal" onclick="addScope()"><i class="fa fa-plus"></i> New </button>');
    $('div.toolbar').addClass("mb-3");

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
                            var data = $("#form-scope-edit").serialize();

                            $.each(selectedItemsEdit, function(index, value){
                                data += "&item_field%5B%5D=" + value;
                            });

                            $.ajax({
                                url: form[0].action,
                                type: "POST",
                                data: data,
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
                                    vmData.row = Object.assign({});
                                }
                            });
                            return false;
                        },
                    });
                }else{
                    toastr.error(json.msg, "Error ", 5000);
                }
            }
            
        });	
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
        data: { row: {}, limit_count: 0 },
        methods: {
            isEmpty(arr){
                return jQuery.isEmptyObject(arr) ? true : false;
            }, checkLimit(e, original_limit){
                var val = e.target.value;

                if (val < original_limit) {
                    toastr.error("New limit must be greater than " + original_limit, "Error ", 5000);

                    $(e.target).val(original_limit);
                    return false;
                }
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
</script>