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
								Drivers Masterfile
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
                        <table class="table table-striped table-bordered" id="table-drivers" aria-describedby="table-vehicles">
                            <thead>
                            <tr>
                                <th>Name</th>
                                <th>ID No.</th>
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

<!-- Driver New Modal Begin -->
<div class="modal fade" id="modal-driver-new" role="dialog" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<form action="<?php echo site_url("drivers/add_driver");?>" method="POST" id="form-driver-new">
			<div class="modal-header"><h5 class="modal-title">New Driver</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
			</div>
			<div class="modal-body">
				<div class="form-group">
					<label class="form-control-label">Firstname :</label>
					<input type="text" name="firstname" class="form-control" data-validation="required" >
				</div>
				<div class="form-group">
					<label class="form-control-label">Lastname :</label>
					<input type="text" name="lastname" class="form-control" data-validation="required" >
				</div>
				<div class="form-group">
					<label class="form-control-label">Id no. :</label>
					<input type="text" name="idno" class="form-control" data-validation="required" >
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
<!-- Driver New Modal End -->

<!-- Driver Update Modal Begin -->
<div class="modal fade" id="modal-driver-update" role="dialog" aria-hidden="true">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<form action="<?php echo site_url("drivers/update_driver"); ?>" method="POST" id="form-driver-update">
			<input type="hidden" name="id" v-model="item_update.id" />
			<div class="modal-header"><h5 class="modal-title">Update Driver</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
			</div>
			<div class="modal-body">
				<div class="form-group">
					<label class="form-control-label">Firstname :</label>
					<input type="text" name="firstname" class="form-control" data-validation="required" v-model="item_update.firstname">
				</div>
				<div class="form-group">
					<label class="form-control-label">Lastname :</label>
					<input type="text" name="lastname" class="form-control" data-validation="required" v-model="item_update.lastname">
				</div>
				<div class="form-group">
					<label class="form-control-label">Id no. :</label>
					<input type="text" name="idno" class="form-control" data-validation="required" v-model="item_update.idno">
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
<!-- Driver Update Modal End -->

<?php $actions = $this->core_layout->getCurrentActions(); ?>
<script type="text/javascript">
var _currentActions = <?php echo json_encode($actions); ?>;
var _csrf_token = "<?php echo $this->security->get_csrf_token_name(); ?>";
var _csrf_hash = "<?php echo $this->security->get_csrf_hash(); ?>";

var _modalDriverUpdate = $("#modal-driver-update");
var _dtTable = $("#table-drivers").DataTable({
	dom: '<"toolbar">frtlip',
	ajax: {
		url: "<?php echo base_url("drivers/get_drivers_collection"); ?>",
		type: "post",
		dataType: "json",
		data: {  _csrf_token : _csrf_hash }
	}, columns: [
		{ data: "name"},
		{ data: "idno"},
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

$("div.toolbar").html('<button type="button" class="m-portlet__nav-link btn m-btn--square btn-success btnNew" data-toggle="modal" data-target="#modal-driver-new"><i class="fa fa-plus"></i> New</button>');

function itemDatatableActions($id){
	if($id){
		var _actionButton ="";
		if(typeof _currentActions !== "undefined" && jQuery.inArray("edit", _currentActions) !== -1){
			_actionButton += " <button type='button' class='btn btn-default m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill btnEditDriver' data-id='"+$id+"'><i class='la la-edit'></i></button>";				
		}
		return _actionButton;
	}else{ return false; }
}

// validate new form
$.validate({
	form : '#form-driver-new',
	lang: 'en',
	onSuccess : function(form) {
		$.ajax({
			url: form[0].action,
			type: "POST",
			data: $("#form-driver-new").serialize(),
			beforeSend: function(){
				$(".btn-submit").addClass("m-btn--custom m-loader m-loader--light m-loader--right");
			},
			success: function(data){
				if(data.response){
					toastr.success(data.toastr_msg, "Driver", 5000);
					$("#form-driver-new").trigger("reset");
					$("#form-driver-new select[name=type]").val('').trigger('change');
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

var _items = { id: 0, name: "", type: 0 };

$(document).on("click", ".btnEditDriver", function(){
	var id = $(this).data("id");
	$.ajax({
		url: "<?php echo site_url("drivers/get_driver_data"); ?>",
		type: "post",
		dataType: "json",
		data: { id : id },
		success: function(json){
			if(json.response){
				vm.item_update = json.value;	
				_modalDriverUpdate.modal("show");
			}
		}
	});
});

var vm = new Vue({
	el: "#form-driver-update",
	data: {	item_update: _items },
	mounted: function(){
		$.validate({
			form : '#form-driver-update',
			lang: 'en',
			onSuccess : function(form) {
				$.ajax({
					url: form[0].action,
					type: "POST",
					data: $("#form-driver-update").serialize(),
					beforeSend: function(){
						$(".btn-submit").addClass("m-btn--custom m-loader m-loader--light m-loader--right");
					},
					success: function(data){
						if(data.response){
							toastr.success(data.toastr_msg, "Update Driver", 5000);
							$("#form-driver-update").trigger("reset");
							_modalDriverUpdate.modal("hide");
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

</script>
