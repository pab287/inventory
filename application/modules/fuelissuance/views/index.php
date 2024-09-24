<style>
    #table-issuance td {
        word-wrap: break-word;
        word-break: break-all;
    }

    #new-qty-container, #new-qty-remarks-container {
        display: none;
    }

    #builder_group_0 {
        width: 100%;
    }

    .tt-menu {
        width: 100%;
    }

    #pi-ref-container {
        display: none;
    }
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
                               Fuel Issuance
                            </h3>
                        </div>
                    </div>
                    <div class="m-portlet__head-tools">
                        <ul class="m-portlet__nav">
                            <li class="m-portlet__nav-item">
                                <div class="btn-group m-btn-group" role="group">
                                    <button type="button" class="m-btn btn btn-secondary btnNew" data-toggle="modal"
                                            data-target="#modal_query_builder">
                                        <i class="fa fa-search"></i>
                                        Query Builder
                                    </button>
                                </div>
                            </li>
							<li class="m-portlet__nav-item">
                                <div class="btn-group m-btn-group" role="group">
                                    <button type="button" class="m-btn btn btn-secondary btnNew" data-toggle="modal"
                                            data-target="#modal_pending_cancellation">
                                        <i class="fa fa-exclamation-circle"></i>
                                        Pending Cancellation <div class="cancellation_count" style="display: inline-block;"></div>
                                    </button>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="m-portlet__body">
                    <!--begin: Datatable -->
                    <div class="m_datatable m-datatable m-datatable--default m-datatable--loaded m-datatable--scroll">
                        <table class="table table-striped table-bordered" id="table-fis" style="width: 100%;">
						<caption>Fuel Issuance Table</caption>
                            <thead>
                            <tr>
                                <th>Reference #</th>
                                <th>Driver / Issued To</th>
                                <th>Charge To</th>
                                <th>Vehicle</th>
                                <th>Date</th>
								<th>Time</th>
                                <th>Issued By</th>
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

<div class="modal fade" id="modal_cancel_remarks" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-m" role="document">
        <form id="formCancel" action="<?php echo site_url('fuelissuance/cancel_issuance'); ?>" method="POST">
            <input type="hidden" name="id">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Cancel Fuel Issuance Transaction</h5>
                </div>
                <div class="modal-body">
                    <div class="m_datatable m-datatable m-datatable--default m-datatable--loaded m-datatable--scroll">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group m-form__group">
                                    <label>
                                        Reason for cancellation:
                                    </label>
                                    <textarea class="form-control m-input" name="cancel_remarks" data-validation="required"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-danger" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary btn-submit btnDelete">Proceed</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Archives Begin -->
<div class="modal fade" id="modal_pending_cancellation" tabindex="1" role="dialog" aria-labelledby="modal_pending_cancellation" style="display: none;" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document" style="max-width: 80%;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    Fuel Issuance Pending Cancellation
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">
						×
					</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="m_datatable m-datatable m-datatable--default m-datatable--loaded m-datatable--scroll">
                    <table class="table table-striped table-bordered" id="table-pending_cancellation" style="width:100%;">
					<caption></caption>
                        <thead>
                        <tr>
                            <th>Reference #</th>
                            <th>Charge To</th>
                            <th>Issued To</th>
                            <th>Vehicle</th>
                            <th>Cancelled By</th>
							<th>Cancelled Date</th>
                            <th>Remarks</th>
                            <th>Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Modal Archives End -->

