<style>
	table{width: 100%;}
	</style>
<div class="m-content">
	<div class="row">
		<div class="col-lg-12">
			<!--begin::Portlet-->
			<div class="m-portlet m-portlet--mobile">
				<div class="m-portlet__head">
					<div class="m-portlet__head-caption">
						<div class="m-portlet__head-title">
							<h3 class="m-portlet__head-text">
								Vehicles Masterfile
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
                        <table class="table table-striped table-bordered" id="table-vehicles" aria-describedby="table-vehicles">
                            <thead>
                            <tr>
                                <th>Name</th>
                                <th>Plate No.</th>
                                <th>Type</th>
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
		</div>
	</div>
</div>

<!-- Vehicle New Modal Begin -->
<div class="modal fade" id="modal-vehicle-new" role="dialog" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<form action="<?php echo site_url("vehicles/add_vehicle");?>" method="POST" id="form-vehicle-new">
			<div class="modal-header"><h5 class="modal-title">New Vehicle</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
			</div>
			<div class="modal-body">
				<div class="form-group">
					<label class="form-control-label">Vehicle Name</label>
					<input type="text" name="name" class="form-control" data-validation="required" >
				</div>
				<div class="form-group">
					<label class="form-control-label">Plate No.</label>
					<input type="text" name="plate_no" class="form-control" data-validation="required" >
				</div>
				<div class="form-group">
					<label class="form-control-label">Vehicle Type</label>
					<select class="form-control" tabindex="-1" data-validation="required" aria-hidden="true" name="type" style="width: 100% !important;">
                            <option disabled="disabled" selected="selected" value="">Select Type</option>
							<option value="2">Heavy Equipment</option>
							<option value="1">Non - Heavy Equipment</option>
					</select>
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
<!-- Vehicle New Modal End -->

<!-- Vehicle Update Modal Begin -->
<div class="modal fade" id="modal-vehicle-update" role="dialog" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<form action="<?php echo site_url("vehicles/update_vehicle"); ?>" method="POST" id="form-vehicle-update">
			<input type="hidden" name="id" v-model="item_update.id" />
			<div class="modal-header"><h5 class="modal-title">Update Vehicle</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
			</div>
			<div class="modal-body">
				<div class="form-group">
					<label class="form-control-label">Vehicle Name</label>
					<input type="text" name="name" class="form-control" data-validation="required" v-model="item_update.name" />
				</div>
				<div class="form-group">
					<label class="form-control-label">Plate No.</label>
					<input type="text" name="plate_no" class="form-control" data-validation="required" v-model="item_update.plate_no" >
				</div>
				<div class="form-group">
					<label class="form-control-label">Vehicle Status</label>
					<select class="form-control" tabindex="-1" data-validation="required" aria-hidden="true" name="type" style="width: 100% !important;" v-model="item_update.type">
							<option value="2">Heavy Equipment</option>
							<option value="1">Non - Heavy Equipment</option>
					</select>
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
<!-- Vehicle Update Modal End -->


<?php $actions = $this->core_layout->getCurrentActions(); ?>
<script type="text/javascript">
var _currentActions = <?php echo json_encode($actions); ?>;
var _csrf_token = "<?php echo $this->security->get_csrf_token_name(); ?>";
var _csrf_hash = "<?php echo $this->security->get_csrf_hash(); ?>";
var _modalVehicleUpdate = $("#modal-vehicle-update");

var _dtTable = $("#table-vehicles").DataTable({
	dom: '<"toolbar">frtlip',
	ajax: {
		url: "<?php echo base_url("vehicles/get_vehicle_collection"); ?>",
		type: "post",
		dataType: "json",
		data: {  _csrf_token : _csrf_hash }
	}, columns: [
		{ data: "name"},
		{ data: "plate_no"},
		{ data: "type", render: function(data,type){ return data == 1 ? "Non - Heavy Equipment" : "Heavy Equipment" }},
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

$("div.toolbar").html('<button type="button" class="m-portlet__nav-link btn m-btn--square btn-success btnNew" data-toggle="modal" data-target="#modal-vehicle-new"><i class="fa fa-plus"></i> New</button>');

function itemDatatableActions($id){
	if($id){
		var _actionButton ="";
		if(typeof _currentActions !== "undefined" && jQuery.inArray("edit", _currentActions) !== -1){
			_actionButton += " <button type='button' class='btn btn-default m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill btnEditVehicle' data-id='"+$id+"'><i class='la la-edit'></i></button>";				
		}
		return _actionButton;
	}else{ return false; }
}

// validate new form
$.validate({
	form : '#form-vehicle-new',
	lang: 'en',
	onSuccess : function(form) {
		$.ajax({
			url: form[0].action,
			type: "POST",
			data: $("#form-vehicle-new").serialize(),
			beforeSend: function(){
				$(".btn-submit").addClass("m-btn--custom m-loader m-loader--light m-loader--right");
			},
			success: function(data){
				if(data.response){
					toastr.success(data.toastr_msg, "Vehicle", 5000);
					$("#form-vehicle-new").trigger("reset");
					$("#form-vehicle-new select[name=type]").val('').trigger('change');
					setTimeout(function(){ _dtTable.ajax.reload(); }, 500);
				}else{
					toastr.error(data.toastr_msg, "Error Vehicle", 5000);
				}
				$(".btn-submit").removeClass("m-btn--custom m-loader m-loader--light m-loader--right");

			}
		});
		return false;
	},
});

var _items = { id: 0, name: "", type: 0 };
var vm = new Vue({
	el: "#form-vehicle-update",
	data: {	item_update: _items },
	mounted: function(){
		$.validate({
			form : '#form-vehicle-update',
			lang: 'en',
			onSuccess : function(form) {
				$.ajax({
					url: form[0].action,
					type: "POST",
					data: $("#form-vehicle-update").serialize(),
					beforeSend: function(){
						$(".btn-submit").addClass("m-btn--custom m-loader m-loader--light m-loader--right");
					},
					success: function(data){
						if(data.response){
							toastr.success(data.toastr_msg, "Update Vehicle", 5000);
							$("#form-vehicle-update").trigger("reset");
							_modalVehicleUpdate.modal("hide");
							setTimeout(function(){ _dtTable.ajax.reload(); }, 500);
						}else{
							toastr.error(data.toastr_msg, "Error Driver", 5000);
						}
						$(".btn-submit").removeClass("m-btn--custom m-loader m-loader--light m-loader--right");

					}
				});
				return false;
			},
		});
	}
});

$(document).on("click", ".btnEditVehicle", function(){
	var id = $(this).data("id");
	$.ajax({
		url: "<?php echo site_url("vehicles/get_vehicle_data"); ?>",
		type: "post",
		dataType: "json",
		data: { id : id },
		success: function(json){
			if(json.response){
				vm.item_update = json.value;	
				$("#form-vehicle-update select[name=type]").val("").trigger('change');
				var newOption = new Option(json.value.type == 1 ? "Non - Heavy Equipment" : "Heavy Equipment", json.value.type, false, true);
				$('#form-vehicle-update select[name=type]').append(newOption).trigger('change');
				_modalVehicleUpdate.modal("show");
				
				
			}
		}
	});
});

$('select[name=type]').select2();
</script>
