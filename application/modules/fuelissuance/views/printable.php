<div id="printable_issuance-form" align="center">
<style>
img#header-logo {
    max-width: 135px;
	position: relative;
    left: 50px;
}
#form-input_content span {
	width: 210px;
	/* border-bottom: 0.5px solid #000000; */
	display: inline-block;
}
table#form-input_table {
	border-collapse: collapse;
} 
table#form-input_table, table#form-input_table th, table#form-input_table td {
	border: 1px solid #000000;
}
div.form-title-container h3, div.form-title-container p {
	margin: 0;
}
div#printable_issuance-form p, div#printable_issuance-form label {
	font-size: 14px;
}
div#printable_issuance-form table th,
div#printable_issuance-form table td{
	font-size: 14px;
}
div.form-header {
    margin-top: 20px;
}

table, th, td {
    text-transform: uppercase;
}
@media print {
	img#header-logo {
		max-width: 135px;
		position: relative;
		left: 50px;
	}
	#form-input_content span {
		width: 210px;
		/* border-bottom: 0.5px solid #000000; */
		display: inline-block;
	}
	table#form-input_table {
		border-collapse: collapse;
	} 
	table#form-input_table, table#form-input_table th, table#form-input_table td {
		border: 1px solid #000000;
	}
	div.form-title-container h3, div.form-title-container p {
		margin: 0;
	}
	div#printable_issuance-form p, div#printable_issuance-form label {
		font-size: 14px;
	}
	div#printable_issuance-form table th,
	div#printable_issuance-form table td{
		font-size: 14px;
	}
	div#printable_issuance-form {
		margin: 15px 0px;
	}
	div.form-header {
		margin-top: 20px;
	}
	table, th, td {
		text-transform: uppercase;
	}	
}
</style>
<div class="form-header">
	<table width="780">
		<tbody>
			<tr>
				<td style="vertical-align: top;">
					<div class="form-title-container">
						<table width="100%">
							<thead>
								<tr>
									<td align="center">
										<h3>FUEL ISSUANCE SLIP<?php echo (isset($core_data->site_name) && $core_data->site_name)? " - ".strtoupper($core_data->site_name):""; ?></h3>
									</td>
								</tr>
								<tr>
									<td align="center">
										<p><small><span>HW-FM-IMA-016/FORM 02-025</span>&nbsp;&nbsp;&nbsp;&nbsp;<span>Rev 0</span>&nbsp;&nbsp;&nbsp;&nbsp;<span>03/09/21</span></small></p>
									</td>
								</tr>
							</thead>
						</table>
					</div>
				</td>
			</tr>
		</tbody>
	</table>
