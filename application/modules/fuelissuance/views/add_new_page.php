<?php 
$issuanceChargedTo = $this->issuance->getAllChargedTo();
$issuanceDefaultChargedTo = $this->issuance->getDefaultChargedTo();
?>
<div class="m-content">
    <div class="row">
        <div class="col-lg-12">
            <form id="add_issuance_form" method="POST" class="m-form" action="<?php echo site_url('fuelissuance/insert_fuel_issuance'); ?>">
                <!--begin::Portlet-->
                <div class="m-portlet m-portlet--mobile">
                    <div class="m-portlet__head">
                        <div class="m-portlet__head-caption">
                            <div class="m-portlet__head-title">
                                <h3 class="m-portlet__head-text">
                                    Fuel Issuance New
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
						<div class="row">
							<div class="col-md-4">
								<div class="form-group m-form__group">
									<label>
										Charge To / Project:
									</label>
									<select class="form-control" id="select2Project" name="charge_to" data-validation="required">
										<option></option>
										<?php
											$query = $this->db->query("SELECT * FROM projects WHERE status = 1");
											$projects = $query->result_array();
											if ($projects) {
												foreach ($projects as $_projects) {
													echo "<option value='{$_projects['id']}'>{$_projects['name']}</option>";
												}
											}
										?>
									</select>
								</div>
								<div class="form-group m-form__group">
									<label>
										Work Order #:
									</label>
									<div class="m-input-icon m-input-icon--right">
										<div class="m-typeahead">
                                            <input type="text" name="work_number" id="m_typeahead_work_number" class="form-control m-input tt-input"
                                                   autocomplete="off" data-validation="required">
                                        </div>
									</div>
								</div>
								<div class="form-group m-form__group">
									<label>
										Accomplishment:
									</label>
									<div class="m-input-icon m-input-icon--right">
										<textarea name="accomplishment" class="form-control m-input" rows="3" ></textarea>
									</div>
								</div>
								<div class="form-group m-form__group">
									<label>
										Remarks:
									</label>
									<div class="m-input-icon m-input-icon--right">
										<textarea name="remarks" class="form-control m-input" rows="2"></textarea>
									</div>
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group m-form__group">
									<label>
										Issued To / Driver:
									</label>
									<select class="form-control" id="select2Driver" name="issued_to" data-validation="required">
										<option></option>
										<?php
											$query = $this->db->query("SELECT * FROM drivers");
											$drivers = $query->result_array();
											if ($drivers) {
												foreach ($drivers as $_drivers) {
													echo "<option value='{$_drivers['id']}'>{$_drivers['firstname']} {$_drivers['lastname']}</option>";
												}
											}
										?>
									</select>
								</div>
								<div class="form-group m-form__group">
									<label>
										Vehicle:
									</label>
									<select class="form-control" id="select2Vehicle" name="vehicle_id" data-validation="required">
									<option></option>
										<?php
											$query = $this->db->query("SELECT * FROM vehicles");
											$vehicles = $query->result_array();
											if ($drivers) {
												foreach ($vehicles as $_vehicles) {
													echo "<option value='{$_vehicles['id']}'>{$_vehicles['plate_no']} | {$_vehicles['name']}</option>";
												}
											}
										?>
									</select>
								</div>
								<div class="form-group m-form__group">
									<label>
										Odo / Hour Meter:
									</label>
									<div class="m-input-icon m-input-icon--right">
										<input type="text" name="meter" class="form-control m-input"
                                                   autocomplete="off" data-validation="required number" data-validation-allowing="float">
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
												<input type="text" name="totalizer_start" class="form-control m-input"
														autocomplete="off" data-validation="required number" data-validation-allowing="float">
											</div>
										</div>
										<div class="col-md-4">
											<label>
												End
											</label>
											<div class="m-input-icon m-input-icon--right">
												<input type="text" name="totalizer_end" class="form-control m-input"
														autocomplete="off" data-validation="required number" data-validation-allowing="float">
											</div>
										</div>
										<div class="col-md-4">
											<label>
												Time:
											</label>
											<div class="m-input-icon m-input-icon--right">
												<input type="text" name="totalizer_reading_time" class="form-control m-input"
														autocomplete="off" data-validation="required">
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
										<input type="text" name="issuance_date" class="form-control m-input"
												autocomplete="off">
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
										<input type="text" name="qty" class="form-control m-input"
												autocomplete="off" style="
												height: 100px;
												border: 2px solid #000000;
												font-size: 7em;
												color: #000;
												text-align: right;"
												placeholder="0.00" 
												data-validation="required">
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="m-portlet__foot">
                        <div class="row align-items-center">
                            <div class="col-lg-6 m--valign-middle">

                            </div>
                            <div class="col-lg-6 m--align-right">
                                <button type="submit" class="btn btn-brand btn-submit">Submit</button>
                                <button type="button" class="btn btn-danger btnCancel btn-cancel_transaction">Cancel</button>
                            </div>
                        </div>
                    </div>
				</div>
			</form>
		</div>
	</div>
</div>

<script type="text/javascript">
	var _chargeTo = [];
	$("input[name=totalizer_reading_time]").timepicker();
	$("input[name=issuance_date]").datepicker({
            todayHighlight: true,
        })
		.datepicker('update', new Date());
	$("#select2Project").select2({placeholder : "Select project", width: "100%"});
	$("#select2Driver").select2({placeholder : "Select driver", width: "100%"});
	$("#select2Vehicle").select2({placeholder : "Select vehicle", width: "100%"});

	// $('#typehead_chargeTo').typeahead({
    //         hint: false,
    //         highlight: true,
    //         minLength: 1
    //     }, {
    //         name: 'approved_by',
    //         source: substringMatcher(_chargeTo)
    //     });

	// add issuance validate
    $.validate({
        form: '#add_issuance_form',
        lang: 'en',
        onSuccess: function (form) {
			$.ajax({
				url: form[0].action,
				type: "POST",
				dataType: "json",
				data: $("#add_issuance_form").find("input,select,textarea").serialize(),
				beforeSend: function () {
					$(".btn-submit").addClass("m-btn--custom m-loader m-loader--light m-loader--right");
				},
				success: function (data) {
					if (data.status) {
						toastr.success(data.toastr_msg, "Item has been added", 5000);
						window.open("<?php echo site_url("fuelissuance/printable"); ?>" + "/" + data.id, "_blank");
						setTimeout(function () {
						window.location.href = "<?php echo site_url('fuelissuance/index'); ?>";
								}, 1000);
						} else {
								toastr.error(data.toastr_msg, "Error inventory item", 5000);
							}
							$(".btn-submit").removeClass("m-btn--custom m-loader m-loader--light m-loader--right");
				}
			});
			return false;
		}
	});
</script>

