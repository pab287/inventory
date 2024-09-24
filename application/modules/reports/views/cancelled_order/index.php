<div class="m-content">
    <div class="row">
        <div class="col-lg-12">
            <!--begin::Portlet-->
            <div class="m-portlet m-portlet--mobile">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <h3 class="m-portlet__head-text">
                               	Cancelled Order Report
                            </h3>
                        </div>
                    </div>
                    <div class="m-portlet__head-tools">
                        <ul class="m-portlet__nav">
                            <li class="m-portlet__nav-item m-dropdown m-dropdown--inline m-dropdown--arrow m-dropdown--align-right m-dropdown--align-push"
                                data-dropdown-toggle="hover" aria-expanded="true">
                                <a href="#" class="m-portlet__nav-link m-portlet__nav-link--icon m-portlet__nav-link--icon-xl">
                                    <i class="la la-ellipsis-h m--font-brand"></i>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="m-portlet__body">
                    <!--begin: Datatable -->
                    <div class="m_datatable m-datatable m-datatable--default m-datatable--loaded m-datatable--scroll">
                        <table class="table table-striped table-bordered" id="table-cancelled_order" width="100%">
                            <thead>
                            <tr>
                                <th>Stock Code</th>
                                <th>Name</th>
                                <th># of Cancelled Transactions</th>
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

<!-- View List of Cancelled Transaction Data :: Start -->
<div class="modal fade" id="view_cancelled_transactions" role="dialog">
	<div class="modal-dialog modal-xl" role="document" style="max-width: 80%;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="">
                   Cancelled Transactions for <span class="stock_name"> </span>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="la la-remove"></span>
                </button>
            </div>
			<div class="modal-body">
				<table class="table table-striped table-bordered" id="table-issuance-archives" width="100%">
					<thead>
					<tr>
						<th>Reference #</th>
						<th>WS #</th>
						<th>Issued To</th>
						<th>Date</th>
						<th>Time</th>
						<th>Cancelled By</th>
						<th>Remarks</th>
						<th>Action</th>
					</tr>
					</thead>
					<tbody>
					</tbody>
				</table>
			</div>
			<div class="modal-footer">
				<button class="btn btn-secondary m-btn" data-dismiss="modal">Close</button>
			</div>
        </div>
    </div>
</div>

<script>
	var _csrf_token = "<?php echo $this->security->get_csrf_token_name(); ?>";
	var _csrf_hash = "<?php echo $this->security->get_csrf_hash(); ?>";

	var dt_average_inventory = $("#table-cancelled_order").DataTable({
		dom: 'B<"#irToolbar.toolbar">frtlip',
		ajax: {
			url: "<?php echo site_url("reports/get_cancelled_order"); ?>",
			type: "post",
			dataType: "json",
			data: {_csrf_token: _csrf_hash, daterange : null}
		},
		columns: [
			{data: "stock_code"},
			{data: "stock_name"},
			{data: "no_of_transaction"},
			{data: "btn"},
		],
		initComplete: function (settings, json) {
            $(".btnPdfAction").addClass("m-portlet__nav-link btn m-btn--square btn-warning text-white");
            $(".btnExcelAction").addClass("m-portlet__nav-link btn m-btn--square btn-warning text-white");
            $(".dt-buttons").appendTo("div#irToolbar");
        },
		buttons: [
			{
				extend: 'pdfHtml5',
				title: function () {
                    return "Cancelled Order Report as of " + m_startDate + " to " + m_endDate;
                },
                orientation: 'portrait',
                pageSize: 'LEGAL',
                className: 'btnPdfAction',
                filename: function () {
                    return "Cancelled Order Stocks as of " + m_startDate + " to " + m_endDate;
                }
			},{
				extend: 'excel',
				title: function () {
                    return "Cancelled Order Stocks Report as of " + m_startDate + " to " + m_endDate;
                },
                orientation: 'portrait',
                pageSize: 'LEGAL',
                className: 'btnPdfAction',
                filename: function () {
                    return "Cancelled Order Stocks as of " + m_startDate + " to " + m_endDate;
                }
			}
           
        ],order: [[2, "desc"]],
	});

	$("#table-cancelled_order").on("click","#viewCancelledTransactions",function(){
		var id = $(this).attr("data-id");
		$("#view_cancelled_transactions").modal("show");
	})

	var dt_issuanceArchives = $("#table-issuance-archives").DataTable({
        ajax: {
            url: "<?php echo site_url("issuance/get_issuance_archives"); ?>",
            type: "post",
            dataType: "json",
            data: {_csrf_token: _csrf_hash}
        },
        columns: [
            {data: "reference_no"},
            {data: "ws_no"},
            {data: "name"},
            {data: "cancelled_date"},
            {data: "cancelled_time"},
            {data: "cancelled_by"},
            {data: "cancel_remarks"},
        ]
    });
</script>
