<div class="m-content">
    <div class="row">
        <div class="col-lg-12">
            <!--begin::Portlet-->
            <div class="m-portlet m-portlet--mobile">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <h3 class="m-portlet__head-text">
                               	Average Inventory Report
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
                        <table class="table table-striped table-bordered" id="table-average_inventory" width="100%">
                            <thead>
                            <tr>
                                <th>Stock Code</th>
                                <th>Name</th>
                                <th>Average Inventory</th>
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

<!-- Search Average Inventory Data :: Start -->
<div class="modal fade" id="m_daterangepicker_modal" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="">
                    Search Average Inventory Data
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="la la-remove"></span>
                </button>
            </div>
            <form class="m-form m-form--fit m-form--label-align-right" id="form_searchdate" action="<?php echo site_url("reports/get_average_inventory_range") ?>"
                  method="POST">
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-control-label">Select Date Range</label>
                        <input type="text" name="daterange" class="form-control" data-validation="required" id="m_daterangepicker_1_modal" readonly=""
                               value="10/24/1984" placeholder="Select time">
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary m-btn" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-brand m-btn btnAdvance_search" onclick="searchrange()">
                        Search
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
	var _csrf_token = "<?php echo $this->security->get_csrf_token_name(); ?>";
	var _csrf_hash = "<?php echo $this->security->get_csrf_hash(); ?>";
	$(document).ready(function () {
		//$("#m_daterangepicker_modal").modal("show");
	});


	m_startDate = moment().format("MMMM DD, YYYY");
	m_endDate = moment().format("MMMM DD, YYYY");
	var today = new Date();
	var x = {};
	// init daterange picker
	$('#m_daterangepicker_1_modal').daterangepicker({

		buttonClasses: 'm-btn btn',
		applyClass: 'btn-primary',
		cancelClass: 'btn-secondary',
	});


	var dt_average_inventory = $("#table-average_inventory").DataTable({
		dom: 'B<"#irToolbar.toolbar">frtlip',
		ajax: {
			url: "<?php echo site_url("reports/get_average_inventory_range"); ?>",
			type: "post",
			dataType: "json",
			data: {_csrf_token: _csrf_hash, daterange : null}
		},
		columns: [
			{data: "stock_code"},
			{data: "stock_name"},
			{data: "average_inventory"},
		],
		initComplete: function (settings, json) {
            $(".btnPdfAction").addClass("m-portlet__nav-link btn m-btn--square btn-warning text-white");
            $(".btnExcelAction").addClass("m-portlet__nav-link btn m-btn--square btn-warning text-white");
            $(".dt-buttons").appendTo("div#irToolbar");
            $("div.toolbar .dt-buttons").prepend('<button type="button" id="issuance_report-search" class="m-portlet__nav-link btn m-btn--square btn-primary btnAdvance_search"  data-toggle="modal" data-target="#m_daterangepicker_modal"><i class="fa fa-search"></i> Advance Search</button>');
        },
		buttons: [
			{
				extend: 'pdfHtml5',
				title: function () {
                    return "Average Inventory Stocks Report as of " + m_startDate + " to " + m_endDate;
                },
                orientation: 'portrait',
                pageSize: 'LEGAL',
                className: 'btnPdfAction',
                filename: function () {
                    return "Average Inventory Stocks as of " + m_startDate + " to " + m_endDate;
                }
			},{
				extend: 'excel',
				title: function () {
                    return "Average Inventory Stocks Report as of " + m_startDate + " to " + m_endDate;
                },
                orientation: 'portrait',
                pageSize: 'LEGAL',
                className: 'btnPdfAction',
                filename: function () {
                    return "Average Inventory Stocks as of " + m_startDate + " to " + m_endDate;
                }
			}
           
        ],order: [[2, "desc"]],
	});

	var searchrange = function () {
		var form_searchdate = $("#form_searchdate");
		$.ajax({
			url: form_searchdate.attr("action"),
			type: "POST",
			dataType: "json",
			data: form_searchdate.serialize(),
			beforeSend: function () {
				mApp.blockPage({
					overlayColor: '#000000',
					type: 'loader',
					state: 'primary',
					message: 'Please wait...',
				});

				$(".blockUI.blockMsg .m-blockui").removeAttr("style");
				$(".blockUI.blockMsg.blockPage").css("z-index", "2000");


			},
			success: function (json) {
				dt_average_inventory.clear();
				dt_average_inventory.rows.add(json.data).order( [ 2, 'desc' ] ).draw();
				$('#m_daterangepicker_modal').modal('hide');
				mApp.unblockPage();

			}
		});
	}
</script>
