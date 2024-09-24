<?php $actions = $this->core_layout->getCurrentActions(); ?>
<?php $issuanceChargedTo = $this->issuance->getAllChargedTo(); ?>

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
<?php
	$noti = $this->core_layout->getPendingCancellationCount('issuance') > 0 ? "<span class='m-badge m-badge--warning m-badge--wide'>".$this->core_layout->getPendingCancellationCount('issuance')."</span>" : "";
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
                                Issuance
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
                                                           data-target="#modal_archives">
                                                            <i class="m-nav__link-icon flaticon-open-box"></i>
                                                            <span class="m-nav__link-text">
																Cancelled
															</span>
                                                        </a>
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
                        <table class="table table-striped table-bordered" id="table-issuance" width="100%">
                            <thead>
                            <tr>
                                <th>Reference #</th>
                                <th>Work Order #</th>
                                <th>WS #</th>
                                <th>Issued To</th>
                                <th>Charge To</th>
                                <th>Received By</th>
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


<!-- Modal View Transaction Begin -->
<div class="modal fade" id="modal-view-issuance" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" style="display: none; z-index: 9999;"
     aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Issuance View</h5>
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
                                    Issued To:
                                </label>
                                <input type="text" name="issued_to" disabled="disabled" class="form-control m-input" data-validation="required">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group m-form__group">
                                <label>
                                    Reference No.:
                                </label>
                                <input type="text" name="reference_no" disabled="disabled" class="form-control m-input" data-validation="required">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group m-form__group">
                                <label>
                                    Received By:
                                </label>
                                <input type="text" name="received_by" disabled="disabled" class="form-control m-input" data-validation="required">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group m-form__group">
                                <label>
                                    Withdrawal Slip #:
                                </label>
                                <input type="text" name="ws_no" disabled="disabled" class="form-control m-input" data-validation="required">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group m-form__group">
                                <label>
                                    Charge To:
                                </label>
                                <input type="text" name="charge_to" disabled="disabled" class="form-control m-input" data-validation="required">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group m-form__group">
                                <label>
                                    Issued Date:
                                </label>
                                <input type="text" name="issued_date" disabled="disabled" class="form-control m-input" data-validation="required">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group m-form__group">
                                <label>
                                    Work Order #:
                                </label>
                                <input type="text" name="work_number" disabled="disabled" class="form-control m-input" data-validation="required">
                            </div>
                        </div>
                        <div class="col-md-6">
                            &nbsp;
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="m_datatable m-datatable m-datatable--default m-datatable--loaded m-datatable--scroll col-md-12">
                            <div class="row">
                                <div class="col-md-12">
                                    <table class="table table-striped table-bordered m-datatable__table" id="table-issuance-contents" width="100%">
                                        <thead>
                                        <tr>
                                            <th>Stock Code</th>
                                            <th>Unit</th>
                                            <th>Qty</th>
                                            <th>Scope of Work</th>
                                            <th>Item Description</th>
                                            <th>Purpose</th>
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
            <div class="modal-footer">
                <button class="btn btn-danger" data-dismiss="modal">Close</button>
                <button class="btn btn-primary btnPrint">Print</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal-view-issuance_data" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document" style="max-width: 1200px;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Issuance Edit</h5>
            </div>
            <div class="modal-body">
                <form id="frmIssuanceView" method="post" action="<?php echo site_url("issuance/update_issuance_data"); ?>">
                    <input type="hidden" name="id" v-model="item_update.id"/>
                    <div class="m_datatable m-datatable m-datatable--default m-datatable--loaded m-datatable--scroll">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group m-form__group">
                                    <label>Issued To:</label>
                                    <input type="text" name="issued_to" disabled="disabled" class="form-control m-input" data-validation="required"
                                           v-model="item_update.issued_to">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group m-form__group">
                                    <label>
                                        Reference No.:
                                    </label>
                                    <input type="text" name="reference_no" disabled="disabled" class="form-control m-input" data-validation="required"
                                           v-model="item_update.reference_no">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 d-flex flex-row">
                                <div class="form-group m-form__group flex-grow-1 flex-shrink-0">
                                    <label>Received By:</label>
                                    <input type="text" name="received_by" disabled="disabled" class="form-control m-input" data-validation="required"
                                           v-model="item_update.received_by">
                                </div>
                                <div class="form-group flex-shrink-0 flex-grow-0 d-flex flex-column m--hide"
                                     id="btn-update-received-container">
                                    <label for="btn-update-received-by" style="min-height: 19px;"></label>
                                    <span data-toggle="m-tooltip" data-original-title="Add Issuance Receiver"
                                          data-placement="top" data-skin="dark" data-delay='{"show": 600}'>
                                        <button class="btn btn-primary m-btn m-btn--icon m-btn--icon-only btnUpdate ml-2"
                                                type="button" id="btn-update-received-by"
                                                style="height: 31px;" data-toggle="modal" data-target="#update-received-by-modal">
                                            <i class="fa fa-pencil"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group m-form__group">
                                    <label>
                                        Withdrawal Slip #:
                                    </label>
                                    <input type="text" name="ws_no" disabled="disabled" class="form-control m-input" data-validation="required">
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
                                        <input id="m_typeahead_2" type="text" name="charge_to" class="form-control m-input" data-validation="required"
                                               v-model="item_update.charge_to" autocomplete="off">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group m-form__group">
                                    <label>
                                        Issued Date:
                                    </label>
                                    <input type="text" name="issued_date" disabled="disabled" class="form-control m-input" data-validation="required"
                                           v-model="item_update.issued_to">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group m-form__group">
                                    <label>
                                        Work Order No:
                                    </label>
                                    <input type="text" name="work_number" disabled="disabled" class="form-control m-input" data-validation="required"
                                           v-model="item_update.work_number">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group m-form__group">
                                    <label>
                                        Approver:
                                    </label>
                                    <input type="text" name="approved_by" disabled="disabled" class="form-control m-input" data-validation="required"
                                           v-model="item_update.approved_by">
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="m_datatable m-datatable m-datatable--default m-datatable--loaded m-datatable--scroll col-md-12">
                                <div class="row">
                                    <div class="col-md-12">
                                        <table class="table table-striped table-bordered m-datatable__table" id="table-issuance-edit-contents"
                                               width="100%">
                                            <col width="12%">
                                            <col width="10%">
                                            <col width="10%">
                                            <col width="28%">
                                            <col width="35%">
                                            <col width="5%">
                                            <thead>
                                            <tr>
                                                <th>Stock Code</th>
                                                <th>Unit</th>
                                                <th>Qty</th>
                                                <th>Item Description</th>
                                                <th>Purpose</th>
                                                <th>Action</th>
                                            </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

            </div>
            <div class="modal-footer">
                <button class="btn btn-danger" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary btnUpdate">Update</button>
            </div>
        </div>
        </form>
    </div>
