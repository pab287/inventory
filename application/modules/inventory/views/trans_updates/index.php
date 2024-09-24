<div class="m-content">
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">TRANSACTION UPDATES</h3>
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
                <div class="col-xl-2 col-lg-2 col-md-2 col-sm-12 order-2 order-xl-1">
                    <select name="trans_type" class="form-control" id="trans_type">
                        <option value="all">ALL TRANSACTION TYPE</option>
                        <option value="issuance">ISSUANCE</option>
                        <option value="receiving">RECEIVING</option>
                    </select>
                </div>
                <div class="col-xl-3 col-lg-3 col-md-3 col-sm-12 offset-xl-7 offset-lg-7 offset-md-7 offset-sm-0 order-1 order-xl-2">
                    <div class="m-input-icon m-input-icon--left m-input-icon--right">
                        <input type="text" class="form-control m-input auto-height normal-case-placeholder clearable-search-box"
                               placeholder="Search here..." id="search-transaction-updates">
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
                <table class="table table-hover table-bordered"
                       width="100%"
                       id="tbl-updates-list">
                    <thead>
                    <tr>
                        <th>TYPE</th>
                        <th>REF. NO.</th>
                        <th>ITEM DESCRIPTION</th>
                        <th>QTY</th>
                        <th>PRICE</th>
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

<div class="modal fade" tabindex="-1" role="dialog" id="status-update-confirmation">
    <form action="" id="frm-status-confirmation">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Modal title</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="trans_type">
                    <input type="hidden" name="id">
                    <input type="hidden" name="status">
                    <input type="hidden" name="pi_contents_id">
                    <input type="hidden" name="item">
                    <div id="msg-container"></div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary btnApproval">YES</button>
                    <button type="button" class="btn btn-danger btnApproval" data-dismiss="modal">NO</button>
                </div>
            </div>
        </div>
    </form>
</div>

<script type="text/javascript" src="<?= base_url('assets/js/inventory_checking/transaction_updates.script.js') ?>"></script>