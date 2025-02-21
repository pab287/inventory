<?php
    $actions = $this->core_layout->getCurrentActions();
    $countData = $this->db->count_all_results('receiving');
    $countData = $countData + 1;
    $receivingSuppliers = $this->receiving->getAllSuppliers();
    $itemCollection = $this->receiving->getAllSuppliers();

    $coreData = $this->settings->getSettingsData();
    $siteCode = (isset($coreData->site_code) && $coreData->site_code) ? strtoupper($coreData->site_code) : "";

    $refgen = ($siteCode) ? "RR-{$siteCode}-000{$countData}" : "RR-000{$countData}";
?>
<style>
    .tt-menu {
        width: 100%;
    }

    #positive-variance-details {
        display: none;
    }

    #update-positive-variance-details {
        display: none;
        flex-direction: column;
    }
</style>
<div class="m-content">
    <div class="row">
        <div class="col-lg-12">
            <form id="add_receving_form" method="POST" action="<?php echo site_url('receiving/saveReceiving'); ?>">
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

                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="m-portlet__body">
                        <!--begin: Form -->
                        <div class="m_datatable m-datatable m-datatable--default m-datatable--loaded m-datatable--scroll">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group m-form__group">
                                        <label>
                                            Supplier Name:
                                        </label>
                                        <div class="m-typeahead">
                                            <input id="m_typeahead_1" type="text" name="supplier" class="form-control m-input tt-input"
                                                   data-validation="required" autocomplete="off">
                                        </div>
                                    </div>
                                    <div class="form-group m-form__group">
                                        <label>
                                            Invoice / DR No.:
                                        </label>
                                        <input type="text" name="invoice_dr_no" class="form-control m-input" data-validation="required"
                                               autocomplete="off">
                                    </div>
                                    <div class="form-group m-form__group">
                                        <label>
                                            Project Name:
                                        </label>
                                        <input type="text" name="project_name" class="form-control m-input"
                                               value="<?php echo strtoupper("One Comm South Hill"); ?>" data-validation="required" autocomplete="off">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <!-- <div class="form-group m-form__group">
									<label>
										Reference No.:
									</label>
									<input type="text" name="reference_no" class="form-control m-input" readonly="readonly" value="<?php // echo $refgen;?>" data-validation="required">
								</div> -->
                                    <div class="form-group m-form__group">
                                        <label>
                                            Received Date:
                                        </label>
                                        <input type="text" name="received_date" readonly class="form-control m-input" data-validation="required"
                                               value="<?php echo date("m/d/Y H:i:s"); ?>">
                                    </div>
                                    <div class="form-group m-form__group">
                                        <label>
                                            PO No.:
                                        </label>
                                        <input type="text" name="po_no" class="form-control m-input" autocomplete="off" data-validation="required">
                                    </div>
                                    <div class="form-group m-form__group">
                                        <label>
                                            Remarks
                                        </label>
                                        <textarea class="form-control m-input" name="remarks" rows="3"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--end::Portlet-->
                <!--start:: Content Portlet-->
                <div class="m-portlet m-portlet--mobile">
                    <div class="m-portlet__head">
                        <div class="m-portlet__head-caption">
                            <div class="m-portlet__head-title">
                                <h3 class="m-portlet__head-text">
                                    Receiving Contents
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
                        <!--begin: Form -->
                        <div class="m_datatable m-datatable m-datatable--default m-datatable--loaded m-datatable--scroll">
                            <div class="row">
                                <div class="col-md-12">
                                    <table class="table table-striped table-bordered" id="table-receiving-contents" width="100%">
                                        <col width="15%">
                                        <col width="10%">
                                        <col width="40%">
                                        <col width="10%">
                                        <col width="7%">
                                        <col width="10%">
                                        <col width="8%">
                                        <thead>
                                        <tr>
                                            <th>Stock Code</th>
                                            <th>Expiration Date</th>
                                            <th>Item Description</th>
                                            <th>Unit</th>
                                            <th>Qty</th>
                                            <th>Unit Price</th>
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
                    <div class="m-portlet__foot">
                        <div class="row align-items-center">
                            <div class="col-lg-6 m--valign-middle">

                            </div>
                            <div class="col-lg-6 m--align-right">
                                <button type="submit" class="btn btn-brand  btn-submit">
                                    Save
                                </button>
                                <button type="button" class="btn btn-danger btnCancel btn-cancel_transaction">Cancel</button>
                            </div>
                        </div>
                    </div>
                </div>
                <!--end:: Content Portlet-->
            </form>
            <!--end: Form -->
        </div>
    </div>
</div>

<!-- Model Item Lookup Begin -->
<div class="modal fade" id="modal-item-barcode" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-m" role="document">
        <div class="modal-content">
            <form action="<?php echo base_url('receiving/auto_add_receiving_content_temp'); ?>" method="POST" id="form-item-new-barcode">
                <div class="modal-header"><h5 class="modal-title">Add Item</h5>
                </div>
                <div class="modal-body">
                    <div class="form-group ">
                        <label class="form-control-label">
                            Stock Code
                        </label>
                        <input type="text" class="form-control m-input" id="sku-check" name="sku" autocomplete="off">
                    </div>

                    <div class="row mt-4 mb-2" id="with-max-qty-setting-scan" style="display: none;">
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label for="">Maximum Qty.</label>
                                <input type="text" class="form-control" disabled name="max_qty">
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label for="">Total Received</label>
                                <input type="text" class="form-control" disabled name="total_received">
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label for="">Allowed Qty</label>
                                <input type="text" class="form-control" disabled name="allowed_qty">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="form-group col-xl-6 col-lg-6 col-md-6 col-sm-12">
                            <label class="form-control-label">Expiration</label>
                            <input type="text" class="form-control m-input" id="scan-expiration_date" name="expiration_date">
                        </div>
                    </div>

                    <div class="row">
                        <div class="form-group col-xl-6 col-lg-6 col-md-6 col-sm-12">
                            <label class="form-control-label">Quantity</label>
                            <input type="number" class="form-control m-input text-right" value="1" step="any" data-validation-allowing="float"
                                   name="qty" autocomplete="off"
                                   data-validation="required">
                        </div>
                        <div class="form-group col-xl-6 col-lg-6 col-md-6 col-sm-12">
                            <label class="form-control-label">Unit Price</label>
                            <input type="number" class="form-control m-input text-right" value="0" step="any" data-validation-allowing="float"
                                   name="unit_price" data-validation="required" placeholder="0.00" autocomplete="off">
                        </div>
                    </div>

                    <div id="alert-exceeds-allowed-qty-scan"></div>
                    <div id="alert-exceeds-maximum-qty-scan"></div>
                </div>
                <div class="modal-footer">
                    <p class="mb-0 position-absolute m--regular-font-size-sm2" style="left: 24px;">PRESS
                        <span class="m--font-primary m--font-boldest">F2</span> TO FOCUS & CLEAR STOCK CODE.</p>
                    <button type="submit" class="btn btn-success btnCancel" data-dismiss="modal">ADD</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Model Item Lookup End -->

