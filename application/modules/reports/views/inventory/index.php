<style type="text/css">.redClass {
        background: #ff8888 !important;
    }</style>
<div class="m-content">
    <div class="row">
        <div class="col-lg-12">
            <!--begin::Portlet-->
            <div class="m-portlet m-portlet--mobile">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <h3 class="m-portlet__head-text">
                                Inventory Report
                            </h3>
                        </div>
                    </div>
                    <div class="m-portlet__head-tools">
                        <ul class="m-portlet__nav">
                            <li class="m-portlet__nav-item"></li>
                        </ul>
                    </div>
                </div>
                <div class="m-portlet__body">
                    <!--begin: Datatable -->
                    <div class="m_datatable m-datatable m-datatable--default m-datatable--loaded m-datatable--scroll">
                        <table class="table table-striped table-bordered" id="table-inventory_report" width="100%">
                            <thead>
                            <tr>
                                <th>STOCK CODE</th>
                                <th>INVENTORY CODE</th>
                                <th>ITEM DESCRIPTION</th>
                                <th>UNIT</th>
                                <th>BF</th>
                                <th>IN</th>
                                <th>OUT</th>
                                <th>BALANCE</th>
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
<!-- Search Issuance Data :: Start -->
<div class="modal fade" id="m_daterangepicker_modal" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="">
                    Search Inventory Data
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="la la-remove"></span>
                </button>
            </div>
            <form class="m-form m-form--fit m-form--label-align-right" id="form_searchdate">
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-control-label">Select Date Range</label>
                        <input type="text" name="daterange" class="form-control" id="m_daterange" readonly="" placeholder="Select time">
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary m-btn" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-brand m-btn btnAdvance_search" onclick="searchrange()">Search</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Search Attendance Data :: End -->
<script type="text/javascript">
    var _csrf_token = "<?php echo $this->security->get_csrf_token_name(); ?>";
    var _csrf_hash = "<?php echo $this->security->get_csrf_hash(); ?>";
    var _dateRange = "";

    $('#m_daterange').daterangepicker({
        buttonClasses: 'm-btn btn',
        applyClass: 'btn-primary',
        cancelClass: 'btn-secondary',
    });

    var _dtTable = $("#table-inventory_report").DataTable({
        dom: 'B<"#irToolbar.toolbar">frtlip',
        serverSide: false,
        processing: false,
        ajax: {
            url: "<?php echo base_url("reports/getInventoryDatarework"); ?>",
            type: "post",
            dataType: "json",
            data: function (d) {
                d._csrf_token = _csrf_hash;
                d.date_range = _dateRange;
            }
        }, columns: [
            {data: "sku", width: "15%"},
            {data: "inventory_sku", width: "15%"},
            // {data: "name", width: "30%"},
            {data: "uom_code", width: "10%"},
            {data: "balance_forwarded", width: "10%", className: "text-right"},
            {data: "inventoryIn", width: "10%", className: "text-right"},
            {data: "inventoryOut", width: "10%", className: "text-right"},
            {data: "balance", width: "15%", className: "text-right"},
        ], columnDefs: [{
            targets: "_all",
            defaultContent: "",
        }],
        pageLength: 0,
        lengthMenu: [[10, 20, 50, 100, 200, 500, -1], [10, 20, 50, 100, 200, 500, "All"]],
        createdRow: function (row, data, index) {
            const balance = parseFloat(data.balance.replace(/,/g, ''));
            if (balance < 0) {
                $(row).addClass("redClass");
            }
        },
        buttons: [{
            extend: 'pdfHtml5',
            title: "INVENTORY REPORT as of " + "<?php echo date("F d, Y")?>",
            orientation: 'portrait',
            pageSize: 'LEGAL',
            className: 'btnPdfAction',
            customize: function (win) {
                var rowCount = win.content[1].table.body.length;
                const balance = _dtTable.column(6).data().toArray();
                for (i = 1; i < rowCount; i++) {
                    win.content[1].table.body[i][3].alignment = 'right';
                    win.content[1].table.body[i][4].alignment = 'right';
                    win.content[1].table.body[i][5].alignment = 'right';
                    win.content[1].table.body[i][6].alignment = 'right';

                    const _balance = balance[i] ? parseFloat(balance[i].replace(/,/g, '')) : 0;

                    if (_balance < 0) {
                        const row = win.content[1].table.body[i + 1];
                        for (let c = 0; c < row.length; c++) {
                            row[c].fillColor = "#FF8888";
                        }
                    }
                }
            }
        }, {
            extend: 'excelHtml5',
            title: "INVENTORY REPORT as of " + "<?php echo date("F d, Y")?>",
            className: 'btnExcelAction',
            customize: function (xlsx) {
                const rowHeaders = 2;
                const sheet = xlsx.xl.worksheets['sheet1.xml'];
                const balance = _dtTable.column(6).data().toArray();

                for (let i = 0; i <= balance.length; i++) {
                    $('row:eq(' + (i + rowHeaders) + ') c', sheet).each(function () {
                        const _balance = balance[i] ? parseFloat(balance[i].replace(/,/g, '')) : 0;
                        if (_balance < 0) {
                            $(this).attr('s', '35');
                        }
                    });
                }

                $('row:nth-child(2) c', sheet).each(function () {
                    $(this).attr('s', '51');
                });
            },
        }], drawCallback: function (settings) {
            var _json = settings.json;
            if (typeof _json !== "undefined") {
                btnAction(_json);
            }
        },
        initComplete: function (settings, json) {
            var advAction = "<button id='inventory_report-search' class='m-portlet__nav-link btn m-btn--square btn-primary btnAdvance_search' data-toggle='modal' data-target='#m_daterangepicker_modal'>Advance Search</button>";
            $(".btnPdfAction").addClass("m-portlet__nav-link btn m-btn--square btn-warning text-white");
            $(".btnExcelAction").addClass("m-portlet__nav-link btn m-btn--square btn-warning text-white");
            $(".dt-buttons").appendTo("div#irToolbar");
            $("div#irToolbar > .dt-buttons").prepend(advAction);

        },
    });

    var searchrange = function () {
        var _dtRange = $("#form_searchdate #m_daterange");
        if (typeof _dtRange !== "undefined") {
            _dateRange = _dtRange.val();
            _dtTable.ajax.reload();
            $("#m_daterangepicker_modal").find("form")[0].reset()
            $("#m_daterangepicker_modal").modal("hide");
        }
    }

    var searchrange_ = function () {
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
                _dtTable.clear();
                _dtTable.rows.add(json.data).draw();
                $('#m_daterangepicker_modal').modal('hide');

                mApp.unblockPage();
            },
        });


    }

    $('#m_daterangepicker_1_modal').daterangepicker({
        buttonClasses: 'm-btn btn',
        applyClass: 'btn-primary',
        cancelClass: 'btn-secondary'
    });

    function btnAction(json) {
        var dtCount = 0;

        if (json) {
            dtCount = json.data.length;
        } else {
            dtCount = _dtTable.data().count();
        }

        if (dtCount == 0) {
            $(".buttons-pdf").attr("disabled", "disabled");
            $(".buttons-excel").attr("disabled", "disabled");
        } else {
            $(".buttons-pdf").removeAttr("disabled");
            $(".buttons-excel").removeAttr("disabled");
        }
    }

    $(document).ready(function () {
        $("#m_daterangepicker_modal").modal("show");
        $(".buttons-pdf").attr("disabled", "disabled");
        $(".buttons-excel").attr("disabled", "disabled");
    });
</script>