<div class="modal fade" id="modal_previewFuelIssuanceDetails" tabindex="-1" role="dialog" aria-labelledby="modal_previewFuelIssuanceDetails" aria-hidden="true">
    <div class="modal-dialog modal-lg" style="min-width: 80%;" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Fuel Issuance Details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">
						×
					</span>
                </button>
            </div>
            <div class="modal-body">
			<div class="row">
				<input type="hidden" name="id" v-model="item_update.id"/>
				<div class="col-md-4">
					<div class="form-group m-form__group">
						<label>
							Charged To:
						</label>
						<div class="m-input-icon m-input-icon--right">
							<div class="m-typeahead">
								<input type="text" name="charge_to" disabled class="form-control m-input" v-model="item_update.charge_to">
							</div>
						</div>
					</div>
					<div class="form-group m-form__group">
						<label>
							Work Order #:
						</label>
						<div class="m-input-icon m-input-icon--right">
							<div class="m-typeahead">
								<input type="text" name="work_order" disabled class="form-control m-input" v-model="item_update.work_number">
							</div>
						</div>
					</div>
					<div class="form-group m-form__group">
						<label>
							Accomplishment:
						</label>
						<div class="m-input-icon m-input-icon--right">
							<textarea disabled name="accomplishment" class="form-control m-input" rows="3" v-model="item_update.accomplishment"></textarea>
						</div>
					</div>
					<div class="form-group m-form__group">
						<label>
							Remarks:
						</label>
						<div class="m-input-icon m-input-icon--right">
							<textarea disabled name="remarks" class="form-control m-input" rows="2" v-model="item_update.remarks"></textarea>
						</div>
					</div>
				</div>
				<div class="col-md-4">
					<div class="form-group m-form__group">
						<label>
							Issued To / Driver:
						</label>
							<input type="text" name="issued_to" disabled class="form-control m-input" v-model="item_update.driver_name">
					</div>
					<div class="form-group m-form__group">
						<label>
							Vehicle:
						</label>
							<input type="text" name="vehicle" disabled class="form-control m-input" v-model="item_update.vehicle_name">
					</div>
					<div class="form-group m-form__group">
						<label>
							Odo / Hour Meter:
						</label>
						<div class="m-input-icon m-input-icon--right">
						<input type="text" name="meter" disabled class="form-control m-input" v-model="item_update.meter">
						</div>
					</div>
					<div class="form-group m-form__group">
						<label>
							Totalizer:
						</label>
						<div class="row">
							<div class="col-md-4">
								<label>
									Start
								</label>
								<div class="m-input-icon m-input-icon--right">
								<input type="text" name="totalizer_start" disabled class="form-control m-input" v-model="item_update.totalizer_start">
								</div>
							</div>
							<div class="col-md-4">
								<label>
									End
								</label>
								<div class="m-input-icon m-input-icon--right">
									<input type="text" name="totalizer_end" disabled class="form-control m-input" v-model="item_update.totalizer_end">
								</div>
							</div>
							<div class="col-md-4">
								<label>
									Time:
								</label>
								<div class="m-input-icon m-input-icon--right">
									<input type="text" name="totalizer_reading_time" disabled class="form-control m-input" v-model="item_update.totalizer_reading_time">
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="col-md-4">
					<div class="form-group m-form__group col-md-6">
						<label>
							Date:
						</label>
						<div class="m-input-icon m-input-icon--right">
							<input type="text" name="issuance_date" disabled class="form-control m-input" v-model="item_update.issuance_date">
						</div>
					</div>
					<div class="form-group m-form__group">
						<label>
							Fuel Quantity:
						</label>
							<div class="alert m-alert m-alert--default" role="alert">
								FOL-0001 (Diesel)
							</div>
						<div class="m-input-icon m-input-icon--right">
							<input disabled type="text" name="qty" class="form-control m-input"
									autocomplete="off" style="
									height: 100px;
									border: 2px solid #000000;
									font-size: 7em;
									color: #000;
									text-align: right;"
									placeholder="0.00" 
									data-validation="required" v-model="item_update.qty">
						</div>
					</div>
				</div>
			</div>
			</div>
            <div class="modal-footer">
				<div class="printbtns display-none">
                	<button class="btn btn-danger" data-dismiss="modal">Close</button>
                	<button class="btn btn-primary btnPrint" onclick="printPreview();" id="printPreview">Print</button>
				</div>
				<div class="execCancelbtns display-none">
					<button class="btn btn-success" onclick="execCancel('approve');">Approve Cancellation</button>
					<button class="btn btn-danger" onclick="execCancel('disapprove');">Disapprove Cancellation</button>
					<button class="btn" data-dismiss="modal">Close</button>
				</div>
			</div>
        </div>
    </div>
</div>

