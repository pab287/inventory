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
								Work Order
							</h3>
						</div>
					</div>
					<div class="m-portlet__head-tools">
						<ul class="m-portlet__nav">
							<li class="m-portlet__nav-item">
								
							</li>
						</ul>
					</div>
				</div>
				<div class="m-portlet__body">
					<!--begin: Datatable -->
						<div class="m_datatable m-datatable m-datatable--default m-datatable--loaded m-datatable--scroll">
							<table class="table table-striped table-bordered" id="table-wo" width="100%">
								<thead>
									<tr>
										<th>Ref #</th>
										<th>Description</th>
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

<!-- Contractor New Modal Begin -->
<div class="modal fade" id="modal-wo-new" role="dialog" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<form action="<?php echo site_url("workordernumber/add_wo");?>" method="POST" id="form-wo-new">
			<div class="modal-header"><h5 class="modal-title">New Work Order</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
			</div>
			<div class="modal-body">
				<div class="form-group">
					<label class="form-control-label">Reference #</label>
					<input type="text" name="ref_no" class="form-control" data-validation="required" >
				</div>
				<div class="form-group">
					<label class="form-control-label">Description</label>
					<textarea class="form-control m-input" name="description" data-validation="required" rows="3"></textarea>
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

<div class="modal fade" id="modal-wo-update" role="dialog" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<form action="<?php echo site_url("workordernumber/update_wo"); ?>" method="POST" id="form-wo-update">
			<input type="hidden" name="id" v-model="item_update.id" />
			<div class="modal-header"><h5 class="modal-title">Update Work Order</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
			</div>
			<div class="modal-body">
				<div class="form-group">
					<label class="form-control-label">Reference #</label>
					<input type="text" name="ref_no" class="form-control" data-validation="required" v-model="item_update.ref_no" >
				</div>
				<div class="form-group">
					<label class="form-control-label">Description</label>
					<textarea class="form-control m-input" name="description" data-validation="required" rows="3" v-model="item_update.description"></textarea>
				</div>
				<div class="form-group">
					<label class="form-control-label">Status</label>
					<div class="m-radio-inline">
						<label class="m-radio">
							<input type="radio" name="status" value="1" v-model="item_update.status">Active<span></span>
						</label>
						<label class="m-radio">
							<input type="radio" name="status" value="0" v-model="item_update.status">Inactive<span></span>
						</label>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="submit" class="btn btn-primary btn-submit btnUpdate">Save</button>
				<button class="btn btn-danger" data-dismiss="modal">Cancel</button>
			</div>
			</form>
		</div>
	</div>
</div>



<script type="text/javascript">
var _currentActions = <?php echo json_encode($actions); ?>;
var _csrf_token = "<?php echo $this->security->get_csrf_token_name(); ?>";
var _csrf_hash = "<?php echo $this->security->get_csrf_hash(); ?>";
var _global_id = 0;

var _modalWoUpdate = $("#modal-wo-update");

var _dtWo = $("#table-wo").DataTable({
	dom: '<"toolbar">frtlip',
	serverSide: true,
	processing: true,
	ajax: {
		url: "<?php echo base_url("workordernumber/get_wo_list"); ?>",
		type: "post",
		dataType: "json",
		data: {  _csrf_token : _csrf_hash }
	}, columns: [
		{ data: "ref_no"},
		{ data: "description"},
		{ data: "status", className: "text-center", orderable: false },
		{ data: ""},
	], columnDefs: [{
		data: null,
		defaultContent: "",
		targets: -1,
		orderable: false,
		render: function ( data, type, row, meta ) { return itemDatatableActions(row.id); },
	}, { 
		targets: "_all", 
		defaultContent: "", 
	}],
	order: [[ 0, "desc" ]],
	initComplete: function(settings, json){
		if(typeof roleActionUpdate == "function"){ roleActionUpdate(); }
	}
});

$("div.toolbar").html('<button type="button" id="contractor-new" class="m-portlet__nav-link btn m-btn--square btn-success btnNew"  data-toggle="modal" data-target="#modal-wo-new"><i class="fa fa-plus"></i> New</button>');

function itemDatatableActions($id){
	if($id){
		var _actionButton ="";
		if(typeof _currentActions !== "undefined" && jQuery.inArray("edit", _currentActions) !== -1){
			_actionButton += " <button type='button' class='btn btn-default m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill btnEditWo' data-id='"+$id+"'><i class='la la-edit'></i></button>";				
		}
		if(typeof _currentActions !== "undefined" && jQuery.inArray("delete", _currentActions) !== -1){
			_actionButton += " <button type='button' class='btn btn-default m-btn m-btn--hover-danger m-btn--icon m-btn--icon-only m-btn--pill btnRemoveWo' data-id='"+$id+"'><i class='la la-trash'></i></button>";				
		}
		return _actionButton;
	}else{ return false; }
}

// validate new form
$.validate({
	form : '#form-wo-new',
	lang: 'en',
	onSuccess : function(form) {
		$.ajax({
			url: form[0].action,
			type: "POST",
			data: $("#form-wo-new").serialize(),
			beforeSend: function(){
				$(".btn-submit").addClass("m-btn--custom m-loader m-loader--light m-loader--right");
			},
			success: function(data){
				if(data.response){
					toastr.success(data.toastr_msg, "Added Work Order", 5000);
					$("#form-wo-new").trigger("reset");
					setTimeout(function(){ _dtWo.ajax.reload(); }, 500);
				}else{
					toastr.error(data.toastr_msg, "Error Work Order", 5000);
				}
				$(".btn-submit").removeClass("m-btn--custom m-loader m-loader--light m-loader--right");

			}
		});
		return false;
	},
});

$(document).on("click", ".btnEditWo", function(){
	var id = $(this).data("id");
	$.ajax({
		url: "<?php echo site_url("workordernumber/get_wo_data"); ?>",
		type: "post",
		dataType: "json",
		data: { id : id },
		success: function(json){
			if(json.response){
				vm.item_update = json.value;
				_modalWoUpdate.modal("show");
			}
		}
	});
});

var _items = { id: 0, name: "", status: 0 };
var vmRemove = new Vue({
	el: "#form-wo-delete",
	data: { item_remove: _items },
});

var vm = new Vue({
	el: "#form-wo-update",
	data: {	item_update: _items },
	mounted: function(){
		$.validate({
			form : '#form-wo-update',
			lang: 'en',
			onSuccess : function(form) {
				$.ajax({
					url: form[0].action,
					type: "POST",
					data: $("#form-wo-update").serialize(),
					beforeSend: function(){
						$(".btn-submit").addClass("m-btn--custom m-loader m-loader--light m-loader--right");
					},
					success: function(data){
						if(data.response){
							toastr.success(data.toastr_msg, "Update Work Order", 5000);
							$("#form-contractor-update").trigger("reset");
							_modalWoUpdate.modal("hide");
							setTimeout(function(){ _dtWo.ajax.reload(); }, 500);
						}else{
							toastr.error(data.toastr_msg, "Error Work Order", 5000);
						}
						$(".btn-submit").removeClass("m-btn--custom m-loader m-loader--light m-loader--right");

					}
				});
				return false;
			},
		});
	}
});

</script>