<?php $actions = $this->core_layout->getCurrentActions(); ?>
<div class="m-content">
	<div class="row">
		<div class="col-lg-12">
			<!--begin::Portlet-->
			<div class="m-portlet m-portlet--mobile">
				<div class="m-portlet__head">
					<div class="m-portlet__head-caption">
						<div class="m-portlet__head-title">
							<h3 class="m-portlet__head-text">
								Inventory - Category Masterfile
							</h3>
						</div>
					</div>
					<div class="m-portlet__head-tools">
					</div>
				</div>
				<div class="m-portlet__body">
					<!--begin: Datatable -->
						<div class="m_datatable m-datatable m-datatable--default m-datatable--loaded m-datatable--scroll">
							<table class="table table-striped table-bordered" id="table-inventory_category" width="100%">
								<thead>
									<tr>
										<th>Name</th>
										<th>Status</th>
										<th>Action</th>
									</tr>
								</thead>
								<tbody>	
								</tbody>
							</table>
						</div>
					<!--end: Datatable -->
				</div>
			</div>
			<!--end::Portlet-->
		</div>
	</div>
</div>

<div class="modal fade" id="modal-inventory_category-new" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-m" role="document">
		<div class="modal-content">
			<form action="<?php echo base_url('inventory/add_category'); ?>" method="POST" id="form-category-new">
				<div class="modal-header"><h5 class="modal-title">New Category</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				</div>
				<div class="modal-body">
					<div class="form-group">
						<label class="form-control-label">Name</label>
						<input type="text" name="name" class="form-control" data-validation="required" >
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

<div class="modal fade" id="modal-inventory_category-edit" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-m" role="document">
		<div class="modal-content">
			<form action="<?php echo base_url('inventory/edit_category'); ?>" method="POST" id="form-category-edit">
				<input type="hidden" name="id" />
				<div class="modal-header"><h5 class="modal-title">Edit Category</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				</div>
				<div class="modal-body">
					<div class="form-group">
						<label class="form-control-label">Name</label>
						<input type="text" name="name" class="form-control" data-validation="required" >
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

<div class="modal fade" id="modal-inventory_item_collection" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header"><h5 class="modal-title">Assign Stocks</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
			</div>
			<div class="modal-body">
				<div class="m_datatable m-datatable m-datatable--default m-datatable--loaded m-datatable--scroll">
					<table class="table table-striped table-bordered" id="table-inventory_stocks" width="100%">
						<thead>
							<tr>
								<th>Stock Code</th>
								<th>Item Description</th>
								<th>Unit</th>
								<th>Action</th>
							</tr>
						</thead>
						<tbody>	
						</tbody>
					</table>
				</div>
			</div>
			<div class="modal-footer">
				<button type="submit" class="btn btn-primary btn-submit btnSave">Save</button>
				<button class="btn btn-danger" data-dismiss="modal">Cancel</button>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">
var _modalICatEdit = $("#modal-inventory_category-edit");
var _currentActions = <?php echo json_encode($actions); ?>;
var _csrf_token = "<?php echo $this->security->get_csrf_token_name(); ?>";
var _csrf_hash = "<?php echo $this->security->get_csrf_hash(); ?>";

var _tableCategory = $("#table-inventory_category").DataTable({
	dom: '<"toolbar">frtlip',
	serverSide: true,
	processing: true,
	ajax: {
		url: "<?php echo base_url("inventory/get_category_list"); ?>",
		type: "post",
		dataType: "json",
		data: {  _csrf_token : _csrf_hash, limit : "All" }
	}, columns: [
		{ data: "name"},
		{ data: "status"},
		{ data: null},
	], columnDefs: [{
		data: null,
		defaultContent: "",
		targets: -1,
		orderable: false,
		render: function ( data, type, row, meta ) { return itemDatatableActions(row.id); },
	},{	
		data: null,
		defaultContent: "",
		targets: 1,
		orderable: false,
		render: function ( data, type, row, meta ) { return statusRender(row.status); },
	}, { 
		targets: "_all", 
		defaultContent: "", 
	}],
	order: [[ 0, "desc" ]],
	initComplete: function(settings, json){
		if(typeof roleActionUpdate == "function"){ roleActionUpdate(); }
	}
});

$("div.toolbar").html('<button type="button" id="inventory_item-new" class="m-portlet__nav-link btn m-btn--square btn-success btnNew" data-toggle="modal" data-target="#modal-inventory_category-new"><i class="fa fa-plus"></i> New </button>');

