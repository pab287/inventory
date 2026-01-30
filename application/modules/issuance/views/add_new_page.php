<?php
    $actions = $this->core_layout->getCurrentActions();

    $issuanceReceiver = $this->issuance->getAllReceivedBy();
    $issuanceChargedTo = $this->issuance->getAllChargedTo();
    $issuanceDefaultChargedTo = $this->issuance->getDefaultChargedTo();
    $approvedBy = $this->issuance->getAllApprovedBy();
    $won = $this->issuance->getAllWon();
?>

<style>
    .tt-menu {
        width: 100%;
    }

    #negative-variance-details {
        display: none;
    }

    #update-negative-variance-details {
        display: none;
        flex-direction: column;
    }
</style>

<div class="m-content">
    <div class="row">
        <div class="col-lg-12">
            <form id="add_issuance_form" method="POST" action="<?php echo site_url('issuance/saveIssuance'); ?>">
                <!--begin::Portlet-->
                <div class="m-portlet m-portlet--mobile">
                    <div class="m-portlet__head">
                        <div class="m-portlet__head-caption">
                            <div class="m-portlet__head-title">
                                <h3 class="m-portlet__head-text">
                                    Issuance New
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
                                            Issued To:
                                        </label>
                                        <select class="form-control m-select2" id="select2Contractor" name="issued_to" data-validation="required">
                                            <option></option>
                                            <?php
                                                $query = $this->db->query("SELECT * FROM contractors WHERE status = 1");
                                                $contractorCollection = $query->result_array();
                                                if ($contractorCollection) {
                                                    foreach ($contractorCollection as $_contractorCollection) {
                                                        echo "<option value='{$_contractorCollection['id']}'>{$_contractorCollection['name']}</option>";
                                                    }
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group m-form__group">
                                        <label>
                                            Withdrawal Slip #:
                                        </label>
                                        <input type="text" name="ws_no" class="form-control m-input" data-validation="required" autocomplete="off">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group m-form__group">
                                        <label>
                                            Received By:
                                        </label>
                                        <div class="m-typeahead">
                                            <input id="m_typeahead_1" type="text" name="received_by" class="form-control m-input tt-input"
                                                   data-validation="required" autocomplete="off">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group m-form__group">
                                        <label>
                                            Issued Date:
                                        </label>
                                        <input id="m_datetimepicker-issued_date" type="text" name="issued_date" class="form-control m-input" readonly
                                               placeholder="Select date and time">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group m-form__group">
                                        <label>
                                            Charged To:
                                        </label>
                                        <div class="m-typeahead">
                                            <input id="m_typeahead_2" type="text" name="charge_to" class="form-control m-input tt-input"
                                                   value="<?php echo ($issuanceDefaultChargedTo) ? $issuanceDefaultChargedTo : ""; ?>"
                                                   data-validation="required" autocomplete="off">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group m-form__group">
                                        <label>
                                            Approver:
                                        </label>
                                        <div class="m-typeahead">
                                            <input id="m_typeahead_3" type="text" name="approved_by" class="form-control m-input tt-input"
                                                   data-validation="required" autocomplete="off">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group m-form__group">
                                        <label>
                                            Work Order #:
                                        </label>
                                        <div class="m-typeahead">
                                            <input type="text" name="work_number" id="m_typeahead_work_number" class="form-control m-input tt-input"
                                                   autocomplete="off">
                                            <!--data-validation="required"-->
                                        </div>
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
                                    Issuance Contents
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
                                    <table class="table table-striped table-bordered" id="table-issuance-contents" width="100%">
                                        <col width="5%">
                                        <col width="10%">
                                        <col width="30%">
                                        <col width="12%">
                                        <col width="5%">
                                        <col width="30%">
                                        <!-- <col width="42%"> -->
                                        <col width="8%">
                                        <thead>
                                        <tr>
                                            <th>Qty</th>
                                            <th>Stock Code</th>
                                            <th>Item Description</th>
                                            <th>Scope of Work</th>
                                            <th>Unit</th>
                                            <th>Purpose</th>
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
                                <button type="submit" class="btn btn-brand btn-submit">Print</button>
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
<div class="modal fade" id="modal-item-lookup" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-m" role="document">
        <div class="modal-content">
            <form action="<?php echo base_url('issuance/add_issuance_content'); ?>" method="POST" id="form-item-new">
                <div class="modal-header"><h5 class="modal-title">Add Item</h5>
                </div>
                <div class="modal-body">
                    <div class="row align-items-center">
                        <div class="col-md-3 pr-0">
                            <label for="">Has Scope? <i class="fa fa-question-circle" title="Toggle switch to enable/disable Scope of Work"></i> </label>
                        </div>
                        <div class="col-md-3">
                            <span class="m-switch m-switch--outline m-switch--icon m-switch--success">
                                <label onchange="toggleScope()">
                                    <input type="checkbox" name="has_scope" id="has-scope" value="1">
                                    <span></span>
                                </label>
                            </span>
                        </div> 
                    </div>

                    <div class="has_scope" style="display: none;">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group pt-2">
                                    <label class="form-control-label">Project Tag </label>
                                    <select id="project" class="form-control" data-validation="required"></select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group pt-2">
                                    <label class="form-control-label">Scope of Work </label>
                                    <select name="scope_id" id="scope" class="form-control" data-validation="required"></select>
                                </div>
                            </div>
                        </div>
    
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group pt-2">
                                    <label class="form-control-label">Sub Scope of Work </label>
                                    <select name="sub_scope_id" id="sub-scope"  class="form-control" data-validation="required" disabled>
                                        <option>Select an Option</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-control-label">
                            Search Item
                        </label>
                        <select class="form-control select2-hidden-accessible" tabindex="-1" data-validation="required" aria-hidden="true" name="item" style="width: 100% !important;" id="item-collection"></select>
                    </div>
                    <div class="form-group">
                        <label class="form-control-label">
                            Item Description
                        </label>
                        <input type="text" class="form-control m-input" disabled="disabled" name="name">
                    </div>
                    <div class="form-group">
						<div class="row">
							<div class="col-md-6">
								<label class="form-control-label">
									Stock Code
								</label>
								<input type="text" class="form-control m-input" disabled="disabled" name="sku">
							</div>
							<div class="col-md-6">
								<label class="form-control-label">
									Current Qty.
								</label>
								<input type="text" class="form-control m-input" disabled="disabled" name="current_qty">
							</div>
						</div>
                    </div>
                    <div class="form-group">
                        <label class="form-control-label">
                            Unit
                        </label>
                        <input type="text" class="form-control m-input" disabled="disabled" name="unit">
                    </div>

                    <div class="pt-2">
                        <label class="m-checkbox m-checkbox--primary m-checkbox--disabled" id="cb-negative-variance">
                            <input type="checkbox" name="cb_negative_variance_input" disabled=""
                                   id="cb-negative-variance-input">
                            Use Negative Variance
                            <span></span>
                        </label>
                    </div>
                    <div class="row pt-3" id="negative-variance-details">
                        <div class="col-xl-7 col-lg-7 col-md-7 col-sm-12">
                            <div class="form-group">
                                <label for="">Physical Inventory Ref. No.</label>
                                <select name="pi_id" id="physical-inventory-ref-no" class="form-control"></select>
                            </div>
                        </div>
                        <div class="col-xl-5 col-lg-5 col-md-5 col-sm-12">
                            <div class="form-group">
                                <label for="">Variance</label>
                                <input type="text" class="form-control" id="physical-inventory-variance" readonly>

                                <input type="hidden" id="physical-inventory-pi-contents-id" name="pi_contents_id">
                            </div>
                        </div>
                    </div>

                    <div class="form-group pt-3">
                        <label class="form-control-label">
                            Quantity
                        </label>
                        <input type="number" class="form-control m-input qty" step="any" name="qty" data-validation-allowing="float"
                               data-validation="required">
                        <div class="qty-error"></div>
                    </div>

                    <div class="form-group pt-2">
                        <label class="form-control-label">
                            Purpose
                        </label>
                        <textarea class="form-control m-input" name="purpose" data-validation="required" rows="3"></textarea>
                    </div>

                    <div id="alert-exceeds-variance"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success btnCancel" data-dismiss="modal">Preview</button>
                    <button type="submit" class="btn btn-primary btn-submit btnSave">Add</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modal-item-update_lookup" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-m" role="document">
        <div class="modal-content">
            <form action="<?php echo base_url('issuance/update_issuance_row_ccontent'); ?>" method="POST" id="form-item-update">
                <input type="hidden" name="id" v-model="item_update.id"/>
                <input type="hidden" name="item_id" v-model="item_update.item"/>
                <div class="modal-header"><h5 class="modal-title">Update Item</h5>
                </div>
                <div class="modal-body">
                    <div class="row align-items-center">
                        <div class="col-md-3 pr-0">
                            <label for="">Has Scope? <i class="fa fa-question-circle" title="Toggle switch to enable/disable Scope of Work"></i> </label>
                        </div>
                        <div class="col-md-3">
                            <span class="m-switch m-switch--outline m-switch--icon m-switch--success">
                                <label onchange="toggleScope()">
                                    <input type="checkbox" name="has_scope" id="has-scope" disabled :checked="item_update.has_scope ? true : false">
                                    <span></span>
                                </label>
                            </span>
                        </div> 
                    </div>
                    <template v-if="item_update.has_scope == 1">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="form-control-label">Scope of Work </label>
                                    <!-- <select name="scope_id" id="scope-edit" class="form-control" data-validation="required" disabled></select> -->
                                    <input type="hidden" name="scope_id" v-model="item_update.scope_id">
                                    <input type="text" class="form-control m-input" disabled="disabled" v-model="item_update.scope_text">
                                </div>
                            </div>
                        </div>
    
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="form-control-label">Sub Scope of Work </label>
                                    <input type="hidden" name="sub_scope_id" v-model="item_update.sub_scope_id">
                                    <input type="text" class="form-control m-input" disabled="disabled" v-model="item_update.sub_scope_text">
                                </div>
                            </div>
                        </div>
                    </template>

                    <div class="form-group ">
                        <label class="form-control-label">
                            Item Description
                        </label>
                        <input type="text" class="form-control m-input" disabled="disabled" name="name" v-model="item_update.name">
                    </div>
                    <div class="form-group ">
                        <label class="form-control-label">
                            Stock Code
                        </label>
                        <input type="text" class="form-control m-input" disabled="disabled" name="sku" v-model="item_update.sku">
                    </div>
                    <div class="form-group ">
                        <label class="form-control-label">
                            Unit
                        </label>
                        <input type="text" class="form-control m-input" disabled="disabled" name="unit" v-model="item_update.unit">
                    </div>

                    <div class="pt-2">
                        <label class="m-checkbox m-checkbox--primary"
                               id="update-cb-negative-variance">
                            <input type="checkbox" name="update_cb_negative_variance_input"
                                   id="update-cb-negative-variance-input">
                            Use Negative Variance
                            <span></span>
                        </label>
                    </div>

                    <div id="update-negative-variance-details">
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

                    <div class="form-group pt-3">
                        <label class="form-control-label">
                            Quantity
                        </label>
                        <input type="number" class="form-control m-input update-qty" step="any" name="qty" data-validation-allowing="float"
                               data-validation="required" v-model="item_update.qty" id="update_qty">
                        <div class="qty-error-edit"></div>
                    </div>

                    <!-- <div class="form-group pt-2">
                        <label class="form-control-label">
                            Quantity
                        </label>
                        <input type="number" class="form-control m-input" step="any" name="qty" data-validation-allowing="float"
                               data-validation="required" v-model="item_update.qty" id="update_qty">
                    </div> -->
                    <div class="form-group ">
                        <label class="form-control-label">
                            Purpose
                        </label>
                        <textarea class="form-control m-input" name="purpose" data-validation="required" rows="3"
                                  v-model="item_update.purpose"></textarea>
                    </div>

                    <div id="update-alert-exceeds-variance"></div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary btn-submit btnUpdate">Update</button>
                    <button type="button" class="btn btn-success btnCancel" data-dismiss="modal">Print Preview</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Model Item Lookup End -->

<!-- Model Item Lookup Begin -->
<div class="modal fade" id="modal-item-barcode" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-m" role="document">
        <div class="modal-content">
            <form method="POST" id="form-item-new-barcode">
                <div class="modal-header"><h5 class="modal-title">Scan Item</h5>
                </div>
                <div class="modal-body">
                    <div class="form-group ">
                        <label class="form-control-label">
                            Stock Code
                        </label>
                        <input type="text" class="form-control m-input" id="sku-check" name="sku" autocomplete="off">
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group pt-2">
                                <label class="form-control-label">Scope of Work </label>
                                <select name="scope_id" id="scope-scan" class="form-control" data-validation="required"></select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group pt-2">
                                <label class="form-control-label">Sub Scope of Work </label>
                                <select name="sub_scope_id" id="sub-scope-scan" class="form-control" data-validation="required" disabled></select>
                            </div>
                        </div>
                    </div>

                    <div class="form-group pt-3">
                        <label class="form-control-label">
                            Quantity
                        </label>
                        <input type="number" class="form-control m-input text-right qty-scan" value="1" step="any" data-validation-allowing="float" name="qty"
                               data-validation="required">
                        <div class="qty-error-scan"></div>
                    </div>

                    <!-- <div class="form-group ">
                        <label class="form-control-label">
                            Quantity
                        </label>
                        <input type="number" class="form-control m-input text-right" value="1" step="any" data-validation-allowing="float" name="qty"
                               data-validation="required">
                    </div> -->
                    <div class="form-group">
                        <label class="form-control-label">
                            Purpose
                        </label>
                        <textarea class="form-control m-input" name="purpose" data-validation="required" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success btn-submit btnCancel">ADD</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Model Item Lookup End -->

<script type="text/javascript">
    var _modalItemEdit = $("#modal-item-update_lookup");
    var _issuanceReceiver = [];
    var _issuanceChargedTo = [];
    let _issuanceApprovedBy = null;
    let _issuancewon = null;
    let selectedItem = 0;

    let scopeItemLimit = 0;
    let issuanceItemTotal = 0;
    let totalAllowedItem = null;
    let _subScopeItems = [];

    var _tempItems = <?php echo json_encode($this->crud->getCollection(array(), "items")); ?>;
    var _scopeItems = <?php echo json_encode($this->core_layout->get_scope_items()); ?>

    <?php if(isset($issuanceReceiver) && $issuanceReceiver): ?>
        _issuanceReceiver = <?php echo json_encode($issuanceReceiver); ?>;
    <?php endif; ?>
    <?php if(isset($issuanceChargedTo) && $issuanceChargedTo): ?>
        _issuanceChargedTo = <?php echo json_encode($issuanceChargedTo); ?>;
    <?php endif; ?>
    <?php if(isset($approvedBy) && $approvedBy): ?>
        _issuanceApprovedBy = <?php echo json_encode($approvedBy); ?>;
    <?php endif; ?>
    <?php if(isset($won) && $won): ?>
        _issuancewon = <?php echo json_encode($won); ?>;
    <?php endif; ?>

    var _dtissuance_contents = $("#table-issuance-contents").DataTable({
        dom: '<"toolbar">rt',
        serverSide: true,
        processing: true,
        ajax: {
            url: "<?php echo base_url("issuance/get_issuance_content_temp"); ?>",
            type: "post",
            dataType: "json",
        }, columnDefs: [
            {targets: [-1], orderable: false}
        ],
    });
    $("div.toolbar").css({"margin-bottom": "5px"});
    // $("div.toolbar").html('<button type="button" class="m-portlet__nav-link btn m-btn--square btn-success btnNew openmodalbarcode"><i class="fa fa-plus"></i> Scan </button> <button type="button" class="m-portlet__nav-link btn m-btn--square btn-success btnNew openAddModal"  data-toggle="modal" data-target="#modal-item-lookup"><i class="fa fa-plus"></i> Add Item </button>');
    $("div.toolbar").html('<button type="button" class="m-portlet__nav-link btn m-btn--square btn-success btnNew openAddModal"  data-toggle="modal" data-target="#modal-item-lookup"><i class="fa fa-plus"></i> Add Item </button>');

    // add issuance validate
    $.validate({
        form: '#add_issuance_form',
        lang: 'en',
        onSuccess: function (form) {

            var countRows = _dtissuance_contents.rows()[0].length;
            if (countRows > 0) {
                $.ajax({
                    url: form[0].action,
                    type: "POST",
                    dataType: "json",
                    data: $("#add_issuance_form").find("input,select").serialize(),
                    beforeSend: function () {
                        $(".btn-submit").addClass("m-btn--custom m-loader m-loader--light m-loader--right");
                    },
                    success: function (data) {
                        if (data.status) {
                            toastr.success(data.toastr_msg, "Item has been added", 5000);
                            window.open("<?php echo site_url("inventory/printable/print_issuance"); ?>" + "/" + data.id, "_blank");
                            setTimeout(function () {
                                window.location.href = "<?php echo site_url('issuance/index'); ?>";
                            }, 1000);
                        } else {
                            toastr.error(data.toastr_msg, "Error inventory item", 5000);
                        }
                        $(".btn-submit").removeClass("m-btn--custom m-loader m-loader--light m-loader--right");
                    }
                });
            } else {
                toastr.error("No item(s) found, please add items to proceed!", "Error Issuance", 5000);
            }

            return false;
        },
    });

    $(".openmodalbarcode").on("click", function () {
        $("#modal-item-barcode").modal("show");

        setTimeout(function () {
            $("#modal-item-barcode input[name=sku]").focus();
        }, 500);
    });

    $(document).on("keypress", "#sku-check", function (e) {
        if (e.which == 13) {
            $('#form-item-new-barcode').submit();
        }
    });

    //select init
    $('#item-collection_update').select2()
        .on('select2:select', function(e){
            var data = e.params.data;

            selectedItem = data.id;
        });;

    //select2 on select event
    // $('#item-collection')
    //     .on('select2:select', function (e) {
    //         var data = e.params.data;

    //         const pi_id = $("#physical-inventory-ref-no").val();

    //         if (pi_id) {
    //             getItemVarianceFromPi(pi_id, data.id);
    //         }

    //         $.ajax({
    //             url: "<?php //echo site_url('issuance/get_item_data'); ?>",
    //             type: "POST",
    //             dataType: "json",
    //             data: {id: data.id},
    //             success: function (json) {
    //                 $("#cb-negative-variance").removeClass("m-checkbox--disabled");
    //                 $("#cb-negative-variance-input").removeAttr("disabled");

    //                 $("form#form-item-new input[name=name]").val(json.name.trim());
    //                 $("form#form-item-new input[name=sku]").val(json.sku);
    //                 $("form#form-item-new input[name=unit]").val(json.uom_code);
    //                 $("form#form-item-new input[name=current_qty]").val(json.qty);

    //                 if (typeof json.pop_message !== "undefined") {
    //                     toastr.error(json.pop_message);
    //                 }
    //             }
    //         });
    //     });

    $('#item-collection_update').on('select2:select', function (e) {
        var data = e.params.data;
        $.ajax({
            url: "<?php echo site_url('issuance/get_item_data'); ?>",
            type: "POST",
            data: {id: data.id},
            success: function (data) {
                $("form#form-item-update input[name=name]").val(data.name);
                $("form#form-item-update input[name=sku]").val(data.sku);
                $("form#form-item-update input[name=unit]").val(data.uom_code);
            }
        });
    });

    // add item validate
    $.validate({
        form: '#form-item-new',
        lang: 'en',
        scrollToTOpOnError: false,
        onSuccess: function (form) {

            swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, add the selected item!'
            }).then((result) => {
                if (result.isConfirmed) {
                    var url = "<?php echo base_url('issuance/auto_add_issuance_content_temp'); ?>";

                    $.ajax({
                        url: form[0].action,
                        type: "POST",
                        dataType: "json",
                        data: $("#form-item-new").serialize(),
                        beforeSend: function () {
                            $(".btn-submit").addClass("m-btn--custom m-loader m-loader--light m-loader--right");
                        },
                        success: function (data) {
                            if (data.response) {
                                $("#physical-inventory-ref-no").val(null).trigger('change');
                                $("#negative-variance-details").fadeOut();
                                $("#cb-negative-variance").addClass("m-checkbox--disabled");
                                $("#cb-negative-variance-input").attr("disabled", "");

                                toastr.success(data.toastr_msg, "Item has been added", 5000);

                                $("#form-item-new").trigger("reset");
                                $("#item-collection").val('').trigger('change');
                                $(".qty").attr('readonly', false);

                                $(".has_scope").slideUp();

                                let _temp = [];
                                $.each(_tempItems, function(i, v) {

                                    if (!_scopeItems.includes(v.id)) {
                                        v.text = v.name;
                                        _temp.push(v);
                                    }
                                });
                                
                                select2Item('#item-collection', true, _temp);

                                selectedItem = 0;
                                _dtissuance_contents.ajax.reload();
                            } else {
                                toastr.error(data.toastr_msg, "Error inventory item", 5000);
                            }
                            $(".btn-submit").removeClass("m-btn--custom m-loader m-loader--light m-loader--right");
                        }
                    });
                }
            })
            
            return false;
        },
    });

    // add item validate
    $.validate({
        form: '#form-item-new-barcode',
        lang: 'en',
        scrollToTOpOnError: false,
        onSuccess: function (form) {
            $.ajax({
                url: form[0].action,
                type: "POST",
                dataType: "json",
                data: $("#form-item-new-barcode").serialize(),
                beforeSend: function () {
                    $("#form-item-new-barcode .btn-submit").addClass("m-btn--custom m-loader m-loader--light m-loader--right");
                },
                success: function (data) {
                    if (data.response) {
                        toastr.success(data.toastr_msg, "Item has been added", 5000);
                    } else {
                        toastr.error(data.toastr_msg, "Error inventory item", 5000);
                    }
                    $("#form-item-new-barcode .btn-submit").removeClass("m-btn--custom m-loader m-loader--light m-loader--right");
                    _dtissuance_contents.ajax.reload();

                    setTimeout(function () {
                        $("#modal-item-barcode input[name=sku]").focus();
                    }, 500);

                    form.find(".error").removeClass("error");
                    $("#form-item-new-barcode #sku-check").val(null);
                    $(".qty").attr('readonly', false);

                    select2Scope('#scope-scan', true);
                    select2SubScope('#sub-scope-scan', true);
                }
            });
            return false;
        },
    });

    //remove item content temp
    $("#table-issuance-contents").on("click", ".btnRemoveItem", function () {
        var id = $(this).attr("data-id");

        $.ajax({
            url: "<?php echo site_url('issuance/remove_item_content_temp');?>",
            type: "POST",
            dataType: "json",
            data: {id: id},
            success: function (data) {
                if (data.status) {
                    toastr.success(data.toastr_msg, "Item has been removed.", 5000);
                    _dtissuance_contents.ajax.reload();
                } else {
                    toastr.error(data.toastr_msg, "Error inventory item", 5000);
                }
            }
        });
    });

    jQuery(document).on("click", ".btn-cancel_transaction", function () {
        window.location.href = "<?php echo site_url("issuance/index"); ?>";
    });

    var dtPicker = $('#m_datetimepicker-issued_date').datetimepicker({
        todayHighlight: true,
        autoclose: true,
        format: 'mm/dd/yyyy hh:ii',
        defaultDate: moment().format("MM/dd/YYYY HH:ii"),
    });
    $('#m_datetimepicker-issued_date').val(moment().format("MM/DD/YYYY HH:mm"));

    var _items = {id: 0, name: "", sku: "", unit: "", qty: 0, purpose: ""};
    var vm = new Vue({
        el: "#form-item-update",
        data: {item_update: _items},
        mounted: function () {

            $.validate({
                form: '#form-item-update',
                lang: 'en',
                onSuccess: function (form) {
                    var _url = form[0].action;
                    var _data = jQuery(form[0]).serialize();
                    var _btnSubmit = $(form[0]).find(".btn-submit");

                    const checked = $("#update-cb-negative-variance-input")[0].checked;
                    const qty = parseFloat($("#update_qty").val());
                    const variance = Math.abs(parseFloat($("#update-physical-inventory-variance").val()));
                    const varianceTotal = Math.abs(parseFloat($("#update-physical-inventory-variance-total").val()));

                    if ((qty > varianceTotal) && checked) {
                        $("#update-alert-exceeds-variance")
                            .empty()
                            .append('' +
                                '   <div class="alert alert-danger m-alert m-alert--air m-alert--outline m-alert--outline-2x fade show mt-2"' +
                                '         role="alert">' +
                                '        ENTERED VALUE EXCEEDS QUANTITY OF NEGATIVE VARIANCE.' +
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
                                if (data.response) {
                                    toastr.success(data.toastr_msg, "Item has been updated", 5000);
                                    _modalItemEdit.modal("hide");
                                    setTimeout(function () {
                                        _dtissuance_contents.ajax.reload();
                                    }, 500);
                                } else {
                                    toastr.error(data.toastr_msg, "Error item update", 5000);
                                }
                                if (typeof _btnSubmit !== "undefined") {
                                    _btnSubmit.removeClass("m-btn--custom m-loader m-loader--light m-loader--right");
                                }
                            }
                        });
                    }

                    return false;
                }
            });
        }
    });

    jQuery(document)
        .on("click", ".btnEditItem", function () {
            var dataId = $(this).data("id");

            selectedItem = 0;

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
                    dropdownParent: $("#modal-item-update_lookup")
                })
                .on("select2:select", function (e) {
                    const data = e.params.data;
                    const pi_id = data.id;
                    const item_id = $("#modal-item-update_lookup").find("input[name='item_id']").val();

                    getItemVarianceFromPi(pi_id, item_id, "update");
                });

            $.ajax({
                url: "<?php echo site_url("issuance/get_issuance_row_content"); ?>",
                type: "post",
                dataType: "json",
                data: {id: dataId},
                success: function (json) {
                    if (json.response) {
                        json.value.name = json.value.name.trim();
                        const details = json.value;
                        const pi = json.pi;

                        vm.item_update = details;

                        selectedItem = json.value.item;

                        scopeItemLimit = parseFloat(details.item_limit);
                        issuanceItemTotal = parseFloat(details.item_in_issuance_count);
                        totalAllowedItem = scopeItemLimit - issuanceItemTotal;

                        if (details.pi_contents_id) {
                            $("#modal-item-update_lookup input[name=pi_contents_id_prev]").val(details.pi_contents_id);
                            $("#modal-item-update_lookup input[name=qty_prev]").val(details.qty);

                            $("#update-cb-negative-variance").removeClass("m-checkbox--disabled");
                            $("#update-cb-negative-variance-input").removeAttr("disabled").prop("checked", true);

                            $("#update-negative-variance-details").css("display", "flex").fadeIn();

                            const option = new Option(pi.ref_no, pi.id, false, true);
                            $("#update-physical-inventory-ref-no")
                                .append(option).trigger('change')
                                .attr("data-validation", "required");

                            $("#update-physical-inventory-variance").attr("data-validation", "required");

                            getItemVarianceFromPi(json.pi.id, details.item, "update");
                        }

                        scopeItemLimit = parseFloat(json.value.item_limit);
                        $(".update-qty").attr('readonly', false);
                        $(".qty-error-edit").html('');
                        _modalItemEdit.modal("show");
                    }
                }
            });
        });


    $(document).ready(function () {
        //init select2
        $("#select2Contractor").select2({placeholder: "Select a contractor", width: "100%"});
        $("#item-collection").select2({placeholder: "Select Item"});
        $("#sub-scope").select2({placeholder: "Select Sub Scope", width: "100%"});
        issuanceTypeHead();
    });

    var issuanceTypeHead = function () {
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
            name: 'received_by',
            source: substringMatcher(_issuanceReceiver)
        });

        $('#m_typeahead_2').typeahead({
            hint: false,
            highlight: true,
            minLength: 1
        }, {
            name: 'charge_to',
            source: substringMatcher(_issuanceChargedTo)
        });

        $('#m_typeahead_3').typeahead({
            hint: false,
            highlight: true,
            minLength: 1
        }, {
            name: 'approved_by',
            source: substringMatcher(_issuanceApprovedBy)
        });

        $("#m_typeahead_work_number").typeahead({
            hint: false,
            highlight: true,
            minLength: 1
        }, {
            name: 'work_number',
            source: substringMatcher(_issuancewon)
        });
    }


    $("#cb-negative-variance-input")
        .on("change", function (e) {
            const checked = e.target.checked;
            if (checked) {
                $("#physical-inventory-ref-no").attr("data-validation", "required");
                $("#physical-inventory-variance").attr("data-validation", "required");
                $("#negative-variance-details").css("display", "flex").fadeIn();
            } else {
                $("#negative-variance-details").fadeOut();
                $("#physical-inventory-ref-no").removeAttr("data-validation");
                $("#physical-inventory-variance").removeAttr("data-validation");
                $("#alert-exceeds-variance").find(".alert").alert("close");
            }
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

    var typingTimer;
    var doneTypingInterval = 1000;

    $("input[name='qty']")
        .on("keyup", function () {
            const self = this;
            const checked = $("#cb-negative-variance-input")[0].checked;

            if (($("#item-collection").val())) {
                clearTimeout(typingTimer);
                typingTimer = setTimeout(function () {
                    const qty = parseFloat($(self).val());
                    const variance = Math.abs(parseFloat($("#physical-inventory-variance").val()));

                    if ((qty > variance) && checked) {
                        $("#alert-exceeds-variance")
                            .empty()
                            .append('' +
                                '   <div class="alert alert-danger m-alert m-alert--air m-alert--outline m-alert--outline-2x fade show mt-2"' +
                                '         role="alert">' +
                                '        Entered value exceeds quantity of negative variance.' +
                                '    </div>');
                    } else {
                        $("#alert-exceeds-variance").find(".alert").alert("close");
                    }

                }, doneTypingInterval);
            }
        });

    $("#update_qty")
        .on("keyup", function () {
            const self = this;
            const checked = $("#update-cb-negative-variance-input")[0].checked;

            clearTimeout(typingTimer);
            typingTimer = setTimeout(function () {
                const qty = parseFloat($(self).val());
                const variance = Math.abs(parseFloat($("#update-physical-inventory-variance").val()));
                const varianceTotal = Math.abs(parseFloat($("#update-physical-inventory-variance-total").val()));

                if (checked) {
                    if (qty > varianceTotal) {
                        $("#update-alert-exceeds-variance")
                            .empty()
                            .append('' +
                                '   <div class="alert alert-danger m-alert m-alert--air m-alert--outline m-alert--outline-2x fade show mt-2"' +
                                '         role="alert">' +
                                '        Entered value exceeds quantity of negative variance.' +
                                '    </div>');
                    } else {
                        $("#update-alert-exceeds-variance").find(".alert").alert("close");
                    }
                }

            }, doneTypingInterval);
        });

    _modalItemEdit
        .on("change", "#update-cb-negative-variance-input", function (e) {
            const checked = e.target.checked;
            if (checked) {
                $("#update-physical-inventory-ref-no").attr("data-validation", "required");
                $("#update-physical-inventory-variance").attr("data-validation", "required");
                $("#update-negative-variance-details").css("display", "flex").fadeIn();
            } else {
                $("#update-negative-variance-details").fadeOut();
                $("#update-physical-inventory-ref-no").removeAttr("data-validation");
                $("#update-physical-inventory-variance").removeAttr("data-validation");
                $("#update-alert-exceeds-variance").find(".alert").alert("close");
            }
        });

    jQuery(document).on('click', '.openAddModal', function(){
        $("#form-item-new").trigger('reset');
        let _temp = [];
        $.each(_tempItems, function(i, v) {

            if (!_scopeItems.includes(v.id)) {
                v.text = v.name;
                _temp.push(v);
            }
        });

        select2Item('#item-collection', true, _temp);

        $(".has_scope").css('display', 'none');
        $('.qty-error').html('');
        $("#form-item-new .btnSave").attr('disabled', false);

        selectedItem = 0;
        scopeItemLimit = 0;
        issuanceItemTotal = 0;
        totalAllowedItem = null;
        _subScopeItems = [];
    });

    function select2Scope(targetElement, select2Destroy = false, formData = {}){
        const currentTarget = $(targetElement);
        const select2Init = currentTarget.data('select2');

        if(typeof currentTarget !== "undefined" && currentTarget.length == 1){
            if(typeof select2Init !== "undefined"){ currentTarget.select2('destroy'); }
            if(select2Destroy){ currentTarget.empty(); currentTarget.off('select2:select'); }

            var project = $('#project').val() || 0;

            if(typeof formData.scope_id != 'undefined' && formData.scope_id){
                const select2Option = new Option(formData.scope_text, formData.scope_id, false, true);
                currentTarget.html(select2Option);
            }

            currentTarget.select2({
                placeholder: { id: '-1', text: 'Select an option' },
                width: '100%',
                dropdownParent: $('#modal-item-lookup'),
                ajax: {
                    url: '<?php echo base_url('issuance/get_all_scope'); ?>',
                    data: function(params){
                        var query = {
                            project: project,
                            item: selectedItem,
                            q: params.term
                        }

                        return query;
                    },
                    delay: 250,
                    processResults: function (data) {
                        return { results: data };
                    }
                }
            }).on("select2:select", function(e){
                const data = e.params.data;

                var self = $(e.target);
                self.validate();

                if(targetElement == '#scope'){
                    $("#sub-scope").attr('disabled', false);
                    select2SubScope('#sub-scope', true, data.id);
                }else if(targetElement == '#scope-scan'){
                    $("#sub-scope-scan").attr('disabled', false);
                    select2SubScope('#sub-scope-scan', true, data.id);
                }else{
                    select2SubScope('#sub-scope-edit', true, formData.scope_id, formData);
                }
            });

            if(select2Destroy == false){ currentTarget.val("").trigger("change"); }
        }
    }
    
    function select2SubScope(targetElement, select2Destroy = false, parentId = 0, formData = {}){
        const currentTarget = $(targetElement);
        const select2Init = currentTarget.data('select2');

        var className = targetElement == '#sub-scope' ? (targetElement == '#sub-scope-scan' ? '.qty-scan' : '.qty') : '.update-qty';
        var qty_error = targetElement == '#sub-scope' ? (targetElement == '#sub-scope-scan' ? '.qty-error-scan' : '.qty-error') : '.qty-error-edit';

        if(typeof currentTarget !== "undefined" && currentTarget.length == 1){
            if(typeof select2Init !== "undefined"){ currentTarget.select2('destroy'); }
            if(select2Destroy){ currentTarget.empty(); currentTarget.off('select2:select'); }

            if(typeof formData.sub_scope_id != 'undefined' && formData.sub_scope_id){
                const select2Option = new Option(formData.sub_scope_text, formData.sub_scope_id, false, true);
                currentTarget.html(select2Option);
            }

            currentTarget.select2({
                placeholder: { id: '-1', text: 'Select an option' },
                width: '100%',
                dropdownParent: $('#modal-item-lookup'),
                ajax: {
                    url: '<?php echo base_url('issuance/get_all_sub_scope'); ?>/' + parentId,
                    data: function(params){
                        var query = {
                            item: selectedItem,
                            q: params.term
                        }

                        return query;
                    },
                    delay: 250,
                    processResults: function (data) {
                        return { results: data };
                    }
                }
            }).on("select2:select", function(e){
                var data = e.params.data;
                var self = $(e.target);

                var _temp = [];
                if (selectedItem == 0) {
                    $.each(data.items, function(index, value){
                        $.each(_tempItems, function(i, v) {
                            if (v.id == value.item && value.sub_scope_id == data.id) {
                                v.text = v.name;
                                v.scopeItemLimit = value.limit;
                                v.issuanceItemTotal = value.item_in_issuance_count;
                                v.totalAllowedItem = value.limit - value.item_in_issuance_count;
                                _temp.push(v);
                            }
                        });
                    });
                }

                self.validate();

                $("#item-collection").attr('disabled', false);
                select2Item('#item-collection', true, _temp);
            });

            if(select2Destroy == false){ currentTarget.val("").trigger("change"); }
        }
    }

    $(".qty").keyup( function(e){
        var charCode = (e.which) ? e.which : e.keyCode;
        var num = this.value;
        var hasScope = $("#has-scope").is(':checked');

        if (typeof scopeItemLimit !== 'undefined' && typeof issuanceItemTotal !== 'undefined' && typeof totalAllowedItem !== 'undefined' && typeof hasScope !== 'undefined' && hasScope == 1) {
            if (num == 0 || num == ''){
                $(".qty-error").html('');
                $("#form-item-new .btnSave").attr('disabled', true);
            } else {
                if (typeof totalAllowedItem != 'undefined' && totalAllowedItem != null) {
                    if (parseFloat(num) > parseFloat(totalAllowedItem)) {
                        var html = ``;
            
                        html += `<div class="alert alert-danger mt-2" role="alert">`;
                            if (issuanceItemTotal == 0) {
                                html += `<small>The entered Quantity is more than the allowable quantity. </small>`;
                            } else {
                                html += `The entered Quantity is more than the total allowable quantity.`;
                            }
            
                            html += `<br><small><strong>Note:</strong></small>`;
                            html += `<br><small><strong>Budget: ${scopeItemLimit}</strong></small>`;
            
                            if (issuanceItemTotal > 0) {
                                html += `<br><small><strong>Total Quantity Issued: ${issuanceItemTotal}</strong></small>`;
                                html += `<br><small><strong>Remaining Balance: ${totalAllowedItem}</strong></small>`;
                            }
                        html += '</div>';
            
                        $('.qty-error').html(html);
                        $("#form-item-new .btnSave").prop('disabled', true);
                    } else {
                        $(".qty-error").html('');
                        $("#form-item-new .btnSave").prop('disabled', false);
                    }
                }
            }
        }

        if (String.fromCharCode(charCode).match(/[^0-9]/g)){
            return false;     
        }
    });
    
    $(".update-qty").keyup( function(e){
        var charCode = (e.which) ? e.which : e.keyCode;
        var num = this.value;

        if(num == 0 && num == ''){
            $(".qty-error-edit").html('');
        }else{
            if(parseFloat(num) > parseFloat(totalAllowedItem)){
                var html = ``;
                html += `<div class="alert alert-danger mt-2" role="alert">`;
                    if (issuanceItemTotal == 0) {
                        html += `<small>The entered Quantity is more than the allowable quantity. </small>`;
                    } else {
                        html += `The entered Quantity is more than the total allowable quantity.`;
                    }

                    html += `<br><small><strong>Note:</strong></small>`;
                    html += `<br><small><strong>Budget: ${scopeItemLimit}</strong></small>`;

                    if (issuanceItemTotal > 0) {
                        html += `<br><small><strong>Total Quantity Issued: ${issuanceItemTotal}</strong></small>`;
                        html += `<br><small><strong>Remaining Balance: ${totalAllowedItem}</strong></small>`;
                    }
                html += '</div>';

                $(".qty-error-edit").html(html);
                $("#form-item-update .btnUpdate").attr('disabled', true);
            }else{
                $(".qty-error-edit").html('');
    
                if(parseFloat(num) == parseFloat(scopeItemLimit)){
                    $(".update-qty").attr('readonly', true);
                }else{
                    $(".update-qty").attr('readonly', false);
                }

                $("#form-item-update .btnUpdate").attr('disabled', false);
            }
        }
    
        if (String.fromCharCode(charCode).match(/[^0-9]/g)){
            return false;     
        }
    });

    jQuery(document).on('click', '.openmodalbarcode', function(){
        select2Scope('#scope-scan', true);
        select2SubScope('#sub-scope-scan', true);

        $("#form-item-new-barcode").trigger('reset');
        $("#sub-scope-scan").attr('disabled', true);
    });

    $(".qty-scan").keyup( function(e){
        var charCode = (e.which) ? e.which : e.keyCode;
        var num = this.value;

        if(num == 0 && num == ''){
            $(".qty-error-scan").html('');
        }else{
            if(parseFloat(scopeItemLimit) > 0 && scopeItemLimit){
                if(parseFloat(num) > parseFloat(scopeItemLimit)){
                    $(".qty-error-scan").html(`<div class="alert alert-danger mt-2" role="alert"><small>Entered Quantity is greater than the item limit of the "Scope of Work"! <strong>Note: Item Limit - ${scopeItemLimit}</strong></small></div>`);

                    $("#form-item-new-barcode .btnCancel").attr('disabled', false);
                }else{
                    $(".qty-error-scan").html('');
        
                    if(parseFloat(num) == parseFloat(scopeItemLimit)){
                        $(".qty-scan").attr('readonly', true);
                    }else{
                        $(".qty-scan").attr('readonly', false);
                    }

                    $("#form-item-new-barcode .btnCancel").attr('disabled', false);
                }
            }
        }
    
        if (String.fromCharCode(charCode).match(/[^0-9]/g)){
            return false;     
        }
    });

    function select2Item(targetElement, select2Destroy = false, data = []){
        const currentTarget = $(targetElement);
        const select2Init = currentTarget.data('select2');
        
        if(typeof select2Init !== "undefined"){ currentTarget.select2('destroy'); }
        if(select2Destroy){ currentTarget.empty(); currentTarget.off('select2:select'); }

        var newObject = { 'id': -1, 'text': 'Select an Option' };
        let newArr = [newObject].concat(data);

        currentTarget.select2({
            placeholder: { id: '-1', text: 'Select an option' },
            width: '100%',
            data: newArr,
            dropdownParent: $('#modal-item-lookup'),
        }).on("select2:select", function(e){
            var data = e.params.data;

            var className = targetElement == '#sub-scope' ? (targetElement == '#sub-scope-scan' ? '.qty-scan' : '.qty') : '.update-qty';

            var num = $('.qty').val();
            var hasScope = $("#has-scope").is(':checked');

            scopeItemLimit = parseFloat(data.scopeItemLimit);
            issuanceItemTotal = parseFloat(data.issuanceItemTotal);
            totalAllowedItem = data.totalAllowedItem;

            if (typeof data.scopeItemLimit !== 'undefined' && typeof data.issuanceItemTotal !== 'undefined' && typeof data.totalAllowedItem !== 'undefined' && typeof hasScope !== 'undefined' && hasScope == 1) {
                if(num == 0 || num == ''){
                    $('.qty-error').html('');
                    $("#form-item-new .btnSave").attr('disabled', false);
                } else {
    
                    if (typeof totalAllowedItem !== 'undefined'  && totalAllowedItem != null) {
                        if (parseFloat(num) > parseFloat(totalAllowedItem)) {
                            var html = ``;
        
                            html += `<div class="alert alert-danger mt-2" role="alert">`;
                                if (issuanceItemTotal == 0) {
                                    html += `<small>The entered Quantity is more than the allowable quantity. </small>`;
                                } else {
                                    html += `The entered Quantity is more than the total allowable quantity.`;
                                }
        
                                html += `<br><small><strong>Note:</strong></small>`;
                                html += `<br><small><strong>Budget: ${scopeItemLimit}</strong></small>`;
        
                                if (issuanceItemTotal > 0) {
                                    html += `<br><small><strong>Total Quantity Issued: ${issuanceItemTotal}</strong></small>`;
                                    html += `<br><small><strong>Remaining Balance: ${totalAllowedItem}</strong></small>`;
                                }
                            html += '</div>'
        
                            $('.qty-error').html(html);
                            $("#form-item-new .btnSave").attr('disabled', false);    
                        } else {
                            $('.qty-error').html('');
                        
                            $("#form-item-new .btnSave").attr('disabled', false);
                        }
                    }
                }
            }

            const pi_id = $("#physical-inventory-ref-no").val();

            if (pi_id) {
                getItemVarianceFromPi(pi_id, data.id);
            }

            $.ajax({
                url: "<?php echo site_url('issuance/get_item_data'); ?>",
                type: "POST",
                dataType: "json",
                data: {id: data.id},
                success: function (json) {
                    $("#cb-negative-variance").removeClass("m-checkbox--disabled");
                    $("#cb-negative-variance-input").removeAttr("disabled");

                    $("form#form-item-new input[name=name]").val(json.name.trim());
                    $("form#form-item-new input[name=sku]").val(json.sku);
                    $("form#form-item-new input[name=unit]").val(json.uom_code);
                    $("form#form-item-new input[name=current_qty]").val(json.qty);

                    if (typeof json.pop_message !== "undefined") {
                        toastr.error(json.pop_message);
                    }
                }
            });
        });
    }

    function toggleScope(){
        var hasScope = $("#has-scope").is(':checked');

        selectedItem = 0;
        scopeItemLimit = 0;
        issuanceItemTotal = 0;
        totalAllowedItem = null;
        _subScopeItems = [];
        $("#form-item-new .btnSave").attr('disabled', false);

        if (hasScope){
            $(".has_scope").slideDown();

            $("#item-collection").attr('disabled', true);

            select2Project('#project', true);
            select2Scope('#scope', true);
            select2SubScope('#sub-scope', true);

            $("#scope").attr('disabled', true);
            $("#sub-scope").attr('disabled', true);
            select2Item('#item-collection', true);
        }else{
            $(".has_scope").slideUp();
            $("#item-collection").attr('disabled', false);

            let _temp = [];
            $.each(_tempItems, function(i, v) {

                if (!_scopeItems.includes(v.id)) {
                    v.text = v.name;
                    _temp.push(v);
                }
            });

            select2Item('#item-collection', true, _temp);
            $('.qty-error').html('');
        }

        $("#cb-negative-variance").addClass("m-checkbox--disabled");
        $("#cb-negative-variance-input").prop("disabled", true);

        $("form#form-item-new input[name=name]").val('');
        $("form#form-item-new input[name=sku]").val('');
        $("form#form-item-new input[name=unit]").val('');
        $("form#form-item-new input[name=current_qty]").val('');
    }

    function select2Project(targetElement, select2Destroy = false, formData = {}){
        const currentTarget = $(targetElement);
        const select2Init = currentTarget.data('select2');

        if(typeof currentTarget !== "undefined" && currentTarget.length == 1){
            if(typeof select2Init !== "undefined"){ currentTarget.select2('destroy'); }
            if(select2Destroy){ currentTarget.empty(); currentTarget.off('select2:select'); }

            if(typeof formData.scope_id != 'undefined' && formData.scope_id){
                const select2Option = new Option(formData.scope_text, formData.scope_id, false, true);
                currentTarget.html(select2Option);
            }

            currentTarget.select2({
                placeholder: { id: '-1', text: 'Select an option' },
                width: '100%',
                ajax: {
                    url: '<?php echo base_url('issuance/get_all_project'); ?>',
                    delay: 250,
                    processResults: function (data) {
                        return { results: data };
                    }
                }
            }).on("select2:select", function(e){
                const data = e.params.data;

                var self = $(e.target);
                self.validate();

                $("#scope").attr('disabled', false);
                select2Scope('#scope', true);
            });

            if(select2Destroy == false){ currentTarget.val("").trigger("change"); }
        }
    }
</script>
