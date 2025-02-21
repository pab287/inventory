<?php $actions = $this->core_layout->getCurrentActions(); ?>

<style>
    .closed-icon {
        transform: rotate(0);
    }

    .opened-icon {
        transform: rotate(90deg);
    }

    i {
        transition: transform 0.25s ease;
    }

    .shown-tr {
        /* background-color: #fff !important; */
    }
</style>

<div class="m-content">
    <div class="row">
        <div class="col-lg-12">
            <div class="m-portlet m-portlet--mobile">
                <div class="m-portlet__head">
					<div class="m-portlet__head-caption">
						<div class="m-portlet__head-title">
							<h3 class="m-portlet__head-text">
								Inventory - Scope of Work Masterfile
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
                                <th></th>
                                <th>Code</th>
                                <th>Description</th>
                                <th>Sub Scope Count <i class="fa fa-question-circle" title="Number of Sub Scope tagged to the parent scope"></i></th>
                                <th>Project Tags</th>
                                <th>Status</th>
                                <th>Action</th>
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
			<form action="<?php echo base_url('scope/add_scope'); ?>" method="POST" id="form-scope-new">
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
			<form action="<?php echo base_url('scope/edit_scope'); ?>" method="POST" id="form-scope-edit">
                <input type="hidden" id="id" name="id">
				<div class="modal-header"><h5 class="modal-title">Edit Scope of Work</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				</div>
				<div class="modal-body">
					<div class="form-group">
						<label class="form-control-label">Code</label>
						<input type="text" id="edit-code" name="code" class="form-control" data-validation="required">
					</div>
					<div class="form-group">
						<label class="form-control-label">Description</label>
                        <textarea name="description"  id="edit-description" rows="5" class="form-control" data-validation="required"></textarea>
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
        order: [[1, "desc"]],
        ajax: {
            url: "<?php echo base_url("scope/get_scope_list"); ?>",
            type: "post",
            dataType: "json",
            data: {  _csrf_token : _csrf_hash }
        },
        columns: [
            { data: null, orderable: false, className: "dt-column-center dt-control", width: "4%", defaultContent: '', visible: false,
                render: function(data, type, row, meta){
                    var hasSub = row.subs.length > 0 ? 'class="fa fa-caret-right closed-icon text-success" style="font-size: 23px !important"' : 'class="fa fa-square closed-icon text-danger" style="font-size: 12px !important"';
                    return `<i ${hasSub} title="${row.subs.length > 0 ? 'Show Current Sub Scope of Work' : 'No Current Sub Scope of Work'}"></i>`;
                }
            },
            { data: "code", width: '20%' },
            { data: "description"},
            { data: null, orderable: false,
                render: function(data, type, row, meta){
                    return row.subs.length;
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
        rowCallback: function(row, data, index){
            var td = $(row).find('.dt-control');

            var isClickable = data.subs.length > 0 ? 'clickable' : '';
            td.addClass(isClickable);
        },
        initComplete: function(settings, json){
            if(typeof roleActionUpdate == "function"){ roleActionUpdate(); }
        }
    });

    $("div.toolbar").html('<button type="button" id="inventory_item-new" class="m-portlet__nav-link btn m-btn--square btn-success btnNew" data-toggle="modal" data-target="#modal-scope_of_work-new"><i class="fa fa-plus"></i> New </button>');
    $('div.toolbar').addClass("mb-3");

    function itemDatatableActions($id){
        if($id){
            var _actionButton ="";
            if(typeof _currentActions !== "undefined" && jQuery.inArray("edit", _currentActions) !== -1){
                _actionButton += " <button type='button' class='btn btn-default m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill btnEdit btnEditItem' data-id='"+$id+"'><i class='la la-edit'></i></button>";				
            }

            return _actionButton;
        }else{ return false; }
    }

    $.validate({
        form : '#form-scope-new',
        lang: 'en',
        onSuccess : function(form) {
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
        },
    });

    jQuery(document).on("click", ".btnEditItem", function(){
        var _dataId = $(this).data("id");

        $.ajax({
            url: "<?php echo site_url("scope/get_scope"); ?>" + '/' + _dataId,
            type: "get",
            dataType: "json",
            // data: { id: _dataId },
            success: function(json){
                if(json.response){
                    $("#modal-scope_of_work-edit").modal("show");
                    
                    $("#form-scope-edit input[name=id]").val(json.data.id);
                    $("#form-scope-edit input[name=code]").val(json.data.code);
                    $("#form-scope-edit textarea[name=description]").val(json.data.description);

                    if(json.data.status == 1){
                        $("#active").prop("checked", true);
                    }else{
                        $("#disable").prop("checked", true);
                    }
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

    table.on('click', 'tbody td.dt-control.clickable', function () {
        var tr = $(this).closest('tr');
        var row = table.row( tr );
        var td = tr.find('td.dt-control');

        var data = row.data();

        if ( row.child.isShown() ) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');

            td.find('i').removeClass('opened-icon').addClass('closed-icon');
        } else {
            // Open this row
            row.child( format(data) ).show();
            tr.addClass('shown');
            tr.next().addClass('shown-tr');

            td.find('i').removeClass('closed-icon').addClass('opened-icon');
        }
    });

    function format ( d ) {
        var html = ``;

        html += '<table id="subs" class="table table-striped table-bordered dataTable no-footer" width="100%">';
            html += '<thead>';
                html += '<tr style="background: #fff !important">';
                    html += '<th width="10%">Code</th>';
                    html += '<th width="50%">Description</th>';
                    html += '<th width="40%">Item Limits</th>';
                html += '</tr>';
            html += '</thead>';
            html += '<tbody>';
                $.each(d.subs, function(index, item){
                    html += `<tr class="${index % 2 != 0 ? 'odd' : 'even'}">`;
                        html += '<td>'+item.code+'</td>';
                        html += '<td>'+item.description+'</td>';
                        html += '<td>';
                            html += '<ul style="padding: 0 0 0 16px !important">';
                            $.each(item.item_limit_meta, function(i, v){
                                html += '<li class="m-0">'+v.text+': <strong>'+v.limit+'</strong></li>';
                            })
                            html += '</ul>';
                        html += '</td>';
                    html += '</tr>';
                });
            html += '</tbody>';
        html += '</table>';

        return html;
    }
</script>