</div>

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
                            <table class="table table-striped table-bordered" id="table-issuance-pending-cancellation" width="100%">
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

<div class="modal fade" id="modal-view-issuance_item" tabindex="-1" role="dialog">
    <form id="frmIssuanceItemView" method="post" action="<?php echo site_url("issuance/update_issuance_item"); ?>">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Issuance Item Edit</h5>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" v-model="item_update.id"/>

                    <div class="row mb-4" id="pi-ref-container">
                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                            <label for="pi_ref_no">
                                <span data-toggle="m-tooltip" data-original-title="Physical Inventory"
                                      data-skin="dark">P.I.</span>
                                Reference No.
                            </label>
                            <input type="text" id="pi_ref_no" disabled class="form-control">
                        </div>
                        <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12">
                            <label for="variance">Variance</label>
                            <input type="text" id="variance" disabled class="form-control">
                        </div>
                    </div>

                    <div class="row">
                        <div class="form-group col-xl-6 col-lg-6 col-md-6 col-sm-1">
                            <label for="sku">SKU</label>
                            <input type="text" class="form-control" disabled id="sku">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="description">Item Description</label>
                        <input type="text" class="form-control" disabled id="description">
                    </div>

                    <div class="row">
                        <div class="form-group col-xl-6 col-lg-6 col-md-6 col-sm-1">
                            <label for="old_qty">QTY</label>
                            <div class="input-group">
                                <input type="text" class="form-control" disabled id="old-qty">
                                <span class="input-group-btn">
                                    <button class="btn btn-default m-btn m-btn--icon m-btn--icon-only btnEdit m-btn--hover-primary"
                                            type="button" id="btn-edit-qty"
                                            style="height: calc(2.25rem + 2px);line-height: 1.25;">
                                        <i class="fa fa-pencil"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                        <div class="form-group col-xl-6 col-lg-6 col-md-6 col-sm-1"
                             id="new-qty-container">
                            <label for="old_qty">NEW QTY</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="new-qty" name="new_qty" autocomplete="off"/>
                                <span class="input-group-btn">
                                    <button class="btn btn-default m-btn m-btn--icon m-btn--icon-only btnEdit"
                                            type="button" id="btn-cancel-edit-qty"
                                            style="height: calc(2.25rem + 2px); line-height: 1.25;">
                                        <i class="fa fa-ban"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div id="new-qty-remarks-container" class="mt-1">
                        <div class="form-group">
                            <label class="form-control-label" for="new-qty-remarks">REASON/REMARKS FOR UPDATING QTY</label>
                            <textarea class="form-control m-input" name="new_qty_remarks" rows="2" id="new-qty-remarks"></textarea>
                        </div>
                    </div>

                    <div id="error-message-container"></div>

                    <div class="row mt-4">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-control-label">
                                    Purpose
                                </label>
                                <textarea class="form-control m-input" name="purpose" data-validation="required" rows="3"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-danger" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary btnUpdate">Update</button>
                </div>
            </div>
        </div>
    </form>
