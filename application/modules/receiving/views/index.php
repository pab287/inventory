<?php $actions = $this->core_layout->getCurrentActions(); ?>

<style>
    /*#new-price-container {
        display: none;
    }

    #new-qty-container {
        display: none;
    }

    #update-remarks-container {
        display: none;
    }*/

    #pi-ref-container {
        display: none;
    }
</style>
<?php
	$noti = $this->core_layout->getPendingCancellationCount('receiving') > 0 ? "<span class='m-badge m-badge--warning m-badge--wide'>".$this->core_layout->getPendingCancellationCount('receiving')."</span>" : "";
?>

<div class="m-content">
    <div class="row">
        <div class="col-lg-12">
            <!--begin::Portlet-->
            <div class="m-portlet m-portlet--mobile">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <h3 class="m-portlet__head-text">
                                Receiving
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
                            <li class="m-portlet__nav-item m-dropdown m-dropdown--inline m-dropdown--arrow m-dropdown--align-right m-dropdown--align-push"
                                data-dropdown-toggle="hover" aria-expanded="true">
                                <a href="#" class="m-portlet__nav-link m-portlet__nav-link--icon m-portlet__nav-link--icon-xl">
                                    <i class="la la-ellipsis-h m--font-brand"></i> <?php echo $noti;?>
                                </a>
                                <div class="m-dropdown__wrapper">
                                    <span class="m-dropdown__arrow m-dropdown__arrow--right m-dropdown__arrow--adjust"
                                          style="left: auto; right: 22.5px;"></span>
                                    <div class="m-dropdown__inner">
                                        <div class="m-dropdown__body">
                                            <div class="m-dropdown__content">
                                                <ul class="m-nav">
                                                    <li class="m-nav__section m-nav__section--first">
														<span class="m-nav__section-text">
															Quick Action
														</span>
                                                    </li>
													<li class="m-nav__item">
                                                        <a href="javascript:void()" class="m-nav__link" data-toggle="modal"
                                                           data-target="#modal_pending_cancellation">
                                                            <i class="m-nav__link-icon flaticon-warning-2"></i>
                                                            <span class="m-nav__link-text">
																Pending Cancellation <?php echo $noti;?>
															</span>
                                                        </a>
                                                    </li>
													<li class="m-nav__item">
                                                        <a href="javascript:void()" class="m-nav__link" data-toggle="modal"
                                                           data-target="#modal_archives">
                                                            <i class="m-nav__link-icon flaticon-open-box"></i>
                                                            <span class="m-nav__link-text">
																Cancelled
															</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="m-portlet__body">
                    <!--begin: Datatable -->
                    <div class="m_datatable m-datatable m-datatable--default m-datatable--loaded m-datatable--scroll">
                        <table class="table table-striped table-bordered" id="table-receiving" width="100%">
                            <thead>
                            <tr>
                                <th>Reference #</th>
                                <th>Invoice/DR #</th>
                                <th>P.O. #</th>
                                <th>Supplier</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Received By</th>
                                <th>Remarks</th>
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

<!-- Modal View Transaction Begin -->
<div class="modal fade" id="modal-view-receiving" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
     style="display: none; z-index: 9999;" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    Receiving view
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">
						×
					</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="m_datatable m-datatable m-datatable--default m-datatable--loaded m-datatable--scroll">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group m-form__group">
                                <label>
                                    Supplier Name:
                                </label>
                                <input disabled="disabled" type="text" name="supplier" class="form-control m-input" data-validation="required">
                            </div>
                            <div class="form-group m-form__group">
                                <label>
                                    Invoice / DR No.:
                                </label>
                                <input disabled="disabled" type="text" name="invoice_dr_no" class="form-control m-input" data-validation="required">
                            </div>
                            <div class="form-group m-form__group">
                                <label>
                                    Project Name:
                                </label>
                                <input disabled="disabled" type="text" name="project_name" class="form-control m-input" data-validation="required">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group m-form__group">
                                <label>
                                    Reference No.:
                                </label>
                                <input disabled="disabled" type="text" name="reference_no" class="form-control m-input" data-validation="required">
                            </div>
                            <div class="form-group m-form__group">
                                <label>
                                    Date Received:
                                </label>
                                <input disabled="disabled" type="text" name="received_date" class="form-control m-input" data-validation="required">
                            </div>
                            <div class="form-group m-form__group">
                                <label>
                                    PO No.:
                                </label>
                                <input disabled="disabled" type="text" name="po_no" class="form-control m-input" data-validation="required">
                            </div>
                            <div class="form-group m-form__group">
                                <label>
                                    Remarks
                                </label>
                                <textarea disabled="disabled" class="form-control m-input" name="remarks" rows="3"></textarea>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="m_datatable m-datatable m-datatable--default m-datatable--loaded m-datatable--scroll col-md-12">
                            <div class="row">
                                <div class="col-md-12">
                                    <table class="table table-striped table-bordered m-datatable__table" id="table-receiving-contents" width="100%">
                                        <thead>
                                        <tr>
                                            <th>Stock Code</th>
                                            <th>Item Description</th>
                                            <th>Unit</th>
                                            <th>Qty</th>
                                            <th>Unit Price</th>
                                            <th>Amount</th>
                                        </tr>
                                        </thead>
                                        <tbody>

                                        </tbody>
                                        <tfoot align="right">
                                        <tr>
                                            <th colspan="5" align="right">Total</th>
                                            <th></th>
                                        </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-danger" data-dismiss="modal">Close</button>
                <button class="btn btn-primary btnPrint">Print</button>
            </div>
        </div>
    </div>