</div>
<div class="form-body">
<table width="780">
	<tbody>
		<tr>
			<td align="center">
				<table id="form-input_content" width="100%" cellpadding="0" cellspacing="0">
					<tbody>
						<tr>
							<td>
								<table width="100%" cellpadding="2" cellspacing="0">
									<tbody>
										<tr>
											<td>
												<tr>
													<td><strong>Reference #:</strong></td>
													<td><?php echo (isset($data["reference_no"]) && $data["reference_no"])? strtoupper($data["reference_no"]): "&nbsp;"; ?></td>

													<td><strong>Issuance Date:</strong></td>
													<td><?php echo (isset($data["issuance_date"]) && $data["issuance_date"])? strtoupper(date_format(date_create($data["issuance_date"]), "F j,Y")): "&nbsp;"; ?></td>
												</tr>
												<tr>
													<td><strong>Charge to:</strong></td>
													<td><?php echo (isset($data["charge_to"]) && $data["charge_to"])? strtoupper($data["charge_to"]): "&nbsp;"; ?></td>

													<td><strong>Driver / Issued to:</strong></td>
													<td><?php echo (isset($data["driver_name"]) && $data["driver_name"])? strtoupper($data["driver_name"]): "&nbsp;"; ?></td>
												</tr>
											</td>
											<td>
												<tr>
													<td><strong>Vehicle:</strong></td>
													<td><?php echo (isset($data["vehicle_name"]) && $data["vehicle_name"])? strtoupper($data["vehicle_name"]): "&nbsp;"; ?></td>
													<td><strong></strong></td>
													<td></td>
												</tr>
											</td>
											<td>
												<tr>
													<td><strong>Work Order #:</strong></td>
													<td><?php echo (isset($data["work_number"]) && $data["work_number"])? strtoupper($data["work_number"]): "&nbsp;"; ?></td>

													<td><strong>Odo / Hour Meter:</strong></td>
													<td><?php echo (isset($data["meter"]) && $data["meter"])? strtoupper($data["meter"]): "&nbsp;"; ?></td>
												</tr>
											</td>
											<td>
												<tr>
													<td><strong>Accomplishment:</strong></td>
													<td><?php echo (isset($data["accomplishment"]) && $data["accomplishment"])? strtoupper($data["accomplishment"]): "&nbsp;"; ?></td>

													<td align="center"><strong>Totalizer</strong></td>
													<td>&nbsp;</td>
												</tr>
											</td>
											<td>
												<tr>
													<td><strong>Remarks:</strong></td>
													<td><?php echo (isset($data["remarks"]) && $data["remarks"])? strtoupper($data["remarks"]): "&nbsp;"; ?></td>

													<td><strong>Start:</strong></td>
													<td><strong>End:</strong></td>
												</tr>
											</td>
											<td>
												<tr>
													<td>&nbsp;</td>
													<td>&nbsp;</td>

													<td><?php echo (isset($data["totalizer_start"]) && $data["totalizer_start"])? strtoupper($data["totalizer_start"]): "&nbsp;"; ?></td>
													<td><?php echo (isset($data["totalizer_end"]) && $data["totalizer_end"])? strtoupper($data["totalizer_end"]): "&nbsp;"; ?></td>
												</tr>
											</td>
											<td>
												<tr>
													<td>&nbsp;</td>
													<td>&nbsp;</td>

													<td><strong>Reading Time:</strong></td>
													<td><?php echo (isset($data["totalizer_reading_time"]) && $data["totalizer_reading_time"])? strtoupper(date_format(date_create($data["totalizer_reading_time"]), "H:i a")): "&nbsp;"; ?></td>
												</tr>
											</td>
											<td>
												<tr>
													<td>&nbsp;</td>
													<td>&nbsp;</td>

													<td><strong>Fuel Quantity:</strong></td>
													<td><span style="color: #000; font-size 2em;"><?php echo (isset($data["qty"]) && $data["qty"])? strtoupper($data["qty"]): "&nbsp;"; ?> LTRS.</span></td>
												</tr>
											</td>
										</tr>
									</tbody>
								</table>
							</td>
						</tr>
					</tbody>
				</table>
			</td>
		</tr>
		<tr>
			<td style="line-height: 5px; height: 5px;">&nbsp;</td>
		</tr>
	</tbody>
</table>
</div>
<div class="form-footer">
<table width="780">
	<tbody>
		<tr>
			<td style="line-height: 25px; height: 25px;">&nbsp;</td>
		</tr>
		<tr>
			<td align="center">
				<table id="form-input_content" width="100%" cellpadding="0" cellspacing="0">
					<tbody>
						<tr>
							<td colspan="3">&nbsp;</td>
						</tr>
						<tr>
							<td align="left">
									<span style="margin-left: 10px; text-align: center;"><?php echo (isset($data["driver_name"]) && $data["driver_name"])? strtoupper($data["driver_name"]): "&nbsp;"; ?></span>
									<span style="margin-left: 10px; text-align: center; border-top: 1px dashed #000000;"><strong>Received By</strong></span>
							</td>
							<td align="right">
								
							</td>
							<td align="right">
									<span style="margin-left: 10px; text-align: center;"><?php echo $data["issued_by"];?></span>
									<span style="margin-left: 10px; text-align: center; border-top: 1px dashed #000000;"><strong>Issued By</strong></span>
							</td>
						</tr>
					</tbody>
				</table>
			</td>
		</tr>
</table>
</div>
<script>
setTimeout(function(){
	window.print();
	window.close();
}, 200);
</script>
</div>