</div>
<!-- Modal View Transaction End -->
<div class="modal fade" id="modal_cancel_remarks" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-m" role="document">
        <form id="formCancel" action="<?php echo site_url('issuance/cancel_issuance'); ?>" method="POST">
            <input type="hidden" name="id">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Cancel Issuance Transaction</h5>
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
<div class="modal fade" id="modal_archives" tabindex="1" role="dialog" aria-labelledby="exampleModalLabel" style="display: none;" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document" style="max-width: 80%;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    Issuance Archives
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">
						×
					</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="m_datatable m-datatable m-datatable--default m-datatable--loaded m-datatable--scroll">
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
            </div>
        </div>
    </div>
</div>
<!-- Modal Archives End -->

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

<div class="modal fade" tabindex="-1" role="dialog"
     id="update-received-by-modal">
    <form action="<?= base_url('issuance/add_issuance_received_by_recipient') ?>" id="frm-update-received-by">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Issuance Receiver</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="receiver">Select or Type a Name</label>
                        <input type="text" class="form-control" id="receiver" list="receivers" name="received_by"
                               data-validation="required">
                    </div>

                    <datalist id="receivers">
                        <?php foreach ($receivers

                            as $receiver): ?>
                        <option value="<?= $receiver ?>">
                            <?php endforeach; ?>
                    </datalist>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary btnUpdate">Save changes</button>
                    <button type="button" class="btn btn-danger btnClose" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </form>
</div>

