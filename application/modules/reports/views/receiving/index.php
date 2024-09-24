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
                                Receiving Report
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
                        <table class="table table-striped table-bordered" id="table-receiving_report" width="100%">
                            <thead>
                            <tr>
                                <th>REF</th>
                                <th>INVOICE #</th>
                                <th>PO #</th>
                                <th>SUPPLIER</th>
                                <th>STOCK CODE</th>
                                <th>ITEM</th>
                                <th>QTY</th>
                                <th>UNIT</th>
                                <th>DATE RECEIVED</th>
                                <th>REMARKS</th>
                            </tr>
                            </thead>
                            <tbody>
                            </tbody>
                            <tfoot>
                            <tr>
                                <th colspan="5" style="text-align:right">Total:</th>
                                <th colspan="3"></th>
                            </tr>
                            </tfoot>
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
                    Search Receiving Data
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="la la-remove"></span>
                </button>
            </div>
            <form class="m-form m-form--fit m-form--label-align-right" id="form_searchdate" action="<?php echo site_url("reports/receiving_data") ?>"
                  method="POST">
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-control-label">Select Date Range</label>
                        <input type="text" name="daterange" class="form-control" id="m_daterangepicker_1_modal" readonly="" placeholder="Select time">
                    </div>

                    <div class="form-group">
                        <label for="sku">SKU</label>
                        <input type="text" id="sku" name="sku" class="form-control" autocomplete="off">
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
<!-- Search Attendance Data :: End -->
<script type="text/javascript">
    // init date range picker
    m_startDate = moment().format("MMMM DD, YYYY");
    m_endDate = moment().format("MMMM DD, YYYY");
    $('#m_daterangepicker_1_modal').daterangepicker({
        buttonClasses: 'm-btn btn',
        applyClass: 'btn-primary',
        cancelClass: 'btn-secondary'
    });

    var startDate = $("#m_daterangepicker_1_modal").data('daterangepicker').startDate;
    var endDate = $("#m_daterangepicker_1_modal").data('daterangepicker').endDate;

    var _csrf_token = "<?php echo $this->security->get_csrf_token_name(); ?>";
    var _csrf_hash = "<?php echo $this->security->get_csrf_hash(); ?>";

    $('#m_daterangepicker_1_modal').on('apply.daterangepicker', function (ev, picker) {
        m_startDate = picker.startDate.format('MMMM DD, YYYY');
        m_endDate = picker.endDate.format('MMMM DD, YYYY');
    });

    var _dtTable = $("#table-receiving_report").DataTable({
        dom: 'B<"#irToolbar.toolbar">frtlip',
        serverSide: false,
        processing: false,
        ajax: {
            url: "<?php echo base_url("reports/receiving_data"); ?>",
            type: "post",
            dataType: "json",
            data: {_csrf_token: _csrf_hash}
        }, columns: [
            {data: "reference_no", width: "8%"},
            {data: "invoice_dr_no", width: "8%"},
            {data: "po_no", width: "12%"},
            {data: "supplier", width: "10%"},
            {data: "sku", width: "10%"},
            {data: "name", width: "15%"},
            {data: "qty", width: "5%"},
            {data: "uom_code", width: "7%"},
            {data: "received_date", width: "10%"},
            {data: "remarks", width: "20%"},
        ],
        pageLength: 0,
        paging: false,
        lengthMenu: [[10, 20, 50, 100, 200, 500, -1], [10, 20, 50, 100, 200, 500, "All"]],
        createdRow: function (row, data, index) {
            if (data.status === "0") {
                $(row).addClass("redClass");
            }
        },
        buttons: [
            {
                extend: 'pdfHtml5',
                title: function () {
                    return "Receiving Report as of " + m_startDate + " to " + m_endDate;
                },
                customize: function (win) {
                    /**adjust table width**/
                    win.content[1].table.widths = ["8%", "8%", "9%", "10%", "10%", "15%", "5%", "7%", "8%", "20%"];

                    //hightlight cancelled item
                    var tblBody = win.content[1].table.body;
                    $("#table-receiving_report").find('tr').each(function (ix, row) {
                        var index = ix;
                        var rowElt = row;
                        if ($(this).hasClass("redClass")) {
                            $(rowElt).find('td').each(function (ind, elt) {
                                win.content[1].table.body[index][ind].fillColor = "#ff8888";
                                var str = win.content[1].table.body[index][ind].text;
                                win.content[1].table.body[index][ind].text = str.toUpperCase();
                            });
                        }
                        $(rowElt).find('td').each(function (ind, elt) {
                            var str = win.content[1].table.body[index][ind].text;
                            win.content[1].table.body[index][ind].text = str.toUpperCase();
                        });
                    });

                    // center col values
                    var rowCount = win.content[1].table.body.length;
                    for (i = 1; i < rowCount; i++) {
                        win.content[1].table.body[i][4].alignment = 'center';
                        win.content[1].table.body[i][6].alignment = 'center';
                        win.content[1].table.body[i][7].alignment = 'center';
                        win.content[1].table.body[i][8].alignment = 'center';
                    }
                },
                orientation: 'landscape',
                pageSize: 'LEGAL',
                className: 'btnPdfAction',
                filename: function () {
                    return "Receiving Report as of " + m_startDate + " to " + m_endDate;
                },
            },
            {
                extend: 'excelHtml5',
                title: function () {
                    return "Receiving Report as of " + m_startDate + " to " + m_endDate;
                },
                customize: function (xlsx) {
                    var sheet = xlsx.xl.worksheets['sheet1.xml'];
                    //console.log(sheet);
                    $("#table-receiving_report").find('tr').each(function (ix, row) {
                        var index = ix;
                        var rowElt = row;

                        //console.log(rowElt);
                        var x = 0;
                        if ($(this).hasClass("redClass")) {
                            var x = index + 1;
                            //console.log(x);
                            var indexsheet = 0;
                            $('row c', sheet).each(function () {

                                var indexsheet = $(this).parent().index();
                                //console.log(indexsheet);
                                if (indexsheet == x) {
                                    $(this).attr('s', '35');
                                    $(this).css('background', '#ff8888');
                                }
                            });
                        }
                        ;

                        $('row c is t', sheet).each(function () {
                            var str = $(this).text();
                            if (str != "") {
                                var upstr = str.toUpperCase();
                                $(this).text(upstr);
                            } else {
                                $(this).text("N/A");
                            }
                        });
                    });

                    $('row:nth-child(2) c', sheet).each(function () {
                        $(this).attr('s', '51');
                    });
                },
                className: 'btnExcelAction',
                filename: function () {
                    return "Receiving Report as of " + m_startDate + " to " + m_endDate;
                },
            },
        ],
        drawCallback: function (settings) {
            var _json = settings.json;
            if (typeof _json !== "undefined") {
                btnAction(_json);
            }
        },
        initComplete: function (settings, json) {
            $(".btnPdfAction").addClass("m-portlet__nav-link btn m-btn--square btn-warning text-white");
            $(".btnExcelAction").addClass("m-portlet__nav-link btn m-btn--square btn-warning text-white");
            $(".dt-buttons").appendTo("div#irToolbar");
            $("div.toolbar .dt-buttons").prepend('<button type="button" id="receiving_report-search" class="m-portlet__nav-link btn m-btn--square btn-primary btnAdvance_search"  data-toggle="modal" data-target="#m_daterangepicker_modal"><i class="fa fa-search"></i> Advance Search</button>');

        },
        footerCallback: function (row, data, start, end, display) {
            let api = this.api();
            const _data = api.data();

            const totalActive = _data
                .reduce((acc, next) => {
                    return parseFloat(acc) + (parseInt(next.status) === 1 ? parseFloat(next.qty) : 0);
                }, 0);

            const totalCancelled = _data
                .reduce((acc, next) => {
                    return parseFloat(acc) + (parseInt(next.status) === 0 ? parseFloat(next.qty) : 0);
                }, 0);

            const tableSearch = $("#table-receiving_report_filter input").val();
            const skuFilter = $("#sku").val();
            if (skuFilter) {
                const template = (parseFloat(totalActive) <= 0 && parseFloat(totalCancelled) <= 0) ? 0 :
                    `<span class="m--font-boldest">${totalActive.toLocaleString(undefined, {minimumFractionDigits: 2})}</span>
                 <span class="m--font-danger">(${totalCancelled.toLocaleString(undefined, {minimumFractionDigits: 2})})</span>`;

                $(api.column(5).footer()).html(template);
                $("#table-receiving_report tfoot").show();

            } else {
                $("#table-receiving_report tfoot").hide();
            }
        }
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
                _dtTable.clear();
                _dtTable.rows.add(json.data).draw();

                btnAction();
                $('#m_daterangepicker_modal').modal('hide');
                mApp.unblockPage();

            }
        });
    }

    function btnAction(json) {
        /*var dtCount = 0;

        if (json) {
            dtCount = json.data.length;
        } else {
            dtCount = _dtTable.data().count();
        }*/

        const dtCount = _dtTable.data().count();

        if (parseInt(dtCount) === 0) {
            $(".buttons-pdf").attr("disabled", "disabled");
            $(".buttons-excel").attr("disabled", "disabled");
        } else {
            $(".buttons-pdf").removeAttr("disabled");
            $(".buttons-excel").removeAttr("disabled");
        }
    }

    $(document).ready(function () {
        $("#m_daterangepicker_modal").modal("show");
    });

</script>