<script type="text/javascript">
	var _currentActions = <?php echo json_encode($this->core_layout->getCurrentActions()); ?>;
	var _csrf_token = "<?php echo $this->security->get_csrf_token_name(); ?>";
    var _csrf_hash = "<?php echo $this->security->get_csrf_hash(); ?>";

	var _tblFuelIssuance = $("#table-fis").DataTable({
		dom: '<"toolbar">frtlip',
        serverSide: false,
        processing: false,
        ajax: {
            url: "<?php echo base_url("fuelissuance/get_fuel_issuances"); ?>",
            type: "post",
            dataType: "json",
           // data: {_csrf_token: _csrf_hash, search: {value:"FIS-"}}
        }, columns: [
            {data: "reference_no"},
			{data: "driver_name"},
			{data: "charge_to"},
			{data: "vehicle_name"},
			{data: "issuance_date", render: function(data, type) {
                return type === 'sort' ? data : moment(data).format('YYYY/MM/D')}},
			{data: "totalizer_reading_time"},
			{data: "issued_by"},
            {data: "", width: "9%",},
        ], columnDefs: [{
            data: null,
            defaultContent: "",
            targets: -1,
            orderable: false,
            render: function (data, type, row, meta) {
                return itemDatatableActions(row.id);
            },
            className: "text-center"
        }, {
            targets: "_all",
            defaultContent: "",
        }],
        order: [[7, "desc"]],
        initComplete: function (settings, json) {
            if (typeof roleActionUpdate == "function") {
                roleActionUpdate();
            }
        },
        autoWidth: false,
	});

	$("div.toolbar").html('<button type="button" class="m-portlet__nav-link btn m-btn--square btn-success btnNew" onClick="redirectAddNew()"><i class="fa fa-plus"></i> New </button>');

	function itemDatatableActions($id) {
        if ($id) {
            var _actionButton = "";
            if (typeof _currentActions !== "undefined" && jQuery.inArray("print", _currentActions) !== -1) {
                _actionButton += " <button type='button' class='btn btn-default m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill btnPrintItem' data-id='" + $id + "' title='Print Fuel Issuance'><i class='la la-print'></i></button>";
            }
            if (typeof _currentActions !== "undefined" && jQuery.inArray("delete", _currentActions) !== -1) {
                _actionButton += " <button type='button' class='btn btn-default m-btn m-btn--hover-warning m-btn--icon m-btn--icon-only m-btn--pill btnRemoveItem' data-id='" + $id + "' title='Cancel Fuel Issuance'><i class='la la-ban'></i></button>";
            }
            return _actionButton;
        } else {
            return false;
        }
    }

	var redirectAddNew = function redirectAddNew(){
		window.location.assign("<?php echo site_url("fuelissuance/add_new_page"); ?>");
	}

	var printPreview = function printPreview(){
		var id = $("#modal_previewFuelIssuanceDetails input[name=id]").val();
		window.open("<?php echo site_url("fuelissuance/printable"); ?>" + "/" + id, "_blank");
	}

	var _items = {charge_to: ""};
	var vm = new Vue({
		el: "#modal_previewFuelIssuanceDetails",
		data: {	item_update: _items },
	});

	$("#table-fis").on("click", ".btnPrintItem", function () {
        var id = $(this).attr("data-id");
        $("#modal_previewFuelIssuanceDetails").modal("show");
		$(".printbtns").removeClass("display-none");
		$(".execCancelbtns").addClass("display-none");
		$.ajax({
			url: "<?php echo site_url("fuelissuance/get_fis_data"); ?>",
			type: "post",
			dataType: "json",
			data: { id : id },
			success: function(json){
				vm.item_update = json;	
			}
		});
	});

	//show remark form before row data will be peding for cancellation
	jQuery(document).on("click", "#table-fis .btnRemoveItem", function () {
        var _self = $(this);
        var dataId = _self.data("id");
        $("#modal_cancel_remarks input[name=id]").val(dataId);
        $("#modal_cancel_remarks").modal("show");
    });

	//submit form for cancellation
	$.validate({
        form: '#formCancel',
        lang: 'en',
        onSuccess: function (form) {
            $.ajax({
                url: form[0].action,
                type: "POST",
                dataType: "json",
                data: $("#formCancel").serialize(),
                beforeSend: function () {
                    $(".btn-submit").addClass("m-btn--custom m-loader m-loader--light m-loader--right");
                },
                success: function (json) {
                    if (json.response) {
                        toastr.success(json.toastr_msg, "Cancelled Issuance", 5000);
                        $("#modal_cancel_remarks").modal("hide");
                        setTimeout(function () {
                            _tblFuelIssuance.ajax.reload();
                            _tblPendingIssuance.ajax.reload();
							notifyPendingCount();
                        }, 500);
                    } else {
                        toastr.error(json.toastr_msg, "Error Cancelled Issuance", 5000);
                    }
                    $(".btn-submit").removeClass("m-btn--custom m-loader m-loader--light m-loader--right");
                }
            });
            return false;
        },
    });

	var _tblPendingIssuance = $("#table-pending_cancellation").DataTable({
		dom: '<"toolbar">frtlip',
        serverSide: false,
        processing: false,
        ajax: {
            url: "<?php echo base_url("fuelissuance/get_fuel_pending_cancellation"); ?>",
            type: "post",
            dataType: "json",
           // data: {_csrf_token: _csrf_hash, search: {value:"FIS-"}}
        }, columns: [
            {data: "reference_no"},
			{data: "charge_to"},
			{data: "driver_name"},
			{data: "vehicle_name"},
			{data: "cancelled_name"},
			{data: "issuance_date", render: function(data, type) {
                return type === 'sort' ? data : moment(data).format('YYYY/MM/D')}},
			{data: "cancel_remarks"},
            {data: "", width: "9%",},
        ], columnDefs: [{
            data: null,
            defaultContent: "",
            targets: -1,
            orderable: false,
            render: function (data, type, row, meta) {
                return fuelCancelActions(row.id);
            },
            className: "text-center"
        }, {
            targets: "_all",
            defaultContent: "",
        }],
        order: [[7, "desc"]],
        initComplete: function (settings, json) {
            if (typeof roleActionUpdate == "function") {
                roleActionUpdate();
            }
        },
        autoWidth: false,
	});

	function fuelCancelActions($id) {
        if ($id) {
            var _actionButton = "";
            if (typeof _currentActions !== "undefined" && jQuery.inArray("edit", _currentActions) !== -1) {
                _actionButton += " <button type='button' class='btn btn-default m-btn m-btn--hover-warning m-btn--icon m-btn--icon-only m-btn--pill btnView' data-id='" + $id + "'><i class='la la-file'></i></button>";
            }
            return _actionButton;
        } else {
            return false;
        }
    }

	$("#table-pending_cancellation").on("click",".btnView",function(){
		var id = $(this).attr("data-id");
		$("#modal_previewFuelIssuanceDetails").modal("show");
		$(".printbtns").addClass("display-none");
		$(".execCancelbtns").removeClass("display-none");
		$.ajax({
			url: "<?php echo site_url("fuelissuance/get_fis_data"); ?>",
			type: "post",
			dataType: "json",
			data: { id : id },
			success: function(json){
				vm.item_update = json;	
			}
		});
	});

	var execCancel = function execCancel(type){
		var id = $("#modal_previewFuelIssuanceDetails input[name=id]").val();
		$.ajax({
			url: "<?php echo site_url('fuelissuance/exec_cancel')?>",
			type: "post",
			dataType: "json",
			data: { id : id, type : type},
			success: function(json){
				toastr.success(json.msg, "Cancel Fuel Issuance", 5000);
				$("#modal_previewFuelIssuanceDetails").modal("hide");
				_tblPendingIssuance.ajax.reload();
				_tblFuelIssuance.ajax.reload();
				notifyPendingCount();
			}
		});
	}

	function notifyPendingCount(){
		$.ajax({
			url: "<?php echo site_url('fuelissuance/count_pending_fuel_cancellation'); ?>",
			type: 'post',
			dataType: 'json',
			success: function(res){
				if(res > 0){
					$(".cancellation_count").empty();
					$(".cancellation_count").append('<span class="m-badge m-badge--warning m-badge--wide">'+res+'</span>');
				}else{
					$(".cancellation_count").empty();
				}
			}
		});
	}

	$(document).ready(function(){
		notifyPendingCount();
	});

</script>