<!-- Model Item Lookup Begin -->
<div class="modal fade" id="modal-item-lookup" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-m" role="document">
        <div class="modal-content">
            <form action="<?php echo base_url('receiving/add_receiving_content_temp'); ?>" method="POST" id="form-item-new">
                <div class="modal-header"><h5 class="modal-title">Add Item</h5>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-control-label">
                            Search Item <span class="text-danger"><strong>*</strong></span>
                        </label>
                        <select class="form-control select2-hidden-accessible" tabindex="-1" data-validation="required" aria-hidden="true" name="item"
                                style="width: 100% !important;" id="item-collection">
                            <option disabled="disabled" selected="selected" value="">Select Item</option>
                            <?php
                                $itemCollection = $this->crud->getCollection(array(), "items");
                                if ($itemCollection):
                                    foreach ($itemCollection as $_itemCollection):
                                        ?>
                                        <option value="<?php echo $_itemCollection["id"]; ?>"><?php echo $_itemCollection["sku"] . " | " . $_itemCollection["name"]; ?></option>
                                    <?php
                                    endforeach;
                                endif;
                            ?>
                        </select>

                        <!-- <div class="m-typeahead">
                            <input id="m_typeahead_item" type="text" name="item" class="form-control m-input tt-input" data-validation="required" autocomplete="off">
                        </div> -->
                    </div>
                    <div class="form-group ">
                        <label class="form-control-label">
                            Item Description
                        </label>
                        <input type="text" class="form-control m-input" disabled="disabled" name="name">
                    </div>
                    <div class="form-group ">
                        <label class="form-control-label">
                            Stock Code
                        </label>
                        <input type="text" class="form-control m-input" disabled="disabled" name="sku">
                    </div>
                    <div class="form-group">
                        <label class="form-control-label">
                            Unit
                        </label>
                        <input type="text" class="form-control m-input" disabled="disabled" name="unit">
                    </div>
                    <div class="row" id="with-max-qty-setting" style="display: none;">
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label for="">Maximum Qty.</label>
                                <input type="text" class="form-control" disabled name="max_qty">
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label for="">Total Received</label>
                                <input type="text" class="form-control" disabled name="total_received">
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label for="">Allowed Qty</label>
                                <input type="text" class="form-control" disabled name="allowed_qty">
                            </div>
                        </div>
                    </div>
                    <div class="pt-2">
                        <label class="m-checkbox m-checkbox--primary m-checkbox--disabled"
                               id="cb-positive-variance">
                            <input type="checkbox" name="cb_positive_variance_input" disabled id="cb-positive-variance-input">
                            Use Positive Variance
                            <span></span>
                        </label>
                    </div>
                    <div class="row pt-3" id="positive-variance-details">
                        <div class="col-xl-7 col-lg-7 col-md-7 col-sm-12">
                            <div class="form-group">
                                <label for="">Physical Inventory Ref. No.</label>
                                <select name="pi_id" id="physical-inventory-ref-no" class="form-control"></select>
                            </div>
                        </div>
                        <div class="col-xl-5 col-lg-5 col-md-5 col-sm-12">
                            <div class="form-group">
                                <label for="">Variance</label>
                                <input type="text" class="form-control" id="physical-inventory-variance">

                                <input type="hidden" id="physical-inventory-pi-contents-id" name="pi_contents_id">
                            </div>
                        </div>
                    </div>

                    <div id="alert-exceeds-maximum-qty"></div>

                    <div class="row pt-3">
                        <div class="form-group col-xl-6 col-lg-6 col-md-6 col-sm-12">
                            <label class="form-control-label required"> Expiration Date </label>
                            <input type="text" class="form-control m-input" name="expiration_date" id="add-expiration-date" autocomplete="off">
                        </div>
                    </div>

                    <div class="row pt-3">
                        <div class="form-group col-xl-6 col-lg-6 col-md-6 col-sm-12">
                            <label class="form-control-label">
                                Quantity
                            </label>
                            <input type="text" class="form-control m-input text-right select-text-on-focus" value="0"
                                   step="any" data-validation-allowing="float" name="qty" id="qty" autocomplete="off"
                                   data-validation="required">
                        </div>
                        <div class="form-group col-xl-6 col-lg-6 col-md-6 col-sm-12">
                            <label class="form-control-label">
                                Unit Price
                            </label>
                            <input type="text" class="form-control m-input text-right select-text-on-focus"
                                   value="0" step="any" id="price" autocomplete="off"
                                   name="unit_price" data-validation="required" placeholder="0.00">
                        </div>
                    </div>

                    <div id="alert-exceeds-total-scope-limit"></div>
                    <div id="alert-exceeds-allowed-qty"></div>
                    <div id="alert-exceeds-variance"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success btnSave" data-dismiss="modal">Preview</button>
                    <button type="submit" class="btn btn-primary btn-submit btnSave">Add</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Model Item Lookup End -->