<script type="text/javascript">
    var _currentActions = <?php echo json_encode($actions); ?>;
    var _csrf_token = "<?php echo $this->security->get_csrf_token_name(); ?>";
    var _csrf_hash = "<?php echo $this->security->get_csrf_hash(); ?>";
    var _global_id = 0;
    let updateQtyToggle = false;

    var _modalPrint = $("#modal-view-issuance");
    var _issuanceChargedTo = [];
    <?php if(isset($issuanceChargedTo) && $issuanceChargedTo): ?>
    _issuanceChargedTo = <?php echo json_encode($issuanceChargedTo); ?>;
    <?php endif; ?>

    var _dtUserRole = $("#table-issuance").DataTable({
        dom: '<"toolbar">frtlip',
        serverSide: true,
        processing: true,
        ajax: {
            url: "<?php echo base_url("issuance/get_issuance_list"); ?>",
            type: "post",
            dataType: "json",
            data: {_csrf_token: _csrf_hash}
        }, columns: [
            {data: "reference_no", width: "9%"},
            {
                data: "work_number", width: "10%",
                render: function (data, type, row) {
                    return data ? data : "N/A";
                }
            },
            {data: "ws_no", width: "7%"},
            {data: "name", width: "13%"},
            {data: "charge_to"},
            {data: "received_by", width: "10%"},
            {data: "issued_date", width: "7%",render: function(data, type) {
                return type === 'sort' ? data : moment(data).format('YYYY/MM/D')}},
            {data: "issued_time", width: "5%"},
            {data: "created_by", width: "12%"},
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

    $("div.toolbar").html('<button type="button" id="issuance-new" class="m-portlet__nav-link btn m-btn--square btn-success btnNew"  data-toggle="modal" data-target="#modal-issuance-new"><i class="fa fa-plus"></i> New </button>');

    function itemDatatableActions($id) {
        if ($id) {
            var _actionButton = "";
            if (typeof _currentActions !== "undefined" && jQuery.inArray("edit", _currentActions) !== -1) {
                _actionButton += " <button type='button' class='btn btn-default m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill btnEditItem' data-id='" + $id + "'><i class='la la-edit'></i></button>";
            }
            if (typeof _currentActions !== "undefined" && jQuery.inArray("print", _currentActions) !== -1) {
                _actionButton += " <button type='button' class='btn btn-default m-btn m-btn--hover-accent m-btn--icon m-btn--icon-only m-btn--pill btnPrintItem' data-id='" + $id + "'><i class='la la-print'></i></button>";
            }
            if (typeof _currentActions !== "undefined" && jQuery.inArray("delete", _currentActions) !== -1) {
                _actionButton += " <button type='button' class='btn btn-default m-btn m-btn--hover-warning m-btn--icon m-btn--icon-only m-btn--pill btnRemoveItem' data-id='" + $id + "'><i class='la la-ban'></i></button>";
            }
            return _actionButton;
        } else {
            return false;
        }
    }

    var dt_issuanceArchives = $("#table-issuance-archives").DataTable({
        serverSide: true,
        processing: true,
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
            {data: "btn"},
        ]
    });

    //navigate to add new page
    $("#issuance-new").on("click", function () {
        window.location.href = "<?php echo site_url('issuance/add_new_page')?>";
    });

    //view issuance archives on modal
    $("#table-issuance-archives").on("click", ".btnViewarchivedContents", function () {
        var id = $(this).attr("data-id");
        $("#modal-view-issuance").modal("show");
        $.ajax({
            url: "<?php echo site_url('issuance/getIssuance'); ?>",
            dataType: "json",
            type: "POST",
            data: {id: id},
            success: function (data) {
                $("input[name='issued_to']").val(data.name);
                $("input[name='reference_no']").val(data.reference_no);
                $("input[name='ws_no']").val(data.ws_no);
                $("input[name='issued_by']").val(data.created_by);
                $("input[name='date']").val(data.created_at);
                $("input[name='received_by']").val(data.received_by);
                $("input[name='charge_to']").val(data.charge_to);
                $("input[name='approved_by']").val(data.approved_by);
                $("input[name='work_number']").val(data.work_number);
                $("input[name='issued_date']").val(moment(data.issued_date).format("MM/DD/YYYY HH:mm"));

                $("#modal-view-issuance").find(".btnPrint").attr("data-id", id);
                _global_id = id;
                dtModalTable.ajax.reload();
            }
        });
    });

    //view issuance transaction on modal
    $("#table-issuance").on("click", ".btnPrintItem", function () {
        var id = $(this).attr("data-id");
        $("#modal-view-issuance").modal("show");
        $.ajax({
            url: "<?php echo site_url('issuance/getIssuance'); ?>",
            dataType: "json",
            type: "POST",
            data: {id: id},
            success: function (data) {
                $("input[name='issued_to']").val(data.name);
                $("input[name='reference_no']").val(data.reference_no);
                $("input[name='ws_no']").val(data.ws_no);
                $("input[name='issued_by']").val(data.created_by);
                $("input[name='date']").val(data.created_at);
                $("input[name='received_by']").val(data.received_by);
                $("input[name='charge_to']").val(data.charge_to);
                $("input[name='approved_by']").val(data.approved_by);
                $("input[name='work_number']").val(data.work_number);
                $("input[name='issued_date']").val(moment(data.issued_date).format("MM/DD/YYYY hh:mm A"));

                $("#modal-view-issuance").find(".btnPrint").attr("data-id", id);
                _global_id = id;
                dtModalTable.ajax.reload();
            }
        });
    });

    $("#table-issuance").on("click", ".btnEditItem", function () {
        var id = $(this).attr("data-id");
        $.ajax({
            url: "<?php echo site_url('issuance/getIssuance'); ?>",
            dataType: "json",
            type: "POST",
            data: {id: id},
            success: function (data) {
                _global_id = id;

                //render data on form
                $("#frmIssuanceView input[name='id']").val(data.id);
                $("#frmIssuanceView input[name='issued_to']").val(data.name);
                $("#frmIssuanceView input[name='reference_no']").val(data.reference_no);
                $("#frmIssuanceView input[name='ws_no']").val(data.ws_no);
                $("#frmIssuanceView input[name='issued_by']").val(data.created_by);
                $("#frmIssuanceView input[name='date']").val(data.created_at);
                $("#frmIssuanceView input[name='received_by']").val(data.received_by);
                $("#frmIssuanceView input[name='charge_to']").val(data.charge_to);
                $("#frmIssuanceView input[name='approved_by']").val(data.approved_by);
                $("#frmIssuanceView input[name='work_number']").val(data.work_number);
                $("#frmIssuanceView input[name='issued_date']").val(moment(data.issued_date).format("MM/DD/YYYY HH:mm"));
                $("#frmIssuanceView input[name='contract_no']").val(data.contract_no);

                const today = moment();
                const date_created = moment(data.created_at);
                const duration = moment.duration(today.diff(date_created));

                console.log(parseFloat(duration.asHours()));

                if (parseFloat(duration.asHours()) <= 48) {
                    $("#btn-update-received-container").removeClass("m--hide");
                } else {
                    $("#btn-update-received-container").addClass("m--hide");
                }

                $("#modal-view-issuance_data").modal("show");
                dtModalEditTable.ajax.reload();
            }
        });
    });

    jQuery(document).on("click", "#table-issuance .btnRemoveItem", function () {
        var _self = $(this);
        var dataId = _self.data("id");
        $("#modal_cancel_remarks input[name=id]").val(dataId);
        $("#modal_cancel_remarks").modal("show");
    });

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
                            _dtUserRole.ajax.reload();
                            dt_issuanceCancellation.ajax.reload();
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


    var dtModalTable = $("#table-issuance-contents").DataTable({
        serverSide: true,
        processing: true,
        ajax: {
            url: "<?php echo base_url("issuance/get_issuance_content"); ?>",
            type: "post",
            dataType: "json",
            data: function (parameter) {
                parameter.id = _global_id;
            },
        },
        columnDefs: [
            {
                targets: 4,
                render: function (data, type, row) {
                    let str = data;
                    if (row[6]) {
                        const url = base_url + "inventory/edit_physical_inventory/" + row[5];
                        str += "<br/>" +
                            "<a href='" + url + "' target='_blank'" +
                            "   class='m--regular-font-size-sm1 mt-2 mb-0 m--font-primary m--font-boldest'>REF. NO: " + row[6] + "</a>";
                    }

                    return str;
                }
            }
        ],
        lengthChange: false,
        bInfo: false,
        paging: false,
        searching: false
    });

    //validate edit
    $.validate({
        form: '#frmIssuanceView',
        lang: 'en',
        onSuccess: function (form) {
            var _url = form[0].action;
            var _data = jQuery(form[0]).serialize();
            var _btnSubmit = $(form[0]).find(".btnUpdate");

            $.ajax({
                url: _url,
                type: "POST",
                dataType: "json",
                data: _data,
                beforeSend: function () {
                    if (typeof _btnSubmit !== "undefined") {
                        _btnSubmit.addClass("m-btn--custom m-loader m-loader--light m-loader--right");
                    }
                },
                success: function (data) {
                    if (data.response) {
                        toastr.success(data.toastr_msg, "Update Issuance", 5000);
                        $("#modal-view-issuance_data").modal("hide");
                        setTimeout(function () {
                            _dtUserRole.ajax.reload();
                        }, 500);
                    } else {
                        toastr.error(data.toastr_msg, "Error Issuance", 5000);
                    }
                    if (typeof _btnSubmit !== "undefined") {
                        _btnSubmit.removeClass("m-btn--custom m-loader m-loader--light m-loader--right");
                    }
                }
            });

            return false;
        }
    });

    var dtModalEditTable = $("#table-issuance-edit-contents").DataTable({
        serverSide: true,
        processing: true,
        ajax: {
            url: "<?php echo base_url("issuance/get_issuance_content_data"); ?>",
            type: "post",
            dataType: "json",
            data: function (parameter) {
                parameter.id = _global_id;
            },
        },
        columnDefs: [
            {
                targets: [4, -1],
                orderable: false,
            },
            {
                targets: 3,
                render: function (data, type, row) {
                    let str = data;
                    if (row[7]) {
                        const url = base_url + "inventory/edit_physical_inventory/" + row[7];
                        str += "<br/>" +
                            "<a href='" + url + "' target='_blank'" +
                            "   class='m--regular-font-size-sm1 mt-2 mb-0 m--font-primary m--font-boldest'>REF. NO: " + row[6] + "</a>";
                    }

                    return str;
                }
            }
        ],
        lengthChange: false,
        bInfo: false,
        paging: false,
        searching: false
    });

    //show modal edit purpose
    $("#table-issuance-edit-contents").on("click", ".btnEditItem", function () {
        var id = $(this).attr("data-id");
        var pi_id = $(this).attr("data-pi-id");

        $.ajax({
            url: "<?php echo site_url('issuance/get_issuance_item_data'); ?>",
            dataType: "json",
            type: "POST",
            data: {id: id},
            success: function (data) {
                $("#modal-view-issuance_item textarea[name=purpose]").val(data.purpose);
                $("#modal-view-issuance_item input[name=id]").val(data.id);
                $("#modal-view-issuance_item #description").val(data.name);
                $("#modal-view-issuance_item #sku").val(data.sku);
                $("#modal-view-issuance_item #old-qty").val(data.qty);

                if (data.pi_contents_id) {
                    $("#modal-view-issuance_item #pi_ref_no").val(data.ref_no);
                    $("#modal-view-issuance_item #variance").val(data.variance);
                    $("#pi-ref-container").css("display", "flex").fadeIn(150);
                } else {
                    $("#pi-ref-container").fadeOut(150);
                    $("#modal-view-issuance_item #pi_ref_no").val(null);
                    $("#modal-view-issuance_item #variance").val(null);
                }

                $("#modal-view-issuance_item").modal("show");
            }
        });
    });

    $("#new-qty")
        .donetyping(function () {
            const newQty = parseFloat($(this).val());
            const variance = Math.abs(parseFloat($("#variance").val()));
            const errorContainer = $("#error-message-container");

            if (newQty > variance) {
                errorContainer
                    .empty()
                    .append('<div class="alert alert-danger m-alert m-alert--outline mt-4">' +
                        '   The quantity you entered has exceeded available variance quantity.' +
                        '</div>');
            } else {
                errorContainer.find(".alert").alert("close");
            }
        });

    //update purpose
    $.validate({
        form: '#frmIssuanceItemView',
        lang: 'en',
        scrollToTopOnError: false,
        onSuccess: function (form) {
            var _url = form[0].action;
            var _data = jQuery(form[0]).serializeArray();
            var _btnSubmit = $(form[0]).find(".btnUpdate");

            _data.push({name: "old_qty", value: $("#old-qty").val()});
            _data.push({name: "update_qty_toggle", value: updateQtyToggle});

            const newQty = parseFloat($("#new-qty").val());
            const variance = Math.abs(parseFloat($("#variance").val()));
            const errorContainer = $("#error-message-container");

            if (newQty > variance) {
                errorContainer
                    .empty()
                    .append('<div class="alert alert-danger m-alert m-alert--outline mt-4">' +
                        '   The quantity you entered has exceeded available variance quantity.' +
                        '</div>');
            } else {
                $.ajax({
                    url: _url,
                    type: "POST",
                    dataType: "json",
                    data: _data,
                    beforeSend: function () {
                        if (typeof _btnSubmit !== "undefined") {
                            _btnSubmit.addClass("m-btn--custom m-loader m-loader--light m-loader--right");
                        }
                    },
                    success: function (data) {
                        if (data.response) {
                            $("#new-qty-container").fadeOut(100);

                            
                            $("#new-qty-remarks-container").fadeOut(100);
                            $("#new-qty").removeAttr("data-validation").val("");
                            $("#new-qty-remarks").removeAttr("data-validation").val("");
                            updateQtyToggle = false;

                            toastr.success(data.toastr_msg, "Update Issuance Item", 5000);
                            $("#modal-view-issuance_item").modal("hide");
                            dtModalEditTable.ajax.reload();
                        } else {
                            toastr.error(data.toastr_msg, "Error Issuance Item", 5000);
                        }
                        if (typeof _btnSubmit !== "undefined") {
                            _btnSubmit.removeClass("m-btn--custom m-loader m-loader--light m-loader--right");
                        }
                    }
                });

                errorContainer.find(".alert").alert("close");
            }

            return false;
        }
    });

    jQuery(document).on("click", ".btnPrint", function () {
        var _self = $(this);
        var dataId = _self.data("id");
        var toId = (dataId == _global_id) ? dataId : _global_id;

        _modalPrint.modal("hide");
        window.open("<?php echo site_url("inventory/printable/print_issuance"); ?>" + "/" + toId, "_blank");
    });

    $(document).ready(function () {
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

        $('#m_typeahead_2').typeahead({
            hint: false,
            highlight: true,
            minLength: 1
        }, {
            name: 'charge_to',
            source: substringMatcher(_issuanceChargedTo)
        });
    }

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
                {id: 'ws_no', label: 'Widrawal Slip #', type: 'string'},
                {
                    id: 'issued_to',
                    label: 'Issued To',
                    type: 'integer',
                    input: 'select',
                    values: <?php $this->issuance->contractorsList(); ?>,
                    operators: ['equal', 'not_equal', 'in', 'not_in', 'is_null', 'is_not_null'],
                    plugin: 'select2',
                    plugin_config: {dropdownParent: $("#modal_query_builder")}
                },
                {id: 'received_by', label: 'Received By', type: 'string'},
                {id: 'charge_to', label: 'Charge To', type: 'string'},
                {id: 'work_number', label: 'Work Order #', type: 'string'},
                {
                    id: 'status',
                    label: 'Status',
                    type: 'integer',
                    input: 'select',
                    values: {0: "Cancelled", 1: "Active"},
                    operators: ['equal', 'not_equal', 'in', 'not_in', 'is_null', 'is_not_null']
                },
                {
                    id: 'created_by',
                    label: 'Issued By',
                    type: 'integer',
                    input: 'select',
                    values: <?php $this->issuance->usersList(); ?>,
                    operators: ['equal', 'not_equal', 'in', 'not_in', 'is_null', 'is_not_null'],
                    plugin: 'select2',
                    plugin_config: {dropdownParent: $("#modal_query_builder")}
                },
                {id: 'issued_date', label: 'Issued Date', type: 'datetime', plugin: "datetimepicker"},
                {
                    id: 'approved_by',
                    label: 'Approved By',
                    type: 'integer',
                    input: 'select',
                    values: <?php $this->issuance->usersList(); ?>,
                    operators: ['equal', 'not_equal', 'in', 'not_in', 'is_null', 'is_not_null'],
                    plugin: 'select2',
                    plugin_config: {dropdownParent: $("#modal_query_builder")}
                },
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

    jQuery(document).ready(function () {
        $('[name="rpt_flds[]"]').select2({width: "100%", data: dataorder});
        $('[name="rpt_order"]').select2({width: "100%", data: dataorder});
        init_builder()
    });

    var dataorder = [
        {"id": "", "text": ""},
        {"id": "reference_no", "text": "Reference #"},
        {"id": "ws_no", "text": "Widrawal Slip #"},
        {"id": "issued_to", "text": "Issued To"},
        {"id": "received_by", "text": "Received By"},
        {"id": "charge_to", "text": "Charge To"},
        {"id": "work_number", "text": "Work Order #"},
        {"id": "status", "text": "Status"},
        {"id": "created_by", "text": "Issued By"},
        {"id": "issued_date", "text": "Issued Date"},
        {"id": "approved_by", "text": "Approved By"},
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
            url: "<?php echo site_url('issuance/generate_issuance_report')?>",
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
            $("#new-qty-container").fadeIn(100);
            $("#new-qty-remarks-container").fadeIn(100);
            $("#new-qty").focus().attr("data-validation", "required");
            $("#new-qty-remarks").attr("data-validation", "required");
            updateQtyToggle = true;
        });

    $("#btn-cancel-edit-qty")
        .on("click", function () {
            $("#new-qty-container").fadeOut(100);
            $("#new-qty-remarks-container").fadeOut(100);
            $("#modal-view-issuance_item textarea[name=purpose]").focus();
            $("#new-qty").removeAttr("data-validation").val(null);
            $("#new-qty-remarks").removeAttr("data-validation").val(null);

            $("#error-message-container").find(".alert").alert("close");
            updateQtyToggle = false;
        });

    $("#modal-view-issuance_item")
        .on("shown.bs.modal", function () {
            $("#modal-view-issuance_item textarea[name=purpose]").focus();
        });

    $.validate({
        form: $("#frm-update-received-by"),
        lang: "en",
        scrollToTopOnError: false,
        onSuccess: function (form) {
            const id = $("#frmIssuanceView input[name='id']").val();
            const reference_no = $("#frmIssuanceView input[name='reference_no']").val();
            const url = $(form).attr("action");
            const data = form.serializeArray();
            data.push({name: "id", value: id});
            data.push({name: "reference_no", value: reference_no});

            $.ajax({
                url, data,
                type: "POST",
                dataType: "JSON",
                beforeSend: function () {
                },
                success: function (response) {
                    const toast = response.success ? "success" : "error";
                    toastr[toast](response.message, response.title, {timeOut: 10000});
                    $("#frmIssuanceView input[name='received_by']").val(response.received_by);
                    $("#update-received-by-modal").modal("hide");
                    _dtUserRole.ajax.reload(); // _dtUserRole is issuance table, improper naming
                    $(form).resetForm();
                }
            });
            return false;
        }
    });

	var dt_issuanceCancellation = $("#table-issuance-pending-cancellation").DataTable({
        serverSide: true,
        processing: true,
        ajax: {
            url: "<?php echo site_url("issuance/get_issuance_pending_cancellation"); ?>",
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

	//view receiving transaction on modal for pending cancellation
    $("#table-issuance-pending-cancellation").on("click", ".btnApproveCancel", function () {
        var id = $(this).attr("data-id");
        $("#modal_yes_no").modal("show");
		$("#modal_yes_no .text-confirm").text("Approve Cancellation?");
		$(".btnYes").attr("data-submission-type","approve");
		$(".btnYes").attr("data-id",id);
    });

	//view receiving transaction on modal for pending cancellation
	$("#table-issuance-pending-cancellation").on("click", ".btnDisapproveCancel", function () {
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
			url: "<?php echo site_url('issuance/do_cancellation');?>",
            dataType: "json",
            type: "POST",
            data: {id: id, submissionType: submissionType},
            success: function (data) {
				console.log(data);
				dt_issuanceCancellation.reload();
			}
		})
	});

</script>