</div>
<!-- Modal View Transaction End -->

<!-- Modal Cancel Remarks Begin -->
<div class="modal fade" id="modal_cancel_remarks" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" style="display: none;"
     aria-hidden="true">
    <div class="modal-dialog modal-m" role="document">
        <form id="formCancel" action="<?php echo site_url('receiving/cancel_receiving'); ?>" method="POST">
            <input type="hidden" name="id">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        Cancel Receiving Transaction
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">
							×
						</span>
                    </button>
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
<!-- Modal View Transaction End -->

<!-- Modal Archives Begin -->
<div class="modal fade" id="modal_archives" tabindex="1" role="dialog" aria-labelledby="exampleModalLabel" style="display: none;" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document" style="max-width: 80%;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    Receiving Archives
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">
						×
					</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="m_datatable m-datatable m-datatable--default m-datatable--loaded m-datatable--scroll">
                    <div class="row">
                        <div class="col-md-12">
                            <table class="table table-striped table-bordered" id="table-receiving-archives" width="100%">
                                <thead>
                                <tr>
                                    <th>Reference #</th>
                                    <th>Supplier</th>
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
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Modal Archives End -->

<!-- Modal Cancellation Begin -->
<div class="modal fade" id="modal_pending_cancellation" tabindex="1" role="dialog" aria-labelledby="exampleModalLabel" style="display: none;" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document" style="max-width: 80%;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    Pending Cancellation
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">
						×
					</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="m_datatable m-datatable m-datatable--default m-datatable--loaded m-datatable--scroll">
                    <div class="row">
                        <div class="col-md-12">
                            <table class="table table-striped table-bordered" id="table-receiving-pending-cancellation" width="100%">
                                <thead>
                                <tr>
                                    <th>Reference #</th>
                                    <th>Cancelled By</th>
                                    <th>Cancellation Date</th>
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
    </div>
</div>
<!-- Modal Cancellation End -->

<!-- query builder modal -->
<div class="modal fade" id="modal_query_builder" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document" style="max-width: 80%;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Query Builder</h5>
            </div>
            <div class="modal-body">
                <div class="m-form m-form--label-align-right m--margin-top-20 m--margin-bottom-30">
                    <div class="form-group">
                        <label class="control-label col-md-2">Fields</label>
                        <div class="col-md-8">
                            <select id="rpt_flds" name="rpt_flds[]" data-placeholder="Select field" multiple="true" class="form-control"></select>
                        </div>
                    </div>
                </div>
                <div class="m-form m-form--label-align-right m--margin-top-20 m--margin-bottom-30">
                    <div class="form-group">
                        <label class="control-label col-md-2">Order By</label>
                        <div>
                            <div class="col-md-8">
                                <select id="rpt_order" name="rpt_order" data-placeholder="Select field" class="form-control"></select>
                            </div>
                            <br/>
                            <div class="col-md-4">
                                <select id="order_by" name="order_by" data-placeholder="Select field" class="form-control">
                                    <option value="ASC">Ascending</option>
                                    <option value="DESC">Descending</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="m-form m-form--label-align-right m--margin-top-20 m--margin-bottom-30">
                    <label class="control-label col-md-2">Filter</label>
                    <div id="builder" class="col-lg-12"></div>
                </div>
                <div class="m-form m-form--label-align-right m--margin-top-20 m--margin-bottom-30">
                    <div class="col-lg-12 m--align-right">
                        <div class="btn-group">
                            <button class="btn btn-success" id="generate"><i class="fa fa-search"></i> Generate</button>
                            <button class="btn btn-default"><i class="fa fa-refresh"></i> Reset</button>
                        </div>
                    </div>
                </div>
                <input id="query" name="query" type="hidden" class="form-control" readonly>
                <hr>
                <div id="resTable">

                </div>
            </div>
        </div>
    </div>
