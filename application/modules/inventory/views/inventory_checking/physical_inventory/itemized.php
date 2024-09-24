<style>
    tr.group td, tr.group:hover td {
        background-color: #f1f1f1 !important;
    }
</style>

<div class="m-content">
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title d-flex flex-row align-items-center">
                    <button class="btn btn-default m-btn m-btn--icon m-btn--icon-only m-btn--pill btnView_by_sku"
                            onclick="window.history.back();">
                        <i class="fa fa-arrow-left"></i>
                    </button>
                    <h3 class="m-portlet__head-text mb-0 ml-3">
                        Inventory - Physical Inventory
                        <small>LISTED BY SKU</small>
                    </h3>
                </div>
            </div>
            <div class="m-portlet__head-tools">
            </div>
        </div>
        <div class="m-portlet__body">
            <div class="row">
                <div class="col-xl-2 col-lg-2 col-md-2 col-sm-12 order-2 order-xl-1">
                    <div class="d-flex flex-row">
                        <div class="flex-grow-0 flex-shrink-0">
                            <div class="m-dropdown m-dropdown--inline m-dropdown--align-left"
                                 data-dropdown-toggle="hover" aria-expanded="true">
                                <button class="m-dropdown__toggle btn btn-success dropdown-toggle export-as">
                                    EXPORT AS
                                </button>
                                <div class="m-dropdown__wrapper">
                                    <div class="m-dropdown__inner">
                                        <div class="m-dropdown__body">
                                            <div class="m-dropdown__content">
                                                <ul class="m-nav">
                                                    <li class="m-nav__item">
                                                        <a id="export-as-excel" style="cursor:pointer;"
                                                           onclick="exportAs('excel'); return false;" class="m-nav__link">
                                                            <i class="m-nav__link-icon fa fa-file-excel-o m--font-success"></i>
                                                            <span class="m-nav__link-text" style="text-transform: none;">
                                                               Excel File
                                                            </span>
                                                        </a>
                                                    </li>
                                                    <li class="m-nav__item">
                                                        <a id="export-as-pdf" style="cursor:pointer;"
                                                           onclick="exportAs('pdf'); return false;" class="m-nav__link">
                                                            <i class="m-nav__link-icon fa fa-file-pdf-o m--font-danger"></i>
                                                            <span class="m-nav__link-text" style="text-transform: none;">
                                                              PDF File
                                                            </span>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group ml-2 flex-grow-1 flex-shrink-0">
                            <select name="status" id="status" class="form-control">
                                <option value="-1">All</option>
                                <option value="0">Pending</option>
                                <option value="1" selected>Verified</option>
                                <option value="2">Cancelled</option>
                                <option value="3">Void</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 offset-xl-7 offset-lg-7 offset-md-7 offset-sm-0 order-1 order-xl-2">
                    <div class="m-input-icon m-input-icon--left m-input-icon--right">
                        <input type="text" class="form-control m-input auto-height normal-case-placeholder clearable-search-box"
                               placeholder="Search here...">
                        <span class="m-input-icon__icon m-input-icon__icon--left">
                            <span>
                                <i class="la la-search"></i>
                            </span>
                        </span>
                        <span class="m-input-icon__icon m-input-icon__icon--right clear-search">
                            <span>
                                <i class="la la-close"></i>
                            </span>
                        </span>
                    </div>
                </div>
            </div>
            <div class="table-responsive-sm pt-4">
                <table class="table table-hover table-bordered" width="100%"
                       id="tbl-physical-inventory-itemized">
                    <thead>
                    <tr>
                        <th>DATE CREATED</th>
                        <th>SKU</th>
                        <th>ITEM DESCRIPTION</th>
                        <th>REF. NO.</th>
                        <th>CURRENT QTY.</th>
                        <th>PHYSICAL COUNT</th>
                        <th>VARIANCE</th>
                        <th>RUNNING VARIANCE</th>
                    </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript" src="<?= base_url('assets/js/inventory_checking/physical_inventory_itemized.script.js') ?>"></script>