<!-- Model Item Lookup Begin Edit -->
<div class="modal fade" id="_modalItemEdit" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-m" role="document">
        <div class="modal-content">
            <form action="<?php echo base_url('receiving/update_receiving_content_temp'); ?>" method="POST" id="form-item-edit">
                <input type="hidden" name="id" v-model="item_update.id">
                <input type="hidden" name="item_id" v-model="item_update.item">
                <div class="modal-header"><h5 class="modal-title">Update Item</h5>
                </div>
                <div class="modal-body">
                    <div class="form-group ">
                        <label class="form-control-label">
                            Item Description
                        </label>
                        <input type="text" class="form-control m-input" v-model="item_update.name" disabled="disabled" name="name">
                    </div>
                    <div class="form-group ">
                        <label class="form-control-label">
                            Stock Code
                        </label>
                        <input type="text" class="form-control m-input" v-model="item_update.sku" disabled="disabled" name="sku">
                    </div>
                    <div class="form-group ">
                        <label class="form-control-label">
                            Unit
                        </label>
                        <input type="text" class="form-control m-input" v-model="item_update.uom_code" disabled="disabled" name="unit">
                    </div>

                    <div class="row" id="update-item-with-max-qty-setting" style="display: none;">
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label for="">Maximum Qty.</label>
                                <input type="text" class="form-control" disabled name="max_qty">
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label for="">Total Received</label>
                                <input type="text" class="form-control" disabled name="total_received">
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label for="">Allowed Qty</label>
                                <input type="text" class="form-control" disabled name="allowed_qty">
                            </div>
                        </div>
                    </div>

                    <div class="pt-2">
                        <label class="m-checkbox m-checkbox--primary"
                               id="update-cb-positive-variance">
                            <input type="checkbox" name="update_cb_positive_variance_input" id="update-cb-positive-variance-input">
                            Use Positive Variance
                            <span></span>
                        </label>
                    </div>

                    <div id="update-positive-variance-details">
                        <div class="row pt-3">
                            <div class="col-xl-7 col-lg-7 col-md-7 col-sm-12">
                                <div class="form-group">
                                    <label for="">Physical Inventory Ref. No.</label>
                                    <select name="pi_id" id="update-physical-inventory-ref-no" class="form-control"></select>
                                </div>
                            </div>
                            <div class="col-xl-5 col-lg-5 col-md-5 col-sm-12">
                                <div class="form-group">
                                    <label for="">Variance</label>
                                    <input type="text" class="form-control" id="update-physical-inventory-variance-total" disabled>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-xl-5 col-lg-5 col-md-5 col-sm-12 offset-xl-7 offset-lg-7 offset-md-7 offset-sm-0">
                                <div class="form-group">
                                    <label for="">Remaining Variance</label>
                                    <input type="text" class="form-control" id="update-physical-inventory-variance" readonly>
                                    <input type="hidden" id="update-physical-inventory-pi-contents-id" name="pi_contents_id">
                                    <input type="hidden" name="pi_contents_id_prev">
                                    <input type="hidden" name="qty_prev">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="update-item-alert-exceeds-maximum-qty"></div>

                    <div class="row pt-3">
                        <div class="form-group col-xl-6 col-lg-6 col-md-6 col-sm-12">
                            <label class="form-control-label"> Expiration Date </label>
                            <input type="text" class="form-control m-input" name="expiration_date" id="edit-rcv-expiration-date" autocomplete="off" v-model="item_update.expiration_date">
                        </div>
                    </div>

                    <div class="row pt-3">
                        <div class="form-group col-xl-6 col-lg-6 col-md-6 col-sm-12">
                            <label class="form-control-label">
                                Quantity
                            </label>
                            <input type="text" class="form-control m-input text-right select-text-on-focus" value="0"
                                   step="any" data-validation-allowing="float" name="qty" id="edit-rcv-qty" autocomplete="off"
                                   data-validation="required" v-model="item_update.qty">
                        </div>
                        <div class="form-group col-xl-6 col-lg-6 col-md-6 col-sm-12">
                            <label class="form-control-label">
                                Unit Price
                            </label>
                            <input type="text" class="form-control m-input text-right select-text-on-focus"
                                   value="0" step="any" id="edit-rcv-price" autocomplete="off"
                                   name="unit_price" data-validation="required" placeholder="0.00"
                                   v-model="item_update.unit_price">
                        </div>
                    </div>

                    <div id="update-alert-exceeds-total-scope-limit"></div>
                    <div id="update-item-alert-exceeds-allowed-qty"></div>
                    <div id="update-alert-exceeds-variance"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        Cancel
                    </button>
                    <button type="button" class="btn btn-success btnCancel" data-dismiss="modal">Preview</button>
                    <button type="submit" class="btn btn-primary btn-submit btnUpdate">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Model Item Lookup End Edit -->

