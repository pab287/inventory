<style>
    table .help-block.form-error {
        display: none;
    }
</style>

<div class="m-content" id="new-physical-inventory">
    <form id="frm-new-physical-inventory">
        <div class="row">
            <div class="col-xl-9 col-lg-9 col-md-9 col-sm-12">
                <div class="m-portlet m-portlet--mobile">
                    <div class="m-portlet__head">
                        <div class="m-portlet__head-caption">
                            <div class="m-portlet__head-title d-flex flex-row align-items-center">
                                <a class="btn btn-default m-btn m-btn--icon m-btn--icon-only m-btn--hover-primary m-btn--pill btnNew"
                                   href="<?= base_url('inventory/physical_inventory') ?>">
                                    <i class="fa fa-arrow-left"></i>
                                </a>
                                <h3 class="m-portlet__head-text mb-0 ml-3">New Physical Inventory</h3>
                            </div>
                        </div>
                        <div class="m-portlet__head-tools">
                            <ul class="m-portlet__nav">
                                <li class="m-portlet__nav-item">
                                    <button class="m-portlet__nav-link btn btn-sm btn-success m-btn m-btn--icon btnNew"
                                            type="button" style="font-family: sans-serif;" data-toggle="modal"
                                            data-target="#scan-item-modal">
                                        <span>
                                            <i class="la la-barcode"></i>
                                            <span>SCAN ITEM</span>
                                        </span>
                                    </button>
                                    <button class="m-portlet__nav-link btn btn-sm btn-success m-btn m-btn--icon btnNew"
                                            type="button" style="font-family: sans-serif;" data-toggle="modal"
                                            data-target="#add-item-modal">
                                        <span>
                                            <i class="fa fa-plus"></i>
                                            <span>Add ITEMS</span>
                                        </span>
                                    </button>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="m-portlet__body">
                        <div class="table-responsive-sm">
                            <table class="table table-bordered table-hover" id="tbl-selected-items">
                                <thead>
                                <tr>
                                    <th style="width: 13%;">SKU</th>
                                    <th>ITEM DESCRIPTION</th>
                                    <th style="width: 13%;">CURRENT QTY.</th>
                                    <th style="width: 13%;">PHYSICAL COUNT</th>
                                    <th style="width: 10%;">VARIANCE</th>
                                    <th style="width: 5%;"></th>
                                </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-3 col-md-3 col-sm-12">
                <div class="m-portlet m-portlet--mobile">
                    <div class="m-portlet__head">
                        <div class="m-portlet__head-caption">
                            <div class="m-portlet__head-title">
                                <h3 class="m-portlet__head-text">Details</h3>
                            </div>
                        </div>
                        <div class="m-portlet__head-tools">
                            <ul class="m-portlet__nav">
                                <li class="m-portlet__nav-item"></li>
                            </ul>
                        </div>
                    </div>
                    <div class="m-portlet__body">
                        <div class="form-group">
                            <label for="">Reference No.</label>
                            <input type="text" disabled class="form-control" value="<?= $ref_no ?>">
                            <input type="hidden" class="form-control" value="<?= $ref_no ?>" name="ref_no">
                        </div>
                        <div class="form-group">
                            <label for="">
                                <span>Remarks</span>
                                <span class="text-danger font-weight-bold">*</span>
                            </label>
                            <textarea class="form-control" rows="4" data-validation="required" name="remarks"></textarea>
                        </div>
                        <div class="form-group pt-3">
                            <label for="">Created By</label>
                            <input type="text" disabled class="form-control"
                                   value="<?= $user->firstname . " " . $user->lastname ?>">
                        </div>
                        <div class="form-group pt-3">
                            <label for="">Date & Time</label>
                            <input type="text" disabled class="form-control" id="created_at" value="<?= date('M d, Y h:i:s a') ?>">
                        </div>

                        <div class="row pt-3">
                            <div class="col-xl-5 col-lg-5 col-md-5 col-sm-12 offset-xl-7 offset-sm-0 text-right">
                                <button class="btn m-btn btn-primary col-12 btnSave" type="submit">Save</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<?php $this->load->view("inventory_checking/physical_inventory/modals/static/add_item_modal"); ?>
<?php $this->load->view("inventory_checking/physical_inventory/modals/static/scan_item_modal"); ?>
<script type="text/javascript" src="<?= base_url('assets/js/inventory_checking/new_physical_inventory.script.js') ?>"></script>