</div>

<!-- yes/no modal -->
<div class="modal fade" id="modal_yes_no" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm action</h5>
            </div>
            <div class="modal-body">
               <p class="text-confirm"></p>
            </div>
			<div class="modal-footer">
                <button type="button" class="btn btn-danger btnCancel" data-dismiss="modal">No</button>
				<button type="button" data-id="" data-submission-type="" class="btn btn-success btnApprove btnYes" data-id="" data-dismiss="modal">Yes</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" tabindex="-1" role="dialog" id="under-maintenance-modal">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><span class="m--font-bolder">Oops!</span> Under Maintenance</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="under-maintenance-message">Modal body text goes here.</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger btnCancel" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view("modals/edit_receiving_modal") ?>
<?php $this->load->view("modals/edit_received_item_modal") ?>

<script type="text/javascript">
    var _currentActions = <?php echo json_encode($actions); ?>;
    var _csrf_token = "<?php echo $this->security->get_csrf_token_name(); ?>";
    var _csrf_hash = "<?php echo $this->security->get_csrf_hash(); ?>";
    var _global_id = 0;
    var _modalPrint = $("#modal-view-receiving");
    let btnEditQty = false;
    let btnEditPrice = false;

    var _dtUserRole = $("#table-receiving").DataTable({
        dom: '<"toolbar">frtlip',
        serverSide: true,
        processing: true,
        ajax: {
            url: "<?php echo base_url("receiving/get_receiving_list"); ?>",
            type: "post",
            dataType: "json",
            data: {_csrf_token: _csrf_hash}
        }, columns: [
            {data: "reference_no", width: "9%"},
            {data: "invoice_dr_no", width: "9%"},
            {data: "po_no", width: "8%"},
            {data: "supplier", width: "15%",},
            {data: "received_date", render: function(data, type) {
                return type === 'sort' ? data : moment(data).format('YYYY/MM/D')}},
            {data: "received_time"},
            {data: "created_by"},
            {data: "remarks", width: "25%",},
            {data: null, width: "10%", className: "text-center"},
        ], columnDefs: [{
            data: null,
            defaultContent: "",
            targets: -1,
            orderable: false,
            render: function (data, type, row, meta) {
                return itemDatatableActions(row.id);
            },
        }, {
            targets: "_all",
            defaultContent: "",
		}],
        order: [[5, "desc"]],
        initComplete: function (settings, json) {
            if (typeof roleActionUpdate == "function") {
                roleActionUpdate();
            }
        }
    });

    // Grab the datatables input box and alter how it is bound to events
    $(".dataTables_filter input")
        .unbind()
        .bind("input", function (e) {
            // If the length is 3 or more characters, or the user pressed ENTER, search
            //if(this.value.length >= 3 || e.keyCode == 13) {
            if (this.value.length >= 3) {
                _dtUserRole.search(this.value).draw();
            }
            if (this.value == "") {
                _dtUserRole.search("").draw();
            }
            return;
        });

    $("div.toolbar").html('<button type="button" id="receiving-new" class="m-portlet__nav-link btn m-btn--square btn-success btnNew"  data-toggle="modal" data-target="#modal-receiving-new"><i class="fa fa-plus"></i> New </button>');

    function itemDatatableActions($id) {
        if ($id) {
            var _actionButton = "";
            if (typeof _currentActions !== "undefined" && jQuery.inArray("edit", _currentActions) !== -1) {
                _actionButton += " " +
                    "<button type='button' " +
                    "        class='btn btn-default m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill btnEditRcv' " +
                    "        onclick='openEditReceivingModal(" + $id + ")'>" +
                    "   <i class='la la-edit'></i>" +
                    "</button>";
            }

            if (typeof _currentActions !== "undefined" && jQuery.inArray("edit", _currentActions) !== -1) {
                _actionButton += " " +
                    "<button type='button' " +
                    "        class='btn btn-default m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill btnEditItem' " +
                    "        data-id='" + $id + "'>" +
                    "   <i class='la la-print'></i>" +
                    "</button>";
            }

            if (typeof _currentActions !== "undefined" && jQuery.inArray("cancel", _currentActions) !== -1) {
                _actionButton += " " +
                    "<button type='button' " +
                    "        class='btn btn-default m-btn m-btn--hover-warning m-btn--icon m-btn--icon-only m-btn--pill btnCancel cancel-receiving' " +
                    "        data-id='" + $id + "'>" +
                    "   <i class='la la-ban'></i>" +
                    "</button>";
            }
            return _actionButton;
        } else {
            return false;
        }
    }

    function openEditReceivingModal(id) {
        const _modal = "#edit-receiving-modal";
        $.ajax({
            url: `${base_url}/receiving/get_receiving_details/${id}`,
            type: "GET",
            dataType: "JSON",
            success: function (response) {
                const details = response.details;
                const date_received = details.received_date ? moment(details.received_date).format("MMM. DD,YYYY hh:mm A") : "---";

                $(_modal + " #reference_no").val(details.reference_no);
                $(_modal + " #invoice_dir_no").val(details.invoice_dr_no);
                $(_modal + " #po_no").val(details.po_no);
                $(_modal + " #received_by").val(details.received_by);
                $(_modal + " #received_date").val(date_received);
                $(_modal + " #supplier").val(details.supplier);
                $(_modal + " #project_name").val(details.project_name);
                $(_modal + " #remarks").val(details.remarks);
                $(_modal + " #id").val(details.id);

                getEditReceivingContents(id);
                $(_modal).modal("show");
            }
        });
    }

    function getEditReceivingContents(id) {
        const dt = $("#table-edit-receiving-contents")
            .DataTable({
                dom: '<"toolbar">rtlp',
                serverSide: true,
                processing: true,
                destroy: true,
                ajax: {
                    url: `${base_url}/receiving/get_edit_receiving_contents/${id}`,
                    type: "post",
                    dataType: "json",
                    data: {_csrf_token: _csrf_hash}
                }, columns: [
                    {data: "sku", width: "15%"},
                    {
                        data: "name",
                        render: function (data, type, row) {
                            let str = data;

                            if (row.pi_contents_id) {
                                const url = base_url + "inventory/edit_physical_inventory/" + row.pi_id;
                                str += "<br/>" +
                                    "<a href='" + url + "' target='_blank'" +
                                    "   class='m--regular-font-size-sm1 mt-2 mb-0 m--font-primary m--font-boldest'>REF. NO: " + row.pi_ref_no + "</a>";
                            }

                            return str;
                        }
                    },
                    {data: "uom_code", width: "8%"},
                    {data: "qty", width: "8%"},
                    {data: "unit_price", width: "12%"},
                    {
                        data: null,
                        render: function (data, type, row) {
                            let buttons = "";

                            if (_actions.includes("btnEdit")) {
                                buttons += "" +
                                    "<button class='btn btn-default m-btn m-btn--icon m-btn--icon-only m-btn--pill m-btn--hover-primary'" +
                                    "   onclick='openEditReceivedItemModal(" + row.id + ", " + row.pi_contents_id + ", \"" + row.pi_ref_no + "\")'" +
                                    "   type='button'>" +
                                    "   <i class='fa fa-edit'></i>" +
                                    "</button>";
                            }

                            return buttons;
                        },
                        orderable: false,
                        className: "text-center"
                    }
                ],
                autoWidth: false,
            });

        $.validate({
            form: '#frm-edit-received-item-modal',
            lang: 'en',
            scrollToTopOnError: false,
            onSuccess: function (form) {
                var _data = jQuery(form[0]).serializeArray();
                var _btnSubmit = $(form[0]).find(".btnSave");

                _data.push({name: "old_qty", value: $("#old-qty").val()});
                _data.push({name: "old_price", value: $("#old-price").val()});
                _data.push({name: "edit_qty", value: btnEditQty});
                _data.push({name: "edit_price", value: btnEditPrice});

                const newQty = parseFloat($("#new-qty").val());
                const variance = parseFloat($(form).find("#variance").val());
                const errContainer = $("#error-message-container");

                if (newQty > variance) {
                    errContainer
                        .empty()
                        .append('<div class="alert alert-danger m-alert--outline mt-1">' +
                            '         The quantity you entered has exceeded available variance quantity.' +
                            '    </div>');
                } else {
                    $.ajax({
                        url: `${base_url}/receiving/update_receiving_item`,
                        type: "POST",
                        dataType: "json",
                        data: _data,
                        beforeSend: function () {
                            if (typeof _btnSubmit !== "undefined") {
                                _btnSubmit.addClass("m-btn--custom m-loader m-loader--light m-loader--right");
                            }
                        },
                        success: function (data) {
                            if (parseInt(data) === 1) {
                                toastr.success("Receiving update requests successfully saved.", "Update Request Saved.", {timeOut: 10000});
                            } else if (parseInt(data) === 2) {
                                toastr.warning("No changes detected on item.", "Nothing to update.", {timeOut: 10000});
                            } else {
                                toastr.error("A problem occurred while saving request.", "Error.", {timeOut: 10000});
                            }
                            dt.ajax.reload();
                            $("#new-qty").val("");
                            $("#new-price").val("");
                            $("#update-remarks").val("").removeAttr("data-validation");
                            $("#edit-received-item_modal").modal("hide");

                            if (typeof _btnSubmit !== "undefined") {
                                _btnSubmit.removeClass("m-btn--custom m-loader m-loader--light m-loader--right");
                            }
                        }
                    });

                    errContainer.find(".alert").alert("close");
                }

                return false;
            }
        });
    }

    $("#new-qty, #new-price")
        .on("input", function () {
            const nqty = $("#new-qty").val();
            const nprice = $("#new-price").val();

            if (nqty || nprice) {
                $("#update-remarks").attr("data-validation", "required");
            } else {
                $("#update-remarks").val("").removeAttr("data-validation");
            }
        });

    $("#new-qty")
        .donetyping(function () {
            const pi_ref_no = $("#pi_ref_no").val();
            const variance = parseFloat($("#variance").val());
            const newQty = parseFloat($(this).val());
            const errContainer = $("#error-message-container");

            if (pi_ref_no) {
                if (newQty > variance) {
                    errContainer
                        .empty()
                        .append('<div class="alert alert-danger m-alert--outline mt-1">' +
                            '         The quantity you entered has exceeded available variance quantity.' +
                            '    </div>');
                } else {
                    errContainer.find(".alert").alert("close");
                }
            } else {
                errContainer.find(".alert").alert("close");
            }

        });

    function openEditReceivedItemModal(id, pi_contents_id, pi_ref_no) {
        const _modal = "#edit-received-item_modal";
        const errContainer = $("#error-message-container");

        $.ajax({
            url: `${base_url}/receiving/get_receiving_item_details/${id}`,
            type: "GET",
            dataType: "JSON",
            success: function (response) {
                $(_modal + " [name='id']").val(response.id);
                $(_modal + " #sku").val(response.sku);
                $(_modal + " #description").val(response.name.trim());
                $(_modal + " #old-qty").val(response.qty);
                $(_modal + " #old-price").val(response.unit_price);

                $(_modal + " #new-qty").val(null);
                $(_modal + " #new-price").val(null);

                if (pi_ref_no !== "null") {
                    $(_modal + " #pi_ref_no").val(pi_ref_no);
                    $(_modal + " #variance").val(response.variance);
                    $("#pi-ref-container").css("display", "flex").fadeIn(150);
                } else {
                    $(_modal + " #pi_ref_no").val(null);
                    $(_modal + " #variance").val(null);
                    $("#pi-ref-container").fadeOut(150);
                }

                errContainer.find(".alert").alert("close");

                $(_modal).modal("show");
            }
        });
    }

    var dt_recevingArchives = $("#table-receiving-archives").DataTable({
        serverSide: true,
        processing: true,
        ajax: {
            url: "<?php echo site_url("receiving/get_receiving_archives"); ?>",
            type: "post",
            dataType: "json",
            data: {_csrf_token: _csrf_hash}
        },
        columns: [
            {data: "reference_no"},
            {data: "supplier"},
            {data: "cancelled_date"},
            {data: "cancelled_time"},
            {data: "cancelled_by"},
            {data: "cancel_remarks"},
            {data: "btn", width: "8%", className: "text-center"},
        ]
    });

	var dt_recevingCancellation = $("#table-receiving-pending-cancellation").DataTable({
        serverSide: true,
        processing: true,
        ajax: {
            url: "<?php echo site_url("receiving/get_receiving_pending_cancellation"); ?>",
            type: "post",
            dataType: "json",
            data: {_csrf_token: _csrf_hash}
        },
        columns: [
            {data: "reference_no"},
			{data: "cancelled_by"},
            {data: "cancelled_date"},
            {data: "cancel_remarks"},
            {data: "btn", width: "8%", className: "text-center"},
        ]
    });

    //view receiving transaction on modal
    $("#table-receiving-archives").on("click", ".btnViewarchivedContents", function () {
        var id = $(this).attr("data-id");
        $("#modal-view-receiving").modal("show");
        $.ajax({
            url: "<?php echo site_url('receiving/getReceiving');?>",
            dataType: "json",
            type: "POST",
            data: {id: id},
            success: function (data) {
                $("input[name='supplier']").val(data.supplier);
                $("input[name='reference_no']").val(data.reference_no);
                $("input[name='invoice_dr_no']").val(data.invoice_dr_no);
                $("input[name='po_no']").val(data.po_no);
                $("input[name='project_name']").val(data.project_name);
                $("input[name='received_date']").val(data.received_date);
                $("textarea[name='remarks']").val(data.remarks);

                $("#modal-view-receiving button.btnPrint").attr("data-id", id);
                _global_id = id;
                dtModalTable.ajax.reload();
            }
        });
    });


    //navigate to add new page
    $("#receiving-new").on("click", function () {
        window.location.href = "<?php echo site_url('receiving/add_new_page')?>";
    });

    //view receiving transaction on modal
    $("#table-receiving").on("click", ".btnEditItem", function () {
        var id = $(this).attr("data-id");
        $("#modal-view-receiving").modal("show");
        $.ajax({
            url: "<?php echo site_url('receiving/getReceiving');?>",
            dataType: "json",
            type: "POST",
            data: {id: id},
            success: function (data) {
                $("input[name='supplier']").val(data.supplier);
                $("input[name='reference_no']").val(data.reference_no);
                $("input[name='invoice_dr_no']").val(data.invoice_dr_no);
                $("input[name='po_no']").val(data.po_no);
                $("input[name='project_name']").val(data.project_name);
                $("input[name='received_date']").val(moment(data.received_date).format("YYYY-MM-DD hh:mm A"));
                $("textarea[name='remarks']").val(data.remarks);

                $("#modal-view-receiving button.btnPrint").attr("data-id", id);
                _global_id = id;
                dtModalTable.ajax.reload();
            }
        });
    });

	//view receiving transaction on modal for pending cancellation
    $("#table-receiving-pending-cancellation").on("click", ".btnEditItem", function () {
        var id = $(this).attr("data-id");
        $("#modal-view-receiving").modal("show");
        $.ajax({
            url: "<?php echo site_url('receiving/getReceiving');?>",
            dataType: "json",
            type: "POST",
            data: {id: id},
            success: function (data) {
                $("input[name='supplier']").val(data.supplier);
                $("input[name='reference_no']").val(data.reference_no);
                $("input[name='invoice_dr_no']").val(data.invoice_dr_no);
                $("input[name='po_no']").val(data.po_no);
                $("input[name='project_name']").val(data.project_name);
                $("input[name='received_date']").val(moment(data.received_date).format("YYYY-MM-DD hh:mm A"));
                $("textarea[name='remarks']").val(data.remarks);

                $("#modal-view-receiving button.btnPrint").attr("data-id", id);
                _global_id = id;
                dtModalTable.ajax.reload();
            }
        });
    });

	//view receiving transaction on modal for pending cancellation
    $("#table-receiving-pending-cancellation").on("click", ".btnApproveCancel", function () {
        var id = $(this).attr("data-id");
        $("#modal_yes_no").modal("show");
		$("#modal_yes_no .text-confirm").text("Approve Cancellation?");
		$(".btnYes").attr("data-submission-type","approve");
		$(".btnYes").attr("data-id",id);
    });

	//view receiving transaction on modal for pending cancellation
	$("#table-receiving-pending-cancellation").on("click", ".btnDisapproveCancel", function () {
        var id = $(this).attr("data-id");
        $("#modal_yes_no").modal("show");
		$("#modal_yes_no .text-confirm").text("Disapprove Cancellation?");
		$(".btnYes").attr("data-submission-type","disapprove");
		$(".btnYes").attr("data-id",id);
    });

	$(".btnYes").on("click",function(){
		var submissionType = $(this).attr("data-submission-type");
		var id = $(this).attr("data-id");

		$.ajax({
			url: "<?php echo site_url('receiving/do_cancellation');?>",
            dataType: "json",
            type: "POST",
            data: {id: id, submissionType: submissionType},
            success: function (data) {
				console.log(data);
				dt_recevingCancellation.reload();
			}
		})
	});

    var dtModalTable = $("#table-receiving-contents").DataTable({
        serverSide: true,
        processing: true,
        ajax: {
            url: "<?php echo base_url("receiving/get_receiving_content"); ?>",
            type: "post",
            dataType: "json",
            data: function (parameter) {
                parameter.id = _global_id;
            },
        },
        /*** footerCallback: function ( row, data, start, end, display ) {
		var apx = this.api();
		
		console.log(apx);
            var api = this.api(), data;
            //console.log(api);
            var intVal = function ( i ) {
                return typeof i === 'string' ?
                    i.replace(/[\$,]/g, '')*1 :
                    typeof i === 'number' ?
                        i : 0;
            };

            var total = api
                .column( 5 )
                .data()
                .reduce( function (a, b) {
                    return intVal(a) + intVal(b);
                }, 0 );

                $( api.column( 0 ).footer() ).html("TOTAL").css("text-align","right");
                $( api.column( 5 ).footer() ).html(total).css("text-align","right");
    }, ***/
        drawCallback(settings) {
            var _status = settings.jqXHR.status;
            if (_status == 200) {
                var _jsonTotal = settings.json.total;
                var api = this.api();

                $(api.column(0).footer()).html("TOTAL").css("text-align", "right");
                $(api.column(5).footer()).html(_jsonTotal).css("text-align", "right");
            }
        },
        columnDefs: [
            {targets: [4, 5], className: "text-right"},
            {
                targets: 1,
                render: function (data, type, row) {
                    let str = data;

                    if (row[8]) {
                        const url = base_url + "inventory/edit_physical_inventory/" + row[7];
                        str += "<br/>" +
                            "<a href='" + url + "' target='_blank'" +
                            "   class='m--regular-font-size-sm1 mt-2 mb-0 m--font-primary m--font-boldest'>REF. NO: " + row[8] + "</a>";
                    }

                    return str;
                }
            }
        ],
        lengthChange: false,
        bInfo: false,
        paging: false,
        searching: false,

    });

    //open modal
    jQuery(document).on("click", ".btnCancel.cancel-receiving", function () {
        var _self = $(this);
        var dataId = _self.data("id");
        $("#modal_cancel_remarks input[name=id]").val(dataId);
        $("#modal_cancel_remarks").modal("show");
    });

    // cancel receiving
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
                        toastr.success(json.toastr_msg, "Cancelled Receiving", 5000);
                        $("#modal_cancel_remarks").modal("hide");
                        setTimeout(function () {
                            _dtUserRole.ajax.reload();
                            dt_recevingArchives.ajax.reload();
							dt_recevingCancellation.reload();
                        }, 500);
                    } else {
                        toastr.error(json.toastr_msg, "Error Cancelled Receiving", 5000);
                    }
                    $(".btn-submit").removeClass("m-btn--custom m-loader m-loader--light m-loader--right");
                }
            });
            return false;
        },
    });

    jQuery(document).on("click", ".btnPrint", function () {
        var _self = $(this);
        var dataId = _self.data("id");

        var toId = (dataId == _global_id) ? dataId : _global_id;
        _modalPrint.modal("hide");
        window.open("<?php echo site_url("inventory/printable/print_receiving_report"); ?>" + "/" + toId, "_blank");
    });

    // query builder start
    function init_builder() {
        var rules_basic = {
            condition: 'AND',
            rules: [{"id": "reference_no"}]
        };

        $('#builder').queryBuilder({
            'bt-tooltip-errors': {delay: 100},

            filters: [
                {id: 'reference_no', label: 'Reference #', type: 'string'},
                {id: 'supplier', label: 'Supplier', type: 'string'},
                {id: 'invoice_dr_no', label: 'Invoice/DR No.', type: 'string'},
                {id: 'project_name', label: 'Project Name', type: 'string'},
                {id: 'po_no', label: 'PO No', type: 'string'},
                {id: 'remarks', label: 'Remarks', type: 'string'},
                {id: 'received_date', label: 'Received Date', type: 'datetime'},
            ],

            rules: rules_basic
        });

        $('#btn-reset').on('click', function () {
            $('#builder').queryBuilder('reset');
        });

        $('#btn-set').on('click', function () {
            $('#builder').queryBuilder('setRules', rules_basic);
        });

        $('#btn-get').on('click', function () {
            var result = $('#builder').queryBuilder('getRules');

            if (!$.isEmptyObject(result)) {
                alert(JSON.stringify(result, null, 2));
            }
        });


    }

    function generate() {
        if ($('#table_fields tr').length == 1) {
            alert('Add some Fields first!');
        } else {
            var tbl_hdr_val = [];
            var tbl_hdr_text = [];
            $('[name="td_val[]"]').each(function () {
                tbl_hdr_val.push($(this).text());
            });
            $('[name="td_text[]"]').each(function () {
                tbl_hdr_text.push($(this).text());
            });
            list(tbl_hdr_val, tbl_hdr_text);
        }
    }

    jQuery(document).ready(function () {
        $('[name="rpt_flds[]"]').select2({width: "100%", data: dataorder});
        $('[name="rpt_order"]').select2({width: "100%", data: dataorder});
        init_builder();
    });

    var dataorder = [
        {"id": "", "text": ""},
        {"id": "reference_no", "text": "Reference #"},
        {"id": "supplier", "text": "Supplier"},
        {"id": "invoice_dr_no", "text": "Invoice/DR No."},
        {"id": "project_name", "text": "Project Name"},
        {"id": "po_no", "text": "PO No"},
        {"id": "remarks", "text": "Remarks"},
        {"id": "received_date", "text": "Received Date"},
        {
            "id": "status",
            "text": "Status",
            input: 'select',
            values: {0: "Cancelled", 1: "Active", 2: "Archived"},
            operators: ['equal', 'not_equal', 'in', 'not_in', 'is_null', 'is_not_null']
        },
    ];

    var initResTable = '<table class="table table-striped table-bordered" id="table-inventory_item_qb" width="100%"><thead><tr></tr></thead><tbody></tbody></table>';

    $("#generate").on("click", function () {
        var resDataCol = [];
        $("#table-inventory_item_qb").DataTable({destroy: true});
        //$('#table-inventory_item_qb').empty();
        $('#resTable').empty();
        $("#resTable").append(initResTable);
        var flds = $('#rpt_flds').select2('data');
        var orderbyfld = $('#rpt_order').select2('data');
        var selectedflds = "";
        var order_by = "";

        $.each(flds, function (k, v) {
            selectedflds += v.id + ", ";
            $("#table-inventory_item_qb thead tr").append("<th>" + v.text + "</th>");
            resDataCol.push({data: v.id});
        });
        var filters = $('#builder').queryBuilder('getSQL', false);
        order_by = $("select[name=order_by]").val();
        $.ajax({
            url: "<?php echo site_url('receiving/generate_receiving_report')?>",
            type: "POST",
            data: {selectedflds: selectedflds, filters: filters.sql, order_by: order_by, orderbyfld: orderbyfld[0].id},
            beforeSend: function () {
                $("#generate").addClass("m-btn--custom m-loader m-loader--light m-loader--right");
            },
            success: function (data) {
                $("#generate").removeClass("m-btn--custom m-loader m-loader--light m-loader--right");
                $("#table-inventory_item_qb").DataTable({
                    dom: 'Bfrtlip',
                    lengthChange: true,
                    lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
                    buttons: ["pdfHtml5", "excelHtml5"],
                    data: data.data,
                    columns: resDataCol,

                });

            }
        });
    });

    $(document).on('show.bs.modal', '.modal', function () {
        var zIndex = 1040 + (10 * $('.modal:visible').length);
        $(this).css('z-index', zIndex);
        setTimeout(function () {
            $('.modal-backdrop').not('.modal-stack').css('z-index', zIndex - 1).addClass('modal-stack');
        }, 0);
    });

    $(document).on('hidden.bs.modal', '.modal', function () {
        $('.modal:visible').length && $(document.body).addClass('modal-open');
    });

    $("#btn-edit-qty")
        .on("click", function () {
            btnEditQty = true;
            $("#new-qty-container").fadeIn(150);
            $("#update-remarks-container").fadeIn(150);
            $("#new-qty").attr("data-validation", "required");
            $("#update-remarks").attr("data-validation", "required");
        });

    $("#btn-cancel-edit-qty")
        .on("click", function () {
            btnEditQty = false;
            $("#new-qty-container").fadeOut(150);
            $("#new-qty").removeAttr("data-validation");
            hideRemarksContainer();
        });

    $("#btn-edit-price")
        .on("click", function () {
            btnEditPrice = true;
            $("#new-price-container").fadeIn(150);
            $("#update-remarks-container").fadeIn(150);
            $("#new-price").attr("data-validation", "required");
            $("#update-remarks").attr("data-validation", "required");
        });

    $("#btn-cancel-edit-price")
        .on("click", function () {
            btnEditPrice = false;
            $("#new-price-container").fadeOut(150);
            $("#new-price").removeAttr("data-validation");
            hideRemarksContainer();
        });

    function hideRemarksContainer() {
        if (!btnEditPrice && !btnEditQty) {
            $("#update-remarks-container").fadeOut(150);
            $("#update-remarks").removeAttr("data-validation");
        }
    }

    $.validate({
        form: '#frm-edit-receiving-modal',
        lang: 'en',
        scrollToTopOnError: false,
        onSuccess: function (form) {
            const _data = $(form).serialize();
            const _btnSubmit = $(form).find(".btnSave");

            $.ajax({
                url: `${base_url}/receiving/update_receiving_remarks`,
                type: "POST",
                dataType: "json",
                data: _data,
                beforeSend: function () {
                    if (typeof _btnSubmit !== "undefined") {
                        _btnSubmit.addClass("m-btn--custom m-loader m-loader--light m-loader--right");
                    }
                },
                success: function (data) {
                    if (data === true) {
                        toastr.success("Receiving remarks successfully updated.", "Update Receiving Remarks", {timeOut: 10000});
                    } else {
                        toastr.error("An error occurred while updating remarks.", "Update Error", {timeOut: 10000});
                    }

                    if (typeof _btnSubmit !== "undefined") {
                        _btnSubmit.removeClass("m-btn--custom m-loader m-loader--light m-loader--right");
                    }

                    $("#edit-receiving-modal").modal("hide");
                    _dtUserRole.ajax.reload();
                }
            });

            return false;
        }
    });
</script>

<style>
    #builder_group_0 {
        width: 100%;
    }
</style>