<script type="text/javascript">
    var _currentActions = <?php echo json_encode($actions); ?>;
    var _supplierList = [];
    var _itemList = [];
    <?php if(isset($receivingSuppliers) && $receivingSuppliers): ?>
    _supplierList = <?php echo json_encode($receivingSuppliers); ?>;
    <?php endif; ?>
    <?php if(isset($itemCollection) && $itemCollection): ?>
    _itemList = <?php echo json_encode($itemCollection); ?>;
    <?php endif; ?>
    const cbPositiveVariance = $("#cb-positive-variance");
    let _total_scope_limit = false;
    let _total_scope_limit_in_temp = false;
    let _current_selected_qty = 0;

    let has_max_qty_setting = false;

    var _dtreceiving_contents = $("#table-receiving-contents").DataTable({
        dom: '<"toolbar">rt',
        serverSide: false,
        processing: true,
        ajax: {
            url: "<?php echo base_url("receiving/get_receiving_content_temp"); ?>",
            type: "post",
            dataType: "json",
        }, columnDefs: [{
            targets: [-1],
            orderable: false,
        }, 
        {
            targets: [4],
            className: 'text-center',
        }, {
            targets: [5],
            className: "text-right",
        }
        ],
        paging: false

    });
    $("div.toolbar").css({"margin-bottom": "5px"});
    $("div.toolbar").html('' +
        '<button type="button" ' +
        '   class="m-portlet__nav-link btn m-btn--square btn-success btnNew openmodalbarcode">' +
        '   <i class="fa fa-plus"></i> Scan ' +
        '</button> ' +
        '<button type="button" class="m-portlet__nav-link btn m-btn--square btn-success btnNew" data-toggle="modal" data-target="#modal-item-lookup">' +
        '   <i class="fa fa-plus"></i> Add Item' +
        '</button>');

    $("#cb-positive-variance-input")
        .on("change", function (e) {
            const checked = e.target.checked;
            if (checked) {
                $("#physical-inventory-ref-no").attr("data-validation", "required");
                $("#physical-inventory-variance").attr("data-validation", "required");
                $("#positive-variance-details").css("display", "flex").fadeIn();
            } else {
                $("#positive-variance-details").fadeOut();
                $("#physical-inventory-ref-no").removeAttr("data-validation");
                $("#physical-inventory-variance").removeAttr("data-validation");
                $("#alert-exceeds-variance").find(".alert").alert("close");
            }
        });

    $("#_modalItemEdit")
        .on("change", "#update-cb-positive-variance-input", function (e) {
            const checked = e.target.checked;
            if (checked) {
                $("#update-physical-inventory-ref-no").attr("data-validation", "required");
                $("#update-physical-inventory-variance").attr("data-validation", "required");
                $("#update-positive-variance-details").css("display", "flex").fadeIn();
            } else {
                $("#update-positive-variance-details").fadeOut();
                $("#update-physical-inventory-ref-no").removeAttr("data-validation");
                $("#update-physical-inventory-variance").removeAttr("data-validation");
                $("#update-alert-exceeds-variance").find(".alert").alert("close");
            }
        });


    $("#inventory_item-new").on("click", function () {
        $("#modal-inventory_uom-new").modal("show");
    });

    $(".openmodalbarcode").on("click", function () {
        $("#modal-item-barcode").modal("show");

        setTimeout(function () {
            $("#modal-item-barcode input[name=sku]").focus();
        }, 500);
    });


    $.validate({
        form: '#add_receving_form',
        lang: 'en',
        scrollToTopOnError: false,
        onSuccess: function (form) {
            var countRows = _dtreceiving_contents.rows()[0].length;
            if (countRows > 0) {
                $.ajax({
                    url: form[0].action,
                    type: "POST",
                    dataType: "json",
                    data: $("#add_receving_form").find("input,textarea").serialize(),
                    beforeSend: function () {
                        $(".btn-submit").addClass("m-btn--custom m-loader m-loader--light m-loader--right");
                    },
                    success: function (data) {
                        if (data.status) {
                            toastr.success(data.toastr_msg, "Receiving New", 5000);
                            window.open("<?php echo site_url("inventory/printable/print_receiving_report"); ?>" + "/" + data.id, "_blank");
                            setTimeout(function () {
                                window.location.href = "<?php echo site_url('receiving/index');?>";
                            }, 1000);
                        } else {
                            toastr.error(data.toastr_msg, "Error Receiving", 5000);
                        }
                        $(".btn-submit").removeClass("m-btn--custom m-loader m-loader--light m-loader--right");
                    }
                });
            } else {
                toastr.error("No item(s) found, please add items to proceed!", "Error Receiving", 5000);
            }
            return false;
        },
    });

    //select init
    $('#item-collection').select2();

    //init date time picker
    $('input[name=received_date]').datetimepicker({
        todayHighlight: true,
        autoclose: true,
        pickerPosition: 'bottom-left',
        todayBtn: true,
        format: 'mm/dd/yyyy hh:ii:ss'
    });

    $("#physical-inventory-ref-no")
        .select2({
            width: "100%",
            placeholder: "Select Reference",
            ajax: {
                url: base_url + "inventory/get_physical_inventories_for_select",
                type: "GET",
                dataType: "JSON",
                delay: 500
            },
            dropdownParent: $("#modal-item-lookup")
        })
        .on("select2:select", function (e) {
            const data = e.params.data;
            const pi_id = data.id;
            const item_id = $("#item-collection").val();

            getItemVarianceFromPi(pi_id, item_id);
        });


    function getItemVarianceFromPi(pi_id, item_id, mode = "add") {
        $.get(`${base_url}inventory/get_item_variance_from_pi/${pi_id}/${item_id}`,
            function (response) {
                if (response) {
                    if (mode === "add") {
                        $("#physical-inventory-variance").val(response.moving_variance);
                        $("#physical-inventory-pi-contents-id").val(response.id);
                    } else {
                        $("#update-physical-inventory-variance").val(response.moving_variance);
                        $("#update-physical-inventory-variance-total").val(response.variance);
                        $("#update-physical-inventory-pi-contents-id").val(response.id);
                    }
                } else {
                    if (mode === "add") {
                        $("#physical-inventory-variance").val("");
                        $("#physical-inventory-pi-contents-id").val("");
                    } else {
                        $("#update-physical-inventory-variance").val("");
                        $("#update-physical-inventory-variance-total").val("");
                        $("#update-physical-inventory-pi-contents-id").val("");
                    }
                }
            }, "json");
    }

    //select2 on select event
    $('#item-collection')
        .on('select2:select', function (e) {
            var data = e.params.data;

            const pi_id = $("#physical-inventory-ref-no").val();

            if (pi_id) {
                getItemVarianceFromPi(pi_id, data.id);
            }

            $.ajax({
                url: "<?php echo site_url('receiving/get_item_data');?>",
                type: "POST",
                data: {id: data.id},
                success: function (data) {
                    const details = data.details;
                    $("input[name=name]").val(details.name.trim());
                    $("input[name=sku]").val(details.sku);
                    $("input[name=unit]").val(details.uom_code);
                    $("input[name=max_qty]").val(details.max_qty);
                    $("input[name=total_received]").val(data.received);
                    $("input[name=allowed_qty]").val(data.allowed_qty);

                    _total_scope_limit = data.total_scope_limit;
                    _total_scope_limit_in_temp = data.total_item_limit_in_temp;
                    _current_selected_qty = data.current_item_qty;
                    has_max_qty_setting = data.has_max_qty_setting;

                    if (data.has_max_qty_setting) {
                        $("#with-max-qty-setting").fadeIn();

                        if ((data.has_max_qty_setting) && (parseFloat(data.received) >= parseFloat(details.max_qty))) {
                            $("#alert-exceeds-maximum-qty")
                                .empty()
                                .append('' +
                                    '   <div class="alert alert-danger m-alert m-alert--air m-alert--outline m-alert--outline-2x fade show mt-2"' +
                                    '         role="alert">' +
                                    '        Maximum quantity already reached. <br/>' +
                                    '        <span class="m--regular-font-size-sm5">Please create an extension request</span>' +
                                    '    </div>');
                        } else {
                            $("#alert-exceeds-maximum-qty").find(".alert").alert("close");
                        }
                    } else {
                        $("#with-max-qty-setting").fadeOut();
                    }

                    if (_total_scope_limit) {
                        var qty = $("#qty").val();
                        const _current_total_qty = parseFloat(_total_scope_limit) - parseFloat(_current_selected_qty);
                        const _tempTotal = parseFloat(_current_total_qty) - (parseFloat(_total_scope_limit_in_temp) || 0);

                        if (qty > 0) {
                            if (parseFloat(qty) > parseFloat(_tempTotal)) {
                                let html = ``;
    
                                html += `<div class="alert alert-danger m-alert m-alert--air m-alert--outline m-alert--outline-2x fade show mt-2" role="alert">`;
                                    html += `The quantity you entered has exceeded the total scope budget. Please create an extension request.<br>`;
    
                                    html += `<b>Total Budget:</b> ${_total_scope_limit}<br>`;
                                    html += `<b>Current Quantity:</b> ${_current_selected_qty}<br>`;

                                    if (_total_scope_limit_in_temp) {
                                        html += `<b>Current Added Quantity:</b> ${_total_scope_limit_in_temp}<br>`;
                                    } 

                                    if (_current_total_qty > 0) {
                                        html += `<b>Total Allowable:</b> ${_current_total_qty}<br>`;
                                    }
    
                                html += `</div>`;
    
                                $("#alert-exceeds-total-scope-limit").empty().append(html);
                                $("#modal-item-lookup button[type=submit]").attr("disabled", true);
                            } else {
                                $("#alert-exceeds-total-scope-limit").find(".alert").alert("close");
                                $("#modal-item-lookup button[type=submit]").attr("disabled", false);
                            }
                        }
                    } else {
                        $("#alert-exceeds-total-scope-limit").find(".alert").alert("close");
                    }

                    // enable positive variance checkbox
                    cbPositiveVariance.removeClass("m-checkbox--disabled");
                    cbPositiveVariance.find("input[type='checkbox']").removeAttr("disabled");
                }
            });
        });

    // add item validate
    $.validate({
        form: '#form-item-new',
        scrollToTopOnError: false,
        lang: 'en',
        onSuccess: function (form) {
            const qty = parseFloat($("#qty").val());
            const allowed_qty = parseFloat($("input[name='max_qty']").val());
            const cb = $("#cb-positive-variance-input")[0].checked;

            if (has_max_qty_setting && (qty > allowed_qty)) {
                $("#alert-exceeds-allowed-qty")
                    .empty()
                    .append('' +
                        '   <div class="alert alert-danger m-alert m-alert--air m-alert--outline m-alert--outline-2x fade show mt-2"' +
                        '         role="alert">' +
                        '        <strong>Oops!</strong>' +
                        '        Entered value exceeds allowed quantity.' +
                        '    </div>');
            } else {
                /*if (qty <= 0) {
                    $("#alert-exceeds-allowed-qty")
                        .empty()
                        .append('' +
                            '   <div class="alert alert-danger m-alert m-alert--air m-alert--outline m-alert--outline-2x fade show mt-2"' +
                            '         role="alert">' +
                            '        <strong>Oops!</strong>' +
                            '        Please enter a value greater than 0.' +
                            '    </div>');
                } */

                const qty = parseFloat($("#qty").val());
                const variance = parseFloat($("#physical-inventory-variance").val());

                if ((qty > variance) && cb) {
                    $("#alert-exceeds-variance")
                        .empty()
                        .append('' +
                            '   <div class="alert alert-danger m-alert m-alert--air m-alert--outline m-alert--outline-2x fade show mt-2"' +
                            '         role="alert">' +
                            '        ENTERED VALUE EXCEEDS QUANTITY OF POSITIVE VARIANCE.' +
                            '    </div>');
                } else {
                    $("#alert-exceeds-allowed-qty").find(".alert").alert("close");
                    $("#alert-exceeds-variance").find(".alert").alert("close");

                    $.ajax({
                        url: form[0].action,
                        type: "POST",
                        dataType: "json",
                        data: $("#form-item-new").serialize(),
                        beforeSend: function () {
                            $(".btn-submit").addClass("m-btn--custom m-loader m-loader--light m-loader--right");
                        },
                        success: function (data) {
                            if (data.status) {
                                toastr.success(data.toastr_msg, "Item has been added", 5000);
                                $("#form-item-new").trigger("reset");
                                $("#item-collection").val('').trigger('change');
                                $("#physical-inventory-ref-no").val('').trigger('change');
                                $("#positive-variance-details").fadeOut();
                            } else {
                                toastr.error(data.toastr_msg, "Error inventory item", 5000);
                            }
                            $(".btn-submit").removeClass("m-btn--custom m-loader m-loader--light m-loader--right");
                            _dtreceiving_contents.ajax.reload();
                            $("#with-max-qty-setting").fadeOut();
                        }
                    });
                }

            }

            return false;
        },
    });

    //open edit content item
    $("#table-receiving-contents")
        .on("click", ".btnEditItem", function () {
            var _dataId = $(this).data("id");

            $("#update-physical-inventory-ref-no")
                .select2({
                    width: "100%",
                    placeholder: "Select Reference",
                    ajax: {
                        url: base_url + "inventory/get_physical_inventories_for_select",
                        type: "GET",
                        dataType: "JSON",
                        delay: 500
                    },
                    dropdownParent: $("#_modalItemEdit")
                })
                .on("select2:select", function (e) {
                    const data = e.params.data;
                    const pi_id = data.id;
                    const item_id = $("#_modalItemEdit").find("input[name='item_id']").val();

                    getItemVarianceFromPi(pi_id, item_id, "update");
                });

            _total_scope_limit = false;
            _total_scope_limit_in_temp = false;
            _current_selected_qty = false;

            $.ajax({
                url: "<?php echo site_url("receiving/get_item"); ?>",
                type: "post",
                dataType: "json",
                data: {id: _dataId},
                success: function (json) {
                    if (json) {
                        vm.item_update = json.value;
                        const details = json.value;

                        $("#_modalItemEdit input[name=max_qty]").val(details.max_qty);
                        $("#_modalItemEdit input[name=total_received]").val(json.received);
                        $("#_modalItemEdit input[name=allowed_qty]").val(json.allowed_qty);

                        if (details.pi_contents_id) {
                            $("#_modalItemEdit input[name=pi_contents_id_prev]").val(details.pi_contents_id);
                            $("#_modalItemEdit input[name=qty_prev]").val(details.qty);

                            $("#update-cb-positive-variance").removeClass("m-checkbox--disabled");
                            $("#update-cb-positive-variance-input").removeAttr("disabled").prop("checked", true);

                            $("#update-positive-variance-details").css("display", "flex").fadeIn();

                            const option = new Option(json.pi.ref_no, json.pi.id, false, true);
                            $("#update-physical-inventory-ref-no")
                                .append(option).trigger('change')
                                .attr("data-validation", "required");

                            $("#update-physical-inventory-variance").attr("data-validation", "required");

                            getItemVarianceFromPi(json.pi.id, details.item, "update");
                        } /*else {
                            $("#_modalItemEdit input[name=pi_contents_id_prev]").val("");
                            $("#_modalItemEdit input[name=qty_prev]").val("");

                            $("#update-cb-positive-variance-input").prop("checked", false);
                            $("#update-positive-variance-details").css("display", "none");

                            $("#update-physical-inventory-ref-no").removeAttr("data-validation").val("");
                            $("#update-physical-inventory-variance").removeAttr("data-validation").val("");
                        }*/

                        _total_scope_limit = json.total_scope_limit;
                        _total_scope_limit_in_temp = json.total_item_limit_in_temp;
                        _current_selected_qty = json.current_item_qty;
                        has_max_qty_setting = json.has_max_qty_setting;

                        if (json.has_max_qty_setting) {
                            $("#update-item-with-max-qty-setting").fadeIn();

                            if ((json.has_max_qty_setting) && (parseFloat(json.received) >= parseFloat(details.max_qty))) {
                                $("#update-item-alert-exceeds-maximum-qty")
                                    .empty()
                                    .append('' +
                                        '   <div class="alert alert-danger m-alert m-alert--air m-alert--outline m-alert--outline-2x fade show mt-2"' +
                                        '         role="alert">' +
                                        '        Maximum quantity already reached. <br/>' +
                                        '        <span class="m--regular-font-size-sm5">Please create an extension request</span>' +
                                        '    </div>');
                            } else {
                                $("#update-item-with-max-qty-setting").find(".alert").alert("close");
                            }
                        } else {
                            $("#update-item-with-max-qty-setting").hide();
                        }

                        $("#edit-rcv-expiration-date").daterangepicker({
                            singleDatePicker: true,
                            locale: {
                                format: 'YYYY/MM/DD'
                            },
                            autoUpdateInput: false,
                            parentEl: '#modal-item-edit',
                            showDropdowns: true,
                            startDate: moment(details.expiration_date).format('YYYY/MM/DD')
                        }).on('apply.daterangepicker', function(ev, picker) {
                            $(this).val(picker.startDate.format('YYYY/MM/DD'));
                        }).on('cancel.daterangepicker', function(ev, picker) {
                            $(this).val('');
                        });
                    } else {
                        toastr.error(json.toastr_msg, "Error Units Data", 5000);
                    }
                }
            });
        });

    var _items = {id: 0, name: "", sku: "", uom_code: "", qty: ""};
    var vm = new Vue({
        el: "#form-item-edit",
        data: {item_update: _items},
        mounted: function () {
            $.validate({
                form: '#form-item-edit',
                scrollToTopOnError: false,
                lang: 'en',
                onSuccess: function (form) {
                    var _url = form[0].action;
                    var _data = jQuery(form[0]).serialize();
                    var _btnSubmit = $(form[0]).find(".btn-submit");
                    const cb = $("#update-cb-positive-variance-input")[0].checked;

                    const qty = parseFloat($("#edit-rcv-qty").val());
                    const allowed_qty = parseFloat($("#_modalItemEdit input[name='max_qty']").val());

                    if (has_max_qty_setting && (qty > allowed_qty)) {
                        $("#update-item-alert-exceeds-allowed-qty")
                            .empty()
                            .append('' +
                                '   <div class="alert alert-danger m-alert m-alert--air m-alert--outline m-alert--outline-2x fade show mt-2"' +
                                '         role="alert">' +
                                '        <strong>Oops!</strong>' +
                                '        Entered value exceeds allowed quantity.' +
                                '    </div>');
                    } else {
                        const qty = parseFloat($("#edit-rcv-qty").val());
                        const variance = parseFloat($("#update-physical-inventory-variance").val());
                        const varianceTotal = parseFloat($("#update-physical-inventory-variance-total").val());

                        if ((qty > varianceTotal) && cb) {
                            $("#update-alert-exceeds-variance")
                                .empty()
                                .append('' +
                                    '   <div class="alert alert-danger m-alert m-alert--air m-alert--outline m-alert--outline-2x fade show mt-2"' +
                                    '         role="alert">' +
                                    '        ENTERED VALUE EXCEEDS QUANTITY OF POSITIVE VARIANCE.' +
                                    '    </div>');
                        } else {
                            $("#update-alert-exceeds-allowed-qty").find(".alert").alert("close");
                            $("#update-alert-exceeds-variance").find(".alert").alert("close");
                            $.ajax({
                                url: _url,
                                type: "POST",
                                data: _data,
                                beforeSend: function () {
                                    if (typeof _btnSubmit !== "undefined") {
                                        _btnSubmit.addClass("m-btn--custom m-loader m-loader--light m-loader--right");
                                    }
                                },
                                success: function (data) {
                                    if (data.status) {
                                        toastr.success(data.toastr_msg, "Update units", 5000);
                                        /*** _modalItemEdit.modal("hide");
                                         setTimeout(function(){ _dtTable.ajax.reload(); }, 500); ***/

                                        $("input[name='pi_contents_id_prev']").val(data.pi_contents_id);
                                        _btnSubmit.removeClass("m-btn--custom m-loader m-loader--light m-loader--right");
                                        _dtreceiving_contents.ajax.reload();
                                    } else {
                                        toastr.error(data.toastr_msg, "Error units", 5000);
                                    }
                                    if (typeof _btnSubmit !== "undefined") {
                                        _btnSubmit.removeClass("m-btn--custom m-loader m-loader--light m-loader--right");
                                    }

                                    const pi_id = $("#update-physical-inventory-ref-no").val();
                                    const item_id = $("#_modalItemEdit").find("[name='item_id']").val();
                                    $("[name='qty_prev']").val($("#edit-rcv-qty").val());
                                    getItemVarianceFromPi(pi_id, item_id, "update");
                                }
                            });
                        }
                    }

                    return false;
                }
            });
        }
    });

    //remove item content temp
    $("#table-receiving-contents").on("click", ".btnRemoveItem", function () {
        var id = $(this).attr("data-id");
        var pi_contents_id = $(this).attr("data-pi-contents-id");

        $.ajax({
            url: "<?php echo site_url('receiving/remove_item_content_temp');?>",
            type: "POST",
            dataType: "json",
            data: {id: id, pi_contents_id},
            success: function (data) {
                if (data.status) {
                    toastr.success(data.toastr_msg, "Item has been removed.", 5000);
                    _dtreceiving_contents.ajax.reload();
                } else {
                    toastr.error(data.toastr_msg, "Error inventory item", 5000);
                }
            }
        });
    });

    //cancel transaction
    jQuery(document).on("click", ".btn-cancel_transaction", function () {
        window.location.href = "<?php echo site_url("receiving/index"); ?>";
    });

    jQuery(document).ready(function () {
        supplierTypeHead();
        itemTypeHead();
        $("#item-collection").select2({placeholder: "Select Item"});

    });

    $(document)
        .on("keydown", "#sku-check", function (e) {
            if (e.which === 13) {
                if ($(this).val()) {
                    $.ajax({
                        url: `${base_url}receiving/max_qty_checking`,
                        type: "POST",
                        dataType: "JSON",
                        data: {
                            sku: $("#sku-check").val()
                        },
                        success: function (data) {
                            const details = data.details;
                            $("#form-item-new-barcode input[name=max_qty]").val(details.max_qty);
                            $("#form-item-new-barcode input[name=total_received]").val(data.received);
                            $("#form-item-new-barcode input[name=allowed_qty]").val(data.allowed_qty);
                            const qty = parseFloat($("#form-item-new-barcode input[name=qty]").val());

                            has_max_qty_setting = data.has_max_qty_setting;

                            if (data.has_max_qty_setting) {
                                if ((data.has_max_qty_setting) && (parseFloat(data.received) >= parseFloat(details.max_qty))) {
                                    $("#with-max-qty-setting-scan").fadeIn();
                                    $("#alert-exceeds-maximum-qty-scan")
                                        .empty()
                                        .append('' +
                                            '   <div class="alert alert-danger m-alert m-alert--air m-alert--outline m-alert--outline-2x fade show mt-2"' +
                                            '         role="alert">' +
                                            '        Maximum quantity already reached. <br/>' +
                                            '        <span class="m--regular-font-size-sm5">Please create an extension request.</span>' +
                                            '    </div>');
                                } else {
                                    $("#alert-exceeds-maximum-qty-scan").find(".alert").alert("close");
                                }

                                if (qty > parseFloat(data.max_qty)) {
                                    $("#with-max-qty-setting-scan").fadeIn();
                                    $("#alert-exceeds-allowed-qty-scan")
                                        .empty()
                                        .append('' +
                                            '   <div class="alert alert-danger m-alert m-alert--air m-alert--outline m-alert--outline-2x fade show mt-2"' +
                                            '         role="alert">' +
                                            '        The quantity you entered has exceeded the maximum limit. Please create an extension request.' +
                                            '    </div>');
                                } else {
                                    $("#form-item-new-barcode").submit();
                                    $("#alert-exceeds-allowed-qty-scan").find(".alert").alert("close");
                                }
                            } else {
                                $("#form-item-new-barcode").submit();
                                $("#with-max-qty-setting-scan").fadeOut();
                            }
                        }
                    })
                }
            }
        });

    $("#form-item-new-barcode")
        .on("keydown", "[name='qty'], [name='unit_price']", function (e) {
            if (e.which === 113) {
                $("#form-item-new-barcode").find("#sku-check").focus();
            }
        });

    $(document)
        .on("keydown", function (e) {
            if (e.which === 113) {
                $("#form-item-new-barcode").find("#sku-check").val(null).focus();
            }
        });


    // add  temp barcode item validate
    $.validate({
        form: '#form-item-new-barcode',
        lang: 'en',
        scrollToTopOnError: false,
        onSuccess: function (form) {
            $.ajax({
                url: form[0].action,
                type: "POST",
                dataType: "json",
                data: $("#form-item-new-barcode").serialize(),
                beforeSend: function () {
                    $(".btn-submit").addClass("m-btn--custom m-loader m-loader--light m-loader--right");
                },
                success: function (data) {
                    if (data.status) {
                        $("#with-max-qty-setting-scan").fadeOut(100);
                        toastr.success(data.toastr_msg, "Item has been added", 5000);
                        setTimeout(function () {
                            $("#form-item-new-barcode").trigger("reset");
                        }, 500);
                    } else {
                        toastr.error(data.toastr_msg, "Error inventory item", 5000);
                    }
                    $(".btn-submit").removeClass("m-btn--custom m-loader m-loader--light m-loader--right");
                    _dtreceiving_contents.ajax.reload();
                }
            });
            return false;
        },
    });


    var supplierTypeHead = function () {
        var substringMatcher = function (strs) {
            return function findMatches(q, cb) {
                var matches, substringRegex;
                matches = [];
                substrRegex = new RegExp(q, 'i');
                $.each(strs, function (i, str) {
                    if (substrRegex.test(str)) {
                        matches.push(str);
                    }
                });

                cb(matches);
            };
        };

        $('#m_typeahead_1').typeahead({
            hint: false,
            highlight: true,
            minLength: 1
        }, {
            name: 'supplier',
            source: substringMatcher(_supplierList)
        });
    }

    var itemTypeHead = function () {
        var substringMatcher = function (strs) {
            return function findMatches(q, cb) {
                var matches, substringRegex;
                matches = [];
                substrRegex = new RegExp(q, 'i');
                $.each(strs, function (i, str) {
                    if (substrRegex.test(str)) {
                        matches.push(str);
                    }
                });

                cb(matches);
            };
        };

        $('#m_typeahead_item').typeahead({
            hint: false,
            highlight: true,
            minLength: 1
        }, {
            name: 'item',
            source: substringMatcher(_itemList)
        });
    }

    setInputFilter(document.getElementById("qty"), function (value) {
        return /^\d*[.,]?\d{0,2}$/.test(value);
    });

    setInputFilter(document.getElementById("price"), function (value) {
        return /^\d*[.,]?\d{0,2}$/.test(value);
    });

    setInputFilter(document.getElementById("edit-rcv-qty"), function (value) {
        return /^\d*[.,]?\d{0,2}$/.test(value);
    });

    setInputFilter(document.getElementById("edit-rcv-price"), function (value) {
        return /^\d*[.,]?\d{0,2}$/.test(value);
    });

    $(".select-text-on-focus")
        .on("click", function () {
            return this.setSelectionRange(0, this.value.length);
        });

    var typingTimer;
    var doneTypingInterval = 1000;

    $("#qty")
        .on("keyup", function () {
            const self = this;
            const checked = $("#cb-positive-variance-input")[0].checked;

            if (($("#item-collection").val())) {
                clearTimeout(typingTimer);
                typingTimer = setTimeout(function () {
                    const qty = parseFloat($(self).val());
                    const allowed_qty = parseFloat($("input[name='max_qty']").val());
                    const variance = parseFloat($("#physical-inventory-variance").val());

                    if (has_max_qty_setting) {
                        if (qty > allowed_qty) {
                            $("#alert-exceeds-allowed-qty")
                                .empty()
                                .append('' +
                                    '   <div class="alert alert-danger m-alert m-alert--air m-alert--outline m-alert--outline-2x fade show mt-2"' +
                                    '         role="alert">' +
                                    '        The quantity you entered has exceeded the maximum limit. Please create an extension request.' +
                                    '    </div>');
                        } else {
                            $("#alert-exceeds-allowed-qty").find(".alert").alert("close");
                        }

                        if (checked) {
                            if (qty > variance) {
                                $("#alert-exceeds-variance")
                                    .empty()
                                    .append('' +
                                        '   <div class="alert alert-danger m-alert m-alert--air m-alert--outline m-alert--outline-2x fade show mt-2"' +
                                        '         role="alert">' +
                                        '        Entered value exceeds quantity of positive variance.' +
                                        '    </div>');
                            } else {
                                $("#alert-exceeds-variance").find(".alert").alert("close");
                            }
                        }
                    } else {
                        if ((qty > variance) && checked) {
                            $("#alert-exceeds-variance")
                                .empty()
                                .append('' +
                                    '   <div class="alert alert-danger m-alert m-alert--air m-alert--outline m-alert--outline-2x fade show mt-2"' +
                                    '         role="alert">' +
                                    '        Entered value exceeds quantity of positive variance.' +
                                    '    </div>');
                        } else {
                            $("#alert-exceeds-variance").find(".alert").alert("close");
                        }
                    }

                    if (_total_scope_limit) {
                        const _current_total_qty = parseFloat(_total_scope_limit) - parseFloat(_current_selected_qty);
                        const _tempTotal = parseFloat(_current_total_qty) - (parseFloat(_total_scope_limit_in_temp) || 0);
                        if (parseFloat(qty) > parseFloat(_tempTotal)) {
                            let html = ``;

                            html += `<div class="alert alert-danger m-alert m-alert--air m-alert--outline m-alert--outline-2x fade show mt-2" role="alert">`;
                                html += `The quantity you entered has exceeded the total scope budget. Please create an extension request.<br>`;

                                if (_total_scope_limit_in_temp) {
                                    html += `<b>Total Budget:</b> ${_total_scope_limit}<br>`;
                                    html += `<b>Current Quantity:</b> ${_current_selected_qty}<br>`;
                                    html += `<b>Current Added Quantity:</b> ${_total_scope_limit_in_temp}<br>`;
                                    html += `<b>Total Allowable:</b> ${_tempTotal}`;
                                } else {
                                    html += `<b>Total Budget:</b> ${_total_scope_limit}<br>`;
                                    html += `<b>Current Quantity:</b> ${_current_selected_qty}<br>`;
                                    html += `<b>Total Allowable:</b> ${_current_total_qty}<br>`;
                                }

                            html += `</div>`;

                            $("#alert-exceeds-total-scope-limit").empty().append(html);
                            $("#modal-item-lookup button[type=submit]").attr("disabled", true);
                        } else {
                            $("#alert-exceeds-total-scope-limit").find(".alert").alert("close");
                            $("#modal-item-lookup button[type=submit]").attr("disabled", false);
                        }
                    }

                }, doneTypingInterval);
            }
        });

    $("#edit-rcv-qty")
        .on("keyup", function () {
            const self = this;
            const checked = $("#update-cb-positive-variance-input")[0].checked;

            const qty = parseFloat($(self).val());
            const allowed_qty = parseFloat($("#_modalItemEdit input[name='max_qty']").val());
            const varianceTotal = parseFloat($("#update-physical-inventory-variance-total").val());
            const variance = parseFloat($("#update-physical-inventory-variance").val());

            if (has_max_qty_setting) {
                clearTimeout(typingTimer);
                typingTimer = setTimeout(function () {
                    if (has_max_qty_setting) {
                        if (qty > allowed_qty) {
                            $("#update-item-alert-exceeds-allowed-qty")
                                .empty()
                                .append('' +
                                    '   <div class="alert alert-danger m-alert m-alert--air m-alert--outline m-alert--outline-2x fade show mt-2"' +
                                    '         role="alert">' +
                                    '        The quantity you entered has exceeded the maximum limit. Please create an extension request.' +
                                    '    </div>');
                        } else {
                            $("#update-item-alert-exceeds-allowed-qty").find(".alert").alert("close");
                        }

                        if (checked) {
                            if (qty > varianceTotal) {
                                $("#update-alert-exceeds-variance")
                                    .empty()
                                    .append('' +
                                        '   <div class="alert alert-danger m-alert m-alert--air m-alert--outline m-alert--outline-2x fade show mt-2"' +
                                        '         role="alert">' +
                                        '        Entered value exceeds quantity of positive variance.' +
                                        '    </div>');
                            } else {
                                $("#update-alert-exceeds-variance").find(".alert").alert("close");
                            }
                        }
                    } else {
                        if (qty > allowed_qty) {
                            $("#update-item-alert-exceeds-allowed-qty")
                                .empty()
                                .append('' +
                                    '   <div class="alert alert-danger m-alert m-alert--air m-alert--outline m-alert--outline-2x fade show mt-2"' +
                                    '         role="alert">' +
                                    '        The quantity you entered has exceeded the maximum limit. Please create an extension request.' +
                                    '    </div>');
                        } else {
                            $("#update-item-alert-exceeds-allowed-qty").find(".alert").alert("close");
                        }
                    }
                }, doneTypingInterval);
            } else {
                if (checked) {
                    if (qty > varianceTotal) {
                        $("#update-alert-exceeds-variance")
                            .empty()
                            .append('' +
                                '   <div class="alert alert-danger m-alert m-alert--air m-alert--outline m-alert--outline-2x fade show mt-2"' +
                                '         role="alert">' +
                                '        Entered value exceeds quantity of positive variance.' +
                                '    </div>');
                    } else {
                        $("#update-alert-exceeds-variance").find(".alert").alert("close");
                    }
                }
            }

            if (_total_scope_limit) {
                const _current_total_qty = parseFloat(_total_scope_limit) - parseFloat(_current_selected_qty);
                const _tempTotal = parseFloat(_current_total_qty) - (parseFloat(_total_scope_limit_in_temp) || 0);
                if (parseFloat(qty) > parseFloat(_tempTotal)) {
                    let html = ``;

                    html += `<div class="alert alert-danger m-alert m-alert--air m-alert--outline m-alert--outline-2x fade show mt-2" role="alert">`;
                        html += `The quantity you entered has exceeded the total scope budget. Please create an extension request.<br>`;

                        if (_total_scope_limit_in_temp) {
                            html += `<b>Total Budget:</b> ${_total_scope_limit}<br>`;
                            html += `<b>Current Quantity:</b> ${_current_selected_qty}<br>`;
                            html += `<b>Current Added Quantity:</b> ${_total_scope_limit_in_temp}<br>`;
                            html += `<b>Total Allowable:</b> ${_tempTotal}`;
                        } else {
                            html += `<b>Total Budget:</b> ${_total_scope_limit}<br>`;
                            html += `<b>Current Quantity:</b> ${_current_selected_qty}<br>`;
                            html += `<b>Total Allowable:</b> ${_current_total_qty}<br>`;
                        }

                    html += `</div>`;

                    $("#update-alert-exceeds-total-scope-limit").empty().append(html);
                    $("#_modalItemEdit button[type=submit]").attr("disabled", true);
                } else {
                    $("#update-alert-exceeds-total-scope-limit").find(".alert").alert("close");
                    $("#_modalItemEdit button[type=submit]").attr("disabled", false);
                }
            }
        });
    
    $("#add-expiration-date").daterangepicker({
        singleDatePicker: true,
        locale: { 
            format: 'YYYY/MM/DD'
        },
        autoUpdateInput: false,
        parentEl: '#modal-item-lookup',
        showDropdowns: true,
    }).on('apply.daterangepicker', function(ev, picker) {
        $(this).val(picker.startDate.format('YYYY/MM/DD'));
    }).on('cancel.daterangepicker', function(ev, picker) {
        $(this).val('');
    });
    
    $("#scan-expiration_date").daterangepicker({
        singleDatePicker: true,
        locale: { 
            format: 'YYYY/MM/DD'
        },
        autoUpdateInput: false,
        parentEl: '#modal-item-barcode',
        showDropdowns: true,
    }).on('apply.daterangepicker', function(ev, picker) {
        $(this).val(picker.startDate.format('YYYY/MM/DD'));
    }).on('cancel.daterangepicker', function(ev, picker) {
        $(this).val('');
    });

    $("#modal-item-lookup").on("show.bs.modal", function () {
        $("#modal-item-lookup").find("form")[0].reset();
        $("#item-collection").val('').trigger('change');
        $("#alert-exceeds-total-scope-limit").empty();
        $("#modal-item-lookup button[type=submit]").attr("disabled", false);
    });
</script>