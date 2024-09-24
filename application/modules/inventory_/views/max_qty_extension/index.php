<div class="m-content">
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">MAX. QTY. EXTENSION - REQUESTS</h3>
                </div>
            </div>
            <div class="m-portlet__head-tools">
                <ul class="m-portlet__nav">
                    <li class="m-portlet__nav-item"></li>
                </ul>
            </div>
        </div>
        <div class="m-portlet__body">
            <div class="row">
                <div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 order-2 order-xl-1">
                    <div class="row m-row--no-padding">
                        <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 order-2 order-xl-1">
                            <button class="btn btn-success m-btn m-btn--icon m-btn--square btnNew"
                                    data-toggle="modal" data-target="#new-extension-request-modal">
                                <span>
                                    <i class="fa fa-plus"></i>
                                    <span>CREATE REQUEST</span>
                                </span>
                            </button>
                        </div>
                        <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 order-1 order-xl-2">
                            <select name="status" id="status" class="form-control">
                                <option value="-1">ALL</option>
                                <option value="0">PENDING</option>
                                <option value="1">APPROVED</option>
                                <option value="2">DECLINED</option>
                                <option value="3">CANCELLED</option>
                            </select>
                            <div class="my-3 d-xl-none"></div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 offset-xl-6 offset-lg-6 offset-md-6 offset-sm-0 order-1 order-xl-2">
                    <div class="m-input-icon m-input-icon--left m-input-icon--right">
                        <input type="text" class="form-control m-input auto-height normal-case-placeholder clearable-search-box"
                               placeholder="Search here..." id="search-extension-requests">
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
                    <div class="my-3 d-xl-none"></div>
                </div>
            </div>

            <div class="table-responsive-sm pt-4">
                <table class="table table-hover table-bordered"
                       width="100%"
                       id="tbl-extension-requests">
                    <thead>
                    <tr>
                        <th>SKU</th>
                        <th>ITEM DESCRIPTION</th>
                        <th>MAX. QTY.</th>
                        <th>NEW</th>
                        <th>REMARKS</th>
                        <th>STATUS</th>
                        <th>CREATED BY</th>
                        <th>ACTIONS</th>
                    </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
    $this->load->view('modals/new');
    $this->load->view('modals/edit');
    $this->load->view('modals/confirm');
?>

<script type="text/javascript" src="<?= base_url('assets/js/inventory_checking/max_qty_extension.script.js') ?>"></script>