function itemDatatableActions($id){
	if($id){
		var _actionButton ="";
		if(typeof _currentActions !== "undefined" && jQuery.inArray("edit", _currentActions) !== -1){
			_actionButton += " <button type='button' class='btn btn-default m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill btnEditItem' data-id='"+$id+"'><i class='la la-edit'></i></button>";				
		}

		if(typeof _currentActions !== "undefined" && jQuery.inArray("edit", _currentActions) !== -1){
			_actionButton += " <button type='button' class='btn btn-default m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill btnAssign' data-id='"+$id+"'><i class='la la-th-list'></i></button>";				
		}

        if(typeof _currentActions !== "undefined" && jQuery.inArray("archive", _currentActions) !== -1){
			_actionButton += " <button type='button' class='btn btn-default m-btn m-btn--hover-danger m-btn--icon m-btn--icon-only m-btn--pill btnArchiveItem' data-id='"+$id+"'><i class='la la-archive'></i></button>";				
		}
		return _actionButton;
	}else{ return false; }
}

function statusRender(id){
	var $statusHtmlRender = "";
	if(id){
		if(id == 1){
			$statusHtmlRender = '<span class="m-badge m-badge--success m-badge--wide">Active</span>';
		}else{
			$statusHtmlRender = '<span class="m-badge m-badge--grey m-danger--wide">Disabled</span>';
		}
		return $statusHtmlRender;
	}else{
		return false;
	}
}

var tblInventoryStocks = $("#table-inventory_stocks").DataTable({
	columns: [
		{ data: "sku"},
		{ data: "name"},
		{ data: "unit"},
		{ data: "action"},
	]
});

$("#table-inventory_stocks").on("click", "#selectStock", function(){
	var id = $(this).attr("data-id");
	var cat_id = $(this).attr("data-cat-id");

	$.ajax({
		url: "<?php echo site_url('inventory/selectStock');?>",
		type: "POST",
		data: {id: id, cat_id: cat_id},
		success: function(data){
			if(data.response == true){
				toastr.success(data.msg,"Notice");
				tblInventoryStocks.ajax.reload(null, false);
			}else{
				toastr.danger(data.msg,"Notice");
			}
		}
	});
});

$("#table-inventory_stocks").on("click", "#deselectStock", function(){
	var id = $(this).attr("data-id");
	var cat_id = $(this).attr("data-cat-id");

	$.ajax({
		url: "<?php echo site_url('inventory/deselectStock');?>",
		type: "POST",
		data: {id: id, cat_id: cat_id},
		success: function(data){
			if(data.response == true){
				toastr.warning(data.msg,"Notice");
				tblInventoryStocks.ajax.reload(null, false);
			}else{
				toastr.danger(data.msg,"Notice");
			}
		}
	});
});



//init validate upload form
$.validate({
	form : '#form-category-new',
	lang: 'en',
	onSuccess : function(form) {
		$.ajax({
			url: form[0].action,
			type: "POST",
			data: $("#form-category-new").serialize(),
			beforeSend: function(){
				$(".btn-submit").addClass("m-btn--custom m-loader m-loader--light m-loader--right");
			},
			success: function(data){
				if(data.response){
					toastr.success(data.toastr_msg, "Notice", 5000);
				}else{
					toastr.error(data.toastr_msg, "Notice", 5000);
				}
				$(".btn-submit").removeClass("m-btn--custom m-loader m-loader--light m-loader--right");
				$("#modal-inventory_category-new").modal("hide");
				_tableCategory.ajax.reload();

			}
		});
		return false;
	},
});

//init validate upload form
$.validate({
	form : '#form-category-edit',
	lang: 'en',
	onSuccess : function(form) {
		$.ajax({
			url: form[0].action,
			type: "POST",
			data: $("#form-category-edit").serialize(),
			beforeSend: function(){
				$(".btn-submit").addClass("m-btn--custom m-loader m-loader--light m-loader--right");
			},
			success: function(data){
				if(data.response){
					toastr.success(data.toastr_msg, "Notice", 5000);
				}else{
					toastr.error(data.toastr_msg, "Notice", 5000);
				}
				$(".btn-submit").removeClass("m-btn--custom m-loader m-loader--light m-loader--right");
				$("#modal-inventory_category-edit").modal("hide");
				_tableCategory.ajax.reload();

			}
		});
		return false;
	},
});

jQuery(document).on("click", ".btnEditItem", function(){
	var _dataId = $(this).data("id");
	
	$.ajax({
		url: "<?php echo site_url("inventory/get_category"); ?>",
		type: "post",
		dataType: "json",
		data: { id: _dataId },
		success: function(json){
			if(json.response){
				_modalICatEdit.modal("show");

				$("#form-category-edit input[name=name]").val(json.data.name);
				$("#form-category-edit input[name=id]").val(json.data.id);
				if(json.data.status == 1){
					$("#active").prop("checked", true);
				}else{
					$("#disable").prop("checked", true);
				}
			}else{
				toastr.error(json.toastr_msg, "Error ", 5000);
			}
		}
		
	});	
});

$("#table-inventory_category").on("click",".btnAssign",function(){
	$("#modal-inventory_item_collection").modal("show");

	var id = $(this).attr("data-id");
	tblInventoryStocks.ajax.url("<?php echo site_url('inventory/assign_stocks/');?>"+id).load();
});

</script>